<?php

namespace App\Controllers;

use App\Models\TransaksiKeuanganModel;

class RiwayatController extends BaseController
{
    protected $transaksiModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiKeuanganModel();
    }

    public function index()
    {
        $data = [
            'title'   => 'Riwayat Transaksi',
            'riwayat' => $this->transaksiModel
                ->orderBy('tanggal', 'DESC')
                ->findAll()
        ];

        return view('finance/riwayat', $data);
    }
}
