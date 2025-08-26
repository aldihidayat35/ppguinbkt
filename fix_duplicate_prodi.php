<?php
/**
 * Quick Fix untuk Database Error
 * File: fix_duplicate_prodi.php
 */

// Hanya jalankan jika ada parameter konfirmasi
if (!isset($_GET['action'])) {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Fix Duplicate Prodi Error</title>
        <style>
            body { font-family: Arial, sans-serif; max-width: 800px; margin: 20px auto; padding: 20px; }
            .alert { padding: 15px; margin: 15px 0; border-radius: 4px; }
            .alert-danger { background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; }
            .alert-warning { background: #fff3cd; border: 1px solid #ffeaa7; color: #856404; }
            .alert-success { background: #d4edda; border: 1px solid #c3e6cb; color: #155724; }
            .btn { padding: 10px 20px; margin: 5px; text-decoration: none; border-radius: 4px; display: inline-block; }
            .btn-danger { background: #dc3545; color: white; }
            .btn-warning { background: #ffc107; color: black; }
            .btn-primary { background: #007bff; color: white; }
            pre { background: #f8f9fa; padding: 15px; border-radius: 4px; overflow-x: auto; }
        </style>
    </head>
    <body>
        <h1>🔧 Fix Duplicate Prodi Database Error</h1>
        
        <div class="alert alert-danger">
            <h3>Error yang Terjadi:</h3>
            <code>Duplicate entry 'Hukum Keluarga Islam' for key 'kode_prodi'</code>
            <p>Ada data di database dengan kode_prodi yang tidak valid (mengandung nama program studi alih-alih kode).</p>
        </div>
        
        <h2>📋 Pilihan Perbaikan</h2>
        
        <div class="alert alert-warning">
            <h3>⚠️ Perhatian</h3>
            <p>Operasi ini akan memodifikasi database. Pastikan Anda memahami konsekuensinya.</p>
        </div>
        
        <h3>Opsi 1: Lihat Data Bermasalah</h3>
        <p>Cek data yang menyebabkan error tanpa mengubah apapun.</p>
        <a href="?action=check" class="btn btn-primary">🔍 Cek Data Bermasalah</a>
        
        <h3>Opsi 2: Hapus Data Bermasalah</h3>
        <p>Hapus record yang memiliki kode_prodi tidak valid (mengandung spasi atau terlalu panjang).</p>
        <a href="?action=clean" class="btn btn-warning" onclick="return confirm('Yakin ingin menghapus data bermasalah?')">🧹 Bersihkan Data</a>
        
        <h3>Opsi 3: Perbaiki Kode Prodi</h3>
        <p>Update kode_prodi yang bermasalah dengan kode yang valid.</p>
        <a href="?action=fix" class="btn btn-danger" onclick="return confirm('Yakin ingin memperbaiki kode prodi?')">🔧 Perbaiki Kode</a>
        
        <hr>
        <h3>📖 Informasi Tambahan</h3>
        <ul>
            <li><a href="debug_csv_import.php">Debug CSV Import</a> - Tool untuk analisis masalah CSV</li>
            <li><a href="test_prodi_import_upsert.php">Test Import</a> - Test fitur import yang sudah diperbaiki</li>
            <li><a href="/admin/prodi">Daftar Prodi</a> - Lihat data prodi saat ini</li>
        </ul>
    </body>
    </html>
    <?php
    exit;
}

// Load CodeIgniter untuk akses database
require_once 'index.php';

// Get CI instance
$CI =& get_instance();
$CI->load->database();

$action = $_GET['action'];

echo "<h1>🔧 Fix Duplicate Prodi - " . ucfirst($action) . "</h1>";

try {
    switch ($action) {
        case 'check':
            echo "<h2>🔍 Data Bermasalah</h2>";
            
            // Find problematic records
            $query = $CI->db->query("
                SELECT id, kampus, kode_pt, program_studi, jenjang, kode_prodi, created_at 
                FROM prodi 
                WHERE LENGTH(kode_prodi) > 20 
                   OR kode_prodi LIKE '% %' 
                   OR kode_prodi LIKE '%(%'
                ORDER BY created_at DESC
            ");
            
            $problematic = $query->result();
            
            if (empty($problematic)) {
                echo "<div style='background: #d4edda; padding: 15px; color: #155724; border-radius: 4px;'>";
                echo "✅ Tidak ada data bermasalah ditemukan.";
                echo "</div>";
            } else {
                echo "<div style='background: #f8d7da; padding: 15px; color: #721c24; border-radius: 4px;'>";
                echo "❌ Ditemukan " . count($problematic) . " record bermasalah:";
                echo "</div>";
                
                echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse; margin-top: 15px;'>";
                echo "<tr><th>ID</th><th>Kampus</th><th>Program Studi</th><th>Kode Prodi (Bermasalah)</th><th>Created</th></tr>";
                
                foreach ($problematic as $record) {
                    echo "<tr>";
                    echo "<td>{$record->id}</td>";
                    echo "<td>" . htmlspecialchars($record->kampus) . "</td>";
                    echo "<td>" . htmlspecialchars($record->program_studi) . "</td>";
                    echo "<td style='background: #f8d7da;'>" . htmlspecialchars($record->kode_prodi) . "</td>";
                    echo "<td>{$record->created_at}</td>";
                    echo "</tr>";
                }
                
                echo "</table>";
            }
            break;
            
        case 'clean':
            echo "<h2>🧹 Membersihkan Data Bermasalah</h2>";
            
            // Delete problematic records
            $CI->db->query("
                DELETE FROM prodi 
                WHERE LENGTH(kode_prodi) > 20 
                   OR kode_prodi LIKE '% %' 
                   OR kode_prodi LIKE '%(%'
            ");
            
            $affected = $CI->db->affected_rows();
            
            echo "<div style='background: #d4edda; padding: 15px; color: #155724; border-radius: 4px;'>";
            echo "✅ Berhasil menghapus {$affected} record bermasalah.";
            echo "</div>";
            break;
            
        case 'fix':
            echo "<h2>🔧 Memperbaiki Kode Prodi</h2>";
            
            // Get problematic records
            $query = $CI->db->query("
                SELECT id, program_studi, kode_prodi 
                FROM prodi 
                WHERE LENGTH(kode_prodi) > 20 
                   OR kode_prodi LIKE '% %' 
                   OR kode_prodi LIKE '%(%'
            ");
            
            $problematic = $query->result();
            $fixed_count = 0;
            
            foreach ($problematic as $record) {
                // Generate new kode_prodi
                $program_words = explode(' ', $record->program_studi);
                $kode_baru = '';
                
                // Take first letter of each word, max 3 words
                for ($i = 0; $i < min(3, count($program_words)); $i++) {
                    $kode_baru .= strtoupper(substr($program_words[$i], 0, 1));
                }
                
                // Add number suffix
                $kode_baru .= sprintf('%03d', $record->id);
                
                // Update record
                $CI->db->where('id', $record->id);
                $CI->db->update('prodi', ['kode_prodi' => $kode_baru]);
                
                echo "<p>Fixed ID {$record->id}: '{$record->kode_prodi}' → '{$kode_baru}'</p>";
                $fixed_count++;
            }
            
            echo "<div style='background: #d4edda; padding: 15px; color: #155724; border-radius: 4px;'>";
            echo "✅ Berhasil memperbaiki {$fixed_count} record.";
            echo "</div>";
            break;
    }
    
} catch (Exception $e) {
    echo "<div style='background: #f8d7da; padding: 15px; color: #721c24; border-radius: 4px;'>";
    echo "❌ Error: " . $e->getMessage();
    echo "</div>";
}

echo "<hr>";
echo "<p><a href='fix_duplicate_prodi.php'>← Kembali ke Menu</a></p>";
echo "<p><a href='/admin/prodi'>📋 Lihat Daftar Prodi</a></p>";

?>
