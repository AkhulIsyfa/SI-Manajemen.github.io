<?php

namespace App\Controllers;

use App\Models\MasukModel;
use App\Models\AsetModel;
use App\Models\CostModel;
use App\Controllers\BaseController;

class MasukController extends BaseController
{
    protected $masukModel;
    protected $asetModel;
    protected $costModel;

    public function __construct()
    {
        $this->masukModel = new MasukModel();
        $this->asetModel = new AsetModel();
        $this->costModel = new CostModel();
    }

    public function index()
    {
        session();
        $dataMasuk = $this->masukModel->getAllMasuk()->getResultArray();
        $data = [
            'dataMasuk'     => $dataMasuk,
            'validation'    => \Config\Services::validation()
        ];
        return view('track/masuk', $data);
    }

    public function simpanMasuk()
    {
        session();
        $dataAset = $this->asetModel->getAllAset()->getResultArray();
        $data = [
            'dataAset'      => $dataAset,
            'validation'    => \Config\Services::validation()
        ];
        return view('track/trackMasuk/addMasuk', $data);
    }

    public function storeMasuk()
    {
        if (!$this->validate([
            'jumlah_masuk' => [
                'rules' => 'required',
                'errors' => ['required' => "Jumlah tidak boleh kosong"]
            ]
        ])) {
            return redirect()->to('track/trackMasuk/addMasuk')->withInput();
        }

        $d = count($this->request->getVar('id_aset'));
        for ($i = 0; $i < $d; $i++) {
            $id_aset = $this->request->getVar('id_aset')[$i];
            $jumlah_masuk = (int) $this->request->getVar('jumlah_masuk')[$i];
            $harga_masuk = (int) $this->request->getVar('harga_masuk')[$i];
            $jumlah_sebelumnya = (int) $this->request->getVar('jumlah')[$i];
            $berita_acara = $this->request->getVar('berita_acara')[$i];

            // Simpan ke tabel masuk
            $this->masukModel->save([
                'id_aset'       => $id_aset,
                'jumlah_masuk'  => $jumlah_masuk,
                'harga_masuk'   => $harga_masuk,
                'ket'           => $this->request->getVar('ket')[$i],
            ]);

            $id_masuk = $this->masukModel->getInsertID();

            // Update aset
            $aset = $this->asetModel->find($id_aset);
            $this->asetModel->save([
                'id'     => $id_aset,
                'jumlah' => $aset['jumlah'] + $jumlah_masuk,
                'total'  => $aset['total'] + ($jumlah_masuk * $harga_masuk)
            ]);

            // Simpan ke tabel cost
            $this->costModel->save([
                'id_masuk'     => $id_masuk,
                'cost_time'    => date('Y-m-d'),
                'berita_acara' => $berita_acara,
                'nominal_cost' => $harga_masuk * $jumlah_masuk
            ]);
        }

        session()->setFlashdata('pesan', 'Data masuk berhasil ditambahkan');
        return redirect()->to('masuk');
    }

    public function saveMasuk()
    {
        $id_aset       = $this->request->getPost('id_aset');
        $jumlah_masuk  = (int) $this->request->getPost('jumlah_masuk');
        $harga_masuk   = (int) $this->request->getPost('harga_masuk');
        $ket           = $this->request->getPost('ket');
        $tanggal       = $this->request->getPost('date_masuk');

        // Simpan ke tabel masuk
        $this->masukModel->save([
            'date_masuk'   => $tanggal,
            'id_aset'      => $id_aset,
            'jumlah_masuk' => $jumlah_masuk,
            'harga_masuk'  => $harga_masuk,
            'ket'          => $ket
        ]);

        // Ambil ID masuk terakhir
        $lastMasukId = $this->masukModel->getInsertID();

        // Update aset
        $aset = $this->asetModel->find($id_aset);
        if ($aset) {
            $this->asetModel->update($id_aset, [
                'jumlah' => $aset['jumlah'] + $jumlah_masuk,
                'total'  => $aset['total'] + ($jumlah_masuk * $harga_masuk)
            ]);
        }

        // Simpan ke cost
        $this->costModel->save([
            'cost_time'    => $tanggal,
            'berita_acara' => 'Pembelian aset: ' . $aset['nama_aset'],
            'nominal_cost' => $jumlah_masuk * $harga_masuk,
            'id_masuk'     => $lastMasukId // penting untuk relasi saat update nanti
        ]);

        session()->setFlashdata('pesan', 'Data masuk berhasil disimpan.');
        return redirect()->to('masuk');
    }

    public function updateMasuk($id)
    {
        $id_aset       = $this->request->getPost('id_aset');
        $jumlah_masuk  = (int) $this->request->getPost('jumlah_masuk');
        $harga_masuk   = (int) $this->request->getPost('harga_masuk');
        $jumlah_lama   = (int) $this->request->getPost('jumlah_lama');
        $total_lama    = (int) $this->request->getPost('total_lama');
        $ket           = $this->request->getPost('ket');

        // Update histori masuk
        $this->masukModel->update($id, [
            'jumlah_masuk' => $jumlah_masuk,
            'harga_masuk'  => $harga_masuk,
            'ket'          => $ket
        ]);

        // Hitung selisih
        $selisih_jumlah = $jumlah_masuk - $jumlah_lama;
        $selisih_total  = ($jumlah_masuk * $harga_masuk) - $total_lama;

        // Update aset
        $aset = $this->asetModel->find($id_aset);
        $this->asetModel->update($id_aset, [
            'jumlah' => $aset['jumlah'] + $selisih_jumlah,
            'total'  => $aset['total'] + $selisih_total
        ]);

        // Update cost jika ada
        $costData = $this->costModel->where('id_masuk', $id)->first();
        if ($costData) {
            $this->costModel->update($costData['id'], [
                'nominal_cost' => $jumlah_masuk * $harga_masuk
            ]);
        }

        session()->setFlashdata('pesan', 'Data masuk berhasil diupdate.');
        return redirect()->to('masuk');
    }

    public function deleteMasuk($id)
    {
        $data = $this->masukModel->find($id);
        if ($data) {
            $id_aset = $data['id_aset'];
            $jumlah_masuk = $data['jumlah_masuk'];
            $harga_masuk = $data['harga_masuk'];
            $total_hapus = $jumlah_masuk * $harga_masuk;

            $aset = $this->asetModel->find($id_aset);
            $this->asetModel->save([
                'id'     => $id_aset,
                'jumlah' => $aset['jumlah'] - $jumlah_masuk,
                'total'  => $aset['total'] - $total_hapus
            ]);

            // Hapus juga cost jika ada
            $this->costModel->where('id_masuk', $id)->delete();
        }

        $this->masukModel->delete($id);
        session()->setFlashdata('pesan', 'Data berhasil dihapus');
        return redirect()->to('masuk');
    }
}
