-- SQL Script untuk menambahkan kolom surat_keterangan_sehat
-- ke tabel mahasiswa untuk sistem lapor diri PPG

-- Menambahkan kolom baru untuk link Google Drive surat keterangan sehat
ALTER TABLE `mahasiswa` 
ADD COLUMN `surat_keterangan_sehat` VARCHAR(255) NULL 
AFTER `foto_ktp`;

-- Memberikan komentar pada kolom baru
ALTER TABLE `mahasiswa` 
MODIFY COLUMN `surat_keterangan_sehat` VARCHAR(255) NULL 
COMMENT 'Link Google Drive untuk surat keterangan sehat dari dokter';

-- Menampilkan struktur tabel setelah perubahan
DESCRIBE `mahasiswa`;
