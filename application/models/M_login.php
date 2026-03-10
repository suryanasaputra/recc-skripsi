<?php

class m_login extends CI_Model
{
	function cek_login($table, $where)
	{
		return $this->db->get_where($table, $where);
	}
	function validproses($token, $email)
	{
		return $this->db->get_where('user_pelamar', ['email' => $email]);
	}
}
