<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateChambres extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_chambre'=>[
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true
            ],
            'numero'=>[
                'type' => 'VARCHAR',
                'constraint' => 50,
                'unique' => true
            ],
            'type'=>[
                'type' => 'VARCHAR',
                'constraint' => 30
            ],
            'capacite'=>[
                'type' => 'INT',
                'constraint' => 11,
            ],
            'prix'=>[
                'type' => 'DECIMAL',
                'constraint' => '10,2',
            ],
            'statut_actuel'=>[
                'type' => 'ENUM',
                'constraint' => ['libre','occupee','maintennce'],
                'default' => 'libre'
            ],
        ]);
        $this->forge->addPrimaryKey('id_chambre');
        $this->forge->createTable('chambres');
    }
    public function down()
    {
        $this->forge->dropTable('chambres');
    }
}
