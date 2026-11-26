<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();

// CI4 route utama dan alias URL lama agar tautan/form JavaScript tetap kompatibel.
$routes->get('/', 'Home::index');
$routes->get('index.php', 'Home::index');
$routes->match(['get', 'post'], 'login.php', 'Auth::login');
$routes->match(['get', 'post'], 'login', 'Auth::login');
$routes->match(['get', 'post'], 'register.php', 'Auth::register');
$routes->match(['get', 'post'], 'register', 'Auth::register');
$routes->get('logout.php', 'Auth::logout');
$routes->get('logout', 'Auth::logout');
$routes->match(['get', 'post'], 'checkin_mood.php', 'Home::checkin');
$routes->match(['get', 'post'], 'api/handler.php', 'Api::handle');
$routes->post('api/dashboard_ajax.php', 'DashboardAjax::handle');
$routes->match(['get', 'post'], 'api/reset_password_email.php', 'Auth::resetEmail');