<!-- top navigation -->
<div class="row">
    <div class="col-md-12 col-sm-12">
        <div class="card">
            <div class="card-header bg-light text-dark">
                <h4 class="card-title"><?= $judul; ?></h4>
            </div>
            <div class="card-body">
                <form id="demo-form2" action="<?php echo base_url('C_interview/form_interviewofr'); ?>" method="post" data-parsley-validate class="form-horizontal form-label-left" enctype="multipart/form-data">
                    <br>
                    <div class="row">
                        <div class="col-md-3">
                            <label for="nama_lengkap"> Nama Lengkap <span class="required">*</span></label>
                            <input type="text" id="nama_lengkap" class="form-control" name="nama_lengkap" value="<?php echo $interview['nama_lengkap']; ?>" readonly>
                            <input type="hidden" class="form-control" name="id_lamaran" value="<?php echo $id_lamaran; ?>" readonly>
                            <input type="hidden" class="form-control" name="id_jadwal" value="<?php echo $this->uri->segment(3); ?>" readonly>
                        </div>
                        <div class="col-md-3">
                            <label for="posisi"> Posisi <span class="required">*</span></label>
                            <input type="text" id="posisi" class="form-control" name="" value="" readonly>
                            <input type="hidden" id="posisi" class="form-control" name="posisi" value="" readonly>

                        </div>

                        <div class="col-md-3 ">
                            <label for="date"> Tanggal <span class="required">*</span></label>
                            <input type="date" id="date" class="form-control" name="tanggal" value="<?php echo $interview['tanggal_interview']; ?>" readonly>

                        </div>
                    </div>

                    <div class="row mt-5">
                        <div class="col-md-3">
                            <label for="">Offering</label>
                            <input
                                type="text"
                                name="offering_display"
                                id="offering"
                                class="form-control"
                                placeholder="Rp 0"
                                onkeyup="formatRupiah(this)">
                            <input type="hidden" name="offering">
                        </div>
                    </div>
                    <div class="row">

                        <div class="col">
                            <label for=""> Keterangan</label>
                            <textarea name="ket" class='form-control' id=""></textarea>
                        </div>

                    </div>
                    <br>
                    <input type="hidden" name="id" value="<?= $interview['id_interview']; ?>">

                    <br>

            </div>
            <br>

            <div class="container">

                <div class="item form-group">
                    <div class="col-md-3 col-sm-6">
                        <label for="jam_interview"> Nama pewawancara 1 <span class="required">*</span></label>
                        <input type="name" id="jam_interview" class="form-control" value="<?= $interview['username']; ?>" name="pewawancara_satu" readonly>
                    </div>
                </div>

                <br><br>

                <div class="ln_solid"></div>

                <div class="item form-group">
                    <div class="col-md-6 col-sm-6">
                        <a href="#modalsimpan" data-toggle="modal">
                            <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> SIMPAN</button></a>
                        <button class="btn btn-primary" type="reset"><i class="fa fa-refresh"></i> RESET</button>
                    </div>
                </div>

                <!-- Modal -->
                <div class="modal" id="modalsimpan" tabindex="-1" role="dialog">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Simpan Data</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <h4>Yakin akan menyimpan data ini?</h4>
                            </div>
                            <div class="modal-footer">
                                <form id="formsimpan" action="" method="post">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tidak</button>
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            </form>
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
<script src="<?= base_url(); ?>assets/vendors/fontawesome/all.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script>
    let table = new DataTable('#datatable');
</script>
<script>
    function formatRupiah(input) {
        let value = input.value.replace(/[^0-9]/g, '');

        let rupiah = new Intl.NumberFormat('id-ID').format(value);

        input.value = value ? 'Rp ' + rupiah : '';
        document.querySelector("input[name='offering']").value = value;
    }
</script>

<script>
    $("#customRadioInline1").prop("checked", false);

    function nilai_1(e) {
        $("#nilai1").val(e);

        // console.log($("[name=exampleRadios]").val());
        // document.getElementById("nilai-satu").value=x; 
        console.log(e);
        // var nilai_2 = $(".sb-2").val();
        var nilai_2 = $("#nilai2").val();
        var nilai_satu = e + nilai_2;
        console.log(nilai_satu);
        if (e == 1 && nilai_2 == 1) {

            $("#customRadioInline1").prop("checked", true);
            $("#customRadioInline1").prop("disabled", false);

            $("#customRadioInline2").prop("disabled", true);
            $("#customRadioInline3").prop("disabled", true);



        }
        if (e == 1 && nilai_2 == 0) {


            $("#customRadioInline3").prop("checked", true);
            $("#customRadioInline1").prop("disabled", true);
            $("#customRadioInline3").prop("disabled", false);

            $("#customRadioInline2").prop("disabled", true);





        }

        if (e == 0 && nilai_2 == 0) {

            $("#customRadioInline2").prop("disabled", false);

            $("#customRadioInline2").prop("checked", true);
            $("#customRadioInline1").prop("disabled", true);
            $("#customRadioInline3").prop("disabled", true);




        }



        if (e == 0 && nilai_2 == 1) {

            $("#customRadioInline1").prop("checked", true);
            $("#customRadioInline1").prop("disabled", false);

            $("#customRadioInline3").prop("disabled", true);
            $("#customRadioInline1").prop("disabled", true);


        }
    }



    function nilai_2(e) {


        $("#nilai2").val(e);


        // document.getElementById("nilai-dua").value=y; 
        // console.log(e);


        var nilai_2 = $("#nilai1").val();

        console.log(nilai_2);

        if (e == 1 && nilai_2 == 1) {

            $("#customRadioInline1").prop("checked", true);
            $("#customRadioInline1").prop("disabled", false);

            $("#customRadioInline2").prop("disabled", true);
            $("#customRadioInline3").prop("disabled", true);



        }
        if (e == 1 && nilai_2 == 0) {


            $("#customRadioInline3").prop("checked", true);
            $("#customRadioInline1").prop("disabled", true);
            $("#customRadioInline3").prop("disabled", false);

            $("#customRadioInline2").prop("disabled", true);





        }

        if (e == 0 && nilai_2 == 0) {

            $("#customRadioInline2").prop("disabled", false);

            $("#customRadioInline2").prop("checked", true);
            $("#customRadioInline1").prop("disabled", true);
            $("#customRadioInline3").prop("disabled", true);




        }



        if (e == 0 && nilai_2 == 1) {

            $("#customRadioInline3").prop("checked", true);
            $("#customRadioInline3").prop("disabled", false);

            $("#customRadioInline2").prop("disabled", true);
            $("#customRadioInline1").prop("disabled", true);


        }

    }







    //                 var f = $('#nilai-satu').val();
    //                 var d = document.getElementById("nilai-dua").text; 
    // ;
    //                 console.log(d);
    // if(nilai-satu == 3 ){




    // }



    // function eksekusi(){

    // }
    // var nilai-1 = document.getElementById("nilai-1").value ;
    // console.log(nilai-1);
</script>


</body>

</html>