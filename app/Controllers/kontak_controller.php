<?php
/** Kontak & Saran Controller */

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['id'])) {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $nomor_hp = trim($_POST['nomor_hp']);
    $jenis = $_POST['jenis'];
    $subjek = trim($_POST['subjek']);
    $pesan = trim($_POST['pesan']);

    $errors = [];

    if (empty($nama) || empty($subjek) || empty($pesan)) {
        $errors[] = 'Nama, subjek, dan pesan harus diisi';
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare('INSERT INTO kontak_saran (nama, email, nomor_hp, jenis, subjek, pesan, ip_address) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([$nama, $email, $nomor_hp, $jenis, $subjek, $pesan, $_SERVER['REMOTE_ADDR']]);

            $_SESSION['success'] = 'Pesan Anda berhasil dikirim! Terima kasih atas masukan Anda.';
            header('Location: ?page=kontak');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Gagal mengirim pesan: ' . $e->getMessage();
        }
    }

    $_SESSION['errors'] = $errors;
}

// Admin: Handle reply
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id']) && in_array($userRole, ['super_admin', 'admin'])) {
    $id = (int) $_POST['id'];
    $balasan = trim($_POST['balasan']);
    $status = $_POST['status'];

    try {
        $stmt = $pdo->prepare('UPDATE kontak_saran SET balasan = ?, status = ?, dibalas_oleh = ?, dibalas_pada = NOW() WHERE id = ?');
        $stmt->execute([$balasan, $status, $_SESSION['user']['id'], $id]);

        $_SESSION['success'] = 'Balasan berhasil disimpan!';
        header('Location: ?page=kontak&admin=1');
        exit;
    } catch (PDOException $e) {
        $_SESSION['errors'] = ['Gagal menyimpan balasan: ' . $e->getMessage()];
    }
}

// Admin: Get all messages
$isAdmin = in_array($userRole, ['super_admin', 'admin']);
if ($isAdmin && isset($_GET['admin'])) {
    $status_filter = $_GET['status'] ?? '';
    $jenis_filter = $_GET['jenis'] ?? '';

    $where = [];
    $params = [];

    if ($status_filter) {
        $where[] = 'status = ?';
        $params[] = $status_filter;
    }

    if ($jenis_filter) {
        $where[] = 'jenis = ?';
        $params[] = $jenis_filter;
    }

    $whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $stmt = $pdo->prepare("SELECT k.*, u.nama_lengkap as dibalas_oleh_nama 
                           FROM kontak_saran k 
                           LEFT JOIN users u ON k.dibalas_oleh = u.id 
                           $whereClause 
                           ORDER BY k.created_at DESC");
    $stmt->execute($params);
    $kontakItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get detail if viewing
    $detailData = null;
    if (isset($_GET['view'])) {
        $viewId = (int) $_GET['view'];
        $stmt = $pdo->prepare('SELECT k.*, u.nama_lengkap as dibalas_oleh_nama 
                               FROM kontak_saran k 
                               LEFT JOIN users u ON k.dibalas_oleh = u.id 
                               WHERE k.id = ?');
        $stmt->execute([$viewId]);
        $detailData = $stmt->fetch(PDO::FETCH_ASSOC);

        // Mark as read
        if ($detailData && $detailData['status'] === 'baru') {
            $pdo->prepare('UPDATE kontak_saran SET status = ? WHERE id = ?')->execute(['dibaca', $viewId]);
        }
    }
}
?>
