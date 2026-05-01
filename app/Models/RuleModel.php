<?php

namespace App\Models;

use CodeIgniter\Model;

class RuleModel extends Model
{
    protected $table = 'aturan_rules';
    protected $primaryKey = 'id_rule';
    protected $allowedFields = ['kode_diagnosa', 'kode_gejala'];

    public function getRulesWithDiagnosa()
    {
        return $this->db->table('aturan_rules')
            ->select('aturan_rules.kode_diagnosa, diagnosa.nama_klasifikasi, aturan_rules.kode_gejala')
            ->join('diagnosa', 'diagnosa.kode_diagnosa = aturan_rules.kode_diagnosa')
            ->get()->getResultArray();
    }
}
