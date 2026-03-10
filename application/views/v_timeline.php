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

    <title>TVIP | Filter</title>

    <link href="<?php echo base_url(); ?>assets/images/tvip.png" rel="icon">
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
                        <center><a href="<?php echo base_url(); ?>" class="site_title"> <img src="<?php echo base_url(); ?>assets/images/tvip.png" style="width: 29%;"> </a></center>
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

            <div class="right_col" role="main">
                <div class="">
                    <div class="page-title" style="height:auto">
                        <div class="title_left">

                        </div>
                        <div class="clearfix"></div>
                    </div>

                    <?php echo $this->session->flashdata('massage'); ?>




                    <div class="card-box table-responsive">






                        <table id="datatable" class="table table-striped table-bordered">

                            <thead>

                                <tr style="background-color: #2A3F54; color: #fff; text-align: center;">
                                    <th rowspan="2">No</th>
                                    <th rowspan="2">Posisi</th>
                                    <th rowspan="2">Nama Lengkap</th>
                                    <th rowspan="2">Status Calon Karyawan</th>
                                </tr>
                            </thead>


                            <tbody>
                                <?php
                                $no = 1;
                                // var_dump($kandidat);
                                // die;
                                foreach ($kandidat as $u) {
                                ?>



                                    <tr style="text-align: center;">
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo $u->posisi; ?></td>
                                        <td><?php echo $u->di_nama_lengkap; ?></td>
                                        <td>
                                            <?php if ($u->psikotest == 1) {
                                                echo "PROSES PSIKOTEST";
                                            } else {
                                                if ($u->Interview == 1) {
                                                    echo "PROSES INTERVIEW";
                                                } else {

                                                    if ($u->PKWT == 1) {
                                                        echo "PROSES PKWT";
                                                    } else {
                                                        echo "Belum melakukan proses DAFTAR PESERTA";
                                                    }
                                                }
                                            }
                                            ?></td>
                                    </tr>

                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>






            <?php


            foreach ($kandidat as $h) :
                $di_id = $h->di_id;
                $no_ktp = $h->di_no_ktp;
                $nama = $h->di_nama_lengkap;
                $posisi = $h->posisi_user;

            ?>
                <div class="modal" id="satu<?php echo $di_id; ?>" tabindex="-1" role="dialog">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Kirim email</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">

                                <?php if ($h->status_send_email == null) { ?>
                                    <p class="text-danger">note : anda belum pernah mengirimkan undangan pada kandidat ini
                                    <p>

                                    <?php } else { ?>

                                    <p class="text-danger">note : anda sudah <?= $h->status_send_email; ?> kali mengirim undangan interview kepada kandidat ini
                                    <p>

                                    <?php } ?>
                                    <hr>
                                    <br>
                                    apakah anda yakin mengirim undangan kepada email ini?
                            </div>
                            <div class="modal-footer">
                                <form action="<?= base_url(); ?>c_kandidat/testing" method="post">
                                    <input type="hidden" name="no_ktp" value="<?= $h->di_no_ktp; ?>" id="ktp">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Kirim</button>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>


    <?php


    foreach ($kandidat as $h) :
        $di_id = $h->di_id;
        $no_ktp = $h->di_no_ktp;
        $nama = $h->di_nama_lengkap;
        $posisi = $h->posisi_user;

    ?>
        <div class="modal" id="tiga<?php echo $di_id; ?>" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Kirim undangan Interview</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <?php if ($h->status_send == null) { ?>
                            <p class="text-danger">note : anda belum pernah mengirimkan undangan pada kandidat ini
                            <p>

                            <?php } else { ?>

                            <p class="text-danger">note : anda sudah <?php echo $h->status_send; ?> kali mengirim undangan interview kepada kandidat ini
                            <p>

                            <?php } ?>
                            <hr>

                            <form action="<?= base_url(); ?>c_interview/sendEmail" method="post">




                                <input type="hidden" value="<?= $h->id_interview; ?>" name="id">

                                <?php if ($u->lokasi_interview == 'Via online') { ?>
                                    <label for="">Link gmeet</label>
                                    <input type="hidden" value="<?= $u->id_interview; ?>" name="id">
                                    <input type="text" required name="link" onkeypress="return Angka(event)" class="form-control" placeholder="" id="di_no_bpjstk">

                                <?php } else { ?>


                                <?php } ?>


                    </div>
                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tidak</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    </div>
    </div>




    <!-- Modal -->





    <!-- footer content -->
    <?php include("v_footer.php"); ?>
    <!-- /footer content -->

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
    <script src="<?php echo base_url(); ?>assets/vendors/pdfmake/build/pdfmake.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/vendors/pdfmake/build/vfs_fonts.js"></script>







    <script>
        var serverClock = jQuery("#jamServer");
        if (serverClock.length > 0) {
            showServerTime(serverClock, serverClock.text());
        }

        function showServerTime(obj, time) {
            var parts = time.split(":"),
                newTime = new Date();

            newTime.setHours(parseInt(parts[0], 10));
            newTime.setMinutes(parseInt(parts[1], 10));
            newTime.setSeconds(parseInt(parts[2], 10));

            var timeDifference = new Date().getTime() - newTime.getTime();

            var methods = {
                displayTime: function() {
                    var now = new Date(new Date().getTime() - timeDifference);
                    obj.text([
                        methods.leadZeros(now.getHours(), 2),
                        methods.leadZeros(now.getMinutes(), 2),
                        methods.leadZeros(now.getSeconds(), 2)
                    ].join(":"));
                    setTimeout(methods.displayTime, 500);
                },

                leadZeros: function(time, width) {
                    while (String(time).length < width) {
                        time = "0" + time;
                    }
                    return time;
                }
            }
            methods.displayTime();
        }
    </script>


    <script>
        function bpjsketenagakerjaan(x) {
            if (x == 0) {

                $(".link").show();

                $('#link').prop('required', true);

            } else {

                $(".link").hide();

            }

        }
    </script>

    <script type="">


        $(document).ready(function(){

        $("#ditolak").click(function(){
            $("#loader").show();
            // $("#load").load("<?php echo base_url(); ?>assets/images/load.gif"
          });
});

</script>



    <!-- Custom Theme Scripts -->
    <script src="<?php echo base_url(); ?>assets/build/js/custom.min.js"></script>

</body>

</html>