<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ========================================
// HOME PAGE
// ========================================

$routes->get('/', 'PublicMenuController::index');


// ========================================
// KANTINKU RESTFUL API
// ========================================

$routes->group('api', [
    'namespace' => 'App\Controllers\Api'
], static function ($routes) {

    // GET: Menampilkan seluruh menu
    $routes->get(
        'menus',
        'MenuApiController::index'
    );

    // GET: Menampilkan detail menu
    $routes->get(
        'menus/(:num)',
        'MenuApiController::show/$1'
    );

    // POST: Menambahkan menu
    $routes->post(
        'menus',
        'MenuApiController::create'
    );

    // PUT: Memperbarui menu
    $routes->put(
        'menus/(:num)',
        'MenuApiController::update/$1'
    );

    // DELETE: Menghapus menu
    $routes->delete(
        'menus/(:num)',
        'MenuApiController::delete/$1'
    );

    // PATCH: Mengubah ketersediaan menu
    $routes->patch(
        'menus/(:num)/availability',
        'MenuApiController::availability/$1'
    );

});


// ========================================
// KANTINKU ADMIN
// ========================================

// Dashboard Admin
$routes->get(
    'admin',
    'DashboardController::index'
);

$routes->get(
    'admin/menus',
    'MenuPageController::index'
);

$routes->get(
    'admin/menus/create',
    'MenuPageController::create'
);

$routes->get(
    'admin/menus/edit/(:num)',
    'MenuPageController::edit/$1'
);

$routes->get(
    'menu', 'PublicMenuController::menu'
);