<?php
// Test data kecamatan untuk combo box

require_once 'application/config/database.php';

// Setup database connection
$conn = new mysqli(
    $db['default']['hostname'],
    $db['default']['username'],
    $db['default']['password'],
    $db['default']['database']
);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h2>Test Data Kecamatan untuk Combo Box</h2>";

// Test query seperti di model
$sql = "SELECT id_kecamatan, CONCAT(kecamatan, ' - ', kabupaten, ' - ', provinsi) as display_text 
        FROM wilayah 
        ORDER BY provinsi ASC, kabupaten ASC, kecamatan ASC 
        LIMIT 20";

$result = $conn->query($sql);

if ($result) {
    echo "<h3>Sample Data (20 records pertama):</h3>";
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr style='background-color: #f2f2f2;'><th>ID Kecamatan</th><th>Display Text</th></tr>";
    
    $count = 0;
    while($row = $result->fetch_assoc()) {
        $count++;
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['id_kecamatan']) . "</td>";
        echo "<td>" . htmlspecialchars($row['display_text']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "<p><strong>Total records ditampilkan: $count</strong></p>";
    
    // Count total records
    $count_result = $conn->query("SELECT COUNT(*) as total FROM wilayah");
    if ($count_result) {
        $total_row = $count_result->fetch_assoc();
        echo "<p><strong>Total records di database: " . $total_row['total'] . "</strong></p>";
    }
    
} else {
    echo "Error: " . $conn->error;
}

// Test dropdown HTML
echo "<h3>Preview Dropdown HTML:</h3>";
echo "<select style='width: 300px; padding: 5px;'>";
echo "<option value=''>-- Pilih Kecamatan --</option>";

// Re-run query for preview
$result = $conn->query($sql);
if ($result) {
    $preview_count = 0;
    while($row = $result->fetch_assoc() && $preview_count < 10) {
        echo "<option value='" . htmlspecialchars($row['id_kecamatan']) . "'>" . htmlspecialchars($row['display_text']) . "</option>";
        $preview_count++;
    }
}
echo "</select>";
echo "<p><em>Preview menampilkan 10 option pertama</em></p>";

$conn->close();

echo "<hr>";
echo "<h3>Instruksi Testing:</h3>";
echo "<ol>";
echo "<li>Buka halaman <a href='lapor-diri' target='_blank'>Form Lapor Diri</a></li>";
echo "<li>Lihat dropdown 'Kode Kecamatan'</li>";
echo "<li>Pilih salah satu kecamatan</li>";
echo "<li>Lihat apakah wilayah otomatis terisi</li>";
echo "<li>Isi detail alamat</li>";
echo "<li>Lihat alamat lengkap terbentuk otomatis</li>";
echo "</ol>";

echo "<h3>Perbedaan dengan sebelumnya:</h3>";
echo "<ul>";
echo "<li>❌ <strong>Sebelum:</strong> Autocomplete dengan AJAX search (tidak ada option yang muncul)</li>";
echo "<li>✅ <strong>Sekarang:</strong> Dropdown biasa dengan semua data kecamatan</li>";
echo "<li>✅ User langsung bisa memilih dari daftar lengkap</li>";
echo "<li>✅ Tidak perlu mengetik untuk search</li>";
echo "</ul>";
?>
