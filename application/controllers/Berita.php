<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Berita extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Berita_model');
    }

    public function index()
    {
        $data['berita'] = $this->Berita_model->get_all_berita();
        $data['kategori_list'] = $this->Berita_model->getAllCategories(); // Ambil daftar kategori unik

        $this->load->view('berita/list_berita', $data);
    }

    public function tambah()
    {
        $this->load->view('berita/tambah_berita');
    }

    public function simpan()
    {
        $config['upload_path']   = './uploads/';
        $config['allowed_types'] = 'jpg|jpeg|png|pdf|doc|docx';
        $config['max_size']      = 20048; // Maksimal 2MB
    
        $this->load->library('upload', $config);
    
        // Upload thumbnail
        if (!empty($_FILES['thumbnail']['name'])) {
            $config['file_name'] = time() . '_thumb';
            $this->upload->initialize($config);
    
            if ($this->upload->do_upload('thumbnail')) {
                $thumbnail = $this->upload->data('file_name');
            } else {
                $this->session->set_flashdata('error', 'Thumbnail gagal diupload.');
                redirect('berita/tambah');
            }
        } else {
            $thumbnail = 'default.jpg';
        }
    
        // Upload lampiran
        $lampiran = null;
        if (!empty($_FILES['lampiran']['name'])) {
            $config['file_name'] = time() . '_lampiran';
            $this->upload->initialize($config);
    
            if ($this->upload->do_upload('lampiran')) {
                $lampiran = $this->upload->data('file_name');
            }
        }
    
        // Simpan ke database
        $data = [
            'judul'    => $this->input->post('judul'),
            'kategori' => $this->input->post('kategori'),
            'isi'      => $this->input->post('isi'), // Quill HTML dikirim sebagai string
            'thumbnail' => $thumbnail,
            'lampiran' => $lampiran
        ];
    
        $this->Berita_model->simpan_berita($data);
        redirect('berita');
    }
    

    public function edit($id)
    {
        $this->load->model('Berita_model');  // Pastikan model dimuat
        
        $berita = $this->Berita_model->getById($id);
        
        if (!$berita) {
            show_404();  // Tampilkan error 404 jika data tidak ditemukan
        }
    
        $data['berita'] = $berita;
        $this->load->view('berita/edit_berita', $data);
    }
    
    public function update($id)
    {
        $data = [
            'judul'    => $this->input->post('judul'),
            'kategori' => $this->input->post('kategori'),
            'isi'      => $this->input->post('isi'),
            'lampiran' => json_encode($this->input->post('lampiran'))
        ];

        $this->Berita_model->update_berita($id, $data);
        redirect('berita');
    }

    public function detail($id)
    {
        $data['berita'] = $this->Berita_model->get_berita_by_id($id);
        $this->load->view('berita/detail_berita', $data);
    }
    public function detail_user($id)
    {
            // Ambil daftar kategori dan jumlah post dalam setiap kategori
        $data['kategori_list'] = $this->Berita_model->getKategoriList();
        // Ambil daftar post terbaru
        $data['recent_posts'] = $this->Berita_model->getRecentPosts();
        $data['berita'] = $this->Berita_model->get_berita_by_id($id);
        $this->load->view('berita/detail_berita_user', $data);
    }

    public function upload_file()
    {
        $config['upload_path']   = './uploads/';
        $config['allowed_types'] = 'jpg|jpeg|png|pdf|doc|docx';

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('file')) {
            echo json_encode(['error' => $this->upload->display_errors()]);
        } else {
            echo json_encode(['file_name' => $this->upload->data('file_name')]);
        }
    }
    public function hapus($id) {
        $this->load->model('Berita_model');
        
        if ($this->Berita_model->hapusBerita($id)) {
            $this->session->set_flashdata('success', 'Berita berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus berita.');
        }
    
        redirect('berita');
    }
    public function all() {
        $this->load->model('Berita_model');
        $data['berita'] = $this->Berita_model->get_berita2(0); // Ambil 6 berita pertama
        $data['total_berita'] = $this->Berita_model->count_all_berita();
		$this->load->view('berita/all',$data);
    }
    
}
?>
