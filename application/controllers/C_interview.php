<?php
defined('BASEPATH') or exit('No direct script access allowed');
$autoload['time_zone'] = date_default_timezone_set('Asia/Jakarta');


use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Chart\Chart;
use PhpOffice\PhpSpreadsheet\Chart\DataSeries;
use PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues;
use PhpOffice\PhpSpreadsheet\Chart\Legend;
use PhpOffice\PhpSpreadsheet\Chart\PlotArea;
use PhpOffice\PhpSpreadsheet\Chart\Title;


require 'vendor/autoload.php';

use GuzzleHttp\Client;

class c_interview extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		require APPPATH . 'libraries/phpmailer/src/Exception.php';
		require APPPATH . 'libraries/phpmailer/src/PHPMailer.php';
		require APPPATH . 'libraries/phpmailer/src/SMTP.php';
		// $this->API = "http://10.12.0.220/rest_server";
		$this->load->library('curl');
		$client2 = new Client([
			'base_uri' => 'https://hrd.tvip.co.id/'
		]);

		$this->load->model('m_data');
		$this->load->model('M_psikotest');
		if (!isset($_SESSION['username']))
			redirect('login');
	}

	public function history()
	{

		$data['interview'] = $this->m_data->history()->result();
		$this->load->view('history', $data);
	}
	public function hasilInterview()
	{

		$data['interview'] = $this->m_data->hasilInterview()->result();
		$data['judul'] = 'Hasil Interview';
		$this->load->view('template/header', $data);
		$this->load->view('hasil_interview', $data);
		$this->load->view('template/footer', $data);
	}



	public function hasilInterviewFilter()
	{


		$status = $this->input->post("status");
		$data['interview'] = $this->m_data->hasilInterviewfilter($status)->result();
		$this->load->view('hasil_interview', $data);
	}





	// public function expired(){


	// 	$user = array(

	// 		'kesimpulan' => 4

	// 	);

	// 	$this->db->where('waktu', $tgl);
	// 	$this->db->update('hasil_interview', $user);

	// }

	public function pkwt()
	{

		$data['interview'] = $this->m_data->history()->result();
		$this->load->view('history', $data);
	}


	public function sendEmail()
	{

		$id = $this->input->post("email");


		$interview = $this->db->query("SELECT 
											 b.posisi
											, b.status
											, b.id_interview
											, b.no_ktp
											, b.status_send
											, b.nama_lengkap
											, b.tanggal_interview
											, b.jam_interview
											, b.lokasi_interview
											, b.nama_pewawancara_1
											, c.email
										FROM jadwal_interview b
										left join lamaran as a on b.id_lamaran = a.id
										LEFT JOIN user_pelamar c ON a.id_user = c.`id`
										WHERE c.email = '$id'")->row_array();

		$email = 'suryanasaputra185@gmail.com';
		$log = $interview['status_send'] + 1;
		$tanggal = date('d F Y', strtotime($interview['tanggal_interview']));
		$jam = $interview["jam_interview"];
		$link = $this->input->post("link");
		$posisi = $interview['posisi'];
		$pewawancara = $interview["nama_pewawancara_1"];
		$lokasi = $interview['lokasi_interview'];
		$user = array(
			'status_send' => $log
		);
		// echo var_dump($interview);

		$this->db->where('id_interview', $interview['id_interview']);
		$this->db->update('jadwal_interview', $user);

		// if ($link == null) {

		// 	$mailContent = "<h3>Selamat Siang,</h3> 
		// <br>
		// 	<p style='text-align:left;'><b>PT. Tirta Varia Inti Pratama</b></b> adalah perusahaan yang bergerak dibidang Distributor Air Minum Dalam Kemasan (AQUA dan VIT) yang sudah berdiri selama 17 tahun, dan mempunyai 17 depo (Branch) yang terbagi di area Jakarta, Tangerang, dan Banten. Serta telah menjadi perusahaan distributor berstandar International dengan memperoleh sertifikat ISO 9001:2015 oleh sertifikat SGS. Produk yang kami distribusikan antara lain ; AQUA, VIT, MIZONE, VIT LEVITE.</p>
		// 	<p>Setelah mereview CV anda, dengan ini kami mengundang anda untuk menghadiri proses Interview , pada  :</p>
		// 	<table border='0px'>
		// 		<tr>
		// 		<td>Tanggal </td>
		// 		<td> : {$tanggal}</td>
		// 		</tr>
		// 	</table>		
		// 	<table border='0px'>
		// 		<tr>
		// 		<td>Jam</td>
		// 		<td> :  {$jam}
		// 		</td>
		// 		</tr>
		// 	</table>		
		// 	<table border='0px'>
		// 		<tr>
		// 		<td>Bertemu</td>
		// 		<td> : {$name} </td>
		// 		</tr>
		// 	</table>		

		// 	<table border='0px'>
		// 		<tr>
		// 		<td>Untuk posisi </td>
		// 		<td> : {$pos} </a></td>
		// 		</tr>
		// 	</table>	

		// 	<table border='0px'>
		// 		<tr>
		// 		<td>Tempat  </td>
		// 		<td> :  {$lokasi} </td>
		// 		</tr>
		// 	</table>		
		// 	<br>
		// 	 <p>Dokumen yang harus dibawa pada saat proses Interview :</p>
		// 	 <ul>
		// 	 <li> E- KTP </li>

		// 	 <li> CV Lengkap dan Surat Lamaran </li>

		// 	 <li> Alat Tulis </li>

		// 	 <li> Photocopy kartu keluarga </li>

		// 	 <li> Biodata Karyawan (Terlampir 4 Lembar), Di Print dan dibawa pada saat proses Interview </li>
		// 	<p>Demikian kami sampaikan, kami tunggu konfirmasi dan kehadirannya, terimakasih.</p>
		// 	<br>
		// 	<p>
		// 	Recruitment Team
		// 	<b>
		// 	<p>Kind Regards,</p>
		// 	<p>Human Resource Development</p>
		// 	<p>PT. TIRTA VARIA INTIPRATAMA</p>
		// 	<p>Jl. Kedoya Raya No. 1 Kebon Jeruk Jakarta Barat 11520</p>
		// 	<p>Telp. (021) 58353885, 58350104</p>
		// 	<p>Corp. Phone : 0817.9853.401 (Call Only)</p>
		// 	<br>
		// 	<p>SMS : 08179853400</p>
		// 	<p>Instagram : @recruitment.tvip</p>
		// 	<p>Twitter : @hrdtvip</p>
		// 	</br>
		// 	</p>
		// 	</b>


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




		// 	"; // isi email
		// } else {


		$mailContent = "<h3>Selamat Siang,</h3> 
		<br>
			<p>Setelah mereview CV anda, dengan ini kami mengundang anda untuk menghadiri proses Interview , pada  :</p>
			<table border='0px'>
				<tr>
				<td>Tanggal </td>
				<td> : {$tanggal}</td>
				</tr>
			</table>		
			<table border='0px'>
				<tr>
				<td>Jam</td>
				<td> :  {$jam}
				</td>
				</tr>
			</table>		
			<table border='0px'>
				<tr>
				<td>Link Google meet</td>
				<td> : {$link} </td>
				</tr>
			</table>		

			<table border='0px'>
				<tr>
				<td>Untuk posisi </td>
				<td> : {$posisi} </a></td>
				</tr>
			</table>	

			<table border='0px'>
				<tr>
				<td>Tempat  </td>
				<td> : Online </td>
				</tr>
			</table>		
			<br>

			<p>Demikian kami sampaikan, kami tunggu konfirmasi dan ketersediaanya, terimakasih.</p>
			<br>
			<p>
			Recruitment Team
			<b>
			<p>Kind Regards,</p>
			<p>Human Resource Development</p>
			<p>PT Teknologi Informatika Solusindo</p>

			</br>
			</p>
			</b>






			"; // isi email



		// }







		$this->email->message($mailContent);

		// Kirim email
		$send = $this->email->send();

		$this->session->set_flashdata('message', '<div class="alert alert-primary" role="alert">Email Sudah Terkirim</div>');

		redirect("c_interview/jadwalinterview");
	}



	public function cetak($fk)
	{

		$data['interview'] = $this->m_data->cetak($fk);
		// var_dump($data['interview']);
		// die;
		$this->load->view('cetak', $data);
	}

	public function send()
	{

		$data = array(
			'nama_lengkap' => $this->input->post('nama_lengkap'),
			'no_ktp' => $this->input->post('no_ktp'),
			'jam_pkwt' => $this->input->post('jam_pkwt'),
			'tanggal_pkwt' => $this->input->post('tanggal_pkwt'),
			'id_lamaran' => $this->input->post('id_lamaran'),
			'pembimbing' => "Bu laila"
		);


		$data_pkwt = array(
			// 'nama_lengkap' => $this->input->post('nama_lengkap'),
			'no_ktp' => $this->input->post('no_ktp'),
			'jam' => $this->input->post('jam_pkwt'),
			'tanggal' => $this->input->post('tanggal_pkwt'),
			// 'pembimbing' => "Bu laila"
		);
		// var_dump($data);


		$this->db->insert('pkwt', $data);
		// $this->db->insert('jadwal_pkwt', $data_pkwt);


		$nama_lengkap = $this->input->post('nama_lengkap');
		$no_ktp = $this->input->post('no_ktp');
		$jam_pkwt = $this->input->post('jam_pkwt');
		$tanggal_pkwt = $this->input->post('tanggal_pkwt');
		$pembimbing = $this->input->post('pembimbing');
		$id_lamaran = $this->input->post('id_lamaran');







		$data = $this->db->query("SELECT 
							 b.*
							, c.dd_email
				
							FROM data_induk f
							LEFT JOIN data_detail c ON f.id_user = c.`id_user`
							LEFT JOIN lamaran g ON g.id_user=f.id_user
							LEFT JOIN hasil_interview b ON b.id_lamaran=g.id
							WHERE b.id_lamaran = $id_lamaran ")->row_array();

		$d = $this->db->query("SELECT * from pkwt where no_ktp = '$no_ktp'")->row_array();

		// var_dump($data);
		// die;


		$email = $data['dd_email'];
		$posisi_kandidat = $data['posisi'];


		$client = new Client([
			'base_uri' => 'https://hrd.tvip.co.id/'
		]);

		$respon = $client->request('GET', "rest_server/master/jabatan/index?no_jabatan_karyawan=$posisi_kandidat", ['auth' => ['admin', 'Databa53']]);

		$result = Json_decode($respon->getBody()->getContents(), true);

		$log = $data['status_send_email'] + 1;

		$posisi = $result['data'][0]['jabatan_karyawan'];
		echo $email;
		// echo $id_lamaran; 
		// echo $log; 
		// die;

		$user = array(

			'status_send_email' => $log

		);

		$this->db->where('id_lamaran', $id_lamaran);
		$this->db->update('hasil_interview', $user);

		$pkwt = array(

			'jam' => $jam_pkwt,
			'tanggal' => date('d F Y', strtotime($tanggal_pkwt)),
			'email' => $email,
			'posisi' => $posisi


		);

		// $data = array(
		// 	'token' => $token,
		// 	'email' => $email

		// );




		$ch = curl_init('https://tvip.co.id/id/c_id/sendPkwt');
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		// curl_setopt($ch, CURLINFO_HEADER_OUT, true);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $pkwt);

		$result = curl_exec($ch);
		curl_close($ch);
		var_dump($result);


		// 		$config = array(
		// 			'protocol'  => 'smtp',
		// 			'smtp_host' => '192.168.15.100',
		// 			'smtp_user' => 'hr.online@tvip.co.id',
		// 			// 'smtp_pass' => 'TirtaVaria22',
		// 			'smtp_port' => 25,
		// 			'mailtype'  => 'html',
		// 			'charset'   => 'utf-8',
		// 			'newline'   => "\r\n"
		// 		);

		// 		// $this->email->initialize($config);
		// 		$this->load->library('email', $config);
		// 		$this->email->from('hr.onlie@tvip.co.id', 'no-reply');

		// 		$this->email->to($email);

		// 		$this->email->subject('Recruitment Team ');
		// 		// $this->email->message('Click this link to verify you account : <a href="' . base_url() . 'auth/verify?email=' . $this->input->post('email') . '&token=' . urlencode($token) . '">Activate</a>');



		// 		$mailContent = "
		//    <p>Selamat Pagi ,</p>

		// <p>Sehubungan dengan telah dilaksanakannya proses interview, maka dengan ini
		//     kami
		//     informasikan bahwa untuk proses selanjutnya adalah  Tandatangan Kontrak yang akan dilaksanakan pada :
		// </p>


		// <p>

		//     Hari & Tanggal : {$tanggal_pkwt}
		// </p>
		// <p>
		//     Jam : {$jam_pkwt}

		// </p>
		// <p>

		//     Bertemu : Ibu Nirmala

		// </p>

		// <p>
		//     Untuk Posisi :{$posisi}

		// </p>

		// <p>
		//     Tempat: 
		//     PT Tirta Varia Intipratama (Dist. AQUA)




		//     Jl. Kedoya Raya No.1, Kedoya Selatan - Jakarta Barat




		//     ( Dekat Kelurahan Kedoya Selatan / Metro TV )

		//     Telepon : 0817.9853.400/401 (XL Corp HRD)


		// </p>


		// <p>

		//     Dokumen yang harus dibawa pada saat proses Psikotest dan Tandatangan kontrak :
		// </p>
		// <p>
		//     1. E- KTP (Asli)
		// </p>
		// <p>
		//    2. Ijazah Pendidikan Terakhir / BPKB Kendaraan (Asli, untuk Jaminan) *Dipilih salah satunya
		// </p>
		// <p>
		//     3. Alat Tulis
		// </p>
		// <p>
		//     4. Photocopy KTP dan Kartu Keluarga (masing-masing 3 lembar)
		// </p>
		// <p>
		//     5. Photocopy NPWP dan Kartu BPJS (masing-masing 2 lembar) *Jika ada
		// </p>
		// <p>
		//     6. Photocopy Nomor Rekening BCA (2 lembar) *Jika ada
		// </p>
		// <p>
		//     7. Surat Keterangan Domisili RT dan RW (Asli dan Terbaru)
		// </p>
		// <p>
		//     8. Hasil test Antigen (Asli dan masih berlaku / 3 hari sejak dilakukan test)
		// </p>
		// <p>
		//     9. Fotokopi Sertifikat Vaksin (minimal dosis ke-1)
		// </p>

		// <p>
		//     Note Kehadiran:

		//     Mohon konfirmasi kehadirannya untuk membalas email ini.


		//     Demikian mengenai hal ini kami sampaikan, Kami tunggu kehadirannya. Terima kasih

		//     Kind Regards,
		//     Recruitment Team
		//     Human Resource Development
		//     PT. TIRTA VARIA INTIPRATAMA
		//     Jl. Kedoya Raya No. 1 Kebon Jeruk � Jakarta Barat 11520
		//     Telp. (021) 58353885, 58350104
		//     Corp. Phone : 0817.9853.401 (Call Only)

		//     SMS : 08179853400
		//     Instagram : @recruitment.tvip
		//     Twitter : @hrdtvip
		// </p>

		//    "; // isi email








		// 		$this->email->message($mailContent);
		// 		$this->email->send();

		$this->session->set_flashdata('massage', '<div class="alert alert-info" style="width:1250px;"> 
					<h4><strong> Success !</strong> Data berhasil dikirim.</h4> </div>');
		redirect("c_interview/hasilInterview");




		// 		if ($this->email->send()) {
		// 			return true;
		// 		} else {
		// 			echo $this->email->print_debugger();
		// 			die;
		// 		}
	}






	public function test_send()
	{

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

		$mail = $this->input->post('email');

		$this->email->from('hr.online@tvip.co.id', 'no-reply');

		$this->email->to("suryana.saputra2002@gmail.com");

		$this->email->subject('Perbaharui Kata Sandi Anda');
		// $this->email->message('Click this link to verify you account : <a href="' . base_url() . 'auth/verify?email=' . $this->input->post('email') . '&token=' . urlencode($token) . '">Activate</a>');
		$this->email->message('
			<h3>Kepada Yth. test </h3>
	<br>
			<p>Harap ubah kata sandi anda dengan benar, silahkan <a href="http://job.tvip.co.id/id/c_id/ubah_password/">Click Here</a> untuk merubah ulang kata sandi anda!</p>


			<h3> Hormat kami,</h3>
			<h3> PT. Tirta Varia Intipratama</h3>
		

	');


		if ($this->email->send()) {
			return true;
		} else {
			echo $this->email->print_debugger();
			die;
		}
	}



	public function jadwalinterview()
	{
		function namahari($tanggal)
		{

			$tgl = substr($tanggal, 8, 2);
			$bln = substr($tanggal, 5, 2);
			$thn = substr($tanggal, 0, 4);
			// $info=date('w', mktime(0,0,0,$bln,$tgl,$thn));

			// switch($info){
			//     case '0': return "Minggu"; break;
			//     case '1': return "Senin"; break;
			//     case '2': return "Selasa"; break;
			//     case '3': return "Rabu"; break;
			//     case '4': return "Kamis"; break;
			//     case '5': return "Jumat"; break;
			//     case '6': return "Sabtu"; break;
			// };

		}
		$data['interview'] = $this->m_data->jadwalinterview()->result();
		$data['judul'] = 'Jadwal Interview';
		$this->load->view('template/header', $data);
		$this->load->view('v_jadwalinterview', $data);
		$this->load->view('template/footer', $data);
	}

	public function interview($id)
	{

		$data['interview'] = $this->m_data->interview($id);
		// var_dump($data);
		// die;
		$data['id_lamaran'] = $data['interview']['id_lamaran'];
		$data['judul'] = 'Technical Interview';
		$this->load->view('Template/header');
		$this->load->view('interview', $data);
		$this->load->view('Template/footer');
	}
	public function interviewoff($id)
	{

		$data['interview'] = $this->m_data->interview($id);

		$data['id_lamaran'] = $data['interview']['id_lamaran'];
		$data['judul'] = 'Offering Interview';
		$this->load->view('Template/header');
		$this->load->view('interviewoff', $data);
		$this->load->view('Template/footer');
	}

	public function form_interview()
	{
		$status = 1;
		$f = $this->input->post('id');
		$id_jadwal = $this->input->post('id_jadwal');
		$fk = $this->input->post('no_ktp');
		$insert_lamaran = array(
			'status_lamaran' => $status,
		);



		$this->db->where('id', $this->input->post('id_lamaran'));
		$this->db->update('lamaran', $insert_lamaran);



		$insertjadwal = array(
			'status_lamaran' => $status,
		);



		$this->db->where('id', $this->input->post('id_lamaran'));
		$this->db->update('lamaran', $insert_lamaran);


		// $insert_lamaran = array(

		// 	'status_lamaran' => $status,



		// );



		// 	$this->db->where('id_lamaran', $this->input->post('id_lamaran'));
		// 	$this->db->update('lamaran', $insert_lamaran);





		$data = array(
			'posisi' => $this->input->post('posisi'),
			'id_user' => $f,
			'umur' => $this->input->post('usia'),
			'no_ktp' => $fk,
			'nama_lengkap' => $this->input->post('nama_lengkap'),
			'waktu' => $this->input->post('tanggal'),
			'nilai_pertama' => $this->input->post('exampleRadios'),
			'nilai_kedua' => $this->input->post('Radios'),
			'kelebihan' => $this->input->post('kelebihan'),
			'kekurangan' => $this->input->post('kekurangan'),
			'catatan_khusus' => $this->input->post('catatan_khusus'),
			'kesimpulan' => $this->input->post('custom'),
			'pewawancara_satu' => $this->input->post('pewawancara_satu'),
			'tanggal' => date("Y-m-d"),
			'id_lamaran' => 624,
			'id_jadwal' => $id_jadwal,
			'status'	=> 1,
		);


		$kesimpulan = $this->input->post('custom');

		if ($kesimpulan == 3) {


			$insert_lamaran = array(

				'status' => $status,



			);



			$this->db->where('id', $this->input->post('id_lamaran'));
			$this->db->update('lamaran', $insert_lamaran);
		}

		$this->db->insert('hasil_interview', $data);



		// $this->m_data->ubahStatus($fk,$insert);
		redirect('C_interview/jadwalinterview');
	}
	public function form_interviewofr()
	{
		$status = 1;
		$f = $this->input->post('id');
		$id_jadwal = $this->input->post('id_jadwal');
		$fk = $this->input->post('offering');
		$insert_lamaran = array(
			'status_lamaran' => $status,
		);



		$this->db->where('id', $this->input->post('id_lamaran'));
		$this->db->update('lamaran', $insert_lamaran);



		$insertjadwal = array(
			'status_lamaran' => $status,
		);



		$this->db->where('id', $this->input->post('id_lamaran'));
		$this->db->update('lamaran', $insert_lamaran);







		$data = array(
			'id_jadwal' => $id_jadwal,
			'offering' => $fk
		);



		$this->db->insert('offeringletter', $data);



		// $this->m_data->ubahStatus($fk,$insert);
		redirect('C_interview/jadwalinterview');
	}







	public function form_pkwt($id_lamaran)
	{

		$data['pkwt'] = $this->m_data->pkwt($id_lamaran);
		$data['no_ktp'] = $data['pkwt']->no_ktp;
		$data['seragam'] = $this->m_data->getseragam();
		// var_dump($data['pkwt']);
		// die;
		$this->load->view('pkwt', $data);
	}



	public function insert_pkwt()
	{


		ini_set('display_errors', 0);

		$no_ktp = $this->input->post('no_ktp');

		// $data_induk = $this->db->query(
		// 	"SELECT * from data_induk where di_no_ktp =$no_ktp"
		// )->row();

		$data_induk = $this->m_data->data_induk($no_ktp);

		$nama = $this->input->post("nama");
		$jabatan = $this->input->post("jabatan");
		$lokasi = $this->input->post("lokasi");
		$perusahaan = $this->input->post("perusahaan");
		$level = $this->input->post("level_struktur");
		$dept = $this->input->post("departement");
		$join = $this->input->post("join_date");
		$jam = $this->input->post("jam_kerja");
		$start = $this->input->post("start_date");
		$end = $this->input->post("end_date");
		$atasan = $this->input->post("atasan");
		$status = $this->input->post("status");




		$start = $this->input->post('start_date');
		$masa = $this->input->post('masa_kontrak');
		$seragam = $this->input->post('seragam');


		$id = $data_induk->id_user;
		$pos = $this->m_data->show_databyId($id)->row();

		$data_detail = $this->m_data->data_detail($no_ktp);

		// $data_detail = $this->db->query(
		// 	' SELECT * from data_detail where id_user =' . $id
		// )->row();


		$data_keluarga = $this->m_data->data_keluarga($no_ktp);
		$data_anak = $this->m_data->data_anak($no_ktp);

		// $data_keluarga = $this->db->query(
		// 	' SELECT * from data_keluarga where id_user =' . $id
		// )->row();

		// $data_anak = $this->db->query(
		// 	' SELECT * from data_keluarga_anak where id_user =' . $id
		// )->row();

		$data_darurat = $this->db->query(
			' SELECT * from data_keluarga_darurat where id_user =' . $id
		)->row();

		$data_saudara = $this->db->query(
			' SELECT * from data_keluarga_saudara where id_user =' . $id
		)->row();

		$data_minat = $this->db->query(
			' SELECT * from data_minat where id_user =' . $id
		)->row();

		$data_pendidikan = $this->db->query(
			' SELECT * from data_pendidikan where id_user =' . $id
		)->row();

		$data_pengalaman = $this->db->query(
			' SELECT * from data_pengalaman_kerja where id_user =' . $id
		)->row();

		$data_pelatihan = $this->db->query(
			' SELECT * from data_pelatihan where id_user =' . $id
		)->row();

		$data_bahasa = $this->db->query(
			' SELECT * from data_bahasa where id_user =' . $id
		)->row();

		$data_organisasi = $this->db->query(
			' SELECT * from data_organisasi where id_user =' . $id
		)->row();

		$data_hobi = $this->db->query(
			' SELECT * from data_hobi where id_user =' . $id
		)->row();


		$dept_atasan = $this->input->post("departement");
		$client = new Client([
			'base_uri' => 'https://hrd.tvip.co.id/'
		]);

		$respon = $client->request('GET', "rest_server/master/departement/index?departement_id=$dept_atasan", [
			'auth' => ['admin', 'Databa53'],
			'curl' => [
				CURLOPT_SSL_VERIFYPEER => false,
				CURLOPT_SSL_VERIFYHOST => false
			]
		]);

		$data_atasan_struktur = Json_decode($respon->getBody()->getContents(), true);

		$atasan_struktur = $data_atasan_struktur['data'][0]['nama_atasan'];

		$level = $this->input->post('level');



		$lokasi = $this->input->post("lokasi");
		$perusahaan = $this->input->post("perusahaan");
		// echo $test;

		$data_akhir = array(

			"status" => 4,


		);

		// $this->db->where("id", $this->input->post("id_lamaran"));
		// $this->db->update("lamaran", $data_akhir);


		$nik =  $lokasi . $perusahaan;


		$client = new Client([
			'base_uri' => 'https://hrd.tvip.co.id/'
		]);

		$respon = $client->request('GET', "rest_server/master/lokasi/index_lokasi?kode_nik_depo=$lokasi", [
			'auth' => ['admin', 'Databa53'],
			'curl' => [
				CURLOPT_SSL_VERIFYPEER => false,
				CURLOPT_SSL_VERIFYHOST => false
			]
		]);

		$nama_lokasi = Json_decode($respon->getBody()->getContents(), true);

		// 	echo $nama_lokasi['data'][0]['depo_nama'];
		// die;

		$client = new Client([
			'base_uri' => 'https://hrd.tvip.co.id/'
		]);

		$respon = $client->request('GET', "rest_server/master/Perusahaan/indexkode?kode_perusahaan=$perusahaan", [
			'auth' => ['admin', 'Databa53'],
			'curl' => [
				CURLOPT_SSL_VERIFYPEER => false,
				CURLOPT_SSL_VERIFYHOST => false
			]
		]);

		$perusahaan_nama = Json_decode($respon->getBody()->getContents(), true);

		// echo  $perusahaan_nama['data'][0]['kode_perusahaan'];
		// die;

		$client = new Client([
			'base_uri' => 'https://hrd.tvip.co.id/'
		]);

		$respon = $client->request('GET', "rest_server/master/karyawan/index?keyword=$nik", ['auth' => ['admin', 'Databa53'], 'curl' => [
			CURLOPT_SSL_VERIFYPEER => false,
			CURLOPT_SSL_VERIFYHOST => false
		]]);

		$atasan = Json_decode($respon->getBody()->getContents(), true);



		$nik_s =  $atasan['data'][0]["nik_baru"];
		$jmlh = substr($nik_s, 0, 8);
		$pertama = substr($jmlh, 5);
		$kedua = substr($jmlh, 0, 5);
		$adm = $pertama + 1;
		$mutasi = '00';
		// $ketiga = '0';
		$counter = 'HRIS' . $lokasi . $perusahaan . 'HRD';
		// echo $counter;
		// die;

		$client2 = new Client([
			'base_uri' => 'https://hrd.tvip.co.id/'
		]);

		$counterget = $client2->request(
			'GET',
			"rest_server/master/karyawan/index_noUrutPerId?szId=$counter",
			['auth' => ['admin', 'Databa53'], 'curl' => [
				CURLOPT_SSL_VERIFYPEER => false,
				CURLOPT_SSL_VERIFYHOST => false
			]]
		);

		$finalapi = Json_decode($counterget->getBody()->getContents(), true);
		// echo $finalapi['data'][0]['no_urut'];
		// die;
		$sumcounter = (int) $finalapi['data'][0]['no_urut'];


		// $insert_seragam = $client2->request(
		// 	'PUT',
		// 	'rest_server/master/karyawan/index_UpdateNoUrutPerId ',
		// 	[
		// 		'auth' => ['admin', 'Databa53'],
		// 		'form_params' => [
		// 			'szId' => $counter,
		// 			'intLastCounter' => $sumcounter

		// 		],
		// 		'curl' => [
		// 			CURLOPT_SSL_VERIFYPEER => false,
		// 			CURLOPT_SSL_VERIFYHOST => false
		// 		],
		// 	]
		// );

		// $ch = curl_init('https://hrd.tvip.co.id/rest_server/master/karyawan/index_UpdateNoUrutPerId ');
		// curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		// // curl_setopt($ch, CURLINFO_HEADER_OUT, true);
		// curl_setopt($ch, CURLOPT_POST, true);
		// curl_setopt($ch, CURLOPT_POSTFIELDS, $datasend);

		// $result = curl_exec($ch);
		// curl_close($ch);
		$response = $client2->request('PUT', 'rest_server/master/karyawan/index_UpdateNoUrutPerId', [
			'auth' => ['admin', 'Databa53'],
			'form_params' => [
				'szId' => $counter,
				'intLastCounter' => $sumcounter
			],
			'curl' => [
				CURLOPT_SSL_VERIFYPEER => false,
				CURLOPT_SSL_VERIFYHOST => false
			],
		]);
		// echo "Status Code: " . $response->getStatusCode() . "\n";
		// echo "Reason Phrase: " . $response->getReasonPhrase() . "\n";
		// echo "Response Body: " . $response->getBody() . "\n";


		$final = $kedua . $sumcounter . $mutasi;



		// var_dump($finalapi);
		// echo $final;
		// die;

		// echo $final;
		// die;

		$data_history = array(
			'no_ktp' =>  $this->input->post('no_ktp'),
			'nama_kandidat' => $data_induk->di_nama_lengkap,
			'jabatan' => $this->input->post('posisi_jabatan'),
			'lokasi' => $this->input->post('lokasi'),
			'perusahaan' => $this->input->post('perusahaan'),
			'level' => $this->input->post('level'),
			'departement' => $this->input->post("departement"),
			'join_date' =>  $this->input->post('join_date'),
			'jam_kerja' => $this->input->post('jam_kerja'),
			'start_date' => $this->input->post('start_date'),
			'masa_kontrak' => $this->input->post('masa_kontrak'),
			'status' =>  $this->input->post('status'),
			'nama_atasan' =>  $atasan_struktur,
		);

		// var_dump($data_history);
		// die;



		// $this->db->insert('history', $data_history);

		// die;
		$status_user = array(
			"status" => 4

		);
		// $this->db->where("id_lamaran", $this->input->post("id"));
		// $this->db->update('history', $data_history);

		$induk = array(
			'nik_baru'			=> $final,
			'nama_lengkap'       => $data_induk->di_nama_lengkap,
			'digit_ktp'      =>  $data_induk->di_no_ktp,
			'digit_npwp'      =>  $data_induk->di_no_npwp,
			'digit_kk'      =>  $data_induk->di_no_kk,
			'sim_a'      =>  $data_induk->di_no_sim_a,
			'sim_b'      =>  $data_induk->di_no_sim_b,
			'sim_b1'      =>  $data_induk->di_no_sim_b1,
			'sim_b1_umum'      =>  $data_induk->di_no_sim_b1_umum,
			'digit_bpjs_ket'      =>  $data_induk->di_no_bpjstk,
			'digit_bpjs_kes'      =>  $data_induk->di_no_bpjskes,
			'digit_bpjs_kes_suami_istri'      =>  $data_induk->di_no_bpjs_suami_istri,
			'digit_bpjs_kes_anak_ke_1'      =>  $data_induk->di_no_bpjs_anak_pertama,
			'digit_bpjs_kes_anak_ke_2'      =>  $data_induk->di_no_bpjs_anak_kedua,
			'digit_bpjs_kes_anak_ke_3'      =>  $data_induk->di_no_bpjs_anak_ketiga,

		);


		$name_emp =	 strtoupper($data_induk->di_nama_lengkap);



		$dept_id = $this->input->post("departement");


		$client = new Client([
			'base_uri' => 'https://hrd.tvip.co.id/'
		]);

		$respon = $client->request('GET', "rest_server/master/departement/index?departement_id=$dept_id", ['auth' => ['admin', 'Databa53']]);

		$dept_str = Json_decode($respon->getBody()->getContents(), true);

		$nama_dept = $dept_str['data'][0]['nama_departement'];

		// die;


		$level = $this->input->post('level');


		if ($level == 1) {

			$level_isi = "Operator";
		} elseif (
			$level == 2
		) {

			$level_isi = "Staff";
		} elseif (
			$level == 3
		) {

			$level_isi	= "Senior Staff";
		} elseif ($level == 4) {


			$level_isi =  "Junior SVP";
		} elseif ($level == 5) {

			$level_isi =  "SVP";
		} elseif (
			$level == 6
		) {

			$level_isi = "Senior SVP ";
		} elseif ($level == 7) {


			$level_isi = "Assisten manager";
		} elseif ($level == 8) {


			$level_isi = "Manager";
		} elseif (
			$level == 9
		) {

			$level_isi =  "Senior manager ";
		} elseif ($level == 10) {

			$level_isi =  "Direksi";
		}

		if (
			$masa == 121
		) {

			// 4 bulan 
			$end_date =	date(
				'Y-m-d',
				strtotime('+4 month', strtotime($start))
			);

			$end_date_final =	date('Y-m-d', strtotime('-1 days', strtotime($end_date)));


			// echo $end_date;

		}

		if (
			$masa == 181
		) {

			// 4 bulan 
			$end_date =	date(
				'Y-m-d',
				strtotime('+6 month', strtotime($start))
			);
			$end_date_final =	date('Y-m-d', strtotime('-1 days', strtotime($end_date)));


			// echo $end_date;

		}

		if ($masa == 364) {

			// 4 bulan 
			$end_date =	date(
				'Y-m-d',
				strtotime('+12 month', strtotime($start))
			);
			$end_date_final =	date('Y-m-d', strtotime('-1 days', strtotime($end_date)));

			// echo $end_date;

		}

		if (
			$masa == 546
		) {

			// 4 bulan 
			$end_date =	date(
				'Y-m-d',
				strtotime('+18 month', strtotime($start))
			);
			$end_date_final =	date('Y-m-d', strtotime('-1 days', strtotime($end_date)));

			// echo $end_date;

		}

		if (
			$masa == 729
		) {

			// 4 bulan 
			$end_date =	date(
				'Y-m-d',
				strtotime('+24 month', strtotime($start))
			);
			$end_date_final =	date('Y-m-d', strtotime('-1 days', strtotime($end_date)));

			// echo $end_date;

		}


		if (
			$perusahaan == 00 or $perusahaan == 01 or $perusahaan ==  99 or $perusahaan == 98
		) {


			$client = new Client([
				'base_uri' => 'https://hrd.tvip.co.id/'
			]);

			$respon = $client->request(
				'GET',
				"rest_server/api/nomor_pengajuan/index_kontrak",
				['auth' => ['admin', 'Databa53'], 'curl' => [
					CURLOPT_SSL_VERIFYPEER => false,
					CURLOPT_SSL_VERIFYHOST => false
				]]
			);

			$no_urut = Json_decode($respon->getBody()->getContents(), true);

			$urut_no = ('000' . $no_urut['data'][0]['no_urut']) + 1;
		} else {

			$urut_no = null;
		}

		if ($this->input->post('perusahaan') == 01 or $this->input->post('perusahaan') == 00 or $this->input->post('perusahaan') == 17 or $this->input->post('perusahaan') == 18) {


			$client = new Client([
				'base_uri' => 'https://hrd.tvip.co.id/'
			]);
			// $insert =  $this->curl->simple_post($this->API.'/master/karyawan/index_induk', $induk, array(CURLOPT_BUFFERSIZE => 15)); 
			$insert_induk = $client->request('POST', 'rest_server/master/karyawan/index_kontrak', [
				'auth' => ['admin', 'Databa53'],
				'curl' => [
					CURLOPT_SSL_VERIFYPEER => false,
					CURLOPT_SSL_VERIFYHOST => false
				],
				'form_params' => [
					'nik_baru'			=> $final,
					'no_urut'       => $urut_no,
					'kontrak'      =>  1,
					'tanggal_kontrak'      =>  $start,
					'start_date'      =>  $start,
					'end_date'      =>  $end_date_final

				]
			]);

			$form_params = array(
				'nik_baru'			=> $final,
				'no_urut'       => $urut_no,
				'kontrak'      =>  1,
				'tanggal_kontrak'      =>  $start,
				'start_date'      =>  $start,
				'end_date'      =>  $end_date_final
			);

			// var_dump($form_params);
			// die;
		} else {


			echo "tidak masuk";
			die;
		}









		// echo $final;
		// echo $name_emp;

		// die;


		$client = new Client([
			'base_uri' => 'https://hrd.tvip.co.id/'
		]);
		$client2 = new Client([
			'base_uri' => 'https://hrd.tvip.co.id/'
		]);

		$respon = $client->request('GET', "rest_server/master/departement/index", ['auth' => ['admin', 'Databa53'], 'curl' => [
			CURLOPT_SSL_VERIFYPEER => false,
			CURLOPT_SSL_VERIFYHOST => false
		]]);

		$data_atasan = Json_decode($respon->getBody()->getContents(), true);


		$respon2 = $client2->request('GET', "rest_server/master/karyawan/index_idSeragam", ['auth' => ['admin', 'Databa53'], 'curl' => [
			CURLOPT_SSL_VERIFYPEER => false,
			CURLOPT_SSL_VERIFYHOST => false
		]]);

		$nourut = Json_decode($respon2->getBody()->getContents(), true);



		// die;

		$seragamget = $this->m_data->getseragambyid($seragam);

		$insert_seragam = $client2->request(
			'POST',
			'rest_server/master/karyawan/index_seragam',
			[
				'auth' => ['admin', 'Databa53'],
				'form_params' => [
					'nik_pengajuan' => 'web.admin1',
					'no_pengajuan' => $nourut['data'][0]['id'],
					'ket_pengajuan' => 'Karyawan Baru',
					'nik_baru' => $final,
					'nama_karyawan_seragam' =>  $name_emp,
					'jabatan_karyawan_seragam' =>  $pos->posisi,
					'dept_karyawan_seragam' => $nama_dept,
					'lokasi_karyawan_seragam' => $nama_lokasi['data'][0]["depo_nama"],
					'kode_seragam' => $seragam,
					'nama_seragam' => $seragamget->id_seragam,
					'qty_seragam' => $seragamget->qty_seragam,
					'harga_satuan' => $seragamget->harga_seragam,
					'total_harga' => '',
					'tanggal_distribusi' => date("0000-00-00"),
					'ket_tambahan' => 'FROM HR RECRUITMENT',
					'status_realisasi' => '0',
					'status_distribusi' => '0',

				],
				'curl' => [
					CURLOPT_SSL_VERIFYPEER => false,
					CURLOPT_SSL_VERIFYHOST => false
				],
			]
		);

		// echo "eee suksess mantap jiwa ";
		// die;


		$insert_struktur = $client2->request(
			'POST',
			'rest_server/master/karyawan/index_struktur',
			[
				'auth' => ['admin', 'Databa53'],
				'form_params' => [

					'nik_baru' => $final,
					'password' => "f070a8506caa2b718fa6de7c466c846f",
					'nik_lama' => "-",
					'nama_karyawan_struktur' => $name_emp,
					'jabatan_struktur' => $pos->posisi,
					'lokasi_struktur' =>  $nama_lokasi['data'][0]["depo_nama"],
					'perusahaan_struktur' => $perusahaan_nama['data'][0]["perusahaan_nama"],
					'level_struktur' => $level_isi,
					'dept_struktur' => $nama_dept,
					'join_date_struktur' => $join,
					'jam_kerja' => $jam,
					'start_date_struktur' => $start,
					'masa_kerja_struktur' => "-",
					'status_karyawan_struktur' => $status,
					'start_pkwt_struktur' => $start,
					'end_pkwt_struktur' => $end_date_final,
					'nama_atasan_struktur' => $atasan_struktur,
					'jabatan_hrd' => $pos->posisi,
					'lokasi_hrd' => $nama_lokasi['data'][0]['depo_nama'],
					'status_karyawan' => 0
				],
				'curl' => [
					CURLOPT_SSL_VERIFYPEER => false,
					CURLOPT_SSL_VERIFYHOST => false
				],
			]
		);





		$client = new Client([
			'base_uri' => 'https://hrd.tvip.co.id/'
		]);
		// $insert =  $this->curl->simple_post($this->API.'/master/karyawan/index_induk', $induk, array(CURLOPT_BUFFERSIZE => 15)); 
		$insert_induk = $client2->request('POST', 'rest_server/master/karyawan/index_induk', [
			'auth' => ['admin', 'Databa53'],
			'curl' => [
				CURLOPT_SSL_VERIFYPEER => false,
				CURLOPT_SSL_VERIFYHOST => false
			],
			'form_params' => [
				'nik_baru'			=> $final,
				'foto'       => $data_induk->di_foto_pas,
				'nama_lengkap'       => $name_emp,
				'digit_ktp'      =>  $data_induk->di_no_ktp,
				'digit_npwp'      =>  $data_induk->di_no_npwp,
				'digit_kk'      =>  $data_induk->di_no_kk,
				'sim_a'      =>  $data_induk->di_no_sim_a,
				'sim_b'      =>  $data_induk->di_no_sim_b,
				'sim_b1'      =>  $data_induk->di_no_sim_b1,
				'sim_b1_umum'      =>  $data_induk->di_no_sim_b1_umum,
				'digit_bpjs_ket'      =>  $data_induk->di_no_bpjstk,
				'digit_bpjs_kes'      =>  $data_induk->di_no_bpjskes,
				'digit_bpjs_kes_suami_istri'      =>  $data_induk->di_no_bpjs_suami_istri,
				'digit_bpjs_kes_anak_ke_1'      =>  $data_induk->di_no_bpjs_anak_pertama,
				'digit_bpjs_kes_anak_ke_2'      =>  $data_induk->di_no_bpjs_anak_kedua,
				'digit_bpjs_kes_anak_ke_3'      =>  $data_induk->di_no_bpjs_anak_ketiga,
				// 'jabatan_hrd' => $pos->posisi,
				// 'lokasi_hrd' => $nama_lokasi['data'][0]['depo_nama']

			]
		]);

		// die;

		$insert_detail = $client2->request('POST', 'rest_server/master/karyawan/index_detail', [
			'auth' => ['admin', 'Databa53'],
			'curl' => [
				CURLOPT_SSL_VERIFYPEER => false,
				CURLOPT_SSL_VERIFYHOST => false
			],
			'form_params' => [
				'nik_baru' => $final,
				'tanggal_lahir' => $data_detail->dd_tanggal_lahir,
				'tempat_lahir' => $data_detail->dd_tempat_lahir,
				'jenis_kelamin' => $data_detail->dd_jenis_kelamin,
				'status_pernikahan' => $data_detail->dd_status_pernikahan,
				'gol_darah' 	=> $data_detail->dd_gol_darah,
				'agama' => $data_detail->dd_agama,
				// 'suku' => $data_detail->suku,
				'tinggi_badan' => $data_detail->dd_tinggi_badan,
				'berat_badan' => $data_detail->dd_berat_badan,
				'kewarganegaraan' => $data_detail->dd_kewarganegaraan,
				'alamat_ktp' => $data_detail->dd_alamat_ktp,
				'no_telp' => $data_detail->dd_no_telp,
				// 'no_hp' => $data_detail->no_hp,
				'email' => $data_detail->dd_email,
				// 'alamat_domisili' => $data_detail->alamat_domisili,
			]
		]);

		$insert_keluarga = $client2->request('POST', 'rest_server/master/karyawan/index_keluarga', [
			'auth' => ['admin', 'Databa53'],
			'curl' => [
				CURLOPT_SSL_VERIFYPEER => false,
				CURLOPT_SSL_VERIFYHOST => false
			],
			'form_params' => [
				'nik_baru' => $final,
				'nama_keluarga' => $data_keluarga->dk_nama_lengkap_keluarga,
				'no_ktp_keluarga' => $data_keluarga->dk_no_ktp_keluarga,
				'tanggal_lahir_keluarga' => $data_keluarga->dk_tanggal_lahir_keluarga,
				'tempat_lahir_keluarga' => $data_keluarga->dk_tempat_lahir_keluarga,
				'gol_darah_keluarga' => $data_keluarga->dk_gol_darah_keluarga,
				'agama_keluarga' => $data_keluarga->dk_agama_keluarga,
				'suku_keluarga' => "",
				'kewarganegaraan_keluarga' => $data_keluarga->dk_kewaganegaraan_keluarga,
				'pendidikan_keluarga' => $data_keluarga->dk_kewarganegaraan_keluarga,
			]
		]);

		$insert_saudara = $client2->request('POST', 'rest_server/master/karyawan/index_saudara', [
			'auth' => ['admin', 'Databa53'],
			'curl' => [
				CURLOPT_SSL_VERIFYPEER => false,
				CURLOPT_SSL_VERIFYHOST => false
			],
			'form_params' => [
				'nik_baru' => $final,
				'urutan_saudara' => $data_saudara->dks_urutan_saudara,
				'nama_saudara' => $data_saudara->dks_nama_saudara,
				'tanggal_lahir_saudara' => $data_saudara->dks_tanggal_lahir_saudara,
				'jenis_kelamin_saudara' => $data_saudara->dks_jenis_kelamin_saudara,
				'pekerjaan_saudara' => $data_saudara->dks_pekerjaan_saudara,
				'pendidikan_saudara' => $data_saudara->dks_pendidikan_saudara,
			]
		]);

		$insert_sd = $client2->request('POST', 'rest_server/master/karyawan/index_pendidikan', [
			'auth' => ['admin', 'Databa53'],
			'curl' => [
				CURLOPT_SSL_VERIFYPEER => false,
				CURLOPT_SSL_VERIFYHOST => false
			],
			'form_params' => [
				'nik_baru' => $final,
				'status_sd' => $data_pendidikan->dp_status_sd,
				'nama_sd' => $data_pendidikan->dp_nama_sd,
				'tahun_sd' => $data_pendidikan->dp_tahun_sd,
				'ket_sd' => $data_pendidikan->dp_ket_sd,
				'nilai_sd' => $data_pendidikan->dp_nilai_sd,

				'status_smp' => $data_pendidikan->dp_status_smp,
				'nama_smp' => $data_pendidikan->dp_nama_smp,
				'tahun_smp' => $data_pendidikan->dp_tahun_smp,
				'ket_smp' => $data_pendidikan->dp_ket_smp,
				'nilai_smp' => $data_pendidikan->dp_nilai_smp,

				'status_smk' => $data_pendidikan->dp_status_smk,
				'nama_smk' => $data_pendidikan->dp_nama_smk,
				'jurusan_smk' => $data_pendidikan->dp_jurusan_smk,
				'tahun_smk' => $data_pendidikan->dp_tahun_smk,
				'ket_smk' => $data_pendidikan->dp_ket_smk,
				'nilai_smk' => $data_pendidikan->dp_nilai_smk,

				'nama_st' => $data_pendidikan->dp_nama_st,
				'jurusan_st' => $data_pendidikan->dp_jurusan_st,
				'tahun_st' => $data_pendidikan->dp_tahun_st,
				'ket_st' => $data_pendidikan->dp_ket_st,
				'ipk_st' => $data_pendidikan->dp_ipk_st,
				'tingkat_st' => $data_pendidikan->dp_tingkat_st,

				'nama_s1' => $data_pendidikan->dp_nama_s1,
				'jurusan_s1' => $data_pendidikan->dp_jurusan_s1,
				'tahun_s1' => $data_pendidikan->dp_tahun_s1,
				'ket_s1' => $data_pendidikan->dp_ket_s1,
				'ipk_s1' => $data_pendidikan->dp_ipk_s1,
				'tingkat_s1' => $data_pendidikan->dp_tingkat_s1,

				'nama_s2' => $data_pendidikan->dp_nama_s2,
				'jurusan_s2' => $data_pendidikan->dp_jurusan_s2,
				'tahun_s2' => $data_pendidikan->dp_tahun_s2,
				'ket_s2' => $data_pendidikan->dp_ket_s2,
				'ipk_s2' => $data_pendidikan->dp_ipk_s2,
				'tingkat_s2' => $data_pendidikan->dp_tingkat_s2,

				'nama_s3' => $data_pendidikan->dp_nama_s3,
				'jurusan_s3' => $data_pendidikan->dp_jurusan_s3,
				'tahun_s3' => $data_pendidikan->dp_tahun_s3,
				'ket_s3' => $data_pendidikan->dp_kett_s3,
				'ipk_s3' => $data_pendidikan->dp_ipk_s3,
				'tingkat_s3' => $data_pendidikan->dp_tingkat_s3,
			]
		]);

		$insert_pengalaman = $client2->request('POST', 'rest_server/master/karyawan/index_pengalaman', [
			'auth' => ['admin', 'Databa53'],
			'curl' => [
				CURLOPT_SSL_VERIFYPEER => false,
				CURLOPT_SSL_VERIFYHOST => false
			],
			'form_params' => [
				'nik_baru' => $final,
				'nama_perusahaan' => $data_pengalaman->dpk_nama_perusahaan,
				'jabatan_awal' => $data_pengalaman->dpk_jabatan_awal,
				'jabatan_awal_start' => $data_pengalaman->dpk_jabatan_awal_start,
				'jabatan_awal_end' => $data_pendidikan->dpk_jabatan_awal_end,
				'jabatan_akhir' => $data_pendidikan->dpk_jabatan_akhir,

				'jabatan_akhir_start' => $data_pendidikan->dpk_jabatan_akhir_start,
				'jabatan_akhir_end' => $data_pendidikan->dpk_jabatan_akhir_end,
				'tahun_keluar' => $data_pendidikan->dpk_tahun_keluar,
				'alasan_keluar' => $data_pendidikan->dpk_alasan_keluar,
				'gaji_terakhir' => $data_pendidikan->dpk_gaji_terakhir,

				'no_telp_perusahaan' => $data_pendidikan->dpk_no_telp_perusahaan,
				'nama_atasan' => $data_pendidikan->dpk_nama_atasan,
				'nama_referensi' => $data_pendidikan->dpk_nama_referensi,
				'no_kontak_referensi' => $data_pendidikan->dpk_no_kontak_referensi,
				'upload_paklaring' => $data_pendidikan->dpk_upload_paklaring,
			]
		]);



		$insert_pelatihan = $client2->request('POST', 'rest_server/master/karyawan/index_pelatihan', [
			'auth' => ['admin', 'Databa53'],
			'curl' => [
				CURLOPT_SSL_VERIFYPEER => false,
				CURLOPT_SSL_VERIFYHOST => false
			],
			'form_params' => [
				'nik_baru' => $final,
				'nama_pelatihan_lembaga' => $data_pelatihan->dpl_nama_pelatihan,
				'judul_pelatihan' => $data_pelatihan->dpl_judul_pelatihan,
				'tahun_pelatihan' => $data_pelatihan->dpl_tahun_pelatihan,
				'tempat_pelatihan' => $data_pelatihan->dpl_tempat_pelatihan,
				'ket_pelatihan' => $data_pelatihan->dpl_ket_pelatihan,
			]
		]);

		$insert_minat = $client2->request('POST', 'rest_server/master/karyawan/index_minat', [
			'auth' => ['admin', 'Databa53'],
			'curl' => [
				CURLOPT_SSL_VERIFYPEER => false,
				CURLOPT_SSL_VERIFYHOST => false
			],
			'form_params' => [
				'nik_baru' => $final,
				'minat_1' => $data_minat->dm_minat_1,
				'minat_2' => $data_minat->dm_minat_2,
				'minat_3' => $data_minat->dm_minat_3,
			]
		]);
		$insert_bahasa = $client2->request('POST', 'rest_server/master/karyawan/index_bahasa', [
			'auth' => ['admin', 'Databa53'],
			'curl' => [
				CURLOPT_SSL_VERIFYPEER => false,
				CURLOPT_SSL_VERIFYHOST => false
			],
			'form_params' => [
				'nik_baru' => $final,
				'nama_bahasa' => $data_bahasa->db_nama_bahasa,
				'lisan' => $data_bahasa->db_lisan,
				'tulisan' => $data_bahasa->db_tulisan,
				'baca' => $data_bahasa->db_baca,
				'nik_baru' => $final,
			]
		]);

		$insert_hobi = $client2->request('POST', 'rest_server/master/karyawan/index_hobi', [
			'auth' => ['admin', 'Databa53'],
			'curl' => [
				CURLOPT_SSL_VERIFYPEER => false,
				CURLOPT_SSL_VERIFYHOST => false
			],
			'form_params' => [
				'nik_baru' => $final,
				'nama_hobi' => $data_hobi->dh_nama_hobi,
				'ket_hobi' => $data_hobi->dh_ket_hobi,
				'nama_hobi_2' => $data_hobi->dh_nama_hobi_2,
				'ket_hobi_2' => $data_hobi->dh_ket_hobi_2,
				'nama_hobi_3' => $data_hobi->dh_nama_hobi_3,
				'ket_hobi_3' => $data_hobi->dh_nama_hobi_3,
			]
		]);

		$insert_organisasi = $client2->request('POST', 'rest_server/master/karyawan/index_organisasi', [
			'auth' => ['admin', 'Databa53'],
			'curl' => [
				CURLOPT_SSL_VERIFYPEER => false,
				CURLOPT_SSL_VERIFYHOST => false
			],
			'form_params' => [
				'nik_baru' => $final,
				'nama_organisasi' => $data_organisasi->do_nama_organisasi,
				'jabatan_awal_organisasi' => $data_organisasi->do_jabatan_awal_organisasi,
				'jabatan_akhir_organisasi' => $data_organisasi->do_jabatan_akhir_organisasi,
				'tahun_masuk_organisasi' => $data_organisasi->do_tahun_masuk_organisasi,
				'tahun_keluar_organisasi' => $data_organisasi->do_tahun_keluar_organisas,
				'deskripsi_organisasi' => $data_organisasi->do_deskripsi_organisasi,

			]
		]);

		$insert_darurat = $client2->request('POST', 'rest_server/master/karyawan/index_darurat', [
			'auth' => ['admin', 'Databa53'],
			'curl' => [
				CURLOPT_SSL_VERIFYPEER => false,
				CURLOPT_SSL_VERIFYHOST => false
			],
			'form_params' => [
				'nik_baru' => $final,
				'nama_darurat' => $data_darurat->dkd_nama_kontak_darurat,
				'no_hp_darurat' => $data_darurat->dkd_nohp_kontak_darurat,
				'alamat_darurat' => $data_darurat->dkd_alamat_darurats,
			]
		]);



		$insert_keluarga_orang_tua = $client2->request('POST', 'rest_server/master/karyawan/index_minat', [
			'auth' => ['admin', 'Databa53'],
			'curl' => [
				CURLOPT_SSL_VERIFYPEER => false,
				CURLOPT_SSL_VERIFYHOST => false
			],
			'form_params' => [
				'nik_baru' => $final,
				'nama_ayah' => $data_keluarga->dk_nama_ayah,
				'tanggal_lahir_ayah' => $data_keluarga->dk_tanggal_lahie_ayah,
				'jenis_kelamin_ayah' => $data_keluarga->dk_jenis_kelamin_ayah,
				'pekerjaan_ayah' => $data_keluarga->dk_pekerjaan_ayah,
				'pendidikan_ayah' => $data_keluarga->dk_pendidikan_ayah,
				'nama_ibu' => $data_keluarga->dk_nama_ibu,
				'tanggal_lahir_ibu' => $data_keluarga->dk_tanggal_lahir_ibu,
				'jenis_kelamin_ibu' => $data_keluarga->dk_jenis_kelamin_ibu,
				'pekerjaan_ibu' => $data_keluarga->dk_pekerjaan_ibu,
				'pendidikan_ibu' => $data_keluarga->dk_pendidikan_ibu,
			]
		]);

		$insert_anak = $client2->request('POST', 'rest_server/master/karyawan/index_anak', [
			'auth' => ['admin', 'Databa53'],
			'curl' => [
				CURLOPT_SSL_VERIFYPEER => false,
				CURLOPT_SSL_VERIFYHOST => false
			],
			'form_params' => [
				'nik_baru' => $final,
				'urutan_anak' => $data_anak->dka_no_urut_anak,
				'nama_anak' => $data_anak->dka_nama_anak,
				'no_ktp_anak' => $data_anak->dka_no_ktp_anak,
				'tanggal_lahir_anak' => $data_anak->dka_tanggal_lahir_anak,
				'tempat_lahir_anak' => $data_anak->dka_tempat_lahir_anak,
				'gol_darah_anak' => $data_anak->dka_gol_darah_anak,
				'agama_anak' => $data_anak->dka_agama_anak,
				'suku_anak' => $data_anak->dka_suku_anak,
				'pendidikan_anak' => $data_anak->dka_pendidikan_anak,
			]
		]);




		$this->session->set_flashdata('massage', '<div class="alert alert-info" style="width:1250px;"> 
					<h4><strong> Success !</strong> Data berhasil dikirim.</h4> </div>');

		redirect("c_interview/history");
	}

	public function edit($id)
	{

		// $where = array('no_ktp' => $no_ktp);
		ini_set('display_errors', 0);

		$data['interview'] = $this->m_data->update_jadwal($id);
		$this->load->view("ubahjadwal", $data);
	}

	public function update()
	{
		$id = $this->input->post('id');
		$posisi = $this->input->post('posisi');
		$no_ktp = $this->input->post('no_ktp');
		$nama_lengkap = $this->input->post('nama_lengkap');
		$tanggal_interview = $this->input->post('tanggal_interview');
		$jam_interview = $this->input->post('jam_interview');
		$lokasi_interview = $this->input->post('lokasi_interview');

		$data = array(

			'posisi' => $posisi,
			'no_ktp' => $no_ktp,
			'nama_lengkap' => $nama_lengkap,
			'tanggal_interview' => $tanggal_interview,
			'jam_interview' => $jam_interview,
			'status' => 0,
			'lokasi_interview' => $lokasi_interview
		);

		$where = array(
			'id_interview' => $id
		);

		$this->m_data->update_data($where, $data, 'jadwal_interview');
		$this->session->set_flashdata('massage', '<div class="alert alert-info" style="width:223%;"> 
			<h4><strong> Success !</strong> Data berhasil diubah.</h4> </div>');
		redirect('c_interview/jadwalinterview');
	}

	public function updateJadwal()
	{


		$no_ktp = $this->input->post('no_ktp');
		$d = $this->db->query(" SELECT * FROM jadwal_interview 
		WHERE no_ktp LIKE '%$no_ktp%';")->row_array();

		if ($d["no_ktp"] == $no_ktp) {

			redirect('c_interview/jadwalinterview');
		} else {
			$input = array(

				'di_status_jadwal' => 0

			);

			$this->db->where('di_no_ktp', $no_ktp);
			$this->db->update('data_induk', $input);


			$data = array(
				'nama_pewawancara_1' => $this->input->post('pewawancara_1'),
				'nama_pewawancara_2' => $this->input->post('pewawancara_2'),
				'nama_pewawancara_' => $this->input->post('pewawancara_3')

			);

			$this->db->where('id', $this->input->post('id'));
			$this->db->update('jadwal_interview', $data);
			redirect('c_interview/jadwalinterview');
		}
	}
	public function namaPewawancara($id)
	{


		$data['id'] = $this->m_data->pewawancara($id);
		$this->load->view("pewawancara", $data);
	}


	function getHighestDisc($data)
	{
		// Cari nilai tertinggi
		$maxValue = max($data);

		// Ambil semua key yang punya nilai tertinggi
		$highestKeys = array_keys($data, $maxValue);

		// Gabungkan dengan tanda "-"
		return implode('-', $highestKeys);
	}

	public function exportnew($id)
	{
		// Buat objek Spreadsheet
		$spreadsheet = new Spreadsheet();

		// Buat sheet pertama
		$sheet1 = $spreadsheet->getActiveSheet();
		$sheet1->setTitle('Test 1');
		// Merge sel 4 kolom
		// Isi data di row pertama


		$u = $this->m_data->getScorepsikotest($id);

		$hasilD = (int)$u->MOST_D - (int)$u->LEAST_D;
		$hasilI = (int)$u->MOST_I - (int)$u->LEAST_I;
		$hasilS = (int)$u->MOST_S - (int)$u->LEAST_S;
		$hasilC = (int)$u->MOST_C - (int)$u->LEAST_C;
		// ----------- Data contoh (nanti bisa ambil dari DB) ----------
		// ====== 1. Data Dummy (bisa kamu ambil dari DB) ======
		$nama = $u->usernama;
		$age = '-';
		$gender = "-";
		$tgl = date("d/m/Y");

		$dataTable = [
			['M', $u->MOST_D, $u->MOST_I, $u->MOST_S, $u->MOST_C, $u->MOST_0, 24],
			['L', $u->LEAST_D, $u->LEAST_I, $u->LEAST_S, $u->LEAST_C, $u->LEAST_0, 24],
			['CHG', $hasilD, $hasilI, $hasilS, $hasilC, ($u->MOST_0 - $u->LEAST_0), 24],
		];


		//  $most = [
		// 	'D' => 0,
		// 	'I' => 5,
		// 	'S' => 5,
		// 	'C' => 0
		// ];
		$most = [
			'D' => $u->MOST_D,
			'I' => $u->MOST_I,
			'S' => $u->MOST_S,
			'C' => $u->MOST_C
		];
		$least = [
			'D' => $u->LEAST_D,
			'I' => $u->LEAST_I,
			'S' => $u->LEAST_S,
			'C' => $u->LEAST_C
		];
		$miror = [
			'D' => $hasilD,
			'I' => $hasilI,
			'S' => $hasilS,
			'C' => $hasilC
		];

		$hasilmost = $this->getHighestDisc($most);
		$hasilleast = $this->getHighestDisc($least);
		$hasilmiror = $this->getHighestDisc($miror);
		// Output: Tipe tertinggi: C, Nilai: 89		//  var_dump($dataTable);
		// echo $hasilleast;
		//  die;
		// Data sifat
		$maskPublicSelf = $this->M_psikotest->getkesimpulanpsi($hasilmost);
		//  var_dump($maskPublicSelf);
		//  die;
		$corePrivateSelf = $this->M_psikotest->getkesimpulanpsi($hasilleast);
		$mirrorPerceivedSelf = $this->M_psikotest->getkesimpulanpsi($hasilmiror);

		$deskripsiKepribadian = $this->M_psikotest->getkesimpulanpsi('D')->strDescription;
		$jobMatch = $this->M_psikotest->getkesimpulanpsi('D')[0]->strJobsrecc;
		// 		 echo $deskripsiKepribadian;
		// 		 echo "</br>";
		// 		 echo $jobMatch;
		// die;

		// ====== Spreadsheet ======
		$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('DISC Test');

		// Judul
		$sheet->mergeCells('A1:H1')->setCellValue('A1', 'DISC TEST ');
		$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
		$sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

		$sheet->mergeCells('A2:H2')->setCellValue('A2', 'Personality System Graph Page');
		$sheet->getStyle('A2')->getAlignment()->setHorizontal('center');

		// Biodata
		$sheet->setCellValue('A4', 'Name')->setCellValue('B4', ": $nama");
		$sheet->setCellValue('A5', 'Age')->setCellValue('B5', ": $age");
		$sheet->setCellValue('A6', 'Gender')->setCellValue('B6', ": $gender");
		$sheet->setCellValue('A7', 'Tgl')->setCellValue('B7', ": $tgl");

		// Tabel skor
		$headers = ['LINE', 'D', 'I', 'S', 'C', '*', 'TOTAL'];
		$sheet->fromArray($headers, NULL, 'A9');
		$sheet->fromArray($dataTable, NULL, 'A10');

		$sheet->getStyle('A9:G9')->getFont()->setBold(true);
		$sheet->getStyle('A9:G12')->getBorders()->getAllBorders()
			->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
		$sheet->getColumnDimension('A')->setWidth(8);

		// ====== Chart ======
		$chartTitles = ['GRAPH 1 MOST', 'GRAPH 2 LEAST', 'GRAPH 3 CHANGE'];
		$chartStartCols = ['A', 'D', 'G'];
		$chartRowStart = 14;

		foreach ($chartTitles as $idx => $title) {
			$rowIndex = 10 + $idx; // baris data
			$colPos = $chartStartCols[$idx] . $chartRowStart;

			$labels = [
				new \PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues(
					'String',
					"'DISC Test'!\$A\${$rowIndex}",
					NULL,
					1
				)
			];

			// kategori X-axis (D, I, S, C)
			$categories = [
				new \PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues(
					'String',
					"'DISC Test'!\$B\$9:\$E\$9",
					NULL,
					4
				)
			];

			$values = [
				new \PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues(
					'Number',
					"'DISC Test'!\$B\${$rowIndex}:\$E\${$rowIndex}",
					NULL,
					4
				)
			];

			$series = new \PhpOffice\PhpSpreadsheet\Chart\DataSeries(
				\PhpOffice\PhpSpreadsheet\Chart\DataSeries::TYPE_LINECHART,
				\PhpOffice\PhpSpreadsheet\Chart\DataSeries::GROUPING_STANDARD,
				range(0, count($values) - 1),
				$labels,
				$categories,
				$values
			);

			$plotArea = new \PhpOffice\PhpSpreadsheet\Chart\PlotArea(NULL, [$series]);
			$legend   = new \PhpOffice\PhpSpreadsheet\Chart\Legend(
				\PhpOffice\PhpSpreadsheet\Chart\Legend::POSITION_BOTTOM,
				NULL,
				false
			);
			$chartTitleObj = new \PhpOffice\PhpSpreadsheet\Chart\Title($title);

			$chart = new \PhpOffice\PhpSpreadsheet\Chart\Chart(
				$title,
				$chartTitleObj,
				$legend,
				$plotArea
			);

			$chart->setTopLeftPosition($colPos);
			$chart->setBottomRightPosition(
				chr(ord($chartStartCols[$idx]) + 2) . ($chartRowStart + 14)
			);

			$sheet->addChart($chart);
		}

		// ====== Deskripsi Karakter ======
		// judul
		$startRow = $chartRowStart + 16;
		$sheet->setCellValue("A{$startRow}", "Mask Public Self");
		//  var_dump($mirrorPerceivedSelf);
		//  die;
		foreach ($mirrorPerceivedSelf as $i => $val) {
			$sheet->setCellValue("A" . ($startRow + 1 + $i), $val->strName);
		}

		$sheet->setCellValue("C{$startRow}", "Core Private Self");
		foreach ($corePrivateSelf as $i => $val) {
			$sheet->setCellValue("C" . ($startRow + 1 + $i), $val->strName);
		}

		$sheet->setCellValue("E{$startRow}", "Mirror Perceived Self");
		foreach ($mirrorPerceivedSelf as $i => $val) {
			$sheet->setCellValue("E" . ($startRow + 1 + $i), $val->strName);
		}


		// penjelasan
		$startrownew = $chartRowStart + 17;
		//  var_dump($mirrorPerceivedSelf);
		//  die;
		foreach ($mirrorPerceivedSelf as $i => $val) {
			$sheet->setCellValue("A" . ($startrownew + 1 + $i), $val->strStrengths);
		}
		foreach ($corePrivateSelf as $i => $val) {
			$sheet->setCellValue("C" . ($startrownew + 1 + $i), $val->strStrengths);
		}
		foreach ($mirrorPerceivedSelf as $i => $val) {
			$sheet->setCellValue("E" . ($startrownew + 1 + $i), $val->strStrengths);
		}

		// ====== Deskripsi Kepribadian ======
		$descRow = $startrownew + max(count($maskPublicSelf), count($corePrivateSelf), count($mirrorPerceivedSelf)) + 2;
		$sheet->mergeCells("A{$descRow}:H{$descRow}")
			->setCellValue("A{$descRow}", "Deskripsi Kepribadian");
		$sheet->getStyle("A{$descRow}")->getFont()->setBold(true);

		$sheet->mergeCells("A" . ($descRow + 1) . ":H" . ($descRow + 5))
			->setCellValue("A" . ($descRow + 1), $deskripsiKepribadian);
		$sheet->getStyle("A" . ($descRow + 1))->getAlignment()->setWrapText(true);

		// ====== Job Match ======
		$jobRow = $descRow + 7;
		$sheet->mergeCells("A{$jobRow}:H{$jobRow}")
			->setCellValue("A{$jobRow}", "Job Match");
		$sheet->getStyle("A{$jobRow}")->getFont()->setBold(true);

		$sheet->mergeCells("A" . ($jobRow + 1) . ":H" . ($jobRow + 3))
			->setCellValue("A" . ($jobRow + 1), $jobMatch);
		$sheet->getStyle("A" . ($jobRow + 1))->getAlignment()->setWrapText(true);









		// Buat sheet kedua
		$sheet2 = $spreadsheet->createSheet(1);
		$sheet2->setTitle('Test 2');
		// Merge sel 3 kolom di row pertama
		$sheet2->setCellValue('A1', 'MBTI');
		$sheet2->mergeCells('A1:C1');
		for ($col = 'A'; $col <= 'C'; $col++) {
			$sheet2->getStyle($col . '1')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
		}

		$sheet2->setCellValue('A2', 'KELEBIHAN');
		$sheet2->setCellValue('B2', 'KEKURANGAN');
		$sheet2->setCellValue('C2', 'HASIL');
		$kelebihan = str_replace("<br>", "\n", $u->jawaban_mbti_kelebihan);
		$kekurangan = str_replace("<br>", "\n", $u->jawaban_mbti_kekurangan);
		for ($col = 'A'; $col <= 'C'; $col++) {
			$sheet2->getStyle($col . '2')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
		}
		$sheet2->setCellValue('A3', $kelebihan);
		$sheet2->setCellValue('B3', $kekurangan);
		$sheet2->setCellValue('C3', $u->jawaban_mbti);
		for ($col = 'A'; $col <= 'C'; $col++) {
			$sheet2->getStyle($col . '3')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
		}

		// Buat sheet ketiga
		$sheet3 = $spreadsheet->createSheet(2);
		$sheet3->setTitle('Test 3');
		// Isi data di sheet ketiga
		$sheet3->setCellValue('A1', 'KETELITIAN 1 ');
		for ($col = 'A'; $col <= 'C'; $col++) {
			$sheet3->getStyle($col . '1')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
		}
		$sheet3->setCellValue('A2', 'B');
		$sheet3->setCellValue('B2', 'S');
		$sheet3->setCellValue('C2', 'TOTAL');

		for ($col = 'A'; $col <= 'C'; $col++) {
			$sheet3->getStyle($col . '2')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
		}
		$sheet3->setCellValue('A3', $u->HASIL_B);
		$sheet3->setCellValue('B3', $u->HASIL_S);
		$sheet3->setCellValue('C3', $u->TOTAL_KETELITIAN_1);
		for ($col = 'A'; $col <= 'C'; $col++) {
			$sheet3->getStyle($col . '3')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
		}
		// Buat sheet keempat
		$sheet4 = $spreadsheet->createSheet(3);
		$sheet4->setTitle('Test 4');
		// Isi data di sheet keempat
		// $sheet4->setCellValue('A1', 'Data untuk Test 4');
		$sheet4->setCellValue('A1', 'KETELITIAN 2 ');
		$sheet4->mergeCells('A1:C1');
		for ($col = 'A'; $col <= 'C'; $col++) {
			$sheet4->getStyle($col . '1')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
		}
		$sheet4->setCellValue('A2', 'JAWABAN 1');
		$sheet4->setCellValue('B2', 'JAWABAN 2');
		$sheet4->setCellValue('C2', 'TOTAL');
		for ($col = 'A'; $col <= 'C'; $col++) {
			$sheet4->getStyle($col . '2')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
		}
		$ketelitian = ($u->HASIL_JAWABAN_1 + $u->HASIL_JAWABAN_2) / 2;
		$sheet4->setCellValue('A3', $u->HASIL_JAWABAN_1);
		$sheet4->setCellValue('B3', $u->HASIL_JAWABAN_2);
		$sheet4->setCellValue('C3', $ketelitian);
		for ($col = 'A'; $col <= 'C'; $col++) {
			$sheet4->getStyle($col . '3')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
		}

		// Konfigurasi header untuk ekspor
		$filename = 'test_excel_export.xlsx';
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="' . $filename . '"');
		header('Cache-Control: max-age=0');
		$writer = new Xlsx($spreadsheet);
		$writer->setIncludeCharts(true);

		$writer->save('php://output');
	}

	public function excelreport()
	{



		$status = $this->input->post('status');
		$start = $this->input->post("start");
		$end = $this->input->post("end");
		if ($status == 1) {

			redirect('c_kandidat/filter_departement/' . $start . '/' . $end);
		} else {
			$spreadsheet = new Spreadsheet();

			// Buat sheet pertama
			$sheet1 = $spreadsheet->getActiveSheet();
			$sheet1->setTitle('TOTAL PELAMAR');

			// echo $start;
			// echo $end;
			$data1 = $this->m_data->getPelamar($start, $end);
			// var_dump($data1);
			// Isi data di sheet pertama
			$sheet1->setCellValue('A4', 'JABATAN');
			$sheet1->setCellValue('B4', 'JUMLAH');
			$sheet1->getStyle('A4:B4')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

			$no = 5;

			foreach ($data1 as $p) {
				$sheet1->setCellValue('A' . $no, $p->jabatan);
				$sheet1->setCellValue('B' . $no, $p->count);
				$sheet1->getStyle('A' . $no . ':B' . $no)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
				$no++;
			}
			// Set border

			// Buat sheet kedua
			$data2 = $this->m_data->getPsikotestall($start, $end);
			$sheet2 = $spreadsheet->createSheet(1);
			$sheet2->setTitle('TOTAL PSIKOTEST');
			// Isi data di sheet kedua
			$sheet2->setCellValue('A4', 'JABATAN');
			$sheet2->setCellValue('B4', 'JUMLAH');
			$sheet2->getStyle('A4:B4')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

			$nosheet2 = 5;
			foreach ($data2 as $o) {
				$sheet2->setCellValue('A' . $nosheet2, $o->jabatan);
				$sheet2->setCellValue('B' . $nosheet2, $o->count);
				$sheet2->getStyle('A' . $nosheet2 . ':B' . $nosheet2)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

				$nosheet2++;
			}
			// Set border

			// Buat sheet ketiga
			$data3 = $this->m_data->getInterview($start, $end);
			$sheet3 = $spreadsheet->createSheet(2);
			$sheet3->setTitle('TOTAL INTERVIEW');
			// Isi data di sheet ketiga
			$sheet3->setCellValue('A4', 'JABATAN');
			$sheet3->setCellValue('B4', 'JUMLAH');
			$sheet3->getStyle('A4:B4')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

			$nosheet3 = 5;

			foreach ($data3 as $r) {
				$sheet3->setCellValue('A' . $nosheet3, $r->jabatan);
				$sheet3->setCellValue('B' . $nosheet3, $r->count);
				$sheet3->getStyle('A' . $nosheet3 . ':B' . $nosheet3)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

				$nosheet3++;
			}
			// Set border

			// Konfigurasi header untuk ekspor
			$filename = 'test_excel_export.xlsx';
			header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
			header('Content-Disposition: attachment;filename="' . $filename . '"');
			header('Cache-Control: max-age=0');
			$writer = new Xlsx($spreadsheet);
			$writer->save('php://output');
		}
	}


	public function penilaian()
	{
		$data['produktifitas'] = $this->m_data->getProduktifitas();
		$data['corevalue'] = $this->m_data->getCoreValue();
		$data['managerial'] = $this->m_data->getManagerial();
		$data['disiplinkaryawan'] = $this->m_data->getDisiplinKaryawan();
		$data['kinerjakaryawan'] = $this->m_data->getKinerjaKaryawan();
		$data['getKpi'] = $this->m_data->getKpi(202);

		$this->load->view("vPenilaianKaryawan", $data);
	}
	public function listpenilaian()
	{
		$data['data'] = $this->m_data->getListKaryawan();
		$this->load->view("vListPenilaian", $data);
	}
	public function listpenilaianfilter()
	{
		$id = $this->input->post("id");
		$data['data'] = $this->m_data->getListKaryawanFilter($id);
		$this->load->view("vListPenilaian", $data);
	}
	public function detail($nik)
	{
		$data['data'] = $this->m_data->getDetailsatu($nik);
		$data['header'] = $this->m_data->getHeader($nik);
		$data['datacore'] = $this->m_data->getDetailDua($nik);
		$data['datamanagerial'] = $this->m_data->getDetailTiga($nik);
		$data['dataDisiplin'] = $this->m_data->getDetailEmpat($nik);
		// var_dump($data['dataDisiplin']);
		// die;

		$data['produktifitas'] = $this->m_data->getKesimpulanSatu($nik);
		$data['core'] = $this->m_data->getKesimpulanDua($nik);
		$data['managerial'] = $this->m_data->getKesimpulanTiga($nik);
		$data['disiplin'] = $this->m_data->getKesimpulanEmpat($nik);
		$data['evaluasi'] = $this->m_data->getevaluasi($nik);
		$data['kinerja'] = $this->m_data->getkinerja($nik);
		$data['catatan'] = $this->m_data->getcatatan($nik);
		$data['kesimpulan'] = $this->m_data->getkesimpulan($nik);
		$this->load->view("vDetailPenilaian", $data);
	}

	public function getapi()
	{
		$nik = $this->input->post("nik");
		$client = new Client([
			'base_uri' => 'https://hrd.tvip.co.id/'
		]);

		$respon = $client->request('GET', "rest_server/master/karyawan/index?nik_baru=$nik", ['auth' => ['admin', 'Databa53']]);

		$data = Json_decode($respon->getBody()->getContents(), true);

		$responpendidikan = $client->request('GET', "rest_server/master/karyawan/index_pendidikan_terakhir?nik_baru=$nik", ['auth' => ['admin', 'Databa53']]);

		$datapendidikan = Json_decode($responpendidikan->getBody()->getContents(), true);
		$datafill = array(
			"nik" => $data['data'][0],
			"pendidikan" => $datapendidikan['data'][0]['Pendidikan_terakhir'],
		);
		echo json_encode($datafill);
	}

	public function getFill()
	{
		$nik = $this->input->post("nik");
		$start = $this->input->post("start");
		$end = $this->input->post("end");



		// echo "    start" . $start;
		// echo "    end" . $end;
		// die;
		$client = new Client([
			'base_uri' => 'https://hrd.tvip.co.id/'
		]);

		$respon = $client->request('GET', "rest_server/api/absensi/index_absen?shift_day=$start&shift_day_2=$end&badgenumber=$nik", ['auth' => ['admin', 'Databa53']]);

		$data = Json_decode($respon->getBody()->getContents(), true);


		$respondata = $client->request('GET', "rest_server/api/absensi/index_sakitLooping?shift_day=$start&shift_day_2=$end&badgenumber=$nik", ['auth' => ['admin', 'Databa53']]);

		$sakit = Json_decode($respondata->getBody()->getContents(), true);

		$getcctv = $this->m_data->getcctv($nik);
		$data_json = [
			'absensi' => $data['data'][0],
			'cctv' => $getcctv[0],
			'sakitberulang' => $sakit['data'][0]['jmlSakit'],
		];

		echo json_encode($data_json);
	}



	public function insertheader()
	{
		$nik = $this->input->post("nik");
		$jabatan = $this->input->post("jabatan");
		$nama = $this->input->post("nama");
		$lokasi = $this->input->post("Lokasi");
		$divisi = $this->input->post("divisi");
		$tglmasuk = $this->input->post("tglmasuk");
		$tglpenilai = $this->input->post("tglpenilai");
		$tujuanPenilaian = $this->input->post("finaltujuan");
		$produktifitasvalue = $this->input->post("produktifitasvalue");
		$totalproduktifitas = $this->input->post("totalproduktifitas");
		$idtotalproduktifitas = $this->input->post("idtotalproduktifitas");
		$penilai = $_SESSION['username'];

		$client = new Client([
			'base_uri' => 'https://hrd.tvip.co.id/'
		]);

		$respon = $client->request('GET', "rest_server/master/Notifikasi/index_atasan_direct?nik_baru=$nik", ['auth' => ['admin', 'Databa53']]);

		$data = Json_decode($respon->getBody()->getContents(), true);

		$nik_atasan = $data['data'][0]['nik_atasan'];

		// barcode start

		$nik1 = $this->getnik($nik); // nik user
		$nik2 = $this->getnik($penilai); // nik penilai
		$nik3 = $this->getnik($nik_atasan); // nik atasan


		// end barcode 

		$idratingitem = $this->input->post("idratingitem");
		$datacount = count($idratingitem);
		$corecount = count($produktifitasvalue);

		if ($datacount == $corecount) {

			$data = [
				"tgl_penilaian" => $tglpenilai,
				"periode_penilaian" => '2023-2024',
				"nik" => $nik,
				"jabatan" => $jabatan,
				"lokasi" => $lokasi,
				"divisi" => $divisi,
				"tujuanPenilaian" => $tujuanPenilaian,
				"Nama" => $nama,
				"nik_atasan_barcode" => $nik3,
				"nik_penilai_barcode" => $nik2,
				"nik_user_barcode" => $nik1,
			];
			$data3 = [
				'totalRating' => $totalproduktifitas,
				'nik' => $nik,
				'idKategori' => $idtotalproduktifitas,
				"tujuanPenilaian" => $tujuanPenilaian

			];

			$data2 = [];
			$totalproduktifitasvalue = count($produktifitasvalue);


			for ($i = 0; $i < $totalproduktifitasvalue; $i++) {
				array_push($data2, array(
					"nik" => $nik,
					"finalRating" => $produktifitasvalue[$i],
					"idRatingItem" => $idratingitem[$i]
				));
			}


			$this->db->insert("tbl_evaluasi_header", $data);
			$this->db->insert("tbl_evaluasi_ratingkesimpulan", $data3);
			$this->db->insert_batch("tbl_evaluasi_Ratingitem", $data2);
		} else {
		}
		// redirect("c_interview/penilaian");
	}
	public function insertKategori1()
	{



		$nik = $this->input->post("nikcore"); // nik
		$finaltujuan = $this->input->post("finaltujuan"); // kategori

		$coreValue = $this->input->post("coreValue"); // untuk nilai rating
		$idratingitemcore = $this->input->post("idratingitem"); // untuk id rating

		$datacount = count($idratingitemcore);
		$corecount = count($coreValue);
		if ($datacount == $corecount) {

			$cek = ""; // untuk nilai rating

			$key = array_search($cek, $coreValue);

			$totalcoreValue = $this->input->post("totalkesimpulancore"); //  untuk total rating kesimpulan
			$idratingitemcv = $this->input->post("idtotalcore"); // id untuk total kesimpulan rata rata

			// var_dump($idratingitemcore);
			// die;


			$data3 = [
				'totalRating' => $totalcoreValue,
				'nik' => $nik,
				'idKategori' => $idratingitemcv
			];

			$data2 = [];
			$totalcoreValuevalue = count($coreValue);


			for ($i = 0; $i < $totalcoreValuevalue; $i++) {
				array_push($data2, array(
					"nik" => $nik,
					"finalRating" => $coreValue[$i],
					"idRatingItem" => $idratingitemcore[$i],
					"tujuanPenilaian" => $finaltujuan
				));
			}


			$this->db->insert("tbl_evaluasi_ratingkesimpulan", $data3);
			$this->db->insert_batch("tbl_evaluasi_Ratingitem", $data2);
			$jsonmsg = array(
				"hasil" => 'true'
			);
			echo json_encode($jsonmsg);
		} else {
			$jsonmsg = array(
				"hasil" => 'false'
			);
			echo json_encode($jsonmsg);
		}
	}



	public function insertKategori2()
	{
		$nik = $this->input->post("nikcore");
		$finaltujuan = $this->input->post("finaltujuan"); // kategori

		$managerial = $this->input->post("managerial");
		$totalkesimpulanmanagerial = $this->input->post("totalkesimpulanmanagerial");
		$idtotalmanagerial = $this->input->post("idtotalmanagerial");

		$idratingitem = $this->input->post("idratingitem");
		$datacount = count($idratingitem);
		$corecount = count($managerial);

		if ($datacount == $corecount) {


			$data3 = [
				'totalRating' => $totalkesimpulanmanagerial,
				'nik' => $nik,
				'idKategori' => $idtotalmanagerial
			];

			$data2 = [];
			$totalcoreValuevalue = count($managerial);


			for ($i = 0; $i < $totalcoreValuevalue; $i++) {
				array_push($data2, array(
					"nik" => $nik,
					"finalRating" => $managerial[$i],
					"idRatingItem" => $idratingitem[$i],
					"tujuanPenilaian" => $finaltujuan

				));
			}


			$this->db->insert("tbl_evaluasi_ratingkesimpulan", $data3);
			$this->db->insert_batch("tbl_evaluasi_Ratingitem", $data2);
			$jsonmsg = array(
				"hasil" => 'true',
			);
			echo json_encode($jsonmsg);
		} else {
			$jsonmsg = array(
				"hasil" => 'false',
			);
			echo json_encode($jsonmsg);
		}
	}
	public function insertKategori3()
	{

		$nik = $this->input->post("nikmanagerial");
		$finaltujuan = $this->input->post("finaltujuan"); // kategori

		$managerial = $this->input->post("managerial");
		$totalkesimpulanmanagerial = $this->input->post("totalkesimpulanmanagerial");
		$idtotalmanagerial = $this->input->post("idtotalmanagerial");

		$idratingitem = $this->input->post("idratingitem");
		$datacount = count($idratingitem);
		$corecount = count($managerial);
		if ($datacount == $corecount) {


			$data3 = [
				'totalRating' => $totalkesimpulanmanagerial,
				'nik' => $nik,
				'idKategori' => $idtotalmanagerial
			];

			$data2 = [];
			$totalcoreValuevalue = count($managerial);


			for ($i = 0; $i < $totalcoreValuevalue; $i++) {
				array_push($data2, array(
					"nik" => $nik,
					"finalRating" => $managerial[$i],
					"idRatingItem" => $idratingitem[$i],
					"tujuanPenilaian" => $finaltujuan

				));
			}


			$this->db->insert("tbl_evaluasi_ratingkesimpulan", $data3);
			$this->db->insert_batch("tbl_evaluasi_Ratingitem", $data2);
			$jsonmsg = array(
				"hasil" => 'true',
			);
			echo json_encode($jsonmsg);
		} else {
			$jsonmsg = array(
				"hasil" => 'false',
			);
			echo json_encode($jsonmsg);
		}
	}
	public function insertKategori5()
	{
		// alert("0");
		$nik = $this->input->post("nikcore");
		$finaltujuan = $this->input->post("finaltujuan"); // kategori
		$disiplin = $this->input->post("disiplin");
		// var_dump($disiplin);
		$totalkesimpulandisiplin = $this->input->post("totalkesimpulandisiplin");
		// $idtotaldisiplin = $this->input->post("idratingitem");

		$idratingitem = $this->input->post("idratingitem");
		// var_dump($idratingitem);
		// echo $nik;
		// var_dump($disiplin);
		// die;
		$datacount = count($idratingitem);
		$corecount = count($disiplin);
		if ($datacount == $corecount) {


			$data3 = [
				'totalRating' => $totalkesimpulandisiplin,
				'nik' => $nik,
				// 'idKategori' => $idtotaldisiplin
			];

			$data2 = [];
			$totalcoreValuevalue = count($disiplin);


			for ($i = 0; $i < $totalcoreValuevalue; $i++) {
				array_push($data2, array(
					"nik" => $nik,
					"finalRating" => $disiplin[$i],
					"idRatingItem" => $idratingitem[$i],
					"tujuanPenilaian" => $finaltujuan

				));
			}

			// var_dump($data2);
			// die;
			// $this->db->insert("tbl_evaluasi_ratingkesimpulan", $data3);
			$this->db->insert_batch("tbl_evaluasi_Ratingitem", $data2);
			$jsonmsg = array(
				"hasil" => 'true',
			);
			echo json_encode($jsonmsg);
		} else {
			$jsonmsg = array(
				"hasil" => 'false',
			);
			echo json_encode($jsonmsg);
		}
	}
	public function insertkategori6()
	{
		// alert("0");
		$nik = $this->input->post("nikcore");
		$id_rating = $this->input->post("idratingitem"); // kategori
		$targetkpi = $this->input->post("targetkpi"); // kategori
		$nilaikpi = $this->input->post("nilaikpi"); // kategori
		$realisasikpi = $this->input->post("realisasikpi"); // kategori
		$bobotkpi = $this->input->post("bobotkpi"); // kategori
		$skor = $this->input->post("skor"); // kategori

		// untuk kesimpulan
		$totalallv = $this->input->post("totalallv"); // kategori
		$totalkpi = $this->input->post("totalkpi"); // kategori
		$totalnilai = $this->input->post("totalnilai"); // kategori
		$totalkeseluruhan = $this->input->post("totalkeseluruhan"); // kategori
		$totalall = $this->input->post("totalall"); // kategori

		$totalcoreValuevalue = count($bobotkpi);

		$data = [];
		for ($i = 0; $i < $totalcoreValuevalue; $i++) {
			array_push($data, array(
				'nik' => $nik,
				'targetkpi' => $targetkpi[$i],
				'nilaikpi' => $nilaikpi[$i],
				'realisasikpi'  => $realisasikpi[$i],
				"bobotkpi" => $bobotkpi[$i],
				"skorkpi" => $skor[$i],
				"id_rating" => $id_rating[$i]
			));
		}

		$data2 = array(
			'kategori' => 1,
			'nik' => $nik,
			'nilaikeseluruhan4' => $totalallv,
			'subBobotkpi' => $totalkpi,
			'subNilaikpi' => $totalnilai,
			'nilaiKeseluruhan5' => $totalkeseluruhan,
			'nilaiKeseluruhanbobot' => $totalall
		);


		$this->db->insert("tbl_evaluasi_finalkesimpulan", $data2);
		$this->db->insert_batch("tbl_evaluasi_kinerja", $data);
		$jsonmsg = array(
			"hasil" => 'true',
		);
		echo json_encode($jsonmsg);
	}
	public function insertKategori4()
	{
		$nik = $this->input->post("nikformakhir");
		$finaltujuan = $this->input->post("finaltujuan"); // kategori

		$masukan = $this->input->post("masukan");
		$tanggapan = $this->input->post("tanggapan");
		$kesimpulan = $this->input->post("kesimpilan");
		$data = array(

			'nik' => $nik,
			'catatan_1' => $masukan,
			'catatan_2' => $tanggapan,
			'kesimpulan'  => $kesimpulan,
			"tujuanPenilaian" => $finaltujuan

		);


		$this->db->insert("tbl_evaluasi_catatan", $data);
		$jsonmsg = array(
			"hasil" => 'true',
		);
	}
	public function insertkategori6s()
	{

		$nik = $this->input->post("nikcore");
		$finaltujuan = $this->input->post("finaltujuan"); // kategori
		$targetkpi = $this->input->post("targetkpi"); // kategori
		$nilaikpi = $this->input->post("nilaikpi"); // kategori
		$realisasikpi = $this->input->post("realisasikpi"); // kategori
		$bobotkpi = $this->input->post("bobotkpi"); // kategori
		$skor = $this->input->post("skor"); // kategori

		$masukan = $this->input->post("masukan");
		$tanggapan = $this->input->post("tanggapan");
		$kesimpulan = $this->input->post("kesimpilan");
		$data = array(

			'nik' => $nik,
			'targetkpi' => $targetkpi,
			'nilaikpi' => $nilaikpi,
			'realisasikpi'  => $realisasikpi,
			"bobotkpi" => $bobotkpi,
			"skorkpi" => $skor,

		);


		$this->db->insert("tbl_evaluasi_kinerja", $data);
		$jsonmsg = array(
			"hasil" => 'true',
		);
	}

	public function print($nik)
	{
		$data['data'] = $this->m_data->getDetailsatu($nik);
		$data['header'] = $this->m_data->getHeader($nik);
		$data['datacore'] = $this->m_data->getDetailDua($nik);
		$data['datamanagerial'] = $this->m_data->getDetailTiga($nik);
		$data['dataDisiplin'] = $this->m_data->getDetailEmpat($nik);

		$data['produktifitas'] = $this->m_data->getKesimpulanSatu($nik);
		$data['core'] = $this->m_data->getKesimpulanDua($nik);
		$data['managerial'] = $this->m_data->getKesimpulanTiga($nik);
		$data['disiplin'] = $this->m_data->getKesimpulanEmpat($nik);
		$data['evaluasi'] = $this->m_data->getevaluasi($nik);
		$data['kinerja'] = $this->m_data->getkinerja($nik);
		$data['catatan'] = $this->m_data->getcatatan($nik);
		$data['kesimpulan'] = $this->m_data->getkesimpulan($nik);

		$this->load->view("vprint", $data);
	}

	public function doUpdate_v2()
	{
		$this->form_validation->set_rules('nik_baru', 'nik_baru', 'required');

		$this->load->library('ciqrcode'); //pemanggilan library QR CODE

		$config['cacheable']    		= true; //boolean, the default is true
		$config['cachedir']             = '/assets/'; //string, the default is application/cache/
		$config['errorlog']             = '/assets/'; //string, the default is application/logs/
		$config['imagedir']             = '/assets/upload/qr'; //direktori penyimpanan qr code
		$config['quality']              = true; //boolean, the default is true
		$config['size']                 = '1024'; //interger, the default is 1024
		$config['black']                = array(224, 255, 255); // array, default is array(255,255,255)
		$config['white']                = array(70, 130, 180); // array, default is array(0,0,0)
		$this->ciqrcode->initialize($config);

		$image_name = 'aa' . '.png'; //buat name dari qr code sesuai dengan nim

		$params['data'] = 0100032500; //data yang akan di jadikan QR CODE
		$params['level'] = 'H'; //H=High
		$params['size'] = 10;
		// $params['savename'] = FCPATH . $config['imagedir'] . 'sss.jpg'; //simpan image QR CODE ke folder assets/images/
		$params['savename'] = FCPATH . $config['imagedir'] . $image_name; //simpan image QR CODE ke folder assets/images/

		$this->ciqrcode->generate($params); // fungsi untuk generate QR CODE

		// $input17['ttd_qr'] = $image_name; //simpan ke database	

		$input17['ttd_qr'] = 's'; //simpan ke database	
	}



	// $save = $this->m_query->update_data('tbl_karyawan_historical_violance', $input17, $where);
	// if ($save) {
	// 	$response = [
	// 		'message'	=> 'Data berhasil disimpan',
	// 		'status'	=> 'success'
	// 	];
	// } else {
	// 	$response = [
	// 		'message'	=> 'Data gagal disimpan',
	// 		'status'	=> 'error'
	// 	];
	// }

	// output_json($response);


	public function doUpdate_v23()
	{
		$this->form_validation->set_rules('nik_baru', 'nik_baru', 'required');

		// Load library QR CODE
		$this->load->library('ciqrcode');

		// Konfigurasi QR CODE
		$config['cacheable'] = true;
		$config['cachedir'] = './assets/';
		$config['errorlog'] = './assets/';
		$config['imagedir'] = './uploads/qr/';
		$config['quality'] = true;
		$config['size'] = 1024;
		$config['black'] = array(224, 255, 255);
		$config['white'] = array(70, 130, 180);
		$this->ciqrcode->initialize($config);

		$params['data'] = '0100032500'; // Data yang akan dijadikan QR CODE
		$params['level'] = 'H';
		$params['size'] = 10;
		$params['savename'] = FCPATH . $config['imagedir'] . 'sss.png'; // Simpan image QR CODE ke folder assets/images/
		$this->ciqrcode->generate($params);

		// ... (kode lain yang di-comment)

		// Tidak ada kebutuhan untuk me-load library 'qrcode' secara manual di sini, karena sudah di-load pada baris 6.

		// output_json($response);
	}




	public function doUpdate_v21()
	{
		$this->form_validation->set_rules('nik_baru', 'nik_baru', 'required');
		if ($this->form_validation->run() === TRUE) {
			$id = $this->input->post('id_historical_violance');
			$where = array('id_historical_violance' => $id);
			$input17['status_hr_manager'] = $this->input->post('status_hr_manager');
			$input17['note_hr_manager'] = $this->input->post('note_hr_manager');
			$input17['user_update'] = 0100032500;
			$input17['date_update'] = date("Y-m-d H:m:s");
			$nik = '0100032500';
			$status_hr_manager = $this->input->post('status_hr_manager');
			$this->load->library('ciqrcode'); //pemanggilan library QR CODE

			$config['cacheable']    		= true; //boolean, the default is true
			$config['cachedir']             = './assets/'; //string, the default is application/cache/
			$config['errorlog']             = './assets/'; //string, the default is application/logs/
			$config['imagedir']             = './upload'; //direktori penyimpanan qr code
			$config['quality']              = true; //boolean, the default is true
			$config['size']                 = '1024'; //interger, the default is 1024
			$config['black']                = array(224, 255, 255); // array, default is array(255,255,255)
			$config['white']                = array(70, 130, 180); // array, default is array(0,0,0)
			$this->ciqrcode->initialize($config);

			$image_name = 'ss' . '.png'; //buat name dari qr code sesuai dengan nim

			$params['data'] = $nik; //data yang akan di jadikan QR CODE
			$params['level'] = 'H'; //H=High
			$params['size'] = 10;
			$params['savename'] = FCPATH . $config['imagedir'] . $image_name; //simpan image QR CODE ke folder assets/images/
			$this->ciqrcode->generate($params); // fungsi untuk generate QR CODE

			$input17['ttd_qr'] = $image_name; //simpan ke database	


			$save = $this->m_query->update_data('tbl_karyawan_historical_violance', $input17, $where);
			$save = "";
			if ($save) {
				$response = [
					'message'	=> 'Data berhasil disimpan',
					'status'	=> 'success'
				];
			} else {
				$response = [
					'message'	=> 'Data gagal disimpan',
					'status'	=> 'error'
				];
			}
		} else {
			$response = [
				'message'	=> 'Akses gagal',
				'status'	=> 'warning'
			];
		}
		// output_json($response);
	}

	public function getnik($nik)
	{
		// $nik = '01000325000';
		$nama = $this->input->post('nama');
		$prodi = $this->input->post('prodi');
		$this->load->library('ciqrcode'); //pemanggilan library QR CODE
		$config['cacheable'] = true; //boolean, the default is true
		$config['cachedir'] = './assets/'; //string, the default is application/cache/
		$config['errorlog'] = './assets/'; //string, the default is application/logs/
		$config['imagedir'] = './assets/uploads/qr/'; //direktori penyimpanan qr code
		$config['quality'] = true; //boolean, the default is true
		$config['size'] = '1024'; //interger, the default is 1024
		$config['black'] = array(224, 255, 255); // array, default is array(255,255,255)
		$config['white'] = array(70, 130, 180); // array, default is array(0,0,0)
		$this->ciqrcode->initialize($config);
		$image_name = $nik . '.png'; //buat name dari qr code sesuai dengan nik
		$params['data'] = $nik; //data yang akan di jadikan QR CODE
		$params['level'] = 'H'; //H=High
		$params['size'] = 10;
		$params['savename'] = FCPATH . $config['imagedir'] . $image_name; //simpan image QR CODE ke folder assets/images/
		$this->ciqrcode->generate($params); // fungsi untuk generate QR CODE
		return $image_name;
	}
	public function generator()
	{
		$nik = $this->getnik('0200032500');
		$nik2 = $this->getnik('0300032500');
		$nik3 = $this->getnik('0400032500');
	}
	public function nilaihrd($nik)
	{
		$data['data'] = $this->m_data->getDetailsatu($nik);
		$data['header'] = $this->m_data->getHeader($nik);
		$data['datacore'] = $this->m_data->getDetailDua($nik);
		$data['datamanagerial'] = $this->m_data->getDetailTiga($nik);
		$data['dataDisiplin'] = $this->m_data->getDetailEmpat($nik);
		$data['produktifitas'] = $this->m_data->getKesimpulanSatu($nik);
		$data['core'] = $this->m_data->getKesimpulanDua($nik);
		$data['managerial'] = $this->m_data->getKesimpulanTiga($nik);
		$data['disiplin'] = $this->m_data->getKesimpulanEmpat($nik);
		$data['evaluasi'] = $this->m_data->getevaluasi($nik);
		$data['kinerja'] = $this->m_data->getkinerja($nik);
		$data['catatan'] = $this->m_data->getcatatan($nik);
		$data['disiplinkaryawan'] = $this->m_data->getDisiplinKaryawan();

		$this->load->view("vnilaihrd", $data);
	}

	public function printdoblank()
	{

		$this->depo = $_SESSION['user_branch'];
		$font = null;
		$doawal_t  = trim($this->input->post("doawal"));
		$doAkhir_t = trim($this->input->post("doAkhir"));
		$doawal = trim(str_replace("'", "", $doawal_t));
		$doAkhir = trim(str_replace("'", "", $doAkhir_t));

		$docDO   = $this->M_rute->printRange($doawal, $doAkhir);

		// $this->M_rute->MPrintDO($dataMulti, $font);
		$this->m_print->m_print($font);


		// var_dump($docDO);
		// die;

		// if (!empty($docDO)) {
		//     for ($i = 0; $i < count($docDO); $i++) {
		//         $nodo = $docDO[$i]->szDocId;
		//         $data    = $this->M_rute->getDOPrint($nodo);
		//         $dataMulti[] = array(
		//             "$i" => $data,
		//         );
		//     }
		//     // var_dump($dataMulti);
		//     // die;
		//     $convert    = implode("','", array_column($docDO, 'szDocId'));
		//     $this->MDeliveryOrder->update_Print_multiple_dms($convert);
		//     $this->MDeliveryOrder->update_Print_multiple($convert);
		//     $this->m_doblanko->MPrintDO($dataMulti, $font);
		//     // $this->m_doblankonew->generate_pdf();
		// } else {
		//     die;
		//     // $this->session->set_flashdata("print_err", "do tidak di temukan");
		//     // redirect("entry/DeliveryOrder");
		// }


	}

	public function createacount()
	{
		$data['judul'] = 'Tambah Akun';
		$this->load->view("template/header", $data);
		$this->load->view("acount");
		$this->load->view("template/footer");
	}
	public function createacountpsikotest()
	{
		$data['judul'] = '';
		$this->load->view("template/header", $data);
		$this->load->view("acountpsikotest");
		$this->load->view("template/footer");
	}
	public function listviewacount()
	{
		$data['data'] = $this->m_data->getuserpelamar();
		$data['judul'] = 'User Pelamar';
		$this->load->view("template/header", $data);
		$this->load->view("listuserkandidat", $data);
		$this->load->view("template/footer");
	}


	function insertAcount()
	{
		$username = $this->input->post("username");
		$nama = $this->input->post("nama");
		$password = $this->input->post("password");
		$data_email = $this->db->query(" SELECT * FROM user_pelamar 
		WHERE email LIKE '%$username%';")->row_array();

		// echo $data_email['email'];
		// die;

		if ($data_email['email'] != $this->input->post('username')) {
			$data = array(
				'email' => $username,
				'nama' => $nama,
				'password' => $password,
				'active' => 1
			);

			$this->db->insert("user_pelamar", $data);
		} else {
			echo 'data sudah ada';
		}
	}
	function insertAcountpsikotest()
	{
		$username = $this->input->post("username");
		$nama = $this->input->post("nama");
		$password = $this->input->post("password");
		$jabatan = $this->input->post("jabatan");
		$nohp = $this->input->post("nohp");
		$data_email = $this->db->query("SELECT
											* 
											FROM `companyprofile`.`user_kuis`
											WHERE username LIKE '%$username%'")->row_array();

		// echo $data_email['email'];
		// die;
		$date = date("Y-m-d");
		if ($data_email['username'] != $this->input->post('username')) {
			$data = array(
				'username' => $username,
				'usernama' => $nama,
				'password' => $password,
				'status_daftar' => 1,
				'tanggal_daftar' => $date,
				'posisi' => $jabatan,
				'nohp' => $nohp

			);

			$this->db->insert("user_kuis", $data);


			$this->session->set_flashdata('massage', '<div class="alert alert-success" style="width:1250px;"> 
			<h4><strong> Success !</strong> Data berhasil disimpan.</h4> </div>');
			redirect('c_psikotes/dataloginpsikotes');
		} else {
			echo 'data sudah ada';
		}

		redirect("c_interview/createacountpsikotest");
	}



	public function excelreportacount()
	{
		$spreadsheet = new Spreadsheet();

		// Buat sheet pertama
		$sheet1 = $spreadsheet->getActiveSheet();
		$sheet1->setTitle('TOTAL PELAMAR');
		$start = $this->input->post("start");
		$end = $this->input->post("end");
		// echo $start;
		// echo $end;
		$data1 = $this->m_data->getPelamaracount();
		// var_dump($data1);
		// Isi data di sheet pertama
		$sheet1->setCellValue('A4', 'USERNAME');
		$sheet1->setCellValue('B4', 'PASSWORD');
		$sheet1->getStyle('A4:B4')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

		$no = 5;

		foreach ($data1 as $p) {
			$sheet1->setCellValue('A' . $no, $p->email);
			$sheet1->setCellValue('B' . $no, $p->password);
			$sheet1->getStyle('A' . $no . ':B' . $no)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
			$no++;
		}
		// Set border
		// Konfigurasi header untuk ekspor
		$filename = 'test_excel_export.xlsx';
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="' . $filename . '"');
		header('Cache-Control: max-age=0');
		$writer = new Xlsx($spreadsheet);
		$writer->save('php://output');
	}
}
