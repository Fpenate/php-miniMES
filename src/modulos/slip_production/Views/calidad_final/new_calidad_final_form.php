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


inicioFormulario(base_url('slip_production/new_calidad_final_save'), "POST", "formCapturaDataNewCalidadFinal");

    inicioDiv("class='row'");

        inicioDiv("class='col-md-4'");
            inicioDiv("class='form-group'");
                etiqueta("BODY");
                selectAPartirArrayDeResultNormal("body", $body, "", "required", "m");
            finDiv();
        finDiv();

        inicioDiv("class='col-md-4'");
            inicioDiv("class='form-group'");
                etiqueta("Tipo de Prueba");
                echo "<select name='tipo_prueba' id='tipo_prueba' required class='form-select text-uppercase' style='min-width: 150px;'>";
                echo "<option value=''>-- SELECCIONE --</option>";
                echo "<option value='SLIP_VIRGEN'>SLIP VIRGEN</option>";
                echo "<option value='SLIP_COMBINADO'>SLIP COMBINADO</option>";
                echo "<option value='RETRABAJO'>RETRABAJO</option>";
                echo "</select>";
            finDiv();
        finDiv();

        inicioDiv("class='col-md-4'");
            inicioDiv("class='form-group'");
                etiqueta("Liberar así?");
                echo "<select name='liberar_asi' id='liberar_asi' required class='form-select text-uppercase' style='min-width: 150px;'>";
                echo "<option value='NO'>NO</option>";
                echo "<option value='SI'>SÍ</option>";
                echo "</select>";
            finDiv();
        finDiv();

    finDiv();

    saltosDeLinea();

    inicioDiv("class='row'");

        inicioDiv("class='col-md-12'");
            inicioDiv("class='form-group' id='grupo-lote'");
                etiqueta("Lote");
                inicioDiv("id='contenedor-lote'");
                    echo "<select name='lotes[]' id='lotes' required class='form-select text-uppercase' style='min-width: 250px;'>";
                    echo "<option value=''>-- SELECCIONE UN BODY Y TIPO DE PRUEBA --</option>";
                    echo "</select>";
                finDiv();
                echo "<small class='text-muted' id='ayuda-lote'></small>";
            finDiv();
        finDiv();

    finDiv();

    saltosDeLinea();

    inicioDiv("class='row'");

        inicioDiv("class='col-md-4'");
            inicioDiv("class='form-group'");
                etiqueta("LOD");
                decimal("lod", "", "placeholder='0.00'", "m");
            finDiv();
        finDiv();

        inicioDiv("class='col-md-4'");
            inicioDiv("class='form-group'");
                etiqueta("LOI");
                decimal("loi", "", "placeholder='0.00'", "m");
            finDiv();
        finDiv();

        inicioDiv("class='col-md-4'");
            inicioDiv("class='form-group'");
                etiqueta("NVO");
                decimal("nvo", "", "placeholder='0.00'", "m");
            finDiv();
        finDiv();

    finDiv();

    saltosDeLinea();

    inicioDiv("class='row'");

        inicioDiv("class='col-md-4'");
            inicioDiv("class='form-group'");
                etiqueta("Visc @44/seg");
                decimal("visc_44", "", "placeholder='0.00'", "m");
            finDiv();
        finDiv();

        inicioDiv("class='col-md-4'");
            inicioDiv("class='form-group'");
                etiqueta("Visc @800/seg");
                decimal("visc_800", "", "placeholder='0.00'", "m");
            finDiv();
        finDiv();

        inicioDiv("class='col-md-4'");
            inicioDiv("class='form-group'");
                etiqueta("Peso Total");
                decimal("peso_total", "", "placeholder='0.00'", "m");
            finDiv();
        finDiv();

    finDiv();

    saltosDeLinea();

    echo "<small class='text-muted' id='ayuda-liberar'>Si selecciona 'SÍ', todos los campos numéricos son obligatorios y el lote queda liberado.</small>";

    saltosDeLinea();

    submit("Nuevo", "Guardar", "title='Guardar Registro' onclick='return guardarCalidadFinal();'");

finFomulario();

?>

<script>

    const CAMPOS_NUMERICOS = ['lod', 'loi', 'nvo', 'visc_44', 'visc_800', 'peso_total'];
    let LOTES_DISPONIBLES = [];

    const bodySelect    = document.getElementById('body');
    const tipoSelect    = document.getElementById('tipo_prueba');
    const liberarSelect = document.getElementById('liberar_asi');
    const contenedor    = document.getElementById('contenedor-lote');
    const ayudaLote     = document.getElementById('ayuda-lote');
    const pesoToggle    = document.getElementById('peso_total');


    function esRetrabajo() {
        return tipoSelect.value === 'RETRABAJO';
    }


    function escapeAttr(s) {
        return String(s ?? '').replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }


    /**
     * Crea el select de lotes: simple, o múltiple cuando es RETRABAJO.
     */
    function renderSelectLotes(lotes) {
        LOTES_DISPONIBLES = lotes || [];

        if (LOTES_DISPONIBLES.length === 0) {
            contenedor.innerHTML = "<select name='lotes[]' id='lotes' required class='form-select text-uppercase' style='min-width: 250px;'>" +
                "<option value=''>-- SIN LOTES DISPONIBLES --</option></select>";
            ayudaLote.textContent = '';
            actualizarPesoRetrabajo();
            return;
        }

        const multiple = esRetrabajo();
        let html = "<select name='lotes[]' id='lotes' required class='form-select text-uppercase' style='min-width: 250px;'"
            + (multiple ? " multiple size='6'" : '') + ">";

        if (!multiple) {
            html += "<option value=''>-- SELECCIONE --</option>";
        }

        LOTES_DISPONIBLES.forEach(function (lote) {
            html += "<option value='" + escapeAttr(lote.id) + "'>" + escapeAttr(lote.lote) + "</option>";
        });

        html += '</select>';

        contenedor.innerHTML = html;

        ayudaLote.textContent = multiple
            ? 'Seleccione uno o más lotes (Ctrl/Cmd + clic). Los valores se repiten por lote y el peso total se divide entre los lotes elegidos.'
            : '';

        document.getElementById('lotes').addEventListener('change', actualizarPesoRetrabajo);

        actualizarPesoRetrabajo();
    }


    function lotesSeleccionados() {
        const select = document.getElementById('lotes');
        if (!select) return [];

        return Array.from(select.selectedOptions)
            .map(function (o) { return o.value; })
            .filter(function (v) { return v !== ''; });
    }


    /**
     * Para RETRABAJO el peso total se calcula sumando el peso de los lotes.
     */
    function actualizarPesoRetrabajo() {
        if (!esRetrabajo()) {
            pesoToggle.readOnly = false;
            pesoToggle.classList.remove('bg-light');
            return;
        }

        const seleccionados = lotesSeleccionados();
        let total = 0;

        seleccionados.forEach(function (id) {
            const lote = LOTES_DISPONIBLES.find(function (l) { return String(l.id) === String(id); });
            if (lote && lote.peso_total !== null) {
                total += parseFloat(lote.peso_total) || 0;
            }
        });

        pesoToggle.value = total > 0 ? total.toFixed(2) : '';
        pesoToggle.readOnly = true;
        pesoToggle.classList.add('bg-light');
    }


    function cargarLotes() {
        const bodyId = bodySelect.value;
        const tipo   = tipoSelect.value;

        LOTES_DISPONIBLES = [];

        if (!bodyId || !tipo) {
            contenedor.innerHTML = "<select name='lotes[]' id='lotes' required class='form-select text-uppercase' style='min-width: 250px;'>" +
                "<option value=''>-- SELECCIONE UN BODY Y TIPO DE PRUEBA --</option></select>";
            ayudaLote.textContent = '';
            actualizarPesoRetrabajo();
            return;
        }

        contenedor.innerHTML = "<select name='lotes[]' id='lotes' required class='form-select text-uppercase' style='min-width: 250px;'>" +
            "<option value=''>Cargando lotes...</option></select>";

        fetch(`<?php echo base_url("slip_production/get_lotes_calidad_final_by_body"); ?>/${bodyId}/${tipo}`)
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('Error en el servidor: ' + response.status);
                }
                return response.json();
            })
            .then(function (data) {
                renderSelectLotes(data);
            })
            .catch(function (error) {
                contenedor.innerHTML = "<select name='lotes[]' id='lotes' required class='form-select text-uppercase' style='min-width: 250px;'>" +
                    "<option value=''>-- ERROR AL CARGAR LOTES --</option></select>";
                ayudaLote.textContent = '';
                console.error(error);
            });
    }


    /**
     * Si se libera, los campos numéricos pasan a obligatorios.
     */
    function actualizarRequeridos() {
        const liberar = liberarSelect.value === 'SI';

        CAMPOS_NUMERICOS.forEach(function (id) {
            const input = document.getElementById(id);
            if (!input) return;

            if (liberar) {
                input.setAttribute('required', 'required');
            } else {
                input.removeAttribute('required');
            }

            input.classList.remove('is-invalid');
        });

        document.getElementById('ayuda-liberar').textContent = liberar
            ? 'Liberar = SÍ: todos los campos numéricos son obligatorios y el lote queda liberado.'
            : 'Liberar = NO: los valores numéricos son opcionales y el lote queda pendiente (EN AJUSTE).';
    }


    function validarFormulario() {
        if (!RecorrerForm("formCapturaDataNewCalidadFinal")) {
            document.getElementById("mensaje").style.display = "";
            document.getElementsByClassName('is-invalid')[0].focus();
            return false;
        }

        if (!bodySelect.value || !tipoSelect.value) {
            document.getElementById("mensaje").style.display = "";
            return false;
        }

        const seleccionados = lotesSeleccionados();

        if (seleccionados.length === 0) {
            document.getElementById("mensaje").style.display = "";
            return false;
        }

        if (!esRetrabajo() && seleccionados.length !== 1) {
            document.getElementById("mensaje").style.display = "";
            return false;
        }

        if (liberarSelect.value === 'SI') {
            let valido = true;

            CAMPOS_NUMERICOS.forEach(function (id) {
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
        }

        document.getElementById("mensaje").style.display = "none";
        return true;
    }


    function guardarCalidadFinal() {
        if (!validarFormulario()) {
            return false;
        }

        setFormularioBloqueado(true);

        const form = document.getElementById("formCapturaDataNewCalidadFinal");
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
                mostrarAlertaModalCalidad('success', data.message || 'Datos guardados correctamente.');

                setTimeout(() => {
                    window.parent.cerrarModalYRecargar();
                }, 1500);
            } else {
                mostrarAlertaModalCalidad('error', data.message || 'No se pudo guardar el registro.');
                setFormularioBloqueado(false);
            }
        })
        .catch(error => {
            mostrarAlertaModalCalidad('error', `Ocurrió un problema: ${error.message}`);
            setFormularioBloqueado(false);
        });

        return false;
    }


    function mostrarAlertaModalCalidad(tipo, mensaje) {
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
        const form = document.getElementById("formCapturaDataNewCalidadFinal");
        if (!form) return;

        form.querySelectorAll("button").forEach(function (elemento) {
            elemento.disabled = bloquear;
        });
    }


    bodySelect.addEventListener('change', cargarLotes);
    tipoSelect.addEventListener('change', cargarLotes);
    liberarSelect.addEventListener('change', actualizarRequeridos);

    document.addEventListener('DOMContentLoaded', function () {
        actualizarRequeridos();
    });

</script>


<?php

$this->endSection();
