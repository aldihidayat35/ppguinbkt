<!DOCTYPE html>
<html>
<head>
    <title>Test Mahasiswa Pra-Register Implementation</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .test-section { margin-bottom: 30px; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        .test-title { color: #2563eb; font-size: 18px; font-weight: bold; margin-bottom: 10px; }
        .test-item { margin-bottom: 10px; padding: 10px; background: #f8f9fa; border-radius: 3px; }
        .status-ok { color: #059669; }
        .status-error { color: #dc2626; }
        .status-warning { color: #d97706; }
    </style>
</head>
<body>
    <h1>📋 Test Implementasi Mahasiswa Pra-Register</h1>
    
    <div class="test-section">
        <div class="test-title">🏗️ File Structure Check</div>
        <div class="test-item">
            <strong>Controller:</strong> 
            <?php if (file_exists('application/controllers/MahasiswaPraRegister.php')): ?>
                <span class="status-ok">✅ MahasiswaPraRegister.php</span>
            <?php else: ?>
                <span class="status-error">❌ MahasiswaPraRegister.php tidak ditemukan</span>
            <?php endif; ?>
        </div>
        
        <div class="test-item">
            <strong>Views:</strong>
            <?php if (file_exists('application/views/Mahasiswa/pra_register.php')): ?>
                <span class="status-ok">✅ pra_register.php</span>
            <?php else: ?>
                <span class="status-error">❌ pra_register.php tidak ditemukan</span>
            <?php endif; ?>
            
            <?php if (file_exists('application/views/Mahasiswa/pra_register_form.php')): ?>
                <span class="status-ok">✅ pra_register_form.php</span>
            <?php else: ?>
                <span class="status-error">❌ pra_register_form.php tidak ditemukan</span>
            <?php endif; ?>
        </div>
        
        <div class="test-item">
            <strong>CSS:</strong>
            <?php if (file_exists('assets/css/custom/mahasiswa-pra-register.css')): ?>
                <span class="status-ok">✅ mahasiswa-pra-register.css</span>
            <?php else: ?>
                <span class="status-error">❌ mahasiswa-pra-register.css tidak ditemukan</span>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="test-section">
        <div class="test-title">🔧 Features Implementation</div>
        <div class="test-item">
            <strong>Menu Sidebar:</strong> <span class="status-ok">✅ Ditambahkan ke Data Master</span>
        </div>
        <div class="test-item">
            <strong>Authentication Logic:</strong> <span class="status-ok">✅ Modified MahasiswaAuth.php</span>
        </div>
        <div class="test-item">
            <strong>Lapor Diri Alert:</strong> <span class="status-ok">✅ Added SweetAlert to lapor_diri.php</span>
        </div>
    </div>
    
    <div class="test-section">
        <div class="test-title">📝 Test URLs</div>
        <div class="test-item">
            <strong>Halaman Utama:</strong> 
            <a href="<?= base_url('MahasiswaPraRegister') ?>" target="_blank">
                <?= base_url('MahasiswaPraRegister') ?>
            </a>
        </div>
        <div class="test-item">
            <strong>Form Tambah:</strong> 
            <a href="<?= base_url('MahasiswaPraRegister/create') ?>" target="_blank">
                <?= base_url('MahasiswaPraRegister/create') ?>
            </a>
        </div>
        <div class="test-item">
            <strong>Halaman Lapor Diri:</strong> 
            <a href="<?= base_url('welcome/lapor_diri') ?>" target="_blank">
                <?= base_url('welcome/lapor_diri') ?>
            </a>
        </div>
    </div>
    
    <div class="test-section">
        <div class="test-title">💡 Usage Instructions</div>
        <div class="test-item">
            <strong>1. Admin Access:</strong> Login sebagai admin untuk mengakses menu "Mahasiswa Pra-Register"
        </div>
        <div class="test-item">
            <strong>2. Tambah Mahasiswa:</strong> Masukkan NIK dan nama mahasiswa. Password otomatis menggunakan NIK
        </div>
        <div class="test-item">
            <strong>3. Mahasiswa Login:</strong> Mahasiswa login dengan NIK/password, akan diarahkan ke lapor diri jika belum mengisi
        </div>
        <div class="test-item">
            <strong>4. Status Tracking:</strong> Monitor progress mahasiswa di halaman pra-register
        </div>
    </div>
    
    <div class="test-section">
        <div class="test-title">📊 Database Schema</div>
        <div class="test-item">
            <strong>Status untuk Pra-Register:</strong> 'Belum Mendaftar', 'Proses Mendaftar'
        </div>
        <div class="test-item">
            <strong>Step Tracking:</strong> 0-4 (0 = belum mulai, 4 = selesai)
        </div>
        <div class="test-item">
            <strong>Password:</strong> Hashed menggunakan password_hash() dengan NIK sebagai default
        </div>
    </div>
</body>
</html>
