<?php

namespace App\Controllers;

use App\Models\TypeOperationModel;

class TypeOperationController extends BaseController
{
    protected $typeModel;

    public function __construct()
    {
        $this->typeModel = new TypeOperationModel();
    }

    // Liste des types d'opérations
    public function index()
    {
        $data['types'] = $this->typeModel->findAll();
        return view('operator/types/index', $data);
    }

    // Enregistrement d'un nouveau type
    public function store()
    {
        $validation = $this->validate([
            'code' => [
                'rules'  => 'required|alpha_dash|is_unique[types_operation.code]|max_length[20]',
                'errors' => [
                    'required'   => 'Le code est obligatoire.',
                    'alpha_dash' => 'Le code ne doit contenir que des lettres, chiffres ou tirets (sans espaces).',
                    'is_unique'  => 'Ce code d\'opération existe déjà.'
                ]
            ],
            'nom' => [
                'rules'  => 'required|max_length[50]',
                'errors' => [
                    'required' => 'Le nom public est obligatoire.'
                ]
            ]
        ]);

        if (!$validation) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // On force le code en MAJUSCULES pour la cohérence de l'application
        $this->typeModel->insert([
            'code' => strtoupper($this->request->getPost('code')),
            'nom'  => $this->request->getPost('nom')
        ]);

        return redirect()->to('/operator/types')->with('success', 'Type d\'opération créé.');
    }

    // Suppression d'un type d'opération
    public function delete($id)
    {
        try {
            $this->typeModel->delete($id);
            return redirect()->to('/operator/types')->with('success', 'Type d\'opération supprimé.');
        } catch (\Exception $e) {
            // Sécurité si des barèmes ou transactions sont liés à cet ID (contrainte RESTRICT/CASCADE)
            return redirect()->to('/operator/types')->with('errors', [
                'foreign_key' => 'Impossible de supprimer ce type car des barèmes ou des transactions y sont rattachés.'
            ]);
        }
    }
}