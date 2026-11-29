<?php
$this->extend('plantilla/plantilla');
$this->section('content');
helper("funciones");
helper("campos");
helper("url");

inicioDiv("class='col-auto'");
        boton("nuevo_lote_zephrym", "Nuevo Lote de Zephrym", "title='Nuevo Lote de Zephrym' onclick='newLoteZephrym()' class='btn btn-primary'");
    finDiv();
saltosDeLinea();

//var_dump($lotes_zephrym);
$count = count($lotes_zephrym);



if ($count > 0) {
    
    for ($i = 0; $i < $count; $i++) {
        $lote_zephrym[] = $lotes_zephrym[$i]['lote_zephrym'];
        $lote_bcpm[] = $lotes_zephrym[$i]['lote_bcpm'];
        $lote_hypermer_mp[] = $lotes_zephrym[$i]['lote_hypermer_mp'];
        $lod[] = $lotes_zephrym[$i]['lod'];
        $visc_44[] = $lotes_zephrym[$i]['visc_44'];
        $visc_800[] = $lotes_zephrym[$i]['visc_800'];
        $fecha[] = $lotes_zephrym[$i]['fecha'];
        $usuario[] = $lotes_zephrym[$i]['usuario'];
        $badge[] = $lotes_zephrym[$i]['badge'];
    }

    
    inicioTablaConFiltro("tbl_lotes_zephrym",18,"false");
    inicioEncabezadoTabla();
    columnaEncabezado("Lote de Zephrym");
    columnaEncabezado("Lote de BCPM");
    columnaEncabezado("Lote de Hypermer");
    columnaEncabezado("LOD");
    columnaEncabezado("Visc @44/seg ");
    columnaEncabezado("Visc @800/seg ");
    columnaEncabezado("Fecha");
    columnaEncabezado("Usuario");
    columnaEncabezado("Badge");

    finEncabezadoTabla();
    
    inicioCuerpoTabla();
    for ($i = 0; $i < $count; $i++) {
        inicioFila("class = 'table-row'");
        columna($lote_zephrym[$i],"style = 'width: 85px;'");
        columna($lote_bcpm[$i],"style = 'width: 25px;'");
        columna($lote_hypermer_mp[$i],"style = 'width: 25px;'");
        columna($lod[$i],"style = 'width: 25px;'");
        columna($visc_44[$i],"style = 'width: 25px;'");
        columna($visc_800[$i],"style = 'width: 25px;'");
        columna($fecha[$i],"style = 'width: 60px;'");
        columna($usuario[$i],"style = 'width: 60px;'");
        columna($badge[$i],"style = 'width: 35px;'");
    }
    finCuerpoTabla();
    finTablaConFiltro();
} else {
    saltosDeLinea();
    mensajeAlerta("NO HAY REGISTROS QUE MOSTRAR!!");
}


?>
<script type="text/javascript">
    
function newLoteZephrym(){
        mostrarFrame("<?php echo base_url('slip_production/new_lote_zephrym_form'); ?>",600,525,true);
    }
    
// Esta funcion es llamada desde el iframe(modal) al terminar el guardado
function cerrarModalYRecargar() {
        window.location.reload();
    }
    
</script>
<?php

$this->endSection();


