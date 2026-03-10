<?php

require 'vendor/autoload.php';

use GuzzleHttp\Client;


ini_set('display_errors', 0);

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>TVIP | Detail Penilaian Karyawan </title>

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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@7.12.15/dist/sweetalert2.all.min.js"></script>
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/sweetalert2@7.12.15/dist/sweetalert2.min.css'>

    <style>
        .loader {
            width: 100%;
            height: 100%;
            position: fixed;
            top: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 9999;
            color: #FFF;
            display: none;
        }

        .loader-body {
            width: 100%;
            text-align: center;
            margin-top: 15%;
        }


        .preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 9999;
            background-color: black;
            opacity: 50%;
        }

        .preloader .loading {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            font: 14px arial;
        }
    </style>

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

                    <!--  -->
                    <div class="loader" id="loader">
                        <div class="loader-body">
                            <div class="col-md-12">
                                <img src="<?= base_url('assets/images/load.gif') ?>" alt="MOHON MENUNGGU..." title="MOHON MENUNGGU..." height="100px" width="100px" />
                            </div>
                            <div class="col-md-12 mt-2">
                                <button class="btn btn-primary" type="button" disabled>
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    LOADING...
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="preloader">
                        <div class="loading">
                            <img src="<?= base_url('assets/images/load.gif') ?>" alt="MOHON MENUNGGU..." title="MOHON MENUNGGU..." height="100px" width="100px">
                            <p class="text-light">Harap Tunggu</p>
                        </div>
                    </div>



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
                            <h3>FORM EVALUASI KINERJA KARYAWAN</h3>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <div class="row">
                        <div class="col-md-12 col-sm-12 ">

                            <div class="x_panel">
                                <div class="x_title">
                                    <div class="row mt-5">
                                        <div class="col-md-3">
                                            <h6>Tanggal Penilaian : <?= date("Y-m-d") ?></h6>
                                        </div>
                                        <div class="col-md-3">
                                            <h6>Periode Penilaian : 2023 - 2024 </h6>
                                        </div>
                                        <div class="col-md-3">
                                            <h6>Terbit / Revisi : /1 </h6>
                                        </div>
                                    </div>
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
                                    <div class="row">
                                        <div class="col-md-3">
                                            <!-- <input type="text" name="nama" id="nama" class=" form-control"> -->

                                            <label for="cp_jabatan"> NIK<span class="required">*</span></label>
                                            <br>
                                            <select onchange="getnik(this.value)" id="nik" class="form-control " name="nik" required>
                                                <option value="<?= $header->nik; ?>"><?= $header->nik; ?></option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">

                                            <label for="cp_jabatan"> Nama<span class="required">*</span></label>
                                            <br>
                                            <input class="form-control" readonly type="text" name="Nama" id="Nama" value="<?= $header->Nama; ?>">
                                        </div>
                                        <div class="col-md-3">

                                            <label for="cp_jabatan"> Jabatan<span class="required">*</span></label>
                                            <br>
                                            <input class="form-control" readonly type="text" name="jabatan" value="<?= $header->jabatan; ?>" id="jabatan">
                                        </div>
                                        <div class="col-md-3">

                                            <label for="cp_jabatan"> Lokasi<span class="required">*</span></label>
                                            <br>
                                            <input class="form-control" readonly type="text" name="Lokasi" value="<?= $header->lokasi; ?>" id="Lokasi">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <!-- <input type="text" name="nama" id="nama" class=" form-control"> -->

                                            <label for="cp_jabatan"> Pendidikan<span class="required">*</span></label>
                                            <br>
                                            <input class="form-control" readonly type="text" name="pendidikan" id="pendidikan">

                                        </div>
                                        <div class="col-md-3">
                                            <!-- <input type="text" name="nama" id="nama" class=" form-control"> -->

                                            <label for="cp_jabatan"> Departement / Divisi<span class="required">*</span></label>
                                            <br>
                                            <input class="form-control" value="<?= $header->divisi; ?>" readonly type="text" name="divisi" id="divisi">

                                        </div>
                                        <div class="col-md-3">

                                            <label for="cp_jabatan"> Tanggal Masuk Kerja<span class="required">*</span></label>
                                            <br>
                                            <input class="form-control" value="<?= $header->nik; ?>" readonly type="text" name="tglmasuk" id="tglmasuk">
                                        </div>
                                        <div class="col-md-3">

                                            <label for="cp_jabatan"> Tanggal Penilaian<span class="required">*</span></label>
                                            <br>
                                            <input class="form-control" readonly type="text" value="<?= $header->tgl_penilaian; ?>" name="tglpenilai" id="Lokasi">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <label class='mt-3' for="cp_jabatan"> Tujuan Penilaian <span class="required">*</span>:</label>
                                        <div class="col-md-1">
                                            <input type="hidden" name="finaltujuan" id="finaltujuan">

                                            <div class="col-md-1 ">
                                                <div class="form-check">
                                                    <br>
                                                    <input class="form-check-input" checked name="tujuanpenilaian" type="checkbox" value="Rotasi (Jabatan & Lokasi)" id="flexCheckChecked">
                                                    <label class="form-check-label" for="flexCheckChecked">
                                                        <?= $header->tujuanPenilaian; ?></label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card ">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        1. PRODUKTIFITAS
                                                        <table class="table table-striped table-bordered mt-4" border="1">
                                                            <tr>
                                                                <th>NO</th>
                                                                <th>KOPETENSI</th>
                                                                <th>INDIKATOR PERILAKU</th>
                                                                <th>SANGAT BAIK</th>
                                                                <th>BAIK</th>
                                                                <th>CUKUP</th>
                                                                <th>KURANG</th>
                                                                <th>SANGAT KURANG</th>
                                                                <th>TARGET</th>
                                                                <th> GAP</th>
                                                            </tr>
                                                            <?php
                                                            $i = 1;
                                                            foreach ($data as $k) { ?>
                                                                <tr>
                                                                    <td><?= $i++; ?></td>
                                                                    <td class="mb-2 mt-2"><?= $k->namaRating ?></td>
                                                                    <td><?= $k->namaRatingItem ?></td>
                                                                    <?php if ($k->finalRating == 5) { ?>
                                                                        <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="5" onclick="getCheckedValues(5)" checked disabled></td>
                                                                        <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="4" onclick="getCheckedValues(4)" disabled></td>
                                                                        <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="3" onclick="getCheckedValues(3)" disabled></td>
                                                                        <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="2" onclick="getCheckedValues(2)" disabled></td>
                                                                        <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="1" onclick="getCheckedValues(1)" disabled></td>

                                                                    <?php } else if ($k->finalRating == 4) { ?>
                                                                        <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="5" onclick="getCheckedValues(5)" disabled></td>
                                                                        <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="4" onclick="getCheckedValues(4)" checked disabled></td>
                                                                        <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="3" onclick="getCheckedValues(3)" disabled></td>
                                                                        <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="2" onclick="getCheckedValues(2)" disabled></td>
                                                                        <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="1" onclick="getCheckedValues(1)" disabled></td>

                                                                    <?php } else if ($k->finalRating == 3) { ?>
                                                                        <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="5" onclick="getCheckedValues(5)" disabled></td>
                                                                        <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="4" onclick="getCheckedValues(4)" disabled></td>
                                                                        <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="3" onclick="getCheckedValues(3)" checked disabled></td>
                                                                        <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="2" onclick="getCheckedValues(2)" disabled></td>
                                                                        <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="1" onclick="getCheckedValues(1)" disabled></td>

                                                                    <?php } else if ($k->finalRating == 2) { ?>
                                                                        <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="5" onclick="getCheckedValues(5)" disabled></td>
                                                                        <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="4" onclick="getCheckedValues(4)" disabled></td>
                                                                        <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="3" onclick="getCheckedValues(3)" disabled></td>
                                                                        <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="2" onclick="getCheckedValues(2)" checked disabled></td>
                                                                        <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="1" onclick="getCheckedValues(1)" disabled></td>
                                                                    <?php } else if ($k->finalRating == 1) { ?>
                                                                        <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="5" onclick="getCheckedValues(5)" disabled></td>
                                                                        <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="4" onclick="getCheckedValues(4)" disabled></td>
                                                                        <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="3" onclick="getCheckedValues(3)" disabled></td>
                                                                        <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="2" onclick="getCheckedValues(2)" disabled></td>
                                                                        <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="1" onclick="getCheckedValues(1)" checked disabled></td>
                                                                    <?php } else {
                                                                    } ?>
                                                                    <td><?= $k->targetNilai ?></td>
                                                                    <td><?php
                                                                        $hasil = ((int)$k->finalRating -  (int) $k->targetNilai);
                                                                        echo $hasil;
                                                                        ?></td>
                                                                </tr>
                                                            <?php } ?>
                                                            <tr>
                                                                <td colspan="7">TOTAL :</td>
                                                                <td colspan="7">
                                                                    <h6><input type="text" name="totalproduktifitas" class="form-control totalallfinal" readonly id="total" value="<?= $produktifitas->totalRating ?>"></h6>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                        </form>
                                                        <div class="col-md-12">
                                                            2. CORE VALUE
                                                            <table class="table table-striped table-bordered mt-4" border="1">
                                                                <tr>
                                                                    <th>NO</th>
                                                                    <th>KOPETENSI</th>
                                                                    <th>INDIKATOR PERILAKU</th>
                                                                    <th>SANGAT BAIK</th>
                                                                    <th>BAIK</th>
                                                                    <th>CUKUP</th>
                                                                    <th>KURANG</th>
                                                                    <th>SANGAT KURANG</th>
                                                                    <th>TARGET</th>
                                                                    <th> GAP</th>
                                                                </tr>
                                                                <?php
                                                                $i = 1;
                                                                foreach ($datacore as $k) { ?>
                                                                    <tr>
                                                                        <td><?= $i++; ?></td>
                                                                        <td class="mb-2 mt-2"><?= $k->namaRating ?></td>
                                                                        <td><?= $k->namaRatingItem ?></td>
                                                                        <?php if ($k->finalRating == 5) { ?>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="5" onclick="getCheckedValues(5)" checked disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="4" onclick="getCheckedValues(4)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="3" onclick="getCheckedValues(3)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="2" onclick="getCheckedValues(2)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="1" onclick="getCheckedValues(1)" disabled></td>

                                                                        <?php } else if ($k->finalRating == 4) { ?>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="5" onclick="getCheckedValues(5)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="4" onclick="getCheckedValues(4)" checked disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="3" onclick="getCheckedValues(3)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="2" onclick="getCheckedValues(2)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="1" onclick="getCheckedValues(1)" disabled></td>

                                                                        <?php } else if ($k->finalRating == 3) { ?>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="5" onclick="getCheckedValues(5)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="4" onclick="getCheckedValues(4)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="3" onclick="getCheckedValues(3)" checked disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="2" onclick="getCheckedValues(2)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="1" onclick="getCheckedValues(1)" disabled></td>

                                                                        <?php } else if ($k->finalRating == 2) { ?>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="5" onclick="getCheckedValues(5)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="4" onclick="getCheckedValues(4)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="3" onclick="getCheckedValues(3)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="2" onclick="getCheckedValues(2)" checked disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="1" onclick="getCheckedValues(1)" disabled></td>
                                                                        <?php } else if ($k->finalRating == 1) { ?>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="5" onclick="getCheckedValues(5)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="4" onclick="getCheckedValues(4)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="3" onclick="getCheckedValues(3)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="2" onclick="getCheckedValues(2)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="1" onclick="getCheckedValues(1)" checked disabled></td>
                                                                        <?php } else {
                                                                        } ?>
                                                                        <td><?= $k->targetNilai ?></td>
                                                                        <td><?php
                                                                            $hasil = ((int)$k->targetNilai -  (int) $k->finalRating);
                                                                            echo $hasil;
                                                                            ?></td>
                                                                    </tr>
                                                                <?php } ?>
                                                                <tr>
                                                                    <td colspan="7">TOTAL :</td>
                                                                    <td colspan="7">
                                                                        <h6><input type="text" name="totalproduktifitas" class="form-control totalallfinal" readonly id="total" value="<?= $core->totalRating ?>"></h6>
                                                                    </td>
                                                                </tr>
                                                            </table>
                                                            </form>
                                                        </div>
                                                        <div class="col-md-12">
                                                            3. MANAGERIAL
                                                            <table class="table table-striped table-bordered mt-4" border="1">
                                                                <tr>
                                                                    <th>NO</th>
                                                                    <th>KOPETENSI</th>
                                                                    <th>INDIKATOR PERILAKU</th>
                                                                    <th>SANGAT BAIK</th>
                                                                    <th>BAIK</th>
                                                                    <th>CUKUP</th>
                                                                    <th>KURANG</th>
                                                                    <th>SANGAT KURANG</th>
                                                                    <th>TARGET</th>
                                                                    <th> GAP</th>
                                                                </tr>
                                                                <?php
                                                                $i = 1;
                                                                foreach ($datamanagerial as $k) { ?>
                                                                    <tr>
                                                                        <td><?= $i++; ?></td>
                                                                        <td class="mb-2 mt-2"><?= $k->namaRating ?></td>
                                                                        <td><?= $k->namaRatingItem ?></td>
                                                                        <?php if ($k->finalRating == 5) { ?>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="5" onclick="getCheckedValues(5)" checked disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="4" onclick="getCheckedValues(4)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="3" onclick="getCheckedValues(3)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="2" onclick="getCheckedValues(2)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="1" onclick="getCheckedValues(1)" disabled></td>

                                                                        <?php } else if ($k->finalRating == 4) { ?>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="5" onclick="getCheckedValues(5)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="4" onclick="getCheckedValues(4)" checked disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="3" onclick="getCheckedValues(3)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="2" onclick="getCheckedValues(2)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="1" onclick="getCheckedValues(1)" disabled></td>

                                                                        <?php } else if ($k->finalRating == 3) { ?>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="5" onclick="getCheckedValues(5)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="4" onclick="getCheckedValues(4)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="3" onclick="getCheckedValues(3)" checked disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="2" onclick="getCheckedValues(2)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="1" onclick="getCheckedValues(1)" disabled></td>

                                                                        <?php } else if ($k->finalRating == 2) { ?>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="5" onclick="getCheckedValues(5)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="4" onclick="getCheckedValues(4)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="3" onclick="getCheckedValues(3)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="2" onclick="getCheckedValues(2)" checked disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="1" onclick="getCheckedValues(1)" disabled></td>
                                                                        <?php } else if ($k->finalRating == 1) { ?>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="5" onclick="getCheckedValues(5)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="4" onclick="getCheckedValues(4)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="3" onclick="getCheckedValues(3)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="2" onclick="getCheckedValues(2)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="1" onclick="getCheckedValues(1)" checked disabled></td>
                                                                        <?php } else {
                                                                        } ?>
                                                                        <td><?= $k->targetNilai ?></td>
                                                                        <td><?php
                                                                            $hasil = ((int)$k->finalRating -  (int) $k->targetNilai);
                                                                            echo $hasil;
                                                                            ?></td>
                                                                    </tr>
                                                                <?php } ?>
                                                                <tr>
                                                                    <td colspan="7">TOTAL :</td>
                                                                    <td colspan="7">
                                                                        <h6><input type="text" name="totalproduktifitas" class="form-control totalallfinal" readonly id="total" value="<?= $managerial->totalRating ?>"></h6>
                                                                    </td>
                                                                </tr>
                                                            </table>
                                                            </form>
                                                        </div>
                                                        <div class="col-md-12">
                                                            4. Disiplin
                                                            <table class="table table-striped table-bordered mt-4" border="1">
                                                                <tr>
                                                                    <th>NO</th>
                                                                    <th>KOPETENSI</th>
                                                                    <th>INDIKATOR PERILAKU</th>
                                                                    <th>SANGAT BAIK</th>
                                                                    <th>BAIK</th>
                                                                    <th>CUKUP</th>
                                                                    <th>KURANG</th>
                                                                    <th>SANGAT KURANG</th>
                                                                    <th>TARGET</th>
                                                                    <th> GAP</th>
                                                                </tr>
                                                                <?php
                                                                $i = 1;
                                                                foreach ($datadisiplin as $k) { ?>
                                                                    <tr>
                                                                        <td><?= $i++; ?></td>
                                                                        <td class="mb-2 mt-2"><?= $k->namaRating ?></td>
                                                                        <td><?= $k->namaRatingItem ?></td>
                                                                        <?php if ($k->finalRating == 5) { ?>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="5" onclick="getCheckedValues(5)" checked disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="4" onclick="getCheckedValues(4)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="3" onclick="getCheckedValues(3)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="2" onclick="getCheckedValues(2)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="1" onclick="getCheckedValues(1)" disabled></td>

                                                                        <?php } else if ($k->finalRating == 4) { ?>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="5" onclick="getCheckedValues(5)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="4" onclick="getCheckedValues(4)" checked disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="3" onclick="getCheckedValues(3)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="2" onclick="getCheckedValues(2)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="1" onclick="getCheckedValues(1)" disabled></td>

                                                                        <?php } else if ($k->finalRating == 3) { ?>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="5" onclick="getCheckedValues(5)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="4" onclick="getCheckedValues(4)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="3" onclick="getCheckedValues(3)" checked disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="2" onclick="getCheckedValues(2)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="1" onclick="getCheckedValues(1)" disabled></td>

                                                                        <?php } else if ($k->finalRating == 2) { ?>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="5" onclick="getCheckedValues(5)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="4" onclick="getCheckedValues(4)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="3" onclick="getCheckedValues(3)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="2" onclick="getCheckedValues(2)" checked disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="1" onclick="getCheckedValues(1)" disabled></td>
                                                                        <?php } else if ($k->finalRating == 1) { ?>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="5" onclick="getCheckedValues(5)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="4" onclick="getCheckedValues(4)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="3" onclick="getCheckedValues(3)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="2" onclick="getCheckedValues(2)" disabled></td>
                                                                            <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="1" onclick="getCheckedValues(1)" checked disabled></td>
                                                                        <?php } else {
                                                                        } ?>
                                                                        <td><?= $k->targetNilai ?></td>
                                                                        <td><?php
                                                                            $hasil = ((int)$k->finalRating -  (int) $k->targetNilai);
                                                                            echo $hasil;
                                                                            ?></td>
                                                                    </tr>
                                                                <?php } ?>
                                                                <tr>
                                                                    <td colspan="7">TOTAL :</td>
                                                                    <td colspan="7">
                                                                        <h6><input type="text" name="totalproduktifitas" class="form-control totalallfinal" readonly id="total" value="<?= $disiplin->totalRating ?>"></h6>
                                                                    </td>
                                                                </tr>
                                                            </table>
                                                            </form>
                                                        </div>

                                                        <!-- </div> -->

                                                        <div class="col-md-12 mt-5 mb-5">
                                                            <form action="<?= base_url(); ?>C_interview/insertKategori6" method="post" name="kategori4" data-parsley-validate class="form-horizontal form-label-left" enctype="multipart/form-data">

                                                                5. KINERJA KARYAWAN
                                                                <table border="1" class="table table-striped table-bordered mt-4">
                                                                    <tr>
                                                                        <th>NO</th>
                                                                        <th>URAIAN KINERJA BERDASARKAN KPI PERSONAL</th>
                                                                        <th>BOBOT KPI</th>
                                                                        <th>TARGET KPI</th>
                                                                        <th>REALISTIS KPI</th>
                                                                        <th>SKOR KPI</th>
                                                                        <th>NILAI KPI</th>
                                                                    </tr>
                                                                    <?php
                                                                    $i = 1;
                                                                    foreach ($kinerja as $k) { ?>
                                                                        <tr>
                                                                            <td><?= $i++; ?></td>
                                                                            <td><?= $k->namakpi ?></td>
                                                                            <td class="text-center"><input type="number" name="bobotkpi[]" onchange="getbobotkpi()" value="<?= $k->bobotkpi; ?>" readonly class="form-control" id="bobot<?= $i ?>"></td>
                                                                            <td class="text-center"><input type="number" name="targetkpi[]" class="form-control" onkeyup='getTargetkpi(this)' id="targetkpi<?= $i ?>" readonly value="<?= $k->targetkpi; ?>"></td>
                                                                            <td class="text-center"><input type="number" name="realisasikpi[]" class="form-control" onkeyup='getTargetkpi(this)' id="realisasikpi<?= $i ?>" readonly value="<?= $k->realisasikpi; ?>"></td>
                                                                            <td class="text-center"><input type="number" name="skor[]" class="form-control" id="skor<?= $i ?>" value="<?= $k->skorkpi; ?>" readonly></td>
                                                                            <td class="text-center"><input type="number" name="nilaikpi[]" class="form-control" id="nilaikpi<?= $i ?>" value="<?= $k->nilaikpi; ?>" readonly></td>

                                                                        </tr>
                                                                    <?php } ?>
                                                                    <tr>
                                                                        <td colspan="2">SUB TOTAL NILAI:</td>
                                                                        <td colspan="1"><input type="text" class="form-control" name="totalkpi" readonly id="totalkpi"></td>
                                                                        <td colspan="3"></td>
                                                                        <td colspan="6"><input type="text" class="form-control" name="namekpi" readonly id="totalnilai"></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td colspan="6">NILAI KESELURUHAN (V) dengan bobot 60% :</td>
                                                                        <td colspan="6"><input type="text" class="form-control" name="totalkeseluruhan" readonly id="totalkeseluruhan"></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td colspan="6">TOTAL NILAI KESELURUHAN (Total Nilai I + II + III + IV + V) :</td>
                                                                        <td colspan="6"><input type="text" name="totalall" id="totalall" class="form-control" readonly></td>
                                                                    </tr>
                                                                </table>

                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="card">
                                                            <div class="card-header">
                                                                CATATAN SEBAGAI BAHAN MASUKKAN TERHADAP KARYAWAN YANG DINILAI
                                                            </div>
                                                            <div class="card-body">
                                                                <blockquote class="blockquote mb-0">
                                                                    <textarea class="form-control" readonly name="masukan" id="masukan" cols="30" rows="10"><?= $catatan->catatan_1 ?></textarea>
                                                                </blockquote>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="card">
                                                            <div class="card-header">
                                                                TANGGAPAN KARYAWAN YANG DI NILAI </div>
                                                            <div class="card-body">
                                                                <blockquote class="blockquote mb-0">
                                                                    <textarea class="form-control" name="tanggapan" readonly id="tanggapan" cols="30" rows="10"><?= $catatan->catatan_2 ?></textarea>
                                                                </blockquote>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12 mt-3">
                                                        <form action="<?= base_url(); ?>C_interview/insertkategori5" method="post" name="kategori4" data-parsley-validate class="form-horizontal form-label-left" enctype="multipart/form-data">

                                                            <h6>KESIMPULAN :</h6>
                                                    </div>


                                                    <div class="col-md-12">
                                                        <?php if ($catatan->kesimpulan == 1) { ?>
                                                            <div class="col-md-1">
                                                                <div class="form-check">
                                                                    <br>
                                                                    <input class="form-check-input" checked name="kesimpulan[]" type="checkbox" value="" id="flexCheckChecked">
                                                                    <label class="form-check-label" for="flexCheckChecked">
                                                                        Tidak diperpanjang masa kontrak kerja </label>
                                                                </div>
                                                            </div>
                                                        <?php } else if ($catatan->kesimpulan == 1) { ?>
                                                            <div class="col-md-1 ">
                                                                <div class="form-check">
                                                                    <br>
                                                                    <input class="form-check-input" name="kesimpulan[]" type="checkbox" value="" id="flexCheckChecked">
                                                                    <label class="form-check-label" for="flexCheckChecked">
                                                                        Diperpanjang masa kontrak kerja </label>
                                                                </div>
                                                            </div>
                                                        <?php } else if ($catatan->kesimpulan == 2) { ?>
                                                            <div class="col-md-1 ">
                                                                <div class="form-check">
                                                                    <br>
                                                                    <input class="form-check-input" name="kesimpulan[]" type="checkbox" value="" id="flexCheckChecked">
                                                                    <label class="form-check-label" for="flexCheckChecked">
                                                                        Diangkat menjadi karyawan tetap </label>
                                                                </div>
                                                            </div>
                                                        <?php } else if ($catatan->kesimpulan == 3) { ?>
                                                            <div class="col-md-1 ">
                                                                <div class="form-check">
                                                                    <br>
                                                                    <input class="form-check-input" name="kesimpulan[]" type="checkbox" value="" id="flexCheckChecked">
                                                                    <label class="form-check-label" for="flexCheckChecked">
                                                                        Promosi jabatan </label>
                                                                </div>
                                                            </div>
                                                        <?php } else if ($catatan->kesimpulan == 4) { ?>
                                                            <div class="col-md-1 ">
                                                                <div class="form-check">
                                                                    <br>
                                                                    <input class="form-check-input" name="kesimpulan[]" type="checkbox" value="" id="flexCheckChecked">
                                                                    <label class="form-check-label" for="flexCheckChecked">
                                                                        Demosi Jabatan </label>
                                                                </div>
                                                            </div>
                                                        <?php } else if ($catatan->kesimpulan == 5) { ?>
                                                            <div class="col-md-1 ">
                                                                <div class="form-check">
                                                                    <br>
                                                                    <input class="form-check-input" name="kesimpulan[]" type="checkbox" value="" id="flexCheckChecked">
                                                                    <label class="form-check-label" for="flexCheckChecked">
                                                                        Penyesuaian jabatan </label>
                                                                </div>
                                                            </div>
                                                        <?php } ?>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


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
                    <script>
                        $(document).ready(function() {
                            $('#nik').select2();
                            // getchektotalall();

                        });

                        function getnik(x) {
                            $.ajax({
                                url: '<?= base_url('c_interview/getapi') ?>',
                                method: 'POST',
                                data: {
                                    'nik': x,
                                },
                                dataType: 'JSON',
                                success: function(data) {
                                    $("#Nama").val(data.nama_karyawan_struktur)
                                    $("#jabatan").val(data.jabatan_karyawan)
                                    $("#Lokasi").val(data.lokasi_struktur)
                                    $("#tglmasuk").val(data.join_date_struktur)
                                    $("#divisi").val(data.dept_struktur)
                                    $(".nikcore").val(x)
                                }
                            });
                        }


                        function tujuanPenilaian(x) {
                            var squaredNumbers = $("#finaltujuan").val(x)
                            // alert(x);
                        }
                    </script>
                    <script>
                        // Mendapatkan semua elemen checkbox
                        const checkboxes = document.querySelectorAll('.form-check-input');

                        // Menambahkan event listener ke setiap checkbox
                        checkboxes.forEach(checkbox => {
                            checkbox.addEventListener('change', function() {
                                // Jika checkbox yang dipilih
                                if (this.checked) {
                                    // Membatalkan pilihan pada checkbox lainnya
                                    checkboxes.forEach(otherCheckbox => {
                                        if (otherCheckbox !== this) {
                                            otherCheckbox.checked = false;
                                        }
                                    });
                                }
                            });
                        });

                        // function sum(map) {
                        //     let total = 0;

                        //     for (let value of map.values()) {
                        //         total += value;
                        //     }

                        //     return total;
                        // }

                        function sumArray(arr = NULL) {
                            // Memastikan bahwa parameter arr adalah sebuah array
                            if (!Array.isArray(arr)) {
                                throw new Error('Parameter harus berupa array');
                            }
                            if (arr.length === 0) {
                                console.log("Array kosong");
                                return;
                            }

                            // Menggunakan metode reduce untuk menjumlahkan elemen-elemen dalam array
                            return arr.reduce(function(total, current) {
                                return parseInt(total) + parseInt(current);
                            }); // Nilai awal total adalah 0
                        }




                        function getCheckedValues(x) {
                            // var checkboxes = document.querySelectorAll('input[name="produktifitasvalue"]:checked');
                            var checkboxes = x;
                            var checkedValues = [];
                            // var test = checkboxes.map(checkboxes);
                            var squaredNumbers = $("input[name='produktifitasvalue[]']:checked").map(function() {
                                var qtywithKoma = this.value;
                                var qtybersih = qtywithKoma.replace(/[^0-9]+/g, "");
                                qtybersih = (qtybersih == '') ? 0 : qtybersih;
                                return qtybersih;
                            }).get();

                            var sumarray = sumArray(squaredNumbers);
                            $("#total").val(sumarray);
                            getchektotalall();
                            return sumarray;

                        }

                        function getCheckedValues2(x) {
                            // var checkboxes = document.querySelectorAll('input[name="produktifitasvalue"]:checked');
                            var checkboxes = x;
                            var checkedValues = [];
                            // var test = checkboxes.map(checkboxes);
                            var squaredNumbers = $("input[name='coreValue[]']:checked").map(function() {
                                var datanilai = this.value;
                                return datanilai;
                            }).get();

                            // checkedValues.push(checkboxes);
                            // console.log(squaredNumbers)
                            var sumarray = sumArray(squaredNumbers);
                            $("#totalkesimpulancore").val(sumarray);
                            getchektotalall();
                            return sumarray;


                        }

                        function getCheckedValues3(x) {
                            // var checkboxes = document.querySelectorAll('input[name="produktifitasvalue"]:checked');
                            var checkboxes = x;
                            var checkedValues = [];
                            // var test = checkboxes.map(checkboxes);
                            var squaredNumbers = $("input[name='managerial[]']:checked").map(function() {
                                var datanilai = this.value;
                                return datanilai;
                            }).get();

                            // checkedValues.push(checkboxes);
                            // console.log(squaredNumbers)
                            var sumarray = sumArray(squaredNumbers);
                            $("#totalkesimpulanmanagerial").val(sumarray);
                            getchektotalall();
                            return sumarray;


                        }

                        function getCheckedValues4(x) {
                            // var checkboxes = document.querySelectorAll('input[name="produktifitasvalue"]:checked');
                            var checkboxes = x;
                            var checkedValues = [];
                            // var test = checkboxes.map(checkboxes);
                            var squaredNumbers = $("input[name='disiplin[]']:checked").map(function() {
                                var datanilai = this.value;
                                return datanilai;
                            }).get();

                            // checkedValues.push(checkboxes);
                            // console.log(squaredNumbers)
                            var sumarray = sumArray(squaredNumbers);
                            $("#totalkesimpulandisiplin").val(sumarray);
                            getchektotalall();
                            return sumarray;


                        }


                        $(document).on('submit', "form[name='header']", function(e) {
                            e.preventDefault();
                            var post = new FormData(this);
                            var self = this;
                            let option = {};
                            option['method'] = 'POST';
                            option['url'] = $(this).attr('action');
                            option['data'] = post;
                            option['processData'] = false;
                            option['contentType'] = false;
                            var trigger = false;
                            $('#loader').show();

                            $.each($(this).serializeArray(), function() {
                                if (this.value.length > 0)
                                    trigger = true;
                            });

                            if (trigger)

                                $.ajax(option).done(function(msg) {
                                    $('#loader').hide();

                                    // alert('Data berhasil disimpan '+msg);

                                    swal("", "Data berhasil Ditambahkan ", "success" + msg);

                                    // $(self).find('input,select,textarea,button,checkbox').each(function(i, element) {
                                    //     $(element).prop('disabled', true);
                                    // });
                                    $(".button1").prop("disabled", true)
                                    $("[name='produktifitasvalue[]']").prop("disabled", true)

                                });
                            // } else {

                            //     swal("", "Perhatikan penginputan ", "info");
                            //     $('#loader').hide();

                            // }
                        });





                        $(".preloader").hide();
                    </script>


                    <script>
                        function simpankategori1() {
                            // alert("ss");
                            var count = document.querySelectorAll('input[name="coreValue"]');
                            var checkboxes = document.querySelectorAll('input[name="coreValue"]:checked');

                            // Checkbox telah dicentang, formulir dapat dikirim


                            var coreValue = $("input[name='coreValue[]']:checked").map(function() {
                                var datanilai = this.value;
                                return datanilai;
                            }).get();
                            var idtotalcore = $("input[name='idtotalcore']").val();
                            var totalkesimpulancore = $("input[name='totalkesimpulancore']").val();
                            var idcoreValue = $("input[name='idcoreValue']").val();
                            var idratingitem = $("input[name='idratingitemcv[]']").map(function() {
                                var datanilai = this.value;
                                return datanilai;
                            }).get();
                            var nikcore = $(".nikcore").val();
                            // var totalkesimpulancore = $(".totalcore").val();

                            var myurl = "<?= base_url(); ?>C_interview/insertKategori1";
                            $.ajax({
                                url: myurl,
                                type: "POST",
                                dataType: "JSON",
                                data: {
                                    coreValue: coreValue, // untuk nilai rating
                                    nikcore: nikcore, // untuk nik 
                                    idratingitem: idratingitem, // untuk id rating
                                    idtotalcore: idtotalcore, // id untuk total kesimpulan rating
                                    totalkesimpulancore: totalkesimpulancore, // untuk  total kesimpulan rating
                                    idcoreValue: idcoreValue // untuk  total kesimpulan rating

                                },
                                beforeSend: function() {
                                    $('#loader').show();
                                },
                                success: function(data) {
                                    // console.log(data.hasil);

                                    if (data.hasil == 'true') {
                                        swal("", "Data berhasil Ditambahkan ", "success");
                                        $(".button2").prop("disabled", true)
                                        $("[name='coreValue[]']").prop("disabled", true)


                                    } else if (data.hasil == 'false') {
                                        swal("", "Perhatikan penginputan ", "info");

                                    }





                                },
                                complete: function() {
                                    $('#loader').delay(100).fadeOut();
                                },
                            });

                        }

                        function simpankategori2() {
                            // alert("ss");
                            var managerial = $("input[name='managerial[]']:checked").map(function() {
                                var datanilai = this.value;
                                return datanilai;
                            }).get();
                            var idratingitem = $("input[name='idratingitemmanagerial[]").map(function() {
                                var datanilai = this.value;
                                return datanilai;
                            }).get();
                            var nikcore = $(".nikcore").val();
                            var idtotalmanagerial = $("#idtotalmanagerial").val();
                            var totalkesimpulanmanagerial = $("#totalkesimpulanmanagerial").val();

                            var myurl = "<?= base_url(); ?>C_interview/insertKategori2";
                            $.ajax({
                                url: myurl,
                                type: "POST",
                                dataType: "JSON",
                                data: {
                                    managerial: managerial, // untuk nilai rating
                                    nikcore: nikcore, // untuk nik 
                                    idratingitem: idratingitem, // untuk id rating
                                    idtotalmanagerial: idtotalmanagerial, // id untuk total kesimpulan rating
                                    totalkesimpulanmanagerial: totalkesimpulanmanagerial // untuk  total kesimpulan rating
                                },
                                beforeSend: function() {
                                    $('#loader').show();
                                },
                                success: function(data) {
                                    console.log(data.hasil);
                                    if (data.hasil == 'true') {
                                        swal("", "Data berhasil Ditambahkan ", "success");
                                        $(".button3").prop("disabled", true)
                                        $("[name='managerial[]']").prop("disabled", true)

                                    } else if (data.hasil == 'false') {
                                        swal("", "Perhatikan penginputan ", "info");

                                    }



                                },
                                complete: function() {

                                    $('#loader').delay(100).fadeOut();
                                },
                            });
                        }

                        function simpankategori3() {
                            // alert("ss");
                            var squaredNumbers = $("input[name='disiplin[]']:checked").map(function() {
                                var datanilai = this.value;
                                return datanilai;
                            }).get();

                            var idratingitem = $("input[name='idratingitem[]']:checked").map(function() {
                                var datanilai = this.value;
                                return datanilai;
                            }).get();

                            var nikcore = $(".nikcore").val();

                            var myurl = "<?= base_url(); ?>C_interview/insertKategori4";
                            $.ajax({
                                url: myurl,
                                type: "POST",
                                dataType: "JSON",
                                data: {
                                    managerial: managerial, // untuk nilai rating
                                    nikcore: nikcore, // untuk nik 
                                    idratingitem: idratingitem, // untuk id rating
                                    idtotalmanagerial: idtotalmanagerial, // id untuk total kesimpulan rating
                                    totalkesimpulanmanagerial: totalkesimpulanmanagerial // untuk  total kesimpulan rating
                                },
                                beforeSend: function() {
                                    $('#loader').show();
                                },
                                success: function(data) {
                                    // console.log(data.hasil);

                                    if (data.hasil == 'true') {
                                        swal("", "Data berhasil Ditambahkan ", "success");
                                        $(".button2").prop("disabled", true)
                                        $("[name='managerial[]']").prop("disabled", true)

                                    } else if (data.hasil == 'false') {
                                        swal("", "Perhatikan penginputan ", "info");

                                    }

                                },
                                complete: function() {
                                    swal("", "Data berhasil Ditambahkan ", "success");
                                    $(".button2").prop("disabled", true)
                                    $("[name='managerial[]']").prop("disabled", true)

                                    $('#loader').delay(100).fadeOut();
                                },
                            });
                        }


                        function kategoricatatan() {
                            // alert("ss");
                            var kesimpulan = $("input[name='kesimpulan[]']:checked").map(function() {
                                var datanilai = this.value;
                                return datanilai;
                            }).get();
                            var masukan = $("#masukan").val();
                            var tanggapan = $("#tanggapan").val();
                            var nikcore = $(".nikcore").val();

                            var myurl = "<?= base_url(); ?>C_interview/insertKategori1";
                            $.ajax({
                                url: myurl,
                                type: "POST",
                                dataType: "JSON",
                                data: {
                                    tanggapan: tanggapan,
                                    nikcore: nikcore,
                                    masukan: masukan,
                                    kesimpulan: kesimpulan
                                },
                                beforeSend: function() {
                                    $('#loader').show();
                                },
                                success: function(data) {
                                    // console.log(data.hasil);






                                },
                                complete: function() {
                                    swal("", "Data berhasil Ditambahkan ", "success");
                                    $(".button2").prop("disabled", true)
                                    $("[name='tanggapan']").prop("disabled", true)
                                    $("[name='kesimpulan[]']").prop("disabled", true)
                                    $("[name='masukan']").prop("disabled", true)

                                    $('#loader').delay(100).fadeOut();
                                },
                            });
                        }


                        function getchektotalall() {
                            // var checkboxes = document.querySelectorAll('input[name="produktifitasvalue"]:checked');
                            // var kategori1 = getCheckedValues();
                            // var kategori2 = getCheckedValues2();
                            // var kategori3 = getCheckedValues3();

                            var total = $(".totalallfinal").map(function() {
                                var totalwithkoma = this.value;
                                var totalbersih = totalwithkoma.replace(/[^0-9]+/g, "");
                                totalbersih = (totalbersih == '') ? 0 : totalbersih;
                                return totalbersih;
                            }).get();



                            var sumarray = sumArray(total);
                            var hasilsummary = parseInt(sumarray) * 0.4;
                            var totalkeseluruhan = Math.round(hasilsummary, 2);
                            var hasilfinalsummarray = parseInt(hasilsummary) + parseInt(totalkeseluruhan);

                            $("#totalall").val(hasilfinalsummarray);
                            $("#totalallv").val(Math.round(hasilsummary, 2));
                            // console.log(total);

                        }


                        function getbobotkpi(x) {
                            var bobotkpi = $("input[name='bobotkpi[]']").map(function() {
                                var qtywithKoma = this.value;
                                var qtybersih = qtywithKoma.replace(/[^0-9]+/g, "");
                                qtybersih = (qtybersih == '') ? 0 : qtybersih;
                                return qtybersih;
                            }).get();
                            var sumarray = sumArray(bobotkpi);
                            if (sumarray > 100) {
                                swal("", "Mohon perhatikan total nilai ", "info");
                                $("#totalkpi").val('');
                            } else {
                                $("#totalkpi").val(sumarray);

                            }

                            getchektotalall();

                        }

                        function getTargetkpi(e) {

                            var elmenID = e.id;
                            var x = elmenID.match(/\d+/)[0] // replace string ke number
                            var targetkpi = document.getElementById('targetkpi' + x).value;
                            var nankpi = targetkpi.replace(/[^0-9]+/g, "");
                            var postkpi = (nankpi == '') ? 0 : nankpi;

                            var realkpi = document.getElementById('realisasikpi' + x).value;
                            var nanrealkpi = realkpi.replace(/[^0-9]+/g, "");
                            var postrealkpi = (nankpi == '') ? 0 : nanrealkpi;

                            var bobotkpi = document.getElementById('bobot' + x).value;
                            var nanbobotkpi = bobotkpi.replace(/[^0-9]+/g, "");
                            var postbobotkpi = (nankpi == '') ? 0 : bobotkpi;

                            var finalcountskor = (parseInt(postrealkpi) / parseInt(postkpi)) * 100;
                            var finalcountnilai = (parseInt(postbobotkpi) * parseInt(finalcountskor)) / 100;

                            finalcountskor = (finalcountskor == '') ? 0 : finalcountskor;
                            finalcountnilai = (finalcountnilai == '') ? 0 : finalcountnilai;

                            $('#skor' + x).val(finalcountskor);
                            $('#skor' + x).prop("readonly", true);
                            $('#nilaikpi' + x).val(finalcountnilai);
                            $('#nilaikpi' + x).prop("readonly", true);
                            getnilaikpi();
                            // alert(finalcount);
                        }

                        function getnilaikpi() {
                            var bobotkpi = $("input[name='nilaikpi[]']").map(function() {
                                var qtywithKoma = this.value;
                                var qtybersih = qtywithKoma.replace(/[^0-9]+/g, "");
                                qtybersih = (qtybersih == '') ? 0 : qtybersih;
                                return qtybersih;
                            }).get();
                            // alert(bobotkpi);

                            var sumarray = sumArray(bobotkpi);
                            if (sumarray < 100) {
                                result = sumarray * 0.6; // Jika M58 < 100, hasilnya M58 * 60%
                            } else {
                                swal("", "Nilai max 60 ", "info");
                                result = 60; // Jika M58 >= 100, hasilnya 60
                            }
                            // var valuefinal = sumary.replace(/[^0-9]+/g, "");
                            // valuefinal = (valuefinal == '') ? 0 : valuefinal;

                            $("#totalnilai").val(sumarray);
                            $("#totalkeseluruhan").val(result);
                            getchektotalall();

                        }

                        function keseluruhanbobot(x) {
                            if (x < 100) {
                                result = x * 0.6; // Jika M58 < 100, hasilnya M58 * 60%
                            } else {
                                result = 60; // Jika M58 >= 100, hasilnya 60
                            }

                        }
                    </script>

</body>

</html>