<!-- #header -->

<style>
      .loader {
  width: 100%;
  height: 100%;
  position: fixed;
  top: 0;
  background: rgba(0,0,0, 0.5);
  z-index: 9999;
  color:#FFF;
  display:none;
}

.loader-body {
  width:100%;
  text-align:center;
  margin-top:15%;
}


</style>




    <main id="main">



<!-- ===============[ Loader ]=============== -->
<div class="loader" id="loader">
    <div class="loader-body">
      <div class="col-md-12">
        <img src="<?=base_url('assets/img/caripekerjaan/load.gif')?>" alt="MOHON MENUNGGU..." title="MOHON MENUNGGU..." height="100px" width="100px"/>
      </div>
      <div class="col-md-12 mt-2">
        <button class="btn btn-primary" type="button" disabled>
          <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
          LOADING...
        </button>
      </div>
    </div>
  </div>



      <!-- ======= Breadcrumbs Section ======= -->
      <section class="breadcrumbs">
        <div class="container">
          <div class="d-flex justify-content-between align-items-center">
            <h2>Detail Lowongan Pekerjaan</h2>
          
            <ol>
              <li><a href="<?php echo base_url('c_id/index');?>">Beranda</a></li>
              <li><a href="<?php echo base_url('c_id/caripekerjaan');?>">Cari Pekerjaan</a></li>
              <li>Detail Lowongan Pekerjaan</li>
            </ol>
          </div>
        </div>
      </section><!-- Breadcrumbs Section -->

      <section class="portfolio-details">
        <div class="container">
          <div class="portfolio-details-container">
            <div class="owl-carousel portfolio-details-carousel">
              <?php
              
            $user =$user->id ;
              foreach ($detailcaripekerjaan as $data) {

               $posisi = $data['cp_jabatan']

               ?>
               <center><img src="http:\\127.0.0.1\adm\upload\imgkonten\caripekerjaan\<?php echo $data['cp_gambar']?>" class="img-fluid" alt="" style ="width: 50%; height: 50%;"></center>
           </div>
         </div>
         <div class="col-md-4-1 text-md-center">
         </br>
          <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                    Apply
              </button>       

           <?php
         }
         ?>
       </div>
       <div class="portfolio-description">
       </div>
     </div>
   </section>

   <!-- End Portfolio Details Section -->

 </main><!-- End #main -->

 <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">

      <?php if ($status_user->status == 1){?>
        Apakah anda yakin ingin melamar pekerjaan ini?
        <br>
        <br>
        <form action="<?= base_url();?>c_kandidat/apply" method="post">
            <input type="hidden" value="<?= $posisi;?>" name="jabatan">
            <input type="hidden" value="<?= $user;?>" name="id_user">
          <button type="submit" class="btn btn-primary">Apply</button>
        </form>


         <?php
         }elseif($status_user->status == 2)
         {
           ?>
           Anda sudah pernah melamar pekerjaan sebelumnya, silahkan lihat status lamaran anda <a href="<?= base_url();?>c_kandidat/riwayat"> disini </a>
        <?php }elseif($status_user->status == 3){ ?>
           Anda sudah pernah melamar pekerjaan sebelumnya, silahkan lihat status lamaran anda <a href="<?= base_url();?>c_kandidat/riwayat"> disini </a>
        <?php }elseif($status_user->status == null ){?>
           Apakah anda yakin ingin melamar pekerjaan ini?
           <br>
           <br>
           <form action="<?= base_url();?>c_kandidat/apply" method="post">
               <input type="hidden" value="<?= $posisi;?>" name="jabatan">
               <input type="hidden" value="<?= $user;?>" name="id_user">
             <button type="submit" class="btn btn-primary " id="kirim">Apply</button>
           </form>
        <?php } ?>

           </div>
           





     
      <div class="modal-footer">
      </div>
    </div>
  </div>
</div>











 <!-- ======= Footer ======= -->
 <?php include("v_footer.php");?>
 <!-- End Footer -->

 <a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>
<script src="https://code.jquery.com/jquery-3.6.0.slim.js" integrity="sha256-HwWONEZrpuoh951cQD1ov2HUK5zA5DwJ1DNUXaM6FsY=" crossorigin="anonymous"></script>
 <!-- Vendor JS Files -->
 <script src="<?php echo base_url();?>assets/vendor/jquery/jquery.min.js"></script>
 <script src="<?php echo base_url();?>assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
 <script src="<?php echo base_url();?>assets/vendor/jquery.easing/jquery.easing.min.js"></script>
 <script src="<?php echo base_url();?>assets/vendor/php-email-form/validate.js"></script>
 <script src="<?php echo base_url();?>assets/vendor/counterup/counterup.min.js"></script>
 <script src="<?php echo base_url();?>assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
 <script src="<?php echo base_url();?>assets/vendor/owl.carousel/owl.carousel.min.js"></script>
 <script src="<?php echo base_url();?>ssets/vendor/waypoints/jquery.waypoints.min.js"></script>
 <script src="<?php echo base_url();?>assets/vendor/venobox/venobox.min.js"></script>
 <script src="<?php echo base_url();?>assets/vendor/aos/aos.js"></script>

 <!-- Template Main JS File -->
 <script src="<?php echo base_url();?>assets/js/main.js"></script>
<script type="text/javascript">

 $(document).ready(function(){
  $('#loader').hide(); 

 $('#kirim').click(function(){
 $('#loader').show();

  });

});


</script>
</body>

</html>