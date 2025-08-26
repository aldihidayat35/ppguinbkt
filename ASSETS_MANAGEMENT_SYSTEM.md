# Sistem Assets Management untuk CodeIgniter 3

## Overview
Sistem ini memungkinkan Anda untuk menambahkan CSS dan JavaScript secara dinamis di CodeIgniter 3, mirip dengan `@yield('scripts')` di Laravel.

## Fitur
- ✅ Menambahkan file CSS/JS eksternal
- ✅ Menambahkan inline CSS/JS
- ✅ Menambahkan script HTML lengkap
- ✅ Mudah digunakan di controller
- ✅ Template yang fleksibel

## Struktur File
```
application/
├── core/
│   └── MY_Controller.php       # Base controller dengan fitur assets
├── helpers/
│   └── assets_helper.php       # Helper functions untuk assets
├── controllers/
│   └── Example.php             # Contoh controller
└── views/
    └── front-end/
        ├── bagan/
        │   ├── header.php      # Header template dengan section CSS
        │   └── footer.php      # Footer template dengan section Scripts
        └── example.php         # Contoh view
```

## Cara Penggunaan

### 1. Extend Controller dari MY_Controller
```php
class YourController extends MY_Controller {
    
    public function __construct() {
        parent::__construct();
    }
    
    public function index() {
        // Tambahkan assets di sini
        
        // Load template
        $this->load_template('your_view', $data);
    }
}
```

### 2. Menambahkan CSS Files
```php
// Single CSS file
$this->add_css('assets/css/custom/your-style.css');

// Multiple CSS files
$this->add_css([
    'assets/css/custom/style1.css',
    'assets/css/custom/style2.css'
]);
```

### 3. Menambahkan JavaScript Files
```php
// Single JS file
$this->add_script('assets/js/custom/your-script.js');

// Multiple JS files
$this->add_script([
    'assets/js/custom/script1.js',
    'assets/js/custom/script2.js'
]);
```

### 4. Menambahkan Inline CSS
```php
$this->add_inline_css('
    .custom-class {
        color: #007bff;
        font-weight: bold;
    }
    .another-class {
        background: #f8f9fa;
    }
');
```

### 5. Menambahkan Inline JavaScript
```php
$this->add_inline_script('
    $(document).ready(function() {
        console.log("Page loaded");
        
        // Your custom JavaScript
        $("#myTable").DataTable();
    });
');
```

### 6. Menambahkan Script HTML Lengkap
```php
$this->add_page_script('
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Initialize Chart
        const ctx = document.getElementById("myChart");
        new Chart(ctx, {
            type: "bar",
            data: {
                labels: ["A", "B", "C"],
                datasets: [{
                    data: [12, 19, 3]
                }]
            }
        });
    </script>
');
```

## Contoh Lengkap Controller

```php
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('dashboard_model');
    }

    public function index() {
        // CSS khusus untuk dashboard
        $this->add_css([
            'assets/css/custom/dashboard.css',
            'assets/plugins/custom/fullcalendar/fullcalendar.bundle.css'
        ]);
        
        // JavaScript khusus untuk dashboard
        $this->add_script([
            'assets/js/custom/dashboard.js',
            'assets/plugins/custom/fullcalendar/fullcalendar.bundle.js'
        ]);
        
        // Inline CSS untuk styling khusus
        $this->add_inline_css('
            .dashboard-card {
                box-shadow: 0 0 20px rgba(0,0,0,0.1);
                border-radius: 10px;
            }
        ');
        
        // Inline JavaScript untuk inisialisasi
        $this->add_inline_script('
            $(document).ready(function() {
                // Initialize calendar
                $("#calendar").fullCalendar({
                    events: "' . base_url('dashboard/get_events') . '"
                });
                
                // Initialize charts
                initDashboardCharts();
            });
        ');
        
        // Data untuk view
        $data = [
            'title' => 'Dashboard',
            'stats' => $this->dashboard_model->get_stats(),
            'recent_data' => $this->dashboard_model->get_recent_data()
        ];
        
        // Load template
        $this->load_template('admin/dashboard', $data);
    }
}
```

## Template Structure

### Header Template (header.php)
```php
<!DOCTYPE html>
<html>
<head>
    <!-- Meta tags, title, dll -->
    
    <!-- Global CSS -->
    <link href="<?php echo base_url('assets/css/global.css')?>" rel="stylesheet">
    
    <!-- Page Specific CSS -->
    <?php if(isset($custom_styles) && !empty($custom_styles)): ?>
        <?php foreach($custom_styles as $style): ?>
            <link href="<?php echo base_url($style); ?>" rel="stylesheet" type="text/css" />
        <?php endforeach; ?>
    <?php endif; ?>
    
    <!-- Inline CSS -->
    <?php if(isset($inline_styles) && !empty($inline_styles)): ?>
        <style><?php echo $inline_styles; ?></style>
    <?php endif; ?>
</head>
<body>
```

### Footer Template (footer.php)
```php
    <!-- Global JavaScript -->
    <script src="<?php echo base_url('assets/js/global.js')?>"></script>
    
    <!-- Page Specific Scripts -->
    <?php if(isset($custom_scripts) && !empty($custom_scripts)): ?>
        <?php foreach($custom_scripts as $script): ?>
            <script src="<?php echo base_url($script); ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
    
    <!-- Inline Scripts -->
    <?php if(isset($inline_scripts) && !empty($inline_scripts)): ?>
        <script><?php echo $inline_scripts; ?></script>
    <?php endif; ?>
    
    <!-- Page Scripts (HTML lengkap) -->
    <?php if(isset($page_scripts) && !empty($page_scripts)): ?>
        <?php echo $page_scripts; ?>
    <?php endif; ?>
</body>
</html>
```

## Tips dan Best Practices

### 1. Organize Assets
```
assets/
├── css/
│   ├── global/          # CSS global
│   ├── components/      # CSS komponen
│   └── pages/          # CSS khusus halaman
├── js/
│   ├── global/          # JS global
│   ├── components/      # JS komponen
│   └── pages/          # JS khusus halaman
└── plugins/            # Library eksternal
```

### 2. Loading Order
- Global CSS/JS dimuat di header/footer template
- Page-specific assets dimuat setelah global assets
- Inline scripts dimuat setelah file scripts

### 3. Performance Tips
```php
// Minify dan combine untuk production
if (ENVIRONMENT == 'production') {
    $this->add_script('assets/js/dist/dashboard.min.js');
} else {
    $this->add_script([
        'assets/js/components/chart.js',
        'assets/js/components/table.js',
        'assets/js/pages/dashboard.js'
    ]);
}
```

### 4. Conditional Loading
```php
// Load hanya jika diperlukan
if ($this->user_role == 'admin') {
    $this->add_script('assets/js/admin/admin-functions.js');
}

// Load berdasarkan fitur
if ($this->config->item('enable_charts')) {
    $this->add_script('assets/plugins/chartjs/chart.min.js');
}
```

## Troubleshooting

### Assets tidak muncul
1. Pastikan path file benar
2. Check apakah MY_Controller di-extend dengan benar
3. Pastikan menggunakan `load_template()` bukan `load->view()`

### JavaScript error
1. Pastikan jQuery dimuat sebelum script custom
2. Check urutan loading script
3. Gunakan `console.log()` untuk debugging

### CSS tidak apply
1. Check specificity CSS
2. Pastikan path CSS benar
3. Clear browser cache

## Migration dari Sistem Lama

### Sebelum (Manual)
```php
// Di controller
$data['custom_js'] = 'assets/js/page.js';
$this->load->view('template', $data);

// Di template
<script src="<?php echo base_url($custom_js); ?>"></script>
```

### Sesudah (Dengan Sistem Baru)
```php
// Di controller
$this->add_script('assets/js/page.js');
$this->load_template('template', $data);

// Template otomatis menangani assets
```

## Compatibility
- ✅ CodeIgniter 3.x
- ✅ PHP 7.0+
- ✅ Compatible dengan Metronic template
- ✅ Works dengan AJAX requests

## Author
Sistem ini dibuat untuk mempermudah manajemen assets di CodeIgniter 3, terinspirasi dari fitur `@yield()` di Laravel.
