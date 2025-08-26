<?php
/**
 * Test Import Counting Logic
 * File: test_import_counting.php
 * 
 * Test untuk memverifikasi akurasi counting pada import process
 */

echo "<h1>🧪 Test Import Counting Logic</h1>";

// Create test CSV data with known quantities
$test_scenarios = [
    'scenario_1' => [
        'name' => 'Mixed Insert/Update Scenario',
        'description' => '5 new records + 3 updates + 2 errors',
        'data' => [
            // New records (will be inserted)
            ['UIN Test 1', '001001', 'Program Studi A', 'S1', 'TEST001'],
            ['UIN Test 2', '001002', 'Program Studi B', 'S1', 'TEST002'],
            ['UIN Test 3', '001003', 'Program Studi C', 'S1', 'TEST003'],
            ['UIN Test 4', '001004', 'Program Studi D', 'S1', 'TEST004'],
            ['UIN Test 5', '001005', 'Program Studi E', 'S1', 'TEST005'],
            
            // Updates (assuming these kode_prodi already exist)
            ['UIN Updated 1', '001001', 'Program Studi A Updated', 'S1', 'TI001'],
            ['UIN Updated 2', '001002', 'Program Studi B Updated', 'S1', 'SI001'],
            ['UIN Updated 3', '001003', 'Program Studi C Updated', 'S1', 'PAI001'],
            
            // Errors (invalid data)
            ['', '001004', 'Program Studi Invalid', 'S1', 'TEST006'], // Empty kampus
            ['UIN Test 6', '001005', '', 'S1', 'TEST007'], // Empty program_studi
        ],
        'expected' => [
            'insert_count' => 5,
            'update_count' => 3,
            'error_count' => 2,
            'total_success' => 8
        ]
    ],
    
    'scenario_2' => [
        'name' => 'Insert Only Mode Test',
        'description' => '3 new records + 2 duplicates (skipped)',
        'data' => [
            ['UIN New 1', '002001', 'New Program A', 'S1', 'NEW001'],
            ['UIN New 2', '002002', 'New Program B', 'S1', 'NEW002'],
            ['UIN New 3', '002003', 'New Program C', 'S1', 'NEW003'],
            
            // These should be skipped if they exist
            ['UIN Existing 1', '002001', 'Existing Program Updated', 'S1', 'TI001'],
            ['UIN Existing 2', '002002', 'Existing Program Updated', 'S1', 'SI001'],
        ],
        'expected' => [
            'insert_count' => 3,
            'update_count' => 0,
            'skipped_count' => 2,
            'total_success' => 3
        ]
    ]
];

foreach ($test_scenarios as $scenario_id => $scenario) {
    echo "<h2>📋 {$scenario['name']}</h2>";
    echo "<p><em>{$scenario['description']}</em></p>";
    
    // Generate CSV content
    $csv_content = "Kampus,Kode PT,Program Studi,Jenjang,Kode Prodi\n";
    foreach ($scenario['data'] as $row) {
        $csv_content .= '"' . implode('","', $row) . "\"\n";
    }
    
    // Save test file
    $test_file = "test_counting_{$scenario_id}.csv";
    file_put_contents($test_file, $csv_content);
    
    echo "<h3>📄 Test Data</h3>";
    echo "<div style='background: #f8f9fa; padding: 10px; border: 1px solid #dee2e6; border-radius: 4px;'>";
    echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse; font-size: 12px;'>";
    echo "<tr style='background: #e9ecef;'><th>Kampus</th><th>Kode PT</th><th>Program Studi</th><th>Jenjang</th><th>Kode Prodi</th><th>Expected</th></tr>";
    
    foreach ($scenario['data'] as $index => $row) {
        $expected_result = '';
        if (empty($row[0]) || empty($row[2])) {
            $expected_result = '<span style="color: red;">ERROR</span>';
        } elseif (in_array($row[4], ['TI001', 'SI001', 'PAI001'])) {
            $expected_result = '<span style="color: orange;">UPDATE/SKIP</span>';
        } else {
            $expected_result = '<span style="color: green;">INSERT</span>';
        }
        
        echo "<tr>";
        foreach ($row as $cell) {
            $cellStyle = empty($cell) ? 'background: #f8d7da;' : '';
            echo "<td style='{$cellStyle}'>" . htmlspecialchars($cell) . "</td>";
        }
        echo "<td>{$expected_result}</td>";
        echo "</tr>";
    }
    
    echo "</table>";
    echo "</div>";
    
    echo "<h3>🎯 Expected Results</h3>";
    echo "<div style='background: #e7f3ff; padding: 10px; border: 1px solid #b3d7ff; border-radius: 4px;'>";
    echo "<ul>";
    foreach ($scenario['expected'] as $key => $value) {
        echo "<li><strong>" . ucwords(str_replace('_', ' ', $key)) . ":</strong> {$value}</li>";
    }
    echo "</ul>";
    echo "</div>";
    
    echo "<h3>🔧 Testing Instructions</h3>";
    echo "<div style='background: #fff3cd; padding: 10px; border: 1px solid #ffeaa7; border-radius: 4px;'>";
    echo "<ol>";
    echo "<li>Download the test file: <a href='{$test_file}' download><strong>{$test_file}</strong></a></li>";
    echo "<li>Go to <a href='/admin/prodi/import' target='_blank'>Import Page</a></li>";
    echo "<li>Upload the test file</li>";
    echo "<li>Select the appropriate mode:</li>";
    echo "<ul>";
    echo "<li><strong>Scenario 1:</strong> Use 'Insert/Update (Upsert)' mode</li>";
    echo "<li><strong>Scenario 2:</strong> Use 'Insert Only' mode</li>";
    echo "</ul>";
    echo "<li>Compare the results with expected values above</li>";
    echo "</ol>";
    echo "</div>";
    
    echo "<hr>";
}

echo "<h2>💡 How to Verify the Fix</h2>";
echo "<div style='background: #d4edda; padding: 15px; border: 1px solid #c3e6cb; border-radius: 4px;'>";
echo "<h3>Before Testing:</h3>";
echo "<ol>";
echo "<li>Note current total prodi count: <a href='/admin/prodi' target='_blank'>Check Current Count</a></li>";
echo "<li>Use <a href='verify_import_count.php' target='_blank'>Database Verification Tool</a></li>";
echo "</ol>";

echo "<h3>After Testing:</h3>";
echo "<ol>";
echo "<li>Check if the flash message shows separate Insert/Update counts</li>";
echo "<li>Verify the actual database count matches the reported counts</li>";
echo "<li>Expected message format:</li>";
echo "</ol>";
echo "<pre style='background: #f8f9fa; padding: 10px; border-radius: 4px;'>";
echo "Import berhasil! Insert: 5 data, Update: 3 data (Diproses: 8 dari 10 baris), Error: 2 data. 
Detail error: Baris 9: Ada field yang kosong; Baris 10: Ada field yang kosong. 
(Mode: Insert/Update - Data duplicate di-update)";
echo "</pre>";
echo "</div>";

echo "<h2>🔍 Root Cause Analysis</h2>";
echo "<div style='background: #f8d7da; padding: 15px; border: 1px solid #f5c6cb; border-radius: 4px;'>";
echo "<h3>Why the Count Was Wrong Before:</h3>";
echo "<ul>";
echo "<li><strong>Update operations counted as new inserts:</strong> When updating existing records, the counter was incremented as if they were new records</li>";
echo "<li><strong>No distinction between insert/update:</strong> Both operations used the same success counter</li>";
echo "<li><strong>Database transactions:</strong> Some operations might succeed in counting but fail at database level</li>";
echo "<li><strong>Memory/processing limits:</strong> Large files might hit PHP limits during processing</li>";
echo "</ul>";

echo "<h3>How the Fix Works:</h3>";
echo "<ul>";
echo "<li><strong>Separate counters:</strong> \$insert_count, \$update_count, \$actual_processed</li>";
echo "<li><strong>Detailed tracking:</strong> Each operation result is properly categorized</li>";
echo "<li><strong>Better error handling:</strong> Failed operations are caught and counted accurately</li>";
echo "<li><strong>Comprehensive reporting:</strong> Flash message shows breakdown of all operations</li>";
echo "</ul>";
echo "</div>";

echo "<hr>";
echo "<h3>🔗 Related Tools</h3>";
echo "<ul>";
echo "<li><a href='/admin/prodi'>Current Prodi List</a></li>";
echo "<li><a href='/admin/prodi/import'>Import Page (Fixed Version)</a></li>";
echo "<li><a href='verify_import_count.php'>Database Count Verification</a></li>";
echo "<li><a href='debug_csv_import.php'>CSV Format Debug Tool</a></li>";
echo "</ul>";

?>
