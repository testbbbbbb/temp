<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'AdminLoginController::index');
$routes->post('/login', 'AdminLoginController::login');
$routes->get('/logout', 'AdminLoginController::logout');

$routes->get('dashboard', 'Dashboard::index');
$routes->get('/key_stats', 'Dashboard::key_generation_stats');


// admin curd
$routes->get('/admin_list', 'Dashboard::admin_list');
$routes->post('/add_user', 'AdminLoginController::add_user');
$routes->post('/update', 'AdminLoginController::update');
$routes->post('/toggle_status', 'AdminLoginController::toggle_status');
$routes->get('/create_admin', 'AdminLoginController::create_admin');


// Super curd
$routes->get('/super_dashboard', 'SuperController::index');
$routes->get('/super_list', 'SuperController::super_list');
$routes->get('/create_super', 'SuperController::create_super');
$routes->post('/add_super', 'SuperController::add_super');
$routes->post('/toggle_super_status', 'SuperController::toggle_super_status');
$routes->post('/update_super', 'SuperController::update_super');


// Keys curd
$routes->get('/keys_dashboard', 'KeysController::create_key_form');
$routes->get('/create_key', 'KeysController::create_key_form');
$routes->post('/generate_keys', 'KeysController::generate_keys');
$routes->get('/download_csv', 'KeysController::download_csv');
$routes->post('/assign_keys_to_user', 'KeysController::assign_keys_to_user');
$routes->get('/download_all_keys', 'KeysController::download_all_keys');



// finance curd
$routes->get('/finance_dashboard', 'FinanceController::index');


// rd curd
$routes->get('/rd_list', 'RdController::rd_list');


// retailer curd
$routes->get('/retailer_list', 'RetailerController::retailer_list');


