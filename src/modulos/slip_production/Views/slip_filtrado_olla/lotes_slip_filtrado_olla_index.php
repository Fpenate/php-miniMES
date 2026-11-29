<?php
$this->extend('plantilla/plantilla');
$this->section('content');
helper("funciones");
helper("campos");
helper("url");

inicioDiv("class='col-auto'");
        boton("nuevo_lote_slip_filtrado_olla", "Nuevo Filtrado Olla", "title='Nuevo Filtrado Olla' onclick='newFiltradoOlla()' class='btn btn-primary'");
    finDiv();
saltosDeLinea();

$count = count($lotes_filtrado_olla);

if ($count > 0) {

    for ($i = 0; $i < $count; $i++) {
        $lote_slip[]      = $lotes_filtrado_olla[$i]['lote_slip'];
        $body[]           = $lotes_filtrado_olla[$i]['body'];
        $es_combinado[]   = (int) $lotes_filtrado_olla[$i]['es_combinado'];
        $peso_total[]     = $lotes_filtrado_olla[$i]['peso_filtrado_total'];
        $estado[]         = $lotes_filtrado_olla[$i]['estado'];
        $fecha[]          = $lotes_filtrado_olla[$i]['fecha'];
        $usuario[]        = $lotes_filtrado_olla[$i]['usuario'];
        $badge[]          = $lotes_filtrado_olla[$i]['badge'];
        $num_slurrys[]    = $lotes_filtrado_olla[$i]['num_slurrys'];
    }

    inicioTablaConFiltro("tbl_lotes_slip_filtrado", 18, "false");
    inicioEncabezadoTabla();
    columnaEncabezado("Lote SLIP");
    columnaEncabezado("BODY");
    columnaEncabezado("Combinado");
    columnaEncabezado("Nº Slurrys");
    columnaEncabezado("Peso Total Kg");
    columnaEncabezado("Estado");
    columnaEncabezado("Fecha");
    columnaEncabezado("Usuario");
    columnaEncabezado("Badge");
    finEncabezadoTabla();

    inicioCuerpoTabla();
    for ($i = 0; $i < $count; $i++) {
        inicioFila("class = 'table-row'");
        columna($lote_slip[$i], "style = 'width: 150px;'");
        columna($body[$i], "style = 'width: 60px;'");
        columna($es_combinado[$i] ? 'Sí' : 'No', "style = 'width: 80px;'");
        columna($num_slurrys[$i], "style = 'width: 80px;'");
        columna(number_format((float)$peso_total[$i], 2), "style = 'width: 100px;'");
        columna("<span class='badge text-bg-success'>" . esc($estado[$i]) . "</span>", "style = 'width: 100px;'");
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

function newFiltradoOlla(){
        mostrarFrame("<?php echo base_url('slip_production/new_lote_slip_filtrado_olla_form'); ?>",600,525,true);
    }

// Esta funcion es llamada desde el iframe(modal) al terminar el guardado
function cerrarModalYRecargar() {
        window.location.reload();
}

</script>
<?php

$this->endSection();