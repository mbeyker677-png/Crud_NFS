<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMarcas extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_marca' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
            ],
            'nombre_marca' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => false,
            ],
            'pais_origen' => [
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
        $this->forge->addForeignKey('id_marca', 'Principal', 'id');
        $this->forge->createTable('marcas');
    }

    public function down()
    {
        $this->forge->dropTable('marcas');
    }
}
