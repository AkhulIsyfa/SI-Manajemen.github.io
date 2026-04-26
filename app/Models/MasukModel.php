<?php

namespace App\Models;

use CodeIgniter\Model;

class MasukModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'masuk';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['id', 'date_masuk', 'id_aset', 'jumlah_masuk', 'id_satuan', 'harga_masuk', 'ket'];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];


    public function getAllMasuk()
    {
        $getData = $this->db->table('masuk')
            ->select('aset.nama_aset, aset.id_kategori, aset.jumlah, kategori_aset.nama_kategori, satuan.satuan, masuk.*')
            ->join('aset', 'masuk.id_aset = aset.id')
            ->join('kategori_aset', 'aset.id_kategori = kategori_aset.id', 'left')
            ->join('satuan', 'aset.id_satuan = satuan.id', 'left')
            ->get();
        return $getData;
    }
    public function getCountDashboard()
    {
        $getData = $this->db->table('masuk')
            ->select('sum(harga_masuk) as nominal')
            ->where('year(date_masuk)=', date('Y'))
            ->get();
        return $getData->getRow();
    }
    public function getAsetNamaById($id_masuk)
    {
        $data = $this->db->table('masuk')
            ->select('berita_acara')
            ->where('id', $id_masuk)
            ->get()
            ->getRowArray();

        return $data ? $data['berita_acara'] : '';
    }
    public function getNamaAsetByMasukId($id)
    {
        return $this->db->table('masuk')
            ->select('aset.nama_aset')
            ->join('aset', 'aset.id = masuk.id_aset')
            ->where('masuk.id', $id)
            ->get()->getRowArray()['nama_aset'] ?? null;
    }
}
