<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// halaman umum
$routes->addRedirect('/', 'dashboard');
$routes->get('login', function () {
    if (session('token')) {
        return redirect()->to('/dashboard');
    }

    return view('auth/login');
});

// halaman yang wajib login
$routes->group('', ['filter' => 'session'], function ($routes) {
    $routes->view('dashboard', 'dashboard/main_page');
});

// API umum
$routes->post('api/login', 'Auth\Action\AuthAction::login');

// API yang wajib Bearer Token
$routes->group('api', ['filter' => 'token'], function ($routes) {
    $routes->post('logout', 'Auth\Action\AuthAction::logout');
});
