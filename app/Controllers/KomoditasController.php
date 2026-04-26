<?php

namespace App\Controllers;

use App\Models\KomoditasModel;

class KomoditasController extends BaseController
{
    protected $komoditasModel;
    protected $validation;

    public function __construct()
    {
        $this->komoditasModel = new KomoditasModel();
        $this->validation     = \Config\Services::validation();
    }

    public function index()
    {
        $data['komoditas'] = $this->komoditasModel->getAllWithSatuan();

        // ambil data satuan untuk dropdown add/update
        $satuanModel = new \App\Models\SatuanModel();
        $data['satuan'] = $satuanModel->findAll();

        // kirimkan validation
        $data['validation'] = \Config\Services::validation();

        return view('master/komoditas', $data);
    }

    public function create()
    {
        $satuanModel = new \App\Models\SatuanModel();
        $data['satuan'] = $satuanModel->findAll();

        return view('komoditas/create', $data);
    }

    public function update($id)
    {
        $this->komoditasModel->update($id, [
            'nama_komoditas' => $this->request->getPost('nama_komoditas'),
            'deskripsi'      => $this->request->getPost('deskripsi'),
            'id_satuan'      => $this->request->getPost('id_satuan'),
        ]);

        return redirect()->to('/komoditas')->with('pesan', 'Komoditas berhasil diperbarui.');
    }

    public function store()
    {
        $komoditasModel = new \App\Models\KomoditasModel();

        $data = [
            'nama_komoditas' => $this->request->getPost('nama_komoditas'),
            'deskripsi'      => $this->request->getPost('deskripsi'),
            'id_satuan'      => $this->request->getPost('id_satuan'),
        ];

        $komoditasModel->insert($data);

        return redirect()->to('/komoditas')->with('success', 'Data komoditas berhasil ditambahkan');
    }

    public function delete($id)
    {
        $this->komoditasModel->delete($id);
        return redirect()->to('/komoditas')->with('pesan', 'Komoditas berhasil dihapus.');
    }

    public function panen($id)
    {
        $data = [
            'panen'     => $this->komoditasModel->getPanenByKomoditas($id),
            'komoditas' => $this->komoditasModel->getById($id)
        ];

        return view('komoditas/panen', $data);
    }

    // Laporan panen
    public function laporanPanen()
    {
        $data['laporan'] = $this->komoditasModel->getTotalPanenPerKomoditas();
        return view('komoditas/laporan', $data);
    }
}
