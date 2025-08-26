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
    
    <!--begin::Page Custom Styles-->
    <?php if(isset($custom_styles) && !empty($custom_styles)): ?>
        <?php foreach($custom_styles as $style): ?>
            <link href="<?php echo base_url($style); ?>" rel="stylesheet" type="text/css" />
        <?php endforeach; ?>
    <?php endif; ?>
    
    <?php if(isset($inline_styles) && !empty($inline_styles)): ?>
        <style>
            <?php echo $inline_styles; ?>
        </style>
    <?php endif; ?>
    <!--end::Page Custom Styles-->
    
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
