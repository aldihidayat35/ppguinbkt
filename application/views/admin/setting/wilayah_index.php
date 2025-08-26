<?php include APPPATH . 'views/bagan/header.php'; ?>

<!--begin::Main-->
<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
            <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">Data Wilayah</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="<?= base_url('Dashboard') ?>" class="text-muted text-hover-primary">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Setting</li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Data Wilayah</li>
                    </ul>
                </div>
            </div>
        </div>
        <!--end::Toolbar-->

        <!--begin::Content-->
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <!--begin::Content container-->
            <div id="kt_app_content_container" class="app-container container-xxl">
                <!--begin::Card-->
                <div class="card">
                    <!--begin::Card header-->
                    <div class="card-header border-0 pt-6">
                        <div class="d-flex justify-content-between align-items-center w-100 flex-wrap gap-3">
                            <!-- Search Section -->
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <div class="position-relative">
                                    <i class="ki-solid ki-magnifier fs-3 position-absolute ms-5 top-50 translate-middle-y text-gray-500"></i>
                                    <input type="text" class="form-control form-control-solid w-300px ps-12" placeholder="Cari wilayah (Provinsi / Kabupaten / Kecamatan / ID)..." id="search_wilayah" autocomplete="off">
                                </div>
                                <button type="button" id="clearSearchWilayah" class="btn btn-light btn-sm" style="display:none">
                                    <i class="ki-solid ki-cross fs-6 me-1"></i>Bersihkan
                                </button>
                                <div class="text-muted small d-none d-md-block" id="searchHelpWilayah">ESC untuk hapus cepat</div>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="d-flex gap-2" data-kt-customer-table-toolbar="base">
                                <a href="<?= site_url('admin/wilayah/import') ?>" class="btn btn-success">
                                    <i class="ki-solid ki-file-up fs-2"></i>
                                    Import Excel
                                </a>
                                <a href="<?= site_url('admin/wilayah/add') ?>" class="btn btn-primary">
                                    <i class="ki-solid ki-plus fs-2"></i>
                                    Tambah Wilayah
                                </a>
                            </div>
                        </div>
                    </div>
                    <!--end::Card header-->

                    <!--begin::Card body-->
                    <div class="card-body pt-0">
                        <!-- Flash Messages -->
                        <div id="flash_messages"></div>

                        <!-- Table Wilayah -->
						<div class="table-responsive">
							<table class="table table-rounded table-striped border gy-7 gs-7" id="kt_table_wilayah">
								<thead>
									<tr class="fw-semibold fs-6 text-gray-800 border-bottom-2 border-gray-200">
										<th class="min-w-50px">No</th>
										<th class="min-w-100px">ID Kecamatan</th>
										<th class="min-w-150px">Provinsi</th>
										<th class="min-w-150px">Kabupaten</th>
										<th class="min-w-150px">Kecamatan</th>
										<th class="text-end min-w-100px">Aksi</th>
									</tr>
								</thead>
								<tbody>
									<?php if (!empty($wilayah)): $no = 1; ?>
										<?php foreach ($wilayah as $item): ?>
											<tr>
												<td><?= $no++ ?></td>
												<td><?= htmlspecialchars($item->id_kecamatan) ?></td>
												<td><?= htmlspecialchars($item->provinsi) ?></td>
												<td><?= htmlspecialchars($item->kabupaten) ?></td>
												<td><?= htmlspecialchars($item->kecamatan) ?></td>
												<td class="text-end">
													<a href="#" class="btn btn-light btn-active-light-primary btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
														Aksi
														<span class="svg-icon svg-icon-5 m-0">
															<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
																<path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
															</svg>
														</span>
													</a>
													<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4" data-kt-menu="true">
														<div class="menu-item px-3">
															<a href="<?= site_url('admin/wilayah/edit/' . $item->id) ?>" class="menu-link px-3">
																<i class="ki-solid ki-pencil fs-5 me-2"></i>Edit
															</a>
														</div>
														<div class="menu-item px-3">
															<a href="javascript:void(0)" class="menu-link px-3 text-danger" onclick="deleteWilayah(<?= $item->id ?>)">
																<i class="ki-solid ki-trash fs-5 me-2"></i>Hapus
															</a>
														</div>
													</div>
												</td>
											</tr>
										<?php endforeach; ?>
									<?php else: ?>
										<tr>
											<td colspan="6" class="text-center py-10">
												<div class="text-gray-400">
													<i class="ki-solid ki-information-5 fs-2x mb-3"></i>
													<p>Belum ada data wilayah</p>
												</div>
											</td>
										</tr>
									<?php endif; ?>
								</tbody>
							</table>
						</div>
                    </div>
                    <!--end::Card body-->
                </div>
                <!--end::Card-->
            </div>
            <!--end::Content container-->
        </div>
        <!--end::Content-->
    </div>
    <!--end::Content wrapper-->
</div>
<!--end::Main-->

<!--begin::Modal - Tambah Wilayah-->
<!-- Modal dihapus karena menggunakan halaman terpisah -->
<!--end::Modal - Tambah Wilayah-->

<!--begin::Modal - Edit Wilayah-->
<!-- Modal dihapus karena menggunakan halaman terpisah -->
<!--end::Modal - Edit Wilayah-->

<style>
    .dataTables_filter{display:none!important}
    #search_wilayah:focus{border-color:#0d6efd;box-shadow:0 0 0 2px rgba(13,110,253,.15)}
    @media (max-width: 768px) {
        .d-flex.justify-content-between {
            flex-direction: column !important;
            align-items: stretch !important;
        }
        .d-flex.gap-2 {
            justify-content: center;
            margin-top: 10px;
        }
    }
</style>

<script>
"use strict";

// --- Loader utilities (reused pattern from pra_register) ---
function loadScript(src){return new Promise((res,rej)=>{if(document.querySelector('script[data-src="'+src+'"]')) return res();const s=document.createElement('script');s.src=src;s.async=true;s.dataset.src=src;s.onload=()=>res();s.onerror=()=>rej(new Error('Gagal memuat '+src));document.head.appendChild(s);});}
function loadCss(href){return new Promise(r=>{if([...document.styleSheets].some(ss=>ss.href && ss.href.includes(href))) return r();const l=document.createElement('link');l.rel='stylesheet';l.href=href;l.onload=r;document.head.appendChild(l);});}
async function ensureJQuery(){if(window.jQuery) return;try{await loadScript('<?= base_url('assets/plugins/global/plugins.bundle.js') ?>');}catch(e){}if(!window.jQuery){await loadScript('https://code.jquery.com/jquery-3.7.1.min.js');}}
async function ensureSweetAlert(){if(window.Swal) return;await loadScript('https://cdn.jsdelivr.net/npm/sweetalert2@11');}
async function ensureDataTables(){if(window.jQuery && jQuery.fn && jQuery.fn.DataTable) return;await loadScript('https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js');await loadScript('https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js');await loadCss('https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css');}

// Flash vars
const FLASH_ERR = <?= json_encode($this->session->flashdata('error') ?: null) ?>;
const FLASH_OK  = <?= json_encode($this->session->flashdata('success') ?: null) ?>;

let wilayahTable = null;

function initWilayahTable(){
    if(!document.getElementById('kt_table_wilayah')) return;
    wilayahTable = jQuery('#kt_table_wilayah').DataTable({
        responsive:false,
        pageLength:25,
        lengthMenu:[[10,25,50,100,-1],[10,25,50,100,'Semua']],
        order:[],
        columnDefs:[{targets:4, orderable:false, searchable:false}],
        language:{
            lengthMenu:'Tampilkan _MENU_ data',
            zeroRecords:'Data tidak ditemukan',
            info:'Menampilkan _START_ - _END_ dari _TOTAL_ data',
            infoEmpty:'Tidak ada data',
            infoFiltered:'(disaring dari _MAX_ total data)',
            paginate:{first:'Pertama', last:'Terakhir', next:'Selanjutnya', previous:'Sebelumnya'}
        },
        drawCallback:function(){/* future hook */}
    });
}

function bindSearch(){
    const inp = document.getElementById('search_wilayah');
    const clearBtn = document.getElementById('clearSearchWilayah');
    if(!inp) return;
    function apply(v){if(wilayahTable){wilayahTable.search(v).draw();} (v && v.trim()!=='')? clearBtn.style.display='inline-block':clearBtn.style.display='none';}
    inp.addEventListener('keyup', e=>{ if(e.key==='Escape'){inp.value='';apply('');return;} apply(e.target.value); });
    clearBtn.addEventListener('click', ()=>{inp.value='';apply('');inp.focus();});
}

function showFlash(){ if(!window.Swal) return; if(FLASH_OK){Swal.fire({icon:'success', text:FLASH_OK, confirmButtonText:'OK', buttonsStyling:false, customClass:{confirmButton:'btn btn-primary'}});} if(FLASH_ERR){Swal.fire({icon:'error', text:FLASH_ERR, confirmButtonText:'OK', buttonsStyling:false, customClass:{confirmButton:'btn btn-primary'}});} }

function deleteWilayah(id){
    Swal.fire({text:'Apakah Anda yakin ingin menghapus data wilayah ini?', icon:'warning', showCancelButton:true, buttonsStyling:false, confirmButtonText:'Ya, hapus!', cancelButtonText:'Batal', customClass:{confirmButton:'btn btn-primary', cancelButton:'btn btn-active-light'}})
    .then(r=>{if(!r.isConfirmed) return; Swal.fire({text:'Menghapus data...', icon:'info', showConfirmButton:false, allowOutsideClick:false, didOpen:()=>Swal.showLoading()});
        jQuery.ajax({url:'<?= site_url("admin/wilayah/delete") ?>', type:'POST', dataType:'json', data:{id:id}})
            .done(res=>{ if(res && res.status==='success'){ Swal.fire({icon:'success', text:res.message||'Berhasil dihapus', buttonsStyling:false, confirmButtonText:'OK', customClass:{confirmButton:'btn btn-primary'}}).then(()=>location.reload()); } else { Swal.fire({icon:'error', text:(res && res.message)||'Gagal menghapus', buttonsStyling:false, confirmButtonText:'OK', customClass:{confirmButton:'btn btn-primary'}}); } })
            .fail(()=>{ Swal.fire({icon:'error', text:'Terjadi kesalahan saat menghapus data', buttonsStyling:false, confirmButtonText:'OK', customClass:{confirmButton:'btn btn-primary'}}); });
    });
}
window.deleteWilayah = deleteWilayah;

(async function start(){
    try{ await ensureJQuery(); await ensureSweetAlert(); await ensureDataTables(); initWilayahTable(); bindSearch(); showFlash(); }
    catch(e){ console.error(e); if(window.Swal){ Swal.fire({icon:'error', text:'Gagal memuat resource tabel. Tampilan mungkin terbatas.'}); }}
})();
</script>
             

<?php include APPPATH . 'views/bagan/footer.php'; ?>
