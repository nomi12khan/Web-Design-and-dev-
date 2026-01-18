<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('students', 'StudentController::index');
$routes->get('students/create', 'StudentController::create');
$routes->post('students/store', 'StudentController::store');
$routes->get('students/edit/(:num)', 'StudentController::edit/$1');
$routes->post('students/update/(:num)', 'StudentController::update/$1');
$routes->get('students/view/(:num)', 'StudentController::view/$1');
$routes->get('students/delete/(:num)', 'StudentController::delete/$1');

$routes->group('api', function($routes){
	$routes->resource('students', ['controller' => 'Api\\StudentApi']);
});

// Events routes
$routes->get('events', 'EventsController::index');
$routes->get('events/(:num)', 'EventsController::show/$1');
$routes->post('events/register/(:num)', 'EventsController::register/$1');
