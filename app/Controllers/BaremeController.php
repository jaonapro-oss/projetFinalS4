<?php

namespace App\Controllers;

use App\Models\BaremeFraisModel;
use App\Models\TypeOperationModel;

class BaremeController extends BaseController
{
    protected $baremeModel;
    protected $typeModel;

    public function __construct()
    {
        $this->baremeModel = new BaremeFraisModel();
        $this->typeModel = new TypeOperationModel();
    }

    // Affichage des barèmes groupés par type d'opération
    public function index()
    {
        $data['types'] = $this->typeModel->findAll();

        // Récupérer les barèmes avec le nom de l'opération
        $data['baremes'] = $this->baremeModel->select('baremes_frais.*, types_operation.nom as type_nom')
            ->join('types_operation', 'types_operation.id = baremes_frais.type_operation_id')
            ->orderBy('type_operation_id', 'ASC')
            ->orderBy('montant_min', 'ASC')
            ->findAll();
        return view('operator/baremes/index', $data);
    }

    // Enregistrement avec vérification de non-chevauchement et gratuité du dépôt
    public function store()
    {
    

        // 1. Validation de base (on vérifie juste que ce sont des nombres valides)
        $rules = [
            'type_operation_id' => 'required|is_not_unique[types_operation.id]',
            'montant_min' => 'required|numeric|greater_than_equal_to[0]',
            'montant_max' => 'required|numeric',
            'frais_fixe' => 'required|numeric|greater_than_equal_to[0]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $typeId = $this->request->getPost('type_operation_id');
        $min = (float) $this->request->getPost('montant_min');
        $max = (float) $this->request->getPost('montant_max');
        $frais = (float) $this->request->getPost('frais_fixe');

        // 2. VÉRIFICATION MANUELLE : Max doit être strictement supérieur à Min
        if ($max <= $min) {
            return redirect()->back()->withInput()->with('errors', [
                'montant_max' => "Le montant maximum doit être strictement supérieur au montant minimum."
            ]);
        }

       

        // 4. ALGORITHME DE VÉRIFICATION DES CHEVAUCHEMENTS
        $tranchesExistantes = $this->baremeModel->where('type_operation_id', $typeId)->findAll();

        foreach ($tranchesExistantes as $tranche) {
            $existantMin = (float) $tranche['montant_min'];
            $existantMax = (float) $tranche['montant_max'];

            if ($min <= $existantMax && $max >= $existantMin) {
                return redirect()->back()->withInput()->with('errors', [
                    'chevauchement' => "Impossible d'ajouter cette tranche. Elle chevauche la tranche existante : [{$existantMin} - {$existantMax}]"
                ]);
            }
        }

        // 5. Insertion
        $this->baremeModel->insert([
            'type_operation_id' => $typeId,
            'montant_min' => $min,
            'montant_max' => $max,
            'frais_fixe' => $frais,
            'frais_pourcentage' => 0.00
        ]);

        return redirect()->to('/operator/baremes')->with('success', 'Tranche de barème ajoutée avec succès.');
    }

    // Suppression d'une tranche
    public function delete($id)
    {
        $this->baremeModel->delete($id);
        return redirect()->to('/operator/baremes')->with('success', 'Tranche supprimée.');
    }
}