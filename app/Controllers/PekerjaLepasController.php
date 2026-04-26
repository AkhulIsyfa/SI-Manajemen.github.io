<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PekerjaLepasModel;

class PekerjaLepasController extends BaseController
{
    protected $pekerjaLepasModel;


    public function __construct()
    {
        $this->pekerjaLepasModel = new PekerjaLepasModel();
    }

    public function index()
    {
        $data['title'] = 'Data Pekerja Lepas';
        $data['pekerja'] = $this->pekerjaLepasModel->findAll();

        return view('pekerja_lepas/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Tambah Pekerja Lepas';
        return view('pekerja_lepas/create', $data);
    }

    public function store()
    {
        $this->pekerjaLepasModel->save([
            'nama'   => $this->request->getPost('nama'),
            'kontak' => $this->request->getPost('kontak'),
            'alamat' => $this->request->getPost('alamat'),
        ]);

        return redirect()->to('/karyawan')->with('success', 'Data pekerja berhasil ditambahkan.');
    }

    public function update($id)
    {
        $this->pekerjaLepasModel->update($id, [
            'nama' => $this->request->getPost('nama'),
            'kontak' => $this->request->getPost('kontak'),
            'alamat' => $this->request->getPost('alamat'),
        ]);

        return redirect()->to('/karyawan')->with('success', 'Data berhasil diupdate.');
    }

    public function delete($id)
    {
        $this->pekerjaLepasModel->delete($id);

        return redirect()->to('/karyawan')->with('success', 'Data berhasil dihapus.');
    }
}
