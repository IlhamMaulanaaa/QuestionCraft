<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->group('auth', function($routes){
    $routes->get('login', 'UserController::index');
    $routes->post('login', 'UserController::login');
    $routes->get('logout', 'UserController::logout');
    $routes->get('register', 'UserController::registerView');
    $routes->post('register', 'UserController::register');
});

$routes->get('/dashboard', function(){
  return view('Dashbord');
} );
