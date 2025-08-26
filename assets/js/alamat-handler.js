/**
 * Alamat Handler - Modern Clean Code
 * Handle Kecamatan search and alamat format with enhanced UX
 */

class AlamatHandler {
    constructor() {
        this.init();
        this.bindEvents();
    }

    init() {
        this.searchInput = document.getElementById('kecamatan_search');
        this.selectElement = document.getElementById('kode_kec_select');
        this.wilayahDisplay = document.getElementById('wilayah_display');
        this.detailAlamat = document.getElementById('detail_alamat');
        this.alamatPreview = document.querySelector('textarea[name="alamat"]');
        this.resultsInfo = document.getElementById('search_results_info');
        this.resultsCount = document.getElementById('results_count');
        
        // Store original options for filtering
        this.originalOptions = Array.from(this.selectElement.options);
        
        // Initialize tooltips
        this.initTooltips();
    }

    bindEvents() {
        if (this.searchInput) {
            this.searchInput.addEventListener('input', this.handleSearch.bind(this));
            this.searchInput.addEventListener('keypress', this.handleKeyPress.bind(this));
        }

        if (this.selectElement) {
            this.selectElement.addEventListener('change', this.handleKecamatanChange.bind(this));
        }

        if (this.detailAlamat) {
            this.detailAlamat.addEventListener('input', this.updateAlamatPreview.bind(this));
            this.detailAlamat.addEventListener('blur', this.validateDetailAlamat.bind(this));
        }
    }

    initTooltips() {
        // Initialize Bootstrap tooltips if available
        if (typeof bootstrap !== 'undefined') {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        }
    }

    handleSearch(event) {
        const searchTerm = event.target.value.toLowerCase().trim();
        
        if (searchTerm === '') {
            this.resetSearch();
            return;
        }

        this.filterOptions(searchTerm);
    }

    handleKeyPress(event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            const firstVisibleOption = this.selectElement.querySelector('option:not([style*="display: none"])');
            if (firstVisibleOption && firstVisibleOption.value) {
                this.selectElement.value = firstVisibleOption.value;
                this.selectElement.dispatchEvent(new Event('change'));
                this.showSuccessToast('Kecamatan berhasil dipilih otomatis!');
            }
        }
    }

    filterOptions(searchTerm) {
        let visibleCount = 0;
        
        this.originalOptions.forEach((option, index) => {
            if (index === 0) return; // Skip first option (placeholder)
            
            const id = option.dataset.id || '';
            const text = option.dataset.text || '';
            const isMatch = id.includes(searchTerm) || text.includes(searchTerm);
            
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
        this.clearWilayahDisplay();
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
                    <span id="results_count">${count}</span> hasil ditemukan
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

    handleKecamatanChange(event) {
        const selectedOption = event.target.selectedOptions[0];
        
        if (!selectedOption || !selectedOption.value) {
            this.clearWilayahDisplay();
            return;
        }

        this.updateWilayahDisplay(selectedOption);
        this.updateAlamatPreview();
        this.hideSearchResults();
        
        // Add visual feedback
        this.addSuccessAnimation(this.selectElement);
        this.showSuccessToast('Kecamatan berhasil dipilih!');
    }

    updateWilayahDisplay(selectedOption) {
        if (this.wilayahDisplay) {
            const displayText = selectedOption.textContent;
            this.wilayahDisplay.value = displayText;
            this.wilayahDisplay.disabled = false;
            this.wilayahDisplay.classList.add('is-valid');
            
            // Store wilayah data for alamat formatting
            this.wilayahData = {
                kecamatan: selectedOption.dataset.kecamatan || '',
                kabupaten: selectedOption.dataset.kabupaten || '',
                provinsi: selectedOption.dataset.provinsi || ''
            };
            
            // Add smooth animation
            this.wilayahDisplay.style.opacity = '0.5';
            setTimeout(() => {
                this.wilayahDisplay.style.opacity = '1';
                this.wilayahDisplay.style.transition = 'opacity 0.3s ease-in-out';
            }, 100);
        }
    }

    clearWilayahDisplay() {
        if (this.wilayahDisplay) {
            this.wilayahDisplay.value = '';
            this.wilayahDisplay.disabled = true;
            this.wilayahDisplay.classList.remove('is-valid');
        }
        this.wilayahData = null; // Clear wilayah data
        this.updateAlamatPreview();
    }

    updateAlamatPreview() {
        if (!this.alamatPreview) return;

        const detail = this.detailAlamat?.value || '';
        
        let alamatLengkap = '';
        
        if (detail.trim() && this.wilayahData) {
            // Format baru: detail alamat, kecamatan {nama kecamatan}, kabupaten {nama kabupaten}, provinsi {nama provinsi}
            alamatLengkap = detail.trim() + 
                ', kecamatan ' + this.wilayahData.kecamatan + 
                ', kabupaten ' + this.wilayahData.kabupaten + 
                ', provinsi ' + this.wilayahData.provinsi;
        } else if (detail.trim() && this.wilayahDisplay?.value) {
            // Fallback ke format lama jika wilayahData tidak tersedia
            alamatLengkap = detail.trim() + ', ' + this.wilayahDisplay.value.trim();
        } else if (this.wilayahData && this.wilayahData.kecamatan) {
            alamatLengkap = 'Detail alamat belum diisi, kecamatan ' + this.wilayahData.kecamatan + 
                ', kabupaten ' + this.wilayahData.kabupaten + 
                ', provinsi ' + this.wilayahData.provinsi;
        } else if (this.wilayahDisplay?.value) {
            alamatLengkap = 'Detail alamat belum diisi, ' + this.wilayahDisplay.value.trim();
        }
        
        this.alamatPreview.value = alamatLengkap;
        
        // Add validation styling
        if (alamatLengkap.trim() && detail.trim()) {
            this.alamatPreview.classList.add('is-valid');
            this.alamatPreview.classList.remove('is-invalid');
        } else {
            this.alamatPreview.classList.remove('is-valid');
            if (detail.trim() === '' && (this.wilayahDisplay?.value || this.wilayahData)) {
                this.alamatPreview.classList.add('is-invalid');
            }
        }
    }

    validateDetailAlamat() {
        if (!this.detailAlamat) return;

        const value = this.detailAlamat.value.trim();
        
        if (value === '') {
            this.detailAlamat.classList.add('is-invalid');
            this.detailAlamat.classList.remove('is-valid');
        } else if (value.length < 10) {
            this.detailAlamat.classList.add('is-invalid');
            this.detailAlamat.classList.remove('is-valid');
            this.showWarningToast('Detail alamat terlalu singkat. Minimal 10 karakter.');
        } else {
            this.detailAlamat.classList.remove('is-invalid');
            this.detailAlamat.classList.add('is-valid');
        }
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

    showWarningToast(message) {
        if (typeof toastr !== 'undefined') {
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": "toastr-top-right",
                "showDuration": "300",
                "hideDuration": "300",
                "timeOut": "3000"
            };
            toastr.warning(message);
        }
    }

    // Public method to get current alamat data
    getAlamatData() {
        return {
            kode_kec: this.selectElement?.value || '',
            wilayah: this.wilayahDisplay?.value || '',
            detail_alamat: this.detailAlamat?.value || '',
            alamat_lengkap: this.alamatPreview?.value || ''
        };
    }

    // Public method to validate alamat form
    validateAlamatForm() {
        const data = this.getAlamatData();
        const errors = [];

        if (!data.kode_kec) {
            errors.push('Kecamatan belum dipilih');
        }

        if (!data.detail_alamat || data.detail_alamat.length < 10) {
            errors.push('Detail alamat terlalu singkat (minimal 10 karakter)');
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
    window.alamatHandler = new AlamatHandler();
});

// Export for module usage
if (typeof module !== 'undefined' && module.exports) {
    module.exports = AlamatHandler;
}
