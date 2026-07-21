<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->group('operator', function ($routes) {

    $routes->get('operateurs', 'OperateurController::index');
    $routes->post('operateurs/update-commission/(:num)', 'OperateurController::updateCommission/$1');
});

$routes->group('operator/prefixes', function ($routes) {
    $routes->get('/', 'PrefixeController::index');
    $routes->post('store', 'PrefixeController::store');
    $routes->get('toggle/(:num)', 'PrefixeController::toggle/$1');
    $routes->get('delete/(:num)', 'PrefixeController::delete/$1');
});


$routes->group('operator/baremes', function ($routes) {
    $routes->get('/', 'BaremeController::index');
    $routes->post('store', 'BaremeController::store');
    $routes->get('delete/(:num)', 'BaremeController::delete/$1');
});

$routes->group('operator/types', function ($routes) {
    $routes->get('/', 'TypeOperationController::index');
    $routes->post('store', 'TypeOperationController::store');
    $routes->get('delete/(:num)', 'TypeOperationController::delete/$1');
});


$routes->get('operator/gains', 'GainController::index');
$routes->get('operator/situation-operateurs', 'GainController::situationOperateurs');

$routes->get('operator/clients-situation', 'SituationClientController::index');

$routes->get('client/login', 'AuthController::index');
$routes->post('client/login/process', 'AuthController::login');
$routes->get('client/logout', 'AuthController::logout');





$routes->group('client', ['filter' => 'auth'], function ($routes) {

    $routes->get('dashboard', 'ClientDashboardController::index');

    $routes->get('epargne', 'Client\PourcentageController::index');
    $routes->post('epargne/store', 'Client\PourcentageController::store');


    $routes->get('depot', 'Client\DepotController::index');
    $routes->post('depot/store', 'Client\DepotController::store');



    $routes->get('retrait', 'Client\RetraitController::index');
    $routes->post('retrait/store', 'Client\RetraitController::store');



    $routes->get('transfert', 'Client\TransfertController::index');
    $routes->post('transfert/store', 'Client\TransfertController::store');


    $routes->get('historique', 'Client\HistoriqueController::index');


    $routes->get('transfert-multiple', 'Client\TransfertController::multiple');
    $routes->post('transfert-multiple/store', 'Client\TransfertController::storeMultiple');
});

$routes->get('/', 'AccueilController::index');



$routes->get('api/prefixes-internes', 'Client\TransfertController::getPrefixesInternes');


