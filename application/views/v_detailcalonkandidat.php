<?php
// Assuming $userData contains the result from the query
?>

<!-- Begin Card -->
<div class="card shadow-sm mt-4">
  <div class="card-header bg-primary text-white mb-5">
    <h5 class="mb-0 text-light">📄 Detail Data Pelamar</h5>
  </div>

  <div class="card-body">
    <div class="row">

      <!-- Data Diri Section -->
      <div class="col-md-6 mb-4">
        <h6 class="mb-3">Data Diri</h6>
        <div class="row">
          <div class="col-md-12">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" value="<?= $userData->namaLengkap ?>" disabled>
          </div>
          <div class="col-md-6">
            <label class="form-label">Tempat Lahir</label>
            <input type="text" class="form-control" value="<?= $userData->tempatLahir ?>" disabled>
          </div>
          <div class="col-md-6">
            <label class="form-label">Tanggal Lahir</label>
            <input type="date" class="form-control" value="<?= $userData->tanggalLahir ?>" disabled>
          </div>
          <div class="col-md-6">
            <label class="form-label">Jenis Kelamin</label>
            <input type="text" class="form-control" value="<?= $userData->jenisKelamin ?>" disabled>
          </div>
          <div class="col-md-6">
            <label class="form-label">Status Pernikahan</label>
            <input type="text" class="form-control" value="<?= $userData->statusPernikahan ?>" disabled>
          </div>
          <div class="col-md-12">
            <label class="form-label">Alamat</label>
            <input type="text" class="form-control" value="<?= $userData->alamat ?>" disabled>
          </div>
          <div class="col-md-6">
            <label class="form-label">Telepon</label>
            <input type="text" class="form-control" value="<?= $userData->telepon ?>" disabled>
          </div>
          <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" value="<?= $userData->email ?>" disabled>
          </div>
        </div>
      </div>

      <!-- Data Ayah Ibu Section -->
      <div class="col-md-6 mb-4">
        <h6 class="mb-3">Data Ayah dan Ibu</h6>
        <div class="row">
          <div class="col-md-6">
            <label class="form-label">Nama Ayah</label>
            <input type="text" class="form-control" value="<?= $userData->namaAyah ?>" disabled>
          </div>
          <div class="col-md-6">
            <label class="form-label">Pekerjaan Ayah</label>
            <input type="text" class="form-control" value="<?= $userData->pekerjaanAyah ?>" disabled>
          </div>
          <div class="col-md-6">
            <label class="form-label">Alamat Ayah</label>
            <input type="text" class="form-control" value="<?= $userData->alamatAyah ?>" disabled>
          </div>
          <div class="col-md-6">
            <label class="form-label">Nama Ibu</label>
            <input type="text" class="form-control" value="<?= $userData->namaIbu ?>" disabled>
          </div>
          <div class="col-md-6">
            <label class="form-label">Pekerjaan Ibu</label>
            <input type="text" class="form-control" value="<?= $userData->pekerjaanIbu ?>" disabled>
          </div>
          <div class="col-md-6">
            <label class="form-label">Alamat Ibu</label>
            <input type="text" class="form-control" value="<?= $userData->alamatIbu ?>" disabled>
          </div>
        </div>
      </div>

      <!-- Data Detail Section -->
      <div class="col-md-12 mb-4">
        <h6 class="mb-3">Data Detail</h6>
        <div class="row">
          <div class="col-md-6">
            <label class="form-label">Pendidikan Pekerjaan</label>
            <input type="text" class="form-control" value="<?= $userData->pendidikanPekerjaan ?>" disabled>
          </div>
          <div class="col-md-6">
            <label class="form-label">Status Data</label>
            <input type="text" class="form-control" value="<?= $userData->statusdata ?>" disabled>
          </div>
        </div>
      </div>

      <!-- Data Pendidikan Section -->
      <div class="col-md-12 mb-4">
        <h6 class="mb-3">Pendidikan Formal</h6>
        <div class="row">
          <div class="col-md-6">
            <label class="form-label">Tingkat Pendidikan</label>
            <input type="text" class="form-control" value="<?= $userData->tingkat ?>" disabled>
          </div>
          <div class="col-md-6">
            <label class="form-label">Nama Sekolah</label>
            <input type="text" class="form-control" value="<?= $userData->nama_sekolah ?>" disabled>
          </div>
          <div class="col-md-6">
            <label class="form-label">Tempat / Kota</label>
            <input type="text" class="form-control" value="<?= $userData->tempat_kota ?>" disabled>
          </div>
          <div class="col-md-6">
            <label class="form-label">Jurusan</label>
            <input type="text" class="form-control" value="<?= $userData->jurusan ?>" disabled>
          </div>
          <div class="col-md-6">
            <label class="form-label">Tanggal Mulai</label>
            <input type="date" class="form-control" value="<?= $userData->mulai ?>" disabled>
          </div>
          <div class="col-md-6">
            <label class="form-label">Tanggal Selesai</label>
            <input type="date" class="form-control" value="<?= $userData->selesai ?>" disabled>
          </div>
        </div>
      </div>

      <!-- Data Pengalaman Section -->
      <div class="col-md-12 mb-4">
        <h6 class="mb-3">Pengalaman Kerja</h6>
        <div class="row">
          <div class="col-md-6">
            <label class="form-label">Nama Lembaga</label>
            <input type="text" class="form-control" value="<?= $userData->nama_lembaga ?>" disabled>
          </div>
          <div class="col-md-6">
            <label class="form-label">Alamat Lembaga</label>
            <input type="text" class="form-control" value="<?= $userData->alamat ?>" disabled>
          </div>
          <div class="col-md-6">
            <label class="form-label">Telepon</label>
            <input type="text" class="form-control" value="<?= $userData->telepon ?>" disabled>
          </div>
          <div class="col-md-6">
            <label class="form-label">Jenis Usaha</label>
            <input type="text" class="form-control" value="<?= $userData->jenis_usaha ?>" disabled>
          </div>
          <div class="col-md-6">
            <label class="form-label">Jumlah Karyawan</label>
            <input type="text" class="form-control" value="<?= $userData->jumlah_karyawan ?>" disabled>
          </div>
          <div class="col-md-6">
            <label class="form-label">Jabatan</label>
            <input type="text" class="form-control" value="<?= $userData->jabatan ?>" disabled>
          </div>
          <div class="col-md-6">
            <label class="form-label">Mulai Bekerja</label>
            <input type="date" class="form-control" value="<?= $userData->mulaiPengalaman ?>" disabled>
          </div>
          <div class="col-md-6">
            <label class="form-label">Berakhir</label>
            <input type="date" class="form-control" value="<?= $userData->berakhir ?>" disabled>
          </div>
          <div class="col-md-6">
            <label class="form-label">Nama Atasan</label>
            <input type="text" class="form-control" value="<?= $userData->nama_atasan ?>" disabled>
          </div>
          <div class="col-md-6">
            <label class="form-label">Nama Direktur</label>
            <input type="text" class="form-control" value="<?= $userData->nama_direktur ?>" disabled>
          </div>
          <div class="col-md-6">
            <label class="form-label">Alasan Berhenti</label>
            <input type="text" class="form-control" value="<?= $userData->alasan_berhenti ?>" disabled>
          </div>
          <div class="col-md-6">
            <label class="form-label">Gaji</label>
            <input type="text" class="form-control" value="<?= $userData->gaji ?>" disabled>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<div class="card shadow-sm mt-4">
  <div class="card-body">
    <form action="<?= base_url() ?>c_kandidat/update_status_calon_kandidat" method="post">
      <div class="row">
        <div class="col-md-4">
          <input type="hidden" name="id" value='<?= $userData->id ?>'>
          <input type="number" name="nilaicv" id="" placeholder="Nilai Validasi" class="form-control">
        </div>
        <div class="col-md-4">
          <input type="number" name="nilaivalid" id="" placeholder="Nilai Cv" class="form-control">
        </div>
        <div class="col-md-4">
          <button type="submit" class="btn btn-primary">Simpan</button>

        </div>
      </div>
    </form>
  </div>
</div>
<!-- End Card -->