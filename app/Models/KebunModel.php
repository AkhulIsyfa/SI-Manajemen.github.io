<?php

namespace App\Models;

use CodeIgniter\Model;

class KebunModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'kebun';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id',
        'nama_kebun',
        'lokasi',
        'luas',
        'id_satuan',
        'tahun',
        'jenis_tanaman'
    ];

    // Dates
    protected $useTimestamps = false;

    public function dataKebun()
    {
        return $this->db->table('kebun')
            ->select('kebun.id, kebun.nama_kebun, kebun.lokasi, kebun.luas, kebun.tahun, kebun.jenis_tanaman, satuan.satuan')
            ->join('satuan', 'kebun.id_satuan = satuan.id', 'left')
            ->get();
    }
}
