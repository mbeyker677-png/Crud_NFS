<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMotor extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_motor' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
            ],
            'tipo_motor' => [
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
        $this->forge->addForeignKey('id_motor', 'Principal', 'id');
        $this->forge->createTable('motor');
    }

    public function down()
    {
        $this->forge->dropTable('motor');
    }
}

