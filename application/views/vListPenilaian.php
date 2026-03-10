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

    <title>TVIP | Score Psikotes</title>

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
                    <div class="page-title" style="height:auto">
                        <div class="title_left">
                            <?php echo $this->session->flashdata('massage'); ?>
                            <h3>List Karyawan</h3>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 col-sm-12 ">
                            <div class="x_panel">
                                <div class="x_title">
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



                                                <div class="row">
                                                    <div class="col-md-2">
                                                        <form action="<?= base_url(); ?>c_interview/listpenilaianfilter" method="post">

                                                            <label for="">Status</label>
                                                            <select name="id" class="form-control">
                                                                <option value="">-- PILIH -- </option>
                                                                <option value="Masa Penilaian Karyawan Baru">Masa Penilaian Karyawan Baru</option>
                                                                <option value="Perpanjangan kontrak">Perpanjangan kontrak</option>
                                                                <option value="Pengangkatan Karyawan Tetap">Pengangkatan Karyawan Tetap</option>
                                                                <option value="Penanggung Jawab Sementara (Pjs)">Penanggung Jawab Sementara (Pjs)</option>
                                                                <option value="Evaluasi Job Assigment">Evaluasi Job Assigment</option>
                                                                <option value="Promosi">Promosi</option>
                                                                <option value="Demosi">Demosi</option>
                                                                <option value="Rotasi (Jabatan & Lokasi)">Rotasi (Jabatan & Lokasi)</option>
                                                            </select>
                                                            <!-- <input type="text" name="status" id="" class="form-control mb-2"> -->
                                                            <button type="submit" class="btn btn-primary mt-2">Filter</button>


                                                        </form>
                                                    </div>
                                                </div>




                                                <table id="datatable" class="table table-striped table-bordered">
                                                    <thead>
                                                        <tr bgcolor="#fff" style="text-align: center; background-color: #2A3F54; color: #fff;">
                                                            <th rowspan="3" style="vertical-align: middle;">No</th>
                                                            <th rowspan="3" style="vertical-align: middle;">NIK</th>
                                                            <th rowspan="3" style="vertical-align: middle;">Nama</th>
                                                            <th rowspan="3" style="vertical-align: middle;">Jabatan</th>
                                                            <th rowspan="3" style="vertical-align: middle;">Lokasi</th>
                                                            <th rowspan="3" style="vertical-align: middle;">Aksi</th>
                                                        </tr>

                                                    </thead>

                                                    <tbody>
                                                        <?php
                                                        $i = 1;
                                                        foreach ($data as $d) { ?>
                                                            <tr>
                                                                <td><?= $i++; ?></td>
                                                                <td><?= $d->nik ?></td>
                                                                <td><?= $d->Nama ?></td>
                                                                <td><?= $d->jabatan ?></td>
                                                                <td><?= $d->lokasi ?></td>
                                                                <td>
                                                                    <a class="btn btn-sm btn-primary" href="<?= base_url(); ?>c_interview/detail/<?= $d->nik ?>">Detail</a>
                                                                    <a class="btn btn-sm btn-primary" href="<?= base_url(); ?>c_interview/print/<?= $d->nik ?>">Print</a>
                                                                    <a class="btn btn-sm btn-success" href="<?= base_url(); ?>c_interview/nilaihrd/<?= $d->nik ?>">Nilai</a>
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
                                    <?php include("v_footer.php"); ?>
                                    <!-- /footer content -->



                                    <!-- Modal -->
                                    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    ...
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                    <button type="button" class="btn btn-primary">Save changes</button>
                                                </div>
                                            </div>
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
                                    <!-- iCheck -->
                                    <script src="<?php echo base_url(); ?>assets/vendors/iCheck/icheck.min.js"></script>
                                    <!-- Datatables -->
                                    <script src="<?php echo base_url(); ?>assets/vendors/datatables.net/js/jquery.dataTables.min.js"></script>
                                    <script src="<?php echo base_url(); ?>assets/vendors/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
                                    <script src="<?php echo base_url(); ?>assets/vendors/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
                                    <script src="<?php echo base_url(); ?>assets/vendors/datatables.net-buttons-bs/js/buttons.bootstrap.min.js"></script>
                                    <script src="<?php echo base_url(); ?>assets/vendors/datatables.net-buttons/js/buttons.flash.min.js"></script>
                                    <script src="<?php echo base_url(); ?>assets/vendors/datatables.net-buttons/js/buttons.html5.min.js"></script>
                                    <script src="<?php echo base_url(); ?>assets/vendors/datatables.net-buttons/js/buttons.print.min.js"></script>
                                    <script src="<?php echo base_url(); ?>assets/vendors/datatables.net-fixedheader/js/dataTables.fixedHeader.min.js"></script>
                                    <script src="<?php echo base_url(); ?>assets/vendors/datatables.net-keytable/js/dataTables.keyTable.min.js"></script>
                                    <script src="<?php echo base_url(); ?>assets/vendors/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
                                    <script src="<?php echo base_url(); ?>assets/vendors/datatables.net-responsive-bs/js/responsive.bootstrap.js"></script>
                                    <script src="<?php echo base_url(); ?>assets/vendors/datatables.net-scroller/js/dataTables.scroller.min.js"></script>
                                    <script src="<?php echo base_url(); ?>assets/vendors/jszip/dist/jszip.min.js"></script>



                                    <script>
                                        $(document).ready(function() {
                                            $('#Datatable').DataTable();
                                        });
                                    </script>

                                    <!-- Custom Theme Scripts -->
                                    <script src="<?php echo base_url(); ?>assets/build/js/custom.min.js"></script>

</body>

</html>