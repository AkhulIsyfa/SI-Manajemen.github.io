<?php

namespace App\Controllers;

use App\Models\AsetModel;

use App\Models\KeluarModel;

use App\Controllers\BaseController;

use App\Models\KategoriModel;

class KeluarController extends BaseController
{
    protected $asetModel;
    protected $keluarModel;
    protected $kategoriModel;
    protected $db;


    public function __construct()
    {
        $this->asetModel = new AsetModel();
        $this->keluarModel = new KeluarModel();
        $this->kategoriModel = new KategoriModel();
        $this->db = \Config\Database::connect();
    }
    public function index()
    {
        session();
        $dataKeluar = $this->keluarModel->getAllKeluar()->getResultArray();
        $data = [
            'dataKeluar'        => $dataKeluar,
            'validation'        => \Config\Services::validation(),
        ];

        return view('track/keluar', $data);
    }
    public function simpanKeluar()
    {
        session();
        $dataAset = $this->asetModel->getAllAset()->getResultArray();
        $data = [
            'dataAset'      => $dataAset,
            'validation'    => \Config\Services::validation()
        ];
        return view('track/trackKeluar/addKeluar', $data);
    }
    public function storeKeluar()
    {
        if (!$this->validate([
            'jumlah_keluar'          => [
                'rules'             => 'required',
                'errors'            => [
                    'required'      => "Jumlah tidak boleh kosong"
                ]
            ]
        ])) {
            return redirect()->to('track/trackKeluar/addKeluar')->withInput();
        }

        $d = count($this->request->getVar('id_aset'));

        // ➜ CEK VALIDASI STOK UNTUK SEMUA ITEM DULU
        for ($i = 0; $i < $d; $i++) {
            $id_aset = $this->request->getVar('id_aset')[$i];
            $jumlah_keluar = $this->request->getVar('jumlah_keluar')[$i];

            $aset = $this->asetModel->find($id_aset);
            $stok_sekarang = $aset['jumlah'];

            if ($jumlah_keluar > $stok_sekarang) {
                session()->setFlashdata('error', 'Jumlah keluar untuk aset "' . $aset['nama_aset'] . '" melebihi stok tersedia. Stok saat ini: ' . $stok_sekarang);
                return redirect()->to('/keluar/addkeluar')->withInput();
            }
        }

        // => SIMPAN DATA KELUAR & UPDATE STOK (SETELAH VALIDASI LOLOS)
        for ($i = 0; $i < $d; $i++) {
            $id_aset = $this->request->getVar('id_aset')[$i];
            $jumlah_keluar = $this->request->getVar('jumlah_keluar')[$i];
            $ket_keluar = $this->request->getVar('ket_keluar')[$i];

            $aset = $this->asetModel->find($id_aset);
            $kategori = $this->kategoriModel->find($aset['id_kategori']);
            $status = ($kategori['nama_kategori'] == 'Alat') ? 'keluar' : null;

            $this->keluarModel->save([
                'id_aset'       => $id_aset,
                'jumlah_keluar' => $jumlah_keluar,
                'ket_keluar'    => $ket_keluar,
                'status'        => $status
            ]);

            // Update stok aset
            $this->asetModel->save([
                'id'     => $id_aset,
                'jumlah' => $aset['jumlah'] - $jumlah_keluar
            ]);
        }

        session()->setFlashdata('pesan', 'Data keluar berhasil ditambahkan');
        return redirect()->to('keluar');
    }

    public function deleteKeluar($id)
    {
        $keluar = $this->keluarModel->find($id);

        if (!$keluar) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Data keluar tidak ditemukan.");
        }

        $aset = $this->asetModel->find($keluar['id_aset']);
        $kategori = $this->kategoriModel->find($aset['id_kategori']);

        // Cek apakah aset kategori 'Alat'
        if ($kategori && $kategori['nama_kategori'] == 'Alat') {
            // HANYA jika kategori 'Alat', lakukan pengembalian stok saat hapus
            $sisaBelumKembali = $keluar['jumlah_keluar'] - $keluar['jumlah_kembali'];

            if ($sisaBelumKembali > 0) {
                $this->asetModel->save([
                    'id'     => $keluar['id_aset'],
                    'jumlah' => $aset['jumlah'] + $sisaBelumKembali
                ]);
            }
        }

        // Hapus data keluar
        $this->keluarModel->delete($id);

        session()->setFlashdata('pesan', 'Data berhasil dihapus.');
        return redirect()->to(base_url('keluar'));
    }
    public function formKembalikan($id)
    {
        $keluar = $this->keluarModel->find($id);
        $aset = $this->asetModel->find($keluar['id_aset']);

        return view('track/trackKeluar/formKembalikan', [
            'keluar' => $keluar,
            'aset' => $aset
        ]);
    }

    public function kembalikan($id)
    {
        $keluar = $this->keluarModel->find($id);
        $jumlah_kembali = $this->request->getPost('jumlah_kembali');

        $this->asetModel->save([
            'id' => $keluar['id_aset'],
            'jumlah' => $this->asetModel->find($keluar['id_aset'])['jumlah'] + $jumlah_kembali,
        ]);

        $this->keluarModel->save([
            'id' => $id,
            'jumlah_kembali' => $keluar['jumlah_kembali'] + $jumlah_kembali,
            'status' => ($keluar['jumlah_kembali'] + $jumlah_kembali) >= $keluar['jumlah_keluar'] ? 'kembali' : 'keluar'
        ]);

        session()->setFlashdata('pesan', 'Aset berhasil dikembalikan.');
        return redirect()->to('/keluar');
    }
}
