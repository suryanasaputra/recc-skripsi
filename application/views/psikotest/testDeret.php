<section class="content-wrapper">

    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="row justify-content-center mb-4">
            <div id="app"></div>
        </div>

        <?php if (!$this->session->userdata('mulai_ketelitian2')) : ?>

            <form id="form_jawab" action="<?= site_url('test/simpan_jawaban') ?>" method="post">

                <?php foreach ($soal as $row): ?>
                    <div class="card mb-3">
                        <div class="card-header bg-primary text-white">
                            SOAL <?= $row->id ?>
                        </div>

                        <div class="card-body">
                            <table class="table table-bordered">
                                <tr>
                                    <td><?= $row->deskripsi_ketelitian_a ?></td>
                                    <td><?= $row->deskripsi_ketelitian_b ?></td>
                                    <td><?= $row->deskripsi_ketelitian_c ?></td>
                                    <td><?= $row->deskripsi_ketelitian_d ?></td>
                                    <td><?= $row->deskripsi_ketelitian_e ?></td>
                                    <td><?= $row->deskripsi_ketelitian_f ?></td>
                                    <td>
                                        <input type="text" class="form-control"
                                            name="jawaban_1<?= $row->id ?>"
                                            value="<?= $row->jawab_1 ?>">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control"
                                            name="jawaban_2<?= $row->id ?>"
                                            value="<?= $row->jawab_2 ?>">
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                <?php endforeach; ?>

                <button class="btn btn-primary btn-lg w-100">SUBMIT</button>
            </form>

        <?php endif; ?>

    </div>
</section>