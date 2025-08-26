<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TestTahunBatch extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('TahunAjar_model');
        $this->load->library('session');
    }
    
    public function test_form() {
        echo '<h3>Test Form Tahun Ajar</h3>';
        echo '<form action="' . site_url('admin/setting/tahun/create') . '" method="post">';
        echo '<label>Kode: <input type="text" name="kode" value="TEST2025" required></label><br><br>';
        echo '<label>Label: <input type="text" name="label" value="Test Tahun Ajar 2025" required></label><br><br>';
        echo '<label><input type="checkbox" name="is_active" value="1"> Aktif</label><br><br>';
        echo '<button type="submit">Simpan</button>';
        echo '</form>';
        
        echo '<hr>';
        echo '<h3>Data Existing:</h3>';
        $this->load->model('TahunAjar_model');
        $data = $this->TahunAjar_model->get_all();
        foreach ($data as $item) {
            echo "ID: {$item->id}, Kode: {$item->kode}, Label: {$item->label}<br>";
        }
    }
}
?>
