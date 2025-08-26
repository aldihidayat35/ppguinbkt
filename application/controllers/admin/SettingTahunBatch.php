<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SettingTahunBatch extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('TahunAjar_model');
        $this->load->model('Batch_model');
        $this->load->library('session');
        $this->load->helper('url');
        $this->load->library('form_validation');
        
        // Cek apakah user sudah login dan merupakan admin
        // if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'admin') {
        //     redirect('DosenAuth/login');
        // }
    }

    /**
     * Halaman utama setting tahun ajar dan batch
     */
    public function index() {
        // Uncomment for admin authentication
        // if ($this->session->userdata('role') !== 'admin') {
        //     $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
        //     redirect('DosenAuth/login');
        // }
        
        try {
            // Get data
            $data['tahun_ajar'] = $this->TahunAjar_model->get_all();
            $data['batches'] = $this->Batch_model->get_all();
            $data['active_config'] = $this->Batch_model->get_active_configuration();
            
            // Load view with proper data
            $this->load->view('admin/setting/tahun_batch_index', $data);
            
        } catch (Exception $e) {
            // Show error message if something goes wrong
            show_error('Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * CRUD TAHUN AJAR
     */

    /**
     * Menampilkan form tambah tahun ajar
     */
    public function tahun_add() {
        $data['title'] = 'Tambah Tahun Ajar';
        
        $this->load->view('admin/setting/tahun_ajar_create', $data);
    }

    /**
     * Membuat tahun ajar baru
     */
    public function tahun_create() {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $data = [
            'kode' => trim($this->input->post('kode')),
            'label' => trim($this->input->post('label')),
            'is_active' => $this->input->post('is_active') ? 1 : 0
        ];

        // Validasi
        $errors = $this->TahunAjar_model->validate($data);
        if (!empty($errors)) {
            $this->session->set_flashdata('error', implode('<br>', $errors));
            redirect('admin/setting/tahun-batch');
        }

        // Simpan data
        if ($this->TahunAjar_model->create($data)) {
            $this->session->set_flashdata('success', 'Tahun ajar berhasil ditambahkan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan tahun ajar.');
        }

        redirect('admin/setting/tahun-batch');
    }

    /**
     * Menampilkan form edit tahun ajar
     */
    public function tahun_edit($id) {
        $data['tahun_ajar'] = $this->TahunAjar_model->get_by_id($id);
        
        if (!$data['tahun_ajar']) {
            show_404();
        }
        
        $data['title'] = 'Edit Tahun Ajar';
        
        $this->load->view('admin/setting/tahun_ajar_edit', $data);
    }

    /**
     * Update tahun ajar
     */
    public function tahun_update($id) {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $data = [
            'kode' => $this->input->post('kode'),
            'label' => $this->input->post('label'),
            'is_active' => $this->input->post('is_active') ? 1 : 0
        ];

        // Validasi
        $errors = $this->TahunAjar_model->validate($data, $id);
        if (!empty($errors)) {
            $this->session->set_flashdata('error', implode('<br>', $errors));
            redirect('admin/setting/tahun-batch');
        }

        // Update data
        if ($this->TahunAjar_model->update($id, $data)) {
            $this->session->set_flashdata('success', 'Tahun ajar berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui tahun ajar.');
        }

        redirect('admin/setting/tahun-batch');
    }

    /**
     * Hapus tahun ajar
     */
    public function tahun_delete($id) {
        // Izinkan GET dan POST request untuk delete
        if ($this->input->method() !== 'post' && $this->input->method() !== 'get') {
            show_404();
        }

        $result = $this->TahunAjar_model->delete($id);
        
        if ($result['status']) {
            $this->session->set_flashdata('success', $result['message']);
        } else {
            $this->session->set_flashdata('error', $result['message']);
        }

        redirect('admin/setting/tahun-batch');
    }

    /**
     * Aktifkan tahun ajar
     */
    public function tahun_set_active($id) {
        // Izinkan GET dan POST request untuk set active
        if ($this->input->method() !== 'post' && $this->input->method() !== 'get') {
            show_404();
        }

        if ($this->TahunAjar_model->set_active($id)) {
            $this->session->set_flashdata('success', 'Tahun ajar berhasil diaktifkan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengaktifkan tahun ajar.');
        }

        redirect('admin/setting/tahun-batch');
    }

    /**
     * CRUD BATCH
     */

    /**
     * List batch (AJAX)
     */
    public function batch_list() {
        $tahun_ajar_id = $this->input->get('tahun_ajar_id');
        $batch_list = $this->Batch_model->get_all($tahun_ajar_id);
        
        header('Content-Type: application/json');
        echo json_encode($batch_list);
    }

    /**
     * Menampilkan form tambah batch
     */
    public function batch_add() {
        $data['title'] = 'Tambah Batch';
        $data['tahun_ajar_list'] = $this->TahunAjar_model->get_all();
        
        $this->load->view('admin/setting/batch_create', $data);
    }

    /**
     * Membuat batch baru
     */
    public function batch_create() {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $data = [
            'tahun_ajar_id' => $this->input->post('tahun_ajar_id'),
            'nama_batch' => $this->input->post('nama_batch'),
            'is_active' => $this->input->post('is_active') ? 1 : 0
        ];

        // Validasi
        $errors = $this->Batch_model->validate($data);
        if (!empty($errors)) {
            $this->session->set_flashdata('error', implode('<br>', $errors));
            redirect('admin/setting/tahun-batch');
        }

        // Simpan data
        if ($this->Batch_model->create($data)) {
            $this->session->set_flashdata('success', 'Batch berhasil ditambahkan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan batch.');
        }

        redirect('admin/setting/tahun-batch');
    }

    /**
     * Menampilkan form edit batch
     */
    public function batch_edit($id) {
        $data['batch'] = $this->Batch_model->get_by_id($id);
        
        if (!$data['batch']) {
            show_404();
        }
        
        $data['tahun_ajar_list'] = $this->TahunAjar_model->get_all();
        $data['title'] = 'Edit Batch';
        
        $this->load->view('admin/setting/batch_edit', $data);
    }

    /**
     * Update batch
     */
    public function batch_update($id) {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $data = [
            'tahun_ajar_id' => $this->input->post('tahun_ajar_id'),
            'nama_batch' => $this->input->post('nama_batch'),
            'is_active' => $this->input->post('is_active') ? 1 : 0
        ];

        // Validasi
        $errors = $this->Batch_model->validate($data, $id);
        if (!empty($errors)) {
            $this->session->set_flashdata('error', implode('<br>', $errors));
            redirect('admin/setting/tahun-batch');
        }

        // Update data
        if ($this->Batch_model->update($id, $data)) {
            $this->session->set_flashdata('success', 'Batch berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui batch.');
        }

        redirect('admin/setting/tahun-batch');
    }

    /**
     * Hapus batch
     */
    public function batch_delete($id) {
        // Izinkan GET dan POST request untuk delete
        if ($this->input->method() !== 'post' && $this->input->method() !== 'get') {
            show_404();
        }

        $result = $this->Batch_model->delete($id);
        
        if ($result['status']) {
            $this->session->set_flashdata('success', $result['message']);
        } else {
            $this->session->set_flashdata('error', $result['message']);
        }

        redirect('admin/setting/tahun-batch');
    }

    /**
     * Aktifkan batch
     */
    public function batch_set_active($id) {
        // Izinkan GET dan POST request untuk set active
        if ($this->input->method() !== 'post' && $this->input->method() !== 'get') {
            show_404();
        }

        if ($this->Batch_model->set_active($id)) {
            $this->session->set_flashdata('success', 'Batch berhasil diaktifkan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengaktifkan batch.');
        }

        redirect('admin/setting/tahun-batch');
    }

    /**
     * Get tahun ajar untuk dropdown (AJAX)
     */
    public function get_tahun_ajar() {
        $tahun_ajar_list = $this->TahunAjar_model->get_all();
        header('Content-Type: application/json');
        echo json_encode($tahun_ajar_list);
    }

    /**
     * Get data untuk edit (AJAX)
     */
    public function get_tahun_ajar_data($id) {
        $data = $this->TahunAjar_model->get_by_id($id);
        header('Content-Type: application/json');
        echo json_encode($data);
    }

    public function get_batch_data($id) {
        $data = $this->Batch_model->get_by_id($id);
        header('Content-Type: application/json');
        echo json_encode($data);
    }
}
