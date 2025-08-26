<?php 
// Daftarkan stylesheet & script kustom agar dimuat oleh header & footer Metronic
$custom_styles = isset($custom_styles) ? $custom_styles : [];
if(!in_array('assets/css/custom/lapor-diri.css', $custom_styles)) {
    $custom_styles[] = 'assets/css/custom/lapor-diri.css';
}
$custom_scripts = isset($custom_scripts) ? $custom_scripts : [];
// Script baru yang memuat logika stepper & validasi lapor diri
if(!in_array('assets/js/custom/lapor-diri.js', $custom_scripts)) {
    $custom_scripts[] = 'assets/js/custom/lapor-diri.js';
}
include APPPATH .'views/front-end/bagan/header.php'; 
?>

<script>var base_url = '<?= base_url() ?>';</script>

<!-- SweetAlert untuk Pra-Register -->
<?php if ($this->session->userdata('show_lapor_diri_welcome') || 
          ($this->session->userdata('role') == 'mahasiswa' && 
           in_array($this->session->userdata('status'), ['Belum Mendaftar', 'Proses Mendaftar']))): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Cek apakah data sudah ada (mode update)
    const isUpdateMode = <?= isset($mahasiswa_data) && $mahasiswa_data ? 'true' : 'false' ?>;
    
    Swal.fire({
        title: isUpdateMode ? 'Update Data Lapor Diri' : 'Selamat Datang Mahasiswa PPG!',
        html: `
            <div class="text-center">
                <i class="ki-duotone ki-document-copy fs-5x ${isUpdateMode ? 'text-warning' : 'text-success'} mb-4">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <h4 class="mb-3">Halo, <?= $this->session->userdata('nama') ?>!</h4>
                <p class="text-muted fs-6 mb-4">
                    ${isUpdateMode ? 
                        'Data lapor diri Anda sudah ada. Silakan perbarui data yang diperlukan.' : 
                        'Selamat datang di sistem PPG UIN Sjech M. Djamil Djambek Bukittinggi. Silakan lengkapi data lapor diri Anda untuk dapat mengakses sistem secara penuh.'
                    }
                </p>
                <div class="alert ${isUpdateMode ? 'alert-light-warning' : 'alert-light-primary'} text-start">
                    <h6 class="mb-2">${isUpdateMode ? '� Mode Update Data:' : '�📋 Data yang perlu dilengkapi:'}</h6>
                    <ul class="mb-0 text-start">
                        <li>✅ NIK sudah terisi otomatis</li>
                        <li>${isUpdateMode ? '�' : '�📝'} Data Pribadi & Alamat</li>
                        <li>${isUpdateMode ? '🔄' : '🎓'} Data Akademik & Pekerjaan</li>
                        <li>${isUpdateMode ? '🔄' : '👨‍👩‍👧‍👦'} Data Keluarga</li>
                        <li>${isUpdateMode ? '🔄' : '📄'} Upload Dokumen</li>
                    </ul>
                </div>
                ${!isUpdateMode ? `
                <div class="alert alert-light-warning">
                    <i class="ki-outline ki-information-4 text-warning fs-5 me-2"></i>
                    <strong>Penting:</strong> Pastikan semua data yang Anda isi sudah benar dan sesuai dengan dokumen resmi.
                </div>
                ` : `
                <div class="alert alert-light-info">
                    <i class="ki-outline ki-edit text-info fs-5 me-2"></i>
                    <strong>Info:</strong> Data yang sudah diisi sebelumnya akan tampil di form. Ubah sesuai kebutuhan dan simpan.
                </div>
                `}
            </div>
        `,
        icon: isUpdateMode ? 'warning' : 'success',
        confirmButtonText: isUpdateMode ? '🔄 Update Data' : '🚀 Mulai Mengisi Data',
        confirmButtonColor: isUpdateMode ? '#f1c40f' : '#198754',
        allowOutsideClick: false,
        allowEscapeKey: false,
        customClass: {
            popup: 'swal-wide'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // Scroll to form
            document.querySelector('#kt_stepper').scrollIntoView({ 
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});
</script>
<style>
.swal-wide {
    width: 650px !important;
}
</style>
<?php 
// Clear the session flag
$this->session->unset_userdata('show_lapor_diri_welcome');
endif; 
?>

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
                    
                    <!--begin::Progress Indicator - Metronic 8 Style-->
                    <div class="card border-0 shadow-sm mb-6">
                        <div class="card-body p-6">
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <div>
                                    <h5 class="text-gray-900 fw-bold mb-2 fs-4">Progress Pengisian Form</h5>
                                    <p class="text-muted fs-6 mb-0">Silakan lengkapi semua tahapan berikut dengan teliti</p>
                                </div>
                                <div class="text-end">
                                    <div class="badge badge-light-primary fs-6 px-3 py-2" id="progress-text">1 dari 4 langkah</div>
                                </div>
                            </div>
                            <!-- Enhanced Progress Bar -->
                            <div class="progress h-8px bg-light-primary rounded-pill overflow-hidden">
                                <div class="progress-bar bg-gradient-primary rounded-pill" role="progressbar" style="width: 25%" id="form-progress">
                                    <div class="progress-bar-animated bg-white bg-opacity-20 h-100"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end::Progress Indicator-->
                    
                    <!--begin::Main Card - Metronic 8 Style-->
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-0">
                            <!--begin::Stepper-->
                            <div class="stepper stepper-pills stepper-column d-flex flex-column flex-xl-row flex-row-fluid" id="kt_stepper">
                                
								<!--begin::Stepper Navigation - Fullwidth-->
								<div class="flex-row-auto px-lg-6 py-lg-6 d-flex flex-column w-100" style="flex:0 0 100%;max-width:25%;">
									<div class="stepper-nav-container ">
										<!--begin::Navigation Header-->
										<div class="d-flex align-items-center justify-content-between mb-6">
											<div>
												<h4 class="fw-bold text-gray-900 mb-1 fs-5">Proses Pendaftaran</h4>
												<span class="text-muted fs-7">Ikuti langkah berikut</span>
											</div>
											<div class="dropdown">
												<button class="btn btn-sm btn-light-primary dropdown-toggle" type="button" id="stepperStyleSelect" data-bs-toggle="dropdown">
													<i class="ki-outline ki-setting-2 fs-6 me-1"></i>
													Tema
												</button>
												<ul class="dropdown-menu">
													<li><a class="dropdown-item" href="#" data-theme="default">Default</a></li>
													<li><a class="dropdown-item" href="#" data-theme="modern">Modern</a></li>
													<li><a class="dropdown-item" href="#" data-theme="minimal">Minimal</a></li>
												</ul>
											</div>
										</div>
										<!--end::Navigation Header-->

										<!--begin::Stepper Nav Cards (Fullwidth Items)-->
										<div class="stepper-nav d-flex flex-column gap-3 w-100" id="stepperNavContainer">
											
											<!--begin::Step 1 Card-->
											<div class="stepper-item current w-100" data-kt-stepper-element="nav" data-step="1">
												<div class="card w-100 border-2 border-primary bg-light-primary shadow-sm rounded-3 hover-elevate-up">
													<div class="card-body p-4 d-flex align-items-center">
														<div class="stepper-icon w-45px h-45px bg-primary rounded-circle d-flex align-items-center justify-content-center me-4 flex-shrink-0">
															<i class="stepper-check ki-outline ki-check fs-2 text-white d-none"></i>
															<span class="stepper-number fs-5 fw-bold text-white">1</span>
														</div>
														<div class="stepper-label flex-grow-1">
															<h5 class="stepper-title text-gray-900 fw-bold mb-1 fs-6">Data Pribadi</h5>
															<div class="stepper-desc text-muted fw-semibold fs-7">Identitas & Kontak</div>
														</div>
													</div>
												</div>
											</div>
											<!--end::Step 1 Card-->

											<!--begin::Step 2 Card-->
											<div class="stepper-item w-100" data-kt-stepper-element="nav" data-step="2">
												<div class="card w-100 border border-gray-300 bg-white shadow-sm rounded-3 hover-elevate-up">
													<div class="card-body p-4 d-flex align-items-center">
														<div class="stepper-icon w-45px h-45px bg-light-gray-600 rounded-circle d-flex align-items-center justify-content-center me-4 flex-shrink-0">
															<i class="stepper-check ki-outline ki-check fs-2 text-white d-none"></i>
															<span class="stepper-number fs-5 fw-bold text-gray-600">2</span>
														</div>
														<div class="stepper-label flex-grow-1">
															<h5 class="stepper-title text-gray-700 fw-bold mb-1 fs-6">Data Akademik</h5>
															<div class="stepper-desc text-muted fw-semibold fs-7">Pendidikan & Profesi</div>
														</div>
													</div>
												</div>
											</div>
											<!--end::Step 2 Card-->

											<!--begin::Step 3 Card-->
											<div class="stepper-item w-100" data-kt-stepper-element="nav" data-step="3">
												<div class="card w-100 border border-gray-300 bg-white shadow-sm rounded-3 hover-elevate-up">
													<div class="card-body p-4 d-flex align-items-center">
														<div class="stepper-icon w-45px h-45px bg-light-gray-600 rounded-circle d-flex align-items-center justify-content-center me-4 flex-shrink-0">
															<i class="stepper-check ki-outline ki-check fs-2 text-white d-none"></i>
															<span class="stepper-number fs-5 fw-bold text-gray-600">3</span>
														</div>
														<div class="stepper-label flex-grow-1">
															<h5 class="stepper-title text-gray-700 fw-bold mb-1 fs-6">Data Keluarga</h5>
															<div class="stepper-desc text-muted fw-semibold fs-7">Informasi Keluarga</div>
														</div>
													</div>
												</div>
											</div>
											<!--end::Step 3 Card-->

											<!--begin::Step 4 Card-->
											<div class="stepper-item w-100" data-kt-stepper-element="nav" data-step="4">
												<div class="card w-100 border border-gray-300 bg-white shadow-sm rounded-3 hover-elevate-up">
													<div class="card-body p-4 d-flex align-items-center">
														<div class="stepper-icon w-45px h-45px bg-light-gray-600 rounded-circle d-flex align-items-center justify-content-center me-4 flex-shrink-0">
															<i class="stepper-check ki-outline ki-check fs-2 text-white d-none"></i>
															<span class="stepper-number fs-5 fw-bold text-gray-600">4</span>
														</div>
														<div class="stepper-label flex-grow-1">
															<h5 class="stepper-title text-gray-700 fw-bold mb-1 fs-6">Upload Dokumen</h5>
															<div class="stepper-desc text-muted fw-semibold fs-7">Berkas Pendukung</div>
														</div>
													</div>
												</div>
											</div>
											<!--end::Step 4 Card-->
										</div>
										<!--end::Stepper Nav Cards-->
									</div>
								</div>
								<!--end::Stepper Navigation - Fullwidth-->


                                <!--begin::Stepper Content-->
                                <div class="flex-row-fluid py-lg-6 px-lg-8 px-4" style="flex: 0 0 75%; max-width: 75%;">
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
                                                                    <input type="text" name="nik" class="form-control form-control-lg bg-light-primary" 
                                                                           placeholder="NIK akan terisi otomatis" 
                                                                           value="<?= $this->session->userdata('nik') ?>" 
                                                                           readonly required>
                                                                    <div class="form-text">
                                                                        <i class="ki-outline ki-information fs-6 me-1"></i>
                                                                        NIK terisi otomatis sesuai data login Anda
                                                                    </div>
                                                                </div>
                                                                
                                                                <div class="col-md-6">
                                                                    <label class="form-label required fw-semibold text-gray-900">
                                                                        <i class="ki-outline ki-pencil text-primary fs-6 me-2"></i>
                                                                        Nama Lengkap
                                                                    </label>
                                                                    <input type="text" name="nama" class="form-control form-control-lg" 
                                                                           placeholder="Nama lengkap sesuai KTP" 
                                                                           value="<?= isset($mahasiswa_data) && $mahasiswa_data ? $mahasiswa_data->nama : $this->session->userdata('nama') ?>" 
                                                                           required>
                                                                </div>
                                                            </div>

                                                            <div class="mt-4">
                                                                <label class="form-label required fw-semibold text-gray-900">
                                                                    <i class="ki-outline ki-badge text-primary fs-6 me-2"></i>
                                                                    Nomor Akun Siaga / NPK
                                                                </label>
                                                                <input type="text" name="nomor_akun_siaga_npk" class="form-control form-control-lg" 
                                                                       placeholder="Masukkan nomor akun" 
                                                                       value="<?= isset($mahasiswa_data) && $mahasiswa_data ? $mahasiswa_data->nomor_akun_siaga_npk : '' ?>" 
                                                                       required>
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
                                                                    <input type="text" name="tempat_lahir" class="form-control form-control-lg" 
                                                                           placeholder="Contoh: Jakarta" 
                                                                           value="<?= isset($mahasiswa_data) && $mahasiswa_data ? $mahasiswa_data->tempat_lahir : '' ?>" 
                                                                           required>
                                                                </div>
                                                                
                                                                <div class="col-md-6">
                                                                    <label class="form-label required fw-semibold text-gray-900">
                                                                        <i class="ki-outline ki-calendar-2 text-success fs-6 me-2"></i>
                                                                        Tanggal Lahir
                                                                    </label>
                                                                    <input type="date" name="tanggal_lahir" class="form-control form-control-lg" 
                                                                           value="<?= isset($mahasiswa_data) && $mahasiswa_data ? $mahasiswa_data->tanggal_lahir : '' ?>" 
                                                                           required>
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
                                                                                    data-text="<?= strtolower($kecamatan->display_text) ?>"
                                                                                    data-kecamatan="<?= $kecamatan->kecamatan ?>"
                                                                                    data-kabupaten="<?= $kecamatan->kabupaten ?>"
                                                                                    data-provinsi="<?= $kecamatan->provinsi ?>">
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
                                                                        <input type="text" name="nomor_hp" class="form-control form-control-lg" 
                                                                               placeholder="Contoh: 08123456789" 
                                                                               value="<?= isset($mahasiswa_data) && $mahasiswa_data ? $mahasiswa_data->nomor_hp : '' ?>" 
                                                                               required>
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
                                                                        <input type="email" name="email" class="form-control form-control-lg" 
                                                                               placeholder="contoh@email.com" 
                                                                               value="<?= isset($mahasiswa_data) && $mahasiswa_data ? $mahasiswa_data->email : '' ?>" 
                                                                               required>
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
                                                    <select id="kode_prodi_select" name="prodi_id" class="form-select form-select-lg" required>
                                                        <option value="">-- Pilih Program Studi --</option>
                                                        <?php if(isset($prodi_list) && !empty($prodi_list)): ?>
                                                            <?php foreach($prodi_list as $prodi): ?>
                                                                <option value="<?= isset($prodi->id) ? $prodi->id : $prodi->kode_prodi ?>" 
                                                                        data-id="<?= isset($prodi->id) ? $prodi->id : '' ?>"
                                                                        data-kode="<?= $prodi->kode_prodi ?>"
                                                                        data-text="<?= strtolower($prodi->kode_prodi . ' ' . $prodi->program_studi . ' ' . $prodi->jenjang . ' ' . $prodi->kampus) ?>">
                                                                    <?= $prodi->kode_prodi ?> - <?= $prodi->program_studi ?> - <?= $prodi->jenjang ?> - <?= $prodi->kampus ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </select>
                                                    
                                                    <!-- Hidden field for kode_prodi -->
                                                    <input type="hidden" name="kode_prodi" id="kode_prodi_hidden" value="">
                                                    <input type="hidden" name="kode_pt" id="kode_pt_hidden" value="">
                                                    <input type="hidden" name="kode_ps" id="kode_ps_hidden" value="">
                                                    <!-- Additional hidden fields for form submission -->
                                                    <input type="hidden" name="prodi_s1" id="prodi_s1_hidden" value="">
                                                    <input type="hidden" name="nama_kampus" id="nama_kampus_hidden" value="">
                                                    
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
                                                                    <input type="text" id="prodi_s1_field" class="form-control wilayah-display" placeholder="Program Studi S1" readonly>
                                                                </div>
                                                                <div class="col-md-6 mb-3">
                                                                    <label class="form-label fw-semibold">Nama Kampus</label>
                                                                    <input type="text" id="nama_kampus_field" class="form-control wilayah-display" placeholder="Nama Kampus" readonly>
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="row">
                                                                <div class="col-md-6 mb-3">
                                                                    <label class="form-label fw-semibold">Kode Perguruan Tinggi</label>
                                                                    <input type="text" id="kode_pt_field" class="form-control wilayah-display" placeholder="Kode Perguruan Tinggi" readonly>
                                                                </div>
                                                                <div class="col-md-6 mb-3">
                                                                    <label class="form-label fw-semibold">Kode Prodi</label>
                                                                    <input type="text" id="kode_prodi_field" class="form-control wilayah-display" placeholder="Kode Program Studi" readonly>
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
                                                        Upload semua dokumen pendukung sebagai link Google Drive, kecuali scan ijazah yang harus di-upload dalam format PDF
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
                                                        <input type="file" name="scan_ijazah_s1" class="form-control form-control-lg" accept=".pdf" required>
                                                        <div class="form-text text-muted">
                                                            <i class="ki-outline ki-information fs-6 me-1"></i>
                                                            Upload file PDF, maksimal 5MB
                                                        </div>
                                                    </div>

                                                    <div class="mb-5">
                                                        <label class="form-label required fw-semibold text-gray-900">Link Google Drive - Scan Asli SK Pembagian Tugas Mengajar (2 Tahun Terakhir)</label>
                                                        <input type="url" name="link_sk_mengajar" class="form-control form-control-lg" placeholder="https://drive.google.com/..." required>
                                                        <div class="form-text text-muted">
                                                            <i class="ki-outline ki-information fs-6 me-1"></i>
                                                            Masukkan link Google Drive yang dapat diakses oleh siapa saja
                                                        </div>
                                                    </div>

                                                    <div class="mb-5">
                                                        <label class="form-label required fw-semibold text-gray-900">Link Google Drive - Scan Asli Pakta Integritas</label>
                                                        <input type="url" name="link_pakta_integritas" class="form-control form-control-lg" placeholder="https://drive.google.com/..." required>
                                                        <div class="form-text text-muted">
                                                            <a href="https://docs.google.com/document/d/17ACZ83_COaqVJq0K05V5t3PoHvjqaB-Z/edit?usp=drive_link&ouid=117735864878479729934&rtpof=true&sd=true" target="_blank" class="text-primary fw-semibold">
                                                                <i class="ki-outline ki-file-down fs-6 me-1"></i>
                                                                Lihat Contoh File Pakta Integritas
                                                            </a>
                                                            <br><small class="text-muted">Masukkan link Google Drive yang dapat diakses oleh siapa saja</small>
                                                        </div>
                                                    </div>

                                                    <div class="mb-5">
                                                        <label class="form-label required fw-semibold text-gray-900">Link Google Drive - Scan Asli Surat Izin Belajar</label>
                                                        <input type="url" name="link_surat_izin_belajar" class="form-control form-control-lg" placeholder="https://drive.google.com/..." required>
                                                        <div class="form-text text-muted">
                                                            <a href="https://docs.google.com/document/d/1a5Z5C_MIOpxeCGdV9CjjLDVemENiB2H9/edit?usp=drive_link&ouid=117735864878479729934&rtpof=true&sd=true" target="_blank" class="text-primary fw-semibold">
                                                                <i class="ki-outline ki-file-down fs-6 me-1"></i>
                                                                Lihat Contoh File Surat Izin Belajar
                                                            </a>
                                                            <br><small class="text-muted">Masukkan link Google Drive yang dapat diakses oleh siapa saja</small>
                                                        </div>
                                                    </div>

                                                    <div class="mb-5">
                                                        <label class="form-label required fw-semibold text-gray-900">Link Google Drive - Foto KTP Asli</label>
                                                        <input type="url" name="link_foto_ktp" class="form-control form-control-lg" placeholder="https://drive.google.com/..." required>
                                                        <div class="form-text text-muted">
                                                            <i class="ki-outline ki-information fs-6 me-1"></i>
                                                            Masukkan link Google Drive yang dapat diakses oleh siapa saja
                                                        </div>
                                                    </div>

                                                    <div class="mb-5">
                                                        <label class="form-label required fw-semibold text-gray-900">Link Google Drive - Surat Keterangan Sehat</label>
                                                        <input type="url" name="link_surat_keterangan_sehat" class="form-control form-control-lg" placeholder="https://drive.google.com/..." 
                                                               value="<?= isset($mahasiswa_data) && $mahasiswa_data ? $mahasiswa_data->surat_keterangan_sehat : '' ?>" 
                                                               required>
                                                        <div class="form-text text-muted">
                                                            <i class="ki-outline ki-information fs-6 me-1"></i>
                                                            Masukkan link Google Drive surat keterangan sehat dari dokter yang dapat diakses oleh siapa saja
                                                        </div>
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
                                                        <label class="form-label fw-semibold text-gray-900">Link Google Drive - Scan Asli Surat Penyetaraan Ijazah (Opsional)</label>
                                                        <input type="url" name="link_penyetaraan_ijazah" class="form-control form-control-lg" placeholder="https://drive.google.com/...">
                                                        <div class="form-text text-muted">
                                                            <i class="ki-outline ki-information fs-6 me-1"></i>
                                                            Masukkan link Google Drive jika ada, yang dapat diakses oleh siapa saja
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

<!-- Script bawaan khusus halaman (alamat & prodi tetap dipertahankan) -->
<script src="<?= base_url('assets/js/alamat-handler.js') ?>"></script>
<!-- Script prodi handler yang sudah dimuat melalui controller -->
<?php include APPPATH .'views/front-end/bagan/footer.php'; ?>
