<?php

namespace App\Models;

use CodeIgniter\Model;

class BaremeFraisModel extends Model
{
    protected $table            = 'baremes_frais';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['type_operation_id', 'montant_min', 'montant_max', 'frais_fixe', 'frais_pourcentage', 'cree_le', 'modifie_le'];

    protected $useTimestamps    = true;
    protected $createdField     = 'cree_le';
    protected $updatedField     = 'modifie_le';
    protected $dateFormat       = 'datetime';

    /**
     * Calcule le montant des frais pour un type d'opération et un montant donné
     */
    public function calculerFrais($typeOperationId, $montant)
    {
        // On cherche le barème correspondant à la tranche de montant
        $bareme = $this->where('type_operation_id', $typeOperationId)
                       ->where('montant_min <=', $montant)
                       ->where('montant_max >=', $montant)
                       ->first();

        if (!$bareme) {
            return 0.00; // Pas de barème trouvé = pas de frais appliqués par défaut
        }

        $fraisFixe = (float)$bareme['frais_fixe'];
        $fraisPourcentage = (float)$bareme['frais_pourcentage'];

        // Calcul final : part fixe + part en pourcentage
        $fraisCalculés = $fraisFixe + ($montant * ($fraisPourcentage / 100));

        return round($fraisCalculés, 2);
    }
}