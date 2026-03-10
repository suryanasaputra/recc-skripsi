<?php



require 'vendor/autoload.php';

use GuzzleHttp\Client;

// $query = $this->db->query("S")


?>







<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <!-- Meta, title, CSS, favicons, etc. -->
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>TVIP | Cari Pekerjaan</title>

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

  <link href="<?php echo base_url(); ?>assets/css/style.css" rel="stylesheet">

</head>


<body class="nav-md">
  <div class="container body">
    <div class="main_container">
      <div class="col-md-3 left_col">
        <div class="left_col scroll-view">
          <div class="navbar nav_title" style="border: 0;">
            <center><a href="<?php echo base_url('c_dashboard/index'); ?>" class="site_title"> <img src="<?php echo base_url(); ?>assets/images/tvip.png" style="width: 29%;"> </a></center>
          </div>

          <div class="clearfix"></div>

          <!-- menu profile quick info -->
          <!-- <div class="profile clearfix">
              <div class="profile_pic">
                <img src="<?php echo base_url(); ?>assets/images/img.jpg" alt="<?php echo base_url(); ?>assets." class="img-circle profile_img">
              </div>
              <div class="profile_info">
               <span>Selamat Datang,</span>
                <br>
                <span>Admin</span>
              </div>
            </div> -->
          <!-- /menu profile quick info -->

          <br />

          <!-- sidebar menu -->
          <?php include("v_sidebar.php"); ?>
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
          <a data-toggle="tooltip" data-placement="top" title="Logout" href="<?php echo base_url('c_login/logout'); ?>">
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
              <h3>CARI PEKERJAAN</h3>
            </div>
          </div>
          <div class="clearfix"></div>
          <div class="row">
            <div class="col-md-12 col-sm-12 ">
              <div class="x_panel">
                <div class="x_title">
                  <h2>EDIT CARI PEKERJAAN</h2>
                  <ul class="nav navbar-right panel_toolbox">
                    <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                    </li>
                  </ul>

                  <div class="clearfix"></div>
                </div>
                <div class="x_content">
                  <br />

                  <form id="demo-form2" action="<?php echo base_url('c_caripekerjaan/update'); ?>" method="post" data-parsley-validate class="form-horizontal form-label-left" enctype="multipart/form-data">
                    <div class="item form-group">
                      <div class="col-md-3 col-sm-6">
                        <label for="cp_kategori_department">Kategori Department <span class="required">*</span></label>

                        <?php


                        // $jabatan = $caripekerjaan->cp_kategori_department;
                        // $curl = curl_init();
                        // curl_setopt($curl, CURLOPT_URL,"http://hrd.tvip.co.id/rest_server/master/departement/index");
                        // curl_setopt($curl, CURLOPT_RETURNTRANSFER,1);
                        // $result = curl_exec($curl);
                        // curl_close($curl);

                        // $result = json_decode($result, true);



                        $client = new Client([
                          'base_uri' => 'https://hrd.tvip.co.id/'
                        ]);

                        $respon = $client->request('GET', "rest_server/master/departement/index", ['auth' => ['admin', 'Databa53']]);

                        $result = Json_decode($respon->getBody()->getContents(), true);


                        // echo $result['data'][0]['jabatan_karyawan'];
                        ?>

                        <input type="hidden" name="cp_id" class="form-control str" style="width: 300px;" value="<?php echo $caripekerjaan->cp_id; ?>">
                        <input type="hidden" id="cp_gambar" name="cp_gambar" required="required" class="form-control" value="<?php echo $caripekerjaan->cp_gambar; ?>">
                        <input type="hidden" name="cp_kategori_department" class="form-control" style="width: 350px;" style="width: 380px;" readonly value="<?php echo $caripekerjaan->cp_kategori_department; ?>">
                        <input type="text" class="form-control" readonly style="width:350px;" value="<?= $result['data'][0]["nama_departement"]; ?>">
                      </div>
                    </div>
                    <br>

                    <div class="item form-group">
                      <div class="col-md-3 col-sm-6 ">
                        <label for="cp_jabatan">Jabatan <span class="required">*</span></label>
                        <?php

                        $jabatan = $caripekerjaan->cp_jabatan;
                        // $curl = curl_init();
                        // curl_setopt($curl, CURLOPT_URL,"http://hrd.tvip.co.id/rest_server/master/jabatan/index?no_jabatan_karyawan=$jabatan");
                        // curl_setopt($curl, CURLOPT_RETURNTRANSFER,1);
                        // $result = curl_exec($curl);
                        // curl_close($curl);

                        // $result = json_decode($result, true);



                        $client = new Client([
                          'base_uri' => 'https://hrd.tvip.co.id/'
                        ]);

                        $respon = $client->request('GET', "rest_server/master/jabatan/index?no_jabatan_karyawan=$jabatan", ['auth' => ['admin', 'Databa53']]);

                        $result = Json_decode($respon->getBody()->getContents(), true);

                        ?>

                        <input type="hidden" id="cp_jabatan" name="cp_jabatan" required="required" class="form-control" value="<?php echo $caripekerjaan->cp_jabatan; ?>">

                        <input type="text" readonly id="" name="" required="required" class="form-control" value="<?= $result['data'][0]['jabatan_karyawan']; ?>">
                      </div>
                    </div>
                    <br>
                    <div class="item form-group">
                      <div class="col-md-2 col-sm-6">
                        <label for=""> Start Date <span class="required">*</span></label>
                        <input type="date" name="startdate" value="<?= $caripekerjaan->start_date; ?>" class='form-control' id="">
                      </div>
                    </div>
                    <div class="item form-group">
                      <div class="col-md-2 col-sm-6">
                        <label for=""> End Date <span class="required">*</span></label>
                        <input type="date" value="<?= $caripekerjaan->end_date; ?>" name="enddate" class='form-control' id="">
                      </div>
                    </div>
                    <div class="item form-group">
                      <div class="col-md-2 col-sm-6">
                        <label for="cp_status"> Status <span class="required">*</span></label>
                        <select id="cp_status" class="form-control" name="cp_status" required>
                          <option value=""></option>
                          <option <?php if ($caripekerjaan->cp_status == 'Aktif') {
                                    echo 'selected';
                                  }; ?>> Aktif </option>
                          <option <?php if ($caripekerjaan->cp_status == 'Nonaktif') {
                                    echo 'selected';
                                  }; ?>> Nonaktif </option>
                        </select>
                      </div>
                    </div>
                    <br>

                    <div class="form-group row">
                      <div class="col-md-3 col-sm-12 ">
                        <label for="cp_gambar" style="color:#ff4d4d;"><span class="required">*</span> Note : Pilih <u>Ya</u> untuk update gambar.</label>
                        <br>
                        <img src="<?php echo base_url(); ?>/upload/imgkonten/caripekerjaan/<?php echo $caripekerjaan->cp_gambar ?>" alt="" style="width: 100px;">
                      </div>
                    </div>
                    <br>

                    <div class="item form-group">
                      <div class="col-md-3 col-sm-6 ">
                        <input type="radio" id="status_gambar" name="status_gambar" data-toggle="collapse" data-target="#ya" aria-expanded="false" aria-controls="ya" value="0"> Ya
                        <br>
                        <input type="radio" id="status_gambar" name="status_gambar" required="required" value="1"> Tidak
                      </div>
                    </div>
                    <br>

                    <div class="collapse" id="ya">
                      <div class="card card-body">
                        <div class="form-group row">
                          <div class="col-md-3 col-sm-12 ">
                            <label for="cp_gambar">Upload Gambar <span class="required">*</span></label>
                            <br>
                            <label for="cp_gambar" style="color:#ff4d4d;"><span class="required">*</span> Note : Tipe gambar harus JPG / PNG.</label>
                            <br>
                            <input type="file" name="cp_gambar_ulang" class="form-control">
                          </div>
                        </div>
                        <br>
                      </div>
                    </div>

                    <div class="ln_solid"></div>
                    <div class="item form-group">
                      <div class="col-md-6 col-sm-6">
                        <a href="#modalubah" data-toggle="modal">
                          <button type="submit" class="btn btn-primary"><i class="fa fa-pencil-square-o"></i> UBAH </button></a>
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
                                <h4>Apakah data yang diubah sudah sesuai?</h4>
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
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- /page content -->

      <!-- footer content -->
      <?php include("v_footer.php"); ?>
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