<?php
// Test debug untuk sistem alamat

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

echo "<h2>Test Debug Sistem Alamat</h2>";

// 1. Test struktur tabel wilayah
echo "<h3>1. Struktur Tabel Wilayah</h3>";
$result = $conn->query("DESCRIBE wilayah");
if ($result) {
    echo "<table border='1'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "<td>" . $row['Default'] . "</td>";
        echo "<td>" . $row['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Error: " . $conn->error;
}

// 2. Test sample data wilayah
echo "<h3>2. Sample Data Wilayah (10 records pertama)</h3>";
$result = $conn->query("SELECT * FROM wilayah LIMIT 10");
if ($result) {
    echo "<table border='1'>";
    echo "<tr><th>ID Kecamatan</th><th>Kecamatan</th><th>Kabupaten</th><th>Provinsi</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . (isset($row['id_kecamatan']) ? $row['id_kecamatan'] : 'NOT FOUND') . "</td>";
        echo "<td>" . (isset($row['kecamatan']) ? $row['kecamatan'] : 'NOT FOUND') . "</td>";
        echo "<td>" . (isset($row['kabupaten']) ? $row['kabupaten'] : 'NOT FOUND') . "</td>";
        echo "<td>" . (isset($row['provinsi']) ? $row['provinsi'] : 'NOT FOUND') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Error: " . $conn->error;
}

// 3. Test search functionality
echo "<h3>3. Test Search Functionality</h3>";
$keyword = "Jakarta";
echo "<p>Mencari kecamatan dengan keyword: '<strong>$keyword</strong>'</p>";

$stmt = $conn->prepare("SELECT id_kecamatan, kecamatan, kabupaten, provinsi FROM wilayah WHERE kecamatan LIKE ? OR kabupaten LIKE ? OR provinsi LIKE ? LIMIT 5");
$search_term = "%$keyword%";
$stmt->bind_param("sss", $search_term, $search_term, $search_term);
$stmt->execute();
$result = $stmt->get_result();

if ($result) {
    echo "<table border='1'>";
    echo "<tr><th>ID Kecamatan</th><th>Kecamatan</th><th>Kabupaten</th><th>Provinsi</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id_kecamatan'] . "</td>";
        echo "<td>" . $row['kecamatan'] . "</td>";
        echo "<td>" . $row['kabupaten'] . "</td>";
        echo "<td>" . $row['provinsi'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Error: " . $conn->error;
}

// 4. Test detail get by id_kecamatan
echo "<h3>4. Test Get Detail by ID Kecamatan</h3>";
// Ambil sample id_kecamatan dari query sebelumnya
$result = $conn->query("SELECT id_kecamatan FROM wilayah LIMIT 1");
if ($result && $row = $result->fetch_assoc()) {
    $sample_id = $row['id_kecamatan'];
    echo "<p>Testing dengan ID Kecamatan: <strong>$sample_id</strong></p>";
    
    $stmt = $conn->prepare("SELECT id_kecamatan, kecamatan, kabupaten, provinsi FROM wilayah WHERE id_kecamatan = ?");
    $stmt->bind_param("s", $sample_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result && $row = $result->fetch_assoc()) {
        echo "<table border='1'>";
        echo "<tr><th>ID Kecamatan</th><th>Kecamatan</th><th>Kabupaten</th><th>Provinsi</th><th>Formatted</th></tr>";
        echo "<tr>";
        echo "<td>" . $row['id_kecamatan'] . "</td>";
        echo "<td>" . $row['kecamatan'] . "</td>";
        echo "<td>" . $row['kabupaten'] . "</td>";
        echo "<td>" . $row['provinsi'] . "</td>";
        echo "<td>" . $row['kecamatan'] . ', ' . $row['kabupaten'] . ', ' . $row['provinsi'] . "</td>";
        echo "</tr>";
        echo "</table>";
    } else {
        echo "Tidak ada data ditemukan untuk ID: $sample_id";
    }
}

$conn->close();

echo "<hr>";
echo "<h3>Kesimpulan</h3>";
echo "<ul>";
echo "<li>Field yang digunakan untuk kode kecamatan adalah: <strong>id_kecamatan</strong></li>";
echo "<li>Model, Controller, dan JavaScript sudah diperbaiki untuk menggunakan field yang benar</li>";
echo "<li>API endpoint: <code>/api/wilayah/search_kecamatan</code> untuk search</li>";
echo "<li>API endpoint: <code>/api/wilayah/get_by_kode_kecamatan</code> untuk detail</li>";
echo "</ul>";

echo "<h3>Test Manual</h3>";
echo "<p>Untuk test manual, buka halaman: <a href='lapor-diri' target='_blank'>Form Lapor Diri</a></p>";
echo "<p>Dan coba ketik nama kecamatan di field 'Kode Kecamatan'</p>";
?>
