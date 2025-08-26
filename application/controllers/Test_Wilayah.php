<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Test_Wilayah extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Wilayah_model');
        $this->load->library('session');
        $this->load->helper('url');
    }

    public function index() {
        echo "<h1>Test Koneksi Database dan Model Wilayah</h1>";
        
        try {
            // Test database connection
            $this->load->database();
            echo "<p><strong>✓ Database connection berhasil</strong></p>";
            
            // Test if table exists
            if ($this->db->table_exists('wilayah')) {
                echo "<p><strong>✓ Tabel 'wilayah' ditemukan</strong></p>";
                
                // Test model
                $data = $this->Wilayah_model->get_all();
                echo "<p><strong>✓ Model Wilayah_model berhasil dimuat</strong></p>";
                echo "<p>Jumlah data wilayah: " . count($data) . "</p>";
                
                if (!empty($data)) {
                    echo "<h3>Sample Data:</h3>";
                    echo "<table border='1' cellpadding='5'>";
                    echo "<tr><th>ID</th><th>ID Kecamatan</th><th>Provinsi</th><th>Kabupaten</th><th>Kecamatan</th></tr>";
                    foreach(array_slice($data, 0, 5) as $item) {
                        echo "<tr>";
                        echo "<td>" . $item->id . "</td>";
                        echo "<td>" . $item->id_kecamatan . "</td>";
                        echo "<td>" . $item->provinsi . "</td>";
                        echo "<td>" . $item->kabupaten . "</td>";
                        echo "<td>" . $item->kecamatan . "</td>";
                        echo "</tr>";
                    }
                    echo "</table>";
                }
                
            } else {
                echo "<p><strong>❌ Tabel 'wilayah' tidak ditemukan</strong></p>";
                echo "<p>Silakan eksekusi script SQL terlebih dahulu</p>";
            }
            
        } catch (Exception $e) {
            echo "<p><strong>❌ Error:</strong> " . $e->getMessage() . "</p>";
        }
        
        echo "<br><hr><br>";
        echo "<a href='" . site_url('admin/wilayah') . "'>→ Ke Halaman CRUD Wilayah</a><br>";
        echo "<a href='" . site_url('Dashboard') . "'>→ Ke Dashboard</a>";
    }
    
    public function create_table() {
        echo "<h1>Membuat Tabel Wilayah</h1>";
        
        $sql = "CREATE TABLE IF NOT EXISTS `wilayah` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `id_kecamatan` varchar(20) NOT NULL,
          `provinsi` varchar(100) NOT NULL,
          `kabupaten` varchar(100) NOT NULL,
          `kecamatan` varchar(100) NOT NULL,
          `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
          `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
          PRIMARY KEY (`id`),
          UNIQUE KEY `unique_id_kecamatan` (`id_kecamatan`),
          KEY `idx_provinsi` (`provinsi`),
          KEY `idx_kabupaten` (`kabupaten`),
          KEY `idx_kecamatan` (`kecamatan`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
        
        if ($this->db->query($sql)) {
            echo "<p><strong>✓ Tabel wilayah berhasil dibuat</strong></p>";
            
            // Insert sample data
            $sample_data = array(
                array('id_kecamatan' => '3201010', 'provinsi' => 'Jawa Barat', 'kabupaten' => 'Bogor', 'kecamatan' => 'Nanggung'),
                array('id_kecamatan' => '3201020', 'provinsi' => 'Jawa Barat', 'kabupaten' => 'Bogor', 'kecamatan' => 'Leuwiliang'),
                array('id_kecamatan' => '3201030', 'provinsi' => 'Jawa Barat', 'kabupaten' => 'Bogor', 'kecamatan' => 'Leuwisadeng'),
                array('id_kecamatan' => '3173010', 'provinsi' => 'DKI Jakarta', 'kabupaten' => 'Jakarta Selatan', 'kecamatan' => 'Jagakarsa'),
                array('id_kecamatan' => '3173020', 'provinsi' => 'DKI Jakarta', 'kabupaten' => 'Jakarta Selatan', 'kecamatan' => 'Pasar Minggu')
            );
            
            $this->db->insert_batch('wilayah', $sample_data);
            echo "<p><strong>✓ Data contoh berhasil ditambahkan</strong></p>";
            
        } else {
            echo "<p><strong>❌ Gagal membuat tabel wilayah</strong></p>";
        }
        
        echo "<br><a href='" . site_url('test_wilayah') . "'>→ Test Ulang</a>";
    }
    
    public function test_ajax() {
        $this->load->view('test_wilayah_ajax');
    }
}
