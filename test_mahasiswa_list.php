<?php
echo "Testing mahasiswa list functionality...\n";

// Simulate CodeIgniter environment
$_SERVER['REQUEST_METHOD'] = 'GET';
$_GET['tahun_ajar_id'] = '';
$_GET['batch_id'] = '';

// Load basic CodeIgniter for testing
if (file_exists('system/core/CodeIgniter.php')) {
    echo "CodeIgniter system found\n";
    
    // Test URL access
    $url = 'http://localhost/uinbkt.smartppg.com/mahasiswa/list';
    echo "Testing URL: $url\n";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    echo "HTTP Code: $httpCode\n";
    
    if ($response && strpos($response, 'Konfigurasi Aktif') !== false) {
        echo "SUCCESS: Active configuration info found!\n";
    } else if ($response && strpos($response, 'Daftar Mahasiswa Lapor Diri') !== false) {
        echo "Page loaded but no active config info displayed\n";
    } else {
        echo "FAILED: Could not access page properly\n";
        echo "Response preview: " . substr($response, 0, 200) . "...\n";
    }
} else {
    echo "CodeIgniter system not found\n";
}
?>
