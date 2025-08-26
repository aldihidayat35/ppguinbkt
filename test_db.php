<?php
// Test apakah koneksi database dan query fixed
error_reporting(E_ALL);
ini_set('display_errors', 1);

define('BASEPATH', true);

// Load CodeIgniter basics
require_once('system/core/Common.php');
require_once('application/config/config.php');
require_once('application/config/database.php');

// Create database connection
$db_config = $db['default'];
$connection = new mysqli($db_config['hostname'], $db_config['username'], $db_config['password'], $db_config['database']);

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

echo "Database connected successfully!\n";

// Test the problematic query that was causing errors
$sql = "SELECT mahasiswa.*, dosen.nama AS dosen_penilai_nama 
        FROM mahasiswa 
        LEFT JOIN dosen ON mahasiswa.dosen_penilai_id = dosen.id 
        LIMIT 1";

$result = $connection->query($sql);

if ($result) {
    echo "Query executed successfully!\n";
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo "Sample data retrieved: " . print_r($row, true) . "\n";
    } else {
        echo "No data found but query is valid.\n";
    }
} else {
    echo "Query failed: " . $connection->error . "\n";
}

$connection->close();
echo "Test completed!";
?>
