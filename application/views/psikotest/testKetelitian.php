<div class="container-xxl flex-grow-1 container-p-y">

    <div class="card mb-4 text-center">
        <div id="app"></div>
        <h4 class="mt-3">Tes Ketelitian </h4>
    </div>

    <form id="form_jawab">

        <div class="row">
            <?php foreach ($soal as $row): ?>
                <div class="col-md-4 mb-3">
                    <div class="card p-3">
                        <div class="row">
                            <div class="col-4"><?= $row->deskripsi_ketelitian_a ?></div>
                            <div class="col-4"><?= $row->deskripsi_ketelitian_b ?></div>
                            <div class="col-4" id="jawaban<?= $row->id ?>">

                                <?php if (!$row->jawaban_score): ?>
                                    <button class="btn btn-success btn-sm"
                                        onclick="jawab('<?= $row->id ?>','B');return false;">B</button>
                                    <button class="btn btn-danger btn-sm"
                                        onclick="jawab('<?= $row->id ?>','S');return false;">S</button>
                                    <input type="hidden" name="jawaban<?= $row->id ?>" id="form_<?= $row->id ?>">
                                <?php else: ?>
                                    <b><?= $row->jawaban_score == 'B' ? 'BENAR' : 'SALAH' ?></b>
                                <?php endif; ?>

                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach ?>
        </div>

        <div class="text-center mt-4">
            <button class="btn btn-primary btn-lg">SUBMIT</button>
        </div>

    </form>
</div>
<script>
    function jawab(id, val) {
        $('#form_' + id).val(val);
        $('#jawaban' + id).html('<b>' + (val == 'B' ? 'BENAR' : 'SALAH') + '</b>');

        $.post("<?= base_url('test/simpan_jawaban') ?>",
            $('#form_jawab').serialize()
        );
    }

    $('#form_jawab').submit(function(e) {
        e.preventDefault();
        window.location = "<?= base_url('test/startDeterAngka') ?>";

    });
</script>