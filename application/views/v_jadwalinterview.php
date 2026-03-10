<?php
require 'vendor/autoload.php';

use GuzzleHttp\Client;
?>

<div class="container-xxl flex-grow-1 container-p-y">

  <!-- Title -->
  <div class="row mb-4">
    <div class="col">
      <h4 class="fw-bold mb-0">Data Jadwal Interview</h4>
    </div>
  </div>

  <!-- Card -->
  <div class="card">
    <div class="card-body">
      <?php echo $this->session->flashdata('message'); ?>

      <div class="table-responsive">
        <table id="datatable" class="table table-bordered table-striped align-middle">
          <thead class="table-dark text-center">
            <tr>
              <th rowspan="2">No</th>
              <th rowspan="2">Posisi</th>
              <th rowspan="2">Nama Lengkap</th>
              <th rowspan="2">Jenis</th>
              <th colspan="2">Waktu</th>
              <th colspan="1">Nama Pewawancara</th>
              <th rowspan="2">Lokasi</th>
              <th rowspan="2">Interview</th>
            </tr>
            <tr>
              <th>Tanggal</th>
              <th>Jam</th>
              <th>Pertama</th>
            </tr>
          </thead>

          <tbody class="text-center">
            <?php $no = 1;
            foreach ($interview as $u): ?>
              <?php if ($u->tanggal_interview == date('Y-m-d')) { ?>
                <tr class='bg-warning text-primary'>
                <?php } else { ?>
                <tr>
                <?php } ?>
                <td><?= $no++; ?></td>


                <td>
                  <?= $u->NamaJabatan ?>
                </td>

                <td class="text-start"><?= $u->nama_lengkap ?></td>
                <?php if ($u->status == 1) { ?>
                  <td class="text-start"><span class='badge text-bg-primary'>Technical Interview</span></td>
                <?php } else { ?>
                  <td class="text-start"><span class='badge text-bg-success'>Offering Interview</span></td>

                <?php } ?>
                <td>
                  <?= $u->jam_interview
                    ? namahari($u->tanggal_interview) . ', ' . date('d-m-Y', strtotime($u->tanggal_interview))
                    : '-' ?>
                </td>

                <td><?= $u->jam_interview ?? '-' ?></td>

                <!-- Pewawancara -->
                <?php
                ?>

                <td><?= $u->username ?? '-' ?></td>

                <td><?= $u->lokasi_interview ?></td>

                <!-- Aksi -->
                <?php if ($u->jam_interview == null) { ?>
                  <td>
                    <button class="btn btn-sm btn-primary"
                      data-bs-toggle="modal"
                      data-bs-target="#modal">
                      Set Technical Interview
                    </button>
                  </td>
                <?php } else { ?>


                  <?php if ($u->tanggal_interview == date('Y-m-d')) { ?>



                    <?php if ($u->status_int == 1) { ?>
                      <td>
                        <form action="<?= base_url('c_kandidat/set_interview_off') ?>" method="post">
                          <input type="hidden" name="id_lamaran" value="<?= $u->id_lamaran ?>">
                          <input type="hidden" name="nama" value="<?= $u->nama ?>">
                          <button type="submit" title="Set Jadwal Interview" class="btn btn-sm btn-success">Set Offering Letter</button>
                        </form>

                      </td>
                    <?php } else if ($u->offering != null) { ?>
                      <?php if ($u->offering != null) { ?>
                        <td>
                          <button class="btn btn-sm btn-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#Approval<?= $u->id_jadwal ?>">
                            Approval
                          </button>
                        </td>
                      <?php } else { ?>
                        <td>
                          <a class='btn btn-sm btn-secondary' href="#">Approval</a>
                        </td>
                      <?php } ?>

                    <?php } else { ?>


                      <?php if ($u->status == 2) { ?>
                        <td>
                          <a class='btn btn-sm btn-success' href="<?= base_url(); ?>c_interview/interviewoff/<?= $u->id_interview ?>">Offering Interview</a>
                        </td>
                      <?php } else { ?>
                        <td>
                          <a class='btn btn-sm btn-primary' href="<?= base_url(); ?>c_interview/interview/<?= $u->id_interview ?> ">Technical Interview</a>
                        </td>

                      <?php } ?>




                    <?php } ?>
                  <?php } else if ($u->tanggal_interview < date('Y-m-d')) { ?>
                    <td>
                      <button class="btn btn-sm btn-secondary">
                        Kirim Email
                      </button>
                    </td>
                  <?php } else if ($u->tanggal_interview > date('Y-m-d')) { ?>
                    <td>
                      <button class="btn btn-sm btn-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#exampleModal">
                        Kirim Email
                      </button>

                    </td> <?php } ?>

                <?php } ?>
                </tr>

                <!-- MODAL -->

                <div class="modal fade" id="exampleModal<?= $u->id_jadwal; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel"></h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        Apakah Anda Ingin Mengirim Undangan Interview ke Email ini <?= $u->email; ?>?
                        <hr>
                        Log Email :<?= $u->status_send ?>
                      </div>
                      <div class="modal-footer">
                        <form action="<?= base_url() ?>c_interview/sendEmail" method='post'>
                          <input type="hidden" name='email' value="<?= $u->email ?>">
                          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                          <button type="submit" class="btn btn-primary">Kirim</button>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="modal fade" id="Approval<?= $u->id_jadwal ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel"></h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        Apakah Anda Menyetujui Offering Letter ini?
                        <hr>
                        Nama :<?= $u->nama_lengkap ?>
                        <br>
                        Penawaran :<?= $u->offering ?>
                        <br>
                        ekspektasi :<?= $u->ekspektasi ?>
                      </div>
                      <div class="modal-footer">
                        <form action="<?= base_url() ?>c_interview/sendEmail" method='post'>
                          <input type="hidden" name='email' value="<?= $u->email ?>">
                          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                          <button type="submit" class="btn btn-primary">Setuju</button>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>