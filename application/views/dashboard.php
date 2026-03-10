<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <!-- Meta, title, CSS, favicons, etc. -->
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>TVIP | Dashboard</title>

  <link href="<?php echo base_url(); ?>assets/template/assets/images/logotvip.png" rel="icon">
  <link href="<?php echo base_url(); ?>assets/template/assets/images/logotvip.png" rel="apple-touch-icon">

  <!-- Bootstrap -->
  <link href="<?php echo base_url(); ?>assets/template/assets/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="<?php echo base_url(); ?>assets/template/assets/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
  <!-- NProgress -->
  <link href="<?php echo base_url(); ?>assets/template/assets/vendors/nprogress/nprogress.css" rel="stylesheet">
  <!-- iCheck -->
  <link href="<?php echo base_url(); ?>assets/template/assets/vendors/iCheck/skins/flat/green.css" rel="stylesheet">
  <!-- bootstrap-wysiwyg -->
  <link href="<?php echo base_url(); ?>assets/template/assets/vendors/google-code-prettify/bin/prettify.min.css" rel="stylesheet">
  <!-- Select2 -->
  <link href="<?php echo base_url(); ?>assets/template/assets/vendors/select2/dist/css/select2.min.css" rel="stylesheet">
  <!-- Switchery -->
  <link href="<?php echo base_url(); ?>assets/template/assets/vendors/switchery/dist/switchery.min.css" rel="stylesheet">
  <!-- starrr -->
  <link href="<?php echo base_url(); ?>assets/template/assets/vendors/starrr/dist/starrr.css" rel="stylesheet">
  <!-- bootstrap-daterangepicker -->
  <link href="<?php echo base_url(); ?>assetstemplate/assets/vendors/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">

  <!-- Custom Theme Style -->
  <link href="<?php echo base_url(); ?>assets/template/assets/build/css/custom.min.css" rel="stylesheet">

</head>
<style>
  /* ============================
     GLOBAL BACKGROUND
  ============================= */
  body,
  .nav-md .container.body .right_col {
    background: #e9fff0 !important;
    /* Soft Green */
  }

  /* ============================
     SIDEBAR BACKGROUND
  ============================= */
  .left_col {
    background: #1f5e3b !important;
    /* Dark Green */
  }

  .nav_title {
    background: #1f5e3b !important;
  }

  /* ============================
     SIDEBAR MENU
  ============================= */
  .side-menu li a {
    color: #dffceb !important;
  }

  .side-menu li a:hover,
  .side-menu li.active>a {
    background: #2fa568 !important;
    color: #ffffff !important;
  }

  .child_menu li a {
    color: #c8f5d3 !important;
    padding-left: 35px !important;
  }

  .child_menu li a:hover {
    background: #2fa568 !important;
    color: #fff !important;
  }

  /* ICON COLOR */
  .side-menu i {
    color: #c8f5d3 !important;
  }

  /* ============================
     TOP NAVIGATION
  ============================= */
  .top_nav {
    background: #ffffff !important;
    border-bottom: 2px solid #c8f5d3 !important;
  }

  .nav_menu {
    background: #ffffff !important;
  }

  .nav.toggle a i {
    color: #2fa568 !important;
  }

  /* ============================
     FOOTER
  ============================= */
  footer {
    background: #e9fff0 !important;
    border-top: 1px solid #c8f5d3 !important;
    color: #1f5e3b !important;
  }

  /* ============================
     HEADINGS
  ============================= */
  h1,
  h2,
  h3,
  h4,
  h5 {
    color: #1f5e3b !important;
  }

  /* ============================
     BUTTONS
  ============================= */
  .btn-success,
  .btn-primary {
    background: #2fa568 !important;
    border-color: #2fa568 !important;
  }

  .btn-success:hover,
  .btn-primary:hover {
    background: #1f8d54 !important;
    border-color: #1f8d54 !important;
  }

  /* ============================
     PANEL / CARD / X-PANEL
  ============================= */
  .x_panel {
    border: 1px solid #c8f5d3 !important;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    background: #ffffff !important;
  }

  .x_title {
    border-bottom: 2px solid #2fa568 !important;
  }
</style>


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

          <?php include("v_sidebar.php"); ?>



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
            <a data-toggle="tooltip" data-placement="top" title="Logout" href="<?php echo base_url('c_kandidat/logout'); ?>">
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
                    <a class="dropdown-item" href="<?php echo base_url('c_login/aksi_login'); ?>"><i class="fa fa-sign-out pull-right"></i> Log Out</a>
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
                <h4 style="text-transform: capitalize;">Selamat Datang, <?php echo $this->session->userdata('username') ?> </h4>
                <h5> <?php echo date('l, d F Y'); ?> &nbsp;/&nbsp; <span id="jamServer"><?php date_default_timezone_set('Asia/Jakarta');
                                                                                        echo date('H:i:s'); ?></span></h5>
                <hr style="width: 220%;">
              </div>
              <div class="clearfix">


              </div>
            </div>

            <!-- footer content -->

            <footer>
              <div class="pull-right">
                &copy;Copyright 2020 ICT Department - TVIP. All Rights Reserved. <?php echo $this->session->userdata('is_logged_in'); ?>
              </div>
              <div class="clearfix"></div>
            </footer>


            <!-- /footer content -->

            <!-- jQuery -->
            <script src="<?php echo base_url(); ?>assets/template/assets/vendors/jquery/dist/jquery.min.js"></script>
            <!-- Bootstrap -->
            <script src="<?php echo base_url(); ?>assets/template/assets/vendors/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
            <!-- FastClick -->
            <script src="<?php echo base_url(); ?>assets/template/assets/vendors/fastclick/lib/fastclick.js"></script>
            <!-- NProgress -->
            <script src="<?php echo base_url(); ?>assets/template/assets/vendors/nprogress/nprogress.js"></script>
            <!-- iCheck -->
            <script src="<?php echo base_url(); ?>assets/template/assets/vendors/iCheck/icheck.min.js"></script>
            <!-- Datatables -->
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

            <!-- Custom Theme Scripts -->
            <script src="<?php echo base_url(); ?>assets/template/assets/build/js/custom.min.js"></script>




</body>

</html>