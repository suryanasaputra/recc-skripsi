<?php $this->load->view('Template/header') ?>

<div class="container-xxl flex-grow-1 container-p-y">

  <?= $this->session->flashdata('massage'); ?>

  <!-- CARD -->
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Hasil Psikotes Kandidat</h5>
    </div>

    <div class="card-body">

      <!-- FILTER -->

      <!-- TABLE -->
      <div class="table-responsive">
        <table id="datatable" class="table table-bordered table-striped align-middle text-center">
          <thead class="table-light">
            <tr>
              <th rowspan="2">No</th>
              <th rowspan="2">Posisi</th>
              <th rowspan="2">Nama</th>
              <th colspan="6">DISC</th>
              <th colspan="3">Deret Angka</th>
              <th colspan="3">Ketelitian</th>
              <th rowspan="2">Aksi</th>
            </tr>
            <tr>
              <th>D</th>
              <th>I</th>
              <th>S</th>
              <th>C</th>
              <th>*</th>
              <th>Detail</th>
              <th>J1</th>
              <th>J2</th>
              <th>Rata</th>
              <th>B</th>
              <th>S</th>
              <th>%</th>
            </tr>
          </thead>

          <tbody>
            <?php $no = 1;
            foreach ($hasilpsikotes as $u): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td></td>
                <td><?= $u->nama; ?></td>

                <!-- DISC -->
                <td><?= $u->MOST_D - $u->LEAST_D ?></td>
                <td><?= $u->MOST_I - $u->LEAST_I ?></td>
                <td><?= $u->MOST_S - $u->LEAST_S ?></td>
                <td><?= $u->MOST_C - $u->LEAST_C ?></td>
                <td><?= $u->MOST_0 - $u->LEAST_0 ?></td>
                <td>
                  <a href="<?= base_url('c_psikotes/getchart/' . $u->id) ?>" class="btn btn-sm btn-primary">
                    <i class="menu-icon icon-base ri ri-eye-fill"></i>
                  </a>
                </td>

                <!-- Ketelitian 1 -->
                <td><?= $u->HASIL_JAWABAN_1 ?></td>
                <td><?= $u->HASIL_JAWABAN_2 ?></td>
                <td><?= ($u->HASIL_JAWABAN_1 + $u->HASIL_JAWABAN_2) / 2 ?></td>

                <!-- Ketelitian 2 -->
                <td></td>
                <td></td>
                <td></td>

                <!-- AKSI -->
                <td>
                  <form action="<?= base_url('c_kandidat/set_interview_ps') ?>" method="post">
                    <input type="hidden" name="id_lamaran" value="<?= $u->id_lamaran ?>">
                    <input type="hidden" name="nama" value="<?= $u->nama ?>">
                    <button type="submit" title="Set Jadwal Interview" class="btn btn-sm btn-success"><i class="menu-icon icon-base ri ri-article-line "></i></button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>

</div>

<?php $this->load->view('Template/footer') ?>