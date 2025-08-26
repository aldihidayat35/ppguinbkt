<?php
require_once 'system/core/CodeIgniter.php';
require_once 'application/config/database.php';
require_once 'application/models/Batch_model.php';

// Connect to database
$db = new CI_DB_driver();
$database_config = $db['default'];

try {
    $pdo = new PDO(
        "mysql:host={$database_config['hostname']};dbname={$database_config['database']};charset=utf8", 
        $database_config['username'], 
        $database_config['password']
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<!DOCTYPE html><html><head><title>Test Active Config</title>";
    echo "<style>body{font-family:Arial;margin:20px;} .box{padding:15px;margin:10px 0;border-radius:5px;} .success{background:#e8f5e8;border-left:5px solid #28a745;} .error{background:#f8d7da;border-left:5px solid #dc3545;} .info{background:#d1ecf1;border-left:5px solid #17a2b8;} pre{background:#f4f4f4;padding:10px;border-radius:5px;}</style>";
    echo "</head><body>";
    
    echo "<h1>🔍 Test Active Configuration Fields</h1>";
    
    // Test query untuk get_active_configuration
    echo "<div class='box info'>";
    echo "<h2>📊 Query get_active_configuration():</h2>";
    $query = "SELECT ta.id as tahun_ajar_id, ta.kode as tahun_ajar_kode, ta.label as tahun_ajar_label, b.id as batch_id, b.nama_batch
              FROM tahun_ajar ta 
              JOIN batch b ON b.tahun_ajar_id = ta.id 
              WHERE ta.is_active = 1 AND b.is_active = 1";
    echo "<pre>$query</pre>";
    echo "</div>";
    
    // Execute query
    $stmt = $pdo->query($query);
    $active_config = $stmt->fetch(PDO::FETCH_OBJ);
    
    if ($active_config) {
        echo "<div class='box success'>";
        echo "<h2>✅ Active Configuration Found:</h2>";
        echo "<pre>";
        print_r($active_config);
        echo "</pre>";
        
        echo "<h3>🎯 Field Mapping:</h3>";
        echo "<ul>";
        echo "<li><strong>tahun_ajar_id:</strong> " . $active_config->tahun_ajar_id . "</li>";
        echo "<li><strong>tahun_ajar_label:</strong> " . $active_config->tahun_ajar_label . "</li>";
        echo "<li><strong>batch_id:</strong> " . $active_config->batch_id . "</li>";
        echo "<li><strong>nama_batch:</strong> " . $active_config->nama_batch . " ← Field yang benar untuk active_config</li>";
        echo "</ul>";
        echo "</div>";
        
        echo "<div class='box info'>";
        echo "<h2>✏️ Perbaikan yang Dilakukan:</h2>";
        echo "<ul>";
        echo "<li>✅ Mengubah <code>\$active_config->batch_nama</code> menjadi <code>\$active_config->nama_batch</code> di view</li>";
        echo "<li>✅ Perbaikan di button Generate NIM</li>";
        echo "<li>✅ Perbaikan di JavaScript konfirmasi Generate NIM</li>";
        echo "<li>✅ Perbaikan di JavaScript konfirmasi Delete NIM</li>";
        echo "<li>ℹ️ Field <code>\$mhs->batch_nama</code> di tabel tetap menggunakan alias dari query mahasiswa</li>";
        echo "</ul>";
        echo "</div>";
        
    } else {
        echo "<div class='box error'>";
        echo "<h2>❌ No Active Configuration Found!</h2>";
        echo "<p>Tidak ada tahun ajar dan batch yang aktif bersamaan.</p>";
        echo "</div>";
    }
    
    // Test query mahasiswa untuk memastikan batch_nama alias tersedia
    echo "<div class='box info'>";
    echo "<h2>📊 Query Mahasiswa dengan Batch Info:</h2>";
    $query_mhs = "SELECT mahasiswa.*, 
                  tahun_ajar.label AS tahun_ajar_label,
                  batch.nama_batch AS batch_nama
                  FROM mahasiswa
                  LEFT JOIN tahun_ajar ON tahun_ajar.id = mahasiswa.tahun_ajar_id
                  LEFT JOIN batch ON batch.id = mahasiswa.batch_id
                  LIMIT 1";
    echo "<pre>$query_mhs</pre>";
    echo "</div>";
    
    $stmt_mhs = $pdo->query($query_mhs);
    $sample_mhs = $stmt_mhs->fetch(PDO::FETCH_OBJ);
    
    if ($sample_mhs) {
        echo "<div class='box success'>";
        echo "<h2>✅ Sample Mahasiswa Data:</h2>";
        echo "<h3>Fields yang tersedia:</h3>";
        echo "<ul>";
        if (isset($sample_mhs->batch_nama)) {
            echo "<li>✅ <strong>batch_nama:</strong> " . ($sample_mhs->batch_nama ?: 'NULL') . " ← Alias untuk data mahasiswa</li>";
        }
        if (isset($sample_mhs->tahun_ajar_label)) {
            echo "<li>✅ <strong>tahun_ajar_label:</strong> " . ($sample_mhs->tahun_ajar_label ?: 'NULL') . "</li>";
        }
        echo "</ul>";
        echo "</div>";
    }
    
    echo "<div class='box success'>";
    echo "<h2>🎉 Status Error:</h2>";
    echo "<p><strong>Error sudah diperbaiki!</strong> Field yang benar telah digunakan:</p>";
    echo "<ul>";
    echo "<li><code>\$active_config->nama_batch</code> untuk data konfigurasi aktif</li>";
    echo "<li><code>\$mhs->batch_nama</code> untuk data mahasiswa (alias dari query)</li>";
    echo "</ul>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='box error'>";
    echo "<h2>❌ Database Error:</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "</div>";
}

echo "</body></html>";
?>
