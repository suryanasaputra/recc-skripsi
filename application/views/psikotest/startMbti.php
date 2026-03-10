<?php

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- <meta http-equiv="refresh" content="1800;url=logout.php" /> -->
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>TVIP | TEST 2</title>

    <!-- Bootstrap -->
    <link href="<?= base_url() ?>assets/img/logotvip.png" rel="icon">
    <link href="<?= base_url() ?>assets/img/logotvip.png" rel="apple-touch-icon">
    <link href="<?= base_url() ?>assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url() ?>assets/css/style.css" rel="stylesheet">
    <!-- sweeat alert -->
    <link href="<?= base_url() ?>assets/sweet_alert/dist/sweetalert.css" rel="stylesheet" />
    <link rel="stylesheet" href="<?= base_url() ?>assets/datatables/dataTables.bootstrap.css">
</head>

<body>
    <div class="container">

        <div class="navigasi">

            <nav class="navbar navbar-default">
                <div class="container-fluid">
                    <!-- Brand and toggle get grouped for better mobile display -->
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                            <span class="sr-only">Toggle navigation</span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                        <a class="navbar-brand" href="startsoalmbti.php"><img alt="Brand" src="<?= base_url() ?>assets/img/tvip.png" width="30"></a>

                    </div>

                    <!-- Collect the nav links, forms, and other content for toggling -->
                    <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">

                        <ul class="nav navbar-nav navbar-right">
                            <li class="dropdown">
                                <a class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"> Menu <span class="caret"></span></a>
                                <ul class="dropdown-menu">
                                    <?php if ($_SESSION['user'] == 'admin' || $_SESSION['user'] == 'sigit') { ?>
                                        <!-- <li><a onclick="manage_user()">Manage User</a></li> -->
                                        <!-- <li><a onclick="soaljawab()">Multiple Choice Questions</a></li> -->
                                        <!-- <li><a onclick="scorepg()">Multiple Choice Score</a></li>
                    <li><a onclick="scoredisc()">Personality Profile Assessment Score</a></li> -->
                                        <li role="separator" class="divider"></li>
                                    <?php  }  ?>
                                    <!-- <li><a href="startsoalpg.php">Test 1</a></li> -->
                                    <!--         <li><a href="startsoaldisc.php">Test 1</a></li>
                    <li><a href="startsoalmbti.php">Test 2</a></li>
                    <li><a href="startsoalketelitian1.php">Test 3</a></li>
                    <li><a href="startsoalketelitian2.php">Test 4</a></li>
                    <li><a href="startsoalexcel.php">Test 5</a></li>
                    <li role="separator" class="divider"></li>
                    <li><a href="logout.php">Logout</a></li> -->
                                    <li><a href="startsoaldisc.php">Test 1 (FRM.HRD.29) </a></li>
                                    <li><a href="startsoalmbti.php">Test 2 (FRM.HRD.30)</a></li>
                                    <li><a href="startsoalketelitian1.php">Test 3 (FRM.HRD.31)</a></li>
                                    <li><a href="startsoalketelitian2.php">Test 4 (FRM.HRD.31)</a></li>
                                    <!-- <li><a href="startsoalexcel.php">Test 5</a></li> -->
                                    <li role="separator" class="divider"></li>
                                    <li><a href="logout.php">Logout</a></li>
                                </ul>
                            </li>
                        </ul>
                    </div><!-- /.navbar-collapse -->
                </div><!-- /.container-fluid -->
            </nav>
        </div>
        <style type="text/css">
            .overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100vh;
                background: rgba(0, 0, 0, .8);
                z-index: 999;
                opacity: 0.2;
                transition: all 0.5s;
                text-align: center;
            }

            .img-spinner {
                width: 105px;
                height: 105px;
                margin-top: 10%;
            }
        </style>

        <div class="isi">
            <div class="jumbotron">
                <div id="kontenku">
                    <div class="row">
                        <div id="preloading" class="spinner overlay" style="display: none;"> <img class="img-spinner" src="<?= base_url() ?>assets/tutorial/load.gif"></div>

                        <div class="col-sm-12 text-center">
                            <img src="<?= base_url() ?>assets/img/tvip.png" alt="<?= base_url() ?>assets/img/tvip.png" class="img img-responsive imgku" width="140">
                            <iframe width="560" height="315" src="https://assessment.tvip.co.id/essay/assets/tutorial/test2.m4v" frameborder="0" allowfullscreen></iframe>
                            </iframe>
                        </div>
                        <div class="col-sm-12 text-center">
                            <br>
                            <h2><strong>Selamat Datang,</strong> <strong style="text-transform: uppercase;"><?= $_SESSION["user"]; ?></strong></h2>
                            <p><strong>TEST 2</strong></p>
                            <div class="alert alert-warning alert-dismissible text-center" style="background-color:#0E4C80; color:white; " role="alert">
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                <strong>Instruksi</strong> : Pastikan anda mengikuti instruksi dibawah ini sebelum anda mengerjakan test.
                                <br>maksimal waktu pengerjaan <strong>10 menit</strong>.
                                <br>jika waktu habis jawaban otomatis tersimpan
                                <br>pilihlah pernyataan yg paling sesuai dengan diri anda
                                </strong>. <br>Silahkan klik <strong>START</strong> untuk memulai.
                            </div>
                            <br>
                            <p><a class="btn btn-primary btn-lg" onclick="mulai()" role="button"><strong>START</strong></a></p>
                        </div>

                    </div>
                </div>

            </div>
        </div>

        <div class="footer">
            <p>&copy;Copyright 2020 ICT Department - TVIP. All Rights Reserved.</p>
        </div>




    </div>


    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    <script src="<?= base_url() ?>assets/js/jquery.min.js"></script>
    <!-- Include all compiled plugins (below), or include individual files as needed -->
    <script src="<?= base_url() ?>assets/js/bootstrap.min.js"></script>
    <!-- sweetalert -->
    <script src="<?= base_url() ?>assets/sweet_alert/dist/sweetalert.min.js"></script>
    <!-- datatable -->
    <script src="<?= base_url() ?>assets/datatables/jquery.dataTables.min.js"></script>
    <script src="<?= base_url() ?>assets/datatables/dataTables.bootstrap.min.js"></script>

    <script>
        //<?php if (isset($_SESSION["mulai_kuis_mbti"]) && isset($_SESSION["mulai_mbti"]) == false) : ?>
        mulai();
        <?php endif; ?>

        function mulai() {
            $("#preloading").show();
            $('#kontenku').load('<?= base_url() ?>test/testMbti');

        }

        function soaljawab() {
            $('#kontenku').load('<?= base_url() ?>test/testMbti');
            $("#preloading").hide();

        }
        // function scorepg() {
        //   $('#kontenku').load('ajax/scorepg.php');
        // }
        // function scoredisc() {
        //   $('#kontenku').load('ajax/scoredisc.php');
        // }
        function manage_user() {
            $('#kontenku').load('ajax/user.php');
        }
    </script>
</body>

</html>