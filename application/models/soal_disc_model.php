<?php
class Soal_disc_model extends CI_Model
{

    // Nama tabel
    private $table = 'soal_disc';

    // Constructor
    public function __construct()
    {
        parent::__construct();
    }

    // Menampilkan semua data
    public function get_all()
    {
        return $this->db->get($this->table)->result(); // Mengambil semua data dari tabel soal_disc
    }

    // Menambahkan data
    public function insert($data)
    {
        return $this->db->insert($this->table, $data); // Menyimpan data ke tabel soal_disc
    }

    // Mengupdate data berdasarkan ID
    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data); // Update data berdasarkan ID
    }

    // Menghapus data berdasarkan ID
    public function delete($id)
    {
        return $this->db->delete($this->table, ['id' => $id]); // Menghapus data berdasarkan ID
    }

    // Menampilkan data berdasarkan ID
    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, ['id' => $id])->row(); // Mengambil data berdasarkan ID
    }
}
