<?php

namespace App\Models;

use CodeIgniter\Model;

class PekerjaLepasModel extends Model
{
    protected $table            = 'pekerja_lepas';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['nama', 'kontak', 'alamat'];
    protected $useTimestamps    = true; // karena tabelmu ada created_at & updated_at
}
