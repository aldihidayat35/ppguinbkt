<?php include APPPATH . 'views/front-end/bagan/header.php'; ?>
<!--begin::Wrapper-->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
	<?php if ($this->session->flashdata('error')): ?>
		Swal.fire({
			icon: 'error',
			title: 'No Akses',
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



<!-- MODAL INPUT PRODI & NAMA KAMPUS -->
<div class="modal fade" id="modalProdiKampus" tabindex="-1" aria-labelledby="modalProdiKampusLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modalProdiKampusLabel">Lengkapi Data Anda</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<form id="formProdiKampus" action="<?= base_url('Mahasiswa/update_data_prodi') ?>" method="POST">
					<div class="form-group">
						<label for="prodi_s1">Program Studi S1</label>
						<input type="text" class="form-control" name="prodi_s1" required>
					</div>
					<div class="form-group mt-2">
						<label for="nama_kampus">Nama Kampus</label>
						<input type="text" class="form-control" name="nama_kampus" required>
					</div>
					<button type="button" id="btnSimpan" class="btn btn-primary mt-3">Simpan</button>
				</form>

			</div>
		</div>
	</div>
</div>

<!-- SWEETALERT2 & BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- SCRIPT UNTUK MENAMPILKAN ALERT DAN MODAL -->
<?php if ($show_modal): ?>
	<script>
		$(document).ready(function() {
			Swal.fire({
				title: "Lengkapi Data Anda",
				text: "Harap isi Program Studi S1 dan Nama Kampus!",
				icon: "warning",
				confirmButtonText: "Isi Sekarang",
				allowOutsideClick: false
			}).then((result) => {
				if (result.isConfirmed) {
					window.location.href = "<?= site_url('tugas/edit_mahasiswa') ?>";
				}
			});
		});
	</script>
<?php endif; ?>

<script>
	$(document).ready(function() {
		$("#btnSimpan").click(function() {
			Swal.fire({
				title: "Yakin ingin menyimpan?",
				text: "Pastikan data yang Anda masukkan benar.",
				icon: "question",
				showCancelButton: true,
				confirmButtonText: "Ya, Simpan!",
				cancelButtonText: "Batal"
			}).then((result) => {
				if (result.isConfirmed) {
					$("#formProdiKampus").submit(); // Submit form jika dikonfirmasi
				}
			});
		});
	});
</script>




<div class="bgi-no-repeat bgi-size-contain bgi-position-x-center bgi-position-y-bottom landing-dark-bg"
	style="background-image: url( <?= base_url('assets/media/svg/illustrations/landing.svg') ?>)">
	<!--begin::Header-->
	<div class="landing-header " data-kt-sticky="true" data-kt-sticky-name="landing-header"
		data-kt-sticky-offset="{default: '200px', lg: '300px'}">
		<!--begin::Container-->
		<div class="container ">
			<!--begin::Wrapper-->
			<div class="d-flex align-items-center justify-content-between">
				<!--begin::Logo-->
				<div class="d-flex align-items-center flex-equal">
					<button class="btn btn-icon btn-active-color-primary me-3 d-flex d-lg-none"
						id="kt_landing_menu_toggle">
						<i class="ki-outline ki-abstract-14 fs-2hx"></i>
					</button>
					<a href="<?= site_url('welcome') ?>">
						<img alt="Logo" src="<?php echo base_url('') ?>uploads/Logo-2.png"
							class="logo-default h-30px h-lg-30px" />
						<img alt="Logo" src="<?php echo base_url('') ?>uploads/Logo-2.png"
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
								<img src="<?= base_url('uploads/' . $this->session->userdata('photo')) ?>"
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


	<!-- ==================================================================================================================== -->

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


	<!--begin::Landing hero-->
	<div class="d-flex flex-column flex-center w-100 max-h-20px min-h-lg-20px px-9">
		<!--begin::Heading-->
		<div class="text-center mb-5 mb-lg-10 py-10 py-lg-20">
			<!--begin::Title-->
			<h1 class="text-white lh-base fw-bold fs-2x fs-lg-3x mb-15"> <span
					style="background: linear-gradient(to right, #12CE5D 0%, #FFD80C 100%);-webkit-background-clip: text;-webkit-text-fill-color: transparent;">
					<span id="kt_landing_hero_text">Data Mahasiswa </span><br>

			</h1>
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
<!--end::Header Section-->
<script>
	document.addEventListener('DOMContentLoaded', function() {
		const kode_kec = "<?= $mahasiswa->kode_kec ?>";
		const kode_pt = "<?= $mahasiswa->kode_pt ?>";
		const kode_ps = "<?= $mahasiswa->kode_ps ?>";

		let dataBelumDiisi = [];

		if (!kode_kec) dataBelumDiisi.push("• Kecamatan");
		if (!kode_pt) dataBelumDiisi.push("• Perguruan Tinggi");
		if (!kode_ps) dataBelumDiisi.push("• Program Studi");

		if (dataBelumDiisi.length > 0) {
			Swal.fire({
				icon: 'warning',
				title: 'Profil Belum Lengkap',
				html: `
                    <p>Beberapa data berikut belum diisi:</p>
                    <pre style="text-align: left;">${dataBelumDiisi.join('\n')}</pre>
                    <p>Silakan lengkapi terlebih dahulu.</p>
                `,
				confirmButtonText: 'Isi Sekarang',
				allowOutsideClick: false,
				allowEscapeKey: false
			}).then((result) => {
				if (result.isConfirmed) {
					window.location.href = "<?= site_url('tugas/edit_mahasiswa') ?>";
				}
			});
		}
	});
</script>

<div class="mb-n10 mb-lg-n20 z-index-2">
	<!--begin::Container-->
	<!--begin::Main-->
	<div class="app-main flex-column flex-row-fluid m-20" id="kt_app_main">
		<!--begin::Content wrapper-->
		<div class="d-flex flex-column flex-column-fluid">
			<!--begin::Content-->
			<div id="kt_app_content" class="app-content flex-column-fluid">
				<!--begin::Content container-->
				<div id="kt_app_content_container" class="app-container container-fluid">
					<!-- ✅ Profil Mahasiswa (Disesuaikan dengan Template) -->
					<div class="row gap-4" style="margin-top:-280px;margin-left:-50px;margin-right:-50px">
						<div class="card shadow-sm mb-5">
							<!-- ✅ Header Card -->
							<div class="card-header border-0 pt-5 d-flex justify-content-between align-items-center">
								<h3 class="fw-bold text-gray-900">Detail Profil Mahasiswa</h3>
								<a href="<?= site_url('tugas/edit_mahasiswa') ?>" class="btn btn-sm btn-light-primary">
									<i class="ki-outline ki-pencil fs-5"></i> Edit Profil
								</a>
							</div>
							<div class="card-body p-5">
								<div class="row">
									<!-- ✅ Foto Profil -->
									<div class="col-md-4 text-center mb-4">
										<div class="d-flex justify-content-center align-items-center border shadow-sm"
											style="width: 140px; height: 140px; overflow: hidden; margin: auto;border-radius:20px">
											<img src="<?= base_url('uploads/' . $mahasiswa->photo); ?>"
												style="width: 95%; height: 95%; object-fit: cover;border-radius:20px">
										</div>


										<h4 class="mt-3 fw-bold text-gray-800"><?= $mahasiswa->nama; ?></h4>
										<P class="mt-3 fw-bold text-gray-800">NPK :
											<?= $mahasiswa->nomor_akun_siaga_npk; ?>
										</P>

										<span
											class="badge badge-light-success px-3 py-2"><?= $mahasiswa->status_pernikahan; ?></span>
									</div>
									<!-- ✅ Data Mahasiswa -->
									<div class="col-md-8">
										<div class="row g-4">
											<div class="col-md-6">
												<div class="d-flex align-items-center">
													<i class="bi-person-vcard fs-2 text-primary me-3"></i>
													<div>
														<div class="fw-semibold text-gray-600">NIK</div>
														<div class="fw-bold fs-6 text-gray-800"><?= $mahasiswa->nik; ?>
														</div>
													</div>
												</div>
											</div>
											<div class="col-md-6">
												<div class="d-flex align-items-center">
													<i class="bi-envelope fs-2 text-success me-3"></i>
													<div>
														<div class="fw-semibold text-gray-600">Email</div>
														<div class="fw-bold fs-6 text-gray-800">
															<?= $mahasiswa->email; ?></div>
													</div>
												</div>
											</div>
											<div class="col-md-6">
												<div class="d-flex align-items-center">
													<i class="ki-outline ki-calendar fs-2 text-danger me-3"></i>
													<div>
														<div class="fw-semibold text-gray-600">Tempat,Tanggal Lahir
														</div>
														<div class="fw-bold fs-6 text-gray-800">
															<?= $mahasiswa->tempat_lahir; ?>,<?= date('d F Y', strtotime($mahasiswa->tanggal_lahir)); ?>
														</div>
													</div>
												</div>
											</div>
											<div class="col-md-6">
												<div class="d-flex align-items-center">
													<i class="ki-outline ki-phone fs-2 text-info me-3"></i>
													<div>
														<div class="fw-semibold text-gray-600">Nomor HP</div>
														<div class="fw-bold fs-6 text-gray-800">
															<?= $mahasiswa->nomor_hp; ?></div>
													</div>
												</div>
											</div>
											<div class="col-md-6">
												<div class="d-flex align-items-center">
													<i class="ki-outline ki-map fs-2 text-warning me-3"></i>
													<div>
														<div class="fw-semibold text-gray-600">Alamat</div>
														<div class="fw-bold fs-6 text-gray-800">
															<?= $mahasiswa->alamat; ?></div>
													</div>
												</div>
											</div>
											<div class="col-md-6">
												<div class="d-flex align-items-center">
													<i class="bi-person-heart	text-danger fs-2  me-3"></i>
													<div>
														<div class="fw-semibold text-gray-600">Nama Ayah & Ibu</div>
														<div class="fw-bold fs-6 text-gray-800">
															<?= $mahasiswa->nama_ayah; ?> & <?= $mahasiswa->nama_ibu; ?>
														</div>
													</div>
												</div>
											</div>
											<!-- ✅ Notifikasi -->
											<div
												class=" alert alert-dismissible bg-light-warning d-flex align-items-center justify-content-between mt-5 p-6">
												<div class="d-flex align-items-center">
													<i
														class="ki-outline ki-exclamation-circle fs-2 text-warning me-3"></i>
													<h5 class="fw-bold text-gray-900 mb-0">
														Status: <?= $mahasiswa->status; ?>
														<?php if ($mahasiswa->status == 'Belum Mendaftar'): ?>
															(Data Sudah Tervalidasi)
														<?php endif; ?>
														<p>Catatan : <?= $mahasiswa->catatan; ?></p>
													</h5>
												</div>
												<div class="d-flex gap-2">
													<?php if (!$this->session->userdata('user_id')): ?>
														<a href="<?= site_url('MahasiswaAuth/login') ?>"
															class="btn p-4  btn-sm btn-light-primary ">Login Mahasiswa</a>
														<a href="#" data-bs-toggle="modal" data-bs-target="#modalTambah"
															class="btn p-4  btn-sm btn-light-primary ">Lapor Diri</a>
													<?php else: ?>
														<?php if ($mahasiswa->status == 'menunggu validasi'): ?>
															<a class="btn p-4  btn-sm btn-light-warning " disabled>Menunggu Validasi</a>
														<?php elseif ($mahasiswa->status == 'Belum Mendaftar'): ?>
															<a href="<?= site_url('tugas') ?>" class="btn p-4  btn-sm btn-light-primary ">Daftar
																Sekarang</a>
														<?php elseif ($mahasiswa->status == 'data ditolak'): ?>
															<a href="<?= site_url('tugas') ?>" class="btn p-4  btn-sm btn-light-danger ">Data anda di tolak,Harap Perbaiki</a>
														<?php elseif ($mahasiswa->status == 'Proses Mendaftar'): ?>
															<a href="<?= site_url('tugas') ?>" class="btn p-4  btn-sm btn-light-warning ">Lengkapi
																Data Anda</a>

														<?php elseif ($mahasiswa->status == 'Telah Registrasi'): ?>
															Menunggu Verifikasi nanti baru diVerifikasi oleh Admin

														<?php elseif ($mahasiswa->status == 'Proses Penilaian'): ?>
															<a class="btn p-4  btn-sm btn-light-info ">Proses
																Penilaian</a>
														<?php else: ?>
															<a href="<?= site_url('tugas') ?>" class="btn p-4  btn-sm btn-light-info ">Daftar
																Sekarang</a>
														<?php endif; ?>
													<?php endif; ?>
												</div>

											</div>

										</div>
									</div>
								</div>

								<!-- ✅ Informasi Akademik -->
								<hr class="my-5">
								<h5 class="fw-bold mb-4">Informasi Akademik</h5>
								<div class="row g-4">
									<div class="col-md-3">
										<div class="d-flex align-items-center">
											<i class="bi-building fs-2 text-primary me-3"></i>
											<div>
												<div class="fw-semibold text-gray-600">Nama Sekolah</div>
												<div class="fw-bold fs-6 text-gray-800"><?= $mahasiswa->nama_sekolah; ?>
												</div>
											</div>
										</div>
									</div>
									<div class="col-md-3">
										<div class="d-flex align-items-center">
											<i class="ki-outline ki-book fs-2 text-warning me-3"></i>
											<div>
												<div class="fw-semibold text-gray-600">Kategori ppg</div>
												<div class="fw-bold fs-6 text-gray-800"><?= $mahasiswa->kategori_ppg; ?>
												</div>
											</div>
										</div>
									</div>
									<div class="col-md-3">
										<div class="d-flex align-items-center">
											<i class="ki-outline ki-book fs-2 text-success me-3"></i>
											<div>
												<div class="fw-semibold text-gray-600">Mapel yang Diampu</div>
												<div class="fw-bold fs-6 text-gray-800"><?= $mahasiswa->mapel_diampu; ?>
												</div>
											</div>
										</div>
									</div>
									<div class="col-md-3">
										<div class="d-flex align-items-center">
											<i class="ki-outline ki-calendar fs-2 text-danger me-3"></i>
											<div>
												<div class="fw-semibold text-gray-600">Tahun Lulus Pretest</div>
												<div class="fw-bold fs-6 text-gray-800">
													<?= $mahasiswa->tahun_lulus_pretest; ?></div>
											</div>
										</div>
									</div>
									<div class="col-md-3">
										<div class="d-flex align-items-center">
											<i class="bi-building-check	text-success fs-2  me-3"></i>
											<div>
												<div class="fw-semibold text-gray-600">Jenis Tempat Mengajar</div>
												<div class="fw-bold fs-6 text-gray-800">
													<?= $mahasiswa->jenis_tempat_mengajar; ?>
												</div>
											</div>
										</div>
									</div>
									<div class="col-md-3">
										<div class="d-flex align-items-center">
											<i class="bi-person-badge fs-2 text-primary me-3"></i>
											<div>
												<div class="fw-semibold text-gray-600">Status Kepegawaian</div>
												<div class="fw-bold fs-6 text-gray-800">
													<?= $mahasiswa->status_kepegawaian; ?>
												</div>
											</div>
										</div>
									</div>
									<div class="col-md-3">
										<div class="d-flex align-items-center">
											<i class="bi-calendar-check	text-danger fs-2  me-3"></i>
											<div>
												<div class="fw-semibold text-gray-600">TMT Mengajar</div>
												<div class="fw-bold fs-6 text-gray-800"><?= $mahasiswa->tmt_mengajar; ?>
												</div>
											</div>
										</div>
									</div>
									<div class="col-md-3">
										<div class="d-flex align-items-center">
											<i class="bi-hourglass-split	text-warning fs-2  me-3"></i>
											<div>
												<div class="fw-semibold text-gray-600">Lama Mengajar</div>
												<div class="fw-bold fs-6 text-gray-800">
													<?= $mahasiswa->lama_mengajar; ?>
												</div>
											</div>
										</div>
									</div>
									<div class="col-md-3">
										<div class="d-flex align-items-center">
											<i class="bi-mortarboard text-success fs-2 me-3"></i>
											<div>
												<div class="fw-semibold text-gray-600">Nama kampus</div>
												<div class="fw-bold fs-6 text-gray-800">
													<?= $mahasiswa->nama_kampus; ?>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-3">
										<div class="d-flex align-items-center">
											<i class="bi-book text-primary fs-2 me-3"></i>
											<div>
												<div class="fw-semibold text-gray-600">Prodi S1</div>
												<div class="fw-bold fs-6 text-gray-800">
													<?= $mahasiswa->prodi_s1; ?>
												</div>
											</div>
										</div>
									</div>


								</div>


								<!-- ✅ Dokumen Mahasiswa -->
								<hr class="my-5">
								<h5 class="fw-bold mb-4">Dokumen Mahasiswa</h5>
								<div class="d-flex justify-content-between flex-wrap gap-3">
									<?php
									$dokumen = [
										'Ijazah S1' => $mahasiswa->scan_ijazah_s1,
										'SK Mengajar' => $mahasiswa->scan_sk_mengajar,
										'Pakta Integritas' => $mahasiswa->scan_pakta_integritas,
										'Surat Izin Belajar' => $mahasiswa->scan_surat_izin_belajar,
										'Penyetaraan Ijazah' => $mahasiswa->scan_penyetaraan_ijazah,
										'Foto KTP' => $mahasiswa->foto_ktp,
										'Surat Keterangan Sehat' => $mahasiswa->surat_keterangan_sehat,
									];

									foreach ($dokumen as $label => $file) :
									?>
										<div class="card text-center border shadow-sm p-4 flex-fill">
											<i class="bi bi-file-earmark-text fs-1 text-primary"></i>
											<p class="fw-bold text-dark mt-3"><?= $label; ?></p>
											<?php if ($label == 'Ijazah S1' && !empty($file)): ?>
												<!-- File PDF yang diupload -->
												<a href="<?= base_url('mahasiswa/download_document_by_field/scan_ijazah_s1/' . $mahasiswa->id); ?>"
													class="btn btn-sm btn-light-primary" target="_blank">Lihat File PDF</a>
											<?php elseif (!empty($file)): ?>
												<!-- Link Google Drive -->
												<a href="<?= $file; ?>" class="btn btn-sm btn-light-primary" target="_blank">Lihat File</a>
											<?php else: ?>
												<span class="btn btn-sm btn-secondary disabled">Tidak ada file</span>
											<?php endif; ?>
										</div>
									<?php endforeach; ?>
								</div>


								<!-- ✅ Notifikasi -->
								<div
									class="alert alert-dismissible bg-light-warning d-flex flex-column align-items-start mt-5 p-4">
									<div class="d-flex align-items-center">
										<i class="ki-outline ki-exclamation-circle fs-2 text-warning me-3"></i>
										<h5 class="fw-bold text-gray-900 mb-0">Perhatian!</h5>
									</div>
									<div class="mt-2 text-gray-700">
										Pastikan data Anda selalu diperbarui untuk keperluan akademik. Jika ada
										perubahan, segera lakukan
										<a class="fw-bold text-primary" href="<?= site_url('tugas/edit_mahasiswa') ?>">Edit Profil</a>.
									</div>
								</div>
							</div>
						</div>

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
								background-color: rgba(255, 255, 255, 0.8);
								/* Transparansi 50% */
								backdrop-filter: blur(5px);
							}

							/* PRIMARY BUTTON */
							.custom-btn.primary {
								color: #fff;
								/* Warna teks putih */
								border-color: #007bff;
								background-color: rgba(0, 123, 255, 0.8);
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
								background-color: rgba(40, 167, 69, 0.8);
							}

							.custom-btn.success:hover {
								background-color: #28a745;
								color: #fff;
							}

							/* WARNING BUTTON */
							.custom-btn.warning {
								color: rgb(0, 0, 0);
								/* Warna teks gelap agar kontras */
								border-color: #ffc107;
								background-color: rgba(255, 193, 7, 0.8);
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
								background-color: rgba(220, 53, 69, 0.8);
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
								background-color: rgba(108, 117, 125, 0.8);
							}

							.custom-btn.secondary:hover {
								background-color: #6c757d;
								color: #fff;
							}

							/* Jika tombol dalam keadaan disabled */
							.custom-btn:disabled {
								opacity: 0.8;
								cursor: not-allowed;
							}
						</style>
						<!-- ✅ 60% KANAN: DAFTAR TUGAS -->
						<div class="col-md-12 shadow p-10">
							<div>
								<div
									class="card-header cursor-pointer d-flex justify-content-between align-items-center mb-4">
									<!-- Title di Kiri -->
									<div class="card-title m-0">
										<h1 class="fw-bold m-0">Detail File RPL</h1>
									</div>

									<!-- Total Nilai & Grade di Kanan -->
									<div class="d-flex align-items-center gap-2 ">
										<?php
										$total_nilai = $mahasiswa->total_nilai;
										$grade = "";
										$alert_class = "";

										if ($total_nilai !== null) {
											// Menentukan Grade
											if ($total_nilai >= 85) {
												$grade = "A";
												$alert_class = "alert-success"; // Hijau
											} elseif ($total_nilai >= 70) {
												$grade = "B";
												$alert_class = "alert-primary"; // Biru
											} elseif ($total_nilai >= 55) {
												$grade = "C";
												$alert_class = "alert-info"; // Biru Muda
											} elseif ($total_nilai >= 40) {
												$grade = "D";
												$alert_class = "alert-warning"; // Kuning
											} else {
												$grade = "E";
												$alert_class = "alert-danger"; // Merah
											}
										?>

											<div class="alert <?= $alert_class ?> text-center mt-4">
												<small class="fw-bold m-0">Total Nilai: <?= $total_nilai; ?> (Grade:
													<?= $grade; ?>)</small>
											</div>

										<?php } ?>

										<!-- Tombol di Kanan -->
										<div class="d-flex gap-2">
											<?php if (!$this->session->userdata('user_id')): ?>
												<a href="<?= site_url('MahasiswaAuth/login') ?>"
													class="btn p-4  btn-sm btn-light-primary ">Login Mahasiswa</a>
												<a href="#" data-bs-toggle="modal" data-bs-target="#modalTambah"
													class="btn p-4  btn-sm btn-light-primary ">Lapor Diri</a>
											<?php else: ?>
												<?php if ($mahasiswa->status == 'menunggu validasi'): ?>
													<a class="btn p-4  btn-sm btn-light-warning " disabled>Menunggu Validasi</a>
												<?php elseif ($mahasiswa->status == 'Belum Mendaftar'): ?>
													<a href="<?= site_url('tugas') ?>" class="btn p-4  btn-sm btn-light-primary ">Daftar
														Sekarang</a>
												<?php elseif ($mahasiswa->status == 'data ditolak'): ?>
													<a href="<?= site_url('tugas') ?>" class="btn p-4  btn-sm btn-light-danger ">Data anda di tolak,Harap Perbaiki</a>
												<?php elseif ($mahasiswa->status == 'Proses Mendaftar'): ?>
													<a href="<?= site_url('tugas') ?>" class="btn p-4  btn-sm btn-light-warning ">Lengkapi
														Data Anda</a>

												<?php elseif ($mahasiswa->status == 'Telah Registrasi'): ?>
													<a href="<?= site_url('tugas') ?>" class="btn p-4  btn-sm btn-light-success ">Data Anda Berhasil Didaftarkan</a>

												<?php elseif ($mahasiswa->status == 'Proses Penilaian'): ?>
													<a class="btn p-4  btn-sm btn-light-info ">Proses
														Penilaian</a>
												<?php else: ?>
													<a href="<?= site_url('tugas') ?>" class="btn p-4  btn-sm btn-light-info ">Daftar
														Sekarang</a>
												<?php endif; ?>
											<?php endif; ?>
										</div>
									</div>
								</div>




								<div class="card-body">

									<?php if (!empty($tugas)): ?>
										<?php
										$current_step = 0;
										foreach ($tugas as $index => $t):
											// Jika step berubah, tampilkan judul step baru
											if ($current_step != $t->step):
												$current_step = $t->step;
										?>
												<h5 class="mt-4 fs-3 text-primary">Step <?= $t->step; ?>:
													<?= $titles[$t->step] ?? "Step " . $t->step; ?>
												</h5>
												<div class="row">
												<?php endif; ?>

												<!-- ✅ Tampilan tugas berbentuk persegi -->
												<div class="col-md-3 mb-3">
													<div class="card text-center">
														<div class="card-body">
															<p class="text-muted">
																Tahun Ajar: <?= $t->tahun_ajar; ?><br>
																Semester: <?= $t->semester; ?>
															</p>
															<a href="<?= $t->link; ?>" class="btn btn-primary btn-sm"
																target="_blank">Lihat
																File</a>
														</div>
													</div>
												</div>

												<?php
												// Tutup div row setiap 4 tugas
												if (($index + 1) % 4 == 0):
												?>
												</div>
												<div class="row">
												<?php endif; ?>

											<?php endforeach; ?>
												</div> <!-- Tutup row terakhir -->

											<?php else: ?>
												<div class="alert alert-warning text-center">
													Belum ada tugas yang diunggah.
												</div>
											<?php endif; ?>

								</div>
							</div>
						</div>


					</div>
				</div>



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
</div>

<!--end::Content-->
</div>
<!--end::Content wrapper-->
</div>
<!--end::How It Works Section-->

<!--end::Wrapper-->

</div>
<!--end:::Main-->


<?php include APPPATH . 'views/front-end/bagan/footer.php'; ?>
