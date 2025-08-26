<?php include APPPATH .'views/bagan/header.php'; ?>

<!--begin::Main-->
<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <div class="d-flex flex-column flex-column-fluid">
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container container-fluid">
                <div class="card card-flush">
                    <!--begin::Card header-->
                    <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                        <div class="card-title">
                            <h3 class="card-title align-items-start flex-column">
                                <span class="card-label fw-bold text-gray-900 fs-2">
                                    <i class="ki-solid ki-user-check text-success fs-2 me-2"></i>
                                    Mahasiswa Tervalidasi
                                </span>
                                <span class="text-gray-500 mt-1 fw-semibold fs-6">Total <?= count($mahasiswa); ?> Mahasiswa</span>
                            </h3>
                        </div>
                        
                        <div class="card-toolbar">
                            <div class="d-flex justify-content-between align-items-center w-100 flex-wrap gap-3">
                                <!-- Search Section -->
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <div class="position-relative">
                                        <i class="ki-solid ki-magnifier fs-3 position-absolute ms-5 top-50 translate-middle-y text-gray-500"></i>
                                        <input type="text" class="form-control form-control-solid w-300px ps-12" placeholder="Cari Mahasiswa (NIK / Nama / Email / Sekolah)..." id="search-mahasiswa" autocomplete="off">
                                    </div>
                                    <button type="button" id="clearSearchMahasiswa" class="btn btn-light btn-sm" style="display:none">
                                        <i class="ki-solid ki-cross fs-6 me-1"></i>Bersihkan
                                    </button>
                                </div>
                                
                                <!-- Action Buttons -->
                                <div class="d-flex gap-2">
                                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalImportExcel">
                                        <i class="ki-solid ki-file-up fs-2"></i>
                                        Import Excel
                                    </button>
                                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                                        <i class="ki-solid ki-plus fs-2"></i>
                                        Tambah Mahasiswa
                                    </button>
                                    <button class="btn btn-danger" onclick="printTable()">
                                        <i class="ki-duotone ki-printer fs-3"></i>
                                        Cetak Data
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end::Card header-->

                    <!--begin::Card body-->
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
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="fw-semibold text-gray-600">
                                    <?php if (!empty($mahasiswa)): ?>
                                        <?php foreach ($mahasiswa as $mhs): ?>
                                        <tr>
                                            <td><?= $mhs->nik ?></td>
                                            <td><?= $mhs->nama; ?></td>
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
                                            <td><?= $mhs->alamat ?></td>
                                            <td><?= $mhs->jenis_tempat_mengajar ?></td>
                                            <td><?= $mhs->nama_sekolah ?></td>
                                            <td>
                                                <span class="badge p-3 text-light
                                            <?= ($mhs->status == 'menunggu validasi') ? 'bg-warning' : 
                                                (($mhs->status == 'data ditolak') ? 'bg-danger' : 'bg-success') ?>">
                                                    <?= $mhs->status; ?>
                                                </span>
                                            </td>
                                            <td><?= $mhs->validator ?></td>
                                            <td class="text-end">
                                                <div class="dropdown">
                                                    <button class="btn btn-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">Aksi</button>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item" href="<?= site_url('mahasiswa/detail/' . $mhs->id) ?>">
                                                            <i class="ki-solid ki-eye fs-5 me-2"></i>Detail
                                                        </a></li>
                                                        <li><a class="dropdown-item btn-edit-status" href="#" 
                                                            data-id="<?= $mhs->id ?>" 
                                                            data-status="<?= $mhs->status ?>"
                                                            data-bs-toggle="modal" data-bs-target="#statusModal">
                                                            <i class="ki-solid ki-pencil fs-5 me-2"></i>Ubah Status
                                                        </a></li>
                                                        <li><a class="dropdown-item btn-edit" href="#"
                                                            data-id="<?= $mhs->id ?>"
                                                            data-nik="<?= $mhs->nik ?>"
                                                            data-nama="<?= $mhs->nama ?>"
                                                            data-email="<?= $mhs->email ?>"
                                                            data-tempat_lahir="<?= $mhs->tempat_lahir ?>"
                                                            data-tanggal_lahir="<?= $mhs->tanggal_lahir ?>"
                                                            data-alamat="<?= $mhs->alamat ?>"
                                                            data-nomor_hp="<?= $mhs->nomor_hp ?>"
                                                            data-nama_sekolah="<?= $mhs->nama_sekolah ?>"
                                                            data-mapel_diampu="<?= $mhs->mapel_diampu ?>"
                                                            data-bs-toggle="modal" data-bs-target="#editModal">
                                                            <i class="ki-solid ki-pencil fs-5 me-2"></i>Edit
                                                        </a></li>
                                                        <li><a class="dropdown-item text-danger btn-delete" href="<?= site_url('mahasiswa/delete/' . $mhs->id) ?>">
                                                            <i class="ki-solid ki-trash fs-5 me-2"></i>Hapus
                                                        </a></li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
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
                    <!--end::Card body-->
                </div>
                <!--end::Card-->
            </div>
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
                <label class="form-label">Pilih Status Baru</label>
                <select id="changeStatus" class="form-control">
                    <option value="">-- Pilih Status --</option>
                    <option value="menunggu validasi">Menunggu Validasi</option>
                    <option value="data tervalidasi">Data Tervalidasi</option>
                    <option value="data ditolak">Data Ditolak</option>
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="saveStatus">Simpan</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Import Excel -->
<div class="modal fade" id="modalImportExcel" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Import Data Mahasiswa dari Excel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <h6><i class="fas fa-info-circle"></i> Format File Excel:</h6>
                    <p>Pastikan file Excel memiliki kolom: NIK, Nama, Email, Tempat Lahir, Tanggal Lahir, Alamat, Nomor HP, Nama Sekolah, Mapel Diampu, dll.</p>
                </div>
                <form action="<?= base_url('import/upload_mhs'); ?>" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Pilih File Excel</label>
                        <input type="file" name="file" class="form-control" accept=".xls,.xlsx" required>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-success"><i class="fas fa-upload"></i> Upload</button>
                    </div>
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
                <h5 class="modal-title">Tambah Mahasiswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body gap-10">
                <form action="<?= site_url('mahasiswa/create') ?>" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">NIK</label>
                            <input type="text" name="nik" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nomor HP</label>
                            <input type="text" name="nomor_hp" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Sekolah</label>
                            <input type="text" name="nama_sekolah" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mata Pelajaran</label>
                            <input type="text" name="mapel_diampu" class="form-control" required>
                        </div>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .dataTables_filter{display:none!important}
    #search-mahasiswa:focus{border-color:#0d6efd;box-shadow:0 0 0 2px rgba(13,110,253,.15)}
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
    if(!document.getElementById('kt_datatable_column_rendering')) return;
    mahasiswaTable = jQuery('#kt_datatable_column_rendering').DataTable({
        pageLength:25,
        lengthMenu:[[10,25,50,100,-1],[10,25,50,100,'Semua']],
        order:[],
        columnDefs:[{targets:10, orderable:false, searchable:false}],
        language:{
            lengthMenu:'Tampilkan _MENU_ data',
            zeroRecords:'Data tidak ditemukan',
            info:'Menampilkan _START_ - _END_ dari _TOTAL_ data',
            infoEmpty:'Tidak ada data',
            infoFiltered:'(disaring dari _MAX_ total data)',
            paginate:{first:'Pertama', last:'Terakhir', next:'Selanjutnya', previous:'Sebelumnya'}
        }
    });
}

function bindSearch(){
    const inp = document.getElementById('search-mahasiswa');
    const clearBtn = document.getElementById('clearSearchMahasiswa');
    if(!inp) return;
    function apply(v){ if(mahasiswaTable){ mahasiswaTable.search(v).draw(); } (v && v.trim()!=='') ? clearBtn.style.display='inline-block' : clearBtn.style.display='none'; }
    inp.addEventListener('keyup', e=>{ if(e.key==='Escape'){ inp.value=''; apply(''); return; } apply(e.target.value); });
    clearBtn.addEventListener('click', ()=>{inp.value=''; apply(''); inp.focus();});
}

function showFlash(){ if(!window.Swal) return; if(FLASH_OK){Swal.fire({icon:'success', title:'Berhasil!', text:FLASH_OK, buttonsStyling:false, confirmButtonText:'OK', customClass:{confirmButton:'btn btn-primary'}});} if(FLASH_ERR){Swal.fire({icon:'error', title:'Error', text:FLASH_ERR, buttonsStyling:false, confirmButtonText:'OK', customClass:{confirmButton:'btn btn-primary'}});} }

function printTable() {
    const printWindow = window.open('', '_blank');
    let content = document.getElementById('kt_datatable_column_rendering').cloneNode(true);
    
    // Remove action column for print
    content.querySelectorAll('thead tr th:nth-child(11)').forEach(el => el.remove());
    content.querySelectorAll('tbody tr td:nth-child(11)').forEach(el => el.remove());
    
    printWindow.document.write(`
        <html>
        <head>
            <title>Daftar Mahasiswa Tervalidasi</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; font-size: 12px; }
                th { background-color: #f2f2f2; font-weight: bold; }
                h1 { text-align: center; margin-bottom: 30px; }
                .print-date { text-align: right; margin-bottom: 20px; font-size: 12px; }
                .badge { padding: 2px 6px; border-radius: 4px; font-size: 10px; }
                .bg-warning { background-color: #ffc107; color: #000; }
                .bg-success { background-color: #198754; color: #fff; }
                .bg-danger { background-color: #dc3545; color: #fff; }
            </style>
        </head>
        <body>
            <h1>Daftar Mahasiswa Tervalidasi</h1>
            <div class="print-date">Dicetak pada: ${new Date().toLocaleDateString('id-ID')}</div>
            ${content.outerHTML}
        </body>
        </html>
    `);
    
    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
    printWindow.close();
}
window.printTable = printTable;

function bindStatusModal(){
    let selectedId = null;
    
    jQuery(document).on('click', '.btn-edit-status', function() {
        selectedId = this.dataset.id;
        jQuery('#changeStatus').val(this.dataset.status);
    });
    
    jQuery('#saveStatus').click(function() {
        let newStatus = jQuery('#changeStatus').val();
        
        if (!newStatus) {
            Swal.fire('Peringatan', 'Silakan pilih status baru!', 'warning');
            return;
        }
        
        jQuery.ajax({
            url: "<?= site_url('mahasiswa/update_status') ?>",
            type: "POST",
            data: { id: selectedId, status: newStatus },
            dataType: "json",
            success: function(response) {
                if (response.success) {
                    Swal.fire('Berhasil', 'Status berhasil diubah!', 'success').then(() => location.reload());
                } else {
                    Swal.fire('Error', response.message || 'Gagal mengubah status!', 'error');
                }
            },
            error: function() {
                Swal.fire('Error', 'Gagal mengubah status!', 'error');
            }
        });
        
        jQuery('#statusModal').modal('hide');
    });
}

function bindDeleteButtons(){
    jQuery(document).on('click', '.btn-delete', function(e) {
        e.preventDefault();
        let deleteUrl = this.getAttribute('href');
        
        Swal.fire({
            title: "Apakah Anda yakin?",
            text: "Data yang dihapus tidak bisa dikembalikan!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Ya, Hapus!",
            cancelButtonText: "Batal"
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = deleteUrl;
            }
        });
    });
}

(async function start(){
    try{ 
        await ensureJQuery(); 
        await ensureSweetAlert(); 
        await ensureDataTables(); 
        initMahasiswaTable(); 
        bindSearch(); 
        showFlash();
        bindStatusModal();
        bindDeleteButtons();
    }
    catch(e){ console.error(e); if(window.Swal){ Swal.fire({icon:'error', text:'Gagal memuat resource tabel.'}); }}
})();
</script>

<?php include APPPATH .'views/bagan/footer.php'; ?>
