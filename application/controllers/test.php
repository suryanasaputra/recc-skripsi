<?php
defined('BASEPATH') or exit('No direct script access allowed');

class test extends CI_Controller
{

    /**
     * Index Page for this controller.
     *
     * Maps to the following URL
     * 		http://example.com/index.php/welcome
     *	- or -
     * 		http://example.com/index.php/welcome/index
     *	- or -
     * Since this controller is set as the default controller in
     * config/routes.php, it's displayed at http://example.com/
     *
     * So any other public methods not prefixed with an underscore will
     * map to /index.php/welcome/<method_name>
     * @see https://codeigniter.com/userguide3/general/urls.html
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Auth_model');
        $this->load->model('test_model');
        $this->load->model('M_user');
    }

    public function index()
    {
        $this->load->view('login');
    }
    public function startDisc()
    {
        $this->load->view('psikotest/startDisc');
    }
    public function startKetelitian()
    {
        $this->load->view('psikotest/startKetelitian');
    }
    public function startDeterAngka()
    {
        $this->load->view('psikotest/startDeretangka');
    }
    public function testDeretangka()
    {
        $bataswaktu = 900;

        if (!$this->session->userdata('mulai_timestamp_ketelitian2')) {
            $this->session->set_userdata('mulai_timestamp_ketelitian2', time());
        }

        $ts1 = $this->session->userdata('mulai_timestamp_ketelitian2');
        $seconds_diff = time() - $ts1;

        $data = [
            'bataswaktu' => $bataswaktu,
            'seconds_diff' => $seconds_diff,
            'soal' => $this->test_model->getSoalKetelitian2(
                $this->session->userdata('id')
            )
        ];

        $this->session->set_userdata('mulai_kuis_ketelitian2', 'ya');

        // template Materio
        $this->load->view('psikotest/testDeret', $data);
    }
    public function verifikasitoken()
    {
        $token = $this->input->post('token');
        $verify = $this->M_user->verify($token);
        // var_dump($verify);
        // die;
        if ($verify) {
            redirect('test/startDisc');
        } else {
            redirect('C_id/lowonganPekerjaan');
        }
    }
    public function testDisc()
    {
        // AUTH ADMIN

        $data['scores'] = $this->test_model->get_score_disc();
        // var_dump($data['scores']);
        // die;
        $this->load->view('psikotest/testDisc', $data);
    }
    public function soalDisc()
    {

        $bataswaktu = 600;

        if (!$this->session->userdata('mulai_timestamp_disc')) {
            $this->session->set_userdata('mulai_timestamp_disc', time());
        }

        $seconds_diff = time() - $this->session->userdata('mulai_timestamp_disc');
        $this->session->set_userdata('mulai_kuis_profile', 'ya');

        $data = [
            'jumlah_soal'   => $this->test_model->jumlah_soaldisc(),
            'soal'          => $this->test_model->get_soaldisc(),
            'bataswaktu'    => $bataswaktu,
            'seconds_diff'  => $seconds_diff
        ];

        $this->load->view('psikotest/testDisc', $data);
    }
    public function simpanDisc()
    {
        // Mengecek apakah user sudah login
        // if (!$this->session->userdata("login")) {
        //     redirect(base_url('login'));
        //     exit;
        // }

        $bataswaktu = 600; // Batas waktu dalam detik
        $ts1 = $this->session->userdata("mulai_timestamp_disc");
        $ts2 = time();
        $seconds_diff = $ts2 - $ts1; // Selisih waktu

        $id_user = $this->session->userdata('id'); // Mendapatkan id_user dari session
        $tipe_disc = $this->input->post('tipe_disc'); // Mendapatkan tipe_disc dari POST
        $jawaban_disc_m = $this->input->post('jawaban_disc_m');
        $jawaban_disc_l = $this->input->post('jawaban_disc_l');
        // var_dump($jawaban_disc_m);
        // die;
        // Query untuk menyimpan data
        $data = [];
        $tipeDisc = 1;
        $counting = 1;
        $countingl = 1;
        for ($i = 0; $i < count($jawaban_disc_m); $i++) {
            array_push($data, array(
                "id" => $id_user,
                "tipe_disc" => $tipeDisc++,
                "jawaban_disc_m" => $jawaban_disc_m[$counting++],
                'jawaban_disc_l' => $jawaban_disc_l[$countingl++]
            ));
        }
        // var_dump($data);
        // die;

        $this->db->insert_batch("score_disc", $data);

        // Mendapatkan log jawaban yang ada

        // Jika ada nilai untuk insert

        // Menjalankan query

        // Mengecek apakah waktu habis atau selesai
        if ($seconds_diff > $bataswaktu) {
            $this->session->set_userdata("mulai_profile", 'ya');
            $selesai = "Waktu menyelesaikan soal sudah habis!";
            $img = '../assets/img/timeup.png';
            $title = "WAKTU HABIS";
        } else {
            if ($this->input->post('submit')) {
                $this->session->set_userdata("mulai_profile", 'ya');
            }
            $selesai = "Anda sudah menyelesaikan soal!";
            $img = '../assets/img/finish.png';
            $title = "SELESAI";
        }

        // Mengirimkan response dalam format JSON
        // echo json_encode(array("status" => TRUE, "title" => $title, "img" => $img, "selesai" => $selesai));
        redirect('test/startDisc');
    }

    // public function simpan

    // Fungsi untuk menghitung batas waktu
    public function hitung_waktu()
    {
        $bataswaktu = 600; // 10 menit
        $ts1 = $_SESSION["mulai_timestamp_mbti"];
        $ts2 = time();
        $seconds_diff = $ts2 - $ts1;

        if ($seconds_diff > $bataswaktu) {
            echo json_encode(['status' => 'Waktu habis']);
        } else {
            echo json_encode(['status' => 'Waktu tersisa', 'seconds_left' => $bataswaktu - $seconds_diff]);
        }
    }


    public function testKetelitian()
    {
        $bataswaktu = 600;

        if (!$this->session->userdata('mulai_timestamp_ketelitian1')) {
            $this->session->set_userdata('mulai_timestamp_ketelitian1', time());
        }

        $seconds_diff = time() - $this->session->userdata('mulai_timestamp_ketelitian1');

        $data = [
            'bataswaktu' => $bataswaktu,
            'seconds_diff' => $seconds_diff > $bataswaktu ? $bataswaktu - 1 : $seconds_diff,
            'soal' => $this->test_model->get_soalketelitian($this->session->userdata('id'))
        ];

        $this->load->view('psikotest/testKetelitian', $data);
    }

    public function simpan_jawaban()
    {
        $this->test_model->simpan_jawaban(
            $this->session->userdata('id'),
            $this->input->post()
        );
        echo json_encode(['status' => 'ok']);
    }

    public function selesai()
    {
        $this->session->set_userdata('mulai_ketelitian1', 'selesai');
        echo json_encode([
            'title' => 'SELESAI',
            'selesai' => 'Anda sudah menyelesaikan test',
            'img' => base_url('assets/img/finish.png')
        ]);
    }


    // Menampilkan daftar soal diskusi
    public function soaldicmaster()
    {
        $data['soal_disc'] = $this->test_model->get_all_soal();
        $this->load->view('Template/header');
        $this->load->view('masterDisc', $data);
        $this->load->view('Template/footer');
    }
    public function soalMasterDeret()
    {
        $data['soal_ketelitian_2'] = $this->test_model->ketelitian2_get_all_soal();
        $this->load->view('Template/header');
        $this->load->view('masterDeretAngka', $data);
        $this->load->view('Template/footer');
    }

    // Menambah soal diskusi baru
    public function add()
    {
        if ($this->input->post()) {
            $data = array(
                'deskripsi_disc' => $this->input->post('deskripsi_disc'),
                'tipe_disc' => $this->input->post('tipe_disc'),
                'jawaban_disc_m' => $this->input->post('jawaban_disc_m'),
                'jawaban_disc_l' => $this->input->post('jawaban_disc_l')
            );
            $this->test_model->insert_soal($data);
            redirect('test/soaldicmaster');
        }
    }

    // Mengedit soal diskusi
    public function edit($id)
    {
        $data['soal'] = $this->test_model->get_soal_by_id($id);

        if ($this->input->post()) {
            $updated_data = array(
                'deskripsi_disc' => $this->input->post('deskripsi_disc'),
                'tipe_disc' => $this->input->post('tipe_disc'),
                'jawaban_disc_m' => $this->input->post('jawaban_disc_m'),
                'jawaban_disc_l' => $this->input->post('jawaban_disc_l')
            );
            $this->test_model->update_soal($id, $updated_data);
            redirect('test/soaldicmaster');
        }
    }

    // Menghapus soal diskusi
    public function delete($id)
    {
        $this->test_model->delete_soal($id);
        redirect('soaldisccontroller');
    }
}
