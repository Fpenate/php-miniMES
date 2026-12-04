<?php

$this->extend('plantilla/plantillaIframe');

$this->section('content');

helper("campos");
helper("form_helper");


if (isset($error)) {
    mensaje($error, "alert-danger");
}

saltosDeLinea();

inicioDiv("id='mensaje' style='display:none'");
mensajeError("Favor completar Todos los campos!");
finDiv();


inicioFormulario(base_url('slip_production/new_binder_save'), "POST", "formCapturaDataNewBinder");

    inicioDiv("class='row'");

        inicioDiv("class='col-md-6'");
            inicioDiv("class='form-group'");
                etiqueta("Tipo de BINDER");
                selectAPartirArrayDeResultNormal("tipo_binder", $tipos_binder, "", "required", "m");
            finDiv();
        finDiv();

        inicioDiv("class='col-md-6'");
            inicioDiv("class='form-group'");
                etiqueta("Lote de Polvo de BINDER");
                texto("lote_polvo_binder", "", "required placeholder='BMS-26-0001'", "m", 50, 50);
            finDiv();
        finDiv();

    finDiv();

    saltosDeLinea();

    inicioDiv("class='row'");

        inicioDiv("class='col-md-4'");
            inicioDiv("class='form-group'");
                etiqueta("Lote de BCPM");
                texto("lote_bcpm", "", "required placeholder='5966445'", "m", 50, 50);
            finDiv();
        finDiv();

        inicioDiv("class='col-md-4'");
            inicioDiv("class='form-group'");
                etiqueta("LOD");
                decimal("lod", "", "required placeholder='0.00'", "m");
            finDiv();
        finDiv();

        inicioDiv("class='col-md-4'");
            inicioDiv("class='form-group'");
                etiqueta("Visc @10/seg");
                decimal("visc_10", "", "required placeholder='0.00'", "m");
            finDiv();
        finDiv();

    finDiv();

    saltosDeLinea();

    inicioDiv("class='row'");

        inicioDiv("class='col-md-4'");
            inicioDiv("class='form-group'");
                etiqueta("Visc @100/seg");
                decimal("visc_100", "", "required placeholder='0.00'", "m");
            finDiv();
        finDiv();

    finDiv();

    saltosDeLinea();

    submit("Nuevo", "Guardar", "title='Guardar Registro' onclick='return guardarBinder();'");

finFomulario();

?>

<script>

    function validarFormulario() {

        if (RecorrerForm("formCapturaDataNewBinder")) {

            const numericos = ['lod', 'visc_10', 'visc_100'];
            let valido = true;

            numericos.forEach(function (id) {
                const input = document.getElementById(id);
                if (!input.value || parseFloat(input.value) <= 0) {
                    input.classList.add('is-invalid');
                    valido = false;
                } else {
                    input.classList.remove('is-invalid');
                }
            });

            if (!valido) {
                document.getElementById("mensaje").style.display = "";
                return false;
            }

            document.getElementById("mensaje").style.display = "none";
            return true;
        } else {
            document.getElementById("mensaje").style.display = "";
            document.getElementsByClassName('is-invalid')[0].focus();
            return false;
        }
    }


    function guardarBinder() {
        if (!validarFormulario()) {
            return false;
        }

        setFormularioBloqueado(true);

        const form = document.getElementById("formCapturaDataNewBinder");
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
                mostrarAlertaModalBinder('success', data.message || 'Datos guardados correctamente.');

                setTimeout(() => {
                    window.parent.cerrarModalYRecargar();
                }, 1500);
            } else {
                mostrarAlertaModalBinder('error', data.message || 'No se pudo guardar el registro.');
                setFormularioBloqueado(false);
            }
        })
        .catch(error => {
            mostrarAlertaModalBinder('error', `Ocurrió un problema: ${error.message}`);
            setFormularioBloqueado(false);
        });

        return false;
    }


    function mostrarAlertaModalBinder(tipo, mensaje) {
        const claseAlerta = tipo === 'success' ? 'alert-success' : 'alert-danger';
        const icono = tipo === 'success' ? '✔️' : '❌';

        const alerta = document.createElement('div');
        alerta.className = `alert ${claseAlerta} alert-dismissible fade show mt-2`;
        alerta.setAttribute('role', 'alert');
        alerta.style.cssText = "position: fixed; top: 15px; left: 50%; transform: translateX(-50%); z-index: 9999; width: 90%; box-shadow: 0px 4px 15px rgba(0,0,0,0.2);";
        alerta.innerHTML = `
            ${icono} ${mensaje}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;

        document.body.prepend(alerta);
    }


    function setFormularioBloqueado(bloquear) {
        const form = document.getElementById("formCapturaDataNewBinder");
        if (!form) return;

        form.querySelectorAll("button").forEach(function (elemento) {
            elemento.disabled = bloquear;
        });
    }

</script>


<?php

$this->endSection();
