<?php

namespace App\Controllers;

use App\Models\SalaryModel;
use App\Models\KaryawanModel;
use App\Models\CostModel;
use App\Controllers\BaseController;
use CodeIgniter\I18n\Time;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Dompdf\Dompdf;
use Dompdf\Options;

class SalaryController extends BaseController
{
    protected $salaryModel;
    protected $karyawanModel;
    protected $costModel;

    public function __construct()
    {
        $this->salaryModel = new SalaryModel();
        $this->karyawanModel = new KaryawanModel();
        $this->costModel = new CostModel();
    }

    public function index()
    {
        session();
        $bulan = $this->request->getGet('bulan') ?? date('m');
        $tahun = $this->request->getGet('tahun') ?? date('Y');

        $dataSalary = $this->salaryModel
            ->select('salary.*, karyawan.nama_karyawan')
            ->join('karyawan', 'karyawan.id = salary.id_karyawan')
            ->where('MONTH(tanggal_input)', $bulan)
            ->where('YEAR(tanggal_input)', $tahun)
            ->orderBy('tanggal_input', 'DESC')
            ->findAll();

        $data = [
            'dataSalary' => $dataSalary,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'validation' => \Config\Services::validation()
        ];

        return view('hris/salary', $data);
    }

    public function addSalary()
    {
        session();
        $dataKaryawan = $this->karyawanModel->getAllKaryawan()->getResultArray();

        // hitung total hari kerja bulan ini
        $bulan = date('m');
        $tahun = date('Y');
        $totalHariKerja = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);

        // contoh: jumlah presensi (sementara dummy / manual), nanti bisa ambil dari tabel absensi
        $jumlahPresensi = 0;

        $data = [
            'dataKaryawan'      => $dataKaryawan,
            'totalHariKerja'    => $totalHariKerja, // untuk tampilan readonly
            'jumlahPresensi'    => $jumlahPresensi, // untuk tampilan readonly
            'validation'        => \Config\Services::validation()
        ];
        return view('hris/modalSalary/addSalary', $data);
    }

    public function simpanSalary()
    {
        if (!$this->validate([
            'id_karyawan' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Data karyawan tidak boleh kosong'
                ]
            ],
            'price_salary' => [
                'rules' => 'required|numeric',
                'errors' => [
                    'required' => 'Total Salary tidak boleh kosong',
                    'numeric' => 'Harus angka'
                ]
            ],
        ])) {
            return redirect()->back()->withInput();
        }

        // 1️⃣ Simpan salary dulu
        $salaryData = [
            'id_karyawan'            => $this->request->getVar('id_karyawan'),
            'price_salary'           => $this->request->getVar('price_salary'),
            'jumlah_presensi'        => $this->request->getVar('jumlah_presensi_input'),
            'total_hari_kerja'       => $this->request->getVar('total_hari_kerja_input'),
            'tanggal_input'          => date('Y-m-d'),
            'time_today'             => date('H:i:s'),
            'catatan'                => $this->request->getVar('catatan'),
            'status'                 => 'Dibayar'
        ];

        $this->salaryModel->save($salaryData);

        $idSalary = $this->salaryModel->getInsertID();

        // 2️⃣ Ambil nama karyawan untuk dicatat ke cost
        $karyawan = $this->karyawanModel->find($this->request->getVar('id_karyawan'));

        // 3️⃣ Simpan ke tabel cost (cashflow)
        $this->costModel->save([
            'cost_time'      => date('Y-m-d'),
            'nominal_cost'   => $this->request->getVar('price_salary'),
            'berita_acara'   => 'Pembayaran Gaji: ' . $karyawan['nama_karyawan'],
            'id_salary'      => $idSalary, // untuk trace ke salary
            'kategori'       => 'Gaji Karyawan'
        ]);

        session()->setFlashdata('pesan', 'Data salary dan pengeluaran berhasil dicatat');
        return redirect()->to('salary');
    }


    public function editSalary($id)
    {
        $dataRow = $this->salaryModel
            ->select('salary.*, karyawan.nama_karyawan')
            ->join('karyawan', 'karyawan.id = salary.id_karyawan')
            ->where('salary.id', $id)
            ->first();

        if (!$dataRow) {
            return redirect()->to('/salary')->with('pesan', 'Data salary tidak ditemukan');
        }

        $data = [
            'salary' => $dataRow,
            'validation' => \Config\Services::validation(),
        ];

        return view('hris/modalSalary/editSalary', $data);
    }

    public function updateSalary($id)
    {
        if (!$this->validate([
            'price_salary' => 'required|numeric',
        ])) {
            return redirect()->back()->withInput();
        }

        $this->salaryModel->update($id, [
            'price_salary' => $this->request->getPost('price_salary'),
            'catatan'      => $this->request->getPost('catatan'),
        ]);

        return redirect()->to('/salary')->with('pesan', 'Data salary berhasil diperbarui');
    }
    public function deleteSalary($id = null)
    {
        if (!$id) {
            return redirect()->to('/salary')->with('pesan', 'Data tidak ditemukan');
        }

        $dataRow = $this->salaryModel->find($id);
        if (!$dataRow) {
            return redirect()->to('/salary')->with('pesan', 'Data salary tidak ditemukan');
        }

        $this->salaryModel->delete($id);
        return redirect()->to('/salary')->with('pesan', 'Data salary berhasil dihapus');
    }

    public function exportExcel()
    {
        $bulan = $this->request->getGet('bulan') ?? date('m');
        $tahun = $this->request->getGet('tahun') ?? date('Y');

        $dataSalary = $this->salaryModel
            ->select('salary.*, karyawan.nama_karyawan')
            ->join('karyawan', 'karyawan.id = salary.id_karyawan')
            ->where('MONTH(salary.tanggal_input)', $bulan)
            ->where('YEAR(salary.tanggal_input)', $tahun)
            ->orderBy('tanggal_input', 'DESC')
            ->findAll();

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header
        $sheet->setCellValue('A1', 'Tanggal Gaji');
        $sheet->setCellValue('B1', 'Nama');
        $sheet->setCellValue('C1', 'Gaji');

        // Data
        $row = 2;
        foreach ($dataSalary as $val) {
            $sheet->setCellValue('A' . $row, date('d-m-Y', strtotime($val['tanggal_input'])));
            $sheet->setCellValue('B' . $row, $val['nama_karyawan']);
            $sheet->setCellValue('C' . $row, $val['price_salary']);
            $row++;
        }

        $fileName = 'Data-Salary-' . $bulan . '-' . $tahun . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $fileName . '"');
        header('Cache-Control: max-age=0');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save('php://output');
        exit();
    }

    public function printPDF()
    {
        $bulan = $this->request->getGet('bulan') ?? date('m');
        $tahun = $this->request->getGet('tahun') ?? date('Y');

        // Ambil data salary + nama karyawan
        $dataSalary = $this->salaryModel
            ->select('salary.*, karyawan.nama_karyawan')
            ->join('karyawan', 'karyawan.id = salary.id_karyawan')
            ->where('MONTH(salary.tanggal_input)', $bulan)
            ->where('YEAR(salary.tanggal_input)', $tahun)
            ->orderBy('tanggal_input', 'DESC')
            ->findAll();

        // Kirim data + bulan & tahun ke view
        $data = [
            'dataSalary' => $dataSalary,
            'bulan'      => $bulan,
            'tahun'      => $tahun
        ];

        // Render view menjadi HTML
        $html = view('hris/modalSalary/printSalary', $data);

        // Konfigurasi Dompdf
        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Download PDF
        $dompdf->stream("Data-Salary-{$bulan}-{$tahun}.pdf", ["Attachment" => true]);
    }

    public function getPresensi()
    {
        $idKaryawan = $this->request->getPost('id_karyawan');
        $bulan      = $this->request->getPost('bulan');
        $tahun      = $this->request->getPost('tahun');

        $absensiModel = new \App\Models\AbsensiModel();

        $rekap = $absensiModel
            ->where('user_login', $idKaryawan)
            ->where('MONTH(date_time)', $bulan)
            ->where('YEAR(date_time)', $tahun)
            ->findAll();

        $hadir = 0;
        $sakit = 0;
        $izin = 0;
        foreach ($rekap as $r) {
            if ($r['keterangan'] == 'hadir') $hadir++;
            if ($r['keterangan'] == 'sakit') $sakit++;
            if ($r['keterangan'] == 'izin')  $izin++;
        }

        $dataRekap = [
            'hadir'       => $hadir,
            'sakit'       => $sakit,
            'izin'        => $izin,
            'total'       => $hadir + $sakit,
            'hari_kerja'  => count($rekap)
        ];

        session()->setFlashdata('rekap_presensi', $dataRekap);

        return redirect()->to(base_url('salary/add'));
    }

    public function testAbsensi($idKaryawan, $bulan, $tahun)
    {
        $absModel = new \App\Models\AbsensiModel();
        $data = $absModel->getAbsensiByKaryawan($idKaryawan, $bulan, $tahun);

        echo "<pre>";
        print_r($data);
        echo "</pre>";
    }

    public function add()
    {
        $userModel = new \App\Models\PenggunaModel();
        $absensiModel = new \App\Models\AbsensiModel();

        // ambil data dari request
        $idKaryawan = $this->request->getVar('user_id');
        $bulan      = $this->request->getVar('bulan');
        $tahun      = $this->request->getVar('tahun');

        $data = [
            'karyawan' => $userModel->findAll(), // dropdown karyawan
            'absensi'  => [],
        ];

        // kalau filter sudah dipilih → ambil data absensi
        if ($idKaryawan && $bulan && $tahun) {
            $data['absensi'] = $absensiModel->getAbsensiByKaryawan($idKaryawan, $bulan, $tahun);
        }

        return view('salary/add', $data);
    }

    public function getPresensiSummary()
    {
        $id_karyawan = $this->request->getPost('id_karyawan');
        $bulan = (int) $this->request->getPost('bulan');
        $tahun = (int) $this->request->getPost('tahun');

        // --- Hitung jumlah hari kerja (Senin–Jumat) ---
        $hariKerja = 0;
        $jumlahHari = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);

        for ($i = 1; $i <= $jumlahHari; $i++) {
            $timestamp = strtotime("$tahun-$bulan-$i");
            $dayOfWeek = date('N', $timestamp); // 1 = Senin, 7 = Minggu
            if ($dayOfWeek < 6) { // Senin–Jumat
                $hariKerja++;
            }
        }

        // --- Ambil data presensi karyawan sesuai relasi ---
        $db = \Config\Database::connect();
        $builder = $db->table('absensi a');
        $builder->select("
        SUM(CASE WHEN a.keterangan = 'hadir' THEN 1 ELSE 0 END) as hadir,
        SUM(CASE WHEN a.keterangan = 'izin' THEN 1 ELSE 0 END) as izin,
        SUM(CASE WHEN a.keterangan = 'sakit' THEN 1 ELSE 0 END) as sakit,
        COUNT(*) as total
    ");
        $builder->join('karyawan k', 'a.user_login = k.id_user');
        $builder->where('k.id', $id_karyawan);
        $builder->where('MONTH(a.date_time)', $bulan);
        $builder->where('YEAR(a.date_time)', $tahun);

        $rekap = $builder->get()->getRowArray();

        $data = [
            'hadir'      => $rekap['hadir'] ?? 0,
            'izin'       => $rekap['izin'] ?? 0,
            'sakit'      => $rekap['sakit'] ?? 0,
            'total'      => $rekap['total'] ?? 0,
            'hari_kerja' => $hariKerja
        ];

        return $this->response->setJSON($data);
    }
}
