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

?>
<script type="text/javascript">
    
function newCargadoSlurry(){
        mostrarFrame("<?php echo base_url('slip_production/new_cargado_slurry_form'); ?>",1100,550,true);
    }

</script>
<?php

$this->endSection();


