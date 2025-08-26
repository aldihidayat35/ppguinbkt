<?php include APPPATH . 'views/bagan/header.php'; ?>

<!--begin::Main-->
<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
            <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">Edit Data Wilayah</h1>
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
                        <li class="breadcrumb-item text-muted">Edit Data</li>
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
                            <h2>Form Edit Data Wilayah</h2>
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

                        <!--begin::Form-->
                        <form id="kt_wilayah_form" class="form" action="<?= site_url('admin/wilayah/update/' . $wilayah->id) ?>" method="post">
                            <div class="row">
                                <div class="col-md-6">
                                    <!--begin::Input group-->
                                    <div class="fv-row mb-7">
                                        <label class="required fw-semibold fs-6 mb-2">ID Kecamatan</label>
                                        <input type="text" name="id_kecamatan" class="form-control form-control-solid mb-3 mb-lg-0" 
                                               placeholder="Masukkan ID Kecamatan" value="<?= set_value('id_kecamatan', $wilayah->id_kecamatan) ?>" required />
                                        <?= form_error('id_kecamatan', '<div class="text-danger">', '</div>') ?>
                                    </div>
                                    <!--end::Input group-->

                                    <!--begin::Input group-->
                                    <div class="fv-row mb-7">
                                        <label class="required fw-semibold fs-6 mb-2">Provinsi</label>
                                        <input type="text" name="provinsi" class="form-control form-control-solid mb-3 mb-lg-0" 
                                               placeholder="Masukkan nama provinsi" value="<?= set_value('provinsi', $wilayah->provinsi) ?>" required />
                                        <?= form_error('provinsi', '<div class="text-danger">', '</div>') ?>
                                    </div>
                                    <!--end::Input group-->
                                </div>

                                <div class="col-md-6">
                                    <!--begin::Input group-->
                                    <div class="fv-row mb-7">
                                        <label class="required fw-semibold fs-6 mb-2">Kabupaten</label>
                                        <input type="text" name="kabupaten" class="form-control form-control-solid mb-3 mb-lg-0" 
                                               placeholder="Masukkan nama kabupaten" value="<?= set_value('kabupaten', $wilayah->kabupaten) ?>" required />
                                        <?= form_error('kabupaten', '<div class="text-danger">', '</div>') ?>
                                    </div>
                                    <!--end::Input group-->

                                    <!--begin::Input group-->
                                    <div class="fv-row mb-7">
                                        <label class="required fw-semibold fs-6 mb-2">Kecamatan</label>
                                        <input type="text" name="kecamatan" class="form-control form-control-solid mb-3 mb-lg-0" 
                                               placeholder="Masukkan nama kecamatan" value="<?= set_value('kecamatan', $wilayah->kecamatan) ?>" required />
                                        <?= form_error('kecamatan', '<div class="text-danger">', '</div>') ?>
                                    </div>
                                    <!--end::Input group-->
                                </div>
                            </div>

                            <!--begin::Actions-->
                            <div class="text-center pt-15">
                                <a href="<?= site_url('admin/wilayah') ?>" class="btn btn-light me-3">Batal</a>
                                <button type="submit" class="btn btn-primary" data-kt-wilayah-action="submit">
                                    <span class="indicator-label">Update</span>
                                    <span class="indicator-progress">Menyimpan...
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                </button>
                            </div>
                            <!--end::Actions-->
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
    $('#kt_wilayah_form').on('submit', function(e) {
        const submitButton = document.querySelector('[data-kt-wilayah-action="submit"]');
        
        // Show loading
        submitButton.setAttribute('data-kt-indicator', 'on');
        submitButton.disabled = true;
        
        // Let the form submit normally - no AJAX needed
        return true;
    });
});
</script>

<?php include APPPATH . 'views/bagan/footer.php'; ?>
