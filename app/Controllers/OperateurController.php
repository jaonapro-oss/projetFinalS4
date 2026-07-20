<?php

namespace App\Controllers;

use App\Models\OperateurModel;

class OperateurController extends BaseController
{
    protected $operateurModel;

    public function __construct()
    {
        $this->operateurModel = new OperateurModel();
    }

    // Liste des opérateurs et configurations des commissions
    public function index()
    {
        $data['operateurs'] = $this->operateurModel->findAll();
        return view('operator/operateurs/index', $data);
    }

    // Mise à jour du pourcentage de commission d'un opérateur
    public function updateCommission($id)
    {
        $operateur = $this->operateurModel->find($id);
        if (!$operateur) {
            return redirect()->to('/operator/operateurs')->with('error', 'Opérateur introuvable.');
        }

        $validation = $this->validate([
            'commission_supp_pourcentage' => [
                'rules'  => 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
                'errors' => [
                    'required'             => 'Le pourcentage est obligatoire.',
                    'numeric'              => 'Le pourcentage doit être un nombre valide.',
                    'greater_than_equal_to'=> 'Le pourcentage ne peut pas être négatif.',
                    'less_than_equal_to'   => 'Le pourcentage ne peut pas dépasser 100%.'
                ]
            ]
        ]);

        if (!$validation) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->operateurModel->update($id, [
            'commission_supp_pourcentage' => (float) $this->request->getPost('commission_supp_pourcentage')
        ]);

        return redirect()->to('/operator/operateurs')->with('success', 'Configuration de la commission mise à jour pour ' . esc($operateur['nom']) . '.');
    }
}