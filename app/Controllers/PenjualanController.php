<?php

namespace App\Controllers;

use App\Models\PenjualanModel;
use App\Models\PanenModel;
use App\Models\TransaksiKeuanganModel;

class PenjualanController extends BaseController
{
    protected $penjualanModel;
    protected $panenModel;
    protected $transaksiModel;

    public function __construct()
    {
        $this->penjualanModel = new PenjualanModel();
        $this->panenModel = new PanenModel();
        $this->transaksiModel = new TransaksiKeuanganModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Panen Siap Dijual',
            'panenTersedia' => $this->panenModel
                ->select('panen.*, komoditas.nama_komoditas')
                ->join('komoditas', 'komoditas.id = panen.id_komoditas', 'left')
                ->where('status_panen', 'tersedia')
                ->where('berat_tersisa >', 0)
                ->orderBy('tanggal_panen', 'DESC')
                ->findAll(),
        ];

        return view('finance/penjualan', $data);
    }

    public function simpan()
    {
        $validation = $this->validate([
            'id_panen'          => 'required|numeric',
            'tanggal_penjualan' => 'required|valid_date',
            'berat_terjual'     => 'required|decimal',
            'harga_per_kg'      => 'required|decimal',
        ]);

        if (!$validation) {
            return redirect()->back()->withInput()->with('error', 'Form tidak lengkap atau format salah.');
        }

        $idPanen        = (int) $this->request->getPost('id_panen');
        $beratTerjual   = (float) $this->request->getPost('berat_terjual');
        $hargaPerKg     = (float) $this->request->getPost('harga_per_kg');
        $tanggalJual    = $this->request->getPost('tanggal_penjualan');
        $pembeli        = $this->request->getPost('pembeli');
        $metodeBayar    = $this->request->getPost('metode_pembayaran');
        $keterangan     = $this->request->getPost('keterangan');
        $totalHarga     = $beratTerjual * $hargaPerKg;

        $panen = $this->panenModel
            ->select('panen.*, komoditas.nama_komoditas')
            ->join('komoditas', 'komoditas.id = panen.id_komoditas', 'left')
            ->where('panen.id', $idPanen)
            ->first();

        if (!$panen) {
            return redirect()->back()->with('error', 'Data panen tidak ditemukan.');
        }

        if ($beratTerjual > $panen['berat_tersisa']) {
            return redirect()->back()->with('error', 'Berat terjual melebihi stok panen yang tersedia.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Simpan penjualan
            $this->penjualanModel->insert([
                'id_panen'           => $idPanen,
                'id_komoditas'       => $panen['id_komoditas'] ?? null,
                'tanggal_penjualan'  => $tanggalJual,
                'berat_terjual'      => $beratTerjual,
                'harga_per_kg'       => $hargaPerKg,
                'total_harga'        => $totalHarga,
                'pembeli'            => $pembeli,
                'metode_pembayaran'  => $metodeBayar,
                'keterangan'         => $keterangan,
            ]);

            $idPenjualan = $this->penjualanModel->getInsertID();
            if (!$idPenjualan) {
                throw new \Exception('Gagal mendapatkan ID penjualan baru.');
            }

            // Update stok panen
            $sisa = max($panen['berat_tersisa'] - $beratTerjual, 0);
            $status = $sisa <= 0 ? 'habis' : 'tersedia';
            $this->panenModel->update($idPanen, [
                'berat_tersisa' => $sisa,
                'status_panen'  => $status,
            ]);

            // 🔹 Hitung saldo terakhir dari transaksi sebelumnya
            $lastSaldo = $this->transaksiModel
                ->select('saldo_akhir')
                ->orderBy('id', 'DESC')
                ->first();
            $saldoTerakhir = $lastSaldo['saldo_akhir'] ?? 0;

            // 🔹 Saldo baru = saldo lama + total harga (karena pemasukan)
            $saldoBaru = $saldoTerakhir + $totalHarga;

            // 🔹 Simpan transaksi keuangan
            $this->transaksiModel->insert([
                'tanggal'           => date('Y-m-d H:i:s'),
                'jenis'             => 'pemasukan',
                'kategori'          => 'Penjualan Panen',
                'nominal'           => $totalHarga,
                'saldo_akhir'       => $saldoBaru,
                'reff_type'         => 'penjualan',
                'reff_id'           => $idPenjualan,
                'id_panen'          => $idPanen,
                'keterangan'        => 'Penjualan hasil panen: ' . ($panen['nama_komoditas'] ?? 'Unknown'),
                'created_by'        => session()->get('id_user') ?? null,
                'status_transaksi'  => 'final',
                'tanggal_penjualan' => $tanggalJual,
            ]);

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \Exception('Transaksi database gagal diselesaikan.');
            }

            return redirect()->to(base_url('penjualan'))->with('success', 'Data penjualan berhasil disimpan.');
        } catch (\Throwable $e) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }
}
