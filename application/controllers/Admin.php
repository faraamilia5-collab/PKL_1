<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(['url', 'form']);
        $this->load->library(['cart', 'session', 'upload', 'form_validation']);
        
        // Proteksi Login
        if (!$this->session->userdata('email')) {
            $this->session->set_flashdata('message', 'Silakan login terlebih dahulu!');
            redirect('auth');
        }
        
        date_default_timezone_set('Asia/Jakarta');
    }

    /**
     * RENDER BAKERY: Versi Premium
     */
    private function _render_bakery($view, $data) {
        $this->load->view('templates/header', $data);
        
        echo '<style>
            #wrapper { display: flex !important; min-height: 100vh; }
            #content-wrapper { display: flex !important; flex-direction: column !important; width: 100% !important; overflow-x: hidden !important; background-color: #f8f9fa; }
            #content { flex: 1 0 auto !important; }
            .bg-coklat-tua { background-color: #4B2C20 !important; }
            .text-coklat { color: #4B2C20 !important; }
            .btn-coklat { background-color: #4B2C20; color: white; border-radius: 10px; }
            .btn-coklat:hover { background-color: #3d241a; color: white; }
        </style>';

        $this->load->view('templates/sidebar', $data);

        echo '<div id="content-wrapper" class="d-flex flex-column">';
        echo '<div id="content">';
        
        $this->load->view('templates/topbar', $data);
        $this->load->view($view, $data);
        
        echo '</div>'; 
        
        $this->load->view('templates/footer');
        echo '</div>'; 
    }

    public function index() {
        $data['title'] = 'Dashboard Admin';
        $data['user'] = $this->db->get_where('users', ['email' => $this->session->userdata('email')])->row_array();
        
        $hari_ini = date('Y-m-d');
        
        $query_kasir = $this->db->select_sum('total_bayar')->like('tgl_penjualan', $hari_ini)->get('penjualan')->row();
        $query_online = $this->db->select_sum('total_bayar')->like('tanggal_bayar', $hari_ini)->get('transaksi')->row();

        $data['pendapatan_hari_ini'] = ($query_kasir->total_bayar ?: 0) + ($query_online->total_bayar ?: 0);
        $data['total_roti'] = $this->db->count_all('roti');
        $data['total_stok'] = $this->db->select_sum('stok')->get('roti')->row()->stok ?: 0;
        $data['total_pelanggan'] = $this->db->count_all('pelanggan');
        
        $this->_render_bakery('admin/index', $data);
    }

    // --- FUNGSI UPDATE STATUS PESANAN (UNTUK TOMBOL CENTANG) ---
    public function update_status_pesanan($id_transaksi, $status) {
        $status_decoded = urldecode($status);
        
        $this->db->set('status', $status_decoded);
        $this->db->where('id_transaksi', $id_transaksi);
        $this->db->update('transaksi');

        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert"> Pesanan #'.$id_transaksi.' berhasil diselesaikan! <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
        redirect('admin/daftar_transaksi');
    }

    // --- FUNGSI UNTUK RINCIAN PESANAN (AJAX) ---
    public function detail_pesanan($id_transaksi) {
        $this->db->select('detail_penjualan.*, roti.nama_roti');
        $this->db->from('detail_penjualan');
        $this->db->join('roti', 'detail_penjualan.id_roti = roti.id_roti');
        $this->db->where('detail_penjualan.id_transaksi', $id_transaksi);
        $data = $this->db->get()->result_array();

        // Mengembalikan data dalam format JSON untuk AJAX
        echo json_encode($data);
    }

    // --- ROLE MANAGEMENT ---
    public function role() {
        $data['title'] = 'Role Management';
        $data['user'] = $this->db->get_where('users', ['email' => $this->session->userdata('email')])->row_array();
        $data['role'] = $this->db->get('user_role')->result_array();

        $this->_render_bakery('admin/role', $data);
    }

    public function roleaccess($role_id) {
        $data['title'] = 'Role Access Management';
        $data['user'] = $this->db->get_where('users', ['email' => $this->session->userdata('email')])->row_array();
        $data['role'] = $this->db->get_where('user_role', ['id' => $role_id])->row_array();

        $this->db->where('id !=', 1);
        $data['menu'] = $this->db->get('user_menu')->result_array();

        $this->_render_bakery('admin/role-access', $data);
    }

    public function changeaccess() {
        $menu_id = $this->input->post('menuId');
        $role_id = $this->input->post('roleId');

        $data = [
            'role_id' => $role_id,
            'menu_id' => $menu_id
        ];

        $result = $this->db->get_where('user_access_menu', $data);

        if ($result->num_rows() < 1) {
            $this->db->insert('user_access_menu', $data);
        } else {
            $this->db->delete('user_access_menu', $data);
        }

        $this->session->set_flashdata('message', 'Akses Menu Berhasil Diubah! 🔐');
    }

    public function editrole() {
        $id = $this->input->post('id');
        $role = $this->input->post('role');

        $this->db->set('role', $role);
        $this->db->where('id', $id);
        $this->db->update('user_role');

        $this->session->set_flashdata('message', 'Role berhasil diperbarui! ✨');
        redirect('admin/role');
    }

    public function hapus_role($id) {
        if ($id == 1) {
            $this->session->set_flashdata('message', 'Role Admin utama tidak boleh dihapus! ❌');
            redirect('admin/role');
        }

        $this->db->where('id', $id);
        $this->db->delete('user_role');

        $this->session->set_flashdata('message', 'Role berhasil dihapus dari sistem. 🗑️');
        redirect('admin/role');
    }

    // --- PROMO ---
    public function promo() {
        $data['title'] = 'Manajemen Promo';
        $data['user'] = $this->db->get_where('users', ['email' => $this->session->userdata('email')])->row_array();
        
        $this->db->order_by('id_promo', 'DESC');
        $data['promos'] = $this->db->get('promo_roti')->result_array();
        
        $this->_render_bakery('admin/promo', $data);
    }

    public function tambah_promo_aksi() {
        $data = [
            'judul_promo' => $this->input->post('judul_promo'),
            'kode_promo'  => $this->input->post('kode_promo'),
            'diskon'      => $this->input->post('diskon')
        ];

        if ($data['judul_promo'] && $data['kode_promo']) {
            $this->db->insert('promo_roti', $data);
            $this->session->set_flashdata('message', 'Promo ' . $data['judul_promo'] . ' sudah aktif! ✨');
        } else {
            $this->session->set_flashdata('message', 'Gagal, data tidak lengkap!');
        }
        redirect('admin/promo');
    }

    public function hapus_promo($id) {
        $this->db->where('id_promo', $id);
        $this->db->delete('promo_roti');
        $this->session->set_flashdata('message', 'Promo berhasil dihapus.');
        redirect('admin/promo');
    }

    // --- PELANGGAN ---
    public function pelanggan() {
        $data['title'] = 'Daftar Pelanggan & User';
        $data['user'] = $this->db->get_where('users', ['email' => $this->session->userdata('email')])->row_array();
        
        $this->db->select('users.id, users.nama, users.email, COUNT(transaksi.id_transaksi) as total_beli');
        $this->db->from('users');
        $this->db->join('transaksi', 'users.id = transaksi.id_user', 'left');
        $this->db->group_by('users.id');
        $data['pelanggan'] = $this->db->get()->result_array();
        
        $this->_render_bakery('admin/pelanggan', $data);
    }

    // --- DATA ROTI ---
    public function data_roti() {
        $data['title'] = 'Data Stok Roti';
        $data['user'] = $this->db->get_where('users', ['email' => $this->session->userdata('email')])->row_array();
        $data['roti'] = $this->db->get('roti')->result_array();
        
        $this->_render_bakery('admin/data_roti', $data);
    }

    // --- TRANSAKSI & LAPORAN ---
    public function daftar_transaksi() {
        $data['title'] = 'Pesanan Online';
        $data['user'] = $this->db->get_where('users', ['email' => $this->session->userdata('email')])->row_array();
        
        $this->db->select('transaksi.*, users.nama AS name'); 
        $this->db->from('transaksi');
        $this->db->join('users', 'transaksi.id_user = users.id', 'left'); 
        $this->db->order_by('tanggal_bayar', 'DESC');
        $data['transaksi_online'] = $this->db->get()->result_array();
        
        $this->_render_bakery('admin/daftar_transaksi', $data);
    }

    public function laporan() {
        $data['title'] = 'Laporan Penjualan';
        $data['user'] = $this->db->get_where('users', ['email' => $this->session->userdata('email')])->row_array();
        
        $this->db->select('transaksi.*, users.nama AS name');
        $this->db->from('transaksi');
        $this->db->join('users', 'transaksi.id_user = users.id', 'left');
        $this->db->order_by('tanggal_bayar', 'DESC');
        $data['laporan'] = $this->db->get()->result_array();

        $this->_render_bakery('admin/laporan', $data);
    }

    public function keuangan() {
        $data['title'] = 'Laporan Keuangan Pemasukan';
        $data['user'] = $this->db->get_where('users', ['email' => $this->session->userdata('email')])->row_array();

        $tgl_mulai = $this->input->get('tgl_mulai');
        $tgl_selesai = $this->input->get('tgl_selesai');

        $this->db->select('transaksi.*, users.nama AS name');
        $this->db->from('transaksi');
        $this->db->join('users', 'transaksi.id_user = users.id', 'left');
        $this->db->where('status', 'Selesai'); 

        if ($tgl_mulai && $tgl_selesai) {
            $this->db->where('tanggal_bayar >=', $tgl_mulai . ' 00:00:00');
            $this->db->where('tanggal_bayar <=', $tgl_selesai . ' 23:59:59');
        }

        $this->db->order_by('tanggal_bayar', 'DESC');
        $data['pemasukan'] = $this->db->get()->result_array();

        // Hitung Total Pemasukan
        $total = 0;
        foreach ($data['pemasukan'] as $p) {
            $total += $p['total_bayar']; 
        }
        $data['total_pemasukan'] = $total; 

        $this->_render_bakery('admin/keuangan', $data);
    }

    public function cetak_struk($id_transaksi) {
        $data['title'] = 'Cetak Struk Pembayaran';
        $data['user'] = $this->db->get_where('users', ['email' => $this->session->userdata('email')])->row_array();

        $this->db->select('transaksi.*, users.nama AS nama_pembeli');
        $this->db->from('transaksi');
        $this->db->join('users', 'transaksi.id_user = users.id', 'left');
        $this->db->where('transaksi.id_transaksi', $id_transaksi);
        $data['transaksi'] = $this->db->get()->row_array();

        $this->db->select('detail_penjualan.*, roti.nama_roti, roti.harga as harga_roti');
        $this->db->from('detail_penjualan');
        $this->db->join('roti', 'detail_penjualan.id_roti = roti.id_roti');
        $this->db->where('detail_penjualan.id_transaksi', $id_transaksi);
        $data['detail'] = $this->db->get()->result_array();

        if (!$data['transaksi']) {
            show_404();
        }

        $this->load->view('admin/cetak_struk', $data);
    }
}