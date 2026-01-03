<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Halaman utama
$routes->get('/', 'Home::index');

// Auth Routes
$routes->group('', ['namespace' => 'App\Controllers'], function($routes) {
    // Register
    $routes->get('register', 'AuthController::register');
    $routes->post('register', 'AuthController::registerProcess');
    
    // Login
    $routes->get('login', 'AuthController::login');
    $routes->post('login', 'AuthController::loginProcess');
    
    // Logout
    $routes->get('logout', 'AuthController::logout');
});

// Protected Routes (harus login)
$routes->get('dashboard', 'DashboardController::index');