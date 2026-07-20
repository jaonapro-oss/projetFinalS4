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
     * Calcule le montant des frais de base + la surtaxe éventuelle de l'opérateur tiers
     */
    public function calculerFraisV2($typeOperationId, $montant, $operateurTiers = null)
    {
        $bareme = $this->where('type_operation_id', $typeOperationId)
                       ->where('montant_min <=', $montant)
                       ->where('montant_max >=', $montant)
                       ->first();

        if (!$bareme) {
            return 0.00;
        }

        $fraisFixe = (float)$bareme['frais_fixe'];
        $fraisPourcentage = (float)$bareme['frais_pourcentage'];

        // Gestion de la surtaxe V2 si opérateur externe fourni
        if ($operateurTiers && isset($operateurTiers['est_interne']) && $operateurTiers['est_interne'] == 0) {
            $fraisPourcentage += (float)$operateurTiers['commission_supp_pourcentage'];
        }

        $fraisCalculés = $fraisFixe + ($montant * ($fraisPourcentage / 100));

        return round($fraisCalculés, 2);
    }
}