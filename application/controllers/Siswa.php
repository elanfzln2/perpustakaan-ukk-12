<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Siswa extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->_check_login();
        $this->load->model('Buku_model');
        $this->load->model('Peminjaman_model');
        $this->load->model('Anggota_model');
        // Load model notifikasi sekalian di sini biar aman
        $this->load->model('Notifikasi_model'); 
    }

    private function _check_login() {
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'siswa') {
            redirect('auth');
        }
    }

    public function index() {
        // Ambil ID Anggota dari session
        $id_anggota = $this->session->userdata('id_anggota');
        $data['title'] = 'Dashboard Siswa';

        // 1. AMBIL DATA PROFIL SISWA
        $data['anggota'] = $this->db->get_where('anggota', ['id' => $id_anggota])->row_array();

        // 2. AMBIL DATA KOTAK STATISTIK
        $this->db->where('id_anggota', $id_anggota);
        $data['total_pinjaman'] = $this->db->count_all_results('peminjaman');

        $this->db->where('id_anggota', $id_anggota);
        $this->db->where('status', 'dipinjam');
        $data['pinjaman_aktif'] = $this->db->count_all_results('peminjaman');

        // 3. AMBIL DATA TABEL RIWAYAT TERBARU (5 transaksi terakhir)
        $this->db->select('*');
        $this->db->from('peminjaman');
        $this->db->where('id_anggota', $id_anggota);
        $this->db->order_by('tanggal_pinjam', 'DESC');
        $this->db->limit(5); 
        $data['riwayat_terbaru'] = $this->db->get()->result_array();

        // ==========================================================
        // 4. MESIN NOTIFIKASI KHUSUS SISWA
        // ==========================================================
        // Hitung notif yang belum dibaca khusus untuk siswa ini
        $data['unread_notif'] = $this->Notifikasi_model->hitung_unread($id_anggota); 
        // Ambil 5 notifikasi terbaru untuk dropdown
        $data['list_notif']   = $this->Notifikasi_model->get_notif_user($id_anggota, 5); 
        // ==========================================================

        // ==========================================================
        // 5. MESIN PENGGERAK GRAFIK (6 Bulan Terakhir)
        // ==========================================================
        $statistik_db = $this->Peminjaman_model->get_statistik_baca_siswa($id_anggota);
        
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

        // BUNGKUS JADI JSON AGAR BISA DIBACA JAVASCRIPT
        $data['grafik_label'] = json_encode($labels);
        $data['grafik_data'] = json_encode($totals);

        // ==========================================================
        // 6. LOAD KE VIEW (HANYA SATU KALI SAJA)
        // ==========================================================
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_siswa', $data); // Panggil sidebar yang benar
        $this->load->view('siswa/dashboard', $data); 
        $this->load->view('templates/footer');
    }

    // ==========================================================
    // FUNGSI UNTUK SISWA MENGAJUKAN PINJAMAN BUKU
    // ==========================================================
    public function ajukan_pinjaman($id_buku) {
        $id_anggota = $this->session->userdata('id_anggota');
        $buku = $this->Buku_model->get_by_id($id_buku);

        if($buku['stok'] > 0) {
            // 1. Simpan Transaksi (Pending)
            $data = [
                'id_anggota' => $id_anggota,
                'id_buku' => $id_buku,
                'tanggal_pinjam' => date('Y-m-d'),
                'tanggal_kembali' => date('Y-m-d', strtotime('+7 days')),
                'status' => 'pending'
            ];
            $this->Peminjaman_model->insert($data);
            $id_transaksi = $this->db->insert_id(); 

            // 2. Siapkan Notifikasi Admin
            $nama_siswa = $this->session->userdata('nama') ? $this->session->userdata('nama') : 'Siswa';
            $judul_buku = isset($buku['judul']) ? $buku['judul'] : 'Buku';
            $link_setujui = base_url('transaksi/setujui/' . $id_transaksi);

            $pesan_admin = "Siswa <b>{$nama_siswa}</b> mengajukan pinjaman buku '{$judul_buku}'.<br><a href='{$link_setujui}' class='btn btn-sm btn-success mt-2' style='padding: 2px 8px; font-size: 11px;'><i class='bi bi-check-circle me-1'></i>Setujui Sekarang</a>";

            // 3. JURUS DETEKSI ERROR: Kita paksa sistem ngaku kalau gagal
            $simpan = $this->Notifikasi_model->buat_notif(0, 'Permintaan Pinjaman Baru', $pesan_admin, 'sistem');
            
            if(!$simpan) {
                // Layar akan jadi putih dan menampilkan pesan ini jika gagal masuk database
                die("CRASH! Notifikasi gagal disimpan. Cek struktur tabel notifikasi kamu.");
            }

            $this->session->set_flashdata('success', 'Permintaan terkirim! Menunggu persetujuan Admin.');
        } else {
            $this->session->set_flashdata('error', 'Maaf, stok buku sedang kosong.');
        }
        
        // Sesuaikan 'siswa' ini dengan nama fungsi untuk kembali ke halaman daftar bukumu
        redirect('siswa'); 
    }

public function update_profil() {
        // 1. Ambil ID dari session (Gunakan 'id' atau 'id_anggota' sesuai yang kamu pakai saat buat login)
        $id_siswa = $this->session->userdata('id'); 

        // 2. Tangkap data dari form modal profil
        $nama    = $this->input->post('nama');
        $kelas   = $this->input->post('kelas');
        $telepon = $this->input->post('telepon');
        $alamat  = $this->input->post('alamat');

        // 3. Bungkus ke dalam array untuk database
        // PERBAIKAN: Sekarang menggunakan nama kolom 'telepon', persis seperti di phpMyAdmin kamu!
        $data_update = array(
            'nama'    => $nama,
            'kelas'   => $kelas,
            'telepon' => $telepon, 
            'alamat'  => $alamat
        );

        // 4. Eksekusi update ke tabel anggota
        $this->db->where('id', $id_siswa);
        $this->db->update('anggota', $data_update);

        // 5. (Opsional) Update session nama agar otomatis berubah di pojok kanan atas
        $this->session->set_userdata('nama', $nama);

        // 6. Tampilkan notifikasi sukses
        $this->session->set_flashdata('success', 'Hore! Data profil berhasil diperbarui.');
        
        // Kembali ke halaman profil
        redirect('peminjaman/profil'); 

        // 4. Update ke database (Tabel anggota)
        $this->db->where('id', $id_siswa);
        $this->db->update('anggota', $data_update);

        // 5. (Opsional) Update session nama agar tulisan nama di pojok kanan atas ikut berubah tanpa harus relogin
        $this->session->set_userdata('nama', $nama);

        // 6. Tampilkan notifikasi sukses hijau yang sudah kamu buat, lalu kembali ke halaman profil
        $this->session->set_flashdata('success', 'Hore! Data profil berhasil diperbarui.');
        
        // Sesuaikan 'peminjaman/profil' dengan rute halaman profil kamu
        redirect('peminjaman/profil'); 
    }
}