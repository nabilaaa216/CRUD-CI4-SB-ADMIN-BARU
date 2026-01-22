<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// home
$routes->get('/', 'Home::index');

// =====================
// BARANG
// =====================
$routes->get('/barang', 'Barang::index');
$routes->get('/barang/create', 'Barang::create');
$routes->post('/barang/store', 'Barang::store');
$routes->get('/barang/edit/(:num)', 'Barang::edit/$1');
$routes->post('/barang/update/(:num)', 'Barang::update/$1');
$routes->get('/barang/delete/(:num)', 'Barang::delete/$1');

// =====================
// PELANGGAN
// =====================
$routes->get('/pelanggan', 'Pelanggan::index');
$routes->get('/pelanggan/create', 'Pelanggan::create');
$routes->post('/pelanggan/store', 'Pelanggan::store');
$routes->get('/pelanggan/edit/(:num)', 'Pelanggan::edit/$1');
$routes->post('/pelanggan/update/(:num)', 'Pelanggan::update/$1');
$routes->get('/pelanggan/delete/(:num)', 'Pelanggan::delete/$1');

// =====================
// TRANSAKSI
// =====================
$routes->get('/transaksi', 'Transaksi::index');
$routes->get('/transaksi/create', 'Transaksi::create');
$routes->post('/transaksi/store', 'Transaksi::store');
$routes->get('/transaksi/show/(:num)', 'Transaksi::show/$1');
$routes->get('/transaksi/delete/(:num)', 'Transaksi::delete/$1');

// =====================
// DETAIL TRANSAKSI
// =====================
$routes->get('/detail-transaksi/(:num)', 'DetailTransaksi::index/$1');
$routes->post('/detail-transaksi/store', 'DetailTransaksi::store');
$routes->get('/detail-transaksi/delete/(:num)', 'DetailTransaksi::delete/$1');
