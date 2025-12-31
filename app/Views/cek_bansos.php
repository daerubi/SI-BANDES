<?php
// app/Views/cek_bansos.php

// Handle Search
$result = null;
$error = null;
$search_performed = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $captcha = $_POST['captcha'] ?? '';

    // Validate Captcha
    if (!isset($_SESSION['captcha_text']) || $captcha !== $_SESSION['captcha_text']) {
        $error = 'Kode Captcha Salah/Kadaluarsa. Silakan coba lagi.';
    } elseif (empty($nama)) {
        $error = 'Nama Lengkap harus diisi.';
    } else {
        $search_performed = true;

        // Search Logic: Look for Approved Proposals or Resident Data with specific attributes
        // We will look in 'usulan_bantuan' for 'disetujui' status.
        try {
            $stmt = $pdo->prepare('
                SELECT u.*, d.nama_desa, d.kecamatan, d.kabupaten, d.provinsi 
                FROM ' . DB_PREFIX . 'usulan_bantuan u
                JOIN ' . DB_PREFIX . "desa_info d ON d.id = 1
                WHERE u.nama_lengkap LIKE ? AND u.status = 'disetujui'
                ORDER BY u.tanggal_usulan DESC
            ");
            $stmt->execute(['%' . $nama . '%']);
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $error = 'Terjadi kesalahan sistem.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Bansos - SI-BANDES</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f0f2f5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .header-brand {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 1.5rem 0;
            margin-bottom: 2rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .search-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            padding: 2rem;
        }
        .result-card {
            border-left: 5px solid #198754;
            transition: all 0.3s ease;
        }
        .result-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .form-control:focus {
            border-color: #2a5298;
            box-shadow: 0 0 0 0.25rem rgba(42, 82, 152, 0.25);
        }
    </style>
</head>
<body>

    <!-- Header -->
    <div class="header-brand">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <i class="fas fa-hands-helping fa-2x me-3"></i>
                <div>
                    <h4 class="mb-0 fw-bold">SI-BANDES</h4>
                    <small class="opacity-75">Sistem Informasi Bantuan Sosial Desa</small>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="index.php" class="btn btn-outline-light btn-sm rounded-pill px-3">
                    <i class="fas fa-arrow-left me-2"></i> Kembali
                </a>
                <a href="?page=login" class="btn btn-light btn-sm rounded-pill px-3 text-primary">
                    <i class="fas fa-sign-in-alt me-2"></i> Login Admin
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mb-5 flex-grow-1">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <!-- Title -->
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-dark">Pencarian Data Penerima Manfaat Bansos</h2>
                    <p class="text-muted">Masukkan Nama Lengkap sesuai KTP untuk mengecek status bantuan.</p>
                </div>

                <!-- Search Form -->
                <div class="search-card mb-4 animate__animated animate__fadeInDown">
                    <form method="POST">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-bold small text-uppercase text-secondary">Nama PM (Penerima Manfaat)</label>
                                <input type="text" name="nama" class="form-control form-control-lg" placeholder="Contoh: Budi Santoso" value="<?php echo htmlspecialchars($_POST['nama'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="col-md-8">
                                <label class="form-label fw-bold small text-uppercase text-secondary">Kode Captcha</label>
                                <div class="input-group">
                                    <span class="input-group-text p-0 border-0 bg-transparent pe-2">
                                       <img src="?page=captcha" alt="Captcha" class="rounded border" style="height: 48px;">
                                    </span>
                                    <input type="text" name="captcha" class="form-control form-control-lg" placeholder="Masukkan 6 digit huruf" maxlength="6" required autocomplete="off">
                                </div>
                            </div>

                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold">
                                    <i class="fas fa-search me-2"></i> CARI DATA
                                </button>
                            </div>
                        </div>
                    </form>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger mt-3 mb-0 rounded-3">
                            <i class="fas fa-exclamation-triangle me-2"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Results -->
                <?php if ($search_performed && !$error): ?>
                    <div class="animate__animated animate__fadeInUp">
                        <h5 class="fw-bold mb-3"><i class="fas fa-list-ul me-2"></i> Hasil Pencarian</h5>
                        
                        <?php if (empty($result)): ?>
                            <div class="alert alert-warning text-center py-4 rounded-3">
                                <i class="fas fa-search-minus fa-3x mb-3 text-warning"></i>
                                <h5>Data Tidak Ditemukan</h5>
                                <p class="mb-0">Maaf, tidak ditemukan data penerima bantuan dengan nama <b>"<?php echo htmlspecialchars($nama); ?>"</b> di sistem kami.</p>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-success d-flex align-items-center mb-4">
                                <i class="fas fa-check-circle fa-2x me-3"></i>
                                <div>
                                    <strong>Ditemukan <?php echo count($result); ?> Data Penerima</strong>
                                    <div class="small">Data valid per <?php echo date('d F Y'); ?></div>
                                </div>
                            </div>

                            <?php foreach ($result as $row): ?>
                                <div class="card result-card mb-3 shadow-sm">
                                    <div class="card-body p-4">
                                        <div class="row align-items-center">
                                            <div class="col-md-8">
                                                <h4 class="fw-bold text-dark mb-1"><?php echo htmlspecialchars($row['nama_lengkap']); ?></h4>
                                                <div class="text-muted mb-2">
                                                    <i class="fas fa-map-marker-alt me-1 text-danger"></i> 
                                                    <?php echo htmlspecialchars($row['alamat_lengkap']); ?>
                                                </div>
                                                <div class="d-flex gap-2">
                                                    <span class="badge bg-primary rounded-pill px-3">
                                                        <?php echo ucfirst(str_replace('_', ' ', $row['kategori_bantuan'])); ?>
                                                    </span>
                                                    <span class="badge bg-light text-dark border rounded-pill px-3">
                                                        <i class="fas fa-calendar-alt me-1"></i> <?php echo date('M Y', strtotime($row['tanggal_usulan'])); ?>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-4 text-end mt-3 mt-md-0">
                                                <div class="p-2 bg-success bg-opacity-10 rounded text-success fw-bold border border-success border-opacity-25">
                                                    STATUS: <?php echo strtoupper($row['status']); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-white py-4 mt-auto border-top">
        <div class="container text-center text-muted">
            <small>&copy; <?php echo date('Y'); ?> SI-BANDES - Sistem Bansos Desa. All Rights Reserved.</small>
        </div>
    </footer>

</body>
</html>
