/**
 * Prodi Handler - Following Alamat Handler Pattern
 * Handles program studi selection and auto-fill functionality
 * No alerts, uses visual feedback only like alamat system
 */

class ProdiHandler {
    constructor() {
        this.baseUrl = window.base_url || '';
        this.elements = {
            searchInput: document.getElementById('prodi_search'),
            dropdown: document.getElementById('kode_prodi_select'),
            resultsInfo: document.getElementById('prodi_search_results_info'),
            resultsCount: document.getElementById('prodi_results_count'),
            
            // Display fields
            prodiDisplay: document.getElementById('prodi_display'),
            statusDisplay: document.getElementById('prodi_status_display'),
            
            // Auto-fill fields
            prodiS1: document.getElementById('prodi_s1_field'),
            namaKampus: document.getElementById('nama_kampus_field'),
            kodePt: document.getElementById('kode_pt_field'),
            kodePs: document.getElementById('kode_ps_field')
        };
        
        this.searchTimeout = null;
        this.originalOptions = [];
        
        this.init();
    }
    
    init() {
        if (!this.elements.searchInput || !this.elements.dropdown) {
            console.warn('Prodi handler elements not found');
            return;
        }
        
        this.storeOriginalOptions();
        this.bindEvents();
        
        console.log('ProdiHandler initialized');
    }
    
    storeOriginalOptions() {
        // Store original dropdown options for search filtering
        this.originalOptions = Array.from(this.elements.dropdown.options).slice(1); // Skip first empty option
    }
    
    bindEvents() {
        // Search input event with debouncing
        this.elements.searchInput.addEventListener('input', (e) => {
            this.handleSearch(e.target.value);
        });
        
        // Dropdown selection event
        this.elements.dropdown.addEventListener('change', (e) => {
            this.handleProdiSelection(e.target.value);
        });
    }
    
    handleSearch(query) {
        clearTimeout(this.searchTimeout);
        
        if (query.length === 0) {
            this.showAllOptions();
            this.hideSearchResults();
            return;
        }
        
        this.searchTimeout = setTimeout(() => {
            this.filterOptions(query);
        }, 300); // Debouncing like alamat handler
    }
    
    filterOptions(query) {
        const searchTerm = query.toLowerCase();
        let matchCount = 0;
        
        // Clear current options except the first empty one
        const firstOption = this.elements.dropdown.options[0];
        this.elements.dropdown.innerHTML = '';
        this.elements.dropdown.appendChild(firstOption);
        
        // Filter and add matching options
        this.originalOptions.forEach(option => {
            const optionText = option.getAttribute('data-text') || option.textContent.toLowerCase();
            if (optionText.includes(searchTerm)) {
                this.elements.dropdown.appendChild(option.cloneNode(true));
                matchCount++;
            }
        });
        
        this.showSearchResults(matchCount, query);
    }
    
    showAllOptions() {
        // Clear and restore all options
        const firstOption = this.elements.dropdown.options[0];
        this.elements.dropdown.innerHTML = '';
        this.elements.dropdown.appendChild(firstOption);
        
        this.originalOptions.forEach(option => {
            this.elements.dropdown.appendChild(option.cloneNode(true));
        });
    }
    
    showSearchResults(count, query) {
        if (this.elements.resultsInfo && this.elements.resultsCount) {
            this.elements.resultsCount.textContent = count;
            this.elements.resultsInfo.style.display = 'block';
        }
    }
    
    hideSearchResults() {
        if (this.elements.resultsInfo) {
            this.elements.resultsInfo.style.display = 'none';
        }
    }
    
    handleProdiSelection(kodeProdi) {
        if (!kodeProdi) {
            this.clearAutoFillData();
            return;
        }
        
        // Show loading state
        this.showLoadingState();
        
        // Get prodi detail via AJAX
        this.fetchProdiDetail(kodeProdi);
    }
    
    fetchProdiDetail(kodeProdi) {
        fetch(this.baseUrl + 'prodi/get_prodi_detail', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'kode_prodi=' + encodeURIComponent(kodeProdi)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                this.fillProdiData(data.data);
            } else {
                this.showErrorState(data.message || 'Gagal mengambil data prodi');
            }
        })
        .catch(error => {
            console.error('Error fetching prodi detail:', error);
            this.showErrorState('Terjadi kesalahan koneksi');
        });
    }
    
    fillProdiData(prodiData) {
        // Fill display field with format: kode - nama - jenjang
        if (this.elements.prodiDisplay) {
            this.elements.prodiDisplay.value = `${prodiData.kode_prodi} - ${prodiData.program_studi} - ${prodiData.jenjang}`;
            this.elements.prodiDisplay.disabled = false;
            this.elements.prodiDisplay.classList.remove('text-muted');
        }
        
        // Fill auto-fill fields
        if (this.elements.prodiS1) {
            this.elements.prodiS1.value = prodiData.program_studi;
            this.elements.prodiS1.disabled = false;
            this.elements.prodiS1.classList.remove('text-muted');
        }
        
        if (this.elements.namaKampus) {
            this.elements.namaKampus.value = prodiData.kampus;
            this.elements.namaKampus.disabled = false;
            this.elements.namaKampus.classList.remove('text-muted');
        }
        
        if (this.elements.kodePt) {
            this.elements.kodePt.value = prodiData.kode_pt;
            this.elements.kodePt.disabled = false;
            this.elements.kodePt.classList.remove('text-muted');
        }
        
        if (this.elements.kodePs) {
            this.elements.kodePs.value = prodiData.kode_prodi;
            this.elements.kodePs.disabled = false;
            this.elements.kodePs.classList.remove('text-muted');
        }
        
        // Show success status
        this.showSuccessState(prodiData);
    }
    
    showLoadingState() {
        if (this.elements.statusDisplay) {
            this.elements.statusDisplay.innerHTML = '<i class="fas fa-spinner fa-spin text-primary"></i> Memuat data akademik...';
            this.elements.statusDisplay.className = 'form-control wilayah-display text-primary';
        }
        
        // Show loading in auto-fill fields
        const fields = [this.elements.prodiS1, this.elements.namaKampus, this.elements.kodePt, this.elements.kodePs];
        fields.forEach(field => {
            if (field) {
                field.value = 'Memuat...';
                field.classList.add('text-muted');
            }
        });
    }
    
    showSuccessState(prodiData) {
        if (this.elements.statusDisplay) {
            this.elements.statusDisplay.innerHTML = `
                <i class="fas fa-check-circle text-success"></i> 
                Data akademik berhasil dimuat untuk ${prodiData.program_studi}
            `;
            this.elements.statusDisplay.className = 'form-control wilayah-display text-success';
            this.elements.statusDisplay.style.background = '#f8fff8';
            this.elements.statusDisplay.style.border = '1px solid #d4edda';
        }
    }
    
    showErrorState(message) {
        if (this.elements.statusDisplay) {
            this.elements.statusDisplay.innerHTML = `<i class="fas fa-exclamation-triangle text-danger"></i> ${message}`;
            this.elements.statusDisplay.className = 'form-control wilayah-display text-danger';
            this.elements.statusDisplay.style.background = '#fff8f8';
            this.elements.statusDisplay.style.border = '1px solid #f5c6cb';
        }
        
        this.clearAutoFillFields();
    }
    
    clearAutoFillData() {
        // Clear display field
        if (this.elements.prodiDisplay) {
            this.elements.prodiDisplay.value = '';
            this.elements.prodiDisplay.disabled = true;
            this.elements.prodiDisplay.classList.add('text-muted');
        }
        
        // Clear auto-fill fields
        this.clearAutoFillFields();
        
        // Reset status
        if (this.elements.statusDisplay) {
            this.elements.statusDisplay.innerHTML = '<i class="fas fa-clock text-muted"></i> Menunggu pemilihan program studi...';
            this.elements.statusDisplay.className = 'form-control wilayah-display text-muted';
            this.elements.statusDisplay.style.background = '#f8f9fa';
            this.elements.statusDisplay.style.border = '1px dashed #dee2e6';
        }
    }
    
    clearAutoFillFields() {
        const fields = [
            { element: this.elements.prodiS1, placeholder: 'Program Studi S1' },
            { element: this.elements.namaKampus, placeholder: 'Nama Kampus' },
            { element: this.elements.kodePt, placeholder: 'Kode Perguruan Tinggi' },
            { element: this.elements.kodePs, placeholder: 'Kode Program Studi' }
        ];
        
        fields.forEach(field => {
            if (field.element) {
                field.element.value = '';
                field.element.placeholder = field.placeholder;
                field.element.disabled = true;
                field.element.classList.add('text-muted');
            }
        });
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    const prodiHandler = new ProdiHandler();
    
    // Store globally for potential external access
    window.prodiHandler = prodiHandler;
});
