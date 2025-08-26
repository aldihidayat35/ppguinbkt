<?php
defined('BASEPATH') or exit('No direct script access allowed');
// Load SimpleXLSX
require_once APPPATH . 'third_party/SimpleXLSX.php';


class Mahasiswa extends CI_Controller
{
	/**
	 * @property CI_Session $session
	 * @property CI_Input $input
	 * @property CI_Upload $upload
	 * @property Mahasiswa_model $Mahasiswa_model
	 * @property TahunAjar_model $TahunAjar_model
	 * @property Batch_model $Batch_model
	 * @property Dosen_model $Dosen_model
	 */

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Mahasiswa_model');
		$this->load->model('Dosen_model');
		$this->load->model('TahunAjar_model');
		$this->load->model('Batch_model');
		$this->load->library('upload');
		$this->load->helper(['url', 'form', 'file']);
	}

	public function debug_filter()
	{


		// Get filter parameters
		$tahun_ajar_id = $this->input->get('tahun_ajar_id');
		$batch_id = $this->input->get('batch_id');

		echo "<h3>Debug Filter</h3>";
		echo "<p>tahun_ajar_id: " . var_export($tahun_ajar_id, true) . "</p>";
		echo "<p>batch_id: " . var_export($batch_id, true) . "</p>";

		// Test query
		$result = $this->Mahasiswa_model->get_mahasiswa_with_filter($tahun_ajar_id, $batch_id);
		echo "<p>Jumlah hasil: " . count($result) . "</p>";

		if (!empty($result)) {
			echo "<p>Data pertama:</p>";
			echo "<pre>" . print_r($result[0], true) . "</pre>";
		} else {
			echo "<p>Tidak ada data yang ditemukan</p>";
		}

		// Test without filter
		$all_data = $this->Mahasiswa_model->get_all();
		echo "<p>Total mahasiswa (tanpa filter): " . count($all_data) . "</p>";
	}

	public function index()
	{
		if ($this->session->userdata('role') !== 'admin') {
			$this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
			redirect('DosenAuth/login');
		}

		// Load models yang dibutuhkan
		$this->load->model('TahunAjar_model');
		$this->load->model('Batch_model');

		// Get filter parameters
		$tahun_ajar_id = $this->input->get('tahun_ajar_id');
		$batch_id = $this->input->get('batch_id');

		// Get active configuration as default - MENAMPILKAN HANYA MAHASISWA DENGAN KONFIGURASI AKTIF
		$active_config = $this->Batch_model->get_active_configuration();

		// Jika tidak ada filter manual, gunakan konfigurasi aktif
		if (!$tahun_ajar_id && !$batch_id && $active_config) {
			$tahun_ajar_id = $active_config->tahun_ajar_id;
			$batch_id = $active_config->batch_id;
		}

		// Get data untuk dropdown
		$data['tahun_ajar_list'] = $this->TahunAjar_model->get_all();
		$data['batch_list'] = $this->Batch_model->get_all();

		// FILTER LOGIC - prioritas konfigurasi aktif
		if ($tahun_ajar_id || $batch_id) {
			// Ada filter (manual atau otomatis dari config aktif) - tampilkan data terfilter
			$data['mahasiswa'] = $this->Mahasiswa_model->get_filtered_mahasiswa($tahun_ajar_id, $batch_id);
		} else {
			// Tidak ada konfigurasi aktif dan tidak ada filter manual - tampilkan semua data
			$data['mahasiswa'] = $this->Mahasiswa_model->get_all();
		}

		// Set filter values untuk form
		$data['selected_tahun_ajar'] = $tahun_ajar_id;
		$data['selected_batch'] = $batch_id;
		$data['active_config'] = $active_config;

		// Backward compatibility untuk variable lama
		$selected_tahun = $this->input->get('tahun');
		$tahun_list = $this->Mahasiswa_model->get_tahun_list();
		$data['tahun_list'] = $tahun_list;
		$data['selected_tahun'] = $selected_tahun;

		$this->load->view('Mahasiswa/index', $data);
	}



	public function export_excel()
	{
		// Cek apakah user adalah admin
		if ($this->session->userdata('role') !== 'admin') {
			$this->session->set_flashdata('error', 'Anda tidak memiliki akses.');
			redirect('DosenAuth/login');
		}

		// Load model mahasiswa
		$mahasiswa = $this->Mahasiswa_model->get_all();

		// Set header untuk file Excel
		header("Content-Type: application/vnd.ms-excel");
		header("Content-Disposition: attachment; filename=mahasiswa.xls");
		header("Pragma: no-cache");
		header("Expires: 0");

		// Buka output buffer
		$output = fopen("php://output", "w");

		// Header kolom Excel
		$header = [
			"NIK",
			"NIM",
			"Nomor Akun Siaga NPK",
			"Kategori PPG",
			"Jenis Tempat Mengajar",
			"Nama",
			"Tempat Lahir",
			"Tanggal Lahir",
			"Kode Kecamatan",
			"Alamat",
			"Nama Sekolah",
			"Email",
			"Status",
			"Catatan",
			"Validator",
			"Nomor HP",
			"Status Pernikahan",
			"Tahun Lulus Pretest",
			"Mapel Diampu",
			"Kode Kampus",
			"Nama Kampus",
			"Kode Prodi",
			"Prodi S1",
			"Status Kepegawaian",
			"TMT Mengajar",
			"Lama Mengajar",
			"Nama Ayah",
			"Nama Ibu",
			"Scan Ijazah S1",
			"Scan SK Mengajar",
			"Scan Pakta Integritas",
			"Scan Surat Izin Belajar",
			"Scan Penyetaraan Ijazah",
			"Foto KTP",
			"Pelaksanaan Tugas Mengajar",
			"Perangkat Pembelajaran",
			"Peningkatan Kompetensi Bidang Studi",
			"Kegiatan Administrasi Kelas di Sekolah",
			"Peningkatan Keterampilan Guru dalam Karya Inovasi Pembelajaran",
			"Total Nilai"
		];
		fputcsv($output, $header, "\t"); // Pakai tab sebagai pemisah

		// Looping data mahasiswa
		foreach ($mahasiswa as $mhs) {
			fputcsv($output, [
				$mhs->nik,
				$mhs->nim,
				$mhs->nomor_akun_siaga_npk,
				$mhs->kategori_ppg,
				$mhs->jenis_tempat_mengajar,
				$mhs->nama,
				$mhs->tempat_lahir,
				$mhs->tanggal_lahir,
				$mhs->kode_kec,
				$mhs->alamat,
				$mhs->nama_sekolah,
				$mhs->email,
				$mhs->status,
				$mhs->catatan,
				$mhs->validator,
				$mhs->nomor_hp,
				$mhs->status_pernikahan,
				$mhs->tahun_lulus_pretest,
				$mhs->mapel_diampu,
				$mhs->kode_pt,
				$mhs->nama_kampus,
				$mhs->kode_ps,
				$mhs->prodi_s1,
				$mhs->status_kepegawaian,
				$mhs->tmt_mengajar,
				$mhs->lama_mengajar,
				$mhs->nama_ayah,
				$mhs->nama_ibu,
				$mhs->scan_ijazah_s1,
				$mhs->scan_sk_mengajar,
				$mhs->scan_pakta_integritas,
				$mhs->scan_surat_izin_belajar,
				$mhs->scan_penyetaraan_ijazah,
				$mhs->foto_ktp,
				$mhs->nilai_step1,
				$mhs->nilai_step2,
				$mhs->nilai_step3,
				$mhs->nilai_step4,
				$mhs->nilai_step5,
				$mhs->total_nilai,
			], "\t");
		}

		fclose($output);
		exit();
	}

	public function mahasiswa_tervalidasi()
	{
		if ($this->session->userdata('role') !== 'admin') {
			$this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
			redirect('DosenAuth/login'); // Arahkan ke halaman login
		}

		// Load models
		$this->load->model('TahunAjar_model');
		$this->load->model('Batch_model');

		// Get filter parameters
		$tahun_ajar_id = $this->input->get('tahun_ajar_id');
		$batch_id = $this->input->get('batch_id');

		// Get active configuration as default - MENAMPILKAN HANYA MAHASISWA DENGAN KONFIGURASI AKTIF
		$active_config = $this->Batch_model->get_active_configuration();

		// Jika tidak ada filter manual, gunakan konfigurasi aktif
		if (!$tahun_ajar_id && !$batch_id && $active_config) {
			$tahun_ajar_id = $active_config->tahun_ajar_id;
			$batch_id = $active_config->batch_id;
		}

		// Get data untuk dropdown
		$data['tahun_ajar_list'] = $this->TahunAjar_model->get_all();
		$data['batch_list'] = $this->Batch_model->get_all();

		// FILTER LOGIC - prioritas konfigurasi aktif
		if ($tahun_ajar_id || $batch_id) {
			// Ada filter (manual atau otomatis dari config aktif) - tampilkan data tervalidasi terfilter
			$data['mahasiswa'] = $this->Mahasiswa_model->get_filtered_mahasiswa_tervalidasi($tahun_ajar_id, $batch_id);
		} else {
			// Tidak ada konfigurasi aktif dan tidak ada filter manual - tampilkan semua data tervalidasi
			$data['mahasiswa'] = $this->Mahasiswa_model->get_all_except_pending_rejected();
		}

		// Set filter values untuk form
		$data['selected_tahun_ajar'] = $tahun_ajar_id;
		$data['selected_batch'] = $batch_id;
		$data['active_config'] = $active_config;

		$this->load->view('Mahasiswa/mahasiswa_tervalidasi', $data);
	}

	// AJAX method untuk get batch berdasarkan tahun ajar
	public function get_batch_list()
	{
		$tahun_ajar_id = $this->input->get('tahun_ajar_id');
		$this->load->model('Batch_model');

		try {
			$batch_list = $this->Batch_model->get_all($tahun_ajar_id);

			header('Content-Type: application/json');
			echo json_encode($batch_list ?: []);
		} catch (Exception $e) {
			header('Content-Type: application/json');
			echo json_encode(['error' => 'Failed to load batch list']);
		}
	}


	public function list()
	{
		// Cek role admin untuk akses
		if ($this->session->userdata('role') !== 'admin') {
			$this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
			redirect('DosenAuth/login');
		}

		// Load models
		$this->load->model('TahunAjar_model');
		$this->load->model('Batch_model');

		// Get filter parameters
		$tahun_ajar_id = $this->input->get('tahun_ajar_id');
		$batch_id = $this->input->get('batch_id');

		// Get active configuration as default - MENAMPILKAN HANYA MAHASISWA DENGAN KONFIGURASI AKTIF
		$active_config = $this->Batch_model->get_active_configuration();

		// Jika tidak ada filter manual, gunakan konfigurasi aktif
		if (!$tahun_ajar_id && !$batch_id && $active_config) {
			$tahun_ajar_id = $active_config->tahun_ajar_id;
			$batch_id = $active_config->batch_id;
		}

		// Get data untuk dropdown
		$data['tahun_ajar_list'] = $this->TahunAjar_model->get_all();
		$data['batch_list'] = $this->Batch_model->get_all();

		// FILTER LOGIC - prioritas konfigurasi aktif
		if ($tahun_ajar_id || $batch_id) {
			// Ada filter (manual atau otomatis dari config aktif) - tampilkan data terfilter
			$data['mahasiswa'] = $this->Mahasiswa_model->get_filtered_mahasiswa($tahun_ajar_id, $batch_id);
		} else {
			// Tidak ada konfigurasi aktif dan tidak ada filter manual - tampilkan semua data
			$data['mahasiswa'] = $this->Mahasiswa_model->get_all();
		}

		// Set filter values untuk form
		$data['selected_tahun_ajar'] = $tahun_ajar_id;
		$data['selected_batch'] = $batch_id;
		$data['active_config'] = $active_config;

		$this->load->view('Mahasiswa/list', $data);
	}
	public function reset_password($id)
	{
		// Pastikan hanya admin yang bisa mengakses
		if ($this->session->userdata('role') !== 'admin') {
			$this->session->set_flashdata('error', 'Anda tidak memiliki akses.');
			redirect('DosenAuth/login');
		}

		// Ambil data mahasiswa berdasarkan ID
		$mahasiswa = $this->Mahasiswa_model->get_by_id($id);

		if (!$mahasiswa) {
			$this->session->set_flashdata('error', 'Mahasiswa tidak ditemukan.');
			redirect('mahasiswa');
		}

		// Password baru = NIK mahasiswa
		$new_password = password_hash($mahasiswa->nik, PASSWORD_DEFAULT);

		// Update password di database
		$this->Mahasiswa_model->update_password($id, $new_password);

		// Set notifikasi sukses
		$this->session->set_flashdata('success', 'Password berhasil direset menjadi NIK.');

		// Redirect kembali ke halaman mahasiswa
		redirect('mahasiswa');
	}


	public function create()
	{
		$config['upload_path'] = './uploads/';
		$config['allowed_types'] = 'jpg|jpeg|png';
		$config['max_size'] = 2048;
		$this->load->library('upload', $config);

		if ($this->upload->do_upload('photo')) {
			$photo = $this->upload->data('file_name');
		} else {
			$photo = NULL;
		}

		$data = [
			'nik' => $this->input->post('nik'),
			'nomor_akun_siaga_npk' => $this->input->post('nomor_akun_siaga_npk'),
			'kategori_ppg' => $this->input->post('kategori_ppg'),
			'nama' => $this->input->post('nama'),
			'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
			'tempat_lahir' => $this->input->post('tempat_lahir'),
			'tanggal_lahir' => $this->input->post('tanggal_lahir'),
			'alamat' => $this->input->post('alamat'),
			'jenis_tempat_mengajar' => $this->input->post('jenis_tempat_mengajar'),
			'nama_sekolah' => $this->input->post('nama_sekolah'),
			'email' => $this->input->post('email'),
			'nomor_hp' => $this->input->post('nomor_hp'),
			'status_pernikahan' => $this->input->post('status_pernikahan'),
			'tahun_lulus_pretest' => $this->input->post('tahun_lulus_pretest'),
			'mapel_diampu' => $this->input->post('mapel_diampu'),
			'prodi_s1' => $this->input->post('prodi_s1'),
			'status_kepegawaian' => $this->input->post('status_kepegawaian'),
			'tmt_mengajar' => $this->input->post('tmt_mengajar'),
			'lama_mengajar' => $this->input->post('lama_mengajar'),
			'nama_ayah' => $this->input->post('nama_ayah'),
			'nama_ibu' => $this->input->post('nama_ibu'),
			'scan_ijazah_s1' => $this->input->post('scan_ijazah_s1'),
			'scan_sk_mengajar' => $this->input->post('scan_sk_mengajar'),
			'scan_pakta_integritas' => $this->input->post('scan_pakta_integritas'),
			'scan_surat_izin_belajar' => $this->input->post('scan_surat_izin_belajar'),
			'scan_penyetaraan_ijazah' => $this->input->post('scan_penyetaraan_ijazah'),
			'foto_ktp' => $this->input->post('foto_ktp'),
		];

		$this->Mahasiswa_model->insert($data);
		$this->session->set_flashdata('success', 'Mahasiswa berhasil ditambahkan');
		redirect('mahasiswa');
	}

	public function create_user()
	{
		// **0️⃣ Load model untuk tahun ajar dan batch**
		$this->load->model('TahunAjar_model');
		$this->load->model('Batch_model');
		$this->load->model('Wilayah_model');

		// **1️⃣ Cek konfigurasi tahun ajar dan batch aktif**
		$active_config = $this->Batch_model->get_active_configuration();
		if (!$active_config) {
			$this->session->set_flashdata('error', 'Pendaftaran belum dibuka. Tahun Ajar dan Batch belum dikonfigurasi aktif oleh admin.');
			redirect('welcome');
			return;
		}

		$nik = $this->input->post('nik');

		// **2️⃣ Cek apakah NIK sudah ada di database (untuk update atau insert)**
		$existingUser = $this->db->get_where('mahasiswa', ['nik' => $nik])->row();
		$isUpdate = ($existingUser !== null);

		// **3️⃣ Upload Foto - Debug & Simple Method**
		$photo = NULL; // Default NULL

		// Jika update dan tidak ada foto baru, gunakan foto lama
		if ($isUpdate && !empty($_FILES['photo']['name']) && $_FILES['photo']['error'] == UPLOAD_ERR_OK) {
			// Update dengan foto baru
			$photo = $this->processPhotoUpload();
			if ($photo === false) {
				return; // Error sudah dihandle dalam processPhotoUpload
			}
		} elseif ($isUpdate && (empty($_FILES['photo']['name']) || $_FILES['photo']['error'] != UPLOAD_ERR_OK)) {
			// Update tanpa mengubah foto, gunakan foto lama
			$photo = $existingUser->photo;
		} elseif (!$isUpdate) {
			// Insert baru, foto wajib
			if (empty($_FILES['photo']['name']) || $_FILES['photo']['error'] != UPLOAD_ERR_OK) {
				$this->session->set_flashdata('error', 'Foto wajib diupload untuk pendaftaran baru.');
				redirect('lapor-diri');
				return;
			}
			$photo = $this->processPhotoUpload();
			if ($photo === false) {
				return; // Error sudah dihandle dalam processPhotoUpload
			}
		}

		// **4️⃣ Process Document Uploads**
		$documents = $this->processDocumentUploads($isUpdate, $existingUser);
		if ($documents === false) {
			return; // Error sudah dihandle dalam processDocumentUploads
		}

		// **5️⃣ Format alamat lengkap dengan format baru**
		$alamat_lengkap = '';
		$alamat_input = $this->input->post('alamat');

		// Cek apakah alamat sudah diformat oleh frontend (mengandung pattern "kecamatan X, kabupaten Y, provinsi Z")
		$is_already_formatted = (
			$alamat_input &&
			strpos($alamat_input, 'kecamatan ') !== false &&
			strpos($alamat_input, 'kabupaten ') !== false &&
			strpos($alamat_input, 'provinsi ') !== false
		);

		if ($is_already_formatted) {
			// Alamat sudah diformat oleh frontend, gunakan langsung
			$alamat_lengkap = $alamat_input;
		} else if ($alamat_input && $this->input->post('kode_kec')) {
			// Alamat belum diformat, format menggunakan backend
			$alamat_lengkap = $this->Wilayah_model->format_alamat_lengkap(
				$alamat_input,
				$this->input->post('kode_kec')
			);
		} else {
			$alamat_lengkap = $alamat_input;
		}

		// **6️⃣ Simpan Data Mahasiswa dengan tahun_ajar_id dan batch_id**
		$data = [
			'nik' => $nik,
			'nomor_akun_siaga_npk' => $this->input->post('nomor_akun_siaga_npk'),
			'kategori_ppg' => $this->input->post('kategori_ppg'),
			'nama' => $this->input->post('nama'),
			'password' => password_hash($nik, PASSWORD_BCRYPT),
			'tempat_lahir' => $this->input->post('tempat_lahir'),
			'tanggal_lahir' => $this->input->post('tanggal_lahir'),
			'alamat' => $alamat_lengkap, // Use formatted alamat
			'jenis_tempat_mengajar' => $this->input->post('jenis_tempat_mengajar'),
			'nama_sekolah' => $this->input->post('nama_sekolah'),
			'email' => $this->input->post('email'),
			'nomor_hp' => $this->input->post('nomor_hp'),
			'status_pernikahan' => $this->input->post('status_pernikahan'),
			'tahun_lulus_pretest' => $this->input->post('tahun_lulus_pretest'),
			'mapel_diampu' => $this->input->post('mapel_diampu'),
			'prodi_s1' => $this->input->post('prodi_s1'),
			'status_kepegawaian' => $this->input->post('status_kepegawaian'),
			'tmt_mengajar' => $this->input->post('tmt_mengajar'),
			'lama_mengajar' => $this->input->post('lama_mengajar'),
			'nama_ayah' => $this->input->post('nama_ayah'),
			'nama_ibu' => $this->input->post('nama_ibu'),
			'scan_ijazah_s1' => $documents['scan_ijazah_s1'],
			'scan_sk_mengajar' => $documents['scan_sk_mengajar'],
			'scan_pakta_integritas' => $documents['scan_pakta_integritas'],
			'scan_surat_izin_belajar' => $documents['scan_surat_izin_belajar'],
			'scan_penyetaraan_ijazah' => $documents['scan_penyetaraan_ijazah'],
			'foto_ktp' => $documents['foto_ktp'],
			'surat_keterangan_sehat' => $documents['surat_keterangan_sehat'],
			'photo' => $photo,
			'kode_kec'              => $this->input->post('kode_kec', TRUE),
			'kode_pt'              => $this->input->post('kode_pt', TRUE),
			'kode_ps'              => $this->input->post('kode_ps', TRUE),
			'nama_kampus'          => $this->input->post('nama_kampus', TRUE),
			'mhs_tahun' => date('Y'),
			'status' => 'telah registrasi',

			// **Tambahan: Set tahun_ajar_id dan batch_id berdasarkan konfigurasi aktif**
			'tahun_ajar_id' => $active_config->tahun_ajar_id,
			'batch_id' => $active_config->batch_id

		];

		// **7️⃣ Simpan ke Database (Insert atau Update)**
		if ($isUpdate) {
			// Update data yang sudah ada
			$this->db->where('nik', $nik);
			$this->db->update('mahasiswa', $data);
			$this->session->set_flashdata('success', 'Data lapor diri berhasil diperbarui. Tahun Ajar: ' . $active_config->tahun_ajar_label . ', Batch: ' . $active_config->nama_batch);
		} else {
			// Insert data baru
			$this->Mahasiswa_model->insert($data);
			$this->session->set_flashdata('success', 'Data lapor diri berhasil disimpan. Tahun Ajar: ' . $active_config->tahun_ajar_label . ', Batch: ' . $active_config->nama_batch);
		}
		redirect('welcome');
	}

	/**
	 * Process photo upload
	 * @return string|false Returns filename on success, false on failure
	 */
	private function processPhotoUpload()
	{
		// Debug info untuk $_FILES
		if (ENVIRONMENT !== 'production') {
			log_message('debug', 'FILES data: ' . print_r($_FILES, true));
		}

		// Validasi tipe file
		$allowed_types = array('jpg', 'jpeg', 'png', 'gif');
		$file_extension = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

		if (!in_array($file_extension, $allowed_types)) {
			$this->session->set_flashdata('error', 'Tipe file tidak diizinkan. Gunakan: JPG, JPEG, PNG, atau GIF');
			redirect('lapor-diri');
			return false;
		}

		// Validasi ukuran file (max 2MB)
		if ($_FILES['photo']['size'] > 2097152) {
			$this->session->set_flashdata('error', 'Ukuran file terlalu besar. Maksimal 2MB');
			redirect('lapor-diri');
			return false;
		}

		// Setup path dan nama file
		$upload_path = './uploads/';
		if (!is_dir($upload_path)) {
			if (!mkdir($upload_path, 0777, true)) {
				$this->session->set_flashdata('error', 'Gagal membuat folder uploads');
				redirect('lapor-diri');
				return false;
			}
		}

		$file_name = time() . '_' . uniqid() . '.' . $file_extension;
		$file_path = $upload_path . $file_name;

		// Upload menggunakan move_uploaded_file
		if (move_uploaded_file($_FILES['photo']['tmp_name'], $file_path)) {
			if (ENVIRONMENT !== 'production') {
				log_message('debug', 'File uploaded successfully: ' . $file_name);
			}
			return $file_name;
		} else {
			$error_msg = 'Gagal mengupload foto. ';
			if (!empty($_FILES['photo']['error'])) {
				$upload_errors = array(
					UPLOAD_ERR_INI_SIZE => 'File terlalu besar (php.ini)',
					UPLOAD_ERR_FORM_SIZE => 'File terlalu besar (form)',
					UPLOAD_ERR_PARTIAL => 'Upload tidak lengkap',
					UPLOAD_ERR_NO_FILE => 'Tidak ada file',
					UPLOAD_ERR_NO_TMP_DIR => 'Folder temp tidak ada',
					UPLOAD_ERR_CANT_WRITE => 'Tidak bisa menulis file',
					UPLOAD_ERR_EXTENSION => 'Extension error'
				);
				$error_msg .= isset($upload_errors[$_FILES['photo']['error']]) ?
					$upload_errors[$_FILES['photo']['error']] : 'Error code: ' . $_FILES['photo']['error'];
			}
			$this->session->set_flashdata('error', $error_msg);
			redirect('lapor-diri');
			return false;
		}
	}

	/**
	 * Process document uploads (PDF files)
	 * @param bool $isUpdate Whether this is an update or new insert
	 * @param object $existingUser Existing user data if update
	 * @return array|false Returns array of document filenames on success, false on failure
	 */
	private function processDocumentUploads($isUpdate = false, $existingUser = null)
	{
		$documents = [];

		// File upload fields (only scan ijazah)
		$file_fields = [
			'scan_ijazah_s1' => 'Scan Ijazah S-1'
		];

		// Google Drive URL fields
		$url_fields = [
			'link_sk_mengajar' => 'Link SK Mengajar',
			'link_pakta_integritas' => 'Link Pakta Integritas',
			'link_surat_izin_belajar' => 'Link Surat Izin Belajar',
			'link_foto_ktp' => 'Link Foto KTP',
			'link_surat_keterangan_sehat' => 'Link Surat Keterangan Sehat',
			'link_penyetaraan_ijazah' => 'Link Penyetaraan Ijazah'
		];

		// Process file uploads (only scan ijazah)
		foreach ($file_fields as $field => $label) {
			// Check if file was uploaded
			if (!empty($_FILES[$field]['name']) && $_FILES[$field]['error'] == UPLOAD_ERR_OK) {
				// Process new upload
				$uploaded_file = $this->processFileUpload($field, $label);
				if ($uploaded_file === false) {
					return false; // Error already handled in processFileUpload
				}
				$documents[$field] = $uploaded_file;

				// Delete old file if this is an update
				if ($isUpdate && $existingUser && !empty($existingUser->$field)) {
					$old_file = './uploads/documents/' . $existingUser->$field;
					if (file_exists($old_file)) {
						unlink($old_file);
					}
				}
			} elseif ($isUpdate && $existingUser && !empty($existingUser->$field)) {
				// Keep existing file for update
				$documents[$field] = $existingUser->$field;
			} else {
				// Required field missing for new registration
				if (!$isUpdate) {
					$this->session->set_flashdata('error', $label . ' wajib diupload untuk pendaftaran baru.');
					redirect('lapor-diri');
					return false;
				}
				$documents[$field] = null;
			}
		}

		// Process Google Drive URLs
		foreach ($url_fields as $field => $label) {
			$url_value = $this->input->post($field);
			$isOptional = ($field === 'link_penyetaraan_ijazah'); // Only this field is optional

			if (!empty($url_value)) {
				// Validate Google Drive URL - support both http and https
				if (!preg_match('/^https?:\/\/(drive|docs)\.google\.com\//', $url_value)) {
					$this->session->set_flashdata('error', $label . ' harus berupa link Google Drive yang valid (drive.google.com atau docs.google.com).');
					redirect('lapor-diri');
					return false;
				}

				// Map URL field to database field name
				$db_field = str_replace('link_', 'scan_', $field);
				if ($field === 'link_foto_ktp') {
					$db_field = 'foto_ktp';
				} elseif ($field === 'link_surat_keterangan_sehat') {
					$db_field = 'surat_keterangan_sehat';
				}

				$documents[$db_field] = $url_value;
			} elseif ($isUpdate && $existingUser) {
				// Keep existing value for update
				$db_field = str_replace('link_', 'scan_', $field);
				if ($field === 'link_foto_ktp') {
					$db_field = 'foto_ktp';
				} elseif ($field === 'link_surat_keterangan_sehat') {
					$db_field = 'surat_keterangan_sehat';
				}
				$documents[$db_field] = $existingUser->$db_field ?? null;
			} elseif (!$isOptional) {
				// Required field missing
				if (!$isUpdate) {
					$this->session->set_flashdata('error', $label . ' wajib diisi untuk pendaftaran baru.');
					redirect('lapor-diri');
					return false;
				}
				$db_field = str_replace('link_', 'scan_', $field);
				if ($field === 'link_foto_ktp') {
					$db_field = 'foto_ktp';
				} elseif ($field === 'link_surat_keterangan_sehat') {
					$db_field = 'surat_keterangan_sehat';
				}
				$documents[$db_field] = null;
			} else {
				// Optional field
				$db_field = str_replace('link_', 'scan_', $field);
				if ($field === 'link_foto_ktp') {
					$db_field = 'foto_ktp';
				} elseif ($field === 'link_surat_keterangan_sehat') {
					$db_field = 'surat_keterangan_sehat';
				}
				$documents[$db_field] = null;
			}
		}

		return $documents;
	}

	/**
	 * Process single file upload
	 * @param string $field_name Form field name
	 * @param string $label Human readable label for error messages
	 * @return string|false Returns filename on success, false on failure
	 */
	private function processFileUpload($field_name, $label)
	{
		// catatan: dipakai untuk scan_ijazah_s1
		if (ENVIRONMENT !== 'production') {
			log_message('debug', 'Processing file upload for ' . $field_name . ': ' . print_r($_FILES[$field_name] ?? [], true));
		}

		if (empty($_FILES[$field_name]['name']) || $_FILES[$field_name]['error'] !== UPLOAD_ERR_OK) {
			$this->session->set_flashdata('error', 'Tidak ada file ' . $label . ' yang diunggah atau terjadi error.');
			redirect('lapor-diri');
			return false;
		}

		$allowed_types = ['pdf', 'jpg', 'jpeg', 'png'];
		$file_extension = strtolower(pathinfo($_FILES[$field_name]['name'], PATHINFO_EXTENSION));
		if (!in_array($file_extension, $allowed_types, true)) {
			$this->session->set_flashdata('error', $label . ' harus berupa PDF/JPG/PNG.');
			redirect('lapor-diri');
			return false;
		}

		// 5MB
		if ($_FILES[$field_name]['size'] > 5 * 1024 * 1024) {
			$this->session->set_flashdata('error', $label . ' terlalu besar. Maksimal 5MB.');
			redirect('lapor-diri');
			return false;
		}

		$upload_path = './uploads/documents/';
		if (!is_dir($upload_path) && !mkdir($upload_path, 0777, true)) {
			$this->session->set_flashdata('error', 'Gagal membuat folder untuk dokumen.');
			redirect('lapor-diri');
			return false;
		}

		$file_name = $field_name . '_' . time() . '_' . uniqid('', true) . '.' . $file_extension;
		$file_path = $upload_path . $file_name;

		// Validasi mime (why: hindari spoof ext)
		$finfo = finfo_open(FILEINFO_MIME_TYPE);
		$mime = finfo_file($finfo, $_FILES[$field_name]['tmp_name']);
		finfo_close($finfo);
		$allowed_mimes = [
			'application/pdf',
			'image/jpeg',
			'image/png'
		];
		if (!in_array($mime, $allowed_mimes, true)) {
			$this->session->set_flashdata('error', 'Tipe MIME tidak valid untuk ' . $label . '.');
			redirect('lapor-diri');
			return false;
		}

		if (move_uploaded_file($_FILES[$field_name]['tmp_name'], $file_path)) {
			if (ENVIRONMENT !== 'production') {
				log_message('debug', 'Document uploaded successfully: ' . $file_name);
			}
			return $file_name;
		}

		$error_msg = 'Gagal mengupload ' . $label . '.';
		if (!empty($_FILES[$field_name]['error'])) {
			$upload_errors = [
				UPLOAD_ERR_INI_SIZE => 'File terlalu besar (php.ini)',
				UPLOAD_ERR_FORM_SIZE => 'File terlalu besar (form)',
				UPLOAD_ERR_PARTIAL => 'Upload tidak lengkap',
				UPLOAD_ERR_NO_FILE => 'Tidak ada file',
				UPLOAD_ERR_NO_TMP_DIR => 'Folder temp tidak ada',
				UPLOAD_ERR_CANT_WRITE => 'Tidak bisa menulis file',
				UPLOAD_ERR_EXTENSION => 'Extension error',
			];
		if (move_uploaded_file($_FILES[$field_name]['tmp_name'], $file_path)) {
			if (ENVIRONMENT !== 'production') {
				log_message('debug', 'Document uploaded successfully: ' . $file_name);
			}
			return $file_name;
		}

		$error_msg = 'Gagal mengupload ' . $label . '.';
		if (!empty($_FILES[$field_name]['error'])) {
			$upload_errors = [
				UPLOAD_ERR_INI_SIZE => 'File terlalu besar (php.ini)',
				UPLOAD_ERR_FORM_SIZE => 'File terlalu besar (form)',
				UPLOAD_ERR_PARTIAL => 'Upload tidak lengkap',
				UPLOAD_ERR_NO_FILE => 'Tidak ada file',
				UPLOAD_ERR_NO_TMP_DIR => 'Folder temp tidak ada',
				UPLOAD_ERR_CANT_WRITE => 'Tidak bisa menulis file',
				UPLOAD_ERR_EXTENSION => 'Extension error',
			];
			$error_msg .= ' ' . ($upload_errors[$_FILES[$field_name]['error']] ?? ('Error code: ' . $_FILES[$field_name]['error']));
		}
		$this->session->set_flashdata('error', $error_msg);
		redirect('lapor-diri');
		return false;
	}

	/**
	 * Download dokumen mahasiswa
	 * @param string $filename Nama file dokumen
	 */
	public function download_document($filename = '')
	{
		if (empty($filename)) {
			show_404();
			return;
		}

		$file_path = './uploads/documents/' . $filename;

		if (!file_exists($file_path)) {
			show_404();
			return;
		}

		// Check if user has permission to access this file
		// For public access to documents, allow viewing
		// Security is handled by file location and proper validation
		// Uncomment the lines below if you want to restrict access:
		/*
		$user_id = $this->session->userdata('user_id');
		$admin_logged_in = $this->session->userdata('logged_in');
		
		if (!$user_id && !$admin_logged_in) {
			redirect('MahasiswaAuth/login');
			return;
		}
		*/

		// Force download
		$this->load->helper('download');
		$data = file_get_contents($file_path);
		force_download($filename, $data);
	}

	/**
	 * Download document by field name and mahasiswa ID
	 * URL: mahasiswa/download_document/scan_ijazah_s1/123
	 */
	public function download_document_by_field($field_name = '', $mahasiswa_id = '')
	{
		if (empty($field_name) || empty($mahasiswa_id)) {
			show_404();
			return;
		}

		// Load mahasiswa data
		$mahasiswa = $this->Mahasiswa_model->getById($mahasiswa_id);
		if (!$mahasiswa) {
			show_404();
			return;
		}

		// Get filename from database field
		$filename = $mahasiswa->$field_name ?? '';

		if (empty($filename)) {
			$this->session->set_flashdata('error', 'File tidak ditemukan');
			redirect($_SERVER['HTTP_REFERER'] ?? 'mahasiswa');
			return;
		}

		// For uploaded files (like scan_ijazah_s1), build the file path
		if ($field_name === 'scan_ijazah_s1') {
			$file_path = './uploads/documents/' . $filename;

			if (!file_exists($file_path)) {
				$this->session->set_flashdata('error', 'File tidak ditemukan di server');
				redirect($_SERVER['HTTP_REFERER'] ?? 'mahasiswa');
				return;
			}

			// Check if user has permission to access this file
			// For public access to documents, allow viewing
			// Security is handled by file location and proper validation
			// Uncomment the lines below if you want to restrict access:
			/*
			$user_id = $this->session->userdata('user_id');
			$admin_logged_in = $this->session->userdata('logged_in');
			
			if (!$user_id && !$admin_logged_in) {
				redirect('MahasiswaAuth/login');
				return;
			}
			*/

			// Set proper headers for PDF
			$this->load->helper('file');
			$mime_type = get_mime_by_extension($file_path);

			header('Content-Type: ' . $mime_type);
			header('Content-Disposition: inline; filename="' . basename($filename) . '"');
			header('Content-Length: ' . filesize($file_path));

			// Output file content
			readfile($file_path);
			exit;
		}

		// For other files (Google Drive links), redirect to the URL
		if (filter_var($filename, FILTER_VALIDATE_URL)) {
			redirect($filename);
			return;
		}

		// If not a valid URL and not a local file, show error
		$this->session->set_flashdata('error', 'File tidak dapat diakses');
		redirect($_SERVER['HTTP_REFERER'] ?? 'mahasiswa');
	}

	// Method test upload untuk debugging
	public function test_upload_form()
	{
		$this->load->view('test_upload');
	}

	public function test_upload()
	{
		echo "<h3>Upload Test Debug</h3>";
		echo "<pre>";
		echo "PHP Version: " . PHP_VERSION . "\n";
		echo "CodeIgniter Version: " . CI_VERSION . "\n";
		echo "Upload Max Filesize: " . ini_get('upload_max_filesize') . "\n";
		echo "Post Max Size: " . ini_get('post_max_size') . "\n";
		echo "File Uploads: " . (ini_get('file_uploads') ? 'ON' : 'OFF') . "\n";
		echo "\n";

		echo "FILES Array:\n";
		print_r($_FILES);
		echo "\n";

		if (!empty($_FILES['photo']['name'])) {
			echo "Processing file...\n";

			$upload_path = './uploads/';
			if (!is_dir($upload_path)) {
				mkdir($upload_path, 0777, true);
				echo "Created uploads directory\n";
			}

			$file_name = 'test_' . time() . '_' . $_FILES['photo']['name'];
			$file_path = $upload_path . $file_name;

			echo "Attempting to move file to: " . $file_path . "\n";
			echo "File size: " . $_FILES['photo']['size'] . " bytes\n";
			echo "File type: " . $_FILES['photo']['type'] . "\n";
			echo "File error: " . $_FILES['photo']['error'] . "\n";
			echo "Temp file: " . $_FILES['photo']['tmp_name'] . "\n";
			echo "Temp file exists: " . (file_exists($_FILES['photo']['tmp_name']) ? 'YES' : 'NO') . "\n";

			if (move_uploaded_file($_FILES['photo']['tmp_name'], $file_path)) {
				echo "\nSUCCESS: File uploaded successfully!\n";
				echo "File saved as: " . $file_name . "\n";
				$this->session->set_flashdata('success', 'Upload berhasil: ' . $file_name);
			} else {
				echo "\nFAILED: Upload failed\n";
				$this->session->set_flashdata('error', 'Upload gagal');
			}
		} else {
			echo "No file uploaded\n";
		}

		echo "</pre>";
		echo '<br><a href="' . site_url('mahasiswa/test_upload_form') . '">Back to form</a>';
	}

	public function delete($id)
	{
		$mahasiswa = $this->Mahasiswa_model->getById($id);

		if (!$mahasiswa) {
			$this->session->set_flashdata('error', 'Mahasiswa tidak ditemukan!');
			redirect('mahasiswa');
		}

		if ($mahasiswa->photo) {
			$photoPath = FCPATH . 'uploads/' . $mahasiswa->photo;
			if (file_exists($photoPath)) {
				unlink($photoPath); // Hapus foto dari folder uploads
			}
		}
		$this->Mahasiswa_model->delete($id);
		$this->session->set_flashdata('success', 'Mahasiswa berhasil dihapus!');
		redirect('mahasiswa');
	}

	public function update()
	{
		$id = $this->input->post('id');
		$data = [
			'nama'                  => $this->input->post('nama', TRUE),
			'email'                 => $this->input->post('email', TRUE),
			'alamat'                => $this->input->post('alamat', TRUE),
			// 'jenis_tempat_mengajar' => $this->input->post('jenis_tempat_mengajar', TRUE),
			'nama_sekolah'          => $this->input->post('nama_sekolah', TRUE),
			'tempat_lahir'          => $this->input->post('tempat_lahir', TRUE),
			'tanggal_lahir'         => $this->input->post('tanggal_lahir', TRUE),
			'nomor_hp'              => $this->input->post('nomor_hp', TRUE),
			'tahun_lulus_pretest'   => $this->input->post('tahun_lulus_pretest', TRUE),
			'mapel_diampu'          => $this->input->post('mapel_diampu', TRUE),
			'prodi_s1'              => $this->input->post('prodi_s1', TRUE),
			// 'status_kepegawaian'    => $this->input->post('status_kepegawaian', TRUE),
			// 'tmt_mengajar'          => $this->input->post('tmt_mengajar', TRUE),
			// 'lama_mengajar'         => $this->input->post('lama_mengajar', TRUE),
			// 'nama_ayah'             => $this->input->post('nama_ayah', TRUE),
			// 'nama_ibu'              => $this->input->post('nama_ibu', TRUE),
			'status_pernikahan'     => $this->input->post('status_pernikahan', TRUE),
			'scan_ijazah_s1'        => $this->input->post('scan_ijazah_s1', TRUE),
			'scan_sk_mengajar'      => $this->input->post('scan_sk_mengajar', TRUE),
			'scan_pakta_integritas' => $this->input->post('scan_pakta_integritas', TRUE),
			'scan_surat_izin_belajar' => $this->input->post('scan_surat_izin_belajar', TRUE),
			'scan_penyetaraan_ijazah' => $this->input->post('scan_penyetaraan_ijazah', TRUE),
			'foto_ktp'              => $this->input->post('foto_ktp', TRUE)
		];
		// Jika password diisi, update password
		$password = $this->input->post('password');
		if (!empty($password)) {
			$data['password'] = password_hash($password, PASSWORD_BCRYPT);
		}
		// Jika ada foto baru yang diupload
		if (!empty($_FILES['photo']['name'])) {
			$config['upload_path']   = './uploads/';
			$config['allowed_types'] = 'jpg|jpeg|png';
			$config['file_name']     = time() . '_' . $_FILES['photo']['name'];

			$this->load->library('upload', $config);

			if ($this->upload->do_upload('photo')) {
				$uploadData = $this->upload->data();
				$data['photo'] = $uploadData['file_name'];
			}
		}
		// Update data di database
		$this->db->where('id', $id);
		$update = $this->db->update('mahasiswa', $data);

		if ($update) {
			$this->session->set_flashdata('success', 'Data berhasil diperbarui.');
		} else {
			$this->session->set_flashdata('error', 'Gagal memperbarui data.');
		}
		redirect('Mahasiswa');
	}

	public function detail($id)
	{
		$data['mahasiswa'] = $this->db->get_where('mahasiswa', ['id' => $id])->row();
		$nik = $data['mahasiswa']->nik;
		$data['tugas'] = $this->Mahasiswa_model->getTugasByNik($nik);
		if (!$data['mahasiswa']) {
			show_404(); // Tampilkan error 404 jika data tidak ditemukan
		}
		$this->load->view('Mahasiswa/detail_mahasiswa', $data);
	}

	public function updateFront()
	{
		$id = $this->input->post('id');
		$role = $this->session->userdata('role');
		// Ambil data mahasiswa lama untuk menghapus foto lama jika ada
		$mahasiswa = $this->db->get_where('mahasiswa', ['id' => $id])->row();
		// Data yang akan diupdate (tanpa password terlebih dahulu)
		$data = [
			'nama'                  => $this->input->post('nama', TRUE),
			'email'                 => $this->input->post('email', TRUE),
			'alamat'                => $this->input->post('alamat', TRUE),
			'jenis_tempat_mengajar' => $this->input->post('jenis_tempat_mengajar', TRUE),
			'nama_sekolah'          => $this->input->post('nama_sekolah', TRUE),
			'tempat_lahir'          => $this->input->post('tempat_lahir', TRUE),
			'tanggal_lahir'         => $this->input->post('tanggal_lahir', TRUE),
			'nomor_hp'              => $this->input->post('nomor_hp', TRUE),
			'tahun_lulus_pretest'   => $this->input->post('tahun_lulus_pretest', TRUE),
			'mapel_diampu'          => $this->input->post('mapel_diampu', TRUE),
			'nama_kampus'           => $this->input->post('nama_kampus', TRUE),
			'prodi_s1'              => $this->input->post('prodi_s1', TRUE),
			'status_kepegawaian'    => $this->input->post('status_kepegawaian', TRUE),
			'tmt_mengajar'          => $this->input->post('tmt_mengajar', TRUE),
			'lama_mengajar'         => $this->input->post('lama_mengajar', TRUE),
			'nama_ayah'             => $this->input->post('nama_ayah', TRUE),
			'nama_ibu'              => $this->input->post('nama_ibu', TRUE),
			'status_pernikahan'     => $this->input->post('status_pernikahan', TRUE),

			// URL based (tetap string)
			'scan_sk_mengajar'        => $this->input->post('scan_sk_mengajar', TRUE),
			'scan_pakta_integritas'   => $this->input->post('scan_pakta_integritas', TRUE),
			'scan_surat_izin_belajar' => $this->input->post('scan_surat_izin_belajar', TRUE),
			'scan_penyetaraan_ijazah' => $this->input->post('scan_penyetaraan_ijazah', TRUE),
			'foto_ktp'                => $this->input->post('foto_ktp', TRUE),
			'surat_keterangan_sehat'  => $this->input->post('surat_keterangan_sehat', TRUE),

			'kode_kec' => $this->input->post('kode_kec', TRUE),
			'kode_ps'  => $this->input->post('kode_ps', TRUE),
			'kode_pt'  => $this->input->post('kode_pt', TRUE),
		];

		// Password opsional
		$password = $this->input->post('password');
		if (!empty($password)) {
			$data['password'] = password_hash($password, PASSWORD_BCRYPT);
		}

		// Upload Pas Foto (opsional)
		if (!empty($_FILES['photo']['name']) && $_FILES['photo']['error'] == UPLOAD_ERR_OK) {
			// Validasi tipe file
			$allowed_types = array('jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp');
			$file_extension = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

			if (!in_array($file_extension, $allowed_types)) {
				$this->session->set_flashdata('error', 'Tipe file foto tidak diizinkan. Gunakan: JPG, JPEG, PNG, GIF, BMP, atau WebP');
				redirect('tugas/semua_tugas');
				return;
			}

			// Validasi ukuran file (max 10MB)
			if ($_FILES['photo']['size'] > 10485760) {
				$this->session->set_flashdata('error', 'Ukuran file foto terlalu besar. Maksimal 10MB');
				redirect('tugas/semua_tugas');
				return;
			}

			// Setup path dan nama file
			$upload_path = './uploads/';
			if (!is_dir($upload_path)) {
				if (!mkdir($upload_path, 0777, true)) {
					$this->session->set_flashdata('error', 'Gagal membuat folder uploads');
					redirect('tugas/semua_tugas');
					return;
				}
			}

			$file_name = time() . '_' . uniqid() . '.' . $file_extension;
			$file_path = $upload_path . $file_name;

			// Upload menggunakan move_uploaded_file (seperti di lapor_diri)
			if (move_uploaded_file($_FILES['photo']['tmp_name'], $file_path)) {
				$data['photo'] = $file_name;

				// Hapus foto lama
				if (!empty($mahasiswa->photo) && file_exists('./uploads/' . $mahasiswa->photo)) {
					@unlink('./uploads/' . $mahasiswa->photo);
				}
			} else {
				$error_msg = 'Gagal mengupload foto. ';
				if (!empty($_FILES['photo']['error'])) {
					$upload_errors = array(
						UPLOAD_ERR_INI_SIZE => 'File terlalu besar (php.ini)',
						UPLOAD_ERR_FORM_SIZE => 'File terlalu besar (form)',
						UPLOAD_ERR_PARTIAL => 'Upload tidak lengkap',
						UPLOAD_ERR_NO_FILE => 'Tidak ada file',
						UPLOAD_ERR_NO_TMP_DIR => 'Folder temp tidak ada',
						UPLOAD_ERR_CANT_WRITE => 'Tidak bisa menulis file',
						UPLOAD_ERR_EXTENSION => 'Extension error'
					);
					$error_msg .= isset($upload_errors[$_FILES['photo']['error']]) ?
						$upload_errors[$_FILES['photo']['error']] : 'Error code: ' . $_FILES['photo']['error'];
				}
				$this->session->set_flashdata('error', $error_msg);
				redirect('tugas/semua_tugas');
				return;
			}
		}

		// Upload Scan Ijazah S1 (opsional; simpan di uploads/documents)
		if (!empty($_FILES['scan_ijazah_s1']['name'])) {
			$uploadedDoc = $this->processFileUpload('scan_ijazah_s1', 'Scan Ijazah S-1');
			if ($uploadedDoc === false) {
				return; // processFileUpload sudah redirect + flash error
			}
			// Hapus file lama jika sebelumnya file lokal (bukan URL)
			if (!empty($mahasiswa->scan_ijazah_s1) && !filter_var($mahasiswa->scan_ijazah_s1, FILTER_VALIDATE_URL)) {
				$oldPath = './uploads/documents/' . $mahasiswa->scan_ijazah_s1;
				if (file_exists($oldPath)) {
					@unlink($oldPath);
				}
			}
			$data['scan_ijazah_s1'] = $uploadedDoc;
		} else {
			// Pertahankan nilai lama jika tidak ada upload baru
			$data['scan_ijazah_s1'] = $mahasiswa->scan_ijazah_s1;
		}

		// Update
		$this->db->where('id', $id);
		$update = $this->db->update('mahasiswa', $data);

		if ($update) {
			$this->session->set_flashdata('success', 'Data berhasil diperbarui.');
		} else {
			$this->session->set_flashdata('error', 'Gagal memperbarui data.');
		}

		redirect('tugas/semua_tugas');
	}


	public function update_data_prodi()
	{
		$id = $this->input->post('id');
		$role = $this->session->userdata('role');
		// Ambil data mahasiswa lama untuk menghapus foto lama jika ada
		$mahasiswa = $this->db->get_where('mahasiswa', ['id' => $id])->row();
		// Data yang akan diupdate (tanpa password terlebih dahulu)
		$data = [

			'prodi_s1' => $this->input->post('prodi_s1', TRUE),
			'nama_kampus' => $this->input->post('nama_kampus', TRUE)
		];
		// Update data di database
		$this->db->where('id', $id);
		$update = $this->db->update('mahasiswa', $data);

		if ($update) {
			$this->session->set_flashdata('success', 'Data berhasil diperbarui.');
		} else {
			$this->session->set_flashdata('error', 'Gagal memperbarui data.');
		}

		redirect('tugas/semua_tugas');
	}

	public function penilaian($nik)
	{
		if (!in_array($this->session->userdata('role'), ['dosen', 'admin'])) {
			$this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
			redirect('DosenAuth/login');
		}
		$data['mahasiswa'] = $this->Mahasiswa_model->getMahasiswaByNik($nik);
		$data['tugas'] = $this->Mahasiswa_model->getTugasByNik($nik);
		$this->load->view('Mahasiswa/penilaian', $data);
	}

	public function simpan_nilai()
	{
		$nik = $this->input->post('nik');
		$nidn = $this->session->userdata('nidn'); // Ambil NIDN dari sesi dosen yang login

		// Ambil nilai step & konversi ke integer untuk mencegah error
		$nilai_step1 = (int) $this->input->post('nilai_step1');
		$nilai_step2 = (int) $this->input->post('nilai_step2');
		$nilai_step3 = (int) $this->input->post('nilai_step3');
		$nilai_step4 = (int) $this->input->post('nilai_step4');
		$nilai_step5 = (int) $this->input->post('nilai_step5');

		// Hitung total nilai dengan skala 1-100
		$total_nilai = ($nilai_step1 + $nilai_step2 + $nilai_step3 + $nilai_step4 + $nilai_step5) / 5;

		// Pastikan total nilai berada dalam rentang 1-100
		$total_nilai = max(1, min(100, round($total_nilai)));

		// Data yang akan disimpan
		$data = [
			'nilai_step1' => $nilai_step1,
			'nilai_step2' => $nilai_step2,
			'nilai_step3' => $nilai_step3,
			'nilai_step4' => $nilai_step4,
			'nilai_step5' => $nilai_step5,
			'total_nilai' => $total_nilai,
			'tgl_dinilai' => date('Y-m-d'), // Simpan tanggal penilaian
		];

		// Simpan ke database
		$this->Mahasiswa_model->updateNilaiMahasiswa($nik, $data);

		// Set flash message sukses
		$this->session->set_flashdata('success', 'Nilai berhasil disimpan.');

		// Redirect kembali ke daftar mahasiswa
		redirect('Mahasiswa/listdosen');
	}


	public function bagiDosenPenilai()
	{
		// Ambil semua mahasiswa yang sudah registrasi dan belum memiliki dosen penilai
		$this->db->where('status', 'telah registrasi');
		$this->db->where('dosen_penilai_nidn IS NULL', null, false);
		$mahasiswa = $this->db->get('mahasiswa')->result();

		// Ambil semua dosen
		$dosen = $this->db->get('dosen')->result();

		// Jika tidak ada dosen atau mahasiswa, hentikan proses
		if (empty($mahasiswa) || empty($dosen)) {
			$this->session->set_flashdata('error', 'Dosen atau Mahasiswa tidak tersedia.');
			redirect('mahasiswa');
		}

		// Hitung jumlah mahasiswa dan dosen
		$total_mahasiswa = count($mahasiswa);
		$total_dosen = count($dosen);

		// Pembagian mahasiswa ke dosen secara merata
		$index_dosen = 0;
		foreach ($mahasiswa as $mhs) {
			$dosen_terpilih = $dosen[$index_dosen]->nidn; // Ambil NIDN dosen

			// Update dosen penilai di tabel mahasiswa
			$this->db->where('id', $mhs->id);
			$this->db->update('mahasiswa', ['dosen_penilai_nidn' => $dosen_terpilih]);

			// Pindah ke dosen berikutnya (berulang kembali ke awal jika sudah habis)
			$index_dosen = ($index_dosen + 1) % $total_dosen;
		}

		$this->session->set_flashdata('success', 'Pembagian dosen penilai berhasil dilakukan.');
		redirect('Mahasiswa/list');
	}

	public function hapusSemuaDosenPenilai()
	{
		// Update semua mahasiswa, set kolom dosen_penilai_nidn menjadi NULL
		$this->db->update('mahasiswa', ['dosen_penilai_nidn' => NULL]);

		$this->session->set_flashdata('success', 'Semua dosen penilai telah dihapus.');
		redirect('Mahasiswa/list');
	}


	public function listdosen()
	{
		if (!in_array($this->session->userdata('role'), ['dosen', 'admin'])) {
			$this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
			redirect('DosenAuth/login');
		}

		// Load models
		$this->load->model('TahunAjar_model');
		$this->load->model('Batch_model');

		// Ambil NIDN dosen yang login dari session
		$nidn = $this->session->userdata('username');

		// Cek apakah user sudah login
		if (!$nidn) {
			redirect('DosenAuth/login'); // Redirect ke halaman login jika belum login
		}

		// Get active configuration - FILTER MAHASISWA BERDASARKAN KONFIGURASI AKTIF
		$active_config = $this->Batch_model->get_active_configuration();

		// Ambil data dosen berdasarkan NIDN yang login
		$data['dosen'] = $this->Dosen_model->getByNidn($nidn);

		// Filter mahasiswa berdasarkan dosen DAN konfigurasi aktif
		if ($active_config) {
			// Hanya tampilkan mahasiswa dengan tahun ajar dan batch yang aktif
			$data['mahasiswa'] = $this->Mahasiswa_model->getMahasiswaByDosenFiltered($nidn, $active_config->tahun_ajar_id, $active_config->batch_id);
		} else {
			// Jika tidak ada config aktif, tampilkan semua mahasiswa dosen (fallback)
			$data['mahasiswa'] = $this->Mahasiswa_model->getMahasiswaByDosen($nidn);
		}

		$totalMahasiswa = count($data['mahasiswa']); // Total mahasiswa yang dibimbing oleh dosen
		$totalBelumDinilai = $this->Mahasiswa_model->countBelumDinilaiFiltered($nidn, $active_config); // Hitung yang belum dinilai dengan filter

		// Hitung progres penilaian
		$data['totalMahasiswa'] = $totalMahasiswa;
		$data['totalBelumDinilai'] = $totalBelumDinilai;
		$data['progresPenilaian'] = ($totalMahasiswa > 0) ? round((($totalMahasiswa - $totalBelumDinilai) / $totalMahasiswa) * 100, 2) : 0;
		$data['active_config'] = $active_config;

		// Jika dosen tidak ditemukan, tampilkan error
		if (!$data['dosen']) {
			show_404();
		}

		$this->load->view('Mahasiswa/mahasiswa_list', $data);
	}

	public function tambahDosenPenilai()
	{
		$dosen_penilai_nidn = $this->input->post('dosen_penilai_nidn');
		$mahasiswa_nik = $this->input->post('mahasiswa_nik');

		// Debugging: Periksa apakah data terkirim
		if (!$dosen_penilai_nidn || !$mahasiswa_nik) {
			$this->session->set_flashdata('error', 'Data tidak lengkap.');
			redirect('dosen/detail/' . $dosen_penilai_nidn);
			return;
		}

		log_message('debug', "🟢 Update Dosen Penilai: NIK = $mahasiswa_nik, NIDN = $dosen_penilai_nidn");

		// Update dosen_penilai_nidn di database
		$updated = $this->Mahasiswa_model->updateDosenPenilai($mahasiswa_nik, $dosen_penilai_nidn);

		if ($updated) {
			$this->session->set_flashdata('success', 'Dosen penilai berhasil ditambahkan.');
		} else {
			$this->session->set_flashdata('error', '⚠️ Gagal menambahkan dosen penilai.');
		}

		// Redirect kembali ke halaman detail dosen
		redirect('dosen/detail/' . $dosen_penilai_nidn);
	}

	public function hapusDosenPenilai()
	{
		$nik = $this->input->post('nik');

		if (!$nik) {
			$this->session->set_flashdata('error', 'Mahasiswa tidak ditemukan.');
			redirect($_SERVER['HTTP_REFERER']);
		}

		$deleted = $this->Mahasiswa_model->hapusDosenPenilai($nik);

		if ($deleted) {
			$this->session->set_flashdata('success', 'Dosen penilai berhasil dihapus.');
		} else {
			$this->session->set_flashdata('error', 'Gagal menghapus dosen penilai.');
		}

		redirect($_SERVER['HTTP_REFERER']); // Kembali ke halaman sebelumnya
	}
	public function update_status()
	{
		$id = $this->input->post('id', TRUE);
		$status = $this->input->post('status', TRUE);
		$catatan = $this->input->post('catatan', TRUE) ?? 'Tidak ada catatan';

		// Ambil nama validator dari session
		$validator = $this->session->userdata('gelar_depan') . ' ' . $this->session->userdata('nama') . ', ' . $this->session->userdata('gelar_belakang');
		$validator = trim($validator, ' ,'); // Hapus koma atau spasi berlebih jika gelar kosong

		if (!$id || !$status) {
			echo json_encode(['success' => false, 'message' => 'Data tidak valid!']);
			return;
		}

		// Cek apakah ID ada di database
		$cek_mahasiswa = $this->db->get_where('mahasiswa', ['id' => $id])->row();
		if (!$cek_mahasiswa) {
			echo json_encode(['success' => false, 'message' => 'Mahasiswa tidak ditemukan!']);
			return;
		}

		// Data yang akan diperbarui
		$data = [
			'status'  => $status,
			'catatan' => $catatan,
			'validator' => $validator
		];

		// Update database
		$this->db->where('id', $id);
		$update = $this->db->update('mahasiswa', $data);

		if ($update) {
			echo json_encode(['success' => true, 'message' => 'Data berhasil diperbarui.', 'validator' => $validator]);
		} else {
			echo json_encode(['success' => false, 'message' => 'Gagal memperbarui data.', 'error' => $this->db->error()]);
		}
	}

	public function update_status_massal()
	{
		// Clear any previous output
		ob_clean();

		// Set JSON header
		header('Content-Type: application/json');

		try {
			$status_baru = $this->input->post('status', TRUE);
			$catatan = $this->input->post('catatan', TRUE) ?? 'Update massal';

			// Ambil nama validator dari session
			$validator = trim(
				($this->session->userdata('gelar_depan') ?? '') . ' ' .
					($this->session->userdata('nama') ?? 'Admin') . ', ' .
					($this->session->userdata('gelar_belakang') ?? ''),
				' ,'
			);

			if (empty($status_baru)) {
				echo json_encode(['success' => false, 'message' => 'Status baru tidak valid!']);
				exit;
			}

			// Ambil konfigurasi yang sedang aktif
			$active_config = $this->Batch_model->get_active_configuration();

			if (!$active_config) {
				echo json_encode(['success' => false, 'message' => 'Tidak ada konfigurasi tahun ajar dan batch yang aktif. Hubungi admin untuk mengaktifkan konfigurasi terlebih dahulu.']);
				exit;
			}

			// Status yang akan diperbarui secara massal
			$status_lama = ['menunggu validasi', 'data ditolak', 'belum mendaftar'];

			// Hitung jumlah record yang akan diupdate terlebih dahulu
			$this->db->select('COUNT(*) as total');
			$this->db->from('mahasiswa');
			$this->db->where_in('status', $status_lama);
			$this->db->where('tahun_ajar_id', $active_config->tahun_ajar_id);
			$this->db->where('batch_id', $active_config->batch_id);
			$count_result = $this->db->get();
			$affected_count = $count_result->row()->total;

			if ($affected_count == 0) {
				echo json_encode([
					'success' => true,
					'message' => 'Tidak ada mahasiswa yang perlu diupdate pada batch aktif.',
					'affected_count' => 0
				]);
				exit;
			}

			// Data yang akan diperbarui
			$update_data = [
				'status' => $status_baru,
				'catatan' => $catatan,
				'validator' => $validator
			];

			// Lakukan update
			$this->db->where_in('status', $status_lama);
			$this->db->where('tahun_ajar_id', $active_config->tahun_ajar_id);
			$this->db->where('batch_id', $active_config->batch_id);
			$update_result = $this->db->update('mahasiswa', $update_data);

			if ($update_result) {
				$message = "Berhasil memperbarui status $affected_count mahasiswa pada {$active_config->tahun_ajar_label} - {$active_config->batch_nama}.";
				echo json_encode([
					'success' => true,
					'message' => $message,
					'affected_count' => $affected_count,
					'validator' => $validator
				]);
			} else {
				echo json_encode([
					'success' => false,
					'message' => 'Gagal memperbarui data di database.',
					'db_error' => $this->db->error()
				]);
			}
		} catch (Exception $e) {
			echo json_encode([
				'success' => false,
				'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
			]);
		}

		exit; // Pastikan tidak ada output tambahan
	}
	//-----------------------------------
	public function mhs_nim()
	{
		$data['mahasiswa'] = $this->Mahasiswa_model->get_all();
		$this->load->view('Mahasiswa', $data);
	}

	public function generate_nim()
	{
		// Clear any previous output
		ob_clean();

		try {
			// Ambil konfigurasi yang sedang aktif
			$active_config = $this->Batch_model->get_active_configuration();

			if (!$active_config) {
				$this->session->set_flashdata('error', 'Tidak ada konfigurasi tahun ajar dan batch yang aktif. Hubungi admin untuk mengaktifkan konfigurasi terlebih dahulu.');
				redirect('mahasiswa');
				return;
			}

			// Generate NIM hanya untuk mahasiswa pada batch aktif
			$result = $this->Mahasiswa_model->generate_nim_filtered($active_config->tahun_ajar_id, $active_config->batch_id);

			if ($result['success']) {
				$this->session->set_flashdata(
					'success',
					"Berhasil generate NIM untuk {$result['count']} mahasiswa pada {$active_config->tahun_ajar_label} - {$active_config->batch_nama}."
				);
			} else {
				$this->session->set_flashdata('error', $result['message']);
			}
		} catch (Exception $e) {
			$this->session->set_flashdata('error', 'Terjadi kesalahan saat generate NIM: ' . $e->getMessage());
		}

		redirect('mahasiswa');
	}

	public function delete_all_nim()
	{
		// Clear any previous output
		ob_clean();

		try {
			// Ambil konfigurasi yang sedang aktif
			$active_config = $this->Batch_model->get_active_configuration();

			if (!$active_config) {
				$this->session->set_flashdata('error', 'Tidak ada konfigurasi tahun ajar dan batch yang aktif. Hubungi admin untuk mengaktifkan konfigurasi terlebih dahulu.');
				redirect('mahasiswa');
				return;
			}

			// Delete NIM hanya untuk mahasiswa pada batch aktif
			$result = $this->Mahasiswa_model->delete_all_nim_filtered($active_config->tahun_ajar_id, $active_config->batch_id);

			if ($result['success']) {
				$this->session->set_flashdata(
					'success',
					"Berhasil menghapus NIM untuk {$result['count']} mahasiswa pada {$active_config->tahun_ajar_label} - {$active_config->batch_nama}."
				);
			} else {
				$this->session->set_flashdata('error', $result['message']);
			}
		} catch (Exception $e) {
			$this->session->set_flashdata('error', 'Terjadi kesalahan saat menghapus NIM: ' . $e->getMessage());
		}

		redirect('mahasiswa');
	}

	public function export_dosen_mahasiswa()
	{
		// Hanya admin yang boleh akses
		if ($this->session->userdata('role') !== 'admin') {
			$this->session->set_flashdata('error', 'Anda tidak memiliki akses.');
			redirect('DosenAuth/login');
		}

		$this->load->model('Dosen_model');
		$this->load->model('Mahasiswa_model');

		// Ambil semua dosen (urutkan nama)
		$dosen_list = $this->Dosen_model->getAll();
		// Ambil semua mahasiswa (untuk efisiensi, index by dosen_penilai_nidn)
		$mahasiswa_by_dosen = [];
		$all_mahasiswa = $this->Mahasiswa_model->get_all();
		foreach ($all_mahasiswa as $mhs) {
			if ($mhs->dosen_penilai_nidn) {
				$mahasiswa_by_dosen[$mhs->dosen_penilai_nidn][] = $mhs;
			}
		}

		// Set header untuk file Excel (TSV)
		header("Content-Type: application/vnd.ms-excel");
		header("Content-Disposition: attachment; filename=dosen_mahasiswa.xls");
		header("Pragma: no-cache");
		header("Expires: 0");

		$output = fopen("php://output", "w");
		// Header kolom
		fputcsv($output, ['NIDN Dosen', 'Nama Dosen', 'NIM Mahasiswa', 'Nama Mahasiswa'], "\t");

		foreach ($dosen_list as $dosen) {
			$dosen_nama = $dosen->nama;
			$nidn = $dosen->nidn;
			if (!empty($mahasiswa_by_dosen[$nidn])) {
				$first = true;
				foreach ($mahasiswa_by_dosen[$nidn] as $mhs) {
					fputcsv($output, [
						$first ? $nidn : '',
						$first ? $dosen_nama : '',
						$mhs->nim,
						$mhs->nama
					], "\t");
					$first = false;
				}
				// Baris pembatas outline tabel antar dosen
				fputcsv($output, ['--------------------', '--------------------', '--------------------', '--------------------'], "\t");
			}
		}
		fclose($output);
		exit();
	}
}
