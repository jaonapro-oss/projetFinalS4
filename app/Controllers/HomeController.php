<?php

namespace App\Controllers;

use App\Models\UserModel;

class HomeController extends BaseController
{
    public function index()
    {
        $session = \Config\Services::session();
        
        $userNom = $session->get('userNom');

        return view('user/home', [
            'userNom' => $userNom
        ]);
    }


  
}                                         