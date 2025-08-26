<!--begin::Sidebar-->
<div id="kt_app_sidebar" class="app-sidebar  flex-column " data-kt-drawer="true" data-kt-drawer-name="app-sidebar"
    data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="250px"
    data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_app_sidebar_mobile_toggle">
    <!--begin::Header-->
    <div class="app-sidebar-header d-none d-lg-flex px-6 pt-8 pb-4" id="kt_app_sidebar_header">
        <!--begin::Toggle-->
<button type="button" data-kt-element="selected" class="btn btn-outline btn-custom btn-flex w-100 justify-content-center align-items-center"
    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-start" data-kt-menu-offset="0px, -1px">
    <!--begin::Logo-->
    <span class="d-flex justify-content-center align-items-center">
        <img alt="Logo" src="<?= base_url('uploads/Logo-2.png') ?>" data-kt-element="logo" class="h-60px" />
    </span>
    <!--end::Logo-->
</button>
<!--end::Toggle-->

        
    </div>
    <!--end::Header-->
    <!--begin::Navs-->
    <div class="app-sidebar-navs flex-column-fluid mx-2 py-6" id="kt_app_sidebar_navs">
        <div id="kt_app_sidebar_navs_wrappers" class="hover-scroll-y my-2" data-kt-scroll="true"
            data-kt-scroll-activate="true" data-kt-scroll-height="auto"
            data-kt-scroll-dependencies="#kt_app_sidebar_header, #kt_app_sidebar_footer"
            data-kt-scroll-wrappers="#kt_app_sidebar_navs" data-kt-scroll-offset="5px">
            <?php include APPPATH .'views/layout/partials/sidebar/_navs/_menu.php'; ?>
        </div>
    </div>
    <!--end::Navs-->
    <!--begin::Footer-->
    <div class="app-sidebar-footer d-flex flex-stack px-11 pb-10" id="kt_app_sidebar_footer">
        <!--begin::User menu-->
        <div class="">
            <!--begin::Menu wrapper-->
            <div class="cursor-pointer symbol symbol-circle symbol-40px"
                data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-overflow="true"
                data-kt-menu-placement="top-start">
                <img src="<?= base_url('uploads/'.$this->session->userdata('img')) ?>" alt="image" />
            </div>
            <?php include APPPATH .'views/partials/menus/_user-account-menu.php'; ?>
            <!--end::Menu wrapper-->
        </div>
        <!--end::User menu-->
        <!--begin::Logout-->
        <a href="<?= site_url('DosenAuth/logout') ?>"
            class="btn btn-sm btn-outline btn-flex btn-custom px-3">
            <i class="ki-solid ki-entrance-left fs-2 me-2"></i>
            Logout
        </a>
        <!--end::Logout-->
    </div>
    <!--end::Footer-->
</div>
<!--end::Sidebar-->