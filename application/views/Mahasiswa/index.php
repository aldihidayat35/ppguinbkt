<?php
// file: application/views/mahasiswa/index.php
?>
<?php include APPPATH . 'views/bagan/header.php'; ?>

<!-- ========================= Styles ========================= -->
<link rel="stylesheet" href="<?= base_url('assets/plugins/custom/datatables/datatables.bundle.css') ?>" onerror="this.onerror=null;this.href='https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css';">
<link rel="stylesheet" href="<?= base_url('assets/plugins/custom/datatables/responsive.bootstrap5.min.css') ?>" onerror="this.onerror=null;this.href='https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css';">
<style>
	.dataTables_filter {
		display: none !important
	}

	.btn-icon {
		width: 36px;
		height: 36px;
		padding: 0;
		display: flex;
		align-items: center;
		justify-content: center;
		border-radius: 6px;
		transition: .15s;
		position: relative
	}

	.btn-icon i {
		margin: 0 !important;
		transition: .15s
	}

	.btn-icon:hover {
		transform: translateY(-1px);
		box-shadow: 0 4px 8px rgba(0, 0, 0, .15)
	}

	.btn-icon:hover i {
		transform: scale(1.1)
	}

	.row-number {
		font-weight: 600;
		color: #6c757d;
		background: #f8f9fa;
		border-radius: 4px;
		padding: 4px 8px;
		font-size: .8rem;
		min-width: 32px;
		text-align: center;
		display: inline-block
	}

	.table-responsive {
		overflow-x: auto
	}

	@media (max-width:768px) {
		.table-responsive table {
			min-width: 800px
		}

		.d-flex.gap-1 {
			gap: 2px !important
		}

		.btn-icon {
			width: 28px;
			height: 28px
		}
	}

	.dtr-control {
		position: relative;
		cursor: pointer
	}

	.dtr-control:before {
		background: #3699ff;
		border-radius: 50%;
		box-shadow: 0 0 3px #ddd;
		content: '+';
		color: #fff;
		font-weight: 700;
		height: 1em;
		left: 50%;
		line-height: 1em;
		margin-left: -.5em;
		margin-top: -.5em;
		position: absolute;
		text-align: center;
		top: 50%;
		width: 1em
	}

	.dtr-control.dtr-expanded:before {
		content: '-';
		background: #f1416c
	}

	@media print {

		.btn,
		.card-toolbar,
		.dropdown,
		.modal {
			display: none !important
		}

		.card-header {
			border-bottom: 1px solid #000;
			margin-bottom: 20px
		}

		table {
			border-collapse: collapse;
			width: 100%
		}

		table,
		th,
		td {
			border: 1px solid #000
		}

		th,
		td {
			padding: 8px;
			text-align: left
		}

		.text-center {
			text-align: center !important
		}
	}

	/* compact action labels */
	.action-buttons {
		display: flex;
		flex-wrap: wrap;
		gap: .5rem
	}

	.action-btn {
		position: relative;
		white-space: nowrap
	}

	.action-btn .btn-label {
		display: none
	}

	.action-btn:hover .btn-label {
		display: inline-block;
		margin-left: 6px
	}
</style>

<!-- ========================= Flash & CSRF ========================= -->
<script>
	const FLASH_ERROR = <?= json_encode($this->session->flashdata('error') ?: null) ?>;
	const FLASH_SUCCESS = <?= json_encode($this->session->flashdata('success') ?: null) ?>;
	const CSRF_NAME = <?= json_encode($this->security->get_csrf_token_name()) ?>;
	let CSRF_HASH = <?= json_encode($this->security->get_csrf_hash()) ?>;
</script>

<!--begin::Main-->
<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
	<div class="d-flex flex-column flex-column-fluid">
		<div id="kt_app_content" class="app-content flex-column-fluid">
			<div id="kt_app_content_container" class="app-container container-fluid">
				<div class="card card-flush">
					<div class="card-header align-items-center py-5 gap-2 gap-md-5">
						<div class="card-title">
							<h3 class="card-title align-items-start flex-column ">
								<span class="card-label fw-bold text-gray-900 fs-2">Daftar Mahasiswa Lapor Diri</span>
								<span class="text-gray-500 mt-1 fw-semibold fs-6" id="totalInfo">Total <?= count($mahasiswa); ?> Mahasiswa</span>
							</h3>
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

						<div class="card-toolbar d-flex flex-wrap gap-3">
							<form method="GET" action="<?= base_url('mahasiswa/index') ?>" id="filter-form" class="d-flex flex-wrap gap-3 align-items-center">
								<div class="d-flex align-items-center">
									<div class="text-muted fs-7 me-2">Tahun Ajar</div>
									<select name="tahun_ajar_id" id="filter-tahun-ajar" class="form-select form-select-sm" style="min-width:150px;">
										<option value="">Pilih Tahun Ajar</option>
										<?php if (isset($tahun_ajar_list)): foreach ($tahun_ajar_list as $ta): ?>
												<option value="<?= $ta->id ?>" <?= ($selected_tahun_ajar == $ta->id) ? 'selected' : '' ?>><?= $ta->label ?> <?= $ta->is_active ? '(Aktif)' : '' ?></option>
										<?php endforeach;
										endif; ?>
									</select>
								</div>
								<div class="d-flex align-items-center">
									<div class="text-muted fs-7 me-2">Batch</div>
									<select name="batch_id" id="filter-batch" class="form-select form-select-sm" style="min-width:150px;">
										<option value="">Pilih Batch</option>
										<?php if (isset($batch_list)): foreach ($batch_list as $batch): ?>
												<option value="<?= $batch->id ?>" <?= ($selected_batch == $batch->id) ? 'selected' : '' ?>><?= $batch->nama_batch ?> <?= $batch->is_active ? '(Aktif)' : '' ?></option>
										<?php endforeach;
										endif; ?>
									</select>
								</div>
								<button type="submit" class="btn btn-primary btn-sm"><i class="ki-duotone ki-magnifier fs-3"><span class="path1"></span><span class="path2"></span></i>Filter</button>
							</form>
							<div class="d-flex align-items-center"><input type="text" id="search-mahasiswa" class="form-control form-control-sm" placeholder="Cari Mahasiswa" style="max-width:200px;"></div>
						</div>

						<div class="card-toolbar ms-auto">
							<div class="action-buttons">
								<div class="action-btn">
									<button type="button" class="btn btn-sm btn-light-primary" data-bs-toggle="modal" data-bs-target="#modalTambah" title="Tambah Mahasiswa">
										<i class="ki-duotone ki-plus fs-5"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i><span class="btn-label">Tambah</span>
									</button>
								</div>
								<div class="action-btn">
									<button type="button" class="btn btn-sm btn-light-primary" data-bs-toggle="modal" data-bs-target="#modalImportExcel" title="Import Excel">
										<i class="ki-duotone ki-file-up fs-5"><span class="path1"></span><span class="path2"></span></i><span class="btn-label">Import</span>
									</button>
								</div>
								<div class="action-btn">
									<button type="button" class="btn btn-sm btn-light-primary" id="btnPrint" onclick="printTable()" title="Cetak Data">
										<i class="ki-duotone ki-printer fs-5"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i><span class="btn-label">Cetak</span>
									</button>
								</div>
								<div class="action-btn">
									<button type="button" class="btn btn-sm btn-light-primary" data-bs-toggle="modal" data-bs-target="#updateStatusModal" title="Update Status Massal">
										<i class="ki-duotone ki-pencil fs-5"><span class="path1"></span><span class="path2"></span></i><span class="btn-label">Status</span>
									</button>
								</div>
								<div class="action-btn">
									<button type="button" class="btn btn-sm btn-light-primary" id="btnExport" title="Export Excel">
										<i class="ki-duotone ki-file-down fs-5"><span class="path1"></span><span class="path2"></span></i><span class="btn-label">Excel</span>
									</button>
								</div>
								<div class="action-btn">
									<button type="button" class="btn btn-sm btn-light-primary" id="btnExportDosenMhs" title="Export Dosen - Mahasiswa">
										<i class="ki-duotone ki-file-down fs-5"><span class="path1"></span><span class="path2"></span></i><span class="btn-label">Dosen-Mhs</span>
									</button>
								</div>
								<div class="action-btn">
									<form method="post" action="<?= site_url('mahasiswa/generate_nim') ?>" id="generateNimForm">
										<button class="btn btn-sm btn-light <?= (!isset($active_config) || !$active_config) ? 'disabled' : '' ?>" type="submit" title="Generate NIM" <?= (!isset($active_config) || !$active_config) ? 'disabled' : '' ?>>
											<i class="ki-duotone ki-code fs-5"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i><span class="btn-label">Gen NIM</span>
										</button>
									</form>
								</div>
								<div class="action-btn">
									<form method="post" action="<?= site_url('mahasiswa/delete_all_nim') ?>" id="deleteAllNimForm">
										<button class="btn btn-sm btn-light-danger text-danger <?= (!isset($active_config) || !$active_config) ? 'disabled' : '' ?>" type="submit" id="deleteAllNimButton" title="Delete Semua NIM" <?= (!isset($active_config) || !$active_config) ? 'disabled' : '' ?>>
											<i class="ki-duotone ki-trash fs-5"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span></i><span class="btn-label">Del NIM</span>
										</button>
									</form>
								</div>
							</div>
						</div>
					</div>

					<div class="card-body pt-0">
						<div id="loading" style="display:none; text-align:center; margin-top:20px;">
							<div class="alert alert-dismissible bg-light-light d-flex flex-column align-items-center p-4 border border-success">
								<img src="<?= base_url('uploads/load.gif') ?>" width="50" class="mb-2">
								<p class="mb-0 fw-bold text-success">Mohon tunggu, proses export sedang berlangsung...</p>
							</div>
						</div>

						<div class="table-responsive">
							<table class="table align-middle table-row-dashed fs-6 gy-5" id="mahasiswa_table">
								<thead>
									<tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
										<th class="all" width="20px"></th>
										<th class="all" width="50px">No</th>
										<th>NIK</th>
										<th>Nim</th>
										<th>Nama</th>
										<th>Tahun Ajar</th>
										<th>Batch</th>
										<th>Email</th>
										<th style="min-width:280px;">Alamat</th>
										<th>Jenis Tempat Mengajar</th>
										<th>Nama Sekolah</th>
										<th>Status</th>
										<th class="text-end all" width="220px">Aksi</th>
									</tr>
								</thead>
								<tbody class="fw-semibold text-gray-600">
									<?php $no = 1;
									foreach ($mahasiswa as $mhs): ?>
										<tr>
											<td></td>
											<td><span class="row-number"><?= $no++ ?></span></td>
											<td><?= $mhs->nik ?></td>
											<td><?= $mhs->nim ? $mhs->nim : 'NIM belum dibuat' ?></td>
											<td>
												<div class="symbol symbol-30px p-2 fs-4 me-3"><?= $mhs->nama; ?></div>
											</td>
											<td><span class="badge badge-light-primary fs-7"><?= isset($mhs->tahun_ajar_label) ? $mhs->tahun_ajar_label : ($mhs->mhs_tahun ? $mhs->mhs_tahun : '-') ?></span></td>
											<td><span class="badge badge-light-info fs-7"><?= isset($mhs->batch_nama) ? $mhs->batch_nama : '-' ?></span></td>
											<td>
												<?php
													$email = (string)$mhs->email;
													$max = 10;
													if (function_exists('mb_substr')) {
														$short = mb_substr($email, 0, $max, 'UTF-8');
														$needsEllip = mb_strlen($email, 'UTF-8') > $max;
													} else {
														$short = substr($email, 0, $max);
														$needsEllip = strlen($email) > $max;
													}
													echo htmlspecialchars($short . ($needsEllip ? '...' : ''), ENT_QUOTES);
												?>
											</td>
											<td><?= $mhs->alamat ?></td>
											<td><?= $mhs->jenis_tempat_mengajar ?></td>
											<td><?= $mhs->nama_sekolah ?></td>
											<td>
												<span class="badge p-3 text-light <?= ($mhs->status == 'menunggu validasi') ? 'bg-warning' : (($mhs->status == 'Proses Penilaian') ? 'bg-info' : (($mhs->status == 'data ditolak') ? 'bg-danger' : 'bg-success')) ?>"><?= $mhs->status; ?></span>
											</td>
											<td class="text-end">
												<div class="d-flex justify-content-end gap-1 flex-nowrap">
													<a href="<?= site_url('mahasiswa/detail/' . $mhs->id) ?>" class="btn btn-icon btn-light-primary btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Lihat Detail">
														<i class="ki-duotone ki-eye fs-6"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
													</a>
													<button type="button" class="btn btn-icon btn-light-warning btn-sm btn-edit" data-bs-toggle="modal" data-bs-target="#editModal" data-bs-placement="top" title="Edit Data"
														data-id="<?= $mhs->id ?>"
														data-nik="<?= $mhs->nik ?>"
														data-nama="<?= htmlspecialchars($mhs->nama, ENT_QUOTES) ?>"
														data-email="<?= htmlspecialchars($mhs->email, ENT_QUOTES) ?>"
														data-tempat_lahir="<?= htmlspecialchars($mhs->tempat_lahir, ENT_QUOTES) ?>"
														data-tanggal_lahir="<?= $mhs->tanggal_lahir ?>"
														data-alamat="<?= htmlspecialchars($mhs->alamat, ENT_QUOTES) ?>"
														data-nomor_hp="<?= htmlspecialchars($mhs->nomor_hp, ENT_QUOTES) ?>"
														data-photo="<?= base_url('uploads/' . $mhs->photo) ?>"
														data-nama_sekolah="<?= htmlspecialchars($mhs->nama_sekolah, ENT_QUOTES) ?>"
														data-mapel_diampu="<?= htmlspecialchars($mhs->mapel_diampu, ENT_QUOTES) ?>"
														data-tahun_lulus_pretest="<?= htmlspecialchars($mhs->tahun_lulus_pretest, ENT_QUOTES) ?>"
														data-tmt_mengajar="<?= htmlspecialchars($mhs->tmt_mengajar, ENT_QUOTES) ?>"
														data-lama_mengajar="<?= htmlspecialchars($mhs->lama_mengajar, ENT_QUOTES) ?>"
														data-nama_ayah="<?= htmlspecialchars($mhs->nama_ayah, ENT_QUOTES) ?>"
														data-nama_ibu="<?= htmlspecialchars($mhs->nama_ibu, ENT_QUOTES) ?>"
														data-status_pernikahan="<?= htmlspecialchars($mhs->status_pernikahan, ENT_QUOTES) ?>"
														data-scan_ijazah_s1="<?= htmlspecialchars($mhs->scan_ijazah_s1, ENT_QUOTES) ?>"
														data-scan_sk_mengajar="<?= htmlspecialchars($mhs->scan_sk_mengajar, ENT_QUOTES) ?>"
														data-scan_pakta_integritas="<?= htmlspecialchars($mhs->scan_pakta_integritas, ENT_QUOTES) ?>"
														data-scan_surat_izin_belajar="<?= htmlspecialchars($mhs->scan_surat_izin_belajar, ENT_QUOTES) ?>"
														data-scan_penyetaraan_ijazah="<?= htmlspecialchars($mhs->scan_penyetaraan_ijazah, ENT_QUOTES) ?>"
														data-foto_ktp="<?= htmlspecialchars($mhs->foto_ktp, ENT_QUOTES) ?>">
														<i class="ki-duotone ki-pencil fs-6"><span class="path1"></span><span class="path2"></span></i>
													</button>
													<button type="button" class="btn btn-icon btn-light-success btn-sm btn-edit-status" data-bs-toggle="modal" data-bs-target="#statusModal" data-bs-placement="top" title="Update Status"
														data-id="<?= $mhs->id ?>" data-status="<?= htmlspecialchars($mhs->status, ENT_QUOTES) ?>">
														<i class="ki-duotone ki-check-circle fs-6"><span class="path1"></span><span class="path2"></span></i>
													</button>
													<button type="button" class="btn btn-icon btn-light-info btn-sm btn-reset-password" data-bs-toggle="tooltip" data-bs-placement="top" title="Reset Password" data-id="<?= $mhs->id ?>" data-nik="<?= $mhs->nik ?>">
														<i class="ki-duotone ki-lock fs-6"><span class="path1"></span><span class="path2"></span></i>
													</button>
													<a href="<?= site_url('mahasiswa/delete/' . $mhs->id) ?>" class="btn btn-icon btn-light-danger btn-sm btn-delete" data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus Data">
														<i class="ki-duotone ki-trash fs-6"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span></i>
													</a>
												</div>
											</td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- ========================= Modals ========================= -->
<!-- (modal definitions remain identical to your original; omitted here for brevity in this comment block) -->

<!-- Modal Update Status Massal -->
<div class="modal fade" id="updateStatusModal" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modalTitle">Update Status Mahasiswa Massal</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<?php if (isset($active_config) && $active_config): ?>
					<div class="alert alert-light-info d-flex align-items-center p-4 mb-4"><i class="ki-duotone ki-information-5 fs-2hx text-info me-4"></i>
						<div class="d-flex flex-column">
							<h4 class="mb-1 text-dark">Filter Batch Aktif</h4><span>Update hanya akan mempengaruhi mahasiswa pada:</span>
							<div class="mt-2"><span class="badge badge-success me-2"><?= $active_config->tahun_ajar_label ?></span><span class="badge badge-primary"><?= $active_config->nama_batch ?></span></div><small class="text-muted mt-2">Mahasiswa pada batch lain tidak akan terpengaruh</small>
						</div>
					</div>
				<?php else: ?>
					<div class="alert alert-light-warning d-flex align-items-center p-4 mb-4"><i class="ki-duotone ki-warning fs-2hx text-warning me-4"></i>
						<div class="d-flex flex-column">
							<h4 class="mb-1 text-dark">Tidak Ada Konfigurasi Aktif</h4><span>Admin belum mengaktifkan tahun ajar dan batch. Update status massal tidak dapat dilakukan.</span>
						</div>
					</div>
				<?php endif; ?>
				<label for="status_baru" class="form-label">Pilih Status Baru:</label>
				<select id="status_baru" class="form-control" <?= (!isset($active_config) || !$active_config) ? 'disabled' : '' ?>>
					<option value="">-- Pilih Status --</option>
					<option value="menunggu validasi">Menunggu Validasi</option>
					<option value="Proses Penilaian">Proses Penilaian</option>
					<option value="data ditolak">Data Ditolak</option>
					<option value="Belum Mendaftar">Sudah Divalidasi</option>
				</select>
				<?php if (!isset($active_config) || !$active_config): ?><small class="text-muted mt-2 d-block">Hubungi admin untuk mengaktifkan konfigurasi batch terlebih dahulu.</small><?php endif; ?>
			</div>
			<div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button id="btn-update" class="btn btn-primary" <?= (!isset($active_config) || !$active_config) ? 'disabled' : '' ?>>Update</button></div>
		</div>
	</div>
</div>

<!-- Modal Ubah Status Satuan -->
<div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="statusModalLabel">Ubah Status Mahasiswa</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<input type="hidden" id="mahasiswaId" name="id">
				<label class="form-label">Pilih Status Baru</label>
				<select id="changeStatus" name="status" class="form-control">
					<option value="">-- Pilih Status --</option>
					<option value="menunggu validasi">Menunggu Validasi</option>
					<option value="Proses Penilaian">Proses Penilaian</option>
					<option value="data ditolak">Data Ditolak</option>
					<option value="Belum Mendaftar">Sudah Divalidasi</option>
				</select>
				<div class="mb-3"><label class="form-label">Catatan</label><input type="text" id="catatan" name="catatan" class="form-control"></div>
				<div class="mb-3"><label class="form-label">Validator</label><input type="text" id="validator" name="validator" class="form-control" value="<?= $this->session->userdata('gelar_depan') . ' ' . $this->session->userdata('nama') . ', ' . $this->session->userdata('gelar_belakang'); ?>" readonly></div>
			</div>
			<div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="button" class="btn btn-primary" id="saveStatus">Simpan</button></div>
		</div>
	</div>
</div>

<!-- Modal Edit Mahasiswa -->
<div class="modal fade" id="editModal" tabindex="-1">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header bg-warning fw-bold text-gray-900">
				<h5 class="modal-title">Edit Mahasiswa</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<div class="modal-body">
				<form action="<?= site_url('mahasiswa/update/') ?>" method="POST" enctype="multipart/form-data">
					<input type="hidden" name="id" id="edit-id">
					<div class="row">
						<div class="col-md-6 mb-3"><label class="form-label">NIK</label><input type="text" name="nik" id="edit-nik" class="form-control" readonly></div>
						<div class="col-md-6 mb-3"><label class="form-label">Nama</label><input type="text" name="nama" id="edit-nama" class="form-control" required></div>
					</div>
					<div class="row">
						<div class="col-md-6 mb-3"><label class="form-label">Tempat Lahir</label><input type="text" name="tempat_lahir" id="edit-tempat_lahir" class="form-control" required></div>
						<div class="col-md-6 mb-3"><label class="form-label">Tanggal Lahir</label><input type="date" name="tanggal_lahir" id="edit-tanggal_lahir" class="form-control" required></div>
					</div>
					<div class="mb-3"><label class="form-label">Alamat</label><textarea name="alamat" id="edit-alamat" class="form-control" required></textarea></div>
					<div class="mb-3"><label class="form-label">Nomor HP</label><input type="text" name="nomor_hp" id="edit-nomor_hp" class="form-control" required></div>
					<div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" id="edit-email" class="form-control" required></div>
					<div class="mb-3"><label class="form-label">Foto Saat Ini</label><br><img id="edit-photo-preview" src="" class="rounded border shadow-sm" width="150"><br><label class="form-label mt-2">Ganti Foto</label><input type="file" name="photo" class="form-control"></div>
					<div class="mb-3"><label class="form-label">Nama Sekolah</label><input type="text" name="nama_sekolah" id="edit-nama_sekolah" class="form-control" required></div>
					<div class="mb-3"><label class="form-label">Mata Pelajaran yang Diampu</label><input type="text" name="mapel_diampu" id="edit-mapel_diampu" class="form-control" required></div>
					<div class="mb-3"><label class="form-label">Tahun Lulus Pretest PPG</label><input type="number" name="tahun_lulus_pretest" id="edit-tahun_lulus_pretest" class="form-control" required></div>
					<div class="mb-3"><label class="form-label">Scan Ijazah S-1</label><input type="url" name="scan_ijazah_s1" id="edit-scan_ijazah_s1" class="form-control" required></div>
					<div class="mb-3"><label class="form-label">Scan SK Mengajar</label><input type="url" name="scan_sk_mengajar" id="edit-scan_sk_mengajar" class="form-control" required></div>
					<div class="mb-3"><label class="form-label">Scan Pakta Integritas</label><input type="url" name="scan_pakta_integritas" id="edit-scan_pakta_integritas" class="form-control" required></div>
					<div class="mb-3"><label class="form-label">Scan Surat izin Belajar</label><input type="url" name="scan_surat_izin_belajar" id="edit-scan_surat_izin_belajar" class="form-control" required></div>
					<div class="mb-3"><label class="form-label">Scan penyetaraan ijazah</label><input type="url" name="scan_penyetaraan_ijazah" id="edit-scan_penyetaraan_ijazah" class="form-control" required></div>
					<div class="mb-3"><label class="form-label">Foto KTP</label><input type="url" name="foto_ktp" id="edit-foto_ktp" class="form-control" required></div>
					<div class="text-end"><button type="submit" class="btn btn-primary">Simpan Perubahan</button></div>
				</form>
			</div>
		</div>
	</div>
</div>

<!-- Modal Import Excel -->
<div class="modal fade" id="modalImportExcel" tabindex="-1">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header bg-primary text-white">
				<h5 class="modal-title">Import Data Mahasiswa dari Excel</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<div class="modal-body">
				<div class="alert alert-info">
					<h6 class="mb-3"><i class="bi bi-info-circle"></i> Format Excel yang Diterima</h6>
					<ul>
						<li><strong>Kolom 1:</strong> NIK</li>
						<li><strong>Kolom 2:</strong> Password</li>
						<li><strong>Kolom 3:</strong> Nama</li>
						<li><strong>Kolom 4:</strong> Tempat Lahir</li>
						<li><strong>Kolom 5:</strong> Tanggal Lahir (YYYY-MM-DD)</li>
						<li><strong>Kolom 6:</strong> Alamat</li>
						<li><strong>Kolom 7:</strong> Jenis Tempat Mengajar</li>
						<li><strong>Kolom 8:</strong> Nama Sekolah</li>
						<li><strong>Kolom 9:</strong> Email</li>
						<li><strong>Kolom 10:</strong> Nama File Foto (mis. <code>foto.jpg</code>)</li>
					</ul>
					<p>Download contoh: <a href="<?= base_url('uploads/sampel_mahasiswa.xlsx') ?>" class="btn btn-sm btn-success"><i class="bi bi-download"></i> Unduh Contoh</a></p>
				</div>
				<form action="<?= base_url('import/upload_mhs'); ?>" method="POST" enctype="multipart/form-data">
					<div class="mb-3"><label class="form-label">Pilih File Excel</label><input type="file" name="file" class="form-control" accept=".xlsx, .xls" required></div>
					<div class="text-end"><button type="submit" class="btn btn-primary"><i class="bi bi-upload"></i> Import Data</button></div>
				</form>
			</div>
		</div>
	</div>
</div>

<!-- ========================= Printing Helper ========================= -->
<script>
	function printTable() {
		const w = window.open('', '_blank');
		const tableContent = document.getElementById('mahasiswa_table').outerHTML;
		w.document.write(`<!doctype html><html><head><title>Daftar Mahasiswa Lapor Diri</title><style>body{font-family:Arial,sans-serif;margin:20px}table{width:100%;border-collapse:collapse;margin-top:20px}th,td{border:1px solid #ddd;padding:8px;text-align:left}th{background:#f2f2f2;font-weight:bold}.dropdown{display:none}h1{text-align:center;margin-bottom:30px}.print-date{text-align:right;margin-bottom:20px;font-size:12px}th:last-child,td:last-child{display:none}</style></head><body><h1>Daftar Mahasiswa Lapor Diri</h1><div class="print-date">Dicetak pada: ${new Date().toLocaleDateString('id-ID')}</div>${tableContent}</body></html>`);
		w.document.close();
		w.focus();
		w.print();
		w.close();
	}
</script>

<!-- ========================= Stable Loader & App Script ========================= -->
<script>
	function loadScript(src) {
		return new Promise((res, rej) => {
			if (document.querySelector('script[data-src="' + src + '"]')) return res();
			const s = document.createElement('script');
			s.src = src;
			s.async = true;
			s.dataset.src = src;
			s.onload = res;
			s.onerror = () => rej(new Error('Gagal memuat ' + src));
			document.head.appendChild(s);
		});
	}

	function loadCss(href) {
		return new Promise((res) => {
			if ([...(document.styleSheets || [])].some(ss => ss.href && ss.href.indexOf(href) > -1)) return res();
			const l = document.createElement('link');
			l.rel = 'stylesheet';
			l.href = href;
			l.onload = res;
			document.head.appendChild(l);
		});
	}
	async function ensureJQuery() {
		if (window.jQuery) return;
		try {
			await loadScript('<?= base_url('assets/plugins/global/plugins.bundle.js') ?>');
		} catch (e) {}
		if (!window.jQuery) {
			await loadScript('https://code.jquery.com/jquery-3.7.1.min.js');
		}
	}
	async function ensureSweetAlert() {
		if (window.Swal) return;
		await loadScript('https://cdn.jsdelivr.net/npm/sweetalert2@11');
	}
	async function ensureDataTables() {
		if (window.jQuery && jQuery.fn && jQuery.fn.DataTable) return;
		await loadScript('https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js');
		await loadScript('https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js');
		await loadScript('https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js');
		await loadScript('https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js');
		await loadCss('https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css');
		await loadCss('https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css');
	}

	let table = null;
	let searchDebounce = null;

	function showFlash() {
		if (!window.Swal) return;
		if (FLASH_ERROR) {
			Swal.fire({
				icon: 'error',
				title: 'No Akses',
				text: FLASH_ERROR,
				confirmButtonColor: '#d33'
			});
		}
		if (FLASH_SUCCESS) {
			Swal.fire({
				icon: 'success',
				title: 'Berhasil!',
				text: FLASH_SUCCESS,
				confirmButtonColor: '#3085d6'
			});
		}
	}

	function refreshCsrfFromResponse(resp) {
		if (resp && resp.csrf_hash) {
			CSRF_HASH = resp.csrf_hash;
		}
	}

	function initTable() {
		table = jQuery('#mahasiswa_table').DataTable({
			responsive: {
				details: {
					type: 'column',
					target: 0
				}
			},
			pageLength: 25,
			searching: true,
			dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"i>>' + '<"row"<"col-sm-12"tr>>' + '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
			lengthMenu: [
				[10, 25, 50, 100, -1],
				[10, 25, 50, 100, 'Semua']
			],
			order: [
				[4, 'asc']
			],
			language: {
				lengthMenu: 'Tampilkan _MENU_ data per halaman',
				zeroRecords: 'Data tidak ditemukan',
				info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
				infoEmpty: 'Tidak ada data tersedia',
				infoFiltered: '(difilter dari _MAX_ total data)',
				paginate: {
					first: 'Pertama',
					last: 'Terakhir',
					next: 'Selanjutnya',
					previous: 'Sebelumnya'
				}
			},
			columnDefs: [{
					targets: 0,
					className: 'dtr-control',
					orderable: false,
					searchable: false,
					responsivePriority: 1,
					width: '20px'
				},
				{
					targets: 12,
					orderable: false,
					searchable: false,
					responsivePriority: 1,
					width: '220px'
				},
				{
					targets: [1, 2, 3, 4, 7, 12],
					responsivePriority: 1
				},
				{
					targets: [5, 6, 8, 9, 10],
					responsivePriority: 3
				},
				{
					targets: [11],
					responsivePriority: 2
				}
			],
			drawCallback: function() {
				const total = table ? table.rows({
					filter: 'applied'
				}).count() : jQuery('#mahasiswa_table tbody tr:visible').length;
				jQuery('#totalInfo').text('Total ' + total + ' Mahasiswa ditampilkan');
				if (window.bootstrap && bootstrap.Tooltip) {
					jQuery('[data-bs-toggle="tooltip"]').each(function() {
						new bootstrap.Tooltip(this);
					});
				}
			}
		});
		const initVal = jQuery('#search-mahasiswa').val();
		if (initVal) {
			table.search(initVal).draw();
		}
		if (window.bootstrap && bootstrap.Tooltip) {
			jQuery('[data-bs-toggle="tooltip"]').each(function() {
				new bootstrap.Tooltip(this);
			});
		}
	}

	function bindEvents() {
		jQuery('#search-mahasiswa').on('input', function() {
			clearTimeout(searchDebounce);
			const val = this.value;
			searchDebounce = setTimeout(() => {
				if (table) {
					table.search(val).draw();
				}
			}, 200);
		});

		// === Edit Status (satuan) ===
		jQuery(document).on('click', '.btn-edit-status', function(e) {
			e.preventDefault();
			const id = this.getAttribute('data-id');
			const status = this.getAttribute('data-status');
			jQuery('#mahasiswaId').val(id);
			jQuery('#changeStatus').val(status || '');
			const modal = new bootstrap.Modal(document.getElementById('statusModal'));
			modal.show();
		});

		jQuery('#saveStatus').on('click', function() {
			const id = jQuery('#mahasiswaId').val(),
				status = jQuery('#changeStatus').val(),
				catatan = jQuery('#catatan').val();
			if (!id) {
				return Swal.fire({
					icon: 'error',
					title: 'Oops...',
					text: 'ID Mahasiswa tidak ditemukan!'
				});
			}
			if (!status) {
				return Swal.fire({
					icon: 'warning',
					title: 'Pilih Status!',
					text: 'Silakan pilih status sebelum menyimpan.'
				});
			}
			Swal.fire({
				title: 'Konfirmasi',
				text: 'Apakah Anda yakin ingin mengubah status mahasiswa?',
				icon: 'question',
				showCancelButton: true,
				confirmButtonColor: '#3085d6',
				cancelButtonColor: '#d33',
				confirmButtonText: 'Ya, Simpan!'
			}).then((r) => {
				if (!r.isConfirmed) return;
				jQuery.ajax({
						url: '<?= base_url("mahasiswa/update_status") ?>',
						type: 'POST',
						data: {
							id,
							status,
							catatan,
							[CSRF_NAME]: CSRF_HASH
						},
						dataType: 'json',
						beforeSend: function() {
							Swal.fire({
								title: 'Menyimpan...',
								text: 'Harap tunggu sebentar',
								allowOutsideClick: false,
								didOpen: () => Swal.showLoading()
							});
						}
					})
					.done(function(resp) {
						refreshCsrfFromResponse(resp);
						if (resp && resp.success) {
							Swal.fire({
								icon: 'success',
								title: 'Berhasil!',
								text: resp.message
							}).then(() => location.reload());
						} else {
							Swal.fire({
								icon: 'error',
								title: 'Gagal!',
								text: (resp && resp.message) || 'Gagal memperbarui status.'
							});
						}
					})
					.fail(function() {
						Swal.fire({
							icon: 'error',
							title: 'Terjadi Kesalahan!',
							text: 'Gagal memperbarui status. Coba lagi nanti.'
						});
					});
			});
		});

		// === Edit Data (modal) ===
		jQuery(document).on('click', '.btn-edit', function(e) {
			e.preventDefault();
			const d = this.dataset;
			jQuery('#edit-id').val(d.id);
			jQuery('#edit-nik').val(d.nik);
			jQuery('#edit-nama').val(d.nama);
			jQuery('#edit-email').val(d.email);
			jQuery('#edit-tempat_lahir').val(d.tempat_lahir);
			jQuery('#edit-tanggal_lahir').val(d.tanggal_lahir);
			jQuery('#edit-alamat').val(d.alamat);
			jQuery('#edit-nomor_hp').val(d.nomor_hp);
			if (d.photo) jQuery('#edit-photo-preview').attr('src', d.photo);
			jQuery('#edit-nama_sekolah').val(d.nama_sekolah);
			jQuery('#edit-mapel_diampu').val(d.mapel_diampu);
			jQuery('#edit-tahun_lulus_pretest').val(d.tahun_lulus_pretest);
			jQuery('#edit-scan_ijazah_s1').val(d.scan_ijazah_s1);
			jQuery('#edit-scan_sk_mengajar').val(d.scan_sk_mengajar);
			jQuery('#edit-scan_penyetaraan_ijazah').val(d.scan_penyetaraan_ijazah);
			jQuery('#edit-scan_pakta_integritas').val(d.scan_pakta_integritas);
			jQuery('#edit-scan_surat_izin_belajar').val(d.scan_surat_izin_belajar);
			jQuery('#edit-foto_ktp').val(d.foto_ktp);
			const modal = new bootstrap.Modal(document.getElementById('editModal'));
			modal.show();
		});

		// === Reset Password ===
		jQuery(document).on('click', '.btn-reset-password', function(e) {
			e.preventDefault();
			const id = this.getAttribute('data-id');
			const nik = this.getAttribute('data-nik');
			Swal.fire({
				title: 'Reset Password?',
				text: 'Password akan direset menjadi NIK: ' + nik,
				icon: 'warning',
				showCancelButton: true,
				confirmButtonText: 'Ya, Reset!',
				cancelButtonText: 'Batal'
			}).then((r) => {
				if (!r.isConfirmed) return;
				Swal.fire({
					title: 'Proses...',
					text: 'Mohon tunggu, password sedang direset...',
					allowOutsideClick: false,
					didOpen: () => Swal.showLoading()
				});
				setTimeout(() => {
					location.href = '<?= site_url('mahasiswa/reset_password/') ?>' + id;
				}, 800);
			});
		});

		// === Delete ===
		jQuery(document).on('click', '.btn-delete', function(e) {
			e.preventDefault();
			const url = this.getAttribute('href');
			Swal.fire({
				title: 'Apakah Anda yakin?',
				text: 'Data yang dihapus tidak bisa dikembalikan!',
				icon: 'warning',
				showCancelButton: true,
				confirmButtonColor: '#d33',
				cancelButtonColor: '#3085d6',
				confirmButtonText: 'Ya, Hapus!',
				cancelButtonText: 'Batal'
			}).then((r) => {
				if (r.isConfirmed) {
					location.href = url;
				}
			});
		});

		// === Update status massal ===
		jQuery('#btn-update').on('click', function() {
			const statusBaru = jQuery('#status_baru').val();
			if (!statusBaru) {
				return Swal.fire('Error!', 'Silakan pilih status baru.', 'error');
			}
			<?php if (isset($active_config) && $active_config): ?>
				var confirmTextMassal = "Update status akan mempengaruhi mahasiswa pada <?= $active_config->tahun_ajar_label ?> - <?= $active_config->nama_batch ?> saja.\n\nMahasiswa pada batch lain tidak akan terpengaruh.\n\nLanjutkan?";
			<?php else: ?>
				var confirmTextMassal = "Tidak ada konfigurasi batch aktif. Update tidak dapat dilakukan.";
			<?php endif; ?>
			Swal.fire({
				title: 'Konfirmasi Perubahan Status Massal',
				text: confirmTextMassal,
				icon: 'warning',
				showCancelButton: true,
				confirmButtonColor: '#3085d6',
				cancelButtonColor: '#d33',
				confirmButtonText: 'Ya, Ubah!',
				cancelButtonText: 'Batal'
			}).then((r) => {
				if (!r.isConfirmed) return;
				Swal.fire({
					title: 'Memproses...',
					text: 'Sedang memperbarui status mahasiswa pada batch aktif',
					allowOutsideClick: false,
					didOpen: () => Swal.showLoading()
				});
				jQuery.ajax({
					url: '<?= site_url('mahasiswa/update_status_massal') ?>',
					type: 'POST',
					data: {
						status: statusBaru,
						[CSRF_NAME]: CSRF_HASH
					},
					dataType: 'json'
				}).done(function(resp) {
					refreshCsrfFromResponse(resp);
					if (resp && resp.success) {
						Swal.fire('Berhasil!', resp.message, 'success').then(() => location.reload());
					} else {
						Swal.fire('Gagal!', (resp && resp.message) || 'Update gagal.', 'error');
					}
				}).fail(function() {
					Swal.fire('Gagal!', 'Terjadi kesalahan koneksi.', 'error');
				});
			});
		});

		// === Filter Tahun Ajar -> muat batch via AJAX dan autosubmit ===
		jQuery('#filter-tahun-ajar').on('change', function() {
			const tahunAjarId = this.value;
			jQuery('#filter-batch').html('<option value="">Loading...</option>').prop('disabled', true);
			if (tahunAjarId) {
				jQuery.ajax({
					url: '<?= base_url('mahasiswa/get_batch_list') ?>',
					method: 'GET',
					data: {
						tahun_ajar_id: tahunAjarId
					},
					dataType: 'json'
				}).done(function(data) {
					let opts = '<option value="">Pilih Batch</option>';
					(data || []).forEach(function(b) {
						const active = (b.is_active == '1') ? ' (Aktif)' : '';
						const selected = (b.is_active == '1') ? 'selected' : '';
						opts += `<option value="${b.id}" ${selected}>${b.nama_batch}${active}</option>`;
					});
					jQuery('#filter-batch').html(opts).prop('disabled', false);
				}).fail(function() {
					jQuery('#filter-batch').html('<option value="">Error loading batch</option>').prop('disabled', false);
				});
			} else {
				jQuery('#filter-batch').html('<option value="">Pilih Batch</option>').prop('disabled', false);
			}
			setTimeout(() => {
				jQuery('#filter-form')[0].submit();
			}, 500);
		});
		jQuery('#filter-batch').on('change', function() {
			setTimeout(() => {
				jQuery('#filter-form')[0].submit();
			}, 300);
		});

		// === Validasi input URL Google Drive ===
		document.querySelectorAll('input[type="url"]').forEach(inp => {
			inp.addEventListener('change', function() {
				const ok = /^https:\/\/drive\.google\.com\/.+/i.test(this.value || '');
				if (!ok) {
					Swal.fire({
						title: '❌ Link Tidak Valid!',
						text: 'Pastikan Anda memasukkan link yang berasal dari Google Drive!',
						icon: 'error',
						confirmButtonText: 'OK'
					});
					this.value = '';
				}
			});
		});

		// === Export ===
		jQuery('#btnExport').on('click', function() {
			Swal.fire({
				title: 'Export Excel',
				text: 'Tunggu beberapa menit sampai proses loading selesai',
				icon: 'warning',
				showCancelButton: true,
				confirmButtonText: 'Mulai Export',
				cancelButtonText: 'Batal'
			}).then((r) => {
				if (r.isConfirmed) {
					jQuery('#loading').show();
					setTimeout(() => {
						location.href = '<?= site_url('mahasiswa/export_excel') ?>';
						jQuery('#loading').hide();
					}, 900);
				}
			});
		});
		jQuery('#btnExportDosenMhs').on('click', function() {
			Swal.fire({
				title: 'Export Dosen-Mahasiswa',
				text: 'Tunggu beberapa menit sampai proses loading selesai',
				icon: 'info',
				showCancelButton: true,
				confirmButtonText: 'Mulai Export',
				cancelButtonText: 'Batal'
			}).then((r) => {
				if (r.isConfirmed) {
					jQuery('#loading').show();
					setTimeout(() => {
						location.href = '<?= site_url('mahasiswa/export_dosen_mahasiswa') ?>';
						jQuery('#loading').hide();
					}, 900);
				}
			});
		});

		// === Generate/Delete NIM konfirmasi ===
		document.getElementById('generateNimForm').addEventListener('submit', function(e) {
			e.preventDefault();
			<?php if (isset($active_config) && $active_config): ?>
				const confirmTextGen = "Generate NIM akan dilakukan untuk mahasiswa pada:\n\n• Tahun Ajar: <?= $active_config->tahun_ajar_label ?>\n• Batch: <?= $active_config->nama_batch ?>\n\nMahasiswa pada batch lain tidak akan terpengaruh.\n\nLanjutkan?";
			<?php else: ?>
				const confirmTextGen = "Tidak ada konfigurasi batch aktif. Generate NIM tidak dapat dilakukan.";
			<?php endif; ?> Swal.fire({
				title: 'Generate NIM untuk Batch Aktif',
				text: confirmTextGen,
				icon: 'question',
				showCancelButton: true,
				confirmButtonColor: '#3085d6',
				cancelButtonColor: '#d33',
				confirmButtonText: 'Ya, Generate!',
				cancelButtonText: 'Batal'
			}).then((r) => {
				if (r.isConfirmed) {
					Swal.fire({
						title: 'Memproses...',
						text: 'Sedang generate NIM untuk mahasiswa pada batch aktif',
						allowOutsideClick: false,
						didOpen: () => Swal.showLoading()
					});
					setTimeout(() => {
						e.target.submit();
					}, 800);
				}
			});
		});
		document.getElementById('deleteAllNimButton').addEventListener('click', function(e) {
			e.preventDefault();
			<?php if (isset($active_config) && $active_config): ?>
				const confirmTextDel = "Hapus NIM akan dilakukan untuk mahasiswa pada:\n\n• Tahun Ajar: <?= $active_config->tahun_ajar_label ?>\n• Batch: <?= $active_config->nama_batch ?>\n\nNIM mahasiswa pada batch lain tidak akan terpengaruh.\n\nLanjutkan?";
			<?php else: ?>
				const confirmTextDel = "Tidak ada konfigurasi batch aktif. Hapus NIM tidak dapat dilakukan.";
			<?php endif; ?> Swal.fire({
				title: 'Hapus NIM untuk Batch Aktif',
				text: confirmTextDel,
				icon: 'warning',
				showCancelButton: true,
				confirmButtonColor: '#d33',
				cancelButtonColor: '#3085d6',
				confirmButtonText: 'Ya, Hapus!',
				cancelButtonText: 'Batal'
			}).then((r) => {
				if (r.isConfirmed) {
					document.getElementById('deleteAllNimForm').submit();
				}
			});
		});
	}

	(async function start() {
		try {
			await ensureJQuery();
			await ensureSweetAlert();
			await ensureDataTables();
			showFlash();
			initTable();
			bindEvents();
		} catch (err) {
			console.error(err);
			if (window.Swal) {
				Swal.fire({
					icon: 'error',
					title: 'Asset Error',
					text: 'Gagal memuat aset tabel. Tabel tetap tampil tanpa fitur interaktif.'
				});
			}
			const input = document.getElementById('search-mahasiswa');
			if (input) {
				input.addEventListener('input', function() {
					const term = this.value.toLowerCase();
					document.querySelectorAll('#mahasiswa_table tbody tr').forEach(tr => {
						tr.style.display = tr.textContent.toLowerCase().includes(term) ? '' : 'none';
					});
				});
			}
		}
	})();
</script>

<?php include APPPATH . 'views/bagan/footer.php'; ?>
