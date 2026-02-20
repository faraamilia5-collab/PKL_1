<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Roti extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Proteksi halaman: Jika belum login, tendang ke halaman auth
        if (!$this->session->userdata('email')) {
            redirect('auth');
        }
        $this->load->helper(['url', 'form']);
        $this->load->database();
        $this->load->library('session');
    }

    public function index() {
        $data['title'] = 'Data Roti';
        $data['user'] = $this->db->get_where('users', ['email' => $this->session->userdata('email')])->row_array();
        
        // Menampilkan roti terbaru di urutan paling atas
        $this->db->order_by('id_roti', 'DESC');
        $data['roti'] = $this->db->get('roti')->result_array();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('admin/data_roti', $data); 
        $this->load->view('templates/footer');
    }

    // FUNGSI UNTUK TAMBAH MENU BARU
    public function tambah_aksi() {
        $nama_roti = $this->input->post('nama_roti');
        // Membersihkan titik/koma agar harga tersimpan sebagai angka murni (Integer)
        $harga     = preg_replace('/[^0-9]/', '', $this->input->post('harga'));
        $stok      = $this->input->post('stok');
        
        $upload_image = $_FILES['gambar']['name'];

        if ($upload_image) {
            $config['upload_path']   = './assets/img/roti/';
            // Menambahkan format huruf besar agar tidak kena error "filetype not allowed"
            $config['allowed_types'] = 'gif|jpg|png|jpeg|JPG|PNG|JPEG';
            $config['max_size']      = 2048; // Maksimal 2MB
            $config['file_name']     = 'roti-' . time();

            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('gambar')) {
                $nama_file_baru = $this->upload->data('file_name');
            } else {
                // Jika gagal upload, tampilkan pesan errornya
                $error = $this->upload->display_errors('', '');
                $this->session->set_flashdata('message', 'Gagal Upload: ' . $error);
                redirect('roti');
            }
        } else {
            // Jika tidak pilih gambar, pakai gambar default
            $nama_file_baru = 'default.jpg';
        }

        // Data yang dikirim ke database (kolom 'image' sesuai phpMyAdmin kamu)
        $data = [
            'nama_roti' => $nama_roti,
            'harga'     => $harga,
            'stok'      => $stok,
            'image'     => $nama_file_baru 
        ];
        
        $this->db->insert('roti', $data);
        $this->session->set_flashdata('message', 'Roti ' . $nama_roti . ' berhasil dipanggang dan dipajang! 🥐');
        redirect('roti');
    }

    // FUNGSI UPDATE STOK
    public function update_stok() {
        $id_roti   = $this->input->post('id_roti');
        $stok_baru = $this->input->post('stok_baru');

        $this->db->set('stok', $stok_baru);
        $this->db->where('id_roti', $id_roti);
        $this->db->update('roti');

        $this->session->set_flashdata('message', 'Stok roti berhasil diperbarui!');
        redirect('roti');
    }

    // FUNGSI HAPUS ROTI
    public function hapus($id) {
        $roti = $this->db->get_where('roti', ['id_roti' => $id])->row_array();
        
        // Hapus file fisik di folder assets agar server tidak penuh
        if ($roti['image'] != 'default.jpg') {
            $path = './assets/img/roti/' . $roti['image'];
            if (file_exists($path)) {
                unlink($path);
            }
        }

        $this->db->where('id_roti', $id);
        $this->db->delete('roti');
        
        $this->session->set_flashdata('message', 'Menu roti telah berhasil dihapus.');
        redirect('roti');
    }
}