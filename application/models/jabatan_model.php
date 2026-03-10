<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Jabatan_model extends CI_Model
{

    private $table = 'jabatan';

    public function get_all()
    {
        return $this->db->get($this->table)->result();
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data)
    {
        return $this->db->where('idJabatan', $id)
            ->update($this->table, $data);
    }

    public function delete($id)
    {
        return $this->db->where('idJabatan', $id)
            ->delete($this->table);
    }
}
