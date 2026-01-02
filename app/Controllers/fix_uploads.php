<?php
// Fix Uploads Folder for SI-BANDES
session_start();
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['admin', 'super_admin'])) {
    die('Akses ditolak.');
}

require_once __DIR__ . '/../../config/database.php';

$root = __DIR__ . '/../../';
$oldDir = $root . 'storage/uploads/';
$newDir = $root . 'uploads/';

echo '<h3>🛠️ Perbaikan Struktur Upload & Sinkronisasi Database</h3><hr>';

// 1. Inisialisasi Database
try {
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('Koneksi Database Gagal: ' . $e->getMessage());
}

// 2. Pastikan subfolder ada
$subs = ['ktp', 'kk', 'foto_rumah'];
if (!is_dir($newDir))
    mkdir($newDir, 0755, true);
foreach ($subs as $sub) {
    if (!is_dir($newDir . $sub)) {
        mkdir($newDir . $sub, 0755, true);
        echo "✅ Subfolder created: <b>$sub</b><br>";
    }
}

// 3. Migrasi File & Pembersihan
if (is_dir($oldDir)) {
    echo '📂 Menemukan folder lama: <b>storage/uploads/</b>. Memulai migrasi...<br>';
    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($oldDir),
        RecursiveIteratorIterator::LEAVES_ONLY
    );

    foreach ($files as $name => $file) {
        if (!$file->isDir()) {
            $filePath = $file->getRealPath();
            $fileName = $file->getFilename();

            // Tentukan subfolder berdasarkan nama (khusus file lama yang belum punya subfolder)
            $targetSub = '';
            if (strpos($fileName, '_ktp') !== false)
                $targetSub = 'ktp/';
            elseif (strpos($fileName, '_kk') !== false)
                $targetSub = 'kk/';
            elseif (strpos($fileName, '_ft_') !== false)
                $targetSub = 'foto_rumah/';

            $relativePath = substr($filePath, strlen(realpath($oldDir)) + 1);
            $targetPath = $newDir . (strpos($relativePath, '/') === false ? $targetSub : '') . $relativePath;

            if (!is_dir(dirname($targetPath))) {
                mkdir(dirname($targetPath), 0755, true);
            }

            if (copy($filePath, $targetPath)) {
                @unlink($filePath);  // Hapus setelah copy berhasil
                echo "➡️ Bermigrasi: $relativePath<br>";
            }
        }
    }

    // Coba hapus folder kosong
    function removeEmptyDirs($dir)
    {
        $files = array_diff(scandir($dir), array('.', '..'));
        foreach ($files as $file) {
            if (is_dir("$dir/$file"))
                removeEmptyDirs("$dir/$file");
        }
        if (count(array_diff(scandir($dir), array('.', '..'))) == 0)
            rmdir($dir);
    }

    removeEmptyDirs($oldDir);
    echo '✨ Folder <b>storage/uploads/</b> telah dibersihkan.<br>';
}

// 4. Sinkronisasi Link dengan Database
echo '<br>🔄 Mensinkronkan data database...<br>';
$updates = [
    'file_ktp' => 'ktp/',
    'file_kk' => 'kk/',
    'foto_rumah_depan' => 'foto_rumah/',
    'foto_rumah_dalam' => 'foto_rumah/'
];

foreach ($updates as $col => $prefix) {
    // Cari yang belum ada slasnya (berarti link lama)
    $sql = 'UPDATE ' . DB_PREFIX . "usulan_bantuan SET $col = CONCAT(?, $col) WHERE $col NOT LIKE '%/%' AND $col != '' AND $col IS NOT NULL";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$prefix]);
    echo "✅ Kolom <b>$col</b> diperbarui (" . $stmt->rowCount() . ' baris).<br>';
}

// 5. Create .htaccess keamanan
$htaccess = "# Allow basic image/pdf files and deny others for security\n"
    . "<FilesMatch \"\.(jpg|jpeg|png|gif|pdf)\$\">\n"
    . "    Order Allow,Deny\n"
    . "    Allow from all\n"
    . "</FilesMatch>\n"
    . "Options -Indexes\n"
    . "<FilesMatch \"\.(php|php5|phtml|sh|py|pl|cgi)\$\">\n"
    . "    Order Deny,Allow\n"
    . "    Deny from all\n"
    . '</FilesMatch>';
file_put_contents($newDir . '.htaccess', $htaccess);

echo '<br>🚀 <b>Selesai!</b> Semua file telah berada di tempat yang sesuai dan database telah sinkron.<br>';
echo "<br><a href='../../index.php?page=settings' class='btn btn-primary'>Kembali ke Pengaturan</a>";
?>
