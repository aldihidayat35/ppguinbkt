<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MahasiswaAuth extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Mahasiswa_model');
        $this->load->library('session');
    }

    public function login() {
        $this->session->sess_destroy();

        if ($this->session->userdata('role') == 'mahasiswa') {
            redirect('mahasiswa/index');
        }
        
        $this->load->view('auth/mahasiswa_login');
    }

    public function process_login() {
        $nik = $this->input->post('nik');
        $password = $this->input->post('password');

        $user = $this->db->get_where('mahasiswa', ['nik' => $nik])->row();

        if ($user && password_verify($password, $user->password)) {
            $this->session->set_userdata([
                'user_id' => $user->id,
                'nik' => $user->nik,
                'nama' => $user->nama,
                'photo' => $user->photo,
                'status' => $user->status,
                'role' => 'mahasiswa'
            ]);

            // Check if mahasiswa belum mengisi lapor diri
            if ($this->is_belum_lapor_diri($user)) {
                // Set session untuk menampilkan alert di lapor diri
                $this->session->set_userdata('show_lapor_diri_welcome', true);
                redirect('lapor-diri'); // Langsung ke lapor diri
            } else {
                redirect('tugas/semua_tugas');
            }
        } else {
            $this->session->set_flashdata('error', 'NIK atau password salah');
            redirect('MahasiswaAuth/login');
        }
    }

    /**
     * Cek apakah mahasiswa belum mengisi lapor diri
     */
    private function is_belum_lapor_diri($user) {
        // Cek berdasarkan status dan step
        if (in_array($user->status, ['Belum Mendaftar', 'Proses Mendaftar'])) {
            return true;
        }
        
        // Cek jika step masih di bawah 4 (belum selesai mengisi)
        if ($user->step < 4) {
            return true;
        }
        
        // Cek field-field penting yang masih kosong
        $required_fields = [
            'tempat_lahir', 'alamat', 'nama_sekolah', 'email', 
            'nomor_hp', 'mapel_diampu', 'nama_ayah', 'nama_ibu'
        ];
        
        foreach ($required_fields as $field) {
            if (empty($user->$field)) {
                return true;
            }
        }
        
        return false;
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('welcome');
    }

}
?>
