<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateModelo extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_modelo' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
            ],
            'nombre_modelo' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => false,
            ],
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
       ] ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('id_modelo', 'Principal', 'id');
        $this->forge->createTable('modelo');
    }

    public function down()
    {
        $this->forge->dropTable('modelo');
    }
}
