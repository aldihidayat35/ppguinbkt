# Dokumentasi Update Sistem Lapor Diri

## Perubahan yang Telah Dilakukan

### 1. Format Alamat Lengkap Baru

**Sebelum:**
```
detail alamat, wilayah
```

**Sesudah:**
```
detail alamat, kecamatan {nama kecamatan}, kabupaten {nama kabupaten}, provinsi {nama provinsi}
```

#### Implementasi:
- **File Modified:** `assets/js/alamat-handler.js`
  - Updated `updateWilayahDisplay()` untuk menyimpan data kecamatan, kabupaten, provinsi
  - Updated `updateAlamatPreview()` untuk menggunakan format baru
  - Added `wilayahData` property untuk menyimpan data wilayah

- **File Modified:** `application/models/Wilayah_model.php`
  - Updated `get_all_kecamatan_for_dropdown()` untuk menyertakan field individual
  - Method `format_alamat_lengkap()` sudah tersedia untuk backend formatting

- **File Modified:** `application/controllers/Mahasiswa.php`
  - Added alamat formatting di method `create_user()`
  - Menggunakan `Wilayah_model->format_alamat_lengkap()` untuk proses backend

### 2. Upload Dokumen PDF (Bukan Google Drive Lagi)

**Sebelum:**
- Input type URL untuk Google Drive links
- Validasi URL Google Drive

**Sesudah:**
- Input type file dengan accept=".pdf"
- Upload langsung ke server dengan validasi PDF
- Maksimal ukuran file 5MB per dokumen

#### Implementasi:

**Controller Changes (`application/controllers/Mahasiswa.php`):**
- Added `processDocumentUploads()` method
- Added `processFileUpload()` method
- Added `download_document()` method untuk download file
- Modified `create_user()` untuk menggunakan upload file

**JavaScript Changes (`assets/js/custom/lapor-diri.js`):**
- Removed Google Drive URL validation
- Added PDF file validation
- Added file size validation (5MB max)
- Added document upload validation

**View Changes (`application/views/front-end/lapor_diri.php`):**
- Changed input type dari "url" ke "file"
- Added accept=".pdf" attribute
- Updated help text dan instructions

### 3. Struktur File Upload

**Directory Structure:**
```
uploads/
├── documents/          # Folder untuk dokumen PDF
│   ├── scan_ijazah_s1_timestamp_uniqid.pdf
│   ├── scan_sk_mengajar_timestamp_uniqid.pdf
│   ├── scan_pakta_integritas_timestamp_uniqid.pdf
│   ├── scan_surat_izin_belajar_timestamp_uniqid.pdf
│   ├── scan_penyetaraan_ijazah_timestamp_uniqid.pdf
│   └── foto_ktp_timestamp_uniqid.pdf
└── [existing photo uploads]
```

**Naming Convention:**
```
{field_name}_{timestamp}_{uniqid}.pdf
```

### 4. Database Changes

**Field Updates:**
- Semua field dokumen (scan_ijazah_s1, scan_sk_mengajar, dll) sekarang menyimpan nama file instead of URL
- Field `alamat` menyimpan format alamat lengkap yang baru

### 5. Validasi File

**Frontend Validation:**
- File type: Hanya PDF
- File size: Maksimal 5MB
- Required fields validation

**Backend Validation:**
- Extension check: `.pdf` only
- File size: 5MB maximum
- MIME type validation
- Error handling untuk berbagai kasus upload

## Features Baru

### 1. Download Dokumen
**Endpoint:** `mahasiswa/download_document/{filename}`
**Method:** GET
**Permission:** Logged in users
**Function:** Download dokumen yang telah diupload

### 2. Auto-cleanup File Lama
- Saat update dokumen, file lama otomatis dihapus
- Prevents disk space bloat

### 3. Enhanced UX
- Real-time validation feedback
- File preview (nama file) setelah upload
- Progressive upload dengan feedback

## Security Enhancements

### 1. File Type Restriction
- Hanya PDF yang diizinkan untuk dokumen
- Server-side validation
- MIME type checking

### 2. File Size Limitation
- 5MB max per file
- Prevents server overload

### 3. Secure File Storage
- Files stored outside web root (uploads/ folder)
- Controlled access melalui download endpoint

## Testing Checklist

### Frontend Testing
- [ ] Alamat preview menampilkan format baru
- [ ] File upload validation bekerja
- [ ] File size validation (>5MB ditolak)
- [ ] Non-PDF files ditolak
- [ ] Success feedback setelah upload
- [ ] Form submission berhasil

### Backend Testing
- [ ] File upload berhasil tersimpan
- [ ] Database menyimpan nama file yang benar
- [ ] Format alamat tersimpan dengan benar
- [ ] File lama dihapus saat update
- [ ] Download endpoint berfungsi
- [ ] Permission check untuk download

### Integration Testing
- [ ] Complete flow: upload → save → view → download
- [ ] Update flow: existing data → update dengan file baru
- [ ] Error handling: file too large, wrong type, etc.

## Deployment Notes

### 1. Folder Permissions
Pastikan folder upload writable:
```bash
chmod 755 uploads/
chmod 755 uploads/documents/
```

### 2. PHP Configuration
Check PHP settings untuk file upload:
```ini
upload_max_filesize = 10M
post_max_size = 50M
max_file_uploads = 20
```

### 3. Server Requirements
- PHP 7.0+ (untuk file handling)
- Sufficient disk space untuk file storage
- Web server configured untuk serve files dari uploads/

## Migration Guide

### For Existing Data
Jika ada data lama dengan Google Drive URLs:
1. Data lama tetap berfungsi (backward compatibility)
2. Saat update, user diminta upload file baru
3. URL lama akan diganti dengan nama file baru

### For Administrators
1. Monitor uploads/ folder size
2. Setup backup untuk files
3. Regular cleanup untuk orphaned files

## Troubleshooting

### Common Issues
1. **File tidak terupload:**
   - Check folder permissions
   - Check PHP upload settings
   - Check file size dan type

2. **Alamat format tidak benar:**
   - Check JavaScript console untuk errors
   - Verify wilayah data di database

3. **Download tidak berfungsi:**
   - Check file exists di uploads/documents/
   - Verify user permissions

### Error Messages
- "File terlalu besar" → Check file size < 5MB
- "Hanya file PDF yang diizinkan" → Check file type
- "Gagal mengupload" → Check server permissions/settings

## Contact
Untuk issue atau pertanyaan terkait update ini, silakan hubungi tim developer.
