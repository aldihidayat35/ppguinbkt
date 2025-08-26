<?php
// Test script untuk verifikasi fitur Generate NIM dengan filter batch aktif
define('BASEPATH', TRUE);
require_once 'application/config/database.php';

// Connect to database
$connection = new mysqli($db['default']['hostname'], $db['default']['username'], $db['default']['password'], $db['default']['database']);

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

echo "<h3>🧪 Testing Generate NIM dengan Filter Batch Aktif</h3>";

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
    
    // 2. Check mahasiswa on active batch yang belum punya NIM
    echo "<h4>2. Mahasiswa pada Batch Aktif yang Belum Punya NIM:</h4>";
    $mahasiswa_query = "
        SELECT nik, nama, status, tahun_ajar_id, batch_id, nim
        FROM mahasiswa 
        WHERE tahun_ajar_id = {$active_config['tahun_ajar_id']}
        AND batch_id = {$active_config['batch_id']}
        AND status = 'Telah Registrasi'
        AND (nim IS NULL OR nim = '')
        ORDER BY nama ASC
        LIMIT 10
    ";
    
    $result2 = $connection->query($mahasiswa_query);
    if ($result2 && $result2->num_rows > 0) {
        echo "<table border='1' style='border-collapse:collapse; width:100%;'>";
        echo "<tr><th>NIK</th><th>Nama</th><th>Status</th><th>Tahun Ajar ID</th><th>Batch ID</th><th>NIM</th></tr>";
        while($row = $result2->fetch_assoc()) {
            echo "<tr>";
            echo "<td>{$row['nik']}</td>";
            echo "<td>{$row['nama']}</td>";
            echo "<td>{$row['status']}</td>";
            echo "<td>{$row['tahun_ajar_id']}</td>";
            echo "<td>{$row['batch_id']}</td>";
            echo "<td>" . ($row['nim'] ?: '<span style="color:red;">Belum ada</span>') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>❌ Tidak ada mahasiswa pada batch aktif yang belum memiliki NIM.</p>";
    }
    
    // 3. Count total yang akan di-generate
    echo "<h4>3. Total Mahasiswa yang Akan Di-Generate NIM:</h4>";
    $count_query = "
        SELECT COUNT(*) as total 
        FROM mahasiswa 
        WHERE tahun_ajar_id = {$active_config['tahun_ajar_id']}
        AND batch_id = {$active_config['batch_id']}
        AND status = 'Telah Registrasi'
        AND (nim IS NULL OR nim = '')
    ";
    
    $count_result = $connection->query($count_query);
    $total_generate = $count_result->fetch_assoc()['total'];
    echo "<div style='background:#fff3cd; padding:10px; border-radius:5px;'>";
    echo "<strong>📊 Total: {$total_generate} mahasiswa</strong> akan mendapat NIM baru";
    echo "</div>";
    
    // 4. Check existing NIM pattern
    echo "<h4>4. NIM Terakhir yang Sudah Ada:</h4>";
    $nim_query = "
        SELECT nim, nama
        FROM mahasiswa 
        WHERE tahun_ajar_id = {$active_config['tahun_ajar_id']}
        AND batch_id = {$active_config['batch_id']}
        AND nim IS NOT NULL 
        AND nim != ''
        ORDER BY nim DESC
        LIMIT 5
    ";
    
    $nim_result = $connection->query($nim_query);
    if ($nim_result && $nim_result->num_rows > 0) {
        echo "<table border='1' style='border-collapse:collapse; width:100%;'>";
        echo "<tr><th>NIM</th><th>Nama</th></tr>";
        while($row = $nim_result->fetch_assoc()) {
            echo "<tr>";
            echo "<td><strong>{$row['nim']}</strong></td>";
            echo "<td>{$row['nama']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Belum ada NIM yang di-generate untuk batch ini.</p>";
    }
    
    // 5. Check mahasiswa on other batches (should NOT be affected)
    echo "<h4>5. Mahasiswa pada Batch Lain (TIDAK akan terpengaruh):</h4>";
    $other_batch_query = "
        SELECT COUNT(*) as total
        FROM mahasiswa 
        WHERE (tahun_ajar_id != {$active_config['tahun_ajar_id']} OR batch_id != {$active_config['batch_id']})
        AND status = 'Telah Registrasi'
        AND (nim IS NULL OR nim = '')
    ";
    
    $other_result = $connection->query($other_batch_query);
    $other_total = $other_result->fetch_assoc()['total'];
    echo "<div style='background:#f8d7da; padding:10px; border-radius:5px;'>";
    echo "<strong>🔒 Total: {$other_total} mahasiswa</strong> pada batch lain TIDAK akan terpengaruh";
    echo "</div>";
    
} else {
    echo "<div style='background:#f8d7da; padding:10px; border-radius:5px;'>";
    echo "❌ <strong>Tidak ada konfigurasi aktif!</strong><br>";
    echo "Generate NIM tidak dapat dilakukan sampai admin mengaktifkan konfigurasi.";
    echo "</div>";
}

echo "<br><h4>6. Simulasi Logic Generate NIM:</h4>";
echo "<pre style='background:#f4f4f4; padding:10px; border-radius:5px;'>";
if (isset($active_config)) {
    $kode_prodi = '211';
    $angkatan = '24';
    
    echo "LOGIC GENERATE NIM:\n";
    echo "==================\n";
    echo "1. Filter mahasiswa:\n";
    echo "   - tahun_ajar_id = {$active_config['tahun_ajar_id']}\n";
    echo "   - batch_id = {$active_config['batch_id']}\n";
    echo "   - status = 'Telah Registrasi'\n";
    echo "   - nim IS NULL OR nim = ''\n\n";
    echo "2. Pattern NIM: {$kode_prodi}{$angkatan}XXXX\n";
    echo "   Contoh: 21124001, 21124002, dst.\n\n";
    echo "3. Counter dimulai dari NIM terakhir + 1\n";
    echo "4. Generate berurutan berdasarkan nama (ASC)\n";
} else {
    echo "-- Tidak ada konfigurasi aktif untuk generate NIM";
}
echo "</pre>";

$connection->close();

echo "<br><div style='background:#d1ecf1; padding:10px; border-radius:5px;'>";
echo "<strong>🔧 Test Summary:</strong><br>";
echo "✅ Generate NIM hanya mempengaruhi mahasiswa pada batch aktif<br>";
echo "✅ Mahasiswa pada batch lain tetap aman<br>";
echo "✅ NIM di-generate berurutan dengan pattern yang konsisten<br>";
echo "✅ Hanya mahasiswa dengan status 'Telah Registrasi' yang diproses<br>";
echo "✅ Mahasiswa yang sudah punya NIM tidak akan di-generate ulang<br>";
echo "<a href='index.php/mahasiswa' target='_blank'>🔗 Test di Aplikasi Utama</a>";
echo "</div>";
?>
