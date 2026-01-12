<?php
// error_handler.php - Custom Dynamic Error Handler

function custom_error_handler(int $errno, string $errstr, string $errfile, int $errline): bool
{
    $current_reporting = error_reporting();
    if (($current_reporting & $errno) === 0) {
        return false;
    }

    // Capture the error details
    $errorType = '';
    switch ($errno) {
        case E_USER_ERROR:
            $errorType = 'Fatal Error';
            break;
        case E_USER_WARNING:
            $errorType = 'Warning';
            break;
        case E_USER_NOTICE:
            $errorType = 'Notice';
            break;
        default:
            $errorType = 'Unknown Error';
            break;
    }

    // Log the error (optional)
    // error_log("[$errorType] $errstr in $errfile on line $errline");

    // Clear output buffer if any
    if (ob_get_length()) {
        ob_clean();
    }

    // Show interactive error page
    show_error_page(500, 'Gangguan Teknis Terdeteksi', 'Sistem mendeteksi adanya ketidaksesuaian data atau kesalahan logika program.', "$errstr in $errfile on line $errline");
    exit();
}

function show_error_page(int $code = 404, string $title = 'Halaman Tidak Ditemukan', string $desc = 'Maaf, halaman yang Anda cari tidak dapat ditemukan atau telah dipindahkan.', string $details = ''): void
{
    // If layout_header exists, we can use it, but for error pages, a clean standalone is safer
    // Or we provide a fallback
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo $code; ?> - <?php echo $title; ?> | SI-BANDES</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
        <style>
            :root {
                --primary: #667eea;
                --secondary: #764ba2;
                --bg: #f8f9fa;
            }
            body { 
                background-color: var(--bg); 
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                height: 100vh;
                margin: 0;
                display: flex;
                align-items: center;
            }
            .error-card {
                background: white;
                border-radius: 30px;
                padding: 60px 40px;
                box-shadow: 0 15px 35px rgba(0,0,0,0.1);
                transition: all 0.3s ease;
            }
            .error-code {
                font-size: 150px;
                font-weight: 900;
                background: linear-gradient(135deg, var(--primary), var(--secondary));
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                line-height: 1;
                margin-bottom: 20px;
                display: inline-block;
            }
            .error-icon {
                font-size: 100px;
                color: #ff4757;
                margin-bottom: 30px;
                animation: pulse 2s infinite;
            }
            @keyframes pulse {
                0% { transform: scale(1); opacity: 1; }
                50% { transform: scale(1.1); opacity: 0.8; }
                100% { transform: scale(1); opacity: 1; }
            }
            .btn-home {
                background: linear-gradient(135deg, var(--primary), var(--secondary));
                border: none;
                color: white;
                padding: 12px 35px;
                border-radius: 50px;
                font-weight: 600;
                box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
            }
            .btn-home:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
                color: white;
            }
            .details-box {
                background: #f1f2f6;
                border-radius: 15px;
                padding: 15px;
                font-family: monospace;
                font-size: 0.8rem;
                color: #57606f;
                margin-top: 30px;
                display: none;
            }
            .toggle-details {
                cursor: pointer;
                color: #a4b0be;
                font-size: 0.8rem;
                text-decoration: underline;
            }
            /* Interactive Background */
            .bg-circles {
                position: fixed;
                top: 0; left: 0; width: 100%; height: 100%;
                z-index: -1;
                overflow: hidden;
            }
            .circle {
                position: absolute;
                background: linear-gradient(135deg, rgba(102,126,234,0.1), rgba(118,75,162,0.1));
                border-radius: 50%;
            }
        </style>
    </head>
    <body>
        <div class="bg-circles">
            <div class="circle" style="width: 300px; height: 300px; top: -100px; right: -50px;"></div>
            <div class="circle" style="width: 200px; height: 200px; bottom: -50px; left: -50px;"></div>
            <div class="circle" style="width: 100px; height: 100px; top: 40%; left: 10%;"></div>
        </div>

        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7 text-center">
                    <div class="error-card animate__animated animate__zoomIn">
                        <div class="error-icon">
                            <i class="fas <?php echo $code == 404 ? 'fa-search-location' : 'fa-tools'; ?>"></i>
                        </div>
                        <div class="error-code"><?php echo $code; ?></div>
                        <h2 class="fw-bold mb-3"><?php echo $title; ?></h2>
                        <p class="text-muted fs-5 mb-4 px-lg-5">
                            <?php echo $desc; ?>
                        </p>
                        
                        <div class="d-flex justify-content-center gap-3">
                            <a href="index.php" class="btn btn-home">
                                <i class="fas fa-home me-2"></i> Kembali ke Beranda
                            </a>
                            <button onclick="window.history.back()" class="btn btn-outline-secondary rounded-pill px-4">
                                <i class="fas fa-undo me-2"></i> Halaman Sebelumnya
                            </button>
                        </div>

                        <?php if ($details): ?>
                        <div class="mt-4">
                            <span class="toggle-details" onclick="document.getElementById('details').style.display='block'; this.style.display='none'">
                                Lihat detail teknis (Hanya Admin)
                            </span>
                            <div id="details" class="details-box text-start animate__animated animate__fadeIn">
                                <i class="fas fa-bug me-2"></i> Detail Kesalahan:<br>
                                <?php echo htmlspecialchars($details); ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mt-5 animate__animated animate__fadeInUp animate__delay-1s">
                        <p class="text-muted small">Butuh bantuan lebih lanjut? Hubungi IT Support Kami</p>
                        <div class="d-flex justify-content-center gap-4 fs-4 opacity-50">
                            <i class="fab fa-whatsapp"></i>
                            <i class="fas fa-envelope"></i>
                            <i class="fas fa-globe"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
    </html>
    <?php
}
