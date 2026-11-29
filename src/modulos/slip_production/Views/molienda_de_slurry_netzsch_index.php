<?php
$this->extend('plantilla/plantilla');
$this->section('content');
helper("funciones");
helper("campos");
helper("url");

$ruta_actual = uri_string();

$tab_netzsch = (strpos($ruta_actual, 'slip_production/molienda_de_slurry_netzsch_index') !== false);
$tab_sweco = (strpos($ruta_actual, 'slip_production/molienda_de_slurry_sweco_index') !== false);

saltosDeLinea();
inicioTabs();
tab("Molienda NETZSCH", base_url("slip_production/molienda_de_slurry_netzsch_index"), $tab_netzsch);
tab("Molienda SWECO", base_url("slip_production/molienda_de_slurry_sweco_index"), $tab_sweco);
finTabs();

inicioDiv("class='col-auto'");
        boton("nuevo_molienda_slurry", "Nueva Molienda de Slurry NETZSCH", "title='Nuevo Molienda de Slurry' onclick='newMoliendaSlurryNetzsch()' class='btn btn-primary'");
    finDiv();
saltosDeLinea();

//var_dump($molienda_slurry);
$count = count($molienda_slurry);

if ($count > 0) {
    
    for ($i = 0; $i < $count; $i++) {
        $lote_slurry[] = $molienda_slurry[$i]['lote_slurry'];
        $body[] = $molienda_slurry[$i]['body'];
        $tipo_molino[] = $molienda_slurry[$i]['tipo_molino'];
        $fecha_inicio[] = $molienda_slurry[$i]['fecha_inicio'];
        $psa_d50_inicial[] = $molienda_slurry[$i]['psa_d50_inicial'];
        $psa_d10_inicial[] = $molienda_slurry[$i]['psa_d10_inicial'];
        $psa_d90_inicial[] = $molienda_slurry[$i]['psa_d90_inicial'];
        $loi_inicial[] = $molienda_slurry[$i]['loi_inicial'];
        $rpm_bomba[] = $molienda_slurry[$i]['rpm_bomba'];
        $rpm_agitador[] = $molienda_slurry[$i]['rpm_agitador'];
        $temperatura[] = $molienda_slurry[$i]['temperatura'];
        $presion[] = $molienda_slurry[$i]['presion'];
        $potencia[] = $molienda_slurry[$i]['potencia'];
        $tiempo_llenado_jarra[] = $molienda_slurry[$i]['tiempo_llenado_jarra'];
        $flujo[] = $molienda_slurry[$i]['flujo'];
        $usuario[] = $molienda_slurry[$i]['usuario'];
        $badge[] = $molienda_slurry[$i]['badge'];
    }
    
    inicioTablaConFiltro("tbl_cargado_slurry",18,"false");
    inicioEncabezadoTabla();
    columnaEncabezado("Lote Slurry");
    columnaEncabezado("Body");
    columnaEncabezado("Tipo de Molido");
    columnaEncabezado("Fecha de Inicio");
    columnaEncabezado("PSA D50 Inicial");
    columnaEncabezado("PSA D10 Inicial");
    columnaEncabezado("PSA D90 Inicial");
    columnaEncabezado("LOI Inicial");
    columnaEncabezado("RPM de Bomba");
    columnaEncabezado("RPM de Agitador");
    columnaEncabezado("Temperatura °C");
    columnaEncabezado("Presion (bar)");
    columnaEncabezado("Potencia kw");
    columnaEncabezado("Tiempo llenado jarra 1L");
    columnaEncabezado("Flujo");
    columnaEncabezado("Usuario");
    columnaEncabezado("Badge");


    finEncabezadoTabla();
    
    inicioCuerpoTabla();
    for ($i = 0; $i < $count; $i++) {
        inicioFila("class = 'table-row'");
        columna($lote_slurry[$i],"style = 'width: 85px;'");
        columna($body[$i],"style = 'width: 85px;'");
        columna($tipo_molino[$i],"style = 'width: 85px;'");
        columna($fecha_inicio[$i],"style = 'width: 85px;'");
        columna($psa_d50_inicial[$i],"style = 'width: 85px;'");
        columna($psa_d10_inicial[$i],"style = 'width: 85px;'");
        columna($psa_d90_inicial[$i],"style = 'width: 85px;'");
        columna($loi_inicial[$i],"style = 'width: 85px;'");
        columna($rpm_bomba[$i],"style = 'width: 85px;'");
        columna($rpm_agitador[$i],"style = 'width: 85px;'");
        columna($temperatura[$i],"style = 'width: 85px;'");
        columna($presion[$i],"style = 'width: 85px;'");
        columna($potencia[$i],"style = 'width: 85px;'");
        columna($tiempo_llenado_jarra[$i],"style = 'width: 85px;'");
        columna($flujo[$i],"style = 'width: 85px;'");
        columna($usuario[$i],"style = 'width: 85px;'");
        columna($badge[$i],"style = 'width: 85px;'");
    }
    finCuerpoTabla();
    finTablaConFiltro();
} else {
    saltosDeLinea();
    mensajeAlerta("NO HAY REGISTROS QUE MOSTRAR!!");
}


?>
<script type="text/javascript">
    
    function newMoliendaSlurryNetzsch(){
            mostrarFrame("<?php echo base_url('slip_production/new_molienda_netzsch_slurry_form'); ?>",1100,600,true);
        }
    
    // Esta funcion es llamada desde el iframe(modal) al terminar el guardado
    function cerrarModalYRecargar() {
        window.location.reload();
    }
    
</script>
<?php

$this->endSection();


