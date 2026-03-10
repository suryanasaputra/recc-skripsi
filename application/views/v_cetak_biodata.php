<?php

ini_set('display_errors', 0);


?>
<!DOCTYPE html>
<html>

<head>
    <title>Form Biodata</title>
    <script type="text/javascript">
        window.print();
        window.addEventListener('afterprint', (event) => {
            window.location = "https://assessment.tvip.co.id/adm-v2/c_kandidat/test_cv";
        });
    </script>
</head>
<link href="<?php echo base_url(); ?>assets/images/logotvip.png" rel="icon">
<link href="<?php echo base_url(); ?>assets/images/logotvip.png" rel="apple-touch-icon">
<style>
    tr {
        font-size: 13px;
        line-height: 17px;

    }

    .title {
        display: block;
        margin: auto;
        letter-spacing: 10px;

    }

    /* .title{
            padding-right:10px;

         } */
</style>

<body>
    <table border="3" width="900px">
        <!--header-->
        <tr bgcolor="">
            <td colspan="3" height="80px" style="font-family: Tahoma, Ganeva, sans-serif;">
                <img src="<?php echo base_url(); ?>assets/images/logotvip.png" style="float:left; width:17%; border: 3px solid;">
                <br>
                <center><b style="font-size: 20px;"><big>PT.TIRTA VARIA INTIPRATAMA</big></b></center>
                <center>Jl. KEDOYA RAYA NO.1, KEDOYA - JAKARTA BARAT</center>
                <hr style="border: 1px solid;">
                <b style="font-size: 20px;"><big>
                        <center>BIODATA KARYAWAN
                    </big></b></center>
            </td>
            <!-- tag dihilangkan-->
        </tr>
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        &emsp;
        FRM.HRD.03-/<?php echo date('d/m/y') ?>. <?= $data_induk->no_urut; ?>
        <td width="600px" height="1050px" bgcolor="" valign="top">
            <table>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="200px">Posisi yang dilamar</td>
                    <td width="20px">:</td>
                    <td width="380px"><strong><?php echo $data_induk->di_posisi; ?></strong></td>
                    <td rowspan="30">
                        <table border="1">
                            <tr>
                                <td width="130px" height="150px">
                                    <img src="\id\upload\biodata_pelamar\data_induk\pas_foto\<?php echo $data_induk->di_foto_pas ?>" width="170" height="170">
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="200px">Nama Lengkap</td>
                    <td width="20px">:</td>
                    <td width="200px"><?php echo  $data_induk->di_nama_lengkap; ?></td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="200px">Tempat / Tanggal Lahir</td>
                    <td width="20px">:</td>
                    <td width="200px"><?php echo $data_detail->dd_tempat_lahir; ?>, <?php echo date('d F Y', strtotime($data_detail->dd_tanggal_lahir)); ?></td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="200px">Jenis Kelamin</td>
                    <td width="20px">:</td>
                    <td width="200px"><?php echo $data_detail->dd_jenis_kelamin; ?></td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="200px">Status</td>
                    <td width="20px">:</td>
                    <td width="200px"><?php echo $data_detail->dd_status_pernikahan; ?></td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="200px">Agama</td>
                    <td width="20px">:</td>
                    <td width="200px"><?php echo $data_detail->dd_agama; ?></td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="200px">No. Telepon / HP</td>
                    <td width="20px">:</td>
                    <td width="200px"><?php echo $data_detail->dd_no_telp; ?></td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="200px">No. Kartu Keluarga (KK)</td>
                    <td width="20px">:</td>
                    <td width="200px"><?php echo $data_induk->di_no_kk; ?></td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="200px">No. Kartu Tanda Penduduk (KTP)</td>
                    <td width="20px">:</td>
                    <td width="200px"><?php echo $data_induk->di_no_ktp; ?></td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="200px" style="vertical-align: text-top;">Alamat Sesuai KTP</td>
                    <td width="20px" style="vertical-align: text-top;">:</td>
                    <td width="200px"><?php echo $data_detail->dd_alamat_ktp; ?></td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="200px">Refrensi <strong>(Jika Ada)</strong></td>
                    <td width="20px">:</td>
                    <td width="200px">...................................</td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="265px"><strong>RUMAH TEMPAT TINGGAL</strong></td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="200px">Kepemilikan</td>
                    <td width="20px">:</td>
                    <td width="200px"><?php echo $data_detail->dd_tempat_tinggal; ?></td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="200px">e. Lain - Lain</td>
                    <td width="20px">:</td>
                    <td width="200px">...................................</td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="250px"><strong>KENDARAAN</strong></td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="200px">Kepemilikan</td>
                    <td width="20px">:</td>
                    <td width="200px"><?php echo $data_induk->di_kendaraan; ?></td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="200px">d. Lain - Lain</td>
                    <td width="20px">:</td>
                    <td width="200px">...................................</td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="250px"><strong>SIM</strong></td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="200px">Tipe SIM</td>
                    <td width="20px">:</td>
                    <td width="200px"><?php $arrSim = array();

                                        foreach ($data_induk as $key => $value) {

                                            if (strcasecmp(substr($key, 0, 10), 'di_no_sim_') == 0 && $value)
                                                $arrSim[] = strtoupper(str_replace("_", " ", substr($key, 10))) . ' : ' . $value;
                                        }
                                        echo implode(' / ', $arrSim);
                                        ?> </td>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
            </table>
        </td>
    </table>
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    &emsp;&emsp;&emsp;&emsp;&emsp;
    Halaman 1 dari 5
    <br>
    <br>
    <br>



    <table border="3" width="900px">
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;

        FRM.HRD.03-/<?php echo date('d/m/y') ?>. <?= $data_induk->no_urut; ?>
        <td width="600px" height="1210px" bgcolor="" valign="top" style="font-family: Tahoma, Ganeva, sans-serif;">
            <table>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="265px"><strong>DATA SUAMI / ISTRI</strong></td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="200px">Nama Lengkap</td>
                    <td width="20px">:</td>
                    <?php
                    if ($data_keluarga == '0') { ?>
                        <td width="150px"></td>
                    <?php } else { ?>
                        <td width="200px"><?php echo $data_keluarga->dk_nama_lengkap_keluarga; ?></td>
                    <?php }
                    ?>

                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="200px">No. KTP</td>
                    <td width="20px">:</td>
                    <?php
                    if ($data_keluarga == '0') { ?>
                        <td width="150px"></td>
                    <?php } else { ?>
                        <td width="200px"><?php echo $data_keluarga->dk_no_ktp_keluarga; ?></td>
                    <?php }
                    ?>

                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="200px">Tempat / Tanggal Lahir</td>
                    <td width="20px">:</td>
                    <?php
                    if ($data_keluarga != '0') { ?>
                        <td width="500px"></td>
                    <?php } else { ?>
                        <td width="500px"><?php echo $data_keluarga->dk_tempat_lahir_keluarga; ?>, <?php echo date('d F Y', strtotime($data_keluarga->dk_tanggal_lahir_keluarga)); ?></td>
                    <?php }
                    ?>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="200px">Golongan Darah</td>
                    <td width="20px">:</td>
                    <?php
                    if ($data_keluarga == '0') { ?>
                        <td width="150px"></td>
                    <?php } else { ?>
                        <td width="200px"><?php echo $data_keluarga->dk_gol_darah_keluarga; ?></td>
                    <?php }
                    ?>

                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="200px">Kewarganegaraan</td>
                    <td width="20px">:</td>
                    <?php
                    if ($data_keluarga == '0') { ?>
                        <td width="150px"></td>
                    <?php } else { ?>
                        <td width="200px"><?php echo $data_keluarga->dk_kewarganegaraan_keluarga; ?></td>
                    <?php }
                    ?>

                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="200px">Pendidikan Terakhir</td>
                    <td width="20px">:</td>
                    <?php
                    if ($data_keluarga == '0') { ?>
                        <td width="150px"></td>
                    <?php } else { ?>
                        <td width="200px"><?php echo $data_keluarga->dk_pendidikan_keluarga; ?></td>
                    <?php }
                    ?>

                </tr>
            </table>
            <br>
            <table border="1">
                <tr colspan="3" bgcolor="#BDC2C2" style="-webkit-print-color-adjust: exact;">
                    <th width="10px">
                        <center>Hubungan Keluarga</center>
                    </th>
                    <th width="300px">
                        <center>Nama</center>
                    </th>
                    <th width="300px">
                        <center>Tempat / Tanggal Lahir</center>
                    </th>
                    <th width="10px">
                        <center>Golongan Darah</center>
                    </th>
                    <th width="260px">
                        <center>Pendidikan Terakhir</center>
                    </th>
                </tr>
                <?php
                foreach ($data_keluarga_anak as $u) {
                ?>
                    <tr colspan="3" bgcolor="">
                        <td width="45px">
                            <center>Anak Ke <?php echo $u['dka_urutan_anak'] ?></center>
                        </td>
                        <td width="45px">
                            <center><?php echo $u['dka_nama_anak'] ?></center>
                        </td>
                        <?php
                        if ($data_keluarga_anak != '0') { ?>
                            <td width="260px"></td>
                        <?php } else { ?>
                            <td width="260px">
                                <center><?php echo $u['dka_tempat_lahir_anak'] ?>, <?php echo date('d F Y', strtotime($u['dka_tanggal_lahir_anak'])); ?></center>
                            </td>
                        <?php }
                        ?>
                        <td width="10px">
                            <center><?php echo $u['dka_gol_darah_anak'] ?></center>
                        </td>
                        <td width="10px">
                            <center><?php echo $u['dka_pendidikan_anak'] ?></center>
                        </td>
                    </tr>
                <?php } ?>
            </table>
            <table>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="500px"><strong>SUSUNAN KELUARGA (TERMASUK ANDA SENDIRI)</strong></td>
                </tr>
            </table>
            <table>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="265">
                        <li><strong>AYAH</strong></li>
                    </td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="250px">Nama Ayah Kandung</td>
                    <td width="20px">:</td>
                    <?php
                    if ($data_keluarga == '0') { ?>
                        <td width="150px"></td>
                    <?php } else { ?>
                        <td width="200px"><?php echo $data_keluarga->dk_nama_ayah; ?></td>
                    <?php }
                    ?>

                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="250px">Tempat / Tanggal Lahir</td>
                    <td width="20px">:</td>
                    <?php
                    if ($data_keluarga == '0') { ?>
                        <td width="150px"></td>
                    <?php } else { ?>
                        <td width="500px"><?php echo $data_keluarga->dk_tempat_lahir_ayah; ?>, <?php echo date('d F Y', strtotime($data_keluarga->dk_tanggal_lahir_ayah)); ?></td>
                    <?php }
                    ?>

                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="250px">Jenis Kelamin</td>
                    <td width="20px">:</td>
                    <?php
                    if ($data_keluarga == '0') { ?>
                        <td width="150px"></td>
                    <?php } else { ?>
                        <td width="200px"><?php echo $data_keluarga->dk_jenis_kelamin_ayah; ?></td>
                    <?php }
                    ?>

                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="250px">Pendidikan Terakhir</td>
                    <td width="20px">:</td>
                    <?php
                    if ($data_keluarga == '0') { ?>
                        <td width="150px"></td>
                    <?php } else { ?>
                        <td width="200px"><?php echo $data_keluarga->dk_pendidikan_ayah; ?></td>
                    <?php }
                    ?>

                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="250px">Pekerjaan</td>
                    <td width="20px">:</td>
                    <?php
                    if ($data_keluarga == '0') { ?>
                        <td width="150px"></td>
                    <?php } else { ?>
                        <td width="200px"><?php echo $data_keluarga->dk_pekerjaan_ayah; ?></td>
                    <?php }
                    ?>

                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="250">
                        <li><strong>IBU</strong></li>
                    </td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="250px">Nama Ayah Kandung</td>
                    <td width="20px">:</td>
                    <?php
                    if ($data_keluarga == '0') { ?>
                        <td width="150px"></td>
                    <?php } else { ?>
                        <td width="200px"><?php echo $data_keluarga->dk_nama_ibu; ?></td>
                    <?php }
                    ?>

                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="250px">Tempat / Tanggal Lahir</td>
                    <td width="20px">:</td>
                    <?php
                    if ($data_keluarga == '0') { ?>
                        <td width="150px"></td>
                    <?php } else { ?>
                        <td width="500px"><?php echo $data_keluarga->dk_tempat_lahir_ibu; ?>, <?php echo date('d F Y', strtotime($data_keluarga->dk_tanggal_lahir_ibu)); ?></td>
                    <?php }
                    ?>

                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="250px">Jenis Kelamin</td>
                    <td width="20px">:</td>
                    <?php
                    if ($data_keluarga == '0') { ?>
                        <td width="150px"></td>
                    <?php } else { ?>
                        <td width="200px"><?php echo $data_keluarga->dk_jenis_kelamin_ibu; ?></td>
                    <?php }
                    ?>

                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="250px">Pendidikan Terakhir</td>
                    <td width="20px">:</td>
                    <?php
                    if ($data_keluarga == '0') { ?>
                        <td width="150px"></td>
                    <?php } else { ?>
                        <td width="200px"><?php echo $data_keluarga->dk_pendidikan_ibu; ?></td>
                    <?php }
                    ?>

                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="250px">Pekerjaan</td>
                    <td width="20px">:</td>
                    <?php
                    if ($data_keluarga == '0') { ?>
                        <td width="150px"></td>
                    <?php } else { ?>
                        <td width="200px"><?php echo $data_keluarga->dk_pekerjaan_ibu; ?></td>
                    <?php }
                    ?>

                </tr>
            </table>
            <br>
            <table border="1">
                <tr colspan="3" bgcolor="#BDC2C2" style="-webkit-print-color-adjust: exact;">
                    <th width="200px">
                        <center>Hubungan Keluarga</center>
                    </th>
                    <th width="400px">
                        <center>Nama</center>
                    </th>
                    <th width="200px">
                        <center>Jenis Kelamin</center>
                    </th>
                    <th width="260px">
                        <center>Pendidikan Terakhir</center>
                    </th>
                    <th width="260px">
                        <center>Pekerjaan</center>
                    </th>
                </tr>
                <?php
                foreach ($data_keluarga_saudara as $u) {
                ?>
                    <tr colspan="3" bgcolor="">
                        <td width="45px">
                            <center>Saudara Ke <?php echo $u['dks_urutan_saudara'] ?></center>
                        </td>
                        <td width="45px">
                            <center><?php echo $u['dks_nama_saudara'] ?></center>
                        </td>
                        <td width="45px">
                            <center><?php echo $u['dks_jenis_kelamin_saudara'] ?></center>
                        </td>
                        <td width="10px">
                            <center><?php echo $u['dks_pendidikan_saudara'] ?></center>
                        </td>
                        <td width="10px">
                            <center><?php echo $u['dks_pekerjaan_saudara'] ?></center>
                        </td>
                    </tr>
                <?php } ?>
            </table>
            <table>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="500px"><strong>RIWAYAT PENDIDIKAN</strong></td>
                </tr>
            </table>
            <br>
            <table border="1">
                <tr role="row" bgcolor="#BDC2C2" style="-webkit-print-color-adjust: exact;">
                    <th rowspan="2" width="150px">Pendidikan</th>
                    <th rowspan="2" width="430px">Nama Sekolah</th>
                    <th colspan="2" width="150px" style="text-align: center;">Tahun</th>
                    <th rowspan="2" width="150px">Lulus / Tidak </th>
                </tr>
                <tr role="row" bgcolor="#BDC2C2" style="-webkit-print-color-adjust: exact;">
                    <th width="80px"> Mulai </th>
                    <th width="80px"> Selesai </th>
                </tr>
                <tr>
                    <th width="150px">SD</th>
                    <td width="150px">
                        <center><?php echo $data_pendidikan['dp_nama_sd']; ?></center>
                    </td>
                    <td width="150px">
                        <center><?php echo $data_pendidikan['dp_tahun_sd_mulai']; ?></center>
                    </td>
                    <td width="150px">
                        <center><?php echo $data_pendidikan['dp_tahun_sd_selesai']; ?></center>
                    </td>
                    <td width="150px">
                        <center><?php echo $data_pendidikan['dp_keterangan_sd']; ?></center>
                    </td>
                </tr>
                <tr>
                    <th width="150px">SMP / MTS</th>
                    <td width="150px">
                        <center><?php echo $data_pendidikan['dp_nama_smp']; ?></center>
                    </td>
                    <td width="150px">
                        <center><?php echo $data_pendidikan['dp_tahun_smp_mulai']; ?></center>
                    </td>
                    <td width="150px">
                        <center><?php echo $data_pendidikan['dp_tahun_smp_selesai']; ?></center>
                    </td>
                    <td width="150px">
                        <center><?php echo $data_pendidikan['dp_keterangan_smp']; ?></center>
                    </td>
                </tr>
                <tr>
                    <th width="150px">SMK / SMA / MA</th>
                    <td width="150px">
                        <center><?php echo $data_pendidikan['dp_nama_sma']; ?></center>
                    </td>
                    <td width="150px">
                        <center><?php echo $data_pendidikan['dp_tahun_sma_mulai']; ?></center>
                    </td>
                    <td width="150px">
                        <center><?php echo $data_pendidikan['dp_tahun_sma_selesai']; ?></center>
                    </td>
                    <td width="150px">
                        <center><?php echo $data_pendidikan['dp_keterangan_sma']; ?></center>
                    </td>
                </tr>
                <tr>
                    <th width="200px">DIPLOMA / STRATA</th>
                    <td width="150px">
                        <center><?php echo $data_pendidikan['dp_nama_st']; ?></center>
                    </td>
                    <td width="150px">
                        <center><?php echo $data_pendidikan['dp_tahun_st_mulai']; ?></center>
                    </td>
                    <td width="150px">
                        <center><?php echo $data_pendidikan['dp_tahun_st_selesai']; ?></center>
                    </td>
                    <td width="150px">
                        <center><?php echo $data_pendidikan['dp_keterangan_st']; ?></center>
                    </td>
                </tr>
                <tr>
                    <th width="200px">UNIV / S1</th>
                    <td width="150px">
                        <center><?php echo $data_pendidikan['dp_nama_s1']; ?></center>
                    </td>
                    <td width="150px">
                        <center><?php echo $data_pendidikan['dp_tahun_s1_mulai']; ?></center>
                    </td>
                    <td width="150px">
                        <center><?php echo $data_pendidikan['dp_tahun_s1_selesai']; ?></center>
                    </td>
                    <td width="150px">
                        <center><?php echo $data_pendidikan['dp_keterangan_s1']; ?></center>
                    </td>
                </tr>
                <tr>
                    <th width="200px">UNIV / S2</th>
                    <td width="150px">
                        <center><?php echo $data_pendidikan['dp_nama_s2']; ?></center>
                    </td>
                    <td width="150px">
                        <center><?php echo $data_pendidikan['dp_tahun_s2_mulai']; ?></center>
                    </td>
                    <td width="150px">
                        <center><?php echo $data_pendidikan['dp_tahun_s2_selesai']; ?></center>
                    </td>
                    <td width="150px">
                        <center><?php echo $data_pendidikan['dp_keterangan_s2']; ?></center>
                    </td>
                </tr>
                <tr>
                    <th width="200px">UNIV / S3</th>
                    <td width="150px">
                        <center><?php echo $data_pendidikan['dp_nama_s3']; ?></center>
                    </td>
                    <td width="150px">
                        <center><?php echo $data_pendidikan['dp_tahun_s3_mulai']; ?></center>
                    </td>
                    <td width="150px">
                        <center><?php echo $data_pendidikan['dp_tahun_s3_selesai']; ?></center>
                    </td>
                    <td width="150px">
                        <center><?php echo $data_pendidikan['dp_keterangan_s3']; ?></center>
                    </td>
                </tr>
            </table>
        </td>
    </table>
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    &emsp;&emsp;&emsp;&emsp;&emsp;
    Halaman 2 dari 5
    <br>
    <br>
    <br>
    <table border="3" width="900px">
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        &emsp;

        FRM.HRD.03-/<?php echo date('d/m/y') ?>. <?= $data_induk->no_urut; ?>
        <td width="600px" height="1210px" bgcolor="" valign="top" style="font-family: Tahoma, Ganeva, sans-serif;">
            <table>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="265px"><strong>TRAINING / PELATIHAN</strong></td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
            </table>
            <table border="1">
                <tr colspan="3" bgcolor="#BDC2C2" style="-webkit-print-color-adjust: exact;">
                    <th width="450px">
                        <center>Nama Institut</center>
                    </th>
                    <th width="450px">
                        <center>Judul Pelatihan</center>
                    </th>
                    <th width="100px">
                        <center>Tahun</center>
                    </th>
                    <th width="300px">
                        <center>Tempat Pelatihan</center>
                    </th>
                    <th width="100px">
                        <center>Keterangan</center>
                    </th>
                </tr>
                <?php
                foreach ($data_pelatihan as $u) {
                ?>
                    <tr colspan="3" bgcolor="">
                        <td width="45px">
                            <center><?php echo $u['dpl_nama_pelatihan'] ?></center>
                        </td>
                        <td width="10px">
                            <center><?php echo $u['dpl_judul_pelatihan'] ?></center>
                        </td>
                        <td width="10px">
                            <center><?php echo $u['dpl_tahun_pelatihan'] ?></center>
                        </td>
                        <td width="10px">
                            <center><?php echo $u['dpl_tempat_pelatihan'] ?></center>
                        </td>
                        <td width="10px">
                            <center><?php echo $u['dpl_ket_pelatihan'] ?></center>
                        </td>
                    </tr>
                <?php } ?>
            </table>
            <table>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="265px"><strong>LANGUAGE / BAHASA</strong></td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
            </table>
            <table border="1">
                <tr colspan="3" bgcolor="#BDC2C2" style="-webkit-print-color-adjust: exact;">
                    <th width="500px">
                        <center>Nama Bahasa</center>
                    </th>
                    <th width="200px">
                        <center>Spoken / Lisan</center>
                    </th>
                    <th width="200px">
                        <center>Read / Membaca</center>
                    </th>
                    <th width="200px">
                        <center>Write / Menulis</center>
                    </th>
                </tr>
                <?php
                foreach ($data_bahasa as $u) {
                ?>
                    <tr colspan="3" bgcolor="">
                        <td width="500px">
                            <center><?php echo $u['db_nama_bahasa'] ?></center>
                        </td>
                        <td width="200px">
                            <center><?php echo $u['db_lisan'] ?></center>
                        </td>
                        <td width="200px">
                            <center><?php echo $u['db_membaca'] ?></center>
                        </td>
                        <td width="200px">
                            <center><?php echo $u['db_menulis'] ?></center>
                        </td>
                    </tr>
                <?php } ?>
            </table>
            <table>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="265px"><strong>SKILL / KEAHLIAN</strong></td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
            </table>
            <table border="1">
                <tr colspan="3" bgcolor="#BDC2C2" style="-webkit-print-color-adjust: exact;">
                    <th width="500px">
                        <center>Kelebihan</center>
                    </th>
                    <th width="500px">
                        <center>Kekurangan</center>
                    </th>
                </tr>
                <?php
                if ($data_keahlian == '0') { ?>
                    <td width="150px"></td>
                <?php } else { ?>
                    <td width="150px"><?php echo $data_keahlian->dkn_kelebihan; ?></td>
                <?php }
                ?>
                <?php
                if ($data_keahlian == '0') { ?>
                    <td width="150px"></td>
                <?php } else { ?>
                    <td width="150px"><?php echo $data_keahlian->dkn_kekurangan; ?></td>
                <?php }
                ?>
            </table>
            <table>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="265px"><strong>HOBI</strong></td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
            </table>
            <table border="1">
                <tr colspan="3" bgcolor="#BDC2C2" style="-webkit-print-color-adjust: exact;">
                    <th width="500px">
                        <center>Hobi 1</center>
                    </th>
                    <th width="500px">
                        <center>Hobi 2</center>
                    </th>
                    <th width="500px">
                        <center>Hobi 3</center>
                    </th>
                </tr>
                <tr>
                    <?php
                    if ($data_hobi == '0') { ?>
                        <td width="150px"></td>
                    <?php } else { ?>
                        <td width="150px">
                            <center><?php echo $data_hobi->dh_ket_hobi_1; ?></center>
                        </td>
                    <?php }
                    ?>
                    <?php
                    if ($data_hobi == '0') { ?>
                        <td width="150px"></td>
                    <?php } else { ?>
                        <td width="150px">
                            <center><?php echo $data_hobi->dh_ket_hobi_2; ?></center>
                        </td>
                    <?php }
                    ?>
                    <?php
                    if ($data_hobi == '0') { ?>
                        <td width="150px"></td>
                    <?php } else { ?>
                        <td width="150px">
                            <center><?php echo $data_hobi->dh_ket_hobi_3; ?></center>
                        </td>
                    <?php }
                    ?>
                </tr>
            </table>
            <table>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="265px"><strong>KONTAK DARURAT</strong></td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="250px">Nama Lengkap</td>
                    <td width="20px">:</td>
                    <td width="200px"><?php echo $data_keluarga_darurat->dkd_nama_kontak_darurat; ?></td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="250px">No. Telepon / HP</td>
                    <td width="20px">:</td>
                    <td width="200px"><?php echo $data_keluarga_darurat->dkd_nohp_kontak_darurat; ?></td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="250px">Alamat</td>
                    <td width="20px">:</td>
                    <td width="350px"><?php echo $data_keluarga_darurat->dkd_alamat_kontak_darurat; ?></td>
                </tr>
            </table>
            <br>
            <table>
                <td>
                    <div style="border: 1px solid;width: 100%;"></div>
                </td>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="900px"><strong>&nbsp;GAMBARKAN STRUKTUR ORGANISASI YANG MENJELASKAN POSISI ANDA DI TEMPAT TERAKHIR BEKERJA : </strong></td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td>
                        <div style="border: 1px solid;width: 100%;"></div>
                    </td>
            </table>
        </td>
    </table>
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    &emsp;&emsp;&emsp;&emsp;&emsp;
    Halaman 3 dari 5
    <br>
    <br>
    <br>
    <table border="3" width="900px">
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        &emsp;

        FRM.HRD.03-/<?php echo date('d/m/y') ?>. <?= $data_induk->no_urut; ?>
        <td width="600px" height="1210px" bgcolor="" valign="top" style="font-family: Tahoma, Ganeva, sans-serif;">
            <table>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="500px"><strong>PENGALAMAN KERJA</strong></td>
                </tr>
            </table>
            <br>
            <table border="1">
                <tr role="row" bgcolor="#BDC2C2" style="-webkit-print-color-adjust: exact;">
                    <th rowspan="2" width="300px">No.</th>
                    <th rowspan="2" width="300px">Nama Perusahaan</th>
                    <th rowspan="2" width="200px">Jabatan Awal</th>
                    <th colspan="2" width="150px" style="text-align: center;">Masa Jabatan</th>
                    <th rowspan="2" width="650px"> Tugas dan Tanggung Jawab </th>
                </tr>
                <tr role="row" bgcolor="#BDC2C2" style="-webkit-print-color-adjust: exact;">
                    <th width="80px"> Mulai </th>
                    <th width="80px"> Selesai </th>
                </tr>
                <tr>
                    <?php
                    $no = 1;
                    foreach ($data_pengalaman_kerja as $u) {
                    ?>
                        <td width="150px">
                            <center><?php echo $no++; ?>.</center>
                        </td>
                        <td width="150px">
                            <center><?php echo $u['dpk_nama_perusahaan'] ?></center>
                        </td>
                        <td width="150px">
                            <center><?php echo $u['dpk_jabatan_awal'] ?></center>
                        </td>
                        <td width="150px">
                            <center><?php echo date('d/m/Y', strtotime($u['dpk_tanggal_mulai_awal'])) ?></center>
                        </td>
                        <td width="150px">
                            <center><?php echo date('d/m/Y', strtotime($u['dpk_tanggal_selesai_awal'])) ?></center>
                        </td>
                        <td width="150px">
                            <center><?php echo $u['dpk_tugas_tanggung_jawab_awal'] ?></center>
                        </td>
                </tr>
            <?php } ?>
            </table>
            <br>
            <table border="1">
                <tr role="row" bgcolor="#BDC2C2" style="-webkit-print-color-adjust: exact;">
                    <th rowspan="2" width="200px">Jabatan Akhir</th>
                    <th colspan="2" width="150px" style="text-align: center;">Masa Jabatan</th>
                    <th rowspan="2" width="650px"> Tugas dan Tanggung Jawab </th>
                    <th rowspan="2" width="300px"> Gaji Terakhir </th>
                    <th rowspan="2" width="100px"> No. Telepon </th>
                </tr>
                <tr role="row" bgcolor="#BDC2C2" style="-webkit-print-color-adjust: exact;">
                    <th width="80px"> Mulai </th>
                    <th width="80px"> Selesai </th>
                </tr>
                <?php
                foreach ($data_pengalaman_kerja as $u) {
                ?>
                    <td width="150px">
                        <center><?php echo $u['dpk_jabatan_akhir'] ?></center>
                    </td>
                    <td width="150px">
                        <center><?php echo date('d/m/Y', strtotime($u['dpk_tanggal_mulai_akhir'])) ?></center>
                    </td>
                    <td width="150px">
                        <center><?php echo date('d/m/Y', strtotime($u['dpk_tanggal_selesai_akhir'])) ?></center>
                    </td>
                    <td width="150px">
                        <center><?php echo $u['dpk_tugas_tanggung_jawab_akhir'] ?></center>
                    </td>
                    <td width="150px">
                        <center><?php echo $u['dpk_gaji_terakhir'] ?></center>
                    </td>
                    <td width="150px">
                        <center><?php echo $u['dpk_telp_perusahaan'] ?></center>
                    </td>
                    </tr>
                <?php } ?>
            </table>
            <br>
            <table border="1">
                <tr colspan="3" bgcolor="#BDC2C2" style="-webkit-print-color-adjust: exact;">
                    <th width="880px">
                        <center>Alasan Keluar</center>
                    </th>
                </tr>
                <?php
                foreach ($data_pengalaman_kerja as $u) {
                ?>
                    <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                        <td>Dari <strong><u><?php echo $u['dpk_nama_perusahaan'] ?></u></strong>, <?php echo $u['dpk_alasan_keluar'] ?></td>
                    </tr>
                <?php } ?>
            </table>
        </td>
    </table>
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    &emsp;&emsp;&emsp;&emsp;&emsp;
    Halaman 4 dari 5
    <br>
    <br>
    <br>
    <br>

    <table border="3" width="900px">
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        &emsp;

        FRM.HRD.03-/<?php echo date('d/m/y') ?>. <?= $data_induk->no_urut; ?>
        <td width="600px" height="1210px" bgcolor="" valign="top" style="font-family: Tahoma, Ganeva, sans-serif;">
            <table>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="500px"><strong>WAJIB DI ISI</strong><strong style="color: red;"> ( &radic; ) </strong></td>
                </tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="500px"> PERTANYAAN </strong></td>
                    <td width="75px"> YA </strong></td>
                    <td width="105px"> TIDAK </strong></td>
                    <td> JIKA YA ( JELASKAN ) </strong></td>
                </tr>
            </table>
            <table>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="480px">Apakah anda pernah melamar di perusahaan ini sebelumnya ?</td>
                    <td width="89px">
                        <div style="border: 1px solid; width: 60px; height: 30px;"></div>
                    </td>
                    <td width="84px">
                        <div style="border: 1px solid; width: 60px; height: 30px;"></div>
                    </td>
                    <td width="75px">...........................................</td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="480px">Selain disini, adakah anda melamar pada perusahaan lain ?</td>
                    <td width="89px">
                        <div style="border: 1px solid; width: 60px; height: 30px;"></div>
                    </td>
                    <td width="84px">
                        <div style="border: 1px solid; width: 60px; height: 30px;"></div>
                    </td>
                    <td width="75px">...........................................</td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="480px">Apakah anda pernah mengalami kecelakaan kerja ?</td>
                    <td width="89px">
                        <div style="border: 1px solid; width: 60px; height: 30px;"></div>
                    </td>
                    <td width="84px">
                        <div style="border: 1px solid; width: 60px; height: 30px;"></div>
                    </td>
                    <td width="75px">...........................................</td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="480px">Apakah anda mempunyai pekerjaan sampingan ?</td>
                    <td width="89px">
                        <div style="border: 1px solid; width: 60px; height: 30px;"></div>
                    </td>
                    <td width="84px">
                        <div style="border: 1px solid; width: 60px; height: 30px;"></div>
                    </td>
                    <td width="75px">...........................................</td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="480px">Apakah anda pernah berurusan dengan polisi ?</td>
                    <td width="89px">
                        <div style="border: 1px solid; width: 60px; height: 30px;"></div>
                    </td>
                    <td width="84px">
                        <div style="border: 1px solid; width: 60px; height: 30px;"></div>
                    </td>
                    <td width="75px">...........................................</td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="480px">Apakah anda pernah menderita sakit keras ?</td>
                    <td width="89px">
                        <div style="border: 1px solid; width: 60px; height: 30px;"></div>
                    </td>
                    <td width="84px">
                        <div style="border: 1px solid; width: 60px; height: 30px;"></div>
                    </td>
                    <td width="75px">...........................................</td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="480px">Apakah anda pernah dirawat di RS dalam 2 tahum terakhir ?</td>
                    <td width="89px">
                        <div style="border: 1px solid; width: 60px; height: 30px;"></div>
                    </td>
                    <td width="84px">
                        <div style="border: 1px solid; width: 60px; height: 30px;"></div>
                    </td>
                    <td width="75px">...........................................</td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="480px">Jika diterima, bersediakah anda ditempatklan diluar kota ?</td>
                    <td width="89px">
                        <div style="border: 1px solid; width: 60px; height: 30px;"></div>
                    </td>
                    <td width="84px">
                        <div style="border: 1px solid; width: 60px; height: 30px;"></div>
                    </td>
                    <td width="75px">...........................................</td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="480px">Jika diterima, kapankah anda dapat memulai untuk bekerja ?</td>
                    <td width="89px">
                        <div style="border: 1px solid; width: 60px; height: 30px;"></div>
                    </td>
                    <td width="84px">
                        <div style="border: 1px solid; width: 60px; height: 30px;"></div>
                    </td>
                    <td width="75px">...........................................</td>
                </tr>
            </table>
            <br>
            <table>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="850px">Dengan ini saya menyatakan bahwa keterangan yang saya berikan diatas benar adanya.</td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="700px">Dan saya sanggup memenuhi persyaratan perekrutan ( yaitu penyimpanan ijazah sebagai jaminan ) serta mengikuti tes-tes yang berkaitan.</td>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr></tr>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="700px">Bilamana ternyata terdapat ketidakbenaran, saya bertanggung jawab penuh atas akibatnya.</td>
                </tr>
            </table>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
            <table>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="680px"></td>
                    <td>Jakarta, ........................</td>
                </tr>
            </table>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
            <table>
                <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                    <td width="700px"></td>
                    <td>( <?php echo $data_induk->di_nama_lengkap; ?> )</td>
                </tr>
            </table>
        </td>
    </table>
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    &emsp;&emsp;&emsp;&emsp;&emsp;
    Halaman 5 dari 5
</body>