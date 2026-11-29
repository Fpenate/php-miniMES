<?php
$this->extend('plantilla/plantilla');
$this->section('content');
helper("funciones");
helper("campos");
helper("url");

inicioDiv("class='col-auto'");
        boton("nuevo_cargado_slurry", "Nuevo Cargado de Slurry", "title='Nuevo Cargado de Slurry' onclick='newCargadoSlurry()' class='btn btn-primary'");
    finDiv();
saltosDeLinea();


//var_dump($lotes_slurry);
$count = count($lotes_slurry);

if ($count > 0) {
    
    for ($i = 0; $i < $count; $i++) {
        $lote_slurry[] = $lotes_slurry[$i]['lote_slurry'];
        $body[] = $lotes_slurry[$i]['body'];
        $generacion[] = $lotes_slurry[$i]['generacion'];
        $lote_bcpm[] = $lotes_slurry[$i]['lote_bcpm'];
        $lote_zephrym[] = $lotes_slurry[$i]['lote_zephrym'];
        $lotes_ceramica[] = $lotes_slurry[$i]['lotes_ceramica'];
        $lotes_glasfrit[] = $lotes_slurry[$i]['lotes_glasfrit'];
        $lote_y2o3[] = $lotes_slurry[$i]['lote_y2o3'];
        $lote_baco3[] = $lotes_slurry[$i]['lote_baco3'];
        $lote_mgo[] = $lotes_slurry[$i]['lote_mgo'];
        $lote_mnco3[] = $lotes_slurry[$i]['lote_mnco3'];
        $estado[] = $lotes_slurry[$i]['estado'];
        $fecha[] = $lotes_slurry[$i]['fecha'];
        $turno[] = $lotes_slurry[$i]['turno'];
        $usuario[] = $lotes_slurry[$i]['usuario'];
        $badge[] = $lotes_slurry[$i]['badge'];
    }
    
    inicioTablaConFiltro("tbl_cargado_slurry",18,"false");
    inicioEncabezadoTabla();
    columnaEncabezado("Lote");
    columnaEncabezado("BODY");
    columnaEncabezado("Generacion");
    columnaEncabezado("Lote BCPM");
    columnaEncabezado("Lote Zephrym");
    columnaEncabezado("Lotes Ceramica");
    columnaEncabezado("Lotes Glas Frit");
    columnaEncabezado("Lotes Y2O3");
    columnaEncabezado("Lote BaCO3");
    columnaEncabezado("Lote MgO");
    columnaEncabezado("Lote MnCO3");
    columnaEncabezado("Estado");
    columnaEncabezado("Fecha");
    columnaEncabezado("Turno");
    columnaEncabezado("Usuario");
    columnaEncabezado("Badge");

    finEncabezadoTabla();
    
    inicioCuerpoTabla();
    for ($i = 0; $i < $count; $i++) {
        inicioFila("class = 'table-row'");
        columna($lote_slurry[$i],"style = 'width: 85px;'");
        columna($body[$i],"style = 'width: 25px;'");
        columna($generacion[$i],"style = 'width: 25px;'");
        columna($lote_bcpm[$i],"style = 'width: 25px;'");
        columna($lote_zephrym[$i],"style = 'width: 25px;'");
        columna($lotes_ceramica[$i],"style = 'width: 25px;'");
        columna($lotes_glasfrit[$i],"style = 'width: 60px;'");
        columna($lote_y2o3[$i],"style = 'width: 60px;'");
        columna($lote_baco3[$i],"style = 'width: 35px;'");
        columna($lote_mgo[$i],"style = 'width: 25px;'");        
        columna($lote_mnco3[$i],"style = 'width: 25px;'");
        
        //Para controlar el color de los badges de la columna ESTADO
        if($estado[$i] === 'ACTIVO') {
            $badge_style = "background-color: #1B9C07; color: white; padding: 5px 10px; border-radius: 5px; font-weight: bold;";
        } elseif($estado[$i] === 'MOLIENDA') {
            $badge_style = "background-color: #00a3e0; color: white; padding: 5px 10px; border-radius: 5px; font-weight: bold;";
        }elseif($estado[$i] === 'PROCESADO') {
            $badge_style = "background-color: #483D8B; color: white; padding: 5px 10px; border-radius: 5px; font-weight: bold;";
        } else {
            $badge_style = "background-color: #6c757d; color: white; padding: 5px 10px; border-radius: 5px; font-weight: bold;";
        }
        columna("<span style='{$badge_style}'>".esc($estado[$i])."</span>","style = 'width: 25px;'");
        
        columna($fecha[$i],"style = 'width: 50px;'");        
        columna($turno[$i],"style = 'width: 25px;'");
        columna($usuario[$i],"style = 'width: 25px;'");
        columna($badge[$i],"style = 'width: 25px;'");

    }
    finCuerpoTabla();
    finTablaConFiltro();
} else {
    saltosDeLinea();
    mensajeAlerta("NO HAY REGISTROS QUE MOSTRAR!!");
}


?>
<script type="text/javascript">
    
function newCargadoSlurry(){
        mostrarFrame("<?php echo base_url('slip_production/new_cargado_slurry_form'); ?>",1100,550,true);
    }
    
// Esta funcion es llamada desde el iframe(modal) al terminar el guardado
function cerrarModalYRecargar() {
        window.location.reload();
    }
    
</script>
<?php

$this->endSection();


