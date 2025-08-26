<?php include APPPATH . 'views/bagan/header.php'; ?>

<!-- Flash Message SweetAlert -->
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



<div class="row gap-4 p-10" style="margin-left:-50px;margin-right:-50px">
	<div class="card shadow-sm mb-5">
		<!-- ✅ Header Card -->
		<div class="card-header border-0 pt-5 d-flex justify-content-between align-items-center">
			<h3 class="fw-bold text-gray-900">Detail Profil Mahasiswa</h3>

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
					<P class=" fw-bold text-gray-800">NPK : <?= $mahasiswa->nomor_akun_siaga_npk; ?></P>

					<span class="badge badge-light-success px-3 py-2"><?= $mahasiswa->status_pernikahan; ?></span>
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
							class="alert alert-dismissible bg-light-warning d-flex align-items-center justify-content-between mt-5 p-4">
							<div class="d-flex align-items-center">
								<i class="ki-outline ki-exclamation-circle fs-2 text-warning me-3"></i>
								<h5 class="fw-bold text-gray-900 mb-0 pt-3">
									Status: <?= $mahasiswa->status; ?>
									<?php if ($mahasiswa->status == 'Belum Mendaftar'): ?>
										(Data Sudah Tervalidasi)
									<?php endif; ?>
									<p>Catatan : <?= $mahasiswa->catatan; ?></p>
								</h5>
							</div>
							<button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#statusModal">
								<i class="bi bi-pencil"></i> Ubah Status
							</button>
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




		</div>
	</div>
	<!-- Modal Ubah Status -->
	<div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="statusModalLabel">Ubah Status Mahasiswa</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<input type="hidden" id="mahasiswaId" value="<?= $mahasiswa->id ?>">
					<!-- Simpan ID Mahasiswa -->

					<label class="form-label">Pilih Status Baru</label>
					<select id="changeStatus" name="status" class="form-control">
						<option value="">-- Pilih Status --</option>
						<option value="Data Ditolak">Data Ditolak</option>
						<option value="Belum Mendaftar">Sudah Divalidasi</option>
					</select>

					<div class="mb-3">
						<label class="form-label">Catatan</label>
						<input type="text" id="catatan" name="catatan" class="form-control">
					</div>
					<div class=" mb-3">
						<label class="form-label">Validator</label>
						<input type="text" id="validator" name="validator" class="form-control"
							value="<?= $this->session->userdata('gelar_depan') . ' ' . $this->session->userdata('nama') . ', ' . $this->session->userdata('gelar_belakang'); ?>"
							readonly>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
					<button type="button" class="btn btn-primary" id="saveStatus">Simpan</button>
				</div>
			</div>
		</div>
	</div>

	<!-- Tambahkan SweetAlert -->
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>



	<!-- ✅ 60% KANAN: DAFTAR TUGAS -->
	<div class="col-md-12 shadow p-10">
		<div>
			<div class="card-header cursor-pointer">
				<div class="card-title m-0">
					<h1 class="fw-bold m-0">Detail File RPL</h1>
				</div>

			</div>
			<div class="card-body">
				<?php if (!empty($tugas)): ?>
					<?php
					$titles = [
						1 => "Pelaksanaan Tugas Mengajar",
						2 => "Perangkat Pembelajaran",
						3 => "Peningkatan Kompetensi Bidang Studi",
						4 => "Kegiatan Administrasi Kelas di Sekolah",
						5 => "Peningkatan Keterampilan Guru dalam Karya Inovasi Pembelajaran"
					];

					$current_step = 0;
					$count = 0; // Hitung jumlah tugas untuk membuat grid
					?>

					<div class="row">
						<?php foreach ($tugas as $t): ?>
							<?php
							if ($current_step != $t->step):
								$current_step = $t->step;
								$count = 0; // Reset hitungan setiap step baru
							?>
								<div class="col-12 mt-3">
									<h5 class="text-primary">
										<?= $t->step; ?>:
										<?= isset($titles[$t->step]) ? $titles[$t->step] : "Step " . $t->step; ?>
										<hr>
									</h5>
								</div>
							<?php endif; ?>

							<div class="col-lg-2 col-md-6 col-sm-12 mb-3">
								<div class="card text-center shadow-sm">
									<div class="card-body">
										<p class="text-muted mb-2">
											<strong><?= $t->tahun_ajar; ?></strong> <br>
											Semester: <?= $t->semester == '1' ? 'Ganjil' : 'Genap'; ?>
										</p>
										<a href="<?= $t->link; ?>" class="btn btn-primary btn-sm" target="_blank">
											<i class="fas fa-eye"></i> Lihat File
										</a>
									</div>
								</div>
							</div>

							<?php
							$count++;
							if ($count % 6 == 0): ?>
					</div>
					<div class="row">
						<!-- Pindah ke baris baru setiap 4 tugas -->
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



<script>
	$(document).ready(function() {
		$('#saveStatus').on('click', function() {
			var id = $('#mahasiswaId').val(); // Ambil ID Mahasiswa
			var status = $('#changeStatus').val();
			var catatan = $('#catatan').val();
			var validator = $('#validator').val(); // Ambil validator otomatis dari input


			if (!id) {
				Swal.fire({
					icon: 'error',
					title: 'Oops...',
					text: 'ID Mahasiswa tidak ditemukan!'
				});
				return;
			}

			if (status === "") {
				Swal.fire({
					icon: 'warning',
					title: 'Pilih Status!',
					text: 'Silakan pilih status sebelum menyimpan.'
				});
				return;
			}

			// Konfirmasi sebelum menyimpan
			Swal.fire({
				title: 'Konfirmasi',
				text: "Apakah Anda yakin ingin mengubah status mahasiswa?",
				icon: 'question',
				showCancelButton: true,
				confirmButtonColor: '#3085d6',
				cancelButtonColor: '#d33',
				confirmButtonText: 'Ya, Simpan!'
			}).then((result) => {
				if (result.isConfirmed) {
					$.ajax({
						url: '<?= base_url("mahasiswa/update_status") ?>',
						type: 'POST',
						data: {
							id: id,
							status: status,
							catatan: catatan
						},
						dataType: 'json',
						beforeSend: function() {
							Swal.fire({
								title: 'Menyimpan...',
								text: 'Harap tunggu sebentar',
								allowOutsideClick: false,
								didOpen: () => {
									Swal.showLoading();
								}
							});
						},
						success: function(response) {
							if (response.success) {
								Swal.fire({
									icon: 'success',
									title: 'Berhasil!',
									text: response.message
								}).then(() => {
									location
										.reload(); // Reload halaman setelah sukses
								});
							} else {
								Swal.fire({
									icon: 'error',
									title: 'Gagal!',
									text: response.message
								});
							}
						},
						error: function(xhr, status, error) {
							Swal.fire({
								icon: 'error',
								title: 'Terjadi Kesalahan!',
								text: 'Gagal memperbarui status. Coba lagi nanti.'
							});
							console.log("AJAX Error: ", xhr.responseText);
						}
					});
				}
			});
		});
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


<?php include APPPATH . 'views/bagan/footer.php'; ?>
