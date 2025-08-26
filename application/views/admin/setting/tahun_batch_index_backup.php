<?php include APPPATH .'views/bagan/header.php'; ?>

<!--begin::Main-->
<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
            <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">Setting Tahun & Batch</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="<?= base_url('admin/dashboard') ?>" class="text-muted text-hover-primary">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Setting Tahun & Batch</li>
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
            <!--begin::Card body-->
            <div class="card-body pt-0">
                <!-- Flash Messages -->
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= $this->session->flashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= $this->session->flashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Tabs -->
                <ul class="nav nav-tabs nav-line-tabs nav-line-tabs-2x border-transparent fs-4 fw-semibold mb-15">
                    <li class="nav-item">
                        <a class="nav-link text-active-primary pb-4 active" data-bs-toggle="tab" href="#kt_tab_pane_tahun_ajar">Tahun</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-active-primary pb-4" data-bs-toggle="tab" href="#kt_tab_pane_batch">Batch</a>
                    </li>
                </ul>

                <div class="tab-content" id="myTabContent">
                    <!-- Tab Tahun -->
                    <div class="tab-pane fade show active" id="kt_tab_pane_tahun_ajar" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-5">
                            <h3>Daftar Tahun</h3>
                            <a href="<?= base_url('admin/setting/tahun/add') ?>" class="btn btn-primary">
                                <i class="ki-duotone ki-plus fs-2"></i>
                                Tambah Tahun
                            </a>
                        </div>

                        <!-- Table Tahun -->
                        <div class="table-responsive">
                            <table class="table table-rounded table-striped border gy-7 gs-7">
                                <thead>
                                    <tr class="fw-semibold fs-6 text-gray-800 border-bottom-2 border-gray-200">
                                        <th>Kode</th>
                                        <th>Label</th>
                                        <th>Status</th>
                                        <th>Dibuat</th>
                                        <th class="text-end min-w-100px">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($tahun_ajar)): ?>
                                        <?php foreach ($tahun_ajar as $tahun): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($tahun->kode) ?></td>
                                                <td><?= htmlspecialchars($tahun->label) ?></td>
                                                <td>
                                                    <?php if ($tahun->is_active): ?>
                                                        <span class="badge badge-success">Aktif</span>
                                                    <?php else: ?>
                                                        <span class="badge badge-secondary">Non-Aktif</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= date('d/m/Y H:i', strtotime($tahun->created_at)) ?></td>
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
                                                        <?php if (!$tahun->is_active): ?>
                                                            <div class="menu-item px-3">
                                                                <a href="javascript:void(0)" class="menu-link px-3" onclick="setActiveTahun(<?= $tahun->id ?>)">Set Aktif</a>
                                                            </div>
                                                        <?php endif; ?>
                                                        <div class="menu-item px-3">
                                                            <a href="javascript:void(0)" class="menu-link px-3" onclick="editTahun(<?= $tahun->id ?>)">Edit</a>
                                                        </div>
                                                        <div class="menu-item px-3">
                                                            <a href="javascript:void(0)" class="menu-link px-3 text-danger" onclick="deleteTahun(<?= $tahun->id ?>)">Hapus</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center">Belum ada data tahun</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tab Batch -->
                    <div class="tab-pane fade" id="kt_tab_pane_batch" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-5">
                            <h3>Daftar Batch</h3>
                            <a href="<?= base_url('admin/setting/batch/add') ?>" class="btn btn-primary">
                                <i class="ki-duotone ki-plus fs-2"></i>
                                Tambah Batch
                            </a>
                        </div>

                        <!-- Filter Tahun -->
                        <div class="mb-5">
                            <label class="form-label">Filter Tahun:</label>
                            <select class="form-select" id="filter_tahun_ajar" onchange="filterBatch()">
                                <option value="">Semua Tahun</option>
                                <?php if (!empty($tahun_ajar)): ?>
                                    <?php foreach ($tahun_ajar as $tahun): ?>
                                        <option value="<?= $tahun->id ?>"><?= $tahun->label ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <!-- Table Batch -->
                        <div class="table-responsive">
                            <table class="table table-rounded table-striped border gy-7 gs-7" id="batch_table">
                                <thead>
                                    <tr class="fw-semibold fs-6 text-gray-800 border-bottom-2 border-gray-200">
                                        <th>Nama Batch</th>
                                        <th>Tahun</th>
                                        <th>Status</th>
                                        <th>Dibuat</th>
                                        <th class="text-end min-w-100px">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="batch_tbody">
                                    <?php if (!empty($batches)): ?>
                                        <?php foreach ($batches as $batch): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($batch->nama_batch) ?></td>
                                                <td><?= htmlspecialchars($batch->tahun_ajar_label) ?></td>
                                                <td>
                                                    <?php if ($batch->is_active): ?>
                                                        <span class="badge badge-success">Aktif</span>
                                                    <?php else: ?>
                                                        <span class="badge badge-secondary">Non-Aktif</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= date('d/m/Y H:i', strtotime($batch->created_at)) ?></td>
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
                                                        <?php if (!$batch->is_active): ?>
                                                            <div class="menu-item px-3">
                                                                <a href="javascript:void(0)" class="menu-link px-3" onclick="setActiveBatch(<?= $batch->id ?>)">Set Aktif</a>
                                                            </div>
                                                        <?php endif; ?>
                                                        <div class="menu-item px-3">
                                                            <a href="javascript:void(0)" class="menu-link px-3" onclick="editBatch(<?= $batch->id ?>)">Edit</a>
                                                        </div>
                                                        <div class="menu-item px-3">
                                                            <a href="javascript:void(0)" class="menu-link px-3 text-danger" onclick="deleteBatch(<?= $batch->id ?>)">Hapus</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center">Belum ada data batch</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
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

<script>
// Filter batch berdasarkan tahun
function filterBatch() {
    const tahunAjarId = document.getElementById('filter_tahun_ajar').value;
    const table = document.getElementById('batch_table');
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
    
    for (let i = 0; i < rows.length; i++) {
        const row = rows[i];
        const tahunAjarCell = row.getAttribute('data-tahun-ajar-id');
        
        if (tahunAjarId === '' || tahunAjarCell === tahunAjarId) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    }
}

// Fungsi hapus tahun
function deleteTahun(id) {
    Swal.fire({
        title: 'Hapus Tahun?',
        text: "Data yang dihapus tidak dapat dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '<?= base_url("admin/setting/tahun/delete/") ?>' + id;
        }
    });
}

// Fungsi hapus batch
function deleteBatch(id) {
    Swal.fire({
        title: 'Hapus Batch?',
        text: "Data yang dihapus tidak dapat dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '<?= base_url("admin/setting/batch/delete/") ?>' + id;
        }
    });
}

// Fungsi set aktif tahun
function setActiveTahun(id) {
    Swal.fire({
        title: 'Aktifkan Tahun?',
        text: "Tahun lain akan menjadi tidak aktif",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Aktifkan!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '<?= base_url("admin/setting/tahun/set-active/") ?>' + id;
        }
    });
}

// Display flash messages
<?php if ($this->session->flashdata('success')): ?>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '<?= $this->session->flashdata('success') ?>',
        confirmButtonColor: '#3085d6',
        timer: 3000,
        showConfirmButton: false
    });
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
    Swal.fire({
        icon: 'error',
        title: 'Error!',
        html: '<?= $this->session->flashdata('error') ?>',
        confirmButtonColor: '#d33'
    });
<?php endif; ?>
</script>

<?php $this->load->view('admin/_partials/footer') ?><script>
// Base URL untuk form action
const baseUrl = '<?= base_url() ?>';

// Set form action saat modal tambah tahun dibuka
$('#modal_tahun_ajar').on('show.bs.modal', function () {
    if ($('#tahun_ajar_id').val() == '') {
        $('#form_tahun_ajar').attr('action', baseUrl + 'admin/setting/tahun/create');
        console.log('Form action set to:', baseUrl + 'admin/setting/tahun/create');
    }
});

// Set form action saat modal tambah batch dibuka
$('#modal_batch').on('show.bs.modal', function () {
    if ($('#batch_id').val() == '') {
        $('#form_batch').attr('action', baseUrl + 'admin/setting/batch/create');
        console.log('Form action set to:', baseUrl + 'admin/setting/batch/create');
    }
});

// Form validation sebelum submit
$('#form_tahun_ajar').on('submit', function(e) {
    const kode = $('#kode_tahun_ajar').val().trim();
    const label = $('#label_tahun_ajar').val().trim();
    
    if (!kode || !label) {
        e.preventDefault();
        Swal.fire({
            icon: 'error',
            title: 'Validasi Error',
            text: 'Mohon lengkapi semua field yang wajib diisi.',
            confirmButtonColor: '#d33'
        });
        return false;
    }
});

$('#form_batch').on('submit', function(e) {
    const tahunAjarId = $('#tahun_ajar_id_batch').val();
    const namaBatch = $('#nama_batch').val().trim();
    
    if (!tahunAjarId || !namaBatch) {
        e.preventDefault();
        Swal.fire({
            icon: 'error',
            title: 'Validasi Error',
            text: 'Mohon lengkapi semua field yang wajib diisi.',
            confirmButtonColor: '#d33'
        });
        return false;
    }
});

// Display flash messages
<?php if ($this->session->flashdata('success')): ?>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '<?= $this->session->flashdata('success') ?>',
        confirmButtonColor: '#3085d6',
        timer: 3000,
        showConfirmButton: false
    });
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
    Swal.fire({
        icon: 'error',
        title: 'Error!',
        html: '<?= $this->session->flashdata('error') ?>',
        confirmButtonColor: '#d33'
    });
<?php endif; ?>

function showFieldError(fieldName, message) {
    const field = $(`[name="${fieldName}"]`);
    field.addClass('is-invalid');
    
    // Remove existing error message
    field.siblings('.invalid-feedback').remove();
    
    // Add new error message
    field.after(`<div class="invalid-feedback">${message}</div>`);
}

// Tahun Functions
function editTahun(id) {
    // Ambil data tahun untuk edit
    $.get(baseUrl + 'admin/SettingTahunBatch/get_tahun_ajar_data/' + id, function(data) {
        $('#modal_tahun_ajar_title').text('Edit Tahun');
        $('#form_tahun_ajar').attr('action', baseUrl + 'admin/setting/tahun/update/' + id);
        $('#tahun_ajar_id').val(data.id);
        $('#kode_tahun_ajar').val(data.kode);
        $('#label_tahun_ajar').val(data.label);
        $('#is_active_tahun_ajar').prop('checked', data.is_active == 1);
        $('#modal_tahun_ajar').modal('show');
    }).fail(function() {
        alert('Gagal mengambil data tahun.');
    });
}

function setActiveTahun(id) {
    if (confirm('Yakin ingin mengaktifkan tahun ini? Tahun yang aktif saat ini akan dinonaktifkan.')) {
        $.post(baseUrl + 'admin/setting/tahun/set-active/' + id, function() {
            location.reload();
        });
    }
}

function deleteTahun(id) {
    if (confirm('Yakin ingin menghapus tahun ini? Data yang sudah dihapus tidak dapat dikembalikan.')) {
        $.post(baseUrl + 'admin/setting/tahun/delete/' + id, function() {
            location.reload();
        });
    }
}

// Batch Functions
function editBatch(id) {
    $.get(baseUrl + 'admin/SettingTahunBatch/get_batch_data/' + id, function(data) {
        $('#modal_batch_title').text('Edit Batch');
        $('#form_batch').attr('action', baseUrl + 'admin/setting/batch/update/' + id);
        $('#batch_id').val(data.id);
        $('#tahun_ajar_id_batch').val(data.tahun_ajar_id);
        $('#nama_batch').val(data.nama_batch);
        $('#is_active_batch').prop('checked', data.is_active == 1);
        $('#modal_batch').modal('show');
    }).fail(function() {
        alert('Gagal mengambil data batch.');
    });
}

function setActiveBatch(id) {
    if (confirm('Yakin ingin mengaktifkan batch ini? Batch yang aktif pada tahun yang sama akan dinonaktifkan.')) {
        $.post(baseUrl + 'admin/setting/batch/set-active/' + id, function() {
            location.reload();
        });
    }
}

function deleteBatch(id) {
    if (confirm('Yakin ingin menghapus batch ini? Data yang sudah dihapus tidak dapat dikembalikan.')) {
        $.post(baseUrl + 'admin/setting/batch/delete/' + id, function() {
            location.reload();
        });
    }
}

function filterBatch() {
    const tahunAjarId = $('#filter_tahun_ajar').val();
    const url = tahunAjarId ? 
        baseUrl + 'admin/SettingTahunBatch/batch_list?tahun_ajar_id=' + tahunAjarId :
        baseUrl + 'admin/SettingTahunBatch/batch_list';
        
    $.get(url, function(data) {
        let html = '';
        if (data.length > 0) {
            data.forEach(function(batch) {
                const statusBadge = batch.is_active == 1 ? 
                    '<span class="badge badge-success">Aktif</span>' : 
                    '<span class="badge badge-secondary">Non-Aktif</span>';
                    
                const activeButton = batch.is_active == 1 ? '' : 
                    '<div class="menu-item px-3"><a href="javascript:void(0)" class="menu-link px-3" onclick="setActiveBatch(' + batch.id + ')">Set Aktif</a></div>';
                    
                html += `
                    <tr>
                        <td>${batch.nama_batch}</td>
                        <td>${batch.tahun_ajar_label}</td>
                        <td>${statusBadge}</td>
                        <td>${new Date(batch.created_at).toLocaleDateString('id-ID')} ${new Date(batch.created_at).toLocaleTimeString('id-ID', {hour: '2-digit', minute:'2-digit'})}</td>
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
                                ${activeButton}
                                <div class="menu-item px-3">
                                    <a href="javascript:void(0)" class="menu-link px-3" onclick="editBatch(${batch.id})">Edit</a>
                                </div>
                                <div class="menu-item px-3">
                                    <a href="javascript:void(0)" class="menu-link px-3 text-danger" onclick="deleteBatch(${batch.id})">Hapus</a>
                                </div>
                            </div>
                        </td>
                    </tr>
                `;
            });
        } else {
            html = '<tr><td colspan="5" class="text-center">Belum ada data batch</td></tr>';
        }
        $('#batch_tbody').html(html);
    });
}

// Reset modal forms when closed
$('#modal_tahun_ajar').on('hidden.bs.modal', function () {
    $('#modal_tahun_ajar_title').text('Tambah Tahun');
    $('#form_tahun_ajar').attr('action', baseUrl + 'admin/setting/tahun/create');
    $('#form_tahun_ajar')[0].reset();
    $('#tahun_ajar_id').val('');
});

$('#modal_batch').on('hidden.bs.modal', function () {
    $('#modal_batch_title').text('Tambah Batch');
    $('#form_batch').attr('action', baseUrl + 'admin/setting/batch/create');
    $('#form_batch')[0].reset();
    $('#batch_id').val('');
});
</script>

            <!--end::Content container-->
        </div>
        <!--end::Content-->
    </div>
</div>
<!--end::Main-->

<?php include APPPATH .'views/bagan/footer.php'; ?>
