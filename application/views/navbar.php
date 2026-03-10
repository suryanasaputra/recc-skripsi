<?php

ini_set('display_errors', 0);


?>


<!DOCTYPE html>
              <html lang="en">

              <head>
                <meta charset="utf-8">
                <meta content="width=device-width, initial-scale=1.0" name="viewport">

                <title>TVIP | Cari Pekerjaan</title>
                <meta content="" name="descriptison">
                <meta content="" name="keywords">

                <!-- Favicons -->
                <link href="<?php echo base_url();?>assets/img/logotvip.png" rel="icon">
                <link href="<?php echo base_url();?>assets/img/logotvip.png" rel="apple-touch-icon">
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@7.12.15/dist/sweetalert2.all.min.js"></script>
                <!-- Google Fonts -->
                <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Montserrat:300,400,500,700" rel="stylesheet">
                <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/sweetalert2@7.12.15/dist/sweetalert2.min.css'>
                <!-- Vendor CSS Files -->
                <link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css">
                <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
                <link href="<?php echo base_url();?>assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
                <link href="<?php echo base_url();?>assets/vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet">
                <link href="<?php echo base_url();?>assets/vendor/ionicons/css/ionicons.min.css" rel="stylesheet">
                <link href="<?php echo base_url();?>assets/vendor/owl.carousel/assets/owl.carousel.min.css" rel="stylesheet">
                <link href="<?php echo base_url();?>assets/vendor/venobox/venobox.css" rel="stylesheet">
                <link href="<?php echo base_url();?>assets/vendor/aos/aos.css" rel="stylesheet">


                <!-- Template Main CSS File -->
                <link href="<?php echo base_url();?>assets/css/style.css" rel="stylesheet">

                <!-- =======================================================
                * Template Name: NewBiz - v2.1.0
                * Template URL: https://bootstrapmade.com/newbiz-bootstrap-business-template/
                * Author: BootstrapMade.com
                * License: https://bootstrapmade.com/license/
                ======================================================== -->
              </head>
<body>


<header id="header" class="fixed-top mb-5">
                  <div class="container">

                    <div class="logo float-left">
                      <!-- Uncomment below if you prefer to use an text logo -->
                      <!-- <h1><a href="index.html">NewBiz</a></h1> -->
                       <!-- <h1 style="font-family: Montserrat, sans-serif; margin-left: 80px; margin-bottom: -40px; font-size: 20px;">Tirta Varia Intipratama</h1> -->
                      <a href="<?php echo base_url('c_id/index');?>"><img src="<?php echo base_url();?>assets/img/tviplengkap.png" alt="" class="img-fluid"></a>
                    </div>

                    <!-- .main-nav -->
<?php //echo $login->id ;
//die;
?>



<nav class="main-nav float-right d-none d-lg-block">
  
    <ul>
      <li><a href="http://tvip.co.id/id/">BERANDA</a></li>
      <li class="drop-down"><a href="#">TENTANG KAMI</a>
        <ul>
          <li><a href="https://tvip.co.id/id/sejarahperusahaan">SEJARAH PERUSAHAAN</a></li>
          <li><a href="https://tvip.co.id/id/visidanmisi">VISI, MISI & SIKAP</a></li>
          <li><a href="https://tvip.co.id/id/kegiatan">KEGIATAN</a></li>
          <li><a href="https://tvip.co.id/id/lokasi">LOKASI KAMI</a></li>
        </ul>
      </li>
      <li><a href="https://tvip.co.id/id/produk">PRODUK</a></li>
      <li class="drop-down"><a href="#">KARIR DENGAN KAMI</a>
        <ul>
          <li><a href="https://tvip.co.id/id/karir">KARIR</a></li>
          <li><a href="<?php echo base_url('c_id/caripekerjaan');?>">CARI PEKERJAAN</a></li>
        </ul>
      </li>
      <li class="drop-down" style="margin-right:9px;"><a href="#">
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
  <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
  <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"/>
</svg>

              </a>
      <?php if ($login->id == null ){?>

        <ul>
          <li><a href="<?php echo base_url('c_id/login');?>">LOGIN</a></li>
          <li><a href="<?php echo base_url('c_id/Daftar');?>">DAFTAR</a></li>
      </li>
    </ul>
  </nav>
<?php }elseif($login->id != null ){?>

  
      <ul>
        <li><a href="<?php echo base_url('c_kandidat/riwayat');?>">Riwayat lamaran</a></li>
        <li><a href="<?php echo base_url('c_kandidat/dataInduk');?>">Biodata</a></li> 
        <li><a href="<?php echo base_url('c_id/logout');?>">Logout</a></li>
    </li>
  </ul>
</nav>

<?php }?>

                  </div>
                </header>
