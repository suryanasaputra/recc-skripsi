<div class="card shadow-sm mt-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">📄 Screening CV Pelamar</h5>
    </div>

    <div class="card-body">
        <!-- Tabs Section -->
        <ul class="nav nav-tabs" id="lamaranTab" role="tablist">
            <li class="nav-item" role="presentation">
                <a class="nav-link active" id="accepted-tab" data-bs-toggle="tab" href="#accepted" role="tab" aria-controls="accepted" aria-selected="true">Diterima</a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link" id="rejected-tab" data-bs-toggle="tab" href="#rejected" role="tab" aria-controls="rejected" aria-selected="false">Ditolak</a>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content mt-4" id="lamaranTabContent">
            <!-- Diterima Tab -->
            <div class="tab-pane fade show active" id="accepted" role="tabpanel" aria-labelledby="accepted-tab">
                <div class="table-responsive mt-5">
                    <table id="datatable" class="table table-hover align-middle">
                        <thead class="table-primary">
                            <tr class="text-center small">
                                <th>No</th>
                                <th>Foto</th>
                                <th>Posisi</th>
                                <th>Tgl Melamar</th>
                                <th>Nama</th>
                                <th>Resume</th>
                                <th>Nilai CV</th>
                                <th>Validitas</th>
                                <th>Rata</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($kandidat as $u) : if ($u->status_lamaran == 3 || $u->status_lamaran == 2) : ?>
                                    <tr class="text-center small">
                                        <td><?= $no++; ?></td>
                                        <td><img src="<?= base_url() ?>uploads/pasfoto/<?= $u->pasFoto; ?>" style="width:60px; height:auto; border-radius:6px;" alt=""></td>
                                        <td><?= $u->NamaJabatan ?? '-'; ?></td>
                                        <td><?= $u->tanggal_pelamar; ?></td>
                                        <td><?= $u->nama ?? '-'; ?></td>
                                        <td><a href="<?= base_url('c_kandidat/downloadcv/' . $u->id_user) ?>" class="btn btn-sm btn-info"><i class="icon-base ri ri-arrow-down-circle-line"></i></a></td>
                                        <td><?= $u->nilai_cv; ?></td>
                                        <td><?= $u->nilai_validasi; ?></td>
                                        <td><strong><?= $u->nilai_cv && $u->nilai_validasi ? ($u->nilai_cv + $u->nilai_validasi) / 2 : '-'; ?></strong></td>
                                        <?php if ($u->status_lamaran == 2) { ?>
                                            <td><span class="badge bg-primary">Menunggu</span></td>
                                        <?php } else if ($u->status_lamaran == 3) { ?>
                                            <td><span class="badge bg-success">Diterima</span></td>
                                        <?php } ?>
                                        <?php if ($u->status_lamaran == 2) { ?>
                                            <td><a href="<?= base_url('c_kandidat/detail_kandidat/' . $u->id_user) ?>" class="btn btn-sm btn-success" title="">Detail</a></td>
                                        <?php } else if ($u->status_lamaran == 3) { ?>
                                            <td><a href="<?= base_url('c_kandidat/tambahdaftarlogin/' . $u->id_lam . '/' . urlencode($u->email)) ?>" class="btn btn-sm btn-success" title="Daftarkan Akun" onclick="confirm('Apakah Anda ingin memberi akses psikotest?')"><i class="icon-base ri ri-map-pin-user-line"></i></a></td>
                                        <?php } ?>
                                    </tr>
                            <?php endif;
                            endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Ditolak Tab -->
            <div class="tab-pane fade" id="rejected" role="tabpanel" aria-labelledby="rejected-tab">
                <div class="table-responsive mt-5">
                    <table id="datatable" class="table table-hover align-middle">
                        <thead class="table-primary">
                            <tr class="text-center small">
                                <th>No</th>
                                <th>Foto</th>
                                <th>Posisi</th>
                                <th>Tgl Melamar</th>
                                <th>Nama</th>
                                <th>Resume</th>
                                <th>Nilai CV</th>
                                <th>Validitas</th>
                                <th>Rata</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($kandidat as $u) : if ($u->status_lamaran == 1) : ?>
                                    <tr class="text-center small">
                                        <td><?= $no++; ?></td>
                                        <td><!-- Foto --></td>
                                        <td><?= $u->posisi ?? '-'; ?></td>
                                        <td><?= $u->tanggal_pelamar; ?></td>
                                        <td><?= $u->namaLengkap; ?></td>
                                        <td><a href="<?= base_url('c_kandidat/downloadcv/' . $u->id_user) ?>" class="btn btn-sm btn-info"><i class="icon-base ri ri-arrow-down-circle-line"></i></a></td>
                                        <td><?= $u->nilai_cv; ?></td>
                                        <td><?= $u->nilai_validasi; ?></td>
                                        <td><strong><?= $u->nilai_cv && $u->nilai_validasi ? ($u->nilai_cv + $u->nilai_validasi) / 2 : '-'; ?></strong></td>
                                        <td><span class="badge bg-danger">Ditolak</span></td>
                                        <td><a href="<?= base_url('c_kandidat/detail_kandidat/' . $u->id_user . '/' . $u->id_lam); ?>" class="btn btn-sm btn-primary" title="Detail Kandidat"><i class="icon-base ri ri-account-box-line"></i></a></td>
                                    </tr>
                            <?php endif;
                            endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>