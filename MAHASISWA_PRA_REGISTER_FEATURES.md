# Dokumentasi Fitur Mahasiswa Pra-Register

## Fitur yang Telah Ditambahkan

### 1. Edit Data Mahasiswa Pra-Register

**Lokasi File:**
- Controller: `application/controllers/MahasiswaPraRegister.php` (method `edit()` dan `update()`)
- View: `application/views/Mahasiswa/pra_register_edit.php`

**Fitur:**
- Edit data NIK, Nama, Tahun Ajar, Batch, Email, Nomor Telepon, Status, dan Step
- Validasi form lengkap dengan pesan error
- Dynamic loading batch berdasarkan tahun ajar yang dipilih
- Validasi duplikat NIK
- Auto-update password jika NIK berubah
- Flash message untuk feedback user

**Cara Menggunakan:**
1. Klik tombol "Edit Data" pada dropdown menu di setiap row mahasiswa
2. Akan redirect ke halaman edit dengan form yang sudah terisi data lama
3. Ubah data yang diperlukan
4. Klik "Simpan Perubahan"

### 2. Hapus Satu Data

**Lokasi File:**
- Controller: `application/controllers/MahasiswaPraRegister.php` (method `delete()` - sudah ada sebelumnya)
- View: `application/views/Mahasiswa/pra_register.php` (JavaScript confirmation)

**Fitur:**
- Hapus mahasiswa individual dengan konfirmasi SweetAlert
- Hanya bisa hapus mahasiswa dengan status "Belum Mendaftar"
- Flash message untuk feedback

**Cara Menggunakan:**
1. Klik tombol "Hapus" pada dropdown menu di setiap row mahasiswa
2. Konfirmasi melalui dialog SweetAlert
3. Data akan terhapus jika dikonfirmasi

### 3. Hapus Data Massal

**Lokasi File:**
- Controller: `application/controllers/MahasiswaPraRegister.php` (method `delete_multiple()`)
- View: `application/views/Mahasiswa/pra_register.php` (JavaScript + checkbox)

**Fitur:**
- Checkbox "Select All" untuk memilih semua data
- Checkbox individual untuk setiap row mahasiswa
- Button "Hapus Terpilih" yang hanya muncul jika ada data terpilih
- Counter jumlah data terpilih
- Konfirmasi dengan daftar nama mahasiswa yang akan dihapus
- AJAX untuk proses hapus tanpa reload halaman
- Validasi hanya mahasiswa dengan status "Belum Mendaftar" yang bisa dihapus
- Loading indicator saat proses hapus

**Cara Menggunakan:**
1. Pilih checkbox pada data mahasiswa yang ingin dihapus
2. Atau gunakan checkbox "Select All" untuk pilih semua
3. Klik tombol "Hapus Terpilih" yang muncul di header
4. Konfirmasi melalui dialog yang menampilkan daftar nama mahasiswa
5. Data akan terhapus via AJAX

## Update yang Dilakukan pada File

### 1. View `pra_register.php`
- Menambahkan checkbox untuk select all dan individual selection
- Menambahkan tombol "Hapus Terpilih" dengan counter
- Menambahkan menu "Edit Data" pada dropdown
- JavaScript untuk handling checkbox selection
- JavaScript untuk mass delete dengan AJAX
- Update DataTable configuration untuk handle checkbox

### 2. Controller `MahasiswaPraRegister.php`
- Menambahkan method `edit()` untuk form edit
- Menambahkan method `update()` untuk proses update data
- Menambahkan method `delete_multiple()` untuk hapus massal via AJAX
- Menambahkan method `get_batches_by_tahun_ajar()` untuk dynamic loading batch
- Load library `form_validation` di constructor

### 3. View `pra_register_edit.php` (File Baru)
- Form edit lengkap dengan semua field yang diperlukan
- Dynamic loading batch berdasarkan tahun ajar
- Form validation dengan feedback visual
- Responsive design menggunakan Metronic template

## Validasi & Keamanan

### Edit Data:
- Validasi required fields (NIK, Nama, Tahun Ajar, Batch)
- Validasi format NIK (16 digit numeric)
- Validasi format email
- Validasi duplikat NIK
- CSRF protection

### Hapus Data:
- Hanya mahasiswa dengan status "Belum Mendaftar" yang bisa dihapus
- Konfirmasi untuk mencegah penghapusan tidak sengaja
- CSRF protection untuk AJAX request

## Teknologi yang Digunakan

- **Backend**: CodeIgniter 3, PHP, MySQL
- **Frontend**: Bootstrap (Metronic template), jQuery, DataTables
- **UI Components**: SweetAlert2 untuk dialog
- **AJAX**: jQuery AJAX untuk operasi tanpa reload
- **Icons**: KTIcons (Keenthemes icons)

## Catatan Implementasi

1. Semua fitur menggunakan design pattern yang konsisten dengan aplikasi yang sudah ada
2. Responsive design untuk mobile compatibility
3. User-friendly interface dengan feedback yang jelas
4. Error handling yang proper untuk semua operasi
5. Performance optimization dengan AJAX untuk operasi yang tidak memerlukan full page reload
