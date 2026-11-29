<?php

use CodeIgniter\Router\RouteCollection;

/**
 * Rutas para el módulo Importador.
 *
 * @var RouteCollection $routes
 */
$routes->get('importador', '\Modulos\Importador\Controllers\ImportadorController::index');
$routes->post('importador/procesar', '\Modulos\Importador\Controllers\ImportadorController::procesar');
$routes->get('importador/plantilla', '\Modulos\Importador\Controllers\ImportadorController::descargarPlantilla');
