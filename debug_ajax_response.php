<?php
// Debug script untuk test AJAX response
define('BASEPATH', TRUE);
require_once 'application/config/database.php';

// Connect to database
$connection = new mysqli($db['default']['hostname'], $db['default']['username'], $db['default']['password'], $db['default']['database']);

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

echo "<h3>Debug AJAX Response - Update Status Massal</h3>";

// Simulate the controller logic
$status_baru = 'Proses Penilaian'; // Test status
$catatan = 'Test update via debug';
$validator = 'Debug Admin';

// Get active configuration
$config_query = "
    SELECT bc.*, ta.label as tahun_ajar_label, b.nama_batch 
    FROM batch_config bc
    LEFT JOIN tahun_ajar ta ON bc.tahun_ajar_id = ta.id
    LEFT JOIN batch b ON bc.batch_id = b.id
    WHERE bc.is_active = 1
";

$config_result = $connection->query($config_query);

if ($config_result && $config_result->num_rows > 0) {
    $active_config = $config_result->fetch_assoc();
    
    echo "<h4>✅ Active Configuration Found:</h4>";
    echo "<pre>";
    print_r($active_config);
    echo "</pre>";
    
    // Test the update query (without actually updating)
    $status_lama = ['menunggu validasi', 'data ditolak', 'belum mendaftar'];
    $status_in = "'" . implode("','", $status_lama) . "'";
    
    // Count affected records first
    $count_query = "
        SELECT COUNT(*) as total 
        FROM mahasiswa 
        WHERE status IN ($status_in)
        AND tahun_ajar_id = {$active_config['tahun_ajar_id']}
        AND batch_id = {$active_config['batch_id']}
    ";
    
    $count_result = $connection->query($count_query);
    $affected_count = $count_result->fetch_assoc()['total'];
    
    echo "<h4>📊 Records that would be affected: $affected_count</h4>";
    
    // Show the exact query that would be executed
    echo "<h4>🔍 Query that would be executed:</h4>";
    echo "<pre style='background:#f4f4f4; padding:10px; border-radius:5px;'>";
    echo "UPDATE mahasiswa SET \n";
    echo "  status = '$status_baru',\n";
    echo "  catatan = '$catatan',\n";
    echo "  validator = '$validator'\n";
    echo "WHERE status IN ($status_in)\n";
    echo "  AND tahun_ajar_id = {$active_config['tahun_ajar_id']}\n";
    echo "  AND batch_id = {$active_config['batch_id']};";
    echo "</pre>";
    
    // Test the response format
    echo "<h4>🧪 Expected JSON Response:</h4>";
    $message = "Berhasil memperbarui status $affected_count mahasiswa pada {$active_config['tahun_ajar_label']} - {$active_config['nama_batch']}.";
    
    $success_response = [
        'success' => true,
        'message' => $message,
        'affected_count' => $affected_count,
        'validator' => $validator
    ];
    
    echo "<pre style='background:#e8f5e8; padding:10px; border-radius:5px;'>";
    echo json_encode($success_response, JSON_PRETTY_PRINT);
    echo "</pre>";
    
} else {
    echo "<h4>❌ No active configuration found</h4>";
    
    $error_response = [
        'success' => false,
        'message' => 'Tidak ada konfigurasi tahun ajar dan batch yang aktif. Hubungi admin untuk mengaktifkan konfigurasi terlebih dahulu.'
    ];
    
    echo "<pre style='background:#f8d7da; padding:10px; border-radius:5px;'>";
    echo json_encode($error_response, JSON_PRETTY_PRINT);
    echo "</pre>";
}

// Test actual AJAX call
echo "<h4>🔧 Test AJAX Call:</h4>";
echo "<div style='background:#d1ecf1; padding:10px; border-radius:5px;'>";
echo "<button onclick='testAjax()' class='btn btn-primary'>Test AJAX Update Status</button>";
echo "<div id='ajax-result' style='margin-top:10px;'></div>";
echo "</div>";

$connection->close();
?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function testAjax() {
    $('#ajax-result').html('<div style="color:blue;">🔄 Testing AJAX call...</div>');
    
    $.ajax({
        url: "mahasiswa/update_status_massal",
        type: "POST",
        data: {
            status: "Proses Penilaian"
        },
        dataType: "json",
        success: function(response) {
            $('#ajax-result').html(`
                <div style="background:#e8f5e8; padding:10px; border-radius:5px; margin-top:10px;">
                    <strong>✅ AJAX Success Response:</strong><br>
                    <pre>${JSON.stringify(response, null, 2)}</pre>
                </div>
            `);
        },
        error: function(xhr, status, error) {
            $('#ajax-result').html(`
                <div style="background:#f8d7da; padding:10px; border-radius:5px; margin-top:10px;">
                    <strong>❌ AJAX Error:</strong><br>
                    <strong>Status:</strong> ${status}<br>
                    <strong>Error:</strong> ${error}<br>
                    <strong>Response:</strong> ${xhr.responseText}<br>
                    <strong>Status Code:</strong> ${xhr.status}
                </div>
            `);
        }
    });
}
</script>

<style>
.btn {
    background: #007bff;
    color: white;
    padding: 8px 16px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}
</style>
