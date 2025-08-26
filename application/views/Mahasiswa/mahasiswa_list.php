<?php include APPPATH .'views/bagan/header.php'; ?>
<script>
<?php if ($this->session->flashdata('error')): ?>
Swal.fire({
    icon: 'error',
    title: 'gagal',
    text: '<?= $this->session->flashdata('error') ?>',
    confirmButtonColor: '#d33'
});
<?php endif; ?>

<?php if ($this->session->flashdata('success')): ?>
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: '<?= $this->session->flashdata('success') ?>',
    confirmButtonColor: '#3085d6'
});
<?php endif; ?>
</script>


<!--begin::Main-->
<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Content-->
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <!--begin::Content container-->
            <div id="kt_app_content_container" class="app-container container-fluid">
                <!--begin::Navbar-->
                <div class="card mb-5 mb-xl-10">
                    <div class="card-body pt-9 pb-0">
                        <!--begin::Details-->
                        <div class="d-flex flex-wrap flex-sm-nowrap mb-3">
                            <!--begin: Pic-->
                            <div class="me-7 mb-4">
                                <div class="symbol symbol-100px symbol-lg-160px symbol-fixed position-relative">
                                    <img src="<?= base_url('uploads/'.$dosen->img) ?>" alt="image" />
                                    <div
                                        class="position-absolute translate-middle bottom-0 start-100 mb-6 bg-success rounded-circle border border-4 border-body h-20px w-20px">
                                    </div>
                                </div>
                            </div>
                            <!--end::Pic-->
                            <!--begin::Info-->
                            <div class="flex-grow-1">
                                <!--begin::Title-->
                                <div class="d-flex justify-content-between align-items-start flex-wrap mb-2">
                                    <!--begin::User-->
                                    <div class="d-flex flex-column">
                                        <!--begin::Name-->
                                        <div class="d-flex align-items-center mb-2">
                                            <a href="#"
                                                class="text-gray-900 text-hover-primary fs-2 fw-bold me-1"><?= $dosen->gelar_depan . ' ' . $dosen->nama . ', ' . $dosen->gelar_belakang ?></a>
                                            <a href="#">
                                                <i class="ki-outline ki-verify fs-1 text-primary"></i>
                                            </a>
                                            <a href="#" class="btn btn-sm btn-light-success fw-bold ms-2 fs-8 py-1 px-3"
                                                data-bs-toggle="modal"
                                                data-bs-target="#kt_modal_upgrade_plan">Terverifikasi</a>
                                        </div>
                                        <!--end::Name-->
                                        <!--begin::Info-->
                                        <div class="d-flex flex-wrap fw-semibold fs-6 mb-4 pe-2">
                                            <a href="#"
                                                class="d-flex align-items-center text-gray-500 text-hover-primary me-5 mb-2">
                                                <i
                                                    class="ki-outline ki-profile-circle fs-4 me-1"></i><?= $dosen->nidn ?></a>
                                            <a href="#"
                                                class="d-flex align-items-center text-gray-500 text-hover-primary me-5 mb-2">
                                                <i
                                                    class="ki-outline ki-geolocation fs-4 me-1"></i><?= $dosen->jabatan_fungsional ?></a>
                                            <a href="#"
                                                class="d-flex align-items-center text-gray-500 text-hover-primary mb-2">
                                                <i
                                                    class="ki-outline ki-sms fs-4 me-1"></i><?= ucfirst($dosen->role) ?></a>
                                        </div>
                                        <!--end::Info-->
                                    </div>
                                    <!--end::User-->
                                    <!--begin::Actions-->
                                    <div class="d-flex my-4">

                                    </div>
                                    <!--end::Actions-->
                                </div>
                                <!--end::Title-->
                                <!--begin::Stats-->
                                <div class="d-flex flex-wrap flex-stack">
                                    <!--begin::Wrapper-->
                                    <div class="d-flex flex-column flex-grow-1 pe-8">
                                        <!--begin::Stats-->
                                        <div class="d-flex flex-wrap">
                                            <!--begin::Stat-->
                                            <div
                                                class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                                <!--begin::Number-->
                                                <div class="d-flex align-items-center">
                                                    <i class="bi bi-person fs-2 text-success me-2"></i>
                                                    <div class="fs-2 fw-bold" data-kt-countup="true"
                                                        data-kt-countup-value="<?= $totalMahasiswa ?>">0</div>
                                                </div>
                                                <!--end::Number-->
                                                <!--begin::Label-->
                                                <div class="fw-semibold fs-6 text-gray-500">Mahasiswa</div>
                                                <!--end::Label-->
                                            </div>
                                            <!--end::Stat-->
                                            <!--begin::Stat-->
                                            <div
                                                class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                                <!--begin::Number-->
                                                <div class="d-flex align-items-center">
                                                    <i class="bi bi-bookmark-dash fs-2 text-danger me-2"></i>
                                                    <div class="fs-2 fw-bold" data-kt-countup="true"
                                                        data-kt-countup-value="<?= $totalBelumDinilai ?>">0</div>
                                                </div>
                                                <!--end::Number-->
                                                <!--begin::Label-->
                                                <div class="fw-semibold fs-6 text-gray-500">Belum di nilai</div>
                                                <!--end::Label-->
                                            </div>
                                            <!--end::Stat-->
                                            <!--begin::Stat-->
                                            <div
                                                class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                                <!--begin::Number-->
                                                <div class="d-flex align-items-center">
                                                    <i class="bi bi-bar-chart-line fs-2 text-success me-2"></i>
                                                    <div class="fs-2 fw-bold" data-kt-countup="true"
                                                        data-kt-countup-value="<?= $progresPenilaian ?>"
                                                        data-kt-countup-prefix="%">0</div>
                                                </div>
                                                <!--end::Number-->
                                                <!--begin::Label-->
                                                <div class="fw-semibold fs-6 text-gray-500">Progres penilaian </div>
                                                <!--end::Label-->
                                            </div>
                                            <!--end::Stat-->
                                        </div>
                                        <!--end::Stats-->
                                    </div>
                                    <!--end::Wrapper-->
                                    <!--begin::Progress-->
                                    <div class="d-flex align-items-center w-200px w-sm-300px flex-column mt-3">
                                        <div class="d-flex justify-content-between w-100 mt-auto mb-2">
                                            <span class="fw-semibold fs-6 text-gray-500">Progres Penilaian</span>
                                            <span class="fw-bold fs-6"><?= $progresPenilaian ?></span>
                                        </div>
                                        <div class="h-5px mx-3 w-100 bg-light mb-3">
                                            <div class="bg-success rounded h-5px" role="progressbar"
                                                style="width: <?= $progresPenilaian ?>%;" aria-valuenow="50"
                                                aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>

                                    </div>
                                    <!--end::Progress-->
                                </div>
                                <!--end::Stats-->
                            </div>
                            <!--end::Info-->
                        </div>
                        <!--end::Details-->
                        
                        <!--begin::Active Configuration Info-->
                        <?php if ($active_config): ?>
                        <div class="notice d-flex bg-light-primary rounded border-primary border border-dashed p-6 mt-5">
                            <div class="d-flex flex-stack flex-grow-1">
                              		<?php if (isset($active_config) && $active_config): ?>
								<div class="alert alert-light-primary d-flex align-items-center p-5 mt-3">
									<i class="ki-duotone ki-information-5 fs-2hx text-primary me-4"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
									<div class="d-flex flex-column">
										<h4 class="mb-1 text-dark">Konfigurasi Aktif</h4>
										<span>Menampilkan mahasiswa untuk <strong><?= $active_config->tahun_ajar_label ?></strong> - <strong><?= $active_config->nama_batch ?></strong></span>
									</div>
								</div>
							<?php endif; ?>
                            </div>
                        </div>
                        <?php else: ?>
                        <div class="notice d-flex bg-light-warning rounded border-warning border border-dashed p-6 mt-5">
                            <div class="d-flex flex-stack flex-grow-1">
                                <div class="fw-semibold">
                                    <h4 class="text-gray-900 fw-bold">Tidak Ada Filter Aktif</h4>
                                    <div class="fs-6 text-gray-700">Admin belum mengaktifkan konfigurasi tahun ajar dan batch</div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        <!--end::Active Configuration Info-->
                    </div>
                </div>
                <!--end::Navbar-->
                <!--begin::details View-->
                <div class="card mb-5 mb-xl-10" id="kt_profile_details_view">
                    <div class="card-header cursor-pointer">
                        <div class="card-title m-0">
                            <h3 class="fw-bold m-0">Detail Profil Dosen</h3>
                        </div>
                        <a href="#" class="btn btn-sm btn-primary align-self-center" data-bs-toggle="modal"
                            data-bs-target="#modalEditProfil">Edit Profil</a>
                    </div>

                    <div class="card-body p-9">
                        <div class="row mb-7">
                            <label class="col-lg-4 fw-semibold text-muted">Nama Lengkap</label>
                            <div class="col-lg-8">
                                <span
                                    class="fw-bold fs-6 text-gray-800"><?= $dosen->gelar_depan . ' ' . $dosen->nama . ', ' . $dosen->gelar_belakang ?></span>
                            </div>
                        </div>

                        <div class="row mb-7">
                            <label class="col-lg-4 fw-semibold text-muted">NIDN</label>
                            <div class="col-lg-8">
                                <span class="fw-bold fs-6 text-gray-800"><?= $dosen->nidn ?></span>
                            </div>
                        </div>

                        <div class="row mb-7">
                            <label class="col-lg-4 fw-semibold text-muted">Pendidikan Terakhir</label>
                            <div class="col-lg-8">
                                <span class="fw-bold fs-6 text-gray-800"><?= $dosen->pendidikan_terakhir ?></span>
                            </div>
                        </div>

                        <div class="row mb-7">
                            <label class="col-lg-4 fw-semibold text-muted">Jabatan Fungsional</label>
                            <div class="col-lg-8">
                                <span class="fw-bold fs-6 text-gray-800"><?= $dosen->jabatan_fungsional ?></span>
                            </div>
                        </div>

                        <div class="row mb-7">
                            <label class="col-lg-4 fw-semibold text-muted">Role</label>
                            <div class="col-lg-8">
                                <span class="fw-bold fs-6 text-gray-800"><?= ucfirst($dosen->role) ?></span>
                            </div>
                        </div>

                        <div class="row mb-7">
                            <label class="col-lg-4 fw-semibold text-muted">Foto Profil</label>
                            <div class="col-lg-8">
                                <img src="<?= base_url('uploads/'.$dosen->img) ?>" class="rounded-circle" width="100"
                                    height="100">
                            </div>
                        </div>

                        <div class="notice d-flex bg-light-warning rounded border-warning border border-dashed p-6">
                            <i class="ki-outline ki-information fs-2tx text-warning me-4"></i>
                            <div class="d-flex flex-stack flex-grow-1">
                                <div class="fw-semibold">
                                    <h4 class="text-gray-900 fw-bold">Perhatian!</h4>
                                    <div class="fs-6 text-gray-700">
                                        Pastikan data Anda selalu diperbarui untuk keperluan akademik. Jika ada
                                        perubahan, segera lakukan
                                        <a class="fw-bold" href="#" data-bs-toggle="modal"
                                            data-bs-target="#modalEditProfil">Edit
                                            Profil</a>.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Edit Profil Dosen -->
                <div class="modal fade " id="modalEditProfil" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header bg-warning text-white">
                                <h1 class="modal-title">Edit Profil Dosen</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <form action="<?= site_url('dosen/updateProfile') ?>" method="POST"
                                    enctype="multipart/form-data">
                                    <input type="hidden" name="nidn" value="<?= $dosen->nidn ?>">

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Nama Lengkap</label>
                                            <input type="text" name="nama" class="form-control"
                                                value="<?= $dosen->nama ?>" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">NIDN</label>
                                            <input type="text" name="nidn" value="<?= $dosen->nidn ?>"
                                                class="form-control" Readonly>
                                        </div>

                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Password <span class="text-muted">(Kosongkan jika
                                                tidak diubah)</span></label>
                                        <input type="password" name="password" class="form-control border-danger">
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Pendidikan Terakhir</label>
                                            <input type="text" name="pendidikan_terakhir" class="form-control"
                                                value="<?= $dosen->pendidikan_terakhir ?>" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Jabatan Fungsional</label>
                                            <input type="text" name="jabatan_fungsional" class="form-control"
                                                value="<?= $dosen->jabatan_fungsional ?>" required>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Gelar Depan</label>
                                            <input type="text" name="gelar_depan" class="form-control"
                                                value="<?= $dosen->gelar_depan ?>">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Gelar Belakang</label>
                                            <input type="text" name="gelar_belakang" class="form-control"
                                                value="<?= $dosen->gelar_belakang ?>">
                                        </div>
                                    </div>



                                    <div class="mb-3">
                                        <label class="form-label">Foto Profil</label>
                                        <input type="file" name="img" class="form-control" id="inputFoto">
                                        <div class="mt-2">
                                            <img id="previewFoto" src="<?= base_url('uploads/'.$dosen->img) ?>"
                                                class="rounded-circle" width="100">
                                        </div>
                                    </div>

                                    <div class="text-end">
                                        <button type="submit" class="btn btn-warning">Update Profil</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>


                <!--begin::Row-->
                <div class="row gy-5 g-xl-10">

                    <!--begin::Col-->
                    <div class="col-xl-12">
                        <div class="card m-4 card-flush h-xl-100">
                            <div class="card-header pt-7 mb-4">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label fw-bold text-gray-900">Daftar Mahasiswa Telah
                                        Registrasi</span>
                                    <span class="text-gray-500 mt-1 fw-semibold fs-6">Total <?= count($mahasiswa); ?>
                                        Mahasiswa</span>
                                </h3>

                                <div class="card-toolbar d-flex flex-wrap gap-5">

                                    <div class="d-flex align-items-center fw-bold">
                                        <div class="text-muted fs-7 me-2">Grade</div>
                                        <select id="filter-grade" class="form-select form-select-sm">
                                            <option value="all" selected>Show All</option>
                                            <option value="A">Grade A</option>
                                            <option value="B">Grade B</option>
                                            <option value="C">Grade C</option>
                                            <option value="D">Grade D</option>
                                            <option value="E">Grade E</option>
                                        </select>
                                    </div>
                                    <div class="d-flex align-items-center fw-bold ml-4 ">
                                        <div class="text-muted fs-7 me-2">Status</div>
                                        <select id="filter-status" class="form-select form-select-sm">
                                            <option value="all" selected>Show All</option>
                                            <option value="Sudah Dinilai">Sudah Dinilai</option>
                                            <option value="Belum Dinilai">Belum Dinilai</option>
                                        </select>
                                    </div>
                                    <div class="d-flex align-items-center fw-bold">
                                        <div class="text-muted fs-7 me-2">Rows</div>
                                        <select id="rows-per-page" class="form-select form-select-sm">
                                            <option value="5">5</option>
                                            <option value="10" selected>10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                            <option value="1000000" selected>Show All</option>

                                        </select>
                                    </div>


                                </div> <input type="text" id="search-mahasiswa" class="form-control form-control-sm "
                                    placeholder="Cari Mahasiswa" style="max-width: 500px;"><br>
                                <button class="btn btn-danger mb-3" onclick="printTable()">
                                    <i class="fas fa-print"></i> Cetak Data
                                </button>
                            </div>

                            <div class="card-body m-3">
                                        <div class="table-responsive"> <!-- Tambahkan table-responsive -->

                                <table class="table align-middle table-row-dashed fs-6 gy-3 " id="mahasiswa_table">
                                    <thead>
                                        <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                                            <th>NIK</th>
                                            <!--<th class="p-0 pb-3 max-w-15px text-center">foto</th>-->

                                            <th class="p-0 pb-3 max-w-15px text-center">Nama</th>
                                            <th>Email</th>
                                            <th>Tahun Ajar</th>
                                            <th>Batch</th>
                                            <th>NIDN Dosen Penilai</th>
                                            <th>Total Nilai</th>
                                            <th>Grade</th>
                                            <th>Tanggal Koreksi</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="fw-bold text-gray-600">
                                        <?php foreach ($mahasiswa as $mhs) : ?>
                                        <?php 
                        $nilai = $mhs->total_nilai ?: 0;
                        $grade = ($nilai >= 85) ? "A" : (($nilai >= 70) ? "B" : (($nilai >= 55) ? "C" : (($nilai >= 40) ? "D" : "E")));
                        $status = $mhs->tgl_dinilai ? "Sudah Dinilai" : "Belum Dinilai";
                        $gradeColor = ["A" => "success", "B" => "primary", "C" => "warning", "D" => "danger", "E" => "danger"][$grade];
                        $dateColor = $status === "Sudah Dinilai" ? "primary" : "danger";
                    ?>
                                        <tr data-grade="<?= $grade ?>" data-status="<?= $status ?>">
                                            <td><?= $mhs->nik; ?></td>
                                            <!--<td>-->
                                            <!--    <div class="symbol symbol-60px p-2 me-3">-->
                                            <!--        <img src="<?= base_url('uploads/' . $mhs->photo) ?>"-->
                                            <!--            class="rounded-circle" />-->
                                            <!--    </div>-->
                                            <!--</td>-->
                                            <td>

                                                <div class="symbol symbol-60px p-2 fs-5 me-3">
                                                    <?= $mhs->nama; ?>
                                                </div>
                                            </td>
                                            <td><?= $mhs->email; ?></td>
                                            <td>
                                                <?php if (!empty($mhs->tahun_ajar_label)): ?>
                                                    <span class="badge badge-success"><?= $mhs->tahun_ajar_label ?></span>
                                                <?php else: ?>
                                                    <span class="badge badge-secondary">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if (!empty($mhs->batch_nama)): ?>
                                                    <span class="badge badge-primary"><?= $mhs->batch_nama ?></span>
                                                <?php else: ?>
                                                    <span class="badge badge-secondary">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= $mhs->dosen_penilai_nidn ?: '-'; ?></td>
                                            <td class="total-nilai text-center fs-4"><?= $nilai ?: '0'; ?> Point</td>
                                            <td><span
                                                    class="text-white p-4 badge bg-<?= $gradeColor ?>"><?= $grade ?></span>
                                            </td>
                                            <td><span
                                                    class=" text-white p-3 badge bg-<?= $dateColor ?>"><?= $mhs->tgl_dinilai ? date('d F Y', strtotime($mhs->tgl_dinilai)) : 'Belum Dinilai'; ?></span>
                                            </td>
                                            <td>
                                                <a href="<?= base_url('mahasiswa/penilaian/'.$mhs->nik); ?>"
                                                    class="btn btn-primary btn-sm">Penilaian</a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            </div>
                        </div>
                    </div>
                    <script>
                    function printTable() {
                        let printWindow = window.open('', '', 'width=900,height=600');
                        let content = document.getElementById('mahasiswa_table').cloneNode(true); // Salin tabel

                        // **🔹 Hapus Kolom yang Tidak Perlu untuk Print**
                        let columnsToRemove = [9]; // **Hapus kolom Aksi (nomor 9)**

                        // **Hapus Header**
                        columnsToRemove.forEach(index => {
                            content.querySelectorAll(`thead tr th:nth-child(${index})`).forEach(el => el
                                .remove());
                        });

                        // **Hapus Isi dari Setiap Baris**
                        columnsToRemove.forEach(index => {
                            content.querySelectorAll(`tbody tr td:nth-child(${index})`).forEach(el => el
                                .remove());
                        });

                        let title = "<h2 style='text-align:center;'>Daftar Mahasiswa</h2><br>Dinilai oleh :<?= $dosen->gelar_depan . ' ' . $dosen->nama . ', ' . $dosen->gelar_belakang ?>"; // Judul cetak

                        printWindow.document.write(`
        <html>
        <head>
            <title>Cetak Data Mahasiswa</title>
            <style>
                body { font-family: Arial, sans-serif; text-align: center; }
                table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                th, td { border: 1px solid black; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; }
            </style>
        </head>
        <body>
            ${title}
            ${content.outerHTML}
            <script>window.onload = function() { window.print(); window.close(); }<\/script>
        </body>
        </html>
    `);

                        printWindow.document.close();
                    }
                    </script>

                    <script>
                    document.addEventListener("DOMContentLoaded", function() {
                        const searchInput = document.getElementById('search-mahasiswa');
                        const gradeFilter = document.getElementById('filter-grade');
                        const statusFilter = document.getElementById('filter-status');
                        const rowsPerPageSelect = document.getElementById('rows-per-page');
                        const prevPageBtn = document.getElementById('prev-page');
                        const nextPageBtn = document.getElementById('next-page');
                        const pageInfo = document.getElementById('page-info');
                        const tableBody = document.querySelector("#mahasiswa_table tbody");
                        let rows = Array.from(tableBody.querySelectorAll("tr"));

                        let currentPage = 1;
                        let rowsPerPage = parseInt(rowsPerPageSelect.value);

                        function filterTable() {
                            let searchText = searchInput.value.toLowerCase();
                            let selectedGrade = gradeFilter.value;
                            let selectedStatus = statusFilter.value;

                            rows.forEach(row => {
                                let rowText = row.innerText.toLowerCase();
                                let grade = row.getAttribute("data-grade");
                                let status = row.getAttribute("data-status");

                                let matchesSearch = rowText.includes(searchText);
                                let matchesGrade = (selectedGrade === "all" || grade === selectedGrade);
                                let matchesStatus = (selectedStatus === "all" || status ===
                                    selectedStatus);

                                row.style.display = (matchesSearch && matchesGrade && matchesStatus) ?
                                    "" : "none";
                            });

                            currentPage = 1;
                            paginateTable();
                        }

                        function paginateTable() {
                            let visibleRows = rows.filter(row => row.style.display !== "none");
                            let totalPages = Math.ceil(visibleRows.length / rowsPerPage);

                            currentPage = Math.max(1, Math.min(currentPage, totalPages));
                            visibleRows.forEach((row, index) => {
                                row.style.display = (index >= (currentPage - 1) * rowsPerPage && index <
                                    currentPage *
                                    rowsPerPage) ? "" : "none";
                            });

                            pageInfo.innerText = `Page ${currentPage} of ${totalPages || 1}`;
                            prevPageBtn.disabled = currentPage === 1;
                            nextPageBtn.disabled = currentPage === totalPages || totalPages === 0;
                        }

                        searchInput.addEventListener('keyup', filterTable);
                        gradeFilter.addEventListener('change', filterTable);
                        statusFilter.addEventListener('change', filterTable);
                        rowsPerPageSelect.addEventListener('change', () => {
                            rowsPerPage = parseInt(rowsPerPageSelect.value);
                            paginateTable();
                        });

                        prevPageBtn.addEventListener('click', () => {
                            if (currentPage > 1) {
                                currentPage--;
                                paginateTable();
                            }
                        });

                        nextPageBtn.addEventListener('click', () => {
                            let totalPages = Math.ceil(rows.filter(row => row.style.display !== "none")
                                .length /
                                rowsPerPage);
                            if (currentPage < totalPages) {
                                currentPage++;
                                paginateTable();
                            }
                        });

                        paginateTable();
                    });
                    </script>
                    <script>
                    document.getElementById('inputFoto').addEventListener('change', function(event) {
                        let reader = new FileReader();
                        reader.onload = function() {
                            document.getElementById('previewFoto').src = reader.result;
                        }
                        reader.readAsDataURL(event.target.files[0]);
                    });
                    </script>

                </div>
                <!--end::Row-->
            </div>
            <!--end::Content container-->
        </div>
        <!--end::Content-->
    </div>
    <!--end::Content wrapper-->

</div>
<!--end:::Main-->


<?php include APPPATH .'views/bagan/footer.php'; ?>
