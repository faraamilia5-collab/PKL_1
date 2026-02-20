<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // Memuat library dan helper yang dibutuhkan
        $this->load->library(['session', 'form_validation']);
        $this->load->helper('url');
    }

    public function index()
    {
        // Jika sudah login, langsung arahkan ke dashboard sesuai role
        if ($this->session->userdata('email')) {
            if ($this->session->userdata('role_id') == 1) {
                redirect('admin');
            } else {
                redirect('user');
            }
        }

        // Set aturan validasi untuk login
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email', [
            'required' => 'Email tidak boleh kosong!',
            'valid_email' => 'Format email salah!'
        ]);
        $this->form_validation->set_rules('password', 'Password', 'required|trim', [
            'required' => 'Password tidak boleh kosong!'
        ]);

        if ($this->form_validation->run() == false) {
            $data['title'] = 'Login Page';
            $this->load->view('auth/login', $data);
        } else {
            // Jika validasi lolos, jalankan proses login
            $this->process_login();
        }
    }

    public function process_login()
    {
        $email = $this->input->post('email');
        $password = $this->input->post('password');

        // 1. Ambil user berdasarkan email
        $user = $this->db->get_where('users', ['email' => $email])->row();

        // 2. Jika usernya ada
        if ($user) {
            // 3. Cek Password menggunakan password_verify
            if (password_verify($password, $user->password)) {
                
                // Cek apakah akun aktif
                if ($user->is_active == 1) {
                    $session_data = [
                        'user_id' => $user->id,
                        'nama'    => $user->nama,
                        'email'   => $user->email,
                        'role_id' => $user->role_id
                    ];
                    $this->session->set_userdata($session_data);

                    // Arahkan sesuai role (1: Admin, 2: Member/Kasir)
                    if ($user->role_id == 1) {
                        redirect('admin');
                    } else {
                        redirect('user');
                    }
                } else {
                    $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert" style="color:red; font-size:13px; margin-bottom:10px;">Akun belum aktif!</div>');
                    redirect('auth');
                }
            } else {
                $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert" style="color:red; font-size:13px; margin-bottom:10px;">Password Salah!</div>');
                redirect('auth');
            }
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert" style="color:red; font-size:13px; margin-bottom:10px;">Email tidak terdaftar!</div>');
            redirect('auth');
        }
    }

    public function register()
    {
        $data['title'] = 'Registration Page';
        $this->load->view('auth/registration_page', $data);
    }

    public function process_register()
    {
        $data = [
            'nama'         => htmlspecialchars($this->input->post('full_name', true)),
            'email'        => htmlspecialchars($this->input->post('email', true)),
            'image'        => 'default.jpg',
            'password'     => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
            'role_id'      => 2,
            'is_active'    => 1,
            'date_created' => time()
        ];

        $this->db->insert('users', $data);
        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert" style="color:green; font-size:13px; margin-bottom:10px;">Akun berhasil dibuat! Silakan login.</div>');
        redirect('auth');
    }

    // Fungsi Utama Forgot Password
    public function forgotpassword()
    {
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');

        if ($this->form_validation->run() == false) {
            $data['title'] = 'Forgot Password';
            $this->load->view('auth/forgot-password', $data);
        } else {
            $email = $this->input->post('email');
            $user = $this->db->get_where('users', ['email' => $email, 'is_active' => 1])->row_array();

            if ($user) {
                // Simpan email ke session untuk tahap reset nanti
                $this->session->set_userdata('reset_email', $email);
                $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert" style="color:green; font-size:13px; margin-bottom:10px;">Simulasi: Link reset dikirim! <a href="'.base_url('auth/resetpassword').'">Klik di sini</a> untuk reset.</div>');
                redirect('auth/forgotpassword');
            } else {
                $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert" style="color:red; font-size:13px; margin-bottom:10px;">Email tidak terdaftar atau akun tidak aktif!</div>');
                redirect('auth/forgotpassword');
            }
        }
    }

    /** * FUNGSI TAMBAHAN (ALIAS)
     * Agar form yang mengarah ke 'process_forgot_password' tidak 404
     */
    public function process_forgot_password()
    {
        $this->forgotpassword();
    }

    public function resetpassword()
    {
        if (!$this->session->userdata('reset_email')) {
            redirect('auth');
        }
        $data['title'] = 'Reset Password';
        $this->load->view('auth/reset-password', $data);
    }

    public function change_password_process()
    {
        $this->form_validation->set_rules('password1', 'Password Baru', 'required|trim|min_length[3]|matches[password2]');
        $this->form_validation->set_rules('password2', 'Konfirmasi Password', 'required|trim|matches[password1]');

        if ($this->form_validation->run() == false) {
            $data['title'] = 'Reset Password';
            $this->load->view('auth/reset-password', $data);
        } else {
            $password = password_hash($this->input->post('password1'), PASSWORD_DEFAULT);
            $email = $this->session->userdata('reset_email');

            $this->db->set('password', $password);
            $this->db->where('email', $email);
            $this->db->update('users');

            $this->session->unset_userdata('reset_email');
            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert" style="color:green; font-size:13px; margin-bottom:10px;">Password berhasil diubah!</div>');
            redirect('auth');
        }
    }

    public function logout()
    {
        $this->session->unset_userdata('email');
        $this->session->unset_userdata('role_id');
        $this->session->unset_userdata('nama');
        $this->session->unset_userdata('user_id');
        
        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert" style="color:green; font-size:13px; margin-bottom:10px;">Kamu telah keluar!</div>');
        redirect('auth');
    }

    public function blocked()
    {
        $data['title'] = 'Access Forbidden';
        $this->load->view('auth/blocked', $data);
    }
}