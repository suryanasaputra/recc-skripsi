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
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>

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
<?php echo $this->session->flashdata('massage');?>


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
 
 
 
 
 
 
 
 
 
  <form role="form" name="form_detail" class="form-horizontal form_detail" method="post" action="<?php echo site_url('c_kandidat/update_calon_kandidat2') ?>" enctype="multipart/form-data">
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
                                    <div class="table-responsive">
                                      <table class="table table-bordered table-striped shadow detail">

                                        <div class="form-row">
                                         &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;
                                         <div class="col-md-4">
                                         <?php
                                          if ($data_detail == '0') { ?>
                                            <input type="hidden" name="dd_id" readonly="readonly" value="">
                                          <?php }
                                          else{ ?>
                                            <input type="hidden" name="dd_id" readonly="readonly" value="<?= $data_detail['dd_id'];?>">
                                          <?php }
                                          ?>
                                          <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_detail"
                                          value="<?php echo $data_detail['di_no_ktp'];?>">
                                        </div>
                                      </div>
                                    </br>

                                    <div class="form-row">
                                     &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                     <label class="col-md-2 control-label">Tanggal Lahir
                                    
                                    </label>
                                    <div class="col-md-2">
                                      <input type="date" readonly name="dd_tanggal_lahir" class="form-control" value="<?php echo $data_detail['dd_tanggal_lahir'];?>">
                                      <input type="hidden" name="dd_id" class="form-control" value="<?php echo $data_detail['dd_id'];?>">
                                      <input type="hidden" name="di_no_ktp" class="form-control" value="<?php echo $data_detail['di_no_ktp'];?>">
                                    </div>
                                  </div>
                                </br>

                                <div class="form-row">
                                 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                 <label class="col-md-2 control-label">Tempat Lahir
                                  
                                </label>
                                <div class="col-md-3">
                                  <input type="text" name="dd_tempat_lahir" class="form-control" 
                                  value="<?php echo $data_detail['dd_tempat_lahir'];?>" readonly>
                                </div>
                              </div>
                            </br>

                            <div class="form-row">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col-md-2 control-label">Jenis Kelamin 
                                             
                            </label>
                            <div class="col-md-4">
                              <input type="radio" name="dd_jenis_kelamin" onclick="return false;" value="Laki - Laki" <?= ($data_detail['dd_jenis_kelamin'] =='Laki - Laki')?'checked':'' ?>> Laki - Laki
                              <input type="radio" name="dd_jenis_kelamin" onclick="return false;" value="Perempuan" <?= ($data_detail['dd_jenis_kelamin'] =='Perempuan')?'checked':'' ?>> Perempuan
                            </div>
                            </div>
                            </br>

                            <div class="form-row">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col-md-2 control-label">Status Pernikahan
                              
                            </label>
                            <div class="col-md-2">
                              <select name="dd_status_pernikahan" class="form-control" disabled="true">
                                <option value="">-- Pilih Status --</option>
                                <option <?php if($data_detail['dd_status_pernikahan'] == 'Belum Menikah'){ echo 'selected'; }; ?>>Belum Menikah</option>
                                <option <?php if($data_detail['dd_status_pernikahan'] == 'Menikah'){ echo 'selected'; }; ?>>Menikah</option>
                                <option <?php if($data_detail['dd_status_pernikahan'] == 'Janda'){ echo 'selected'; }; ?>>Janda</option>
                                <option <?php if($data_detail['dd_status_pernikahan'] == 'Duda'){ echo 'selected'; }; ?>>Duda</option>
                              </select>
                            </div>
                            </div>
                            </br>

                            <div class="form-row">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col-md-2 control-label">Golongan Darah
                              
                            </label>
                            <div class="col-md-1">
                              <select name="dd_gol_darah" class="form-control" disabled="true">
                                <option value="">-- Pilih --</option>
                                <option <?php if($data_detail['dd_gol_darah'] == 'A'){ echo 'selected'; }; ?>>A</option>
                                <option <?php if($data_detail['dd_gol_darah'] == 'B'){ echo 'selected'; }; ?>>B</option>
                                <option <?php if($data_detail['dd_gol_darah'] == 'AB'){ echo 'selected'; }; ?>>AB</option>
                                <option <?php if($data_detail['dd_gol_darah'] == 'O'){ echo 'selected'; }; ?>>O</option>
                              </select>
                            </div>
                            </div>
                            </br>

                            <div class="form-row">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col-md-2 control-label">Agama
                              
                            </label>
                            <div class="col-md-2">
                              <select name="dd_agama" class="form-control" disabled="true">
                                <option value="">-- Pilih Agama --</option>
                                <option <?php if($data_detail['dd_agama'] == 'Islam'){ echo 'selected'; }; ?>>Islam</option>
                                <option <?php if($data_detail['dd_agama'] == 'Kristen'){ echo 'selected'; }; ?>>Kristen</option>
                                <option <?php if($data_detail['dd_agama'] == 'Khatolik'){ echo 'selected'; }; ?>>Khatolik</option>
                                <option <?php if($data_detail['dd_agama'] == 'Budha'){ echo 'selected'; }; ?>>Budha</option>
                                <option <?php if($data_detail['dd_agama'] == 'Hindu'){ echo 'selected'; }; ?>>Hindu</option>
                                <option <?php if($data_detail['dd_agama'] == 'Khong Huchu'){ echo 'selected'; }; ?>>Khong Huchu</option>
                              </select>
                            </div>
                            </div>
                            </br>

                            <div class="form-row">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col-md-2 control-label">Tinggi Badan
                              
                            </label>
                            <div class="col-md-1">
                              <input type="text" name="dd_tinggi_badan" class="form-control" value="<?php echo $data_detail['dd_tinggi_badan'];?>" readonly>
                            </div>
                            </div>
                            </br>

                            <div class="form-row">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col-md-2 control-label">Berat Badan
                              
                            </label>
                            <div class="col-md-1">
                              <input type="text" name="dd_berat_badan" class="form-control" value="<?php echo $data_detail['dd_berat_badan'];?>" readonly>
                            </div>
                            </div>
                            </br>

                            <div class="form-row">
                              &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                              <label class="col-md-2 control-label">Kendaraan 
                                                             
                              </label>
                              <div class="col-md-4">
                                  <input type="radio" name="dd_tempat_tinggal" onclick="return false;" value="Milik Sendiri" <?php echo ($data_detail['dd_tempat_tinggal'] =='Milik Sendiri')?'checked':'' ?>> Milik Sendiri
                                  <input type="radio" name="dd_tempat_tinggal" onclick="return false;" value="Milik Orang Tua" <?php echo ($data_detail['dd_tempat_tinggal'] =='Milik Orang Tua')?'checked':'' ?>> Milik Orang Tua
                                  <input type="radio" name="dd_tempat_tinggal" onclick="return false;" value="Sewa" <?php echo ($data_detail['dd_tempat_tinggal'] =='Sewa')?'checked':'' ?>> Sewa
                                  <input type="radio" name="dd_tempat_tinggal" onclick="return false;" value="Kost" <?php echo ($data_detail['dd_tempat_tinggal'] =='Kost')?'checked':'' ?>> Kost
                              </div>
                            </div>
                            </br>

                            <div class="form-row">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col-md-2 control-label">Kewarganegaraan 
                                              
                            </label>
                            <div class="col-md-4">
                              <input type="radio" name="dd_kewarganegaraan" onclick="return false;" value="WNI" <?php echo ($data_detail['dd_kewarganegaraan'] =='WNI')?'checked':'' ?>> WNI
                              <input type="radio" name="dd_kewarganegaraan" onclick="return false;" value="WNA" <?php echo ($data_detail['dd_kewarganegaraan'] =='WNA')?'checked':'' ?>> WNA
                            </div>
                            </div>
                            </br>

                            <div class="form-row">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col-md-2 control-label">Alamat Sesuai KTP
                              
                            </label>
                            <div class="col-md-5">
                              <textarea name="dd_alamat_ktp" class="form-control" rows="5" readonly><?php echo $data_detail['dd_alamat_ktp'];?></textarea>
                            </div>
                            </div>
                            </br>

                            <div class="form-row">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col-md-2 control-label">No. Telepon / HP
                              
                            </label>
                            <div class="col-md-2">
                              <input type="text" name="dd_no_telp" onkeypress="return Angka(event)" class="form-control" value="<?php echo $data_detail['dd_no_telp'];?>" readonly>
                            </div>
                            </div>
                            </br>

                            <div class="form-row">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col-md-2 control-label">Email
                              
                            </label>
                            <div class="col-md-3">
                              <input type="email" class="form-control" name="dd_email" aria-describedby="emailHelp" value="<?php echo $data_detail['dd_email'];?>" readonly>
                            </div>
                            </div>
                            </br>

                            <div class="form-row">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col-md-2 control-label">Alamat Domisili
                              
                            </label>
                            <div class="col-md-5">
                              <textarea name="dd_alamat_domisili" class="form-control" rows="5" readonly><?php echo $data_detail['dd_alamat_domisili'];?></textarea>
                            </div>
                            </div>
                            </br>
                            </br>
<!-- 
                           <div class="form-actions">
                            <div class="row">
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                              <i class="fa fa-pencil-square-o"></i>
                                Edit 
                              </button>
                              </div>
                            </div> -->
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
                          </br>
                            </table>
                            </div>
                            </div>
                            </div>
                            </div>
                            </br>
                          </form>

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
                                  <form method="post" action="edit_detail">
                                  <div class="form-group">
                                     &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                     <label class="col control-label">Tanggal Lahir
                                    
                                    </label>
                                      <input type="date" name="dd_tanggal_lahir" class="form-control" value="<?php echo $data_detail['dd_tanggal_lahir'];?>">
                                      <input type="hidden" name="di_no_ktp" class="form-control" value="<?php echo $data_detail['di_no_ktp'];?>">

                                    </div>
                                </br>

                                <div class="form-group">
                                 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                 <label class="col control-label">Tempat Lahir
                                  
                                </label>
                                  <input type="text" name="dd_tempat_lahir" class="form-control" 
                                  value="<?php echo $data_detail['dd_tempat_lahir'];?>">
                                </div>
                            </br>

                            <div class="form-group">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col control-label">Jenis Kelamin 
                                             
                            </label>
                              <input type="radio" name="dd_jenis_kelamin" onclick="return false;" value="Laki - Laki" <?= ($data_detail['dd_jenis_kelamin'] =='Laki - Laki')?:'' ?>> Laki - Laki
                              <input type="radio" name="dd_jenis_kelamin" onclick="return false;" value="Perempuan" <?= ($data_detail['dd_jenis_kelamin'] =='Perempuan')?:'' ?>> Perempuan
                            </div>
                            </br>

                            <div class="form-group">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col control-label">Status Pernikahan
                              
                            </label>
                              <select name="dd_status_pernikahan" class="form-control">
                                <option value="">-- Pilih Status --</option>
                                <option <?php if($data_detail['dd_status_pernikahan'] == 'Belum Menikah'){ echo 'selected'; }; ?>>Belum Menikah</option>
                                <option <?php if($data_detail['dd_status_pernikahan'] == 'Menikah'){ echo 'selected'; }; ?>>Menikah</option>
                                <option <?php if($data_detail['dd_status_pernikahan'] == 'Janda'){ echo 'selected'; }; ?>>Janda</option>
                                <option <?php if($data_detail['dd_status_pernikahan'] == 'Duda'){ echo 'selected'; }; ?>>Duda</option>
                              </select>
                            </div>
                            </br>

                            <div class="form-group">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col control-label">Golongan Darah
                              
                            </label>
                              <select name="dd_gol_darah" class="form-control">
                                <option value="">-- Pilih --</option>
                                <option <?php if($data_detail['dd_gol_darah'] == 'A'){ echo 'selected'; }; ?>>A</option>
                                <option <?php if($data_detail['dd_gol_darah'] == 'B'){ echo 'selected'; }; ?>>B</option>
                                <option <?php if($data_detail['dd_gol_darah'] == 'AB'){ echo 'selected'; }; ?>>AB</option>
                                <option <?php if($data_detail['dd_gol_darah'] == 'O'){ echo 'selected'; }; ?>>O</option>
                              </select>
                            </div>
                            </br>

                            <div class="form-group">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col control-label">Agama
                              
                            </label>
                              <select name="dd_agama" class="form-control">
                                <option value="">-- Pilih Agama --</option>
                                <option <?php if($data_detail['dd_agama'] == 'Islam'){ echo 'selected'; }; ?>>Islam</option>
                                <option <?php if($data_detail['dd_agama'] == 'Kristen'){ echo 'selected'; }; ?>>Kristen</option>
                                <option <?php if($data_detail['dd_agama'] == 'Khatolik'){ echo 'selected'; }; ?>>Khatolik</option>
                                <option <?php if($data_detail['dd_agama'] == 'Budha'){ echo 'selected'; }; ?>>Budha</option>
                                <option <?php if($data_detail['dd_agama'] == 'Hindu'){ echo 'selected'; }; ?>>Hindu</option>
                                <option <?php if($data_detail['dd_agama'] == 'Khong Huchu'){ echo 'selected'; }; ?>>Khong Huchu</option>
                              </select>
                            </div>
                            </br>

                            <div class="form-group">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col control-label">Tinggi Badan
                              
                            </label>
                              <input type="text" name="dd_tinggi_badan" class="form-control" value="<?php echo $data_detail['dd_tinggi_badan'];?>">
                            </div>
                            </br>

                            <div class="form-group">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col control-label">Berat Badan
                              
                            </label>
                             <input type="text" name="dd_berat_badan" class="form-control" value="<?php echo $data_detail['dd_berat_badan'];?>">
                           </div>
                            </br>

                            <div class="form-group">
                              &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                              <label class="col control-label">Kendaraan 
                                                             
                              </label>
                                  <input type="radio" name="dd_tempat_tinggal" onclick="return false;" value="Milik Sendiri" <?php echo ($data_detail['dd_tempat_tinggal'] =='Milik Sendiri')?:'' ?>> Milik Sendiri
                                  <input type="radio" name="dd_tempat_tinggal" onclick="return false;" value="Milik Orang Tua" <?php echo ($data_detail['dd_tempat_tinggal'] =='Milik Orang Tua')?:'' ?>> Milik Orang Tua
                                  <input type="radio" name="dd_tempat_tinggal" onclick="return false;" value="Sewa" <?php echo ($data_detail['dd_tempat_tinggal'] =='Sewa')?:'' ?>> Sewa
                                  <input type="radio" name="dd_tempat_tinggal" onclick="return false;" value="Kost" <?php echo ($data_detail['dd_tempat_tinggal'] =='Kost')?:'' ?>> Kost
                            </div>
                            </br>

                            <div class="form-group">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col control-label">Kewarganegaraan 
                                              
                            </label>
                              <input type="radio" name="dd_kewarganegaraan" onclick="return false;" value="WNI" <?php echo ($data_detail['dd_kewarganegaraan'] =='WNI')?'checked':'' ?>> WNI
                              <input type="radio" name="dd_kewarganegaraan" onclick="return false;" value="WNA" <?php echo ($data_detail['dd_kewarganegaraan'] =='WNA')?'checked':'' ?>> WNA
                            </div>
                            </br>

                            <div class="form-group">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col control-label">Alamat Sesuai KTP
                              
                            </label>
                              <textarea name="dd_alamat_ktp" class="form-control" rows="5" ><?php echo $data_detail['dd_alamat_ktp'];?></textarea>
                            </div>
                            </br>

                            <div class="form-group">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col control-label">No. Telepon / HP
                            </label>
                              <input type="text" name="dd_no_telp" onkeypress="return Angka(event)" class="form-control" value="<?php echo $data_detail['dd_no_telp'];?>" >
                            </div>
                            </br>

                            <div class="form-group">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col control-label">Email
                              
                            </label>
                              <input type="email" class="form-control" name="dd_email" aria-describedby="emailHelp" value="<?php echo $data_detail['dd_email'];?>">
                            </div>
                            </br>

                            <div class="form-group">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col control-label">Alamat Domisili
                              
                            </label>
                              <textarea name="dd_alamat_domisili" class="form-control" rows="5" ><?php echo $data_detail['dd_alamat_domisili'];?></textarea>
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