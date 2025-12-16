<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CMS Bansos Desa</title>
    <link rel="icon" type="image/png" href="web/assets/img/favicon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
            overflow: hidden;
            transform: translateY(0);
            transition: transform 0.3s;
        }

        .login-card:hover {
            transform: translateY(-5px);
        }

        .login-header {
            background: #667eea;
            padding: 2rem;
            text-align: center;
            color: white;
        }

        .login-body {
            padding: 2rem;
        }

        .form-control {
            border-radius: 25px;
            padding: 0.75rem 1.5rem;
            margin-bottom: 1rem;
        }

        .btn-login {
            border-radius: 25px;
            padding: 0.75rem;
            font-weight: bold;
            background: linear-gradient(to right, #667eea, #764ba2);
            border: none;
            width: 100%;
            color: white;
            margin-top: 1rem;
            transition: all 0.3s;
        }

        .btn-login:hover {
            transform: scale(1.02);
            box-shadow: 0 5px 15px rgba(118, 75, 162, 0.4);
        }
    </style>
</head>

<body>
    <div class="login-card">
        <div class="login-header">
            <i class="fas fa-user-circle fa-4x mb-3"></i>
            <h4>Login Admin</h4>
            <p class="mb-0 text-white-50">CMS Bansos Desa</p>
        </div>
        <div class="login-body">
            <?php if (isset($error)): ?>
                <div class="alert alert-danger text-center mb-4 py-2">
                    <small><i class="fas fa-exclamation-circle me-1"></i> <?php echo htmlspecialchars($error); ?></small>
                </div>
            <?php endif; ?>

            <form method="POST" action="?page=login">
                <div class="mb-3">
                    <input type="text" name="username" class="form-control" placeholder="Username" required autofocus>
                </div>
                <div class="mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>
                <div class="mb-3 d-flex align-items-center">
                    <img src="?page=captcha" alt="Captcha" class="me-2 rounded shadow-sm" style="height: 45px;">
                    <input type="text" name="captcha" class="form-control m-0" placeholder="Kode Captcha (6 Digit)"
                        required maxlength="6" autocomplete="off">
                </div>
                <button type="submit" class="btn btn-login">
                    MASUK <i class="fas fa-sign-in-alt ms-2"></i>
                </button>
                <div class="text-center mt-3">
                    Belum punya akun? <a href="?page=register" class="fw-bold text-primary text-decoration-none">Daftar
                        Disini</a>
                </div>
            </form>

            <div class="text-center mt-4">
                <a href="../" class="text-decoration-none text-muted small">
                    <i class="fas fa-home me-1"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</body>

</html>