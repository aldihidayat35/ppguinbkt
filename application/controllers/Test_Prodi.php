<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Test Controller untuk CRUD Prodi
 * Digunakan untuk testing dan debugging fitur Prodi
 */
class Test_Prodi extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->helper('url');
    }

    /**
     * Halaman utama test
     */
    public function index() {
        echo "<h1>Test CRUD Prodi - UIN BKT Smart PPG</h1>";
        echo "<hr>";
        
        echo "<h2>Test Menu</h2>";
        echo "<ul>";
        echo "<li><a href='" . site_url('test_prodi/create_table') . "'>Create Table & Sample Data</a></li>";
        echo "<li><a href='" . site_url('test_prodi/test_model') . "'>Test Model Functions</a></li>";
        echo "<li><a href='" . site_url('test_prodi/test_ajax') . "'>Test AJAX Endpoints</a></li>";
        echo "<li><a href='" . site_url('admin/prodi') . "'>Go to Main Prodi Page</a></li>";
        echo "</ul>";
        
        echo "<hr>";
        echo "<h2>Current Database Status</h2>";
        $this->check_database_status();
    }

    /**
     * Create table dan sample data
     */
    public function create_table() {
        echo "<h1>Creating Prodi Table & Sample Data</h1>";
        echo "<hr>";
        
        try {
            // Drop table if exists
            $this->db->query("DROP TABLE IF EXISTS prodi");
            echo "✓ Dropped existing table<br>";
            
            // Create table
            $sql = "CREATE TABLE `prodi` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `kampus` varchar(100) NOT NULL COMMENT 'Nama kampus',
                `kode_pt` varchar(20) NOT NULL COMMENT 'Kode perguruan tinggi',
                `program_studi` varchar(200) NOT NULL COMMENT 'Nama program studi',
                `jenjang` varchar(50) NOT NULL COMMENT 'Jenjang pendidikan',
                `kode_prodi` varchar(20) NOT NULL COMMENT 'Kode program studi (unique)',
                `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
                `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                UNIQUE KEY `kode_prodi` (`kode_prodi`),
                KEY `idx_kampus` (`kampus`),
                KEY `idx_jenjang` (`jenjang`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
            
            $this->db->query($sql);
            echo "✓ Created prodi table<br>";
            
            // Insert sample data
            $sample_data = [
                ['kampus' => 'UIN Banten', 'kode_pt' => '001001', 'program_studi' => 'Teknik Informatika', 'jenjang' => 'S1', 'kode_prodi' => 'TI001'],
                ['kampus' => 'UIN Banten', 'kode_pt' => '001001', 'program_studi' => 'Sistem Informasi', 'jenjang' => 'S1', 'kode_prodi' => 'SI001'],
                ['kampus' => 'UIN Banten', 'kode_pt' => '001001', 'program_studi' => 'Pendidikan Agama Islam', 'jenjang' => 'S1', 'kode_prodi' => 'PAI001'],
                ['kampus' => 'UIN Banten', 'kode_pt' => '001001', 'program_studi' => 'Pendidikan Bahasa Inggris', 'jenjang' => 'S1', 'kode_prodi' => 'PBI001'],
                ['kampus' => 'UIN Banten', 'kode_pt' => '001001', 'program_studi' => 'Manajemen', 'jenjang' => 'S1', 'kode_prodi' => 'MJ001'],
                ['kampus' => 'UIN Banten', 'kode_pt' => '001001', 'program_studi' => 'Akuntansi', 'jenjang' => 'S1', 'kode_prodi' => 'AK001'],
                ['kampus' => 'UIN Banten', 'kode_pt' => '001001', 'program_studi' => 'Ilmu Al-Quran dan Tafsir', 'jenjang' => 'S1', 'kode_prodi' => 'IAT001'],
                ['kampus' => 'UIN Banten', 'kode_pt' => '001001', 'program_studi' => 'Teknik Informatika', 'jenjang' => 'S2', 'kode_prodi' => 'TI002'],
                ['kampus' => 'UIN Banten', 'kode_pt' => '001001', 'program_studi' => 'Pendidikan Agama Islam', 'jenjang' => 'S2', 'kode_prodi' => 'PAI002']
            ];
            
            $this->db->insert_batch('prodi', $sample_data);
            echo "✓ Inserted " . count($sample_data) . " sample records<br>";
            
            echo "<hr>";
            echo "<h2>Sample Data Preview:</h2>";
            $query = $this->db->get('prodi');
            echo "<table border='1' cellpadding='5'>";
            echo "<tr><th>ID</th><th>Kode Prodi</th><th>Kampus</th><th>Program Studi</th><th>Jenjang</th></tr>";
            foreach ($query->result() as $row) {
                echo "<tr>";
                echo "<td>" . $row->id . "</td>";
                echo "<td>" . $row->kode_prodi . "</td>";
                echo "<td>" . $row->kampus . "</td>";
                echo "<td>" . $row->program_studi . "</td>";
                echo "<td>" . $row->jenjang . "</td>";
                echo "</tr>";
            }
            echo "</table>";
            
        } catch (Exception $e) {
            echo "❌ Error: " . $e->getMessage() . "<br>";
        }
        
        echo "<hr>";
        echo "<a href='" . site_url('test_prodi') . "'>← Back to Test Menu</a>";
    }

    /**
     * Test model functions
     */
    public function test_model() {
        echo "<h1>Testing Prodi Model Functions</h1>";
        echo "<hr>";
        
        $this->load->model('Prodi_model');
        
        echo "<h2>1. Test get_all()</h2>";
        $prodi = $this->Prodi_model->get_all();
        echo "Found " . count($prodi) . " records<br>";
        
        echo "<h2>2. Test get_by_id(1)</h2>";
        $item = $this->Prodi_model->get_by_id(1);
        if ($item) {
            echo "Found: " . $item->program_studi . " (" . $item->kode_prodi . ")<br>";
        } else {
            echo "No record found<br>";
        }
        
        echo "<h2>3. Test check_kode_prodi_exists('TI001')</h2>";
        $exists = $this->Prodi_model->check_kode_prodi_exists('TI001');
        echo $exists ? "Exists: Yes<br>" : "Exists: No<br>";
        
        echo "<h2>4. Test get_kampus_list()</h2>";
        $kampus_list = $this->Prodi_model->get_kampus_list();
        foreach ($kampus_list as $kampus) {
            echo "- " . $kampus->kampus . "<br>";
        }
        
        echo "<h2>5. Test get_jenjang_list()</h2>";
        $jenjang_list = $this->Prodi_model->get_jenjang_list();
        foreach ($jenjang_list as $jenjang) {
            echo "- " . $jenjang->jenjang . "<br>";
        }
        
        echo "<hr>";
        echo "<a href='" . site_url('test_prodi') . "'>← Back to Test Menu</a>";
    }

    /**
     * Test AJAX endpoints
     */
    public function test_ajax() {
        echo "<h1>Testing AJAX Endpoints</h1>";
        echo "<hr>";
        
        echo "<h2>Available AJAX Endpoints:</h2>";
        echo "<ul>";
        echo "<li><a href='" . site_url('admin/prodi/get_by_id/1') . "' target='_blank'>GET: get_by_id/1</a></li>";
        echo "<li>POST: create (use form)</li>";
        echo "<li>POST: update_ajax (use form)</li>";
        echo "<li>POST: delete (use button)</li>";
        echo "</ul>";
        
        echo "<h2>Test Form - Create New Prodi (AJAX)</h2>";
        ?>
        <form id="testCreateForm">
            <table>
                <tr><td>Kampus:</td><td><input type="text" name="kampus" value="UIN Banten Test" required></td></tr>
                <tr><td>Kode PT:</td><td><input type="text" name="kode_pt" value="001001" required></td></tr>
                <tr><td>Program Studi:</td><td><input type="text" name="program_studi" value="Test Program" required></td></tr>
                <tr><td>Jenjang:</td><td>
                    <select name="jenjang" required>
                        <option value="S1">S1</option>
                        <option value="S2">S2</option>
                        <option value="S3">S3</option>
                    </select>
                </td></tr>
                <tr><td>Kode Prodi:</td><td><input type="text" name="kode_prodi" value="TEST001" required></td></tr>
                <tr><td colspan="2"><button type="submit">Test Create</button></td></tr>
            </table>
        </form>
        
        <div id="result"></div>
        
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
        $('#testCreateForm').on('submit', function(e) {
            e.preventDefault();
            
            $.ajax({
                url: '<?= site_url("admin/prodi/create") ?>',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(result) {
                    $('#result').html('<h3>Success:</h3><pre>' + JSON.stringify(result, null, 2) + '</pre>');
                },
                error: function(xhr, status, error) {
                    $('#result').html('<h3>Error:</h3><pre>' + xhr.responseText + '</pre>');
                }
            });
        });
        </script>
        
        <?php
        echo "<hr>";
        echo "<a href='" . site_url('test_prodi') . "'>← Back to Test Menu</a>";
    }

    /**
     * Check database status
     */
    private function check_database_status() {
        try {
            // Check if table exists
            $tables = $this->db->list_tables();
            
            if (in_array('prodi', $tables)) {
                echo "✓ Table 'prodi' exists<br>";
                
                // Count records
                $count = $this->db->count_all('prodi');
                echo "✓ Records count: " . $count . "<br>";
                
                // Show table structure
                $fields = $this->db->field_data('prodi');
                echo "<h3>Table Structure:</h3>";
                echo "<table border='1' cellpadding='3'>";
                echo "<tr><th>Field</th><th>Type</th><th>Max Length</th></tr>";
                foreach ($fields as $field) {
                    echo "<tr>";
                    echo "<td>" . $field->name . "</td>";
                    echo "<td>" . $field->type . "</td>";
                    echo "<td>" . $field->max_length . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
                
            } else {
                echo "❌ Table 'prodi' does not exist<br>";
                echo "<a href='" . site_url('test_prodi/create_table') . "'>Create Table Now</a><br>";
            }
            
        } catch (Exception $e) {
            echo "❌ Database Error: " . $e->getMessage() . "<br>";
        }
    }
}
