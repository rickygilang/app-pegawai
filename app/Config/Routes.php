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
    $routes->view('pegawai', 'employee/list/main_page_pegawai');
    $routes->view('pegawai/form', 'employee/action/create/main_page');
    $routes->view('pegawai/chart', 'employee/chart/main_page_chart');
});

// API umum
$routes->post('api/login', 'Auth\Action\AuthAction::login');

// API yang wajib Bearer Token
$routes->group('api', ['filter' => 'token'], function ($routes) {
    $routes->post('logout', 'Auth\Action\AuthAction::logout');
    $routes->get('dashboard', 'Dashboard\Report\DashboardReport::summary');
    $routes->get('pegawai', 'Employee\Report\EmployeeReport::lists');
    $routes->get('pegawai/summary', 'Employee\Report\EmployeeReport::summary');
    $routes->get('pegawai/dropdown', 'Employee\Data\EmployeeData::getDropdown');
    $routes->get('pegawai/(:num)', 'Employee\Data\EmployeeData::getById/$1'); // :num number only, $1 first param
    $routes->post('pegawai', 'Employee\Action\EmployeeAction::create');
    $routes->put('pegawai/(:num)', 'Employee\Action\EmployeeAction::update/$1');
    $routes->delete('pegawai/(:num)', 'Employee\Action\EmployeeAction::delete/$1');
});

// khusus Manager
$routes->view('struktur-organisasi', 'organization/main_page', ['filter' => ['session', 'manager']]);
$routes->get('api/organisasi', 'Organization\Data\OrganizationData::getTree', ['filter' => ['token', 'manager']]);
