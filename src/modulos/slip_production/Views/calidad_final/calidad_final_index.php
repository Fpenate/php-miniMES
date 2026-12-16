<?php
$this->extend('plantilla/plantilla');
$this->section('content');
helper("funciones");
helper("campos");
helper("url");

inicioDiv("class='col-auto'");
        boton("nueva_calidad_final", "Nueva Calidad Final", "title='Nueva Calidad Final' onclick='newCalidadFinal()' class='btn btn-primary'");
    finDiv();
saltosDeLinea();

$count = count($calidad_final);

if ($count > 0) {

    for ($i = 0; $i < $count; $i++) {
        $lote[]               = $calidad_final[$i]['lote'];
        $body[]               = $calidad_final[$i]['body'];
        $tipo_prueba[]        = $calidad_final[$i]['tipo_prueba'];
        $lod[]                = $calidad_final[$i]['lod'];
        $loi[]                = $calidad_final[$i]['loi'];
        $nvo[]                = $calidad_final[$i]['nvo'];
        $visc_44[]            = $calidad_final[$i]['visc_44'];
        $visc_800[]           = $calidad_final[$i]['visc_800'];
        $peso_total[]         = $calidad_final[$i]['peso_total'];
        $liberar_asi[]        = $calidad_final[$i]['liberar_asi'];
        $fecha_finalizacion[] = $calidad_final[$i]['fecha_finalizacion'];
        $usuario[]            = $calidad_final[$i]['usuario'];
        $badge[]              = $calidad_final[$i]['badge'];
    }

    inicioTablaConFiltro("tbl_calidad_final", 18, "false");
    inicioEncabezadoTabla();
    columnaEncabezado("Lote");
    columnaEncabezado("BODY");
    columnaEncabezado("Tipo de Prueba");
    columnaEncabezado("LOD");
    columnaEncabezado("LOI");
    columnaEncabezado("NVO");
    columnaEncabezado("Visc @44/seg");
    columnaEncabezado("Visc @800/seg");
    columnaEncabezado("Peso Total");
    columnaEncabezado("Liberado");
    columnaEncabezado("Fecha");
    columnaEncabezado("Usuario");
    columnaEncabezado("Badge");
    finEncabezadoTabla();

    inicioCuerpoTabla();
    for ($i = 0; $i < $count; $i++) {
        if ((int) $liberar_asi[$i] === 1) {
            $badge_liberado = "background-color: #1B9C07; color: white; padding: 5px 10px; border-radius: 5px; font-weight: bold;";
            $texto_liberado = 'SÍ';
        } else {
            $badge_liberado = "background-color: #d39e00; color: white; padding: 5px 10px; border-radius: 5px; font-weight: bold;";
            $texto_liberado = 'NO';
        }

        inicioFila("class = 'table-row'");
        columna(esc((string) $lote[$i]), "style = 'width: 140px;'");
        columna(esc((string) $body[$i]), "style = 'width: 60px;'");
        columna(esc(str_replace('_', ' ', (string) $tipo_prueba[$i])), "style = 'width: 140px;'");
        columna(number_format((float) $lod[$i], 2), "style = 'width: 70px;'");
        columna(number_format((float) $loi[$i], 2), "style = 'width: 70px;'");
        columna(number_format((float) $nvo[$i], 2), "style = 'width: 70px;'");
        columna(number_format((float) $visc_44[$i], 2), "style = 'width: 90px;'");
        columna(number_format((float) $visc_800[$i], 2), "style = 'width: 100px;'");
        columna(number_format((float) $peso_total[$i], 2), "style = 'width: 90px;'");
        columna("<span style='{$badge_liberado}'>" . $texto_liberado . "</span>", "style = 'width: 90px;'");
        columna(!empty($fecha_finalizacion[$i]) ? esc(date('d/m/Y', strtotime($fecha_finalizacion[$i]))) : '', "style = 'width: 100px;'");
        columna(esc((string) $usuario[$i]), "style = 'width: 80px;'");
        columna(esc((string) $badge[$i]), "style = 'width: 80px;'");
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

function newCalidadFinal(){
        mostrarFrame("<?php echo base_url('slip_production/new_calidad_final_form'); ?>",750,680,true);
    }

// Esta funcion es llamada desde el iframe(modal) al terminar el guardado
function cerrarModalYRecargar() {
        window.location.reload();
    }

</script>
<?php

$this->endSection();
