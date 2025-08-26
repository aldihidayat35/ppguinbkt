<!--begin::User account menu-->
<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-color fw-semibold py-4 fs-6 w-275px"
    data-kt-menu="true">
    <!--begin::Menu item-->
    <div class="menu-item px-3">
        <div class="menu-content d-flex align-items-center px-3">
            <!--begin::Avatar-->
            <div class="symbol symbol-50px me-5">
                <img alt="Logo" src="<?= base_url('uploads/'.$this->session->userdata('img')) ?>" />
            </div>
            <!--end::Avatar-->
            <!--begin::Username-->
            <div class="d-flex flex-column">
                <div class="fw-bold d-flex align-items-center fs-5">
                <?= $this->session->userdata('gelar_depan') . ' ' . $this->session->userdata('nama') . ', ' . $this->session->userdata('gelar_belakang') ?> 

                </div>
                <a href="#" class="fw-semibold text-muted text-hover-primary fs-3">
                <?= $this->session->userdata('username') ?></a>
            </div>
            <!--end::Username-->
        </div>
    </div>
    <!--end::Menu item-->
    <!--begin::Menu separator-->
    <div class="separator my-2"></div>
    <!--end::Menu separator-->
  
    <!--begin::Menu item-->

    <!--end::Menu item-->
    <!--begin::Menu item-->
 
    <!--end::Menu item-->
    <!--begin::Menu separator-->
    <div class="separator my-2"></div>
    <!--end::Menu separator-->
    <!--begin::Menu item-->
    <div class="menu-item px-5" data-kt-menu-trigger="{default: 'click', lg: 'hover'}"
        data-kt-menu-placement="left-start" data-kt-menu-offset="-15px, 0">
        <a href="#" class="menu-link px-5">
            <span class="menu-title position-relative">
                Mode
                <span class="ms-5 position-absolute translate-middle-y top-50 end-0">
                    <i class="ki-solid ki-night-day theme-light-show fs-2"></i> <i
                        class="ki-solid ki-moon theme-dark-show fs-2"></i> </span>
            </span>
        </a>
        <?php include APPPATH .'views/partials/theme-mode/__menu.php'; ?>
    </div>
    <!--end::Menu item-->
  
    <!--begin::Menu item-->
    <div class="menu-item px-5">
        <a href="<?= site_url('DosenAuth/logout') ?>" class="menu-link px-5">
            Sign Out
        </a>
    </div>
    <!--end::Menu item-->
</div>
<!--end::User account menu-->