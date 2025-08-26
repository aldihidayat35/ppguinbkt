# ALAMAT SYSTEM FIX - Database Field Mapping

## Masalah yang Ditemukan

User melaporkan bahwa ketika memasukkan karakter di field kecamatan, tidak ada autocomplete yang tampil. Setelah klarifikasi, ternyata masalahnya adalah pada mapping field database.

**Field yang benar di database wilayah:** `id_kecamatan` (bukan `kode_kecamatan`)

## Perbaikan yang Dilakukan

### 1. Wilayah_model.php
**File:** `application/models/Wilayah_model.php`

**Perubahan:**
- Method `get_all_kecamatan_for_dropdown()`: Menggunakan `id_kecamatan` langsung
- Method `search_kecamatan()`: Mengembalikan `id_kecamatan` langsung (bukan alias `kode_kecamatan`)
- Semua method menggunakan field `id_kecamatan` konsisten

```php
// SEBELUM (SALAH)
$this->db->select('id_kecamatan as kode_kecamatan, ...');

// SESUDAH (BENAR)  
$this->db->select('id_kecamatan, ...');
```

### 2. Wilayah.php Controller
**File:** `application/controllers/Wilayah.php`

**Perubahan:**
- Method `get_by_kode_kecamatan()`: Parameter input berubah dari `kode_kecamatan` ke `id_kecamatan`
- Method `search_kecamatan()`: Return data menggunakan `item->id_kecamatan`
- Method `get_all_kecamatan()`: Return data menggunakan `item->id_kecamatan`

```php
// SEBELUM (SALAH)
$kode_kecamatan = $this->input->post('kode_kecamatan');
'id' => $item->kode_kecamatan,

// SESUDAH (BENAR)
$id_kecamatan = $this->input->post('id_kecamatan');
'id' => $item->id_kecamatan,
```

### 3. alamat-handler.js
**File:** `assets/js/custom/alamat-handler.js`

**Perubahan:**
- AJAX URL untuk search: `api/wilayah/search_kecamatan` (sesuai dengan method controller)
- AJAX URL untuk detail: `api/wilayah/get_by_kode_kecamatan` 
- Parameter AJAX berubah dari `kode_kecamatan` ke `id_kecamatan`

```javascript
// SEBELUM (SALAH)
url: base_url + 'api/wilayah/search',
data: { kode_kecamatan: kodeKecamatan }

// SESUDAH (BENAR)
url: base_url + 'api/wilayah/search_kecamatan',
data: { id_kecamatan: kodeKecamatan }
```

## API Endpoints yang Benar

### 1. Search Kecamatan (Autocomplete)
- **URL:** `GET /api/wilayah/search_kecamatan`
- **Parameters:** 
  - `q`: keyword pencarian
  - `limit`: batas hasil (optional, default 10)
- **Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": "3171010",
      "text": "Gambir - Jakarta Pusat - DKI Jakarta",
      "kecamatan": "Gambir",
      "kabupaten": "Jakarta Pusat", 
      "provinsi": "DKI Jakarta"
    }
  ]
}
```

### 2. Get Detail Wilayah
- **URL:** `POST /api/wilayah/get_by_kode_kecamatan`
- **Parameters:**
  - `id_kecamatan`: ID kecamatan yang dipilih
- **Response:**
```json
{
  "success": true,
  "data": {
    "kecamatan": "Gambir",
    "kabupaten": "Jakarta Pusat",
    "provinsi": "DKI Jakarta",
    "formatted_address": "Gambir, Jakarta Pusat, DKI Jakarta"
  }
}
```

## Flow Kerja Sistem

1. **User mengetik** di field kecamatan
2. **JavaScript** mengirim AJAX ke `search_kecamatan` dengan parameter `q`
3. **Controller** query database dengan `LIKE` pada field kecamatan/kabupaten/provinsi
4. **Return** list dengan `id_kecamatan` sebagai value
5. **User memilih** salah satu option
6. **JavaScript** mengirim AJAX ke `get_by_kode_kecamatan` dengan parameter `id_kecamatan`
7. **Controller** query detail wilayah berdasarkan `id_kecamatan`
8. **Display** formatted address di form
9. **Update** hidden input `kode_kec` dengan value `id_kecamatan`

## Testing

Untuk testing sistem, jalankan file: `test_alamat_debug.php`

File ini akan menampilkan:
- Struktur tabel wilayah
- Sample data wilayah
- Test fungsi search
- Test fungsi get detail by ID

## Status

✅ **FIXED** - Sistem alamat sekarang menggunakan field database yang benar (`id_kecamatan`)

Autocomplete seharusnya sudah berfungsi normal ketika user mengetik di field kecamatan.

## Catatan Tambahan

- Form view (`lapor_diri.php`) sudah menggunakan structure yang benar, tidak perlu diubah
- Hidden input masih menggunakan name `kode_kec` untuk compatibility dengan sistem lain
- JavaScript akan menyimpan `id_kecamatan` ke hidden input `kode_kec`
- Routes sudah sesuai dengan method controller yang baru
