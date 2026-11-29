<?php

$this->extend('plantilla/plantillaIframe');
$this->section('content');
helper("campos");
helper("form_helper");

if (isset($error) ) {
    mensaje($error, "alert-danger");
}

//var_dump($username);

saltosDeLinea();
inicioDiv("id='mensaje' style='display:none'");
mensajeError("Favor completar Todos los campos!");
finDiv();

inicioFormulario(base_url('slip_production/new_cargado_slurry_save'), "POST", "formCapturaDataNewCargadoSlurry");

    inicioDiv("class='row'");
        inicioDiv("class='col'");
            inicioDiv("class='form-group'");
                etiqueta("BODY :");
                selectAPartirArrayDeResultNormal("body", $body, "", "required", "m", "false");
            finDiv();
        finDiv();
        
        inicioDiv("class='col'");
            inicioDiv("class='form-group'");
                etiqueta("Generacion :");
                entero("generacion","","placeholder='Solo Numeros 01-99' required", "", "2" , "", "m");
            finDiv();
        finDiv();
    finDiv();
    saltosDeLinea();
      
    inicioDiv("class='row'");
        inicioDiv("class='col'");
            inicioDiv("class='form-group'");
                etiqueta("Lote de BCPM");
                texto("lote_bcpm","","required", "", "", "", "m");
            finDiv();
        finDiv();
        
        inicioDiv("class='col'");
            inicioDiv("class='form-group'");
                etiqueta("Lote de ZEPRHYM");
                selectAPartirArrayDeResultNormal("lotes_zephrym", $lotes_zephrym, "", "required", "m", "false");
            finDiv();
        finDiv();
    finDiv();
    saltosDeLinea();
    
    inicioDiv("class='row'");
        inicioDiv("class='col'");
            inicioDiv("class='form-group' id='camposCeramica'");
                etiqueta("Lote/es de Ceramica");
                texto("lotes_ceramica_array[]",""," required","","m");
            finDiv();
            boton("agregarLote","Agregar Lote Ceramica +","onclick = 'agregarCampoCeramica();' style = 'margin-top: 5px;'");
            echo"<hr>";
        finDiv();
        
        inicioDiv("class='col'");
            inicioDiv("class='form-group' id='camposGlasfrit'");
                etiqueta("GLAS FRIT");
                texto("glas_frit_array[]",""," required","","m");
            finDiv();
            boton("agregarGlasFrit","Agregar Glas Frit +","onclick = 'agregarCampoGlasFrit();' style = 'margin-top: 5px;'");
            echo"<hr>";
        finDiv();
    finDiv();   
    

    inicioDiv("class='row'");
        inicioDiv("class='col'");
            inicioDiv("class='form-group'");
                etiqueta("Lote de Y2O3");
                texto("y2O3","","", "", "", "", "m");
            finDiv();
        finDiv();
        
        inicioDiv("class='col'");
            inicioDiv("class='form-group'");
                etiqueta("Lote de BaCO3");
                texto("baco3","","", "", "", "", "m");
            finDiv();
        finDiv();        
    finDiv();
    saltosDeLinea();

    inicioDiv("class='row'");
        inicioDiv("class='col'");
            inicioDiv("class='form-group'");
                etiqueta("Lote de MgO");
                texto("mgo","","", "", "", "", "m");
            finDiv();
        finDiv();

        inicioDiv("class='col'");
            inicioDiv("class='form-group'");
                etiqueta("Lote de MnCO3");
                texto("mnco3","","", "", "", "", "m");
            finDiv();
        finDiv();
    finDiv();
    saltosDeLinea();
    
    submit("Nuevo", "Guardar", "title='Guardar Registro' onclick='return validarFormulario();'");

finFomulario();

?>
<script>

function validarFormulario() {

    if (RecorrerForm("formCapturaDataNewCargadoSlurry")) {
            document.getElementById("mensaje").style.cssText += "display:none";
            return true;
        } else {
            document.getElementById("mensaje").style.display = "";
            document.getElementsByClassName('is-invalid')[0].focus();
            return false;
        }
    }    

    function agregarCampoCeramica() {
            // Crear un nuevo contenedor para el campo y el botón de eliminar
            var contenedorCeramica = document.createElement("div");
            contenedorCeramica.style.cssText = "margin: 10px 0; display: flex; align-items: center;";

            // Crear un nuevo elemento de entrada
            var nuevoCampoCeramica = document.createElement("input");
            nuevoCampoCeramica.type = "text";
            nuevoCampoCeramica.name = "lote_ceramica[]"; // Usar un array para recibir múltiples valores
            nuevoCampoCeramica.placeholder = "Ingrese Lote Ceramica";
            nuevoCampoCeramica.className = "class = form-control"; // Agregar una clase al nuevo campo
            nuevoCampoCeramica.required = true; // Hacer que el campo sea requerido

            // Crear el botón de eliminar
            var botonEliminarCeramica = document.createElement("button");
            botonEliminarCeramica.type = "button";
            botonEliminarCeramica.innerHTML = "X";
            botonEliminarCeramica.onclick = function() {
                contenedorCeramica.remove(); // Eliminar el contenedor completo
            };
            botonEliminarCeramica.className = "btn btn-danger btn-sm";
            botonEliminarCeramica.style  = "margin-left: 5px";

            // Agregar el campo y el botón al contenedor
            contenedorCeramica.appendChild(nuevoCampoCeramica);
            contenedorCeramica.appendChild(botonEliminarCeramica);

            // Agregar el nuevo contenedor al contenedor principal
            document.getElementById("camposCeramica").appendChild(contenedorCeramica);
    }
    
        function agregarCampoGlasFrit() {
            // Crear un nuevo contenedor para el campo y el botón de eliminar
            var contenedorGlasFrit = document.createElement("div");
            contenedorGlasFrit.style.cssText = "margin: 10px 0; display: flex; align-items: center;";

            // Crear un nuevo elemento de entrada
            var nuevoCampoGlasFrit = document.createElement("input");
            nuevoCampoGlasFrit.type = "text";
            nuevoCampoGlasFrit.name = "glas_frit[]"; // Usar un array para recibir múltiples valores
            nuevoCampoGlasFrit.placeholder = "Ingrese GLAS FRIT";
            nuevoCampoGlasFrit.className = "class = form-control"; // Agregar una clase al nuevo campo
            nuevoCampoGlasFrit.required = true; // Hacer que el campo sea requerido

            // Crear el botón de eliminar
            var botonEliminarGlasFrit = document.createElement("button");
            botonEliminarGlasFrit.type = "button";
            botonEliminarGlasFrit.innerHTML = "X";
            botonEliminarGlasFrit.onclick = function() {
                contenedorGlasFrit.remove(); // Eliminar el contenedor completo
            };
            botonEliminarGlasFrit.className = "btn btn-danger btn-sm";
            botonEliminarGlasFrit.style  = "margin-left: 5px";

            // Agregar el campo y el botón al contenedor
            contenedorGlasFrit.appendChild(nuevoCampoGlasFrit);
            contenedorGlasFrit.appendChild(botonEliminarGlasFrit);

            // Agregar el nuevo contenedor al contenedor principal
            document.getElementById("camposGlasfrit").appendChild(contenedorGlasFrit);
    }
           
           
    
    
    
    
    
if (document.readyState === 'complete') {
  
}

</script>

<?php

$this->endSection();