<?php
// Test script untuk melihat konfigurasi aktif
define('BASEPATH', TRUE);
require_once 'application/config/database.php';

// Connect to database
$connection = new mysqli($db['default']['hostname'], $db['default']['username'], $db['default']['password'], $db['default']['database']);

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

echo "<h3>Testing Active Configuration</h3>";

// Check batch_config table
echo "<h4>1. Batch Configuration Table:</h4>";
$result = $connection->query("SELECT * FROM batch_config WHERE is_active = 1 LIMIT 5");
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<pre>";
        print_r($row);
        echo "</pre>";
    }
} else {
    echo "No active configuration found.<br>";
}

// Check tahun_ajar table
echo "<h4>2. Tahun Ajar Table:</h4>";
$result = $connection->query("SELECT * FROM tahun_ajar LIMIT 3");
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<pre>";
        print_r($row);
        echo "</pre>";
    }
} else {
    echo "No tahun_ajar data found.<br>";
}

// Check batch table
echo "<h4>3. Batch Table:</h4>";
$result = $connection->query("SELECT * FROM batch LIMIT 3");
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<pre>";
        print_r($row);
        echo "</pre>";
    }
} else {
    echo "No batch data found.<br>";
}

// Check sample mahasiswa data
echo "<h4>4. Sample Mahasiswa Data:</h4>";
$result = $connection->query("SELECT nik, nama, tahun_ajar_id, batch_id, dosen_penilai_nidn FROM mahasiswa WHERE status = 'Telah Registrasi' LIMIT 3");
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<pre>";
        print_r($row);
        echo "</pre>";
    }
} else {
    echo "No mahasiswa data found.<br>";
}

$connection->close();
?>
