<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePlazas extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_plazas' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
            ],
            'num_plazas' => [
                'type'       => 'INT',
                'constraint' => '2',
                'null'       => false,
            ],
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
       ] ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('id_plazas', 'Principal', 'id');
        $this->forge->createTable('plazas');
    }

    public function down()
    {
        $this->forge->dropTable('plazas');
    }
}
