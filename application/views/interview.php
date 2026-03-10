<!-- top navigation -->
<div class="row">
    <div class="col-md-12 col-sm-12">
        <div class="card">
            <div class="card-header bg-light text-dark">
                <h4 class="card-title"><?= $judul; ?></h4>
            </div>
            <div class="card-body">
                <form id="demo-form2" action="<?php echo base_url('C_interview/form_interview'); ?>" method="post" data-parsley-validate class="form-horizontal form-label-left" enctype="multipart/form-data">
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <label for="nama_lengkap"> Nama Lengkap <span class="required">*</span></label>
                            <input type="text" id="nama_lengkap" class="form-control" name="nama_lengkap" value="<?php echo $interview['nama_lengkap']; ?>" readonly>
                            <input type="hidden" class="form-control" name="id_lamaran" value="<?php echo $id_lamaran; ?>" readonly>
                            <input type="hidden" class="form-control" name="id_jadwal" value="<?php echo $this->uri->segment(3); ?>" readonly>
                        </div>
                        <div class="col-md-4">
                            <label for="posisi"> Posisi <span class="required">*</span></label>
                            <input type="text" id="posisi" class="form-control" name="" value="" readonly>
                            <input type="hidden" id="posisi" class="form-control" name="posisi" value="" readonly>

                        </div>

                        <div class="col-md-4">
                            <label for="no_ktp"> No. KTP <span class="required"></span></label>
                            <input type="number" id="no_ktp" class="form-control" name="no_ktp" value="<?php echo $interview['no_ktp']; ?>" readonly>
                        </div>
                    </div>

                    <div class="col-md-3 mt-2">
                        <label for="date"> Tanggal <span class="required">*</span></label>
                        <input type="date" id="date" class="form-control" name="tanggal" value="<?php echo $interview['tanggal_interview']; ?>" readonly>

                    </div>
                    <br>
                    <input type="hidden" name="id" value="<?= $interview['id_interview']; ?>">

                    <br>

            </div>
            <br>

            <div class="container">
                <br>
                <br>
                <p class="text-dark">*note</p>
                <ul class="text-dark">
                    <li>KEMAMPUAN TEKNIS</li>
                    <ul>
                        <li>Minta calon karyawan untuk menjelaskan hal-hal yang bersifat teknis sesuai dengan pendidikan dan persyaratan jabatan.</li>
                    </ul>
                    <br>
                    <li>BERPENGALAMAN</li>
                    <ul>
                        <li>Untuk mengetahui seberapa jauh pengetahuan calon tentang pekerjaan, mintalah ia untuk memberikan gambaran kasar mengenai apa saja yang akan ia kerjakan jika ia menduduki posisi tersebut, atau dengan pengalaman yang sudah ia miliki itu bagaimana ia menyelesaikan permasalahan/tugas-tugas pada posisi tersebut.</li>
                    </ul>
                    <br>
                    <li>FRESH GRADUATE</li>
                    <ul>
                        <li>Dapat ditanyakan mengenai konsep-konsep dasar dari ilmu yang ia pelajari serta relevansinya dengan dunia pekerjaan, atau mengenai proses pengerjaan skripsi atau karya tulis (lihat dari sisi teori dan metode), atau dapat ditanyakan juga dengan bekal ilmu yang ia miliki, hal-hal apa saja (terutama yang aplikatif) yang dapat ia sumbangkan bagi perusahaan.</li>
                    </ul>
                    <br>
                    <li>OBSERVASI</li>
                    <ul>
                        <li>Selama proses menjawab, observasi bagaimana logika jawaban, cara menganalisa masalah, atau kreativitas/ide-ide baru dalam menjalankan tugasnya.</li>
                    </ul>
                </ul>
                <br>

                <h6>NILAI</h6>
                <input type="hidden" id="nilai1">
                <div class="form-check">
                    <input class="form-check-input sb-1" value="1" type="radio" onclick="nilai_1(1)" name="exampleRadios" id="exampleRadios1">
                    <label class="form-check-label" for="exampleRadios1">SANGAT BAIK</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input b-1" value="2" type="radio" onclick="nilai_1(1)" name="exampleRadios" id="exampleRadios2">
                    <label class="form-check-label" for="exampleRadios2">BAIK</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input k-1" value="3" type="radio" onclick="nilai_1(0)" name="exampleRadios" id="exampleRadios3">
                    <label class="form-check-label" for="exampleRadios3">KURANG</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input sk-1" value="4" type="radio" onclick="nilai_1(0)" name="exampleRadios" id="exampleRadios4">
                    <label class="form-check-label" for="exampleRadios4">SANGAT KURANG</label>
                </div>
                <input type="hidden" id="nilai-satu" value="" name="">
                <br><br>

                <p class="text-dark">*note</p>
                <ul class="text-dark">
                    <li>SISTEMATIKA KERJA</li>
                    <br>
                    <li>FRESH GRADUATE</li>
                    <ul>
                        <li>Tanyakan bagaimana ia membuat perencanaan tugas bisa dalam pembuatan skripsi, PKL atau pengalaman organisasi.</li>
                    </ul>
                    <br>
                    <li>PENGALAMAN</li>
                    <ul>
                        <li>Bila anda dihadapkan pada berbagai jenis pekerjaan misalnya ........, ......, ....., .... (sesuai dengan problematika yang sering dihadapi dalam pekerjaan tersebut), apa yang mendasari anda untuk membuat urutan prioritas? Mengapa demikian?</li>
                    </ul>
                    <br>
                </ul>

                <h6>NILAI</h6>
                <input type="hidden" id="nilai2">

                <div class="form-check">
                    <input class="form-check-input sb-2" value="1" type="radio" onchange="nilai_2(1)" name="Radios" id="exampleRadios5">
                    <label class="form-check-label" for="exampleRadios5">SANGAT BAIK</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input b-2" onchange="nilai_2(1)" value="2" type="radio" name="Radios" id="exampleRadios6">
                    <label class="form-check-label" for="exampleRadios6">BAIK</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input k-2" onchange="nilai_2(0)" value="3" type="radio" name="Radios" id="exampleRadios7">
                    <label class="form-check-label" for="exampleRadios7">KURANG</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input sk-2" onchange="nilai_2(0)" value="4" type="radio" name="Radios" id="exampleRadios8">
                    <label class="form-check-label" for="exampleRadios8">SANGAT KURANG</label>
                </div>
                <input type="hidden" value="" id="nilai-dua" name="">
                <br><br>

                <div class="row">
                    <div class="col">
                        <div class="form-group">
                            <label for="exampleFormControlTextarea1">Kelebihan <span class="text-danger">*</span></label>
                            <textarea required class="form-control" name="kelebihan" id="exampleFormControlTextarea1" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="col">
                        <div class="form-group">
                            <label for="exampleFormControlTextarea1">Kekurangan <span class="text-danger">*</span></label>
                            <textarea required class="form-control" name="kekurangan" id="exampleFormControlTextarea1" rows="3"></textarea>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                        <div class="form-group">
                            <label for="exampleFormControlTextarea1" class="text-center">Catatan khusus</label>
                            <textarea class="form-control" name="catatan_khusus" id="exampleFormControlTextarea1" rows="3"></textarea>
                        </div>
                    </div>
                </div>

                <br><br>

                <div class="custom-control custom-radio custom-control-inline">
                    <input type="radio" required value="1" id="customRadioInline1" name="custom" class="custom-control-input ">
                    <label class="custom-control-label " for="customRadioInline1">Disarankan</label>
                </div>
                <div class="custom-control custom-radio custom-control-inline">
                    <input type="radio" required value="2" id="customRadioInline3" name="custom" class="custom-control-input">
                    <label class="custom-control-label dipertimbangkan" for="customRadioInline3">Dipertimbangkan</label>
                </div>
                <div class="custom-control custom-radio custom-control-inline">
                    <input type="radio" required value="3" id="customRadioInline2" name="custom" class="custom-control-input">
                    <label class="custom-control-label tidak-disarankan" for="customRadioInline2">Tidak disarankan</label>
                </div>

                <br><br>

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