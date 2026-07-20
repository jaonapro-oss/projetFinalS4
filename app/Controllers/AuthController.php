<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\RoleModel;


class AuthController extends BaseController
{
    public function index()
    {
        return view('auth/login');
    }


    public function logout(){
        
        $session = \Config\Services::session();
        $session->destroy();
        return redirect()->to(base_url('/'));
    }

    public function check()
    {
        // 1. Règles de validation
        $rules = [
            'email' => [
                'rules'  => 'required|valid_email',
                'errors' => ['valid_email' => "Format d'email invalide."]
            ],
            'password' => [
                'rules'  => 'required|min_length[6]',
                'errors' => ['min_length' => "Le mot de passe doit contenir au moins 6 caractères."]
            ]
        ];

        if (!$this->validate($rules)) {
            $errors = $this->validator->getErrors();
            
            if ($this->request->isAJAX()) {
                // On cible le champ en fonction de l'erreur
                $target = isset($errors['email']) ? 'email' : 'password';
                $msg = $errors[$target];
                return $this->response->setJSON(['success' => false, 'target' => $target, 'message' => $msg]);
            }

            return redirect()->back()->withInput()->with('error', reset($errors));
        }

        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();
        $user = $userModel->where('email', $email)->first();

        // 2. Vérification de l'existence de l'email
        if (!$user) {
            $msg = "Cet email n'existe pas.";
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'target' => 'email', 'message' => $msg]);
            }
            return redirect()->back()->withInput()->with('error', $msg);
        }

        // 3. Vérification du mot de passe
        if (!password_verify($password, $user['password'])) {
            $msg = "Mot de passe incorrect.";
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'target' => 'password', 'message' => $msg]);
            }
            return redirect()->back()->withInput()->with('error', $msg);
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['success' => true]);
        }

        $roleModel = new RoleModel();
        $role = $roleModel->find($user['idrole']);

        // --- Connexion finale ---
        $session = \Config\Services::session();
        $session->set([
            'userId'     => $user['id'],
            'userNom'    => $user['nom'],
            'userPrenom' => $user['prenom'],
            'userEmail'  => $user['email'],
            'userRole'   => $role['name'],
            'isLoggedIn' => true
        ]);


        

        return redirect()->to(base_url('/home'));
    }
}                                         