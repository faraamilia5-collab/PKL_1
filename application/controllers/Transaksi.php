<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('email')) { 
            redirect('auth'); 
        }
    }

    // Halaman Kasir Utama
    public function index() {
        $data['title'] = 'Transaksi Penjualan';
        $data['user'] = $this->db->get_where('users', ['email' => $this->session->userdata('email')])->row_array();
        $data['roti'] = $this->db->get('roti')->result_array();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data); 
        $this->load->view('templates/topbar', $data);
        $this->load->view('transaksi/index', $data);
        $this->load->view('templates/footer');
    }

    // Simpan Transaksi dari Kasir (AJAX)
    public function simpan_transaksi() {
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!empty($data)) {
            $data_penjualan = [
                'tgl_penjualan' => date('Y-m-d H:i:s'),
                'total_bayar'   => $data['total'],
                'nominal_uang'  => $data['bayar'],
                'kembalian'     => $data['kembalian']
            ];

            $this->db->insert('penjualan', $data_penjualan);
            $id_penjualan = $this->db->insert_id(); 
            
            if ($id_penjualan && !empty($data['items'])) {
                foreach ($data['items'] as $item) {
                    $this->db->set('stok', 'stok - ' . (int)$item['qty'], FALSE);
                    $this->db->where('nama_roti', $item['nama']);
                    $this->db->update('roti');
                }
                echo json_encode(['status' => 'success', 'id' => $id_penjualan]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Gagal simpan']);
            }
        }
    }

    // Halaman Laporan Penjualan
    public function laporan() {
        $data['title'] = 'Laporan Penjualan';
        $data['user'] = $this->db->get_where('users', ['email' => $this->session->userdata('email')])->row_array();
        
        // Ambil data riwayat penjualan
        $this->db->order_by('id_penjualan', 'DESC');
        $data['laporan'] = $this->db->get('penjualan')->result_array();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('transaksi/laporan', $data);
        $this->load->view('templates/footer');
    }

    // Halaman Daftar Pelanggan
    public function pelanggan() {
        $data['title'] = 'Data Pelanggan';
        $data['user'] = $this->db->get_where('users', ['email' => $this->session->userdata('email')])->row_array();
        
        // Mengambil data dari tabel pelanggan
        $data['pelanggan'] = $this->db->get('pelanggan')->result_array();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('transaksi/pelanggan', $data);
        $this->load->view('templates/footer');
    }

    // Fungsi Hapus Baris Laporan
    public function hapus_laporan($id) {
        $this->db->where('id_penjualan', $id);
        $this->db->delete('penjualan');
        $this->session->set_flashdata('message', '<div class="alert alert-success">Data transaksi berhasil dihapus!</div>');
        redirect('transaksi/laporan');
    }
}