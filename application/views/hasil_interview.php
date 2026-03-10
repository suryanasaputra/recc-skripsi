<?php
require 'vendor/autoload.php';

use GuzzleHttp\Client;
?>

<div class="container-xxl flex-grow-1 container-p-y">

    <!-- PAGE TITLE -->
    <div class="row mb-4">
        <div class="col">
            <h4 class="fw-bold mb-0">Hasil Interview</h4>
        </div>
    </div>

    <!-- MODAL PKWT -->
    <div class="modal fade" id="dua" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form method="post" action="<?= base_url(); ?>c_interview/send">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Undangan PKWT</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label">Nama Lengkap</label>
                                <input class="form-control nama" name="nama_lengkap" readonly>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">No KTP</label>
                                <input class="form-control ktp" name="no_ktp" readonly>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Jam Kedatangan</label>
                                <input type="time" class="form-control" name="jam_pkwt" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Tanggal Kedatangan</label>
                                <input type="date" class="form-control" name="tanggal_pkwt" min="<?= date('Y-m-d'); ?>" required>
                                <input type="hidden" class="id" name="id_lamaran">
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Kirim</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- FILTER -->


    <!-- TABLE -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="datatable" class="table table-bordered table-striped align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama</th>
                            <th>No KTP</th>
                            <th>Posisi</th>
                            <th>Pendidikan</th>
                            <th>Usia</th>
                            <th>Observasi</th>
                            <th>Pengalaman</th>
                            <th>Kelebihan</th>
                            <th>Kekurangan</th>
                            <th>Catatan</th>
                            <th>Kesimpulan</th>
                            <th>Pewawancara 1</th>
                            <th>Pewawancara 2</th>
                            <th>Pewawancara 3</th>
                            <th>Undangan</th>
                            <th>Status Email</th>
                            <th>Cetak</th>
                            <th>PKWT</th>
                        </tr>
                    </thead>

                    <tbody class="text-center">
                        <?php $no = 1;
                        foreach ($interview as $u): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $u->waktu ?></td>
                                <td class="text-start"><?= $u->nama_lengkap ?></td>
                                <td><?= $u->no_ktp ?></td>

                                <td>
                                    <?php echo $u->posisi;
                                    ?>
                                </td>

                                <td><?= $u->pendidikan ?></td>
                                <td><?= $u->umur ?></td>

                                <td><?= ["", "SANGAT BAIK", "BAIK", "KURANG", "SANGAT KURANG"][$u->nilai_pertama]; ?></td>
                                <td><?= ["", "SANGAT BAIK", "BAIK", "KURANG", "SANGAT KURANG"][$u->nilai_kedua]; ?></td>

                                <td><?= $u->kelebihan ?></td>
                                <td><?= $u->kekurangan ?></td>
                                <td><?= $u->catatan_khusus ?></td>

                                <td>
                                    <?php if ($u->kesimpulan == 1): ?>
                                        <span class="badge bg-success">Disarankan</span>
                                    <?php elseif ($u->kesimpulan == 2): ?>
                                        <span class="badge bg-warning">Dipertimbangkan</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Tidak Disarankan</span>
                                    <?php endif; ?>
                                </td>

                                <td><?= $u->pewawancara_satu ?></td>
                                <td><?= $u->pewawancara_dua ?></td>
                                <td><?= $u->pewawancara_tiga ?></td>

                                <td>
                                    <button class="btn btn-sm btn-primary kirim"
                                        data-bs-toggle="modal"
                                        data-bs-target="#dua"
                                        <?= ($u->kesimpulan != 1 || $u->jam_masuk) ? 'disabled' : '' ?>
                                        nama_data="<?= $u->nama_lengkap ?>"
                                        ktp_data="<?= $u->no_ktp ?>"
                                        id_data="<?= $u->id_lamaran ?>">
                                        Kirim
                                    </button>
                                </td>

                                <td class="text-start">
                                    <?= $u->status_send_email
                                        ? "Email dikirim {$u->status_send_email}x"
                                        : "Belum pernah kirim" ?>
                                </td>

                                <td>
                                    <a href="<?= base_url(); ?>c_interview/cetak/<?= $u->id ?>"
                                        class="btn btn-sm btn-primary">Print</a>
                                </td>

                                <td>
                                    <?php if ($u->status_send_email && $u->jam_masuk && !$u->id_histori): ?>
                                        <a href="<?= base_url(); ?>c_interview/form_pkwt/<?= $u->id_lamaran ?>"
                                            class="btn btn-sm btn-primary">PKWT</a>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-secondary" disabled>PKWT</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>
            </div>
        </div>
    </div>

</div>