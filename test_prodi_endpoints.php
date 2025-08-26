<?php
/**
 * Test file untuk memastikan semua endpoint prodi bekerja dengan baik
 * Jalankan file ini di browser untuk testing: http://localhost/uinbkt.smartppg.com/test_prodi_endpoints.php
 */

// Pastikan file ini dapat diakses langsung
if (!defined('BASEPATH')) {
    define('BASEPATH', 'test');
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Prodi Endpoints</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .test-section { 
            margin-bottom: 30px; 
            padding: 20px; 
            border: 1px solid #ddd; 
            border-radius: 5px; 
        }
        .result { 
            background: #f5f5f5; 
            padding: 10px; 
            margin-top: 10px; 
            border-radius: 3px; 
        }
        button { 
            padding: 8px 16px; 
            margin: 5px; 
            cursor: pointer; 
        }
        .success { color: green; }
        .error { color: red; }
        #prodi-select { width: 300px; padding: 5px; }
        .auto-fill-fields { margin-top: 15px; }
        .auto-fill-fields input { 
            width: 200px; 
            padding: 5px; 
            margin: 3px 0; 
            display: block; 
        }
    </style>
</head>
<body>
    <h1>Test Prodi Endpoints</h1>
    
    <div class="test-section">
        <h3>1. Test Get All Prodi (untuk dropdown)</h3>
        <button onclick="testGetAllProdi()">Test Get All Prodi</button>
        <div id="result-all-prodi" class="result"></div>
    </div>

    <div class="test-section">
        <h3>2. Test Search Prodi</h3>
        <input type="text" id="search-input" placeholder="Cari prodi (contoh: Informatika)" style="width: 200px; padding: 5px;">
        <button onclick="testSearchProdi()">Search Prodi</button>
        <div id="result-search-prodi" class="result"></div>
    </div>

    <div class="test-section">
        <h3>3. Test Get Prodi Detail</h3>
        <input type="text" id="kode-prodi-input" placeholder="Masukkan kode_prodi" style="width: 200px; padding: 5px;">
        <button onclick="testGetProdiDetail()">Get Detail</button>
        <div id="result-prodi-detail" class="result"></div>
    </div>

    <div class="test-section">
        <h3>4. Test Complete Auto-Fill Simulation</h3>
        <p>Pilih prodi dari dropdown untuk test auto-fill:</p>
        <select id="prodi-select">
            <option value="">-- Pilih Program Studi --</option>
        </select>
        
        <div class="auto-fill-fields">
            <label>Data yang akan di-auto-fill:</label>
            <input type="text" id="prodi_s1" placeholder="Prodi S1" readonly>
            <input type="text" id="kode_pt" placeholder="Kode PT" readonly>
            <input type="text" id="kode_ps" placeholder="Kode PS" readonly>
            <input type="text" id="nama_kampus" placeholder="Nama Kampus" readonly>
        </div>
        
        <div id="result-auto-fill" class="result"></div>
    </div>

    <script>
        const baseUrl = window.location.origin + window.location.pathname.replace('test_prodi_endpoints.php', '');
        
        function testGetAllProdi() {
            const resultDiv = document.getElementById('result-all-prodi');
            resultDiv.innerHTML = 'Loading...';
            
            fetch(baseUrl + 'prodi/get_all_prodi')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        resultDiv.innerHTML = `
                            <span class="success">✓ Success!</span><br>
                            <strong>Total prodi:</strong> ${data.data.length}<br>
                            <strong>Sample data:</strong><br>
                            <pre>${JSON.stringify(data.data.slice(0, 3), null, 2)}</pre>
                        `;
                        
                        // Populate dropdown untuk test auto-fill
                        const select = document.getElementById('prodi-select');
                        select.innerHTML = '<option value="">-- Pilih Program Studi --</option>';
                        data.data.forEach(prodi => {
                            const option = document.createElement('option');
                            option.value = prodi.kode_prodi;
                            option.textContent = `${prodi.kode_prodi} - ${prodi.program_studi} - ${prodi.jenjang}`;
                            select.appendChild(option);
                        });
                    } else {
                        resultDiv.innerHTML = `<span class="error">✗ Error:</span> ${data.message}`;
                    }
                })
                .catch(error => {
                    resultDiv.innerHTML = `<span class="error">✗ Fetch Error:</span> ${error.message}`;
                });
        }
        
        function testSearchProdi() {
            const query = document.getElementById('search-input').value;
            const resultDiv = document.getElementById('result-search-prodi');
            
            if (!query.trim()) {
                resultDiv.innerHTML = '<span class="error">Masukkan kata kunci pencarian</span>';
                return;
            }
            
            resultDiv.innerHTML = 'Loading...';
            
            fetch(baseUrl + 'prodi/search_prodi', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'q=' + encodeURIComponent(query)
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        resultDiv.innerHTML = `
                            <span class="success">✓ Success!</span><br>
                            <strong>Found:</strong> ${data.data.length} results<br>
                            <strong>Results:</strong><br>
                            <pre>${JSON.stringify(data.data, null, 2)}</pre>
                        `;
                    } else {
                        resultDiv.innerHTML = `<span class="error">✗ Error:</span> ${data.message}`;
                    }
                })
                .catch(error => {
                    resultDiv.innerHTML = `<span class="error">✗ Fetch Error:</span> ${error.message}`;
                });
        }
        
        function testGetProdiDetail() {
            const kodeProdi = document.getElementById('kode-prodi-input').value;
            const resultDiv = document.getElementById('result-prodi-detail');
            
            if (!kodeProdi.trim()) {
                resultDiv.innerHTML = '<span class="error">Masukkan kode prodi</span>';
                return;
            }
            
            resultDiv.innerHTML = 'Loading...';
            
            fetch(baseUrl + 'prodi/get_prodi_detail', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'kode_prodi=' + encodeURIComponent(kodeProdi)
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        resultDiv.innerHTML = `
                            <span class="success">✓ Success!</span><br>
                            <strong>Detail Prodi:</strong><br>
                            <pre>${JSON.stringify(data.data, null, 2)}</pre>
                        `;
                    } else {
                        resultDiv.innerHTML = `<span class="error">✗ Error:</span> ${data.message}`;
                    }
                })
                .catch(error => {
                    resultDiv.innerHTML = `<span class="error">✗ Fetch Error:</span> ${error.message}`;
                });
        }
        
        // Auto-fill simulation
        document.getElementById('prodi-select').addEventListener('change', function() {
            const kodeProdi = this.value;
            const resultDiv = document.getElementById('result-auto-fill');
            
            if (!kodeProdi) {
                // Clear fields
                document.getElementById('prodi_s1').value = '';
                document.getElementById('kode_pt').value = '';
                document.getElementById('kode_ps').value = '';
                document.getElementById('nama_kampus').value = '';
                resultDiv.innerHTML = '';
                return;
            }
            
            resultDiv.innerHTML = 'Loading auto-fill data...';
            
            fetch(baseUrl + 'prodi/get_prodi_detail', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'kode_prodi=' + encodeURIComponent(kodeProdi)
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const prodi = data.data;
                        
                        // Auto-fill fields
                        document.getElementById('prodi_s1').value = prodi.program_studi;
                        document.getElementById('kode_pt').value = prodi.kode_pt;
                        document.getElementById('kode_ps').value = prodi.kode_prodi;
                        document.getElementById('nama_kampus').value = prodi.kampus;
                        
                        resultDiv.innerHTML = `
                            <span class="success">✓ Auto-fill berhasil!</span><br>
                            Data telah diisi otomatis berdasarkan pilihan prodi.
                        `;
                    } else {
                        resultDiv.innerHTML = `<span class="error">✗ Error auto-fill:</span> ${data.message}`;
                    }
                })
                .catch(error => {
                    resultDiv.innerHTML = `<span class="error">✗ Auto-fill Error:</span> ${error.message}`;
                });
        });
        
        // Load prodi data saat halaman dimuat
        window.addEventListener('load', function() {
            testGetAllProdi();
        });
    </script>
</body>
</html>
