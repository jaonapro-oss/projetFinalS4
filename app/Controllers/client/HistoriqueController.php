<?php

namespace App\Controllers\Client;

use App\Controllers\BaseController;
use App\Models\TransactionModel;

class HistoriqueController extends BaseController
{
    protected $transactionModel;

    public function __construct()
    {
        $this->transactionModel = new TransactionModel();
    }

    public function index()
    {
        // Sécurité : Vérifier si le client est connecté
        if (!session()->has('client_id')) {
            return redirect()->to('/client/login');
        }

        $clientId = session()->get('client_id');

        // Récupération des transactions (Source OU Destination)
        $data['transactions'] = $this->transactionModel
            ->select('transactions.*, types_operation.nom as type_nom, types_operation.code as type_code,
                      src.numero_telephone as source_numero, dest.numero_telephone as dest_numero')
            ->join('types_operation', 'types_operation.id = transactions.type_operation_id')
            ->join('clients as src', 'src.id = transactions.client_source_id', 'left')
            ->join('clients as dest', 'dest.id = transactions.client_destination_id', 'left')
            ->groupStart()
                ->where('transactions.client_source_id', $clientId)
                ->orWhere('transactions.client_destination_id', $clientId)
            ->groupEnd()
            ->orderBy('transactions.cree_le', 'DESC') // Plus récent en premier
            ->findAll();

        return view('client/operations/historique', $data);
    }
}