<?php

require 'vendor/autoload.php';

use GuzzleHttp\Client;

?>

<div class="card mt-4">
    <div class="card-header bg-light text-white ">
        <a href="<?= base_url(); ?>c_interview/listviewacount" class='btn btn-sm btn-danger'><span class='fas fa-reply'></span></a>

    </div>
    <div class="card-body">
        <form id="formubah" action="<?php echo base_url('c_interview/insertAcount'); ?>" method="post">
            <div class="form-group">
                <label for="nama">Nama <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama lengkap" required>
            </div>
            <div class="form-group">
                <label for="username">Jabatan <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username" required>
            </div>
            <div class="form-group">
                <label for="username">Username <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username" required>
            </div>
            <div class="form-group">
                <label for="password">Password <span class="text-danger">*</span></label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
            </div>
            <div class="mt-3">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>