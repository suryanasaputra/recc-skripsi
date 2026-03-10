<!DOCTYPE html>
<html lang="en">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <!-- Meta, title, CSS, favicons, etc. -->
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <title>TVIP | Detail Kandidat</title>

  <link href="<?php echo base_url();?>assets/images/logotvip.png" rel="icon">
  <link href="<?php echo base_url();?>assets/images/logotvip.png" rel="apple-touch-icon">

  <!-- Bootstrap -->
  <link href="<?php echo base_url();?>assets/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="<?php echo base_url();?>assets/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
  <!-- NProgress -->
  <link href="<?php echo base_url();?>assets/vendors/nprogress/nprogress.css" rel="stylesheet">
  <!-- iCheck -->
  <link href="<?php echo base_url();?>assets/vendors/iCheck/skins/flat/green.css" rel="stylesheet">
  <!-- bootstrap-wysiwyg -->
  <link href="<?php echo base_url();?>assets/vendors/google-code-prettify/bin/prettify.min.css" rel="stylesheet">
  <!-- Select2 -->
  <link href="<?php echo base_url();?>assets/vendors/select2/dist/css/select2.min.css" rel="stylesheet">
  <!-- Switchery -->
  <link href="<?php echo base_url();?>assets/vendors/switchery/dist/switchery.min.css" rel="stylesheet">
  <!-- starrr -->
  <link href="<?php echo base_url();?>assets/vendors/starrr/dist/starrr.css" rel="stylesheet">
  <!-- bootstrap-daterangepicker -->
  <link href="<?php echo base_url();?>assets/vendors/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">

  <!-- Custom Theme Style -->
  <link href="<?php echo base_url();?>assets/build/css/custom.min.css" rel="stylesheet">

  <link href="<?php echo base_url();?>assets/css/style.css" rel="stylesheet">

</head>


<body class="nav-md">
<?php ini_set('display_errors', 0); ?>
  <div class="container body">
    <div class="main_container">
      <div class="col-md-3 left_col">
        <div class="left_col scroll-view">
          <div class="navbar nav_title" style="border: 0;">
            <center><a href="<?php echo base_url('c_dashboard/index');?>" class="site_title"> <img src="<?php echo base_url();?>assets/images/tvip.png" style="width: 30%;"> </a></center>
          </div>

          <div class="clearfix"></div>
            <br />
            <!-- sidebar menu -->
            <?php include("v_sidebar.php");?>
          </div>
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
            <a data-toggle="tooltip" data-placement="top" title="Logout" href="<?php echo base_url('c_login/aksi_login');?>">
              <span class="glyphicon glyphicon-off" aria-hidden="true"></span>
            </a>
          </div>
        </div>
        <!--   </div>
        </div> -->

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
        <!-- /top navigation -->

        <!-- page content -->
        <div class="right_col" role="main">
          <div class="">
            <div class="page-title">
              <div class="title_left">
                <h3>DETAIL KANDIDAT</h3>
              </div>
            </div>
            <div class="clearfix"></div>
            <div class="row">
              <div class="col-md-12 col-sm-12 ">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>DATA DETAIL KANDIDAT</h2>
                    <ul class="nav navbar-right panel_toolbox">
                      <a href="<?php echo base_url('c_kandidat/test_cv');?>" class="btn btn-danger" title="BATAL"><i class="fa fa-refresh"></i> BATAL</a>
                      <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                      </li>
                    </ul>

                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                    <br />

<!-- -------- DATA INDUK -------- -->

               
<div class="portlet-body">
                                <form role="form" name="form_induk" class="form-horizontal form_induk" method="post" action="<?php echo site_url('c_kandidat/update_calon_kandidat') ?>" enctype="multipart/form-data">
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
                                          <div class="table-responsive">
                                            <table class="table table-bordered table-striped shadow induk">

                                             

                                          <div class="form-row">
                                            &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                            <label class="col-md-2 control-label">Nama Lengkap

                                            </label>
                                            <div class="col-md-4">
                                              <input type="text" name="di_nama_lengkap" id="di_nama_lengkap" class="form-control" 
                                             value="<?php echo $data_induk->di_nama_lengkap;?>" readonly>
                                            </div>
                                          </div>
                                        </br>

                                        <div class="form-row">
                                          &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                          <label class="col-md-2 control-label">No. KTP

                                          </label>
                                          <div class="col-md-2">
                                            <input type="text" name="di_no_ktp" id="di_no_ktp"  minlength="16" maxlength="16" onkeypress="return Angka(event)"  
                                             class="form-control" value="<?php echo $data_induk->di_no_ktp;?>" readonly>
                                          </div>
                                          <div class="col-md-2">
                                            <?php
                                              if ($data_induk->di_foto_ktp != null){
                                              ?>
                                              <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadktp/'.$data_induk->di_no_ktp) ?>"><i class="fa fa-download"></i> Download</button></a>
                                            <?php
                                            }
                                          ?>
                                          </div>
                                        </div>
                                      </br>

                                      <div class="form-row">
                                          &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                          <label class="col-md-2 control-label">No. KK

                                          </label>
                                          <div class="col-md-2">
                                            <input type="text" name="di_no_ktp" id="di_no_ktp"  minlength="16" maxlength="16" onkeypress="return Angka(event)" class="form-control" value="<?php echo $data_induk->di_no_kk;?>" readonly>
                                          </div>
                                          <div class="col-md-2">
                                            <?php
                                              if ($data_induk->di_foto_kk != null){
                                              ?>
                                              <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadkk/'.$data_induk->di_no_kk) ?>"><i class="fa fa-download"></i> Download</button></a>
                                            <?php
                                            }
                                          ?>
                                          </div>
                                        </div>
                                      </br>

                                      <div class="form-row">
                                        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                        <label class="col-md-2 control-label">No. NPWP

                                        </label>
                                        <div class="col-md-2">
                                          <input type="text" name="di_no_npwp" onkeypress="return Angka(event)" class="form-control" 
                                          value="<?php echo $data_induk->di_no_npwp;?>" readonly>
                                        </div>
                                        <div class="col-md-3">
                                            <?php 
                                              if ($data_induk->di_foto_npwp != null) {
                                              ?>
                                              <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadnpwp/'.$data_induk->di_no_npwp) ?>"><i class="fa fa-download"></i> Download</button></a>
                                            <?php
                                            }
                                         ?>
                                       </div>
                                     </div>
                                   </br>

                                       <div class="form-row">
                                        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                        <label class="col-md-2 control-label">No. BPJS Ketenagakerjaan

                                        </label>
                                        <div class="col-md-2">
                                          <input type="text" name="di_no_bpjstk" onkeypress="return Angka(event)" class="form-control" 
                                          value="<?php echo $data_induk->di_no_bpjstk;?>" readonly>
                                        </div>
                                        <div class="col-md-3">
                                          <?php
                                            if ($data_induk->di_foto_bpjstk != null){
                                            ?>
                                            <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadbpjstk/'.$data_induk->di_no_bpjstk) ?>"><i class="fa fa-download"></i> Download</button></a>
                                          <?php
                                          }
                                        ?>
                                        </div>
                                      </div>
                                    </br>

                                          <div class="form-row">
                                            &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                            <label class="col-md-2 control-label">No. BPJS Kesehatan

                                            </label>
                                            <div class="col-md-2">
                                              <input type="text" name="di_no_bpjskes" onkeypress="return Angka(event)" class="form-control" 
                                              value="<?php echo $data_induk->di_no_bpjskes;?>" readonly>
                                            </div>
                                            <div class="col-md-3">
                                                <?php
                                                  if ($data_induk->di_foto_bpjskes != null) {
                                                  ?>
                                                  <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadbpjskes/'.$data_induk->di_no_bpjskes) ?>"><i class="fa fa-download"></i> Download</button></a>
                                                <?php
                                                }
                                              ?>
                                              <input type="checkbox" data-toggle="collapse" data-target="#bpjs_suami_istri" aria-expanded="false" aria-controls="bpjs_suami_istri"> BPJS Suami / Istri
                                            </div>
                                          </div>


                                          <div class="collapse" id="bpjs_suami_istri">
                                            <div class="form-row">
                                              &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                              <label class="col-md-2 control-label">No. BPJS Kesehatan Suami / Istri
                                              </label>
                                              <div class="col-md-2">
                                                <input type="text" name="di_no_bpjs_suami_istri" class="form-control"  
                                                value="<?php echo $data_induk->di_no_bpjs_suami_istri;?>" readonly>
                                              </div>
                                              <div class="col-md-3">
                                                <?php
                                                  if ($data_induk->di_foto_bpjs_suami_istri){
                                                  ?>
                                                  <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadbpjs_suami_istri/'.$data_induk->di_no_bpjs_suami_istri) ?>"><i class="fa fa-download"></i> Download</button></a>
                                                <?php
                                                }
                                              ?>
                                                <input type="checkbox" data-toggle="collapse" data-target="#bpjs_anak_1" aria-expanded="false" aria-controls="bpjs_anak_1"> BPJS Anak Ke - 1
                                              </div>
                                            </div>
                                          </div>

                                          <div class="collapse" id="bpjs_anak_1">
                                            <div class="form-row">
                                              &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                              <label class="col-md-2 control-label">No. BPJS Kesehatan Anak Ke -1
                                              </label>
                                              <div class="col-md-2">
                                                <input type="text" name="di_no_bpjs_anak_pertama" class="form-control" 
                                                value="<?php echo $data_induk->di_no_bpjs_anak_pertama;?>" readonly>
                                              </div>
                                              <div class="col-md-3">
                                                <?php
                                                  if($data_induk->di_foto_bpjs_anak_pertama != null){
                                                  ?>
                                                  <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadbpjs_anak_pertama/'.$data_induk->di_no_bpjs_anak_pertama) ?>"><i class="fa fa-download"></i> Download</button></a>
                                                <?php
                                                }
                                              ?>
                                                <input type="checkbox" data-toggle="collapse" data-target="#bpjs_anak_2" aria-expanded="false" aria-controls="bpjs_anak_2"> BPJS Anak Ke - 2
                                              </div>
                                            </div>
                                          </div>

                                          <div class="collapse" id="bpjs_anak_2">
                                            <div class="form-row">
                                              &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                              <label class="col-md-2 control-label">No. BPJS Kesehatan Anak Ke -2
                                              </label>
                                              <div class="col-md-2">
                                                <input type="text" name="di_no_bpjs_anak_kedua" class="form-control" 
                                                value="<?php echo $data_induk->di_no_bpjs_anak_kedua;?>" readonly>
                                              </div>
                                              <div class="col-md-3">
                                                <?php
                                                  if ($data_induk->di_foto_bpjs_anak_kedua != null){
                                                  ?>
                                                  <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadbpjs_anak_kedua/'.$data_induk->di_no_bpjs_anak_kedua) ?>"><i class="fa fa-download"></i> Download</button></a>
                                                <?php
                                                }
                                              ?>
                                                <input type="checkbox" data-toggle="collapse" data-target="#bpjs_anak_3" aria-expanded="false" aria-controls="bpjs_anak_3"> BPJS Anak Ke - 3
                                              </div>
                                            </div>
                                          </div>

                                          <div class="collapse" id="bpjs_anak_3">
                                            <div class="form-row">
                                              &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                              <label class="col-md-2 control-label">No. BPJS Kesehatan Anak Ke -3
                                              </label>
                                              <div class="col-md-2">
                                                <input type="text" name="di_no_bpjs_anak_ketiga" class="form-control"
                                                value="<?php echo $data_induk->di_no_bpjs_anak_ketiga;?>" readonly>
                                              </div>
                                              <div class="col-md-3">
                                                <?php
                                                  if ($data_induk->di_foto_bpjs_anak_ketiga != null){
                                                  ?>
                                                  <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadbpjs_anak_ketiga/'.$data_induk->di_no_bpjs_anak_ketiga) ?>"><i class="fa fa-download"></i> Download</button></a>
                                                <?php
                                                }
                                              ?>
                                              </div>
                                            </div>
                                          </div>
                                        </br>

                                        <div class="form-row">
                                          &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                          <label class="col-md-2 control-label">Kendaraan 
                                                             
                                          </label>
                                          <div class="col-md-4">
                                            <input type="radio" name="di_kendaraan" onclick="return false;" value="Milik Sendiri" <?php echo ($data_induk->di_kendaraan =='Milik Sendiri')?'checked':'' ?>> Milik Sendiri
                                            <input type="radio" name="di_kendaraan" onclick="return false;" value="Milik Orang Tua" <?php echo ($data_induk->di_kendaraan=='Milik Orang Tua')?'checked':'' ?>> Milik Orang Tua
                                            <input type="radio" name="di_kendaraan" onclick="return false;" value="Kantor" <?php echo ($data_induk->di_kendaraan=='Kantor')?'checked':'' ?>> Kantor
                                          </div>
                                          </div>
                                          </br>

                                          <div class="form-row">
                                            &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                            <label class="col-md-2 control-label">SIM

                                            </label>
                                            <div class="col-md-5">
                                              <input type="checkbox" name="sim_c" alt="Checkbox" value="laptop" data-toggle="collapse" data-target="#sim_c" aria-expanded="false" aria-controls="sim_c"> SIM C

                                              <input type="checkbox" name="sim_a" alt="Checkbox" value="komputer" data-toggle="collapse" data-target="#sim_a" aria-expanded="false" aria-controls="sim_a"> SIM A

                                              <input type="checkbox" name="sim_b" alt="Checkbox" value="Handphone" data-toggle="collapse" data-target="#sim_b" aria-expanded="false" aria-controls="sim_b"> SIM B

                                              <input type="checkbox" name="sim_b1" alt="Checkbox" value="Mouse" data-toggle="collapse" data-target="#sim_b1" aria-expanded="false" aria-controls="sim_b1"> SIM B1
                                            </div>
                                          </div>

                                          <div class="collapse" id="sim_c">
                                            <div class="form-row">
                                              &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                              <label class="col-md-2 control-label">SIM C
                                              </label>
                                              <div class="col-md-4">
                                                <?php
                                                  if ($data_induk->di_foto_sim_c != null){
                                                  ?>
                                                  <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadsim_c/'.$data_induk->di_id) ?>"><i class="fa fa-download"></i> Download</button></a>
                                                <?php
                                              }
                                            ?>
                                              </div>
                                            </div>
                                          </div>
                                        </div>
                                      </br>
                                      <div class="collapse" id="sim_a">
                                        <div class="form-row">
                                          &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                          <label class="col-md-2 control-label">SIM A
                                          </label>
                                          <div class="col-md-4">
                                            <?php
                                              if ($data_induk->di_foto_sim_a != null){
                                              ?>
                                              <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadsim_a/'.$data_induk->di_id) ?>"><i class="fa fa-download"></i> Download</button></a>
                                            <?php
                                            }
                                          ?>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                  </br>
                                  <div class="collapse" id="sim_b">
                                    <div class="form-row">
                                      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                      <label class="col-md-2 control-label">SIM B
                                      </label>
                                      <div class="col-md-4">
                                        <?php
                                          if ($data_induk->di_foto_sim_b != null){
                                          ?>
                                          <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadsim_b/'.$data_induk->di_id) ?>"><i class="fa fa-download"></i> Download</button></a>
                                        <?php
                                        }
                                      ?>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </br>
                              <div class="collapse" id="sim_b1">
                                <div class="form-row">
                                  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                  <label class="col-md-2 control-label">SIM B1
                                  </label>
                                  <div class="col-md-4">
                                    <?php
                                      if ($data_induk->di_foto_sim_b1 != null){
                                      ?>
                                      <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadsim_b1/'.$data_induk->di_id) ?>"><i class="fa fa-download"></i> Download</button></a>
                                    <?php
                                    }
                                  ?>
                                  </div>
                                </div>
                              </br>
                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">SIM B1 Umum
                                </label>
                                <div class="col-md-4">
                                  <?php
                                    if ($data_induk->di_foto_sim_b1_umum != null){
                                    ?>
                                    <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadsim_b1_umum/'.$data_induk->di_id) ?>"><i class="fa fa-download"></i> Download</button></a>
                                  <?php
                                  }
                                ?>
                                </div>
                              </div>
                            </div>
                          </div>
                         <!--  <div class="form-actions">
                            <div class="row">
                              &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                              <div class="col-md-offset-1 col-md-3">
                                <button type="submit" class="btn btn-info"> <i class="fa fa-pencil-square-o"></i> UBAH</button>
                              </div>
                            </div>
                          </div> -->
                        </table>
                        </div>
                        </div>
                        </div>
                        </div>
                        </br>
                      </form>
                      

<!-- -------- DATA DETAIL -------- -->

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
                                            <input type="hidden" name="dd_id" readonly="readonly" value="<?php echo $data_detail->dd_id?>">
                                          <?php }
                                          ?>
                                          <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_detail"
                                          value="<?php echo $data_detail->di_no_ktp;?>">
                                        </div>
                                      </div>
                                    </br>

                                    <div class="form-row">
                                     &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                     <label class="col-md-2 control-label">Tanggal Lahir
                                    
                                    </label>
                                    <div class="col-md-2">
                                      <input type="date" name="dd_tanggal_lahir" class="form-control" value="<?php echo $data_detail->dd_tanggal_lahir;?>" readonly>
                                    </div>
                                  </div>
                                </br>

                                <div class="form-row">
                                 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                 <label class="col-md-2 control-label">Tempat Lahir
                                  
                                </label>
                                <div class="col-md-3">
                                  <input type="text" name="dd_tempat_lahir" class="form-control" 
                                  value="<?php echo $data_detail->dd_tempat_lahir;?>" readonly>
                                </div>
                              </div>
                            </br>

                            <div class="form-row">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col-md-2 control-label">Jenis Kelamin 
                                             
                            </label>
                            <div class="col-md-4">
                              <input type="radio" name="dd_jenis_kelamin" onclick="return false;" value="Laki - Laki" <?php echo ($data_detail->dd_jenis_kelamin =='Laki - Laki')?'checked':'' ?>> Laki - Laki
                              <input type="radio" name="dd_jenis_kelamin" onclick="return false;" value="Perempuan" <?php echo ($data_detail->dd_jenis_kelamin=='Perempuan')?'checked':'' ?>> Perempuan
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
                                <option <?php if($data_detail->dd_status_pernikahan == 'Belum Menikah'){ echo 'selected'; }; ?>>Belum Menikah</option>
                                <option <?php if($data_detail->dd_status_pernikahan == 'Menikah'){ echo 'selected'; }; ?>>Menikah</option>
                                <option <?php if($data_detail->dd_status_pernikahan == 'Janda'){ echo 'selected'; }; ?>>Janda</option>
                                <option <?php if($data_detail->dd_status_pernikahan == 'Duda'){ echo 'selected'; }; ?>>Duda</option>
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
                                <option <?php if($data_detail->dd_gol_darah == 'A'){ echo 'selected'; }; ?>>A</option>
                                <option <?php if($data_detail->dd_gol_darah == 'B'){ echo 'selected'; }; ?>>B</option>
                                <option <?php if($data_detail->dd_gol_darah == 'AB'){ echo 'selected'; }; ?>>AB</option>
                                <option <?php if($data_detail->dd_gol_darah == 'O'){ echo 'selected'; }; ?>>O</option>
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
                                <option <?php if($data_detail->dd_agama == 'Islam'){ echo 'selected'; }; ?>>Islam</option>
                                <option <?php if($data_detail->dd_agama == 'Kristen'){ echo 'selected'; }; ?>>Kristen</option>
                                <option <?php if($data_detail->dd_agama == 'Khatolik'){ echo 'selected'; }; ?>>Khatolik</option>
                                <option <?php if($data_detail->dd_agama == 'Budha'){ echo 'selected'; }; ?>>Budha</option>
                                <option <?php if($data_detail->dd_agama == 'Hindu'){ echo 'selected'; }; ?>>Hindu</option>
                                <option <?php if($data_detail->dd_agama == 'Khong Huchu'){ echo 'selected'; }; ?>>Khong Huchu</option>
                              </select>
                            </div>
                            </div>
                            </br>

                            <div class="form-row">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col-md-2 control-label">Tinggi Badan
                              
                            </label>
                            <div class="col-md-1">
                              <input type="text" name="dd_tinggi_badan" class="form-control" value="<?php echo $data_detail->dd_tinggi_badan;?>" readonly>
                            </div>
                            </div>
                            </br>

                            <div class="form-row">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col-md-2 control-label">Berat Badan
                              
                            </label>
                            <div class="col-md-1">
                              <input type="text" name="dd_berat_badan" class="form-control" value="<?php echo $data_detail->dd_berat_badan;?>" readonly>
                            </div>
                            </div>
                            </br>

                            <div class="form-row">
                              &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                              <label class="col-md-2 control-label">Kendaraan 
                                                             
                              </label>
                              <div class="col-md-4">
                                  <input type="radio" name="dd_tempat_tinggal" onclick="return false;" value="Milik Sendiri" <?php echo ($data_detail->dd_tempat_tinggal =='Milik Sendiri')?'checked':'' ?>> Milik Sendiri
                                  <input type="radio" name="dd_tempat_tinggal" onclick="return false;" value="Milik Orang Tua" <?php echo ($data_detail->dd_tempat_tinggal=='Milik Orang Tua')?'checked':'' ?>> Milik Orang Tua
                                  <input type="radio" name="dd_tempat_tinggal" onclick="return false;" value="Sewa" <?php echo ($data_detail->dd_tempat_tinggal=='Sewa')?'checked':'' ?>> Sewa
                                  <input type="radio" name="dd_tempat_tinggal" onclick="return false;" value="Kost" <?php echo ($data_detail->dd_tempat_tinggal=='Kost')?'checked':'' ?>> Kost
                              </div>
                            </div>
                            </br>

                            <div class="form-row">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col-md-2 control-label">Kewarganegaraan 
                                              
                            </label>
                            <div class="col-md-4">
                              <input type="radio" name="dd_kewarganegaraan" onclick="return false;" value="WNI" <?php echo ($data_detail->dd_kewarganegaraan =='WNI')?'checked':'' ?>> WNI
                              <input type="radio" name="dd_kewarganegaraan" onclick="return false;" value="WNA" <?php echo ($data_detail->dd_kewarganegaraan =='WNA')?'checked':'' ?>> WNA
                            </div>
                            </div>
                            </br>

                            <div class="form-row">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col-md-2 control-label">Alamat Sesuai KTP
                              
                            </label>
                            <div class="col-md-5">
                              <textarea name="dd_alamat_ktp" class="form-control" rows="5" readonly><?php echo $data_detail->dd_alamat_ktp;?></textarea>
                            </div>
                            </div>
                            </br>

                            <div class="form-row">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col-md-2 control-label">No. Telepon / HP
                              
                            </label>
                            <div class="col-md-2">
                              <input type="text" name="dd_no_telp" onkeypress="return Angka(event)" class="form-control" value="<?php echo $data_detail->dd_no_telp;?>" readonly>
                            </div>
                            </div>
                            </br>

                            <div class="form-row">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col-md-2 control-label">Email
                              
                            </label>
                            <div class="col-md-3">
                              <input type="email" class="form-control" name="dd_email" aria-describedby="emailHelp" value="<?php echo $data_detail->dd_email;?>" readonly>
                            </div>
                            </div>
                            </br>

                            <div class="form-row">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col-md-2 control-label">Alamat Domisili
                              
                            </label>
                            <div class="col-md-5">
                              <textarea name="dd_alamat_domisili" class="form-control" rows="5" readonly><?php echo $data_detail->dd_alamat_domisili;?></textarea>
                            </div>
                            </div>
                            </br>
                            </br>
                           <!--  <div class="form-actions">
                              <div class="row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <div class="col-md-offset-1 col-md-3">
                                  <button type="submit" class="btn btn-info"> <i class="fa fa-pencil-square-o"></i> UBAH</button>
                                </div>
                              </div>
                            </div> -->
                          </br>
                            </table>
                            </div>
                            </div>
                            </div>
                            </div>
                            </br>
                          </form>

<!-- -------- DATA KELUARGA -------- -->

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

                                        <!-- <div class="form-row">
                                         &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;
                                         <div class="col-md-4">
                                        <input type="hidden" name="dk_id" readonly="readonly" value="<?php echo $data_keluarga->dk_id?>">
                                        <input type="hidden" name="dkd_id" readonly="readonly" value="<?php echo $data_keluarga_darurat->dkd_id?>">
                                        <input type="hidden" name="dka_id" readonly="readonly" value="<?php echo $data_keluarga_anak['dka_id']?>">
                                        <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_keluarga" value="<?php echo $data_keluarga->di_no_ktp;?>">
                                        </div>
                                      </div> -->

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
                            </div>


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
                                      <?php echo $u['dka_nama_anak'] ?>
                                    </td>
                                    <td>
                                      <?php echo $u['dka_no_ktp_anak']?>
                                    </td>
                                    <?php
                                      if ($u['dka_tanggal_lahir_anak'] == '0000-00-00') { ?>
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
                              </div>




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
                                  <input type="text" name="dkd_nama_kontak_darurat" class="form-control" value="<?php echo $data_keluarga_darurat->dkd_nama_kontak_darurat;?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">No. Telp / Hp

                                </label>
                                <div class="col-md-4">
                                  <input type="text" name="dkd_nohp_kontak_darurat" onkeypress="return Angka(event)" class="form-control" value="<?php echo $data_keluarga_darurat->dkd_nohp_kontak_darurat;?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label" for="alamat_darurat">Alamat

                                </label>
                                <div class="col-md-5">
                                  <textarea name="dkd_alamat_kontak_darurat" class="form-control" rows="5" readonly ><?php echo $data_keluarga_darurat->dkd_alamat_kontak_darurat;?></textarea>
                                </div>
                              </div>
                              </br>
                              </br>
                             <!--  <div class="form-actions">
                                <div class="row">
                                  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                  <div class="col-md-offset-1 col-md-3">
                                    <button type="submit" class="btn btn-info"> <i class="fa fa-pencil-square-o"></i> UBAH</button>
                                  </div>
                                </div>
                              </div> -->
                              </table>
                              </br>
                              </div>
                              </div>
                              </div>
                              </div>
                              </br>
                              </form>


<!-- -------- DATA PENDIDIKAN -------- -->

                              <form role="form" name="form_pendidikan" class="form-horizontal form_pendidikan" method="post" action="<?php echo site_url('c_kandidat/update_calon_kandidat4') ?>" enctype="multipart/form-data">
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

                                          <div class="caption">
                                            &emsp;&emsp;&emsp; 
                                            <b><u>SEKOLAH DASAR</b></u>
                                          </div>

                                          <div class="form-row">
                                           &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;
                                           <div class="col-md-4">
                                            <input type="hidden" name="dp_id" readonly="readonly" value="<?php echo $data_pendidikan->dp_id?>">
                                            <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_pendidikan" readonly="readonly" value="<?php echo $data_pendidikan->di_no_ktp?>">
                                          </div>
                                        </div>

                                        <div class="form-row">
                                         &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;
                                         <div class="col-md-4">
                                          <input type="hidden" name="di_nama_lengkap" id="nama_lengkap_pendidikan" readonly="readonly" value="<?php echo $data_pendidikan->di_nama_lengkap?>" readonly>
                                        </div>
                                      </div>

                                      <div class="form-row">
                                        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                        <label class="col-md-2 control-label">Status Sekolah 

                                        </label>
                                        <div class="col-md-4">
                                          <input type="radio" onclick="return false;" name="dp_status_sd" value="Normal" 
                                          <?php echo ($data_pendidikan->dp_status_sd =='Normal')?'checked':'' ?>> Normal
                                          <input type="radio" onclick="return false;" name="dp_status_sd" value="Paket"  
                                          <?php echo ($data_pendidikan->dp_status_sd =='Paket')?'checked':'' ?>> Paket
                                        </div>
                                      </div>
                                    </br>

                                    <div class="form-row">
                                      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                      <label class="col-md-2 control-label">Nama Sekolah

                                      </label>
                                      <div class="col-md-4">
                                        <input type="text" name="dp_nama_sd" class="form-control" 
                                        value="<?php echo $data_pendidikan->dp_nama_sd?>" readonly>
                                      </div>
                                    </div>
                                  </br>

                                  <div class="form-row">
                                    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                    <label class="col-md-2 control-label">Tahun Pendidikan

                                    </label>
                                    <div class="col-md-1">
                                      <input type="number" min="0" name="dp_tahun_sd_mulai" class="form-control" 
                                      value="<?php echo $data_pendidikan->dp_tahun_sd_mulai?>" readonly>
                                    </div>
                                    &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_sd_selesai" class="form-control" 
                                  value="<?php echo $data_pendidikan->dp_tahun_sd_selesai?>" readonly>
                                </div>
                                  </div>
                                </br>

                                <div class="form-row">
                                 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                 <label class="col-md-2 control-label">Keterangan 

                                 </label>
                                 <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_sd" onclick="return false;" value="Lulus" 
                                  <?php echo ($data_pendidikan->dp_keterangan_sd =='Lulus')?'checked':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_sd" onclick="return false;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan->dp_keterangan_sd =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nilai Akhir Rata-Rata

                               </label>
                               <div class="col-md-1">
                                <input type="text" name="dp_nilai_sd" class="form-control" value="<?php echo $data_pendidikan->dp_nilai_sd?>" readonly>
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
                                <?php echo ($data_pendidikan->dp_status_smp =='Normal')?'checked':'' ?>> Normal
                                <input type="radio" name="dp_status_smp" onclick="return false;" value="Paket" 
                                <?php echo ($data_pendidikan->dp_status_smp =='Paket')?'checked':'' ?>> Paket
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nama Sekolah

                                </label>
                                <div class="col-md-4">
                                  <input type="text" name="dp_nama_smp" class="form-control" value="<?php echo $data_pendidikan->dp_nama_smp?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tahun Pendidikan

                                </label>
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_smp_mulai" class="form-control" value="<?php echo $data_pendidikan->dp_tahun_smp_mulai?>" readonly>
                                </div>
                                &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_smp_selesai" class="form-control" value="<?php echo $data_pendidikan->dp_tahun_smp_selesai?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Keterangan 

                                </label>
                                <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_smp" onclick="return false;" value="Lulus" 
                                  <?php echo ($data_pendidikan->dp_keterangan_smp =='Lulus')?'checked':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_smp" onclick="return false;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan->dp_keterangan_smp =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nilai Akhir Rata-Rata

                                </label>
                                <div class="col-md-1">
                                  <input type="text" name="dp_nilai_smp" class="form-control" value="<?php echo $data_pendidikan->dp_nilai_smp?>" readonly>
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
                                  <?php echo ($data_pendidikan->dp_status_sma =='Normal')?'checked':'' ?>> Normal
                                  <input type="radio" name="dp_status_sma" onclick="return false;" value="Paket" 
                                  <?php echo ($data_pendidikan->dp_status_sma =='Paket')?'checked':'' ?>> Paket
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nama Sekolah

                                </label>
                                <div class="col-md-4">
                                  <input type="text" name="dp_nama_sma" class="form-control" value="<?php echo $data_pendidikan->dp_nama_sma?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Penjurusan / Bidang Keahlian

                                </label>
                                <div class="col-md-2">
                                  <input type="text" name="dp_penjurusan_sma" class="form-control" value="<?php echo $data_pendidikan->dp_penjurusan_sma?>" readonly>
                                </div>
                              </div>
                            </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tahun Pendidikan

                                </label>
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_sma_mulai" class="form-control" value="<?php echo $data_pendidikan->dp_tahun_sma_mulai?>" readonly>
                                </div>
                                 &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_sma_selesai" class="form-control" value="<?php echo $data_pendidikan->dp_tahun_sma_selesai?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Keterangan 

                                </label>
                                <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_sma" onclick="return false;" value="Lulus" 
                                  <?php echo ($data_pendidikan->dp_keterangan_sma =='Lulus')?'checked':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_sma" onclick="return false;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan->dp_keterangan_sma =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nilai Akhir Rata-Rata

                                </label>
                                <div class="col-md-1">
                                  <input type="text" name="dp_nilai_sma" class="form-control" value="<?php echo $data_pendidikan->dp_nilai_sma?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nomor Ijazah

                               </label>
                               <div class="col-md-2">
                                <input type="text" name="dp_no_ijazah_sma" minlength="15" maxlength="15" onkeypress="return Angka(event)"  class="form-control" value="<?php echo $data_pendidikan->dp_no_ijazah_sma?>" readonly>
                              </div>
                              <div class="col-md-3">
                                 <?php
                                  if ($data_pendidikan->dp_foto_ijazah_sma != null){
                                    ?>
                                      <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadijazah_sma/'.$data_pendidikan->dp_id) ?>"><i class="fa fa-download"></i> Download</button></a>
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
                                    <input type="text" name="dp_nama_st" class="form-control" value="<?php echo $data_pendidikan->dp_nama_st?>" readonly>
                                  </div>
                                </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Jurusan 

                                </label>
                                <div class="col-md-3">
                                  <input type="text" name="dp_jurusan_st" class="form-control" value="<?php echo $data_pendidikan->dp_jurusan_st?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tahun Pendidikan

                                </label>
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_st_mulai" class="form-control" value="<?php echo $data_pendidikan->dp_tahun_st_mulai?>" readonly>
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
                                  <?php echo ($data_pendidikan->dp_keterangan_st =='Lulus')?'checked':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_st" onclick="return false;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan->dp_keterangan_st =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nilai IPK

                                </label>
                                <div class="col-md-1">
                                  <input type="text" name="dp_ipk_st" class="form-control" value="<?php echo $data_pendidikan->dp_ipk_st?>" readonly>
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
                                    <option <?php if($data_pendidikan->dp_tingkat_st == 'D1'){ echo 'selected'; }; ?>>D1</option>
                                    <option <?php if($data_pendidikan->dp_tingkat_st == 'D2'){ echo 'selected'; }; ?>>D2</option>
                                    <option <?php if($data_pendidikan->dp_tingkat_st == 'D3'){ echo 'selected'; }; ?>>D3</option>
                                    <option <?php if($data_pendidikan->dp_tingkat_st == 'D4'){ echo 'selected'; }; ?>>D4</option>
                                  </select>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nomor Ijazah

                               </label>
                               <div class="col-md-2">
                                <input type="text" name="dp_no_ijazah_st" minlength="15" maxlength="15" onkeypress="return Angka(event)"  class="form-control" value="<?php echo $data_pendidikan->dp_no_ijazah_st?>" readonly>
                              </div>
                              <div class="col-md-3">
                                <?php
                                      if ($data_pendidikan->dp_foto_ijazah_st != null){
                                    ?>
                                      <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadijazah_diploma/'.$data_pendidikan->dp_id) ?>"><i class="fa fa-download"></i> Download</button></a>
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
                                  <input type="text" name="dp_nama_s1" class="form-control" value="<?php echo $data_pendidikan->dp_nama_s1?>" readonly>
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
                                  <input type="number" min="0" name="dp_tahun_s1_mulai" class="form-control" value="<?php echo $data_pendidikan->dp_tahun_s1_mulai?>" readonly>
                                </div>
                                 &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_s1_selesai" class="form-control" value="<?php echo $data_pendidikan->dp_tahun_s1_selesai?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Keterangan 

                                </label>
                                <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_s1" onclick="return false;" value="Lulus" 
                                  <?php echo ($data_pendidikan->dp_keterangan_s1 =='Lulus')?'checked':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_s1" onclick="return false;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan->dp_keterangan_s1 =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nilai IPK

                                </label>
                                <div class="col-md-1">
                                  <input type="text" name="dp_ipk_s1" class="form-control" value="<?php echo $data_pendidikan->dp_ipk_s1?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nomor Ijazah

                               </label>
                               <div class="col-md-2">
                                <input type="text" name="dp_no_ijazah_s1" minlength="15" maxlength="15" onkeypress="return Angka(event)"  class="form-control" value="<?php echo $data_pendidikan->dp_no_ijazah_s1?>" readonly>
                              </div>
                              <div class="col-md-3">
                                  <?php
                                      if ($data_pendidikan->dp_foto_ijazah_s1 != null){
                                    ?>
                                      <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadijazah_strata1/'.$data_pendidikan->dp_id) ?>"><i class="fa fa-download"></i> Download</button></a>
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
                                    <input type="text" name="dp_nama_s2" class="form-control" value="<?php echo $data_pendidikan->dp_nama_s2?>" readonly>
                                  </div>
                                </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Jurusan 

                                </label>
                                <div class="col-md-4">
                                  <input type="text" name="dp_jurusan_s2" class="form-control" value="<?php echo $data_pendidikan->dp_jurusan_s2?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tahun Pendidikan

                                </label>
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_s2_mulai" class="form-control" value="<?php echo $data_pendidikan->dp_tahun_s2_mulai?>" readonly>
                                </div>
                                 &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_s2_selesai" class="form-control" value="<?php echo $data_pendidikan->dp_tahun_s2_selesai?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Keterangan 

                                </label>
                                <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_s2" onclick="return false;" value="Lulus" 
                                  <?php echo ($data_pendidikan->dp_keterangan_s2 =='Lulus')?'checked':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_s2" onclick="return false;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan->dp_keterangan_s2 =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nilai IPK

                                </label>
                                <div class="col-md-1">
                                  <input type="text" name="dp_ipk_s2" class="form-control" value="<?php echo $data_pendidikan->dp_ipk_s2?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nomor Ijazah

                               </label>
                               <div class="col-md-2">
                                <input type="text" name="dp_no_ijazah_s2" minlength="15" maxlength="15" onkeypress="return Angka(event)"  class="form-control" value="<?php echo $data_pendidikan->dp_no_ijazah_s2?>" readonly>
                              </div>
                              <div class="col-md-3">
                                <?php
                                      if ($data_pendidikan->dp_foto_ijazah_s2 != null){
                                    ?>
                                      <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadijazah_strata2/'.$data_pendidikan->dp_id) ?>"><i class="fa fa-download"></i> Download</button></a>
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
                                    <input type="text" name="dp_nama_s3" class="form-control" value="<?php echo $data_pendidikan->dp_nama_s3?>" readonly>
                                  </div>
                                </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Jurusan 

                                </label>
                                <div class="col-md-4">
                                  <input type="text" name="dp_jurusan_s3" class="form-control" value="<?php echo $data_pendidikan->dp_jurusan_s3?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tahun Pendidikan

                                </label>
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_s3_mulai" class="form-control" value="<?php echo $data_pendidikan->dp_tahun_s3_mulai?>" readonly>
                                </div>
                                 &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_s3_selesai" class="form-control" value="<?php echo $data_pendidikan->dp_tahun_s3_selesai?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Keterangan 

                                </label>
                                <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_s3" onclick="return false;" value="Lulus" 
                                  <?php echo ($data_pendidikan->dp_keterangan_s3 =='Lulus')?'checked':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_s3" onclick="return false;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan->dp_keterangan_s3 =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;  
                                <label class="col-md-2 control-label">Nilai IPK

                                </label>
                                <div class="col-md-1">
                                  <input type="text" name="dp_ipk_s3" class="form-control" value="<?php echo $data_pendidikan->dp_ipk_s3?>">
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nomor Ijazah

                               </label>
                               <div class="col-md-2">
                                <input type="text" name="dp_no_ijazah_s3" minlength="15" maxlength="15" onkeypress="return Angka(event)"  class="form-control" value="<?php echo $data_pendidikan->dp_no_ijazah_s3?>" readonly>
                              </div>
                              <div class="col-md-3">
                                 <?php
                                      if ($data_pendidikan->dp_foto_ijazah_s3 != null){
                                    ?>
                                      <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadijazah_strata3/'.$data_pendidikan->dp_id) ?>"><i class="fa fa-download"></i> Download</button></a>
                                    <?php
                                    }
                                  ?>
                              </div>
                              </div>
                              </div>     
                              </div>
                              </br>
                              </br>
                            <!--   <div class="form-actions">
                                <div class="row">
                                  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                  <div class="col-md-offset-1 col-md-3">
                                    <button type="submit" class="btn btn-info"> <i class="fa fa-pencil-square-o"></i> UBAH</button>
                                  </div>
                                </div>
                              </div> -->
                              </table>
                              </div>
                              </div>
                              </div>
                              </div>
                              </br>
                              </form>

<!-- -------- DATA PELATIHAN -------- -->
                              <form role="form" name="form_pelatihan" class="form-horizontal form_pelatihan" method="post" action="<?php echo site_url('c_kandidat/update_calon_kandidat5') ?>" enctype="multipart/form-data">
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
                                          <tr>
                                            <th> Nama Institut / Lembaga </th>
                                            <th> Judul Pelatihan </th>
                                            <th> Tahun Pelatihan </th>
                                            <th> Tempat </th>
                                            <th> Keterangan </th> 
                                          </tr>
                                          <tr>
                                            <?php 
                                            foreach($data_pelatihan as $u){ 
                                            ?>
                                            <td>
                                              <?php echo $u['dpl_nama_pelatihan'] ?>
                                            </td>
                                            <td>
                                              <?php echo $u['dpl_judul_pelatihan'] ?>
                                            </td>
                                            <td>
                                              <?php echo $u['dpl_tahun_pelatihan'] ?>
                                            </td>
                                            <td>
                                              <?php echo $u['dpl_tempat_pelatihan'] ?>
                                            </td>
                                            <?php 
                                              if($u['dpl_ket_pelatihan'] == 'Ijazah')
                                                {?> <td> Ijazah </td> <?php }
                                              else if($u['dpl_ket_pelatihan'] == 'Sertifikat')
                                                { ?> <td> Sertifikat </td> <?php }
                                              else { ?> <td></td> <?php } ?>
                                            </tr>
                                              <?php
                                              }
                                              ?>
                                            </table>
                                             <hr>
                                       <!--  <div class="form-actions">
                                          <div class="row">
                                            &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                            <div class="col-md-offset-1 col-md-3">
                                              <button type="submit" class="btn btn-info"> <i class="fa fa-pencil-square-o"></i> UBAH</button>
                                            </div>
                                          </div>
                                        </div> -->
                                      </table>
                                    </br>
                                  </div>
                                </div>
                              </div>
                              </div> 
                              </br>
                              </form>

<!-- -------- DATA BAHASA -------- -->
                              <form role="form" name="form_bahasa" class="form-horizontal form_bahasa" method="post" action="<?php echo site_url('c_kandidat/update_calon_kandidat6') ?>" enctype="multipart/form-data">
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

                                            <!-- <div class="form-row">
                                              &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;
                                              <div class="col-md-4">
                                                <input type="hidden" name="db_id" class="form-control" value="<?php echo $data_bahasa->db_id?>">
                                                <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_bahasa" class="form-control" value="<?php echo $data_bahasa->di_no_ktp?>">
                                              </div>
                                            </div> -->

                                            <tr>
                                              <th> Nama Bahasa </th>
                                              <th> Lisan </th>
                                              <th> Menulis </th>
                                              <th> Membaca </th>
                                            </tr>
                                            <tr>
                                              <?php 
                                              foreach($data_bahasa as $u){ 
                                              ?>
                                              <td>
                                                <?php echo $u['db_nama_bahasa'] ?>
                                              </td>

                                                <?php 
                                                if($u['db_lisan'] == 'Kurang')
                                                  {?> <td> Kurang </td> <?php }
                                                else if($u['db_lisan'] == 'Cukup')
                                                  { ?> <td> Cukup </td> <?php }
                                                else { ?> <td> Baik </td> <?php } ?>

                                                <?php 
                                                if($u['db_menulis'] == 'Kurang')
                                                  {?> <td> Kurang </td> <?php }
                                                else if($u['db_menulis'] == 'Cukup')
                                                  { ?> <td> Cukup </td> <?php }
                                                else { ?> <td> Baik </td> <?php } ?>

                                                <?php 
                                                if($u['db_membaca'] == 'Kurang')
                                                  {?> <td> Kurang </td> <?php }
                                                else if($u['db_membaca'] == 'Cukup')
                                                  { ?> <td> Cukup </td> <?php }
                                                else { ?> <td> Baik </td> <?php } ?>
                                            </tr>
                                            <?php
                                            }
                                            ?>
                                            </table>
                                             <hr>
                                            <!-- <div class="form-actions">
                                              <div class="row">
                                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                                <div class="col-md-offset-1 col-md-3">
                                                  <button type="submit" class="btn btn-info"> <i class="fa fa-pencil-square-o"></i> UBAH</button>
                                                </div>
                                              </div>
                                            </div> -->
                                          </table>
                                        </br>
                                      </div>
                                    </div>
                                  </div>
                                </div> 
                              </br>
                              </form>


<!-- -------- DATA KEAHLIAN -------- --> 

                              <form role="form" name="form_keahlian" class="form-horizontal form_keahlian" method="post" action="<?php echo site_url('c_kandidat/update_calon_kandidat7') ?>" enctype="multipart/form-data">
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
                                              <?php
                                              if ($data_keahlian == '0') { ?>
                                                 <input type="hidden" name="dkn_id" class="form-control" value="">
                                              <?php }
                                              else{ ?>
                                                 <input type="hidden" name="dkn_id" class="form-control" value="<?php echo $data_keahlian->dkn_id?>">
                                              <?php }
                                              ?>
                                              <?php
                                              if ($data_keahlian == '0') { ?>
                                                  <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_keahlian" value="" class="form-control">
                                              <?php }
                                              else{ ?>
                                                  <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_keahlian" value="<?php echo $data_keahlian->di_no_ktp?>" class="form-control">
                                              <?php }
                                              ?>
                                            </div>
                                          </div>

                                          <div class="form-row">
                                            &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                            <label class="col-md-2 control-label">Kelebihan  
                                            </label>
                                            <div class="col-md-6">
                                              <?php
                                              if ($data_keahlian == '0') { ?>
                                                <textarea name="dkn_kelebihan" class="form-control" rows="4" readonly></textarea>
                                              <?php }
                                              else{ ?>
                                                 <textarea name="dkn_kelebihan" class="form-control" rows="4" readonly><?php echo $data_keahlian->dkn_kelebihan?></textarea>
                                              <?php }
                                              ?>
                                            </div>
                                          </div>
                                        </br>

                                          <div class="form-row">
                                            &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                            <label class="col-md-2 control-label">Kekurangan  
                                            </label>
                                            <div class="col-md-6">
                                              <?php
                                              if ($data_keahlian == '0') { ?>
                                                <textarea name="dkn_kekurangan" class="form-control" rows="4" readonly></textarea>
                                              <?php }
                                              else{ ?>
                                                 <textarea name="dkn_kekurangan" class="form-control" rows="4" readonly><?php echo $data_keahlian->dkn_kekurangan?></textarea>
                                              <?php }
                                              ?>
                                            </div>
                                          </div>
                                        </br>
                                      </br>
                                    <!--   <div class="form-actions">
                                        <div class="row">
                                          &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                          <div class="col-md-offset-1 col-md-3">
                                            <button type="submit" class="btn btn-info"> <i class="fa fa-pencil-square-o"></i> UBAH</button>
                                          </div>
                                        </div>
                                      </div> -->
                                    </table>
                                  </div>
                                </div>
                              </div>
                              </div>
                              </br>
                              </form>

<!-- -------- DATA HOBI -------- -->

                              <form role="form" name="form_hobi" class="form-horizontal form_hobi" method="post" action="<?php echo site_url('c_kandidat/update_calon_kandidat8') ?>" enctype="multipart/form-data">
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
                                              <?php
                                              if ($data_hobi == '0') { ?>
                                                <input type="hidden" name="dh_id" class="form-control" value="">
                                              <?php }
                                              else{ ?>
                                               <input type="hidden" name="dh_id" class="form-control" value="<?php echo $data_hobi->dh_id?>">
                                              <?php }
                                              ?>

                                              <?php
                                              if ($data_hobi == '0') { ?>
                                                 <input type="hidden" name="di_no_ktp" class="form-control" value="">
                                              <?php }
                                              else{ ?>
                                                <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_hobi" class="form-control" value="<?php echo $data_hobi->di_no_ktp?>">
                                              <?php }
                                              ?>
                                          </div>
                                        </div>

                                        <table class="table table-bordered table-striped shadow hobi" > 
                                          <div class="form-row">
                                            &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                            <label class="col-md-2 control-label">Hobi 1     
                                            </label>
                                            <div class="col-md-6">
                                                <?php
                                                if ($data_hobi == '0') { ?>
                                                  <input type="text" name="dh_ket_hobi_1" class="form-control" value="" readonly>
                                                <?php }
                                                else{ ?>
                                                  <input type="text" name="dh_ket_hobi_1" class="form-control" value="<?php echo $data_hobi->dh_ket_hobi_1?>" readonly>
                                                <?php }
                                                ?>
                                            </div>
                                          </div>
                                        </br>

                                        <div class="form-row">
                                          &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                          <label class="col-md-2 control-label">Hobi 2
                                          </label>
                                          <div class="col-md-6">
                                                <?php
                                                if ($data_hobi == '0') { ?>
                                                 <input type="text" name="dh_ket_hobi_2" class="form-control" value="" readonly>
                                                <?php }
                                                else{ ?>
                                                 <input type="text" name="dh_ket_hobi_2" class="form-control" value="<?php echo $data_hobi->dh_ket_hobi_2?>" readonly>
                                                <?php }
                                                ?>
                                          </div>
                                        </div>
                                      </br>
                                      <div class="form-row">
                                        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                        <label class="col-md-2 control-label">Hobi 3
                                        </label>
                                        <div class="col-md-6">
                                            <?php
                                            if ($data_hobi == '0') { ?>
                                               <input type="text" name="dh_ket_hobi_3" class="form-control" value="" readonly>
                                            <?php }
                                            else{ ?>
                                              <input type="text" name="dh_ket_hobi_3" class="form-control" value="<?php echo $data_hobi->dh_ket_hobi_3?>" readonly>
                                            <?php }
                                            ?>
                                        </div>
                                      </div>
                                    </br>
                                  </br>
                                <!--   <div class="form-actions">
                                    <div class="row">
                                      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                      <div class="col-md-offset-1 col-md-3">
                                        <button type="submit" class="btn btn-info"> <i class="fa fa-pencil-square-o"></i> UBAH</button>
                                      </div>
                                    </div>
                                  </div> -->
                                </table>
                              </div>
                              </div>
                              </div>
                              </div>
                              </br>
                              </form>

<!-- -------- DATA PENGALAMAN KERJA -------- -->

                            <form role="form" name="form_pengalaman_kerja" class="form-horizontal form_pengalaman_kerja" method="post" action="<?php echo site_url('c_kandidat/update_calon_kandidat9') ?>" enctype="multipart/form-data">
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
                                            <?php
                                            foreach ($data_pengalaman_kerja as $u) {
                                              ?>
                                            <td>  
                                              <?php echo $u['dpk_nama_perusahaan'] ?>
                                            </td>
                                            <td>
                                              <?php echo $u['dpk_jabatan_awal'] ?>
                                            </td>
                                            <td>
                                               <?php echo $u['dpk_tanggal_mulai_awal'] ?>
                                            </td>
                                            <td> 
                                              <?php echo $u['dpk_tanggal_selesai_awal'] ?>
                                            </td>
                                            <td>
                                              <textarea style="width: 300px;" class="form-control" readonly><?php echo $u['dpk_tugas_tanggung_jawab_awal'] ?></textarea>
                                            </td>
                                            <td>
                                              <?php echo $u['dpk_jabatan_akhir'] ?>
                                            </td>
                                            <td>
                                              <?php echo $u['dpk_tanggal_mulai_akhir'] ?>
                                            </td>
                                            <td> 
                                              <?php echo $u['dpk_tanggal_selesai_akhir'] ?>
                                            </td>
                                            <td>
                                              <textarea type="text" style="width: 300px;" class="form-control" readonly><?php echo $u['dpk_tugas_tanggung_jawab_akhir'] ?></textarea>
                                            </td>
                                            <td>
                                              <?php echo $u['dpk_tahun_keluar'] ?>
                                            </td>
                                            <td>
                                              <?php echo $u['dpk_alasan_keluar'] ?>
                                            </td>
                                            <td>
                                              <?php echo $u['dpk_gaji_terakhir'] ?>
                                            </td>
                                            <td>
                                              <?php echo $u['dpk_telp_perusahaan'] ?>
                                            </td>
                                            <td>
                                              <?php echo $u['dpk_nama_atasan'] ?>
                                            </td>
                                            <td>
                                              <?php echo $u['dpk_telp_atasan'] ?>
                                            </td>
                                            <td>
                                              <?php
                                              if ($u['dpk_paklaring'] != null){
                                              ?>
                                              <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadktp/'.$u['dpk_id']) ?>"><i class="fa fa-download"></i> Download</button></a>
                                              <?php
                                              }
                                              ?>
                                            </td>
                                          </tr>
                                           <?php
                                            }
                                            ?>
                                        </tbody>
                                      </table>
                                       <hr>
                                      <!-- <div class="form-actions">
                                        <div class="row">
                                          &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                          <div class="col-md-offset-1 col-md-3">
                                            <button type="submit" class="btn btn-info"> <i class="fa fa-pencil-square-o"></i> UBAH</button>
                                          </div>
                                        </div>
                                      </div> -->
                                    </br>
                                  </div>
                                </div>
                              </div>
                            </div>
                            </br>
                            </form>

<!-- -------- DATA ORGANISASAI -------- -->

                            <form role="form" name="form_organisasi" class="form-horizontal form_organisasi" method="post" action="<?php echo site_url('c_kandidat/update_calon_kandidat10') ?>" enctype="multipart/form-data">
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
                                        <tr>
                                          <th> Nama Organisasi </th>
                                          <th> Jabatan Awal Organisasi </th>
                                          <th> Jabatan Akhir Organisasi </th>
                                          <th> Tahun Bergabung Organisasi </th>
                                          <th> Tahun Keluar Organisasi </th>
                                          <th> Deskripsi </th>
                                        </tr>
                                        <tr>
                                          <?php
                                          foreach ($data_organisasi as $u) {
                                          ?>
                                          <td>
                                            <?php echo $u['do_nama_organisasi'] ?>
                                          </td>
                                          <td>
                                            <?php echo $u['do_jabatan_awal_organisasi'] ?>
                                          </td>
                                          <td>
                                            <?php echo $u['do_jabatan_akhir_organisasi'] ?>
                                          </td>
                                          <td>
                                            <?php echo $u['do_tahun_masuk_organisasi'] ?>
                                          </td>
                                          <td>
                                            <?php echo $u['do_tahun_keluar_organisasi'] ?>
                                          </td>
                                          <td>
                                            <textarea type="text" style="width: 200px;" class="form-control" readonly><?php echo $u['do_tahun_keluar_organisasi'] ?>
                                            </textarea>
                                          </td>
                                        </tr>
                                        <?php
                                        }
                                        ?>
                                      </table>
                                      <hr>
                                      <!-- <div class="form-actions">
                                        <div class="row">
                                          &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                          <div class="col-md-offset-1 col-md-3">
                                            <button type="submit" class="btn btn-info"> <i class="fa fa-pencil-square-o"></i> UBAH</button>
                                          </div>
                                        </div>
                                      </div> -->
                                    </table>
                                  </br>
                                </div>
                              </div>
                            </div>
                            </div>
                            </br>
                            </form>

<!-- -------- DATA MINAT -------- -->

                            <form role="form" name="form_minat" class="form-horizontal form_minat" method="post" action="<?php echo site_url('c_kandidat/update_calon_kandidat11') ?>" enctype="multipart/form-data">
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
                                            <?php
                                            if ($data_minat == '0') { ?>
                                               <input type="hidden" name="dm_id" class="form-control" value="">
                                            <?php }
                                            else{ ?>
                                              <input type="hidden" name="dm_id" class="form-control" value="<?php echo $data_minat->dm_id?>">
                                            <?php }
                                            ?>

                                            <?php
                                            if ($data_minat == '0') { ?>
                                               <input type="hidden" name="di_no_ktp" class="form-control" value="">
                                            <?php }
                                            else{ ?>
                                               <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_minat" class="form-control" value="<?php echo $data_minat->di_no_ktp?>">
                                            <?php }
                                            ?>
                                          </div>
                                        </div>
                                        <div class="form-row">
                                          &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                          <label class="col-md-2 control-label">Minat 1 

                                          </label>
                                          <div class="col-md-6">
                                            <?php
                                            if ($data_minat == '0') { ?>
                                              <select name="dm_minat_1" class="form-control" disabled="true">
                                              <option value="">-- Pilih --</option>
                                            </select>
                                            <?php }
                                            else{ ?>
                                              <select name="dm_minat_1" class="form-control" disabled="true">
                                              <option value="">-- Pilih --</option>
                                              <option <?php if($data_minat->dm_minat_1 == 'Sales & Distribution'){ echo 'selected'; }; ?>>Sales & Distribution</option>
                                              <option <?php if($data_minat->dm_minat_1 == 'Finance & Accounting'){ echo 'selected'; }; ?>>Finance & Accounting</option>
                                              <option <?php if($data_minat->dm_minat_1 == 'Warehouse Operation'){ echo 'selected'; }; ?>>Warehouse Operation</option>
                                              <option <?php if($data_minat->dm_minat_1 == 'Information & Communication Technology'){ echo 'selected'; }; ?>>Information & Communication Technology</option>
                                              <option <?php if($data_minat->dm_minat_1 == 'Human Resource Management'){ echo 'selected'; }; ?>>Human Resource Management</option>
                                              <option <?php if($data_minat->dm_minat_1 == 'General Affair'){ echo 'selected'; }; ?>>General Affair</option>
                                              <option <?php if($data_minat->dm_minat_1 == 'Internal Audit & Quality Management System'){ echo 'selected'; }; ?>>Internal Audit & Quality Management System</option>
                                              <option <?php if($data_minat->dm_minat_1 == 'Supply Chain'){ echo 'selected'; }; ?>>Supply Chain</option>
                                              </select>
                                            <?php }
                                            ?>
                                          </div>
                                        </div>
                                      </br>

                                      <div class="form-row">
                                        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                        <label class="col-md-2 control-label">Minat 2 

                                        </label>
                                        <div class="col-md-6">
                                          <?php
                                            if ($data_minat == '0') { ?>
                                              <select name="dm_minat_2" class="form-control" disabled="true">
                                              <option value="">-- Pilih --</option>
                                            </select>
                                            <?php }
                                            else{ ?>
                                              <select name="dm_minat_2" class="form-control" disabled="true">
                                              <option value="">-- Pilih --</option>
                                              <option <?php if($data_minat->dm_minat_2 == 'Sales & Distribution'){ echo 'selected'; }; ?>>Sales & Distribution</option>
                                              <option <?php if($data_minat->dm_minat_2 == 'Finance & Accounting'){ echo 'selected'; }; ?>>Finance & Accounting</option>
                                              <option <?php if($data_minat->dm_minat_2 == 'Warehouse Operation'){ echo 'selected'; }; ?>>Warehouse Operation</option>
                                              <option <?php if($data_minat->dm_minat_2 == 'Information & Communication Technology'){ echo 'selected'; }; ?>>Information & Communication Technology</option>
                                              <option <?php if($data_minat->dm_minat_2 == 'Human Resource Management'){ echo 'selected'; }; ?>>Human Resource Management</option>
                                              <option <?php if($data_minat->dm_minat_2 == 'General Affair'){ echo 'selected'; }; ?>>General Affair</option>
                                              <option <?php if($data_minat->dm_minat_2 == 'Internal Audit & Quality Management System'){ echo 'selected'; }; ?>>Internal Audit & Quality Management System</option>
                                              <option <?php if($data_minat->dm_minat_2 == 'Supply Chain'){ echo 'selected'; }; ?>>Supply Chain</option>
                                              </select>
                                            <?php }
                                            ?>
                                        </div>
                                      </div>
                                    </br>

                                    <div class="form-row">
                                      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                      <label class="col-md-2 control-label">Minat 3 

                                      </label>
                                      <div class="col-md-6">
                                        <?php
                                            if ($data_minat == '0') { ?>
                                              <select name="dm_minat_3" class="form-control" disabled="true">
                                              <option value="">-- Pilih --</option>
                                            </select>
                                            <?php }
                                            else{ ?>
                                              <select name="dm_minat_3" class="form-control" disabled="true">
                                              <option value="">-- Pilih --</option>
                                              <option <?php if($data_minat->dm_minat_3 == 'Sales & Distribution'){ echo 'selected'; }; ?>>Sales & Distribution</option>
                                              <option <?php if($data_minat->dm_minat_3 == 'Finance & Accounting'){ echo 'selected'; }; ?>>Finance & Accounting</option>
                                              <option <?php if($data_minat->dm_minat_3 == 'Warehouse Operation'){ echo 'selected'; }; ?>>Warehouse Operation</option>
                                              <option <?php if($data_minat->dm_minat_3 == 'Information & Communication Technology'){ echo 'selected'; }; ?>>Information & Communication Technology</option>
                                              <option <?php if($data_minat->dm_minat_3 == 'Human Resource Management'){ echo 'selected'; }; ?>>Human Resource Management</option>
                                              <option <?php if($data_minat->dm_minat_3 == 'General Affair'){ echo 'selected'; }; ?>>General Affair</option>
                                              <option <?php if($data_minat->dm_minat_3 == 'Internal Audit & Quality Management System'){ echo 'selected'; }; ?>>Internal Audit & Quality Management System</option>
                                              <option <?php if($data_minat->dm_minat_3 == 'Supply Chain'){ echo 'selected'; }; ?>>Supply Chain</option>
                                              </select>
                                            <?php }
                                            ?>
                                      </div>
                                    </div>
                                  </br>
                                </br>
                                <!-- <div class="form-actions">
                                  <div class="row">
                                    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                    <div class="col-md-offset-1 col-md-3">
                                      <button type="submit" class="btn btn-info"> <i class="fa fa-pencil-square-o"></i> UBAH</button>
                                    </div>
                                  </div>
                                </div> -->
                              </table>
                              </div>
                              </div>
                              </div>
                              </div>
                              </div>
                              </form>
                          

<form role="form" name="form-keterangan" class="form-horizontal" method="post" action="<?php echo site_url('c_kandidat/update_status_calon_kandidat') ?>" enctype="multipart/form-data" >
<div class="ln_solid"></div>
<!-- <div class="form-row">
  <div class="col-md-6 col-sm-6">
       <input type="hidden" name="id" readonly="readonly" value="<?php echo $lamaran->id?>">
      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        <label class="col-md-4 control-label">
          Status Calon Karyawan
        </label>
        <div class="col-md-4">
          <select  id="di_status_calon_karyawan" name="status" class="form-control" required>
            <option value="2" <?php if($lamaran->status == 2){ echo 'selected'; }; ?>>Menunggu</option>
            <option value="3" <?php if($lamaran->status == 3){ echo 'selected'; }; ?>> Terima </option>
            <option value="1" <?php if($lamaran->status == 1 ){ echo 'selected'; }; ?>> Tolak </option>
          </select>
        </div>
      </div>
       <br>
    </div> -->
    <br>
    <!-- <div class="form-row">
      <div class="col-md-6 col-sm-6">
           <label class="col-md-4 control-label">
              Keterangan
           </label>
           <?php if ($lamaran->status == 2){?>
            <div class="col-md-6">
              <textarea id="di_keterangan_tolak" name="ket" class="form-control" disabled required
              ><?php echo $lamaran->keterangan;?></textarea>
            </div>
           <?php }elseif($lamaran->status == 3){?>}
            <div class="col-md-6">
              <textarea id="di_keterangan_tolak" name="ket" disabled class="form-control" required
              ><?php echo $lamaran->keterangan;?></textarea>
            </div>
           <?php }elseif($lamaran->status == 1 ){?>
            <div class="col-md-6">
              <textarea id="di_keterangan_tolak" name="ket" class="form-control" required
              ><?php echo $lamaran->keterangan;?></textarea>
            </div>
           <?php }?>
      </div>
    </div> -->
    <br>
    <div class="form-row">
    <input type="hidden" name="id" readonly="readonly" value="<?php echo $lamaran?>">
    <input type="hidden" name="noktp" readonly="readonly" value="<?php echo $no_ktp ?>">
    <input type="hidden" name="nilai_validasi_awal" readonly="readonly" value="<?php echo $cv['nilai_validasi']; ?>">
    <input type="hidden" name="nilai_cv_awal" readonly="readonly" value="<?php echo $cv['nilai_cv']; ?>">
    <input type="hidden" name="status_awal" readonly="readonly" value="<?= $cv['status'];?>">

           <label class="col-md-4 control-label">
              Nilai CV
           </label>
    
            <div class="col-md-3">
              <input type="text" value="<?= $cv['nilai_cv'];?>" name="di_nilai_cv_calon_karyawan" class="form-control" onkeypress="return Angka(event)" required>
            </div>
      </div>
   
    <br>
    <div class="form-row">
           <label class="col-md-4 control-label">
              Nilai Validitas
           </label>
              <div class="col-md-3">
                <input type="text" value="<?= $cv['nilai_validasi'];?>" name="di_nilai_validitas_calon_karyawan" class="form-control" onkeypress="return Angka(event)"  required>
              </div>
        </div>
<br>
        <div class="form-row">

           <label class="col-md-4 control-label">
               Keterangan
           </label>
    
            <div class="col-md-3">
              <input type="text" value="" name="keterangan" class="form-control" required>
            </div>
      </div>

    <a href ="#modalubah" data-toggle="modal">
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> SIMPAN </button>
          </a>

      <div class="modal" id="modalubah" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Ubah Data</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <h4></h4>
            </div>
            <div class="modal-footer">
              <form id="formubah" action="" method="post">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tidak</button>
                <button type="submit" class="btn btn-primary">Ubah</button> 
              </form>
            </div>
          </div>
        </div>
      </div>
      </div>
      </div>
      </div>
      </div>
      </div>
      </form>

<!-- /page content -->

<!-- footer content -->
<?php include("v_footer.php");?>
<!-- /footer content -->
</div>
</div>

<!-- jQuery -->
<script src="<?php echo base_url();?>assets/vendors/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap -->
<script src="<?php echo base_url();?>assets/vendors/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<!-- FastClick -->
<script src="<?php echo base_url();?>assets/vendors/fastclick/lib/fastclick.js"></script>
<!-- NProgress -->
<script src="<?php echo base_url();?>assets/vendors/nprogress/nprogress.js"></script>
<!-- bootstrap-progressbar -->
<script src="<?php echo base_url();?>assets/vendors/bootstrap-progressbar/bootstrap-progressbar.min.js"></script>
<!-- iCheck -->
<script src="<?php echo base_url();?>assets/vendors/iCheck/icheck.min.js"></script>
<!-- bootstrap-daterangepicker -->
<script src="<?php echo base_url();?>assets/vendors/moment/min/moment.min.js"></script>
<script src="<?php echo base_url();?>assets/vendors/bootstrap-daterangepicker/daterangepicker.js"></script>
<!-- bootstrap-wysiwyg -->
<script src="<?php echo base_url();?>assets/vendors/bootstrap-wysiwyg/js/bootstrap-wysiwyg.min.js"></script>
<script src="<?php echo base_url();?>assets/vendors/jquery.hotkeys/jquery.hotkeys.js"></script>
<script src="<?php echo base_url();?>assets/vendors/google-code-prettify/src/prettify.js"></script>
<!-- jQuery Tags Input -->
<script src="<?php echo base_url();?>assets/vendors/jquery.tagsinput/src/jquery.tagsinput.js"></script>
<!-- Switchery -->
<script src="<?php echo base_url();?>assets/vendors/switchery/dist/switchery.min.js"></script>
<!-- Select2 -->
<script src="<?php echo base_url();?>assets/vendors/select2/dist/js/select2.full.min.js"></script>
<!-- Parsley -->
<script src="<?php echo base_url();?>assets/vendors/parsleyjs/dist/parsley.min.js"></script>
<!-- Autosize -->
<script src="<?php echo base_url();?>assets/vendors/autosize/dist/autosize.min.js"></script>
<!-- jQuery autocomplete -->
<script src="<?php echo base_url();?>assets/vendors/devbridge-autocomplete/dist/jquery.autocomplete.min.js"></script>
<!-- starrr -->
<script src="<?php echo base_url();?>assets/vendors/starrr/dist/starrr.js"></script>
<!-- Custom Theme Scripts -->
<script src="<?php echo base_url();?>assets/build/js/custom.min.js"></script>

<script src="<?php echo base_url();?>assets/ckeditor/ckeditor.js"></script>

<script type="text/javascript">
  
  // Harus Angka //
  function Angka(evt) {
    var charCode = (evt.which) ? evt.which : event.keyCode
    if (charCode > 31 && (charCode < 48 || charCode > 57))

      return false;
    return true;
  }

</script>

<script type="text/javascript">
  $(document).on('input change','#di_status_calon_karyawan',function(e) {
    if($(this).val()  == 1){
      $('#di_keterangan_tolak').prop('disabled',false);
    } 
    else {
      $('#di_keterangan_tolak').prop('disabled','required',true);
    }
  });
</script>

<script type="text/javascript">
  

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
    $.ajax(option).done(function(msg){
      alert('Data berhasil diubah '+msg);
      $(self).find('input,select,textarea,button').each(function(i,element){
        $(element).prop('disabled',true);
      });
    });
  });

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
    $.ajax(option).done(function(msg){
      alert('Data berhasil diubah '+msg);
      $(self).find('input,select,textarea,button').each(function(i,element){
        $(element).prop('disabled',true);
      });
    });
  });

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
    $.ajax(option).done(function(msg){
      alert('Data berhasil diubah '+msg);
      $(self).find('input,select,textarea,button').each(function(i,element){
        $(element).prop('disabled',true);
      });
    });
  });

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
    $.ajax(option).done(function(msg){
      alert('Data berhasil disimpan '+msg);
      $(self).find('input,select,textarea,button').each(function(i,element){
        $(element).prop('disabled',true);
      });
    });
  });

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
    $.ajax(option).done(function(msg){
      alert('Data berhasil disimpan '+msg);
      $(self).find('input,select,textarea,button').each(function(i,element){
        $(element).prop('disabled',true);
      });
    });
  });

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
    $.ajax(option).done(function(msg){
      alert('Data berhasil disimpan '+msg);
      $(self).find('input,select,textarea,button').each(function(i,element){
        $(element).prop('disabled',true);
      });
    });
  });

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
    $.ajax(option).done(function(msg){
      alert('Data berhasil disimpan '+msg);
      $(self).find('input,select,textarea,button').each(function(i,element){
        $(element).prop('disabled',true);
      });
    });
  });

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
    $.ajax(option).done(function(msg){
      alert('Data berhasil disimpan '+msg);
      $(self).find('input,select,textarea,button').each(function(i,element){
        $(element).prop('disabled',true);
      });
    });
  });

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
    $.ajax(option).done(function(msg){
      alert('Data berhasil disimpan '+msg);
      $(self).find('input,select,textarea,button').each(function(i,element){
        $(element).prop('disabled',true);
      });
    });
  });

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
    $.ajax(option).done(function(msg){
      alert('Data berhasil disimpan '+msg);
      $(self).find('input,select,textarea,button').each(function(i,element){
        $(element).prop('disabled',true);
      });
    });
  });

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
    $.ajax(option).done(function(msg){
      alert('Data berhasil disimpan '+msg);
      $(self).find('input,select,textarea,button').each(function(i,element){
        $(element).prop('disabled',true);
      });
    });
  });

  // Data Anak
  $(document).ready(function(){      
    var postURL = "<?=base_url('c_kandidat/update_calon_kandidat3')?>";
    var i=1;  


    $('#add_anak').click(function(){  
     i++;  
     $('#dynamic_field_anak').append('<tr id="row'+i+'" class="dynamic-added_anak"><td><input type="text" style="width: 50px;"name="dka_urutan_anak[]" class="form-control"><td><input type="text" name="dka_nama_anak[]" class="form-control"><td><input type="text" name="dka_no_ktp_anak[]" class="form-control" onkeypress="return Angka(event)" maxlength="16" minlength ="16"><td><input type="date" name="dka_tanggal_lahir_anak[]" class="form-control"><td><input type="text" name="dka_tempat_lahir_anak[]" class="form-control"><td><select name="dka_gol_darah_anak[]" class="form-control"><option value="">Pilih</option><option>A</option><option>B</option><option>AB</option><option>O</option></select><td><select name="dka_agama_anak[]" class="form-control"><option value="">Pilih Agama</option><option>Islam</option><option>Kristen</option><option>Khatolik</option><option>Budha</option><option>Hindu</option><option>Khong Huchu</option><td><select name="dka_pendidikan_anak[]" class="form-control"><option value="">Pilih Pendidikan</option><option>SD</option><option>SMP/MTS</option><option>SMK/SMA/MA</option><option>S1</option><option>S2</option><option>S3</option></select><td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove">X</button></td></tr>');  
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
  var postURL = "<?=base_url('c_kandidat/update_calon_kandidat3')?>";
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
    var postURL = "<?=base_url('c_kandidat/update_calon_kandidat5')?>";
    var i=1;  


    $('#add_pelatihan').click(function(){  
     i++;  
     $('#dynamic_field_pelatihan').append('<tr id="row'+i+'" class="dynamic-added_pelatihan"><td><input type="text" name="dpl_nama_pelatihan[]" class="form-control"><td><input type="text" name="dpl_judul_pelatihan[]" class="form-control"><td><input type="number" name="dpl_tahun_pelatihan[]" style="width: 100px;" class="form-control"><td><input type="text" name="dpl_tempat_pelatihan[]" class="form-control"><td><select name="dpl_ket_pelatihan[]" class="form-control"><option value="">Pilih Keterangan</option><option>Ijazah</option><option>Sertifikat</option></select><td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove">X</button></td></tr>');  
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
    var postURL = "<?=base_url('c_kandidat/update_calon_kandidat6')?>";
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
    var postURL = "<?=base_url('c_kandidat/update_calon_kandidat9')?>";
    var i=1;  


    $('#add_pengalaman').click(function(){  
     i++;  
     $('#dynamic_field_pengalaman').append('<tr id="row'+i+'" class="dynamic-added_pengalaman"><td><input type="text" style="width: 300px;" name="dpk_nama_perusahaan[]" class="form-control"></td><td><input type="text" style="width: 200px;" name="dpk_jabatan_awal[]" class="form-control"></td><td><input type="date" name="dpk_tanggal_mulai_awal[]" class="form-control"></td><td><input type="date" name="dpk_tanggal_selesai_awal[]" class="form-control"></td><td><textarea type="text" style="width: 300px;" name="dpk_tugas_tanggung_jawab_awal[]" class="form-control"></textarea></td><td><input type="text" style="width: 200px;" name="dpk_jabatan_akhir[]" class="form-control"></td><td><input type="date" name="dpk_tanggal_mulai_akhir[]" class="form-control"></td><td> <input type="date" name="dpk_tanggal_selesai_akhir[]" class="form-control"></td><td><textarea type="text" style="width: 300px;" name="dpk_tugas_tanggung_jawab_akhir[]" class="form-control"></textarea></td><td><input type="number" min="0" style="width: 100px;" name="dpk_tahun_keluar[]" class="form-control"></td><td><textarea type="text" style="width: 300px;" name="dpk_alasan_keluar[]" class="form-control"></textarea></td><td><input type="text" style="width: 300px;" name="dpk_gaji_terakhir[]" class="form-control"></td><td><input type="text" style="width: 200px;" name="dpk_telp_perusahaan[]" class="form-control" onkeypress="return Angka(event)"></td><td><input type="text" style="width: 200px;" name="dpk_nama_atasan[]" class="form-control"></td><td><input type="text" style="width: 200px;" name="dpk_telp_atasan[]" class="form-control" onkeypress="return Angka(event)"></td><td><?php if ($data_pengalaman_kerja->dpk_paklaring != null){?><button class="btn"><a href="<?php echo base_url('c_kandidat/downloadktp/'.$data_pengalaman_kerja->dpk_id) ?>"><i class="fa fa-download"></i> Download</button></a><?php
       }?></td><td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove">X</button></td></tr>');  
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
    var postURL = "<?=base_url('c_kandidat/update_calon_kandidat10')?>";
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
