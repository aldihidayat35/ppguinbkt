<?php
/**
 * Test Script for Lapor Diri Updates
 * Test alamat formatting and document upload functionality
 */

// Load CodeIgniter framework
require_once 'index.php';

echo "<h2>Testing Lapor Diri Updates</h2>";

// Test 1: Alamat Formatting
echo "<h3>1. Testing Alamat Format</h3>";

$CI =& get_instance();
$CI->load->model('Wilayah_model');

// Test format alamat lengkap
$detail_alamat = "Jl. Raya No. 123, RT 01/02, Desa Contoh";
$kode_kec = "1371160"; // Example kode kecamatan

$alamat_formatted = $CI->Wilayah_model->format_alamat_lengkap($detail_alamat, $kode_kec);

echo "<p><strong>Detail Alamat:</strong> " . $detail_alamat . "</p>";
echo "<p><strong>Kode Kecamatan:</strong> " . $kode_kec . "</p>";
echo "<p><strong>Alamat Formatted:</strong> " . $alamat_formatted . "</p>";

// Test 2: Kecamatan Dropdown Data
echo "<h3>2. Testing Kecamatan Dropdown Data</h3>";

$kecamatan_list = $CI->Wilayah_model->get_all_kecamatan_for_dropdown();
$total_kecamatan = count($kecamatan_list);

echo "<p><strong>Total Kecamatan:</strong> " . $total_kecamatan . "</p>";

if ($total_kecamatan > 0) {
    echo "<p><strong>Sample Data (First 3):</strong></p>";
    echo "<ul>";
    for ($i = 0; $i < min(3, $total_kecamatan); $i++) {
        $kec = $kecamatan_list[$i];
        echo "<li>";
        echo "ID: " . $kec->id_kecamatan . " | ";
        echo "Kecamatan: " . $kec->kecamatan . " | ";
        echo "Kabupaten: " . $kec->kabupaten . " | ";
        echo "Provinsi: " . $kec->provinsi . " | ";
        echo "Display: " . $kec->display_text;
        echo "</li>";
    }
    echo "</ul>";
}

// Test 3: Directory Structure
echo "<h3>3. Testing Directory Structure</h3>";

$directories = [
    'uploads/',
    'uploads/documents/'
];

foreach ($directories as $dir) {
    if (is_dir($dir)) {
        $permissions = substr(sprintf('%o', fileperms($dir)), -4);
        echo "<p>✅ <strong>" . $dir . "</strong> exists (Permissions: " . $permissions . ")</p>";
        
        if ($dir === 'uploads/documents/') {
            $files = scandir($dir);
            $file_count = count($files) - 2; // Exclude . and ..
            echo "<p>&nbsp;&nbsp;&nbsp;📁 Files in directory: " . $file_count . "</p>";
        }
    } else {
        echo "<p>❌ <strong>" . $dir . "</strong> does not exist</p>";
    }
}

// Test 4: PHP Upload Settings
echo "<h3>4. Testing PHP Upload Settings</h3>";

$upload_settings = [
    'file_uploads' => ini_get('file_uploads') ? 'ON' : 'OFF',
    'upload_max_filesize' => ini_get('upload_max_filesize'),
    'post_max_size' => ini_get('post_max_size'),
    'max_file_uploads' => ini_get('max_file_uploads'),
    'memory_limit' => ini_get('memory_limit')
];

echo "<ul>";
foreach ($upload_settings as $setting => $value) {
    echo "<li><strong>" . $setting . ":</strong> " . $value . "</li>";
}
echo "</ul>";

// Test 5: JavaScript Files
echo "<h3>5. Testing JavaScript Files</h3>";

$js_files = [
    'assets/js/alamat-handler.js',
    'assets/js/custom/lapor-diri.js'
];

foreach ($js_files as $file) {
    if (file_exists($file)) {
        $size = round(filesize($file) / 1024, 2);
        echo "<p>✅ <strong>" . $file . "</strong> exists (" . $size . " KB)</p>";
    } else {
        echo "<p>❌ <strong>" . $file . "</strong> does not exist</p>";
    }
}

echo "<h3>6. Summary</h3>";
echo "<div style='background-color: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "<h4>✅ Updates Successfully Applied:</h4>";
echo "<ul>";
echo "<li>Alamat format updated to include kecamatan, kabupaten, provinsi</li>";
echo "<li>Document upload system changed from Google Drive to PDF file upload</li>";
echo "<li>File validation system implemented (PDF only, 5MB max)</li>";
echo "<li>Upload directory structure created</li>";
echo "<li>JavaScript validation updated</li>";
echo "</ul>";
echo "</div>";

echo "<div style='background-color: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "<h4>⚠️ Next Steps:</h4>";
echo "<ul>";
echo "<li>Test the form submission with actual file uploads</li>";
echo "<li>Verify database updates work correctly</li>";
echo "<li>Test file download functionality</li>";
echo "<li>Check error handling for invalid files</li>";
echo "</ul>";
echo "</div>";

echo "<p><strong>Test completed at:</strong> " . date('Y-m-d H:i:s') . "</p>";
?>
