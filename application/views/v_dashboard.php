<div class="container-xxl flex-grow-1 container-p-y">

  <!-- Greeting -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <h5 class="mb-1">
            Selamat Datang, <?= $this->session->userdata('username') ?> 👋
          </h5>
          <small class="text-muted">
            <?= date('l, d F Y') ?> |
            <span id="jamServer"><?= date('H:i:s') ?></span>
          </small>
        </div>
      </div>
    </div>
  </div>

  <!-- Statistik -->
  <div class="row gy-4">

    <!-- Lamaran -->
    <div class="col-md-3 col-sm-6">
      <div class="card">
        <div class="card-body d-flex align-items-center">
          <div class="avatar bg-primary me-3">
            <i class="ri-group-line text-white"></i>
          </div>
          <div>
            <h5 class="mb-0"><?= $pelamar->jumlahpelamar ?></h5>
            <small>Lamaran Masuk</small>
          </div>
        </div>
      </div>
    </div>

    <!-- Psikotest -->
    <div class="col-md-3 col-sm-6">
      <div class="card">
        <div class="card-body d-flex align-items-center">
          <div class="avatar bg-success me-3">
            <i class="ri-brain-line text-white"></i>
          </div>
          <div>
            <h5 class="mb-0"><?= $psikotest->psikotest ?></h5>
            <small>Akun Psikotest</small>
          </div>
        </div>
      </div>
    </div>

    <!-- Interview -->
    <div class="col-md-3 col-sm-6">
      <div class="card">
        <div class="card-body d-flex align-items-center">
          <div class="avatar bg-warning me-3">
            <i class="ri-chat-3-line text-white"></i>
          </div>
          <div>
            <h5 class="mb-0"><?= $interview->jumlahinterview ?></h5>
            <small>Interview</small>
          </div>
        </div>
      </div>
    </div>

    <!-- Diterima -->
    <div class="col-md-3 col-sm-6">
      <div class="card">
        <div class="card-body d-flex align-items-center">
          <div class="avatar bg-info me-3">
            <i class="ri-user-check-line text-white"></i>
          </div>
          <div>
            <h5 class="mb-0"><?= $hasilinterview->jumlahinterview ?></h5>
            <small>Diterima</small>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>