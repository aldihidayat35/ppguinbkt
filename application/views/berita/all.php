<?php include APPPATH .'views/front-end/bagan/header.php'; ?>
<!--begin::Wrapper-->
<div class="bgi-no-repeat bgi-size-contain bgi-position-x-center bgi-position-y-bottom landing-dark-bg"
    style="background-image: url( <?= base_url('assets/media/svg/illustrations/landing.svg') ?>)">
    <!--begin::Header-->
    <div class="landing-header " data-kt-sticky="true" data-kt-sticky-name="landing-header"
        data-kt-sticky-offset="{default: '100px', lg: '200px'}">
        <!--begin::Container-->
        <div class="container">
            <!--begin::Wrapper-->
            <div class="d-flex align-items-center justify-content-between">
                <!--begin::Logo-->
                <div class="d-flex align-items-center flex-equal">
                    <button class="btn btn-icon btn-active-color-primary me-3 d-flex d-lg-none"
                        id="kt_landing_menu_toggle">
                        <i class="ki-outline ki-abstract-14 fs-2hx"></i>
                    </button>
                    <a href="<?= site_url('welcome') ?>">
                        <img alt="Logo" src="<?php echo base_url('')?>uploads/Logo-2.png"
                            class="logo-default h-30px h-lg-30px" />
                        <img alt="Logo" src="<?php echo base_url('')?>uploads/Logo-2.png"
                            class="logo-sticky h-25px h-lg-25px" />
                    </a>
                </div>
                <!--end::Logo-->


                <!--begin::Menu wrapper-->
                <div class="d-lg-block" id="kt_header_nav_wrapper">
                    <div class="d-lg-block p-5 p-lg-0" data-kt-drawer="true" data-kt-drawer-name="landing-menu"
                        data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true"
                        data-kt-drawer-width="200px" data-kt-drawer-direction="start"
                        data-kt-drawer-toggle="#kt_landing_menu_toggle" data-kt-swapper="true"
                        data-kt-swapper-mode="prepend"
                        data-kt-swapper-parent="{default: '#kt_body', lg: '#kt_header_nav_wrapper'}">
                        <div class="menu menu-column flex-nowrap menu-rounded menu-lg-row menu-title-gray-600 menu-state-title-primary nav nav-flush fs-5 fw-semibold"
                            id="kt_landing_menu">
                            <!-- <div class="menu-item"><a class="menu-link nav-link active py-3 px-4 px-xxl-6"
                                    href="<?= site_url('welcome'); ?>">Home</a></div>
                            <?php if ($this->session->userdata('role') == 'mahasiswa'): ?>
                            <div class="menu-item"><a class="menu-link nav-link active py-3 px-4 px-xxl-6"
                                    href="<?= site_url('tugas/semua_tugas'); ?>">Data</a></div>
                            <?php endif; ?> -->

                        </div>
                    </div>
                </div>
                <!--end::Menu wrapper-->


                <!--begin::Toolbar-->
                <div class="flex-equal text-end ms-1">
                    <?php if (!$this->session->userdata('user_id')): ?>
                    <!-- Jika belum login, tampilkan tombol Login -->
                    <a href="<?= site_url('MahasiswaAuth/login') ?>" class="btn btn-success">Login</a>
                    <?php else: ?>
                    <!-- Jika sudah login, tampilkan nama & foto dengan dropdown -->
                    <div class="dropdown">
                        <button class="btn btn-light btn-sm dropdown-toggle" type="button" id="userDropdown"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="<?= base_url('uploads/'.$this->session->userdata('photo')) ?>"
                                class="rounded-circle" width="30" height="30">
                            <?= $this->session->userdata('nama') ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">

                            <li><a class="dropdown-item" href="<?= site_url('tugas/semua_tugas') ?>">Data
                                    Saya</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item text-danger"
                                    href="<?= site_url('MahasiswaAuth/logout') ?>">Logout</a></li>
                        </ul>
                    </div>
                    <?php endif; ?>
                </div>
                <!--end::Toolbar-->

            </div>
            <!--end::Wrapper-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Header-->

    <!-- ========================================================== -->

</div>


<!--end::Wrapper-->
<!--begin::Curve bottom-->
<div class="landing-curve landing-dark-color mb-10 mb-lg-20">
    <svg viewBox="15 12 1470 48" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path
            d="M0 11C3.93573 11.3356 7.85984 11.6689 11.7725 12H1488.16C1492.1 11.6689 1496.04 11.3356 1500 11V12H1488.16C913.668 60.3476 586.282 60.6117 11.7725 12H0V11Z"
            fill="currentColor"></path>
    </svg>
</div>
<!--end::Curve bottom-->
</div>
<!--end::Header Section-->

<!--begin::Section Semua Berita-->
<div class="container mt-4 mb-20">

    <div class="d-flex justify-content-between">
        <h1 class="text-gray-900">Berita Terbaru</h1>


        <a href="<?= base_url('welcome'); ?>" class="fw-bold mt-4">
            < Kembali</a>



    </div>
    <div class="separator separator-dashed mb-4"></div>

    <div id="berita-container" class="row g-4">
        <?php foreach ($berita as $row): ?>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <img src="<?= base_url('uploads/' . $row->thumbnail) ?>" class="card-img-top img-fluid"
                    alt="<?= $row->judul ?>" style="max-height: 200px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title"><?= $row->judul ?></h5>
                    <p class="card-text text-muted"><?= date('d M Y', strtotime($row->created_at)) ?></p>
                    <a href="<?= base_url('berita/detail_user/' . $row->id) ?>" class="btn btn-primary">Baca
                        Selengkapnya</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

</div>
<!--end::Section Semua Berita-->





<?php include APPPATH .'views/front-end/bagan/footer.php'; ?>