-- SQL Script untuk implementasi fitur Tahun Ajar dan Batch
-- Jalankan script ini pada database uinbkt_smartppg

-- 1. Membuat tabel tahun_ajar
CREATE TABLE IF NOT EXISTS `tahun_ajar` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode` varchar(20) NOT NULL,
  `label` varchar(50) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_kode` (`kode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 2. Membuat tabel batch
CREATE TABLE IF NOT EXISTS `batch` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tahun_ajar_id` int(11) NOT NULL,
  `nama_batch` varchar(50) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_tahun_batch` (`tahun_ajar_id`, `nama_batch`),
  CONSTRAINT `fk_batch_tahun` FOREIGN KEY (`tahun_ajar_id`) REFERENCES `tahun_ajar` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 3. Alter tabel mahasiswa untuk menambah kolom tahun_ajar_id dan batch_id
ALTER TABLE `mahasiswa` 
  ADD COLUMN `tahun_ajar_id` int(11) NULL AFTER `mhs_tahun`,
  ADD COLUMN `batch_id` int(11) NULL AFTER `tahun_ajar_id`;

-- 4. Menambahkan foreign key constraint untuk tabel mahasiswa
ALTER TABLE `mahasiswa`
  ADD CONSTRAINT `fk_mhs_tahun` FOREIGN KEY (`tahun_ajar_id`) REFERENCES `tahun_ajar` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_mhs_batch` FOREIGN KEY (`batch_id`) REFERENCES `batch` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

-- 5. Insert data contoh (seeder)
INSERT INTO `tahun_ajar` (`kode`, `label`, `is_active`, `created_at`, `updated_at`) VALUES
('2024/2025', 'Tahun Ajar 2024/2025', 0, NOW(), NOW()),
('2025/2026', 'Tahun Ajar 2025/2026', 1, NOW(), NOW());

INSERT INTO `batch` (`tahun_ajar_id`, `nama_batch`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Gelombang 1', 0, NOW(), NOW()),
(1, 'Gelombang 2', 0, NOW(), NOW()),
(2, 'Gelombang 1', 1, NOW(), NOW()),
(2, 'Gelombang 2', 0, NOW(), NOW());

-- 6. Update data mahasiswa yang sudah ada untuk mengisi tahun_ajar_id dan batch_id berdasarkan tahun aktif
UPDATE `mahasiswa` 
SET `tahun_ajar_id` = (SELECT id FROM tahun_ajar WHERE is_active = 1 LIMIT 1),
    `batch_id` = (SELECT id FROM batch WHERE is_active = 1 LIMIT 1)
WHERE `tahun_ajar_id` IS NULL AND `batch_id` IS NULL;
