# 🔧 Perbaikan Fitur Import Prodi - Upsert Feature

## 📋 Ringkasan Perbaikan

Fitur import Prodi telah diperbaiki untuk menangani duplicate data dengan lebih baik menggunakan **kode_prodi** sebagai unique key. Sistem sekarang mendukung mode **Insert/Update (Upsert)** yang secara otomatis melakukan update jika data sudah ada, atau insert jika data baru.

## ✨ Fitur Utama yang Diperbaiki

### 1. **Mode Import yang Diperbaiki**
- **Insert/Update (Upsert)** *(Default & Recommended)*
  - Jika `kode_prodi` sudah ada → **UPDATE** data existing
  - Jika `kode_prodi` belum ada → **INSERT** data baru
  - Tidak ada data yang terlewat atau error duplicate

- **Insert Only** *(Existing)*
  - Jika `kode_prodi` sudah ada → **SKIP** data (tidak error)
  - Jika `kode_prodi` belum ada → **INSERT** data baru

### 2. **Kode Prodi sebagai Unique Key**
- `kode_prodi` berfungsi sebagai primary identifier untuk detect duplicate
- Validasi dan handling duplicate otomatis berdasarkan field ini
- UI memberikan penjelasan yang jelas tentang pentingnya unique key

### 3. **Improved User Experience**
- Informasi mode import yang jelas dengan badge dan icon
- Alert box yang menjelaskan konsep unique key
- Flash message yang lebih informatif dengan detail operasi
- Visual feedback yang lebih baik

## 🛠️ File yang Dimodifikasi

### 1. **Controller: `application/controllers/admin/Prodi.php`**

**Perbaikan pada method `import_process()`:**
```php
// Default mode diubah dari 'insert' ke 'upsert'
$import_mode = $this->input->post('import_mode') ?: 'upsert';
```

**Perbaikan pada method `process_csv_file()`:**
```php
// Logic import yang diperbaiki
if ($import_mode === 'insert') {
    // Mode insert only - check duplicate first
    $existing = $this->Prodi_model->get_by_kode_prodi($prodi_data['kode_prodi']);
    
    if ($existing) {
        $skipped_count++; // Skip duplicate
    } else {
        // Insert new data
        if ($this->Prodi_model->create($prodi_data)) {
            $success_count++;
        }
    }
} else {
    // Mode upsert (insert or update)
    $result = $this->Prodi_model->upsert_by_kode_prodi($prodi_data);
    
    if ($result === 'inserted' || $result === 'updated') {
        $success_count++;
    }
}
```

**Enhanced Flash Messages:**
```php
// Add mode information to success message
if ($import_mode === 'insert') {
    $message .= " (Mode: Insert Only - Data duplicate dilewati)";
} else {
    $message .= " (Mode: Insert/Update - Data duplicate di-update)";
}
```

### 2. **Model: `application/models/Prodi_model.php`**

**Method baru untuk Upsert Operation:**
```php
/**
 * Insert or Update (Upsert) based on kode_prodi
 * Returns: 'inserted', 'updated', or false
 */
public function upsert_by_kode_prodi($data) {
    $existing = $this->get_by_kode_prodi($data['kode_prodi']);
    
    if ($existing) {
        // Update existing record
        $result = $this->update($existing->id, $data);
        return $result ? 'updated' : false;
    } else {
        // Insert new record
        $result = $this->create($data);
        return $result ? 'inserted' : false;
    }
}

/**
 * Batch upsert for import operations
 * More efficient for large datasets
 */
public function batch_upsert($data_array) {
    $results = [
        'inserted' => 0,
        'updated' => 0,
        'errors' => []
    ];
    
    foreach ($data_array as $index => $data) {
        $result = $this->upsert_by_kode_prodi($data);
        
        if ($result === 'inserted') {
            $results['inserted']++;
        } elseif ($result === 'updated') {
            $results['updated']++;
        } else {
            $results['errors'][] = "Data ke-" . ($index + 1) . " gagal diproses";
        }
    }
    
    return $results;
}
```

### 3. **View: `application/views/admin/setting/prodi_import.php`**

**Improved Import Mode Selection:**
```html
<div class="alert alert-info d-flex align-items-center mb-5">
    <i class="ki-solid ki-information-5 fs-2tx text-info me-4"></i>
    <div class="d-flex flex-column">
        <h5 class="mb-1">Kode Prodi sebagai Unique Key</h5>
        <span>Sistem akan menggunakan <strong>kode_prodi</strong> untuk mendeteksi data duplicate dan menentukan apakah akan insert atau update data.</span>
    </div>
</div>

<!-- Mode Upsert (Default) -->
<div class="form-check mb-4">
    <input class="form-check-input" type="radio" name="import_mode" value="upsert" id="mode_upsert" checked>
    <label class="form-check-label" for="mode_upsert">
        <strong>Insert atau Update (Upsert)</strong> 
        <span class="badge badge-light-success ms-2">Recommended</span>
        <div class="form-text text-muted mt-1">
            <i class="ki-solid ki-check-circle text-success me-1"></i>
            Jika <strong>kode_prodi</strong> sudah ada, data akan di-update (overwrite). 
            Jika belum ada, data baru akan ditambahkan.
        </div>
    </label>
</div>
```

**Enhanced Instructions:**
```html
<div class="alert alert-warning d-flex align-items-center mt-4">
    <i class="ki-solid ki-information-5 fs-2x text-warning me-3"></i>
    <div>
        <h6 class="mb-1">Penting: Kode Prodi sebagai Unique Key</h6>
        <small>Sistem menggunakan <strong>Kode Prodi</strong> untuk mendeteksi data duplicate. 
        Pastikan Kode Prodi unik untuk setiap program studi.</small>
    </div>
</div>
```

## 🧪 Testing Files

### 1. **Test Script: `test_prodi_import_upsert.php`**
- Comprehensive test page dengan sample data
- Visualisasi expected behavior untuk setiap mode
- Test case dengan duplicate data

### 2. **Sample CSV: `test_prodi_import_sample.csv`**
- Sample data dengan 2 duplicate entries
- Data untuk testing kedua mode import
- Format sesuai dengan template resmi

## 🎯 Test Cases

### Test Case 1: Mode Insert/Update (Upsert)
**Sample Data:**
```csv
Kampus,Kode PT,Program Studi,Jenjang,Kode Prodi
"UIN Sunan Kalijaga","001002","Teknik Informatika","S1","86201"
"UIN Sunan Kalijaga","001002","Pendidikan Agama Islam","S1","86202"
"UIN Sunan Kalijaga","001002","Teknik Informatika UPDATED","S1","86201"  # UPDATE
"UIN Walisongo","001003","Sistem Informasi","S1","86203"
"UIN Walisongo","001003","Pendidikan Agama Islam UPDATED","S1","86202"   # UPDATE
"UIN Raden Intan","001004","Manajemen","S1","86204"
```

**Expected Result:**
- ✅ **Berhasil: 4 data** (2 insert + 2 update)
- ✅ **Error: 0 data**
- ✅ **Dilewati: 0 data**
- 🔄 Data dengan kode 86201 dan 86202 di-update dengan nama baru

### Test Case 2: Mode Insert Only
**Sample Data:** *(Same as above)*

**Expected Result:**
- ✅ **Berhasil: 4 data** (4 insert)
- ✅ **Error: 0 data**
- ⏭️ **Dilewati: 2 data** (duplicate kode 86201 dan 86202)

## ✅ Benefits dari Perbaikan

### 1. **Zero Data Loss**
- Tidak ada data yang hilang karena duplicate error
- Mode upsert memastikan semua data terproses

### 2. **Flexible Import Options**
- User bisa pilih behavior yang sesuai kebutuhan
- Default mode (upsert) cocok untuk kebanyakan use case

### 3. **Better User Experience**
- Informasi yang jelas tentang unique key concept
- Flash message yang informatif
- Visual feedback yang membantu

### 4. **Data Integrity**
- Kode prodi tetap unik sebagai identifier
- Update data existing tanpa mengganggu struktur

## 🎉 Kesimpulan

Fitur import Prodi sekarang sudah **production-ready** dengan handling duplicate yang robust. Users dapat:

1. **Import data baru** tanpa khawatir duplicate error
2. **Update data existing** dengan mudah menggunakan mode upsert  
3. **Maintain data integrity** dengan kode_prodi sebagai unique key
4. **Mendapat feedback yang jelas** tentang hasil import

Perbaikan ini membuat fitur import menjadi lebih reliable dan user-friendly untuk kebutuhan manajemen data prodi yang dinamis.
