<?php 

$jumlah = count($data);
// echo $jumlah;
// var_dump($data);
// die;

                                          
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <!-- Meta, title, CSS, favicons, etc. -->
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <title>TVIP | Kandidat</title>

  <link href="<?php echo base_url();?>assets/images/logotvip.png" rel="icon">
  <link href="<?php echo base_url();?>assets/images/logotvip.png" rel="apple-touch-icon">

  <!-- Bootstrap -->
  <link href="<?php echo base_url();?>assets/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="<?php echo base_url();?>assets/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
  <!-- NProgress -->
  <link href="<?php echo base_url();?>assets/vendors/nprogress/nprogress.css" rel="stylesheet">
  <!-- <link href="//cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css" rel="stylesheet" >
  <script src="//cdn.datatables.net/1.10.24/js/jquery.dataTables.min.j"></script> -->
  <!-- iCheck -->
  <link href="<?php echo base_url();?>assets/vendors/iCheck/skins/flat/green.css" rel="stylesheet">
  <!-- bootstrap-wysiwyg -->
  <link href="<?php echo base_url();?>assets/vendors/google-code-prettify/bin/prettify.min.css" rel="stylesheet">
  <!-- Select2 -->
  <link href="<?php echo base_url();?>assets/vendors/select2/dist/css/select2.min.css" rel="stylesheet">
  <!-- Switchery -->
  <link href="<?php echo base_url();?>assets/vendors/switchery/dist/switchery.min.css" rel="stylesheet">
  <!-- starrr -->
  <link href="<?php echo base_url();?>assets/vendors/starrr/dist/starrr.css" rel="stylesheet">
  <!-- bootstrap-daterangepicker -->
  <link href="<?php echo base_url();?>assets/vendors/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">
  <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous"/>
  <!-- Custom Theme Style -->
  <link href="<?php echo base_url();?>assets/build/css/custom.min.css" rel="stylesheet">

</head>


<body class="nav-md">
  <div class="container body">
    <div class="main_container">
      <div class="col-md-3 left_col">
        <div class="left_col scroll-view">
          <div class="navbar nav_title" style="border: 0;">
            <center><a href="<?php echo base_url('c_dashboard/index');?>" class="site_title"> <img src="<?php echo base_url();?>assets/images/tvip.png" style="width: 30%;"> </a></center>
          </div>

          <div class="clearfix"></div>
          <br />

          <!-- sidebar menu -->
          <?php include("v_sidebar.php");?>
        </div>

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
          <a data-toggle="tooltip" data-placement="top" title="Logout" href="<?php echo base_url('c_login/aksi_login');?>">
            <span class="glyphicon glyphicon-off" aria-hidden="true"></span>
          </a>
        </div>
      </div>
        <!--   </div>
        </div> -->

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
                    <a class="dropdown-item"  href="<?php echo base_url('c_login/aksi_login');?>"><i class="fa fa-sign-out pull-right"></i> Log Out</a>
                  </div>
                </li>
              </ul>
            </nav>
          </div>
        </div>
        <!-- /top navigation -->

        <!-- page content -->
        
        <div class="right_col" role="main">
          <div class="">
            <div class="page-title" style="height:auto">
              <div class="title_left">
                <?php echo $this->session->flashdata('massage');?>
                <h3>KANDIDAT</h3>
              </div>
              <div class="clearfix"></div>
            </div>
            <div class="row">
              <div class="col-md-12 col-sm-12 ">
                <div class="x_panel">
                  <div class="x_title">
                  <h2>DAFTAR CALON KANDIDAT</h2>
                  <ul class="nav navbar-right panel_toolbox">
                    <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                    </li>
                  </ul>
                  <div class="clearfix"></div>
                </div>
                <div class="x_content">
                  <div class="row">
                    <div class="col-sm-12">
                        <!-- Button trigger modal -->
<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
  <i class="fas fa-address-card">
    </i>
    FILTER

</button>

<a href="<?= base_url();?>c_kandidat/lamaranDitolak" class="btn btn-danger text-light">
  <i class="fas fa-address-card">
    </i>
    Lamaran ditolak

</a>

<!-- Modal -->
                      <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title" id="exampleModalLabel"><i class="fas fa-address-card">
                          </i></h5>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                            <div class="modal-body">
                              <form method="post" action="<?=base_url();?>c_kandidat/search">
                      <div class="row">

                            <div class="col">
                            <?php 
                            $curl = curl_init();
                            curl_setopt($curl, CURLOPT_URL,"http://hrd.tvip.co.id/rest_server/master/jabatan/index");
                            curl_setopt($curl, CURLOPT_RETURNTRANSFER,1);
                            $result = curl_exec($curl);
                            curl_close($curl);


                            $jabatan = json_decode($result, true);

                          $nilai = count($jabatan["data"]);

                            ?>
                            <label for="">POSISI</label>
                                <select id="cp_jabatan" class="form-control" style="width: 380px;" name="posisi" required>
                                              <option value="">Pilih Nama Jabatan</option>

                                            <?php 
                                                  for ($i =0; $i < $nilai; $i++){
                                              ?>

                                              
                                                <option value="<?= $jabatan['data'][$i]['no_jabatan_karyawan'];?>"> <?= $jabatan['data'][$i]['jabatan_karyawan'];?></option>
                                                  <?php }?>

                                              </select>
                            </div>
                      </div>
                        <div class="row">
                            <div class="col">
                            <label for="">START DATE </label>
                                <input class="form-control form-control-lg mb-3" name="start" type="date">
                            </div>
                            <div class="col">
                                <label for=""> END DATE </label>
                                <input class="form-control form-control-lg  mb-3" name="end" type="date">
                            </div>
                      </div>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Cari</button>
                              </form>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="card-box table-responsive">

                        <table id="datatable" class="table table-striped table-bordered">
                       
                            <thead>
                            <!-- <div id="datatable_filter" class="dataTables_filter">
                            <label>Search:
                            <input type="search" class="form-control input-sm" placeholder="" aria-controls="datatable">
                            </label> -->
                            </div>
                              <tr style="background-color: #2A3F54; color: #fff; text-align: center;">
                                <th rowspan="2">No</th>
                                <th rowspan="2">Pas Foto</th>
                                <th rowspan="2">Posisi</th>
                                <th rowspan="2">Tanggal</th>
                                <th rowspan="2">Nama Lengkap</th>
                                <th rowspan="2">No. KTP</th>
                                <!-- <th rowspan="2">Foto KTP</th>
                                <th rowspan="2">No. KK</th>
                                <th rowspan="2">Foto KK</th>
                                <th rowspan="2">No. NPWP</th>
                                <th rowspan="2">Foto NPWP</th>
                                <th rowspan="2">No. BPJS Ketenagakerjaan</th>
                                <th rowspan="2">Foto BPJS Ketenagakerjaan</th>
                                <th rowspan="2">No. BPJS Kesehatan</th>
                                <th rowspan="2">Foto BPJS Kesehatan</th>
                                <th rowspan="2">No. Ijazah SMA/SMK</th>
                                <th rowspan="2">Foto Ijazah SMA/SMK</th>
                                <th rowspan="2">No. Ijazah Diploma</th>
                                <th rowspan="2">Foto Ijazah Diploma</th>
                                <th rowspan="2">No. Ijazah Strata 1</th>
                                <th rowspan="2">Foto Ijazah Strata 1</th>
                                <th rowspan="2">No. Ijazah Strata 2</th>
                                <th rowspan="2">Foto Ijazah Strata 2</th>
                                <th rowspan="2">No. Ijazah Magister</th>
                                <th rowspan="2">Foto Ijazah Magister</th> -->
                                <th rowspan="2">Resume</th>
                                <th style="text-align: center;" colspan="3">Nilai CV</th>
                                <th style="text-align: center;" rowspan="2"> Grade CV</th>
                                <th style="text-align: center;" rowspan="2">Grade Validasi </th>
                                <th style="text-align: center;" rowspan="2">Cetak Biodata</th>
                                <th rowspan="2">Status Calon Karyawan</th>
                                <th rowspan="2">Detail</th>
                                <th rowspan="2">Daftar Login / Interview</th>
                                <th rowspan="2">Kirim via email</th>
                               <!--  <th rowspan="2">Rekomendasi</th> -->
                              </tr>
                              <tr style="background-color: #2A3F54; color: #fff;">
                                <th>CV</th>
                                <th>Validitas</th>
                                <th>Total  </th>
                              </tr>
                            </thead>

                            <tbody>
                              <?php 
                              $no = 1;
                              foreach($kandidat as $u){ 
                                ?>
                                <tr style="text-align: center;">
                                  <td><?php echo $no++; ?></td>
                                  <td><img src="http:\\assessment.tvip.co.id\id\upload\biodata_pelamar\data_induk\pas_foto\<?php echo $u->di_foto_pas?>" alt="" style="width: 100px; height: 100px;"></td>
                                  <td><?php
                                  
                                  $jabatan = $u->posisi_user;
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
                                  <td><?php echo $u->tanggal_pelamar?></td>
                                  <td><?php echo $u->di_nama_lengkap ?></td>
                                  <td><?php echo $u->di_no_ktp; ?></td>
                                  <td><center><button class="btn"><a href="<?php echo base_url('c_kandidat/downloadktp/'.$u->di_no_ktp) ?>"><i class="fa fa-download"></i></button></center></a></td>
                                  <td style="text-align: center;"><?php echo $u->nilai_cv ?></td>
                                  <td style="text-align: center;"><?php echo $u->nilai_validasi ?></td>
                                  <td style="text-align: center;">
                                    <?php 
                                     if ($u->di_nilai_cv_calon_karyawan == null && $u->di_nilai_validitas_calon_karyawan == null){ ?>
                                    <?php }
                                    else { ?>
                                    <?php echo ($u->nilai_cv + $u->nilai_validasi) / 2 ?>
                                    <?php } ?>
                                  </td>
                                  <td><?= $u->grade_cv ?></td>
                                  <td><?= $u->grade_valid ?>                              
                                    </td>
                                  <td>
                                    <?php 
                                    $attributes = array('class'=>'cetak_biodata','style'=>'color:#5a738e;text-align:center;font-size:18px;');
                                    echo form_open_multipart('c_kandidat/cetak_biodata',$attributes);
                                    ?>
                                    <input type="hidden" name="page_num" value="<?php echo $page_num; ?>">
                                    <input type="hidden" name="di_no_ktp" value="<?php echo $u->di_no_ktp ?>">
                                    <?php 
                                    $index = array(
                                      'type'=>'submit',
                                      'value'=> 'Cetak',
                                      'class'=> 'btn',
                                      'style'=>'color:#5a738e;',
                                      'content'=>"<span class='btn-label'><i class='fa fa-print'></i></span>"
                                  );
                                    echo form_button($index);
                                    ?>
                                    <?php echo form_close(); ?>
                                  <?php if($u->status_user == 3)
                                  {?> <td class="text-success" style="font-size: 15px; text-align: center;"><strong> Terima </strong></td> <?php }
                                  else if($u->status_user == 1)
                                    { ?> <td class="text-danger" style="font-size: 15px; text-align: center;"><strong> Tolak <strong></i> </td> <?php }
                                  else { ?>

                                  
                                   <td class="text-secondary" style="font-size: 15px; text-align: center;"><strong> Menunggu </strong></td> 
                                   <?php } ?>

                                    <?php 
                                    if ($u->nilai_cv == null){?>
                                   <td> 
                                      <a class="btn btn-primary" href="<?php echo base_url('');?>c_kandidat/detail_kandidat/<?= $u->di_no_ktp; ?>/<?= $u->user_id; ?>/<?= $u->id_lamaran?>">
                                      Detail
                                      </a>
                                    </td>

                                  <?php }else{?>

                                    <td> 
                                      <a class="btn btn-primary"  href="<?php echo base_url('');?>c_kandidat/detail_kandidat_edit/<?= $u->di_no_ktp; ?>/<?= $u->user_id;?>/<?= $u->id_lamaran; ?>/<?= $u->nilai_cv?>/<?= $u->nilai_validasi?>/<?= $u->status_user?>">
                                      Detail
                                      </a>
                                    </td>

                                  <?php }?>
                <?php if($u->status_user == 3 ) { ?>
                  
                  
                  <!-- SVP ADMIN  -->
                  <?php if($u->posisi_user == 222 ){?>
                          <?php if($u->status_lamaran == 1){?>
                    <td>
                                        
                                        <button disabled class="btn btn-secondary" href="<?php echo base_url('c_kandidat/tambahdaftarlogin/') . $u->di_no_ktp; ?>">
                                            Daftar
                                        </button>
                                        </td>
                                        <?php }else{?>
                                          <td>               
                                            <a  class="btn btn-success" href="<?php echo base_url('c_kandidat/tambahdaftarlogin/') . $u->di_no_ktp; ?>">
                                                Daftar
                                            </a>
                                            </td>
                            <?php }?>
                                        <td>
                                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#satu">
                                                     Kirim 
                                                     </button>
                                        </td>


                  <!-- interview ->  psikotest -->
                           <!-- svp -->
                    <?php }elseif($result["data"][0]["level_jabatan_karyawan"] >= 4 AND $result["data"][0]["level_jabatan_karyawan"] <= 10){?>

       
                              <?php if($u->di_status_rekomendasi == 0 ){?>


                                              <?php if($u->status_akhir == 1 && $u->status_lamaran == 1 ){?>
                                                
                                                  </td>
                                                          <td>
                                                             <p class="text-primary">Selesai </p>
                                                          
                                                          </td>
                                               <?php }elseif($u->status_akhir == 1 ){?>

                                                  <td>
                                                      <a class="btn btn-success" href="<?php echo base_url('c_kandidat/tambahdaftarlogin/') . $u->di_no_ktp; ?>">
                                                      Daftar
                                                        </a>
                                                             
                                              <?php }else{?>
                                                  <td>

                                                  <button type="button"   class="btn btn-success" data-toggle="modal" data-target="#ubah<?= $u->di_id?>">
                                                  Interview <?= $u->status_akhir;?>
                                                  </button>
                                                  </td>
                                                <?php }?>
                                    

                                <?php }else{?>
                                        <td>
                                              <!-- <button type="button" disabled  class="btn btn-success" data-toggle="modal" data-target="#ubah<?= $u->di_id?>">
                                              Interview
                                              </button> -->
                                              <p class="text-primary">Menunggu proses selanjutnya </p>

                                        </td>
                                <?php }?>


                              <?php if($u->status == 0){?>
                                     <?php if($u->di_status_psikotes == 1){?>
                                             <td>
                                                     <button type="button" class="btn btn-primary kirimDaftar" no_ktp="<?= $u->di_no_ktp?>" data-toggle="modal" data-target="#satu">
                                                     Kirim 
                                                     </button>
                                            </td>

                                     <?php }else{?>
                                          <td>
                                              <button type="button"  class="btn btn-primary kirimInterview" id_interview="<?= $u->id_interview ?>" data-toggle="modal" data-target="#tiga">
                                                Kirim 
                                              </button>
                                          </td>
                                    <?php } ?>
                                <?php }else{?> 
                                  <?php if($u->di_status_psikotes == 1){?>
                                             <td>
                                                    <button type="button" class="btn btn-primary kirimDaftar" no_ktp="<?= $u->di_no_ktp?>" data-toggle="modal" data-target="#satu">
                                                     Kirim 
                                                     </button>
                                            </td>

                                     <?php }else{?>
                                          <td>
                                              <button type="button"  disabled class="btn btn-primary" data-toggle="modal" data-target="#tiga">
                                                Kirim 
                                              </button>
                                          </td>
                                    <?php } ?>

                              <?php }?>








                    <?php }else{?>
                                      <?php if($u->posisi_user >= 194 AND $u->posisi_user <= 205  ){?>
                                  
                                        <!-- <td>
                                        <button type="button"  class="btn btn-success" data-toggle="modal" data-target="#ubah<?= $u->di_id?>">
                                        Interview
                                        </button>
                                        </td>
                                        <td> -->
                                        
                                            <?php if($u->di_status_rekomendasi == 0 ){?>

                                              <?php if($u->status_akhir == 1 && $u->status_lamaran == 1 ){?>
                                                
                                                </td>
                                                        <td>
                                                           <p class="text-primary">Selesai </p>
                                                        
                                                        </td>
                                                            <?php }elseif($u->status_akhir == 1 ){?>

                                                                <td>
                                                                    <a class="btn btn-success" href="<?php echo base_url('c_kandidat/tambahdaftarlogin/') . $u->di_no_ktp; ?>">
                                                                    Daftar
                                                                      </a>
                                                                </td>


                                                            <?php }else{?>
                                                                  <td>
                                                                  <button type="button"   class="btn btn-success" data-toggle="modal" data-target="#ubah<?= $u->di_id?>">
                                                                  Interview <?= $u->status_akhir;?>
                                                                  </button>

                                                                  </td>
                                                              <?php }?>

                                              

                                              <?php }else{?>
                                                      <td>
                                                            <!-- <button type="button" disabled  class="btn btn-success" data-toggle="modal" data-target="#ubah<?= $u->di_id?>">
                                                            Interview
                                                            </button> -->
                                                            <p class="text-primary">Menunggu proses selanjutnya </p>

                                                      </td>

                                              <?php }?>

                                                <?php if($u->di_status_psikotes == 1){?>
                                                        <td>
                                                                <button type="button" class="btn btn-primary kirimDaftar" no_ktp="<?= $u->di_no_ktp?>" data-toggle="modal" data-target="#satu">
                                                                Kirim 
                                                                </button>
                                                        </td>

                                                <?php }else{?>
                                                      <td>
                                                          <button type="button"  class="btn btn-primary kirimInterview" id_interview="<?= $u->id_interview ?>" data-toggle="modal" data-target="#tiga">
                                                            Kirim 
                                                          </button>
                                                      </td>
                                               <?php } ?>
                                                      <!-- <td>                                            
                                                        <button type="button" id_interview="<?= $u->id_interview;?>" class="btn btn-primary kirimInterview" data-toggle="modal" data-target="#tiga">
                                                        Kirim 
                                                        </button>
                                                      </td> -->
                                      <?php }elseif($u->posisi_user >= 445 AND $u->posisi_user <= 447){?>

<!--                                    
                                         <td>
                                        <button type="button"  class="btn btn-success" data-toggle="modal" data-target="#ubah<?= $u->di_id?>">
                                        Interview
                                        </button>
                                        </td> -->


                                  <?php if($u->di_status_rekomendasi == 0 ){?>

                                    <?php if($u->status_akhir == 1 && $u->status_lamaran == 1 ){?>
                                                
                                                </td>
                                                        <td>
                                                           <p class="text-primary">Selesai </p>
                                                        
                                                        </td>
                                                            <?php }elseif($u->status_akhir == 1 ){?>

                                                                <td>
                                                                    <a class="btn btn-success" href="<?php echo base_url('c_kandidat/tambahdaftarlogin/') . $u->di_no_ktp; ?>">
                                                                    Daftar
                                                                      </a>
                                                                </td>

                                                            <?php }else{?>
                                                                  <td>

                                                                  <button type="button"   class="btn btn-success" data-toggle="modal" data-target="#ubah<?= $u->di_id?>">
                                                                  Interview <?= $u->status_akhir;?>
                                                                  </button>
                                                                  </td>
                                                              <?php }?>

                                              <?php }else{?>
                                                      <td>
                                                            <!-- <button type="button" disabled  class="btn btn-success" data-toggle="modal" data-target="#ubah<?= $u->di_id?>">
                                                            Interview
                                                            </button> -->
                                                            <p class="text-primary">Menunggu proses selanjutnya </p>

                                                      </td>
                                              <?php }?>

                                                <?php if($u->di_status_psikotes == 1){?>
                                                        <td>
                                                                <button type="button" class="btn btn-primary kirimDaftar" no_ktp="<?= $u->di_no_ktp?>" data-toggle="modal" data-target="#satu">
                                                                Kirim 
                                                                </button>
                                                        </td>

                                                <?php }else{?>
                                                      <td>
                                                          <button type="button"  class="btn btn-primary kirimInterview" id_interview="<?= $u->id_interview ?>" data-toggle="modal" data-target="#tiga">
                                                            Kirim 
                                                          </button>
                                                      </td>
                                               <?php } ?>

                                        
                                      <!-- <td>
                                            <button type="button"  class="btn btn-primary" data-toggle="modal" data-target="#tiga">
                                          Kirim 
                                          </button>
                                        </td> -->

                                        <?php }elseif($u->posisi_user >= 270 AND $u->posisi_user <= 273){?>

                                
                                        <!-- <td>
                                        <button type="button"  class="btn btn-success" data-toggle="modal" data-target="#ubah<?= $u->di_id?>">
                                        Interview
                                        </button>
                                        </td>

                                        <td>
                                            <button type="button"  class="btn btn-primary" data-toggle="modal" data-target="#tiga">
                                          Kirim 
                                          </button>
                                        </td> -->


                                              <?php if($u->di_status_rekomendasi == 0 ){?>
                                                <?php if($u->status_akhir == 1 && $u->status_lamaran == 1 ){?>
                                                
                                                </td>
                                                        <td>
                                                           <p class="text-primary">Selesai </p>
                                                        
                                                        </td>

                                                            <?php }elseif($u->status_akhir == 1 ){?>

                                                                <td>
                                                                    <a class="btn btn-success" href="<?php echo base_url('c_kandidat/tambahdaftarlogin/') . $u->di_no_ktp; ?>">
                                                                    Daftar
                                                                      </a>
                                                                </td>

                                                            <?php }else{?>
                                                                  <td>

                                                                  <button type="button"   class="btn btn-success" data-toggle="modal" data-target="#ubah<?= $u->di_id?>">
                                                                  Interview <?= $u->status_akhir;?>
                                                                  </button>
                                                                  </td>
                                                              <?php }?>

                                              <?php }else{?>
                                                      <td>
                                                            <!-- <button type="button" disabled  class="btn btn-success" data-toggle="modal" data-target="#ubah<?= $u->di_id?>">
                                                            Interview
                                                            </button> -->
                                                            <p class="text-primary">Menunggu proses selanjutnya </p>

                                                      </td>
                                              <?php }?>

                                                <?php if($u->di_status_psikotes == 1){?>
                                                        <td>
                                                                <button type="button" class="btn btn-primary kirimDaftar" no_ktp="<?= $u->di_no_ktp?>" data-toggle="modal" data-target="#satu">
                                                                Kirim 
                                                                </button>
                                                        </td>

                                                <?php }else{?>
                                                      <td>
                                                          <button type="button"  class="btn btn-primary kirimInterview" id_interview="<?= $u->id_interview ?>" data-toggle="modal" data-target="#tiga">
                                                            Kirim 
                                                          </button>
                                                      </td>
                                               <?php } ?>

                                        <?php }elseif($u->posisi_user >= 225 AND $u->posisi_user <= 227){?>


                                
                                        <!-- <td>
                                        <button type="button"  class="btn btn-success" data-toggle="modal" data-target="#ubah<?= $u->di_id?>">
                                        Interview
                                        </button>
                                        </td>
                                        <td>
                                            <button type="button"  class="btn btn-primary" data-toggle="modal" data-target="#tiga">
                                          Kirim 
                                          </button>
                                        </td> -->


                                              <?php if($u->di_status_rekomendasi == 0 ){?>

                                                <?php if($u->status_akhir == 1 && $u->status_lamaran == 1 ){?>
                                                
                                                </td>
                                                        <td>
                                                           <p class="text-primary">Selesai </p>
                                                        
                                                        </td>

                                                            <?php }elseif($u->status_akhir == 1 ){?>

                                                                <td>
                                                                    <a class="btn btn-success" href="<?php echo base_url('c_kandidat/tambahdaftarlogin/') . $u->di_no_ktp; ?>">
                                                                    Daftar
                                                                      </a>
                                                                </td>

                                                            <?php }else{?>
                                                                  <td>

                                                                  <button type="button"   class="btn btn-success" data-toggle="modal" data-target="#ubah<?= $u->di_id?>">
                                                                  Interview <?= $u->status_akhir;?>
                                                                  </button>
                                                                  </td>
                                                              <?php }?>

                                              <?php }else{?>
                                                      <td>
                                                            <!-- <button type="button" disabled  class="btn btn-success" data-toggle="modal" data-target="#ubah<?= $u->di_id?>">
                                                            Interview
                                                            </button> -->
                                                            <p class="text-primary">Menunggu proses selanjutnya </p>

                                                      </td>
                                              <?php }?>

                                                <?php if($u->di_status_psikotes == 1){?>
                                                        <td>
                                                                <button type="button" class="btn btn-primary kirimDaftar" no_ktp="<?= $u->di_no_ktp?>" data-toggle="modal" data-target="#satu">
                                                                Kirim 
                                                                </button>
                                                        </td>

                                                <?php }else{?>
                                                      <td>
                                                          <button type="button"  class="btn btn-primary kirimInterview" id_interview="<?= $u->id_interview ?>" data-toggle="modal" data-target="#tiga">
                                                            Kirim 
                                                          </button>
                                                      </td>
                                               <?php } ?>

                                        <?php }elseif($u->posisi_user == 427 ){?>


                                 
                                        <!-- <td>
                                        <button type="button"  class="btn btn-success" data-toggle="modal" data-target="#ubah<?= $u->di_id?>">
                                        Interview
                                        </button>
                                        </td>

                                        <td>
                                            <button type="button"  class="btn btn-primary" data-toggle="modal" data-target="#tiga">
                                          Kirim 
                                          </button>
                                        </td> -->

      <?php if($u->di_status_rekomendasi == 0 ){?>

                <?php if($u->status_akhir == 1 && $u->status_lamaran == 1 ){?>
                                                
                                                </td>
                                                        <td>
                                                           <p class="text-primary">Selesai </p>
                                                        
                                                        </td>
                                                            <?php }elseif($u->status_akhir == 1 ){?>

                                                                <td>
                                                                    <a class="btn btn-success" href="<?php echo base_url('c_kandidat/tambahdaftarlogin/') . $u->di_no_ktp; ?>">
                                                                    Daftar
                                                                      </a>
                                                                </td>

                                                            <?php }else{?>
                                                                  <td>

                                                                  <button type="button"   class="btn btn-success" data-toggle="modal" data-target="#ubah<?= $u->di_id?>">
                                                                  Interview <?= $u->status_akhir;?>
                                                                  </button>
                                                                  </td>
                                                              <?php }?>

                                              <?php }else{?>
                                                      <td>
                                                            <!-- <button type="button" disabled  class="btn btn-success" data-toggle="modal" data-target="#ubah<?= $u->di_id?>">
                                                            Interview
                                                            </button> -->
                                                            <p class="text-primary">Menunggu proses selanjutnya </p>

                                                      </td>
                                              <?php }?>

                                                <?php if($u->di_status_psikotes == 1){?>
                                                        <td>
                                                                <button type="button" class="btn btn-primary kirimDaftar" no_ktp="<?= $u->di_no_ktp?>" data-toggle="modal" data-target="#satu">
                                                                Kirim 
                                                                </button>
                                                        </td>

                                                <?php }else{?>
                                                      <td>
                                                          <button type="button"  class="btn btn-primary kirimInterview" id_interview="<?= $u->id_interview ?>" data-toggle="modal" data-target="#tiga">
                                                            Kirim 
                                                          </button>
                                                      </td>
                                               <?php } ?>






                                        <?php }elseif($u->posisi_user == 268 ){?>

                                    
                                        <!-- <td>
                                        <button type="button"  class="btn btn-success" data-toggle="modal" data-target="#ubah<?= $u->di_id?>">
                                        Interview
                                        </button>
                                        </td>
                                        <td>
                                            <button type="button"  class="btn btn-primary" data-toggle="modal" data-target="#tiga">
                                          Kirim 
                                          </button>
                                        </td> -->


                                              <?php if($u->di_status_rekomendasi == 0 ){?>

                                                <?php if($u->status_akhir == 1 && $u->status_lamaran == 1 ){?>
                                                
                                                </td>
                                                        <td>
                                                           <p class="text-primary">Selesai </p>
                                                        
                                                        </td>
                                                            <?php }elseif($u->status_akhir == 1 ){?>

                                                                <td>
                                                                    <a class="btn btn-success" href="<?php echo base_url('c_kandidat/tambahdaftarlogin/') . $u->di_no_ktp; ?>">
                                                                    Daftar
                                                                      </a>
                                                                </td>

                                                            <?php }else{?>
                                                                  <td>

                                                                  <button type="button"   class="btn btn-success" data-toggle="modal" data-target="#ubah<?= $u->di_id?>">
                                                                  Interview <?= $u->status_akhir;?>
                                                                  </button>
                                                                  </td>
                                                              <?php }?>

                                              <?php }else{?>
                                                      <td>
                                                            <!-- <button type="button" disabled  class="btn btn-success" data-toggle="modal" data-target="#ubah<?= $u->di_id?>">
                                                            Interview
                                                            </button> -->
                                                            <p class="text-primary">Menunggu proses selanjutnya </p>

                                                      </td>
                                              <?php }?>

                                                <?php if($u->di_status_psikotes == 1){?>
                                                        <td>
                                                                <button type="button" class="btn btn-primary kirimDaftar" no_ktp="<?= $u->di_no_ktp?>" data-toggle="modal" data-target="#satu">
                                                                Kirim 
                                                                </button>
                                                        </td>

                                                <?php }else{?>
                                                      <td>
                                                          <button type="button"  class="btn btn-primary kirimInterview" id_interview="<?= $u->id_interview ?>" data-toggle="modal" data-target="#tiga">
                                                            Kirim 
                                                          </button>
                                                      </td>
                                               <?php } ?>

                                        <?php }elseif($u->posisi_user == 279 ){?>


                                  
                                        <!-- <td>
                                        <button type="button"  class="btn btn-success" data-toggle="modal" data-target="#ubah<?= $u->di_id?>">
                                        Interview
                                        </button>
                                        </td>

                                        <td>
                                            <button type="button"  class="btn btn-primary" data-toggle="modal" data-target="#tiga">
                                          Kirim 
                                          </button>
                                        </td> -->


                                              <?php if($u->di_status_rekomendasi == 0 ){?>

                                                <?php if($u->status_akhir == 1 && $u->status_lamaran == 1 ){?>
                                                
                                                </td>
                                                        <td>
                                                           <p class="text-primary">Selesai </p>
                                                        
                                                        </td>
                                                            <?php }elseif($u->status_akhir == 1 ){?>

                                                                <td>
                                                                    <a class="btn btn-success" href="<?php echo base_url('c_kandidat/tambahdaftarlogin/') . $u->di_no_ktp; ?>">
                                                                    Daftar
                                                                      </a>
                                                                </td>

                                                            <?php }else{?>
                                                                  <td>

                                                                  <button type="button"   class="btn btn-success" data-toggle="modal" data-target="#ubah<?= $u->di_id?>">
                                                                  Interview <?= $u->status_akhir;?>
                                                                  </button>
                                                                  </td>
                                                              <?php }?>

                                              <?php }else{?>
                                                      <td>
                                                            <!-- <button type="button" disabled  class="btn btn-success" data-toggle="modal" data-target="#ubah<?= $u->di_id?>">
                                                            Interview
                                                            </button> -->
                                                            <p class="text-primary">Menunggu proses selanjutnya </p>

                                                      </td>
                                              <?php }?>

                                                <?php if($u->di_status_psikotes == 1){?>
                                                        <td>
                                                                <button type="button" class="btn btn-primary kirimDaftar" no_ktp="<?= $u->di_no_ktp?>" data-toggle="modal" data-target="#satu">
                                                                Kirim 
                                                                </button>
                                                        </td>

                                                <?php }else{?>
                                                      <td>
                                                          <button type="button"  class="btn btn-primary kirimInterview" id_interview="<?= $u->id_interview ?>" data-toggle="modal" data-target="#tiga">
                                                            Kirim 
                                                          </button>
                                                      </td>
                                               <?php } ?>

                                        <?php }elseif($u->posisi_user == 282 ){?>

                               
                                        <!-- <td>
                                        <button type="button"  class="btn btn-success" data-toggle="modal" data-target="#ubah<?= $u->di_id?>">
                                        Interview
                                        </button>
                                        </td>

                                        <td>
                                        
                                            <button type="button"  class="btn btn-primary" data-toggle="modal" data-target="#tiga">
                                          Kirim 
                                          </button>
                                      
                                        </td> -->

      <?php if($u->di_status_rekomendasi == 0 ){?>

                        <?php if($u->status_akhir == 1 && $u->status_lamaran == 1 ){?>
                                                
                                                  </td>
                                                          <td>
                                                             <p class="text-primary">Selesai </p>
                                                          
                                                          </td>
                                                            <?php }elseif($u->status_akhir == 1 ){?>

                                                                <td>
                                                                    <a class="btn btn-success" href="<?php echo base_url('c_kandidat/tambahdaftarlogin/') . $u->di_no_ktp; ?>">
                                                                    Daftar
                                                                      </a>
                                                                </td>

                                                            <?php }else{?>
                                                                  <td>

                                                                  <button type="button"   class="btn btn-success" data-toggle="modal" data-target="#ubah<?= $u->di_id?>">
                                                                  Interview <?= $u->status_akhir;?>
                                                                  </button>
                                                                  </td>
                                                              <?php }?>
                                              <?php }elseif($u->status_lamaran == 1){?>

                                                            <p class="text-primary">Selesai </p>
                                              <?php }else{?>
                                                      <td>
                                                            <!-- <button type="button" disabled  class="btn btn-success" data-toggle="modal" data-target="#ubah<?= $u->di_id?>">
                                                            Interview
                                                            </button> -->

                                                      </td>
                                              <?php }?>

                                                <?php if($u->di_status_psikotes == 1){?>
                                                        <td>
                                                                <button type="button" class="btn btn-primary kirimDaftar" no_ktp="<?= $u->di_no_ktp?>" data-toggle="modal" data-target="#satu">
                                                                Kirim 
                                                                </button>
                                                        </td>

                                                <?php }else{?>
                                                      <td>
                                                          <button type="button"  class="btn btn-primary kirimInterview" id_interview="<?= $u->id_interview ?>" data-toggle="modal" data-target="#tiga">
                                                            Kirim 
                                                          </button>
                                                      </td>
                                               <?php } ?>




                                        <?php }else{?>
                                        
                                      
                                    <td>
                                        
                                        <a class="btn btn-success" href="<?php echo base_url('c_kandidat/tambahdaftarlogin/') . $u->di_no_ktp; ?>">
                                            Daftar
                                              </a>
                                        </td>
                                        <td>
                                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#satu">
                                                     Kirim 
                                                     </button>
                                        </td>

                                        <?php } ?>
                           <?php } ?>

              <?php }else{?>
                                    <!-- psikotes -> interview -->
                                            
                                      <?php if($u->posisi >= 194 AND $u->posisi <= 205  ){?>

                                   
                                        <td>
                                        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#ubah<?= $u->di_id?>">
                                        Interview
                                        </button>
                                        </td>
                                        <td>
                                            <button type="button"  class="btn btn-primary" disabled data-toggle="modal" data-target="#tiga">
                                          kirim 
                                          </button>
                                        </td>
                                      <?php }elseif($u->posisi >= 445 AND $u->posisi <= 447){?>

                                    
                                        <td>
                                        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#ubah<?= $u->di_id?>">
                                        Interview
                                        </button>
                                        </td>
                                        <td>
                                            <button type="button"  class="btn btn-primary" disabled data-toggle="modal" data-target="#tiga">
                                          kirim 
                                          </button>
                                        </td>

                                        <?php }elseif($u->posisi >= 270 AND $u->posisi <= 273){?>


                                       
                                        <td>
                                        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#ubah<?= $u->di_id?>">
                                        Interview
                                        </button>
                                        </td>
                                        <td>
                                            <button type="button"  class="btn btn-primary" disabled data-toggle="modal" data-target="#tiga">
                                          kirim 
                                          </button>
                                        </td>

                                        <?php }elseif($u->posisi >= 225 AND $u->posisi <= 227){?>


                                     
                                        <td>
                                        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#ubah<?= $u->di_id?>">
                                        Interview
                                        </button>
                                        </td>
                                        <td>
                                            <button type="button"  class="btn btn-primary" disabled data-toggle="modal" data-target="#tiga">
                                          kirim 
                                          </button>
                                        </td>

                                      

                                           <?php }else{ ?>
              
                                        <td>
                                        <button type="button" disabled class="btn btn-secondary" data-toggle="modal" data-target="#ubah<?= $u->di_id?>">
                                        Daftar
                                        </button>
                                        </td>
                                        <td>
                                            <button type="button"  class="btn btn-secondary" disabled data-toggle="modal" data-target="#tiga">
                                          kirim 
                                          </button>
                                        </td>



                                          <?php }?>

                   <?php }?>
                                    </tr>

                   
                                   <!-- <td> 
                                    <a class="btn btn-primary" href="<?php echo base_url('');?>c_kandidat/detail_kandidat/<?= $u->di_no_ktp; ?>/<?= $u->id; ?>/<?= $u->status ?>">
                                    Detail
                                    </a>
                                  </td> -->
                                    </tr>

      <?php } ?>
                                </tbody>
                              </table>
                            </div>
                          </div>
                        </div>

                            <?php


                            ?>
<!-- Button trigger modal -->

                        <div class="modal fade" id="tiga" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                          <div class="modal-dialog" role="document">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel"></h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                  <span aria-hidden="true">&times;</span>
                                </button>
                              </div>
                              <div class="modal-body">
                              <?php if ($u->status_send == null){?>
                              <p class="text-danger">note : anda belum pernah mengirimkan undangan pada kandidat ini  <p>
                              <?php }else{?>

                                <p class="text-danger">note : anda sudah <?php echo $u->status_send;?> kali mengirim undangan interview kepada kandidat ini  <p>

                              <?php }?>
                              <hr>
                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Metode
                                <span class="font-red">*</span>

                                </label>
                                <form action="<?= base_url();?>c_interview/sendEmail" method="post">
                                <div class="col-md-4">
                                  <input type="radio" required  name ="di_no_bpjstk" data-toggle="collapse" value="Sudah memiliki" aria-controls="Sudah memiliki" onclick="bpjsketenagakerjaan(0)"> Online
                                  <input type="radio"  required value="Sudah memiliki"  name ="di_no_bpjstk" onclick="bpjsketenagakerjaan(1)" > Offline 
                                </div>
                              </div>


                              <div class="collapse" id="no_bpjs_ketenagakerjaan">
                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">

                                </label>
                                <div class="col-md-4">
                                <label for="">Link gmeet</label>
                                <input type="hidden" value="" id='id' name="id">
                                  <input type="text" id="link" name="link" class="form-control" placeholder="" id="di_no_bpjstk">
                                </div>
                                </div>
                                </div>
                        <hr>
                              <br>
                                apakah anda yakin mengirim undangan kepada email ini?
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Kirim</button>
                              </div>
                            </div>
                                </form>
                          </div>
                        </div>

<!-- Modal -->
<?php
                          foreach($kandidat as $h):
                            $di_id= $h->di_id;
                            $no_ktp= $h->di_no_ktp;
                            $nama= $h->di_nama_lengkap;
                            $posisi =$h->posisi_user;                           
                            

                                  // echo $jabatan ;
                                  // die;
                                  $curl = curl_init();
                                  curl_setopt($curl, CURLOPT_URL,"http://hrd.tvip.co.id/rest_server/master/jabatan/index?no_jabatan_karyawan=$posisi");
                                  curl_setopt($curl, CURLOPT_RETURNTRANSFER,1);
                                  $result = curl_exec($curl);
                                  curl_close($curl);

                                  $result = json_decode($result, true);


                                 $departement = $result["data"][0]["dept_jabatan_karyawan"];




                          ?>
                           <div class="modal" id="ubah<?php echo $di_id; ?>" tabindex="-1" role="dialog">
                              <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title">Ubah Data</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  <div class="modal-body">
                                    <h4>Apakah data yang diubah  sudah sesuai?</h4>
                                  </div>
                                  <form id="formubah" action="<?php echo base_url('c_psikotes/update_status_rekomendasi');?>" method="post">
                                      <input type="hidden" name="di_id" value="<?php echo $di_id; ?>">
                                      <input type="hidden" name="posisi" value="<?php echo $h->posisi; ?>">
                                      <input type="hidden" name="di_no_ktp" value="<?php echo $no_ktp; ?>">
                                       <input type="hidden" name="departement" value="<?php echo $departement; ?>">
                                     <div id="container">
                                      <div class="item form-group text-left">
                                      <div class="col">
                                        <label for="nama_lengkap"> Nama  <span class="required">*</span></label>
                                        <input type="text" class="form-control" name="nama" readonly  value="<?php echo $nama; ?>">
                                      </div>
                                    </div>
                                    <div class="item form-group text-left">
                                      <div class="col">
                                      <?php 
                                            $nilai = $jumlah;
                                        ?>
                                        <!-- <label for="nama_lengkap"> Nama Pewawancara 1 <span class="required">*</span></label>
                                        <input type="number" id="nama_lengkap" required class="form-control" name="pewawancara_1" value=""> -->
                                             <label for="cp_jabatan"> Pewawancara 1 <span class="required">*</span></label>

                                              <select id="cp_jabatan" class="form-control" style="width: 380px;" name="pewawancara_1" required>
                                              <option value="">Pilih Nama karyawan</option>

                                            <?php 

                                                  for ($i = 0; $i < $nilai; $i++){
                                              ?>

                                              
                                               <?php if ($data[$i]['level_jabatan_karyawan'] > 5){?>
                                                <option value="<?= $data[$i]['nik_baru'];?>"> <?= $data[$i]['nama_karyawan_struktur'];?></option>
                                                  <?php }?>

                                                    <?php }?>
                                              </select>

                                             <label for="cp_jabatan"> Pewawancara 2 <span class="required">*</span></label>

                                              <select id="cp_jabatan" class="form-control" style="width: 380px;" name="pewawancara_2" required>
                                              <option value="">Pilih Nama karyawan</option>

                                            <?php 
                                                  for ($i =0; $i < $nilai; $i++){
                                              ?>

                                              
                                                <?php if ($data[$i]['level_jabatan_karyawan'] > 5){?>
                                                <option value="<?= $data[$i]['nik_baru'];?>"> <?= $data[$i]['nama_karyawan_struktur'];?></option>
                                                  <?php }?>

                                                    <?php }?>
                                              </select>
                                             <label for="cp_jabatan"> Pewawancara 3 <span class="required">*</span></label>

                                              <select id="cp_jabatan" class="form-control" style="width: 380px;" name="pewawancara_3" required>
                                              <option value="">Pilih Nama karyawan</option>

                                                  <?php 
                                                  for ($i =0; $i < $nilai; $i++){
                                              ?>
                                                <?php if ($data[$i]['level_jabatan_karyawan'] > 5){?>
                                                <option value="<?= $data[$i]['nik_baru'];?>"> <?= $data[$i]['nama_karyawan_struktur'];?></option>
                                                  <?php }?>

                                                    <?php }?>
                                              </select>

                                      </div>
                                    </div>
                                </div>
                                  <div class="modal-footer">
                                 
                                      <button type="button" class="btn btn-secondary" data-dismiss="modal">Tidak</button>
                                      <button type="submit" class="btn btn-primary">Simpan</button> 
                                  </form>
                                  </div>
                                </div>
                              </div>
                            </div>
                          <?php endforeach;?>
                        </div>
                      </div>







                                            <div class="modal fade" id="satu" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                      <div class="modal-dialog" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel"></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body">

                          <?php if ($u->status_send_email == null){?>
                          <p class="text-danger">note : anda belum pernah mengirimkan undangan pada kandidat ini  <p>
                        
                          <?php }else{?>

                            <p class="text-danger">note : anda sudah <?= $u->status_send_email;?> kali mengirim undangan interview kepada kandidat ini  <p>

                          <?php }?>
                          <hr>
                          <br>
                            apakah anda yakin mengirim undangan kepada email ini?
                          </div>
                          <div class="modal-footer">
                          <form action="<?= base_url();?>c_kandidat/testing" method="post">
                            <input type="hidden" name="no_ktp" value="" id="ktp">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Kirim</button>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>




                        <!-- /page content -->

                        <!-- footer content -->
                        <?php include("v_footer.php");?>
                        <!-- /footer content -->

                        </div>
                      </div>

              
                                            <!-- jQuery -->
                      <script src="<?php echo base_url();?>assets/vendors/jquery/dist/jquery.min.js"></script>
                      <!-- Bootstrap -->
                      <script src="<?php echo base_url();?>assets/vendors/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
                      <!-- FastClick -->
                      <script src="<?php echo base_url();?>assets/vendors/fastclick/lib/fastclick.js"></script>
                      <!-- NProgress -->
                      <script src="<?php echo base_url();?>assets/vendors/nprogress/nprogress.js"></script>
                      <!-- iCheck -->
                      <script src="<?php echo base_url();?>assets/vendors/iCheck/icheck.min.js"></script>
                      <!-- Datatables -->
                     <script src="<?php echo base_url();?>assets/vendors/datatables.net/js/jquery.dataTables.min.js"></script>
                    <script src="<?php echo base_url();?>assets/vendors/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
                    <script src="<?php echo base_url();?>assets/vendors/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
                    <script src="<?php echo base_url();?>assets/vendors/datatables.net-buttons-bs/js/buttons.bootstrap.min.js"></script>
                    <script src="<?php echo base_url();?>assets/vendors/datatables.net-buttons/js/buttons.flash.min.js"></script>
                    <script src="<?php echo base_url();?>assets/vendors/datatables.net-buttons/js/buttons.html5.min.js"></script>
                    <script src="<?php echo base_url();?>assets/vendors/datatables.net-buttons/js/buttons.print.min.js"></script>
                    <script src="<?php echo base_url();?>assets/vendors/datatables.net-fixedheader/js/dataTables.fixedHeader.min.js"></script>
                    <script src="<?php echo base_url();?>assets/vendors/datatables.net-keytable/js/dataTables.keyTable.min.js"></script>
                    <script src="<?php echo base_url();?>assets/vendors/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
                    <script src="<?php echo base_url();?>assets/vendors/datatables.net-responsive-bs/js/responsive.bootstrap.js"></script>
                    <script src="<?php echo base_url();?>assets/vendors/datatables.net-scroller/js/dataTables.scroller.min.js"></script> -->
                    <script src="<?php echo base_url();?>assets/vendors/jszip/dist/jszip.min.js"></script>
                    
                    <script>
                    
                    $(document).ready( function () {
                          $('#datatable').DataTable();
                      } );


                      $(document).on('click', '.kirimInterview', function() {

                        var id = $(this).attr("id_interview");
                        $('#id').val(id)

                        var ktp = $(this).attr("no_ktp");
                        $('#ktp').val(ktp)


                        })
                      $(document).on('click', '.kirimDaftar', function() {

                       

                        var ktp = $(this).attr("no_ktp");
                        $('#ktp').val(ktp)


                        })



                    // Radio button bpjstk //
                    function bpjsketenagakerjaan(x)
                      {
                        if (x==0){
                        document.getElementById('no_bpjs_ketenagakerjaan').style.display='block';
                        // $('#link').prop('required',false);      
                        $('#link').prop('required',true);      

                      } else {
                        document.getElementById('no_bpjs_ketenagakerjaan').style.display='none';

                      }
                      return;
                      }

         </script>

                    <script src="<?php echo base_url();?>assets/vendors/pdfmake/build/pdfmake.min.js"></script>
                    <script src="<?php echo base_url();?>assets/vendors/pdfmake/build/vfs_fonts.js"></script>
                      <!-- Custom Theme Scripts -->
                      <script src="<?php echo base_url();?>assets/build/js/custom.min.js"></script>

                    </body>
                    </html>