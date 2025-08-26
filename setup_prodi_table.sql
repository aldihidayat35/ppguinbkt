-- Script untuk membuat tabel prodi dan menambahkan data sample
-- Jalankan di phpMyAdmin atau MySQL client

-- Buat tabel prodi jika belum ada
CREATE TABLE IF NOT EXISTS `prodi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kampus` varchar(255) NOT NULL,
  `kode_pt` varchar(20) NOT NULL,
  `program_studi` varchar(255) NOT NULL,
  `jenjang` varchar(10) NOT NULL,
  `kode_prodi` varchar(20) NOT NULL UNIQUE,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_kode_prodi` (`kode_prodi`),
  KEY `idx_kampus` (`kampus`),
  KEY `idx_program_studi` (`program_studi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert data sample untuk testing
INSERT INTO `prodi` (`kampus`, `kode_pt`, `program_studi`, `jenjang`, `kode_prodi`) VALUES
('UIN Sunan Kalijaga Yogyakarta', '001001', 'Teknik Informatika', 'S1', 'TI001'),
('UIN Sunan Kalijaga Yogyakarta', '001001', 'Sistem Informasi', 'S1', 'SI001'),
('UIN Sunan Kalijaga Yogyakarta', '001001', 'Teknik Industri', 'S1', 'TIN001'),
('UIN Sunan Kalijaga Yogyakarta', '001001', 'Pendidikan Matematika', 'S1', 'PM001'),
('UIN Sunan Kalijaga Yogyakarta', '001001', 'Pendidikan Fisika', 'S1', 'PF001'),
('UIN Sunan Kalijaga Yogyakarta', '001001', 'Pendidikan Kimia', 'S1', 'PK001'),
('UIN Sunan Kalijaga Yogyakarta', '001001', 'Pendidikan Biologi', 'S1', 'PB001'),
('UIN Sunan Kalijaga Yogyakarta', '001001', 'Pendidikan Bahasa Arab', 'S1', 'PBA001'),
('UIN Sunan Kalijaga Yogyakarta', '001001', 'Pendidikan Bahasa Inggris', 'S1', 'PBI001'),
('UIN Sunan Kalijaga Yogyakarta', '001001', 'Pendidikan Agama Islam', 'S1', 'PAI001'),
('UIN Sunan Kalijaga Yogyakarta', '001001', 'Ilmu Al-Quran dan Tafsir', 'S1', 'IAT001'),
('UIN Sunan Kalijaga Yogyakarta', '001001', 'Ilmu Hadis', 'S1', 'IH001'),
('UIN Sunan Kalijaga Yogyakarta', '001001', 'Aqidah dan Filsafat Islam', 'S1', 'AFI001'),
('UIN Sunan Kalijaga Yogyakarta', '001001', 'Hukum Keluarga Islam', 'S1', 'HKI001'),
('UIN Sunan Kalijaga Yogyakarta', '001001', 'Perbandingan Agama', 'S1', 'PA002'),
('UIN Sunan Kalijaga Yogyakarta', '001001', 'Sosiologi Agama', 'S1', 'SA001'),
('UIN Sunan Kalijaga Yogyakarta', '001001', 'Psikologi', 'S1', 'PSI001'),
('UIN Sunan Kalijaga Yogyakarta', '001001', 'Bimbingan dan Konseling Islam', 'S1', 'BKI001'),
('UIN Sunan Kalijaga Yogyakarta', '001001', 'Komunikasi dan Penyiaran Islam', 'S1', 'KPI001'),
('UIN Sunan Kalijaga Yogyakarta', '001001', 'Manajemen Dakwah', 'S1', 'MD001'),
('UIN Sunan Kalijaga Yogyakarta', '001001', 'Pengembangan Masyarakat Islam', 'S1', 'PMI001'),
('UIN Sunan Kalijaga Yogyakarta', '001001', 'Ekonomi Islam', 'S1', 'EI001'),
('UIN Sunan Kalijaga Yogyakarta', '001001', 'Perbankan Syariah', 'S1', 'PS001'),
('UIN Sunan Kalijaga Yogyakarta', '001001', 'Akuntansi Syariah', 'S1', 'AS001'),
('UIN Sunan Kalijaga Yogyakarta', '001001', 'Manajemen Syariah', 'S1', 'MS001');

-- Tampilkan data yang sudah diinsert
SELECT * FROM `prodi` ORDER BY `program_studi` ASC;
