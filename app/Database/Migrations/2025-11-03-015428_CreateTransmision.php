<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTransmision extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_transmision' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
            ],
            'tipo_transmision' => [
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
        $this->forge->addForeignKey('id_transmision', 'Principal', 'id');
        $this->forge->createTable('transmision');
    }

    public function down()
    {
        $this->forge->dropTable('transmision');
    }
}
