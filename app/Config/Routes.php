<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'PortalController::index');
$routes->get('portal', 'PortalController::index');
$routes->get('portal/poster', 'PortalController::poster');
$routes->get('portal/cast/(:segment)', 'PortalController::cast/$1');
$routes->get('portal/artis/(:segment)/film', 'PortalController::artisFilm/$1');

// Autentikasi & Favorit Pengguna
$routes->post('auth/login', 'AuthController::login');
$routes->post('auth/register', 'AuthController::register');
$routes->post('auth/reset-password', 'AuthController::resetPassword');
$routes->match(['get', 'post'], 'auth/logout', 'AuthController::logout');

$routes->get('favorit', 'FavoritController::index');
$routes->post('favorit/toggle', 'FavoritController::toggle');
$routes->post('favorit/hapus/(:segment)', 'FavoritController::hapus/$1');

// Ulasan & Rating Pengguna
$routes->get('ulasan/(:segment)', 'UlasanController::index/$1');
$routes->post('ulasan/simpan', 'UlasanController::simpan');
$routes->delete('ulasan/hapus/(:segment)', 'UlasanController::hapus/$1');

// Admin Kelola Film
$routes->get('admin/film', 'AdminFilmController::index');
$routes->post('admin/film/simpan', 'AdminFilmController::simpan');
$routes->post('admin/film/update/(:segment)', 'AdminFilmController::update/$1');
$routes->delete('admin/film/hapus/(:segment)', 'AdminFilmController::hapus/$1');

// ============================================
// REST API FILM
// ============================================
$routes->group('api', ['namespace' => 'App\Controllers\Api'], static function ($routes) {
    // Daftar film
    $routes->get('film', 'Film::index');

    
    $routes->get('film/(:segment)/genre', 'Film::genre/$1');
    $routes->get('film/(:segment)/lengkap', 'Film::lengkap/$1');

    // Route umum di paling bawah
    $routes->get('film/(:segment)', 'Film::show/$1');
});