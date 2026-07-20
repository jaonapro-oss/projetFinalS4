<?php

namespace App\Controllers;

use App\Models\UserModel;

class PublicController extends BaseController
{
    public function index()
    {
        return view('public/home');
    }


   
}                                         