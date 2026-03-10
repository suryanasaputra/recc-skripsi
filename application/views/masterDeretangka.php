<div class="container mt-4">
    <div class="card">
        <button class="btn btn-primary mb-3 col-md-3 mt-5" data-bs-toggle="modal" data-bs-target="#addModal">Tambah Soal</button>

        <table class="table table-striped" id='datatable'>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Deskripsi A</th>
                    <th>Deskripsi B</th>
                    <th>Deskripsi C</th>
                    <th>Deskripsi D</th>
                    <th>Deskripsi E</th>
                    <th>Deskripsi F</th>
                    <th>Jawaban 1</th>
                    <th>Jawaban 2</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($soal_ketelitian_2 as $soal): ?>
                    <tr>
                        <td><?= $soal->id ?></td>
                        <td><?= $soal->deskripsi_ketelitian_a ?></td>
                        <td><?= $soal->deskripsi_ketelitian_b ?></td>
                        <td><?= $soal->deskripsi_ketelitian_c ?></td>
                        <td><?= $soal->deskripsi_ketelitian_d ?></td>
                        <td><?= $soal->deskripsi_ketelitian_e ?></td>
                        <td><?= $soal->deskripsi_ketelitian_f ?></td>
                        <td><?= $soal->jawaban_1 ?></td>
                        <td><?= $soal->jawaban_2 ?></td>
                        <td>
                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal" data-id="<?= $soal->id ?>" data-deskripsi_a="<?= $soal->deskripsi_ketelitian_a ?>" data-deskripsi_b="<?= $soal->deskripsi_ketelitian_b ?>" data-deskripsi_c="<?= $soal->deskripsi_ketelitian_c ?>" data-deskripsi_d="<?= $soal->deskripsi_ketelitian_d ?>" data-deskripsi_e="<?= $soal->deskripsi_ketelitian_e ?>" data-deskripsi_f="<?= $soal->deskripsi_ketelitian_f ?>" data-jawaban_1="<?= $soal->jawaban_1 ?>" data-jawaban_2="<?= $soal->jawaban_2 ?>">Edit</button>
                            <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="<?= $soal->id ?>">Delete</button>
                        </td>
                    </tr>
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
                <h5 class="modal-title" id="addModalLabel">Tambah Soal Ketelitian 2</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addForm" method="post">
                <div class="modal-body">
                    <!-- Input fields for Deskripsi A-F and Jawaban -->
                    <div class="mb-3">
                        <label for="deskripsi_ketelitian_a" class="form-label">Deskripsi A</label>
                        <textarea class="form-control" id="deskripsi_ketelitian_a" name="deskripsi_ketelitian_a" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi_ketelitian_b" class="form-label">Deskripsi B</label>
                        <textarea class="form-control" id="deskripsi_ketelitian_b" name="deskripsi_ketelitian_b" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi_ketelitian_c" class="form-label">Deskripsi C</label>
                        <textarea class="form-control" id="deskripsi_ketelitian_c" name="deskripsi_ketelitian_c" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi_ketelitian_d" class="form-label">Deskripsi D</label>
                        <textarea class="form-control" id="deskripsi_ketelitian_d" name="deskripsi_ketelitian_d" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi_ketelitian_e" class="form-label">Deskripsi E</label>
                        <textarea class="form-control" id="deskripsi_ketelitian_e" name="deskripsi_ketelitian_e" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi_ketelitian_f" class="form-label">Deskripsi F</label>
                        <textarea class="form-control" id="deskripsi_ketelitian_f" name="deskripsi_ketelitian_f" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="jawaban_1" class="form-label">Jawaban 1</label>
                        <textarea class="form-control" id="jawaban_1" name="jawaban_1" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="jawaban_2" class="form-label">Jawaban 2</label>
                        <textarea class="form-control" id="jawaban_2" name="jawaban_2" rows="3" required></textarea>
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
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Soal Ketelitian 2</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editForm" method="post">
                <div class="modal-body">
                    <input type="hidden" id="editId" name="id">
                    <!-- Fields for Deskripsi A-F and Jawaban -->
                    <div class="mb-3">
                        <label for="editDeskripsi_a" class="form-label">Deskripsi A</label>
                        <textarea class="form-control" id="editDeskripsi_a" name="deskripsi_ketelitian_a" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="editDeskripsi_b" class="form-label">Deskripsi B</label>
                        <textarea class="form-control" id="editDeskripsi_b" name="deskripsi_ketelitian_b" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="editDeskripsi_c" class="form-label">Deskripsi C</label>
                        <textarea class="form-control" id="editDeskripsi_c" name="deskripsi_ketelitian_c" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="editDeskripsi_d" class="form-label">Deskripsi D</label>
                        <textarea class="form-control" id="editDeskripsi_d" name="deskripsi_ketelitian_d" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="editDeskripsi_e" class="form-label">Deskripsi E</label>
                        <textarea class="form-control" id="editDeskripsi_e" name="deskripsi_ketelitian_e" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="editDeskripsi_f" class="form-label">Deskripsi F</label>
                        <textarea class="form-control" id="editDeskripsi_f" name="deskripsi_ketelitian_f" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="editJawaban_1" class="form-label">Jawaban 1</label>
                        <textarea class="form-control" id="editJawaban_1" name="jawaban_1" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="editJawaban_2" class="form-label">Jawaban 2</label>
                        <textarea class="form-control" id="editJawaban_2" name="jawaban_2" rows="3" required></textarea>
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

<!-- Modal Hapus Soal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Hapus Soal Ketelitian 2</h5>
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
        var deskripsi_a = button.data('deskripsi_a');
        var deskripsi_b = button.data('deskripsi_b');
        var deskripsi_c = button.data('deskripsi_c');
        var deskripsi_d = button.data('deskripsi_d');
        var deskripsi_e = button.data('deskripsi_e');
        var deskripsi_f = button.data('deskripsi_f');
        var jawaban_1 = button.data('jawaban_1');
        var jawaban_2 = button.data('jawaban_2');

        var modal = $(this);
        modal.find('#editId').val(id);
        modal.find('#editDeskripsi_a').val(deskripsi_a);
        modal.find('#editDeskripsi_b').val(deskripsi_b);
        modal.find('#editDeskripsi_c').val(deskripsi_c);
        modal.find('#editDeskripsi_d').val(deskripsi_d);
        modal.find('#editDeskripsi_e').val(deskripsi_e);
        modal.find('#editDeskripsi_f').val(deskripsi_f);
        modal.find('#editJawaban_1').val(jawaban_1);
        modal.find('#editJawaban_2').val(jawaban_2);
    });

    // Set the delete action
    $('#deleteModal').on('show.bs.modal', function(event) {
        var button = $(event.relatedTarget);
        var soalId = button.data('id');
        var modal = $(this);
        modal.find('#confirmDelete').attr('href', '<?= base_url("soalketelitian2controller/delete/") ?>' + soalId);
    });
</script>