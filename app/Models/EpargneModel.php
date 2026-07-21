<?php

namespace App\Models;

use CodeIgniter\Model;

class EpargneModel extends Model
{
    protected $table            = 'epargne';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['montant', 'id_transaction', ];

    // Gestion automatique des dates par CodeIgniter
    protected $useTimestamps    = true;
    protected $createdField     = 'cree_le';
    protected $updatedField     = '';
    protected $dateFormat       = 'datetime';

   
}