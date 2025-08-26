<?php
// Simple test script untuk debug filter mahasiswa

// Koneksi database
$db = new mysqli('localhost', 'root', '', 'uinbkt_smartppg');

if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

echo "=== DEBUG MAHASISWA FILTER ===\n\n";

// Test 1: Count semua mahasiswa
$query = "SELECT COUNT(*) as total FROM mahasiswa";
$result = $db->query($query);
$total_mahasiswa = $result->fetch_assoc()['total'];
echo "Total Mahasiswa di database: " . $total_mahasiswa . "\n\n";

// Test 2: Lihat data tahun ajar aktif
$query = "SELECT * FROM tahun_ajar WHERE is_active = 1";
$result = $db->query($query);
if ($row = $result->fetch_assoc()) {
    echo "Tahun Ajar Aktif: ID=" . $row['id'] . ", Label=" . $row['label'] . "\n\n";
    
    // Test 3: Lihat mahasiswa dengan tahun yang cocok
    $tahun_parts = explode('/', $row['label']);
    $tahun = trim($tahun_parts[0]);
    
    $query = "SELECT COUNT(*) as total FROM mahasiswa WHERE mhs_tahun = '$tahun'";
    $result2 = $db->query($query);
    $total_filtered = $result2->fetch_assoc()['total'];
    echo "Mahasiswa dengan tahun $tahun: " . $total_filtered . "\n\n";
    
    // Test 4: Contoh data mahasiswa
    $query = "SELECT id, nama, mhs_tahun, status FROM mahasiswa LIMIT 5";
    $result3 = $db->query($query);
    echo "Sample data mahasiswa:\n";
    while ($row = $result3->fetch_assoc()) {
        echo "- ID: " . $row['id'] . ", Nama: " . $row['nama'] . ", Tahun: " . $row['mhs_tahun'] . ", Status: " . $row['status'] . "\n";
    }
} else {
    echo "Tidak ada tahun ajar aktif\n";
}

$db->close();
?>
