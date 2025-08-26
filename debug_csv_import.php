<?php
/**
 * Debug CSV Import Data
 * File: debug_csv_import.php
 * 
 * Tool untuk debugging masalah import CSV Prodi
 */

require_once 'vendor/autoload.php';

echo "<h2>🔍 Debug CSV Import Data</h2>";

// Sample problematic data that might cause the error
$problematic_csv = "Kampus,Kode PT,Program Studi,Jenjang,Kode Prodi
Institut Pembina Rohani Islam (IPRIJA) Jakarta,Ciracas,Jakarta Timur,212026,Hukum Keluarga Islam (Ahwal Syakhshiyyah)";

echo "<h3>📋 Analisis Error</h3>";
echo "<div style='background: #f8d7da; padding: 15px; border: 1px solid #f5c6cb; border-radius: 4px;'>";
echo "<h4>Error yang Terjadi:</h4>";
echo "<pre>Duplicate entry 'Hukum Keluarga Islam' for key 'kode_prodi'</pre>";
echo "<p><strong>Masalah:</strong> Nilai 'Hukum Keluarga Islam (Ahwal Syakhshiyyah)' dipotong dan digunakan sebagai kode_prodi</p>";
echo "</div>";

echo "<h3>🔍 Data Analysis</h3>";
$lines = explode("\n", $problematic_csv);
$header = str_getcsv($lines[0]);
$data_row = str_getcsv($lines[1]);

echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse;'>";
echo "<tr><th>Kolom</th><th>Expected</th><th>Actual Data</th><th>Status</th></tr>";

$expected_columns = ['Kampus', 'Kode PT', 'Program Studi', 'Jenjang', 'Kode Prodi'];

for ($i = 0; $i < count($expected_columns); $i++) {
    $expected = $expected_columns[$i];
    $actual = isset($data_row[$i]) ? $data_row[$i] : 'MISSING';
    $status = '';
    
    if ($i == 4) { // Kode Prodi column
        if (strlen($actual) > 20) {
            $status = '<span style="color: red;">❌ Terlalu panjang</span>';
        } elseif (strpos($actual, ' ') !== false) {
            $status = '<span style="color: red;">❌ Mengandung spasi</span>';
        } else {
            $status = '<span style="color: green;">✅ Valid</span>';
        }
    }
    
    echo "<tr>";
    echo "<td><strong>{$expected}</strong></td>";
    echo "<td>Column " . ($i + 1) . "</td>";
    echo "<td>" . htmlspecialchars($actual) . "</td>";
    echo "<td>{$status}</td>";
    echo "</tr>";
}

echo "</table>";

echo "<h3>💡 Solusi</h3>";
echo "<div style='background: #d4edda; padding: 15px; border: 1px solid #c3e6cb; border-radius: 4px;'>";
echo "<h4>Cara Memperbaiki:</h4>";
echo "<ol>";
echo "<li><strong>Periksa Format CSV:</strong> Pastikan urutan kolom sesuai: Kampus, Kode PT, Program Studi, Jenjang, Kode Prodi</li>";
echo "<li><strong>Periksa Kode Prodi:</strong> Kode prodi harus:</li>";
echo "<ul>";
echo "<li>Maksimal 20 karakter</li>";
echo "<li>Tidak mengandung spasi (gunakan underscore atau tanpa spasi)</li>";
echo "<li>Unik (tidak boleh duplicate)</li>";
echo "</ul>";
echo "<li><strong>Format yang Benar:</strong></li>";
echo "</ol>";
echo "</div>";

echo "<h3>✅ Contoh Data yang Benar</h3>";
$correct_csv = "Kampus,Kode PT,Program Studi,Jenjang,Kode Prodi
\"Institut Pembina Rohani Islam (IPRIJA) Jakarta\",\"212026\",\"Hukum Keluarga Islam (Ahwal Syakhshiyyah)\",\"S1\",\"HKI001\"
\"UIN Sunan Kalijaga\",\"001002\",\"Teknik Informatika\",\"S1\",\"TI001\"
\"UIN Walisongo\",\"001003\",\"Sistem Informasi\",\"S1\",\"SI001\"";

echo "<pre style='background: #f8f9fa; padding: 15px; border: 1px solid #dee2e6; border-radius: 4px;'>";
echo htmlspecialchars($correct_csv);
echo "</pre>";

echo "<h3>🛠️ Tools untuk Testing</h3>";
echo "<ul>";
echo "<li><a href='test_prodi_import_upsert.php'>Test Import Tool</a> - Tool untuk testing fitur import</li>";
echo "<li><a href='/admin/prodi/import'>Import Page</a> - Halaman import resmi</li>";
echo "<li><a href='/admin/prodi'>Daftar Prodi</a> - Lihat data yang sudah ada</li>";
echo "</ul>";

echo "<h3>🔧 Quick Fix untuk Error Saat Ini</h3>";
echo "<div style='background: #fff3cd; padding: 15px; border: 1px solid #ffeaa7; border-radius: 4px;'>";
echo "<h4>Jika Error Masih Terjadi:</h4>";
echo "<ol>";
echo "<li>Buka database dan cek tabel prodi</li>";
echo "<li>Cari record dengan kode_prodi = 'Hukum Keluarga Islam'</li>";
echo "<li>Hapus atau perbaiki record tersebut</li>";
echo "<li>Atau gunakan mode 'Insert/Update (Upsert)' yang akan otomatis handle duplicate</li>";
echo "</ol>";

// Generate quick fix SQL
echo "<h4>SQL Quick Fix:</h4>";
echo "<pre style='background: #f1f3f4; padding: 10px; border-radius: 4px;'>";
echo "-- Hapus data bermasalah\n";
echo "DELETE FROM prodi WHERE kode_prodi LIKE '%Hukum Keluarga Islam%';\n\n";
echo "-- Atau update dengan kode yang benar\n";
echo "UPDATE prodi SET kode_prodi = 'HKI001' WHERE kode_prodi LIKE '%Hukum Keluarga Islam%';\n";
echo "</pre>";
echo "</div>";

?>
