<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Karir | Lowongan Pekerjaan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- GOOGLE FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #4b2aad;
            --primary-dark: #2e186a;
            --secondary: #8f7cf3;
            --bg: #f4f2ff;
            --text: #2b2b2b;
            --white: #ffffff;
        }

        * {
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
        }

        /* NAVBAR */
        .navbar {
            background: var(--white);
            padding: 20px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .05);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .navbar h2 {
            color: var(--primary);
            margin: 0;
        }

        .navbar a {
            text-decoration: none;
            color: var(--primary);
            font-weight: 600;
        }

        /* HERO */
        .hero {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: var(--white);
            padding: 100px 60px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
        }

        .hero h1 {
            font-size: 44px;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 18px;
            line-height: 1.7;
        }

        .hero button {
            margin-top: 30px;
            padding: 15px 35px;
            background: var(--white);
            color: var(--primary);
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
        }

        /* SECTION */
        .section {
            padding: 80px 60px;
        }

        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-title h2 {
            font-size: 32px;
            color: var(--primary-dark);
        }

        /* JOB CARD */
        .jobs {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .job-card {
            background: var(--white);
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, .07);
            transition: .3s;
        }

        .job-card:hover {
            transform: translateY(-5px);
        }

        .job-card h3 {
            color: var(--primary);
            margin-bottom: 10px;
        }

        .job-card span {
            font-size: 14px;
            color: #777;
        }

        .job-card p {
            margin: 15px 0;
            line-height: 1.6;
        }

        .job-card button {
            background: var(--primary);
            color: var(--white);
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
            cursor: pointer;
        }

        /* ABOUT */
        .about {
            background: var(--white);
            border-radius: 24px;
            padding: 60px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: center;
            box-shadow: 0 30px 60px rgba(0, 0, 0, .08);
        }

        /* CTA */
        .cta {
            text-align: center;
            background: linear-gradient(135deg, var(--secondary), var(--primary));
            color: var(--white);
            padding: 80px 40px;
            border-radius: 24px;
        }

        .cta h2 {
            font-size: 32px;
            margin-bottom: 20px;
        }

        .cta button {
            background: var(--white);
            color: var(--primary);
            border: none;
            padding: 15px 40px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 12px;
            cursor: pointer;
        }

        /* FOOTER */
        footer {
            text-align: center;
            padding: 30px;
            color: #777;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .hero {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .about {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .navbar {
                padding: 20px;
            }

            .section {
                padding: 60px 20px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <?php if (isset($_SESSION['nama'])): ?>
        <!-- Navbar untuk pengguna yang sudah login -->
        <div class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container">
                <a class="navbar-brand" href="#">CareerHub</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link active" href="#">Welcome, <?= $_SESSION['nama'] ?></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url() ?>c_id/profil">Profil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url() ?>c_kandidat/history">Riwayat Lamaran</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#"
                                data-bs-toggle="modal"
                                data-bs-target="#tokenModal">
                                Psikotest
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url() ?>c_id/logout">Logout</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Navbar untuk pengguna yang belum login -->
        <div class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container">
                <a class="navbar-brand" href="#">CareerHub</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link active" href="<?= base_url() ?>c_id/login">Login</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    <?php endif; ?>
    <div class="modal fade" id="tokenModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Verifikasi Token Psikotest</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div id="tokenAlert"></div>
                    <form action="<?= base_url() ?>test/verifikasitoken" method="post">
                        <div class="mb-3">
                            <label class="form-label">Masukkan Token</label>
                            <input type="text" name='token' id="token" class="form-control" placeholder="Token Psikotest">
                        </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">
                        Verifikasi
                    </button>
                    </form>

                </div>

            </div>
        </div>
    </div>


    <!-- HERO -->
    <section class="hero">
        <div>
            <h1>Bangun Karier Impianmu Bersama Kami</h1>
            <p>
                Temukan peluang kerja terbaik sesuai dengan keahlian dan passion Anda.
                Proses rekrutmen cepat, transparan, dan profesional.
            </p>
            <button onclick="scrollToJobs()">Lihat Lowongan</button>
        </div>
        <div>
            <!-- bisa isi ilustrasi -->
        </div>
    </section>

    <!-- JOBS -->
    <section class="section" id="jobs">
        <div class="section-title">
            <h2>Lowongan Tersedia</h2>
        </div>

        <div class="jobs">
            <?php foreach ($lowongan as $key => $value) { ?>

                <div class="job-card">
                    <h3><?= $value->NamaJabatan ?></h3>
                    <p>Deskripsi :</p>
                    <p><?= $value->deskripsi ?></p>
                    <p>Persyaratan :</p>
                    <p><?= $value->persyaratan ?></p>
                    <a href='<?= base_url() ?>c_kandidat/apply/<?= $value->jabatan ?>' class='btn btn-sm btn-primary'>Lamar Sekarang</a>
                </div>
            <?php } ?>
        </div>
    </section>

    <!-- ABOUT -->
    <section class="section">
        <div class="about">
            <div>
                <h2>Tentang Perusahaan</h2>
                <p>
                    Kami adalah perusahaan yang berfokus pada pengembangan talenta dan teknologi.
                    Lingkungan kerja kolaboratif, inovatif, dan mendukung pertumbuhan karier.
                </p>
            </div>
            <div>
                <ul>
                    <li>✔ Lingkungan profesional</li>
                    <li>✔ Kesempatan berkembang</li>
                    <li>✔ Proses rekrutmen transparan</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="section">
        <div class="cta">
            <h2>Siap Bergabung Bersama Kami?</h2>
            <p>Kirim lamaran Anda sekarang dan mulai perjalanan karier Anda.</p>
            <a href='<?= base_url() ?>c_id/daftar' class='btn btn-sm btn-primary'>Daftar Sekarang</a>
        </div>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- FOOTER -->
    <footer>
    </footer>

    <script>
        function scrollToJobs() {
            document.getElementById("jobs").scrollIntoView({
                behavior: "smooth"
            });
        }
    </script>

</body>

</html>