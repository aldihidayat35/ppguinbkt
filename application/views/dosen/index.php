<?php include APPPATH .'views/bagan/header.php'; ?>

<!-- Flash Message SweetAlert -->
<script>
<?php if ($this->session->flashdata('success')): ?>
Swal.fire("Sukses!", "<?= $this->session->flashdata('success'); ?>", "success");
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
                            <h3 class="card-title align-items-start flex-column ">
                                <span class="card-label fw-bold text-gray-900 fs-2">
                                    <i class="ki-solid ki-user-square text-primary fs-2 me-2"></i>
                                    Daftar Dosen
                                </span>
                                <span class="text-gray-500 mt-1 fw-semibold fs-6">Total <?= count($dosen); ?> Dosen</span>
                            </h3>
							
                        </div>

                        <div class="card-toolbar">
                            <div class="d-flex justify-content-between align-items-center w-100 flex-wrap gap-3">
                                <!-- Search Section -->
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <div class="position-relative">
                                        <i class="ki-solid ki-magnifier fs-3 position-absolute ms-5 top-50 translate-middle-y text-gray-500"></i>
                                        <input type="text" class="form-control form-control-solid w-300px ps-12" placeholder="Cari Dosen (NIDN / Nama / Pendidikan / Jabatan)..." id="search-dosen" autocomplete="off">
                                    </div>
                                    <button type="button" id="clearSearchDosen" class="btn btn-light btn-sm" style="display:none">
                                        <i class="ki-solid ki-cross fs-6 me-1"></i>Bersihkan
                                    </button>
                                </div>
                                
                                <!-- Action Buttons -->
                                <div class="d-flex gap-2">
                                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalImportDosen">
                                        <i class="ki-solid ki-file-up fs-2"></i>
                                        Import Data
                                    </button>
                                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahDosen">
                                        <i class="ki-solid ki-plus fs-2"></i>
                                        Tambah Dosen
                                    </button>
                                    <button class="btn btn-danger" onclick="printTable()">
                                        <i class="ki-duotone ki-printer fs-3"></i>
                                        Cetak Data
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="card-body pt-0">
                        <div class="table-responsive">
                            <table class="table align-middle table-row-dashed fs-6 gy-5" id="dosen_table">
                                <thead>
                                    <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                                        <th>NIDN</th>
                                        <th>Foto</th>
                                        <th>Nama</th>
                                        <th>Pendidikan</th>
                                        <th>Jabatan</th>
                                        <th>Gelar Depan</th>
                                        <th>Gelar Belakang</th>
                                        <th>Role</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="fw-semibold text-gray-600">
                                    <?php foreach ($dosen as $dsn): ?>
                                    <tr>
                                        <td><?= $dsn->nidn ?></td>
                                        <td>
                                            <div class="symbol symbol-40px">
                                                <img src="<?= $dsn->img ? base_url('uploads/' . $dsn->img) : base_url('assets/media/avatars/blank.png') ?>" alt="<?= $dsn->nama ?>" class="rounded-circle">
                                            </div>
                                        </td>
                                        <td><?= $dsn->nama; ?></td>
                                        <td><?= $dsn->pendidikan_terakhir ?></td>
                                        <td><?= $dsn->jabatan_fungsional ?></td>
                                        <td><?= $dsn->gelar_depan ?></td>
                                        <td><?= $dsn->gelar_belakang ?></td>
                                        <td>
                                            <span class="badge badge-light-<?= ($dsn->role == 'admin') ? 'primary' : 'info' ?> fs-7">
                                                <?= ucfirst($dsn->role) ?>
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <div class="dropdown">
                                                <button class="btn btn-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">Aksi</button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="<?= site_url('dosen/detail/'.$dsn->nidn) ?>">Detail</a></li>
                                                    <li><a class="dropdown-item btn-edit" href="#" 
                                                        data-id="<?= $dsn->id ?>"
                                                        data-nidn="<?= $dsn->nidn ?>"
                                                        data-nama="<?= $dsn->nama ?>"
                                                        data-pendidikan="<?= $dsn->pendidikan_terakhir ?>"
                                                        data-jabatan="<?= $dsn->jabatan_fungsional ?>"
                                                        data-gelar_depan="<?= $dsn->gelar_depan ?>"
                                                        data-gelar_belakang="<?= $dsn->gelar_belakang ?>"
                                                        data-role="<?= $dsn->role ?>"
                                                        data-img="<?= $dsn->img ? base_url('uploads/' . $dsn->img) : '' ?>"
                                                        data-bs-toggle="modal" data-bs-target="#modalEditDosen">Edit</a></li>
                                                    <li><a class="dropdown-item text-danger btn-delete" href="<?= site_url('dosen/delete/' . $dsn->id) ?>">Hapus</a></li>
                                                </ul>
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
<div class="modal fade" id="modalImportDosen" tabindex="-1" aria-labelledby="modalImportDosenLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <!-- Header -->
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalImportDosenLabel">Import Data Dosen</h5>
                <button type="button" class="btn-close text-white" data-bs-dismiss="modal"></button>
            </div>

            <!-- Body -->
            <div class="modal-body">
                <p>Silakan upload file Excel dengan format berikut:</p>

                <!-- Tabel Format Data -->
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>NIDN</th>
                                <th>Password</th>
                                <th>Nama</th>

                                <th>Role</th>
                                <th>Pendidikan Terakhir</th>
                                <th>Jabatan Fungsional</th>
                                <th>Gelar Depan</th>
                                <th>Gelar Belakang</th>
                                <th>Foto (Opsional)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>12345678</td>
                                <td>password123</td>
                                <td>Dr. Ahmad</td>
                                <td>Dosen</td>
                                <td>S3</td>
                                <td>Profesor</td>
                                <td>Dr.</td>
                                <td>M.Ed</td>
                                <td>foto1.jpg</td>
                            </tr>

                        </tbody>
                    </table>
                </div>

                <p class="text-muted">Pastikan file Anda dalam format <strong>.xls / .xlsx</strong>.
                    Kolom foto opsional, jika kosong sistem akan menggunakan default.</p>
                <p>Download contoh format Excel:
                    <a href="<?= base_url('uploads/sampel_dosen.xlsx') ?>" class="btn btn-sm btn-success">
                        <i class="bi bi-download"></i> Unduh Contoh
                    </a>
                </p>
                <!-- Form Upload -->
                <form action="<?= base_url('import/upload_dosen'); ?>" method="post" enctype="multipart/form-data">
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

<!-- Modal Tambah Dosen -->
<div class="modal fade" id="modalTambahDosen" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Tambah Dosen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="<?= site_url('dosen/create') ?>" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">NIDN</label>
                            <input type="text" name="nidn" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select" required>
                            <option value="dosen">Dosen</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pendidikan Terakhir</label>
                        <input type="text" name="pendidikan_terakhir" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jabatan Fungsional</label>
                        <input type="text" name="jabatan_fungsional" class="form-control" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Gelar Depan</label>
                            <input type="text" name="gelar_depan" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Gelar Belakang</label>
                            <input type="text" name="gelar_belakang" class="form-control">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Foto</label>
                        <input type="file" name="img" class="form-control">
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-success">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Dosen -->
<div class="modal fade" id="modalEditDosen" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Edit Dosen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="<?= site_url('dosen/update') ?>" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" id="edit-id">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">NIDN</label>
                            <input type="text" name="nidn" id="edit-nidn" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" name="nama" id="edit-nama" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password <span class="text-muted">(Kosongkan jika tidak
                                diubah)</span></label>
                        <input type="password" name="password" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" id="edit-role" class="form-select" required>
                            <option value="dosen">Dosen</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pendidikan Terakhir</label>
                        <input type="text" name="pendidikan_terakhir" id="edit-pendidikan" class="form-control"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jabatan Fungsional</label>
                        <input type="text" name="jabatan_fungsional" id="edit-jabatan" class="form-control" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Gelar Depan</label>
                            <input type="text" name="gelar_depan" id="edit-gelar_depan" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Gelar Belakang</label>
                            <input type="text" name="gelar_belakang" id="edit-gelar_belakang" class="form-control">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Foto</label>
                        <input type="file" name="img" class="form-control" id="edit-img">
                        <div class="mt-2">
                            <img id="preview-img" src="" alt="Preview Foto" class="rounded-circle" width="80">
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-warning">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .dataTables_filter{display:none!important}
    #search-dosen:focus{border-color:#0d6efd;box-shadow:0 0 0 2px rgba(13,110,253,.15)}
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

const FLASH_ERR = null;
const FLASH_OK  = <?= json_encode($this->session->flashdata('success') ?: null) ?>;

let dosenTable = null;

function initDosenTable(){
    if(!document.getElementById('dosen_table')) return;
    dosenTable = jQuery('#dosen_table').DataTable({
        pageLength:25,
        lengthMenu:[[10,25,50,100,-1],[10,25,50,100,'Semua']],
        order:[],
        columnDefs:[{targets:8, orderable:false, searchable:false}],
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
    const inp = document.getElementById('search-dosen');
    const clearBtn = document.getElementById('clearSearchDosen');
    if(!inp) return;
    function apply(v){ if(dosenTable){ dosenTable.search(v).draw(); } (v && v.trim()!=='') ? clearBtn.style.display='inline-block' : clearBtn.style.display='none'; }
    inp.addEventListener('keyup', e=>{ if(e.key==='Escape'){ inp.value=''; apply(''); return; } apply(e.target.value); });
    clearBtn.addEventListener('click', ()=>{inp.value=''; apply(''); inp.focus();});
}

function showFlash(){ if(!window.Swal) return; if(FLASH_OK){Swal.fire({icon:'success', title:'Sukses!', text:FLASH_OK, buttonsStyling:false, confirmButtonText:'OK', customClass:{confirmButton:'btn btn-primary'}});} }

function printTable() {
    const printWindow = window.open('', '_blank');
    let content = document.getElementById('dosen_table').cloneNode(true);
    
    // Remove action columns for print
    content.querySelectorAll('thead tr th:nth-child(2)').forEach(el => el.remove()); // foto
    content.querySelectorAll('thead tr th:nth-child(8)').forEach(el => el.remove()); // aksi
    content.querySelectorAll('tbody tr td:nth-child(2)').forEach(el => el.remove()); // foto
    content.querySelectorAll('tbody tr td:nth-child(8)').forEach(el => el.remove()); // aksi
    
    printWindow.document.write(`
        <html>
        <head>
            <title>Daftar Dosen</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; font-weight: bold; }
                h1 { text-align: center; margin-bottom: 30px; }
                .print-date { text-align: right; margin-bottom: 20px; font-size: 12px; }
            </style>
        </head>
        <body>
            <h1>Daftar Dosen</h1>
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

function bindEditButtons(){
    jQuery(document).on('click', '.btn-edit', function() {
        jQuery('#edit-id').val(this.dataset.id);
        jQuery('#edit-nidn').val(this.dataset.nidn);
        jQuery('#edit-nama').val(this.dataset.nama);
        jQuery('#edit-pendidikan').val(this.dataset.pendidikan);
        jQuery('#edit-jabatan').val(this.dataset.jabatan);
        jQuery('#edit-gelar_depan').val(this.dataset.gelar_depan);
        jQuery('#edit-gelar_belakang').val(this.dataset.gelar_belakang);
        jQuery('#edit-role').val(this.dataset.role);
        
        let photoUrl = this.dataset.img;
        jQuery('#preview-img').attr('src', photoUrl || '<?= base_url("assets/media/avatars/blank.png") ?>');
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
        initDosenTable(); 
        bindSearch(); 
        showFlash();
        bindEditButtons();
        bindDeleteButtons();
    }
    catch(e){ console.error(e); if(window.Swal){ Swal.fire({icon:'error', text:'Gagal memuat resource tabel.'}); }}
})();
</script>

<?php include APPPATH .'views/bagan/footer.php'; ?>
