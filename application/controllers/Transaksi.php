<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->_check_login();
        $this->load->model('Peminjaman_model');
        $this->load->model('Buku_model');
        $this->load->model('Anggota_model');
        // Load model notifikasi sekalian di sini
        $this->load->model('Notifikasi_model'); 
    }

    private function _check_login() {
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'admin') {
            redirect('auth');
        }
    }

    public function index() {
        $data['title'] = 'Kelola Transaksi';
        $data['transaksi'] = $this->Peminjaman_model->get_all_with_detail();
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin', $data);
        $this->load->view('admin/transaksi/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah() {
        $this->form_validation->set_rules('id_anggota', 'Anggota', 'required');
        $this->form_validation->set_rules('id_buku', 'Buku', 'required');
        $this->form_validation->set_rules('tanggal_pinjam', 'Tanggal Pinjam', 'required');
        $this->form_validation->set_rules('tanggal_kembali', 'Tanggal Kembali', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Tambah Transaksi';
            $data['anggota'] = $this->Anggota_model->get_all();
            $data['buku'] = $this->Buku_model->get_available();
            
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar_admin', $data);
            $this->load->view('admin/transaksi/tambah', $data);
            $this->load->view('templates/footer');
        } else {
            $id_buku = $this->input->post('id_buku');
            $id_anggota = $this->input->post('id_anggota');
            
            // Cek stok buku
            $buku = $this->Buku_model->get_by_id($id_buku);
            if ($buku['stok'] < 1) {
                $this->session->set_flashdata('error', 'Stok buku tidak tersedia!');
                redirect('transaksi/tambah');
            }

            $data = array(
                'id_anggota' => $id_anggota,
                'id_buku' => $id_buku,
                'tanggal_pinjam' => $this->input->post('tanggal_pinjam'),
                'tanggal_kembali' => $this->input->post('tanggal_kembali'),
                'status' => 'dipinjam'
            );

            // Insert transaksi
            $this->Peminjaman_model->insert($data);
            
            // Kurangi stok buku
            $this->Buku_model->update($id_buku, array('stok' => $buku['stok'] - 1));

            // ======================================================
            // 1. KIRIM NOTIFIKASI (SEBELUM REDIRECT)
            // ======================================================
            $judul_buku = isset($buku['judul']) ? $buku['judul'] : 'Buku';
            $tgl_kmbli = date('d M Y', strtotime($this->input->post('tanggal_kembali')));
            
            // Kirim Notif ke Siswa
            $pesan_siswa = "Peminjaman disetujui! Anda meminjam buku '{$judul_buku}'. Harap kembalikan tepat waktu pada {$tgl_kmbli}.";
            $this->Notifikasi_model->buat_notif($id_anggota, 'Peminjaman Baru', $pesan_siswa, 'pinjam');
            
            // Kirim Notif ke Admin (ID 0)
            $pesan_admin = "Siswa (ID: {$id_anggota}) baru saja dipinjamkan buku '{$judul_buku}'.";
            $this->Notifikasi_model->buat_notif(0, 'Transaksi Peminjaman Baru', $pesan_admin, 'pinjam');
            // ======================================================

            // SETELAH NOTIF BERHASIL, BARU REDIRECT
            $this->session->set_flashdata('success', 'Transaksi peminjaman berhasil ditambahkan!');
            redirect('transaksi');
        }
    }

    public function detail($id) {
        $data['title'] = 'Detail Transaksi';
        $data['transaksi'] = $this->Peminjaman_model->get_by_id_with_detail($id);
        
        if (!$data['transaksi']) {
            show_404();
        }
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin', $data);
        $this->load->view('admin/transaksi/detail', $data);
        $this->load->view('templates/footer');
    }

    public function konfirmasi($id_transaksi) {
        $transaksi = $this->Peminjaman_model->get_by_id_with_detail($id_transaksi);
        
        if (!$transaksi) {
            $this->session->set_flashdata('error', 'Data transaksi tidak ditemukan!');
            redirect('transaksi');
        }

        // Siapkan variabel untuk perhitungan denda
        $tgl_batas_kembali = strtotime($transaksi['tanggal_kembali']);
        $tgl_dikembalikan = strtotime(date('Y-m-d')); 
        
        $denda = 0;
        $tarif_denda_per_hari = 1000; 
        
        // Cek keterlambatan
        if ($tgl_dikembalikan > $tgl_batas_kembali) {
            $selisih_detik = $tgl_dikembalikan - $tgl_batas_kembali;
            $selisih_hari = floor($selisih_detik / (60 * 60 * 24)); 
            $denda = $selisih_hari * $tarif_denda_per_hari;
        }
        
        // Update data transaksi
        $data_update = array(
            'status' => 'dikembalikan',
            'tanggal_dikembalikan' => date('Y-m-d'),
            'denda' => $denda
        );
        
        $this->Peminjaman_model->update($id_transaksi, $data_update);
        
        // Kembalikan stok buku (+1)
        $buku = $this->Buku_model->get_by_id($transaksi['id_buku']);
        if($buku) {
            $this->Buku_model->update($transaksi['id_buku'], array('stok' => $buku['stok'] + 1));
        }

        // ======================================================
        // 2. KIRIM NOTIFIKASI PENGEMBALIAN (SEBELUM REDIRECT)
        // ======================================================
        $judul_buku = isset($buku['judul']) ? $buku['judul'] : 'Buku';
        $id_anggota = $transaksi['id_anggota'];
        
        if ($denda > 0) {
            $pesan_notif = "Buku '{$judul_buku}' telah dikembalikan. Anda terlambat dan dikenakan denda sebesar Rp " . number_format($denda, 0, ',', '.') . ".";
            $this->Notifikasi_model->buat_notif($id_anggota, 'Buku Dikembalikan (Denda)', $pesan_notif, 'denda');
            
            // Notif Admin
            $this->Notifikasi_model->buat_notif(0, 'Buku Dikembalikan', "Siswa ID {$id_anggota} mengembalikan buku dengan denda.", 'denda');
            
            $pesan_admin = 'Buku berhasil dikembalikan. Terlambat dan dikenakan denda: Rp ' . number_format($denda, 0, ',', '.');
        } else {
            $pesan_notif = "Terima kasih! Buku '{$judul_buku}' telah berhasil dikembalikan tepat waktu.";
            $this->Notifikasi_model->buat_notif($id_anggota, 'Pengembalian Sukses', $pesan_notif, 'kembali');
            
            // Notif Admin
            $this->Notifikasi_model->buat_notif(0, 'Buku Dikembalikan', "Siswa ID {$id_anggota} mengembalikan buku tepat waktu.", 'kembali');
            
            $pesan_admin = 'Buku berhasil dikembalikan tepat waktu. Tidak ada denda.';
        }
        // ======================================================
        
        $this->session->set_flashdata('success', $pesan_admin);
        redirect('transaksi/detail/' . $id_transaksi);
    }

    public function hapus($id) {
        $transaksi = $this->Peminjaman_model->get_by_id_with_detail($id);
        
        if (!$transaksi) {
            $this->session->set_flashdata('error', 'Data transaksi tidak ditemukan!');
            redirect('transaksi');
        }

        if ($transaksi['status'] == 'dipinjam') {
            $buku = $this->Buku_model->get_by_id($transaksi['id_buku']);
            if($buku) {
                $this->Buku_model->update($transaksi['id_buku'], array('stok' => $buku['stok'] + 1));
            }
        }

        $this->Peminjaman_model->delete($id);
        $this->session->set_flashdata('success', 'Data transaksi berhasil dihapus!');
        redirect('transaksi');
    }

    // ==========================================================
    // FUNGSI BARU: PERSETUJUAN ADMIN
    // ==========================================================
public function setujui($id_transaksi) {
        $transaksi = $this->Peminjaman_model->get_by_id_with_detail($id_transaksi);
        
        // 1. Cek apakah datanya ada di database
        if (!$transaksi) {
            $this->session->set_flashdata('error', 'Transaksi ID: ' . $id_transaksi . ' tidak ditemukan!');
            redirect('transaksi');
        }

        // 2. KODE DETEKTIF: Kita paksa sistem ngasih tahu apa status sebenarnya
        if ($transaksi['status'] != 'pending') {
            $this->session->set_flashdata('error', 'GAGAL: Status transaksi ini di database adalah "<b>' . strtoupper($transaksi['status']) . '</b>", bukan "PENDING". Pastikan tipe data kolom status adalah VARCHAR.');
            redirect('transaksi');
        }

        // Jika lolos (statusnya benar-benar pending), lanjutkan persetujuan
        $buku = $this->Buku_model->get_by_id($transaksi['id_buku']);

        if ($buku['stok'] > 0) {
            $this->Buku_model->update($buku['id'], ['stok' => $buku['stok'] - 1]);

            $this->Peminjaman_model->update($id_transaksi, [
                'status' => 'dipinjam',
                'tanggal_pinjam' => date('Y-m-d')
            ]);

            $judul_buku = htmlspecialchars($buku['judul']);
            $pesan = "Hore! Pinjaman buku '{$judul_buku}' telah disetujui Admin. Silakan ambil bukunya di perpustakaan.";
            $this->Notifikasi_model->buat_notif($transaksi['id_anggota'], 'Pinjaman Disetujui!', $pesan, 'pinjam');

            $this->session->set_flashdata('success', 'Peminjaman berhasil disetujui!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyetujui, stok buku sedang kosong!');
        }

        redirect('transaksi');
    }

}