<?php

namespace App\Models;

use CodeIgniter\Model;

class AsetModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'aset';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['id', 'nama_aset', 'id_kategori', 'jumlah', 'id_satuan', 'harga_satuan'];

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

    public function getAllAset()
    {
        return $this->db->table('aset')
            ->select('aset.*, kategori_aset.nama_kategori, satuan.satuan, 
              COALESCE(SUM(masuk.jumlah_masuk * masuk.harga_masuk), 0) as total')
            ->join('kategori_aset', 'aset.id_kategori = kategori_aset.id', 'left')
            ->join('satuan', 'aset.id_satuan = satuan.id', 'left')  // perbaikan di sini
            ->join('masuk', 'aset.id = masuk.id_aset', 'left')
            ->groupBy('aset.id')
            ->get();
    }


    public function saveAset()
    {
        // ... validasi tetap
        $data = [
            'nama_aset'   => $this->request->getPost('nama_aset'),
            'id_kategori' => $this->request->getPost('id_kategori'),
            'id_satuan'   => $this->request->getPost('id_satuan'),
            'jumlah'      => $this->request->getPost('jumlah'),
            'total'       => 0,
        ];

        if (!$this->asetModel->save($data)) {
            dd($this->asetModel->errors()); // ⛔ tampilkan jika gagal
        }

        session()->setFlashdata('pesan', 'Data aset berhasil ditambahkan.');
        return redirect()->to('aset');
    }
}
