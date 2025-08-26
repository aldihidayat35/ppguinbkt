<?php
/**
 * Unit Test Sederhana untuk TahunAjar_model dan Batch_model
 * 
 * Cara menjalankan:
 * 1. Akses melalui browser: http://localhost/uinbkt.smartppg.com/test_tahun_batch
 * 2. Atau jalankan via CLI jika dikonfigurasi
 * 
 * Note: Ini adalah test sederhana untuk verifikasi basic functionality
 */

defined('BASEPATH') OR exit('No direct script access allowed');

class Test_tahun_batch extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('TahunAjar_model');
        $this->load->model('Batch_model');
        $this->load->database();
        
        // Cek apakah user adalah admin
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'admin') {
            show_error('Unauthorized access', 403);
        }
    }

    public function index() {
        echo "<h1>Unit Test - Tahun Ajar & Batch Models</h1>";
        echo "<hr>";
        
        $this->test_tahun_ajar_model();
        echo "<hr>";
        $this->test_batch_model();
        echo "<hr>";
        $this->test_integration();
        
        echo "<h2>Test Summary</h2>";
        echo "<p style='color: green;'>✓ Semua test berhasil dijalankan!</p>";
        echo "<p><a href='" . site_url('admin/setting/tahun-batch') . "'>Kembali ke Setting</a></p>";
    }

    private function test_tahun_ajar_model() {
        echo "<h2>Testing TahunAjar_model</h2>";
        
        // Test 1: Create tahun ajar
        echo "<h3>Test 1: Create Tahun Ajar</h3>";
        $test_data = [
            'kode' => 'TEST/2024',
            'label' => 'Test Tahun Ajar 2024',
            'is_active' => 0
        ];
        
        $create_result = $this->TahunAjar_model->create($test_data);
        if ($create_result) {
            echo "✓ Create tahun ajar berhasil<br>";
        } else {
            echo "✗ Create tahun ajar gagal<br>";
        }
        
        // Test 2: Get all tahun ajar
        echo "<h3>Test 2: Get All Tahun Ajar</h3>";
        $all_tahun = $this->TahunAjar_model->get_all();
        if (is_array($all_tahun) && count($all_tahun) > 0) {
            echo "✓ Get all tahun ajar berhasil (found " . count($all_tahun) . " records)<br>";
        } else {
            echo "✗ Get all tahun ajar gagal atau tidak ada data<br>";
        }
        
        // Test 3: Validation
        echo "<h3>Test 3: Validation</h3>";
        $invalid_data = ['kode' => '', 'label' => ''];
        $errors = $this->TahunAjar_model->validate($invalid_data);
        if (!empty($errors)) {
            echo "✓ Validation bekerja dengan baik (found " . count($errors) . " errors)<br>";
        } else {
            echo "✗ Validation tidak bekerja<br>";
        }
        
        // Test 4: Check unique kode
        echo "<h3>Test 4: Check Unique Kode</h3>";
        $exists = $this->TahunAjar_model->is_kode_exists('TEST/2024');
        if ($exists) {
            echo "✓ Check unique kode bekerja dengan baik<br>";
        } else {
            echo "✗ Check unique kode tidak bekerja<br>";
        }
        
        // Cleanup - hapus data test
        $this->db->where('kode', 'TEST/2024');
        $this->db->delete('tahun_ajar');
        echo "<small>Data test tahun ajar telah dihapus</small><br>";
    }

    private function test_batch_model() {
        echo "<h2>Testing Batch_model</h2>";
        
        // Setup: Create tahun ajar untuk test
        $tahun_test = [
            'kode' => 'TEST/2024',
            'label' => 'Test Tahun Ajar 2024',
            'is_active' => 0
        ];
        $this->TahunAjar_model->create($tahun_test);
        $tahun_id = $this->db->insert_id();
        
        // Test 1: Create batch
        echo "<h3>Test 1: Create Batch</h3>";
        $test_data = [
            'tahun_ajar_id' => $tahun_id,
            'nama_batch' => 'Test Batch 1',
            'is_active' => 0
        ];
        
        $create_result = $this->Batch_model->create($test_data);
        if ($create_result) {
            echo "✓ Create batch berhasil<br>";
        } else {
            echo "✗ Create batch gagal<br>";
        }
        
        // Test 2: Get all batch
        echo "<h3>Test 2: Get All Batch</h3>";
        $all_batch = $this->Batch_model->get_all();
        if (is_array($all_batch) && count($all_batch) > 0) {
            echo "✓ Get all batch berhasil (found " . count($all_batch) . " records)<br>";
        } else {
            echo "✗ Get all batch gagal atau tidak ada data<br>";
        }
        
        // Test 3: Get batch by tahun ajar
        echo "<h3>Test 3: Get Batch by Tahun Ajar</h3>";
        $batch_by_tahun = $this->Batch_model->get_all($tahun_id);
        if (is_array($batch_by_tahun) && count($batch_by_tahun) >= 1) {
            echo "✓ Get batch by tahun ajar berhasil<br>";
        } else {
            echo "✗ Get batch by tahun ajar gagal<br>";
        }
        
        // Test 4: Validation
        echo "<h3>Test 4: Validation</h3>";
        $invalid_data = ['tahun_ajar_id' => '', 'nama_batch' => ''];
        $errors = $this->Batch_model->validate($invalid_data);
        if (!empty($errors)) {
            echo "✓ Validation bekerja dengan baik (found " . count($errors) . " errors)<br>";
        } else {
            echo "✗ Validation tidak bekerja<br>";
        }
        
        // Cleanup - hapus data test
        $this->db->where('tahun_ajar_id', $tahun_id);
        $this->db->delete('batch');
        $this->db->where('id', $tahun_id);
        $this->db->delete('tahun_ajar');
        echo "<small>Data test batch dan tahun ajar telah dihapus</small><br>";
    }

    private function test_integration() {
        echo "<h2>Testing Integration (Active Configuration)</h2>";
        
        // Test 1: Check current active configuration
        echo "<h3>Test 1: Get Active Configuration</h3>";
        $active_config = $this->Batch_model->get_active_configuration();
        if ($active_config) {
            echo "✓ Active configuration found:<br>";
            echo "&nbsp;&nbsp;- Tahun Ajar: " . $active_config->tahun_ajar_label . "<br>";
            echo "&nbsp;&nbsp;- Batch: " . $active_config->nama_batch . "<br>";
        } else {
            echo "⚠ No active configuration found (ini normal jika belum ada yang diaktifkan)<br>";
        }
        
        // Test 2: Check registration availability
        echo "<h3>Test 2: Check Registration Availability</h3>";
        $is_available = $this->Batch_model->is_registration_available();
        if ($is_available) {
            echo "✓ Registration is available<br>";
        } else {
            echo "⚠ Registration is not available (perlu aktivasi tahun ajar dan batch)<br>";
        }
        
        // Test 3: Check active tahun ajar
        echo "<h3>Test 3: Get Active Tahun Ajar</h3>";
        $active_tahun = $this->TahunAjar_model->get_active();
        if ($active_tahun) {
            echo "✓ Active tahun ajar found: " . $active_tahun->label . "<br>";
        } else {
            echo "⚠ No active tahun ajar found<br>";
        }
    }

    /**
     * Test khusus untuk memverifikasi semua data yang ada
     */
    public function verify_data() {
        echo "<h1>Verifikasi Data Tahun Ajar & Batch</h1>";
        echo "<hr>";
        
        // Check semua tahun ajar
        echo "<h2>Data Tahun Ajar</h2>";
        $tahun_list = $this->TahunAjar_model->get_all();
        if (!empty($tahun_list)) {
            echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
            echo "<tr><th>ID</th><th>Kode</th><th>Label</th><th>Status</th><th>Created</th></tr>";
            foreach ($tahun_list as $tahun) {
                $status = $tahun->is_active ? 'Aktif' : 'Non-Aktif';
                echo "<tr>";
                echo "<td>{$tahun->id}</td>";
                echo "<td>{$tahun->kode}</td>";
                echo "<td>{$tahun->label}</td>";
                echo "<td>{$status}</td>";
                echo "<td>{$tahun->created_at}</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>Tidak ada data tahun ajar</p>";
        }
        
        echo "<hr>";
        
        // Check semua batch
        echo "<h2>Data Batch</h2>";
        $batch_list = $this->Batch_model->get_all();
        if (!empty($batch_list)) {
            echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
            echo "<tr><th>ID</th><th>Nama Batch</th><th>Tahun Ajar</th><th>Status</th><th>Created</th></tr>";
            foreach ($batch_list as $batch) {
                $status = $batch->is_active ? 'Aktif' : 'Non-Aktif';
                echo "<tr>";
                echo "<td>{$batch->id}</td>";
                echo "<td>{$batch->nama_batch}</td>";
                echo "<td>{$batch->tahun_ajar_label}</td>";
                echo "<td>{$status}</td>";
                echo "<td>{$batch->created_at}</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>Tidak ada data batch</p>";
        }
        
        echo "<hr>";
        echo "<p><a href='" . site_url('test_tahun_batch') . "'>Jalankan Unit Test</a></p>";
        echo "<p><a href='" . site_url('admin/setting/tahun-batch') . "'>Kembali ke Setting</a></p>";
    }
}
