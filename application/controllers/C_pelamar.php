<?php
defined('BASEPATH') or exit('No direct script access allowed');

class C_pelamar extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_jobs');
        $this->load->model('M_user');
    }

    /* ===== READ ===== */
    public function index()
    {
        $data['datadiri'] = $this->Datadiri_model->getAll();
        $this->load->view('datadiri_index', $data);
    }


    public function store1()
    {
        header('Content-Type: application/json');
        $this->load->library('upload');   // WAJIB

        /* ===== FOTO PAS ===== */
        $fotoPas = null;
        if (!empty($_FILES['fotoPAS']['name'])) {
            $config['upload_path']   = './uploads/pasfoto/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['file_name']     = 'pasfoto_' . time();
            $config['max_size']      = 2048;

            $this->upload->initialize($config);

            if (!$this->upload->do_upload('fotoPAS')) {
                echo json_encode([
                    'status' => false,
                    'message' => $this->upload->display_errors()
                ]);
                return;
            }

            $fotoPas = $this->upload->data('file_name');
        }

        /* ===== RESUME ===== */
        $resume = null;
        if (!empty($_FILES['resume']['name'])) {
            $config['upload_path']   = './uploads/resume/';
            $config['allowed_types'] = 'pdf';
            $config['file_name']     = 'resume_' . time();
            $config['max_size']      = 4096;

            $this->upload->initialize($config);

            if (!$this->upload->do_upload('resume')) {
                echo json_encode([
                    'status' => false,
                    'message' => $this->upload->display_errors()
                ]);
                return;
            }

            $resume = $this->upload->data('file_name');
        }

        $data = [
            'namaLengkap'        => $this->input->post('namaLengkap'),
            'tempatLahir'        => $this->input->post('tempatLahir'),
            'tanggalLahir'       => $this->input->post('tanggalLahir'),
            'jenisKelamin'       => $this->input->post('jenisKelamin'),
            'statusPernikahan'   => $this->input->post('statusPernikahan'),
            'pasFoto'            => $fotoPas,
            'noktp'              => $this->input->post('ktp'),
            'alamat'             => $this->input->post('alamat'),
            'telepon'            => $this->input->post('telepon'),
            'email'              => $this->input->post('email'),
            'namaAyah'           => $this->input->post('namaAyah'),
            'pekerjaanAyah'      => $this->input->post('pekerjaanAyah'),
            'alamatAyah'         => $this->input->post('alamatAyah'),
            'namaIbu'            => $this->input->post('namaIbu'),
            'pekerjaanIbu'       => $this->input->post('pekerjaanIbu'),
            'alamatIbu'          => $this->input->post('alamatIbu'),
            'pasangan'           => $this->input->post('pasangan'),
            'pekerjaanPasangan'  => $this->input->post('pekerjaanPasangan'),
            'pendidikanPasangan' => $this->input->post('pendidikanPasangan'),
            'id_user'            => $this->session->userdata('id'),
            'resume'             => $resume,
            'created_at'         => date('Y-m-d H:i:s')
        ];

        $this->db->insert('datadiri', $data);

        echo json_encode([
            'status' => true,
            'message' => 'Data pribadi berhasil disimpan'
        ]);
    }


    public function store2()
    {
        $tingkat        = $this->input->post('tingkat');
        $nama_sekolah   = $this->input->post('nama_sekolah');
        $kota           = $this->input->post('tempat_kota');
        $jurusan        = $this->input->post('jurusan');
        $mulai          = $this->input->post('mulai');
        $selesai        = $this->input->post('selesai');

        if (!$tingkat) {
            echo json_encode([
                'status' => false,
                'message' => 'Data tidak valid'
            ]);
            return;
        }

        $data = [];
        for ($i = 0; $i < count($tingkat); $i++) {
            $data[] = [
                'tingkat'       => $tingkat[$i],
                'nama_sekolah'  => $nama_sekolah[$i],
                'tempat_kota'          => $kota[$i],
                'jurusan'       => $jurusan[$i],
                'mulai'   => $mulai[$i],
                'selesai' => $selesai[$i],
                'id_user'       => $this->session->userdata('id'),
                'created_at'    => date('Y-m-d H:i:s')
            ];
        }

        $this->db->insert_batch('pendidikan_formal', $data);

        echo json_encode([
            'status' => true
        ]);
    }





    /* ===== CREATE FORM ===== */
    public function tambah()
    {
        $this->load->view('datadiri_form');
    }

    public function profile()
    {

        $data['data'] = $this->M_user->get_user_profile();
        $this->load->view("");
    }

    /* ===== EDIT FORM ===== */
    public function edit($id)
    {
        $data['row'] = $this->Datadiri_model->getById($id);
        $this->load->view('datadiri_form', $data);
    }

    /* ===== CREATE & UPDATE ===== */
    public function simpan()
    {
        $id_user = $this->session->userdata('id_user');
        // datadiri
        $datadiri = [
            'namaLengkap'        => $this->input->post('namaLengkap'),
            'tempatLahir'        => $this->input->post('tempatLahir'),
            'tanggalLahir'       => $this->input->post('tanggalLahir'),
            'jenisKelamin'       => $this->input->post('jenisKelamin'),
            'statusPernikahan'   => $this->input->post('statusPernikahan'),
            'alamat'             => $this->input->post('alamat'),
            'telepon'            => $this->input->post('telepon'),
            'email'              => $this->input->post('email'),
            'namaAyah'           => $this->input->post('namaAyah'),
            'pekerjaanAyah'      => $this->input->post('pekerjaanAyah'),
            'alamatAyah'         => $this->input->post('alamatAyah'),
            'namaIbu'            => $this->input->post('namaIbu'),
            'pekerjaanIbu'       => $this->input->post('pekerjaanIbu'),
            'alamatIbu'          => $this->input->post('alamatIbu'),
            'pasangan'           => $this->input->post('pasangan'),
            'pekerjaanPasangan'  => $this->input->post('pekerjaanPasangan'),
            'pendidikanPasangan' => $this->input->post('pendidikanPasangan'),
            'created_at'         => date('Y-m-d H:i:s')
        ];

        // datadetail
        $namaLengkap           = $this->input->post('namaLengkap');
        $tempatLahir           = $this->input->post('tempatLahir');
        $tanggalLahir          = $this->input->post('tanggalLahir');
        $pendidikanPekerjaan   = $this->input->post('pendidikanPekerjaan');
        $statusdata            = $this->input->post('statusdata');

        for ($i = 0; $i < count($namaLengkap); $i++) {
            $datadetail[] = [
                'id_user'               => $id_user,
                'namaLengkap'           => $namaLengkap[$i],
                'tempatLahir'           => $tempatLahir[$i],
                'tanggalLahir'          => $tanggalLahir[$i],
                'pendidikanPekerjaan'   => $pendidikanPekerjaan[$i],
                'statusdata'            => $statusdata[$i],
                'createdAt'             => date('Y-m-d H:i:s')
            ];
        }

        // pendidikan
        $tingkat       = $this->input->post('tingkat');
        $nama_sekolah  = $this->input->post('nama_sekolah');
        $tempat_kota   = $this->input->post('tempat_kota');
        $jurusan       = $this->input->post('jurusan');
        $mulai         = $this->input->post('mulai');
        $selesai       = $this->input->post('selesai');

        for ($i = 0; $i < count($tingkat); $i++) {
            $datapendidikan[] = [
                'id_user'       => $id_user,
                'tingkat'       => $tingkat[$i],
                'nama_sekolah'  => $nama_sekolah[$i],
                'tempat_kota'   => $tempat_kota[$i],
                'jurusan'       => $jurusan[$i],
                'mulai'         => $mulai[$i],
                'selesai'       => $selesai[$i],
                'created_at'    => date('Y-m-d H:i:s')
            ];
        }



        $nama_lembaga      = $this->input->post('nama_lembaga');
        $alamat            = $this->input->post('alamat');
        $telepon           = $this->input->post('telepon');
        $jenis_usaha       = $this->input->post('jenis_usaha');
        $jumlah_karyawan   = $this->input->post('jumlah_karyawan');
        $jabatan           = $this->input->post('jabatan');
        $mulai             = $this->input->post('mulai');
        $berakhir          = $this->input->post('berakhir');
        $nama_atasan       = $this->input->post('nama_atasan');
        $nama_direktur     = $this->input->post('nama_direktur');
        $alasan_berhenti   = $this->input->post('alasan_berhenti');
        $gaji              = $this->input->post('gaji');

        for ($i = 0; $i < count($nama_lembaga); $i++) {
            $datapengalaman[] = [
                'id_user'           => $id_user,
                'nama_lembaga'      => $nama_lembaga[$i],
                'alamat'            => $alamat[$i],
                'telepon'           => $telepon[$i],
                'jenis_usaha'       => $jenis_usaha[$i],
                'jumlah_karyawan'   => $jumlah_karyawan[$i],
                'jabatan'           => $jabatan[$i],
                'mulai'             => $mulai[$i],
                'berakhir'          => $berakhir[$i],
                'nama_atasan'       => $nama_atasan[$i],
                'nama_direktur'     => $nama_direktur[$i],
                'alasan_berhenti'   => $alasan_berhenti[$i],
                'gaji'              => $gaji[$i],
                'created_at'        => date('Y-m-d H:i:s')
            ];
        }

        $this->M_user->insert_batch_pengalaman($datapengalaman);
        $this->M_user->insert_datadiri($datadiri);
        $this->M_user->insert_batch_datadetail($datadetail);
        $this->M_user->insert_batch_pendidikan($datapendidikan);




        redirect('C_kandidat/lowonganPekerjaan');
    }

    /* ===== DELETE ===== */
    public function hapus($id)
    {
        $this->Datadiri_model->delete($id);
        redirect('datadiri');
    }
}
