<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/pages', 'pages::index');
$routes->get('/', 'neraca::index');

$routes->get('/neraca', 'Neraca::index');
$routes->get('/neraca/tambah', 'Neraca::tambah');
$routes->post('/neraca/simpan', 'Neraca::simpan');
$routes->get('/neraca/edit/(:num)', 'Neraca::edit/$1');
$routes->post('/neraca/update/(:num)', 'Neraca::update/$1');
$routes->delete('/neraca/(:num)', 'Neraca::delete/$1');
$routes->get('/neraca/(:num)', 'Neraca::detail/$1');



