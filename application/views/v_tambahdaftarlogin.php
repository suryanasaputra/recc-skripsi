<div class="card">
  <div class="card-header">
    <h2>TAMBAH DAFTAR LOGIN</h2>
  </div>
  <div class="card-body">
    <form id="demo-form2" action="<?php echo base_url('c_kandidat/tambah_aksi'); ?>" method="post" data-parsley-validate class="form-horizontal form-label-left" enctype="multipart/form-data">

      <!-- Posisi -->
      <div class="form-group row">
        <label class="col-md-2 col-form-label" for="posisi">Posisi <span class="required">*</span></label>
        <div class="col-md-6">
          <input type="hidden" id="di_no_ktp" name="noktp" value="<?php echo $data_induk->di_no_ktp; ?>">
          <input type="hidden" id="di_id" name="di_id" value="<?php echo $data_induk->di_id; ?>">
          <input type="hidden" id="status_daftar" name="status_daftar" value="1">
          \ <input type="hidden" class="form-control" value="<?php echo $id_lamaran ?>" readonly name="id_lamaran">
        </div>
      </div>
      <input type="hidden" class="form-control" id="posisi" class="form-control" name="posisi" value="<?php

                                                                                                      $rand = rand(10, 50);
                                                                                                      $jabatan = $data_induk->posisi;
                                                                                                      // echo $jabatan ;
                                                                                                      // die;
                                                                                                      // $curl = curl_init();
                                                                                                      // curl_setopt($curl, CURLOPT_URL,"http://hrd.tvip.co.id/rest_server/master/jabatan/index?no_jabatan_karyawan=$jabatan");
                                                                                                      // curl_setopt($curl, CURLOPT_RETURNTRANSFER,1);
                                                                                                      // $result = curl_exec($curl);
                                                                                                      // curl_close($curl);

                                                                                                      // $result = json_decode($result, true);

                                                                                                      require 'vendor/autoload.php';

                                                                                                      use GuzzleHttp\Client;


                                                                                                      $client = new Client([
                                                                                                        'base_uri' => 'https://hrd.tvip.co.id/'
                                                                                                      ]);

                                                                                                      $respon = $client->request('GET', "rest_server/master/jabatan/index?no_jabatan_karyawan=$jabatan", ['auth' => ['admin', 'Databa53']]);

                                                                                                      $result = Json_decode($respon->getBody()->getContents(), true);




                                                                                                      echo $jabatan;

                                                                                                      ?>" readonly>

      <!-- Usernama -->
      <div class="form-group row">
        <label class="col-md-2 col-form-label" for="usernama">Usernama <span class="required">*</span></label>
        <div class="col-md-6">
          <input type="text" id="usernama" class="form-control" name="usernama" value="<?php echo $data_induk->di_nama_lengkap ?>" readonly>
        </div>
      </div>

      <!-- Username -->
      <div class="form-group row">
        <label class="col-md-2 col-form-label" for="username">Username <span class="required">*</span></label>
        <div class="col-md-6">
          <input type="text" id="username" class="form-control" value="<?= $data_induk->di_nama_lengkap ?><?php echo $id_lamaran; ?>" readonly name="username" required>
        </div>
      </div>

      <!-- Password -->
      <div class="form-group row">
        <label class="col-md-2 col-form-label" for="password">Password <span class="required">*</span></label>
        <div class="col-md-6">
          <input type="text" id="password" class="form-control" name="password" required>
        </div>
      </div>

      <div class="ln_solid"></div>

      <!-- Buttons -->
      <div class="form-group row">
        <div class="col-md-6">
          <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> SIMPAN</button>
          <button class="btn btn-primary" type="reset"><i class="fa fa-refresh"></i> RESET</button>
          <a href="<?php echo base_url('c_kandidat/test_cv'); ?>" class="btn btn-danger" title="BATAL"><i class="fa fa-refresh"></i> BATAL</a>
        </div>
      </div>
    </form>
  </div>
</div>