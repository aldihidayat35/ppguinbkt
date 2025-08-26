<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Tugas extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Tugas_Model');
        $this->load->library('session');
        $this->load->database();
    }

    public function index($step = 1) {
        if ($this->session->userdata('role') !== 'mahasiswa') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
            redirect('MahasiswaAuth/login'); // Arahkan ke halaman login
        }
        $user_id = $this->session->userdata('nik');
        $mahasiswa = $this->db->get_where('mahasiswa', ['nik' => $user_id])->row();

        // Cek apakah mahasiswa sudah registrasi
        if ($mahasiswa->status == 'Proses Penilaian') {
            $this->session->set_flashdata('error', 'Data sudah Terkunci.');
            
            redirect('welcome');
        }
        $ket =[
            1 => "Guru harus mengumpulkan SK/ST mengajar selama 6 tahun terakhir. Jika SK/ST diterbitkan setiap semester, maka total dokumen yang dikumpulkan adalah 12 SK/ST. Setiap satu SK/ST setara dengan 0,5 sks. Untuk kelengkapan administrasi, setiap satu semester dibuat dalam satu file yang berisi SK/ST mengajar dan dikumpulkan dalam format PDF.",
            2 => "Dokumen perangkat pembelajaran harus mencakup 12 semester dan terdiri dari RPP, materi ajar, LKPD, alat peraga/media pembelajaran, serta instrumen penilaian. Setiap semester harus mencakup seluruh Kompetensi Dasar (KD) atau pertemuan. Satu perangkat pembelajaran bernilai 0,5 sks. Semua dokumen perangkat pembelajaran dari satu semester harus dikumpulkan dalam satu file dalam format PDF",
            3 => "Guru diwajibkan mengumpulkan dokumen peningkatan kompetensi bidang studi selama 12 semester, berupa sertifikat, piagam, atau surat keterangan dari kegiatan ilmiah seperti KKG, MGMP, atau forum sejenis. Setiap semester minimal harus memiliki 10 JP, yang merupakan akumulasi dari seluruh kegiatan peningkatan kompetensi dalam satu semester, dengan nilai 10 JP setara dengan 0,5 sks. Semua dokumen dari satu semester harus disatukan dalam satu file dalam format PDF.",
            4 => "Administrasi kelas meliputi administrasi pembelajaran, administrasi nilai, administrasi peserta didik, dan administrasi kegiatan ekstrakurikuler. Surat keterangan dari Kepala Madrasah harus mencakup 12 semester, dengan setiap semester memiliki satu surat keterangan. Satu surat keterangan bernilai 0,25 sks. Seluruh dokumen administrasi dari satu semester harus dibuat dalam satu file dan dikumpulkan dalam format PDF.",
            5 => "Setiap guru wajib membuat karya inovasi pembelajaran selama 12 semester, yang dapat berupa modul, pedoman praktikum, Penelitian Tindakan Kelas (PTK), atau video pembelajaran. Surat keterangan dari kepala madrasah/sekolah harus diterbitkan setiap semester dan dilampiri dengan bukti karya inovasi. Setiap karya inovasi bernilai 0,25 sks. Semua dokumen dari satu semester harus dibuat dalam satu file yang mencakup surat keterangan dan bukti karya inovasi dalam format PDF."
        ];
        $data['ket']=$ket;
        $data['step'] = $step;
        $data['mahasiswa'] = $mahasiswa;
        $data['tugas'] = $this->db->get_where('tugas_mengajar2', ['nik' => $user_id, 'step' => $step])->result();

        $this->load->view('tugas/index', $data);
    }


    public function hapus($id, $step) {
        $this->Tugas_Model->hapusTugas($id);
        redirect('tugas/index/'.$step);
    }
    public function tambah() {
        $user_id = $this->session->userdata('user_id');
        $step = $this->input->post('step');

        $data = [
            'nik' => $this->session->userdata('nik'),
            'step' => $step,
            'link' => $this->input->post('link'),
            'tahun_ajar' => $this->input->post('tahun_ajar'),
            'semester' => $this->input->post('semester')
        ];

        $this->db->insert('tugas_mengajar2', $data);

        // Update status mahasiswa jika baru pertama kali input
        $this->db->where('id', $user_id)->update('mahasiswa', ['status' => 'Proses Mendaftar', 'step' => $step]);

        redirect('tugas/index/' . $step);
    }

    public function submit_final() {
        $user_id = $this->session->userdata('user_id');

        // Validasi apakah semua step telah diisi
        $mahasiswa = $this->db->get_where('mahasiswa', ['id' => $user_id])->row();
        // if ($mahasiswa->step < 5) {
        //     $this->session->set_flashdata('error', 'Anda belum menyelesaikan semua langkah.');
        //     redirect('tugas/index/5');
        // }

        // Kunci data dan ubah status ke "Telah Registrasi"
        
        $this->db->where('id', $user_id)->update('mahasiswa', ['status' => 'Telah Registrasi']);
        $this->session->set_flashdata('success', 'DATA BERHASIL DI SIMPAN.');

        redirect('tugas/semua_tugas');
    }
     public function semua_tugas() {
    if ($this->session->userdata('role') !== 'mahasiswa') {
        $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
        redirect('MahasiswaAuth/login'); // Arahkan ke halaman login
    }

    $user_id = $this->session->userdata('user_id');

    // Ambil data mahasiswa berdasarkan user_id
    $mahasiswa = $this->db->get_where('mahasiswa', ['id' => $user_id])->row();

    // Cek apakah prodi_s1 atau nama_kampus masih NULL atau kosong
    $show_modal = (is_null($mahasiswa->prodi_s1) || is_null($mahasiswa->nama_kampus) || $mahasiswa->prodi_s1 == '' || $mahasiswa->nama_kampus == '');

    // Ambil tugas berdasarkan NIK mahasiswa
    $tugas = $this->db->get_where('tugas_mengajar2', ['nik' => $mahasiswa->nik])->result();

    // Judul step
    $titles = [
        1 => "Pelaksanaan Tugas Mengajar",
        2 => "Perangkat Pembelajaran",
        3 => "Peningkatan Kompetensi Bidang Studi",
        4 => "Kegiatan Administrasi Kelas di Sekolah",
        5 => "Peningkatan Keterampilan Guru dalam Karya Inovasi Pembelajaran"
    ];

    // Pastikan show_modal tetap tersedia di view
    $data = [
        'mahasiswa' => $mahasiswa,
        'tugas' => $tugas,
        'titles' => $titles,
        'show_modal' => $show_modal
    ];
    

    $this->load->view('front-end/semua_data', $data);
}

public function edit_mahasiswa() {
    if ($this->session->userdata('role') !== 'mahasiswa') {
        $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
        redirect('MahasiswaAuth/login');
    }

    $user_id = $this->session->userdata('user_id');

    // Ambil data mahasiswa berdasarkan user_id
    $mahasiswa = $this->db->get_where('mahasiswa', ['id' => $user_id])->row();
    
    if (!$mahasiswa) {
        $this->session->set_flashdata('error', 'Data mahasiswa tidak ditemukan.');
        redirect('tugas/semua_tugas');
    }

    $data = [
        'mahasiswa' => $mahasiswa
    ];

    $this->load->view('front-end/edit_mahasiswa', $data);
}

    
}

