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
    <script type="text/javascript">
        window.print();
        window.addEventListener('afterprint', (event) => {
            window.location = "<?= base_url(); ?>";
        });
    </script>


    <style>
        .form-c {
            width: 250px;
        }

        .tbl {
            /* width: 100px; */
            height: 10px;
        }

        ol li {
            /* width: 50px; */
        }
    </style>
</head>


<body>
    <!-- page content -->


    <div class="container">
        <p class='text-center'><b>
                FORM EVALUASI KARYAWAN
            </b></p>
        <p class='text-center'><b>
                PT TIRTA VARIA INTIPRATAMA
            </b></p>
        <table class="table table-striped table-bordered mt-5 tbl" border="1">
            <tr>
                <th class="bg-primary">Nama :</th>
                <th><?= $header->Nama; ?></th>
                <th>NIK :</th>
                <th><?= $header->nik; ?></th>
                <th>JABATAN :</th>
                <th><?= $header->jabatan; ?></th>
            </tr>
            <tr>
                <th>LOKASI :</th>
                <th><?= $header->lokasi; ?></th>
                <th>PENDIDIKAN :</th>
                <th><?= $header->nik; ?></th>
                <th>DEPARTEMENT :</th>
                <th><?= $header->divisi; ?></th>
            </tr>
            <tr>
                <th>TANGGAL MASUK KERJA :</th>
                <th><?= $header->tgl_penilaian; ?></th>
                <th>TANGGAL PENILAIAN :</th>
                <th><?= $header->tgl_penilaian; ?></th>
                <th>TUJUAN PENILAIAN :</th>
                <th><?= $header->tujuanPenilaian; ?></th>
            </tr>
        </table>


    </div>


    <div class="card ">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    1. PRODUKTIFITAS
                    <table class="table table-striped table-bordered mt-4 tbl" border="1">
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
                                        <td class="text-center"><input type="text" name="bobotkpi[]" onchange="getbobotkpi()" value="<?= $k->bobotkpi; ?>" readonly class="form-control" id="bobot<?= $i ?>"></td>
                                        <td class="text-center"><input type="text" name="targetkpi[]" class="form-control" onkeyup='getTargetkpi(this)' id="targetkpi<?= $i ?>" readonly value="<?= $k->targetkpi; ?>"></td>
                                        <td class="text-center"><input type="text" name="realisasikpi[]" class="form-control" onkeyup='getTargetkpi(this)' id="realisasikpi<?= $i ?>" readonly value="<?= $k->realisasikpi; ?>"></td>
                                        <td class="text-center"><input type="text" name="skor[]" class="form-control" id="skor<?= $i ?>" value="<?= $k->skorkpi; ?>" readonly></td>
                                        <td class="text-center"><input type="text" name="nilaikpi[]" class="form-control" id="nilaikpi<?= $i ?>" value="<?php
                                                                                                                                                        $hasil = round($k->nilaikpi, 2);

                                                                                                                                                        // Menampilkan hasil dengan format angka
                                                                                                                                                        echo number_format($hasil, 2);; ?>" readonly></td>

                                    </tr>
                                <?php } ?>
                                <tr>
                                    <td colspan="2">SUB TOTAL NILAI:</td>
                                    <td colspan="1"><input type="text" class="form-control" name="totalkpi" readonly id="totalkpi" value="<?= $kesimpulan->subBobotkpi; ?>"></td>
                                    <td colspan="3"></td>
                                    <td colspan="6"><input type="text" class="form-control" name="namekpi" readonly id="totalnilai" value="<?= $kesimpulan->subNilaikpi; ?>"></td>
                                </tr>
                                <tr>
                                    <td colspan="6">NILAI KESELURUHAN (V) dengan bobot 60% :</td>
                                    <td colspan="6"><input type="text" class="form-control" name="totalkeseluruhan" readonly id="totalkeseluruhan" value="<?= $kesimpulan->nilaiKeseluruhanbobot; ?>"></td>
                                </tr>
                                <tr>
                                    <td colspan="6">TOTAL NILAI KESELURUHAN (Total Nilai I + II + III + IV + V) :</td>
                                    <td colspan="6"><input type="text" name="totalall" id="totalall" class="form-control" readonly value="<?= $kesimpulan->nilaiKeseluruhan5; ?>"></td>
                                </tr>
                            </table>

                        </form>
                    </div>
                </div>
            </div>
            <br>
            <br>
            <br>
            <div class="row">
                <div class="col-md-6 mt-5">
                    CATATAN SEBAGAI BAHAN MASUKKAN TERHADAP KARYAWAN YANG DINILAI
                    <textarea class="form-control col-md-6" readonly name="masukan" id="masukan" cols="10" rows="10"><?= $catatan->catatan_1 ?></textarea>
                </div>
                <div class="col-md-6 mt-5">
                    TANGGAPAN KARYAWAN YANG DI NILAI </div>
                <textarea class="form-control" name="tanggapan" readonly id="tanggapan" cols="30" rows="10"><?= $catatan->catatan_2 ?></textarea>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col mt-3">
            <form action="<?= base_url(); ?>C_interview/insertkategori5" method="post" name="kategori4" data-parsley-validate class="form-horizontal form-label-left" enctype="multipart/form-data">

                <h6>KESIMPULAN :</h6>
        </div>
        <div class="col">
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

    </div>

    <div class="row mt-5 text-center">
        <div class="col">
            <img src="<?= base_url() ?>assets/uploads/qr/<?= $header->nik_user_barcode; ?>" alt="" width="50%">
            <br>
            <label for="">NIK Karyawan</label>
        </div>
        <div class="col"><img src="<?= base_url() ?>assets/uploads/qr/<?= $header->nik_penilai_barcode; ?>" alt="" width="50%">
            <br>
            <label for="">NIK Penilai</label>

        </div>
        <div class="col"><img src="<?= base_url() ?>assets/uploads/qr/<?= $header->nik_atasan_barcode; ?>" alt="" width="50%">
            <br>
            <label for="">NIK Atasan</label>

        </div>
    </div>
    </div>
    </div>
    </div>





    <!-- /page content -->

    <!-- footer content -->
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