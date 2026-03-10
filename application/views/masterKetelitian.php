 <div class="container mt-4">
     <div class="card">
         <button class="btn btn-primary mb-3 mt-5 col-md-3" data-bs-toggle="modal" data-bs-target="#addModal">Tambah Soal</button>
         <table class="table table-striped" id='datatable'>
             <thead>
                 <tr>
                     <th>ID</th>
                     <th>Deskripsi A</th>
                     <th>Deskripsi B</th>
                     <th>Jawaban</th>
                     <th>Action</th>
                 </tr>
             </thead>
             <tbody>
                 <?php foreach ($soal_ketelitian as $soal): ?>
                     <tr>
                         <td><?= $soal->id ?></td>
                         <td><?= $soal->deskripsi_ketelitian_a ?></td>
                         <td><?= $soal->deskripsi_ketelitian_b ?></td>
                         <td><?= $soal->jawaban ?></td>
                         <td>
                             <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal" data-id="<?= $soal->id ?>" data-deskripsi_a="<?= $soal->deskripsi_ketelitian_a ?>" data-deskripsi_b="<?= $soal->deskripsi_ketelitian_b ?>" data-jawaban="<?= $soal->jawaban ?>">Edit</button>
                             <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="<?= $soal->id ?>">Delete</button>
                         </td>
                     </tr>
                 <?php endforeach; ?>
             </tbody>
         </table>
     </div>

     <!-- Modal Tambah Soal -->
     <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
         <div class="modal-dialog">
             <div class="modal-content">
                 <div class="modal-header">
                     <h5 class="modal-title" id="addModalLabel">Tambah Soal Ketelitian</h5>
                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                 </div>
                 <form id="addForm" method="post">
                     <div class="modal-body">
                         <div class="mb-3">
                             <label for="deskripsi_ketelitian_a" class="form-label">Deskripsi A</label>
                             <textarea class="form-control" id="deskripsi_ketelitian_a" name="deskripsi_ketelitian_a" rows="3" required></textarea>
                         </div>
                         <div class="mb-3">
                             <label for="deskripsi_ketelitian_b" class="form-label">Deskripsi B</label>
                             <textarea class="form-control" id="deskripsi_ketelitian_b" name="deskripsi_ketelitian_b" rows="3" required></textarea>
                         </div>
                         <div class="mb-3">
                             <label for="jawaban" class="form-label">Jawaban</label>
                             <textarea class="form-control" id="jawaban" name="jawaban" rows="3" required></textarea>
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
                     <h5 class="modal-title" id="editModalLabel">Edit Soal Ketelitian</h5>
                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                 </div>
                 <form id="editForm" method="post">
                     <div class="modal-body">
                         <input type="hidden" id="editId" name="id">
                         <div class="mb-3">
                             <label for="editDeskripsi_a" class="form-label">Deskripsi A</label>
                             <textarea class="form-control" id="editDeskripsi_a" name="deskripsi_ketelitian_a" rows="3" required></textarea>
                         </div>
                         <div class="mb-3">
                             <label for="editDeskripsi_b" class="form-label">Deskripsi B</label>
                             <textarea class="form-control" id="editDeskripsi_b" name="deskripsi_ketelitian_b" rows="3" required></textarea>
                         </div>
                         <div class="mb-3">
                             <label for="editJawaban" class="form-label">Jawaban</label>
                             <textarea class="form-control" id="editJawaban" name="jawaban" rows="3" required></textarea>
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
                     <h5 class="modal-title" id="deleteModalLabel">Hapus Soal Ketelitian</h5>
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
             var jawaban = button.data('jawaban');

             var modal = $(this);
             modal.find('#editId').val(id);
             modal.find('#editDeskripsi_a').val(deskripsi_a);
             modal.find('#editDeskripsi_b').val(deskripsi_b);
             modal.find('#editJawaban').val(jawaban);
         });

         // Set the delete action
         $('#deleteModal').on('show.bs.modal', function(event) {
             var button = $(event.relatedTarget);
             var soalId = button.data('id');
             var modal = $(this);
             modal.find('#confirmDelete').attr('href', '<?= base_url("soalketelitiancontroller/delete/") ?>' + soalId);
         });
     </script>
 </div>