<?php
// Test pencarian kecamatan dengan pendekatan baru

require_once 'application/config/database.php';

// Setup database connection
$conn = new mysqli(
    $db['default']['hostname'],
    $db['default']['username'],
    $db['default']['password'],
    $db['default']['database']
);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h2>Demo Fitur Pencarian Kecamatan Baru</h2>";

// Sample data untuk demo
$sql = "SELECT id_kecamatan, CONCAT(kecamatan, ' - ', kabupaten, ' - ', provinsi) as display_text 
        FROM wilayah 
        ORDER BY provinsi ASC, kabupaten ASC, kecamatan ASC 
        LIMIT 50";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Demo Pencarian Kecamatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Search Input Styling */
        #kecamatan_search {
            border: 2px solid #e3e6f0;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: white;
        }

        #kecamatan_search:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
            outline: none;
        }

        #kecamatan_search::placeholder {
            color: #8892b0;
            font-style: italic;
        }

        /* Search Results Info */
        #search_results_info {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            padding: 8px 12px;
            margin-top: 8px;
            font-size: 13px;
            transition: all 0.3s ease;
        }

        #kode_kec_select {
            max-height: 300px;
            overflow-y: auto;
        }

        .demo-container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }

        .feature-list {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="demo-container">
        
        <div class="feature-list">
            <h4><i class="fas fa-star text-warning"></i> Fitur Pencarian Baru</h4>
            <ul>
                <li><strong>Pencarian ID Kecamatan:</strong> Ketik angka ID (contoh: 3201, 1101)</li>
                <li><strong>Pencarian Nama:</strong> Ketik nama kecamatan, kabupaten, atau provinsi</li>
                <li><strong>Real-time Filter:</strong> Hasil langsung muncul saat mengetik</li>
                <li><strong>Auto-select:</strong> Otomatis terpilih jika hanya 1 hasil</li>
                <li><strong>Escape key:</strong> Tekan ESC untuk reset pencarian</li>
            </ul>
        </div>

        <div class="mb-5">
            <label class="form-label fw-bold">Demo Pencarian Kecamatan</label>
            
            <!-- Search Input -->
            <div class="mb-3">
                <input type="text" id="kecamatan_search" class="form-control" placeholder="Cari berdasarkan ID kecamatan atau nama kecamatan...">
                <div class="form-text">
                    <i class="fas fa-search"></i> Ketik ID kecamatan (contoh: 3201) atau nama kecamatan (contoh: Jakarta)
                </div>
            </div>
            
            <!-- Dropdown -->
            <select id="kode_kec_select" name="kode_kec" class="form-select form-select-lg">
                <option value="">-- Pilih Kecamatan --</option>
                <?php if($result && $result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <option value="<?= htmlspecialchars($row['id_kecamatan']) ?>" 
                                data-id="<?= htmlspecialchars($row['id_kecamatan']) ?>"
                                data-text="<?= strtolower($row['display_text']) ?>">
                            <?= htmlspecialchars($row['display_text']) ?>
                        </option>
                    <?php endwhile; ?>
                <?php endif; ?>
            </select>
            
            <!-- Results info -->
            <div id="search_results_info" class="form-text mt-2" style="display: none;">
                <i class="fas fa-info-circle"></i> <span id="results_count">0</span> hasil ditemukan
            </div>
        </div>

        <!-- Selected Result -->
        <div class="mt-4">
            <label class="form-label fw-bold">Hasil Pilihan:</label>
            <div id="selected_result" class="alert alert-info" style="display: none;">
                <strong>ID Kecamatan:</strong> <span id="selected_id">-</span><br>
                <strong>Nama Lengkap:</strong> <span id="selected_text">-</span>
            </div>
        </div>

        <!-- Instructions -->
        <div class="mt-4">
            <h5>Contoh Pencarian:</h5>
            <div class="row">
                <div class="col-md-6">
                    <h6>Berdasarkan ID:</h6>
                    <ul>
                        <li><code>3201</code> - Akan tampilkan semua kecamatan dengan ID yang mengandung 3201</li>
                        <li><code>1101</code> - Akan tampilkan kecamatan dengan ID 1101</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6>Berdasarkan Nama:</h6>
                    <ul>
                        <li><code>jakarta</code> - Akan tampilkan semua kecamatan di Jakarta</li>
                        <li><code>bandung</code> - Akan tampilkan kecamatan di Bandung</li>
                        <li><code>surabaya</code> - Akan tampilkan kecamatan di Surabaya</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
class SearchDemo {
    constructor() {
        this.searchInput = document.getElementById('kecamatan_search');
        this.selectElement = document.getElementById('kode_kec_select');
        this.allOptions = [];
        
        this.init();
    }

    init() {
        this.storeOriginalOptions();
        this.bindEvents();
    }

    storeOriginalOptions() {
        if (this.selectElement) {
            this.allOptions = Array.from(this.selectElement.options).map(option => ({
                value: option.value,
                text: option.textContent,
                dataId: option.getAttribute('data-id'),
                dataText: option.getAttribute('data-text'),
                element: option.cloneNode(true)
            }));
        }
    }

    bindEvents() {
        if (this.searchInput) {
            this.searchInput.addEventListener('input', (e) => {
                this.performSearch(e.target.value);
            });

            this.searchInput.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    this.clearSearch();
                }
            });
        }

        if (this.selectElement) {
            this.selectElement.addEventListener('change', (e) => {
                this.showSelectedResult(e.target.value, e.target.options[e.target.selectedIndex].text);
            });
        }
    }

    performSearch(searchTerm) {
        if (!this.selectElement || !this.allOptions) return;

        const term = searchTerm.toLowerCase().trim();
        
        if (term === '') {
            this.showAllOptions();
            return;
        }

        // Clear current options (except the first placeholder)
        while (this.selectElement.options.length > 1) {
            this.selectElement.removeChild(this.selectElement.lastChild);
        }

        let matchCount = 0;
        
        // Filter and add matching options
        this.allOptions.forEach(option => {
            if (option.value === '') return; // Skip placeholder
            
            const matchesId = option.dataId && option.dataId.includes(term);
            const matchesText = option.dataText && option.dataText.includes(term);
            
            if (matchesId || matchesText) {
                this.selectElement.appendChild(option.element.cloneNode(true));
                matchCount++;
            }
        });

        // Update results info
        this.updateSearchResults(matchCount, term);

        // Auto-select if only one result
        if (matchCount === 1) {
            this.selectElement.selectedIndex = 1;
            this.selectElement.dispatchEvent(new Event('change'));
        }
    }

    showAllOptions() {
        if (!this.selectElement || !this.allOptions) return;

        this.selectElement.innerHTML = '';
        
        this.allOptions.forEach(option => {
            this.selectElement.appendChild(option.element.cloneNode(true));
        });

        this.hideSearchResults();
    }

    updateSearchResults(count, term) {
        const resultsInfo = document.getElementById('search_results_info');
        const resultsCount = document.getElementById('results_count');
        
        if (resultsInfo && resultsCount) {
            resultsCount.textContent = count;
            resultsInfo.style.display = 'block';
            
            if (count === 0) {
                resultsInfo.innerHTML = '<i class="fas fa-exclamation-triangle text-warning"></i> Tidak ada hasil ditemukan untuk "' + term + '"';
            } else {
                resultsInfo.innerHTML = '<i class="fas fa-info-circle text-info"></i> <span id="results_count">' + count + '</span> hasil ditemukan untuk "' + term + '"';
            }
        }
    }

    hideSearchResults() {
        const resultsInfo = document.getElementById('search_results_info');
        if (resultsInfo) {
            resultsInfo.style.display = 'none';
        }
    }

    clearSearch() {
        if (this.searchInput) {
            this.searchInput.value = '';
            this.showAllOptions();
        }
    }

    showSelectedResult(value, text) {
        const resultDiv = document.getElementById('selected_result');
        const selectedId = document.getElementById('selected_id');
        const selectedText = document.getElementById('selected_text');
        
        if (value && value !== '') {
            selectedId.textContent = value;
            selectedText.textContent = text;
            resultDiv.style.display = 'block';
        } else {
            resultDiv.style.display = 'none';
        }
    }
}

// Initialize when document is ready
document.addEventListener('DOMContentLoaded', function() {
    new SearchDemo();
});
</script>

</body>
</html>

<?php
$conn->close();
echo "<hr>";
echo "<p><strong>Catatan:</strong> Demo ini menunjukkan fitur pencarian yang sama dengan yang diterapkan di form lapor diri.</p>";
echo "<p><a href='lapor-diri' class='btn btn-primary'>Test di Form Lapor Diri Asli</a></p>";
?>
