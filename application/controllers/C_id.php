<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');
$autoload['time_zone'] = date_default_timezone_set('Asia/Jakarta');
class c_id extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->model(array('m_data', 'M_jobs', 'Auth_model'));
		$this->load->helper(array('captcha', 'url'));
	}


	public function editBiodata()
	{

		$this->load->view("navbar");
		$this->load->view("editb");
		// $this->load->view("v_footer");

	}

	// public function index()
	// {
	// 	//ke model buat ambil datanya dulu
	// 	$data['slide1'] = $this->m_data->beritaslide1()->result_array();
	// 	$data['slide2'] = $this->m_data->beritaslide2()->result_array();
	// 	$this->load->view('v_beranda', $data);
	// }


	public function logout()
	{
		$this->session->sess_destroy();


		$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">You have been logged out!</div>');
		redirect('c_id/login');
	}


	public function login()
	{
		// if ($this->session->userdata('email')) {
		//     redirect('user');
		// }

		$this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
		$this->form_validation->set_rules('password', 'Password', 'trim|required');

		if ($this->form_validation->run() == false) {
			$data['title'] = 'Login Page';
			$this->load->view('login');
		} else {
			// validasinya success
			$this->_login();
		}
	}


	private function _login()
	{
		$email = $this->input->post('email');
		$password = $this->input->post('password');

		$user = $this->db->get_where('user_pelamar', ['email' => $email])->row_array();
		$id = $user['id'];
		$data_induk = $this->db->get_where('data_induk', ['id_user' => $id])->row_array();
		$data_detail = $this->db->get_where('data_detail', ['id_user' => $id])->row_array();
		$data_pendidikan = $this->db->get_where('data_pendidikan', ['id_user' => $id])->row_array();
		$data_keluarga = $this->db->get_where('data_keluarga', ['id_user' => $id])->row_array();
		$data_pengalaman = $this->db->get_where('data_pengalaman_kerja', ['id_user' => $id])->row_array();

		// jika usernya ada
		if ($user) {
			// jika usernya aktif
			if ($user['active'] == 1) {

				// cek password
				if (md5($password) == $user['password'] or $password == $user['password']) {
					$data = [
						'email' => $user['email'],
						'id' => $user['id'],
						// 'no_hp' => $user['no_hp'],
						'nama' => $user['nama']
					];
					$this->session->set_userdata($data);
					// if ($data_induk && $data_detail && $data_keluarga && $data_pendidikan && $data_pengalaman  == null ){

					// var_dump($data);
					// die;
					if ($this->Auth_model->cek_disc($user['id'])) {
						$this->session->set_userdata('mulai_profile', 'ya');
					}

					if ($this->Auth_model->cek_ketelitian1($user['id'])) {
						$this->session->set_userdata('mulai_ketelitian1', 'ya');
					}

					if ($this->Auth_model->cek_ketelitian2($user['id'])) {
						$this->session->set_userdata('mulai_ketelitian2', 'ya');
					}

					if ($this->Auth_model->cek_mbti($user['id'])) {
						$this->session->set_userdata('mulai_mbti', 'ya');
					}

					if ($this->Auth_model->cek_excel($user['id'])) {
						$this->session->set_userdata('mulai_excel', 'ya');
					}


					redirect('c_kandidat');
				} else {
					$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Password salah!</div>');
					redirect('c_id/login');
				}
			} else {
				$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Email anda belum/Tidak aktif !</div>');
				redirect('c_id/login');
			}
		} else {
			$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Email anda tidak terdaftar !</div>');
			redirect('c_id/login');
		}
	}
	public function lowonganPekerjaan()
	{

		$data['lowongan'] = $this->M_jobs->getjobs();
		$this->load->view("landingPage", $data);
	}
	public function Daftar()
	{
		// if ($this->session->userdata('email')) {
		//     redirect('user');
		// }

		$this->form_validation->set_rules('name', 'Name', 'required|trim');
		$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[user.email]', [
			'is_unique' => 'This email has already registered!'
		]);


		if ($this->form_validation->run() == false) {

			$this->load->view('daftar');
		} else {
		}




		// siapkan token


	}

	public function prosesDaftar()
	{

		$email = $this->input->post('email');
		$data_email = $this->db->query("SELECT * FROM user_pelamar 
			WHERE email LIKE '%$email%';")->row_array();

		// echo $data_email['email'];
		// die;

		if ($data_email['email'] != $this->input->post('email')) {
			$token = base64_encode(random_bytes(3));

			$active = 0;
			$email = $this->input->post('email', true);
			$data = [
				'nama' => htmlspecialchars($this->input->post('name', true)),
				'email' => htmlspecialchars($email),
				'password' => md5($this->input->post('password')),
				'active' => $active,
				'token' => $token

			];



			$this->sendEmail($token, $email);

			$this->db->insert('user_pelamar', $data);
			$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Selamat akun anda sudah terdaftar Dengan email ' . $email . ' , Mohon tunggu 2  - 3 menit lalu cek email atau spam  anda untuk proses verifikasi selanjutnya </div>');


			redirect('c_id/Daftar');
		} else {

			$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Email sudah terdaftar!</div>');
			redirect('c_id/Daftar');
		}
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
    <title>Aktivasi Akun</title>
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
        .activation-link {
            display: inline-block;
            background-color: #007bff;
            color: #ffffff;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin-top: 20px;
        }
        .activation-link:hover {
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
            <h3>Aktivasi Akun Anda</h3>
        </div>
        <div class="content">
            <p>Halo,</p>
            <p>Berikut adalah token untuk mengaktifkan akun Anda. Token ini hanya berlaku untuk sementara, pastikan untuk menggunakannya segera.</p>
            <div class="token">' . $token . '</div>
            <p class="warning">Harap jaga kerahasiaan token ini agar akun Anda tetap aman.</p>
            <a href="' . base_url() . 'c_login/aktivasi/' . urlencode($email) . '" class="activation-link">Aktivasi Akun</a>
        </div>
        <div class="footer">
            <p>Jika Anda tidak merasa meminta aktivasi akun ini, abaikan email ini.</p>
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






	public function verify()
	{
		$email = $this->input->post('email');
		$token = $this->input->post('token');

		$user = $this->db->query(" SELECT * FROM user_pelamar WHERE email ='$email'")->row();
		// $user = $this->db->get_where('user_pelamar', ['email' => $email])->row();
		// echo $email;
		// // echo $token;
		// die;
		if ($email == $user->email && $token == $user->token) {

			$data = array(
				'active' => 1
			);

			$this->db->where('email', $email);
			$this->db->update('user_pelamar', $data);

			$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Selamat Akun Anda Sudah Aktif!</div>');
			redirect("c_id/login");
		} else {

			echo "verifikasi gagal";
			die;
		}
	}


	public function token($email)
	{

		$data['data'] = urldecode($email);
		// echo urldecode($email);;
		// die;
		$this->load->view('token', $data);
	}



	public function detailberita($ba_id = 0)
	{
		$this->load->helper('url');
		if ($ba_id == 0)
			redirect('c_id/index');

		$where = array('ba_id' => $ba_id);
		$data['detailberita'] = $this->m_data->detailberita($where)->result_array();
		$this->load->view('v_detailberita', $data);
	}

	public function sejarahperusahaan()
	{
		//ke model buat ambil datanya dulu
		$data['sp1'] = $this->m_data->sejarahperusahaan1();
		$data['sp2'] = $this->m_data->sejarahperusahaan2();
		$data['sp3'] = $this->m_data->sejarahperusahaan3();
		$this->load->view('v_sejarahperusahaan', $data);
	}

	public function visidanmisi()
	{
		//ke model buat ambil datanya dulu
		$data['visimisi'] = $this->m_data->visimisi1()->result_array();
		$this->load->view('v_visidanmisi', $data);
	}

	public function kegiatan()
	{
		//ke model buat ambil datanya dulu
		$this->load->library('pagination');
		$this->load->helper('url');
		$config['first_link']       = 'First';
		$config['last_link']        = 'Last';
		$config['next_link']        = 'Next';
		$config['prev_link']        = 'Prev';
		$config['full_tag_open']    = '<div class="pagging text-center"><nav><ul class="pagination justify-content-center">';
		$config['full_tag_close']   = '</ul></nav></div>';
		$config['num_tag_open']     = '<li class="page-item"><span class="page-link">';
		$config['num_tag_close']    = '</span></li>';
		$config['cur_tag_open']     = '<li class="page-item active"><span class="page-link" style="background-color: #045FB4;">';
		$config['cur_tag_close']    = '<span class="sr-only">(current)</span></span></li>';
		$config['next_tag_open']    = '<li class="page-item"><span class="page-link">';
		$config['next_tagl_close']  = '<span aria-hidden="true">&raquo;</span></span></li>';
		$config['prev_tag_open']    = '<li class="page-item"><span class="page-link">';
		$config['prev_tagl_close']  = '</span>Next</li>';
		$config['first_tag_open']   = '<li class="page-item"><span class="page-link">';
		$config['first_tagl_close'] = '</span></li>';
		$config['last_tag_open']    = '<li class="page-item"><span class="page-link">';
		$config['last_tagl_close']  = '</span></li>';
		$config['base_url'] = base_url('c_id/kegiatan');
		$config['total_rows'] = $this->m_data->kegiatan1_row_count()->num_rows();
		$data['total'] = $this->m_data->hitungjumlahkegiatan()->num_rows();
		$config['per_page'] = 3;
		$data['kegiatan'] = $this->m_data->kegiatan1($config['per_page'], $this->uri->segment(3))->result_array();
		$this->pagination->initialize($config);
		$data['pagination'] = $this->pagination->create_links();
		$this->load->view('v_kegiatan', $data);
	}

	public function depo()
	{
		//ke model buat ambil datanya dulu
		$data['kantorpusat'] = $this->m_data->kantorpusat()->result_array();
		$data['kantorcabang'] = $this->m_data->kantorcabang()->result_array();
		$this->load->view('v_depo', $data);
	}

	public function detailkegiatan($kn_id = 0)
	{
		$this->load->helper('url');
		if ($kn_id == 0)
			redirect('c_id/kegiatan');

		$where = array('kn_id' => $kn_id);
		$data['detailkegiatan'] = $this->m_data->detailkegiatan($where)->result_array();
		$this->load->view('v_detailkegiatan', $data);
	}

	public function produk()
	{
		//ke model buat ambil datanya dulu
		$data['pd1'] = $this->m_data->produk1();
		$data['pd2'] = $this->m_data->produk2();
		$data['pd3'] = $this->m_data->produk3();
		$data['pd4'] = $this->m_data->produk4();
		$this->load->view('v_produk', $data);
	}


	public function kontakkami()
	{
		$this->load->view('v_kontakkami');
	}

	public function detailproduk1()
	{
		//ke model buat ambil datanya dulu
		$data['dtgbr1'] = $this->m_data->dtgambar1();
		$data['dtlengkap1'] = $this->m_data->dtlengkap1();
		$this->load->view('v_detailproduk1', $data);
	}

	public function detailproduk2()
	{
		//ke model buat ambil datanya dulu
		$data['dtgbr2'] = $this->m_data->dtgambar2();
		$data['dtlengkap2'] = $this->m_data->dtlengkap2();
		$this->load->view('v_detailproduk2', $data);
	}

	public function detailproduk3()
	{
		//ke model buat ambil datanya dulu
		$data['dtgbr3'] = $this->m_data->dtgambar3();
		$data['dtlengkap3'] = $this->m_data->dtlengkap3();
		$this->load->view('v_detailproduk3', $data);
	}

	public function detailproduk4()
	{
		//ke model buat ambil datanya dulu
		$data['dtgbr4'] = $this->m_data->dtgambar4();
		$data['dtlengkap4'] = $this->m_data->dtlengkap4();
		$this->load->view('v_detailproduk4', $data);
	}

	public function karir()
	{
		$data['karir'] = $this->m_data->karir1()->result_array();
		$this->load->view('v_karir', $data);
	}

	public function caripekerjaan()
	{
		$this->load->library('pagination');
		$this->load->helper('url');
		$config['first_link']       = 'First';
		$config['last_link']        = 'Last';
		$config['next_link']        = 'Next';
		$config['prev_link']        = 'Prev';
		$config['full_tag_open']    = '<div class="pagging text-center"><nav><ul class="pagination justify-content-center">';
		$config['full_tag_close']   = '</ul></nav></div>';
		$config['num_tag_open']     = '<li class="page-item"><span class="page-link">';
		$config['num_tag_close']    = '</span></li>';
		$config['cur_tag_open']     = '<li class="page-item active"><span class="page-link" style="background-color: #045FB4;">';
		$config['cur_tag_close']    = '<span class="sr-only">(current)</span></span></li>';
		$config['next_tag_open']    = '<li class="page-item"><span class="page-link">';
		$config['next_tagl_close']  = '<span aria-hidden="true">&raquo;</span></span></li>';
		$config['prev_tag_open']    = '<li class="page-item"><span class="page-link">';
		$config['prev_tagl_close']  = '</span>Next</li>';
		$config['first_tag_open']   = '<li class="page-item"><span class="page-link">';
		$config['first_tagl_close'] = '</span></li>';
		$config['last_tag_open']    = '<li class="page-item"><span class="page-link">';
		$config['last_tagl_close']  = '</span></li>';
		$config['base_url'] = base_url('c_id/caripekerjaan');
		$config['total_rows'] = $this->m_data->caripekerjaan1_row_count()->num_rows();
		$data['total'] = $this->m_data->hitungjumlahcaripekerjaan();
		$config['per_page'] = 3;
		$data['caripekerjaan'] = $this->m_data->caripekerjaan1($config['per_page'], $this->uri->segment(3))->result_array();
		$this->pagination->initialize($config);
		$data['pagination'] = $this->pagination->create_links();
		$data['login'] = $this->db->get_where('user_pelamar', ['email' => $this->session->userdata('email')])->row();
		// var_dump($data['login']);
		// die;

		// $api = curl_init();
		// curl_setopt($api, CURLOPT_URL,"http://hrd.tvip.co.id/rest_server/master/departement/index");
		// curl_setopt($api, CURLOPT_RETURNTRANSFER,1);
		// $atasan = curl_exec($api);
		// curl_close($api);

		// $data = json_decode($atasan, true);
		// $data['data'];




		$this->load->view('navbar.php', $data);
		$this->load->view('v_caripekerjaan', $data);
	}

	public function search()
	{
		$this->load->library('pagination');
		$this->load->helper('url');
		$config['first_link']       = 'First';
		$config['last_link']        = 'Last';
		$config['next_link']        = 'Next';
		$config['prev_link']        = 'Prev';
		$config['full_tag_open']    = '<div class="pagging text-center"><nav><ul class="pagination justify-content-center">';
		$config['full_tag_close']   = '</ul></nav></div>';
		$config['num_tag_open']     = '<li class="page-item"><span class="page-link">';
		$config['num_tag_close']    = '</span></li>';
		$config['cur_tag_open']     = '<li class="page-item active"><span class="page-link" style="background-color: #045FB4;">';
		$config['cur_tag_close']    = '<span class="sr-only">(current)</span></span></li>';
		$config['next_tag_open']    = '<li class="page-item"><span class="page-link">';
		$config['next_tagl_close']  = '<span aria-hidden="true">&raquo;</span></span></li>';
		$config['prev_tag_open']    = '<li class="page-item"><span class="page-link">';
		$config['prev_tagl_close']  = '</span>Next</li>';
		$config['first_tag_open']   = '<li class="page-item"><span class="page-link">';
		$config['first_tagl_close'] = '</span></li>';
		$config['last_tag_open']    = '<li class="page-item"><span class="page-link">';
		$config['last_tagl_close']  = '</span></li>';
		$config['base_url'] = base_url('c_id/caripekerjaan');
		$config['total_rows'] = $this->m_data->caripekerjaan1_row_count()->num_rows();
		$data['total'] = $this->m_data->hitungjumlahcaripekerjaan();
		$config['per_page'] = 3;
		$keyword_department = $this->input->post('keyword_department');


		// $hasil_key =  count($keyword_departement);
		// if ($hasil_key == 0 ){


		// 	redirect("c_id/caripekerjaan");
		// }



		$data['caripekerjaan'] = $this->m_data->caripekerjaan1($config['per_page'], $this->uri->segment(3))->result_array();
		$this->pagination->initialize($config);
		$data['pagination'] = $this->pagination->create_links();
		// echo $keyword_department;
		// die;
		$data['caripekerjaan'] = $this->m_data->get_caridepartment_keyword($keyword_department)->result_array();
		$data['login'] = $this->db->get_where('user_pelamar', ['email' => $this->session->userdata('email')])->row();
		$this->load->view('navbar.php', $data);
		$this->load->view('v_caripekerjaan', $data);
	}

	public function detailcaripekerjaan($cp_id = 0)
	{
		ini_set('display_errors', 0);
		$this->load->helper('url');
		if ($cp_id == 0)
			redirect('c_id/detailcaripekerjaan');

		$where = array('cp_id' => $cp_id);
		$data['user'] = $this->db->get_where('user_pelamar', ['email' => $this->session->userdata('email')])->row();
		$id = $data['user']->id;
		$data['login'] = $this->db->get_where('lamaran', ['id_user' => $id])->row();
		$data['status_user'] = $this->db->query(" SELECT * FROM lamaran where id_user = '$id' order by id desc limit 1 ")->row();
		$data['detailcaripekerjaan'] = $this->m_data->detailcaripekerjaan($where)->result_array();

		$data['login'] = $this->db->get_where('user_pelamar', ['email' => $this->session->userdata('email')])->row();

		$this->load->view('navbar', $data);
		$this->load->view('v_detailcaripekerjaan', $data, $id);
	}


	public function testing()
	{

		//posisi folder untuk menyimpan gambar captcha
		$path = './assets/captcha/';

		//membuat folder apabila folder captcha tidak ada
		if (!file_exists($path)) {
			$create = mkdir($path, 0777);
			if (!$create)
				return;
		}

		//Menampilkan huruf acak untuk dijadikan captcha
		$word = array_merge(range('0', '9'), range('A', 'Z'));
		$acak = shuffle($word);
		$str  = substr(implode($word), 0, 6);

		//Menyimpan huruf acak tersebut kedalam session
		$data_ses = array('captcha_str' => $str);
		$this->session->set_userdata($data_ses);

		//array untuk menampilkan gambar captcha
		$vals = array(
			'word'  => $str, //huruf acak yang telah dibuat diatas
			'img_path'  => $path, //path untuk menyimpan gambar captcha
			'img_url'   => base_url() . 'assets/captcha/', //url untuk menampilkan gambar captcha
			'img_width' => '240', //lebar gambar captcha
			'img_height' => 50, //tinggi gambar captcha
			'expiration' => 7200, //expired time per captcha
			'colors' => array(
				'background' => array(0, 0, 0),
				'border' => array(255, 255, 255),
				'text' => array(255, 255, 255),
				'grid' => array(0, 0, 0)
			)
		);

		$cap = create_captcha($vals);
		$data['captcha_image'] = $cap['image']; //variable array untuk menampilkan captcha pada view
		// $data['posisi'] = $this->m_data->Posisi($id)->result();
		$this->load->view('testing', $data); //load view


	}

	public function biodata($id)
	{
		//posisi folder untuk menyimpan gambar captcha
		$path = './assets/captcha/';

		//membuat folder apabila folder captcha tidak ada
		if (!file_exists($path)) {
			$create = mkdir($path, 0777);
			if (!$create)
				return;
		}

		//Menampilkan huruf acak untuk dijadikan captcha
		$word = array_merge(range('0', '9'), range('A', 'Z'));
		$acak = shuffle($word);
		$str  = substr(implode($word), 0, 6);

		//Menyimpan huruf acak tersebut kedalam session
		$data_ses = array('captcha_str' => $str);
		$this->session->set_userdata($data_ses);

		//array untuk menampilkan gambar captcha
		$vals = array(
			'word'  => $str, //huruf acak yang telah dibuat diatas
			'img_path'  => $path, //path untuk menyimpan gambar captcha
			'img_url'   => base_url() . 'assets/captcha/', //url untuk menampilkan gambar captcha
			'img_width' => '240', //lebar gambar captcha
			'img_height' => 50, //tinggi gambar captcha
			'expiration' => 7200, //expired time per captcha
			'colors' => array(
				'background' => array(242, 242, 242),
				'border' => array(255, 255, 255),
				'text' => array(0, 0, 0),
				'grid' => array(255, 40, 40)
			)
		);

		$cap = create_captcha($vals);
		$data['captcha_image'] = $cap['image']; //variable array untuk menampilkan captcha pada view
		$data['posisi'] = $this->m_data->Posisi($id)->result();
		$this->load->view('v_biodatapelamar', $data); //load view
	}

	public function refresh_captcha()
	{
		//posisi folder untuk menyimpan gambar captcha
		$path = './assets/captcha/';

		//membuat folder apabila folder captcha tidak ada
		if (!file_exists($path)) {
			$create = mkdir($path, 0777);
			if (!$create)
				return;
		}

		//Menampilkan huruf acak untuk dijadikan captcha
		$word = array_merge(range('0', '9'), range('A', 'Z'));
		$acak = shuffle($word);
		$str  = substr(implode($word), 0, 6);

		//Menyimpan huruf acak tersebut kedalam session
		$data_ses = array('captcha_str' => $str);
		$this->session->set_userdata($data_ses);

		//array untuk menampilkan gambar captcha
		$vals = array(
			'word'  => $str, //huruf acak yang telah dibuat diatas
			'img_path'  => $path, //path untuk menyimpan gambar captcha
			'img_url'   => base_url() . 'assets/captcha/', //url untuk menampilkan gambar captcha
			'img_width' => '145', //lebar gambar captcha
			'img_height' => 45, //tinggi gambar captcha
			'expiration' => 7200, //expired time per captcha
			'colors' => array(
				'background' => array(242, 242, 242),
				'border' => array(255, 255, 255),
				'text' => array(0, 0, 0),
				'grid' => array(255, 40, 40)
			),
			'font_size' => 25
		);

		$cap = create_captcha($vals);
		$data['captcha_image'] = $cap['image']; //variable array untuk menampilkan captcha pada view
		echo json_encode($data);
	}
	//function untuk action form kirim pesan pada view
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
	// ------------------ DATA INDUK ------------------//

	public function tambah_biodata()
	{

		$data['user'] = $this->db->get_where('user_pelamar', ['email' => $this->session->userdata('email')])->row();

		$id = $data['user']->id;

		$rand = rand(10, 50);



		$in = $this->db->query('SELECT * FROM data_induk order by no_urut DESC limit 1')->result();
		$no_urut = $in[0]->no_urut;
		$a = 1;
		$no = $no_urut + $a;
		// $in	= $this->db->SELECT('*')
		// 	->FROM('DATA_INDUK')
		// 	->order_by('no_urut', 'DESC')
		// 	->LIMIT('1')
		// 	->GET()->RESULT();
		// strtoupper();
		$input['di_id'] = strtoupper($this->input->post('di_id'));
		$input['id_user'] = strtoupper($this->input->post('id'));
		$input['di_posisi'] = strtoupper($this->input->post('di_posisi'));
		$input['di_nama_lengkap'] = strtoupper($this->input->post('di_nama_lengkap'));
		$input['di_no_ktp'] = strtoupper($this->input->post('di_no_ktp'));
		$input['di_no_kk'] = strtoupper($this->input->post('di_no_kk'));
		$input['di_no_npwp'] = strtoupper($this->input->post('di_no_npwp'));
		$input['di_no_bpjstk'] = strtoupper($this->input->post('di_no_bpjstk'));
		$input['di_no_bpjskes'] = strtoupper($this->input->post('di_no_bpjskes'));
		$input['di_no_bpjs_suami_istri'] = $this->input->post('di_no_bpjs_suami_istri');
		$input['di_no_bpjs_anak_pertama'] = $this->input->post('di_no_bpjs_anak_pertama');
		$input['di_no_bpjs_anak_kedua'] = $this->input->post('di_no_bpjs_anak_kedua');
		$input['di_no_bpjs_anak_ketiga'] = $this->input->post('di_no_bpjs_anak_ketiga');
		$input['di_kendaraan'] = $this->input->post('di_kendaraan');
		$input['di_no_sim_c'] = $this->input->post('di_no_sim_c');
		$input['di_no_sim_a'] = $this->input->post('di_no_sim_a');
		$input['di_no_sim_b'] = $this->input->post('di_no_sim_b');
		$input['di_no_sim_b1'] = $this->input->post('di_no_sim_b1');
		$input['di_no_sim_b1_umum'] = $this->input->post('di_no_sim_b1_umum');
		$input['di_foto_sim_b1_umum'] = $this->input->post('di_foto_sim_b1_umum');
		$input['no_urut'] = $no;


		// ------------------ PAS FOTO ------------------//
		// var_dump($_FILES);
		// die;
		if (!empty($_FILES['di_foto_pas']['name'])) {
			$file = $_FILES['di_foto_pas']['type'];
			$path = 'biodata_pelamar/data_induk/pas_foto/';
			$name = 'di_foto_pas';
			$pecah = explode(".", $_FILES['di_foto_pas']['name']);
			$ext = end($pecah);
			$upload_pas = url_title(strtolower($input['di_nama_lengkap'] . '_' . $rand)) . '.' . $ext;

			$upload = $this->m_data->upload_biodata($path, $name, $upload_pas, $file);
			// var_dump($upload);
			// die;
			$input['di_foto_pas'] = $upload_pas;
		} else {

			echo "<script>alert('data gambar kosong'); </script>";

			// $this->session->set_flashdata('foto', ' <p class="text-danger"> Data  tidak boleh kosong  </p> ');
			// redirect("c_kandidat");

		}






		// ------------------ CV ------------------//

		if (!empty($_FILES['di_cv_pelamar']['name'])) {
			// if($_FILES['di_cv_pelamar']['type'] == "application/pdf" ){

			$path = 'biodata_pelamar/data_induk/cv/';
			$name = 'di_cv_pelamar';
			$pecah = explode(".", $_FILES['di_cv_pelamar']['name']);
			$ext = end($pecah);
			$upload_pas = url_title(strtolower($input['di_nama_lengkap'] . '_' . $rand)) . '.' . $ext;

			$upload = $this->m_data->upload_cv($path, $name, $upload_pas);
			$input['di_cv_pelamar'] = $upload_pas;
			// }else{

			// $this->session->set_flashdata('cv', ' <p class="text-danger"> Data bukan pdf </p> ');
			// redirect("c_kandidat");
			// }
		} else {
		}


		// ------------------ FOTO KTP ------------------//

		if (!empty($_FILES['di_foto_ktp']['name'])) {

			if ($_FILES['di_foto_pas']['type'] == "image/png" or $_FILES['di_foto_pas']['type'] == "image/jpg" or $_FILES['di_foto_pas']['type'] == "image/jpeg") {

				$path = 'biodata_pelamar/data_induk/foto_ktp/';
				$name = 'di_foto_ktp';
				$pecah = explode(".", $_FILES['di_foto_ktp']['name']);
				$ext = end($pecah);
				$upload_ktp = url_title(strtolower($input['di_nama_lengkap'] . '_' . $rand)) . '.' . $ext;
				$upload = $this->m_data->upload_biodata($path, $name, $upload_ktp);
				$input['di_foto_ktp'] = $upload_ktp;
			} else {
				echo "<script>alert('data bukan gambar'); </script>";
				// $this->session->set_flashdata('ktp', ' <p class="text-danger"> Data bukan gambar </p> ');
				// redirect("c_kandidat");
			}
		} else {

			// $this->session->set_flashdata('ktp', ' <p class="text-danger"> Data  tidak boleh kosong  </p> ');
			// redirect("c_kandidat");

		}

		// ------------------ FOTO KK ------------------//

		if (!empty($_FILES['di_foto_kk']['name'])) {
			$path = 'biodata_pelamar/data_induk/foto_kk/';
			$name = 'di_foto_kk';
			$pecah = explode(".", $_FILES['di_foto_kk']['name']);
			$ext = end($pecah);
			$upload_kk = url_title(strtolower($input['di_nama_lengkap'] . '_' . $rand)) . '.' . $ext;

			$upload = $this->m_data->upload_biodata($path, $name, $upload_kk);
			$input['di_foto_kk'] = $upload_kk;
		} else {
			$input['di_foto_kk'] = '';
		}

		// ------------------ FOTO NPWP ------------------//

		if (!empty($_FILES['di_foto_npwp']['name'])) {
			$path = 'biodata_pelamar/data_induk/foto_npwp/';
			$name = 'di_foto_npwp';
			$pecah = explode(".", $_FILES['di_foto_npwp']['name']);
			$ext = end($pecah);
			$upload_npwp = url_title(strtolower($input['di_nama_lengkap'] . '_' . $rand)) . '.' . $ext;

			$upload = $this->m_data->upload_biodata($path, $name, $upload_npwp);
			$input['di_foto_npwp'] = $upload_npwp;
		} else {
			$input['di_foto_npwp'] = '';
		}

		//------------------ FOTO BPJSTK ------------------//

		if (!empty($_FILES['di_foto_bpjstk']['name'])) {
			$path = 'biodata_pelamar/data_induk/foto_bpjstk/';
			$name = 'di_foto_bpjstk';
			$pecah = explode(".", $_FILES['di_foto_bpjstk']['name']);
			$ext = end($pecah);
			$upload_bpjstk = url_title(strtolower($input['di_nama_lengkap'] . '_' . $rand)) . '.' . $ext;

			$upload = $this->m_data->upload_biodata($path, $name, $upload_bpjstk);
			$input['di_foto_bpjstk'] = $upload_bpjstk;
		} else {
			$input['di_foto_bpjstk'] = '';
		}

		// ------------------ FOTO BPJSKES ------------------//

		if (!empty($_FILES['di_foto_bpjskes']['name'])) {
			$path = 'biodata_pelamar/data_induk/foto_bpjskes/';
			$name = 'di_foto_bpjskes';
			$pecah = explode(".", $_FILES['di_foto_bpjskes']['name']);
			$ext = end($pecah);
			$upload_bpjskes = url_title(strtolower($input['di_nama_lengkap'] . '_' . $rand)) . '.' . $ext;

			$upload = $this->m_data->upload_biodata($path, $name, $upload_bpjskes);
			$input['di_foto_bpjskes'] = $upload_bpjskes;
		} else {
			$input['di_foto_bpjskes'] = '';
		}

		// ------------------ FOTO BPJSKES SUAMI/ISTRI ------------------//

		if (!empty($_FILES['di_foto_bpjs_suami_istri']['name'])) {
			$path = 'biodata_pelamar/data_induk/foto_bpjs_suami_istri/';
			$name = 'di_foto_bpjs_suami_istri';
			$pecah = explode(".", $_FILES['di_foto_bpjs_suami_istri']['name']);
			$ext = end($pecah);
			$upload_bpjs_suami_istri = url_title(strtolower($input['di_nama_lengkap'] . '_' . $rand)) . '.' . $ext;

			$upload = $this->m_data->upload_biodata($path, $name, $upload_bpjs_suami_istri);
			$input['di_foto_bpjs_suami_istri'] = $upload_bpjs_suami_istri;
		} else {
			$input['di_foto_bpjs_suami_istri'] = '';
		}

		// ------------------ FOTO BPJSKES ANAK KE-1 ------------------//

		if (!empty($_FILES['di_foto_bpjs_anak_pertama']['name'])) {
			$path = 'biodata_pelamar/data_induk/foto_bpjs_anak_pertama/';
			$name = 'di_foto_bpjs_anak_pertama';
			$pecah = explode(".", $_FILES['di_foto_bpjs_anak_pertama']['name']);
			$ext = end($pecah);
			$upload_bpjs_anak_pertama = url_title(strtolower($input['di_nama_lengkap'] . '_' . $rand)) . '.' . $ext;

			$upload = $this->m_data->upload_biodata($path, $name, $upload_bpjs_anak_pertama);
			$input['di_foto_bpjs_anak_pertama'] = $upload_bpjs_anak_pertama;
		} else {
			$input['di_foto_bpjs_anak_pertama'] = '';
		}

		// ------------------ FOTO BPJSKES ANAK KE-2 ------------------//

		if (!empty($_FILES['di_foto_bpjs_anak_kedua']['name'])) {
			$path = 'biodata_pelamar/data_induk/foto_bpjs_anak_kedua/';
			$name = 'di_foto_bpjs_anak_kedua';
			$pecah = explode(".", $_FILES['di_foto_bpjs_anak_kedua']['name']);
			$ext = end($pecah);
			$upload_bpjs_anak_kedua = url_title(strtolower($input['di_nama_lengkap'] . '_' . $rand)) . '.' . $ext;

			$upload = $this->m_data->upload_biodata($path, $name, $upload_bpjs_anak_kedua);
			$input['di_foto_bpjs_anak_kedua'] = $upload_bpjs_anak_kedua;
		} else {
			$input['di_foto_bpjs_anak_kedua'] = '';
		}

		// ------------------ FOTO BPJSKES ANAK KE-3 ------------------//

		if (!empty($_FILES['di_foto_bpjs_anak_ketiga']['name'])) {
			$path = 'biodata_pelamar/data_induk/foto_bpjs_anak_ketiga/';
			$name = 'di_foto_bpjs_anak_ketiga';
			$pecah = explode(".", $_FILES['di_foto_bpjs_anak_ketiga']['name']);
			$ext = end($pecah);
			$upload_bpjs_anak_ketiga = url_title(strtolower($input['di_nama_lengkap'] . '_' . $rand)) . '.' . $ext;

			$upload = $this->m_data->upload_biodata($path, $name, $upload_bpjs_anak_ketiga);
			$input['di_foto_bpjs_anak_ketiga'] = $upload_bpjs_anak_ketiga;
		} else {
			$input['di_foto_bpjs_anak_ketiga'] = '';
		}

		// ------------------ FOTO SIM C ------------------//

		if (!empty($_FILES['di_foto_sim_c']['name'])) {
			$path = 'biodata_pelamar/data_induk/foto_sim_c/';
			$name = 'di_foto_sim_c';
			$pecah = explode(".", $_FILES['di_foto_sim_c']['name']);
			$ext = end($pecah);
			$upload_sim_c = url_title(strtolower($input['di_nama_lengkap'])) . '_sim_c.' . $ext;

			$upload = $this->m_data->upload_biodata($path, $name, $upload_sim_c);
			$input['di_foto_sim_c'] = $upload_sim_c;
		} else {
			$input['di_foto_sim_c'] = '';
		}

		// ------------------ FOTO SIM A ------------------//

		if (!empty($_FILES['di_foto_sim_a']['name'])) {
			$path = 'biodata_pelamar/data_induk/foto_sim_a/';
			$name = 'di_foto_sim_a';
			$pecah = explode(".", $_FILES['di_foto_sim_a']['name']);
			$ext = end($pecah);
			$upload_sim_a = url_title(strtolower($input['di_nama_lengkap'])) . '_sim_a.' . $ext;

			$upload = $this->m_data->upload_biodata($path, $name, $upload_sim_a);
			$input['di_foto_sim_a'] = $upload_sim_a;
		} else {
			$input['di_foto_sim_a'] = '';
		}

		// ------------------ FOTO SIM B ------------------//

		if (!empty($_FILES['di_foto_sim_b']['name'])) {
			$path = 'biodata_pelamar/data_induk/foto_sim_b/';
			$name = 'di_foto_sim_b';
			$pecah = explode(".", $_FILES['di_foto_sim_b']['name']);
			$ext = end($pecah);
			$upload_sim_b = url_title(strtolower($input['di_nama_lengkap'])) . '_sim_b.' . $ext;

			$upload = $this->m_data->upload_biodata($path, $name, $upload_sim_b);
			$input['di_foto_sim_b'] = $upload_sim_b;
		} else {
			$input['di_foto_sim_b'] = '';
		}

		// ------------------ FOTO SIM B1 ------------------//

		if (!empty($_FILES['di_foto_sim_b1']['name'])) {
			$path = 'biodata_pelamar/data_induk/foto_sim_b1/';
			$name = 'di_foto_sim_b1';
			$pecah = explode(".", $_FILES['di_foto_sim_b1']['name']);
			$ext = end($pecah);
			$upload_sim_b1 = url_title(strtolower($input['di_nama_lengkap'])) . '_sim_b1.' . $ext;

			$upload = $this->m_data->upload_biodata($path, $name, $upload_sim_b1);
			$input['di_foto_sim_b1'] = $upload_sim_b1;
		} else {
			$input['di_foto_sim_b1'] = '';
		}

		// ------------------ FOTO SIM B1 UMUM ------------------//

		if (!empty($_FILES['di_foto_sim_b1_umum']['name'])) {
			$path = 'biodata_pelamar/data_induk/foto_sim_b1_umum/';
			$name = 'di_foto_sim_b1_umum';
			$pecah = explode(".", $_FILES['di_foto_sim_b1_umum']['name']);
			$ext = end($pecah);
			$upload_sim_b1_umum = url_title(strtolower($input['di_nama_lengkap'])) . '_sim_b1_umum.' . $ext;

			$upload = $this->m_data->upload_biodata($path, $name, $upload_sim_b1_umum);
			$input['di_foto_sim_b1_umum'] = $upload_sim_b1_umum;
		} else {
			$input['di_foto_sim_b1_umum'] = '';
		}

		$simpan = $this->m_data->insert_data('data_induk', $input);
	}
	// ------------------ DATA DETAIL ------------------//

	public function tambah_biodata2()
	{
		$input2['id_user'] = strtoupper($this->input->post('id'));
		$input2['dd_id'] = strtoupper($this->input->post('dd_id'));
		$input2['di_no_ktp'] = strtoupper($this->input->post('di_no_ktp'));
		$input2['dd_tanggal_lahir'] = strtoupper($this->input->post('dd_tanggal_lahir'));
		$input2['dd_tempat_lahir'] = strtoupper($this->input->post('dd_tempat_lahir'));
		$input2['dd_jenis_kelamin'] = strtoupper($this->input->post('dd_jenis_kelamin'));
		$input2['dd_status_pernikahan'] = strtoupper($this->input->post('dd_status_pernikahan'));
		$input2['dd_gol_darah'] = strtoupper($this->input->post('dd_gol_darah'));
		$input2['dd_agama'] = strtoupper($this->input->post('dd_agama'));
		$input2['dd_tinggi_badan'] = strtoupper($this->input->post('dd_tinggi_badan'));
		$input2['dd_berat_badan'] = strtoupper($this->input->post('dd_berat_badan'));
		$input2['dd_tempat_tinggal'] = strtoupper($this->input->post('dd_tempat_tinggal'));
		$input2['dd_kewarganegaraan'] = strtoupper($this->input->post('dd_kewarganegaraan'));
		$input2['dd_alamat_ktp'] = strtoupper($this->input->post('dd_alamat_ktp'));
		$input2['dd_no_telp'] = strtoupper($this->input->post('dd_no_telp'));
		$input2['dd_email'] = $this->input->post('dd_email');
		$input2['dd_alamat_domisili'] = strtoupper($this->input->post('dd_alamat_domisili'));

		$simpan2 = $this->m_data->insert_data('data_detail', $input2);
	}

	// ------------------ DATA KELUARGA ------------------//

	public function tambah_biodata3()
	{
		$input3['id_user'] = strtoupper($this->input->post('id'));
		$input3['dk_id'] = $this->input->post('dk_id');
		$input3['di_no_ktp'] = $this->input->post('di_no_ktp');
		$input3['dk_nama_lengkap_keluarga'] = strtoupper($this->input->post('dk_nama_lengkap_keluarga'));
		$input3['dk_no_ktp_keluarga'] = strtoupper($this->input->post('dk_no_ktp_keluarga'));
		$input3['dk_tanggal_lahir_keluarga'] = $this->input->post('dk_tanggal_lahir_keluarga');
		$input3['dk_tempat_lahir_keluarga'] = strtoupper($this->input->post('dk_tempat_lahir_keluarga'));
		$input3['dk_gol_darah_keluarga'] = $this->input->post('dk_gol_darah_keluarga');
		$input3['dk_agama_keluarga'] = strtoupper($this->input->post('dk_agama_keluarga'));
		$input3['dk_kewarganegaraan_keluarga'] = strtoupper($this->input->post('dk_kewarganegaraan_keluarga'));
		$input3['dk_pendidikan_keluarga'] = strtoupper($this->input->post('dk_pendidikan_keluarga'));
		$input3['dk_nama_ayah'] = strtoupper($this->input->post('dk_nama_ayah'));
		$input3['dk_tanggal_lahir_ayah'] = strtoupper($this->input->post('dk_tanggal_lahir_ayah'));
		$input3['dk_tempat_lahir_ayah'] = strtoupper($this->input->post('dk_tempat_lahir_ayah'));
		$input3['dk_jenis_kelamin_ayah'] = "Laki - Laki";
		$input3['dk_pekerjaan_ayah'] = strtoupper($this->input->post('dk_pekerjaan_ayah'));
		$input3['dk_pendidikan_ayah'] = strtoupper($this->input->post('dk_pendidikan_ayah'));
		$input3['dk_nama_ibu'] = strtoupper($this->input->post('dk_nama_ibu'));
		$input3['dk_tanggal_lahir_ibu'] = $this->input->post('dk_tanggal_lahir_ibu');
		$input3['dk_tempat_lahir_ibu'] = strtoupper($this->input->post('dk_tempat_lahir_ibu'));
		$input3['dk_jenis_kelamin_ibu'] = "Perempuan";
		$input3['dk_pekerjaan_ibu'] = strtoupper($this->input->post('dk_pekerjaan_ibu'));
		$input3['dk_pendidikan_ibu'] = strtoupper($this->input->post('dk_pendidikan_ibu'));

		$simpan3 = $this->m_data->insert_data('data_keluarga', $input3);
		// redirect('c_kandidat');
		// ------------------ DATA KELUARGA ANAK ------------------//

		$dka_id = $this->input->post('dka_id');
		$di_no_ktp = $this->input->post('di_no_ktp');
		$dka_urutan_anak = $this->input->post('dka_urutan_anak');
		$dka_nama_anak = $this->input->post('dka_nama_anak');
		$dka_no_ktp_anak = $this->input->post('dka_no_ktp_anak');
		$dka_tanggal_lahir_anak = $this->input->post('dka_tanggal_lahir_anak');
		$dka_tempat_lahir_anak = strtoupper($this->input->post('dka_tempat_lahir_anak'));
		$dka_gol_darah_anak = $this->input->post('dka_gol_darah_anak');
		$dka_agama_anak = strtoupper($this->input->post('dka_agama_anak'));
		$dka_pendidikan_anak = strtoupper($this->input->post('dka_pendidikan_anak'));

		if ($dka_nama_anak != null) {
			for ($i = 0; $i < count($dka_nama_anak); $i++) {
				$input4['di_no_ktp'] = $di_no_ktp;
				$input4['dka_urutan_anak'] = $dka_urutan_anak[$i];
				$input4['dka_nama_anak'] = strtoupper($dka_nama_anak[$i]);
				$input4['dka_no_ktp_anak'] = $dka_no_ktp_anak[$i];
				$input4['dka_tanggal_lahir_anak'] = $dka_tanggal_lahir_anak[$i];
				$input4['dka_tempat_lahir_anak'] = $dka_tempat_lahir_anak[$i];
				$input4['dka_gol_darah_anak'] = $dka_gol_darah_anak[$i];
				$input4['dka_agama_anak'] = $dka_agama_anak[$i];
				$input4['dka_pendidikan_anak'] = $dka_pendidikan_anak[$i];
				$input4['id_user'] = $_SESSION['id'];

				$simpan4 = $this->m_data->insert_data('data_keluarga_anak', $input4);
			}
		} else {
		}

		// ------------------ DATA KELUARGA SAUDARA ------------------//

		$dks_id = $this->input->post('dks_id');
		$di_no_ktp = $this->input->post('di_no_ktp');
		$dks_urutan_saudara = $this->input->post('dks_urutan_saudara');
		$dks_nama_saudara = $this->input->post('dks_nama_saudara');
		$dks_tanggal_lahir_saudara = $this->input->post('dks_tanggal_lahir_saudara');
		$dks_jenis_kelamin_saudara = $this->input->post('dks_jenis_kelamin_saudara');
		$dks_pekerjaan_saudara = $this->input->post('dks_pekerjaan_saudara');
		$dks_pendidikan_saudara = $this->input->post('dks_pendidikan_saudara');

		for ($i = 0; $i < count($dks_nama_saudara); $i++) {
			$input5['di_no_ktp'] = $di_no_ktp;
			$input5['dks_urutan_saudara'] = strtoupper($dks_urutan_saudara[$i]);
			$input5['dks_nama_saudara'] = strtoupper($dks_nama_saudara[$i]);
			$input5['dks_tanggal_lahir_saudara'] = $dks_tanggal_lahir_saudara[$i];
			$input5['dks_jenis_kelamin_saudara'] = $dks_jenis_kelamin_saudara[$i];
			$input5['dks_pekerjaan_saudara'] = $dks_pekerjaan_saudara[$i];
			$input5['dks_pendidikan_saudara'] = strtoupper($dks_pendidikan_saudara[$i]);
			$input5['id_user'] = $_SESSION['id'];

			$simpan5 = $this->m_data->insert_data('data_keluarga_saudara', $input5);
		}

		// ------------------ DATA KELUARGA DARURAT ------------------//

		$input6['dkd_id'] = $this->input->post('dkd_id');
		$input6['id_user'] = $this->input->post('id');
		$input6['di_no_ktp'] = $this->input->post('di_no_ktp');
		$input6['dkd_nama_kontak_darurat'] = strtoupper($this->input->post('dkd_nama_kontak_darurat'));
		$input6['dkd_nohp_kontak_darurat'] = $this->input->post('dkd_nohp_kontak_darurat');
		$input6['dkd_alamat_kontak_darurat'] = strtoupper($this->input->post('dkd_alamat_kontak_darurat'));
		$input6['hubungan'] = strtoupper($this->input->post('hubungan'));


		$simpan6 = $this->m_data->insert_data('data_keluarga_darurat', $input6);
	}

	// ------------------ DATA PENDIDIKAN ------------------//

	public function tambah_biodata4()
	{
		if (!empty($this->input->post('dp_status_sma'))) {
			$input7['dp_id'] = $this->input->post('dp_id');
			$input7['id_user'] = $this->input->post('id');
			$input7['di_no_ktp'] = $this->input->post('di_no_ktp');
			$input7['di_nama_lengkap'] = $this->input->post('di_nama_lengkap');
			$input7['dp_status_sd'] = $this->input->post('dp_status_sd');
			$input7['dp_nama_sd'] = $this->input->post('dp_nama_sd');
			$input7['dp_tahun_sd_mulai'] = $this->input->post('dp_tahun_sd_mulai');
			$input7['dp_tahun_sd_selesai'] = $this->input->post('dp_tahun_sd_selesai');
			$input7['dp_keterangan_sd'] = $this->input->post('dp_keterangan_sd');
			$input7['dp_nilai_sd'] = $this->input->post('dp_nilai_sd');
			$input7['dp_status_smp'] = $this->input->post('dp_status_smp');
			$input7['dp_nama_smp'] = $this->input->post('dp_nama_smp');
			$input7['dp_tahun_smp_mulai'] = $this->input->post('dp_tahun_smp_mulai');
			$input7['dp_tahun_smp_selesai'] = $this->input->post('dp_tahun_smp_selesai');
			$input7['dp_keterangan_smp'] = $this->input->post('dp_keterangan_smp');
			$input7['dp_nilai_smp'] = $this->input->post('dp_nilai_smp');
			$input7['dp_status_sma'] = $this->input->post('dp_status_sma');
			$input7['dp_nama_sma'] = strtoupper($this->input->post('dp_nama_sma'));
			$input7['dp_penjurusan_sma'] = strtoupper($this->input->post('dp_penjurusan_sma'));
			$input7['dp_tahun_sma_mulai'] = $this->input->post('dp_tahun_sma_mulai');
			$input7['dp_tahun_sma_selesai'] = $this->input->post('dp_tahun_sma_selesai');
			$input7['dp_keterangan_sma'] = strtoupper($this->input->post('dp_keterangan_sma'));
			$input7['dp_nilai_sma'] = $this->input->post('dp_nilai_sma');
			$input7['dp_no_ijazah_sma'] = $this->input->post('dp_no_ijazah_sma');
			$input7['dp_nama_st'] = strtoupper($this->input->post('dp_nama_st'));
			$input7['dp_jurusan_st'] = strtoupper($this->input->post('dp_jurusan_st'));
			$input7['dp_tahun_st_mulai'] = $this->input->post('dp_tahun_st_mulai');
			$input7['dp_tahun_st_selesai'] = $this->input->post('dp_tahun_st_selesai');
			$input7['dp_keterangan_st'] = strtoupper($this->input->post('dp_keterangan_st'));
			$input7['dp_ipk_st'] = $this->input->post('dp_ipk_st');
			$input7['dp_tingkat_st'] = $this->input->post('dp_tingkat_st');
			$input7['dp_no_ijazah_st'] = $this->input->post('dp_no_ijazah_st');
			$input7['dp_nama_s1'] = strtoupper($this->input->post('dp_nama_s1'));
			$input7['dp_jurusan_s1'] = $this->input->post('dp_jurusan_s1');
			$input7['dp_tahun_s1_mulai'] = $this->input->post('dp_tahun_s1_mulai');
			$input7['dp_tahun_s1_selesai'] = $this->input->post('dp_tahun_s1_selesai');
			$input7['dp_keterangan_s1'] = strtoupper($this->input->post('dp_keterangan_s1'));
			$input7['dp_ipk_s1'] = $this->input->post('dp_ipk_s1');
			$input7['dp_no_ijazah_s1'] = $this->input->post('dp_no_ijazah_s1');
			$input7['dp_nama_s2'] = strtoupper($this->input->post('dp_nama_s2'));
			$input7['dp_jurusan_s2'] = $this->input->post('dp_jurusan_s2');
			$input7['dp_tahun_s2_mulai'] = $this->input->post('dp_tahun_s2_mulai');
			$input7['dp_tahun_s2_selesai'] = $this->input->post('dp_tahun_s2_selesai');
			$input7['dp_keterangan_s2'] = strtoupper($this->input->post('dp_keterangan_s2'));
			$input7['dp_ipk_s2'] = $this->input->post('dp_ipk_s2');
			$input7['dp_no_ijazah_s2'] = $this->input->post('dp_no_ijazah_s2');
			$input7['dp_nama_s3'] = strtoupper($this->input->post('dp_nama_s3'));
			$input7['dp_jurusan_s3'] = strtoupper($this->input->post('dp_jurusan_s3'));
			$input7['dp_tahun_s3_mulai'] = $this->input->post('dp_tahun_s3_mulai');
			$input7['dp_tahun_s3_selesai'] = $this->input->post('dp_tahun_s3_selesai');
			$input7['dp_keterangan_s3'] = strtoupper($this->input->post('dp_ket_s3'));
			$input7['dp_ipk_s3'] = $this->input->post('dp_ipk_s3');
			$input7['dp_no_ijazah_s3'] = $this->input->post('dp_no_ijazah_s3');
		}

		// ------------------ FOTO IJAZAH SMA ------------------//

		if (!empty($_FILES['dp_foto_ijazah_sma']['name'])) {
			$path = 'biodata_pelamar/data_pendidikan/ijazah_sma';
			$name = 'dp_foto_ijazah_sma';
			$pecah = explode(".", $_FILES['dp_foto_ijazah_sma']['name']);
			$ext = end($pecah);
			$upload_ijazah_sma = url_title(strtolower($_SESSION['id'] . '_' . $input7['dp_no_ijazah_sma'])) . '.' . $ext;

			$upload = $this->m_data->upload_biodata($path, $name, $upload_ijazah_sma);
			$input7['dp_foto_ijazah_sma'] = $upload_ijazah_sma;
		} else {
			$input7['dp_foto_ijazah_sma'] = '';
		}

		// ------------------ FOTO IJAZAH DIPLOMA ------------------//

		if (!empty($_FILES['dp_foto_ijazah_st']['name'])) {
			$path = 'biodata_pelamar/data_pendidikan/ijazah_diploma';
			$name = 'dp_foto_ijazah_st';
			$pecah = explode(".", $_FILES['dp_foto_ijazah_st']['name']);
			$ext = end($pecah);
			$upload_ijazah_st = url_title(strtolower($_SESSION['id'] . '_' . $input7['dp_no_ijazah_st'])) . '.' . $ext;

			$upload = $this->m_data->upload_biodata($path, $name, $upload_ijazah_st);
			$input7['dp_foto_ijazah_st'] = $upload_ijazah_st;
		} else {
			$input7['dp_foto_ijazah_st'] = '';
		}

		// ------------------ FOTO IJAZAH S1 ------------------//

		if (!empty($_FILES['dp_foto_ijazah_s1']['name'])) {
			$path = 'biodata_pelamar/data_pendidikan/ijazah_strata1';
			$name = 'dp_foto_ijazah_s1';
			$pecah = explode(".", $_FILES['dp_foto_ijazah_s1']['name']);
			$ext = end($pecah);
			$upload_ijazah_s1 = url_title(strtolower($input7['di_nama_lengkap'] . '_' . $input7['dp_no_ijazah_s1'])) . '.' . $ext;

			$upload = $this->m_data->upload_biodata($path, $name, $upload_ijazah_s1);
			$input7['dp_foto_ijazah_s1'] = $upload_ijazah_s1;
		} else {
			$input7['dp_foto_ijazah_s1'] = '';
		}

		// ------------------ FOTO IJAZAH S2 ------------------//

		if (!empty($_FILES['dp_foto_ijazah_s2']['name'])) {
			$path = 'biodata_pelamar/data_pendidikan/ijazah_strata2';
			$name = 'dp_foto_ijazah_s2';
			$pecah = explode(".", $_FILES['dp_foto_ijazah_s2']['name']);
			$ext = end($pecah);
			$upload_ijazah_s2 = url_title(strtolower($_SESSION['id'] . '_' . $input7['dp_no_ijazah_s2'])) . '.' . $ext;

			$upload = $this->m_data->upload_biodata($path, $name, $upload_ijazah_s2);
			$input7['dp_foto_ijazah_s2'] = $upload_ijazah_s2;
		} else {
			$input7['dp_foto_ijazah_s2'] = '';
		}

		// ------------------ FOTO IJAZAH S3 ------------------//

		if (!empty($_FILES['dp_foto_ijazah_s3']['name'])) {
			$path = 'biodata_pelamar/data_pendidikan/ijazah_strata3';
			$name = 'dp_foto_ijazah_s3';
			$pecah = explode(".", $_FILES['dp_foto_ijazah_s3']['name']);
			$ext = end($pecah);
			$upload_ijazah_s3 = url_title(strtolower($_SESSION['id'] . '_' . $input7['dp_no_ijazah_s3'])) . '.' . $ext;

			$upload = $this->m_data->upload_biodata($path, $name, $upload_ijazah_s3);
			$input7['dp_foto_ijazah_s3'] = $upload_ijazah_s3;
		} else {
			$input7['dp_foto_ijazah_s3'] = '';
		}

		$simpan7 = $this->m_data->insert_data('data_pendidikan', $input7);
	}

	// // ------------------ DATA PELATIHAN ------------------//
	public function tambah_biodata5()
	{
		if (!empty($this->input->post('dpl_nama_pelatihan'))) {
			// $dpl_id = $this->input->post('dpl_id');
			$id = $this->input->post('id_user');
			$di_no_ktp = $this->input->post('di_no_ktp');
			$dpl_nama_pelatihan = $this->input->post('dpl_nama_pelatihan');
			$dpl_judul_pelatihan = $this->input->post('dpl_judul_pelatihan');
			$dpl_tahun_pelatihan = $this->input->post('dpl_tahun_pelatihan');
			$dpl_tempat_pelatihan = $this->input->post('dpl_tempat_pelatihan');
			$dpl_ket_pelatihan = $this->input->post('dpl_ket_pelatihan');

			for ($i = 0; $i < count($dpl_nama_pelatihan); $i++) {
				$input8['di_no_ktp'] = $di_no_ktp;
				$input8['id_user'] = $id;
				$input8['dpl_nama_pelatihan'] = strtoupper($dpl_nama_pelatihan[$i]);
				$input8['dpl_judul_pelatihan'] = strtoupper($dpl_judul_pelatihan[$i]);
				$input8['dpl_tahun_pelatihan'] = strtoupper($dpl_tahun_pelatihan[$i]);
				$input8['dpl_tempat_pelatihan'] = strtoupper($dpl_tempat_pelatihan[$i]);
				$input8['dpl_ket_pelatihan'] = strtoupper($dpl_ket_pelatihan[$i]);

				// var_dump($input8);
				// die;
				$simpan8 = $this->m_data->insert_data('data_pelatihan', $input8);
			}
		}
	}

	// ------------------ DATA BAHASA ------------------//

	public function tambah_biodata6()
	{
		if (!empty($this->input->post('db_nama_bahasa'))) {
			$db_id = $this->input->post('db_id');
			$id = $this->input->post('id');
			$di_no_ktp = $this->input->post('di_no_ktp');
			$db_nama_bahasa = $this->input->post('db_nama_bahasa');
			$db_lisan = $this->input->post('db_lisan');
			$db_menulis = $this->input->post('db_menulis');
			$db_membaca = $this->input->post('db_membaca');

			for ($i = 0; $i < count($db_nama_bahasa); $i++) {
				$input9['di_no_ktp'] = $di_no_ktp;
				$input9['id_user'] = $id;
				$input9['db_nama_bahasa'] = strtoupper($db_nama_bahasa[$i]);
				$input9['db_lisan'] = $db_lisan[$i];
				$input9['db_menulis'] = $db_menulis[$i];
				$input9['db_membaca'] = $db_membaca[$i];

				$simpan9 = $this->m_data->insert_data('data_bahasa', $input9);
			}
		}
	}

	// ------------------ DATA KEAHLIAN ------------------//

	public function tambah_biodata7()
	{
		// $input10['dkn_id'] = $this->input->post('dkn_id');
		$input10['id_user'] = $this->input->post('id');
		// $input10['di_no_ktp'] = $this->input->post('di_no_ktp');
		$input10['dkn_kelebihan'] = strtoupper($this->input->post('dkn_kelebihan'));
		$input10['dkn_kekurangan'] = strtoupper($this->input->post('dkn_kekurangan'));
		// var_dump($input10);
		// die;
		$simpan10 = $this->m_data->insert_data('data_keahlian', $input10);
		// redirect("c_id/editbiodata");

	}

	// ------------------ DATA HOBI ------------------//

	public function tambah_biodata8()
	{
		if (!empty($this->input->post('dh_ket_hobi_1'))) {
			$input11['dh_id'] = $this->input->post('dh_id');
			$input11['id_user'] = $this->input->post('id');
			$input11['di_no_ktp'] = $this->input->post('di_no_ktp');
			$input11['dh_ket_hobi_1'] = strtoupper($this->input->post('dh_ket_hobi_1'));
			$input11['dh_ket_hobi_2'] = strtoupper($this->input->post('dh_ket_hobi_2'));
			$input11['dh_ket_hobi_3'] = strtoupper($this->input->post('dh_ket_hobi_3'));

			$simpan11 = $this->m_data->insert_data('data_hobi', $input11);
		}
	}

	// ------------------ DATA PENGALAMAN KERJA ------------------//
	public function tambah_biodata9()
	{
		if (!empty($this->input->post('dpk_nama_perusahaan'))) {
			// $dpk_id = $this->input->post('dpk_id');
			$id = $this->input->post('id_user');
			$di_no_ktp = $this->input->post('di_no_ktp');
			$di_nama_lengkap = $this->input->post('di_nama_lengkap');
			$dpk_nama_perusahaan = $this->input->post('dpk_nama_perusahaan');
			$dpk_jabatan_awal = $this->input->post('dpk_jabatan_awal');
			$dpk_tanggal_mulai_awal = $this->input->post('dpk_tanggal_mulai_awal');
			$dpk_tanggal_selesai_awal = $this->input->post('dpk_tanggal_selesai_awal');
			$dpk_tugas_tanggung_jawab_awal = $this->input->post('dpk_tugas_tanggung_jawab_awal');
			$dpk_jabatan_akhir = $this->input->post('dpk_jabatan_akhir');
			$dpk_tanggal_mulai_akhir = $this->input->post('dpk_tanggal_mulai_akhir');
			$dpk_tanggal_selesai_akhir = $this->input->post('dpk_tanggal_selesai_akhir');
			$dpk_tugas_tanggung_jawab_akhir = $this->input->post('dpk_tugas_tanggung_jawab_akhir');
			$dpk_tahun_keluar = $this->input->post('dpk_tahun_keluar');
			$dpk_alasan_keluar = $this->input->post('dpk_alasan_keluar');
			$dpk_gaji_terakhir = $this->input->post('dpk_gaji_terakhir');
			$dpk_telp_perusahaan = $this->input->post('dpk_telp_perusahaan');
			$dpk_nama_atasan = $this->input->post('dpk_nama_atasan');
			$dpk_telp_atasan = $this->input->post('dpk_telp_atasan');


			for ($i = 0; $i < count($dpk_nama_perusahaan); $i++) {
				$input12['di_no_ktp'] = $di_no_ktp;
				$input12['id_user'] = $id;
				$input12['di_nama_lengkap'] = $di_nama_lengkap;
				$input12['dpk_nama_perusahaan'] = strtoupper($dpk_nama_perusahaan[$i]);
				$input12['dpk_jabatan_awal'] = strtoupper($dpk_jabatan_awal[$i]);
				$input12['dpk_tanggal_mulai_awal'] = $dpk_tanggal_mulai_awal[$i];
				$input12['dpk_tanggal_selesai_awal'] = $dpk_tanggal_selesai_awal[$i];
				$input12['dpk_tugas_tanggung_jawab_awal'] = strtoupper($dpk_tugas_tanggung_jawab_awal[$i]);
				$input12['dpk_jabatan_akhir'] = strtoupper($dpk_jabatan_akhir[$i]);
				$input12['dpk_tanggal_mulai_akhir'] = $dpk_tanggal_mulai_akhir[$i];
				$input12['dpk_tanggal_selesai_akhir'] = $dpk_tanggal_selesai_akhir[$i];
				$input12['dpk_tugas_tanggung_jawab_akhir'] = strtoupper($dpk_tugas_tanggung_jawab_akhir[$i]);
				$input12['dpk_tahun_keluar'] = strtoupper($dpk_tahun_keluar[$i]);
				$input12['dpk_alasan_keluar'] = strtoupper($dpk_alasan_keluar[$i]);
				$input12['dpk_gaji_terakhir'] = $dpk_gaji_terakhir[$i];
				$input12['dpk_telp_perusahaan'] = $dpk_telp_perusahaan[$i];
				$input12['dpk_nama_atasan'] = strtoupper($dpk_nama_atasan[$i]);
				$input12['dpk_telp_atasan'] = $dpk_telp_atasan[$i];

				if (!empty($_FILES['dpk_paklaring']['name'])) {
					$path = 'biodata_pelamar/data_pengalaman_kerja/paklaring';
					$name = 'dpk_paklaring';
					$pecah = explode(".", $_FILES['dpk_paklaring']['name']);
					$ext = end($pecah);
					$upload_paklaring = url_title(strtolower($input12['di_nama_lengkap'] . '_' . $input12['dpk_nama_perusahaan'])) . '.' . $ext;

					$upload = $this->m_data->upload_biodata($path, $name, $upload_paklaring);
					$input12['dpk_paklaring'] = $upload_paklaring;
				} else {
					$input12['dpk_paklaring'] = '';
				}


				// var_dump($input12);
				// echo $id;
				// die;
				$simpan12 = $this->m_data->insert_data('data_pengalaman_kerja', $input12);
			}
		}
	}

	// ------------------ DATA ORGANISASI ------------------//
	public function tambah_biodata10()
	{

		$do_id = $this->input->post('do_id');
		$id = $_SESSION['id'];
		$di_no_ktp = $this->input->post('di_no_ktp');
		$do_nama_organisasi = $this->input->post('do_nama_organisasi');
		$do_jabatan_awal_organisasi = $this->input->post('do_jabatan_awal_organisasi');
		$do_jabatan_akhir_organisasi = $this->input->post('do_jabatan_akhir_organisasi');
		$do_tahun_masuk_organisasi = $this->input->post('do_tahun_masuk_organisasi');
		$do_tahun_keluar_organisasi = $this->input->post('do_tahun_keluar_organisasi');
		$do_deskripsi_organisasi = $this->input->post('do_deskripsi_organisasi');

		for ($i = 0; $i < count($do_nama_organisasi); $i++) {
			$input13['di_no_ktp'] = $di_no_ktp;
			$input13['id_user'] = $id;
			$input13['do_nama_organisasi'] = strtoupper($do_nama_organisasi[$i]);
			$input13['do_jabatan_awal_organisasi'] = strtoupper($do_jabatan_awal_organisasi[$i]);
			$input13['do_jabatan_akhir_organisasi'] = strtoupper($do_jabatan_akhir_organisasi[$i]);
			$input13['do_tahun_masuk_organisasi'] = strtoupper($do_tahun_masuk_organisasi[$i]);
			$input13['do_tahun_keluar_organisasi'] = strtoupper($do_tahun_keluar_organisasi[$i]);
			$input13['do_deskripsi_organisasi'] = strtoupper($do_deskripsi_organisasi[$i]);


			$simpan13 = $this->m_data->insert_data('data_organisasi', $input13);
		}
	}
	// ------------------ DATA MINAT ------------------//
	public function tambah_biodata11()
	{
		if (!empty($this->input->post('dm_minat_1'))) {
			// $input14['dm_id'] = $this->input->post('dm_id');
			$input14['id_user'] = $this->input->post('id_user');
			// $input14['di_no_ktp'] = $this->input->post('di_no_ktp');
			$input14['dm_minat_1'] = strtoupper($this->input->post('dm_minat_1'));
			$input14['dm_minat_2'] = strtoupper($this->input->post('dm_minat_2'));
			$input14['dm_minat_3'] = strtoupper($this->input->post('dm_minat_3'));
			// var_dump($input14);
			// die;
			$simpan14 = $this->m_data->insert_data('data_minat', $input14);
		}
	}

	public function tambah_biodata12()
	{
		// $input15['captcha_id'] = $this->input->post('captcha_id');
		$input15['di_no_ktp'] = $this->input->post('di_no_ktp');
		$input15['captcha'] = $this->input->post('captcha');
		$type = $this->input->post('type');
		$input = $this->input->post('token_benar');

		if ($this->input->post('captcha') == $input) {

			$simpan15 = $this->m_data->insert_data('captcha', $input15);

			echo "data berhasil";


			redirect('c_id/caripekerjaan');
		} else {

			$this->session->set_flashdata('massage', '<div class="alert alert-danger" role="alert">Chapcha salah !</div>');

			redirect('c_kandidat');
		}




		// $this->debug($input15);

		// exit;

		// echo ("<script LANGUAGE='JavaScript'>
		// 	window.alert('Data berhasil disimpan.');
		// 	window.location.href='".base_url("C_id/caripekerjaan")."';
		// 	</script>");
	}



	public function tambah_datapsi()
	{
		// $input15['captcha_id'] = $this->input->post('captcha_id');
		$input15['di_no_ktp'] = $this->input->post('di_no_ktp');
		$input15['captcha'] = $this->input->post('captcha');
		$type = $this->input->post('type');
		$input = $this->input->post('token_benar');

		if ($this->input->post('captcha') == $input) {

			$simpan15 = $this->m_data->insert_data('captcha', $input15);

			echo "data berhasil";


			redirect("http://192.168.4.168/essay/soal/startsoaldisc.php");
		} else {

			$this->session->set_flashdata('massage', '<div class="alert alert-danger" role="alert">Chapcha salah !</div>');

			redirect('c_kandidat/datapsikotest');
		}




		// $this->debug($input15);

		// exit;

		// echo ("<script LANGUAGE='JavaScript'>
		// 	window.alert('Data berhasil disimpan.');
		// 	window.location.href='".base_url("C_id/caripekerjaan")."';
		// 	</script>");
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


	public function aksi_ubahPass()
	{


		$pass = md5($this->input->post("password"));
		$id = $this->input->post("email");

		// echo $pass;
		$data = array(

			"password" => $pass

		);

		$this->db->where("email", $id);
		$this->db->update("user_pelamar", $data);

		$this->session->set_flashdata('message', '<div class="alert alert-primary" role="alert">Password  telah diubah,silahkan login kembali</div>');


		redirect("c_id/login");
	}


	public function sendEmailpassword()
	{

		$email = $this->input->post("email");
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
		$this->email->subject('No-Reply - Lupa Password'); // Subjek email

		// Isi email dengan HTML yang lebih baik
		$message = '
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aktivasi Akun</title>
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
        .activation-link {
            display: inline-block;
            background-color: #007bff;
            color: #ffffff;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin-top: 20px;
        }
        .activation-link:hover {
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
            <h3>Reset Password</h3>
        </div>
		<div class="content">
			<p>Halo,</p>
			<p>Berikut adalah tautan untuk mengatur ulang password Anda:</p>
			<p>Silakan klik tombol di bawah ini untuk mengatur ulang password Anda. Tautan ini hanya berlaku untuk sementara, jadi pastikan untuk menggunakannya segera.</p>
            <a href="' . base_url() . 'c_id/ubah_password/' . urlencode($email) . '" class="activation-link">Atur Password</a>
			<p class="warning">Jika Anda tidak meminta reset password, harap abaikan email ini dan akun Anda tetap aman.</p>
			<p>Terima kasih,</p>
		</div>
        <div class="footer">
        </div>
    </div>
</body>
</html>';



		$this->email->message($message);

		// Kirim email
		$send = $this->email->send();


		// Cek apakah email berhasil dikirim
		if ($send) {
			$this->session->set_flashdata('message', '<div class="alert alert-primary" role="alert">Permintaan Reset Password Telah Dikirim, Silahkan Periksa Email Secara Berkala</div>');


			redirect("c_id/login");
		} else {
			echo "Gagal mengirim email. Coba lagi.";
		}
		// die;
	}



	public function ubah_password($email)
	{



		$data['idakun'] = urldecode($email);
		$this->load->view('ubahpass', $data);
	}

	public function forget_password()
	{
		$this->load->view('lupaPassword');
	}




	public function aksi_forgetpass()
	{


		$email = $this->input->post('send');

		$user = $this->db->query(" SELECT * FROM user_pelamar WHERE email ='$email'")->row();

		if ($user == null) {

			$this->session->set_flashdata('verify', '<div class="alert alert-danger" role="alert">Email salah / Belum terdaftar</div>');


			redirect("c_id/forget_password");
		}


		// die;



		$date = date("Y-m-d");
		// die;
		// echo $user->nama;
		// echo $user->email;
		$name = ucwords($user->nama);
		// die;
		$data = array(
			'email' => $email,
			'id_user' => $user->id,
			'submit_date' => $date,
			'name' => $name

		);




		$data_enkripsi = array(
			'enkripsi' => base64_encode($user->id),
			'id_user' => $user->id,
			'status' => 0

		);

		$this->db->insert('ubah_password', $data_enkripsi);


		$ch = curl_init('http://tvip.co.id/id/c_id/sendForget');
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		// curl_setopt($ch, CURLINFO_HEADER_OUT, true);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

		$result = curl_exec($ch);
		curl_close($ch);


		$this->session->set_flashdata('forget', '<div class="alert alert-success" role="alert">Silahkan cek Email anda untuk mendapatkan tautan password baru</div>');


		redirect("c_id/login");
	}


	public function test()
	{



		// $client = new Client([
		//                      'base_uri' => 'https://hrd.tvip.co.id/'
		//                       ]);

		//           $respon = $client->request('GET', "mobile_eis_2/depo.php");

		//              $depo = Json_decode($respon->getBody()->getContents(),true);

		//            $jmlh_depo = count($depo['data']);

		// echo $id;
		// die;

		// $curl = curl_init();
		// 	curl_setopt($curl, CURLOPT_URL,"http://hrd.tvip.co.id/rest_server/api/login/index?nik_baru=".$pewawancara);
		// 	curl_setopt($curl, CURLOPT_RETURNTRANSFER,1);
		// 	$result = curl_exec($curl);
		// 	curl_close($curl);

		// 	$result = json_decode($result, true);




		$config = array(
			'protocol'  => 'smtp',
			'smtp_host' => '192.168.15.100',
			'smtp_user' => 'hr.online@tvip.co.id',
			// 'smtp_pass' => 'TirtaVaria22',
			'smtp_port' => 25,
			'mailtype'  => 'html',
			'charset'   => 'utf-8',
			'newline'   => "\r\n"
		);

		// $this->email->initialize($config);
		$this->load->library('email', $config);


		$this->email->from('hr.onlie@tvip.co.id', 'no-reply');

		$this->email->to('suryana.saputra2002@gmail.com');

		$this->email->subject('Recruitment Team ');
		// $this->email->message('Click this link to verify you account : <a href="' . base_url() . 'auth/verify?email=' . $this->input->post('email') . '&token=' . urlencode($token) . '">Activate</a>');








		$this->email->message('tst');

		$this->email->send();
		$this->session->set_flashdata('massage', '<div class="alert alert-info" style="width:1250px;"> 
			<h4><strong> Success !</strong> Data berhasil dikirim.</h4> </div>');
		// redirect("c_interview/jadwalinterview");

		if ($this->email->send()) {
			return true;
		} else {
			echo $this->email->print_debugger();
			// die;
		}
	}
}


	// public function tambah_aksi()
	// {
	// 	$nama_lengkap = $this->input->post('cv_nama_lengkap');
	// 	$nomor_hp = $this->input->post('cv_nomor_hp');
	// 	$cekdata = $this->m_data->cekdata($nama_lengkap, $nomor_hp)->num_rows();	
	// 	if($cekdata > 0){

	// 	echo ("<script LANGUAGE='JavaScript'>
	// 		window.alert('Data sudah pernah di upload');
	// 		window.location.href='caripekerjaan';
	// 		</script>");
	// 	} 

	// 	else {

	// 	$cv_id = $this->input->post('cv_id');
	// 	$cv_nama_lengkap = $this->input->post('cv_nama_lengkap');
	// 	$cv_nomor_hp = $this->input->post('cv_nomor_hp');


	// 	$path = 'cv/cvpelamar/';
	// 	$name = 'cv_upload';
	// 	$pecah = explode(".", $_FILES['cv_upload']['name']);
	// 	$ext = end($pecah);
	// 	$rename = url_title(strtolower($cv_nama_lengkap.'_'.$cv_nomor_hp)).'.'.$ext;

	// 	$upload = $this->m_data->upload_cv($path, $name, $rename);
	// 	$add['cv_upload'] = $rename;	

	// 		$data = array(
	// 		'cv_id' => $cv_id,
	// 		'cv_nama_lengkap' => $cv_nama_lengkap,
	// 		'cv_nomor_hp' => $cv_nomor_hp,
	// 		'cv_upload' => $rename
	// 	);

	// 	$this->m_data->input_data($data,'cvpelamar');
	// 	echo ("<script LANGUAGE='JavaScript'>
	// 		window.alert('Data berhasil di upload');
	// 		window.location.href='caripekerjaan';
	// 		</script>");
	// 	}
	// }
