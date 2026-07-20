<?php

namespace App\Controllers;

use App\Models\UserModel;

class AdminHomeController extends BaseController
{
    public function index()
    {
        $session = \Config\Services::session();
        
        $userNom = $session->get('userNom');

        return view('admin/home', [
            'userNom' => $userNom
        ]);
    }


  
}                                         