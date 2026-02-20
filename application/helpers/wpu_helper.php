<?php 

/**
 * Fungsi untuk mengecek apakah user sudah login dan 
 * mengecek hak akses menu berdasarkan role_id
 */
function is_logged_in()
{
    $ci = get_instance();
    
    // 1. Cek apakah user sudah login (apakah ada email di session)
    if (!$ci->session->userdata('email')) {
        redirect('auth');
    } else {
        // 2. Cek hak akses berdasarkan role_id
        $role_id = $ci->session->userdata('role_id');
        
        // Ambil segment pertama dari URL (contoh: 'admin', 'menu', atau 'user')
        $menu = $ci->uri->segment(1);

        // Cari ID menu tersebut di tabel user_menu berdasarkan nama menunya
        $queryMenu = $ci->db->get_where('user_menu', ['menu' => $menu])->row_array();

        if ($queryMenu) {
            $menu_id = $queryMenu['id'];

            // 4. Cek apakah kombinasi role_id dan menu_id ada di tabel user_access_menu
            $userAccess = $ci->db->get_where('user_access_menu', [
                'role_id' => $role_id,
                'menu_id' => $menu_id
            ]);

            // Jika tidak ada akses yang ditemukan, arahkan ke halaman blocked
            if ($userAccess->num_rows() < 1) {
                redirect('auth/blocked');
            }
        } else {
            // Jika menu tidak ditemukan di database, arahkan ke blocked
            redirect('auth/blocked');
        }
    }
}

/**
 * Fungsi untuk memberikan atribut 'checked' otomatis pada checkbox
 * di halaman Role Access Management
 */
function check_access($role_id, $menu_id)
{
    $ci = get_instance();

    $ci->db->where('role_id', $role_id);
    $ci->db->where('menu_id', $menu_id);
    $result = $ci->db->get('user_access_menu');

    if ($result->num_rows() > 0) {
        return "checked='checked'";
    }
}