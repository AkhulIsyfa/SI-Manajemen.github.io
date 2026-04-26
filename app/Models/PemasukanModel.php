<?php

namespace App\Models;

use CodeIgniter\Model;

class PemasukanModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'penjualan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_panen',
        'tanggal_penjualan',
        'id_komoditas',
        'berat_terjual',
        'harga_per_kg',
        'total_harga',
        'pembeli',
        'metode_pembayaran',
        'keterangan',
        'created_at',
        'updated_at'
    ];

    public function getCountDashboard()
    {
        /** @var \CodeIgniter\Database\BaseBuilder $builder */
        $builder = $this->db->table('penjualan');
        $builder->selectSum('total_harga', 'nominal');
        $builder->where('YEAR(tanggal_penjualan)', date('Y'));
        return $builder->get()->getRow();
    }

    public function getFilterPemasukan($dateStart, $dateEnd)
    {
        /** @var \CodeIgniter\Database\BaseBuilder $builder */
        $builder = $this->db->table('penjualan');
        $builder->select('*');
        $builder->where('tanggal_penjualan >=', $dateStart);
        $builder->where('tanggal_penjualan <=', $dateEnd);
        return $builder->get()->getResultArray();
    }
}
