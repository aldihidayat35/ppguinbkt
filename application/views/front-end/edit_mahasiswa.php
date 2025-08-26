<?php include APPPATH . 'views/front-end/bagan/header.php'; ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
	<?php if ($this->session->flashdata('error')): ?>
		Swal.fire({
			icon: 'error',
			title: 'Error',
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
						<a href="<?= site_url('MahasiswaAuth/login') ?>" class="btn btn-success">Login</a>
					<?php else: ?>
						<div class="dropdown">
							<button class="btn btn-light btn-sm dropdown-toggle" type="button" id="userDropdown"
								data-bs-toggle="dropdown" aria-expanded="false">
								<img src="<?= base_url('uploads/' . $this->session->userdata('photo')) ?>"
									class="rounded-circle" width="30" height="30">
								<?= $this->session->userdata('nama') ?>
							</button>
							<ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
								<li><a class="dropdown-item" href="<?= site_url('tugas/semua_tugas') ?>">Data Saya</a></li>
								<li><hr class="dropdown-divider"></li>
								<li><a class="dropdown-item text-danger" href="<?= site_url('MahasiswaAuth/logout') ?>">Logout</a></li>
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

	<!--begin::Landing hero-->
	<div class="d-flex flex-column flex-center w-100 max-h-20px min-h-lg-20px px-9">
		<!--begin::Heading-->
		<div class="text-center mb-5 mb-lg-10 py-10 py-lg-20">
			<!--begin::Title-->
			<h1 class="text-white lh-base fw-bold fs-2x fs-lg-3x mb-15">
				<span style="background: linear-gradient(to right, #12CE5D 0%, #FFD80C 100%);-webkit-background-clip: text;background-clip: text;-webkit-text-fill-color: transparent;">
					<span id="kt_landing_hero_text">Edit Data Mahasiswa</span><br>
				</span>
			</h1>
		</div>
		<!--end::Heading-->
	</div>
	<!--end::Landing hero-->
</div>

<!--begin::Curve bottom-->
<div class="landing-curve landing-dark-color mb-10 mb-lg-20">
	<svg viewBox="15 12 1470 48" fill="none" xmlns="http://www.w3.org/2000/svg">
		<path
			d="M0 11C3.93573 11.3356 7.85984 11.6689 11.7725 12H1488.16C1492.1 11.6689 1496.04 11.3356 1500 11V12H1488.16C913.668 60.3476 586.282 60.6117 11.7725 12H0V11Z"
			fill="currentColor"></path>
	</svg>
</div>
<!--end::Curve bottom-->

<!-- Edit Form Container -->
<div class="mb-n10 mb-lg-n20 z-index-2">
	<div class="app-main flex-column flex-row-fluid m-20" id="kt_app_main">
		<div class="d-flex flex-column flex-column-fluid">
			<div id="kt_app_content" class="app-content flex-column-fluid">
				<div id="kt_app_content_container" class="app-container container-fluid">
					
					<!-- Form Card -->
					<div class="row gap-4" style="margin-top:-280px;margin-left:-50px;margin-right:-50px">
						<div class="card shadow-sm mb-5">
							
							<!-- Header Card -->
							<div class="card-header border-0 pt-5 d-flex justify-content-between align-items-center">
								<h3 class="fw-bold text-gray-900">
									<i class="ki-outline ki-pencil fs-2 text-primary me-3"></i>
									Edit Data Mahasiswa
								</h3>
								<a href="<?= site_url('tugas/semua_tugas') ?>" class="btn btn-sm btn-light-secondary">
									<i class="ki-outline ki-arrow-left fs-5"></i> Kembali
								</a>
							</div>

							<!-- Form Body -->
							<div class="card-body p-5">
								<form action="<?= site_url('mahasiswa/updateFront/' . $mahasiswa->id) ?>" method="POST" enctype="multipart/form-data">
									<input type="hidden" name="id" value="<?= $mahasiswa->id ?>">

									<!-- Data Pribadi Section -->
									<div class="separator separator-dashed my-5"></div>
									<h4 class="fw-bold text-gray-900 mb-4">
										<i class="ki-outline ki-user fs-2 text-primary me-3"></i>
										Data Pribadi
									</h4>
									
									<div class="row">
										<div class="col-md-6 mb-3">
											<label class="form-label fw-semibold">NIK</label>
											<input type="text" name="nik" class="form-control form-control-lg" value="<?= $mahasiswa->nik ?>" readonly>
										</div>
										<div class="col-md-6 mb-3">
											<label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
											<input type="text" name="nama" class="form-control form-control-lg" value="<?= $mahasiswa->nama ?>" required>
										</div>
									</div>

									<div class="row">
										<div class="col-md-12 mb-3">
											<label class="form-label fw-semibold">Nomor Akun Siaga / NPK <span class="text-danger">*</span></label>
											<input type="text" name="nomor_akun_siaga_npk" value="<?= $mahasiswa->nomor_akun_siaga_npk ?>" class="form-control form-control-lg" required>
										</div>
									</div>

									<div class="row">
										<div class="col-md-6 mb-3">
											<label class="form-label fw-semibold">Tempat Lahir <span class="text-danger">*</span></label>
											<input type="text" name="tempat_lahir" class="form-control form-control-lg" value="<?= $mahasiswa->tempat_lahir ?>" required>
										</div>
										<div class="col-md-6 mb-3">
											<label class="form-label fw-semibold">Tanggal Lahir <span class="text-danger">*</span></label>
											<input type="date" name="tanggal_lahir" class="form-control form-control-lg" value="<?= $mahasiswa->tanggal_lahir ?>" required>
										</div>
									</div>

									<div class="mb-3">
										<label class="form-label fw-semibold">Alamat <span class="text-danger">*</span></label>
										<textarea name="alamat" class="form-control form-control-lg" rows="3" required><?= $mahasiswa->alamat ?></textarea>
									</div>

									<div class="row">
										<div class="col-md-6 mb-3">
											<label class="form-label fw-semibold">Kode Kecamatan</label>
											<input type="text" name="kode_kec" class="form-control form-control-lg" value="<?= $mahasiswa->kode_kec ?>" readonly>
										</div>
										<div class="col-md-6 mb-3">
											<label class="form-label fw-semibold">Nomor HP <span class="text-danger">*</span></label>
											<input type="text" name="nomor_hp" class="form-control form-control-lg" value="<?= $mahasiswa->nomor_hp ?>" required>
										</div>
									</div>

									<div class="row">
										<div class="col-md-6 mb-3">
											<label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
											<input type="email" name="email" class="form-control form-control-lg" value="<?= $mahasiswa->email ?>" required>
										</div>
										<div class="col-md-6 mb-3">
											<label class="form-label fw-semibold">Password</label>
											<input type="password" name="password" class="form-control form-control-lg" placeholder="Kosongkan jika tidak ingin mengubah">
											<small class="text-muted">Kosongkan jika tidak ingin mengubah password</small>
										</div>
									</div>

									<!-- Pas Foto Section -->
									<div class="separator separator-dashed my-5"></div>
									<h4 class="fw-bold text-gray-900 mb-4">
										<i class="ki-outline ki-picture fs-2 text-success me-3"></i>
										Pas Foto
									</h4>

									<div class="row">
										<div class="col-md-6 mb-3">
											<label class="form-label fw-semibold">Upload Pas Foto</label>
											<input type="file" name="photo" id="inputFoto" class="form-control form-control-lg" accept=".jpg,.jpeg,.png">
											<small class="text-muted">Format: JPG, JPEG, PNG. Maksimal 2MB</small>
											<?php if (!empty($mahasiswa->photo)): ?>
												<div class="mt-2">
													<small class="text-muted">Foto saat ini: 
														<a href="<?= base_url('uploads/' . $mahasiswa->photo) ?>" target="_blank" class="text-primary">Lihat Foto</a>
													</small>
												</div>
											<?php endif; ?>
										</div>
										<div class="col-md-6 mb-3">
											<label class="form-label fw-semibold">Preview Foto</label>
											<div class="text-center">
												<img id="previewFoto" 
													src="<?= !empty($mahasiswa->photo) ? base_url('uploads/' . $mahasiswa->photo) : base_url('assets/media/avatars/blank.png') ?>" 
													class="img-fluid border rounded" 
													style="width: 150px; height: 150px; object-fit: cover;">
											</div>
										</div>
									</div>

									<!-- Data Akademik & Pekerjaan Section -->
									<div class="separator separator-dashed my-5"></div>
									<h4 class="fw-bold text-gray-900 mb-4">
										<i class="ki-outline ki-book fs-2 text-warning me-3"></i>
										Data Akademik & Pekerjaan
									</h4>

									<div class="row">
										<div class="col-md-4 mb-3">
											<label class="form-label fw-semibold">Jenis Tempat Mengajar <span class="text-danger">*</span></label>
											<select name="jenis_tempat_mengajar" class="form-select form-select-lg" required>
												<option value="">-- Pilih Jenis Tempat --</option>
												<option value="TK/RA" <?= $mahasiswa->jenis_tempat_mengajar == "TK/RA" ? "selected" : "" ?>>TK/RA</option>
												<option value="SD/MI" <?= $mahasiswa->jenis_tempat_mengajar == "SD/MI" ? "selected" : "" ?>>SD/MI</option>
												<option value="SMP/MTS/PONPES" <?= $mahasiswa->jenis_tempat_mengajar == "SMP/MTS/PONPES" ? "selected" : "" ?>>SMP/MTS/PONPES</option>
												<option value="SMA/MA/PONPES" <?= $mahasiswa->jenis_tempat_mengajar == "SMA/MA/PONPES" ? "selected" : "" ?>>SMA/MA/PONPES</option>
											</select>
										</div>
										<div class="col-md-4 mb-3">
											<label class="form-label fw-semibold">Kategori PPG <span class="text-danger">*</span></label>
											<select class="form-select form-select-lg" name="kategori_ppg" required>
												<option value="">-- Pilih Kategori --</option>
												<option value="Mengajar di sekolah umum" <?= ($mahasiswa->kategori_ppg == "Mengajar di sekolah umum") ? 'selected' : '' ?>>Mengajar di sekolah umum</option>
												<option value="Mengajar di madrasah" <?= ($mahasiswa->kategori_ppg == "Mengajar di madrasah") ? 'selected' : '' ?>>Mengajar di madrasah</option>
											</select>
										</div>
										<div class="col-md-4 mb-3">
											<label class="form-label fw-semibold">Nama Sekolah <span class="text-danger">*</span></label>
											<input type="text" name="nama_sekolah" class="form-control form-control-lg" value="<?= $mahasiswa->nama_sekolah ?>" required>
										</div>
									</div>

									<div class="row">
										<div class="col-md-6 mb-3">
											<label class="form-label fw-semibold">Status Kepegawaian <span class="text-danger">*</span></label>
											<select name="status_kepegawaian" class="form-select form-select-lg" required>
												<option value="">-- Pilih Status --</option>
												<option value="PNS/PPPK" <?= $mahasiswa->status_kepegawaian == "PNS/PPPK" ? "selected" : "" ?>>PNS/PPPK</option>
												<option value="Guru Tetap Yayasan" <?= $mahasiswa->status_kepegawaian == "Guru Tetap Yayasan" ? "selected" : "" ?>>Guru Tetap Yayasan</option>
												<option value="Guru Tidak Tetap" <?= $mahasiswa->status_kepegawaian == "Guru Tidak Tetap" ? "selected" : "" ?>>Guru Tidak Tetap</option>
												<option value="Lainnya" <?= $mahasiswa->status_kepegawaian == "Lainnya" ? "selected" : "" ?>>Lainnya</option>
											</select>
										</div>
										<div class="col-md-6 mb-3">
											<label class="form-label fw-semibold">Mata Pelajaran yang Diampu <span class="text-danger">*</span></label>
											<select name="mapel_diampu" class="form-select form-select-lg" required>
												<option value="">-- Pilih Mata Pelajaran --</option>
												<option value="PAI" <?= ($mahasiswa->mapel_diampu == "PAI") ? 'selected' : '' ?>>PAI</option>
												<option value="Akidah Akhlak" <?= ($mahasiswa->mapel_diampu == "Akidah Akhlak") ? 'selected' : '' ?>>Akidah Akhlak</option>
												<option value="Quran Hadist" <?= ($mahasiswa->mapel_diampu == "Quran Hadist") ? 'selected' : '' ?>>Quran Hadist</option>
												<option value="Fikih" <?= ($mahasiswa->mapel_diampu == "Fikih") ? 'selected' : '' ?>>Fikih</option>
												<option value="SKI" <?= ($mahasiswa->mapel_diampu == "SKI") ? 'selected' : '' ?>>SKI</option>
												<option value="PGMI" <?= ($mahasiswa->mapel_diampu == "PGMI") ? 'selected' : '' ?>>PGMI</option>
												<option value="PGRA" <?= ($mahasiswa->mapel_diampu == "PGRA") ? 'selected' : '' ?>>PGRA</option>
											</select>
										</div>
									</div>

									<div class="row">
										<div class="col-md-4 mb-3">
											<label class="form-label fw-semibold">Tahun Lulus Pretest PPG <span class="text-danger">*</span></label>
											<input type="number" name="tahun_lulus_pretest" class="form-control form-control-lg" value="<?= $mahasiswa->tahun_lulus_pretest ?>" required>
										</div>
										<div class="col-md-4 mb-3">
											<label class="form-label fw-semibold">TMT Mengajar <span class="text-danger">*</span></label>
											<input type="date" name="tmt_mengajar" class="form-control form-control-lg" value="<?= $mahasiswa->tmt_mengajar ?>" required>
										</div>
										<div class="col-md-4 mb-3">
											<label class="form-label fw-semibold">Lama Mengajar (tahun) <span class="text-danger">*</span></label>
											<input type="number" name="lama_mengajar" class="form-control form-control-lg" value="<?= $mahasiswa->lama_mengajar ?>" required>
										</div>
									</div>

									<!-- Data Perguruan Tinggi Section -->
									<div class="separator separator-dashed my-5"></div>
									<h4 class="fw-bold text-gray-900 mb-4">
										<i class="ki-outline ki-graduation-cap fs-2 text-info me-3"></i>
										Data Perguruan Tinggi
									</h4>

									<div class="row">
										<div class="col-md-6 mb-3">
											<label class="form-label fw-semibold">Kode Perguruan Tinggi</label>
											<input type="text" name="kode_pt" class="form-control form-control-lg" value="<?= $mahasiswa->kode_pt ?>" readonly>
										</div>
										<div class="col-md-6 mb-3">
											<label class="form-label fw-semibold">Nama Kampus <span class="text-danger">*</span></label>
											<input type="text" name="nama_kampus" class="form-control form-control-lg" value="<?= $mahasiswa->nama_kampus ?>" required>
										</div>
									</div>

									<div class="row">
										<div class="col-md-6 mb-3">
											<label class="form-label fw-semibold">Kode Program Studi</label>
											<input type="text" name="kode_ps" class="form-control form-control-lg" value="<?= $mahasiswa->kode_ps ?>" readonly>
										</div>
										<div class="col-md-6 mb-3">
											<label class="form-label fw-semibold">Program Studi S1 <span class="text-danger">*</span></label>
											<input type="text" name="prodi_s1" class="form-control form-control-lg" value="<?= $mahasiswa->prodi_s1 ?>" required>
										</div>
									</div>

									<!-- Data Keluarga Section -->
									<div class="separator separator-dashed my-5"></div>
									<h4 class="fw-bold text-gray-900 mb-4">
										<i class="ki-outline ki-people fs-2 text-danger me-3"></i>
										Data Keluarga
									</h4>

									<div class="row">
										<div class="col-md-4 mb-3">
											<label class="form-label fw-semibold">Nama Ayah <span class="text-danger">*</span></label>
											<input type="text" name="nama_ayah" class="form-control form-control-lg" value="<?= $mahasiswa->nama_ayah ?>" required>
										</div>
										<div class="col-md-4 mb-3">
											<label class="form-label fw-semibold">Nama Ibu <span class="text-danger">*</span></label>
											<input type="text" name="nama_ibu" class="form-control form-control-lg" value="<?= $mahasiswa->nama_ibu ?>" required>
										</div>
										<div class="col-md-4 mb-3">
											<label class="form-label fw-semibold">Status Pernikahan <span class="text-danger">*</span></label>
											<select name="status_pernikahan" class="form-select form-select-lg" required>
												<option value="">-- Pilih Status --</option>
												<option value="Belum Menikah" <?= $mahasiswa->status_pernikahan == "Belum Menikah" ? "selected" : "" ?>>Belum Menikah</option>
												<option value="Menikah" <?= $mahasiswa->status_pernikahan == "Menikah" ? "selected" : "" ?>>Menikah</option>
												<option value="Duda/Janda" <?= $mahasiswa->status_pernikahan == "Duda/Janda" ? "selected" : "" ?>>Duda/Janda</option>
											</select>
										</div>
									</div>

									<!-- Upload Dokumen Section -->
									<div class="separator separator-dashed my-5"></div>
									<h4 class="fw-bold text-gray-900 mb-4">
										<i class="ki-outline ki-folder fs-2 text-success me-3"></i>
										Upload Dokumen
									</h4>

									<!-- Scan Ijazah S-1 -->
									<div class="mb-3">
										<label class="form-label fw-semibold">Scan Ijazah S-1 (PDF/JPG/PNG) <span class="text-danger">*</span></label>
										<div class="file-upload-container">
											<input type="file" name="scan_ijazah_s1" id="scan_ijazah_s1" accept=".pdf,.jpg,.jpeg,.png" <?= empty($mahasiswa->scan_ijazah_s1) ? 'required' : '' ?>>
											<label for="scan_ijazah_s1" class="file-upload-label">
												<i class="ki-outline ki-file-up fs-2x text-primary mb-3"></i>
												<div class="fw-bold text-gray-800 mb-2">Klik untuk memilih file atau drag & drop</div>
												<div class="text-muted">Format: PDF, JPG, JPEG, PNG. Maksimal 5MB</div>
												<div id="scan_ijazah_filename" class="mt-2 text-success fw-bold" style="display: none;"></div>
											</label>
										</div>
										<?php if (!empty($mahasiswa->scan_ijazah_s1)): ?>
											<div class="mt-2 p-3 bg-light-success rounded">
												<small class="text-success fw-bold">✓ File saat ini tersedia</small><br>
												<a href="<?= base_url('mahasiswa/download_document_by_field/scan_ijazah_s1/' . $mahasiswa->id); ?>" target="_blank" class="btn btn-sm btn-light-success mt-1">
													<i class="ki-outline ki-file-down fs-6"></i> Unduh / Lihat File
												</a>
												<div class="text-muted mt-1">Upload file baru jika ingin mengubah</div>
											</div>
										<?php endif; ?>
									</div>

									<!-- Dokumen Google Drive -->
									<div class="row">
										<div class="col-md-6 mb-3">
											<label class="form-label fw-semibold">Scan SK Mengajar (2 Tahun Terakhir) <span class="text-danger">*</span></label>
											<input type="url" name="scan_sk_mengajar" class="form-control form-control-lg" value="<?= $mahasiswa->scan_sk_mengajar ?>" required placeholder="https://drive.google.com/...">
											<small class="text-muted">Link Google Drive</small>
										</div>
										<div class="col-md-6 mb-3">
											<label class="form-label fw-semibold">Scan Pakta Integritas <span class="text-danger">*</span></label>
											<input type="url" name="scan_pakta_integritas" class="form-control form-control-lg" value="<?= $mahasiswa->scan_pakta_integritas ?>" required placeholder="https://drive.google.com/...">
											<small class="text-muted">Link Google Drive</small>
										</div>
									</div>

									<div class="row">
										<div class="col-md-6 mb-3">
											<label class="form-label fw-semibold">Scan Surat Izin Belajar <span class="text-danger">*</span></label>
											<input type="url" name="scan_surat_izin_belajar" class="form-control form-control-lg" value="<?= $mahasiswa->scan_surat_izin_belajar ?>" required placeholder="https://drive.google.com/...">
											<small class="text-muted">Link Google Drive</small>
										</div>
										<div class="col-md-6 mb-3">
											<label class="form-label fw-semibold">Scan Penyetaraan Ijazah</label>
											<input type="url" name="scan_penyetaraan_ijazah" class="form-control form-control-lg" value="<?= $mahasiswa->scan_penyetaraan_ijazah ?>" placeholder="https://drive.google.com/...">
											<small class="text-muted">Link Google Drive (Jika lulusan luar negeri)</small>
										</div>
									</div>

									<div class="row">
										<div class="col-md-6 mb-3">
											<label class="form-label fw-semibold">Foto KTP <span class="text-danger">*</span></label>
											<input type="url" name="foto_ktp" class="form-control form-control-lg" value="<?= $mahasiswa->foto_ktp ?>" required placeholder="https://drive.google.com/...">
											<small class="text-muted">Link Google Drive</small>
										</div>
										<div class="col-md-6 mb-3">
											<label class="form-label fw-semibold">Surat Keterangan Sehat <span class="text-danger">*</span></label>
											<input type="url" name="surat_keterangan_sehat" class="form-control form-control-lg" value="<?= $mahasiswa->surat_keterangan_sehat ?>" required placeholder="https://drive.google.com/...">
											<small class="text-muted">Link Google Drive</small>
										</div>
									</div>

									<!-- Submit Button -->
									<div class="separator separator-dashed my-5"></div>
									<div class="d-flex justify-content-between">
										<a href="<?= site_url('tugas/semua_tugas') ?>" class="btn btn-light-secondary btn-lg">
											<i class="ki-outline ki-arrow-left fs-5"></i> Batal
										</a>
										<button type="submit" class="btn btn-primary btn-lg" id="btnSimpan">
											<i class="ki-outline ki-check fs-5"></i> Simpan Perubahan
										</button>
									</div>

								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- JavaScript untuk preview foto dan validasi -->
<script>
	// Preview foto
	document.addEventListener('DOMContentLoaded', function() {
		const input = document.getElementById('inputFoto');
		const previewImg = document.getElementById('previewFoto');
		
		if (input && previewImg) {
			input.addEventListener('change', function(e) {
				const file = e.target.files && e.target.files[0];
				if (!file) return;
				
				// Validasi ukuran file (2MB)
				if (file.size > 2 * 1024 * 1024) {
					Swal.fire({
						title: "File Terlalu Besar!",
						text: "Ukuran file maksimal 2MB",
						icon: "error",
						confirmButtonText: "OK"
					});
					this.value = "";
					return;
				}
				
				const reader = new FileReader();
				reader.onload = () => {
					previewImg.src = reader.result;
				};
				reader.readAsDataURL(file);
			});
		}

		// Handle drag and drop untuk scan ijazah
		const scanIjazahInput = document.getElementById('scan_ijazah_s1');
		const scanIjazahLabel = document.querySelector('label[for="scan_ijazah_s1"]');
		const filenameDisplay = document.getElementById('scan_ijazah_filename');
		
		if (scanIjazahInput && scanIjazahLabel) {
			// Prevent default drag behaviors
			['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
				scanIjazahLabel.addEventListener(eventName, preventDefaults, false);
				document.body.addEventListener(eventName, preventDefaults, false);
			});

			// Highlight drop area when item is dragged over it
			['dragenter', 'dragover'].forEach(eventName => {
				scanIjazahLabel.addEventListener(eventName, highlight, false);
			});

			['dragleave', 'drop'].forEach(eventName => {
				scanIjazahLabel.addEventListener(eventName, unhighlight, false);
			});

			// Handle dropped files
			scanIjazahLabel.addEventListener('drop', handleDrop, false);

			// Handle file selection via input
			scanIjazahInput.addEventListener('change', function(e) {
				handleFiles(this.files);
			});

			function preventDefaults(e) {
				e.preventDefault();
				e.stopPropagation();
			}

			function highlight(e) {
				scanIjazahLabel.classList.add('dragover');
			}

			function unhighlight(e) {
				scanIjazahLabel.classList.remove('dragover');
			}

			function handleDrop(e) {
				const dt = e.dataTransfer;
				const files = dt.files;
				
				// Set files to input
				scanIjazahInput.files = files;
				handleFiles(files);
			}

			function handleFiles(files) {
				if (files.length > 0) {
					const file = files[0];
					
					// Validasi tipe file
					const allowedTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
					if (!allowedTypes.includes(file.type)) {
						Swal.fire({
							title: "Format File Tidak Valid!",
							text: "Hanya file PDF, JPG, JPEG, dan PNG yang diperbolehkan",
							icon: "error",
							confirmButtonText: "OK"
						});
						scanIjazahInput.value = "";
						filenameDisplay.style.display = 'none';
						return;
					}
					
					// Validasi ukuran file (5MB)
					if (file.size > 5 * 1024 * 1024) {
						Swal.fire({
							title: "File Terlalu Besar!",
							text: "Ukuran file maksimal 5MB",
							icon: "error",
							confirmButtonText: "OK"
						});
						scanIjazahInput.value = "";
						filenameDisplay.style.display = 'none';
						return;
					}
					
					// Tampilkan nama file
					filenameDisplay.textContent = `✓ File dipilih: ${file.name}`;
					filenameDisplay.style.display = 'block';
				} else {
					filenameDisplay.style.display = 'none';
				}
			}
		}
	});

	// Validasi Google Drive URL
	document.addEventListener("DOMContentLoaded", function() {
		document.querySelectorAll('input[type="url"]').forEach(input => {
			input.addEventListener("blur", function() {
				if (this.value && this.hasAttribute('required')) {
					const pattern = /^https:\/\/drive\.google\.com\/.+/;
					if (!pattern.test(this.value)) {
						Swal.fire({
							title: "❌ Link Tidak Valid!",
							text: "Pastikan Anda memasukkan link yang berasal dari Google Drive!",
							icon: "error",
							confirmButtonText: "OK"
						});
						this.focus();
					}
				}
			});
		});
	});

	// Konfirmasi simpan
	document.getElementById('btnSimpan').addEventListener('click', function(e) {
		e.preventDefault();
		
		Swal.fire({
			title: "Konfirmasi Penyimpanan",
			text: "Apakah Anda yakin ingin menyimpan perubahan data?",
			icon: "question",
			showCancelButton: true,
			confirmButtonText: "Ya, Simpan!",
			cancelButtonText: "Batal",
			confirmButtonColor: "#3085d6",
			cancelButtonColor: "#d33"
		}).then((result) => {
			if (result.isConfirmed) {
				// Show loading
				Swal.fire({
					title: 'Menyimpan...',
					text: 'Sedang memproses data Anda',
					allowOutsideClick: false,
					allowEscapeKey: false,
					didOpen: () => {
						Swal.showLoading()
					}
				});
				
				// Submit form
				document.querySelector('form').submit();
			}
		});
	});
</script>

<style>
	.file-upload-container {
		position: relative;
		overflow: hidden;
		display: inline-block;
		width: 100%;
	}
	
	.file-upload-container input[type=file] {
		position: absolute;
		left: -9999px;
	}
	
	.file-upload-label {
		border: 2px dashed #ddd;
		border-radius: 8px;
		padding: 30px;
		text-align: center;
		cursor: pointer;
		transition: all 0.3s ease;
		background: #f8f9fa;
	}
	
	.file-upload-label:hover {
		border-color: #007bff;
		background: #e3f2fd;
	}
	
	.file-upload-label.dragover {
		border-color: #28a745;
		background: #d4edda;
	}
	
	.form-control-lg {
		border-radius: 8px;
		border: 1px solid #e1e5e9;
		padding: 12px 16px;
	}
	
	.form-control-lg:focus {
		border-color: #007bff;
		box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
	}
	
	.btn-lg {
		padding: 12px 24px;
		font-size: 16px;
	}
	
	.separator {
		border-color: #e1e5e9;
	}
	
	.card {
		box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
		border: none;
		border-radius: 12px;
	}
	
	.card-header {
		background: #f8f9fa;
		border-bottom: 1px solid #e1e5e9;
		border-radius: 12px 12px 0 0 !important;
	}
	
	.preview-container {
		border: 2px solid #e1e5e9;
		border-radius: 8px;
		padding: 8px;
		background: #f8f9fa;
	}
	
	.form-label {
		color: #495057;
		margin-bottom: 8px;
	}
	
	.text-danger {
		color: #dc3545 !important;
	}
	
	.required-field {
		border-left: 3px solid #007bff;
		padding-left: 15px;
	}
</style>

<?php include APPPATH . 'views/front-end/bagan/footer.php'; ?>
