<?php
class Dashboard extends CI_Controller {
    public function index() {
        // Cek jika belum login, tendang balik ke halaman login
        if(!$this->session->userdata('user')) {
            redirect('auth');
        }
        $this->load->view('dashboard_view');
    }
}