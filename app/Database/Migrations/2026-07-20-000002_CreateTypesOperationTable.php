<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTypesOperationTable extends Migration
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
                'unique'     => true, // DEPOT, RETRAIT, TRANSFERT
            ],
            'nom' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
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
        $this->forge->createTable('types_operation');
    }

    public function down()
    {
        $this->forge->dropTable('types_operation');
    }
}