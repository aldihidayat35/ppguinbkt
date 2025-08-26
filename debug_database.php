<?php
// Debug script to check database and recent submissions
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include CodeIgniter framework
$system_path = 'system';
$application_folder = 'application';

// Path to the CI front controller
define('BASEPATH', realpath(dirname(__FILE__)).'/'.$system_path.'/');
define('APPPATH', $application_folder.'/');

// Load CodeIgniter manually
require_once BASEPATH.'core/CodeIgniter.php';

// Or simpler approach - direct database connection
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'uinbkt_smartppg';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>Database Connection: SUCCESS</h2>";
    
    // Check recent mahasiswa entries
    echo "<h3>Recent Mahasiswa Entries (Last 5)</h3>";
    $stmt = $pdo->query("SELECT id, nik, nama, prodi_s1, nama_kampus, kode_prodi, kode_pt, kode_ps FROM mahasiswa ORDER BY id DESC LIMIT 5");
    
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>ID</th><th>NIK</th><th>Nama</th><th>Prodi S1</th><th>Nama Kampus</th><th>Kode Prodi</th><th>Kode PT</th><th>Kode PS</th></tr>";
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['id']) . "</td>";
        echo "<td>" . htmlspecialchars($row['nik']) . "</td>";
        echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
        echo "<td>" . htmlspecialchars($row['prodi_s1']) . "</td>";
        echo "<td>" . htmlspecialchars($row['nama_kampus']) . "</td>";
        echo "<td>" . htmlspecialchars($row['kode_prodi']) . "</td>";
        echo "<td>" . htmlspecialchars($row['kode_pt']) . "</td>";
        echo "<td>" . htmlspecialchars($row['kode_ps']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Check prodi table structure
    echo "<h3>Prodi Table Sample (First 5 entries)</h3>";
    $stmt = $pdo->query("SELECT id, kode_prodi, program_studi, kampus, kode_pt, jenjang FROM prodi LIMIT 5");
    
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>ID</th><th>Kode Prodi</th><th>Program Studi</th><th>Kampus</th><th>Kode PT</th><th>Jenjang</th></tr>";
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['id']) . "</td>";
        echo "<td>" . htmlspecialchars($row['kode_prodi']) . "</td>";
        echo "<td>" . htmlspecialchars($row['program_studi']) . "</td>";
        echo "<td>" . htmlspecialchars($row['kampus']) . "</td>";
        echo "<td>" . htmlspecialchars($row['kode_pt']) . "</td>";
        echo "<td>" . htmlspecialchars($row['jenjang']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
} catch(PDOException $e) {
    echo "<h2>Database Connection: FAILED</h2>";
    echo "Error: " . $e->getMessage();
}
?>
