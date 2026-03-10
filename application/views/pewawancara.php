<!DOCTYPE html>
<html lang="en">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <!-- Meta, title, CSS, favicons, etc. -->
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <title>TVIP | Jadwal Interview</title>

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
  <link rel="preconnect" href="https://fonts.gstatic.com">
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet"> 
<style>
    img{font-family: 'Roboto', sans-serif;}



</style>
</head>
<body class="nav-md">
  <div class="container body">
    <div class="main_container">
      <div class="col-md-3 left_col">
        <div class="left_col scroll-view">
          <div class="navbar nav_title" style="border: 0;">
            <center><a href="<?php echo base_url('c_dashboard');?>" class="site_title"> <img src="<?php echo base_url();?>assets/images/tvip.png" style="width: 30%;"> </a></center>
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
             
              </div>
            </div>
            <div class="clearfix"></div>
            <div class="row">
              <div class="col-md-12 col-sm-12 ">
                <div class="x_panel">
                  <div class="x_title">
                 
                    <ul class="nav navbar-right panel_toolbox">
                      <a href="<?php echo base_url('C_interview/jadwalinterview');?>"class="btn btn-danger">
                        <i class="fa fa-refresh"></i> BATAL</a> 
                        <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                        </li>
                      </ul>

                      <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                      <!-- <img src="<?= base_url()?>/assets/d.png" width="100%">
                      <img src="<?= base_url()?>/assets/d.png" width="100%"> -->
                      <!-- <img src="<?= base_url()?>/assets/visi_misi.svg"> -->
                      <form id="demo-form2" action="<?php echo base_url('C_interview/updateJadwal');?>" method="post" data-parsley-validate class="form-horizontal form-label-left" enctype="multipart/form-data"> 
                        <br>
                        <input type="hidden" value="<?= $id['id'];?>" name="id">
                        <div class="item form-group">
                          <div class="col-md-3 col-sm-6">
                            <label for="nama_lengkap"> Nama Pewawancara 1 <span class="required">*</span></label>
                            <input type="text" id="nama_lengkap" class="form-control" name="pewawancara_1" value="">
                          </div>
                        </div>
                        <div class="item form-group">
                          <div class="col-md-3 col-sm-6">
                            <label for="nama_lengkap"> Nama Pewawancara 2 <span class="required">*</span></label>
                            <input type="text" id="nama_lengkap" class="form-control" name="pewawancara_2" value="">
                          </div>
                        </div>
                        <div class="item form-group">
                          <div class="col-md-3 col-sm-6">
                            <label for="nama_lengkap"> Nama Pewawancara 3 <span class="required">*</span></label>
                            <input type="text" id="nama_lengkap" class="form-control" name="pewawancara_3" value="">
                          </div>
                        </div>
                     


                        <div class="ln_solid"></div>
                        <div class="item form-group">
                          <div class="col-md-6 col-sm-6">
                            <a href ="#modalsimpan" data-toggle="modal">
                              <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> SIMPAN</button></a>
                              <button class="btn btn-primary" type="reset"><i class="fa fa-refresh"></i> RESET</button>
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