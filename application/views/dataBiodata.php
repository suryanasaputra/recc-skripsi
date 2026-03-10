<!DOCTYPE html>
<html
    lang="en"
    class="layout-wide customizer-hide"
    data-assets-path="../assets/"
    data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Form Data Diri</title>

    <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/css/core.css" />
    <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/css/pages/page-auth.css" />

    <style>
        .step {
            display: none;
        }

        .step.active {
            display: block;
        }


        /* Card dengan lebar penuh */
        .step {
            width: 100%;
            /* Mengisi lebar kontainer */
            max-width: 5000px;
            /* Menentukan lebar maksimal */
            margin: 0 auto;
            /* Membuat card terpusat di tengah */
            padding: 20px;
            /* Menambahkan padding untuk tampilan yang lebih baik */
            box-sizing: border-box;
            /* Memastikan padding dihitung dalam lebar */
        }

        /* Memastikan tombol dan konten berada di dalam card */
        .card-body {
            padding: 30px;
        }

        /* Jika Anda ingin menambahkan border atau gaya lainnya */
        .card {
            border: 1px solid #ddd;
            /* Menambahkan border tipis */
            border-radius: 8px;
            /* Memberikan sudut melengkung */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            /* Efek bayangan */
        }

        /* Gaya tambahan untuk membuat tombol lebih lebar */
        .btn {
            padding: 10px 20px;
            /* Menambahkan padding lebih besar untuk tombol */
        }

        #tableData th,
        #tableData td {
            padding: 10px;
            /* Memberikan ruang ekstra di dalam kolom */
        }

        #tableData td input,
        #tableData td select {
            width: 100%;
            /* Membuat input dan select mengisi lebar kolom */
            box-sizing: border-box;
            /* Agar padding dihitung dalam lebar elemen */
        }

        /* Atur lebar khusus untuk kolom Nama Lengkap */
        #tableData th:nth-child(1),
        #tableData td:nth-child(1) {
            width: 250px;
            /* Lebar yang lebih luas untuk Nama Lengkap */
        }

        #tableData td input.form-control {
            width: 100%;
            /* Memastikan input mengisi lebar kolom */
            box-sizing: border-box;
            /* Memastikan padding dihitung dalam lebar */
        }
    </style>
</head>

<body>

    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div width='400px' class="card p-4">
                <div class="col-md-12"> <!-- 12 = full width -->

                    <h4 class="mb-4 text-center">Form Data Diri</h4>

                    <input type="hidden" name="id" value="<?= $row->id ?? '' ?>">

                    <!-- STEP 1 -->
                    <div class="step active">
                        <h6>Step 1 : Data Pribadi</h6>
                        <form id="formDataDiri" enctype="multipart/form-data">

                            <div class="mb-3">
                                <label>Foto PAS:</label>
                                <input type="file" class="form-control" name='fotoPAS' id="fotoPAS" accept="image/jpeg, image/png, image/gif" required>
                            </div>
                            <img id="fotoPreview" src="#" alt="Preview Foto PAS" style="max-width: 200px; display: none; border: 1px solid #ddd; margin-top: 10px;">

                            <div class="mb-3">
                                <label>Resume:</label>
                                <input type="file" name='resume' class="form-control" id="resume" accept="application/pdf" required>
                            </div>
                            <div class="mb-3">
                                <label>Nama Lengkap</label>
                                <input type="text" class="form-control" name="namaLengkap" value="<?= $row->namaLengkap ?? '' ?>" required>
                            </div>
                            <div class="mb-3">
                                <label>No KTP</label>
                                <input type="text" min='0' max='16' class="form-control" name="ktp" value="<?= $row->namaLengkap ?? '' ?>" required>
                            </div>

                            <div class="mb-3">
                                <label>Tempat Lahir</label>
                                <input type="text" class="form-control" name="tempatLahir" value="<?= $row->tempatLahir ?? '' ?>">
                            </div>

                            <div class="mb-3">
                                <label>Tanggal Lahir</label>
                                <input type="date" class="form-control" name="tanggalLahir" value="<?= $row->tanggalLahir ?? '' ?>">
                            </div>

                            <div class="mb-3">
                                <label>Jenis Kelamin</label>
                                <select class="form-control" name="jenisKelamin">
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Status Pernikahan</label>
                                <input type="text" class="form-control" name="statusPernikahan" value="<?= $row->statusPernikahan ?? '' ?>">
                            </div>

                            <div class="mb-3">
                                <label>Alamat</label>
                                <textarea class="form-control" name="alamat"><?= $row->alamat ?? '' ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label>Telepon</label>
                                <input type="text" class="form-control" name="telepon" value="<?= $row->telepon ?? '' ?>">
                            </div>

                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" class="form-control" name="email" value="<?= $row->email ?? '' ?>">
                            </div>
                            <div class="mb-3">
                                <label>Nama Ayah</label>
                                <input type="text" class="form-control" name="namaAyah">
                            </div>

                            <div class="mb-3">
                                <label>Pekerjaan Ayah</label>
                                <input type="text" class="form-control" name="pekerjaanAyah">
                            </div>

                            <div class="mb-3">
                                <label>Alamat Ayah</label>
                                <textarea class="form-control" name="alamatAyah"></textarea>
                            </div>

                            <div class="mb-3">
                                <label>Nama Ibu</label>
                                <input type="text" class="form-control" name="namaIbu">
                            </div>

                            <div class="mb-3">
                                <label>Pekerjaan Ibu</label>
                                <input type="text" class="form-control" name="pekerjaanIbu">
                            </div>

                            <div class="mb-3">
                                <label>Alamat Ibu</label>
                                <textarea class="form-control" name="alamatIbu"></textarea>
                            </div>

                            <div class="mb-3">
                                <label>Nama Pasangan</label>
                                <input type="text" class="form-control" name="pasangan">
                            </div>

                            <div class="mb-3">
                                <label>Pekerjaan Pasangan</label>
                                <input type="text" class="form-control" name="pekerjaanPasangan">
                            </div>

                            <div class="mb-3">
                                <label>Pendidikan Pasangan</label>
                                <input type="text" class="form-control" name="pendidikanPasangan">
                            </div>


                            <button type="submit" class="btn btn-primary w-100">Simpan</button>
                            <button type="button" class=" mt-3 btn btn-primary w-100" onclick="nextStep()">Lanjut</button>
                    </div>
                    </form>

                    <!-- STEP 2 -->
                    <div class="step w-100">
                        <h6>Step 2 : Data Pendidikan </h6>
                        <form id='formPendidikan'>
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle" id="tblPendidikan" style="min-width: 1200px;">
                                    <thead class="table-light text-center">
                                        <tr>
                                            <th style="width: 150px;">Tingkat</th>
                                            <th style="width: 300px;">Nama Sekolah</th>
                                            <th style="width: 200px;">Kota</th>
                                            <th style="width: 250px;">Jurusan</th>
                                            <th style="width: 120px;">Mulai</th>
                                            <th style="width: 120px;">Selesai</th>
                                            <th style="width: 90px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <select name="tingkat[]" class="form-select form-select-lg" required>
                                                    <option value="">-- Pilih --</option>
                                                    <option value="SD">SD</option>
                                                    <option value="SMP">SMP</option>
                                                    <option value="SMA/SMK">SMA/SMK</option>
                                                    <option value="D3">D3</option>
                                                    <option value="S1">S1</option>
                                                    <option value="S2">S2</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" name="nama_sekolah[]" class="form-control form-control-lg" required>
                                            </td>
                                            <td>
                                                <input type="text" name="tempat_kota[]" class="form-control form-control-lg" required>
                                            </td>
                                            <td>
                                                <input type="text" name="jurusan[]" class="form-control form-control-lg">
                                            </td>
                                            <td>
                                                <input type="number" name="mulai[]" class="form-control form-control-lg" placeholder="2018" required>
                                            </td>
                                            <td>
                                                <input type="number" name="selesai[]" class="form-control form-control-lg" placeholder="2022">
                                            </td>
                                            <td class="text-center mt-5">
                                                <button type="button" class="btn btn-outline-danger btn-sm" onclick="hapusRow(this)">
                                                    Hapus
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </form>

                        <div class="d-flex justify-content-between mt-3 mb-5">
                            <button type="button" class="btn btn-success" onclick="tambahRowpen()">
                                + Tambah Pendidikan
                            </button>
                        </div>
                        </form>


                        <button type="submit" onclick="simpanPendidikan()" class="btn btn-primary w-100">Simpan</button>

                    </div>

                    <!-- STEP 3 -->

                </div>

            </div>


        </div>
    </div>
    </div>



    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>


    <script>
        function simpanPendidikan() {
            $.ajax({
                url: "<?= base_url('c_pelamar/store2') ?>",
                type: "POST",
                data: $("#formPendidikan").serialize(),
                dataType: "json",
                success: function(res) {
                    if (res.status) {
                        alert("Data pendidikan berhasil disimpan");
                        window.location = "<?= base_url('c_id/lowonganpekerjaan') ?>";

                    } else {
                        alert(res.message);
                    }
                },
                error: function() {
                    alert("Terjadi kesalahan server");
                }
            });
        }

        function hapusRow(btn) {
            $(btn).closest('tr').remove();
        }
    </script>



    <script>
        $('#formDataDiri').on('submit', function(e) {
            e.preventDefault();

            let formData = new FormData(this);

            $.ajax({
                url: "<?= base_url('c_pelamar/store1') ?>",
                type: "POST",
                data: formData,
                dataType: "JSON",
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $('button[type=submit]').prop('disabled', true).text('Menyimpan...');
                },
                success: function(res) {
                    if (res.status) {
                        alert(res.message);
                        nextStep(); // pindah step berikutnya
                    } else {
                        alert(res.message);
                    }
                },
                error: function() {
                    alert('Terjadi kesalahan server');
                },
                complete: function() {
                    $('button[type=submit]').prop('disabled', false).text('Simpan & Lanjut');
                }
            });
        });
    </script>


    <script>
        // Fungsi untuk menampilkan pratinjau foto yang dipilih
        document.getElementById('fotoPAS').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('fotoPreview');

            if (file && file.type.startsWith('image/')) {
                const reader = new FileReader();

                // Ketika file berhasil dibaca
                reader.onload = function(e) {
                    // Menampilkan gambar sebagai pratinjau
                    preview.src = e.target.result;
                    preview.style.display = 'block'; // Menampilkan elemen gambar
                };

                // Membaca file gambar sebagai data URL
                reader.readAsDataURL(file);
            } else {
                // Jika file bukan gambar, sembunyikan pratinjau
                preview.style.display = 'none';
            }
        });
    </script>




    <script>
        // Fungsi untuk mengompres gambar
        function compressImage(file, callback) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = new Image();
                img.onload = function() {
                    const canvas = document.createElement('canvas');
                    const ctx = canvas.getContext('2d');
                    const maxWidth = 800; // Max width to resize image
                    const maxHeight = 800; // Max height to resize image
                    let width = img.width;
                    let height = img.height;

                    // Menghitung skala ukuran
                    if (width > height) {
                        if (width > maxWidth) {
                            height = Math.round(height * maxWidth / width);
                            width = maxWidth;
                        }
                    } else {
                        if (height > maxHeight) {
                            width = Math.round(width * maxHeight / height);
                            height = maxHeight;
                        }
                    }

                    // Set canvas size dan gambar ke dalam canvas
                    canvas.width = width;
                    canvas.height = height;
                    ctx.drawImage(img, 0, 0, width, height);

                    // Mengonversi canvas ke gambar terkompresi
                    canvas.toBlob(function(blob) {
                        callback(blob);
                    }, 'image/jpeg', 0.7); // Mengatur kualitas gambar (0.7)
                };
                img.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }

        // Event listener untuk input Foto PAS (gambar)
        document.getElementById('fotoPAS').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Validasi jika file yang diupload adalah gambar
                if (file.type.startsWith('image/')) {
                    compressImage(file, function(compressedBlob) {
                        // Membuat file baru dari blob yang sudah terkompresi
                        const compressedFile = new File([compressedBlob], file.name, {
                            type: 'image/jpeg'
                        });

                        // Anda bisa mengirim compressedFile melalui AJAX atau menyimpannya
                        const formData = new FormData();
                        formData.append('fotoPAS', compressedFile);
                        // Lakukan pengiriman formData via AJAX atau submit form
                    });
                } else {
                    alert("File yang diunggah bukan gambar. Silakan pilih gambar yang valid.");
                }
            }
        });

        // Event listener untuk input Resume (PDF)
        document.getElementById('resume').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Validasi jika file yang diupload adalah PDF
                if (file.type === 'application/pdf') {
                    // Tidak perlu kompresi untuk PDF, cukup upload langsung atau lakukan pengolahan
                    const formData = new FormData();
                    formData.append('resume', file);
                    // Kirim formData atau lakukan pengolahan lain
                } else {
                    alert("File yang diunggah bukan PDF. Silakan pilih file PDF.");
                }
            }
        });
    </script>




    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const STORAGE_KEY = "form_rekrutmen_temp";

            // =====================
            // LOAD DATA
            // =====================
            const savedData = JSON.parse(localStorage.getItem(STORAGE_KEY)) || {};

            document.querySelectorAll("input, textarea, select").forEach(el => {
                const name = el.name;
                if (!name) return;

                // untuk array field (name[])
                if (name.endsWith("[]")) {
                    const key = name;
                    const index = [...document.querySelectorAll(`[name="${name}"]`)].indexOf(el);
                    if (savedData[key] && savedData[key][index] !== undefined) {
                        el.value = savedData[key][index];
                    }
                } else {
                    if (savedData[name] !== undefined) {
                        el.value = savedData[name];
                    }
                }
            });

            // =====================
            // SAVE DATA
            // =====================
            document.addEventListener("input", function(e) {
                const el = e.target;
                if (!el.name) return;

                let data = JSON.parse(localStorage.getItem(STORAGE_KEY)) || {};

                if (el.name.endsWith("[]")) {
                    const key = el.name;
                    data[key] = [];
                    document.querySelectorAll(`[name="${key}"]`).forEach(input => {
                        data[key].push(input.value);
                    });
                } else {
                    data[el.name] = el.value;
                }

                localStorage.setItem(STORAGE_KEY, JSON.stringify(data));
            });

        });
    </script>


    <script>
        let currentStep = 0;
        const steps = document.querySelectorAll('.step');

        function showStep(index) {
            steps.forEach((step, i) => {
                step.classList.toggle('active', i === index);
            });
        }

        function nextStep() {
            if (currentStep < steps.length - 1) {
                currentStep++;
                showStep(currentStep);
            }
        }

        function prevStep() {
            if (currentStep > 0) {
                currentStep--;
                showStep(currentStep);
            }
        }
    </script>
    <script>
        function tambahRowpen() {
            let table = document.getElementById("tblPendidikan").getElementsByTagName("tbody")[0];
            let row = table.insertRow();

            row.innerHTML = `
    <td>
      <select name="tingkat[]" class="form-select" required>
        <option value="">-- Pilih --</option>
        <option value="SD">SD</option>
        <option value="SMP">SMP</option>
        <option value="SMA/SMK">SMA/SMK</option>
        <option value="D3">D3</option>
        <option value="S1">S1</option>
        <option value="S2">S2</option>
      </select>
    </td>
    <td><input type="text" name="nama_sekolah[]" class="form-control" required></td>
    <td><input type="text" name="tempat_kota[]" class="form-control" required></td>
    <td><input type="text" name="jurusan[]" class="form-control"></td>
    <td><input type="number" name="mulai[]" class="form-control" placeholder="2018" required></td>
    <td><input type="number" name="selesai[]" class="form-control" placeholder="2022"></td>
    <td class="text-center">
      <button type="button" class="btn btn-danger btn-sm" onclick="hapusRow(this)">
        Hapus
      </button>
    </td>
  `;
        }

        function hapusRow(btn) {
            btn.closest("tr").remove();
        }
    </script>

    <script>
        function tambahRow() {
            let table = document.getElementById("tableData").getElementsByTagName('tbody')[0];
            let row = table.insertRow();

            row.innerHTML = `
    <td><input type="text" class='form-control'  name="namaLengkap[]" required></td>
    <td><input type="text" class='form-control' name="tempatLahir[]" required></td>
    <td><input type="date" class='form-control' name="tanggalLahir[]" required></td>
    <td><input type="text" class='form-control' name="pendidikanPekerjaan[]" required></td>
    <td>
      <select class='form-control' name="statusdata[]">
        <option value="Aktif">Aktif</option>
        <option value="Tidak Aktif">Tidak Aktif</option>
      </select>
    </td>
    <td>
      <button type="button" class='btn btn-sm btn-danger' onclick="hapusRow(this)">Hapus</button>
    </td>
  `;
        }

        function hapusRow(btn) {
            let row = btn.parentNode.parentNode;
            row.parentNode.removeChild(row);
        }
    </script>


</body>

</html>