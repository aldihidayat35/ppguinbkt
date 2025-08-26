<!DOCTYPE html>
<html>
<head>
    <title>Demo Format Alamat Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .demo-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .format-example {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        
        .old-format {
            background: #fff3cd;
            border-color: #ffeaa7;
        }
        
        .new-format {
            background: #d1ecf1;
            border-color: #bee5eb;
        }
        
        .preview-box {
            background: white;
            border: 2px solid #007bff;
            border-radius: 6px;
            padding: 15px;
            margin: 10px 0;
            font-family: 'Courier New', monospace;
            font-size: 14px;
        }
        
        .step-demo {
            background: #e7f3ff;
            border-left: 4px solid #007bff;
            padding: 15px;
            margin: 15px 0;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="demo-container">
        
        <h1><i class="fas fa-map-marker-alt text-primary"></i> Demo Format Alamat Baru</h1>
        <p class="lead">Menampilkan format alamat yang telah diperbarui sesuai permintaan.</p>

        <!-- Perbandingan Format -->
        <div class="row">
            <div class="col-md-6">
                <div class="format-example old-format">
                    <h5><i class="fas fa-times-circle text-warning"></i> Format Lama</h5>
                    <code>Jl. Sudirman No. 123 (Gambir, Jakarta Pusat, DKI Jakarta)</code>
                </div>
            </div>
            <div class="col-md-6">
                <div class="format-example new-format">
                    <h5><i class="fas fa-check-circle text-success"></i> Format Baru</h5>
                    <code>Jl. Sudirman No. 123, kecamatan Gambir, kabupaten Jakarta Pusat, provinsi DKI Jakarta</code>
                </div>
            </div>
        </div>

        <!-- Demo Interaktif -->
        <h3>Demo Interaktif</h3>
        
        <div class="step-demo">
            <h6><i class="fas fa-step-forward"></i> Step 1: Pilih Kecamatan</h6>
            <select id="demo_kecamatan" class="form-select">
                <option value="">-- Pilih Kecamatan --</option>
                <option value='{"kecamatan":"Gambir","kabupaten":"Jakarta Pusat","provinsi":"DKI Jakarta"}'>Gambir - Jakarta Pusat - DKI Jakarta</option>
                <option value='{"kecamatan":"Menteng","kabupaten":"Jakarta Pusat","provinsi":"DKI Jakarta"}'>Menteng - Jakarta Pusat - DKI Jakarta</option>
                <option value='{"kecamatan":"Tanah Abang","kabupaten":"Jakarta Pusat","provinsi":"DKI Jakarta"}'>Tanah Abang - Jakarta Pusat - DKI Jakarta</option>
                <option value='{"kecamatan":"Kebayoran Baru","kabupaten":"Jakarta Selatan","provinsi":"DKI Jakarta"}'>Kebayoran Baru - Jakarta Selatan - DKI Jakarta</option>
                <option value='{"kecamatan":"Bandung Wetan","kabupaten":"Bandung","provinsi":"Jawa Barat"}'>Bandung Wetan - Bandung - Jawa Barat</option>
            </select>
        </div>

        <div class="step-demo">
            <h6><i class="fas fa-step-forward"></i> Step 2: Preview Wilayah Terpilih</h6>
            <input type="text" id="demo_wilayah_display" class="form-control" placeholder="Pilih kecamatan terlebih dahulu..." readonly>
        </div>

        <div class="step-demo">
            <h6><i class="fas fa-step-forward"></i> Step 3: Isi Detail Alamat</h6>
            <input type="text" id="demo_detail_alamat" class="form-control" placeholder="Contoh: Jl. Sudirman No. 123, RT 01/RW 02">
        </div>

        <div class="step-demo">
            <h6><i class="fas fa-eye"></i> Step 4: Preview Alamat Lengkap</h6>
            <div class="preview-box" id="demo_alamat_lengkap">
                <em>Alamat lengkap akan muncul di sini...</em>
            </div>
        </div>

        <!-- Contoh Output -->
        <h3>Contoh Output Format Baru</h3>
        
        <div class="row">
            <div class="col-md-12">
                <h6>Contoh 1: Jakarta</h6>
                <div class="preview-box">
                    Jl. Gatot Subroto No. 45, RT 12/RW 03, kecamatan Menteng, kabupaten Jakarta Pusat, provinsi DKI Jakarta
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <h6>Contoh 2: Bandung</h6>
                <div class="preview-box">
                    Jl. Asia Afrika No. 152, Kompleks Braga City Walk, kecamatan Sumur Bandung, kabupaten Bandung, provinsi Jawa Barat
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <h6>Contoh 3: Surabaya</h6>
                <div class="preview-box">
                    Jl. Pemuda No. 33-37, Gedung Graha Pena Lt. 15, kecamatan Embong Kaliasin, kabupaten Surabaya, provinsi Jawa Timur
                </div>
            </div>
        </div>

        <!-- Keunggulan Format Baru -->
        <h3>Keunggulan Format Baru</h3>
        <div class="row">
            <div class="col-md-6">
                <h6><i class="fas fa-plus-circle text-success"></i> Keunggulan</h6>
                <ul>
                    <li><strong>Lebih eksplisit:</strong> Jelas menyebutkan "kecamatan", "kabupaten", "provinsi"</li>
                    <li><strong>Konsisten:</strong> Format yang sama di semua data</li>
                    <li><strong>Mudah parsing:</strong> Mudah dipisah berdasarkan keyword</li>
                    <li><strong>Professional:</strong> Format yang lebih formal</li>
                </ul>
            </div>
            <div class="col-md-6">
                <h6><i class="fas fa-info-circle text-info"></i> Use Cases</h6>
                <ul>
                    <li>Form registrasi mahasiswa</li>
                    <li>Data alamat untuk surat menyurat</li>
                    <li>Integration dengan sistem lain</li>
                    <li>Export data ke Excel/PDF</li>
                </ul>
            </div>
        </div>

        <div class="alert alert-info mt-4">
            <h6><i class="fas fa-lightbulb"></i> Info</h6>
            <p>Format baru ini telah diterapkan di sistem alamat pada form lapor diri. Semua data yang tersimpan akan menggunakan format ini secara konsisten.</p>
            <p><strong>Test di form asli:</strong> <a href="lapor-diri" target="_blank" class="btn btn-primary btn-sm">Buka Form Lapor Diri</a></p>
        </div>

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    const kecamatanSelect = $('#demo_kecamatan');
    const wilayahDisplay = $('#demo_wilayah_display');
    const detailAlamat = $('#demo_detail_alamat');
    const alamatLengkap = $('#demo_alamat_lengkap');
    
    let currentWilayah = null;
    
    // Event ketika kecamatan berubah
    kecamatanSelect.on('change', function() {
        const selectedValue = $(this).val();
        if (selectedValue) {
            currentWilayah = JSON.parse(selectedValue);
            const formattedDisplay = `kecamatan ${currentWilayah.kecamatan}, kabupaten ${currentWilayah.kabupaten}, provinsi ${currentWilayah.provinsi}`;
            wilayahDisplay.val(formattedDisplay);
            updateAlamatLengkap();
        } else {
            currentWilayah = null;
            wilayahDisplay.val('');
            updateAlamatLengkap();
        }
    });
    
    // Event ketika detail alamat berubah
    detailAlamat.on('input', function() {
        updateAlamatLengkap();
    });
    
    function updateAlamatLengkap() {
        const detail = detailAlamat.val().trim();
        
        if (detail && currentWilayah) {
            const alamat = `${detail}, kecamatan ${currentWilayah.kecamatan}, kabupaten ${currentWilayah.kabupaten}, provinsi ${currentWilayah.provinsi}`;
            alamatLengkap.html(alamat);
        } else if (detail) {
            alamatLengkap.html(detail);
        } else {
            alamatLengkap.html('<em>Alamat lengkap akan muncul di sini...</em>');
        }
    }
});
</script>

</body>
</html>
