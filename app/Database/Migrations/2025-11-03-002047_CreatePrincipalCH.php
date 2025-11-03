<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateVehiculosCh extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'marca' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => false,
            ],
            'modelo' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => false,
            ],
            'Creacion' => [
                'type'       => 'INT',
                'constraint' => 4,
                'null'       => false,
            ],
            'color' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => true,
            ],
            'motor' => [
                'type'       => 'VARCHAR',
                'constraint'       => 50,
            ],
            'Plazas' => [
                'type'       => 'INT',
                'constraint'       => 4,
            ],
            'Transmision' => [
                'type'       => 'VARCHAR',
                'constraint'       => 100,
            ],

            'Combustible' => [
                'type'       => 'VARCHAR',
                'constraint'       => 50,
                'null'       => FALSE,
            ],
        
        ]);
        
        $this->forge->addKey('id', true);
        
        $this->forge->createTable('Principal', true);
    }

    public function down()
    {
        $this->forge->dropTable('Principal', true);
    }
}
