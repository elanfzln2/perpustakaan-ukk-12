<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Landing extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Buku_model');
    }

    public function index() {
        $data['title'] = 'Katalog Publik - Perpustakaan';
        
        // Mengambil 8 buku terbaru untuk dipajang di halaman depan
        $data['buku'] = $this->db->order_by('id', 'DESC')->limit(8)->get('buku')->result_array();
        
        // Kita load view khusus landing page (tanpa sidebar)
        $this->load->view('landing/index', $data);
    }
}