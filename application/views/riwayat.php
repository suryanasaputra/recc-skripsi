
          
           <div class="container">
            <div class="row mb-5" style="margin-top:200px;">
           <h1>History Lamaran</h1>
                      <div class="col-sm-12">
                        <div class="card-box table-responsive">

                        <table id="table-siswa" class="table table-striped table-bordered ">

                            <thead>
                              <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Posisi</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                              </tr>
                            </thead>

                            <tbody>
                              <?php 
                              
                              $no = 1;
                              foreach($data as $u){ 
                                ?>
                                <tr>
                                  <td><?= $no++; ?></td>
                                  <td><?=$u->tanggal_pelamar; ?></td>
                                 <td><?php

                                   $jabatan = $u->posisi;
                                  // echo $jabatan ;
                                  // die;
                                  $curl = curl_init();
                                  curl_setopt($curl, CURLOPT_URL,"http://hrd.tvip.co.id/rest_server/master/jabatan/index?no_jabatan_karyawan=$jabatan");
                                  curl_setopt($curl, CURLOPT_RETURNTRANSFER,1);
                                  $result = curl_exec($curl);
                                  curl_close($curl);

                                  $result = json_decode($result, true);


                                 echo $result["data"][0]["jabatan_karyawan"];

                                ?></td>
                                  <td><?php if ($u->status == 2) {?>
                                    <b><p class="text-primary">Menunggu</p></b>
                                  <?php }elseif($u->status == 3){?>
                                    <b><p class="text-success">TERIMA</p></b>
                                  <?php }elseif($u->status == 1){?>

                                    <b><p class="text-danger">TOLAK</p></b>
                                  <?php }?>
                                  </td>
                                  <td><?= $u->keterangan ?></td>
                                </tr>
                                  <?php } ?>
                                </tbody>
                              </table>
                            </div>
                          </div>
                        </div>


                                </div>
                                <?php include("v_footer.php");?>
 <!-- End Footer -->

 <a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>

<script>

$(document).ready(function () {
    $('#table-siswa').DataTable();
} );


</script>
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