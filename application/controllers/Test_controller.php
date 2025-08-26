<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Test_controller extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
    }
    
    public function index() {
        echo "<h2>Test Controller Works!</h2>";
        echo "<p>If you can see this, basic routing is working.</p>";
        
        // Test form submit
        echo '<form method="POST" action="' . site_url('Test_controller/test_submit') . '">';
        echo '<input type="hidden" name="test" value="123">';
        echo '<button type="submit">Test Submit</button>';
        echo '</form>';
    }
    
    public function test_submit() {
        echo "<h2>Test Submit Works!</h2>";
        echo "<pre>";
        print_r($_POST);
        echo "</pre>";
        echo '<a href="' . site_url('Test_controller') . '">Back</a>';
    }
    
    public function test_mahasiswa_update() {
        echo "<h2>Test Mahasiswa Update Simulation</h2>";
        
        // Load models
        $this->load->model('Mahasiswa_model');
        
        // Test data
        $test_data = [
            'nama' => 'Test Update ' . date('Y-m-d H:i:s')
        ];
        
        // Try to update (assuming mahasiswa with id=1 exists)
        $this->db->where('id', 1);
        $result = $this->db->update('mahasiswa', $test_data);
        
        if ($result) {
            echo "<p style='color:green'>✓ Database update works</p>";
        } else {
            echo "<p style='color:red'>✗ Database update failed</p>";
            echo "<p>Error: " . $this->db->error()['message'] . "</p>";
        }
        
        echo '<a href="' . site_url('Test_controller') . '">Back</a>';
    }
}
?>
