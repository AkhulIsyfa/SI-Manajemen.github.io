<?php

namespace App\Models;

use CodeIgniter\Model;

class PenyesuaianKeuanganModel extends Model
{
    protected $table            = 'penyesuaian_keuangan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields = [
        'tanggal',
        'jenis',
        'nominal',
        'keterangan',
        'created_by'
    ];


    protected $useTimestamps = false;
}
