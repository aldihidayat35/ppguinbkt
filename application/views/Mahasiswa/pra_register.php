<?php
// file: application/views/mahasiswa_preregister/index.php
?>
<?php include APPPATH . 'views/bagan/header.php'; ?>

<!-- ========================= Styles ========================= -->
<!-- Prioritas lokal, fallback ke CDN -->
<link rel="stylesheet" href="<?= base_url('assets/plugins/custom/datatables/datatables.bundle.css') ?>" onerror="this.onerror=null;this.href='https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css';">
<!-- Responsive ext CSS (tambahan penting) -->
<link rel="stylesheet" href="<?= base_url('assets/plugins/custom/datatables/responsive.bootstrap5.min.css') ?>" onerror="this.onerror=null;this.href='https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css';">

<style>
	/* === Custom Inline Search Styles === */
	#customSearchWrapper{background:#f9f9fc;border:1px solid #e3e6ef;border-radius:8px;padding:12px 16px;margin-bottom:16px;display:flex;flex-wrap:wrap;align-items:center;gap:10px}
	#customSearchWrapper .search-icon{color:#5e6278;font-size:1.5rem}
	#customSearch{flex:1;min-width:220px;border:1px solid #d9dce3;border-radius:6px;padding:8px 12px;outline:none;transition:all .15s;font-size:.925rem}
	#customSearch:focus{border-color:#0d6efd;box-shadow:0 0 0 2px rgba(13,110,253,.15)}
	#clearSearchBtn{display:none}
	#customSearchHelper{font-size:.7rem;color:#7e8299;width:100%;margin-top:-4px;padding-left:2px}
	.dataTables_filter{display:none!important}
	@media (max-width:600px){#customSearchWrapper{padding:10px 12px}#customSearch{width:100%}}
</style>

<!-- ========================= Main ========================= -->
<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
	<div class="d-flex flex-column flex-column-fluid">
		<div id="kt_app_content" class="app-content flex-column-fluid">
			<div id="kt_app_content_container" class="app-container container-fluid">
				<div class="card card-flush">
					<div class="card-header align-items-center py-5 gap-2 gap-md-5">
						<div class="card-title">
							<h3 class="card-title align-items-start flex-column">
								<span class="card-label fw-bold text-gray-900 fs-2">
									<i class="ki-solid ki-user-plus text-primary fs-2 me-2"></i>
									Mahasiswa Pra-Register
								</span>
								<span class="text-gray-500 mt-1 fw-semibold fs-6">
									Total <?= count($mahasiswa); ?> Mahasiswa Belum Memiliki NPK & Belum Lapor Diri
								</span>
							</h3>

							<?php if (isset($active_config) && $active_config): ?>
								<div class="alert alert-light-info d-flex align-items-center p-5 mt-3">
									<i class="ki-duotone ki-information-5 fs-2hx text-info me-4"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
									<div class="d-flex flex-column">
										<h4 class="mb-1 text-dark">Konfigurasi Aktif</h4>
										<span>Menampilkan mahasiswa untuk <strong><?= $active_config->tahun_ajar_label ?></strong> - <strong><?= $active_config->nama_batch ?></strong></span>
									</div>
								</div>
							<?php endif; ?>
						</div>

						<div class="card-toolbar">
							<div class="d-flex gap-2">
								<button type="button" class="btn btn-danger" id="deleteSelectedBtn" style="display:none" onclick="deleteSelectedMahasiswa()">
									<i class="ki-solid ki-trash fs-2"></i>
									Hapus Terpilih (<span id="selectedCount">0</span>)
								</button>
								<a href="<?= site_url('MahasiswaPraRegister/import') ?>" class="btn btn-success">
									<i class="ki-solid ki-file-up fs-2"></i>
									Import Excel
								</a>
								<a href="<?= site_url('MahasiswaPraRegister/create') ?>" class="btn btn-primary">
									<i class="ki-solid ki-plus fs-2"></i>
									Tambah Mahasiswa Pra-Register
								</a>
							</div>
						</div>
					</div>

					<div class="card-body">
						<!-- Filter -->
				

						<!-- Table Section -->
						<?php if (empty($mahasiswa)): ?>
							<div class="text-center py-10">
								<div class="mb-5">
									<i class="ki-duotone ki-user-tick fs-5x text-gray-400"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
								</div>
								<h4 class="text-gray-600 mb-3">Tidak Ada Mahasiswa Pra-Register</h4>
								<p class="text-gray-500 fs-6 mb-6">Semua mahasiswa sudah mengisi lapor diri atau belum ada yang terdaftar.</p>
								<a href="<?= site_url('MahasiswaPraRegister/create') ?>" class="btn btn-primary"><i class="ki-solid ki-plus fs-4 me-1"></i>Tambah Mahasiswa Pra-Register</a>
							</div>
						<?php else: ?>

							<!-- === Custom Search Bar === -->
							<div id="customSearchWrapper">
								<i class="ki-duotone ki-magnifier search-icon"><span class="path1"></span><span class="path2"></span></i>
								<input type="text" id="customSearch" placeholder="Ketik untuk mencari NIK / Nama / Status / Batch / Tahun Ajar..." autocomplete="off" />
								<button type="button" id="clearSearchBtn" class="btn btn-light btn-sm"><i class="ki-solid ki-cross fs-6 me-1"></i>Bersihkan</button>
								<div id="customSearchHelper">Enter / Esc: jalankan & hapus | Live search aktif otomatis</div>
							</div>

							<div class="table-responsive">
								<table class="table table-row-bordered table-row-gray-100 align-middle gs-0 gy-3" id="kt_table_mahasiswa">
									<thead>
										<tr class="fw-bold text-muted">
											<th class="w-25px">
												<div class="form-check form-check-sm form-check-custom form-check-solid">
													<input class="form-check-input" type="checkbox" id="selectAll" />
												</div>
											</th>
											<th class="w-25px">#</th>
											<th class="min-w-150px">NIK</th>
											<th class="min-w-200px">Nama</th>
											<th class="min-w-150px">Tahun Ajar</th>
											<th class="min-w-120px">Batch</th>
											<th class="min-w-120px">Status</th>
											<th class="min-w-120px">Step</th>
											<th class="min-w-100px text-end">Aksi</th>
										</tr>
									</thead>
									<tbody>
										<?php $no = 1; foreach ($mahasiswa as $mhs): ?>
											<tr>
												<td>
													<div class="form-check form-check-sm form-check-custom form-check-solid">
														<input class="form-check-input row-checkbox" type="checkbox" value="<?= $mhs->id ?>" data-nama="<?= htmlspecialchars($mhs->nama, ENT_QUOTES) ?>" />
													</div>
												</td>
												<td><?= $no++ ?></td>
												<td>
													<div class="d-flex align-items-center">
														<div class="symbol symbol-40px me-3">
															<div class="symbol-label bg-light-primary text-primary fw-bold">
																<?= strtoupper(substr($mhs->nama, 0, 2)) ?>
															</div>
														</div>
														<div class="d-flex flex-column">
															<span class="text-gray-800 fw-bold"><?= $mhs->nik ?></span>
															<span class="text-gray-500 fs-7">Password: <?= $mhs->nik ?></span>
														</div>
													</div>
												</td>
												<td><span class="text-gray-800 fw-bold"><?= $mhs->nama ?></span></td>
												<td><span class="badge badge-light-info fs-7"><?= $mhs->tahun_ajar_label ?: 'Tidak Ada' ?></span></td>
												<td><span class="badge badge-light-success fs-7"><?= $mhs->batch_nama ?: 'Tidak Ada' ?></span></td>
												<td>
													<?php
														$status_class = 'badge-light-secondary';
														if ($mhs->status === 'Belum Mendaftar') $status_class = 'badge-light-warning';
														elseif ($mhs->status === 'Proses Mendaftar') $status_class = 'badge-light-primary';
													?>
													<span class="badge <?= $status_class ?> fs-7"><?= $mhs->status ?></span>
												</td>
												<td>
													<div class="d-flex align-items-center">
														<span class="badge badge-light-info fs-7 me-2">Step <?= (int)$mhs->step ?>/4</span>
														<div class="progress h-6px bg-light-info rounded-pill flex-grow-1" style="min-width:50px">
															<div class="progress-bar bg-info rounded-pill" style="width: <?= min(100, max(0, ($mhs->step/4)*100)) ?>%"></div>
														</div>
													</div>
												</td>
												<td class="text-end">
													<div class="dropdown">
														<button class="btn btn-sm btn-light btn-flex btn-center" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end"><i class="ki-solid ki-dots-horizontal fs-5"></i></button>
														<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-175px py-4" data-kt-menu="true">
															<div class="menu-item px-3"><a href="<?= site_url('MahasiswaPraRegister/edit/' . $mhs->id) ?>" class="menu-link px-3"><i class="ki-solid ki-pencil fs-6 me-2"></i>Edit Data</a></div>
															<div class="menu-item px-3"><a href="javascript:void(0)" onclick="resetPassword(<?= $mhs->id ?>)" class="menu-link px-3"><i class="ki-solid ki-key fs-6 me-2"></i>Reset Password</a></div>
															<div class="menu-item px-3"><a href="javascript:void(0)" onclick="deleteMahasiswa(<?= $mhs->id ?>, '<?= addslashes($mhs->nama) ?>')" class="menu-link px-3 text-danger"><i class="ki-solid ki-trash fs-6 me-2"></i>Hapus</a></div>
														</div>
													</div>
												</td>
											</tr>
										<?php endforeach; ?>
									</tbody>
								</table>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- ========================= Scripts ========================= -->
<script>
	// --- Loader util (Promise-based) ---
	function loadScript(src){
		return new Promise((resolve, reject)=>{
			if(document.querySelector('script[data-src="'+src+'"]')) return resolve();
			const s=document.createElement('script');
			s.src=src; s.async=true; s.dataset.src=src;
			s.onload=()=>resolve(); s.onerror=()=>reject(new Error('Gagal memuat '+src));
			document.head.appendChild(s);
		});
	}
	function loadCss(href){
		return new Promise((resolve)=>{
			if([...document.styleSheets].some(ss=>ss.href && ss.href.includes(href))) return resolve();
			const l=document.createElement('link'); l.rel='stylesheet'; l.href=href; l.onload=resolve; document.head.appendChild(l);
		});
	}

	async function ensureJQuery(){
		if(window.jQuery) return;
		try{
			// Coba lokal (plugins bundle) bila tersedia
			await loadScript('<?= base_url('assets/plugins/global/plugins.bundle.js') ?>');
		}catch(e){/* ignore */}
		if(!window.jQuery){
			await loadScript('https://code.jquery.com/jquery-3.7.1.min.js');
		}
	}
	async function ensureSweetAlert(){
		if(window.Swal) return; await loadScript('https://cdn.jsdelivr.net/npm/sweetalert2@11');
	}
	async function ensureDataTables(){
		if(window.jQuery && jQuery.fn && jQuery.fn.DataTable) return;
		await loadScript('https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js');
		await loadScript('https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js');
		// Responsive ext
		await loadScript('https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js');
		await loadScript('https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js');
		// Fallback CSS (jaga-jaga jika bundle lokal gagal)
		await loadCss('https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css');
		await loadCss('https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css');
	}

	// Ambil flash message PHP (ditampilkan setelah Swal siap)
	const FLASH_ERROR = <?= json_encode($this->session->flashdata('error') ?: null) ?>;
	const FLASH_SUCCESS = <?= json_encode($this->session->flashdata('success') ?: null) ?>;

	// Global state untuk hapus massal
	let selectedIds = [];
	let table = null; // DataTable instance

	// --- Aksi tombol & helper swal ---
	function showFlashIfAny(){
		if(!window.Swal) return;
		if(FLASH_ERROR){ Swal.fire({icon:'error', title:'Error', text:FLASH_ERROR, confirmButtonColor:'#d33'}); }
		if(FLASH_SUCCESS){ Swal.fire({icon:'success', title:'Berhasil!', text:FLASH_SUCCESS, confirmButtonColor:'#3085d6'}); }
	}

	function deleteSelectedMahasiswa(){
		if(!selectedIds.length){
			return Swal.fire({icon:'warning', title:'Peringatan', text:'Pilih mahasiswa yang akan dihapus terlebih dahulu', confirmButtonColor:'#3085d6'});
		}
		const selectedNames = Array.from(document.querySelectorAll('.row-checkbox:checked')).map(cb=>cb.dataset.nama);
		Swal.fire({
			title:'Hapus '+selectedIds.length+' Mahasiswa?',
			html:'<div class="text-left"><p><strong>Mahasiswa yang akan dihapus:</strong></p><ul class="list-unstyled"><li>'+selectedNames.join('</li><li>')+'</li></ul><p class="text-danger mt-3"><i class="ki-outline ki-warning fs-3 me-2"></i>Data akan dihapus secara permanen!</p></div>',
			icon:'warning', showCancelButton:true, confirmButtonColor:'#d33', cancelButtonColor:'#3085d6', confirmButtonText:'Ya, Hapus Semua!', cancelButtonText:'Batal', width:'500px'
		}).then((res)=>{
			if(!res.isConfirmed) return;
			Swal.fire({title:'Menghapus Data...', html:'Mohon tunggu sebentar', allowOutsideClick:false, allowEscapeKey:false, showConfirmButton:false, didOpen:()=>Swal.showLoading()});
			jQuery.ajax({
				url:'<?= site_url('MahasiswaPraRegister/delete_multiple') ?>', type:'POST', dataType:'json',
				data:{ ids:selectedIds, '<?= $this->security->get_csrf_token_name() ?>':'<?= $this->security->get_csrf_hash() ?>' }
			}).done(function(resp){
				if(resp && resp.success){
					Swal.fire({icon:'success', title:'Berhasil!', text:resp.message||'Data dihapus', confirmButtonColor:'#3085d6'}).then(()=>location.reload());
				}else{
					Swal.fire({icon:'error', title:'Error', text:(resp && resp.message)||'Terjadi kesalahan saat menghapus data', confirmButtonColor:'#d33'});
				}
			}).fail(function(){
				Swal.fire({icon:'error', title:'Error', text:'Terjadi kesalahan koneksi', confirmButtonColor:'#d33'});
			});
		});
	}
	window.deleteSelectedMahasiswa = deleteSelectedMahasiswa; // ekspor ke global untuk tombol

	function resetPassword(id){
		Swal.fire({title:'Reset Password?', text:'Password akan direset ke NIK mahasiswa', icon:'question', showCancelButton:true, confirmButtonColor:'#3085d6', cancelButtonColor:'#d33', confirmButtonText:'Ya, Reset!', cancelButtonText:'Batal'}).then((r)=>{
			if(r.isConfirmed){ location.href = '<?= site_url('MahasiswaPraRegister/reset_password') ?>/'+id; }
		});
	}
	window.resetPassword = resetPassword;

	function deleteMahasiswa(id, nama){
		Swal.fire({title:'Hapus Mahasiswa?', text:'Mahasiswa "'+nama+'" akan dihapus secara permanen', icon:'warning', showCancelButton:true, confirmButtonColor:'#d33', cancelButtonColor:'#3085d6', confirmButtonText:'Ya, Hapus!', cancelButtonText:'Batal'}).then((r)=>{
			if(r.isConfirmed){ location.href = '<?= site_url('MahasiswaPraRegister/delete') ?>/'+id; }
		});
	}
	window.deleteMahasiswa = deleteMahasiswa;

	// --- Checkbox util ---
	function updateSelectedItems(){
		selectedIds = [];
		jQuery('.row-checkbox:checked').each(function(){ selectedIds.push(this.value); });
		jQuery('#selectedCount').text(selectedIds.length);
		(selectedIds.length>0) ? jQuery('#deleteSelectedBtn').show() : jQuery('#deleteSelectedBtn').hide();
	}
	function updateSelectAllCheckbox(){
		const total = jQuery('.row-checkbox').length;
		const checked = jQuery('.row-checkbox:checked').length;
		const $all = jQuery('#selectAll');
		if(checked===0){ $all.prop('indeterminate', false).prop('checked', false); }
		else if(checked===total){ $all.prop('indeterminate', false).prop('checked', true); }
		else{ $all.prop('indeterminate', true); }
	}

	// --- Pencarian kustom ---
	function applyCustomSearch(val){
		if(table){ table.search(val).draw(); }
		(val && val.trim()!=='') ? jQuery('#clearSearchBtn').show() : jQuery('#clearSearchBtn').hide();
	}

	// --- Inisialisasi DataTables ---
	function initMahasiswaTable(){
		table = jQuery('#kt_table_mahasiswa').DataTable({
			responsive: true,
			pageLength: 25,
			searching: true,
			dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6">>' +
				 '<"row"<"col-sm-12"tr>>' +
				 '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
			lengthMenu: [[10,25,50,100,-1],[10,25,50,100,'Semua']],
			order: [[1,'asc']],
			language: {
				lengthMenu: 'Tampilkan _MENU_ data per halaman',
				zeroRecords: 'Data tidak ditemukan',
				info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
				infoEmpty: 'Tidak ada data tersedia',
				infoFiltered: '(difilter dari _MAX_ total data)',
				search: 'Cari:',
				searchPlaceholder: 'Cari NIK, Nama, Status...',
				paginate: { first:'Pertama', last:'Terakhir', next:'Selanjutnya', previous:'Sebelumnya' }
			},
			columnDefs: [{ targets: 0, orderable: false, searchable: false }],
			drawCallback: function(){ updateSelectedItems(); updateSelectAllCheckbox(); }
		});

		// Nilai awal pencarian (jika ada)
		const initVal = jQuery('#customSearch').val();
		if(initVal){ table.search(initVal).draw(); jQuery('#clearSearchBtn').show(); }
	}

	// --- Boot: dipanggil setelah semua deps siap ---
	function boot(){
		// Event: Select All
		jQuery('#selectAll').on('change', function(){
			const isChecked = jQuery(this).is(':checked');
			jQuery('.row-checkbox').prop('checked', isChecked).trigger('change');
		});
		// Delegation: per baris
		jQuery(document).on('change', '.row-checkbox', function(){ updateSelectedItems(); updateSelectAllCheckbox(); });

		// Search input
		jQuery(document).on('keyup change', '#customSearch', function(e){
			if(e.key==='Escape'){ jQuery(this).val(''); applyCustomSearch(''); return; }
			applyCustomSearch(this.value);
		});
		jQuery('#clearSearchBtn').on('click', function(){ jQuery('#customSearch').val(''); applyCustomSearch(''); jQuery('#customSearch').focus(); });

		// Init DataTable
		if(document.getElementById('kt_table_mahasiswa')){ initMahasiswaTable(); }

		// Tampilkan flash
		showFlashIfAny();
	}

	// --- Start up sequence ---
	(async function start(){
		try{
			await ensureJQuery();
			await ensureSweetAlert();
			await ensureDataTables();
			boot();
		}catch(err){
			console.error(err);
			// Penting: jangan biarkan halaman mati total
			if(window.Swal){ Swal.fire({icon:'error', title:'Asset Error', text:'Gagal memuat aset tabel. Tabel tetap tampil tanpa fitur interaktif.'}); }
		}
	})();
</script>

<?php include APPPATH . 'views/bagan/footer.php'; ?>
