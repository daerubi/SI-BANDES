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
    } else {
        try {
            // Check Duplicate
            $stmt = $pdo->prepare('SELECT id FROM ' . DB_PREFIX . 'users WHERE username = ? OR nomor_wa = ?');
            $stmt->execute([$username, $wa]);
            if ($stmt->rowCount() > 0) {
                $regError = 'Username atau Nomor WA sudah terdaftar!';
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
                    // Fallback if API fails (e.g. invalid token)
                    // Log error but allow proceed for Dev/Demo purposes so user isn't stuck
                    $regError = 'Registrasi berhasil, namun gagal mengirim OTP (Cek Konfigurasi API). <br>Mode Dev OTP: ' . $otp . '<br>' . $send['message'];

                    // Allow to verify manually just to unblock flow if it's a demo
                    // header("Location: ?page=verify_otp&token=" . $userUuid);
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
    <link rel="icon" type="image/png" href="web/assets/img/favicon.png">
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
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Nomor WhatsApp</label>
                    <input type="text" name="nomor_wa" class="form-control" placeholder="628xxx" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Password (8 digit)</label>
                        <input type="password" name="password" class="form-control" minlength="8" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Konfirmasi Password</label>
                        <input type="password" name="password_confirm" class="form-control" minlength="8" required>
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