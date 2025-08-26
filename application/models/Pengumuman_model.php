<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengumuman_model extends CI_Model {

    public function getAll() {
        return $this->db->order_by('tanggal', 'DESC')->get('pengumuman')->result();
    }

    public function getById($id) {
        return $this->db->get_where('pengumuman', ['id' => $id])->row();
    }

    public function insert($data) {
        return $this->db->insert('pengumuman', $data);
    }

    public function update($id, $data) {
        return $this->db->where('id', $id)->update('pengumuman', $data);
    }

    public function delete($id) {
        return $this->db->where('id', $id)->delete('pengumuman');
    }

    public function getLatest() {
        return $this->db->order_by('tanggal', 'DESC')->limit(6)->get('pengumuman')->result();
    }

    public function getSidebarList() {
        return $this->db->order_by('tanggal', 'DESC')->limit(10)->get('pengumuman')->result();
    }
}
