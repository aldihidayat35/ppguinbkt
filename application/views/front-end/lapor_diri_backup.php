<?php include APPPATH .'views/front-end/bagan/header.php'; ?>

<!-- Page Custom Styles -->
<link href="<?= base_url('assets/css/lapor-diri-clean.css') ?>" rel="stylesheet" type="text/css" />

<script>
// Set base URL for JavaScript
var base_url = '<?= base_url() ?>';
</script>
        overflow: hidden;
    }
    
    .form-card:hover {
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
        transform: translateY(-2px);
    }
    
    /* Modern Stepper Design */
    .stepper-custom {
        background: linear-gradient(135deg, #3f4771 0%, #1e1e2e 100%);
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(63, 71, 113, 0.15);
        overflow: hidden;
    }
    
    .stepper-nav {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        padding: 2rem;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    /* Enhanced Step Headers */
    .step-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        padding: 3rem 2rem;
        color: white;
        text-align: center;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }
    
    .step-header::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
        transform: rotate(45deg);
        animation: shimmer 3s infinite;
    }
    
    @keyframes shimmer {
        0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
        100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
    }
    
    /* Modern Form Sections */
    .form-section {
        background: linear-gradient(135deg, #f8f9fc 0%, #ffffff 100%);
        border-radius: 16px;
        padding: 2rem;
        margin-bottom: 2rem;
        border: 1px solid #e4e6ef;
        position: relative;
        transition: all 0.3s ease;
    }
    
    .form-section::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 0 4px 4px 0;
    }
    
    .form-section:hover {
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        transform: translateY(-2px);
    }
    
    /* Enhanced Form Controls */
    .form-control, .form-select {
        border: 1px solid #e4e6ef;
        border-radius: 12px;
        padding: 0.875rem 1.25rem;
        transition: all 0.3s ease;
        background: #ffffff;
        font-size: 0.95rem;
        line-height: 1.5;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.15);
        transform: translateY(-1px);
    }
    
    .form-control:hover:not(:focus), .form-select:hover:not(:focus) {
        border-color: #b8c5d1;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }
    
    /* Modern Labels */
    .form-label {
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 0.75rem;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
    }
    
    .form-label.required::after {
        content: '*';
        color: #f1416c;
        margin-left: 0.25rem;
        font-weight: bold;
    }
    
    /* Enhanced Buttons */
    .btn-gradient {
    /* Enhanced Buttons */
    .btn-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 12px;
        padding: 0.875rem 2rem;
        color: white;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        position: relative;
        overflow: hidden;
    }
    
    .btn-gradient:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        color: white;
    }
    
    .btn-gradient:active {
        transform: translateY(0);
    }
    
    /* Modern Address Section */
    .alamat-section {
        background: #ffffff;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        border: 1px solid #e4e6ef;
        margin-bottom: 2rem;
    }
    
    .alamat-step {
        display: flex;
        align-items: flex-start;
        margin-bottom: 2rem;
        padding: 1.5rem;
        background: linear-gradient(135deg, #f8f9fc 0%, #ffffff 100%);
        border-radius: 16px;
        border: 1px solid #e4e6ef;
        transition: all 0.3s ease;
        position: relative;
    }
    
    .alamat-step:hover {
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
        transform: translateY(-2px);
    }
    
    .alamat-step-number {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        margin-right: 1.5rem;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        font-size: 0.9rem;
    }
    
    .alamat-step-content {
        flex: 1;
    }
    
    .alamat-step-title {
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 0.5rem;
        font-size: 1.1rem;
    }
    
    .alamat-step-desc {
        color: #718096;
        font-size: 0.875rem;
        margin-bottom: 1rem;
        line-height: 1.5;
    }
    
    /* Enhanced Stepper Navigation */
    .stepper-item {
        position: relative;
        margin-bottom: 2rem;
        transition: all 0.3s ease;
    }
    
    .stepper-item .stepper-icon {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        transition: all 0.3s ease;
    }
    
    .stepper-item.current .stepper-icon {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        box-shadow: 0 6px 20px rgba(240, 147, 251, 0.4);
        transform: scale(1.1);
    }
    
    .stepper-item .stepper-label {
        transition: all 0.3s ease;
    }
    
    .stepper-item.current .stepper-label .stepper-title {
        color: #f093fb;
        font-weight: 700;
    }
    
    /* Section Icons */
    .section-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: white;
        margin-right: 1rem;
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.3);
        flex-shrink: 0;
    }
    
    /* Enhanced Input Groups */
    .input-group .input-group-text {
        background: linear-gradient(135deg, #f8f9fc 0%, #ffffff 100%);
        border: 1px solid #e4e6ef;
        border-right: none;
        border-radius: 12px 0 0 12px;
        color: #667eea;
    }
    
    .input-group .form-control {
        border-left: none;
        border-radius: 0 12px 12px 0;
    }
    
    /* Search Input Enhancement */
    .position-relative .ki-magnifier {
        color: #667eea !important;
        z-index: 3;
    }
    
    /* Form Text Improvements */
    .form-text {
        font-size: 0.875rem;
        color: #718096;
        margin-top: 0.5rem;
        display: flex;
        align-items: center;
    }
    
    .form-text .ki-outline {
        margin-right: 0.5rem;
        color: #667eea;
    }
    
    /* Status Display */
    .alamat-preview, .wilayah-display {
        background: #f8f9fc !important;
        color: #2d3748 !important;
        font-weight: 500;
        border: 1px dashed #b8c5d1 !important;
    }
    
    /* Validation States */
    .form-control.is-invalid, .form-select.is-invalid {
        border-color: #f1416c;
        box-shadow: 0 0 0 0.25rem rgba(241, 65, 108, 0.15);
    }
    
    .form-control.is-valid, .form-select.is-valid {
        border-color: #50cd89;
        box-shadow: 0 0 0 0.25rem rgba(80, 205, 137, 0.15);
    }
    
    /* Responsive Design */
    @media (max-width: 992px) {
        .stepper-custom {
            border-radius: 15px;
        }
        
        .form-section {
            padding: 1.5rem;
        }
        
        .step-header {
            padding: 2rem 1.5rem;
            border-radius: 15px;
        }
        
        .alamat-section {
            padding: 1.5rem;
        }
        
        .alamat-step {
            padding: 1rem;
            flex-direction: column;
            text-align: center;
        }
        
        .alamat-step-number {
            margin-right: 0;
            margin-bottom: 1rem;
        }
        
        .section-icon {
            width: 50px;
            height: 50px;
            margin: 0 auto 1rem;
        }
    }
    
    /* Loading Animation */
    .loading-spinner {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 2px solid #f3f3f3;
        border-top: 2px solid #667eea;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    /* Custom scrollbar */
    .app-content::-webkit-scrollbar {
        width: 8px;
    }
    
    .app-content::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }
    
    .app-content::-webkit-scrollbar-thumb {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 4px;
    }
    
    .app-content::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
    }

<!--begin::Main-->
<div class="d-flex flex-column flex-root app-root" id="kt_app_root">
    <!--begin::Page-->
    <div class="app-page flex-column flex-column-fluid" id="kt_app_page">
        <!--begin::Header-->
        <div id="kt_app_header" class="app-header" data-kt-sticky="true" data-kt-sticky-activate="{default: false, lg: true}" data-kt-sticky-name="app-header-sticky" data-kt-sticky-offset="{default: false, lg: '300px'}">
            <div class="app-container container-fluid d-flex align-items-stretch justify-content-between" id="kt_app_header_container">
                <!--begin::Logo-->
                <div class="d-flex align-items-center flex-grow-1 flex-lg-grow-0 me-lg-15">
                    <a href="<?= site_url('welcome') ?>" class="d-flex align-items-center">
                        <img alt="Logo UIN Bukittinggi" src="<?= base_url('uploads/Logo-2.png') ?>" class="h-45px me-3" />
                        <div class="d-flex flex-column">
                            <span class="text-gray-900 fw-bold fs-6">UIN Sjech M. Djamil Djambek</span>
                            <span class="text-muted fs-7">Bukittinggi</span>
                        </div>
                    </a>
                </div>
                <!--end::Logo-->
                
                <!--begin::Header wrapper-->
                <div class="d-flex align-items-stretch justify-content-between flex-lg-grow-1" id="kt_app_header_wrapper">
                    <!--begin::Page title-->
                    <div class="app-header-title d-flex flex-column justify-content-center me-3">
                        <div class="d-flex align-items-center">
                            <div class="section-icon me-3">
                                <i class="ki-outline ki-profile-user fs-2"></i>
                            </div>
                            <div>
                                <h1 class="page-heading text-gray-900 fw-bold fs-3 m-0">
                                    Lapor Diri Mahasiswa PPG
                                </h1>
                                <?php if (isset($active_config) && $active_config): ?>
                                <p class="text-muted fs-6 fw-semibold mt-1 mb-0">
                                    <i class="ki-outline ki-calendar text-primary fs-6 me-1"></i>
                                    <?= $active_config->tahun_ajar_label ?> - <?= $active_config->nama_batch ?>
                                </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <!--end::Page title-->
                    
                    <!--begin::Actions-->
                    <div class="d-flex align-items-center">
                        <a href="<?= site_url('welcome') ?>" class="btn btn-light-primary btn-sm">
                            <i class="ki-outline ki-arrow-left fs-4 me-1"></i>
                            Kembali ke Beranda
                        </a>
                    </div>
                    <!--end::Actions-->
                </div>
                <!--end::Header wrapper-->
            </div>
        </div>
        <!--end::Header-->
        
        <!--begin::Content wrapper-->
        <div class="app-wrapper flex-column flex-row-fluid" id="kt_app_wrapper">
            <!--begin::Content-->
            <div class="app-content flex-column-fluid" id="kt_app_content">
                <!--begin::Content container-->
                <div class="app-container container-fluid">
                    
                    <!--begin::Progress Indicator-->
                    <div class="card mb-5">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h5 class="text-gray-900 fw-bold mb-1">Progress Pengisian Form</h5>
                                    <p class="text-muted fs-7 mb-2">Silakan lengkapi semua tahapan berikut</p>
                                    <div class="progress h-6px bg-light-primary">
                                        <div class="progress-bar bg-primary" role="progressbar" style="width: 25%" id="form-progress"></div>
                                    </div>
                                </div>
                                <div class="ms-4">
                                    <div class="badge badge-light-primary fs-7" id="progress-text">1 dari 4 selesai</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end::Progress Indicator-->
                    
                    <!--begin::Main Card-->
                    <div class="card form-card">
                        <div class="card-body p-0">
                            <!--begin::Stepper-->
                            <div class="stepper stepper-pills stepper-column d-flex flex-column flex-xl-row flex-row-fluid stepper-custom" id="kt_stepper">
                                
                                <!--begin::Stepper Nav-->
                                <div class="flex-row-auto px-lg-4 py-lg-4">
                                    <div class="stepper-nav">
                                        <!--begin::Step 1-->
                                        <div class="stepper-item current" data-kt-stepper-element="nav">
                                            <div class="stepper-line w-40px"></div>
                                            <div class="stepper-icon w-50px h-50px">
                                                <i class="stepper-check ki-outline ki-check fs-2"></i>
                                                <span class="stepper-number fs-6 fw-bold">1</span>
                                            </div>
                                            <div class="stepper-label">
                                                <h3 class="stepper-title text-white fw-bold fs-6">Data Pribadi</h3>
                                                <div class="stepper-desc text-gray-400 fw-semibold fs-7">Identitas & Kontak</div>
                                            </div>
                                        </div>
                                        <!--end::Step 1-->

                                        <!--begin::Step 2-->
                                        <div class="stepper-item" data-kt-stepper-element="nav">
                                            <div class="stepper-line w-40px"></div>
                                            <div class="stepper-icon w-50px h-50px">
                                                <i class="stepper-check ki-outline ki-check fs-2"></i>
                                                <span class="stepper-number fs-6 fw-bold">2</span>
                                            </div>
                                            <div class="stepper-label">
                                                <h3 class="stepper-title text-white fw-bold fs-6">Data Akademik</h3>
                                                <div class="stepper-desc text-gray-400 fw-semibold fs-7">Pendidikan & Profesi</div>
                                            </div>
                                        </div>
                                        <!--end::Step 2-->

                                        <!--begin::Step 3-->
                                        <div class="stepper-item" data-kt-stepper-element="nav">
                                            <div class="stepper-line w-40px"></div>
                                            <div class="stepper-icon w-50px h-50px">
                                                <i class="stepper-check ki-outline ki-check fs-2"></i>
                                                <span class="stepper-number fs-6 fw-bold">3</span>
                                            </div>
                                            <div class="stepper-label">
                                                <h3 class="stepper-title text-white fw-bold fs-6">Data Keluarga</h3>
                                                <div class="stepper-desc text-gray-400 fw-semibold fs-7">Informasi Keluarga</div>
                                            </div>
                                        </div>
                                        <!--end::Step 3-->

                                        <!--begin::Step 4-->
                                        <div class="stepper-item" data-kt-stepper-element="nav">
                                            <div class="stepper-line w-40px"></div>
                                            <div class="stepper-icon w-50px h-50px">
                                                <i class="stepper-check ki-outline ki-check fs-2"></i>
                                                <span class="stepper-number fs-6 fw-bold">4</span>
                                            </div>
                                            <div class="stepper-label">
                                                <h3 class="stepper-title text-white fw-bold fs-6">Upload Dokumen</h3>
                                                <div class="stepper-desc text-gray-400 fw-semibold fs-7">Berkas Pendukung</div>
                                            </div>
                                        </div>
                                        <!--end::Step 4-->
                                    </div>
                                </div>
                                <!--end::Stepper Nav-->

                                <!--begin::Stepper Content-->
                                <div class="flex-row-fluid py-lg-5 px-lg-15">
                                    <!--begin::Form-->
                                    <form action="<?= site_url('mahasiswa/create_user') ?>" method="POST" enctype="multipart/form-data" id="kt_stepper_form" class="w-100">
                                        
                                        <!--begin::Step 1: Data Pribadi-->
                                        <div class="current" data-kt-stepper-element="content">
                                            <div class="w-100">
                                                <!--begin::Step Header-->
                                                <div class="step-header text-center mb-8">
                                                    <div class="d-flex align-items-center justify-content-center mb-4">
                                                        <div class="symbol symbol-60px symbol-circle me-4">
                                                            <div class="symbol-label bg-primary">
                                                                <i class="ki-outline ki-profile-circle text-white fs-1"></i>
                                                            </div>
                                                        </div>
                                                        <div class="text-start">
                                                            <h2 class="fw-bold text-white mb-2 fs-2">Data Pribadi</h2>
                                                            <div class="fs-6 fw-semibold text-gray-300">
                                                                Lengkapi informasi identitas diri Anda dengan benar
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--end::Step Header-->

                                                <!--begin::Form Sections Container-->
                                                <div class="row g-5">
                                                    <div class="col-12">
                                                        <!--begin::Personal Identity Section-->
                                                        <div class="form-section">
                                                            <div class="d-flex align-items-center mb-4">
                                                                <div class="symbol symbol-40px symbol-circle me-3">
                                                                    <div class="symbol-label bg-light-primary">
                                                                        <i class="ki-outline ki-security-user text-primary fs-6"></i>
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <h5 class="fw-bold text-gray-900 mb-1">Identitas Diri</h5>
                                                                    <div class="text-muted fs-7">Data identitas sesuai dokumen resmi</div>
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="row g-4">
                                                                <div class="col-md-6">
                                                                    <label class="form-label required fw-semibold text-gray-900">
                                                                        <i class="ki-outline ki-profile-circle text-primary fs-6 me-2"></i>
                                                                        NIK
                                                                    </label>
                                                                    <input type="number" name="nik" class="form-control form-control-lg" placeholder="Masukkan 16 digit NIK" required>
                                                                    <div class="form-text">
                                                                        <i class="ki-outline ki-information fs-6 me-1"></i>
                                                                        16 digit nomor NIK sesuai KTP
                                                                    </div>
                                                                </div>
                                                                
                                                                <div class="col-md-6">
                                                                    <label class="form-label required fw-semibold text-gray-900">
                                                                        <i class="ki-outline ki-pencil text-primary fs-6 me-2"></i>
                                                                        Nama Lengkap
                                                                    </label>
                                                                    <input type="text" name="nama" class="form-control form-control-lg" placeholder="Nama lengkap sesuai KTP" required>
                                                                </div>
                                                            </div>

                                                            <div class="mt-4">
                                                                <label class="form-label required fw-semibold text-gray-900">
                                                                    <i class="ki-outline ki-badge text-primary fs-6 me-2"></i>
                                                                    Nomor Akun Siaga / NPK
                                                                </label>
                                                                <input type="text" name="nomor_akun_siaga_npk" class="form-control form-control-lg" placeholder="Masukkan nomor akun" required>
                                                                <div class="form-text">
                                                                    <i class="ki-outline ki-information fs-6 me-1"></i>
                                                                    Nomor akun yang terdaftar pada sistem
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!--end::Personal Identity Section-->
                                                    </div>

                                                    <div class="col-12">
                                                        <!--begin::Birth Information Section-->
                                                        <div class="form-section">
                                                            <div class="d-flex align-items-center mb-4">
                                                                <div class="symbol symbol-40px symbol-circle me-3">
                                                                    <div class="symbol-label bg-light-success">
                                                                        <i class="ki-outline ki-calendar text-success fs-6"></i>
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <h5 class="fw-bold text-gray-900 mb-1">Data Kelahiran</h5>
                                                                    <div class="text-muted fs-7">Informasi tempat dan tanggal lahir</div>
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="row g-4">
                                                                <div class="col-md-6">
                                                                    <label class="form-label required fw-semibold text-gray-900">
                                                                        <i class="ki-outline ki-geolocation text-success fs-6 me-2"></i>
                                                                        Tempat Lahir
                                                                    </label>
                                                                    <input type="text" name="tempat_lahir" class="form-control form-control-lg" placeholder="Contoh: Jakarta" required>
                                                                </div>
                                                                
                                                                <div class="col-md-6">
                                                                    <label class="form-label required fw-semibold text-gray-900">
                                                                        <i class="ki-outline ki-calendar-2 text-success fs-6 me-2"></i>
                                                                        Tanggal Lahir
                                                                    </label>
                                                                    <input type="date" name="tanggal_lahir" class="form-control form-control-lg" required>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!--end::Birth Information Section-->
                                                    </div>

                                                    <div class="col-12">
                                                        <!--begin::Location Section-->
                                                        <div class="form-section">
                                                            <div class="d-flex align-items-center mb-4">
                                                                <div class="symbol symbol-40px symbol-circle me-3">
                                                                    <div class="symbol-label bg-light-warning">
                                                                        <i class="ki-outline ki-geolocation text-warning fs-6"></i>
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <h5 class="fw-bold text-gray-900 mb-1">Kecamatan & Alamat</h5>
                                                                    <div class="text-muted fs-7">Informasi lokasi domisili</div>
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="mb-4">
                                                                <label class="form-label required fw-semibold text-gray-900">
                                                                    <i class="ki-outline ki-map text-warning fs-6 me-2"></i>
                                                                    Kode Kecamatan
                                                                </label>
                                                                
                                                                <!-- Search Input -->
                                                                <div class="mb-3">
                                                                    <div class="position-relative">
                                                                        <i class="ki-outline ki-magnifier position-absolute top-50 translate-middle-y ms-4 fs-6 text-gray-500"></i>
                                                                        <input type="text" id="kecamatan_search" class="form-control form-control-lg ps-12" placeholder="Cari berdasarkan ID kecamatan atau nama kecamatan...">
                                                                    </div>
                                                                    <div class="form-text">
                                                                        <i class="ki-outline ki-information fs-6 me-1"></i>
                                                                        Ketik ID kecamatan (contoh: 3201) atau nama kecamatan (contoh: Jakarta)
                                                                    </div>
                                                                </div>
                                                                
                                                                <!-- Dropdown -->
                                                                <select id="kode_kec_select" name="kode_kec" class="form-select form-select-lg" required>
                                                                    <option value="">-- Pilih Kecamatan --</option>
                                                                    <?php if(isset($kecamatan_list) && !empty($kecamatan_list)): ?>
                                                                        <?php foreach($kecamatan_list as $kecamatan): ?>
                                                                            <option value="<?= $kecamatan->id_kecamatan ?>" 
                                                                                    data-id="<?= $kecamatan->id_kecamatan ?>"
                                                                                    data-text="<?= strtolower($kecamatan->display_text) ?>">
                                                                                <?= $kecamatan->id_kecamatan ?> - <?= $kecamatan->display_text ?>
                                                                            </option>
                                                                        <?php endforeach; ?>
                                                                    <?php endif; ?>
                                                                </select>
                                                                
                                                                <!-- Results info -->
                                                                <div id="search_results_info" class="form-text mt-2 text-success" style="display: none;">
                                                                    <i class="ki-outline ki-check-circle fs-6 me-1"></i>
                                                                    <span id="results_count">0</span> hasil ditemukan
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!--end::Location Section-->
                                                    </div>

                                                    <div class="col-12">
                                                        <!--begin::Address Details Section-->
                                                        <div class="alamat-section">
                                                            <div class="d-flex align-items-center mb-4">
                                                                <div class="symbol symbol-40px symbol-circle me-3">
                                                                    <div class="symbol-label bg-light-info">
                                                                        <i class="ki-outline ki-map text-info fs-6"></i>
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <h6 class="fw-bold text-gray-900 mb-1">Informasi Alamat</h6>
                                                                    <div class="text-muted fs-7">Detail alamat lengkap</div>
                                                                </div>
                                                            </div>
                                                    
                                                            <div class="alamat-step">
                                                                <div class="alamat-step-number">1</div>
                                                                <div class="alamat-step-content">
                                                                    <div class="alamat-step-title">Wilayah Terpilih</div>
                                                                    <div class="alamat-step-desc">Wilayah akan otomatis tampil setelah memilih kecamatan</div>
                                                                    <input type="text" id="wilayah_display" class="form-control wilayah-display" placeholder="Pilih kecamatan terlebih dahulu..." readonly disabled>
                                                                </div>
                                                            </div>

                                                            <div class="alamat-step">
                                                                <div class="alamat-step-number">2</div>
                                                                <div class="alamat-step-content">
                                                                    <div class="alamat-step-title">Detail Alamat</div>
                                                                    <div class="alamat-step-desc">Isi detail alamat lengkap (nama jalan, nomor rumah, RT/RW)</div>
                                                                    <textarea id="detail_alamat" class="form-control form-control-lg" rows="2" placeholder="Contoh: Jl. Merdeka No. 123, RT 01/RW 05" required></textarea>
                                                                </div>
                                                            </div>

                                                            <div class="alamat-step">
                                                                <div class="alamat-step-number">3</div>
                                                                <div class="alamat-step-content">
                                                                    <div class="alamat-step-title">Alamat Lengkap (Preview)</div>
                                                                    <div class="alamat-step-desc">Preview alamat lengkap yang akan tersimpan</div>
                                                                    <textarea name="alamat" class="form-control alamat-preview" rows="3" placeholder="Alamat lengkap akan tampil di sini..." readonly required></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!--end::Address Details Section-->
                                                    </div>

                                                    <div class="col-12">
                                                        <!--begin::Contact Information Section-->
                                                        <div class="form-section">
                                                            <div class="d-flex align-items-center mb-4">
                                                                <div class="symbol symbol-40px symbol-circle me-3">
                                                                    <div class="symbol-label bg-light-danger">
                                                                        <i class="ki-outline ki-phone text-danger fs-6"></i>
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <h5 class="fw-bold text-gray-900 mb-1">Informasi Kontak</h5>
                                                                    <div class="text-muted fs-7">Data komunikasi dan kontak</div>
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="row g-4">
                                                                <div class="col-md-6">
                                                                    <label class="form-label required fw-semibold text-gray-900">
                                                                        <i class="ki-outline ki-phone text-danger fs-6 me-2"></i>
                                                                        Nomor HP
                                                                    </label>
                                                                    <div class="input-group">
                                                                        <span class="input-group-text">
                                                                            <i class="ki-outline ki-phone fs-6"></i>
                                                                        </span>
                                                                        <input type="text" name="nomor_hp" class="form-control form-control-lg" placeholder="Contoh: 08123456789" required>
                                                                    </div>
                                                                </div>
                                                                
                                                                <div class="col-md-6">
                                                                    <label class="form-label required fw-semibold text-gray-900">
                                                                        <i class="ki-outline ki-sms text-danger fs-6 me-2"></i>
                                                                        Email
                                                                    </label>
                                                                    <div class="input-group">
                                                                        <span class="input-group-text">
                                                                            <i class="ki-outline ki-sms fs-6"></i>
                                                                        </span>
                                                                        <input type="email" name="email" class="form-control form-control-lg" placeholder="contoh@email.com" required>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!--end::Contact Information Section-->
                                                    </div>

                                                    <div class="col-12">
                                                        <!--begin::Photo Upload Section-->
                                                        <div class="form-section">
                                                            <div class="d-flex align-items-center mb-4">
                                                                <div class="symbol symbol-40px symbol-circle me-3">
                                                                    <div class="symbol-label bg-light-success">
                                                                        <i class="ki-outline ki-picture text-success fs-6"></i>
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <h5 class="fw-bold text-gray-900 mb-1">Pas Foto</h5>
                                                                    <div class="text-muted fs-7">Upload foto formal terbaru</div>
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="mb-4">
                                                                <label class="form-label required fw-semibold text-gray-900">
                                                                    <i class="ki-outline ki-picture text-success fs-6 me-2"></i>
                                                                    Upload Pas Foto
                                                                </label>
                                                                <input type="file" name="photo" class="form-control form-control-lg" accept="image/*" required>
                                                                <div class="form-text">
                                                                    <i class="ki-outline ki-information fs-6 me-1"></i>
                                                                    Upload pas foto berwarna terbaru ukuran 3x4 berlatar belakang merah. 
                                                                    <strong class="text-danger">Maksimal 9 MB</strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!--end::Photo Upload Section-->
                                                    </div>
                                                </div>
                                                <!--end::Form Sections Container-->
                                            </div>
                                        </div>
                                        <!--end::Step 1: Data Pribadi-->

                                        <!--begin::Step 2: Data Akademik-->
                                        <div data-kt-stepper-element="content">
                                            <div class="w-100">
                                                <!--begin::Step Header-->
                                                <div class="step-header text-center mb-8">
                                                    <h2 class="fw-bold mb-3">
                                                        <i class="ki-outline ki-graduation fs-1 me-3"></i>
                                                        Data Akademik & Pekerjaan
                                                    </h2>
                                                    <div class="fs-6 fw-semibold">
                                                        Informasi pendidikan dan pekerjaan sebagai guru
                                                    </div>
                                                </div>
                                                <!--end::Step Header-->

                                                <!--begin::Form Section: PPG Category-->
                                                <div class="form-section">
                                                    <h5 class="fw-bold text-gray-900 mb-4">
                                                        <i class="ki-outline ki-book text-primary fs-3 me-2"></i>
                                                        Kategori PPG & Sekolah
                                                    </h5>
                                                    
                                                    <div class="row">
                                                        <div class="col-md-4 mb-5">
                                                            <label class="form-label required fw-semibold text-gray-900">Kategori PPG</label>
                                                            <select class="form-select form-select-lg" name="kategori_ppg" required>
                                                                <option value="">Pilih Kategori</option>
                                                                <option value="Mengajar di sekolah umum">Mengajar di sekolah umum</option>
                                                                <option value="Mengajar di madrasah">Mengajar di madrasah</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-4 mb-5">
                                                            <label class="form-label required fw-semibold text-gray-900">Jenis Tempat Mengajar</label>
                                                            <select name="jenis_tempat_mengajar" class="form-select form-select-lg" required>
                                                                <option value="">Pilih Jenis</option>
                                                                <option value="TK/RA">TK/RA</option>
                                                                <option value="SD/MI">SD/MI</option>
                                                                <option value="SMP/MTS/PONPES">SMP/MTS/PONPES</option>
                                                                <option value="SMA/MA/PONPES">SMA/MA/PONPES</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-4 mb-5">
                                                            <label class="form-label required fw-semibold text-gray-900">Nama Sekolah</label>
                                                            <input type="text" name="nama_sekolah" class="form-control form-control-lg" placeholder="Nama lengkap sekolah" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--end::Form Section: PPG Category-->

                                                <!--begin::Form Section: Academic History-->
                                                <div class="form-section">
                                                    <h5 class="fw-bold text-gray-900 mb-4">
                                                        <i class="ki-outline ki-award text-primary fs-3 me-2"></i>
                                                        Riwayat Akademik
                                                    </h5>
                                                    
                                                    <div class="row">
                                                        <div class="col-md-6 mb-5">
                                                            <label class="form-label required fw-semibold text-gray-900">Tahun Lulus Pretest PPG</label>
                                                            <input type="number" name="tahun_lulus_pretest" class="form-control form-control-lg" placeholder="Contoh: 2023" required>
                                                        </div>
                                                        <div class="col-md-6 mb-5">
                                                            <label class="form-label required fw-semibold text-gray-900">Mata Pelajaran yang Diampu</label>
                                                            <select name="mapel_diampu" class="form-select form-select-lg" required>
                                                                <option value="">-- Pilih Mata Pelajaran --</option>
                                                                <option value="PAI">PAI</option>
                                                                <option value="Akidah Akhlak">Akidah Akhlak</option>
                                                                <option value="Quran Hadist">Quran Hadist</option>
                                                                <option value="Fikih">Fikih</option>
                                                                <option value="SKI">SKI</option>
                                                                <option value="PGMI">PGMI</option>
                                                                <option value="PGRA">PGRA</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--end::Form Section: Academic History-->

                                                <!--begin::Form Section: Program Studi-->
                                                <div class="form-section">
                                                    <h5 class="fw-bold text-gray-900 mb-4">
                                                        <i class="ki-outline ki-abstract-26 text-primary fs-3 me-2"></i>
                                                        Program Studi
                                                    </h5>
                                                    
                                                    <!-- Search Input -->
                                                    <div class="mb-3">
                                                        <div class="position-relative">
                                                            <i class="ki-outline ki-magnifier position-absolute top-50 translate-middle-y ms-4 fs-6 text-gray-500"></i>
                                                            <input type="text" id="prodi_search" class="form-control form-control-lg ps-12" placeholder="Cari berdasarkan kode prodi atau nama program studi...">
                                                        </div>
                                                        <div class="form-text text-muted">
                                                            <i class="ki-outline ki-information fs-6 me-1"></i>
                                                            Ketik kode prodi (contoh: TI001) atau nama program studi (contoh: Teknik Informatika)
                                                        </div>
                                                    </div>
                                                    
                                                    <!-- Dropdown -->
                                                    <select id="kode_prodi_select" name="kode_prodi" class="form-select form-select-lg" required>
                                                        <option value="">-- Pilih Program Studi --</option>
                                                        <?php if(isset($prodi_list) && !empty($prodi_list)): ?>
                                                            <?php foreach($prodi_list as $prodi): ?>
                                                                <option value="<?= $prodi->kode_prodi ?>" 
                                                                        data-kode="<?= $prodi->kode_prodi ?>"
                                                                        data-text="<?= strtolower($prodi->kode_prodi . ' ' . $prodi->program_studi . ' ' . $prodi->jenjang . ' ' . $prodi->kampus) ?>">
                                                                    <?= $prodi->kode_prodi ?> - <?= $prodi->program_studi ?> - <?= $prodi->jenjang ?> - <?= $prodi->kampus ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </select>
                                                    
                                                    <!-- Results info -->
                                                    <div id="prodi_search_results_info" class="form-text mt-2 text-success" style="display: none;">
                                                        <i class="ki-outline ki-check-circle fs-6 me-1"></i>
                                                        <span id="prodi_results_count">0</span> hasil ditemukan
                                                    </div>
                                                </div>
                                                <!--end::Form Section: Program Studi-->

                                                <!-- Program Studi Section -->
                                                <div class="alamat-section">
                                                    <h6 class="fw-bold text-gray-900 mb-4">
                                                        <i class="ki-outline ki-graduation text-primary fs-3 me-2"></i>
                                                        Informasi Akademik
                                                    </h6>
                                                    
                                                    <div class="alamat-step">
                                                        <div class="alamat-step-number">1</div>
                                                        <div class="alamat-step-content">
                                                            <div class="alamat-step-title">Program Studi Terpilih</div>
                                                            <div class="alamat-step-desc">Program studi akan otomatis tampil setelah memilih dari dropdown</div>
                                                            <input type="text" id="prodi_display" class="form-control wilayah-display" placeholder="Pilih program studi terlebih dahulu..." readonly disabled>
                                                        </div>
                                                    </div>

                                                    <div class="alamat-step">
                                                        <div class="alamat-step-number">2</div>
                                                        <div class="alamat-step-content">
                                                            <div class="alamat-step-title">Data Akademik</div>
                                                            <div class="alamat-step-desc">Data akan terisi otomatis berdasarkan program studi yang dipilih</div>
                                                            
                                                            <div class="row">
                                                                <div class="col-md-6 mb-3">
                                                                    <label class="form-label fw-semibold">Program Studi S1</label>
                                                                    <input type="text" name="prodi_s1" id="prodi_s1_field" class="form-control wilayah-display" placeholder="Program Studi S1" readonly disabled>
                                                                </div>
                                                                <div class="col-md-6 mb-3">
                                                                    <label class="form-label fw-semibold">Nama Kampus</label>
                                                                    <input type="text" name="nama_kampus" id="nama_kampus_field" class="form-control wilayah-display" placeholder="Nama Kampus" readonly disabled>
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="row">
                                                                <div class="col-md-6 mb-3">
                                                                    <label class="form-label fw-semibold">Kode Perguruan Tinggi</label>
                                                                    <input type="text" name="kode_pt" id="kode_pt_field" class="form-control wilayah-display" placeholder="Kode Perguruan Tinggi" readonly disabled>
                                                                </div>
                                                                <div class="col-md-6 mb-3">
                                                                    <label class="form-label fw-semibold">Kode Program Studi</label>
                                                                    <input type="text" name="kode_ps" id="kode_ps_field" class="form-control wilayah-display" placeholder="Kode Program Studi" readonly disabled>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="alamat-step">
                                                        <div class="alamat-step-number">3</div>
                                                        <div class="alamat-step-content">
                                                            <div class="alamat-step-title">Status Verifikasi</div>
                                                            <div class="alamat-step-desc">Status akan tampil setelah data akademik terisi</div>
                                                            <div id="prodi_status_display" class="form-control wilayah-display text-muted" style="background: #f8f9fa; border: 1px dashed #dee2e6;">
                                                                <i class="ki-outline ki-time text-muted"></i> Menunggu pemilihan program studi...
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>                                                <!--begin::Form Section: Employment-->
                                                <div class="form-section">
                                                    <h5 class="fw-bold text-gray-900 mb-4">
                                                        <i class="ki-outline ki-briefcase text-primary fs-3 me-2"></i>
                                                        Status Kepegawaian
                                                    </h5>
                                                    
                                                    <div class="row">
                                                        <div class="col-md-6 mb-5">
                                                            <label class="form-label required fw-semibold text-gray-900">Status Kepegawaian</label>
                                                            <select name="status_kepegawaian" class="form-select form-select-lg" required>
                                                                <option value="">Pilih Status</option>
                                                                <option value="PNS/PPPK">PNS/PPPK</option>
                                                                <option value="Guru Tetap Yayasan">Guru Tetap Yayasan</option>
                                                                <option value="Guru Tidak Tetap">Guru Tidak Tetap</option>
                                                                <option value="Lainnya">Lainnya</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6 mb-5">
                                                            <label class="form-label required fw-semibold text-gray-900">TMT Mengajar</label>
                                                            <input type="date" name="tmt_mengajar" class="form-control form-control-lg" required>
                                                        </div>
                                                    </div>

                                                    <div class="mb-5">
                                                        <label class="form-label required fw-semibold text-gray-900">Lama Mengajar (tahun)</label>
                                                        <input type="number" name="lama_mengajar" class="form-control form-control-lg" placeholder="Contoh: 5" required>
                                                    </div>
                                                </div>
                                                <!--end::Form Section: Employment-->
                                            </div>
                                        </div>
                                        <!--end::Step 2: Data Akademik-->

                                        <!--begin::Step 3: Data Keluarga-->
                                        <div data-kt-stepper-element="content">
                                            <div class="w-100">
                                                <!--begin::Step Header-->
                                                <div class="step-header text-center mb-8">
                                                    <h2 class="fw-bold mb-3">
                                                        <i class="ki-outline ki-people fs-1 me-3"></i>
                                                        Data Keluarga
                                                    </h2>
                                                    <div class="fs-6 fw-semibold">
                                                        Informasi keluarga dan status pernikahan
                                                    </div>
                                                </div>
                                                <!--end::Step Header-->

                                                <!--begin::Form Section: Family Info-->
                                                <div class="form-section">
                                                    <h5 class="fw-bold text-gray-900 mb-4">
                                                        <i class="ki-outline ki-profile-circle text-primary fs-3 me-2"></i>
                                                        Informasi Keluarga
                                                    </h5>
                                                    
                                                    <div class="mb-5">
                                                        <label class="form-label required fw-semibold text-gray-900">Nama Ayah</label>
                                                        <input type="text" name="nama_ayah" class="form-control form-control-lg" placeholder="Nama lengkap ayah" required>
                                                    </div>

                                                    <div class="mb-5">
                                                        <label class="form-label required fw-semibold text-gray-900">Nama Ibu</label>
                                                        <input type="text" name="nama_ibu" class="form-control form-control-lg" placeholder="Nama lengkap ibu" required>
                                                    </div>

                                                    <div class="mb-5">
                                                        <label class="form-label required fw-semibold text-gray-900">Status Pernikahan</label>
                                                        <select name="status_pernikahan" class="form-select form-select-lg" required>
                                                            <option value="">Pilih Status</option>
                                                            <option value="Belum Menikah">Belum Menikah</option>
                                                            <option value="Menikah">Menikah</option>
                                                            <option value="Duda/Janda">Duda/Janda</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <!--end::Form Section: Family Info-->
                                            </div>
                                        </div>
                                        <!--end::Step 3: Data Keluarga-->

                                        <!--begin::Step 4: Upload Dokumen-->
                                        <div data-kt-stepper-element="content">
                                            <div class="w-100">
                                                <!--begin::Step Header-->
                                                <div class="step-header text-center mb-8">
                                                    <h2 class="fw-bold mb-3">
                                                        <i class="ki-outline ki-document fs-1 me-3"></i>
                                                        Upload Dokumen
                                                    </h2>
                                                    <div class="fs-6 fw-semibold">
                                                        Upload semua dokumen pendukung dalam format link Google Drive
                                                    </div>
                                                </div>
                                                <!--end::Step Header-->

                                                <!--begin::Form Section: Required Documents-->
                                                <div class="form-section">
                                                    <h5 class="fw-bold text-gray-900 mb-4">
                                                        <i class="ki-outline ki-file-up text-primary fs-3 me-2"></i>
                                                        Dokumen Wajib
                                                    </h5>
                                                    
                                                    <div class="mb-5">
                                                        <label class="form-label required fw-semibold text-gray-900">Scan Asli Ijazah S-1/D-IV</label>
                                                        <input type="url" name="scan_ijazah_s1" class="form-control form-control-lg" placeholder="https://drive.google.com/..." required>
                                                        <div class="form-text text-muted">
                                                            <i class="ki-outline ki-information fs-6 me-1"></i>
                                                            Upload ke Google Drive dan masukkan link share-nya di sini
                                                        </div>
                                                    </div>

                                                    <div class="mb-5">
                                                        <label class="form-label required fw-semibold text-gray-900">Scan Asli SK Pembagian Tugas Mengajar (2 Tahun Terakhir)</label>
                                                        <input type="url" name="scan_sk_mengajar" class="form-control form-control-lg" placeholder="https://drive.google.com/..." required>
                                                    </div>

                                                    <div class="mb-5">
                                                        <label class="form-label required fw-semibold text-gray-900">Scan Asli Pakta Integritas</label>
                                                        <input type="url" name="scan_pakta_integritas" class="form-control form-control-lg" placeholder="https://drive.google.com/..." required>
                                                        <div class="form-text text-muted">
                                                            <a href="https://docs.google.com/document/d/17ACZ83_COaqVJq0K05V5t3PoHvjqaB-Z/edit?usp=drive_link&ouid=117735864878479729934&rtpof=true&sd=true" target="_blank" class="text-primary fw-semibold">
                                                                <i class="ki-outline ki-file-down fs-6 me-1"></i>
                                                                Lihat Contoh File Pakta Integritas
                                                            </a>
                                                        </div>
                                                    </div>

                                                    <div class="mb-5">
                                                        <label class="form-label required fw-semibold text-gray-900">Scan Asli Surat Izin Belajar</label>
                                                        <input type="url" name="scan_surat_izin_belajar" class="form-control form-control-lg" placeholder="https://drive.google.com/..." required>
                                                        <div class="form-text text-muted">
                                                            <a href="https://docs.google.com/document/d/1a5Z5C_MIOpxeCGdV9CjjLDVemENiB2H9/edit?usp=drive_link&ouid=117735864878479729934&rtpof=true&sd=true" target="_blank" class="text-primary fw-semibold">
                                                                <i class="ki-outline ki-file-down fs-6 me-1"></i>
                                                                Lihat Contoh File Surat Izin Belajar
                                                            </a>
                                                        </div>
                                                    </div>

                                                    <div class="mb-5">
                                                        <label class="form-label required fw-semibold text-gray-900">Foto KTP Asli</label>
                                                        <input type="url" name="foto_ktp" class="form-control form-control-lg" placeholder="https://drive.google.com/..." required>
                                                    </div>
                                                </div>
                                                <!--end::Form Section: Required Documents-->

                                                <!--begin::Form Section: Optional Documents-->
                                                <div class="form-section">
                                                    <h5 class="fw-bold text-gray-900 mb-4">
                                                        <i class="ki-outline ki-file text-warning fs-3 me-2"></i>
                                                        Dokumen Opsional
                                                    </h5>
                                                    
                                                    <div class="mb-5">
                                                        <label class="form-label fw-semibold text-gray-900">Scan Asli Surat Penyetaraan Ijazah (Opsional)</label>
                                                        <input type="url" name="scan_penyetaraan_ijazah" class="form-control form-control-lg" placeholder="https://drive.google.com/...">
                                                        <div class="form-text text-muted">
                                                            <i class="ki-outline ki-information fs-6 me-1"></i>
                                                            Kosongkan jika tidak ada
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--end::Form Section: Optional Documents-->
                                            </div>
                                        </div>
                                        <!--end::Step 4: Upload Dokumen-->

                                        <!--begin::Navigation-->
                                        <div class="d-flex flex-stack pt-10">
                                            <div class="me-5">
                                                <button type="button" class="btn btn-lg btn-light-primary me-3" data-kt-stepper-action="previous">
                                                    <i class="ki-outline ki-arrow-left fs-4 me-1"></i>
                                                    Sebelumnya
                                                </button>
                                            </div>

                                            <div>
                                                <button type="button" class="btn btn-lg btn-gradient me-3" data-kt-stepper-action="next">
                                                    Selanjutnya
                                                    <i class="ki-outline ki-arrow-right fs-4 ms-1"></i>
                                                </button>

                                                <button type="submit" class="btn btn-lg btn-success" data-kt-stepper-action="submit">
                                                    <i class="ki-outline ki-check fs-4 me-1"></i>
                                                    Kirim Laporan Diri
                                                </button>
                                            </div>
                                        </div>
                                        <!--end::Navigation-->
                                    </form>
                                    <!--end::Form-->
                                </div>
                                <!--end::Stepper Content-->
                            </div>
                            <!--end::Stepper-->
                        </div>
                    </div>
                    <!--end::Card-->
                </div>
                <!--end::Content container-->
            </div>
            <!--end::Content-->
        </div>
        <!--end::Content wrapper-->
    </div>
    <!--end::Page-->
</div>
<!--end::Main-->

<!-- Include Select2 for better dropdowns -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Initialize stepper using Metronic KTStepper
    var stepper = new KTStepper(document.querySelector("#kt_stepper"));

    // Progress tracking
    const totalSteps = 4;
    let currentProgress = 1;
    
    function updateProgress(step) {
        const progressBar = document.getElementById('form-progress');
        const progressText = document.getElementById('progress-text');
        
        if (progressBar && progressText) {
            const percentage = (step / totalSteps) * 100;
            progressBar.style.width = percentage + '%';
            progressText.textContent = `${step} dari ${totalSteps} selesai`;
            
            // Add smooth animation
            progressBar.style.transition = 'width 0.5s ease-in-out';
        }
    }

    // Initialize Select2 for better dropdowns with custom styling
    if (typeof $ !== 'undefined') {
        $('#kode_kec_select, #kode_prodi_select').select2({
            placeholder: "Pilih opsi...",
            allowClear: true,
            width: '100%',
            theme: 'bootstrap4'
        });
    }

    // Enhanced validation function with modern styling and animations
    function validateStep(stepIndex) {
        const currentStep = document.querySelector('[data-kt-stepper-element="content"]:nth-child(' + (stepIndex + 1) + ')');
        const requiredFields = currentStep.querySelectorAll('input[required], select[required], textarea[required]');
        let isValid = true;
        let firstInvalidField = null;
        let invalidCount = 0;

        requiredFields.forEach(field => {
            const fieldWrapper = field.closest('.col-12') || field.closest('.col-md-6') || field.closest('.col-md-4');
            
            if (!field.value.trim()) {
                isValid = false;
                invalidCount++;
                field.classList.add("is-invalid");
                field.classList.remove("is-valid");
                
                // Add shake animation to wrapper
                if (fieldWrapper) {
                    fieldWrapper.classList.add('field-error');
                    setTimeout(() => {
                        fieldWrapper.classList.remove('field-error');
                    }, 500);
                }
                
                if (!firstInvalidField) firstInvalidField = field;
            } else {
                field.classList.remove("is-invalid");
                field.classList.add("is-valid");
                
                // Remove error styling from wrapper
                if (fieldWrapper) {
                    fieldWrapper.classList.remove('field-error');
                }
            }
        });

        if (!isValid && firstInvalidField) {
            firstInvalidField.focus();
            
            // Modern Swal with enhanced design
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan!',
                html: `Terdapat <strong>${invalidCount}</strong> kolom yang belum diisi.<br>Harap lengkapi semua kolom yang wajib diisi.`,
                confirmButtonText: 'OK, Saya Mengerti',
                confirmButtonColor: '#667eea',
                showClass: {
                    popup: 'animate__animated animate__fadeInDown'
                },
                hideClass: {
                    popup: 'animate__animated animate__fadeOutUp'
                },
                customClass: {
                    popup: 'swal2-border-radius',
                    confirmButton: 'btn btn-gradient'
                }
            });
        }

        return isValid;
    }

    // Handle next step with smooth transitions and progress update
    stepper.on("kt.stepper.next", function (stepper) {
        const currentStepIndex = stepper.getCurrentStepIndex() - 1;
        if (validateStep(currentStepIndex)) {
            stepper.goNext();
            currentProgress = stepper.getCurrentStepIndex();
            updateProgress(currentProgress);
            
            // Smooth scroll to top with offset for header
            const headerHeight = document.getElementById('kt_app_header').offsetHeight || 80;
            window.scrollTo({
                top: headerHeight,
                behavior: 'smooth'
            });
            
            // Add success feedback with modern toast
            if (typeof toastr !== 'undefined') {
                toastr.options = {
                    "closeButton": true,
                    "progressBar": true,
                    "positionClass": "toastr-top-right",
                    "showDuration": "300",
                    "hideDuration": "300",
                    "timeOut": "3000"
                };
                toastr.success('Langkah berhasil diselesaikan! 🎉');
            }
            
            // Update stepper visual state
            updateStepperVisuals(stepper.getCurrentStepIndex());
        }
    });

    // Handle previous step
    stepper.on("kt.stepper.previous", function (stepper) {
        stepper.goPrevious();
        currentProgress = stepper.getCurrentStepIndex();
        updateProgress(currentProgress);
        
        const headerHeight = document.getElementById('kt_app_header').offsetHeight || 80;
        window.scrollTo({
            top: headerHeight,
            behavior: 'smooth'
        });
        
        updateStepperVisuals(stepper.getCurrentStepIndex());
    });

    // Update stepper visual indicators
    function updateStepperVisuals(currentStep) {
        const stepperItems = document.querySelectorAll('.stepper-item');
        stepperItems.forEach((item, index) => {
            const stepNumber = index + 1;
            const icon = item.querySelector('.stepper-icon');
            const title = item.querySelector('.stepper-title');
            
            if (stepNumber === currentStep) {
                item.classList.add('current');
                if (title) title.style.color = '#f093fb';
            } else if (stepNumber < currentStep) {
                item.classList.remove('current');
                item.classList.add('completed');
                if (title) title.style.color = '#50cd89';
            } else {
                item.classList.remove('current', 'completed');
                if (title) title.style.color = '#ffffff';
            }
        });
    }

    // Handle form submission with enhanced UX
    stepper.on("kt.stepper.submit", function (stepper) {
        const currentStepIndex = stepper.getCurrentStepIndex() - 1;
        if (validateStep(currentStepIndex)) {
            Swal.fire({
                title: 'Konfirmasi Pengiriman',
                html: `
                    <div class="text-center">
                        <div class="symbol symbol-100px symbol-circle mx-auto mb-4">
                            <div class="symbol-label bg-light-warning">
                                <i class="ki-outline ki-document text-warning fs-2x"></i>
                            </div>
                        </div>
                        <p class="text-gray-600 mb-0">Pastikan semua data sudah benar.</p>
                        <p class="text-gray-600"><strong>Data yang sudah dikirim tidak bisa diubah!</strong></p>
                    </div>
                `,
                icon: null,
                showCancelButton: true,
                confirmButtonColor: '#667eea',
                cancelButtonColor: '#f1416c',
                confirmButtonText: 'Ya, Kirim Sekarang!',
                cancelButtonText: 'Periksa Lagi',
                showClass: {
                    popup: 'animate__animated animate__pulse'
                },
                customClass: {
                    confirmButton: "btn btn-gradient",
                    cancelButton: "btn btn-light-danger"
                }
            }).then(function (result) {
                if (result.isConfirmed) {
                    // Show loading with progress
                    let loadingProgress = 0;
                    const loadingInterval = setInterval(() => {
                        loadingProgress += Math.random() * 15;
                        if (loadingProgress > 90) loadingProgress = 90;
                        
                        Swal.update({
                            title: 'Mengirim Data...',
                            html: `
                                <div class="text-center">
                                    <div class="spinner-border text-primary mb-3" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    <div class="progress mb-3" style="height: 6px;">
                                        <div class="progress-bar bg-primary" style="width: ${loadingProgress}%"></div>
                                    </div>
                                    <p class="text-muted mb-0">Mohon tunggu, sedang memproses data Anda...</p>
                                </div>
                            `,
                            showConfirmButton: false,
                            allowOutsideClick: false,
                            allowEscapeKey: false
                        });
                    }, 200);
                    
                    // Simulate form submission delay
                    setTimeout(() => {
                        clearInterval(loadingInterval);
                        Swal.update({
                            html: `
                                <div class="progress mb-3" style="height: 6px;">
                                    <div class="progress-bar bg-primary" style="width: 100%"></div>
                                </div>
                            `
                        });
                        
                        setTimeout(() => {
                            document.getElementById("kt_stepper_form").submit();
                        }, 500);
                    }, 2000);
                }
            });
        }
    });

    // Enhanced URL validation for Google Drive links
    document.querySelectorAll('input[type="url"]').forEach(input => {
        input.addEventListener("blur", function() {
            if (this.value && !this.value.includes('drive.google.com')) {
                this.classList.add('is-invalid');
                
                Swal.fire({
                    title: "Link Tidak Valid!",
                    text: "Pastikan Anda memasukkan link yang berasal dari Google Drive!",
                    icon: "error",
                    confirmButtonText: "OK",
                    confirmButtonColor: '#f1416c',
                    customClass: {
                        confirmButton: "btn btn-light-danger"
                    }
                });
                
                this.value = "";
                this.focus();
            } else {
                this.classList.remove('is-invalid');
            }
        });
        
        // Add success indicator for valid URLs
        input.addEventListener("input", function() {
            if (this.value.includes('drive.google.com')) {
                this.classList.add('is-valid');
                this.classList.remove('is-invalid');
            }
        });
    });

    // Enhanced file upload validation with preview
    const photoInput = document.querySelector('input[name="photo"]');
    if (photoInput) {
        photoInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                
                if (!allowedTypes.includes(file.type)) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Tipe File Tidak Valid',
                        text: 'Gunakan format: JPG, JPEG, PNG, atau GIF',
                        confirmButtonColor: '#f1416c'
                    });
                    this.value = '';
                    return false;
                }
                
                if (file.size > 9437184) { // 9MB
                    Swal.fire({
                        icon: 'error',
                        title: 'File Terlalu Besar',
                        text: 'Ukuran file maksimal 9MB',
                        confirmButtonColor: '#f1416c'
                    });
                    this.value = '';
                    return false;
                }
                
                // Show success feedback
                this.classList.add('is-valid');
                if (typeof toastr !== 'undefined') {
                    toastr.success('File berhasil dipilih! ✓');
                }
            }
        });
    }

    // Initialize progress indicator
    updateProgress(1);

    // Add real-time field validation
    document.querySelectorAll('input[required], select[required], textarea[required]').forEach(field => {
        field.addEventListener('input', function() {
            if (this.value.trim()) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            } else {
                this.classList.remove('is-valid');
            }
        });
        
        field.addEventListener('blur', function() {
            if (!this.value.trim()) {
                this.classList.add('is-invalid');
                this.classList.remove('is-valid');
            }
        });
    });

    // Add custom CSS for enhanced animations
    const style = document.createElement('style');
    style.textContent = `
        .field-error {
            animation: shake 0.5s ease-in-out;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-2px); }
            20%, 40%, 60%, 80% { transform: translateX(2px); }
        }
        
        .swal2-border-radius {
            border-radius: 20px;
        }
        
        .is-valid {
            border-color: #50cd89 !important;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%2350cd89' d='M2.3 6.73L.6 4.53c-.4-1.04.46-1.4 1.1-.8l1.1 1.4 3.4-3.8c.6-.63 1.6-.27 1.2.7l-4 4.6c-.43.5-.8.4-1.1.1z'/%3e%3c/svg%3e") !important;
            background-repeat: no-repeat !important;
            background-position: right 12px center !important;
            background-size: 16px 16px !important;
        }
        
        .stepper-item.completed .stepper-icon {
            background: linear-gradient(135deg, #50cd89 0%, #3a9b6b 100%) !important;
            transform: scale(1.05);
        }
        
        .progress-bar {
            transition: width 0.5s ease-in-out;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.02); }
            100% { transform: scale(1); }
        }
        
        .form-section:hover {
            animation: pulse 2s infinite;
        }
    `;
    document.head.appendChild(style);
});
</script>

<!-- Include required JavaScript files -->
<script src="<?= base_url('assets/js/alamat-handler.js') ?>"></script>
<script src="<?= base_url('assets/js/prodi-handler-clean.js') ?>"></script>

<?php include APPPATH .'views/front-end/bagan/footer.php'; ?>
