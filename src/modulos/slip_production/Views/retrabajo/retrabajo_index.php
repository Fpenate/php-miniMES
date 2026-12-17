<?php
$this->extend('plantilla/plantilla');
$this->section('content');
helper("funciones");
helper("campos");
helper("url");

inicioDiv("class='col-auto'");
        boton("nuevo_retrabajo", "Nuevo Lote de Retrabajo", "title='Nuevo Lote de Retrabajo' onclick='newRetrabajo()' class='btn btn-primary'");
    finDiv();
saltosDeLinea();

$count = count($retrabajos);

if ($count > 0) {

    for ($i = 0; $i < $count; $i++) {
        $lote_retrabajo[] = $retrabajos[$i]['lote_retrabajo'];
        $body[]           = $retrabajos[$i]['body'];
        $num_ollas[]      = $retrabajos[$i]['num_ollas'];
        $detalle_ollas[]  = $retrabajos[$i]['detalle_ollas'];
        $peso_total[]     = $retrabajos[$i]['peso_total'];
        $estado[]         = $retrabajos[$i]['estado'];
        $fecha[]          = $retrabajos[$i]['fecha'];
        $usuario[]        = $retrabajos[$i]['usuario'];
        $badge[]          = $retrabajos[$i]['badge'];
    }

    inicioTablaConFiltro("tbl_lotes_retrabajo", 18, "false");
    inicioEncabezadoTabla();
    columnaEncabezado("Lote RETRABAJO");
    columnaEncabezado("BODY");
    columnaEncabezado("Nº Ollas");
    columnaEncabezado("Detalle Ollas (nº: peso)");
    columnaEncabezado("Peso Total");
    columnaEncabezado("Estado");
    columnaEncabezado("Fecha");
    columnaEncabezado("Usuario");
    columnaEncabezado("Badge");
    finEncabezadoTabla();

    inicioCuerpoTabla();
    for ($i = 0; $i < $count; $i++) {
        if ($estado[$i] === 'AJUSTADO') {
            $badge_estado = "background-color: #1B9C07; color: white; padding: 5px 10px; border-radius: 5px; font-weight: bold;";
        } elseif ($estado[$i] === 'EN_AJUSTE') {
            $badge_estado = "background-color: #00a3e0; color: white; padding: 5px 10px; border-radius: 5px; font-weight: bold;";
        } else {
            $badge_estado = "background-color: #d39e00; color: white; padding: 5px 10px; border-radius: 5px; font-weight: bold;";
        }

        inicioFila("class = 'table-row'");
        columna($lote_retrabajo[$i], "style = 'width: 140px;'");
        columna($body[$i], "style = 'width: 60px;'");
        columna($num_ollas[$i], "style = 'width: 80px;'");
        columna(esc((string) ($detalle_ollas[$i] ?? '')), "style = 'width: 220px;'");
        columna(number_format((float) $peso_total[$i], 2), "style = 'width: 90px;'");
        columna("<span style='{$badge_estado}'>" . esc($estado[$i]) . "</span>", "style = 'width: 120px;'");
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

function newRetrabajo(){
        mostrarFrame("<?php echo base_url('slip_production/new_retrabajo_form'); ?>",700,560,true);
    }

// Esta funcion es llamada desde el iframe(modal) al terminar el guardado
function cerrarModalYRecargar() {
        window.location.reload();
    }

</script>
<?php

$this->endSection();
