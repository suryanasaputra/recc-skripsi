<?php
defined('BASEPATH') or exit('No direct script access allowed');

class test_model extends CI_Model
{
    public function get_score_disc()
    {
        $sql = "
        SELECT 
            u.id,
            u.nama,

            SUM(jawaban_disc_m='D') AS MOST_D,
            SUM(jawaban_disc_l='D') AS LEAST_D,

            SUM(jawaban_disc_m='I') AS MOST_I,
            SUM(jawaban_disc_l='I') AS LEAST_I,

            SUM(jawaban_disc_m='S') AS MOST_S,
            SUM(jawaban_disc_l='S') AS LEAST_S,

            SUM(jawaban_disc_m='C') AS MOST_C,
            SUM(jawaban_disc_l='C') AS LEAST_C,

            SUM(jawaban_disc_m='0') AS MOST_0,
            SUM(jawaban_disc_l='0') AS LEAST_0

        FROM score_disc s
        JOIN user_pelamar u ON u.id = s.id
        GROUP BY u.id
        ";

        return $this->db->query($sql)->result();
    }
    public function jumlah_soaldisc()
    {
        return $this->db->count_all('soal_disc') / 4;
    }

    public function get_soaldisc()
    {
        return $this->db
            ->from('soal_disc')
            ->order_by('tipe_disc', 'ASC')
            ->get()
            ->result();
    }

    public function simpandisc($id, $post)
    {

        if (!isset($post['tipe_disc'])) return;

        foreach ($post['tipe_disc'] as $i) {

            $data = [
                'id'             => $id,
                'tipe_disc'      => $i,
                'jawaban_disc_m' => $post['jawaban_disc_m'][$i] ?? null,
                'jawaban_disc_l' => $post['jawaban_disc_l'][$i] ?? null
            ];

            $this->db->insert('score_disc', $data);
        }
    }
    public function get_soal_mbti()
    {
        $query = $this->db->query("SELECT a.*,if(b.jawaban = a.jawaban_mbti,'checked','') as checked from (
            SELECT `id`,`deskripsi_mbti_a` as deskripsi_mbti, `jawaban_mbti_a` as jawaban_mbti,`tipe_mbti_a` as tipe_mbti FROM soal_mbti
              UNION ALL
             SELECT `id`,`deskripsi_mbti_b` as deskripsi_mbti, `jawaban_mbti_b` as jawaban_mbti,`tipe_mbti_b` as tipe_mbti FROM soal_mbti
              UNION ALL
             SELECT `id`,`deskripsi_mbti_c` as deskripsi_mbti, `jawaban_mbti_c` as jawaban_mbti,`tipe_mbti_c` as tipe_mbti FROM soal_mbti
              UNION ALL
             SELECT `id`,`deskripsi_mbti_d` as deskripsi_mbti, `jawaban_mbti_d` as jawaban_mbti,`tipe_mbti_d` as tipe_mbti FROM soal_mbti
              UNION ALL
             SELECT `id`,`deskripsi_mbti_e` as deskripsi_mbti, `jawaban_mbti_e` as jawaban_mbti,`tipe_mbti_e` as tipe_mbti FROM soal_mbti
              UNION ALL
             SELECT `id`,`deskripsi_mbti_f` as deskripsi_mbti, `jawaban_mbti_f` as jawaban_mbti,`tipe_mbti_f` as tipe_mbti FROM soal_mbti
              UNION ALL
             SELECT `id`,`deskripsi_mbti_g` as deskripsi_mbti, `jawaban_mbti_g` as jawaban_mbti,`tipe_mbti_g` as tipe_mbti FROM soal_mbti
              UNION ALL
             SELECT `id`,`deskripsi_mbti_h` as deskripsi_mbti, `jawaban_mbti_h` as jawaban_mbti,`tipe_mbti_h` as tipe_mbti FROM soal_mbti ) as a left join score_mbti as b on b.id_soal = a.id and b.tipe_mbti = a.tipe_mbti and b.id = " . $_SESSION['id'] . "
             ORDER BY a.tipe_mbti, a.id;");
        return $query->result_array();
    }

    // Menyimpan hasil MBTI
    public function simpan_hasil_mbti($jawaban)
    {
        foreach ($jawaban as $key => $value) {
            $data = array(
                'id' => $this->session->userdata('id'),
                'id_soal' => $key,
                'jawaban' => $value
            );
            $this->db->replace('score_mbti', $data); // Gunakan replace untuk insert atau update
        }
    }
    public function getSoalKetelitian2($user_id)
    {
        $this->db->select('a.*, b.jawaban_1 as jawab_1, b.jawaban_2 as jawab_2');
        $this->db->from('soal_ketelitian_2 a');
        $this->db->join(
            'score_ketelitian_2 b',
            'a.id = b.id_soal AND b.id = ' . $user_id,
            'left'
        );
        $this->db->order_by('RAND()');
        return $this->db->get()->result();
    }
    public function get_soalketelitian($user_id)
    {
        $this->db->select('a.*, b.jawaban AS jawaban_score');
        $this->db->from('soal_ketelitian_1 a');
        $this->db->join(
            'score_ketelitian_1 b',
            'a.id = b.id_soal AND b.id = ' . $user_id,
            'left'
        );
        $this->db->order_by('RAND()');

        return $this->db->get()->result();
    }

    public function simpan_jawaban($user_id, $post)
    {
        foreach ($post as $key => $val) {
            if (strpos($key, 'jawaban') !== false) {
                $id_soal = str_replace('jawaban', '', $key);

                $this->db->replace('score_ketelitian_1', [
                    'id' => $user_id,
                    'id_soal' => $id_soal,
                    'jawaban' => $val
                ]);
            }
        }
    }

    public function ketelitian2_get_all_soal()
    {
        $query = $this->db->get('soal_ketelitian_2');
        return $query->result();
    }




    // Mendapatkan semua soal diskusi
    public function get_all_soal()
    {
        $query = $this->db->get('soal_disc');
        return $query->result();
    }

    // Menambahkan soal diskusi baru
    public function insert_soal($data)
    {
        return $this->db->insert('soal_disc', $data);
    }

    // Mengambil soal berdasarkan ID
    public function get_soal_by_id($id)
    {
        $query = $this->db->get_where('soal_disc', array('id' => $id));
        return $query->row();
    }

    // Memperbarui soal diskusi
    public function update_soal($id, $data)
    {
        return $this->db->update('soal_disc', $data, array('id' => $id));
    }

    // Menghapus soal diskusi
    public function delete_soal($id)
    {
        return $this->db->delete('soal_disc', array('id' => $id));
    }
}
