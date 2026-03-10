<?php
defined('BASEPATH') or exit('No direct script access allowed');

class C_user extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_user'); // Memuat model User
    }

    // Menampilkan daftar pengguna
    public function index()
    {
        $data['users'] = $this->M_user->get_users();

        $this->load->view('Template/header');
        $this->load->view('user', $data);
        $this->load->view('Template/footer');
    }

    // Menambah pengguna baru
    public function add()
    {
        if ($this->input->post()) {
            $data = array(
                'username' => $this->input->post('username'),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'role' => $this->input->post('role'),
                'usercreated' => date('Y-m-d H:i:s'),
                'submit_date' => date('Y-m-d H:i:s'),
            );
            $this->M_user->insert_user($data);
            redirect('usercontroller');
        }
        $this->load->view('user/add');
    }

    // Mengedit data pengguna
    public function edit($id)
    {
        $data['user'] = $this->M_user->get_user_by_id($id);

        if ($this->input->post()) {
            $updated_data = array(
                'username' => $this->input->post('username'),
                'password' => md5($this->input->post('password')),
                'role' => $this->input->post('role'),
                'submit_date' => date('Y-m-d H:i:s'),
            );
            $this->M_user->update_user($id, $updated_data);
            redirect('usercontroller');
        }

        $this->load->view('user/edit', $data);
    }

    // Menghapus pengguna
    public function delete($id)
    {
        $this->M_user->delete_user($id);
        redirect('usercontroller');
    }
}
