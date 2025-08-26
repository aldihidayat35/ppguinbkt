<?php include APPPATH . 'views/bagan/header.php'; ?>

<!--begin::Main-->
<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
            <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">Import Data Prodi</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="<?= base_url('Dashboard') ?>" class="text-muted text-hover-primary">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Setting</li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">
                            <a href="<?= base_url('admin/prodi') ?>" class="text-muted text-hover-primary">Data Prodi</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Import Data</li>
                    </ul>
                </div>
            </div>
        </div>
        <!--end::Toolbar-->

        <!--begin::Content-->
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <!--begin::Content container-->
            <div id="kt_app_content_container" class="app-container container-xxl">
                <!--begin::Card-->
                <div class="card">
                    <!--begin::Card header-->
                    <div class="card-header">
                        <div class="card-title">
                            <h2>Import Data Prodi dari Excel/CSV</h2>
                        </div>
                        <div class="card-toolbar">
                            <a href="<?= site_url('admin/prodi') ?>" class="btn btn-light">
                                <i class="ki-solid ki-arrow-left fs-2"></i>
                                Kembali
                            </a>
                        </div>
                    </div>
                    <!--end::Card header-->

                    <!--begin::Card body-->
                    <div class="card-body">
                        <!-- Flash Messages -->
                        <?php if ($this->session->flashdata('success')): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?= $this->session->flashdata('success') ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if ($this->session->flashdata('error')): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?= $this->session->flashdata('error') ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <!--begin::Instructions-->
                        <div class="card mb-7">
                            <div class="card-header">
                                <div class="card-title">
                                    <h3>Petunjuk Import</h3>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h5>Format File:</h5>
                                        <ul>
                                            <li>File harus berformat <strong>.csv</strong> atau <strong>.xlsx</strong></li>
                                            <li>Maksimal ukuran file: <strong>5MB</strong></li>
                                            <li>Gunakan template yang disediakan</li>
                                            <li><span class="badge badge-light-info">Info</span> Semua data akan ditambahkan sebagai entri baru, termasuk <strong>Kode Prodi</strong> yang sama</li>
                                        </ul>
                                        
                                        <h5>Urutan Kolom:</h5>
                                        <ol>
                                            <li><strong>Kampus</strong> - Nama kampus</li>
                                            <li><strong>Kode PT</strong> - Kode perguruan tinggi</li>
                                            <li><strong>Program Studi</strong> - Nama program studi</li>
                                            <li><strong>Jenjang</strong> - Jenjang pendidikan (fleksibel: S1, S2, S3, D3, D4, Profesi, Spesialis, dll)</li>
                                            <li><strong>Kode Prodi</strong> - Kode program studi (dapat duplikat)</li>
                                        </ol>
                                        
                                        <div class="alert alert-info d-flex align-items-center mt-4">
                                            <i class="ki-solid ki-information-5 fs-2x text-info me-3"></i>
                                            <div>
                                                <h6 class="mb-1">Mode Import: Semua Data Sebagai Entri Baru</h6>
                                                <small>Sistem akan menambahkan semua data sebagai entri baru. 
                                                Data dengan <strong>Kode Prodi</strong> yang sama akan tetap disimpan sebagai record terpisah.</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h5>Download Template:</h5>
                                        <p>Download template Excel untuk memudahkan proses import data.</p>
                                        <a href="<?= site_url('admin/prodi/download_template') ?>" class="btn btn-success">
                                            <i class="ki-solid ki-file-down fs-2"></i>
                                            Download Template Excel
                                        </a>
                                        
                                        <h5 class="mt-5">Contoh Data:</h5>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-sm">
                                                <thead>
                                                    <tr class="fw-bold text-gray-800">
                                                        <th>Kampus</th>
                                                        <th>Kode PT</th>
                                                        <th>Program Studi</th>
                                                        <th>Jenjang</th>
                                                        <th>Kode Prodi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>UIN Sunan Kalijaga</td>
                                                        <td>001002</td>
                                                        <td>Teknik Informatika</td>
                                                        <td>S1</td>
                                                        <td>55201</td>
                                                    </tr>
                                                    <tr>
                                                        <td>UIN Sunan Kalijaga</td>
                                                        <td>001002</td>
                                                        <td>Pendidikan Profesi Guru</td>
                                                        <td>Profesi</td>
                                                        <td>86301</td>
                                                    </tr>
                                                    <tr>
                                                        <td>UIN Sunan Kalijaga</td>
                                                        <td>001002</td>
                                                        <td>Spesialis Ilmu Kesehatan</td>
                                                        <td>Spesialis</td>
                                                        <td>91201</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--end::Instructions-->

                        <!--begin::Form-->
                        <form id="kt_import_form" class="form" action="<?= site_url('admin/prodi/import_process') ?>" method="post" enctype="multipart/form-data">
                            <div class="card">
                                <div class="card-header">
                                    <div class="card-title">
                                        <h3>Upload File</h3>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <!--begin::Input group-->
                                    <div class="fv-row mb-7">
                                        <label class="required fw-semibold fs-6 mb-2">Pilih File Excel/CSV</label>
                                        <input type="file" name="import_file" class="form-control form-control-solid" 
                                               accept=".csv,.xlsx,.xls" required />
                                        <div class="form-text">Format yang didukung: .csv, .xlsx, .xls (Maksimal 5MB)</div>
                                        <?= form_error('import_file', '<div class="text-danger">', '</div>') ?>
                                    </div>
                                    <!--end::Input group-->

                                    <!--begin::Input group-->
                                    <div class="fv-row mb-7">
                                        <label class="fw-semibold fs-6 mb-2">Mode Import</label>
                                        <div class="alert alert-success d-flex align-items-center mb-5">
                                            <i class="ki-solid ki-information-5 fs-2tx text-success me-4"></i>
                                            <div class="d-flex flex-column">
                                                <h5 class="mb-1">Semua Data Sebagai Entri Baru</h5>
                                                <span>Sistem akan menambahkan semua data sebagai entri baru. Data dengan <strong>kode_prodi</strong> yang sama akan tetap disimpan sebagai record terpisah dengan <strong>id</strong> yang berbeda.</span>
                                            </div>
                                        </div>
                                        <!-- Hidden input untuk mode import -->
                                        <input type="hidden" name="import_mode" value="insert_all">
                                    </div>
                                    <!--end::Input group-->

                                    <!--begin::Actions-->
                                    <div class="text-center pt-15">
                                        <a href="<?= site_url('admin/prodi') ?>" class="btn btn-light me-3">Batal</a>
                                        <button type="submit" class="btn btn-primary" data-kt-import-action="submit">
                                            <span class="indicator-label">
                                                <i class="ki-solid ki-file-up fs-2"></i>
                                                Import Data
                                            </span>
                                            <span class="indicator-progress">Mengimport...
                                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                        </button>
                                    </div>
                                    <!--end::Actions-->
                                </div>
                            </div>
                        </form>
                        <!--end::Form-->
                    </div>
                    <!--end::Card body-->
                </div>
                <!--end::Card-->
            </div>
            <!--end::Content container-->
        </div>
        <!--end::Content-->
    </div>
    <!--end::Content wrapper-->
</div>
<!--end::Main-->

<script>
"use strict";

// Form validation and submit
$(document).ready(function() {
    $('#kt_import_form').on('submit', function(e) {
        const submitButton = document.querySelector('[data-kt-import-action="submit"]');
        
        // Show loading
        submitButton.setAttribute('data-kt-indicator', 'on');
        submitButton.disabled = true;
        
        // Let the form submit normally
        return true;
    });
    
    // File size validation
    $('input[name="import_file"]').on('change', function() {
        const fileInput = this;
        const file = fileInput.files[0];
        
        if (file) {
            const maxSize = 5 * 1024 * 1024; // 5MB
            
            if (file.size > maxSize) {
                Swal.fire({
                    text: "Ukuran file terlalu besar. Maksimal 5MB.",
                    icon: "error",
                    buttonsStyling: false,
                    confirmButtonText: "OK",
                    customClass: {
                        confirmButton: "btn btn-primary",
                    }
                });
                fileInput.value = '';
                return false;
            }
            
            // Check file extension
            const allowedTypes = ['.csv', '.xlsx', '.xls'];
            const fileName = file.name.toLowerCase();
            const isValidType = allowedTypes.some(type => fileName.endsWith(type));
            
            if (!isValidType) {
                Swal.fire({
                    text: "Format file tidak didukung. Gunakan .csv, .xlsx, atau .xls",
                    icon: "error",
                    buttonsStyling: false,
                    confirmButtonText: "OK",
                    customClass: {
                        confirmButton: "btn btn-primary",
                    }
                });
                fileInput.value = '';
                return false;
            }
        }
    });
});
</script>

<?php include APPPATH . 'views/bagan/footer.php'; ?>
