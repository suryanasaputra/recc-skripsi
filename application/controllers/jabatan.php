<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Jabatan extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Jabatan_model');
    }

    public function index()
    {
        $data['jabatan'] = $this->Jabatan_model->get_all();
        $this->load->view('template/header', $data);
        $this->load->view('jabatan', $data);
        $this->load->view('template/footer', $data);
    }

    public function store()
    {
        $data = [
            'NamaJabatan' => $this->input->post('NamaJabatan'),
            'userCreated' => 'admin',
            'dtmCreated'  => date('Y-m-d H:i:s')
        ];

        $this->Jabatan_model->insert($data);
        redirect('jabatan');
    }

    public function update()
    {
        $id = $this->input->post('idJabatan');

        $data = [
            'NamaJabatan' => $this->input->post('NamaJabatan')
        ];

        $this->Jabatan_model->update($id, $data);
        redirect('jabatan');
    }

    public function delete($id)
    {
        $this->Jabatan_model->delete($id);
        redirect('jabatan');
    }
}
