<?php

namespace App\Models;

use CodeIgniter\Model;

class KomoditasModel extends Model
{
    protected $table      = 'komoditas';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'nama_komoditas',
        'deskripsi',
        'id_satuan'
    ];

    public function getAll()
    {
        return $this->select('komoditas.*, satuan.satuan as nama_satuan')
            ->join('satuan', 'satuan.id = komoditas.id_satuan')
            ->findAll();
    }

    public function getById($id)
    {
        return $this->select('komoditas.*, satuan.nama_satuan')
            ->join('satuan', 'satuan.id = komoditas.id_satuan')
            ->where('komoditas.id', $id)
            ->first();
    }

    public function getAllWithSatuan()
    {
        return $this->select('komoditas.*, satuan.satuan')
            ->join('satuan', 'satuan.id = komoditas.id_satuan')
            ->findAll();
    }
}
