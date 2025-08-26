<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Contoh Controller yang menggunakan sistem assets
 */
class Example extends MY_Controller {

    public function __construct() {
        parent::__construct();
    }

    public function index() {
        // Menambahkan CSS khusus untuk halaman ini
        $this->add_css('assets/css/custom/example.css');
        
        // Menambahkan JavaScript khusus untuk halaman ini
        $this->add_script('assets/js/custom/example.js');
        $this->add_script('assets/plugins/custom/datatables/datatables.bundle.js');
        
        // Menambahkan inline CSS
        $this->add_inline_css('
            .custom-class {
                color: #007bff;
                font-weight: bold;
            }
        ');
        
        // Menambahkan inline JavaScript
        $this->add_inline_script('
            $(document).ready(function() {
                console.log("Halaman example dimuat");
                
                // Initialize DataTable
                $("#example-table").DataTable({
                    responsive: true,
                    pageLength: 10
                });
            });
        ');
        
        // Menambahkan script HTML lengkap (misalnya untuk library external)
        $this->add_page_script('
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                // Initialize Chart
                const ctx = document.getElementById("myChart");
                new Chart(ctx, {
                    type: "bar",
                    data: {
                        labels: ["Red", "Blue", "Yellow"],
                        datasets: [{
                            label: "# of Votes",
                            data: [12, 19, 3],
                            borderWidth: 1
                        }]
                    }
                });
            </script>
        ');
        
        // Data untuk view
        $data = array(
            'title' => 'Contoh Halaman',
            'content' => 'Ini adalah contoh penggunaan sistem assets di CodeIgniter 3'
        );
        
        // Load template
        $this->load_template('front-end/example', $data);
    }
}
