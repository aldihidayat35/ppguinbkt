<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dosen extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Dosen_model');
        $this->load->library('session');
        $this->load->helper('url');
        $this->load->model('Mahasiswa_model');

        $this->load->library('upload'); // Load Library Upload

    }

    public function index() {
        if ($this->session->userdata('role') !== 'admin') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
            redirect('DosenAuth/login'); // Arahkan ke halaman login
        }
        $data['dosen'] = $this->Dosen_model->get_all();
        $this->load->view('dosen/index', $data);
    }

   
    public function delete($id) {
        $this->Dosen_model->delete($id);
        $this->session->set_flashdata('success', 'Dosen berhasil dihapus');
        redirect('dosen');
    }
   
    // Tambah Dosen
    public function create() {
        $data = [
            'nidn'                  => $this->input->post('nidn'),
            'password'              => password_hash($this->input->post('password'), PASSWORD_DEFAULT), // Hash Password
            'nama'                  => $this->input->post('nama'),
            'role'                  => $this->input->post('role'),
            'pendidikan_terakhir'    => $this->input->post('pendidikan_terakhir'),
            'jabatan_fungsional'     => $this->input->post('jabatan_fungsional'),
            'gelar_depan'           => $this->input->post('gelar_depan'),
            'gelar_belakang'        => $this->input->post('gelar_belakang')
        ];

        // Upload Foto
        if (!empty($_FILES['img']['name'])) {
            $upload = $this->_uploadImage();
            if ($upload['status']) {
                $data['img'] = $upload['file_name'];
            } else {
                $this->session->set_flashdata('error', $upload['error']);
                redirect('dosen');
            }
        }

        $this->Dosen_model->insert($data);
        $this->session->set_flashdata('success', 'Dosen berhasil ditambahkan!');
        redirect('dosen');
    }







    
    // Edit Dosen
    public function update() {
        $id = $this->input->post('id');
        $dosen = $this->Dosen_model->getById($id);

        if (!$dosen) {
            $this->session->set_flashdata('error', 'Dosen tidak ditemukan!');
            redirect('dosen');
        }

        $data = [
            'nidn'                  => $this->input->post('nidn'),
            'nama'                  => $this->input->post('nama'),
            'role'                  => $this->input->post('role'),
            'pendidikan_terakhir'    => $this->input->post('pendidikan_terakhir'),
            'jabatan_fungsional'     => $this->input->post('jabatan_fungsional'),
            'gelar_depan'           => $this->input->post('gelar_depan'),
            'gelar_belakang'        => $this->input->post('gelar_belakang')
        ];

        // Jika password diisi, update password
        $password = $this->input->post('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        // Upload Foto
        if (!empty($_FILES['img']['name'])) {
            $upload = $this->_uploadImage();
            if ($upload['status']) {
                if ($dosen->img) {
                    unlink(FCPATH . 'uploads/' . $dosen->img);
                }
                $data['img'] = $upload['file_name'];
            } else {
                $this->session->set_flashdata('error', $upload['error']);
                redirect('dosen');
            }
        }

        $this->Dosen_model->update($id, $data);
        $this->session->set_flashdata('success', 'Dosen berhasil diperbarui!');
        redirect('dosen');
    }







            public function updateProfile() {
                $nidn = $this->input->post('nidn');
                $data = [
                    'nama' => $this->input->post('nama', TRUE),
                    'pendidikan_terakhir' => $this->input->post('pendidikan_terakhir', TRUE),
                    'jabatan_fungsional' => $this->input->post('jabatan_fungsional', TRUE),
                    'gelar_depan' => $this->input->post('gelar_depan', TRUE),
                    'gelar_belakang' => $this->input->post('gelar_belakang', TRUE),
                ];
            
                
                // Upload Foto
                if (!empty($_FILES['img']['name'])) {
                    $upload = $this->_uploadImage();
                    if ($upload['status']) {
                        if ($dosen->img) {
                            unlink(FCPATH . 'uploads/' . $dosen->img);
                        }
                        $data['img'] = $upload['file_name'];
                    } else {
                        $this->session->set_flashdata('error', $upload['error']);
                        redirect('dosen');
                    }
                }
                // Update data dosen
                $update = $this->Dosen_model->updateProfile($nidn, $data);
            
                if ($update) {
                    $this->session->set_flashdata('success', 'Profil berhasil diperbarui.');
                } else {
                    $this->session->set_flashdata('error', 'Gagal memperbarui profil.');
                }
            
                redirect('Mahasiswa/listdosen');
            }
        
    // Fungsi Upload Gambar
    private function _uploadImage() {
        $config['upload_path']   = './uploads/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['max_size']      = 2048;
        $config['file_name']     = time() . '-' . $_FILES['img']['name'];

        $this->upload->initialize($config);
        if ($this->upload->do_upload('img')) {
            return ['status' => true, 'file_name' => $this->upload->data('file_name')];
        } else {
            return ['status' => false, 'error' => $this->upload->display_errors()];
        }
    }




















    public function updateProfileAdmin() {
        $nidn = $this->input->post('nidn');
        $data = [
            'nama' => $this->input->post('nama'),
            'pendidikan_terakhir' => $this->input->post('pendidikan_terakhir'),
            'jabatan_fungsional' => $this->input->post('jabatan_fungsional'),
            'gelar_depan' => $this->input->post('gelar_depan'),
            'gelar_belakang' => $this->input->post('gelar_belakang'),
        ];
    
        // Cek apakah ada file foto yang diupload
        if (!empty($_FILES['img']['name'])) {
            $config['upload_path'] = './uploads/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size'] = 2048;
            $config['file_name'] = 'dosen_'.$nidn.'_'.time();
    
            $this->load->library('upload', $config);
            
            if ($this->upload->do_upload('img')) {
                $uploadData = $this->upload->data();
                $data['img'] = $uploadData['file_name'];
            }
        }
    
        // Update data dosen
        $this->Dosen_model->updateProfile($nidn, $data);
        
        // Set pesan sukses dan redirect kembali ke profil
        $this->session->set_flashdata('success', 'Profil berhasil diperbarui.');
        redirect('dosen/detail/'.$nidn);
    }


    public function detail($nidn) {
        if (!in_array($this->session->userdata('role'), ['dosen', 'admin'])) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
            redirect('auth/login');
        }

        // Cek apakah user sudah login
        if (!$nidn) {
            redirect('DosenAuth/login'); // Redirect ke halaman login jika belum login
        }

        // Ambil data dosen berdasarkan NIDN yang login
        $data['dosen'] = $this->Dosen_model->getByNidn($nidn);
        $data['mahasiswa'] = $this->Mahasiswa_model->getMahasiswaByDosen($nidn);
        $totalMahasiswa = count($data['mahasiswa']); // Total mahasiswa yang dibimbing oleh dosen
        $totalBelumDinilai = $this->Mahasiswa_model->countBelumDinilai($nidn); // Hitung yang belum dinilai
        $data['mahasiswa2'] = $this->Mahasiswa_model->getMahasiswaBelumDinilai();

        // Hitung progres penilaian
        $data['totalMahasiswa'] = $totalMahasiswa;
        $data['totalBelumDinilai'] = $totalBelumDinilai;
        $data['progresPenilaian'] = ($totalMahasiswa > 0) ? round((($totalMahasiswa - $totalBelumDinilai) / $totalMahasiswa) * 100, 2) : 0;

        // Jika dosen tidak ditemukan, tampilkan error
        if (!$data['dosen']) {
            show_404();
        }

    
        $this->load->view('dosen/detail_dosen', $data);
    }
    
}

?>