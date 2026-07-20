<?php

namespace App\Controllers;

use App\Models\PrefixeModel;

class PrefixeController extends BaseController
{
    protected $prefixeModel;

    public function __construct()
    {
        $this->prefixeModel = new PrefixeModel();
    }

    // Liste des préfixes
    public function index()
    {
        $data['prefixes'] = $this->prefixeModel->findAll();
        return view('operator/prefixes/index', $data);
    }

    // Enregistrement d'un nouveau préfixe
    public function store()
    {
        $validation = $this->validate([
            'prefixe' => [
                'rules'  => 'required|exact_length[3]|is_unique[prefixes.prefixe]',
                'errors' => [
                    'required'    => 'Le préfixe est obligatoire.',
                    'exact_length'=> 'Le préfixe doit comporter exactement 3 chiffres.',
                    'is_unique'   => 'Ce préfixe existe déjà.'
                ]
            ]
        ]);

        if (!$validation) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->prefixeModel->insert([
            'prefixe' => $this->request->getPost('prefixe'),
            'actif'   => true
        ]);

        return redirect()->to('/operator/prefixes')->with('success', 'Préfixe ajouté avec succès.');
    }

    // Basculer le statut Actif / Inactif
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

    // Supprimer un préfixe
    public function delete($id)
    {
        $this->prefixeModel->delete($id);
        return redirect()->to('/operator/prefixes')->with('success', 'Préfixe supprimé.');
    }
}