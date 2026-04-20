<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Peminjaman_model extends CI_Model {

    private $table = 'peminjaman';

    public function get_all() {
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get($this->table)->result_array();
    }

    public function get_all_with_detail() {
        $this->db->select('peminjaman.*, buku.judul, buku.kode_buku, anggota.nama, anggota.nis');
        $this->db->from($this->table);
        $this->db->join('buku', 'buku.id = peminjaman.id_buku');
        $this->db->join('anggota', 'anggota.id = peminjaman.id_anggota');
        $this->db->order_by('peminjaman.created_at', 'DESC');
        return $this->db->get()->result_array();
    }

    public function get_by_id($id) {
        $this->db->where('id', $id);
        return $this->db->get($this->table)->row_array();
    }

    public function get_by_id_with_detail($id) {
        $this->db->select('peminjaman.*, buku.judul, buku.kode_buku, buku.pengarang, anggota.nama, anggota.nis, anggota.kelas');
        $this->db->from($this->table);
        $this->db->join('buku', 'buku.id = peminjaman.id_buku');
        $this->db->join('anggota', 'anggota.id = peminjaman.id_anggota');
        $this->db->where('peminjaman.id', $id);
        return $this->db->get()->row_array();
    }

    public function get_by_anggota($id_anggota, $limit = null) {
        $this->db->where('id_anggota', $id_anggota);
        $this->db->order_by('created_at', 'DESC');
        if ($limit) {
            $this->db->limit($limit);
        }
        return $this->db->get($this->table)->result_array();
    }

    public function get_by_anggota_with_detail($id_anggota) {
        $this->db->select('peminjaman.*, buku.judul, buku.kode_buku, buku.pengarang');
        $this->db->from($this->table);
        $this->db->join('buku', 'buku.id = peminjaman.id_buku');
        $this->db->where('peminjaman.id_anggota', $id_anggota);
        $this->db->order_by('peminjaman.created_at', 'DESC');
        return $this->db->get()->result_array();
    }

    public function get_recent($limit = 5) {
        $this->db->select('peminjaman.*, buku.judul, anggota.nama');
        $this->db->from($this->table);
        $this->db->join('buku', 'buku.id = peminjaman.id_buku');
        $this->db->join('anggota', 'anggota.id = peminjaman.id_anggota');
        $this->db->order_by('peminjaman.created_at', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result_array();
    }

    public function check_existing($id_anggota, $id_buku) {
        $this->db->where('id_anggota', $id_anggota);
        $this->db->where('id_buku', $id_buku);
        $this->db->where('status', 'dipinjam');
        return $this->db->get($this->table)->row_array();
    }

    public function insert($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }

    public function count_all() {
        return $this->db->count_all($this->table);
    }

    public function count_active() {
        $this->db->where('status', 'dipinjam');
        return $this->db->count_all_results($this->table);
    }

    public function count_by_anggota($id_anggota) {
        $this->db->where('id_anggota', $id_anggota);
        return $this->db->count_all_results($this->table);
    }

    public function count_active_by_anggota($id_anggota) {
        $this->db->where('id_anggota', $id_anggota);
        $this->db->where('status', 'dipinjam');
        return $this->db->count_all_results($this->table);
    }
    

// ====================================================
    // FUNGSI UNTUK FITUR LAPORAN (SUDAH DIPERBAIKI WAKTUNYA)
    // ====================================================
    public function filter_laporan($tgl_awal, $tgl_akhir, $status) {
        $this->db->select('peminjaman.*, anggota.nama, anggota.nis, buku.judul, buku.kode_buku');
        $this->db->from('peminjaman');
        $this->db->join('anggota', 'anggota.id = peminjaman.id_anggota', 'left');
        $this->db->join('buku', 'buku.id = peminjaman.id_buku', 'left');

        // Filter Tanggal (Dikunci dari jam 00:00 sampai 23:59)
        if (!empty($tgl_awal) && !empty($tgl_akhir)) {
            $this->db->where('tanggal_pinjam >=', $tgl_awal . ' 00:00:00');
            $this->db->where('tanggal_pinjam <=', $tgl_akhir . ' 23:59:59');
        }

        // Filter Status
        if ($status != 'semua' && !empty($status)) {
            $this->db->where('peminjaman.status', $status);
        }

        $this->db->order_by('tanggal_pinjam', 'DESC');
        return $this->db->get()->result_array();
    }

    // ====================================================
    // FUNGSI BARU: UPDATE DATA PROFIL SISWA
    // ====================================================
    public function update_profil() {
        $id_anggota = $this->session->userdata('id_anggota');

        // Tangkap data dari form (NIS sengaja tidak ikut karena tidak boleh diubah)
        $data = array(
            'nama'    => $this->input->post('nama'),
            'kelas'   => $this->input->post('kelas'),
            'telepon' => $this->input->post('telepon'),
            'alamat'  => $this->input->post('alamat')
        );

        // Update data ke database
        $this->db->where('id', $id_anggota);
        $this->db->update('anggota', $data);

        // Update nama di session juga biar langsung berubah di pojok kanan atas layar!
        $this->session->set_userdata('nama', $data['nama']);

        // Set pesan sukses dan kembalikan ke halaman profil
        $this->session->set_flashdata('success', 'Hore! Data profilmu berhasil diperbarui.');
        redirect('peminjaman/profil');
    }

    // ====================================================
    // FUNGSI UNTUK GRAFIK DASHBOARD ADMIN (Semua Transaksi)
    // ====================================================
    public function get_statistik_semua_transaksi() {
        $this->db->select("DATE_FORMAT(tanggal_pinjam, '%Y-%m') as bulan, COUNT(id) as total");
        $this->db->from('peminjaman');
        $this->db->where('tanggal_pinjam >=', date('Y-m-01', strtotime('-5 months')));
        $this->db->group_by('bulan');
        $this->db->order_by('bulan', 'ASC');
        return $this->db->get()->result_array();
    }
    
    // ====================================================
    // FUNGSI UNTUK GRAFIK DASHBOARD (6 BULAN TERAKHIR)
    // ====================================================
    public function get_statistik_baca_siswa($id_anggota) {
        $this->db->select("DATE_FORMAT(tanggal_pinjam, '%Y-%m') as bulan, COUNT(id) as total");
        $this->db->from('peminjaman');
        $this->db->where('id_anggota', $id_anggota);
        // Ambil data mulai dari 5 bulan ke belakang hingga bulan ini (Total 6 bulan)
        $this->db->where('tanggal_pinjam >=', date('Y-m-01', strtotime('-5 months')));
        $this->db->group_by('bulan');
        $this->db->order_by('bulan', 'ASC');
        return $this->db->get()->result_array();
    }
}