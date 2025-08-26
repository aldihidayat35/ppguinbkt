<?php
/**
 * Test Script untuk API Prodi Enhanced
 * File: test_prodi_api.php
 */

// Include CodeIgniter bootstrap
require_once(dirname(__FILE__) . '/index.php');

// Test data
echo "<h2>Test API Prodi Enhanced</h2>";

// Test 1: Get all prodi untuk dropdown
echo "<h3>1. Test Get All Prodi Dropdown</h3>";
try {
    $CI =& get_instance();
    $CI->load->model('Prodi_model');
    
    $prodi_list = $CI->Prodi_model->get_all_prodi_for_dropdown();
    
    echo "<p><strong>Status:</strong> ✅ SUCCESS</p>";
    echo "<p><strong>Count:</strong> " . count($prodi_list) . " records</p>";
    
    if (!empty($prodi_list)) {
        echo "<p><strong>Sample Data (first 3):</strong></p>";
        echo "<pre>";
        for ($i = 0; $i < min(3, count($prodi_list)); $i++) {
            echo "ID: " . $prodi_list[$i]->id . " | ";
            echo "Kode: " . $prodi_list[$i]->kode_prodi . " | ";
            echo "Program: " . $prodi_list[$i]->program_studi . " | ";
            echo "Kampus: " . $prodi_list[$i]->kampus . "\n";
        }
        echo "</pre>";
    }
} catch (Exception $e) {
    echo "<p><strong>Status:</strong> ❌ ERROR</p>";
    echo "<p><strong>Error:</strong> " . $e->getMessage() . "</p>";
}

// Test 2: Get prodi by ID
echo "<h3>2. Test Get Prodi By ID</h3>";
try {
    if (!empty($prodi_list)) {
        $test_id = $prodi_list[0]->id;
        $prodi_detail = $CI->Prodi_model->get_by_id($test_id);
        
        if ($prodi_detail) {
            echo "<p><strong>Status:</strong> ✅ SUCCESS</p>";
            echo "<p><strong>Test ID:</strong> " . $test_id . "</p>";
            echo "<p><strong>Detail:</strong></p>";
            echo "<pre>";
            echo "ID: " . $prodi_detail->id . "\n";
            echo "Kode Prodi: " . $prodi_detail->kode_prodi . "\n";
            echo "Program Studi: " . $prodi_detail->program_studi . "\n";
            echo "Kampus: " . $prodi_detail->kampus . "\n";
            echo "Jenjang: " . $prodi_detail->jenjang . "\n";
            echo "Kode PT: " . (isset($prodi_detail->kode_pt) ? $prodi_detail->kode_pt : 'N/A') . "\n";
            echo "Kode PS: " . (isset($prodi_detail->kode_ps) ? $prodi_detail->kode_ps : 'N/A') . "\n";
            echo "</pre>";
        } else {
            echo "<p><strong>Status:</strong> ❌ NOT FOUND</p>";
        }
    } else {
        echo "<p><strong>Status:</strong> ⚠️ SKIP (No data available)</p>";
    }
} catch (Exception $e) {
    echo "<p><strong>Status:</strong> ❌ ERROR</p>";
    echo "<p><strong>Error:</strong> " . $e->getMessage() . "</p>";
}

// Test 3: Search prodi
echo "<h3>3. Test Search Prodi</h3>";
try {
    $search_results = $CI->Prodi_model->search_prodi('teknik');
    
    echo "<p><strong>Status:</strong> ✅ SUCCESS</p>";
    echo "<p><strong>Search Keyword:</strong> 'teknik'</p>";
    echo "<p><strong>Results Count:</strong> " . count($search_results) . "</p>";
    
    if (!empty($search_results)) {
        echo "<p><strong>Sample Results (max 3):</strong></p>";
        echo "<pre>";
        for ($i = 0; $i < min(3, count($search_results)); $i++) {
            echo "Kode: " . $search_results[$i]->kode_prodi . " | ";
            echo "Program: " . $search_results[$i]->program_studi . " | ";
            echo "Kampus: " . $search_results[$i]->kampus . "\n";
        }
        echo "</pre>";
    }
} catch (Exception $e) {
    echo "<p><strong>Status:</strong> ❌ ERROR</p>";
    echo "<p><strong>Error:</strong> " . $e->getMessage() . "</p>";
}

// Test 4: API Endpoint Test (simulation)
echo "<h3>4. API Endpoint URLs</h3>";
echo "<p>API endpoints yang tersedia:</p>";
echo "<ul>";
echo "<li><code>GET " . base_url('api/prodi/get_by_id/1') . "</code></li>";
echo "<li><code>POST " . base_url('api/prodi/search') . "</code></li>";
echo "<li><code>GET " . base_url('api/prodi/get_all') . "</code></li>";
echo "</ul>";

echo "<h3>5. JavaScript Integration Test</h3>";
echo "<p>Test halaman lapor diri:</p>";
echo "<a href='" . site_url('lapor-diri') . "' target='_blank' class='btn btn-primary'>Test Lapor Diri Form</a>";

// Test 5: Database schema check
echo "<h3>6. Database Schema Check</h3>";
try {
    $fields = $CI->db->field_data('prodi');
    echo "<p><strong>Status:</strong> ✅ SUCCESS</p>";
    echo "<p><strong>Table:</strong> prodi</p>";
    echo "<p><strong>Fields:</strong></p>";
    echo "<ul>";
    foreach ($fields as $field) {
        echo "<li><strong>" . $field->name . "</strong> (" . $field->type . ")</li>";
    }
    echo "</ul>";
} catch (Exception $e) {
    echo "<p><strong>Status:</strong> ❌ ERROR</p>";
    echo "<p><strong>Error:</strong> " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><em>Test completed at: " . date('Y-m-d H:i:s') . "</em></p>";
?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; }
h2 { color: #333; border-bottom: 2px solid #007bff; padding-bottom: 5px; }
h3 { color: #555; margin-top: 25px; }
pre { background: #f8f9fa; padding: 10px; border-radius: 5px; overflow-x: auto; }
.btn { padding: 8px 16px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; }
.btn:hover { background: #0056b3; }
</style>
