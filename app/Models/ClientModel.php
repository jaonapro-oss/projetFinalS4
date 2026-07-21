<?php

namespace App\Models;

use CodeIgniter\Model;

class ClientModel extends Model
{
    protected $table            = 'clients';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['numero_telephone', 'solde_actuel', 'solde_epargne', 'epargne' ];

    // Gestion automatique des dates par CodeIgniter
    protected $useTimestamps    = true;
    protected $createdField     = 'cree_le';
    protected $updatedField     = 'modifie_le';
    protected $dateFormat       = 'datetime';

    /**
     * Récupère un client par son numéro, ou le crée s'il n'existe pas.
     */
    public function loginOuInscription($numero)
    {
        $client = $this->where('numero_telephone', $numero)->first();

        if (!$client) {
            $id = $this->insert([
                'numero_telephone' => $numero,
                'solde_actuel'     => 0.00
            ]);
            return $this->find($id);
        }

        return $client;
    }
}