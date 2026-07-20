<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table            = 'transactions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    
    // Nouveaux champs V2 inclus dans la liste autorisée
    protected $allowedFields    = [
        'reference', 'client_source_id', 'client_destination_id', 
        'type_operation_id', 'montant_brut', 'montant_frais', 
        'montant_net', 'frais_retrait_inclus', 'part_notre_commission', 
        'part_operateur_tiers', 'operateur_dest_id', 'code_groupe', 'statut'
    ];

    protected $useTimestamps    = true;
    protected $createdField     = 'cree_le';
    protected $updatedField     = '';
    protected $dateFormat       = 'datetime';

    /**
     * Récupère l'historique complet en affichant l'opérateur de destination
     */
    public function getHistoriqueClient($clientId)
    {
        return $this->select('transactions.*, types_operation.code as type_code, types_operation.code as type_nom, operateurs.nom as operateur_nom')
                    ->join('types_operation', 'types_operation.id = transactions.type_operation_id')
                    ->join('operateurs', 'operateurs.id = transactions.operateur_dest_id', 'left')
                    ->groupStart()
                        ->where('client_source_id', $clientId)
                        ->orWhere('client_destination_id', $clientId)
                    ->groupEnd()
                    ->orderBy('transactions.cree_le', 'DESC')
                    ->findAll();
    }
}