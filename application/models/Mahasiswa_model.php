<?php
class Mahasiswa_model extends CI_Model {
    public function get_all() {
        $this->db->select('mahasiswa.*, 
                          tahun_ajar.label AS tahun_ajar_label,
                          batch.nama_batch AS batch_nama');
        $this->db->from('mahasiswa');
        $this->db->join('tahun_ajar', 'tahun_ajar.id = mahasiswa.tahun_ajar_id', 'left');
        $this->db->join('batch', 'batch.id = mahasiswa.batch_id', 'left');
        $this->db->order_by("FIELD(mahasiswa.status, 'menunggu validasi') DESC, mahasiswa.id ASC"); 
        return $this->db->get()->result();
    }

// SIMPLE FILTER METHOD - Lebih mudah dipahami dan maintain
public function get_filtered_mahasiswa($tahun_ajar_id = null, $batch_id = null)
{
    $this->db->select('mahasiswa.*, 
                      tahun_ajar.label AS tahun_ajar_label,
                      batch.nama_batch AS batch_nama');
    $this->db->from('mahasiswa');
    $this->db->join('tahun_ajar', 'tahun_ajar.id = mahasiswa.tahun_ajar_id', 'left');
    $this->db->join('batch', 'batch.id = mahasiswa.batch_id', 'left');
    
    // Filter berdasarkan tahun ajar
    if ($tahun_ajar_id) {
        $this->db->where('mahasiswa.tahun_ajar_id', $tahun_ajar_id);
    }
    
    // Filter berdasarkan batch
    if ($batch_id) {
        $this->db->where('mahasiswa.batch_id', $batch_id);
    }
    
    $this->db->order_by("FIELD(mahasiswa.status, 'menunggu validasi') DESC, mahasiswa.id ASC");
    return $this->db->get()->result();
}

// SIMPLE FILTER METHOD untuk mahasiswa tervalidasi
public function get_filtered_mahasiswa_tervalidasi($tahun_ajar_id = null, $batch_id = null)
{
    $this->db->select('mahasiswa.*, 
                      tahun_ajar.label AS tahun_ajar_label,
                      batch.nama_batch AS batch_nama');
    $this->db->from('mahasiswa');
    $this->db->join('tahun_ajar', 'tahun_ajar.id = mahasiswa.tahun_ajar_id', 'left');
    $this->db->join('batch', 'batch.id = mahasiswa.batch_id', 'left');
    
    // Hanya mahasiswa yang sudah tervalidasi
    $this->db->where_not_in('mahasiswa.status', ['Menunggu Validasi', 'Data Ditolak']);
    
    // Filter berdasarkan tahun ajar
    if ($tahun_ajar_id) {
        $this->db->where('mahasiswa.tahun_ajar_id', $tahun_ajar_id);
    }
    
    // Filter berdasarkan batch
    if ($batch_id) {
        $this->db->where('mahasiswa.batch_id', $batch_id);
    }
    
    $this->db->order_by("FIELD(mahasiswa.status, 'menunggu validasi') DESC, mahasiswa.id ASC");
    return $this->db->get()->result();
}

    public function get_all_except_pending_rejected() {
        $this->db->select('mahasiswa.*, 
                          tahun_ajar.label AS tahun_ajar_label,
                          batch.nama_batch AS batch_nama');
        $this->db->from('mahasiswa');
        $this->db->join('tahun_ajar', 'tahun_ajar.id = mahasiswa.tahun_ajar_id', 'left');
        $this->db->join('batch', 'batch.id = mahasiswa.batch_id', 'left');
        $this->db->where_not_in('mahasiswa.status', ['Menunggu Validasi', 'Data Ditolak']);
        return $this->db->get()->result();
    }
    public function get_by_id($id) {
    return $this->db->get_where('mahasiswa', ['id' => $id])->row();
}

public function update_prodi_kampus($user_id, $data) {
    $this->db->where('id', $user_id);
    return $this->db->update('mahasiswa', $data);
}


     public function updateProdiKampus($user_id, $prodi_s1, $nama_kampus) {
        $this->db->where('id', $user_id);
        $this->db->update('mahasiswa', ['prodi_s1' => $prodi_s1, 'nama_kampus' => $nama_kampus]);
    }
    
    public function get_user_by_id($user_id) {
        return $this->db->get_where('mahasiswa', ['id' => $user_id])->row();
    }
    public function getById($id) {
        return $this->db->get_where('mahasiswa', ['id' => $id])->row();
    }

    public function delete($id) {
        return $this->db->delete('mahasiswa', ['id' => $id]);
    }

    public function insert($data) {
        $this->db->insert('mahasiswa', $data);
        if ($this->db->affected_rows() > 0) {
            return true; // Berhasil masuk DB
        } else {
            echo $this->db->last_query(); // Tampilkan query yang dieksekusi
            exit();
        }
    }
    

    public function getMahasiswaByDosen($nidn) {
        $this->db->select('mahasiswa.*, dosen.nama AS dosen_penilai_nama'); // Ambil nama dosen
        $this->db->from('mahasiswa');
        $this->db->join('dosen', 'dosen.nidn = mahasiswa.dosen_penilai_nidn', 'left'); // Gabungkan tabel dosen
        $this->db->where('mahasiswa.dosen_penilai_nidn', $nidn);
        $this->db->where('mahasiswa.status', 'Telah Registrasi'); // Hanya mahasiswa yang telah registrasi
        return $this->db->get()->result();
    }

    // Method baru untuk filter mahasiswa berdasarkan dosen DAN konfigurasi aktif
    public function getMahasiswaByDosenFiltered($nidn, $tahun_ajar_id, $batch_id) {
        $this->db->select('mahasiswa.*, 
                          dosen.nama AS dosen_penilai_nama,
                          tahun_ajar.label AS tahun_ajar_label,
                          batch.nama_batch AS batch_nama');
        $this->db->from('mahasiswa');
        $this->db->join('dosen', 'dosen.nidn = mahasiswa.dosen_penilai_nidn', 'left');
        $this->db->join('tahun_ajar', 'tahun_ajar.id = mahasiswa.tahun_ajar_id', 'left');
        $this->db->join('batch', 'batch.id = mahasiswa.batch_id', 'left');
        $this->db->where('mahasiswa.dosen_penilai_nidn', $nidn);
        $this->db->where('mahasiswa.status', 'Telah Registrasi');
        
        // Filter berdasarkan konfigurasi aktif
        if ($tahun_ajar_id) {
            $this->db->where('mahasiswa.tahun_ajar_id', $tahun_ajar_id);
        }
        if ($batch_id) {
            $this->db->where('mahasiswa.batch_id', $batch_id);
        }
        
        return $this->db->get()->result();
    }

    // Method untuk menghitung mahasiswa belum dinilai dengan filter
    public function countBelumDinilaiFiltered($nidn, $active_config) {
        $this->db->where('dosen_penilai_nidn', $nidn);
        $this->db->where('status', 'Telah Registrasi');
        $this->db->where('(total_nilai IS NULL OR total_nilai = 0)');
        
        // Filter berdasarkan konfigurasi aktif
        if ($active_config) {
            if ($active_config->tahun_ajar_id) {
                $this->db->where('tahun_ajar_id', $active_config->tahun_ajar_id);
            }
            if ($active_config->batch_id) {
                $this->db->where('batch_id', $active_config->batch_id);
            }
        }
        
        return $this->db->count_all_results('mahasiswa');
    }
    
    public function getAllMahasiswa() {
        $this->db->select('mahasiswa.*, dosen.nama AS dosen_penilai');
        $this->db->from('mahasiswa');
        $this->db->join('dosen', 'dosen.nidn = mahasiswa.dosen_penilai_nidn', 'left');
        $this->db->where('mahasiswa.status', 'telah registrasi'); // Hanya tampilkan mahasiswa yang sudah registrasi
        return $this->db->get()->result();
    }
    

    public function getMahasiswaByNik($nik) {
        return $this->db->get_where('mahasiswa', ['nik' => $nik])->row();
    }

    public function getTugasByNik($nik) {
        return $this->db->get_where('tugas_mengajar2', ['nik' => $nik])->result();
    }
    public function getTugasByid($id) {
        return $this->db->get_where('tugas_mengajar2', ['id' => $id])->result();
    }
    public function updateNilaiMahasiswa($nik, $data) {
        $this->db->where('nik', $nik);
        $this->db->update('mahasiswa', $data);
    }
    public function countMahasiswaByDosen($nidn) {
        $this->db->where('dosen_penilai_nidn', $nidn);
        $this->db->where('status', 'Telah Registrasi'); // Hanya mahasiswa yang telah registrasi
        return $this->db->count_all_results('mahasiswa');
    }
    public function countBelumDinilai($nidn) {
        $this->db->where('dosen_penilai_nidn', $nidn);
        $this->db->where('status', 'Telah Registrasi'); // Hanya mahasiswa yang sudah registrasi

        $this->db->where('tgl_dinilai IS NULL', null, false);
        return $this->db->count_all_results('mahasiswa');
    }
    public function getMahasiswaBelumDinilai() {
        $this->db->where('status', 'Telah Registrasi'); // Hanya mahasiswa yang sudah registrasi
        $this->db->where('dosen_penilai_nidn IS NULL', null, false);
        return $this->db->get('mahasiswa')->result();
    }
    
    public function updateDosenPenilai($nik, $dosen_penilai_nidn) {
        $this->db->where('nik', $nik);
        $this->db->update('mahasiswa', ['dosen_penilai_nidn' => $dosen_penilai_nidn]);
    
        // Debugging: Apakah update berhasil?
        if ($this->db->affected_rows() > 0) {
            log_message('debug', "✅ Berhasil update dosen penilai untuk NIK: $nik");
            return true;
        } else {
            log_message('error', "❌ Gagal update mahasiswa NIK: $nik - Error: " . json_encode($this->db->error()));
            return false;
        }
    }
    public function hapusDosenPenilai($nik) {
        $this->db->where('nik', $nik);
        $this->db->update('mahasiswa', ['dosen_penilai_nidn' => NULL]);
    
        return $this->db->affected_rows() > 0;
    }
    
       

    public function get_all_mahasiswa_ordered() {
        $this->db->order_by('nama', 'ASC');
        return $this->db->get('mahasiswa')->result();
    }

    public function update_nim($id, $nim) {
        $this->db->where('id', $id);
        return $this->db->update('mahasiswa', ['nim' => $nim]);
    }
    private $kode_prodi = '211';
    private $angkatan = '24'; // Default fallback
    
    // Method helper untuk mendapatkan angkatan dari tahun ajar
    private function get_angkatan_from_tahun_ajar($tahun_ajar_id) {
        // Ambil data tahun ajar
        $this->db->select('kode');
        $this->db->from('tahun_ajar');
        $this->db->where('id', $tahun_ajar_id);
        $tahun_ajar = $this->db->get()->row();
        
        if ($tahun_ajar && !empty($tahun_ajar->kode)) {
            // Format: 2025/2026 -> ambil 2 digit terakhir dari tahun pertama
            $tahun_parts = explode('/', $tahun_ajar->kode);
            if (count($tahun_parts) > 0) {
                $tahun_pertama = trim($tahun_parts[0]);
                // Ambil 2 digit terakhir (karakter ke-3 dan ke-4)
                if (strlen($tahun_pertama) >= 4) {
                    return substr($tahun_pertama, 2, 2); // 2025 -> 25
                }
            }
        }
        
        // Fallback jika tidak bisa parse
        return $this->angkatan;
    }
    
    public function generate_nim($tahun) {
        $this->db->where('mhs_tahun', $tahun);
        $this->db->order_by('nama', 'asc');
        $mahasiswa = $this->db->get('mahasiswa')->result();
        $counter = 1;
    
        foreach ($mahasiswa as $mhs) {
            $no_urut = str_pad($counter, 4, '0', STR_PAD_LEFT);
            $nim = "{$this->kode_prodi}{$this->angkatan}{$no_urut}";
    
            // Cek apakah NIM sudah ada
            $this->db->where('nim', $nim);
            $exists = $this->db->get('mahasiswa')->num_rows();
    
            if ($exists == 0) {
                $this->update_nim($mhs->id, $nim);
                $counter++;
            }
        }
    }

    // Method baru untuk generate NIM dengan filter batch aktif
    public function generate_nim_filtered($tahun_ajar_id, $batch_id) {
        try {
            // Dapatkan angkatan dari tahun ajar
            $angkatan = $this->get_angkatan_from_tahun_ajar($tahun_ajar_id);
            
            // Ambil mahasiswa yang belum memiliki NIM pada batch aktif
            $this->db->select('id, nama, nik');
            $this->db->from('mahasiswa');
            $this->db->where('tahun_ajar_id', $tahun_ajar_id);
            $this->db->where('batch_id', $batch_id);
            $this->db->where('status', 'Telah Registrasi'); // Hanya mahasiswa yang sudah registrasi
            $this->db->where('(nim IS NULL OR nim = "")'); // Belum punya NIM
            $this->db->order_by('nama', 'asc');
            $mahasiswa = $this->db->get()->result();
            
            if (empty($mahasiswa)) {
                return [
                    'success' => true,
                    'count' => 0,
                    'message' => 'Tidak ada mahasiswa yang perlu di-generate NIM pada batch aktif.'
                ];
            }
            
            $counter = $this->get_next_nim_counter($tahun_ajar_id, $batch_id, $angkatan);
            $generated_count = 0;
            
            foreach ($mahasiswa as $mhs) {
                $no_urut = str_pad($counter, 4, '0', STR_PAD_LEFT);
                $nim = "{$this->kode_prodi}{$angkatan}{$no_urut}";
                
                // Cek apakah NIM sudah ada
                $this->db->where('nim', $nim);
                $exists = $this->db->count_all_results('mahasiswa');
                
                if ($exists == 0) {
                    $this->update_nim($mhs->id, $nim);
                    $generated_count++;
                    $counter++;
                } else {
                    // Jika NIM sudah ada, cari nomor urut berikutnya
                    $counter++;
                }
            }
            
            return [
                'success' => true,
                'count' => $generated_count,
                'message' => "Berhasil generate NIM untuk $generated_count mahasiswa dengan angkatan $angkatan."
            ];
            
        } catch (Exception $e) {
            return [
                'success' => false,
                'count' => 0,
                'message' => 'Gagal generate NIM: ' . $e->getMessage()
            ];
        }
    }
    
    // Method untuk mendapatkan counter NIM berikutnya
    private function get_next_nim_counter($tahun_ajar_id, $batch_id, $angkatan) {
        // Cari NIM terakhir yang sudah ada untuk tahun ajar dan batch yang sama dengan angkatan yang sama
        $this->db->select('nim');
        $this->db->from('mahasiswa');
        $this->db->where('tahun_ajar_id', $tahun_ajar_id);
        $this->db->where('batch_id', $batch_id);
        $this->db->where('nim IS NOT NULL');
        $this->db->where('nim != ""');
        $this->db->like('nim', $this->kode_prodi . $angkatan, 'after');
        $this->db->order_by('nim', 'desc');
        $this->db->limit(1);
        $last_nim = $this->db->get()->row();
        
        if ($last_nim && !empty($last_nim->nim)) {
            // Ambil 4 digit terakhir dari NIM dan tambah 1
            $last_counter = intval(substr($last_nim->nim, -4));
            return $last_counter + 1;
        } else {
            // Jika belum ada NIM, mulai dari 1
            return 1;
        }
    }


   public function delete_all_nim($tahun) {
    $this->db->where('mhs_tahun', $tahun);
    $this->db->update('mahasiswa', ['nim' => NULL]);
    }

    // Method baru untuk delete NIM dengan filter batch aktif
    public function delete_all_nim_filtered($tahun_ajar_id, $batch_id) {
        try {
            // Hitung mahasiswa yang akan terpengaruh
            $this->db->select('COUNT(*) as total');
            $this->db->from('mahasiswa');
            $this->db->where('tahun_ajar_id', $tahun_ajar_id);
            $this->db->where('batch_id', $batch_id);
            $this->db->where('nim IS NOT NULL');
            $this->db->where('nim != ""');
            $count_result = $this->db->get();
            $affected_count = $count_result->row()->total;
            
            if ($affected_count == 0) {
                return [
                    'success' => true,
                    'count' => 0,
                    'message' => 'Tidak ada NIM yang perlu dihapus pada batch aktif.'
                ];
            }
            
            // Delete NIM hanya untuk mahasiswa pada batch aktif
            $this->db->where('tahun_ajar_id', $tahun_ajar_id);
            $this->db->where('batch_id', $batch_id);
            $update_result = $this->db->update('mahasiswa', ['nim' => NULL]);
            
            if ($update_result) {
                return [
                    'success' => true,
                    'count' => $affected_count,
                    'message' => "Berhasil menghapus NIM untuk $affected_count mahasiswa."
                ];
            } else {
                return [
                    'success' => false,
                    'count' => 0,
                    'message' => 'Gagal menghapus NIM dari database.'
                ];
            }
            
        } catch (Exception $e) {
            return [
                'success' => false,
                'count' => 0,
                'message' => 'Gagal menghapus NIM: ' . $e->getMessage()
            ];
        }
    }

    
    // Ambil daftar tahun unik dari kolom mhs_tahun
public function get_tahun_list()
{
    $this->db->distinct();
    $this->db->select('mhs_tahun');
    $this->db->from('mahasiswa');
    $this->db->order_by('mhs_tahun', 'desc');
    $query = $this->db->get();
    return array_column($query->result_array(), 'mhs_tahun');
}

// Ambil mahasiswa berdasarkan tahun tertentu
public function get_mahasiswa_by_tahun($tahun)
{
    return $this->db->get_where('mahasiswa', ['mhs_tahun' => $tahun])->result();
}

// Ambil mahasiswa dengan filter tahun ajar dan batch (optimized)
public function get_mahasiswa_with_filter($tahun_ajar_id = null, $batch_id = null, $limit = null, $offset = null)
{
    $sql = "SELECT mahasiswa.*, 
                   dosen.nama AS dosen_penilai_nama,
                   tahun_ajar.label AS tahun_ajar_label,
                   batch.nama_batch AS batch_nama
            FROM mahasiswa 
            LEFT JOIN dosen ON dosen.nidn = mahasiswa.dosen_penilai_nidn
            LEFT JOIN tahun_ajar ON tahun_ajar.id = mahasiswa.tahun_ajar_id
            LEFT JOIN batch ON batch.id = mahasiswa.batch_id";
    
    $params = array();
    $where_conditions = array();
    
    // Jika tidak ada filter, return semua data
    if (!$tahun_ajar_id && !$batch_id) {
        $sql .= " ORDER BY FIELD(mahasiswa.status, 'menunggu validasi') DESC, mahasiswa.id ASC";
        if ($limit) {
            $sql .= " LIMIT " . intval($limit);
            if ($offset) {
                $sql .= " OFFSET " . intval($offset);
            }
        }
        $result = $this->db->query($sql);
        return $result->result();
    }
    
    // Filter berdasarkan tahun ajar (konversi dari tahun_ajar ke mhs_tahun)
    if ($tahun_ajar_id) {
        // Ambil tahun ajar dengan query terpisah
        $tahun_ajar_query = $this->db->query("SELECT * FROM tahun_ajar WHERE id = ?", array($tahun_ajar_id));
        $tahun_ajar = $tahun_ajar_query->row();
        
        if ($tahun_ajar && isset($tahun_ajar->label)) {
            // Extract tahun dari label tahun ajar (misal: 2025/2026 -> 2025)
            $tahun_parts = explode('/', $tahun_ajar->label);
            if (count($tahun_parts) > 0) {
                $tahun = trim($tahun_parts[0]);
                $where_conditions[] = "mahasiswa.mhs_tahun = ?";
                $params[] = $tahun;
            }
        } else {
            // Fallback: coba langsung dengan tahun_ajar_id
            $where_conditions[] = "mahasiswa.tahun_ajar_id = ?";
            $params[] = $tahun_ajar_id;
        }
    }
    
    // Filter berdasarkan batch_id jika ada
    if ($batch_id) {
        $where_conditions[] = "mahasiswa.batch_id = ?";
        $params[] = $batch_id;
    }
    
    // Tambahkan WHERE clause jika ada kondisi
    if (!empty($where_conditions)) {
        $sql .= " WHERE " . implode(" AND ", $where_conditions);
    }
    
    $sql .= " ORDER BY FIELD(mahasiswa.status, 'menunggu validasi') DESC, mahasiswa.id ASC";
    
    if ($limit) {
        $sql .= " LIMIT " . intval($limit);
        if ($offset) {
            $sql .= " OFFSET " . intval($offset);
        }
    }
    
    $result = $this->db->query($sql, $params);
    return $result->result();
}

// Count total mahasiswa dengan filter
public function count_mahasiswa_with_filter($tahun_ajar_id = null, $batch_id = null)
{
    $sql = "SELECT COUNT(*) as total FROM mahasiswa";
    $params = array();
    $where_conditions = array();
    
    if ($tahun_ajar_id) {
        // Ambil tahun ajar dengan query terpisah
        $tahun_ajar_query = $this->db->query("SELECT * FROM tahun_ajar WHERE id = ?", array($tahun_ajar_id));
        $tahun_ajar = $tahun_ajar_query->row();
        
        if ($tahun_ajar && isset($tahun_ajar->label)) {
            $tahun_parts = explode('/', $tahun_ajar->label);
            if (count($tahun_parts) > 0) {
                $tahun = trim($tahun_parts[0]);
                $where_conditions[] = "mhs_tahun = ?";
                $params[] = $tahun;
            }
        } else {
            // Fallback: gunakan tahun_ajar_id langsung
            $where_conditions[] = "tahun_ajar_id = ?";
            $params[] = $tahun_ajar_id;
        }
    }
    
    // Filter berdasarkan batch_id jika ada
    if ($batch_id) {
        $where_conditions[] = "batch_id = ?";
        $params[] = $batch_id;
    }
    
    // Tambahkan WHERE clause jika ada kondisi
    if (!empty($where_conditions)) {
        $sql .= " WHERE " . implode(" AND ", $where_conditions);
    }
    
    $result = $this->db->query($sql, $params);
    $row = $result->row();
    return $row ? $row->total : 0;
}

// Ambil mahasiswa tervalidasi dengan filter tahun ajar dan batch (optimized)
public function get_mahasiswa_tervalidasi_with_filter($tahun_ajar_id = null, $batch_id = null, $limit = null, $offset = null)
{
    $sql = "SELECT mahasiswa.*, 
                   dosen.nama AS dosen_penilai_nama,
                   tahun_ajar.label AS tahun_ajar_label,
                   batch.nama_batch AS batch_nama
            FROM mahasiswa 
            LEFT JOIN dosen ON dosen.nidn = mahasiswa.dosen_penilai_nidn
            LEFT JOIN tahun_ajar ON tahun_ajar.id = mahasiswa.tahun_ajar_id
            LEFT JOIN batch ON batch.id = mahasiswa.batch_id
            WHERE mahasiswa.status NOT IN ('Menunggu Validasi', 'Data Ditolak')";
    
    $params = array();
    
    // Filter berdasarkan tahun ajar (konversi dari tahun_ajar ke mhs_tahun)
    if ($tahun_ajar_id) {
        // Ambil tahun ajar dengan query terpisah
        $tahun_ajar_query = $this->db->query("SELECT * FROM tahun_ajar WHERE id = ?", array($tahun_ajar_id));
        $tahun_ajar = $tahun_ajar_query->row();
        
        if ($tahun_ajar && isset($tahun_ajar->label)) {
            // Extract tahun dari label tahun ajar (misal: 2025/2026 -> 2025)
            $tahun_parts = explode('/', $tahun_ajar->label);
            if (count($tahun_parts) > 0) {
                $tahun = trim($tahun_parts[0]);
                $sql .= " AND mahasiswa.mhs_tahun = ?";
                $params[] = $tahun;
            }
        } else {
            // Fallback: gunakan tahun_ajar_id langsung
            $sql .= " AND mahasiswa.tahun_ajar_id = ?";
            $params[] = $tahun_ajar_id;
        }
    }
    
    // Filter berdasarkan batch_id jika ada
    if ($batch_id) {
        $sql .= " AND mahasiswa.batch_id = ?";
        $params[] = $batch_id;
    }
    
    $sql .= " ORDER BY FIELD(mahasiswa.status, 'Telah Registrasi') DESC, mahasiswa.id ASC";
    
    if ($limit) {
        $sql .= " LIMIT ?";
        $params[] = intval($limit);
        
        if ($offset) {
            $sql .= " OFFSET ?";
            $params[] = intval($offset);
        }
    }
    
    $result = $this->db->query($sql, $params);
    return $result->result();
}

// Count total mahasiswa tervalidasi dengan filter
public function count_mahasiswa_tervalidasi_with_filter($tahun_ajar_id = null, $batch_id = null)
{
    $sql = "SELECT COUNT(*) as total 
            FROM mahasiswa 
            WHERE mahasiswa.status NOT IN ('Menunggu Validasi', 'Data Ditolak')";
    
    $params = array();
    
    if ($tahun_ajar_id) {
        // Ambil tahun ajar dengan query terpisah
        $tahun_ajar_query = $this->db->query("SELECT * FROM tahun_ajar WHERE id = ?", array($tahun_ajar_id));
        $tahun_ajar = $tahun_ajar_query->row();
        
        if ($tahun_ajar && isset($tahun_ajar->label)) {
            $tahun_parts = explode('/', $tahun_ajar->label);
            if (count($tahun_parts) > 0) {
                $tahun = trim($tahun_parts[0]);
                $sql .= " AND mahasiswa.mhs_tahun = ?";
                $params[] = $tahun;
            }
        } else {
            // Fallback: gunakan tahun_ajar_id langsung
            $sql .= " AND mahasiswa.tahun_ajar_id = ?";
            $params[] = $tahun_ajar_id;
        }
    }
    
    // Filter berdasarkan batch_id jika ada
    if ($batch_id) {
        $sql .= " AND mahasiswa.batch_id = ?";
        $params[] = $batch_id;
    }
    
    $result = $this->db->query($sql, $params);
    $row = $result->row();
    return $row ? $row->total : 0;
}


    
    
    
}
