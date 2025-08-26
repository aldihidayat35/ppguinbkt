<?php
// Debug upload path fix
define('BASEPATH', true);
require_once 'index.php';

echo "<h2>Debug Upload Path Fix</h2>";

// Test FCPATH constant
echo "<p><strong>FCPATH:</strong> " . (defined('FCPATH') ? FCPATH : 'FCPATH not defined') . "</p>";

if (defined('FCPATH')) {
    // Test photo upload path
    $photo_path = FCPATH . 'uploads/';
    echo "<p><strong>Photo upload path:</strong> " . $photo_path . "</p>";
    echo "<p>Photo path exists: " . (is_dir($photo_path) ? 'TRUE' : 'FALSE') . "</p>";
    echo "<p>Photo path writable: " . (is_writable($photo_path) ? 'TRUE' : 'FALSE') . "</p>";
    
    // Test document upload path
    $doc_path = FCPATH . 'uploads/documents/';
    echo "<p><strong>Document upload path:</strong> " . $doc_path . "</p>";
    echo "<p>Document path exists: " . (is_dir($doc_path) ? 'TRUE' : 'FALSE') . "</p>";
    echo "<p>Document path writable: " . (is_writable($doc_path) ? 'TRUE' : 'FALSE') . "</p>";
    
    // Test CodeIgniter upload library validation
    echo "<h3>CodeIgniter Upload Library Test:</h3>";
    
    // Simulate config array
    $config = [
        'upload_path'   => $photo_path,
        'allowed_types' => 'jpg|jpeg|png|gif|bmp|webp',
        'max_size'      => 10240
    ];
    
    echo "<p>Config upload_path: " . $config['upload_path'] . "</p>";
    echo "<p>Path validation: " . (is_dir($config['upload_path']) && is_writable($config['upload_path']) ? 'VALID' : 'INVALID') . "</p>";
}
?>
