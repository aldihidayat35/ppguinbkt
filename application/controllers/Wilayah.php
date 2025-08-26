<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Wilayah extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Wilayah_model');
        $this->load->helper('url');
    }

    /**
     * Get wilayah detail by kode kecamatan (AJAX)
     */
    public function get_by_kode_kecamatan() {
        // Set content type
        header('Content-Type: application/json');
        
        // Allow AJAX dari semua domain untuk debugging
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
        header('Access-Control-Allow-Headers: X-Requested-With, Content-Type');
        
        // Handle preflight
        if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
            exit;
        }

        try {
            // Check if it's AJAX request (optional for debugging)
            if (!$this->input->is_ajax_request() && !isset($_POST['id_kecamatan'])) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Request harus melalui AJAX',
                    'debug' => [
                        'is_ajax' => $this->input->is_ajax_request(),
                        'method' => $_SERVER['REQUEST_METHOD'],
                        'headers' => getallheaders()
                    ]
                ]);
                return;
            }

            $id_kecamatan = $this->input->post('id_kecamatan');
            
            // Debug log
            log_message('debug', 'Wilayah API called with id_kecamatan: ' . $id_kecamatan);
            
            if (empty($id_kecamatan)) {
                echo json_encode([
                    'success' => false,
                    'message' => 'ID kecamatan tidak boleh kosong',
                    'debug' => [
                        'post_data' => $_POST,
                        'raw_input' => file_get_contents('php://input')
                    ]
                ]);
                return;
            }

            $wilayah = $this->Wilayah_model->get_wilayah_by_kode_kecamatan($id_kecamatan);

            if ($wilayah) {
                echo json_encode([
                    'success' => true,
                    'data' => [
                        'kecamatan' => $wilayah->kecamatan,
                        'kabupaten' => $wilayah->kabupaten,
                        'provinsi' => $wilayah->provinsi,
                        'formatted_address' => 'kecamatan ' . $wilayah->kecamatan . ', kabupaten ' . $wilayah->kabupaten . ', provinsi ' . $wilayah->provinsi
                    ],
                    'debug' => [
                        'id_kecamatan' => $id_kecamatan,
                        'found' => true
                    ]
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'ID kecamatan tidak ditemukan',
                    'debug' => [
                        'id_kecamatan' => $id_kecamatan,
                        'found' => false
                    ]
                ]);
            }
            
        } catch (Exception $e) {
            log_message('error', 'Error in get_by_kode_kecamatan: ' . $e->getMessage());
            echo json_encode([
                'success' => false,
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage(),
                'debug' => [
                    'exception' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine()
                ]
            ]);
        }
    }

    /**
     * Search kecamatan for autocomplete (AJAX)
     */
    public function search_kecamatan() {
        if (!$this->input->is_ajax_request()) {
            show_404();
            return;
        }

        $keyword = $this->input->get('q');
        $limit = $this->input->get('limit') ?: 10;

        if (empty($keyword) || strlen($keyword) < 2) {
            echo json_encode([
                'success' => false,
                'message' => 'Minimal 2 karakter untuk pencarian'
            ]);
            return;
        }

        $results = $this->Wilayah_model->search_kecamatan($keyword, $limit);

        $formatted_results = [];
        foreach ($results as $item) {
            $formatted_results[] = [
                'id' => $item->id_kecamatan,
                'text' => $item->kecamatan . ' - ' . $item->kabupaten . ' - ' . $item->provinsi,
                'kecamatan' => $item->kecamatan,
                'kabupaten' => $item->kabupaten,
                'provinsi' => $item->provinsi
            ];
        }

        echo json_encode([
            'success' => true,
            'data' => $formatted_results
        ]);
    }

    /**
     * Get all kecamatan for dropdown
     */
    public function get_all_kecamatan() {
        if (!$this->input->is_ajax_request()) {
            show_404();
            return;
        }

        $kecamatan_list = $this->Wilayah_model->get_all_kecamatan_for_dropdown();

        $formatted_results = [];
        foreach ($kecamatan_list as $item) {
            $formatted_results[] = [
                'id' => $item->id_kecamatan,
                'text' => $item->display_text
            ];
        }

        echo json_encode([
            'success' => true,
            'data' => $formatted_results
        ]);
    }
}
