<?php

namespace App\Controllers;

use App\Models\TransaksiKeuanganModel;
use App\Controllers\BaseController;

class PemasukanController extends BaseController
{
    protected $transaksiKeuanganModel;

    public function __construct()
    {
        helper('format');
        $this->transaksiKeuanganModel = new TransaksiKeuanganModel();
    }

    public function index()
    {
        // Ambil data rekap per kategori
        $rekapPemasukan = $this->transaksiKeuanganModel->getRekapPemasukan();

        // Hitung total keseluruhan pemasukan
        $totalPemasukan = 0;
        foreach ($rekapPemasukan as $row) {
            $totalPemasukan += $row['total_nominal'];
        }

        $data = [
            'rekapPemasukan' => $rekapPemasukan,
            'totalPemasukan' => $totalPemasukan,
            'title'          => 'Data Pemasukan',
        ];

        return view('finance/pemasukan', $data);
    }

    public function detail($kategori)
    {
        if ($kategori === 'Penjualan Panen') {

            $penjualanModel = new \App\Models\PenjualanModel();
            $detail = $penjualanModel->select('penjualan.*, komoditas.nama_komoditas')
                ->join('komoditas', 'komoditas.id = penjualan.id_komoditas', 'left')
                ->orderBy('penjualan.tanggal_penjualan', 'DESC')
                ->findAll();
        } else {
            $detail = $this->transaksiKeuanganModel
                ->where('jenis', 'pemasukan')
                ->where('kategori', $kategori)
                ->findAll();
        }

        return view('finance/detailPemasukan', [
            'kategori' => $kategori,
            'detail' => $detail,
            'title' => 'Detail Pemasukan - ' . $kategori,
        ]);
    }


    public function delete($id)
    {
        $this->transaksiKeuanganModel->delete($id);
        session()->setFlashdata('pesan', 'Data pemasukan berhasil dihapus.');
        return redirect()->to('/pemasukan');
    }
}
