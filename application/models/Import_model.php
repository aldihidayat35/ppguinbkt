<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Import_model extends CI_Model {
    public function insert($data) {
        $this->db->insert('mahasiswa', $data);
    }
    public function insertDosen($data) {
        return $this->db->insert('dosen', $data);
    }
}
