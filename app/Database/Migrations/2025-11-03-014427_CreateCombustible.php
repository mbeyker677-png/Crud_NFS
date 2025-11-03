<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCombustible extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_combustible' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
            ],
            'tipo_combustible' => [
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
        $this->forge->addForeignKey('id_combustible', 'Principal', 'id');
        $this->forge->createTable('combustible');
    }

    public function down()
    {
        $this->forge->dropTable('combustible');
    }
}
