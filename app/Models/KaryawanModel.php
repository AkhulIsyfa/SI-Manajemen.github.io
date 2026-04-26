<?php

namespace App\Models;

use CodeIgniter\Model;

class KaryawanModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'karyawan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields    = [
        'id',
        'id_user',
        'nama_karyawan',
        'foto_karyawan',
        'id_kebun',
        'status',
        'alamat',
        'date_gabung',
        'pen_terakhir',
        'gaji_pokok'
    ];

    public function getAllKaryawan()
    {
        return $this->db->table('karyawan')
            ->select('kebun.lokasi, kebun.luas, kebun.id_satuan, satuan.satuan, karyawan.*')
            ->join('kebun', 'karyawan.id_kebun = kebun.id')
            ->join('satuan', 'kebun.id_satuan = satuan.id')
            ->get();
    }

    public function getIdKaryawan($id)
    {
        return $this->db->table('karyawan')
            ->select('kebun.lokasi, kebun.luas, kebun.id_satuan, satuan.satuan, karyawan.*')
            ->join('kebun', 'karyawan.id_kebun = kebun.id')
            ->join('satuan', 'kebun.id_satuan = satuan.id')
            ->where('karyawan.id', $id)
            ->get()
            ->getRowArray();
    }
}
