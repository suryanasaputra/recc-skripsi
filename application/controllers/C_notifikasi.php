<?php
defined('BASEPATH') or exit('No direct script access allowed');

class C_notifikasi extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_notifikasi');
    }

    public function get()
    {
        $notif = $this->M_notifikasi->get_unread();
        echo json_encode($notif);
    }

    public function mark_as_read($id)
    {
        $this->M_notifikasi->mark_as_read($id);
    }
}
