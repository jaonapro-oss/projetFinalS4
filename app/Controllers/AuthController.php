<?php

namespace App\Controllers;

use App\Models\PrefixeModel;
use App\Models\ClientModel;

class AuthController extends BaseController
{
    protected $prefixeModel;
    protected $clientModel;

    public function __construct()
    {
        $this->prefixeModel = new PrefixeModel();
        $this->clientModel  = new ClientModel();
    }

    // Affiche la page de connexion
    public function index()
    {
        // Si le client est déjà connecté, on le redirige directement vers son tableau de bord
        if (session()->has('client_id')) {
            return redirect()->to('/client/dashboard');
        }
        return view('client/auth/login');
    }

    // Traitement du login automatique
    public function login()
    {
        $numero = trim($this->request->getPost('numero_telephone'));

        // Validation de base : obligatoire et numérique
        if (empty($numero) || !is_numeric($numero)) {
            return redirect()->back()->withInput()->with('error', 'Veuillez entrer un numéro de téléphone valide.');
        }

        // --- ALGORITHME DE VÉRIFICATION DU PRÉFIXE ---
        // On extrait les 3 premiers caractères du numéro renseigné
        $extraitPrefixe = substr($numero, 0, 3);

        // On cherche si ce préfixe existe et est configuré comme ACTIF par l'opérateur
        $prefixeValide = $this->prefixeModel->where('prefixe', $extraitPrefixe)
                                            ->where('actif', true)
                                            ->first();

        if (!$prefixeValide) {
            return redirect()->back()->withInput()->with('error', "Ce numéro n'appartient pas à un opérateur mobile money valide (ex: préfixes valides 033, 037).");
        }

        // --- LOGIN OU INSCRIPTION AUTOMATIQUE À LA VOLÉE ---
        // Cette méthode (créée précédemment dans notre ClientModel) cherche le numéro ou le crée s'il est inconnu
        $client = $this->clientModel->loginOuInscription($numero);

        // Sauvegarde des informations essentielles en Session
        session()->set([
            'client_id' => $client['id'],
            'client_numero' => $client['numero_telephone']
        ]);

        return redirect()->to('/client/dashboard')->with('success', 'Connexion automatique réussie !');
    }

    // Déconnexion du client
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/client/login');
    }
}