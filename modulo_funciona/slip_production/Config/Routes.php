<?php

$routes->group("slip_production", ["namespace" => "modulos\slip_production\Controllers"], function ($routes) {
    
    $routes->get('cargado_de_slurry_index', 'SlipProductionController::index');
    $routes->get('new_cargado_slurry_form', 'SlipProductionController::newCargadoSlurryForm');
    
    $routes->post('new_cargado_slurry_save', 'SlipProductionController::newCargadoSlurrySave');

});

?>
