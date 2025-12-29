<?php
// Register Logic
require_once __DIR__ . '/../helpers/whatsapp_helper.php';

$regError = '';
$regSuccess = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_lengkap']);
    $username = trim($_POST['username']);
    $wa = trim($_POST['nomor_wa']);
    $pass = $_POST['password'];
    $confirm = $_POST['password_confirm'];

    // Validation
    if ($pass !== $confirm) {
        $regError = 'Password tidak cocok!';
    } elseif (strlen($pass) < 8) {
        $regError = 'Password minimal 8 karakter!';
    } elseif (empty($nama) || empty($username) || empty($wa)) {
        $regError = 'Semua field harus diisi!';
    } elseif (strlen($username) < 4) {
        $regError = 'Username minimal 4 karakter!';
    } elseif (!preg_match('/^628[0-9]{8,12}$/', $wa)) {
        $regError = 'Format nomor WhatsApp tidak valid! Harus dimulai dengan 628 (contoh: 628123456789)';
    } else {
        try {
            // Check Username Duplicate
            $stmt = $pdo->prepare('SELECT id FROM ' . DB_PREFIX . 'users WHERE username = ?');
            $stmt->execute([$username]);
            if ($stmt->rowCount() > 0) {
                $regError = 'Username <strong>' . htmlspecialchars($username) . '</strong> sudah digunakan! Silakan pilih username lain.';
            } else {
                // Check WhatsApp Duplicate
                $stmt = $pdo->prepare('SELECT id FROM ' . DB_PREFIX . 'users WHERE nomor_wa = ?');
                $stmt->execute([$wa]);
                if ($stmt->rowCount() > 0) {
                    $regError = 'Nomor WhatsApp <strong>' . htmlspecialchars($wa) . '</strong> sudah terdaftar! Gunakan nomor lain atau login jika sudah punya akun.';
                } else {
                    // Generate OTP
                    $otp = rand(100000, 999999);

                    // Status pending before verification
                    $status = 'pending';

                    $hash = password_hash($pass, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare('INSERT INTO ' . DB_PREFIX . "users (username, password_hash, nama_lengkap, nomor_wa, otp_code, role, status, desa_id, created_at) VALUES (?, ?, ?, ?, ?, 'user', ?, 1, NOW())");
                    $stmt->execute([$username, $hash, $nama, $wa, $otp, $status]);

                    // Get UUID for verification link
                    $userId = $pdo->lastInsertId();
                    $stmtUuid = $pdo->prepare('SELECT uuid FROM ' . DB_PREFIX . 'users WHERE id = ?');
                    $stmtUuid->execute([$userId]);
                    $userUuid = $stmtUuid->fetchColumn();

                    // Send OTP via WhatsApp API
                    $send = sendWhatsappOTP($wa, $otp, $pdo);

                    if ($send['status']) {
                        // Redirect to Verify Page
                        header('Location: ?page=verify_otp&token=' . $userUuid);
                        exit;
                    } else {
                        // Fallback if API fails - Still allow verification for Dev/Demo
                        error_log('WhatsApp API Error: ' . $send['message'] . ' | OTP: ' . $otp . ' for user: ' . $username);

                        // Redirect to verify page anyway (dev mode)
                        header('Location: ?page=verify_otp&token=' . $userUuid . '&dev=1&otp=' . $otp);
                        exit;
                    }
                }
            }
        } catch (PDOException $e) {
            $regError = 'Database Error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - CMS Bansos Desa</title>
    <link rel="icon" type="image/png" href="assets/img/favicon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .register-card {
            max-width: 500px;
            width: 100%;
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>

<body>
    <div class="card register-card p-4">
        <div class="text-center mb-4">
            <h4>Daftar Akun Baru</h4>
            <p class="text-muted">Lengkapi data diri Anda untuk membuat akun</p>
        </div>

        <?php if ($regError): ?>
            <div class="alert alert-danger"><?php echo $regError; ?></div>
        <?php endif; ?>

        <?php if ($regSuccess): ?>
            <div class="alert alert-success">
                <?php echo $regSuccess; ?> <br>
                <a href="?page=login" class="btn btn-sm btn-success mt-2">Login Sekarang</a>
            </div>
        <?php else: ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama_lengkap" class="form-control" 
                           value="<?php echo isset($_POST['nama_lengkap']) ? htmlspecialchars($_POST['nama_lengkap']) : ''; ?>" 
                           placeholder="Masukkan nama lengkap Anda" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Username <span class="text-danger">*</span></label>
                    <input type="text" name="username" class="form-control" 
                           value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" 
                           placeholder="Minimal 4 karakter, tanpa spasi" 
                           pattern="[a-zA-Z0-9_]{4,}" 
                           title="Username minimal 4 karakter, hanya huruf, angka, dan underscore"
                           required>
                    <small class="text-muted">Contoh: john_doe, user123</small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nomor WhatsApp <span class="text-danger">*</span></label>
                    <input type="text" name="nomor_wa" class="form-control" 
                           value="<?php echo isset($_POST['nomor_wa']) ? htmlspecialchars($_POST['nomor_wa']) : ''; ?>" 
                           placeholder="628xxxxxxxxxx" 
                           pattern="628[0-9]{8,12}"
                           title="Format: 628xxxxxxxxxx (dimulai dengan 628)"
                           required>
                    <small class="text-muted">Format: 628123456789 (gunakan kode negara 62, tanpa +)</small>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" 
                               minlength="8" 
                               placeholder="Minimal 8 karakter" 
                               required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirm" class="form-control" 
                               minlength="8" 
                               placeholder="Ulangi password" 
                               required>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary">Daftar Sekarang</button>
                </div>
            </form>
        <?php endif; ?>

        <div class="text-center mt-3">
            Sudah punya akun? <a href="?page=login">Login disini</a>
        </div>
    </div>
</body>

</html>
