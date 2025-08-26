/**
 * Prodi Handler for Lapor Diri Form
 * Handles program studi selection and auto-fill academic information
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // Initialize prodi handler
    initProdiHandler();
    
    function initProdiHandler() {
        const prodiSelect = document.getElementById('kode_prodi_select');
        const prodiSearch = document.getElementById('prodi_search');
        const prodiDisplay = document.getElementById('prodi_display');
        const prodiStatusDisplay = document.getElementById('prodi_status_display');
        
        // Form fields for academic information
        const prodiS1Field = document.getElementById('prodi_s1_field');
        const namaKampusField = document.getElementById('nama_kampus_field');
        const kodePtField = document.getElementById('kode_pt_field');
        const kodeProdiField = document.getElementById('kode_prodi_field');
        const resultsInfo = document.getElementById('prodi_search_results_info');
        const resultsCount = document.getElementById('prodi_results_count');
        
        // Search functionality
        if (prodiSearch) {
            prodiSearch.addEventListener('input', function() {
                const keyword = this.value.toLowerCase();
                filterProdiOptions(keyword);
            });
        }
        
        // Selection change handler
        if (prodiSelect) {
            prodiSelect.addEventListener('change', function() {
                const selectedId = this.value;
                
                if (selectedId) {
                    // Get selected option data
                    const selectedOption = this.options[this.selectedIndex];
                    const prodiId = selectedOption.dataset.id || selectedId;
                    
                    // Show loading state
                    showLoadingState();
                    
                    // Fetch prodi details by ID
                    fetchProdiDetails(prodiId);
                } else {
                    clearProdiFields();
                }
            });
        }
        
        function filterProdiOptions(keyword) {
            let visibleCount = 0;
            
            if (!keyword) {
                // Show all options
                Array.from(prodiSelect.options).forEach(option => {
                    if (option.value !== '') {
                        option.style.display = 'block';
                        visibleCount++;
                    }
                });
                hideResultsInfo();
                return;
            }
            
            // Filter options
            Array.from(prodiSelect.options).forEach(option => {
                if (option.value === '') {
                    option.style.display = 'block';
                    return;
                }
                
                const text = option.dataset.text || option.textContent.toLowerCase();
                const kode = option.dataset.kode || '';
                
                if (text.includes(keyword) || kode.toLowerCase().includes(keyword)) {
                    option.style.display = 'block';
                    visibleCount++;
                } else {
                    option.style.display = 'none';
                }
            });
            
            // Show results info
            showResultsInfo(visibleCount);
        }
        
        function fetchProdiDetails(prodiId) {
            fetch(`${base_url}api/prodi/get_by_id/${prodiId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success && data.data) {
                        populateProdiFields(data.data);
                        showSuccessState();
                    } else {
                        showErrorState(data.message || 'Data prodi tidak ditemukan');
                    }
                })
                .catch(error => {
                    console.error('Error fetching prodi details:', error);
                    showErrorState('Gagal memuat detail prodi');
                });
        }
        
        function populateProdiFields(prodiData) {
            // Populate display field
            if (prodiDisplay) {
                const displayText = `${prodiData.kode_prodi} - ${prodiData.program_studi} - ${prodiData.jenjang} - ${prodiData.kampus}`;
                prodiDisplay.value = displayText;
                prodiDisplay.classList.remove('text-muted');
                prodiDisplay.classList.add('text-dark', 'fw-semibold');
            }
            
            // Populate academic information fields
            if (prodiS1Field) {
                prodiS1Field.value = prodiData.program_studi || '';
                prodiS1Field.classList.remove('text-muted');
                prodiS1Field.classList.add('text-dark');
            }
            
            if (namaKampusField) {
                namaKampusField.value = prodiData.nama_kampus || prodiData.kampus || '';
                namaKampusField.classList.remove('text-muted');
                namaKampusField.classList.add('text-dark');
            }
            
            if (kodePtField) {
                kodePtField.value = prodiData.kode_pt || '';
                kodePtField.classList.remove('text-muted');
                kodePtField.classList.add('text-dark');
            }
            
            if (kodeProdiField) {
                kodeProdiField.value = prodiData.kode_prodi || '';
                kodeProdiField.classList.remove('text-muted');
                kodeProdiField.classList.add('text-dark');
            }
            
            // Populate hidden fields for form submission
            const kodeProdiHidden = document.getElementById('kode_prodi_hidden');
            const kodePsHidden = document.getElementById('kode_ps_hidden');
            const kodePtHidden = document.getElementById('kode_pt_hidden');
            const prodiS1Hidden = document.getElementById('prodi_s1_hidden');
            const namaKampusHidden = document.getElementById('nama_kampus_hidden');
            
            if (kodeProdiHidden) {
                kodeProdiHidden.value = prodiData.kode_prodi || '';
            }
            
            if (kodePsHidden) {
                kodePsHidden.value = prodiData.kode_prodi || '';
            }
            
            if (kodePtHidden) {
                kodePtHidden.value = prodiData.kode_pt || '';
            }
            
            if (prodiS1Hidden) {
                prodiS1Hidden.value = prodiData.program_studi || '';
            }
            
            if (namaKampusHidden) {
                namaKampusHidden.value = prodiData.nama_kampus || prodiData.kampus || '';
            }
        }
        
        function showLoadingState() {
            if (prodiDisplay) {
                prodiDisplay.value = 'Memuat data prodi...';
                prodiDisplay.classList.add('text-muted');
            }
            
            if (prodiStatusDisplay) {
                prodiStatusDisplay.innerHTML = `
                    <i class="ki-outline ki-loading-circle text-primary"></i> 
                    <span class="text-primary">Memuat informasi akademik...</span>
                `;
                prodiStatusDisplay.classList.add('text-primary');
            }
            
            // Clear academic fields
            clearAcademicFields();
        }
        
        function showSuccessState() {
            if (prodiStatusDisplay) {
                prodiStatusDisplay.innerHTML = `
                    <i class="ki-outline ki-check-circle text-success"></i> 
                    <span class="text-success fw-semibold">Data akademik berhasil dimuat</span>
                `;
                prodiStatusDisplay.classList.remove('text-muted', 'text-danger');
                prodiStatusDisplay.classList.add('text-success');
            }
        }
        
        function showErrorState(message) {
            if (prodiStatusDisplay) {
                prodiStatusDisplay.innerHTML = `
                    <i class="ki-outline ki-cross-circle text-danger"></i> 
                    <span class="text-danger">${message}</span>
                `;
                prodiStatusDisplay.classList.remove('text-muted', 'text-success');
                prodiStatusDisplay.classList.add('text-danger');
            }
            
            clearProdiFields();
        }
        
        function clearProdiFields() {
            if (prodiDisplay) {
                prodiDisplay.value = 'Pilih program studi terlebih dahulu...';
                prodiDisplay.classList.remove('text-dark', 'fw-semibold');
                prodiDisplay.classList.add('text-muted');
            }
            
            clearAcademicFields();
            
            // Clear hidden fields
            const kodeProdiHidden = document.getElementById('kode_prodi_hidden');
            const kodePsHidden = document.getElementById('kode_ps_hidden');
            const kodePtHidden = document.getElementById('kode_pt_hidden');
            const prodiS1Hidden = document.getElementById('prodi_s1_hidden');
            const namaKampusHidden = document.getElementById('nama_kampus_hidden');
            
            if (kodeProdiHidden) kodeProdiHidden.value = '';
            if (kodePsHidden) kodePsHidden.value = '';
            if (kodePtHidden) kodePtHidden.value = '';
            if (prodiS1Hidden) prodiS1Hidden.value = '';
            if (namaKampusHidden) namaKampusHidden.value = '';
            
            if (prodiStatusDisplay) {
                prodiStatusDisplay.innerHTML = `
                    <i class="ki-outline ki-time text-muted"></i> 
                    Menunggu pemilihan program studi...
                `;
                prodiStatusDisplay.classList.remove('text-success', 'text-danger');
                prodiStatusDisplay.classList.add('text-muted');
            }
        }
        
        function clearAcademicFields() {
            const fields = [prodiS1Field, namaKampusField, kodePtField, kodeProdiField];
            
            fields.forEach(field => {
                if (field) {
                    field.value = '';
                    field.classList.remove('text-dark');
                    field.classList.add('text-muted');
                }
            });
        }
        
        function showResultsInfo(count) {
            if (resultsInfo && resultsCount) {
                resultsCount.textContent = count;
                resultsInfo.style.display = 'block';
            }
        }
        
        function hideResultsInfo() {
            if (resultsInfo) {
                resultsInfo.style.display = 'none';
            }
        }
    }
    
    // Global function to reset prodi selection
    window.resetProdiSelection = function() {
        const prodiSelect = document.getElementById('kode_prodi_select');
        const prodiSearch = document.getElementById('prodi_search');
        
        if (prodiSelect) {
            prodiSelect.value = '';
            prodiSelect.dispatchEvent(new Event('change'));
        }
        
        if (prodiSearch) {
            prodiSearch.value = '';
            prodiSearch.dispatchEvent(new Event('input'));
        }
    };
    
});
