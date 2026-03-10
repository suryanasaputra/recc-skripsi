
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
  
  <title>TVIP | Kandidat</title>

  <link href="<?php echo base_url();?>assets/images/logotvip.png" rel="icon">
  <link href="<?php echo base_url();?>assets/images/logotvip.png" rel="apple-touch-icon">

  <!-- Bootstrap -->
  <link href="<?php echo base_url();?>assets/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="<?php echo base_url();?>assets/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
  <!-- NProgress -->
  <link href="<?php echo base_url();?>assets/vendors/nprogress/nprogress.css" rel="stylesheet">
  <link href="//cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css" rel="stylesheet" >
  <script src="//cdn.datatables.net/1.10.24/js/jquery.dataTables.min.j"></script>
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
  <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous"/>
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
                <h3>KANDIDAT</h3>
              </div>
              <div class="clearfix"></div>
            </div>
            <div class="row">
              <div class="col-md-12 col-sm-12 ">
                <div class="x_panel">
                  <div class="x_title">
                  <h2>DAFTAR CALON KANDIDAT</h2>
                  <ul class="nav navbar-right panel_toolbox">
                    <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                    </li>
                  </ul>
                  <div class="clearfix"></div>
                </div>
                <div class="x_content">
                  <div class="row">
                    <div class="col-sm-12">
                        <!-- Button trigger modal -->
<!-- <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
  <i class="fas fa-address-card">
    </i>
    FILTER

</button> -->



<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"><i class="fas fa-address-card">
    </i></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form method="post" action="<?=base_url();?>c_kandidat/search">
<div class="row">
      <div class="col">
          <input class="form-control form-control-lg mb-3" name="tanggal" type="date" placeholder="TANGGAL">
      </div>
  </div>
  <div class="row">
      <div class="col">
          <input class="form-control form-control-lg mb-3" name="nama" type="text" placeholder="NAMA">
      </div>
      <div class="col">
          <input class="form-control form-control-lg mb-3" name="posisi" type="text" placeholder="POSISI">
      </div>
      <div class="col">
          <input class="form-control form-control-lg  mb-3" name="keyword" type="text" placeholder="KTP">
      </div>
</div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Cari</button>
        </form>
      </div>
    </div>
  </div>
</div>




<a class="btn btn-primary text-right" href="<?= base_url();?>c_kandidat/test_cv">Screening cv</a>
                      <div class="card-box table-responsive">

                        <table id="datatable" class="table table-striped table-bordered">
                       
                            <thead>
                            <!-- <div id="datatable_filter" class="dataTables_filter">
                            <label>Search:
                            <input type="search" class="form-control input-sm" placeholder="" aria-controls="datatable">
                            </label> -->
                            </div>
                              <tr style="background-color: #2A3F54; color: #fff; text-align: center;">
                                <th rowspan="2">No</th>
                                <th rowspan="2">Pas Foto</th>
                                <th rowspan="2">Posisi</th>
                                <th rowspan="2">Tanggal</th>
                                <th rowspan="2">Nama Lengkap</th>
                                <th rowspan="2">No. KTP</th>
                          
                                <th rowspan="2">Resume</th>
                                <th style="text-align: center;" colspan="3">Nilai CV</th>
                                <th rowspan="2">Status Calon Karyawan</th>
                                <th rowspan="2">Detail</th>
                  
                              </tr>
                              <tr style="background-color: #2A3F54; color: #fff;">
                                <th>CV</th>
                                <th>Validitas</th>
                                <th>Total  </th>
                              </tr>
                            </thead>

                            <tbody>
                              <?php 
                              $no = 1;
                              foreach($kandidat as $u){ 
                                ?>
                                <tr style="text-align: center;">
                                  <td><?php echo $no++; ?></td>
                                  <td><img src="http:\\assessment.tvip.co.id\id\upload\biodata_pelamar\data_induk\pas_foto\<?php echo $u->di_foto_pas?>" alt="" style="width: 100px; height: 100px;"></td>
                                  <td><?php
                                  
                                  $jabatan = $u->posisi;



                            $client = new Client([
                                'base_uri' => 'http://hrd.tvip.co.id/'
                            ]);

                            $respon = $client->request('GET', "/rest_server/master/jabatan/index?no_jabatan_karyawan=$jabatan", ['auth' => ['admin', 'Databa53']]);

                            $result = Json_decode($respon->getBody()->getContents(),true);
                                  // $curl = curl_init();
                                  // curl_setopt($curl, CURLOPT_URL,"http://hrd.tvip.co.id/rest_server/master/jabatan/index?no_jabatan_karyawan=$jabatan");
                                  // curl_setopt($curl, CURLOPT_RETURNTRANSFER,1);
                                  // $result = curl_exec($curl);
                                  // curl_close($curl);

                                  // $result = json_decode($result, true);


                                 echo $result["data"][0]["jabatan_karyawan"];
                                 
                                 ?></td>
                                  
                                  <td><?php echo $u->tanggal_pelamar?></td>
                                  <td><?php echo $u->di_nama_lengkap ?></td>
                                  <td><?php echo $u->di_no_ktp ?></td>
                                  <td><center><button class="btn"><a href="<?php echo base_url('c_kandidat/downloadcv/'.$u->di_no_ktp) ?>"><i class="fa fa-download"></i></button></center></a>
                                  </td>
                                  <td style="text-align: center;"><?php echo $u->di_nilai_cv_calon_karyawan ?></td>
                                  <td style="text-align: center;"><?php echo $u->di_nilai_validitas_calon_karyawan ?></td>
                                  <td style="text-align: center;">
                                    <?php 
                                     if ($u->di_nilai_cv_calon_karyawan == null && $u->di_nilai_validitas_calon_karyawan == null){ ?>
                                    <?php }
                                    else { ?>
                                    <?php echo ($u->di_nilai_cv_calon_karyawan + $u->di_nilai_validitas_calon_karyawan) / 2 ?>
                                    <?php } ?>
                                  </td>
                    

                                  <?php if($u->status == 3)
                                  {?> <td class="text-success" style="font-size: 15px; text-align: center;"><strong> Terima </strong></td> <?php }
                                  else if($u->status == 1)
                                    { ?> <td class="text-danger" style="font-size: 15px; text-align: center;"><strong> Tolak <strong></i> </td> <?php }
                                  else { ?> <td class="text-secondary" style="font-size: 15px; text-align: center;"><strong> Menunggu </strong></td> <?php } ?>
                                  <td> 
                                    <a href="<?php echo base_url('');?>c_kandidat/detail_kandidat_ditolak/<?= $u->di_no_ktp; ?>/<?= $u->user_id; ?>/<?= $u->id_lamaran?>">
                                      <button type="button" class="btn btn-primary" title="DETAIL">DETAIL</button>
                                    </a>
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

                        </div>
                      </div>

                      <script>
                          $(document).ready(function(){
                              $('#Datatable').DataTable();
                          });
                      </script>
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
                    <script src="<?php echo base_url();?>assets/vendors/datatables.net-scroller/js/dataTables.scroller.min.js"></script> -->
                    <script src="<?php echo base_url();?>assets/vendors/jszip/dist/jszip.min.js"></script>
                    
                    <script>
                    
                    $(document).ready( function () {
                          $('#datatable').DataTable();
                      } );
                    </script>
                        

                    <script src="<?php echo base_url();?>assets/vendors/pdfmake/build/pdfmake.min.js"></script>
                    <script src="<?php echo base_url();?>assets/vendors/pdfmake/build/vfs_fonts.js"></script>
                      <!-- Custom Theme Scripts -->
                      <script src="<?php echo base_url();?>assets/build/js/custom.min.js"></script>

                    </body>
                    </html>