<?php

                            //  ini_set('display_errors', 1);
?>


            <div class="container">
            <br>
            <br>
            <br>
            <br>
<!--         
            <ul class="nav nav-tabs mt-5">
          <div class="nav nav-tabs" id="nav-tab" role="tablist">
          <li class="nav-item">
            <a class="nav-link active" href="#">Data induk</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Data detail</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Data pendidikan</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Data Keluarga</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Data pengalaman kerja</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Data pelatihan</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Data bahasa</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Data keahlian</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Data hobi</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Data organisasi</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Data minat</a>
          </li>
          </div>

</ul> -->

<!-- <nav>
  <div class="nav nav-tabs mt-5" id="nav-tab" role="tablist">
    <a class="nav-item nav-link active" id="nav-home-tab" data-toggle="tab" href="#data-induk" role="tab" aria-controls="nav-home" aria-selected="true">Data induk</a>
    <a class="nav-item nav-link" id="nav-profile-tab" data-toggle="tab" href="#data-detail" role="tab" aria-controls="nav-profile" aria-selected="false">data detail</a>
    <a class="nav-item nav-link" id="nav-contact-tab" data-toggle="tab" href="#data-pendidikan" role="tab" aria-controls="nav-contact" aria-selected="false">data pendidikan</a>
    <a class="nav-item nav-link" id="nav-contact-tab" data-toggle="tab" href="#data-keluarga" role="tab" aria-controls="nav-contact" aria-selected="false">data keluarga</a>
    <a class="nav-item nav-link" id="nav-contact-tab" data-toggle="tab" href="#data-pengalaman" role="tab" aria-controls="nav-contact" aria-selected="false">data pengalaman kerja</a>
    <a class="nav-item nav-link" id="nav-contact-tab" data-toggle="tab" href="#data-pelatihan" role="tab" aria-controls="nav-contact" aria-selected="false">data  pelatihan</a>
    <a class="nav-item nav-link" id="nav-contact-tab" data-toggle="tab" href="#data-bahasa" role="tab" aria-controls="nav-contact" aria-selected="false">data  bahasa</a>
    <a class="nav-item nav-link" id="nav-contact-tab" data-toggle="tab" href="#data-keahlian" role="tab" aria-controls="nav-contact" aria-selected="false">data  keahlian</a>
    <a class="nav-item nav-link" id="nav-contact-tab" data-toggle="tab" href="#data-hobi" role="tab" aria-controls="nav-contact" aria-selected="false">data  hobi</a>
    <a class="nav-item nav-link" id="nav-contact-tab" data-toggle="tab" href="#data-organisasi" role="tab" aria-controls="nav-contact" aria-selected="false">data  organisasi</a>
    <a class="nav-item nav-link" id="nav-contact-tab" data-toggle="tab" href="#data-minat" role="tab" aria-controls="nav-contact" aria-selected="false">data  minat</a>
  </div>
</nav>

<div class="tab-content" id="nav-tabContent">
  <div class="tab-pane fade" id="nav-contact" role="tabpanel" aria-labelledby="nav-contact-tab">...</div> -->



  <!-- <div class="tab-pane fade show active" id="data-induk" role="tabpanel" aria-labelledby="nav-home-tab"> -->
  

            <h1 class="text-dark mt-5 mb-3" style="margin-top:500px" >Data induk  </h1>
            <?php echo $this->session->flashdata('massage');?>         
                                                <input type="hidden" name="di_id" readonly="readonly" value="<?php echo $data_induk->di_id;?>">
                                           
                                          </br>
                                          <div class="row">
                                          <div class="col text-center mb-5">
                                          
                                            <img width="150px" style="radius:100%;" class="text-center rounded-circle mb-2"src="<?= base_url();?>upload/biodata_pelamar/data_induk/pas_foto/<?= $data_induk->di_foto_pas ?>">
                                          <br>
                                          </div>
                                            </div>
                                          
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
                                              <img src="<?= base_url();?>upload/biodata_pelamar/data_induk/foto_ktp/<?= $data_induk->di_foto_ktp ?>">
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
                                              <img src="<?= base_url();?>upload/biodata_pelamar/data_induk/foto_kk/<?= $data_induk->di_foto_kk ?>">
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
                                            <img src="<?= base_url();?>upload/biodata_pelamar/data_induk/foto_npwp/<?= $data_induk->di_foto_npwp ?>">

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
                                              <img src="<?= base_url();?>upload/biodata_pelamar/data_induk/foto_bpjstk/<?= $data_induk->di_foto_bpjstk ?>">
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
                                                 <img src="<?= base_url();?>upload/biodata_pelamar/data_induk/foto_bpjskes/<?= $data_induk->di_foto_bpjskes ?>">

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
                                                 <img src="<?= base_url();?>upload/biodata_pelamar/data_induk/foto_bpjskes/<?= $data_induk->di_foto_bpjskes ?>">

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
                                                          <img width="150px" src="<?= base_url();?>upload/biodata_pelamar/data_induk/foto_sim_c/<?= $data_induk->di_foto_sim_c ?>">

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

                                              <img width="150px" src="<?= base_url();?>upload/biodata_pelamar/data_induk/foto_sim_a/<?= $data_induk->di_foto_sim_a ?>">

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
                                                  <img width="150px" src="<?= base_url();?>upload/biodata_pelamar/data_induk/foto_sim_b/<?= $data_induk->di_foto_sim_b ?>">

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
                                              <img width="150px" src="<?= base_url();?>upload/biodata_pelamar/data_induk/foto_sim_B1/<?= $data_induk->di_foto_sim_b1 ?>">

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
                                            <img width="150px" src="<?= base_url();?>upload/biodata_pelamar/data_induk/foto_sim_b1_umum/<?= $data_induk->di_foto_sim_b1_umum ?>">

                                  <?php
                                  }
                                ?>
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
                     
                        </br>
                      </form>
<!-- Button trigger modal -->
<style>
.modal  {
    /* new custom width */
    /* width: 100%; */
}

</style>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit data induk</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      <div class="form-group">
      <form role="form"  class="form-horizontal card bg-light form_induk" method="post" action="<?php echo site_url('c_kandidat/edit_induk') ?>" enctype="multipart/form-data">
      <div class="form-group">

      <img width="150px" src="<?= base_url();?>upload/biodata_pelamar/data_induk/pas_foto/<?= $data_induk->di_foto_pas ?>">

           <input name="di_foto_pas" type="file" class="form-control-biodata" >
      </div>      
    <label for="exampleFormControlInput1">Nama Lengkap</label>
    <input type="text" name="di_nama_lengkap" class="form-control" id="exampleFormControlInput1" value="<?= $data_induk->di_nama_lengkap?>" placeholder="name@example.com">
    <input type="hidden" name="di_id" class="form-control" id="exampleFormControlInput1" value="<?= $data_induk->di_id?>" placeholder="name@example.com">
    </div>
      <div class="form-group">
    <label for="exampleFormControlInput1">Nomor KTP</label>
    <div class="form-group">

<img width="150px" src="<?= base_url();?>upload/biodata_pelamar/data_induk/foto_ktp/<?= $data_induk->di_foto_ktp ?>">

     <input name="di_foto_ktp" type="file" class="form-control-biodata" >
</div>  
    <input type="number" name="di_no_ktp" value="<?= $data_induk->di_no_ktp?>" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com">
    </div>
      <div class="form-group">
    <label for="exampleFormControlInput1">Nomor KK</label>

    <div class="form-group">

      <img width="150px" src="<?= base_url();?>upload/biodata_pelamar/data_induk/foto_kk/<?= $data_induk->di_foto_kk ?>">

           <input name="di_foto_kk" type="file" class="form-control-biodata" >
      </div>  

    <input type="number" value="<?= $data_induk->di_no_kk?>" name="di_no_kk" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com">
    </div>
      <div class="form-group">
    <label for="exampleFormControlInput1">Nomor npwp</label>
    <div class="form-group">

<img width="150px" src="<?= base_url();?>upload/biodata_pelamar/data_induk/foto_npwp/<?= $data_induk->di_foto_npwp ?>">

     <input name="di_foto_npwp" type="file" class="form-control-biodata" >
</div>  
      <input type="number" value="<?= $data_induk->di_no_npwp ?>" name="di_no_npwp" class="form-control" id="exampleFormControlInput1" placeholder="Tidak ada">
    </div>
      <div class="form-group">
    <label for="exampleFormControlInput1">BPJS Ketenagakerjaan</label>
    <div class="form-group">

<img width="150px" src="<?= base_url();?>upload/biodata_pelamar/data_induk/foto_bpjstk/<?= $data_induk->di_foto_bpjstk ?>">

     <input name="di_foto_bpjstk" type="file" class="form-control-biodata" >
</div>  
    <input type="number" name='di_no_bpjstk' value="<?= $data_induk->di_no_bpjstk?>" class="form-control" id="exampleFormControlInput1" placeholder="Tidak ada">
    </div>
      <div class="form-group">
    <label for="exampleFormControlInput1">BPJS kesehatan</label>
    <div class="form-group">

<img width="150px" src="<?= base_url();?>upload/biodata_pelamar/data_induk/foto_bpjskes/<?= $data_induk->di_foto_bpjskes ?>">

     <input name="di_foto_bpjskes" type="file" class="form-control-biodata" >
</div>  
    <input type="number" name="di_no_bpjskes" value="<?= $data_induk->di_no_bpjskes?>" name="no_bpjs_kesehatan" class="form-control" id="exampleFormControlInput1" placeholder="Tidak ada">
    </div>
      <div class="form-group">
    <label for="exampleFormControlInput1">BPJS suami/istri</label>
    <div class="form-group">

<img width="150px" src="<?= base_url();?>upload/biodata_pelamar/data_induk/foto_bpjs_suami_istri/<?= $data_induk->di_foto_bpjs_suami_istri ?>">

     <input name="di_foto_bpjs_suami_istri" type="file" class="form-control-biodata" >
</div>  
    <input type="number" name="di_bpjs_suami_istri" value="<?= $data_induk->di_no_bpjs_suami_istri?>" class="form-control" id="exampleFormControlInput1" placeholder="Tidak ada">
    </div>

    <label for="exampleFormControlInput1">No. BPJS Kesehatan Anak Ke -1 </label>
    <div class="form-group">

<img width="150px" src="<?= base_url();?>upload/biodata_pelamar/data_induk/foto_bpjs_anak_pertama/<?= $data_induk->di_foto_bpjs_anak_pertama ?>">
<input type="file" name="di_foto_bpjs_anak_pertama" class="form-control-biodata">
<input type="number" name="di_no_bpjs_anak_pertama" class="form-control" value="<?php echo $data_induk->di_no_bpjs_anak_pertama;?>" >

</div>

    <label for="exampleFormControlInput1">No. BPJS Kesehatan Anak Ke -2 </label>
    <div class="form-group">

<img width="150px" src="<?= base_url();?>upload/biodata_pelamar/data_induk/foto_bpjs_anak_kedua/<?= $data_induk->di_foto_bpjs_anak_kedua ?>">

    <input type="file" name="di_foto_bpjs_anak_kedua" class="form-control-biodata" placeholder="" >
    <input type="number" name="di_no_bpjs_anak_pertama" class="form-control" value="<?php echo $data_induk->di_no_bpjs_anak_kedua ;?>" >

</div> 

    <label for="exampleFormControlInput1">No. BPJS Kesehatan Anak Ke -3 </label>
    <div class="form-group">

<img width="150px" src="<?= base_url();?>upload/biodata_pelamar/data_induk/foto_bpjs_anak_ketiga/<?= $data_induk->di_foto_bpjs_anak_ketiga?>">

     <input name="di_foto_bpjs_anak_ketiga" type="file" class="form-control-biodata" >
     <input type="number" name="di_no_bpjs_anak_ketiga" class="form-control" value="<?php echo $data_induk->di_no_bpjs_anak_ketiga ;?>" >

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

        <img width="150px" src="<?= base_url();?>upload/biodata_pelamar/data_induk/foto_sim_c/<?= $data_induk->di_foto_sim_c ?>">

          <input type="text" name="di_no_sim_c" onkeypress="return Angka(event)" class="form-control" placeholder="" >
          <input type="file" name="di_foto_sim_c" class="form-control-biodata" placeholder="" >
        
    </div>
  </div>
  <div class="collapse" id="sim_a">
    <div class="form-group">
      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
      <label class="col-md-2 control-label">No. SIM A
      </label>

      <img width="150px" src="<?= base_url();?>upload/biodata_pelamar/data_induk/foto_sim_a/<?= $data_induk->di_foto_sim_a ?>">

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
      <img width="150px" src="<?= base_url();?>upload/biodata_pelamar/data_induk/foto_sim_b/<?= $data_induk->di_foto_sim_b ?>">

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
      <img width="150px" src="<?= base_url();?>upload/biodata_pelamar/data_induk/foto_sim_b1/<?= $data_induk->di_foto_sim_b1 ?>">

          <input type="text" name="di_no_sim_b1" onkeypress="return Angka(event)" class="form-control" placeholder="" >
        <input type="file" name="di_foto_sim_b1" class="form-control-biodata" placeholder="" >
      </div>
  </br>
  <div class="form-group">
    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
    <label class="col-md-2 control-label">No. SIM B1 Umum
    </label>

    <img width="150px" src="<?= base_url();?>upload/biodata_pelamar/data_induk/foto_sim_b/<?= $data_induk->di_foto_sim_b ?>">

      <input type="text" name="di_no_sim_c" onkeypress="return Angka(event)" class="form-control" placeholder="" >
      <input type="file" name="di_foto_sim_b1_umum" class="form-control-biodata" placeholder="" >
     </div>
      </div>  
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Save changes</button>
      </form>
      </div>
    </div>
  </div>
</div>



<h1 class="text-dark">Data detail</h1>

<form role="form" name="form_detail" class="form-horizontal form_detail" method="post" action="<?php echo site_url('c_kandidat/update_calon_kandidat2') ?>" enctype="multipart/form-data">
                            
                                
                                        <div class="form-row">
                                         &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;
                                         <div class="col-md-4">
                                         <?php
                                          if ($data_detail == '0') { ?>
                                            <input type="hidden" name="dd_id" readonly="readonly" value="">
                                          <?php }
                                          else{ ?>
                                            <input type="hidden" name="dd_id" readonly="readonly" value="<?= $data_detail['dd_id'];?>">
                                          <?php }
                                          ?>
                                          <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_detail"
                                          value="<?php echo $data_detail['di_no_ktp'];?>">
                                        </div>
                                      </div>
                                    </br>

                                    <div class="form-row">
                                     &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                     <label class="col-md-2 control-label">Tanggal Lahir
                                    
                                    </label>
                                    <div class="col-md-2">
                                      <input type="date" readonly name="dd_tanggal_lahir" class="form-control" value="<?php echo $data_detail['dd_tanggal_lahir'];?>">
                                      <input type="hidden" name="dd_id" class="form-control" value="<?php echo $data_detail['dd_id'];?>">
                                      <input type="hidden" name="di_no_ktp" class="form-control" value="<?php echo $data_detail['di_no_ktp'];?>">
                                    </div>
                                  </div>
                                </br>

                                <div class="form-row">
                                 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                 <label class="col-md-2 control-label">Tempat Lahir
                                  
                                </label>
                                <div class="col-md-3">
                                  <input type="text" name="dd_tempat_lahir" class="form-control" 
                                  value="<?php echo $data_detail['dd_tempat_lahir'];?>" readonly>
                                </div>
                              </div>
                            </br>

                            <div class="form-row">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col-md-2 control-label">Jenis Kelamin 
                                             
                            </label>
                            <div class="col-md-4">
                              <input type="radio" name="dd_jenis_kelamin" onclick="return false;" value="Laki - Laki" <?= ($data_detail['dd_jenis_kelamin'] =='Laki - Laki')?'checked':'' ?>> Laki - Laki
                              <input type="radio" name="dd_jenis_kelamin" onclick="return false;" value="Perempuan" <?= ($data_detail['dd_jenis_kelamin'] =='Perempuan')?'checked':'' ?>> Perempuan
                            </div>
                            </div>
                            </br>

                            <div class="form-row">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col-md-2 control-label">Status Pernikahan
                              
                            </label>
                            <div class="col-md-2">
                              <select name="dd_status_pernikahan" class="form-control" disabled="true">
                                <option value="">-- Pilih Status --</option>
                                <option <?php if($data_detail['dd_status_pernikahan'] == 'Belum Menikah'){ echo 'selected'; }; ?>>Belum Menikah</option>
                                <option <?php if($data_detail['dd_status_pernikahan'] == 'Menikah'){ echo 'selected'; }; ?>>Menikah</option>
                                <option <?php if($data_detail['dd_status_pernikahan'] == 'Janda'){ echo 'selected'; }; ?>>Janda</option>
                                <option <?php if($data_detail['dd_status_pernikahan'] == 'Duda'){ echo 'selected'; }; ?>>Duda</option>
                              </select>
                            </div>
                            </div>
                            </br>

                            <div class="form-row">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col-md-2 control-label">Golongan Darah
                              
                            </label>
                            <div class="col-md-1">
                              <select name="dd_gol_darah" class="form-control" disabled="true">
                                <option value="">-- Pilih --</option>
                                <option <?php if($data_detail['dd_gol_darah'] == 'A'){ echo 'selected'; }; ?>>A</option>
                                <option <?php if($data_detail['dd_gol_darah'] == 'B'){ echo 'selected'; }; ?>>B</option>
                                <option <?php if($data_detail['dd_gol_darah'] == 'AB'){ echo 'selected'; }; ?>>AB</option>
                                <option <?php if($data_detail['dd_gol_darah'] == 'O'){ echo 'selected'; }; ?>>O</option>
                              </select>
                            </div>
                            </div>
                            </br>

                            <div class="form-row">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col-md-2 control-label">Agama
                              
                            </label>
                            <div class="col-md-2">
                              <select name="dd_agama" class="form-control" disabled="true">
                                <option value="">-- Pilih Agama --</option>
                                <option <?php if($data_detail['dd_agama'] == 'Islam'){ echo 'selected'; }; ?>>Islam</option>
                                <option <?php if($data_detail['dd_agama'] == 'Kristen'){ echo 'selected'; }; ?>>Kristen</option>
                                <option <?php if($data_detail['dd_agama'] == 'Khatolik'){ echo 'selected'; }; ?>>Khatolik</option>
                                <option <?php if($data_detail['dd_agama'] == 'Budha'){ echo 'selected'; }; ?>>Budha</option>
                                <option <?php if($data_detail['dd_agama'] == 'Hindu'){ echo 'selected'; }; ?>>Hindu</option>
                                <option <?php if($data_detail['dd_agama'] == 'Khong Huchu'){ echo 'selected'; }; ?>>Khong Huchu</option>
                              </select>
                            </div>
                            </div>
                            </br>

                            <div class="form-row">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col-md-2 control-label">Tinggi Badan
                              
                            </label>
                            <div class="col-md-1">
                              <input type="text" name="dd_tinggi_badan" class="form-control" value="<?php echo $data_detail['dd_tinggi_badan'];?>" readonly>
                            </div>
                            </div>
                            </br>

                            <div class="form-row">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col-md-2 control-label">Berat Badan
                              
                            </label>
                            <div class="col-md-1">
                              <input type="text" name="dd_berat_badan" class="form-control" value="<?php echo $data_detail['dd_berat_badan'];?>" readonly>
                            </div>
                            </div>
                            </br>

                            <div class="form-row">
                              &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                              <label class="col-md-2 control-label">Rumah / Tempat Tinggal 
                                                             
                              </label>
                              <div class="col-md-4">
                                  <input type="radio" name="dd_tempat_tinggal" onclick="return false;" value="Milik Sendiri" <?php echo ($data_detail['dd_tempat_tinggal'] =='Milik Sendiri')?'checked':'' ?>> Milik Sendiri
                                  <input type="radio" name="dd_tempat_tinggal" onclick="return false;" value="Milik Orang Tua" <?php echo ($data_detail['dd_tempat_tinggal'] =='Milik Orang Tua')?'checked':'' ?>> Milik Orang Tua
                                  <input type="radio" name="dd_tempat_tinggal" onclick="return false;" value="Sewa" <?php echo ($data_detail['dd_tempat_tinggal'] =='Sewa')?'checked':'' ?>> Sewa
                                  <input type="radio" name="dd_tempat_tinggal" onclick="return false;" value="Kost" <?php echo ($data_detail['dd_tempat_tinggal'] =='Kost')?'checked':'' ?>> Kost
                              </div>
                            </div>
                            </br>

                            <div class="form-row">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col-md-2 control-label">Kewarganegaraan 
                                              
                            </label>
                            <div class="col-md-4">
                              <input type="radio" name="dd_kewarganegaraan" onclick="return false;" value="WNI" <?php echo ($data_detail['dd_kewarganegaraan'] =='WNI')?'checked':'' ?>> WNI
                              <input type="radio" name="dd_kewarganegaraan" onclick="return false;" value="WNA" <?php echo ($data_detail['dd_kewarganegaraan'] =='WNA')?'checked':'' ?>> WNA
                            </div>
                            </div>
                            </br>

                            <div class="form-row">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col-md-2 control-label">Alamat Sesuai KTP
                              
                            </label>
                            <div class="col-md-5">
                              <textarea name="dd_alamat_ktp" class="form-control" rows="5" readonly><?php echo $data_detail['dd_alamat_ktp'];?></textarea>
                            </div>
                            </div>
                            </br>

                            <div class="form-row">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col-md-2 control-label">No. Telepon / HP
                              
                            </label>
                            <div class="col-md-2">
                              <input type="text" name="dd_no_telp" onkeypress="return Angka(event)" class="form-control" value="<?php echo $data_detail['dd_no_telp'];?>" readonly>
                            </div>
                            </div>
                            </br>

                            <div class="form-row">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col-md-2 control-label">Email
                              
                            </label>
                            <div class="col-md-3">
                              <input type="email" class="form-control" name="dd_email" aria-describedby="emailHelp" value="<?php echo $data_detail['dd_email'];?>" readonly>
                            </div>
                            </div>
                            </br>

                            <div class="form-row">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col-md-2 control-label">Alamat Domisili
                              
                            </label>
                            <div class="col-md-5">
                              <textarea name="dd_alamat_domisili" class="form-control" rows="5" readonly><?php echo $data_detail['dd_alamat_domisili'];?></textarea>
                            </div>
                            </div>
                            </br>
                            </br>

                          

<!-- 
                           <div class="form-actions">
                            <div class="row">
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                              <i class="fa fa-pencil-square-o"></i>
                                Edit 
                              </button>
                              </div>
                            </div> -->
                            <div class="form-actions">
                              <div class="row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <div class="col-md-offset-1 col-md-3">
                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#satu">
                              <i class="fa fa-pencil-square-o"></i>
                                Edit 
                              </button>
                                </div>
                              </div>
                            </div>
                          </br>
                            </table>
                            </div>
                            </div>
                            </div>
                            </div>
                            </br>
                          </form>
</div>
                          <div class="modal fade" id="satu" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                              <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Edit data Detail</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  <div class="modal-body">
                                  <form method="post" action="edit_detail">
                                  <div class="form-group">
                                     &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                     <label class="col control-label">Tanggal Lahir
                                    
                                    </label>
                                      <input type="date" name="dd_tanggal_lahir" class="form-control" value="<?php echo $data_detail['dd_tanggal_lahir'];?>">
                                      <input type="hidden" name="di_no_ktp" class="form-control" value="<?php echo $data_detail['di_no_ktp'];?>">

                                    </div>
                                </br>

                                <div class="form-group">
                                 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                 <label class="col control-label">Tempat Lahir
                                  
                                </label>
                                  <input type="text" name="dd_tempat_lahir" class="form-control" 
                                  value="<?php echo $data_detail['dd_tempat_lahir'];?>">
                                </div>
                            </br>

                            <div class="form-group">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col control-label">Jenis Kelamin 
                                             
                            </label>
                              <input type="radio" name="dd_jenis_kelamin" onclick="return false;" value="Laki - Laki" <?= ($data_detail['dd_jenis_kelamin'] =='Laki - Laki')?:'' ?>> Laki - Laki
                              <input type="radio" name="dd_jenis_kelamin" onclick="return false;" value="Perempuan" <?= ($data_detail['dd_jenis_kelamin'] =='Perempuan')?:'' ?>> Perempuan
                            </div>
                            </br>

                            <div class="form-group">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col control-label">Status Pernikahan
                              
                            </label>
                              <select name="dd_status_pernikahan" class="form-control">
                                <option value="">-- Pilih Status --</option>
                                <option <?php if($data_detail['dd_status_pernikahan'] == 'Belum Menikah'){ echo 'selected'; }; ?>>Belum Menikah</option>
                                <option <?php if($data_detail['dd_status_pernikahan'] == 'Menikah'){ echo 'selected'; }; ?>>Menikah</option>
                                <option <?php if($data_detail['dd_status_pernikahan'] == 'Janda'){ echo 'selected'; }; ?>>Janda</option>
                                <option <?php if($data_detail['dd_status_pernikahan'] == 'Duda'){ echo 'selected'; }; ?>>Duda</option>
                              </select>
                            </div>
                            </br>

                            <div class="form-group">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col control-label">Golongan Darah
                              
                            </label>
                              <select name="dd_gol_darah" class="form-control">
                                <option value="">-- Pilih --</option>
                                <option <?php if($data_detail['dd_gol_darah'] == 'A'){ echo 'selected'; }; ?>>A</option>
                                <option <?php if($data_detail['dd_gol_darah'] == 'B'){ echo 'selected'; }; ?>>B</option>
                                <option <?php if($data_detail['dd_gol_darah'] == 'AB'){ echo 'selected'; }; ?>>AB</option>
                                <option <?php if($data_detail['dd_gol_darah'] == 'O'){ echo 'selected'; }; ?>>O</option>
                              </select>
                            </div>
                            </br>

                            <div class="form-group">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col control-label">Agama
                              
                            </label>
                              <select name="dd_agama" class="form-control">
                                <option value="">-- Pilih Agama --</option>
                                <option <?php if($data_detail['dd_agama'] == 'Islam'){ echo 'selected'; }; ?>>Islam</option>
                                <option <?php if($data_detail['dd_agama'] == 'Kristen'){ echo 'selected'; }; ?>>Kristen</option>
                                <option <?php if($data_detail['dd_agama'] == 'Khatolik'){ echo 'selected'; }; ?>>Khatolik</option>
                                <option <?php if($data_detail['dd_agama'] == 'Budha'){ echo 'selected'; }; ?>>Budha</option>
                                <option <?php if($data_detail['dd_agama'] == 'Hindu'){ echo 'selected'; }; ?>>Hindu</option>
                                <option <?php if($data_detail['dd_agama'] == 'Khong Huchu'){ echo 'selected'; }; ?>>Khong Huchu</option>
                              </select>
                            </div>
                            </br>

                            <div class="form-group">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col control-label">Tinggi Badan
                              
                            </label>
                              <input type="text" name="dd_tinggi_badan" class="form-control" value="<?php echo $data_detail['dd_tinggi_badan'];?>">
                            </div>
                            </br>

                            <div class="form-group">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col control-label">Berat Badan
                              
                            </label>
                             <input type="text" name="dd_berat_badan" class="form-control" value="<?php echo $data_detail['dd_berat_badan'];?>">
                           </div>
                            </br>

                            <div class="form-group">
                              &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                              <label class="col control-label">Kendaraan 
                                                             
                              </label>
                                  <input type="radio" name="dd_tempat_tinggal" onclick="return false;" value="Milik Sendiri" <?php echo ($data_detail['dd_tempat_tinggal'] =='Milik Sendiri')?:'' ?>> Milik Sendiri
                                  <input type="radio" name="dd_tempat_tinggal" onclick="return false;" value="Milik Orang Tua" <?php echo ($data_detail['dd_tempat_tinggal'] =='Milik Orang Tua')?:'' ?>> Milik Orang Tua
                                  <input type="radio" name="dd_tempat_tinggal" onclick="return false;" value="Sewa" <?php echo ($data_detail['dd_tempat_tinggal'] =='Sewa')?:'' ?>> Sewa
                                  <input type="radio" name="dd_tempat_tinggal" onclick="return false;" value="Kost" <?php echo ($data_detail['dd_tempat_tinggal'] =='Kost')?:'' ?>> Kost
                            </div>
                            </br>

                            <div class="form-group">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col control-label">Kewarganegaraan 
                                              
                            </label>
                              <input type="radio" name="dd_kewarganegaraan" onclick="return false;" value="WNI" <?php echo ($data_detail['dd_kewarganegaraan'] =='WNI')?'checked':'' ?>> WNI
                              <input type="radio" name="dd_kewarganegaraan" onclick="return false;" value="WNA" <?php echo ($data_detail['dd_kewarganegaraan'] =='WNA')?'checked':'' ?>> WNA
                            </div>
                            </br>

                            <div class="form-group">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col control-label">Alamat Sesuai KTP
                              
                            </label>
                              <textarea name="dd_alamat_ktp" class="form-control" rows="5" ><?php echo $data_detail['dd_alamat_ktp'];?></textarea>
                            </div>
                            </br>

                            <div class="form-group">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col control-label">No. Telepon / HP
                            </label>
                              <input type="text" name="dd_no_telp" onkeypress="return Angka(event)" class="form-control" value="<?php echo $data_detail['dd_no_telp'];?>" >
                            </div>
                            </br>

                            <div class="form-group">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col control-label">Email
                              
                            </label>
                              <input type="email" class="form-control" name="dd_email" aria-describedby="emailHelp" value="<?php echo $data_detail['dd_email'];?>">
                            </div>
                            </br>

                            <div class="form-group">
                             &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                             <label class="col control-label">Alamat Domisili
                              
                            </label>
                              <textarea name="dd_alamat_domisili" class="form-control" rows="5" ><?php echo $data_detail['dd_alamat_domisili'];?></textarea>
                            </div>
      </div>  
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Save changes</button>
      </form>
      </div>
    </div>
  </div>
</div>




<div class="panel-body">
                                            <h1 class="texr-dark">DATA KELUARGA</h1>
                                          <div class="caption">
                                            &emsp;&emsp;&emsp;

                                            <br>
                                           
                                            <b><u>DATA SUAMI / ISTRI</b></u>
                                          </div>
                                        </br>

                                     

                                      <div class="form-row">
                                        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                        <label class="col-md-2 control-label">Nama Lengkap

                                        </label>
                                        <div class="col-md-4">   
                                        <?php
                                          if ($data_keluarga == '0') { ?>
                                            <input type="text" name="dk_nama_lengkap_keluarga" class="form-control" value="" readonly>
                                        <?php }
                                          else{ ?>
                                             <input type="text" name="dk_nama_lengkap_keluarga" class="form-control" value="<?php echo $data_keluarga->dk_nama_lengkap_keluarga;?>" readonly>
                                        <?php }
                                        ?>        
                                        </div>
                                      </div>
                                    </br>

                                    <div class="form-row">
                                      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                      <label class="col-md-2 control-label">No. KTP

                                      </label>
                                      <div class="col-md-2">
                                      <?php
                                        if ($data_keluarga == '0') { ?>
                                          <input type="text" name="dk_no_ktp_keluarga" class="form-control" value="" readonly>
                                      <?php }
                                        else{ ?>
                                          <input type="text" name="dk_no_ktp_keluarga" onkeypress="return Angka(event)" class="form-control" maxlength="16" minlength="16" value="<?php echo $data_keluarga->dk_no_ktp_keluarga;?>" readonly>
                                      <?php }
                                      ?>
                                      </div>
                                    </div>
                                  </br>

                                  <div class="form-row">
                                   &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                   <label class="col-md-2 control-label">Tanggal Lahir

                                   </label>
                                   <div class="col-md-2">
                                    <?php
                                      if ($data_keluarga == '0') { ?>
                                        <input type="text" name="dk_tanggal_lahir_keluarga" class="form-control" value="" readonly>
                                    <?php }
                                      else{ ?>
                                        <input type="date" name="dk_tanggal_lahir_keluarga" class="form-control" value="<?php echo $data_keluarga->dk_tanggal_lahir_keluarga;?>" readonly>
                                    <?php }
                                    ?>
                                  </div>
                                </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Tempat Lahir

                               </label>
                               <div class="col-md-3">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_tempat_lahir_keluarga" class="form-control" value="" readonly>
                                <?php }
                                  else{ ?>
                                    <input type="text" name="dk_tempat_lahir_keluarga" class="form-control" value="<?php echo $data_keluarga->dk_tempat_lahir_keluarga;?>" readonly>
                                <?php }
                                ?>
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Golongan Darah

                               </label>
                               <div class="col-md-1">

                                <select name="dk_gol_darah_keluarga" class="form-control" disabled="true">
                                  <option value="">-- Pilih --</option>
                                  <option <?php if($data_keluarga->dk_gol_darah_keluarga == 'A'){ echo 'selected'; }; ?>>A</option>
                                  <option <?php if($data_keluarga->dk_gol_darah_keluarga == 'B'){ echo 'selected'; }; ?>>B</option>
                                  <option <?php if($data_keluarga->dk_gol_darah_keluarga == 'AB'){ echo 'selected'; }; ?>>AB</option>
                                  <option <?php if($data_keluarga->dk_gol_darah_keluarga == 'O'){ echo 'selected'; }; ?>>O</option>
                                </select>
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Agama

                               </label>
                               <div class="col-md-2">
                                <select name="dk_agama_keluarga" class="form-control" disabled="true">
                                  <option value="">-- Pilih Agama --</option>
                                  <option <?php if($data_keluarga->dk_agama_keluarga == 'Islam'){ echo 'selected'; }; ?>>Islam</option>
                                  <option <?php if($data_keluarga->dk_agama_keluarga == 'Kristen'){ echo 'selected'; }; ?>>Kristen</option>
                                  <option <?php if($data_keluarga->dk_agama_keluarga == 'Khatolik'){ echo 'selected'; }; ?>>Khatolik</option>
                                  <option <?php if($data_keluarga->dk_agama_keluarga == 'Budha'){ echo 'selected'; }; ?>>Budha</option>
                                  <option <?php if($data_keluarga->dk_agama_keluarga == 'Hindu'){ echo 'selected'; }; ?>>Hindu</option>
                                  <option <?php if($data_keluarga->dk_agama_keluarga == 'Khong Huchu'){ echo 'selected'; }; ?>>Khong Huchu</option>
                                </select>
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Kewarganegaraan 

                               </label>
                               <div class="col-md-3">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="radio" name="dk_kewarganegaraan_keluarga" onclick="return false;" value="WNI"> WNI
                                    <input type="radio" name="dk_kewarganegaraan_keluarga" onclick="return false;" value="WNA"> WNA
                                <?php }
                                  else{ ?>
                                    <input type="radio" name="dk_kewarganegaraan_keluarga" onclick="return false;" value="WNI" <?php echo ($data_keluarga->dk_kewarganegaraan_keluarga =='WNI')?'checked':'' ?>> WNI
                                    <input type="radio" name="dk_kewarganegaraan_keluarga" onclick="return false;" value="WNA" <?php echo ($data_keluarga->dk_kewarganegaraan_keluarga =='WNA')?'checked':'' ?>> WNA
                                <?php }
                                ?>  
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Pendidikan Terakhir

                               </label>
                               <div class="col-md-2">
                                <select name="dk_pendidikan_keluarga" class="form-control" disabled="true">
                                  <option value="">-- Pilih Pendidikan --</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_keluarga == 'SD'){ echo 'selected'; }; ?>>SD</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_keluarga == 'SMP/MTS'){ echo 'selected'; }; ?>>SMP/MTS</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_keluarga == 'SMK/SMA/MA'){ echo 'selected'; }; ?>>SMK/SMA/MA</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_keluarga == 'S1'){ echo 'selected'; }; ?>>S1</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_keluarga == 'S2'){ echo 'selected'; }; ?>>S2</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_keluarga == 'S3'){ echo 'selected'; }; ?>>S3</option>
                                </select>
                              </div>
                              </div>
                              <hr>

                              <div class="caption">
                               &emsp;&emsp;&emsp;
                               <b><u>DATA ANAK</b></u>
                              </div>
                              <div class="input-group control-group after-add-more">
                                <table class="table table-bordered" id="dynamic_field_anak">
                                  <tr>
                                    <th> Anak Ke </th>
                                    <th> Nama Lengkap </th>
                                    <th> No. KTP</th>
                                    <th> Tanggal Lahir </th>
                                    <th> Tempat Lahir </th>
                                    <th> Golongan Darah </th>
                                    <th> Agama </th>
                                    <th> Pendidikan Terakhir </th>
                                  </tr>
                                  <tr>
                                    <?php 
                                    foreach($data_keluarga_anak as $u){ 
                                    ?>
                                    <td>
                                      <?php echo $u['dka_urutan_anak'] ?>
                                    </td>
                                    <td>
                                      <?php echo $u['dka_nama_anak']?>
                                    </td>
                                    <td>
                                      <?php echo $u['dka_no_ktp_anak']?>
                                    </td>
                                    <?php
                                      if ($u['dka_tanggal_lahir_anak']== '0000-00-00') { ?>
                                        <td></td>
                                    <?php }
                                      else{ ?>
                                        <td><?php echo $u['dka_tanggal_lahir_anak']?></td>
                                    <?php }
                                    ?>
                                    <td>
                                     <?php echo $u['dka_tempat_lahir_anak']?>
                                    </td>
                                    <?php if($u['dka_gol_darah_anak'] == 'A')
                                      {?> <td> A </td> <?php }
                                    else if($u['dka_gol_darah_anak'] == 'B')
                                      { ?> <td> B </td> <?php }
                                    else if($u['dka_gol_darah_anak'] == 'AB')
                                      { ?> <td> AB </td> <?php }
                                    else if($u['dka_gol_darah_anak'] == 'O')
                                      { ?> <td> O </td> <?php }  
                                    else { ?> <td></td> <?php } ?>
                                    
                                    <?php if($u['dka_agama_anak'] == 'Islam')
                                      {?> <td> Islam </td> <?php }
                                    else if($u['dka_agama_anak'] == 'Kristen')
                                      { ?> <td> Kristen </td> <?php }
                                    else if($u['dka_agama_anak'] == 'Khatolik')
                                      { ?> <td> Khatolik </td> <?php }
                                    else if($u['dka_agama_anak'] == 'Budha')
                                      { ?> <td> Budha </td> <?php }
                                    else if($u['dka_agama_anak'] == 'Hindu')
                                      { ?> <td> Hindu </td> <?php }
                                    else if($u['dka_agama_anak'] == 'Khong Huchu')
                                      { ?> <td> Khong Huchu </td> <?php }
                                    else { ?> <td></td> <?php } ?>

                                    <?php if($u['dka_pendidikan_anak'] == 'SD')
                                      {?> <td> SD </td> <?php }
                                    else if($u['dka_pendidikan_anak'] == 'SMP/MTS')
                                      { ?> <td> SMP/MTS </td> <?php }
                                    else if($u['dka_pendidikan_anak'] == 'SMK/SMA/MA')
                                      { ?> <td> SMK/SMA/MA </td> <?php }
                                    else if($u['dka_pendidikan_anak'] == 'S1')
                                      { ?> <td> S1 </td> <?php }
                                    else if($u['dka_pendidikan_anak'] == 'S2')
                                      { ?> <td> S2 </td> <?php }
                                    else if($u['dka_pendidikan_anak'] == 'S3')
                                      { ?> <td> S3 </td> <?php }
                                    else { ?> <td></td> <?php } ?>
                                  </tr>
                                  <?php } ?>
                                </table>
                                <hr>
                                </div>
                                <div class="caption">
                                 &emsp;&emsp;&emsp; 
                                 <b><u>SUSUNAN KELUARGA</b></u>
                                 <br>
                                 <br>
                                 <ul>
                                        <li>
                              <b><u>AYAH</b></u>
                                        
                                        </li>
                                 </ul>
                               </div>
                              </br>


                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nama Ayah Kandung

                               </label>
                               <div class="col-md-4">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_nama_ayah" class="form-control" value="" readonly>
                                <?php }
                                  else{ ?>
                                     <input type="text" name="dk_nama_ayah" class="form-control" value="<?php echo $data_keluarga->dk_nama_ayah;?>" readonly>
                                <?php }
                                ?>  
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Tanggal Lahir

                               </label>
                               <div class="col-md-2">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_tanggal_lahir_ayah" class="form-control" value="" readonly>
                                <?php }
                                  else{ ?>
                                     <input type="date" name="dk_tanggal_lahir_ayah" class="form-control" value="<?php echo $data_keluarga->dk_tanggal_lahir_ayah;?>" readonly>
                                <?php }
                                ?>   
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Tempat Lahir

                               </label>
                               <div class="col-md-3">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_tempat_lahir_ayah" class="form-control" value="" readonly>
                                <?php }
                                  else{ ?>
                                     <input type="text" name="dk_tempat_lahir_ayah" class="form-control" value="<?php echo $data_keluarga->dk_tempat_lahir_ayah;?>" readonly>
                                <?php }
                                ?>
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Jenis Kelamin 

                               </label>
                               <div class="col-md-4">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="radio" name="dk_jenis_kelamin_ayah" onclick="return false;" value="Laki - Laki"> Laki - Laki
                                    <input type="radio" name="dk_jenis_kelamin_ayah" onclick="return false;" value="Perempuan"> Perempuan
                                <?php }
                                  else{ ?>
                                    <input type="radio" name="dk_jenis_kelamin_ayah" onclick="return false;" value="Laki - Laki" <?php echo ($data_keluarga->dk_jenis_kelamin_ayah =='Laki - Laki')?'checked':'' ?>> Laki - Laki
                                    <input type="radio" name="dk_jenis_kelamin_ayah" onclick="return false;" value="Perempuan" <?php echo ($data_keluarga->dk_jenis_kelamin_ayah =='Perempuan')?'checked':'' ?>> Perempuan
                                <?php }
                                ?>
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Pekerjaan

                               </label>
                               <div class="col-md-3">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_pekerjaan_ayah" class="form-control" value="" readonly>
                                <?php }
                                  else{ ?>
                                     <input type="text" name="dk_pekerjaan_ayah" class="form-control" value="<?php echo $data_keluarga->dk_pekerjaan_ayah;?>" readonly>
                                <?php }
                                ?>
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Pendidikan Terakhir

                               </label>
                               <div class="col-md-2">
                                <select name="dk_pendidikan_ayah" class="form-control" disabled="true">
                                  <option value="">-- Pilih Pendidikan --</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ayah == 'SD'){ echo 'selected'; }; ?>>SD</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ayah == 'SMP/'){ echo 'selected'; }; ?>>SMP/MTS</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ayah == 'SMK/SMA/MA'){ echo 'selected'; }; ?>>SMK/SMA/MA</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ayah == 'S1'){ echo 'selected'; }; ?>>S1</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ayah == 'S2'){ echo 'selected'; }; ?>>S2</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ayah == 'S3'){ echo 'selected'; }; ?>>S3</option>
                                </select>
                              </div>
                              </div>

                              <ul>
                                <li><b> IBU </b></li>
                              </ul>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nama Ibu Kandung

                               </label>
                               <div class="col-md-4">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_nama_ibu" class="form-control" value="" readonly>
                                <?php }
                                  else{ ?>
                                     <input type="text" name="dk_nama_ibu" class="form-control" value="<?php echo $data_keluarga->dk_nama_ibu;?>" readonly>
                                <?php }
                                ?> 
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Tanggal Lahir

                               </label>
                               <div class="col-md-2">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_tanggal_lahir_ibu" class="form-control" value="" readonly>
                                <?php }
                                  else{ ?>
                                     <input type="date" name="dk_tanggal_lahir_ibu" class="form-control" value="<?php echo $data_keluarga->dk_tanggal_lahir_ibu;?>" readonly>
                                <?php }
                                ?>  
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Tempat Lahir

                               </label>
                               <div class="col-md-3">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_tempat_lahir_ibu" class="form-control" value="" readonly>
                                <?php }
                                  else{ ?>
                                     <input type="text" name="dk_tempat_lahir_ibu" class="form-control" value="<?php echo $data_keluarga->dk_tempat_lahir_ibu;?>" readonly>
                                <?php }
                                ?>  
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Jenis Kelamin 

                               </label>
                               <div class="col-md-4">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="radio" name="dk_jenis_kelamin_ibu" onclick="return false;" value="Laki - Laki"> Laki - Laki
                                    <input type="radio" name="dk_jenis_kelamin_ibu" onclick="return false;" value="Perempuan"> Perempuan
                                <?php }
                                  else{ ?>
                                    <input type="radio" name="dk_jenis_kelamin_ibu" onclick="return false;" value="Laki - Laki" <?php echo ($data_keluarga->dk_jenis_kelamin_ibu =='Laki - Laki')?'checked':'' ?>> Laki - Laki
                                    <input type="radio" name="dk_jenis_kelamin_ibu" onclick="return false;" value="Perempuan" <?php echo ($data_keluarga->dk_jenis_kelamin_ibu =='Perempuan')?'checked':'' ?>> Perempuan
                                <?php }
                                ?>
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Pekerjaan

                               </label>
                               <div class="col-md-3">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_pekerjaan_ibu" class="form-control" value="" readonly>
                                <?php }
                                  else{ ?>
                                     <input type="text" name="dk_pekerjaan_ibu" class="form-control" value="<?php echo $data_keluarga->dk_pekerjaan_ibu;?>" readonly>
                                <?php }
                                ?>
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Pendidikan Terakhir

                               </label>
                               <div class="col-md-2">
                                <select name="dk_pendidikan_ibu" class="form-control" disabled="true">
                                  <option value="">-- Pilih Pendidikan --</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ibu == 'SD'){ echo 'selected'; }; ?>>SD</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ibu == 'SMP/MTS'){ echo 'selected'; }; ?>>SMP/MTS</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ibu == 'SMK/SMA/MA'){ echo 'selected'; }; ?>>SMK/SMA/MA</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ibu == 'S1'){ echo 'selected'; }; ?>>S1</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ibu == 'S2'){ echo 'selected'; }; ?>>S2</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ibu == 'S3'){ echo 'selected'; }; ?>>S3</option>
                                </select>
                              </div>
                              </div>
                              <hr>

                              <ul>
                                <li><b> SAUDARA </b></li>
                              </ul>

                              <table class="table table-bordered" id="dynamic_field_saudara">
                                <tr>
                                  <th> Saudara Ke</th>
                                  <th> Nama Lengkap </th>
                                  <th> Tanggal Lahir </th>
                                  <th> Jenis Kelamin </th>
                                  <th> Pekerjaan </th>
                                  <th> Pendidikan Terakhir </th>
                                </tr>
                                <tr>
                                  <?php 
                                    foreach($data_keluarga_saudara as $u){ 
                                    ?>
                                  <td>
                                     <?php echo $u['dks_urutan_saudara'] ?>
                                  </td>
                                  <td>
                                     <?php echo $u['dks_nama_saudara'] ?>
                                  </td>
                                  <td>
                                   <?php echo $u['dks_tanggal_lahir_saudara'] ?>
                                  </td>
                                  <?php 
                                    if($u['dks_jenis_kelamin_saudara'] == 'Laki - Laki')
                                      {?> <td> Laki - Laki </td> <?php }
                                    else { ?> <td> Perempuan </td> <?php } ?>
                                  <td>
                                  <?php echo $u['dks_pekerjaan_saudara'] ?>
                                  </td>
                                  <?php 
                                  if($u['dks_pendidikan_saudara'] == 'SD')
                                    {?> <td> SD </td> <?php }
                                  else if($u['dks_pendidikan_saudara'] == 'SMP/MTS')
                                    { ?> <td> SMP/MTS </td> <?php }
                                  else if($u['dks_pendidikan_saudara'] == 'SMK/SMA/MA')
                                    { ?> <td> SMK/SMA/MA </td> <?php }
                                  else if($u['dks_pendidikan_saudara'] == 'S1')
                                    { ?> <td> S1 </td> <?php }
                                  else if($u['dks_pendidikan_saudara'] == 'S2')
                                    { ?> <td> S2 </td> <?php }
                                  else { ?> <td> S3 </td> <?php } ?>
                                </tr>
                                  <?php
                                  }
                                  ?>
                              </table>
                              <hr>
                              </br>
</div>
                              <div class="caption">
                                &emsp;&emsp;&emsp;
                                <b><u>KONTAK DARURAT</b></u>
                              </div>
                              </br>
                              <div class="form-row ">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nama Lengkap

                                </label>
                                <div class="col-md-4">
                                  <input type="text" name="dkd_nama_kontak_darurat" class="form-control" value="<?= $data_keluarga_darurat['dkd_nama_kontak_darurat'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">No. Telp / Hp

                                </label>
                                <div class="col-md-4">
                                  <input type="text" name="dkd_nohp_kontak_darurat" onkeypress="return Angka(event)" class="form-control" value="<?= $data_keluarga_darurat['dkd_nohp_kontak_darurat'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label" for="alamat_darurat">Alamat

                                </label>
                                <div class="col-md-5">
                                  <textarea name="dkd_alamat_kontak_darurat" class="form-control" rows="5" readonly ><?php echo $data_keluarga_darurat['dkd_alamat_kontak_darurat'];?></textarea>
                                </div>
                              </div>





            </div>
            </div>
            <div class="form-actions">
                                <div class="row">
                                  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                  <div class="col-md-offset-1 col-md-3">
                                  <button type="button" class="btn btn-primary mt-5" data-toggle="modal" data-target="#data-keluarga">
                                          <i class="fa fa-pencil-square-o"></i>
                                            Edit 
                                          </button>
                                  </div>
                                </div>
                              </div>


            <div class="modal fade" id="data-keluarga" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                              <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Edit data keluarga</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  <div class="modal-body">
                                  <form method="post" action="edit_keluarga">
                                 
                                               
                                  <b><u>DATA SUAMI / ISTRI</b></u>
                                          </div>
                                        </br>

                                        <div class="form-row">
                                         &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;
                                         <div class="col-md-4">
                                        <input type="hidden" name="dk_id" readonly="readonly" value="<?=  $data_keluarga->dk_id?>">
                                        <input type="hidden" name="dkd_id" readonly="readonly" value="<?= $data_keluarga_darurat['dkd_id'];?>">
                                        <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_keluarga" value="<?= $data_keluarga->di_no_ktp;?>">
                                        </div>
                                      </div>

                                      <div class="form-row">
                                        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                        <label class="col-md-2 control-label">Nama Lengkap

                                        </label>
                                        <div class="col-md-4">   
                                        <?php
                                          if ($data_keluarga == '0') { ?>
                                            <input type="text" name="dk_nama_lengkap_keluarga" class="form-control" value="" >
                                        <?php }
                                          else{ ?>
                                             <input type="text" name="dk_nama_lengkap_keluarga" class="form-control" value="<?php echo $data_keluarga->dk_nama_lengkap_keluarga;?>" >
                                        <?php }
                                        ?>        
                                        </div>
                                      </div>
                                    </br>

                                    <div class="form-row">
                                      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                      <label class="col-md-2 control-label">No. KTP

                                      </label>
                                      <div class="col-md-2">
                                      <?php
                                        if ($data_keluarga == '0') { ?>
                                          <input type="text" name="dk_no_ktp_keluarga" class="form-control" value="" >
                                      <?php }
                                        else{ ?>
                                          <input type="text" name="dk_no_ktp_keluarga" onkeypress="return Angka(event)" class="form-control" maxlength="16" minlength="16" value="<?php echo $data_keluarga->dk_no_ktp_keluarga;?>" >
                                      <?php }
                                      ?>
                                      </div>
                                    </div>
                                  </br>

                                  <div class="form-row">
                                   &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                   <label class="col-md-2 control-label">Tanggal Lahir

                                   </label>
                                   <div class="col-md-2">
                                    <?php
                                      if ($data_keluarga == '0') { ?>
                                        <input type="text" name="dk_tanggal_lahir_keluarga" class="form-control" value="" >
                                    <?php }
                                      else{ ?>
                                        <input type="date" name="dk_tanggal_lahir_keluarga" class="form-control" value="<?php echo $data_keluarga->dk_tanggal_lahir_keluarga;?>" >
                                    <?php }
                                    ?>
                                  </div>
                                </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Tempat Lahir

                               </label>
                               <div class="col-md-3">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_tempat_lahir_keluarga" class="form-control" value="" >
                                <?php }
                                  else{ ?>
                                    <input type="text" name="dk_tempat_lahir_keluarga" class="form-control" value="<?php echo $data_keluarga->dk_tempat_lahir_keluarga;?>" >
                                <?php }
                                ?>
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Golongan Darah

                               </label>
                               <div class="col-md-1">

                                <select name="dk_gol_darah_keluarga" class="form-control" >
                                  <option value="">-- Pilih --</option>
                                  <option <?php if($data_keluarga->dk_gol_darah_keluarga == 'A'){ echo 'selected'; }; ?>>A</option>
                                  <option <?php if($data_keluarga->dk_gol_darah_keluarga == 'B'){ echo 'selected'; }; ?>>B</option>
                                  <option <?php if($data_keluarga->dk_gol_darah_keluarga == 'AB'){ echo 'selected'; }; ?>>AB</option>
                                  <option <?php if($data_keluarga->dk_gol_darah_keluarga == 'O'){ echo 'selected'; }; ?>>O</option>
                                </select>
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Agama

                               </label>
                               <div class="col-md-2">
                                <select name="dk_agama_keluarga" class="form-control" >
                                  <option value="">-- Pilih Agama --</option>
                                  <option <?php if($data_keluarga->dk_agama_keluarga == 'Islam'){ echo 'selected'; }; ?>>Islam</option>
                                  <option <?php if($data_keluarga->dk_agama_keluarga == 'Kristen'){ echo 'selected'; }; ?>>Kristen</option>
                                  <option <?php if($data_keluarga->dk_agama_keluarga == 'Khatolik'){ echo 'selected'; }; ?>>Khatolik</option>
                                  <option <?php if($data_keluarga->dk_agama_keluarga == 'Budha'){ echo 'selected'; }; ?>>Budha</option>
                                  <option <?php if($data_keluarga->dk_agama_keluarga == 'Hindu'){ echo 'selected'; }; ?>>Hindu</option>
                                  <option <?php if($data_keluarga->dk_agama_keluarga == 'Khong Huchu'){ echo 'selected'; }; ?>>Khong Huchu</option>
                                </select>
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Kewarganegaraan 

                               </label>
                               <div class="col-md-3">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="radio" name="dk_kewarganegaraan_keluarga" onclick="return true;" value="WNI"> WNI
                                    <input type="radio" name="dk_kewarganegaraan_keluarga" onclick="return true;" value="WNA"> WNA
                                <?php }
                                  else{ ?>
                                    <input type="radio" name="dk_kewarganegaraan_keluarga" onclick="return true;" value="WNI" <?php echo ($data_keluarga->dk_kewarganegaraan_keluarga =='WNI')?'checked':'' ?>> WNI
                                    <input type="radio" name="dk_kewarganegaraan_keluarga" onclick="return true;" value="WNA" <?php echo ($data_keluarga->dk_kewarganegaraan_keluarga =='WNA')?'checked':'' ?>> WNA
                                <?php }
                                ?>  
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Pendidikan Terakhir

                               </label>
                               <div class="col-md-2">
                                <select name="dk_pendidikan_keluarga" class="form-control" >
                                  <option value="">-- Pilih Pendidikan --</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_keluarga == 'SD'){ echo 'selected'; }; ?>>SD</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_keluarga == 'SMP/MTS'){ echo 'selected'; }; ?>>SMP/MTS</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_keluarga == 'SMK/SMA/MA'){ echo 'selected'; }; ?>>SMK/SMA/MA</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_keluarga == 'S1'){ echo 'selected'; }; ?>>S1</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_keluarga == 'S2'){ echo 'selected'; }; ?>>S2</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_keluarga == 'S3'){ echo 'selected'; }; ?>>S3</option>
                                </select>
                              </div>
                              </div>
                              <hr>

                              <div class="caption">
                               &emsp;&emsp;&emsp;
                               <b><u>DATA ANAK</b></u>
                              </div>
                              <div class="input-group control-group after-add-more">
                                <table class="table table-bordered" id="dynamic_field_anak">
                                  <tr>
                                    <th> Anak Ke </th>
                                    <th> Nama Lengkap </th>
                                    <th> No. KTP</th>
                                    <th> Tanggal Lahir </th>
                                    <th> Tempat Lahir </th>
                                    <th> Golongan Darah </th>
                                    <th> Agama </th>
                                    <th> Pendidikan Terakhir </th>
                                  </tr>
                                  <tr>
                                    <?php 
                                    foreach($data_keluarga_anak as $u){ 
                                    ?>
                                    <td>
                                      <?php echo $u['dka_urutan_anak'] ?>
                                    </td>
                                    <td>
                                      <?php echo $u['dka_nama_anak']?>
                                    </td>
                                    <td>
                                      <?php echo $u['dka_no_ktp_anak']?>
                                    </td>
                                    <?php
                                      if ($u['dka_tanggal_lahir_anak']== '0000-00-00') { ?>
                                        <td></td>
                                    <?php }
                                      else{ ?>
                                        <td><?php echo $u['dka_tanggal_lahir_anak']?></td>
                                    <?php }
                                    ?>
                                    <td>
                                     <?php echo $u['dka_tempat_lahir_anak']?>
                                    </td>
                                    <?php if($u['dka_gol_darah_anak'] == 'A')
                                      {?> <td> A </td> <?php }
                                    else if($u['dka_gol_darah_anak'] == 'B')
                                      { ?> <td> B </td> <?php }
                                    else if($u['dka_gol_darah_anak'] == 'AB')
                                      { ?> <td> AB </td> <?php }
                                    else if($u['dka_gol_darah_anak'] == 'O')
                                      { ?> <td> O </td> <?php }  
                                    else { ?> <td></td> <?php } ?>
                                    
                                    <?php if($u['dka_agama_anak'] == 'Islam')
                                      {?> <td> Islam </td> <?php }
                                    else if($u['dka_agama_anak'] == 'Kristen')
                                      { ?> <td> Kristen </td> <?php }
                                    else if($u['dka_agama_anak'] == 'Khatolik')
                                      { ?> <td> Khatolik </td> <?php }
                                    else if($u['dka_agama_anak'] == 'Budha')
                                      { ?> <td> Budha </td> <?php }
                                    else if($u['dka_agama_anak'] == 'Hindu')
                                      { ?> <td> Hindu </td> <?php }
                                    else if($u['dka_agama_anak'] == 'Khong Huchu')
                                      { ?> <td> Khong Huchu </td> <?php }
                                    else { ?> <td></td> <?php } ?>

                                    <?php if($u['dka_pendidikan_anak'] == 'SD')
                                      {?> <td> SD </td> <?php }
                                    else if($u['dka_pendidikan_anak'] == 'SMP/MTS')
                                      { ?> <td> SMP/MTS </td> <?php }
                                    else if($u['dka_pendidikan_anak'] == 'SMK/SMA/MA')
                                      { ?> <td> SMK/SMA/MA </td> <?php }
                                    else if($u['dka_pendidikan_anak'] == 'S1')
                                      { ?> <td> S1 </td> <?php }
                                    else if($u['dka_pendidikan_anak'] == 'S2')
                                      { ?> <td> S2 </td> <?php }
                                    else if($u['dka_pendidikan_anak'] == 'S3')
                                      { ?> <td> S3 </td> <?php }
                                    else { ?> <td></td> <?php } ?>
                                  </tr>
                                  <?php } ?>
                                </table>
                                <hr>
                                </div>
                                <div class="caption">
                                 &emsp;&emsp;&emsp; 
                                 <b><u>SUSUNAN KELUARGA</b></u>
                                 <br>
                                 <br>
                                 <ul>
                                        <li>
                              <b><u>AYAH</b></u>
                                        
                                        </li>
                                 </ul>
                               </div>
                              </br>


                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nama Ayah Kandung

                               </label>
                               <div class="col-md-4">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_nama_ayah" class="form-control" value="" >
                                <?php }
                                  else{ ?>
                                     <input type="text" name="dk_nama_ayah" class="form-control" value="<?php echo $data_keluarga->dk_nama_ayah;?>" >
                                <?php }
                                ?>  
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Tanggal Lahir

                               </label>
                               <div class="col-md-2">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_tanggal_lahir_ayah" class="form-control" value="" >
                                <?php }
                                  else{ ?>
                                     <input type="date" name="dk_tanggal_lahir_ayah" class="form-control" value="<?php echo $data_keluarga->dk_tanggal_lahir_ayah;?>" >
                                <?php }
                                ?>   
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Tempat Lahir

                               </label>
                               <div class="col-md-3">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_tempat_lahir_ayah" class="form-control" value="" >
                                <?php }
                                  else{ ?>
                                     <input type="text" name="dk_tempat_lahir_ayah" class="form-control" value="<?php echo $data_keluarga->dk_tempat_lahir_ayah;?>" >
                                <?php }
                                ?>
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Jenis Kelamin 

                               </label>
                               <div class="col-md-4">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="radio" name="dk_jenis_kelamin_ayah" onclick="return true;" value="Laki - Laki"> Laki - Laki
                                    <input type="radio" name="dk_jenis_kelamin_ayah" onclick="return truealse;" value="Perempuan"> Perempuan
                                <?php }
                                  else{ ?>
                                    <input type="radio" name="dk_jenis_kelamin_ayah" onclick="return true;" value="Laki - Laki" <?php echo ($data_keluarga->dk_jenis_kelamin_ayah =='Laki - Laki')?'checked':'' ?>> Laki - Laki
                                    <input type="radio" name="dk_jenis_kelamin_ayah" onclick="return true;" value="Perempuan" <?php echo ($data_keluarga->dk_jenis_kelamin_ayah =='Perempuan')?'checked':'' ?>> Perempuan
                                <?php }
                                ?>
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Pekerjaan

                               </label>
                               <div class="col-md-3">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_pekerjaan_ayah" class="form-control" value="" >
                                <?php }
                                  else{ ?>
                                     <input type="text" name="dk_pekerjaan_ayah" class="form-control" value="<?php echo $data_keluarga->dk_pekerjaan_ayah;?>" >
                                <?php }
                                ?>
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Pendidikan Terakhir

                               </label>
                               <div class="col-md-2">
                                <select name="dk_pendidikan_ayah" class="form-control" >
                                  <option value="">-- Pilih Pendidikan --</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ayah == 'SD'){ echo 'selected'; }; ?>>SD</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ayah == 'SMP/'){ echo 'selected'; }; ?>>SMP/MTS</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ayah == 'SMK/SMA/MA'){ echo 'selected'; }; ?>>SMK/SMA/MA</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ayah == 'S1'){ echo 'selected'; }; ?>>S1</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ayah == 'S2'){ echo 'selected'; }; ?>>S2</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ayah == 'S3'){ echo 'selected'; }; ?>>S3</option>
                                </select>
                              </div>
                              </div>
                              <ul>
                                <li><b> IBU </b></li>
                              </ul>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nama Ibu Kandung

                               </label>
                               <div class="col-md-4">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_nama_ibu" class="form-control" value="" readonly>
                                <?php }
                                  else{ ?>
                                     <input type="text" name="dk_nama_ibu" class="form-control" value="<?php echo $data_keluarga->dk_nama_ibu;?>" readonly>
                                <?php }
                                ?> 
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Tanggal Lahir

                               </label>
                               <div class="col-md-2">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_tanggal_lahir_ibu" class="form-control" value="" readonly>
                                <?php }
                                  else{ ?>
                                     <input type="date" name="dk_tanggal_lahir_ibu" class="form-control" value="<?php echo $data_keluarga->dk_tanggal_lahir_ibu;?>" readonly>
                                <?php }
                                ?>  
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Tempat Lahir

                               </label>
                               <div class="col-md-3">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_tempat_lahir_ibu" class="form-control" value="" readonly>
                                <?php }
                                  else{ ?>
                                     <input type="text" name="dk_tempat_lahir_ibu" class="form-control" value="<?php echo $data_keluarga->dk_tempat_lahir_ibu;?>" readonly>
                                <?php }
                                ?>  
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Jenis Kelamin 

                               </label>
                               <div class="col-md-4">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="radio" name="dk_jenis_kelamin_ibu" onclick="return false;" value="Laki - Laki"> Laki - Laki
                                    <input type="radio" name="dk_jenis_kelamin_ibu" onclick="return false;" value="Perempuan"> Perempuan
                                <?php }
                                  else{ ?>
                                    <input type="radio" name="dk_jenis_kelamin_ibu" onclick="return false;" value="Laki - Laki" <?php echo ($data_keluarga->dk_jenis_kelamin_ibu =='Laki - Laki')?'checked':'' ?>> Laki - Laki
                                    <input type="radio" name="dk_jenis_kelamin_ibu" onclick="return false;" value="Perempuan" <?php echo ($data_keluarga->dk_jenis_kelamin_ibu =='Perempuan')?'checked':'' ?>> Perempuan
                                <?php }
                                ?>
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Pekerjaan

                               </label>
                               <div class="col-md-3">
                                <?php
                                  if ($data_keluarga == '0') { ?>
                                    <input type="text" name="dk_pekerjaan_ibu" class="form-control" value="" readonly>
                                <?php }
                                  else{ ?>
                                     <input type="text" name="dk_pekerjaan_ibu" class="form-control" value="<?php echo $data_keluarga->dk_pekerjaan_ibu;?>" readonly>
                                <?php }
                                ?>
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Pendidikan Terakhir

                               </label>
                               <div class="col-md-2">
                                <select name="dk_pendidikan_ibu" class="form-control" disabled="true">
                                  <option value="">-- Pilih Pendidikan --</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ibu == 'SD'){ echo 'selected'; }; ?>>SD</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ibu == 'SMP/MTS'){ echo 'selected'; }; ?>>SMP/MTS</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ibu == 'SMK/SMA/MA'){ echo 'selected'; }; ?>>SMK/SMA/MA</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ibu == 'S1'){ echo 'selected'; }; ?>>S1</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ibu == 'S2'){ echo 'selected'; }; ?>>S2</option>
                                  <option <?php if($data_keluarga->dk_pendidikan_ibu == 'S3'){ echo 'selected'; }; ?>>S3</option>
                                </select>
                              </div>
                              </div>
                              <hr>

                              <ul>
                                <li><b> SAUDARA </b></li>
                              </ul>

                              <table class="table table-bordered" id="dynamic_field_saudara">
                                <tr>
                                  <th> Saudara Ke</th>
                                  <th> Nama Lengkap </th>
                                  <th> Tanggal Lahir </th>
                                  <th> Jenis Kelamin </th>
                                  <th> Pekerjaan </th>
                                  <th> Pendidikan Terakhir </th>
                                </tr>
                                <tr>
                                  <?php 
                                    foreach($data_keluarga_saudara as $u){ 
                                    ?>
                                  <td>
                                     <?php echo $u['dks_urutan_saudara'] ?>
                                  </td>
                                  <td>
                                     <?php echo $u['dks_nama_saudara'] ?>
                                  </td>
                                  <td>
                                   <?php echo $u['dks_tanggal_lahir_saudara'] ?>
                                  </td>
                                  <?php 
                                    if($u['dks_jenis_kelamin_saudara'] == 'Laki - Laki')
                                      {?> <td> Laki - Laki </td> <?php }
                                    else { ?> <td> Perempuan </td> <?php } ?>
                                  <td>
                                  <?php echo $u['dks_pekerjaan_saudara'] ?>
                                  </td>
                                  <?php 
                                  if($u['dks_pendidikan_saudara'] == 'SD')
                                    {?> <td> SD </td> <?php }
                                  else if($u['dks_pendidikan_saudara'] == 'SMP/MTS')
                                    { ?> <td> SMP/MTS </td> <?php }
                                  else if($u['dks_pendidikan_saudara'] == 'SMK/SMA/MA')
                                    { ?> <td> SMK/SMA/MA </td> <?php }
                                  else if($u['dks_pendidikan_saudara'] == 'S1')
                                    { ?> <td> S1 </td> <?php }
                                  else if($u['dks_pendidikan_saudara'] == 'S2')
                                    { ?> <td> S2 </td> <?php }
                                  else { ?> <td> S3 </td> <?php } ?>
                                </tr>
                                  <?php
                                  }
                                  ?>
                              </table>

                              <hr>
                              </br>
                              <div class="caption">
                                &emsp;&emsp;&emsp;
                                <b><u>KONTAK DARURAT</b></u>
                              </div>
                              </br>
                              <div class="form-row ">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nama Lengkap

                                </label>
                                <div class="col-md-4">
                                  <input type="text" name="dkd_nama_kontak_darurat" class="form-control" value="<?= $data_keluarga_darurat['dkd_nama_kontak_darurat'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">No. Telp / Hp

                                </label>
                                <div class="col-md-4">
                                  <input type="text" name="dkd_nohp_kontak_darurat" onkeypress="return Angka(event)" class="form-control" value="<?= $data_keluarga_darurat['dkd_nohp_kontak_darurat'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label" for="alamat_darurat">Alamat

                                </label>
                                <div class="col-md-5">
                                  <textarea name="dkd_alamat_kontak_darurat" class="form-control" rows="5" readonly ><?php echo $data_keluarga_darurat['dkd_alamat_kontak_darurat'];?></textarea>
                                </div>
                              </div>
                     

      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Save changes</button>
      </form>
      </div>
    </div>
  </div>
</div>

<div class="table-responsive">
                                      <table class="table table-bordered table-striped shadow pengalaman">
                                      </table>

                                      <table class="table table-bordered" id="dynamic_field_pengalaman">
                                       <div class="input-group control-group after-add-more">
                                        <thead>
                                          <tr role="row">
                                            <th rowspan="2">Nama Perusahaan</th>
                                            <th rowspan="2">Jabatan Awal</th>
                                            <th colspan="2" style="text-align: center;">Jabatan Awal</th>
                                            <th rowspan="2">Tugas dan Tanggung Jawab</th>
                                            <th rowspan="2">Jabatan Akhir</th>
                                            <th colspan="2"  style="text-align: center;">Jabatan Akhir</th>
                                            <th rowspan="2">Tugas dan Tanggung Jawab</th>
                                            <th rowspan="2">Tahun Keluar</th>
                                            <th rowspan="2">Alasan Keluar</th>
                                            <th rowspan="2">Gaji Terakhir</th>
                                            <th rowspan="2">Telp. Perusahaan</th>
                                            <th rowspan="2">Nama Atasan</th>
                                            <th rowspan="2">Telp. Atasan</th>
                                            <th rowspan="2">Upload Paklaring</th>
                                          </tr>
                                          <tr role="row">
                                            <th> Mulai </th>
                                            <th> Selesai </th>
                                            <th> Mulai </th>
                                            <th> Selesai </th>
                                          </tr>
                                        </thead>
                                        <tbody> 
                                          <tr>
                                            <?php
                                            foreach ($data_pengalaman_kerja as $u) {
                                              ?>
                                            <td>  
                                              <?php echo $u['dpk_nama_perusahaan'] ?>
                                            </td>
                                            <td>
                                              <?php echo $u['dpk_jabatan_awal'] ?>
                                            </td>
                                            <td>
                                               <?php echo $u['dpk_tanggal_mulai_awal'] ?>
                                            </td>
                                            <td> 
                                              <?php echo $u['dpk_tanggal_selesai_awal'] ?>
                                            </td>
                                            <td>
                                              <textarea style="width: 300px;" class="form-control" readonly><?php echo $u['dpk_tugas_tanggung_jawab_awal'] ?></textarea>
                                            </td>
                                            <td>
                                              <?php echo $u['dpk_jabatan_akhir'] ?>
                                            </td>
                                            <td>
                                              <?php echo $u['dpk_tanggal_mulai_akhir'] ?>
                                            </td>
                                            <td> 
                                              <?php echo $u['dpk_tanggal_selesai_akhir'] ?>
                                            </td>
                                            <td>
                                              <textarea type="text" style="width: 300px;" class="form-control" readonly><?php echo $u['dpk_tugas_tanggung_jawab_akhir'] ?></textarea>
                                            </td>
                                            <td>
                                              <?php echo $u['dpk_tahun_keluar'] ?>
                                            </td>
                                            <td>
                                              <?php echo $u['dpk_alasan_keluar'] ?>
                                            </td>
                                            <td>
                                              <?php echo $u['dpk_gaji_terakhir'] ?>
                                            </td>
                                            <td>
                                              <?php echo $u['dpk_telp_perusahaan'] ?>
                                            </td>
                                            <td>
                                              <?php echo $u['dpk_nama_atasan'] ?>
                                            </td>
                                            <td>
                                              <?php echo $u['dpk_telp_atasan'] ?>
                                            </td>
                                            <td>
                                              <?php
                                              if ($u['dpk_paklaring'] != null){
                                              ?>
                                            <img src="<?= base_url();?>upload/biodata_pelamar/data_pengalaman_kerja/paklaring/<?= $u['dpk_paklaring'] ?>">

                                              <?php
                                              }
                                              ?>
                                            </td>
                                          </tr>
                                           <?php
                                            }
                                            ?>
                                        </tbody>
                                      </table>
                                       <hr>
                                      <div class="form-actions">
                                        <div class="row">
                                          &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                          <div class="col-md-offset-1 col-md-3">
                                          <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#data-pengalaman">
                                            <i class="fa fa-pencil-square-o"></i>
                                              Edit 
                                            </button>
                                          </div>
                                        </div>
                                      </div>
                                    </br>
                                  </div>
                                </div>
                              </div>
                            </div>
                            </br>
                            </form>


<div class="modal fade" id="data-pengalaman" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                              <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Edit data pengalaman kerja </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  <div class="modal-body">
                                 
                                    <div class="table-responsive">
                                      <table class="table table-bordered table-striped shadow pengalaman">
                                      </table>

                                      <table class="table table-bordered" id="dynamic_field_pengalaman">
                                       <div class="input-group control-group after-add-more">
                                        <thead>
                                          <tr role="row">
                                            <th rowspan="2">Nama Perusahaan</th>
                                            <th rowspan="2">Jabatan Awal</th>
                                            <th colspan="2" style="text-align: center;">Jabatan Awal</th>
                                            <th rowspan="2">Tugas dan Tanggung Jawab</th>
                                            <th rowspan="2">Jabatan Akhir</th>
                                            <th colspan="2"  style="text-align: center;">Jabatan Akhir</th>
                                            <th rowspan="2">Tugas dan Tanggung Jawab</th>
                                            <th rowspan="2">Tahun Keluar</th>
                                            <th rowspan="2">Alasan Keluar</th>
                                            <th rowspan="2">Gaji Terakhir</th>
                                            <th rowspan="2">Telp. Perusahaan</th>
                                            <th rowspan="2">Nama Atasan</th>
                                            <th rowspan="2">Telp. Atasan</th>
                                            <th rowspan="2">Upload Paklaring</th>
                                          </tr>
                                          <tr role="row">
                                            <th> Mulai </th>
                                            <th> Selesai </th>
                                            <th> Mulai </th>
                                            <th> Selesai </th>
                                          </tr>
                                        </thead>
                                        <tbody> 
                                          <tr>
                                          <form role="form"  class="form-horizontal card bg-light form_induk" method="post" action="<?php echo site_url('c_kandidat/edit_pengalaman') ?>" enctype="multipart/form-data">
                                          
                                            <?php
                                            foreach ($data_pengalaman_kerja as $u) {
                                              ?>
                                            <td>  
                                             <input class="from-control" value="<?php echo $u['dpk_nama_perusahaan'] ?>" type="text" name="dpk_nama_perusahaan">
                                            </td>
                                            <td>
                                             <input class="from-control" type="text" value="<?php echo $u['dpk_jabatan_awal'] ?>" name="dpk_jabatan_awal">
                                            </td>
                                            <td>
                                             <input class=" from-control" type="text" value="<?php echo $u['dpk_tanggal_mulai_awal'] ?>" name="dpk_tanggal_mulai_awal">
                                            </td>
                                            <td> 
                                             <input class="from-contorl" type="text" value="<?php echo $u['dpk_tanggal_selesai_awal'] ?>" name="dpk_tanggal_selesai_awal">

                                            </td>
                                            <td>
                                              <textarea style="width: 300px;" class="form-control" ><?php echo $u['dpk_tugas_tanggung_jawab_awal'] ?></textarea>
                                            </td>
                                            <td>
                                              <?php echo $u['dpk_jabatan_akhir'] ?>
                                            </td>
                                            <td>
                                              <?php echo $u['dpk_tanggal_mulai_akhir'] ?>
                                            </td>
                                            <td> 
                                              <?php echo $u['dpk_tanggal_selesai_akhir'] ?>
                                            </td>
                                            <td>
                                              <textarea type="text" style="width: 300px;" class="form-control" readonly><?php echo $u['dpk_tugas_tanggung_jawab_akhir'] ?></textarea>
                                            </td>
                                            <td>
                                              <?php echo $u['dpk_tahun_keluar'] ?>
                                            </td>
                                            <td>
                                              <?php echo $u['dpk_alasan_keluar'] ?>
                                            </td>
                                            <td>
                                              <?php echo $u['dpk_gaji_terakhir'] ?>
                                            </td>
                                            <td>
                                              <?php echo $u['dpk_telp_perusahaan'] ?>
                                            </td>
                                            <td>
                                              <?php echo $u['dpk_nama_atasan'] ?>
                                            </td>
                                            <td>
                                              <?php echo $u['dpk_telp_atasan'] ?>
                                            </td>
                                            <td>
                                              <?php
                                              if ($u['dpk_paklaring'] != null){
                                              ?>


                                               <input type="file" name="dpk_paklaring" class="form-control-biodata" placeholder="" >
                                               <img src="<?= base_url();?>upload/biodata_pelamar/data_pengalaman_kerja/paklaring/<?= $u['dpk_paklaring'] ?>">


                                              <?php
                                              }else{
                                                ?>
                                                <input type="file" name="dpk_paklaring" class="form-control-biodata" placeholder="" >
                                                <img src="<?= base_url();?>upload/biodata_pelamar/data_pengalaman_kerja/paklaring/<?= $u['dpk_paklaring'] ?>">

                                              <?php }?>
                                            </td>
                                          </tr>
                                           <?php
                                            }
                                            ?>
                                        </tbody>
                                      </table>
                                      </div>
      </div>  
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Save changes</button>
      </form>
      </div>
    </div>
  </div>
</div>


<div class="table-responsive">
                                        <table class="table table-bordered table-striped shadow pendidikan" >
                                        <form role="form"  class="form-horizontal card bg-light form_induk" method="post" action="<?php echo site_url('c_kandidat/edit_pendidikan') ?>" enctype="multipart/form-data">
                                        
                                          <div class="caption">
                                            &emsp;&emsp;&emsp; 
                                            <b><u>SEKOLAH DASAR</b></u>
                                          </div>

                                          <div class="form-row">
                                           &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;
                                           <div class="col-md-4">
                                            <input type="hidden" name="dp_id" readonly="readonly" value="<?php echo $data_pendidikan['dp_id'];?>">
                                            <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_pendidikan" readonly="readonly" value="<?php echo $data_pendidikan['di_no_ktp'];?>">
                                          </div>
                                        </div>

                                        <div class="form-row">
                                         &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;
                                         <div class="col-md-4">
                                          <input type="hidden" name="di_nama_lengkap" id="nama_lengkap_pendidikan" readonly="readonly" value="<?php echo $data_pendidikan['di_nama_lengkap'];?>" readonly>
                                        </div>
                                      </div>

                                      <div class="form-row">
                                        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                        <label class="col-md-2 control-label">Status Sekolah 

                                        </label>
                                        <div class="col-md-4">
                                          <input type="radio" onclick="return false;" name="dp_status_sd" value="Normal" 
                                          <?php echo ($data_pendidikan['dp_status_sd'] =='Normal')?'checked':'' ?>> Normal
                                          <input type="radio" onclick="return false;" name="dp_status_sd" value="Paket"  
                                          <?php echo ($data_pendidikan['dp_status_sd'] =='Paket')?'checked':'' ?>> Paket
                                        </div>
                                      </div>
                                    </br>

                                    <div class="form-row">
                                      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                      <label class="col-md-2 control-label">Nama Sekolah

                                      </label>
                                      <div class="col-md-4">
                                        <input type="text" name="dp_nama_sd" class="form-control" 
                                        value="<?php echo $data_pendidikan['dp_nama_sd'];?>" readonly>
                                      </div>
                                    </div>
                                  </br>

                                  <div class="form-row">
                                    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                    <label class="col-md-2 control-label">Tahun Pendidikan

                                    </label>
                                    <div class="col-md-1">
                                      <input type="number" min="0" name="dp_tahun_sd_mulai" class="form-control" 
                                      value="<?php echo $data_pendidikan['dp_tahun_sd_mulai'];?>" readonly>
                                    </div>
                                    &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_sd_selesai" class="form-control" 
                                  value="<?php echo $data_pendidikan['dp_tahun_sd_selesai'];?>" readonly>
                                </div>
                                  </div>
                                </br>

                                <div class="form-row">
                                 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                 <label class="col-md-2 control-label">Keterangan 

                                 </label>
                                 <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_sd" onclick="return false;" value="Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_sd'] =='Lulus')?'checked':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_sd" onclick="return false;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_sd'] =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nilai Akhir Rata-Rata

                               </label>
                               <div class="col-md-1">
                                <input type="text" name="dp_nilai_sd" class="form-control" value="<?php echo $data_pendidikan['dp_nilai_sd'];?>" readonly>
                              </div>
                              </div>
                              </br>

                              <div class="caption">
                               &emsp;&emsp;&emsp; 
                               <b><u>SEKOLAH MENENGAH PERTAMA</b></u>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Status Sekolah 

                               </label>
                               <div class="col-md-4">
                                <input type="radio" name="dp_status_smp" onclick="return false;" value="Normal" 
                                <?php echo ($data_pendidikan['dp_status_smp'] =='Normal')?'checked':'' ?>> Normal
                                <input type="radio" name="dp_status_smp" onclick="return false;" value="Paket" 
                                <?php echo ($data_pendidikan['dp_status_smp'] =='Paket')?'checked':'' ?>> Paket
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nama Sekolah

                                </label>
                                <div class="col-md-4">
                                  <input type="text" name="dp_nama_smp" class="form-control" value="<?php echo $data_pendidikan['dp_nama_smp'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tahun Pendidikan

                                </label>
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_smp_mulai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_smp_mulai'];?>" readonly>
                                </div>
                                &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_smp_selesai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_smp_selesai'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Keterangan 

                                </label>
                                <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_smp" onclick="return false;" value="Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_smp'] =='Lulus')?'checked':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_smp" onclick="return false;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_smp'] =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nilai Akhir Rata-Rata

                                </label>
                                <div class="col-md-1">
                                  <input type="text" name="dp_nilai_smp" class="form-control" value="<?php echo $data_pendidikan['dp_nilai_smp'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="caption">
                               &emsp;&emsp;&emsp; 
                               <b><u>SEKOLAH MENENGAH ATAS / KEJURUAN</b></u>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Status Sekolah 

                                </label>
                                <div class="col-md-4">
                                  <input type="radio" name="dp_status_sma" onclick="return false;" value="Normal" 
                                  <?php echo ($data_pendidikan['dp_status_sma'] =='Normal')?'checked':'' ?>> Normal
                                  <input type="radio" name="dp_status_sma" onclick="return false;" value="Paket" 
                                  <?php echo ($data_pendidikan['dp_status_sma'] =='Paket')?'checked':'' ?>> Paket
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nama Sekolah

                                </label>
                                <div class="col-md-4">
                                  <input type="text" name="dp_nama_sma" class="form-control" value="<?php echo $data_pendidikan['dp_nama_sma'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Penjurusan / Bidang Keahlian

                                </label>
                                <div class="col-md-2">
                                  <input type="text" name="dp_penjurusan_sma" class="form-control" value="<?php echo $data_pendidikan['dp_penjurusan_sma'];?>" readonly>
                                </div>
                              </div>
                            </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tahun Pendidikan

                                </label>
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_sma_mulai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_sma_mulai'];?>" readonly>
                                </div>
                                 &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_sma_selesai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_sma_selesai'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Keterangan 

                                </label>
                                <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_sma" onclick="return false;" value="Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_sma'] =='Lulus')?'checked':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_sma" onclick="return false;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_sma'] =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nilai Akhir Rata-Rata

                                </label>
                                <div class="col-md-1">
                                  <input type="text" name="dp_nilai_sma" class="form-control" value="<?php echo $data_pendidikan['dp_nilai_sma'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nomor Ijazah

                               </label>
                               <div class="col-md-2">
                                <input type="text" name="dp_no_ijazah_sma" minlength="15" maxlength="15" onkeypress="return Angka(event)"  class="form-control" value="<?php echo $data_pendidikan['dp_no_ijazah_sma'];?>" readonly>
                              </div>
                              <div class="col-md-3">
                                 <?php
                                  if ($data_pendidikan['dp_foto_ijazah_sma'] != null){
                                    ?>
                              <img src="<?= base_url();?>upload/biodata_pelamar/data_pendidikan/ijazah_sma/<?= $data_pendidikan['dp_foto_ijazah_sma'] ?>">
                                    <?php
                                  }
                                  ?>
                              </div>
                              </div>
                              </br>

                              <div class="caption">
                               &emsp;&emsp;&emsp; 
                               <b><u>UNIVERSITAS / INSTITUT / SEKOLAH TINGGI</b></u>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tingkat 
                                </label>
                                <div class="col-md-4">
                                  <input type="checkbox" name="diploma" alt="Checkbox" value="laptop" data-toggle="collapse" data-target="#diploma" aria-expanded="false" aria-controls="diploma"> DIPLOMA

                                  <input type="checkbox" name="strata1" alt="Checkbox" value="komputer" data-toggle="collapse" data-target="#sarjana1" aria-expanded="false" aria-controls="sarjana1"> STRATA 1

                                  <input type="checkbox" name="strata2" alt="Checkbox" value="Handphone" data-toggle="collapse" data-target="#sarjana2" aria-expanded="false" aria-controls="sarjana2"> STRATA 2

                                  <input type="checkbox" name="strata3" alt="Checkbox" value="Mouse" data-toggle="collapse" data-target="#sarjana3" aria-expanded="false" aria-controls="sarjana3"> STRATA 3
                                </div>
                              </div>
                              </br>

                              <div class="collapse" id="diploma">
                                <ul>
                                  <li><b> DIPLOMA </b></li>
                                </ul>
                                <div class="form-row">
                                  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                  <label class="col-md-2 control-label">Nama Universitas / Institut / Sekolah Tinggi

                                  </label>
                                  <div class="col-md-4">
                                    <input type="text" name="dp_nama_st" class="form-control" value="<?php echo $data_pendidikan['dp_nama_st'];?>" readonly>
                                  </div>
                                </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Jurusan 

                                </label>
                                <div class="col-md-3">
                                  <input type="text" name="dp_jurusan_st" class="form-control" value="<?php echo $data_pendidikan['dp_jurusan_st'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tahun Pendidikan

                                </label>
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_st_mulai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_st_mulai'];?>" readonly>
                                </div>
                                 &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_st_selesai" class="form-control" value="<?php echo $data_pendidikan->dp_tahun_st_selesai?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Keterangan 

                                </label>
                                <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_st" onclick="return false;" value="Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_st'] =='Lulus')?'checked':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_st" onclick="return false;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_st'] =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nilai IPK

                                </label>
                                <div class="col-md-1">
                                  <input type="text" name="dp_ipk_st" class="form-control" value="<?php echo $data_pendidikan['dp_ipk_st'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tingkat Diploma

                                </label>
                                <div class="col-md-1">
                                  <select name="dp_tingkat_st" class="form-control" disabled="true">
                                    <option value="">--- Pilih ---</option>
                                    <option <?php if($data_pendidikan['dp_tingkat_st'] == 'D1'){ echo 'selected'; }; ?>>D1</option>
                                    <option <?php if($data_pendidikan['dp_tingkat_st'] == 'D2'){ echo 'selected'; }; ?>>D2</option>
                                    <option <?php if($data_pendidikan['dp_tingkat_st'] == 'D3'){ echo 'selected'; }; ?>>D3</option>
                                    <option <?php if($data_pendidikan['dp_tingkat_st'] == 'D4'){ echo 'selected'; }; ?>>D4</option>
                                  </select>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nomor Ijazah

                               </label>
                               <div class="col-md-2">
                                <input type="text" name="dp_no_ijazah_st" minlength="15" maxlength="15" onkeypress="return Angka(event)"  class="form-control" value="<?php echo $data_pendidikan['dp_no_ijazah_st'];?>" readonly>
                              </div>
                              <div class="col-md-3">
                                <?php
                                      if ($data_pendidikan['dp_foto_ijazah_st'] != null){
                                        ?>
                                      <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadijazah_diploma/'.$data_pendidikan['dp_id']) ?>"><i class="fa fa-download"></i> Download</button></a>
                                    <?php
                                    }
                                    ?>
                              </div>
                              </div>
                              </div>

                              <div class="collapse" id="sarjana1">
                                <ul>
                                  <li><b> STRATA 1 </b></li>
                                </ul>
                                <div class="form-row">
                                 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                 <label class="col-md-2 control-label">Nama Universitas / Institut / Sekolah Tinggi

                                 </label>
                                 <div class="col-md-4">
                                  <input type="text" name="dp_nama_s1" class="form-control" value="<?php echo $data_pendidikan['dp_nama_s1'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Jurusan 

                                </label>
                                <div class="col-md-4">
                                  <input type="text" name="dp_jurusan_s1" class="form-control" value="<?php echo $data_pendidikan->dp_jurusan_s1?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tahun Pendidikan

                                </label>
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_s1_mulai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_s1_mulai'];?>" readonly>
                                </div>
                                 &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_s1_selesai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_s1_selesai'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Keterangan 

                                </label>
                                <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_s1" onclick="return false;" value="Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_s1'] =='Lulus')?'checked':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_s1" onclick="return false;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_s1'] =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nilai IPK

                                </label>
                                <div class="col-md-1">
                                  <input type="text" name="dp_ipk_s1" class="form-control" value="<?php echo $data_pendidikan['dp_ipk_s1'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nomor Ijazah

                               </label>
                               <div class="col-md-2">
                                <input type="text" name="dp_no_ijazah_s1" minlength="15" maxlength="15" onkeypress="return Angka(event)"  class="form-control" value="<?php echo $data_pendidikan['dp_no_ijazah_s1'];?>" readonly>
                              </div>
                              <div class="col-md-3">
                                  <?php
                                      if ($data_pendidikan['dp_foto_ijazah_s1'] != null){
                                        ?>
                                      <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadijazah_strata1/'.$data_pendidikan['dp_id']) ?>"><i class="fa fa-download"></i> Download</button></a>
                                    <?php
                                    }
                                    ?>
                              </div>
                              </div>
                             

                              <div class="collapse" id="sarjana2">
                                <ul>
                                  <li><b> STRATA 2 </b></li>
                                </ul>
                                <div class="form-row">
                                  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                  <label class="col-md-2 control-label">Nama Universitas / Institut / Sekolah Tinggi

                                  </label>
                                  <div class="col-md-4">
                                    <input type="text" name="dp_nama_s2" class="form-control" value="<?php echo $data_pendidikan['dp_nama_s2'];?>" readonly>
                                  </div>
                                </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Jurusan 

                                </label>
                                <div class="col-md-4">
                                  <input type="text" name="dp_jurusan_s2" class="form-control" value="<?php echo $data_pendidikan['dp_jurusan_s2'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tahun Pendidikan

                                </label>
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_s2_mulai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_s2_mulai'];?>" readonly>
                                </div>
                                 &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_s2_selesai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_s2_selesai'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Keterangan 

                                </label>
                                <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_s2" onclick="return false;" value="Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_s2'] =='Lulus')?'checked':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_s2" onclick="return false;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_s2'] =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nilai IPK

                                </label>
                                <div class="col-md-1">
                                  <input type="text" name="dp_ipk_s2" class="form-control" value="<?php echo $data_pendidikan['dp_ipk_s2']?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nomor Ijazah

                               </label>
                               <div class="col-md-2">
                                <input type="text" name="dp_no_ijazah_s2" minlength="15" maxlength="15" onkeypress="return Angka(event)"  class="form-control" value="<?php echo $data_pendidikan['dp_no_ijazah_s2'];?>" readonly>
                              </div>
                              <div class="col-md-3">
                                <?php
                                      if ($data_pendidikan->dp_foto_ijazah_s2 != null){
                                        ?>
                                      <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadijazah_strata2/'.$data_pendidikan['dp_id']) ?>"><i class="fa fa-download"></i> Download</button></a>
                                    <?php
                                    }
                                    ?>
                              </div>
                              </div>
                         

                              <div class="collapse" id="sarjana3">
                                <ul>
                                  <li><b> STRATA 3 </b></li>
                                </ul>
                                <div class="form-row">
                                  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                  <label class="col-md-2 control-label">Nama UNniversitas / Institut / Sekolah Tinggi

                                  </label>
                                  <div class="col-md-4">
                                    <input type="text" name="dp_nama_s3" class="form-control" value="<?php echo $data_pendidikan['dp_nama_s3'];?>" readonly>
                                  </div>
                                </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Jurusan 

                                </label>
                                <div class="col-md-4">
                                  <input type="text" name="dp_jurusan_s3" class="form-control" value="<?php echo $data_pendidikan['dp_jurusan_s3'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tahun Pendidikan

                                </label>
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_s3_mulai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_s3_mulai'];?>" readonly>
                                </div>
                                 &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_s3_selesai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_s3_selesai'];?>" readonly>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Keterangan 

                                </label>
                                <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_s3" onclick="return false;" value="Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_s3'] =='Lulus')?'checked':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_s3" onclick="return false;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_s3'] =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;  
                                <label class="col-md-2 control-label">Nilai IPK

                                </label>
                                <div class="col-md-1">
                                  <input type="text" name="dp_ipk_s3" class="form-control" value="<?php echo $data_pendidikan['dp_ipk_s3'];?>">
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nomor Ijazah

                               </label>
                               <div class="col-md-2">
                                <input type="text" name="dp_no_ijazah_s3" minlength="15" maxlength="15" onkeypress="return Angka(event)"  class="form-control" value="<?php echo $data_pendidikan['dp_no_ijazah_s3'];?>" readonly>
                              </div>
                              <div class="col-md-3">
                                 <?php
                                      if ($data_pendidikan->dp_foto_ijazah_s3 != null){
                                        ?>
                                      <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadijazah_strata3/'.$data_pendidikan['dp_id']) ?>"><i class="fa fa-download"></i> Download</button></a>
                                    <?php
                                    }
                                    ?>
                              </div>
                              </div>
                             
                              </table>
                              </br>
                              </br>
                              <div class="form-actions">
                                  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                  <div class="col-md-offset-1 col-md-3">
                                  <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#data-pendidikan">
                              <i class="fa fa-pencil-square-o"></i>
                                Edit 
                              </button>
                                  </div>
                                </div>
                             
                             
                              </br>
                              
                                    


                              <div class="modal fade" id="data-pendidikan" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                              <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Edit data Detail</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  <div class="modal-body">
                                  <div class="table-responsive">
                                        <table class="table table-bordered table-striped shadow pendidikan" >
                                        <form action="edit_pendidikan" method="post">
                                        
                                          <div class="caption">
                                            &emsp;&emsp;&emsp; 
                                            <b><u>SEKOLAH DASAR</b></u>
                                          </div>

                                          <div class="form-row">
                                           &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;
                                           <div class="col-md-4">
                                            <input type="hidden" name="dp_id" readonly="readonly" value="<?php echo $data_pendidikan['dp_id'];?>">
                                            <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_pendidikan" value="<?php echo $data_pendidikan['di_no_ktp'];?>">
                                          </div>
                                        </div>

                                        <div class="form-row">
                                         &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;
                                         <div class="col-md-4">
                                          <input type="hidden" name="di_nama_lengkap" id="nama_lengkap_pendidikan"  value="<?php echo $data_pendidikan['di_nama_lengkap'];?>" readonly>
                                        </div>
                                      </div>

                                      <div class="form-row">
                                        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                        <label class="col-md-2 control-label">Status Sekolah 

                                        </label>
                                        <div class="col-md-4">
                                          <input type="radio" onclick="return false;" name="dp_status_sd" value="Normal" 
                                          <?php echo ($data_pendidikan['dp_status_sd'] =='Normal')?'':'' ?>> Normal
                                          <input type="radio" onclick="return false;" name="dp_status_sd" value="Paket"  
                                          <?php echo ($data_pendidikan['dp_status_sd'] =='Paket')?'':'' ?>> Paket
                                        </div>
                                      </div>
                                    </br>

                                    <div class="form-row">
                                      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                      <label class="col-md-2 control-label">Nama Sekolah

                                      </label>
                                      <div class="col-md-4">
                                        <input type="text" name="dp_nama_sd" class="form-control" 
                                        value="<?php echo $data_pendidikan['dp_nama_sd'];?>" >
                                      </div>
                                    </div>
                                  </br>

                                  <div class="form-row">
                                    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                    <label class="col-md-2 control-label">Tahun Pendidikan

                                    </label>
                                    <div class="col-md-1">
                                      <input type="number" min="0" name="dp_tahun_sd_mulai" class="form-control" 
                                      value="<?php echo $data_pendidikan['dp_tahun_sd_mulai'];?>" >
                                    </div>
                                    &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_sd_selesai" class="form-control" 
                                  value="<?php echo $data_pendidikan['dp_tahun_sd_selesai'];?>" >
                                </div>
                                  </div>
                                </br>

                                <div class="form-row">
                                 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                 <label class="col-md-2 control-label">Keterangan 

                                 </label>
                                 <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_sd" onclick="return false;" value="Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_sd'] =='Lulus')?'':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_sd" onclick="return false;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_sd'] =='Tidak Lulus')?'':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nilai Akhir Rata-Rata

                               </label>
                               <div class="col-md-1">
                                <input type="text" name="dp_nilai_sd" class="form-control" value="<?php echo $data_pendidikan['dp_nilai_sd'];?>" >
                              </div>
                              </div>
                              </br>

                              <div class="caption">
                               &emsp;&emsp;&emsp; 
                               <b><u>SEKOLAH MENENGAH PERTAMA</b></u>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Status Sekolah 

                               </label>
                               <div class="col-md-4">
                                <input type="radio" name="dp_status_smp" onclick="return false;" value="Normal" 
                                <?php echo ($data_pendidikan['dp_status_smp'] =='Normal')?'':'' ?>> Normal
                                <input type="radio" name="dp_status_smp" onclick="return false;" value="Paket" 
                                <?php echo ($data_pendidikan['dp_status_smp'] =='Paket')?'':'' ?>> Paket
                              </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nama Sekolah

                                </label>
                                <div class="col-md-4">
                                  <input type="text" name="dp_nama_smp" class="form-control" value="<?php echo $data_pendidikan['dp_nama_smp'];?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tahun Pendidikan

                                </label>
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_smp_mulai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_smp_mulai'];?>" >
                                </div>
                                &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_smp_selesai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_smp_selesai'];?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Keterangan 

                                </label>
                                <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_smp" onclick="return true;" value="Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_smp'] =='Lulus')?'':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_smp" onclick="return true;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_smp'] =='Tidak Lulus')?'':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nilai Akhir Rata-Rata

                                </label>
                                <div class="col-md-1">
                                  <input type="text" name="dp_nilai_smp" class="form-control" value="<?php echo $data_pendidikan['dp_nilai_smp'];?>" >
                                </div>
                              </div>
                              </br>

                              <div class="caption">
                               &emsp;&emsp;&emsp; 
                               <b><u>SEKOLAH MENENGAH ATAS / KEJURUAN</b></u>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Status Sekolah 

                                </label>
                                <div class="col-md-4">
                                  <input type="radio" name="dp_status_sma" onclick="return true;" value="Normal" 
                                  <?php echo ($data_pendidikan['dp_status_sma'] =='Normal')?'checked':'' ?>> Normal
                                  <input type="radio" name="dp_status_sma" onclick="return true;" value="Paket" 
                                  <?php echo ($data_pendidikan['dp_status_sma'] =='Paket')?'checked':'' ?>> Paket
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nama Sekolah

                                </label>
                                <div class="col-md-4">
                                  <input type="text" name="dp_nama_sma" class="form-control" value="<?php echo $data_pendidikan['dp_nama_sma'];?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Penjurusan / Bidang Keahlian

                                </label>
                                <div class="col-md-2">
                                  <input type="text" name="dp_penjurusan_sma" class="form-control" value="<?php echo $data_pendidikan['dp_penjurusan_sma'];?>" >
                                </div>
                              </div>
                            </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tahun Pendidikan

                                </label>
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_sma_mulai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_sma_mulai'];?>" >
                                </div>
                                 &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_sma_selesai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_sma_selesai'];?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Keterangan 

                                </label>
                                <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_sma" onclick="return true;" value="Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_sma'] =='Lulus')?'checked':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_sma" onclick="return true;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_sma'] =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nilai Akhir Rata-Rata

                                </label>
                                <div class="col-md-1">
                                  <input type="text" name="dp_nilai_sma" class="form-control" value="<?php echo $data_pendidikan['dp_nilai_sma'];?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nomor Ijazah

                               </label>
                               <div class="col-md-2">
                                <input type="text" name="dp_no_ijazah_sma" minlength="15" maxlength="15" onkeypress="return Angka(event)"  class="form-control" value="<?php echo $data_pendidikan['dp_no_ijazah_sma'];?>" >
                              <input type="file" name="dp_foto_ijazah_sma" class="form-control-biodata" placeholder="" >
                              </div>
                              <div class="col-md-3">
                                 <?php
                                  if ($data_pendidikan['dp_foto_ijazah_sma'] != null){
                                    ?>
                                   
                                   <img src="<?= base_url();?>upload/biodata_pelamar/data_pendidikan/ijazah_sma/<?= $data_pendidikan['dp_foto_ijazah_sma'] ?>">

                                   
                                  <?php
                                  }
                                  ?>
                              </div>
                              </div>
                              </br>

                              <div class="caption">
                               &emsp;&emsp;&emsp; 
                               <b><u>UNIVERSITAS / INSTITUT / SEKOLAH TINGGI</b></u>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tingkat 
                                </label>
                                <div class="col-md-4">
                                  <input type="checkbox" name="diploma" alt="Checkbox" value="laptop" data-toggle="collapse" data-target="#diploma" aria-expanded="false" aria-controls="diploma"> DIPLOMA

                                  <input type="checkbox" name="strata1" alt="Checkbox" value="komputer" data-toggle="collapse" data-target="#sarjana1" aria-expanded="false" aria-controls="sarjana1"> STRATA 1

                                  <input type="checkbox" name="strata2" alt="Checkbox" value="Handphone" data-toggle="collapse" data-target="#sarjana2" aria-expanded="false" aria-controls="sarjana2"> STRATA 2

                                  <input type="checkbox" name="strata3" alt="Checkbox" value="Mouse" data-toggle="collapse" data-target="#sarjana3" aria-expanded="false" aria-controls="sarjana3"> STRATA 3
                                </div>
                              </div>
                              </br>

                              <div class="collapse" id="diploma">
                                <ul>
                                  <li><b> DIPLOMA </b></li>
                                </ul>
                                <div class="form-row">
                                  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                  <label class="col-md-2 control-label">Nama Universitas / Institut / Sekolah Tinggi

                                  </label>
                                  <div class="col-md-4">
                                    <input type="text" name="dp_nama_st" class="form-control" value="<?php echo $data_pendidikan['dp_nama_st'];?>" >
                                  </div>
                                </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Jurusan 

                                </label>
                                <div class="col-md-3">
                                  <input type="text" name="dp_jurusan_st" class="form-control" value="<?php echo $data_pendidikan['dp_jurusan_st'];?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tahun Pendidikan

                                </label>
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_st_mulai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_st_mulai'];?>" >
                                </div>
                                 &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_st_selesai" class="form-control" value="<?php echo $data_pendidikan->dp_tahun_st_selesai?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Keterangan 

                                </label>
                                <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_st" onclick="return true;" value="Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_st'] =='Lulus')?'checked':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_st" onclick="return true;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_st'] =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nilai IPK

                                </label>
                                <div class="col-md-1">
                                  <input type="text" name="dp_ipk_st" class="form-control" value="<?php echo $data_pendidikan['dp_ipk_st'];?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tingkat Diploma

                                </label>
                                <div class="col-md-1">
                                  <select name="dp_tingkat_st" class="form-control">
                                    <option value="">--- Pilih ---</option>
                                    <option <?php if($data_pendidikan['dp_tingkat_st'] == 'D1'){ echo 'selected'; }; ?>>D1</option>
                                    <option <?php if($data_pendidikan['dp_tingkat_st'] == 'D2'){ echo 'selected'; }; ?>>D2</option>
                                    <option <?php if($data_pendidikan['dp_tingkat_st'] == 'D3'){ echo 'selected'; }; ?>>D3</option>
                                    <option <?php if($data_pendidikan['dp_tingkat_st'] == 'D4'){ echo 'selected'; }; ?>>D4</option>
                                  </select>
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nomor Ijazah

                               </label>
                               <div class="col-md-2">
                                <input type="text" name="dp_no_ijazah_st" minlength="15" maxlength="15" onkeypress="return Angka(event)"  class="form-control" value="<?php echo $data_pendidikan['dp_no_ijazah_st'];?>" >
                              </div>
                              <div class="col-md-3">
                                <?php
                                      if ($data_pendidikan['dp_foto_ijazah_st'] != null){
                                        ?>
                                      <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadijazah_diploma/'.$data_pendidikan['dp_id']) ?>"><i class="fa fa-download"></i> Download</button></a>
                                    <?php
                                    }
                                    ?>
                              </div>
                              </div>
                              </div>

                              <div class="collapse" id="sarjana1">
                                <ul>
                                  <li><b> STRATA 1 </b></li>
                                </ul>
                                <div class="form-row">
                                 &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                 <label class="col-md-2 control-label">Nama Universitas / Institut / Sekolah Tinggi

                                 </label>
                                 <div class="col-md-4">
                                  <input type="text" name="dp_nama_s1" class="form-control" value="<?php echo $data_pendidikan['dp_nama_s1'];?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Jurusan 

                                </label>
                                <div class="col-md-4">
                                  <input type="text" name="dp_jurusan_s1" class="form-control" value="<?php echo $data_pendidikan->dp_jurusan_s1?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tahun Pendidikan

                                </label>
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_s1_mulai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_s1_mulai'];?>" >
                                </div>
                                 &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_s1_selesai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_s1_selesai'];?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Keterangan 

                                </label>
                                <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_s1" onclick="return true;" value="Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_s1'] =='Lulus')?'checked':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_s1" onclick="return true;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_s1'] =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nilai IPK

                                </label>
                                <div class="col-md-1">
                                  <input type="text" name="dp_ipk_s1" class="form-control" value="<?php echo $data_pendidikan['dp_ipk_s1'];?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nomor Ijazah

                               </label>
                               <div class="col-md-2">
                                <input type="text" name="dp_no_ijazah_s1" minlength="15" maxlength="15" onkeypress="return Angka(event)"  class="form-control" value="<?php echo $data_pendidikan['dp_no_ijazah_s1'];?>" >
                              </div>
                              <div class="col-md-3">
                                  <?php
                                      if ($data_pendidikan['dp_foto_ijazah_s1'] != null){
                                        ?>
                                      <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadijazah_strata1/'.$data_pendidikan['dp_id']) ?>"><i class="fa fa-download"></i> Download</button></a>
                                    <?php
                                    }
                                    ?>
                              </div>
                              </div>
                              </div>
                              </div>

                              <div class="collapse" id="sarjana2">
                                <ul>
                                  <li><b> STRATA 2 </b></li>
                                </ul>
                                <div class="form-row">
                                  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                  <label class="col-md-2 control-label">Nama Universitas / Institut / Sekolah Tinggi

                                  </label>
                                  <div class="col-md-4">
                                    <input type="text" name="dp_nama_s2" class="form-control" value="<?php echo $data_pendidikan['dp_nama_s2'];?>" >
                                  </div>
                                </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Jurusan 

                                </label>
                                <div class="col-md-4">
                                  <input type="text" name="dp_jurusan_s2" class="form-control" value="<?php echo $data_pendidikan['dp_jurusan_s2'];?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tahun Pendidikan

                                </label>
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_s2_mulai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_s2_mulai'];?>" >
                                </div>
                                 &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_s2_selesai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_s2_selesai'];?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Keterangan 

                                </label>
                                <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_s2" onclick="return true;" value="Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_s2'] =='Lulus')?'checked':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_s2" onclick="return true;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_s2'] =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Nilai IPK

                                </label>
                                <div class="col-md-1">
                                  <input type="text" name="dp_ipk_s2" class="form-control" value="<?php echo $data_pendidikan['dp_ipk_s2']?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nomor Ijazah

                               </label>
                               <div class="col-md-2">
                                <input type="text" name="dp_no_ijazah_s2" minlength="15" maxlength="15" onkeypress="return Angka(event)"  class="form-control" value="<?php echo $data_pendidikan['dp_no_ijazah_s2'];?>" >
                              </div>
                              <div class="col-md-3">
                                <?php
                                      if ($data_pendidikan->dp_foto_ijazah_s2 != null){
                                        ?>
                                      <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadijazah_strata2/'.$data_pendidikan['dp_id']) ?>"><i class="fa fa-download"></i> Download</button></a>
                                    <?php
                                    }
                                    ?>
                              </div>
                              </div>
                              

                              <div class="collapse" id="sarjana3">
                                <ul>
                                  <li><b> STRATA 3 </b></li>
                                </ul>
                                <div class="form-row">
                                  &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                  <label class="col-md-2 control-label">Nama UNniversitas / Institut / Sekolah Tinggi

                                  </label>
                                  <div class="col-md-4">
                                    <input type="text" name="dp_nama_s3" class="form-control" value="<?php echo $data_pendidikan['dp_nama_s3'];?>" >
                                  </div>
                                </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Jurusan 

                                </label>
                                <div class="col-md-4">
                                  <input type="text" name="dp_jurusan_s3" class="form-control" value="<?php echo $data_pendidikan['dp_jurusan_s3'];?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Tahun Pendidikan

                                </label>
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_s3_mulai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_s3_mulai'];?>" >
                                </div>
                                 &emsp;
                                <label> 
                                  S/d
                                </label>
                                &emsp;
                                <div class="col-md-1">
                                  <input type="number" min="0" name="dp_tahun_s3_selesai" class="form-control" value="<?php echo $data_pendidikan['dp_tahun_s3_selesai'];?>" >
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                <label class="col-md-2 control-label">Keterangan 

                                </label>
                                <div class="col-md-4">
                                  <input type="radio" name="dp_keterangan_s3" onclick="return true;" value="Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_s3'] =='Lulus')?'checked':'' ?>> Lulus
                                  <input type="radio" name="dp_keterangan_s3" onclick="return true;" value="Tidak Lulus" 
                                  <?php echo ($data_pendidikan['dp_keterangan_s3'] =='Tidak Lulus')?'checked':'' ?>> Tidak Lulus
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                                &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;  
                                <label class="col-md-2 control-label">Nilai IPK

                                </label>
                                <div class="col-md-1">
                                  <input type="text" name="dp_ipk_s3" class="form-control" value="<?php echo $data_pendidikan['dp_ipk_s3'];?>">
                                </div>
                              </div>
                              </br>

                              <div class="form-row">
                               &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                               <label class="col-md-2 control-label">Nomor Ijazah

                               </label>
                               <div class="col-md-2">
                                <input type="text" name="dp_no_ijazah_s3" minlength="15" maxlength="15" onkeypress="return Angka(event)"  class="form-control" value="<?php echo $data_pendidikan['dp_no_ijazah_s3'];?>" >
                              </div>
                              <div class="col-md-3">
                                 <?php
                                      if ($data_pendidikan->dp_foto_ijazah_s3 != null){
                                        ?>
                                      <button class="btn"><a href="<?php echo base_url('c_kandidat/downloadijazah_strata3/'.$data_pendidikan['dp_id']) ?>"><i class="fa fa-download"></i> Download</button></a>
                                    <?php
                                    }
                                    ?>
                              </div>
                              </div>
                              </div>     
                              </table>
                              
                            
                              
                           
      </div>  
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Save changes</button>
      </form>

      </div>
    </div>
  </div>
</div>
  </div>
</div>

                           
                                  
    
                         
                             

<div class="table-responsive">
                                            <h1>DATA KEAHLIAN</h1>
                                        <table class="table table-bordered table-striped shadow keahlian">

                                          <div class="form-row">
                                            &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;
                                            <div class="col-md-4">
                                              <?php
                                              if ($data_keahlian == '0') { ?>
                                                 <input type="hidden" name="dkn_id" class="form-control" value="">
                                              <?php }
                                              else{ ?>
                                                 <input type="hidden" name="dkn_id" class="form-control" value="<?php echo $data_keahlian->dkn_id?>">
                                              <?php }
                                              ?>
                                              <?php
                                              if ($data_keahlian == '0') { ?>
                                                  <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_keahlian" value="" class="form-control">
                                              <?php }
                                              else{ ?>
                                                  <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_keahlian" value="<?php echo $data_keahlian->di_no_ktp?>" class="form-control">
                                              <?php }
                                              ?>
                                            </div>
                                          </div>

                                          <div class="form-row">
                                            &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                            <label class="col-md-2 control-label">Kelebihan  
                                            </label>
                                            <div class="col-md-6">
                                              <?php
                                              if ($data_keahlian == '0') { ?>
                                                <textarea name="dkn_kelebihan" class="form-control" rows="4" readonly></textarea>
                                              <?php }
                                              else{ ?>
                                                 <textarea name="dkn_kelebihan" class="form-control" rows="4" readonly><?php echo $data_keahlian->dkn_kelebihan?></textarea>
                                              <?php }
                                              ?>
                                            </div>
                                          </div>
                                        </br>

                                          <div class="form-row">
                                            &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                            <label class="col-md-2 control-label">Kekurangan  
                                            </label>
                                            <div class="col-md-6">
                                              <?php
                                              if ($data_keahlian == '0') { ?>
                                                <textarea name="dkn_kekurangan" class="form-control" rows="4" readonly></textarea>
                                              <?php }
                                              else{ ?>
                                                 <textarea name="dkn_kekurangan" class="form-control" rows="4" readonly><?php echo $data_keahlian->dkn_kekurangan?></textarea>
                                              <?php }
                                              ?>
                                            </div>
                                          </div>
                                        </br>
                                      </br>
                                      <div class="form-actions">
                                        <div class="row">
                                          &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                          <div class="col-md-offset-1 col-md-3">
                                          <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#data-kelebihan">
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


                              <div class="modal fade" id="data-kelebihan" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                              <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Edit data Detail</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  <div class="modal-body">
                                  <form method="post" action="edit_keahlian">
                                  <input type="hidden" name="dkn_id" class="form-control" value="<?php echo $data_keahlian->dkn_id?>">
                                  <div class="form-row">
                                            &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                            <label class="col-md-2 control-label">Kelebihan  
                                            </label>
                                            <div class="col-md-6">
                                              <?php
                                              if ($data_keahlian == '0') { ?>
                                                <textarea name="dkn_kelebihan" class="form-control" rows="4" ></textarea>
                                              <?php }
                                              else{ ?>
                                                 <textarea name="dkn_kelebihan" class="form-control" rows="4" ><?php echo $data_keahlian->dkn_kelebihan?></textarea>
                                              <?php }
                                              ?>
                                            </div>
                                          </div>
                                        </br>

                                          <div class="form-row">
                                            &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                            <label class="col-md-2 control-label">Kekurangan  
                                            </label>
                                            <div class="col-md-6">
                                              <?php
                                              if ($data_keahlian == '0') { ?>
                                                <textarea name="dkn_kekurangan" class="form-control" rows="4" ></textarea>
                                              <?php }
                                              else{ ?>
                                                 <textarea name="dkn_kekurangan" class="form-control" rows="4" ><?php echo $data_keahlian->dkn_kekurangan?></textarea>
                                              <?php }
                                              ?>
                                            </div>
                                          </div>
                                        </br>
                           
      </div>  
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Save changes</button>
      </form>
      </div>
    </div>
  </div>
</div>
        <!-- footer content -->


       
                                  <div class="panel-body">
                                  <h1>DATA PELATIHAN</h1>
                                    <div class="table-responsive">
                                      <table class="table table-bordered table-striped shadow pelatihan" >
                                        <table class="table table-bordered" id="dynamic_field_pelatihan">
                                          <tr>
                                            <th> Nama Institut / Lembaga </th>
                                            <th> Judul Pelatihan </th>
                                            <th> Tahun Pelatihan </th>
                                            <th> Tempat </th>
                                            <th> Keterangan </th> 
                                          </tr>
                                          <tr>
                                            <?php 
                                            foreach($data_pelatihan as $u){ 
                                            ?>
                                            <td>
                                              <?php echo $u->dpl_nama_pelatihan ?>
                                            </td>
                                            <td>
                                              <?php echo $u->dpl_judul_pelatihan ?>
                                            </td>
                                            <td>
                                              <?php echo $u->dpl_tahun_pelatihan?>
                                            </td>
                                            <td>
                                              <?php echo $u->dpl_tempat_pelatihan ?>
                                            </td>
                                            <?php 
                                              if($u->dpl_ket_pelatihan == 'Ijazah')
                                                {?> <td> Ijazah </td> <?php }
                                              else if($u->dpl_ket_pelatihan == 'Sertifikat')
                                                { ?> <td> Sertifikat </td> <?php }
                                              else { ?> <td></td> <?php } ?>
                                            </tr>
                                              <?php
                                              }
                                              ?>
                                            </table>
                                             <hr>
                                        <div class="form-actions">
                                          <div class="row">
                                            &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                            <div class="col-md-offset-1 col-md-3">
                                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#data-pelatihan">
                                          <i class="fa fa-pencil-square-o"></i>
                                            Edit 
                                          </button>
                                            </div>
                                          </div>
                                        </div>
                                      </table>
                                    </br>
                                  </div>
                                </div>
                              </div>
                              </div> 
                              </br>
                              </form>





                              <div class="modal fade" id="data-pelatihan" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                              <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Edit data Detail</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  <div class="modal-body">
                                  <form method="post" action="edit_pelatihan">
                                  <div class="table-responsive">

                                  <table class="table table-bordered table-striped shadow pelatihan" >
                                        <table class="table table-bordered" id="dynamic_field_pelatihan">
                                          <tr>
                                            <th> Nama Institut / Lembaga </th>
                                            <th> Judul Pelatihan </th>
                                            <th> Tahun Pelatihan </th>
                                            <th> Tempat </th>
                                            <th> Keterangan </th> 
                                          </tr>
                                          <tr>
                                            <?php 
                                            foreach($data_pelatihan as $u){ 
                                            ?>
                                            <td>
                                            <input type="text" value="<?php echo $u->dpl_nama_pelatihan ?>" name="dpl_nama_pelatihan" class="form-control">
                                            <input type="hidden" value="<?php echo $u->dpl_id ?>" name="dpl_id" class="form-control">
                                            </td>
                                            <td>
                                            <input type="text" value="<?php echo $u->dpl_judul_pelatihan ?>" name="dpl_judul_pelatihan" class="form-control">

                                            </td>
                                            <td>
                                            <input type="text" value="<?php echo $u->dpl_tahun_pelatihan ?>" name="dpl_tahun_pelatihan" class="form-control">

                                            </td>
                                            <td>
                                            <input type="text" value="<?php echo $u->dpl_tempat_pelatihan ?>" name="dpl_tempat_pelatihan" class="form-control">

                                            </td>
                                            <?php 
                                              if($u->dpl_ket_pelatihan == 'Ijazah')
                                                {?> <td> Ijazah </td> <?php }
                                              else if($u->dpl_ket_pelatihan == 'Sertifikat')
                                                { ?> <td> Sertifikat </td> <?php }
                                              else { ?> <td></td> <?php } ?>
                                            </tr>
                                              <?php
                                              }
                                              ?>
                                            </table>
                                          
                                        </br>
            </div>               
      </div>  
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Save changes</button>
      </form>
      </div>
    </div>
  </div>
</div>



                                    <div class="panel-body">
                                    <h1>DATA HOBI</h1>
                                      <div class="table-responsive">

                                        <div class="form-row">
                                          &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;
                                          <div class="col-md-4">
                                              <?php
                                              if ($data_hobi == '0') { ?>
                                                <input type="hidden" name="dh_id" class="form-control" value="">
                                              <?php }
                                              else{ ?>
                                               <input type="hidden" name="dh_id" class="form-control" value="<?php echo $data_hobi->dh_id?>">
                                              <?php }
                                              ?>

                                              <?php
                                              if ($data_hobi == '0') { ?>
                                                 <input type="hidden" name="di_no_ktp" class="form-control" value="">
                                              <?php }
                                              else{ ?>
                                                <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_hobi" class="form-control" value="<?php echo $data_hobi->di_no_ktp?>">
                                              <?php }
                                              ?>
                                          </div>
                                        </div>

                                        <table class="table table-bordered table-striped shadow hobi" > 
                                          <div class="form-row">
                                            &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                            <label class="col-md-2 control-label">Hobi 1     
                                            </label>
                                            <div class="col-md-6">
                                                <?php
                                                if ($data_hobi == '0') { ?>
                                                  <input type="text" name="dh_ket_hobi_1" class="form-control" value="" readonly>
                                                <?php }
                                                else{ ?>
                                                  <input type="text" name="dh_ket_hobi_1" class="form-control" value="<?php echo $data_hobi->dh_ket_hobi_1?>" readonly>
                                                <?php }
                                                ?>
                                            </div>
                                          </div>
                                        </br>

                                        <div class="form-row">
                                          &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                          <label class="col-md-2 control-label">Hobi 2
                                          </label>
                                          <div class="col-md-6">
                                                <?php
                                                if ($data_hobi == '0') { ?>
                                                 <input type="text" name="dh_ket_hobi_2" class="form-control" value="" readonly>
                                                <?php }
                                                else{ ?>
                                                 <input type="text" name="dh_ket_hobi_2" class="form-control" value="<?php echo $data_hobi->dh_ket_hobi_2?>" readonly>
                                                <?php }
                                                ?>
                                          </div>
                                        </div>
                                      </br>
                                      <div class="form-row">
                                        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                        <label class="col-md-2 control-label">Hobi 3
                                        </label>
                                        <div class="col-md-6">
                                            <?php
                                            if ($data_hobi == '0') { ?>
                                               <input type="text" name="dh_ket_hobi_3" class="form-control" value="" readonly>
                                            <?php }
                                            else{ ?>
                                              <input type="text" name="dh_ket_hobi_3" class="form-control" value="<?php echo $data_hobi->dh_ket_hobi_3?>" readonly>
                                            <?php }
                                            ?>
                                        </div>
                                      </div>
                                    </br>
                                  </br>
                                  <div class="form-actions">
                                    <div class="row">
                                      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                      <div class="col-md-offset-1 col-md-3">
                                      <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#data-hobi">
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


             



                              <div class="modal fade" id="data-hobi" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                              <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Edit data hobi</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  
                                  <div class="modal-body">
                                  <form method="post" action="edit_hobi">
                                  <div class="table-responsive">

                                    <div class="form-row">
                                      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;
                                      <div class="col-md-4">
                                          <?php
                                          if ($data_hobi == '0') { ?>
                                            <input type="hidden" name="dh_id" class="form-control" value="">
                                          <?php }
                                          else{ ?>
                                          <input type="hidden" name="dh_id" class="form-control" value="<?php echo $data_hobi->dh_id?>">
                                          <?php }
                                          ?>

                                          <?php
                                          if ($data_hobi == '0') { ?>
                                            <input type="hidden" name="di_no_ktp" class="form-control" value="">
                                          <?php }
                                          else{ ?>
                                            <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_hobi" class="form-control" value="<?php echo $data_hobi->di_no_ktp?>">
                                          <?php }
                                          ?>
                                      </div>
                                    </div>

                                    <table class="table table-bordered table-striped shadow hobi" > 
                                      <div class="form-row">
                                        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                        <label class="col-md-2 control-label">Hobi 1     
                                        </label>
                                        <div class="col-md-6">
                                            <?php
                                            if ($data_hobi == '0') { ?>
                                              <input type="text" name="dh_ket_hobi_1" class="form-control" value="" >
                                            <?php }
                                            else{ ?>
                                              <input type="text" name="dh_ket_hobi_1" class="form-control" value="<?php echo $data_hobi->dh_ket_hobi_1?>" >
                                            <?php }
                                            ?>
                                        </div>
                                      </div>
                                    </br>

                                    <div class="form-row">
                                      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                      <label class="col-md-2 control-label">Hobi 2
                                      </label>
                                      <div class="col-md-6">
                                            <?php
                                            if ($data_hobi == '0') { ?>
                                            <input type="text" name="dh_ket_hobi_2" class="form-control" value="" >
                                            <?php }
                                            else{ ?>
                                            <input type="text" name="dh_ket_hobi_2" class="form-control" value="<?php echo $data_hobi->dh_ket_hobi_2?>" >
                                            <?php }
                                            ?>
                                      </div>
                                    </div>
                                    </br>
                                    <div class="form-row">
                                    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                    <label class="col-md-2 control-label">Hobi 3
                                    </label>
                                    <div class="col-md-6">
                                        <?php
                                        if ($data_hobi == '0') { ?>
                                          <input type="text" name="dh_ket_hobi_3" class="form-control" value="" >
                                        <?php }
                                        else{ ?>
                                          <input type="text" name="dh_ket_hobi_3" class="form-control" value="<?php echo $data_hobi->dh_ket_hobi_3?>" >
                                        <?php }
                                        ?>
                                    </table>
                                    </div>
                                    
      </div>  
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Save changes</button>
      </form>
      </div>
    </div>
  </div>
</div>




<div class="panel-body">
                                    <h1>DATA ORGANISASI</h1>
                                    <div class="table-responsive">
                                      <table class="table table-bordered table-striped shadow organisasi" >
                                        <table class="table table-bordered" id="dynamic_field_organisasi">
                                        <tr>
                                          <th> Nama Organisasi </th>
                                          <th> Jabatan Awal Organisasi </th>
                                          <th> Jabatan Akhir Organisasi </th>
                                          <th> Tahun Bergabung Organisasi </th>
                                          <th> Tahun Keluar Organisasi </th>
                                          <th> Deskripsi </th>
                                        </tr>
                                        <tr>
                                          <?php
                                          foreach ($data_organisasi as $u) {
                                          ?>
                                          <td>
                                            <?php echo $u['do_nama_organisasi'] ?>
                                          </td>
                                          <td>
                                            <?php echo $u['do_jabatan_awal_organisasi'] ?>
                                          </td>
                                          <td>
                                            <?php echo $u['do_jabatan_akhir_organisasi'] ?>
                                          </td>
                                          <td>
                                            <?php echo $u['do_tahun_masuk_organisasi'] ?>
                                          </td>
                                          <td>
                                            <?php echo $u['do_tahun_keluar_organisasi'] ?>
                                          </td>
                                          <td>
                                            <textarea type="text" style="width: 200px;" class="form-control" readonly><?php echo $u['do_tahun_keluar_organisasi'] ?>
                                            </textarea>
                                          </td>
                                        </tr>
                                        <?php
                                        }
                                        ?>
                                      </table>
                                      <hr>
                                      <div class="form-actions">
                                        <div class="row">
                                          &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                          <div class="col-md-offset-1 col-md-3">
                                          <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#data-organisasi">
                                            <i class="fa fa-pencil-square-o"></i>
                                              Edit 
                                            </button>
                                          </div>
                                        </div>
                                      </div>
                                    </table>
                                  </br>
                                </div>
                              </div>
                            </div>
                            </div>
                            </br>
                            </form>



                            <div class="modal fade" id="data-organisasi" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                              <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Edit data Detail</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  <div class="modal-body">
                                  <form action="edit_organisasi" method="post">
                                  <div class="table-responsive">

                                      <table class="table table-bordered " >
                                        <table class="table table-bordered">
                                        <tr>
                                          <th> Nama Organisasi </th>
                                          <th> Jabatan Awal Organisasi </th>
                                          <th> Jabatan Akhir Organisasi </th>
                                          <th> Tahun Bergabung Organisasi </th>
                                          <th> Tahun Keluar Organisasi </th>
                                          <th> Deskripsi </th>
                                        </tr>
                                        <tr>
                                          <?php
                                          foreach ($data_organisasi as $u) {
                                          ?>
                                          <form action="edit_organisasi" method="post">
                                          
                                          <td>
                                           <input type="text" name="do_nama_organisasi" value="<?php echo $u['do_nama_organisasi'] ?>"> 
                                           <input type="hidden" name="do_id" value="<?php echo $u['do_id'] ?>"> 
                                          </td>
                                          <td>
                                            <input type="text" name="do_jabatan_awal_organisasi" value="<?php echo $u['do_jabatan_awal_organisasi'] ?>">
                                          </td>
                                          <td>
                                          <input type="text" name="do_jabatan_akhir_organisasi" value="<?php echo $u['do_jabatan_akhir_organisasi'] ?>">
                                            
                                          </td>
                                          <td>
                                          <input type="text" name="do_tahun_masuk_organisasi" value="<?php echo $u['do_tahun_masuk_organisasi'] ?>">
                                          
                                          </td>
                                          <td>
                                          <input type="text" name="do_tahun_keluar_organisasi" value=" <?php echo $u['do_tahun_keluar_organisasi'] ?>">
                                           
                                          </td>
                                          <td>
                                            <textarea type="text" name="" style="width: 200px;" class="form-control" ><?php echo $u['do_tahun_keluar_organisasi'] ?>
                                            </textarea>
                                          </td>
                                        </tr>
                                        <?php
                                        }
                                        ?>
                                      </table>
                                      <hr>
                                      </div>
                                   
                                  </br>
                             
                           
                            </br>






      </div>  
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Save changes</button>
      </form>
      </div>
    </div>
  </div>
</div>


<div class="panel-body">
                                    <div class="table-responsive">
                                      <table class="table table-bordered table-striped shadow minat" >
                                        <div class="form-row">
                                          &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;
                                          <div class="col-md-4">
                                            <?php
                                            if ($data_minat == '0') { ?>
                                               <input type="hidden" name="dm_id" class="form-control" value="">
                                            <?php }
                                            else{ ?>
                                              <input type="hidden" name="dm_id" class="form-control" value="<?php echo $data_minat->dm_id?>">
                                            <?php }
                                            ?>

                                            <?php
                                            if ($data_minat == '0') { ?>
                                               <input type="hidden" name="di_no_ktp" class="form-control" value="">
                                            <?php }
                                            else{ ?>
                                               <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_minat" class="form-control" value="<?php echo $data_minat->di_no_ktp?>">
                                            <?php }
                                            ?>
                                          </div>
                                        </div>
                                        <div class="form-row">
                                          &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                          <label class="col-md-2 control-label">Minat 1 

                                          </label>
                                          <div class="col-md-6">
                                            <?php
                                            if ($data_minat == '0') { ?>
                                              <select name="dm_minat_1" class="form-control" disabled="true">
                                              <option value="">-- Pilih --</option>
                                            </select>
                                            <?php }
                                            else{ ?>
                                              <select name="dm_minat_1" class="form-control" disabled="true">
                                              <option value="">-- Pilih --</option>
                                              <option <?php if($data_minat->dm_minat_1 == 'Sales & Distribution'){ echo 'selected'; }; ?>>Sales & Distribution</option>
                                              <option <?php if($data_minat->dm_minat_1 == 'Finance & Accounting'){ echo 'selected'; }; ?>>Finance & Accounting</option>
                                              <option <?php if($data_minat->dm_minat_1 == 'Warehouse Operation'){ echo 'selected'; }; ?>>Warehouse Operation</option>
                                              <option <?php if($data_minat->dm_minat_1 == 'Information & Communication Technology'){ echo 'selected'; }; ?>>Information & Communication Technology</option>
                                              <option <?php if($data_minat->dm_minat_1 == 'Human Resource Management'){ echo 'selected'; }; ?>>Human Resource Management</option>
                                              <option <?php if($data_minat->dm_minat_1 == 'General Affair'){ echo 'selected'; }; ?>>General Affair</option>
                                              <option <?php if($data_minat->dm_minat_1 == 'Internal Audit & Quality Management System'){ echo 'selected'; }; ?>>Internal Audit & Quality Management System</option>
                                              <option <?php if($data_minat->dm_minat_1 == 'Supply Chain'){ echo 'selected'; }; ?>>Supply Chain</option>
                                              </select>
                                            <?php }
                                            ?>
                                          </div>
                                        </div>
                                      </br>

                                      <div class="form-row">
                                        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                        <label class="col-md-2 control-label">Minat 2 

                                        </label>
                                        <div class="col-md-6">
                                          <?php
                                            if ($data_minat == '0') { ?>
                                              <select name="dm_minat_2" class="form-control" disabled="true">
                                              <option value="">-- Pilih --</option>
                                            </select>
                                            <?php }
                                            else{ ?>
                                              <select name="dm_minat_2" class="form-control" disabled="true">
                                              <option value="">-- Pilih --</option>
                                              <option <?php if($data_minat->dm_minat_2 == 'Sales & Distribution'){ echo 'selected'; }; ?>>Sales & Distribution</option>
                                              <option <?php if($data_minat->dm_minat_2 == 'Finance & Accounting'){ echo 'selected'; }; ?>>Finance & Accounting</option>
                                              <option <?php if($data_minat->dm_minat_2 == 'Warehouse Operation'){ echo 'selected'; }; ?>>Warehouse Operation</option>
                                              <option <?php if($data_minat->dm_minat_2 == 'Information & Communication Technology'){ echo 'selected'; }; ?>>Information & Communication Technology</option>
                                              <option <?php if($data_minat->dm_minat_2 == 'Human Resource Management'){ echo 'selected'; }; ?>>Human Resource Management</option>
                                              <option <?php if($data_minat->dm_minat_2 == 'General Affair'){ echo 'selected'; }; ?>>General Affair</option>
                                              <option <?php if($data_minat->dm_minat_2 == 'Internal Audit & Quality Management System'){ echo 'selected'; }; ?>>Internal Audit & Quality Management System</option>
                                              <option <?php if($data_minat->dm_minat_2 == 'Supply Chain'){ echo 'selected'; }; ?>>Supply Chain</option>
                                              </select>
                                            <?php }
                                            ?>
                                        </div>
                                      </div>
                                    </br>

                                    <div class="form-row">
                                      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                      <label class="col-md-2 control-label">Minat 3 

                                      </label>
                                      <div class="col-md-6">
                                        <?php
                                            if ($data_minat == '0') { ?>
                                              <select name="dm_minat_3" class="form-control" disabled="true">
                                              <option value="">-- Pilih --</option>
                                            </select>
                                            <?php }
                                            else{ ?>
                                              <select name="dm_minat_3" class="form-control" disabled="true">
                                              <option value="">-- Pilih --</option>
                                              <option <?php if($data_minat->dm_minat_3 == 'Sales & Distribution'){ echo 'selected'; }; ?>>Sales & Distribution</option>
                                              <option <?php if($data_minat->dm_minat_3 == 'Finance & Accounting'){ echo 'selected'; }; ?>>Finance & Accounting</option>
                                              <option <?php if($data_minat->dm_minat_3 == 'Warehouse Operation'){ echo 'selected'; }; ?>>Warehouse Operation</option>
                                              <option <?php if($data_minat->dm_minat_3 == 'Information & Communication Technology'){ echo 'selected'; }; ?>>Information & Communication Technology</option>
                                              <option <?php if($data_minat->dm_minat_3 == 'Human Resource Management'){ echo 'selected'; }; ?>>Human Resource Management</option>
                                              <option <?php if($data_minat->dm_minat_3 == 'General Affair'){ echo 'selected'; }; ?>>General Affair</option>
                                              <option <?php if($data_minat->dm_minat_3 == 'Internal Audit & Quality Management System'){ echo 'selected'; }; ?>>Internal Audit & Quality Management System</option>
                                              <option <?php if($data_minat->dm_minat_3 == 'Supply Chain'){ echo 'selected'; }; ?>>Supply Chain</option>
                                              </select>
                                            <?php }
                                            ?>
                                      </div>
                                    </div>
                                  </br>
                                </br>
                                <div class="form-actions">
                                  <div class="row">
                                    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                    <div class="col-md-offset-1 col-md-3">
                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#data-minat">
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
                              </div>
                              </form>
                          

                              <div class="modal fade" id="data-minat" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                              <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Edit data Detail</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  <div class="modal-body">
                                  <form method="post" action="edit_minat">
                                 
                                  <div class="table-responsive">
                                      <table class="table table-bordered table-striped shadow minat" >
                                        <div class="form-row">
                                          &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;
                                          <div class="col-md-4">
                                            <?php
                                            if ($data_minat == '0') { ?>
                                               <input type="hidden" name="dm_id" class="form-control" value="">
                                            <?php }
                                            else{ ?>
                                              <input type="hidden" name="dm_id" class="form-control" value="<?php echo $data_minat->dm_id?>">
                                            <?php }
                                            ?>

                                            <?php
                                            if ($data_minat == '0') { ?>
                                               <input type="hidden" name="di_no_ktp" class="form-control" value="">
                                            <?php }
                                            else{ ?>
                                               <input type="hidden" name="di_no_ktp" id="nomor_ktp_data_minat" class="form-control" value="<?php echo $data_minat->di_no_ktp?>">
                                            <?php }
                                            ?>
                                          </div>
                                        </div>
                                        <div class="form-row">
                                          &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                          <label class="col-md-2 control-label">Minat 1 

                                          </label>
                                          <div class="col-md-6">
                                            <?php
                                            if ($data_minat == '0') { ?>
                                              <select name="dm_minat_1" class="form-control" >
                                              <option value="">-- Pilih --</option>
                                            </select>
                                            <?php }
                                            else{ ?>
                                              <select name="dm_minat_1" class="form-control">
                                              <option value="">-- Pilih --</option>
                                              <option <?php if($data_minat->dm_minat_1 == 'Sales & Distribution'){ echo 'selected'; }; ?>>Sales & Distribution</option>
                                              <option <?php if($data_minat->dm_minat_1 == 'Finance & Accounting'){ echo 'selected'; }; ?>>Finance & Accounting</option>
                                              <option <?php if($data_minat->dm_minat_1 == 'Warehouse Operation'){ echo 'selected'; }; ?>>Warehouse Operation</option>
                                              <option <?php if($data_minat->dm_minat_1 == 'Information & Communication Technology'){ echo 'selected'; }; ?>>Information & Communication Technology</option>
                                              <option <?php if($data_minat->dm_minat_1 == 'Human Resource Management'){ echo 'selected'; }; ?>>Human Resource Management</option>
                                              <option <?php if($data_minat->dm_minat_1 == 'General Affair'){ echo 'selected'; }; ?>>General Affair</option>
                                              <option <?php if($data_minat->dm_minat_1 == 'Internal Audit & Quality Management System'){ echo 'selected'; }; ?>>Internal Audit & Quality Management System</option>
                                              <option <?php if($data_minat->dm_minat_1 == 'Supply Chain'){ echo 'selected'; }; ?>>Supply Chain</option>
                                              </select>
                                            <?php }
                                            ?>
                                          </div>
                                        </div>
                                      </br>

                                      <div class="form-row">
                                        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                        <label class="col-md-2 control-label">Minat 2 

                                        </label>
                                        <div class="col-md-6">
                                          <?php
                                            if ($data_minat == '0') { ?>
                                              <select name="dm_minat_2" class="form-control" >
                                              <option value="">-- Pilih --</option>
                                            </select>
                                            <?php }
                                            else{ ?>
                                              <select name="dm_minat_2" class="form-control" >
                                              <option value="">-- Pilih --</option>
                                              <option <?php if($data_minat->dm_minat_2 == 'Sales & Distribution'){ echo 'selected'; }; ?>>Sales & Distribution</option>
                                              <option <?php if($data_minat->dm_minat_2 == 'Finance & Accounting'){ echo 'selected'; }; ?>>Finance & Accounting</option>
                                              <option <?php if($data_minat->dm_minat_2 == 'Warehouse Operation'){ echo 'selected'; }; ?>>Warehouse Operation</option>
                                              <option <?php if($data_minat->dm_minat_2 == 'Information & Communication Technology'){ echo 'selected'; }; ?>>Information & Communication Technology</option>
                                              <option <?php if($data_minat->dm_minat_2 == 'Human Resource Management'){ echo 'selected'; }; ?>>Human Resource Management</option>
                                              <option <?php if($data_minat->dm_minat_2 == 'General Affair'){ echo 'selected'; }; ?>>General Affair</option>
                                              <option <?php if($data_minat->dm_minat_2 == 'Internal Audit & Quality Management System'){ echo 'selected'; }; ?>>Internal Audit & Quality Management System</option>
                                              <option <?php if($data_minat->dm_minat_2 == 'Supply Chain'){ echo 'selected'; }; ?>>Supply Chain</option>
                                              </select>
                                            <?php }
                                            ?>
                                        </div>
                                      </div>
                                    </br>

                                    <div class="form-row">
                                      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                                      <label class="col-md-2 control-label">Minat 3 

                                      </label>
                                      <div class="col-md-6">
                                        <?php
                                            if ($data_minat == '0') { ?>
                                              <select name="dm_minat_3" class="form-control" >
                                              <option value="">-- Pilih --</option>
                                            </select>
                                            <?php }
                                            else{ ?>
                                              <select name="dm_minat_3" class="form-control" >
                                              <option value="">-- Pilih --</option>
                                              <option <?php if($data_minat->dm_minat_3 == 'Sales & Distribution'){ echo 'selected'; }; ?>>Sales & Distribution</option>
                                              <option <?php if($data_minat->dm_minat_3 == 'Finance & Accounting'){ echo 'selected'; }; ?>>Finance & Accounting</option>
                                              <option <?php if($data_minat->dm_minat_3 == 'Warehouse Operation'){ echo 'selected'; }; ?>>Warehouse Operation</option>
                                              <option <?php if($data_minat->dm_minat_3 == 'Information & Communication Technology'){ echo 'selected'; }; ?>>Information & Communication Technology</option>
                                              <option <?php if($data_minat->dm_minat_3 == 'Human Resource Management'){ echo 'selected'; }; ?>>Human Resource Management</option>
                                              <option <?php if($data_minat->dm_minat_3 == 'General Affair'){ echo 'selected'; }; ?>>General Affair</option>
                                              <option <?php if($data_minat->dm_minat_3 == 'Internal Audit & Quality Management System'){ echo 'selected'; }; ?>>Internal Audit & Quality Management System</option>
                                              <option <?php if($data_minat->dm_minat_3 == 'Supply Chain'){ echo 'selected'; }; ?>>Supply Chain</option>
                                              </select>
                                            <?php }
                                            ?>
                                      </div>
                                    </div>
                                  </table>
                                  </div>
                                </div>  
                                <div class="modal-footer">
                                  <button type="submit" class="btn btn-primary">Save changes</button>
                                </form>
                                </div>
                              </div>
                            </div>
                          </div>
   
</div>


<script type="text/javascript">

$(document).ready(function(){
  //Pertama sembunyikan elemen class gambar
        $('.data-induk').hide(); 
        $('.data-detail').hide();        
        $('.data-pendidikan').hide();        
        $('.data-keluarga').hide();        
        $('.data-pengalaman').hide();        
        $('.data-keahlian').hide();        
        $('.data-hobi').hide();        
        $('.data-pelatihan').hide();        
        $('.data-bahasa').hide();        
        $('.data-organisasi').hide();        
        $('.data-minat').hide();        
        

//   // //Ketika elemen class tampil di klik maka elemen class gambar tampil
       $('.show-induk').click(function(){
  $('.data-satu').show();
       });
      $('.show-dua').click(function(){
  $('.tampil-dua').show();
       });
       $('.show-tiga').click(function(){
  $('.tampil-tiga').show();
       });
      $('.show-empat').click(function(){
 $('.tampil-empat').show();
      });
       $('.show-lima').click(function(){
  $('.data-lima').show();
       });
      $('#tampil_3').click(function(){
  $('#data_akhir').show();
       });

//   //Ketika elemen class sembunyi di klik maka elemen class gambar sembunyi
//         // $('.sembunyi').click(function(){
//    //Sembunyikan elemen class gambar
//   //  $('.gambar').hide();        
//   //       });

       });
</script>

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
 <script src="<?php echo base_url();?>ssets/vendor/waypoints/jquery.waypoints.min.js"></script>
 <script src="<?php echo base_url();?>assets/vendor/venobox/venobox.min.js"></script>
 <script src="<?php echo base_url();?>assets/vendor/aos/aos.js"></script>

 <!-- Template Main JS File -->
 <script src="<?php echo base_url();?>assets/js/main.js"></script>

</body>

</html>