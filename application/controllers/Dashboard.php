<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->_cek_login();
        $this->load->model('Laporan_model');
    }

    private function _cek_login()
    {
        if (!$this->session->userdata('user_id')) {
            redirect('login');
        }
    }

    public function index()
    {
        $uid = $this->session->userdata('user_id');

        $data['total']   = $this->Laporan_model->count_total($uid);
        $data['jRingan'] = $this->Laporan_model->count_by_status($uid, 'Ringan');
        $data['jSedang'] = $this->Laporan_model->count_by_status($uid, 'Sedang');
        $data['jBerat']  = $this->Laporan_model->count_by_status($uid, 'Berat');
        $data['recents'] = $this->Laporan_model->get_recent($uid, 5);

        $data['title'] = 'Dashboard';
        $this->load->view('templates/header', $data);
        $this->load->view('templates/navbar',  $data);
        $this->load->view('dashboard/index',   $data);
        $this->load->view('templates/footer',  $data);
    }
}
