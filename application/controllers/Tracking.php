<?php
class Tracking extends CI_Controller {

    public function index() {
        $user_id = $this->session->userdata('user_id');
        $data['mahasiswa'] = $this->db->get_where('mahasiswa', ['id' => $user_id])->row();

        // Cek apakah halaman dikunci
        if ($data['mahasiswa']->status == 'Telah Registrasi') {
            $this->session->set_flashdata('error', 'Data sudah terkunci');
            redirect('dashboard');
        }

        $this->load->view('tracking_view', $data);
    }

    public function update_step() {
        $user_id = $this->session->userdata('user_id');
        $step = $this->input->post('step');

        // Validasi agar step tidak bisa mundur
        $mahasiswa = $this->db->get_where('mahasiswa', ['id' => $user_id])->row();
        if ($step <= $mahasiswa->step) {
            echo json_encode(["error" => "Step tidak valid!"]);
            return;
        }

        // Update step dan status
        $status = ($step == 5) ? 'Telah Registrasi' : 'Proses Mendaftar';
        $this->db->where('id', $user_id)->update('mahasiswa', ['step' => $step, 'status' => $status]);

        echo json_encode(["success" => "Step diperbarui!", "new_status" => $status]);
    }
}


?>