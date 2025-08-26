# CRUD Wilayah - Smart PPG

## Deskripsi
Fitur CRUD (Create, Read, Update, Delete) untuk mengelola data wilayah yang mencakup Provinsi, Kabupaten, Kecamatan, dan ID Kecamatan.

## Instalasi

### 1. Buat Tabel Database
Eksekusi script SQL berikut untuk membuat tabel `wilayah`:

```sql
CREATE TABLE IF NOT EXISTS `wilayah` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_kecamatan` varchar(20) NOT NULL,
  `provinsi` varchar(100) NOT NULL,
  `kabupaten` varchar(100) NOT NULL,
  `kecamatan` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_id_kecamatan` (`id_kecamatan`),
  KEY `idx_provinsi` (`provinsi`),
  KEY `idx_kabupaten` (`kabupaten`),
  KEY `idx_kecamatan` (`kecamatan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 2. Insert Data Contoh
```sql
INSERT INTO `wilayah` (`id_kecamatan`, `provinsi`, `kabupaten`, `kecamatan`) VALUES
('3201010', 'Jawa Barat', 'Bogor', 'Nanggung'),
('3201020', 'Jawa Barat', 'Bogor', 'Leuwiliang'),
('3201030', 'Jawa Barat', 'Bogor', 'Leuwisadeng'),
('3173010', 'DKI Jakarta', 'Jakarta Selatan', 'Jagakarsa'),
('3173020', 'DKI Jakarta', 'Jakarta Selatan', 'Pasar Minggu');
```

## File yang Dibuat/Diubah

### 1. Controller
- `application/controllers/admin/Wilayah.php` - Controller utama CRUD Wilayah

### 2. Model
- `application/models/Wilayah_model.php` - Model untuk operasi database

### 3. View
- `application/views/admin/setting/wilayah_index.php` - Halaman utama CRUD Wilayah

### 4. Route
- `application/config/routes.php` - Ditambahkan routing untuk wilayah

### 5. Sidebar Menu
- `application/views/layout/partials/sidebar/_navs/_menu.php` - Ditambahkan menu Wilayah

### 6. Testing
- `application/controllers/Test_Wilayah.php` - Controller untuk testing

## Fitur

### 1. Tampil Data (Read)
- Menampilkan semua data wilayah dalam bentuk tabel
- Fitur pencarian real-time
- Pagination otomatis
- Responsive design dengan Metronic template

### 2. Tambah Data (Create)
- Modal popup untuk form tambah data
- Validasi form client-side dan server-side
- Alert menggunakan SweetAlert2
- AJAX submission untuk pengalaman yang smooth

### 3. Edit Data (Update)
- Modal popup untuk form edit data
- Pre-filled form dengan data yang akan diedit
- Validasi unik untuk ID Kecamatan
- AJAX submission

### 4. Hapus Data (Delete)
- Konfirmasi dengan SweetAlert2 sebelum menghapus
- AJAX deletion
- Feedback alert setelah operasi

## Struktur Data

### Tabel: `wilayah`
| Field | Type | Description |
|-------|------|-------------|
| `id` | int(11) | Primary key, auto increment |
| `id_kecamatan` | varchar(20) | ID unik kecamatan, required, unique |
| `provinsi` | varchar(100) | Nama provinsi, required |
| `kabupaten` | varchar(100) | Nama kabupaten, required |
| `kecamatan` | varchar(100) | Nama kecamatan, required |
| `created_at` | timestamp | Waktu data dibuat |
| `updated_at` | timestamp | Waktu data terakhir diupdate |

## URL/Route

| Method | URL | Deskripsi |
|--------|-----|-----------|
| GET | `/admin/wilayah` | Halaman utama CRUD |
| POST | `/admin/wilayah/create` | Tambah data baru |
| POST | `/admin/wilayah/update` | Update data |
| POST | `/admin/wilayah/delete` | Hapus data |
| GET | `/admin/wilayah/get_by_id/{id}` | Get data by ID untuk edit |

## Akses Menu
Menu Wilayah dapat diakses melalui:
1. Sidebar → Setting → Wilayah
2. URL langsung: `/admin/wilayah`

## Validasi

### Client-side (JavaScript)
- Required fields validation
- Real-time form validation

### Server-side (PHP)
- Required field validation
- Max length validation
- Unique ID Kecamatan validation
- XSS protection dengan htmlspecialchars()

## Security
- Admin role authentication
- CSRF protection (jika diaktifkan)
- SQL injection protection dengan CodeIgniter Query Builder
- XSS protection

## Dependencies
- CodeIgniter 3.x
- Metronic 8.x theme
- jQuery
- DataTables
- SweetAlert2
- Bootstrap 5.x

## Testing
Untuk menguji instalasi, akses URL:
- `/test_wilayah` - Test koneksi database dan model
- `/test_wilayah/create_table` - Membuat tabel dan data contoh

## Troubleshooting

### 1. Error Database
- Pastikan database `uinbkt_smartppg` sudah dibuat
- Pastikan konfigurasi database di `config/database.php` sudah benar
- Pastikan tabel `wilayah` sudah dibuat

### 2. Error 404
- Pastikan routing sudah ditambahkan di `config/routes.php`
- Pastikan controller `Wilayah.php` berada di folder `controllers/admin/`

### 3. Error Permission
- Pastikan user sudah login sebagai admin
- Cek session management

### 4. JavaScript Error
- Pastikan library jQuery, DataTables, dan SweetAlert2 sudah dimuat
- Cek console browser untuk error JavaScript

## Customization

### Menambah Field Baru
1. Alter tabel database
2. Update model (`Wilayah_model.php`)
3. Update form di view (`wilayah_index.php`)
4. Update validation di controller (`Wilayah.php`)

### Mengubah Template
- Edit file view `wilayah_index.php`
- Sesuaikan dengan tema/template yang digunakan

### Menambah Fitur Search Advanced
- Update JavaScript di view
- Tambah method search di model
- Update controller untuk handle search

## Support
Untuk bantuan lebih lanjut, silakan hubungi developer atau cek dokumentasi CodeIgniter dan Metronic.
