<!doctype html>

<html
    lang="en"
    class="layout-menu-fixed layout-compact"
    data-assets-path="<?= base_url() ?>assets/"
    data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8" />
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />

    <title>Rekrutmen</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?= base_url() ?>assets/img/icons/logo.jpg" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&ampdisplay=swap"
        rel="stylesheet" />

    <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/fonts/iconify-icons.css" />

    <!-- Core CSS -->
    <!-- build:css assets/vendor/css/theme.css -->

    <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/libs/node-waves/node-waves.css" />

    <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/css/core.css" />
    <link rel="stylesheet" href="<?= base_url() ?>assets/css/demo.css" />

    <!-- Vendors CSS -->

    <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <!-- endbuild -->

    <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/libs/apex-charts/apex-charts.css" />


    <style>
        #preloading {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .6);
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>

<body>

    <!-- PRELOADER -->
    <div id="preloading">
        <div class="spinner-border text-white" role="status"></div>
    </div>

    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">

            <!-- SIDEBAR -->
            <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
                <div class="app-brand demo">
                    <a href="#" class="app-brand-link">
                        <span class="app-brand-text demo fw-bold ms-2">Psikotest</span>
                    </a>
                </div>

                <!-- <ul class="menu-inner py-1">
                    <li class="menu-item active">
                        <a href="#" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-brain"></i>
                            <div>Test DISC</div>
                        </a>
                    </li>

                    <li class="menu-item">
                        <a href="<?= base_url('test/mbti') ?>" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-user"></i>
                            <div>Test Ketelitian</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="<?= base_url('test/mbti') ?>" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-user"></i>
                            <div>Test Deret Angka</div>
                        </a>
                    </li>

                    <li class="menu-item">
                        <a href="<?= base_url('logout') ?>" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-log-out"></i>
                            <div>Logout</div>
                        </a>
                    </li>
                </ul> -->
                <ul class="menu-inner py-1">
                    <li class="menu-item active">
                        <a href="<?= base_url() ?>test/startDisc" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-brain"></i>
                            <div>Test DISC</div>
                        </a>
                    </li>

                    <li class="menu-item ">
                        <a href="<?= base_url('test/startKetelitian') ?>" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-user"></i>
                            <div>Test Ketelitian</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="<?= base_url('test/startDeretAngka') ?>" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-user"></i>
                            <div>Test Deret Angka</div>
                        </a>
                    </li>

                    <li class="menu-item">
                        <a href="<?= base_url('logout') ?>" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-log-out"></i>
                            <div>Logout</div>
                        </a>
                    </li>
                </ul>
            </aside>
            <!-- /SIDEBAR -->

            <!-- PAGE -->
            <div class="layout-page">

                <!-- NAVBAR -->
                <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme">
                    <div class="navbar-nav-right d-flex align-items-center">
                        <div class="navbar-nav align-items-center">
                            <h5 class="mb-0"></h5>
                        </div>

                        <ul class="navbar-nav flex-row align-items-center ms-auto">
                            <li class="nav-item">
                                <span class="fw-semibold text-uppercase">
                                    <?= $_SESSION['nama'] ?>
                                </span>
                            </li>
                        </ul>
                    </div>
                </nav>
                <!-- /NAVBAR -->

                <!-- CONTENT -->
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">

                        <!-- WELCOME CARD -->
                        <div class="card mb-4">
                            <div class="card-body text-center">
                                <h4>Selamat Datang, <strong><?= strtoupper($_SESSION['nama']) ?></strong></h4>
                                <p class="text-muted">TEST 1 - Test Personality</p>
                            </div>
                        </div>

                        <!-- VIDEO & INSTRUCTION -->
                        <div class="card mb-4">
                            <div class="card-body text-center">
                                <div id='kontenku'>
                                    <div class="alert alert-primary text-start">
                                        <h6 class="fw-bold">Instruksi</h6>
                                        <ul class="mb-0">
                                            <li>Waktu pengerjaan maksimal <strong>10 menit</strong></li>
                                            <li>Jawaban otomatis tersimpan jika waktu habis</li>
                                            <li>Setiap soal hanya boleh memilih satu jawaban</li>
                                            <li>(M) Mendekati | (L) Tidak Mendekati</li>
                                        </ul>
                                    </div>

                                    <button class="btn btn-primary btn-lg mt-3" onclick="mulai()">
                                        <i class="bx bx-play-circle me-1"></i> START
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- SOAL -->

                    </div>

                    <!-- FOOTER -->
                    <footer class="content-footer footer bg-footer-theme">
                        <div class="container-xxl d-flex justify-content-center py-3">
                        </div>
                    </footer>

                </div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="<?= base_url() ?>assets/vendor/libs/jquery/jquery.js"></script>

    <script src="<?= base_url() ?>assets/vendor/libs/popper/popper.js"></script>
    <script src="<?= base_url() ?>assets/vendor/js/bootstrap.js"></script>
    <script src="<?= base_url() ?>assets/vendor/libs/node-waves/node-waves.js"></script>

    <script src="<?= base_url() ?>assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="<?= base_url() ?>assets/vendor/js/menu.js"></script>


    <script>
        function mulai() {
            document.getElementById('preloading').style.display = 'flex';

            $('#kontenku').load('<?= base_url('test/soalDisc') ?>', function() {
                document.getElementById('preloading').style.display = 'none';
            });
        }
    </script>

</body>

</html>