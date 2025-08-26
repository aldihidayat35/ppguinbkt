# TROUBLESHOOTING: "Terjadi kesalahan saat memuat data wilayah"

## Langkah-langkah Debugging

### 🔍 **Step 1: Debug dengan File Test**

Jalankan file debugging yang telah dibuat:
```
/debug_api_wilayah.php
```

File ini akan menguji:
- ✅ Koneksi database
- ✅ Query langsung ke database
- ✅ URL rewriting dan routes
- ✅ AJAX call simulation

### 🔍 **Step 2: Test API Endpoints**

Test berbagai endpoint secara bertahap:

#### A. Test Simple Endpoint
```
POST /api/wilayah/test
```
Harus return: `{"success": true, "message": "Test endpoint working"}`

#### B. Test Simple Wilayah Lookup
```
POST /api/wilayah/simple
Data: id_kecamatan=3171010
```

#### C. Test Full API
```
POST /api/wilayah/get_by_kode_kecamatan
Data: id_kecamatan=3171010
```

### 🔍 **Step 3: Browser Developer Tools**

1. **Buka browser Developer Tools (F12)**
2. **Buka tab Network**
3. **Coba pilih kecamatan di form**
4. **Lihat request yang dikirim:**
   - URL yang dipanggil
   - Status code (200, 404, 500, dll)
   - Response body
   - Headers

### 🔍 **Step 4: Console JavaScript**

Check console untuk error JavaScript:
```javascript
// Manual test di console browser
$.ajax({
    url: base_url + 'api/wilayah/test',
    type: 'POST',
    success: function(response) {
        console.log('SUCCESS:', response);
    },
    error: function(xhr, status, error) {
        console.error('ERROR:', status, error, xhr.responseText);
    }
});
```

## Kemungkinan Penyebab & Solusi

### ❌ **1. URL Rewriting Issue**

**Gejala:** 404 Not Found
**Penyebab:** .htaccess tidak berfungsi atau routes salah
**Solusi:**
```apache
# Pastikan .htaccess berisi:
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php/$1 [L]
```

### ❌ **2. Base URL Salah**

**Gejala:** AJAX call ke URL yang salah
**Penyebab:** base_url tidak sesuai dengan server
**Solusi:**
```php
// Check di config/config.php
$config['base_url'] = 'http://localhost/uinbkt.smartppg.com/';
// Atau auto-detect:
$config['base_url'] = ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == "on") ? "https" : "http");
$config['base_url'] .= "://".$_SERVER['HTTP_HOST'];
$config['base_url'] .= str_replace(basename($_SERVER['SCRIPT_NAME']),"",$_SERVER['SCRIPT_NAME']);
```

### ❌ **3. Database Connection Issue**

**Gejala:** 500 Internal Server Error
**Penyebab:** Database tidak tersambung atau query error
**Solusi:**
```php
// Test koneksi di debug_api_wilayah.php
// Check database config di config/database.php
```

### ❌ **4. Model Loading Issue**

**Gejala:** Error "Undefined property Wilayah_model"
**Penyebab:** Model tidak ter-load dengan benar
**Solusi:**
```php
// Di controller constructor:
$this->load->model('Wilayah_model');
// Atau panggil langsung:
$this->load->model('wilayah_model', 'Wilayah_model');
```

### ❌ **5. CORS/Security Issue**

**Gejala:** AJAX blocked atau security error
**Penyebab:** Browser security atau server policy
**Solusi:**
```php
// Di controller, tambahkan headers:
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: X-Requested-With, Content-Type');
```

### ❌ **6. Data tidak ada di database**

**Gejala:** "ID kecamatan tidak ditemukan"
**Penyebab:** ID kecamatan tidak exist di database
**Solusi:**
```sql
-- Check data di database:
SELECT COUNT(*) FROM wilayah;
SELECT * FROM wilayah LIMIT 5;
SELECT * FROM wilayah WHERE id_kecamatan = '3171010';
```

## Perbaikan yang Telah Dilakukan

### ✅ **1. Multiple URL Fallback**
JavaScript sekarang mencoba beberapa URL secara berurutan:
- `api/wilayah/get_by_kode_kecamatan`
- `api/wilayah/get-by-kode`
- `wilayah/get_by_kode_kecamatan`
- `index.php/wilayah/get_by_kode_kecamatan`
- `index.php/api/wilayah/get_by_kode_kecamatan`

### ✅ **2. Enhanced Error Handling**
- Detailed console logging
- Better error messages
- Timeout handling
- Response validation

### ✅ **3. Debug Controller**
- `Wilayah_test` controller untuk testing
- Simple endpoints tanpa dependency
- Direct database queries

### ✅ **4. Additional Routes**
- Multiple route aliases
- Testing endpoints
- Backward compatibility

## Testing Protocol

### 📋 **Quick Test Checklist:**

1. **✅ Database Test**
   ```
   /debug_api_wilayah.php → Check database section
   ```

2. **✅ Simple API Test**
   ```
   POST /api/wilayah/test → Should return success
   ```

3. **✅ Data API Test**
   ```
   POST /api/wilayah/simple
   Data: id_kecamatan=3171010
   ```

4. **✅ Frontend Test**
   ```
   /lapor-diri → Open Developer Tools → Try selecting kecamatan
   ```

5. **✅ Console Test**
   ```javascript
   // In browser console:
   console.log('Base URL:', base_url);
   alamatHandler.updateWilayahDisplay('3171010');
   ```

## Emergency Fix

Jika masih error, gunakan fallback langsung tanpa AJAX:

```javascript
// Di alamat-handler.js, tambahkan fallback:
if (/* AJAX failed */) {
    // Set manual message
    this.wilayahDisplayInput.value = 'Silakan isi manual: Kecamatan, Kabupaten, Provinsi';
    this.wilayahDisplayInput.disabled = false;
}
```

## Contact Info

Jika masih ada masalah, check:
1. Browser console untuk JavaScript errors
2. Server error logs untuk PHP errors
3. Network tab untuk HTTP request details
4. Database untuk data availability

File debugging: `/debug_api_wilayah.php`
Test endpoints: `/api/wilayah/test` dan `/api/wilayah/simple`
