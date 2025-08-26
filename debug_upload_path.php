<?php
// Debug upload path validation
echo "<h2>Debug Upload Path Validation</h2>";

// Check relative path
$upload_path_relative = './uploads/';
echo "<p><strong>Relative path:</strong> " . $upload_path_relative . "</p>";
echo "<p>is_dir('./uploads/'): " . (is_dir('./uploads/') ? 'TRUE' : 'FALSE') . "</p>";
echo "<p>is_writable('./uploads/'): " . (is_writable('./uploads/') ? 'TRUE' : 'FALSE') . "</p>";

// Check absolute path
$upload_path_absolute = realpath('./uploads/');
echo "<p><strong>Absolute path:</strong> " . $upload_path_absolute . "</p>";

// Check FCPATH
echo "<p><strong>FCPATH:</strong> " . (defined('FCPATH') ? FCPATH : 'FCPATH not defined') . "</p>";

// Check current working directory
echo "<p><strong>Current working directory:</strong> " . getcwd() . "</p>";

// Check if uploads folder exists relative to current script
$script_dir = dirname(__FILE__);
echo "<p><strong>Script directory:</strong> " . $script_dir . "</p>";
echo "<p><strong>uploads folder from script:</strong> " . $script_dir . '/uploads/' . "</p>";
echo "<p>Script dir uploads exists: " . (is_dir($script_dir . '/uploads/') ? 'TRUE' : 'FALSE') . "</p>";

// Check CodeIgniter upload library validation
// Simulate what CI does
function validate_upload_path($path) {
    if (!is_dir($path)) {
        return "Directory does not exist: " . $path;
    }
    
    if (!is_writable($path)) {
        return "Directory is not writable: " . $path;
    }
    
    // CI also checks for realpath
    $realpath = realpath($path);
    if ($realpath === false) {
        return "Cannot resolve real path: " . $path;
    }
    
    return "Valid path: " . $realpath;
}

echo "<h3>Path Validation Results:</h3>";
echo "<p>" . validate_upload_path('./uploads/') . "</p>";
echo "<p>" . validate_upload_path('uploads/') . "</p>";
echo "<p>" . validate_upload_path(__DIR__ . '/uploads/') . "</p>";

// List files to confirm
if (is_dir('./uploads/')) {
    $files = scandir('./uploads/');
    echo "<h3>Files in uploads (first 10):</h3>";
    $count = 0;
    foreach ($files as $file) {
        if ($file != '.' && $file != '..' && $count < 10) {
            echo "<p>- " . $file . "</p>";
            $count++;
        }
    }
}
?>
