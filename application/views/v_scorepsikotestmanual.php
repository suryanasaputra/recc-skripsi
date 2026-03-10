<?php
require 'vendor/autoload.php';

use GuzzleHttp\Client;
?>
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css">

<div class="container body">
    <!-- Page Content -->
    <div class="right_col" role="main">
        <div class="page-title">
            <div class="title_left">
                <?php echo $this->session->flashdata('massage'); ?>
            </div>
            <div class="clearfix"></div>
        </div>

        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="card">
                    <div class="card-header bg-light text-white">
                        <h4 class="card-title"></h4>
                    </div>
                    <div class="card-body">
                        <!-- Filter Form -->

                        <!-- Data Table -->
                        <div class="table-responsive">
                            <table id="datatable" class="table table-striped table-bordered">
                                <thead>
                                    <tr class='bg-info text-light'>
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
                                        <th colspan="3" style="vertical-align: middle;"> TEST 5</th>
                                        <th rowspan="3" style="vertical-align: middle;"> Aksi</th>
                                    </tr>
                                    <tr>
                                        <th colspan="3" style="text-align: center;">D</th>
                                        <th colspan="3" style="text-align: center;">I</th>
                                        <th colspan="3" style="text-align: center;">S</th>
                                        <th colspan="3" style="text-align: center;">C</th>
                                        <th colspan="3" style="text-align: center;">*</th>
                                        <th colspan="3" style="text-align: center;">MBTI</th>
                                        <th colspan="3" style="text-align: center;">KETELITIAN 1</th>
                                        <th colspan="3" style="text-align: center;">KETELITIAN 2</th>
                                        <th colspan="3" style="text-align: center;">EXCEL</th>
                                    </tr>
                                    <tr>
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
                                        <th style="text-align: center;">Nilai Excel</th>
                                        <th style="text-align: center;">Validasi excel</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    </tr>

                                    <?php

                                    // var_dump($data);
                                    // die;
                                    $no = 1;
                                    foreach ($hasilpsikotes as $u) { ?>
                                        <tr style="text-align: center; color:white;">
                                            <td><?php echo $no++; ?></td>
                                            <td><img src="http:\\127.0.0.1\id\upload\biodata_pelamar\data_induk\pas_foto\<?php echo $u->di_foto_pas ?>" alt="" style="width: 100px; height: 100px;"></td>
                                            <td><?php echo date('d-m-Y', strtotime($u->tanggal_test)); ?></td>
                                            <td><?php

                                                //   $jabatan = $u->posisi;
                                                //   $curl = curl_init();
                                                //   curl_setopt($curl, CURLOPT_URL,"http://hrd.tvip.co.id/rest_server/master/jabatan/index?no_jabatan_karyawan=$jabatan");
                                                //   curl_setopt($curl, CURLOPT_RETURNTRANSFER,1);
                                                //   $result = curl_exec($curl);
                                                //   curl_close($curl);

                                                //   $result = json_decode($result, true);


                                                // echo $result['data'][0]["jabatan_karyawan"];                                

                                                ?></td>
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
                                            <td style="text-align: justify; font-size:15px; margin:auto;"><?php echo $u->jawaban_mbti_kelebihan ?></td>
                                            <td style="text-align: justify; font-size:15px; margin:auto;"><?php echo $u->jawaban_mbti_kekurangan ?></td>
                                            <td><?php echo $u->HASIL_B ?></td>
                                            <td><?php echo $u->HASIL_S ?></td>
                                            <td><?php echo $u->TOTAL_KETELITIAN_1 ?></td>
                                            <td><?php echo $u->HASIL_JAWABAN_1 ?></td>
                                            <td><?php echo $u->HASIL_JAWABAN_2 ?></td>
                                            <td>
                                                <?php $ketelitian = ($u->HASIL_JAWABAN_1 + $u->HASIL_JAWABAN_2) / 2; ?>
                                                <?php echo $ketelitian; ?>

                                            </td>
                                            <!-- <td>
                              
                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalubah<?php echo $u->di_id ?>">
                                kirim
                                </button>
                                      
                                </td>  -->

                                            <?php
                                            if ($u->jawaban_excel != null && $u->nilai != null) { ?>

                                                <td>
                                                    <center><button class="btn"><a href="http://assessment.tvip.co.id/essay/jawaban_excel/<?= $u->jawaban; ?>"><i class="fa fa-download"></i></button></center></a>
                                                </td>
                                                <td><?php echo $u->nilai ?></td>
                                                <td>
                                                    <button disabled class="btn btn-secondary " href="<?= base_url(); ?>C_psikotes/nilaiexel/<?= $u->id; ?>">Nilai</button>
                                                </td>

                                            <?php } elseif ($u->jawaban_excel == null) { ?>

                                                <td></td>
                                                <td>0</td>
                                                <td>
                                                    <button class="btn btn-secondary" disabled href="<?= base_url(); ?>C_psikotes/nilaiexel/<?= $u->noktp; ?>">Nilai</button>
                                                </td>

                                            <?php } elseif ($u->jawaban_excel != null) { ?>

                                                <td>
                                                    <center><button class="btn"><a href="http://assessment.tvip.co.id/essay/jawaban_excel/<?= $u->jawaban; ?>"><i class="fa fa-download"></i></button></center></a>
                                                </td>
                                                <td><?php echo $u->nilai ?></td>
                                                <td>
                                                    <a class="btn btn-primary " href="<?= base_url(); ?>C_psikotes/nilaiexel/<?= $u->id; ?>">Nilai</a>
                                                </td>



                                            <?php } elseif ($u->jawaban_excel && $u->nilai == null) { ?>
                                                <td></td>
                                                <td>0</td>
                                                <td>
                                                </td>




                                            <?php } ?>
                                            <td>
                                                <div class="row">
                                                    <div class="col">
                                                        <a class='btn btn-sm btn-primary' href="<?= base_url(); ?>c_psikotes/getmbti/<?= $u->id; ?>">Pdf<i class="fa-solid fa-file-pdf"></i></a>
                                                    </div>

                                                    <div class="col">
                                                        <a class='btn btn-sm btn-success' href="<?= base_url(); ?>c_interview/exportnew/<?= $u->id; ?>">Excel<i class="fa-regular fa-file-excel"></i></a>
                                                    </div>
                                                </div>


                                            </td>




                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div> <!-- /.table-responsive -->
                    </div> <!-- /.card-body -->
                </div> <!-- /.card -->
            </div>
        </div>
    </div>
</div>