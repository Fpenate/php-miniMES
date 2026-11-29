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

inicioFormulario(base_url('slip_production/new_molienda_netzsch_slurry_save'), "POST", "formCapturaDataNewMoliendaNetzschSlurry");

    inicioDiv("class='row'");
        inicioDiv("class='col'");
            inicioDiv("class='form-group'");
                etiqueta("BODY :");
                selectAPartirArrayDeResultNormal("body", $body, "", "required", "m", "false");
            finDiv();
        finDiv();
    
        inicioDiv("class='col'");
            inicioDiv("class='form-group'");
                etiqueta("Lote SLURRY");
                selectVacio("lote_slurry","required","", "false");
            finDiv();
        finDiv();
    finDiv();
    saltosDeLinea();
        
    inicioDiv("class='row'");
        inicioDiv("class='col'");
                inicioDiv("class='form-group'");
                    etiqueta("PSA D50 Inicial");
                    decimal("psa_d50_inicial","","placeholder='0.0000' step='0.0001' required", "", "", "", "m");
                finDiv();
            finDiv();


        inicioDiv("class='col'");
                inicioDiv("class='form-group'");
                    etiqueta("PSA D10 Inicial");
                    decimal("psa_d10_inicial","","placeholder='0.0000' step='0.0001' required", "", "", "", "m");
                finDiv();
            finDiv();
    finDiv();
    saltosDeLinea();
    
    inicioDiv("class='row'");
        inicioDiv("class='col'");
                inicioDiv("class='form-group'");
                    etiqueta("PSA D90 Inicial");
                    decimal("psa_d90_inicial","","placeholder='0.0000' step='0.0001' required", "", "", "", "m");
                finDiv();
            finDiv();

        inicioDiv("class='col'");
                inicioDiv("class='form-group'");
                    etiqueta("LOI Inicial");
                    decimal("loi_inicial","","placeholder='00.00' step='0.01'required", "", "", "", "m");
                finDiv();
            finDiv();
    finDiv();
    saltosDeLinea();
    
    inicioDiv("class='row'");
        inicioDiv("class='col'");
                inicioDiv("class='form-group'");
                    etiqueta("RPM de Bomba");
                    entero("rpm_bomba","","placeholder='Entero' required", "", "", "", "m");
                finDiv();
            finDiv();

        inicioDiv("class='col'");
                inicioDiv("class='form-group'");
                    etiqueta("RPM de Agitador");
                    entero("rpm_agitador","","placeholder='Entero'required", "", "", "", "m");
                finDiv();
            finDiv();
    finDiv();
    saltosDeLinea();
    
    inicioDiv("class='row'");
        inicioDiv("class='col'");
                inicioDiv("class='form-group'");
                    etiqueta("Temperatura °C");
                    decimal("temperatura","","placeholder='00.00' step='0.01' required", "", "", "", "m");
                finDiv();
            finDiv();

        inicioDiv("class='col'");
                inicioDiv("class='form-group'");
                    etiqueta("Presion Bar");
                    decimal("presion","","placeholder='0.00' step='0.01' required", "", "", "", "m");
                finDiv();
            finDiv();
    finDiv();
    saltosDeLinea();
    
    inicioDiv("class='row'");
        inicioDiv("class='col'");
                inicioDiv("class='form-group'");
                    etiqueta("Potencia KW");
                    decimal("potencia","","placeholder='0.00' step='0.01'required", "", "", "", "m");
                finDiv();
            finDiv();

        inicioDiv("class='col'");
                inicioDiv("class='form-group'");
                    etiqueta("Tiempo de llenado de Jarra 1L");
                    decimal("tiempo_llenado_jarra","","placeholder='0.00' step='0.01'required", "", "", "", "m");
                finDiv();
            finDiv();
    finDiv();
    saltosDeLinea();
    
    submit("Nuevo", "Guardar", "title='Guardar Registro' onclick='return guardarMoliendaNetzschSlurry();'");

finFomulario();

?>
<script>

function validarFormulario() {

    if (RecorrerForm("formCapturaDataNewMoliendaNetzschSlurry")) {
            document.getElementById("mensaje").style.cssText += "display:none";
            return true;
        } else {
            document.getElementById("mensaje").style.display = "";
            document.getElementsByClassName('is-invalid')[0].focus();
            return false;
        }
    }    

    
    function guardarMoliendaNetzschSlurry() {
        if (!validarFormulario()) {
            return false;
        }

        //bloquear el boton de guardado el formulario
        setFormularioBloqueado(true);

        const form = document.getElementById("formCapturaDataNewMoliendaNetzschSlurry");
        const formData = new FormData(form);
        const url = form.getAttribute("action");

        fetch(url, {
            method: "POST",
            body: formData
        })
        .then(response => {
            // Validar si la respuesta HTTP es correcta (status 200-299)
            if (!response.ok) {
                throw new Error(`Error en el servidor: Código ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                mostrarAlertaModalMoliendaSlurryNetzsch('success', data.message || 'Datos guardados correctamente.');

                // Esperar para que el usuario lo visualice, luego cerrar y recargar
                setTimeout(() => {
                    window.parent.cerrarModalYRecargar();
                }, 1500);

            } else {
                // El servidor procesó pero devolvió un error (validación o transacción)
                console.error('Detalle del error del servidor:', data.debug_result);
                mostrarAlertaModalMoliendaSlurryNetzsch('error', data.message || 'No se pudo guardar el registro.');

                setFormularioBloqueado(false);
            }
        })
        .catch(error => {
            mostrarAlertaModalMoliendaSlurryNetzsch('error', `Ocurrió un problema: ${error.message}`);

            setFormularioBloqueado(false);
        });

        return false; 
    }


    function mostrarAlertaModalMoliendaSlurryNetzsch(tipo, mensaje) {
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
        const form = document.getElementById("formCapturaDataNewMoliendaNetzschSlurry");
        if (!form) return;
        
        const elementos = form.querySelectorAll("button");

        elementos.forEach(elemento => {
            elemento.disabled = bloquear;
        });
    }
    
    
    // Detectar cambio en el select del BODY
    document.getElementById("body").addEventListener("change", function () {
        const bodyId = this.value;
        const selectLote = document.getElementById("lote_slurry");

        // Limpiar opciones previas
        selectLote.innerHTML = '<option value="">Cargando...</option>';

        if (!bodyId) {
            selectLote.innerHTML = '<option value="">-- Seleccione un BODY primero --</option>';
            return;
        }

        fetch("<?php echo base_url('slip_production/get_lotes_slurry_by_body'); ?>/" + bodyId)
            .then(response => {
                if (!response.ok) {
                    throw new Error("Error en el servidor: " + response.status);
                }
                return response.json();
            })
            .then(data => {
                selectLote.innerHTML = '<option value="">-- Seleccione Lote SLURRY --</option>';

                if (data.length === 0) {
                    selectLote.innerHTML = '<option value="">Sin lotes disponibles para este BODY</option>';
                    return;
                }

                data.forEach(function (lote) {
                    const opcion = document.createElement("option");
                    opcion.value = lote.id;            // valor que se envía al guardar
                    opcion.textContent = lote.lote_slurry; // lo que ve el usuario
                    selectLote.appendChild(opcion);
                });
            })
            .catch(error => {
                selectLote.innerHTML = '<option value="">Error al cargar lotes</option>';
                console.error(error);
            });
    });
   
if (document.readyState === 'complete') {
  
}

</script>

<?php

$this->endSection();