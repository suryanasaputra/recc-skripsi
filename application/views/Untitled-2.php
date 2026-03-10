<?php if($u->posisi_user >= 194 AND $u->posisi_user <= 205  ){?>

<?php if($u->status_lamaran == 0 ){?>

<!-- interview  -->

  <td>

      <form action="<?= base_url();?>c_kandidat/set_interview" method="post">
    
                <input type="hidden" name="di_id" value="<?php echo $u->di_id; ?>">
                <input type="hidden" name="posisi" value="<?php echo $jabatan; ?>">
                <input type="hidden" name="di_no_ktp" value="<?php echo $u->di_no_ktp; ?>">
                <input type="hidden" name="departement" value="<?php echo $u->departement; ?>">

                <button type="submit"  class="btn btn-success" >
                Interview aaa
                </button>
    
      </form>
  </td>
      <?php if($u->tanggal_interview == null ){?>
          <td>
          <button type="button" disabled class="btn btn-secondary kirimInterview"  data-toggle="modal" data-target="#tiga<?= $u->di_id;?>">
            Kirim lima
            </button>
          </td>
      <?php }else{?>
            <td>
          <button type="button" class="btn btn-secondary kirimInterview"  data-toggle="modal" data-target="#tiga<?= $u->di_id;?>">
            Kirim 
            </button>
            </td>

       <?php }?>

<?php }else{?>

<!-- psikotest -->

  <td>
    <a class="btn btn-success" href="<?php echo base_url('c_kandidat/tambahdaftarlogin/') . $u->di_no_ktp; ?>">
    Daftar
  </a>
</td>

<?php if ($u->status_daftar == 1 ) {?>
  <td>
  <button type="button" class="btn btn-primary kirimDaftar" no_ktp="<?= $u->di_no_ktp?>" data-toggle="modal" data-target="#satu<?= $u->di_id;?>">
  Kirim 
</button>
  </td>

<?php }else{?>
  <td>
  <button type="button" disabled class="btn btn-secondary kirimInterview" id_interview="<?= $u->id_interview ?>" data-toggle="modal" data-target="#tiga<?= $u->di_id;?>">
      Kirim 
  </button>
  </td>
 <?php }?>


<?php }?>

<?php }?>
