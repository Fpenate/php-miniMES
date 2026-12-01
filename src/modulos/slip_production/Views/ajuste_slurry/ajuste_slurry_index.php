<?php
$this->extend('plantilla/plantilla');
$this->section('content');
helper("funciones");
helper("campos");
helper("url");

inicioDiv("class='col-auto'");
        boton("nuevo_ajuste_slurry", "Nuevo Ajuste de Slurry", "title='Nuevo Ajuste de Slurry' onclick='newAjusteSlurry()' class='btn btn-primary'");
    finDiv();
saltosDeLinea();

$count = count($ajustes);

if ($count > 0) {

    for ($i = 0; $i < $count; $i++) {
        $lote_slip[]        = $ajustes[$i]['lote_slip'];
        $body[]             = $ajustes[$i]['body'];
        $loi_ajuste[]       = $ajustes[$i]['loi_ajuste'];
        $peso_slurry[]      = $ajustes[$i]['peso_slurry'];
        $tipo_binder[]      = $ajustes[$i]['tipo_binder'];
        $num_binder_lotes[] = $ajustes[$i]['num_binder_lotes'];
        $lod_binder[]       = $ajustes[$i]['lod_binder'];
        $cantidad_binder[]  = $ajustes[$i]['cantidad_binder'];
        $cantidad_bcpm[]    = $ajustes[$i]['cantidad_bcpm'];
        $fecha_ajuste[]     = $ajustes[$i]['fecha_ajuste'];
        $usuario[]          = $ajustes[$i]['usuario'];
        $badge[]            = $ajustes[$i]['badge'];
    }

    inicioTablaConFiltro("tbl_ajustes_slurry", 18, "false");
    inicioEncabezadoTabla();
    columnaEncabezado("Lote SLIP");
    columnaEncabezado("BODY");
    columnaEncabezado("LOI Ajuste");
    columnaEncabezado("Peso SLURRY");
    columnaEncabezado("Tipo BINDER");
    columnaEncabezado("Lotes BINDER");
    columnaEncabezado("LOD BINDER");
    columnaEncabezado("Cant. BINDER");
    columnaEncabezado("Cant. BCPM");
    columnaEncabezado("Fecha");
    columnaEncabezado("Usuario");
    columnaEncabezado("Badge");
    finEncabezadoTabla();

    inicioCuerpoTabla();
    for ($i = 0; $i < $count; $i++) {
        inicioFila("class = 'table-row'");
        columna($lote_slip[$i], "style = 'width: 140px;'");
        columna($body[$i], "style = 'width: 60px;'");
        columna(number_format((float) $loi_ajuste[$i], 2), "style = 'width: 80px;'");
        columna(number_format((float) $peso_slurry[$i], 2), "style = 'width: 90px;'");
        columna($tipo_binder[$i], "style = 'width: 90px;'");
        columna($num_binder_lotes[$i], "style = 'width: 80px;'");
        columna(number_format((float) $lod_binder[$i], 2), "style = 'width: 80px;'");
        columna(number_format((float) $cantidad_binder[$i], 2), "style = 'width: 90px;'");
        columna(number_format((float) $cantidad_bcpm[$i], 2), "style = 'width: 90px;'");
        columna(!empty($fecha_ajuste[$i]) ? esc(date('d/m/Y', strtotime($fecha_ajuste[$i]))) : '', "style = 'width: 100px;'");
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

function newAjusteSlurry(){
        mostrarFrame("<?php echo base_url('slip_production/new_ajuste_slurry_form'); ?>",700,600,true);
    }

// Esta funcion es llamada desde el iframe(modal) al terminar el guardado
function cerrarModalYRecargar() {
        window.location.reload();
    }

</script>
<?php

$this->endSection();
