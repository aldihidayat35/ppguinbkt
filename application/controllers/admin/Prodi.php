<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Prodi extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Prodi_model');
        $this->load->library('session');
        $this->load->helper('url');
        $this->load->library('form_validation');
        
        // Cek apakah user sudah login dan merupakan admin
        // if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'admin') {
        //     redirect('DosenAuth/login');
        // }
    }

    /**
     * Halaman utama data prodi
     */
    public function index() {
        if ($this->session->userdata('role') !== 'admin') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
            redirect('DosenAuth/login');
        }
        
        try {
            $data['prodi'] = $this->Prodi_model->get_all();
            $this->load->view('admin/setting/prodi_index', $data);
        } catch (Exception $e) {
            show_error('Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Halaman add prodi (alias untuk create page)
     */
    public function add() {
        if ($this->session->userdata('role') !== 'admin') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
            redirect('DosenAuth/login');
        }
        
        $data['title'] = 'Tambah Prodi';
        $this->load->view('admin/setting/prodi_create', $data);
    }

    /**
     * Membuat prodi baru (untuk halaman form)
     */
    public function store() {
        if ($this->session->userdata('role') !== 'admin') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
            redirect('DosenAuth/login');
        }
        
        // Set validation rules
        $this->form_validation->set_rules('kampus', 'Kampus', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('kode_pt', 'Kode PT', 'required|trim|max_length[20]');
        $this->form_validation->set_rules('program_studi', 'Program Studi', 'required|trim|max_length[200]');
        $this->form_validation->set_rules('jenjang', 'Jenjang', 'required|trim|max_length[50]');
        $this->form_validation->set_rules('kode_prodi', 'Kode Prodi', 'required|trim|max_length[20]');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Tambah Prodi';
            $this->load->view('admin/setting/prodi_create', $data);
            return;
        }

        $data = [
            'kampus' => trim($this->input->post('kampus')),
            'kode_pt' => trim($this->input->post('kode_pt')),
            'program_studi' => trim($this->input->post('program_studi')),
            'jenjang' => trim($this->input->post('jenjang')),
            'kode_prodi' => trim($this->input->post('kode_prodi'))
        ];

        try {
            if ($this->Prodi_model->create($data)) {
                $this->session->set_flashdata('success', 'Data prodi berhasil ditambahkan.');
                redirect('admin/prodi');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan data prodi.');
                redirect('admin/prodi/add');
            }
        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'Terjadi kesalahan: ' . $e->getMessage());
            redirect('admin/prodi/add');
        }
    }

    /**
     * Membuat prodi baru (untuk AJAX)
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
        $this->form_validation->set_rules('kampus', 'Kampus', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('kode_pt', 'Kode PT', 'required|trim|max_length[20]');
        $this->form_validation->set_rules('program_studi', 'Program Studi', 'required|trim|max_length[200]');
        $this->form_validation->set_rules('jenjang', 'Jenjang', 'required|trim|max_length[50]');
        $this->form_validation->set_rules('kode_prodi', 'Kode Prodi', 'required|trim|max_length[20]|is_unique[prodi.kode_prodi]');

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
            'kampus' => trim($this->input->post('kampus')),
            'kode_pt' => trim($this->input->post('kode_pt')),
            'program_studi' => trim($this->input->post('program_studi')),
            'jenjang' => trim($this->input->post('jenjang')),
            'kode_prodi' => trim($this->input->post('kode_prodi'))
        ];

        try {
            // Simpan data
            if ($this->Prodi_model->create($data)) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Data prodi berhasil ditambahkan.'
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Gagal menambahkan data prodi.'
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
     * Halaman edit prodi
     */
    public function edit($id) {
        if ($this->session->userdata('role') !== 'admin') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
            redirect('DosenAuth/login');
        }
        
        $data['prodi'] = $this->Prodi_model->get_by_id($id);
        
        if (!$data['prodi']) {
            show_404();
        }
        
        $data['title'] = 'Edit Prodi';
        $this->load->view('admin/setting/prodi_edit', $data);
    }

    /**
     * Update data prodi (untuk halaman form)
     */
    public function update($id) {
        if ($this->session->userdata('role') !== 'admin') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
            redirect('DosenAuth/login');
        }
        
        // Jika method GET, tampilkan form edit
        if ($this->input->method() === 'get') {
            $data['prodi'] = $this->Prodi_model->get_by_id($id);
            
            if (!$data['prodi']) {
                show_404();
            }
            
            $data['title'] = 'Edit Prodi';
            $this->load->view('admin/setting/prodi_edit', $data);
            return;
        }
        
        // Set validation rules
        $this->form_validation->set_rules('kampus', 'Kampus', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('kode_pt', 'Kode PT', 'required|trim|max_length[20]');
        $this->form_validation->set_rules('program_studi', 'Program Studi', 'required|trim|max_length[200]');
        $this->form_validation->set_rules('jenjang', 'Jenjang', 'required|trim|max_length[50]');
        $this->form_validation->set_rules('kode_prodi', 'Kode Prodi', 'required|trim|max_length[20]');

        if ($this->form_validation->run() == FALSE) {
            $data['prodi'] = $this->Prodi_model->get_by_id($id);
            $data['title'] = 'Edit Prodi';
            $this->load->view('admin/setting/prodi_edit', $data);
            return;
        }

        $data = [
            'kampus' => trim($this->input->post('kampus')),
            'kode_pt' => trim($this->input->post('kode_pt')),
            'program_studi' => trim($this->input->post('program_studi')),
            'jenjang' => trim($this->input->post('jenjang')),
            'kode_prodi' => trim($this->input->post('kode_prodi'))
        ];

        try {
            if ($this->Prodi_model->update($id, $data)) {
                $this->session->set_flashdata('success', 'Data prodi berhasil diperbarui.');
                redirect('admin/prodi');
            } else {
                $this->session->set_flashdata('error', 'Gagal memperbarui data prodi.');
                redirect('admin/prodi/edit/' . $id);
            }
        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'Terjadi kesalahan: ' . $e->getMessage());
            redirect('admin/prodi/edit/' . $id);
        }
    }

    /**
     * Update data prodi (untuk AJAX)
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
        $this->form_validation->set_rules('kampus', 'Kampus', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('kode_pt', 'Kode PT', 'required|trim|max_length[20]');
        $this->form_validation->set_rules('program_studi', 'Program Studi', 'required|trim|max_length[200]');
        $this->form_validation->set_rules('jenjang', 'Jenjang', 'required|trim|max_length[50]');
        $this->form_validation->set_rules('kode_prodi', 'Kode Prodi', 'required|trim|max_length[20]');

        if ($this->form_validation->run() == FALSE) {
            $errors = validation_errors();
            echo json_encode([
                'status' => 'error',
                'message' => strip_tags($errors)
            ]);
            return;
        }

        $data = [
            'kampus' => trim($this->input->post('kampus')),
            'kode_pt' => trim($this->input->post('kode_pt')),
            'program_studi' => trim($this->input->post('program_studi')),
            'jenjang' => trim($this->input->post('jenjang')),
            'kode_prodi' => trim($this->input->post('kode_prodi'))
        ];

        try {
            // Update data
            if ($this->Prodi_model->update($id, $data)) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Data prodi berhasil diperbarui.'
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Gagal memperbarui data prodi.'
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
     * Hapus data prodi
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
            // Check if record exists
            $prodi = $this->Prodi_model->get_by_id($id);
            if (!$prodi) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Data prodi tidak ditemukan.'
                ]);
                return;
            }

            // Delete data
            if ($this->Prodi_model->delete($id)) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Data prodi berhasil dihapus.'
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Gagal menghapus data prodi.'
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
     * Get data prodi by ID untuk AJAX
     */
    public function get_by_id($id) {
        header('Content-Type: application/json');
        
        try {
            $prodi = $this->Prodi_model->get_by_id($id);
            
            if ($prodi) {
                echo json_encode([
                    'status' => 'success',
                    'data' => $prodi
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Data prodi tidak ditemukan.'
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
     * Halaman import data prodi
     */
    public function import() {
        if ($this->session->userdata('role') !== 'admin') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
            redirect('DosenAuth/login');
        }
        
        $data['title'] = 'Import Data Prodi';
        $this->load->view('admin/setting/prodi_import', $data);
    }

    /**
     * Download template Excel untuk import
     */
    public function download_template() {
        if ($this->session->userdata('role') !== 'admin') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
            redirect('DosenAuth/login');
        }
        
        // Create CSV content
        $csv_content = "Kampus,Kode PT,Program Studi,Jenjang,Kode Prodi\n";
        $csv_content .= "UIN Sunan Kalijaga,001002,Teknik Informatika,S1,55201\n";
        $csv_content .= "UIN Sunan Kalijaga,001002,Sistem Informasi,S1,57401\n";
        $csv_content .= "UIN Sunan Kalijaga,001002,Manajemen Informatika,D3,55301\n";
        $csv_content .= "UIN Sunan Kalijaga,001002,Pendidikan Profesi Guru,Profesi,86301\n";
        $csv_content .= "UIN Sunan Kalijaga,001002,Spesialis Ilmu Kesehatan,Spesialis,91201\n";
        
        // Set headers for download
        $filename = 'template_import_prodi_' . date('Y-m-d') . '.csv';
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
        header('Expires: 0');
        
        echo $csv_content;
        exit;
    }

    /**
     * Process import data dari file
     */
    public function import_process() {
        if ($this->session->userdata('role') !== 'admin') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
            redirect('DosenAuth/login');
        }
        
        try {
            // Check if file was uploaded
            if (!isset($_FILES['import_file']) || $_FILES['import_file']['error'] !== UPLOAD_ERR_OK) {
                $this->session->set_flashdata('error', 'File tidak ditemukan atau terjadi kesalahan saat upload.');
                redirect('admin/prodi/import');
                return;
            }
            
            $file = $_FILES['import_file'];
            $import_mode = $this->input->post('import_mode') ?: 'insert_all';
            
            // Validate file size (5MB max)
            $max_size = 5 * 1024 * 1024;
            if ($file['size'] > $max_size) {
                $this->session->set_flashdata('error', 'Ukuran file terlalu besar. Maksimal 5MB.');
                redirect('admin/prodi/import');
                return;
            }
            
            // Get file extension
            $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed_extensions = ['csv'];
            
            if (!in_array($file_extension, $allowed_extensions)) {
                $this->session->set_flashdata('error', 'Format file tidak didukung. Gunakan .csv (untuk Excel: Save As CSV dulu)');
                redirect('admin/prodi/import');
                return;
            }
            
            // Process the file
            $result = $this->process_csv_file($file['tmp_name'], $import_mode);
            
            if ($result['success']) {
                $message = "Import berhasil! ";
                
                // Detail counting untuk mode insert_all
                $message .= "Berhasil menambahkan: {$result['success_count']} data baru";
                
                // Add processing info
                if (isset($result['actual_processed']) && isset($result['total_rows'])) {
                    $message .= " (Diproses: {$result['actual_processed']} dari {$result['total_rows']} baris)";
                }
                
                if ($result['error_count'] > 0) {
                    $message .= ", Error: {$result['error_count']} data";
                }
                
                $message .= ".";
                
                if (!empty($result['errors'])) {
                    $message .= " Detail error: " . implode('; ', array_slice($result['errors'], 0, 3));
                    if (count($result['errors']) > 3) {
                        $message .= " dan " . (count($result['errors']) - 3) . " error lainnya.";
                    }
                }
                
                // Add mode information
                $message .= " (Mode: Semua data sebagai entri baru - Kode prodi duplikat diizinkan)";
                
                $this->session->set_flashdata('success', $message);
            } else {
                $this->session->set_flashdata('error', $result['message']);
            }
            
        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
        
        redirect('admin/prodi/import');
    }

    /**
     * Process CSV file
     */
    private function process_csv_file($file_path, $import_mode) {
        $success_count = 0;
        $error_count = 0;
        $errors = [];
        $row_number = 0;
        $actual_processed = 0;
        
        if (($handle = fopen($file_path, "r")) !== FALSE) {
            // Skip header row
            $header = fgetcsv($handle);
            
            // Validate header format
            if (!$this->validate_csv_header($header)) {
                return [
                    'success' => false,
                    'message' => 'Format header CSV tidak sesuai. Header yang diharapkan: Kampus, Kode PT, Program Studi, Jenjang, Kode Prodi'
                ];
            }
            
            while (($data = fgetcsv($handle)) !== FALSE) {
                $row_number++;
                
                // Skip empty rows
                if (empty(array_filter($data))) {
                    continue;
                }
                
                // Validate required columns
                if (count($data) < 5) {
                    $errors[] = "Baris {$row_number}: Data tidak lengkap (butuh 5 kolom)";
                    $error_count++;
                    continue;
                }
                
                $prodi_data = [
                    'kampus' => trim($data[0]),
                    'kode_pt' => trim($data[1]),
                    'program_studi' => trim($data[2]),
                    'jenjang' => trim($data[3]),
                    'kode_prodi' => trim($data[4])
                ];
                
                // Debug: Log data mapping untuk troubleshooting
                log_message('debug', 'Import row ' . $row_number . ': ' . json_encode($prodi_data));
                
                // Validate required fields
                if (empty($prodi_data['kampus']) || empty($prodi_data['kode_pt']) || 
                    empty($prodi_data['program_studi']) || empty($prodi_data['jenjang']) || 
                    empty($prodi_data['kode_prodi'])) {
                    $errors[] = "Baris {$row_number}: Ada field yang kosong";
                    $error_count++;
                    continue;
                }
                
                // Additional validation: Check if kode_prodi looks valid (not too long or contains invalid chars)
                if (strlen($prodi_data['kode_prodi']) > 20) {
                    $errors[] = "Baris {$row_number}: Kode prodi terlalu panjang (max 20 karakter): " . substr($prodi_data['kode_prodi'], 0, 30) . "...";
                    $error_count++;
                    continue;
                }
                
                // Check if program_studi accidentally mapped to kode_prodi
                if (strlen($prodi_data['kode_prodi']) > 10 && strpos($prodi_data['kode_prodi'], ' ') !== false) {
                    $errors[] = "Baris {$row_number}: Kode prodi terlihat seperti nama program studi. Periksa urutan kolom CSV.";
                    $error_count++;
                    continue;
                }
                
                // Validate jenjang - remove strict validation, allow any text
                // Just check if not empty (already checked above)
                // No specific validation for flexibility
                
                // Trim and clean jenjang
                $prodi_data['jenjang'] = trim($prodi_data['jenjang']);
                
                // Process data - selalu insert sebagai data baru
                try {
                    // Insert sebagai data baru (tidak ada pengecekan duplikat)
                    if ($this->Prodi_model->create_without_duplicate_check($prodi_data)) {
                        $success_count++;
                        $actual_processed++;
                    } else {
                        $errors[] = "Baris {$row_number}: Gagal insert data dengan kode prodi {$prodi_data['kode_prodi']}";
                        $error_count++;
                    }
                } catch (Exception $e) {
                    // Handle database errors
                    $error_msg = $e->getMessage();
                    $errors[] = "Baris {$row_number}: Database error - {$error_msg}";
                    $error_count++;
                }
            }
            fclose($handle);
        } else {
            return [
                'success' => false,
                'message' => 'Tidak dapat membaca file CSV'
            ];
        }
        
        return [
            'success' => true,
            'success_count' => $success_count,
            'error_count' => $error_count,
            'actual_processed' => $actual_processed,
            'total_rows' => $row_number,
            'errors' => $errors
        ];
    }
    
    /**
     * Validate CSV header format
     */
    private function validate_csv_header($header) {
        $expected_headers = ['Kampus', 'Kode PT', 'Program Studi', 'Jenjang', 'Kode Prodi'];
        
        if (count($header) < 5) {
            return false;
        }
        
        // Normalize header values (trim and case insensitive)
        $normalized_header = array_map(function($h) {
            return trim(strtolower($h));
        }, $header);
        
        $normalized_expected = array_map(function($h) {
            return trim(strtolower($h));
        }, $expected_headers);
        
        // Check if first 5 columns match expected headers
        for ($i = 0; $i < 5; $i++) {
            if ($normalized_header[$i] !== $normalized_expected[$i]) {
                return false;
            }
        }
        
        return true;
    }
}
