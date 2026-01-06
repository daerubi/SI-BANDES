<?php
// app/Views/cek_bansos.php
// Replica of Kemensos Cek Bansos Website

// 1. Fetch Village Info for Automated Location
$stmt = $pdo->query('SELECT * FROM ' . DB_PREFIX . 'desa_info LIMIT 1');
$desa = $stmt->fetch(PDO::FETCH_ASSOC);

// Handle Search
$result = null;
$error = null;
$search_performed = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $captcha = $_POST['captcha'] ?? '';

    // Validate Captcha
    if (!isset($_SESSION['captcha_text']) || strtolower($captcha) !== strtolower($_SESSION['captcha_text'])) {
        $error = 'Kode Captcha Salah/Kadaluarsa. Silakan coba lagi.';
    } elseif (empty($nama)) {
        $error = 'Nama Penerima Manfaat harus diisi.';
    } else {
        $search_performed = true;

        try {
            // Search in usulan_bantuan and penduduk
            $stmt = $pdo->prepare('
                SELECT u.*, p.tanggal_lahir, p.jenis_kelamin 
                FROM ' . DB_PREFIX . 'usulan_bantuan u
                LEFT JOIN ' . DB_PREFIX . "penduduk p ON u.nik = p.nik
                WHERE u.nama_lengkap LIKE ? AND u.status IN ('disetujui', 'selesai')
                ORDER BY u.tanggal_usulan DESC
            ");
            $stmt->execute(['%' . $nama . '%']);
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $error = 'Terjadi kesalahan sistem: ' . $e->getMessage();
        }
    }
}

// Function to calculate age
function calculateAge($birthday)
{
    if (!$birthday)
        return '-';
    $birthDate = new DateTime($birthday);
    $today = new DateTime('today');
    return $birthDate->diff($today)->y;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Bansos - Kementerian Sosial RI Replica</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        :root {
            --kemensos-blue: #004d99;
            --kemensos-red: #cc0000;
            --kemensos-grey: #f8f9fa;
        }
        body { background-color: #e9ecef; font-family: Arial, sans-serif; }
        
        .top-navbar {
            background-color: var(--kemensos-blue);
            border-bottom: 4px solid var(--kemensos-red);
            padding: 10px 0;
            color: white;
        }
        
        .main-container { max-width: 900px; margin-top: -30px; position: relative; z-index: 10; }
        
        .hero-banner {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://cekbansos.kemensos.go.id/static/media/bg_main.8732e652.png');
            background-size: cover;
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
        }

        .search-box {
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .box-header {
            background-color: #eee;
            padding: 15px 20px;
            border-bottom: 1px solid #ddd;
            font-weight: bold;
            color: #333;
            text-transform: uppercase;
            font-size: 0.9rem;
        }

        .form-label { font-size: 0.8rem; font-weight: bold; color: #555; }
        .form-select, .form-control { border-radius: 4px; border: 1px solid #ccc; background-color: #fafafa; }
        .form-select:disabled { background-color: #e9ecef; }
        
        .btn-search {
            background-color: var(--kemensos-blue);
            border: none;
            color: white;
            font-weight: bold;
            padding: 10px;
            width: 100%;
            border-radius: 4px;
            text-transform: uppercase;
        }
        .btn-search:hover { background-color: #003366; color: white; }

        .captcha-box { border: 1px solid #ced4da; border-radius: 4px; padding: 5px; }

        .result-table {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-top: 20px;
        }
        .table thead { background-color: var(--kemensos-blue); color: white; }
        .table th { font-weight: normal; font-size: 0.85rem; }
        .table td { font-size: 0.85rem; }
        
        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: bold;
            text-transform: uppercase;
        }
        .text-blue { color: var(--kemensos-blue); }
        .text-red { color: var(--kemensos-red); }
    </style>
</head>
<body>

    <!-- Top Nav -->
    <nav class="top-navbar shadow-sm">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <img src="https://cekbansos.kemensos.go.id/static/media/logo_kemensos.86644f6f.png" height="40" class="me-3" alt="Logo">
                <div class="lh-1">
                    <div class="fw-bold h5 mb-0">CEK BANSOS</div>
                    <small>Republik Indonesia</small>
                </div>
            </div>
            <div>
                <a href="index.php" class="btn btn-sm btn-outline-light rounded-pill px-3">BERANDA</a>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <div class="hero-banner">
        <div>
            <h1 class="fw-bold">Pencarian Data PM (Penerima Manfaat) Bansos</h1>
            <p>Sistem pencarian data terpadu kesejahteraan sosial</p>
        </div>
    </div>

    <!-- Main Container -->
    <div class="container main-container pb-5">
        <div class="search-box">
            <div class="box-header">WILAYAH PM (PENERIMA MANFAAT)</div>
            <form method="POST">
                <div class="p-4">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">PROVINSI</label>
                            <select class="form-select" disabled>
                                <option><?php echo strtoupper($desa['provinsi'] ?? '-'); ?></option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">KABUPATEN/KOTA</label>
                            <select class="form-select" disabled>
                                <option><?php echo strtoupper($desa['kabupaten'] ?? '-'); ?></option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">KECAMATAN</label>
                            <select class="form-select" disabled>
                                <option><?php echo strtoupper($desa['kecamatan'] ?? '-'); ?></option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">DESA</label>
                            <select class="form-select" disabled>
                                <option><?php echo strtoupper($desa['nama_desa'] ?? '-'); ?></option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="box-header" style="border-top: 1px solid #ddd;">NAMA PM (PENERIMA MANFAAT)</div>
                <div class="p-4">
                    <div class="row g-4 d-flex align-items-end">
                        <div class="col-md-12">
                            <label class="form-label text-red">NAMA SESUAI KTP</label>
                            <input type="text" name="nama" class="form-control" placeholder="Masukan Nama Penerima" value="<?php echo htmlspecialchars($_POST['nama'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label text-blue">HURUF KODE (CAPTCHA)</label>
                            <div class="d-flex align-items-center gap-2">
                                <div class="captcha-box bg-white">
                                    <img src="?page=captcha" alt="Captcha" style="height: 40px;">
                                </div>
                                <input type="text" name="captcha" class="form-control" placeholder="Ketik huruf di atas" maxlength="6" required autocomplete="off">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <button type="submit" class="btn btn-search">
                                <i class="fas fa-search me-2"></i> CARI DATA
                            </button>
                        </div>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-danger mt-3 small py-2">
                            <i class="fas fa-exclamation-circle me-1"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Result Section -->
        <?php if ($search_performed && !$error): ?>
            <div class="result-table animate__animated animate__fadeIn">
                <div class="box-header text-blue"><i class="fas fa-info-circle me-2"></i> HASIL PENCARIAN</div>
                
                <?php if (empty($result)): ?>
                    <div class="p-5 text-center text-muted">
                        <i class="fas fa-folder-open fa-3x mb-3 opacity-25"></i>
                        <p>TIDAK DITEMUKAN PESERTA PM (PENERIMA MANFAAT)</p>
                        <small>Pastikan nama yang diinput sesuai dengan data di KTP.</small>
                    </div>
                <?php else: ?>
                    <div class="table-responsive p-3">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead>
                                <tr class="text-center">
                                    <th>Provinsi</th>
                                    <th>Kabupaten</th>
                                    <th>Kecamatan</th>
                                    <th>Desa</th>
                                    <th>Nama PM</th>
                                    <th>Umur</th>
                                    <th>Bantuan</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($result as $row): ?>
                                    <tr>
                                        <td><?php echo strtoupper($desa['provinsi'] ?? '-'); ?></td>
                                        <td><?php echo strtoupper($desa['kabupaten'] ?? '-'); ?></td>
                                        <td><?php echo strtoupper($desa['kecamatan'] ?? '-'); ?></td>
                                        <td><?php echo strtoupper($desa['nama_desa'] ?? '-'); ?></td>
                                        <td class="fw-bold"><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                        <td class="text-center"><?php echo calculateAge($row['tanggal_lahir']); ?></td>
                                        <td><span class="status-badge bg-primary text-white"><?php echo strtoupper(str_replace('_', ' ', $row['kategori_bantuan'])); ?></span></td>
                                        <td class="text-center"><span class="status-badge bg-success text-white">PENERIMA</span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="p-3 pt-0 text-muted small">
                         <i class="fas fa-history me-1"></i> Data diperbaharui per tanggal <?php echo date('d/m/Y'); ?>.
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <footer class="text-center text-muted py-4 small">
        Copyright © <?php echo date('Y'); ?> Kementerian Sosial Republik Indonesia
    </footer>

</body>
</html>
