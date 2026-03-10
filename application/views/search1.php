<!DOCTYPE html>
<html lang="en">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <!-- Meta, title, CSS, favicons, etc. -->
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <title>TVIP | Score Psikotes</title>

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
                <h3>SCORE PSIKOTES</h3>
              </div>
              <div class="clearfix"></div>
            </div>
            <div class="row">
              <div class="col-md-12 col-sm-12 ">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>DATA SCORE PSIKOTES</h2>
                    <ul class="nav navbar-right panel_toolbox">  
                      <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                      </li>
                    </ul>

                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                    <div class="row">
                      <div class="col-sm-12">

                      <?php echo form_open('c_psikotes/search') ?>
                      <input type="text" name="keyword" placeholder="masukan nomer KTP">
                      <input type="submit" name="search_submit" value="Cari">
                     <?php echo form_close() ?>
                        <div class="card-box table-responsive">

                          <table id="datatable" class="table table-striped table-bordered">
                            <thead>
                              <tr bgcolor="#fff" style="text-align: center; background-color: #2A3F54; color: #fff;">
                                <th rowspan="3" style="vertical-align: middle;">No</th>
                                <th rowspan="3" style="vertical-align: middle;">Pas Foto</th>
                                <th rowspan="3" style="vertical-align: middle;">Tanggal</th>
                                <th rowspan="3" style="vertical-align: middle;">Posisi</th>
                                <th rowspan="3" style="vertical-align: middle;">Nama Lengkap</th>
                                <th rowspan="3" style="vertical-align: middle;">No.KTP</th>
                                <th colspan="15" style="vertical-align: middle;"> TEST 1</th>
                                <th colspan="3" style="vertical-align: middle;"> TEST 2</th>
                                <th colspan="3" style="vertical-align: middle;"> TEST 3</th>
                                <th colspan="3" style="vertical-align: middle;"> TEST 4</th>
                                <th colspan="1" style="vertical-align: middle;"> TEST 5</th>
                                <th rowspan="3" style="vertical-align: middle;"> Rekomendasi</th>
                              </tr>
                              <tr style="background-color: #2A3F54; color: #fff;">
                                <th colspan="3" style="text-align: center;">D</th>
                                <th colspan="3" style="text-align: center;">I</th>
                                <th colspan="3" style="text-align: center;">S</th>
                                <th colspan="3" style="text-align: center;">C</th>
                                <th colspan="3" style="text-align: center;">*</th>
                                <th colspan="3" style="text-align: center;">MBTI</th>
                                <th colspan="3" style="text-align: center;">KETELITIAN 1</th>
                                <th colspan="3" style="text-align: center;">KETELITIAN 2</th>
                                <th colspan="1" style="text-align: center;">EXCEL</th>
                              </tr>
                              <tr bgcolor="#fff" style="text-align: center;">
                                <th>M</th>
                                <th>L</th>
                                <th>CHG</th>
                                <th>M</th>
                                <th>L</th>
                                <th>CHG</th>
                                <th>M</th>
                                <th>L</th>
                                <th>CHG</th>
                                <th>M</th>
                                <th>L</th>
                                <th>CHG</th>
                                <th>M</th>
                                <th>L</th>
                                <th>CHG</th>
                                <th style="text-align: center;">Hasil</th>
                                <th style="text-align: center;">Kelebihan&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;</th>
                                <th style="text-align: center;">Kekurangan&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;</th>
                                <th style="text-align: center;">B</th>
                                <th style="text-align: center;">S</th>
                                <th style="text-align: center;">Total</th>
                                <th style="text-align: center;">Jawaban 1</th>
                                <th style="text-align: center;">Jawaban 2</th>
                                <th style="text-align: center;">Total / 2</th>
                                <th style="text-align: center;">Jawaban Excel</th>
                              </tr>
                            </thead>

                            <tbody>

                            </tr>

                              <?php 
                              $no = 1;
                              foreach($hasilpsikotes as $u) { ?>
                                <tr style="text-align: center;">
                                  <td><?php echo $no++; ?></td>
                                  <td><img src="http:\\127.0.0.1\id\upload\biodata_pelamar\data_induk\pas_foto\<?php echo $u->di_foto_pas?>" alt="" style="width: 100px; height: 100px;"></td>
                                  <td><?php echo date('d-m-Y', strtotime($u->tanggal_test)); ?></td>
                                  <td><?php echo $u->posisi ?></td>
                                  <td><?php echo $u->usernama ?></td>
                                  <td><?php echo $u->noktp ?></td>
                                  <td><?php echo $u->MOST_D ?></td>
                                  <td><?php echo $u->LEAST_D ?></td>
                                  <td style="text-align: center;"><?php echo $u->MOST_D - $u->LEAST_D; ?></td>
                                  <td><?php echo $u->MOST_I ?></td>
                                  <td><?php echo $u->LEAST_I ?></td>
                                  <td style="text-align: center;"><?php echo $u->MOST_I - $u->LEAST_I; ?></td>
                                  <td><?php echo $u->MOST_S ?></td>
                                  <td><?php echo $u->LEAST_S ?></td>
                                  <td style="text-align: center;"><?php echo $u->MOST_S - $u->LEAST_S; ?></td>
                                  <td><?php echo $u->MOST_C ?></td>
                                  <td><?php echo $u->LEAST_C ?></td>
                                  <td style="text-align: center;"><?php echo $u->MOST_C - $u->LEAST_C; ?></td>
                                  <td><?php echo $u->MOST_0 ?></td>
                                  <td><?php echo $u->LEAST_0 ?></td>
                                  <td style="text-align: center;"><?php echo $u->MOST_0 - $u->LEAST_0; ?></td>
                                  <td><?php echo $u->jawaban_mbti ?></td>
                                  <td style="text-align: justify;"><?php echo $u->jawaban_mbti_kelebihan ?></td>
                                  <td style="text-align: justify;"><?php echo $u->jawaban_mbti_kekurangan ?></td> 
                                  <td><?php echo $u->HASIL_B ?></td>
                                  <td><?php echo $u->HASIL_S ?></td>
                                  <td><?php echo $u->TOTAL_KETELITIAN_1 ?></td>
                                  <td><?php echo $u->HASIL_JAWABAN_1 ?></td>
                                  <td><?php echo $u->HASIL_JAWABAN_2 ?></td>
                                  <td><?php echo $u->TOTAL_KETELITIAN_2 / 2?></td>
                                  <td><?php
                                   if ($u->jawaban_excel != null)
                                   {?><center><button class="btn"><a href="<?php echo base_url('c_psikotes/downloadexcel/'. $u->jawaban_excel) ?>"><i class="fa fa-download"></i></button></center></a>
                                  <?php }?>
                                  </td>
                                  <td> 
                                     <?php
                                    if($u->di_status_rekomendasi == '1') { ?>
                                    <a data-target="#modalubah<?php echo $u->di_id; ?>" data-toggle="modal">
                                      <button type="button" class="btn btn-secondary" title="KIRIM" disabled></i>KIRIM</button>
                                    </a>
                                    <?php }
                                    else{ ?>
                                     <a data-target="#modalubah<?php echo $u->di_id; ?>" data-toggle="modal">
                                      <button type="button" class="btn btn-success" title="KIRIM">KIRIM</button>
                                    </a>
                                    <?php } ?>
                                  </td>
                                </tr>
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

                          <?php
                          foreach($rekomendasi as $h):
                            $di_id= $h['di_id'];
                            $no_ktp= $h['di_no_ktp'];
                          ?>
                           <div class="modal" id="modalubah<?php echo $di_id; ?>" tabindex="-1" role="dialog">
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
                                  <form id="formubah" action="<?php echo base_url('c_psikotes/update_status_rekomendasi');?>" method="post">
                                      <input type="hidden" name="di_id" value="<?php echo $di_id; ?>">
                                      <input type="hidden" name="di_no_ktp" value="<?php echo $no_ktp; ?>">
                                      <button type="button" class="btn btn-secondary" data-dismiss="modal">Tidak</button>
                                      <button type="submit" class="btn btn-primary">Simpan</button> 
                                  </form>
                                  </div>
                                </div>
                              </div>
                            </div>
                          <?php endforeach;?>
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

                      <script>
                          $(document).ready(function(){
                              $('#Datatable').DataTable();
                          });
                      </script>

                      <!-- Custom Theme Scripts -->
                      <script src="<?php echo base_url();?>assets/build/js/custom.min.js"></script>

                    </body>
                    </html>