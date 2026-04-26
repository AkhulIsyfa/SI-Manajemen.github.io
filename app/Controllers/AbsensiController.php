<?php

namespace App\Controllers;

use App\Models\AbsensiModel;
use App\Controllers\BaseController;
use Config\Database;

class AbsensiController extends BaseController
{
    protected $absensiModel;
    protected $db;
    protected $bulanList;

    public function __construct()
    {
        $this->absensiModel = new AbsensiModel();
        $this->db = \Config\Database::connect();

        // Mapping angka -> nama bulan
        $this->bulanList = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];
    }

    public function index()
    {
        session();
        $dataAbsensi = $this->absensiModel->getAllAbsensi()->getResultArray();
        $dataCountAbsensi = $this->absensiModel->getCountToday();
        $dataViewToday = [];

        $month = date('m');
        $year = date('Y');
        $totalHariKerja = $this->getTotalHariKerja($month, $year);

        $data = [
            'dataAbsensi'       => $dataAbsensi,
            'dataCountAbsensi'  => $dataCountAbsensi,
            'dataViewToday'     => $dataViewToday,
            'totalHariKerja'    => $totalHariKerja,
        ];
        return view('hris/absensi', $data);
    }

    public function simpanAbsensi()
    {
        $userId = $this->request->getVar('user_login');
        $today = date('Y-m-d');

        // Cek apakah sudah presensi hari ini
        $already = $this->absensiModel
            ->where('user_login', $userId)
            ->where('date_time', $today)
            ->first();

        if ($already) {
            return redirect()->back()->with('error', 'Presensi hari ini sudah dilakukan.');
        }

        // Simpan otomatis sebagai "hadir"
        $this->absensiModel->save([
            'user_login'   => $userId,
            'time_sign'    => date('H:i:s'),
            'date_time'    => $today,
            'keterangan'   => 'hadir', // otomatis hadir
            'sumber'       => 'otomatis',
        ]);

        session()->setFlashdata('pesan', 'Presensi berhasil dicatat.');
        return redirect()->to('absensi');
    }

    public function dataAbsensi()
    {
        // Ambil tahun & bulan dari GET
        $tahun = $this->request->getGet('tahun');
        $bulan = $this->request->getGet('bulan');

        // List tahun (misal dari 2020 sampai sekarang)
        $tahunSekarang = date('Y');
        $tahunList = range(2020, $tahunSekarang);

        // List bulan
        $bulanList = [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember'
        ];

        $dataAbsensi = [];

        // Kalau filter dipilih, ambil data absensi
        if ($tahun && $bulan) {
            $dataAbsensi = $this->absensiModel->rekapUserPerBulan($tahun, $bulan);
        }

        $data = [
            'tahun'        => $tahun,
            'bulan'        => $bulan,
            'tahunList'    => $tahunList,
            'bulanList'    => $bulanList,
            'dataAbsensi'  => $dataAbsensi,
        ];

        return view('hris/absensiFilter', $data);
    }
    public function listTahun()
    {
        $tahunSekarang = date('Y');
        $tahun = [];
        for ($i = 2023; $i <= $tahunSekarang; $i++) {
            $tahun[] = $i;
        }
        return view('hris/absensiTahun', ['tahun' => $tahun]);
    }

    public function listBulan($tahun)
    {
        // Ambil semua bulan yang ada data absensi pada tahun ini
        $bulan = $this->db->table('absensi')
            ->select('MONTH(date_time) as bulan')
            ->where('YEAR(date_time)', $tahun)
            ->groupBy('bulan')
            ->orderBy('bulan', 'ASC')
            ->get()
            ->getResultArray();

        // Mapping angka bulan → nama
        $bulanList = [];
        foreach ($bulan as $b) {
            $bulanList[] = [
                'angka' => $b['bulan'],
                'nama'  => $this->bulanList[(int)$b['bulan']]
            ];
        }

        $data = [
            'tahun' => $tahun,
            'bulan' => $bulanList
        ];

        return view('hris/modalAbsensi/absensiBulan', $data);
    }

    public function dataAbsensiDetail($tahun, $bulan, $userId)
    {
        $dataAbsensi = $this->absensiModel->getDetailAbsensiByMonth($userId, $tahun, $bulan);

        $data = [
            'dataAbsensi' => $dataAbsensi,
            'tahun'       => $tahun,
            'bulan'       => $bulan,
        ];

        return view('hris/modalAbsensi/detailAbsensi', $data);
    }

    public function editAbsensiUser($tahun, $bulan, $userId)
    {
        $user = $this->db->table('users')->where('id', $userId)->get()->getRow();

        if (!$user) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('User tidak ditemukan.');
        }

        $bulanInt = (int)$bulan;
        $startDate = "$tahun-" . str_pad($bulanInt, 2, '0', STR_PAD_LEFT) . "-01";
        $endDate = date("Y-m-t", strtotime($startDate));

        $presensi = $this->db->table('absensi')
            ->where('user_login', $userId)
            ->where('date_time >=', $startDate)
            ->where('date_time <=', $endDate)
            ->get()->getResultArray();

        return view('hris/editUserPresensi', [
            'user' => $user,
            'tahun' => $tahun,
            'bulan' => $bulanInt,
            'namaBulan' => $this->bulanList[$bulanInt] ?? '',
            'dataPresensi' => $presensi
        ]);
    }

    public function updateAbsensiUser()
    {
        $userId = $this->request->getPost('user_id');
        $tanggal = $this->request->getPost('tanggal');
        $status = $this->request->getPost('status');

        if (!$userId || !$tanggal || !$status) {
            return redirect()->back()->with('error', 'Data tidak lengkap.');
        }

        $updated = $this->absensiModel
            ->where('user_login', $userId)
            ->where('date_time', $tanggal)
            ->set(['keterangan' => $status])
            ->update();

        if ($updated) {
            return redirect()->to('/dataabsensi')->with('success', 'Data presensi berhasil diperbarui.');
        } else {
            return redirect()->back()->with('error', 'Gagal memperbarui data presensi.');
        }
    }

    public function saveManual()
    {
        $user_id  = $this->request->getPost('user_id');
        $bulan    = $this->request->getPost('bulan');
        $tahun    = $this->request->getPost('tahun');
        $tanggal  = $this->request->getPost('tanggal');
        $presensi = $this->request->getPost('presensi');

        if (!$user_id || !$bulan || !$tahun || !is_array($tanggal) || !is_array($presensi)) {
            return redirect()->back()->with('error', 'Data tidak lengkap.');
        }

        foreach ($tanggal as $index => $tgl) {
            $status = $presensi[$index];

            if (!in_array($status, ['hadir', 'izin', 'sakit'])) continue;

            $data = [
                'user_login' => $user_id,
                'date_time'  => $tgl,
                'keterangan' => $status,
                'time_sign'  => date('H:i:s'),
                'sumber'     => 'manual'
            ];

            $existing = $this->absensiModel
                ->where('user_login', $user_id)
                ->where('date_time', $tgl)
                ->first();

            if ($existing) {
                $this->absensiModel
                    ->where('user_login', $user_id)
                    ->where('date_time', $tgl)
                    ->set($data)
                    ->update();
            } else {
                $this->absensiModel->insert($data);
            }
        }

        return redirect()->back()->with('success', 'Presensi berhasil diperbarui.');
    }

    public function deleteAbsensi($id)
    {
        if ($this->absensiModel->delete($id)) {
            return redirect()->back()->with('success', 'Data presensi berhasil dihapus.');
        } else {
            return redirect()->back()->with('error', 'Gagal menghapus data presensi.');
        }
    }

    private function getTotalHariKerja($month, $year)
    {
        $totalHari = 0;
        $totalHariDalamBulan = cal_days_in_month(CAL_GREGORIAN, (int)$month, (int)$year);
        for ($i = 1; $i <= $totalHariDalamBulan; $i++) {
            $tanggal = date('N', strtotime("$year-$month-$i"));
            if ($tanggal >= 1 && $tanggal <= 6) {
                $totalHari++;
            }
        }
        return $totalHari;
    }
}
