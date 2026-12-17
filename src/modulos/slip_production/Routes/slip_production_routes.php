<?php

use CodeIgniter\Router\RouteCollection;

/**
 * Rutas para el módulo Slip Production.
 * (Copia de Config/Routes.php; esta es la que carga el auto-discovery.)
 *
 * @var RouteCollection $routes
 */
$routes->group("slip_production", ["namespace" => "modulos\\slip_production\\Controllers"], function ($routes) {

    // Landing: la plantilla de producción provee el menú; aquí redirige a Cargado.
    $routes->get('/', 'LotesCargadoSlurryController::CargadoSlurryIndex');

    // Cargado de Slurry
    $routes->get('cargado_de_slurry_index', 'LotesCargadoSlurryController::CargadoSlurryIndex');
    $routes->get('new_cargado_slurry_form', 'LotesCargadoSlurryController::newCargadoSlurryForm');
    $routes->post('new_cargado_slurry_save', 'LotesCargadoSlurryController::newCargadoSlurrySave');

    // Molienda Slurry NETZSCH
    $routes->get('molienda_de_slurry_netzsch_index', 'MoliendaSlurryController::MoliendaSlurryNetzschIndex');
    $routes->get('new_molienda_netzsch_slurry_form', 'MoliendaSlurryController::newMoliendaSlurryNetzschForm');
    $routes->post('new_molienda_netzsch_slurry_save', 'MoliendaSlurryController::newMoliendaSlurryNetzschSave');

    // Molienda Slurry SWECO
    $routes->get('molienda_de_slurry_sweco_index', 'MoliendaSlurryController::MoliendaSlurrySwecoIndex');
    $routes->get('new_molienda_sweco_slurry_form', 'MoliendaSlurryController::newMoliendaSlurrySwecoForm');
    $routes->post('new_molienda_sweco_slurry_save', 'MoliendaSlurryController::newMoliendaSlurrySwecoSave');

    $routes->get('get_lotes_slurry_by_body/(:num)', 'MoliendaSlurryController::getLotesSlurryByBody/$1');

    // Resultados PSA
    $routes->get('resultados_psa_index', 'ResultadosPsaController::ResultadosPsaIndex');
    $routes->get('new_resultados_psa_form', 'ResultadosPsaController::newResultadosPsaForm');
    $routes->post('new_resultado_psa_save', 'ResultadosPsaController::newResultadosPsaSave');

    $routes->get('get_lotes_slurry_by_body_estado_procesado/(:num)/(:segment)', 'MoliendaSlurryController::getLotesSlurryByBodyEstadoProcesado/$1/$2');

    // Lotes Zephrym
    $routes->get('lotes_zephrym_index', 'LotesZephrymController::LotesZephrymIndex');
    $routes->get('new_lote_zephrym_form', 'LotesZephrymController::newLoteZephrymForm');
    $routes->post('new_lote_zephrym_save', 'LotesZephrymController::newLoteZephrymSave');

    // Filtrado a Olla
    $routes->get('lotes_slip_filtrado_olla_index', 'LotesSlipFiltradoOllaController::LotesSlipFiltradoOllaIndex');
    $routes->get('new_lote_slip_filtrado_olla_form', 'LotesSlipFiltradoOllaController::newLotesSlipFiltradoOllaForm');
    $routes->post('new_lote_slip_filtrado_olla_save', 'LotesSlipFiltradoOllaController::newLotesSlipFiltradoOllaSave');

    // Ajuste de Slurry
    $routes->get('ajuste_slurry_index', 'AjusteSlurryController::AjusteSlurryIndex');
    $routes->get('new_ajuste_slurry_form', 'AjusteSlurryController::newAjusteSlurryForm');
    $routes->get('get_lotes_slip_filtrado_by_body/(:num)', 'AjusteSlurryController::getLotesSlipFiltradoByBody/$1');
    $routes->post('new_ajuste_slurry_save', 'AjusteSlurryController::newAjusteSlurrySave');

    // Lotes Combinados (Barril / Bulk Tank)
    $routes->get('combinados_index', 'CombinadosController::CombinadosIndex');
    $routes->get('new_combinado_form', 'CombinadosController::newCombinadoForm');
    $routes->get('get_lotes_slip_ajustado_by_body/(:num)', 'CombinadosController::getLotesSlipAjustadoByBody/$1');
    $routes->post('new_combinado_save', 'CombinadosController::newCombinadoSave');

    // Creación de BINDER
    $routes->get('binder_index', 'BinderController::BinderIndex');
    $routes->get('new_binder_form', 'BinderController::newBinderForm');
    $routes->post('new_binder_save', 'BinderController::newBinderSave');

    // Calidad Final
    $routes->get('calidad_final_index', 'CalidadFinalController::CalidadFinalIndex');
    $routes->get('new_calidad_final_form', 'CalidadFinalController::newCalidadFinalForm');
    $routes->get('get_lotes_calidad_final_by_body/(:num)/(:segment)', 'CalidadFinalController::getLotesCalidadFinalByBody/$1/$2');
    $routes->post('new_calidad_final_save', 'CalidadFinalController::newCalidadFinalSave');

    // Retrabajo de Slip
    $routes->get('retrabajo_index', 'RetrabajoController::RetrabajoIndex');
    $routes->get('new_retrabajo_form', 'RetrabajoController::newRetrabajoForm');
    $routes->post('new_retrabajo_save', 'RetrabajoController::newRetrabajoSave');

    // Ajuste de Retrabajo
    $routes->get('ajuste_retrabajo_index', 'AjusteRetrabajoController::AjusteRetrabajoIndex');
    $routes->get('new_ajuste_retrabajo_form', 'AjusteRetrabajoController::newAjusteRetrabajoForm');
    $routes->get('get_retrabajos_activos_by_body/(:num)', 'AjusteRetrabajoController::getRetrabajosActivosByBody/$1');
    $routes->post('new_ajuste_retrabajo_save', 'AjusteRetrabajoController::newAjusteRetrabajoSave');
});
