<?php
$this->extend('plantilla/plantilla');
$this->section('content');
helper("funciones");
helper("campos");
helper("url");

inicioDiv("class='col-auto'");
        boton("nuevo_resultado_psa", "Nueva Prueba PSA", "title='Nueva Prueba PSA' onclick='newResultadoPsa()' class='btn btn-primary'");
    finDiv();
saltosDeLinea();

//var_dump($resultados_psa);
$count = count($resultados_psa);

if ($count > 0) {
    
    for ($i = 0; $i < $count; $i++) {
        $lote_slurry[]      = $resultados_psa[$i]['lote_slurry'];
        $fecha_pruebas[]    = $resultados_psa[$i]['fecha_pruebas'];
        $horas[]            = $resultados_psa[$i]['horas'];
        $minutos[]          = $resultados_psa[$i]['minutos'];
        $tiempo_molido[]    = $resultados_psa[$i]['tiempo_molido'];
        $psa_d50_final[]    = $resultados_psa[$i]['psa_d50_final'];
        $psa_d10_final[]    = $resultados_psa[$i]['psa_d10_final'];
        $psa_d90_final[]    = $resultados_psa[$i]['psa_d90_final'];
        $spam[]             = $resultados_psa[$i]['spam'];
        $usuario[]          = $resultados_psa[$i]['usuario'];
    }

    
    inicioTablaConFiltro("tbl_lotes_zephrym",18,"false");
    inicioEncabezadoTabla();
    columnaEncabezado("Lote de SLURRY");
    columnaEncabezado("Fecha de Prueba");
    columnaEncabezado("Horas");
    columnaEncabezado("Minutos");
    columnaEncabezado("Tiempo de Molido");
    columnaEncabezado("PSA D50 Final");
    columnaEncabezado("PSA D10 Final");
    columnaEncabezado("PSA D90 Final");
    columnaEncabezado("Spam");
    columnaEncabezado("Usuario");


    finEncabezadoTabla();
    
    inicioCuerpoTabla();
    for ($i = 0; $i < $count; $i++) {
        inicioFila("class = 'table-row'");
        columna($lote_slurry[$i],"style = 'width: 85px;'");
        columna($fecha_pruebas[$i],"style = 'width: 25px;'");
        columna($horas[$i],"style = 'width: 25px;'");
        columna($minutos[$i],"style = 'width: 25px;'");
        columna($tiempo_molido[$i],"style = 'width: 25px;'");
        columna($psa_d50_final[$i],"style = 'width: 25px;'");
        columna($psa_d10_final[$i],"style = 'width: 60px;'");
        columna($psa_d90_final[$i],"style = 'width: 60px;'");
        columna($spam[$i],"style = 'width: 35px;'");
        columna($usuario[$i],"style = 'width: 35px;'");
    }
    finCuerpoTabla();
    finTablaConFiltro();
} else {
    saltosDeLinea();
    mensajeAlerta("NO HAY REGISTROS QUE MOSTRAR!!");
}


?>
<script type="text/javascript">
    
function newResultadoPsa(){
        mostrarFrame("<?php echo base_url('slip_production/new_resultados_psa_form'); ?>",600,525,true);
    }
    
// Esta funcion es llamada desde el iframe(modal) al terminar el guardado
function cerrarModalYRecargar() {
        window.location.reload();
    }
    
</script>
<?php

$this->endSection();


