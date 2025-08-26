<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {
    public function __construct() {
        parent::__construct();

    }
    public function index() {
        // Load model
        if ($this->session->userdata('role') !== 'admin') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
            redirect('DosenAuth/login'); // Arahkan ke halaman login
        }
        $this->load->model('Dashboard_model');

        // Ambil data statistik
        $data['total_mahasiswa'] = $this->Dashboard_model->getTotalMahasiswa();
        $data['total_dosen'] = $this->Dashboard_model->getTotalDosen();
        $data['total_mahasiswa_daftar'] = $this->Dashboard_model->getTotalMahasiswaDaftar();
        $data['total_mahasiswa_dinilai'] = $this->Dashboard_model->getTotalMahasiswaDinilai();

        // Hitung progres input nilai
        $data['progres_input_nilai'] = ($data['total_mahasiswa_daftar'] > 0) ? 
            round(($data['total_mahasiswa_dinilai'] / $data['total_mahasiswa_daftar']) * 100) : 0;

        // Ambil mahasiswa dengan nilai tertinggi
        $data['top_mahasiswa'] = $this->Dashboard_model->getMahasiswaTertinggi();

        // Load view
        $this->load->view('dashboard/index', $data);
    }

  
}

?>

