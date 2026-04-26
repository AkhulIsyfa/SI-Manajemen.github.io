<?php

namespace App\Models;

use CodeIgniter\Model;

class AbsensiModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'absensi';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['id', 'user_login', 'time_sign', 'date_time', 'keterangan', 'sumber'];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    public function getAllAbsensi()
    {
        $data = $this->db->table('absensi')
            ->select('absensi.*')
            ->where('user_login =', user_id())
            ->get();
        return $data;
    }

    public function getCountToday()
    {
        return $this->where('user_login', user_id())
            ->where('date_time', date('Y-m-d'))
            ->countAllResults();
    }

    public function getAdminAbsensi()
    {
        $data = $this->db->table('absensi')
            ->select('absensi.*, users.username, users.email')
            ->join('users', 'absensi.user_login = users.id')
            ->groupBy('user_login')
            ->get();
        return $data;
    }

    public function rekapUserPerBulan($tahun, $bulan)
    {
        $bulanList = [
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

        $users = $this->db->table('users')->get()->getResultArray();

        // Hitung total hari kerja (Senin–Jumat) dalam bulan
        $totalHariKerja = 0;
        $totalHariDalamBulan = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
        for ($i = 1; $i <= $totalHariDalamBulan; $i++) {
            $dayOfWeek = date('N', strtotime("$tahun-$bulan-$i")); // 1=Senin, 7=Minggu
            if ($dayOfWeek >= 1 && $dayOfWeek <= 5) {
                $totalHariKerja++;
            }
        }

        $rekap = [];
        foreach ($users as $user) {
            // Jumlah presensi user
            $jumlahHadir = $this->db->table('absensi')
                ->where('user_login', $user['id'])
                ->where('YEAR(date_time)', $tahun)
                ->where('MONTH(date_time)', $bulan)
                ->countAllResults();

            $rekap[] = [
                'id'              => $user['id'],
                'username'        => $user['username'],
                'email'           => $user['email'],
                'total_presensi'  => $jumlahHadir . '/' . $totalHariKerja,
                'persentase'      => round(($jumlahHadir / $totalHariKerja) * 100, 2)
            ];
        }

        return $rekap;
    }

    public function getDetailAbsensiByMonth($userId, $tahun, $bulan)
    {
        return $this->db->table('absensi')
            ->select('absensi.*, users.username, users.email') // tambahkan username & email
            ->join('users', 'absensi.user_login = users.id')
            ->where('user_login', $userId)
            ->where('YEAR(date_time)', $tahun)
            ->where('MONTH(date_time)', $bulan)
            ->orderBy('date_time', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function countUserPresensi($userId, $month, $year)
    {
        return $this->select('date_time')
            ->where('user_login', $userId)
            ->where('MONTH(date_time)', $month)
            ->where('YEAR(date_time)', $year)
            ->groupBy('date_time')  // hindari duplikat tanggal
            ->countAllResults();
    }

    public function getPresensiSummaryByKaryawan($idKaryawan, $bulan, $tahun)
    {
        // Hitung total hari kerja efektif (Senin–Jumat)
        $totalHariKerja = 0;
        $totalHariDalamBulan = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
        for ($i = 1; $i <= $totalHariDalamBulan; $i++) {
            $dayOfWeek = date('N', strtotime("$tahun-$bulan-$i")); // 1=Senin, 7=Minggu
            if ($dayOfWeek >= 1 && $dayOfWeek <= 5) {
                $totalHariKerja++;
            }
        }

        // Ambil data presensi
        $rekap = $this->db->table('absensi a')
            ->select("
            SUM(CASE WHEN a.keterangan = 'hadir' THEN 1 ELSE 0 END) as hadir,
            SUM(CASE WHEN a.keterangan = 'izin' THEN 1 ELSE 0 END) as izin,
            SUM(CASE WHEN a.keterangan = 'sakit' THEN 1 ELSE 0 END) as sakit
        ")
            ->join('karyawan k', 'a.user_login = k.id_user')
            ->where('k.id', $idKaryawan)
            ->where('MONTH(a.date_time)', $bulan)
            ->where('YEAR(a.date_time)', $tahun)
            ->get()
            ->getRowArray();

        // Tambahkan total hari kerja efektif
        $rekap['hari_kerja'] = $totalHariKerja;
        $rekap['total'] = $rekap['hadir'] + $rekap['izin'] + $rekap['sakit'];

        return $rekap;
    }

    public function getAbsensiByKaryawan($idKaryawan, $bulan, $tahun)
    {
        return $this->db->table('absensi a')
            ->select('a.*, k.nama_karyawan, u.username, u.fullname')
            ->join('karyawan k', 'a.user_login = k.id_user')
            ->join('users u', 'u.id = k.id_user')
            ->where('k.id', $idKaryawan)
            ->where('MONTH(a.date_time)', $bulan)
            ->where('YEAR(a.date_time)', $tahun)
            ->orderBy('a.date_time', 'ASC')
            ->get()
            ->getResultArray();
    }
}
