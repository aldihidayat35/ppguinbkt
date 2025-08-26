/**
 * Alamat Handler untuk Form Lapor Diri
 * Menangani dropdown kecamatan dan format alamat otomatis
 */

class AlamatHandler {
    constructor() {
        this.kodeKecamatanSelect = null;
        this.searchInput = null;
        this.wilayahDisplayInput = null;
        this.detailAlamatInput = null;
        this.alamatLengkapInput = null;
        this.allOptions = []; // Store all original options
        
        this.init();
    }

    init() {
        this.setupElements();
        this.storeOriginalOptions();
        this.bindEvents();
    }

    setupElements() {
        // Setup elements
        this.kodeKecamatanSelect = document.getElementById('kode_kec_select');
        this.searchInput = document.getElementById('kecamatan_search');
        this.wilayahDisplayInput = document.getElementById('wilayah_display');
        this.detailAlamatInput = document.getElementById('detail_alamat');
        this.alamatLengkapInput = document.querySelector('textarea[name="alamat"]');

        // Create elements if not exist
        if (!this.kodeKecamatanSelect) {
            console.warn('Element kode_kec_select tidak ditemukan');
        }
        if (!this.searchInput) {
            console.warn('Element kecamatan_search tidak ditemukan');
        }
    }

    storeOriginalOptions() {
        // Store all options for search functionality
        if (this.kodeKecamatanSelect) {
            this.allOptions = Array.from(this.kodeKecamatanSelect.options).map(option => ({
                value: option.value,
                text: option.textContent,
                dataId: option.getAttribute('data-id'),
                dataText: option.getAttribute('data-text'),
                element: option.cloneNode(true)
            }));
        }
    }

    bindEvents() {
        // Search functionality
        if (this.searchInput) {
            this.searchInput.addEventListener('input', (e) => {
                this.performSearch(e.target.value);
            });

            // Clear search when input is cleared
            this.searchInput.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    this.clearSearch();
                }
            });
        }

        // Event ketika kode kecamatan berubah
        if (this.kodeKecamatanSelect) {
            this.kodeKecamatanSelect.addEventListener('change', (e) => {
                const selectedValue = e.target.value;
                if (selectedValue) {
                    this.updateWilayahDisplay(selectedValue);
                } else {
                    this.clearWilayahDisplay();
                }
            });
        }

        // Event ketika detail alamat berubah
        if (this.detailAlamatInput) {
            this.detailAlamatInput.addEventListener('input', () => {
                this.updateAlamatLengkap();
            });
        }
    }

    performSearch(searchTerm) {
        if (!this.kodeKecamatanSelect || !this.allOptions) return;

        const term = searchTerm.toLowerCase().trim();
        
        if (term === '') {
            this.showAllOptions();
            return;
        }

        // Clear current options (except the first placeholder)
        while (this.kodeKecamatanSelect.options.length > 1) {
            this.kodeKecamatanSelect.removeChild(this.kodeKecamatanSelect.lastChild);
        }

        let matchCount = 0;
        
        // Filter and add matching options
        this.allOptions.forEach(option => {
            if (option.value === '') return; // Skip placeholder
            
            const matchesId = option.dataId && option.dataId.includes(term);
            const matchesText = option.dataText && option.dataText.includes(term);
            
            if (matchesId || matchesText) {
                this.kodeKecamatanSelect.appendChild(option.element.cloneNode(true));
                matchCount++;
            }
        });

        // Update results info
        this.updateSearchResults(matchCount, term);

        // Auto-select if only one result
        if (matchCount === 1) {
            this.kodeKecamatanSelect.selectedIndex = 1; // Select the first (and only) non-placeholder option
            this.kodeKecamatanSelect.dispatchEvent(new Event('change'));
        }
    }

    showAllOptions() {
        if (!this.kodeKecamatanSelect || !this.allOptions) return;

        // Clear current options
        this.kodeKecamatanSelect.innerHTML = '';
        
        // Add all original options back
        this.allOptions.forEach(option => {
            this.kodeKecamatanSelect.appendChild(option.element.cloneNode(true));
        });

        // Hide search results info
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

    updateWilayahDisplay(idKecamatan) {
        if (!idKecamatan) {
            this.clearWilayahDisplay();
            return;
        }

        // Show loading
        if (this.wilayahDisplayInput) {
            this.wilayahDisplayInput.value = 'Memuat data wilayah...';
            this.wilayahDisplayInput.disabled = true;
        }

        // Debug log
        console.log('Requesting wilayah for ID:', idKecamatan);
        console.log('Base URL:', base_url);
        console.log('Full URL:', base_url + 'api/wilayah/get_by_kode_kecamatan');

        // Try alternative URLs in sequence
        const urls = [
            base_url + 'api/wilayah/get_by_kode_kecamatan',
            base_url + 'api/wilayah/get-by-kode',
            base_url + 'wilayah/get_by_kode_kecamatan',
            base_url + 'index.php/wilayah/get_by_kode_kecamatan',
            base_url + 'index.php/api/wilayah/get_by_kode_kecamatan'
        ];

        this.tryAjaxUrls(urls, 0, idKecamatan);
    }

    tryAjaxUrls(urls, index, idKecamatan) {
        if (index >= urls.length) {
            this.showError('Semua URL API gagal. Silakan refresh halaman dan coba lagi.');
            this.clearWilayahDisplay();
            return;
        }

        const currentUrl = urls[index];
        console.log(`Trying URL ${index + 1}/${urls.length}: ${currentUrl}`);

        $.ajax({
            url: currentUrl,
            type: 'POST',
            data: {
                id_kecamatan: idKecamatan
            },
            dataType: 'json',
            timeout: 5000, // 5 seconds timeout per URL
            beforeSend: function(xhr) {
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            },
            success: (response) => {
                console.log(`URL ${index + 1} SUCCESS:`, response);
                if (response.success) {
                    this.displayWilayahInfo(response.data);
                    this.updateAlamatLengkap();
                } else {
                    this.showError(response.message || 'Gagal memuat data wilayah');
                    this.clearWilayahDisplay();
                }
            },
            error: (xhr, status, error) => {
                console.warn(`URL ${index + 1} FAILED:`, {
                    url: currentUrl,
                    status: status,
                    error: error,
                    responseText: xhr.responseText,
                    statusCode: xhr.status
                });
                
                // Try next URL
                this.tryAjaxUrls(urls, index + 1, idKecamatan);
            }
        });
    }

    displayWilayahInfo(data) {
        // Update wilayah display dengan format baru
        if (this.wilayahDisplayInput) {
            const formattedDisplay = `kecamatan ${data.kecamatan}, kabupaten ${data.kabupaten}, provinsi ${data.provinsi}`;
            this.wilayahDisplayInput.value = formattedDisplay;
            this.wilayahDisplayInput.disabled = true;
        }

        // Store wilayah data untuk alamat lengkap
        this.currentWilayah = data;
    }

    clearWilayahDisplay() {
        if (this.wilayahDisplayInput) {
            this.wilayahDisplayInput.value = '';
            this.wilayahDisplayInput.disabled = true;
        }

        this.currentWilayah = null;
        this.updateAlamatLengkap();
    }

    updateAlamatLengkap() {
        if (!this.alamatLengkapInput || !this.detailAlamatInput) return;

        const detailAlamat = this.detailAlamatInput.value.trim();
        
        if (detailAlamat && this.currentWilayah) {
            // Format baru: detail alamat , kecamatan {nama kecamatan},kabupaten {nama kabupaten} ,provinsi {nama provinsi}
            const alamatLengkap = `${detailAlamat}, kecamatan ${this.currentWilayah.kecamatan}, kabupaten ${this.currentWilayah.kabupaten}, provinsi ${this.currentWilayah.provinsi}`;
            this.alamatLengkapInput.value = alamatLengkap;
        } else if (detailAlamat) {
            this.alamatLengkapInput.value = detailAlamat;
        } else {
            this.alamatLengkapInput.value = '';
        }
    }

    showError(message) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: message,
                confirmButtonText: 'OK'
            });
        } else {
            alert(message);
        }
    }

    // Method untuk validasi
    validate() {
        const kodeKec = this.kodeKecamatanSelect ? this.kodeKecamatanSelect.value : '';
        const detailAlamat = this.detailAlamatInput ? this.detailAlamatInput.value.trim() : '';

        if (!kodeKec) {
            this.showError('Silakan pilih kecamatan terlebih dahulu');
            return false;
        }

        if (!detailAlamat) {
            this.showError('Silakan isi detail alamat');
            return false;
        }

        return true;
    }
}

// Inisialisasi ketika dokumen siap
document.addEventListener('DOMContentLoaded', function() {
    // Pastikan base_url tersedia
    if (typeof base_url === 'undefined') {
        window.base_url = window.location.origin + '/';
    }

    // Initialize alamat handler
    window.alamatHandler = new AlamatHandler();
});
