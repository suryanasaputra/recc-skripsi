<?php
class M_user extends CI_Model
{

    // Fungsi untuk mengambil data profil pengguna
    public function get_user_profile($user_id)
    {
        $this->db->select("
                        b.`namaLengkap`,
                        b.`tempatLahir`,
                        b.`tanggalLahir`,
                        b.`jenisKelamin`,
                        b.`statusPernikahan`,
                        b.`alamat`,
                        b.`telepon`,
                        b.`email`,
                        b.`namaAyah`,
                        b.`namaIbu`,
                        b.`alamatAyah`,
                        b.`alamatIbu`,
                        b.`pasangan`,
                        b.`pekerjaanPasangan`,
                        b.`pendidikanPasangan`,
                        b.`created_at`,
                        b.`pekerjaanAyah`,
                        b.`pekerjaanIbu`,
                        c.`id_user`,
                        c.`namaLengkap` AS 'namaLengkapDetail',
                        c.`tempatLahir` AS 'tempatLahirDetail',
                        c.`tanggalLahir` AS 'tanggalLahirDetail',
                        c.`pendidikanPekerjaan`,
                        c.`statusdata`,
                        c.`createdAt`,
                        d.`id_user` AS 'id_userPendidikan',
                        d.`tingkat`,
                        d.`nama_sekolah`,
                        d.`tempat_kota`,
                        d.`jurusan`,
                        d.`mulai`,
                        d.`selesai`,
                        d.`created_at` AS 'createdAtPendidikan',
                        e.`id_user` AS 'id_userPengalaman',
                        e.`nama_lembaga`,
                        e.`alamat`,
                        e.`telepon`,
                        e.`jenis_usaha`,
                        e.`jumlah_karyawan`,
                        e.`jabatan`,
                        e.`mulai` AS 'mulaiPengalaman',
                        e.`berakhir`,
                        e.`nama_atasan`,
                        e.`nama_direktur`,
                        e.`alasan_berhenti`,
                        e.`gaji`,
                        e.`created_at` AS 'createdAtPengalaman',
                        lamaran.*
                        ");
        $this->db->from('recc.user_pelamar AS a');
        $this->db->join('datadiri AS b', 'a.id = b.id_user', 'left');
        $this->db->join('datadetail AS c', 'a.id = c.id_user', 'left');
        $this->db->join('pendidikan_formal AS d', 'a.id = d.id_user', 'left');
        $this->db->join('riwayatpengalaman AS e', 'a.id = e.id_user', 'left');
        $this->db->join('lamaran AS lamaran', 'a.id = lamaran.id_user', 'left');
        $this->db->where('a.id', $user_id);

        $query = $this->db->get();
        return $query->row(); // Mengambil data dalam bentuk array
    }

    public function update_user_profile($user_id, $data)
    {
        $this->db->where('id_user', $user_id);
        $this->db->update('datadiri', $data['datadiri']);  // Update tabel datadiri

        $this->db->where('id_user', $user_id);
        $this->db->update('datadetail', $data['datadetail']);  // Update tabel datadetail

        $this->db->where('id_user', $user_id);
        $this->db->update('pendidikan_formal', $data['pendidikan_formal']);  // Update tabel pendidikan_formal

        $this->db->where('id_user', $user_id);
        $this->db->update('riwayatpengalaman', $data['riwayatpengalaman']);  // Update tabel riwayatpengalaman

        return true;
    }

    public function insert_datadiri($data)
    {
        $this->db->insert('datadiri', $data);
        return $this->db->insert_id(); // return inserted ID
    }

    // Insert batch data detail
    public function insert_batch_datadetail($data)
    {
        $this->db->insert_batch('datadetail', $data);
    }

    // Insert batch pendidikan
    public function insert_batch_pendidikan($data)
    {
        $this->db->insert_batch('pendidikan', $data);
    }

    public function verify($token)
    {
        $id = $_SESSION['id'];
        return $this->db->query("SELECT
                                    `id`,
                                    `tanggal_pelamar`,
                                    `id_user`,
                                    `posisi`,
                                    `keterangan`,
                                    `nilai_cv`,
                                    `nilai_validasi`,
                                    `status_lamaran`,
                                    `submit_date`,
                                    `tokenPsikotest`
                                    FROM `recc`.`lamaran` AS a 
                                    WHERE a.`id_user` = $id AND a.`tokenPsikotest` = '$token'")->row();
    }
    public function gethistory()
    {
        $id = $_SESSION['id'];
        return $this->db->query("SELECT
                                    a.*,
                                    b.*
                                FROM `recc`.`user_pelamar` AS a 
                                LEFT JOIN `lamaran` AS b ON a.`id` = b.`id_user`
                                WHERE a.`id` = '$id'
                                ")->result();
    }


    public function get_users()
    {
        $query = $this->db->get('user');
        return $query->result();
    }

    // Menambahkan pengguna baru
    public function insert_user($data)
    {
        return $this->db->insert('user', $data);
    }

    // Mengambil pengguna berdasarkan ID
    public function get_user_by_id($id)
    {
        $query = $this->db->get_where('user', array('id_user' => $id));
        return $query->row();
    }

    // Memperbarui data pengguna
    public function update_user($id, $data)
    {
        return $this->db->update('user', $data, array('id_user' => $id));
    }

    // Menghapus pengguna
    public function delete_user($id)
    {
        return $this->db->delete('user', array('id_user' => $id));
    }

    public function ketelitian_get_all_soal()
    {
        $query = $this->db->get('soal_ketelitian_1');
        return $query->result();
    }

    // Menambahkan soal ketelitian baru
    public function ketelitian_insert_soal($data)
    {
        return $this->db->insert('soal_ketelitian_1', $data);
    }

    // Mengambil soal ketelitian berdasarkan ID
    public function ketelitian_get_soal_by_id($id)
    {
        $query = $this->db->get_where('soal_ketelitian_1', array('id' => $id));
        return $query->row();
    }

    // Memperbarui soal ketelitian
    public function ketelitian_update_soal($id, $data)
    {
        return $this->db->update('soal_ketelitian_1', $data, array('id' => $id));
    }

    // Menghapus soal ketelitian
    public function ketelitian_delete_soal($id)
    {
        return $this->db->delete('soal_ketelitian_1', array('id' => $id));
    }
}
