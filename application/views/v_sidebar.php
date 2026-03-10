<script src="https://code.jquery.com/jquery-3.6.0.slim.js" integrity="sha256-HwWONEZrpuoh951cQD1ov2HUK5zA5DwJ1DNUXaM6FsY=" crossorigin="anonymous"></script>


<div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
  <div class="menu_section">
    <h3>TIRTA VARIA INTIPRATAMA</h3>
    <br>
    <ul class="nav side-menu">
      <li><a href="<?php echo base_url('c_dashboard/index'); ?>"><i class="fa fa-tachometer"></i> Dashboard </a>
      </li>
      <li><a><i class="fa fa-briefcase"></i> Karir <span class="fa fa-chevron-down"></span></a>
        <ul class="nav child_menu">
          <!-- <li><a href="<?php echo base_url('c_karir/datakarir'); ?>">Karir</a></li> -->
          <li><a href="<?php echo base_url('c_caripekerjaan/datacaripekerjaan'); ?>">Cari Pekerjaan</a></li>
        </ul>
      </li>
      <li><a><i class="fa fa-user"></i> Kandidat <span class="fa fa-chevron-down"></span></a>
        <ul class="nav child_menu">
          <li><a id="hasil_int" href="<?php echo base_url('c_interview/createacount'); ?>"> Buat Akun </a></li>
          <li><a id="hasil_int" href="<?php echo base_url('c_interview/createacount'); ?>"> List acount </a></li>
          <li><a id="hasil_int" href="<?php echo base_url('c_interview/createacountpsikotest'); ?>"> Buat Akun Psikotest</a></li>
          <li><a id="cv" href="<?php echo base_url('c_kandidat/timeline'); ?>">Timeline</a></li>
          <li><a id="cv" href="<?php echo base_url('c_kandidat/test_cv'); ?>">Screening cv</a></li>
          <li><a id="login" href="<?php echo base_url('c_psikotes/dataloginpsikotes'); ?>">Login Psikotes</a></li>
          <li><a id="hasil_ps" href="<?php echo base_url('c_psikotes/datahasilpsikotes'); ?>">Hasil Psikotes</a></li>
          <li><a id="jadwal" href="<?php echo base_url('c_interview/jadwalinterview'); ?>">Jadwal Interview</a></li>
          <li><a id="hasil_int" href="<?php echo base_url('c_interview/hasilInterview'); ?>"> Hasil interview </a></li>

          <!-- <li><a href="<?php echo base_url('c_interview/hasilInterview'); ?>"> Hasil interview </a></li> -->
          <li><a id="draf" href="<?php echo base_url('c_interview/history'); ?>">Draf PKWT</a></li>
          <li><a id="draf" href="<?php echo base_url('c_interview/penilaian'); ?>">Penilaian Karyawan</a></li>
          <li><a id="draf" href="<?php echo base_url('c_interview/listpenilaian'); ?>">List Penilaian Karyawan</a></li>
        </ul>
      </li>
      <li><a><i class="fa fa-user"></i>Form Pelaporan Gratifikasi <span class="fa fa-chevron-down"></span></a>
        <ul class="nav child_menu">
          <li><a id="cv" href="<?php echo base_url('c_dashboard/formPelaporan'); ?>">Form Pelaporan</a></li>
          <li><a id="cv" href="<?php echo base_url('c_dashboard/listPelaporan'); ?>">List Pelaporan</a></li>
        </ul>
      </li>
    </ul>
  </div>
</div>




<style>
  .loader {
    width: 100%;
    height: 100%;
    position: fixed;
    top: 0;
    background: rgba(0, 0, 0, 0.5);
    z-index: 9999;
    color: #FFF;
    display: none;
  }

  .loader-body {
    width: 100%;
    text-align: center;
    margin-top: 15%;
  }


  .preloader {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 9999;
    background-color: black;
    opacity: 50%;
  }

  .preloader .loading {
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
    font: 14px arial;
  }
</style>






<div class="loader" id="loader">
  <div class="loader-body">
    <div class="col-md-12">
      <img src="<?= base_url('assets/images/load.gif') ?>" alt="MOHON MENUNGGU..." title="MOHON MENUNGGU..." height="100px" width="100px" />
    </div>
    <div class="col-md-12 mt-2">
      <button class="btn btn-primary" type="button" disabled>
        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
        LOADING...
      </button>
    </div>
  </div>
</div>

<div class="preloader">
  <div class="loading">
    <img src="<?= base_url('assets/images/load.gif') ?>" alt="MOHON MENUNGGU..." title="MOHON MENUNGGU..." height="100px" width="100px">
    <p class="text-light">Harap Tunggu</p>
  </div>
</div>



<script>
  // $("#loader").hide();
  $(document).ready(function() {

    $("#hasil_ps").click(function() {
      $("#loader").show();
      // $("#load").load("<?php echo base_url(); ?>assets/images/load.gif")

    });

    $("#hasil_int").click(function() {
      $("#loader").show();
      // $("#load").load("<?php echo base_url(); ?>assets/images/load.gif")

    });

    $("#cv").click(function() {
      $("#loader").show();
      // $("#load").load("<?php echo base_url(); ?>assets/images/load.gif")

    });


    $("#login").click(function() {
      $("#loader").show();
      // $("#load").load("<?php echo base_url(); ?>assets/images/load.gif")

    });

    $("#draf").click(function() {
      $("#loader").show();
      // $("#load").load("<?php echo base_url(); ?>assets/images/load.gif")

    });


    $("#jadwal").click(function() {
      $("#loader").show();
      // $("#load").load("<?php echo base_url(); ?>assets/images/load.gif")

    });

  })
</script>


<script>
  $(document).ready(function() {
    $(".preloader").fadeOut();
  })
</script>