<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>TVIP | Form Biodata </title>
  <meta content="" name="descriptison">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="<?php echo base_url();?>assets/img/logotvip.png" rel="icon">
  <link href="<?php echo base_url();?>assets/img/logotvip.png" rel="apple-touch-icon">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@7.12.15/dist/sweetalert2.all.min.js"></script>
  <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/sweetalert2@7.12.15/dist/sweetalert2.min.css'>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Montserrat:300,400,500,700" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="<?php echo base_url();?>assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?php echo base_url();?>assets/vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet">
  <link href="<?php echo base_url();?>assets/vendor/ionicons/css/ionicons.min.css" rel="stylesheet">
  <link href="<?php echo base_url();?>assets/vendor/owl.carousel/assets/owl.carousel.min.css" rel="stylesheet">
  <link href="<?php echo base_url();?>assets/vendor/venobox/venobox.css" rel="stylesheet">
  <link href="<?php echo base_url();?>assets/vendor/aos/aos.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="<?php echo base_url();?>assets/css/style.css" rel="stylesheet">
  <style>
  
  </style>

  <!-- =======================================================
  * Template Name: NewBiz - v2.1.0
  * Template URL: https://bootstrapmade.com/newbiz-bootstrap-business-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="fixed-top">
    <div class="container">

      <div class="container">

        <div class="logo float-left">

          <a href="<?php echo base_url('c_id/index');?>"><img src="<?php echo base_url();?>assets/img/tviplengkap.png" alt="" class="`-fluid"></a>
        </div>

        <?php include ('v_navbar.php')?>
        <!-- .main-nav -->

      </div>
    </header><!-- #header -->

    <main id="main">

      <!-- ======= Breadcrumbs Section ======= -->
      <section class="breadcrumbs">
        <div class="container">
          <div class="d-flex justify-content-between align-items-center">
            <h2></h2>
            <ol>
              <li><a href="<?php echo base_url('c_id/index');?>">Beranda</a></li>
              <li><a href="<?php echo base_url('c_id/caripekerjaan');?>">Cari Pekerjaan</a></li>
              <li>Form Biodata</li>
            </ol>
          </div>
        </div>
      </section><!-- Breadcrumbs Section -->


      <section id="about" class="section-bg">
        <div class="container" data-aos="fade-up">

         <header class="section-header">
          <h5>FORM BIODATA</h5>
          <p style="font-size: 20px;">
            Lengkapilah biodata tersebut terlebih dahulu.
          </p>
        </header>

        

<!-- -------- DATA INDUK -------- -->
        <div class="portlet-body">
          <form role="form" name="form_induk" class="form-horizontal form_induk" method="post" action="<?php echo site_url('c_id/tambah_biodata') ?>" enctype="multipart/form-data">
           <div class="panel panel-default shadow">
            <a data-toggle="collapse" href="#datainduk">
              <div class="panel-heading">
                <h3 class="panel-title">
                  <b>A. DATA INDUK </b>
                </h3>
              </div>
            </a>
            <div id="datainduk" class="panel-collapse collapse">
              <div class="panel-body">

              <b class="text-danger">* Data induk harus di isi semua  </b>

                <div class="table-responsive">
                  <table class="table table-bordered table-striped shadow induk">

                    <div class="form-row">
                     &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                     <label class="col-md-2 control-label">Posisi
                       <span class="font-red">*</span>
                     </label>
                     <div class="col-md-3">
                      <?php
                      foreach ($posisi as $data) { ?>
                        <input type="text" class="form-control-biodata" name="di_posisi" readonly="readonly" value="<?php echo $data->cp_jabatan;?>">
                        <?php
                      }
                      ?>
                    </div>
                  </div>
                </br>

              <div class="form-row">
                 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                 <label class="col-md-2 control-label">Pas Foto
                   <span class="font-red">*</span>
                 </label>
                <div class="col-md-3">
                  <input name="di_foto_pas" type="file" class="form-control-biodata" required>
                </div>
              </div>
            </br>

            <div class="form-row">
              &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
              <label class="col-md-2 control-label">Unggah Resume
                <span class="font-red">*</span>
              </label>
              <div class="col-md-3">
                 <input name="di_cv_pelamar" type="file" class="form-control-biodata" required>
              </div>
            </div>

            <div class="form-row">
              &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
              <label class="col-md-2 control-label">
              </label>
              <div class="col-md-6">
                <small><li>File Anda harus dalam format <strong>Word (.doc atau .docx), Teks (.txt),</strong> atau <strong>PDF (.pdf)</strong>.</li>
                  <li>Ukuran file tidak boleh lebih dari <strong>2MB</strong>.</li></small>
              </div>
            </div>
          </br>

            <div class="form-row">
              &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
              <label class="col-md-2 control-label">Nama Lengkap
                <span class="font-red">*</span>
              </label>
              <div class="col-md-6">
                <input type="text" name="di_nama_lengkap" id="di_nama_lengkap" class="form-control" required 
                onkeyup="copynamalengkap();">
              </div>
            </div>
          </br>

          <div class="form-row">
            &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
            <label class="col-md-2 control-label">No. KTP
             <span class="font-red">*</span>
           </label>
           <div class="col-md-4">
            <input type="text" required name="di_no_ktp" id="di_no_ktp" minlength="16" maxlength="16" onkeypress="return Angka(event)"  onkeyup="copynoktp();" class="form-control">
          </div>
          <div class="col-md-3">
            <input type="file" required class="form-control-biodata" name="di_foto_ktp">
          </div>
        </div>
      </br>

        <div class="form-row">
            &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
            <label class="col-md-2 control-label">No. KK
             <span class="font-red">*</span>
           </label>
           <div class="col-md-4">
            <input type="text" required name="di_no_kk" onkeypress="return Angka(event)" class="form-control">
          </div>
          <div class="col-md-3">
            <input type="file" required class="form-control-biodata" name="di_foto_kk">
          </div>
        </div>
      </br>

      <div class="form-row">
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        <label class="col-md-2 control-label">No. NPWP

        </label>
        <div class="col-md-4">
          <input type="radio" name ="di_no_npwp" data-toggle="collapse" value="Sudah memiliki" aria-controls="Sudah memiliki" onclick="npwp(0)"> Sudah memiliki
          &nbsp;
          <input type="radio" name ="di_no_npwp" value="Belum memiliki" onclick="npwp(1)" required> Belum memiliki
        </div>
      </div>
      <div class="collapse" id="no_npwp_ada">
      <div class="form-row">
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        <label class="col-md-2 control-label">

        </label>
        <div class="col-md-4">
          <input type="text" name="di_no_npwp" onkeypress="return Angka(event)" class="form-control" placeholder="" id="di_no_npwp">
        </div>
        <div class="col-md-3">
          <input type="file" name="di_foto_npwp" class="form-control-biodata" placeholder="">
        </div>
      </div>
    </div>
    </br>


      <div class="form-row">
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        <label class="col-md-2 control-label">No. BPJS Ketenagakerjaan

        </label>
        <div class="col-md-4">
          <input type="radio" name ="di_no_bpjstk" data-toggle="collapse" value="Sudah memiliki" aria-controls="Sudah memiliki" onclick="bpjsketenagakerjaan(0)"> Sudah memiliki
          &nbsp;
          <input type="radio" name ="di_no_bpjstk" value="Belum memiliki" onclick="bpjsketenagakerjaan(1)" required> Belum memiliki
        </div>
      </div>
      <div class="collapse" id="no_bpjs_ketenagakerjaan">
      <div class="form-row">
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        <label class="col-md-2 control-label">

        </label>
        <div class="col-md-4">
          <input type="text" name="di_no_bpjstk" onkeypress="return Angka(event)" class="form-control" placeholder="" id="di_no_bpjstk">
        </div>
        <div class="col-md-3">
          <input type="file" name="di_foto_bpjstk" class="form-control-biodata" placeholder="">
        </div>
      </div>
    </div>
    </br>

      <div class="form-row">
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        <label class="col-md-2 control-label">No. BPJS Kesehatan

        </label>
        <div class="col-md-4">
          <input type="radio" name ="di_no_bpjskes" data-toggle="collapse" value="Sudah memiliki" aria-controls="Sudah memiliki" onclick="bpjskesehatan(0)"> Sudah memiliki
          &nbsp;
          <input type="radio" name ="di_no_bpjskes" value="Belum memiliki" onclick="bpjskesehatan(1)" required> Belum memiliki
        </div>
      </div>
      <div class="collapse" id="no_bpjs_kesehatan">
      <div class="form-row">
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        <label class="col-md-2 control-label">

        </label>
        <div class="col-md-4">
          <input type="text" name="di_no_bpjskes" onkeypress="return Angka(event)" class="form-control" placeholder="" id="di_no_bpjskes">
        </div>
        <div class="col-md-3">
          <input type="file" name="di_foto_bpjskes" class="form-control-biodata" placeholder="" >
          <input type="checkbox" data-toggle="collapse" data-target="#bpjs_suami_istri" aria-expanded="false" aria-controls="bpjs_suami_istri"> BPJS Suami / Istri
        </div>
      </div>
    </div>

    <div class="collapse" id="bpjs_suami_istri">
      <div class="form-row">
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        <label class="col-md-2 control-label">No. BPJS Kesehatan Suami / Istri
        </label>
        <div class="col-md-4">
          <input type="text" name="di_no_bpjs_suami_istri" class="form-control" placeholder="" >
        </div>
        <div class="col-md-3">
          <input type="file" name="di_foto_bpjs_suami_istri" class="form-control-biodata" placeholder="" >
          <input type="checkbox" data-toggle="collapse" data-target="#bpjs_anak_1" aria-expanded="false" aria-controls="bpjs_anak_1"> BPJS Anak Ke - 1
        </div>
      </div>
    </div>

    <div class="collapse" id="bpjs_anak_1">
      <div class="form-row">
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        <label class="col-md-2 control-label">No. BPJS Kesehatan Anak Ke -1
        </label>
        <div class="col-md-4">
          <input type="text" name="di_no_bpjs_anak_pertama" class="form-control" placeholder="" >
        </div>
        <div class="col-md-3">
          <input type="file" name="di_foto_bpjs_anak_pertama" class="form-control-biodata" placeholder="" >
          <input type="checkbox" data-toggle="collapse" data-target="#bpjs_anak_2" aria-expanded="false" aria-controls="bpjs_anak_2"> BPJS Anak Ke - 2
        </div>
      </div>
    </div>

    <div class="collapse" id="bpjs_anak_2">
      <div class="form-row">
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        <label class="col-md-2 control-label">No. BPJS Kesehatan Anak Ke -2
        </label>
        <div class="col-md-4">
          <input type="text" name="di_no_bpjs_anak_kedua" class="form-control" placeholder="" >
        </div>
        <div class="col-md-3">
          <input type="file" name="di_foto_bpjs_anak_kedua" class="form-control-biodata" placeholder="" >
          <input type="checkbox" data-toggle="collapse" data-target="#bpjs_anak_3" aria-expanded="false" aria-controls="bpjs_anak_3"> BPJS Anak Ke - 3
        </div>
      </div>
    </div>

    <div class="collapse" id="bpjs_anak_3">
      <div class="form-row">
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        <label class="col-md-2 control-label">No. BPJS Kesehatan Anak Ke -3
        </label>
        <div class="col-md-4">
          <input type="text" name="di_no_bpjs_anak_ketiga" class="form-control" placeholder="" >
        </div>
        <div class="col-md-3">
          <input type="file" name="di_foto_bpjs_anak_ketiga" class="form-control-biodata" placeholder="" >
        </div>
      </div>
    </div>
    <br>

    <div class="form-row">
      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
      <label class="col-md-2 control-label">Kendaraan 

      </label>
      <div class="col-md-4">
        <input type="radio" name="di_kendaraan" value="Milik Sendiri"> Milik Sendiri
        &nbsp;
        <input type="radio" name="di_kendaraan" value="Orang Tua"> Orang Tua
        &nbsp;
        <input type="radio" name="di_kendaraan" value="Kantor"> Kantor
      </div>
    </div>
    </br>

    <div class="form-row">
      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
      <label class="col-md-2 control-label">SIM

      </label>
      <div class="col-md-5">
        <input type="checkbox" name="sim_c" alt="Checkbox" value="sim_c" data-toggle="collapse" data-target="#sim_c" aria-expanded="false" aria-controls="sim_c"> SIM C

        <input type="checkbox" name="sim_a" alt="Checkbox" value="sim_a" data-toggle="collapse" data-target="#sim_a" aria-expanded="false" aria-controls="sim_a"> SIM A

        <input type="checkbox" name="sim_b" alt="Checkbox" value="sim_b" data-toggle="collapse" data-target="#sim_b" aria-expanded="false" aria-controls="sim_b"> SIM B

        <input type="checkbox" name="sim_b1" alt="Checkbox" value="sim_b1" data-toggle="collapse" data-target="#sim_b1" aria-expanded="false" aria-controls="sim_b1"> SIM B1
      </div>
    </div>

    <div class="collapse" id="sim_c">
      <div class="form-row">
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        <label class="col-md-2 control-label">No. SIM C
        </label>
        <div class="col-md-4">
          <input type="text" name="di_no_sim_c" onkeypress="return Angka(event)" class="form-control" placeholder="" >
        </div>
        <div class="col-md-4">
          <input type="file" name="di_foto_sim_c" class="form-control-biodata" placeholder="" >
        </div>
      </div>
    </div>
  </div>
  </br>
  <div class="collapse" id="sim_a">
    <div class="form-row">
      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
      <label class="col-md-2 control-label">No. SIM A
      </label>
       <div class="col-md-4">
          <input type="text" name="di_no_sim_a" onkeypress="return Angka(event)" class="form-control" placeholder="" >
        </div>
        <div class="col-md-4">
        <input type="file" name="di_foto_sim_a" class="form-control-biodata" placeholder="" >
      </div>
    </div>
  </div>
  </div>
  </br>
  <div class="collapse" id="sim_b">
    <div class="form-row">
      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
      <label class="col-md-2 control-label">No. SIM B
      </label>
       <div class="col-md-4">
          <input type="text" name="di_no_sim_b" onkeypress="return Angka(event)" class="form-control" placeholder="" >
        </div>
        <div class="col-md-4">
        <input type="file" name="di_foto_sim_b" class="form-control-biodata" placeholder="" >
      </div>
    </div>
  </div>
  </div>
  </br>
  <div class="collapse" id="sim_b1">
    <div class="form-row">
      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
      <label class="col-md-2 control-label">No. SIM B1
      </label>
       <div class="col-md-4">
          <input type="text" name="di_no_sim_b1" onkeypress="return Angka(event)" class="form-control" placeholder="" >
        </div>
        <div class="col-md-4">
        <input type="file" name="di_foto_sim_b1" class="form-control-biodata" placeholder="" >
      </div>
    </div>
  </br>
  <div class="form-row">
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    <label class="col-md-2 control-label">No. SIM B1 Umum
    </label>
    <div class="col-md-4">
      <input type="text" name="di_no_sim_c" onkeypress="return Angka(event)" class="form-control" placeholder="" >
    </div>
    <div class="col-md-4">
      <input type="file" name="di_foto_sim_b1_umum" class="form-control-biodata" placeholder="" >
    </div>
  </div>
  </div>
  </div>
  <div class="form-actions">
    <div class="row">
      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
      <div class="col-md-offset-1 col-md-3">
        <button type="submit" class="btn-biodata show-satu"> <i class="fa fa-save"></i> Simpan</button>
      </div>
    </div>
  </div>
  </table>
  </div>
  </div>
  </div>
  </div>
  </br>
  </form>

<div class="tampil-satu">

<!-- -------- DATA DETAIL -------- -->
<form role="form" name="form_detail" class="form-horizontal form_detail" method="post" action="<?php echo site_url('c_id/tambah_biodata2') ?>" enctype="multipart/form-data">
  <div class="panel panel-default shadow">
    <a data-toggle="collapse" href="#datadetail">
      <div class="panel-heading">
        <h3 class="panel-title">
          <b>B. DATA DETAIL</b>
        </h3>
      </div>
    </a>
    <div id="datadetail" class="panel-collapse collapse">
      <div class="panel-body">

      <b class="text-danger">* Data Detail harus di isi semua  </b>
        <div class="table-responsive">
          <table class="table table-bordered table-striped shadow detail">

            <div class="form-row">
             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;
             <div class="col-md-4">
              <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_detail" class="form-control" readonly="readonly">
            </div>
          </div>
        </br>

        <div class="form-row">
         &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
         <label class="col-md-2 control-label">Tanggal Lahir
          <span class="font-red">*</span>
        </label>
        <div class="col-md-4">
          <input type="date" required name="dd_tanggal_lahir" class="form-control">
        </div>
      </div>
    </br>

    <div class="form-row">
     &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
     <label class="col-md-2 control-label">Tempat Lahir
      <span class="font-red">*</span>
    </label>
    <div class="col-md-4">
      <input type="text" required name="dd_tempat_lahir" class="form-control">
    </div>
  </div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Jenis Kelamin 
  <span class="font-red">*</span>                
</label>
<div class="col-md-4">
  <input type="radio" name="dd_jenis_kelamin" value="Laki - Laki" required> Laki - Laki
  <input type="radio" name="dd_jenis_kelamin" value="Perempuan" required> Perempuan
</div>
</div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Status Pernikahan
  <span class="font-red">*</span>
</label>
<div class="col-md-3">
  <select name="dd_status_pernikahan" required class="form-control">
    <option value="">-- Pilih Status --</option>
    <option>Belum Menikah</option>
    <option>Menikah</option>
    <option>Janda</option>
    <option>Duda</option>
  </select>
</div>
</div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Golongan Darah
  <span class="font-red">*</span>
</label>
<div class="col-md-2">
  <select name="dd_gol_darah" class="form-control">
    <option value="">-- Pilih --</option>
    <option>A</option>
    <option>B</option>
    <option>AB</option>
    <option>O</option>
  </select>
</div>
</div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Agama
  <span class="font-red">*</span>
</label>
<div class="col-md-2">
  <select name="dd_agama" class="form-control">
    <option value="">-- Pilih Agama --</option>
    <option>Islam</option>
    <option>Kristen</option>
    <option>Khatolik</option>
    <option>Budha</option>
    <option>Hindu</option>
    <option>Khong Huchu</option>
  </select>
</div>
</div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Tinggi Badan
  <span class="font-red">*</span>
</label>
<div class="col-md-1">
  <input type="text" name="dd_tinggi_badan" class="form-control">
</div>
</div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Berat Badan
  <span class="font-red">*</span>
</label>
<div class="col-md-1">
  <input type="text" name="dd_berat_badan" class="form-control">
</div>
</div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Kewarganegaraan 
  <span class="font-red">*</span>                
</label>
<div class="col-md-4">
  <input type="radio" name="dd_kewarganegaraan" value="WNI"> WNI
  <input type="radio" name="dd_kewarganegaraan" value="WNA"> WNA
</div>
</div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Rumah / Tempat Tinggal 
  <span class="font-red">*</span>                
</label>
<div class="col-md-4">
  <input type="radio" name="dd_tempat_tinggal" required value="Milik Pribadi"> Milik Pribadi
  &nbsp;
  <input type="radio" name="dd_tempat_tinggal" required value="Milik Orang Tua"> Milik Orang Tua
  &nbsp;
  <input type="radio" name="dd_tempat_tinggal" required value="Sewa"> Sewa
  &nbsp;
  <input type="radio" name="dd_tempat_tinggal" required value="Kost"> Kost
</div>
</div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Alamat Sesuai KTP
  <span class="font-red">*</span>
</label>
<div class="col-md-5">
  <textarea name="dd_alamat_ktp" class="form-control" required rows="5"></textarea>
</div>
</div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">No. Telepon / HP
  <span class="font-red">*</span>
</label>
<div class="col-md-4">
  <input type="text" required name="dd_no_telp" onkeypress="return Angka(event)" class="form-control">
</div>
</div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Email
  <span class="font-red">*</span>
</label>
<div class="col-md-4">
  <input type="email" class="form-control" required name="dd_email" aria-describedby="emailHelp">
</div>
</div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Alamat Domisili
  <span class="font-red">*</span>
</label>
<div class="col-md-5">
  <textarea name="dd_alamat_domisili" required class="form-control" rows="5"></textarea>
</div>
</div>
</br>
</br>
<div class="form-actions">
  <div class="row">
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    <div class="col-md-offset-1 col-md-3">
      <button type="submit" class="btn-biodata show-dua"> <i class="fa fa-save"></i> Simpan</button>
    </div>
  </div>
</div>
</table>
</div>
</div>
</div>
</div>
</br>
</form>

</div>

<!-- -------- DATA KELUARGA -------- -->

<div class="tampil-dua">


<form role="form" name="form_keluarga" class="form-horizontal form_keluarga" method="post" action="<?php echo site_url('c_id/tambah_biodata3') ?>" enctype="multipart/form-data">
  <div class="panel panel-default shadow">
    <a data-toggle="collapse" href="#datakeluarga">
      <div class="panel-heading">
        <h3 class="panel-title">
          <b>C. DATA KELUARGA</b>   
        </h3>
      </div>
    </a>
    <div id="datakeluarga" class="panel-collapse collapse">
      <div class="panel-body">
      <b class="text-danger">* Data Keluarga tidak boleh kosong   </b>

        <div class="table-responsive">
          <table class="table table-bordered table-striped shadow keluarga" >
            <div class="caption">
              &emsp;&emsp;&emsp;
              <b><u>DATA SUAMI / ISTRI</b></u>
            </div>
          </br>

          <div class="form-row">
           &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
           <div class="col-md-4">
            <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_keluarga" class="form-control">
          </div>
        </div>

        <div class="form-row">
          &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
          <label class="col-md-2 control-label">Nama Lengkap

          </label>
          <div class="col-md-6">
            <input type="text" name="dk_nama_lengkap_keluarga" class="form-control">
          </div>
        </div>
      </br>

      <div class="form-row">
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        <label class="col-md-2 control-label">No. KTP

        </label>
        <div class="col-md-4">
          <input type="text" name="dk_no_ktp_keluarga" onkeypress="return Angka(event)" class="form-control" maxlength="16" minlength="16">
        </div>
      </div>
    </br>

    <div class="form-row">
     &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
     <label class="col-md-2 control-label">Tanggal Lahir

     </label>
     <div class="col-md-4">
      <input type="date" name="dk_tanggal_lahir_keluarga" class="form-control">
    </div>
  </div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Tempat Lahir

 </label>
 <div class="col-md-4">
  <input type="text" name="dk_tempat_lahir_keluarga" class="form-control">
</div>
</div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Golongan Darah

 </label>
 <div class="col-md-2">
  <select name="dk_gol_darah_keluarga" class="form-control">
    <option value="">-- Pilih --</option>
    <option>A</option>
    <option>B</option>
    <option>AB</option>
    <option>O</option>
  </select>
</div>
</div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Agama

 </label>
 <div class="col-md-2">
  <select name="dk_agama_keluarga" class="form-control">
    <option value="">-- Pilih Agama --</option>
    <option>Islam</option>
    <option>Kristen</option>
    <option>Khatolik</option>
    <option>Budha</option>
    <option>Hindu</option>
    <option>Khong Huchu</option>
  </select>
</div>
</div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Kewarganegaraan 

 </label>
 <div class="col-md-3">
  <input type="radio" name="dk_kewarganegaraan_keluarga" value="WNI"> WNI
  <input type="radio" name="dk_kewarganegaraan_keluarga" value="WNA"> WNA
</div>
</div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Pendidikan Terakhir

 </label>
 <div class="col-md-3">
  <select name="dk_pendidikan_keluarga" class="form-control">
    <option value="">-- Pilih Pendidikan --</option>
    <option>SD</option>
    <option>SMP/MTS</option>
    <option>SMK/SMA/MA</option>
    <option>S1</option>
    <option>S2</option>
    <option>S3</option>
  </select>
</div>
</div>
<hr>

<div class="caption">
 &emsp;&emsp;&emsp;
 <b><u>DATA ANAK</b></u>
</div>
<div class="input-group control-group after-add-more">
  <table class="table table-bordered" id="dynamic_field_anak">
    <tr>
      <th> Anak Ke </th>
      <th> Nama Lengkap </th>
      <th> No. KTP</th>
      <th> Tanggal Lahir </th>
      <th> Tempat Lahir </th>
      <th> Golongan Darah </th>
      <th> Agama </th>
      <th> Pendidikan Terakhir </th>
      <th> Aksi </th>
    </tr>
    <tr>
      <td>
        <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_keluarga_anak" class="form-control">
        <input type="text" style="width: 50px;" name="dka_urutan_anak[]" class="form-control">
      </td>
      <td>
        <input type="text" name="dka_nama_anak[]" class="form-control">
      </td>
      <td>
        <input type="text" name="dka_no_ktp_anak[]" onkeypress="return Angka(event)" class="form-control" maxlength="16" minlength="16">
      </td>
      <td>
        <input type="date" name="dka_tanggal_lahir_anak[]" class="form-control">
      </td>
      <td>
        <input type="text" name="dka_tempat_lahir_anak[]" class="form-control">
      </td>
      <td>
        <select name="dka_gol_darah_anak[]" class="form-control">
          <option value="">Pilih</option>
          <option>A</option>
          <option>B</option>
          <option>AB</option>
          <option>O</option>
        </select>
      </td>
      <td>
        <select name="dka_agama_anak[]" class="form-control">
          <option value="">Pilih Agama</option>
          <option>Islam</option>
          <option>Kristen</option>
          <option>Khatolik</option>
          <option>Budha</option>
          <option>Hindu</option>
          <option>Khong Huchu</option>
        </select>
      </td>
      <td>
        <select name="dka_pendidikan_anak[]" class="form-control">
          <option value="">Pilih Pendidikan</option>
          <option>SD</option>
          <option>SMP/MTS</option>
          <option>SMK/SMA/MA</option>
          <option>S1</option>
          <option>S2</option>
          <option>S3</option>
        </select>
      </td>
      <td>
        <button type="button" name="add_anak" id="add_anak" class="btn btn-success">+</button>
      </td>
    </tr>
  </table>
  <hr>

  <div class="caption">
   &emsp;&emsp;&emsp; 
   <b><u>SUSUNAN KELUARGA (TERMASUK ANDA SENDIRI)</b></u>
 </div>
</br>
<ul>
  <li><b> AYAH </b></li>
</ul>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Nama Ayah Kandung

 </label>
 <div class="col-md-4">
  <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_keluarga_susunan" class="form-control">
  <input type="text" required name="dk_nama_ayah" class="form-control">
</div>
</div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Tanggal Lahir

 </label>
 <div class="col-md-4">
  <input type="date" required name="dk_tanggal_lahir_ayah" class="form-control">
</div>
</div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Tempat Lahir

 </label>
 <div class="col-md-4">
  <input type="text" required name="dk_tempat_lahir_ayah" class="form-control">
</div>
</div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Jenis Kelamin 

 </label>
 <div class="col-md-4">
  <input type="radio" name="dk_jenis_kelamin_ayah" value="Laki - Laki" disabled checked> Laki - Laki
  <input type="radio" name="dk_jenis_kelamin_ayah" value="Perempuan"> Perempuan
</div>
</div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Pekerjaan

 </label>
 <div class="col-md-4">
  <input type="text" required name="dk_pekerjaan_ayah" class="form-control">
</div>
</div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Pendidikan Terakhir

 </label>
 <div class="col-md-3">
  <select name="dk_pendidikan_ayah" class="form-control">
    <option value="">-- Pilih Pendidikan --</option>
    <option>SD</option>
    <option>SMP/MTS</option>
    <option>SMK/SMA/MA</option>
    <option>S1</option>
    <option>S2</option>
    <option>S3</option>
  </select>
</div>
</div>

<ul>
  <li><b> IBU </b></li>
</ul>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Nama Ibu Kandung

 </label>
 <div class="col-md-4">
  <input type="text" required name="dk_nama_ibu" class="form-control">
</div>
</div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Tanggal Lahir

 </label>
 <div class="col-md-4">
  <input type="date"required  name="dk_tanggal_lahir_ibu" class="form-control">
</div>
</div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Tempat Lahir

 </label>
 <div class="col-md-4">
  <input type="text"required  name="dk_tempat_lahir_ibu" class="form-control">
</div>
</div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Jenis Kelamin 

 </label>
 <div class="col-md-4">
  <input type="radio" name="dk_jenis_kelamin_ibu" value="Laki - Laki"> Laki - Laki
  <input type="radio" name="dk_jenis_kelamin_ibu" value="Perempuan" checked> Perempuan
</div>
</div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Pekerjaan

 </label>
 <div class="col-md-4">
  <input type="text" required  name="dk_pekerjaan_ibu" class="form-control">
</div>
</div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Pendidikan Terakhir

 </label>
 <div class="col-md-3">
  <select name="dk_pendidikan_ibu" class="form-control">
    <option value="">-- Pilih Pendidikan --</option>
    <option>SD</option>
    <option>SMP/MTS</option>
    <option>SMK/SMA/MA</option>
    <option>S1</option>
    <option>S2</option>
    <option>S3</option>
  </select>
</div>
</div>
<hr>

<ul>
  <li><b> SAUDARA </b></li>
</ul>

<table class="table table-bordered" id="dynamic_field_saudara">
  <tr>
    <th> Saudara Ke</th>
    <th> Nama Lengkap </th>
    <th> Tanggal Lahir </th>
    <th> Jenis Kelamin </th>
    <th> Pekerjaan </th>
    <th> Pendidikan Terakhir </th>
    <th> Aksi </th>
  </tr>
  <tr>
    <td>
      <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_keluarga_saudara" class="form-control">
      <input type="text" style="width: 50px;" name="dks_urutan_saudara[]" class="form-control">
    </td>
    <td>
      <input type="text" name="dks_nama_saudara[]" class="form-control">
    </td>
    <td>
      <input type="date" name="dks_tanggal_lahir_saudara[]" class="form-control"
      >
    </td>
    <td>
      <select name="dks_jenis_kelamin_saudara[]" class="form-control">
        <option value="">Pilih</option>
        <option>Laki - Laki</option>
        <option>Perempuan</option>
      </select>
    </td>
    <td>
      <input type="text" name="dks_pekerjaan_saudara[]" class="form-control">
    </td>
    <td>
      <select name="dks_pendidikan_saudara[]" class="form-control">
        <option value="">Pilih Pendidikan</option>
        <option>SD</option>
        <option>SMP/MTS</option>
        <option>SMK/SMA/MA</option>
        <option>S1</option>
        <option>S2</option>
        <option>S3</option>
      </select>
    </td>
    <td>
      <button type="button" name="add_saudara" id="add_saudara" class="btn btn-success">+</button>
    </td>
  </tr>
</table>
<hr>
<div class="caption">
  &emsp;&emsp;&emsp;
  <b><u>KONTAK DARURAT</b></u>
</div>
</br>
<div class="form-row ">
  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
  <label class="col-md-2 control-label">Nama Lengkap
    <span class="font-red">*</span>
  </label>
  <div class="col-md-4">
    <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_keluarga_darurat" class="form-control">
    <input type="text" name="dkd_nama_kontak_darurat" class="form-control">
  </div>
</div>
</br>

<div class="form-row">
  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
  <label class="col-md-2 control-label">No. Telepon / HP
    <span class="font-red">*</span>
  </label>
  <div class="col-md-4">
    <input type="text" name="dkd_nohp_kontak_darurat" onkeypress="return Angka(event)" class="form-control">
  </div>
</div>
</br>

<div class="form-row">
  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
  <label class="col-md-2 control-label" for="alamat_darurat">Alamat
    <span class="font-red">*</span>
  </label>
  <div class="col-md-5">
    <textarea name="dkd_alamat_kontak_darurat" class="form-control" rows="5"></textarea>
  </div>
</div>
</br>
</br>
<div class="form-actions">
  <div class="row">
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    <div class="col-md-offset-1 col-md-3">
      <button type="submit" class="btn-biodata show-tiga"> <i class="fa fa-save"></i> Simpan</button>
    </div>
  </div>
</div>
</table>
</br>
</div>
</div>
</div>
</div>
</br>
</form>
</div>


<div class="tampil-tiga">

<!-- -------- DATA PENDIDIKAN -------- -->
<form role="form" name="form_pendidikan" class="form-horizontal form_pendidikan" method="post" action="<?php echo site_url('c_id/tambah_biodata4') ?>" enctype="multipart/form-data">
  <div class="panel panel-default shadow">
    <a data-toggle="collapse" href="#datapendidikan">
      <div class="panel-heading">
        <h3 class="panel-title">  
          <b>D. DATA PENDIDIKAN</b>
        </h3>
      </div>
    </a>
    <div id="datapendidikan" class="panel-collapse collapse">
      <div class="panel-body">
      <b class="text-danger">* Data Pendidikan harus di isi sampai minimal SMA  </b>

        <div class="table-responsive">
          <table class="table table-bordered table-striped shadow pendidikan" >

            <div class="caption">
              &emsp;&emsp;&emsp; 
              <b><u>SEKOLAH DASAR</b></u>
              <span class="font-red">*</span>
            </div>

            <div class="form-row">
             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;
             <div class="col-md-4">
              <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_pendidikan" class="form-control">
            </div>
          </div>

          <div class="form-row">
           &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;
           <div class="col-md-4">
            <input type="hidden" name="di_nama_lengkap" id="nama_lengkap_pendidikan" class="form-control" readonly="readonly">
          </div>
        </div>

        <div class="form-row">
          &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
          <label class="col-md-2 control-label">Status Sekolah 

          </label>
          <div class="col-md-4">
            <input type="radio" name="dp_status_sd" value="Normal"> Normal
            <input type="radio" name="dp_status_sd" value="Paket"> Paket
          </div>
        </div>
      </br>

      <div class="form-row">
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        <label class="col-md-2 control-label">Nama Sekolah

        </label>
        <div class="col-md-4">
          <input type="text" required name="dp_nama_sd" class="form-control">
        </div>
      </div>
    </br>

    <div class="form-row">
      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
      <label class="col-md-2 control-label">Tahun Pendidikan

      </label>
      <div class="col-md-1">
        <input type="number" min="0" name="dp_tahun_sd_mulai" class="form-control">
      </div>
      &emsp;
       <label> 
        S/d
      </label>
      &emsp;
      <div class="col-md-1">
        <input type="number" min="0" name="dp_tahun_sd_selesai" class="form-control">
      </div>
    </div>
  </br>

  <div class="form-row">
   &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
   <label class="col-md-2 control-label">Keterangan 

   </label>
   <div class="col-md-4">
    <input type="radio" name="dp_keterangan_sd" value="Lulus"> Lulus
    <input type="radio" name="dp_keterangan_sd" value="Tidak Lulus"> Tidak Lulus
  </div>
</div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Nilai Akhir Rata-Rata

 </label>
 <div class="col-md-1">
  <input type="text" name="dp_nilai_sd" class="form-control">
</div>
</div>
</br>

<div class="caption">
 &emsp;&emsp;&emsp; 
 <b><u>SEKOLAH MENENGAH PERTAMA</b></u>
</div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Status Sekolah 

 </label>
 <div class="col-md-4">
  <input type="radio" name="dp_status_smp" value="Normal"> Normal
  <input type="radio" name="dp_status_smp" value="Paket"> Paket
</div>
</div>
</br>

<div class="form-row">
  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
  <label class="col-md-2 control-label">Nama Sekolah

  </label>
  <div class="col-md-4">
    <input type="text" name="dp_nama_smp" class="form-control">
  </div>
</div>
</br>

<div class="form-row">
  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
  <label class="col-md-2 control-label">Tahun Pendidikan

  </label>
  <div class="col-md-1">
    <input type="number" min="0" name="dp_tahun_smp_mulai" class="form-control">
  </div>
  &emsp;
  <label> 
    S/d
  </label>
  &emsp;
  <div class="col-md-1">
    <input type="number" min="0" name="dp_tahun_smp_selesai" class="form-control">
  </div>
</div>
</br>

<div class="form-row">
  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
  <label class="col-md-2 control-label">Keterangan 

  </label>
  <div class="col-md-4">
    <input type="radio" name="dp_keterangan_smp" value="Lulus"> Lulus
    <input type="radio" name="dp_keterangan_smp" value="Tidak Lulus"> Tidak Lulus
  </div>
</div>
</br>

<div class="form-row">
  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
  <label class="col-md-2 control-label">Nilai Akhir Rata-Rata

  </label>
  <div class="col-md-1">
    <input type="text" name="dp_nilai_smp" class="form-control">
  </div>
</div>
</br>

<div class="caption">
 &emsp;&emsp;&emsp; 
 <b><u>SEKOLAH MENENGAH ATAS / KEJURUAN</b></u>
</div>
</br>

<div class="form-row">
  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
  <label class="col-md-2 control-label">Status Sekolah 

  </label>
  <div class="col-md-4">
    <input type="radio" name="dp_status_sma" value="Normal"> Normal
    <input type="radio" name="dp_status_sma" value="Paket"> Paket
  </div>
</div>
</br>

<div class="form-row">
  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
  <label class="col-md-2 control-label">Nama Sekolah

  </label>
  <div class="col-md-4">
    <input type="text" name="dp_nama_sma" class="form-control">
  </div>
</div>
</br>

<div class="form-row">
  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
  <label class="col-md-2 control-label">Penjurusan / Bidang Keahlian

  </label>
  <div class="col-md-4">
    <input type="text" name="dp_penjurusan_sma" class="form-control">
  </div>
</div>
</br>

<div class="form-row">
  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
  <label class="col-md-2 control-label">Tahun Pendidikan

  </label>
  <div class="col-md-1">
    <input type="number" min="0" name="dp_tahun_sma_mulai" class="form-control">
  </div>
  &emsp;
  <label> 
    S/d
  </label>
  &emsp;
  <div class="col-md-1">
    <input type="number" min="0" name="dp_tahun_sma_selesai" class="form-control">
  </div>
</div>
</br>

<div class="form-row">
  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
  <label class="col-md-2 control-label">Keterangan 

  </label>
  <div class="col-md-4">
    <input type="radio" name="dp_keterangan_sma" value="Lulus"> Lulus
    <input type="radio" name="dp_keterangan_sma" value="Tidak Lulus"> Tidak Lulus
  </div>
</div>
</br>

<div class="form-row">
  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
  <label class="col-md-2 control-label">Nilai Akhir Rata-Rata

  </label>
  <div class="col-md-1">
    <input type="text" name="dp_nilai_sma" class="form-control">
  </div>
</div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Nomor Ijazah

 </label>
 <div class="col-md-4">
  <input type="text" name="dp_no_ijazah_sma" minlength="15" maxlength="15" onkeypress="return Angka(event)"  class="form-control">
</div>
<div class="col-md-3">
  <input name="dp_foto_ijazah_sma" type="file" class="form-control-biodata">
</div>
</div>
</br>

<div class="caption">
 &emsp;&emsp;&emsp; 
 <b><u>UNIVERSITAS / INSTITUT / SEKOLAH TINGGI</b></u>
</div>
</br>

<div class="form-row">
  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
  <label class="col-md-2 control-label">Tingkat 
  </label>
  <div class="col-md-4">
    <input type="checkbox" name="diploma" alt="Checkbox" value="laptop" data-toggle="collapse" data-target="#diploma" aria-expanded="false" aria-controls="diploma"> DIPLOMA

    <input type="checkbox" name="strata1" alt="Checkbox" value="komputer" data-toggle="collapse" data-target="#sarjana1" aria-expanded="false" aria-controls="sarjana1"> STRATA 1

    <input type="checkbox" name="strata2" alt="Checkbox" value="Handphone" data-toggle="collapse" data-target="#sarjana2" aria-expanded="false" aria-controls="sarjana2"> STRATA 2

    <input type="checkbox" name="strata3" alt="Checkbox" value="Mouse" data-toggle="collapse" data-target="#sarjana3" aria-expanded="false" aria-controls="sarjana3"> STRATA 3
  </div>
</div>
</br>

<div class="collapse" id="diploma">
  <ul>
    <li><b> DIPLOMA </b></li>
  </ul>
  <div class="form-row">
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    <label class="col-md-2 control-label">Nama Universitas / Institut / Sekolah Tinggi

    </label>
    <div class="col-md-4">
      <input type="text" name="dp_nama_st" class="form-control">
    </div>
  </div>
</br>

<div class="form-row">
  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
  <label class="col-md-2 control-label">Jurusan 

  </label>
  <div class="col-md-4">
    <input type="text" name="dp_jurusan_st" class="form-control">
  </div>
</div>
</br>

<div class="form-row">
  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
  <label class="col-md-2 control-label">Tahun Pendidikan

  </label>
  <div class="col-md-1">
    <input type="number" min="0" name="dp_tahun_st_mulai" class="form-control">
  </div>
  &emsp;
  <label> 
    S/d
  </label>
  &emsp;
  <div class="col-md-1">
    <input type="number" min="0" name="dp_tahun_st_selesai" class="form-control">
  </div>
</div>
</br>

<div class="form-row">
  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
  <label class="col-md-2 control-label">Keterangan 

  </label>
  <div class="col-md-4">
    <input type="radio" name="dp_keterangan_st" value="Lulus"> Lulus
    <input type="radio" name="dp_keterangan_st" value="Tidak Lulus"> Tidak Lulus
  </div>
</div>
</br>

<div class="form-row">
  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
  <label class="col-md-2 control-label">Nilai IPK

  </label>
  <div class="col-md-1">
    <input type="text" name="dp_ipk_st" class="form-control">
  </div>
</div>
</br>

<div class="form-row">
  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
  <label class="col-md-2 control-label">Tingkat Diploma

  </label>
  <div class="col-md-2">
    <select name="dp_tingkat_st" class="form-control">
      <option value="">--- Pilih ---</option>
      <option>D1</option>
      <option>D2</option>
      <option>D3</option>
      <option>D4</option>
    </select>
  </div>
</div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Nomor Ijazah

 </label>
 <div class="col-md-4">
  <input type="text" name="dp_no_ijazah_st" minlength="15" maxlength="15" onkeypress="return Angka(event)"  class="form-control">
</div>
<div class="col-md-3">
  <input name="dp_foto_ijazah_st" type="file" class="form-control-biodata">
</div>
</div>
</div>

<div class="collapse" id="sarjana1">
  <ul>
    <li><b> STRATA 1 </b></li>
  </ul>
  <div class="form-row">
   &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
   <label class="col-md-2 control-label">Nama Universitas / Institut / Sekolah Tinggi

   </label>
   <div class="col-md-4">
    <input type="text" name="dp_nama_s1" class="form-control">
  </div>
</div>
</br>

<div class="form-row">
  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
  <label class="col-md-2 control-label">Jurusan 

  </label>
  <div class="col-md-4">
    <input type="text" name="dp_jurusan_s1" class="form-control">
  </div>
</div>
</br>

<div class="form-row">
  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
  <label class="col-md-2 control-label">Tahun Pendidikan

  </label>
  <div class="col-md-1">
    <input type="number" min="0" name="dp_tahun_s1_mulai" class="form-control">
  </div>
  &emsp;
  <label> 
    S/d
  </label>
  &emsp;
  <div class="col-md-1">
    <input type="number" min="0" name="dp_tahun_s1_selesai" class="form-control">
  </div>
</div>
</br>

<div class="form-row">
  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
  <label class="col-md-2 control-label">Keterangan 

  </label>
  <div class="col-md-4">
    <input type="radio" name="dp_keterangan_s1" value="Lulus"> Lulus
    <input type="radio" name="dp_keterangan_s1" value="Tidak Lulus"> Tidak Lulus
  </div>
</div>
</br>

<div class="form-row">
  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
  <label class="col-md-2 control-label">Nilai IPK

  </label>
  <div class="col-md-1">
    <input type="text" name="dp_ipk_s1" class="form-control">
  </div>
</div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Nomor Ijazah

 </label>
 <div class="col-md-4">
  <input type="text" name="dp_no_ijazah_s1" minlength="15" maxlength="15" onkeypress="return Angka(event)"  class="form-control">
</div>
<div class="col-md-3">
  <input name="dp_foto_ijazah_s1" type="file" class="form-control-biodata">
</div>
</div>
</div>
</div>

<div class="collapse" id="sarjana2">
  <ul>
    <li><b> STRATA 2 </b></li>
  </ul>
  <div class="form-row">
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    <label class="col-md-2 control-label">Nama Universitas / Institut / Sekolah Tinggi

    </label>
    <div class="col-md-4">
      <input type="text" name="dp_nama_s2" class="form-control">
    </div>
  </div>
</br>

<div class="form-row">
  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
  <label class="col-md-2 control-label">Jurusan 

  </label>
  <div class="col-md-4">
    <input type="text" name="dp_jurusan_s2" class="form-control">
  </div>
</div>
</br>

<div class="form-row">
  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
  <label class="col-md-2 control-label">Tahun Pendidikan

  </label>
  <div class="col-md-1">
    <input type="number" min="0" name="dp_tahun_s2_mulai" class="form-control">
  </div>
  &emsp;
  <label> 
    S/d
  </label>
  &emsp;
  <div class="col-md-1">
    <input type="number" min="0" name="dp_tahun_s2_selesai" class="form-control">
  </div>
</div>
</br>

<div class="form-row">
  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
  <label class="col-md-2 control-label">Keterangan 

  </label>
  <div class="col-md-4">
    <input type="radio" name="dp_keterangan_s2" value="Lulus"> Lulus
    <input type="radio" name="dp_keterangan_s2" value="Tidak Lulus"> Tidak Lulus
  </div>
</div>
</br>

<div class="form-row">
  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
  <label class="col-md-2 control-label">Nilai IPK

  </label>
  <div class="col-md-1">
    <input type="text" name="dp_ipk_s2" class="form-control">
  </div>
</div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Nomor Ijazah

 </label>
 <div class="col-md-4">
  <input type="text" name="dp_no_ijazah_s2" minlength="15" maxlength="15" onkeypress="return Angka(event)"  class="form-control">
</div>
<div class="col-md-3">
  <input name="dp_foto_ijazah_s2" type="file" class="form-control-biodata">
</div>
</div>
</div>
</div>

<div class="collapse" id="sarjana3">
  <ul>
    <li><b> STRATA 3 </b></li>
  </ul>
  <div class="form-row">
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    <label class="col-md-2 control-label">Nama UNniversitas / Institut / Sekolah Tinggi

    </label>
    <div class="col-md-4">
      <input type="text" name="dp_nama_s3" class="form-control">
    </div>
  </div>
</br>

<div class="form-row">
  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
  <label class="col-md-2 control-label">Jurusan 

  </label>
  <div class="col-md-4">
    <input type="text" name="dp_jurusan_s3" class="form-control">
  </div>
</div>
</br>

<div class="form-row">
  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
  <label class="col-md-2 control-label">Tahun Pendidikan

  </label>
  <div class="col-md-1">
    <input type="number" min="0" name="dp_tahun_s3_mulai" class="form-control">
  </div>
  &emsp;
  <label> 
    S/d
  </label>
  &emsp;
  <div class="col-md-1">
    <input type="number" min="0" name="dp_tahun_s3_selesai" class="form-control">
  </div>
</div>
</br>

<div class="form-row">
  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
  <label class="col-md-2 control-label">Keterangan 

  </label>
  <div class="col-md-4">
    <input type="radio" name="dp_keterangan_s3" value="Lulus"> Lulus
    <input type="radio" name="dp_keterangan_s3" value="Tidak Lulus"> Tidak Lulus
  </div>
</div>
</br>

<div class="form-row">
  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;  
  <label class="col-md-2 control-label">Nilai IPK

  </label>
  <div class="col-md-1">
    <input type="text" name="dp_ipk_s3" class="form-control">
  </div>
</div>
</br>

<div class="form-row">
 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
 <label class="col-md-2 control-label">Nomor Ijazah

 </label>
 <div class="col-md-4">
  <input type="text" name="dp_no_ijazah_s3" minlength="15" maxlength="15" onkeypress="return Angka(event)"  class="form-control">
</div>
<div class="col-md-3">
  <input name="dp_foto_ijazah_s3" type="file" class="form-control-biodata">
</div>
</div>
</div>     
</div>
</br>
</br>
<div class="form-actions">
  <div class="row">
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    <div class="col-md-offset-1 col-md-3">
      <button type="submit" class="btn-biodata show-empat"> <i class="fa fa-save"></i> Simpan</button>
    </div>
  </div>
</div>
</table>
</div>
</div>
</div>
</div>
</br>
</form>
</div>


<div class="tampil-empat">
<form role="form" name="form_pengalaman_kerja" class="form-horizontal form_pengalaman_kerja" method="post" action="<?php echo site_url('c_id/tambah_biodata9') ?>" enctype="multipart/form-data">
  <div class="panel panel-default shadow">
    <a data-toggle="collapse" href="#datapengalaman_kerja">
      <div class="panel-heading">
        <h3 class="panel-title">
          <b>I. DATA PENGALAMAN KERJA</b>
        </h3>
      </div>
    </a>
    <div id="datapengalaman_kerja" class="panel-collapse collapse">
      <div class="panel-body">
        <div class="table-responsive">
          <table class="table table-bordered table-striped shadow pengalaman">
          </table>

          <div class="form-row">
            &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;
            <div class="col-md-4">
              <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_pengalaman_kerja" class="form-control">
            </div>
          </div>
          <div class="form-row">
            &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;
            <div class="col-md-4">
              <input type="hidden" name="di_nama_lengkap" id="nama_lengkap_pengalaman_kerja" 
              class="form-control" readonly="readonly">
            </div>
          </div>

          <table class="table table-bordered" id="dynamic_field_pengalaman">
           <div class="input-group control-group after-add-more">
            <thead>
              <tr role="row">
                <th rowspan="2">Nama Perusahaan</th>
                <th rowspan="2">Jabatan Awal</th>
                <th colspan="2" style="text-align: center;">Jabatan Awal</th>
                <th rowspan="2">Tugas dan Tanggung Jawab</th>
                <th rowspan="2">Jabatan Akhir</th>
                <th colspan="2"  style="text-align: center;">Jabatan Akhir</th>
                <th rowspan="2">Tugas dan Tanggung Jawab</th>
                <th rowspan="2">Tahun Keluar</th>
                <th rowspan="2">Alasan Keluar</th>
                <th rowspan="2">Gaji Terakhir</th>
                <th rowspan="2">Telp. Perusahaan</th>
                <th rowspan="2">Nama Atasan</th>
                <th rowspan="2">Telp. Atasan</th>
                <th rowspan="2">Upload Paklaring</th>
                <th rowspan="2">Aksi</th>
              </tr>
              <tr role="row">
                <th> Mulai </th>
                <th> Selesai </th>
                <th> Mulai </th>
                <th> Selesai </th>
              </tr>
            </thead>
            <tbody> 
              <tr>
                <td>  
                  <input type="text" style="width: 300px;" name="dpk_nama_perusahaan[]" class="form-control">
                </td>
                <td>
                  <input type="text" style="width: 200px;" name="dpk_jabatan_awal[]" class="form-control">
                </td>
                <td>
                  <input type="date" name="dpk_tanggal_mulai_awal[]" class="form-control">
                </td>
                <td> 
                  <input type="date" name="dpk_tanggal_selesai_awal[]" class="form-control">
                </td>
                <td>
                  <textarea type="text" style="width: 300px;" name="dpk_tugas_tanggung_jawab_awal[]" class="form-control"></textarea>
                </td>
                <td>
                  <input type="text" style="width: 200px;" name="dpk_jabatan_akhir[]" class="form-control">
                </td>
                <td>
                  <input type="date" name="dpk_tanggal_mulai_akhir[]" class="form-control">
                </td>
                <td> 
                  <input type="date" name="dpk_tanggal_selesai_akhir[]" class="form-control"> 
                </td>
                <td>
                  <textarea type="text" style="width: 300px;" name="dpk_tugas_tanggung_jawab_akhir[]" class="form-control"></textarea>
                </td>
                <td>
                  <input type="number" min="0" style="width: 100px;" name="dpk_tahun_keluar[]" class="form-control">
                </td>
                <td>
                  <textarea type="text" style="width: 300px;" name="dpk_alasan_keluar[]" class="form-control"></textarea>
                </td>
                <td>
                  <input type="text" id="rupiah" style="width: 300px;" onkeypress="return Angka(event)" name="dpk_gaji_terakhir[]" class="form-control">
                </td>
                <td>
                  <input type="text" style="width: 200px;" name="dpk_telp_perusahaan[]" class="form-control" onkeypress="return Angka(event)">
                </td>
                <td>
                  <input type="text" style="width: 200px;" name="dpk_nama_atasan[]" class="form-control">
                </td>
                <td>
                  <input type="text" style="width: 200px;" name="dpk_telp_atasan[]" class="form-control" onkeypress="return Angka(event)">
                </td>
                <td>
                  <input type="file" style="width: 200px;" name="dpk_paklaring" class="form-control-biodata">
                </td>
                <td>
                  <button type="button" name="add_pengalaman" id="add_pengalaman" class="btn btn-success">+</button>
                </td>
              </tr>
            </tbody>
          </table>
          <hr style="width: 282%;">
          <div class="form-actions">
            <div class="row">
              &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
              <div class="col-md-offset-1 col-md-3">
                <button type="submit" class="btn-biodata show-lima"> <i class="fa fa-save"></i>SIMPAN</button>
              </div>
            </div>
          </div>
        </br>
      </div>
    </div>
  </div>
</div>
</br>
</form>
</div>

<div class="data-lima">


<!-- -------- DATA PELATIHAN -------- -->
<form role="form" name="form_pelatihan" class="form-horizontal form_pelatihan" method="post" action="<?php echo site_url('c_id/tambah_biodata5') ?>" enctype="multipart/form-data">
 <div class="panel panel-default shadow">
   <a data-toggle="collapse" href="#datapelatihan">
    <div class="panel-heading">
      <h3 class="panel-title">
        <b>E. DATA PELATIHAN</b>
      </h3>
    </div>
  </a>
  <div id="datapelatihan" class="panel-collapse collapse">
    <div class="panel-body">
      <div class="table-responsive">
        <table class="table table-bordered table-striped shadow pelatihan" >
          <table class="table table-bordered" id="dynamic_field_pelatihan">

            <div class="form-row">
              &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;
              <div class="col-md-4">
                <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_pelatihan" class="form-control">
              </div>
            </div>

            <tr>
              <th> Nama Institut / Lembaga </th>
              <th> Judul Pelatihan </th>
              <th> Tahun Pelatihan </th>
              <th> Tempat </th>
              <th> Keterangan </th>
              <th> Aksi </th> 
            </tr>
            <tr>
              <td>
                <input type="text" name="dpl_nama_pelatihan[]" class="form-control">
              </td>
              <td>
                <input type="text" name="dpl_judul_pelatihan[]" class="form-control">
              </td>
              <td>
                <input type="number" min="0" style="width:100px; " name="dpl_tahun_pelatihan[]" class="form-control">
              </td>
              <td>
                <input type="text" name="dpl_tempat_pelatihan[]" class="form-control">
              </td>
              <td>
                <select name="dpl_ket_pelatihan[]" class="form-control">
                  <option value="">Pilih Keterangan</option>
                  <option>Ijazah</option>
                  <option>Sertifikat</option>
                </select>
              </td>
              <td style="width: 50px;">
                <button type="button" name="add_pelatihan" id="add_pelatihan" class="btn btn-success">+</button>
              </td>
            </tr>
          </table>
          <hr>
          <div class="form-actions">
            <div class="row">
              &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
              <div class="col-md-offset-1 col-md-3">
                <button type="submit" class="btn-biodata"> <i class="fa fa-save"></i> Simpan</button>
              </div>
            </div>
          </div>
        </table>
      </br>
    </div>
  </div>
</div>
</div> 
</br>
</form>



<!-- -------- DATA BAHASA -------- -->

<form role="form" name="form_bahasa" class="form-horizontal form_bahasa" method="post" action="<?php echo site_url('c_id/tambah_biodata6') ?>" enctype="multipart/form-data">
  <div class="panel panel-default shadow">
    <a data-toggle="collapse" href="#databahasa">
      <div class="panel-heading">
        <h3 class="panel-title">
          <b>F. DATA BAHASA</b>
        </h3>
      </div>
    </a>
    <div id="databahasa" class="panel-collapse collapse">
      <div class="panel-body">
        <div class="table-responsive">
          <table class="table table-bordered table-striped shadow bahasa" >
            <table class="table table-bordered" id="dynamic_field_bahasa">

              <div class="form-row">
                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;
                <div class="col-md-4">
                  <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_bahasa" class="form-control">
                </div>
              </div>

              <tr>
                <th> Nama Bahasa <span class="font-red">*</span></th>
                <th> Lisan <span class="font-red">*</span> </th>
                <th> Menulis <span class="font-red">*</span></th>
                <th> Membaca <span class="font-red">*</span></th>
                <th> Aksi <span class="font-red">*</span></th>
              </tr>
              <tr>
                <td>
                  <input type="text" name="db_nama_bahasa[]" class="form-control">
                </td>
                <td>
                  <select name="db_lisan[]" class="form-control">
                    <option value="">Pilih</option>
                    <option>Kurang</option>
                    <option>Cukup</option>
                    <option>Baik</option>
                  </select>
                </td>
                <td>
                  <select name="db_menulis[]" class="form-control">
                    <option value="">Pilih</option>
                    <option>Kurang</option>
                    <option>Cukup</option>
                    <option>Baik</option>
                  </select>
                </td>
                <td>
                  <select name="db_membaca[]" class="form-control">
                    <option value="">Pilih</option>
                    <option>Kurang</option>
                    <option>Cukup</option>
                    <option>Baik</option>
                  </select>
                </td>
                <td style="width: 50px;">
                  <button type="button" name="add_bahasa" id="add_bahasa" class="btn btn-success">+</button>
                </td>
              </table>
              <hr>
              <div class="form-actions">
                <div class="row">
                  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                  <div class="col-md-offset-1 col-md-3">
                    <button type="submit" class="btn-biodata"> <i class="fa fa-save"></i> Simpan</button>
                  </div>
                </div>
              </div>
            </table>
          </br>
        </div>
      </div>
    </div>
  </div> 
</br>
</form>

<!-- -------- DATA KEAHLIAN -------- --> 

<form role="form" name="form_keahlian" class="form-horizontal form_keahlian" method="post" action="<?php echo site_url('c_id/tambah_biodata7') ?>" enctype="multipart/form-data">
  <div class="panel panel-default shadow">
    <a data-toggle="collapse" href="#datakeahlian">
      <div class="panel-heading">
        <h3 class="panel-title">
          <b>G. DATA KEAHLIAN</b>
        </h3>
      </div>
    </a>
    <div id="datakeahlian" class="panel-collapse collapse">
      <div class="panel-body">
        <div class="table-responsive">
          <table class="table table-bordered table-striped shadow keahlian">

            <div class="form-row">
              &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;
              <div class="col-md-4">
                <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_keahlian" class="form-control">
              </div>
            </div>

            <div class="form-row">
              &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
              <label class="col-md-2 control-label">Kelebihan  
              </label>
              <div class="col-md-6">
                <textarea name="dkn_kelebihan" class="form-control" rows="4"></textarea>
              </div>
            </div>
          </br>

            <div class="form-row">
              &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
              <label class="col-md-2 control-label">Kekurangan  
              </label>
              <div class="col-md-6">
                <textarea name="dkn_kekekurangan" class="form-control" rows="4"></textarea>
              </div>
            </div>
          </br>
        </br>
        <div class="form-actions">
          <div class="row">
            &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
            <div class="col-md-offset-1 col-md-3">
              <button type="submit" class="btn-biodata"> <i class="fa fa-save"></i> Simpan</button>
            </div>
          </div>
        </div>
      </table>
    </div>
  </div>
</div>
</div>
</br>
</form>

<!-- -------- DATA HOBI -------- -->

<form role="form" name="form_hobi" class="form-horizontal form_hobi" method="post" action="<?php echo site_url('c_id/tambah_biodata8') ?>" enctype="multipart/form-data">
  <div class="panel panel-default shadow">
    <a data-toggle="collapse" href="#datahobi">
      <div class="panel-heading">
        <h3 class="panel-title">
          <b>H. DATA HOBI</b>
        </h3>
      </div>
    </a>
    <div id="datahobi" class="panel-collapse collapse">
      <div class="panel-body">
        <div class="table-responsive">

          <div class="form-row">
            &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;
            <div class="col-md-4">
              <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_hobi" class="form-control">
            </div>
          </div>

          <table class="table table-bordered table-striped shadow hobi"> 
            <div class="form-row">
              &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
              <label class="col-md-2 control-label">Hobi 1     
              </label>
              <div class="col-md-6">
                <input type="text" name="dh_ket_hobi_1" class="form-control">
              </div>
            </div>
          </br>

          <div class="form-row">
            &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
            <label class="col-md-2 control-label">Hobi 2
            </label>
            <div class="col-md-6">
              <input type="text" name="dh_ket_hobi_2" class="form-control">
            </div>
          </div>
        </br>
        <div class="form-row">
          &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
          <label class="col-md-2 control-label">Hobi 3
          </label>
          <div class="col-md-6">
            <input type="text" name="dh_ket_hobi_3" class="form-control">
          </div>
        </div>
      </br>
    </br>
    <div class="form-actions">
      <div class="row">
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        <div class="col-md-offset-1 col-md-3">
          <button type="submit" class="btn-biodata"> <i class="fa fa-save"></i> Simpan</button>
        </div>
      </div>
    </div>
  </table>
</div>
</div>
</div>
</div>
</br>
</form>

<!-- -------- DATA PENGALAMAN KERJA -------- -->



<!-- -------- DATA ORGANISASAI -------- -->

<form role="form" name="form_organisasi" class="form-horizontal form_organisasi" method="post" action="<?php echo site_url('c_id/tambah_biodata10') ?>" enctype="multipart/form-data">
  <div class="panel panel-default shadow">
    <a data-toggle="collapse" href="#dataorganisasi">
      <div class="panel-heading">
        <h3 class="panel-title">
          <b>J. DATA ORGANISASI</b>
        </h3>
      </div>
    </a>
    <div id="dataorganisasi" class="panel-collapse collapse">
      <div class="panel-body">
        <div class="table-responsive">
          <table class="table table-bordered table-striped shadow organisasi" >
            <table class="table table-bordered" id="dynamic_field_organisasi">
              <div class="form-row">
               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;
               <div class="col-md-4">
                <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_organisasi" class="form-control">
              </div>
            </div>
            <tr>
              <th> Nama Organisasi </th>
              <th> Jabatan Awal Organisasi </th>
              <th> Jabatan Akhir Organisasi </th>
              <th> Tahun Bergabung Organisasi </th>
              <th> Tahun Keluar Organisasi </th>
              <th> Deskripsi </th>
              <th> Aksi </th>
            </tr>
            <tr>
              <td>
                <input type="text" name="do_nama_organisasi[]" class="form-control">
              </td>
              <td>
                <input type="text" name="do_jabatan_awal_organisasi[]" class="form-control">
              </td>
              <td>
                <input type="text" name="do_jabatan_akhir_organisasi[]" class="form-control">
              </td>
              <td>
                <input type="number" min="0" name="do_tahun_masuk_organisasi[]" class="form-control">
              </td>
              <td>
                <input type="number" min="0" name="do_tahun_keluar_organisasi[]" class="form-control">
              </td>
              <td>
                <textarea name="do_deskripsi_organisasi[]" style="width: 200px;" class="form-control"></textarea>
              </td>
              <td>
                <button type="button" name="add_organisasi" id="add_organisasi" class="btn btn-success">+</button>
              </td>
            </tr>
          </table>
          <hr>
          <div class="form-actions">
            <div class="row">
              &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
              <div class="col-md-offset-1 col-md-3">
                <button type="submit" class="btn-biodata"> <i class="fa fa-save"></i> Simpan</button>
              </div>
            </div>
          </div>
        </table>
      </br>
    </div>
  </div>
</div>
</div>
</br>
</form> 

<!-- -------- DATA MINAT -------- -->

<form role="form" name="form_minat" class="form-horizontal form_minat" method="post" action="<?php echo site_url('c_id/tambah_biodata11') ?>" enctype="multipart/form-data">
  <div class="panel panel-default shadow">
   <a data-toggle="collapse" href="#dataminat">
    <div class="panel-heading">
      <h3 class="panel-title">
        <b>K. DATA MINAT</b>
      </h3>
    </div>
  </a>
  <div id="dataminat" class="panel-collapse collapse">
    <div class="panel-body">
      <div class="table-responsive">
        <table class="table table-bordered table-striped shadow minat" >
          <div class="form-row">
            &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;
            <div class="col-md-4">
              <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_minat" class="form-control">
            </div>
          </div>
          <div class="form-row">
            &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
            <label class="col-md-2 control-label">Minat 1 

            </label>
            <div class="col-md-6">
              <select name="dm_minat_1" class="form-control">
                <option value="">-- Pilih --</option>
                <option>Sales & Distribution</option>
                <option>Finance & Accounting</option>
                <option>Warehouse Operation</option>
                <option>Information & Communication Technology</option>
                <option>Human Resource Management</option>
                <option>General Affair</option>
                <option>Internal Audit & Quality Management System</option>
                <option>Supply Chain</option>
              </select>
            </div>
          </div>
        </br>

        <div class="form-row">
          &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
          <label class="col-md-2 control-label">Minat 2 

          </label>
          <div class="col-md-6">
            <select name="dm_minat_2" class="form-control">
              <option value="">-- Pilih --</option>
              <option>Sales & Distribution</option>
              <option>Finance & Accounting</option>
              <option>Warehouse Operation</option>
              <option>Information & Communication Technology</option>
              <option>Human Resource Management</option>
              <option>General Affair</option>
              <option>Internal Audit & Quality Management System</option>
              <option>Supply Chain</option>
            </select>
          </div>
        </div>
      </br>

      <div class="form-row">
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        <label class="col-md-2 control-label">Minat 3 

        </label>
        <div class="col-md-6">
          <select name="dm_minat_3" class="form-control">
            <option value="">-- Pilih --</option>
            <option>Sales & Distribution</option>
            <option>Finance & Accounting</option>
            <option>Warehouse Operation</option>
            <option>Information & Communication Technology</option>
            <option>Human Resource Management</option>
            <option>General Affair</option>
            <option>Internal Audit & Quality Management System</option>
            <option>Supply Chain</option>
          </select>
        </div>
      </div>
    </br>
  </br>
  <div class="form-actions">
    <div class="row">
      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
      <div class="col-md-offset-1 col-md-3">
        <button type="submit" class="btn-biodata"> <i class="fa fa-save"></i> Simpan</button>
      </div>
    </div>
  </div>
</table>
</div>
</div>
</div>
</div>
</div>
</form>
</div>
</br>
<form role="form" name="form_persetujuan" class="form-horizontal form_persetujuan" method="post" action="<?php echo site_url('c_id/tambah_biodata12') ?>" enctype="multipart/form-data">
      <div class="form-group">
         <div class="col-md-4">
           <input type="hidden" name="di_no_ktp" id="nomor_ktp_persetujuan" class="form-control" readonly="readonly">
           <?=$captcha_image?>&nbsp;<a href="#" class="refresh-captcha"><img style="width: 10%;" src="<?php echo base_url();?>assets/img/refresh.png"></a>
          </div>
      </div>
      <div class="form-group">
        <div class="col-md-2">
          <input type="text" name="captcha" class="form-control-captcha">
      </div>
    </div>
    <div class="form-actions">
      <div class="form-group">
        <label class="col-md-3 control-label">
          <button type="submit" name="submit" value="submit" class="btn-captcha"> SUBMIT </button>
        </label>
      </div>
    </div>
</form>
</div>
</div>
</div>
</div>
</section>


</main><!-- End #main -->

<!-- ======= Footer ======= -->
<?php include("v_footer.php");?>
<!-- End Footer -->

<a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>

<!-- Vendor JS Files -->
<script src="<?php echo base_url();?>assets/vendor/jquery/jquery.min.js"></script>
<script src="<?php echo base_url();?>assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo base_url();?>assets/vendor/jquery.easing/jquery.easing.min.js"></script>
<script src="<?php echo base_url();?>assets/vendor/php-email-form/validate.js"></script>
<script src="<?php echo base_url();?>assets/vendor/counterup/counterup.min.js"></script>
<script src="<?php echo base_url();?>assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
<script src="<?php echo base_url();?>assets/vendor/owl.carousel/owl.carousel.min.js"></script>
<script src="<?php echo base_url();?>assets/vendor/waypoints/jquery.waypoints.min.js"></script>
<script src="<?php echo base_url();?>assets/vendor/venobox/venobox.min.js"></script>
<script src="<?php echo base_url();?>assets/vendor/aos/aos.js"></script>

<!-- Template Main JS File -->
<script src="<?php echo base_url();?>assets/js/main.js"></script>

<script type="text/javascript">


// $(document).ready(function(){
//   //Pertama sembunyikan elemen class gambar
//         $('.tampil-satu').hide(); 
//         $('.tampil-dua').hide();        
//         $('.tampil-tiga').hide();        
//         $('.tampil-empat').hide();        
//         $('.data-lima').hide();        
        

//   //Ketika elemen class tampil di klik maka elemen class gambar tampil
//         $('.show-satu').click(function(){
//    $('.tampil-satu').show();
//         });
//         $('.show-dua').click(function(){
//    $('.tampil-dua').show();
//         });
//         $('.show-tiga').click(function(){
//    $('.tampil-tiga').show();
//         });
//         $('.show-empat').click(function(){
//    $('.tampil-empat').show();
//         });
//         $('.show-lima').click(function(){
//    $('.data-lima').show();
//         });
//   //       $('#tampil_3').click(function(){
//   //  $('#data_akhir').show();
//   //       });

//   //Ketika elemen class sembunyi di klik maka elemen class gambar sembunyi
//         // $('.sembunyi').click(function(){
//    //Sembunyikan elemen class gambar
//   //  $('.gambar').hide();        
//   //       });
//  });













  //Persetujuan //
  $(document).ready(function(){
  $('form[name="form_persetujuan"] .btn-captcha').prop('disabled',true);

   $("form:not([name='form_persetujuan'])").on('submit',function(event){
    $('form[name="form_persetujuan"] .btn-captcha').prop('disabled',false);
  
      $('input[required],select[required],textarea[required]').each(function(index,element){
            if($(this).val().length == 0){
           $('form[name="form_persetujuan"] .btn-captcha').prop('disabled',true);
            }
      });  
   });
});

// Tahun SD //
$(document).ready(function(){
   $("input[name='dp_tahun_sd_mulai'],input[name='dp_tahun_sd_selesai']").on('keyup',function(event){
     if($(this).attr('name') == 'dp_tahun_sd_mulai'){
        $(this).attr('max',$("input[name='dp_tahun_sd_selesai']").val());
        $("input[name='dp_tahun_sd_selesai']").attr('min',$(this).val());
     } else  {
            $(this).attr('min',$("input[name='dp_tahun_sd_mulai']").val()); 
            $("input[name='dp_tahun_sd_mulai']").attr('max',$(this).val()); 
      }
   
   });
});

// Tahun SMP //
$(document).ready(function(){
   $("input[name='dp_tahun_smp_mulai'],input[name='dp_tahun_smp_selesai']").on('keyup',function(event){
     if($(this).attr('name') == 'dp_tahun_smp_mulai'){
        $(this).attr('max',$("input[name='dp_tahun_smp_selesai']").val());
        $("input[name='dp_tahun_smp_selesai']").attr('min',$(this).val());
     } else  {
            $(this).attr('min',$("input[name='dp_tahun_smp_mulai']").val()); 
            $("input[name='dp_tahun_smp_mulai']").attr('max',$(this).val()); 
      }
   
   });
});

// Tahun SMA //
$(document).ready(function(){
   $("input[name='dp_tahun_sma_mulai'],input[name='dp_tahun_sma_selesai']").on('keyup',function(event){
     if($(this).attr('name') == 'dp_tahun_sma_mulai'){
        $(this).attr('max',$("input[name='dp_tahun_sma_selesai']").val());
        $("input[name='dp_tahun_sma_selesai']").attr('min',$(this).val());
     } else  {
            $(this).attr('min',$("input[name='dp_tahun_sma_mulai']").val()); 
            $("input[name='dp_tahun_sma_mulai']").attr('max',$(this).val()); 
      }
   
   });
});

// Tahun ST //
$(document).ready(function(){
   $("input[name='dp_tahun_st_mulai'],input[name='dp_tahun_st_selesai']").on('keyup',function(event){
     if($(this).attr('name') == 'dp_tahun_st_mulai'){
        $(this).attr('max',$("input[name='dp_tahun_st_selesai']").val());
        $("input[name='dp_tahun_st_selesai']").attr('min',$(this).val());
     } else  {
            $(this).attr('min',$("input[name='dp_tahun_st_mulai']").val()); 
            $("input[name='dp_tahun_st_mulai']").attr('max',$(this).val()); 
      }
   
   });
});

// Tahun S1 //
$(document).ready(function(){
   $("input[name='dp_tahun_s1_mulai'],input[name='dp_tahun_s1_selesai']").on('keyup',function(event){
     if($(this).attr('name') == 'dp_tahun_s1_mulai'){
        $(this).attr('max',$("input[name='dp_tahun_s1_selesai']").val());
        $("input[name='dp_tahun_s1_selesai']").attr('min',$(this).val());
     } else  {
            $(this).attr('min',$("input[name='dp_tahun_s1_mulai']").val()); 
            $("input[name='dp_tahun_s1_mulai']").attr('max',$(this).val()); 
      }
   
   });
});

// Tahun S2 //
$(document).ready(function(){
   $("input[name='dp_tahun_s2_mulai'],input[name='dp_tahun_s2_selesai']").on('keyup',function(event){
     if($(this).attr('name') == 'dp_tahun_s2_mulai'){
        $(this).attr('max',$("input[name='dp_tahun_s2_selesai']").val());
        $("input[name='dp_tahun_s2_selesai']").attr('min',$(this).val());
     } else  {
            $(this).attr('min',$("input[name='dp_tahun_s2_mulai']").val()); 
            $("input[name='dp_tahun_s2_mulai']").attr('max',$(this).val()); 
      }
   
   });
});

// Tahun S3 //
$(document).ready(function(){
   $("input[name='dp_tahun_s3_mulai'],input[name='dp_tahun_s3_selesai']").on('keyup',function(event){
     if($(this).attr('name') == 'dp_tahun_s3_mulai'){
        $(this).attr('max',$("input[name='dp_tahun_s3_selesai']").val());
        $("input[name='dp_tahun_s3_selesai']").attr('min',$(this).val());
     } else  {
            $(this).attr('min',$("input[name='dp_tahun_s3_mulai']").val()); 
            $("input[name='dp_tahun_s3_mulai']").attr('max',$(this).val()); 
      }
   
   });
});

// Rupiah //
  var rupiah = document.getElementById('rupiah');
    rupiah.addEventListener('keyup', function(e){
      // tambahkan 'Rp.' pada saat form di ketik
      // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
      rupiah.value = formatRupiah(this.value, 'Rp. ');
    });
    
    function generateRupiah(event){
        event.currentTarget.value = formatRupiah(event.currentTarget.value, 'Rp. ');
    }
    /* Fungsi formatRupiah */
    function formatRupiah(angka, prefix){
      var number_string = angka.replace(/[^,\d]/g, '').toString(),
      split       = number_string.split(','),
      sisa        = split[0].length % 3,
      rupiah        = split[0].substr(0, sisa),
      ribuan        = split[0].substr(sisa).match(/\d{3}/gi);
 
      // tambahkan titik jika yang di input sudah menjadi angka ribuan
      if(ribuan){
        separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
      }
 
      rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
      return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
    }

  // Radio button npwp //
  function npwp(x)
  {
    if (x==0){
      document.getElementById("no_npwp_ada").style.display='block';
      $('#di_no_npwp').val('');
    } else {
      document.getElementById("no_npwp_ada").style.display='none';
      $('#di_no_npwp').val('Belum memiliki');
    }
  return;
  }

  // Radio button bpjstk //
  function bpjsketenagakerjaan(x)
  {
    if (x==0){
    document.getElementById('no_bpjs_ketenagakerjaan').style.display='block';
    $('#di_no_bpjstk').val('');
  } else {
    document.getElementById('no_bpjs_ketenagakerjaan').style.display='none';
    $('#di_no_bpjstk').val('Belum memiliki');
  }
  return;
  }

  // Radio button bpjskes //
  function bpjskesehatan(x)
  {
    if (x==0){
    document.getElementById('no_bpjs_kesehatan').style.display='block';
    $('#di_no_bpjskes').val('');
  } else {
    document.getElementById('no_bpjs_kesehatan').style.display='none';
    $('#di_no_bpjskes').val('Belum memiliki');
  }
  return;
  }

  function copynoktp() {
    document.getElementById('nomor_ktp_data_detail').value = document.getElementById('di_no_ktp').value;
    document.getElementById('nomor_ktp_data_keluarga').value = document.getElementById('di_no_ktp').value;
    document.getElementById('nomor_ktp_data_keluarga_susunan').value = document.getElementById('di_no_ktp').value;
    document.getElementById('nomor_ktp_data_keluarga_anak').value = document.getElementById('di_no_ktp').value;
    document.getElementById('nomor_ktp_data_keluarga_saudara').value = document.getElementById('di_no_ktp').value;
    document.getElementById('nomor_ktp_data_keluarga_darurat').value = document.getElementById('di_no_ktp').value;
    document.getElementById('nomor_ktp_data_pendidikan').value = document.getElementById('di_no_ktp').value;
    document.getElementById('nomor_ktp_data_pelatihan').value = document.getElementById('di_no_ktp').value;
    document.getElementById('nomor_ktp_data_bahasa').value = document.getElementById('di_no_ktp').value;
    document.getElementById('nomor_ktp_data_keahlian').value = document.getElementById('di_no_ktp').value;
    document.getElementById('nomor_ktp_data_hobi').value = document.getElementById('di_no_ktp').value;
    document.getElementById('nomor_ktp_data_pengalaman_kerja').value = document.getElementById('di_no_ktp').value;
    document.getElementById('nomor_ktp_data_organisasi').value = document.getElementById('di_no_ktp').value;
    document.getElementById('nomor_ktp_data_minat').value = document.getElementById('di_no_ktp').value;
    document.getElementById('nomor_ktp_persetujuan').value = document.getElementById('di_no_ktp').value;

  }

  function copynamalengkap() {
    document.getElementById('nama_lengkap_pendidikan').value = document.getElementById('di_nama_lengkap').value;
    document.getElementById('nama_lengkap_pengalaman_kerja').value = document.getElementById('di_nama_lengkap').value;
  }

  // Form Induk //
  $(document).on('submit',"form[name='form_induk']",function(e){
    e.preventDefault();
    var post = new FormData(this);
    var self = this;
    let option = {};
    option['method'] = 'POST';
    option['url'] = $(this).attr('action');
    option['data'] = post;
    option['processData'] = false;
    option['contentType'] = false;
    var trigger = false;
    $.each($(this).serializeArray(),function(){
      if(this.value.length > 0)
        trigger = true;
    });
    if(trigger)
    $.ajax(option).done(function(msg){
      // alert('Data berhasil disimpan '+msg);
      swal ("", "Data berhasil Ditambahkan ", "success" +msg);

      $(self).find('input,select,textarea,button').each(function(i,element){
        $(element).prop('disabled',true);
      });
    });
  });

  // Form Detail //
  $(document).on('submit',"form[name='form_detail']",function(e){
    e.preventDefault();
    var post = new FormData(this);
    var self = this;
    let option = {};
    option['method'] = 'POST';
    option['url'] = $(this).attr('action');
    option['data'] = post;
    option['processData'] = false;
    option['contentType'] = false;
    var trigger = false;
    $.each($(this).serializeArray(),function(){
      if(this.value.length > 0)
        trigger = true;
    });
    if(trigger)
    $.ajax(option).done(function(msg){

      // alert('Data berhasil disimpan '+msg);
      swal ("", "Data berhasil Ditambahkan ", "success" +msg);

      $(self).find('input,select,textarea,button').each(function(i,element){
        $(element).prop('disabled',true);
      });
    });
  });

  // Form Keluarga //
  $(document).on('submit',"form[name='form_keluarga']",function(e){
    e.preventDefault();
    var post = new FormData(this);
    var self = this; 
    let option = {};
    option['method'] = 'POST';
    option['url'] = $(this).attr('action');
    option['data'] = post;
    option['processData'] = false;
    option['contentType'] = false;
    var trigger = false;
    $.each($(this).serializeArray(),function(){
      if(this.value.length > 0)
        trigger = true;
    });
    if(trigger)
    $.ajax(option).done(function(msg){
      // alert('Data berhasil disimpan '+msg);

      swal ("", "Data berhasil Ditambahkan ", "success" +msg);

      $(self).find('input,select,textarea,button').each(function(i,element){
        $(element).prop('disabled',true);
      });
    });
  });

  // Form Pendidikan //
  $(document).on('submit',"form[name='form_pendidikan']",function(e){
    e.preventDefault();
    var post = new FormData(this);
    var self = this; 
    let option = {};
    option['method'] = 'POST';
    option['url'] = $(this).attr('action');
    option['data'] = post;
    option['processData'] = false;
    option['contentType'] = false;
    var trigger = false;
    $.each($(this).serializeArray(),function(){
      if(this.value.length > 0)
        trigger = true;
    });
    if(trigger)
    $.ajax(option).done(function(msg){
      // alert('Data berhasil disimpan '+msg);
      swal ("", "Data berhasil Ditambahkan ", "success" +msg);

      $(self).find('input,select,textarea,button').each(function(i,element){
        $(element).prop('disabled',true);
      });
    });
  });

  // Form Pelatihan //
  $(document).on('submit',"form[name='form_pelatihan']",function(e){
    e.preventDefault();
    var post = new FormData(this);
    var self = this; 
    let option = {};
    option['method'] = 'POST';
    option['url'] = $(this).attr('action');
    option['data'] = post;
    option['processData'] = false;
    option['contentType'] = false;
       var trigger = false;
    $.each($(this).serializeArray(),function(){
      if(this.value.length > 0)
        trigger = true;
    });
    if(trigger)
    $.ajax(option).done(function(msg){
      // alert('Data berhasil disimpan '+msg);
      swal ("", "Data berhasil Ditambahkan ", "success" +msg);

      $(self).find('input,select,textarea,button').each(function(i,element){
        $(element).prop('disabled',true);
      });
    });
  });

  // Form Bahasa //
  $(document).on('submit',"form[name='form_bahasa']",function(e){
    e.preventDefault();
    var post = new FormData(this);
    var self = this; 
    let option = {};
    option['method'] = 'POST';
    option['url'] = $(this).attr('action');
    option['data'] = post;
    option['processData'] = false;
    option['contentType'] = false;
    var trigger = false;
    $.each($(this).serializeArray(),function(){
      if(this.value.length > 0)
        trigger = true;
    });
    if(trigger)
    $.ajax(option).done(function(msg){
      // alert('Data berhasil disimpan '+msg);
      swal ("", "Data berhasil Ditambahkan ", "success" +msg);

      $(self).find('input,select,textarea,button').each(function(i,element){
        $(element).prop('disabled',true);
      });
    });
  });

  // Form Keahlian //
  $(document).on('submit',"form[name='form_keahlian']",function(e){
    e.preventDefault();
    var post = new FormData(this);
    var self = this; 
    let option = {};
    option['method'] = 'POST';
    option['url'] = $(this).attr('action');
    option['data'] = post;
    option['processData'] = false;
    option['contentType'] = false;
    var trigger = false;
    $.each($(this).serializeArray(),function(){
      if(this.value.length > 0)
        trigger = true;
    });
    if(trigger)
    $.ajax(option).done(function(msg){
      // alert('Data berhasil disimpan '+msg);
      swal ("", "Data berhasil Ditambahkan ", "success" +msg);

      $(self).find('input,select,textarea,button').each(function(i,element){
        $(element).prop('disabled',true);
      });
    });
  });

  // Form Hobi //
  $(document).on('submit',"form[name='form_hobi']",function(e){
    e.preventDefault();
    var post = new FormData(this);
    var self = this; 
    let option = {};
    option['method'] = 'POST';
    option['url'] = $(this).attr('action');
    option['data'] = post;
    option['processData'] = false;
    option['contentType'] = false;
    var trigger = false;
    $.each($(this).serializeArray(),function(){
      if(this.value.length > 0)
        trigger = true;
    });
    if(trigger)
    $.ajax(option).done(function(msg){
      // alert('Data berhasil disimpan '+msg);

      swal ("", "Data berhasil Ditambahkan ", "success" +msg);

      $(self).find('input,select,textarea,button').each(function(i,element){
        $(element).prop('disabled',true);
      });
    });
  });

  // Form Pengalaman Kerja //
  $(document).on('submit',"form[name='form_pengalaman_kerja']",function(e){
    e.preventDefault();
    var post = new FormData(this);
    var self = this; 
    let option = {};
    option['method'] = 'POST';
    option['url'] = $(this).attr('action');
    option['data'] = post;
    option['processData'] = false;
    option['contentType'] = false;
    var trigger = false;
    $.each($(this).serializeArray(),function(){
      if(this.value.length > 0)
        trigger = true;
    });
    if(trigger)
    $.ajax(option).done(function(msg){
      // alert('Data berhasil disimpan '+msg);

      swal ("", "Data berhasil Ditambahkan ", "success" +msg);

      $(self).find('input,select,textarea,button').each(function(i,element){
        $(element).prop('disabled',true);
      });
    });
  });

  // Form Organisasi //
  $(document).on('submit',"form[name='form_organisasi']",function(e){
    e.preventDefault();
    var post = new FormData(this);
    var self = this; 
    let option = {};
    option['method'] = 'POST';
    option['url'] = $(this).attr('action');
    option['data'] = post;
    option['processData'] = false;
    option['contentType'] = false;
    var trigger = false;
    $.each($(this).serializeArray(),function(){
      if(this.value.length > 0)
        trigger = true;
    });
    if(trigger)
    $.ajax(option).done(function(msg){
      // alert('Data berhasil disimpan '+msg);

      swal ("", "Data berhasil Ditambahkan ", "success" +msg);

      $(self).find('input,select,textarea,button').each(function(i,element){
        $(element).prop('disabled',true);
      });
    });
  });

  // Form Minat //
  $(document).on('submit',"form[name='form_minat']",function(e){
    e.preventDefault();
    var post = new FormData(this);
    var self = this; 
    let option = {};
    option['method'] = 'POST';
    option['url'] = $(this).attr('action');
    option['data'] = post;
    option['processData'] = false;
    option['contentType'] = false;
    var trigger = false;
    $.each($(this).serializeArray(),function(){
      if(this.value.length > 0)
        trigger = true;
    });
    if(trigger)
    $.ajax(option).done(function(msg){
      // alert('Data berhasil disimpan '+msg);
      swal ("", "Data berhasil Ditambahkan ", "success" +msg);


      $(self).find('input,select,textarea,button').each(function(i,element){
        $(element).prop('disabled',true);
      });
    });
  });

  // Form Persetujuan //
  $(document).on('submit',"form[name='form_persetujuan']",function(e){
    if(typeof e.originalEvent == 'undefined'){
    var post = new FormData(this);
    var self = this; 
    let option = {};
    option['method'] = 'POST';
    option['url'] = $(this).attr('action');
    option['data'] = post;
    option['processData'] = false;
    option['contentType'] = false;
    $.ajax(option).done(function(msg){
    let script = $(msg).text();
    eval(script);
    });
    }else{
    var post = new FormData(this);
    var self = this; 
    let option = {};
    option['method'] = 'POST';
    option['url'] = '<?= base_url("c_id/verify_recaptcha")?>';
    option['data'] = post;
    option['processData'] = false;
    option['contentType'] = false;
    $.ajax(option).done(function(msg){
      let arrMsg = JSON.parse(msg);
      if(arrMsg["result"] == 'verify'){
        $(self).submit();
      } else {
      alert('Harap isi Captcha dengan benar.');
      }
      
    });
    return false;
    }
  });
$(document).on('click',"a.refresh-captcha",function(e){
    e.preventDefault();
    let option = {};
    option['method'] = 'GET';
    option['url'] = '<?= base_url("c_id/refresh_captcha")?>';
    option['processData'] = false;
    option['contentType'] = false;
    $.ajax(option).done(function(msg){
    
      let arrMsg = JSON.parse(msg);
     let src =  $(arrMsg["captcha_image"]).attr('src');
      $("#Imageid").attr("src",src);
      
    });
  });

  // Harus Angka //
  function Angka(evt) {
    var charCode = (evt.which) ? evt.which : event.keyCode
    if (charCode > 31 && (charCode < 48 || charCode > 57))

      return false;
    return true;
  }

  // Data Anak
  $(document).ready(function(){      
    var postURL = "<?=base_url('c_id/tambah_biodata3')?>";
    var i=1;  


    $('#add_anak').click(function(){  
     i++;  
     $('#dynamic_field_anak').append('<tr id="row'+i+'" class="dynamic-added_anak"><td><input type="text" style="width: 50px;"name="dka_urutan_anak[]" class="form-control"><td><input type="text" name="dka_nama_anak[]" class="form-control"><td><input type="text" name="dka_no_ktp_anak[]" class="form-control" onkeypress="return Angka(event)" maxlength="16" minlength ="16"><td><input type="date" name="dka_tanggal_lahir_anak[]" class="form-control" ><td><input type="text" name="dka_tempat_lahir_anak[]" class="form-control"><td><select name="dka_gol_darah_anak[]" class="form-control"><option value="">Pilih</option><option>A</option><option>B</option><option>AB</option><option>O</option></select><td><select name="dka_agama_anak[]" class="form-control"><option value="">Pilih Agama</option><option>Islam</option><option>Kristen</option><option>Khatolik</option><option>Budha</option><option>Hindu</option><option>Khong Huchu</option><td><select name="dka_pendidikan_anak[]" class="form-control"><option value="">Pilih Pendidikan</option><option>SD</option><option>SMP/MTS</option><option>SMK/SMA/MA</option><option>S1</option><option>S2</option><option>S3</option></select><td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove">X</button></td></tr>');  
   });


    $(document).on('click', '.btn_remove', function(){  
     var button_id = $(this).attr("id");   
     $('#row'+button_id+'').remove();  
   });  


    $('#submit').click(function(){            
     $.ajax({  
      url:postURL,  
      method:"POST",  
      data:$('#input_keluarga').serialize(),
      type:'json',
      success:function(data)  
      {
        i=1;
        $('.dynamic-added_anak').remove();
        $('#input_keluarga')[0].reset();
        alert('Record Inserted Successfully.');
      }  
    });  
   });


  }); 

 // Data Saudara
 $(document).ready(function(){      
  var postURL = "<?=base_url('c_id/tambah_biodata3')?>";
  var i=1;  


  $('#add_saudara').click(function(){  
   i++;  
   $('#dynamic_field_saudara').append('<tr id="row'+i+'" class="dynamic-added_saudara"><td><input type="text" style="width: 50px;" name="dks_urutan_saudara[]" class="form-control"><td><input type="text" name="dks_nama_saudara[]" class="form-control" ><td><input type="date" name="dks_tanggal_lahir_saudara[]" class="form-control" ><td><select name="dks_jenis_kelamin_saudara[]" class="form-control"><option value="">Pilih</option><option>Laki - Laki</option><option>Perempuan</option></select><td><input type="text" name="dks_pekerjaan_saudara[]" class="form-control"><td><select name="dks_pendidikan_saudara[]" class="form-control"><option value="">Pilih Pendidikan</option><option>SD</option><option>SMP/MTS</option><option>SMK/SMA/MA</option><option>S1</option><option>S2</option><option>S3</option></select><td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove">X</button></td></tr>');  
 });


  $(document).on('click', '.btn_remove', function(){  
   var button_id = $(this).attr("id");   
   $('#row'+button_id+'').remove();  
 });  


  $('#submit').click(function(){            
   $.ajax({  
    url:postURL,  
    method:"POST",  
    data:$('#input_keluarga').serialize(),
    type:'json',
    success:function(data)  
    {
      i=1;
      $('.dynamic-added_saudara').remove();
      $('#input_keluarga')[0].reset();
      alert('Record Inserted Successfully.');
    }  
  });  
 });


});

  // Data Pelatihan
  $(document).ready(function(){      
    var postURL = "<?=base_url('c_id/tambah_biodata5')?>";
    var i=1;  


    $('#add_pelatihan').click(function(){  
     i++;  
     $('#dynamic_field_pelatihan').append('<tr id="row'+i+'" class="dynamic-added_pelatihan"><td><input type="text" name="dpl_nama_pelatihan[]" class="form-control"><td><input type="text" name="dpl_judul_pelatihan[]" class="form-control"><td><input type="text" name="dpl_tahun_pelatihan[]" style="width: 100px;" class="form-control"><td><input type="text" name="dpl_tempat_pelatihan[]" class="form-control"><td><select name="dpl_ket_pelatihan[]" class="form-control"><option value="">Pilih Keterangan</option><option>Ijazah</option><option>Sertifikat</option></select><td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove">X</button></td></tr>');  
   });


    $(document).on('click', '.btn_remove', function(){  
     var button_id = $(this).attr("id");   
     $('#row'+button_id+'').remove();  
   });  


    $('#submit').click(function(){            
     $.ajax({  
      url:postURL,  
      method:"POST",  
      data:$('#input_pelatihan').serialize(),
      type:'json',
      success:function(data)  
      {
        i=1;
        $('.dynamic-added_pelatihan').remove();
        $('#input_pelatihan')[0].reset();
        alert('Record Inserted Successfully.');
      }  
    });  
   });


  });

  // Data Bahasa
  $(document).ready(function(){      
    var postURL = "<?=base_url('c_id/tambah_biodata6')?>";
    var i=1;  


    $('#add_bahasa').click(function(){  
     i++;  
     $('#dynamic_field_bahasa').append('<tr id="row'+i+'" class="dynamic-added_bahasa"><td><input type="text" name="db_nama_bahasa[]" class="form-control"><td><select name="db_lisan[]" class="form-control"><option value="">Pilih</option><option>Kurang</option><option>Cukup</option><option>Baik</option></select><td><select name="db_menulis[]" class="form-control"><option value="">Pilih</option><option>Kurang</option><option>Cukup</option><option>Baik</option></select><td><select name="db_membaca[]" class="form-control"><option value="">Pilih</option><option>Kurang</option><option>Cukup</option><option>Baik</option></select><td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove">X</button></td></tr>');  
   });


    $(document).on('click', '.btn_remove', function(){  
     var button_id = $(this).attr("id");   
     $('#row'+button_id+'').remove();  
   });  


    $('#submit').click(function(){            
     $.ajax({  
      url:postURL,  
      method:"POST",  
      data:$('#input_bahasa').serialize(),
      type:'json',
      success:function(data)  
      {
        i=1;
        $('.dynamic-added_bahasa').remove();
        $('#input_bahasa')[0].reset();
        alert('Record Inserted Successfully.');
      }  
    });  
   });


  });  

  // Data Pengalaman
  $(document).ready(function(){      
    var postURL = "<?=base_url('c_id/tambah_biodata9')?>";
    var i=1;  


    $('#add_pengalaman').click(function(){  
     i++;  
     $('#dynamic_field_pengalaman').append('<tr id="row'+i+'" class="dynamic-added_pengalaman"><td><input type="text" style="width: 300px;" name="dpk_nama_perusahaan[]" class="form-control"></td><td><input type="text" style="width: 200px;" name="dpk_jabatan_awal[]" class="form-control"></td><td><input type="date" name="dpk_tanggal_mulai_awal[]" class="form-control"></td><td><input type="date" name="dpk_tanggal_selesai_awal[]" class="form-control"></td><td><textarea type="text" style="width: 300px;" name="dpk_tugas_tanggung_jawab_awal[]" class="form-control"></textarea></td><td><input type="text" style="width: 200px;" name="dpk_jabatan_akhir[]" class="form-control"></td><td><input type="date" name="dpk_tanggal_mulai_akhir[]" class="form-control"></td><td> <input type="date" name="dpk_tanggal_selesai_akhir[]" class="form-control"></td><td><textarea type="text" style="width: 300px;" name="dpk_tugas_tanggung_jawab_akhir[]" class="form-control"></textarea></td><td><input type="number" min="0" style="width: 100px;" name="dpk_tahun_keluar[]" class="form-control"></td><td><textarea type="text" style="width: 300px;" name="dpk_alasan_keluar[]" class="form-control"></textarea></td><td><input type="text" id="rupiah" onkeyup="generateRupiah(event)" style="width: 300px;" onkeypress="return Angka(event)" name="dpk_gaji_terakhir[]" class="form-control"></td><td><input type="text" style="width: 200px;" name="dpk_telp_perusahaan[]" class="form-control" onkeypress="return Angka(event)"></td><td><input type="text" style="width: 200px;" name="dpk_nama_atasan[]" class="form-control"><td><input type="text" style="width: 200px;" name="dpk_telp_atasan[]" class="form-control"></td><td><input type="file" style="width: 200px;" name="dpk_paklaring" class="form-control-biodata"></td><td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove">X</button></td></tr>');  
   });


    $(document).on('click', '.btn_remove', function(){  
     var button_id = $(this).attr("id");   
     $('#row'+button_id+'').remove();  
   });  


    $('#submit').click(function(){            
     $.ajax({  
      url:postURL,  
      method:"POST",  
      data:$('#input_pengalaman').serialize(),
      type:'json',
      success:function(data)  
      {
        i=1;
        $('.dynamic-added_pengalaman').remove();
        $('#input_pengalaman')[0].reset();
        alert('Record Inserted Successfully.');
      }  
    });  
   });


  });

  // Data Organisasi
  $(document).ready(function(){      
    var postURL = "<?=base_url('c_id/tambah_biodata10')?>";
    var i=1;  


    $('#add_organisasi').click(function(){
     i++;  
     $('#dynamic_field_organisasi').append('<tr id="row'+i+'" class="dynamic-added_organisasi"><td><input type="text" name="do_nama_organisasi[]" class="form-control"><td><input type="text" name="do_jabatan_awal_organisasi[]" class="form-control"><td><input type="text" name="do_jabatan_akhir_organisasi[]" class="form-control"><td><input type="number" min="0" name="do_tahun_masuk_organisasi[]" class="form-control"><td><input type="number" min="0" name="do_tahun_keluar_organisasi[]" class="form-control"><td><textarea name="do_deskripsi_organisasi[]" style="width: 200px;" class="form-control"></textarea><td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove">X</button></td></tr>');  
   });


    $(document).on('click', '.btn_remove', function(){  
     var button_id = $(this).attr("id");   
     $('#row'+button_id+'').remove();  
   });  


    $('#submit').click(function(){            
     $.ajax({  
      url:postURL,  
      method:"POST",  
      data:$('#input_organisasi').serialize(),
      type:'json',
      success:function(data)  
      {
        i=1;
        $('.dynamic-added_organisasi').remove();
        $('#input_organisasi')[0].reset();
        alert('Record Inserted Successfully.');
      }  
    });  
   });

  });

</script>

</body>

</html>