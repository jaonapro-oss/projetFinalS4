<?php

namespace App\Controllers\Client;

use App\Controllers\BaseController;
use App\Models\ClientModel;
use App\Models\TransactionModel;
use App\Models\BaremeFraisModel; // Ajout du modèle de barème

class DepotController extends BaseController
{
    protected $clientModel;
    protected $transactionModel;
    protected $baremeFraisModel; // Propriété pour le modèle de barème

    public function __construct()
    {
        $this->clientModel = new ClientModel();
        $this->transactionModel = new TransactionModel();
        $this->baremeFraisModel = new BaremeFraisModel(); // Initialisation
    }

    public function index()
    {
        if (!session()->has('client_id')) {
            return redirect()->to('/client/login');
        }

        return view('client/operations/depot');
    }

    public function store()
    {
        if (!session()->has('client_id')) {
            return redirect()->to('/client/login');
        }

        $clientId = session()->get('client_id');
        $montantBrut = $this->request->getPost('montant');

        if (empty($montantBrut) || !is_numeric($montantBrut) || $montantBrut <= 0) {
            return redirect()->back()->withInput()->with('error', 'Veuillez saisir un montant valide supérieur à 0 Ar.');
        }

        $montantBrut = (float)$montantBrut;

        // 1. Récupérer dynamiquement l'ID du type d'opération "depot"
        $db = \Config\Database::connect();
        $typeOperation = $db->table('types_operation')
                            ->where('code', 'DEPOT') 
                            ->get()
                            ->getRowArray();

        if (!$typeOperation) {
            return redirect()->back()->with('error', "Configuration système manquante : le type d'opération 'depot' n'existe pas.");
        }

        $typeOperationId = $typeOperation['id'];

        // 2. Interroger le barème pour calculer les frais de dépôt
        // Grâce au code de ton BaremeController, cela retournera 0.00
        $frais = $this->baremeFraisModel->calculerFraisV2($typeOperationId, $montantBrut);

        // Règle métier du Dépôt : Le client donne une somme physique (Montant Brut).
        // Le montant net crédité sur son compte est : Montant Brut - Frais
        $montantNet = $montantBrut - $frais;

        if ($montantNet <= 0) {
            return redirect()->back()->withInput()->with('error', 'Le montant saisi est inférieur ou égal aux frais appliqués.');
        }

        // 3. Vérifier le client
        $client = $this->clientModel->find($clientId);
        if (!$client) {
            return redirect()->to('/client/logout');
        }

        // Démarrage de la transaction de base de données
        $db->transStart();

        // 4. Mise à jour du solde du client (On ajoute le montant NET)
        $nouveauSolde = (float)$client['solde_actuel'] + $montantNet;
        $this->clientModel->update($clientId, [
            'solde_actuel' => $nouveauSolde
        ]);

        // 5. Enregistrement de la transaction avec les frais calculés
        $this->transactionModel->insert([
            'reference'             => 'DEP' . strtoupper(uniqid()),
            'client_source_id'      => $clientId,
            'client_destination_id' => null, 
            'type_operation_id'     => $typeOperationId,
            'montant_brut'          => $montantBrut, // Ce que l'utilisateur dépose physiquement
            'montant_frais'         => $frais,       // Les frais (ici 0.00 par sécurité contrôleur)
            'montant_net'           => $montantNet,  // Ce qui arrive réellement sur le solde
            'statut'                => 'succes'
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Une erreur technique est survenue.');
        }

        $messageSuccess = 'Dépôt de ' . number_format($montantBrut, 2, ',', ' ') . ' Ar effectué avec succès !';
        if ($frais > 0) {
            $messageSuccess .= ' (Frais appliqués : ' . number_format($frais, 2, ',', ' ') . ' Ar)';
        }

        return redirect()->to('/client/dashboard')->with('success', $messageSuccess);
    }
}