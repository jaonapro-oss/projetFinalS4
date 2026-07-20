<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MobileMoneySeeder extends Seeder
{
    public function run()
    {
        // 1. Initialisation des Préfixes Valides
        $prefixes = [
            ['prefixe' => '033', 'actif' => true,'cree_le' => date('Y-m-d H:i:s')],
            ['prefixe' => '034', 'actif' => true, 'cree_le' => date('Y-m-d H:i:s')],
            ['prefixe' => '035', 'actif' => true, 'cree_le' => date('Y-m-d H:i:s')],
            ['prefixe' => '036', 'actif' => true, 'cree_le' => date('Y-m-d H:i:s')],
            ['prefixe' => '037', 'actif' => true, 'cree_le' => date('Y-m-d H:i:s')]
        ];
        $this->db->table('prefixes')->insertBatch($prefixes);

        // 2. Initialisation des Types d'Opérations
        $typesOperation = [
            ['code' => 'DEPOT', 'nom' => 'Dépôt', 'cree_le' => date('Y-m-d H:i:s')],
            ['code' => 'RETRAIT', 'nom' => 'Retrait', 'cree_le' => date('Y-m-d H:i:s')],
            ['code' => 'TRANSFERT', 'nom' => 'Transfert', 'cree_le' => date('Y-m-d H:i:s')],
        ];
        $this->db->table('types_operation')->insertBatch($typesOperation);

        // Récupération des IDs générés pour associer les barèmes
        $db = \Config\Database::connect();
        $retraitId = $db->table('types_operation')->where('code', 'RETRAIT')->get()->getRow()->id;
        $transfertId = $db->table('types_operation')->where('code', 'TRANSFERT')->get()->getRow()->id;

        // 3. Initialisation d'un exemple de Barème de Frais par Tranche
        $baremes = [
            // --- FRAIS DE RETRAIT ---
            [
                'type_operation_id' => $retraitId,
                'montant_min'       => 100.00,
                'montant_max'       => 5000.00,
                'frais_fixe'        => 150.00, // Frais fixe de 150 pour cette tranche
                'frais_pourcentage' => 0.00,
                'cree_le'           => date('Y-m-d H:i:s'),
            ],
            [
                'type_operation_id' => $retraitId,
                'montant_min'       => 5001.00,
                'montant_max'       => 20000.00,
                'frais_fixe'        => 0.00,
                'frais_pourcentage' => 2.00, // 2% de frais pour les montants plus élevés
                'cree_le'           => date('Y-m-d H:i:s'),
            ],

            // --- FRAIS DE TRANSFERT ---
            [
                'type_operation_id' => $transfertId,
                'montant_min'       => 100.00,
                'montant_max'       => 10000.00,
                'frais_fixe'        => 100.00, // Tarif unique de 100 sur cette tranche
                'frais_pourcentage' => 0.00,
                'cree_le'           => date('Y-m-d H:i:s'),
            ],
            [
                'type_operation_id' => $transfertId,
                'montant_min'       => 10001.00,
                'montant_max'       => 50000.00,
                'frais_fixe'        => 0.00,
                'frais_pourcentage' => 1.50, // 1.5% de frais
                'cree_le'           => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('baremes_frais')->insertBatch($baremes);
    }
}