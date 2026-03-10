<?php

class M_jobs extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        // $this->db2 = $this->load->database("db2", true);
    }


    function getPtk($id)
    {

        $this->db2 = $this->load->database("testing", true);
        return $this->db2->query("SELECT
                                    a.`no_ptk`,
                                    a.`status_atasan`,
                                    a.`status_hrd`,
                                    a.`status_manager`
                                    FROM `absensi_new`.`tbl_karyawan_ptk` AS a 
                                    WHERE a.`no_ptk` ='$id' AND a.`status_atasan` = 1 AND a.`status_hrd` = '1' AND a.`status_manager` = '1'
                                    AND a.`status_pengajuan` = 0
                                ")->row();
    }

    function getjobs()
    {
        return $this->db->query("SELECT
                                    a.*,
                                    b.*
                                FROM recc.jobsconfig a
                                left join jabatan as b on a.jabatan = b.idJabatan
                                WHERE CURDATE() BETWEEN a.start_date AND a.end_date
                                ")->result();
    }
}
