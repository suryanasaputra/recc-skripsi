<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Endroid\QrCode\QrCode;


require 'vendor/autoload.php';

use phpDocumentor\Reflection\DocBlock\Tags\Var_;

defined('BASEPATH') or exit('No direct script access allowed');
$autoload['time_zone'] = date_default_timezone_set('Asia/Jakarta');
class C_psikotes extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->helper(array('download'));
		$this->load->model('m_data');
		$this->load->model('M_psikotest');

		if (!isset($_SESSION['username']))
			redirect('c_login');
	}

	public function dataloginpsikotes()
	{


		// $curl = curl_init();
		// curl_setopt($curl, CURLOPT_URL, "hrd.tvip.co.id/rest_server/api/login/index");
		// curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
		// $result = curl_exec($curl);
		// curl_close($curl);

		// $data = json_decode($result, true);
		$data['loginpsikotes'] = $this->m_data->dataloginpsikotes()->result();
		// $data['hasil'] = $this->m_data->scorepsikotes()->result();
		$data['judul'] = "User Psikotest";
		$this->load->view('Template/header', $data);
		$this->load->view('v_dataloginpsikotes', $data);
		$this->load->view('Template/footer');
	}
	public function filterdataloginpsikotes()
	{


		$curl = curl_init();
		curl_setopt($curl, CURLOPT_URL, "hrd.tvip.co.id/rest_server/api/login/index");
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
		$result = curl_exec($curl);
		curl_close($curl);

		$data = json_decode($result, true);
		$data['loginpsikotes'] = $this->m_data->filterdataloginpsikotes()->result();
		$data['hasil'] = $this->m_data->scorepsikotes()->result();
		$this->load->view('v_dataloginpsikotes', $data);
	}


	public function nilaiExel($id_user)
	{
		// $data['exel'] = $this->m_data->get_noktp($noktp);
		$data['exel'] = $this->db->query("SELECT * FROM user_kuis where id = $id_user")->row();
		// var_dump($data['exel']);
		// die;
		$this->load->view('nilai_exel', $data);
	}
	public function insertNilai()
	{

		$data = array(
			'nilai' => $this->input->post('nilai'),
			'id_user' => $this->input->post('id')

		);

		$this->db->insert('hasil_exel', $data);
		redirect('C_psikotes/datahasilpsikotes');
	}

	public function datascoremultiplechoice()
	{
		$data['scoremultiplechoice'] = $this->m_data->scoremultiplechoice()->result();
		$this->load->view('v_scoremultiplechoice', $data);
	}

	public function dpsikotes()
	{
		$data['hasilpsikotes'] = $this->m_data->scorepsikotes()->result();
		$data['rekomendasi'] = $this->m_data->datakandidat()->result_array();
		$this->load->view('v_scorepsikotes', $data);
	}

	public function update_status_rekomendasi()
	{

		$di_id = $this->input->post('di_id');
		$id_lamaran = $this->input->post('idlam');
		$tanggal = $this->input->post('tanggal_interview');
		$jam = $this->input->post('jam_interview');
		$lokasi = $this->input->post('lokasi');
		$jabatan = $this->input->post("posisi");
		$no_ktp = $this->input->post('di_no_ktp');
		$input['di_no_ktp'] = $this->input->post('di_no_ktp');
		$input['di_status_rekomendasi'] = '1';
		$input['di_status_jadwal'] = '1';
		$input['departement'] = $this->input->post("departement");

		$data = array(
			'posisi' => $jabatan,
			'nama_lengkap' => $this->input->post('nama'),
			'no_ktp' => $this->input->post('di_no_ktp'),
			'nama_pewawancara_1' => $this->input->post('pewawancara'),
			'status' => 1,
			'id_lamaran' => $id_lamaran,
			'tanggal_interview' => $tanggal,
			'jam_interview' => $jam,
			'lokasi_interview' => $lokasi,
			'id_lamaran' => $id_lamaran

		);

		// var_dump($data);
		// die;

		$this->db->insert('jadwal_interview', $data);


		$this->session->set_flashdata('massage', '<div class="alert alert-success" style="width:1250px;"> 
			<h4><strong> Success !</strong> Data berhasil Disimpan.</h4> </div>');
		redirect('c_interview/jadwalinterview');
	}


	public function update_status_rekomendasioff()
	{

		$di_id = $this->input->post('di_id');
		$id_lamaran = $this->input->post('id_lamaran');
		$tanggal = $this->input->post('tanggal_interview');
		$jam = $this->input->post('jam_interview');
		$lokasi = $this->input->post('lokasi');
		// $dept = $this->input->post('departement');
		$jabatan = $this->input->post("posisi");
		$no_ktp = $this->input->post('di_no_ktp');
		$input['di_no_ktp'] = $this->input->post('di_no_ktp');
		$input['di_status_rekomendasi'] = '1';
		$input['di_status_jadwal'] = '1';
		$input['departement'] = $this->input->post("departement");

		// $where = array('di_id' => $di_id);
		// $ubah = $this->m_data->update_biodata('data_induk', $input, $where);

		$data = array(
			'posisi' => $jabatan,
			'nama_lengkap' => $this->input->post('nama'),
			'no_ktp' => $this->input->post('di_no_ktp'),
			'nama_pewawancara_1' => $this->input->post('pewawancara'),
			'status' => 2,
			'id_lamaran' => $id_lamaran,
			'tanggal_interview' => $tanggal,
			'jam_interview' => $jam,
			'lokasi_interview' => $lokasi

		);

		$this->db->insert('jadwal_interview', $data);


		$this->session->set_flashdata('massage', '<div class="alert alert-success" style="width:1250px;"> 
			<h4><strong> Success !</strong> Data berhasil Disimpan.</h4> </div>');
		redirect('c_interview/jadwalinterview');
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


	public function search()
	{
		$keyword = $this->input->post('keyword');
		// $data['hasilpsikotes'] = $this->m_data->scorepsikotes()->result();
		$data['hasilpsikotes'] = $this->m_data->get_hasil_keyword($keyword);
		$data['rekomendasi'] = $this->m_data->datakandidat()->result_array();
		$this->load->view('v_scorepsikotes', $data);
		// $this->debug($data);
		// exit;
	}


	public function datahasilpsikotes()
	{

		// $curl = curl_init();
		// curl_setopt($curl, CURLOPT_URL,"http://hrd.tvip.co.id/rest_server/api/login/index");
		// curl_setopt($curl, CURLOPT_RETURNTRANSFER,1);
		// $result = curl_exec($curl);
		// curl_close($curl);

		// $data = json_decode($result, true);

		// $data['data'];

		$data['hasilpsikotes'] = $this->m_data->scorepsikotes()->result();
		// 	$this->debug($data['hasilpsikotes']);
		// exit;
		$data['judul'] = "SCORE PSIKOTES";

		$this->load->view('v_scorepsikotes', $data);
		// 	$this->debug($data['rekomendasi']);
		// exit;
	}
	public function datahasilpsikotesfilter()
	{

		// $curl = curl_init();
		// curl_setopt($curl, CURLOPT_URL,"http://hrd.tvip.co.id/rest_server/api/login/index");
		// curl_setopt($curl, CURLOPT_RETURNTRANSFER,1);
		// $result = curl_exec($curl);
		// curl_close($curl);

		// $data = json_decode($result, true);

		// $data['data'];
		$status = $this->input->post("status");
		$data['hasilpsikotes'] = $this->m_data->scorepsikotesfilter($status)->result();
		// 	$this->debug($data['hasilpsikotes']);
		// exit;
		$data['excel'] = $this->m_data->scoreExcel()->result();
		$data['rekomendasi'] = $this->m_data->datakandidat()->result_array();
		$this->load->view('v_scorepsikotes', $data);
		// 	$this->debug($data['rekomendasi']);
		// exit;
	}

	public function datascoreketelitian()
	{
		$data['scoreketelitian'] = $this->m_data->scoreketelitian()->result();
		$this->load->view('v_scoreketelitian', $data);
	}

	public function datascorembti()
	{
		$data['scorembti'] = $this->m_data->scorembti()->result();
		$this->load->view('v_scorembti', $data);
	}

	public function datascoreexcel()
	{
		$data['scoreexcel'] = $this->m_data->scoreexcel()->result();
		$this->load->view('v_scoreexcel', $data);
	}

	public function downloadexcel($id)
	{
		$fileinfo = $this->m_data->downloadexcel($id);
		// var_dump(	$fileinfo);
		// die;
		$file = 'http://assessment.tvip.co.id/essay/jawaban_excel/' . $fileinfo['jawaban'];
		// echo $file;
		// die;
		force_download($file, NULL);
	}

	public function report($id)
	{
		// Buat objek PHPExcel
		$objPHPExcel = new PHPExcel();

		// Buat sheet pertama
		$objPHPExcel->setActiveSheetIndex(0);
		$objPHPExcel->getActiveSheet()->setTitle('Test 1');
		// Merge sel 4 kolom
		$objPHPExcel->getActiveSheet()->setCellValue('A1', 'D');
		$objPHPExcel->getActiveSheet()->mergeCells('A1:C1');
		$objPHPExcel->getActiveSheet()->setCellValue('D1', 'I');
		$objPHPExcel->getActiveSheet()->mergeCells('D1:F1');
		$objPHPExcel->getActiveSheet()->setCellValue('G1', 'S');
		$objPHPExcel->getActiveSheet()->mergeCells('G1:I1');
		$objPHPExcel->getActiveSheet()->setCellValue('J1', 'C');
		$objPHPExcel->getActiveSheet()->mergeCells('J1:L1');
		$objPHPExcel->getActiveSheet()->setCellValue('M1', '*');
		$objPHPExcel->getActiveSheet()->mergeCells('M1:O1');
		$objPHPExcel->getActiveSheet()->getStyle('A1')->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
		$objPHPExcel->getActiveSheet()->getStyle('D1')->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
		$objPHPExcel->getActiveSheet()->getStyle('G1')->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
		$objPHPExcel->getActiveSheet()->getStyle('J1')->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
		$objPHPExcel->getActiveSheet()->getStyle('M1')->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

		$u = $this->m_data->getScorepsikotest($id);

		$objPHPExcel->getActiveSheet()->setCellValue('A2', 'M');
		$objPHPExcel->getActiveSheet()->setCellValue('B2', 'L');
		$objPHPExcel->getActiveSheet()->setCellValue('C2', 'CHG');

		$objPHPExcel->getActiveSheet()->setCellValue('D2', 'M');
		$objPHPExcel->getActiveSheet()->setCellValue('E2', 'L');
		$objPHPExcel->getActiveSheet()->setCellValue('F2', 'CHG');

		$objPHPExcel->getActiveSheet()->setCellValue('G2', 'M');
		$objPHPExcel->getActiveSheet()->setCellValue('H2', 'L');
		$objPHPExcel->getActiveSheet()->setCellValue('I2', 'CHG');


		$objPHPExcel->getActiveSheet()->setCellValue('J2', 'M');
		$objPHPExcel->getActiveSheet()->setCellValue('K2', 'L');
		$objPHPExcel->getActiveSheet()->setCellValue('L2', 'CHG');

		$objPHPExcel->getActiveSheet()->setCellValue('M2', 'M');
		$objPHPExcel->getActiveSheet()->setCellValue('N2', 'L');
		$objPHPExcel->getActiveSheet()->setCellValue('O2', 'CHG');

		$objPHPExcel->getActiveSheet()->setCellValue('A3', $u->MOST_D);
		$objPHPExcel->getActiveSheet()->setCellValue('B3', $u->LEAST_D);
		$objPHPExcel->getActiveSheet()->setCellValue('C3', $u->MOST_D - $u->LEAST_D);
		$objPHPExcel->getActiveSheet()->setCellValue('D3', $u->MOST_I);
		$objPHPExcel->getActiveSheet()->setCellValue('E3', $u->LEAST_I);
		$objPHPExcel->getActiveSheet()->setCellValue('F3', $u->MOST_I - $u->LEAST_I);
		$objPHPExcel->getActiveSheet()->setCellValue('G3', $u->MOST_S);
		$objPHPExcel->getActiveSheet()->setCellValue('H3', $u->LEAST_S);
		$objPHPExcel->getActiveSheet()->setCellValue('I3', $u->MOST_S - $u->LEAST_S);
		$objPHPExcel->getActiveSheet()->setCellValue('J3', $u->MOST_C);
		$objPHPExcel->getActiveSheet()->setCellValue('K3', $u->LEAST_C);
		$objPHPExcel->getActiveSheet()->setCellValue('L3', $u->MOST_C - $u->LEAST_C);
		$objPHPExcel->getActiveSheet()->setCellValue('M3', $u->MOST_0);
		$objPHPExcel->getActiveSheet()->setCellValue('N3', $u->LEAST_0);
		$objPHPExcel->getActiveSheet()->setCellValue('O3', $u->MOST_0 - $u->LEAST_0);

		// Buat sheet kedua
		$objPHPExcel->createSheet(1);
		$objPHPExcel->setActiveSheetIndex(1);
		$objPHPExcel->getActiveSheet()->setTitle('Test 2');
		// Isi data di sheet kedua
		$objPHPExcel->getActiveSheet()->setCellValue('A1', 'MBTI');
		$objPHPExcel->getActiveSheet()->mergeCells('A1:C1');


		$objPHPExcel->getActiveSheet()->setCellValue('A2', 'KELEBIHAN');
		$objPHPExcel->getActiveSheet()->setCellValue('B2', 'KEKURANGAN');
		$objPHPExcel->getActiveSheet()->setCellValue('C2', 'HASIL');
		$kelebihan = str_replace("<br>", "\n", $u->jawaban_mbti_kelebihan);
		$kekurangan = str_replace("<br>", "\n", $u->jawaban_mbti_kekurangan);

		$objPHPExcel->getActiveSheet()->setCellValue('A3', $kelebihan);
		$objPHPExcel->getActiveSheet()->setCellValue('B3', $kekurangan);
		$objPHPExcel->getActiveSheet()->setCellValue('C3', $u->jawaban_mbti);




		// Buat sheet ketiga
		$objPHPExcel->createSheet(2);
		$objPHPExcel->setActiveSheetIndex(2);
		$objPHPExcel->getActiveSheet()->setTitle('Test 3');
		// Isi data di sheet ketiga
		$objPHPExcel->getActiveSheet()->setCellValue('A1', 'KETELITIAN 1 ');

		$objPHPExcel->getActiveSheet()->setCellValue('A2', 'B');
		$objPHPExcel->getActiveSheet()->setCellValue('B2', 'S');
		$objPHPExcel->getActiveSheet()->setCellValue('C2', 'TOTAL');

		$objPHPExcel->getActiveSheet()->setCellValue('A3', $u->HASIL_B);
		$objPHPExcel->getActiveSheet()->setCellValue('B3', $u->HASIL_S);
		$objPHPExcel->getActiveSheet()->setCellValue('C3', $u->TOTAL_KETELITIAN_1);

		$objPHPExcel->getActiveSheet()->mergeCells('A1:C1');




		// Buat sheet keempat
		$objPHPExcel->createSheet(3);
		$objPHPExcel->setActiveSheetIndex(3);
		$objPHPExcel->getActiveSheet()->setTitle('Test 4');
		// Isi data di sheet keempat
		$objPHPExcel->getActiveSheet()->setCellValue('A1', 'KETELITIAN 2 ');
		$objPHPExcel->getActiveSheet()->mergeCells('A1:C1');

		$objPHPExcel->getActiveSheet()->setCellValue('A2', 'JAWABAN 1');
		$objPHPExcel->getActiveSheet()->setCellValue('B2', 'JAWABAN 2');
		$objPHPExcel->getActiveSheet()->setCellValue('C2', 'TOTAL');
		$ketelitian = ($u->HASIL_JAWABAN_1 + $u->HASIL_JAWABAN_2) / 2;
		$objPHPExcel->getActiveSheet()->setCellValue('A3', $u->HASIL_JAWABAN_1);
		$objPHPExcel->getActiveSheet()->setCellValue('B3', $u->HASIL_JAWABAN_2);
		$objPHPExcel->getActiveSheet()->setCellValue('C3', $ketelitian);

		// Ekspor file Excel
		$filename = 'SCORE PSIKOTEST ' . $u->usernama . ' - ' . date("Y-m-d") . '.xlsx';
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="' . $filename . '"');
		header('Cache-Control: max-age=0');
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		$objWriter->save('php://output');
	}

	function getchart($id)
	{
		$data['disc'] = $this->m_data->getScorepsikotest($id);
		// var_dump($data);
		// die;
		$this->load->view("chart", $data);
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
		// $data1 = $this->m_data->getPelamaracount();
		$data1 = $this->m_data->dataloginpsikotes()->result();

		// var_dump($data1);
		// Isi data di sheet pertama
		$sheet1->setCellValue('A4', 'USERNAME');
		$sheet1->setCellValue('B4', 'PASSWORD');
		$sheet1->getStyle('A4:B4')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

		$no = 5;

		foreach ($data1 as $p) {
			$sheet1->setCellValue('A' . $no, $p->username);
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


	public function datahasilpsikotesmanual()
	{

		// $curl = curl_init();
		// curl_setopt($curl, CURLOPT_URL,"http://hrd.tvip.co.id/rest_server/api/login/index");
		// curl_setopt($curl, CURLOPT_RETURNTRANSFER,1);
		// $result = curl_exec($curl);
		// curl_close($curl);

		// $data = json_decode($result, true);

		// $data['data'];

		$data['hasilpsikotes'] = $this->m_data->scorepsikotesmanual();
		$data['judul'] = "Hasil Psikotest Manual";
		// 	$this->debug($data['hasilpsikotes']);
		// exit;
		$data['excel'] = $this->m_data->scoreExcel()->result();
		$data['rekomendasi'] = $this->m_data->datakandidat()->result_array();
		// $this->load->view('v_scorepsikotestmanual', $data);
		// 	$this->debug($data['rekomendasi']);
		$this->load->view('template/header', $data);
		$this->load->view('v_scorepsikotestmanual', $data);
		$this->load->view('template/footer');
		// exit;
	}





	public function getmbti($id)
	{

		$data['psikotest'] = $this->m_data->getScorepsikotest($id);
		$hasilD = (int)$data['psikotest']->MOST_D - (int)$data['psikotest']->LEAST_D;
		$hasilI = (int)$data['psikotest']->MOST_I - (int)$data['psikotest']->LEAST_I;
		$hasilS = (int)$data['psikotest']->MOST_S - (int)$data['psikotest']->LEAST_S;
		$hasilC = (int)$data['psikotest']->MOST_C - (int)$data['psikotest']->LEAST_C;




		$most = [
			'D' => $data['psikotest']->MOST_D,
			'I' => $data['psikotest']->MOST_I,
			'S' => $data['psikotest']->MOST_S,
			'C' => $data['psikotest']->MOST_C
		];
		$least = [
			'D' => $data['psikotest']->LEAST_D,
			'I' => $data['psikotest']->LEAST_I,
			'S' => $data['psikotest']->LEAST_S,
			'C' => $data['psikotest']->LEAST_C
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

		// echo $hasilmost;
		// die;
		// Output: Tipe tertinggi: C, Nilai: 89		//  var_dump($dataTable);
		// echo $hasilleast;
		//  die;
		// Data sifat
		$data['maskPublicSelf'] = $this->M_psikotest->getkesimpulanpsi($hasilmost);
		//  var_dump($maskPublicSelf);
		//  die;
		$data['corePrivateSelf'] = $this->M_psikotest->getkesimpulanpsi($hasilleast);
		$data['mirrorPerceivedSelf'] = $this->M_psikotest->getkesimpulanpsi($hasilmiror);
		$nilaiall = ['D' => $hasilD, 'I' => $hasilI, 'S' => $hasilS, 'C' => $hasilC];

		$nilaiTertinggi = max($nilaiall);              // ambil nilai terbesar
		$keyTertinggi   = array_search($nilaiTertinggi, $nilaiall); // cari key-nya


		$data['deskripsiKepribadian'] = $this->M_psikotest->getkesimpulanpsi($keyTertinggi);
		$data['jobMatch'] = $this->M_psikotest->getkesimpulanpsi($keyTertinggi);

		// var_dump($data['corePrivateSelf']);
		// die;
		// var_dump($data['psikotest']);
		// die;
		$this->load->view('exportpdfpsikotest', $data);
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
}
