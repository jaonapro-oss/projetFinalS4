<?php

namespace App\Controllers;

use App\Models\PrefixeModel;
use App\Models\ClientModel;

class ClientDashboardController extends BaseController
{

    protected $clientModel;

    public function __construct()
    {
        $this->clientModel  = new ClientModel();
    }

    // Affiche la page de connexion
    public function index()
    {

        $client = $this->clientModel->find(session()->get('client_id'));
    
    
        return view('client/dashboard', [
            'solde_actuel' => $client['solde_actuel']
        ]);
    }


}