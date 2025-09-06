<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/dashboard', 'Dashboard::index', ['filter' => 'auth:user,admin,agent']);
$routes->get('/home', 'Home::index', ['as' => 'home']);
$routes->post('/home/subscribe', 'Home::subscribe');
$routes->get('/develop', 'Home::develop');
$routes->get('/landing', 'DestinationController::landing');
$routes->get('/destination/landing', 'DestinationController::landing');
$routes->get('/destination/show/(:num)', 'DestinationController::show/$1');

$routes->get('/reviews/landing', 'ReviewController::indexLanding');
// Auth --------------------------------------------------------------------------------
$routes->get('/login', 'AuthController::login');
$routes->post('/login_process', 'AuthController::login_process');
$routes->get('/register', 'AuthController::register');
$routes->post('/save_register', 'AuthController::save_register');
$routes->get('/profile', 'AuthController::profile', ['filter' => 'auth:user,admin,agent']);
$routes->get('/logout', 'AuthController::logout');
$routes->get('/unauthorized', 'AuthController::unauthorized');

$routes->group('', ['filter' => 'auth:admin,agent'], function ($routes) {
    // DESTINATION ROUTES (tanpa group)
    $routes->get('destination', 'DestinationController::index');
    $routes->get('destination/create', 'DestinationController::create');
    $routes->post('destination/store', 'DestinationController::store');
    $routes->get('destination/edit/(:num)', 'DestinationController::edit/$1');
    $routes->post('destination/update/(:num)', 'DestinationController::update/$1');
    $routes->post('destination/delete/(:num)', 'DestinationController::delete/$1');
});

$routes->group('', ['filter' => 'auth:admin,user,agent'], function ($routes) {

    $routes->get('/reviews', 'ReviewController::indexAdmin');
    $routes->get('/reviews/create', 'ReviewController::create');
    $routes->post('/reviews/store', 'ReviewController::store');
    $routes->get('/reviews/edit/(:num)', 'ReviewController::edit/$1');
    $routes->post('/reviews/update/(:num)', 'ReviewController::update/$1');
    $routes->post('/reviews/delete/(:num)', 'ReviewController::delete/$1');
});

$routes->group('', ['filter' => 'auth:admin'], function ($routes) {
    // Category Routes
    $routes->get('/category', 'CategoryController::index');
    $routes->get('/category/create', 'CategoryController::create');
    $routes->post('/category/store', 'CategoryController::store');
    $routes->get('/category/edit/(:num)', 'CategoryController::edit/$1');
    $routes->put('/category/update/(:num)', 'CategoryController::update/$1');
    $routes->delete('/category/(:num)', 'CategoryController::delete/$1');

    $routes->get('/subscribe', 'SubscribeController::index');
    $routes->delete('/subscribe/delete/(:num)', 'SubscribeController::delete/$1');
    $routes->get('print-subscribe', 'PrintSubscribeController::index');
    $routes->get('print-subscribe/pdf', 'PrintSubscribeController::pdf');
    $routes->get('print-subscribe/excel', 'PrintSubscribeController::excel');

    $routes->get('/user', 'UserController::index');
    $routes->get('/user/create', 'UserController::create');
    $routes->post('/user/store', 'UserController::store');
    $routes->get('/user/edit/(:num)', 'UserController::edit/$1');
    $routes->post('/user/update/(:num)', 'UserController::update/$1');
    $routes->post('/user/delete/(:num)', 'UserController::delete/$1');
    $routes->get('/setting', 'SettingController::index');
    $routes->post('/setting/toggleRegister', 'SettingController::toggleRegister');
});
