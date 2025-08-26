<?php
// Test script untuk cek database mahasiswa
require_once 'index.php';

$CI = &get_instance();
$CI->load->database();

echo "Testing database connection...\n";

// Cek koneksi database
try {
    $query = $CI->db->query("SELECT COUNT(*) as total FROM mahasiswa WHERE status = 'Belum Mendaftar'");
    $result = $query->row();
    echo "Total mahasiswa pra-register saat ini: " . $result->total . "\n";
    
    echo "Database connection: SUCCESS\n";
    
    // Cek struktur tabel
    $query = $CI->db->query("DESCRIBE mahasiswa");
    echo "\nStruktur tabel mahasiswa:\n";
    foreach ($query->result() as $column) {
        echo "- " . $column->Field . " (" . $column->Type . ")\n";
    }
    
} catch (Exception $e) {
    echo "Database error: " . $e->getMessage() . "\n";
}
?>
