<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SI‑BANDES – Layanan Bantuan Sosial Desa</title>
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet" />
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #7c3aed, #6366f1);
            --bg-dark: #0f172a;
            --text-light: #f1f5f9;
            --font-family: 'Inter', sans-serif;
        }

        body {
            margin: 0;
            font-family: var(--font-family);
            background: var(--bg-dark);
            color: var(--text-light);
        }

        /* Navbar */
        .custom-nav {
            background: rgba(15, 23, 42, 0.85);
            /* Darker background for visibility */
            -webkit-backdrop-filter: blur(12px);
            backdrop-filter: blur(12px);
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1050;
            transition: background 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .custom-nav .nav-link {
            color: var(--text-light) !important;
            font-weight: 600;
            position: relative;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
            /* Text shadow for extra contrast */
        }

        .custom-nav .nav-link::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -4px;
            width: 0;
            height: 2px;
            background: #fff;
            transition: width 0.3s;
        }

        .custom-nav .nav-link:hover::after {
            width: 100%;
        }

        .custom-nav .btn-premium-primary {
            background: #fff;
            color: #6366f1;
            border: 2px solid #fff;
            font-weight: 800;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2), 0 0 0 3px rgba(99, 102, 241, 0.3);
            transition: all 0.3s ease;
        }

        .custom-nav .btn-premium-primary:hover {
            background: #f8fafc;
            color: #4f46e5;
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25), 0 0 0 4px rgba(99, 102, 241, 0.5);
        }

        /* Hero */
        .hero-section {
            min-height: 100vh;
            /* Indonesian Village Background - Local Asset */
            background: url('assets/img/landing_bg.png') no-repeat center center/cover;
            background-attachment: fixed;
            /* Parallax effect */
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding-top: 100px;
            /* space for fixed navbar */
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            inset: 0;
            /* Dark gradient overlay for text readability */
            background: linear-gradient(to bottom, rgba(15, 23, 42, 0.6), rgba(15, 23, 42, 0.85));
            z-index: 1;
        }

        .hero-section .container {
            position: relative;
            z-index: 2;
            /* Content above overlay */
        }

        .hero-section h1,
        .hero-section p {
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
        }

        .hero-section h1 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 1rem;
        }

        .hero-section p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }

        .hero-section .btn {
            min-width: 150px;
        }

        /* Feature cards */
        .feature-card {
            background: rgba(255, 255, 255, 0.1);
            /* Slightly more opaque */
            border-radius: 1rem;
            padding: 2rem;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.3);
            background: rgba(255, 255, 255, 0.15);
        }

        .feature-card i {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: #fff;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        /* Footer */
        .footer {
            background: #0f172a;
            /* Match darkening theme */
            color: #cbd5e1;
            padding: 3rem 0;
        }

        .footer a {
            color: #cbd5e1;
            text-decoration: none;
        }

        .footer a:hover {
            color: #fff;
            text-decoration: underline;
        }

        .social-btn-footer {
            width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            margin-right: 0.5rem;
            transition: background 0.3s, transform 0.3s;
        }

        .social-btn-footer:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-3px);
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg custom-nav">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-hands-helping me-2"></i>SI‑BANDES
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navContent"
                aria-controls="navContent" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fas fa-bars text-white"></i>
            </button>
            <div class="collapse navbar-collapse" id="navContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                    <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=cek_bansos">Cek Penerima</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=berita">Kabar Desa</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=kontak">Kontak</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="socialDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-share-nodes me-1"></i>Sosial Media
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-3 mt-2"
                            aria-labelledby="socialDropdown">
                            <li><a class="dropdown-item py-2" href="https://facebook.com" target="_blank"
                                    rel="noopener noreferrer"><i class="fab fa-facebook text-primary me-2"></i>Facebook
                                    Page</a></li>
                            <li><a class="dropdown-item py-2" href="https://instagram.com" target="_blank"
                                    rel="noopener noreferrer"><i
                                        class="fab fa-instagram text-danger me-2"></i>Instagram</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item py-2" href="https://sibandes.com" target="_blank"
                                    rel="noopener noreferrer"><i class="fas fa-globe text-success me-2"></i>Website
                                    Resmi</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=register">Daftar</a></li>
                    <li class="nav-item ms-lg-3">
                        <a href="index.php?page=login" class="btn btn-premium-primary py-2 px-4 shadow-sm">
                            <i class="fas fa-sign-in-alt me-2"></i>Masuk
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="display-4 fw-bold">Modernisasi Layanan Bantuan Sosial Desa</h1>
            <p class="lead">Sistem terpadu untuk pendataan, pengajuan, dan pemantauan bantuan sosial yang transparan,
                akurat, dan mudah diakses.</p>
            <div class="d-flex flex-wrap gap-3 justify-content-center mt-4">
                <a href="index.php?page=login" class="btn btn-premium-primary">
                    <i class="fas fa-paper-plane me-2"></i>Ajukan Usulan
                </a>
                <a href="index.php?page=cek_bansos" class="btn btn-outline-light">
                    <i class="fas fa-search me-2"></i>Cek Status
                </a>
            </div>
        </div>
    </section>

    <!-- Feature Section -->
    <section class="py-5 bg-dark">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card h-100">
                        <i class="fas fa-user-check text-primary"></i>
                        <h5 class="mt-3">Registrasi Mudah</h5>
                        <p>Daftar hanya dengan beberapa klik, data tersimpan aman di server.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card h-100">
                        <i class="fas fa-location-dot text-success"></i>
                        <h5 class="mt-3">GPS Tagging</h5>
                        <p>Setiap foto dilengkapi koordinat GPS untuk verifikasi lokasi.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card h-100">
                        <i class="fas fa-shield-alt text-warning"></i>
                        <h5 class="mt-3">Keamanan Data</h5>
                        <p>Data terenkripsi, API key unik per perangkat, dan login aman.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-3 mb-4">
                    <h5 class="text-white mb-3">SI‑BANDES</h5>
                    <p>Platform layanan bantuan sosial desa yang modern dan transparan.</p>
                    <div>
                        <a href="https://facebook.com" target="_blank" class="social-btn-footer"
                            rel="noopener noreferrer"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://instagram.com" target="_blank" class="social-btn-footer"
                            rel="noopener noreferrer"><i class="fab fa-instagram"></i></a>
                        <a href="https://twitter.com" target="_blank" class="social-btn-footer"
                            rel="noopener noreferrer"><i class="fab fa-twitter"></i></a>
                        <a href="https://youtube.com" target="_blank" class="social-btn-footer"
                            rel="noopener noreferrer"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <h5 class="text-white mb-3">Menu Cepat</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php">Beranda</a></li>
                        <li><a href="index.php?page=cek_bansos">Cek Penerima</a></li>
                        <li><a href="index.php?page=berita">Kabar Desa</a></li>
                        <li><a href="index.php?page=register">Daftar</a></li>
                        <li><a href="index.php?page=login">Masuk</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5 class="text-white mb-3">Kontak</h5>
                    <p><i class="fas fa-map-marker-alt me-2"></i>Jl. Desa Makmur No.12, Kabupaten X</p>
                    <p><i class="fas fa-phone me-2"></i>+62 812‑3456‑7890</p>
                    <p><i class="fas fa-envelope me-2"></i>info@sibandes.com</p>
                </div>
                <div class="col-md-3 mb-4">
                    <h5 class="text-white mb-3">Layanan</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php?page=kontak">Kontak</a></li>
                        <li><a href="index.php?page=info">Informasi</a></li>
                        <li><a href="index.php?page=dokumentasi">Dokumentasi</a></li>
                    </ul>
                </div>
            </div>
            <hr class="border-top border-secondary" />
            <div class="text-center pt-3">
                <small>© 2026 SI‑BANDES • Dikembangkan oleh H. DAERUBI HILMI, S.Kom</small>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>