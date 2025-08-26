<?php
// Simple database connection test
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'uinbkt_smartppg';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== STRUCTURE CHECK ===\n\n";
    
    // Check mahasiswa table structure
    $stmt = $pdo->query("DESCRIBE mahasiswa");
    echo "MAHASISWA TABLE STRUCTURE:\n";
    while ($row = $stmt->fetch()) {
        echo "- {$row['Field']} ({$row['Type']})\n";
    }
    
    // Check if there are any records
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM mahasiswa");
    $count = $stmt->fetch()['total'];
    echo "\nTotal Mahasiswa: $count\n";
    
    // Check tahun_ajar table
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM tahun_ajar");
    $count = $stmt->fetch()['total'];
    echo "Total Tahun Ajar: $count\n";
    
    // Check batch table
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM batch");
    $count = $stmt->fetch()['total'];
    echo "Total Batch: $count\n";
    
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
