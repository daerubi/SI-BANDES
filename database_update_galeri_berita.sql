-- ============================================
-- SI-BANDES Database Update
-- Adding Gallery, News, and Contact Features
-- ============================================

-- Table: galeri (Gallery/Documentation)
CREATE TABLE IF NOT EXISTS `galeri` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) NOT NULL,
  `kategori` enum('kegiatan','infrastruktur','bantuan','lainnya') DEFAULT 'kegiatan',
  `tanggal_foto` date DEFAULT NULL,
  `lokasi` varchar(255) DEFAULT NULL,
  `uploaded_by` int(11) DEFAULT NULL,
  `status` enum('draft','published') DEFAULT 'published',
  `views` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_kategori` (`kategori`),
  KEY `idx_status` (`status`),
  KEY `idx_uploaded_by` (`uploaded_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: berita (News/Information)
CREATE TABLE IF NOT EXISTS `berita` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `konten` text NOT NULL,
  `ringkasan` varchar(500) DEFAULT NULL,
  `gambar_utama` varchar(255) DEFAULT NULL,
  `kategori` enum('pengumuman','kegiatan','informasi','bantuan') DEFAULT 'informasi',
  `penulis_id` int(11) DEFAULT NULL,
  `status` enum('draft','published','archived') DEFAULT 'draft',
  `is_featured` tinyint(1) DEFAULT 0,
  `views` int(11) DEFAULT 0,
  `published_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_kategori` (`kategori`),
  KEY `idx_status` (`status`),
  KEY `idx_penulis` (`penulis_id`),
  KEY `idx_featured` (`is_featured`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: kontak_saran (Contact & Suggestions)
CREATE TABLE IF NOT EXISTS `kontak_saran` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `nomor_hp` varchar(20) DEFAULT NULL,
  `jenis` enum('saran','kritik','pertanyaan','pengaduan','lainnya') DEFAULT 'saran',
  `subjek` varchar(255) NOT NULL,
  `pesan` text NOT NULL,
  `status` enum('baru','dibaca','diproses','selesai') DEFAULT 'baru',
  `balasan` text DEFAULT NULL,
  `dibalas_oleh` int(11) DEFAULT NULL,
  `dibalas_pada` datetime DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_jenis` (`jenis`),
  KEY `idx_status` (`status`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample data for gallery
INSERT INTO `galeri` (`judul`, `deskripsi`, `foto`, `kategori`, `tanggal_foto`, `lokasi`, `uploaded_by`, `status`) VALUES
('Penyaluran Bantuan Sosial', 'Kegiatan penyaluran bantuan sosial kepada warga yang membutuhkan', 'sample_bantuan.jpg', 'bantuan', '2025-01-15', 'Balai Desa', 1, 'published'),
('Pembangunan Jalan Desa', 'Dokumentasi pembangunan infrastruktur jalan desa', 'sample_infrastruktur.jpg', 'infrastruktur', '2025-01-10', 'RT 02 RW 03', 1, 'published'),
('Musyawarah Desa', 'Kegiatan musyawarah desa membahas program bantuan', 'sample_kegiatan.jpg', 'kegiatan', '2025-01-05', 'Balai Desa', 1, 'published');

-- Insert sample data for news
INSERT INTO `berita` (`judul`, `slug`, `konten`, `ringkasan`, `gambar_utama`, `kategori`, `penulis_id`, `status`, `is_featured`, `published_at`) VALUES
('Pembukaan Pendaftaran Bantuan Sosial 2025', 'pembukaan-pendaftaran-bantuan-sosial-2025', 
'<p>Pemerintah Desa dengan ini mengumumkan pembukaan pendaftaran program bantuan sosial tahun 2025. Program ini ditujukan untuk membantu warga yang membutuhkan.</p><p>Persyaratan:<br>1. KTP Asli<br>2. Kartu Keluarga<br>3. Surat Keterangan Tidak Mampu</p><p>Pendaftaran dapat dilakukan secara online melalui sistem SI-BANDES atau datang langsung ke kantor desa.</p>', 
'Pendaftaran bantuan sosial 2025 dibuka untuk warga yang memenuhi syarat. Daftar sekarang!', 
'berita_bantuan.jpg', 'pengumuman', 1, 'published', 1, '2025-01-20 08:00:00'),

('Kegiatan Gotong Royong Pembersihan Lingkungan', 'kegiatan-gotong-royong-pembersihan-lingkungan',
'<p>Pada hari Minggu, 14 Januari 2025, warga desa mengadakan kegiatan gotong royong pembersihan lingkungan. Kegiatan ini diikuti oleh lebih dari 100 warga dari berbagai RT/RW.</p><p>Kegiatan dimulai pukul 07.00 WIB dan berlangsung hingga pukul 11.00 WIB. Hasil dari kegiatan ini adalah lingkungan desa yang lebih bersih dan sehat.</p>',
'Warga desa kompak melakukan gotong royong pembersihan lingkungan dengan antusias',
'kegiatan_gotong.jpg', 'kegiatan', 1, 'published', 0, '2025-01-15 10:00:00'),

('Informasi Jadwal Pelayanan Administrasi Desa', 'informasi-jadwal-pelayanan-administrasi-desa',
'<p>Kantor Desa melayani administrasi kependudukan setiap hari Senin - Jumat, pukul 08.00 - 14.00 WIB.</p><p>Layanan yang tersedia:<br>- Pembuatan KTP<br>- Kartu Keluarga<br>- Surat Keterangan<br>- Akta Kelahiran<br>- Dan lain-lain</p><p>Untuk informasi lebih lanjut, hubungi kantor desa.</p>',
'Jadwal dan informasi layanan administrasi desa untuk warga',
'info_layanan.jpg', 'informasi', 1, 'published', 0, '2025-01-10 09:00:00');

-- Insert sample contact/suggestions
INSERT INTO `kontak_saran` (`nama`, `email`, `nomor_hp`, `jenis`, `subjek`, `pesan`, `status`) VALUES
('Budi Santoso', 'budi@example.com', '081234567890', 'saran', 'Saran Perbaikan Jalan', 'Mohon diperbaiki jalan di RT 03 yang sudah rusak parah', 'baru'),
('Siti Aminah', 'siti@example.com', '081234567891', 'pertanyaan', 'Pertanyaan Tentang Bantuan', 'Bagaimana cara mendaftar bantuan sosial?', 'baru');

-- ============================================
-- End of Database Update
-- ============================================
