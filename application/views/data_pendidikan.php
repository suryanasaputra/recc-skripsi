<!DOCTYPE html>
<html lang="en">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <!-- Meta, title, CSS, favicons, etc. -->
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <title>TVIP | Dashboard</title>

  <link href="<?php echo base_url();?>assets/template/assets/images/logotvip.png" rel="icon">
  <link href="<?php echo base_url();?>assets/template/assets/images/logotvip.png" rel="apple-touch-icon">

  <!-- Bootstrap -->
  <link href="<?php echo base_url();?>assets/template/assets/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="<?php echo base_url();?>assets/template/assets/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
  <!-- NProgress -->
  <link href="<?php echo base_url();?>assets/template/assets/vendors/nprogress/nprogress.css" rel="stylesheet">
  <!-- iCheck -->
  <link href="<?php echo base_url();?>assets/template/assets/vendors/iCheck/skins/flat/green.css" rel="stylesheet">
  <!-- bootstrap-wysiwyg -->
  <link href="<?php echo base_url();?>assets/template/assets/vendors/google-code-prettify/bin/prettify.min.css" rel="stylesheet">
  <!-- Select2 -->
  <link href="<?php echo base_url();?>assets/template/assets/vendors/select2/dist/css/select2.min.css" rel="stylesheet">
  <!-- Switchery -->
  <link href="<?php echo base_url();?>assets/template/assets/vendors/switchery/dist/switchery.min.css" rel="stylesheet">
  <!-- starrr -->
  <link href="<?php echo base_url();?>assets/template/assets/vendors/starrr/dist/starrr.css" rel="stylesheet">
  <!-- bootstrap-daterangepicker -->
  <link href="<?php echo base_url();?>assetstemplate/assets/vendors/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">

  <!-- Custom Theme Style -->
  <link href="<?php echo base_url();?>assets/template/assets/build/css/custom.min.css" rel="stylesheet">

</head>


<body class="nav-md">
<?php 
   ini_set('display_errors', 0);
   ?>

<div class="container body">
    <div class="main_container">
      <div class="col-md-3 left_col">
        <div class="left_col scroll-view">
          <div class="navbar nav_title" style="border: 0;">
            <center><a href="<?php echo base_url();?>" class="site_title"> <img src="<?php echo base_url();?>assets/images/tvip.png" style="width: 29%;"> </a></center>
          </div>

          <div class="clearfix"></div>
          <br />

          <?php include("v_sidebar.php");?>



  <!-- /sidebar menu -->
  <div class="sidebar-footer hidden-small">
          <a data-toggle="tooltip" data-placement="top" title="Settings">
            <span class="glyphicon glyphicon-cog" aria-hidden="true"></span>
          </a>
          <a data-toggle="tooltip" data-placement="top" title="FullScreen">
            <span class="glyphicon glyphicon-fullscreen" aria-hidden="true"></span>
          </a>
          <a data-toggle="tooltip" data-placement="top" title="Lock">
            <span class="glyphicon glyphicon-eye-close" aria-hidden="true"></span>
          </a>
          <a data-toggle="tooltip" data-placement="top" title="Logout" href="<?php echo base_url('c_kandidat/logout');?>">
            <span class="glyphicon glyphicon-off" aria-hidden="true"></span>
          </a>
        </div>
      </div>
      
        <!-- top navigation -->
        <div class="top_nav">
          <div class="nav_menu">
            <div class="nav toggle">
              <a id="menu_toggle"><i class="fa fa-bars"></i></a>
            </div>
            <nav class="nav navbar-nav">
              <ul class=" navbar-right">
                <li class="nav-item dropdown open" style="padding-left: 15px;">
                  <a href="javascript:;" class="user-profile dropdown-toggle" aria-haspopup="true" id="navbarDropdown" data-toggle="dropdown" aria-expanded="false">
                  </a>
                  <div class="dropdown-menu dropdown-usermenu pull-right" aria-labelledby="navbarDropdown">
                    <a class="dropdown-item"  href="<?php echo base_url('c_login/aksi_login');?>"><i class="fa fa-sign-out pull-right"></i> Log Out</a>
                  </div>
                </li>
              </ul>
            </nav>
          </div>
        </div>
      
        <div class="right_col" role="main">
          <div class="">
            <div class="page-title" style="height:auto">
              <div class="title_left">
                <h4 style="text-transform: capitalize;">Selamat Datang, <?php echo $this->session->userdata('username') ?> </h4>
                <h5> <?php  echo date('l, d F Y'); ?> &nbsp;/&nbsp; <span id = "jamServer"><?php date_default_timezone_set('Asia/Jakarta'); echo date('H:i:s'); ?></span></h5>
                <hr style="width: 220%;">
              </div>
              <div class="clearfix">
              
              
              </div>
            </div>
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
                                      <div class="table-responsive">
                                        <table class="table table-bordered table-striped shadow pendidikan" >
                                        <form action="edit_pendidikan" method="post">
                                        
                                          <div class="caption">
                                            &emsp;&emsp;&emsp; 
                                            <b><u>SEKOLAH DASAR</b></u>
                                          </div>

                                          <div class="form-row">
                                           &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;
                                           <div class="col-md-4">
                                            <input type="hidden" name="dp_id" readonly="readonly" value="<?php echo $data_pendidikan['dp_id'];?>">
                                            <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_pendidikan" readonly="readonly" value="<?php echo $data_pendidikan['di_no_ktp'];?>">
                                          </div>
                                        </div>

                                        <div class="form-row">
                                         &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;
                                         <div class="col-md-4">
                                          <input type="hidden" name="di_nama_lengkap" id="nama_lengkap_pendidikan" readonly="readonly" value="<?php echo $data_pendidikan['di_nama_lengkap'];?>" readonly>
                                        </div>
                                      </div>

                                      <div class="form-row">
                                        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                        <label class="col-md-2 control-label">Status Sekolah 

                                        </label>
                                        <div class="col-md-4">
                                          <input type="radio" onclick="return false;" name="dp_status_sd" value="Normal" 
                                          <?php echo ($data_pendidikan['dp_status_sd'] =='Normal')?'checked':'' ?>> Normal
                                          <input type="radio" onclick="return false;" name="dp_status_sd" value="Paket"  
                                          <?php echo ($data_pendidikan['dp_status_sd'] =='Paket')?'checked':'' ?>> Paket
                                        </div>
                                      </div>
                                    </br>

                                    <div class="form-row">
                                      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                      <label class="col-md-2 control-label">Nama Sekolah

                                      </label>
                                      <div class="col-md-4">
                                        <input type="text" name="dp_nama_sd" class="form-control" 
                                        value="<?php echo $data_pendidikan['dp_nama_sd'];?>" readonly>
                                      </div>
                                    </div>
                                  </br>

                                  <div class="form-row">
                                    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                    <label class="col-md-2 control-label">Tahun Pendidikan

                                    </label>
                                    <div class="col-md-1">
                                      <input type="number" min="0" name="dp_tahun_sd_mulai" class="form-control" 
                                      value="<?php echo $data_pendidikan['dp_tahun_sd_mulai'];?>" readonly>
                                    </div>
                                    &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_sd_selesai" class="form-control" 
                                  value="<?php echo $data_pendidikan['dp_tahun_sd_selesai'];?>" readonly>
                                </div>
                                  </div>
                                </br>

                                <div class="form-row">
                                 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                 <label class="col-md-2 control-label">Keterangan 

                                 </label>
                                 <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_sd" onclick="return false;" value="Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_sd'] =='Lulus')?'checked':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_sd" onclick="return false;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_sd'] =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nilai Akhir Rata-Rata

                               </label>
                               <div class="col-md-1">
                                <input type="text" name="dp_nilai_sd" class="form-control" value="<?php echo $data_pendidikan['dp_nilai_sd'];?>" readonly>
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
                                <input type="radio" name="dp_status_smp" onclick="return false;" value="Normal" 
                                <?php echo ($data_pendidikan['dp_status_smp'] =='Normal')?'checked':'' ?>> Normal
                                <input type="radio" name="dp_status_smp" onclick="return false;" value="Paket" 
                                <?php echo ($data_pendidikan['dp_status_smp'] =='Paket')?'checked':'' ?>> Paket
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nama Sekolah

                                </label>
                                <div class="col-md-4">
                                  <input type="text" name="dp_nama_smp" class="form-control" value="<?php echo $data_pendidikan['dp_nama_smp'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tahun Pendidikan

                                </label>
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_smp_mulai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_smp_mulai'];?>" readonly>
                                </div>
                                &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_smp_selesai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_smp_selesai'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Keterangan 

                                </label>
                                <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_smp" onclick="return false;" value="Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_smp'] =='Lulus')?'checked':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_smp" onclick="return false;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_smp'] =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nilai Akhir Rata-Rata

                                </label>
                                <div class="col-md-1">
                                  <input type="text" name="dp_nilai_smp" class="form-control" value="<?php echo $data_pendidikan['dp_nilai_smp'];?>" readonly>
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
                                  <input type="radio" name="dp_status_sma" onclick="return false;" value="Normal" 
                                  <?php echo ($data_pendidikan['dp_status_sma'] =='Normal')?'checked':'' ?>> Normal
                                  <input type="radio" name="dp_status_sma" onclick="return false;" value="Paket" 
                                  <?php echo ($data_pendidikan['dp_status_sma'] =='Paket')?'checked':'' ?>> Paket
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nama Sekolah

                                </label>
                                <div class="col-md-4">
                                  <input type="text" name="dp_nama_sma" class="form-control" value="<?php echo $data_pendidikan['dp_nama_sma'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Penjurusan / Bidang Keahlian

                                </label>
                                <div class="col-md-2">
                                  <input type="text" name="dp_penjurusan_sma" class="form-control" value="<?php echo $data_pendidikan['dp_penjurusan_sma'];?>" readonly>
                                </div>
                              </div>
                            </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tahun Pendidikan

                                </label>
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_sma_mulai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_sma_mulai'];?>" readonly>
                                </div>
                                 &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_sma_selesai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_sma_selesai'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Keterangan 

                                </label>
                                <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_sma" onclick="return false;" value="Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_sma'] =='Lulus')?'checked':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_sma" onclick="return false;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_sma'] =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nilai Akhir Rata-Rata

                                </label>
                                <div class="col-md-1">
                                  <input type="text" name="dp_nilai_sma" class="form-control" value="<?php echo $data_pendidikan['dp_nilai_sma'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nomor Ijazah

                               </label>
                               <div class="col-md-2">
                                <input type="text" name="dp_no_ijazah_sma" minlength="15" maxlength="15" onkeypress="return Angka(event)"  class="form-control" value="<?php echo $data_pendidikan['dp_no_ijazah_sma'];?>" readonly>
                              </div>
                              <div class="col-md-3">
                                 <?php
                                  if ($data_pendidikan['dp_foto_ijazah_sma'] != null){
                                    ?>
                                      <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadijazah_sma/'.$data_pendidikan['dp_id']) ?>"><i class="fa fa-download"></i> Download</button></a>
                                    <?php
                                  }
                                  ?>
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
                                    <input type="text" name="dp_nama_st" class="form-control" value="<?php echo $data_pendidikan['dp_nama_st'];?>" readonly>
                                  </div>
                                </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Jurusan 

                                </label>
                                <div class="col-md-3">
                                  <input type="text" name="dp_jurusan_st" class="form-control" value="<?php echo $data_pendidikan['dp_jurusan_st'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tahun Pendidikan

                                </label>
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_st_mulai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_st_mulai'];?>" readonly>
                                </div>
                                 &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_st_selesai" class="form-control" value="<?php echo $data_pendidikan->dp_tahun_st_selesai?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Keterangan 

                                </label>
                                <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_st" onclick="return false;" value="Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_st'] =='Lulus')?'checked':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_st" onclick="return false;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_st'] =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nilai IPK

                                </label>
                                <div class="col-md-1">
                                  <input type="text" name="dp_ipk_st" class="form-control" value="<?php echo $data_pendidikan['dp_ipk_st'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tingkat Diploma

                                </label>
                                <div class="col-md-1">
                                  <select name="dp_tingkat_st" class="form-control" disabled="true">
                                    <option value="">--- Pilih ---</option>
                                    <option <?php if($data_pendidikan['dp_tingkat_st'] == 'D1'){ echo 'selected'; }; ?>>D1</option>
                                    <option <?php if($data_pendidikan['dp_tingkat_st'] == 'D2'){ echo 'selected'; }; ?>>D2</option>
                                    <option <?php if($data_pendidikan['dp_tingkat_st'] == 'D3'){ echo 'selected'; }; ?>>D3</option>
                                    <option <?php if($data_pendidikan['dp_tingkat_st'] == 'D4'){ echo 'selected'; }; ?>>D4</option>
                                  </select>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nomor Ijazah

                               </label>
                               <div class="col-md-2">
                                <input type="text" name="dp_no_ijazah_st" minlength="15" maxlength="15" onkeypress="return Angka(event)"  class="form-control" value="<?php echo $data_pendidikan['dp_no_ijazah_st'];?>" readonly>
                              </div>
                              <div class="col-md-3">
                                <?php
                                      if ($data_pendidikan['dp_foto_ijazah_st'] != null){
                                        ?>
                                      <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadijazah_diploma/'.$data_pendidikan['dp_id']) ?>"><i class="fa fa-download"></i> Download</button></a>
                                    <?php
                                    }
                                    ?>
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
                                  <input type="text" name="dp_nama_s1" class="form-control" value="<?php echo $data_pendidikan['dp_nama_s1'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Jurusan 

                                </label>
                                <div class="col-md-4">
                                  <input type="text" name="dp_jurusan_s1" class="form-control" value="<?php echo $data_pendidikan->dp_jurusan_s1?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tahun Pendidikan

                                </label>
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_s1_mulai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_s1_mulai'];?>" readonly>
                                </div>
                                 &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_s1_selesai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_s1_selesai'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Keterangan 

                                </label>
                                <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_s1" onclick="return false;" value="Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_s1'] =='Lulus')?'checked':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_s1" onclick="return false;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_s1'] =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nilai IPK

                                </label>
                                <div class="col-md-1">
                                  <input type="text" name="dp_ipk_s1" class="form-control" value="<?php echo $data_pendidikan['dp_ipk_s1'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nomor Ijazah

                               </label>
                               <div class="col-md-2">
                                <input type="text" name="dp_no_ijazah_s1" minlength="15" maxlength="15" onkeypress="return Angka(event)"  class="form-control" value="<?php echo $data_pendidikan['dp_no_ijazah_s1'];?>" readonly>
                              </div>
                              <div class="col-md-3">
                                  <?php
                                      if ($data_pendidikan['dp_foto_ijazah_s1'] != null){
                                        ?>
                                      <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadijazah_strata1/'.$data_pendidikan['dp_id']) ?>"><i class="fa fa-download"></i> Download</button></a>
                                    <?php
                                    }
                                    ?>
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
                                    <input type="text" name="dp_nama_s2" class="form-control" value="<?php echo $data_pendidikan['dp_nama_s2'];?>" readonly>
                                  </div>
                                </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Jurusan 

                                </label>
                                <div class="col-md-4">
                                  <input type="text" name="dp_jurusan_s2" class="form-control" value="<?php echo $data_pendidikan['dp_jurusan_s2'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tahun Pendidikan

                                </label>
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_s2_mulai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_s2_mulai'];?>" readonly>
                                </div>
                                 &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_s2_selesai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_s2_selesai'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Keterangan 

                                </label>
                                <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_s2" onclick="return false;" value="Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_s2'] =='Lulus')?'checked':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_s2" onclick="return false;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_s2'] =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nilai IPK

                                </label>
                                <div class="col-md-1">
                                  <input type="text" name="dp_ipk_s2" class="form-control" value="<?php echo $data_pendidikan['dp_ipk_s2']?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nomor Ijazah

                               </label>
                               <div class="col-md-2">
                                <input type="text" name="dp_no_ijazah_s2" minlength="15" maxlength="15" onkeypress="return Angka(event)"  class="form-control" value="<?php echo $data_pendidikan['dp_no_ijazah_s2'];?>" readonly>
                              </div>
                              <div class="col-md-3">
                                <?php
                                      if ($data_pendidikan->dp_foto_ijazah_s2 != null){
                                        ?>
                                      <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadijazah_strata2/'.$data_pendidikan['dp_id']) ?>"><i class="fa fa-download"></i> Download</button></a>
                                    <?php
                                    }
                                    ?>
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
                                    <input type="text" name="dp_nama_s3" class="form-control" value="<?php echo $data_pendidikan['dp_nama_s3'];?>" readonly>
                                  </div>
                                </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Jurusan 

                                </label>
                                <div class="col-md-4">
                                  <input type="text" name="dp_jurusan_s3" class="form-control" value="<?php echo $data_pendidikan['dp_jurusan_s3'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tahun Pendidikan

                                </label>
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_s3_mulai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_s3_mulai'];?>" readonly>
                                </div>
                                 &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_s3_selesai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_s3_selesai'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Keterangan 

                                </label>
                                <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_s3" onclick="return false;" value="Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_s3'] =='Lulus')?'checked':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_s3" onclick="return false;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_s3'] =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;  
                                <label class="col-md-2 control-label">Nilai IPK

                                </label>
                                <div class="col-md-1">
                                  <input type="text" name="dp_ipk_s3" class="form-control" value="<?php echo $data_pendidikan['dp_ipk_s3'];?>">
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nomor Ijazah

                               </label>
                               <div class="col-md-2">
                                <input type="text" name="dp_no_ijazah_s3" minlength="15" maxlength="15" onkeypress="return Angka(event)"  class="form-control" value="<?php echo $data_pendidikan['dp_no_ijazah_s3'];?>" readonly>
                              </div>
                              <div class="col-md-3">
                                 <?php
                                      if ($data_pendidikan->dp_foto_ijazah_s3 != null){
                                        ?>
                                      <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadijazah_strata3/'.$data_pendidikan['dp_id']) ?>"><i class="fa fa-download"></i> Download</button></a>
                                    <?php
                                    }
                                    ?>
                              </div>
                              </div>
                              </div>     
                              </div>
                              </table>
                              </br>
                              </br>
                              <div class="form-actions">
                                <div class="row">
                                  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                  <div class="col-md-offset-1 col-md-3">
                                  <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                              <i class="fa fa-pencil-square-o"></i>
                                Edit 
                              </button>
                                  </div>
                                </div>
                              </div> 
                              </table>
                              </div>
                              </div>
                              </div>
                              </div>
                              </br>
                              
                                    
                    

                              <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                  <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                      <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Edit data Pendidikan</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                          <span aria-hidden="true">&times;</span>
                                        </button>
                                      </div>
                                      <div class="modal-body">
                                     
                                    <div class="panel panel-default shadow">
                                  <a data-toggle="collapse" href="#datapendidikan">
                                    <div class="panel-heading">
                                      
                                    </div>
                                  </a>
                                  <div id="datapendidikan" class="panel-collapse collapse">
                                    <div class="panel-body">
                                      <div class="table-responsive">
                                        <table class="table table-bordered table-striped shadow pendidikan" >
                                          
                                          <div class="caption">
                                            &emsp;&emsp;&emsp; 
                                            <b><u>SEKOLAH DASAR</b></u>
                                          </div>

                                          <div class="form-row">
                                           &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;
                                           <div class="col-md-4">
                                            <input type="hidden" name="dp_id" readonly="readonly" value="<?php echo $data_pendidikan['dp_id'];?>">
                                            <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_pendidikan" readonly="readonly" value="<?php echo $data_pendidikan['di_no_ktp'];?>">
                                          </div>
                                        </div>

                                        <div class="form-row">
                                         &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;
                                         <div class="col-md-4">
                                          <input type="hidden" name="di_nama_lengkap" id="nama_lengkap_pendidikan" readonly="readonly" value="<?php echo $data_pendidikan['di_nama_lengkap'];?>" readonly>
                                        </div>
                                      </div>

                                      <div class="form-row">
                                        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                        <label class="col-md-2 control-label">Status Sekolah 

                                        </label>
                                        <div class="col-md-4">
                                          <input type="radio" onclick="return true;" name="dp_status_sd" value="Normal" 
                                          <?php echo ($data_pendidikan['dp_status_sd'] =='Normal') ?>> Normal
                                          <input type="radio" onclick="return true;" name="dp_status_sd" value="Paket"  
                                          <?php echo ($data_pendidikan['dp_status_sd'] =='Paket')?>> Paket
                                        </div>
                                      </div>
                                    </br>

                                    <div class="form-row">
                                      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                      <label class="col-md-2 control-label">Nama Sekolah

                                      </label>
                                      <div class="col-md-4">
                                        <input type="text" name="dp_nama_sd" class="form-control" 
                                        value="<?php echo $data_pendidikan['dp_nama_sd'];?>" >
                                      </div>
                                    </div>
                                  </br>

                                  <div class="form-row">
                                    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                    <label class="col-md-2 control-label">Tahun Pendidikan

                                    </label>
                                    <div class="col-md-3">
                                      <input type="number" min="0" name="dp_tahun_sd_mulai" class="form-control" 
                                      value="<?php echo $data_pendidikan['dp_tahun_sd_mulai'];?>" >
                                    </div>
                                    &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-3">
                                  <input type="number" min="0" name="dp_tahun_sd_selesai" class="form-control" 
                                  value="<?php echo $data_pendidikan['dp_tahun_sd_selesai'];?>" >
                                </div>
                                  </div>
                                </br>

                                <div class="form-row">
                                 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                 <label class="col-md-2 control-label">Keterangan 

                                 </label>
                                 <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_sd" onclick="return true;" value="Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_sd'] =='Lulus')?'':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_sd" onclick="return true;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_sd'] =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nilai Akhir Rata-Rata

                               </label>
                               <div class="col-md-3">
                                <input type="text" name="dp_nilai_sd" class="form-control" value="<?php echo $data_pendidikan['dp_nilai_sd'];?>" >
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
                                <input type="radio" name="dp_status_smp" onclick="return true;" value="Normal" 
                                <?php echo ($data_pendidikan['dp_status_smp'] =='Normal')?'checked':'' ?>> Normal
                                <input type="radio" name="dp_status_smp" onclick="return true;" value="Paket" 
                                <?php echo ($data_pendidikan['dp_status_smp'] =='Paket')?'checked':'' ?>> Paket
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nama Sekolah

                                </label>
                                <div class="col-md-4">
                                  <input type="text" name="dp_nama_smp" class="form-control" value="<?php echo $data_pendidikan['dp_nama_smp'];?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tahun Pendidikan

                                </label>
                                <div class="col-md-3">
                                  <input type="number" min="0" name="dp_tahun_smp_mulai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_smp_mulai'];?>" >
                                </div>
                                &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-3">
                                  <input type="number" min="0" name="dp_tahun_smp_selesai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_smp_selesai'];?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Keterangan 

                                </label>
                                <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_smp" onclick="return true;" value="Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_smp'] =='Lulus')?'checked':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_smp" onclick="return true;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_smp'] =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-3 control-label">Nilai Akhir Rata-Rata

                                </label>
                                <div class="col-md-3">
                                  <input type="text" name="dp_nilai_smp" class="form-control" value="<?php echo $data_pendidikan['dp_nilai_smp'];?>" >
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
                                  <input type="radio" name="dp_status_sma" onclick="return true;" value="Normal" 
                                  <?php echo ($data_pendidikan['dp_status_sma'] =='Normal')?'checked':'' ?>> Normal
                                  <input type="radio" name="dp_status_sma" onclick="return true;" value="Paket" 
                                  <?php echo ($data_pendidikan['dp_status_sma'] =='Paket')?'checked':'' ?>> Paket
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nama Sekolah

                                </label>
                                <div class="col-md-4">
                                  <input type="text" name="dp_nama_sma" class="form-control" value="<?php echo $data_pendidikan['dp_nama_sma'];?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Penjurusan / Bidang Keahlian

                                </label>
                                <div class="col-md-2">
                                  <input type="text" name="dp_penjurusan_sma" class="form-control" value="<?php echo $data_pendidikan['dp_penjurusan_sma'];?>" >
                                </div>
                              </div>
                            </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tahun Pendidikan

                                </label>
                                <div class="col-md-3">
                                  <input type="number" min="0" name="dp_tahun_sma_mulai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_sma_mulai'];?>" >
                                </div>
                                 &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-3">
                                  <input type="number" min="0" name="dp_tahun_sma_selesai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_sma_selesai'];?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Keterangan 

                                </label>
                                <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_sma" onclick="return true;" value="Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_sma'] =='Lulus')?'checked':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_sma" onclick="return true;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_sma'] =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nilai Akhir Rata-Rata

                                </label>
                                <div class="col-md-3">
                                  <input type="text" name="dp_nilai_sma" class="form-control" value="<?php echo $data_pendidikan['dp_nilai_sma'];?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nomor Ijazah

                               </label>
                               <div class="col-md-2">
                                <input type="text" name="dp_no_ijazah_sma" minlength="15" maxlength="15" onkeypress="return Angka(event)"  class="form-control" value="<?php echo $data_pendidikan['dp_no_ijazah_sma'];?>" >
                              </div>
                              <div class="col-md-3">
                                 <?php
                                  if ($data_pendidikan['dp_foto_ijazah_sma'] != null){
                                    ?>
                                      <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadijazah_sma/'.$data_pendidikan['dp_id']) ?>"><i class="fa fa-download"></i> Download</button></a>
                                    <?php
                                  }
                                  ?>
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
                                    <input type="text" name="dp_nama_st" class="form-control" value="<?php echo $data_pendidikan['dp_nama_st'];?>" >
                                  </div>
                                </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Jurusan 

                                </label>
                                <div class="col-md-3">
                                  <input type="text" name="dp_jurusan_st" class="form-control" value="<?php echo $data_pendidikan['dp_jurusan_st'];?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tahun Pendidikan

                                </label>
                                <div class="col-md-3">
                                  <input type="number" min="0" name="dp_tahun_st_mulai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_st_mulai'];?>" >
                                </div>
                                 &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-3">
                                  <input type="number" min="0" name="dp_tahun_st_selesai" class="form-control" value="<?php echo $data_pendidikan->dp_tahun_st_selesai?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Keterangan 

                                </label>
                                <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_st" onclick="return true;" value="Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_st'] =='Lulus')?'checked':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_st" onclick="return true;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_st'] =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nilai IPK

                                </label>
                                <div class="col-md-3">
                                  <input type="text" name="dp_ipk_st" class="form-control" value="<?php echo $data_pendidikan['dp_ipk_st'];?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tingkat Diploma

                                </label>
                                <div class="col-md-3">
                                  <select name="dp_tingkat_st" class="form-control">
                                    <option value="">--- Pilih ---</option>
                                    <option <?php if($data_pendidikan['dp_tingkat_st'] == 'D1'){ echo 'selected'; }; ?>>D1</option>
                                    <option <?php if($data_pendidikan['dp_tingkat_st'] == 'D2'){ echo 'selected'; }; ?>>D2</option>
                                    <option <?php if($data_pendidikan['dp_tingkat_st'] == 'D3'){ echo 'selected'; }; ?>>D3</option>
                                    <option <?php if($data_pendidikan['dp_tingkat_st'] == 'D4'){ echo 'selected'; }; ?>>D4</option>
                                  </select>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nomor Ijazah

                               </label>
                               <div class="col-md-2">
                                <input type="text" name="dp_no_ijazah_st" minlength="15" maxlength="15" onkeypress="return Angka(event)"  class="form-control" value="<?php echo $data_pendidikan['dp_no_ijazah_st'];?>" >
                              </div>
                              <div class="col-md-3">
                                <?php
                                      if ($data_pendidikan['dp_foto_ijazah_st'] != null){
                                        ?>
                                      <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadijazah_diploma/'.$data_pendidikan['dp_id']) ?>"><i class="fa fa-download"></i> Download</button></a>
                                    <?php
                                    }
                                    ?>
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
                                  <input type="text" name="dp_nama_s1" class="form-control" value="<?php echo $data_pendidikan['dp_nama_s1'];?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Jurusan 

                                </label>
                                <div class="col-md-4">
                                  <input type="text" name="dp_jurusan_s1" class="form-control" value="<?php echo $data_pendidikan->dp_jurusan_s1?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tahun Pendidikan

                                </label>
                                <div class="col-md-3">
                                  <input type="number" min="0" name="dp_tahun_s1_mulai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_s1_mulai'];?>" >
                                </div>
                                 &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-3">
                                  <input type="number" min="0" name="dp_tahun_s1_selesai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_s1_selesai'];?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Keterangan 

                                </label>
                                <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_s1" onclick="return true;" value="Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_s1'] =='Lulus')?'checked':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_s1" onclick="return true;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_s1'] =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nilai IPK

                                </label>
                                <div class="col-md-1">
                                  <input type="text" name="dp_ipk_s1" class="form-control" value="<?php echo $data_pendidikan['dp_ipk_s1'];?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nomor Ijazah

                               </label>
                               <div class="col-md-2">
                                <input type="text" name="dp_no_ijazah_s1" minlength="15" maxlength="15" onkeypress="return Angka(event)"  class="form-control" value="<?php echo $data_pendidikan['dp_no_ijazah_s1'];?>" >
                              </div>
                              <div class="col-md-3">
                                  <?php
                                      if ($data_pendidikan['dp_foto_ijazah_s1'] != null){
                                        ?>
                                      <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadijazah_strata1/'.$data_pendidikan['dp_id']) ?>"><i class="fa fa-download"></i> Download</button></a>
                                    <?php
                                    }
                                    ?>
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
                                    <input type="text" name="dp_nama_s2" class="form-control" value="<?php echo $data_pendidikan['dp_nama_s2'];?>" >
                                  </div>
                                </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Jurusan 

                                </label>
                                <div class="col-md-4">
                                  <input type="text" name="dp_jurusan_s2" class="form-control" value="<?php echo $data_pendidikan['dp_jurusan_s2'];?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tahun Pendidikan

                                </label>
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_s2_mulai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_s2_mulai'];?>" >
                                </div>
                                 &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_s2_selesai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_s2_selesai'];?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Keterangan 

                                </label>
                                <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_s2" onclick="return true;" value="Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_s2'] =='Lulus')?'checked':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_s2" onclick="return true;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_s2'] =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nilai IPK

                                </label>
                                <div class="col-md-1">
                                  <input type="text" name="dp_ipk_s2" class="form-control" value="<?php echo $data_pendidikan['dp_ipk_s2']?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nomor Ijazah

                               </label>
                               <div class="col-md-2">
                                <input type="text" name="dp_no_ijazah_s2" minlength="15" maxlength="15" onkeypress="return Angka(event)"  class="form-control" value="<?php echo $data_pendidikan['dp_no_ijazah_s2'];?>" >
                              </div>
                              <div class="col-md-3">
                                <?php
                                      if ($data_pendidikan->dp_foto_ijazah_s2 != null){
                                    ?>
                                      <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadijazah_strata2/'.$data_pendidikan['dp_id']) ?>"><i class="fa fa-download"></i> Download</button></a>
                                    <?php
                                    }
                                    ?>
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
                                    <input type="text" name="dp_nama_s3" class="form-control" value="<?php echo $data_pendidikan['dp_nama_s3'];?>" >
                                  </div>
                                </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Jurusan 

                                </label>
                                <div class="col-md-4">
                                  <input type="text" name="dp_jurusan_s3" class="form-control" value="<?php echo $data_pendidikan['dp_jurusan_s3'];?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tahun Pendidikan

                                </label>
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_s3_mulai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_s3_mulai'];?>" >
                                </div>
                                 &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_s3_selesai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_s3_selesai'];?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Keterangan 

                                </label>
                                <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_s3" onclick="return true;" value="Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_s3'] =='Lulus')?'checked':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_s3" onclick="return true;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_s3'] =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;  
                                <label class="col-md-2 control-label">Nilai IPK

                                </label>
                                <div class="col-md-1">
                                  <input type="text" name="dp_ipk_s3" class="form-control" value="<?php echo $data_pendidikan['dp_ipk_s3'];?>">
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nomor Ijazah

                               </label>
                               <div class="col-md-2">
                                <input type="text" name="dp_no_ijazah_s3" minlength="15" maxlength="15" onkeypress="return Angka(event)"  class="form-control" value="<?php echo $data_pendidikan['dp_no_ijazah_s3'];?>">
                              </div>
                              <div class="col-md-3">
                                 <?php
                                      if ($data_pendidikan->dp_foto_ijazah_s3 != null){
                                        ?>
                                      <!-- <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadijazah_strata3/'.$data_pendidikan['dp_id']) ?>"><i class="fa fa-download"></i> Download</button></a> -->
                                    <?php
                                    }
                                    ?>
                              </div>
                              </div>
                              </div>     
                              </div>

                                      </div>  
                                      <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary">Save changes</button>
                              </form>
                                      </div>
                                    </div>
                                  </div>
                                </div>





                              <footer>
 	<div class="pull-right">
 		&copy;Copyright 2020 ICT Department - TVIP. All Rights Reserved. <?php echo $this->session->userdata('is_logged_in');?>
 	</div>
 	<div class="clearfix"></div>
 </footer>


        <!-- /footer content -->

        <!-- jQuery -->
        <script src="<?php echo base_url();?>assets/template/assets/vendors/jquery/dist/jquery.min.js"></script>
        <!-- Bootstrap -->
        <script src="<?php echo base_url();?>assets/template/assets/vendors/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
        <!-- FastClick -->
        <script src="<?php echo base_url();?>assets/template/assets/vendors/fastclick/lib/fastclick.js"></script>
        <!-- NProgress -->
        <script src="<?php echo base_url();?>assets/template/assets/vendors/nprogress/nprogress.js"></script>
        <!-- iCheck -->
        <script src="<?php echo base_url();?>assets/template/assets/vendors/iCheck/icheck.min.js"></script>
        <!-- Datatables -->
         <script src="<?php echo base_url();?>assets/vendors/jszip/dist/jszip.min.js"></script>
        <script src="<?php echo base_url();?>assets/vendors/pdfmake/build/pdfmake.min.js"></script>
        <script src="<?php echo base_url();?>assets/vendors/pdfmake/build/vfs_fonts.js"></script>

        <script> 
          var serverClock = jQuery("#jamServer");
          if (serverClock.length > 0) {
            showServerTime(serverClock, serverClock.text());
          }

          function showServerTime(obj, time) {
            var parts   = time.split(":"),
            newTime = new Date();

            newTime.setHours(parseInt(parts[0], 10));
            newTime.setMinutes(parseInt(parts[1], 10));
            newTime.setSeconds(parseInt(parts[2], 10));

            var timeDifference  = new Date().getTime() - newTime.getTime();

            var methods = { 
              displayTime: function () {
                var now = new Date(new Date().getTime() - timeDifference);
                obj.text([
                  methods.leadZeros(now.getHours(), 2),
                  methods.leadZeros(now.getMinutes(), 2),
                  methods.leadZeros(now.getSeconds(), 2)
                  ].join(":"));
                setTimeout(methods.displayTime, 500);
              },

              leadZeros: function (time, width) {
                while (String(time).length < width) {
                  time = "0" + time;
                }
                return time;
              }
            }
            methods.displayTime();
          }</script>

          <!-- Custom Theme Scripts -->
          <script src="<?php echo base_url();?>assets/template/assets/build/js/custom.min.js"></script>




</body>

</html>