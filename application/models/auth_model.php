<?php
defined('BASEPATH') or exit('No direct script access allowed');

class auth_model extends CI_Model
{
    public function get_user($username)
    {
        return $this->db
            ->where('username', $username)
            ->get('user_kuis')
            ->row();
    }

    public function cek_score($id)
    {
        return $this->db
            ->where('id', $id)
            ->get('score')
            ->num_rows() > 0;
    }

    public function total_soal()
    {
        return $this->db
            ->limit(10)
            ->count_all_results('soal');
    }

    public function cek_disc($id)
    {
        return $this->db->where('id', $id)->get('score_disc')->num_rows() > 0;
    }

    public function cek_ketelitian1($id)
    {
        return $this->db->where('id', $id)->get('score_ketelitian_1')->num_rows() > 0;
    }

    public function cek_ketelitian2($id)
    {
        return $this->db->where('id', $id)->get('score_ketelitian_2')->num_rows() > 0;
    }

    public function cek_mbti($id)
    {
        return $this->db->where('id', $id)->get('score_mbti')->num_rows() > 0;
    }

    public function cek_excel($id)
    {
        return $this->db->where('id_user', $id)->get('score_excel')->num_rows() > 0;
    }

    public function logout() {}
}
