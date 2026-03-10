<?php
// 
// var_dump($data);


require 'vendor/autoload.php';

use GuzzleHttp\Client;

?>
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css">

<!-- page content -->
<div class="right_col" role="main">
  <div class="container-fluid">
    <div class="page-title">
      <div class="title_left">
        <?= $this->session->flashdata('massage'); ?>
      </div>
    </div>
    <div class="clearfix"></div>

    <!-- Filter Section -->
    <div class="card mt-4">
      <div class="card-header">
        <h5>Filter Data Login Psikotes</h5>
      </div>
      <div class="card-body">
        <form action="<?= base_url('c_psikotes/filterdataloginpsikotes') ?>" method="POST">
          <div class="row">
            <div class="col-md-5">
              <label for="start">Tanggal Awal</label>
              <input type="date" class="form-control" name="start" id="tglawal" required>
            </div>
            <div class="col-md-5">
              <label for="end">Tanggal Akhir</label>
              <input type="date" class="form-control" name="end" id="tglakhir" required>
            </div>
            <div class="col-md-2 align-self-end">
              <button type="submit" class="btn btn-primary w-100">
                <i class="fa fa-filter"></i> Filter
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <!-- Export Button -->


    <!-- Data Table -->
    <div class="card mt-3">
      <div class="card-header bg-light text-white">
        <div class="mt-3 text-right">
          <a href="<?= base_url(); ?>c_psikotes/excelreportacount" class="btn btn-success btn-sm">
            <i class="fa fa-file-excel"></i> Export
          </a>
          <a href="<?= base_url() ?>c_interview/createacountpsikotest" class="btn btn-sm btn-primary">
            <i class="fas fa-user-plus"></i> Buat Akun
          </a>
        </div>
      </div>
      <div class="card-body table-responsive">
        <table id="datatable" class="table table-bordered table-hover">
          <thead class="thead-dark text-center">
            <tr>
              <th>No</th>
              <th>Tanggal Awal</th>
              <th>Tanggal Akhir</th>
              <th>Posisi</th>
              <th>Nama Lengkap</th>
              <th>Username</th>
              <th>Password</th>
              <th>No. KTP</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1;
            foreach ($loginpsikotes as $u) : ?>
              <tr class="text-center">
                <td><?= $no++; ?></td>
                <td><?= date('d-m-Y', strtotime($u->tanggal_daftar)); ?></td>
                <td><?= date('d-m-Y', strtotime('+1 week', strtotime($u->tanggal_daftar))); ?></td>
                <td>
                  <?php
                  $jabatan = $u->posisi;
                  $client = new Client(['base_uri' => 'https://hrd.tvip.co.id/']);
                  $response = $client->request('GET', "rest_server/master/jabatan/index?no_jabatan_karyawan=$jabatan", [
                    'auth' => ['admin', 'Databa53'],
                    'curl' => [
                      CURLOPT_SSL_VERIFYPEER => false,
                      CURLOPT_SSL_VERIFYHOST => false,
                    ],
                  ]);
                  $result = json_decode($response->getBody()->getContents(), true);
                  echo htmlspecialchars($result['data'][0]["jabatan_karyawan"] ?? 'N/A');
                  ?>
                </td>
                <td><?= htmlspecialchars($u->usernama); ?></td>
                <td><?= htmlspecialchars($u->username); ?></td>
                <td><?= htmlspecialchars($u->password); ?></td>
                <td><?= htmlspecialchars($u->noktp); ?></td>
                <td>


                  <?php

                  // Nomor WhatsApp tujuan
                  // $nomor = "6281289299026";

                  // // Pesan default (URL-encoded)

                  // $text = "Kami mengundang anda untuk melakukan Psikotest online pada tanggal 26-11-2024 dengan menggunakan user sbb :
                  // 1. username : $u->username 
                  // 2. password : $u->password
                  // ";

                  // $pesan = urlencode("Kami mengundang anda untuk melakukan Psikotest online pada tanggal 26-11-2024 dengan menggunakan user sbb : 1. username : $u->username 2. password : $u->password ");

                  // // Tautan WhatsApp
                  // $tautan = "https://wa.me/" . $nomor . "?text=" . $pesan;

                  // Redirect ke WhatsApp
                  // header("Location: $tautan");
                  // exit();


                  $phone = $u->nohp;
                  // $phone = 6281289299026;

                  // Pesan yang ingin dikirim
                  // $message = 'Selamat Pagi%0A%0ATerima+kash+atas+feedback+kesediaannya+untuk+dapat+mengikuti+proses+rekruitmen+kami+untuk+jabatan+yang+dilamar.+Dengan+ini+kami+mengundang+Anda+untuk+mengikuti+psikotes%2C+adapun+link+psikotes+sebagai+berikut%3A%0A%0ALink%3A%0Ahttps%3A%2F%2Fassessment.tvip.co.id%2Fessay%2Fsoal%2Flogin.php%0A%0AUsername:' . $u->username . '%3A%0A%0APassword:' . $u->password . '%3A%0A%0ALink+hanya+berlaku+1+kali+login%2C+akun+hanya+bisa+diakses+sekali+dan+tidak+bisa+login+kembali%2C+pastikan+saat+pengerjaan+psikotes+dalam+keadaan+konduksif.+Link+tersebut+dapat+diakses+pada+hari+Selasa%2C+04+Februari+2025+pukul+00.01+sampai+dengan+23.59%2C+dan+mohon+untuk+konfirmasi+jika+sudah+mengerjakan+psikotes.%0A%0AAtas+perhatian+dan+kerjasamanya+kami+ucapkan+terima+kash%0A%0AHRD+-+PT+Tirta+Varia+intipratama';
                  $tanggal = $u->tanggal_daftar;

                  // Tambah 1 hari
                  $timestamp = strtotime($tanggal . ' +1 day');
                  
                  // Array hari Indonesia
                  $hari = [
                      'Sunday'    => 'Minggu',
                      'Monday'    => 'Senin',
                      'Tuesday'   => 'Selasa',
                      'Wednesday' => 'Rabu',
                      'Thursday'  => 'Kamis',
                      'Friday'    => 'Jumat',
                      'Saturday'  => 'Sabtu'
                  ];
                  
                  // Array bulan Indonesia
                  $bulan = [
                      1  => 'Januari',
                      2  => 'Februari',
                      3  => 'Maret',
                      4  => 'April',
                      5  => 'Mei',
                      6  => 'Juni',
                      7  => 'Juli',
                      8  => 'Agustus',
                      9  => 'September',
                      10 => 'Oktober',
                      11 => 'November',
                      12 => 'Desember'
                  ];
                  
                  // Ambil nama hari & bulan
                  $hariNama  = $hari[date('l', $timestamp)];
                  $tgl       = date('d', $timestamp);
                  $bln       = $bulan[(int)date('m', $timestamp)];
                  $thn       = date('Y', $timestamp);
                  
                  // Gabungkan
                  $hasil = $hariNama . ', ' . $tgl . ' ' . $bln . ' ' . $thn;
                  

                  $text = "Terima kasih atas feedback kesediaannya untuk dapat mengikuti proses rekruitmen kami. Harap mengisi form biodata karyawan terlebih dahulu dan melakukan psikotes, adapun link psikotesnya sebagai berikut:\n\n" .
                  "Link:\n" .
                  "https://assessment.tvip.co.id/essay/soal/login.php\n\n" .
                  "Username: {$u->username}\n" .
                  "Password: {$u->password}\n\n" .
                  "Link hanya berlaku 1 kali login, akun hanya bisa diakses sekali dan tidak bisa login kembali, pastikan saat pengerjaan psikotes dalam keaadan kondusif. Jika sudah mengisi form biodata karyawan, harap di kirimkan kembali dalam bentuk pdf maksimal pengerjaan pada hari  *{$hasil} Pukul 12:00*  dan konfirmasi jika sudah mengerjakan psikotes.                  \n\n" .
                  "Atas perhatian dan kerjasamanya kami ucapkan terima kasih\n" .
                  "Recruitment - PT Tirta Varia Intipratama";
                  
                  $message = urlencode($text);
                  // Membuat URL WhatsApp
                  $whatsappUrl = "https://api.whatsapp.com/send/?phone=$phone&text=$message&app_absent=0";




                  ?>


                  <a class="btn btn-primary btn-sm" href="<?= $whatsappUrl ?>">
                    <i class='fab fa-telegram'></i>
                  </a>


                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>







<!-- DataTables Script -->