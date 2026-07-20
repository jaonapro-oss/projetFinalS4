<?php

namespace App\Controllers;

use App\Models\ClientModel;
use App\Models\TransactionModel;

class ClientDashboardController extends BaseController
{
    protected $clientModel;
    protected $transactionModel;

    public function __construct()
    {
        $this->clientModel      = new ClientModel();
        $this->transactionModel = new TransactionModel();
    }

    public function index()
    {
        $clientId = session()->get('client_id');

        if (empty($clientId)) {
            return redirect()->to('client/login');
        }

        $client = $this->clientModel->find($clientId);

        if (!$client) {
            return redirect()->to('client/login');
        }

        $transactions = $this->transactionModel
            ->getHistoriqueClient((int) $client['id']);

        $transactions = array_slice($transactions, 0, 5);

        return view('client/dashboard', [
            'solde_actuel' => (float) ($client['solde_actuel'] ?? 0),
            'transactions' => $transactions,
        ]);
    }
}