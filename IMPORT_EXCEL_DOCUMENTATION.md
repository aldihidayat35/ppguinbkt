# Dokumentasi Fitur Import Data Excel/CSV

## Overview
Fitur import data memungkinkan admin untuk mengupload data dalam jumlah besar menggunakan file Excel/CSV tanpa menggunakan library pihak ketiga.

## Metode Sederhana yang Digunakan

### 1. Format File yang Didukung
- **CSV** (Comma Separated Values) - format utama
- **Excel** - harus di-convert ke CSV terlebih dahulu

### 2. Alur Import Tanpa Library Pihak Ketiga

#### Step 1: Persiapan File Excel
1. User membuat file Excel dengan data
2. User melakukan "Save As" -> pilih format CSV
3. Upload file CSV ke sistem

#### Step 2: Processing CSV
Menggunakan fungsi PHP built-in:
```php
// Membaca file CSV menggunakan fgetcsv()
if (($handle = fopen($file_path, "r")) !== FALSE) {
    $header = fgetcsv($handle); // Skip header
    while (($data = fgetcsv($handle)) !== FALSE) {
        // Process each row
    }
    fclose($handle);
}
```

### 3. Fitur yang Tersedia

#### Template Download
- Generate template CSV otomatis
- Berisi contoh data yang benar
- Format: `template_import_prodi_YYYY-MM-DD.csv`

#### Mode Import
1. **Insert Only**: Hanya tambah data baru, skip jika sudah ada
2. **Insert & Update**: Tambah data baru + update yang sudah ada

#### Validasi Data
- Validasi ukuran file (maksimal 5MB)
- Validasi format file (hanya CSV)
- Validasi struktur kolom (harus 5 kolom)
- Validasi field kosong
- Validasi jenjang (D3, D4, S1, S2, S3)
- Validasi duplikasi kode_prodi

#### Error Handling
- Laporan detail per baris
- Statistik import (berhasil, error, dilewati)
- Tampilkan 3 error pertama + info total error

## Implementasi Teknis

### 1. Controller Method

#### `import()`
- Menampilkan halaman import
- Load view import form

#### `download_template()`
- Generate file CSV template
- Set header untuk download
- Return CSV content

#### `import_process()`
- Validate uploaded file
- Process CSV data
- Return result dengan flash message

#### `process_csv_file()`
- Baca file CSV baris per baris
- Validasi setiap baris
- Insert/update ke database
- Return statistik hasil

### 2. Frontend Features

#### Upload Form
- File input dengan validasi client-side
- Radio button untuk mode import
- Progress indicator saat upload

#### Instructions Panel
- Petunjuk format file
- Contoh data
- Link download template

#### Validation
- JavaScript file size check (5MB)
- File extension validation
- Real-time feedback

### 3. Database Operations

#### Insert Mode
```php
if ($existing) {
    $skipped_count++;
    continue;
} else {
    $this->Prodi_model->create($data);
    $success_count++;
}
```

#### Update Mode
```php
if ($existing) {
    $this->Prodi_model->update($existing->id, $data);
    $success_count++;
} else {
    $this->Prodi_model->create($data);
    $success_count++;
}
```

## Struktur File CSV

### Format Kolom
```
Kampus,Kode PT,Program Studi,Jenjang,Kode Prodi
```

### Contoh Data
```
UIN Sunan Kalijaga,001002,Teknik Informatika,S1,55201
UIN Sunan Kalijaga,001002,Sistem Informasi,S1,57401
UIN Sunan Kalijaga,001002,Manajemen Informatika,D3,55301
```

### Aturan Data
1. **Kampus**: String, maksimal 100 karakter
2. **Kode PT**: String, maksimal 20 karakter
3. **Program Studi**: String, maksimal 200 karakter
4. **Jenjang**: Enum (D3, D4, S1, S2, S3)
5. **Kode Prodi**: String, maksimal 20 karakter, unik

## Kelebihan Metode Ini

### 1. Tanpa Dependency
- Tidak perlu library PHPSpreadsheet
- Tidak perlu library SimpleXLSX
- Menggunakan fungsi PHP built-in
- Lebih ringan dan cepat

### 2. Kompatibilitas
- Semua versi PHP mendukung fgetcsv()
- CSV adalah format universal
- Excel bisa export ke CSV dengan mudah

### 3. Performa
- Memory usage rendah
- Baca file baris per baris (streaming)
- Tidak load seluruh file ke memory

### 4. Error Handling
- Validasi komprehensif
- Laporan detail error
- Recovery mechanism

## Cara Penggunaan

### 1. Admin Access
1. Login sebagai admin
2. Masuk ke menu Setting > Prodi
3. Klik tombol "Import Data"

### 2. Download Template
1. Klik "Download Template Excel"
2. Buka file CSV dengan Excel
3. Edit data sesuai kebutuhan
4. Save as CSV kembali

### 3. Upload Data
1. Pilih file CSV
2. Pilih mode import (Insert Only / Insert & Update)
3. Klik "Import Data"
4. Tunggu proses selesai

### 4. Review Result
- Lihat flash message dengan statistik
- Check data di tabel prodi
- Jika ada error, perbaiki file dan coba lagi

## Testing

### File Sample
Tersedia `sample_prodi_import.csv` untuk testing:
- 10 data prodi contoh
- Format yang benar
- Berbagai jenjang (D3, D4, S1, S2)

### Test Cases
1. **Valid Import**: Upload sample file -> harus berhasil
2. **Duplicate Data**: Upload file yang sama 2x -> mode insert skip, mode update berhasil
3. **Invalid Format**: Upload file .txt -> harus error
4. **Large File**: Upload file >5MB -> harus error
5. **Invalid Jenjang**: Data dengan jenjang "SARJANA" -> harus error per baris
6. **Empty Fields**: Data dengan field kosong -> harus error per baris

## Keamanan

### 1. File Validation
- Hanya terima extension .csv
- Maksimal size 5MB
- Validate MIME type

### 2. Data Sanitization
- Trim whitespace
- Strip HTML tags
- Escape database input

### 3. Access Control
- Hanya admin yang bisa import
- Session validation
- CSRF protection (form)

## URL Endpoints

```
GET  /admin/prodi/import           -> Halaman import
GET  /admin/prodi/download_template -> Download template
POST /admin/prodi/import_process   -> Process upload
```

## Error Messages

### File Errors
- "File tidak ditemukan atau terjadi kesalahan saat upload"
- "Ukuran file terlalu besar. Maksimal 5MB"
- "Format file tidak didukung. Gunakan .csv"

### Data Errors
- "Baris X: Data tidak lengkap (butuh 5 kolom)"
- "Baris X: Ada field yang kosong"
- "Baris X: Jenjang tidak valid (harus: D3, D4, S1, S2, atau S3)"

### Success Messages
- "Import berhasil! Berhasil: X data, Dilewati: Y data, Error: Z data"

## Troubleshooting

### 1. File tidak bisa diupload
- Check file size < 5MB
- Pastikan format CSV
- Check permission folder upload

### 2. Data tidak masuk database
- Check koneksi database
- Validate data format
- Check unique constraint

### 3. Error saat baca file
- Pastikan encoding UTF-8
- Check delimiter comma
- Pastikan tidak ada karakter aneh

Fitur import ini memberikan solusi sederhana namun powerful untuk upload data massal tanpa ketergantungan pada library eksternal.
