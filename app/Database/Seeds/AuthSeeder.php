<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AuthSeeder extends Seeder
{
    public function run()
    {
        // Insertion des rôles
        $roles = [['name' => 'admin'], ['name' => 'user']];
        $this->db->table('roles')->insertBatch($roles);

        // Insertion d'un utilisateur de test (mot de passe : "secret123")
        $this->db->table('users')->insert([
            'nom'        => 'Dupont',
            'prenom'     => 'Jean',
            'email'      => 'jean@exemple.com',
            'password'   => password_hash('secret123', PASSWORD_BCRYPT),
            'idrole'     => 1, // admin
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }
}