<?php

namespace App\Models;

use CodeIgniter\Model;

class SiklusModel extends Model
{
    protected $table = 'siklus_tanam';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'id_kebun_komoditas',
        'id_komoditas',
        'id_user',
        'tanggal_tanam',
        'estimasi_panen',
        'catatan',
        'status',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true;

    // ✅ Sesuaikan enum di DB: aktif / selesai
    public function updateSelesaiOtomatis()
    {
        return $this->db->table($this->table)
            ->where('status', 'aktif')
            ->where('estimasi_panen <', date('Y-m-d'))
            ->update(['status' => 'selesai']);
    }

    public function getAllSiklus()
    {
        return $this->select('
                siklus_tanam.*,
                kebun_komoditas.kode_kebun,
                kebun.nama_kebun,
                komoditas.nama_komoditas,
                users.username AS nama_user
            ')
            ->join('kebun_komoditas', 'kebun_komoditas.id = siklus_tanam.id_kebun_komoditas', 'left')
            ->join('kebun', 'kebun.id = kebun_komoditas.id_kebun', 'left')
            ->join('komoditas', 'komoditas.id = siklus_tanam.id_komoditas', 'left')
            ->join('users', 'users.id = siklus_tanam.id_user', 'left')
            ->orderBy('siklus_tanam.id', 'DESC')
            ->findAll();
    }

    public function getSiklusAktif()
    {
        return $this->select('
                siklus_tanam.*,
                kebun_komoditas.kode_kebun,
                kebun.nama_kebun,
                komoditas.nama_komoditas
            ')
            ->join('kebun_komoditas', 'kebun_komoditas.id = siklus_tanam.id_kebun_komoditas', 'left')
            ->join('kebun', 'kebun.id = kebun_komoditas.id_kebun', 'left')
            ->join('komoditas', 'komoditas.id = siklus_tanam.id_komoditas', 'left')
            ->where('siklus_tanam.status', 'aktif')
            ->orderBy('siklus_tanam.tanggal_tanam', 'DESC')
            ->findAll();
    }

    public function getSiklusById($id)
    {
        return $this->select('
                siklus_tanam.*,
                kebun_komoditas.kode_kebun,
                kebun.nama_kebun,
                komoditas.nama_komoditas
            ')
            ->join('kebun_komoditas', 'kebun_komoditas.id = siklus_tanam.id_kebun_komoditas', 'left')
            ->join('kebun', 'kebun.id = kebun_komoditas.id_kebun', 'left')
            ->join('komoditas', 'komoditas.id = siklus_tanam.id_komoditas', 'left')
            ->where('siklus_tanam.id', $id)
            ->first();
    }

    public function isBlokAktif($idKebunKomoditas)
    {
        return $this->where('id_kebun_komoditas', $idKebunKomoditas)
            ->where('status', 'aktif')
            ->countAllResults() > 0;
    }

    public function updateStatus($id, $status)
    {
        return $this->update($id, ['status' => $status]);
    }
}
