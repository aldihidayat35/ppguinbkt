<?php
/**
 * Debug file untuk testing routing dan access
 * Akses: http://localhost/uinbkt.smartppg.com/debug_routing.php
 */

echo "<h2>Debug Routing & Controller Access</h2>";

// Test basic routing
$base_url = "http://localhost/uinbkt.smartppg.com/";
$tests = [
    "index.php/Mahasiswa" => "Controller Mahasiswa (index)",
    "index.php/Mahasiswa/updateFront" => "Method updateFront", 
    "index.php/Tugas" => "Controller Tugas (index)",
    "index.php/Tugas/semua_tugas" => "Method semua_tugas",
    "index.php/welcome" => "Welcome Controller"
];

echo "<h3>Test URL Access:</h3>";
echo "<table border='1' style='border-collapse: collapse;'>";
echo "<tr><th>URL</th><th>Action</th></tr>";

foreach ($tests as $url => $description) {
    $full_url = $base_url . $url;
    echo "<tr>";
    echo "<td><a href='$full_url' target='_blank'>$url</a></td>";
    echo "<td>$description</td>";
    echo "</tr>";
}

echo "</table>";

// Test site_url function simulation
echo "<h3>site_url() Test:</h3>";
echo "<p>Jika menggunakan site_url('Mahasiswa/updateFront'), hasilnya:</p>";
echo "<code>" . $base_url . "index.php/Mahasiswa/updateFront</code>";

// Check if CI is available
echo "<h3>CodeIgniter Environment:</h3>";
if (defined('BASEPATH')) {
    echo "<p style='color:green'>✓ CodeIgniter loaded</p>";
    echo "<p>Base Path: " . BASEPATH . "</p>";
} else {
    echo "<p style='color:red'>✗ CodeIgniter not loaded in this context</p>";
}

// PHP environment info
echo "<h3>PHP Environment:</h3>";
echo "<p>PHP Version: " . PHP_VERSION . "</p>";
echo "<p>Server: " . $_SERVER['SERVER_SOFTWARE'] . "</p>";
echo "<p>Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "</p>";

// Check .htaccess
$htaccess_path = __DIR__ . '/.htaccess';
echo "<h3>URL Rewriting:</h3>";
if (file_exists($htaccess_path)) {
    echo "<p style='color:green'>✓ .htaccess file exists</p>";
    echo "<pre>" . htmlspecialchars(file_get_contents($htaccess_path)) . "</pre>";
} else {
    echo "<p style='color:orange'>⚠ .htaccess file not found</p>";
    echo "<p>URLs will require 'index.php' in the path</p>";
}

// Check if mod_rewrite is enabled (basic check)
if (function_exists('apache_get_modules')) {
    $modules = apache_get_modules();
    if (in_array('mod_rewrite', $modules)) {
        echo "<p style='color:green'>✓ mod_rewrite is enabled</p>";
    } else {
        echo "<p style='color:red'>✗ mod_rewrite is not enabled</p>";
    }
}

?>

<hr>
<h3>Manual Form Test:</h3>
<form action="<?= $base_url ?>index.php/Mahasiswa/updateFront" method="POST">
    <p>
        <label>Test ID:</label>
        <input type="hidden" name="id" value="1">
        <input type="text" name="nama" value="Test User" readonly>
    </p>
    <p>
        <button type="submit">Test Submit to Mahasiswa/updateFront</button>
    </p>
</form>

<p><a href="<?= isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '/' ?>">← Kembali</a></p>
