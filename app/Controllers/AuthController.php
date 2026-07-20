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
        // Correction de la redirection : si déjà connecté, on l'envoie sur le dashboard, pas le logout
        if (session()->has('client_id')) {
            return redirect()->to('/client/dashboard');
        }
        return view('client/auth/login');
    }

    // Traitement du login avec restriction opérateur interne
    public function login()
    {
        $numero = trim($this->request->getPost('numero_telephone'));

        // Validation de base : obligatoire et numérique
        if (empty($numero) || !is_numeric($numero)) {
            return redirect()->back()->withInput()->with('error', 'Veuillez entrer un numéro de téléphone valide.');
        }

        // --- ALGORITHME DE VÉRIFICATION DE L'OPÉRATEUR ---
      
        $operateur = $this->prefixeModel->obtenirOperateurParNumero($numero);

        // 1. Si le préfixe n'est pas enregistré ou est inactif
        if (!$operateur) {
            return redirect()->back()->withInput()->with('error', "Ce numéro n'appartient pas à un opérateur mobile valide.");
        }

        // 2. SÉCURITÉ : Si le numéro appartient à un opérateur tiers (ex: Orange/Airtel externe)
        // On bloque la connexion car seuls les clients de l'opérateur interne peuvent se connecter
        if ((int)$operateur['est_interne'] !== 1) {
            return redirect()->back()->withInput()->with('error', "La connexion est réservée aux clients du réseau interne .");
        }

        // --- LOGIN OU INSCRIPTION AUTOMATIQUE À LA VOLÉE ---
        // Le numéro est valide et appartient bien à notre réseau interne
        $client = $this->clientModel->loginOuInscription($numero);

        // Sauvegarde des informations essentielles en Session
        session()->set([
            'client_id' => $client['id'],
            'client_numero' => $client['numero_telephone']
        ]);

        return redirect()->to('/client/dashboard')->with('success', 'Connexion réussie !');
    }

    // Déconnexion du client
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/client/login');
    }
}