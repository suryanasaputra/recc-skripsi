<div class="container mt-4">
    <div class="card">

        <button class="btn btn-primary col-md-3 mb-5 mt-5" data-bs-toggle="modal" data-bs-target="#addModal">Tambah Soal</button>
        <table class="table table-striped" id='datatable'>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Deskripsi</th>
                    <th>Tipe Diskusi</th>
                    <th>Jawaban (M)</th>
                    <th>Jawaban (L)</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($soal_disc as $soal): ?>
                    <tr>
                        <td><?= $soal->id ?></td>
                        <td><?= $soal->deskripsi_disc ?></td>
                        <td><?= $soal->tipe_disc ?></td>
                        <td><?= $soal->jawaban_disc_m ?></td>
                        <td><?= $soal->jawaban_disc_l ?></td>
                        <td>
                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal-<?= $soal->id ?>" data-id="<?= $soal->id ?>" data-deskripsi="<?= $soal->deskripsi_disc ?>" data-tipe="<?= $soal->tipe_disc ?>" data-jawaban_m="<?= $soal->jawaban_disc_m ?>" data-jawaban_l="<?= $soal->jawaban_disc_l ?>">Edit</button>
                            <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="<?= $soal->id ?>">Delete</button>
                        </td>
                    </tr>








                    <div class="modal fade" id="editModal-<?= $soal->id ?>" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editModalLabel">Edit Soal Diskusi</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form id="editForm" action="<?= base_url() ?>test/edit" method="post">
                                    <div class="modal-body">
                                        <input type="hidden" id="editId" value="<?= $soal->id ?>" name="id">
                                        <div class="mb-3">
                                            <label for="editDeskripsi" class="form-label">Deskripsi Diskusi</label>
                                            <textarea class="form-control" id="editDeskripsi" name="deskripsi_disc" rows="3" required><?= $soal->deskripsi_disc ?></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label for="editTipe" class="form-label">Tipe Diskusi</label>
                                            <input type="text" class="form-control" id="editTipe" value='<?= $soal->tipe_disc ?>' name="tipe_disc" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="jawaban_disc_m" class="form-label">Jawaban (M)</label>
                                            <select name="jawaban_disc_m" class='form-control' id="">

                                                <option value="<?= $soal->jawaban_disc_m ?>"><?= $soal->jawaban_disc_m ?></option>
                                                <option value="D">D</option>
                                                <option value="I">I</option>
                                                <option value="S">S</option>
                                                <option value="C">C</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="jawaban_disc_l" class="form-label">Jawaban (L)</label>
                                            <select name="jawaban_disc_l" class='form-control' id="">
                                                <option value="<?= $soal->jawaban_disc_l ?>"><?= $soal->jawaban_disc_l ?></option>
                                                <option value="D">D</option>
                                                <option value="I">I</option>
                                                <option value="S">S</option>
                                                <option value="C">C</option>
                                            </select>

                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary">Save changes</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>




                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>


<!-- Modal Tambah Soal -->
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addModalLabel">Tambah Soal Diskusi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addForm" action="<?= base_url() ?>test/add" method="post">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="deskripsi_disc" class="form-label">Deskripsi Diskusi</label>
                        <textarea class="form-control" id="deskripsi_disc" name="deskripsi_disc" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="tipe_disc" class="form-label">Tipe Diskusi</label>
                        <input type="text" class="form-control" id="tipe_disc" name="tipe_disc" required>
                    </div>
                    <div class="mb-3">
                        <label for="jawaban_disc_m" class="form-label">Jawaban (M)</label>
                        <select name="jawaban_disc_m" class='form-control' id="">
                            <option value="D">D</option>
                            <option value="I">I</option>
                            <option value="S">S</option>
                            <option value="C">C</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="jawaban_disc_l" class="form-label">Jawaban (L)</label>
                        <select name="jawaban_disc_l" class='form-control' id="">
                            <option value="D">D</option>
                            <option value="I">I</option>
                            <option value="S">S</option>
                            <option value="C">C</option>
                        </select>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Soal -->


<!-- Modal Hapus Soal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Hapus Soal Diskusi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus soal ini?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <a href="#" id="confirmDelete" class="btn btn-danger">Hapus</a>
            </div>
        </div>
    </div>
</div>

<script>
    // Pre-fill the Edit Modal with data
    $('#editModal').on('show.bs.modal', function(event) {
        var button = $(event.relatedTarget);
        var id = button.data('id');
        var deskripsi = button.data('deskripsi');
        var tipe = button.data('tipe');
        var jawaban_m = button.data('jawaban_m');
        var jawaban_l = button.data('jawaban_l');

        var modal = $(this);
        modal.find('#editId').val(id);
        modal.find('#editDeskripsi').val(deskripsi);
        modal.find('#editTipe').val(tipe);
        modal.find('#editJawaban_m').val(jawaban_m);
        modal.find('#editJawaban_l').val(jawaban_l);
    });

    // Set the delete action
    $('#deleteModal').on('show.bs.modal', function(event) {
        var button = $(event.relatedTarget);
        var soalId = button.data('id');
        var modal = $(this);
        modal.find('#confirmDelete').attr('href', '<?= base_url("soaldisccontroller/delete/") ?>' + soalId);
    });
</script>