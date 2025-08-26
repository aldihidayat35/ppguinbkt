

<!--begin::Footer Section-->
<div class="mb-0">
    <!--begin::Curve top-->
    <div class="landing-curve landing-dark-color">
        <svg viewBox="15 -1 1470 48" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path
                d="M1 48C4.93573 47.6644 8.85984 47.3311 12.7725 47H1489.16C1493.1 47.3311 1497.04 47.6644 1501 48V47H1489.16C914.668 -1.34764 587.282 -1.61174 12.7725 47H1V48Z"
                fill="currentColor"></path>
        </svg>
    </div>
    <!--end::Curve top-->
    <!--begin::Wrapper-->
    <div class="landing-dark-bg pt-20">
        <!--begin::Container-->
        <div class="container">
            <!--begin::Row-->
            <div class="row py-10 py-lg-20">
        
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
        <!--begin::Separator-->
        <div class="landing-dark-separator"></div>
        <!--end::Separator-->
        <!--begin::Container-->
        <div class="container">
            <!--begin::Wrapper-->
            <div class="d-flex flex-column flex-md-row flex-stack py-7 py-lg-10">
                <!--begin::Copyright-->
                <div class="d-flex align-items-center order-2 order-md-1">
                    <!--begin::Logo-->
                    <a href="landing.html">
                        <img alt="Logo" src="<?php echo base_url('')?>uploads/Logo-2.png" class="h-15px h-md-20px" />
                    </a>
                    <!--end::Logo image-->
                    <!--begin::Logo image-->
                    <span class="mx-5 fs-6 fw-semibold text-gray-600 pt-1" href="#">&copy;
                        SMART PPG 2025</span>
                    <!--end::Logo image-->
                </div>
                <!--end::Copyright-->
                <!--begin::Menu-->
                <ul class="menu menu-gray-600 menu-hover-primary fw-semibold fs-6 fs-md-5 order-1 mb-5 mb-md-0">
                    <li class="menu-item">
                        <a href="#" target="_blank" class="menu-link px-2">About</a>
                    </li>
                    <li class="menu-item mx-5">
                        <a href="#" target="_blank" class="menu-link px-2">Support</a>
                    </li>
                    <li class="menu-item">
                        <a href="#" target="_blank" class="menu-link px-2">Purchase</a>
                    </li>
                </ul>
                <!--end::Menu-->
            </div>
            <!--end::Wrapper-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Wrapper-->
</div>
<!--end::Footer Section-->

</div>
    <!--end::Root-->
    <!--begin::Scrolltop-->
    <div id="kt_scrolltop" class="scrolltop" data-kt-scrolltop="true">
        <i class="ki-outline ki-arrow-up"></i>
    </div>
    <!--end::Scrolltop-->
    <script>
    var hostUrl = "assets/";
    </script>
    <!--begin::Global Javascript Bundle(mandatory for all pages)-->
    <script src="<?php echo base_url('assets/plugins/global/plugins.bundle.js')?>"></script>
    <script src="<?php echo base_url('assets/js/scripts.bundle.js')?>"></script>
    <!--end::Global Javascript Bundle-->
    <!--begin::Vendors Javascript(used for this page only)-->
    <script src="<?php echo base_url('assets/plugins/custom/fullcalendar/fullcalendar.bundle.js')?>"></script>
    <script src="https://cdn.amcharts.com/lib/5/index.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/xy.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/percent.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/radar.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/map.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/geodata/worldLow.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/geodata/continentsLow.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/geodata/usaLow.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/geodata/worldTimeZonesLow.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/geodata/worldTimeZoneAreasLow.js"></script>
    <script src="<?php echo base_url('assets/plugins/custom/datatables/datatables.bundle.js')?>"></script>
    <!--end::Vendors Javascript-->
    <!--begin::Custom Javascript(used for this page only)-->
    <script src="<?php echo base_url('assets/js/widgets.bundle.js')?>"></script>
    <script src="<?php echo base_url('assets/js/custom/widgets.js')?>"></script>
    <script src="<?php echo base_url('assets/js/custom/apps/chat/chat.js')?>"></script>
    <script src="<?php echo base_url('assets/js/custom/utilities/modals/create-campaign.js')?>"></script>
    <script src="<?php echo base_url('assets/js/custom/utilities/modals/upgrade-plan.js')?>"></script>
    <script src="<?php echo base_url('assets/js/custom/utilities/modals/offer-a-deal/type.js')?>"></script>
    <script src="<?php echo base_url('assets/js/custom/utilities/modals/offer-a-deal/details.js')?>"></script>
    <script src="<?php echo base_url('assets/js/custom/utilities/modals/offer-a-deal/finance.js')?>"></script>
    <script src="<?php echo base_url('assets/js/custom/utilities/modals/offer-a-deal/complete.js')?>"></script>
    <script src="<?php echo base_url('assets/js/custom/utilities/modals/offer-a-deal/main.js')?>"></script>
    <script src="<?php echo base_url('assets/js/custom/utilities/modals/create-app.js')?>"></script>
    <script src="<?php echo base_url('assets/js/custom/utilities/modals/users-search.js')?>"></script>
    <!--end::Custom Javascript-->
    
    <!--begin::Page Custom Scripts-->
    <?php if(isset($custom_scripts) && !empty($custom_scripts)): ?>
        <?php foreach($custom_scripts as $script): ?>
            <script src="<?php echo base_url($script); ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
    
    <?php if(isset($inline_scripts) && !empty($inline_scripts)): ?>
        <script>
            <?php echo $inline_scripts; ?>
        </script>
    <?php endif; ?>
    
    <?php if(isset($page_scripts) && !empty($page_scripts)): ?>
        <?php echo $page_scripts; ?>
    <?php endif; ?>
    <!--end::Page Custom Scripts-->
    <!--end::Javascript-->
</body>
<!--end::Body-->

</html>
