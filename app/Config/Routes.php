<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// -------------------------------------------------------------------------
// Web routes (session auth)
// -------------------------------------------------------------------------
$routes->get('/', 'Web\WebAuthController::loginForm');
$routes->get('/login', 'Web\WebAuthController::loginForm');
$routes->post('/login', 'Web\WebAuthController::login');
$routes->get('/logout', 'Web\WebAuthController::logout');

$routes->group('', ['filter' => 'webauth'], static function ($routes) {
    $routes->get('/dashboard', 'Web\DashboardController::index');

    // Vehicles
    $routes->get('/vehicles', 'Web\WebVehicleController::index');
    $routes->get('/vehicles/create', 'Web\WebVehicleController::create', ['filter' => 'webauth']);
    $routes->post('/vehicles/store', 'Web\WebVehicleController::store');
    $routes->get('/vehicles/(:num)', 'Web\WebVehicleController::show/$1');
    $routes->get('/vehicles/(:num)/edit', 'Web\WebVehicleController::edit/$1');
    $routes->post('/vehicles/(:num)/update', 'Web\WebVehicleController::update/$1');
    $routes->post('/vehicles/(:num)/delete', 'Web\WebVehicleController::delete/$1');

    // Rentals
    $routes->get('/rentals', 'Web\WebRentalController::index');
    $routes->get('/rentals/create', 'Web\WebRentalController::create');
    $routes->post('/rentals/store', 'Web\WebRentalController::store');
    $routes->post('/rentals/(:num)/return', 'Web\WebRentalController::returnVehicle/$1');
    $routes->post('/rentals/(:num)/cancel', 'Web\WebRentalController::cancel/$1');
});

// -------------------------------------------------------------------------
// API v1 routes (JWT auth)
// -------------------------------------------------------------------------
$routes->group('api/v1', static function ($routes) {
    // Auth (public)
    $routes->post('auth/register', 'Api\AuthController::register');
    $routes->post('auth/login', 'Api\AuthController::login');

    // Protected routes
    $routes->group('', ['filter' => 'auth'], static function ($routes) {
        $routes->get('auth/me', 'Api\AuthController::me');

        // Users (admin only)
        $routes->group('users', ['filter' => 'admin'], static function ($routes) {
            $routes->get('/', 'Api\UserController::index');
            $routes->get('(:num)', 'Api\UserController::show/$1');
            $routes->post('/', 'Api\UserController::create');
            $routes->put('(:num)', 'Api\UserController::update/$1');
            $routes->patch('(:num)', 'Api\UserController::update/$1');
            $routes->delete('(:num)', 'Api\UserController::delete/$1');
        });

        // Vehicles (list: all roles | create/update/delete: admin)
        $routes->get('vehicles', 'Api\VehicleController::index');
        $routes->get('vehicles/(:num)', 'Api\VehicleController::show/$1');
        $routes->post('vehicles', 'Api\VehicleController::create', ['filter' => 'admin']);
        $routes->put('vehicles/(:num)', 'Api\VehicleController::update/$1', ['filter' => 'admin']);
        $routes->patch('vehicles/(:num)', 'Api\VehicleController::update/$1', ['filter' => 'admin']);
        $routes->delete('vehicles/(:num)', 'Api\VehicleController::delete/$1', ['filter' => 'admin']);

        // Rentals
        $routes->get('rentals', 'Api\RentalController::index');
        $routes->get('rentals/(:num)', 'Api\RentalController::show/$1');
        $routes->post('rentals', 'Api\RentalController::create');
        $routes->post('rentals/(:num)/return', 'Api\RentalController::returnVehicle/$1');
        $routes->post('rentals/(:num)/cancel', 'Api\RentalController::cancel/$1');
    });
});
