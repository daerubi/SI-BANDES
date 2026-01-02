<?php
// Register Logic
require_once __DIR__ . '/../Helpers/whatsapp_helper.php';
require_once __DIR__ . '/../Helpers/sms_helper.php';

$regError = '';
$regSuccess = '';

// Fetch OTP Settings
try {
    $stmtCfg = $pdo->query('SELECT config_key, config_value FROM ' . DB_PREFIX . "system_config WHERE config_key IN ('enable_otp', 'enable_otp_wa', 'enable_otp_sms')");
    $otpCfg = $stmtCfg->fetchAll(PDO::FETCH_KEY_PAIR);

    $enableOtp = ($otpCfg['enable_otp'] ?? '0') === '1';
    $enableOtpWA = ($otpCfg['enable_otp_wa'] ?? '1') === '1';
    $enableOtpSMS = ($otpCfg['enable_otp_sms'] ?? '1') === '1';
} catch (Exception $e) {
    $enableOtp = false;
    $enableOtpWA = true;
    $enableOtpSMS = true;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_lengkap']);
    $username = trim($_POST['username']);
    $wa = trim($_POST['nomor_wa']);
    $pass = $_POST['password'];
    $confirm = $_POST['password_confirm'];
    $otpMethod = $_POST['otp_method'] ?? 'whatsapp';

    // Normalize phone number: remove non-numeric
    $wa = preg_replace('/[^0-9]/', '', $wa);
    if (strpos($wa, '0') === 0 && strpos($wa, '08') === 0) {
        $wa = '62' . substr($wa, 1);
    }

    // Validation
    if ($pass !== $confirm) {
        $regError = 'Password tidak cocok!';
    } elseif (strlen($pass) < 8) {
        $regError = 'Password minimal 8 karakter!';
    } elseif (empty($nama) || empty($username) || empty($wa)) {
        $regError = 'Semua field harus diisi!';
    } elseif (strlen($username) < 4) {
        $regError = 'Username minimal 4 karakter!';
    } elseif (!preg_match('/^628[0-9]{8,13}$/', $wa)) {
        $regError = 'Format nomor HP tidak valid! Gunakan format 628xxxxxxxxxx atau 08xxxxxxxxxx';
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
                    $regError = 'Nomor HP <strong>' . htmlspecialchars($wa) . '</strong> sudah terdaftar! Gunakan nomor lain atau login jika sudah punya akun.';
                } else {
                    // Skip OTP if disabled globally
                    if (!$enableOtp) {
                        $hash = password_hash($pass, PASSWORD_DEFAULT);
                        $stmt = $pdo->prepare('INSERT INTO ' . DB_PREFIX . "users (username, password_hash, nama_lengkap, nomor_wa, otp_verified, role, status, desa_id, created_at) VALUES (?, ?, ?, ?, 1, 'user', 'active', 1, NOW())");
                        $stmt->execute([$username, $hash, $nama, $wa]);
                        $regSuccess = 'Registrasi berhasil! Akun Anda telah aktif.';
                        return;
                    }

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

                    // Send OTP based on chosen method
                    if ($otpMethod === 'sms') {
                        $send = sendSMSOTP($wa, $otp, $pdo);
                        $methodLabel = 'SMS';
                    } else {
                        $send = sendWhatsappOTP($wa, $otp, $pdo);
                        $methodLabel = 'WhatsApp';
                    }

                    if ($send['status']) {
                        // Redirect to Verify Page
                        header('Location: ?page=verify_otp&token=' . $userUuid . '&method=' . $otpMethod);
                        exit;
                    } else {
                        // Fallback if API fails - Still allow verification for Dev/Demo
                        error_log($methodLabel . ' API Error: ' . $send['message'] . ' | OTP: ' . $otp . ' for user: ' . $username);

                        // Redirect to verify page anyway (dev mode / manual check)
                        header('Location: ?page=verify_otp&token=' . $userUuid . '&method=' . $otpMethod . '&dev=1&otp=' . $otp);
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
                    <label class="form-label">Nomor WhatsApp / HP <span class="text-danger">*</span></label>
                    <input type="text" name="nomor_wa" class="form-control" 
                           value="<?php echo isset($_POST['nomor_wa']) ? htmlspecialchars($_POST['nomor_wa']) : ''; ?>" 
                           placeholder="08xxxxxxxxxx atau 628xxxxxxxxxx" 
                           required>
                    <small class="text-muted">Gunakan format 08 atau 628</small>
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
                        <label class="form-label">Konfirmasi <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirm" class="form-control" 
                               minlength="8" 
                               placeholder="Ulangi password" 
                               required>
                    </div>
                </div>
                <?php if ($enableOtpWA || $enableOtpSMS): ?>
                <div class="mb-4">
                    <label class="form-label fw-bold">Kirim Kode Verifikasi (OTP) Melalui:</label>
                    <div class="d-flex gap-4 p-3 bg-light rounded-3 border">
                        <?php if ($enableOtpWA): ?>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="otp_method" id="method_wa" value="whatsapp" checked>
                            <label class="form-check-label" for="method_wa">
                                <i class="fab fa-whatsapp text-success me-1"></i> WhatsApp
                            </label>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($enableOtpSMS): ?>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="otp_method" id="method_sms" value="sms" <?php echo !$enableOtpWA ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="method_sms">
                                <i class="fas fa-sms text-primary me-1"></i> SMS Gratis
                            </label>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary shadow-sm">Daftar Sekarang</button>
                </div>
            </form>
        <?php endif; ?>

        <div class="text-center mt-3">
            Sudah punya akun? <a href="?page=login">Login disini</a>
        </div>
    </div>
</body>

</html>
