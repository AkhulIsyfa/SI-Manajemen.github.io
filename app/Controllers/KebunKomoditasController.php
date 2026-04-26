<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KebunKomoditasModel;
use App\Models\KomoditasModel;
use App\Models\SatuanModel;

class KebunKomoditasController extends BaseController
{
    protected $kebunKomoditasModel;
    protected $komoditasModel;
    protected $satuanModel;

    public function __construct()
    {
        $this->kebunKomoditasModel = new KebunKomoditasModel();
        $this->komoditasModel = new KomoditasModel();
        $this->satuanModel = new SatuanModel();
    }

    public function index()
    {
        $data = [
            'dataBlok'     => $this->kebunKomoditasModel->getAllBlok(),
            'dataKomoditas' => $this->komoditasModel->findAll(),
            'dataSatuan'   => $this->satuanModel->getActive()->getResultArray()
        ];

        return view('master/blok_kebun', $data);
    }

    public function store()
    {
        $idKebun = $this->request->getPost('id_kebun');
        $luas = $this->request->getPost('luas');
        $idSatuan = $this->request->getPost('id_satuan');

        if (!$idKebun || !$luas || !$idSatuan) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Semua field wajib diisi'
            ]);
        }

        // generate kode_kebun otomatis
        $db = \Config\Database::connect();
        $last = $db->table('kebun_komoditas')
            ->where('id_kebun', $idKebun)
            ->orderBy('id', 'DESC')
            ->get()
            ->getRow();

        $nextNumber = $last ? (intval(substr($last->kode_kebun, -2)) + 1) : 1;
        $kodeKebun = "Kebun-{$idKebun}   Blok-" . str_pad($nextNumber, 2, "0", STR_PAD_LEFT);

        $this->kebunKomoditasModel->insert([
            'id_kebun'   => $idKebun,
            'kode_kebun' => $kodeKebun,
            'luas'       => $luas,
            'id_satuan'  => $idSatuan
        ]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Blok kebun berhasil ditambahkan'
        ]);
    }

    public function update($id)
    {
        $luas = $this->request->getPost('luas');
        $idSatuan = $this->request->getPost('id_satuan');

        if (!$luas || !$idSatuan) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Semua field wajib diisi'
            ]);
        }

        $this->kebunKomoditasModel->update($id, [
            'luas'      => $luas,
            'id_satuan' => $idSatuan
        ]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Blok kebun berhasil diupdate'
        ]);
    }

    public function delete($id)
    {
        $this->kebunKomoditasModel->delete($id);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Blok kebun berhasil dihapus'
        ]);
    }

    public function detailBlok($id_kebun)
    {
        $db = \Config\Database::connect();

        $builder = $db->table('kebun_komoditas kk')
            ->select('kk.*, km.nama_komoditas, s.satuan, k.lokasi')
            ->join('komoditas km', 'km.id = kk.id_komoditas', 'left')
            ->join('satuan s', 's.id = kk.id_satuan', 'left')
            ->join('kebun k', 'k.id = kk.id_kebun', 'left')
            ->where('kk.id_kebun', $id_kebun);

        $data = $builder->get()->getResultArray();

        return $this->response->setJSON($data);
    }
}
