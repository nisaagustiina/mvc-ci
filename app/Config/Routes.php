<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Matakuliah::index');

$routes->get('/matakuliah', 'Matakuliah::index');
$routes->get('/matakuliah/add', 'Matakuliah::create');
$routes->post('/matakuliah/save', 'Matakuliah::store');
$routes->get('/matakuliah/edit/(:num)', 'Matakuliah::edit/$1');
$routes->put('/matakuliah/update/(:num)', 'Matakuliah::update/$1');
$routes->delete('/matakuliah/delete/(:num)', 'Matakuliah::delete/$1');
