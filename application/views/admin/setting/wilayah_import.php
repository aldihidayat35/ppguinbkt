<?php include APPPATH . 'views/bagan/header.php'; ?>

<!--begin::Main-->
<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
            <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">Import Data Wilayah</h1>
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
                            <a href="<?= base_url('admin/wilayah') ?>" class="text-muted text-hover-primary">Data Wilayah</a>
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
                            <h2>Import Data Wilayah dari Excel/CSV</h2>
                        </div>
                        <div class="card-toolbar">
                            <a href="<?= site_url('admin/wilayah') ?>" class="btn btn-light">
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
                                        </ul>
                                        
                                        <h5 class="mt-5">Urutan Kolom:</h5>
                                        <ol>
                                            <li><strong>ID Kecamatan</strong> - Kode unik kecamatan</li>
                                            <li><strong>Provinsi</strong> - Nama provinsi</li>
                                            <li><strong>Kabupaten</strong> - Nama kabupaten/kota</li>
                                            <li><strong>Kecamatan</strong> - Nama kecamatan</li>
                                        </ol>
                                    </div>
                                    <div class="col-md-6">
                                        <h5>Download Template:</h5>
                                        <p>Download template Excel untuk memudahkan proses import data.</p>
                                        <a href="<?= site_url('admin/wilayah/download_template') ?>" class="btn btn-success">
                                            <i class="ki-solid ki-file-down fs-2"></i>
                                            Download Template Excel
                                        </a>
                                        
                                        <h5 class="mt-5">Contoh Data:</h5>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-sm">
                                                <thead>
                                                    <tr class="fw-bold text-gray-800">
                                                        <th>ID Kecamatan</th>
                                                        <th>Provinsi</th>
                                                        <th>Kabupaten</th>
                                                        <th>Kecamatan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>340101</td>
                                                        <td>DI Yogyakarta</td>
                                                        <td>Kota Yogyakarta</td>
                                                        <td>Gondokusuman</td>
                                                    </tr>
                                                    <tr>
                                                        <td>340102</td>
                                                        <td>DI Yogyakarta</td>
                                                        <td>Kota Yogyakarta</td>
                                                        <td>Jetis</td>
                                                    </tr>
                                                    <tr>
                                                        <td>340201</td>
                                                        <td>DI Yogyakarta</td>
                                                        <td>Bantul</td>
                                                        <td>Bantul</td>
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
                        <form id="kt_import_form" class="form" action="<?= site_url('admin/wilayah/import_process') ?>" method="post" enctype="multipart/form-data">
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
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="import_mode" value="insert" id="mode_insert" checked>
                                                    <label class="form-check-label" for="mode_insert">
                                                        <strong>Insert Only</strong>
                                                        <div class="text-muted">Hanya menambah data baru, skip jika sudah ada</div>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="import_mode" value="update" id="mode_update">
                                                    <label class="form-check-label" for="mode_update">
                                                        <strong>Insert & Update</strong>
                                                        <div class="text-muted">Tambah data baru dan update yang sudah ada</div>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--end::Input group-->

                                    <!--begin::Actions-->
                                    <div class="text-center pt-15">
                                        <a href="<?= site_url('admin/wilayah') ?>" class="btn btn-light me-3">Batal</a>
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
