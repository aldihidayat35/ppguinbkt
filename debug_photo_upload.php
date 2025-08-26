<?php
/**
 * Debug Upload Foto - Testing upload functionality
 * Akses: http://localhost/uinbkt.smartppg.com/debug_photo_upload.php
 */

echo "<h2>Debug Upload Foto</h2>";

// Check PHP upload settings
echo "<h3>PHP Upload Configuration:</h3>";
echo "<table border='1' style='border-collapse: collapse;'>";
echo "<tr><th>Setting</th><th>Value</th><th>Status</th></tr>";

$settings = [
    'file_uploads' => ini_get('file_uploads'),
    'upload_max_filesize' => ini_get('upload_max_filesize'),
    'post_max_size' => ini_get('post_max_size'),
    'max_file_uploads' => ini_get('max_file_uploads'),
    'memory_limit' => ini_get('memory_limit'),
    'max_execution_time' => ini_get('max_execution_time'),
    'tmp_upload_dir' => ini_get('upload_tmp_dir') ?: sys_get_temp_dir()
];

foreach ($settings as $setting => $value) {
    $status = '✓';
    $color = 'green';
    
    if ($setting === 'file_uploads' && !$value) {
        $status = '✗';
        $color = 'red';
    }
    
    echo "<tr>";
    echo "<td>$setting</td>";
    echo "<td>$value</td>";
    echo "<td style='color:$color'>$status</td>";
    echo "</tr>";
}
echo "</table>";

// Check directories
echo "<h3>Directory Status:</h3>";
$dirs = [
    './uploads/' => 'Upload Directory',
    './uploads/documents/' => 'Documents Directory'
];

foreach ($dirs as $dir => $desc) {
    $exists = is_dir($dir);
    $writable = is_writable($dir);
    
    echo "<p><strong>$desc ($dir):</strong><br>";
    echo "Exists: " . ($exists ? '✓' : '✗') . "<br>";
    echo "Writable: " . ($writable ? '✓' : '✗') . "</p>";
    
    if (!$exists) {
        echo "<p style='color:orange'>Mencoba membuat direktori...</p>";
        if (mkdir($dir, 0755, true)) {
            echo "<p style='color:green'>✓ Direktori berhasil dibuat!</p>";
        } else {
            echo "<p style='color:red'>✗ Gagal membuat direktori!</p>";
        }
    }
}

// Test form upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<h3>Upload Test Results:</h3>";
    
    echo "<h4>$_FILES Data:</h4>";
    echo "<pre>";
    print_r($_FILES);
    echo "</pre>";
    
    if (isset($_FILES['test_photo'])) {
        $file = $_FILES['test_photo'];
        
        echo "<h4>File Analysis:</h4>";
        echo "<p>Name: " . $file['name'] . "</p>";
        echo "<p>Type: " . $file['type'] . "</p>";
        echo "<p>Size: " . $file['size'] . " bytes (" . round($file['size']/1024, 2) . " KB)</p>";
        echo "<p>Error Code: " . $file['error'] . "</p>";
        
        // Error codes explanation
        $error_messages = [
            UPLOAD_ERR_OK => 'No error',
            UPLOAD_ERR_INI_SIZE => 'File too large (upload_max_filesize)',
            UPLOAD_ERR_FORM_SIZE => 'File too large (MAX_FILE_SIZE)',
            UPLOAD_ERR_PARTIAL => 'File partially uploaded',
            UPLOAD_ERR_NO_FILE => 'No file uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'No temporary directory',
            UPLOAD_ERR_CANT_WRITE => 'Cannot write to disk',
            UPLOAD_ERR_EXTENSION => 'Upload stopped by extension'
        ];
        
        echo "<p>Error Message: " . (isset($error_messages[$file['error']]) ? $error_messages[$file['error']] : 'Unknown error') . "</p>";
        
        if ($file['error'] === UPLOAD_ERR_OK) {
            // Test file type
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
            
            echo "<h4>Validation:</h4>";
            echo "<p>File Extension: $file_extension</p>";
            echo "<p>MIME Type: " . $file['type'] . "</p>";
            echo "<p>Extension Valid: " . (in_array($file_extension, $allowed_extensions) ? '✓' : '✗') . "</p>";
            echo "<p>MIME Type Valid: " . (in_array($file['type'], $allowed_types) ? '✓' : '✗') . "</p>";
            echo "<p>Size Valid (< 2MB): " . ($file['size'] <= 2097152 ? '✓' : '✗') . "</p>";
            
            // Try upload
            if (in_array($file_extension, $allowed_extensions) && $file['size'] <= 2097152) {
                $target_dir = './uploads/';
                if (!is_dir($target_dir)) {
                    mkdir($target_dir, 0755, true);
                }
                
                $new_filename = time() . '_' . uniqid() . '.' . $file_extension;
                $target_file = $target_dir . $new_filename;
                
                if (move_uploaded_file($file['tmp_name'], $target_file)) {
                    echo "<p style='color:green'>✓ File berhasil diupload: $target_file</p>";
                    echo "<p>File size on disk: " . filesize($target_file) . " bytes</p>";
                    
                    // Show image if it's an image
                    if (in_array($file_extension, ['jpg', 'jpeg', 'png', 'gif'])) {
                        echo "<p>Preview:</p>";
                        echo "<img src='uploads/$new_filename' style='max-width:200px;max-height:200px;border:1px solid #ccc;'>";
                    }
                } else {
                    echo "<p style='color:red'>✗ Gagal memindahkan file dari temporary ke target directory</p>";
                }
            } else {
                echo "<p style='color:red'>✗ File tidak valid (format atau ukuran)</p>";
            }
        }
    }
}
?>

<h3>Test Upload Form:</h3>
<form method="POST" enctype="multipart/form-data" style="border:1px solid #ccc; padding:20px;">
    <p>
        <label><strong>Pilih Foto (JPG/PNG/GIF, max 2MB):</strong></label><br>
        <input type="file" name="test_photo" accept=".jpg,.jpeg,.png,.gif" required>
    </p>
    <p>
        <button type="submit" style="background:#007cba;color:white;padding:10px 20px;border:none;cursor:pointer;">
            Test Upload
        </button>
    </p>
</form>

<h3>Troubleshooting Tips:</h3>
<ul>
    <li><strong>Error "file_uploads disabled":</strong> Aktifkan file_uploads di php.ini</li>
    <li><strong>Error "upload_max_filesize":</strong> Perbesar nilai upload_max_filesize di php.ini</li>
    <li><strong>Error "post_max_size":</strong> Perbesar nilai post_max_size di php.ini</li>
    <li><strong>Directory not writable:</strong> Set permission 755 atau 777 untuk folder uploads/</li>
    <li><strong>File extension not allowed:</strong> Pastikan ekstensi file sesuai (jpg, jpeg, png, gif)</li>
</ul>

<hr>
<p><a href="<?= isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '/' ?>">← Kembali</a></p>
