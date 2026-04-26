<?php

namespace App\Controllers;

use App\Models\CostModel;
use App\Models\PanenModel;
use App\Models\MasukModel;
use App\Models\PenggunaModel;
use App\Models\KeluarModel;
use App\Models\SalaryModel;
use App\Models\PenjualanModel;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    protected $modelCost;
    protected $modelPanen;
    protected $modelMasuk;
    protected $modelKeluar;
    protected $penggunaModel;
    protected $salaryModel;
    protected $penjualanModel;

    public function __construct()
    {
        $this->modelCost = new CostModel();
        $this->modelPanen = new PanenModel();
        $this->modelMasuk = new MasukModel();
        $this->modelKeluar = new KeluarModel();
        $this->penggunaModel = new PenggunaModel();
        $this->salaryModel = new SalaryModel();
        $this->penjualanModel = new PenjualanModel();
    }

    public function index()
    {
        $db = \Config\Database::connect();

        // 🔹 Ambil data dashboard dasar
        $totalMasuk = $this->modelMasuk->getCountDashboard()->nominal ?? 0;
        $totalUnitKeluar = $this->modelKeluar->getCountDashboard()->unit ?? 0;
        $totalPemasukanPenjualan = $this->penjualanModel->getCountDashboard()->nominal ?? 0;
        $totalCost = $this->modelCost->getCountDashboard()->nominal ?? 0;

        // 🔹 Ambil data penyesuaian keuangan (hanya yang status final)
        $builder = $db->table('transaksi_keuangan');

        /** @var \CodeIgniter\Database\BaseBuilder $builder */
        $builder = $db->table('transaksi_keuangan');

        $totalPemasukanPenyesuaian = $builder
            ->selectSum('nominal', 'nominal')
            ->where('jenis', 'pemasukan')
            ->where('status_transaksi', 'final')
            ->get()
            ->getRow()
            ->nominal ?? 0;

        $totalPengeluaranPenyesuaian = (float) $builder
            ->selectSum('nominal', 'nominal')
            ->where('jenis', 'pengeluaran')
            ->where('status_transaksi', 'final')
            ->get()
            ->getRow()
            ->nominal ?? 0;

        // 🔹 Hitung total pemasukan dan pengeluaran termasuk penyesuaian
        $totalPemasukan = $totalPemasukanPenjualan + $totalPemasukanPenyesuaian;
        $totalPengeluaran = $totalCost + $totalPengeluaranPenyesuaian;

        // 🔹 Hitung laba bersih
        $totalLabaBersih = $totalPemasukan - $totalPengeluaran;

        // 🔹 Siapkan data untuk view
        $data = [
            'totalMasuk'                   => $totalMasuk,
            'totalUnitKeluar'              => $totalUnitKeluar,
            'totalPemasukan'               => $totalPemasukan,
            'totalCost'                     => $totalCost,
            'totalPengeluaran'             => $totalPengeluaran,
            'totalPemasukanPenyesuaian'    => $totalPemasukanPenyesuaian,
            'totalPengeluaranPenyesuaian'  => $totalPengeluaranPenyesuaian,
            'totalLabaBersih'              => $totalLabaBersih
        ];

        return view('dashboard/index', $data);
    }
    public function getDataReport()
    {
        $year = $this->request->getPost('tahun') ?? date('Y');
        $komoditas = $this->request->getPost('komoditas') ?? null;

        $totaldata = $this->modelPanen->toDashboard($year, $komoditas);
        $totalKg = $this->modelPanen->toDashboardKg($year, $komoditas);

        if (!$totaldata) {
            return $this->response->setJSON([
                'label' => [],
                'rupiah' => array_fill(0, 12, 0),
                'kg' => array_fill(0, 12, 0),
            ]);
        }

        $data_arr = [
            'label' => ['Jan', 'Feb', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agust', 'Sept', 'Okt', 'Nov', 'Des'],
            'rupiah' => [
                $totaldata->jan,
                $totaldata->feb,
                $totaldata->mar,
                $totaldata->apr,
                $totaldata->mei,
                $totaldata->jun,
                $totaldata->jul,
                $totaldata->agust,
                $totaldata->sept,
                $totaldata->okt,
                $totaldata->nov,
                $totaldata->dse
            ],
            'kg' => [
                $totalKg->jan,
                $totalKg->feb,
                $totalKg->mar,
                $totalKg->apr,
                $totalKg->mei,
                $totalKg->jun,
                $totalKg->jul,
                $totalKg->agust,
                $totalKg->sept,
                $totalKg->okt,
                $totalKg->nov,
                $totalKg->dse
            ]
        ];
        return $this->response->setJSON($data_arr);
    }

    public function userView()
    {
        return view('dashboard/user');
    }

    public function updateFullname()
    {
        $this->penggunaModel->save([
            'id'            => user()->id,
            'fullname'      => $this->request->getVar('fullname')
        ]);

        session()->setFlashdata('pesan', 'Fullname berhasil diupdate');
        return redirect()->to('user');
    }

    public function updateImage()
    {
        $idPengguna = $this->request->getVar('id');
        $imageName = $this->request->getVar('nama_foto');
        $fotoUser = $this->request->getFile('image_user');
        $old_image = $imageName;
        if ($fotoUser->isValid() && !$fotoUser->hasMoved()) {
            if ($old_image == 'user.png') {
            } else {
                unlink("assets/images/user/" . $old_image);
            }
            $namaFoto = $fotoUser->getName();
            $fotoUser->move('assets/images/user/');
        } else {
            $namaFoto = $old_image;
        }
        $this->penggunaModel->save([
            'id'            => $idPengguna,
            'image_user'    => $namaFoto,
        ]);
        session()->setFlashdata('pesan', 'Image berhasil diupdate');
        return redirect()->to('user');
    }

    public function resetPassword()
    {
        $currentPassword = $this->request->getPost('current_password');
        $newPassword     = $this->request->getPost('new_password');
        $confirmPassword = $this->request->getPost('confirm_password');

        $user = user(); // Ambil data user saat ini (dari Myth:Auth)

        // Cek password lama valid atau tidak
        if (!password_verify($currentPassword, $user->password_hash)) {
            session()->setFlashdata('pesan', 'Password lama salah!');
            return redirect()->back();
        }

        // Cek password baru dan konfirmasi sama atau tidak
        if ($newPassword !== $confirmPassword) {
            session()->setFlashdata('pesan', 'Konfirmasi password tidak sesuai!');
            return redirect()->back();
        }

        // Update password baru
        $userModel = new \App\Models\PenggunaModel();
        $userModel->update($user->id, [
            'password_hash' => \Myth\Auth\Password::hash($newPassword)
        ]);

        session()->setFlashdata('pesan', 'Password berhasil diubah!');
        return redirect()->to(base_url('user')); // Redirect ke halaman profil
    }

    public function getPanenPerKebun()
    {
        $year = $this->request->getPost('tahun') ?? date('Y');
        $komoditas = $this->request->getPost('komoditas');

        $result = $this->modelPanen->getPanenKebun($year, $komoditas);

        $labels = [];
        $series = [];

        foreach ($result as $row) {
            $labels[] = $row['nama_kebun'];
            $series[] = $row['total_kg'];
        }

        return $this->response->setJSON([
            'labels' => $labels,
            'series' => $series
        ]);
    }

    public function getTrenPanen()
    {
        $year = $this->request->getPost('tahun') ?? date('Y');
        $komoditas = $this->request->getPost('komoditas');
        $kebun = $this->request->getPost('kebun');

        $panen = $this->modelPanen->getTrenPanenBulanan($year, $komoditas, $kebun);
        $gagal = $this->modelPanen->getTrenKerugianBulanan($year, $komoditas, $kebun);

        return $this->response->setJSON([
            'panenKg' => array_values($panen),
            'gagalKg' => array_values($gagal)
        ]);
    }

    public function getPanenPerKomoditas()
    {
        $data = $this->modelPanen->getPanenPerKomoditas();
        return $this->response->setJSON($data);
    }

    public function getGradePanen()
    {
        $year = $this->request->getPost('tahun') ?? date('Y');
        $komoditas = $this->request->getPost('komoditas');
        $kebun = $this->request->getPost('kebun');

        $grades = $this->modelPanen->getDistribusiGrade($year, $komoditas, $kebun);

        $categories = [];
        $data = [];

        foreach ($grades as $g) {
            $categories[] = 'Grade ' . strtoupper($g['grade']);
            $data[] = $g['jumlah_kg'];
        }

        return $this->response->setJSON([
            'categories' => $categories,
            'data' => $data
        ]);
    }

    public function getMasterData()
    {
        $komoditas = $this->modelPanen->getAllKomoditas();
        $kebun = $this->modelPanen->getAllKebun();

        return $this->response->setJSON([
            'komoditas' => array_column($komoditas, 'nama_komoditas'),
            'kebun' => array_column($kebun, 'nama_kebun')
        ]);
    }
}
