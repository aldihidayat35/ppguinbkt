<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends MY_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */
	public function index()
	{
		$this->load->model('Berita_model');
		$this->load->model('Mahasiswa_model');
		$this->load->model('TahunAjar_model');
		$this->load->model('Batch_model');

        $data['berita'] = $this->Berita_model->get_berita(6, 0); // Ambil 6 berita pertama
        $data['total_berita'] = $this->Berita_model->count_all_berita();
		
		// Pastikan user sudah login
		$user_id = $this->session->userdata('user_id');

		if ($user_id) {
			// Ambil data status user dari database
			$this->load->model('Mahasiswa_model'); // Pastikan model dipanggil
			$user = $this->Mahasiswa_model->get_user_by_id($user_id);
	
			// Pastikan user ditemukan
			$data['user_status'] = $user ? $user->status : 'Belum Mendaftar';
		} else {
			$data['user_status'] = 'Belum Mendaftar'; // Default jika tidak login
		}

		// Ambil konfigurasi tahun ajar dan batch aktif untuk ditampilkan di halaman registrasi
		$active_config = $this->Batch_model->get_active_configuration();
		$data['active_config'] = $active_config;
		$data['registration_available'] = $this->Batch_model->is_registration_available();

		$this->load_template('front-end/home', $data);
	}
	
	public function lapor_diri()
	{
		$this->load->model('TahunAjar_model');
		$this->load->model('Batch_model');
		$this->load->model('Wilayah_model');
		$this->load->model('prodi_model');

		// Cek konfigurasi tahun ajar dan batch aktif
		$active_config = $this->Batch_model->get_active_configuration();
		$data['active_config'] = $active_config;
		$data['registration_available'] = $this->Batch_model->is_registration_available();
		
		// Jika pendaftaran tidak tersedia, redirect ke home
		if (!$data['registration_available']) {
			$this->session->set_flashdata('error', 'Pendaftaran belum dibuka. Tahun Ajar dan Batch belum dikonfigurasi aktif oleh admin.');
			redirect('welcome');
			return;
		}

		// Load data kecamatan untuk dropdown
		$data['kecamatan_list'] = $this->Wilayah_model->get_all_kecamatan_for_dropdown();
		
		// Load data prodi untuk dropdown
		$data['prodi_list'] = $this->prodi_model->get_all_prodi_for_dropdown();

		// Load data mahasiswa yang sudah ada (jika user sudah login)
		$this->load->model('Mahasiswa_model');
		$data['mahasiswa_data'] = null;
		if ($this->session->userdata('role') == 'mahasiswa' && $this->session->userdata('nik')) {
			$nik = $this->session->userdata('nik');
			$data['mahasiswa_data'] = $this->db->get_where('mahasiswa', ['nik' => $nik])->row();
		}

		// Tambahkan CSS dan JS khusus untuk halaman lapor diri
		$this->add_css('assets/css/custom/lapor-diri.css');
		$this->add_css('assets/css/custom/alamat.css');
		$this->add_css('assets/css/prodi-handler.css');
		$this->add_css('assets/css/prodi-handler-enhanced.css');
		$this->add_script('assets/js/custom/lapor-diri.js');
		$this->add_script('assets/js/custom/alamat-handler.js');
		$this->add_script('assets/js/prodi-handler-enhanced.js');

		$this->load_template('front-end/lapor_diri', $data);
	}
	
	public function load_more() {
        $this->load->model('Berita_model');
        $offset = $this->input->post('offset');
        $berita = $this->Berita_model->get_berita(6, $offset);

        echo json_encode($berita);
    }
	
}
