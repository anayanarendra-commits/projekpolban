<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'Home::index');

// Controller Siswa utama
$routes->get('siswa', 'Siswa::index');

$routes->get(
    'siswa/siswa-detail/(:segment)/(:segment)',
    'Siswa::siswa_detail/$1/$2'
);

// Controller Siswa dalam folder admin
$routes->get(
    'admin/siswa',
    '\App\Controllers\admin\Siswa::index'
);

// Controller Halaman 
$routes->get('halaman', 'Halaman::index');

// halaman create
$routes->match(['get', 'post'], 'halaman/halaman_create', 'Halaman::halaman_create');

//halaman read
$routes->get('halaman/halaman_read', 'Halaman::halaman_read');

//halaman update
$routes->match(
    ['get', 'post'],
    'halaman/halaman_update/(:num)',    //- (:num) menangkap angka dari URL
    'Halaman::halaman_update/$1'        //$1 meneruskan angka tersebut ke parameter $id di Controller.
);

//halaman delete
$routes->get('halaman/halaman_delete/(:num)', 'Halaman::halaman_delete/$1');
$routes->get('halaman/halaman_cek', 'Halaman::halaman_cek');

//validasi
$routes->match(
    ['get', 'post'],
    'halaman/halaman_form_validasi',
    'Halaman::halaman_form_validasi'
);

$routes->setAutoRoute(false);
