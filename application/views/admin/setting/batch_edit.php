<?php include APPPATH . 'views/bagan/header.php'; ?>

<!--begin::Main-->
<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
            <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">Edit Batch</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="<?= base_url('admin/dashboard') ?>" class="text-muted text-hover-primary">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">
                            <a href="<?= base_url('admin/setting/tahun-batch') ?>" class="text-muted text-hover-primary">Setting Tahun Ajar & Batch</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Edit Batch</li>
                    </ul>
                </div>
            </div>
        </div>
        <!--end::Toolbar-->

        <!--begin::Content-->
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <!--begin::Content container-->
            <div id="kt_app_content_container" class="app-container container-xxl">
                
                <!-- Flash Messages -->
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success d-flex align-items-center p-5 mb-10">
                        <span class="svg-icon svg-icon-2hx svg-icon-success me-4">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path opacity="0.3" d="M20.5543 4.37824L12.1798 2.02473C12.0626 1.99176 11.9376 1.99176 11.8203 2.02473L3.44572 4.37824C3.18118 4.45258 3 4.6807 3 4.93945V13.569C3 14.6914 3.48613 15.8404 4.4407 16.8947C5.39527 17.949 6.56442 18.4351 7.69248 18.4351H16.3075C17.4356 18.4351 18.6047 17.949 19.5593 16.8947C20.5139 15.8404 21 14.6914 21 13.569V4.93945C21 4.6807 20.8188 4.45258 20.5543 4.37824Z" fill="currentColor"/>
                                <path d="M10.5606 11.3042L9.57283 10.3018C9.28174 10.0065 8.80522 10.0065 8.51412 10.3018C8.22897 10.5912 8.22897 11.0559 8.51412 11.3452L10.4182 13.2773C10.8219 13.6747 11.5426 13.6747 11.9463 13.2773L15.8855 9.2737C16.1715 8.98371 16.1715 8.5203 15.8855 8.2303C15.5941 7.93494 15.1156 7.93494 14.8245 8.2303L10.5606 11.3042Z" fill="currentColor"/>
                            </svg>
                        </span>
                        <div class="d-flex flex-column">
                            <h4 class="mb-1 text-success">Berhasil!</h4>
                            <span><?= $this->session->flashdata('success') ?></span>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger d-flex align-items-center p-5 mb-10">
                        <span class="svg-icon svg-icon-2hx svg-icon-danger me-4">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect opacity="0.3" x="2" y="2" width="20" height="20" rx="10" fill="currentColor"/>
                                <rect x="11" y="14" width="7" height="2" rx="1" transform="rotate(-90 11 14)" fill="currentColor"/>
                                <rect x="11" y="17" width="2" height="2" rx="1" transform="rotate(-90 11 17)" fill="currentColor"/>
                            </svg>
                        </span>
                        <div class="d-flex flex-column">
                            <h4 class="mb-1 text-danger">Error!</h4>
                            <span><?= $this->session->flashdata('error') ?></span>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Form Card -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">
                            <h3>Form Edit Batch</h3>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="<?= base_url('admin/setting/batch/update/' . $batch->id) ?>" method="post" class="form">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="fv-row mb-7">
                                        <label class="required fw-semibold fs-6 mb-2">Tahun Ajar</label>
                                        <select name="tahun_ajar_id" class="form-control form-control-solid" required>
                                            <option value="">Pilih Tahun Ajar</option>
                                            <?php foreach ($tahun_ajar_list as $ta): ?>
                                                <option value="<?= $ta->id ?>" <?= set_select('tahun_ajar_id', $ta->id, $ta->id == $batch->tahun_ajar_id) ?>>
                                                    <?= $ta->label ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <div class="form-text text-muted">Pilih tahun ajar untuk batch ini</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="fv-row mb-7">
                                        <label class="required fw-semibold fs-6 mb-2">Nama Batch</label>
                                        <input type="text" name="nama_batch" class="form-control form-control-solid" 
                                               placeholder="Contoh: Batch 1 - Semester Ganjil" value="<?= set_value('nama_batch', $batch->nama_batch) ?>" required />
                                        <div class="form-text text-muted">Nama/deskripsi batch</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="fv-row mb-7">
                                        <div class="form-check form-switch form-check-custom form-check-solid">
                                            <input class="form-check-input" type="checkbox" name="is_active" value="1" 
                                                   <?= set_checkbox('is_active', '1', $batch->is_active) ?> />
                                            <label class="form-check-label fw-semibold fs-6 text-gray-700">
                                                Aktifkan batch ini
                                            </label>
                                        </div>
                                        <div class="form-text text-muted">Centang jika batch ini aktif digunakan</div>
                                    </div>
                                </div>
                            </div>

                            <div class="separator separator-dashed my-10"></div>

                            <div class="d-flex justify-content-end">
                                <a href="<?= base_url('admin/setting/tahun-batch') ?>" class="btn btn-light me-3">
                                    <i class="ki-duotone ki-arrow-left fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    Kembali
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="ki-duotone ki-check fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    Update Batch
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!--end::Content container-->
        </div>
        <!--end::Content-->
    </div>
    <!--end::Content wrapper-->
</div>
<!--end::Main-->

<?php include APPPATH . 'views/bagan/footer.php'; ?>
