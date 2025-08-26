/**
 * Prodi Handler - Modern Clean Code
 * Handles program studi selection and auto-fill functionality with enhanced UX
 */

class ProdiHandler {
    constructor() {
        this.baseUrl = window.base_url || '';
        this.init();
        this.bindEvents();
    }
    
    init() {
        this.searchInput = document.getElementById('prodi_search');
        this.selectElement = document.getElementById('kode_prodi_select');
        this.prodiDisplay = document.getElementById('prodi_display');
        this.statusDisplay = document.getElementById('prodi_status_display');
        this.resultsInfo = document.getElementById('prodi_search_results_info');
        this.resultsCount = document.getElementById('prodi_results_count');
        
        // Auto-fill fields
        this.prodiS1Field = document.getElementById('prodi_s1_field');
        this.namaKampusField = document.getElementById('nama_kampus_field');
        this.kodePtField = document.getElementById('kode_pt_field');
        this.kodePsField = document.getElementById('kode_ps_field');
        
        // Store original options for filtering
        this.originalOptions = Array.from(this.selectElement.options);
        
        // Search timeout for debouncing
        this.searchTimeout = null;
        
        console.log('ProdiHandler initialized successfully');
    }
    
    bindEvents() {
        if (this.searchInput) {
            this.searchInput.addEventListener('input', this.handleSearch.bind(this));
            this.searchInput.addEventListener('keypress', this.handleKeyPress.bind(this));
        }

        if (this.selectElement) {
            this.selectElement.addEventListener('change', this.handleProdiChange.bind(this));
        }
    }

    handleSearch(event) {
        const searchTerm = event.target.value.toLowerCase().trim();
        
        // Clear previous timeout
        if (this.searchTimeout) {
            clearTimeout(this.searchTimeout);
        }
        
        // Debounce search
        this.searchTimeout = setTimeout(() => {
            if (searchTerm === '') {
                this.resetSearch();
                return;
            }
            this.filterOptions(searchTerm);
        }, 300);
    }

    handleKeyPress(event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            const firstVisibleOption = this.selectElement.querySelector('option:not([style*="display: none"])');
            if (firstVisibleOption && firstVisibleOption.value) {
                this.selectElement.value = firstVisibleOption.value;
                this.selectElement.dispatchEvent(new Event('change'));
                this.showSuccessToast('Program studi berhasil dipilih otomatis!');
            }
        }
    }

    filterOptions(searchTerm) {
        let visibleCount = 0;
        
        this.originalOptions.forEach((option, index) => {
            if (index === 0) return; // Skip first option (placeholder)
            
            const kode = option.dataset.kode || '';
            const text = option.dataset.text || '';
            const isMatch = kode.includes(searchTerm) || text.includes(searchTerm);
            
            if (isMatch) {
                option.style.display = '';
                visibleCount++;
            } else {
                option.style.display = 'none';
            }
        });

        this.updateSearchResults(visibleCount);
        
        // Auto-select if only one result
        if (visibleCount === 1) {
            const visibleOption = this.originalOptions.find((option, index) => 
                index > 0 && option.style.display !== 'none'
            );
            if (visibleOption) {
                setTimeout(() => {
                    this.selectElement.value = visibleOption.value;
                    this.selectElement.dispatchEvent(new Event('change'));
                }, 500);
            }
        }
    }

    resetSearch() {
        this.originalOptions.forEach(option => {
            option.style.display = '';
        });
        
        this.hideSearchResults();
        this.selectElement.value = '';
        this.clearProdiDisplay();
    }

    updateSearchResults(count) {
        if (this.resultsCount) {
            this.resultsCount.textContent = count;
        }
        
        if (this.resultsInfo) {
            if (count > 0) {
                this.resultsInfo.style.display = 'block';
                this.resultsInfo.className = 'form-text mt-2 text-success';
                this.resultsInfo.innerHTML = `
                    <i class="ki-outline ki-check-circle fs-6 me-1"></i>
                    <span id="prodi_results_count">${count}</span> hasil ditemukan
                `;
            } else {
                this.resultsInfo.style.display = 'block';
                this.resultsInfo.className = 'form-text mt-2 text-warning';
                this.resultsInfo.innerHTML = `
                    <i class="ki-outline ki-information fs-6 me-1"></i>
                    Tidak ada hasil yang cocok
                `;
            }
        }
    }

    hideSearchResults() {
        if (this.resultsInfo) {
            this.resultsInfo.style.display = 'none';
        }
    }

    handleProdiChange(event) {
        const selectedOption = event.target.selectedOptions[0];
        
        if (!selectedOption || !selectedOption.value) {
            this.clearProdiDisplay();
            return;
        }

        this.updateProdiDisplay(selectedOption);
        this.autoFillAkademikData(selectedOption);
        this.hideSearchResults();
        
        // Add visual feedback
        this.addSuccessAnimation(this.selectElement);
        this.showSuccessToast('Program studi berhasil dipilih!');
    }

    updateProdiDisplay(selectedOption) {
        if (this.prodiDisplay) {
            const displayText = selectedOption.textContent;
            this.prodiDisplay.value = displayText;
            this.prodiDisplay.disabled = false;
            this.prodiDisplay.classList.add('is-valid');
            
            // Add smooth animation
            this.prodiDisplay.style.opacity = '0.5';
            setTimeout(() => {
                this.prodiDisplay.style.opacity = '1';
                this.prodiDisplay.style.transition = 'opacity 0.3s ease-in-out';
            }, 100);
        }
    }

    autoFillAkademikData(selectedOption) {
        // Parse the option text to extract data
        const optionText = selectedOption.textContent;
        const parts = optionText.split(' - ');
        
        if (parts.length >= 4) {
            const kodeProdi = parts[0];
            const programStudi = parts[1];
            const jenjang = parts[2];
            const kampus = parts[3];
            
            // Fill the fields
            if (this.prodiS1Field) {
                this.prodiS1Field.value = `${programStudi} (${jenjang})`;
                this.prodiS1Field.classList.add('is-valid');
            }
            
            if (this.namaKampusField) {
                this.namaKampusField.value = kampus;
                this.namaKampusField.classList.add('is-valid');
            }
            
            if (this.kodePtField) {
                // Extract PT code if available (you might need to modify this based on your data structure)
                this.kodePtField.value = 'AUTO_FILLED';
                this.kodePtField.classList.add('is-valid');
            }
            
            if (this.kodePsField) {
                this.kodePsField.value = kodeProdi;
                this.kodePsField.classList.add('is-valid');
            }
        }
        
        this.updateStatusDisplay('verified');
    }

    updateStatusDisplay(status) {
        if (!this.statusDisplay) return;
        
        let statusHtml = '';
        let statusClass = '';
        
        switch (status) {
            case 'verified':
                statusClass = 'text-success bg-light-success';
                statusHtml = `
                    <i class="ki-outline ki-check-circle text-success me-2"></i>
                    Data akademik berhasil terisi otomatis
                `;
                break;
            case 'loading':
                statusClass = 'text-primary bg-light-primary';
                statusHtml = `
                    <span class="spinner-border spinner-border-sm me-2"></span>
                    Mengisi data akademik...
                `;
                break;
            default:
                statusClass = 'text-muted bg-light';
                statusHtml = `
                    <i class="ki-outline ki-time text-muted me-2"></i>
                    Menunggu pemilihan program studi...
                `;
        }
        
        this.statusDisplay.className = `form-control ${statusClass}`;
        this.statusDisplay.innerHTML = statusHtml;
    }

    clearProdiDisplay() {
        if (this.prodiDisplay) {
            this.prodiDisplay.value = '';
            this.prodiDisplay.disabled = true;
            this.prodiDisplay.classList.remove('is-valid');
        }
        
        this.clearAutoFillFields();
        this.updateStatusDisplay('waiting');
    }

    clearAutoFillFields() {
        const fields = [this.prodiS1Field, this.namaKampusField, this.kodePtField, this.kodePsField];
        
        fields.forEach(field => {
            if (field) {
                field.value = '';
                field.classList.remove('is-valid');
            }
        });
    }

    addSuccessAnimation(element) {
        element.style.transform = 'scale(1.02)';
        element.style.transition = 'transform 0.2s ease-in-out';
        
        setTimeout(() => {
            element.style.transform = 'scale(1)';
        }, 200);
    }

    showSuccessToast(message) {
        if (typeof toastr !== 'undefined') {
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": "toastr-top-right",
                "showDuration": "300",
                "hideDuration": "300",
                "timeOut": "2000"
            };
            toastr.success(message);
        }
    }

    // Public method to get current prodi data
    getProdiData() {
        return {
            kode_prodi: this.selectElement?.value || '',
            prodi_display: this.prodiDisplay?.value || '',
            prodi_s1: this.prodiS1Field?.value || '',
            nama_kampus: this.namaKampusField?.value || '',
            kode_pt: this.kodePtField?.value || '',
            kode_ps: this.kodePsField?.value || ''
        };
    }

    // Public method to validate prodi form
    validateProdiForm() {
        const data = this.getProdiData();
        const errors = [];

        if (!data.kode_prodi) {
            errors.push('Program studi belum dipilih');
        }

        return {
            isValid: errors.length === 0,
            errors: errors,
            data: data
        };
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    window.prodiHandler = new ProdiHandler();
});

// Export for module usage
if (typeof module !== 'undefined' && module.exports) {
    module.exports = ProdiHandler;
}
