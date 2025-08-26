-- Membuat tabel wilayah untuk CRUD Wilayah
-- Eksekusi script ini di database MySQL

CREATE TABLE IF NOT EXISTS `wilayah` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_kecamatan` varchar(20) NOT NULL,
  `provinsi` varchar(100) NOT NULL,
  `kabupaten` varchar(100) NOT NULL,
  `kecamatan` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_id_kecamatan` (`id_kecamatan`),
  KEY `idx_provinsi` (`provinsi`),
  KEY `idx_kabupaten` (`kabupaten`),
  KEY `idx_kecamatan` (`kecamatan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Menambahkan beberapa data contoh
INSERT INTO `wilayah` (`id_kecamatan`, `provinsi`, `kabupaten`, `kecamatan`) VALUES
('3201010', 'Jawa Barat', 'Bogor', 'Nanggung'),
('3201020', 'Jawa Barat', 'Bogor', 'Leuwiliang'),
('3201030', 'Jawa Barat', 'Bogor', 'Leuwisadeng'),
('3201040', 'Jawa Barat', 'Bogor', 'Pamijahan'),
('3201050', 'Jawa Barat', 'Bogor', 'Cibungbulang'),
('3173010', 'DKI Jakarta', 'Jakarta Selatan', 'Jagakarsa'),
('3173020', 'DKI Jakarta', 'Jakarta Selatan', 'Pasar Minggu'),
('3173030', 'DKI Jakarta', 'Jakarta Selatan', 'Cilandak'),
('3173040', 'DKI Jakarta', 'Jakarta Selatan', 'Pesanggrahan'),
('3173050', 'DKI Jakarta', 'Jakarta Selatan', 'Kebayoran Lama');
