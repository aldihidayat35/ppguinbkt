/**
 * Lapor Diri Page JavaScript
 * Handles form stepper functionality and validation
 */

class LaporDiriStepper {
    constructor() {
        this.currentStep = 1;
        this.totalSteps = 4;
        this.stepElements = document.querySelectorAll('[data-kt-stepper-element="content"]');
        this.navElements = document.querySelectorAll('[data-kt-stepper-element="nav"]');
        this.form = document.getElementById('kt_stepper_form');
        
    this.progressBar = document.getElementById('form-progress');
    this.progressText = document.getElementById('progress-text');
    this.init();
    }

    init() {
        // Jika Metronic KTStepper tersedia gunakan integrasinya, jika tidak gunakan implementasi fallback manual
        if (typeof KTStepper !== 'undefined' && document.querySelector('#kt_stepper')) {
            this.ktStepper = new KTStepper(document.querySelector('#kt_stepper'));
            this.bindKTStepper();
        } else {
            this.bindEvents();
            this.showStep(1);
        }
        this.setupValidation();
        this.updateProgress();
    }

    bindEvents() {
        // Next button
        document.querySelectorAll('[data-kt-stepper-action="next"]').forEach(btn => {
            btn.addEventListener('click', () => {
                if (this.validateCurrentStep()) {
                    this.nextStep();
                    this.updateProgress();
                }
            });
        });

        // Previous button  
        document.querySelectorAll('[data-kt-stepper-action="previous"]').forEach(btn => {
            btn.addEventListener('click', () => {
                this.previousStep();
                this.updateProgress();
            });
        });

        // Submit button
        document.querySelectorAll('[data-kt-stepper-action="submit"]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                this.handleSubmit();
            });
        });

        // Nav items click
        this.navElements.forEach((nav, index) => {
            nav.addEventListener('click', () => {
                if (index + 1 <= this.currentStep) {
                    this.showStep(index + 1);
                }
            });
        });
    }

    bindKTStepper(){
        const self = this;
        this.ktStepper.on('kt.stepper.next', function(stepper){
            const idx = stepper.getCurrentStepIndex(); // 1-based current (before move)
            if(self.validateCurrentStep()){ stepper.goNext(); self.currentStep = stepper.getCurrentStepIndex(); self.updateProgress(); }
        });
        this.ktStepper.on('kt.stepper.previous', function(stepper){
            stepper.goPrevious(); self.currentStep = stepper.getCurrentStepIndex(); self.updateProgress();
        });
        this.ktStepper.on('kt.stepper.submit', function(stepper){
            if(self.validateCurrentStep()){ self.handleSubmit(); }
        });
    }

    showStep(step) {
        this.currentStep = step;

        // Hide all steps
        this.stepElements.forEach(el => {
            el.style.display = 'none';
        });

        // Show current step
        if (this.stepElements[step - 1]) {
            this.stepElements[step - 1].style.display = 'block';
        }

        // Update navigation
        this.updateNavigation();
        this.updateButtons();
    this.updateProgress();

        // Scroll to top
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }

    updateNavigation() {
        this.navElements.forEach((nav, index) => {
            nav.classList.remove('current', 'completed');
            
            if (index + 1 === this.currentStep) {
                nav.classList.add('current');
            } else if (index + 1 < this.currentStep) {
                nav.classList.add('completed');
            }
        });
    }

    updateButtons() {
        const prevBtn = document.querySelector('[data-kt-stepper-action="previous"]');
        const nextBtn = document.querySelector('[data-kt-stepper-action="next"]');
        const submitBtn = document.querySelector('[data-kt-stepper-action="submit"]');

        // Previous button
        if (prevBtn) {
            prevBtn.style.display = this.currentStep === 1 ? 'none' : 'inline-block';
        }

        // Next button
        if (nextBtn) {
            nextBtn.style.display = this.currentStep === this.totalSteps ? 'none' : 'inline-block';
        }

        // Submit button
        if (submitBtn) {
            submitBtn.style.display = this.currentStep === this.totalSteps ? 'inline-block' : 'none';
        }
    }

    nextStep() {
        if (this.currentStep < this.totalSteps) {
            this.showStep(this.currentStep + 1);
        }
    }

    previousStep() {
        if (this.currentStep > 1) {
            this.showStep(this.currentStep - 1);
        }
    }

    updateProgress(){
        if(!this.progressBar || !this.progressText) return;
        const percent = Math.round((this.currentStep / this.totalSteps) * 100);
        this.progressBar.style.width = percent + '%';
        this.progressText.textContent = this.currentStep + ' dari ' + this.totalSteps + ' langkah';
    }

    validateCurrentStep() {
        const currentStepElement = this.stepElements[this.currentStep - 1];
        const requiredFields = currentStepElement.querySelectorAll('input[required], select[required], textarea[required]');
        
        let isValid = true;
        let firstInvalidField = null;

        requiredFields.forEach(field => {
            this.clearFieldError(field);
            
            if (!this.isFieldValid(field)) {
                isValid = false;
                this.showFieldError(field);
                
                if (!firstInvalidField) {
                    firstInvalidField = field;
                }
            }
        });

        if (!isValid) {
            if (firstInvalidField) {
                firstInvalidField.focus();
            }

            Swal.fire({
                icon: 'warning',
                title: 'Peringatan!',
                text: 'Harap isi semua kolom yang wajib diisi sebelum melanjutkan.',
                confirmButtonText: 'OK'
            });
        }

        return isValid;
    }

    isFieldValid(field) {
        const value = field.value.trim();
        
        if (!value) {
            return false;
        }

        // Additional validation for specific field types
        if (field.type === 'email') {
            return this.isValidEmail(value);
        }

        if (field.type === 'file') {
            return this.validateFileUpload(field);
        }

        if (field.type === 'url') {
            return this.validateGoogleDriveUrl(field);
        }

        return true;
    }

    isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    validateFileUpload(field) {
        if (field.files.length === 0) {
            return false; // No file selected
        }

        const file = field.files[0];
        const isPhotoField = field.name === 'photo';
        const isIjazahField = field.name === 'scan_ijazah_s1';
        
        // Different validation for photo vs ijazah document
        if (isPhotoField) {
            // Photo validation
            const maxPhotoSize = 9 * 1024 * 1024; // 9MB for photos
            const allowedPhotoTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            
            if (!allowedPhotoTypes.includes(file.type)) {
                this.showFileError(field, 'Hanya file gambar yang diizinkan (JPG, PNG, GIF)');
                return false;
            }
            
            if (file.size > maxPhotoSize) {
                this.showFileError(field, 'Ukuran foto maksimal 9MB');
                return false;
            }
        } else if (isIjazahField) {
            // Ijazah document validation - only for scan_ijazah_s1
            const maxDocSize = 5 * 1024 * 1024; // 5MB for documents
            
            if (file.type !== 'application/pdf') {
                this.showFileError(field, 'Hanya file PDF yang diizinkan untuk scan ijazah');
                return false;
            }
            
            if (file.size > maxDocSize) {
                this.showFileError(field, 'Ukuran file maksimal 5MB');
                return false;
            }
        }

        // Clear any previous errors
        this.clearFieldError(field);
        return true;
    }

    showFieldError(field) {
        field.classList.add('is-invalid');
        
        // Add error message if not exists
        let errorMsg = field.parentNode.querySelector('.invalid-feedback');
        if (!errorMsg) {
            errorMsg = document.createElement('div');
            errorMsg.className = 'invalid-feedback';
            field.parentNode.appendChild(errorMsg);
        }

        // Set error message based on field type
        if (field.type === 'email') {
            errorMsg.textContent = 'Format email tidak valid';
        } else if (field.type === 'file') {
            errorMsg.textContent = 'File wajib diupload';
        } else {
            errorMsg.textContent = 'Field ini wajib diisi';
        }
    }

    showFileError(field, message) {
        field.classList.add('is-invalid');
        
        let errorMsg = field.parentNode.querySelector('.invalid-feedback');
        if (!errorMsg) {
            errorMsg = document.createElement('div');
            errorMsg.className = 'invalid-feedback';
            field.parentNode.appendChild(errorMsg);
        }
        
        errorMsg.textContent = message;
    }

    clearFieldError(field) {
        field.classList.remove('is-invalid');
        
        const errorMsg = field.parentNode.querySelector('.invalid-feedback');
        if (errorMsg) {
            errorMsg.remove();
        }
    }

    setupValidation() {
        // Real-time validation
        this.form.addEventListener('input', (e) => {
            if (e.target.hasAttribute('required')) {
                this.clearFieldError(e.target);
            }
        });

        // File upload validation for photo
        const photoInput = this.form.querySelector('input[name="photo"]');
        if (photoInput) {
            photoInput.addEventListener('change', (e) => {
                this.validatePhotoUpload(e.target);
            });
        }

        // File upload validation for scan ijazah only
        const ijazahInput = this.form.querySelector('input[name="scan_ijazah_s1"]');
        if (ijazahInput) {
            ijazahInput.addEventListener('change', (e) => {
                this.validateDocumentUpload(e.target);
            });
        }

        // URL validation for Google Drive links
        const urlInputs = this.form.querySelectorAll('input[type="url"]');
        urlInputs.forEach(input => {
            input.addEventListener('blur', (e) => {
                this.validateGoogleDriveUrl(e.target);
            });
        });
    }

    validateDocumentUpload(input) {
        if (input.files.length === 0) return;

        const file = input.files[0];
        const maxSize = 5 * 1024 * 1024; // 5MB

        if (file.type !== 'application/pdf') {
            Swal.fire({
                icon: 'error',
                title: 'Tipe File Tidak Valid',
                text: 'Hanya file PDF yang diizinkan untuk dokumen',
                confirmButtonText: 'OK'
            });
            input.value = '';
            return false;
        }

        if (file.size > maxSize) {
            Swal.fire({
                icon: 'error',
                title: 'File Terlalu Besar',
                text: 'Ukuran file maksimal 5MB',
                confirmButtonText: 'OK'
            });
            input.value = '';
            return false;
        }

        // Show success feedback
        this.clearFieldError(input);
        input.classList.add('is-valid');
        
        return true;
    }

    validatePhotoUpload(input) {
        const file = input.files[0];
        
        if (!file) return;

        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        const maxSize = 9 * 1024 * 1024; // 9MB

        if (!allowedTypes.includes(file.type)) {
            Swal.fire({
                icon: 'error',
                title: 'Tipe File Tidak Valid',
                text: 'Gunakan format: JPG, JPEG, PNG, atau GIF'
            });
            input.value = '';
            return false;
        }

        if (file.size > maxSize) {
            Swal.fire({
                icon: 'error', 
                title: 'File Terlalu Besar',
                text: 'Ukuran file maksimal 9MB'
            });
            input.value = '';
            return false;
        }

        return true;
    }

    validateGoogleDriveUrl(input) {
        if (!input.value.trim()) return; // Skip if empty (for optional fields)

        const url = input.value.trim();
        
        // Pattern yang lebih fleksibel untuk Google Drive URLs
        // Mendukung: http/https, drive.google.com, docs.google.com
        const googleDrivePattern = /^https?:\/\/(drive|docs)\.google\.com\/(file\/d\/|document\/d\/|spreadsheets\/d\/|presentation\/d\/|drive\/folders\/|open\?id=|uc\?id=)/;
        
        // Pattern sederhana untuk memastikan minimal mengandung drive.google.com atau docs.google.com
        const basicPattern = /^https?:\/\/(drive|docs)\.google\.com\//;

        if (!basicPattern.test(url)) {
            Swal.fire({
                icon: 'warning',
                title: 'URL Tidak Valid',
                text: 'Harap masukkan link Google Drive yang valid.\nContoh: drive.google.com atau docs.google.com',
                confirmButtonText: 'OK'
            });
            this.showFieldError(input);
            return false;
        }

        // Clear any previous errors
        this.clearFieldError(input);
        input.classList.add('is-valid');
        return true;
    }

    handleSubmit() {
        if (this.validateCurrentStep()) {
            Swal.fire({
                text: "Semua data sudah diisi dengan benar!",
                icon: "success",
                buttonsStyling: false,
                confirmButtonText: "Ya, kirim sekarang!",
                cancelButtonText: "Batal",
                showCancelButton: true,
                customClass: {
                    confirmButton: "btn btn-primary",
                    cancelButton: "btn btn-light"
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Mengirim data...',
                        text: 'Mohon tunggu sebentar',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Submit form
                    this.form.submit();
                }
            });
        }
    }
}

// Initialize when document is ready
document.addEventListener('DOMContentLoaded', function() {
    new LaporDiriStepper();
    
    // Enhanced theme switcher for card-based navigation
    const nav = document.getElementById('stepperNavContainer');
    const themeDropdown = document.getElementById('stepperStyleSelect');
    
    if (nav && themeDropdown) {
        // Theme switching functionality
        const applyTheme = (theme) => {
            nav.setAttribute('data-stepper-theme', theme);
            localStorage.setItem('laporDiriStepperTheme', theme);
            
            // Update dropdown button text
            const button = document.querySelector('#stepperStyleSelect');
            if (button) {
                const themeNames = {
                    'default': 'Default',
                    'modern': 'Modern', 
                    'minimal': 'Minimal'
                };
                button.innerHTML = `<i class="ki-outline ki-setting-2 fs-6 me-1"></i>${themeNames[theme] || 'Default'}`;
            }
        };
        
        // Restore saved theme
        const savedTheme = localStorage.getItem('laporDiriStepperTheme') || 'default';
        applyTheme(savedTheme);
        
        // Handle theme dropdown clicks
        document.querySelectorAll('[data-theme]').forEach(item => {
            item.addEventListener('click', (e) => {
                e.preventDefault();
                const theme = e.target.getAttribute('data-theme');
                applyTheme(theme);
            });
        });
    }
    
    // Enhanced step navigation click handling
    document.querySelectorAll('[data-kt-stepper-element="nav"]').forEach((stepNav, index) => {
        stepNav.addEventListener('click', function() {
            const stepNumber = this.getAttribute('data-step');
            if (stepNumber) {
                // Only allow navigation to completed or current steps
                if (this.classList.contains('completed') || this.classList.contains('current')) {
                    navigateToStep(parseInt(stepNumber));
                }
            }
        });
    });
    
    // Function to handle step navigation
    function navigateToStep(stepNumber) {
        // Update navigation states
        document.querySelectorAll('[data-kt-stepper-element="nav"]').forEach((nav, index) => {
            const step = index + 1;
            nav.classList.remove('current', 'completed');
            
            if (step === stepNumber) {
                nav.classList.add('current');
            } else if (step < stepNumber) {
                nav.classList.add('completed');
            }
        });
        
        // Show corresponding content
        document.querySelectorAll('[data-kt-stepper-element="content"]').forEach((content, index) => {
            if (index + 1 === stepNumber) {
                content.style.display = 'block';
                content.classList.add('current');
            } else {
                content.style.display = 'none';
                content.classList.remove('current');
            }
        });
        
        // Update progress
        updateProgressDisplay(stepNumber);
    }
    
    // Enhanced progress update function
    function updateProgressDisplay(currentStep) {
        const progressBar = document.getElementById('form-progress');
        const progressText = document.getElementById('progress-text');
        
        if (progressBar && progressText) {
            const totalSteps = 4;
            const percent = Math.round((currentStep / totalSteps) * 100);
            
            progressBar.style.width = percent + '%';
            progressText.textContent = `${currentStep} dari ${totalSteps} langkah`;
            
            // Add completion animation
            if (currentStep === totalSteps) {
                progressBar.classList.add('bg-success');
                progressText.classList.remove('badge-light-primary');
                progressText.classList.add('badge-light-success');
                progressText.textContent = 'Semua langkah selesai!';
            }
        }
    }
});
