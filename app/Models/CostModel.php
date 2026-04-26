<?php

namespace App\Models;

use CodeIgniter\Model;

class CostModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'cost';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields = [
        'id',
        'id_masuk',
        'id_salary',
        'id_panen',
        'cost_time',
        'berita_acara',
        'kategori',
        'nominal_cost',
        'id_siklus'
    ];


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

    public function getFilterCost($dateStart, $dateEnd)
    {
        /** @var \CodeIgniter\Database\BaseBuilder $builder */
        $builder = $this->db->table('cost');

        $builder->select('*');
        $builder->where('cost_time >=', $dateStart);
        $builder->where('cost_time <=', $dateEnd);

        return $builder->get()->getResultArray();
    }

    public function getCountDashboard()
    {
        /** @var \CodeIgniter\Database\BaseBuilder $builder */
        $builder = $this->db->table($this->table);
        $builder->selectSum('nominal_cost', 'nominal');
        $builder->where('YEAR(cost_time)', date('Y'));

        return $builder->get()->getRow();
    }
}
