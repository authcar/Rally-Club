<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ── Public routes ────────────────────────────────────────────
$routes->get('/', 'Courts::index');

// Auth
$routes->get('login',           'Auth::login');
$routes->post('login',          'Auth::loginProcess');
$routes->get('register',        'Auth::register');
$routes->post('register',       'Auth::registerProcess');
$routes->get('logout',          'Auth::logout');

// Courts (public)
$routes->get('courts',          'Courts::index');
$routes->get('courts/(:num)',   'Courts::detail/$1');
$routes->get('courts/slots/(:num)', 'Courts::getSlots/$1');   // AJAX: get booked slots by date

// ── Customer routes (auth required) ─────────────────────────
$routes->group('', ['filter' => 'auth'], function ($routes) {
    // Booking
    $routes->post('booking/store',          'Booking::store');
    $routes->get('booking/success/(:num)',   'Booking::success/$1');
    $routes->get('booking/history',         'Booking::history');
    $routes->post('booking/upload/(:num)',   'Booking::uploadBukti/$1');
});

// ── Admin routes (admin role required) ──────────────────────
$routes->group('admin', ['filter' => 'admin'], function ($routes) {
    $routes->get('/',           'Admin\Dashboard::index');
    $routes->get('dashboard',   'Admin\Dashboard::index');

    // Courts management
    $routes->get('courts',              'Admin\Courts::index');
    $routes->get('courts/create',       'Admin\Courts::create');
    $routes->post('courts/store',       'Admin\Courts::store');
    $routes->get('courts/edit/(:num)',  'Admin\Courts::edit/$1');
    $routes->post('courts/update/(:num)', 'Admin\Courts::update/$1');
    $routes->post('courts/toggle/(:num)', 'Admin\Courts::toggleStatus/$1');
    $routes->post('courts/delete/(:num)', 'Admin\Courts::delete/$1');

    // Bookings management
    $routes->get('bookings',                    'Admin\Bookings::index');
    $routes->get('bookings/detail/(:num)',       'Admin\Bookings::detail/$1');
    $routes->post('bookings/approve/(:num)',     'Admin\Bookings::approve/$1');
    $routes->post('bookings/reject/(:num)',      'Admin\Bookings::reject/$1');

    // Tambahan management
    $routes->get('tambahan',                    'Admin\Tambahan::index');
    $routes->post('tambahan/store',             'Admin\Tambahan::store');
    $routes->post('tambahan/update/(:num)',      'Admin\Tambahan::update/$1');
    $routes->post('tambahan/delete/(:num)',      'Admin\Tambahan::delete/$1');
});
