<?php

namespace App\Models;

use CodeIgniter\Model;

class GejalaModel extends Model
{
    protected $table = 'gejala';
    protected $primaryKey = 'kode_gejala';
    protected $allowedFields = ['kode_gejala', 'nama_gejala'];

    public function getGejalaList()
    {
        return $this->findAll();
    }
}
