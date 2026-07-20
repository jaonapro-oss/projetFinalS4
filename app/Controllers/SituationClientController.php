<?php

namespace App\Controllers;

use App\Models\ClientModel;

class SituationClientController extends BaseController
{
    public function index()
    {
        $clientModel = new ClientModel();

        // 1. Récupération de tous les clients triés par date d'inscription récente
        $data['clients'] = $clientModel->orderBy('cree_le', 'DESC')->findAll();

        // 2. Calcul des indicateurs globaux
        // Masse monétaire totale en circulation
        $totalSolde = $clientModel->selectSum('solde_actuel')->first();
        $data['masseMonetaire'] = $totalSolde ? (float)$totalSolde['solde_actuel'] : 0.00;

        // Nombre total de comptes créés
        $data['totalClients'] = $clientModel->countAllResults();

        // Solde moyen par compte
        $data['soldeMoyen'] = $data['totalClients'] > 0 ? ($data['masseMonetaire'] / $data['totalClients']) : 0.00;

        return view('operator/clients/situation', $data);
    }
}