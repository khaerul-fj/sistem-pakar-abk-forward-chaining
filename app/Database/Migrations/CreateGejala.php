<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateGejala extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'kode_gejala' => [
                'type' => 'VARCHAR',
                'constraint' => 5,
            ],
            'nama_gejala' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
        ]);
        $this->forge->addKey('kode_gejala', true);
        $this->forge->createTable('gejala');
    }

    public function down()
    {
        $this->forge->dropTable('gejala');
    }
}