<div class="container body">
    <div class="main_container">
      <div class="col-md-3 left_col">
        <div class="left_col scroll-view">
          <div class="navbar nav_title" style="border: 0;">
            <center><a href="<?php echo base_url();?>" class="site_title"> <img src="<?php echo base_url();?>assets/images/tvip.png" style="width: 29%;"> </a></center>
          </div>

          <div class="clearfix"></div>
          <br />

          <?php include("v_sidebar.php");?>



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
          <a data-toggle="tooltip" data-placement="top" title="Logout" href="<?php echo base_url('c_kandidat/logout');?>">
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
                    <a class="dropdown-item"  href="<?php echo base_url('c_login/aksi_login');?>"><i class="fa fa-sign-out pull-right"></i> Log Out</a>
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
                <h5> <?php  echo date('l, d F Y'); ?> &nbsp;/&nbsp; <span id = "jamServer"><?php date_default_timezone_set('Asia/Jakarta'); echo date('H:i:s'); ?></span></h5>
                <hr style="width: 220%;">
              </div>
              <div class="clearfix">
              
              
              </div>
            </div>
 
            <?php echo $this->session->flashdata('massage');?>


            <div class="portlet-body">
                                <form role="form" name="form_induk" class="form-horizontal form_induk" method="post" action="<?php echo site_url('c_kandidat/update_calon_kandidat') ?>" enctype="multipart/form-data">
                                     <div class="panel panel-default shadow">
                                      <a data-toggle="collapse" href="#datainduk">
                                        <div class="panel-heading">
                                          <h3 class="panel-title">
                                            <b> DATA INDUK </b>
                                          </h3>
                                        </div>
                                      </a>
                                      <div id="datainduk" class="panel-collapse collapse">
                                        <div class="panel-body">
                                          <div class="table-responsive">
                                            <table class="table table-bordered table-striped shadow induk">

                                         
                                                <input type="hidden" name="di_id" readonly="readonly" value="<?php echo $data_induk->di_id;?>">
                                              </div>
                                            </div>
                                          </br>

                                          <div class="form-row">
                                            &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                            <label class="col-md-2 control-label">Nama Lengkap

                                            </label>
                                            <div class="col-md-4">
                                              <input type="text" name="di_nama_lengkap" id="di_nama_lengkap" class="form-control" 
                                             value="<?php echo $data_induk->di_nama_lengkap;?>" readonly>
                                            </div>
                                          </div>
                                        </br>

                                        <div class="form-row">
                                          &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                          <label class="col-md-2 control-label">No. KTP

                                          </label>
                                          <div class="col-md-2">
                                            <input type="text" name="di_no_ktp" id="di_no_ktp"  minlength="16" maxlength="16" onkeypress="return Angka(event)"  
                                             class="form-control" value="<?php echo $data_induk->di_no_ktp;?>" readonly>
                                          </div>
                                          <div class="col-md-2">
                                            <?php
                                              if ($data_induk->di_foto_ktp != null){
                                              ?>
                                              <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadktp/'.$data_induk->di_id) ?>"><i class="fa fa-download"></i> Download</button></a>
                                            <?php
                                            }
                                          ?>
                                          </div>
                                        </div>
                                      </br>

                                      <div class="form-row">
                                          &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                          <label class="col-md-2 control-label">No. KK

                                          </label>
                                          <div class="col-md-2">
                                            <input type="text" name="di_no_kk" id="di_no_ktp"  minlength="16" maxlength="16" onkeypress="return Angka(event)" class="form-control" value="<?php echo $data_induk->di_no_kk;?>" readonly>
                                          </div>
                                          <div class="col-md-2">
                                            <?php
                                              if ($data_induk->di_foto_kk != null){
                                              ?>
                                              <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadkk/'.$data_induk->di_id) ?>"><i class="fa fa-download"></i> Download</button></a>
                                            <?php
                                            }
                                          ?>
                                          </div>
                                        </div>
                                      </br>

                                      <div class="form-row">
                                        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                        <label class="col-md-2 control-label">No. NPWP

                                        </label>
                                        <div class="col-md-2">
                                          <input type="text" name="di_no_npwp" onkeypress="return Angka(event)" class="form-control" 
                                          value="<?php echo $data_induk->di_no_npwp;?>" readonly>
                                        </div>
                                        <div class="col-md-3">
                                            <?php 
                                              if ($data_induk->di_foto_npwp != null) {
                                              ?>
                                              <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadnpwp/'.$data_induk->di_id) ?>"><i class="fa fa-download"></i> Download</button></a>
                                            <?php
                                            }
                                         ?>
                                       </div>
                                     </div>
                                   </br>

                                       <div class="form-row">
                                        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                        <label class="col-md-2 control-label">No. BPJS Ketenagakerjaan

                                        </label>
                                        <div class="col-md-2">
                                          <input type="text" name="di_no_bpjstk" onkeypress="return Angka(event)" class="form-control" 
                                          value="<?php echo $data_induk->di_no_bpjstk;?>" readonly>
                                        </div>
                                        <div class="col-md-3">
                                          <?php
                                            if ($data_induk->di_foto_bpjstk != null){
                                            ?>
                                            <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadbpjstk/'.$data_induk->di_id) ?>"><i class="fa fa-download"></i> Download</button></a>
                                          <?php
                                          }
                                        ?>
                                        </div>
                                      </div>
                                    </br>

                                          <div class="form-row">
                                            &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                            <label class="col-md-2 control-label">No. BPJS Kesehatan

                                            </label>
                                            <div class="col-md-2">
                                              <input type="text" name="di_no_bpjskes" onkeypress="return Angka(event)" class="form-control" 
                                              value="<?php echo $data_induk->di_no_bpjskes;?>" readonly>
                                            </div>
                                            <div class="col-md-3">
                                                <?php
                                                  if ($data_induk->di_foto_bpjskes != null) {
                                                  ?>
                                                  <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadbpjskes/'.$data_induk->di_id) ?>"><i class="fa fa-download"></i> Download</button></a>
                                                <?php
                                                }
                                              ?>
                                              <input type="checkbox" data-toggle="collapse" data-target="#bpjs_suami_istri" aria-expanded="false" aria-controls="bpjs_suami_istri"> BPJS Suami / Istri
                                            </div>
                                          </div>


                                          <div class="collapse" id="bpjs_suami_istri">
                                            <div class="form-row">
                                              &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                              <label class="col-md-2 control-label">No. BPJS Kesehatan Suami / Istri
                                              </label>
                                              <div class="col-md-2">
                                                <input type="text" name="di_no_bpjs_suami_istri" class="form-control"  
                                                value="<?php echo $data_induk->di_no_bpjs_suami_istri;?>" readonly>
                                              </div>
                                              <div class="col-md-3">
                                                <?php
                                                  if ($data_induk->di_foto_bpjs_suami_istri){
                                                  ?>
                                                  <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadbpjs_suami_istri/'.$data_induk->di_id) ?>"><i class="fa fa-download"></i> Download</button></a>
                                                <?php
                                                }
                                              ?>
                                                <input type="checkbox" data-toggle="collapse" data-target="#bpjs_anak_1" aria-expanded="false" aria-controls="bpjs_anak_1"> BPJS Anak Ke - 1
                                              </div>
                                            </div>
                                          </div>

                                          <div class="collapse" id="bpjs_anak_1">
                                            <div class="form-row">
                                              &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                              <label class="col-md-2 control-label">No. BPJS Kesehatan Anak Ke -1
                                              </label>
                                              <div class="col-md-2">
                                                <input type="text" name="di_no_bpjs_anak_pertama" class="form-control" 
                                                value="<?php echo $data_induk->di_no_bpjs_anak_pertama;?>" readonly>
                                              </div>
                                              <div class="col-md-3">
                                                <?php
                                                  if($data_induk->di_foto_bpjs_anak_pertama != null){
                                                  ?>
                                                  <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadbpjs_anak_pertama/'.$data_induk->di_id) ?>"><i class="fa fa-download"></i> Download</button></a>
                                                <?php
                                                }
                                              ?>
                                                <input type="checkbox" data-toggle="collapse" data-target="#bpjs_anak_2" aria-expanded="false" aria-controls="bpjs_anak_2"> BPJS Anak Ke - 2
                                              </div>
                                            </div>
                                          </div>

                                          <div class="collapse" id="bpjs_anak_2">
                                            <div class="form-row">
                                              &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                              <label class="col-md-2 control-label">No. BPJS Kesehatan Anak Ke -2
                                              </label>
                                              <div class="col-md-2">
                                                <input type="text" name="di_no_bpjs_anak_kedua" class="form-control" 
                                                value="<?php echo $data_induk->di_no_bpjs_anak_kedua;?>" readonly>
                                              </div>
                                              <div class="col-md-3">
                                                <?php
                                                  if ($data_induk->di_foto_bpjs_anak_kedua != null){
                                                  ?>
                                                  <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadbpjs_anak_kedua/'.$data_induk->di_id) ?>"><i class="fa fa-download"></i> Download</button></a>
                                                <?php
                                                }
                                              ?>
                                                <input type="checkbox" data-toggle="collapse" data-target="#bpjs_anak_3" aria-expanded="false" aria-controls="bpjs_anak_3"> BPJS Anak Ke - 3
                                              </div>
                                            </div>
                                          </div>

                                          <div class="collapse" id="bpjs_anak_3">
                                            <div class="form-row">
                                              &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                              <label class="col-md-2 control-label">No. BPJS Kesehatan Anak Ke -3
                                              </label>
                                              <div class="col-md-2">
                                                <input type="text" name="di_no_bpjs_anak_ketiga" class="form-control"
                                                value="<?php echo $data_induk->di_no_bpjs_anak_ketiga;?>" readonly>
                                              </div>
                                              <div class="col-md-3">
                                                <?php
                                                  if ($data_induk->di_foto_bpjs_anak_ketiga != null){
                                                  ?>
                                                  <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadbpjs_anak_ketiga/'.$data_induk->di_id) ?>"><i class="fa fa-download"></i> Download</button></a>
                                                <?php
                                                }
                                              ?>
                                              </div>
                                            </div>
                                          </div>
                                        </br>

                                        <div class="form-row">
                                          &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                          <label class="col-md-2 control-label">Kendaraan 
                                                             
                                          </label>
                                          <div class="col-md-4">
                                            <input type="radio" name="di_kendaraan" onclick="return false;" value="Milik Sendiri" <?php echo ($data_induk->di_kendaraan =='Milik Sendiri')?'checked':'' ?>> Milik Sendiri
                                            <input type="radio" name="di_kendaraan" onclick="return false;" value="Milik Orang Tua" <?php echo ($data_induk->di_kendaraan=='Milik Orang Tua')?'checked':'' ?>> Milik Orang Tua
                                            <input type="radio" name="di_kendaraan" onclick="return false;" value="Kantor" <?php echo ($data_induk->di_kendaraan=='Kantor')?'checked':'' ?>> Kantor
                                          </div>
                                          </div>
                                          </br>

                                          <div class="form-row">
                                            &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                            <label class="col-md-2 control-label">SIM

                                            </label>
                                            <div class="col-md-5">
                                              <input type="checkbox" name="sim_c" alt="Checkbox" value="laptop" data-toggle="collapse" data-target="#sim_c" aria-expanded="false" aria-controls="sim_c"> SIM C

                                              <input type="checkbox" name="sim_a" alt="Checkbox" value="komputer" data-toggle="collapse" data-target="#sim_a" aria-expanded="false" aria-controls="sim_a"> SIM A

                                              <input type="checkbox" name="sim_b" alt="Checkbox" value="Handphone" data-toggle="collapse" data-target="#sim_b" aria-expanded="false" aria-controls="sim_b"> SIM B

                                              <input type="checkbox" name="sim_b1" alt="Checkbox" value="Mouse" data-toggle="collapse" data-target="#sim_b1" aria-expanded="false" aria-controls="sim_b1"> SIM B1
                                            </div>
                                          </div>

                                          <div class="collapse" id="sim_c">
                                            <div class="form-row">
                                              &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                              <label class="col-md-2 control-label">SIM C
                                              </label>
                                              <div class="col-md-4">
                                                <?php
                                                  if ($data_induk->di_foto_sim_c != null){
                                                  ?>
                                                  <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadsim_c/'.$data_induk->di_id) ?>"><i class="fa fa-download"></i> Download</button></a>
                                                <?php
                                              }
                                            ?>
                                              </div>
                                            </div>
                                          </div>
                                        </div>
                                      </br>
                                      <div class="collapse" id="sim_a">
                                        <div class="form-row">
                                          &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                          <label class="col-md-2 control-label">SIM A
                                          </label>
                                          <div class="col-md-4">
                                            <?php
                                              if ($data_induk->di_foto_sim_a != null){
                                              ?>
                                              <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadsim_a/'.$data_induk->di_id) ?>"><i class="fa fa-download"></i> Download</button></a>
                                            <?php
                                            }
                                          ?>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                  </br>
                                  <div class="collapse" id="sim_b">
                                    <div class="form-row">
                                      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                      <label class="col-md-2 control-label">SIM B
                                      </label>
                                      <div class="col-md-4">
                                        <?php
                                          if ($data_induk->di_foto_sim_b != null){
                                          ?>
                                          <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadsim_b/'.$data_induk->di_id) ?>"><i class="fa fa-download"></i> Download</button></a>
                                        <?php
                                        }
                                      ?>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </br>
                              <div class="collapse" id="sim_b1">
                                <div class="form-row">
                                  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                  <label class="col-md-2 control-label">SIM B1
                                  </label>
                                  <div class="col-md-4">
                                    <?php
                                      if ($data_induk->di_foto_sim_b1 != null){
                                      ?>
                                      <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadsim_b1/'.$data_induk->di_id) ?>"><i class="fa fa-download"></i> Download</button></a>
                                    <?php
                                    }
                                  ?>
                                  </div>
                                </div>
                              </br>
                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">SIM B1 Umum
                                </label>
                                <div class="col-md-4">
                                  <?php
                                    if ($data_induk->di_foto_sim_b1_umum != null){
                                    ?>
                                    <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadsim_b1_umum/'.$data_induk->di_id) ?>"><i class="fa fa-download"></i> Download</button></a>
                                  <?php
                                  }
                                ?>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="form-actions">
                            <div class="row">
                              &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                              <div class="col-md-offset-1 col-md-3">
                              <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                              <i class="fa fa-pencil-square-o"></i>
                                Edit 
                              </button>
                              </div>
                            </div>
                          </div>
                        </table>
                        </div>
                        </div>
                        </div>
                        </div>
                        </br>
                      </form>
                      
<!-- Button trigger modal -->


<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit data induk</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      <div class="form-group">
      <form method="post" action="<?= base_url();?>c_kandidat/edit_induk">
      
    <label for="exampleFormControlInput1">Nama Lengkap</label>
    <input type="text" name="di_nama_lengkap" class="form-control" id="exampleFormControlInput1" value="<?= $data_induk->di_nama_lengkap?>" placeholder="name@example.com">
    <input type="hidden" name="di_id" class="form-control" id="exampleFormControlInput1" value="<?= $data_induk->di_id?>" placeholder="name@example.com">
    </div>
      <div class="form-group">
    <label for="exampleFormControlInput1">Nomor KTP</label>
    <input type="number" name="di_no_ktp" value="<?= $data_induk->di_no_ktp?>" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com">
    </div>
      <div class="form-group">
    <label for="exampleFormControlInput1">Nomor KK</label>
    <input type="number" value="<?= $data_induk->di_no_kk?>" name="di_no_kk" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com">
    </div>
      <div class="form-group">
    <label for="exampleFormControlInput1">Nomor npwp</label>
      <input type="number" value="<?= $data_induk->di_no_npwp ?>" name="di_no_npwp" class="form-control" id="exampleFormControlInput1" placeholder="Tidak ada">
    </div>
      <div class="form-group">
    <label for="exampleFormControlInput1">BPJS Ketenagakerjaan</label>
    <input type="number" name='di_no_bpjstk' value="<?= $data_induk->di_no_bpjstk?>" class="form-control" id="exampleFormControlInput1" placeholder="Tidak ada">
    </div>
      <div class="form-group">
    <label for="exampleFormControlInput1">BPJS kesehatan</label>
    <input type="number" name="di_no_bpjskes" value="<?= $data_induk->di_no_bpjskes?>" name="no_bpjs_kesehatan" class="form-control" id="exampleFormControlInput1" placeholder="Tidak ada">
    </div>
      <div class="form-group">
    <label for="exampleFormControlInput1">BPJS suami/istri</label>
    <input type="number" name="di_bpjs_suami_istri" value="<?= $data_induk->di_no_bpjs_suami_istri?>" class="form-control" id="exampleFormControlInput1" placeholder="Tidak ada">
    </div>
    <div class="form-group">
      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
      <label class="col-md-2 control-label">Kendaraan 

      </label>
        <input type="radio" name="di_kendaraan" value="Milik Sendiri"> Milik Sendiri
        &nbsp;
        <input type="radio" name="di_kendaraan" value="Orang Tua"> Orang Tua
        &nbsp;
        <input type="radio" name="di_kendaraan" value="Kantor"> Kantor
      </div>

    <div class="form-group">
      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
      <label class="col-md-2 control-label">SIM
      </label>
        <input type="checkbox" name="sim_c" alt="Checkbox" value="sim_c" data-toggle="collapse" data-target="#sim_c" aria-expanded="false" aria-controls="sim_c"> SIM C

        <input type="checkbox" name="sim_a" alt="Checkbox" value="sim_a" data-toggle="collapse" data-target="#sim_a" aria-expanded="false" aria-controls="sim_a"> SIM A

        <input type="checkbox" name="sim_b" alt="Checkbox" value="sim_b" data-toggle="collapse" data-target="#sim_b" aria-expanded="false" aria-controls="sim_b"> SIM B

        <input type="checkbox" name="sim_b1" alt="Checkbox" value="sim_b1" data-toggle="collapse" data-target="#sim_b1" aria-expanded="false" aria-controls="sim_b1"> SIM B1
      </div>

    <div class="collapse" id="sim_c">
      <div class="form-group">
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        <label class="col-md-2 control-label">No. SIM C
        </label>
          <input type="text" name="di_no_sim_c" onkeypress="return Angka(event)" class="form-control" placeholder="" >
          <input type="file" name="di_foto_sim_c" class="form-control-biodata" placeholder="" >
        
    </div>
  </div>
  <div class="collapse" id="sim_a">
    <div class="form-group">
      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
      <label class="col-md-2 control-label">No. SIM A
      </label>
          <input type="text" name="di_no_sim_a" onkeypress="return Angka(event)" class="form-control" placeholder="" >
        <input type="file" name="di_foto_sim_a" class="form-control-biodata" placeholder="" >
      </div>
    </div>
  </br>
  <div class="collapse" id="sim_b">
    <div class="form-group">
      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
      <label class="col-md-2 control-label">No. SIM B
      </label>
          <input type="text" name="di_no_sim_b" onkeypress="return Angka(event)" class="form-control" placeholder="" >
        <input type="file" name="di_foto_sim_b" class="form-control-biodata" placeholder="" >
      </div>
    </div>
  </div>
  </br>
  <div class="collapse" id="sim_b1">
    <div class="form-group">
      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
      <label class="col-md-2 control-label">No. SIM B1
      </label>
          <input type="text" name="di_no_sim_b1" onkeypress="return Angka(event)" class="form-control" placeholder="" >
        <input type="file" name="di_foto_sim_b1" class="form-control-biodata" placeholder="" >
      </div>
  </br>
  <div class="form-group">
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    <label class="col-md-2 control-label">No. SIM B1 Umum
    </label>
      <input type="text" name="di_no_sim_c" onkeypress="return Angka(event)" class="form-control" placeholder="" >
      <input type="file" name="di_foto_sim_b1_umum" class="form-control-biodata" placeholder="" >
     </div>
      </div>  
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save changes</button>
      </form>
      </div>
    </div>
  </div>
</div>
        <!-- footer content -->

        <footer>
 	<div class="pull-right">
 		&copy;Copyright 2020 ICT Department - TVIP. All Rights Reserved. <?php echo $this->session->userdata('is_logged_in');?>
 	</div>
 	<div class="clearfix"></div>
 </footer>
