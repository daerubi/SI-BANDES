<?php
// app/Views/verify_otp.php
$error = '';
$success = '';
$uuid = $_GET['token'] ?? '';
$devMode = isset($_GET['dev']) && $_GET['dev'] == '1';
$devOtp = $_GET['otp'] ?? '';

if (empty($uuid)) {
    header('Location: ?page=login');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputOtp = trim($_POST['otp1'] . $_POST['otp2'] . $_POST['otp3'] . $_POST['otp4'] . $_POST['otp5'] . $_POST['otp6']);

    try {
        // Find user by UUID and OTP
        // Note: In production, check expiry time
        $stmt = $pdo->prepare('SELECT id, username, otp_code FROM ' . DB_PREFIX . "users WHERE uuid = ? AND status = 'pending' LIMIT 1");
        $stmt->execute([$uuid]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            if ($user['otp_code'] === $inputOtp) {
                // Verify Success
                $update = $pdo->prepare('UPDATE ' . DB_PREFIX . "users SET status = 'active', otp_verified = 1, otp_code = NULL WHERE id = ?");
                $update->execute([$user['id']]);

                $success = 'Verifikasi Berhasil! Akun Anda telah aktif.';
                // Auto login or redirect
                header('Refresh: 2; url=?page=login&verified=1');
            } else {
                $error = 'Kode OTP Salah!';
            }
        } else {
            $error = 'User tidak ditemukan atau sudah aktif.';
        }
    } catch (Exception $e) {
        $error = 'Error: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP - SI-BANDES</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .otp-card { max-width: 400px; width: 100%; border-radius: 15px; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .otp-input { width: 45px; height: 50px; text-align: center; font-size: 24px; border: 2px solid #ddd; border-radius: 10px; margin: 0 3px; }
        .otp-input:focus { border-color: #667eea; outline: none; box-shadow: 0 0 5px rgba(102, 126, 234, 0.5); }
    </style>
</head>
<body>
    <div class="card otp-card p-4 text-center">
        <div class="mb-4">
            <img src="https://cdn-icons-png.flaticon.com/512/9632/9632367.png" alt="OTP" width="80">
        </div>
        <h4>Verifikasi OTP</h4>
        <p class="text-muted small">Masukkan 6 digit kode yang telah dikirim ke nomor Anda melalui <strong><?php echo (isset($_GET['method']) && $_GET['method'] === 'sms') ? 'SMS' : 'WhatsApp'; ?></strong>.</p>
        
        <?php if ($error): ?><div class="alert alert-danger py-2 small"><?php echo $error; ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert alert-success py-2 small"><?php echo $success; ?></div><?php endif; ?>
        
        <?php if ($devMode && $devOtp): ?>
            <div class="alert alert-warning py-2 small border-warning">
                <strong>Mode Simulasi / Jalur Gratis:</strong><br>
                API tidak terdeteksi atau menggunakan mode simulasi.<br>
                Kode OTP Anda: <strong class="fs-4 d-block mt-1"><?php echo htmlspecialchars($devOtp); ?></strong>
            </div>
        <?php endif; ?>


        <?php if (!$success): ?>
        <form method="POST" id="otpForm">
            <div class="d-flex justify-content-center mb-4">
                <input type="text" name="otp1" class="otp-input" maxlength="1" pattern="[0-9]" required onkeyup="moveToNext(this, 'otp2')">
                <input type="text" name="otp2" class="otp-input" maxlength="1" pattern="[0-9]" required onkeyup="moveToNext(this, 'otp3')">
                <input type="text" name="otp3" class="otp-input" maxlength="1" pattern="[0-9]" required onkeyup="moveToNext(this, 'otp4')">
                <input type="text" name="otp4" class="otp-input" maxlength="1" pattern="[0-9]" required onkeyup="moveToNext(this, 'otp5')">
                <input type="text" name="otp5" class="otp-input" maxlength="1" pattern="[0-9]" required onkeyup="moveToNext(this, 'otp6')">
                <input type="text" name="otp6" class="otp-input" maxlength="1" pattern="[0-9]" required onkeyup="moveToNext(this, '')">
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-primary rounded-pill">Verifikasi</button>
            </div>
        </form>
        <div class="mt-3 small">
            Belum terima kode? <a href="#" class="text-decoration-none">Kirim Ulang</a>
        </div>
        <?php endif; ?>
    </div>

    <script>
        function moveToNext(current, nextFieldID) {
            if (current.value.length >= 1) {
                if(nextFieldID) {
                    document.getElementsByName(nextFieldID)[0].focus();
                } else {
                    current.blur();
                    // Optional: Auto submit
                    // document.getElementById('otpForm').submit();
                }
            }
        }
    </script>
</body>
</html>
