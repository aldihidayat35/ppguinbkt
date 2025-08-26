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
		// Fill display field
		if (this.elements.prodiDisplay) {
			this.elements.prodiDisplay.value = `${prodiData.kode_prodi} - ${prodiData.program_studi}`;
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
document.addEventListener('DOMContentLoaded', function () {
	const prodiHandler = new ProdiHandler();

	// Store globally for potential external access
	window.prodiHandler = prodiHandler;
});
this.baseUrl = base_url || '';
this.prodiSelectElement = null;
this.searchElement = null;
this.loadingClass = 'prodi-loading';
this.errorClass = 'prodi-error';
this.successClass = 'prodi-success';
    }

init() {
	this.initElements();
	this.initEventHandlers();
	this.loadProdiData();
}

initElements() {
	this.prodiSelectElement = document.getElementById('kode_prodi_select');
	this.searchElement = document.getElementById('prodi_search');

	if (!this.prodiSelectElement || !this.searchElement) {
		console.error('Prodi Handler: Required elements not found');
		return false;
	}

	return true;
}

initEventHandlers() {
	if (!this.initElements()) return;

	// Event handler untuk pencarian
	this.searchElement.addEventListener('input', (e) => {
		const keyword = e.target.value.trim();
		this.handleSearch(keyword);
	});

	// Event handler untuk pemilihan prodi
	this.prodiSelectElement.addEventListener('change', (e) => {
		const kodeProdi = e.target.value;
		if (kodeProdi) {
			this.handleProdiSelection(kodeProdi);
		} else {
			this.clearAutoFillFields();
		}
	});

	// Clear search when dropdown is opened
	this.prodiSelectElement.addEventListener('focus', () => {
		this.searchElement.value = '';
		this.loadProdiData();
	});
}

    async loadProdiData() {
	try {
		this.setLoadingState(this.prodiSelectElement, true);

		const response = await fetch(`${this.baseUrl}prodi/get_all_prodi`);
		const result = await response.json();

		if (result.success) {
			this.populateProdiDropdown(result.data);
			this.showSuccessMessage('Data prodi berhasil dimuat');
		} else {
			throw new Error(result.message);
		}

	} catch (error) {
		console.error('Error loading prodi data:', error);
		this.showErrorMessage('Gagal memuat data prodi: ' + error.message);
	} finally {
		this.setLoadingState(this.prodiSelectElement, false);
	}
}

    async handleSearch(keyword) {
	if (keyword.length < 2) {
		this.loadProdiData();
		return;
	}

	try {
		this.setLoadingState(this.searchElement, true);

		const formData = new FormData();
		formData.append('keyword', keyword);

		const response = await fetch(`${this.baseUrl}prodi/search_prodi`, {
			method: 'POST',
			body: formData
		});

		const result = await response.json();

		if (result.success) {
			this.populateProdiDropdown(result.data);
			this.showSearchResults(result.count);
		} else {
			throw new Error(result.message);
		}

	} catch (error) {
		console.error('Error searching prodi:', error);
		this.showErrorMessage('Gagal mencari prodi: ' + error.message);
	} finally {
		this.setLoadingState(this.searchElement, false);
	}
}

    async handleProdiSelection(kodeProdi) {
	try {
		this.setLoadingState(this.prodiSelectElement, true);

		const response = await fetch(`${this.baseUrl}prodi/get_prodi_detail/${kodeProdi}`);
		const result = await response.json();

		if (result.success) {
			this.autoFillData(result.data);
			this.setSuccessState(this.prodiSelectElement, true);
		} else {
			throw new Error(result.message);
		}

	} catch (error) {
		console.error('Error getting prodi detail:', error);
		this.showErrorMessage('Gagal memuat detail prodi: ' + error.message);
		this.setErrorState(this.prodiSelectElement, true);
	} finally {
		this.setLoadingState(this.prodiSelectElement, false);
	}
}

populateProdiDropdown(prodiList) {
	if (!this.prodiSelectElement) return;

	// Clear existing options except the first one
	this.prodiSelectElement.innerHTML = '<option value="">-- Pilih Program Studi --</option>';

	prodiList.forEach(prodi => {
		const option = document.createElement('option');
		option.value = prodi.kode_prodi;
		option.textContent = `${prodi.kode_prodi} - ${prodi.program_studi} (${prodi.kampus})`;
		option.setAttribute('data-kampus', prodi.kampus);
		option.setAttribute('data-program', prodi.program_studi);
		option.setAttribute('data-jenjang', prodi.jenjang);
		this.prodiSelectElement.appendChild(option);
	});
}

autoFillData(prodiData) {
	// Auto-fill fields berdasarkan data prodi
	const fields = {
		'prodi_s1': prodiData.program_studi,
		'kode_pt': prodiData.kode_pt,
		'kode_ps': prodiData.kode_prodi,
		'nama_kampus': prodiData.kampus
	};

	Object.keys(fields).forEach(fieldName => {
		const field = document.querySelector(`[name="${fieldName}"]`);
		if (field) {
			field.value = fields[fieldName] || '';
			field.readOnly = true; // Make readonly since it's auto-filled
			this.setSuccessState(field, true);
		}
	});

	// Show auto-fill notification
	this.showAutoFillNotification(prodiData);
}

clearAutoFillFields() {
	const fieldNames = ['prodi_s1', 'kode_pt', 'kode_ps', 'nama_kampus'];

	fieldNames.forEach(fieldName => {
		const field = document.querySelector(`[name="${fieldName}"]`);
		if (field) {
			field.value = '';
			field.readOnly = false;
			this.clearFieldState(field);
		}
	});
}

showAutoFillNotification(prodiData) {
	const notification = document.getElementById('prodi_auto_fill_info');
	if (notification) {
		notification.innerHTML = `
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong>Data berhasil diisi otomatis!</strong><br>
                    Program Studi: ${prodiData.program_studi}<br>
                    Kampus: ${prodiData.kampus}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
		notification.style.display = 'block';
	}
}

showSearchResults(count) {
	const resultsInfo = document.getElementById('prodi_search_results_info');
	if (resultsInfo) {
		resultsInfo.innerHTML = `
                <i class="fas fa-info-circle"></i> 
                <span class="fw-bold">${count}</span> program studi ditemukan
            `;
		resultsInfo.style.display = count > 0 ? 'block' : 'none';
	}
}

setLoadingState(element, isLoading) {
	if (!element) return;

	if (isLoading) {
		element.classList.add(this.loadingClass);
		element.disabled = true;
	} else {
		element.classList.remove(this.loadingClass);
		element.disabled = false;
	}
}

setSuccessState(element, isSuccess) {
	if (!element) return;

	element.classList.remove(this.errorClass);
	if (isSuccess) {
		element.classList.add(this.successClass);
	} else {
		element.classList.remove(this.successClass);
	}
}

setErrorState(element, hasError) {
	if (!element) return;

	element.classList.remove(this.successClass);
	if (hasError) {
		element.classList.add(this.errorClass);
	} else {
		element.classList.remove(this.errorClass);
	}
}

clearFieldState(element) {
	if (!element) return;

	element.classList.remove(this.loadingClass, this.successClass, this.errorClass);
}

showSuccessMessage(message) {
	if (typeof Swal !== 'undefined') {
		Swal.fire({
			icon: 'success',
			title: 'Berhasil!',
			text: message,
			timer: 2000,
			showConfirmButton: false
		});
	} else {
		console.log('Success:', message);
	}
}

showErrorMessage(message) {
	if (typeof Swal !== 'undefined') {
		Swal.fire({
			icon: 'error',
			title: 'Error!',
			text: message
		});
	} else {
		alert('Error: ' + message);
	}
}
}

// Auto-initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function () {
	if (typeof ProdiHandler !== 'undefined') {
		window.prodiHandler = new ProdiHandler();
		window.prodiHandler.init();
	}
});
