<?php
class M_psikotest extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        // $this->db2 = $this->load->database("db2", true);
    }

    function getkesimpulanpsi($id)
    {

        return $this->db->query("SELECT
                `intId`,
                `strCode`,
                `strName`,
                `strDescription`,
                `strStrengths`,
                `strJobsrecc`
            FROM `companyprofile`.`discconfig` AS a 
            WHERE  a.`strCode` = '$id'
            LIMIT 1
            ")->row();
    }
}
