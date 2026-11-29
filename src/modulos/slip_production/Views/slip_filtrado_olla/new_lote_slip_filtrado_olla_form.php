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


inicioFormulario(base_url('slip_production/new_lote_slip_filtrado_olla_save'), "POST", "formCapturaDataNewLoteSlipFiltradoOlla");

    inicioDiv("class='row'");
        inicioDiv("class='col'");
            inicioDiv("class='form-group'");
                etiqueta("Seleccione BODY");
                selectAPartirArrayDeResultNormal("body", $body, "", "required", "m", "false");
            finDiv();
        finDiv();
    finDiv();

    saltosDeLinea();

inicioTablaNormal("tabla-lotes");
    inicioEncabezadoTabla();

        columnaEncabezado("Sel.");
        columnaEncabezado("Lote");
        columnaEncabezado("Peso Filtrado Kg");

    finEncabezadoTabla();

    inicioCuerpoTabla("id='tbody-lotes'");
        inicioFila("class = 'table-row'");
            inicioColumna("colspan='3' class='text-center text-muted'>Seleccione un BODY para cargar los lotes");
            finColumna();
        finFila();
    finCuerpoTabla();

finTablaNormal();

    saltosDeLinea();

    submit("Nuevo", "Guardar", "title='Guardar Registro' onclick='return guardarLoteSlipFiltradoOlla();'");

finFomulario();

?>

<script>

    function validarFormulario() {

        if (RecorrerForm("formCapturaDataNewLoteSlipFiltradoOlla")) {

            // Validación extra: al menos un lote seleccionado
            const seleccionados = document.querySelectorAll('.check-lote:checked');
            if (seleccionados.length === 0) {
                document.getElementById("mensaje").style.display = "";
                return false;
            }

            // Validar que los pesos de los lotes seleccionados estén completos
            let pesoValido = true;
            seleccionados.forEach(chk => {
                const id = chk.dataset.id;
                const inputPeso = document.getElementById('peso-' + id);
                if (!inputPeso.value || parseFloat(inputPeso.value) <= 0) {
                    pesoValido = false;
                    inputPeso.classList.add('is-invalid');
                } else {
                    inputPeso.classList.remove('is-invalid');
                }
            });

            if (!pesoValido) {
                document.getElementById("mensaje").style.display = "";
                return false;
            }

            document.getElementById("mensaje").style.cssText += "display:none";
            return true;
        } else {
            document.getElementById("mensaje").style.display = "";
            document.getElementsByClassName('is-invalid')[0].focus();
            return false;
        }
    }


    function guardarLoteSlipFiltradoOlla() {
        if (!validarFormulario()) {
            return false;
        }

        // Bloquear el boton de guardado del formulario
        setFormularioBloqueado(true);

        const form = document.getElementById("formCapturaDataNewLoteSlipFiltradoOlla");
        const formData = new FormData(form);
        const url = form.getAttribute("action");

        for (const [k, v] of formData.entries()) console.log(k, '=>', v);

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
        alerta.style.cssText = "position: fixed; top: 15px; left: 50%; transform: translateX(-50%); z-index: 9999; width: 90%; box-shadow: 0px 4px 15px rgba(0,0,0,0.2);";
        alerta.innerHTML = `
            ${icono} ${mensaje}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;

        document.body.prepend(alerta);
    }


    function setFormularioBloqueado(bloquear) {
        const form = document.getElementById("formCapturaDataNewLoteSlipFiltradoOlla");
        if (!form) return;

        const elementos = form.querySelectorAll("button");

        elementos.forEach(elemento => {
            elemento.disabled = bloquear;
        });
    }


    function escapeAttr(s) {
        return String(s ?? '').replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }


    // Adjuntar listeners a los checkbox de la tabla (se reutiliza cada vez que se recarga la tabla)
    function attachCheckboxListeners() {
        const checkboxes = document.querySelectorAll('.check-lote');

        checkboxes.forEach(check => {
            check.addEventListener('change', function () {
                const id = this.dataset.id;
                const inputPeso = document.getElementById('peso-' + id);
                const fila = document.getElementById('fila-' + id);

                if (this.checked) {
                    inputPeso.disabled = false;
                    inputPeso.required = true;
                    inputPeso.focus();
                    fila.classList.add('table-active');
                } else {
                    inputPeso.disabled = true;
                    inputPeso.required = false;
                    inputPeso.value = '';
                    inputPeso.classList.remove('is-invalid');
                    fila.classList.remove('table-active');
                }
            });
        });
    }


    // Detectar cambio en el select del BODY y pintar la tabla con sus lotes
    document.getElementById("body").addEventListener("change", function () {
        const bodyId = this.value;
        const tbody = document.getElementById("tbody-lotes");

        tbody.innerHTML = '';

        if (!bodyId) {
            tbody.innerHTML = '<tr><td colspan="3" class="text-center text-muted">Seleccione un BODY para cargar los lotes</td></tr>';
            return;
        }

        tbody.innerHTML = '<tr><td colspan="3" class="text-center text-muted">Cargando lotes...</td></tr>';

        const estado_procesado = "PROCESADO";

        fetch(`<?php echo base_url("slip_production/get_lotes_slurry_by_body_estado_procesado"); ?>/${bodyId}/${encodeURIComponent(estado_procesado)}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error("Error en el servidor: " + response.status);
                }
                return response.json();
            })
            .then(data => {
                tbody.innerHTML = '';

                if (data.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="3" class="text-center text-muted">Sin lotes disponibles para este BODY</td></tr>';
                    return;
                }

                data.forEach(function (lote) {
                    const tr = document.createElement('tr');
                    tr.id = 'fila-' + lote.id;
                    tr.innerHTML = `
                        <td class="text-center">
                            <input type="checkbox"
                                   class="form-check-input check-lote"
                                   name="lotes[${lote.id}][seleccionado]"
                                   value="1"
                                   data-id="${lote.id}">
                        </td>
                        <td>
                            ${escapeAttr(lote.lote_slurry)}
                            <input type="hidden"
                                   name="lotes[${lote.id}][lote_slip]"
                                   value="${escapeAttr(lote.lote_slurry)}">
                        </td>
                        <td>
                            <input type="number"
                                   step="0.01"
                                   min="0.01"
                                   class="form-control input-peso"
                                   id="peso-${lote.id}"
                                   name="lotes[${lote.id}][peso]"
                                   placeholder="0.00"
                                   disabled>
                        </td>
                    `;
                    tbody.appendChild(tr);
                });

                attachCheckboxListeners();
            })
            .catch(error => {
                tbody.innerHTML = '<tr><td colspan="3" class="text-center text-danger">Error al cargar lotes</td></tr>';
                console.error(error);
            });
    });


    document.addEventListener('DOMContentLoaded', function() {
        attachCheckboxListeners();
    });

</script>


<?php

$this->endSection();