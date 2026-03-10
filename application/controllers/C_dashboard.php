<?php
defined('BASEPATH') or exit('No direct script access allowed');
$autoload['time_zone'] = date_default_timezone_set('Asia/Jakarta');
class c_dashboard extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('M_dashboard');
		if (!isset($_SESSION['username']))
			redirect('c_login');
	}

	public function index()
	{

		$data['judul'] = 'Recruitment - Dashboard';
		$data['pelamar'] = $this->M_dashboard->getCountPelamar();
		$data['psikotest'] = $this->M_dashboard->getCountPsikotest();
		$data['interview'] = $this->M_dashboard->getCountinterview();
		$data['hasilinterview'] = $this->M_dashboard->getCounthasilInterview();
		$this->load->view('Template/header', $data);
		$this->load->view('v_dashboard', $data);
		$this->load->view('Template/footer');
	}
}
