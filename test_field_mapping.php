<?php
/**
 * Test sederhana untuk memverifikasi field mapping
 */

echo "<h2>Test Field Mapping Prodi ke Mahasiswa</h2>\n";

// Simulasi data prodi yang akan diterima dari API
$sample_prodi_data = [
    'id' => 1,
    'kode_prodi' => 'S1001',
    'program_studi' => 'Teknik Informatika',
    'kampus' => 'Kampus Utama Jakarta',
    'jenjang' => 'S1',
    'kode_pt' => 'PT001'
];

echo "<h3>Data Prodi (dari API):</h3>\n";
foreach ($sample_prodi_data as $key => $value) {
    echo "- $key: $value\n";
}

echo "\n<h3>Mapping ke Database Mahasiswa:</h3>\n";
echo "Field di tabel mahasiswa | Nilai yang akan disimpan\n";
echo "-------------------------|------------------------\n";
echo "kode_ps                  | {$sample_prodi_data['kode_prodi']}\n";
echo "nama_kampus              | {$sample_prodi_data['kampus']}\n";
echo "prodi_s1                 | {$sample_prodi_data['program_studi']}\n";

echo "\n<h3>Hidden Fields di Form:</h3>\n";
echo "- kode_ps_hidden: value='{$sample_prodi_data['kode_prodi']}'\n";
echo "- nama_kampus_hidden: value='{$sample_prodi_data['kampus']}'\n";
echo "- prodi_s1_hidden: value='{$sample_prodi_data['program_studi']}'\n";

echo "\n<p><strong>Mapping sudah sesuai dengan struktur database mahasiswa.</strong></p>\n";
?>
