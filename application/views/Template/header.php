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

  <!-- Page CSS -->

  <!-- Helpers -->
  <script src="<?= base_url() ?>assets/vendor/js/helpers.js"></script>
  <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->

  <!--? Config: Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file. -->

  <script src="<?= base_url() ?>assets/js/config.js"></script>
</head>

<body>
  <!-- Layout wrapper -->
  <div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
      <!-- Menu -->

      <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
        <div class="app-brand demo">
          <a href="index.html" class="app-brand-link">
            <span class="app-brand-logo demo me-1">
              <img width="50px" src="<?= base_url() ?>assets/img/icons/logo.jpg" alt="Logo" class="login-logo">

            </span>
            <span class="app-brand-text demo menu-text fw-semibold ms-2">Rekrutmen Sistem</span>
          </a>

          <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="menu-toggle-icon d-xl-inline-block align-middle"></i>
          </a>
        </div>

        <div class="menu-inner-shadow"></div>

        <ul class="menu-inner py-1">
          <!-- Dashboards -->
          <li class="menu-item active open">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
              <i class="menu-icon icon-base ri ri-home-smile-line"></i>
              <div data-i18n="Dashboards">Dashboards</div>

            </a>

          </li>

          <!-- Layouts -->


          <!-- Front Pages -->


          <!-- Apps & Pages -->
          <li class="menu-header mt-7">
            <span class="menu-header-text"> Karier</span>
          </li>

          <li class="menu-item">
            <a
              href="<?= base_url() ?>c_caripekerjaan/datacaripekerjaan"
              target="_blank"
              class="menu-link">
              <i class="menu-icon icon-base ri ri-calendar-line"></i>
              <div data-i18n="Calendar">Lowongan Pekerjaan</div>
            </a>
          </li>

          <!-- Pages -->


          <!-- Components -->
          <li class="menu-header mt-7"><span class="menu-header-text">REKRUTMEN</span></li>
          <!-- Cards -->
          <?php if ($_SESSION['role'] == 1) { ?>
            <li class="menu-item">
              <a href="<?= base_url() ?>c_kandidat/test_cv" class="menu-link">
                <i class="menu-icon icon-base ri ri-bank-card-2-line"></i>
                <div data-i18n="Basic">Seleksi Administrasi</div>
              </a>
            </li>
          <?php } ?>

          <li class="menu-item">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
              <i class="menu-icon icon-base ri ri-calendar-schedule-line"></i>
              <div data-i18n="Form Layouts">Jadwal</div>
            </a>
            <ul class="menu-sub">
              <li class="menu-item">
                <a href="<?= base_url() ?>c_interview/jadwalinterview" class="menu-link">
                  <div data-i18n="Vertical Form"> Interview</div>
                </a>
              </li>
              <!-- <li class="menu-item">
                <a href="form-layouts-horizontal.html" class="menu-link">
                  <div data-i18n="Horizontal Form"> HR Interview</div>
                </a>
              </li> -->
            </ul>
          </li>
          <li class="menu-item">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
              <i class="menu-icon icon-base ri ri-bar-chart-2-line"></i>
              <div data-i18n="Form Layouts">Nilai</div>
            </a>
            <ul class="menu-sub">
              <li class="menu-item">
                <a href="<?= base_url() ?>c_psikotes/datahasilpsikotes" class="menu-link">
                  <div data-i18n="Vertical Form"> Psikotest</div>
                </a>
              </li>
              <li class="menu-item">
                <a href="<?= base_url() ?>c_interview/hasilinterview" class="menu-link">
                  <div data-i18n="Horizontal Form"> Interview</div>
                </a>
              </li>
              <li class="menu-item">
                <a href="<?= base_url() ?>c_interview/hasilinterview" class="menu-link">
                  <div data-i18n="Horizontal Form">On Boarding</div>
                </a>
              </li>
            </ul>
          </li>


          <?php if ($_SESSION['role'] == 1) { ?>
            <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon icon-base ri ri-settings-2-line"></i>
                <div data-i18n="Form Layouts">Master</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="<?= base_url() ?>c_user" class="menu-link">
                    <div data-i18n="Vertical Form"> Master User</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="<?= base_url() ?>test/soaldicmaster" class="menu-link">
                    <div data-i18n="Horizontal Form"> Master DISC</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="<?= base_url() ?>c_soalketelitian" class="menu-link">
                    <div data-i18n="Horizontal Form"> Master Deret Angka</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="<?= base_url() ?>jabatan" class="menu-link">
                    <div data-i18n="Horizontal Form"> Master Jabatan</div>
                  </a>
                </li>
              </ul>
            </li>
          <?php } ?>
          <li class="menu-item">
            <a href="cards-basic.html" class="menu-link">
              <!-- <i class="menu-icon icon-base ri ri-bank-card-2-line"></i> -->
              <!-- <div data-i18n="Basic">On Boarding</div> -->
            </a>
          </li>
          <!-- Form Validation -->

          <!-- Misc -->
        </ul>
      </aside>
      <!-- / Menu -->

      <!-- Layout container -->
      <div class="layout-page">
        <!-- Navbar -->

        <nav
          class="layout-navbar container-xxl navbar-detached navbar navbar-expand-xl align-items-center bg-navbar-theme"
          id="layout-navbar">
          <div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 d-xl-none">
            <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
              <i class="icon-base ri ri-menu-line icon-md"></i>
            </a>
          </div>

          <div class="navbar-nav-right d-flex align-items-center justify-content-end" id="navbar-collapse">
            <!-- Search -->
            <div class="navbar-nav align-items-center">
              <div class="nav-item d-flex align-items-center">
                <i class="icon-base ri ri-search-line icon-lg lh-0"></i>
                <input
                  type="text"
                  class="form-control border-0 shadow-none"
                  placeholder="Search..."
                  aria-label="Search..." />
              </div>
            </div>
            <!-- /Search -->

            <ul class="navbar-nav flex-row align-items-center ms-md-auto">
              <!-- Place this tag where you want the button to render. -->
              <li class="nav-item lh-1 me-4">

              </li>

              <!-- User -->
              <li class="nav-item navbar-dropdown dropdown-user dropdown">
                <a
                  class="nav-link dropdown-toggle hide-arrow p-0"
                  href="javascript:void(0);"
                  data-bs-toggle="dropdown">
                  <div class="avatar avatar-online">
                    <img src="<?= base_url() ?>assets/img/avatars/1.png" alt="alt" class="rounded-circle" />
                  </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                  <li>
                    <a class="dropdown-item" href="#">
                      <div class="d-flex">
                        <div class="flex-shrink-0 me-3">
                          <div class="avatar avatar-online">
                            <img src="<?= base_url() ?>assets/img/avatars/1.png" alt="alt" class="w-px-40 h-auto rounded-circle" />
                          </div>
                        </div>

                      </div>
                    </a>
                  </li>
                  <li>
                    <div class="dropdown-divider my-1"></div>
                  </li>
                  <li>
                    <div class="dropdown-divider my-1"></div>
                  </li>
                  <li>
                    <div class="d-grid px-4 pt-2 pb-1">
                      <a class="btn btn-danger d-flex" href="<?= base_url() ?>c_login/logout">
                        <small class="align-middle">Logout</small>
                        <i class="ri ri-logout-box-r-line ms-2 ri-xs"></i>
                      </a>
                    </div>
                  </li>
                </ul>
              </li>
              <!--/ User -->
            </ul>
          </div>
        </nav>

        <!-- / Navbar -->

        <!-- Content wrapper -->
        <div class="content-wrapper">
          <!-- Content -->

          <!-- / Content -->

          <!-- Footer -->

          <!-- / Footer -->

          <!-- / Layout wrapper -->

          <script src="https://unpkg.com/intro.js/minified/intro.min.js"></script>


          <!-- Core JS -->