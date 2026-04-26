<?php

namespace App\Controllers;

use App\Models\PenggunaModel;
use App\Models\PemisionModel;
use App\Controllers\BaseController;
use Myth\Auth\Password;

class AccountController extends BaseController
{
    protected $penggunaModel;
    protected $permissionModel;

    public function __construct()
    {
        $this->penggunaModel = new PenggunaModel();
        $this->permissionModel = new PemisionModel();
    }

    public function index()
    {
        $dataPengguna = $this->permissionModel->getGroup()->getResultArray();
        $groupUser = $this->permissionModel->getkumpulanuser()->getResultArray();
        $dataGroup = $this->permissionModel->getnamagroup()->getResultArray();
        $data = [
            'dataPengguna' => $dataPengguna,
            'dataGroup'    => $dataGroup,
            'groupUser'    => $groupUser
        ];
        return view('master/account', $data);
    }

    public function update($id)
    {
        $this->permissionModel->save([
            'id'       => $id,
            'user_id'  => $this->request->getVar('users_simpan'),
            'group_id' => $this->request->getVar('role_simpan'),
        ]);

        session()->setFlashdata('pesan', 'Role berhasil diubah');
        return redirect()->to('account');
    }

    public function resetPassword($id)
    {
        $this->penggunaModel->save([
            'id'            => $id,
            'password_hash' => Password::hash('password123'), // Password default
        ]);

        session()->setFlashdata('pesan', 'Password berhasil direset ke default.');
        return redirect()->to(base_url('account'));
    }

    public function delete($id)
    {
        $user = $this->penggunaModel->find($id);
        if (!$user) {
            session()->setFlashdata('pesan', 'Pengguna tidak ditemukan.');
            return redirect()->to(base_url('account'));
        }

        $this->penggunaModel->delete($id);
        session()->setFlashdata('pesan', 'Pengguna berhasil dihapus.');
        return redirect()->to(base_url('account'));
    }

    public function updateProfile($id)
    {
        $data = $this->request->getPost();

        if (empty($data)) {
            session()->setFlashdata('error', 'Data tidak boleh kosong.');
            return redirect()->back();
        }

        $updateData = [
            'email'       => $data['email'],
            'username'    => $data['username'],
            'fullname'    => $data['fullname'],
        ];

        // Jika ada upload gambar, tambahkan di sini (opsional)

        $this->penggunaModel->update($id, $updateData);
        session()->setFlashdata('pesan', 'Profil berhasil diperbarui.');
        return redirect()->to(base_url('account'));
    }
}
