<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('/tempat', 'Tempat::index');
$routes->match(['get', 'post'], '/tempat/tambah', 'Tempat::tambah');
$routes->match(['get', 'post'], '/tempat/edit/(:num)', 'Tempat::edit/$1');
$routes->get('/tempat/hapus/(:num)', 'Tempat::hapus/$1');