<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Prodi extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Prodi_model');
        $this->load->helper('url');
    }
    
    /**
     * Get all prodi for dropdown (AJAX)
     */
    public function get_all_prodi() {
        try {
            $prodi_list = $this->Prodi_model->get_all_prodi_for_dropdown();
            
            $response = [
                'success' => true,
                'data' => $prodi_list,
                'message' => 'Data prodi berhasil dimuat'
            ];
            
        } catch (Exception $e) {
            $response = [
                'success' => false,
                'data' => [],
                'message' => 'Gagal memuat data prodi: ' . $e->getMessage()
            ];
        }
        
        header('Content-Type: application/json');
        echo json_encode($response);
    }
    
    /**
     * Get prodi detail by kode_prodi (AJAX)
     */
    public function get_prodi_detail($kode_prodi = null) {
        if (!$kode_prodi) {
            $kode_prodi = $this->input->post('kode_prodi') ?: $this->input->get('kode_prodi');
        }
        
        if (!$kode_prodi) {
            $response = [
                'success' => false,
                'data' => null,
                'message' => 'Kode prodi tidak boleh kosong'
            ];
        } else {
            try {
                $prodi_detail = $this->Prodi_model->get_prodi_by_kode($kode_prodi);
                
                if ($prodi_detail) {
                    $response = [
                        'success' => true,
                        'data' => [
                            'kode_prodi' => $prodi_detail->kode_prodi,
                            'program_studi' => $prodi_detail->program_studi,
                            'kampus' => $prodi_detail->kampus,
                            'kode_pt' => $prodi_detail->kode_pt,
                            'jenjang' => $prodi_detail->jenjang
                        ],
                        'message' => 'Data prodi berhasil dimuat'
                    ];
                } else {
                    $response = [
                        'success' => false,
                        'data' => null,
                        'message' => 'Data prodi tidak ditemukan'
                    ];
                }
                
            } catch (Exception $e) {
                $response = [
                    'success' => false,
                    'data' => null,
                    'message' => 'Gagal memuat detail prodi: ' . $e->getMessage()
                ];
            }
        }
        
        header('Content-Type: application/json');
        echo json_encode($response);
    }
    
    /**
     * Get prodi detail by ID (AJAX) - Better approach using primary key
     */
    public function get_prodi_by_id($id = null) {
        if (!$id) {
            $id = $this->input->post('id') ?: $this->input->get('id');
        }
        
        if (!$id) {
            $response = [
                'success' => false,
                'data' => null,
                'message' => 'ID prodi tidak boleh kosong'
            ];
        } else {
            try {
                $prodi_detail = $this->Prodi_model->get_by_id($id);
                
                if ($prodi_detail) {
                    $response = [
                        'success' => true,
                        'data' => [
                            'id' => $prodi_detail->id,
                            'kode_prodi' => $prodi_detail->kode_prodi,
                            'program_studi' => $prodi_detail->program_studi,
                            'kampus' => $prodi_detail->kampus,
                            'kode_pt' => $prodi_detail->kode_pt,
                            'jenjang' => $prodi_detail->jenjang,
                            'nama_kampus' => $prodi_detail->kampus // Alias untuk nama_kampus
                        ],
                        'message' => 'Data prodi berhasil dimuat'
                    ];
                } else {
                    $response = [
                        'success' => false,
                        'data' => null,
                        'message' => 'Data prodi tidak ditemukan'
                    ];
                }
                
            } catch (Exception $e) {
                $response = [
                    'success' => false,
                    'data' => null,
                    'message' => 'Gagal memuat detail prodi: ' . $e->getMessage()
                ];
            }
        }
        
        header('Content-Type: application/json');
        echo json_encode($response);
    }

    /**
     * Search prodi (AJAX)
     */
    public function search_prodi() {
        $keyword = $this->input->post('keyword') ?: $this->input->get('keyword');
        
        if (!$keyword || strlen($keyword) < 2) {
            $response = [
                'success' => false,
                'data' => [],
                'message' => 'Keyword minimal 2 karakter'
            ];
        } else {
            try {
                $search_results = $this->Prodi_model->search_prodi($keyword);
                
                $response = [
                    'success' => true,
                    'data' => $search_results,
                    'message' => 'Pencarian berhasil',
                    'count' => count($search_results)
                ];
                
            } catch (Exception $e) {
                $response = [
                    'success' => false,
                    'data' => [],
                    'message' => 'Gagal melakukan pencarian: ' . $e->getMessage()
                ];
            }
        }
        
        header('Content-Type: application/json');
        echo json_encode($response);
    }
}
?>
