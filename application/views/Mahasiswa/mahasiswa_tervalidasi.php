<?php
// file: application/views/mahasiswa/validated.php
?>
<?php include APPPATH . 'views/bagan/header.php'; ?>

<!-- ========================= Styles ========================= -->
<link rel="stylesheet" href="<?= base_url('assets/plugins/custom/datatables/datatables.bundle.css') ?>" onerror="this.onerror=null;this.href='https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css';">
<style>
	.dataTables_filter {
		display: none !important
	}

	#search-mahasiswa:focus {
		border-color: #0d6efd;
		box-shadow: 0 0 0 2px rgba(13, 110, 253, .15)
	}

	.form-select-sm {
		font-size: .875rem
	}

	.w-150px {
		width: 150px !important
	}

	.w-300px {
		width: 300px !important
	}

	/* Icon buttons */
	.btn-icon {
		width: 36px;
		height: 36px;
		padding: 0;
		display: flex;
		align-items: center;
		justify-content: center;
		border-radius: 8px;
		transition: all .15s ease;
	}

	.btn-icon i {
		margin: 0 !important;
		transition: transform .15s ease
	}

	.btn-icon:hover {
		transform: translateY(-1px);
		box-shadow: 0 6px 14px rgba(0, 0, 0, .15)
	}

	.btn-icon:hover i {
		transform: scale(1.08)
	}

	/* Color variants */
	.btn-detail {
		background: #e1f5fe !important;
		color: #0288d1 !important;
		border: 1px solid #b3e5fc !important
	}

	.btn-detail:hover {
		background: #0288d1 !important;
		color: #fff !important
	}

	.btn-edit {
		background: #fff3e0 !important;
		color: #f57c00 !important;
		border: 1px solid #ffe0b2 !important
	}

	.btn-edit:hover {
		background: #f57c00 !important;
		color: #fff !important
	}

	.btn-status {
		background: #e8f5e9 !important;
		color: #2e7d32 !important;
		border: 1px solid #c8e6c9 !important
	}

	.btn-status:hover {
		background: #2e7d32 !important;
		color: #fff !important
	}

	.btn-delete {
		background: #ffebee !important;
		color: #c62828 !important;
		border: 1px solid #ffcdd2 !important
	}

	.btn-delete:hover {
		background: #c62828 !important;
		color: #fff !important
	}

	@media (max-width:768px) {
		.d-flex.justify-content-between {
			flex-direction: column !important;
			align-items: stretch !important
		}

		.d-flex.gap-2 {
			justify-content: center;
			margin-top: 10px
		}

		.w-150px {
			width: 120px !important
		}

		.w-300px {
			width: 250px !important
		}

		.btn-icon {
			width: 30px;
			height: 30px;
			border-radius: 6px
		}
	}

	@media (max-width:992px) {
		.card-toolbar .d-flex.align-items-center.gap-2.flex-wrap {
			flex-direction: column;
			align-items: stretch !important;
			gap: 15px !important
		}

		.card-toolbar .d-flex.align-items-center.gap-2.flex-wrap>div {
			justify-content: space-between
		}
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
</style>

<script>
	// Flash vars for Swal
	const FLASH_ERR = <?= json_encode($this->session->flashdata('error') ?: null) ?>;
	const FLASH_OK = <?= json_encode($this->session->flashdata('success') ?: null) ?>;
	// CSRF (CI3/CI4 compatible if security loaded in view)
	let CSRF_NAME = <?= json_encode(isset($this->security) ? $this->security->get_csrf_token_name() : null) ?> || 'csrf_test_name';
	let CSRF_HASH = <?= json_encode(isset($this->security) ? $this->security->get_csrf_hash() : null) ?> || '';
</script>

<!--begin::Main-->
<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
	<div class="d-flex flex-column flex-column-fluid">
		<div id="kt_app_content" class="app-content flex-column-fluid">
			<div id="kt_app_content_container" class="app-container container-fluid">
				<div class="card card-flush">
					<div class="card-header align-items-center py-5 gap-2 gap-md-5">
						<div class="card-title">
							<h3 class="card-title align-items-start flex-column">
								<span class="card-label fw-bold text-gray-900 fs-2"><i class="ki-solid ki-user-check text-success fs-2 me-2"></i>Mahasiswa Tervalidasi</span>
								<span class="text-gray-500 mt-1 fw-semibold fs-6">Total <?= count($mahasiswa); ?> Mahasiswa</span>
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
						<div class="card-toolbar">
							<div class="d-flex justify-content-between align-items-center w-100 flex-wrap gap-3">
								<div class="d-flex align-items-center gap-2 flex-wrap">
									<div class="position-relative">
										<i class="ki-solid ki-magnifier fs-3 position-absolute ms-5 top-50 translate-middle-y text-gray-500"></i>
										<input type="text" class="form-control form-control-solid w-300px ps-12" placeholder="Cari Mahasiswa (NIK / Nama / Email / Sekolah)..." id="search-mahasiswa" autocomplete="off">
									</div>
									<button type="button" id="clearSearchMahasiswa" class="btn btn-light btn-sm" style="display:none"><i class="ki-solid ki-cross fs-6 me-1"></i>Bersihkan</button>
									<div class="d-flex align-items-center gap-2">
										<label class="form-label mb-0 fs-7 fw-semibold text-gray-600">Tahun Ajar:</label>
										<select name="tahun_ajar_id" id="tahun_ajar_select" class="form-select form-select-sm w-150px">
											<option value="">Semua Tahun</option>
											<?php if (!empty($tahun_ajar_list)): foreach ($tahun_ajar_list as $ta): ?>
													<option value="<?= $ta->id ?>" <?= ($selected_tahun_ajar == $ta->id) ? 'selected' : '' ?>><?= $ta->label ?></option>
											<?php endforeach;
											endif; ?>
										</select>
									</div>
									<div class="d-flex align-items-center gap-2">
										<label class="form-label mb-0 fs-7 fw-semibold text-gray-600">Batch:</label>
										<select name="batch_id" id="batch_select" class="form-select form-select-sm w-150px">
											<option value="">Semua Batch</option>
											<?php if (!empty($batch_list)): foreach ($batch_list as $batch): ?>
													<option value="<?= $batch->id ?>" <?= ($selected_batch == $batch->id) ? 'selected' : '' ?>><?= $batch->nama_batch ?></option>
											<?php endforeach;
											endif; ?>
										</select>
									</div>
									<button type="button" id="applyFilter" class="btn btn-primary btn-sm"><i class="ki-solid ki-filter fs-6 me-1"></i>Filter</button>
									<button type="button" id="clearFilter" class="btn btn-light btn-sm"><i class="ki-solid ki-cross fs-6 me-1"></i>Reset</button>
								</div>
								<div class="d-flex gap-2">
									<button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalImportExcel"><i class="ki-solid ki-file-up fs-2"></i> Import Excel</button>
									<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah"><i class="ki-solid ki-plus fs-2"></i> Tambah Mahasiswa</button>
									<button class="btn btn-danger" onclick="printTable()"><i class="ki-duotone ki-printer fs-3"></i> Cetak Data</button>
								</div>
							</div>
						</div>
						<div class="card-body pt-0">
							<div class="table-responsive">
								<table id="kt_datatable_column_rendering" class="table table-striped table-row-bordered gy-5 gs-7">
									<thead>
										<tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
											<th>NIK</th>
											<th>Nama</th>
											<th>Tahun Ajar</th>
											<th>Batch</th>
											<th>Email</th>
											<th>Alamat</th>
											<th>Jenis Tempat Mengajar</th>
											<th>Nama Sekolah</th>
											<th>Status</th>
											<th>Validator</th>
											<!-- <th class="text-end">Aksi</th> -->
										</tr>
									</thead>
									<tbody class="fw-semibold text-gray-600">
										<?php if (!empty($mahasiswa)): foreach ($mahasiswa as $mhs): ?>
												<tr>
													<td><?= $mhs->nik ?></td>
													<td><?= $mhs->nama; ?></td>
													<td><span class="badge badge-light-primary fs-7"><?= isset($mhs->tahun_ajar_label) ? $mhs->tahun_ajar_label : ($mhs->mhs_tahun ? $mhs->mhs_tahun : '-') ?></span></td>
													<td><span class="badge badge-light-info fs-7"><?= isset($mhs->batch_nama) ? $mhs->batch_nama : '-' ?></span></td>
													<td><?= $mhs->email ?></td>
													<td>
														<?php
															$alamat = $mhs->alamat;
															$displayAlamat = mb_strlen($alamat, 'UTF-8') > 20
																? mb_substr($alamat, 0, 20, 'UTF-8') . '...'
																: $alamat;
															echo htmlspecialchars($displayAlamat, ENT_QUOTES, 'UTF-8');
														?>
													</td>
													<td><?= $mhs->jenis_tempat_mengajar ?></td>
													<td><?= $mhs->nama_sekolah ?></td>
													<td>
														<span class="badge p-3 text-light <?= ($mhs->status == 'menunggu validasi') ? 'bg-warning' : (($mhs->status == 'data ditolak') ? 'bg-danger' : 'bg-success') ?>"><?= $mhs->status; ?></span>
													</td>
													<td><?= $mhs->validator ?></td>
													<!-- <td class="text-end">
														<div class="d-flex justify-content-end gap-1 flex-nowrap">
															<a href="<?= site_url('mahasiswa/detail/' . $mhs->id) ?>"
																class="btn btn-icon btn-detail btn-sm"
																data-bs-toggle="tooltip" data-bs-placement="top" title="Detail">
																<i class="ki-duotone ki-eye fs-6"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
															</a>
															<button class="btn btn-icon btn-edit btn-sm btn-edit"
																data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Data"
																data-id="<?= $mhs->id ?>"
																data-nik="<?= $mhs->nik ?>"
																data-nama="<?= htmlspecialchars($mhs->nama, ENT_QUOTES) ?>"
																data-email="<?= htmlspecialchars($mhs->email, ENT_QUOTES) ?>"
																data-tempat_lahir="<?= htmlspecialchars($mhs->tempat_lahir, ENT_QUOTES) ?>"
																data-tanggal_lahir="<?= $mhs->tanggal_lahir ?>"
																data-alamat="<?= htmlspecialchars($mhs->alamat, ENT_QUOTES) ?>"
																data-nomor_hp="<?= htmlspecialchars($mhs->nomor_hp, ENT_QUOTES) ?>"
																data-nama_sekolah="<?= htmlspecialchars($mhs->nama_sekolah, ENT_QUOTES) ?>"
																data-mapel_diampu="<?= htmlspecialchars($mhs->mapel_diampu, ENT_QUOTES) ?>">
																<i class="ki-duotone ki-pencil fs-6"><span class="path1"></span><span class="path2"></span></i>
															</button>
															<button class="btn btn-icon btn-status btn-sm btn-edit-status"
																data-bs-toggle="tooltip" data-bs-placement="top" title="Ubah Status"
																data-id="<?= $mhs->id ?>" data-status="<?= htmlspecialchars($mhs->status, ENT_QUOTES) ?>">
																<i class="ki-duotone ki-check-circle fs-6"><span class="path1"></span><span class="path2"></span></i>
															</button>
															<a href="<?= site_url('mahasiswa/delete/' . $mhs->id) ?>"
																class="btn btn-icon btn-delete btn-sm btn-delete"
																data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus Data">
																<i class="ki-duotone ki-trash fs-6"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span></i>
															</a>
														</div>
													</td> -->
												</tr>
											<?php endforeach;
										else: ?>
											<tr>
												<td colspan="11" class="text-center text-muted py-10">
													<div class="d-flex flex-column align-items-center">
														<i class="ki-solid ki-information-5 fs-2x mb-3"></i>
														<p>Tidak ada data mahasiswa tervalidasi</p>
													</div>
												</td>
											</tr>
										<?php endif; ?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- ========================= Modals ========================= -->
<div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="statusModalLabel">Ubah Status Mahasiswa</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<label class="form-label">Pilih Status Baru</label>
				<select id="changeStatus" class="form-control">
					<option value="">-- Pilih Status --</option>
					<option value="menunggu validasi">Menunggu Validasi</option>
					<option value="data tervalidasi">Data Tervalidasi</option>
					<option value="data ditolak">Data Ditolak</option>
				</select>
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
					<?php if (isset($this->security)): ?>
						<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
					<?php endif; ?>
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
					<div class="row">
						<div class="col-md-6 mb-3"><label class="form-label">Nomor HP</label><input type="text" name="nomor_hp" id="edit-nomor_hp" class="form-control" required></div>
						<div class="col-md-6 mb-3"><label class="form-label">Email</label><input type="email" name="email" id="edit-email" class="form-control" required></div>
					</div>
					<div class="row">
						<div class="col-md-6 mb-3"><label class="form-label">Nama Sekolah</label><input type="text" name="nama_sekolah" id="edit-nama_sekolah" class="form-control" required></div>
						<div class="col-md-6 mb-3"><label class="form-label">Mata Pelajaran</label><input type="text" name="mapel_diampu" id="edit-mapel_diampu" class="form-control" required></div>
					</div>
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
					<h6><i class="fas fa-info-circle"></i> Format File Excel:</h6>
					<p>Pastikan file Excel memiliki kolom: NIK, Nama, Email, Tempat Lahir, Tanggal Lahir, Alamat, Nomor HP, Nama Sekolah, Mapel Diampu, dll.</p>
				</div>
				<form action="<?= base_url('import/upload_mhs'); ?>" method="POST" enctype="multipart/form-data">
					<?php if (isset($this->security)): ?>
						<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
					<?php endif; ?>
					<div class="mb-3"><label class="form-label">Pilih File Excel</label><input type="file" name="file" class="form-control" accept=".xls,.xlsx" required></div>
					<div class="text-end"><button type="submit" class="btn btn-success"><i class="fas fa-upload"></i> Upload</button></div>
				</form>
			</div>
		</div>
	</div>
</div>

<!-- Modal Tambah Mahasiswa -->
<div class="modal fade" id="modalTambah" tabindex="-1">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header bg-primary fw-bold text-white">
				<h5 class="modal-title">Tambah Mahasiswa</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<div class="modal-body gap-10">
				<form action="<?= site_url('mahasiswa/create') ?>" method="POST" enctype="multipart/form-data">
					<?php if (isset($this->security)): ?>
						<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
					<?php endif; ?>
					<div class="row">
						<div class="col-md-6 mb-3"><label class="form-label">NIK</label><input type="text" name="nik" class="form-control" required></div>
						<div class="col-md-6 mb-3"><label class="form-label">Nama</label><input type="text" name="nama" class="form-control" required></div>
					</div>
					<div class="row">
						<div class="col-md-6 mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
						<div class="col-md-6 mb-3"><label class="form-label">Nomor HP</label><input type="text" name="nomor_hp" class="form-control" required></div>
					</div>
					<div class="mb-3"><label class="form-label">Alamat</label><textarea name="alamat" class="form-control" rows="3" required></textarea></div>
					<div class="row">
						<div class="col-md-6 mb-3"><label class="form-label">Nama Sekolah</label><input type="text" name="nama_sekolah" class="form-control" required></div>
						<div class="col-md-6 mb-3"><label class="form-label">Mata Pelajaran</label><input type="text" name="mapel_diampu" class="form-control" required></div>
					</div>
					<div class="text-end"><button type="submit" class="btn btn-primary">Simpan</button></div>
				</form>
			</div>
		</div>
	</div>
</div>

<!-- ========================= Scripts ========================= -->
<script>
	"use strict";

	function loadScript(src) {
		return new Promise((res, rej) => {
			if (document.querySelector('script[data-src="' + src + '"]')) return res();
			const s = document.createElement('script');
			s.src = src;
			s.async = true;
			s.dataset.src = src;
			s.onload = () => res();
			s.onerror = () => rej(new Error('Gagal memuat ' + src));
			document.head.appendChild(s);
		});
	}

	function loadCss(href) {
		return new Promise(r => {
			if ([...document.styleSheets].some(ss => ss.href && ss.href.includes(href))) return r();
			const l = document.createElement('link');
			l.rel = 'stylesheet';
			l.href = href;
			l.onload = r;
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
		await loadCss('https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css');
	}

	let mahasiswaTable = null;

	function showFlash() {
		if (!window.Swal) return;
		if (FLASH_OK) {
			Swal.fire({
				icon: 'success',
				title: 'Berhasil!',
				text: FLASH_OK,
				confirmButtonText: 'OK',
				buttonsStyling: false,
				customClass: {
					confirmButton: 'btn btn-primary'
				}
			});
		}
		if (FLASH_ERR) {
			Swal.fire({
				icon: 'error',
				title: 'Error',
				text: FLASH_ERR,
				confirmButtonText: 'OK',
				buttonsStyling: false,
				customClass: {
					confirmButton: 'btn btn-primary'
				}
			});
		}
	}

	function initMahasiswaTable() {
		if (!document.getElementById('kt_datatable_column_rendering')) return;
		mahasiswaTable = jQuery('#kt_datatable_column_rendering').DataTable({
			pageLength: 25,
			lengthMenu: [
				[10, 25, 50, 100, -1],
				[10, 25, 50, 100, 'Semua']
			],
			order: [],
			columnDefs: [{
				targets: 10,
				orderable: false,
				searchable: false
			}],
			language: {
				lengthMenu: 'Tampilkan _MENU_ data',
				zeroRecords: 'Data tidak ditemukan',
				info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
				infoEmpty: 'Tidak ada data',
				infoFiltered: '(disaring dari _MAX_ total data)',
				paginate: {
					first: 'Pertama',
					last: 'Terakhir',
					next: 'Selanjutnya',
					previous: 'Sebelumnya'
				}
			},
			drawCallback: function() {
				try {
					if (window.bootstrap && bootstrap.Tooltip) {
						jQuery('[data-bs-toggle="tooltip"]').each(function() {
							new bootstrap.Tooltip(this);
						});
					}
				} catch (e) {}
			}
		});
	}], language: {
	lengthMenu: 'Tampilkan _MENU_ data',
	zeroRecords: 'Data tidak ditemukan',
	info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
	infoEmpty: 'Tidak ada data',
	infoFiltered: '(disaring dari _MAX_ total data)',
	paginate: {
		first: 'Pertama',
		last: 'Terakhir',
		next: 'Selanjutnya',
		previous: 'Sebelumnya'
	}
	}
	});
	}

	function bindSearch() {
		const inp = document.getElementById('search-mahasiswa');
		const clearBtn = document.getElementById('clearSearchMahasiswa');
		if (!inp) return;

		function apply(v) {
			if (mahasiswaTable) {
				mahasiswaTable.search(v).draw();
			}(v && v.trim() !== '') ? clearBtn.style.display = 'inline-block': clearBtn.style.display = 'none';
		}
		inp.addEventListener('keyup', e => {
			if (e.key === 'Escape') {
				inp.value = '';
				apply('');
				return;
			}
			apply(e.target.value);
		});
		clearBtn.addEventListener('click', () => {
			inp.value = '';
			apply('');
			inp.focus();
		});
	}

	function printTable() {
		const w = window.open('', '_blank');
		let content = document.getElementById('kt_datatable_column_rendering').cloneNode(true); // remove action col (11th)
		try {
			content.querySelectorAll('thead tr th:nth-child(11)').forEach(el => el.remove());
			content.querySelectorAll('tbody tr td:nth-child(11)').forEach(el => el.remove());
		} catch (e) {}
		w.document.write(`<!doctype html><html><head><title>Daftar Mahasiswa Tervalidasi</title><style>body{font-family:Arial,sans-serif;margin:20px}table{width:100%;border-collapse:collapse;margin-top:20px}th,td{border:1px solid #ddd;padding:8px;text-align:left;font-size:12px}th{background:#f2f2f2;font-weight:bold}h1{text-align:center;margin-bottom:30px}.print-date{text-align:right;margin-bottom:20px;font-size:12px}.badge{padding:2px 6px;border-radius:4px;font-size:10px}.bg-warning{background:#ffc107;color:#000}.bg-success{background:#198754;color:#fff}.bg-danger{background:#dc3545;color:#fff}</style></head><body><h1>Daftar Mahasiswa Tervalidasi</h1><div class='print-date'>Dicetak pada: ${new Date().toLocaleDateString('id-ID')}</div>${content.outerHTML}</body></html>`);
		w.document.close();
		w.focus();
		w.print();
		w.close();
	}
	window.printTable = printTable;

	function updateCsrfFrom(resp) {
		try {
			if (resp && resp.csrf_hash) {
				CSRF_HASH = resp.csrf_hash;
			}
		} catch (e) {}
	}

	function bindActions() {
		// Initialize tooltips for existing nodes
		try {
			if (window.bootstrap && bootstrap.Tooltip) {
				jQuery('[data-bs-toggle="tooltip"]').each(function() {
					new bootstrap.Tooltip(this);
				});
			}
		} catch (e) {}

		let lastStatusId = null;

		// Status modal open
		jQuery(document).on('click', '.btn-edit-status', function(e) {
			e.preventDefault();
			lastStatusId = this.getAttribute('data-id');
			jQuery('#changeStatus').val(this.getAttribute('data-status') || '');
			const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('statusModal'));
			modal.show();
		});

		// Save status
		jQuery('#saveStatus').off('click').on('click', function() {
			const newStatus = jQuery('#changeStatus').val();
			if (!lastStatusId) {
				return Swal.fire('Peringatan', 'ID mahasiswa tidak ditemukan.', 'warning');
			}
			if (!newStatus) {
				return Swal.fire('Peringatan', 'Silakan pilih status baru!', 'warning');
			}
			Swal.fire({
					title: 'Konfirmasi',
					text: 'Simpan perubahan status?',
					icon: 'question',
					showCancelButton: true,
					confirmButtonText: 'Simpan',
					cancelButtonText: 'Batal'
				})
				.then((r) => {
					if (!r.isConfirmed) return;
					const payload = {
						id: lastStatusId,
						status: newStatus
					};
					if (typeof CSRF_NAME !== 'undefined' && typeof CSRF_HASH !== 'undefined') {
						payload[CSRF_NAME] = CSRF_HASH;
					}
					jQuery.ajax({
							url: '<?= site_url('mahasiswa/update_status') ?>',
							type: 'POST',
							data: payload,
							dataType: 'json'
						})
						.done(function(resp) {
							if (resp && resp.csrf_hash && typeof CSRF_HASH !== 'undefined') {
								CSRF_HASH = resp.csrf_hash;
							}
							if (resp && resp.success) {
								Swal.fire('Berhasil', 'Status berhasil diubah!', 'success').then(() => location.reload());
							} else {
								Swal.fire('Error', (resp && resp.message) || 'Gagal mengubah status!', 'error');
							}
						})
						.fail(function() {
							Swal.fire('Error', 'Gagal mengubah status!', 'error');
						});
				});
			const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('statusModal'));
			modal.hide();
		});

		// Edit modal open & fill
		jQuery(document).on('click', '.btn-edit', function(e) {
			e.preventDefault();
			const d = this.dataset;
			jQuery('#edit-id').val(d.id || '');
			jQuery('#edit-nik').val(d.nik || '');
			jQuery('#edit-nama').val(d.nama || '');
			jQuery('#edit-email').val(d.email || '');
			jQuery('#edit-tempat_lahir').val(d.tempat_lahir || '');
			jQuery('#edit-tanggal_lahir').val(d.tanggal_lahir || '');
			jQuery('#edit-alamat').val(d.alamat || '');
			jQuery('#edit-nomor_hp').val(d.nomor_hp || '');
			jQuery('#edit-nama_sekolah').val(d.nama_sekolah || '');
			jQuery('#edit-mapel_diampu').val(d.mapel_diampu || '');
			const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('editModal'));
			modal.show();
		});

		// Delete with confirm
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
				})
				.then((r) => {
					if (r.isConfirmed) {
						location.href = url;
					}
				});
		});

		// Filters
		jQuery('#applyFilter').on('click', function() {
			const ta = jQuery('#tahun_ajar_select').val();
			const b = jQuery('#batch_select').val();
			const params = [];
			if (ta) params.push('tahun_ajar_id=' + encodeURIComponent(ta));
			if (b) params.push('batch_id=' + encodeURIComponent(b));
			let url = location.pathname;
			if (params.length) url += '?' + params.join('&');
			location.href = url;
		});
		jQuery('#clearFilter').on('click', function() {
			location.href = location.pathname;
		});
		jQuery('#tahun_ajar_select').on('change', function() {
			const tahunAjarId = this.value;
			const batchSelect = jQuery('#batch_select');
			batchSelect.html('<option value="">Semua Batch</option>');
			if (!tahunAjarId) return;
			jQuery.ajax({
				url: '<?= site_url('mahasiswa/get_batch_list') ?>',
				method: 'GET',
				data: {
					tahun_ajar_id: tahunAjarId
				},
				dataType: 'json'
			}).done(function(resp) {
				const data = resp.data || resp;
				(data || []).forEach(function(b) {
					batchSelect.append('<option value="' + b.id + '">' + b.nama_batch + '</option>');
				});
			});
		});
	});

	jQuery('#saveStatus').on('click', function() {
		const newStatus = jQuery('#changeStatus').val();
		const trigger = document.querySelector('.btn-edit-status.showing');
		let id = null;
		if (!id) { // find last clicked id via data cache
			const opened = document.activeElement && document.activeElement.closest('.dropdown');
		}
		// robust: read from last clicked element stored globally
	});

	// Store last clicked id for status
	let lastStatusId = null;
	jQuery(document).on('click', '.btn-edit-status', function() {
		lastStatusId = this.getAttribute('data-id');
		this.classList.add('showing');
		setTimeout(() => this.classList.remove('showing'), 500);
	});

	jQuery('#saveStatus').on('click', function() {
		const newStatus = jQuery('#changeStatus').val();
		if (!lastStatusId) {
			return Swal.fire('Peringatan', 'ID mahasiswa tidak ditemukan.', 'warning');
		}
		if (!newStatus) {
			return Swal.fire('Peringatan', 'Silakan pilih status baru!', 'warning');
		}
		Swal.fire({
			title: 'Konfirmasi',
			text: 'Simpan perubahan status?',
			icon: 'question',
			showCancelButton: true,
			confirmButtonText: 'Simpan',
			cancelButtonText: 'Batal'
		}).then((r) => {
			if (!r.isConfirmed) return;
			jQuery.ajax({
				url: '<?= site_url('mahasiswa/update_status') ?>',
				type: 'POST',
				data: (function() {
					const d = {
						id: lastStatusId,
						status: newStatus
					};
					if (CSRF_NAME) d[CSRF_NAME] = CSRF_HASH;
					return d;
				})(),
				dataType: 'json'
			}).done(function(resp) {
				updateCsrfFrom(resp);
				if (resp && resp.success) {
					Swal.fire('Berhasil', 'Status berhasil diubah!', 'success').then(() => location.reload());
				} else {
					Swal.fire('Error', (resp && resp.message) || 'Gagal mengubah status.', 'error');
				}
			}).fail(function(xhr) {
				Swal.fire('Error', 'Gagal mengubah status!', 'error');
			});
		});
		const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('statusModal'));
		modal.hide();
	});

	// Edit Data – open modal & fill
	jQuery(document).on('click', '.btn-edit', function(e) {
		e.preventDefault();
		const d = this.dataset;
		jQuery('#edit-id').val(d.id || '');
		jQuery('#edit-nik').val(d.nik || '');
		jQuery('#edit-nama').val(d.nama || '');
		jQuery('#edit-email').val(d.email || '');
		jQuery('#edit-tempat_lahir').val(d.tempat_lahir || '');
		jQuery('#edit-tanggal_lahir').val(d.tanggal_lahir || '');
		jQuery('#edit-alamat').val(d.alamat || '');
		jQuery('#edit-nomor_hp').val(d.nomor_hp || '');
		jQuery('#edit-nama_sekolah').val(d.nama_sekolah || '');
		jQuery('#edit-mapel_diampu').val(d.mapel_diampu || '');
		const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('editModal'));
		modal.show();
	});

	// Delete with confirm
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

	// Filters
	jQuery('#applyFilter').on('click', function() {
		const ta = jQuery('#tahun_ajar_select').val();
		const b = jQuery('#batch_select').val();
		const params = [];
		if (ta) params.push('tahun_ajar_id=' + encodeURIComponent(ta));
		if (b) params.push('batch_id=' + encodeURIComponent(b));
		let url = location.pathname;
		if (params.length) url += '?' + params.join('&');
		location.href = url;
	});
	jQuery('#clearFilter').on('click', function() {
		location.href = location.pathname;
	});
	jQuery('#tahun_ajar_select').on('change', function() {
		const tahunAjarId = this.value;
		const batchSelect = jQuery('#batch_select');
		batchSelect.html('<option value="">Semua Batch</option>');
		if (!tahunAjarId) return;
		jQuery.ajax({
			url: '<?= site_url('mahasiswa/get_batch_list') ?>',
			method: 'GET',
			data: {
				tahun_ajar_id: tahunAjarId
			},
			dataType: 'json'
		}).done(function(resp) {
			const data = resp.data || resp;
			(data || []).forEach(function(b) {
				batchSelect.append('<option value="' + b.id + '">' + b.nama_batch + '</option>');
			});
		});
	});
	}

	(async function start() {
		try {
			await ensureJQuery();
			await ensureSweetAlert();
			await ensureDataTables();
			initMahasiswaTable();
			bindSearch();
			showFlash();
			bindActions();
		} catch (e) {
			console.error(e);
			if (window.Swal) {
				Swal.fire({
					icon: 'error',
					text: 'Gagal memuat resource tabel.'
				});
			}
		}
	})();
</script>

<?php include APPPATH . 'views/bagan/footer.php'; ?>
