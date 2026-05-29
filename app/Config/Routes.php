<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
// $routes->get('/', 'Home::index');
$routes->get('tasks', 'Tasks::index');
$routes->get('tasks/create', 'Tasks::create');
$routes->post('tasks/store', 'Tasks::store');