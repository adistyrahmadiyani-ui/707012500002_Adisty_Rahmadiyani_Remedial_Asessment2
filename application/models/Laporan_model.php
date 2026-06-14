<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }

    // ─── Logika Status Pelanggaran ──────────────────────────────────────────
    public function tentukan_status($jumlah_kendaraan)
    {
        if ($jumlah_kendaraan >= 1 && $jumlah_kendaraan <= 5) {
            return 'Ringan';
        } elseif ($jumlah_kendaraan >= 6 && $jumlah_kendaraan <= 15) {
            return 'Sedang';
        } else {
            return 'Berat';
        }
    }

    // ─── Statistik Dashboard ────────────────────────────────────────────────
    public function count_total($user_id)
    {
        $this->db->where('user_id', $user_id);
        return $this->db->count_all_results('laporan');
    }

    public function count_by_status($user_id, $status)
    {
        $this->db->where('user_id', $user_id);
        $this->db->where('status_pelanggaran', $status);
        return $this->db->count_all_results('laporan');
    }

    // ─── Ambil Data ─────────────────────────────────────────────────────────
    public function get_recent($user_id, $limit = 5)
    {
        $this->db->where('user_id', $user_id);
        $this->db->order_by('waktu_laporan', 'DESC');
        $this->db->limit($limit);
        return $this->db->get('laporan')->result_array();
    }

    public function get_all($user_id)
    {
        $this->db->where('user_id', $user_id);
        $this->db->order_by('waktu_laporan', 'DESC');
        return $this->db->get('laporan')->result_array();
    }

    public function get_all_api()
    {
        return $this->db->get('laporan')->result_array();
    }

    public function get_by_id($id, $user_id = null)
    {
        $this->db->where('id', $id);
        if ($user_id !== null) {
            $this->db->where('user_id', $user_id);
        }
        return $this->db->get('laporan')->row_array();
    }

    // ─── CRUD ───────────────────────────────────────────────────────────────
    public function insert($data)
    {
        return $this->db->insert('laporan', $data);
    }

    public function update($id, $user_id, $data)
    {
        $this->db->where('id', $id);
        if ($user_id !== null) $this->db->where('user_id', $user_id);
        return $this->db->update('laporan', $data);
    }

    public function delete($id, $user_id = null)
    {
        $this->db->where('id', $id);
        if ($user_id !== null) $this->db->where('user_id', $user_id);
        return $this->db->delete('laporan');
    }
}
