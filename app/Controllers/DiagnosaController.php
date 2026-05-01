<?php

namespace App\Controllers;

use App\Models\GejalaModel;
use App\Models\RuleModel;

class DiagnosaController extends BaseController
{
    public function index()
    {
        $gejalaModel = new GejalaModel();
        $data['gejala'] = $gejalaModel->findAll();
        return view('diagnosa_view', $data);
    }

    public function proses()
    {
        $gejalaInput = $this->request->getPost('gejala');

        if (empty($gejalaInput)) {
            return redirect()->to(base_url('diagnosa'));
        }

        $ruleModel = new RuleModel();
        $allRules = $ruleModel->db->table('aturan_rules')
            ->select('aturan_rules.kode_diagnosa, diagnosa.nama_klasifikasi, aturan_rules.kode_gejala')
            ->join('diagnosa', 'diagnosa.kode_diagnosa = aturan_rules.kode_diagnosa')
            ->get()->getResultArray();

        $knowledgeBase = [];
        foreach ($allRules as $rule) {
            $knowledgeBase[$rule['kode_diagnosa']]['nama'] = $rule['nama_klasifikasi'];
            $knowledgeBase[$rule['kode_diagnosa']]['gejala'][] = $rule['kode_gejala'];
        }

        $hasilDiagnosa = null;
        foreach ($knowledgeBase as $kode => $dbRule) {
            $diff = array_diff($dbRule['gejala'], $gejalaInput);
            if (empty($diff)) {
                $hasilDiagnosa = $dbRule['nama'];
                break;
            }
        }

        return view('hasil_view', ['hasil' => $hasilDiagnosa]);
    }
}
