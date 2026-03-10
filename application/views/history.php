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
  
  <title>TVIP | History kandidat</title>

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
          <a data-toggle="tooltip" data-placement="top" title="Logout" href="<?php echo base_url('c_login/logout');?>">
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
                    <a class="dropdown-item"  href="<?php echo base_url('c_login/logout');?>"><i class="fa fa-sign-out pull-right"></i> Log Out</a>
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



                  

<div class="card-box table-responsive">

<table id="datatable" class="table table-striped table-bordered">

    <thead>
    <!-- <div id="datatable_filter" class="dataTables_filter">
    <label>Search:
    <input type="search" class="form-control input-sm" placeholder="" aria-controls="datatable">
    </label> -->
    </div>
      <tr style="background-color: #2A3F54; color: #fff; text-align: center;">
      <th>No</th>
                                <th> Nama Kandidat</th>
                                <th> No KTP </th>
                                <th>Posisi</th>
                                <th>Perusahaan</th>
                                <th>Level</th>
                                <th>Departement</th>
                                <th>Join Date</th>
                                <th> Jam kerja</th>
                                <th style=" width:200px;"> Start Date </th>
                                <th> Masa kontrak  </th>
                                <th> Status   </th>
                                <th> Nama Atasan   </th>
       <!--  <th rowspan="2">Rekomendasi</th> -->
      </tr>
      
    </thead>

    <tbody>
                              <?php 
                              $no = 1;
                              foreach($interview as $u){ 
                                ?>
                                <tr style="text-align: center;">
                                  <td><?php echo $no++; ?></td>
                                  <td><?php echo $u->nama_kandidat?></td>
                                  <td><?php echo $u->no_ktp ?></td>

                                  <td><?php 

                                           $client = new Client([
                                                        'base_uri' => 'https://hrd.tvip.co.id/'
                                                    ]);

                               $respon = $client->request('GET', "rest_server/master/jabatan/index?no_jabatan_karyawan=$u->jabatan", ['auth' => ['admin', 'Databa53']]);

                                  $data = Json_decode($respon->getBody()->getContents(),true);







                                  echo $data['data'][0]['jabatan_karyawan'] ?></td>
                                  <td><?php 



  $client = new Client([
      'base_uri' => 'https://hrd.tvip.co.id/'
    ]);

    $respon = $client->request('GET', "rest_server/master/Perusahaan/indexkode?kode_perusahaan=$u->perusahaan", ['auth' => ['admin', 'Databa53']]);

    $perusahaan_nama = Json_decode($respon->getBody()->getContents(),true);
  



                                  echo $perusahaan_nama['data'][0]['perusahaan_nama'];?></td>
                                  <td><?php

                                    if($u->level == 1){

                                            echo "Operator";

                                    }elseif($u->level == 2){

                                        echo "Staff";

                                    }elseif($u->level == 3 ){


                                        echo "Senior Staff";

                                    }elseif($u->level == 4 ){


                                        echo "Junior SVP";

                                    }elseif($u->level == 5){

                                      echo "SVP";
                                    } elseif($u->level == 6){

                                      echo "Senior SVP ";

                                    }elseif ($u->level == 7 ){


                                      echo "Assisten manager";

                                    }elseif ($u->level == 8 ){


                                        echo "Manager";

                                    }elseif ($u->level == 9){

                                      echo "Senior manager ";

                                    }elseif($u->level == 10){

                                      echo "Direksi";
                                    }

                                    ?></td>
                                  <td><?php 
                                    $dept_at =  $u->departement;
                       $client = new Client([
                                                        'base_uri' => 'https://hrd.tvip.co.id/'
                                                    ]);

                                $respon = $client->request('GET', "rest_server/master/departement/index?departement_id=$dept_at", ['auth' => ['admin', 'Databa53']]);

                                                    $data_dept = Json_decode($respon->getBody()->getContents(),true);







                                  echo $data_dept['data'][0]['nama_departement'] ?></td>
                              <td style=" width:200px;"><?php echo date('d-M-Y',strtotime($u->join_date )); ?></td>

                                  <td><?php if($u->jam_kerja == 0 ){

                                    echo "Normal";


                                  }else{

                                    echo "Shifting";
                                  } ?></td>
                                  <td style=" width:200px;"><?php echo date('d-M-Y',strtotime($u->start_date )); ?></td>
                                  <td><?php echo $u->masa_kontrak ?></td>
                                  <td><?php echo $u->status ?></td>
                                  <td><?php echo $u->nama_atasan ?></td>
                                  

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