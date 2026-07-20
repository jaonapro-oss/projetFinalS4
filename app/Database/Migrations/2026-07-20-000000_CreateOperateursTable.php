<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOperateursTable extends Migration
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
            'code' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
                'unique'     => true,
            ],
            'nom' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'est_interne' => [
                'type'       => 'BOOLEAN',
                'default'    => false,
            ],
            'commission_supp_pourcentage' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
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
        $this->forge->addKey('id', true);
        $this->forge->createTable('operateurs');
    }

    public function down()
    {
        $this->forge->dropTable('operateurs');
    }
}