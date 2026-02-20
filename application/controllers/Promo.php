public function promo() 
{
    $data['title'] = 'Manajemen Promo';
    $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();
    
    // Ambil data promo dari database
    $data['promos'] = $this->db->get('promo_roti')->result_array();

    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('admin/promo', $data); // Memanggil file View di atas
    $this->load->view('templates/footer');
}

public function tambah_promo_aksi() 
{
    $data = [
        'judul_promo' => $this->input->post('judul_promo'),
        'kode_promo'  => strtoupper($this->input->post('kode_promo')),
        'diskon'      => $this->input->post('diskon')
    ];
    $this->db->insert('promo_roti', $data);
    redirect('admin/promo');
}

public function hapus_promo($id) 
{
    $this->db->delete('promo_roti', ['id' => $id]);
    redirect('admin/promo');
}