<!DOCTYPE html>


<html lang="en">
<!--begin::Head-->

<head>
    <base href="<?= base_url(); ?>" />
    <title> Smart PPG </title>
    <meta charset="utf-8" />
    <meta name="description"
        content="The most advanced Bootstrap 5 Admin Theme with 40 unique prebuilt layouts on Themeforest trusted by 100,000 beginners and professionals. Multi-demo, Dark Mode, RTL support and complete React, Angular, Vue, Asp.Net Core, Rails, Spring, Blazor, Django, Express.js, Node.js, Flask, Symfony & Laravel versions. Grab your copy now and get life-time updates for free." />
    <meta name="keywords"
        content="metronic, bootstrap, bootstrap 5, angular, VueJs, React, Asp.Net Core, Rails, Spring, Blazor, Django, Express.js, Node.js, Flask, Symfony & Laravel starter kits, admin themes, web design, figma, web development, free templates, free admin themes, bootstrap theme, bootstrap template, bootstrap dashboard, bootstrap dak mode, bootstrap button, bootstrap datepicker, bootstrap timepicker, fullcalendar, datatables, flaticon" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="article" />
    <meta property="og:title" content="Metronic - The World's #1 Selling Bootstrap Admin Template by KeenThemes" />
    <meta property="og:url" content="https://keenthemes.com/metronic" />
    <meta property="og:site_name" content="Metronic by Keenthemes" />
    <link rel="canonical" href="https://preview.keenthemes.com/metronic8" />
    <link rel="shortcut icon" href="<?php echo base_url('')?>uploads/Logo-2.png" />
    <!--begin::Fonts (mandatory for all pages)-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <!--end::Fonts-->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!--begin::Global Stylesheets Bundle (mandatory for all pages)-->
    <link href="<?= base_url('assets/plugins/global/plugins.bundle.css'); ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/style.bundle.css'); ?>" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!--end::Global Stylesheets Bundle-->


    <script>
    // Frame-busting to prevent site from being loaded within a frame without permission (click-jacking)
    if (window.top != window.self) {
        window.top.location.replace(window.self.location.href);
    }
    </script>
</head>


<style>
.file-icon {
    font-size: 80px;
    color: #007bff;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100px;
}

.delete-btn {
    position: absolute;
    top: 5px;
    right: 10px;
    cursor: pointer;
    font-size: 20px;
    color: red;
    background: white;
    border-radius: 50%;
    padding: 2px 6px;
}

.delete-btn:hover {
    color: darkred;
}
</style>
<!--end::Head-->


<!--begin::Body-->

<body id="kt_body" class="app-blank">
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
    <!--begin::Root-->
    <div class="d-flex flex-column flex-root" id="kt_app_root">

        <!--begin::Authentication - Multi-steps-->
        <div class="d-flex flex-column flex-lg-row flex-column-fluid stepper stepper-pills stepper-column stepper-multistep"
            id="kt_create_account_stepper">
            <!--begin::Aside-->
            <div class="d-flex flex-column flex-lg-row-auto w-lg-350px w-xl-500px">
                <div class="d-flex flex-column position-lg-fixed top-0 bottom-0 w-lg-350px w-xl-500px scroll-y bgi-size-cover bgi-position-center"
                    style="background-image: url(<?= base_url('uploads/bg2.avif')?>)">
                    <!--begin::Header-->
                    <div class="d-flex flex-center py-10 py-lg-20 mt-lg-20">
                        <!--begin::Logo-->
                        <a href="index.html">
                            <img alt="Logo" src="<?= base_url('uploads/Logo-1.png')?>" class="h-100px" />
                        </a>
                        <!--end::Logo-->
                    </div>
                    <!--end::Header-->
                    <!--begin::Body-->
                    <div class="d-flex flex-row-fluid justify-content-center p-10">
                        <!--begin::Nav-->
                        <div class="stepper-nav">

                            <?php
                            $steps = [
                                1 => ["title" => "Pelaksanaan Tugas Mengajar", "desc" => "Tambah tugas mengajar"],
                                2 => ["title" => "Perangkat Pembelajaran", "desc" => "Tambah perangkat pembelajaran"],
                                3 => ["title" => "Peningkatan Kompetensi", "desc" => "Tingkatkan kompetensi"],
                                4 => ["title" => "Administrasi Kelas", "desc" => "Kelola administrasi kelas"],
                                5 => ["title" => "Karya Inovasi", "desc" => "Buat inovasi pembelajaran"]
                            ];
                            ?>

                            <?php foreach ($steps as $index => $data): ?>
                            <!--begin::Step <?= $index ?>-->
                            <div class="stepper-item <?= ($step == $index) ? 'current' : (($step > $index) ? 'completed' : '') ?>"
                                data-kt-stepper-element="nav">
                                <!--begin::Wrapper-->
                                <div class="stepper-wrapper">
                                    <!--begin::Icon-->
                                    <div class="stepper-icon rounded-3">
                                        <i class="ki-outline ki-check fs-2 stepper-check"></i>
                                        <span class="stepper-number"><?= $index ?></span>
                                    </div>
                                    <!--end::Icon-->
                                    <!--begin::Label-->
                                    <div class="stepper-label">
                                        <h3 class="stepper-title fs-2"><?= $data['title'] ?></h3>
                                        <div class="stepper-desc fw-normal"><?= $data['desc'] ?></div>
                                    </div>
                                    <!--end::Label-->
                                </div>
                                <!--end::Wrapper-->
                                <?php if ($index < count($steps)): ?>
                                <!--begin::Line-->
                                <div class="stepper-line h-40px"></div>
                                <!--end::Line-->
                                <?php endif; ?>
                            </div>
                            <!--end::Step <?= $index ?>-->
                            <?php endforeach; ?>


                        </div>
                        <!--end::Nav-->
                    </div>
                    <!--end::Body-->

                    <div class="d-flex flex-center py-10 py-lg-20 mt-lg-20">
                        <!--begin::Logo-->
                        <a href="<?= base_url('welcome') ?>" class="btn btn-lg btn-primary">
                           <i class="ki-outline ki-arrow-left fs-4 ms-1"></i> Home 
                        </a>
                        <!--end::Logo-->
                    </div>

                </div>
            </div>
            <!--begin::Aside-->



            <!--begin::Body-->
            <div class="d-flex flex-column flex-lg-row-fluid py-10">
                <!--begin::Content-->
                <div class="d-flex flex-center flex-column flex-column-fluid">
                    <!--begin::Wrapper-->
                    <div class="w-lg-550px w-xl-800px p-10 p-lg-15 mx-auto">
                        <!--begin::Form-->
                        <div class="current" data-kt-stepper-element="content">
                            <!--begin::Wrapper-->
                            <div class="w-100">
                                <h2 class="fw-bold d-flex align-items-center text-gray-900">
                                    <?php
                                        $titles = [
                                            1 => "Pelaksanaan Tugas Mengajar",
                                            2 => "Perangkat Pembelajaran",
                                            3 => "Peningkatan Kompetensi Bidang Studi",
                                            4 => "Kegiatan Administrasi Kelas di Sekolah",
                                            5 => "Peningkatan Keterampilan Guru dalam Karya Inovasi Pembelajaran"
                                        ];
                                        echo $titles[$step];
                                    ?>
                                </h2>
                                <div class="alert alert-info border border-primary shadow-sm rounded p-3 mt-3">
                                    <h5 class="fw-bold text-primary">
                                        <i class="fas fa-info-circle me-2"></i> Informasi  <?= $step; ?>
                                    </h5>
                                    <p class="mb-0">
                                        <?php
            $ket = [
                1 => "Guru harus mengumpulkan SK/ST mengajar selama 6 tahun terakhir. Jika SK/ST diterbitkan setiap semester, maka total dokumen yang dikumpulkan adalah 12 SK/ST. Setiap satu SK/ST setara dengan 0,5 sks. Untuk kelengkapan administrasi, setiap satu semester dibuat dalam satu file yang berisi SK/ST mengajar dan dikumpulkan dalam format PDF.<strong> Lalu Upload di google drive ,dan sertakan link Drive nya di bawah sini ! </strong> ",
                2 => "Dokumen perangkat pembelajaran harus mencakup 12 semester dan terdiri dari RPP, materi ajar, LKPD, alat peraga/media pembelajaran, serta instrumen penilaian. Setiap semester harus mencakup seluruh Kompetensi Dasar (KD) atau pertemuan. Satu perangkat pembelajaran bernilai 0,5 sks. Semua dokumen perangkat pembelajaran dari satu semester harus dikumpulkan dalam satu file dalam format PDF <strong> Lalu Upload di google drive ,dan sertakan link Drive nya di bawah sini ! </strong>",
                3 => "Guru diwajibkan mengumpulkan dokumen peningkatan kompetensi bidang studi selama 12 semester, berupa sertifikat, piagam, atau surat keterangan dari kegiatan ilmiah seperti KKG, MGMP, atau forum sejenis. Setiap semester minimal harus memiliki 10 JP, yang merupakan akumulasi dari seluruh kegiatan peningkatan kompetensi dalam satu semester, dengan nilai 10 JP setara dengan 0,5 sks. Semua dokumen dari satu semester harus disatukan dalam satu file dalam format PDF.<strong> Lalu Upload di google drive ,dan sertakan link Drive nya di bawah sini ! </strong>",
                4 => "Administrasi kelas meliputi administrasi pembelajaran, administrasi nilai, administrasi peserta didik, dan administrasi kegiatan ekstrakurikuler. Surat keterangan dari Kepala Madrasah harus mencakup 12 semester, dengan setiap semester memiliki satu surat keterangan. Satu surat keterangan bernilai 0,25 sks. Seluruh dokumen administrasi dari satu semester harus dibuat dalam satu file dan dikumpulkan dalam format PDF.<strong> Lalu Upload di google drive ,dan sertakan link Drive nya di bawah sini ! </strong>",
                5 => "Setiap guru wajib membuat karya inovasi pembelajaran selama 12 semester, yang dapat berupa modul, pedoman praktikum, Penelitian Tindakan Kelas (PTK), atau video pembelajaran. Surat keterangan dari kepala madrasah/sekolah harus diterbitkan setiap semester dan dilampiri dengan bukti karya inovasi. Setiap karya inovasi bernilai 0,25 sks. Semua dokumen dari satu semester harus dibuat dalam satu file yang mencakup surat keterangan dan bukti karya inovasi dalam format PDF.<strong> Lalu Upload di google drive ,dan sertakan link Drive nya di bawah sini ! </strong>"
            ];
            echo $ket[$step] ?? "Informasi tidak tersedia.";
        ?>
                                    </p>
                                </div>



                                <div class="card-body">
                                    <form action="<?= base_url('tugas/tambah') ?>" method="post">
                                        <input type="hidden" name="step" value="<?= $step ?>">
                                        <div class="row g-3 align-items-end">
                                            <!-- Link Google Drive (Lebar 6 Kolom) -->
                                            <div class="col-md-6">
                                                <label for="link" class="form-label fw-bold">Link Google Drive</label>
                                                <input type="url" class="form-control" id="link" name="link"
                                                    placeholder="Masukkan link Google Drive" required>
                                            </div>
                                            <!-- Tahun Ajaran (Lebar 2 Kolom) -->
                                            <div class="col-md-2">
                                                <label for="tahun_ajar" class="form-label fw-bold">Tahun Ajaran</label>
                                                <select class="form-select" name="tahun_ajar" required>
                                                    <?php 
                                                        for ($i = 2019; $i <= 2024; $i++) { 
                                                            $tahunAjar = "$i/" . ($i + 1); // Format Tahun Ajaran (2019/2020)
                                                        ?>
                                                    <option value="<?= $tahunAjar ?>"><?= $tahunAjar ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>

                                            <!-- Semester (Lebar 2 Kolom) -->
                                            <div class="col-md-2">
                                                <label for="semester" class="form-label fw-bold">Semester</label>
                                                <select class="form-select" name="semester" required>
                                                    <option value="Ganjil">Ganjil</option>
                                                    <option value="Genap">Genap</option>
                                                </select>
                                            </div>
                                            <!-- Tombol Submit (Lebar 2 Kolom) -->
                                            <div class="col-md-2">
                                                <button type="submit" class="btn btn-primary w-100">
                                                    <i class="bi bi-plus-circle"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <hr>

                                <!-- Preview Tugas -->
                                <h3>Daftar File</h3>
                                <div class="row">
                                    <?php foreach ($tugas as $item): ?>
                                    <div class="col-md-4 position-relative">
                                        <div class="card mb-3 text-center">
                                            <div class="card-body">
                                                <a href="<?= $item->link ?>" target="_blank">
                                                    <div style="font-size: 50px;">📁</div>
                                                </a>
                                                <p><strong>Tahun Ajar:</strong> <?= $item->tahun_ajar ?></p>
                                                <p><strong>Semester:</strong> <?= $item->semester ?></p>

                                            </div>
                                        </div>
                                        <span class="delete-btn position-absolute top-0 end-0 p-2"
                                            style="cursor:pointer; font-size: 20px; color: red;"
                                            onclick="hapusTugas(<?= $item->id ?>, <?= $step ?>)">❌</span>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Validasi sebelum submit di step 5 -->
                        <?php if ($step == 5): ?>

                        <script>
                        // Cek apakah ada flashdata error
                        <?php if ($this->session->flashdata('error')): ?>
                        Swal.fire({
                            icon: 'error',
                            title: 'No Akses',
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
                        <div class="text-center mt-5">
                            <input type="checkbox" id="confirm" onchange="toggleSubmit()">
                            <label for="confirm">Apakah Anda yakin data yang diinputkan sudah benar?</label>
                            <br>
                            <button id="submit-btn" class="btn btn-primary mt-3" onclick="submitFinal()"
                                style="display:none;">Submit Final</button>
                        </div>
                        <?php endif; ?>

                        <!--begin::Actions-->
                        <div class="d-flex flex-stack pt-15">
                            <div class="mr-2">
                                <?php if ($step > 1): ?>
                                <a href="<?= base_url('tugas/index/' . ($step - 1)) ?>"
                                    class="btn btn-lg btn-light-primary me-3">
                                    <i class="ki-outline ki-arrow-left fs-4 me-1"></i>Previous
                                </a>
                                <?php endif; ?>
                            </div>
                            <div>
                                <?php if ($step < 5): ?>
                                <a href="<?= base_url('tugas/index/' . ($step + 1)) ?>" class="btn btn-lg btn-primary">
                                    Continue <i class="ki-outline ki-arrow-right fs-4 ms-1"></i>
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <!--end::Actions-->
                    </div>
                </div>
            </div>
            <script>
            function hapusTugas(id, step) {
                Swal.fire({
                    title: "Konfirmasi Penghapusan",
                    text: "Apakah Anda yakin ingin menghapus tugas ini?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#3085d6",
                    confirmButtonText: "Ya, Hapus!",
                    cancelButtonText: "Batal"
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "<?= base_url('tugas/hapus/') ?>" + id + "/" + step;
                    }
                });
            }
            </script>
            <script>
            function toggleSubmit() {
                document.getElementById("submit-btn").style.display = document.getElementById("confirm").checked ?
                    "block" : "none";
            }

            function submitFinal() {
                window.location.href = "<?= base_url('tugas/submit_final') ?>";
            }
            </script>

            <!--end::Content-->

        </div>
        <!--end::Body-->
    </div>
    <!--end::Authentication - Multi-steps-->
    </div>
    <script>
    var hostUrl = "<?= base_url('assets/'); ?>";
    </script>

    <!--begin::Global Javascript Bundle (mandatory for all pages)-->
    <script src="<?= base_url('assets/plugins/global/plugins.bundle.js'); ?>"></script>
    <script src="<?= base_url('assets/js/scripts.bundle.js'); ?>"></script>
    <!--end::Global Javascript Bundle-->

    <!--begin::Custom Javascript (used for this page only)-->
    <script src="<?= base_url('assets/js/custom/utilities/modals/create-account.js'); ?>"></script>
    <!--end::Custom Javascript-->
    <!--end::Javascript-->
</body>

</html>