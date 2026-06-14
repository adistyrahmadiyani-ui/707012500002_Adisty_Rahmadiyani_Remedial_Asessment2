<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Laporan_model');

        // CORS headers - wajib untuk React frontend bisa akses API
        header('Content-Type: application/json; charset=UTF-8');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

        // Handle preflight OPTIONS request
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit;
        }
    }

    private function _json($data, $code = 200)
    {
        http_response_code($code);
        echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }

    // ─────────────────────────────────────────────────────────────────────────
    // GET  /api/laporan        → semua data laporan
    // POST /api/laporan        → tambah laporan baru
    // ─────────────────────────────────────────────────────────────────────────
    public function laporan()
    {
        $method = $_SERVER['REQUEST_METHOD'];

        // GET /api/laporan
        if ($method === 'GET') {
            $rows = $this->Laporan_model->get_all_api();
            $this->_json([
                'status'  => 'success',
                'total'   => count($rows),
                'data'    => $rows
            ]);
        }

        // POST /api/laporan
        elseif ($method === 'POST') {
            // Terima JSON body atau form-data
            $raw   = file_get_contents('php://input');
            $input = json_decode($raw, true);
            if (!$input) $input = $_POST;

            $lokasi  = trim($input['lokasi'] ?? '');
            $waktu   = trim($input['waktu_laporan'] ?? '');
            $jumlah  = isset($input['jumlah_kendaraan']) ? (int)$input['jumlah_kendaraan'] : 0;
            $desk    = trim($input['deskripsi'] ?? '');
            $user_id = (int)($input['user_id'] ?? 1);

            // Validasi
            $errors = [];
            if (empty($lokasi))  $errors[] = 'lokasi wajib diisi';
            if (empty($waktu))   $errors[] = 'waktu_laporan wajib diisi';
            if ($jumlah < 1)     $errors[] = 'jumlah_kendaraan minimal 1';

            if (!empty($errors)) {
                $this->_json([
                    'status'  => 'error',
                    'message' => implode(', ', $errors)
                ], 422);
            }

            // Logika otomatis status pelanggaran
            $status = $this->Laporan_model->tentukan_status($jumlah);

            $this->Laporan_model->insert([
                'user_id'            => $user_id,
                'lokasi'             => $lokasi,
                'waktu_laporan'      => $waktu,
                'jumlah_kendaraan'   => $jumlah,
                'status_pelanggaran' => $status,
                'deskripsi'          => $desk,
                'foto_bukti'         => null,
            ]);

            $new_id = $this->db->insert_id();
            $row    = $this->Laporan_model->get_by_id($new_id);

            $this->_json([
                'status'  => 'success',
                'message' => 'Laporan berhasil ditambahkan.',
                'data'    => $row
            ], 201);
        }

        else {
            $this->_json(['status' => 'error', 'message' => 'Method not allowed.'], 405);
        }
    }

    // ─────────────────────────────────────────────────────────────────────────
    // GET    /api/laporan/{id}  → detail laporan
    // PUT    /api/laporan/{id}  → update laporan
    // PATCH  /api/laporan/{id}  → update laporan (partial)
    // DELETE /api/laporan/{id}  → hapus laporan
    // ─────────────────────────────────────────────────────────────────────────
    public function laporan_detail($id)
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $id     = (int)$id;

        // GET /api/laporan/{id}
        if ($method === 'GET') {
            $row = $this->Laporan_model->get_by_id($id);
            if (!$row) {
                $this->_json(['status' => 'error', 'message' => 'Data tidak ditemukan.'], 404);
            }
            $this->_json(['status' => 'success', 'data' => $row]);
        }

        // PUT/PATCH /api/laporan/{id}
        elseif ($method === 'PUT' || $method === 'PATCH') {
            $row = $this->Laporan_model->get_by_id($id);
            if (!$row) {
                $this->_json(['status' => 'error', 'message' => 'Data tidak ditemukan.'], 404);
            }

            $raw   = file_get_contents('php://input');
            $input = json_decode($raw, true) ?? [];

            // Gunakan nilai lama jika field tidak dikirim (PATCH behavior)
            $lokasi  = trim($input['lokasi'] ?? $row['lokasi']);
            $waktu   = trim($input['waktu_laporan'] ?? $row['waktu_laporan']);
            $jumlah  = isset($input['jumlah_kendaraan']) ? (int)$input['jumlah_kendaraan'] : (int)$row['jumlah_kendaraan'];
            $desk    = trim($input['deskripsi'] ?? $row['deskripsi']);

            // Validasi
            if (empty($lokasi) || empty($waktu) || $jumlah < 1) {
                $this->_json(['status' => 'error', 'message' => 'lokasi, waktu_laporan, dan jumlah_kendaraan tidak boleh kosong.'], 422);
            }

            $status = $this->Laporan_model->tentukan_status($jumlah);

            $this->Laporan_model->update($id, null, [
                'lokasi'             => $lokasi,
                'waktu_laporan'      => $waktu,
                'jumlah_kendaraan'   => $jumlah,
                'status_pelanggaran' => $status,
                'deskripsi'          => $desk,
            ]);

            $updated = $this->Laporan_model->get_by_id($id);
            $this->_json([
                'status'  => 'success',
                'message' => 'Laporan berhasil diperbarui.',
                'data'    => $updated
            ]);
        }

        // DELETE /api/laporan/{id}
        elseif ($method === 'DELETE') {
            $row = $this->Laporan_model->get_by_id($id);
            if (!$row) {
                $this->_json(['status' => 'error', 'message' => 'Data tidak ditemukan.'], 404);
            }

            // Hapus file foto jika ada
            $uploadPath = FCPATH . 'uploads/';
            if (!empty($row['foto_bukti']) && file_exists($uploadPath . $row['foto_bukti'])) {
                unlink($uploadPath . $row['foto_bukti']);
            }

            $this->Laporan_model->delete($id);
            $this->_json([
                'status'  => 'success',
                'message' => 'Laporan berhasil dihapus.',
                'deleted_id' => $id
            ]);
        }

        else {
            $this->_json(['status' => 'error', 'message' => 'Method not allowed.'], 405);
        }
    }
}
