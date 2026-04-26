<?php

namespace App\Models;

use CodeIgniter\Model;

class PenggunaModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['email', 'username', 'fullname', 'image_user', 'password_hash', 'active'];
    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;

    public function getUser($id = false)
    {
        if ($id === false) {
            return $this->select('users.id, username, fullname, email, agu.group_id, ag.name as grup_name')
                ->join('auth_groups_users agu', 'agu.user_id = users.id')
                ->join('auth_groups ag', 'ag.id = agu.group_id')
                ->findAll();
        } else {
            return $this->where(['id' => $id])->first();
        }
    }

    public function getUserYangPunyaPresensi()
    {
        return $this->db->table('users')
            ->select('users.id')
            ->join('auth_groups_users', 'auth_groups_users.user_id = users.id')
            ->whereIn('auth_groups_users.group_id', [2, 3])
            ->get()
            ->getResultArray();
    }

    public function getAvailableUsers()
    {
        return $this->select('users.id, users.username, users.fullname, users.email')
            ->join('auth_groups_users agu', 'agu.user_id = users.id')
            ->join('auth_groups ag', 'ag.id = agu.group_id')
            ->join('karyawan k', 'k.id_user = users.id', 'left')
            ->where('k.id_user IS NULL')
            ->findAll();
    }

    public function getAvailableUsersForEdit($currentUserId = null)
    {
        $builder = $this->select('users.id, users.username, users.fullname, users.email')
            ->join('auth_groups_users agu', 'agu.user_id = users.id')
            ->join('auth_groups ag', 'ag.id = agu.group_id')
            ->join('karyawan k', 'k.id_user = users.id', 'left');

        if ($currentUserId) {
            $builder->where('k.id_user IS NULL')
                ->orWhere('users.id', $currentUserId);
        } else {
            $builder->where('k.id_user IS NULL');
        }

        return $builder->findAll();
    }
}
