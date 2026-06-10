<?php

namespace Config;

$routes = Services::routes();

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Login');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();

// Login Route
$routes->get('/', 'Login::index');
$routes->post('/login/auth', 'Login::auth');
$routes->get('/login/logout', 'Login::logout');

// Dashboard Route
$routes->get('/dashboard', 'Dashboard::index');

// Master Data Barang
$routes->get('/barang', 'Barang::index');
$routes->post('/barang/simpan', 'Barang::simpan');
$routes->post('/barang/update/(:any)', 'Barang::update/$1');
$routes->get('/barang/delete/(:any)', 'Barang::delete/$1');

// Master Data Kategori
$routes->get('/kategori', 'Kategori::index');
$routes->post('/kategori/simpan', 'Kategori::simpan');
$routes->post('/kategori/update/(:num)', 'Kategori::update/$1');
$routes->get('/kategori/delete/(:num)', 'Kategori::delete/$1');

// Master Data Satuan
$routes->get('/satuan', 'Satuan::index');
$routes->post('/satuan/simpan', 'Satuan::simpan');
$routes->post('/satuan/update/(:num)', 'Satuan::update/$1');
$routes->get('/satuan/delete/(:num)', 'Satuan::delete/$1');

// Master Data Gudang
$routes->get('/gudang', 'Gudang::index');
$routes->post('/gudang/simpan', 'Gudang::simpan');
$routes->post('/gudang/update/(:num)', 'Gudang::update/$1');
$routes->get('/gudang/delete/(:num)', 'Gudang::delete/$1');

// Transaksi Barang Masuk
$routes->get('/barangmasuk', 'Barangmasuk::index');
$routes->post('/barangmasuk/simpan', 'Barangmasuk::simpan');
$routes->get('/barangmasuk/delete/(:num)', 'Barangmasuk::delete/$1');

// Transaksi Barang Keluar
$routes->get('/barangkeluar', 'Barangkeluar::index');
$routes->post('/barangkeluar/simpan', 'Barangkeluar::simpan');
$routes->get('/barangkeluar/delete/(:num)', 'Barangkeluar::delete/$1');

// Manajemen User
$routes->get('/user', 'User::index');
$routes->post('/user/simpan', 'User::simpan');
$routes->post('/user/update/(:num)', 'User::update/$1');
$routes->get('/user/delete/(:num)', 'User::delete/$1');