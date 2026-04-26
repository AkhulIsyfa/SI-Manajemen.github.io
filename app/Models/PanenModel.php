<?php

namespace App\Models;

use CodeIgniter\Model;

class PanenModel extends Model
{
    protected $table = 'panen';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'id_komoditas',
        'id_siklus_tanam',
        'tanggal_panen',
        'id_user',
        'id_kebun_komoditas',
        'id_satuan',
        'berat',
        'berat_tersisa',
        'ket_panen',
        'grade',
        'status_panen',
        'kerugian'
    ];

    // Fungsi untuk dropdown penjualan
    public function getPanenTersedia()
    {
        return $this->select('panen.*, komoditas.nama AS nama_komoditas, satuan.nama AS nama_satuan')
            ->join('komoditas', 'panen.id_komoditas = komoditas.id', 'left')
            ->join('satuan', 'panen.id_satuan = satuan.id', 'left')
            ->where('status_panen', 'tersedia')
            ->findAll();
    }

    public function getAllPanen()
    {
        return $this->db->table('panen')
            ->select('
            panen.*,
            satuan.satuan,
            kebun_komoditas.kode_kebun,
            kebun.nama_kebun,
            kebun.jenis_tanaman,
            YEAR(kebun.tahun) as tahun,
            komoditas.nama_komoditas
        ')
            ->join('satuan', 'satuan.id = panen.id_satuan', 'left')
            ->join('kebun_komoditas', 'kebun_komoditas.id = panen.id_kebun_komoditas', 'left')
            ->join('kebun', 'kebun.id = kebun_komoditas.id_kebun', 'left')
            ->join('komoditas', 'komoditas.id = panen.id_komoditas', 'left') // Tambahkan join ke komoditas
            ->orderBy('tanggal_panen', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getAllKebunKomoditas()
    {
        return $this->db->table('kebun_komoditas')
            ->select('
            kebun_komoditas.id,
            kebun_komoditas.kode_kebun,
            kebun_komoditas.luas,
            kebun_komoditas.id_kebun,
            kebun.nama_kebun,
            kebun.lokasi,
            kebun.jenis_tanaman,
            YEAR(kebun.tahun) AS tahun,
            komoditas.nama_komoditas
        ')
            ->join('kebun', 'kebun.id = kebun_komoditas.id_kebun', 'left')
            ->join('siklus_tanam', 'siklus_tanam.id_kebun_komoditas = kebun_komoditas.id', 'left')
            ->join('komoditas', 'komoditas.id = siklus_tanam.id_komoditas', 'left')
            ->groupBy('kebun_komoditas.id')
            ->get()
            ->getResultArray();
    }

    public function getSiklusAktif()
    {
        return $this->db->table('siklus_tanam')
            ->select('id, id_kebun_komoditas, tanggal_tanam, estimasi_panen, status')
            ->whereIn('status', ['tanam', 'tumbuh'])
            ->get()
            ->getResultArray();
    }

    public function getSiklusByKebun()
    {
        $idKebun = $this->request->getGet('id_kebun_komoditas');

        $db = \Config\Database::connect();
        $builder = $db->table('siklus_tanam');
        $builder->select('
        siklus_tanam.id,
        siklus_tanam.tanggal_tanam,
        siklus_tanam.estimasi_panen,
        siklus_tanam.status,
        komoditas.nama_komoditas
    ');
        $builder->join('komoditas', 'komoditas.id = siklus_tanam.id_komoditas', 'left');
        $builder->where('siklus_tanam.id_kebun_komoditas', $idKebun);
        $builder->where('siklus_tanam.status', 'aktif'); // hanya yang aktif

        $data = $builder->get()->getResultArray();

        return $this->response->setJSON($data);
    }
}
