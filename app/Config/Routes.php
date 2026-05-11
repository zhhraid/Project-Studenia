<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/login', 'Home::login');
$routes->post('/login', 'Home::dashboard');
$routes->get('/register', 'Home::register');
$routes->post('/register', 'Home::dashboard');
$routes->get('/dashboard', 'Home::dashboard');
$routes->post('/dashboard', 'Home::dashboard');

// Dashboard menu routes
$routes->get('/dashboard/tryout-utbk', 'Home::tryoutUtbk');
$routes->get('/dashboard/utbk-2025', 'Home::utbk2025');
$routes->get('/dashboard/skd-2025', 'Home::skd2025');
$routes->get('/dashboard/simak-ui-2025', 'Home::simakUi2025');
$routes->get('/dashboard/stan-2025', 'Home::stan2025');
$routes->get('/dashboard/uka-2-dtps', 'Home::uka2Dtps');
$routes->get('/dashboard/pembahasan-usm', 'Home::pembahasanUsm');
$routes->get('/dashboard/lha-2023', 'Home::lha2023');
$routes->get('/dashboard/challenge', 'Home::challenge');
