<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table            = 'transactions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'reference', 'client_source_id', 'client_destination_id', 
        'type_operation_id', 'montant_brut', 'montant_frais', 
        'montant_net', 'statut'
    ];

    // Seul cree_le est géré à l'insertion
    protected $useTimestamps    = true;
    protected $createdField     = 'cree_le';
    protected $updatedField     = ''; // Pas de modifie_le pour les transactions
    protected $dateFormat       = 'datetime';

    /**
     * Récupère l'historique complet d'un client (Dépôts, Retraits et Transferts reçus/envoyés)
     */
    public function getHistoriqueClient($clientId)
    {
        return $this->select('transactions.*, types_operation.code as type_nom')
                    ->join('types_operation', 'types_operation.id = transactions.type_operation_id')
                    ->groupStart()
                        ->where('client_source_id', $clientId)
                        ->orWhere('client_destination_id', $clientId)
                    ->groupEnd()
                    ->orderBy('transactions.cree_le', 'DESC')
                    ->findAll();
    }
}