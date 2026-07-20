<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MobileMoneySeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // 1. Initialisation des Opérateurs V2
        $operateurs = [
            ['code' => 'MY_OP', 'nom' => 'Notre Réseau Local', 'est_interne' => 1, 'commission_supp_pourcentage' => 0.00, 'cree_le' => $now],
            ['code' => 'ORANGE', 'nom' => 'Orange Madagascar', 'est_interne' => 0, 'commission_supp_pourcentage' => 0.50, 'cree_le' => $now],
            ['code' => 'TELMA', 'nom' => 'Telma Madagascar', 'est_interne' => 0, 'commission_supp_pourcentage' => 0.40, 'cree_le' => $now]
        ];
        $this->db->table('operateurs')->insertBatch($operateurs);

        // Récupération dynamique des IDs des opérateurs pour lier les préfixes
        $myOpId   = $this->db->table('operateurs')->where('code', 'MY_OP')->get()->getRow()->id;
        $orangeId = $this->db->table('operateurs')->where('code', 'ORANGE')->get()->getRow()->id;
        $telmaId  = $this->db->table('operateurs')->where('code', 'TELMA')->get()->getRow()->id;

        // 2. Initialisation des Préfixes Valides[cite: 6]
        $prefixes = [
            ['prefixe' => '033', 'operateur_id' => $myOpId, 'actif' => true, 'cree_le' => $now],
            ['prefixe' => '037', 'operateur_id' => $myOpId, 'actif' => true, 'cree_le' => $now],
            ['prefixe' => '032', 'operateur_id' => $orangeId, 'actif' => true, 'cree_le' => $now],
            ['prefixe' => '034', 'operateur_id' => $telmaId, 'actif' => true, 'cree_le' => $now],
            ['prefixe' => '035', 'operateur_id' => $myOpId, 'actif' => true, 'cree_le' => $now], // Gardé en interne par défaut
            ['prefixe' => '036', 'operateur_id' => $myOpId, 'actif' => true, 'cree_le' => $now]  // Gardé en interne par défaut
        ];
        $this->db->table('prefixes')->insertBatch($prefixes);

        // 3. Initialisation des Types d'Opérations[cite: 6]
        $typesOperation = [
            ['code' => 'DEPOT', 'nom' => 'Dépôt', 'cree_le' => $now],
            ['code' => 'RETRAIT', 'nom' => 'Retrait', 'cree_le' => $now],
            ['code' => 'TRANSFERT', 'nom' => 'Transfert', 'cree_le' => $now],
        ];
        $this->db->table('types_operation')->insertBatch($typesOperation);

        // Récupération des IDs générés pour associer les barèmes[cite: 6]
        $retraitId   = $this->db->table('types_operation')->where('code', 'RETRAIT')->get()->getRow()->id;
        $transfertId = $this->db->table('types_operation')->where('code', 'TRANSFERT')->get()->getRow()->id;

        // 4. Initialisation du Barème de Frais par Tranche[cite: 6]
        $baremes = [
            // --- FRAIS DE RETRAIT ---[cite: 6]
            [
                'type_operation_id' => $retraitId,
                'montant_min'       => 100.00,
                'montant_max'       => 5000.00,
                'frais_fixe'        => 150.00,
                'frais_pourcentage' => 0.00,
                'cree_le'           => $now,
            ],
            [
                'type_operation_id' => $retraitId,
                'montant_min'       => 5001.00,
                'montant_max'       => 20000.00,
                'frais_fixe'        => 0.00,
                'frais_pourcentage' => 2.00,
                'cree_le'           => $now,
            ],
            // --- FRAIS DE TRANSFERT ---[cite: 6]
            [
                'type_operation_id' => $transfertId,
                'montant_min'       => 100.00,
                'montant_max'       => 10000.00,
                'frais_fixe'        => 100.00,
                'frais_pourcentage' => 0.00,
                'cree_le'           => $now,
            ],
            [
                'type_operation_id' => $transfertId,
                'montant_min'       => 10001.00,
                'montant_max'       => 50000.00,
                'frais_fixe'        => 0.00,
                'frais_pourcentage' => 1.50,
                'cree_le'           => $now,
            ],
        ];

        $this->db->table('baremes_frais')->insertBatch($baremes);
    }
}