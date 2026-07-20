<?php

namespace App\Controllers\Client;

use App\Controllers\BaseController;
use App\Models\ClientModel;
use App\Models\TransactionModel;
use App\Models\BaremeFraisModel;
use App\Models\PrefixeModel;

class RetraitController extends BaseController
{
    protected $clientModel;
    protected $transactionModel;

    public function __construct()
    {
        $this->clientModel = new ClientModel();
        $this->transactionModel = new TransactionModel();
    }

    // Affiche le formulaire de retrait
    public function index()
    {
        if (!session()->has('client_id')) {
            return redirect()->to('/client/login');
        }

        return view('client/operations/retrait');
    }

    public function store()
    {
        if (!session()->has('client_id')) {
            return redirect()->to('/client/login');
        }

        $clientId = session()->get('client_id');
        $montantBrut = (float) $this->request->getPost('montant');

        if ($montantBrut <= 0) {
            return redirect()->back()->withInput()->with('error', 'Veuillez saisir un montant valide.');
        }

        // 1. Récupération des données du client et de son opérateur
        $client = $this->clientModel->find($clientId);
        if (!$client) {
            return redirect()->back()->with('error', "Client introuvable.");
        }

        $prefixeModel = new PrefixeModel();
        $operateur = $prefixeModel->obtenirOperateurParNumero($client['numero_telephone']);
        
        if (!$operateur) {
            return redirect()->back()->withInput()->with('error', "Impossible de déterminer votre opérateur d'origine.");
        }

        // 2. Types d'opération et barèmes
        $db = \Config\Database::connect();
        $typeOp = $db->table('types_operation')->where('code', 'RETRAIT')->get()->getRowArray();

        if (!$typeOp) {
            return redirect()->back()->with('error', "Configuration manquante pour le type d'opération.");
        }

        // 3. Calcul des frais de retrait
        $baremeModel = new BaremeFraisModel();
        $frais = $baremeModel->calculerFraisV2($typeOp['id'], $montantBrut);

        // Total à débiter du compte : Le montant demandé en main + les frais calculés
        $totalADebiter = $montantBrut + $frais;
        $soldeActuel = (float) $client['solde_actuel'];

        if ($soldeActuel < $totalADebiter) {
            return redirect()->back()->withInput()->with('error', "Solde insuffisant. Pour retirer " . number_format($montantBrut, 2, ',', ' ') . " Ar, il vous faut un total de " . number_format($totalADebiter, 2, ',', ' ') . " Ar (dont " . number_format($frais, 2, ',', ' ') . " Ar de frais).");
        }

        // 4. Traitement SQL sécurisé transactionnel
        $db->transStart();

        // Déduction du solde global (Montant net + frais)
        $this->clientModel->update($clientId, [
            'solde_actuel' => $soldeActuel - $totalADebiter
        ]);

        // Insertion avec les détails financiers séparés
        $this->transactionModel->insert([
            'reference'             => 'RET' . strtoupper(uniqid()),
            'code_groupe'           => null, // Opération unitaire
            'client_source_id'      => $clientId,
            'client_destination_id' => null, // Retrait au guichet/distributeur
            'type_operation_id'     => $typeOp['id'],
            'operateur_dest_id'     => $operateur['id'], // Notre propre opérateur interne
            'montant_brut'          => $totalADebiter,  // Ce qui sort du compte
            'montant_frais'         => $frais,          // Les frais globaux retenus
            'montant_net'           => $montantBrut,    // Ce que le client reçoit en main
            'frais_retrait_inclus'  => 1,               // Par définition un retrait inclut ses propres frais
            'part_notre_commission' => $frais,          // Revient à notre réseau
            'part_operateur_tiers'  => 0.00,           // Pas d'intermédiaire tiers
            'statut'                => 'succes'
        ]);

        $db->transComplete();

        return redirect()->to('/client/dashboard')->with('success', "Retrait de " . number_format($montantBrut, 2, ',', ' ') . " Ar réussi. Frais appliqués : " . number_format($frais, 2, ',', ' ') . " Ar.");
    }
}