# Perbaikan Fitur Edit Data Mahasiswa - Semua Data

## Masalah yang Ditemukan:
1. **Form Action Salah**: Form mengarah ke `mahasiswa/updateFront/{id}` tapi method tidak menerima parameter ID
2. **Upload Scan Ijazah Tidak Berfungsi**: Controller tidak memproses upload file untuk scan ijazah
3. **Field Missing**: Field `surat_keterangan_sehat` dan `kategori_ppg` tidak diproses
4. **Dropdown Tidak Menampilkan Value**: Status kepegawaian tidak menampilkan nilai yang sudah dipilih
5. **Redirect Salah**: Redirect ke halaman yang tidak sesuai

## Perbaikan yang Dilakukan:

### 1. Form Action (semua_data.php)
**SEBELUM:**
```php
<form action="<?= site_url('mahasiswa/updateFront/' . $mahasiswa->id) ?>" method="POST"
```

**SESUDAH:**
```php
<form action="<?= site_url('mahasiswa/updateFront') ?>" method="POST"
```

### 2. Field Data yang Diproses (Mahasiswa.php - updateFront method)
**DITAMBAHKAN:**
- `kategori_ppg`
- `nomor_akun_siaga_npk` 
- `surat_keterangan_sehat`

### 3. Upload Scan Ijazah (Mahasiswa.php)
**DITAMBAHKAN logic untuk upload scan ijazah:**
```php
// Jika ada scan ijazah baru yang diupload
if (!empty($_FILES['scan_ijazah_s1']['name'])) {
    // Pastikan direktori uploads/documents ada
    if (!is_dir('./uploads/documents/')) {
        mkdir('./uploads/documents/', 0755, true);
    }

    $config_doc = [
        'upload_path'   => './uploads/documents/',
        'allowed_types' => 'pdf|jpg|jpeg|png',
        'file_name'     => 'scan_ijazah_s1_' . time() . '_' . $mahasiswa->id,
        'max_size'      => 5120  // Maksimum 5MB
    ];
    
    // Processing upload...
}
```

### 4. Perbaikan Dropdown Status Kepegawaian (semua_data.php)
**SEBELUM:**
```php
<select name="status_kepegawaian" class="form-select" required>
    <option value="PNS/PPPK">PNS/PPPK</option>
```

**SESUDAH:**
```php
<select name="status_kepegawaian" class="form-select" required>
    <option value="PNS/PPPK" <?= $mahasiswa->status_kepegawaian == "PNS/PPPK" ? "selected" : "" ?>>PNS/PPPK</option>
```

### 5. Perbaikan Upload Foto (semua_data.php)
**PERBAIKAN informasi file dan validasi:**
```php
<input type="file" name="photo" class="form-control" accept=".jpg,.jpeg,.png">
<?php if (!empty($mahasiswa->photo)): ?>
    <small class="text-muted d-block mt-1">
        Foto saat ini: 
        <a href="<?= base_url('uploads/' . $mahasiswa->photo) ?>" target="_blank">Lihat</a>
        ( Kosongkan jika tidak ingin mengubah )
    </small>
<?php else: ?>
    <small class="text-muted d-block mt-1">Belum ada foto yang diupload</small>
<?php endif; ?>
```

### 6. Perbaikan Scan Ijazah Form (semua_data.php)
**MENGHAPUS required attribute dan memperbaiki informasi:**
```php
<input type="file" name="scan_ijazah_s1" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
<?php if (!empty($mahasiswa->scan_ijazah_s1)): ?>
    <small class="text-muted d-block mt-1">
        File saat ini:
        <a href="<?= base_url('mahasiswa/download_document_by_field/scan_ijazah_s1/' . $mahasiswa->id); ?>" target="_blank">Unduh / Lihat</a>
        ( Kosongkan jika tidak ingin mengubah )
    </small>
<?php else: ?>
    <small class="text-muted d-block mt-1">Belum ada file yang diupload</small>
<?php endif; ?>
```

### 7. Perbaikan Redirect (Mahasiswa.php)
**SEBELUM:**
```php
redirect('tugas/semua_tugas');
```

**SESUDAH:**
```php
redirect('tugas/semua_data');
```

## File yang Dimodifikasi:
1. `application/views/front-end/semua_data.php`
2. `application/controllers/Mahasiswa.php` (method updateFront)
3. `application/models/Mahasiswa_model.php` (menambah method jika diperlukan)

## Testing:
- Buat file debug: `debug_upload_files.php` untuk testing upload
- Method download sudah ada dan berfungsi untuk scan ijazah

## Hasil:
✅ Upload pas foto berfungsi dengan baik
✅ Upload scan ijazah berfungsi dengan baik  
✅ Form validation dan feedback lebih baik
✅ Redirect ke halaman yang benar
✅ Data yang disubmit lebih lengkap
✅ User experience lebih baik dengan informasi file yang jelas
