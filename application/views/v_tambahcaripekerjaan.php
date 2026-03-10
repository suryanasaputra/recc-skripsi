<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<?php
require 'vendor/autoload.php';

use GuzzleHttp\Client;


?>

<div class="right_col" role="main">
  <div class="clearfix"></div>
  <div class="row">
    <div class="col-md-12 col-sm-12">
      <div class="card">
        <div class="card-header bg-light text-white">
          <!-- <h4 class="mb-0">Tambah Cari Pekerjaan</h4> -->
          <a href="<?= base_url(); ?>c_caripekerjaan/datacaripekerjaan" class='btn btn-sm btn-danger'><span class='fas fa-reply'></span></a>
        </div>
        <div class="card-body ">
          <form id="demo-form2" action="<?php echo base_url('c_caripekerjaan/tambah_aksi'); ?>" method="post" class="form-horizontal form-label-left" enctype="multipart/form-data">

            <!-- Kategori Department -->
            <div class="form-group mb-2 row">
            </div>
            <!-- Jabatan -->
            <div class="form-group mb-2 row">
              <label for="cp_jabatan" class="col-md-3 col-sm-6 col-form-label">
                Jabatan <span class="required text-danger">*</span>
              </label>
              <div class="col-md-6">

                <select id="pewawancara_1" class="form-control" onchange="getapi(this.value)" name="cp_jabatan" required>
                  <option value="">Pilih Jabatan</option>
                  <?php foreach ($jabatan as $j) { ?>
                    <option value="<?= $j->idJabatan ?>"><?= $j->NamaJabatan ?></option>

                  <?php } ?>
                </select>
              </div>
            </div>
            <div class="form-group mb-2 row">
              <label for="cp_jabatan" class="col-md-3 col-sm-6 col-form-label">
                Spesifikasi <span class="required text-danger">*</span>
              </label>
              <div class="col-md-6">

                <textarea class='form-control' name="spesifikasi" id=""></textarea>
              </div>
            </div>
            <div class="form-group mb-2 row">
              <label for="cp_jabatan" class="col-md-3 col-sm-6 col-form-label">
                Deskripsi <span class="required text-danger">*</span>
              </label>
              <div class="col-md-6">
                <textarea class='form-control' name="deskripsi" id=""></textarea>
              </div>
            </div>

            <!-- PTK -->
            <div class="form-group mb-2 row">
              <label for="ptk" class="col-md-3 col-sm-6 col-form-label">
                <span class=" text-danger"></span>
              </label>
              <div class="col-md-6">
              </div>
            </div>

            <div class="" id='ptk-container'></div>







            <!-- Status -->
            <div class="form-group mb-2 row">
              <label for="cp_status" class="col-md-3 col-sm-6 col-form-label">
                Status <span class="required text-danger">*</span>
              </label>
              <div class="col-md-6">
                <select id="cp_status" name="cp_status" class="form-control" required>
                  <option value="">Pilih</option>
                  <option value="Aktif">Aktif</option>
                  <option value="Nonaktif">Nonaktif</option>
                </select>
              </div>
            </div>

            <!-- Start Date -->
            <div class="form-group mb-2 row">
              <label for="startdate" class="col-md-3 col-sm-6 col-form-label">
                Start Date <span class="required text-danger">*</span>
              </label>
              <div class="col-md-6">
                <input type="date" name="startdate" class="form-control mt-2 mb-2" required>
              </div>
            </div>

            <!-- End Date -->
            <div class="form-group mb-2 row">
              <label for="enddate" class="col-md-3 col-sm-6 col-form-label">
                End Date <span class="required text-danger">*</span>
              </label>
              <div class="col-md-6">
                <input type="date" name="enddate" class="form-control mt-2 mb-2" required>
              </div>
            </div>

            <!-- Gambar -->
            <!-- Submit -->
            <div class="ln_solid"></div>
            <div class="form-group mb-2 row">
              <div class="col-md-6 offset-md-3">
                <button type="submit" class="btn btn-success">
                  <i class="fa fa-save"></i> SIMPAN
                </button>
                <button type="reset" class="btn btn-primary">
                  <i class="fa fa-refresh"></i> RESET
                </button>
              </div>
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>
</div>


<!-- ===============================================-->
<!--    JavaScripts-->
<!-- ===============================================-->
<script src="<?php echo base_url(); ?>assets/js/jquery.min.js"></script>
<script src="<?= base_url(); ?>assets/vendors/popper/popper.min.js"></script>
<script src="<?= base_url(); ?>assets/vendors/bootstrap/bootstrap.min.js"></script>
<script src="<?= base_url(); ?>assets/vendors/anchorjs/anchor.min.js"></script>
<script src="<?= base_url(); ?>assets/vendors/is/is.min.js"></script>
<script src="<?= base_url(); ?>assets/vendors/fontawesome/all.min.js"></script>
<script src="<?= base_url(); ?>assets/vendors/lodash/lodash.min.js"></script>
<!-- <script src="<?= base_url(); ?>assets/vendors/list.js/list.min.js"></script> -->
<script src="<?= base_url(); ?>assets/vendors/feather-icons/feather.min.js"></script>
<script src="<?= base_url(); ?>assets/vendors/dayjs/dayjs.min.js"></script>
<script src="<?= base_url(); ?>assets/vendors/echarts/echarts.min.js"></script>
<script src="<?= base_url(); ?>assets/vendors/mapbox-gl/mapbox-gl.js"></script>
<script src="<?= base_url(); ?>assets/vendors/swiper/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>


<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


<script>
  let table = new DataTable('#datatable');
</script>
<!-- 
<script>
    $(document).ready(function() {
        $('#datatable').DataTable({
            "paging": true,
            "searching": true,
            "info": true,
            "responsive": true,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Indonesian.json"
            }
        });
    });
</script> -->
<script>
  $(document).ready(function() {
    $('#pewawancara_1').select2();
    $('#cp_kategori_department').select2();
    $('.js-example-basic-multiple').select2();
    $(".ptkmanual").hide();







    // Tambah input baru
    $(document).on('click', '.add-ptk', function() {
      let newInput = `
      <div class='form-group row'>
        <label for="ptk" class="col-md-3 col-sm-6 col-form-label">
                PTK Manual <span class=" text-danger"></span>
        </label>
        <div class="col-md-3">
          <input type="text" class='form-control mb-2' name="ptkmanual[]" id="">
        </div>
        <div class="col-md-2">
            <button class="btn btn-sm btn-danger remove-ptk" type="button"><i class="fa-solid fa-delete-left"></i></button>
        </div>
      </div>
            `;
      $('#ptk-container').append(newInput);
    });

    // Hapus input
    $(document).on('click', '.remove-ptk', function() {
      $(this).closest('.form-group').remove();
    });










    // Function to load PTK data dynamically
    function getapi(x) {
      $.ajax({
        url: '<?= base_url('c_kandidat/getptk') ?>',
        method: 'POST',
        data: {
          'ptk': x,
        },
        dataType: 'JSON',
        success: function(data) {
          var content = document.getElementById("ptk");
          content.innerHTML = "";
          var template = (row) => `  
                        <option value="${row.no_pengajuan}">${row.no_ptk}</option>
                    `
          for (var row of data) {
            var element = template(row);
            content.insertAdjacentHTML('beforeend', element);
          }

        }
      });
    }


    $('.ptk-check').on('change', function() {
      let fieldId = "#field-" + $(this).attr("id"); // contoh: #field-ptk1
      if ($(this).is(':checked')) {
        $(".ptkmanual").show();
      } else {
        $(".ptkmanual").hide();

      }
    });




  });


  function getvalidptk(x) {

    $.ajax({
      url: '<?= base_url('c_kandidat/getvalidptk') ?>',
      method: 'POST',
      data: {
        'ptk': x,
      },
      dataType: 'JSON',
      success: function(data) {

        // console.log(data)
        if (data.hasil == true) {

        } else {

          alert("Data PTK Tidak Ditemukan");

        }

      }
    });




  }
</script>

</html>