<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Wilayah_test extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Simple test endpoint
     */
    public function test() {
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
        header('Access-Control-Allow-Headers: X-Requested-With, Content-Type');
        
        echo json_encode([
            'success' => true,
            'message' => 'Test endpoint working',
            'timestamp' => date('Y-m-d H:i:s'),
            'method' => $_SERVER['REQUEST_METHOD'],
            'post_data' => $_POST,
            'get_data' => $_GET
        ]);
    }

    /**
     * Simple wilayah lookup without complex model
     */
    public function get_simple() {
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
        header('Access-Control-Allow-Headers: X-Requested-With, Content-Type');
        
        try {
            $id_kecamatan = isset($_POST['id_kecamatan']) ? $_POST['id_kecamatan'] : '';
            
            if (empty($id_kecamatan)) {
                echo json_encode([
                    'success' => false,
                    'message' => 'ID kecamatan kosong',
                    'received_data' => $_POST
                ]);
                return;
            }

            // Direct database query
            $query = $this->db->query("SELECT kecamatan, kabupaten, provinsi, id_kecamatan FROM wilayah WHERE id_kecamatan = ?", [$id_kecamatan]);
            $result = $query->row();

            if ($result) {
                echo json_encode([
                    'success' => true,
                    'data' => [
                        'kecamatan' => $result->kecamatan,
                        'kabupaten' => $result->kabupaten,
                        'provinsi' => $result->provinsi,
                        'formatted_address' => 'kecamatan ' . $result->kecamatan . ', kabupaten ' . $result->kabupaten . ', provinsi ' . $result->provinsi
                    ]
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'ID kecamatan tidak ditemukan: ' . $id_kecamatan
                ]);
            }

        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        }
    }
}
?>
