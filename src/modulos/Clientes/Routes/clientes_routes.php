<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('clientes', '\Modulos\Clientes\Controllers\ClientesController::index');
