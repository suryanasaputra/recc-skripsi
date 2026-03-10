<?php

defined('BASEPATH') or exit('No direct script access allowed');
$autoload['time_zone'] = date_default_timezone_set('Asia/Jakarta');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

use GuzzleHttp\Client;

class c_kandidat extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		require APPPATH . 'libraries/phpmailer/src/Exception.php';
		require APPPATH . 'libraries/phpmailer/src/PHPMailer.php';
		require APPPATH . 'libraries/phpmailer/src/SMTP.php';

		$this->load->helper(array('download'));
		$this->load->library('pdf');
		$this->load->model('m_data');
		$this->load->model('M_jobs');
		$this->load->model('M_user');
	}

	public function index()
	{
		//posisi folder untuk menyimpan gambar captcha
		$data['user'] = $this->db->get_where('user_pelamar', ['email' => $this->session->userdata('email')])->row_array();
		$data['valid'] = $this->db->get_where('datadiri', ['id_user' => $this->session->userdata('id')])->row_array();
		if ($data['valid'] == null) {
			$id = $_SESSION['id'];
			$this->load->view('dataBiodata', $data, $id);
		} else {
			redirect('c_id/lowonganpekerjaan');
		}
	}

	public function lowonganPekerjaan()
	{

		$data['lowongan'] = $this->M_jobs->getjobs();
		$this->load->view("landingPage", $data);
	}
	public function detaillowonganPekerjaan()
	{
		$this->load->view("landingPage");
	}






	public function verify_recaptcha()
	{
		//cek apakah secure code yang diinputkan oleh User sudah benar atau belum.
		if ($this->input->post('captcha') != $this->session->userdata('captcha_str')) {
			echo json_encode(array("result" => "Data berhasil disimpan."));
		} else {
			echo json_encode(array("result" => "verify"));
		}

		// $data['posisi'] = $this->m_data->Posisi($id)->result();
		// $this->load->view('v_biodatapelamar', $data);
	}

	public function dashboard()
	{


		$this->load->view('dashboard');
	}

	public function lowongan()
	{
		$data['user'] = $this->db->get_where('user_pelamar', ['email' => $this->session->userdata('email')])->row();
		$id = $data['user']->id;
		$data['jabatan'] = $this->db->get_where('lamaran', ['id_user' => $id])->row();


		$data['pekerjaan'] = $this->m_data->lowongan();
		$this->load->view('v_lowongan', $data);
	}

	public function apply($posisi)
	{






		// echo $dept;
		// die;


		$date = date("Y-m-d");

		// echo $date;
		// die;
		$id = $_SESSION['id'];


		$status = 2;
		date_default_timezone_set('Asia/Jakarta');
		$date = date('d-m-Y H:i:s');
		$data = array(
			'status_lamaran' => $status,
			'posisi' => $posisi,
			'id_user' => $id,
			'tanggal_pelamar' => date("Y-m-d")
		);

		$this->db->insert('lamaran', $data);
		$this->session->set_flashdata('massage', "
    <script>    
   
    swal ('', 'Lamaran anda sedang di proses  ', 'success')
    </script>
    ");

		redirect('c_id/lowonganPekerjaan');
	}


	public function Riwayat()
	{
		$d['user'] = $this->db->get_where('user_pelamar', ['email' => $this->session->userdata('email')])->row();
		$id = $d['user']->id;


		// $data['login'] = $this->db->get_where('lamaran', ['id_user' => $id])->result();
		$data['login'] = $this->db->get_where('user_pelamar', ['id' => $id])->row();
		$data['data'] = $this->m_data->riwayat($id)->result();

		//    var_dump($data['login']);
		//    die;
		$this->load->view('navbar', $data);
		$this->load->view('riwayat', $data);
	}


	public function getptk()
	{
		$ptk = $this->input->post("ptk");

		$client = new Client([
			'base_uri' => 'https://apisec.tvip.co.id/'
		]);

		$respon = $client->request(
			'GET',
			"rest_server/pengajuan/Ptk/index_manager_pengajuan?jabatan_ptk=333",
			[
				'auth' => ['admin', 'Databa53'],
				'curl' => [
					CURLOPT_SSL_VERIFYPEER => false,
					CURLOPT_SSL_VERIFYHOST => false
				]
			]
		);


		$array = Json_decode($respon->getBody()->getContents(), true);

		$result = $array['data'];

		echo json_encode($result);
	}


	public function test_cv()
	{

		// $in = $this->db->query('SELECT * FROM data_induk order by no_urut DESC limit 1')->result();
		// $no_urut = $in[0]->no_urut;
		$a = 1;
		$data['page_num'] = is_numeric($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
		// $data['test'] = $no_urut + $a;
		$data['kandidat'] = $this->m_data->datakandidatday()->result();
		$data['judul'] = 'Screening CV';
		$this->load->view("template/header", $data);
		$this->load->view("new_kandidat_psikotest", $data);
		$this->load->view("template/footer");
	}


	public function filter_departement($start, $end)
	{

		$in = $this->db->query('SELECT * FROM data_induk order by no_urut DESC limit 1')->result();
		$no_urut = $in[0]->no_urut;
		$a = 1;
		$data['page_num'] = is_numeric($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
		$data['test'] = $no_urut + $a;
		// echo $dept;
		// die;
		$data['kandidat'] = $this->m_data->datakandidatFilter($start, $end)->result();
		// var_dump($data['kandidat']);
		// die;
		$data['judul'] = 'Filter ' . $start . ' TO ' . $start;

		$this->load->view("template/header", $data);
		$this->load->view("new_kandidat_psikotest", $data);
		$this->load->view("template/footer");
	}












	public function set_interview_ps()
	{


		$id = $this->input->post("di_id");
		$data['lamaran'] = $this->input->post("id_lamaran");
		$data['posisi'] = $this->input->post("posisi");
		$data['di_no_ktp'] = $this->input->post("di_no_ktp");

		$data['nama'] = $this->input->post("nama");
		$data['pewawancara'] = $this->m_data->nama_pewawancara();
		$this->load->view("Template/header", $data);
		$this->load->view("set_pewawancara", $data);
		$this->load->view("Template/footer", $data);
	}
	public function set_interview_off()
	{


		$id = $this->input->post("di_id");
		$data['id_lamaran'] = $this->input->post("id_lamaran");
		$data['posisi'] = $this->input->post("posisi");
		$data['di_no_ktp'] = $this->input->post("di_no_ktp");
		$data['nama'] = $this->input->post("nama");
		$data['pewawancara'] = $this->m_data->nama_pewawancaraoff();
		$this->load->view("Template/header", $data);
		$this->load->view("set_pewawancaraoff", $data);
		$this->load->view("Template/footer", $data);
	}

	public function history()
	{
		$id = $_SESSION['id'];
		$data['history'] = $this->M_user->gethistory($id);
		$this->load->view('riwayatlamaran', $data);
	}
	public function set_interview()
	{


		$id = $this->input->post("di_id");
		$data['id_lamaran'] = $this->input->post("id_lamaran");
		$data['posisi'] = $this->input->post("posisi");
		$data['di_no_ktp'] = $this->input->post("di_no_ktp");
		// var_dump($data['di_no_ktp']);
		// die;

		// $_SESSION['ktp'] = $data['di_no_ktp'];
		// echo $_SESSION['ktp'];
		// die;
		// $ktp = $_SESSION['ktp'];

		$this->session->set_userdata('ktp', $data['di_no_ktp']);


		$no_ktp_se =  $_SESSION['ktp'];

		if ($no_ktp_se == null) {

			redirect("c_kandidat/test_cv");
		}


		// echo $no_ktp_se;
		// var_dump($_SESSION);
		// die;



		$data['departement'] = $this->input->post("departement");
		$data['nama'] = $this->input->post("nama");
		$data['induk'] = $this->db->query(" SELECT a.di_no_ktp
			  ,a.di_id
			  ,a.di_nama_lengkap
			  ,b.departement

		 FROM data_induk as a 
		 left join lamaran as b on a.id_user=b.id_user
		 where di_no_ktp =$no_ktp_se")->row();
		// $data['induk'] = $this->m_data->nama_pewawancara($no_ktp_se);
		// var_dump($data['induk']);
		// echo $data['posisi'];

		// die;
		$this->load->view("set_pewawancara", $data);
	}


	public function search()
	{
		$curl = curl_init();
		curl_setopt($curl, CURLOPT_URL, "http://hrd.tvip.co.id/rest_server/api/login/index");
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
		$result = curl_exec($curl);
		curl_close($curl);

		$data = json_decode($result, true);

		$data['data'];
		$posisi = $this->input->post('posisi');
		$start = $this->input->post('start');
		$end = $this->input->post('end');
		$data['kandidat'] = $this->m_data->get_product_keyword($posisi, $start, $end);
		$data['page_num'] = is_numeric($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
		$this->load->view('v_datakandidat', $data);
	}



























	public function datakandidat()
	{
		// $curl = curl_init();
		// curl_setopt($curl, CURLOPT_URL,"http://hrd.tvip.co.id/rest_server/api/login/index");
		// curl_setopt($curl, CURLOPT_RETURNTRANSFER,1);
		// $result = curl_exec($curl);
		// curl_close($curl);

		// $data = json_decode($result, true);

		// $data['data'];

		// 	$this->debug($data['data']);
		// exit;

		$in = $this->db->query('SELECT * FROM data_induk order by no_urut DESC limit 1')->result();
		$no_urut = $in[0]->no_urut;
		$a = 1;
		$data['test'] = $no_urut + $a;
		$data['kandidat'] = $this->m_data->datakandidat()->result();
		$data['log'] = $this->m_data->log();
		$data['page_num'] = is_numeric($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
		$this->load->view('v_datakandidat', $data);
	}


	public function testing_hrd()
	{




		$in = $this->db->query('SELECT * FROM data_induk order by no_urut DESC limit 1')->result();
		$no_urut = $in[0]->no_urut;
		$a = 1;
		$data['test'] = $no_urut + $a;
		$data['kandidat'] = $this->m_data->datakandidat()->result();
		$data['log'] = $this->m_data->log();
		$data['page_num'] = is_numeric($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
		$this->load->view('v_datakandidat', $data);
	}








	// public function test($di_no_ktp)
	// {

	// 	$this->load->view("v_detailcalonkandidat", $data);
	// }

	public function detail_karyawan_ditolak($di_no_ktp, $id_user)
	{

		$where = array('di_no_ktp' => $di_no_ktp);

		$data['data_induk'] = $this->m_data->edit_data($where, 'data_induk')->row();

		$data['data_keluarga'] = $this->m_data->edit_data($where, 'data_keluarga')->num_rows() > 0 ? $this->m_data->edit_data($where, 'data_keluarga')->row() : "0";
		$data['data_detail'] = $this->m_data->data_detail($di_no_ktp);
		// $data['data_detail'] = $this->m_data->edit_data($where, 'data_detail')->num_rows() > 0 ? $this->m_data->edit_data($where,'data_detail')->row_array() : "0";

		$data['data_keluarga_anak'] = $this->m_data->select_row_data('*', 'data_keluarga_anak', array('di_no_ktp' => $di_no_ktp))->result_array();
		$data['data_keluarga_saudara'] = $this->m_data->select_row_data('*', 'data_keluarga_saudara', array('di_no_ktp' => $di_no_ktp))->result_array();
		$data['data_keluarga_darurat'] = $this->m_data->edit_data($where, 'data_keluarga_darurat')->row_array();
		// $data['data_pendidikan'] = $this->m_data->edit_data($where,'data_pendidikan')->row() > 0 ?;
		// $data['data_pendidikan'] = $this->m_data->edit_data($where, 'data_pendidikan')->row_array()  > 0 ? $this->m_data->edit_data($where,'data_detail')->row_array() : "0";
		$data['data_pendidikan'] = $this->m_data->data_pendidikan($di_no_ktp);
		$data['data_pelatihan'] = $this->m_data->select_row_data('*', 'data_pelatihan', array('di_no_ktp' => $di_no_ktp))->result_array();
		$data['data_bahasa'] = $this->m_data->select_row_data('*', 'data_bahasa', array('di_no_ktp' => $di_no_ktp))->result_array();
		$data['data_pengalaman_kerja'] = $this->m_data->select_row_data('*', 'data_pengalaman_kerja', array('di_no_ktp' => $di_no_ktp))->result_array();
		$data['data_organisasi'] = $this->m_data->select_row_data('*', 'data_organisasi', array('di_no_ktp' => $di_no_ktp))->result_array();
		$brs_keahlian = $this->m_data->edit_data($where, 'data_keahlian')->num_rows();

		// 	$this->debug($data);
		// exit;
		if ($brs_keahlian == '0') {
			$data['data_keahlian'] = '0';
		} else {
			$data['data_keahlian'] = $this->m_data->edit_data($where, 'data_keahlian')->row();
		}

		$brs_hobi = $this->m_data->edit_data($where, 'data_hobi')->num_rows();
		if ($brs_hobi == '0') {
			$data['data_hobi'] = '0';
		} else {
			$data['data_hobi'] = $this->m_data->edit_data($where, 'data_hobi')->row();
		}

		$brs_minat = $this->m_data->edit_data($where, 'data_minat')->num_rows();
		if ($brs_minat == '0') {
			$data['data_minat'] = '0';
		} else {
			$data['data_minat'] = $this->m_data->edit_data($where, 'data_minat')->row();
		}





		$data['lamaran'] = $this->db->query(" SELECT * FROM lamaran where id_user ='$id_user' and  status = 1  order by id desc  limit 1 ")->row();
		$this->load->view("v_detailcalonkandidat", $data);
	}



	public function api_post()
	{



		$data = array(
			'nik_baru'        => 432443243,
			'nama_lengkap'        => "ss",
			'digit_ktp'               => 4343243,

		);

		// $insert = $this->db->insert('tbl_karyawan_induk', $data);
		// if ($insert) {
		// 	$this->response($data, REST_Controller::HTTP_OK);
		// } else {
		// 	$this->response(array('status' => 'fail', 502));
		// }
		// die;



	}







	public function detail_kandidat($id_user)
	{

		// $data['status'] = $status;




		//  var_dump($data['cv']);
		//  die;
		// echo $id_user;
		// die;
		//  $data['nilai_cv'] = $nilai->nilai_cv;
		//  $data['nilai_valid'] = $nilai->nilai_valid;
		$data['userData'] = $this->M_user->get_user_profile($id_user);
		// echo $id_lamaran;
		// die;

		$this->load->view("template/header", $data);
		$this->load->view("v_detailcalonkandidat", $data);
		$this->load->view("template/footer", $data);
	}







	public function detail_kandidat_ditolak($di_no_ktp, $id_user, $id_lamaran)
	{
		// $data['status'] = $status;


		//  var_dump($data['cv']);
		//  die;
		// echo $id_user;
		// die;
		//  $data['nilai_cv'] = $nilai->nilai_cv;
		//  $data['nilai_valid'] = $nilai->nilai_valid;
		$data['cv'] = $this->db->query("  SELECT * FROM lamaran  
	   WHERE id=$id_lamaran
	   ")->row_array();




		//  var_dump($data['cv']);
		//  die;
		//  $data['nilai_cv'] = $nilai->nilai_cv;
		//  $data['nilai_valid'] = $nilai->nilai_valid;
		$data['lamaran'] = $id_lamaran;
		// echo $id_lamaran;
		// die;
		$where = array('di_no_ktp' => $di_no_ktp);
		$where_id = array('id_user' => $id_user);

		$data['no_ktp'] = $di_no_ktp;

		$data['data_induk'] = $this->m_data->edit_data($where, 'data_induk')->row();

		// $data['lamaran'] = $this->m_data->edit_data($where_id, 'lamaran')->row();	
		// var_dump($data['lamaran']);
		// echo $id_user;
		// die;
		$data['data_keluarga'] = $this->m_data->edit_data($where_id, 'data_keluarga')->row();
		$data['data_detail'] = $this->db->query("SELECT * FROM  data_detail where id_user = $id_user")->row();
		// 	var_dump($data['data_detail']);
		// die;
		// $data['data_detail'] = $this->m_data->edit_data($where, 'data_detail')->num_rows() > 0 ? $this->m_data->edit_data($where,'data_detail')->row_array() : "0";
		$data['data_keluarga_anak'] = $this->m_data->select_row_data('*', 'data_keluarga_anak', array('id_user' => $id_user))->result_array();
		$data['data_keluarga_saudara'] = $this->m_data->select_row_data('*', 'data_keluarga_saudara', array('id_user' => $id_user))->result_array();
		$data['data_keluarga_darurat'] = $this->m_data->edit_data($where_id, 'data_keluarga_darurat')->row();
		$data['data_minat'] = $this->m_data->edit_data($where_id, 'data_minat')->row();
		$data['data_hobi'] = $this->m_data->edit_data($where_id, 'data_hobi')->row();

		// var_dump($data['data_minat']);
		// die;


		// $data['data_pendidikan'] = $this->m_data->edit_data($where,'data_pendidikan')->row() > 0 ?;
		// $data['data_pendidikan'] = $this->m_data->edit_data($where, 'data_pendidikan')->row_array()  > 0 ? $this->m_data->edit_data($where,'data_detail')->row_array() : "0";
		$data['data_pendidikan'] = $this->m_data->edit_data($where_id, 'data_pendidikan')->row();
		$data['data_pelatihan'] = $this->m_data->select_row_data('*', 'data_pelatihan', array('id_user' => $id_user))->result_array();
		$data['data_bahasa'] = $this->m_data->select_row_data('*', 'data_bahasa', array('id_user' => $id_user))->result_array();
		$data['data_pengalaman_kerja'] = $this->m_data->select_row_data('*', 'data_pengalaman_kerja', array('id_user' => $id_user))->result_array();
		$data['data_organisasi'] = $this->m_data->select_row_data('*', 'data_organisasi', array('id_user' => $id_user))->result_array();
		$data['data_keahlian'] = $this->m_data->select_row_data('*', 'data_keahlian', array('id_user' => $id_user))->row();



		$this->load->view("v_lamaran_ditolak_detail", $data);
	}






	public function detail_kandidat_edit($di_no_ktp, $id_user, $id_lamaran)
	{
		// $data['status'] = $status;

		// $id_no_ktp = $this->input->post("");
		// $id_user = "rr";
		$data['cv'] = $this->db->query("  SELECT * FROM lamaran  
										WHERE id=$id_lamaran
										")->row_array();




		//  var_dump($data['cv']);
		//  die;
		//  $data['nilai_cv'] = $nilai->nilai_cv;
		//  $data['nilai_valid'] = $nilai->nilai_valid;
		$data['lamaran'] = $id_lamaran;
		// echo $id_lamaran;
		// die;
		$where = array('di_no_ktp' => $di_no_ktp);
		$where_id = array('id_user' => $id_user);

		$data['no_ktp'] = $di_no_ktp;

		$data['data_induk'] = $this->m_data->edit_data($where, 'data_induk')->row();

		// $data['lamaran'] = $this->m_data->edit_data($where_id, 'lamaran')->row();	
		// var_dump($data['lamaran']);
		// echo $id_user;
		// die;
		$data['data_keluarga'] = $this->m_data->edit_data($where_id, 'data_keluarga')->row();
		$data['data_detail'] = $this->db->query("SELECT * FROM  data_detail where id_user = $id_user")->row();
		// 	var_dump($data['data_detail']);
		// die;
		// $data['data_detail'] = $this->m_data->edit_data($where, 'data_detail')->num_rows() > 0 ? $this->m_data->edit_data($where,'data_detail')->row_array() : "0";
		$data['data_keluarga_anak'] = $this->m_data->select_row_data('*', 'data_keluarga_anak', array('id_user' => $id_user))->result_array();
		$data['data_keluarga_saudara'] = $this->m_data->select_row_data('*', 'data_keluarga_saudara', array('id_user' => $id_user))->result_array();
		$data['data_keluarga_darurat'] = $this->m_data->edit_data($where_id, 'data_keluarga_darurat')->row();
		$data['data_minat'] = $this->m_data->edit_data($where_id, 'data_minat')->row();
		$data['data_hobi'] = $this->m_data->edit_data($where_id, 'data_hobi')->row();

		// var_dump($data['data_minat']);
		// die;


		// $data['data_pendidikan'] = $this->m_data->edit_data($where,'data_pendidikan')->row() > 0 ?;
		// $data['data_pendidikan'] = $this->m_data->edit_data($where, 'data_pendidikan')->row_array()  > 0 ? $this->m_data->edit_data($where,'data_detail')->row_array() : "0";
		$data['data_pendidikan'] = $this->m_data->edit_data($where_id, 'data_pendidikan')->row();
		$data['data_pelatihan'] = $this->m_data->select_row_data('*', 'data_pelatihan', array('id_user' => $id_user))->result_array();
		$data['data_bahasa'] = $this->m_data->select_row_data('*', 'data_bahasa', array('id_user' => $id_user))->result_array();
		$data['data_pengalaman_kerja'] = $this->m_data->select_row_data('*', 'data_pengalaman_kerja', array('id_user' => $id_user))->result_array();
		$data['data_organisasi'] = $this->m_data->select_row_data('*', 'data_organisasi', array('id_user' => $id_user))->result_array();
		$data['data_keahlian'] = $this->m_data->select_row_data('*', 'data_keahlian', array('id_user' => $id_user))->row();

		$this->load->view("v_detailcalonkandidat", $data);
	}

	// ------------------ DATA INDUK ------------------//

	public function update_calon_kandidat()
	{
		$di_id = $this->input->post('di_id');
		$input['di_nama_lengkap'] = $this->input->post('di_nama_lengkap');
		$input['di_no_ktp'] = $this->input->post('di_no_ktp');
		$input['di_no_npwp'] = $this->input->post('di_no_npwp');
		$input['di_no_bpjstk'] = $this->input->post('di_no_bpjstk');
		$input['di_no_bpjskes'] = $this->input->post('di_no_bpjskes');
		$input['di_no_bpjs_suami_istri'] = $this->input->post('di_no_bpjs_suami_istri');
		$input['di_no_bpjs_anak_pertama'] = $this->input->post('di_no_bpjs_anak_pertama');
		$input['di_no_bpjs_anak_kedua'] = $this->input->post('di_no_bpjs_anak_kedua');
		$input['di_no_bpjs_anak_ketiga'] = $this->input->post('di_no_bpjs_anak_ketiga');


		$where = array('di_id' => $di_id);
		$ubah = $this->m_data->update_biodata('data_induk', $input, $where);
	}

	// public function update_status_rekomendasi(){
	// 	$di_id = $this->input->post('di_id');
	// 	$input['di_no_ktp'] = $this->input->post('di_no_ktp');
	// 	$input['di_status_rekomendasi'] = '1';

	// 	$where = array('di_id'=>$di_id);
	// 	$ubah = $this->m_data->update_biodata('data_induk', $input, $where);
	// 	$this->session->set_flashdata('massage', '<div class="alert alert-info" style="width:1250px;"> 
	// 		<h4><strong> Success !</strong> Data berhasil dikirim.</h4> </div>');
	// 	redirect('c_kandidat/datakandidat');
	// }

	public function update_status_calon_kandidat()
	{


		$cv = $this->input->post('nilaicv');
		$valid =  $this->input->post('nilaivalid');
		$id = $this->input->post('id');
		$nilai = ($cv + $valid) / 2;

		if ($nilai > 80) {

			$status = 3;


			$data = array(
				'status_lamaran' => $status,
				'nilai_cv' => $cv,
				'nilai_validasi' => $valid
			);


			$this->db->where('id', $id);
			$this->db->update('lamaran', $data);
		} else {
			$status = 1;

			$data = array(
				'status_lamaran' => $status,
				'nilai_cv' => $cv,
				'nilai_validasi' => $valid,
			);

			$this->db->where('id', $id);
			$this->db->update('lamaran', $data);
			$this->sendEmailgagal('suryanasaputra185@gmail.com');
		}




		$this->session->set_flashdata('massage', '<div class="alert alert-success" role="alert">
   Data berhasil ditambahkan
</div>
      ');
		redirect('c_kandidat/test_cv');
	}

	public function downloadktp($id)
	{
		$fileinfo = $this->m_data->downloadktp($id);
		$file = '../id/upload/biodata_pelamar/data_induk/foto_ktp/' . $fileinfo['di_foto_ktp'];
		force_download($file, NULL);
	}


	//http://job.tvip.co.id/id/upload/biodata_pelamar/data_induk/foto_kk/

	public function downloadkk($id)
	{
		$fileinfo = $this->m_data->downloadkk($id);
		// var_dump($fileinfo);
		$file = '../id/upload/biodata_pelamar/data_induk/foto_kk/' . $fileinfo['di_foto_kk'];
		force_download($file, NULL);
	}

	public function downloadcv($id)
	{
		$fileinfo = $this->m_data->downloadcv($id);
		// var_dump(	$fileinfo);
		// die;	
		$file = '../recc/uploads/resume/' . $fileinfo['resume'];
		// echo $file;
		// die;
		force_download($file, NULL);
	}

	public function downloadnpwp($id)
	{
		$fileinfo = $this->m_data->downloadnpwp($id);
		$file = '../id/upload/biodata_pelamar/data_induk/foto_npwp/' . $fileinfo['di_foto_npwp'];
		force_download($file, NULL);
	}

	public function downloadbpjstk($id)
	{
		$fileinfo = $this->m_data->downloadbpjstk($id);
		$file = '../id/upload/biodata_pelamar/data_induk/foto_bpjstk/' . $fileinfo['di_foto_bpjstk'];
		force_download($file, NULL);
	}

	public function downloadbpjskes($id)
	{
		$fileinfo = $this->m_data->downloadbpjskes($id);
		$file = '../id/upload/biodata_pelamar/data_induk/foto_bpjskes/' . $fileinfo['di_foto_bpjskes'];
		force_download($file, NULL);
	}

	public function downloadbpjs_suami_istri($id)
	{

		$fileinfo = $this->m_data->downloadbpjs_suami_istri($id);
		$file = '../id/upload/biodata_pelamar/data_induk/foto_bpjs_suami_istri/' . $fileinfo['di_foto_bpjs_suami_istri'];
		force_download($file, NULL);
	}

	public function downloadbpjs_anak_pertama($id)
	{

		$fileinfo = $this->m_data->downloadbpjs_anak_pertama($id);
		var_dump($fileinfo);

		$file = '../id/upload/biodata_pelamar/data_induk/foto_bpjs_anak_pertama/' . $fileinfo['di_foto_bpjs_anak_pertama'];
		force_download($file, NULL);
	}

	public function downloadbpjs_anak_kedua($id)
	{

		$fileinfo = $this->m_data->downloadbpjs_anak_kedua($id);
		$file = '../id/upload/biodata_pelamar/data_induk/foto_bpjs_anak_kedua/' . $fileinfo['di_foto_bpjs_anak_kedua'];
		force_download($file, NULL);
	}

	public function downloadbpjs_anak_ketiga($id)
	{

		$fileinfo = $this->m_data->downloadbpjs_anak_ketiga($id);
		$file = '../id/upload/biodata_pelamar/data_induk/foto_bpjs_anak_ketiga/' . $fileinfo['di_foto_bpjs_anak_ketiga'];
		force_download($file, NULL);
	}


	public function downloadsim_c($id)
	{

		$fileinfo = $this->m_data->downloadsim_c($id);
		$file = '../id/upload/biodata_pelamar/data_induk/foto_sim_c/' . $fileinfo['di_foto_sim_c'];
		force_download($file, NULL);
	}

	public function downloadsim_a($id)
	{

		$fileinfo = $this->m_data->downloadsim_a($id);
		$file = '../id/upload/biodata_pelamar/data_induk/foto_sim_a/' . $fileinfo['di_foto_sim_a'];
		force_download($file, NULL);
	}

	public function downloadsim_b($id)
	{

		$fileinfo = $this->m_data->downloadsim_b($id);
		$file = '../id/upload/biodata_pelamar/data_induk/foto_sim_b/' . $fileinfo['di_foto_sim_b'];
		force_download($file, NULL);
	}

	public function downloadsim_b1($id)
	{

		$fileinfo = $this->m_data->downloadsim_b1($id);
		$file = '../id/upload/biodata_pelamar/data_induk/foto_sim_b1/' . $fileinfo['di_foto_sim_b1'];
		force_download($file, NULL);
	}

	public function downloadsim_b1_umum($id)
	{

		$fileinfo = $this->m_data->downloadnpwp($id);
		$file = '../id/upload/biodata_pelamar/data_induk/foto_sim_b1_umum/' . $fileinfo['di_foto_sim_b1_umum'];
		force_download($file, NULL);
	}

	// ------------------ DATA DETAIL ------------------//

	public function update_calon_kandidat2()
	{
		$dd_id = $this->input->post('dd_id');
		$input['di_no_ktp'] = $this->input->post('di_no_ktp');
		$input['dd_tanggal_lahir'] = $this->input->post('dd_tanggal_lahir');
		$input['dd_tempat_lahir'] = $this->input->post('dd_tempat_lahir');
		$input['dd_jenis_kelamin'] = $this->input->post('dd_jenis_kelamin');
		$input['dd_status_pernikahan'] = $this->input->post('dd_status_pernikahan');
		$input['dd_gol_darah'] = $this->input->post('dd_gol_darah');
		$input['dd_agama'] = $this->input->post('dd_agama');
		$input['dd_tinggi_badan'] = $this->input->post('dd_tinggi_badan');
		$input['dd_berat_badan'] = $this->input->post('dd_berat_badan');
		$input['dd_kewarganegaraan'] = $this->input->post('dd_kewarganegaraan');
		$input['dd_alamat_ktp'] = $this->input->post('dd_alamat_ktp');
		$input['dd_no_telp'] = $this->input->post('dd_no_telp');
		$input['dd_email'] = $this->input->post('dd_email');
		$input['dd_alamat_domisili'] = $this->input->post('dd_alamat_domisili');

		$where = array('dd_id' => $dd_id);
		$ubah = $this->m_data->update_biodata('data_detail', $input, $where);
	}

	// ------------------ DATA KELUARGA ------------------//

	public function update_calon_kandidat3()
	{
		$dk_id = $this->input->post('dk_id');
		$input['di_no_ktp'] = $this->input->post('di_no_ktp');
		$input['dk_nama_lengkap_keluarga'] = $this->input->post('dk_nama_lengkap_keluarga');
		$input['dk_no_ktp_keluarga'] = $this->input->post('dk_no_ktp_keluarga');
		$input['dk_tanggal_lahir_keluarga'] = $this->input->post('dk_tanggal_lahir_keluarga');
		$input['dk_tempat_lahir_keluarga'] = $this->input->post('dk_tempat_lahir_keluarga');
		$input['dk_gol_darah_keluarga'] = $this->input->post('dk_gol_darah_keluarga');
		$input['dk_agama_keluarga'] = $this->input->post('dk_agama_keluarga');
		$input['dk_kewarganegaraan_keluarga'] = $this->input->post('dk_kewarganegaraan_keluarga');

		$where = array('dk_id' => $dk_id);
		$ubah = $this->m_data->update_biodata('data_keluarga', $input, $where);

		$dka_id = $this->input->post('dka_id');
		$di_no_ktp = $this->input->post('di_no_ktp');
		$dka_urutan_anak = $this->input->post('dka_urutan_anak');
		$dka_nama_anak = $this->input->post('dka_nama_anak');
		$dka_no_ktp_anak = $this->input->post('dka_no_ktp_anak');
		$dka_tanggal_lahir_anak = $this->input->post('dka_tanggal_lahir_anak');
		$dka_tempat_lahir_anak = $this->input->post('dka_tempat_lahir_anak');
		$dka_gol_darah_anak = $this->input->post('dka_gol_darah_anak');
		$dka_agama_anak = $this->input->post('dka_agama_anak');
		$dka_pendidikan_anak = $this->input->post('dka_pendidikan_anak');

		for ($i = 0; $i < count($dka_urutan_anak); $i++) {
			$input2['di_no_ktp'] = $di_no_ktp;
			$input2['dka_urutan_anak'] = $dka_urutan_anak[$i];
			$input2['dka_nama_anak'] = $dka_nama_anak[$i];
			$input2['dka_no_ktp_anak'] = $dka_no_ktp_anak[$i];
			$input2['dka_tanggal_lahir_anak'] = $dka_tanggal_lahir_anak[$i];
			$input2['dka_tempat_lahir_anak'] = $dka_tempat_lahir_anak[$i];
			$input2['dka_gol_darah_anak'] = $dka_gol_darah_anak[$i];
			$input2['dka_agama_anak'] = $dka_agama_anak[$i];
			$input2['dka_pendidikan_anak'] = $dka_pendidikan_anak[$i];

			$where = array('dka_id' => $dka_id);
			$simpan2 = $this->m_data->insert_data('data_keluarga_anak', $input2);
			$ubah2 = $this->m_data->update_biodata('data_keluarga_anak', $input2, $where);
		}

		$dks_id = $this->input->post('dks_id');
		$di_no_ktp = $this->input->post('di_no_ktp');
		$dks_urutan_saudara = $this->input->post('dks_urutan_saudara');
		$dks_nama_saudara = $this->input->post('dks_nama_saudara');
		$dks_tanggal_lahir_saudara = $this->input->post('dks_tanggal_lahir_saudara');
		$dks_jenis_kelamin_saudara = $this->input->post('dks_jenis_kelamin_saudara');
		$dks_pekerjaan_saudara = $this->input->post('dks_pekerjaan_saudara');
		$dks_pendidikan_saudara = $this->input->post('dks_pendidikan_saudara');

		for ($i = 0; $i < count($dks_urutan_saudara); $i++) {
			$input3['di_no_ktp'] = $di_no_ktp;
			$input3['dks_urutan_saudara'] = $dks_urutan_saudara[$i];
			$input3['dks_nama_saudara'] = $dks_nama_saudara[$i];
			$input3['dks_tanggal_lahir_saudara'] = $dks_tanggal_lahir_saudara[$i];
			$input3['dks_jenis_kelamin_saudara'] = $dks_jenis_kelamin_saudara[$i];
			$input3['dks_pekerjaan_saudara'] = $dks_pekerjaan_saudara[$i];
			$input3['dks_pendidikan_saudara'] = $dks_pendidikan_saudara[$i];

			$where = array('dks_id' => $dks_id);
			$simpan3 = $this->m_data->insert_data('data_keluarga_anak', $input3);
			$ubah3 = $this->m_data->update_biodata('data_keluarga_saudara', $input3, $where);
		}

		$dkd_id = $this->input->post('dkd_id');
		$input3['di_no_ktp'] = $this->input->post('di_no_ktp');
		$input3['dkd_nama_kontak_darurat'] = $this->input->post('dkd_nama_kontak_darurat');
		$input3['dkd_nohp_kontak_darurat'] = $this->input->post('dkd_nohp_kontak_darurat');
		$input3['dkd_alamat_kontak_darurat'] = $this->input->post('dkd_alamat_kontak_darurat');

		$where = array('dkd_id' => $dkd_id);
		$ubah3 = $this->m_data->update_biodata('data_keluarga_darurat', $input3, $where);
	}

	// ------------------ DATA PENDIDIKAN ------------------//

	public function update_calon_kandidat4()
	{
		$dp_id = $this->input->post('dp_id');
		$input['di_no_ktp'] = $this->input->post('di_no_ktp');
		$input['di_nama_lengkap'] = $this->input->post('di_nama_lengkap');
		$input['dp_status_sd'] = $this->input->post('dp_status_sd');
		$input['dp_nama_sd'] = $this->input->post('dp_nama_sd');
		$input['dp_tahun_sd'] = $this->input->post('dp_tahun_sd');
		$input['dp_keterangan_sd'] = $this->input->post('dp_keterangan_sd');
		$input['dp_nilai_sd'] = $this->input->post('dp_nilai_sd');
		$input['dp_status_smp'] = $this->input->post('dp_status_smp');
		$input['dp_nama_smp'] = $this->input->post('dp_nama_smp');
		$input['dp_tahun_smp'] = $this->input->post('dp_tahun_smp');
		$input['dp_keterangan_smp'] = $this->input->post('dp_keterangan_smp');
		$input['dp_nilai_smp'] = $this->input->post('dp_nilai_smp');
		$input['dp_status_sma'] = $this->input->post('dp_status_sma');
		$input['dp_nama_sma'] = $this->input->post('dp_nama_sma');
		$input['dp_penjurusan_sma'] = $this->input->post('dp_penjurusan_sma');
		$input['dp_tahun_sma'] = $this->input->post('dp_tahun_sma');
		$input['dp_keterangan_sma'] = $this->input->post('dp_keterangan_sma');
		$input['dp_nilai_sma'] = $this->input->post('dp_nilai_sma');
		$input['dp_no_ijazah_sma'] = $this->input->post('dp_no_ijazah_sma');
		$input['dp_nama_st'] = $this->input->post('dp_nama_st');
		$input['dp_jurusan_st'] = $this->input->post('dp_jurusan_st');
		$input['dp_tahun_st'] = $this->input->post('dp_tahun_st');
		$input['dp_ket_st'] = $this->input->post('dp_ket_st');
		$input['dp_ipk_st'] = $this->input->post('dp_ipk_st');
		$input['dp_tingkat_st'] = $this->input->post('dp_tingkat_st');
		$input['dp_no_ijazah_st'] = $this->input->post('dp_no_ijazah_st');
		$input['dp_nama_s1'] = $this->input->post('dp_nama_s1');
		$input['dp_jurusan_s1'] = $this->input->post('dp_jurusan_s1');
		$input['dp_tahun_s1'] = $this->input->post('dp_tahun_s1');
		$input['dp_ket_s1'] = $this->input->post('dp_ket_s1');
		$input['dp_ipk_s1'] = $this->input->post('dp_ipk_s1');
		$input['dp_no_ijazah_s1'] = $this->input->post('dp_no_ijazah_s1');
		$input['dp_nama_s2'] = $this->input->post('dp_nama_s2');
		$input['dp_jurusan_s2'] = $this->input->post('dp_jurusan_s2');
		$input['dp_tahun_s2'] = $this->input->post('dp_tahun_s2');
		$input['dp_ket_s2'] = $this->input->post('dp_ket_s2');
		$input['dp_ipk_s2'] = $this->input->post('dp_ipk_s2');
		$input['dp_no_ijazah_s2'] = $this->input->post('dp_no_ijazah_s2');
		$input['dp_nama_s3'] = $this->input->post('dp_nama_s3');
		$input['dp_jurusan_s3'] = $this->input->post('dp_jurusan_s3');
		$input['dp_tahun_s3'] = $this->input->post('dp_tahun_s3');
		$input['dp_ket_s3'] = $this->input->post('dp_ket_s3');
		$input['dp_ipk_s3'] = $this->input->post('dp_ipk_s3');
		$input['dp_no_ijazah_s3'] = $this->input->post('dp_no_ijazah_s3');

		$where = array('dp_id' => $dp_id);
		$ubah = $this->m_data->update_biodata('data_pendidikan', $input, $where);
	}

	public function downloadijazah_sma($id)
	{

		$fileinfo = $this->m_data->downloadijazah_sma($id);
		$file = '../id/upload/biodata_pelamar/data_pendidikan/ijazah_sma/' . $fileinfo['dp_foto_ijazah_sma'];
		force_download($file, NULL);
	}

	public function downloadijazah_diploma($id)
	{

		$fileinfo = $this->m_data->downloadijazah_diploma($id);
		$file = '../id/upload/biodata_pelamar/data_pendidikan/ijazah_diploma/' . $fileinfo['dp_foto_ijazah_st'];
		force_download($file, NULL);
	}

	public function downloadijazah_strata1($id)
	{

		$fileinfo = $this->m_data->downloadijazah_strata1($id);
		$file = '../id/upload/biodata_pelamar/data_pendidikan/ijazah_strata1/' . $fileinfo['dp_foto_ijazah_s1'];
		force_download($file, NULL);
	}

	public function downloadijazah_strata2($id)
	{

		$fileinfo = $this->m_data->downloadijazah_strata2($id);
		$file = '../id/upload/biodata_pelamar/data_pendidikan/ijazah_strata2/' . $fileinfo['dp_foto_ijazah_s2'];
		force_download($file, NULL);
	}

	public function downloadijazah_strata3($id)
	{

		$fileinfo = $this->m_data->downloadijazah_strata2($id);
		$file = '../id/upload/biodata_pelamar/data_pendidikan/ijazah_strata3/' . $fileinfo['dp_foto_ijazah_s3'];
		force_download($file, NULL);
	}

	// ------------------ DATA PELATIHAN ------------------//

	public function update_calon_kandidat5()
	{
		$dpl_id = $this->input->post('dpl_id');
		$input['di_no_ktp'] = $this->input->post('di_no_ktp');
		$input['dpl_nama_pelatihan'] = $this->input->post('dpl_nama_pelatihan');
		$input['dpl_judul_pelatihan'] = $this->input->post('dpl_judul_pelatihan');
		$input['dpl_tahun_pelatihan'] = $this->input->post('dpl_tahun_pelatihan');
		$input['dpl_tempat_pelatihan'] = $this->input->post('dpl_tempat_pelatihan');
		$input['dpl_ket_pelatihan'] = $this->input->post('dpl_ket_pelatihan');

		$where = array('dpl_id' => $dpl_id);
		$ubah = $this->m_data->update_biodata('data_pelatihan', $input, $where);
	}

	public function update_calon_kandidat6()
	{
		$db_id = $this->input->post('db_id');
		$input['di_no_ktp'] = $this->input->post('di_no_ktp');
		$input['db_nama_bahasa'] = $this->input->post('db_nama_bahasa');
		$input['db_lisan'] = $this->input->post('db_lisan');
		$input['db_menulis'] = $this->input->post('db_menulis');
		$input['db_membaca'] = $this->input->post('db_membaca');

		$where = array('db_id' => $db_id);
		$ubah = $this->m_data->update_biodata('data_bahasa', $input, $where);
	}

	// ------------------ DATA KEAHLIAN ------------------//

	public function update_calon_kandidat7()
	{
		$dkn_id = $this->input->post('dkn_id');
		$input['di_no_ktp'] = $this->input->post('di_no_ktp');
		$input['dkn_kelebihan'] = $this->input->post('dkn_kelebihan');
		$input['dkn_kekurangan'] = $this->input->post('dkn_kekurangan');

		$where = array('dkn_id' => $dkn_id);
		$ubah = $this->m_data->update_biodata('data_keahlian', $input, $where);
	}

	// ------------------ DATA HOBI ------------------//

	public function update_calon_kandidat8()
	{
		$dh_id = $this->input->post('dh_id');
		$input['di_no_ktp'] = $this->input->post('di_no_ktp');
		$input['dh_ket_hobi_1'] = $this->input->post('dh_ket_hobi_1');
		$input['dh_ket_hobi_2'] = $this->input->post('dh_ket_hobi_2');
		$input['dh_ket_hobi_3'] = $this->input->post('dh_ket_hobi_3');

		$where = array('dh_id' => $dh_id);
		$ubah = $this->m_data->update_biodata('data_hobi', $input, $where);
	}

	// ------------------ DATA PENGALAMAN KERJA ------------------//

	public function update_calon_kandidat9()
	{
		$dpk_id = $this->input->post('dpk_id');
		$input['di_nama_lengkap'] = $this->input->post('di_nama_lengkap');
		$input['dpk_nama_perusahaan'] = $this->input->post('dpk_nama_perusahaan');
		$input['dpk_jabatan_awal'] = $this->input->post('dpk_jabatan_awal');
		$input['dpk_tanggal_mulai_awal'] = $this->input->post('dpk_tanggal_mulai_awal');
		$input['dpk_tanggal_selesai_awal'] = $this->input->post('dpk_tanggal_selesai_awal');
		$input['dpk_tugas_tanggung_jawab_awal'] = $this->input->post('dpk_tugas_tanggung_jawab_awal');
		$input['dpk_jabatan_akhir'] = $this->input->post('dpk_jabatan_akhir');
		$input['dpk_tanggal_mulai_akhir'] = $this->input->post('dpk_tanggal_mulai_akhir');
		$input['dpk_tanggal_selesai_akhir'] = $this->input->post('dpk_tanggal_selesai_akhir');
		$input['dpk_tugas_tanggung_jawab_akhir'] = $this->input->post('dpk_tugas_tanggung_jawab_akhir');
		$input['dpk_tahun_keluar'] = $this->input->post('dpk_tahun_keluar');
		$input['dpk_alasan_keluar'] = $this->input->post('dpk_alasan_keluar');
		$input['dpk_gaji_terakhir'] = $this->input->post('dpk_gaji_terakhir');
		$input['dpk_telp_perusahaan'] = $this->input->post('dpk_telp_perusahaan');
		$input['dpk_nama_atasan'] = $this->input->post('dpk_nama_atasan');

		$where = array('dpk_id' => $dpk_id);
		$ubah = $this->m_data->update_biodata('data_pengalaman_kerja', $input, $where);
	}

	public function downloadpaklaring($id)
	{

		$fileinfo = $this->m_data->downloadpaklaring($id);
		$file = '../id/upload/biodata_pelamar/data_pengalaman_kerja/paklaring/' . $fileinfo['dpk_paklaring'];
		force_download($file, NULL);
	}

	// ------------------ DATA ORGANISASI ------------------//

	public function update_calon_kandidat10()
	{
		$do_id = $this->input->post('do_id');
		$input['do_nama_organisasi'] = $this->input->post('do_nama_organisasi');
		$input['do_jabatan_awal_organisasi'] = $this->input->post('do_jabatan_awal_organisasi');
		$input['do_jabatan_akhir_organisasi'] = $this->input->post('do_jabatan_akhir_organisasi');
		$input['do_tahun_masuk_organisasi'] = $this->input->post('do_tahun_masuk_organisasi');
		$input['do_tahun_keluar_organisasi'] = $this->input->post('do_tahun_keluar_organisasi');
		$input['do_deskripsi_organisasi'] = $this->input->post('do_deskripsi_organisasi');

		$where = array('do_id' => $do_id);
		$ubah = $this->m_data->update_biodata('data_organisasi', $input, $where);
	}

	public function update_calon_kandidat11()
	{
		$dm_id = $this->input->post('dm_id');
		$input['di_no_ktp'] = $this->input->post('di_no_ktp');
		$input['dm_minat_1'] = $this->input->post('dm_minat_1');
		$input['dm_minat_2'] = $this->input->post('dm_minat_2');
		$input['dm_minat_3'] = $this->input->post('dm_minat_3');

		$where = array('dm_id' => $dm_id);
		$ubah = $this->m_data->update_biodata('data_minat', $input, $where);
	}

	public function cetak_biodata()
	{

		$input = array(
			'di_no_ktp' => $this->input->post('di_no_ktp'),
			'page_num' => $this->input->post('page_num')
		);

		// $data['cetakbiodata'] = $this->m_data->formbiodata()->result();

		$where = array('di_no_ktp' => $input['di_no_ktp']);
		$where_id = array('di_no_ktp' => $input['di_no_ktp']);

		$data['input'] = $input;
		$data['data_induk'] = $this->m_data->edit_data($where, 'data_induk')->row();


		// echo  $data['data_induk']->id_user;
		// die;


		$where_id = array('id_user' => $data['data_induk']->id_user);


		$data['data_detail'] = $this->m_data->edit_data($where_id, 'data_detail')->row();
		// $data['data_keluarga'] = $this->m_data->edit_data($where,'data_keluarga')->row();
		$data['data_keluarga'] = $this->m_data->edit_data($where_id, 'data_keluarga')->num_rows() > 0 ? $this->m_data->edit_data($where_id, 'data_keluarga')->row() : "0";
		$data['data_keluarga_anak'] = $this->m_data->select_row_data('*', 'data_keluarga_anak', $data['data_induk']->id_user)->result_array();
		$data['data_keluarga_saudara'] = $this->m_data->select_row_data('*', 'data_keluarga_saudara', array('id_user' => $data['data_induk']->id_user))->result_array();
		$data['data_keluarga_darurat'] = $this->m_data->edit_data($where_id, 'data_keluarga_darurat')->row();
		$data['data_pendidikan'] = $this->m_data->edit_data($where_id, 'data_pendidikan')->row_array();
		$data['data_pelatihan'] = $this->m_data->select_row_data('*', 'data_pelatihan', array('id_user' => $data['data_induk']->id_user))->result_array();
		$data['data_bahasa'] = $this->m_data->select_row_data('*', 'data_bahasa', array('id_user' => $data['data_induk']->id_user))->result_array();
		$data['data_pengalaman_kerja'] = $this->m_data->select_row_data('*', 'data_pengalaman_kerja', array('id_user' => $data['data_induk']->id_user))->result_array();
		$data['data_organisasi'] = $this->m_data->select_row_data('*', 'data_organisasi', array('id_user' => $data['data_induk']->id_user))->result_array();
		$data['data_keahlian'] =  $this->m_data->edit_data($where, 'data_keahlian')->num_rows() > 0 ? $this->m_data->edit_data($where_id, 'data_keahlian')->row() : "0";
		$data['data_hobi'] = $this->m_data->edit_data($where_id, 'data_hobi')->num_rows() > 0 ? $this->m_data->edit_data($where_id, 'data_hobi')->row() : "0";
		$data['data_minat'] = $this->m_data->edit_data($where_id, 'data_minat')->num_rows() > 0 ? $this->m_data->edit_data($where_id, 'data_minat')->row() : "0";
		// $this->debug($data);
		// exit;
		$this->load->view('v_cetak_biodata', $data);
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

	public function daftarlogin()
	{
		$data['daftarlogin'] = $this->m_data->datadaftarlogin()->result();
		$this->load->view('v_datadaftarlogin', $data);
	}







	public function sendEmail($token, $email)
	{
		$data = array(
			'token' => $token,
			'email' => $email
		);

		$this->load->library('email');

		// Konfigurasi SMTP
		$config['protocol'] = 'smtp';
		$config['smtp_host'] = 'smtp.gmail.com'; // SMTP server Gmail
		$config['smtp_port'] = 465; // Port untuk Gmail (gunakan 587 jika menggunakan TLS)
		$config['smtp_user'] = 'suryana.saputra2002@gmail.com'; // Ganti dengan email pribadi
		$config['smtp_pass'] = 'dype rixz emwd zguw'; // Ganti dengan password email pribadi atau aplikasi password (jika menggunakan 2FA)
		$config['mailtype'] = 'html'; // Kirim dalam format HTML
		$config['charset'] = 'utf-8'; // Set charset
		$config['smtp_crypto'] = 'ssl'; // Gunakan SSL untuk koneksi lebih aman
		$config['wordwrap'] = TRUE; // Membungkus kata jika panjang
		$config['newline'] = "\r\n"; // Menggunakan line break baru

		// Load konfigurasi email
		$this->email->initialize($config);

		$this->email->from('no-reply@gmail.com', 'PT Teknologi Informatika Solusindo'); // Ganti dengan email pribadi dan nama pengirim
		$this->email->to($email); // Tujuan email
		$this->email->subject('No-Reply - Aktivasi Akun'); // Subjek email

		// Isi email dengan HTML yang lebih baik
		$message = '
			<!DOCTYPE html>
			<html lang="en">
			<head>
				<meta charset="UTF-8">
				<meta http-equiv="X-UA-Compatible" content="IE=edge">
				<meta name="viewport" content="width=device-width, initial-scale=1.0">
				<title>Undangan Psikotest</title>
				<style>
					body {
						font-family: Arial, sans-serif;
						background-color: #f4f7fc;
						margin: 0;
						padding: 0;
						color: #333;
					}
					.email-container {
						background-color: #ffffff;
						border-radius: 8px;
						box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
						max-width: 600px;
						margin: 30px auto;
						padding: 20px;
					}
					.header {
						text-align: center;
						margin-bottom: 20px;
					}
					.header h3 {
						font-size: 24px;
						color: #007bff;
					}
					.token {
						font-size: 22px;
						font-weight: bold;
						color: #333;
						background-color: #f0f8ff;
						padding: 12px;
						border-radius: 6px;
						display: inline-block;
						margin-top: 20px;
					}
					.warning {
						font-size: 14px;
						color: #666;
						margin-top: 10px;
					}
					.psychotest-link {
						display: inline-block;
						background-color: #007bff;
						color: #ffffff;
						padding: 12px 20px;
						text-decoration: none;
						border-radius: 5px;
						font-weight: bold;
						margin-top: 20px;
					}
					.psychotest-link:hover {
						background-color: #0056b3;
					}
					.footer {
						font-size: 12px;
						text-align: center;
						color: #aaa;
						margin-top: 30px;
					}
				</style>
			</head>
			<body>
				<div class="email-container">
					<div class="header">
						<h3>Undangan Psikotest</h3>
					</div>
					<div class="content">
						<p>Halo,</p>
						<p>Selamat Anda Telah lulus , dan Anda telah diundang untuk mengikuti psikotest sebagai bagian dari proses seleksi. Silakan gunakan token berikut untuk mengakses psikotest Anda.</p>
						<div class="token">' . $token . '</div>
						<p class="warning">Harap jaga kerahasiaan token ini dan jangan membagikannya dengan pihak lain.</p>
						<a href="' . base_url() . 'psikotest/akses/' . urlencode($email) . '" class="psychotest-link">Mulai Psikotest</a>
					</div>
					<div class="footer">
						<p>Jika Anda merasa tidak mengajukan diri untuk mengikuti psikotest ini, abaikan email ini.</p>
					</div>
				</div>
			</body>
			</html>';


		$this->email->message($message);

		// Kirim email
		$send = $this->email->send();


		// Cek apakah email berhasil dikirim
		if ($send) {
			echo "Email aktivasi telah dikirim ke " . $email;
		} else {
			echo "Gagal mengirim email. Coba lagi.";
		}
		// die;
	}
	public function sendEmailgagal($email)
	{
		$data = array(
			'token' => $token,
			'email' => $email
		);

		$this->load->library('email');

		// Konfigurasi SMTP
		$config['protocol'] = 'smtp';
		$config['smtp_host'] = 'smtp.gmail.com'; // SMTP server Gmail
		$config['smtp_port'] = 465; // Port untuk Gmail (gunakan 587 jika menggunakan TLS)
		$config['smtp_user'] = 'suryana.saputra2002@gmail.com'; // Ganti dengan email pribadi
		$config['smtp_pass'] = 'dype rixz emwd zguw'; // Ganti dengan password email pribadi atau aplikasi password (jika menggunakan 2FA)
		$config['mailtype'] = 'html'; // Kirim dalam format HTML
		$config['charset'] = 'utf-8'; // Set charset
		$config['smtp_crypto'] = 'ssl'; // Gunakan SSL untuk koneksi lebih aman
		$config['wordwrap'] = TRUE; // Membungkus kata jika panjang
		$config['newline'] = "\r\n"; // Menggunakan line break baru

		// Load konfigurasi email
		$this->email->initialize($config);

		$this->email->from('no-reply@gmail.com', 'PT Teknologi Informatika Solusindo'); // Ganti dengan email pribadi dan nama pengirim
		$this->email->to($email); // Tujuan email
		$this->email->subject('No-Reply - Aktivasi Akun'); // Subjek email

		// Isi email dengan HTML yang lebih baik
		$message = '
			<!DOCTYPE html>
			<html lang="en">
			<head>
				<meta charset="UTF-8">
				<meta http-equiv="X-UA-Compatible" content="IE=edge">
				<meta name="viewport" content="width=device-width, initial-scale=1.0">
				<title>Informasi Hasil Administrasi</title>
				<style>
					body {
						font-family: Arial, sans-serif;
						background-color: #f4f7fc;
						margin: 0;
						padding: 0;
						color: #333;
					}
					.email-container {
						background-color: #ffffff;
						border-radius: 8px;
						box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
						max-width: 600px;
						margin: 30px auto;
						padding: 20px;
					}
					.header {
						text-align: center;
						margin-bottom: 20px;
					}
					.header h3 {
						font-size: 24px;
						color: #d9534f;
					}
					.content p {
						font-size: 16px;
						color: #333;
					}
					.footer {
						font-size: 12px;
						text-align: center;
						color: #aaa;
						margin-top: 30px;
					}
				</style>
			</head>
			<body>
				<div class="email-container">
					<div class="header">
						<h3>Hasil Tahap Administrasi</h3>
					</div>
					<div class="content">
						<p>Halo,</p>
						<p>Terima kasih telah mengikuti proses seleksi administrasi. Kami menyesal memberitahukan bahwa Anda tidak lolos pada tahap administrasi kali ini.</p>
						<p>Kami menghargai waktu dan usaha yang telah Anda investasikan dalam proses ini, dan kami berharap dapat melihat partisipasi Anda di kesempatan berikutnya.</p>
					</div>
					<div class="footer">
						<p>Jika Anda memiliki pertanyaan, jangan ragu untuk menghubungi kami.</p>
					</div>
				</div>
			</body>
			</html>';



		$this->email->message($message);

		// Kirim email
		$send = $this->email->send();


		// Cek apakah email berhasil dikirim
		if ($send) {
			echo "Email aktivasi telah dikirim ke " . $email;
		} else {
			echo "Gagal mengirim email. Coba lagi.";
		}
		// die;
	}











	public function tambahdaftarlogin($id, $email)
	{
		$emailto = urldecode($email);
		$token = base64_encode(random_bytes(3));

		$lamaran = array(
			'tokenPsikotest' => $token
		);

		$this->db->where('id', $id);
		$this->db->update('lamaran', $lamaran);
		$this->sendEmail($token, $emailto);
		$this->session->set_flashdata('massage', '<div class="alert alert-success" role="alert">
		 Data berhasil ditambahkan
</div>
      ');
		redirect('c_kandidat/test_cv');
	}

	public function tambah_aksi()
	{

		$username = $this->input->post('username');
		$id = $this->input->post('id');
		$id_lamaran = $this->input->post('id_lamaran');
		$posisi = $this->input->post('posisi');
		$noktp = $this->input->post('noktp');
		$usernama = $this->input->post('usernama');
		$password = $this->input->post('password');
		$status_daftar = $this->input->post('status_daftar');
		$tanggal_hari_ini = date('Y-m-d');
		$tanggal_daftar = date('Y-m-d', strtotime('+2 days', strtotime($tanggal_hari_ini)));
		$tanggal_batas = date('Y-m-d', strtotime('+3 days', strtotime($tanggal_hari_ini)));


		$data = array(
			'id' => $id,
			'posisi' => $posisi,
			'noktp' => $noktp,
			'usernama' => $usernama,
			'username' => $username,
			'password' => $password,
			'status_daftar' => $status_daftar,
			'tanggal_daftar' => $tanggal_daftar,
			// 'tanggal_batas' => $tanggal_batas,
			'id_lamaran' => $id_lamaran
		);


		// var_dump($data);
		// die;
		$where = array(
			'id' => $id
		);



		// $id_user = $query->id_lamaran;
		echo $noktp;
		// echo "<br>";
		// echo $id_user;
		// die;

		$data_induk = array(
			'di_status_psikotes' => "1",
		);

		$lamaran = array(
			'status_lamaran' => "1",
		);

		// $this->db->where('id', $id_user);
		$this->db->update('lamaran', $lamaran);




		$this->m_data->input_data($data, 'user_kuis');

		$this->session->set_flashdata('massage', '<div class="alert alert-success" role="alert">
		 Data berhasil ditambahkan
</div>
      ');
		redirect('c_kandidat/test_cv');
	}


	public function timeline()
	{
		$data['kandidat'] = $this->m_data->get_proses();
		$this->load->view("v_timeline", $data);
	}

	public function profil()
	{
		// Cek apakah pengguna sudah login
		if (!isset($_SESSION['nama'])) {
			redirect('c_id/login');
		}

		// Ambil ID pengguna dari sesi
		$user_id = 1;

		// Query untuk mengambil data profil pengguna
		$this->load->model('M_user');
		$data['profil'] = $this->M_user->get_user_profile($user_id);

		// Tampilkan halaman profil
		$this->load->view('profile', $data);
	}
	public function update_profile()
	{
		$user_id = $_SESSION['id'];

		// Ambil data dari form
		$updated_data = array(
			'datadiri' => array(
				'namaLengkap' => $this->input->post('namaLengkap'),
				'tempatLahir' => $this->input->post('tempatLahir'),
				'tanggalLahir' => $this->input->post('tanggalLahir'),
				'jenisKelamin' => $this->input->post('jenisKelamin'),
				'statusPernikahan' => $this->input->post('statusPernikahan'),
				'alamat' => $this->input->post('alamat'),
				'telepon' => $this->input->post('telepon'),
				'email' => $this->input->post('email'),
				'namaAyah' => $this->input->post('namaAyah'),
				'namaIbu' => $this->input->post('namaIbu'),
				'alamatAyah' => $this->input->post('alamatAyah'),
				'alamatIbu' => $this->input->post('alamatIbu'),
				'pasangan' => $this->input->post('pasangan'),
				'pekerjaanPasangan' => $this->input->post('pekerjaanPasangan'),
				'pendidikanPasangan' => $this->input->post('pendidikanPasangan')
			),
			'datadetail' => array(
				'pendidikanPekerjaan' => $this->input->post('pendidikanPekerjaan'),
				'statusdata' => $this->input->post('statusdata')
			),
			'pendidikan_formal' => array(
				'tingkat' => $this->input->post('tingkat'),
				'nama_sekolah' => $this->input->post('nama_sekolah'),
				'tempat_kota' => $this->input->post('tempat_kota'),
				'jurusan' => $this->input->post('jurusan'),
				'mulai' => $this->input->post('mulai'),
				'selesai' => $this->input->post('selesai')
			),
			'riwayatpengalaman' => array(
				'nama_lembaga' => $this->input->post('nama_lembaga'),
				'alamat' => $this->input->post('alamat_lembaga'),
				'telepon' => $this->input->post('telepon_lembaga'),
				'jenis_usaha' => $this->input->post('jenis_usaha'),
				'jumlah_karyawan' => $this->input->post('jumlah_karyawan'),
				'jabatan' => $this->input->post('jabatan'),
				'mulai' => $this->input->post('mulai_pengalaman'),
				'berakhir' => $this->input->post('berakhir'),
				'nama_atasan' => $this->input->post('nama_atasan'),
				'nama_direktur' => $this->input->post('nama_direktur'),
				'alasan_berhenti' => $this->input->post('alasan_berhenti'),
				'gaji' => $this->input->post('gaji')
			)
		);

		// Update data pengguna
		$this->load->model('M_user');
		$this->M_user->update_user_profile($user_id, $updated_data);
		// Jika berhasil, beri notifikasi sukses
		$this->session->set_flashdata('notif', 'Profil berhasil diperbarui!');
		// Redirect ke halaman profil setelah update
		redirect('c_kandidat/profil');
	}
}
