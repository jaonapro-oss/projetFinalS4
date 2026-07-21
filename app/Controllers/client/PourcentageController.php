<?php

namespace App\Controllers\Client;

use App\Controllers\BaseController;
use App\Models\ClientModel;

class PourcentageController extends BaseController
{
    protected $clientModel;

    public function __construct()
    {
        $this->clientModel = new ClientModel();
       
    }

    public function index()
    {
        

        return view('client/epargne');
    }

    public function store()
    {
        if (!session()->has('client_id')) {
            return redirect()->to('/client/login');
        }

        $clientId = session()->get('client_id');
        $pourcentage =  $this->request->getPost('pourcentage');

        if (empty($pourcentage) || !is_numeric($pourcentage) || $pourcentage < 0) {
            return redirect()->back()->withInput()->with('error', 'Veuillez saisir un pourcentage valide supérieur ou egal a 0 Ar.');
        }

        $pourcentage = (float) $pourcentage;

        
      
        $this->clientModel->update($clientId, [
            'epargne' => $pourcentage
        ]);

       
        

        $messageSuccess = "Pourcentage insere avec success : ". $pourcentage . " %";
        

        return redirect()->to('/client/dashboard')->with('success', $messageSuccess);
    }
}