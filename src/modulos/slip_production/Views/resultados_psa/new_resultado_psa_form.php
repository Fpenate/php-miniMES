<?php

$this->extend('plantilla/plantillaIframe');
$this->section('content');
helper("campos");
helper("form_helper");

if (isset($error) ) {
    mensaje($error, "alert-danger");
}

saltosDeLinea();
inicioDiv("id='mensaje' style='display:none'");
mensajeError("Favor completar Todos los campos!");
finDiv();

//var_dump($lotes_slurry);

inicioFormulario(base_url('slip_production/new_resultado_psa_save'), "POST", "formCapturaDataNewResultadoPsa");

    inicioDiv("class='row'");
        inicioDiv("class='col'");
            inicioDiv("class='form-group'");
                etiqueta("Seleccione Lote de SLURRY");
                selectAPartirArrayDeResultNormal("lote_slurry", $lotes_slurry, "", "required", "m", "false");
            finDiv();
        finDiv();
    finDiv();
    saltosDeLinea();
    
   inicioDiv("class='row'");
        inicioDiv("class='col'");
            inicioDiv("class='form-group'");
                etiqueta("Ingrese HORAS");
                entero("horas","","placeholder='Entero 00' required", "", "", "", "m");
            finDiv();
        finDiv();
    finDiv();
    saltosDeLinea();
    
    inicioDiv("class='row'");
        inicioDiv("class='col'");
            inicioDiv("class='form-group'");
                etiqueta("Ingrese MINUTOS");
                entero("minutos","","placeholder='Entero 00' required", "", "", "", "m");
            finDiv();
        finDiv();
    finDiv();
    saltosDeLinea();
    
    inicioDiv("class='row'");
        inicioDiv("class='col'");
            inicioDiv("class='form-group'");
                    etiqueta("PSA D50 Final");
                    decimal("psa_d50_final","","placeholder='0.0000' step='0.0001' required", "", "", "", "m");
            finDiv();
        finDiv();
    finDiv();
    saltosDeLinea();
    
    inicioDiv("class='row'");
        inicioDiv("class='col'");
            inicioDiv("class='form-group'");
                    etiqueta("PSA D10 Final");
                    decimal("psa_d10_final","","placeholder='0.0000' step='0.0001' required", "", "", "", "m");
            finDiv();
        finDiv();
    finDiv();
    saltosDeLinea();
    
    inicioDiv("class='row'");
        inicioDiv("class='col'");
            inicioDiv("class='form-group'");
                    etiqueta("PSA D90 Final");
                    decimal("psa_d90_final","","placeholder='0.0000' step='0.0001' required", "", "", "", "m");
            finDiv();
        finDiv();
    finDiv();
    saltosDeLinea();
        

    
    submit("Nuevo", "Guardar", "title='Guardar Registro' onclick='return guardarResultadoPsa();'");

finFomulario();

?>
<script>

function validarFormulario() {

    if (RecorrerForm("formCapturaDataNewResultadoPsa")) {
            document.getElementById("mensaje").style.cssText += "display:none";
            return true;
        } else {
            document.getElementById("mensaje").style.display = "";
            document.getElementsByClassName('is-invalid')[0].focus();
            return false;
        }
    }    

    
    function guardarResultadoPsa() {
        if (!validarFormulario()) {
            return false;
        }

        //bloquear el boton de guardado el formulario
        setFormularioBloqueado(true);

        const form = document.getElementById("formCapturaDataNewResultadoPsa");
        const formData = new FormData(form);
        const url = form.getAttribute("action");

        fetch(url, {
            method: "POST",
            body: formData
        })
        .then(response => {
            
            if (!response.ok) {
                throw new Error(`Error en el servidor: Código ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                mostrarAlertaModalCargadoSlurry('success', data.message || 'Datos guardados correctamente.');


                setTimeout(() => {
                    window.parent.cerrarModalYRecargar();
                }, 1500);

            } else {
                // El servidor procesó pero devolvió un error de validación
                mostrarAlertaModalCargadoSlurry('error', data.message || 'No se pudo guardar el registro.');

                setFormularioBloqueado(false);
            }
        })
        .catch(error => {
            mostrarAlertaModalCargadoSlurry('error', `Ocurrió un problema: ${error.message}`);

            setFormularioBloqueado(false);
        });

        return false; 
    }


    function mostrarAlertaModalCargadoSlurry(tipo, mensaje) {
        const claseAlerta = tipo === 'success' ? 'alert-success' : 'alert-danger';
        const icono = tipo === 'success' ? '✔️' : '❌';

        const alerta = document.createElement('div');
        alerta.className = `alert ${claseAlerta} alert-dismissible fade show mt-2`;
        alerta.setAttribute('role', 'alert');
        // Estilo fijo para que flote sobre el formulario dentro del modal
        alerta.style.cssText = "position: fixed; top: 15px; left: 50%; transform: translateX(-50%); z-index: 9999; width: 90%; box-shadow: 0px 4px 15px rgba(0,0,0,0.2);";
        alerta.innerHTML = `
            ${icono} ${mensaje}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;

        document.body.prepend(alerta);
    }
    
    function setFormularioBloqueado(bloquear) {
        const form = document.getElementById("formCapturaDataNewResultadoPsa");
        if (!form) return;
        
        const elementos = form.querySelectorAll("button");

        elementos.forEach(elemento => {
            elemento.disabled = bloquear;
        });
    }
   
if (document.readyState === 'complete') {
  
}

</script>

<?php

$this->endSection();