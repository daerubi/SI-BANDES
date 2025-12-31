<?php include __DIR__ . '/layout_header.php'; ?>

<style>
    .error-container {
        min-height: 70vh;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
    }
    
    .error-code {
        font-size: 120px;
        font-weight: 900;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        line-height: 1;
        margin-bottom: 20px;
        animation: fadeInDown 0.6s ease-out;
    }
    
    .error-title {
        font-size: 2rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 15px;
        animation: fadeInUp 0.6s ease-out 0.2s both;
    }
    
    .error-description {
        font-size: 1.1rem;
        color: #6c757d;
        margin-bottom: 30px;
        animation: fadeInUp 0.6s ease-out 0.4s both;
    }
    
    .error-actions {
        animation: fadeInUp 0.6s ease-out 0.6s both;
    }
    
    .error-icon {
        font-size: 80px;
        color: #e0e0e0;
        margin-bottom: 20px;
        animation: float 3s ease-in-out infinite;
    }
    
    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes float {
        0%, 100% {
            transform: translateY(0px);
        }
        50% {
            transform: translateY(-20px);
        }
    }
    
    .suggestion-card {
        background: white;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .suggestion-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
</style>

<div class="error-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="error-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="error-code">404</div>
                <h1 class="error-title">Halaman Tidak Ditemukan</h1>
                <p class="error-description">
                    Maaf, halaman yang Anda cari tidak dapat ditemukan atau telah dipindahkan.
                    <br>Silakan periksa kembali URL atau kembali ke halaman utama.
                </p>
                
                <div class="error-actions mb-5">
                    <a href="?page=dashboard" class="btn btn-primary btn-lg rounded-pill px-5 me-2">
                        <i class="fas fa-home me-2"></i> Kembali ke Dashboard
                    </a>
                    <button onclick="window.history.back()" class="btn btn-outline-secondary btn-lg rounded-pill px-4">
                        <i class="fas fa-arrow-left me-2"></i> Halaman Sebelumnya
                    </button>
                </div>
                
                <div class="row g-3 mt-4">
                    <div class="col-md-4">
                        <a href="?page=dashboard" class="text-decoration-none">
                            <div class="suggestion-card">
                                <i class="fas fa-th-large fa-2x text-primary mb-2"></i>
                                <h6 class="fw-bold">Dashboard</h6>
                                <p class="text-muted small mb-0">Lihat ringkasan sistem</p>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="?page=usulan" class="text-decoration-none">
                            <div class="suggestion-card">
                                <i class="fas fa-edit fa-2x text-success mb-2"></i>
                                <h6 class="fw-bold">Ajukan Usulan</h6>
                                <p class="text-muted small mb-0">Buat usulan bantuan baru</p>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="?page=cek_bansos" class="text-decoration-none">
                            <div class="suggestion-card">
                                <i class="fas fa-search fa-2x text-info mb-2"></i>
                                <h6 class="fw-bold">Cek Bansos</h6>
                                <p class="text-muted small mb-0">Cek status bantuan</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/layout_footer.php'; ?>
