<!DOCTYPE html>
<html lang="en">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <!-- Meta, title, CSS, favicons, etc. -->
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <title>TVIP | Jadwal Interview</title>

  <link href="<?php echo base_url();?>assets/images/logotvip.png" rel="icon">
  <link href="<?php echo base_url();?>assets/images/logotvip.png" rel="apple-touch-icon">

  <!-- Bootstrap -->
  <link href="<?php echo base_url();?>assets/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="<?php echo base_url();?>assets/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
  <!-- NProgress -->
  <script type="text/javascript">
    window.print();
    window.addEventListener('afterprint',(event)=>{
    window.location = "http://assessment.tvip.co.id/adm/c_interview/hasilInterview";
    });
</script>

</head>
<style>

            tr{
            font-size: 13px;
            line-height:14px;
            }

</style>
<body>

<table border="3" width="900px">
    <!--header-->
    <tr bgcolor="">
    <td colspan="3" style="font-family: Tahoma, Ganeva, sans-serif;">
        <img src="<?php echo base_url(); ?>assets/images/logotvip.png" id="logo" style="float:left; width:17%; border: 3px solid;">
        <div class="title">
         <center><br><h4><b style="font-size: 20px;"><big>PT.TIRTA VARIA INTIPRATAMA</big></h6></b></center>
            <center>
            </br>
                <h4><b>FORM PENILAIAN WAWANCARA USER UNTUK CALON KARYAWAN</b></h4>
            </center>
            
            </div> 
            </div>
        </td>
    <!-- tag dihilangkan-->
    </tr>
 
        <td bgcolor="" valign="top">
            <table>
  
            <tr style="font-family: Tahoma, Ganeva, sans-serif;">
                <td width="200px">Nama Lengkap</td>
                <td width="20px">:</td>
                <td width="380px"><strong><?php echo $interview['nama_lengkap'];?></strong></td>
                <td rowspan="30"> 
                    </td>
                </tr>
                <tr>

                    <td width="200px">Usia</td>
                    <td width="20px">:</td>
                    <td width="380px"><strong><?php echo $interview['umur'];?></strong></td>
                    <td rowspan="30"> 
                        
                        </td>
                </tr>
                <tr>
                    <td width="200px">Pendidikan</td>
                    <td width="20px">:</td>
                    <td width="380px"><strong><?php echo $interview['pendidikan'];?></strong></td>
                    <td rowspan="30"> 
                        </td>
                    
                    </tr>
                    <br>
                <table border="2px" class="text-center mt-5">
                <tr>
                    <th>NO</th>
                    <th width="100%">KOMPETENSI</th>
                    
                    </tr>
                <tr>
                    <td>1</td>
                    <td width="80%" CLASS="text-left">
                        
                    <b>
                    KEMAMPUAN TEKNIS    
                    </b>

                        <p>Minta calon karyawan untuk menjelaskan hal – hal yang bersifat teknis sesuai dengan pendidikan dan persyaratan jabatan.</p>

                    </td>
                    </tr>
                <tr>
                    <td>&emsp;</td>
                    <td width="80%" CLASS="text-left">
                    BERPENGALAMAN
                    <p>Untuk mengetahui seberapa jauh pengetahuan calon tentang pekerjaan, mintalah ia untuk memberikan gambaran kasar mengenai apa saja yang akan kerjakan jika ia menduduki posisi tersebut, atau dengan pengalaman yang sudah ia miliki itu bagaimana ia menyelesaikan permasalahan/tugas – tugas pada posisi tersebut. Hal yang dapat dilihat adalah bagaimana proses penerapan pengalaman dan pengetahuannya iu dalam melaksanakan tugasnya.</p> 
                    </td>
                    </tr>
                <tr>
                    <td>&emsp;</td>
                    <td width="80%" CLASS="text-left">
                    FRESH GRADUATE
                    <p>    
                         Dapat ditanyakan mengenai konsep –konsep dasar dari ilmu yang ia pelajari serta relevansinya dengan dunia pekerjaan, atau mengenai proses pengerjaan skripsi atau karya tulis (lihat dari sisi teori dan metode), atau dapat ditanyakan juga dengan bekal ilmu yang ia miliki, hal – hal apa saja (terutama yang aplikatif) yang dapat ia sumbangakan bagi perusahaan.Bisa juga ditanyakan mengenai hobby/minat calon yang relevan dengan bidang pekerjaan/posisi yang diinginkan
</p>
                        </td>
                    </tr>
                <tr>
                    <td>&emsp;</td>
                    <td width="80%" CLASS="text-left">
                    OBSERVASI 
                    <p>
                    Selama proses menjawab, observasi bagaiamana logika jawaban, cara menganalisa masalah, atau kreativitas/ide – ide baru dalam menjalankan tugasnya. Hal ini bisa menjadi petunjuk dan point tersendiri untuk peserta
                  <table border="2px" style="margin:auto;">
                    <tr>
                    <th colspan="4" width="800px" style="text-align: center;">NILAI</th>

                    </tr>
                    <tr>
                    <th>SANGAT BAIK</th>
                    <th>BAIK</th>
                    <th>KURANG</th>
                    <th>SANGAT KURANG</th>

                    </tr>
                    <tr>
                    <?php if ($interview['nilai_pertama'] == 1){?>
                    <td><b>X</b></td>
                <td></td>                 
                <td></td>

                    <td></td>
                    </tr>

                  <?php }elseif($interview['nilai_pertama'] == 2){ ?>
                  </td>
                  <td><b></b></td>
                <td><b>X</b></td>                 
                <td></td>

                    <td></td>
                  <?php }elseif($interview['nilai_pertama'] == 3){?>
                    
                    <td></td>
                    <td></td>                
                    <td><b>X</b></td>
                    
                    <td></td>
                </tr>
                
            </tr>
            
            <?php }else{?>
                <td></td>
                <td></td>                 
                <td></td>
                
                <td><b>X</b></td>
            </tr>
            <?php }?>
        </tr>
        
    </table>
</p>
    <tr>
        <td>2</td>
        <td width="80%" CLASS="text-left">
            
            <b>
                SISTEMATIKA KERJA 
            </b>
            <br>
            FRESH GRADUATE
                    <p>
                    Tanyakan bagaimana ia membuat perencanaan tugas bisa dalam pembuatan skripsi, PKL atau pengalaman organisasi 
                    </p>
                </td>
                    </tr>
                <tr>
                    <td>&emsp;</td>
                    <td width="80%" CLASS="text-left">
                    PENGALAMAN 
                 <p>   Bila anda dihadapkan pada berbagai jenis pekerjaan misalnya ........,......,.....,.....( sesuai dengan problematika yang sering dihadapi dalam pekerjaan tersebut ), apa yang mendasari anda untuk membuat urutan prioritas ? Mengapa demikian ? ( problem pembedaan urgen dan important )
                  
                 <table style=" margin:auto; " border="2px">
                    <tr>
                    <th colspan="4" width="800px" style="text-align: center;">NILAI</th>

                    </tr>
                    <tr>
                    <th>SANGAT BAIK</th>
                    <th>BAIK</th>
                    <th>KURANG</th>
                    <th>SANGAT KURANG</th>

                    </tr>
                    <tr>
                    <?php if ($interview['nilai_kedua'] == 1){?>
                    <td><b>X</b></td>
                <td></td>                 
                <td></td>

                    <td></td>
                    </tr>

                  </table>                             
                  <?php }elseif($interview['nilai_kedua'] == 2){ ?>
                  </td>
                  <td><b></b></td>
                <td><b>X</b></td>                 
                <td></td>

                    <td></td>
                  <?php }elseif($interview['nilai_kedua'] == 3){?>
                    
                    <td></td>
                    <td></td>                
                    <td><b>X</b></td>
                    
                    <td></td>
                </tr>
                
            </tr>
            
            <?php }else{?>
                <td></td>
                <td></td>                 
                <td></td>
                
                <td><b>X</b></td>
            </tr>
            <?php }?>
        </tr>
        
    </table>

                </p>

                            
     <br>
     <br>
    <h6><b>URAIAN KEMAMPUAN CALON</b></h6>
<br>
<div class="row">
                      <div class="col">
                            <div class="form-group">
                            <label for="exampleFormControlTextarea1">Kelebihan</label>
                            <textarea class="form-control" value="kelebihan" placeholder="<?= $interview['kelebihan'];?>" disabled name="kelebihan" id="exampleFormControlTextarea1" rows="3"></textarea>
                            </div>
                      </div>
                      <div class="col">
                      <div class="form-group">
                      <label for="exampleFormControlTextarea1">Kekurangan</label>
                      <textarea class="form-control" placeholder="<?= $interview['kekurangan'];?>" disabled name="kekurangan" id="exampleFormControlTextarea1" rows="3"></textarea>
                      </div>
                    </div>           
                      </div>
                      <div class="row">
                          <div class="col">
                          <div class="form-group">
                                <label for="exampleFormControlTextarea1" class="text-center">Catatan khusus</label>
                                <textarea class="form-control" placeholder="<?= $interview['catatan_khusus'];?>" value="catatan_khusus" disabled name="catatan_khusus" id="exampleFormControlTextarea1" rows="3"></textarea>
                                </div>
                          </div>
                      </div>

                      <br>
                        <br>
                            <table class="text-center" style=" margin:auto; width:600px;" border="3px">
                     
                        <?php if($interview['kesimpulan']== 1){?>
                            <!-- <div class="row">
                                <div class="col">
                                    <label for="">
                                        DISARANKAN
                                    </label>
                                        <input type="text" value="X" disabled>
                                </div>
                                <div class="col">
                                    <label for="">
                                        DIPERTIMBANGKAN
                                    </label>
                                        <input type="text" value="" disabled>
                                </div>
                                <div class="col">
                                    <label for="">
                                        TIDAK DISARANKAN
                                    </label>
                                        <input type="text" value="" disabled>
                                </div>

                            </div> -->
                           

                                <tr>
                                    <th>DISARANKAN</th>
                                    <th>DIPERTIMBANGKAN</th>
                                    <th>TIDAK DI PERTIMBANGKAN</th>
                                </tr>
                                <tr>
                                    <td>X</td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            
                            
                            

                            <?php }elseif($interview["kesimpulan"]== 2){?>
                                <tr>
                                    <th>DISARANKAN</th>
                                    <th>DIPERTIMBANGKAN</th>
                                    <th>TIDAK DI PERTIMBANGKAN</th>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>X</td>
                                    <td></td>
                                </tr>
                            
                           
                    
                    <?php }else{?>
                     
                                <tr>
                                    <th>DISARANKAN</th>
                                    <th>DIPERTIMBANGKAN</th>
                                    <th>TIDAK DI PERTIMBANGKAN</th>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td>X</td>
                                </tr>
                             

                    <?php }?>
                 
                            </table>
                    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                    &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
        &emsp;

                      <br>
                      <br>
                      <div class="row mt-5">
                        <div class="col">
                       1.( <?= $interview['pewawancara_satu'];?> )
                        </div>
                        <div class="col">  
                       2.(  <?= $interview['pewawancara_dua'];?>)   
                    </div>
                    <div class="col">
                     3.( <?= $interview['pewawancara_tiga'];?>)
                    </div>
                      </div>

                      <br>
                      <br>
                      <br>



</body>
</html>