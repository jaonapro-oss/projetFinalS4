<?php

namespace App\Models;

use CodeIgniter\Model;

class PrefixeModel extends Model
{
    protected $table = 'prefixes';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = ['prefixe', 'actif', 'cree_le', 'modifie_le'];


    protected $useTimestamps = true;
    protected $createdField = 'cree_le';
    protected $updatedField = 'modifie_le';
    protected $dateFormat = 'datetime';
}