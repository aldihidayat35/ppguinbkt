# 🚨 Fix untuk Error Database: Duplicate Entry Kode Prodi

## 📋 Deskripsi Masalah

Error yang terjadi:
```
A Database Error Occurred
Error Number: 1062
Duplicate entry 'Hukum Keluarga Islam' for key 'kode_prodi'
INSERT INTO `prodi` (`kampus`, `kode_pt`, `program_studi`, `jenjang`, `kode_prodi`, `created_at`, `updated_at`) 
VALUES ('Institut Pembina Rohani Islam (IPRIJA) Jakarta', 'Ciracas', 'Jakarta Timur', '212026', 'Hukum Keluarga Islam (Ahwal Syakhshiyyah)', '2025-08-25 01:06:19', '2025-08-25 01:06:19')
```

## 🔍 Root Cause Analysis

### 1. **Format Data CSV Salah**
- Data yang diupload tidak sesuai dengan format yang diharapkan
- Kolom-kolom tertukar atau tidak sesuai urutan
- Nilai 'Hukum Keluarga Islam (Ahwal Syakhshiyyah)' diperlakukan sebagai `kode_prodi` padahal seharusnya `program_studi`

### 2. **Constraint Database**
- Tabel `prodi` memiliki constraint `UNIQUE KEY` pada kolom `kode_prodi`
- Kode prodi harus maksimal 20 karakter dan unik
- Nilai 'Hukum Keluarga Islam (Ahwal Syakhshiyyah)' terlalu panjang untuk dijadikan kode prodi

### 3. **Data Mapping Issue**
Dari error, terlihat data di-mapping sebagai berikut:
```
kampus = 'Institut Pembina Rohani Islam (IPRIJA) Jakarta'
kode_pt = 'Ciracas'  # ❌ SALAH - ini seharusnya lokasi/alamat
program_studi = 'Jakarta Timur'  # ❌ SALAH - ini seharusnya kota
jenjang = '212026'  # ❌ SALAH - ini seharusnya kode PT
kode_prodi = 'Hukum Keluarga Islam (Ahwal Syakhshiyyah)'  # ❌ SALAH - ini program studi
```

## ✅ Solusi Immediate

### 1. **Quick Fix Database (Manual)**
Jalankan query SQL untuk membersihkan data bermasalah:

```sql
-- Cek data bermasalah
SELECT id, kampus, kode_pt, program_studi, jenjang, kode_prodi 
FROM prodi 
WHERE LENGTH(kode_prodi) > 20 
   OR kode_prodi LIKE '% %' 
   OR kode_prodi LIKE '%(%';

-- Hapus data bermasalah
DELETE FROM prodi 
WHERE LENGTH(kode_prodi) > 20 
   OR kode_prodi LIKE '% %' 
   OR kode_prodi LIKE '%(%';

-- Atau update dengan kode yang benar
UPDATE prodi 
SET kode_prodi = 'HKI001' 
WHERE kode_prodi LIKE '%Hukum Keluarga Islam%';
```

### 2. **Format CSV yang Benar**
Pastikan CSV mengikuti format ini:

```csv
Kampus,Kode PT,Program Studi,Jenjang,Kode Prodi
"Institut Pembina Rohani Islam (IPRIJA) Jakarta","212026","Hukum Keluarga Islam (Ahwal Syakhshiyyah)","S1","HKI001"
"UIN Sunan Kalijaga","001002","Teknik Informatika","S1","TI001"
"UIN Walisongo","001003","Sistem Informasi","S1","SI001"
```

**Catatan Penting:**
- **Kampus**: Nama lengkap institusi
- **Kode PT**: Kode PT yang valid (numerik, 6 digit)
- **Program Studi**: Nama lengkap program studi
- **Jenjang**: S1, S2, S3, D3, D4, Profesi, Spesialis, dll
- **Kode Prodi**: Kode unik, maksimal 20 karakter, tanpa spasi

## 🛠️ Perbaikan Code yang Sudah Diterapkan

### 1. **Enhanced Validation di Controller**
```php
// Additional validation: Check if kode_prodi looks valid
if (strlen($prodi_data['kode_prodi']) > 20) {
    $errors[] = "Baris {$row_number}: Kode prodi terlalu panjang (max 20 karakter)";
    $error_count++;
    continue;
}

// Check if program_studi accidentally mapped to kode_prodi
if (strlen($prodi_data['kode_prodi']) > 10 && strpos($prodi_data['kode_prodi'], ' ') !== false) {
    $errors[] = "Baris {$row_number}: Kode prodi terlihat seperti nama program studi. Periksa urutan kolom CSV.";
    $error_count++;
    continue;
}
```

### 2. **CSV Header Validation**
```php
private function validate_csv_header($header) {
    $expected_headers = ['Kampus', 'Kode PT', 'Program Studi', 'Jenjang', 'Kode Prodi'];
    
    // Normalize and compare headers
    for ($i = 0; $i < 5; $i++) {
        if (trim(strtolower($header[$i])) !== trim(strtolower($expected_headers[$i]))) {
            return false;
        }
    }
    return true;
}
```

### 3. **Enhanced Error Handling**
```php
try {
    // Import logic here
} catch (Exception $e) {
    // Handle database errors (including duplicate entry)
    $error_msg = $e->getMessage();
    if (strpos($error_msg, 'Duplicate entry') !== false) {
        $errors[] = "Baris {$row_number}: Kode prodi '{$prodi_data['kode_prodi']}' sudah ada (duplicate entry)";
    } else {
        $errors[] = "Baris {$row_number}: Database error - {$error_msg}";
    }
    $error_count++;
}
```

## 🧪 Tools untuk Testing & Debugging

### 1. **Debug CSV Import**
- **File**: `debug_csv_import.php`
- **Fungsi**: Analisis format CSV dan deteksi masalah
- **URL**: `/debug_csv_import.php`

### 2. **Database Fix Tool**
- **File**: `fix_duplicate_prodi.php`
- **Fungsi**: Tool untuk membersihkan data bermasalah
- **URL**: `/fix_duplicate_prodi.php`

### 3. **Import Test Tool**
- **File**: `test_prodi_import_upsert.php`
- **Fungsi**: Test fitur import dengan sample data
- **URL**: `/test_prodi_import_upsert.php`

## 📝 Langkah-langkah Recovery

### Immediate Action (Sekarang):
1. **Bersihkan Database**
   ```sql
   DELETE FROM prodi WHERE LENGTH(kode_prodi) > 20;
   ```

2. **Verifikasi Data**
   - Akses `/admin/prodi` untuk melihat data yang tersisa
   - Pastikan tidak ada kode_prodi yang aneh

### Prevention (Kedepan):
1. **Gunakan Template Resmi**
   - Download template dari `/admin/prodi/download_template`
   - Pastikan mengikuti format yang benar

2. **Mode Import yang Tepat**
   - Gunakan mode "Insert/Update (Upsert)" untuk handling duplicate
   - Mode ini akan otomatis handle duplicate dengan benar

3. **Validasi Sebelum Upload**
   - Periksa header CSV
   - Pastikan kode_prodi valid (maksimal 20 karakter, unik)
   - Tidak ada data yang kosong

## 🎯 Expected Behavior Setelah Fix

### Import Berhasil:
```
Import berhasil! Berhasil: 4 data, Error: 0 data, Dilewati: 0 data. 
(Mode: Insert/Update - Data duplicate di-update)
```

### Jika Ada Duplicate (Mode Upsert):
```
Import berhasil! Berhasil: 3 data, Error: 0 data, Dilewati: 0 data. 
(Mode: Insert/Update - Data duplicate di-update)
```

### Jika Data Invalid:
```
Import dengan error! Berhasil: 2 data, Error: 1 data, Dilewati: 0 data. 
Detail error: Baris 3: Kode prodi terlalu panjang (max 20 karakter)
```

## ✅ Summary

Masalah ini disebabkan oleh **format CSV yang salah** dan **mapping data yang tidak sesuai**. Dengan perbaikan yang sudah diterapkan:

1. ✅ **Validation yang lebih ketat** untuk detect format CSV yang salah
2. ✅ **Error handling yang lebih baik** untuk duplicate entry
3. ✅ **Tools debugging** untuk troubleshoot masalah
4. ✅ **Mode upsert** untuk handle duplicate secara otomatis

Fitur import sekarang sudah **robust** dan dapat menangani berbagai skenario error dengan graceful handling.
