<!DOCTYPE html>
<html lang="en">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <!-- Meta, title, CSS, favicons, etc. -->
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <title>TVIP | Riwayat Lamaran</title>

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
                                    <h5 class="modal-title" id="exampleModalLabel">Edit data pengalaman kerja </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  <div class="modal-body">
                                  <form method="post" action="edit_detail">
                                 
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
                                          <form action="">
                                          
                                            <?php
                                            foreach ($data_pengalaman_kerja as $u) {
                                              ?>
                                            <td>  
                                             <input class="from-control" value="<?php echo $u['dpk_nama_perusahaan'] ?>" type="text" name="dpk_nama_perusahaan">
                                            </td>
                                            <td>
                                             <input class="from-control" type="text" value="<?php echo $u['dpk_jabatan_awal'] ?>" name="dpk_jabatan_awal">
                                            </td>
                                            <td>
                                             <input class=" from-control" type="text" value="<?php echo $u['dpk_tanggal_mulai_awal'] ?>" name="dpk_tanggal_mulai_awal">
                                            </td>
                                            <td> 
                                             <input class="from-contorl" type="text" value="<?php echo $u['dpk_tanggal_selesai_awal'] ?>" name="dpk_tanggal_selesai_awal">

                                            </td>
                                            <td>
                                              <textarea style="width: 300px;" class="form-control" ><?php echo $u['dpk_tugas_tanggung_jawab_awal'] ?></textarea>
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
