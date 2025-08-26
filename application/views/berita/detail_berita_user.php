<!DOCTYPE html>
<!--
Author: Keenthemes
Product Name: MetronicProduct Version: 8.2.9
Purchase: https://1.envato.market/Vm7VRE
Website: http://www.keenthemes.com
Contact: support@keenthemes.com
Follow: www.twitter.com/keenthemes
Dribbble: www.dribbble.com/keenthemes
Like: www.facebook.com/keenthemes
License: For each use you must have a valid license purchased only from above link in order to legally use the theme for your project.
-->
<html lang="en">
<!--begin::Head-->

<head>
    <base href="" />
    <title> Smart PPG - Home</title>
    <meta charset="utf-8" />
    <meta name="description" content="
            Smart PPG adalah sebuah aplikasi berbasis web yang digunakan untuk mengelola data mahasiswa Pendidikan Profesi Guru (PPG) secara lebih efisien. Aplikasi ini memudahkan pendaftaran, pemantauan, dan pengelolaan informasi akademik serta dokumen mahasiswa PPG.
        " />
    <meta name="keywords" content="
    Smart PPG, Pendidikan Profesi Guru, PPG, PPG Daljab, PPG Prajab, Sertifikasi Guru, 
    Manajemen Akademik, Mahasiswa PPG, Admin PPG, Data Mahasiswa, Pengelolaan PPG, 
    Tugas PPG, Evaluasi Mahasiswa, Sistem Informasi Akademik, 
    Upload Dokumen PPG, Verifikasi Dokumen, Pendidikan Online, E-Learning PPG,
    Manajemen Sekolah, Sertifikasi Pendidik, Guru Profesional, 
    Sistem Manajemen Pendidikan, LMS PPG, Pendaftaran PPG, PPG Online, Data Guru
" />

    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="article" />
    <meta property="og:title" content="SMART PPG LPTK UIN Sjech M. Djamil Djambek Bukittinggi " />
    <meta property="og:url" content="https://keenthemes.com/metronic" />
    <meta property="og:site_name" content="Metronic by Keenthemes" />

    <?php
        // Ambil data berita jika ada
        $judul_berita = isset($berita['judul']) ? $berita['judul'] : "Website Blog";
        $deskripsi_berita = isset($berita['isi']) ? substr(strip_tags($berita['isi']), 0, 150) . '...' : "Baca berita terbaru di website kami.";
        $thumbnail_berita = isset($berita['thumbnail']) ? base_url('uploads/' . $berita['thumbnail']) : base_url('assets/default-thumbnail.jpg');
        $url_berita = current_url();
        ?>

    <!-- Meta Tags for SEO -->
    <title><?= $judul_berita; ?></title>
    <meta name="description" content="<?= $deskripsi_berita; ?>">
    <meta name="keywords" content="Berita, Artikel, Blog, Informasi, <?= $judul_berita; ?>">
    <meta name="author" content="Website Blog">
    <meta name="robots" content="index, follow">

    <!-- Open Graph Meta Tags (Facebook, WhatsApp) -->
    <meta property="og:title" content="<?= $judul_berita; ?>">
    <meta property="og:description" content="<?= $deskripsi_berita; ?>">
    <meta property="og:image" content="<?= $thumbnail_berita; ?>">
    <meta property="og:url" content="<?= $url_berita; ?>">
    <meta property="og:type" content="article">

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= $judul_berita; ?>">
    <meta name="twitter:description" content="<?= $deskripsi_berita; ?>">
    <meta name="twitter:image" content="<?= $thumbnail_berita; ?>">
    <meta name="twitter:url" content="<?= $url_berita; ?>">

    <link rel="canonical" href="http://preview.keenthemes.com?page=index" />
    <link rel="shortcut icon" href="<?php echo base_url('')?>uploads/Logo-2.png" />

    <!--begin::Fonts(mandatory for all pages)-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <!--end::Fonts-->
    <!--begin::Vendor Stylesheets(used for this page only)-->
    <link href="<?php echo base_url('assets/plugins/custom/fullcalendar/fullcalendar.bundle.css')?>" rel="stylesheet"
        type="text/css" />
    <link href="<?php echo base_url('assets/plugins/custom/datatables/datatables.bundle.css')?>" rel="stylesheet"
        type="text/css" />
    <!--end::Vendor Stylesheets-->
    <!--begin::Global Stylesheets Bundle(mandatory for all pages)-->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link href="<?php echo base_url('assets/plugins/global/plugins.bundle.css')?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url('assets/css/style.bundle.css')?>" rel="stylesheet" type="text/css" />
    <!--end::Global Stylesheets Bundle-->
    <script>
    // Frame-busting to prevent site from being loaded within a frame without permission (click-jacking)
    if (window.top != window.self) {
        window.top.location.replace(window.self.location.href);
    }
    </script>
</head>
<!--end::Head-->
<!--begin::Body-->

<body id="kt_body" data-bs-spy="scroll" data-bs-target="#kt_landing_menu" class="bg-body position-relative ">
    <!--begin::Theme mode setup on page load-->
    <script>
    var defaultThemeMode = "light";
    var themeMode;
    if (document.documentElement) {
        if (document.documentElement.hasAttribute("data-bs-theme-mode")) {
            themeMode = document.documentElement.getAttribute("data-bs-theme-mode");
        } else {
            if (localStorage.getItem("data-bs-theme") !== null) {
                themeMode = localStorage.getItem("data-bs-theme");
            } else {
                themeMode = defaultThemeMode;
            }
        }
        if (themeMode === "system") {
            themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
        }
        document.documentElement.setAttribute("data-bs-theme", themeMode);
    }
    </script>


    <!--end::Theme mode setup on page load-->
    <script>
    // Cek apakah ada flashdata error
    <?php if ($this->session->flashdata('error')): ?>
    Swal.fire({
        icon: 'error',
        title: 'Gagal',
        text: '<?= $this->session->flashdata('error') ?>',
        confirmButtonColor: '#d33'
    });
    <?php endif; ?>

    // Cek apakah ada flashdata success
    <?php if ($this->session->flashdata('success')): ?>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '<?= $this->session->flashdata('success') ?>',
        confirmButtonColor: '#3085d6'
    });
    <?php endif; ?>
    </script>

    <!--begin::Root-->
    <div class="d-flex flex-column flex-root" id="kt_app_root">
        <!--begin::Header Section-->
        <div class="mb-0" id="home">


<!--begin::Wrapper-->
<div class="bgi-no-repeat bgi-size-contain bgi-position-x-center bgi-position-y-bottom landing-dark-bg"
    style="background-image: url(<?= base_url('assets/media/svg/illustrations/landing.svg') ?>)">
    <!--begin::Header-->
    <div class="landing-header" data-kt-sticky="true" data-kt-sticky-name="landing-header"
        data-kt-sticky-offset="{default: '100px', lg: '200px'}">
        <!--begin::Container-->
        <div class="container">
            <!--begin::Wrapper-->
            <div class="d-flex align-items-center justify-content-between">
                <!--begin::Logo-->
                <div class="d-flex align-items-center flex-equal">
                    <button class="btn btn-icon btn-active-color-primary me-3 d-flex d-lg-none" id="kt_landing_menu_toggle">
                        <i class="ki-outline ki-abstract-14 fs-2hx"></i>
                    </button>
                    <a href="<?= site_url('welcome') ?>">
                        <img alt="Logo" src="<?= base_url('uploads/Logo-2.png') ?>" class="logo-default h-30px h-lg-30px" />
                        <img alt="Logo" src="<?= base_url('uploads/Logo-2.png') ?>" class="logo-sticky h-25px h-lg-25px" />
                    </a>
                </div>
                <!--end::Logo-->

                <!--begin::Menu wrapper-->
                <div class="d-lg-block" id="kt_header_nav_wrapper">
                    <div class="d-lg-block p-5 p-lg-0" data-kt-drawer="true" data-kt-drawer-name="landing-menu"
                        data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true"
                        data-kt-drawer-width="200px" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_landing_menu_toggle"
                        data-kt-swapper="true" data-kt-swapper-mode="prepend"
                        data-kt-swapper-parent="{default: '#kt_body', lg: '#kt_header_nav_wrapper'}">
                        <div class="menu menu-column flex-nowrap menu-rounded menu-lg-row menu-title-gray-600 menu-state-title-primary nav nav-flush fs-5 fw-semibold"
                            id="kt_landing_menu">
                            <!-- Menu dapat ditambahkan di sini -->
                        </div>
                    </div>
                </div>
                <!--end::Menu wrapper-->

                <!--begin::Toolbar-->
                <div class="flex-equal text-end ms-1">
                    <?php if (!$this->session->userdata('user_id')): ?>
                        <!-- Tombol Login jika belum login -->
                        <a href="<?= site_url('MahasiswaAuth/login') ?>" class="btn btn-success">Login</a>
                    <?php else: ?>
                        <!-- Tampilkan nama & foto dengan dropdown jika sudah login -->
                        <div class="dropdown">
                            <button class="btn btn-light btn-sm dropdown-toggle" type="button" id="userDropdown"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="<?= base_url('uploads/'.$this->session->userdata('photo')) ?>"
                                    class="rounded-circle" width="30" height="30">
                                <?= $this->session->userdata('nama') ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li>
                                    <a class="dropdown-item" href="<?= site_url('tugas/semua_tugas') ?>">Data Saya</a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-danger" href="<?= site_url('MahasiswaAuth/logout') ?>">Logout</a>
                                </li>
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

    <!--begin::Curve bottom-->
    <div class="landing-curve landing-dark-color mb-10 mb-lg-20">
        <svg viewBox="15 12 1470 48" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 11C3.93573 11.3356 7.85984 11.6689 11.7725 12H1488.16C1492.1 11.6689 1496.04 11.3356 1500 11V12H1488.16C913.668 60.3476 586.282 60.6117 11.7725 12H0V11Z"
                fill="currentColor"></path>
        </svg>
    </div>
    <!--end::Curve bottom-->
</div>
<!--end::Wrapper-->

<!--begin::Main-->
<div class="container">
    <div class="row g-5">
        <!--begin::Main Content-->
        <div class="col-lg-8">
            <div class="card p-4 shadow-sm">
                <!--begin::Post content-->
                <div class="mb-4">
                    <div class="d-flex flex-wrap mb-3">
                        <div class="me-3">
                            <i class="ki-outline ki-element-11 text-primary fs-5 me-1"></i>
                            <span class="fw-bold text-gray-500">
                                <?= date('d F Y', strtotime($berita['created_at'])); ?>
                            </span>
                        </div>
                        <div>
                            <i class="ki-outline ki-briefcase text-primary fs-5 me-1"></i>
                            <span class="fw-bold text-gray-500"><?= $berita['kategori']; ?></span>
                        </div>
                    </div>
                    <h1 class="text-gray-900 text-hover-primary fw-bold"><?= $berita['judul']; ?></h1>
                </div>

                <!--begin::Thumbnail-->
                <div class="card-rounded min-h-350px mb-4" style="background-image:url('<?= base_url('uploads/'.$berita['thumbnail']); ?>'); background-size:cover; background-position:center;"></div>
                <!--end::Thumbnail-->

                <!--begin::Description-->
                <div class="fs-6 fw-semibold text-gray-700">
                    <div id="editor-container" class="border rounded p-3">        <?= htmlspecialchars_decode($berita['isi']); ?>
</div>
                </div>
                <!--end::Description-->

                <?php if (!empty($berita['lampiran'])): ?>
                    <h4 class="mt-4">Lampiran:</h4>
                    <a href="<?= base_url('uploads/'.$berita['lampiran']); ?>" class="btn btn-success" download>Download Lampiran</a>
                <?php endif; ?>

                <a href="<?= base_url('welcome'); ?>" class="btn btn-secondary mt-4">Kembali</a>
            </div>
        </div>
        <!--end::Main Content-->

        <!--begin::Sidebar-->
        <div class="col-lg-4">
            <div class="card p-4 shadow-sm">
                <h4 class="text-gray-900 mb-3">Recent Posts</h4>
                <?php foreach ($recent_posts as $post): ?>
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0">
                            <div class="symbol symbol-60px rounded"
                                style="background-image: url('<?= base_url('uploads/'.$post['thumbnail']); ?>'); background-size: cover; background-position: center;">
                            </div>
                        </div>
                        <div class="ms-3">
                            <a href="<?= base_url('berita/detail/'.$post['id']); ?>" class="text-gray-900 fw-bold text-hover-primary d-block">
                                <?= substr(strip_tags($post['judul']), 0, 50); ?>...
                            </a>
                            <span class="text-gray-600 fw-semibold fs-7">
                                <?= substr(strip_tags($post['isi']), 0, 50); ?>...
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <!--end::Sidebar-->
    </div>
</div>
     <!--end::Content wrapper-->
    </div>
</div>
<!--end::Main-->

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
<?php include APPPATH .'views/front-end/bagan/footer.php'; ?>
