<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>TVIP | Sejarah Perusahaan</title>
  <meta content="" name="descriptison">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="<?php echo base_url();?>assets/img/logotvip.png" rel="icon">
  <link href="<?php echo base_url();?>assets/img/logotvip.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Montserrat:300,400,500,700" rel="stylesheet">

  <!-- Vendor CSS Files -->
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

            <!-- ======= Header ======= -->
            <header id="header" class="fixed-top">
              <div class="container">

                <div class="logo float-left">
                  <!-- Uncomment below if you prefer to use an text logo -->
                  <!-- <h1><a href="index.html">NewBiz</a></h1> -->
                  <!--  <h1 style="font-family: Montserrat, sans-serif; font-size: 15px;">Tirta Varia Intipratama</h1> -->
                  <a href="<?php echo base_url('c_id/index');?>"><img src="<?php echo base_url();?>assets/img/tviplengkap.png" alt="" class="img-fluid"></a>
                </div>

                <?php include("v_navbar.php");?>
                <!-- .main-nav -->

              </div>
            </header><!-- #header -->

           <!--  <main id="main"> -->

              <!-- <section id="intro-tentangkami" class="clearfix">
                <div class="container" data-aos="fade-up">
                </section>
              </br> -->

                <!-- ======= Intro Section ======= -->
              <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
                <!-- Indicators -->
                <!-- <ol class="carousel-indicators">
                  <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
                  <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
                  <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
                  <li data-target="#carouselExampleIndicators" data-slide-to="3"></li>
                </ol> -->
                <!-- Wrapper for slides -->
                <div class="carousel-inner">
                  <div class="carousel-item active">
                   <img class="d-block w-100" style="margin-top: 60px;" src="<?php echo base_url();?>assets/img/tentangkami/sejarahtvip1.png" data-color="lightblue" alt="First 
                   Image">
                  </div>
                  <!-- <div class="carousel-item">
                    <img class="d-block w-100" src="<?php echo base_url();?>assets/img/intro-bg.png" data-color="firebrick" alt="Second Image">
                  </div>
                  <div class="carousel-item">
                    <img class="d-block w-100" src="<?php echo base_url();?>assets/img/coverberanda1.png" data-color="violet" alt="Third Image">
                  </div>
                  <div class="carousel-item">
                    <img class="d-block w-100" src="<?php echo base_url();?>assets/img/intro-bg.png" data-color="violet" alt="Four Image">
                  </div> -->
                </div>
                <!-- Controls -->
               <!--  <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="sr-only">Previous</span>
              </a>
                <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="sr-only">Next</span>
              </a> -->
              </div>

   <!--            </br> -->
              <!-- End Intro Section -->

              <section id="about" class="section-bg">
                <div class="container" data-aos="fade-up">

                  <header class="section-header">
                    <h5>SEJARAH PERUSAHAAN</h5>
                  </header>

                  <div class="row about-container">

                    <div class="row about-extra">
                      <div class="col-lg-5 order-1 order-lg-2" data-aos="fade-left">
                        <?php
                        foreach ($sp1 as $data) {?>  
                          <img src="http:\\127.0.0.1\adm\upload\imgkonten\sejarahperusahaan\<?php echo $data->sp_gambar?>" class="img-fluid" alt=""
                          style ="width: 100%; height: 100%;">
                        </div>
                      <?php }
                      ?>
                      <div class="col-lg-6 pt-4 pt-lg-0 order-2 order-lg-1" data-aos="fade-right">
                        <br>
                        <h4><?php
                        foreach ($sp1 as $data) { ?>
                          <?php echo $data->sp_judul; ?>
                        <?php }
                        ?>
                      </h4>
                      <?php
                      foreach ($sp1 as $data) { ?>
                       <p><?php echo $data->sp_isi; ?></p>
                     <?php }
                     ?> 
                   </h4>    
                 </div>
               </div>

               <div class="row about-extra">
                <div class="col-lg-5" data-aos="fade-right">
                  <?php
                  foreach ($sp2 as $data) {?>  
                    <img src="http:\\127.0.0.1\adm\upload\imgkonten\sejarahperusahaan\<?php echo $data->sp_gambar?>" class="img-fluid" alt=""
                    style ="width: 100%; height: 100%;">
                  <?php }
                  ?>
                </div>
                <div class="col-lg-6 pt-5 pt-lg-0" data-aos="fade-left">
                  <br>
                  <h4><?php
                  foreach ($sp2 as $data) { ?>
                    <?php echo $data->sp_judul; ?>
                  <?php }
                  ?>  
                </h4>
                <?php
                foreach ($sp2 as $data) { ?>
                  <p><?php echo $data->sp_isi; ?></p>
                <?php }
                ?>
              </div>
            </div>

            <div class="row about-extra">
              <div class="col-lg-5 order-1 order-lg-2" data-aos="fade-left">
                <?php
                foreach ($sp3 as $data) {?>  
                  <img src="http:\\127.0.0.1\adm\upload\imgkonten\sejarahperusahaan\<?php echo $data->sp_gambar?>" class="img-fluid" alt=""
                  style ="width: 100%; height: 100%;">
                </div>
              <?php }
              ?>
              <div class="col-lg-6 pt-4 pt-lg-0 order-2 order-lg-1" data-aos="fade-right">
                <br>
                <br>
                <h4><?php
                foreach ($sp3 as $data) { ?>
                  <?php echo $data->sp_judul; ?>
                <?php }
                ?>
              </h4>
              <?php
              foreach ($sp3 as $data) { ?>
                <p><?php echo $data->sp_isi; ?></p>
              <?php }
              ?> 
            </h4>    
          </div>
        </div>
      </div>
    </section><!-- End About Section -->

    <!-- ======= Services Section ======= -->
    <!-- End Services Section -->

    <!-- ======= Why Us Section ======= -->
    <section id="why-us">
      <div class="container" data-aos="fade-up">
        <header class="section-header choose">
          <center><h4>MENGAPA MEMILIH KAMI?</h4></center>
        </header>
        <br>

        <div class="row row-eq-height justify-content-center">

          <div class="col-lg-4 mb-4">
            <div class="card" data-aos="zoom-in" data-aos-delay="100">
              <div class="card-body">
                <h4 class="card-title">TVIP - ASA</h4>
                <p class="card-text">Adalah perusahaan yang bergerak di bidang distributor air minum dalam kemasan (AQUA dan VIT) yang sudah berdiri selama 17 tahun.</p>
              </div>
            </div>
          </div>

          <div class="col-lg-4 mb-4">
            <div class="card" data-aos="zoom-in" data-aos-delay="200">
              <div class="card-body">
                <h4 class="card-title">AREA DISTRIBUSI</h4>
                <p class="card-text">TVIP dan ASA mempunyai 15 Depo yang terbagi di area Jakarta, Tangerang dan Banten.</p>
              </div>
            </div>
          </div>

          <div class="col-lg-4 mb-4">
            <div class="card" data-aos="zoom-in" data-aos-delay="300">
              <div class="card-body">
                <h4 class="card-title">PRODUK</h4>
                <p class="card-text">Produk yang kami distribusikan antara lain AQUA, VIT, MIZONE dan VIT LEVITE. </p>
              </div>
            </div>
          </div>

        </div>

        <div class="row counters" data-aos="fade-up" data-aos-delay="100">

          <div class="col-lg-4 col-6 text-center">
            <span data-toggle="counter-up">17</span>
            <p>TAHUN BERDIRI</p>
          </div>

          <div class="col-lg-4 col-6 text-center">
            <span data-toggle="counter-up">15</span>
            <p>AREA DISTRIBUSI</p>
          </div>

          <div class="col-lg-4 col-6 text-center">
            <span data-toggle="counter-up">5.000</span>
            <p>JUMLAH KARYAWAN</p>
          </div>

        </div>

      </div>
    </section><!-- End Why Us Section -->

    <!-- ======= Clients Section ======= -->
      <!-- <section id="clients" class="section-bg">

        <div class="container" data-aos="fade-up">

          <div class="section-header">
            <h3>Our CLients</h3>
            <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque dere santome nida.</p>
          </div>

          <div class="row no-gutters clients-wrap clearfix" data-aos="zoom-in" data-aos-delay="100">

            <div class="col-lg-3 col-md-4 col-xs-6">
              <div class="client-logo">
                <img src="<?php echo base_url();?>assets/img/clients/client-1.png" class="img-fluid" alt="">
              </div>
            </div>

            <div class="col-lg-3 col-md-4 col-xs-6">
              <div class="client-logo">
                <img src="<?php echo base_url();?>assets/img/clients/client-2.png" class="img-fluid" alt="">
              </div>
            </div>

            <div class="col-lg-3 col-md-4 col-xs-6">
              <div class="client-logo">
                <img src="<?php echo base_url();?>assets/img/clients/client-3.png" class="img-fluid" alt="">
              </div>
            </div>

            <div class="col-lg-3 col-md-4 col-xs-6">
              <div class="client-logo">
                <img src="<?php echo base_url();?>assets/img/clients/client-4.png" class="img-fluid" alt="">
              </div>
            </div>

            <div class="col-lg-3 col-md-4 col-xs-6">
              <div class="client-logo">
                <img src="<?php echo base_url();?>assets/img/clients/client-5.png" class="img-fluid" alt="">
              </div>
            </div>

            <div class="col-lg-3 col-md-4 col-xs-6">
              <div class="client-logo">
                <img src="<?php echo base_url();?>assets/img/clients/client-6.png" class="img-fluid" alt="">
              </div>
            </div>

            <div class="col-lg-3 col-md-4 col-xs-6">
              <div class="client-logo">
                <img src="<?php echo base_url();?>assets/img/clients/client-7.png" class="img-fluid" alt="">
              </div>
            </div>

            <div class="col-lg-3 col-md-4 col-xs-6">
              <div class="client-logo">
                <img src="<?php echo base_url();?>assets/img/clients/client-8.png" class="img-fluid" alt="">
              </div>
            </div>

          </div>

        </div>

      </section> -->

   <!--  </main> --><!-- End #main -->
    <!-- ======= Footer ======= -->
    <?php include("v_footer.php");?>
    <!-- End Footer -->

    <a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>

    <!-- Vendor JS Files -->
    <script src="<?php echo base_url();?>assets/vendor/jquery/jquery.min.js"></script>
    <script src="<?php echo base_url();?>assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo base_url();?>assets/vendor/jquery.easing/jquery.easing.min.js"></script>
    <script src="<?php echo base_url();?>assets/vendor/php-email-form/validate.js"></script>
    <script src="<?php echo base_url();?>assets/vendor/counterup/counterup.min.js"></script>
    <script src="<?php echo base_url();?>assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
    <script src="<?php echo base_url();?>assets/vendor/owl.carousel/owl.carousel.min.js"></script>
    <script src="<?php echo base_url();?>assets/vendor/waypoints/jquery.waypoints.min.js"></script>
    <script src="<?php echo base_url();?>assets/vendor/venobox/venobox.min.js"></script>
    <script src="<?php echo base_url();?>assets/vendor/aos/aos.js"></script>

    <!-- Template Main JS File -->
    <script src="<?php echo base_url();?>assets/js/main.js"></script>
    <script>
      $('.carousel').carousel({
    interval: 6000,
    pause: "false"
    });
    </script>

  </body>

  </html>