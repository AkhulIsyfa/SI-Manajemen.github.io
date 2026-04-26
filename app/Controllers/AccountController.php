<?php

namespace App\Controllers;

use App\Models\PenggunaModel;
use App\Models\PemisionModel;
use App\Controllers\BaseController;
use Myth\Auth\Password;
use Myth\Auth\Models\GroupModel;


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
            'dataPengguna'      => $dataPengguna,
            'dataGroup'         => $dataGroup,
            'groupUser'         => $groupUser,
        ];
        return view('master/account', $data);
    }

    public function update($id)
    {
        $this->permissionModel->save([
            'id' => $id,
            'user_id' => $this->request->getVar('users_simpan'),
            'group_id' => $this->request->getVar('role_simpan'),
        ]);

        session()->setFlashdata('pesan', 'Role berhasil diubah');
        return redirect()->to('account');
    }

    public function resetPassword($id)
    {
        $this->penggunaModel->save([
            'id' => $id,
            'password_hash' => Password::hash('password123'), // ganti default sesuai keinginan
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

    public function save()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'username' => 'required|is_unique[users.username]',
            'email'    => 'required|valid_email|is_unique[users.email]',
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', $validation->getErrors());
            return redirect()->to(base_url('account'))->withInput();
        }

        // Simpan user
        $this->penggunaModel->save([
            'username'      => $this->request->getPost('username'),
            'email'         => $this->request->getPost('email'),
            'fullname'      => $this->request->getPost('fullname'),
            'password_hash' => Password::hash('password123'),
            'active'        => 1,
        ]);

        // Ambil ID user baru
        $userId = $this->penggunaModel->getInsertID();

        // Masukkan user baru ke grup 'user'
        $groupModel = new \Myth\Auth\Models\GroupModel();
        $group = $groupModel->where('name', 'user')->first();

        if ($group) {
            $groupModel->addUserToGroup($userId, (int) $group->id);
        }

        session()->setFlashdata('pesan', 'Akun berhasil ditambahkan');
        return redirect()->to(base_url('account'));
    }

    public function changePassword()
    {
        $userId = user()->id; // Ambil ID user yang sedang login

        $currentPassword = $this->request->getVar('current_password');
        $newPassword = $this->request->getVar('new_password');
        $confirmPassword = $this->request->getVar('confirm_password');

        $user = $this->penggunaModel->find($userId);

        if (!password_verify($currentPassword, $user['password_hash'])) {
            return redirect()->back()->with('error', 'Password lama tidak sesuai.');
        }

        if ($newPassword !== $confirmPassword) {
            return redirect()->back()->with('error', 'Konfirmasi password baru tidak sama.');
        }

        // Update password
        $this->penggunaModel->save([
            'id' => $userId,
            'password_hash' => Password::hash($newPassword),
        ]);

        return redirect()->back()->with('pesan', 'Password berhasil diubah.');
    }
}
