<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'AdminLoginController::index');
$routes->post('/login', 'AdminLoginController::login');
$routes->get('/logout', 'AdminLoginController::logout');
$routes->post('/save_password', 'AdminLoginController::save_password');

$routes->get('/dashboard', 'Dashboard::index');
$routes->get('/key_stats', 'Dashboard::key_generation_stats');
$routes->get('/loan_history', 'Dashboard::loan_history');
$routes->get('/create_loan', 'Dashboard::create_loan');
$routes->post('/get_loans_by_pan', 'Dashboard::get_loans_by_pan');
$routes->post('/submit_loan', 'Dashboard::submit_loan');
$routes->post('/toggle_mobile_status', 'Dashboard::toggle_mobile_status');



// admin curd
// $routes->get('/admin_list', 'Dashboard::admin_list');
// $routes->post('/add_user', 'AdminLoginController::add_user');
// $routes->post('/update', 'AdminLoginController::update');
// $routes->post('/toggle_status', 'AdminLoginController::toggle_status');
// $routes->get('/create_admin', 'AdminLoginController::create_admin');


// // Super curd
// $routes->get('/super_dashboard', 'SuperController::index');
// $routes->get('/super_list', 'SuperController::super_list');
// $routes->get('/create_super', 'SuperController::create_super');
// $routes->post('/add_super', 'SuperController::add_super');
// $routes->post('/toggle_super_status', 'SuperController::toggle_super_status');
// $routes->post('/update_super', 'SuperController::update_super');


// Keys curd
$routes->get('/keys_dashboard', 'KeysController::create_key_form');
$routes->get('/create_key', 'KeysController::create_key_form');
$routes->post('/assign_keys_to_user', 'KeysController::assign_keys_to_user');
$routes->get('/download_all_keys', 'KeysController::download_all_keys');



// finance curd
$routes->get('/finance_dashboard', 'FinanceController::index');


// rd curd
$routes->get('/rd_dashboard', 'RdController::index');
$routes->get('/rd_list', 'RdController::rd_list');
$routes->get('/create_rd', 'RdController::create_rd');
$routes->post('/add_rd', 'RdController::add_rd');
$routes->post('/toggle_rd_status', 'RdController::toggle_rd_status');
$routes->post('/update_rd', 'RdController::update_rd');


// retailer curd
$routes->get('/retailer_dashboard', 'RetailerController::index');
$routes->get('/retailer_list', 'RetailerController::retailer_list');
$routes->get('/create_retailer', 'RetailerController::create_retailer');
$routes->post('/add_retailer', 'RetailerController::add_retailer');
$routes->post('/toggle_retailer_status', 'RetailerController::toggle_retailer_status');
$routes->post('/update_retailer', 'RetailerController::update_retailer');


