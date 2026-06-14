<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Cek apakah email sudah terdaftar
     */
    public function email_exists($email)
    {
        $this->db->where('email', $email);
        return $this->db->count_all_results('users') > 0;
    }

    /**
     * Daftarkan user baru
     */
    public function register($data)
    {
        $insert = [
            'nama'     => $data['nama'],
            'email'    => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
        ];
        return $this->db->insert('users', $insert);
    }

    /**
     * Login: ambil user by email, verifikasi password
     */
    public function login($email, $password)
    {
        $this->db->where('email', $email);
        $user = $this->db->get('users')->row_array();

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
}
