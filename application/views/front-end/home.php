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
                    <a href="<?= site_url('DosenAuth/login') ?>" class="btn btn-success">Login Dosen</a>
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


    <!--begin::Landing hero-->
    <div class="d-flex flex-column flex-center w-100 min-h-350px min-h-lg-500px px-9">
        <!--begin::Heading-->
        <div class="text-center mb-5 mb-lg-10 py-10 py-lg-20">
            <!--begin::Logo-->
            <div class="mb-5">
                <img src="<?= base_url('uploads/Logo-1.png') ?>" alt="Logo" style="max-width: 300px;">
            </div>
            <!--end::Logo-->

            <!--begin::Title-->
            <h1 class="text-white lh-base fw-bold fs-2x fs-lg-3x mb-15">
                <span style="background: linear-gradient(to right, #12CE5D 0%, #FFD80C 100%);
                -webkit-background-clip: text;-webkit-text-fill-color: transparent;">
                    <span id="kt_landing_hero_text">Welcome To SMART PPG</span><br>
                </span>
                LPTK UIN Sjech M. Djamil Djambek Bukittinggi
            </h1>
            <!--end::Title-->
            <!--begin::Action-->

            <style>
            .custom-btn {
                display: inline-block;
                padding: 10px 20px;
                font-size: 16px;
                font-weight: 600;
                text-align: center;
                text-decoration: none;
                border-radius: 8px;
                transition: all 0.3s ease-in-out;
                border: 2px solid;
                background-color: rgba(255, 255, 255, 0.3);
                /* Transparansi 50% */
                backdrop-filter: blur(5px);
            }

            /* PRIMARY BUTTON */
            .custom-btn.primary {
                color: #fff;
                /* Warna teks putih */
                border-color: #007bff;
                background-color: rgba(0, 123, 255, 0.3);
            }

            .custom-btn.primary:hover {
                background-color: #007bff;
                color: #fff;
            }

            /* SUCCESS BUTTON */
            .custom-btn.success {
                color: #fff;
                /* Warna teks putih */
                border-color: #28a745;
                background-color: rgba(40, 167, 69, 0.3);
            }

            .custom-btn.success:hover {
                background-color: #28a745;
                color: #fff;
            }

            /* WARNING BUTTON */
            .custom-btn.warning {
                color:rgb(255, 255, 255);
                /* Warna teks gelap agar kontras */
                border-color: #ffc107;
                background-color: rgba(255, 193, 7, 0.3);
            }

            .custom-btn.warning:hover {
                background-color: #ffc107;
                color: #000;
            }

            /* DANGER BUTTON */
            .custom-btn.danger {
                color: #fff;
                /* Warna teks putih */
                border-color: #dc3545;
                background-color: rgba(220, 53, 69, 0.3);
            }

            .custom-btn.danger:hover {
                background-color: #dc3545;
                color: #fff;
            }

            /* SECONDARY BUTTON */
            .custom-btn.secondary {
                color: #fff;
                /* Warna teks putih */
                border-color: #6c757d;
                background-color: rgba(108, 117, 125, 0.3);
            }

            .custom-btn.secondary:hover {
                background-color: #6c757d;
                color: #fff;
            }

            /* Jika tombol dalam keadaan disabled */
            .custom-btn:disabled {
                opacity: 0.3;
                cursor: not-allowed;
            }
            </style>
              <?php if (!$this->session->userdata('user_id')): ?>

            <!-- Jika belum login, tampilkan tombol Login -->
            <a href="<?= site_url('MahasiswaAuth/login') ?>" class="custom-btn primary">Login Mahasiswa</a>
            
            <!-- Cek apakah pendaftaran tersedia berdasarkan konfigurasi aktif -->
            <?php if (isset($registration_available) && $registration_available): ?>
                <!-- <a href="<?= site_url('lapor-diri') ?>" class="custom-btn success">Lapor Diri</a> -->
                <div class="mt-2">
                    <small class="text-success">
                        <i class="bi bi-check-circle"></i> 
                        Pendaftaran tersedia untuk <?= $active_config->tahun_ajar_label ?> - <?= $active_config->nama_batch ?>
                    </small>
                </div>
            <?php else: ?>
                <button class="custom-btn secondary" disabled>Lapor Diri (Belum Dibuka)</button>
                <div class="mt-2">
                    <small class="text-warning">
                        <i class="bi bi-exclamation-triangle"></i> 
                        Pendaftaran belum dibuka. Tahun  dan Batch belum dikonfigurasi oleh admin.
                    </small>
                </div>
            <?php endif; ?>

            <?php else: ?>
            <?php if ($user_status == 'menunggu validasi'): ?>
            <button class="custom-btn warning" disabled>Menunggu Validasi</button>

            <?php elseif ($user_status == 'data ditolak'): ?>
            <a class="custom-btn danger">Data Ditolak</a>

            <?php elseif ($user_status == 'Belum Mendaftar'): ?>
            <a href="<?= site_url('tugas') ?>" class="custom-btn primary">Daftar Sekarang</a>

            <?php elseif ($user_status == 'Proses Mendaftar'): ?>
            <a href="<?= site_url('tugas') ?>" class="custom-btn secondary">Proses Mendaftar, harap lengkapi DATA
                RPL!</a>

            <?php elseif ($user_status == 'Telah Registrasi'): ?>
            <a  href="<?= site_url('tugas') ?>" class="custom-btn success">Data Anda Berhasil Didaftarkan,Klik untuk Edit</a>
            <?php elseif ($user_status == 'Proses Penilaian'): ?>
            <a   class="custom-btn primary">Data di Kunci , Proses Penilaian sedang berlangsung</a>

            <?php else: ?>
            <a href="<?= site_url('tugas') ?>" class="custom-btn primary">Daftar Sekarang</a>
            <?php endif; ?>
            <?php endif; ?>
            <!--end::Action-->

        </div>
        <!--end::Heading-->
    </div>
    <!--end::Landing hero-->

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




<!--begin::How It Works Section-->
<div class="mb-n10 mb-lg-n20 z-index-2">
    <!--begin::Container-->
    <div class="container">
        <!--begin::Heading-->
        <div class="text-center mb-17">
            <!--begin::Title-->
            <h3 class="fs-2hx text-gray-900 mb-5" id="how-it-works" data-kt-scroll-offset="{default: 100, lg: 150}">Apa
                itu PPG ?</h3>
            <!--end::Title-->
            <!--begin::Text-->
            <div class="fs-5 text-muted fw-bold">PPG (Pendidikan Profesi Guru) adalah program pemerintah yang dirancang
                untuk meningkatkan kualitas dan profesionalisme guru di Indonesia. Program ini bertujuan agar guru
                memiliki kompetensi pedagogik, kepribadian, sosial, dan profesional yang sesuai dengan standar
                pendidikan nasional. Berikut adalah beberapa poin penting terkait PPG:
            </div>
            <!--end::Text-->
        </div>
        <!--end::Heading-->
        <!--begin::Row-->
        <div class="row w-100 gy-10 mb-md-20">
            <!--begin::Col-->
            <div class="col-md-4 px-5">
                <!--begin::Story-->
                <div class="text-center mb-10 mb-md-0">
                    <!--begin::Illustration-->
                    <img src="assets/media/illustrations/sketchy-1/2.png" class="mh-125px mb-9" alt="" />
                    <!--end::Illustration-->
                    <!--begin::Heading-->
                    <div class="d-flex flex-center mb-5">
                        <!--begin::Badge-->
                        <span class="badge badge-circle badge-light-success fw-bold p-5 me-3 fs-3">1</span>
                        <!--end::Badge-->
                        <!--begin::Title-->
                        <div class="fs-5 fs-lg-3 fw-bold text-gray-900"> Tujuan PPG</div>
                        <!--end::Title-->
                    </div>
                    <!--end::Heading-->
                    <!--begin::Description-->
                    <div class="fw-semibold fs-6 fs-lg-4 text-muted">PPG bertujuan untuk mencetak guru profesional yang
                        kompeten dalam mengajar serta memiliki sertifikasi sebagai pendidik. Melalui program ini,
                        pemerintah berharap dapat meningkatkan mutu pendidikan di Indonesia dengan memastikan bahwa
                        setiap guru memiliki keterampilan dan pengetahuan yang memadai dalam mengajar.
                    </div>
                    <!--end::Description-->
                </div>
                <!--end::Story-->
            </div>
            <!--end::Col-->
            <!--begin::Col-->
            <div class="col-md-4 px-5">
                <!--begin::Story-->
                <div class="text-center mb-10 mb-md-0">
                    <!--begin::Illustration-->
                    <img src="assets/media/illustrations/sketchy-1/8.png" class="mh-125px mb-9" alt="" />
                    <!--end::Illustration-->
                    <!--begin::Heading-->
                    <div class="d-flex flex-center mb-5">
                        <!--begin::Badge-->
                        <span class="badge badge-circle badge-light-success fw-bold p-5 me-3 fs-3">2</span>
                        <!--end::Badge-->
                        <!--begin::Title-->
                        <div class="fs-5 fs-lg-3 fw-bold text-gray-900">Keuntungan Mengikuti PPG</div>
                        <!--end::Title-->
                    </div>
                    <!--end::Heading-->
                    <!--begin::Description-->
                    <div class="fw-semibold fs-6 fs-lg-4 text-muted">Mendapatkan sertifikasi pendidik yang diakui oleh
                        pemerintah.
                        Meningkatkan kompetensi dan profesionalisme dalam mengajar.
                        Peluang mendapatkan tunjangan profesi guru (TPG) bagi yang lolos dan memenuhi syarat.
                        Kesempatan untuk berkembang dan mendapatkan jenjang karier yang lebih baik dalam dunia
                        pendidikan.
                    </div>
                    <!--end::Description-->
                </div>
                <!--end::Story-->
            </div>
            <!--end::Col-->
            <!--begin::Col-->
            <div class="col-md-4 px-5">
                <!--begin::Story-->
                <div class="text-center mb-10 mb-md-0">
                    <!--begin::Illustration-->
                    <img src="assets/media/illustrations/sketchy-1/12.png" class="mh-125px mb-9" alt="" />
                    <!--end::Illustration-->
                    <!--begin::Heading-->
                    <div class="d-flex flex-center mb-5">
                        <!--begin::Badge-->
                        <span class="badge badge-circle badge-light-success fw-bold p-5 me-3 fs-3">3</span>
                        <!--end::Badge-->
                        <!--begin::Title-->
                        <div class="fs-5 fs-lg-3 fw-bold text-gray-900">Jenis PPG</div>
                        <!--end::Title-->
                    </div>
                    <!--end::Heading-->
                    <!--begin::Description-->
                    <div class="fw-semibold fs-6 fs-lg-4 text-muted">PPG dibagi menjadi dua jenis utama: <br>

                        1. PPG Prajabatan: Ditujukan untuk lulusan sarjana (S1) atau diploma empat (D4) yang ingin
                        menjadi
                        guru tetapi belum mengajar. Program ini dilakukan selama satu tahun dan mencakup teori serta
                        praktik mengajar. <br>
                        2. PPG Dalam Jabatan: Ditujukan bagi guru yang sudah mengajar tetapi belum memiliki sertifikat
                        pendidik. Program ini membantu mereka meningkatkan kompetensi dan mendapatkan sertifikasi resmi.
                    </div>
                    <!--end::Description-->
                </div>
                <!--end::Story-->
            </div>
            <!--end::Col-->
        </div>
        <!--end::Row-->
        <!--begin::Product slider-->
        <div class="tns tns-default">
            <!--begin::Slider-->
            <div data-tns="true" data-tns-loop="true" data-tns-swipe-angle="false" data-tns-speed="2000"
                data-tns-autoplay="true" data-tns-autoplay-timeout="18000" data-tns-controls="true" data-tns-nav="false"
                data-tns-items="1" data-tns-center="false" data-tns-dots="false"
                data-tns-prev-button="#kt_team_slider_prev1" data-tns-next-button="#kt_team_slider_next1">
                <!--begin::Item-->
                <div class="text-center px-5 pt-5 pt-lg-10 px-lg-10">
                    <img src="assets/media/preview/demos/demo1/light-ltr.png"
                        class="card-rounded shadow mh-lg-650px mw-100" alt="" />
                </div>
                <!--end::Item-->
                <!--begin::Item-->
                <div class="text-center px-5 pt-5 pt-lg-10 px-lg-10">
                    <img src="assets/media/preview/demos/demo2/light-ltr.png"
                        class="card-rounded shadow mh-lg-650px mw-100" alt="" />
                </div>
                <!--end::Item-->
                <!--begin::Item-->
                <div class="text-center px-5 pt-5 pt-lg-10 px-lg-10">
                    <img src="assets/media/preview/demos/demo4/light-ltr.png"
                        class="card-rounded shadow mh-lg-650px mw-100" alt="" />
                </div>
                <!--end::Item-->
                <!--begin::Item-->
                <div class="text-center px-5 pt-5 pt-lg-10 px-lg-10">
                    <img src="assets/media/preview/demos/demo5/light-ltr.png"
                        class="card-rounded shadow mh-lg-650px mw-100" alt="" />
                </div>
                <!--end::Item-->
            </div>
            <!--end::Slider-->

        </div>
        <!--end::Product slider-->
    </div>
    <!--end::Container-->
</div>
<!--end::How It Works Section-->
<div class="container mt-5 ">
    <hr>
</div>
<!--begin::Section Semua Berita-->
<div class="container mt-4 mb-20">

    <h3 class="text-gray-900">Berita Terbaru</h3>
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

    <!-- Tombol Load More -->
    <div class="text-center mt-4">
        <?php if ($total_berita > 6): ?>
        <a href="<?= site_url('Berita/all') ?>" class="btn btn-primary">Lihat Lainnya</a>
        <?php endif; ?>
    </div>
</div>
<!--end::Section Semua Berita-->

<script>
$(document).ready(function() {
    let offset = 6;

    $("#loadMore").click(function() {
        $.ajax({
            url: "<?= site_url('Berita/load_more') ?>",
            type: "POST",
            data: {
                offset: offset
            },
            dataType: "json",
            success: function(data) {
                if (data.length > 0) {
                    let html = "";
                    $.each(data, function(index, berita) {
                        html += `
                                <div class="col-md-4">
                                    <div class="card shadow-sm">
                                        <img src="<?= base_url('uploads/berita/') ?>${berita.gambar}" class="card-img-top" alt="${berita.judul}">
                                        <div class="card-body">
                                            <h5 class="card-title">${berita.judul}</h5>
                                            <p class="card-text text-muted">${new Date(berita.tanggal).toLocaleDateString('id-ID')}</p>
                                            <a href="<?= base_url('berita/detail_user/') ?>${berita.id}" class="btn btn-primary">Baca Selengkapnya</a>
                                        </div>
                                    </div>
                                </div>`;
                    });

                    $("#berita-container").append(html);
                    offset += 6;
                } else {
                    $("#loadMore").hide();
                }
            }
        });
    });
    
    // Validasi upload foto
    $('input[name="photo"]').on('change', function() {
        const file = this.files[0];
        if (file) {
            // Validasi tipe file
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            if (!allowedTypes.includes(file.type)) {
                alert('Tipe file tidak diizinkan. Gunakan format: JPG, JPEG, PNG, atau GIF');
                this.value = '';
                return false;
            }
            
            // Validasi ukuran file (max 2MB)
            if (file.size > 2097152) {
                alert('Ukuran file terlalu besar. Maksimal 2MB');
                this.value = '';
                return false;
            }
            
            // Preview file yang dipilih
            const fileSize = (file.size / 1024 / 1024).toFixed(2);
            console.log(`File dipilih: ${file.name} (${fileSize}MB)`);
        }
    });
    
    // Validasi form sebelum submit
    $('form[action*="create_user"]').on('submit', function(e) {
        const photoInput = $('input[name="photo"]')[0];
        if (photoInput.files.length > 0) {
            const file = photoInput.files[0];
            if (file.size > 2097152) {
                e.preventDefault();
                alert('Ukuran foto terlalu besar. Maksimal 2MB');
                return false;
            }
        }
    });
});
</script>





<?php include APPPATH .'views/front-end/bagan/footer.php'; ?>
