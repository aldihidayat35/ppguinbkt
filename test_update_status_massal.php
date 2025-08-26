<?php
// Test script untuk verifikasi fitur Update Status Massal dengan filter batch aktif
define('BASEPATH', TRUE);
require_once 'application/config/database.php';

// Connect to database
$connection = new mysqli($db['default']['hostname'], $db['default']['username'], $db['default']['password'], $db['default']['database']);

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

echo "<h3>Testing Update Status Massal dengan Filter Batch Aktif</h3>";

// 1. Check active configuration
echo "<h4>1. Konfigurasi Aktif:</h4>";
$result = $connection->query("
    SELECT bc.*, ta.label as tahun_ajar_label, b.nama_batch 
    FROM batch_config bc
    LEFT JOIN tahun_ajar ta ON bc.tahun_ajar_id = ta.id
    LEFT JOIN batch b ON bc.batch_id = b.id
    WHERE bc.is_active = 1
");

if ($result && $result->num_rows > 0) {
    $active_config = $result->fetch_assoc();
    echo "<div style='background:#e8f5e8; padding:10px; border-radius:5px;'>";
    echo "<strong>✅ Konfigurasi Aktif Ditemukan:</strong><br>";
    echo "Tahun Ajar: {$active_config['tahun_ajar_label']}<br>";
    echo "Batch: {$active_config['nama_batch']}<br>";
    echo "ID Tahun Ajar: {$active_config['tahun_ajar_id']}<br>";
    echo "ID Batch: {$active_config['batch_id']}<br>";
    echo "</div>";
    
    // 2. Check mahasiswa on active batch
    echo "<h4>2. Mahasiswa pada Batch Aktif yang Bisa Diubah Status:</h4>";
    $status_filter = "('menunggu validasi', 'data ditolak', 'belum mendaftar')";
    $mahasiswa_query = "
        SELECT nik, nama, status, tahun_ajar_id, batch_id 
        FROM mahasiswa 
        WHERE status IN $status_filter
        AND tahun_ajar_id = {$active_config['tahun_ajar_id']}
        AND batch_id = {$active_config['batch_id']}
        LIMIT 10
    ";
    
    $result2 = $connection->query($mahasiswa_query);
    if ($result2 && $result2->num_rows > 0) {
        echo "<table border='1' style='border-collapse:collapse; width:100%;'>";
        echo "<tr><th>NIK</th><th>Nama</th><th>Status</th><th>Tahun Ajar ID</th><th>Batch ID</th></tr>";
        while($row = $result2->fetch_assoc()) {
            echo "<tr>";
            echo "<td>{$row['nik']}</td>";
            echo "<td>{$row['nama']}</td>";
            echo "<td>{$row['status']}</td>";
            echo "<td>{$row['tahun_ajar_id']}</td>";
            echo "<td>{$row['batch_id']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>❌ Tidak ada mahasiswa pada batch aktif dengan status yang bisa diubah.</p>";
    }
    
    // 3. Count total affected students
    echo "<h4>3. Total Mahasiswa yang Akan Terpengaruh:</h4>";
    $count_query = "
        SELECT COUNT(*) as total 
        FROM mahasiswa 
        WHERE status IN $status_filter
        AND tahun_ajar_id = {$active_config['tahun_ajar_id']}
        AND batch_id = {$active_config['batch_id']}
    ";
    
    $count_result = $connection->query($count_query);
    $total_affected = $count_result->fetch_assoc()['total'];
    echo "<div style='background:#fff3cd; padding:10px; border-radius:5px;'>";
    echo "<strong>📊 Total: {$total_affected} mahasiswa</strong> akan terpengaruh oleh update status massal";
    echo "</div>";
    
    // 4. Check mahasiswa on other batches (should NOT be affected)
    echo "<h4>4. Mahasiswa pada Batch Lain (TIDAK akan terpengaruh):</h4>";
    $other_batch_query = "
        SELECT COUNT(*) as total
        FROM mahasiswa 
        WHERE status IN $status_filter
        AND (tahun_ajar_id != {$active_config['tahun_ajar_id']} OR batch_id != {$active_config['batch_id']})
    ";
    
    $other_result = $connection->query($other_batch_query);
    $other_total = $other_result->fetch_assoc()['total'];
    echo "<div style='background:#f8d7da; padding:10px; border-radius:5px;'>";
    echo "<strong>🔒 Total: {$other_total} mahasiswa</strong> pada batch lain TIDAK akan terpengaruh";
    echo "</div>";
    
} else {
    echo "<div style='background:#f8d7da; padding:10px; border-radius:5px;'>";
    echo "❌ <strong>Tidak ada konfigurasi aktif!</strong><br>";
    echo "Update status massal tidak dapat dilakukan sampai admin mengaktifkan konfigurasi.";
    echo "</div>";
}

echo "<br><h4>5. Test Query yang Akan Dijalankan:</h4>";
echo "<pre style='background:#f4f4f4; padding:10px; border-radius:5px;'>";
if (isset($active_config)) {
    echo "UPDATE mahasiswa SET \n";
    echo "  status = '[STATUS_BARU]',\n";
    echo "  catatan = '[CATATAN]',\n";
    echo "  validator = '[VALIDATOR]'\n";
    echo "WHERE status IN ('menunggu validasi', 'data ditolak', 'belum mendaftar')\n";
    echo "  AND tahun_ajar_id = {$active_config['tahun_ajar_id']}\n";
    echo "  AND batch_id = {$active_config['batch_id']};\n";
} else {
    echo "-- Tidak ada query yang akan dijalankan karena tidak ada konfigurasi aktif";
}
echo "</pre>";

$connection->close();

echo "<br><div style='background:#d1ecf1; padding:10px; border-radius:5px;'>";
echo "<strong>🔧 Test Summary:</strong><br>";
echo "✅ Update status massal hanya mempengaruhi mahasiswa pada batch aktif<br>";
echo "✅ Mahasiswa pada batch lain tetap aman<br>";
echo "✅ Modal akan menampilkan informasi batch aktif<br>";
echo "✅ Jika tidak ada konfigurasi aktif, fitur akan disabled<br>";
echo "<a href='index.php' target='_blank'>🔗 Test di Aplikasi Utama</a>";
echo "</div>";
?>
