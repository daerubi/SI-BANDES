<?php

/**
 * Berita Controller
 * Handles news and information management
 */

// Check if user is logged in for admin functions
$isAdmin = in_array($userRole, ['super_admin', 'admin', 'operator']);

// Handle delete action
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id']) && $isAdmin) {
    $id = (int) $_GET['id'];

    // Get image before delete
    $stmt = $pdo->prepare('SELECT gambar_utama FROM ' . DB_PREFIX . 'berita WHERE id = ?');
    $stmt->execute([$id]);
    $berita = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($berita && $berita['gambar_utama']) {
        $filePath = __DIR__ . '/../../storage/uploads/berita/' . $berita['gambar_utama'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    $stmt = $pdo->prepare('DELETE FROM ' . DB_PREFIX . 'berita WHERE id = ?');
    $stmt->execute([$id]);

    $_SESSION['success'] = 'Berita berhasil dihapus!';
    header('Location: ?page=berita_admin');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $isAdmin) {
    $judul = trim($_POST['judul']);
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $_POST['judul'])));
    $konten = $_POST['konten'];
    $ringkasan = trim($_POST['ringkasan']);
    $kategori = $_POST['kategori'];
    $status = $_POST['status'] ?? 'draft';
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;

    $errors = [];

    if (empty($judul)) {
        $errors[] = 'Judul harus diisi';
    }
    if (empty($konten)) {
        $errors[] = 'Konten harus diisi';
    }

    // Handle image upload
    $gambarName = null;
    if (isset($_FILES['gambar_utama']) && $_FILES['gambar_utama']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../../storage/uploads/berita/';

        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileExt = strtolower(pathinfo($_FILES['gambar_utama']['name'], PATHINFO_EXTENSION));
        $allowedExts = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($fileExt, $allowedExts)) {
            $errors[] = 'Format gambar tidak didukung';
        } elseif ($_FILES['gambar_utama']['size'] > 5 * 1024 * 1024) {
            $errors[] = 'Ukuran gambar maksimal 5MB';
        } else {
            $gambarName = 'berita_' . time() . '_' . uniqid() . '.' . $fileExt;
            $uploadPath = $uploadDir . $gambarName;

            if (!move_uploaded_file($_FILES['gambar_utama']['tmp_name'], $uploadPath)) {
                $errors[] = 'Gagal mengupload gambar';
            }
        }
    }

    if (empty($errors)) {
        try {
            if (isset($_POST['id']) && !empty($_POST['id'])) {
                // Update
                $id = (int) $_POST['id'];

                if ($gambarName) {
                    // Delete old image
                    $stmt = $pdo->prepare('SELECT gambar_utama FROM ' . DB_PREFIX . 'berita WHERE id = ?');
                    $stmt->execute([$id]);
                    $oldBerita = $stmt->fetch(PDO::FETCH_ASSOC);
                    if ($oldBerita && $oldBerita['gambar_utama'] && file_exists(__DIR__ . '/../../storage/uploads/berita/' . $oldBerita['gambar_utama'])) {
                        unlink(__DIR__ . '/../../storage/uploads/berita/' . $oldBerita['gambar_utama']);
                    }

                    $stmt = $pdo->prepare('UPDATE ' . DB_PREFIX . 'berita SET judul = ?, slug = ?, konten = ?, ringkasan = ?, gambar_utama = ?, kategori = ?, status = ?, is_featured = ?, published_at = ? WHERE id = ?');
                    $publishedAt = $status === 'published' ? date('Y-m-d H:i:s') : null;
                    $stmt->execute([$judul, $slug, $konten, $ringkasan, $gambarName, $kategori, $status, $is_featured, $publishedAt, $id]);
                } else {
                    $stmt = $pdo->prepare('UPDATE ' . DB_PREFIX . 'berita SET judul = ?, slug = ?, konten = ?, ringkasan = ?, kategori = ?, status = ?, is_featured = ?, published_at = ? WHERE id = ?');
                    $publishedAt = $status === 'published' ? date('Y-m-d H:i:s') : null;
                    $stmt->execute([$judul, $slug, $konten, $ringkasan, $kategori, $status, $is_featured, $publishedAt, $id]);
                }

                $_SESSION['success'] = 'Berita berhasil diupdate!';
            } else {
                // Insert
                $publishedAt = $status === 'published' ? date('Y-m-d H:i:s') : null;
                $stmt = $pdo->prepare('INSERT INTO ' . DB_PREFIX . 'berita (judul, slug, konten, ringkasan, gambar_utama, kategori, penulis_id, status, is_featured, published_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
                $stmt->execute([$judul, $slug, $konten, $ringkasan, $gambarName, $kategori, $_SESSION['user']['id'], $status, $is_featured, $publishedAt]);

                $_SESSION['success'] = 'Berita berhasil ditambahkan!';
            }

            header('Location: ?page=berita_admin');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }

    $_SESSION['errors'] = $errors;
}

// Get berita data
$search = $_GET['search'] ?? '';
$kategori_filter = $_GET['kategori'] ?? '';
$page_num = isset($_GET['p']) ? max(1, (int) $_GET['p']) : 1;
$perPage = 10;
$offset = ($page_num - 1) * $perPage;

$where = [];
$params = [];

// For public view, only show published
if (!$isAdmin) {
    $where[] = 'b.status = ?';
    $params[] = 'published';
}

if ($search) {
    $where[] = '(judul LIKE ? OR konten LIKE ? OR ringkasan LIKE ?)';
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
$stmt = $pdo->prepare('SELECT COUNT(*) FROM ' . DB_PREFIX . "berita b $whereClause");
$stmt->execute($params);
$totalItems = $stmt->fetchColumn();
$totalPages = ceil($totalItems / $perPage);

// Get berita items
$stmt = $pdo->prepare('SELECT b.*, u.nama_lengkap as penulis_name 
                       FROM ' . DB_PREFIX . 'berita b 
                       LEFT JOIN ' . DB_PREFIX . "users u ON b.penulis_id = u.id 
                       $whereClause 
                       ORDER BY b.is_featured DESC, b.published_at DESC, b.created_at DESC 
                       LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$beritaItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get edit data if editing
$editData = null;
if (isset($_GET['edit']) && !empty($_GET['edit']) && $isAdmin) {
    $editId = (int) $_GET['edit'];
    $stmt = $pdo->prepare('SELECT * FROM ' . DB_PREFIX . 'berita WHERE id = ?');
    $stmt->execute([$editId]);
    $editData = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Get single berita for detail view
$beritaDetail = null;
if (isset($_GET['slug']) && !empty($_GET['slug'])) {
    $slug = $_GET['slug'];
    $stmt = $pdo->prepare('SELECT b.*, u.nama_lengkap as penulis_name FROM ' . DB_PREFIX . 'berita b LEFT JOIN ' . DB_PREFIX . 'users u ON b.penulis_id = u.id WHERE b.slug = ? AND b.status = ?');
    $stmt->execute([$slug, 'published']);
    $beritaDetail = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($beritaDetail) {
        // Increment views
        $pdo->prepare('UPDATE ' . DB_PREFIX . 'berita SET views = views + 1 WHERE id = ?')->execute([$beritaDetail['id']]);
    }
}
?>
