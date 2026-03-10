<?php
class M_notifikasi extends CI_Model
{

    public function get_unread()
    {
        return $this->db->where('is_read', 0)->get('notifikasi')->result();
    }

    public function mark_as_read($id)
    {
        $this->db->where('id', $id)->update('notifikasi', ['is_read' => 1]);
    }
}
