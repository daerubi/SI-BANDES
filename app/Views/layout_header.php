<?php
// layout_header.php - Extracted from dashboard.php

// Simple User Agent Detection
$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
$isMobile = preg_match('/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows ce|xda|xiino/i', $userAgent);
$deviceClass = $isMobile ? 'mobile-device' : 'desktop-device';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?php echo ucfirst($page ?? 'Dashboard'); ?> - CMS Bansos Desa</title>
    <link rel="icon" type="image/png" href="assets/img/favicon.png">
    <link rel="manifest" href="manifest.json">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js"></script>
    <style>
        :root {
            --sidebar-width: 260px;
            --primary-color: #667eea;
            --secondary-color: #764ba2;
            --header-height: 70px;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f9fa;
            /* New Background Image */
            background-image: url('assets/img/dashboard_bg_main.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
        }
        
        /* Overlay to ensure text readability over the background */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.85); /* White overlay with opacity */
            z-index: -1;
        }

        /* Sidebar Styling */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: rgba(44, 62, 80, 0.98); /* Slightly darker for better contrast */
            backdrop-filter: blur(10px);
            color: white;
            z-index: 1000;
            padding-top: 20px;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
            overflow-y: auto; /* Enable vertical scrolling */
            scrollbar-width: thin;
            scrollbar-color: var(--primary-color) rgba(255,255,255,0.1);
        }

        /* Custom Scrollbar for Sidebar */
        .sidebar::-webkit-scrollbar {
            width: 5px;
        }
        .sidebar::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.05);
        }
        .sidebar::-webkit-scrollbar-thumb {
            background: var(--primary-color);
            border-radius: 10px;
        }

        .sidebar-brand {
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }

        .sidebar-brand i {
            font-size: 2rem;
            margin-right: 10px;
            color: var(--primary-color);
        }

        .nav-item {
            padding: 12px 20px;
            color: rgba(255, 255, 255, 0.7);
            display: flex;
            align-items: center;
            text-decoration: none;
            border-left: 4px solid transparent;
            transition: all 0.3s;
        }

        .nav-item:hover,
        .nav-item.active {
            color: white;
            background: rgba(255, 255, 255, 0.1);
            border-left-color: var(--primary-color);
        }

        .nav-item i {
            width: 25px;
            text-align: center;
            margin-right: 10px;
        }

        /* Main Content Styling */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px;
            transition: all 0.3s ease;
            min-height: 100vh;
        }

        .top-navbar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 15px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: var(--header-height);
        }

        /* Mobile Responsive */
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(calc(var(--sidebar-width) * -1));
            }
            
            .sidebar.show {
                transform: translateX(0);
                box-shadow: 5px 0 25px rgba(0,0,0,0.4);
            }

            .main-content {
                margin-left: 0;
            }

            .mobile-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: 100vw;
                height: 100vh;
                background: rgba(0,0,0,0.5);
                z-index: 999;
            }

            .mobile-overlay.show {
                display: block;
            }
        }
        
        @media (min-width: 768px) {
            .border-end-md { border-right: 1px solid #dee2e6 !important; }
            .border-start-md { border-left: 1px solid #dee2e6 !important; }
            .border-bottom-md-0 { border-bottom: 0 !important; }
            .border-top-md-0 { border-top: 0 !important; }
        }

        .hover-pointer { cursor: pointer; transition: all 0.2s; }
        .hover-pointer:hover { opacity: 0.8; transform: scale(1.02); }
    </style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
</head>

<body class="<?php echo $deviceClass; ?>">

    <!-- Mobile Overlay -->
    <div class="mobile-overlay" id="mobileOverlay" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-hands-helping"></i>
            <div>
                <div class="fw-bold">SI-BANDES</div>
                <small class="text-white-50">Sistem Bansos Desa</small>
            </div>
        </div>

        <nav class="mt-2">
            <div class="px-3 mb-2 text-white-50 small text-uppercase ls-1 fw-bold opacity-50" style="font-size: 0.65rem;">Utama</div>
            <a href="?page=dashboard" class="nav-item <?php echo ($page == 'dashboard') ? 'active' : ''; ?>">
                <i class="fas fa-columns"></i> Dashboard
            </a>
            
            <div class="px-3 mt-4 mb-2 text-white-50 small text-uppercase ls-1 fw-bold opacity-50" style="font-size: 0.65rem;">Layanan & Data</div>
            <?php if (in_array($userRole, ['super_admin', 'admin', 'operator'])): ?>
            <a class="nav-item <?php echo ($page == 'penduduk') ? 'active' : ''; ?>" data-bs-toggle="collapse" href="#pendudukSubmenu">
                <i class="fas fa-users-viewfinder"></i> Data Penduduk <i class="fas fa-chevron-down ms-auto small opacity-50"></i>
            </a>
            <div class="collapse <?php echo ($page == 'penduduk') ? 'show' : ''; ?>" id="pendudukSubmenu">
                <a href="?page=penduduk&view=dasar" class="nav-item border-0 py-2 ps-5 small <?php echo ($page == 'penduduk' && ($_GET['view'] ?? 'dasar') == 'dasar') ? 'active' : ''; ?>">
                    <i class="fas fa-circle me-2" style="font-size: 0.5rem;"></i> Penduduk Dasar
                </a>
                <a href="?page=penduduk&view=usulan" class="nav-item border-0 py-2 ps-5 small <?php echo ($page == 'penduduk' && ($_GET['view'] ?? '') == 'usulan') ? 'active' : ''; ?>">
                    <i class="fas fa-circle me-2" style="font-size: 0.5rem;"></i> Penduduk Usulan
                </a>
                <a href="?page=penduduk&view=bantuan" class="nav-item border-0 py-2 ps-5 small <?php echo ($page == 'penduduk' && ($_GET['view'] ?? '') == 'bantuan') ? 'active' : ''; ?>">
                    <i class="fas fa-circle me-2" style="font-size: 0.5rem;"></i> Penduduk Penerima Bantuan
                </a>
            </div>
            <a href="?page=fasilitas" class="nav-item <?php echo ($page == 'fasilitas') ? 'active' : ''; ?>">
                <i class="fas fa-place-of-worship"></i> Fasilitas Desa
            </a>
            <a href="?page=bantuan" class="nav-item <?php echo ($page == 'bantuan') ? 'active' : ''; ?>">
                <i class="fas fa-hand-holding-heart"></i> Data Usulan
            </a>
            <a href="?page=bantuan_desil" class="nav-item <?php echo ($page == 'bantuan_desil') ? 'active' : ''; ?>">
                <i class="fas fa-home-user"></i> Data Update Desil
            </a>
            <?php endif; ?>

            <?php if ($userRole === 'user'): ?>
            <a href="?page=usulan" class="nav-item <?php echo ($page == 'usulan') ? 'active' : ''; ?>">
                <i class="fas fa-paper-plane"></i> Ajukan Usulan
            </a>
            <a href="?page=update_desil" class="nav-item <?php echo ($page == 'update_desil') ? 'active' : ''; ?>">
                <i class="fas fa-edit"></i> Update Desil
            </a>
            <?php endif; ?>
            
            <a href="?page=cek_bansos" class="nav-item <?php echo ($page == 'cek_bansos') ? 'active' : ''; ?>">
                <i class="fas fa-fingerprint"></i> Cek Bansos
            </a>
            
            <div class="px-3 mt-4 mb-2 text-white-50 small text-uppercase ls-1 fw-bold opacity-50" style="font-size: 0.65rem;">Informasi Publik</div>
            <a href="?page=berita" class="nav-item <?php echo ($page == 'berita') ? 'active' : ''; ?>">
                <i class="fas fa-bullhorn"></i> Kabar Desa
            </a>
            <a href="?page=galeri" class="nav-item <?php echo ($page == 'galeri') ? 'active' : ''; ?>">
                <i class="fas fa-photo-video"></i> Galeri Kegiatan
            </a>
            <a href="?page=dokumentasi" class="nav-item <?php echo ($page == 'dokumentasi') ? 'active' : ''; ?>">
                <i class="fas fa-book"></i> Panduan Layanan
            </a>
            <a href="?page=kontak" class="nav-item <?php echo ($page == 'kontak') ? 'active' : ''; ?>">
                <i class="fas fa-headset"></i> Layanan Aduan
            </a>

            <?php if (in_array($userRole, ['super_admin', 'admin', 'operator'])): ?>
            <div class="px-3 mt-4 mb-2 text-white-50 small text-uppercase ls-1 fw-bold opacity-50" style="font-size: 0.65rem;">Panel Administrasi</div>
            <a href="?page=laporan" class="nav-item <?php echo ($page == 'laporan') ? 'active' : ''; ?>">
                <i class="fas fa-chart-pie"></i> Statistik & Laporan
            </a>
            <a href="?page=berita_admin" class="nav-item <?php echo ($page == 'berita_admin') ? 'active' : ''; ?>">
                <i class="fas fa-pen-nib"></i> Posting Berita
            </a>
            <a href="?page=kontak&admin=1" class="nav-item <?php echo ($page == 'kontak' && isset($_GET['admin'])) ? 'active' : ''; ?>">
                <i class="fas fa-inbox"></i> Inbox Saran
            </a>
            <a href="?page=pesan" class="nav-item <?php echo ($page == 'pesan') ? 'active' : ''; ?>">
                <i class="fas fa-paper-plane text-success"></i> Blast WhatsApp
            </a>
            <a href="?page=settings" class="nav-item <?php echo ($page == 'settings') ? 'active' : ''; ?>">
                <i class="fas fa-sliders-h"></i> Konfigurasi
            </a>
            <?php if ($userRole === 'super_admin'): ?>
            <a href="?page=system_update" class="nav-item <?php echo ($page == 'system_update') ? 'active' : ''; ?>">
                <i class="fas fa-microchip"></i> Sistem Inti
            </a>
            <?php endif; ?>
            <?php endif; ?>
            
            <div class="mt-5 mb-4 px-3">
                <a href="?page=logout" class="btn btn-danger w-100 rounded-pill shadow-sm py-2">
                    <i class="fas fa-power-off me-2"></i> KELUAR
                </a>
            </div>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div class="d-flex align-items-center">
                <button class="btn btn-link text-dark d-lg-none me-3 p-0" onclick="toggleSidebar()">
                    <i class="fas fa-bars fa-lg"></i>
                </button>
                <h4 class="mb-0 fw-bold"><?php echo ucfirst($page ?? 'Dashboard'); ?></h4>
            </div>
            
            <div class="d-flex align-items-center">
                <?php if ($isLoggedIn): ?>
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle d-flex align-items-center border-0 bg-transparent" type="button" data-bs-toggle="dropdown">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                            <?php echo strtoupper(substr($_SESSION['user']['nama_lengkap'] ?? 'A', 0, 1)); ?>
                        </div>
                        <span class="d-none d-md-block"><?php echo htmlspecialchars($_SESSION['user']['nama_lengkap'] ?? 'User'); ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                        <li><h6 class="dropdown-header">Login sebagai <?php echo ucfirst($userRole); ?></h6></li>
                        <li><a class="dropdown-item" href="?page=profile"><i class="fas fa-user me-2"></i> Profil Saya</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="?page=logout"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                    </ul>
                </div>
                <?php else: ?>
                <a href="?page=login" class="btn btn-primary rounded-pill px-4">Login</a>
                <?php endif; ?>
            </div>
        </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
            document.getElementById('mobileOverlay').classList.toggle('show');
        }
    </script>
