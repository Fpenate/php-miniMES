<?php
$this->extend('plantilla/plantilla');
$this->section('content');
helper("funciones");
helper("campos");
helper("url");

inicioDiv("class='col-auto'");
        boton("nuevo_binder", "Nuevo Lote de BINDER", "title='Nuevo Lote de BINDER' onclick='newBinder()' class='btn btn-primary'");
    finDiv();
saltosDeLinea();

$count = count($binders);

if ($count > 0) {

    for ($i = 0; $i < $count; $i++) {
        $lote_binder[]       = $binders[$i]['lote_binder'];
        $tipo_binder[]       = $binders[$i]['tipo_binder'];
        $lote_polvo_binder[] = $binders[$i]['lote_polvo_binder'];
        $lote_bcpm[]         = $binders[$i]['lote_bcpm'];
        $lod[]               = $binders[$i]['lod'];
        $visc_10[]           = $binders[$i]['visc_10'];
        $visc_100[]          = $binders[$i]['visc_100'];
        $fecha[]             = $binders[$i]['fecha'];
        $usuario[]           = $binders[$i]['usuario'];
        $badge[]             = $binders[$i]['badge'];
    }

    inicioTablaConFiltro("tbl_lotes_binder", 18, "false");
    inicioEncabezadoTabla();
    columnaEncabezado("Lote BINDER");
    columnaEncabezado("Tipo BINDER");
    columnaEncabezado("Lote Polvo BINDER");
    columnaEncabezado("Lote BCPM");
    columnaEncabezado("LOD");
    columnaEncabezado("Visc @10/seg");
    columnaEncabezado("Visc @100/seg");
    columnaEncabezado("Fecha");
    columnaEncabezado("Usuario");
    columnaEncabezado("Badge");
    finEncabezadoTabla();

    inicioCuerpoTabla();
    for ($i = 0; $i < $count; $i++) {
        inicioFila("class = 'table-row'");
        columna($lote_binder[$i], "style = 'width: 140px;'");
        columna($tipo_binder[$i], "style = 'width: 90px;'");
        columna($lote_polvo_binder[$i], "style = 'width: 140px;'");
        columna($lote_bcpm[$i], "style = 'width: 120px;'");
        columna(number_format((float) $lod[$i], 2), "style = 'width: 70px;'");
        columna(number_format((float) $visc_10[$i], 2), "style = 'width: 90px;'");
        columna(number_format((float) $visc_100[$i], 2), "style = 'width: 100px;'");
        columna(!empty($fecha[$i]) ? esc(date('d/m/Y', strtotime($fecha[$i]))) : '', "style = 'width: 100px;'");
        columna($usuario[$i], "style = 'width: 80px;'");
        columna($badge[$i], "style = 'width: 80px;'");
        finFila();
    }
    finCuerpoTabla();
    finTablaConFiltro();
} else {
    saltosDeLinea();
    mensajeAlerta("NO HAY REGISTROS QUE MOSTRAR!!");
}

?>
<script type="text/javascript">

function newBinder(){
        mostrarFrame("<?php echo base_url('slip_production/new_binder_form'); ?>",650,520,true);
    }

// Esta funcion es llamada desde el iframe(modal) al terminar el guardado
function cerrarModalYRecargar() {
        window.location.reload();
    }

</script>
<?php

$this->endSection();
