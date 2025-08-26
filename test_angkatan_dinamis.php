<?php
// Test Generate NIM dengan Angkatan Dinamis

// Include necessary files
$config_file = 'application/config/database.php';
if (file_exists($config_file)) {
    include $config_file;
    
    try {
        $pdo = new PDO(
            "mysql:host={$db['default']['hostname']};dbname={$db['default']['database']};charset=utf8", 
            $db['default']['username'], 
            $db['default']['password']
        );
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        echo "<!DOCTYPE html><html><head><title>Test Generate NIM - Angkatan Dinamis</title>";
        echo "<style>body{font-family:Arial;margin:20px;line-height:1.6;} .box{padding:15px;margin:10px 0;border-radius:8px;border-left:5px solid;} .success{background:#e8f5e8;border-color:#28a745;color:#155724;} .error{background:#f8d7da;border-color:#dc3545;color:#721c24;} .info{background:#d1ecf1;border-color:#17a2b8;color:#0c5460;} .warning{background:#fff3cd;border-color:#ffc107;color:#856404;} pre{background:#f4f4f4;padding:10px;border-radius:5px;font-family:monospace;} .code{background:#f4f4f4;padding:10px;border-radius:5px;font-family:monospace;margin:10px 0;} table{width:100%;border-collapse:collapse;margin:10px 0;} th,td{border:1px solid #ddd;padding:8px;text-align:left;} th{background:#f2f2f2;} .highlight{background:#fffacd;}</style>";
        echo "</head><body>";
        
        echo "<h1>🧪 Test Generate NIM - Angkatan Dinamis</h1>";
        
        // 1. Test function untuk mendapatkan angkatan dari tahun ajar
        echo "<div class='box info'>";
        echo "<h2>📊 Test Parsing Angkatan dari Tahun Ajar</h2>";
        
        // Ambil semua tahun ajar
        $stmt = $pdo->query("SELECT id, label FROM tahun_ajar ORDER BY label");
        $tahun_ajars = $stmt->fetchAll(PDO::FETCH_OBJ);
        
        if ($tahun_ajars) {
            echo "<table>";
            echo "<thead><tr><th>ID</th><th>Label Tahun Ajar</th><th>Angkatan (Hasil Parsing)</th><th>Logic</th></tr></thead>";
            echo "<tbody>";
            
            foreach ($tahun_ajars as $ta) {
                $label = $ta->label;
                
                // Simulate parsing logic
                $angkatan = '24'; // default
                $logic = 'Default fallback';
                
                if (!empty($label)) {
                    $tahun_parts = explode('/', $label);
                    if (count($tahun_parts) > 0) {
                        $tahun_pertama = trim($tahun_parts[0]);
                        if (strlen($tahun_pertama) >= 4) {
                            $angkatan = substr($tahun_pertama, 2, 2);
                            $logic = "substr('$tahun_pertama', 2, 2)";
                        }
                    }
                }
                
                echo "<tr>";
                echo "<td>{$ta->id}</td>";
                echo "<td><strong>$label</strong></td>";
                echo "<td class='highlight'><strong>$angkatan</strong></td>";
                echo "<td><code>$logic</code></td>";
                echo "</tr>";
            }
            
            echo "</tbody></table>";
        } else {
            echo "<p>❌ Tidak ada data tahun ajar ditemukan.</p>";
        }
        echo "</div>";
        
        // 2. Test NIM generation pattern
        echo "<div class='box success'>";
        echo "<h2>🎯 Test Pattern NIM yang Akan Di-generate</h2>";
        
        $kode_prodi = '211';
        echo "<h3>Contoh Pattern NIM:</h3>";
        echo "<table>";
        echo "<thead><tr><th>Tahun Ajar</th><th>Angkatan</th><th>Pattern NIM</th><th>Contoh NIM</th></tr></thead>";
        echo "<tbody>";
        
        $examples = [
            '2024/2025' => '24',
            '2025/2026' => '25', 
            '2026/2027' => '26',
            '2027/2028' => '27'
        ];
        
        foreach ($examples as $tahun_ajar => $angkatan) {
            $pattern = $kode_prodi . $angkatan . 'XXXX';
            $contoh_nim = $kode_prodi . $angkatan . '0001';
            
            echo "<tr>";
            echo "<td>$tahun_ajar</td>";
            echo "<td class='highlight'><strong>$angkatan</strong></td>";
            echo "<td><code>$pattern</code></td>";
            echo "<td><strong>$contoh_nim</strong></td>";
            echo "</tr>";
        }
        
        echo "</tbody></table>";
        echo "</div>";
        
        // 3. Test dengan data real
        echo "<div class='box info'>";
        echo "<h2>🔍 Test dengan Konfigurasi Aktif</h2>";
        
        // Ambil konfigurasi aktif
        $stmt = $pdo->query("
            SELECT ta.id as tahun_ajar_id, ta.label as tahun_ajar_label, 
                   b.id as batch_id, b.nama_batch
            FROM tahun_ajar ta 
            JOIN batch b ON b.tahun_ajar_id = ta.id 
            WHERE ta.is_active = 1 AND b.is_active = 1
        ");
        $active_config = $stmt->fetch(PDO::FETCH_OBJ);
        
        if ($active_config) {
            echo "<h3>✅ Konfigurasi Aktif Ditemukan:</h3>";
            echo "<ul>";
            echo "<li><strong>Tahun Ajar:</strong> {$active_config->tahun_ajar_label}</li>";
            echo "<li><strong>Batch:</strong> {$active_config->nama_batch}</li>";
            echo "</ul>";
            
            // Parse angkatan
            $label = $active_config->tahun_ajar_label;
            $angkatan = '24'; // default
            if (!empty($label)) {
                $tahun_parts = explode('/', $label);
                if (count($tahun_parts) > 0) {
                    $tahun_pertama = trim($tahun_parts[0]);
                    if (strlen($tahun_pertama) >= 4) {
                        $angkatan = substr($tahun_pertama, 2, 2);
                    }
                }
            }
            
            echo "<div class='box success'>";
            echo "<h3>🎯 Hasil Generate NIM untuk Batch Aktif:</h3>";
            echo "<ul>";
            echo "<li><strong>Tahun Ajar:</strong> {$active_config->tahun_ajar_label}</li>";
            echo "<li><strong>Angkatan:</strong> <span class='highlight'>$angkatan</span></li>";
            echo "<li><strong>Pattern NIM:</strong> <code>{$kode_prodi}{$angkatan}XXXX</code></li>";
            echo "<li><strong>Contoh NIM:</strong> <strong>{$kode_prodi}{$angkatan}0001</strong></li>";
            echo "</ul>";
            echo "</div>";
            
            // Cek mahasiswa yang akan terpengaruh
            $stmt_mhs = $pdo->prepare("
                SELECT COUNT(*) as total
                FROM mahasiswa 
                WHERE tahun_ajar_id = ? AND batch_id = ? 
                AND status = 'Telah Registrasi' 
                AND (nim IS NULL OR nim = '')
            ");
            $stmt_mhs->execute([$active_config->tahun_ajar_id, $active_config->batch_id]);
            $mahasiswa_count = $stmt_mhs->fetch(PDO::FETCH_OBJ);
            
            echo "<div class='box warning'>";
            echo "<h3>👥 Mahasiswa yang Akan Mendapat NIM:</h3>";
            echo "<p><strong>{$mahasiswa_count->total} mahasiswa</strong> pada batch aktif yang belum memiliki NIM akan mendapat NIM dengan angkatan <strong>$angkatan</strong>.</p>";
            echo "</div>";
            
        } else {
            echo "<div class='box error'>";
            echo "<p>❌ Tidak ada konfigurasi aktif (tahun ajar dan batch yang aktif bersamaan).</p>";
            echo "</div>";
        }
        echo "</div>";
        
        // 4. Perubahan yang dilakukan
        echo "<div class='box success'>";
        echo "<h2>✅ Perubahan yang Telah Dilakukan</h2>";
        echo "<h3>📝 Method Baru yang Ditambahkan:</h3>";
        echo "<div class='code'>";
        echo "private function get_angkatan_from_tahun_ajar(\$tahun_ajar_id) {\n";
        echo "    // Ambil data tahun ajar\n";
        echo "    \$tahun_ajar = \$this->db->get_where('tahun_ajar', ['id' => \$tahun_ajar_id])->row();\n";
        echo "    \n";
        echo "    if (\$tahun_ajar && !empty(\$tahun_ajar->label)) {\n";
        echo "        // Format: 2025/2026 -> ambil 2 digit terakhir dari tahun pertama\n";
        echo "        \$tahun_parts = explode('/', \$tahun_ajar->label);\n";
        echo "        if (count(\$tahun_parts) > 0) {\n";
        echo "            \$tahun_pertama = trim(\$tahun_parts[0]);\n";
        echo "            // Ambil 2 digit terakhir (karakter ke-3 dan ke-4)\n";
        echo "            if (strlen(\$tahun_pertama) >= 4) {\n";
        echo "                return substr(\$tahun_pertama, 2, 2); // 2025 -> 25\n";
        echo "            }\n";
        echo "        }\n";
        echo "    }\n";
        echo "    \n";
        echo "    // Fallback jika tidak bisa parse\n";
        echo "    return \$this->angkatan;\n";
        echo "}";
        echo "</div>";
        
        echo "<h3>🔧 Method yang Diperbarui:</h3>";
        echo "<ul>";
        echo "<li><strong>generate_nim_filtered():</strong> Menggunakan angkatan dinamis dari tahun ajar</li>";
        echo "<li><strong>get_next_nim_counter():</strong> Mencari NIM terakhir berdasarkan angkatan yang sesuai</li>";
        echo "</ul>";
        echo "</div>";
        
        echo "<div class='box info'>";
        echo "<h2>🚀 Kesimpulan</h2>";
        echo "<p>✅ <strong>Fitur Generate NIM telah diperbarui</strong> untuk menggunakan angkatan dinamis berdasarkan tahun ajar mahasiswa.</p>";
        echo "<p>✅ <strong>Format angkatan:</strong> Mengambil karakter ke-3 dan ke-4 dari tahun pertama dalam tahun ajar.</p>";
        echo "<p>✅ <strong>Contoh:</strong> Tahun ajar 2025/2026 → Angkatan 25 → NIM 21125XXXX</p>";
        echo "<p>✅ <strong>Backward compatibility:</strong> Fallback ke angkatan '24' jika parsing gagal.</p>";
        echo "</div>";
        
    } catch (Exception $e) {
        echo "<div class='box error'>";
        echo "<h2>❌ Database Error:</h2>";
        echo "<p>" . $e->getMessage() . "</p>";
        echo "</div>";
    }
} else {
    echo "<div class='box error'>";
    echo "<h2>❌ Config Error:</h2>";
    echo "<p>File konfigurasi database tidak ditemukan.</p>";
    echo "</div>";
}

echo "</body></html>";
?>
