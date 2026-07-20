<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateClientsTable extends Migration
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
            'numero_telephone' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
                'unique'     => true,
            ],
            'solde_actuel' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'default'    => 0.00,
            ],
            'cree_le' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
            'modifie_le' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
        ]);
        // Note : Sous MySQL, 'cree_le' prendra la valeur courante par défaut si configuré au niveau de l'entité/du modèle
        $this->forge->addKey('id', true);
        $this->forge->createTable('clients');
    }

    public function down()
    {
        $this->forge->dropTable('clients');
    }
}