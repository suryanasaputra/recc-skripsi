


                <!-- ======= Header ======= -->
      

               <!--  <main id="main"> -->

                 <!-- <section id="intro-caripekerjaan" class="clearfix">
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
                         <img class="d-block w-100" style="margin-top: 60px;" src="<?php echo base_url();?>assets/img/caripekerjaan/cover1.png" data-color="lightblue" alt="First Image">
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

                    <?php




                    ?>
                    <!-- <br> -->
                    <!-- End Intro Section -->
                  
                   <section id="about" class="section-bg">
                    <div class="container" data-aos="fade-up">
                     <header class="section-header">
                      <h5>LOWONGAN PEKERJAAN</h5>
                    </header>
                    <?php echo $this->session->flashdata('massage');?>

                    <div class="container">
                      <div class="row align-items-center justify-content-center">
                        <div class="col-md-12">
                          <form action="<?php echo base_url('c_id/search');?>" method='post' class="search-jobs-form">
                            <div class="row mb-3">
                              <div class="col-12 col-sm-6 col-md-6 col-lg-9 mb-4 mb-lg-0 row">
                            <select id="keyword_department" style="border-radius: 8px;" class="form-control" name="keyword_department">
                              <option value="">Cari Pekerjaan</option>
                              <?php 
                                   $curl = curl_init();
                                  curl_setopt($curl, CURLOPT_URL,"http://hrd.tvip.co.id/rest_server/master/departement/index");
                                  curl_setopt($curl, CURLOPT_RETURNTRANSFER,1);
                                  $result = curl_exec($curl);
                                  curl_close($curl);

                                  $result = json_decode($result, true);

                                    $jumlah = count($result["data"]);

                                    for ($i = 0; $i < $jumlah; $i++){

                              ?>

                              <option value="<?= $result['data'][$i]['departement_id'];?>"><?= $result['data'][$i]['nama_departement'];?></option>
                          <?php }?>
                            </select> 
                            &emsp;
                         <!--    <input type="text" class="form-control" style="border-radius: 8px; width: 49%;" name="keyword_jabatan" placeholder="Cari Pekerjaan..."> -->
                              </div>
                              <div class="col-12 col-sm-6 col-md-6 col-lg-3 mb-4 mb-lg-4">
                                <button type="submit" class="btn btn-primary btn-lg btn-block text-white btn-search" value="search">
                                  <i class="fa fa-search"></i><span>&nbsp;&nbsp;Cari Pekerjaan</span></button>
                                </div>
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                      <div class="mb-5">
                        <div class="container">
                          <div class="row mb-5 justify-content-center">
                            <div class="col-md-7 text-center">
                              <h2 class="section-title mb-3">Tersedia <?php echo $total; ?> Lowongan Pekerjaan</h2>
                            </div>
                          </div>
                          <?php
                          foreach ($caripekerjaan as $data) {
                           ?>
                           <div class="row align-items-start job-item border-bottom pb-3 mb-3 pt-3">
                            <div class="col-md-2">
                             <a href="<?php echo base_url('c_id/detailcaripekerjaan/'.$data['cp_id']) ?>"><img src="http:\\127.0.0.1\adm\upload\imgkonten\caripekerjaan\<?php echo $data['cp_gambar']?>" alt="Image" class="img-fluid"></a>
                           </div>
                           <div class="col-md-4">
                            <?php 

                                  $dept = $data['cp_kategori_department'];
                                  $curl = curl_init();
                                  curl_setopt($curl, CURLOPT_URL,"http://hrd.tvip.co.id/rest_server/master/departement/index?departement_id=$dept");
                                  curl_setopt($curl, CURLOPT_RETURNTRANSFER,1);
                                  $result = curl_exec($curl);
                                  curl_close($curl);

                                  $departement = json_decode($result, true);
                                  // echo $dept;
                                  // var_dump($departement);
                                  // die;

                            ?>
                            <span class="badge badge-primary px-2 py-1 mb-3"><?php echo $departement["data"][0]["nama_departement"];?></span>

                            <?php  

                                 $jabatan = $data['cp_jabatan'];
                                  $curl = curl_init();
                                  curl_setopt($curl, CURLOPT_URL,"http://hrd.tvip.co.id/rest_server/master/jabatan/index?no_jabatan_karyawan=$jabatan");
                                  curl_setopt($curl, CURLOPT_RETURNTRANSFER,1);
                                  $result = curl_exec($curl);
                                  curl_close($curl);

                                  $result = json_decode($result, true);

                            ?>
                            <h2 style="font-size: 25px;"><a href="<?php echo base_url('c_id/detailcaripekerjaan/'.$data['cp_id']) ?>"><?php echo $result["data"][0]["jabatan_karyawan"];?></a></h2>
                            <p class="meta">Di Posting Pada : <?php echo date('d/m/yy', strtotime ($data['cp_tanggal']))?> <?php echo date('H:i:s', strtotime ($data['cp_tanggal']))?></p>
                          </div>
                          <div class="col-md-5 text-left">
                            <h3 style="font-size: 18px;">Daerah Ibu Kota Jakarta</h3>
                            <a href="#"><span class="meta"><i class="fa fa-map-marker"></i> &nbsp;Jl. Kedoya Raya No. 1, RT. 2 / RW. 3, Kel. Kedoya Selatan, Kec. Kb. Jeruk, Kota Jakarta Barat, Daerah Khusus Ibukota Jakarta 11520.</span></a>
                          </div>
                        </div>
                        <?php
                      }
                      ?>
                      <div class="row pagination"><?php echo $pagination; ?></div>
                    </section>

                    <!-- ====== End Section ===== -->


                  <!-- </main> --><!-- End #main -->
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