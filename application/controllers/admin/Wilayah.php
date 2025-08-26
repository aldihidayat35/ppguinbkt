<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Wilayah extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Wilayah_model');
        $this->load->library('session');
        $this->load->helper('url');
        $this->load->library('form_validation');
        
        // Cek apakah user sudah login dan merupakan admin
        // if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'admin') {
        //     redirect('DosenAuth/login');
        // }
    }

    /**
     * Halaman utama data wilayah
     */
    public function index() {
        if ($this->session->userdata('role') !== 'admin') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
            redirect('DosenAuth/login');
        }
        
        try {
            $data['wilayah'] = $this->Wilayah_model->get_all();
            $this->load->view('admin/setting/wilayah_index', $data);
        } catch (Exception $e) {
            show_error('Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Halaman add wilayah (alias untuk create page)
     */
    public function add() {
        if ($this->session->userdata('role') !== 'admin') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
            redirect('DosenAuth/login');
        }
        
        $data['title'] = 'Tambah Wilayah';
        $this->load->view('admin/setting/wilayah_create', $data);
    }

    /**
     * Membuat wilayah baru (untuk halaman form)
     */
    public function store() {
        if ($this->session->userdata('role') !== 'admin') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
            redirect('DosenAuth/login');
        }
        
        // Set validation rules
        $this->form_validation->set_rules('provinsi', 'Provinsi', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('kabupaten', 'Kabupaten', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('kecamatan', 'Kecamatan', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('id_kecamatan', 'ID Kecamatan', 'required|trim|max_length[20]|is_unique[wilayah.id_kecamatan]');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Tambah Wilayah';
            $this->load->view('admin/setting/wilayah_create', $data);
            return;
        }

        $data = [
            'provinsi' => trim($this->input->post('provinsi')),
            'kabupaten' => trim($this->input->post('kabupaten')),
            'kecamatan' => trim($this->input->post('kecamatan')),
            'id_kecamatan' => trim($this->input->post('id_kecamatan'))
        ];

        try {
            if ($this->Wilayah_model->create($data)) {
                $this->session->set_flashdata('success', 'Data wilayah berhasil ditambahkan.');
                redirect('admin/wilayah');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan data wilayah.');
                redirect('admin/wilayah/add');
            }
        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'Terjadi kesalahan: ' . $e->getMessage());
            redirect('admin/wilayah/add');
        }
    }

    /**
     * Membuat wilayah baru (untuk AJAX)
     */
    public function create() {
        header('Content-Type: application/json');
        
        if ($this->input->method() !== 'post') {
            echo json_encode([
                'status' => 'error',
                'message' => 'Method tidak diizinkan.'
            ]);
            return;
        }

        // Set validation rules
        $this->form_validation->set_rules('provinsi', 'Provinsi', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('kabupaten', 'Kabupaten', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('kecamatan', 'Kecamatan', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('id_kecamatan', 'ID Kecamatan', 'required|trim|max_length[20]|is_unique[wilayah.id_kecamatan]');

        if ($this->form_validation->run() == FALSE) {
            // Return validation errors as JSON for AJAX
            $errors = validation_errors();
            echo json_encode([
                'status' => 'error',
                'message' => strip_tags($errors)
            ]);
            return;
        }

        $data = [
            'provinsi' => trim($this->input->post('provinsi')),
            'kabupaten' => trim($this->input->post('kabupaten')),
            'kecamatan' => trim($this->input->post('kecamatan')),
            'id_kecamatan' => trim($this->input->post('id_kecamatan'))
        ];

        try {
            // Simpan data
            if ($this->Wilayah_model->create($data)) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Data wilayah berhasil ditambahkan.'
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Gagal menambahkan data wilayah.'
                ]);
            }
        } catch (Exception $e) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Halaman edit wilayah
     */
    public function edit($id) {
        if ($this->session->userdata('role') !== 'admin') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
            redirect('DosenAuth/login');
        }
        
        $data['wilayah'] = $this->Wilayah_model->get_by_id($id);
        
        if (!$data['wilayah']) {
            show_404();
        }
        
        $data['title'] = 'Edit Wilayah';
        $this->load->view('admin/setting/wilayah_edit', $data);
    }

    /**
     * Update data wilayah (untuk halaman form)
     */
    public function update($id) {
        if ($this->session->userdata('role') !== 'admin') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
            redirect('DosenAuth/login');
        }
        
        // Jika method GET, tampilkan form edit
        if ($this->input->method() === 'get') {
            $data['wilayah'] = $this->Wilayah_model->get_by_id($id);
            
            if (!$data['wilayah']) {
                show_404();
            }
            
            $data['title'] = 'Edit Wilayah';
            $this->load->view('admin/setting/wilayah_edit', $data);
            return;
        }
        
        // Set validation rules
        $this->form_validation->set_rules('provinsi', 'Provinsi', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('kabupaten', 'Kabupaten', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('kecamatan', 'Kecamatan', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('id_kecamatan', 'ID Kecamatan', 'required|trim|max_length[20]');

        if ($this->form_validation->run() == FALSE) {
            $data['wilayah'] = $this->Wilayah_model->get_by_id($id);
            $data['title'] = 'Edit Wilayah';
            $this->load->view('admin/setting/wilayah_edit', $data);
            return;
        }

        // Check if id_kecamatan already exists (except for current record)
        $id_kecamatan = trim($this->input->post('id_kecamatan'));
        if ($this->Wilayah_model->check_id_kecamatan_exists($id_kecamatan, $id)) {
            $this->session->set_flashdata('error', 'ID Kecamatan sudah digunakan.');
            redirect('admin/wilayah/edit/' . $id);
            return;
        }

        $data = [
            'provinsi' => trim($this->input->post('provinsi')),
            'kabupaten' => trim($this->input->post('kabupaten')),
            'kecamatan' => trim($this->input->post('kecamatan')),
            'id_kecamatan' => $id_kecamatan
        ];

        try {
            if ($this->Wilayah_model->update($id, $data)) {
                $this->session->set_flashdata('success', 'Data wilayah berhasil diperbarui.');
                redirect('admin/wilayah');
            } else {
                $this->session->set_flashdata('error', 'Gagal memperbarui data wilayah.');
                redirect('admin/wilayah/edit/' . $id);
            }
        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'Terjadi kesalahan: ' . $e->getMessage());
            redirect('admin/wilayah/edit/' . $id);
        }
    }

    /**
     * Update data wilayah (untuk AJAX)
     */
    public function update_ajax() {
        header('Content-Type: application/json');
        
        if ($this->input->method() !== 'post') {
            echo json_encode([
                'status' => 'error',
                'message' => 'Method tidak diizinkan.'
            ]);
            return;
        }

        $id = $this->input->post('id');
        
        if (!$id) {
            echo json_encode([
                'status' => 'error',
                'message' => 'ID tidak ditemukan.'
            ]);
            return;
        }
        
        // Set validation rules
        $this->form_validation->set_rules('provinsi', 'Provinsi', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('kabupaten', 'Kabupaten', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('kecamatan', 'Kecamatan', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('id_kecamatan', 'ID Kecamatan', 'required|trim|max_length[20]');

        if ($this->form_validation->run() == FALSE) {
            $errors = validation_errors();
            echo json_encode([
                'status' => 'error',
                'message' => strip_tags($errors)
            ]);
            return;
        }

        // Check if id_kecamatan already exists (except for current record)
        $id_kecamatan = trim($this->input->post('id_kecamatan'));
        if ($this->Wilayah_model->check_id_kecamatan_exists($id_kecamatan, $id)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'ID Kecamatan sudah digunakan.'
            ]);
            return;
        }

        $data = [
            'provinsi' => trim($this->input->post('provinsi')),
            'kabupaten' => trim($this->input->post('kabupaten')),
            'kecamatan' => trim($this->input->post('kecamatan')),
            'id_kecamatan' => $id_kecamatan
        ];

        try {
            // Update data
            if ($this->Wilayah_model->update($id, $data)) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Data wilayah berhasil diperbarui.'
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Gagal memperbarui data wilayah.'
                ]);
            }
        } catch (Exception $e) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Hapus data wilayah
     */
    public function delete() {
        header('Content-Type: application/json');
        
        if ($this->input->method() !== 'post') {
            echo json_encode([
                'status' => 'error',
                'message' => 'Method tidak diizinkan.'
            ]);
            return;
        }

        $id = $this->input->post('id');
        
        if (!$id) {
            echo json_encode([
                'status' => 'error',
                'message' => 'ID tidak ditemukan.'
            ]);
            return;
        }
        
        try {
            if ($this->Wilayah_model->delete($id)) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Data wilayah berhasil dihapus.'
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Gagal menghapus data wilayah.'
                ]);
            }
        } catch (Exception $e) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Update status wilayah
     */
    public function update_status() {
        header('Content-Type: application/json');
        
        if ($this->input->method() !== 'post') {
            echo json_encode([
                'status' => 'error',
                'message' => 'Method tidak diizinkan.'
            ]);
            return;
        }

        $id = $this->input->post('id');
        $status = $this->input->post('status');
        $keterangan = $this->input->post('keterangan');
        
        if (!$id) {
            echo json_encode([
                'status' => 'error',
                'message' => 'ID tidak ditemukan.'
            ]);
            return;
        }
        
        if (!$status) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Status tidak boleh kosong.'
            ]);
            return;
        }
        
        // Validasi status yang diizinkan
        $allowed_status = ['aktif', 'nonaktif', 'pending'];
        if (!in_array($status, $allowed_status)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Status tidak valid.'
            ]);
            return;
        }
        
        try {
            // Update status di database
            $data = [
                'status' => $status,
                'keterangan' => $keterangan ? trim($keterangan) : null,
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            if ($this->Wilayah_model->update($id, $data)) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Status wilayah berhasil diperbarui.'
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Gagal memperbarui status wilayah.'
                ]);
            }
        } catch (Exception $e) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get data wilayah by ID for AJAX
     */
    public function get_by_id($id) {
        header('Content-Type: application/json');
        
        if (!$id) {
            echo json_encode([
                'status' => 'error',
                'message' => 'ID tidak ditemukan.'
            ]);
            return;
        }
        
        try {
            $wilayah = $this->Wilayah_model->get_by_id($id);
            
            if ($wilayah) {
                echo json_encode([
                    'status' => 'success',
                    'data' => $wilayah
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Data tidak ditemukan.'
                ]);
            }
        } catch (Exception $e) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Custom validation for unique check on update
     */
    public function check_unique_update($value, $params) {
        $id = $params;
        $existing = $this->Wilayah_model->check_id_kecamatan_exists($value, $id);
        
        if ($existing) {
            $this->form_validation->set_message('check_unique_update', 'ID Kecamatan sudah digunakan.');
            return FALSE;
        }
        
        return TRUE;
    }

    /**
     * Halaman import data wilayah
     */
    public function import()
    {
        if ($this->session->userdata('role') !== 'admin') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
            redirect('DosenAuth/login');
        }
        
        $this->load->view('admin/setting/wilayah_import');
    }

    /**
     * Download template CSV untuk import
     */
    public function download_template()
    {
        $filename = 'template_import_wilayah.csv';
        
        // Set headers
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');
        
        // Create output stream
        $output = fopen('php://output', 'w');
        
        // Add BOM for UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Add header
        fputcsv($output, ['ID Kecamatan', 'Provinsi', 'Kabupaten', 'Kecamatan']);
        
        // Add sample data
        $sample_data = [
            ['340101', 'DI Yogyakarta', 'Kota Yogyakarta', 'Gondokusuman'],
            ['340102', 'DI Yogyakarta', 'Kota Yogyakarta', 'Jetis'],
            ['340103', 'DI Yogyakarta', 'Kota Yogyakarta', 'Tegalrejo'],
            ['340201', 'DI Yogyakarta', 'Bantul', 'Bantul'],
            ['340202', 'DI Yogyakarta', 'Bantul', 'Sewon'],
            ['340301', 'DI Yogyakarta', 'Gunungkidul', 'Wonosari'],
            ['340302', 'DI Yogyakarta', 'Gunungkidul', 'Playen'],
            ['340401', 'DI Yogyakarta', 'Kulon Progo', 'Wates'],
            ['340402', 'DI Yogyakarta', 'Kulon Progo', 'Panjatan'],
            ['340501', 'DI Yogyakarta', 'Sleman', 'Mlati']
        ];
        
        foreach ($sample_data as $row) {
            fputcsv($output, $row);
        }
        
        fclose($output);
        exit;
    }

    /**
     * Proses import data dari file CSV/Excel
     */
    public function import_process()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('admin/wilayah/import');
        }
        
        if ($this->session->userdata('role') !== 'admin') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
            redirect('DosenAuth/login');
        }
        
        // Validation
        $config['upload_path'] = './uploads/temp/';
        $config['allowed_types'] = 'csv|xlsx|xls';
        $config['max_size'] = 5120; // 5MB
        $config['file_name'] = 'import_wilayah_' . time();
        
        // Create temp directory if not exists
        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0755, true);
        }
        
        $this->load->library('upload', $config);
        
        if (!$this->upload->do_upload('import_file')) {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect('admin/wilayah/import');
        }
        
        $upload_data = $this->upload->data();
        $file_path = $upload_data['full_path'];
        $import_mode = $this->input->post('import_mode');
        
        try {
            $result = $this->process_csv_file($file_path, $import_mode);
            
            // Delete temporary file
            if (file_exists($file_path)) {
                unlink($file_path);
            }
            
            if ($result['success']) {
                $message = "Import berhasil! ";
                $message .= "Berhasil: {$result['success_count']}, ";
                $message .= "Gagal: {$result['error_count']}, ";
                $message .= "Duplikat: {$result['duplicate_count']}";
                
                $this->session->set_flashdata('success', $message);
            } else {
                $this->session->set_flashdata('error', $result['message']);
            }
            
        } catch (Exception $e) {
            // Delete temporary file
            if (file_exists($file_path)) {
                unlink($file_path);
            }
            $this->session->set_flashdata('error', 'Error: ' . $e->getMessage());
        }
        
        redirect('admin/wilayah/import');
    }

    /**
     * Proses file CSV untuk import
     */
    private function process_csv_file($file_path, $import_mode = 'insert')
    {
        $result = [
            'success' => false,
            'message' => '',
            'success_count' => 0,
            'error_count' => 0,
            'duplicate_count' => 0,
            'errors' => []
        ];
        
        // Convert Excel to CSV if needed
        $csv_path = $this->convert_to_csv($file_path);
        
        if (!file_exists($csv_path)) {
            throw new Exception('File tidak dapat diproses');
        }
        
        $handle = fopen($csv_path, 'r');
        if (!$handle) {
            throw new Exception('Tidak dapat membaca file');
        }
        
        $row_number = 0;
        $header_skipped = false;
        
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            $row_number++;
            
            // Skip header row
            if (!$header_skipped) {
                $header_skipped = true;
                continue;
            }
            
            // Skip empty rows
            if (empty(array_filter($data))) {
                continue;
            }
            
            // Validate column count
            if (count($data) < 4) {
                $result['errors'][] = "Baris $row_number: Kolom tidak lengkap";
                $result['error_count']++;
                continue;
            }
            
            $wilayah_data = [
                'id_kecamatan' => trim($data[0]),
                'provinsi' => trim($data[1]),
                'kabupaten' => trim($data[2]),
                'kecamatan' => trim($data[3])
            ];
            
            // Validate required fields
            if (empty($wilayah_data['id_kecamatan']) || 
                empty($wilayah_data['provinsi']) || 
                empty($wilayah_data['kabupaten']) || 
                empty($wilayah_data['kecamatan'])) {
                $result['errors'][] = "Baris $row_number: Data tidak lengkap";
                $result['error_count']++;
                continue;
            }
            
            // Check if data already exists
            $existing = $this->Wilayah_model->get_by_id_kecamatan($wilayah_data['id_kecamatan']);
            
            if ($existing) {
                if ($import_mode === 'insert') {
                    $result['duplicate_count']++;
                    continue;
                } else {
                    // Update existing data
                    if ($this->Wilayah_model->update($existing->id, $wilayah_data)) {
                        $result['success_count']++;
                    } else {
                        $result['errors'][] = "Baris $row_number: Gagal update data";
                        $result['error_count']++;
                    }
                }
            } else {
                // Insert new data
                if ($this->Wilayah_model->create($wilayah_data)) {
                    $result['success_count']++;
                } else {
                    $result['errors'][] = "Baris $row_number: Gagal insert data";
                    $result['error_count']++;
                }
            }
        }
        
        fclose($handle);
        
        // Clean up converted CSV file if different from original
        if ($csv_path !== $file_path && file_exists($csv_path)) {
            unlink($csv_path);
        }
        
        $result['success'] = ($result['success_count'] > 0 || $result['duplicate_count'] > 0);
        
        if (!empty($result['errors'])) {
            $result['message'] = implode('; ', array_slice($result['errors'], 0, 5));
            if (count($result['errors']) > 5) {
                $result['message'] .= ' dan ' . (count($result['errors']) - 5) . ' error lainnya';
            }
        }
        
        return $result;
    }

    /**
     * Convert Excel file to CSV
     */
    private function convert_to_csv($file_path)
    {
        $file_info = pathinfo($file_path);
        $extension = strtolower($file_info['extension']);
        
        if ($extension === 'csv') {
            return $file_path;
        }
        
        // For Excel files, we'll create a simple converter
        if (in_array($extension, ['xlsx', 'xls'])) {
            $csv_path = $file_info['dirname'] . '/' . $file_info['filename'] . '.csv';
            
            try {
                if ($extension === 'xlsx') {
                    $csv_path = $this->simple_xlsx_to_csv($file_path);
                } else {
                    // For .xls files, copy as is and try to parse as CSV
                    copy($file_path, $csv_path);
                }
                
                return $csv_path;
            } catch (Exception $e) {
                throw new Exception('Tidak dapat mengkonversi file Excel. Gunakan format CSV untuk hasil terbaik.');
            }
        }
        
        throw new Exception('Format file tidak didukung');
    }

    /**
     * Simple XLSX to CSV converter
     */
    private function simple_xlsx_to_csv($xlsx_path)
    {
        $csv_path = str_replace('.xlsx', '.csv', $xlsx_path);
        
        // Try to extract data using ZIP functions (XLSX is basically a ZIP file)
        $zip = new ZipArchive();
        if ($zip->open($xlsx_path) === TRUE) {
            // Read shared strings
            $shared_strings = [];
            $shared_strings_xml = $zip->getFromName('xl/sharedStrings.xml');
            if ($shared_strings_xml) {
                $xml = simplexml_load_string($shared_strings_xml);
                foreach ($xml->si as $si) {
                    $shared_strings[] = (string)$si->t;
                }
            }
            
            // Read worksheet data
            $worksheet_xml = $zip->getFromName('xl/worksheets/sheet1.xml');
            if ($worksheet_xml) {
                $xml = simplexml_load_string($worksheet_xml);
                $csv_data = [];
                
                foreach ($xml->sheetData->row as $row) {
                    $row_data = [];
                    foreach ($row->c as $cell) {
                        $value = '';
                        if (isset($cell->v)) {
                            if (isset($cell['t']) && $cell['t'] == 's') {
                                // Shared string
                                $index = (int)$cell->v;
                                $value = isset($shared_strings[$index]) ? $shared_strings[$index] : '';
                            } else {
                                $value = (string)$cell->v;
                            }
                        }
                        $row_data[] = $value;
                    }
                    $csv_data[] = $row_data;
                }
                
                // Write to CSV
                $handle = fopen($csv_path, 'w');
                foreach ($csv_data as $row) {
                    fputcsv($handle, $row);
                }
                fclose($handle);
                
                $zip->close();
                return $csv_path;
            }
        }
        
        // If ZIP method fails, throw exception
        throw new Exception('Tidak dapat memproses file XLSX. Silakan konversi ke CSV terlebih dahulu.');
    }
}
