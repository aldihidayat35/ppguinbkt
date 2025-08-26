<?php
/**
 * Check System Limits
 * File: check_system_limits.php
 * 
 * Tool untuk mengecek berbagai limits yang mempengaruhi import
 */

echo "<h1>🔧 System Limits Check</h1>";

// PHP Configuration
echo "<h2>📋 PHP Configuration</h2>";
echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse; width: 100%;'>";
echo "<tr style='background: #f8f9fa;'><th>Setting</th><th>Current Value</th><th>Recommended</th><th>Status</th></tr>";

$php_settings = [
    'max_execution_time' => ['recommended' => '300', 'unit' => 'seconds'],
    'memory_limit' => ['recommended' => '512M', 'unit' => ''],
    'post_max_size' => ['recommended' => '100M', 'unit' => ''],
    'upload_max_filesize' => ['recommended' => '100M', 'unit' => ''],
    'max_input_vars' => ['recommended' => '5000', 'unit' => ''],
    'max_input_time' => ['recommended' => '300', 'unit' => 'seconds'],
];

foreach ($php_settings as $setting => $info) {
    $current = ini_get($setting);
    $recommended = $info['recommended'];
    
    // Convert to bytes for comparison if needed
    $current_bytes = $current;
    $recommended_bytes = $recommended;
    
    if (strpos($current, 'M') !== false) {
        $current_bytes = (int)$current * 1024 * 1024;
    } elseif (strpos($current, 'K') !== false) {
        $current_bytes = (int)$current * 1024;
    }
    
    if (strpos($recommended, 'M') !== false) {
        $recommended_bytes = (int)$recommended * 1024 * 1024;
    } elseif (strpos($recommended, 'K') !== false) {
        $recommended_bytes = (int)$recommended * 1024;
    }
    
    $status = '';
    if ($setting === 'memory_limit' || $setting === 'post_max_size' || $setting === 'upload_max_filesize') {
        $status = ($current_bytes >= $recommended_bytes) ? 
            '<span style="color: green;">✅ OK</span>' : 
            '<span style="color: red;">❌ Too Low</span>';
    } else {
        $status = ((int)$current >= (int)$recommended) ? 
            '<span style="color: green;">✅ OK</span>' : 
            '<span style="color: red;">❌ Too Low</span>';
    }
    
    echo "<tr>";
    echo "<td><strong>{$setting}</strong></td>";
    echo "<td>{$current} {$info['unit']}</td>";
    echo "<td>{$recommended} {$info['unit']}</td>";
    echo "<td>{$status}</td>";
    echo "</tr>";
}

echo "</table>";

// Database Connection & Limits
echo "<h2>🗄️ MySQL Configuration</h2>";

try {
    $host = 'localhost';
    $username = 'root';
    $password = '';
    $database = 'uinbkt_smartppg';
    
    $pdo = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $mysql_settings = [
        'max_allowed_packet',
        'innodb_buffer_pool_size',
        'wait_timeout',
        'interactive_timeout',
        'max_connections',
        'innodb_lock_wait_timeout',
        'bulk_insert_buffer_size'
    ];
    
    echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr style='background: #f8f9fa;'><th>Variable</th><th>Value</th><th>Description</th></tr>";
    
    foreach ($mysql_settings as $setting) {
        $stmt = $pdo->query("SHOW VARIABLES LIKE '{$setting}'");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $description = '';
        switch ($setting) {
            case 'max_allowed_packet':
                $description = 'Maximum packet size (affects large inserts)';
                break;
            case 'innodb_buffer_pool_size':
                $description = 'InnoDB buffer pool size (affects performance)';
                break;
            case 'wait_timeout':
                $description = 'Connection timeout for non-interactive connections';
                break;
            case 'interactive_timeout':
                $description = 'Connection timeout for interactive connections';
                break;
            case 'max_connections':
                $description = 'Maximum concurrent connections';
                break;
            case 'innodb_lock_wait_timeout':
                $description = 'InnoDB lock wait timeout';
                break;
            case 'bulk_insert_buffer_size':
                $description = 'Buffer size for bulk inserts';
                break;
        }
        
        if ($result) {
            echo "<tr>";
            echo "<td><strong>{$result['Variable_name']}</strong></td>";
            echo "<td>{$result['Value']}</td>";
            echo "<td><em>{$description}</em></td>";
            echo "</tr>";
        }
    }
    
    echo "</table>";
    
    // Check current database status
    echo "<h2>📊 Current Database Status</h2>";
    
    // Table sizes
    $stmt = $pdo->query("
        SELECT 
            table_name,
            table_rows,
            ROUND(((data_length + index_length) / 1024 / 1024), 2) AS 'Size_MB'
        FROM information_schema.tables 
        WHERE table_schema = '{$database}' 
        AND table_name = 'prodi'
    ");
    
    $table_info = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($table_info) {
        echo "<div style='background: #e7f3ff; padding: 15px; border: 1px solid #b3d7ff; border-radius: 4px;'>";
        echo "<h3>📋 Prodi Table Info</h3>";
        echo "<ul>";
        echo "<li><strong>Rows:</strong> " . number_format($table_info['table_rows']) . "</li>";
        echo "<li><strong>Size:</strong> {$table_info['Size_MB']} MB</li>";
        echo "</ul>";
        echo "</div>";
    }
    
    // Check for recent errors
    $stmt = $pdo->query("SHOW GLOBAL STATUS LIKE 'Aborted_%'");
    $aborted_stats = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (!empty($aborted_stats)) {
        echo "<h3>⚠️ Connection Issues</h3>";
        echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse;'>";
        echo "<tr><th>Metric</th><th>Value</th></tr>";
        foreach ($aborted_stats as $stat) {
            echo "<tr><td>{$stat['Variable_name']}</td><td>{$stat['Value']}</td></tr>";
        }
        echo "</table>";
    }
    
} catch (Exception $e) {
    echo "<div style='background: #f8d7da; padding: 15px; border: 1px solid #f5c6cb; border-radius: 4px;'>";
    echo "<h3>❌ Database Connection Error</h3>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
    echo "</div>";
}

// Server Environment
echo "<h2>🖥️ Server Environment</h2>";
echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse; width: 100%;'>";
echo "<tr style='background: #f8f9fa;'><th>Info</th><th>Value</th></tr>";

$server_info = [
    'PHP Version' => phpversion(),
    'Server Software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
    'Operating System' => php_uname(),
    'Memory Usage' => memory_get_usage(true) . ' bytes (' . round(memory_get_usage(true)/1024/1024, 2) . ' MB)',
    'Peak Memory' => memory_get_peak_usage(true) . ' bytes (' . round(memory_get_peak_usage(true)/1024/1024, 2) . ' MB)',
];

foreach ($server_info as $key => $value) {
    echo "<tr><td><strong>{$key}</strong></td><td>{$value}</td></tr>";
}

echo "</table>";

// Recommendations
echo "<h2>💡 Recommendations for Large Imports</h2>";
echo "<div style='background: #d4edda; padding: 15px; border: 1px solid #c3e6cb; border-radius: 4px;'>";
echo "<h3>🚀 Optimizations for Import Performance:</h3>";
echo "<ol>";
echo "<li><strong>Increase PHP Limits:</strong>";
echo "<pre>memory_limit = 1024M
max_execution_time = 600
post_max_size = 200M
upload_max_filesize = 200M</pre>";
echo "</li>";

echo "<li><strong>Optimize MySQL:</strong>";
echo "<pre>max_allowed_packet = 64M
innodb_buffer_pool_size = 256M
bulk_insert_buffer_size = 64M</pre>";
echo "</li>";

echo "<li><strong>Use Batch Processing:</strong>";
echo "<ul>";
echo "<li>Process CSV in chunks (e.g., 1000 rows per batch)</li>";
echo "<li>Use transactions for better rollback control</li>";
echo "<li>Add progress tracking</li>";
echo "</ul>";
echo "</li>";

echo "<li><strong>Alternative Import Methods:</strong>";
echo "<ul>";
echo "<li>Use MySQL LOAD DATA INFILE for very large datasets</li>";
echo "<li>Split large files into smaller chunks</li>";
echo "<li>Use background processing with queues</li>";
echo "</ul>";
echo "</li>";
echo "</ol>";
echo "</div>";

// Quick Fix for Current Issue
echo "<h2>🔧 Quick Fix for Current Import Issue</h2>";
echo "<div style='background: #fff3cd; padding: 15px; border: 1px solid #ffeaa7; border-radius: 4px;'>";
echo "<h3>If Import is Hitting Limits:</h3>";
echo "<ol>";
echo "<li><strong>Split the CSV file</strong> into smaller chunks (e.g., 5000 rows each)</li>";
echo "<li><strong>Use XAMPP Control Panel</strong> to increase PHP limits temporarily</li>";
echo "<li><strong>Monitor with</strong> <a href='verify_import_count.php'>Database Verification Tool</a></li>";
echo "<li><strong>Use the improved import logic</strong> that tracks insert vs update separately</li>";
echo "</ol>";

echo "<h3>For Your Specific Case (42K rows):</h3>";
echo "<p>The discrepancy likely isn't due to hard limits, but rather the counting logic treating updates as inserts. The fixes implemented should resolve this in future imports.</p>";
echo "</div>";

echo "<hr>";
echo "<h3>🔗 Related Tools</h3>";
echo "<ul>";
echo "<li><a href='verify_import_count.php'>Database Count Verification</a></li>";
echo "<li><a href='test_import_counting.php'>Import Counting Test</a></li>";
echo "<li><a href='/admin/prodi/import'>Import Page (Fixed Version)</a></li>";
echo "</ul>";

?>
