          <!DOCTYPE html>
          <html lang="en">

          <head>
            <meta charset="utf-8">
            <meta content="width=device-width, initial-scale=1.0" name="viewport">

            <title>TVIP | Visi, Misi & Sikap</title>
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
                  <!--  <h1 style="font-family: Montserrat, sans-serif; margin-left: 80px; margin-bottom: -40px; font-size: 20px;">Tirta Varia Intipratama</h1> -->
                  <a href="<?php echo base_url('c_id/index');?>"><img src="<?php echo base_url();?>assets/img/tviplengkap.png" alt="" class="img-fluid"></a>
                </div>

                <?php include("v_navbar.php");?>
                <!-- .main-nav -->

              </div>
            </header><!-- #header -->

           <!--  <main id="main"> -->

             <!-- <section id="intro-visimisi" class="clearfix">
              <div class="container" data-aos="fade-up">
              </section>
            </br> -->
            <!-- End Intro Section -->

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
                 <img class="d-block w-100" style="margin-top: 60px;" src="<?php echo base_url();?>assets/img/visimisi/cover1.png" data-color="lightblue" alt="First Image">
                </div>
               <!--  <div class="carousel-item">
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
              <!-- <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
            </a>
              <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
            </a> -->
            </div>

            <!-- <br> -->
            <!-- End Intro Section -->
            
            <!-- ======= About Section ======= -->
            <section id="clients" class="section-bg">
              <div class="container" data-aos="fade-up">

                <?php
                foreach ($visimisi as $data) {
                  ?>
                  <header class="section-header-visimisi">
                    <h5><?php echo $data['vm_judul']?></h5>
                    <p style="font-size: 20px;"><?php echo $data['vm_isi']?></p>
                  </header>

                  <header class="section-header">

                    <?php
                  }
                  ?>

                </header>

              </section>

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

          </body>

          </html>