<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateReservations extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_reservation'=>[
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true
            ],
            'id_client'=>[
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true
            ],
            'id_employe'=>[
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true
            ],
            'id_chambre'=>[
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true
            ],
            'statut'=>[
                'type' => 'ENUM',
                'constraint' => ['attente','validee' ,'annulee','terminee'],
                'default' => 'attente'
            ]
        ]);
        $this->forge->addPrimaryKey('id_reservation');
        $this->forge->addForeignKey('id_client','clients','id_client','CASCADE','CASCADE');
        $this->forge->addForeignKey('id_employe','employes','id_employe','SET NULL','CASCADE');
        $this->forge->addForeignKey('id_chambre','chambres','id_chambre','RESTRICT','CASCADE');
        $this->forge->createTable('reservations');
    }

    public function down()
    {
        $this->forge->dropTable('reservations');
    }
}
