<?php include APPPATH .'views/bagan/header.php'; ?>

<!-- Debug Info -->
<?php if (isset($debug_info)): ?>
<div class="alert alert-info" style="margin: 10px;">
    <strong>Debug Info:</strong><br>
    Tahun Ajar ID: <?= $debug_info['tahun_ajar_id'] ?? 'NULL' ?><br>
    Batch ID: <?= $debug_info['batch_id'] ?? 'NULL' ?><br>
    Active Config: <?= $debug_info['active_config'] ? 'Ada' : 'Tidak ada' ?><br>
    Total Mahasiswa: <?= $debug_info['total_mahasiswa'] ?>
</div>
<?php endif; ?>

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

<!--begin::Main-->
<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <div class="d-flex flex-column flex-column-fluid">
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container container-fluid">
                <div class="card card-flush">
                    <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                        <div class="card-title">
                            <h3 class="card-title align-items-start flex-column">
                                <span class="card-label fw-bold text-gray-900 fs-2">Daftar Mahasiswa Lapor Diri</span>
                                <span class="text-gray-500 mt-1 fw-semibold fs-6">Total <?= count($mahasiswa); ?> Mahasiswa</span>
                            </h3>
                            
                            <!-- Active Configuration Info -->
                            <?php if (isset($active_config) && $active_config): ?>
                            <div class="alert alert-light-primary d-flex align-items-center p-5 mt-3">
                                <i class="ki-duotone ki-information-5 fs-2hx text-primary me-4">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                    <span class="path3"></span>
                                </i>
                                <div class="d-flex flex-column">
                                    <h4 class="mb-1 text-dark">Konfigurasi Aktif </h4>
                                    <span>Menampilkan mahasiswa untuk <strong><?= $active_config->tahun_ajar_label ?></strong> - <strong><?= $active_config->nama_batch ?></strong></span>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                        
						<!-- Toolbar (Metronic Styled) -->
						<div class="card-toolbar w-100">
							<div class="d-flex flex-column gap-5 w-100">

								<!-- Top Row: Search + Print -->
								<div class="d-flex flex-wrap align-items-center justify-content-between gap-4">
									<!-- Search -->
									<div class="d-flex align-items-center">
										<div class="position-relative">
											<i class="ki-duotone ki-magnifier fs-2 text-gray-500 position-absolute top-50 translate-middle ms-5">
												<span class="path1"></span><span class="path2"></span>
											</i>
											<input id="search-mahasiswa"
												   type="text"
												   autocomplete="off"
												   class="form-control form-control-solid ps-13 w-300px w-lg-400px"
												   placeholder="Cari (NIK / Nama / Email / Dosen)">
											<button type="button"
													id="clearSearchMahasiswa"
													class="btn btn-sm btn-icon btn-active-light-danger position-absolute top-50 translate-middle-y end-0 me-2"
													style="display:none"
													title="Bersihkan">
												<i class="ki-duotone ki-cross fs-2">
													<span class="path1"></span><span class="path2"></span>
												</i>
											</button>
										</div>
									</div>

									<!-- Actions -->
									<div class="d-flex align-items-center gap-3">
										<button type="button"
												onclick="printTable()"
												class="btn btn-sm btn-light-danger fw-semibold">
											<i class="ki-duotone ki-printer fs-2 me-1">
												<span class="path1"></span><span class="path2"></span>
											</i>
											<span class="d-none d-sm-inline">Cetak</span>
										</button>
									</div>
								</div>

								<!-- Bottom Row: Filters -->
								<div class="d-flex flex-wrap align-items-center gap-5">
									<!-- Tahun Ajar & Batch -->
									<form method="GET"
										  action="<?= base_url('mahasiswa/list') ?>"
										  id="filter-form"
										  class="d-flex flex-wrap align-items-center gap-4">

										<div class="d-flex flex-column">
											<span class="text-gray-600 fs-8 fw-semibold mb-1">
												<i class="ki-duotone ki-calendar fs-5 me-1 text-gray-500">
													<span class="path1"></span><span class="path2"></span>
												</i>Tahun Ajar
											</span>
											<select name="tahun_ajar_id"
													id="filter-tahun-ajar"
													class="form-select form-select-sm form-select-solid min-w-150px">
												<option value="">Semua</option>
												<?php foreach ($tahun_ajar_list as $ta): ?>
													<option value="<?= $ta->id ?>" <?= ($selected_tahun_ajar == $ta->id) ? 'selected' : '' ?>>
														<?= $ta->label ?> <?= $ta->is_active ? '(Aktif)' : '' ?>
													</option>
												<?php endforeach; ?>
											</select>
										</div>

										<div class="d-flex flex-column">
											<span class="text-gray-600 fs-8 fw-semibold mb-1">
												<i class="ki-duotone ki-category fs-5 me-1 text-gray-500">
													<span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span>
												</i>Batch
											</span>
											<select name="batch_id"
													id="filter-batch"
													class="form-select form-select-sm form-select-solid min-w-140px">
												<option value="">Semua</option>
												<?php foreach ($batch_list as $batch): ?>
													<option value="<?= $batch->id ?>" <?= ($selected_batch == $batch->id) ? 'selected' : '' ?>>
														<?= $batch->nama_batch ?> <?= $batch->is_active ? '(Aktif)' : '' ?>
													</option>
												<?php endforeach; ?>
											</select>
										</div>

										<div class="d-flex align-items-end">
											<button type="submit"
													class="btn btn-sm btn-primary fw-semibold">
												<i class="ki-duotone ki-filter fs-2 me-1">
													<span class="path1"></span><span class="path2"></span>
												</i>
												<span class="d-none d-md-inline">Terapkan</span>
											</button>
										</div>
									</form>

									<div class="separator d-none d-lg-inline h-25px w-1px bg-gray-300"></div>

									<!-- Grade & Status -->
									<div class="d-flex flex-wrap align-items-center gap-4">
										<div class="d-flex flex-column">
											<span class="text-gray-600 fs-8 fw-semibold mb-1">
												<i class="ki-duotone ki-medal-star fs-5 me-1 text-gray-500">
													<span class="path1"></span><span class="path2"></span><span class="path3"></span>
												</i>Grade
											</span>
											<select id="filter-grade"
													class="form-select form-select-sm form-select-solid min-w-130px">
												<option value="all" selected>Semua</option>
												<option value="A">Grade A</option>
												<option value="B">Grade B</option>
												<option value="C">Grade C</option>
												<option value="D">Grade D</option>
												<option value="E">Grade E</option>
											</select>
										</div>

										<div class="d-flex flex-column">
											<span class="text-gray-600 fs-8 fw-semibold mb-1">
												<i class="ki-duotone ki-check-circle fs-5 me-1 text-gray-500">
													<span class="path1"></span><span class="path2"></span>
												</i>Status Penilaian
											</span>
											<select id="filter-status"
													class="form-select form-select-sm form-select-solid min-w-150px">
												<option value="all" selected>Semua</option>
												<option value="Sudah Dinilai">Sudah Dinilai</option>
												<option value="Belum Dinilai">Belum Dinilai</option>
											</select>
										</div>
									</div>
								</div>

							</div>
						</div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table align-middle table-row-dashed fs-6 gy-3" id="mahasiswa_table">
                                <thead>
                                    <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                                        <th class="text-center" style="width: 50px;">#</th>
                                        <th>NIK</th>
                                        <th>Nama</th>
                                        <th>Tahun Ajar</th>
                                        <th>Batch</th>
                                        <th>Email</th>
                                        <th>Dosen Penilai</th>
                                        <th>Total Nilai</th>
                                        <th>Grade</th>
                                        <th>Tanggal Koreksi</th>
                                    </tr>
                                </thead>
                                <tbody class="fw-bold text-gray-600">
                                    <?php if (!empty($mahasiswa)): ?>
                                        <?php $no = 1; foreach ($mahasiswa as $mhs) : ?>
                                        <?php 
                                            $nilai = $mhs->total_nilai ?: 0;
                                            $grade = ($nilai >= 85) ? "A" : (($nilai >= 70) ? "B" : (($nilai >= 55) ? "C" : (($nilai >= 40) ? "D" : "E")));
                                            $status_penilaian = $mhs->total_nilai ? "Sudah Dinilai" : "Belum Dinilai";
                                        ?>
                                        <tr data-grade="<?= $grade ?>" data-status="<?= $status_penilaian ?>">
                                            <td class="text-center">
                                                <span class="badge badge-light-secondary fs-7"><?= $no++ ?></span>
                                            </td>
                                            <td><?= $mhs->nik ?></td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <!-- <div class="symbol symbol-35px me-3">
                                                        <img src="<?= base_url('uploads/' . $mhs->photo) ?>" alt="<?= $mhs->nama ?>" class="rounded-circle" onerror="this.src='<?= base_url('assets/media/avatars/blank.png') ?>'">
                                                    </div> -->
                                                    <div>
                                                        <a href="#" class="text-gray-900 fw-bold text-hover-primary fs-6"><?= $mhs->nama ?></a>
                                                        <span class="text-muted fw-semibold d-block fs-7"><?= $mhs->nim ?></span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge badge-light-primary fs-7">
                                                    <?= isset($mhs->tahun_ajar_label) ? $mhs->tahun_ajar_label : ($mhs->mhs_tahun ? $mhs->mhs_tahun : '-') ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-light-info fs-7">
                                                    <?= isset($mhs->batch_nama) ? $mhs->batch_nama : '-' ?>
                                                </span>
                                            </td>
                                            <td><?= $mhs->email ?></td>
                                            <td><?= isset($mhs->dosen_penilai_nama) ? $mhs->dosen_penilai_nama : 'Belum ditentukan' ?></td>
                                            <td>
                                                <span class="badge badge-light-<?= ($nilai >= 70) ? 'success' : (($nilai >= 55) ? 'warning' : 'danger') ?> fs-7">
                                                    <?= $nilai ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-light-<?= ($grade == 'A') ? 'success' : (($grade == 'B') ? 'primary' : (($grade == 'C') ? 'warning' : 'danger')) ?>">
                                                    <?= $grade ?>
                                                </span>
                                            </td>
                                            <td><?= $mhs->tgl_dinilai ? date('d/m/Y', strtotime($mhs->tgl_dinilai)) : '-' ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="10" class="text-center text-muted py-10">
                                                <div class="d-flex flex-column align-items-center">
                                                    <i class="ki-duotone ki-file-search fs-3x text-muted mb-3">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                        <span class="path3"></span>
                                                    </i>
                                                    <span class="fs-6">Tidak ada data mahasiswa</span>
                                                    <span class="fs-7">Silakan pilih tahun ajar dan batch untuk melihat data</span>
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

<style>
    /* Hide default DataTables filter */
    .dataTables_filter{display:none!important}
    
    /* Enhanced search input styling */
    #search-mahasiswa {
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }
    #search-mahasiswa:focus{
        border-color:#0d6efd;
        box-shadow:0 0 0 3px rgba(13,110,253,.15);
        transform: scale(1.02);
    }
    
    /* Filter section styling */
    .card-toolbar {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 0.625rem;
        padding: 1.5rem;
        margin-bottom: 1rem;
    }
    
    .separator-border-dashed {
        background: linear-gradient(to bottom, transparent 0%, #dee2e6 45%, #dee2e6 55%, transparent 100%);
    }
    
    /* Table row hover effect */
    #mahasiswa_table tbody tr:hover {
        background-color: rgba(58, 125, 233, 0.05);
        transform: scale(1.01);
        transition: all 0.2s ease;
    }
    
    /* Badge styling enhancements */
    .badge {
        font-weight: 600;
        letter-spacing: 0.5px;
    }
    
    /* Responsive design */
    @media (max-width: 768px) {
        .card-toolbar {
            padding: 1rem;
        }
        
        .d-flex.justify-content-between {
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 1rem !important;
        }
        
        .d-flex.gap-2, .d-flex.gap-3 {
            justify-content: center;
            flex-wrap: wrap;
        }
        
        #search-mahasiswa {
            width: 100% !important;
            max-width: none !important;
        }
    }
    
    @media (max-width: 576px) {
        .form-select-sm {
            min-width: 100px !important;
        }
    }
    
    /* Tooltip styling */
    .tooltip {
        font-size: 0.75rem;
    }
    
    /* Form styling */
    .form-select-solid {
        background-color: #f5f8fa;
        border: 1px solid #e1e5e9;
        transition: all 0.15s ease-in-out;
    }
    
    .form-select-solid:focus {
        background-color: #ffffff;
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
    }
    
    /* Print button enhancement */
    .btn:hover {
        transform: translateY(-1px);
        transition: all 0.2s ease;
    }
</style>

<script>
"use strict";

// Loader utilities (stable DataTables pattern)
function loadScript(src){return new Promise((res,rej)=>{if(document.querySelector('script[data-src="'+src+'"]')) return res();const s=document.createElement('script');s.src=src;s.async=true;s.dataset.src=src;s.onload=()=>res();s.onerror=()=>rej(new Error('Gagal memuat '+src));document.head.appendChild(s);});}
function loadCss(href){return new Promise(r=>{if([...document.styleSheets].some(ss=>ss.href && ss.href.includes(href))) return r();const l=document.createElement('link');l.rel='stylesheet';l.href=href;l.onload=r;document.head.appendChild(l);});}
async function ensureJQuery(){if(window.jQuery) return;try{await loadScript('<?= base_url('assets/plugins/global/plugins.bundle.js') ?>');}catch(e){}if(!window.jQuery){await loadScript('https://code.jquery.com/jquery-3.7.1.min.js');}}
async function ensureSweetAlert(){if(window.Swal) return;await loadScript('https://cdn.jsdelivr.net/npm/sweetalert2@11');}
async function ensureDataTables(){if(window.jQuery && jQuery.fn && jQuery.fn.DataTable) return;await loadScript('https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js');await loadScript('https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js');await loadCss('https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css');}

const FLASH_ERR = <?= json_encode($this->session->flashdata('error') ?: null) ?>;
const FLASH_OK  = <?= json_encode($this->session->flashdata('success') ?: null) ?>;

let mahasiswaTable = null;

function initMahasiswaTable(){
    if(!document.getElementById('mahasiswa_table')) return;
    mahasiswaTable = jQuery('#mahasiswa_table').DataTable({
        pageLength:25,
        lengthMenu:[[10,25,50,100,-1],[10,25,50,100,'Semua']],
        order:[],
        columnDefs:[
            {targets:0, orderable:false, searchable:false, className:'text-center'} // No urut
        ],
        responsive: true,
        language:{
            lengthMenu:'Tampilkan _MENU_ data',
            zeroRecords:'Data tidak ditemukan',
            info:'Menampilkan _START_ - _END_ dari _TOTAL_ data',
            infoEmpty:'Tidak ada data',
            infoFiltered:'(disaring dari _MAX_ total data)',
            paginate:{first:'Pertama', last:'Terakhir', next:'Selanjutnya', previous:'Sebelumnya'}
        },
        dom: '<"d-flex justify-content-between align-items-center"<"d-flex align-items-center"l><"d-flex align-items-center"f>>rtip',
        initComplete: function() {
            // Initialize tooltips for action buttons
            if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
                const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltipTriggerList.map(function (tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
            }
        }
    });
}

function bindSearch(){
    const inp = document.getElementById('search-mahasiswa');
    const clearBtn = document.getElementById('clearSearchMahasiswa');
    if(!inp) return;
    
    function apply(v){ 
        if(mahasiswaTable){ 
            mahasiswaTable.search(v).draw(); 
            // Re-initialize tooltips after search
            setTimeout(initTooltips, 100);
        } 
        (v && v.trim()!=='') ? clearBtn.style.display='inline-block' : clearBtn.style.display='none'; 
    }
    
    inp.addEventListener('keyup', e=>{ 
        if(e.key==='Escape'){ 
            inp.value=''; 
            apply(''); 
            return; 
        } 
        apply(e.target.value); 
    });
    
    clearBtn.addEventListener('click', ()=>{
        inp.value=''; 
        apply(''); 
        inp.focus();
    });
}

function initTooltips() {
    if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
        // Dispose existing tooltips first
        const existingTooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        existingTooltips.forEach(el => {
            const tooltip = bootstrap.Tooltip.getInstance(el);
            if (tooltip) tooltip.dispose();
        });
        
        // Initialize new tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
}

function showFlash(){ if(!window.Swal) return; if(FLASH_OK){Swal.fire({icon:'success', text:FLASH_OK, buttonsStyling:false, confirmButtonText:'OK', customClass:{confirmButton:'btn btn-primary'}});} if(FLASH_ERR){Swal.fire({icon:'error', text:FLASH_ERR, buttonsStyling:false, confirmButtonText:'OK', customClass:{confirmButton:'btn btn-primary'}});} }

function applyFilters() {
    if(!mahasiswaTable) return;
    const gradeFilter = jQuery('#filter-grade').val();
    const statusFilter = jQuery('#filter-status').val();
    
    mahasiswaTable.rows().every(function(){
        const row = this.node();
        const grade = jQuery(row).data('grade');
        const status = jQuery(row).data('status');
        let showRow = true;
        
        if(gradeFilter !== 'all' && grade !== gradeFilter) showRow = false;
        if(statusFilter !== 'all' && status !== statusFilter) showRow = false;
        
        jQuery(row).toggle(showRow);
    });
    
    mahasiswaTable.draw();
    
    // Re-initialize tooltips after filtering
    setTimeout(initTooltips, 100);
}

function printTable() {
    const printWindow = window.open('', '_blank');
    const tableContent = document.getElementById('mahasiswa_table').outerHTML;
    
    printWindow.document.write(`
        <html>
        <head>
            <title>Daftar Mahasiswa Lapor Diri</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; font-weight: bold; }
                .dropdown { display: none; }
                h1 { text-align: center; margin-bottom: 30px; }
                .print-date { text-align: right; margin-bottom: 20px; font-size: 12px; }
            </style>
        </head>
        <body>
            <h1>Daftar Mahasiswa Lapor Diri</h1>
            <div class="print-date">Dicetak pada: ${new Date().toLocaleDateString('id-ID')}</div>
            ${tableContent}
        </body>
        </html>
    `);
    
    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
    printWindow.close();
}
window.printTable = printTable;

(async function start(){
    try{ 
        await ensureJQuery(); 
        await ensureSweetAlert(); 
        await ensureDataTables(); 
        initMahasiswaTable(); 
        bindSearch(); 
        showFlash();
        
        // Initialize tooltips
        setTimeout(initTooltips, 200);
        
        // Bind filter events
        jQuery('#filter-grade, #filter-status').change(applyFilters);
        
        // Auto-submit form handlers
        jQuery('#filter-tahun-ajar').change(function() {
            const tahunAjarId = jQuery(this).val();
            jQuery('#filter-batch').html('<option value="">Loading...</option>').prop('disabled', true);
            if (tahunAjarId) {
                jQuery.ajax({
                    url: '<?= base_url('mahasiswa/get_batch_list') ?>',
                    method: 'GET',
                    data: { tahun_ajar_id: tahunAjarId },
                    dataType: 'json',
                    success: function(data) {
                        let batchOptions = '<option value="">Pilih Batch</option>';
                        data.forEach(function(batch) {
                            const activeLabel = batch.is_active == '1' ? ' (Aktif)' : '';
                            const selected = batch.is_active == '1' ? 'selected' : '';
                            batchOptions += `<option value="${batch.id}" ${selected}>${batch.nama_batch}${activeLabel}</option>`;
                        });
                        jQuery('#filter-batch').html(batchOptions).prop('disabled', false);
                    },
                    error: function() {
                        jQuery('#filter-batch').html('<option value="">Error loading batch</option>').prop('disabled', false);
                    }
                });
            } else {
                jQuery('#filter-batch').html('<option value="">Pilih Batch</option>').prop('disabled', false);
            }
            setTimeout(function() { jQuery('#filter-form').submit(); }, 500);
        });
        
        jQuery('#filter-batch').change(function() {
            setTimeout(function() { jQuery('#filter-form').submit(); }, 300);
        });
        
        // Set default active filters based on server data
        <?php if (isset($active_config) && $active_config && !$selected_tahun_ajar): ?>
            jQuery('#filter-tahun-ajar').val('<?= $active_config->tahun_ajar_id ?>').change();
        <?php endif; ?>
        
        applyFilters();
    }
    catch(e){ console.error(e); if(window.Swal){ Swal.fire({icon:'error', text:'Gagal memuat resource tabel.'}); }}
})();
</script>

<?php include APPPATH .'views/bagan/footer.php'; ?>
