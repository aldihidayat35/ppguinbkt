<?php
class Berita_model extends CI_Model
{
    public function get_all_berita()
    {
        return $this->db->get('berita')->result_array();
    }

    public function get_berita_by_id($id)
    {
        return $this->db->get_where('berita', ['id' => $id])->row_array();
    }

    public function insert_berita($data)
    {
        return $this->db->insert('berita', $data);
    }

    public function update_berita($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('berita', $data);
    }
    public function simpan_berita($data)
{
    return $this->db->insert('berita', $data);
}
public function getById($id)
{
    return $this->db->get_where('berita', ['id' => $id])->row();
}
public function getAllCategories() {
    $this->db->select('DISTINCT(kategori) as kategori');
    return array_column($this->db->get('berita')->result_array(), 'kategori');
}
public function hapusBerita($id) {
    return $this->db->delete('berita', ['id' => $id]);
}
public function get_berita($limit, $offset) {
    $this->db->order_by('created_at', 'DESC');
    return $this->db->get('berita', $limit, $offset)->result();
}
public function get_berita2($offset) {
    $this->db->order_by('created_at', 'DESC');
    return $this->db->get('berita', $offset)->result();
}

public function count_all_berita() {
    return $this->db->count_all('berita');
}
public function getKategoriList() {
    return $this->db->select('kategori, COUNT(*) as jumlah')
                    ->group_by('kategori')
                    ->order_by('jumlah', 'DESC')
                    ->get('berita')
                    ->result_array();
}

public function getRecentPosts($limit = 4) {
    return $this->db->order_by('created_at', 'DESC')
                    ->limit($limit)
                    ->get('berita')
                    ->result_array();
}

}
?>
