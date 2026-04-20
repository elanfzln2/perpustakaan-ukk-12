<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Anggota extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->_check_login();
        $this->load->model('Anggota_model');
    }

    private function _check_login() {
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'admin') {
            redirect('auth');
        }
    }

    public function index() {
        $data['title'] = 'Kelola Data Anggota';
        $data['anggota'] = $this->Anggota_model->get_all();
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin', $data);
        $this->load->view('admin/anggota/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah() {
        $this->form_validation->set_rules('nis', 'NIS', 'required|trim|is_unique[anggota.nis]');
        $this->form_validation->set_rules('nama', 'Nama', 'required|trim');
        $this->form_validation->set_rules('kelas', 'Kelas', 'required|trim');
        // TAMBAHAN: Validasi wajib isi password minimal 6 karakter
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Tambah Anggota';
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar_admin', $data);
            $this->load->view('admin/anggota/tambah', $data);
            $this->load->view('templates/footer');
        } else {
            // 1. Simpan data ke tabel anggota
            $data_anggota = array(
                'nis' => $this->input->post('nis'),
                'nama' => $this->input->post('nama'),
                'kelas' => $this->input->post('kelas'),
                'alamat' => $this->input->post('alamat'),
                'telepon' => $this->input->post('telepon')
            );

            $id_anggota = $this->Anggota_model->insert($data_anggota);

            // 2. Buat akun user untuk anggota (Ambil password dari form)
            $password_input = $this->input->post('password');
            
            $data_user = array(
                'username' => $this->input->post('nis'), // NIS dijadikan username
                'password' => password_hash($password_input, PASSWORD_DEFAULT), // Password di-hash
                'role' => 'siswa',
                'id_anggota' => $id_anggota
            );
            $this->db->insert('users', $data_user);

            // 3. Ubah pesan sukses (hilangkan tulisan siswa123)
            $this->session->set_flashdata('success', 'Anggota dan Akun Login berhasil ditambahkan!');
            redirect('anggota');
        }
    }

    public function edit($id) {
        $data['anggota'] = $this->Anggota_model->get_by_id($id);
        
        if (!$data['anggota']) {
            show_404();
        }

        $this->form_validation->set_rules('nama', 'Nama', 'required|trim');
        $this->form_validation->set_rules('kelas', 'Kelas', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Edit Anggota';
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar_admin', $data);
            $this->load->view('admin/anggota/edit', $data);
            $this->load->view('templates/footer');
        } else {
            $update_data = array(
                'nama' => $this->input->post('nama'),
                'kelas' => $this->input->post('kelas'),
                'alamat' => $this->input->post('alamat'),
                'telepon' => $this->input->post('telepon')
            );

            $this->Anggota_model->update($id, $update_data);
            $this->session->set_flashdata('success', 'Data anggota berhasil diperbarui!');
            redirect('anggota');
        }
    }

    public function hapus($id) {
        $anggota = $this->Anggota_model->get_by_id($id);
        
        if (!$anggota) {
            show_404();
        }

        // Hapus user terkait di tabel users
        $this->db->where('id_anggota', $id);
        $this->db->delete('users');

        // Hapus data asli di tabel anggota
        $this->Anggota_model->delete($id);
        
        $this->session->set_flashdata('success', 'Anggota dan akun terkait berhasil dihapus!');
        redirect('anggota');
    }

        // ====================================================
    // FUNGSI BARU: CETAK KARTU ANGGOTA
    // ====================================================
public function cetak_kartu($id) {
    // Pastikan ini $data['siswa']
    $data['siswa'] = $this->Anggota_model->get_by_id($id);
    
    // Fitur Pengecekan: Kalau data gagal ditarik dari DB, halaman akan menampilkan teks ini
    if (empty($data['siswa'])) {
        die("Waduh! Data siswa dengan ID " . $id . " tidak ditemukan. Cek nama tabel atau kolom ID di Anggota_model!");
    }
    $data['anggota'] = $this->db->get_where('anggota', ['id' => $id])->row_array();

    $this->load->view('admin/anggota/cetak_kartu', $data);
}
}