<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Prodi_model extends CI_Model {

    private $table = 'prodi';

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get all prodi data
     */
    public function get_all() {
        $query = $this->db->get($this->table);
        return $query->result();
    }

    /**
     * Get prodi by ID
     */
    public function get_by_id($id) {
        $this->db->where('id', $id);
        $query = $this->db->get($this->table);
        return $query->row();
    }

    /**
     * Create new prodi
     */
    public function create($data) {
        try {
            $data['created_at'] = date('Y-m-d H:i:s');
            $data['updated_at'] = date('Y-m-d H:i:s');
            return $this->db->insert($this->table, $data);
        } catch (Exception $e) {
            // Log error for debugging
            log_message('error', 'Prodi create error: ' . $e->getMessage() . ' Data: ' . json_encode($data));
            
            // Re-throw exception so controller can handle it
            throw $e;
        }
    }

    /**
     * Update prodi
     */
    public function update($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    /**
     * Get prodi by kode_prodi
     */
    public function get_by_kode_prodi($kode_prodi) {
        $query = $this->db->get_where('prodi', ['kode_prodi' => $kode_prodi]);
        return $query->row();
    }

    /**
     * Delete prodi
     */
    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }

    /**
     * Check if kode_prodi already exists
     */
    public function check_kode_prodi_exists($kode_prodi, $exclude_id = null) {
        $this->db->where('kode_prodi', $kode_prodi);
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        $query = $this->db->get($this->table);
        return $query->num_rows() > 0;
    }

    /**
     * Get prodi by kampus
     */
    public function get_by_kampus($kampus) {
        $this->db->where('kampus', $kampus);
        $query = $this->db->get($this->table);
        return $query->result();
    }

    /**
     * Get distinct kampus list
     */
    public function get_kampus_list() {
        $this->db->distinct();
        $this->db->select('kampus');
        $this->db->where('kampus !=', '');
        $this->db->order_by('kampus', 'ASC');
        $query = $this->db->get($this->table);
        return $query->result();
    }

    /**
     * Get distinct jenjang list
     */
    public function get_jenjang_list() {
        $this->db->distinct();
        $this->db->select('jenjang');
        $this->db->where('jenjang !=', '');
        $this->db->order_by('jenjang', 'ASC');
        $query = $this->db->get($this->table);
        return $query->result();
    }

    /**
     * Count total prodi
     */
    public function count_all() {
        return $this->db->count_all($this->table);
    }

    /**
     * Get all prodi data for dropdown
     */
    public function get_all_prodi_for_dropdown() {
        $this->db->select('id, kode_prodi, program_studi, kampus, jenjang, kode_pt');
        $this->db->from($this->table);
        $this->db->order_by('kampus ASC, program_studi ASC');
        $query = $this->db->get();
        
        if ($query->num_rows() > 0) {
            return $query->result();
        }
        return [];
    }
    
    /**
     * Get prodi data by kode_prodi
     */
    public function get_prodi_by_kode($kode_prodi) {
        $this->db->select('*');
        $this->db->from($this->table);
        $this->db->where('kode_prodi', $kode_prodi);
        $query = $this->db->get();
        
        if ($query->num_rows() > 0) {
            return $query->row();
        }
        return null;
    }
    
    /**
     * Search prodi by keyword
     */
    public function search_prodi($keyword) {
        $this->db->select('kode_prodi, program_studi, kampus, jenjang, kode_pt');
        $this->db->from($this->table);
        $this->db->group_start();
        $this->db->like('kode_prodi', $keyword);
        $this->db->or_like('program_studi', $keyword);
        $this->db->or_like('kampus', $keyword);
        $this->db->group_end();
        $this->db->order_by('kampus ASC, program_studi ASC');
        $this->db->limit(50); // Limit untuk performance
        
        $query = $this->db->get();
        
        if ($query->num_rows() > 0) {
            return $query->result();
        }
        return [];
    }
    
    /**
     * Insert or Update (Upsert) based on kode_prodi
     * Returns: 'inserted', 'updated', or false
     */
    public function upsert_by_kode_prodi($data) {
        try {
            // Validate required data
            if (empty($data['kode_prodi'])) {
                log_message('error', 'Upsert failed: kode_prodi is empty');
                return false;
            }
            
            $existing = $this->get_by_kode_prodi($data['kode_prodi']);
            
            if ($existing) {
                // Update existing record
                $result = $this->update($existing->id, $data);
                if ($result) {
                    log_message('debug', 'Updated prodi: ' . $data['kode_prodi']);
                    return 'updated';
                } else {
                    log_message('error', 'Failed to update prodi: ' . $data['kode_prodi']);
                    return false;
                }
            } else {
                // Insert new record
                $result = $this->create($data);
                if ($result) {
                    log_message('debug', 'Inserted new prodi: ' . $data['kode_prodi']);
                    return 'inserted';
                } else {
                    log_message('error', 'Failed to insert prodi: ' . $data['kode_prodi']);
                    return false;
                }
            }
        } catch (Exception $e) {
            log_message('error', 'Upsert error: ' . $e->getMessage() . ' Data: ' . json_encode($data));
            return false;
        }
    }
    
    /**
     * Create new prodi record without duplicate checking
     * Used for import operations where duplicates are allowed
     */
    public function create_without_duplicate_check($data) {
        try {
            $data['created_at'] = date('Y-m-d H:i:s');
            $data['updated_at'] = date('Y-m-d H:i:s');
            $result = $this->db->insert($this->table, $data);
            
            if ($result) {
                log_message('debug', 'Inserted prodi without duplicate check: ' . $data['kode_prodi']);
                return true;
            } else {
                log_message('error', 'Failed to insert prodi: ' . $data['kode_prodi']);
                return false;
            }
        } catch (Exception $e) {
            // Log error for debugging
            log_message('error', 'Prodi create_without_duplicate_check error: ' . $e->getMessage() . ' Data: ' . json_encode($data));
            
            // Re-throw exception so controller can handle it
            throw $e;
        }
    }
    
    /**
     * Batch insert for import operations (all as new entries)
     * More efficient for large datasets
     */
    public function batch_insert_all($data_array) {
        $results = [
            'inserted' => 0,
            'errors' => []
        ];
        
        foreach ($data_array as $index => $data) {
            try {
                if ($this->create_without_duplicate_check($data)) {
                    $results['inserted']++;
                } else {
                    $results['errors'][] = "Data ke-" . ($index + 1) . " gagal diproses";
                }
            } catch (Exception $e) {
                $results['errors'][] = "Data ke-" . ($index + 1) . " error: " . $e->getMessage();
            }
        }
        
        return $results;
    }
    
    /**
     * Batch upsert for import operations
     * More efficient for large datasets
     */
    public function batch_upsert($data_array) {
        $results = [
            'inserted' => 0,
            'updated' => 0,
            'errors' => []
        ];
        
        foreach ($data_array as $index => $data) {
            $result = $this->upsert_by_kode_prodi($data);
            
            if ($result === 'inserted') {
                $results['inserted']++;
            } elseif ($result === 'updated') {
                $results['updated']++;
            } else {
                $results['errors'][] = "Data ke-" . ($index + 1) . " gagal diproses";
            }
        }
        
        return $results;
    }
}
