# Dokumentasi Fitur Tahun Ajar & Batch - Smart PPG UIN BKT

## Overview
Fitur ini memungkinkan admin untuk mengelola Tahun Ajar dan Batch/Tahap, serta mengatur mana yang aktif. Saat mahasiswa melakukan registrasi baru, nilai tahun dan batch akan otomatis mengikuti konfigurasi aktif dari admin.

## Instalasi & Setup

### 1. Jalankan Script Database
Jalankan script SQL yang ada di file `database_update_tahun_batch.sql` pada database `uinbkt_smartppg`:

```sql
-- Buka phpMyAdmin atau MySQL client dan jalankan script tersebut
```

### 2. Akses Menu Admin
- Login sebagai admin
- Navigasi ke menu: **Setting** → **Tahun Ajar & Batch**
- URL: `http://localhost/uinbkt.smartppg.com/admin/setting/tahun-batch`

## Fitur Utama

### A. Manajemen Tahun Ajar
1. **Menambah Tahun Ajar Baru**
   - Klik tombol "Tambah Tahun Ajar"
   - Isi form:
     - Kode: Contoh "2025/2026"
     - Label: Contoh "Tahun Ajar 2025/2026"
     - Centang "Aktifkan tahun ajar ini" jika ingin langsung diaktifkan
   - Klik "Simpan"

2. **Mengaktifkan Tahun Ajar**
   - Pada tabel Tahun Ajar, klik menu "Aksi" → "Set Aktif"
   - Tahun ajar lain akan otomatis dinonaktifkan

3. **Edit Tahun Ajar**
   - Klik menu "Aksi" → "Edit"
   - Ubah data sesuai kebutuhan
   - Klik "Simpan"

4. **Hapus Tahun Ajar**
   - Klik menu "Aksi" → "Hapus"
   - Konfirmasi penghapusan
   - **Catatan**: Tahun ajar tidak dapat dihapus jika:
     - Masih memiliki batch
     - Digunakan oleh mahasiswa

### B. Manajemen Batch
1. **Menambah Batch Baru**
   - Klik tab "Batch"
   - Klik tombol "Tambah Batch"
   - Isi form:
     - Pilih Tahun Ajar
     - Nama Batch: Contoh "Gelombang 1"
     - Centang "Aktifkan batch ini" jika ingin langsung diaktifkan
   - Klik "Simpan"

2. **Mengaktifkan Batch**
   - Pada tabel Batch, klik menu "Aksi" → "Set Aktif"
   - Batch lain dalam tahun ajar yang sama akan otomatis dinonaktifkan

3. **Filter Batch per Tahun Ajar**
   - Gunakan dropdown "Filter Tahun Ajar" untuk melihat batch tertentu
   - Pilih "Semua Tahun Ajar" untuk melihat semua batch

4. **Edit & Hapus Batch**
   - Proses sama dengan manajemen tahun ajar
   - **Catatan**: Batch tidak dapat dihapus jika digunakan oleh mahasiswa

## Aturan Bisnis

### Tahun Ajar
- Hanya **satu tahun ajar** yang boleh aktif dalam satu waktu
- Kode tahun ajar harus **unik**
- Mengaktifkan tahun ajar baru akan **otomatis menonaktifkan** tahun ajar lain

### Batch
- Hanya **satu batch** yang boleh aktif per tahun ajar dalam satu waktu
- Kombinasi (tahun_ajar_id, nama_batch) harus **unik**
- Mengaktifkan batch akan **otomatis menonaktifkan** batch lain di tahun ajar yang sama

### Registrasi Mahasiswa
- Registrasi mahasiswa **hanya dapat dilakukan** jika ada:
  - Tahun ajar yang aktif (is_active = 1)
  - Batch yang aktif (is_active = 1) pada tahun ajar tersebut
- Jika salah satu tidak tersedia, muncul pesan error:
  > "Registrasi sementara tidak tersedia. Tahun Ajar & Batch belum dikonfigurasi oleh admin."

## Dampak pada Registrasi Mahasiswa

### Sebelum Implementasi
```php
// Data mahasiswa hanya menggunakan mhs_tahun
'mhs_tahun' => date('Y')
```

### Setelah Implementasi
```php
// Data mahasiswa otomatis menggunakan konfigurasi aktif
'tahun_ajar_id' => $active_config->tahun_ajar_id,
'batch_id' => $active_config->batch_id,
'mhs_tahun' => date('Y') // Tetap dipertahankan untuk kompatibilitas
```

### Pesan Sukses Registrasi
Setelah registrasi berhasil, akan muncul pesan:
> "Mahasiswa berhasil ditambahkan. Tahun Ajar: Tahun Ajar 2025/2026, Batch: Gelombang 1"

## File yang Ditambahkan/Dimodifikasi

### File Baru
1. `database_update_tahun_batch.sql` - Script database
2. `application/models/TahunAjar_model.php` - Model tahun ajar
3. `application/models/Batch_model.php` - Model batch
4. `application/controllers/admin/SettingTahunBatch.php` - Controller admin
5. `application/views/admin/setting/tahun_batch_index.php` - View setting
6. `README_tahun_batch_feature.md` - Dokumentasi ini

### File yang Dimodifikasi
1. `application/config/routes.php` - Menambah routing baru
2. `application/controllers/Mahasiswa.php` - Update fungsi `create_user()`
3. `application/controllers/Welcome.php` - Menambah info konfigurasi aktif
4. `application/views/layout/partials/sidebar/_navs/_menu.php` - Menambah menu setting

### Struktur Database Baru
1. Tabel `tahun_ajar` - Menyimpan data tahun ajar
2. Tabel `batch` - Menyimpan data batch
3. Kolom baru di tabel `mahasiswa`:
   - `tahun_ajar_id` (INT, NULL)
   - `batch_id` (INT, NULL)

## Penggunaan untuk Developer

### Mengecek Konfigurasi Aktif
```php
$this->load->model('Batch_model');
$active_config = $this->Batch_model->get_active_configuration();

if ($active_config) {
    echo "Tahun Ajar: " . $active_config->tahun_ajar_label;
    echo "Batch: " . $active_config->nama_batch;
} else {
    echo "Tidak ada konfigurasi aktif";
}
```

### Mengecek Apakah Registrasi Tersedia
```php
$this->load->model('Batch_model');
$is_available = $this->Batch_model->is_registration_available();

if ($is_available) {
    // Tampilkan form registrasi
} else {
    // Tampilkan pesan tidak tersedia
}
```

### Validasi di Controller
```php
// Di controller registrasi
$this->load->model('Batch_model');
$active_config = $this->Batch_model->get_active_configuration();

if (!$active_config) {
    $this->session->set_flashdata('error', 'Registrasi tidak tersedia saat ini.');
    redirect('home');
    return;
}

// Lanjutkan proses registrasi dengan $active_config
```

## Troubleshooting

### Error: "Table 'tahun_ajar' doesn't exist"
**Solusi**: Pastikan script SQL `database_update_tahun_batch.sql` sudah dijalankan

### Error: "Column 'tahun_ajar_id' doesn't exist in table 'mahasiswa'"
**Solusi**: Jalankan ALTER TABLE yang ada di script SQL

### Menu Setting tidak muncul
**Solusi**: 
1. Pastikan login sebagai admin
2. Cek file `_menu.php` sudah diupdate dengan benar

### Error 404 saat akses halaman setting
**Solusi**: 
1. Pastikan routing di `routes.php` sudah ditambahkan
2. Pastikan controller `SettingTahunBatch.php` ada di folder `controllers/admin/`

### Data mahasiswa tidak otomatis dapat tahun_ajar_id dan batch_id
**Solusi**: 
1. Pastikan ada tahun ajar dan batch yang aktif
2. Cek modifikasi di `Mahasiswa.php` function `create_user()`

## Backup & Recovery

### Sebelum Implementasi
Backup database dengan perintah:
```bash
mysqldump -u username -p uinbkt_smartppg > backup_before_tahun_batch.sql
```

### Rollback jika Diperlukan
```sql
-- Hapus kolom baru dari tabel mahasiswa
ALTER TABLE mahasiswa DROP COLUMN tahun_ajar_id;
ALTER TABLE mahasiswa DROP COLUMN batch_id;

-- Hapus tabel baru
DROP TABLE batch;
DROP TABLE tahun_ajar;
```

## Support & Maintenance

### Update Versi
Jika ada update fitur, pastikan:
1. Backup database sebelum update
2. Test di environment development
3. Update dokumentasi ini jika ada perubahan

### Monitoring
Pantau secara berkala:
1. Apakah ada tahun ajar dan batch aktif
2. Log error saat registrasi mahasiswa
3. Konsistensi data tahun_ajar_id dan batch_id di tabel mahasiswa

---

**Catatan**: Dokumentasi ini dibuat untuk Smart PPG UIN Bukittinggi. Untuk pertanyaan teknis, hubungi tim development.
