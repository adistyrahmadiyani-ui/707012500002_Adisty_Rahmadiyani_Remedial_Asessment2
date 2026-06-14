<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {

    private $upload_path;

    public function __construct()
    {
        parent::__construct();
        $this->_cek_login();
        $this->load->model('Laporan_model');
        $this->upload_path = FCPATH . 'uploads/';
    }

    private function _cek_login()
    {
        if (!$this->session->userdata('user_id')) {
            redirect('login');
        }
    }

    // ─── Index / List ────────────────────────────────────────────────────────
    public function index()
    {
        $uid = $this->session->userdata('user_id');

        $data['laporans'] = $this->Laporan_model->get_all($uid);
        $data['title']    = 'Data Laporan';
        $data['flash']    = $this->session->flashdata('msg');

        $this->load->view('templates/header', $data);
        $this->load->view('templates/navbar',  $data);
        $this->load->view('laporan/index',     $data);
        $this->load->view('templates/footer',  $data);
    }

    // ─── Form Tambah ─────────────────────────────────────────────────────────
    public function tambah()
    {
        $data['title']  = 'Tambah Laporan';
        $data['errors'] = [];
        $data['row']    = [];

        $this->load->view('templates/header', $data);
        $this->load->view('templates/navbar',  $data);
        $this->load->view('laporan/form',      $data);
        $this->load->view('templates/footer',  $data);
    }

    // ─── Simpan (POST dari form tambah) ──────────────────────────────────────
    public function simpan()
    {
        $uid    = $this->session->userdata('user_id');
        $errors = [];

        $lokasi   = trim($this->input->post('lokasi', TRUE));
        $waktu    = $this->input->post('waktu_laporan');
        $jumlah   = (int)$this->input->post('jumlah_kendaraan');
        $deskripsi = trim($this->input->post('deskripsi', TRUE));

        if (empty($lokasi))  $errors[] = 'Lokasi kejadian wajib diisi.';
        if (empty($waktu))   $errors[] = 'Waktu laporan wajib diisi.';
        if ($jumlah < 1)     $errors[] = 'Jumlah kendaraan harus minimal 1.';

        // Logika otomatis status pelanggaran berdasarkan jumlah kendaraan
        $status = $this->Laporan_model->tentukan_status($jumlah);

        $namaFoto = null;
        if (!empty($_FILES['foto_bukti']['name'])) {
            $result = $this->_upload_foto();
            if ($result['error']) {
                $errors[] = $result['error'];
            } else {
                $namaFoto = $result['nama'];
            }
        } else {
            $errors[] = 'Foto bukti wajib diunggah.';
        }

        if (!empty($errors)) {
            $data['title']  = 'Tambah Laporan';
            $data['errors'] = $errors;
            $data['row']    = $_POST;
            $this->load->view('templates/header', $data);
            $this->load->view('templates/navbar',  $data);
            $this->load->view('laporan/form',      $data);
            $this->load->view('templates/footer',  $data);
            return;
        }

        $this->Laporan_model->insert([
            'user_id'            => $uid,
            'lokasi'             => $lokasi,
            'waktu_laporan'      => $waktu,
            'jumlah_kendaraan'   => $jumlah,
            'status_pelanggaran' => $status,
            'deskripsi'          => $deskripsi,
            'foto_bukti'         => $namaFoto,
        ]);

        $this->session->set_flashdata('msg', 'tambah_ok');
        redirect('laporan');
    }

    // ─── Form Edit ────────────────────────────────────────────────────────────
    public function edit($id)
    {
        $uid = $this->session->userdata('user_id');
        $row = $this->Laporan_model->get_by_id($id, $uid);

        if (!$row) redirect('laporan');

        $data['title']  = 'Edit Laporan';
        $data['errors'] = [];
        $data['row']    = $row;
        $data['edit']   = TRUE;

        $this->load->view('templates/header', $data);
        $this->load->view('templates/navbar',  $data);
        $this->load->view('laporan/form',      $data);
        $this->load->view('templates/footer',  $data);
    }

    // ─── Update (POST dari form edit) ─────────────────────────────────────────
    public function update($id)
    {
        $uid    = $this->session->userdata('user_id');
        $errors = [];

        $row = $this->Laporan_model->get_by_id($id, $uid);
        if (!$row) redirect('laporan');

        $lokasi   = trim($this->input->post('lokasi', TRUE));
        $waktu    = $this->input->post('waktu_laporan');
        $jumlah   = (int)$this->input->post('jumlah_kendaraan');
        $deskripsi = trim($this->input->post('deskripsi', TRUE));

        if (empty($lokasi)) $errors[] = 'Lokasi wajib diisi.';
        if (empty($waktu))  $errors[] = 'Waktu wajib diisi.';
        if ($jumlah < 1)    $errors[] = 'Jumlah kendaraan harus minimal 1.';

        // Logika otomatis status pelanggaran
        $status = $this->Laporan_model->tentukan_status($jumlah);

        $namaFotoBaru = null;
        if (!empty($_FILES['foto_bukti']['name'])) {
            $result = $this->_upload_foto();
            if ($result['error']) {
                $errors[] = $result['error'];
            } else {
                $namaFotoBaru = $result['nama'];
            }
        }

        if (!empty($errors)) {
            $data['title']  = 'Edit Laporan';
            $data['errors'] = $errors;
            $data['row']    = array_merge($row, $_POST);
            $data['edit']   = TRUE;
            $this->load->view('templates/header', $data);
            $this->load->view('templates/navbar',  $data);
            $this->load->view('laporan/form',      $data);
            $this->load->view('templates/footer',  $data);
            return;
        }

        if ($namaFotoBaru !== null) {
            if (!empty($row['foto_bukti']) && file_exists($this->upload_path . $row['foto_bukti'])) {
                unlink($this->upload_path . $row['foto_bukti']);
            }
            $fotoFinal = $namaFotoBaru;
        } else {
            $fotoFinal = $row['foto_bukti'];
        }

        $this->Laporan_model->update($id, $uid, [
            'lokasi'             => $lokasi,
            'waktu_laporan'      => $waktu,
            'jumlah_kendaraan'   => $jumlah,
            'status_pelanggaran' => $status,
            'deskripsi'          => $deskripsi,
            'foto_bukti'         => $fotoFinal,
        ]);

        $this->session->set_flashdata('msg', 'edit_ok');
        redirect('laporan');
    }

    // ─── Hapus ────────────────────────────────────────────────────────────────
    public function hapus($id)
    {
        $uid = $this->session->userdata('user_id');
        $row = $this->Laporan_model->get_by_id($id, $uid);

        if ($row) {
            if (!empty($row['foto_bukti']) && file_exists($this->upload_path . $row['foto_bukti'])) {
                unlink($this->upload_path . $row['foto_bukti']);
            }
            $this->Laporan_model->delete($id, $uid);
        }

        $this->session->set_flashdata('msg', 'hapus_ok');
        redirect('laporan');
    }

    // ─── Helper Upload ───────────────────────────────────────────────────────
    private function _upload_foto()
    {
        $file    = $_FILES['foto_bukti'];
        $ext     = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png'];

        if (!in_array($ext, $allowed)) {
            return ['error' => 'Format foto tidak valid. Hanya jpg, jpeg, png.', 'nama' => null];
        }
        if ($file['size'] > 5 * 1024 * 1024) {
            return ['error' => 'Ukuran foto maksimal 5MB.', 'nama' => null];
        }
        if (!is_dir($this->upload_path)) {
            mkdir($this->upload_path, 0755, true);
        }

        $namaFile = 'foto_' . time() . '_' . uniqid() . '.' . $ext;
        $tujuan   = $this->upload_path . $namaFile;

        if (!move_uploaded_file($file['tmp_name'], $tujuan)) {
            return ['error' => 'Gagal menyimpan foto. Pastikan folder uploads/ dapat ditulis.', 'nama' => null];
        }

        return ['error' => null, 'nama' => $namaFile];
    }
}
