<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Import extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Import_model');
        $this->load->library('session');
        $this->load->helper(array('form', 'url'));
    }

    public function index() {
        $this->load->view('import_view');
    }

    public function upload_mhs() {
        if (!isset($_FILES['file']['tmp_name'])) {
            $this->session->set_flashdata('error', 'Silakan pilih file Excel!');
            redirect('import');
        }
    
        $file = $_FILES['file']['tmp_name'];
    
        if (!class_exists('ZipArchive')) {
            die('Error! ZipArchive tidak tersedia di server.');
        }
    
        $zip = new ZipArchive;
        if ($zip->open($file) === TRUE) {
            $stringsXML = $zip->getFromName('xl/sharedStrings.xml');
            $sheetXML = $zip->getFromName('xl/worksheets/sheet1.xml');
            $zip->close();
    
            if (!$stringsXML || !$sheetXML) {
                die('Error! File Excel tidak valid.');
            }
    
            $strings = [];
            $xml = simplexml_load_string($stringsXML);
            foreach ($xml->si as $val) {
                $strings[] = (string)$val->t;
            }
    
            $data = [];
            $xml = simplexml_load_string($sheetXML);
            foreach ($xml->sheetData->row as $row) {
                $rowData = [];
                foreach ($row->c as $cell) {
                    $index = (string)$cell->v;
                    if (isset($cell['t']) && $cell['t'] == 's') {
                        $rowData[] = $strings[$index];
                    } else {
                        $rowData[] = $index;
                    }
                }
                $data[] = $rowData;
            }
    
            array_shift($data); // Hapus header jika ada
            $duplicate_nik = [];
    
            foreach ($data as $row) {
                if (count($row) >= 10) { // Pastikan jumlah kolom sesuai
                    $nik = $row[0];
    
                    // 🔹 Cek apakah NIK sudah ada di database
                    $existing = $this->db->get_where('mahasiswa', ['nik' => $nik])->row();
                    if ($existing) {
                        $duplicate_nik[] = $nik; // Simpan NIK yang duplikat
                        continue; // Lewati proses insert jika NIK sudah ada
                    }
    
                    // 🔹 Jika tidak duplikat, lakukan insert
                    $this->Import_model->insert([
                        'nik' => $nik,
                        'password' => password_hash($row[1], PASSWORD_BCRYPT),
                        'nama' => $row[2],
                        'tempat_lahir' => $row[3],
                        'tanggal_lahir' => date('Y-m-d', strtotime($row[4])),
                        'alamat' => $row[5],
                        'jenis_tempat_mengajar' => $row[6],
                        'nama_sekolah' => $row[7],
                        'email' => $row[8],
                        'photo' => $row[9]
                    ]);
                }
            }
    
            // 🔹 Tampilkan pesan berhasil dan data duplikat
            if (!empty($duplicate_nik)) {
                $this->session->set_flashdata('error', 'Beberapa data duplikat tidak dimasukkan: ' . implode(', ', $duplicate_nik));
            } else {
                $this->session->set_flashdata('success', 'Data berhasil diimport!');
            }
    
            redirect('mahasiswa');
        } else {
            $this->session->set_flashdata('error', 'Gagal membuka file Excel!');
            redirect('mahasiswa');
        }
    }
    


    public function upload_dosen() {
        if (!isset($_FILES['file']['tmp_name'])) {
            $this->session->set_flashdata('error', 'Silakan pilih file Excel!');
            redirect('import_dosen');
        }
    
        $file = $_FILES['file']['tmp_name'];
    
        if (!class_exists('ZipArchive')) {
            die('Error! ZipArchive tidak tersedia di server.');
        }
    
        $zip = new ZipArchive;
        if ($zip->open($file) === TRUE) {
            $stringsXML = $zip->getFromName('xl/sharedStrings.xml');
            $sheetXML = $zip->getFromName('xl/worksheets/sheet1.xml');
            $zip->close();
    
            if (!$stringsXML || !$sheetXML) {
                die('Error! File Excel tidak valid.');
            }
    
            $strings = [];
            $xml = simplexml_load_string($stringsXML);
            foreach ($xml->si as $val) {
                $strings[] = (string)$val->t;
            }
    
            $data = [];
            $xml = simplexml_load_string($sheetXML);
            foreach ($xml->sheetData->row as $row) {
                $rowData = [];
                foreach ($row->c as $cell) {
                    $index = (string)$cell->v;
                    if (isset($cell['t']) && $cell['t'] == 's') {
                        $rowData[] = $strings[$index];
                    } else {
                        $rowData[] = $index;
                    }
                }
                $data[] = $rowData;
            }
    
            array_shift($data); // Hapus header jika ada
            $duplicate_nidn = [];
    
            foreach ($data as $row) {
                if (count($row) >= 8) { // Pastikan jumlah kolom sesuai
                    $nidn = $row[0];
    
                    // 🔹 Cek apakah NIDN sudah ada di database
                    $existing = $this->db->get_where('dosen', ['nidn' => $nidn])->row();
                    if ($existing) {
                        $duplicate_nidn[] = $nidn; // Simpan NIDN yang duplikat
                        continue; // Lewati proses insert jika NIDN sudah ada
                    }
    
                    // 🔹 Jika tidak duplikat, lakukan insert
                    $this->Import_model->insertDosen([
                        'nidn' => $nidn,
                        'password' => password_hash($row[1], PASSWORD_BCRYPT),
                        'nama' => $row[2],
                        'role' => strtolower($row[3]),
                        'pendidikan_terakhir' => $row[4],
                        'jabatan_fungsional' => $row[5],
                        'gelar_depan' => $row[6],
                        'gelar_belakang' => $row[7],
                        'img' => isset($row[8]) ? $row[8] : 'default.jpg' // Jika tidak ada gambar, gunakan default
                    ]);
                }
            }
    
            // 🔹 Tampilkan pesan berhasil dan data duplikat
            if (!empty($duplicate_nidn)) {
                $this->session->set_flashdata('error', 'Beberapa data duplikat tidak dimasukkan: ' . implode(', ', $duplicate_nidn));
            } else {
                $this->session->set_flashdata('success', 'Data dosen berhasil diimport!');
            }
    
            redirect('Dosen');
        } else {
            $this->session->set_flashdata('error', 'Gagal membuka file Excel!');
            redirect('Dosen');
        }
    }
    
}
