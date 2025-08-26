<?php
// Debug filter mahasiswa - check data structure

$db = new mysqli('localhost', 'root', '', 'uinbkt_smartppg');

if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

echo "=== DEBUG FILTER MAHASISWA ===\n\n";

// 1. Check tahun ajar data
echo "1. DATA TAHUN AJAR:\n";
$query = "SELECT id, kode, label, is_active FROM tahun_ajar ORDER BY is_active DESC, id DESC";
$result = $db->query($query);
while ($row = $result->fetch_assoc()) {
    echo "   ID: {$row['id']}, Kode: {$row['kode']}, Label: {$row['label']}, Active: {$row['is_active']}\n";
}

// 2. Check batch data
echo "\n2. DATA BATCH:\n";
$query = "SELECT b.id, b.nama_batch, b.tahun_ajar_id, b.is_active, ta.label as tahun_label 
          FROM batch b 
          LEFT JOIN tahun_ajar ta ON ta.id = b.tahun_ajar_id 
          ORDER BY b.is_active DESC, b.id DESC";
$result = $db->query($query);
while ($row = $result->fetch_assoc()) {
    echo "   Batch ID: {$row['id']}, Nama: {$row['nama_batch']}, Tahun Ajar ID: {$row['tahun_ajar_id']}, Active: {$row['is_active']}, Tahun Label: {$row['tahun_label']}\n";
}

// 3. Check mahasiswa data - sample dengan tahun
echo "\n3. SAMPLE DATA MAHASISWA:\n";
$query = "SELECT id, nama, mhs_tahun, status, tahun_ajar_id, batch_id FROM mahasiswa LIMIT 10";
$result = $db->query($query);
while ($row = $result->fetch_assoc()) {
    echo "   ID: {$row['id']}, Nama: {$row['nama']}, Mhs Tahun: {$row['mhs_tahun']}, Status: {$row['status']}, Tahun Ajar ID: {$row['tahun_ajar_id']}, Batch ID: {$row['batch_id']}\n";
}

// 4. Check active configuration
echo "\n4. ACTIVE CONFIGURATION:\n";
$query = "SELECT ta.id as tahun_ajar_id, ta.label as tahun_ajar_label, b.id as batch_id, b.nama_batch 
          FROM tahun_ajar ta 
          JOIN batch b ON b.tahun_ajar_id = ta.id 
          WHERE ta.is_active = 1 AND b.is_active = 1";
$result = $db->query($query);
if ($row = $result->fetch_assoc()) {
    echo "   Tahun Ajar ID: {$row['tahun_ajar_id']}, Label: {$row['tahun_ajar_label']}\n";
    echo "   Batch ID: {$row['batch_id']}, Nama: {$row['nama_batch']}\n";
    
    // Test filter dengan konfigurasi aktif
    $tahun_parts = explode('/', $row['tahun_ajar_label']);
    $tahun = trim($tahun_parts[0]);
    echo "   Extracted Year: $tahun\n";
    
    // Count mahasiswa dengan tahun tersebut
    $count_query = "SELECT COUNT(*) as total FROM mahasiswa WHERE mhs_tahun = '$tahun'";
    $count_result = $db->query($count_query);
    $count_row = $count_result->fetch_assoc();
    echo "   Mahasiswa dengan tahun $tahun: {$count_row['total']}\n";
} else {
    echo "   Tidak ada konfigurasi aktif\n";
}

// 5. Check distinct mhs_tahun values
echo "\n5. DISTINCT MHS_TAHUN VALUES:\n";
$query = "SELECT DISTINCT mhs_tahun, COUNT(*) as count FROM mahasiswa GROUP BY mhs_tahun ORDER BY mhs_tahun DESC";
$result = $db->query($query);
while ($row = $result->fetch_assoc()) {
    echo "   Tahun: {$row['mhs_tahun']}, Count: {$row['count']}\n";
}

$db->close();
?>
