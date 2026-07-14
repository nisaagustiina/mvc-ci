<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Matakuliah extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true
            ],
            'kode_mk' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => false,
            ],
            'nama_mk' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => false
            ],
            'sks' => [
                'type' => 'INT',
                'constraint' => 1,
                'null' => false,
            ],
            'semester' => [
                'type' => 'INT',
                'constraint' => 1,
                'null' => false,
            ],
            'created_at DATETIME DEFAULT CURRENT_TIMESTAMP',
            'updated_at DATETIME DEFAULT CURRENT_TIMESTAMP'
        ]);

        $this->forge->addKey('id', TRUE);
        $this->forge->addUniqueKey('kode_mk');
        $this->forge->createTable('matakuliah', TRUE);
    }

    public function down()
    {
        $this->forge->dropTable('matakuliah');
    }
}
