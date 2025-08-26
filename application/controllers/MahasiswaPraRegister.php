<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MahasiswaPraRegister extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Mahasiswa_model');
        $this->load->model('TahunAjar_model');
        $this->load->model('Batch_model');
        $this->load->library('session');
        $this->load->library('form_validation');
        $this->load->helper('url');
        $this->load->helper('form');
        
        // Load SimpleXLSX library
        require_once APPPATH . 'third_party/SimpleXLSX.php';
        
        // Check admin access
        if ($this->session->userdata('role') !== 'admin') {
            redirect('login');
        }
    }

    /**
     * Halaman utama - daftar mahasiswa yang belum mengisi lapor diri
     */
    public function index() {
        // Ambil filter dari parameter GET
        $tahun_ajar_id = $this->input->get('tahun_ajar_id');
        $batch_id = $this->input->get('batch_id');
        
        // Data untuk filter
        $data['tahun_ajar_list'] = $this->TahunAjar_model->get_all();
        $data['batch_list'] = $this->Batch_model->get_all();
        
        // Ambil konfigurasi aktif
        $data['active_config'] = $this->get_active_config();
        
        // Ambil mahasiswa pra-register (belum mengisi lapor diri)
        $data['mahasiswa'] = $this->get_pra_register_mahasiswa($tahun_ajar_id, $batch_id);
        
        // Data untuk view
        $data['selected_tahun_ajar'] = $tahun_ajar_id;
        $data['selected_batch'] = $batch_id;
        
        $this->load->view('Mahasiswa/pra_register', $data);
    }

    /**
     * Form untuk menambah mahasiswa pra-register baru
     */
    public function create() {
        if ($this->input->method() === 'post') {
            $this->process_create();
        } else {
            // Ambil data untuk form
            $data['active_config'] = $this->get_active_config();
            
            $this->load->view('Mahasiswa/pra_register_form', $data);
        }
    }

    /**
     * Proses pembuatan mahasiswa pra-register baru
     */
    private function process_create() {
        $nik = $this->input->post('nik');
        $nama = $this->input->post('nama');
        
        // Validasi input
        if (empty($nik) || empty($nama)) {
            $this->session->set_flashdata('error', 'NIK dan Nama wajib diisi');
            redirect('MahasiswaPraRegister/create');
            return;
        }
        
        // Cek apakah NIK sudah ada
        $existing = $this->db->get_where('mahasiswa', ['nik' => $nik])->row();
        if ($existing) {
            $this->session->set_flashdata('error', 'NIK sudah terdaftar dalam sistem');
            redirect('MahasiswaPraRegister/create');
            return;
        }
        
        // Ambil konfigurasi aktif untuk default tahun ajar dan batch (untuk referensi saja)
        $active_config = $this->get_active_config();
        
        // Data untuk insert
        $data = [
            'nik' => $nik,
            'nama' => $nama,
            'password' => password_hash($nik, PASSWORD_DEFAULT), // Password default menggunakan NIK
            'status' => 'Belum Mendaftar', // Status khusus untuk pra-register
            'step' => 0,
            
            // Field wajib dengan nilai default sementara
            'nomor_akun_siaga_npk' => '',
            'kategori_ppg' => 'Mengajar di sekolah umum',
            'jenis_tempat_mengajar' => 'SD/MI',
            'tempat_lahir' => '',
            'tanggal_lahir' => '1990-01-01',
            'alamat' => '',
            'nama_sekolah' => '',
            'email' => '',
            'nomor_hp' => '',
            'status_pernikahan' => 'Belum Menikah',
            'tahun_lulus_pretest' => date('Y'),
            'mapel_diampu' => '',
            'status_kepegawaian' => 'Guru Tidak Tetap',
            'tmt_mengajar' => '2020-01-01',
            'lama_mengajar' => 1,
            'nama_ayah' => '',
            'nama_ibu' => '',
            'scan_ijazah_s1' => '',
            'scan_sk_mengajar' => '',
            'scan_pakta_integritas' => '',
            'scan_surat_izin_belajar' => '',
            'scan_penyetaraan_ijazah' => '',
            'foto_ktp' => '',
            'kode_pt' => '',
            'kode_ps' => '',
            'mhs_tahun' => (int)date('Y')
        ];
        
        // Insert ke database
        $insert_result = $this->db->insert('mahasiswa', $data);
        
        if ($insert_result) {
            $this->session->set_flashdata('success', 'Mahasiswa pra-register berhasil ditambahkan');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan mahasiswa pra-register');
        }
        
        redirect('MahasiswaPraRegister');
    }

    /**
     * Hapus mahasiswa pra-register
     */
    public function delete($id) {
        $mahasiswa = $this->db->get_where('mahasiswa', ['id' => $id])->row();
        
        if (!$mahasiswa) {
            $this->session->set_flashdata('error', 'Mahasiswa tidak ditemukan');
            redirect('MahasiswaPraRegister');
            return;
        }
        
        // Hanya bisa hapus mahasiswa dengan status "Belum Mendaftar"
        if ($mahasiswa->status !== 'Belum Mendaftar') {
            $this->session->set_flashdata('error', 'Hanya mahasiswa dengan status "Belum Mendaftar" yang dapat dihapus');
            redirect('MahasiswaPraRegister');
            return;
        }
        
        $delete_result = $this->db->delete('mahasiswa', ['id' => $id]);
        
        if ($delete_result) {
            $this->session->set_flashdata('success', 'Mahasiswa pra-register berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus mahasiswa pra-register');
        }
        
        redirect('MahasiswaPraRegister');
    }

    /**
     * Hapus multiple mahasiswa pra-register (AJAX)
     */
    public function delete_multiple() {
        header('Content-Type: application/json');
        
        if ($this->input->method() !== 'post') {
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }
        
        $ids = $this->input->post('ids');
        
        if (empty($ids) || !is_array($ids)) {
            echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
            return;
        }
        
        // Validasi bahwa semua mahasiswa memiliki status "Belum Mendaftar"
        $this->db->where_in('id', $ids);
        $this->db->where('status !=', 'Belum Mendaftar');
        $invalid_status = $this->db->get('mahasiswa')->result();
        
        if (!empty($invalid_status)) {
            echo json_encode([
                'success' => false, 
                'message' => 'Beberapa mahasiswa tidak dapat dihapus karena sudah dalam proses mendaftar'
            ]);
            return;
        }
        
        // Hapus mahasiswa
        $this->db->where_in('id', $ids);
        $delete_result = $this->db->delete('mahasiswa');
        
        if ($delete_result) {
            $affected_rows = $this->db->affected_rows();
            echo json_encode([
                'success' => true, 
                'message' => "Berhasil menghapus {$affected_rows} mahasiswa pra-register"
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menghapus data']);
        }
    }

    /**
     * Form edit mahasiswa pra-register
     */
    public function edit($id) {
        // Get mahasiswa with tahun ajar and batch information
        $this->db->select('mahasiswa.*, 
                          tahun_ajar.label AS tahun_ajar_label,
                          batch.nama_batch AS batch_nama');
        $this->db->from('mahasiswa');
        $this->db->join('tahun_ajar', 'tahun_ajar.id = mahasiswa.tahun_ajar_id', 'left');
        $this->db->join('batch', 'batch.id = mahasiswa.batch_id', 'left');
        $this->db->where('mahasiswa.id', $id);
        $mahasiswa = $this->db->get()->row();
        
        if (!$mahasiswa) {
            $this->session->set_flashdata('error', 'Mahasiswa tidak ditemukan');
            redirect('MahasiswaPraRegister');
            return;
        }
        
        // Data untuk form
        $data['mahasiswa'] = $mahasiswa;
        
        $this->load->view('Mahasiswa/pra_register_edit', $data);
    }

    /**
     * Update mahasiswa pra-register
     */
    public function update($id) {
        $mahasiswa = $this->db->get_where('mahasiswa', ['id' => $id])->row();
        
        if (!$mahasiswa) {
            $this->session->set_flashdata('error', 'Mahasiswa tidak ditemukan');
            redirect('MahasiswaPraRegister');
            return;
        }
        
        // Validasi input
        $this->load->library('form_validation');
        
        $this->form_validation->set_rules('nik', 'NIK', 'required|exact_length[16]|numeric');
        $this->form_validation->set_rules('nama', 'Nama', 'required|max_length[255]');
        $this->form_validation->set_rules('password', 'Password', 'min_length[6]');
        $this->form_validation->set_rules('password_confirm', 'Konfirmasi Password', 'matches[password]');
        
        if ($this->form_validation->run() == FALSE) {
            // Kembali ke form dengan error
            // Get mahasiswa with tahun ajar and batch information for the form
            $this->db->select('mahasiswa.*, 
                              tahun_ajar.label AS tahun_ajar_label,
                              batch.nama_batch AS batch_nama');
            $this->db->from('mahasiswa');
            $this->db->join('tahun_ajar', 'tahun_ajar.id = mahasiswa.tahun_ajar_id', 'left');
            $this->db->join('batch', 'batch.id = mahasiswa.batch_id', 'left');
            $this->db->where('mahasiswa.id', $id);
            $data['mahasiswa'] = $this->db->get()->row();
            
            $this->load->view('Mahasiswa/pra_register_edit', $data);
            return;
        }
        
        $nik = $this->input->post('nik');
        
        // Cek duplikat NIK (kecuali untuk mahasiswa yang sedang diedit)
        $this->db->where('nik', $nik);
        $this->db->where('id !=', $id);
        $existing = $this->db->get('mahasiswa')->row();
        
        if ($existing) {
            $this->session->set_flashdata('error', 'NIK sudah digunakan oleh mahasiswa lain');
            redirect('MahasiswaPraRegister/edit/' . $id);
            return;
        }
        
        // Data untuk update
        $data = [
            'nik' => $nik,
            'nama' => $this->input->post('nama')
        ];
        
        // Update password jika diisi
        $password = $this->input->post('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }
        
        $update_result = $this->db->where('id', $id)->update('mahasiswa', $data);
        
        if ($update_result) {
            $this->session->set_flashdata('success', 'Data mahasiswa berhasil diperbarui');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui data mahasiswa');
        }
        
        redirect('MahasiswaPraRegister');
    }

    /**
     * AJAX endpoint untuk mendapatkan batch berdasarkan tahun ajar
     */
    public function get_batches_by_tahun_ajar() {
        header('Content-Type: application/json');
        
        $tahun_ajar_id = $this->input->post('tahun_ajar_id');
        
        if (!$tahun_ajar_id) {
            echo json_encode(['success' => false, 'message' => 'Tahun ajar ID tidak valid']);
            return;
        }
        
        $batches = $this->db->get_where('batch', ['tahun_ajar_id' => $tahun_ajar_id])->result();
        
        echo json_encode([
            'success' => true,
            'data' => $batches
        ]);
    }

    /**
     * Reset password mahasiswa (kembali ke NIK)
     */
    public function reset_password($id) {
        $mahasiswa = $this->db->get_where('mahasiswa', ['id' => $id])->row();
        
        if (!$mahasiswa) {
            $this->session->set_flashdata('error', 'Mahasiswa tidak ditemukan');
            redirect('MahasiswaPraRegister');
            return;
        }
        
        $data = [
            'password' => password_hash($mahasiswa->nik, PASSWORD_DEFAULT)
        ];
        
        $update_result = $this->db->where('id', $id)->update('mahasiswa', $data);
        
        if ($update_result) {
            $this->session->set_flashdata('success', 'Password berhasil direset ke NIK');
        } else {
            $this->session->set_flashdata('error', 'Gagal reset password');
        }
        
        redirect('MahasiswaPraRegister');
    }

    /**
     * Ambil mahasiswa yang belum mengisi lapor diri
     */
    private function get_pra_register_mahasiswa($tahun_ajar_id = null, $batch_id = null) {
        $this->db->select('mahasiswa.*, 
                          tahun_ajar.label AS tahun_ajar_label,
                          batch.nama_batch AS batch_nama');
        $this->db->from('mahasiswa');
        $this->db->join('tahun_ajar', 'tahun_ajar.id = mahasiswa.tahun_ajar_id', 'left');
        $this->db->join('batch', 'batch.id = mahasiswa.batch_id', 'left');
        
        // Hanya mahasiswa yang belum mengisi lapor diri
        $this->db->where_in('mahasiswa.status', ['Belum Mendaftar', 'Proses Mendaftar']);
        $this->db->where('mahasiswa.step <=', 1); // Belum selesai mengisi form
        
        // **FILTER UTAMA: Hanya tampilkan mahasiswa yang belum memiliki NPK**
        $this->db->group_start();
        $this->db->where('mahasiswa.nomor_akun_siaga_npk IS NULL');
        $this->db->or_where('mahasiswa.nomor_akun_siaga_npk', '');
        $this->db->or_where('mahasiswa.nomor_akun_siaga_npk', null);
        $this->db->group_end();
        
        // Filter berdasarkan tahun ajar
        if ($tahun_ajar_id) {
            $this->db->where('mahasiswa.tahun_ajar_id', $tahun_ajar_id);
        }
        
        // Filter berdasarkan batch
        if ($batch_id) {
            $this->db->where('mahasiswa.batch_id', $batch_id);
        }
        
        $this->db->order_by('mahasiswa.id', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Ambil konfigurasi aktif
     */
    private function get_active_config() {
        // Cek apakah Batch_model punya method get_active_configuration
        if (method_exists($this->Batch_model, 'get_active_configuration')) {
            return $this->Batch_model->get_active_configuration();
        }
        
        // Fallback: ambil dari masing-masing model
        $active_tahun_ajar = $this->TahunAjar_model->get_active();
        $active_batch = $this->Batch_model->get_active();
        
        if ($active_tahun_ajar && $active_batch) {
            return (object) [
                'tahun_ajar_id' => $active_tahun_ajar->id,
                'batch_id' => $active_batch->id,
                'tahun_ajar_label' => $active_tahun_ajar->label,
                'nama_batch' => $active_batch->nama_batch
            ];
        }
        
        return null;
    }

    /**
     * AJAX endpoint untuk filter batch berdasarkan tahun ajar
     */
    public function get_batch_by_tahun_ajar() {
        $tahun_ajar_id = $this->input->post('tahun_ajar_id');
        
        if ($tahun_ajar_id) {
            $batches = $this->db->get_where('batch', ['tahun_ajar_id' => $tahun_ajar_id])->result();
            echo json_encode($batches);
        } else {
            echo json_encode([]);
        }
    }

    /**
     * Halaman import mahasiswa pra register
     */
    public function import() {
        $this->load->view('Mahasiswa/pra_register_import');
    }

    /**
     * Download template Excel untuk import
     */
    public function download_template() {
        // Load library untuk Excel
        require_once APPPATH . 'third_party/SimpleXLSX.php';
        
        // Create a simple workbook and worksheet
        $filename = 'Template_Import_Mahasiswa_Pra_Register.csv';
        
        // Set headers untuk download
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        // Create CSV content
        $output = fopen('php://output', 'w');
        
        // Header row
        fputcsv($output, ['NIK', 'Nama Lengkap']);
        
        // Sample data
        fputcsv($output, ['3201234567890123', 'Ahmad Santoso']);
        fputcsv($output, ['3201234567890124', 'Siti Nurhaliza']);
        fputcsv($output, ['3201234567890125', 'Budi Prasetyo']);
        
        fclose($output);
        exit;
    }

    /**
     * Process import data mahasiswa pra register
     */
    public function import_process() {
        // Validasi file upload
        if (!isset($_FILES['import_file']) || $_FILES['import_file']['error'] !== UPLOAD_ERR_OK) {
            $this->session->set_flashdata('error', 'File tidak ditemukan atau terjadi error saat upload.');
            redirect('MahasiswaPraRegister/import');
            return;
        }

        $file = $_FILES['import_file'];
        $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        // Validasi ekstensi file
        if (!in_array($file_extension, ['csv', 'xlsx', 'xls'])) {
            $this->session->set_flashdata('error', 'Format file tidak didukung. Gunakan .csv, .xlsx, atau .xls');
            redirect('MahasiswaPraRegister/import');
            return;
        }

        // Validasi ukuran file (5MB)
        if ($file['size'] > 5 * 1024 * 1024) {
            $this->session->set_flashdata('error', 'Ukuran file terlalu besar. Maksimal 5MB.');
            redirect('MahasiswaPraRegister/import');
            return;
        }

        // Ambil konfigurasi aktif
        $active_config = $this->get_active_config();
        if (!$active_config) {
            $this->session->set_flashdata('error', 'Konfigurasi tahun ajar dan batch belum diatur. Hubungi administrator.');
            redirect('MahasiswaPraRegister/import');
            return;
        }

        $import_mode = $this->input->post('import_mode', true) ?: 'insert';
        
        try {
            $data = $this->parse_file($file, $file_extension);
            $result = $this->process_import_data($data, $import_mode, $active_config);
            
            $message = "Import berhasil! ";
            $message .= "Berhasil: {$result['success']}, ";
            $message .= "Gagal: {$result['failed']}, ";
            $message .= "Duplikat: {$result['duplicate']}";
            
            $this->session->set_flashdata('success', $message);
            
        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'Error: ' . $e->getMessage());
        }
        
        redirect('MahasiswaPraRegister/import');
    }

    /**
     * Parse file berdasarkan ekstensi
     */
    private function parse_file($file, $extension) {
        $data = [];
        
        if ($extension === 'csv') {
            $data = $this->parse_csv($file['tmp_name']);
        } else {
            // Untuk Excel files (.xlsx, .xls) - konversi ke CSV dulu atau gunakan fallback
            try {
                require_once APPPATH . 'third_party/SimpleXLSX.php';
                
                if (class_exists('\Shuchkin\SimpleXLSX')) {
                    if ($xlsx = \Shuchkin\SimpleXLSX::parse($file['tmp_name'])) {
                        $rows = $xlsx->rows();
                        
                        // Skip header row (index 0)
                        for ($i = 1; $i < count($rows); $i++) {
                            if (!empty($rows[$i][0]) && !empty($rows[$i][1])) {
                                $data[] = [
                                    'nik' => trim($rows[$i][0]),
                                    'nama' => trim($rows[$i][1])
                                ];
                            }
                        }
                    } else {
                        throw new Exception('Error parsing Excel file: ' . \Shuchkin\SimpleXLSX::parseError());
                    }
                } else {
                    throw new Exception('SimpleXLSX class not found. Please use CSV format.');
                }
            } catch (Exception $e) {
                throw new Exception('Error reading Excel file: ' . $e->getMessage() . '. Please convert to CSV format.');
            }
        }
        
        return $data;
    }

    /**
     * Parse CSV file
     */
    private function parse_csv($file_path) {
        $data = [];
        
        if (($handle = fopen($file_path, "r")) !== FALSE) {
            $is_header = true;
            
            while (($row = fgetcsv($handle, 1000, ",")) !== FALSE) {
                // Skip header row
                if ($is_header) {
                    $is_header = false;
                    continue;
                }
                
                if (!empty($row[0]) && !empty($row[1])) {
                    $data[] = [
                        'nik' => trim($row[0]),
                        'nama' => trim($row[1])
                    ];
                }
            }
            fclose($handle);
        }
        
        return $data;
    }

    /**
     * Process import data
     */
    private function process_import_data($data, $mode, $active_config) {
        $success = 0;
        $failed = 0;
        $duplicate = 0;
        
        foreach ($data as $row) {
            try {
                // Validasi NIK
                if (strlen($row['nik']) !== 16 || !is_numeric($row['nik'])) {
                    $failed++;
                    continue;
                }
                
                // Cek duplikat NIK
                $existing = $this->db->get_where('mahasiswa', ['nik' => $row['nik']])->row();
                
                if ($existing) {
                    if ($mode === 'insert') {
                        $duplicate++;
                        continue;
                    } else {
                        // Update mode
                        $update_data = [
                            'nama' => $row['nama']
                        ];
                        
                        $this->db->where('nik', $row['nik']);
                        $this->db->update('mahasiswa', $update_data);
                        $success++;
                    }
                } else {
                    // Insert new data
                    $insert_data = [
                        'nik' => $row['nik'],
                        'nama' => $row['nama'],
                        'password' => password_hash($row['nik'], PASSWORD_DEFAULT),
                        'status' => 'Belum Mendaftar',
                        'step' => 0,
                        
                        // Field wajib dengan nilai default sementara
                        'nomor_akun_siaga_npk' => '',
                        'kategori_ppg' => 'Mengajar di sekolah umum',
                        'jenis_tempat_mengajar' => 'SD/MI',
                        'tempat_lahir' => '',
                        'tanggal_lahir' => '1990-01-01',
                        'alamat' => '',
                        'nama_sekolah' => '',
                        'email' => '',
                        'nomor_hp' => '',
                        'status_pernikahan' => 'Belum Menikah',
                        'tahun_lulus_pretest' => date('Y'),
                        'mapel_diampu' => '',
                        'status_kepegawaian' => 'Guru Tidak Tetap',
                        'tmt_mengajar' => '2020-01-01',
                        'lama_mengajar' => 1,
                        'nama_ayah' => '',
                        'nama_ibu' => '',
                        'scan_ijazah_s1' => '',
                        'scan_sk_mengajar' => '',
                        'scan_pakta_integritas' => '',
                        'scan_surat_izin_belajar' => '',
                        'scan_penyetaraan_ijazah' => '',
                        'foto_ktp' => '',
                        'kode_pt' => '',
                        'kode_ps' => '',
                        'mhs_tahun' => (int)date('Y')
                    ];
                    
                    $this->db->insert('mahasiswa', $insert_data);
                    $success++;
                }
                
            } catch (Exception $e) {
                $failed++;
                log_message('error', 'Import error for NIK ' . $row['nik'] . ': ' . $e->getMessage());
            }
        }
        
        return [
            'success' => $success,
            'failed' => $failed,
            'duplicate' => $duplicate
        ];
    }
}
