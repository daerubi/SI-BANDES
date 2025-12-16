<?php
// layout_header.php - Extracted from dashboard.php
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ucfirst($page ?? 'Dashboard'); ?> - CMS Bansos Desa</title>
    <link rel="icon" type="image/png" href="web/assets/img/favicon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --sidebar-width: 260px;
            --primary-color: #667eea;
            --secondary-color: #764ba2;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f9fa;
        }

        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%);
            color: white;
            z-index: 1000;
            padding-top: 20px;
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
            padding: 10px 20px;
            color: rgba(255, 255, 255, 0.7);
            display: block;
            text-decoration: none;
            border-left: 4px solid transparent;
            transition: all 0.3s;
        }

        .nav-item:hover,
        .nav-item.active {
            color: white;
            background: rgba(255, 255, 255, 0.05);
            border-left-color: var(--primary-color);
        }

        .nav-item i {
            width: 25px;
            text-align: center;
            margin-right: 10px;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px;
        }

        .top-navbar {
            background: white;
            padding: 15px 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        @media (min-width: 768px) {
            .border-end-md { border-right: 1px solid #dee2e6 !important; }
            .border-start-md { border-left: 1px solid #dee2e6 !important; }
            .border-bottom-md-0 { border-bottom: 0 !important; }
            .border-top-md-0 { border-top: 0 !important; }
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-hands-helping"></i>
            <div>
                <div class="fw-bold">SI-BANDES</div>
                <small class="text-white-50">Sistem Bansos Desa</small>
            </div>
        </div>

        <nav>
            <a href="?page=dashboard" class="nav-item <?php echo ($page == 'dashboard') ? 'active' : ''; ?>">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
            <a href="?page=penduduk" class="nav-item <?php echo ($page == 'penduduk') ? 'active' : ''; ?>">
                <i class="fas fa-users"></i> Data Penduduk
            </a>
            <a href="?page=fasilitas" class="nav-item <?php echo ($page == 'fasilitas') ? 'active' : ''; ?>">
                <i class="fas fa-mosque"></i> Fasilitas Desa
            </a>
            <a href="?page=bantuan" class="nav-item <?php echo ($page == 'bantuan') ? 'active' : ''; ?>">
                <i class="fas fa-hand-holding-heart"></i> Usulan Bantuan
            </a>
            <a href="?page=cek_bansos" class="nav-item <?php echo ($page == 'cek_bansos') ? 'active' : ''; ?>">
                <i class="fas fa-search"></i> Cek Bansos
            </a>
            <a href="?page=laporan" class="nav-item <?php echo ($page == 'laporan') ? 'active' : ''; ?>">
                <i class="fas fa-file-alt"></i> Laporan
            </a>
            <a href="?page=pesan" class="nav-item <?php echo ($page == 'pesan') ? 'active' : ''; ?>">
                <i class="fab fa-whatsapp"></i> Kirim Pesan
            </a>
            <a href="?page=settings" class="nav-item <?php echo ($page == 'settings') ? 'active' : ''; ?>">
                <i class="fas fa-cogs"></i> Pengaturan
            </a>
            <a href="?page=logout" class="nav-item text-danger mt-5">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <h4 class="mb-0"><?php echo ucfirst($page ?? 'Dashboard'); ?></h4>
            <div class="d-flex align-items-center">
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle me-2"></i>
                        <?php echo htmlspecialchars($_SESSION['user']['nama_lengkap'] ?? 'Admin'); ?>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">Profile</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item text-danger" href="?page=logout">Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>