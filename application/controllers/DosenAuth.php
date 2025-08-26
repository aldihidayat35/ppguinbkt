<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DosenAuth extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Dosen_model');
        $this->load->library('session');
    }

    public function login() {
        $this->session->sess_destroy();

        if ($this->session->userdata('role') == 'admin') {
            redirect('Dashboard/index');
        } elseif ($this->session->userdata('role') == 'dosen') {
            redirect('Mahasiswa/listdosen');
        }
        $this->load->view('auth/dosen_login');
    }

    public function process_login() {
        $nidn = $this->input->post('nidn');
        $password = $this->input->post('password');

        $user = $this->db->get_where('dosen', ['nidn' => $nidn])->row();

        if ($user && password_verify($password, $user->password)) {
            $this->session->set_userdata([
                'user_id' => $user->id,
                'username' => $user->nidn,
                'img' => $user->img,
                'nama' => $user->nama,
                'gelar_belakang' => $user->gelar_belakang,
                'gelar_depan' => $user->gelar_depan,
                'role' => $user->role
            ]);

            if ($user->role == 'admin') {
                redirect('Dashboard/index');
            } else {
                redirect('Mahasiswa/listdosen');
            }
        } else {
            $this->session->set_flashdata('error', 'NIDN atau password salah');
            redirect('DosenAuth/login');
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('welcome');
    }}
?>