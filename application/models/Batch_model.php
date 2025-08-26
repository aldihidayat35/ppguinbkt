<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Batch_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Mengambil semua data batch
     */
    public function get_all($tahun_ajar_id = null) {
        $this->db->select('batch.*, tahun_ajar.kode as tahun_ajar_kode, tahun_ajar.label as tahun_ajar_label');
        $this->db->from('batch');
        $this->db->join('tahun_ajar', 'tahun_ajar.id = batch.tahun_ajar_id');
        
        if ($tahun_ajar_id) {
            $this->db->where('batch.tahun_ajar_id', $tahun_ajar_id);
        }
        
        $this->db->order_by('tahun_ajar.is_active', 'DESC');
        $this->db->order_by('batch.is_active', 'DESC');
        $this->db->order_by('batch.created_at', 'DESC');
        
        return $this->db->get()->result();
    }

    /**
     * Mengambil batch yang aktif berdasarkan tahun ajar
     */
    public function get_active_by_tahun($tahun_ajar_id) {
        $this->db->where('tahun_ajar_id', $tahun_ajar_id);
        $this->db->where('is_active', 1);
        return $this->db->get('batch')->row();
    }

    /**
     * Mengambil batch yang aktif secara global
     */
    public function get_active() {
        $this->db->select('batch.*, tahun_ajar.kode as tahun_ajar_kode, tahun_ajar.label as tahun_ajar_label');
        $this->db->from('batch');
        $this->db->join('tahun_ajar', 'tahun_ajar.id = batch.tahun_ajar_id');
        $this->db->where('batch.is_active', 1);
        $this->db->where('tahun_ajar.is_active', 1);
        return $this->db->get()->row();
    }

    /**
     * Mengambil batch berdasarkan ID
     */
    public function get_by_id($id) {
        $this->db->select('batch.*, tahun_ajar.kode as tahun_ajar_kode, tahun_ajar.label as tahun_ajar_label');
        $this->db->from('batch');
        $this->db->join('tahun_ajar', 'tahun_ajar.id = batch.tahun_ajar_id');
        $this->db->where('batch.id', $id);
        return $this->db->get()->row();
    }

    /**
     * Membuat batch baru
     */
    public function create($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        // Jika batch baru ini diaktifkan, nonaktifkan batch lain di tahun ajar yang sama
        if (isset($data['is_active']) && $data['is_active'] == 1) {
            $this->deactivate_by_tahun($data['tahun_ajar_id']);
        }
        
        return $this->db->insert('batch', $data);
    }

    /**
     * Update batch
     */
    public function update($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        // Ambil data batch yang akan diupdate
        $batch = $this->get_by_id($id);
        
        // Jika batch ini diaktifkan, nonaktifkan batch lain di tahun ajar yang sama
        if (isset($data['is_active']) && $data['is_active'] == 1) {
            $tahun_ajar_id = isset($data['tahun_ajar_id']) ? $data['tahun_ajar_id'] : $batch->tahun_ajar_id;
            $this->deactivate_by_tahun($tahun_ajar_id);
        }
        
        $this->db->where('id', $id);
        return $this->db->update('batch', $data);
    }

    /**
     * Hapus batch
     */
    public function delete($id) {
        // Cek apakah batch ini digunakan oleh mahasiswa
        $this->db->where('batch_id', $id);
        $mahasiswa_count = $this->db->count_all_results('mahasiswa');
        
        if ($mahasiswa_count > 0) {
            return ['status' => false, 'message' => 'Tidak dapat menghapus batch yang digunakan oleh mahasiswa.'];
        }
        
        $this->db->where('id', $id);
        $result = $this->db->delete('batch');
        
        return ['status' => $result, 'message' => $result ? 'Batch berhasil dihapus.' : 'Gagal menghapus batch.'];
    }

    /**
     * Mengaktifkan batch tertentu
     */
    public function set_active($id) {
        // Ambil data batch
        $batch = $this->get_by_id($id);
        if (!$batch) {
            return false;
        }
        
        // Nonaktifkan batch lain di tahun ajar yang sama
        $this->deactivate_by_tahun($batch->tahun_ajar_id);
        
        // Aktifkan batch yang dipilih
        $this->db->where('id', $id);
        $this->db->update('batch', [
            'is_active' => 1,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
        
        return $this->db->affected_rows() > 0;
    }

    /**
     * Nonaktifkan semua batch di tahun ajar tertentu
     */
    private function deactivate_by_tahun($tahun_ajar_id) {
        $this->db->where('tahun_ajar_id', $tahun_ajar_id);
        $this->db->update('batch', [
            'is_active' => 0,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Cek apakah nama batch sudah ada di tahun ajar tertentu
     */
    public function is_nama_exists($tahun_ajar_id, $nama_batch, $exclude_id = null) {
        $this->db->where('tahun_ajar_id', $tahun_ajar_id);
        $this->db->where('nama_batch', $nama_batch);
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        return $this->db->get('batch')->num_rows() > 0;
    }

    /**
     * Validasi data batch
     */
    public function validate($data, $id = null) {
        $errors = [];
        
        // Validasi tahun_ajar_id
        if (empty($data['tahun_ajar_id'])) {
            $errors[] = 'Tahun ajar wajib dipilih.';
        }
        
        // Validasi nama_batch
        if (empty($data['nama_batch'])) {
            $errors[] = 'Nama batch wajib diisi.';
        } elseif (isset($data['tahun_ajar_id']) && $this->is_nama_exists($data['tahun_ajar_id'], $data['nama_batch'], $id)) {
            $errors[] = 'Nama batch sudah digunakan pada tahun ajar ini.';
        }
        
        return $errors;
    }

    /**
     * Mendapatkan kombinasi tahun ajar dan batch yang aktif
     */
    public function get_active_configuration() {
        $this->db->select('ta.id as tahun_ajar_id, ta.kode as tahun_ajar_kode, ta.label as tahun_ajar_label, b.id as batch_id, b.nama_batch');
        $this->db->from('tahun_ajar ta');
        $this->db->join('batch b', 'b.tahun_ajar_id = ta.id');
        $this->db->where('ta.is_active', 1);
        $this->db->where('b.is_active', 1);
        return $this->db->get()->row();
    }

    /**
     * Cek apakah ada konfigurasi aktif yang valid untuk registrasi
     */
    public function is_registration_available() {
        return $this->get_active_configuration() !== null;
    }
}
