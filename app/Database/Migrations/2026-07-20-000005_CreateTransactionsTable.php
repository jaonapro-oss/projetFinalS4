<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTransactionsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'constraint'     => 20,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'reference' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'unique'     => true,
            ],
            'client_source_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'client_destination_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'type_operation_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'montant_brut' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
            ],
            'montant_frais' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => 0.00,
            ],
            'montant_net' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
            ],
            // NOUVEAUTÉS VERSION 2
            'frais_retrait_inclus' => [
                'type'       => 'BOOLEAN',
                'default'    => false,
            ],
            'part_notre_commission' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => 0.00,
            ],
            'part_operateur_tiers' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => 0.00,
            ],
            'operateur_dest_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'code_groupe' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => true, // Ajouté pour l'envoi multiple
            ],
            'statut' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
                'default'    => 'SUCCESS',
            ],
            'cree_le' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('client_source_id', 'clients', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('client_destination_id', 'clients', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('type_operation_id', 'types_operation', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('operateur_dest_id', 'operateurs', 'id', 'CASCADE', 'SET NULL');
        
        $this->forge->createTable('transactions');
    }

    public function down()
    {
        $this->forge->dropTable('transactions');
    }
}