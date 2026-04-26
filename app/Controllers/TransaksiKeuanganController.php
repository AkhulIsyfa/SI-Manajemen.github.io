<?php

namespace App\Controllers;

use App\Models\TransaksiKeuanganModel;
use App\Models\PenjualanModel;
use App\Models\CostModel;

class TransaksiKeuanganController extends BaseController
{
    protected $transaksiModel;
    protected $penjualanModel;
    protected $costModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiKeuanganModel();
        $this->penjualanModel = new PenjualanModel();
        $this->costModel      = new CostModel();
    }

    /**
     * 🔹 Halaman Riwayat Transaksi Keuangan
     */
    public function index()
    {
        // Ambil semua transaksi keuangan dari tabel utama
        $riwayat = $this->transaksiModel
            ->orderBy('tanggal', 'DESC')
            ->findAll();

        // Hitung total pemasukan & pengeluaran dari tabel sumber (penjualan & cost)
        $totalPemasukan = $this->penjualanModel->getCountDashboard()->nominal ?? 0;
        $totalPengeluaran = $this->costModel->getCountDashboard()->nominal ?? 0;

        // Saldo akhir adalah selisih pemasukan - pengeluaran
        $saldoTerakhir = $totalPemasukan - $totalPengeluaran;

        $data = [
            'title'         => 'Riwayat Transaksi Keuangan',
            'riwayat'       => $riwayat,
            'saldoTerakhir' => $saldoTerakhir
        ];

        return view('finance/riwayat', $data);
    }

    /**
     * 🔹 Simpan Transaksi Penyesuaian Keuangan (Manual Adjustment)
     */
    public function store()
    {
        $jenis      = $this->request->getPost('jenis');        // pemasukan / pengeluaran
        $kategori   = $this->request->getPost('kategori');
        $nominal    = (float) $this->request->getPost('nominal');
        $keterangan = $this->request->getPost('keterangan');
        $tanggal    = $this->request->getPost('tanggal') ?? date('Y-m-d H:i:s');

        // Hitung saldo terakhir berdasarkan data aktual
        $totalPemasukan = $this->penjualanModel->getCountDashboard()->nominal ?? 0;
        $totalCost = $this->costModel->getCountDashboard()->nominal;
        $saldoTerakhir = $totalPemasukan - $totalCost;

        // Tentukan saldo baru
        $saldoBaru = ($jenis === 'pemasukan')
            ? $saldoTerakhir + $nominal
            : $saldoTerakhir - $nominal;

        // Simpan ke tabel transaksi_keuangan
        $this->transaksiModel->insert([
            'tanggal'          => $tanggal,
            'jenis'            => $jenis,
            'kategori'         => $kategori ?: 'Penyesuaian Keuangan',
            'nominal'          => $nominal,
            'keterangan'       => $keterangan,
            'status_transaksi' => 'final',
            'saldo_akhir'      => $saldoBaru,
            'created_by'       => session()->get('id') ?? null
        ]);

        session()->setFlashdata('success', 'Penyesuaian keuangan berhasil disimpan.');

        return redirect()->to(base_url('riwayat'));
    }

    public function penyesuaianStore()
    {
        // 🔹 Validasi input form
        $validation = $this->validate([
            'tanggal'    => 'required|valid_date',
            'jenis'      => 'required|in_list[pemasukan,pengeluaran]',
            'nominal'    => 'required|decimal',
            'keterangan' => 'permit_empty|string',
        ]);

        if (!$validation) {
            return redirect()->back()->withInput()->with('error', 'Form tidak valid. Pastikan semua field terisi dengan benar.');
        }

        // 🔹 Ambil data input
        $tanggal     = $this->request->getPost('tanggal');
        $jenis       = $this->request->getPost('jenis');
        $nominal     = (float) $this->request->getPost('nominal');
        $keterangan  = $this->request->getPost('keterangan') ?? 'Penyesuaian saldo manual';

        // 🔹 Hitung saldo terakhir berdasarkan total pemasukan & pengeluaran (mengikuti sistem dashboard)
        $totalPemasukan = $this->penjualanModel->getCountDashboard()->nominal ?? 0;
        $totalCost = $this->costModel->getCountDashboard()->nominal;
        $saldoTerakhir    = $totalPemasukan - $totalCost;

        // 🔹 Tentukan saldo baru
        if ($jenis === 'pemasukan') {
            $saldoBaru = $saldoTerakhir + $nominal;
        } else {
            $saldoBaru = $saldoTerakhir - $nominal;
        }

        // 🔹 Simpan ke tabel transaksi_keuangan
        $this->transaksiModel->insert([
            'tanggal'          => $tanggal . ' ' . date('H:i:s'),
            'jenis'            => $jenis,
            'kategori'         => 'Penyesuaian Keuangan',
            'nominal'          => $nominal,
            'saldo_akhir'      => $saldoBaru,
            'reff_type'        => 'penyesuaian',
            'keterangan'       => $keterangan,
            'created_by'       => session()->get('id_user') ?? null,
            'status_transaksi' => 'final',
            'tanggal_penjualan' => $tanggal,
        ]);

        // 🔹 Feedback ke pengguna
        session()->setFlashdata('success', 'Penyesuaian keuangan berhasil disimpan.');
        return redirect()->to(base_url('riwayat'));
    }
}
