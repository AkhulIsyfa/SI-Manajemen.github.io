<?php

namespace App\Models;

use CodeIgniter\Model;

class PanenPekerjaModel extends Model
{
    protected $table = 'panen_pekerja';
    protected $primaryKey = 'id';
    protected $allowedFields = ['panen_id', 'pekerja_id', 'upah', 'jam_kerja', 'created_at'];
}
