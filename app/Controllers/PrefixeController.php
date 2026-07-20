<?php

namespace App\Controllers;

use App\Models\PrefixeModel;
use App\Models\OperateurModel; 

class PrefixeController extends BaseController
{
    protected $prefixeModel;
    protected $operateurModel;

    public function __construct()
    {
        $this->prefixeModel = new PrefixeModel();
        $this->operateurModel = new OperateurModel(); // Initialisation[cite: 36]
    }

    // Liste des préfixes
    public function index()
    {
        // Utilisation de la jointure pour afficher le nom de l'opérateur
        $data['prefixes']   = $this->prefixeModel->obtenirToutAvecOperateur();
        // Récupération des opérateurs pour le formulaire d'ajout
        $data['operateurs'] = $this->operateurModel->findAll(); 

        return view('operator/prefixes/index', $data);
    }

    // Enregistrement d'un nouveau préfixe
    public function store()
    {
        $validation = $this->validate([
            'prefixe' => [
                'rules'  => 'required|exact_length[3]|is_unique[prefixes.prefixe]',
                'errors' => [
                    'required'     => 'Le préfixe est obligatoire.',
                    'exact_length' => 'Le préfixe doit comporter exactement 3 chiffres.',
                    'is_unique'    => 'Ce préfixe existe déjà.'
                ]
            ],
            'operateur_id' => [
                'rules'  => 'required|is_not_unique[operateurs.id]',
                'errors' => [
                    'required'       => 'Veuillez associer un opérateur à ce préfixe.',
                    'is_not_unique'  => 'L\'opérateur sélectionné est invalide.'
                ]
            ]
        ]);

        if (!$validation) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->prefixeModel->insert([
            'prefixe'      => $this->request->getPost('prefixe'),
            'operateur_id' => $this->request->getPost('operateur_id'), // Liaison dynamique de l'opérateur
            'actif'        => true
        ]);

        return redirect()->to('/operator/prefixes')->with('success', 'Préfixe enregistré avec succès.');
    }

    // Basculer le statut Actif / Inactif[cite: 38]
    public function toggle($id)
    {
        $prefixe = $this->prefixeModel->find($id);
        if ($prefixe) {
            $this->prefixeModel->update($id, [
                'actif' => !$prefixe['actif']
            ]);
        }
        return redirect()->to('/operator/prefixes')->with('success', 'Statut du préfixe mis à jour.');
    }

    // Supprimer un préfixe[cite: 38]
    public function delete($id)
    {
        $this->prefixeModel->delete($id);
        return redirect()->to('/operator/prefixes')->with('success', 'Préfixe supprimé.');
    }
}