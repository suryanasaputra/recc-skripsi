<div class="container mt-4">

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Master Jabatan</h5>
            <button class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#addModal">
                <i class="bx bx-plus"></i> Tambah Jabatan
            </button>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table id='datatable' class="table table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Jabatan</th>
                            <th width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($jabatan as $j): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $j->NamaJabatan ?></td>
                                <td>
                                    <button class="btn btn-sm btn-warning"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editModal<?= $j->idJabatan ?>">
                                        Edit </button>

                                    <button class="btn btn-sm btn-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteModal<?= $j->idJabatan ?>">
                                        Hapus </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="post" action="<?= base_url('jabatan/store') ?>">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Jabatan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label">Nama Jabatan</label>
                    <input type="text" name="NamaJabatan" class="form-control" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT & DELETE -->
<?php foreach ($jabatan as $j): ?>

    <div class="modal fade" id="editModal<?= $j->idJabatan ?>" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?= base_url('jabatan/update') ?>">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Jabatan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="idJabatan" value="<?= $j->idJabatan ?>">
                        <label class="form-label">Nama Jabatan</label>
                        <input type="text" name="NamaJabatan"
                            class="form-control"
                            value="<?= $j->NamaJabatan ?>" required>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button class="btn btn-warning">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="deleteModal<?= $j->idJabatan ?>" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Yakin ingin menghapus <strong><?= $j->NamaJabatan ?></strong>?
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <a href="<?= base_url('jabatan/delete/' . $j->idJabatan) ?>" class="btn btn-danger">
                        Hapus
                    </a>
                </div>
            </div>
        </div>
    </div>

<?php endforeach; ?>