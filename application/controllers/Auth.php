<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
    }

    public function index()
    {
        $this->login();
    }

    // ─── Login ───────────────────────────────────────────────────────────────
    public function login()
    {
        if ($this->session->userdata('user_id')) {
            redirect('dashboard');
        }

        $data['title'] = 'Login';
        $data['error'] = '';

        if ($this->input->post()) {
            $this->form_validation->set_rules('email',    'Email',    'required|valid_email');
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');

            if ($this->form_validation->run() === FALSE) {
                $data['error'] = validation_errors('<p>', '</p>');
            } else {
                $email    = $this->input->post('email', TRUE);
                $password = $this->input->post('password');

                $user = $this->User_model->login($email, $password);

                if ($user) {
                    $this->session->set_userdata([
                        'user_id' => $user['id'],
                        'nama'    => $user['nama'],
                        'email'   => $user['email'],
                    ]);
                    redirect('dashboard');
                } else {
                    $data['error'] = 'Email atau password salah.';
                }
            }
        }

        $this->load->view('templates/header', $data);
        $this->load->view('templates/navbar',  $data);
        $this->load->view('auth/login',        $data);
        $this->load->view('templates/footer',  $data);
    }

    // ─── Register ────────────────────────────────────────────────────────────
    public function register()
    {
        if ($this->session->userdata('user_id')) {
            redirect('dashboard');
        }

        $data['title']   = 'Register';
        $data['error']   = '';
        $data['success'] = '';

        if ($this->input->post()) {
            $this->form_validation->set_rules('nama',             'Nama',               'required|min_length[3]');
            $this->form_validation->set_rules('email',            'Email',              'required|valid_email');
            $this->form_validation->set_rules('password',         'Password',           'required|min_length[6]');
            $this->form_validation->set_rules('konfirm_password', 'Konfirmasi Password','required|matches[password]');

            if ($this->form_validation->run() === FALSE) {
                $data['error'] = validation_errors('<p>', '</p>');
            } else {
                $email = $this->input->post('email', TRUE);

                if ($this->User_model->email_exists($email)) {
                    $data['error'] = 'Email sudah terdaftar. Gunakan email lain.';
                } else {
                    $this->User_model->register([
                        'nama'     => $this->input->post('nama', TRUE),
                        'email'    => $email,
                        'password' => $this->input->post('password'),
                    ]);
                    $data['success'] = 'Registrasi berhasil! Silakan login.';
                }
            }
        }

        $this->load->view('templates/header', $data);
        $this->load->view('templates/navbar',  $data);
        $this->load->view('auth/register',     $data);
        $this->load->view('templates/footer',  $data);
    }

    // ─── Logout ──────────────────────────────────────────────────────────────
    public function logout()
    {
        $this->session->sess_destroy();
        redirect('login');
    }
}
