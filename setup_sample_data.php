<?php
// Script untuk membuat sample data konfigurasi aktif
define('BASEPATH', TRUE);
require_once 'application/config/database.php';

// Connect to database
$connection = new mysqli($db['default']['hostname'], $db['default']['username'], $db['default']['password'], $db['default']['database']);

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

echo "<h3>Creating Sample Configuration Data</h3>";

// 1. Insert sample tahun_ajar if not exists
$result = $connection->query("SELECT COUNT(*) as count FROM tahun_ajar");
$count = $result->fetch_assoc()['count'];

if ($count == 0) {
    echo "Creating sample tahun_ajar data...<br>";
    $connection->query("INSERT INTO tahun_ajar (label, keterangan) VALUES ('2024/2025', 'Tahun Akademik 2024/2025')");
    $connection->query("INSERT INTO tahun_ajar (label, keterangan) VALUES ('2025/2026', 'Tahun Akademik 2025/2026')");
    echo "✅ Sample tahun_ajar created<br>";
}

// 2. Insert sample batch if not exists
$result = $connection->query("SELECT COUNT(*) as count FROM batch");
$count = $result->fetch_assoc()['count'];

if ($count == 0) {
    echo "Creating sample batch data...<br>";
    $connection->query("INSERT INTO batch (nama_batch, keterangan) VALUES ('Batch 1', 'Batch Pertama')");
    $connection->query("INSERT INTO batch (nama_batch, keterangan) VALUES ('Batch 2', 'Batch Kedua')");
    echo "✅ Sample batch created<br>";
}

// 3. Get IDs for configuration
$tahun_result = $connection->query("SELECT id FROM tahun_ajar LIMIT 1");
$batch_result = $connection->query("SELECT id FROM batch LIMIT 1");

if ($tahun_result && $batch_result) {
    $tahun_id = $tahun_result->fetch_assoc()['id'];
    $batch_id = $batch_result->fetch_assoc()['id'];
    
    // 4. Create active configuration
    echo "Creating active configuration...<br>";
    
    // First, deactivate any existing config
    $connection->query("UPDATE batch_config SET is_active = 0");
    
    // Then create new active config
    $insert_sql = "INSERT INTO batch_config (tahun_ajar_id, batch_id, is_active, created_at) 
                   VALUES ($tahun_id, $batch_id, 1, NOW()) 
                   ON DUPLICATE KEY UPDATE is_active = 1, updated_at = NOW()";
    
    if ($connection->query($insert_sql)) {
        echo "✅ Active configuration created (Tahun: $tahun_id, Batch: $batch_id)<br>";
    } else {
        echo "❌ Error creating configuration: " . $connection->error . "<br>";
    }
    
    // 5. Update sample mahasiswa to have tahun_ajar_id and batch_id
    echo "Updating mahasiswa with tahun_ajar_id and batch_id...<br>";
    $update_sql = "UPDATE mahasiswa SET tahun_ajar_id = $tahun_id, batch_id = $batch_id WHERE tahun_ajar_id IS NULL OR batch_id IS NULL";
    
    if ($connection->query($update_sql)) {
        $affected = $connection->affected_rows;
        echo "✅ Updated $affected mahasiswa records<br>";
    } else {
        echo "❌ Error updating mahasiswa: " . $connection->error . "<br>";
    }
}

echo "<br><h4>Current Active Configuration:</h4>";
$result = $connection->query("
    SELECT bc.*, ta.label as tahun_ajar_label, b.nama_batch as batch_nama 
    FROM batch_config bc
    LEFT JOIN tahun_ajar ta ON bc.tahun_ajar_id = ta.id
    LEFT JOIN batch b ON bc.batch_id = b.id
    WHERE bc.is_active = 1
");

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<pre>";
        print_r($row);
        echo "</pre>";
    }
} else {
    echo "No active configuration found.<br>";
}

$connection->close();

echo "<br><a href='index.php'>🔗 Go to Main Application</a>";
?>
