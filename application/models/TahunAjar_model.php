<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TahunAjar_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Mengambil semua data tahun ajar
     */
    public function get_all() {
        $this->db->order_by('is_active', 'DESC');
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('tahun_ajar')->result();
    }

    /**
     * Mengambil tahun ajar yang aktif
     */
    public function get_active() {
        $this->db->where('is_active', 1);
        return $this->db->get('tahun_ajar')->row();
    }

    /**
     * Mengambil tahun ajar berdasarkan ID
     */
    public function get_by_id($id) {
        $this->db->where('id', $id);
        return $this->db->get('tahun_ajar')->row();
    }

    /**
     * Membuat tahun ajar baru
     */
    public function create($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        // Jika tahun ajar baru ini diaktifkan, nonaktifkan yang lain
        if (isset($data['is_active']) && $data['is_active'] == 1) {
            $this->deactivate_all();
        }
        
        return $this->db->insert('tahun_ajar', $data);
    }

    /**
     * Update tahun ajar
     */
    public function update($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        // Jika tahun ajar ini diaktifkan, nonaktifkan yang lain
        if (isset($data['is_active']) && $data['is_active'] == 1) {
            $this->deactivate_all();
        }
        
        $this->db->where('id', $id);
        return $this->db->update('tahun_ajar', $data);
    }

    /**
     * Hapus tahun ajar
     */
    public function delete($id) {
        // Cek apakah tahun ajar ini masih memiliki batch
        $this->db->where('tahun_ajar_id', $id);
        $batch_count = $this->db->count_all_results('batch');
        
        if ($batch_count > 0) {
            return ['status' => false, 'message' => 'Tidak dapat menghapus tahun ajar yang masih memiliki batch.'];
        }
        
        // Cek apakah tahun ajar ini digunakan oleh mahasiswa
        $this->db->where('tahun_ajar_id', $id);
        $mahasiswa_count = $this->db->count_all_results('mahasiswa');
        
        if ($mahasiswa_count > 0) {
            return ['status' => false, 'message' => 'Tidak dapat menghapus tahun ajar yang digunakan oleh mahasiswa.'];
        }
        
        $this->db->where('id', $id);
        $result = $this->db->delete('tahun_ajar');
        
        return ['status' => $result, 'message' => $result ? 'Tahun ajar berhasil dihapus.' : 'Gagal menghapus tahun ajar.'];
    }

    /**
     * Mengaktifkan tahun ajar tertentu
     */
    public function set_active($id) {
        // Nonaktifkan semua tahun ajar
        $this->deactivate_all();
        
        // Aktifkan tahun ajar yang dipilih
        $this->db->where('id', $id);
        $this->db->update('tahun_ajar', [
            'is_active' => 1,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
        
        return $this->db->affected_rows() > 0;
    }

    /**
     * Nonaktifkan semua tahun ajar
     */
    private function deactivate_all() {
        $this->db->update('tahun_ajar', [
            'is_active' => 0,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Cek apakah kode tahun ajar sudah ada
     */
    public function is_kode_exists($kode, $exclude_id = null) {
        $this->db->where('kode', $kode);
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        return $this->db->get('tahun_ajar')->num_rows() > 0;
    }

    /**
     * Validasi data tahun ajar
     */
    public function validate($data, $id = null) {
        $errors = [];
        
        // Validasi kode
        if (empty($data['kode'])) {
            $errors[] = 'Kode tahun ajar wajib diisi.';
        } elseif ($this->is_kode_exists($data['kode'], $id)) {
            $errors[] = 'Kode tahun ajar sudah digunakan.';
        }
        
        // Validasi label
        if (empty($data['label'])) {
            $errors[] = 'Label tahun ajar wajib diisi.';
        }
        
        return $errors;
    }
}
