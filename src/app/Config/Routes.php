<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->get('test-db', 'TestDBController::index');


// Auto-discovery de rutas de módulos (/modulos/*/Routes/*_routes.php)
$moduleRouteFiles = glob(ROOTPATH . 'modulos/*/Routes/*_routes.php') ?: [];
foreach ($moduleRouteFiles as $routeFile) {
    if (is_file($routeFile)) {
        require $routeFile;
    }
}


