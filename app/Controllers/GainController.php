<?php

namespace App\Controllers;

use App\Models\TransactionModel;

class GainController extends BaseController
{
    public function index()
    {
        $transactionModel = new TransactionModel();

        // Requête pour récupérer le total des gains par type d'opération
        // Uniquement pour SUCCESS, on ignore les transactions échouées (FAILED)
        $gainsParType = $transactionModel->select('types_operation.nom as type_nom, types_operation.code as type_code, SUM(transactions.montant_frais) as total_gains')
                                         ->join('types_operation', 'types_operation.id = transactions.type_operation_id')
                                         ->where('transactions.statut', 'succes')
                                         ->groupBy('transactions.type_operation_id')
                                         ->findAll();

        $totalGeneral = 0;
        $situation = [
            'RETRAIT'   => 0.00,
            'TRANSFERT' => 0.00,
            'DEPOT'     => 0.00
        ];

        // Remplissage du tableau de situation
        foreach ($gainsParType as $row) {
            
            if (isset($situation[$row['type_code']])) {
                $situation[$row['type_code']] = (float)$row['total_gains'];
            }
            $totalGeneral += (float)$row['total_gains'];
        }

        $data['situation']    = $situation;
        $data['totalGeneral'] = $totalGeneral;

        return view('operator/gains/index', $data);
    }
}