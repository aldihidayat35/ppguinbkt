<?php include APPPATH . 'views/bagan/header.php'; ?>

<!--begin::Main-->
<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Content-->
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <!--begin::Content container-->
            <div id="kt_app_content_container" class="app-container container-fluid">
                <!--begin::Row-->
                <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
                    <!--begin::Col-->
                    <div class="col-xl-3">
                        <!--begin::Card widget 3-->
                        <div class="card card-flush bgi-no-repeat bgi-size-contain bgi-position-x-end h-xl-100"
                            style="background-color: #F1416C;background-image:url('assets/media/svg/shapes/wave-bg-red.svg')">
                            <!--begin::Header-->
                            <div class="card-header pt-5 mb-3">
                                <!--begin::Icon-->
                                <div class="d-flex flex-center rounded-circle h-80px w-80px"
                                    style="border: 1px dashed rgba(255, 255, 255, 0.4);background-color: #F1416C">
                                    <i class="bi bi-people-fill text-white fs-2qx lh-0"></i>
                                </div>
                                <!--end::Icon-->
                            </div>
                            <!--end::Header-->
                            <!--begin::Card body-->
                            <div class="card-body d-flex align-items-end mb-3">
                                <!--begin::Info-->
                                <div class="d-flex align-items-center">
                                    <span class="fs-4hx text-white fw-bold me-6"><?= $total_mahasiswa; ?></span>
                                    <div class="fw-bold fs-6 text-white">
                                        <span class="d-block">Total</span>
                                        <span class="">Mahasiswa</span>
                                    </div>
                                </div>
                                <!--end::Info-->
                            </div>
                            <!--end::Card body-->
                            <!--begin::Card footer-->
                            <div class="card-footer"
                                style="border-top: 1px solid rgba(255, 255, 255, 0.3);background: rgba(0, 0, 0, 0.15);">
                                <!--begin::Progress-->
                                <div class="fw-bold text-white py-2">
                                    <span class="fs-1 d-block"><?= $total_mahasiswa; ?></span>
                                    <span class="opacity-50">Total Data Mahasiswa</span>
                                </div>
                                <!--end::Progress-->
                            </div>
                            <!--end::Card footer-->
                        </div>
                        <!--end::Card widget 3-->
                    </div>
                    <!--end::Col-->
                    <!--begin::Col-->
                    <div class="col-xl-3">
                        <!--begin::Card widget 3-->
                        <div class="card card-flush bgi-no-repeat bgi-size-contain bgi-position-x-end h-xl-100"
                            style="background-color: #7239EA;background-image:url('assets/media/svg/shapes/wave-bg-purple.svg')">
                            <!--begin::Header-->
                            <div class="card-header pt-5 mb-3">
                                <!--begin::Icon-->
                                <div class="d-flex flex-center rounded-circle h-80px w-80px"
                                    style="border: 1px dashed rgba(255, 255, 255, 0.4);background-color: #7239EA">
                                    <i class="bi bi-person-badge text-white fs-2qx lh-0"></i>
                                </div>
                                <!--end::Icon-->
                            </div>
                            <!--end::Header-->
                            <!--begin::Card body-->
                            <div class="card-body d-flex align-items-end mb-3">
                                <!--begin::Info-->
                                <div class="d-flex align-items-center">
                                    <span class="fs-4hx text-white fw-bold me-6"><?= $total_dosen; ?></span>
                                    <div class="fw-bold fs-6 text-white">
                                        <span class="d-block">Total </span>
                                        <span class="">Dosen</span>
                                    </div>
                                </div>
                                <!--end::Info-->
                            </div>
                            <!--end::Card body-->
                            <!--begin::Card footer-->
                            <div class="card-footer"
                                style="border-top: 1px solid rgba(255, 255, 255, 0.3);background: rgba(0, 0, 0, 0.15);">
                                <!--begin::Progress-->
                                <div class="fw-bold text-white py-2">
                                    <span class="fs-1 d-block"><?= $total_dosen; ?></span>
                                    <span class="opacity-50">Total Data Dosen</span>
                                </div>
                                <!--end::Progress-->
                            </div>
                            <!--end::Card footer-->
                        </div>
                        <!--end::Card widget 3-->
                    </div>
                    <!--end::Col-->
                    <!--begin::Col-->
                    <div class="col-xl-3">
                        <!--begin::Card widget 3-->
                        <div class="card card-flush bgi-no-repeat bgi-size-contain bgi-position-x-end h-xl-100"
                            style="background-color:rgb(148, 168, 35);background-image:url('assets/media/svg/shapes/wave-bg-purple.svg')">
                            <!--begin::Header-->
                            <div class="card-header pt-5 mb-3">
                                <!--begin::Icon-->
                                <div class="d-flex flex-center rounded-circle h-80px w-80px"
                                    style="border: 1px dashed rgba(255, 255, 255, 0.4);background-color:rgb(228, 234, 57)">
                                    <i class="bi bi-person-check text-white fs-2qx lh-0"></i>
                                </div>
                                <!--end::Icon-->
                            </div>
                            <!--end::Header-->
                            <!--begin::Card body-->
                            <div class="card-body d-flex align-items-end mb-3">
                                <!--begin::Info-->
                                <div class="d-flex align-items-center">
                                    <span class="fs-4hx text-white fw-bold me-6"><?= $total_mahasiswa_daftar; ?></span>
                                    <div class="fw-bold fs-6 text-white">
                                        <span class="d-block">Total</span>
                                        <span class="">Mahasiswa Terdaftar</span>
                                    </div>
                                </div>
                                <!--end::Info-->
                            </div>
                            <!--end::Card body-->
                            <!--begin::Card footer-->
                            <div class="card-footer"
                                style="border-top: 1px solid rgba(255, 255, 255, 0.3);background: rgba(0, 0, 0, 0.15);">
                                <!--begin::Progress-->
                                <div class="fw-bold text-white py-2">
                                    <span class="fs-1 d-block"><?= $total_mahasiswa_daftar; ?></span>
                                    <span class="opacity-50">Total Mahasiswa Terdaftar</span>
                                </div>
                                <!--end::Progress-->
                            </div>
                            <!--end::Card footer-->
                        </div>
                        <!--end::Card widget 3-->
                    </div>
                    <!--end::Col-->
                    <!--begin::Col-->
                    <div class="col-xl-3">
                        <!--begin::Card widget 3-->
                        <div class="card card-flush bgi-no-repeat bgi-size-contain bgi-position-x-end h-xl-100"
                            style="background-color:rgb(234, 107, 57);background-image:url('assets/media/svg/shapes/wave-bg-purple.svg')">
                            <!--begin::Header-->
                            <div class="card-header pt-5 mb-3">
                                <!--begin::Icon-->
                                <div class="d-flex flex-center rounded-circle h-80px w-80px"
                                    style="border: 1px dashed rgba(255, 255, 255, 0.4);background-color:rgb(234, 75, 57)">
                                    <i class="bi bi-clipboard-check text-white fs-2qx lh-0"></i>
                                </div>
                                <!--end::Icon-->
                            </div>
                            <!--end::Header-->
                            <!--begin::Card body-->
                            <div class="card-body d-flex align-items-end mb-3">
                                <!--begin::Info-->
                                <div class="d-flex align-items-center">
                                    <span class="fs-4hx text-white fw-bold me-6"><?= $total_mahasiswa_dinilai; ?></span>
                                    <div class="fw-bold fs-6 text-white">
                                        <span class="d-block">Total</span>
                                        <span class="">Mahasiswa Di Nilai</span>
                                    </div>
                                </div>
                                <!--end::Info-->
                            </div>
                            <!--end::Card body-->
                            <!--begin::Card footer-->
                            <div class="card-footer"
                                style="border-top: 1px solid rgba(255, 255, 255, 0.3);background: rgba(0, 0, 0, 0.15);">
                                <!--begin::Progress-->
                                <div class="fw-bold text-white py-2">
                                    <span class="fs-1 d-block"><?= $total_mahasiswa_dinilai; ?></span>
                                    <span class="opacity-50">Total Mahasiswa Di Nilai</span>
                                </div>
                                <!--end::Progress-->
                            </div>
                            <!--end::Card footer-->
                        </div>
                        <!--end::Card widget 3-->
                    </div>
                    <!--end::Col-->
                </div>
                <!--end::Row-->
                <!-- 🔥 Progres Penginputan Nilai -->
                <div class="card p-3 shadow mt-4 p-6">
                    <h2><i class="bi bi-bar-chart-fill text-info"></i> Progress Penginputan Nilai</h2>
                    <h4 class="text-end"><?= $progres_input_nilai; ?> %</h4>
                    <div class="progress" style="height: 40px;">
                        <!-- Ubah tinggi di sini -->
                        <div class="progress-bar bg-success progress-bar-striped" role="progressbar"
                            style="width: <?= $progres_input_nilai; ?>%;" aria-valuenow="<?= $progres_input_nilai; ?>"
                            aria-valuemin="0" aria-valuemax="100">
                            <?= $progres_input_nilai; ?>%
                        </div>
                    </div>
                </div>
                <!--begin::Row-->


                <div class="row g-5 g-xl-10 mb-5 mb-xl-10 mt-2">

                    <!--begin::Col-->
                    <div class="col-xl-12">
                        <!--begin::Table widget 15-->
                        <!--begin::Header-->

                        <!--end::Header-->
                        <!-- 🔥 Tabel Mahasiswa dengan Nilai Tertinggi -->
                        <div class="card p-3 shadow mt-4">
                            <div class="card-header pt-7">
                                <!--begin::Title-->
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label fw-bold text-gray-800">Mahasiswa dengan Nilai
                                        Tertinggi</span>
                                </h3>

                            </div>
                            <div class="card-body pt-0">
                                <table class="table align-middle table-row-dashed fs-6 gy-5" id="top_mahasiswa_table">
                                    <thead>
                                        <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                                            <th>NIK</th>
                                            <th>Nama</th>
                                            <th>Total Nilai</th>
                                            <th>Grade</th>
                                            <th class="text-end">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="fw-semibold text-gray-600">
                                        <?php foreach ($top_mahasiswa as $mhs): ?>
                                        <?php 
                    $nilai = $mhs->total_nilai;
                    $grade = ($nilai >= 85) ? "A" : (($nilai >= 70) ? "B" : (($nilai >= 55) ? "C" : (($nilai >= 40) ? "D" : "E")));
                ?>
                                        <tr>
                                            <td><?= $mhs->nik; ?></td>
                                            <td>
                                                <div class="symbol symbol-60px p-2 me-2">
                                                    <img src="<?= base_url('uploads/' . $mhs->photo) ?>"
                                                        class="rounded-circle" width="50" height="50" />
                                                </div>
                                                <div class="symbol symbol-30px p-2 fs-4 me-3">
                                                    <?= $mhs->nama; ?>
                                                </div>
                                            </td>
                                            <td><?= $mhs->total_nilai; ?></td>
                                            <td>
                                                <span
                                                    class="badge bg-<?= ($grade == 'A') ? 'success' : (($grade == 'B') ? 'primary' : (($grade == 'C') ? 'warning' : 'danger')) ?>">
                                                    <?= $grade; ?>
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <a href="<?= site_url('mahasiswa/detail/'.$mhs->nik) ?>"
                                                    class="btn btn-sm btn-info">
                                                    Lihat Detail
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                    <!--end::Table widget 15-->
                </div>
                <!--end::Col-->
            </div>
            <!--end::Row-->

            <!--end::Content container-->
        </div>
        <!--end::Content-->
    </div>
    <!--end::Content wrapper-->



    <?php include APPPATH . 'views/bagan/footer.php'; ?>