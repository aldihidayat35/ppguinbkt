# Dokumentasi Implementasi Mahasiswa Pra-Register

## 📋 Overview
Sistem Mahasiswa Pra-Register adalah fitur yang memungkinkan admin untuk menambahkan mahasiswa baru dengan data minimal (NIK dan nama) yang belum mengisi lapor diri. Ketika mahasiswa login, mereka akan diarahkan langsung ke halaman lapor diri dengan notifikasi SweetAlert.

## 🏗️ Struktur File

### Controllers
- `application/controllers/MahasiswaPraRegister.php` - Controller utama untuk mengelola mahasiswa pra-register

### Views
- `application/views/Mahasiswa/pra_register.php` - Halaman daftar mahasiswa pra-register
- `application/views/Mahasiswa/pra_register_form.php` - Form untuk menambah mahasiswa baru

### Assets
- `assets/css/custom/mahasiswa-pra-register.css` - Styling khusus untuk halaman pra-register

### Modified Files
- `application/controllers/MahasiswaAuth.php` - Ditambahkan logika redirect ke lapor diri
- `application/views/front-end/lapor_diri.php` - Ditambahkan SweetAlert untuk notifikasi
- `application/views/layout/partials/sidebar/_navs/_menu.php` - Ditambahkan menu sidebar baru

## 🚀 Fitur Utama

### 1. Form Input Mahasiswa Pra-Register
- **NIK**: Username untuk login (validasi 16 digit)
- **Nama**: Nama lengkap mahasiswa
- **Tahun Ajar**: Dropdown tahun ajar yang tersedia
- **Batch**: Dropdown batch berdasarkan tahun ajar
- **Password**: Otomatis menggunakan NIK (hashed)

### 2. Halaman Daftar Mahasiswa Pra-Register
- Tampilkan hanya mahasiswa dengan status "Belum Mendaftar" atau "Proses Mendaftar"
- Filter berdasarkan tahun ajar dan batch
- Progress indicator (step 0-4)
- Aksi: Reset password, Hapus mahasiswa

### 3. Skenario Login Mahasiswa
1. Mahasiswa login dengan NIK/password
2. Sistem cek apakah mahasiswa belum mengisi lapor diri:
   - Status: "Belum Mendaftar" atau "Proses Mendaftar"
   - Step < 4 (belum selesai)
   - Field penting masih kosong
3. Jika belum lengkap, tampilkan SweetAlert dan redirect ke lapor diri
4. Jika sudah lengkap, lanjut ke halaman tugas

## 🎯 Menu Sidebar
Lokasi: **Data Master > Mahasiswa Pra-Register**
- Hanya dapat diakses oleh admin
- Icon: User plus
- URL: `/MahasiswaPraRegister`

## 🗄️ Database Schema

### Status Mahasiswa
- `Belum Mendaftar`: Baru dibuat via pra-register, belum login
- `Proses Mendaftar`: Sudah login tapi belum selesai mengisi
- `menunggu validasi`: Sudah selesai mengisi, menunggu validasi admin
- `Telah Registrasi`: Sudah divalidasi dan diterima

### Field Penting
```sql
nik VARCHAR(20) - Username dan password default
nama VARCHAR(100) - Nama lengkap
password VARCHAR(255) - Hash dari NIK
tahun_ajar_id INT - ID tahun ajar
batch_id INT - ID batch
status ENUM - Status pendaftaran
step INT - Progress pengisian (0-4)
```

## 🔧 Konfigurasi

### Dependencies
- Model: `Mahasiswa_model`, `TahunAjar_model`, `Batch_model`
- Library: `session`, `upload`
- Helper: `url`, `form`

### Permissions
- Admin: Akses penuh ke semua fitur pra-register
- Mahasiswa: Hanya bisa login dan mengisi lapor diri

## 📱 User Interface

### Filter Section
- Tahun Ajar dropdown
- Batch dropdown (filtered by tahun ajar)
- Button Filter dan Reset

### Table Features
- DataTables dengan pagination
- Search functionality
- Responsive design
- Progress indicator per mahasiswa

### Form Validation
- NIK: Required, 16 digit angka
- Nama: Required, string
- Tahun Ajar: Required, valid ID
- Batch: Required, valid ID

## 🔐 Security Features

### Password Security
- Password di-hash menggunakan `password_hash()`
- Default password menggunakan NIK
- Reset password tersedia untuk admin

### Access Control
- Admin only untuk CRUD operations
- Session-based authentication
- CSRF protection (via CI form helper)

## 🚦 Testing & Debugging

### Test URLs
- Halaman utama: `/MahasiswaPraRegister`
- Form tambah: `/MahasiswaPraRegister/create`
- Reset password: `/MahasiswaPraRegister/reset_password/{id}`
- Delete: `/MahasiswaPraRegister/delete/{id}`

### Debug Points
- Controller methods memiliki error handling
- Flash messages untuk feedback
- Console log untuk AJAX requests
- Form validation di client dan server side

## 📊 Analytics & Monitoring

### Metrics yang Dapat Dipantau
- Jumlah mahasiswa pra-register per tahun ajar/batch
- Progress rate mahasiswa (berapa yang sudah mulai mengisi)
- Conversion rate (dari pra-register ke registrasi lengkap)

### Report Features
- Filter berdasarkan periode
- Export data (bisa ditambahkan)
- Status summary dashboard

## 🔄 Workflow Integration

### Admin Workflow
1. Buat data mahasiswa pra-register
2. Monitor progress di dashboard
3. Reset password jika diperlukan
4. Hapus data yang tidak diperlukan

### Mahasiswa Workflow
1. Receive NIK dari admin
2. Login dengan NIK/NIK
3. Dapat notifikasi untuk mengisi lapor diri
4. Mengisi form lapor diri step by step
5. Submit untuk validasi admin

## 🛠️ Maintenance

### Regular Tasks
- Cleanup mahasiswa yang tidak aktif
- Update batch dan tahun ajar sesuai periode
- Monitor dan optimize database queries
- Backup data secara berkala

### Performance Optimization
- Index pada field nik, tahun_ajar_id, batch_id
- Pagination untuk large datasets
- Caching untuk dropdown data
- Optimize SQL queries di model

## 🐛 Troubleshooting

### Common Issues
1. **Menu tidak muncul**: Pastikan role adalah 'admin'
2. **Form tidak submit**: Check validation JavaScript dan PHP
3. **Login redirect loop**: Check logika `is_belum_lapor_diri()`
4. **SweetAlert tidak muncul**: Check session flag dan JavaScript load

### Error Handling
- Try-catch pada database operations
- Flash messages untuk user feedback
- Log errors untuk debugging
- Graceful fallbacks untuk failed operations

## 📈 Future Enhancements

### Possible Improvements
- Bulk import mahasiswa via Excel
- Email notification system
- SMS integration untuk NIK/password
- Advanced reporting dashboard
- API endpoints untuk mobile app
- Real-time progress tracking
- Automated reminder system

## 🔗 Related Documentation
- [Sistem Lapor Diri](LAPOR_DIRI_DOCUMENTATION.md)
- [User Authentication](AUTH_DOCUMENTATION.md)
- [Database Schema](DATABASE_SCHEMA.md)
- [Admin Panel Guide](ADMIN_PANEL_GUIDE.md)
