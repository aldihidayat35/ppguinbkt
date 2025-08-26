<?php
/**
 * Migration Helper untuk Tahun Ajar & Batch Feature
 * 
 * File ini membantu proses instalasi dan rollback fitur tahun ajar & batch
 * Dapat dijalankan melalui browser untuk melakukan migrasi database
 * 
 * Usage:
 * - Install: http://localhost/uinbkt.smartppg.com/migrate_tahun_batch/install
 * - Rollback: http://localhost/uinbkt.smartppg.com/migrate_tahun_batch/rollback
 * - Status: http://localhost/uinbkt.smartppg.com/migrate_tahun_batch
 */

defined('BASEPATH') OR exit('No direct script access allowed');

class Migrate_tahun_batch extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        
        // Security check - hanya admin yang bisa akses
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'admin') {
            show_error('Unauthorized access', 403);
        }
    }

    /**
     * Status migrasi
     */
    public function index() {
        echo "<h1>Migration Status - Tahun Ajar & Batch</h1>";
        echo "<hr>";
        
        $status = $this->check_migration_status();
        
        if ($status['tables_exist']) {
            echo "<h2 style='color: green;'>✓ Migration Status: INSTALLED</h2>";
            echo "<p>Tabel tahun_ajar dan batch sudah ada di database.</p>";
            
            if ($status['columns_exist']) {
                echo "<p style='color: green;'>✓ Kolom tahun_ajar_id dan batch_id sudah ada di tabel mahasiswa.</p>";
            } else {
                echo "<p style='color: orange;'>⚠ Kolom tahun_ajar_id dan batch_id belum ada di tabel mahasiswa.</p>";
                echo "<p><a href='" . site_url('migrate_tahun_batch/add_columns') . "' onclick='return confirm(\"Yakin ingin menambah kolom?\")'>Tambah Kolom ke Tabel Mahasiswa</a></p>";
            }
            
            echo "<h3>Data Summary:</h3>";
            $this->show_data_summary();
            
            echo "<hr>";
            echo "<p><a href='" . site_url('migrate_tahun_batch/rollback') . "' onclick='return confirm(\"PERINGATAN: Ini akan menghapus semua data tahun ajar dan batch. Yakin?\")' style='color: red;'>Rollback Migration</a></p>";
        } else {
            echo "<h2 style='color: red;'>✗ Migration Status: NOT INSTALLED</h2>";
            echo "<p>Tabel tahun_ajar dan batch belum ada di database.</p>";
            echo "<p><a href='" . site_url('migrate_tahun_batch/install') . "' onclick='return confirm(\"Yakin ingin menginstall migration?\")'>Install Migration</a></p>";
        }
        
        echo "<hr>";
        echo "<p><a href='" . site_url('admin/setting/tahun-batch') . "'>Ke Halaman Setting</a></p>";
        echo "<p><a href='" . site_url('test_tahun_batch') . "'>Jalankan Unit Test</a></p>";
    }

    /**
     * Install migration
     */
    public function install() {
        echo "<h1>Installing Migration - Tahun Ajar & Batch</h1>";
        echo "<hr>";
        
        try {
            // Step 1: Create tahun_ajar table
            echo "<h3>Step 1: Creating tahun_ajar table...</h3>";
            $sql_tahun_ajar = "
                CREATE TABLE IF NOT EXISTS `tahun_ajar` (
                  `id` int(11) NOT NULL AUTO_INCREMENT,
                  `kode` varchar(20) NOT NULL,
                  `label` varchar(50) NOT NULL,
                  `is_active` tinyint(1) NOT NULL DEFAULT 0,
                  `created_at` datetime DEFAULT NULL,
                  `updated_at` datetime DEFAULT NULL,
                  PRIMARY KEY (`id`),
                  UNIQUE KEY `uk_kode` (`kode`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
            ";
            $this->db->query($sql_tahun_ajar);
            echo "✓ Tabel tahun_ajar berhasil dibuat<br>";
            
            // Step 2: Create batch table
            echo "<h3>Step 2: Creating batch table...</h3>";
            $sql_batch = "
                CREATE TABLE IF NOT EXISTS `batch` (
                  `id` int(11) NOT NULL AUTO_INCREMENT,
                  `tahun_ajar_id` int(11) NOT NULL,
                  `nama_batch` varchar(50) NOT NULL,
                  `is_active` tinyint(1) NOT NULL DEFAULT 0,
                  `created_at` datetime DEFAULT NULL,
                  `updated_at` datetime DEFAULT NULL,
                  PRIMARY KEY (`id`),
                  UNIQUE KEY `uq_tahun_batch` (`tahun_ajar_id`, `nama_batch`),
                  CONSTRAINT `fk_batch_tahun` FOREIGN KEY (`tahun_ajar_id`) REFERENCES `tahun_ajar` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
            ";
            $this->db->query($sql_batch);
            echo "✓ Tabel batch berhasil dibuat<br>";
            
            // Step 3: Add columns to mahasiswa table
            echo "<h3>Step 3: Adding columns to mahasiswa table...</h3>";
            $this->add_columns_to_mahasiswa();
            
            // Step 4: Insert sample data
            echo "<h3>Step 4: Inserting sample data...</h3>";
            $this->insert_sample_data();
            
            echo "<hr>";
            echo "<h2 style='color: green;'>✓ Migration berhasil diinstall!</h2>";
            echo "<p><a href='" . site_url('migrate_tahun_batch') . "'>Cek Status</a></p>";
            echo "<p><a href='" . site_url('admin/setting/tahun-batch') . "'>Ke Halaman Setting</a></p>";
            
        } catch (Exception $e) {
            echo "<h2 style='color: red;'>✗ Error during migration:</h2>";
            echo "<p style='color: red;'>" . $e->getMessage() . "</p>";
        }
    }

    /**
     * Rollback migration
     */
    public function rollback() {
        echo "<h1>Rolling Back Migration - Tahun Ajar & Batch</h1>";
        echo "<hr>";
        
        try {
            // Step 1: Remove foreign key constraints from mahasiswa
            echo "<h3>Step 1: Removing foreign key constraints...</h3>";
            $this->db->query("ALTER TABLE `mahasiswa` DROP FOREIGN KEY IF EXISTS `fk_mhs_tahun`");
            $this->db->query("ALTER TABLE `mahasiswa` DROP FOREIGN KEY IF EXISTS `fk_mhs_batch`");
            echo "✓ Foreign key constraints removed<br>";
            
            // Step 2: Remove columns from mahasiswa
            echo "<h3>Step 2: Removing columns from mahasiswa table...</h3>";
            $this->db->query("ALTER TABLE `mahasiswa` DROP COLUMN IF EXISTS `tahun_ajar_id`");
            $this->db->query("ALTER TABLE `mahasiswa` DROP COLUMN IF EXISTS `batch_id`");
            echo "✓ Columns removed from mahasiswa table<br>";
            
            // Step 3: Drop tables
            echo "<h3>Step 3: Dropping tables...</h3>";
            $this->db->query("DROP TABLE IF EXISTS `batch`");
            echo "✓ Tabel batch dihapus<br>";
            $this->db->query("DROP TABLE IF EXISTS `tahun_ajar`");
            echo "✓ Tabel tahun_ajar dihapus<br>";
            
            echo "<hr>";
            echo "<h2 style='color: green;'>✓ Rollback berhasil!</h2>";
            echo "<p><a href='" . site_url('migrate_tahun_batch') . "'>Cek Status</a></p>";
            
        } catch (Exception $e) {
            echo "<h2 style='color: red;'>✗ Error during rollback:</h2>";
            echo "<p style='color: red;'>" . $e->getMessage() . "</p>";
        }
    }

    /**
     * Add columns to mahasiswa table only
     */
    public function add_columns() {
        echo "<h1>Adding Columns to Mahasiswa Table</h1>";
        echo "<hr>";
        
        try {
            $this->add_columns_to_mahasiswa();
            echo "<h2 style='color: green;'>✓ Columns berhasil ditambahkan!</h2>";
            echo "<p><a href='" . site_url('migrate_tahun_batch') . "'>Cek Status</a></p>";
        } catch (Exception $e) {
            echo "<h2 style='color: red;'>✗ Error adding columns:</h2>";
            echo "<p style='color: red;'>" . $e->getMessage() . "</p>";
        }
    }

    /**
     * Helper: Add columns to mahasiswa table
     */
    private function add_columns_to_mahasiswa() {
        // Check if columns already exist
        $fields = $this->db->field_data('mahasiswa');
        $column_names = array_column($fields, 'name');
        
        if (!in_array('tahun_ajar_id', $column_names)) {
            $this->db->query("ALTER TABLE `mahasiswa` ADD COLUMN `tahun_ajar_id` int(11) NULL AFTER `mhs_tahun`");
            echo "✓ Column tahun_ajar_id ditambahkan<br>";
        } else {
            echo "• Column tahun_ajar_id sudah ada<br>";
        }
        
        if (!in_array('batch_id', $column_names)) {
            $this->db->query("ALTER TABLE `mahasiswa` ADD COLUMN `batch_id` int(11) NULL AFTER `tahun_ajar_id`");
            echo "✓ Column batch_id ditambahkan<br>";
        } else {
            echo "• Column batch_id sudah ada<br>";
        }
        
        // Add foreign key constraints
        try {
            $this->db->query("ALTER TABLE `mahasiswa` ADD CONSTRAINT `fk_mhs_tahun` FOREIGN KEY (`tahun_ajar_id`) REFERENCES `tahun_ajar` (`id`) ON DELETE SET NULL ON UPDATE CASCADE");
            echo "✓ Foreign key fk_mhs_tahun ditambahkan<br>";
        } catch (Exception $e) {
            echo "• Foreign key fk_mhs_tahun sudah ada atau error: " . $e->getMessage() . "<br>";
        }
        
        try {
            $this->db->query("ALTER TABLE `mahasiswa` ADD CONSTRAINT `fk_mhs_batch` FOREIGN KEY (`batch_id`) REFERENCES `batch` (`id`) ON DELETE SET NULL ON UPDATE CASCADE");
            echo "✓ Foreign key fk_mhs_batch ditambahkan<br>";
        } catch (Exception $e) {
            echo "• Foreign key fk_mhs_batch sudah ada atau error: " . $e->getMessage() . "<br>";
        }
    }

    /**
     * Helper: Insert sample data
     */
    private function insert_sample_data() {
        // Insert tahun ajar
        $tahun_data = [
            ['kode' => '2024/2025', 'label' => 'Tahun Ajar 2024/2025', 'is_active' => 0, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['kode' => '2025/2026', 'label' => 'Tahun Ajar 2025/2026', 'is_active' => 1, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]
        ];
        
        foreach ($tahun_data as $data) {
            $exists = $this->db->get_where('tahun_ajar', ['kode' => $data['kode']])->row();
            if (!$exists) {
                $this->db->insert('tahun_ajar', $data);
                echo "✓ Data tahun ajar '{$data['label']}' ditambahkan<br>";
            } else {
                echo "• Data tahun ajar '{$data['label']}' sudah ada<br>";
            }
        }
        
        // Get IDs for batch data
        $tahun_2024 = $this->db->get_where('tahun_ajar', ['kode' => '2024/2025'])->row();
        $tahun_2025 = $this->db->get_where('tahun_ajar', ['kode' => '2025/2026'])->row();
        
        // Insert batch
        $batch_data = [
            ['tahun_ajar_id' => $tahun_2024->id, 'nama_batch' => 'Gelombang 1', 'is_active' => 0, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['tahun_ajar_id' => $tahun_2024->id, 'nama_batch' => 'Gelombang 2', 'is_active' => 0, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['tahun_ajar_id' => $tahun_2025->id, 'nama_batch' => 'Gelombang 1', 'is_active' => 1, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['tahun_ajar_id' => $tahun_2025->id, 'nama_batch' => 'Gelombang 2', 'is_active' => 0, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]
        ];
        
        foreach ($batch_data as $data) {
            $exists = $this->db->get_where('batch', ['tahun_ajar_id' => $data['tahun_ajar_id'], 'nama_batch' => $data['nama_batch']])->row();
            if (!$exists) {
                $this->db->insert('batch', $data);
                echo "✓ Data batch '{$data['nama_batch']}' ditambahkan<br>";
            } else {
                echo "• Data batch '{$data['nama_batch']}' sudah ada<br>";
            }
        }
    }

    /**
     * Helper: Check migration status
     */
    private function check_migration_status() {
        $tables_exist = $this->db->table_exists('tahun_ajar') && $this->db->table_exists('batch');
        
        $columns_exist = false;
        if ($this->db->table_exists('mahasiswa')) {
            $fields = $this->db->field_data('mahasiswa');
            $column_names = array_column($fields, 'name');
            $columns_exist = in_array('tahun_ajar_id', $column_names) && in_array('batch_id', $column_names);
        }
        
        return [
            'tables_exist' => $tables_exist,
            'columns_exist' => $columns_exist
        ];
    }

    /**
     * Helper: Show data summary
     */
    private function show_data_summary() {
        echo "<ul>";
        
        // Count tahun ajar
        $tahun_count = $this->db->count_all('tahun_ajar');
        $tahun_active = $this->db->get_where('tahun_ajar', ['is_active' => 1])->num_rows();
        echo "<li>Tahun Ajar: {$tahun_count} total, {$tahun_active} aktif</li>";
        
        // Count batch
        $batch_count = $this->db->count_all('batch');
        $batch_active = $this->db->get_where('batch', ['is_active' => 1])->num_rows();
        echo "<li>Batch: {$batch_count} total, {$batch_active} aktif</li>";
        
        // Count mahasiswa with new columns
        $mhs_with_tahun = $this->db->where('tahun_ajar_id IS NOT NULL')->count_all_results('mahasiswa');
        $mhs_with_batch = $this->db->where('batch_id IS NOT NULL')->count_all_results('mahasiswa');
        echo "<li>Mahasiswa dengan tahun_ajar_id: {$mhs_with_tahun}</li>";
        echo "<li>Mahasiswa dengan batch_id: {$mhs_with_batch}</li>";
        
        echo "</ul>";
    }
}
