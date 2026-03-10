<div class="container-xxl flex-grow-1 container-p-y">

    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card">
                <div class="card-header text-center">
                    <h5 class="mb-0">Set Pewawancara</h5>
                </div>

                <div class="card-body">
                    <form id="formubah"
                        action="<?= base_url('c_psikotes/update_status_rekomendasioff'); ?>"
                        method="post">

                        <!-- Nama -->
                        <div class="mb-3">
                            <label class="form-label">
                                Nama Pewawancara <span class="text-danger">*</span>
                            </label>
                            <input type="hidden" name="nama" value='<?= $nama ?>'>
                            <input type="hidden" name="id_lamaran" value='<?= $id_lamaran ?>'>
                            <select name="pewawancara" class='form-select' required id="">
                                <option value=''>-- Pilih Pewawancara-- </option>
                                <?php foreach ($pewawancara as $key => $value) { ?>
                                    <option value='<?= $value->id_user ?>'><?= $value->username ?></option>
                                <?php } ?>
                            </select>

                            <div class="mb-3">
                                <label for="tanggal_interview" class="form-label">Tanggal Interview</label>
                                <input type="date" class="form-control" id="tanggal_interview" name="tanggal_interview" required>
                            </div>
                            <div class="mb-3">
                                <label for="jam_interview" class="form-label">Jam Interview</label>
                                <input type="time" class="form-control" id="jam_interview" name="jam_interview" required>
                            </div>
                            <div class="mb-3">
                                <label for="jam_interview" class="form-label">Lokasi</label>
                                <select name="lokasi" class='form-select' onchange='chekinterview(this.value)' id="">
                                    <option value="">Pilih Lokasi</option>
                                    <option value="pusat">Kantor Pusat</option>
                                    <option value="online">Online</option>
                                </select>
                            </div>
                            <div class="mb-3 url">
                                <label for="jam_interview" class="form-label">Link</label>
                                <input type="url" name="" class='form-control' id="">
                            </div>

                            <!-- Button -->
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary mt-5">
                                    Simpan
                                </button>
                            </div>

                    </form>
                </div>
            </div>

        </div>
    </div>

</div>

<script>
    function chekinterview(x) {

        if (x == 'online') {

            $(".url").show();

        } else {

            $(".url").hide();
        }


    }
</script>