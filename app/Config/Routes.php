<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/login', 'AuthController::index');
$routes->get('/logout', 'AuthController::logout');
$routes->post('/login', 'AuthController::check');

$routes->get('/', 'PublicController::index');



$routes->group(
    '',
    ['filter' => 'auth'],
    function ($routes) {
        $routes->get('/home', 'HomeController::index');
    }
);


$routes->group(
    'admin',
    ['filter' => 'role:admin'],
    function ($routes) {
        $routes->get('home', 'AdminHomeController::index');
    }
);
