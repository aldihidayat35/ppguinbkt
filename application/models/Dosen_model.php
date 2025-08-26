<?php
class Dosen_model extends CI_Model {
    private $table = 'dosen'; // Nama tabel di database


    public function getAll() {
        return $this->db->get($this->table)->result();
    }

    // Ambil data dosen berdasarkan ID
    public function getById($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    // Tambah data dosen ke database
    public function insert($data) {
        return $this->db->insert($this->table, $data);
    }

    // Update data dosen berdasarkan ID
    public function update($id, $data) {
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    // Hapus data dosen berdasarkan ID
    public function delete($id) {
        return $this->db->delete($this->table, ['id' => $id]);
    }
    public function get_all() {
        return $this->db->get('dosen')->result();
    }
    public function getByNidn($nidn) {
        return $this->db->get_where('dosen', ['nidn' => $nidn])->row();
    }
    public function updateProfile($nidn, $data) {
        $this->db->where('nidn', $nidn);
        return $this->db->update('dosen', $data);
    }
    
    


 
}
