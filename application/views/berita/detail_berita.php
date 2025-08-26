<?php include APPPATH . 'views/bagan/header.php'; ?>

<!--begin::Main-->
<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Content-->
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <!--begin::Content container-->
            <div id="kt_app_content_container" class="app-container container-fluid">
                <!--begin::Post card-->
                <div class="card">
                    <!--begin::Body-->
                    <div class="card-body p-lg-20 pb-lg-0">
                        <!--begin::Layout-->
                        <div class="d-flex flex-column flex-xl-row">
                            <!--begin::Content-->
                            <div class="flex-lg-row-fluid me-xl-15">
                                <!--begin::Post content-->
                                <div class="mb-17">
                                    <!--begin::Wrapper-->
                                    <div class="mb-8">
                                        <!--begin::Info-->
                                        <div class="d-flex flex-wrap mb-6">
                                            <!--begin::Item-->
                                            <div class="me-9 my-1">
                                                <i class="ki-outline ki-element-11 text-primary fs-2 me-1"></i>
                                                <span class="fw-bold text-gray-500"><?= date('d F Y', strtotime($berita['created_at'])); ?></span>
                                            </div>
                                            <!--end::Item-->
                                            <!--begin::Item-->
                                            <div class="me-9 my-1">
                                                <i class="ki-outline ki-briefcase text-primary fs-2 me-1"></i>
                                                <span class="fw-bold text-gray-500"><?= $berita['kategori']; ?></span>
                                            </div>
                                            <!--end::Item-->
                                        </div>
                                        <!--end::Info-->

                                        <!--begin::Title-->
                                        <h1 class="text-gray-900 text-hover-primary fs-1 fw-bold"><?= $berita['judul']; ?></h1>
                                        <!--end::Title-->

                                        <!--begin::Container-->
                                        <div class="overlay mt-8">
                                            <!--begin::Image-->
                                            <div class="bgi-no-repeat bgi-position-center bgi-size-cover card-rounded min-h-550px"
                                                 style="background-image:url('<?= base_url('uploads/' . $berita['thumbnail']); ?>')">
                                            </div>
                                            <!--end::Image-->
                                        </div>
                                        <!--end::Container-->
                                    </div>
                                    <!--end::Wrapper-->

                                    <!--begin::Description-->
                                 <div class="fs-5 fw-semibold text-gray-600">
    <div id="editor-container" class="border rounded p-3">
        <?= htmlspecialchars_decode($berita['isi']); ?>
    </div>
</div>

                                    <!--end::Description-->

                                    <!--begin::Lampiran-->
                                    <?php if (!empty($berita['lampiran'])): ?>
                                        <h4 class="mt-5">Lampiran:</h4>
                                        <a href="<?= base_url('uploads/' . $berita['lampiran']); ?>" 
                                           class="btn btn-success" download>Download Lampiran</a>
                                        <?php
                                        $file_ext = pathinfo($berita['lampiran'], PATHINFO_EXTENSION);
                                        if (in_array($file_ext, ['jpg', 'jpeg', 'png'])):
                                        ?>
                                            <div class="mt-3">
                                                <img src="<?= base_url('uploads/' . $berita['lampiran']); ?>" 
                                                     alt="Lampiran" class="img-fluid rounded shadow-sm">
                                            </div>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                    <!--end::Lampiran-->

                                    <a href="<?= base_url('berita'); ?>" class="btn btn-secondary mt-4">Kembali</a>
                                </div>
                                <!--end::Post content-->
                            </div>
                            <!--end::Content-->
                        </div>
                        <!--end::Layout-->
                    </div>
                    <!--end::Body-->
                </div>
                <!--end::Post card-->
            </div>
            <!--end::Content container-->
        </div>
        <!--end::Content-->
    </div>
    <!--end::Content wrapper-->
</div>
<!--end::Main-->

<?php include APPPATH . 'views/bagan/footer.php'; ?>

<!-- Tambahkan Quill -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
<script>
    var quill = new Quill('#editor-container', {
        theme: 'snow',
        readOnly: true,
        modules: {
            toolbar: false
        }
    });
</script>
