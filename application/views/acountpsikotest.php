<div class="card">


    <div class="container p-4">

        <div class="row">
            <div class="col">

                <a href="<?= base_url(); ?>c_interview/listviewacount" class='btn btn-sm btn-danger'><span class='fas fa-reply'></span></a>
            </div>
        </div>
        <h5 class="text-center mb-4">Form Input Akun Psikotes</h5>
        <form id="formubah" action="<?= base_url('c_interview/insertAcountpsikotest'); ?>" method="post">
            <div class="row">
                <!-- Nama -->
                <div class="col-md-6 mb-3">
                    <label for="nama" class="form-label">Nama <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="nama" id="nama" placeholder="Masukkan nama" required>
                </div>

                <!-- Username -->
                <div class="col-md-6 mb-3">
                    <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="username" id="username" placeholder="Masukkan username" required>
                </div>
            </div>

            <div class="row">
                <!-- Password -->
                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label">Jabatan <span class="text-danger">*</span></label>
                    <select id="pewawancara_1" class="form-control" onchange="getapi(this.value)" style="width: 380px;" name="jabatan" required>
                        <option value="">Pilih Jabatan</option>

                        <?php

                        require 'vendor/autoload.php';

                        use GuzzleHttp\Client;


                        $client = new Client([
                            'base_uri' => 'https://hrd.tvip.co.id/'
                        ]);

                        $respon = $client->request(
                            'GET',
                            "rest_server/master/jabatan/index",
                            [
                                'auth' => ['admin', 'Databa53'],
                                'curl' => [
                                    CURLOPT_SSL_VERIFYPEER => false,
                                    CURLOPT_SSL_VERIFYHOST => false
                                ]
                            ]
                        );

                        $array = Json_decode($respon->getBody()->getContents(), true);

                        $total = count($array['data']);


                        // echo $jumlah;
                        // var_dump($array);

                        for ($i = 0; $i < $total; $i++) {
                        ?>



                            <option value="<?= $array['data'][$i]['no_jabatan_karyawan']; ?>"> <?= $array['data'][$i]['jabatan_karyawan']; ?></option>


                        <?php } ?>
                    </select> </div>
                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                    <input type="password" class="form-control" name="password" id="password" placeholder="Masukkan password" required>
                </div>
            </div>

            <div class="row">
                <!-- Password -->
                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label">No Hp <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" name="nohp" id="password" placeholder="Masukkan No hp" required>
                </div>

                <!-- <div class="col-md-6 mb-3">
                    <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                    <input type="password" class="form-control" name="password" id="password" placeholder="Masukkan password" required>
                </div> -->
            </div>

            <!-- Tombol Simpan -->
            <div class="mt-4">
                <button class="btn btn-primary px-4" type="submit">Simpan</button>
            </div>
        </form>
    </div>
</div>