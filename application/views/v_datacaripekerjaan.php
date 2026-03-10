<?php
require 'vendor/autoload.php';

use GuzzleHttp\Client;
?>
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css">

<div class="row">
  <div class="col-md-12 col-sm-12">
    <div class="x_panel">
      <div class="x_title">
        <ul class="nav navbar-right panel_toolbox">

          <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
        </ul>
        <div class="clearfix"></div>
      </div>

      <div class="x_content">
        <div class="row">
          <div class="col-sm-12">
            <!-- Tambahkan card untuk tabel -->
            <div class="card shadow-lg">

              <div class="card-body">
                <?php echo $this->session->flashdata('message'); ?>

                <a href="<?php echo base_url('c_caripekerjaan/tambahcaripekerjaan'); ?>" class="btn btn-success mb-2" title="TAMBAH">
                  <span class="fas fa-file-signature"></span> Tambah
                </a>
                <div class="table-responsive">
                  <table id="datatable" class="table table-striped table-bordered">
                    <thead class="">
                      <tr>
                        <th>No</th>
                        <th>Jabatan</th>
                        <th>Status</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Waktu</th>
                        <th>User Input</th>
                        <th>Aksi</th>
                      </tr>
                    </thead>

                    <tbody>
                      <?php
                      $no = 1;
                      foreach ($caripekerjaan as $u) {
                      ?>
                        <tr style="text-align: center;">
                          <td><?php echo $no++; ?></td>
                          <td><?php echo $u->NamaJabatan ?></td>

                          <td><?php echo $u->status; ?></td>
                          <td><?php echo date('d-m-Y', strtotime($u->start_date)); ?></td>
                          <td><?php echo date('d-m-Y', strtotime($u->end_date)); ?></td>
                          <td><?php echo date('H:i:s', strtotime($u->cp_tanggal)); ?></td>
                          <td><?php echo $u->useradmin; ?></td>
                          <td>
                            <center>
                              <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#updateModal" onclick="setUpdateData(<?php echo $u->id; ?>)">
                                <span class="fas fa-pencil-alt"></span> Edit
                              </button>
                              <!-- Delete Button -->
                              <button class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteModal" onclick="setDeleteId(<?php echo $u->id; ?>)">
                                <span class="fas fa-trash-alt"></span> Delete
                              </button>
                            </center>
                          </td>
                        </tr>
                      <?php } ?>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="card-footer text-center">
              </div>
            </div>
            <!-- End Card -->
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Update -->
<div class="modal fade" id="updateModal" tabindex="-1" role="dialog" aria-labelledby="updateModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="updateModalLabel">Update Data Pekerjaan</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="updateForm" method="POST" action="<?php echo base_url('c_caripekerjaan/update'); ?>">
        <div class="modal-body">
          <div class="form-group">
            <label for="jabatan">Jabatan</label>
            <input type="text" class="form-control" id="updateJabatan" name="jabatan" required>
          </div>
          <div class="form-group">
            <label for="status">Status</label>
            <input type="text" class="form-control" id="updateStatus" name="status" required>
          </div>
          <div class="form-group">
            <label for="start_date">Start Date</label>
            <input type="date" class="form-control" id="updateStartDate" name="start_date" required>
          </div>
          <div class="form-group">
            <label for="end_date">End Date</label>
            <input type="date" class="form-control" id="updateEndDate" name="end_date" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Delete -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        Apakah Anda yakin ingin menghapus data pekerjaan ini?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <a href="#" id="deleteLink" class="btn btn-danger">Hapus</a>
      </div>
    </div>
  </div>
</div>