<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateClients extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_client'=>[
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'nom'=>[
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'prenom'=>[
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'email'=>[
                'type' => 'VARCHAR',
                'constraint' => 100,
                'unique' => true,
            ],
            'mot_de_passe'=>[
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            'date_inscription'=>[
                'type' => 'DATETIME',
                'null' => true
            ]
        ]);
        $this->forge->addPrimaryKey('id_client');
        $this->forge->createTable('clients');
    }

    public function down()
    {
        $this->forge->dropTable('clients');
    }
}
