<?php include APPPATH .'views/bagan/header.php'; ?>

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
                <div class="row">
                    <div class="col-lg-8 offset-lg-2">
                        <div class="card card-flush">
                            <div class="card-header">
                                <div class="card-title">
                                    <h3 class="card-title align-items-start flex-column">
                                        <span class="card-label fw-bold text-gray-900 fs-2">
                                            <i class="ki-solid ki-user-plus text-primary fs-2 me-2"></i>
                                            Tambah Mahasiswa Pra-Register
                                        </span>
                                        <span class="text-gray-500 mt-1 fw-semibold fs-6">
                                            Form untuk menambahkan mahasiswa yang akan melakukan lapor diri
                                        </span>
                                    </h3>
                                </div>
                                <div class="card-toolbar">
                                    <a href="<?= site_url('MahasiswaPraRegister') ?>" class="btn btn-light-primary">
                                        <i class="ki-solid ki-arrow-left fs-4 me-1"></i>
                                        Kembali
                                    </a>
                                </div>
                            </div>
                            
                            <div class="card-body">
                <!-- Active Configuration Info -->
                <?php if (isset($active_config) && $active_config): ?>
                <div class="alert alert-light-info d-flex align-items-center p-5 mb-8">
                    <i class="ki-duotone ki-information-5 fs-2hx text-info me-4">
                        <span class="path1"></span>
                        <span class="path2"></span>
                        <span class="path3"></span>
                    </i>
                    <div class="d-flex flex-column">
                        <h4 class="mb-1 text-dark">Konfigurasi Aktif</h4>
                        <span>Tahun Ajar: <strong><?= $active_config->tahun_ajar_label ?></strong> - Batch: <strong><?= $active_config->nama_batch ?></strong></span>
                        <small class="text-muted">Mahasiswa baru akan otomatis terdaftar pada konfigurasi aktif</small>
                    </div>
                </div>
                <?php endif; ?>
                
                <form action="<?= site_url('MahasiswaPraRegister/create') ?>" method="POST" id="kt_form_mahasiswa">
                    <div class="row g-6">
                        <!-- NIK Field -->
                        <div class="col-md-6">
                            <div class="fv-row">
                                <label class="required form-label">NIK</label>
                                <input type="text" name="nik" class="form-control form-control-lg" 
                                       placeholder="Masukkan NIK" required 
                                       pattern="[0-9]{16}" 
                                       title="NIK harus 16 digit angka"
                                       value="<?= set_value('nik') ?>"/>
                                <div class="form-text">
                                    <i class="ki-solid ki-information fs-6 me-1"></i>
                                    NIK akan digunakan sebagai username dan password default
                                </div>
                            </div>
                        </div>
                        
                        <!-- Nama Field -->
                        <div class="col-md-6">
                            <div class="fv-row">
                                <label class="required form-label">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control form-control-lg" 
                                       placeholder="Masukkan nama lengkap" required 
                                       value="<?= set_value('nama') ?>"/>
                            </div>
                        </div>
                    </div>                                    <!-- Information Card -->
                                    <div class="card bg-light-warning border-warning mt-8">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <i class="ki-duotone ki-shield-tick fs-2hx text-warning me-4">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                    <span class="path3"></span>
                                                </i>
                                                <div>
                                                    <h4 class="text-warning mb-2">Informasi Penting</h4>
                                                    <ul class="mb-0 text-gray-700 fs-6">
                                                        <li>Mahasiswa akan dibuat dengan status <strong>"Belum Mendaftar"</strong></li>
                                                        <li>Password default menggunakan <strong>NIK</strong> yang sama</li>
                                                        <li>Mahasiswa bisa login dan akan diarahkan ke halaman Lapor Diri</li>
                                                        <li>Data lain akan diisi saat proses Lapor Diri berlangsung</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Submit Buttons -->
                                    <div class="d-flex justify-content-end mt-8">
                                        <a href="<?= site_url('MahasiswaPraRegister') ?>" class="btn btn-light me-3">
                                            <i class="ki-solid ki-arrow-left fs-4 me-1"></i>
                                            Batal
                                        </a>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="ki-solid ki-check fs-4 me-1"></i>
                                            Simpan Mahasiswa
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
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
    $('#kt_form_mahasiswa').on('submit', function(e) {
        var nik = $('input[name="nik"]').val();
        var nama = $('input[name="nama"]').val();
        
        // Basic validation
        if (!nik || !nama) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Validasi Error',
                text: 'NIK dan Nama wajib diisi!',
                confirmButtonColor: '#d33'
            });
            return false;
        }
        
        // NIK validation
        if (!/^[0-9]{16}$/.test(nik)) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'NIK Tidak Valid',
                text: 'NIK harus terdiri dari 16 digit angka!',
                confirmButtonColor: '#d33'
            });
            return false;
        }
        
        // Show loading
        Swal.fire({
            title: 'Menyimpan...',
            text: 'Mohon tunggu sebentar',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    });
    
    // NIK input formatting (only numbers)
    $('input[name="nik"]').on('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
        if (this.value.length > 16) {
            this.value = this.value.slice(0, 16);
        }
    });
});
</script>

<?php include APPPATH .'views/bagan/footer.php'; ?>
