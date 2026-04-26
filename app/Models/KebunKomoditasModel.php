<?php

namespace App\Models;

use CodeIgniter\Model;

class KebunKomoditasModel extends Model
{
    protected $table            = 'kebun_komoditas';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'id_kebun',
        'id_komoditas',
        'kode_kebun',
        'luas',
        'id_satuan',
        'tanggal_tanam',
        'estimasi_panen',
        'status'
    ];

    protected $returnType = 'array';

    public function store()
    {
        $idKebun = $this->request->getVar('id_kebun');

        $data = [
            'id_kebun'       => $idKebun,
            'id_komoditas'   => $this->request->getVar('id_komoditas'),
            'luas'           => $this->request->getVar('luas'),
            'id_satuan'      => $this->request->getVar('id_satuan'),
            'tanggal_tanam'  => $this->request->getVar('tanggal_tanam'),
            'estimasi_panen' => $this->request->getVar('estimasi_panen'),
            'status'         => $this->request->getVar('status'),
            'kode_kebun'     => null, // opsional
        ];

        if ($this->kebunKomoditasModel->insert($data)) {
            $blok = $this->kebunKomoditasModel->getBlokByKebun($idKebun);
            return $this->response->setJSON(['success' => true, 'data' => $blok]);
        }

        return $this->response->setJSON(['success' => false, 'message' => $this->kebunKomoditasModel->errors()]);
    }

    public function getAllBlok()
    {
        return $this->select('kebun_komoditas.*, kebun.lokasi, komoditas.nama_komoditas, satuan.satuan')
            ->join('kebun', 'kebun.id = kebun_komoditas.id_kebun')
            ->join('komoditas', 'komoditas.id = kebun_komoditas.id_komoditas')
            ->join('satuan', 'satuan.id = kebun_komoditas.id_satuan')
            ->findAll();
    }

    public function getBlokById($id)
    {
        return $this->where('id', $id)->first();
    }

    public function getBlokByKebun($id_kebun)
    {
        return $this->select('
        kebun_komoditas.id,
        kebun_komoditas.id_kebun,
        kebun_komoditas.kode_kebun,
        kebun_komoditas.luas,
        satuan.satuan
    ')
            ->join('satuan', 'satuan.id = kebun_komoditas.id_satuan', 'left')
            ->where('kebun_komoditas.id_kebun', $id_kebun)
            ->findAll();
    }

    public function getAllForDropdown()
    {
        $builder = $this->db->table($this->table);
        $builder->select('
        kebun_komoditas.id,
        kebun_komoditas.kode_kebun,
        kebun_komoditas.luas,
        kebun.lokasi AS nama_kebun,
        satuan.satuan
    ');
        $builder->join('kebun', 'kebun.id = kebun_komoditas.id_kebun', 'left');
        $builder->join('satuan', 'satuan.id = kebun_komoditas.id_satuan', 'left');
        $builder->orderBy('kebun.lokasi', 'ASC');

        $query = $builder->get();
        return $query->getResultArray();
    }

    public function getAllWithKebun()
    {
        return $this->select('
            kebun_komoditas.id,
            kebun_komoditas.kode_kebun,
            kebun_komoditas.luas,
            kebun.lokasi
        ')
            ->join('kebun', 'kebun.id = kebun_komoditas.id_kebun', 'left')
            ->orderBy('kebun_komoditas.id', 'DESC')
            ->findAll();
    }
}
