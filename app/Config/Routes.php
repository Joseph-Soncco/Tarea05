<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Rutas para el sistema de búsqueda de superhéroes
$routes->get('/hero', 'HeroController::index');
$routes->get('/hero/search', 'HeroController::search');
$routes->get('/hero/get/(:num)', 'HeroController::getHero/$1');
$routes->get('/hero/powers/(:num)', 'HeroController::getPowers/$1');
