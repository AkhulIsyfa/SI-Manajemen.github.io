<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiKeuanganModel extends Model
{
    protected $table = 'transaksi_keuangan';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'tanggal',
        'jenis',
        'kategori',
        'nominal',
        'reff_type',
        'reff_id',
        'id_panen',
        'keterangan',
        'created_by',
        'status_transaksi',
        'tanggal_penjualan',
        'id_siklus',
        'saldo_akhir'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getRekapPemasukan()
    {
        return $this->select('kategori, SUM(nominal) as total_nominal')
            ->where('jenis', 'pemasukan')
            ->groupBy('kategori')
            ->orderBy('kategori', 'ASC')
            ->findAll();
    }
}
