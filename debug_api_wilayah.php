<?php
// Debug script untuk test API wilayah

require_once 'application/config/database.php';
require_once 'system/core/Common.php';
require_once 'application/config/config.php';

// Setup database connection
$conn = new mysqli(
    $db['default']['hostname'],
    $db['default']['username'],
    $db['default']['password'],
    $db['default']['database']
);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h2>Debug API Wilayah</h2>";

// Test direct API call
echo "<h3>1. Test Direct Database Query</h3>";

$test_id = '3171010'; // Sample ID Kecamatan Jakarta
$stmt = $conn->prepare("SELECT kecamatan, kabupaten, provinsi, id_kecamatan FROM wilayah WHERE id_kecamatan = ?");
$stmt->bind_param("s", $test_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $row = $result->fetch_assoc()) {
    echo "<div style='background: #d4edda; padding: 10px; border: 1px solid #c3e6cb; border-radius: 5px;'>";
    echo "<strong>✅ Database Query SUCCESS</strong><br>";
    echo "ID Kecamatan: " . $row['id_kecamatan'] . "<br>";
    echo "Kecamatan: " . $row['kecamatan'] . "<br>";
    echo "Kabupaten: " . $row['kabupaten'] . "<br>";
    echo "Provinsi: " . $row['provinsi'] . "<br>";
    echo "Formatted: " . $row['kecamatan'] . ', ' . $row['kabupaten'] . ', ' . $row['provinsi'];
    echo "</div>";
} else {
    echo "<div style='background: #f8d7da; padding: 10px; border: 1px solid #f5c6cb; border-radius: 5px;'>";
    echo "❌ Database Query FAILED for ID: $test_id";
    echo "</div>";
}

// Test .htaccess and URL rewriting
echo "<h3>2. Test URL Rewriting</h3>";
$api_url = 'api/wilayah/get_by_kode_kecamatan';
echo "<p>Testing URL: <code>$api_url</code></p>";

// Check if the URL is accessible
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $config['base_url'] . $api_url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(['id_kecamatan' => $test_id]));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'X-Requested-With: XMLHttpRequest',
    'Content-Type: application/x-www-form-urlencoded'
]);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "<div style='background: #f8f9fa; padding: 10px; border: 1px solid #dee2e6; border-radius: 5px;'>";
echo "<strong>API Test Result:</strong><br>";
echo "HTTP Code: $http_code<br>";
echo "Response: <pre>" . htmlspecialchars($response) . "</pre>";
echo "</div>";

// Test various URLs
echo "<h3>3. Test Different URL Formats</h3>";

$test_urls = [
    'api/wilayah/get_by_kode_kecamatan',
    'api/wilayah/get-by-kode',
    'wilayah/get_by_kode_kecamatan',
    'index.php/wilayah/get_by_kode_kecamatan',
    'index.php/api/wilayah/get_by_kode_kecamatan'
];

foreach($test_urls as $url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $config['base_url'] . $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(['id_kecamatan' => $test_id]));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['X-Requested-With: XMLHttpRequest']);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    $status_color = ($http_code == 200) ? '#d4edda' : '#f8d7da';
    $status_border = ($http_code == 200) ? '#c3e6cb' : '#f5c6cb';
    
    echo "<div style='background: $status_color; padding: 8px; border: 1px solid $status_border; border-radius: 3px; margin: 5px 0;'>";
    echo "<strong>$url</strong> → HTTP $http_code";
    if ($http_code == 200) {
        $json = json_decode($response, true);
        if ($json && isset($json['success'])) {
            echo " → " . ($json['success'] ? '✅ SUCCESS' : '❌ FAILED: ' . $json['message']);
        } else {
            echo " → ⚠️ Response not JSON";
        }
    }
    echo "</div>";
}

echo "<h3>4. JavaScript Test</h3>";
?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Simulate base_url
var base_url = '<?= $config['base_url'] ?>';

function testAjaxCall() {
    const resultDiv = document.getElementById('ajax-result');
    resultDiv.innerHTML = '<div style="background: #fff3cd; padding: 10px;">Testing AJAX call...</div>';
    
    $.ajax({
        url: base_url + 'api/wilayah/get_by_kode_kecamatan',
        type: 'POST',
        data: { id_kecamatan: '<?= $test_id ?>' },
        dataType: 'json',
        timeout: 10000,
        beforeSend: function(xhr) {
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        },
        success: function(response) {
            let html = '<div style="background: #d4edda; padding: 10px; border: 1px solid #c3e6cb; border-radius: 5px;">';
            html += '<strong>✅ AJAX SUCCESS</strong><br>';
            html += 'Response: <pre>' + JSON.stringify(response, null, 2) + '</pre>';
            html += '</div>';
            resultDiv.innerHTML = html;
        },
        error: function(xhr, status, error) {
            let html = '<div style="background: #f8d7da; padding: 10px; border: 1px solid #f5c6cb; border-radius: 5px;">';
            html += '<strong>❌ AJAX ERROR</strong><br>';
            html += 'Status: ' + status + '<br>';
            html += 'Error: ' + error + '<br>';
            html += 'HTTP Code: ' + xhr.status + '<br>';
            html += 'Response: <pre>' + xhr.responseText + '</pre>';
            html += '</div>';
            resultDiv.innerHTML = html;
        }
    });
}
</script>

<button onclick="testAjaxCall()" style="background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;">
    Test AJAX Call
</button>

<div id="ajax-result" style="margin-top: 10px;"></div>

<?php
$conn->close();

echo "<hr>";
echo "<h3>Debugging Instructions:</h3>";
echo "<ol>";
echo "<li>Jalankan file ini untuk test semua komponen</li>";
echo "<li>Lihat mana yang error dan mana yang berhasil</li>";
echo "<li>Klik 'Test AJAX Call' untuk simulate JavaScript call</li>";
echo "<li>Check browser console untuk error JavaScript</li>";
echo "<li>Pastikan base_url di browser sama dengan yang di config</li>";
echo "</ol>";

echo "<h3>Common Issues & Solutions:</h3>";
echo "<ul>";
echo "<li><strong>404 Error:</strong> Check .htaccess dan routes.php</li>";
echo "<li><strong>500 Error:</strong> Check PHP error log</li>";
echo "<li><strong>CORS Error:</strong> Check server headers</li>";
echo "<li><strong>Timeout:</strong> Check database connection</li>";
echo "<li><strong>JSON Parse Error:</strong> Check controller output</li>";
echo "</ul>";
?>
