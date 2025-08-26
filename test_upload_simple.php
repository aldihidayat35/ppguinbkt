<?php
echo "<h2>Test Upload Simple - Manual</h2>";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['test_photo'])) {
    echo "<h3>Upload Result:</h3>";
    
    // Debug $_FILES
    echo "<p><strong>Files data:</strong></p>";
    echo "<pre>" . print_r($_FILES['test_photo'], true) . "</pre>";
    
    if ($_FILES['test_photo']['error'] == UPLOAD_ERR_OK) {
        $upload_path = './uploads/';
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0777, true);
        }
        
        $file_name = time() . '_' . $_FILES['test_photo']['name'];
        $file_path = $upload_path . $file_name;
        
        if (move_uploaded_file($_FILES['test_photo']['tmp_name'], $file_path)) {
            echo "<div style='color: green;'>✅ Upload berhasil: " . $file_name . "</div>";
            echo "<p>File saved to: " . $file_path . "</p>";
            echo "<p>File exists: " . (file_exists($file_path) ? 'YES' : 'NO') . "</p>";
        } else {
            echo "<div style='color: red;'>❌ Upload gagal dengan move_uploaded_file</div>";
        }
    } else {
        echo "<div style='color: red;'>❌ Upload error code: " . $_FILES['test_photo']['error'] . "</div>";
    }
}
?>

<form method="POST" enctype="multipart/form-data">
    <h3>Test Upload Photo:</h3>
    <input type="file" name="test_photo" accept="image/*" required>
    <br><br>
    <button type="submit">Upload Test</button>
</form>

<hr>
<h3>Directory Info:</h3>
<p><strong>Current directory:</strong> <?= getcwd() ?></p>
<p><strong>uploads/ exists:</strong> <?= is_dir('./uploads/') ? 'YES' : 'NO' ?></p>
<p><strong>uploads/ writable:</strong> <?= is_writable('./uploads/') ? 'YES' : 'NO' ?></p>

<?php if (is_dir('./uploads/')): ?>
<h4>Files in uploads/ (first 5):</h4>
<ul>
<?php
$files = array_slice(scandir('./uploads/'), 0, 7); // Skip . and ..
foreach ($files as $file) {
    if ($file != '.' && $file != '..') {
        echo "<li>" . $file . "</li>";
    }
}
?>
</ul>
<?php endif; ?>
