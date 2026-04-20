<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->_check_login();
        // Memuat semua model yang dibutuhkan
        $this->load->model('Buku_model');
        $this->load->model('Anggota_model');
        $this->load->model('Peminjaman_model');
        // Sekalian load model notifikasi di sini
        $this->load->model('Notifikasi_model');
    }

    private function _check_login() {
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'admin') {
            redirect('auth');
        }
    }

    public function index() {
        $data['title'] = 'Dashboard Admin';
        
        // ==========================================================
        // 1. DATA UNTUK KOTAK STATISTIK
        // ==========================================================
        $data['total_buku'] = $this->Buku_model->count_all();
        $data['total_anggota'] = $this->Anggota_model->count_all();
        $data['total_peminjaman'] = $this->Peminjaman_model->count_active();
        
        // ==========================================================
        // 2. DATA UNTUK TABEL TRANSAKSI TERBARU
        // ==========================================================
        $data['peminjaman_terbaru'] = $this->Peminjaman_model->get_recent(5);
        
        // ==========================================================
        // 3. TAMBAHAN MESIN PENGGERAK GRAFIK TRANSAKSI (6 Bulan)
        // ==========================================================
        $statistik_db = $this->Peminjaman_model->get_statistik_semua_transaksi();
        
        $labels = [];
        $totals = [];
        $bulan_indo = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];

        // Looping otomatis 6 bulan mundur dari bulan ini
        for ($i = 5; $i >= 0; $i--) {
            $tahun_bulan = date('Y-m', strtotime("-$i months")); 
            $index_bulan = (int)date('m', strtotime("-$i months")) - 1; 
            
            $labels[] = $bulan_indo[$index_bulan]; 
            
            $jml = 0;
            if (!empty($statistik_db)) {
                foreach ($statistik_db as $s) {
                    if ($s['bulan'] == $tahun_bulan) {
                        $jml = (int)$s['total']; 
                        break;
                    }
                }
            }
            $totals[] = $jml;
        }

        // Membungkus data transaksi ke JSON
        $data['grafik_label'] = json_encode($labels);
        $data['grafik_data'] = json_encode($totals);

        // ==========================================================
        // 4. TAMBAHAN MESIN PENGGERAK GRAFIK KATEGORI BUKU
        // ==========================================================
        $statistik_buku = $this->Buku_model->get_statistik_kategori();

        $kategori_label = [];
        $kategori_data = [];

        // Cek apakah datanya ada (tidak error/kosong)
        if (!empty($statistik_buku)) {
            foreach ($statistik_buku as $row) {
                $kategori_label[] = empty($row['kategori']) ? 'Tidak Ada Kategori' : $row['kategori'];
                $kategori_data[]  = (int) $row['total'];
            }
        }

        // JIKA DATA KOSONG 
        if (empty($kategori_data)) {
            $kategori_label = ['Belum Ada Buku'];
            $kategori_data  = [1]; 
        }

        // Membungkus data buku ke JSON
        $data['grafik_buku_label'] = json_encode($kategori_label);
        $data['grafik_buku_data']  = json_encode($kategori_data);

        // ==========================================================
        // 5. INI DIA MESIN NOTIFIKASI ADMIN YANG HILANG!
        // ==========================================================
        // Hitung notif yang belum dibaca (0 = Admin)
        $data['unread_notif'] = $this->Notifikasi_model->hitung_unread(0); 
        // Ambil 5 pesan terbaru untuk bubble chat
        $data['list_notif']   = $this->Notifikasi_model->get_notif_user(0, 5); 

        // ==========================================================
        // 6. LOAD KE VIEW
        // ==========================================================
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin', $data);
        $this->load->view('admin/dashboard', $data);
        $this->load->view('templates/footer');
    }
    
}