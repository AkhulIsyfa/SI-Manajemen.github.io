<?php

namespace App\Models;

use CodeIgniter\Model;

class SiklusPekerjaModel extends Model
{
    protected $table = 'siklus_pekerja';
    protected $primaryKey = 'id';
    protected $allowedFields = ['siklus_id', 'pekerja_id', 'upah', 'jam_kerja', 'created_at'];
    public $protectFields = true;
}
