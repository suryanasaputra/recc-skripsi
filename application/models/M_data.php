<?php

class m_data extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        // $this->db2 = $this->load->database("db2", true);
    }


    function history()
    {
        return $this->db->query("SELECT * FROM history ");
    }

    function update_jadwal($id)
    {

        return $this->db->query("SELECT * FROM jadwal_interview  where id_interview = $id ")->row();
    }


    function datakandidatday()
    {
        $query = $this->db->query("SELECT
                                    a.`id`,
                                    a.`nama`,
                                    a.`email`,
                                    a.`active`,
                                    a.`password`,
                                    a.`token`,
                                    a.`tanggal`,
                                    b.*,
                                    c.`id`,
                                    c.`id_user`,
                                    c.`namaLengkap`,
                                    c.`tempatLahir`,
                                    c.`tanggalLahir`,
                                    c.`pendidikanPekerjaan`,
                                    c.`statusdata`,
                                    c.`createdAt`,
                                    d.`id`,
                                    d.`id_user`,
                                    d.`tingkat`,
                                    d.`nama_sekolah`,
                                    d.`tempat_kota`,
                                    d.`jurusan`,
                                    d.`mulai`,
                                    d.`selesai`,
                                    d.`created_at`,
                                    lamaran.*,
                                    lamaran.id AS 'id_lam',
                                    jab.*
                                    FROM `lamaran` AS lamaran 
                                    LEFT JOIN `recc`.`user_pelamar` AS a  ON a.`id` = lamaran.`id_user`
                                    LEFT JOIN `datadiri` AS b ON a.`id` = b.`id_user`
                                    LEFT JOIN `datadetail` AS c ON a.`id` = b.`id_user` 
                                    LEFT JOIN `pendidikan_formal` AS d ON a.`id` = d.`id_user`
                                    LEFT JOIN `jabatan` AS jab ON jab.`idJabatan` = lamaran.`posisi`
                                    GROUP BY a.id
                                -- WHERE DATE(d.tanggal_pelamar) BETWEEN '2025-03-04' AND '2025-03-07' and (d.status = '2' OR d.`status`= '3')   GROUP BY a.id_user
                                ");
        return $query;
    }






    function datakandidatFilter($start, $end)
    {
        $query = $this->db->query(" SELECT 
                                     a.*
                                    , b.dp_no_ijazah_sma
                                    , b.dp_foto_ijazah_sma
                                    , b.dp_no_ijazah_st
                                    , b.dp_foto_ijazah_st
                                    , b.dp_no_ijazah_s1
                                    , b.dp_foto_ijazah_s1
                                    , b.dp_no_ijazah_s2
                                    , b.dp_foto_ijazah_s2
                                    , b.dp_no_ijazah_s3
                                    , b.dp_foto_ijazah_s3
                                    , d.posisi AS `posisi_user`
                                    , d.nilai_cv
                                    , d.nilai_validasi 
                                    , d.grade_cv
                                    , d.grade_valid
                                    , d.status AS `status_user`
                                    , d.tanggal_pelamar
                                    , d.id_user AS `user_id`
                                    ,d.keterangan
                                    ,d.id AS `id_lam`
                                    ,c.status_daftar
                                    ,e.status AS status_jadwal
                                    ,e.tanggal_interview
                                    ,e.no_ktp
                                    ,f.status AS `status_akhir`
                                    ,d.status_lamaran 

                                FROM `lamaran` d 
                                LEFT JOIN data_induk a ON d.id_user = a.id_user
                                LEFT JOIN `data_pendidikan` b ON d.id_user = b.id_user
                                LEFT JOIN jadwal_interview e ON d.`id` = e.id_lamaran
                                LEFT JOIN hasil_interview f ON a.di_no_ktp = f.no_ktp
                                LEFT JOIN user_kuis c ON d.id = c.id_lamaran
                               WHERE (d.status = '2' OR d.`status`= '3') and DATE(d.tanggal_pelamar)  BETWEEN '$start' AND '$end' GROUP BY a.id_user
                               ORDER BY no_urut ASC 
                               
                               ");
        return $query;
    }







    public function exspired($tgl, $week)
    {



        return   $this->db->query("SELECT a.di_foto_pas
                                                , b.posisi
                                                ,b.id_interview
                                                , b.no_ktp
                                                , b.status
                                                , b.nama_lengkap
                                                , b.jam_interview
                                                , b.lokasi_interview
                                                -- b.tanggal_interview
                                                , b.nama_pewawancara_1
                                                , b.nama_pewawancara_2
                                                , b.nama_pewawancara_
                                                ,b.tanggal_interview
                                            FROM data_induk a 
                                            INNER JOIN jadwal_interview b ON a.di_no_ktp = b.no_ktp
                                            WHERE b.tanggal_interview BETWEEN '$tgl' AND '$week'
                                            GROUP BY b.no_ktp
                                            ORDER BY b.tanggal_interview ASC")->result();
    }

    function pkwt($id_lamaran)
    {

        return $this->db->query(" SELECT 
                                a.*
                                ,b.*
                                ,c.posisi AS  `posisi_user`
                                FROM hasil_interview a
                                LEFT JOIN data_induk b ON a.no_ktp = b.di_no_ktp 
                                LEFT JOIN lamaran c ON a.id_lamaran = c.id 
                                WHERE a.id_lamaran = $id_lamaran 


        ")->row();
    }


    function databerita()
    {
        return $this->db->get('berita');
    }

    public function get_product_keyword($posisi, $start, $end)
    {

        return   $this->db->query("SELECT 
                                     a.*
                                    , b.dp_no_ijazah_sma
                                    , b.dp_foto_ijazah_sma
                                    , b.dp_no_ijazah_st
                                    , b.dp_foto_ijazah_st
                                    , b.dp_no_ijazah_s1
                                    , b.dp_foto_ijazah_s1
                                    , b.dp_no_ijazah_s2
                                    , b.dp_foto_ijazah_s2
                                    , b.dp_no_ijazah_s3
                                    , b.dp_foto_ijazah_s3
                                    , d.posisi AS `posisi_user`
                                    , d.nilai_cv
                                    , d.nilai_validasi
                                    , d.status AS `status_user`
                                    , d.tanggal_pelamar
                                    , d.id_user
                                    ,d.keterangan
                                    ,d.id AS `id_lamaran`
                                    ,c.*
                                    ,e.*
                                    ,f.status as `status_akhir`

                                FROM `lamaran` d 
                                LEFT JOIN `data_pendidikan` b ON d.id_user = b.id_user
                                LEFT JOIN data_induk a ON d.id_user = a.id_user
                                LEFT JOIN jadwal_interview e ON a.di_no_ktp = e.no_ktp
                                LEFT JOIN hasil_interview f ON a.di_no_ktp = f.no_ktp
                                LEFT JOIN user_kuis c ON a.di_no_ktp = c.noktp

                                 WHERE d.posisi = $posisi AND d.STATUS = '3' AND '2' AND d.tanggal_pelamar BETWEEN '$start' AND '$end'
                                 GROUP BY a.id_user
                                  ")->result();
    }

    public function get_hasil_keyword($keyword, $nama, $posisi)
    {

        $query = $this->db->query("SELECT tbl_user.id , tbl_user.tanggal_user , tbl_user.posisi , tbl_user.usernama , tbl_user.noktp , tbl_user.tanggal_test , tbl_user.di_id , tbl_user.di_foto_pas , tbl_user.di_status_rekomendasi , (SELECT COUNT(jawaban_disc_m) FROM score_disc WHERE jawaban_disc_m ='D' AND id = tbl_user.id) AS MOST_D , (SELECT COUNT(jawaban_disc_l) FROM score_disc WHERE jawaban_disc_l ='D' AND id = tbl_user.id) AS LEAST_D , (SELECT COUNT(jawaban_disc_m) FROM score_disc WHERE jawaban_disc_m ='I' AND id = tbl_user.id) AS MOST_I , (SELECT COUNT(jawaban_disc_l) FROM score_disc WHERE jawaban_disc_l ='I' AND id = tbl_user.id) AS LEAST_I , (SELECT COUNT(jawaban_disc_m) FROM score_disc WHERE jawaban_disc_m ='S' AND id = tbl_user.id) AS MOST_S , (SELECT COUNT(jawaban_disc_l) FROM score_disc WHERE jawaban_disc_l ='S' AND id = tbl_user.id) AS LEAST_S , (SELECT COUNT(jawaban_disc_m) FROM score_disc WHERE jawaban_disc_m ='C' AND id = tbl_user.id) AS MOST_C , (SELECT COUNT(jawaban_disc_l) FROM score_disc WHERE jawaban_disc_l ='C' AND id = tbl_user.id) AS LEAST_C , (SELECT COUNT(jawaban_disc_m) FROM score_disc WHERE jawaban_disc_m ='0' AND id = tbl_user.id) AS MOST_0 , (SELECT COUNT(jawaban_disc_l) FROM score_disc WHERE jawaban_disc_l ='0' AND id = tbl_user.id) AS LEAST_0 , (SELECT CONCAT(score_mbti.AB,score_mbti.CD,score_mbti.EF,score_mbti.GH) AS jawaban FROM (SELECT a.id, a.tanggal_test, b.usernama, b.posisi, b.noktp, COUNT(IF(a.jawaban = 'A',1,NULL)) AS A,COUNT(IF(a.jawaban = 'B',1,NULL)) AS B, IF(COUNT(IF(a.jawaban = 'A',1,NULL)) > COUNT(IF(a.jawaban = 'B',1,NULL)),'E','I') AS AB, COUNT(IF(a.jawaban = 'C',1,NULL)) AS C,COUNT(IF(a.jawaban = 'D',1,NULL)) AS D, IF(COUNT(IF(a.jawaban = 'C',1,NULL)) > COUNT(IF(a.jawaban = 'D',1,NULL)),'S','N') AS CD, COUNT(IF(a.jawaban = 'E',1,NULL)) AS E,COUNT(IF(a.jawaban = 'F',1,NULL)) AS F, IF(COUNT(IF(a.jawaban = 'E',1,NULL)) > COUNT(IF(a.jawaban = 'F',1,NULL)),'T','F') AS EF, COUNT(IF(a.jawaban = 'G',1,NULL)) AS G,COUNT(IF(a.jawaban = 'H',1,NULL)) AS H, IF(COUNT(IF(a.jawaban = 'G',1,NULL)) > COUNT(IF(a.jawaban = 'H',1,NULL)),'J','P') AS GH FROM score_mbti a INNER JOIN user_kuis b ON a.id = b.id GROUP BY a.id) score_mbti INNER JOIN kelebihan_kekurangan_mbti ON kelebihan_kekurangan_mbti.jenis = CONCAT(score_mbti.AB,score_mbti.CD,score_mbti.EF,score_mbti.GH) WHERE score_mbti.id = tbl_user.id) AS jawaban_mbti , (SELECT kelebihan_kekurangan_mbti.kelebihan FROM (SELECT a.id, a.tanggal_test, b.usernama, b.posisi, b.noktp, COUNT(IF(a.jawaban = 'A',1,NULL)) AS A,COUNT(IF(a.jawaban = 'B',1,NULL)) AS B, IF(COUNT(IF(a.jawaban = 'A',1,NULL)) > COUNT(IF(a.jawaban = 'B',1,NULL)),'E','I') AS AB, COUNT(IF(a.jawaban = 'C',1,NULL)) AS C,COUNT(IF(a.jawaban = 'D',1,NULL)) AS D, IF(COUNT(IF(a.jawaban = 'C',1,NULL)) > COUNT(IF(a.jawaban = 'D',1,NULL)),'S','N') AS CD, COUNT(IF(a.jawaban = 'E',1,NULL)) AS E,COUNT(IF(a.jawaban = 'F',1,NULL)) AS F, IF(COUNT(IF(a.jawaban = 'E',1,NULL)) > COUNT(IF(a.jawaban = 'F',1,NULL)),'T','F') AS EF, COUNT(IF(a.jawaban = 'G',1,NULL)) AS G,COUNT(IF(a.jawaban = 'H',1,NULL)) AS H, IF(COUNT(IF(a.jawaban = 'G',1,NULL)) > COUNT(IF(a.jawaban = 'H',1,NULL)),'J','P') AS GH FROM score_mbti a INNER JOIN user_kuis b ON a.id = b.id GROUP BY a.id) score_mbti INNER JOIN kelebihan_kekurangan_mbti ON kelebihan_kekurangan_mbti.jenis = CONCAT(score_mbti.AB,score_mbti.CD,score_mbti.EF,score_mbti.GH) WHERE score_mbti.id = tbl_user.id) AS jawaban_mbti_kelebihan ,(SELECT kelebihan_kekurangan_mbti.kekurangan FROM (SELECT a.id, a.tanggal_test, b.usernama, b.posisi, b.noktp, COUNT(IF(a.jawaban = 'A',1,NULL)) AS A,COUNT(IF(a.jawaban = 'B',1,NULL)) AS B, IF(COUNT(IF(a.jawaban = 'A',1,NULL)) > COUNT(IF(a.jawaban = 'B',1,NULL)),'E','I') AS AB, COUNT(IF(a.jawaban = 'C',1,NULL)) AS C,COUNT(IF(a.jawaban = 'D',1,NULL)) AS D, IF(COUNT(IF(a.jawaban = 'C',1,NULL)) > COUNT(IF(a.jawaban = 'D',1,NULL)),'S','N') AS CD, COUNT(IF(a.jawaban = 'E',1,NULL)) AS E,COUNT(IF(a.jawaban = 'F',1,NULL)) AS F, IF(COUNT(IF(a.jawaban = 'E',1,NULL)) > COUNT(IF(a.jawaban = 'F',1,NULL)),'T','F') AS EF, COUNT(IF(a.jawaban = 'G',1,NULL)) AS G,COUNT(IF(a.jawaban = 'H',1,NULL)) AS H, IF(COUNT(IF(a.jawaban = 'G',1,NULL)) > COUNT(IF(a.jawaban = 'H',1,NULL)),'J','P') AS GH FROM score_mbti a INNER JOIN user_kuis b ON a.id = b.id GROUP BY a.id) score_mbti INNER JOIN kelebihan_kekurangan_mbti ON kelebihan_kekurangan_mbti.jenis = CONCAT(score_mbti.AB,score_mbti.CD,score_mbti.EF,score_mbti.GH) WHERE score_mbti.id = tbl_user.id) AS jawaban_mbti_kekurangan , (SELECT COUNT(IF(ASCII(a.jawaban) = ASCII (b.jawaban),1,NULL)) FROM score_ketelitian_1 AS a LEFT JOIN soal_ketelitian_1 AS b ON a.id_soal = b.id AND SUBSTR(b.jawaban,1,1) = 'B' WHERE a.id = tbl_user.id)AS HASIL_B , (SELECT COUNT(IF(ASCII(a.jawaban) = ASCII (b.jawaban),1,NULL)) FROM score_ketelitian_1 AS a LEFT JOIN soal_ketelitian_1 AS b ON a.id_soal = b.id AND SUBSTR(b.jawaban,1,1) = 'S' WHERE a.id = tbl_user.id)AS HASIL_S , (SELECT COUNT(IF(ASCII(a.jawaban) = ASCII (b.jawaban),1,NULL)) FROM score_ketelitian_1 AS a LEFT JOIN soal_ketelitian_1 AS b ON a.id_soal = b.id WHERE a.id = tbl_user.id) AS TOTAL_KETELITIAN_1 , (SELECT COUNT(IF(a.jawaban_1 = b.jawaban_1,1,NULL)) FROM score_ketelitian_2 AS a LEFT JOIN soal_ketelitian_2 AS b ON a.id_soal = b.id WHERE a.id = tbl_user.id) AS HASIL_JAWABAN_1 , (SELECT COUNT(IF(a.jawaban_2 = b.jawaban_2,1,NULL)) FROM score_ketelitian_2 AS a LEFT JOIN soal_ketelitian_2 AS b ON a.id_soal = b.id WHERE a.id = tbl_user.id) AS HASIL_JAWABAN_2 , (SELECT COUNT(IF(a.jawaban_1 = b.jawaban_1,1,NULL)) + COUNT(IF(a.jawaban_2 = b.jawaban_2,1,NULL)) FROM score_ketelitian_2 AS a LEFT JOIN soal_ketelitian_2 AS b ON a.id_soal = b.id AND a.id = '40') AS TOTAL_KETELITIAN_2 , (SELECT id_user FROM score_excel WHERE id_user = tbl_user.id) AS jawaban_excel FROM (SELECT a.id , a.tanggal_user , a.posisi , a.usernama , a.noktp , b.tanggal_test , c.di_id , c.di_foto_pas , c.di_status_rekomendasi FROM user_kuis a LEFT JOIN score_disc b ON a.id = b.id LEFT JOIN data_induk c ON a.noktp = c.di_no_ktp WHERE a.password != 'admin' GROUP BY a.id)
 tbl_user WHERE noktp LIKE '%$keyword' or di_nama_lengkap LIKE '%$nama' or posisi LIKE '%$posisi' ")->result();
        return $query;
    }
    function datasejarahperusahaan()
    {
        return $this->db->get('sejarahperusahaan');
    }

    function datavisimisi()
    {
        return $this->db->get('visimisi');
    }

    function datakegiatan()
    {
        return $this->db->get('kegiatan');
    }

    function datadepo()
    {
        return $this->db->get('depo');
    }

    function dataproduk()
    {
        return $this->db->get('produk');
    }

    function datadetailproduk()
    {
        return $this->db->get('detailproduk');
    }

    function datadetailgambarproduk()
    {
        return $this->db->get('detailgambarproduk');
    }

    function datakarir()
    {
        return $this->db->get('karir');
    }

    function dataregister()
    {
        return $this->db->get('register');
    }

    function dataloginpsikotes()
    {
        $query = $this->db->query(" SELECT   b.*
                                    ,c.id AS id_jawaban
                                    FROM user_kuis b
                                    LEFT JOIN score_disc c ON b.id=c.id
                                    WHERE DATE(b.`tanggal_user`) BETWEEN '2025-07-20' AND '2025-11-26' 
                                    GROUP BY b.`id` ");

        return $query;
    }
    function dataloginpsikotesfilter($start, $end)
    {
        $query = $this->db->query("SELECT 
                                 
                                 b.*
                                
                                 ,c.id AS id_jawaban
                                 FROM user_kuis b
                                 LEFT JOIN score_disc c ON b.id=c.id
                                 where a.tanggal_daftar Between '$start' and '$end'
                                 GROUP BY b.`id` ");

        return $query;
    }

    function datadaftarlogin()
    {
        $query = $this->db->query("SELECT a.di_id
                                 , a.di_foto_pas
                                 , a.di_tanggal
                                 , a.di_posisi
                                 , a.di_nama_lengkap
                                 , a.di_posisi
                                 , a.di_no_ktp
                                 , a.di_status_rekomendasi
                                 , a.di_status_psikotes
                                 , b.status_daftar
                                 ,c.id
                                 FROM data_induk a

                                 LEFT JOIN user_kuis b ON a.di_no_ktp = b.noktp
                                 left join score_disc c on b.id=c.id
                                 WHERE a.di_status_rekomendasi = '1' && a.di_status_psikotes = '1'
                                 ORDER BY di_nama_lengkap ASC");

        return $query;
    }

    function datakandidat()
    {
        $query = $this->db->query("SELECT 
                                     a.*
                                    , b.dp_no_ijazah_sma
                                    , b.dp_foto_ijazah_sma
                                    , b.dp_no_ijazah_st
                                    , b.dp_foto_ijazah_st
                                    , b.dp_no_ijazah_s1
                                    , b.dp_foto_ijazah_s1
                                    , b.dp_no_ijazah_s2
                                    , b.dp_foto_ijazah_s2
                                    , b.dp_no_ijazah_s3
                                    , b.dp_foto_ijazah_s3
                                    , d.posisi AS `posisi_user`
                                    , d.nilai_cv
                                    , d.nilai_validasi 
                                    , d.grade_cv
                                    , d.grade_valid
                                    , d.status AS `status_user`
                                    , d.tanggal_pelamar
                                    , d.id_user as `user_id`
                                    ,d.keterangan
                                    ,d.id AS `id_lamaran`
                                    ,c.*
                                    ,e.*
                                    ,f.status as `status_akhir`
                                    ,d.status_lamaran 

                                FROM `lamaran` d 
                                LEFT JOIN data_induk a ON d.id_user = a.id_user
                                 LEFT JOIN data_pendidikan b ON b.id_user = d.id_user

                                LEFT JOIN jadwal_interview e ON a.di_no_ktp = e.no_ktp
                                LEFT JOIN hasil_interview f ON a.di_no_ktp = f.no_ktp
                                LEFT JOIN user_kuis c ON a.di_no_ktp = c.noktp
                                WHERE d.status = '2' OR d.`status`= '3' GROUP BY a.id_user
                                ORDER BY no_urut ASC 
                                
                                ");
        return $query;
    }


    function log()
    {

        $this->db->query("SELECT
                                     d.posisi AS `posisi_user`
                                    , d.nilai_cv
                                    , d.nilai_validasi 
                                    , d.grade_cv
                                    , d.grade_valid
                                    , d.status AS `status_user`
                                    , d.tanggal_pelamar
                                    , d.id_user AS `user_id`
                                    ,d.keterangan
                                    ,d.id AS `id_lamaran`
                                    ,e.status
				                    ,a.di_no_ktp

                                FROM `lamaran` d 
				                LEFT JOIN data_induk a ON a.id_user = d.`id_user`
                                LEFT JOIN jadwal_interview e ON a.di_no_ktp = e.no_ktp
                                WHERE d.status = '2' OR d.`status`= '3' GROUP BY a.id_user
                                ORDER BY no_urut ASC 
                                     
                        ")->result();
    }






    function lamaranDitolak()
    {
        $query = $this->db->query("SELECT a.di_id
                                    ,a.status_send_email
                                    , a.di_nilai_cv_calon_karyawan
                                    , a.di_tanggal
                                    , a.di_nilai_validitas_calon_karyawan
                                    , a.no_urut
                                    , a.di_foto_pas
                                    , a.di_posisi
                                    , a.di_nama_lengkap
                                    , a.di_no_ktp
                                    , a.di_foto_ktp
                                    , a.di_no_kk
                                    , a.di_foto_kk
                                    , a.di_no_npwp
                                    , a.di_foto_npwp
                                    , a.di_no_bpjstk
                                    , a.di_foto_bpjstk
                                    , a.di_no_bpjskes
                                    , a.di_foto_bpjskes
                                    , a.di_status_calon_karyawan
                                    , a.di_keterangan_tolak
                                    , a.di_status_rekomendasi
                                    , a.di_tanggal
                                    , b.dp_no_ijazah_sma
                                    , b.dp_foto_ijazah_sma
                                    , b.dp_no_ijazah_st
                                    , b.dp_foto_ijazah_st
                                    , b.dp_no_ijazah_s1
                                    , b.dp_foto_ijazah_s1
                                    , b.dp_no_ijazah_s2
                                    , b.dp_foto_ijazah_s2
                                    , b.dp_no_ijazah_s3
                                    , b.dp_foto_ijazah_s3
                                    , d.posisi
                                    , d.status
                                    , d.tanggal_pelamar
                                    , d.id_user as `user_id`
                                    ,d. keterangan
                                    ,d.id as `id_lamaran`
                                FROM `lamaran` d 
                                LEFT JOIN `data_pendidikan` b ON d.id_user = b.id_user
                                -- LEFT JOIN user_kuis c ON a.di_no_ktp = c.noktp
                                LEFT JOIN data_induk a ON d.id_user = a.id_user
                                WHERE d.status = '1' ");
        return $query;
    }

    function datacaripekerjaan()
    {
        return $this->db->query("SELECT
  *
FROM `recc`.`jobsconfig` AS a 
LEFT JOIN `jabatan` AS b ON a.`jabatan` = b.`idJabatan`
")->result();
    }

    function get_id($id)
    {
        return $this->db->query(" SELECT a.*,
                                        b.*,
                                        c.dd_email
                                        FROM lamaran b
                                        LEFT JOIN data_induk a ON a.`id_user`=b.`id_user`
                                        LEFT JOIN data_detail c ON a.`id_user`=c.`id_user`
                                        WHERE b.`id` ='$id' ")->row();
    }
    function get_noktp($noktp)
    {
        return $this->db->get_where("user_kuis", ["noktp" => $noktp])->row();
    }

    function cek($where, $table)
    {
        return $this->db->get_where($table, $where);
    }

    function input_data($data, $table)
    {
        $this->db->insert($table, $data);
    }

    function insert_data($table, $data)
    {
        $this->db->insert($table, $data);
        return true;
    }

    function edit_data($where, $table)
    {
        return $this->db->get_where($table, $where);
    }
    function show_data($id_user)
    {
        // return $this->db->get_where('lamaran',array('id_user' => $id_user));
        return $this->db->query(" SELECT * FROM lamaran where id ='$id_user'  ");
    }

    function show_databyId($id_user)
    {
        // return $this->db->get_where('lamaran',array('id_user' => $id_user));
        return $this->db->query(" SELECT * FROM lamaran where id_user ='$id_user'  ");
    }

    function update_data($where, $data, $table)
    {
        $this->db->where($where);
        $this->db->update($table, $data);
    }

    function update_biodata($table, $data, $where)
    {
        $this->db->where($where);
        $this->db->update($table, $data);
        return true;
    }

    function hapus_data($where, $table)
    {
        $this->db->where($where);
        $this->db->delete($table);
    }

    function hapus_berita()
    {

        $hps = $this->db->query("SELECT * FROM berita");
        return $hps;
    }

    function hapus_sejarahperusahaan()
    {

        $hps = $this->db->query("SELECT * FROM sejarahperusahaan");
        return $hps;
    }

    function hapus_visimisi()
    {

        $hps = $this->db->query("SELECT * FROM visimisi");
        return $hps;
    }

    function hapus_kegiatan()
    {

        $hps = $this->db->query("SELECT * FROM kegiatan");
        return $hps;
    }

    function hapus_depo()
    {

        $hps = $this->db->query("SELECT * FROM depo");
        return $hps;
    }

    function hapus_produk()
    {

        $hps = $this->db->query("SELECT * FROM produk");
        return $hps;
    }

    function hapus_detailproduk()
    {

        $hps = $this->db->query("SELECT * FROM detailproduk");
        return $hps;
    }

    function hapus_detailgambarproduk()
    {

        $hps = $this->db->query("SELECT * FROM detailgambarproduk");
        return $hps;
    }

    function hapus_karir()
    {

        $hps = $this->db->query("SELECT * FROM karir");
        return $hps;
    }

    function hapus_register()
    {

        $hps = $this->db->query("SELECT * FROM register");
        return $hps;
    }

    function get_id_kuis()
    {
        $q = $this->db->query("SELECT SUBSTRING(id, 1) AS kd_max FROM user_kuis WHERE id");
        $kd = "";
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $k) {
                $tmp = ((int) $k->kd_max) + 1;
                $kd = sprintf("%01s", $tmp);
            }
        } else {
            $kd = "1";
        }
        return $kd;
    }

    function upload_gambar($path = null, $name = null, $rename = null, $thumb = false, $wm = false)
    {
        $config['upload_path'] = './upload/' . $path;
        $config['allowed_types'] = 'jpg|png|jpeg';
        $config['max_size'] = '5000';
        if ($rename != null) {
            $config['file_name'] = $rename;
        }
        $this->load->library('upload', $config);

        $this->upload->initialize($config);
        if (!$this->upload->do_upload($name)) {
            return false;
        } else {
            return true;
        }
    }

    function get_ba_id()
    {
        $q = $this->db->query("SELECT SUBSTRING(ba_id, 1) AS kd_max FROM berita WHERE ba_id");
        $kd = "";
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $k) {
                $tmp = ((int) $k->kd_max) + 1;
                $kd = sprintf("%01s", $tmp);
            }
        } else {
            $kd = "1";
        }
        return $kd;
    }

    function update_gambar_ba_id($id)
    {
        $q = $this->db->query("SELECT SUBSTRING(ba_gambar, -5, 1) AS kd_max FROM berita WHERE ba_id = '$id'");
        $kd = "";
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $k) {
                $tmp = ((int) $k->kd_max) + 1;
                $kd = sprintf("%01s", $tmp);
            }
        } else {
            $kd = "1";
        }
        return $kd;
    }

    function get_sp_id()
    {
        $q = $this->db->query("SELECT SUBSTRING(sp_id, 1) AS kd_max FROM sejarahperusahaan WHERE sp_id");
        $kd = "";
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $k) {
                $tmp = ((int) $k->kd_max) + 1;
                $kd = sprintf("%01s", $tmp);
            }
        } else {
            $kd = "1";
        }
        return $kd;
    }

    function update_gambar_sp_id($id)
    {
        $q = $this->db->query("SELECT SUBSTRING(sp_gambar, -5, 1) AS kd_max FROM sejarahperusahaan WHERE sp_id = '$id'");
        $kd = "";
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $k) {
                $tmp = ((int) $k->kd_max) + 1;
                $kd = sprintf("%01s", $tmp);
            }
        } else {
            $kd = "1";
        }
        return $kd;
    }

    function get_kn_id()
    {
        $q = $this->db->query("SELECT SUBSTRING(kn_id, 1) AS kd_max FROM kegiatan WHERE kn_id");
        $kd = "";
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $k) {
                $tmp = ((int) $k->kd_max) + 1;
                $kd = sprintf("%01s", $tmp);
            }
        } else {
            $kd = "1";
        }
        return $kd;
    }

    function update_gambar_kn_id($id)
    {
        $q = $this->db->query("SELECT SUBSTRING(kn_gambar, -5, 1) AS kd_max FROM kegiatan WHERE kn_id = '$id'");
        $kd = "";
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $k) {
                $tmp = ((int) $k->kd_max) + 1;
                $kd = sprintf("%01s", $tmp);
            }
        } else {
            $kd = "1";
        }
        return $kd;
    }

    function get_dp_id()
    {
        $q = $this->db->query("SELECT SUBSTRING(dp_id, 1) AS kd_max FROM depo WHERE dp_id");
        $kd = "";
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $k) {
                $tmp = ((int) $k->kd_max) + 1;
                $kd = sprintf("%01s", $tmp);
            }
        } else {
            $kd = "1";
        }
        return $kd;
    }

    function update_gambar_dp_id($id)
    {
        $q = $this->db->query("SELECT SUBSTRING(dp_gambar, -5, 1) AS kd_max FROM depo WHERE dp_id = '$id'");
        $kd = "";
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $k) {
                $tmp = ((int) $k->kd_max) + 1;
                $kd = sprintf("%01s", $tmp);
            }
        } else {
            $kd = "1";
        }
        return $kd;
    }

    function get_pd_id()
    {
        $q = $this->db->query("SELECT SUBSTRING(pd_id, 1) AS kd_max FROM produk WHERE pd_id");
        $kd = "";
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $k) {
                $tmp = ((int) $k->kd_max) + 1;
                $kd = sprintf("%01s", $tmp);
            }
        } else {
            $kd = "1";
        }
        return $kd;
    }

    function update_gambar_pd_id($id)
    {
        $q = $this->db->query("SELECT SUBSTRING(pd_gambar, -5, 1) AS kd_max FROM berita WHERE pd_id = '$id'");
        $kd = "";
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $k) {
                $tmp = ((int) $k->kd_max) + 1;
                $kd = sprintf("%01s", $tmp);
            }
        } else {
            $kd = "1";
        }
        return $kd;
    }

    function get_pd_gambar_id()
    {
        $q = $this->db->query("SELECT SUBSTRING(dt_pd_gambar_id, 1) AS kd_max FROM detailgambarproduk WHERE dt_pd_gambar_id");
        $kd = "";
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $k) {
                $tmp = ((int) $k->kd_max) + 1;
                $kd = sprintf("%01s", $tmp);
            }
        } else {
            $kd = "1";
        }
        return $kd;
    }

    function update_dt_pd_gambar_id($id)
    {
        $q = $this->db->query("SELECT SUBSTRING(dt_pd_gambar, -5, 1) AS kd_max FROM detailgambarproduk WHERE dt_pd_gambar_id = '$id'");
        $kd = "";
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $k) {
                $tmp = ((int) $k->kd_max) + 1;
                $kd = sprintf("%01s", $tmp);
            }
        } else {
            $kd = "1";
        }
        return $kd;
    }

    function get_kr_id()
    {
        $q = $this->db->query("SELECT SUBSTRING(kr_id, 1) AS kd_max FROM karir WHERE kr_id");
        $kd = "";
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $k) {
                $tmp = ((int) $k->kd_max) + 1;
                $kd = sprintf("%01s", $tmp);
            }
        } else {
            $kd = "1";
        }
        return $kd;
    }

    function update_gambar_kr_id($id)
    {
        $q = $this->db->query("SELECT SUBSTRING(kr_gambar, -5, 1) AS kd_max FROM karir WHERE kr_id = '$id'");
        $kd = "";
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $k) {
                $tmp = ((int) $k->kd_max) + 1;
                $kd = sprintf("%01s", $tmp);
            }
        } else {
            $kd = "1";
        }
        return $kd;
    }

    function get_cp_id()
    {
        $q = $this->db->query("SELECT SUBSTRING(cp_id, 1) AS kd_max FROM caripekerjaan WHERE cp_id");
        $kd = "";
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $k) {
                $tmp = ((int) $k->kd_max) + 1;
                $kd = sprintf("%01s", $tmp);
            }
        } else {
            $kd = "1";
        }
        return $kd;
    }

    function update_gambar_cp_id($id)
    {
        $q = $this->db->query("SELECT SUBSTRING(cp_gambar, -5, 1) AS kd_max FROM caripekerjaan WHERE cp_id = '$id'");
        $kd = "";
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $k) {
                $tmp = ((int) $k->kd_max) + 1;
                $kd = sprintf("%01s", $tmp);
            }
        } else {
            $kd = "1";
        }
        return $kd;
    }

    function select_row_data($select, $table, $where = '', $order = '')
    {
        $this->db->select($select);
        if (!empty($where)) {
            $this->db->where($where);
        }
        if (!empty($order)) {
            $this->db->order_by($order[0], $order[1]);
        }
        $get = $this->db->get($table);

        return $get;
    }

    function selectoption()
    {
        $query = $this->db->query("SELECT dt_pd FROM detailproduk ORDER BY dt_pd ASC");
        return $query->result();
    }

    function ascending1()
    {
        $query = $this->db->query("SELECT * FROM `detailproduk` ORDER BY dt_pd ASC");
        return $query->result();
    }

    function ascending2()
    {
        $query = $this->db->query("SELECT * FROM `detailgambarproduk` ORDER BY dt_pd ASC");
        return $query->result();
    }


    public function downloadktp($id)
    {
        $query = $this->db->get_where('data_induk', array('id_user' => $id));
        return $query->row_array();
    }

    public function downloadkk($id)
    {
        $query = $this->db->get_where('data_induk', array('id_user' => $id));
        return $query->row_array();
    }

    public function downloadcv($id)
    {
        $query = $this->db->get_where('datadiri', array('id_user' => $id));
        return $query->row_array();
    }

    public function downloadnpwp($id)
    {
        $query = $this->db->get_where('data_induk', array('id_user' => $id));
        return $query->row_array();
    }

    public function downloadbpjstk($id)
    {
        $query = $this->db->get_where('data_induk', array('id_user' => $id));
        return $query->row_array();
    }

    public function downloadbpjskes($id)
    {
        $query = $this->db->get_where('data_induk', array('id_user' => $id));
        return $query->row_array();
    }

    public function downloadbpjs_suami_istri($id)
    {
        $query = $this->db->get_where('data_induk', array('di_no_bpjs_suami_istri' => $id));
        return $query->row_array();
    }

    public function downloadbpjs_anak_pertama($id)
    {
        $query = $this->db->get_where('data_induk', array('id_user' => $id));
        return $query->row_array();
    }

    public function downloadbpjs_anak_kedua($id)
    {
        $query = $this->db->get_where('data_induk', array('id_user' => $id));
        return $query->row_array();
    }

    public function downloadbpjs_anak_ketiga($id)
    {
        $query = $this->db->get_where('data_induk', array('id_user' => $id));
        return $query->row_array();
    }



    public function downloadsim_c($id)
    {
        $query = $this->db->get_where('data_induk', array('di_id' => $id));
        return $query->row_array();
    }

    public function downloadsim_a($id)
    {
        $query = $this->db->get_where('data_induk', array('di_id' => $id));
        return $query->row_array();
    }

    public function downloadsim_b($id)
    {
        $query = $this->db->get_where('data_induk', array('di_id' => $id));
        return $query->row_array();
    }

    public function downloadsim_b1($id)
    {
        $query = $this->db->get_where('data_induk', array('di_id' => $id));
        return $query->row_array();
    }

    public function downloadsim_b1_umum($id)
    {
        $query = $this->db->get_where('data_induk', array('di_id' => $id));
        return $query->row_array();
    }

    public function downloadijazah_sd($id)
    {
        $query = $this->db->get_where('data_pendidikan', array('
      ' => $id));
        return $query->row_array();
    }

    public function downloadijazah_smp($id)
    {
        $query = $this->db->get_where('data_pendidikan', array('di_no_ktp' => $id));
        return $query->row_array();
    }

    public function downloadijazah_sma($id)
    {
        $query = $this->db->get_where('data_pendidikan', array('dp_id' => $id));
        return $query->row_array();
    }

    public function downloadijazah_diploma($id)
    {
        $query = $this->db->get_where('data_pendidikan', array('dp_id' => $id));
        return $query->row_array();
    }

    public function downloadijazah_strata1($id)
    {
        $query = $this->db->get_where('data_pendidikan', array('dp_id' => $id));
        return $query->row_array();
    }

    public function downloadijazah_strata2($id)
    {
        $query = $this->db->get_where('data_pendidikan', array('dp_id' => $id));
        return $query->row_array();
    }

    public function downloadijazah_strata3($id)
    {
        $query = $this->db->get_where('data_pendidikan', array('dp_id' => $id));
        return $query->row_array();
    }

    public function downloadpaklaring($id)
    {
        $query = $this->db->get_where('data_pengalaman_kerja', array('id_user' => $id));
        return $query->row_array();
    }

    public function pewawancara($id)
    {
        return $this->db->get_where("jadwal_interview", ["no_ktp" => $id])->row_array();
    }

    public function downloadexcel($id)
    {
        $query = $this->db->get_where('score_excel', array('id_user' => $id));
        return $query->row_array();
    }

    public function scoremultiplechoice()
    {
        $query = $this->db->query("SELECT a.*, b.* FROM user_kuis a INNER JOIN score b ON a.id = b.id ORDER BY a.id ASC");
        return $query;
    }

    public function scorepsikotes()
    {
        // $query = $this->db->query("SELECT
        //                           tbl_user.id
        //                         , tbl_user.tanggal_user
        //                         , tbl_user.posisi
        //                         , tbl_user.usernama
        //                         , tbl_user.noktp
        //                         , tbl_user.tanggal_test
        //                         , tbl_user.di_id
        //                         , tbl_user.di_foto_pas
        //                         , tbl_user.di_status_rekomendasi
        //                         , tbl_user.id_user
        //                         , tbl_user.nilai
        //                         ,tbl_user.jawaban
        //                         ,tbl_user.id_lamaran
        //                         ,tbl_user.status_jadwal
        //                         ,tbl_user.status_interview

        //                         , (SELECT COUNT(jawaban_disc_m) FROM score_disc WHERE jawaban_disc_m ='D' AND id = tbl_user.id) AS MOST_D
        //                         , (SELECT COUNT(jawaban_disc_l) FROM score_disc WHERE jawaban_disc_l ='D' AND id = tbl_user.id) AS LEAST_D
        //                         , (SELECT COUNT(jawaban_disc_m) FROM score_disc WHERE jawaban_disc_m ='I' AND id = tbl_user.id) AS MOST_I
        //                         , (SELECT COUNT(jawaban_disc_l) FROM score_disc WHERE jawaban_disc_l ='I' AND id = tbl_user.id) AS LEAST_I
        //                         , (SELECT COUNT(jawaban_disc_m) FROM score_disc WHERE jawaban_disc_m ='S' AND id = tbl_user.id) AS MOST_S
        //                         , (SELECT COUNT(jawaban_disc_l) FROM score_disc WHERE jawaban_disc_l ='S' AND id = tbl_user.id) AS LEAST_S
        //                         , (SELECT COUNT(jawaban_disc_m) FROM score_disc WHERE jawaban_disc_m ='C' AND id = tbl_user.id) AS MOST_C
        //                         , (SELECT COUNT(jawaban_disc_l) FROM score_disc WHERE jawaban_disc_l ='C' AND id = tbl_user.id) AS LEAST_C
        //                         , (SELECT COUNT(jawaban_disc_m) FROM score_disc WHERE jawaban_disc_m ='0' AND id = tbl_user.id) AS MOST_0
        //                         , (SELECT COUNT(jawaban_disc_l) FROM score_disc WHERE jawaban_disc_l ='0' AND id = tbl_user.id) AS LEAST_0

        //                         , (SELECT CONCAT(score_mbti.AB,score_mbti.CD,score_mbti.EF,score_mbti.GH) AS jawaban
        //                         FROM (SELECT a.id, a.tanggal_test, b.usernama, b.posisi, b.noktp,
        //                             COUNT(IF(a.jawaban = 'A',1,NULL)) AS A,COUNT(IF(a.jawaban = 'B',1,NULL)) AS B,
        //                             IF(COUNT(IF(a.jawaban = 'A',1,NULL)) > COUNT(IF(a.jawaban = 'B',1,NULL)),'E','I') AS AB, 
        //                             COUNT(IF(a.jawaban = 'C',1,NULL)) AS C,COUNT(IF(a.jawaban = 'D',1,NULL)) AS D,
        //                             IF(COUNT(IF(a.jawaban = 'C',1,NULL)) > COUNT(IF(a.jawaban = 'D',1,NULL)),'S','N') AS CD, 
        //                             COUNT(IF(a.jawaban = 'E',1,NULL)) AS E,COUNT(IF(a.jawaban = 'F',1,NULL)) AS F,
        //                             IF(COUNT(IF(a.jawaban = 'E',1,NULL)) > COUNT(IF(a.jawaban = 'F',1,NULL)),'T','F') AS EF, 
        //                             COUNT(IF(a.jawaban = 'G',1,NULL)) AS G,COUNT(IF(a.jawaban = 'H',1,NULL)) AS H,
        //                             IF(COUNT(IF(a.jawaban = 'G',1,NULL)) > COUNT(IF(a.jawaban = 'H',1,NULL)),'J','P') AS GH
        //                         FROM score_mbti a
        //                         INNER JOIN user_kuis b ON a.id = b.id
        //                         GROUP BY a.id) score_mbti
        //                         INNER JOIN kelebihan_kekurangan_mbti 
        //                             ON kelebihan_kekurangan_mbti.jenis = CONCAT(score_mbti.AB,score_mbti.CD,score_mbti.EF,score_mbti.GH)
        //                         WHERE score_mbti.id = tbl_user.id) AS jawaban_mbti

        //                         , (SELECT kelebihan_kekurangan_mbti.kelebihan
        //                         FROM (SELECT a.id, a.tanggal_test, b.usernama, b.posisi, b.noktp,
        //                             COUNT(IF(a.jawaban = 'A',1,NULL)) AS A,COUNT(IF(a.jawaban = 'B',1,NULL)) AS B,
        //                             IF(COUNT(IF(a.jawaban = 'A',1,NULL)) > COUNT(IF(a.jawaban = 'B',1,NULL)),'E','I') AS AB, 
        //                             COUNT(IF(a.jawaban = 'C',1,NULL)) AS C,COUNT(IF(a.jawaban = 'D',1,NULL)) AS D,
        //                             IF(COUNT(IF(a.jawaban = 'C',1,NULL)) > COUNT(IF(a.jawaban = 'D',1,NULL)),'S','N') AS CD, 
        //                             COUNT(IF(a.jawaban = 'E',1,NULL)) AS E,COUNT(IF(a.jawaban = 'F',1,NULL)) AS F,
        //                             IF(COUNT(IF(a.jawaban = 'E',1,NULL)) > COUNT(IF(a.jawaban = 'F',1,NULL)),'T','F') AS EF, 
        //                             COUNT(IF(a.jawaban = 'G',1,NULL)) AS G,COUNT(IF(a.jawaban = 'H',1,NULL)) AS H,
        //                   .          IF(COUNT(IF(a.jawaban = 'G',1,NULL)) > COUNT(IF(a.jawaban = 'H',1,NULL)),'J','P') AS GH
        //                         FROM score_mbti a
        //                         INNER JOIN user_kuis b ON a.id = b.id 
        //                         GROUP BY a.id) score_mbti
        //                         INNER JOIN kelebihan_kekurangan_mbti 
        //                             ON kelebihan_kekurangan_mbti.jenis = CONCAT(score_mbti.AB,score_mbti.CD,score_mbti.EF,score_mbti.GH)
        //                         WHERE score_mbti.id = tbl_user.id) AS jawaban_mbti_kelebihan

        //                         ,(SELECT kelebihan_kekurangan_mbti.kekurangan
        //                         FROM (SELECT a.id, a.tanggal_test, b.usernama, b.posisi, b.noktp,
        //                             COUNT(IF(a.jawaban = 'A',1,NULL)) AS A,COUNT(IF(a.jawaban = 'B',1,NULL)) AS B,
        //                             IF(COUNT(IF(a.jawaban = 'A',1,NULL)) > COUNT(IF(a.jawaban = 'B',1,NULL)),'E','I') AS AB, 
        //                             COUNT(IF(a.jawaban = 'C',1,NULL)) AS C,COUNT(IF(a.jawaban = 'D',1,NULL)) AS D,
        //                             IF(COUNT(IF(a.jawaban = 'C',1,NULL)) > COUNT(IF(a.jawaban = 'D',1,NULL)),'S','N') AS CD, 
        //                             COUNT(IF(a.jawaban = 'E',1,NULL)) AS E,COUNT(IF(a.jawaban = 'F',1,NULL)) AS F,
        //                             IF(COUNT(IF(a.jawaban = 'E',1,NULL)) > COUNT(IF(a.jawaban = 'F',1,NULL)),'T','F') AS EF, 
        //                             COUNT(IF(a.jawaban = 'G',1,NULL)) AS G,COUNT(IF(a.jawaban = 'H',1,NULL)) AS H,
        //                             IF(COUNT(IF(a.jawaban = 'G',1,NULL)) > COUNT(IF(a.jawaban = 'H',1,NULL)),'J','P') AS GH
        //                         FROM score_mbti a
        //                         INNER JOIN user_kuis b ON a.id = b.id
        //                         GROUP BY a.id) score_mbti
        //                         INNER JOIN kelebihan_kekurangan_mbti 
        //                             ON kelebihan_kekurangan_mbti.jenis = CONCAT(score_mbti.AB,score_mbti.CD,score_mbti.EF,score_mbti.GH)
        //                         WHERE score_mbti.id = tbl_user.id) AS jawaban_mbti_kekurangan

        //                         , (SELECT COUNT(IF(ASCII(a.jawaban) = ASCII (b.jawaban),1,NULL))
        //                             FROM score_ketelitian_1 AS a LEFT JOIN soal_ketelitian_1 AS b ON a.id_soal = b.id AND SUBSTR(b.jawaban,1,1) = 'B'
        //                             WHERE a.id = tbl_user.id)AS HASIL_B 
        //                         , (SELECT COUNT(IF(ASCII(a.jawaban) = ASCII (b.jawaban),1,NULL)) 
        //                             FROM score_ketelitian_1 AS a LEFT JOIN soal_ketelitian_1 AS b ON a.id_soal = b.id AND SUBSTR(b.jawaban,1,1) = 'S'
        //                             WHERE a.id = tbl_user.id)AS HASIL_S 
        //                         , (SELECT COUNT(IF(ASCII(a.jawaban) = ASCII (b.jawaban),1,NULL)) 
        //                             FROM score_ketelitian_1 AS a LEFT JOIN soal_ketelitian_1 AS b ON a.id_soal = b.id
        //                             WHERE a.id = tbl_user.id) AS TOTAL_KETELITIAN_1 
        //                         , (SELECT COUNT(IF(a.jawaban_1 = b.jawaban_1,1,NULL)) 
        //                             FROM score_ketelitian_2 AS a LEFT JOIN soal_ketelitian_2 AS b ON a.id_soal = b.id
        //                             WHERE a.id = tbl_user.id) AS HASIL_JAWABAN_1 
        //                         , (SELECT COUNT(IF(a.jawaban_2 = b.jawaban_2,1,NULL)) 
        //                             FROM score_ketelitian_2 AS a LEFT JOIN soal_ketelitian_2 AS b ON a.id_soal = b.id
        //                             WHERE a.id = tbl_user.id) AS HASIL_JAWABAN_2 
        //                         , (SELECT COUNT(IF(a.jawaban_1 = b.jawaban_1,1,NULL)) + COUNT(IF(a.jawaban_2 = b.jawaban_2,1,NULL)) 
        //                             FROM score_ketelitian_2 AS a LEFT JOIN soal_ketelitian_2 AS b ON a.id_soal = b.id 
        //                             AND a.id = '40') AS TOTAL_KETELITIAN_2
        //                         , (SELECT id_user 
        //                             FROM score_excel
        //                             WHERE id_user = tbl_user.id) AS jawaban_excel

        //                     FROM (SELECT 
        //                           a.*
        //                         , b.tanggal_test
        //                         , c.di_id
        //                         , c.di_foto_pas
        //                         , c.di_status_rekomendasi
        //                         , d.id_user
        //                         , d.nilai
        //                         ,e.jawaban
        //                         ,f.status as status_jadwal 
        //                         ,x.status as `status_interview`

        //                     FROM user_kuis a
        //                     LEFT JOIN score_disc b ON a.id = b.id
        //                     LEFT JOIN score_excel e ON a.`id`=e.`id_user`
        //                     LEFT JOIN data_induk c ON a.noktp = c.di_no_ktp
        //                     LEFT JOIN hasil_exel d ON a.id = d.id_user
        //                     LEFT join jadwal_interview f on a.id_lamaran=f.id_lamaran
        //                     LEFT JOIN hasil_interview x on x.id_lamaran=a.id_lamaran
        //                     WHERE a.password != 'admin'
        //                     GROUP BY a.id_lamaran) tbl_user ");

        return $this->db->query("SELECT
        tbl_user.id,
        tbl_user.nama
        ,tbl_user.id_lamaran
                                 ,(SELECT COUNT(jawaban_disc_m) FROM score_disc WHERE jawaban_disc_m ='D' AND id = tbl_user.id) AS MOST_D
                                , (SELECT COUNT(jawaban_disc_l) FROM score_disc WHERE jawaban_disc_l ='D' AND id = tbl_user.id) AS LEAST_D
                                , (SELECT COUNT(jawaban_disc_m) FROM score_disc WHERE jawaban_disc_m ='I' AND id = tbl_user.id) AS MOST_I
                                , (SELECT COUNT(jawaban_disc_l) FROM score_disc WHERE jawaban_disc_l ='I' AND id = tbl_user.id) AS LEAST_I
                                , (SELECT COUNT(jawaban_disc_m) FROM score_disc WHERE jawaban_disc_m ='S' AND id = tbl_user.id) AS MOST_S
                                , (SELECT COUNT(jawaban_disc_l) FROM score_disc WHERE jawaban_disc_l ='S' AND id = tbl_user.id) AS LEAST_S
                                , (SELECT COUNT(jawaban_disc_m) FROM score_disc WHERE jawaban_disc_m ='C' AND id = tbl_user.id) AS MOST_C
                                , (SELECT COUNT(jawaban_disc_l) FROM score_disc WHERE jawaban_disc_l ='C' AND id = tbl_user.id) AS LEAST_C
                                , (SELECT COUNT(jawaban_disc_m) FROM score_disc WHERE jawaban_disc_m ='0' AND id = tbl_user.id) AS MOST_0
                                , (SELECT COUNT(jawaban_disc_l) FROM score_disc WHERE jawaban_disc_l ='0' AND id = tbl_user.id) AS LEAST_0
                                
                               
                                , (SELECT
                    SUM(IF((SELECT
                      a.`jawaban`
                    FROM
                      `soal_ketelitian_1` AS a 
                      WHERE a.id = id_soal) = b.`jawaban` , 1,0))AS 'jawaban_bener'
                    FROM
                      `score_ketelitian_1` AS b
                    WHERE b.`id` = tbl_user.id
                  )AS HASIL_B 
                                , (
                SELECT
                  SUM(IF((SELECT
                  a.`jawaban`
                FROM
                  `soal_ketelitian_1` AS a 
                  WHERE a.id = id_soal) = b.`jawaban` , 0,1))AS 'jawaban_salah'
                FROM
                  `score_ketelitian_1` AS b
                 
                WHERE b.`id` = tbl_user.id                          
                                )AS HASIL_S 
                , (
                                SELECT
                    ROUND(((SUM(IF((SELECT
                      a.`jawaban`
                    FROM
                      `soal_ketelitian_1` AS a 
                      WHERE a.id = id_soal) = b.`jawaban` , 1,0))) / COUNT(b.id) * 100))AS 'total'
                     
                    FROM
                      `score_ketelitian_1` AS b
                     
                    WHERE b.`id` = tbl_user.id
                                
                            
                                ) AS TOTAL_KETELITIAN_1 
                                    
                                 , (SELECT COUNT(IF(a.jawaban_1 = b.jawaban_1,1,NULL)) 
                                    FROM score_ketelitian_2 AS a LEFT JOIN soal_ketelitian_2 AS b ON a.id_soal = b.id
                                    WHERE a.id = tbl_user.id) AS HASIL_JAWABAN_1 
                                , (SELECT COUNT(IF(a.jawaban_2 = b.jawaban_2,1,NULL)) 
                                    FROM score_ketelitian_2 AS a LEFT JOIN soal_ketelitian_2 AS b ON a.id_soal = b.id
                                    WHERE a.id = tbl_user.id) AS HASIL_JAWABAN_2 
                                , (SELECT COUNT(IF(a.jawaban_1 = b.jawaban_1,1,NULL)) + COUNT(IF(a.jawaban_2 = b.jawaban_2,1,NULL)) 
                                    FROM score_ketelitian_2 AS a LEFT JOIN soal_ketelitian_2 AS b ON a.id_soal = b.id 
                                    AND a.id = '40') AS TOTAL_KETELITIAN_2
    
                            FROM (SELECT 
                                  a.*
                                  ,lam.id as 'id_lamaran'
                                , b.tanggal_test
                                ,f.status AS status_jadwal 
                                ,x.status AS `status_interview`

                                
                            FROM user_pelamar a
                            left join lamaran as lam on a.id = lam.id_user
                            LEFT JOIN score_disc b ON a.id = b.id
                            LEFT JOIN jadwal_interview f ON lam.id=f.id_lamaran
                            LEFT JOIN hasil_interview X ON x.id_lamaran=lam.id
                            where lam.tokenPsikotest is not null
                            GROUP BY lam.id,a.`id`) tbl_user
                             ORDER BY tbl_user.id DESC 

                            ");


        // return $query;
    }
    public function getScorepsikotest($id)
    {

        return $this->db->query("SELECT
        tbl_user.id,
        tbl_user.nama as 'usernama'
        ,tbl_user.id_lamaran
                                 ,(SELECT COUNT(jawaban_disc_m) FROM score_disc WHERE jawaban_disc_m ='D' AND id = tbl_user.id) AS MOST_D
                                , (SELECT COUNT(jawaban_disc_l) FROM score_disc WHERE jawaban_disc_l ='D' AND id = tbl_user.id) AS LEAST_D
                                , (SELECT COUNT(jawaban_disc_m) FROM score_disc WHERE jawaban_disc_m ='I' AND id = tbl_user.id) AS MOST_I
                                , (SELECT COUNT(jawaban_disc_l) FROM score_disc WHERE jawaban_disc_l ='I' AND id = tbl_user.id) AS LEAST_I
                                , (SELECT COUNT(jawaban_disc_m) FROM score_disc WHERE jawaban_disc_m ='S' AND id = tbl_user.id) AS MOST_S
                                , (SELECT COUNT(jawaban_disc_l) FROM score_disc WHERE jawaban_disc_l ='S' AND id = tbl_user.id) AS LEAST_S
                                , (SELECT COUNT(jawaban_disc_m) FROM score_disc WHERE jawaban_disc_m ='C' AND id = tbl_user.id) AS MOST_C
                                , (SELECT COUNT(jawaban_disc_l) FROM score_disc WHERE jawaban_disc_l ='C' AND id = tbl_user.id) AS LEAST_C
                                , (SELECT COUNT(jawaban_disc_m) FROM score_disc WHERE jawaban_disc_m ='0' AND id = tbl_user.id) AS MOST_0
                                , (SELECT COUNT(jawaban_disc_l) FROM score_disc WHERE jawaban_disc_l ='0' AND id = tbl_user.id) AS LEAST_0
                                
                               
                                , (SELECT
                    SUM(IF((SELECT
                      a.`jawaban`
                    FROM
                      `soal_ketelitian_1` AS a 
                      WHERE a.id = id_soal) = b.`jawaban` , 1,0))AS 'jawaban_bener'
                    FROM
                      `score_ketelitian_1` AS b
                    WHERE b.`id` = tbl_user.id
                  )AS HASIL_B 
                                , (
                SELECT
                  SUM(IF((SELECT
                  a.`jawaban`
                FROM
                  `soal_ketelitian_1` AS a 
                  WHERE a.id = id_soal) = b.`jawaban` , 0,1))AS 'jawaban_salah'
                FROM
                  `score_ketelitian_1` AS b
                 
                WHERE b.`id` = tbl_user.id                          
                                )AS HASIL_S 
                , (
                                SELECT
                    ROUND(((SUM(IF((SELECT
                      a.`jawaban`
                    FROM
                      `soal_ketelitian_1` AS a 
                      WHERE a.id = id_soal) = b.`jawaban` , 1,0))) / COUNT(b.id) * 100))AS 'total'
                     
                    FROM
                      `score_ketelitian_1` AS b
                     
                    WHERE b.`id` = tbl_user.id
                                
                            
                                ) AS TOTAL_KETELITIAN_1 
                                    
                                 , (SELECT COUNT(IF(a.jawaban_1 = b.jawaban_1,1,NULL)) 
                                    FROM score_ketelitian_2 AS a LEFT JOIN soal_ketelitian_2 AS b ON a.id_soal = b.id
                                    WHERE a.id = tbl_user.id) AS HASIL_JAWABAN_1 
                                , (SELECT COUNT(IF(a.jawaban_2 = b.jawaban_2,1,NULL)) 
                                    FROM score_ketelitian_2 AS a LEFT JOIN soal_ketelitian_2 AS b ON a.id_soal = b.id
                                    WHERE a.id = tbl_user.id) AS HASIL_JAWABAN_2 
                                , (SELECT COUNT(IF(a.jawaban_1 = b.jawaban_1,1,NULL)) + COUNT(IF(a.jawaban_2 = b.jawaban_2,1,NULL)) 
                                    FROM score_ketelitian_2 AS a LEFT JOIN soal_ketelitian_2 AS b ON a.id_soal = b.id 
                                    AND a.id = '40') AS TOTAL_KETELITIAN_2
    
                            FROM (SELECT 
                                  a.*
                                  ,lam.id as 'id_lamaran'
                                , b.tanggal_test
                                ,f.status AS status_jadwal 
                                ,x.status AS `status_interview`

                                
                            FROM user_pelamar a
                            left join lamaran as lam on a.id = lam.id_user
                            LEFT JOIN score_disc b ON a.id = b.id
                            LEFT JOIN jadwal_interview f ON lam.id=f.id_lamaran
                            LEFT JOIN hasil_interview X ON x.id_lamaran=lam.id

                            where lam.tokenPsikotest is not null and a.id = $id
                            GROUP BY lam.id,a.`id`) tbl_user
                             ORDER BY tbl_user.id DESC ")->row();


        // return $query;
    }

    public function scorepsikotesfilter($status)
    {
        $query = $this->db->query("SELECT
                                  tbl_user.id
                                , tbl_user.tanggal_user
                                , tbl_user.posisi
                                , tbl_user.usernama
                                , tbl_user.noktp
                                , tbl_user.tanggal_test
                                , tbl_user.di_id
                                , tbl_user.di_foto_pas
                                , tbl_user.di_status_rekomendasi
                                , tbl_user.id_user
                                , tbl_user.nilai
                                ,tbl_user.jawaban
                                ,tbl_user.id_lamaran
                                ,tbl_user.status_jadwal
                                ,tbl_user.status_interview
                            
                                
                                , (SELECT COUNT(jawaban_disc_m) FROM score_disc WHERE jawaban_disc_m ='D' AND id = tbl_user.id) AS MOST_D
                                , (SELECT COUNT(jawaban_disc_l) FROM score_disc WHERE jawaban_disc_l ='D' AND id = tbl_user.id) AS LEAST_D
                                , (SELECT COUNT(jawaban_disc_m) FROM score_disc WHERE jawaban_disc_m ='I' AND id = tbl_user.id) AS MOST_I
                                , (SELECT COUNT(jawaban_disc_l) FROM score_disc WHERE jawaban_disc_l ='I' AND id = tbl_user.id) AS LEAST_I
                                , (SELECT COUNT(jawaban_disc_m) FROM score_disc WHERE jawaban_disc_m ='S' AND id = tbl_user.id) AS MOST_S
                                , (SELECT COUNT(jawaban_disc_l) FROM score_disc WHERE jawaban_disc_l ='S' AND id = tbl_user.id) AS LEAST_S
                                , (SELECT COUNT(jawaban_disc_m) FROM score_disc WHERE jawaban_disc_m ='C' AND id = tbl_user.id) AS MOST_C
                                , (SELECT COUNT(jawaban_disc_l) FROM score_disc WHERE jawaban_disc_l ='C' AND id = tbl_user.id) AS LEAST_C
                                , (SELECT COUNT(jawaban_disc_m) FROM score_disc WHERE jawaban_disc_m ='0' AND id = tbl_user.id) AS MOST_0
                                , (SELECT COUNT(jawaban_disc_l) FROM score_disc WHERE jawaban_disc_l ='0' AND id = tbl_user.id) AS LEAST_0
                                
                                , (SELECT COUNT(IF(ASCII(a.jawaban) = ASCII (b.jawaban),1,NULL))
                                    FROM score_ketelitian_1 AS a LEFT JOIN soal_ketelitian_1 AS b ON a.id_soal = b.id AND SUBSTR(b.jawaban,1,1) = 'B'
                                    WHERE a.id = tbl_user.id)AS HASIL_B 
                                , (SELECT COUNT(IF(ASCII(a.jawaban) = ASCII (b.jawaban),1,NULL)) 
                                    FROM score_ketelitian_1 AS a LEFT JOIN soal_ketelitian_1 AS b ON a.id_soal = b.id AND SUBSTR(b.jawaban,1,1) = 'S'
                                    WHERE a.id = tbl_user.id)AS HASIL_S 
                                , (SELECT COUNT(IF(ASCII(a.jawaban) = ASCII (b.jawaban),1,NULL)) 
                                    FROM score_ketelitian_1 AS a LEFT JOIN soal_ketelitian_1 AS b ON a.id_soal = b.id
                                    WHERE a.id = tbl_user.id) AS TOTAL_KETELITIAN_1 
                                , (SELECT COUNT(IF(a.jawaban_1 = b.jawaban_1,1,NULL)) 
                                    FROM score_ketelitian_2 AS a LEFT JOIN soal_ketelitian_2 AS b ON a.id_soal = b.id
                                    WHERE a.id = tbl_user.id) AS HASIL_JAWABAN_1 
                                , (SELECT COUNT(IF(a.jawaban_2 = b.jawaban_2,1,NULL)) 
                                    FROM score_ketelitian_2 AS a LEFT JOIN soal_ketelitian_2 AS b ON a.id_soal = b.id
                                    WHERE a.id = tbl_user.id) AS HASIL_JAWABAN_2 
                                , (SELECT COUNT(IF(a.jawaban_1 = b.jawaban_1,1,NULL)) + COUNT(IF(a.jawaban_2 = b.jawaban_2,1,NULL)) 
                                    FROM score_ketelitian_2 AS a LEFT JOIN soal_ketelitian_2 AS b ON a.id_soal = b.id 
                                    AND a.id = '40') AS TOTAL_KETELITIAN_2    
                            FROM (SELECT 
                                  a.*
                                , b.tanggal_test
                                , c.di_id
                                , c.di_foto_pas
                                , c.di_status_rekomendasi
                                , d.id_user
                                , d.nilai
                                ,e.jawaban
                                ,f.status as status_jadwal 
                                ,x.status as `status_interview`
                                ,z.status 
                            
                                
                            FROM user_kuis a
                            LEFT JOIN score_disc b ON a.id = b.id
                            LEFT JOIN score_excel e ON a.`id`=e.`id_user`
                            LEFT JOIN data_induk c ON a.noktp = c.di_no_ktp
                            LEFT JOIN hasil_exel d ON a.id = d.id_user
                            LEFT join jadwal_interview f on a.id_lamaran=f.id_lamaran
                            LEFT JOIN hasil_interview x on x.id_lamaran=a.id_lamaran
                            LEFT JOIN lamaran z on z.id=a.id_lamaran
                            WHERE a.password != 'admin'
                            AND z.status = $status
                            GROUP BY a.id_lamaran) tbl_user ");
        return $query;
    }

    public function scoreketelitian()
    {
        $query = $this->db->query("SELECT DISTINCT a.id, a.posisi, a.noktp, a.usernama, b.tanggal_test FROM user_kuis a INNER JOIN score_ketelitian_1 b ON a.id = b.id GROUP BY a.id ASC");
        return $query;
    }

    public function scoreexcel()
    {
        $query = $this->db->query("SELECT DISTINCT a.id, a.posisi, a.noktp, a.usernama, b.tanggal_test, b.id_user, b.jawaban FROM user_kuis a INNER JOIN score_excel b ON a.id = b.id_user GROUP BY a.id ASC");
        return $query;
    }



    public function scorembti()
    {
        $query = $this->db->query("SELECT score_mbti.id
                                    , score_mbti.tanggal_test
                                    , score_mbti.usernama
                                    , score_mbti.posisi
                                    , score_mbti.noktp
                                    , CONCAT(score_mbti.AB,score_mbti.CD,score_mbti.EF,score_mbti.GH) AS jawaban
                                    , kelebihan_kekurangan_mbti.kelebihan
                                    , kelebihan_kekurangan_mbti.kekurangan
                                FROM (SELECT a.id, a.tanggal_test, b.usernama, b.posisi, b.noktp,
                                    COUNT(IF(a.jawaban = 'A',1,NULL)) AS A,COUNT(IF(a.jawaban = 'B',1,NULL)) AS B,
                                    IF(COUNT(IF(a.jawaban = 'A',1,NULL)) > COUNT(IF(a.jawaban = 'B',1,NULL)),'E','I') AS AB, 
                                    COUNT(IF(a.jawaban = 'C',1,NULL)) AS C,COUNT(IF(a.jawaban = 'D',1,NULL)) AS D,
                                    IF(COUNT(IF(a.jawaban = 'C',1,NULL)) > COUNT(IF(a.jawaban = 'D',1,NULL)),'S','N') AS CD, 
                                    COUNT(IF(a.jawaban = 'E',1,NULL)) AS E,COUNT(IF(a.jawaban = 'F',1,NULL)) AS F,
                                    IF(COUNT(IF(a.jawaban = 'E',1,NULL)) > COUNT(IF(a.jawaban = 'F',1,NULL)),'T','F') AS EF, 
                                    COUNT(IF(a.jawaban = 'G',1,NULL)) AS G,COUNT(IF(a.jawaban = 'H',1,NULL)) AS H,
                                    IF(COUNT(IF(a.jawaban = 'G',1,NULL)) > COUNT(IF(a.jawaban = 'H',1,NULL)),'J','P') AS GH
                                FROM score_mbti a
                                INNER JOIN user_kuis b ON a.id = b.id
                                GROUP BY a.id) score_mbti
                                INNER JOIN kelebihan_kekurangan_mbti ON kelebihan_kekurangan_mbti.jenis = CONCAT(score_mbti.AB,score_mbti.CD,score_mbti.EF,score_mbti.GH)");
        return $query;
    }


    public function cetak($fk)
    {

        return $this->db->get_where("hasil_interview", ["id" => $fk])->row_array();
    }

    function jadwalinterview()
    {
        $query = $this->db->query("SELECT 
                                    b.*
                                    , q.status AS status_int
                                    ,q.id
                                    ,usr.*
                                    ,c.jam_pkwt
                                    ,off.*
                                    ,usradm.*
                                    ,j.*
                                FROM jadwal_interview b 
                                LEFT JOIN lamaran d ON d.id = b.`id_lamaran`
                                LEFT JOIN datadiri AS a  ON a.id_user = d.id_user
                                LEFT JOIN hasil_interview q ON b.id_interview = q.id_jadwal
                                LEFT JOIN pkwt c ON c.`id_lamaran` = d.`id`
                                LEFT JOIN `user_pelamar` AS usr ON usr.id = d.id_user
                                left join user as usradm on usradm.id_user = b.nama_pewawancara_1
                                left join jabatan as j on d.posisi = j.idJabatan
                                left join offeringletter as off on b.id_interview = off.id_jadwal
                                ");
        return $query;
    }

    function interview($id)
    {

        return $this->db->query("SELECT
                a.*,
                b.*

                FROM `recc`.`jadwal_interview` AS a 
                Left join user as b on a.nama_pewawancara_1 = b.id_user
                WHERE a.`id_interview` ='$id' 
                LIMIT 0, 1000;")->row_array();
    }
    function hasilInterview()
    {

        // return $this->db->query(" SELECT a.di_foto_pas
        //                             , a.di_status_jadwal
        //                             , b.posisi
        //                             , b.status
        //                             , b.id_interview
        //                             , b.no_ktp
        //                             , b.status_send
        //                             , b.status_interview
        //                             , b.nama_lengkap
        //                             , b.tanggal_interview
        //                             , b.jam_interview
        //                             , b.lokasi_interview
        //                             , b.nama_pewawancara_1
        //                             , b.nama_pewawancara_2
        //                             , b.nama_pewawancara_
        //                             , c.dd_email
        //                             , d.posisi AS `posisi_user`
        //                             ,e.*
        //                             ,g.`id` AS `id_psikotes`
        //                             ,z.id_histori
        //                             ,f.id AS `id_pkwt`
        //                             ,f.jam_masuk

        //                         FROM hasil_interview e
        //                         LEFT JOIN  jadwal_interview  b ON e.id_lamaran = b.id_lamaran                             
        //                         LEFT JOIN data_induk a ON a.di_no_ktp = b.no_ktp
        //                         LEFT JOIN data_detail c ON b.no_ktp = c.`di_no_ktp`
        //                         LEFT JOIN lamaran d ON d.id = e.`id_lamaran`
        //                         LEFT JOIN history z ON e.no_ktp = z.no_ktp
        //                         LEFT JOIN user_kuis g ON e.id_lamaran = g.`id_lamaran`
        //                         LEFT JOIN pkwt  f ON f.no_ktp = e.no_ktp  
        //                          WHERE kesimpulan = '1' AND d.status = 3
        //                          GROUP BY e.id_lamaran
        //                      ");

        return $this->db->query(" SELECT 
                                                     b.posisi
                                                    , b.status
                                                    , b.id_interview
                                                    , b.no_ktp
                                                    , b.status_send
                                                    , b.status_interview
                                                    , b.nama_lengkap
                                                    , b.tanggal_interview
                                                    , b.jam_interview
                                                    , b.lokasi_interview
                                                    , b.nama_pewawancara_1
                                                   
                                                    ,e.*

                                                FROM hasil_interview e
                                                LEFT JOIN  jadwal_interview  b ON e.id_lamaran = b.id_lamaran                             
                                                WHERE e.status = '3'



                                 ");
    }





    function hasilInterviewFilter($status)
    {

        return $this->db->query(" SELECT a.di_foto_pas
                                    , a.di_status_jadwal
                                    , b.posisi
                                    , b.status
                                    , b.id_interview
                                    , b.no_ktp
                                    , b.status_send
                                    , b.status_interview
                                    , b.nama_lengkap
                                    , b.tanggal_interview
                                    , b.jam_interview
                                    , b.lokasi_interview
                                    , b.nama_pewawancara_1
                                    , b.nama_pewawancara_2
                                    , b.nama_pewawancara_
                                    , c.dd_email
                                    , d.posisi AS `posisi_user`
                                    ,e.*
                                    ,g.`id` AS `id_psikotes`
                                    ,z.id_histori
                                FROM hasil_interview e
                                LEFT JOIN  jadwal_interview  b ON e.id_lamaran = b.id_lamaran                             
                                LEFT JOIN data_induk a ON a.di_no_ktp = b.no_ktp
                                LEFT JOIN data_detail c ON b.no_ktp = c.`di_no_ktp`
                                LEFT JOIN lamaran d ON d.id = e.`id_lamaran`
                                LEFT JOIN history z ON e.id_lamaran = z.id_lamaran
                                LEFT JOIN user_kuis g ON e.id_lamaran = g.`id_lamaran`
                                 WHERE  e.kesimpulan = $status AND d.status = 3
                                 group by e.id_lamaran
                             ");
    }

    function data_induk($di_no_ktp)
    {

        return $this->db->get_where('data_induk', ["di_no_ktp" => $di_no_ktp])->row();
    }
    function data_pendidikan($di_no_ktp)
    {

        return $this->db->get_where('data_pendidikan', ["di_no_ktp" => $di_no_ktp])->row_array();
    }

    function data_keluarga($di_no_ktp)
    {

        return $this->db->get_where('data_keluarga', ["di_no_ktp" => $di_no_ktp])->row_array();
    }

    function data_detail($di_no_ktp)
    {

        return $this->db->get_where('data_detail', ["di_no_ktp" => $di_no_ktp])->row_array();
    }
    function data_anak($di_no_ktp)
    {

        return $this->db->get_where('data_keluarga_anak', ["di_no_ktp" => $di_no_ktp])->row_array();
    }

    function nama_pewawancara()
    {

        return $this->db->get_where("user", ['role' => 2])->result();
    }
    function nama_pewawancaraoff()
    {

        return $this->db->get_where("user", ['role' => 3])->result();
    }
    function getseragam()
    {
        return $this->db->query("SELECT
                                    `id_seragam`,
                                    `kode_seragam`
                                    
                                    FROM
                                    `absensi_new`.`tbl_seragam` AS a 

                                    ")->result();
    }

    function getPelamar($start, $end)
    {
        return $this->db->query("SELECT
                                    c.`jabatan_karyawan` as 'jabatan',
                                    COUNT(b.`posisi`) AS 'count'
                                    FROM
                                    `user_pelamar` AS a
                                    left JOIN `lamaran` AS b ON a.`id` = b.`id_user`
                                    LEFT JOIN `absensi_new`.`tbl_jabatan_karyawan` AS c ON b.posisi = c.`no_jabatan_karyawan`
                                    WHERE b.`tanggal_pelamar` BETWEEN '$start' AND '$end' 
                                    GROUP BY b.`posisi`")->result();
    }
    function getPelamaracount()
    {
        return $this->db->query("SELECT
                                       a.*
                                    FROM
                                    `user_pelamar` AS a
                                  ")->result();
    }

    function getpsikotestall($start, $end)
    {
        return $this->db->query("SELECT
                                    c.`jabatan_karyawan` as 'jabatan',
                                    COUNT(b.`posisi`) AS 'count'
                                    FROM
                                    `user_pelamar` AS a
                                    left JOIN `lamaran` AS b ON a.`id` = b.`id_user`
                                    left JOIN `user_kuis` AS c ON c.`id_lamaran` = b.`id`
                                    LEFT JOIN `absensi_new`.`tbl_jabatan_karyawan` AS c ON b.posisi = c.`no_jabatan_karyawan`
                                    WHERE b.`tanggal_pelamar` BETWEEN '$start' AND '$end' 
                                    GROUP BY b.`posisi`")->result();
    }
    function getInterview($start, $end)
    {
        return $this->db->query("SELECT
                                    c.`jabatan_karyawan` as 'jabatan',
                                    COUNT(b.`posisi`) AS 'count'
                                    FROM
                                    `user_pelamar` AS a
                                    INNER JOIN `lamaran` AS b ON a.`id` = b.`id_user`
                                    INNER JOIN `user_kuis` AS c ON c.`id_lamaran` = b.`id`
                                    LEFT JOIN `absensi_new`.`tbl_jabatan_karyawan` AS c ON b.posisi = c.`no_jabatan_karyawan`
                                    WHERE b.`tanggal_pelamar` BETWEEN '$start' AND '$end' 
                                    GROUP BY b.`posisi`")->result();
    }
    function getseragambyid($id)
    {
        return $this->db->query("SELECT
                                    `nama_seragam`,
                                    `harga_seragam`,
                                    `id_seragam`,
                                    `qty_seragam`
                                    
                                    FROM
                                    `absensi_new`.`tbl_seragam` AS a 
                                    where a.kode_seragam = '$id'

                                    ")->row();
    }

    function getProduktifitas()
    {
        return $this->db->query("SELECT
                                a.`namaRating`,
                                b.`namaKategori`,
                                c.`namaRatingItem`,
                                c.`id` AS 'id_rating',
                                b.`id` AS 'id_ratingKesimpulan'
                                FROM
                                `tbl_master_rating` AS a 
                                LEFT JOIN `tbl_master_rating_kategori` AS b ON a.`idKategori` = b.`id`
                                INNER JOIN `tbl_master_rating_item` AS c ON a.`id` = c.`idRating`
                                WHERE a.`idKategori` = '1'
                                ")->result();
    }
    function getCoreValue()
    {
        return $this->db->query("SELECT
                                a.`namaRating`,
                                b.`namaKategori`,
                                c.`namaRatingItem`,
                                c.`id` AS 'id_rating',
                                b.`id` AS 'id_ratingKesimpulan'

                                FROM
                                `tbl_master_rating` AS a 
                                LEFT JOIN `tbl_master_rating_kategori` AS b ON a.`idKategori` = b.`id`
                                INNER JOIN `tbl_master_rating_item` AS c ON a.`id` = c.`idRating`
                                WHERE a.`idKategori` = '2'
                                ")->result();
    }
    function getManagerial()
    {
        return $this->db->query("SELECT
                                a.`namaRating`,
                                b.`namaKategori`,
                                c.`namaRatingItem`,
                                c.`id` AS 'id_rating',
                                                                b.`id` AS 'id_ratingKesimpulan'

                                FROM
                                `tbl_master_rating` AS a 
                                LEFT JOIN `tbl_master_rating_kategori` AS b ON a.`idKategori` = b.`id`
                                INNER JOIN `tbl_master_rating_item` AS c ON a.`id` = c.`idRating`
                                WHERE a.`idKategori` = '3'
                                ")->result();
    }
    function getDisiplinKaryawan()
    {
        return $this->db->query("SELECT
                                a.`namaRating`,
                                a.id as 'id',
                                b.`namaKategori`,
                                c.`namaRatingItem`,
                                c.`id` AS 'id_rating',
                                b.`id` AS 'id_ratingKesimpulan',
                                c.statusKategori


                                FROM
                                `tbl_master_rating` AS a 
                                LEFT JOIN `tbl_master_rating_kategori` AS b ON a.`idKategori` = b.`id`
                                INNER JOIN `tbl_master_rating_item` AS c ON a.`id` = c.`idRating`
                                WHERE a.`idKategori` = '4' AND c.status = '1'
                                ")->result();
    }
    function getKinerjaKaryawan()
    {
        return $this->db->query("SELECT
                                a.`namaRating`,
                                b.`namaKategori`,
                                c.`namaRatingItem`,
                                c.`id` AS 'id_rating'
                                FROM
                                `tbl_master_rating` AS a 
                                LEFT JOIN `tbl_master_rating_kategori` AS b ON a.`idKategori` = b.`id`
                                INNER JOIN `tbl_master_rating_item` AS c ON a.`id` = c.`idRating`
                                WHERE a.`idKategori` = '5'
                                ")->result();
    }
    function getListKaryawan()
    {
        return $this->db->query("SELECT
                                    a.*
                                    FROM
                                    `tbl_evaluasi_header` AS a 
                                    GROUP BY a.`nik`,a.`periode_penilaian`
                                ")->result();
    }
    function getListKaryawanFilter($tujuan)
    {
        return $this->db->query("SELECT
                                    a.*
                                    FROM
                                    `tbl_evaluasi_header` AS a 
                                    where a.tujuanPenilaian LIKE '%$tujuan%'
                                    GROUP BY a.`nik`,a.`periode_penilaian`
                                ")->result();
    }
    function getDetailsatu($nik)
    {
        return $this->db->query("SELECT
                                        d.*,
                                        c.*
                                        FROM
                                        `tbl_evaluasi_ratingitem` AS d
                                        LEFT JOIN
                                            (SELECT
                                            a.namaRating,
                                            b.namaRatingItem,
                                            b.id,
                                            c.`targetNilai`,
                                            a.`idKategori`
                                            FROM
                                            `tbl_master_rating` AS a
                                            LEFT JOIN `tbl_master_rating_item` AS b
                                                ON a.`id` = b.`idrating`
                                            LEFT JOIN `tbl_target_nilai` AS c
                                                ON c.`idRatingitem` = b.`id`
                                            ) AS c
                                            ON d.`idRatingItem` = c.id
                                            WHERE c.idKategori = '1' and d.nik = '$nik'
                                ")->result();
    }
    function getkinerja($nik)
    {
        return $this->db->query("SELECT
                                    a.*,
                                    b.*,
                                    b.`kpi` AS 'namakpi'
                                    FROM
                                    `tbl_evaluasi_kinerja` AS a
                                    LEFT JOIN `tbl_master_kpi` AS b ON a.`id_rating` = b.`id_kpi`
                                    WHERE a.nik = '$nik'
                                ")->result();
    }
    function getcatatan($nik)
    {
        return $this->db->query("SELECT
                                    a.*
                                    FROM
                                    `tbl_evaluasi_catatan` AS a 
                                    WHERE a.`nik` = $nik
                                ")->row();
    }
    function getDetailDua($nik)
    {
        return $this->db->query("SELECT
                                        d.*,
                                        c.*
                                        FROM
                                        `tbl_evaluasi_ratingitem` AS d
                                        LEFT JOIN
                                            (SELECT
                                            a.namaRating,
                                            b.namaRatingItem,
                                            b.id,
                                            c.`targetNilai`,
                                            a.`idKategori`
                                            FROM
                                            `tbl_master_rating` AS a
                                            LEFT JOIN `tbl_master_rating_item` AS b
                                                ON a.`id` = b.`idrating`
                                            LEFT JOIN `tbl_target_nilai` AS c
                                                ON c.`idRatingitem` = b.`id`
                                            ) AS c
                                            ON d.`idRatingItem` = c.id
                                            WHERE c.idKategori = '2' and d.nik = '$nik'
                                ")->result();
    }
    function getDetailTiga($nik)
    {
        return $this->db->query("SELECT
                                        d.*,
                                        c.*
                                        FROM
                                        `tbl_evaluasi_ratingitem` AS d
                                        LEFT JOIN
                                            (SELECT
                                            a.namaRating,
                                            b.namaRatingItem,
                                            b.id,
                                            c.`targetNilai`,
                                            a.`idKategori`
                                            FROM
                                            `tbl_master_rating` AS a
                                            LEFT JOIN `tbl_master_rating_item` AS b
                                                ON a.`id` = b.`idrating`
                                            LEFT JOIN `tbl_target_nilai` AS c
                                                ON c.`idRatingitem` = b.`id`
                                            ) AS c
                                            ON d.`idRatingItem` = c.id
                                            WHERE c.idKategori = '3' and d.nik = '$nik'
                                ")->result();
    }
    function getDetailEmpat($nik)
    {
        return $this->db->query("SELECT
                                        d.*,
                                        c.*
                                        FROM
                                        `tbl_evaluasi_ratingitem` AS d
                                        LEFT JOIN
                                            (SELECT
                                            a.namaRating,
                                            b.namaRatingItem,
                                            b.id,
                                            c.`targetNilai`,
                                            a.`idKategori`
                                            FROM
                                            `tbl_master_rating` AS a
                                            LEFT JOIN `tbl_master_rating_item` AS b
                                                ON a.`id` = b.`idrating`
                                            LEFT JOIN `tbl_target_nilai` AS c
                                                ON c.`idRatingitem` = b.`id`
                                            ) AS c
                                            ON d.`idRatingItem` = c.id
                                            WHERE c.idKategori = '4' and d.nik = '$nik'
                                ")->result();
    }
    function getKesimpulanSatu($nik)
    {
        return $this->db->query("SELECT
                                    a.*
                                    FROM
                                    `tbl_evaluasi_ratingkesimpulan` AS a 
                                    WHERE a.`nik` = '$nik' AND a.`idKategori` = '1'
                                    GROUP BY a.`idkategori`  
                                ")->row();
    }
    function getKesimpulanDua($nik)
    {
        return $this->db->query("SELECT
                                    a.*
                                    FROM
                                    `tbl_evaluasi_ratingkesimpulan` AS a 
                                    WHERE a.`nik` = '$nik' AND a.`idKategori` = '2'
                                    GROUP BY a.`idkategori`  
                                ")->row();
    }
    function getKesimpulanTiga($nik)
    {
        return $this->db->query("SELECT
                                    a.*
                                    FROM
                                    `tbl_evaluasi_ratingkesimpulan` AS a 
                                    WHERE a.`nik` = '$nik' AND a.`idKategori` = '3'
                                    GROUP BY a.`idkategori`  
                                ")->row();
    }
    function getKesimpulanEmpat($nik)
    {
        return $this->db->query("SELECT
                                    a.*
                                    FROM
                                    `tbl_evaluasi_ratingkesimpulan` AS a 
                                    WHERE a.`nik` = '$nik' AND a.`idKategori` = '4'
                                    GROUP BY a.`idkategori`  
                                ")->row();
    }
    function getHeader($nik)
    {
        return $this->db->query("SELECT
                                    a.*
                                    FROM
                                    `tbl_evaluasi_header` AS a 
                                    WHERE a.`nik` = '$nik'
                                    GROUP BY a.`nik`
                                    ")->row();
    }
    function getevaluasi($nik)
    {
        return $this->db->query("SELECT
                                    `id`,
                                    `id_rating`,
                                    `bobotkpi`,
                                    `targetkpi`,
                                    `realisasikpi`,
                                    `skorkpi`,
                                    `nilaikpi`,
                                    `tujuanPenilaian`,
                                    `nik`
                                    FROM
                                    `tbl_evaluasi_kinerja` AS a 
                                    WHERE a.`nik` = '$nik'
        ")->result();
    }

    function getKpi($jabatan)
    {
        return $this->db->query("SELECT
                                    a.*
                                    FROM
                                    `tbl_master_kpi` AS a 
                                    WHERE a.`jabatan` = '203'
                                ")->result();
    }
    function getkesimpulan($nik)
    {
        return $this->db->query("SELECT
                                `id`,
                                `kategori`,
                                `nilaikeseluruhan4`,
                                `subBobotkpi`,
                                `subNilaikpi`,
                                `nilaiKeseluruhan5`,
                                `nilaiKeseluruhanbobot`,
                                `nik`
                                FROM
                                `tbl_evaluasi_finalkesimpulan` AS a 
                                WHERE a.`nik` = $nik
                                ")->row();
    }
    function getcctv($nik)
    {
        return $this->db2->query("SELECT
                            a.pid AS 'id',
                            a.nik AS 'nik',
                            a.nama AS 'nama',        
                            a.jabatan AS 'jabatan',
                            b. id_level AS 'level',
                            c.`point`,
                            SUM(c.`point`) AS 'cek'
                                FROM
                                cek_monitor a
                                INNER JOIN item_kategori b ON b.item = a.item
                                LEFT JOIN `tbl_point` AS c ON b.`id_level`= c.`id_level`
                                WHERE a.nik NOT IN ('0')
                                AND a.ketentuan NOT IN ('0', 'Pilih Ketentuan')
                                AND a.item NOT IN ('0', 'Pilih Pelanggaran')
                                AND a.operator NOT IN ('')
                                AND a.status = '0' 
                                AND a.nik = '$nik'
                                ORDER BY a.submit_date DESC
        ")->result();
    }

    function get_proses()
    {
        return $this->db->query("SELECT 
								
									 b.`di_nama_lengkap`,
									 a.`submit_date`,
									 a.`status`,
									 a.`posisi`,
									IF(c.`id_lamaran` IS NULL , 0,1) AS 'psikotest',
									IF(d.`status_send` IS NULL , 0,1) AS 'Interview',
									IF(e.`status_send_email` IS NULL , 0,1) AS 'PKWT'
									FROM lamaran a
									LEFT JOIN data_induk b ON a.id_user = b.id_user
									LEFT JOIN `user_kuis` AS c ON a.`id` = c.`id_lamaran`
									LEFT JOIN `jadwal_interview` AS d ON d.`id_lamaran` = a.`id`
									LEFT JOIN `hasil_interview` AS e ON e.`id_lamaran` = a.`id`
									 WHERE a.`status` = 3
									 GROUP BY a.`id`
									 ORDER BY tanggal_pelamar DESC")->result();
    }


    function getuserpelamar()
    {
        // return $this->db->get("user_pelamar")->result();
        return $this->db->query("SELECT
                                    a.*,
                                    b.`status`,
                                    IFNULL(b.`posisi`,0)  AS posisi
                                FROM `user_pelamar` AS a 
                                LEFT JOIN `lamaran` AS b ON a.`id` = b.`id_user` AND b.`status` NOT IN ('1')
                                where       a.tanggal > '2025-07-01' 
                                order by a.tanggal desc
                                ")->result();
    }



    function scorepsikotesmanual()
    {
        return $this->db->query("SELECT 
                                    tbl_user.id,
                                    tbl_user.tanggal_user,
                                    tbl_user.posisi,
                                    tbl_user.usernama,
                                    tbl_user.noktp,
                                    tbl_user.tanggal_test,
                                    tbl_user.di_id,
                                    tbl_user.di_foto_pas,
                                    tbl_user.di_status_rekomendasi,
                                    tbl_user.id_user,
                                    tbl_user.nilai,
                                    tbl_user.jawaban,
                                    tbl_user.id_lamaran,
                                    tbl_user.status_jadwal,
                                    tbl_user.status_interview,
                                    (SELECT 
                                        COUNT(jawaban_disc_m) 
                                    FROM
                                        score_disc 
                                    WHERE jawaban_disc_m = 'D' 
                                        AND id = tbl_user.id) AS MOST_D,
                                    (SELECT 
                                        COUNT(jawaban_disc_l) 
                                    FROM
                                        score_disc 
                                    WHERE jawaban_disc_l = 'D' 
                                        AND id = tbl_user.id) AS LEAST_D,
                                    (SELECT 
                                        COUNT(jawaban_disc_m) 
                                    FROM
                                        score_disc 
                                    WHERE jawaban_disc_m = 'I' 
                                        AND id = tbl_user.id) AS MOST_I,
                                    (SELECT 
                                        COUNT(jawaban_disc_l) 
                                    FROM
                                        score_disc 
                                    WHERE jawaban_disc_l = 'I' 
                                        AND id = tbl_user.id) AS LEAST_I,
                                    (SELECT 
                                        COUNT(jawaban_disc_m) 
                                    FROM
                                        score_disc 
                                    WHERE jawaban_disc_m = 'S' 
                                        AND id = tbl_user.id) AS MOST_S,
                                    (SELECT 
                                        COUNT(jawaban_disc_l) 
                                    FROM
                                        score_disc 
                                    WHERE jawaban_disc_l = 'S' 
                                        AND id = tbl_user.id) AS LEAST_S,
                                    (SELECT 
                                        COUNT(jawaban_disc_m) 
                                    FROM
                                        score_disc 
                                    WHERE jawaban_disc_m = 'C' 
                                        AND id = tbl_user.id) AS MOST_C,
                                    (SELECT 
                                        COUNT(jawaban_disc_l) 
                                    FROM
                                        score_disc 
                                    WHERE jawaban_disc_l = 'C' 
                                        AND id = tbl_user.id) AS LEAST_C,
                                    (SELECT 
                                        COUNT(jawaban_disc_m) 
                                    FROM
                                        score_disc 
                                    WHERE jawaban_disc_m = '0' 
                                        AND id = tbl_user.id) AS MOST_0,
                                    (SELECT 
                                        COUNT(jawaban_disc_l) 
                                    FROM
                                        score_disc 
                                    WHERE jawaban_disc_l = '0' 
                                        AND id = tbl_user.id) AS LEAST_0,
                                    (SELECT 
                                        CONCAT(
                                        score_mbti.AB,
                                        score_mbti.CD,
                                        score_mbti.EF,
                                        score_mbti.GH
                                        ) AS jawaban 
                                    FROM
                                        (SELECT 
                                        a.id,
                                        a.tanggal_test,
                                        b.usernama,
                                        b.posisi,
                                        b.noktp,
                                        COUNT(IF(a.jawaban = 'A', 1, NULL)) AS A,
                                        COUNT(IF(a.jawaban = 'B', 1, NULL)) AS B,
                                        IF(
                                            COUNT(IF(a.jawaban = 'A', 1, NULL)) > COUNT(IF(a.jawaban = 'B', 1, NULL)),
                                            'E',
                                            'I'
                                        ) AS AB,
                                        COUNT(IF(a.jawaban = 'C', 1, NULL)) AS C,
                                        COUNT(IF(a.jawaban = 'D', 1, NULL)) AS D,
                                        IF(
                                            COUNT(IF(a.jawaban = 'C', 1, NULL)) > COUNT(IF(a.jawaban = 'D', 1, NULL)),
                                            'S',
                                            'N'
                                        ) AS CD,
                                        COUNT(IF(a.jawaban = 'E', 1, NULL)) AS E,
                                        COUNT(IF(a.jawaban = 'F', 1, NULL)) AS F,
                                        IF(
                                            COUNT(IF(a.jawaban = 'E', 1, NULL)) > COUNT(IF(a.jawaban = 'F', 1, NULL)),
                                            'T',
                                            'F'
                                        ) AS EF,
                                        COUNT(IF(a.jawaban = 'G', 1, NULL)) AS G,
                                        COUNT(IF(a.jawaban = 'H', 1, NULL)) AS H,
                                        IF(
                                            COUNT(IF(a.jawaban = 'G', 1, NULL)) > COUNT(IF(a.jawaban = 'H', 1, NULL)),
                                            'J',
                                            'P'
                                        ) AS GH 
                                        FROM
                                        score_mbti a 
                                        INNER JOIN user_kuis b 
                                            ON a.id = b.id 
                                        GROUP BY a.id) score_mbti 
                                        INNER JOIN kelebihan_kekurangan_mbti 
                                        ON kelebihan_kekurangan_mbti.jenis = CONCAT(
                                            score_mbti.AB,
                                            score_mbti.CD,
                                            score_mbti.EF,
                                            score_mbti.GH
                                        ) 
                                    WHERE score_mbti.id = tbl_user.id 
                                    GROUP BY score_mbti.id) AS jawaban_mbti,
                                    (SELECT 
                                        kelebihan_kekurangan_mbti.kelebihan 
                                    FROM
                                        (SELECT 
                                        a.id,
                                        a.tanggal_test,
                                        b.usernama,
                                        b.posisi,
                                        b.noktp,
                                        COUNT(IF(a.jawaban = 'A', 1, NULL)) AS A,
                                        COUNT(IF(a.jawaban = 'B', 1, NULL)) AS B,
                                        IF(
                                            COUNT(IF(a.jawaban = 'A', 1, NULL)) > COUNT(IF(a.jawaban = 'B', 1, NULL)),
                                            'E',
                                            'I'
                                        ) AS AB,
                                        COUNT(IF(a.jawaban = 'C', 1, NULL)) AS C,
                                        COUNT(IF(a.jawaban = 'D', 1, NULL)) AS D,
                                        IF(
                                            COUNT(IF(a.jawaban = 'C', 1, NULL)) > COUNT(IF(a.jawaban = 'D', 1, NULL)),
                                            'S',
                                            'N'
                                        ) AS CD,
                                        COUNT(IF(a.jawaban = 'E', 1, NULL)) AS E,
                                        COUNT(IF(a.jawaban = 'F', 1, NULL)) AS F,
                                        IF(
                                            COUNT(IF(a.jawaban = 'E', 1, NULL)) > COUNT(IF(a.jawaban = 'F', 1, NULL)),
                                            'T',
                                            'F'
                                        ) AS EF,
                                        COUNT(IF(a.jawaban = 'G', 1, NULL)) AS G,
                                        COUNT(IF(a.jawaban = 'H', 1, NULL)) AS H,
                                        IF(
                                            COUNT(IF(a.jawaban = 'G', 1, NULL)) > COUNT(IF(a.jawaban = 'H', 1, NULL)),
                                            'J',
                                            'P'
                                        ) AS GH 
                                        FROM
                                        score_mbti a 
                                        INNER JOIN user_kuis b 
                                            ON a.id = b.id 
                                        GROUP BY a.id) score_mbti 
                                        INNER JOIN kelebihan_kekurangan_mbti 
                                        ON kelebihan_kekurangan_mbti.jenis = CONCAT(
                                            score_mbti.AB,
                                            score_mbti.CD,
                                            score_mbti.EF,
                                            score_mbti.GH
                                        ) 
                                    WHERE score_mbti.id = tbl_user.id 
                                    GROUP BY score_mbti.id) AS jawaban_mbti_kelebihan,
                                    (SELECT 
                                        kelebihan_kekurangan_mbti.kekurangan 
                                    FROM
                                        (SELECT 
                                        a.id,
                                        a.tanggal_test,
                                        b.usernama,
                                        b.posisi,
                                        b.noktp,
                                        COUNT(IF(a.jawaban = 'A', 1, NULL)) AS A,
                                        COUNT(IF(a.jawaban = 'B', 1, NULL)) AS B,
                                        IF(
                                            COUNT(IF(a.jawaban = 'A', 1, NULL)) > COUNT(IF(a.jawaban = 'B', 1, NULL)),
                                            'E',
                                            'I'
                                        ) AS AB,
                                        COUNT(IF(a.jawaban = 'C', 1, NULL)) AS C,
                                        COUNT(IF(a.jawaban = 'D', 1, NULL)) AS D,
                                        IF(
                                            COUNT(IF(a.jawaban = 'C', 1, NULL)) > COUNT(IF(a.jawaban = 'D', 1, NULL)),
                                            'S',
                                            'N'
                                        ) AS CD,
                                        COUNT(IF(a.jawaban = 'E', 1, NULL)) AS E,
                                        COUNT(IF(a.jawaban = 'F', 1, NULL)) AS F,
                                        IF(
                                            COUNT(IF(a.jawaban = 'E', 1, NULL)) > COUNT(IF(a.jawaban = 'F', 1, NULL)),
                                            'T',
                                            'F'
                                        ) AS EF,
                                        COUNT(IF(a.jawaban = 'G', 1, NULL)) AS G,
                                        COUNT(IF(a.jawaban = 'H', 1, NULL)) AS H,
                                        IF(
                                            COUNT(IF(a.jawaban = 'G', 1, NULL)) > COUNT(IF(a.jawaban = 'H', 1, NULL)),
                                            'J',
                                            'P'
                                        ) AS GH 
                                        FROM
                                        score_mbti a 
                                        INNER JOIN user_kuis b 
                                            ON a.id = b.id 
                                        GROUP BY a.id) score_mbti 
                                        INNER JOIN kelebihan_kekurangan_mbti 
                                        ON kelebihan_kekurangan_mbti.jenis = CONCAT(
                                            score_mbti.AB,
                                            score_mbti.CD,
                                            score_mbti.EF,
                                            score_mbti.GH
                                        ) 
                                    WHERE score_mbti.id = tbl_user.id 
                                    GROUP BY score_mbti.id) AS jawaban_mbti_kekurangan,
                                    (SELECT 
                                        SUM(
                                        IF(
                                            (SELECT 
                                            a.`jawaban` 
                                            FROM
                                            `soal_ketelitian_1` AS a 
                                            WHERE a.id = id_soal) = b.`jawaban`,
                                            1,
                                            0
                                        )
                                        ) AS 'jawaban_bener' 
                                    FROM
                                        `score_ketelitian_1` AS b 
                                    WHERE b.`id` = tbl_user.id) AS HASIL_B,
                                    (SELECT 
                                        SUM(
                                        IF(
                                            (SELECT 
                                            a.`jawaban` 
                                            FROM
                                            `soal_ketelitian_1` AS a 
                                            WHERE a.id = id_soal) = b.`jawaban`,
                                            0,
                                            1
                                        )
                                        ) AS 'jawaban_salah' 
                                    FROM
                                        `score_ketelitian_1` AS b 
                                    WHERE b.`id` = tbl_user.id) AS HASIL_S,
                                    (SELECT 
                                        ROUND(
                                        (
                                            (
                                            SUM(
                                                IF(
                                                (SELECT 
                                                    a.`jawaban` 
                                                FROM
                                                    `soal_ketelitian_1` AS a 
                                                WHERE a.id = id_soal) = b.`jawaban`,
                                                1,
                                                0
                                                )
                                            )
                                            ) / COUNT(b.id) * 100
                                        )
                                        ) AS 'total' 
                                    FROM
                                        `score_ketelitian_1` AS b 
                                    WHERE b.`id` = tbl_user.id) AS TOTAL_KETELITIAN_1,
                                    (SELECT 
                                        COUNT(
                                        IF(a.jawaban_1 = b.jawaban_1, 1, NULL)
                                        ) 
                                    FROM
                                        score_ketelitian_2 AS a 
                                        LEFT JOIN soal_ketelitian_2 AS b 
                                        ON a.id_soal = b.id 
                                    WHERE a.id = tbl_user.id) AS HASIL_JAWABAN_1,
                                    (SELECT 
                                        COUNT(
                                        IF(a.jawaban_2 = b.jawaban_2, 1, NULL)
                                        ) 
                                    FROM
                                        score_ketelitian_2 AS a 
                                        LEFT JOIN soal_ketelitian_2 AS b 
                                        ON a.id_soal = b.id 
                                    WHERE a.id = tbl_user.id) AS HASIL_JAWABAN_2,
                                    
                                    ((SELECT 
                                        COUNT(IF(a.jawaban_1 = b.jawaban_1, 1, NULL)) 
                                    FROM
                                        score_ketelitian_2 AS a 
                                        LEFT JOIN soal_ketelitian_2 AS b 
                                        ON a.id_soal = b.id 
                                    WHERE a.id = tbl_user.id) + 
                                    (SELECT 
                                        COUNT(IF(a.jawaban_2 = b.jawaban_2, 1, NULL)) 
                                    FROM
                                        score_ketelitian_2 AS a 
                                        LEFT JOIN soal_ketelitian_2 AS b 
                                        ON a.id_soal = b.id 
                                    WHERE a.id = tbl_user.id)) AS TOTAL_KETELITIAN_2,
                                    (SELECT 
                                        id_user 
                                    FROM
                                        score_excel 
                                    WHERE id_user = tbl_user.id) AS jawaban_excel 
                                    FROM
                                    (SELECT 
                                        a.*,
                                        b.tanggal_test,
                                        c.di_id,
                                        c.di_foto_pas,
                                        c.di_status_rekomendasi,
                                        d.id_user,
                                        d.nilai,
                                        e.jawaban,
                                        f.status AS status_jadwal,
                                        x.status AS `status_interview` 
                                    FROM
                                        user_kuis a 
                                        LEFT JOIN score_disc b 
                                        ON a.id = b.id 
                                        LEFT JOIN score_excel e 
                                        ON a.`id` = e.`id_user` 
                                        LEFT JOIN data_induk c 
                                        ON a.noktp = c.di_no_ktp 
                                        LEFT JOIN hasil_exel d 
                                        ON a.id = d.id_user 
                                        LEFT JOIN jadwal_interview f 
                                        ON a.id_lamaran = f.id_lamaran 
                                        LEFT JOIN hasil_interview X
                                        ON x.id_lamaran = a.id_lamaran 
                                    WHERE a.password != 'admin' 
                                        and a.`id_lamaran` is null 
                                        AND  a.tanggal_daftar > '2025-02-01'
                                    GROUP BY a.`id` 
                                    order by a.id desc) tbl_user ")->result();
    }
}
