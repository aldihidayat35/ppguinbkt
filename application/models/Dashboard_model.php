<?php

class Dashboard_model extends CI_Model {
    public function getTotalMahasiswa() {
        return $this->db->count_all('mahasiswa');
    }

    public function getTotalDosen() {
        return $this->db->count_all('dosen');
    }

    public function getTotalMahasiswaDaftar() {
        return $this->db->where('status', 'Telah Registrasi')->count_all_results('mahasiswa');
    }

    public function getTotalMahasiswaDinilai() {
        return $this->db->where('tgl_dinilai IS NOT NULL', NULL, FALSE)->count_all_results('mahasiswa');
    }

    public function getMahasiswaTertinggi() {
        return $this->db->order_by('total_nilai', 'DESC')
                        ->limit(5)
                        ->get('mahasiswa')
                        ->result();
    }
}


?>