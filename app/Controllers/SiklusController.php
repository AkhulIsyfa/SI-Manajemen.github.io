<?php

namespace App\Controllers;

use App\Models\SiklusModel;
use App\Models\KebunModel;
use App\Models\KomoditasModel;
use App\Models\KebunKomoditasModel;
use App\Models\PekerjaLepasModel;
use App\Models\SiklusPekerjaModel;
use App\Models\PanenModel;
use App\Models\PanenPekerjaModel;
use App\Models\CostModel;
use App\Models\TransaksiKeuanganModel;

class SiklusController extends BaseController
{
    protected $siklusModel;
    protected $kebunModel;
    protected $komoditasModel;
    protected $kebunKomoditasModel;
    protected $pekerjaLepasModel;
    protected $siklusPekerjaModel;

    public function __construct()
    {
        $this->siklusModel = new SiklusModel();
        $this->kebunModel = new KebunModel();
        $this->komoditasModel = new KomoditasModel();
        $this->kebunKomoditasModel = new KebunKomoditasModel();
        $this->pekerjaLepasModel = new PekerjaLepasModel();
        $this->siklusPekerjaModel = new SiklusPekerjaModel();
    }

    public function index()
    {
        $dataSiklus = $this->siklusModel
            ->select('
            siklus_tanam.*,
            kebun_komoditas.kode_kebun,
            komoditas.nama_komoditas
        ')
            ->join('kebun_komoditas', 'kebun_komoditas.id = siklus_tanam.id_kebun_komoditas', 'left')
            ->join('komoditas', 'komoditas.id = siklus_tanam.id_komoditas', 'left')
            ->findAll();

        // ✅ Ambil pekerja per siklus
        foreach ($dataSiklus as &$row) {
            $row['pekerja'] = $this->siklusPekerjaModel
                ->select('siklus_pekerja.*, pekerja_lepas.nama AS nama_pekerja')
                ->join('pekerja_lepas', 'pekerja_lepas.id = siklus_pekerja.pekerja_id', 'left')
                ->where('siklus_id', $row['id'])
                ->findAll();
        }

        $data = [
            'dataSiklus' => $dataSiklus,
            'kebun' => $this->kebunModel->findAll(),
            'komoditas' => $this->komoditasModel->findAll(),
            'kebunKomoditas' => $this->kebunKomoditasModel
                ->select('kebun_komoditas.*, kebun.nama_kebun')
                ->join('kebun', 'kebun.id = kebun_komoditas.id_kebun', 'left')
                ->findAll(),
            'pekerjaLepas' => $this->pekerjaLepasModel->findAll(),
        ];

        return view('hris/siklus', $data);
    }

    public function store()
    {
        $idKebunKomoditas = $this->request->getPost('id_kebun_komoditas');

        // ✅ Cek apakah masih ada siklus aktif untuk blok ini
        $aktif = $this->siklusModel->where('id_kebun_komoditas', $idKebunKomoditas)
            ->where('status', 'aktif')
            ->first();

        if ($aktif) {
            return redirect()->back()->with('error', 'Blok ini masih memiliki siklus aktif, tidak bisa menambah baru.');
        }

        $siklusData = [
            'id_kebun_komoditas' => $idKebunKomoditas,
            'id_komoditas'       => $this->request->getPost('id_komoditas'),
            'id_user'            => session()->get('id'),
            'tanggal_tanam'      => $this->request->getPost('tanggal_tanam'),
            'estimasi_panen'     => $this->request->getPost('estimasi_panen'),
            'catatan'            => $this->request->getPost('catatan'),
            'status'             => 'aktif'
        ];

        $this->siklusModel->insert($siklusData);
        $siklusId = $this->siklusModel->getInsertID();

        $idPekerjaArr = $this->request->getPost('id_pekerja_lepas');
        $upahArr      = $this->request->getPost('upah_pekerja');
        $jamArr       = $this->request->getPost('jam_kerja');

        if (!empty($idPekerjaArr)) {
            foreach ($idPekerjaArr as $i => $pid) {
                if (empty($pid)) continue;
                $this->siklusPekerjaModel->insert([
                    'siklus_id'  => $siklusId,
                    'pekerja_id' => (int)$pid,
                    'upah'       => (float)($upahArr[$i] ?? 0),
                    'jam_kerja'  => (float)($jamArr[$i] ?? null),
                ]);
            }
        }

        $this->syncCostTransaksiPenanaman($siklusId);
        return redirect()->to('/siklus')->with('success', 'Data siklus tanam berhasil disimpan');
    }

    public function update($id)
    {
        $this->siklusModel->update($id, [
            'id_komoditas' => $this->request->getPost('id_komoditas'),
            'tanggal_tanam' => $this->request->getPost('tanggal_tanam'),
            'estimasi_panen' => $this->request->getPost('estimasi_panen'),
            'catatan' => $this->request->getPost('catatan'),
            'id_user' => session()->get('id') // catat siapa update
        ]);

        // Ambil input pekerja
        $pekerjaSiklusID = $this->request->getPost('pekerja_siklus_id'); // hidden field id siklus_pekerja
        $pekerjaID       = $this->request->getPost('pekerja_id');
        $upah            = $this->request->getPost('upah');
        $jamKerja        = $this->request->getPost('jam_kerja');

        // Ambil daftar pekerja lama dari DB
        $existing = $this->siklusPekerjaModel->where('siklus_id', $id)->findAll();
        $existingIDs = array_column($existing, 'id');

        $inputIDs = array_filter($pekerjaSiklusID ?? []);
        $toDelete = array_diff($existingIDs, $inputIDs);

        if (!empty($toDelete)) {
            $this->siklusPekerjaModel->whereIn('id', $toDelete)->delete();
        }

        foreach ($pekerjaID as $i => $pid) {
            $data = [
                'siklus_id' => $id,
                'pekerja_id' => $pid,
                'upah' => $upah[$i],
                'jam_kerja' => $jamKerja[$i]
            ];

            if (!empty($pekerjaSiklusID[$i])) {
                $this->siklusPekerjaModel->update($pekerjaSiklusID[$i], $data);
            } else {
                $this->siklusPekerjaModel->insert($data);
            }
        }

        $this->syncCostTransaksiPenanaman($id);

        session()->setFlashdata('success', 'Data berhasil diperbarui!');
        return redirect()->back()->with('success', 'Data siklus berhasil diperbarui.');
    }

    public function delete($id)
    {
        try {
            $this->siklusModel->delete($id);
            return redirect()->to('/siklus')->with('success', 'Data siklus berhasil dihapus.');
        } catch (\Throwable $e) {
            log_message('error', 'Gagal hapus siklus: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus data.');
        }
    }

    private function syncCostTransaksiPenanaman($siklusId)
    {
        $siklusModel = $this->siklusModel;
        $siklusPekerjaModel = new \App\Models\SiklusPekerjaModel();
        $costModel = new \App\Models\CostModel();
        $transaksiModel = new \App\Models\TransaksiKeuanganModel();
        $db = \Config\Database::connect();

        // Ambil data siklus
        $siklus = $siklusModel->find($siklusId);
        if (!$siklus) return;

        // Ambil kode_kebun + nama_komoditas untuk keterangan
        $siklusData = $db->table('siklus_tanam st')
            ->select('kk.kode_kebun, k.nama_komoditas')
            ->join('komoditas k', 'k.id = st.id_komoditas')
            ->join('kebun_komoditas kk', 'kk.id = st.id_kebun_komoditas')
            ->where('st.id', $siklusId)
            ->get()
            ->getRow();

        $kodeKebun = $siklusData->kode_kebun ?? 'Tidak Diketahui';
        $namaKomoditas = $siklusData->nama_komoditas ?? 'Tidak Diketahui';

        // Total upah pekerja
        $totalUpah = $siklusPekerjaModel
            ->where('siklus_id', $siklusId)
            ->selectSum('upah')
            ->first()['upah'] ?? 0;

        if ($totalUpah <= 0) return;

        // ====== COST ====== (tetap sama seperti semula)
        $existingCost = $costModel
            ->where('kategori', 'Upah Pekerja Tanam')
            ->where('id_siklus', $siklusId)
            ->first();

        $dataCost = [
            'cost_time'     => $siklus['tanggal_tanam'],
            'berita_acara'  => 'Upah Pekerja Tanam',
            'kategori'      => 'Upah Pekerja Tanam',
            'nominal_cost'  => $totalUpah,
            'id_panen'      => null,
            'id_siklus'     => $siklusId,
            'id_masuk'      => null,
            'id_salary'     => null,
        ];

        if ($existingCost) {
            $costModel->update($existingCost['id'], $dataCost);
        } else {
            $costModel->insert($dataCost);
        }

        // ====== TRANSAKSI KEUANGAN ======
        $existingTransaksi = $transaksiModel
            ->where('reff_type', 'siklus')
            ->where('id_siklus', $siklusId)
            ->first();

        $dataTransaksi = [
            'tanggal'           => date('Y-m-d H:i:s'),
            'jenis'             => 'pengeluaran',
            'kategori'          => 'Upah Pekerja Tanam',
            'nominal'           => $totalUpah,
            'reff_type'         => 'siklus',
            'reff_id'           => $siklusId,
            'id_panen'          => null,
            'id_siklus'         => $siklusId,
            'keterangan'        => $kodeKebun . ' (' . $namaKomoditas . ')',
            'created_by'        => session()->get('id'),
            'status_transaksi'  => 'final',
            'tanggal_penjualan' => $siklus['tanggal_tanam'],
        ];

        if ($existingTransaksi) {
            $transaksiModel->update($existingTransaksi['id'], $dataTransaksi);
        } else {
            $transaksiModel->insert($dataTransaksi);
        }
    }
}
