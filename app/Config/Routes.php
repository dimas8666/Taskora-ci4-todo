<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');

$routes->match(['get', 'post'], '/register', 'Auth::register');
$routes->match(['get', 'post'], '/login', 'Auth::login');
$routes->post('/logout', 'Auth::logout', ['filter' => 'auth']);

$routes->group('', ['filter' => 'auth'], static function ($routes): void {
    $routes->get('/dashboard', 'Todo::dashboard');
    $routes->post('/todo/add', 'Todo::add');
    $routes->post('/todo/update/(:num)', 'Todo::update/$1');
    $routes->post('/todo/toggle/(:num)', 'Todo::toggle/$1');
    $routes->post('/todo/delete/(:num)', 'Todo::delete/$1');
    $routes->post('/note/add', 'Todo::addNote');
    $routes->post('/note/delete/(:num)', 'Todo::deleteNote/$1');
    $routes->post('/settings/update', 'UserSettings::update');
});
