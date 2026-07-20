<?php

namespace App\Controllers;

use App\Models\TransactionModel;

class GainController extends BaseController
{
    public function index()
    {
        $transactionModel = new TransactionModel();

        // Requête V2 : On somme notre part et la part des tiers distinctement
        $gainsDetailles = $transactionModel->select('
                                                types_operation.code as type_code, 
                                                types_operation.nom as type_nom, 
                                                SUM(transactions.part_notre_commission) as total_interne,
                                                SUM(transactions.part_operateur_tiers) as total_tiers
                                             ')
            ->join('types_operation', 'types_operation.id = transactions.type_operation_id')
            ->where('transactions.statut', 'succes')
            ->groupBy('transactions.type_operation_id')
            ->findAll();

        // Initialisation de la structure de données
        $situation = [
            'RETRAIT' => ['interne' => 0.00, 'tiers' => 0.00],
            'TRANSFERT' => ['interne' => 0.00, 'tiers' => 0.00],
            'DEPOT' => ['interne' => 0.00, 'tiers' => 0.00],
        ];

        $totalGeneralInterne = 0.00;
        $totalGeneralTiers = 0.00;

        foreach ($gainsDetailles as $row) {
            $code = $row['type_code'];
            if (isset($situation[$code])) {
                $situation[$code]['interne'] = (float) $row['total_interne'];
                $situation[$code]['tiers'] = (float) $row['total_tiers'];
            }
            $totalGeneralInterne += (float) $row['total_interne'];
            $totalGeneralTiers += (float) $row['total_tiers'];
        }

        $data['situation'] = $situation;
        $data['totalGeneralInterne'] = $totalGeneralInterne;
        $data['totalGeneralTiers'] = $totalGeneralTiers;
        $data['totalGlobal'] = $totalGeneralInterne + $totalGeneralTiers;

        return view('operator/gains/index', $data);
    }


    public function situationOperateurs()
    {
        $transactionModel = new TransactionModel();

        // Récupération des volumes envoyés par opérateur (Uniquement pour les transactions validées)
        $fluxOperateurs = $transactionModel->select('
                                                operateurs.nom as operateur_nom,
                                                operateurs.est_interne,
                                                SUM(transactions.montant_brut) as volume_brut,
                                                SUM(transactions.montant_net) as volume_net,
                                                SUM(transactions.part_operateur_tiers) as commission_tiers,
                                                COUNT(transactions.id) as total_transactions
                                             ')
            ->join('operateurs', 'operateurs.id = transactions.operateur_dest_id')
            ->join('types_operation', 'types_operation.id = transactions.type_operation_id')
            ->where('types_operation.code', 'TRANSFERT')
            ->where('transactions.statut', 'succes')
            ->groupBy('transactions.operateur_dest_id')
            ->findAll();

        $data['fluxOperateurs'] = $fluxOperateurs;

        return view('operator/gains/situation_operateurs', $data);
    }
}