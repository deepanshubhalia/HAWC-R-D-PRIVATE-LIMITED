<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Health check
$routes->get('/', 'Home::index');

// Auth routes
$routes->post('api/auth/register', 'Auth::register');
$routes->post('api/auth/login', 'Auth::login');
$routes->get('api/auth/profile', 'Auth::profile');

// Teacher routes
$routes->post('api/teachers', 'Teacher::create');
$routes->get('api/teachers', 'Teacher::index');
$routes->get('api/teachers/(:num)', 'Teacher::show/$1');
$routes->put('api/teachers/(:num)', 'Teacher::update/$1');
$routes->delete('api/teachers/(:num)', 'Teacher::delete/$1');
