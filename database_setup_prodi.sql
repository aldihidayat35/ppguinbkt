-- Membuat tabel prodi untuk CRUD Prodi
CREATE TABLE IF NOT EXISTS `prodi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kampus` varchar(100) NOT NULL COMMENT 'Nama kampus',
  `kode_pt` varchar(20) NOT NULL COMMENT 'Kode perguruan tinggi',
  `program_studi` varchar(200) NOT NULL COMMENT 'Nama program studi',
  `jenjang` varchar(50) NOT NULL COMMENT 'Jenjang pendidikan (D3, D4, S1, S2, S3)',
  `kode_prodi` varchar(20) NOT NULL COMMENT 'Kode program studi (unique)',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_prodi` (`kode_prodi`),
  KEY `idx_kampus` (`kampus`),
  KEY `idx_jenjang` (`jenjang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabel data program studi';

-- Insert sample data
INSERT INTO `prodi` (`kampus`, `kode_pt`, `program_studi`, `jenjang`, `kode_prodi`) VALUES
('UIN Banten', '001001', 'Teknik Informatika', 'S1', 'TI001'),
('UIN Banten', '001001', 'Sistem Informasi', 'S1', 'SI001'),
('UIN Banten', '001001', 'Pendidikan Agama Islam', 'S1', 'PAI001'),
('UIN Banten', '001001', 'Pendidikan Bahasa Inggris', 'S1', 'PBI001'),
('UIN Banten', '001001', 'Manajemen', 'S1', 'MJ001'),
('UIN Banten', '001001', 'Akuntansi', 'S1', 'AK001'),
('UIN Banten', '001001', 'Ilmu Al-Quran dan Tafsir', 'S1', 'IAT001'),
('UIN Banten', '001001', 'Teknik Informatika', 'S2', 'TI002'),
('UIN Banten', '001001', 'Pendidikan Agama Islam', 'S2', 'PAI002');
