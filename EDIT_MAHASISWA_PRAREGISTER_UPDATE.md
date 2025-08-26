# Update Fitur Edit Mahasiswa Pra-Register

## Perubahan yang Dilakukan

### 1. Form Edit Disederhanakan

**Yang Dapat Diedit:**
- ✅ **NIK** (16 digit, validasi numeric)
- ✅ **Nama Lengkap** (required)
- ✅ **Password** (opsional, dengan konfirmasi)

**Yang Tidak Dapat Diedit (Read-only):**
- 🔒 Tahun Ajar
- 🔒 Batch
- 🔒 Status
- 🔒 Step

### 2. Validasi Form

**Frontend (JavaScript):**
- NIK harus 16 digit angka
- Nama wajib diisi
- Password dan konfirmasi password harus sama (jika diisi)
- Auto-format NIK input (hanya angka, maksimal 16 karakter)

**Backend (CodeIgniter):**
- NIK: required, exact_length[16], numeric
- Nama: required, max_length[255]
- Password: min_length[6] (opsional)
- Password_confirm: matches[password]

### 3. UI/UX Improvements

**Editable Fields:**
- Input fields dengan styling normal
- Validation feedback dengan border merah
- Helper text untuk guidance

**Read-only Fields:**
- Background abu-abu (bg-light)
- Readonly attribute
- Clearly labeled sebagai "Read-only"
- Separator visual antara editable dan read-only

### 4. Password Management

**Fitur:**
- Password field opsional (tidak wajib diisi)
- Menampilkan password saat ini (default NIK)
- Konfirmasi password untuk validasi
- Hanya update password jika field diisi
- Password di-hash dengan PASSWORD_DEFAULT

### 5. Controller Updates

**Method yang Diupdate:**
- `edit()`: Mengambil data dengan join untuk info tahun ajar & batch
- `update()`: Hanya memproses NIK, nama, dan password
- Validasi form yang disederhanakan
- Error handling yang proper

### 6. Security Features

**Keamanan:**
- ✅ CSRF protection
- ✅ Validasi duplikat NIK
- ✅ Password hashing
- ✅ Input sanitization
- ✅ SQL injection protection (Active Record)

## File yang Dimodifikasi

1. **`application/views/Mahasiswa/pra_register_edit.php`**
   - Form disederhanakan ke 3 field editable
   - Added read-only information section
   - Updated JavaScript validation
   - Improved UI/UX

2. **`application/controllers/MahasiswaPraRegister.php`**
   - Updated `edit()` method dengan join query
   - Modified `update()` method untuk 3 field saja
   - Simplified validation rules
   - Enhanced error handling

## Cara Penggunaan

1. **Akses Edit Form:**
   - Klik menu "Edit Data" pada dropdown di list mahasiswa
   - Form akan terbuka dengan data yang sudah ada

2. **Edit Data:**
   - NIK: Edit jika perlu (pastikan 16 digit)
   - Nama: Edit nama lengkap
   - Password: Isi jika ingin mengubah password (opsional)
   - Konfirmasi Password: Wajib jika mengisi password baru

3. **Submit:**
   - Klik "Simpan Perubahan"
   - Sistem akan validasi dan update data
   - Flash message akan muncul sesuai hasil operasi

## Benefit Perubahan

1. **Simplicity**: Form lebih sederhana dan fokus
2. **Security**: Mencegah perubahan data penting (tahun ajar, batch, status)
3. **User-friendly**: Clear indication field mana yang bisa diedit
4. **Consistency**: Tetap menggunakan design system yang sama
5. **Flexibility**: Admin masih bisa update data essential (NIK, nama, password)

Fitur ini cocok untuk use case dimana admin hanya perlu melakukan koreksi data dasar mahasiswa tanpa mengubah informasi akademik yang sudah ditetapkan.
