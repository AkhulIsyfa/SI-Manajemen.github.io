<?php

namespace App\Models;

use CodeIgniter\Model;

class PenjualanModel extends Model
{
    protected $table = 'penjualan';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'id_panen',
        'tanggal_penjualan',
        'id_komoditas',
        'berat_terjual',
        'harga_per_kg',
        'total_harga',
        'pembeli',
        'metode_pembayaran',
        'keterangan'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // hitung total harga otomatis
    public function hitungTotal($berat, $harga)
    {
        return $berat * $harga;
    }

    // ambil semua data penjualan + nama komoditas
    public function getAllPenjualan()
    {
        return $this->select('
            penjualan.*, 
            komoditas.nama_komoditas, 
            panen.berat_tersisa, 
            panen.status_panen
        ')
            ->join('panen', 'panen.id = penjualan.id_panen')
            ->join('komoditas', 'komoditas.id = penjualan.id_komoditas', 'left')
            ->orderBy('penjualan.tanggal_penjualan', 'DESC')
            ->findAll();
    }

    public function testColumn()
    {
        return $this->select('id_komoditas')->limit(1)->findAll();
    }

    public function getCountDashboard()
    {
        /** @var \CodeIgniter\Database\BaseBuilder $builder */
        $builder = $this->db->table('penjualan');

        // Hitung total harga penjualan untuk tahun berjalan
        $builder->selectSum('total_harga', 'nominal');
        $builder->where('YEAR(tanggal_penjualan)', date('Y'));

        return $builder->get()->getRow();
    }
}
