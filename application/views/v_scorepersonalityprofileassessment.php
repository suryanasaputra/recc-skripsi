<!DOCTYPE html>
<html lang="en">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <!-- Meta, title, CSS, favicons, etc. -->
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <title>TVIP | Score Personality Profile Assassment</title>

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

</head>


<body class="nav-md">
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
            <div class="page-title" style="height:auto">
              <div class="title_left">
                <?php echo $this->session->flashdata('massage');?>
                <h3>SCORE PERSONALITY PROFILE ASSESSMENT</h3>
              </div>
              <div class="clearfix"></div>
            </div>
            <div class="row">
              <div class="col-md-12 col-sm-12 ">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>DATA SCORE PERSONALITY PROFILE ASSESSMENT</h2>
                    <ul class="nav navbar-right panel_toolbox">  
                      <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                      </li>
                    </ul>

                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                    <div class="row">
                      <div class="col-sm-12">
                        <div class="card-box table-responsive">

                          <table id="datatable" class="table table-striped table-bordered">
                            <thead>
                              <tr bgcolor="#fff" style="text-align: center;">
                                <th rowspan="2">No</th>
                                <th rowspan="2">Tanggal</th>
                                <th rowspan="2">Posisi</th>
                                <th rowspan="2">Nama</th>
                                <th rowspan="2">No.KTP</th>
                                <th colspan="3" style="text-align: center;">D</th>
                                <th colspan="3" style="text-align: center;">I</th>
                                <th colspan="3" style="text-align: center;">S</th>
                                <th colspan="3" style="text-align: center;">C</th>
                                <th colspan="3" style="text-align: center;">*</th>
                              </tr>
                              <tr bgcolor="#fff" style="text-align: center;">
                                <th>M</th>
                                <th>L</th>
                                <th style="background-color: #63F172;">CHG</th>
                                <th>M</th>
                                <th>L</th>
                                <th style="background-color: #63F172;">CHG</th>
                                <th>M</th>
                                <th>L</th>
                                <th style="background-color: #63F172;">CHG</th>
                                <th>M</th>
                                <th>L</th>
                                <th style="background-color: #63F172;">CHG</th>
                                <th>M</th>
                                <th>L</th>
                                <th style="background-color: #63F172;">CHG</th>
                              </tr>
                            </thead>

                            <tbody>
                              <?php 
                              $no = 1;
                              foreach($scorepersonalityprofileassessment as $u){ 
                                $query = $this->db->query("SELECT 
                                  (SELECT COUNT(jawaban_disc_m) FROM score_disc WHERE jawaban_disc_m ='D' AND id ='$u->id') AS MOST_D,
                                  (SELECT COUNT(jawaban_disc_l) FROM score_disc WHERE jawaban_disc_l ='D' AND id ='$u->id') AS LEAST_D,
                                  (SELECT COUNT(jawaban_disc_m) FROM score_disc WHERE jawaban_disc_m ='I' AND id ='$u->id') AS MOST_I,
                                  (SELECT COUNT(jawaban_disc_l) FROM score_disc WHERE jawaban_disc_l ='I' AND id ='$u->id') AS LEAST_I,
                                  (SELECT COUNT(jawaban_disc_m) FROM score_disc WHERE jawaban_disc_m ='S' AND id ='$u->id') AS MOST_S,
                                  (SELECT COUNT(jawaban_disc_l) FROM score_disc WHERE jawaban_disc_l ='S' AND id ='$u->id') AS LEAST_S,
                                  (SELECT COUNT(jawaban_disc_m) FROM score_disc WHERE jawaban_disc_m ='C' AND id ='$u->id') AS MOST_C,
                                  (SELECT COUNT(jawaban_disc_l) FROM score_disc WHERE jawaban_disc_l ='C' AND id ='$u->id') AS LEAST_C,
                                  (SELECT COUNT(jawaban_disc_m) FROM score_disc WHERE jawaban_disc_m ='0' AND id ='$u->id') AS MOST_0,
                                  (SELECT COUNT(jawaban_disc_l) FROM score_disc WHERE jawaban_disc_l ='0' AND id ='$u->id') AS LEAST_0
                                  ");
                                $hasil = $query->result();
                                foreach($hasil as $v){ ?>
                                <tr style="text-align: center;">
                                  <td><?php echo $no++; ?></td>
                                  <td><?php echo date('d-m-Y', strtotime($u->tanggal_test)); ?></td>
                                  <td><?php echo $u->posisi ?></td>
                                  <td><?php echo $u->usernama ?></td>
                                  <td><?php echo $u->noktp ?></td>
                                  <td><?php echo $v->MOST_D ?></td>
                                  <td><?php echo $v->LEAST_D ?></td>
                                  <td style="background-color: #63F172; text-align: center;"><?php echo $v->MOST_D - $v->LEAST_D; ?></td>
                                  <td><?php echo $v->MOST_I ?></td>
                                  <td><?php echo $v->LEAST_I ?></td>
                                  <td style="background-color: #63F172; text-align: center;"><?php echo $v->MOST_I - $v->LEAST_I; ?></td>
                                  <td><?php echo $v->MOST_S ?></td>
                                  <td><?php echo $v->LEAST_S ?></td>
                                  <td style="background-color: #63F172; text-align: center;"><?php echo $v->MOST_S - $v->LEAST_S; ?></td>
                                  <td><?php echo $v->MOST_C ?></td>
                                  <td><?php echo $v->LEAST_C ?></td>
                                  <td style="background-color: #63F172; text-align: center;"><?php echo $v->MOST_C - $v->LEAST_C; ?></td>
                                  <td><?php echo $v->MOST_0 ?></td>
                                  <td><?php echo $v->LEAST_0 ?></td>
                                  <td style="background-color: #63F172; text-align: center;"><?php echo $v->MOST_0 - $v->LEAST_0; ?></td>
                                </tr>
                                  <?php } ?>
                                <?php } ?>
                                </tbody>
                              </table>
                            </div>
                          </div>
                        </div>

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
                      <!-- iCheck -->
                      <script src="<?php echo base_url();?>assets/vendors/iCheck/icheck.min.js"></script>
                      <!-- Datatables -->
                      <script src="<?php echo base_url();?>assets/vendors/datatables.net/js/jquery.dataTables.min.js"></script>
                      <script src="<?php echo base_url();?>assets/vendors/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
                      <script src="<?php echo base_url();?>assets/vendors/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
                      <script src="<?php echo base_url();?>assets/vendors/datatables.net-buttons-bs/js/buttons.bootstrap.min.js"></script>
                      <script src="<?php echo base_url();?>assets/vendors/datatables.net-buttons/js/buttons.flash.min.js"></script>
                      <script src="<?php echo base_url();?>assets/vendors/datatables.net-buttons/js/buttons.html5.min.js"></script>
                      <script src="<?php echo base_url();?>assets/vendors/datatables.net-buttons/js/buttons.print.min.js"></script>
                      <script src="<?php echo base_url();?>assets/vendors/datatables.net-fixedheader/js/dataTables.fixedHeader.min.js"></script>
                      <script src="<?php echo base_url();?>assets/vendors/datatables.net-keytable/js/dataTables.keyTable.min.js"></script>
                      <script src="<?php echo base_url();?>assets/vendors/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
                      <script src="<?php echo base_url();?>assets/vendors/datatables.net-responsive-bs/js/responsive.bootstrap.js"></script>
                      <script src="<?php echo base_url();?>assets/vendors/datatables.net-scroller/js/dataTables.scroller.min.js"></script>
                      <script src="<?php echo base_url();?>assets/vendors/jszip/dist/jszip.min.js"></script>
                      <script src="<?php echo base_url();?>assets/vendors/pdfmake/build/pdfmake.min.js"></script>
                      <script src="<?php echo base_url();?>assets/vendors/pdfmake/build/vfs_fonts.js"></script>

                      <!-- Custom Theme Scripts -->
                      <script src="<?php echo base_url();?>assets/build/js/custom.min.js"></script>

                    </body>
                    </html>