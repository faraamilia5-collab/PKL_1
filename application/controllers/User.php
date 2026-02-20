<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->library('upload');
        date_default_timezone_set('Asia/Jakarta');
    }

    public function index()
    {
        $data['title'] = 'Beranda';
        $data['user'] = $this->db->get_where('users', ['email' => $this->session->userdata('email')])->row_array();
        $data['daftar_promo'] = $this->db->get('promo_roti')->result_array();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('user/home', $data); 
        $this->load->view('templates/footer');
    }

    public function katalog()
    {
        $data['title'] = 'Katalog Roti';
        $data['user'] = $this->db->get_where('users', ['email' => $this->session->userdata('email')])->row_array();
        $data['daftar_promo'] = $this->db->get('promo_roti')->result_array();

        $keyword = $this->input->post('keyword', true);
        if ($keyword) {
            $this->db->like('nama_roti', $keyword);
        }
        $data['roti'] = $this->db->get('roti')->result_array();
        $data['keranjang'] = $this->get_keranjang_user($data['user']['id']);

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('user/katalog', $data);
        $this->load->view('templates/footer');
    }

    private function get_keranjang_user($id_user)
    {
        $this->db->select('keranjang.*, roti.nama_roti, roti.harga, roti.image');
        $this->db->from('keranjang');
        $this->db->join('roti', 'roti.id_roti = keranjang.id_roti');
        $this->db->where('keranjang.id_user', $id_user);
        return $this->db->get()->result_array();
    }

    public function tambah_keranjang($id_roti)
    {
        $roti = $this->db->get_where('roti', ['id_roti' => $id_roti])->row_array();
        $user = $this->db->get_where('users', ['email' => $this->session->userdata('email')])->row_array();

        if (!$roti || $roti['stok'] < 1) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => 'Stok habis!']);
            return;
        }

        $this->db->where('id_user', $user['id']);
        $this->db->where('id_roti', $id_roti);
        $cek_keranjang = $this->db->get('keranjang')->row_array();

        if ($cek_keranjang) {
            $qty_baru = $cek_keranjang['jumlah'] + 1;
            if ($qty_baru <= $roti['stok']) {
                $this->db->where('id_keranjang', $cek_keranjang['id_keranjang']);
                $this->db->update('keranjang', [
                    'jumlah' => $qty_baru,
                    'subtotal' => $qty_baru * $roti['harga']
                ]);
            }
        } else {
            $this->db->insert('keranjang', [
                'id_user'  => $user['id'],
                'id_roti'  => $id_roti,
                'jumlah'   => 1,
                'subtotal' => $roti['harga']
            ]);
        }

        header('Content-Type: application/json');
        echo json_encode(['status' => 'success']);
        exit;
    }

    public function keranjang()
    {
        $data['title'] = 'Keranjang Belanja';
        $data['user'] = $this->db->get_where('users', ['email' => $this->session->userdata('email')])->row_array();
        $data['keranjang'] = $this->get_keranjang_user($data['user']['id']);

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('user/keranjang', $data);
        $this->load->view('templates/footer');
    }

    public function proses_checkout()
    {
        $user = $this->db->get_where('users', ['email' => $this->session->userdata('email')])->row_array();
        $metode = $this->input->post('metode_pembayaran');
        $total_bayar = $this->input->post('total_bayar');

        $gambar = null;
        
        // TENTUKAN NAMA INPUT BERDASARKAN METODE
        $input_name = '';
        if ($metode == 'QRIS') {
            $input_name = 'bukti_pembayaran';
        } elseif ($metode == 'Transfer') {
            $input_name = 'bukti_pembayaran_trf';
        }

        // PROSES UPLOAD JIKA BUKAN TUNAI
        if ($input_name != '' && !empty($_FILES[$input_name]['name'])) {
            $config['upload_path']   = './assets/img/bukti_bayar/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg|webp|HEIC';
            $config['max_size']      = 5120; // 5MB agar aman foto kamera HP jaman sekarang
            $config['file_name']     = 'bukti-' . time();

            $this->upload->initialize($config);
            if ($this->upload->do_upload($input_name)) {
                $gambar = $this->upload->data('file_name');
            }
        }

        $data_transaksi = [
            'id_user' => $user['id'],
            'total_bayar' => $total_bayar,
            'metode_pembayaran' => $metode,
            'tanggal_bayar' => date('Y-m-d H:i:s'),
            'status' => ($metode == 'Tunai') ? 'Selesai' : 'Pending',
            'bukti_bayar' => $gambar
        ];
        
        $this->db->insert('transaksi', $data_transaksi);
        $id_transaksi = $this->db->insert_id();

        $keranjang = $this->db->get_where('keranjang', ['id_user' => $user['id']])->result_array();
        foreach ($keranjang as $item) {
            $this->db->insert('detail_penjualan', [
                'id_transaksi' => $id_transaksi,
                'id_roti'      => $item['id_roti'],
                'jumlah'       => $item['jumlah'],
                'subtotal'     => $item['subtotal']
            ]);
            
            // Kurangi stok roti
            $this->db->set('stok', 'stok - ' . (int)$item['jumlah'], FALSE);
            $this->db->where('id_roti', $item['id_roti']);
            $this->db->update('roti');
        }
        
        // Kosongkan keranjang
        $this->db->delete('keranjang', ['id_user' => $user['id']]);
        redirect('user/sukses');
    }

    public function riwayat()
    {
        $data['title'] = 'Riwayat Belanja';
        $data['user'] = $this->db->get_where('users', ['email' => $this->session->userdata('email')])->row_array();
        $this->db->order_by('tanggal_bayar', 'DESC');
        $data['transaksi'] = $this->db->get_where('transaksi', ['id_user' => $data['user']['id']])->result_array();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('user/riwayat', $data); 
        $this->load->view('templates/footer');
    }

    public function sukses()
    {
        $data['title'] = 'Selesai';
        $data['user'] = $this->db->get_where('users', ['email' => $this->session->userdata('email')])->row_array();
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('user/halaman_sukses', $data);
        $this->load->view('templates/footer');
    }

    public function cetak_struk($id_transaksi)
    {
        $data['transaksi'] = $this->db->get_where('transaksi', ['id_transaksi' => $id_transaksi])->row_array();
        $this->db->select('detail_penjualan.*, roti.nama_roti');
        $this->db->from('detail_penjualan');
        $this->db->join('roti', 'roti.id_roti = detail_penjualan.id_roti');
        $this->db->where('id_transaksi', $id_transaksi);
        $data['detail'] = $this->db->get()->result_array();
        
        if($data['transaksi']) {
            $this->load->view('user/cetak_struk', $data);
        } else {
            echo "Struk tidak ditemukan!";
        }
    }

    public function hapus_keranjang($id)
    {
        $this->db->delete('keranjang', ['id_keranjang' => $id]);
        redirect('user/keranjang');
    }
}