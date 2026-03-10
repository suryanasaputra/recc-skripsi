<!doctype html>

<html
    lang="en"
    class="layout-wide customizer-hide"
    data-assets-path="<?= base_url() ?>assets/"
    data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8" />
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />

    <title>Demo: Register Basic - Pages | Materio - Bootstrap Dashboard FREE</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?= base_url() ?>assets/img/favicon/favicon.ico" />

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

    <!-- Page CSS -->
    <!-- Page -->
    <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/css/pages/page-auth.css" />

    <!-- Helpers -->
    <script src="<?= base_url() ?>assets/vendor/js/helpers.js"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->

    <!--? Config: Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file. -->

    <script src="<?= base_url() ?>assets/js/config.js"></script>
</head>

<body>
    <!-- Content -->

    <div class="position-relative">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner py-6 mx-4">
                <!-- Register Card -->
                <div class="card p-sm-7 p-2">
                    <!-- Logo -->

                    <!-- /Logo -->
                    <div class="card-body mt-1">
                        <div class="text-center mb-4">
                        </div>

                        <h4 class="mb-1">Daftar Akun</h4>
                        <?php echo $this->session->flashdata('message'); ?>

                        <form class="user" method="post" action="<?= base_url('c_id/prosesDaftar'); ?>">
                            <div class="form-group mt-3">
                                <input type="text" required class="form-control form-control-user" id="name" name="name" placeholder="Nama Lengkap">
                                <?= form_error('name', '<small class="text-danger pl-3">', '</small>'); ?>
                            </div>
                            <div class="form-group mt-3">
                                <input type="email" required class="form-control form-control-user" id="email" name="email" placeholder="Email">
                                <?= form_error('email', '<small class="text-danger pl-3">', '</small>'); ?>
                            </div>
                            <!-- <div class="form-group mt-3">
                                <input type="password" required class="form-control form-control-user" id="password2" name="password" placeholder=" Password">
                            </div> -->
                            <div class="form-group mt-3">
                                <input type="password" required class="form-control form-control-user" id="password2" name="password" placeholder="Kata Sandi">
                            </div>
                            <div class="form-group mt-3">
                                <input type="password" required class="form-control form-control-user" id="confirmPassword" name="confirmPassword" placeholder="Konfirmasi Kata Sandi">
                                <small id="error-message" class="text-danger" style="display:none;">Kata sandi tidak cocok!</small>
                            </div>

                            <button type="submit" class="btn btn-primary btn-user btn-block mt-3 mb-5">
                                Daftar
                            </button>
                        </form>

                        <p class="text-center mb-5">
                            <span>Sudah Ada Akun?</span>
                            <a href="<?= base_url('c_login') ?>">
                                <span>Masuk</span>
                            </a>
                        </p>
                    </div>
                </div>
                <!-- Register Card -->
                <img
                    src="<?= base_url() ?>assets/img/illustrations/tree-3.png"
                    alt="auth-tree"
                    class="authentication-image-object-left d-none d-lg-block" />
                <img
                    src="<?= base_url() ?>assets/img/illustrations/auth-basic-mask-light.png"
                    class="authentication-image d-none d-lg-block scaleX-n1-rtl"
                    height="172"
                    alt="triangle-bg" />
                <img
                    src="<?= base_url() ?>assets/img/illustrations/tree.png"
                    alt="auth-tree"
                    class="authentication-image-object-right d-none d-lg-block" />
            </div>
        </div>
    </div>

    <!-- / Content -->


    <!-- Core JS -->

    <script src="<?= base_url() ?>assets/vendor/libs/jquery/jquery.js"></script>

    <script src="<?= base_url() ?>assets/vendor/libs/popper/popper.js"></script>
    <script src="<?= base_url() ?>assets/vendor/js/bootstrap.js"></script>
    <script src="<?= base_url() ?>assets/vendor/libs/node-waves/node-waves.js"></script>

    <script src="<?= base_url() ?>assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="<?= base_url() ?>assets/vendor/js/menu.js"></script>

    <!-- endbuild -->

    <!-- Vendors JS -->

    <!-- Main JS -->

    <script src="<?= base_url() ?>assets/js/main.js"></script>
    <script>
        const password = document.getElementById('password2');
        const confirmPassword = document.getElementById('confirmPassword');
        const errorMessage = document.getElementById('error-message');

        confirmPassword.addEventListener('input', function() {
            if (password.value !== confirmPassword.value) {
                errorMessage.style.display = 'block'; // Menampilkan pesan error
            } else {
                errorMessage.style.display = 'none'; // Menyembunyikan pesan error jika cocok
            }
        });
    </script>


    <!-- Page JS -->

    <!-- Place this tag before closing body tag for github widget button. -->
    <script async="async" defer="defer" src="https://buttons.github.io/buttons.js"></script>
</body>

</html>