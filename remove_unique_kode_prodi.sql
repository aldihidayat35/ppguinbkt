-- Migration script untuk menghapus UNIQUE constraint pada kolom kode_prodi
-- Jalankan script ini di phpMyAdmin atau MySQL client

-- Hapus UNIQUE constraint pada kode_prodi
ALTER TABLE `prodi` DROP INDEX `kode_prodi`;

-- Tetap buat index biasa untuk performa pencarian (tanpa UNIQUE)
ALTER TABLE `prodi` ADD INDEX `idx_kode_prodi` (`kode_prodi`);

-- Update comment untuk menjelaskan perubahan
ALTER TABLE `prodi` MODIFY COLUMN `kode_prodi` varchar(20) NOT NULL COMMENT 'Kode program studi (dapat duplikat)';

-- Verifikasi struktur tabel setelah perubahan
-- SHOW CREATE TABLE `prodi`;
