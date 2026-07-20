<?php

namespace App\Models;

use CodeIgniter\Model;

class TypeOperationModel extends Model
{
    protected $table = 'types_operation';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = ['code', 'nom', 'cree_le', 'modifie_le'];

    protected $useTimestamps = true;
    protected $createdField = 'cree_le';
    protected $updatedField = 'modifie_le';
    protected $dateFormat = 'datetime';
}