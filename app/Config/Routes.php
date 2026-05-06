<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');

$routes->match(['get', 'post'], '/register', 'Auth::register');
$routes->match(['get', 'post'], '/login', 'Auth::login');

$routes->get('/logout', 'Auth::logout');

$routes->get('/dashboard', 'Todo::dashboard');
$routes->post('/todo/add', 'Todo::add');
$routes->get('/todo/complete/(:num)', 'Todo::complete/$1');
$routes->get('/todo/delete/(:num)', 'Todo::delete/$1');

$routes->post('/note/add', 'Todo::addNote');
$routes->get('/note/delete/(:num)', 'Todo::deleteNote/$1');

$routes->post('/settings/update', 'UserSettings::update');
