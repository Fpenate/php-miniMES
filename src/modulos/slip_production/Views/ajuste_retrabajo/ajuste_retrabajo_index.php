<?php
$this->extend('plantilla/plantilla');
$this->section('content');
helper("funciones");
helper("campos");
helper("url");

inicioDiv("class='col-auto'");
        boton("nuevo_ajuste_retrabajo", "Nuevo Ajuste de Retrabajo", "title='Nuevo Ajuste de Retrabajo' onclick='newAjusteRetrabajo()' class='btn btn-primary'");
    finDiv();
saltosDeLinea();

$count = count($ajustes_retrabajo);

if ($count > 0) {

    for ($i = 0; $i < $count; $i++) {
        $lotes[]         = $ajustes_retrabajo[$i]['lotes'];
        $body[]          = $ajustes_retrabajo[$i]['body'];
        $num_lotes[]     = $ajustes_retrabajo[$i]['num_lotes'];
        $loi_inicial[]   = $ajustes_retrabajo[$i]['loi_inicial'];
        $lote_bcpm[]     = $ajustes_retrabajo[$i]['lote_bcpm'];
        $cantidad_bcpm[] = $ajustes_retrabajo[$i]['cantidad_bcpm'];
        $peso_final[]    = $ajustes_retrabajo[$i]['peso_final'];
        $fecha[]         = $ajustes_retrabajo[$i]['fecha'];
        $usuario[]       = $ajustes_retrabajo[$i]['usuario'];
        $badge[]         = $ajustes_retrabajo[$i]['badge'];
    }

    inicioTablaConFiltro("tbl_ajuste_retrabajo", 18, "false");
    inicioEncabezadoTabla();
    columnaEncabezado("Lotes RETRABAJO");
    columnaEncabezado("BODY");
    columnaEncabezado("Nº Lotes");
    columnaEncabezado("LOI Inicial");
    columnaEncabezado("Lote BCPM");
    columnaEncabezado("Cantidad BCPM");
    columnaEncabezado("Peso Final");
    columnaEncabezado("Fecha");
    columnaEncabezado("Usuario");
    columnaEncabezado("Badge");
    finEncabezadoTabla();

    inicioCuerpoTabla();
    for ($i = 0; $i < $count; $i++) {
        inicioFila("class = 'table-row'");
        columna(esc((string) ($lotes[$i] ?? '')), "style = 'width: 260px;'");
        columna($body[$i], "style = 'width: 60px;'");
        columna($num_lotes[$i], "style = 'width: 80px;'");
        columna(number_format((float) $loi_inicial[$i], 2), "style = 'width: 90px;'");
        columna(esc((string) $lote_bcpm[$i]), "style = 'width: 140px;'");
        columna(number_format((float) $cantidad_bcpm[$i], 2), "style = 'width: 110px;'");
        columna(number_format((float) $peso_final[$i], 2), "style = 'width: 90px;'");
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

function newAjusteRetrabajo(){
        mostrarFrame("<?php echo base_url('slip_production/new_ajuste_retrabajo_form'); ?>",800,640,true);
    }

// Esta funcion es llamada desde el iframe(modal) al terminar el guardado
function cerrarModalYRecargar() {
        window.location.reload();
    }

</script>
<?php

$this->endSection();
