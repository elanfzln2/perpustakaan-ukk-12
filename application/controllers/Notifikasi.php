<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notifikasi extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Pastikan user sudah login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        $this->load->model('Notifikasi_model');
    }

    public function index() {
        $data['title'] = 'Pusat Notifikasi';
        
        // Deteksi siapa yang sedang login
        $role = $this->session->userdata('role');
        // Jika admin, id_user-nya 0. Jika siswa, ambil id_anggota dari session
        $id_user = ($role == 'admin') ? 0 : $this->session->userdata('id_anggota');

        // 1. Ambil data notifikasi
        $data['notifikasi'] = $this->Notifikasi_model->get_notif_user($id_user, 50); // Menampilkan maksimal 50 notif

        // 2. Tandai semua notifikasi menjadi "sudah dibaca" saat halaman ini dibuka
        $this->Notifikasi_model->tandai_dibaca($id_user);

        // 3. Load View
        $this->load->view('templates/header', $data);
        
        // Tampilkan sidebar sesuai role yang tepat
        if ($role == 'admin') {
            $this->load->view('templates/sidebar_admin', $data);
        } else {
            // INI YANG TADI BIKIN ERROR (Sekarang sudah memanggil sidebar_siswa)
            $this->load->view('templates/sidebar_siswa', $data); 
        }
        
        $this->load->view('notifikasi/index', $data);
        $this->load->view('templates/footer');
    }
}