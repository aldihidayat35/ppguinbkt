<?php include APPPATH . 'views/bagan/header.php'; ?>

<!-- Flash Message SweetAlert -->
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

<!--begin::Main-->
<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
	<div class="d-flex flex-column flex-column-fluid">
		<div id="kt_app_content" class="app-content flex-column-fluid">
			<div id="kt_app_content_container" class="app-container container-fluid">
				<div class="card card-flush">
					<div class="card-header align-items-center py-5 gap-2 gap-md-5">
						<div class="card-title">
							<h3 class="card-title align-items-start flex-column">
								<span class="card-label fw-bold text-gray-900 fs-2">
									<i class="ki-solid ki-pencil text-primary fs-2 me-2"></i>
									Edit Mahasiswa Pra-Register
								</span>
								<span class="text-gray-500 mt-1 fw-semibold fs-6">
									Ubah data mahasiswa pra-register
								</span>
							</h3>
						</div>
						<div class="card-toolbar">
							<a href="<?= site_url('MahasiswaPraRegister') ?>" class="btn btn-light">
								<i class="ki-solid ki-arrow-left fs-2"></i>
								Kembali
							</a>
						</div>
					</div>

					<div class="card-body">
						<form id="editMahasiswaForm" action="<?= site_url('MahasiswaPraRegister/update/' . $mahasiswa->id) ?>" method="POST">
							<?= form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()) ?>
							
							<div class="row">
								<div class="col-md-6">
									<div class="fv-row mb-7">
										<label class="required fw-semibold fs-6 mb-2">NIK</label>
										<input type="text" name="nik" class="form-control form-control-solid mb-3 mb-lg-0" 
											placeholder="Masukkan NIK" value="<?= set_value('nik', $mahasiswa->nik) ?>" required>
										<?= form_error('nik', '<div class="text-danger fs-7">', '</div>') ?>
										<div class="form-text">NIK harus 16 digit angka</div>
									</div>
								</div>
								<div class="col-md-6">
									<div class="fv-row mb-7">
										<label class="required fw-semibold fs-6 mb-2">Nama Lengkap</label>
										<input type="text" name="nama" class="form-control form-control-solid mb-3 mb-lg-0" 
											placeholder="Masukkan nama lengkap" value="<?= set_value('nama', $mahasiswa->nama) ?>" required>
										<?= form_error('nama', '<div class="text-danger fs-7">', '</div>') ?>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-md-6">
									<div class="fv-row mb-7">
										<label class="fw-semibold fs-6 mb-2">Password Baru</label>
										<input type="password" name="password" class="form-control form-control-solid mb-3 mb-lg-0" 
											placeholder="Kosongkan jika tidak ingin mengubah password">
										<?= form_error('password', '<div class="text-danger fs-7">', '</div>') ?>
										<div class="form-text">Password saat ini: <strong><?= $mahasiswa->nik ?></strong> (default menggunakan NIK)</div>
									</div>
								</div>
								<div class="col-md-6">
									<div class="fv-row mb-7">
										<label class="fw-semibold fs-6 mb-2">Konfirmasi Password</label>
										<input type="password" name="password_confirm" class="form-control form-control-solid mb-3 mb-lg-0" 
											placeholder="Konfirmasi password baru">
										<?= form_error('password_confirm', '<div class="text-danger fs-7">', '</div>') ?>
									</div>
								</div>
							</div>

							<!-- Read-only Information -->
							<div class="separator separator-dashed my-7"></div>
							<h5 class="text-gray-700 mb-5">
								<i class="ki-duotone ki-information-5 fs-2 text-gray-500 me-3">
									<span class="path1"></span>
									<span class="path2"></span>
									<span class="path3"></span>
								</i>
								Informasi Mahasiswa (Read-only)
							</h5>

							<div class="row">
								<div class="col-md-6">
									<div class="fv-row mb-7">
										<label class="fw-semibold fs-6 mb-2 text-gray-600">Tahun Ajar</label>
										<input type="text" class="form-control form-control-solid bg-light" 
											value="<?= $mahasiswa->tahun_ajar_label ?: 'Tidak Ada' ?>" readonly>
									</div>
								</div>
								<div class="col-md-6">
									<div class="fv-row mb-7">
										<label class="fw-semibold fs-6 mb-2 text-gray-600">Batch</label>
										<input type="text" class="form-control form-control-solid bg-light" 
											value="<?= $mahasiswa->batch_nama ?: 'Tidak Ada' ?>" readonly>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-md-6">
									<div class="fv-row mb-7">
										<label class="fw-semibold fs-6 mb-2 text-gray-600">Status</label>
										<input type="text" class="form-control form-control-solid bg-light" 
											value="<?= $mahasiswa->status ?>" readonly>
									</div>
								</div>
								<div class="col-md-6">
									<div class="fv-row mb-7">
										<label class="fw-semibold fs-6 mb-2 text-gray-600">Step</label>
										<input type="text" class="form-control form-control-solid bg-light" 
											value="Step <?= $mahasiswa->step ?>/4" readonly>
									</div>
								</div>
							</div>

							<div class="text-center pt-15">
								<button type="reset" class="btn btn-light me-3">
									<i class="ki-solid ki-arrows-circle fs-4 me-1"></i>
									Reset
								</button>
								<button type="submit" class="btn btn-primary">
									<i class="ki-solid ki-check fs-4 me-1"></i>
									<span class="indicator-label">Simpan Perubahan</span>
									<span class="indicator-progress">Please wait...
										<span class="spinner-border spinner-border-sm align-middle ms-2"></span>
									</span>
								</button>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!--end::Main-->

<script>
	$(document).ready(function() {
		// Form validation
		$('#editMahasiswaForm').on('submit', function(e) {
			const requiredFields = ['nik', 'nama'];
			let isValid = true;
			
			// Validate required fields
			requiredFields.forEach(function(field) {
				const input = $('[name="' + field + '"]');
				if (!input.val().trim()) {
					isValid = false;
					input.addClass('is-invalid');
					
					// Remove invalid class after user types
					input.on('input change', function() {
						$(this).removeClass('is-invalid');
					});
				}
			});
			
			// Validate NIK format (16 digits)
			const nik = $('[name="nik"]').val().trim();
			if (nik && (nik.length !== 16 || !/^\d+$/.test(nik))) {
				isValid = false;
				$('[name="nik"]').addClass('is-invalid');
				Swal.fire({
					icon: 'warning',
					title: 'Format NIK Salah',
					text: 'NIK harus berupa 16 digit angka',
					confirmButtonColor: '#3085d6'
				});
			}
			
			// Validate password confirmation if password is provided
			const password = $('[name="password"]').val();
			const passwordConfirm = $('[name="password_confirm"]').val();
			
			if (password && password !== passwordConfirm) {
				isValid = false;
				$('[name="password"]').addClass('is-invalid');
				$('[name="password_confirm"]').addClass('is-invalid');
				Swal.fire({
					icon: 'warning',
					title: 'Password Tidak Cocok',
					text: 'Password dan konfirmasi password harus sama',
					confirmButtonColor: '#3085d6'
				});
			}
			
			// Clear password field invalid state when user types
			$('[name="password"], [name="password_confirm"]').on('input', function() {
				$('[name="password"], [name="password_confirm"]').removeClass('is-invalid');
			});
			
			if (!isValid) {
				e.preventDefault();
				if (requiredFields.some(field => !$('[name="' + field + '"]').val().trim())) {
					Swal.fire({
						icon: 'warning',
						title: 'Peringatan',
						text: 'Mohon lengkapi semua field yang required',
						confirmButtonColor: '#3085d6'
					});
				}
			}
		});
		
		// NIK input formatting
		$('[name="nik"]').on('input', function() {
			// Only allow numbers
			this.value = this.value.replace(/[^0-9]/g, '');
			// Limit to 16 characters
			if (this.value.length > 16) {
				this.value = this.value.slice(0, 16);
			}
		});
	});
</script>

<?php include APPPATH . 'views/bagan/footer.php'; ?>
