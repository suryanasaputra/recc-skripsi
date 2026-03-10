<?php

require 'vendor/autoload.php';

use GuzzleHttp\Client;


?>





<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <!-- Meta, title, CSS, favicons, etc. -->
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>TVIP | Ubah Jadwl Interview</title>

  <link href="<?php echo base_url(); ?>assets/images/logotvip.png" rel="icon">
  <link href="<?php echo base_url(); ?>assets/images/logotvip.png" rel="apple-touch-icon">

  <!-- Bootstrap -->
  <link href="<?php echo base_url(); ?>assets/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="<?php echo base_url(); ?>assets/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
  <!-- NProgress -->
  <link href="<?php echo base_url(); ?>assets/vendors/nprogress/nprogress.css" rel="stylesheet">
  <!-- iCheck -->
  <link href="<?php echo base_url(); ?>assets/vendors/iCheck/skins/flat/green.css" rel="stylesheet">
  <!-- bootstrap-wysiwyg -->
  <link href="<?php echo base_url(); ?>assets/vendors/google-code-prettify/bin/prettify.min.css" rel="stylesheet">
  <!-- Select2 -->
  <link href="<?php echo base_url(); ?>assets/vendors/select2/dist/css/select2.min.css" rel="stylesheet">
  <!-- Switchery -->
  <link href="<?php echo base_url(); ?>assets/vendors/switchery/dist/switchery.min.css" rel="stylesheet">
  <!-- starrr -->
  <link href="<?php echo base_url(); ?>assets/vendors/starrr/dist/starrr.css" rel="stylesheet">
  <!-- bootstrap-daterangepicker -->
  <link href="<?php echo base_url(); ?>assets/vendors/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">

  <!-- Custom Theme Style -->
  <link href="<?php echo base_url(); ?>assets/build/css/custom.min.css" rel="stylesheet">

</head>


<body class="nav-md">
  <div class="container body">
    <div class="main_container">
      <div class="col-md-3 left_col">
        <div class="left_col scroll-view">
          <div class="navbar nav_title" style="border: 0;">
            <center><a href="<?php echo base_url('c_dashboard/index'); ?>" class="site_title"> <img src="<?php echo base_url(); ?>assets/images/tvip.png" style="width: 30%;"> </a></center>
          </div>

          <div class="clearfix"></div>

          <br />

          <!-- sidebar menu -->
          <?php //include("sidebar.php");
          ?>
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
          <a data-toggle="tooltip" data-placement="top" title="Logout" href="<?php echo base_url('c_login/aksi_login'); ?>">
            <span class="glyphicon glyphicon-off" aria-hidden="true"></span>
          </a>
        </div>
      </div>
      <!--   </div>
        </div> -->
      <?php
      ini_set('display_errors', 0);
      ?>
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
                  <a class="dropdown-item" href="<?php echo base_url('c_login/logout'); ?>"><i class="fa fa-sign-out pull-right"></i> Log Out</a>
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
              <h3>JADWAL INTERVIEW</h3>
            </div>
          </div>
          <div class="clearfix"></div>
          <div class="row">
            <div class="col-md-12 col-sm-12 ">
              <div class="x_panel">
                <div class="x_title">
                  <h2>UBAH JADWAL INTERVIEW</h2>
                  <ul class="nav navbar-right panel_toolbox">
                    <a href="<?php echo base_url('c_interview/jadwalinterview'); ?>" class="btn btn-danger">
                      <i class="fa fa-refresh"></i> BATAL</a>
                    <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                    </li>
                  </ul>

                  <div class="clearfix"></div>
                </div>
                <div class="x_content">
                  <br />

                  <form id="demo-form2" action="<?php echo base_url('c_interview/update'); ?>" method="post" data-parsley-validate class="form-horizontal form-label-left" enctype="multipart/form-data">
                    <div class="item form-group">
                      <div class="col-md-2 col-sm-6">

                        <?php

                        // var_dump($interview);
                        // die;

                        $posisi = $interview->posisi;

                        $client = new Client([
                          'base_uri' => 'https://hrd.tvip.co.id/'
                        ]);

                        $respon = $client->request('GET', "rest_server/master/jabatan/index?no_jabatan_karyawan=$posisi", ['auth' => ['admin', 'Databa53']]);

                        $result = Json_decode($respon->getBody()->getContents(), true);

                        // var_dump($result);
                        // die;


                        ?>
                        <label for="posisi"> Posisi <span class="required">*</span></label>
                        <input type="hidden" name="id" value="<?php echo $interview->id_interview; ?>">
                        <input type="text" id="id" class="form-control" readonly name="" value="<?= $result['data'][0]['jabatan_karyawan']; ?>">


                        <input type="hidden" id="posisi" class="form-control" name="posisi" value="<?php echo $interview->posisi; ?>" readonly>
                      </div>
                    </div>
                    <br>

                    <div class="item form-group">
                      <div class="col-md-3 col-sm-6">
                        <label for="no_ktp"> No. KTP <span class="required">*</span></label>
                        <input type="text" id="no_ktp" class="form-control" name="no_ktp" value="<?php echo $interview->no_ktp; ?>" readonly>
                      </div>
                    </div>
                    <br>

                    <div class="item form-group">
                      <div class="col-md-3 col-sm-6">
                        <label for="nama_lengkap"> Nama Lengkap <span class="required">*</span></label>
                        <input type="text" id="nama_lengkap" class="form-control" name="nama_lengkap" value="<?php echo $interview->nama_lengkap; ?>" readonly>
                      </div>
                    </div>
                    <br>

                    <div class="item form-group">
                      <div class="col-md-3 col-sm-6">
                        <label for="tanggal_interview"> Tanggal <span class="required">*</span></label>
                        <input type="date" id="tanggal_interview" class="form-control" value="<?php echo $interview->tanggal_interview; ?>" name="tanggal_interview" required>
                      </div>
                    </div>
                    <br>

                    <div class="item form-group">
                      <div class="col-md-3 col-sm-6">
                        <label for="jam_interview"> Jam <span class="required">*</span></label>
                        <input type="time" id="jam_interview" class="form-control" value="<?php echo $interview->jam_interview; ?>" name="jam_interview" required>
                      </div>
                    </div>
                    <br>

                    <div class="item form-group">
                      <div class="col-md-3 col-sm-6">
                        <label for="lokasi_interview"> Depo <span class="required">*</span></label>
                        <select id="lokasi_interview" class="form-control" name="lokasi_interview" required>
                          <option value="">Pilih Depo</option>
                          <option>Pusat</option>
                          <option>Kedoya</option>
                          <option>Alam Sutera</option>
                          <option>Balaraja</option>
                          <option>Bintaro</option>
                          <option>Cikokol</option>
                          <option>Cinangka</option>
                          <option>Cirendeu</option>
                          <option>Daan Mogot</option>
                          <option>Depok</option>
                          <option>Kalibata</option>
                          <option>Kelapa Dua</option>
                          <option>Lenteng Agung</option>
                          <option>Lodan</option>
                          <option>Manis</option>
                          <option>Pluit</option>
                          <option>Serang</option>
                          <option>Cikuda</option>
                          <option>Rancamaya</option>
                          <option>Via online</option>
                        </select>
                      </div>
                    </div>
                    <br>

                    <div class="ln_solid"></div>
                    <div class="item form-group">
                      <div class="col-md-6 col-sm-6">
                        <a href="#modalsimpan" data-toggle="modal">
                          <button type="submit" class="btn btn-primary"><i class="fa fa-edit"></i> UBAH</button></a>
                      </div>
                    </div>
                    <div class="modal" id="modalsimpan" tabindex="-1" role="dialog">
                      <div class="modal-dialog" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title">Simpan Data</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body">
                            <h4>Yakin akan menyimpan data ini?</h4>
                          </div>
                          <div class="modal-footer">
                            <form id="formsimpan" action="" method="post">
                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Tidak</button>
                              <button type="submit" class="btn btn-primary">Simpan</button>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>

          <!-- /page content -->

          <!-- footer content -->
          <?php // include("footer.php");
          ?>
          <!-- /footer content -->
        </div>
      </div>

      <!-- jQuery -->
      <script src="<?php echo base_url(); ?>assets/vendors/jquery/dist/jquery.min.js"></script>
      <!-- Bootstrap -->
      <script src="<?php echo base_url(); ?>assets/vendors/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
      <!-- FastClick -->
      <script src="<?php echo base_url(); ?>assets/vendors/fastclick/lib/fastclick.js"></script>
      <!-- NProgress -->
      <script src="<?php echo base_url(); ?>assets/vendors/nprogress/nprogress.js"></script>
      <!-- bootstrap-progressbar -->
      <script src="<?php echo base_url(); ?>assets/vendors/bootstrap-progressbar/bootstrap-progressbar.min.js"></script>
      <!-- iCheck -->
      <script src="<?php echo base_url(); ?>assets/vendors/iCheck/icheck.min.js"></script>
      <!-- bootstrap-daterangepicker -->
      <script src="<?php echo base_url(); ?>assets/vendors/moment/min/moment.min.js"></script>
      <script src="<?php echo base_url(); ?>assets/vendors/bootstrap-daterangepicker/daterangepicker.js"></script>
      <!-- bootstrap-wysiwyg -->
      <script src="<?php echo base_url(); ?>assets/vendors/bootstrap-wysiwyg/js/bootstrap-wysiwyg.min.js"></script>
      <script src="<?php echo base_url(); ?>assets/vendors/jquery.hotkeys/jquery.hotkeys.js"></script>
      <script src="<?php echo base_url(); ?>assets/vendors/google-code-prettify/src/prettify.js"></script>
      <!-- jQuery Tags Input -->
      <script src="<?php echo base_url(); ?>assets/vendors/jquery.tagsinput/src/jquery.tagsinput.js"></script>
      <!-- Switchery -->
      <script src="<?php echo base_url(); ?>assets/vendors/switchery/dist/switchery.min.js"></script>
      <!-- Select2 -->
      <script src="<?php echo base_url(); ?>assets/vendors/select2/dist/js/select2.full.min.js"></script>
      <!-- Parsley -->
      <script src="<?php echo base_url(); ?>assets/vendors/parsleyjs/dist/parsley.min.js"></script>
      <!-- Autosize -->
      <script src="<?php echo base_url(); ?>assets/vendors/autosize/dist/autosize.min.js"></script>
      <!-- jQuery autocomplete -->
      <script src="<?php echo base_url(); ?>assets/vendors/devbridge-autocomplete/dist/jquery.autocomplete.min.js"></script>
      <!-- starrr -->
      <script src="<?php echo base_url(); ?>assets/vendors/starrr/dist/starrr.js"></script>
      <!-- Custom Theme Scripts -->
      <script src="<?php echo base_url(); ?>assets/build/js/custom.min.js"></script>

      <script src="<?php echo base_url(); ?>assets/ckeditor/ckeditor.js"></script>

</body>

</html>