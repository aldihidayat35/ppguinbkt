# Troubleshooting Upload Foto - Error Diagnosis

## Masalah yang Dilaporkan:
Error: "Gagal mengupload foto. Pastikan format dan ukuran benar."

## Perbaikan yang Dilakukan:

### 1. **Pesan Error yang Lebih Detail**
**SEBELUM:**
```php
$this->session->set_flashdata('error', 'Gagal mengupload foto. Pastikan format dan ukuran benar.');
```

**SESUDAH:**
```php
// Cek error upload terlebih dahulu dengan pesan spesifik
$upload_errors = [
    UPLOAD_ERR_INI_SIZE => 'File terlalu besar (melebihi upload_max_filesize)',
    UPLOAD_ERR_FORM_SIZE => 'File terlalu besar (melebihi MAX_FILE_SIZE)',
    UPLOAD_ERR_PARTIAL => 'File hanya sebagian yang terupload',
    UPLOAD_ERR_NO_FILE => 'Tidak ada file yang dipilih',
    UPLOAD_ERR_NO_TMP_DIR => 'Folder temporary tidak ditemukan',
    UPLOAD_ERR_CANT_WRITE => 'Gagal menulis file ke disk',
    UPLOAD_ERR_EXTENSION => 'Upload dihentikan oleh ekstensi PHP'
];

$upload_error = $this->upload->display_errors('', '');
$this->session->set_flashdata('error', 'Gagal mengupload foto: ' . $upload_error);
```

### 2. **Validasi Client-Side JavaScript**
Ditambahkan validasi di frontend untuk:
- ✅ **Format file**: JPG, JPEG, PNG, GIF
- ✅ **Ukuran file**: Maksimal 2MB
- ✅ **Preview foto**: Menampilkan preview sebelum upload
- ✅ **Pesan error**: Alert yang jelas jika file tidak valid

### 3. **Perbaikan Konfigurasi Upload**
```php
// Pastikan direktori uploads ada
if (!is_dir('./uploads/')) {
    mkdir('./uploads/', 0755, true);
}

$config['upload_path']   = './uploads/';
$config['allowed_types'] = 'jpg|jpeg|png|gif';  // Ditambah GIF
$config['file_name']     = time() . '_' . uniqid() . '_' . $_FILES['photo']['name'];
$config['max_size']      = 2048; // 2MB
$config['overwrite']     = FALSE;

$this->upload->initialize($config);  // Re-initialize config
```

### 4. **File Debug untuk Testing**
Dibuat file `debug_photo_upload.php` untuk:
- ✅ Cek konfigurasi PHP upload
- ✅ Test direktori permissions
- ✅ Test upload manual
- ✅ Analisis error upload

## Langkah Troubleshooting:

### 1. **Test Manual Upload**
Akses: `http://localhost/uinbkt.smartppg.com/debug_photo_upload.php`
- Upload foto test untuk melihat error spesifik
- Cek konfigurasi PHP upload settings
- Verifikasi direktori permissions

### 2. **Cek PHP Configuration**
```bash
# Cek upload_max_filesize
php -r "echo ini_get('upload_max_filesize');"

# Cek post_max_size  
php -r "echo ini_get('post_max_size');"

# Cek file_uploads enabled
php -r "echo ini_get('file_uploads') ? 'ON' : 'OFF';"
```

### 3. **Cek Directory Permissions**
```bash
# Set permission untuk folder uploads
chmod 755 ./uploads/
# atau jika masih error:
chmod 777 ./uploads/
```

### 4. **Cek Error Logs**
- **PHP Error Log**: Cek `/var/log/apache2/error.log` atau sesuai server
- **CodeIgniter Log**: Cek `application/logs/`
- **Browser Console**: F12 untuk cek JavaScript errors

## Kemungkinan Penyebab Error:

### 1. **PHP Configuration Issues**
- `file_uploads = Off` di php.ini
- `upload_max_filesize` terlalu kecil (default 2M)
- `post_max_size` terlalu kecil
- `memory_limit` tidak cukup

### 2. **Directory Issues**
- Folder `uploads/` tidak ada
- Permission folder tidak cukup (harus minimal 755)
- Path relatif tidak sesuai

### 3. **File Issues**
- Format file tidak didukung
- File corrupt atau tidak valid
- Ukuran file melebihi limit
- Filename mengandung karakter khusus

### 4. **Server Issues**
- Disk space penuh
- Temporary directory tidak writable
- Apache/Nginx configuration

## Testing Checklist:

- [ ] Akses `debug_photo_upload.php`
- [ ] Upload foto kecil (< 100KB) format JPG
- [ ] Cek error message yang spesifik
- [ ] Verifikasi folder `uploads/` ada dan writable
- [ ] Cek PHP upload settings
- [ ] Test dengan file berbeda format/ukuran
- [ ] Cek console browser untuk JavaScript errors

## Quick Fixes:

### 1. **Increase PHP Limits** (php.ini):
```ini
file_uploads = On
upload_max_filesize = 10M
post_max_size = 10M
memory_limit = 128M
max_execution_time = 300
```

### 2. **Fix Directory Permissions**:
```bash
mkdir -p ./uploads/
chmod 755 ./uploads/
chown www-data:www-data ./uploads/  # Linux/Mac
```

### 3. **Test with Simple File**:
- Gunakan foto kecil (< 100KB)
- Format JPG atau PNG
- Nama file tanpa spasi atau karakter khusus

Restart web server setelah mengubah php.ini!
