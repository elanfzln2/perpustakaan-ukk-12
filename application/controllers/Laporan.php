<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'admin') {
            redirect('auth');
        }
        $this->load->model('Peminjaman_model');
    }

    public function index() {
        $data['title'] = 'Laporan Transaksi';
        
        // Menangkap data dari form filter
        $tgl_awal = $this->input->post('tgl_awal');
        $tgl_akhir = $this->input->post('tgl_akhir');
        $status = $this->input->post('status') ? $this->input->post('status') : 'semua';

        // Mengirim kembali data filter ke view agar kotak input tidak kosong setelah diklik
        $data['tgl_awal'] = $tgl_awal;
        $data['tgl_akhir'] = $tgl_akhir;
        $data['status'] = $status;

        // Eksekusi filter HANYA JIKA tanggal sudah diisi
        if (!empty($tgl_awal) && !empty($tgl_akhir)) {
            $data['laporan'] = $this->Peminjaman_model->filter_laporan($tgl_awal, $tgl_akhir, $status);
        } else {
            $data['laporan'] = []; // Kosongkan tabel jika belum ada pencarian
        }
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin', $data);
        $this->load->view('admin/laporan/index', $data);
        $this->load->view('templates/footer');
    }

    public function cetak($tgl_awal = '', $tgl_akhir = '', $status = 'semua') {
        if(empty($tgl_awal) || empty($tgl_akhir)){
            show_error('Pilih rentang tanggal terlebih dahulu!');
        }

        $data['tgl_awal'] = $tgl_awal;
        $data['tgl_akhir'] = $tgl_akhir;
        $data['status'] = $status;
        $data['laporan'] = $this->Peminjaman_model->filter_laporan($tgl_awal, $tgl_akhir, $status);

        $this->load->view('admin/laporan/cetak', $data); 
    }
}