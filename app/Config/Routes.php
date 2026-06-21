<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('dashboard', 'Dashboard::index');
$routes->get('riwayat-data', 'RiwayatData::index');
$routes->get('statistik', 'Statistik::index');
$routes->get('laporan', 'Laporan::index');
$routes->get('pengaturan', 'Pengaturan::index');
$routes->post('api/tds', 'ApiTds::create');
