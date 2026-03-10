<?php

require 'vendor/autoload.php';

use GuzzleHttp\Client;

?>


<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css">


<div class="right_col" role="main">
    <div class="row">
        <div class="col-md-12 col-sm-12">
            <div class="card">

                <div class="card-body">
                    <!-- Buttons -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                        </div>
                    </div>
                    <!-- Modal Pilihan Field -->
                    <div class="modal fade" id="exportModal" tabindex="-1" aria-labelledby="exportModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <form id="exportForm" action="<?= base_url('export/ke_excel') ?>" method="post">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exportModalLabel">Pilih Kolom untuk Export Excel</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="fields[]" value="nama" id="fieldNama">
                                            <label class="form-check-label" for="fieldNama">Nama</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="fields[]" value="email" id="fieldEmail">
                                            <label class="form-check-label" for="fieldEmail">Email</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="fields[]" value="no_hp" id="fieldNoHP">
                                            <label class="form-check-label" for="fieldNoHP">No HP</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="fields[]" value="alamat" id="fieldAlamat">
                                            <label class="form-check-label" for="fieldAlamat">Alamat</label>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-success">Export</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- DataTable -->
                    <div class="table-responsive">
                        <table id="datatable" class="table table-striped table-bordered">
                            <thead class="text-center bg-light">
                                <tr>
                                    <th>NO</th>
                                    <th>Tanggal</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Password</th>
                                    <th>Token</th>
                                    <th>Jabatan yang dilamar</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                // var_dump($data);
                                // die;
                                foreach ($data as $a) { ?>
                                    <tr>
                                        <td><?= htmlspecialchars($no++); ?></td>
                                        <td><?= htmlspecialchars($a->tanggal); ?></td>
                                        <td><?= htmlspecialchars($a->nama); ?></td>
                                        <td><?= htmlspecialchars($a->email); ?></td>
                                        <td><?= htmlspecialchars($a->password); ?></td>
                                        <td><?= htmlspecialchars($a->token); ?></td>
                                        <td>
                                            <?php
                                            $jabatan = $a->posisi;
                                            if ($jabatan != 0) {
                                                $client = new Client(['base_uri' => 'https://hrd.tvip.co.id/']);
                                                $response = $client->request('GET', "rest_server/master/jabatan/index?no_jabatan_karyawan=$jabatan", [
                                                    'auth' => ['admin', 'Databa53'],
                                                    'curl' => [
                                                        CURLOPT_SSL_VERIFYPEER => false,
                                                        CURLOPT_SSL_VERIFYHOST => false,
                                                    ],
                                                ]);
                                                $result = json_decode($response->getBody()->getContents(), true);
                                                echo htmlspecialchars($result['data'][0]["jabatan_karyawan"] ?? 'N/A');
                                            } else {
                                                echo "-";
                                            }
                                            ?>
                                        </td>

                                        <?php if ($a->active == 0) { ?>
                                            <td>
                                                <div class="badge badge-phoenix fs-10 text-dark badge-phoenix-secondary"><span class="fw-bold">Belum verifikasi</span><span class="ms-1 fas fa-ban"></span></div>
                                            </td>
                                        <?php } else { ?>
                                            <?php if ($a->status == null) { ?>
                                                <td>
                                                    <div class="badge badge-phoenix fs-10 text-danger badge-phoenix-warning"><span class="fw-bold">Belum Melamar</span><span class="ms-1 fas fa-stream"></span></div>
                                                </td>
                                            <?php } else { ?>
                                                <td>
                                                    <div class="badge badge-phoenix fs-10  text-success badge-phoenix-success"><span class="fw-bold">Sudah Melamar</span><span class="ms-1 fas fa-check"></span></div>
                                                </td>
                                            <?php } ?>
                                        <?php } ?>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>