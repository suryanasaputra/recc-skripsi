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
<?php                   ini_set('display_errors', 0); ?>
        <div class="container">
        <form role="form" name="form_keluarga" class="form-horizontal form_keluarga" method="post" action="<?php echo site_url('c_kandidat/update_calon_kandidat3') ?>" enctype="multipart/form-data">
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
                                      <div class="table-responsive">
                                        <table class="table table-bordered table-striped shadow keluarga" >
                                          <div class="caption">
                                            &emsp;&emsp;&emsp;
                                            <b><u>DATA SUAMI / ISTRI</b></u>
                                          </div>
                                        </br>

                                        <div class="form-row">
                                         &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;
                                         <div class="col-md-4">
                                        <input type="hidden" name="dk_id" readonly="readonly" value="<?=  $data_keluarga->dk_id?>">
                                        <input type="hidden" name="dkd_id" readonly="readonly" value="<?= $data_keluarga_darurat['dkd_id'];?>">
                                        <input type="hidden" name="dka_id" readonly="readonly" value="<?= $data_keluarga_anak[0]['dka_id']?>">
                                        <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_keluarga" value="<?= $data_keluarga->di_no_ktp;?>">
                                        </div>
                                      </div>

                                      <div class="form-row">
                                        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                        <label class="col-md-2 control-label">Nama Lengkap

                                        </label>
                                        <div class="col-md-4">   
                                        <?php
                                          if ($data_keluarga == '0') { ?>
                                            <input type="text" name="dk_nama_lengkap_keluarga" class="form-control" value="" readonly>
                                        <?php }
                                          else{ ?>
                                             <input type="text" name="dk_nama_lengkap_keluarga" class="form-control" value="<?php echo $data_keluarga->dk_nama_lengkap_keluarga;?>" readonly>
                                        <?php }
                                        ?>        
                                        </div>
                                      </div>
                                    </br>

                                    <div class="form-row">
                                      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                      <label class="col-md-2 control-label">No. KTP

                                      </label>
                                      <div class="col-md-2">
                                      <?php
                                        if ($data_keluarga == '0') { ?>
                                          <input type="text" name="dk_no_ktp_keluarga" class="form-control" value="" readonly>
                                      <?php }
                                        else{ ?>
                                          <input type="text" name="dk_no_ktp_keluarga" onkeypress="return Angka(event)" class="form-control" maxlength="16" minlength="16" value="<?php echo $data_keluarga->dk_no_ktp_keluarga;?>" readonly>
                                      <?php }
                                      ?>
                                      </div>
                                    </div>
                                  </br>

                                  <div class="form-row">
                                   &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                   <label class="col-md-2 control-label">Tanggal Lahir

                                   </label>
                                   <div class="col-md-2">
                                    <?php
                                      if ($data_keluarga == '0') { ?>
                                        <input type="text" name="dk_tanggal_lahir_keluarga" class="form-control" value="" readonly>
                                    <?php }
                                      else{ ?>
                                        <input type="date" name="dk_tanggal_lahir_keluarga" class="form-control" value="<?php echo $data_keluarga->dk_tanggal_lahir_keluarga;?>" readonly>
                                    <?php }
                                    ?>
                                  </div>
                                </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Tempat Lahir

                               </label>
                               <div class="col-md-3">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_tempat_lahir_keluarga" class="form-control" value="" readonly>
                                <?php }
                                  else{ ?>
                                    <input type="text" name="dk_tempat_lahir_keluarga" class="form-control" value="<?php echo $data_keluarga->dk_tempat_lahir_keluarga;?>" readonly>
                                <?php }
                                ?>
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Golongan Darah

                               </label>
                               <div class="col-md-1">

                                <select name="dk_gol_darah_keluarga" class="form-control" disabled="true">
                                  <option value="">-- Pilih --</option>
                                  <option <?php if($data_keluarga->dk_gol_darah_keluarga == 'A'){ echo 'selected'; }; ?>>A</option>
                                  <option <?php if($data_keluarga->dk_gol_darah_keluarga == 'B'){ echo 'selected'; }; ?>>B</option>
                                  <option <?php if($data_keluarga->dk_gol_darah_keluarga == 'AB'){ echo 'selected'; }; ?>>AB</option>
                                  <option <?php if($data_keluarga->dk_gol_darah_keluarga == 'O'){ echo 'selected'; }; ?>>O</option>
                                </select>
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Agama

                               </label>
                               <div class="col-md-2">
                                <select name="dk_agama_keluarga" class="form-control" disabled="true">
                                  <option value="">-- Pilih Agama --</option>
                                  <option <?php if($data_keluarga->dk_agama_keluarga == 'Islam'){ echo 'selected'; }; ?>>Islam</option>
                                  <option <?php if($data_keluarga->dk_agama_keluarga == 'Kristen'){ echo 'selected'; }; ?>>Kristen</option>
                                  <option <?php if($data_keluarga->dk_agama_keluarga == 'Khatolik'){ echo 'selected'; }; ?>>Khatolik</option>
                                  <option <?php if($data_keluarga->dk_agama_keluarga == 'Budha'){ echo 'selected'; }; ?>>Budha</option>
                                  <option <?php if($data_keluarga->dk_agama_keluarga == 'Hindu'){ echo 'selected'; }; ?>>Hindu</option>
                                  <option <?php if($data_keluarga->dk_agama_keluarga == 'Khong Huchu'){ echo 'selected'; }; ?>>Khong Huchu</option>
                                </select>
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Kewarganegaraan 

                               </label>
                               <div class="col-md-3">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="radio" name="dk_kewarganegaraan_keluarga" onclick="return false;" value="WNI"> WNI
                                    <input type="radio" name="dk_kewarganegaraan_keluarga" onclick="return false;" value="WNA"> WNA
                                <?php }
                                  else{ ?>
                                    <input type="radio" name="dk_kewarganegaraan_keluarga" onclick="return false;" value="WNI" <?php echo ($data_keluarga->dk_kewarganegaraan_keluarga =='WNI')?'checked':'' ?>> WNI
                                    <input type="radio" name="dk_kewarganegaraan_keluarga" onclick="return false;" value="WNA" <?php echo ($data_keluarga->dk_kewarganegaraan_keluarga =='WNA')?'checked':'' ?>> WNA
                                <?php }
                                ?>  
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Pendidikan Terakhir

                               </label>
                               <div class="col-md-2">
                                <select name="dk_pendidikan_keluarga" class="form-control" disabled="true">
                                  <option value="">-- Pilih Pendidikan --</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_keluarga == 'SD'){ echo 'selected'; }; ?>>SD</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_keluarga == 'SMP/MTS'){ echo 'selected'; }; ?>>SMP/MTS</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_keluarga == 'SMK/SMA/MA'){ echo 'selected'; }; ?>>SMK/SMA/MA</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_keluarga == 'S1'){ echo 'selected'; }; ?>>S1</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_keluarga == 'S2'){ echo 'selected'; }; ?>>S2</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_keluarga == 'S3'){ echo 'selected'; }; ?>>S3</option>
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
                                  </tr>
                                  <tr>
                                    <?php 
                                    foreach($data_keluarga_anak as $u){ 
                                    ?>
                                    <td>
                                      <?php echo $u['dka_urutan_anak'] ?>
                                    </td>
                                    <td>
                                      <?php echo $u['dka_nama_anak']?>
                                    </td>
                                    <td>
                                      <?php echo $u['dka_no_ktp_anak']?>
                                    </td>
                                    <?php
                                      if ($u['dka_tanggal_lahir_anak']== '0000-00-00') { ?>
                                        <td></td>
                                    <?php }
                                      else{ ?>
                                        <td><?php echo $u['dka_tanggal_lahir_anak']?></td>
                                    <?php }
                                    ?>
                                    <td>
                                     <?php echo $u['dka_tempat_lahir_anak']?>
                                    </td>
                                    <?php if($u['dka_gol_darah_anak'] == 'A')
                                      {?> <td> A </td> <?php }
                                    else if($u['dka_gol_darah_anak'] == 'B')
                                      { ?> <td> B </td> <?php }
                                    else if($u['dka_gol_darah_anak'] == 'AB')
                                      { ?> <td> AB </td> <?php }
                                    else if($u['dka_gol_darah_anak'] == 'O')
                                      { ?> <td> O </td> <?php }  
                                    else { ?> <td></td> <?php } ?>
                                    
                                    <?php if($u['dka_agama_anak'] == 'Islam')
                                      {?> <td> Islam </td> <?php }
                                    else if($u['dka_agama_anak'] == 'Kristen')
                                      { ?> <td> Kristen </td> <?php }
                                    else if($u['dka_agama_anak'] == 'Khatolik')
                                      { ?> <td> Khatolik </td> <?php }
                                    else if($u['dka_agama_anak'] == 'Budha')
                                      { ?> <td> Budha </td> <?php }
                                    else if($u['dka_agama_anak'] == 'Hindu')
                                      { ?> <td> Hindu </td> <?php }
                                    else if($u['dka_agama_anak'] == 'Khong Huchu')
                                      { ?> <td> Khong Huchu </td> <?php }
                                    else { ?> <td></td> <?php } ?>

                                    <?php if($u['dka_pendidikan_anak'] == 'SD')
                                      {?> <td> SD </td> <?php }
                                    else if($u['dka_pendidikan_anak'] == 'SMP/MTS')
                                      { ?> <td> SMP/MTS </td> <?php }
                                    else if($u['dka_pendidikan_anak'] == 'SMK/SMA/MA')
                                      { ?> <td> SMK/SMA/MA </td> <?php }
                                    else if($u['dka_pendidikan_anak'] == 'S1')
                                      { ?> <td> S1 </td> <?php }
                                    else if($u['dka_pendidikan_anak'] == 'S2')
                                      { ?> <td> S2 </td> <?php }
                                    else if($u['dka_pendidikan_anak'] == 'S3')
                                      { ?> <td> S3 </td> <?php }
                                    else { ?> <td></td> <?php } ?>
                                  </tr>
                                  <?php } ?>
                                </table>
                                <hr>

                                <div class="caption">
                                 &emsp;&emsp;&emsp; 
                                 <b><u>SUSUNAN KELUARGA</b></u>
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
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_nama_ayah" class="form-control" value="" readonly>
                                <?php }
                                  else{ ?>
                                     <input type="text" name="dk_nama_ayah" class="form-control" value="<?php echo $data_keluarga->dk_nama_ayah;?>" readonly>
                                <?php }
                                ?>  
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Tanggal Lahir

                               </label>
                               <div class="col-md-2">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_tanggal_lahir_ayah" class="form-control" value="" readonly>
                                <?php }
                                  else{ ?>
                                     <input type="date" name="dk_tanggal_lahir_ayah" class="form-control" value="<?php echo $data_keluarga->dk_tanggal_lahir_ayah;?>" readonly>
                                <?php }
                                ?>   
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Tempat Lahir

                               </label>
                               <div class="col-md-3">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_tempat_lahir_ayah" class="form-control" value="" readonly>
                                <?php }
                                  else{ ?>
                                     <input type="text" name="dk_tempat_lahir_ayah" class="form-control" value="<?php echo $data_keluarga->dk_tempat_lahir_ayah;?>" readonly>
                                <?php }
                                ?>
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Jenis Kelamin 

                               </label>
                               <div class="col-md-4">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="radio" name="dk_jenis_kelamin_ayah" onclick="return false;" value="Laki - Laki"> Laki - Laki
                                    <input type="radio" name="dk_jenis_kelamin_ayah" onclick="return false;" value="Perempuan"> Perempuan
                                <?php }
                                  else{ ?>
                                    <input type="radio" name="dk_jenis_kelamin_ayah" onclick="return false;" value="Laki - Laki" <?php echo ($data_keluarga->dk_jenis_kelamin_ayah =='Laki - Laki')?'checked':'' ?>> Laki - Laki
                                    <input type="radio" name="dk_jenis_kelamin_ayah" onclick="return false;" value="Perempuan" <?php echo ($data_keluarga->dk_jenis_kelamin_ayah =='Perempuan')?'checked':'' ?>> Perempuan
                                <?php }
                                ?>
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Pekerjaan

                               </label>
                               <div class="col-md-3">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_pekerjaan_ayah" class="form-control" value="" readonly>
                                <?php }
                                  else{ ?>
                                     <input type="text" name="dk_pekerjaan_ayah" class="form-control" value="<?php echo $data_keluarga->dk_pekerjaan_ayah;?>" readonly>
                                <?php }
                                ?>
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Pendidikan Terakhir

                               </label>
                               <div class="col-md-2">
                                <select name="dk_pendidikan_ayah" class="form-control" disabled="true">
                                  <option value="">-- Pilih Pendidikan --</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ayah == 'SD'){ echo 'selected'; }; ?>>SD</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ayah == 'SMP/'){ echo 'selected'; }; ?>>SMP/MTS</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ayah == 'SMK/SMA/MA'){ echo 'selected'; }; ?>>SMK/SMA/MA</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ayah == 'S1'){ echo 'selected'; }; ?>>S1</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ayah == 'S2'){ echo 'selected'; }; ?>>S2</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ayah == 'S3'){ echo 'selected'; }; ?>>S3</option>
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
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_nama_ibu" class="form-control" value="" readonly>
                                <?php }
                                  else{ ?>
                                     <input type="text" name="dk_nama_ibu" class="form-control" value="<?php echo $data_keluarga->dk_nama_ibu;?>" readonly>
                                <?php }
                                ?> 
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Tanggal Lahir

                               </label>
                               <div class="col-md-2">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_tanggal_lahir_ibu" class="form-control" value="" readonly>
                                <?php }
                                  else{ ?>
                                     <input type="date" name="dk_tanggal_lahir_ibu" class="form-control" value="<?php echo $data_keluarga->dk_tanggal_lahir_ibu;?>" readonly>
                                <?php }
                                ?>  
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Tempat Lahir

                               </label>
                               <div class="col-md-3">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_tempat_lahir_ibu" class="form-control" value="" readonly>
                                <?php }
                                  else{ ?>
                                     <input type="text" name="dk_tempat_lahir_ibu" class="form-control" value="<?php echo $data_keluarga->dk_tempat_lahir_ibu;?>" readonly>
                                <?php }
                                ?>  
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Jenis Kelamin 

                               </label>
                               <div class="col-md-4">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="radio" name="dk_jenis_kelamin_ibu" onclick="return false;" value="Laki - Laki"> Laki - Laki
                                    <input type="radio" name="dk_jenis_kelamin_ibu" onclick="return false;" value="Perempuan"> Perempuan
                                <?php }
                                  else{ ?>
                                    <input type="radio" name="dk_jenis_kelamin_ibu" onclick="return false;" value="Laki - Laki" <?php echo ($data_keluarga->dk_jenis_kelamin_ibu =='Laki - Laki')?'checked':'' ?>> Laki - Laki
                                    <input type="radio" name="dk_jenis_kelamin_ibu" onclick="return false;" value="Perempuan" <?php echo ($data_keluarga->dk_jenis_kelamin_ibu =='Perempuan')?'checked':'' ?>> Perempuan
                                <?php }
                                ?>
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Pekerjaan

                               </label>
                               <div class="col-md-3">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_pekerjaan_ibu" class="form-control" value="" readonly>
                                <?php }
                                  else{ ?>
                                     <input type="text" name="dk_pekerjaan_ibu" class="form-control" value="<?php echo $data_keluarga->dk_pekerjaan_ibu;?>" readonly>
                                <?php }
                                ?>
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Pendidikan Terakhir

                               </label>
                               <div class="col-md-2">
                                <select name="dk_pendidikan_ibu" class="form-control" disabled="true">
                                  <option value="">-- Pilih Pendidikan --</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ibu == 'SD'){ echo 'selected'; }; ?>>SD</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ibu == 'SMP/MTS'){ echo 'selected'; }; ?>>SMP/MTS</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ibu == 'SMK/SMA/MA'){ echo 'selected'; }; ?>>SMK/SMA/MA</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ibu == 'S1'){ echo 'selected'; }; ?>>S1</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ibu == 'S2'){ echo 'selected'; }; ?>>S2</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ibu == 'S3'){ echo 'selected'; }; ?>>S3</option>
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
                                </tr>
                                <tr>
                                  <?php 
                                    foreach($data_keluarga_saudara as $u){ 
                                    ?>
                                  <td>
                                     <?php echo $u['dks_urutan_saudara'] ?>
                                  </td>
                                  <td>
                                     <?php echo $u['dks_nama_saudara'] ?>
                                  </td>
                                  <td>
                                   <?php echo $u['dks_tanggal_lahir_saudara'] ?>
                                  </td>
                                  <?php 
                                    if($u['dks_jenis_kelamin_saudara'] == 'Laki - Laki')
                                      {?> <td> Laki - Laki </td> <?php }
                                    else { ?> <td> Perempuan </td> <?php } ?>
                                  <td>
                                  <?php echo $u['dks_pekerjaan_saudara'] ?>
                                  </td>
                                  <?php 
                                  if($u['dks_pendidikan_saudara'] == 'SD')
                                    {?> <td> SD </td> <?php }
                                  else if($u['dks_pendidikan_saudara'] == 'SMP/MTS')
                                    { ?> <td> SMP/MTS </td> <?php }
                                  else if($u['dks_pendidikan_saudara'] == 'SMK/SMA/MA')
                                    { ?> <td> SMK/SMA/MA </td> <?php }
                                  else if($u['dks_pendidikan_saudara'] == 'S1')
                                    { ?> <td> S1 </td> <?php }
                                  else if($u['dks_pendidikan_saudara'] == 'S2')
                                    { ?> <td> S2 </td> <?php }
                                  else { ?> <td> S3 </td> <?php } ?>
                                </tr>
                                  <?php
                                  }
                                  ?>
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

                                </label>
                                <div class="col-md-4">
                                  <input type="text" name="dkd_nama_kontak_darurat" class="form-control" value="<?= $data_keluarga_darurat['dkd_nama_kontak_darurat'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">No. Telp / Hp

                                </label>
                                <div class="col-md-4">
                                  <input type="text" name="dkd_nohp_kontak_darurat" onkeypress="return Angka(event)" class="form-control" value="<?= $data_keluarga_darurat['dkd_nohp_kontak_darurat'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label" for="alamat_darurat">Alamat

                                </label>
                                <div class="col-md-5">
                                  <textarea name="dkd_alamat_kontak_darurat" class="form-control" rows="5" readonly ><?php echo $data_keluarga_darurat['dkd_alamat_kontak_darurat'];?></textarea>
                                </div>
                              </div>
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
                              </br>
                              </div>
                              </div>
                              </div>
                              </div>
                              </br>
                              </form>



        </div>
         <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                              <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Edit data Detail</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  <div class="modal-body">
                                  <form method="post" action="edit_keluarga">
                                 
                                  <div class="form-group">
                                        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                        <label class="col-md-2 control-label">Nama Lengkap

                                        </label>
                                        <div class="col-md-4">   
                                        <?php
                                          if ($data_keluarga == '0') { ?>
                                            <input type="text" name="dk_nama_lengkap_keluarga" class="form-control" value="" >
                                        <?php }
                                          else{ ?>
                                             <input type="text" name="dk_nama_lengkap_keluarga" class="form-control" value="<?php echo $data_keluarga['dk_nama_lengkap_keluarga'];?>" >
                                        <?php }
                                        ?>        
                                        </div>
                                      </div>
                                    </br>

                                    <div class="form-group">
                                      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                      <label class="col-md-2 control-label">No. KTP

                                      </label>
                                      <?php
                                        if ($data_keluarga == '0') { ?>
                                          <input type="text" name="dk_no_ktp_keluarga" class="form-control" value="" >
                                      <?php }
                                        else{ ?>
                                          <input type="text" name="dk_no_ktp_keluarga" onkeypress="return Angka(event)" class="form-control" maxlength="16" minlength="16" value="<?php echo $data_keluarga['dk_no_ktp_keluarga'];?>" >
                                      <?php }
                                      ?>
                                    </div>
                                  </br>

                                  <div class="form-group">
                                   <label class="col-md-2 control-label">Tanggal Lahir

                                   </label>
                                    <?php
                                      if ($data_keluarga == '0') { ?>
                                        <input type="text" name="dk_tanggal_lahir_keluarga" class="form-control" value="" readonly>
                                    <?php }
                                      else{ ?>
                                        <input type="date" name="dk_tanggal_lahir_keluarga" class="form-control" value="<?php echo $data_keluarga->dk_tanggal_lahir_keluarga;?>" >
                                    <?php }
                                    ?>
                                </div>
                              </br>

                              <div class="form-group">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Tempat Lahir

                               </label>
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_tempat_lahir_keluarga" class="form-control" value="" >
                                <?php }
                                  else{ ?>
                                    <input type="text" name="dk_tempat_lahir_keluarga" class="form-control" value="<?php echo $data_keluarga->dk_tempat_lahir_keluarga;?>" >
                                <?php }
                                ?>
                              </div>
                              </br>

                              <div class="form-group">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Golongan Darah

                               </label>

                                <select name="dk_gol_darah_keluarga" class="form-control">
                                  <option value="">-- Pilih --</option>
                                  <option <?php if($data_keluarga->dk_gol_darah_keluarga == 'A'){ echo 'selected'; }; ?>>A</option>
                                  <option <?php if($data_keluarga->dk_gol_darah_keluarga == 'B'){ echo 'selected'; }; ?>>B</option>
                                  <option <?php if($data_keluarga->dk_gol_darah_keluarga == 'AB'){ echo 'selected'; }; ?>>AB</option>
                                  <option <?php if($data_keluarga->dk_gol_darah_keluarga == 'O'){ echo 'selected'; }; ?>>O</option>
                                </select>
                              </div>
                              </br>

                              <div class="form-group">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Agama

                               </label>
                                <select name="dk_agama_keluarga" class="form-control" >
                                  <option value="">-- Pilih Agama --</option>
                                  <option <?php if($data_keluarga->dk_agama_keluarga == 'Islam'){ echo 'selected'; }; ?>>Islam</option>
                                  <option <?php if($data_keluarga->dk_agama_keluarga == 'Kristen'){ echo 'selected'; }; ?>>Kristen</option>
                                  <option <?php if($data_keluarga->dk_agama_keluarga == 'Khatolik'){ echo 'selected'; }; ?>>Khatolik</option>
                                  <option <?php if($data_keluarga->dk_agama_keluarga == 'Budha'){ echo 'selected'; }; ?>>Budha</option>
                                  <option <?php if($data_keluarga->dk_agama_keluarga == 'Hindu'){ echo 'selected'; }; ?>>Hindu</option>
                                  <option <?php if($data_keluarga->dk_agama_keluarga == 'Khong Huchu'){ echo 'selected'; }; ?>>Khong Huchu</option>
                                </select>
                              </div>
                              </br>
                            <?php ini_set('display_errors', 0);?>

                              <div class="form-group">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Kewarganegaraan 

                               </label>
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="radio" name="dk_kewarganegaraan_keluarga" onclick="return true;" value="WNI"> WNI
                                    <input type="radio" name="dk_kewarganegaraan_keluarga" onclick="return true;" value="WNA"> WNA
                                <?php }
                                  else{ ?>
                                    <input type="radio" name="dk_kewarganegaraan_keluarga" onclick="return true;" value="WNI" <?php echo ($data_keluarga->dk_kewarganegaraan_keluarga =='WNI')?'checked':'' ?>> WNI
                                    <input type="radio" name="dk_kewarganegaraan_keluarga" onclick="return true;" value="WNA" <?php echo ($data_keluarga->dk_kewarganegaraan_keluarga =='WNA')?'checked':'' ?>> WNA
                                <?php }
                                ?>  
                              </div>
                              </br>

                              <div class="form-group">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Pendidikan Terakhir

                               </label>
                                <select name="dk_pendidikan_keluarga" class="form-control" >
                                  <option value="">-- Pilih Pendidikan --</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_keluarga == 'SD'){ echo 'selected'; }; ?>>SD</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_keluarga == 'SMP/MTS'){ echo 'selected'; }; ?>>SMP/MTS</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_keluarga == 'SMK/SMA/MA'){ echo 'selected'; }; ?>>SMK/SMA/MA</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_keluarga == 'S1'){ echo 'selected'; }; ?>>S1</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_keluarga == 'S2'){ echo 'selected'; }; ?>>S2</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_keluarga == 'S3'){ echo 'selected'; }; ?>>S3</option>
                                </select>
                              </div>
                              <hr>

                              <div class="caption">
                               &emsp;&emsp;&emsp;
                               <b><u>DATA ANAK</b></u>
                              </div>
                              <div class="input-group control-group after-add-more">
                              <div class="table-responsive">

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
                                  </tr>
                                  <tr>
                                    <?php 
                                    foreach($data_keluarga_anak as $u){ 
                                        ?>
                                    <td>
                                      <?php echo $u['dka_urutan_anak'] ?>
                                    </td>
                                    <td>
                                      <?php echo $u['dka_nama_anak']?>
                                    </td>
                                    <td>
                                      <?php echo $u['dka_no_ktp_anak']?>
                                    </td>
                                    <?php
                                      if ($u['dka_tanggal_lahir_anak']== '0000-00-00') { ?>
                                        <td></td>
                                    <?php }
                                      else{ ?>
                                        <td><?php echo $u['dka_tanggal_lahir_anak']?></td>
                                    <?php }
                                    ?>
                                    <td>
                                     <?php echo $u['dka_tempat_lahir_anak']?>
                                    </td>
                                    <?php if($u['dka_gol_darah_anak'] == 'A')
                                      {?> <td> A </td> <?php }
                                      else if($u['dka_gol_darah_anak'] == 'B')
                                      { ?> <td> B </td> <?php }
                                      else if($u['dka_gol_darah_anak'] == 'AB')
                                      { ?> <td> AB </td> <?php }
                                      else if($u['dka_gol_darah_anak'] == 'O')
                                      { ?> <td> O </td> <?php }  
                                      else { ?> <td></td> <?php } ?>
                                    
                                    <?php if($u['dka_agama_anak'] == 'Islam')
                                      {?> <td> Islam </td> <?php }
                                      else if($u['dka_agama_anak'] == 'Kristen')
                                      { ?> <td> Kristen </td> <?php }
                                      else if($u['dka_agama_anak'] == 'Khatolik')
                                      { ?> <td> Khatolik </td> <?php }
                                      else if($u['dka_agama_anak'] == 'Budha')
                                      { ?> <td> Budha </td> <?php }
                                      else if($u['dka_agama_anak'] == 'Hindu')
                                      { ?> <td> Hindu </td> <?php }
                                      else if($u['dka_agama_anak'] == 'Khong Huchu')
                                      { ?> <td> Khong Huchu </td> <?php }
                                      else { ?> <td></td> <?php } ?>

                                    <?php if($u['dka_pendidikan_anak'] == 'SD')
                                      {?> <td> SD </td> <?php }
                                      else if($u['dka_pendidikan_anak'] == 'SMP/MTS')
                                      { ?> <td> SMP/MTS </td> <?php }
                                      else if($u['dka_pendidikan_anak'] == 'SMK/SMA/MA')
                                      { ?> <td> SMK/SMA/MA </td> <?php }
                                      else if($u['dka_pendidikan_anak'] == 'S1')
                                      { ?> <td> S1 </td> <?php }
                                      else if($u['dka_pendidikan_anak'] == 'S2')
                                      { ?> <td> S2 </td> <?php }
                                      else if($u['dka_pendidikan_anak'] == 'S3')
                                      { ?> <td> S3 </td> <?php }
                                      else { ?> <td></td> <?php } ?>
                                  </tr>
                                  <?php } ?>
                                </table>
                                </div>
                                <hr>

                                <div class="caption">
                                 &emsp;&emsp;&emsp; 
                                 <b><u>SUSUNAN KELUARGA</b></u>
                               </div>
                              </br>
                              <ul>
                                <li><b> AYAH </b></li>
                              </ul>

                              <div class="form-group">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nama Ayah Kandung

                               </label>
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_nama_ayah" class="form-control" value="" >
                                <?php }
                                  else{ ?>
                                     <input type="text" name="dk_nama_ayah" class="form-control" value="<?php echo $data_keluarga->dk_nama_ayah;?>" >
                                <?php }
                                ?>  
                              </div>
                              </div>
                              </br>

                              <div class="form-group">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Tanggal Lahir

                               </label>
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_tanggal_lahir_ayah" class="form-control" value="" >
                                <?php }
                                  else{ ?>
                                     <input type="date" name="dk_tanggal_lahir_ayah" class="form-control" value="<?php echo $data_keluarga->dk_tanggal_lahir_ayah;?>" >
                                <?php }
                                ?>   
                              </div>
                              </br>

                              <div class="form-group">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Tempat Lahir

                               </label>
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_tempat_lahir_ayah" class="form-control" value="" >
                                <?php }
                                  else{ ?>
                                     <input type="text" name="dk_tempat_lahir_ayah" class="form-control" value="<?php echo $data_keluarga->dk_tempat_lahir_ayah;?>" >
                                <?php }
                                ?>
                              </div>
                              </br>

                              <div class="form-group">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Jenis Kelamin 

                               </label>
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="radio" name="dk_jenis_kelamin_ayah" onclick="return true;" value="Laki - Laki"> Laki - Laki
                                    <input type="radio" name="dk_jenis_kelamin_ayah" onclick="return true;" value="Perempuan"> Perempuan
                                <?php }
                                  else{ ?>
                                    <input type="radio" name="dk_jenis_kelamin_ayah" onclick="return true;" value="Laki - Laki" <?php echo ($data_keluarga->dk_jenis_kelamin_ayah =='Laki - Laki')?'checked':'' ?>> Laki - Laki
                                    <input type="radio" name="dk_jenis_kelamin_ayah" onclick="return true;" value="Perempuan" <?php echo ($data_keluarga->dk_jenis_kelamin_ayah =='Perempuan')?'checked':'' ?>> Perempuan
                                <?php }
                                ?>
                              </div>
                              </br>

                              <div class="form-group">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Pekerjaan

                               </label>
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_pekerjaan_ayah" class="form-control" value="" >
                                <?php }
                                  else{ ?>
                                     <input type="text" name="dk_pekerjaan_ayah" class="form-control" value="<?php echo $data_keluarga->dk_pekerjaan_ayah;?>" >
                                <?php }
                                ?>
                              </div>
                              </br>

                              <div class="form-group">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Pendidikan Terakhir

                               </label>
                                <select name="dk_pendidikan_ayah" class="form-control" >
                                  <option value="">-- Pilih Pendidikan --</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ayah == 'SD'){ echo 'selected'; }; ?>>SD</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ayah == 'SMP/'){ echo 'selected'; }; ?>>SMP/MTS</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ayah == 'SMK/SMA/MA'){ echo 'selected'; }; ?>>SMK/SMA/MA</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ayah == 'S1'){ echo 'selected'; }; ?>>S1</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ayah == 'S2'){ echo 'selected'; }; ?>>S2</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ayah == 'S3'){ echo 'selected'; }; ?>>S3</option>
                                </select>
                              </div>

                              <ul>
                                <li><b> IBU </b></li>
                              </ul>

                              <div class="form-group">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nama Ibu Kandung

                               </label>
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_nama_ibu" class="form-control" value="" >
                                <?php }
                                  else{ ?>
                                     <input type="text" name="dk_nama_ibu" class="form-control" value="<?php echo $data_keluarga->dk_nama_ibu;?>" >
                                <?php }
                                ?> 
                              </div>
                              </br>

                              <div class="form-group">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Tanggal Lahir

                               </label>
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_tanggal_lahir_ibu" class="form-control" value="" >
                                <?php }
                                  else{ ?>
                                     <input type="date" name="dk_tanggal_lahir_ibu" class="form-control" value="<?php echo $data_keluarga->dk_tanggal_lahir_ibu;?>" >
                                <?php }
                                ?>  
                              </div>
                              </br>

                              <div class="form-group">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Tempat Lahir

                               </label>
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_tempat_lahir_ibu" class="form-control" value="" >
                                <?php }
                                  else{ ?>
                                     <input type="text" name="dk_tempat_lahir_ibu" class="form-control" value="<?php echo $data_keluarga->dk_tempat_lahir_ibu;?>" >
                                <?php }
                                ?>  
                              </div>
                              </br>

                              <div class="form-group">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Jenis Kelamin 

                               </label>
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="radio" name="dk_jenis_kelamin_ibu" onclick="return true;" value="Laki - Laki"> Laki - Laki
                                    <input type="radio" name="dk_jenis_kelamin_ibu" onclick="return true;" value="Perempuan"> Perempuan
                                <?php }
                                  else{ ?>
                                    <input type="radio" name="dk_jenis_kelamin_ibu" onclick="return true;" value="Laki - Laki" <?php echo ($data_keluarga->dk_jenis_kelamin_ibu =='Laki - Laki')?'checked':'' ?>> Laki - Laki
                                    <input type="radio" name="dk_jenis_kelamin_ibu" onclick="return true;" value="Perempuan" <?php echo ($data_keluarga->dk_jenis_kelamin_ibu =='Perempuan')?'checked':'' ?>> Perempuan
                                <?php }
                                ?>
                              </div>
                              </br>

                              <div class="form-group">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Pekerjaan

                               </label>
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_pekerjaan_ibu" class="form-control" value="" >
                                <?php }
                                  else{ ?>
                                     <input type="text" name="dk_pekerjaan_ibu" class="form-control" value="<?php echo $data_keluarga->dk_pekerjaan_ibu;?>" >
                                <?php }
                                ?>
                              </div>
                              </br>

                              <div class="form-group">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Pendidikan Terakhir

                               </label>
                                <select name="dk_pendidikan_ibu" class="form-control" >
                                  <option value="">-- Pilih Pendidikan --</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ibu == 'SD'){ echo 'selected'; }; ?>>SD</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ibu == 'SMP/MTS'){ echo 'selected'; }; ?>>SMP/MTS</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ibu == 'SMK/SMA/MA'){ echo 'selected'; }; ?>>SMK/SMA/MA</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ibu == 'S1'){ echo 'selected'; }; ?>>S1</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ibu == 'S2'){ echo 'selected'; }; ?>>S2</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ibu == 'S3'){ echo 'selected'; }; ?>>S3</option>
                                </select>
                              </div>
                              <hr>

                              <ul>
                                <li><b> SAUDARA </b></li>
                              </ul>
                              <div class="table-responsive">

                              <table class="table table-bordered" id="dynamic_field_saudara">
                                <tr>
                                  <th> Saudara Ke</th>
                                  <th> Nama Lengkap </th>
                                  <th> Tanggal Lahir </th>
                                  <th> Jenis Kelamin </th>
                                  <th> Pekerjaan </th>
                                  <th> Pendidikan Terakhir </th>
                                </tr>
                                <tr>
                                  <?php 
                                    foreach($data_keluarga_saudara as $u){ 
                                    ?>
                                  <td>
                                     <?php echo $u['dks_urutan_saudara'] ?>
                                  </td>
                                  <td>
                                     <?php echo $u['dks_nama_saudara'] ?>
                                  </td>
                                  <td>
                                   <?php echo $u['dks_tanggal_lahir_saudara'] ?>
                                  </td>
                                  <?php 
                                    if($u['dks_jenis_kelamin_saudara'] == 'Laki - Laki')
                                    {?> <td> Laki - Laki </td> <?php }
                                    else { ?> <td> Perempuan </td> <?php } ?>
                                  <td>
                                  <?php echo $u['dks_pekerjaan_saudara'] ?>
                                  </td>
                                  <?php 
                                  if($u['dks_pendidikan_saudara'] == 'SD')
                                  {?> <td> SD </td> <?php }
                                  else if($u['dks_pendidikan_saudara'] == 'SMP/MTS')
                                  { ?> <td> SMP/MTS </td> <?php }
                                  else if($u['dks_pendidikan_saudara'] == 'SMK/SMA/MA')
                                  { ?> <td> SMK/SMA/MA </td> <?php }
                                  else if($u['dks_pendidikan_saudara'] == 'S1')
                                  { ?> <td> S1 </td> <?php }
                                  else if($u['dks_pendidikan_saudara'] == 'S2')
                                  { ?> <td> S2 </td> <?php }
                                  else { ?> <td> S3 </td> <?php } ?>
                                </tr>
                                  <?php
                                  }
                                  ?>
                              </table>
                              </div>
                              <hr>
                              <div class="caption">
                                &emsp;&emsp;&emsp;
                                <b><u>KONTAK DARURAT</b></u>
                              </div>
                              </br>
                              <div class="form-group ">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nama Lengkap

                                </label>
                                  <input type="text" name="dkd_nama_kontak_darurat" class="form-control" value="<?= $data_keluarga_darurat['dkd_nama_kontak_darurat'];?>" >
                              </div>
                              </br>

                              <div class="form-group">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">No. Telp / Hp

                                </label>
                                  <input type="text" name="dkd_nohp_kontak_darurat" onkeypress="return Angka(event)" class="form-control" value="<?= $data_keluarga_darurat['dkd_nohp_kontak_darurat'];?>" >
                                </div>
                              </br>

                              <div class="form-group">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label" for="alamat_darurat">Alamat

                                </label>
                                  <textarea name="dkd_alamat_kontak_darurat" class="form-control" groups="5" ><?php echo $data_keluarga_darurat['dkd_alamat_kontak_darurat'];?></textarea>
                              </div>
                              </br>
                              </br>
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