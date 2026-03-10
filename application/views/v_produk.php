 <!DOCTYPE html>
 <html lang="en">

 <head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>TVIP | Produk</title>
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
            </header><!-- #header --><!-- #header -->

            <main id="main">

              <!-- ======= Portfolio Section ======= -->
              <section id="portfolio" class="clearfix">
                <div class="container" data-aos="fade-up">

                  <header class="section-header">
                    <br>
                    <br>
                    <br>
                    <h5>PRODUK</h5>
                    <br>
                  </header>

                  <div class="row portfolio-container" data-aos="fade-up" data-aos-delay="200">

                    <div class="col-lg-6 col-md-6 portfolio-item filter-app">
                      <div class="portfolio-wrap">
                        <?php
                        foreach ($pd1 as $data) {?>   
                          <img src="http:\\127.0.0.1\adm\upload\imgkonten\produk\<?php echo $data->pd_gambar?>" class="img-fluid" alt="" 
                          style ="width: 100%; height: 100%;">
                        <?php }
                        ?>
                        <div class="portfolio-info">
                          <div>
                            <?php
                            foreach ($pd1 as $data) {?>   
                              <a href="http:\\127.0.0.1\adm\upload\imgkonten\produk\<?php echo $data->pd_gambar?>" class="venobox link-preview" 
                                data-gall="portfolioGallery" title="AQUA"><i class="ion ion-eye"></i></a>
                              <?php }
                              ?>
                              <a href="<?php echo base_url('c_id/detailproduk1');?>" class="link-details" title="More Details"><i class="ion ion-android-open"></i></a>
                            </div>
                          </div>
                        </div>
                      </div>

                      <div class="col-lg-6 col-md-6 portfolio-item filter-web">
                        <div class="portfolio-wrap">
                          <?php
                          foreach ($pd2 as $data) {?>  
                            <img src="http:\\127.0.0.1\adm\upload\imgkonten\produk\<?php echo $data->pd_gambar?>" class="img-fluid" alt="" 
                            style ="width: 100%; height: 100%;">
                          <?php }
                          ?>
                          <div class="portfolio-info">
                            <div>
                              <?php
                              foreach ($pd2 as $data) {?>  
                                <a href="http:\\127.0.0.1\adm\upload\imgkonten\produk\<?php echo $data->pd_gambar?>" class="venobox link-preview" 
                                  data-gall="portfolioGallery" title="VIT"><i class="ion ion-eye"></i></a>
                                <?php }
                                ?>
                                <a href="<?php echo base_url('c_id/detailproduk2');?>" class="link-details" title="More Details"><i class="ion ion-android-open"></i></a>
                              </div>
                            </div>
                          </div>
                        </div>

                        <div class="col-lg-6 col-md-6 portfolio-item filter-app">
                          <div class="portfolio-wrap">
                            <?php
                            foreach ($pd3 as $data) {?>  
                              <img src="http:\\127.0.0.1\adm\upload\imgkonten\produk\<?php echo $data->pd_gambar?>" class="img-fluid" alt="" 
                              style ="width: 100%; height: 100%;">
                            <?php }
                            ?>
                            <div class="portfolio-info">
                              <div>
                                <?php
                                foreach ($pd3 as $data) {?>  
                                  <a href="http:\\127.0.0.1\adm\upload\imgkonten\produk\<?php echo $data->pd_gambar?>" class="venobox link-preview" 
                                    data-gall="portfolioGallery" title="MIZONE"><i class="ion ion-eye"></i></a>
                                  <?php }
                                  ?>
                                  <a href="<?php echo base_url('c_id/detailproduk3');?>" class="link-details" title="More Details"><i class="ion ion-android-open"></i></a>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6 portfolio-item filter-card">
                            <div class="portfolio-wrap">
                              <?php
                              foreach ($pd4 as $data) {?>  
                                <img src="http:\\127.0.0.1\adm\upload\imgkonten\produk\<?php echo $data->pd_gambar?>" class="img-fluid" alt="" 
                                style ="width: 100%; height: 100%;">
                              <?php }
                              ?>
                              <div class="portfolio-info">
                                <div>
                                  <?php
                                  foreach ($pd4 as $data) {?>
                                   <a href="http:\\127.0.0.1\adm\upload\imgkonten\produk\<?php echo $data->pd_gambar?>" class="venobox link-preview" 
                                    data-gall="portfolioGallery" title="LEVITE"><i class="ion ion-eye"></i></a>
                                  <?php }
                                  ?>
                                  <a href="<?php echo base_url('c_id/detailproduk4');?>" class="link-details" title="More Details"><i class="ion ion-android-open"></i></a>
                                </div>
                              </div>
                            </div>
                          </div>
                        </section>
                        
                      </main><!-- End #main -->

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