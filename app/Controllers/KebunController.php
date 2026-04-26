<?php

namespace App\Controllers;

use App\Models\KebunModel;
use App\Models\SatuanModel;
use App\Controllers\BaseController;
use App\Models\KebunKomoditasModel;
use App\Models\KomoditasModel;

class KebunController extends BaseController
{
    protected $kebunModel;
    protected $satuanModel;
    protected $kebunKomoditasModel;
    protected $komoditasModel;

    public function __construct()
    {
        $this->kebunModel = new KebunModel();
        $this->satuanModel = new SatuanModel();
        $this->kebunKomoditasModel = new KebunKomoditasModel();
        $this->komoditasModel = new KomoditasModel();
    }

    public function index()
    {
        session();
        $dataKebun = $this->kebunModel->dataKebun()->getResultArray();
        $dataSatuan = $this->satuanModel->getActive()->getResultArray();
        $dataKomoditas = $this->komoditasModel->findAll();

        // Ambil blok (kebun_komoditas) untuk tiap kebun
        foreach ($dataKebun as &$k) {
            $k['blok'] = $this->kebunKomoditasModel->getBlokByKebun($k['id']);
        }

        $data = [
            'dataKebun'     => $dataKebun,
            'dataSatuan'    => $dataSatuan,
            'dataKomoditas'  => $dataKomoditas,
            'validation'    => \Config\Services::validation()
        ];

        return view('master/kebun', $data);
    }

    public function saveKebun()
    {
        if (!$this->validate([
            'nama_kebun'    => ['rules' => 'required', 'errors' => ['required' => 'Nama kebun tidak boleh kosong']],
            'lokasi'        => ['rules' => 'required', 'errors' => ['required' => 'Lokasi tidak boleh kosong']],
            'luas'          => ['rules' => 'required', 'errors' => ['required' => 'Luas tidak boleh kosong']],
            'tahun'         => ['rules' => 'required', 'errors' => ['required' => 'Tahun tidak boleh kosong']],
            'jenis_tanaman' => ['rules' => 'required', 'errors' => ['required' => 'Jenis tanaman tidak boleh kosong']],
        ])) {
            return redirect()->to('kebun')->withInput();
        }

        $this->kebunModel->save([
            'nama_kebun'    => $this->request->getVar('nama_kebun'),
            'lokasi'        => $this->request->getVar('lokasi'),
            'luas'          => $this->request->getVar('luas'),
            'tahun'         => $this->request->getVar('tahun'),
            'id_satuan'     => $this->request->getVar('id_satuan'),
            'jenis_tanaman' => $this->request->getVar('jenis_tanaman'),
        ]);

        session()->setFlashdata('pesan', 'Data berhasil disimpan');
        return redirect()->to('kebun');
    }

    public function updateKebun($id)
    {
        if (!$this->validate([
            'nama_kebun'    => ['rules' => 'required', 'errors' => ['required' => 'Nama kebun tidak boleh kosong']],
            'lokasi'        => ['rules' => 'required', 'errors' => ['required' => 'Lokasi tidak boleh kosong']],
            'luas'          => ['rules' => 'required', 'errors' => ['required' => 'Luas tidak boleh kosong']],
            'tahun'         => ['rules' => 'required', 'errors' => ['required' => 'Tahun tidak boleh kosong']],
            'id_satuan'     => ['rules' => 'required', 'errors' => ['required' => 'Satuan tidak boleh kosong']],
            'jenis_tanaman' => ['rules' => 'required', 'errors' => ['required' => 'Jenis tanaman tidak boleh kosong']],
        ])) {
            return redirect()->to('kebun')->withInput();
        }

        $this->kebunModel->save([
            'id'            => $id,
            'nama_kebun'    => $this->request->getVar('nama_kebun'),
            'lokasi'        => $this->request->getVar('lokasi'),
            'luas'          => $this->request->getVar('luas'),
            'tahun'         => $this->request->getVar('tahun'),
            'id_satuan'     => $this->request->getVar('id_satuan'),
            'jenis_tanaman' => $this->request->getVar('jenis_tanaman'),
        ]);

        session()->setFlashdata('pesan', 'Data berhasil diupdate');
        return redirect()->to('kebun');
    }

    public function deleteKebun($id)
    {
        $this->kebunModel->delete($id);
        session()->setFlashdata('pesan', 'Data berhasil dihapus');
        return redirect()->to('kebun');
    }

    public function detailBlok($id)
    {
        $db = \Config\Database::connect();

        $builder = $db->table('kebun_komoditas kk')
            ->select('kk.id, kk.kode_kebun, kk.luas, s.satuan')
            ->join('satuan s', 's.id = kk.id_satuan', 'left')
            ->where('kk.id_kebun', $id);

        $data['blok'] = $builder->get()->getResultArray();

        return $this->response->setJSON($data);
    }
}
