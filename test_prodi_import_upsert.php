<?php
/**
 * Test Script untuk Prodi Import dengan Upsert Feature
 * File: test_prodi_import_upsert.php
 * 
 * Test case untuk memverifikasi fitur import dengan upsert (insert/update)
 * berdasarkan kode_prodi sebagai unique key
 */

require_once 'vendor/autoload.php';

// Sample data untuk testing - dengan beberapa duplicate kode_prodi
$test_data = [
    ['UIN Sunan Kalijaga', '001002', 'Teknik Informatika', 'S1', '86201'],
    ['UIN Sunan Kalijaga', '001002', 'Pendidikan Agama Islam', 'S1', '86202'],
    ['UIN Sunan Kalijaga', '001002', 'Teknik Informatika UPDATED', 'S1', '86201'], // Duplicate - should update
    ['UIN Walisongo', '001003', 'Sistem Informasi', 'S1', '86203'],
    ['UIN Walisongo', '001003', 'Pendidikan Agama Islam UPDATED', 'S1', '86202'], // Duplicate - should update
    ['UIN Raden Intan', '001004', 'Manajemen', 'S1', '86204'],
];

// Generate CSV content
$csv_content = "Kampus,Kode PT,Program Studi,Jenjang,Kode Prodi\n";
foreach ($test_data as $row) {
    $csv_content .= '"' . implode('","', $row) . "\"\n";
}

// Save test CSV file
$csv_file = 'test_prodi_import_sample.csv';
file_put_contents($csv_file, $csv_content);

echo "<h2>🧪 Test Prodi Import dengan Upsert Feature</h2>";
echo "<h3>📋 Test Data</h3>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>Kampus</th><th>Kode PT</th><th>Program Studi</th><th>Jenjang</th><th>Kode Prodi</th><th>Keterangan</th></tr>";

foreach ($test_data as $index => $row) {
    $keterangan = '';
    if ($index == 2) $keterangan = '<span style="color: orange;">UPDATE (kode 86201)</span>';
    if ($index == 4) $keterangan = '<span style="color: orange;">UPDATE (kode 86202)</span>';
    if ($keterangan == '') $keterangan = '<span style="color: green;">INSERT</span>';
    
    echo "<tr>";
    foreach ($row as $cell) {
        echo "<td>{$cell}</td>";
    }
    echo "<td>{$keterangan}</td>";
    echo "</tr>";
}
echo "</table>";

echo "<h3>📄 Test CSV File Generated</h3>";
echo "<p>File: <strong>{$csv_file}</strong></p>";
echo "<p>Size: " . number_format(filesize($csv_file)) . " bytes</p>";

echo "<h3>🔍 Expected Behavior</h3>";
echo "<div style='background: #f8f9fa; padding: 15px; border-left: 4px solid #28a745;'>";
echo "<h4>Mode: Insert/Update (Upsert)</h4>";
echo "<ul>";
echo "<li><strong>Kode 86201:</strong> Insert pertama, kemudian Update pada row ke-3 ('Teknik Informatika' → 'Teknik Informatika UPDATED')</li>";
echo "<li><strong>Kode 86202:</strong> Insert pertama, kemudian Update pada row ke-5 ('Pendidikan Agama Islam' → 'Pendidikan Agama Islam UPDATED')</li>";
echo "<li><strong>Kode 86203, 86204:</strong> Insert baru</li>";
echo "</ul>";
echo "<p><strong>Expected Result:</strong> 4 data berhasil (2 insert + 2 update), 0 error, 0 skipped</p>";
echo "</div>";

echo "<div style='background: #fff3cd; padding: 15px; border-left: 4px solid #ffc107; margin-top: 10px;'>";
echo "<h4>Mode: Insert Only</h4>";
echo "<ul>";
echo "<li><strong>Kode 86201:</strong> Insert pertama, kemudian Skip pada row ke-3</li>";
echo "<li><strong>Kode 86202:</strong> Insert pertama, kemudian Skip pada row ke-5</li>";
echo "<li><strong>Kode 86203, 86204:</strong> Insert baru</li>";
echo "</ul>";
echo "<p><strong>Expected Result:</strong> 4 data berhasil, 0 error, 2 skipped</p>";
echo "</div>";

echo "<h3>🎯 Testing Steps</h3>";
echo "<ol>";
echo "<li>Upload file <strong>{$csv_file}</strong> ke halaman import prodi</li>";
echo "<li>Test dengan Mode <strong>Insert/Update (Upsert)</strong></li>";
echo "<li>Test dengan Mode <strong>Insert Only</strong></li>";
echo "<li>Verifikasi hasil di database dan halaman daftar prodi</li>";
echo "</ol>";

echo "<h3>✅ Validation Points</h3>";
echo "<ul>";
echo "<li>Kode prodi berfungsi sebagai unique key</li>";
echo "<li>Data duplicate di-update dengan benar (mode upsert)</li>";
echo "<li>Data duplicate di-skip dengan benar (mode insert only)</li>";
echo "<li>Flash message menampilkan informasi yang akurat</li>";
echo "<li>Tidak ada error saat memproses duplicate data</li>";
echo "</ul>";

echo "<div style='background: #d1ecf1; padding: 15px; border-left: 4px solid #17a2b8; margin-top: 20px;'>";
echo "<h4>📌 Akses Testing</h4>";
echo "<p><strong>URL Import:</strong> <a href='/admin/prodi/import' target='_blank'>/admin/prodi/import</a></p>";
echo "<p><strong>URL Daftar Prodi:</strong> <a href='/admin/prodi' target='_blank'>/admin/prodi</a></p>";
echo "<p><strong>Test File:</strong> {$csv_file}</p>";
echo "</div>";

?>
