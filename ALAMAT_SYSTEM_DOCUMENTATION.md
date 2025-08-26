# Sistem Input Alamat dengan Integrasi Wilayah

## Overview
Sistem input alamat terintegrasi yang memungkinkan mahasiswa memilih kecamatan dan otomatis menampilkan informasi wilayah lengkap (Kecamatan, Kabupaten, Provinsi) dengan format alamat yang terstandarisasi.

## Fitur Utama

### 1. **Smart Kecamatan Selection**
- Autocomplete search dengan Select2
- Search berdasarkan nama kecamatan, kabupaten, atau provinsi
- Minimum 2 karakter untuk pencarian
- Responsive dropdown dengan informasi lengkap

### 2. **Auto Wilayah Display**
- Otomatis menampilkan wilayah setelah memilih kecamatan
- Format: "Kecamatan, Kabupaten, Provinsi"
- Read-only field yang tidak bisa diubah user
- Real-time update

### 3. **Detail Alamat Input**
- Field terpisah untuk detail alamat (jalan, nomor, RT/RW)
- Preview alamat lengkap real-time
- Format final: "Detail alamat (Kecamatan, Kabupaten, Provinsi)"

### 4. **Alamat Preview**
- Live preview alamat lengkap
- Update otomatis saat detail alamat berubah
- Visual feedback untuk user

## Struktur Database

### Tabel `mahasiswa`
```sql
- alamat (TEXT) : Alamat lengkap dengan format: "Detail alamat (Kecamatan, Kabupaten, Provinsi)"
- kode_kec (VARCHAR) : Kode kecamatan yang dipilih (id_kecamatan dari tabel wilayah)
```

### Tabel `wilayah`
```sql
- id (PRIMARY KEY)
- provinsi (VARCHAR)
- kabupaten (VARCHAR) 
- kecamatan (VARCHAR)
- id_kecamatan (VARCHAR) : Kode unik kecamatan
```

## Files yang Dibuat/Dimodifikasi

### 1. **Model Updates**
#### `Wilayah_model.php` - New Methods:
```php
- get_all_kecamatan_for_dropdown() : Dropdown data
- get_wilayah_by_kode_kecamatan($kode) : Get wilayah by kode
- format_alamat_lengkap($detail, $kode) : Format alamat
- search_kecamatan($keyword, $limit) : Autocomplete search
```

### 2. **Controller Baru**
#### `Wilayah.php` - API Endpoints:
```php
- get_by_kode_kecamatan() : AJAX - Get wilayah by kode
- search_kecamatan() : AJAX - Autocomplete search  
- get_all_kecamatan() : AJAX - All kecamatan data
```

### 3. **Frontend Assets**
#### `alamat-handler.js` - JavaScript Class:
```javascript
- AlamatHandler class : Handle semua logic alamat
- Select2 integration : Autocomplete kecamatan
- AJAX requests : Communication dengan backend
- Real-time preview : Update alamat preview
- Validation : Form validation
```

#### `alamat.css` - Styling:
```css
- Alamat section styling
- Select2 customization  
- Step-by-step layout
- Responsive design
- Loading states
```

### 4. **View Updates**
#### `lapor_diri.php` - Form Enhancement:
```html
- Select2 dropdown untuk kecamatan
- Wilayah display field (read-only)
- Detail alamat textarea
- Alamat preview section
- Step-by-step UI
```

### 5. **Routes**
#### `routes.php` - New API Routes:
```php
$route['api/wilayah/get-by-kode'] = 'wilayah/get_by_kode_kecamatan';
$route['api/wilayah/search'] = 'wilayah/search_kecamatan';
$route['api/wilayah/all-kecamatan'] = 'wilayah/get_all_kecamatan';
```

## Alur Kerja Sistem

### 1. **User Experience Flow**
```
1. User akses halaman lapor diri
2. Pada step "Data Pribadi":
   - User klik field "Kode Kecamatan"
   - Ketik minimum 2 karakter
   - Select2 shows autocomplete results
   - User pilih kecamatan dari dropdown

3. Setelah memilih kecamatan:
   - AJAX request ke api/wilayah/get-by-kode
   - System auto-fill "Wilayah Display" 
   - Field menjadi read-only

4. User isi "Detail Alamat":
   - Input jalan, nomor, RT/RW
   - Real-time update "Alamat Preview"
   - Format: Detail + (Kecamatan, Kabupaten, Provinsi)

5. Submit form:
   - Data alamat tersimpan dalam format lengkap
   - kode_kec tersimpan terpisah untuk referensi
```

### 2. **Technical Flow**
```
Frontend (JavaScript)
↓
Select2 autocomplete → api/wilayah/search
↓
User selects → api/wilayah/get-by-kode  
↓
Update UI → Real-time preview
↓
Form submit → Mahasiswa/create_user
↓
Database save → Format: "Detail (Kec, Kab, Prov)"
```

## API Endpoints

### 1. **GET/POST api/wilayah/search**
```javascript
Request:
{
    q: "search_term",
    limit: 20
}

Response:
{
    success: true,
    data: [
        {
            id: "3201010001",
            text: "Kecamatan A - Kabupaten B - Provinsi C",
            kecamatan: "Kecamatan A",
            kabupaten: "Kabupaten B", 
            provinsi: "Provinsi C"
        }
    ]
}
```

### 2. **POST api/wilayah/get-by-kode**
```javascript
Request:
{
    kode_kecamatan: "3201010001"
}

Response:
{
    success: true,
    data: {
        kecamatan: "Kecamatan A",
        kabupaten: "Kabupaten B",
        provinsi: "Provinsi C",
        formatted_address: "Kecamatan A, Kabupaten B, Provinsi C"
    }
}
```

## JavaScript Integration

### AlamatHandler Class Methods:
```javascript
- init() : Initialize semua components
- setupKodeKecamatanSelect() : Setup Select2 autocomplete
- updateWilayahDisplay(kode) : Update wilayah info via AJAX
- updateAlamatLengkap() : Real-time alamat preview
- validate() : Form validation
- showError(message) : Error handling
```

### Key Features:
- **Select2 Integration**: Smooth autocomplete experience
- **AJAX Handling**: Efficient API communication  
- **Real-time Updates**: Live preview alamat
- **Error Handling**: User-friendly error messages
- **Validation**: Comprehensive form validation

## CSS Styling Features

### Layout Components:
- **alamat-section**: Container dengan background dan border
- **alamat-step**: Step-by-step layout dengan numbering
- **wilayah-display**: Special styling untuk wilayah field
- **alamat-preview**: Preview area dengan conditional styling

### Interactive States:
- **Loading states**: Animation saat AJAX request
- **Error states**: Red border dan error message
- **Success states**: Green border untuk valid input
- **Disabled states**: Read-only fields styling

## Form Validation

### Frontend Validation:
```javascript
- Kode kecamatan: Must be selected
- Detail alamat: Must not be empty
- Real-time validation dengan visual feedback
- Error messages dengan SweetAlert2
```

### Backend Validation:
```php
- Existing NIK check
- File upload validation
- Database constraints
- Error handling dengan flashdata
```

## Data Storage Format

### Database Storage:
```sql
-- Tabel mahasiswa
alamat: "Jl. Merdeka No. 123, RT 01/RW 05 (Sukasari, Bandung, Jawa Barat)"
kode_kec: "3273041001"
```

### Data Retrieval:
```php
// Get alamat lengkap
$mahasiswa->alamat

// Get wilayah detail
$wilayah = $this->Wilayah_model->get_wilayah_by_kode_kecamatan($mahasiswa->kode_kec);
```

## Performance Optimization

### Frontend:
- **Debounced search**: 300ms delay untuk autocomplete
- **Cached results**: Select2 cache untuk performance
- **Minimal DOM manipulation**: Efficient updates
- **Lazy loading**: Load data hanya saat diperlukan

### Backend:
- **Indexed searches**: Database index pada id_kecamatan
- **Limited results**: Default limit 20 untuk autocomplete
- **Optimized queries**: Efficient SQL dengan select specific fields

## Error Handling

### JavaScript Errors:
```javascript
- AJAX timeout: Graceful degradation
- Network errors: User-friendly messages
- Invalid responses: Fallback handling
- Missing elements: Console warnings
```

### PHP Errors:
```php
- Database connection: Error logging
- Invalid kode_kec: Validation messages
- AJAX endpoint security: 404 for non-AJAX
- Model errors: Exception handling
```

## Security Features

### Input Validation:
- **CSRF Protection**: Form token validation
- **SQL Injection**: Prepared statements
- **XSS Prevention**: Input sanitization
- **AJAX Security**: Request method validation

### Access Control:
- **Authentication**: User session check
- **Authorization**: Role-based access
- **Rate Limiting**: Prevent abuse
- **Input Sanitization**: Clean user input

## Testing Checklist

### Functionality:
- ✅ Autocomplete kecamatan search
- ✅ Select kecamatan dari dropdown  
- ✅ Auto-fill wilayah display
- ✅ Real-time alamat preview
- ✅ Form submission dengan alamat lengkap
- ✅ Validation feedback
- ✅ Error handling

### Performance:
- ✅ Fast autocomplete response
- ✅ Smooth UI interactions
- ✅ Efficient AJAX requests
- ✅ Responsive layout
- ✅ Mobile compatibility

### Security:
- ✅ Input validation
- ✅ AJAX endpoint security
- ✅ SQL injection prevention
- ✅ XSS protection

## Browser Compatibility

### Supported Browsers:
- **Chrome**: 70+
- **Firefox**: 65+
- **Safari**: 12+
- **Edge**: 79+
- **Mobile**: iOS Safari 12+, Chrome Mobile 70+

### Dependencies:
- **jQuery**: 3.6+ (already included in Metronic)
- **Select2**: 4.1.0 (loaded via CDN)
- **SweetAlert2**: 11+ (already included)

## Future Enhancements

### Possible Improvements:
1. **Offline Support**: Cache wilayah data untuk offline use
2. **Geolocation**: Auto-detect location berdasarkan GPS
3. **Address Validation**: Integrate dengan Google Maps API
4. **Batch Import**: Import alamat dari Excel/CSV
5. **Analytics**: Track popular kecamatan selections

### Technical Debt:
- Add unit tests untuk JavaScript functions
- Implement caching untuk wilayah data
- Add database migration untuk indexes
- Optimize SQL queries dengan explain

## Conclusion

Sistem alamat baru memberikan user experience yang jauh lebih baik dengan:
- ✅ **Smart Search**: Autocomplete yang responsive dan akurat
- ✅ **Auto Format**: Alamat terformat otomatis dan konsisten  
- ✅ **Real-time Preview**: User dapat melihat hasil langsung
- ✅ **Better UX**: Step-by-step yang jelas dan intuitive
- ✅ **Data Quality**: Alamat tersimpan dalam format standar
- ✅ **Scalability**: Architecture yang mudah dikembangkan

Sistem ini siap untuk production dan dapat dengan mudah diintegrasikan ke form lain yang membutuhkan input alamat.
