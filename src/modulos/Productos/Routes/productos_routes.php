<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('productos', '\Modulos\Productos\Controllers\ProductosController::index');