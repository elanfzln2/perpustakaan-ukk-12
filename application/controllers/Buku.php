<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Buku extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->_check_login();
        $this->load->model('Buku_model');
    }

    private function _check_login() {
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'admin') {
            redirect('auth');
        }
    }

    public function index() {
        $data['title'] = 'Kelola Data Buku';
        $data['buku'] = $this->Buku_model->get_all();
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin', $data);
        $this->load->view('admin/buku/index', $data);
        $this->load->view('templates/footer');
    }

    // ==========================================================
    // FUNGSI TAMBAH (Sudah digabung dengan validasi & proses simpan)
    // ==========================================================
    public function tambah() {
        // 1. Aturan Validasi (Wajib diisi)
        $this->form_validation->set_rules('kode_buku', 'Kode Buku', 'required|trim');
        $this->form_validation->set_rules('judul', 'Judul', 'required|trim');
        $this->form_validation->set_rules('pengarang', 'Pengarang', 'required|trim');
        $this->form_validation->set_rules('stok', 'Stok', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            // Jika validasi gagal atau halaman baru dibuka -> Tampilkan Form
            $data['title'] = 'Tambah Buku';
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar_admin', $data);
            $this->load->view('admin/buku/tambah', $data);
            $this->load->view('templates/footer');
        } else {
            // Jika validasi sukses -> Proses Simpan ke Database
            $gambar = 'default.jpg'; 

            // Cek apakah ada file foto yang diunggah
            if (!empty($_FILES['gambar']['name'])) {
                $config['upload_path']   = './uploads/buku/';
                $config['allowed_types'] = 'jpg|jpeg|png';
                $config['max_size']      = 2048; // Maksimal 2MB
                $config['file_name']     = 'Buku_' . time(); 

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('gambar')) {
                    $gbr = $this->upload->data();
                    $gambar = $gbr['file_name'];
                } else {
                    $error = $this->upload->display_errors('','');
                    $this->session->set_flashdata('error', 'Gagal upload gambar: ' . $error);
                    redirect('buku/tambah');
                }
            }

            // Tangkap SEMUA data dari form
            $data_buku = array(
                'kode_buku'    => $this->input->post('kode_buku'),
                'judul'        => $this->input->post('judul'),
                'kategori'     => $this->input->post('kategori'),
                'pengarang'    => $this->input->post('pengarang'),
                'penerbit'     => $this->input->post('penerbit'),
                'tahun_terbit' => $this->input->post('tahun_terbit'),
                'stok'         => $this->input->post('stok'),
                'deskripsi'    => $this->input->post('deskripsi'),
                'gambar'       => $gambar
            );

            // Simpan ke database
            $this->Buku_model->insert($data_buku);
            $this->session->set_flashdata('success', 'Buku baru berhasil ditambahkan ke katalog!');
            redirect('buku');
        }
    }

    public function edit($id) {
        $data['buku'] = $this->Buku_model->get_by_id($id);
        
        if (!$data['buku']) {
            show_404();
        }

        $this->form_validation->set_rules('judul', 'Judul', 'required|trim');
        $this->form_validation->set_rules('pengarang', 'Pengarang', 'required|trim');
        $this->form_validation->set_rules('stok', 'Stok', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Edit Buku';
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar_admin', $data);
            $this->load->view('admin/buku/edit', $data);
            $this->load->view('templates/footer');
        } else {
            // Siapkan data update
            $update_data = array(
                'judul'        => $this->input->post('judul'),
                'pengarang'    => $this->input->post('pengarang'),
                'penerbit'     => $this->input->post('penerbit'),
                'tahun_terbit' => $this->input->post('tahun_terbit'),
                'kategori'     => $this->input->post('kategori'),
                'stok'         => $this->input->post('stok'),
                'deskripsi'    => $this->input->post('deskripsi')
            );

            // Cek upload foto baru
            if (!empty($_FILES['gambar']['name'])) {
                $config['upload_path']   = './uploads/buku/';
                $config['allowed_types'] = 'jpg|jpeg|png';
                $config['max_size']      = 2048;
                $config['file_name']     = 'Buku_' . time();

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('gambar')) {
                    $gbr = $this->upload->data();
                    $update_data['gambar'] = $gbr['file_name']; 
                }
            }

            $this->Buku_model->update($id, $update_data);
            $this->session->set_flashdata('success', 'Buku berhasil diupdate!');
            redirect('buku');
        }
    }

    public function hapus($id) {
        $buku = $this->Buku_model->get_by_id($id);
        
        if (!$buku) {
            show_404();
        }

        $this->Buku_model->delete($id);
        $this->session->set_flashdata('success', 'Buku berhasil dihapus!');
        redirect('buku');
    }
}