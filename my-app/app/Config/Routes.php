<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('hello', 'student::index');
$routes->get('/feedback', 'Feedback::index');
$routes->post('/feedback/submit', 'Feedback::submit');