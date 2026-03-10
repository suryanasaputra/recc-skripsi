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

    <title>TVIP | Form Penilaian Karyawan </title>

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

        .select-kpi {
            width: 100px;
        }

        .input-realisasi {
            width: 70px;
        }

        .input-kpi {
            width: 100px;
        }

        .merge {
            margin-top: 100px;
        }
    </style>

</head>


<body class="nav-sm">

    <div class="container body">
        <div class="main_container">
            <div class="col-md-3 left_col">
                <div class="left_col scroll-view">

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
                                    <?php

                                    $client = new Client([
                                        'base_uri' => 'https://hrd.tvip.co.id/'
                                    ]);

                                    $respon = $client->request('GET', "rest_server/master/karyawan/index", ['auth' => ['admin', 'Databa53']]);

                                    $data = Json_decode($respon->getBody()->getContents(), true);

                                    $nilai = count($data['data']);
                                    ?>
                                    <form name="header" action="<?php echo base_url('c_interview/insertheader'); ?>" method="post" data-parsley-validate class="form-horizontal form-label-left" enctype="multipart/form-data">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <input type="hidden" name="" id="statuskaryawan" value="" class=" form-control">

                                                <label for="cp_jabatan"> NIK<span class="required">*</span></label>
                                                <br>
                                                <select onchange="getnik(this.value)" id="nik" class="form-control " name="nik" required>
                                                    <option value="">Pilih NIK Karyawan</option>

                                                    <?php

                                                    for ($i = 0; $i < $nilai; $i++) {
                                                    ?>

                                                        <option value="<?= $data['data'][$i]['nik_baru']; ?>"> <?= $data['data'][$i]['nama_karyawan_struktur']; ?> - <?= $data['data'][$i]['nik_baru']; ?> </option>

                                                    <?php } ?>
                                                </select>
                                            </div>
                                            <div class="col-md-3">

                                                <label for="cp_jabatan"> Nama<span class="required">*</span></label>
                                                <br>
                                                <input class="form-control" readonly type="text" name="nama" id="Nama">
                                            </div>
                                            <div class="col-md-3">

                                                <label for="cp_jabatan"> Jabatan<span class="required">*</span></label>
                                                <br>
                                                <input class="form-control" readonly type="text" name="jabatan" id="jabatan">
                                            </div>
                                            <div class="col-md-3">

                                                <label for="cp_jabatan"> Lokasi<span class="required">*</span></label>
                                                <br>
                                                <input class="form-control" readonly type="text" name="Lokasi" id="Lokasi">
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
                                                <input class="form-control" readonly type="text" name="divisi" id="divisi">

                                            </div>
                                            <div class="col-md-3">

                                                <label for="cp_jabatan"> Tanggal Masuk Kerja<span class="required">*</span></label>
                                                <br>
                                                <input class="form-control" readonly type="text" name="tglmasuk" id="tglmasuk">
                                            </div>
                                            <div class="col-md-3">

                                                <label for="cp_jabatan"> Tanggal Penilaian<span class="required">*</span></label>
                                                <br>
                                                <input class="form-control" readonly type="text" value="<?= date("Y-m-d"); ?>" name="tglpenilai" id="Lokasi">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label class='col-md-4' for="cp_jabatan"> Tujuan Penilaian <span class="required">*</span>:</label>
                                            <div class="col-md-3">
                                                <input type="hidden" name="finaltujuan" id="finaltujuan">
                                                <div class="form-check">
                                                    <br>
                                                    <input class="form-check-input" type="checkbox" onclick="tujuanPenilaian('Masa Penilaian Karyawan Baru')" value="Masa Penilaian Karyawan Baru" id="flexCheckChecked">
                                                    <label class="form-check-label" for="flexCheckChecked">
                                                        Penilaian Karyawan Baru / Evaluasi Karyawan </label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-check">
                                                    <br>
                                                    <input class="form-check-input" name="tujuanpenilaian" type="checkbox" onclick="tujuanPenilaian('Evaluasi Job Assigment')" value="Evaluasi Job Assigment" id="flexCheckChecked">
                                                    <label class="form-check-label" for="flexCheckChecked">
                                                        Evaluasi Job Assigment </label>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-check">
                                                    <br>
                                                    <input class="form-check-input" name="tujuanpenilaian" type="checkbox" value="Perpanjangan kontrak" id="flexCheckChecked" onclick="tujuanPenilaian('Perpanjangan kontrak')">
                                                    <label class="form-check-label" for="flexCheckChecked">
                                                        Perpanjangan kontrak </label>
                                                </div>
                                            </div>
                                            <label class='col-md-4' for="cp_jabatan"></label>
                                            <div class="col-md-3">
                                                <div class="form-check">
                                                    <br>
                                                    <input class="form-check-input" name="tujuanpenilaian" type="checkbox" value=" Penilaian Karyawan" id="flexCheckChecked" onclick="tujuanPenilaian('Penilaian Karyawan Per Semester')">
                                                    <label class="form-check-label" for="flexCheckChecked">
                                                        Penilaian Karyawan Per Semester</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-check">
                                                    <br>
                                                    <input class="form-check-input" name="tujuanpenilaian" type="checkbox" value="Pengangkatan Karyawan Tetap" id="flexCheckChecked" onclick="tujuanPenilaian('Pengangkatan Karyawan Tetap')">
                                                    <label class="form-check-label" for="flexCheckChecked">
                                                        Pengangkatan Karyawan Tetap </label>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-check">
                                                    <br>
                                                    <input class="form-check-input" name="tujuanpenilaian" type="checkbox" value="Demosi" id="flexCheckChecked" onclick="tujuanPenilaian('Demosi')">
                                                    <label class="form-check-label" for="flexCheckChecked">
                                                        Demosi </label>
                                                </div>
                                            </div>

                                            <label class='col-md-4' for="cp_jabatan"></label>
                                            <div class="col-md-3">
                                                <div class="form-check">
                                                    <br>
                                                    <input class="form-check-input" name="tujuanpenilaian" type="checkbox" value="Penanggung Jawab Sementara (Pjs)" id="flexCheckChecked" onclick="tujuanPenilaian('Pjs')">
                                                    <label class="form-check-label" for="flexCheckChecked">
                                                        Penanggung Jawab Sementara (Pjs) </label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-check">
                                                    <br>
                                                    <input class="form-check-input" name="tujuanpenilaian" type="checkbox" value="Rotasi" id="flexCheckChecked" onclick="tujuanPenilaian('Rotasi')">
                                                    <label class="form-check-label" for="flexCheckChecked">
                                                        Rotasi</label>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-check">
                                                    <br>
                                                    <input class="form-check-input" name="tujuanpenilaian" type="checkbox" value="Promosi" id="flexCheckChecked" onclick="tujuanPenilaian('Promosi')">
                                                    <label class="form-check-label" for="flexCheckChecked">
                                                        Promosi</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-2">
                                                <div id="waktu">
                                                    <label for="cp_jabatan" class="mt-5 text-danger">HARAP ISI BULAN TERLEBIH DAHULU<span class="required">*</span></label>
                                                    <select name="" id="pkwt" onchange="getwaktu(this.value)" class="form-control mt-5">
                                                        <option value="">Pilih Bulan</option>
                                                        <option value="3">3 Bulan</option>
                                                        <option value="6">6 Bulan</option>
                                                        <option value="9">9 Bulan</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <label for="cp_jabatan" class="mt-5 text-danger">CEKLIST NILAI ANGKA YANG TEPAT PADA KOLOM RATING SESUAI PENILAIAN ANDA<span class="required">*</span></label>

                                        <div class="card ">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        1. PRODUKTIFITAS
                                                        <table class="table  table-bordered mt-4" border="1">
                                                            <tr class="text-center table-primary">
                                                                <th rowspan="2">NO</th>
                                                                <th width="150" rowspan="2">KOMPETENSI</th>
                                                                <th width="600" rowspan="2">INDIKATOR PERILAKU</th>
                                                                <th colspan="1">SANGAT BAIK</th>
                                                                <th colspan="1">BAIK</th>
                                                                <th colspan="1">CUKUP</th>
                                                                <th colspan="1">KURANG</th>
                                                                <th colspan="1">SANGAT KURANG</th>
                                                            </tr>
                                                            <tr class="text-center table-primary">

                                                                <th colspan="1">5</th>
                                                                <th colspan="1">4</th>
                                                                <th colspan="1">3</th>
                                                                <th colspan="1">2</th>
                                                                <th colspan="1">1</th>
                                                            </tr>
                                                            <?php
                                                            $i = 1;
                                                            foreach ($produktifitas as $k) { ?>
                                                                <tr>
                                                                    <td><?= $i++; ?></td>
                                                                    <td class="mb-2 mt-2"><?= $k->namaRating ?></td>
                                                                    <td><?= ucwords($k->namaRatingItem) ?><input type="hidden" value="<?= $k->id_rating ?>" name="idratingitem[]"></td>
                                                                    <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="5" onclick="getCheckedValues(5)" class="cek<?= $i; ?>"></td>
                                                                    <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="4" onclick="getCheckedValues(4)" class="cek<?= $i; ?>"></td>
                                                                    <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="3" onclick="getCheckedValues(3)" class="cek<?= $i; ?>"></td>
                                                                    <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="2" onclick="getCheckedValues(2)" class="cek<?= $i; ?>"></td>
                                                                    <td class="text-center"><input type="checkbox" name="produktifitasvalue[]" value="1" onclick="getCheckedValues(1)" class="cek<?= $i; ?>"></td>

                                                                </tr>

                                                                <script>
                                                                    // Mendapatkan semua elemen checkbox
                                                                    const cek<?= $i; ?> = document.querySelectorAll('.cek<?= $i; ?>');

                                                                    // Menambahkan event listener ke setiap checkbox
                                                                    cek<?= $i; ?>.forEach(checkbox => {
                                                                        checkbox.addEventListener('change', function() {
                                                                            // Jika checkbox yang dipilih
                                                                            if (this.checked) {
                                                                                // Membatalkan pilihan pada checkbox lainnya
                                                                                cek<?= $i; ?>.forEach(otherCheckbox => {
                                                                                    if (otherCheckbox !== this) {
                                                                                        otherCheckbox.checked = false;
                                                                                    }
                                                                                });
                                                                            }
                                                                        });
                                                                    });
                                                                </script>
                                                            <?php } ?>
                                                            <tr>
                                                                <td colspan="7">TOTAL :</td>
                                                                <td colspan="7">
                                                                    <input type="hidden" name='idtotalproduk' value="<?= $produktifitas[0]->id_ratingKesimpulan ?>">
                                                                    <h6><input type="text" name="totalproduktifitas" class="form-control totalallfinal" readonly id="total"></h6>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                        <button type="submit" class="btn btn-primary btn-sm mt-3 button1">Simpan</button>
                                    </form>
                                </div>
                                <div class="col-md-12 mt-5">
                                    <form action="<?= base_url(); ?>C_interview/insertKategori1" method="post" name="kategori1" id='kategori1' data-parsley-validate class="form-horizontal form-label-left" enctype="multipart/form-data">
                                        2. CORE VALUES
                                        <input type="hidden" name="nikcore" class="nikcore">
                                        <table class="table  table-bordered mt-4" border="1">
                                            <tr class="text-center table-primary">
                                                <th rowspan="2">NO</th>
                                                <th width="150" rowspan="2">KOMPETENSI</th>
                                                <th width="600" rowspan="2">INDIKATOR PERILAKU</th>
                                                <th colspan="1">SANGAT BAIK</th>
                                                <th colspan="1">BAIK</th>
                                                <th colspan="1">CUKUP</th>
                                                <th colspan="1">KURANG</th>
                                                <th colspan="1">SANGAT KURANG</th>
                                            </tr>
                                            <tr class="text-center table-primary">

                                                <th colspan="1">5</th>
                                                <th colspan="1">4</th>
                                                <th colspan="1">3</th>
                                                <th colspan="1">2</th>
                                                <th colspan="1">1</th>
                                            </tr>
                                            <?php
                                            $a = 1;
                                            foreach ($corevalue  as $k) { ?>
                                                <tr>
                                                    <td><?= $a++; ?></td>
                                                    <td class="mb-2 mt-2">
                                                        <input type="hidden" name="idcoreValue[]" value="1">
                                                        <?= $k->namaRating ?>
                                                    </td>
                                                    <td><?= ucwords($k->namaRatingItem) ?><input type="hidden" value="<?= $k->id_rating ?>" name="idratingitemcv[]">
                                                    </td>
                                                    <td class="text-center"><input type="checkbox" name="coreValue[]" value="5" class="cek<?= $k->id_rating ?><?= $a; ?>" onclick="getCheckedValues2(5)"></td>
                                                    <td class="text-center"><input type="checkbox" name="coreValue[]" value="4" class="cek<?= $k->id_rating ?><?= $a; ?>" onclick="getCheckedValues2(4)"></td>
                                                    <td class="text-center"><input type="checkbox" name="coreValue[]" value="3" class="cek<?= $k->id_rating ?><?= $a; ?>" onclick="getCheckedValues2(3)"></td>
                                                    <td class="text-center"><input type="checkbox" name="coreValue[]" value="2" class="cek<?= $k->id_rating ?><?= $a; ?>" onclick="getCheckedValues2(2)"></td>
                                                    <td class="text-center"><input type="checkbox" name="coreValue[]" value="1" class="cek<?= $k->id_rating ?><?= $a; ?>" onclick="getCheckedValues2(1)"></td>
                                                </tr>
                                                <script>
                                                    // Mendapatkan semua elemen checkbox
                                                    const cek<?= $k->id_rating ?><?= $a; ?> = document.querySelectorAll('.cek<?= $k->id_rating ?><?= $a; ?>');
                                                    // Menambahkan event listener ke setiap checkbox
                                                    cek<?= $k->id_rating ?><?= $a; ?>.forEach(checkbox => {
                                                        checkbox.addEventListener('change', function() {
                                                            // Jika checkbox yang dipilih
                                                            if (this.checked) {
                                                                // Membatalkan pilihan pada checkbox lainnya
                                                                cek<?= $k->id_rating ?><?= $a; ?>.forEach(otherCheckbox => {
                                                                    if (otherCheckbox !== this) {
                                                                        otherCheckbox.checked = false;
                                                                    }
                                                                });
                                                            }
                                                        });
                                                    });
                                                </script>
                                            <?php } ?>
                                            <tr>
                                                <td colspan="7">TOTAL :</td>
                                                <input type="hidden" name='idtotalcore' value="<?= $corevalue[0]->id_ratingKesimpulan ?>">
                                                <td colspan="7"><input type="text" name="totalkesimpulancore" class="form-control totalallfinal" readonly id="totalkesimpulancore"></td>
                                            </tr>
                                        </table>
                                        <button type="button" onclick="simpankategori1()" class="btn btn-primary btn-sm mt-3 button2">Simpan</button>
                                    </form>
                                </div>
                                <form action="<?= base_url(); ?>C_interview/insertKategori2" method="post" name="kategori2" data-parsley-validate class="form-horizontal form-label-left" enctype="multipart/form-data">

                                    <div class="col-md-12 mt-5" id="managerialtbl">
                                        <input type="hidden" name="nikmanagerial" class="nikcore">

                                        3. MANAJERIAL
                                        <table class="table  table-bordered mt-4" border="1">
                                            <tr class="text-center table-primary">
                                                <th rowspan="2">NO</th>
                                                <th width="150" rowspan="2">KOMPETENSI</th>
                                                <th width="600" rowspan="2">INDIKATOR PERILAKU</th>
                                                <th colspan="1">SANGAT BAIK</th>
                                                <th colspan="1">BAIK</th>
                                                <th colspan="1">CUKUP</th>
                                                <th colspan="1">KURANG</th>
                                                <th colspan="1">SANGAT KURANG</th>
                                            </tr>
                                            <tr class="text-center table-primary">

                                                <th colspan="1">5</th>
                                                <th colspan="1">4</th>
                                                <th colspan="1">3</th>
                                                <th colspan="1">2</th>
                                                <th colspan="1">1</th>
                                            </tr>
                                            <?php
                                            $b = 1;
                                            foreach ($managerial as $k) { ?>
                                                <tr>
                                                    <td><?= $b++; ?></td>
                                                    <td class="mb-2 mt-2"><?= $k->namaRating ?></td>
                                                    <td><?= ucwords($k->namaRatingItem) ?><input type="hidden" value="<?= $k->id_rating ?>" name="idratingitemmanagerial[]">
                                                    </td>
                                                    <td class="text-center"><input type="checkbox" name="managerial[]" value="5" class="cek<?= $k->id_rating ?><?= $a; ?>" onclick="getCheckedValues3(5)"></td>
                                                    <td class="text-center"><input type="checkbox" name="managerial[]" value="4" class="cek<?= $k->id_rating ?><?= $a; ?>" onclick="getCheckedValues3(4)"></td>
                                                    <td class="text-center"><input type="checkbox" name="managerial[]" value="3" class="cek<?= $k->id_rating ?><?= $a; ?>" onclick="getCheckedValues3(3)"></td>
                                                    <td class="text-center"><input type="checkbox" name="managerial[]" value="2" class="cek<?= $k->id_rating ?><?= $a; ?>" onclick="getCheckedValues3(2)"></td>
                                                    <td class="text-center"><input type="checkbox" name="managerial[]" value="1" class="cek<?= $k->id_rating ?><?= $a; ?>" onclick="getCheckedValues3(1)"></td>
                                                </tr>

                                                <script>
                                                    // Mendapatkan semua elemen checkbox
                                                    const cek<?= $k->id_rating ?><?= $b; ?> = document.querySelectorAll('.cek<?= $k->id_rating ?><?= $b; ?>');

                                                    // Menambahkan event listener ke setiap checkbox
                                                    cek<?= $k->id_rating ?><?= $b; ?>.forEach(checkbox => {
                                                        checkbox.addEventListener('change', function() {
                                                            // Jika checkbox yang dipilih
                                                            if (this.checked) {
                                                                // Membatalkan pilihan pada checkbox lainnya
                                                                cek<?= $k->id_rating ?><?= $b; ?>.forEach(otherCheckbox => {
                                                                    if (otherCheckbox !== this) {
                                                                        otherCheckbox.checked = false;
                                                                    }
                                                                });
                                                            }
                                                        });
                                                    });
                                                </script>
                                            <?php } ?>

                                            <tr>
                                                <td colspan="7">TOTAL :</td>
                                                <input type="hidden" name='idtotalmanagerial' id="idtotalmanagerial" value="<?= $managerial[0]->id_ratingKesimpulan ?>">
                                                <td colspan="7"><input type="text" name="totalkesimpulanmanagerial" class="form-control totalallfinal" readonly id="totalkesimpulanmanagerial"></td>
                                            </tr>
                                        </table>
                                        <button type="button" class="btn btn-primary btn-sm mt-3 button3 " onclick="simpankategori2()">Simpan</button>
                                    </div>

                                </form>

                                <div class="hidden-tempore">

                                    <div class="col-md-12 mt-5 disiplin-karyawan">
                                        <input type="hidden" name="nikmanagerial" class="nikcore">

                                        4. Disiplin karyawan
                                        <table class="table  table-bordered mt-4" border="1">
                                            <tr class="text-center table-primary">
                                                <th rowspan="2">NO</th>
                                                <th width="150" rowspan="2">KOMPETENSI</th>
                                                <th width="600" rowspan="2">INDIKATOR PERILAKU</th>
                                                <th colspan="1">SANGAT BAIK</th>
                                                <th colspan="1">BAIK</th>
                                                <th colspan="1">CUKUP</th>
                                                <th colspan="1">KURANG</th>
                                                <th colspan="1">SANGAT KURANG</th>
                                            </tr>
                                            <tr class="text-center table-primary">

                                                <th colspan="1">5</th>
                                                <th colspan="1">4</th>
                                                <th colspan="1">3</th>
                                                <th colspan="1">2</th>
                                                <th colspan="1">1</th>
                                            </tr>
                                            <?php
                                            $d = 1;
                                            foreach ($disiplinkaryawan as $k) { ?>
                                                <tr>
                                                    <?php if ($k->id_rating == '23') { ?>
                                                        <td rowspan="2">
                                                            <p class='merge'><?= $d++; ?></p>
                                                        </td>
                                                        <td rowspan="2" class="mb-2 mt-5 ">
                                                            <p class='merge'><?= $k->namaRating ?></p> Jumlah Sakit Berulang : <p class="jmlhsakitberulang"></p><br>Jumlah Sakit : <p class="jmlhsakit"></p>
                                                        </td>
                                                    <?php } elseif ($k->id_rating == '24') { ?>
                                                    <?php } else { ?>
                                                        <td><?= $d++; ?></td>
                                                        <td class="mb-2 mt-2"><?= $k->namaRating ?></td>
                                                    <?php } ?>
                                                    <td><?= ucwords($k->namaRatingItem); ?><input type="hidden" value="<?= $k->id_rating ?>" name="idratingitemdisiplin[]">
                                                        <!-- <input type="text" name="" id="cek123"> -->
                                                    </td>
                                                    <?php if ($k->id_rating == '23' || $k->id_rating == '24') { ?>

                                                        <td class="text-center"><input type="checkbox" name="disiplin[]" value="5" class="cek<?= $k->id_rating ?><?= $d; ?> hitunghasil" onchange="getCheckedValues4(5)" id="cek<?= $k->statusKategori ?>1"></td>
                                                        <td class="text-center"><input type="checkbox" name="disiplin[]" value="4" class="cek<?= $k->id_rating ?><?= $d; ?> hitunghasil" onclick="getCheckedValues4(4)" id="cek<?= $k->statusKategori ?>2"></td>
                                                        <td class="text-center"><input type="checkbox" name="disiplin[]" value="3" class="cek<?= $k->id_rating ?><?= $d; ?> hitunghasil" onclick="getCheckedValues4(3)" id="cek<?= $k->statusKategori ?>3"></td>
                                                        <td class="text-center"><input type="checkbox" name="disiplin[]" value="2" class="cek<?= $k->id_rating ?><?= $d; ?> hitunghasil" onclick="getCheckedValues4(2)" id="cek<?= $k->statusKategori ?>4"></td>
                                                        <td class="text-center"><input type="checkbox" name="disiplin[]" value="1" class="cek<?= $k->id_rating ?><?= $d; ?> hitunghasil" onclick="getCheckedValues4(1)" id="cek<?= $k->statusKategori ?>5"></td>

                                                    <?php } else { ?>

                                                        <td class="text-center"><input type="checkbox" name="disiplin[]" value="5" class="cek<?= $k->id_rating ?><?= $d; ?> hitunghasil hitung" onchange="getCheckedValues4(5)" id="cek<?= $k->statusKategori ?>1"></td>
                                                        <td class="text-center"><input type="checkbox" name="disiplin[]" value="4" class="cek<?= $k->id_rating ?><?= $d; ?> hitunghasil hitung" onclick="getCheckedValues4(4)" id="cek<?= $k->statusKategori ?>2"></td>
                                                        <td class="text-center"><input type="checkbox" name="disiplin[]" value="3" class="cek<?= $k->id_rating ?><?= $d; ?> hitunghasil hitung" onclick="getCheckedValues4(3)" id="cek<?= $k->statusKategori ?>3"></td>
                                                        <td class="text-center"><input type="checkbox" name="disiplin[]" value="2" class="cek<?= $k->id_rating ?><?= $d; ?> hitunghasil hitung" onclick="getCheckedValues4(2)" id="cek<?= $k->statusKategori ?>4"></td>
                                                        <td class="text-center"><input type="checkbox" name="disiplin[]" value="1" class="cek<?= $k->id_rating ?><?= $d; ?> hitunghasil hitung" onclick="getCheckedValues4(1)" id="cek<?= $k->statusKategori ?>5"></td>

                                                    <?php } ?>
                                                </tr>

                                                <script>
                                                    // Mendapatkan semua elemen checkbox
                                                    const cek<?= $k->id_rating ?><?= $d; ?> = document.querySelectorAll('.cek<?= $k->id_rating ?><?= $d; ?>');

                                                    // Menambahkan event listener ke setiap checkbox
                                                    cek<?= $k->id_rating ?><?= $d; ?>.forEach(checkbox => {
                                                        checkbox.addEventListener('change', function() {
                                                            // Jika checkbox yang dipilih
                                                            if (this.checked) {
                                                                // Membatalkan pilihan pada checkbox lainnya
                                                                cek<?= $k->id_rating ?><?= $d; ?>.forEach(otherCheckbox => {
                                                                    if (otherCheckbox !== this) {
                                                                        otherCheckbox.checked = false;
                                                                    }
                                                                });
                                                            }
                                                        });
                                                    });
                                                </script>
                                            <?php } ?>

                                            <tr>
                                                <td colspan="7">TOTAL :</td>
                                                <input type="hidden" name='idtotaldisiplin' id="idtotaldisiplin" value="<?= $managerial[0]->id_ratingKesimpulan ?>">
                                                <input type="checkbox" name='' checked class="hitung" id="idhasilpenjumlahan">
                                                <td colspan="7"><input type="text" name="totaldisiplinkesimpulan" class="form-control totalallfinal" readonly id="totalkesimpulandisiplin"></td>
                                            </tr>
                                            <tr>
                                                <td colspan="6">TOTAL NILAI KESELURUHAN (Total Nilai I + II + III + IV) :</td>
                                                <td colspan="6"><input type="text" name="totalall" id="totalallv" class="form-control" readonly></td>
                                            </tr>

                                        </table>
                                        <button type="button" class="btn btn-primary btn-sm mt-3 button4 " onclick="simpankategori3()">Simpan</button>
                                    </div>

                                    <div class="col-md-12 mt-5 mb-5">
                                        <form action="<?= base_url(); ?>C_interview/insertKategori6" method="post" name="kategori4" data-parsley-validate class="form-horizontal form-label-left" enctype="multipart/form-data">

                                            5. KINERJA KARYAWAN
                                            <div class="row">
                                                <div class="col">
                                                    <br>
                                                </div>
                                                <div class="col">

                                                </div>
                                            </div>

                                            <table border="1" class="table  table-bordered mt-4">
                                                <tr class="text-center table-primary">
                                                    <th>NO</th>
                                                    <th>URAIAN KINERJA BERDASARKAN KPI PERSONAL</th>
                                                    <th>BOBOT KPI</th>
                                                    <th colspan="2" class="text-center">TARGET KPI</th>
                                                    <th>REALISASI </th>
                                                    <th>SKOR </th>
                                                    <th>NILAI </th>
                                                    <th>AKSI</th>
                                                </tr>
                                                <?php
                                                $i = 1;
                                                foreach ($getKpi as $k) { ?>
                                                    <tr>
                                                        <td><?= $i++; ?></td>
                                                        <td><?= $k->kpi ?><input type="hidden" value="<?= $k->id_kpi ?>" name="idratingkinerja[]"></td>
                                                        <td class="text-center"><input type="number" name="bobotkpi[]" onchange="" class="form-control input-realisasi" id="bobot<?= $i ?>" value="<?= $k->bobot; ?>"></td>
                                                        <td class="text-center">


                                                            <input type="number" name="targetkpi[]" class="form-control input-realisasi" onkeyup='getTargetkpi(this)' id="targetkpi<?= $i ?>" value="<?= $k->targetKpi; ?>">


                                                        </td>
                                                        <td>
                                                            <select name="" readonly class="form-control select-kpi" id="" widht="200">
                                                                <option value="1">Hari</option>
                                                                <option value="2">Jam</option>
                                                                <option value="3">Persen</option>
                                                                <option value="4">Satuan</option>
                                                            </select>

                                                        </td>

                                                        <td class="text-center">
                                                            <input type="number" name="realisasikpi[]" class="form-control input-realisasi" onchange='getTargetkpi(this)' id="realisasikpi<?= $i ?>">
                                                        </td>
                                                        <td class="text-center"><input type="number" readonly name="skor[]" class="form-control input-realisasi" id="skor<?= $i ?>"></td>
                                                        <td class="text-center"><input type="number" readonly name="nilaikpi[]" class="form-control input-realisasi" id="nilaikpi<?= $i ?>"></td>
                                                        <td>
                                                            <select name="" readonly onkeyup='getTargetkpi(this)' class="form-control input-kpi" width="200" id="kategorikpi<?= $i ?>">
                                                                <?php if ($k->statusKpi == 1) { ?>
                                                                    <option value="1">MAX </option>
                                                                <?php } else { ?>
                                                                    <option value="2">MIN </option>
                                                                <?php } ?>
                                                            </select>
                                                        </td>
                                                    </tr>
                                                <?php } ?>
                                                <tr>
                                                    <td colspan="2">SUB TOTAL NILAI:</td>
                                                    <td colspan="1"><input type="text" class="form-control" name="totalkpi" readonly id="totalkpi"></td>
                                                    <td colspan="3"></td>
                                                    <td colspan="6"><input type="text" class="form-control" name="totalnilai" readonly id="totalnilai"></td>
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
                                            <button type="button" onclick="simpankinerja()" class="btn btn-primary btn-sm mt-3 button6">Simpan</button>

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
                                                <textarea class="form-control" name="masukan" id="masukan" cols="30" rows="10"></textarea>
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
                                                <textarea class="form-control" name="tanggapan" id="tanggapan" cols="30" rows="10"></textarea>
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
                                    <div class="col-md-2">
                                        <div class="form-check">
                                            <br>
                                            <input class="form-check-input" name="kesimpulan[]" type="checkbox" value="" id="">
                                            <label class="form-check-label" for="flexCheckChecked">
                                                Tidak diperpanjang masa kontrak kerja </label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 ">
                                        <div class="form-check">
                                            <br>
                                            <input class="form-check-input" name="kesimpulan[]" type="checkbox" value="" id="">
                                            <label class="form-check-label" for="flexCheckChecked">
                                                Diperpanjang masa kontrak kerja </label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 ">
                                        <div class="form-check">
                                            <br>
                                            <input class="form-check-input" name="kesimpulan[]" type="checkbox" value="" id="">
                                            <label class="form-check-label" for="flexCheckChecked">
                                                Diangkat menjadi karyawan tetap </label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 ">
                                        <div class="form-check">
                                            <br>
                                            <input class="form-check-input" name="kesimpulan[]" type="checkbox" value="" id="">
                                            <label class="form-check-label" for="flexCheckChecked">
                                                Promosi jabatan </label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 ">
                                        <div class="form-check">
                                            <br>
                                            <input class="form-check-input" name="kesimpulan[]" type="checkbox" value="" id="">
                                            <label class="form-check-label" for="flexCheckChecked">
                                                Demosi Jabatan </label>
                                        </div>
                                    </div>
                                    <div class="col-md-1 ">
                                        <div class="form-check">
                                            <br>
                                            <input class="form-check-input" name="kesimpulan[]" type="checkbox" value="" id="">
                                            <label class="form-check-label" for="flexCheckChecked">
                                                Penyesuaian jabatan </label>
                                        </div>
                                    </div>
                                </div>
                                </form>
                                <button type="button" class="btn btn-primary btn-sm mt-3 button7" onclick="kategoricatatan()">Simpan</button>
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
            $(".button2").hide();
            $(".button3").hide();
            $(".button4").hide();
            $(".button6").hide();
            $(".button7").hide();
            $("#idhasilpenjumlahan").hide();
            $("#waktu").hide();
            $(".hidden-temporer").hide();
            getbobotkpi();

            // cekstatus();


        });

        function cekstatus(cekstatus) {
            // var cekstatus = $("#statuskaryawan").val();
            // alert(cekstatus);
            if (cekstatus == '2' || cekstatus == '1') {
                $("#managerialtbl").hide();
            } else {

                $("#managerialtbl").show();
            }
        }

        // function cekdept(cekdept) {
        //     // var cekstatus = $("#statuskaryawan").val();
        //     // alert(cekstatus);
        //     if (cekdept == 'Human Resource Development') {
        //         $(".disiplin-karyawan").show();
        //     } else {
        //         $(".disiplin-karyawan").hide();
        //     }
        // }

        function getnik(x) {
            $.ajax({
                url: '<?= base_url('c_interview/getapi') ?>',
                method: 'POST',
                data: {
                    'nik': x,
                },
                dataType: 'JSON',
                success: function(data) {
                    $("#Nama").val(data.nik.nama_karyawan_struktur)
                    $("#jabatan").val(data.nik.jabatan_karyawan)
                    $("#Lokasi").val(data.nik.lokasi_struktur)
                    $("#tglmasuk").val(data.nik.join_date_struktur)
                    $("#divisi").val(data.nik.dept_struktur)
                    $("#statuskaryawan").val(data.nik.level_jabatan_karyawan)
                    $(".nikcore").val(data.nik.nik_baru)
                    $("#pendidikan").val(data.pendidikan)
                    var statuskaryawan = data.nik.level_jabatan_karyawan;
                    var deptkaryawan = data.nik.dept_struktur;
                    cekstatus(statuskaryawan);
                    cekdept(deptkaryawan);
                }
            });

            filltblkpi(202);

        }


        function fillAbsen(nik, start, end) {

            var nikbaru = nik.replace(/[^0-9]+/g, "");
            nikbaru = (nikbaru == '') ? 0 : nikbaru;
            // console.log(start);
            // console.log(end);

            $.ajax({
                url: '<?= base_url('c_interview/getFill') ?>',
                method: 'POST',
                data: {
                    'nik': nikbaru,
                    'start': start,
                    'end': end,
                },
                beforeSend: function() {
                    $('#loader').show();
                },
                dataType: 'JSON',
                success: function(data) {
                    console.table(data.absensi.Datang_Terlambat);
                    // console.log(Number(data.absensi.ALFA));
                    $(".jmlhsakit").html(data.absensi.Sakit);
                    $(".jmlhsakitberulang").html(data.sakitberulang);
                    // point 1
                    var alfa = Number(data.absensi.ALFA);
                    if (alfa == 0) {
                        $("#cek11").attr("checked", true);
                        $("#cek11").attr("readonly", true);
                    } else if (alfa == 1) {
                        $("#cek12").attr("checked", true);
                        $("#cek12").attr("readonly", true);

                    } else if (alfa == 2) {
                        $("#cek13").attr("checked", true);
                        $("#cek13").attr("readonly", true);

                    } else if (alfa == 3) {
                        $("#cek14").attr("checked", true);
                        $("#cek14").attr("readonly", true);

                    } else if (alfa > 4) {
                        $("#cek15").attr("checked", true);
                        $("#cek15").attr("readonly", true);

                    } else {
                        alert("data absen tidak ada");
                    }

                    // point 2 
                    var absen = Number(data.absensi.Datang_Terlambat);
                    // console.log(absen);
                    if (absen == 0) {
                        $("#cek21").attr("checked", true);
                        $("#cek21").attr("readonly", true);
                    } else if (absen > 0 && absen < 5) {
                        $("#cek22").attr("checked", true);
                        $("#cek22").attr("readonly", true);

                    } else if (absen > 5 && absen < 10) {
                        $("#cek23").attr("checked", true);
                        $("#cek23").attr("readonly", true);

                    } else if (absen > 10 && absen < 15) {
                        $("#cek24").attr("checked", true);
                        $("#cek24").attr("readonly", true);

                    } else if (absen > 15) {
                        $("#cek25").attr("checked", true);
                        $("#cek25").attr("readonly", true);

                    } else {
                        alert("data absen tidak ada");
                    }

                    // point 3

                    var sakit = Number(data.absensi.Sakit);
                    var sakitberulang = Number(data.sakitberulang);
                    var sakitbiasa = 0;
                    var sakitbiasaberulang = 0;
                    // alert(sakitberulang);
                    if (sakit == 0) {
                        $("#cek31").attr("checked", true);
                        $("#cek31").attr("readonly", true);
                        sakitbiasa = 5;


                    } else if (sakit > 1 && sakit < 5) {
                        sakitbiasa = 3;
                        $("#cek32").attr("checked", true);
                        $("#cek32").attr("readonly", true);

                    } else if (sakit > 6 && sakit < 10) {
                        sakitbiasa = 2;
                        $("#cek33").attr("checked", true);
                        $("#cek33").attr("readonly", true);

                    } else if (sakit > 11 && sakit < 15) {
                        sakitbiasa = 1;
                        $("#cek34").attr("checked", true);
                        $("#cek34").attr("readonly", true);

                    } else if (sakit > 15) {
                        sakitbiasa = 0;
                        $("#cek35").attr("checked", true);
                        $("#cek35").attr("readonly", true);

                    } else {
                        alert("data absen tidak ada");
                    }
                    if (sakitberulang == 0) {
                        sakitbiasaberulang = 5;
                        $("#cek01").attr("checked", true);
                        $("#cek01").attr("readonly", true);
                    } else if (sakitberulang > 1 && sakitberulang < 5) {
                        sakitbiasaberulang = 3;
                        $("#cek02").attr("checked", true);
                        $("#cek02").attr("readonly", true);

                    } else if (sakitberulang > 6 && sakitberulang < 10) {
                        sakitbiasaberulang = 2;
                        $("#cek03").attr("checked", true);
                        $("#cek03").attr("readonly", true);

                    } else if (sakitberulang > 11 && sakitberulang < 15) {
                        sakitbiasaberulang = 1;
                        $("#cek04").attr("checked", true);
                        $("#cek04").attr("readonly", true);

                    } else if (sakitberulang > 15) {
                        sakitbiasaberulang = 0;
                        $("#cek05").attr("checked", true);
                        $("#cek05").attr("readonly", true);

                    } else {
                        alert("data absen tidak ada");
                    }
                    var hasilakhirnilai = (sakitbiasaberulang + sakitbiasa) / 2;
                    $("#idhasilpenjumlahan").val(hasilakhirnilai);

                    // point 4

                    var cctv = Number(data.cctv.cek);
                    $("#cek123").val(cctv);
                    if (cctv == 0 || cctv == null) {
                        $("#cek41").attr("checked", true);
                        $("#cek41").attr("readonly", true);
                    } else if (cctv > 1 && cctv < 10) {
                        $("#cek42").attr("checked", true);

                    } else if (cctv > 11 && cctv < 20) {
                        $("#cek43").attr("checked", true);
                        $("#cek43").attr("readonly", true);

                    } else if (cctv > 21 && cctv < 30) {
                        $("#cek44").attr("checked", true);
                        $("#cek44").attr("readonly", true);

                    } else if (cctv > 30) {
                        $("#cek45").attr("checked", true);
                        $("#cek45").attr("readonly", true);
                    } else {
                        alert("data absen tidak ada");
                    }

                    // point 5

                    var total_punishment = data.absensi.punishment_historical_violance;
                    // console.log(total_punishment);
                    if (total_punishment == 'Tidak Ada Punishment' || total_punishment == null) {
                        $("#cek51").attr("readonly", true);
                        $("#cek51").attr("checked", true);
                    } else if (total_punishment == "Surat Teguran") {
                        $("#cek52").attr("checked", true);
                        $("#cek52").attr("readonly", true);

                    } else if (total_punishment == "Surat Peringatan 1") {
                        $("#cek53").attr("checked", true);
                        $("#cek53").attr("readonly", true);

                    } else if (total_punishment == "Surat Peringatan 2") {
                        $("#cek54").attr("checked", true);
                        $("#cek54").attr("readonly", true);

                    } else if (total_punishment == "Surat Peringatan 3") {
                        $("#cek55").attr("checked", true);
                        $("#cek55").attr("readonly", true);

                    } else {
                        alert("data punishment tidak ada");
                    }

                    $("[name='disiplin[]']").prop("disabled", true)

                    getCheckedValues4(1);

                },
                complete: function() {
                    $('#loader').delay(100).fadeOut();
                },
            });
        }

        function filltblkpi(x) {





            $(".tampilKolom").append(

            );
        }


        function tujuanPenilaian(x) {
            var tujuanPenilaian = $("#finaltujuan").val(x);
            // alert("s");
            var nik = $("#nik").val();

            // start 6 bulan penilaian
            if (x == 'Evaluasi Job Assigment') {
                var start = new Date();
                start.setMonth(start.getMonth() - 6);

                var tanggal = start.getDate();
                var bulan = start.getMonth() + 1; // Ditambah 1 karena indeks bulan dimulai dari 0
                var tahun = start.getFullYear();

                // Membuat format Y-m-d
                var startDate = tahun + '-' + (bulan < 10 ? '0' : '') + bulan + '-' + (tanggal < 10 ? '0' : '') + tanggal;
            } else if (x == 'Penilaian Karyawan Per Semester') {
                var start = new Date();
                start.setMonth(start.getMonth() - 6);

                var tanggal = start.getDate();
                var bulan = start.getMonth() + 1; // Ditambah 1 karena indeks bulan dimulai dari 0
                var tahun = start.getFullYear();

                // Membuat format Y-m-d
                var startDate = tahun + '-' + (bulan < 10 ? '0' : '') + bulan + '-' + (tanggal < 10 ? '0' : '') + tanggal;
            } else if (x == 'Rotasi') {
                var start = new Date();
                start.setMonth(start.getMonth() - 6);

                var tanggal = start.getDate();
                var bulan = start.getMonth() + 1; // Ditambah 1 karena indeks bulan dimulai dari 0
                var tahun = start.getFullYear();

                // Membuat format Y-m-d
                var startDate = tahun + '-' + (bulan < 10 ? '0' : '') + bulan + '-' + (tanggal < 10 ? '0' : '') + tanggal;
            } else if (x == 'Pjs') {
                var start = new Date();
                start.setMonth(start.getMonth() - 6);

                var tanggal = start.getDate();
                var bulan = start.getMonth() + 1; // Ditambah 1 karena indeks bulan dimulai dari 0
                var tahun = start.getFullYear();

                // Membuat format Y-m-d
                var startDate = tahun + '-' + (bulan < 10 ? '0' : '') + bulan + '-' + (tanggal < 10 ? '0' : '') + tanggal;



            }
            // end 6 bulan penilaian

            // start 3 bulan penilaian
            else if (x == 'Masa Penilaian Karyawan Baru') {

                $("#waktu").show();

            }
            // end 3 bulan penilaian

            // start 1 tahun penilaian
            else if (x == 'Pengangkatan Karyawan Tetap') {

                var start = new Date();
                start.setFullYear(start.getFullYear() - 1); // Mengurangi 1 tahun dari tanggal hari ini

                var tanggal = start.getDate();
                var bulan = start.getMonth() + 1; // Ditambah 1 karena indeks bulan dimulai dari 0
                var tahun = start.getFullYear();

                // Membuat format Y-m-d
                var startDate = tahun + '-' + (bulan < 10 ? '0' : '') + bulan + '-' + (tanggal < 10 ? '0' : '') + tanggal;
            } else if (x == 'Perpanjangan kontrak') {

                var start = new Date();
                start.setFullYear(start.getFullYear() - 1); // Mengurangi 1 tahun dari tanggal hari ini

                var tanggal = start.getDate();
                var bulan = start.getMonth() + 1; // Ditambah 1 karena indeks bulan dimulai dari 0
                var tahun = start.getFullYear();

                // Membuat format Y-m-d
                var startDate = tahun + '-' + (bulan < 10 ? '0' : '') + bulan + '-' + (tanggal < 10 ? '0' : '') + tanggal;
            } else if (x == 'Demosi') {

                var start = new Date();
                start.setFullYear(start.getFullYear() - 1); // Mengurangi 1 tahun dari tanggal hari ini

                var tanggal = start.getDate();
                var bulan = start.getMonth() + 1; // Ditambah 1 karena indeks bulan dimulai dari 0
                var tahun = start.getFullYear();

                // Membuat format Y-m-d
                var startDate = tahun + '-' + (bulan < 10 ? '0' : '') + bulan + '-' + (tanggal < 10 ? '0' : '') + tanggal;

            } else if (x == 'Promosi') {

                var start = new Date();
                start.setFullYear(start.getFullYear() - 1); // Mengurangi 1 tahun dari tanggal hari ini

                var tanggal = start.getDate();
                var bulan = start.getMonth() + 1; // Ditambah 1 karena indeks bulan dimulai dari 0
                var tahun = start.getFullYear();

                // Membuat format Y-m-d
                var startDate = tahun + '-' + (bulan < 10 ? '0' : '') + bulan + '-' + (tanggal < 10 ? '0' : '') + tanggal;
            } // end 1 tahun penilaian

            var endDate = '<?= date("Y-m-d") ?>';

            if (x == 'Masa Penilaian Karyawan Baru') {


            } else {

                fillAbsen(nik, startDate, endDate);
            }


        }

        function getwaktu(x) {
            var nik = $("#nik").val();
            if (x == 1) {
                var start = new Date();
                start.setMonth(start.getMonth() - 3);

                var tanggal = start.getDate();
                var bulan = start.getMonth() + 1; // Ditambah 1 karena indeks bulan dimulai dari 0
                var tahun = start.getFullYear();

                // Membuat format Y-m-d
                var startDate = tahun + '-' + (bulan < 10 ? '0' : '') + bulan + '-' + (tanggal < 10 ? '0' : '') + tanggal;
            } else if (x == 2) {
                var start = new Date();
                start.setMonth(start.getMonth() - 6);

                var tanggal = start.getDate();
                var bulan = start.getMonth() + 1; // Ditambah 1 karena indeks bulan dimulai dari 0
                var tahun = start.getFullYear();

                // Membuat format Y-m-d
                var startDate = tahun + '-' + (bulan < 10 ? '0' : '') + bulan + '-' + (tanggal < 10 ? '0' : '') + tanggal;
            } else if (x == 3) {

                var start = new Date();
                start.setFullYear(start.getFullYear() - 1); // Mengurangi 1 tahun dari tanggal hari ini

                var tanggal = start.getDate();
                var bulan = start.getMonth() + 1; // Ditambah 1 karena indeks bulan dimulai dari 0
                var tahun = start.getFullYear();

                // Membuat format Y-m-d
                var startDate = tahun + '-' + (bulan < 10 ? '0' : '') + bulan + '-' + (tanggal < 10 ? '0' : '') + tanggal;
            }
            var endDate = '<?= date("Y-m-d") ?>';
            fillAbsen(nik, startDate, endDate);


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

        // getCheckedValues4(1);

        function getCheckedValues4(x) {
            // var checkboxes = document.querySelectorAll('input[name="produktifitasvalue"]:checked');
            var checkboxes = x;
            var checkedValues = [];
            // var test = checkboxes.map(checkboxes);
            var squaredNumbers = $(".hitung:checked").map(function() {
                var datanilai = this.value;
                return datanilai;
            }).get();

            // alert(squaredNumbers);
            // checkedValues.push(checkboxes);
            // console.log(squaredNumbers)
            var sumarray = sumArray(squaredNumbers);
            // alert(sumarray);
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
                    $("[name='tujuanpenilaian']").prop("disabled", true)
                    $(".button2").show();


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

            var finaltujuan = $("#finaltujuan").val();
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
                    idcoreValue: idcoreValue, // untuk  total kesimpulan rating
                    finaltujuan: finaltujuan // finaltujuan

                },
                beforeSend: function() {
                    $('#loader').show();
                },
                success: function(data) {
                    // console.log(data.hasil);

                    if (data.hasil == 'true') {
                        swal("", "Data berhasil Ditambahkan ", "success");
                        $(".button2").prop("disabled", true)
                        $("[name='coreValue[]']").prop("disabled", true);


                        var cekstatus = $("#statuskaryawan").val();
                        var cekdept = $("#divisi").val();

                        if (cekstatus > 2) {

                            $(".button3").show();

                        } else {
                            $(".button7").show();
                            // if (cekdept == 'Human Resource Development') {

                            // } else {
                            //     $(".button6").show();

                            // }

                        }
                        // if (cekdept > 'Human Resource Development') {
                        //     $(".button4").show();

                        // } else {
                        //     $(".button6").show();

                        // }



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
            var finaltujuan = $("#finaltujuan").val();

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
                    totalkesimpulanmanagerial: totalkesimpulanmanagerial, // untuk  total kesimpulan rating
                    finaltujuan: finaltujuan

                },
                beforeSend: function() {
                    $('#loader').show();
                },
                success: function(data) {
                    if (data.hasil == 'true') {
                        swal("", "Data berhasil Ditambahkan ", "success");
                        $(".button3").prop("disabled", true)
                        $("[name='managerial[]']").prop("disabled", true)

                        var cekstatus = $("#statuskaryawan").val();
                        var cekdept = $("#divisi").val();
                        $(".button7").show();

                        if (cekstatus > 2) {


                        } else {
                            // if (cekdept == 'Human Resource Development') {
                            //     $(".button4").show();
                            // } else {
                            //     // $(".button6").show();
                            //     $(".button7").show();


                            // }

                        }
                        // $(".button4").show();

                    } else if (data.hasil == 'false') {
                        swal("", "Perhatikan penginputan ", "info");

                    }



                },
                complete: function() {

                    $('#loader').delay(100).fadeOut();
                },
            });
        }

        function simpankinerja() {
            // alert("ss");
            var bobotkpi = $("input[name='bobotkpi[]']").map(function() {
                var datanilaibobotkpi = this.value;
                return datanilaibobotkpi;
            }).get();

            var targetkpi = $("input[name='targetkpi[]']").map(function() {
                var datanilaitargetkpi = this.value;
                return datanilaitargetkpi;
            }).get();
            var realisasikpi = $("input[name='realisasikpi[]']").map(function() {
                var datanilairealisasikpi = this.value;
                return datanilairealisasikpi;
            }).get();
            var skor = $("input[name='skor[]']").map(function() {
                var datanilaiskor = this.value;
                return datanilaiskor;
            }).get();
            var nilaikpi = $("input[name='nilaikpi[]']").map(function() {
                var datanilainilaikpi = this.value;
                return datanilainilaikpi;
            }).get();


            var finaltujuan = $("#finaltujuan").val();
            var totalallv = $("#totalallv").val();
            var totalkpi = $("#totalkpi").val();
            var totalnilai = $("#totalnilai").val();
            var totalkeseluruhan = $("#totalkeseluruhan").val();
            var totalall = $("#totalall").val();

            var idratingitem = $("input[name='idratingkinerja[]").map(function() {
                var datanilai = this.value;
                return datanilai;
            }).get();
            var nikcore = $(".nikcore").val();
            var idtotalmanagerial = $("#idtotalmanagerial").val();
            var totalkesimpulanmanagerial = $("#totalkesimpulanmanagerial").val();

            var myurl = "<?= base_url(); ?>C_interview/insertkategori6";
            $.ajax({
                url: myurl,
                type: "POST",
                dataType: "JSON",
                data: {
                    totalallv: totalallv,
                    totalkpi: totalkpi,
                    totalnilai: totalnilai,
                    totalkeseluruhan: totalkeseluruhan,
                    totalall: totalall,
                    nilaikpi: nilaikpi, // untuk nilai rating
                    targetkpi: targetkpi, // untuk nilai rating
                    realisasikpi: realisasikpi, // untuk nilai rating
                    bobotkpi: bobotkpi, // untuk nilai rating
                    skor: skor, // untuk nilai rating
                    nikcore: nikcore, // untuk nik 
                    idratingitem: idratingitem, // untuk id rating
                    totalkesimpulanmanagerial: totalkesimpulanmanagerial, // untuk  total kesimpulan rating
                    finaltujuan: finaltujuan,
                    // idrating: idrating

                },
                beforeSend: function() {
                    $('#loader').show();
                },
                success: function(data) {
                    console.log(data.hasil);
                    if (data.hasil == 'true') {
                        swal("", "Data berhasil Ditambahkan ", "success");
                        $(".button6").prop("disabled", true)
                        $("input[name='bobotkpi[]']").prop("disabled", true);
                        $("input[name='targetkpi[]']").prop("disabled", true);
                        $("input[name='realisasikpi[]']").prop("disabled", true);
                        $("input[name='skor[]']").prop("disabled", true);
                        $("input[name='nilaikpi[]']").prop("disabled", true);
                        $(".button7").show();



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
            var disiplin = $("input[name='disiplin[]']:checked").map(function() {
                var datanilai = this.value;
                return datanilai;
            }).get();
            console.log(disiplin)
            var idratingitem = $("input[name='idratingitemdisiplin[]").map(function() {
                var datanilai = this.value;
                return datanilai;
            }).get();

            var finaltujuan = $("#finaltujuan").val();
            var nikcore = $(".nikcore").val();
            var idtotaldisiplin = $("#idtotaldisiplin").val();
            var totalkesimpulandisiplin = $("#totalkesimpulandisiplin").val();
            var myurl = "<?= base_url(); ?>C_interview/insertKategori5";

            $.ajax({
                url: myurl,
                type: "POST",
                dataType: "JSON",
                data: {
                    disiplin: disiplin, // untuk nilai rating
                    nikcore: nikcore, // untuk nik 
                    idratingitem: idratingitem, // untuk id rating
                    idtotaldisiplin: idtotaldisiplin, // id untuk total kesimpulan rating
                    totalkesimpulandisiplin: totalkesimpulandisiplin,
                    finaltujuan: finaltujuan // untuk  total kesimpulan rating
                },
                beforeSend: function() {
                    $('#loader').show();
                },
                success: function(data) {
                    console.log(data.hasil);
                    if (data.hasil == 'true') {
                        swal("", "Data berhasil Ditambahkan ", "success");
                        $(".button4").prop("disabled", true)
                        $("[name='managerial[]']").prop("disabled", true)
                        $(".button6").show();
                        // $(".button7").show();


                    } else if (data.hasil == 'false') {
                        swal("", "Perhatikan penginputan ", "info");

                    }



                },
                complete: function() {

                    $('#loader').delay(100).fadeOut();
                },
            });
        }

        // function simpankategori4() {
        //     // alert("ss");
        //     var bobotkpi = $("input[name='bobotkpi[]']:checked").map(function() {
        //         var datanilai = this.value;
        //         return datanilai;
        //     }).get();
        //     var targetkpi = $("input[name='targetkpi[]']:checked").map(function() {
        //         var datanilaitargetkpi = this.value;
        //         return datanilaitargetkpi;
        //     }).get();
        //     var realisasikpi = $("input[name='realisasikpi[]']:checked").map(function() {
        //         var datanilairealisasikpi = this.value;
        //         return datanilairealisasikpi;
        //     }).get();
        //     var skor = $("input[name='skor[]']:checked").map(function() {
        //         var datanilaiskor = this.value;
        //         return datanilaiskor;
        //     }).get();
        //     var nilaikpi = $("input[name='nilaikpi[]']:checked").map(function() {
        //         var datanilaiskor = this.value;
        //         return datanilaiskor;
        //     }).get();

        //     var idratingitem = $("input[name='idratingitemdisiplin[]").map(function() {
        //         var datanilai = this.value;
        //         return datanilai;
        //     }).get();

        //     var idrating = $("input[name='idratingkinerja[]").map(function() {
        //         var datanilai = this.value;
        //         return datanilai;
        //     }).get();

        //     var nikcore = $(".nikcore").val();
        //     var totalkpi = $("#totalkpi").val();
        //     var totalnilai = $("#totalnilai").val();
        //     var totalkeseluruhan = $("#totalkeseluruhan").val();
        //     var totalall = $("#totalall").val();
        //     var finaltujuan = $("#finaltujuan").val();

        //     var myurl = "<?= base_url(); ?>C_interview/insertKategori5";
        //     $.ajax({
        //         url: myurl,
        //         type: "POST",
        //         dataType: "JSON",
        //         data: {
        //             bobotkpi: bobotkpi, // untuk nilai rating
        //             targetkpi: targetkpi, // untuk nik 
        //             realisasikpi: realisasikpi, // untuk id rating
        //             skor: idtotaldisiplin, // id untuk total kesimpulan rating
        //             nilaikpi: nilaikpi,
        //             totalkpi: totalkpi,
        //             totalkeseluruhan: totalkeseluruhan,
        //             totalnilai: totalnilai,
        //             totalall: totalall,
        //             finaltujuan: finaltujuan,
        //             idrating: idrating

        //         },
        //         beforeSend: function() {
        //             $('#loader').show();
        //         },
        //         success: function(data) {
        //             console.log(data.hasil);
        //             if (data.hasil == 'true') {
        //                 swal("", "Data berhasil Ditambahkan ", "success");
        //                 $(".button3").prop("disabled", true)
        //                 $("[name='managerial[]']").prop("disabled", true)

        //             } else if (data.hasil == 'false') {
        //                 swal("", "Perhatikan penginputan ", "info");

        //             }



        //         },
        //         complete: function() {

        //             $('#loader').delay(100).fadeOut();
        //         },
        //     });
        // }


        function kategoricatatan() {
            // alert("ss");
            var kesimpulan = $("input[name='kesimpulan[]']:checked").map(function() {
                var datanilai = this.value;
                return datanilai;
            }).get();
            var masukan = $("#masukan").val();
            var tanggapan = $("#tanggapan").val();
            var nikcore = $(".nikcore").val();
            var finaltujuan = $("#finaltujuan").val();

            var myurl = "<?= base_url(); ?>C_interview/insertKategori4";
            $.ajax({
                url: myurl,
                type: "POST",
                dataType: "JSON",
                data: {
                    tanggapan: tanggapan,
                    nikcore: nikcore,
                    masukan: masukan,
                    kesimpulan: kesimpulan,
                    finaltujuan: finaltujuan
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
            var totaldenganbobot = $("#totalkeseluruhan").val();
            var hasilfinalsummarray = parseInt(totaldenganbobot) + parseInt(totalkeseluruhan);
            $("#totalall").val(hasilfinalsummarray);
            $("#totalallv").val(hasilsummary);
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
            // validasi bobot dan realisasi
            // if (postbobotkpi < postrealkpi) {

            //     swal("", "Nilai Realisasi tidak boleh lebih besar dari nilai Bobot", "info");

            //     // alert('ok');
            // } else {


            // 
            // var finalcountskor = (parseInt(postrealkpi) / parseInt(postkpi)) * 100;
            // var finalcountnilai = (parseInt(postbobotkpi) * parseInt(finalcountskor)) / 100;



            var getkategorikpi = $("#kategorikpi" + x).val();

            // kpi nilai 
            //skor max kpi = (realisasi / target kpi) * 100
            var maxkpi = (parseInt(postrealkpi) / parseInt(postkpi)) * 100;

            // skor min kpi = (targetkpi / realisasi) * 100
            var minkpi = (parseInt(postkpi) / parseInt(postrealkpi)) * 100;
            var finalkpimin = Math.floor(minkpi);

            $('#skor' + x).prop("readonly", true);

            if (getkategorikpi == "") {
                swal("", "Harap Isi Kategori KPI Terlebih dahulu", "info");

            } else if (getkategorikpi == '1') {
                // skor kpi max
                $('#skor' + x).val(maxkpi);
                var kpifinal = maxkpi;

            } else if (getkategorikpi == '2') {
                // skor kpi min
                $('#skor' + x).val(finalkpimin);
                var kpifinal = finalkpimin;

            }

            // var finalcountnilai = (parseInt(postbobotkpi) * parseInt(kpifinal)) / 100;

            // nilai KPI
            var finalcountnilai = kpifinal < 100 ? kpifinal * (postbobotkpi / 100) : postbobotkpi;
            finalcountnilai = (finalcountnilai == '') ? 0 : finalcountnilai;

            var nilaikpimath = finalcountnilai;
            // console.log(postbobotkpi);
            if (postbobotkpi < nilaikpimath) {
                swal("", "Nilai  tidak boleh lebih besar dari nilai Bobot", "info");

            } else {
                $('#nilaikpi' + x).val(finalcountnilai);
                $('#nilaikpi' + x).prop("readonly", true);

            }



            getnilaikpi();
        }
        // alert(finalcount);
        // }

        function getnilaikpi() {
            var bobotkpi = $("input[name='nilaikpi[]']").map(function() {
                var qtywithKoma = this.value;
                var qtybersih = qtywithKoma.replace(/[^0-9]+/g, "");
                qtybersih = (qtybersih == '') ? 0 : qtybersih;
                return qtybersih;
            }).get();

            var sumarray = sumArray(bobotkpi);

            if (sumarray < 100) {
                result = sumarray * 0.6; // Jika M58 < 100, hasilnya M58 * 60%
            } else {
                swal("", "Nilai max 60 ", "info");
                result = 60; // Jika M58 >= 100, hasilnya 60
            }
            // result = sumarray * 0.6; // Jika M58 < 100, hasilnya M58 * 60%
            // var valuefinal = sumary.replace(/[^0-9]+/g, "");
            // valuefinal = (valuefinal == '') ? 0 : valuefinal;
            // console.log(sumarray);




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