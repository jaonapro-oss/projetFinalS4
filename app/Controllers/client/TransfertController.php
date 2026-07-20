<?php

namespace App\Controllers\Client;

use App\Controllers\BaseController;
use App\Models\ClientModel;
use App\Models\TransactionModel;
use App\Models\BaremeFraisModel;

class TransfertController extends BaseController
{
    protected $clientModel;
    protected $transactionModel;

    public function __construct()
    {
        $this->clientModel = new ClientModel();
        $this->transactionModel = new TransactionModel();
    }

    // Affiche le formulaire de transfert
    public function index()
    {
        if (!session()->has('client_id')) {
            return redirect()->to('/client/login');
        }

        return view('client/operations/transfert');
    }
    public function store()
    {
        if (!session()->has('client_id')) {
            return redirect()->to('/client/login');
        }

        $sourceId   = session()->get('client_id');
        $numeroDest = trim($this->request->getPost('numero_destination'));
        $montantBrut = (float)$this->request->getPost('montant');

        if ($montantBrut <= 0 || $numeroDest === session()->get('client_numero')) {
            return redirect()->back()->withInput()->with('error', 'Données de transfert invalides.');
        }

        $clientModel = new ClientModel();

        // 1. Vérification de l'existence du destinataire
        $destinataire = $clientModel->where('numero_telephone', $numeroDest)->first();
        if (!$destinataire) {
            return redirect()->back()->withInput()->with('error', "Destinataire introuvable.");
        }

        // 2. Recherche du type d'opération & calcul des frais
        $db = \Config\Database::connect();
        $typeOp = $db->table('types_operation')->where('code', 'TRANSFERT')->get()->getRowArray();
        
        if (!$typeOp) {
            return redirect()->back()->with('error', "Erreur de configuration.");
        }

        $baremeModel = new BaremeFraisModel();
        $frais = $baremeModel->calculerFrais($typeOp['id'], $montantBrut);
        
        // Ce qui est retiré du compte de l'expéditeur
        $totalADebiter = $montantBrut + $frais;

        // 3. Vérification du solde de l'expéditeur
        $expediteur = $clientModel->find($sourceId);
        $soldeExpediteur = (float)$expediteur['solde_actuel'];

        if ($soldeExpediteur < $totalADebiter) {
            return redirect()->back()->withInput()->with('error', "Solde insuffisant. Total requis : " . number_format($totalADebiter, 2, ',', ' ') . " Ar (dont " . number_format($frais, 2, ',', ' ') . " Ar de frais).");
        }

        // 4. Exécution de la transaction monétaire
        $db->transStart();

        // Débit Expéditeur
        $clientModel->update($sourceId, ['solde_actuel' => $soldeExpediteur - $totalADebiter]);
        
        // Crédit Destinataire (reçoit le montant net)
        $clientModel->update($destinataire['id'], ['solde_actuel' => (float)$destinataire['solde_actuel'] + $montantBrut]);

        // Historisation
        $transactionModel = new TransactionModel();
        $transactionModel->insert([
            'reference'             => 'TRA' . strtoupper(uniqid()),
            'client_source_id'      => $sourceId,
            'client_destination_id' => $destinataire['id'],
            'type_operation_id'     => $typeOp['id'],
            'montant_brut'          => $totalADebiter,
            'montant_frais'         => $frais,
            'montant_net'           => $montantBrut,
            'statut'                => 'succes'
        ]);

        $db->transComplete();

        return redirect()->to('/client/dashboard')->with('success', "Transfert de " . number_format($montantBrut, 2, ',', ' ') . " Ar envoyé avec succès à " . esc($numeroDest) . " (Frais : " . number_format($frais, 2, ',', ' ') . " Ar).");
    }
}