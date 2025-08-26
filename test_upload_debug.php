<?php
// Test upload configuration for CI3 & PHP 7.2
echo "=== UPLOAD DEBUG TEST ===\n";

// Test 1: Check upload path
$upload_path = './uploads/';
echo "1. Upload Path: " . $upload_path . "\n";
echo "   - Exists: " . (is_dir($upload_path) ? 'YES' : 'NO') . "\n";
echo "   - Writable: " . (is_writable($upload_path) ? 'YES' : 'NO') . "\n";
echo "   - Real Path: " . realpath($upload_path) . "\n";

// Test 2: Check file upload from $_FILES
echo "\n2. $_FILES Info:\n";
if (!empty($_FILES)) {
    print_r($_FILES);
} else {
    echo "   No files uploaded in this request\n";
}

// Test 3: Check PHP upload settings
echo "\n3. PHP Upload Settings:\n";
echo "   - file_uploads: " . (ini_get('file_uploads') ? 'ON' : 'OFF') . "\n";
echo "   - upload_max_filesize: " . ini_get('upload_max_filesize') . "\n";
echo "   - post_max_size: " . ini_get('post_max_size') . "\n";
echo "   - max_execution_time: " . ini_get('max_execution_time') . "\n";
echo "   - memory_limit: " . ini_get('memory_limit') . "\n";

// Test 4: Check uploads folder creation
if (!is_dir($upload_path)) {
    echo "\n4. Creating uploads folder...\n";
    if (mkdir($upload_path, 0777, true)) {
        echo "   - Folder created successfully\n";
    } else {
        echo "   - Failed to create folder\n";
    }
}

// Test 5: Write test
$test_file = $upload_path . 'test_write.txt';
if (file_put_contents($test_file, 'test write')) {
    echo "\n5. Write Test: SUCCESS\n";
    unlink($test_file); // cleanup
} else {
    echo "\n5. Write Test: FAILED\n";
}

echo "\n=== END DEBUG TEST ===\n";
?>
