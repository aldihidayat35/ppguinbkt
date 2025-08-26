<?php
/**
 * Debug file untuk testing upload files
 * Akses: http://localhost/uinbkt.smartppg.com/debug_upload_files.php
 */

echo "<h2>Debug Upload Files</h2>";

// Cek direktori uploads
$upload_dirs = [
    './uploads/' => 'Foto Mahasiswa',
    './uploads/documents/' => 'Dokumen Mahasiswa'
];

echo "<h3>Status Direktori:</h3>";
foreach ($upload_dirs as $dir => $desc) {
    $exists = is_dir($dir);
    $writable = is_writable($dir);
    
    echo "<p><strong>$desc ($dir):</strong><br>";
    echo "Exists: " . ($exists ? '✓' : '✗') . "<br>";
    echo "Writable: " . ($writable ? '✓' : '✗') . "</p>";
    
    if (!$exists) {
        echo "<p style='color:red'>Direktori tidak ada. Mencoba membuat...</p>";
        if (mkdir($dir, 0755, true)) {
            echo "<p style='color:green'>Direktori berhasil dibuat!</p>";
        } else {
            echo "<p style='color:red'>Gagal membuat direktori!</p>";
        }
    }
}

echo "<h3>PHP Upload Settings:</h3>";
echo "<p>file_uploads: " . (ini_get('file_uploads') ? 'ON' : 'OFF') . "</p>";
echo "<p>upload_max_filesize: " . ini_get('upload_max_filesize') . "</p>";
echo "<p>post_max_size: " . ini_get('post_max_size') . "</p>";
echo "<p>max_file_uploads: " . ini_get('max_file_uploads') . "</p>";
echo "<p>memory_limit: " . ini_get('memory_limit') . "</p>";

// Test form upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<h3>Test Upload Result:</h3>";
    echo "<pre>";
    print_r($_FILES);
    echo "</pre>";
    
    if (isset($_FILES['test_photo']) && $_FILES['test_photo']['error'] === 0) {
        $target = './uploads/test_' . time() . '_' . $_FILES['test_photo']['name'];
        if (move_uploaded_file($_FILES['test_photo']['tmp_name'], $target)) {
            echo "<p style='color:green'>✓ Foto berhasil diupload ke: $target</p>";
        } else {
            echo "<p style='color:red'>✗ Gagal upload foto</p>";
        }
    }
    
    if (isset($_FILES['test_document']) && $_FILES['test_document']['error'] === 0) {
        $target = './uploads/documents/test_' . time() . '_' . $_FILES['test_document']['name'];
        if (move_uploaded_file($_FILES['test_document']['tmp_name'], $target)) {
            echo "<p style='color:green'>✓ Dokumen berhasil diupload ke: $target</p>";
        } else {
            echo "<p style='color:red'>✗ Gagal upload dokumen</p>";
        }
    }
}
?>

<h3>Test Upload Form:</h3>
<form method="POST" enctype="multipart/form-data">
    <p>
        <label>Test Foto (JPG/PNG):</label><br>
        <input type="file" name="test_photo" accept=".jpg,.jpeg,.png">
    </p>
    <p>
        <label>Test Dokumen (PDF):</label><br>
        <input type="file" name="test_document" accept=".pdf">
    </p>
    <p>
        <button type="submit">Test Upload</button>
    </p>
</form>

<hr>
<p><a href="<?= isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '/' ?>">← Kembali</a></p>
