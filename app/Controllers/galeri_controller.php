<?php

/**
 * Galeri Controller
 * Handles gallery/documentation management
 */

// Check if user is logged in for admin functions
$isAdmin = in_array($userRole, ['super_admin', 'admin', 'operator']);

// Handle AJAX requests
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id']) && $isAdmin) {
    checkRole(['super_admin', 'admin', 'operator']);

    $id = (int) $_GET['id'];

    // Get file info before delete
    $stmt = $pdo->prepare('SELECT foto FROM ' . DB_PREFIX . 'galeri WHERE id = ?');
    $stmt->execute([$id]);
    $galeri = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($galeri) {
        // Delete file
        $filePath = __DIR__ . '/../../storage/uploads/galeri/' . $galeri['foto'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        // Delete from database
        $stmt = $pdo->prepare('DELETE FROM ' . DB_PREFIX . 'galeri WHERE id = ?');
        $stmt->execute([$id]);

        $_SESSION['success'] = 'Galeri berhasil dihapus!';
    }

    header('Location: ?page=galeri');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $isAdmin) {
    checkRole(['super_admin', 'admin', 'operator']);

    $judul = trim($_POST['judul']);
    $deskripsi = trim($_POST['deskripsi']);
    $kategori = $_POST['kategori'];
    $tanggal_foto = $_POST['tanggal_foto'];
    $lokasi = trim($_POST['lokasi']);
    $status = $_POST['status'] ?? 'published';

    $errors = [];

    // Validate
    if (empty($judul)) {
        $errors[] = 'Judul harus diisi';
    }

    // Handle file upload
    $fotoName = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../../storage/uploads/galeri/';

        // Create directory if not exists
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileExt = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $allowedExts = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($fileExt, $allowedExts)) {
            $errors[] = 'Format file tidak didukung. Gunakan JPG, PNG, atau GIF';
        } elseif ($_FILES['foto']['size'] > 5 * 1024 * 1024) {
            $errors[] = 'Ukuran file maksimal 5MB';
        } else {
            $fotoName = 'galeri_' . time() . '_' . uniqid() . '.' . $fileExt;
            $uploadPath = $uploadDir . $fotoName;

            if (!move_uploaded_file($_FILES['foto']['tmp_name'], $uploadPath)) {
                $errors[] = 'Gagal mengupload file';
            }
        }
    } elseif (!isset($_POST['id'])) {
        $errors[] = 'Foto harus diupload';
    }

    if (empty($errors)) {
        try {
            if (isset($_POST['id']) && !empty($_POST['id'])) {
                // Update
                $id = (int) $_POST['id'];

                if ($fotoName) {
                    // Delete old file
                    $stmt = $pdo->prepare('SELECT foto FROM ' . DB_PREFIX . 'galeri WHERE id = ?');
                    $stmt->execute([$id]);
                    $oldGaleri = $stmt->fetch(PDO::FETCH_ASSOC);
                    if ($oldGaleri && file_exists(__DIR__ . '/../../storage/uploads/galeri/' . $oldGaleri['foto'])) {
                        unlink(__DIR__ . '/../../storage/uploads/galeri/' . $oldGaleri['foto']);
                    }

                    $stmt = $pdo->prepare('UPDATE ' . DB_PREFIX . 'galeri SET judul = ?, deskripsi = ?, foto = ?, kategori = ?, tanggal_foto = ?, lokasi = ?, status = ? WHERE id = ?');
                    $stmt->execute([$judul, $deskripsi, $fotoName, $kategori, $tanggal_foto, $lokasi, $status, $id]);
                } else {
                    $stmt = $pdo->prepare('UPDATE ' . DB_PREFIX . 'galeri SET judul = ?, deskripsi = ?, kategori = ?, tanggal_foto = ?, lokasi = ?, status = ? WHERE id = ?');
                    $stmt->execute([$judul, $deskripsi, $kategori, $tanggal_foto, $lokasi, $status, $id]);
                }

                $_SESSION['success'] = 'Galeri berhasil diupdate!';
            } else {
                // Insert
                $stmt = $pdo->prepare('INSERT INTO ' . DB_PREFIX . 'galeri (judul, deskripsi, foto, kategori, tanggal_foto, lokasi, uploaded_by, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
                $stmt->execute([$judul, $deskripsi, $fotoName, $kategori, $tanggal_foto, $lokasi, $_SESSION['user']['id'], $status]);

                $_SESSION['success'] = 'Galeri berhasil ditambahkan!';
            }

            header('Location: ?page=galeri');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }

    $_SESSION['errors'] = $errors;
}

// Get galeri data
$search = $_GET['search'] ?? '';
$kategori_filter = $_GET['kategori'] ?? '';
$page_num = isset($_GET['p']) ? max(1, (int) $_GET['p']) : 1;
$perPage = 12;
$offset = ($page_num - 1) * $perPage;

$where = [];
$params = [];

// For public view, only show published
if (!$isAdmin) {
    $where[] = 'g.status = ?';
    $params[] = 'published';
}

if ($search) {
    $where[] = '(judul LIKE ? OR deskripsi LIKE ? OR lokasi LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($kategori_filter) {
    $where[] = 'kategori = ?';
    $params[] = $kategori_filter;
}

$whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Get total count
$stmt = $pdo->prepare('SELECT COUNT(*) FROM ' . DB_PREFIX . "galeri g $whereClause");
$stmt->execute($params);
$totalItems = $stmt->fetchColumn();
$totalPages = ceil($totalItems / $perPage);

// Get galeri items
$stmt = $pdo->prepare('SELECT g.*, u.nama_lengkap as uploader_name 
                       FROM ' . DB_PREFIX . 'galeri g 
                       LEFT JOIN ' . DB_PREFIX . "users u ON g.uploaded_by = u.id 
                       $whereClause 
                       ORDER BY g.created_at DESC 
                       LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$galeriItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get edit data if editing
$editData = null;
if (isset($_GET['edit']) && !empty($_GET['edit'])) {
    $editId = (int) $_GET['edit'];
    $stmt = $pdo->prepare('SELECT * FROM ' . DB_PREFIX . 'galeri WHERE id = ?');
    $stmt->execute([$editId]);
    $editData = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
