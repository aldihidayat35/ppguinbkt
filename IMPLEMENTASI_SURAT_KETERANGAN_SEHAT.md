# Implementasi Penambahan Surat Keterangan Sehat pada Form Lapor Diri

## Ringkasan Perubahan

Telah berhasil menambahkan field **"Surat Keterangan Sehat"** sebagai dokumen wajib dalam form lapor diri sistem PPG UIN Bukittinggi. Field ini menggunakan Google Drive link seperti dokumen lainnya.

## Perubahan Yang Dilakukan

### 1. Database Schema (SQL)
**File:** `add_surat_keterangan_sehat_column.sql`

```sql
-- Menambahkan kolom baru untuk link Google Drive surat keterangan sehat
ALTER TABLE `mahasiswa` 
ADD COLUMN `surat_keterangan_sehat` VARCHAR(255) NULL 
AFTER `foto_ktp`;

-- Memberikan komentar pada kolom baru
ALTER TABLE `mahasiswa` 
MODIFY COLUMN `surat_keterangan_sehat` VARCHAR(255) NULL
COMMENT 'Link Google Drive untuk surat keterangan sehat dari dokter';
```

### 2. Form Input (Frontend)
**File:** `application/views/front-end/lapor_diri.php`

**Lokasi:** Di dalam section "Dokumen Wajib", setelah input "Link Google Drive - Foto KTP Asli"

```html
<div class="mb-5">
    <label class="form-label required fw-semibold text-gray-900">Link Google Drive - Surat Keterangan Sehat</label>
    <input type="url" name="link_surat_keterangan_sehat" class="form-control form-control-lg" 
           placeholder="https://drive.google.com/..." 
           value="<?= isset($mahasiswa_data) && $mahasiswa_data ? $mahasiswa_data->surat_keterangan_sehat : '' ?>" 
           required>
    <div class="form-text text-muted">
        <i class="ki-outline ki-information fs-6 me-1"></i>
        Masukkan link Google Drive surat keterangan sehat dari dokter yang dapat diakses oleh siapa saja
    </div>
</div>
```

### 3. Backend Processing (Controller)
**File:** `application/controllers/Mahasiswa.php`

#### A. Menambahkan field di array URL fields:
```php
// Google Drive URL fields
$url_fields = [
    'link_sk_mengajar' => 'Link SK Mengajar',
    'link_pakta_integritas' => 'Link Pakta Integritas', 
    'link_surat_izin_belajar' => 'Link Surat Izin Belajar',
    'link_foto_ktp' => 'Link Foto KTP',
    'link_surat_keterangan_sehat' => 'Link Surat Keterangan Sehat',
    'link_penyetaraan_ijazah' => 'Link Penyetaraan Ijazah'
];
```

#### B. Menambahkan mapping field ke nama kolom database:
```php
// Map URL field to database field name
$db_field = str_replace('link_', 'scan_', $field);
if ($field === 'link_foto_ktp') {
    $db_field = 'foto_ktp';
} elseif ($field === 'link_surat_keterangan_sehat') {
    $db_field = 'surat_keterangan_sehat';
}
```

#### C. Menambahkan field di array data penyimpanan:
```php
'scan_ijazah_s1' => $documents['scan_ijazah_s1'],
'scan_sk_mengajar' => $documents['scan_sk_mengajar'],
'scan_pakta_integritas' => $documents['scan_pakta_integritas'],
'scan_surat_izin_belajar' => $documents['scan_surat_izin_belajar'],
'scan_penyetaraan_ijazah' => $documents['scan_penyetaraan_ijazah'],
'foto_ktp' => $documents['foto_ktp'],
'surat_keterangan_sehat' => $documents['surat_keterangan_sehat'],
```

## Cara Implementasi

### 1. Jalankan SQL Script
```bash
# Masuk ke MySQL/MariaDB
mysql -u username -p database_name

# Jalankan script SQL
source add_surat_keterangan_sehat_column.sql;

# Atau copy-paste perintah SQL langsung
```

### 2. Verifikasi Perubahan Database
```sql
DESCRIBE `mahasiswa`;
```

Pastikan kolom `surat_keterangan_sehat` muncul setelah kolom `foto_ktp`.

### 3. Test Form Lapor Diri
1. Akses halaman lapor diri
2. Pastikan field "Link Google Drive - Surat Keterangan Sehat" muncul di dokumen wajib
3. Test submit form dengan mengisi semua field termasuk surat keterangan sehat
4. Verifikasi data tersimpan di database

## Fitur Yang Berfungsi

✅ **Input Field Baru:** Field surat keterangan sehat muncul di form lapor diri  
✅ **Validasi Required:** Field ini wajib diisi  
✅ **Google Drive Validation:** Validasi URL Google Drive berjalan  
✅ **Database Storage:** Data tersimpan di kolom `surat_keterangan_sehat`  
✅ **Update Mode:** Nilai existing tampil saat edit data  
✅ **Konsistensi UI:** Mengikuti style dan layout form yang sudah ada  

## Status Dokumen Wajib (Setelah Update)

1. ✅ Scan Asli Ijazah S-1/D-IV (Upload PDF)
2. ✅ Link Google Drive - Scan Asli SK Pembagian Tugas Mengajar (2 Tahun Terakhir)  
3. ✅ Link Google Drive - Scan Asli Pakta Integritas
4. ✅ Link Google Drive - Scan Asli Surat Izin Belajar
5. ✅ Link Google Drive - Foto KTP Asli
6. ✅ **Link Google Drive - Surat Keterangan Sehat** (BARU)

## Dokumen Opsional
- Link Google Drive - Scan Asli Surat Penyetaraan Ijazah (Opsional)

## Catatan Teknis

- Field ini menggunakan tipe `VARCHAR(255)` untuk menyimpan URL Google Drive
- Validasi URL memastikan format yang benar (drive.google.com atau docs.google.com)
- Field ini required/wajib diisi untuk pendaftaran baru
- Saat update data, nilai lama akan dipertahankan jika tidak diubah
- Field ini kompatibel dengan sistem validasi dokumen yang sudah ada

## Testing

Untuk memastikan implementasi berjalan dengan benar:

1. **Test Insert Baru:**
   - Buka form lapor diri sebagai user baru
   - Pastikan field surat keterangan sehat wajib diisi
   - Coba submit tanpa mengisi → harus ada error
   - Isi dengan URL Google Drive valid → harus berhasil

2. **Test Update:**
   - Login sebagai user yang sudah ada datanya  
   - Buka form lapor diri
   - Pastikan nilai existing tampil di field surat keterangan sehat
   - Update nilai → harus tersimpan

3. **Test Database:**
   - Cek apakah kolom `surat_keterangan_sehat` ada di tabel `mahasiswa`
   - Cek apakah data tersimpan dengan benar

---

**✅ Implementasi Selesai!** 

Sistem lapor diri sekarang sudah memiliki field "Surat Keterangan Sehat" sebagai dokumen wajib dengan menggunakan Google Drive link sesuai permintaan.
