<?php

class M_dashboard extends CI_Model
{
    function getCountPelamar($start = null, $end = null)
    {


        return $this->db->query("SELECT
                            COUNT(a.`id`) AS jumlahpelamar
                            FROM `companyprofile`.`user_pelamar` AS a
                            INNER JOIN `lamaran` AS b ON a.`id` = b.`id_user`
                            WHERE DATE(b.`submit_date`) BETWEEN DATE_SUB(CURDATE(), INTERVAL 7 DAY) AND CURDATE();
                            ")->row();
    }
    function getCountPsikotest($start = null, $end = null)
    {


        return $this->db->query("SELECT
                                    COUNT(a.`id`) psikotest
                                    FROM `companyprofile`.`user_kuis` AS a 
                                    WHERE DATE(a.`tanggal_user`) BETWEEN DATE_SUB(CURDATE(), INTERVAL 7 DAY) AND CURDATE()
                                    ")->row();
    }
    function getCountinterview($start = null, $end = null)
    {


        return $this->db->query("SELECT
                                    COUNT(a.`id`) AS 'jumlahinterview'
                                    FROM `companyprofile`.`hasil_interview` AS a 
                                    WHERE DATE(a.`tanggal`) BETWEEN DATE_SUB(CURDATE(), INTERVAL 7 DAY) AND CURDATE()
                                    ")->row();
    }
    function getCounthasilInterview($start = null, $end = null)
    {


        return $this->db->query("SELECT
                                    COUNT(a.`id`) AS 'jumlahinterview'
                                    FROM `companyprofile`.`hasil_interview` AS a 
                                    WHERE DATE(a.`tanggal`) BETWEEN DATE_SUB(CURDATE(), INTERVAL 7 DAY) AND CURDATE()
                                    ")->row();
    }
}
