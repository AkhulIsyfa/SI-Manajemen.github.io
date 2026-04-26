<?php

namespace App\Controllers;

use App\Models\KaryawanModel;
use App\Models\KebunModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use App\Controllers\BaseController;
use App\Models\PenggunaModel;
use App\Models\PekerjaLepasModel;

class KaryawanController extends BaseController
{
    protected $karyawanModel;
    protected $kebunModel;
    protected $penggunaModel;
    protected $pekerjaLepasModel;

    public function __construct()
    {
        $this->karyawanModel = new KaryawanModel();
        $this->kebunModel = new KebunModel();
        $this->penggunaModel = new PenggunaModel();
        $this->pekerjaLepasModel = new PekerjaLepasModel();
    }

    public function index()
    {
        session();
        $dataKaryawan = $this->karyawanModel->getAllKaryawan()->getResultArray();
        $countKaryawan = count($dataKaryawan);
        $data = [
            'dataKaryawan' => $dataKaryawan,
            'countKaryawan' => $countKaryawan,
            'dataPekerjaLepas' => $this->pekerjaLepasModel->findAll(),
            'validation' => \Config\Services::validation(),
        ];
        return view('hris/karyawan', $data);
    }

    public function addKaryawan()
    {
        session();
        $dataKebun = $this->kebunModel->dataKebun()->getResultArray();
        $dataPengguna = $this->penggunaModel->getAvailableUsers();

        $data = [
            'dataKebun' => $dataKebun,
            'dataUsers' => $dataPengguna,
            'validation' => \Config\Services::validation()
        ];

        return view('hris/modalKaryawan/addKaryawan', $data);
    }

    public function simpanKaryawan()
    {
        if (!$this->validate([
            'id_kebun' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Data kebun tidak boleh kosong'
                ]
            ],
            'nama_karyawan' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama karyawan tidak boleh kosong'
                ]
            ],
            'foto_karyawan' => [
                'rules' => 'uploaded[foto_karyawan]|max_size[foto_karyawan,10240]|is_image[foto_karyawan]|mime_in[foto_karyawan,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'uploaded'  => 'Upload foto dulu',
                    'max_size'  => 'Ukuran foto terlalu besar',
                    'is_image'  => 'Upload file dengan format gambar',
                    'mime_in'   => 'Upload file gambar'
                ]
            ],
            'gaji_pokok' => [
                'rules' => 'required|numeric',
                'errors' => [
                    'required' => 'Gaji pokok wajib diisi',
                    'numeric' => 'Gaji pokok harus berupa angka'
                ]
            ],

        ])) {
            return redirect()->to('karyawan/addkaryawan')->withInput();
        }

        $fotoKaryawan = $this->request->getFile('foto_karyawan');
        $fotoKaryawan->move('assets/images/karyawan');
        $namaFoto = $fotoKaryawan->getName();

        $this->karyawanModel->save([
            'nama_karyawan' => $this->request->getVar('nama_karyawan'),
            'id_user' => $this->request->getVar('id_user'),
            'foto_karyawan' => $namaFoto,
            'status' => $this->request->getVar('status'),
            'id_kebun' => $this->request->getVar('id_kebun'),
            'alamat' => $this->request->getVar('alamat'),
            'date_gabung' => $this->request->getVar('date_gabung'),
            'pen_terakhir' => $this->request->getVar('pen_terakhir'),
            'gaji_pokok' => $this->request->getVar('gaji_pokok'),
        ]);

        session()->setFlashdata('pesan', 'Data berhasil disimpan');
        return redirect()->to('karyawan');
    }

    public function editKaryawan($id)
    {
        $dataKaryawan = $this->karyawanModel->getIdKaryawan($id);
        $dataKebun = $this->kebunModel->dataKebun()->getResultArray();

        $data = [
            'dataKaryawan' => $dataKaryawan,
            'dataKebun' => $dataKebun,
            'validation' => \Config\Services::validation()
        ];

        return view('hris/modalKaryawan/updateKaryawan', $data);
    }

    public function storeKaryawan($id)
    {
        if (!$this->validate([
            'id_kebun' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Data kebun tidak boleh kosong'
                ]
            ],
            'gaji_pokok' => [
                'rules' => 'required|numeric',
                'errors' => [
                    'required' => 'Gaji pokok wajib diisi',
                    'numeric' => 'Gaji pokok harus berupa angka'
                ]
            ],
        ])) {
            return redirect()->to('karyawan/editkaryawan/' . $id)->withInput();
        }

        $dataKaryawan = $this->karyawanModel->find($id);
        $fotoKaryawan = $this->request->getFile('foto_karyawan');
        $old_image = $dataKaryawan['foto_karyawan'];

        if ($fotoKaryawan->isValid() && !$fotoKaryawan->hasMoved()) {
            if (file_exists("assets/images/karyawan/" . $old_image)) {
                unlink("assets/images/karyawan/" . $old_image);
            }
            $namaFoto = $fotoKaryawan->getName();
            $fotoKaryawan->move('assets/images/karyawan');
        } else {
            $namaFoto = $old_image;
        }

        $this->karyawanModel->save([
            'id' => $id,
            'id_user' => $this->request->getVar('id_user'),
            'nama_karyawan' => $this->request->getVar('nama_karyawan'),
            'foto_karyawan' => $namaFoto,
            'status' => $this->request->getVar('status'),
            'id_kebun' => $this->request->getVar('id_kebun'),
            'alamat' => $this->request->getVar('alamat'),
            'date_gabung' => $this->request->getVar('date_gabung'),
            'pen_terakhir' => $this->request->getVar('pen_terakhir'),
            'gaji_pokok' => $this->request->getVar('gaji_pokok'),
        ]);

        session()->setFlashdata('pesan', 'Data berhasil diupdate');
        return redirect()->to('karyawan');
    }

    public function addPekerjaLepas()
    {
        $validation = \Config\Services::validation();

        if (!$this->validate([
            'nama' => 'required',
        ])) {
            return redirect()->back()->withInput()->with('validation', $validation);
        }

        $this->pekerjaLepasModel->save([
            'nama' => $this->request->getVar('nama'),
            'kontak' => $this->request->getVar('kontak'),
            'alamat' => $this->request->getVar('alamat'),
        ]);

        session()->setFlashdata('pesan', 'Data Pekerja Lepas berhasil ditambahkan.');
        return redirect()->to('/karyawan');
    }
}
