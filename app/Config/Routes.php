<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->setAutoRoute(true);
$routes->get('/', 'Home::index');

$routes->group('api', function($routes) {
    $routes->post('login', 'AuthController::login');
    $routes->get('employees', 'EmployeeController::index');
    $routes->get('employees/(:num)', 'EmployeeController::show/$1');
    $routes->post('employees', 'EmployeeController::create');
    $routes->resource('clients', ['controller' => 'ClientController']);
    $routes->resource('contracts', ['controller' => 'ContractController']);
    $routes->resource('payments', ['controller' => 'PaymentController']);
});
