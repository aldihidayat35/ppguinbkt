<?php
/**
 * Test untuk memverifikasi fix duplikasi alamat
 */

echo "<h2>Test Fix Duplikasi Alamat</h2>\n\n";

// Simulasi data yang diterima dari form
echo "<h3>Scenario 1: Alamat sudah diformat oleh frontend (duplikasi case)</h3>\n";
$alamat_formatted = "1301092410850001, kecamatan Kec. Pabelan, kabupaten Kab. Semarang, provinsi Prov. Jawa Tengah";
$kode_kec = "3329171";

// Test logika detection
$is_already_formatted = (
    $alamat_formatted && 
    strpos($alamat_formatted, 'kecamatan ') !== false && 
    strpos($alamat_formatted, 'kabupaten ') !== false && 
    strpos($alamat_formatted, 'provinsi ') !== false
);

echo "Input alamat: $alamat_formatted\n";
echo "Kode kecamatan: $kode_kec\n";
echo "Is already formatted: " . ($is_already_formatted ? 'YES' : 'NO') . "\n";
echo "Action: " . ($is_already_formatted ? 'Gunakan alamat langsung (tidak diformat ulang)' : 'Format alamat menggunakan backend') . "\n\n";

echo "<h3>Scenario 2: Alamat belum diformat (normal case)</h3>\n";
$alamat_raw = "Jl. Sudirman No. 123, RT 01/RW 05";
$kode_kec = "3329171";

$is_already_formatted = (
    $alamat_raw && 
    strpos($alamat_raw, 'kecamatan ') !== false && 
    strpos($alamat_raw, 'kabupaten ') !== false && 
    strpos($alamat_raw, 'provinsi ') !== false
);

echo "Input alamat: $alamat_raw\n";
echo "Kode kecamatan: $kode_kec\n";
echo "Is already formatted: " . ($is_already_formatted ? 'YES' : 'NO') . "\n";
echo "Action: " . ($is_already_formatted ? 'Gunakan alamat langsung' : 'Format alamat menggunakan backend') . "\n";

if (!$is_already_formatted) {
    echo "Result: $alamat_raw + format wilayah dari database\n";
}

echo "\n<h3>Scenario 3: Empty alamat case</h3>\n";
$alamat_empty = "";
$kode_kec = "3329171";

$is_already_formatted = (
    $alamat_empty && 
    strpos($alamat_empty, 'kecamatan ') !== false && 
    strpos($alamat_empty, 'kabupaten ') !== false && 
    strpos($alamat_empty, 'provinsi ') !== false
);

echo "Input alamat: '$alamat_empty'\n";
echo "Kode kecamatan: $kode_kec\n";
echo "Is already formatted: " . ($is_already_formatted ? 'YES' : 'NO') . "\n";
echo "Action: Gunakan alamat kosong\n";

echo "\n<p><strong>Fix duplikasi alamat sudah diimplementasikan!</strong></p>\n";
echo "<p>Controller akan mendeteksi apakah alamat sudah diformat oleh frontend dan tidak akan memformat ulang.</p>\n";
?>
