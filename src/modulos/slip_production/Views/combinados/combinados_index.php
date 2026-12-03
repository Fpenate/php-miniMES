<?php
$this->extend('plantilla/plantilla');
$this->section('content');
helper("funciones");
helper("campos");
helper("url");

inicioDiv("class='col-auto'");
        boton("nuevo_combinado", "Nuevo Lote Combinado", "title='Nuevo Lote Combinado' onclick='newCombinado()' class='btn btn-primary'");
    finDiv();
saltosDeLinea();

$count = count($combinados);

if ($count > 0) {

    for ($i = 0; $i < $count; $i++) {
        $lote_combinado[] = $combinados[$i]['lote_combinado'];
        $body[]           = $combinados[$i]['body'];
        $destino[]        = $combinados[$i]['destino'];
        $almacenamiento[] = $combinados[$i]['almacenamiento'];
        $num_lotes[]      = $combinados[$i]['num_lotes'];
        $estado[]         = $combinados[$i]['estado'];
        $fecha_cierre[]   = $combinados[$i]['fecha_cierre'];
        $fecha_listo[]    = $combinados[$i]['fecha_listo'];
        $fecha[]          = $combinados[$i]['fecha'];
        $usuario[]        = $combinados[$i]['usuario'];
        $badge[]          = $combinados[$i]['badge'];
    }

    inicioTablaConFiltro("tbl_lotes_combinados", 18, "false");
    inicioEncabezadoTabla();
    columnaEncabezado("Lote COMBINADO");
    columnaEncabezado("BODY");
    columnaEncabezado("Destino");
    columnaEncabezado("Almacenamiento");
    columnaEncabezado("Nº Lotes SLIP");
    columnaEncabezado("Estado");
    columnaEncabezado("Fecha Cierre");
    columnaEncabezado("Fecha Listo");
    columnaEncabezado("Fecha");
    columnaEncabezado("Usuario");
    columnaEncabezado("Badge");
    finEncabezadoTabla();

    inicioCuerpoTabla();
    for ($i = 0; $i < $count; $i++) {
        if ($estado[$i] === 'LISTO') {
            $badge_estado = "background-color: #1B9C07; color: white; padding: 5px 10px; border-radius: 5px; font-weight: bold;";
        } elseif ($estado[$i] === 'RECIRCULACION') {
            $badge_estado = "background-color: #00a3e0; color: white; padding: 5px 10px; border-radius: 5px; font-weight: bold;";
        } else {
            $badge_estado = "background-color: #d39e00; color: white; padding: 5px 10px; border-radius: 5px; font-weight: bold;";
        }

        inicioFila("class = 'table-row'");
        columna($lote_combinado[$i], "style = 'width: 140px;'");
        columna($body[$i], "style = 'width: 60px;'");
        columna($destino[$i] === 'BULK_TANK' ? 'BULK TANK' : 'BARRIL', "style = 'width: 100px;'");
        columna($almacenamiento[$i], "style = 'width: 100px;'");
        columna($num_lotes[$i], "style = 'width: 80px;'");
        columna("<span style='{$badge_estado}'>" . esc($estado[$i]) . "</span>", "style = 'width: 120px;'");
        columna(!empty($fecha_cierre[$i]) ? esc(date('d/m/Y', strtotime($fecha_cierre[$i]))) : '', "style = 'width: 100px;'");
        columna(!empty($fecha_listo[$i]) ? esc(date('d/m/Y', strtotime($fecha_listo[$i]))) : '', "style = 'width: 100px;'");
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

function newCombinado(){
        mostrarFrame("<?php echo base_url('slip_production/new_combinado_form'); ?>",800,620,true);
    }

// Esta funcion es llamada desde el iframe(modal) al terminar el guardado
function cerrarModalYRecargar() {
        window.location.reload();
    }

</script>
<?php

$this->endSection();
