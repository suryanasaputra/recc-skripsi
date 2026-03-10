    <!DOCTYPE html>
              <html lang="en">

              <head>
                <meta charset="utf-8">
                <meta content="width=device-width, initial-scale=1.0" name="viewport">

                <title>TVIP | verifkasi</title>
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

              <body class="bg-primary">

              <div class="container">

<div class="card o-hidden border-0 shadow-lg my-5 col-lg-7 mx-auto">
    <div class="card-body p-0">
        <!-- Nested Row within Card Body -->
        <div class="row">
            <div class="col-lg">
                <div class="p-5">
                    <div class="text-center">
                        <h1 class="h4 text-gray-900 mb-4"></h1>
                    </div>
                    <form class="user" method="post" action="<?= base_url('c_id/verify'); ?>">
                        <div class="form-group">
                            <input type="hidden" name="email" value="<?= $data;?>">
                            <input type="text" required class="form-control form-control-user" id="name" name="token" placeholder="Masukan token 4 Digit">
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-user btn-block">
                            Kirim
                        </button>
                    </form>
                    <hr>
            
                    <div class="text-center">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</div> 
                 
                 
                 
                 
                 
                 
                 
                 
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