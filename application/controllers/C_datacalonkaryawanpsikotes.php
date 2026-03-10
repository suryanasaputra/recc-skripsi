<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$autoload['time_zone'] = date_default_timezone_set('Asia/Jakarta');
class c_datacalonkaryawanpsikotes extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('m_data');
		if (!isset($_SESSION['username']))
			redirect('c_login');
	}

	public function datacalonkaryawanpsikotes()
	{
		$data['calonkaryawanpsikotes'] = $this->m_data->datacalonkaryawanpsikotes()->result();
		$this->load->view('v_datacalonkaryawanpsikotes', $data);
	}

	Public function tambahcalonkaryawanpsikotes($di_no_ktp){

		$where = array('di_no_ktp' => $di_no_ktp);
		$data['data_induk'] = $this->m_data->get_id($where,'data_induk')->row();
		$this->load->view('v_tambahcalonkaryawanpsikotes', $data);
	}

	Public function tambah_aksi(){
		$id = $this->input->post('id');
		$posisi = $this->input->post('posisi');
		$noktp = $this->input->post('noktp');
		$usernama = $this->input->post('usernama');
		$username = $this->input->post('username');
		$password = $this->input->post('password');

		$data = array(
			'id' => $id,
			'posisi' => $posisi,
			'noktp' => $noktp,
			'usernama' => $usernama,
			'username' => $username,
			'password' => $password
		);
		
		$where = array(
			'id' => $id
		);
		
		$this->m_data->input_data($data,'user_kuis');
		$this->session->set_flashdata('massage', '<div class="alert alert-succes" style="width:223%;"> 
			<h4><strong> Success !</strong> Data berhasil disimpan.</h4> </div>');
		redirect('c_datacalonkaryawanpsikotes/datacalonkaryawanpsikotes');
	}

	public function tambahmanualcalonkaryawan()
	{
		$data['id'] = $this->m_data->get_id_kuis();
		$this->load->view('v_tambahmanualcalonkaryawan', $data);
	}

	// Public function tambah_aksi_manual(){
	// 	$id = $this->input->post('id');
	// 	$posisi = $this->input->post('posisi');
	// 	$noktp = $this->input->post('noktp');
	// 	$usernama = $this->input->post('usernama');
	// 	$username = $this->input->post('username');
	// 	$password = $this->input->post('password');
	// 	$status_daftar = $this->input->post('status_daftar');

	// 	$data = array(
	// 		'id' => $id,
	// 		'posisi' => $posisi,
	// 		'noktp' => $noktp,
	// 		'usernama' => $usernama,
	// 		'username' => $username,
	// 		'password' => $password,
	// 		'status_daftar' => $status_daftar
	// 	);
		
	// 	$where = array(
	// 		'id' => $id
	// 	);
		
	// 	$this->m_data->input_data($data,'user_kuis');
	// 	$this->session->set_flashdata('massage', '<div class="alert alert-success" style="width:223%;"> 
	// 		<h4><strong> Success !</strong> Data berhasil disimpan.</h4> </div>');
	// 	redirect('c_psikotes/datauserpsikotes');
	// }

}
