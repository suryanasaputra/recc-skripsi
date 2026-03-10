<?php
defined('BASEPATH') or exit('No direct script access allowed');
$autoload['time_zone'] = date_default_timezone_set('Asia/Jakarta');
require 'vendor/autoload.php';

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;


class c_caripekerjaan extends CI_Controller
{


	public function __construct()
	{
		parent::__construct();
		$this->load->model('m_data');
		if (!isset($_SESSION['username']))
			redirect('c_login');
	}

	public function datacaripekerjaan()
	{
		$data['caripekerjaan'] = $this->m_data->datacaripekerjaan();
		$data['judul'] = 'Jobs';
		$this->load->view('template/header', $data);
		$this->load->view('v_datacaripekerjaan', $data);
		$this->load->view('template/footer',);
	}

	public function tambahcaripekerjaan()
	{
		$data['jabatan'] = $this->db->get('jabatan')->result();
		$data['judul'] = "Tambah Lowongan Pekerjaan";
		$this->load->view('Template/header', $data);
		$this->load->view('v_tambahcaripekerjaan');
		// $this->load->view('Template/footer');
	}

	public function debug($data = null)
	{
		if (is_array($data)) {
			echo '<pre>';
			var_dump($data);
			echo '</pre>';
		} else {
			var_dump($data);
		}
	}



	public function tambah_aksi()
	{
		$cp_kategori_department = $this->input->post('cp_kategori_department');
		$cp_jabatan = $this->input->post('cp_jabatan');
		$cp_status = $this->input->post('cp_status');
		$useradmin = $this->input->post('useradmin');
		$spesifikasi = $this->input->post('spesifikasi');
		$deskripsi = $this->input->post('deskripsi');
		$start = $this->input->post('startdate');
		$end = $this->input->post('enddate');
		$data['caripekerjaan'] = $this->m_data->datacaripekerjaan()->result();

		// var_dump($ptk);
		// die;




		// Inisialisasi objek Guzzle Client
		$data = array(
			'kategori_department' => $cp_kategori_department,
			'jabatan' => $cp_jabatan,
			'status' => $cp_status,
			'useradmin' => $this->session->userdata('username'),
			'start_date' => $start,
			'end_date' => $end,
			'persyaratan' => $spesifikasi,
			'deskripsi' => $deskripsi,
		);

		// get api for name ptk 



		// var_dump($ptk);
		// die;








		$this->m_data->input_data($data, 'jobsConfig');
		$this->session->set_flashdata('message', '<div class="alert alert-success" style="width:223%;"> 
			<h4><strong> Success !</strong> Data berhasil disimpan.</h4> </div>');
		redirect('c_caripekerjaan/datacaripekerjaan');
	}

	public function edit($cp_id)
	{

		$where = array('cp_id' => $cp_id);
		$data['caripekerjaan'] = $this->m_data->edit_data($where, 'caripekerjaan')->row();
		$this->load->view("v_editcaripekerjaan", $data);
	}

	public function update()
	{
		$cp_id = $this->input->post('cp_id');
		$cp_kategori_department = $this->input->post('cp_kategori_department');
		$cp_jabatan = $this->input->post('cp_jabatan');
		$cp_status = $this->input->post('cp_status');
		$useradmin = $this->input->post('useradmin');
		$cp_gambar = $this->input->post('cp_gambar');
		$start = $this->input->post('startdate');
		$end = $this->input->post('enddate');
		$cp_gambar_ulang = $this->input->post('cp_gambar_ulang');

		if ($this->input->post('status_gambar') == 0) {
			// Hapus foto yang lama
			$where = ['cp_id' => $cp_id];
			$getdata = $this->m_data->select_row_data('*', 'caripekerjaan', $where);
			if ($getdata->num_rows() == 1) {
				$rows = $getdata->row_array();
				// @unlink('./upload/imgkonten/berita/'.$rows['cp_gambar']);

				$get_id = $this->m_data->update_gambar_cp_id($rows['cp_id']);

				// Upload Ulang
				$path = 'imgkonten/caripekerjaan/';
				$name = 'cp_gambar_ulang';
				$pecah = explode(".", $_FILES['cp_gambar_ulang']['name']);
				$ext = end($pecah);
				$rename = url_title(strtolower($cp_id)) . '_' . $get_id["kd_max"] . '.' . $ext;

				$upload = $this->m_data->upload_gambar($path, $name, $rename);
				$add['cp_gambar'] = $rename;
			}
		} else {
			$rename = $cp_gambar;
		}

		$data = array(
			'cp_id' => $cp_id,
			'cp_kategori_department' => $cp_kategori_department,
			'cp_jabatan' => $cp_jabatan,
			'cp_status' => $cp_status,
			'useradmin' => $this->session->userdata('username'),
			'cp_gambar' => $rename,
			'start_date' => $start,
			'end_date' => $end
		);

		$where = array('cp_id' => $cp_id);

		$this->m_data->update_data($where, $data, 'caripekerjaan');
		$this->session->set_flashdata('massage', '<div class="alert alert-info" style="width:223%;"> 
			<h4><strong> Success !</strong> Data berhasil diubah.</h4> </div>');
		redirect('c_caripekerjaan/datacaripekerjaan');
	}
}
