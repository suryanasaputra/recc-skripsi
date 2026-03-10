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

  <title>TVIP | PKWT </title>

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
      ini_set('display_errors', 1);




      $jabatan = $pkwt->posisi_user;
      // $curl = curl_init();
      // curl_setopt($curl, CURLOPT_URL,"http://hrd.tvip.co.id/rest_server/master/jabatan/index?no_jabatan_karyawan=$jabatan");
      // curl_setopt($curl, CURLOPT_RETURNTRANSFER,1);
      // $result = curl_exec($curl);
      // curl_close($curl);
      // $result = json_decode($result, true);
      $client = new Client([
        'base_uri' => 'https://hrd.tvip.co.id/'
      ]);
      $jab = $client->request('GET', "rest_server/master/jabatan/index?no_jabatan_karyawan=$jabatan", ['auth' => ['admin', 'Databa53']]);
      $result = Json_decode($jab->getBody()->getContents(), true);
      $dept =  $result["data"][0]["dept_jabatan_karyawan"];
      // $api = curl_init();
      // curl_setopt($api, CURLOPT_URL,"http://hrd.tvip.co.id/rest_server/master/departement/index?departement_id=$dept");
      // curl_setopt($api, CURLOPT_RETURNTRANSFER,1);
      // $atasan = curl_exec($api);
      // curl_close($api);
      $client = new Client([
        'base_uri' => 'https://hrd.tvip.co.id/'
      ]);
      $us = $client->request('GET', "rest_server/master/departement/index?departement_id=$dept", ['auth' => ['admin', 'Databa53']]);
      $user = Json_decode($us->getBody()->getContents(), true);

      // $user = json_decode($atasan, true);

      // var_dump($atasan);
      // die;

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
                  <a class="dropdown-item" href="<?php echo base_url('c_login/aksi_login'); ?>"><i class="fa fa-sign-out pull-right"></i> Log Out</a>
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
              <h3>PKWT</h3>
            </div>
          </div>
          <div class="clearfix"></div>
          <div class="row">
            <div class="col-md-12 col-sm-12 ">
              <div class="x_panel">
                <div class="x_title">
                  <ul class="nav navbar-right panel_toolbox">
                    <a href="<?php echo base_url('c_interview/hasilinterview'); ?>" class="btn btn-danger">
                      <i class="fa fa-refresh"></i> BATAL</a>
                    <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                    </li>
                  </ul>

                  <div class="clearfix"></div>
                </div>
                <div class="x_content">
                  <br />

                  <form id="demo-form2" action="<?php echo base_url('c_interview/insert_pkwt'); ?>" method="post" data-parsley-validate class="form-horizontal form-label-left" enctype="multipart/form-data">
                    <div class="item form-group">
                      <div class="col-md-2 col-sm-6">
                        <input type="hidden" name="id_">
                        <label for="posisi"> Nama Karyawan <span class="required">*</span></label>
                        <input type="hidden" id="id" class="form-control" name="no_ktp" value="<?php echo $no_ktp; ?>">
                        <input type="text" disabled class="form-control" name="nama_kandidat" value="<?php echo $pkwt->nama_lengkap; ?>">
                      </div>
                      <div class="col-md-3 col-sm-6">
                        <label for=""> Jabatan <span class="required">*</span></label>
                        <input type="text" disabled class="form-control" name="" value="<?php echo $result['data'][0]['jabatan_karyawan']; ?>">
                        <input type="hidden" class="form-control" name="jabatan_posisi" value="<?php echo $pkwt->posisi; ?>">
                        <input type="hidden" class="form-control" name="posisi_jabatan" value="<?php echo $pkwt->posisi; ?>">

                        <input type="hidden" class="form-control" name="id_lamaran" value="<?php echo $pkwt->id_lamaran; ?>">
                      </div>
                      <input type="hidden" name="departement" value="<?= $result["data"][0]["dept_jabatan_karyawan"]; ?>">

                      <div class="col-md-3 col-sm-6">
                        <label for="lokasi_interview"> Lokasi <span class="required">*</span></label>
                        <select id="lokasi_interview" class="form-control" required name="lokasi">
                          <option value="">-- Pilih Depo -- </option>
                          <?php

                          //  $api = curl_init();
                          //  curl_setopt($api, CURLOPT_URL,"http://hrd.tvip.co.id/rest_server/master/lokasi/index");
                          //  curl_setopt($api, CURLOPT_RETURNTRANSFER,1);
                          //  $atasan = curl_exec($api);
                          //  curl_close($api);

                          //  $atasan = json_decode($atasan, true);
                          //  $data = $atasan["data"];

                          $client = new Client([
                            'base_uri' => 'https:/hrd.tvip.co.id/'
                          ]);
                          $lo = $client->request('GET', "rest_server/master/lokasi/index", ['auth' => ['admin', 'Databa53']]);
                          $result = Json_decode($lo->getBody()->getContents(), true);

                          $jumlah = count($result['data']);

                          for ($i = 0; $i < $jumlah; $i++) {

                          ?>


                            <option value="<?= $result['data'][$i]['kode_nik_depo']; ?>"> <?= $result['data'][$i]['depo_nama']; ?></option>
                          <?php } ?>
                        </select>
                      </div>
                      <div class="col-md-3 col-sm-6">
                        <label for="lokasi_interview"> Perusahaan <span class="required">*</span></label>
                        <select required id="lokasi_interview" class="form-control" name="perusahaan">
                          <option value="">-- pilih perusahaan -- </option>
                          <?php
                          // $api = curl_init();
                          //    curl_setopt($api, CURLOPT_URL,"http://hrd.tvip.co.id/rest_server/master/Perusahaan/index");
                          //    curl_setopt($api, CURLOPT_RETURNTRANSFER,1);
                          //    $atasan = curl_exec($api);
                          //    curl_close($api);

                          //    $atasan = json_decode($atasan, true);
                          //    $data = $atasan["data"];

                          //    $jumlah = count($data);

                          $client = new Client([
                            'base_uri' => 'https://hrd.tvip.co.id/'
                          ]);
                          $lo = $client->request('GET', "rest_server/master/Perusahaan/index", ['auth' => ['admin', 'Databa53']]);
                          $data = Json_decode($lo->getBody()->getContents(), true);

                          $jumlah = count($data['data']);

                          for ($i = 0; $i < $jumlah; $i++) {
                          ?>


                            <option value="<?= $data['data'][$i]['kode_perusahaan']; ?>"> <?= $data['data'][$i]['perusahaan_nama']; ?></option>
                          <?php } ?>
                        </select>
                      </div>
                    </div>
                    <br>

                    <?php

                    $jabatan = $pkwt->posisi;

                    $jab = $client->request('GET', "rest_server/master/jabatan/index?no_jabatan_karyawan=$jabatan", ['auth' => ['admin', 'Databa53']]);
                    $result = Json_decode($jab->getBody()->getContents(), true);






                    ?>


                    <div class="item form-group">
                      <div class="col-md-3 col-sm-6">
                        <label for="lokasi_interview"> Level <span class="required">*</span></label>
                        <select required id="lokasi_interview" class="form-control" name="level">
                          <option value="">-- Pilih Level -- </option>
                          <option value="1">Operator</option>
                          <option value="2">Staff</option>
                          <option value="3">Senior staff</option>
                          <option vallue="4">Junior SVP</option>
                          <option value="5">SVP</option>
                          <option value="6">Senior SVP</option>
                          <option value="7">Assisten Manager </option>
                          <option value="8"> Manager </option>
                          <option value="9">Senior Manager </option>
                          <option value="10"> Direksi </option>


                        </select>
                      </div>
                      <div class="col-md-3 col-sm-6">
                        <label for="tanggal_interview"> join date <span class="required">*</span></label>
                        <input required type="date" min="<?php echo date("Y-m-d") ?>" id="tanggal_interview" class="form-control" name="join_date">
                      </div>
                      <div class="col-md-3 col-sm-6">
                        <label for="jam_interview"> Jam kerja <span class="required">*</span></label>
                        <!-- <input required type="time" id="jam_interview" class="form-control" name="jam_kerja" > -->
                        <select class="form-control" name="jam_kerja">
                          <option value="0">Normal</option>
                          <option value="1">Shifting</option>

                        </select>
                      </div>

                      <div class="col-md-3 col-sm-6">
                        <label for="tanggal_interview"> start date <span class="required">*</span></label>
                        <input required type="date" min="<?php echo date("Y-m-d") ?>" id="tanggal_interview" class="form-control" name="start_date">
                      </div>
                    </div>

                    <div class="item form-group">
                      <div class="col-md-3 col-sm-6 mt-2">
                        <label for="lokasi_interview"> Masa kontrak <span class="required">*</span></label>
                        <select required id="lokasi_interview" class="form-control" name="masa_kontrak">
                          <option value="">Pilih kontrak</option>
                          <option value="121">4 bulan</option>
                          <option value="181">6 bulan</option>
                          <option value="364">1 Tahun </option>
                          <option value="546">1,5 Tahun </option>
                          <option value="729">2 Tahun </option>

                        </select>
                      </div>
                      <div class="col-md-3 col-sm-6">
                        <label class="control-label">Status karyawan </label>
                        <select required id='lokasi_interview' name="status" class="form-control">
                          <option value=""> Pilih status</option>
                          <option>kontrak</option>
                          <option>probation</option>
                          <option>Out source</option>

                        </select>
                      </div>
                      <div class="col-md-3 col-sm-6">
                        <label class="control-label">Seragam Karyawan </label>
                        <select required name="seragam" class="form-control">
                          <option value=""> Pilih </option>
                          <?php foreach ($seragam as $d) { ?>
                            <option value="<?= $d->kode_seragam; ?>"> <?= $d->kode_seragam; ?> </option>
                          <?php } ?>
                        </select>
                      </div>
                      <div class="col-md-3 col-sm-6 mt-2">
                        <label for="tanggal_interview"> Nama atasan langsung <span class="required">*</span></label>
                        <input type="text" disabled class="form-control" value="<?= $user["data"][0]["nama_atasan"]; ?>" name="nama_atasan">
                      </div>
                    </div>
                    <br>

                    <div class="ln_solid"></div>
                    <div class="item form-group">
                      <div class="col-md-6 col-sm-6">
                        <a href="#modalsimpan" data-toggle="modal">
                          <button type="submit" class="btn btn-primary"><i class="fa fa-edit"></i> SIMPAN</button></a>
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
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tidak</button>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </form>



                </div>
              </div>
            </div>



            <!-- /page content -->

            <!-- footer content -->
            <?php include("v_footer.php");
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