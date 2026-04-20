<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notifikasi_model extends CI_Model {

    public function buat_notif($id_user, $judul, $pesan, $jenis) {
        $data = [
            'id_user' => $id_user,
            'judul'   => $judul,
            'pesan'   => $pesan,
            'jenis'   => $jenis
        ];
        return $this->db->insert('notifikasi', $data);
    }

    public function get_notif_user($id_user, $limit = 5) {
        $this->db->where('id_user', $id_user);
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit);
        return $this->db->get('notifikasi')->result_array();
    }

    public function hitung_unread($id_user) {
        $this->db->where('id_user', $id_user);
        $this->db->where('is_read', 0);
        return $this->db->count_all_results('notifikasi');
    }

    public function tandai_dibaca($id_user) {
        $this->db->where('id_user', $id_user);
        $this->db->where('is_read', 0);
        $this->db->update('notifikasi', ['is_read' => 1]);
    }
}