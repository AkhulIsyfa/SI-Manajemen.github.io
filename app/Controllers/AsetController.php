<?php

namespace App\Controllers;

use App\Models\AsetModel;
use App\Models\KategoriModel;
use App\Models\SatuanModel;
use App\Controllers\BaseController;

class AsetController extends BaseController
{
    protected $asetModel;
    protected $satuanModel;
    protected $kategoriModel;

    public function __construct()
    {
        $this->asetModel = new AsetModel();
        $this->satuanModel = new SatuanModel();
        $this->kategoriModel = new KategoriModel();
    }

    public function index()
    {
        session();
        $dataAset = $this->asetModel->getAllAset()->getResultArray();
        $dataSatuan = $this->satuanModel->getActive()->getResultArray();
        $dataKategori = $this->kategoriModel->countActive()->getResultArray();
        $data = [
            'dataAset'      => $dataAset,
            'dataSatuan'    => $dataSatuan,
            'dataKategori'  => $dataKategori,
            'validation'    => \Config\Services::validation()
        ];
        return view('master/aset', $data);
    }

    public function saveAset()
    {
        if (!$this->validate([
            'nama_aset' => [
                'rules' => 'required',
                'errors' => ['required' => 'Nama aset tidak boleh kosong']
            ],
            'id_kategori' => [
                'rules' => 'required|is_natural_no_zero',
                'errors' => ['required' => 'Kategori tidak boleh kosong']
            ],
            'id_satuan' => [
                'rules' => 'required|is_natural_no_zero',
                'errors' => ['required' => 'Satuan tidak boleh kosong']
            ],
            'jumlah' => [
                'rules' => 'required|integer',
                'errors' => ['required' => 'Jumlah tidak boleh kosong']
            ]
        ])) {
            return redirect()->to('aset')->withInput()->with('validation', $this->validator);
        }

        $this->asetModel->save([
            'nama_aset'   => $this->request->getPost('nama_aset'),
            'id_kategori' => $this->request->getPost('id_kategori'),
            'id_satuan'   => $this->request->getPost('id_satuan'),
            'jumlah'      => $this->request->getPost('jumlah'),
            'total'       => 0
        ]);

        session()->setFlashdata('pesan', 'Data aset berhasil ditambahkan.');
        return redirect()->to('aset');
    }

    public function updateAset($id)
    {
        if (!$this->validate([
            'nama_aset' => [
                'rules' => 'required',
                'errors' => ['required' => 'Nama aset tidak boleh kosong']
            ],
            'id_kategori' => [
                'rules' => 'required|is_natural_no_zero',
                'errors' => ['required' => 'Kategori tidak boleh kosong']
            ],
            'id_satuan' => [
                'rules' => 'required|is_natural_no_zero',
                'errors' => ['required' => 'Jumlah tidak boleh kosong']
            ],
            'jumlah' => [
                'rules' => 'required|integer',
                'errors' => ['required' => 'Jumlah tidak boleh kosong']
            ]
        ])) {
            return redirect()->to('aset')->withInput()->with('validation', $this->validator);
        }

        $this->asetModel->save([
            'id'          => $id,
            'nama_aset'   => $this->request->getPost('nama_aset'),
            'id_satuan'   => $this->request->getPost('id_satuan'),
            'id_kategori' => $this->request->getPost('id_kategori'),
            'jumlah'      => $this->request->getPost('jumlah'),
            // total tidak diubah di sini
        ]);

        session()->setFlashdata('pesan', 'Data aset berhasil diupdate.');
        return redirect()->to('aset');
    }

    public function deleteAset($id)
    {
        $this->asetModel->delete($id);
        session()->setFlashdata('pesan', 'Data berhasil dihapus.');
        return redirect()->to('aset');
    }
}
