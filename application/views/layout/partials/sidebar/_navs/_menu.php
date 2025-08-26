<!--begin::Sidebar menu-->
<div id="#kt_app_sidebar_menu" data-kt-menu="true" data-kt-menu-expand="false"
    class="menu menu-column menu-rounded menu-sub-indention menu-active-bg">


    <?php if ($this->session->userdata('role') == 'admin'): ?>
    <!--begin:Menu item-->
    <div data-kt-menu-trigger="click" class="menu-item here show menu-accordion">
        <!--begin:Menu link-->
        <a href="<?= site_url('Dashboard') ?>" class="menu-link"><span class="menu-icon"><i
                    class="ki-solid ki-home-2 fs-2"></i></span><span class="menu-title">Dashboards</span></span></a>
        <!--end:Menu link-->
    </div>
    <!--end:Menu item-->
       <!--begin:Menu item-->
       <div data-kt-menu-trigger="click" class="menu-item here show menu-accordion">
        <!--begin:Menu link-->
        <a href="<?= site_url('Berita') ?>" class="menu-link"><span class="menu-icon"><i
                    class="bi bi-newspaper fs-2"></i></span><span class="menu-title">News</span></span></a>
        <!--end:Menu link-->
    </div>
    <!--end:Menu item-->

    <!--begin:Menu item-->
    <div data-kt-menu-trigger="click" class="menu-item menu-accordion pt-5 ">
        <!--begin:Menu link-->
        <span class="menu-link"><span class="menu-icon"><i class="bi bi-database-fill fs-2"></i></span><span
                class="menu-title">Data Master</span><span class="menu-arrow"></span></span>
        <!--end:Menu link-->
        <!--begin:Menu sub-->
        <div class="menu-sub menu-sub-accordion">
            <!--begin:Menu item-->
 <!--begin:Menu item - Mahasiswa Pra-Register-->
            <div class="menu-item">
                <!--begin:Menu link-->
                <a class="menu-link <?php echo (uri_string() == 'MahasiswaPraRegister' || strpos(uri_string(), 'MahasiswaPraRegister/') !== false) ? 'active' : ''; ?>" 
                   href="<?= site_url('MahasiswaPraRegister') ?>"
                   title="Kelola mahasiswa yang belum mengisi lapor diri">
                    <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                    <span class="menu-title">Mahasiswa Pra-Register</span>
                </a>
                <!--end:Menu link-->
            </div>
            <!--end:Menu item - Mahasiswa Pra-Register-->
            <div class="menu-item">
                <!--begin:Menu link--><a class="menu-link" href="<?= site_url('Mahasiswa') ?>"><span
                        class="menu-bullet"><span class="bullet bullet-dot"></span></span><span class="menu-title">Data
                        Mahasiswa</span></a>
                <!--end:Menu link-->
            </div>
            <div class="menu-item">
                <!--begin:Menu link--><a class="menu-link" href="<?= site_url('Mahasiswa/mahasiswa_tervalidasi') ?>"><span
                        class="menu-bullet"><span class="bullet bullet-dot"></span></span><span class="menu-title">Data
                        Mahasiswa Tervalidasi</span></a>
                <!--end:Menu link-->
            </div>
            
           
            
            <!--end:Menu item-->
            <!--begin:Menu item-->
            <div class="menu-item">
                <!--begin:Menu link-->
                <a class="menu-link" href="<?= site_url('Dosen') ?>"><span class="menu-bullet"><span
                            class="bullet bullet-dot"></span></span><span class="menu-title">Data Dosen</span></a>
                <!--end:Menu link-->
            </div>

            <!--end:Menu item-->
        </div>
        <!--end:Menu sub-->
    </div>
    <!--begin:Menu item-->
    <div data-kt-menu-trigger="click" class="menu-item here show menu-accordion pt-5">
        <!--begin:Menu link-->
        <a href="<?= site_url('Mahasiswa/list') ?>" class="menu-link"><span class="menu-icon"><i
                    class="bi bi-list-check fs-2"></i></span><span class="menu-title">List Penilaian</span></span></a>
        <!--end:Menu link-->
    </div>

    <!--begin:Menu item - Setting-->
    <div data-kt-menu-trigger="click" class="menu-item menu-accordion pt-5 <?php echo (uri_string() == 'admin/setting/tahun-batch' || strpos(uri_string(), 'admin/setting/') !== false) ? 'show' : ''; ?>">
        <!--begin:Menu link-->
        <span class="menu-link" title="Pengaturan sistem aplikasi">
            <span class="menu-icon"><i class="ki-solid ki-setting-2 fs-2"></i></span>
            <span class="menu-title">Setting</span>
            <span class="menu-arrow"></span>
        </span>
        <!--end:Menu link-->
        <!--begin:Menu sub-->
        <div class="menu-sub menu-sub-accordion">
            <!--begin:Menu item - Tahun Ajar & Batch-->
            <div class="menu-item">
                <!--begin:Menu link-->
                <a class="menu-link <?php echo (uri_string() == 'admin/setting/tahun-batch') ? 'active' : ''; ?>" 
                   href="<?= site_url('admin/setting/tahun-batch') ?>"
                   title="Kelola tahun  dan batch/tahap program">
                    <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                    <span class="menu-title">Tahun  & Batch</span>
                </a>
                <!--end:Menu link-->
            </div>
            <!--end:Menu item-->
            
            <!--begin:Menu item - Wilayah-->
            <div class="menu-item">
                <!--begin:Menu link-->
                <a class="menu-link <?php echo (uri_string() == 'admin/wilayah' || strpos(uri_string(), 'admin/wilayah/') !== false) ? 'active' : ''; ?>" 
                   href="<?= site_url('admin/wilayah') ?>"
                   title="Kelola data wilayah (provinsi, kabupaten, kecamatan)">
                    <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                    <span class="menu-title">Wilayah</span>
                </a>
                <!--end:Menu link-->
            </div>
            <!--end:Menu item-->
            
            <!--begin:Menu item - Prodi-->
            <div class="menu-item">
                <!--begin:Menu link-->
                <a class="menu-link <?php echo (uri_string() == 'admin/prodi' || strpos(uri_string(), 'admin/prodi/') !== false) ? 'active' : ''; ?>" 
                   href="<?= site_url('admin/prodi') ?>"
                   title="Kelola data program studi">
                    <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                    <span class="menu-title">Prodi</span>
                </a>
                <!--end:Menu link-->
            </div>
            <!--end:Menu item-->
            
            <!--begin:Menu item - Additional Settings (Future Use)-->
            <!-- 
            <div class="menu-item">
                <a class="menu-link" href="<?= site_url('admin/setting/general') ?>" title="Pengaturan umum aplikasi">
                    <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                    <span class="menu-title">Pengaturan Umum</span>
                </a>
            </div>
            <div class="menu-item">
                <a class="menu-link" href="<?= site_url('admin/setting/backup') ?>" title="Backup dan restore database">
                    <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                    <span class="menu-title">Backup & Restore</span>
                </a>
            </div>
            -->
            <!--end:Menu item-->
        </div>
        <!--end:Menu sub-->
    </div>
    <!--end:Menu item - Setting-->
    <?php endif; ?>

    <!--end:Menu item-->




    <!--end:Menu item-->
    <!--begin:Menu item-->


    <div data-kt-menu-trigger="click" class="menu-item here show menu-accordion pt-5">
        <!--begin:Menu link-->
        <a href="<?= site_url('Mahasiswa/listdosen') ?>" class="menu-link"><span class="menu-icon"><i
                    class="bi bi-clipboard-check fs-2"></i></span><span class="menu-title">Penilaian
                Dosen</span></span></a>
        <!--end:Menu link-->
    </div>
    <!--end:Menu item-->



</div>
<!--end::Sidebar menu-->
<!--begin::Separator-->
<div class="separator mx-10"></div>
<!--end::Separator-->
