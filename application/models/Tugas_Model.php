<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tugas_Model extends CI_Model {
    
    public function getTugasByStep($step) {
        return $this->db->get_where('tugas_mengajar2', ['step' => $step])->result();
    }

    public function tambahTugas($data) {
        return $this->db->insert('tugas_mengajar2', $data);
    }

    public function hapusTugas($id) {
        return $this->db->delete('tugas_mengajar2', ['id' => $id]);
    }
    public function get_tugas_by_nik($nik) {
        $this->db->where('nik', $nik);
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('tugas_mengajar')->result();
    }
    public function getSemuaTugasByNik($nik) {
        $this->db->where('nik', $nik);
        $this->db->order_by('step', 'ASC'); // Urut berdasarkan step dari kecil ke besar
        return $this->db->get('tugas_mengajar2')->result();
    }
    
    
}
