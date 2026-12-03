<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --- 1. RUTE PUBLIK ---
$routes->get('/', 'Katalog::index');
$routes->get('katalog', 'Katalog::index');
$routes->get('katalog/(:segment)', 'Katalog::detail/$1');

// Redirect legacy file statis jika ada yang memanggil
$routes->get('index.html', static fn() => redirect()->to(base_url('/')));
$routes->get('katalog.html', static fn() => redirect()->to(base_url('katalog')));
$routes->get('login.html', static fn() => redirect()->to(base_url('login')));

// --- 2. RUTE AUTENTIKASI ---
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('logout', 'Auth::logout');

// --- 3. RUTE ADMIN & STAFF GUDANG (Wajib Login via Filter 'auth') ---
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    // Dashboard
    $routes->get('dashboard', 'Dashboard::index');
    $routes->get('dashboard.html', static fn() => redirect()->to(base_url('dashboard')));

    // Master Produk
    $routes->get('produk', 'Produk::index');
    $routes->get('produk-list.html', static fn() => redirect()->to(base_url('produk')));
    $routes->get('produk/tambah', 'Produk::tambah');
    $routes->get('produk-form.html', static fn() => redirect()->to(base_url('produk/tambah')));
    $routes->post('produk/simpan', 'Produk::simpan');
    $routes->get('produk/(:num)/edit', 'Produk::edit/$1');
    $routes->post('produk/(:num)/update', 'Produk::update/$1');
    // Hapus produk dilindungi filter auth:admin di level routing & controller
    $routes->post('produk/(:num)/delete', 'Produk::delete/$1', ['filter' => 'auth:admin']);

    // Stok Gulungan
    $routes->get('roll', 'Roll::index');
    $routes->get('roll-list.html', static fn() => redirect()->to(base_url('roll')));
    $routes->post('roll/simpan', 'Roll::simpan');
    $routes->post('roll/(:num)/update', 'Roll::update/$1');
    $routes->post('roll/(:num)/delete', 'Roll::delete/$1');

    // Transaksi
    $routes->get('transaksi', 'Transaksi::index');
    $routes->get('transaksi-form.html', static fn() => redirect()->to(base_url('transaksi')));
    $routes->post('transaksi/simpan', 'Transaksi::simpan');
});
