<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->post('/registrasi', 'RegistrasiController::registrasi');
$routes->post('/login', 'LoginController::login');

$routes->group('produk', function (RouteCollection $routes) {
    $routes->get('/', 'ProdukController::list/$1');
    $routes->get('(:segment)', 'ProdukController::detail/$1');
    $routes->post('/', 'ProdukController::create');
    $routes->put('(:segment)', 'ProdukController::ubah/$1');
    $routes->delete('(:segment)', 'ProdukController::delete/$1');
});
