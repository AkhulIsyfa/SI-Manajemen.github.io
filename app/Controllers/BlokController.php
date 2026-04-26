<?php

namespace App\Controllers;

use App\Models\KebunKomoditasModel;
use App\Models\KebunModel;
use App\Models\KomoditasModel;

class BlokController extends BaseController
{
    protected $blokModel;
    protected $kebunModel;
    protected $komoditasModel;

    public function __construct()
    {
        $this->blokModel = new KebunKomoditasModel();
        $this->kebunModel = new KebunModel();
        $this->komoditasModel = new KomoditasModel();
    }

    // Tampilkan daftar blok
    public function index()
    {
        $data = [
            'blok' => $this->blokModel->getAllBlok(), // gabungan kebun + komoditas
            'kebun' => $this->kebunModel->findAll(),
            'komoditas' => $this->komoditasModel->findAll(),
        ];
        return view('master/blok', $data);
    }

    // Simpan blok baru
    public function store()
    {
        $validation = $this->validate([
            'id_kebun' => 'required',
            'id_komoditas' => 'required',
            'kode_kebun' => 'required|is_unique[kebun_komoditas.kode_kebun]',
            'luas' => 'required|decimal',
            'tanggal_tanam' => 'required|valid_date',
            'status' => 'required',
        ]);

        if (!$validation) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $this->blokModel->save([
            'id_kebun' => $this->request->getPost('id_kebun'),
            'id_komoditas' => $this->request->getPost('id_komoditas'),
            'kode_kebun' => $this->request->getPost('kode_kebun'),
            'luas' => $this->request->getPost('luas'),
            'tanggal_tanam' => $this->request->getPost('tanggal_tanam'),
            'estimasi_panen' => $this->request->getPost('estimasi_panen'),
            'status' => $this->request->getPost('status'),
        ]);

        return redirect()->to('/blok')->with('pesan', 'Blok berhasil ditambahkan.');
    }

    // Update blok
    public function update($id)
    {
        $validation = $this->validate([
            'id_kebun' => 'required',
            'id_komoditas' => 'required',
            'kode_kebun' => "required|is_unique[kebun_komoditas.kode_kebun,id,{$id}]",
            'luas' => 'required|decimal',
            'tanggal_tanam' => 'required|valid_date',
            'status' => 'required',
        ]);

        if (!$validation) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $this->blokModel->update($id, [
            'id_kebun' => $this->request->getPost('id_kebun'),
            'id_komoditas' => $this->request->getPost('id_komoditas'),
            'kode_kebun' => $this->request->getPost('kode_kebun'),
            'luas' => $this->request->getPost('luas'),
            'tanggal_tanam' => $this->request->getPost('tanggal_tanam'),
            'estimasi_panen' => $this->request->getPost('estimasi_panen'),
            'status' => $this->request->getPost('status'),
        ]);

        return redirect()->to('/blok')->with('pesan', 'Blok berhasil diperbarui.');
    }

    // Hapus blok
    public function delete($id)
    {
        $this->blokModel->delete($id);
        return redirect()->to('/blok')->with('pesan', 'Blok berhasil dihapus.');
    }
}
