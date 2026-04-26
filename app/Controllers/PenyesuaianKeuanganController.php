<?php

namespace App\Controllers;

use App\Models\PenyesuaianKeuanganModel;
use App\Models\TransaksiModel;

class PenyesuaianKeuanganController extends BaseController
{
    protected $penyesuaianModel;
    protected $transaksiModel;

    public function __construct()
    {
        $this->penyesuaianModel = new PenyesuaianKeuanganModel();
        $this->transaksiModel   = new TransaksiModel();
    }

    public function index()
    {
        $data['penyesuaian'] = $this->penyesuaianModel->findAll();
        return view('finance/penyesuaianmodal/penyesuaian', $data);
    }

    public function create()
    {
        return view('finance/penyesuaianmodal/Addmodal');
    }

    public function store()
    {
        $this->penyesuaianModel->insert([
            'tanggal'     => $this->request->getPost('tanggal'),
            'tipe'        => $this->request->getPost('jenis'),
            'nominal'     => $this->request->getPost('nominal'),
            'keterangan'  => $this->request->getPost('keterangan'),
            'created_by'  => user_id() ?? 1,
        ]);

        return redirect()->to('/penyesuaian')->with('success', 'Penyesuaian berhasil ditambahkan.');
    }

    public function delete($id)
    {
        $this->penyesuaianModel->delete($id);
        return redirect()->to('/penyesuaian')->with('success', 'Penyesuaian berhasil dihapus.');
    }
}
