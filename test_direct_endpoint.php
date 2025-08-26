<?php
// Direct test untuk endpoint update_status_massal
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Simulate POST request to the actual endpoint
    $postData = json_encode(['status' => $_POST['status'] ?? 'Proses Penilaian']);
    
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => 'http://localhost:8000/index.php/mahasiswa/update_status_massal',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query(['status' => $_POST['status'] ?? 'Proses Penilaian']),
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/x-www-form-urlencoded',
            'X-Requested-With: XMLHttpRequest'
        ],
    ]);
    
    $response = curl_exec($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    $error = curl_error($curl);
    curl_close($curl);
    
    echo "<h3>🧪 Direct Endpoint Test Result</h3>";
    echo "<div style='background:#f4f4f4; padding:10px; border-radius:5px; margin:10px 0;'>";
    echo "<strong>HTTP Status Code:</strong> $httpCode<br>";
    echo "<strong>CURL Error:</strong> " . ($error ?: 'None') . "<br>";
    echo "<strong>Raw Response:</strong><br>";
    echo "<pre style='background:white; padding:10px; border:1px solid #ccc;'>$response</pre>";
    echo "</div>";
    
    // Try to decode JSON
    $decoded = json_decode($response, true);
    if ($decoded) {
        echo "<div style='background:#e8f5e8; padding:10px; border-radius:5px; margin:10px 0;'>";
        echo "<strong>✅ Valid JSON Response:</strong><br>";
        echo "<pre>" . json_encode($decoded, JSON_PRETTY_PRINT) . "</pre>";
        echo "</div>";
    } else {
        echo "<div style='background:#f8d7da; padding:10px; border-radius:5px; margin:10px 0;'>";
        echo "<strong>❌ Invalid JSON Response</strong><br>";
        echo "Response is not valid JSON. This might be the cause of the AJAX error.";
        echo "</div>";
    }
    
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Direct Endpoint Test</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; max-width: 800px; }
        .btn { padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; }
        select { padding: 8px; margin: 10px 0; width: 200px; }
    </style>
</head>
<body>
    <h2>🔧 Direct Endpoint Test</h2>
    <p>Test langsung endpoint <code>/mahasiswa/update_status_massal</code> untuk melihat response mentah.</p>
    
    <form method="POST">
        <label for="status">Pilih Status:</label><br>
        <select name="status" id="status" required>
            <option value="">-- Pilih Status --</option>
            <option value="menunggu validasi">Menunggu Validasi</option>
            <option value="Proses Penilaian">Proses Penilaian</option>
            <option value="data ditolak">Data Ditolak</option>
            <option value="Belum Mendaftar">Sudah Divalidasi</option>
        </select><br>
        
        <button type="submit" class="btn">Test Endpoint</button>
    </form>
    
    <div style="background:#d1ecf1; padding:10px; border-radius:5px; margin-top:20px;">
        <strong>💡 What this test does:</strong><br>
        1. Mengirim POST request langsung ke endpoint<br>
        2. Menampilkan HTTP status code<br>
        3. Menampilkan raw response dari server<br>
        4. Mengecek apakah response adalah valid JSON<br>
        5. Mengidentifikasi penyebab error AJAX
    </div>
</body>
</html>
