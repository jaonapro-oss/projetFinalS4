<?php

namespace App\Models;

use CodeIgniter\Model;

class PrefixeModel extends Model
{
    protected $table            = 'prefixes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['prefixe', 'operateur_id', 'actif', 'cree_le', 'modifie_le']; // Parfaitement configuré[cite: 37]

    protected $useTimestamps    = true;
    protected $createdField     = 'cree_le';
    protected $updatedField     = 'modifie_le';
    protected $dateFormat       = 'datetime';

    /**
     * Récupère tous les préfixes avec les informations de leur opérateur
     */
    public function obtenirToutAvecOperateur()
    {
        return $this->select('prefixes.*, operateurs.nom as operateur_nom, operateurs.code as operateur_code')
                    ->join('operateurs', 'operateurs.id = prefixes.operateur_id', 'left')
                    ->findAll();
    }

    /**
     * Détermine l'opérateur associé à un numéro de téléphone à partir de son préfixe
     */
    public function obtenirOperateurParNumero($numero)
    {
        $prefixeSaisi = substr(trim($numero), 0, 3); // Extrait les 3 premiers chiffres[cite: 37]

        return $this->select('operateurs.*')
                    ->join('operateurs', 'operateurs.id = prefixes.operateur_id')
                    ->where('prefixes.prefixe', $prefixeSaisi)
                    ->where('prefixes.actif', 1)
                    ->first();
    }
}