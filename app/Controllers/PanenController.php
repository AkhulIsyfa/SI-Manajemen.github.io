<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PanenModel;
use App\Models\SiklusModel;
use App\Models\SatuanModel;
use App\Models\PanenPekerjaModel;
use App\Models\pekerjaLepasModel;
use App\Models\costModel;
use App\Models\TransaksiKeuanganModel;


class PanenController extends BaseController
{
    protected $panenModel;
    protected $siklusModel;
    protected $satuanModel;
    protected $panenpekerjaModel;
    protected $pekerjaLepasModel;

    public function __construct()
    {
        $this->panenModel  = new PanenModel();
        $this->siklusModel = new SiklusModel();
        $this->satuanModel = new SatuanModel();
        $this->panenpekerjaModel = new PanenPekerjaModel();
        $this->pekerjaLepasModel = new PekerjaLepasModel();
    }

    public function index()
    {
        // Ambil semua panen (method custom dari model, tetap gunakan milikmu)
        $dataPanen = $this->panenModel->getAllPanen();

        // Ambil semua pekerja lepas
        $pekerjaLepas = $this->pekerjaLepasModel->findAll();

        // Buat data relasi panen → pekerja dalam bentuk array bersarang
        $panenPekerja = [];
        foreach ($dataPanen as $p) {
            $panenPekerja[$p['id']] = $this->panenpekerjaModel
                ->where('panen_id', $p['id'])
                ->findAll();
        }

        $data = [
            'dataPanen'      => $dataPanen,
            'dataKebun'      => $this->panenModel->getAllKebunKomoditas(),
            'dataSiklus'     => $this->siklusModel->where('status', 'aktif')->findAll(),
            'dataSatuan'     => $this->satuanModel->findAll(),
            'pekerjaLepas'   => $pekerjaLepas,
            'panenPekerja'   => $panenPekerja,
        ];

        return view('hris/panen', $data);
    }

    public function detail($id)
    {
        $data = $this->panenModel
            ->select('panen.*, kebun.nama_kebun, kebun.blok_kebun, satuan.nama_satuan')
            ->join('kebun_komoditas kebun', 'kebun.id = panen.id_kebun_komoditas', 'left')
            ->join('satuan', 'satuan.id = panen.id_satuan', 'left')
            ->join('komoditas', 'komoditas.id = panen.id_komoditas')
            ->where('panen.id', $id)
            ->first();

        if (!$data) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Data panen tidak ditemukan.'
            ]);
        }

        return $this->response->setJSON($data);
    }

    public function getSiklusByKebun()
    {
        $idKebun = $this->request->getGet('id_kebun_komoditas');

        $db = \Config\Database::connect();
        $builder = $db->table('siklus_tanam st');
        $builder->select('st.id, st.tanggal_tanam, st.status, k.nama_komoditas');
        $builder->join('komoditas k', 'k.id = st.id_komoditas', 'left');
        $builder->where('st.id_kebun_komoditas', $idKebun);
        $builder->where('st.status', 'aktif');

        $data = $builder->get()->getResultArray();
        return $this->response->setJSON($data);
    }

    public function simpanPanen()
    {
        $idSiklus = $this->request->getPost('id_siklus_tanam');

        // Validasi siklus
        $siklus = $this->siklusModel->find($idSiklus);
        if (!$siklus) {
            session()->setFlashdata('error', 'Siklus tanam tidak ditemukan.');
            return redirect()->to(base_url('panen'));
        }
        if ($siklus['status'] != 'aktif') {
            session()->setFlashdata('error', 'Siklus tanam ini sudah dipanen atau tidak aktif.');
            return redirect()->to(base_url('panen'));
        }

        // Cek apakah panen sudah terdaftar
        if ($this->panenModel->where('id_siklus_tanam', $idSiklus)->first()) {
            session()->setFlashdata('error', 'Siklus ini sudah memiliki data panen.');
            return redirect()->to(base_url('panen'));
        }

        $idUser = user_id() ?? session()->get('id');
        $berat = (float) $this->request->getPost('berat');
        $statusPanen = ($berat > 0) ? 'tersedia' : 'habis';

        // Data kerugian
        $kerugian = (float) ($this->request->getPost('kerugian') ?? 0.00);
        $idSatuanKerugian = $this->request->getPost('id_satuan_kerugian') ?? null;

        // Data panen untuk save
        $dataPanen = [
            'id_siklus_tanam'    => $idSiklus,
            'id_komoditas'       => $siklus['id_komoditas'],
            'id_kebun_komoditas' => $siklus['id_kebun_komoditas'],
            'id_user'            => $idUser,
            'tanggal_panen'      => esc($this->request->getPost('tanggal_panen')),
            'id_satuan'          => $this->request->getPost('id_satuan'),
            'berat'              => $berat,
            'berat_tersisa'      => $berat,
            'ket_panen'          => esc($this->request->getPost('ket_panen')),
            'grade'              => esc($this->request->getPost('grade')),
            'status_panen'       => $statusPanen,
            'kerugian'           => $kerugian,
            'id_satuan_kerugian' => $idSatuanKerugian,
        ];

        if ($this->panenModel->insert($dataPanen)) {
            $idPanen = $this->panenModel->getInsertID();

            $this->siklusModel->update($idSiklus, ['status' => 'selesai']);

            $idPekerjaArr = $this->request->getPost('id_pekerja_lepas');
            $upahArr      = $this->request->getPost('upah_pekerja');
            $jamArr       = $this->request->getPost('jam_kerja');

            if (is_array($idPekerjaArr) && count($idPekerjaArr) > 0) {
                foreach ($idPekerjaArr as $i => $pekerjaId) {
                    if (empty($pekerjaId)) continue;

                    $this->panenpekerjaModel->insert([
                        'panen_id'   => $idPanen,
                        'pekerja_id' => (int)$pekerjaId,
                        'upah'       => (float)($upahArr[$i] ?? 0),
                        'jam_kerja'  => (float)($jamArr[$i] ?? 0),
                    ]);
                }
            }

            $this->syncPengeluaranPanen($idPanen);
            $this->syncCostPanen($idPanen);

            session()->setFlashdata('pesan', '✅ Data panen & pekerja berhasil disimpan.');
        } else {
            session()->setFlashdata('error', 'Gagal menyimpan data panen.');
        }

        return redirect()->to(base_url('panen'));
    }

    public function delete($id)
    {
        $this->panenModel->delete($id);
        return redirect()->to(base_url('user/panen'))
            ->with('success', 'Data panen berhasil dihapus!');
    }

    public function updateStok($idPanen)
    {
        $panen = $this->panenModel->find($idPanen);
        if (!$panen) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Data panen tidak ditemukan.']);
        }

        $beratKurang = (float) $this->request->getPost('berat_kurang');
        if ($beratKurang <= 0) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Berat yang dikurangi harus lebih dari 0.']);
        }

        $beratTersisaBaru = $panen['berat_tersisa'] - $beratKurang;
        if ($beratTersisaBaru < 0) $beratTersisaBaru = 0;

        $statusPanen = ($beratTersisaBaru == 0) ? 'habis' : 'tersedia';

        $this->panenModel->update($idPanen, [
            'berat_tersisa' => $beratTersisaBaru,
            'status_panen'  => $statusPanen
        ]);

        return $this->response->setJSON([
            'status' => 'success',
            'berat_tersisa' => $beratTersisaBaru,
            'status_panen'  => $statusPanen
        ]);
    }

    public function getBeratTersisa($idPanen)
    {
        $panen = $this->panenModel->find($idPanen);
        if (!$panen) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Panen tidak ditemukan']);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'berat_tersisa' => $panen['berat_tersisa'],
            'satuan' => $panen['id_satuan']
        ]);
    }

    public function updatePanen($id)
    {
        $panenModel = new \App\Models\PanenModel();
        $panenPekerjaModel = new \App\Models\PanenPekerjaModel();
        $costModel = new \App\Models\CostModel();
        $transaksiModel = new \App\Models\TransaksiKeuanganModel();
        $komoditasModel = new \App\Models\KomoditasModel();

        // 1️⃣ Update data utama panen
        $dataPanen = [
            'tanggal_panen'  => $this->request->getPost('tanggal_panen'),
            'berat'          => $this->request->getPost('berat'),
            'berat_tersisa'  => $this->request->getPost('berat_tersisa'),
            'kerugian'       => $this->request->getPost('kerugian'),
            'grade'          => $this->request->getPost('grade'),
            'ket_panen'      => $this->request->getPost('ket_panen'),
        ];
        $panenModel->update($id, $dataPanen);

        // Ambil panen terbaru
        $panen = $panenModel->find($id);

        // 2️⃣ Update data pekerja
        $existingWorkers = $panenPekerjaModel->where('panen_id', $id)->findAll();
        $existingMap = [];
        foreach ($existingWorkers as $ew) {
            $existingMap[$ew['pekerja_id']] = $ew;
        }

        $pekerjaArr = $this->request->getPost('pekerja_id') ?? [];
        $upahArr    = $this->request->getPost('upah') ?? [];
        $jamArr     = $this->request->getPost('jam_kerja') ?? [];
        $submittedIds = [];

        foreach ($pekerjaArr as $i => $p_id) {
            if (empty($p_id)) continue;
            $submittedIds[] = $p_id;

            if (isset($existingMap[$p_id])) {
                // Update pekerja lama
                $panenPekerjaModel->update($existingMap[$p_id]['id'], [
                    'upah'      => $upahArr[$i],
                    'jam_kerja' => $jamArr[$i],
                ]);
            } else {
                // Insert pekerja baru
                $panenPekerjaModel->insert([
                    'panen_id'   => $id,
                    'pekerja_id' => $p_id,
                    'upah'       => $upahArr[$i],
                    'jam_kerja'  => $jamArr[$i],
                ]);
            }
        }

        // Hapus pekerja yang dihapus dari form
        foreach ($existingWorkers as $ew) {
            if (!in_array($ew['pekerja_id'], $submittedIds)) {
                $panenPekerjaModel->delete($ew['id']);
            }
        }

        // 3️⃣ Ambil nama komoditas
        $komoditas = $komoditasModel->find($panen['id_komoditas']);
        $namaKomoditas = $komoditas['nama_komoditas'] ?? '';

        // 4️⃣ Hitung total upah pekerja
        $totalUpah = $panenPekerjaModel->where('panen_id', $id)->selectSum('upah')->first()['upah'] ?? 0;

        // 5️⃣ Update/Insert cost
        $existingCost = $costModel->where('kategori', 'Upah Pekerja Panen')->where('id_panen', $id)->first();
        $dataCost = [
            'cost_time'    => $panen['tanggal_panen'],
            'berita_acara' => 'Upah pekerja panen ' . $namaKomoditas,
            'kategori'     => 'Upah Pekerja Panen',
            'nominal_cost' => $totalUpah,
            'id_panen'     => $id,
            'id_masuk'     => null,
            'id_salary'    => null,
        ];
        if ($existingCost) {
            $costModel->update($existingCost['id'], $dataCost);
        } else {
            $costModel->insert($dataCost);
        }

        // 6️⃣ Update/Insert transaksi_keuangan
        $existingTransaksi = $transaksiModel->where('reff_type', 'panen')->where('id_panen', $id)->first();
        $dataTransaksi = [
            'tanggal'           => date('Y-m-d H:i:s'),
            'jenis'             => 'pengeluaran',
            'kategori'          => 'panen',
            'nominal'           => $totalUpah,
            'reff_type'         => 'panen',
            'reff_id'           => $id,
            'id_panen'          => $id,
            'keterangan'        => 'Upah pekerja panen ' . $namaKomoditas,
            'created_by'        => user_id() ?? session()->get('id'),
            'status_transaksi'  => 'final',
            'tanggal_penjualan' => $panen['tanggal_panen'],
        ];
        if ($existingTransaksi) {
            $transaksiModel->update($existingTransaksi['id'], $dataTransaksi);
        } else {
            $transaksiModel->insert($dataTransaksi);
        }

        return redirect()->back()->with('success', 'Data panen & pekerja berhasil diperbarui dan disinkronisasi ke cost & transaksi_keuangan!');
    }

    private function syncPengeluaranPanen($panenId)
    {
        $db = \Config\Database::connect();
        $keuanganModel = new \App\Models\TransaksiKeuanganModel();

        // 🔹 Ambil total upah pekerja dari tabel panen_pekerja
        $totalUpah = $db->table('panen_pekerja')
            ->selectSum('upah')
            ->where('panen_id', $panenId)
            ->get()
            ->getRow()?->upah ?? 0;

        if ($totalUpah <= 0) return; // Tidak ada upah → tidak buat transaksi

        // 🔹 Ambil data panen
        $panen = $db->table('panen')
            ->select('id_komoditas, id_kebun_komoditas')
            ->where('id', $panenId)
            ->get()
            ->getRow();

        if (!$panen) return;

        // 🔹 Ambil nama komoditas
        $komoditas = $db->table('komoditas')
            ->select('nama_komoditas')
            ->where('id', $panen->id_komoditas)
            ->get()
            ->getRow();

        $namaKomoditas = $komoditas?->nama_komoditas ?? 'Tidak Diketahui';

        // 🔹 Ambil kode kebun
        $kebunKomoditas = $db->table('kebun_komoditas')
            ->select('kode_kebun')
            ->where('id', $panen->id_kebun_komoditas)
            ->get()
            ->getRow();

        $kodeKebun = $kebunKomoditas?->kode_kebun ?? 'Tidak Diketahui';

        // 🔹 Cek apakah transaksi sudah ada
        $existing = $keuanganModel->where('id_panen', $panenId)
            ->where('kategori', 'Upah Pekerja Panen')
            ->where('jenis', 'pengeluaran')
            ->first();

        // 🔹 Siapkan data transaksi
        $dataTransaksi = [
            'tanggal'           => date('Y-m-d H:i:s'),
            'jenis'             => 'pengeluaran',
            'kategori'          => 'Upah Pekerja Panen',
            'nominal'           => $totalUpah,
            'reff_type'         => 'panen',
            'reff_id'           => $panenId,
            'id_panen'          => $panenId,
            'keterangan'        => $kodeKebun . ' (' . $namaKomoditas . ')',
            'status_transaksi'  => 'final',
            'created_by'        => session()->get('id_user') ?? null,
            'tanggal_penjualan' => date('Y-m-d'),
            'created_at'        => date('Y-m-d H:i:s'),
            'updated_at'        => date('Y-m-d H:i:s'),
        ];

        if ($existing) {
            $keuanganModel->update($existing['id'], $dataTransaksi);
        } else {
            $keuanganModel->insert($dataTransaksi);
        }
    }

    private function syncCostPanen($panenId)
    {
        $db = \Config\Database::connect();
        $costModel = new \App\Models\CostModel();

        // 🔹 Ambil total upah
        $totalUpah = $db->table('panen_pekerja')
            ->selectSum('upah')
            ->where('panen_id', $panenId)
            ->get()
            ->getRow()?->upah ?? 0;

        if ($totalUpah <= 0) return; // Tidak ada upah

        // 🔹 Ambil data panen
        $panen = $db->table('panen')
            ->select('id_komoditas')
            ->where('id', $panenId)
            ->get()
            ->getRow();

        if (!$panen) return;

        // 🔹 Ambil nama komoditas
        $komoditas = $db->table('komoditas')
            ->select('nama_komoditas')
            ->where('id', $panen->id_komoditas)
            ->get()
            ->getRow();

        $namaKomoditas = $komoditas?->nama_komoditas ?? 'Tidak Diketahui';

        // 🔹 Cek cost
        $existingCost = $costModel->where('id_panen', $panenId)
            ->where('kategori', 'Upah Pekerja Panen')
            ->first();

        $dataCost = [
            'cost_time'     => date('Y-m-d'),
            'berita_acara'  => 'Upah Pekerja Panen ' . $namaKomoditas,
            'kategori'      => 'Upah Pekerja Panen',
            'nominal_cost'  => $totalUpah,
            'id_panen'      => $panenId,
            'id_masuk'      => null,
            'id_salary'     => null
        ];

        if ($existingCost) {
            $costModel->update($existingCost['id'], $dataCost);
        } else {
            $costModel->insert($dataCost);
        }
    }
}
