<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Wilayah_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Mengambil semua data wilayah
     */
    public function get_all() {
        $this->db->order_by('provinsi', 'ASC');
        $this->db->order_by('kabupaten', 'ASC');
        $this->db->order_by('kecamatan', 'ASC');
        return $this->db->get('wilayah')->result();
    }

    /**
     * Mengambil wilayah berdasarkan ID
     */
    public function get_by_id($id) {
        $this->db->where('id', $id);
        return $this->db->get('wilayah')->row();
    }

    /**
     * Mengambil wilayah berdasarkan ID Kecamatan (untuk import)
     */
    public function get_by_id_kecamatan($id_kecamatan) {
        $this->db->where('id_kecamatan', $id_kecamatan);
        return $this->db->get('wilayah')->row();
    }

    /**
     * Membuat wilayah baru
     */
    public function create($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        return $this->db->insert('wilayah', $data);
    }

    /**
     * Update wilayah
     */
    public function update($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        $this->db->where('id', $id);
        return $this->db->update('wilayah', $data);
    }

    /**
     * Hapus wilayah
     */
    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete('wilayah');
    }

    /**
     * Cek apakah ID kecamatan sudah ada (untuk validasi update)
     */
    public function check_id_kecamatan_exists($id_kecamatan, $exclude_id = null) {
        $this->db->where('id_kecamatan', $id_kecamatan);
        
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        
        $result = $this->db->get('wilayah')->row();
        return ($result) ? true : false;
    }

    /**
     * Mengambil data untuk dropdown (jika diperlukan)
     */
    public function get_provinsi() {
        $this->db->select('provinsi');
        $this->db->distinct();
        $this->db->order_by('provinsi', 'ASC');
        return $this->db->get('wilayah')->result();
    }

    /**
     * Mengambil kabupaten berdasarkan provinsi
     */
    public function get_kabupaten_by_provinsi($provinsi) {
        $this->db->select('kabupaten');
        $this->db->distinct();
        $this->db->where('provinsi', $provinsi);
        $this->db->order_by('kabupaten', 'ASC');
        return $this->db->get('wilayah')->result();
    }

    /**
     * Mengambil kecamatan berdasarkan provinsi dan kabupaten
     */
    public function get_kecamatan_by_kabupaten($provinsi, $kabupaten) {
        $this->db->select('kecamatan, id_kecamatan');
        $this->db->where('provinsi', $provinsi);
        $this->db->where('kabupaten', $kabupaten);
        $this->db->order_by('kecamatan', 'ASC');
        return $this->db->get('wilayah')->result();
    }

    /**
     * Search wilayah
     */
    public function search($keyword) {
        $this->db->like('provinsi', $keyword);
        $this->db->or_like('kabupaten', $keyword);
        $this->db->or_like('kecamatan', $keyword);
        $this->db->or_like('id_kecamatan', $keyword);
        $this->db->order_by('provinsi', 'ASC');
        $this->db->order_by('kabupaten', 'ASC');
        $this->db->order_by('kecamatan', 'ASC');
        return $this->db->get('wilayah')->result();
    }

    /**
     * Get total count
     */
    public function count_all() {
        return $this->db->count_all('wilayah');
    }

    /**
     * Validasi data
     */
    public function validate($data) {
        $errors = [];

        // Validasi Provinsi
        if (empty($data['provinsi'])) {
            $errors[] = 'Provinsi harus diisi.';
        } elseif (strlen($data['provinsi']) > 100) {
            $errors[] = 'Provinsi maksimal 100 karakter.';
        }

        // Validasi Kabupaten
        if (empty($data['kabupaten'])) {
            $errors[] = 'Kabupaten harus diisi.';
        } elseif (strlen($data['kabupaten']) > 100) {
            $errors[] = 'Kabupaten maksimal 100 karakter.';
        }

        // Validasi Kecamatan
        if (empty($data['kecamatan'])) {
            $errors[] = 'Kecamatan harus diisi.';
        } elseif (strlen($data['kecamatan']) > 100) {
            $errors[] = 'Kecamatan maksimal 100 karakter.';
        }

        // Validasi ID Kecamatan
        if (empty($data['id_kecamatan'])) {
            $errors[] = 'ID Kecamatan harus diisi.';
        } elseif (strlen($data['id_kecamatan']) > 20) {
            $errors[] = 'ID Kecamatan maksimal 20 karakter.';
        }

        return $errors;
    }

    /**
     * Mengambil semua kecamatan untuk dropdown (id_kecamatan sebagai value)
     */
    public function get_all_kecamatan_for_dropdown() {
        $this->db->select('id_kecamatan, kecamatan, kabupaten, provinsi, CONCAT(kecamatan, " - ", kabupaten, " - ", provinsi) as display_text');
        $this->db->order_by('provinsi', 'ASC');
        $this->db->order_by('kabupaten', 'ASC');
        $this->db->order_by('kecamatan', 'ASC');
        return $this->db->get('wilayah')->result();
    }

    /**
     * Mengambil detail wilayah berdasarkan id_kecamatan untuk form alamat
     */
    public function get_wilayah_by_kode_kecamatan($id_kecamatan) {
        $this->db->select('kecamatan, kabupaten, provinsi, id_kecamatan');
        $this->db->where('id_kecamatan', $id_kecamatan);
        return $this->db->get('wilayah')->row();
    }

    /**
     * Format alamat lengkap dengan format baru
     */
    public function format_alamat_lengkap($detail_alamat, $id_kecamatan) {
        $wilayah = $this->get_wilayah_by_kode_kecamatan($id_kecamatan);
        
        if ($wilayah) {
            // Format baru: detail alamat , kecamatan {nama kecamatan},kabupaten {nama kabupaten} ,provinsi {nama provinsi}
            return $detail_alamat . ', kecamatan ' . $wilayah->kecamatan . ', kabupaten ' . $wilayah->kabupaten . ', provinsi ' . $wilayah->provinsi;
        }
        
        return $detail_alamat;
    }

    /**
     * Search kecamatan untuk autocomplete
     */
    public function search_kecamatan($keyword, $limit = 10) {
        $this->db->select('id_kecamatan, kecamatan, kabupaten, provinsi');
        $this->db->like('kecamatan', $keyword);
        $this->db->or_like('kabupaten', $keyword);
        $this->db->or_like('provinsi', $keyword);
        $this->db->limit($limit);
        $this->db->order_by('provinsi', 'ASC');
        $this->db->order_by('kabupaten', 'ASC');
        $this->db->order_by('kecamatan', 'ASC');
        return $this->db->get('wilayah')->result();
    }
}
