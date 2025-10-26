<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Rutas PÚBLICAS (sin login requerido)
$routes->get('/', 'Home::index');
$routes->get('/home', 'Home::index');
$routes->get('home/index', 'Home::index');

// Autenticación - CORREGIR ESTAS RUTAS:
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin'); // ← AGREGAR esta línea
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::attemptRegister'); // ← AGREGAR esta línea

$routes->get('logout', 'LogoutController::index'); // ← CORREGIR a esto


$routes->group('', ['filter' => 'login'], function($routes) {
    // Dashboard y perfil
    $routes->get('dashboard', 'Home::dashboard');
    $routes->get('profile', 'ProfileController::index');
    $routes->get('profile/edit', 'ProfileController::edit');
    $routes->post('profile/update', 'ProfileController::update'); // ← AGREGAR esta línea
   
    // Tareas
    $routes->get('tasks', 'TaskController::index');
    $routes->get('tasks/new', 'TaskController::new');
    $routes->post('tasks/create', 'TaskController::create'); // ← AGREGAR esta línea
    $routes->get('tasks/(:num)', 'TaskController::show/$1');
    $routes->get('tasks/(:num)/edit', 'TaskController::edit/$1');
    $routes->post('tasks/(:num)/update', 'TaskController::update/$1'); // ← AGREGAR esta línea
    $routes->post('tasks/(:num)/delete', 'TaskController::delete/$1'); // ← AGREGAR esta línea

    // Usuarios 
    $routes->get('users', 'UserController::index');
});

// AGREGAR estas rutas al final:
$routes->get('goodbye', 'Home::goodbye'); 

// Mantén Articles temporalmente si los necesitas
$routes->get('articles', 'Articles::index');
$routes->get('articles/index', 'Articles::index');

// Manejo de errores 404
$routes->set404Override(function() {
    return view('errors/html/error_404');
});
	
