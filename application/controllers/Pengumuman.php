<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengumuman extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Pengumuman_model');
        $this->load->library('session');
        $this->load->helper(['url', 'form']);
    }

    // Tampilkan daftar pengumuman (Admin)
    public function index() {
        $data['pengumuman'] = $this->Pengumuman_model->getAll();
        $this->load->view('news/pengumuman_list', $data);
    }

    // Tampilkan halaman tambah pengumuman
    public function tambah() {
        $this->load->view('news/pengumuman_tambah');
    }

    // // Simpan pengumuman ke database
    // public function simpan() {
    //     $judul = $this->input->post('judul');
    //     $kategori = $this->input->post('kategori');
    //     $isi = $this->input->post('isi');

    //     $data = [
    //         'judul'     => $judul,
    //         'kategori'  => $kategori,
    //         'isi'       => $isi,
    //         'tanggal'   => date('Y-m-d')
    //     ];

    //     // Cek apakah ada file yang diupload
    //     if (!empty($_FILES['file']['name'])) {
    //         $config['upload_path'] = './uploads/';
    //         $config['allowed_types'] = 'jpg|jpeg|png|pdf|doc|docx';
    //         $config['max_size'] = 2048;
    //         $config['file_name'] = time() . '_' . $_FILES['file']['name'];

    //         $this->load->library('upload', $config);

    //         if ($this->upload->do_upload('file')) {
    //             $uploadData = $this->upload->data();
    //             $data['file'] = $uploadData['file_name'];
    //         }
    //     }

    //     if ($this->Pengumuman_model->insert($data)) {
    //         $this->session->set_flashdata('success', 'Pengumuman berhasil ditambahkan!');
    //     } else {
    //         $this->session->set_flashdata('error', 'Gagal menambahkan pengumuman.');
    //     }

    //     redirect('pengumuman');
    // }

    // Tampilkan halaman edit pengumuman
    public function edit($id) {
        $data['pengumuman'] = $this->Pengumuman_model->getById($id);
        if (!$data['pengumuman']) {
            show_404();
        }
        $this->load->view('admin/pengumuman_edit', $data);
    }

    // Update pengumuman
    public function update() {
        $id = $this->input->post('id');
        $judul = $this->input->post('judul');
        $kategori = $this->input->post('kategori');
        $isi = $this->input->post('isi');

        $data = [
            'judul'    => $judul,
            'kategori' => $kategori,
            'isi'      => $isi
        ];

        // Jika ada file baru diupload, hapus yang lama dan simpan yang baru
        if (!empty($_FILES['file']['name'])) {
            $config['upload_path'] = './uploads/';
            $config['allowed_types'] = 'jpg|jpeg|png|pdf|doc|docx';
            $config['max_size'] = 2048;
            $config['file_name'] = time() . '_' . $_FILES['file']['name'];

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('file')) {
                $uploadData = $this->upload->data();
                $data['file'] = $uploadData['file_name'];

                // Hapus file lama
                $oldFile = $this->Pengumuman_model->getById($id)->file;
                if ($oldFile && file_exists('./uploads/' . $oldFile)) {
                    unlink('./uploads/' . $oldFile);
                }
            }
        }

        if ($this->Pengumuman_model->update($id, $data)) {
            $this->session->set_flashdata('success', 'Pengumuman berhasil diperbarui!');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui pengumuman.');
        }

        redirect('pengumuman');
    }

    // Hapus pengumuman
    public function hapus($id) {
        $pengumuman = $this->Pengumuman_model->getById($id);
        if (!$pengumuman) {
            show_404();
        }

        // Hapus file jika ada
        if ($pengumuman->file && file_exists('./uploads/' . $pengumuman->file)) {
            unlink('./uploads/' . $pengumuman->file);
        }

        if ($this->Pengumuman_model->delete($id)) {
            $this->session->set_flashdata('success', 'Pengumuman berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus pengumuman.');
        }

        redirect('pengumuman');
    }

    // Menampilkan pengumuman di halaman home
    public function home() {
        $data['pengumuman'] = $this->Pengumuman_model->getLatest();
        $data['pengumuman_terbaru'] = $this->Pengumuman_model->getSidebarList();
        $this->load->view('home/pengumuman_home', $data);
    }

    // Detail pengumuman
    public function detail($id) {
        $data['pengumuman'] = $this->Pengumuman_model->getById($id);
        $data['pengumuman_terbaru'] = $this->Pengumuman_model->getSidebarList();
        if (!$data['pengumuman']) {
            show_404();
        }
        $this->load->view('news/pengumuman_detail', $data);
    }
    public function upload_file()
{
    $config['upload_path']   = './uploads/';
    $config['allowed_types'] = 'jpg|jpeg|png|pdf|doc|docx';
    $config['max_size']      = 5120; // 5MB

    $this->load->library('upload', $config);

    if (!$this->upload->do_upload('file')) {
        echo json_encode(['error' => $this->upload->display_errors()]);
    } else {
        echo json_encode(['file_name' => $this->upload->data('file_name')]);
    }
}
public function simpan()
{
    $data = [
        'judul'    => $this->input->post('judul'),
        'kategori' => $this->input->post('kategori'),
        'isi'      => $this->input->post('isi'), // Mengambil isi dari Quill Editor
        'lampiran' => json_encode($this->input->post('file')) // Menyimpan lampiran dalam bentuk JSON
    ];
    $this->db->insert('pengumuman', $data);
    redirect('pengumuman');
}

}
