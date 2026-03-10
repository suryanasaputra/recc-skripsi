<?php
defined('BASEPATH') or exit('No direct script access allowed');

class C_soalKetelitian extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_user'); // Memuat model SoalKetelitian
    }

    // Menampilkan daftar soal ketelitian
    public function index()
    {
        $data['soal_ketelitian'] = $this->M_user->ketelitian_get_all_soal();
        $this->load->view('Template/header');
        $this->load->view('masterKetelitian', $data);
        $this->load->view('Template/footer');
    }

    // Menambah soal ketelitian baru
    public function add()
    {
        if ($this->input->post()) {
            $data = array(
                'deskripsi_ketelitian_a' => $this->input->post('deskripsi_ketelitian_a'),
                'deskripsi_ketelitian_b' => $this->input->post('deskripsi_ketelitian_b'),
                'jawaban' => $this->input->post('jawaban')
            );
            $this->M_user->insert_soal_ketelitian($data);
            echo json_encode(array("status" => TRUE));
        }
    }

    // Mengedit soal ketelitian
    public function edit()
    {
        if ($this->input->post()) {
            $id = $this->input->post('id');
            $updated_data = array(
                'deskripsi_ketelitian_a' => $this->input->post('deskripsi_ketelitian_a'),
                'deskripsi_ketelitian_b' => $this->input->post('deskripsi_ketelitian_b'),
                'jawaban' => $this->input->post('jawaban')
            );
            $this->M_user->update_soal_ketelitian($id, $updated_data);
            echo json_encode(array("status" => TRUE));
        }
    }

    // Menghapus soal ketelitian
    public function delete($id)
    {
        $this->M_user->delete_soal_ketelitian($id);
        echo json_encode(array("status" => TRUE));
    }
}
