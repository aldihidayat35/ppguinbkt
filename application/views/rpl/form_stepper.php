<!DOCTYPE html>


<html lang="en">
<!--begin::Head-->

<head>
    <base href="<?= base_url(); ?>" />
    <title>Metronic - The World's #1 Selling Bootstrap Admin Template by KeenThemes</title>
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
    <link rel="shortcut icon" href="<?= base_url('assets/media/logos/favicon.ico'); ?>" />

    <!--begin::Fonts (mandatory for all pages)-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <!--end::Fonts-->

    <!--begin::Global Stylesheets Bundle (mandatory for all pages)-->
    <link href="<?= base_url('assets/plugins/global/plugins.bundle.css'); ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/style.bundle.css'); ?>" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
    <!-- Include SweetAlert -->



    <!--end::Theme mode setup on page load-->
    <!--begin::Root-->
    <div class="d-flex flex-column flex-root" id="kt_app_root">
        <!--begin::Authentication - Multi-steps-->
        <!--begin::Card-->
<script>
    // Cek apakah ada flashdata error
    <?php if ($this->session->flashdata('error')): ?>
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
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

        <div class="d-flex flex-column flex-lg-row flex-column-fluid stepper stepper-pills stepper-column stepper-multistep"
            id="kt_create_account_stepper">
            <!--begin::Aside-->
            <div class="d-flex flex-column flex-lg-row-auto w-lg-350px w-xl-500px">
                <div class="d-flex flex-column position-lg-fixed top-0 bottom-0 w-lg-350px w-xl-500px scroll-y bgi-size-cover bgi-position-center"
                    style="background-image: url(assets/media/misc/auth-bg.png)">
                    <!--begin::Header-->
                    <div class="d-flex flex-center py-10 py-lg-20 mt-lg-20">
                        <!--begin::Logo-->
                        <a href="index.html">
                            <img alt="Logo" src="assets/media/logos/custom-1.png" class="h-70px" />
                        </a>
                        <!--end::Logo-->
                    </div>
                    <!--end::Header-->



                    <!--begin::Body-->
                    <div class="d-flex flex-row-fluid justify-content-center p-10">
                        <!--begin::Nav-->
                        <div class="stepper-nav">
                            <!--begin::Step 1-->
                            <div class="stepper-item current" data-kt-stepper-element="nav">
                                <!--begin::Wrapper-->
                                <div class="stepper-wrapper">
                                    <!--begin::Icon-->
                                    <div class="stepper-icon rounded-3">
                                        <i class="ki-outline ki-check fs-2 stepper-check"></i>
                                        <span class="stepper-number">1</span>
                                    </div>
                                    <!--end::Icon-->
                                    <!--begin::Label-->
                                    <div class="stepper-label">
                                        <h3 class="stepper-title fs-2">Account Type</h3>
                                        <div class="stepper-desc fw-normal">Select your account type</div>
                                    </div>
                                    <!--end::Label-->
                                </div>
                                <!--end::Wrapper-->
                                <!--begin::Line-->
                                <div class="stepper-line h-40px"></div>
                                <!--end::Line-->
                            </div>
                            <!--end::Step 1-->
                            <!--begin::Step 2-->
                            <div class="stepper-item" data-kt-stepper-element="nav">
                                <!--begin::Wrapper-->
                                <div class="stepper-wrapper">
                                    <!--begin::Icon-->
                                    <div class="stepper-icon rounded-3">
                                        <i class="ki-outline ki-check fs-2 stepper-check"></i>
                                        <span class="stepper-number">2</span>
                                    </div>
                                    <!--end::Icon-->
                                    <!--begin::Label-->
                                    <div class="stepper-label">
                                        <h3 class="stepper-title fs-2">Account Info</h3>
                                        <div class="stepper-desc fw-normal">Setup your account settings</div>
                                    </div>
                                    <!--end::Label-->
                                </div>
                                <!--end::Wrapper-->
                                <!--begin::Line-->
                                <div class="stepper-line h-40px"></div>
                                <!--end::Line-->
                            </div>
                            <!--end::Step 2-->
                            <!--begin::Step 3-->
                            <div class="stepper-item" data-kt-stepper-element="nav">
                                <!--begin::Wrapper-->
                                <div class="stepper-wrapper">
                                    <!--begin::Icon-->
                                    <div class="stepper-icon">
                                        <i class="ki-outline ki-check fs-2 stepper-check"></i>
                                        <span class="stepper-number">3</span>
                                    </div>
                                    <!--end::Icon-->
                                    <!--begin::Label-->
                                    <div class="stepper-label">
                                        <h3 class="stepper-title fs-2">Business Details</h3>
                                        <div class="stepper-desc fw-normal">Setup your business details</div>
                                    </div>
                                    <!--end::Label-->
                                </div>
                                <!--end::Wrapper-->
                                <!--begin::Line-->
                                <div class="stepper-line h-40px"></div>
                                <!--end::Line-->
                            </div>
                            <!--end::Step 3-->
                            <!--begin::Step 4-->
                            <div class="stepper-item" data-kt-stepper-element="nav">
                                <!--begin::Wrapper-->
                                <div class="stepper-wrapper">
                                    <!--begin::Icon-->
                                    <div class="stepper-icon">
                                        <i class="ki-outline ki-check fs-2 stepper-check"></i>
                                        <span class="stepper-number">4</span>
                                    </div>
                                    <!--end::Icon-->
                                    <!--begin::Label-->
                                    <div class="stepper-label">
                                        <h3 class="stepper-title">Billing Details</h3>
                                        <div class="stepper-desc fw-normal">Provide your payment info</div>
                                    </div>
                                    <!--end::Label-->
                                </div>
                                <!--end::Wrapper-->
                                <!--begin::Line-->
                                <div class="stepper-line h-40px"></div>
                                <!--end::Line-->
                            </div>
                            <!--end::Step 4-->
                            <!--begin::Step 5-->
                            <div class="stepper-item" data-kt-stepper-element="nav">
                                <!--begin::Wrapper-->
                                <div class="stepper-wrapper">
                                    <!--begin::Icon-->
                                    <div class="stepper-icon">
                                        <i class="ki-outline ki-check fs-2 stepper-check"></i>
                                        <span class="stepper-number">5</span>
                                    </div>
                                    <!--end::Icon-->
                                    <!--begin::Label-->
                                    <div class="stepper-label">
                                        <h3 class="stepper-title">Completed</h3>
                                        <div class="stepper-desc fw-normal">Your account is created</div>
                                    </div>
                                    <!--end::Label-->
                                </div>
                                <!--end::Wrapper-->
                            </div>
                            <!--end::Step 5-->
                        </div>
                        <!--end::Nav-->
                    </div>
                    <!--end::Body-->


                </div>
            </div>
            <!--begin::Aside-->




            <div class="d-flex flex-column flex-lg-row-fluid py-10">
                <div class="d-flex flex-center flex-column flex-column-fluid">
                    <div class="w-lg-650px w-xl-700px p-10 p-lg-15 mx-auto">
                        <form class="my-auto pb-5" method="POST" action="<?= base_url('MultiStepController/saveAll') ?>"
                            id="kt_create_account_form">

                            <!-- Step 1 - Data Mahasiswa -->
                            <div class="current" data-kt-stepper-element="content">
                                <div class="w-100">
                                    <div class="container mt-4">
                                        <h2>Pelaksanaan Tugas Mengajar</h2>

                                        <!-- Form Input -->
                                        <form action="<?= base_url('tugas/tambah') ?>" method="post">
                                            <div class="mb-3">
                                                <label for="link" class="form-label">Link Google Drive</label>
                                                <input type="url" class="form-control" id="link" name="link" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="tahun_ajar" class="form-label">Tahun Ajaran</label>
                                                <select class="form-control" name="tahun_ajar" required>
                                                    <?php for ($i = 2025; $i <= 2031; $i++): ?>
                                                    <option value="<?= $i ?>"><?= $i ?></option>
                                                    <?php endfor; ?>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label for="semester" class="form-label">Semester</label>
                                                <select class="form-control" name="semester" required>
                                                    <option value="Ganjil">Ganjil</option>
                                                    <option value="Genap">Genap</option>
                                                </select>
                                            </div>
                                            <button type="submit" class="btn btn-primary">Tambah</button>
                                        </form>

                                        <hr>

                                        <!-- Preview Tugas -->
                                        <h3>Daftar Tugas</h3>
                                        <div class="row">
                                            <?php foreach ($tugas as $item): ?>
                                            <div class="col-md-4">
                                                <div class="card mb-3">
                                                    <div class="card-body">
                                                        <iframe src="<?= $item->link ?>" width="100%"
                                                            height="200px"></iframe>
                                                        <p><strong>Tahun Ajar:</strong> <?= $item->tahun_ajar ?></p>
                                                        <p><strong>Semester:</strong> <?= $item->semester ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php endforeach; ?>
                                        </div>

                                    </div>
                                </div>
                                <!-- End Step 1 -->

                                <!-- Step 2 - Pengisian Perangkat Pembelajaran -->
                                <div class="" data-kt-stepper-element="content">
                                    <div class="w-100">
                                        <div class="pb-10 pb-lg-15">
                                            <h2 class="fw-bold text-gray-900">Perangkat Pembelajaran</h2>
                                            <div class="text-muted fw-semibold fs-6">Masukkan link Google Drive untuk 12
                                                semester.</div>
                                        </div>

                                        <!-- PREVIEW GOOGLE DRIVE -->
                                        <div class="mt-4 text-center">
                                            <h5>Preview File Google Drive</h5>
                                            <iframe id="drive-preview" src="" width="100%" height="400"
                                                style="border: none; display: none;"></iframe>
                                        </div>

                                        <div id="semester-forms">
                                            <?php for ($i = 1; $i <= 12; $i++) : ?>
                                            <div class="semester-form <?= $i == 1 ? 'active' : 'd-none' ?>"
                                                data-semester="<?= $i ?>">
                                                <h4>Semester <?= $i ?></h4>
                                                <div class="mb-3">
                                                    <label for="link_drive_<?= $i ?>" class="form-label">Link Google
                                                        Drive:</label>
                                                    <input type="text" class="form-control drive-link"
                                                        name="drive_links[]" required>
                                                </div>
                                            </div>
                                            <?php endfor; ?>
                                        </div>

                                        <div class="d-flex justify-content-between mt-4">
                                            <button type="button" id="prev-btn" class="btn btn-secondary"
                                                disabled>Previous</button>
                                            <button type="button" id="next-btn" class="btn btn-primary">Next</button>
                                        </div>

                                        <button type="submit" id="submit-btn" class="btn btn-success mt-4 d-none">Submit
                                            Final</button>
                                    </div>
                                </div>
                                <!-- End Step 2 -->
                        </form>
                    </div>
                </div>
            </div>

            <!-- JavaScript Logic -->
            <script>
            $(document).ready(function() {
                let currentSemester = 1;

                function showSemester(semester) {
                    $(".semester-form").hide();
                    $(".semester-form[data-semester='" + semester + "']").show();

                    $("#prev-btn").prop("disabled", semester === 1);
                    $("#next-btn").toggle(semester < 12);
                    $("#submit-btn").toggle(semester === 12);
                }

                $("#next-btn").click(function() {
                    let driveLink = $("input[name='drive_links[]']").eq(currentSemester - 1).val();
                    if (driveLink) {
                        currentSemester++;
                        showSemester(currentSemester);
                    } else {
                        alert("Harap isi link Google Drive!");
                    }
                });

                $("#prev-btn").click(function() {
                    if (currentSemester > 1) {
                        currentSemester--;
                        showSemester(currentSemester);
                    }
                });

                $(".drive-link").on("input", function() {
                    let driveUrl = $(this).val();
                    if (driveUrl.includes("drive.google.com")) {
                        let embedUrl = driveUrl.replace("/view", "/preview");
                        $("#drive-preview").attr("src", embedUrl).show();
                    } else {
                        $("#drive-preview").hide();
                    }
                });

                showSemester(currentSemester);
            });
            </script>


        </div>
        <!--end::Authentication - Multi-steps-->
    </div>
    <!--end::Root-->
    <!--begin::Javascript-->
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
<!--end::Body-->

</html>