<?php
// Test script untuk login dosen
define('BASEPATH', TRUE);
require_once 'application/config/database.php';

// Connect to database
$connection = new mysqli($db['default']['hostname'], $db['default']['username'], $db['default']['password'], $db['default']['database']);

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

echo "<h3>Dosen Login Test</h3>";

// Check dosen table
echo "<h4>Available Dosen:</h4>";
$result = $connection->query("SELECT nidn, nama, username, password FROM dosen LIMIT 5");
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<pre>";
        print_r($row);
        echo "</pre>";
    }
} else {
    echo "No dosen data found. Creating sample dosen...<br>";
    
    // Create sample dosen
    $insert_sql = "INSERT INTO dosen (nidn, nama, username, password, gelar_depan, gelar_belakang, pendidikan_terakhir, img) 
                   VALUES ('1234567890', 'Dr. Test Dosen', '1234567890', '" . md5('password123') . "', 'Dr.', 'M.Pd', 'S3', 'default.png')
                   ON DUPLICATE KEY UPDATE nama = nama";
    
    if ($connection->query($insert_sql)) {
        echo "✅ Sample dosen created (NIDN: 1234567890, Password: password123)<br>";
    }
}

echo "<br><h4>Mahasiswa for Test Dosen:</h4>";
$result = $connection->query("SELECT nik, nama, dosen_penilai_nidn, tahun_ajar_id, batch_id FROM mahasiswa WHERE dosen_penilai_nidn = '1234567890' LIMIT 3");
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<pre>";
        print_r($row);
        echo "</pre>";
    }
} else {
    echo "No mahasiswa assigned to test dosen. Assigning sample mahasiswa...<br>";
    
    // Assign some mahasiswa to test dosen
    $update_sql = "UPDATE mahasiswa SET dosen_penilai_nidn = '1234567890' WHERE dosen_penilai_nidn IS NULL OR dosen_penilai_nidn = '' LIMIT 3";
    
    if ($connection->query($update_sql)) {
        $affected = $connection->affected_rows;
        echo "✅ Assigned $affected mahasiswa to test dosen<br>";
    }
}

$connection->close();

echo "<br><div style='background:#e3f2fd; padding:10px; border-radius:5px;'>";
echo "<strong>Test Login Info:</strong><br>";
echo "NIDN: 1234567890<br>";
echo "Password: password123<br>";
echo "<a href='index.php' target='_blank'>🔗 Go to Main Application</a>";
echo "</div>";
?>
