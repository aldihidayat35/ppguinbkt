<?php
/**
 * Database Count Verification Tool
 * File: verify_import_count.php
 * 
 * Tool untuk memverifikasi jumlah data di database vs notifikasi import
 */

// Connect to database (simplified version)
try {
    $host = 'localhost';
    $username = 'root';
    $password = '';
    $database = 'uinbkt_smartppg';
    
    $pdo = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h1>🔍 Database Count Verification</h1>";
    
    // Count total prodi records
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM prodi");
    $total_count = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    echo "<div style='background: #e7f3ff; padding: 15px; border: 1px solid #b3d7ff; border-radius: 4px; margin: 15px 0;'>";
    echo "<h2>📊 Current Database Status</h2>";
    echo "<p><strong>Total Prodi Records:</strong> " . number_format($total_count) . "</p>";
    echo "</div>";
    
    // Get recent records by created_at
    $stmt = $pdo->query("
        SELECT 
            DATE(created_at) as import_date,
            COUNT(*) as count,
            MIN(created_at) as first_import,
            MAX(created_at) as last_import
        FROM prodi 
        WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAYS)
        GROUP BY DATE(created_at)
        ORDER BY import_date DESC
    ");
    
    $recent_imports = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h2>📅 Recent Import Activity (Last 7 Days)</h2>";
    
    if (empty($recent_imports)) {
        echo "<p>No recent imports found.</p>";
    } else {
        echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr style='background: #f8f9fa;'><th>Date</th><th>Records Count</th><th>First Import</th><th>Last Import</th></tr>";
        
        foreach ($recent_imports as $import) {
            echo "<tr>";
            echo "<td>{$import['import_date']}</td>";
            echo "<td style='text-align: right; font-weight: bold;'>" . number_format($import['count']) . "</td>";
            echo "<td>{$import['first_import']}</td>";
            echo "<td>{$import['last_import']}</td>";
            echo "</tr>";
        }
        
        echo "</table>";
    }
    
    // Check for potential issues
    echo "<h2>🔍 Potential Issues Analysis</h2>";
    
    // Check for duplicate kode_prodi
    $stmt = $pdo->query("
        SELECT kode_prodi, COUNT(*) as duplicate_count 
        FROM prodi 
        GROUP BY kode_prodi 
        HAVING COUNT(*) > 1 
        ORDER BY duplicate_count DESC 
        LIMIT 10
    ");
    
    $duplicates = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (!empty($duplicates)) {
        echo "<div style='background: #fff3cd; padding: 15px; border: 1px solid #ffeaa7; border-radius: 4px; margin: 15px 0;'>";
        echo "<h3>⚠️ Duplicate Kode Prodi Found</h3>";
        echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse;'>";
        echo "<tr><th>Kode Prodi</th><th>Duplicate Count</th></tr>";
        
        foreach ($duplicates as $dup) {
            echo "<tr>";
            echo "<td>{$dup['kode_prodi']}</td>";
            echo "<td style='color: red; font-weight: bold;'>{$dup['duplicate_count']}</td>";
            echo "</tr>";
        }
        
        echo "</table>";
        echo "<p><em>Duplicate records might explain the discrepancy between reported success count and actual database count.</em></p>";
        echo "</div>";
    }
    
    // Check for invalid kode_prodi
    $stmt = $pdo->query("
        SELECT COUNT(*) as invalid_count 
        FROM prodi 
        WHERE LENGTH(kode_prodi) > 20 
           OR kode_prodi LIKE '% %' 
           OR kode_prodi LIKE '%(%'
    ");
    
    $invalid_count = $stmt->fetch(PDO::FETCH_ASSOC)['invalid_count'];
    
    if ($invalid_count > 0) {
        echo "<div style='background: #f8d7da; padding: 15px; border: 1px solid #f5c6cb; border-radius: 4px; margin: 15px 0;'>";
        echo "<h3>❌ Invalid Kode Prodi Found</h3>";
        echo "<p><strong>Count:</strong> $invalid_count records with invalid kode_prodi</p>";
        echo "<p><em>These records might have been created before validation was implemented.</em></p>";
        echo "</div>";
    }
    
    // Transaction log analysis (if exists)
    $stmt = $pdo->query("SHOW TABLES LIKE 'import_log'");
    $log_table_exists = $stmt->rowCount() > 0;
    
    if (!$log_table_exists) {
        echo "<div style='background: #fff3cd; padding: 15px; border: 1px solid #ffeaa7; border-radius: 4px; margin: 15px 0;'>";
        echo "<h3>💡 Recommendation: Create Import Log Table</h3>";
        echo "<p>To better track import operations, consider creating an import_log table:</p>";
        echo "<pre style='background: #f8f9fa; padding: 10px; border-radius: 4px;'>";
        echo "CREATE TABLE import_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    import_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    file_name VARCHAR(255),
    total_rows INT,
    success_count INT,
    insert_count INT,
    update_count INT,
    error_count INT,
    skipped_count INT,
    import_mode VARCHAR(20),
    status VARCHAR(50),
    error_details TEXT
);";
        echo "</pre>";
        echo "</div>";
    }
    
    echo "<h2>🎯 Possible Explanations for Count Discrepancy</h2>";
    echo "<div style='background: #e7f3ff; padding: 15px; border: 1px solid #b3d7ff; border-radius: 4px;'>";
    echo "<ol>";
    echo "<li><strong>Update Operations Counted as Success:</strong> If using upsert mode, existing records being updated are counted as 'success' but don't increase the total count.</li>";
    echo "<li><strong>Duplicate Kode Prodi:</strong> Multiple attempts to insert the same kode_prodi might be counted but only one succeeds.</li>";
    echo "<li><strong>Transaction Rollbacks:</strong> Some transactions might have been rolled back due to errors after being initially counted.</li>";
    echo "<li><strong>Validation Failures:</strong> Records might pass initial validation but fail at database level.</li>";
    echo "<li><strong>Memory/Processing Limits:</strong> Large imports might hit PHP memory or time limits.</li>";
    echo "</ol>";
    echo "</div>";
    
    echo "<h2>🛠️ Recommended Actions</h2>";
    echo "<div style='background: #d4edda; padding: 15px; border: 1px solid #c3e6cb; border-radius: 4px;'>";
    echo "<ol>";
    echo "<li><strong>Check Application Logs:</strong> Look for PHP errors or database errors in the logs.</li>";
    echo "<li><strong>Review Import Process:</strong> The updated import logic should now provide more accurate counting.</li>";
    echo "<li><strong>Test with Small Dataset:</strong> Try importing a small, known dataset to verify the counting logic.</li>";
    echo "<li><strong>Monitor Next Import:</strong> The improved version should show separate insert/update counts.</li>";
    echo "</ol>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='background: #f8d7da; padding: 15px; border: 1px solid #f5c6cb; border-radius: 4px;'>";
    echo "<h2>❌ Database Connection Error</h2>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
    echo "<p>Please check your database configuration.</p>";
    echo "</div>";
}

echo "<hr>";
echo "<h3>🔗 Related Tools</h3>";
echo "<ul>";
echo "<li><a href='/admin/prodi'>View Prodi List</a> - See current data in the interface</li>";
echo "<li><a href='/admin/prodi/import'>Import Page</a> - Try import with improved counting</li>";
echo "<li><a href='debug_csv_import.php'>CSV Debug Tool</a> - Analyze CSV format issues</li>";
echo "</ul>";

?>
