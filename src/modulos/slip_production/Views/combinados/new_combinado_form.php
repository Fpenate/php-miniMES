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


inicioFormulario(base_url('slip_production/new_combinado_save'), "POST", "formCapturaDataNewCombinado");

    inicioDiv("class='row'");

        inicioDiv("class='col-md-6'");
            inicioDiv("class='form-group'");
                etiqueta("BODY");
                selectAPartirArrayDeResultNormal("body", $body, "", "required", "m");
            finDiv();
        finDiv();

        inicioDiv("class='col-md-6'");
            inicioDiv("class='form-group'");
                etiqueta("Destino");
                echo "<select name='destino' id='destino' required class='form-select text-uppercase' style='min-width: 150px;'>";
                echo "<option value=''>-- SELECCIONE --</option>";
                echo "<option value='BULK_TANK'>BULK TANK</option>";
                echo "<option value='BARRIL'>BARRIL</option>";
                echo "</select>";
            finDiv();
        finDiv();

    finDiv();

    saltosDeLinea();

    inicioDiv("class='row'");

        inicioDiv("class='col-md-6'");
            inicioDiv("class='form-group'");
                etiqueta("Almacenamiento");
                echo "<select name='almacenamiento' id='almacenamiento' required class='form-select text-uppercase' style='min-width: 150px;'>";
                echo "<option value=''>-- SELECCIONE --</option>";
                foreach ($almacenamientos as $almacenamiento) {
                    echo "<option value='" . (int) $almacenamiento['id'] . "' data-tipo='" . esc($almacenamiento['tipo']) . "'>"
                        . esc($almacenamiento['codigo']) . "</option>";
                }
                echo "</select>";
            finDiv();
        finDiv();

        inicioDiv("class='col-md-6'");
            inicioDiv("class='form-group' id='grupo-cerrar-bulk' style='display:none;'");
                etiqueta("¿Desea cerrar el BULK TANK?");
                echo "<div class='form-check'>";
                echo "<input class='form-check-input' type='checkbox' name='cerrar_bulk_tank' id='cerrar_bulk_tank' value='1'>";
                echo "<label class='form-check-label' for='cerrar_bulk_tank'>Sí, cerrar (pasa a RECIRCULACIÓN)</label>";
                echo "</div>";
                echo "<small class='text-muted' id='texto-fecha-listo'></small>";
            finDiv();
        finDiv();

    finDiv();

    saltosDeLinea();

inicioTablaNormal("tabla-lotes");
    inicioEncabezadoTabla();

        columnaEncabezado("Sel.");
        columnaEncabezado("Lote SLIP (AJUSTADO)");

    finEncabezadoTabla();

    inicioCuerpoTabla("id='tbody-lotes'");
        inicioFila("class = 'table-row'");
            inicioColumna("colspan='2' class='text-center text-muted'>Seleccione un BODY para cargar los lotes");
            finColumna();
        finFila();
    finCuerpoTabla();

finTablaNormal();

    echo "<small class='text-muted'>Seleccione entre 2 y 5 lotes. Seleccionados: <span id='contador-lotes'>0</span></small>";

    saltosDeLinea();

    submit("Nuevo", "Guardar", "title='Guardar Registro' onclick='return guardarCombinado();'");

finFomulario();

?>

<script>

    const ALMACENAMIENTOS = <?= json_encode($almacenamientos, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

    const MIN_LOTES = 2;
    const MAX_LOTES = 5;


    function filtrarAlmacenamientos(tipo) {
        const select = document.getElementById('almacenamiento');
        const anterior = select.value;

        select.innerHTML = '<option value="">-- SELECCIONE --</option>';

        ALMACENAMIENTOS
            .filter(function (a) { return a.tipo === tipo; })
            .forEach(function (a) {
                const option = document.createElement('option');
                option.value = a.id;
                option.textContent = a.codigo;
                select.appendChild(option);
            });

        if (anterior && Array.from(select.options).some(function (o) { return o.value === anterior; })) {
            select.value = anterior;
        } else if (tipo === 'BARRIL') {
            const barril = ALMACENAMIENTOS.find(function (a) { return a.tipo === 'BARRIL'; });
            if (barril) {
                select.value = barril.id;
            }
        }
    }


    function actualizarCerrarBulk() {
        const destino = document.getElementById('destino').value;
        const grupo = document.getElementById('grupo-cerrar-bulk');
        const check = document.getElementById('cerrar_bulk_tank');

        grupo.style.display = (destino === 'BULK_TANK') ? '' : 'none';

        if (destino !== 'BULK_TANK') {
            check.checked = false;
        }

        actualizarTextoFechaListo();
    }


    function actualizarTextoFechaListo() {
        const check = document.getElementById('cerrar_bulk_tank');
        const texto = document.getElementById('texto-fecha-listo');

        if (!check.checked) {
            texto.textContent = '';
            return;
        }

        const fecha = new Date();
        fecha.setDate(fecha.getDate() + 14);

        const dd = String(fecha.getDate()).padStart(2, '0');
        const mm = String(fecha.getMonth() + 1).padStart(2, '0');
        const yyyy = fecha.getFullYear();

        texto.textContent = 'Fecha de listo: ' + dd + '/' + mm + '/' + yyyy + ' (hoy + 14 días)';
    }


    function contarSeleccionados() {
        const total = document.querySelectorAll('.check-lote:checked').length;
        document.getElementById('contador-lotes').textContent = total;
        return total;
    }


    function attachCheckboxListeners() {
        document.querySelectorAll('.check-lote').forEach(function (check) {
            check.addEventListener('change', function () {
                const fila = document.getElementById('fila-' + this.dataset.id);
                if (fila) {
                    fila.classList.toggle('table-active', this.checked);
                }
                contarSeleccionados();
            });
        });
    }


    function validarFormulario() {
        if (!RecorrerForm("formCapturaDataNewCombinado")) {
            document.getElementById("mensaje").style.display = "";
            document.getElementsByClassName('is-invalid')[0].focus();
            return false;
        }

        const destino = document.getElementById('destino').value;
        if (!destino) {
            document.getElementById("mensaje").style.display = "";
            return false;
        }

        const total = contarSeleccionados();
        if (total < MIN_LOTES || total > MAX_LOTES) {
            document.getElementById("mensaje").style.display = "";
            return false;
        }

        document.getElementById("mensaje").style.display = "none";
        return true;
    }


    function guardarCombinado() {
        if (!validarFormulario()) {
            return false;
        }

        setFormularioBloqueado(true);

        const form = document.getElementById("formCapturaDataNewCombinado");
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
                mostrarAlertaModalCombinado('success', data.message || 'Datos guardados correctamente.');

                setTimeout(() => {
                    window.parent.cerrarModalYRecargar();
                }, 1500);
            } else {
                mostrarAlertaModalCombinado('error', data.message || 'No se pudo guardar el registro.');
                setFormularioBloqueado(false);
            }
        })
        .catch(error => {
            mostrarAlertaModalCombinado('error', `Ocurrió un problema: ${error.message}`);
            setFormularioBloqueado(false);
        });

        return false;
    }


    function mostrarAlertaModalCombinado(tipo, mensaje) {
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
        const form = document.getElementById("formCapturaDataNewCombinado");
        if (!form) return;

        form.querySelectorAll("button").forEach(function (elemento) {
            elemento.disabled = bloquear;
        });
    }


    function escapeAttr(s) {
        return String(s ?? '').replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }


    // Al cambiar el BODY: cargar lotes AJUSTADO y aplicar destino por defecto
    document.getElementById("body").addEventListener("change", function () {
        const bodyId = this.value;
        const codigoBody = this.options[this.selectedIndex].text.trim();
        const tbody = document.getElementById("tbody-lotes");
        const destino = document.getElementById('destino');

        // 304 -> BULK TANK, el resto -> BARRIL
        destino.value = (codigoBody === '304') ? 'BULK_TANK' : 'BARRIL';
        filtrarAlmacenamientos(destino.value);
        actualizarCerrarBulk();

        tbody.innerHTML = '';

        if (!bodyId) {
            tbody.innerHTML = '<tr><td colspan="2" class="text-center text-muted">Seleccione un BODY para cargar los lotes</td></tr>';
            contarSeleccionados();
            return;
        }

        tbody.innerHTML = '<tr><td colspan="2" class="text-center text-muted">Cargando lotes...</td></tr>';

        fetch(`<?php echo base_url("slip_production/get_lotes_slip_ajustado_by_body"); ?>/${bodyId}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error("Error en el servidor: " + response.status);
                }
                return response.json();
            })
            .then(data => {
                tbody.innerHTML = '';

                if (data.length < MIN_LOTES) {
                    tbody.innerHTML = '<tr><td colspan="2" class="text-center text-muted">No hay suficientes lotes AJUSTADO para este BODY (mínimo 2)</td></tr>';
                    contarSeleccionados();
                    return;
                }

                data.forEach(function (lote) {
                    const tr = document.createElement('tr');
                    tr.id = 'fila-' + lote.id;
                    tr.innerHTML = `
                        <td class="text-center">
                            <input type="checkbox"
                                   class="form-check-input check-lote"
                                   name="lotes[]"
                                   value="${lote.id}"
                                   data-id="${lote.id}">
                        </td>
                        <td>${escapeAttr(lote.lote_slip)}</td>
                    `;
                    tbody.appendChild(tr);
                });

                attachCheckboxListeners();
                contarSeleccionados();
            })
            .catch(error => {
                tbody.innerHTML = '<tr><td colspan="2" class="text-center text-danger">Error al cargar lotes</td></tr>';
                console.error(error);
            });
    });


    document.getElementById("destino").addEventListener("change", function () {
        filtrarAlmacenamientos(this.value);
        actualizarCerrarBulk();
    });


    document.getElementById("cerrar_bulk_tank").addEventListener("change", actualizarTextoFechaListo);


    document.addEventListener('DOMContentLoaded', function () {
        attachCheckboxListeners();
        actualizarCerrarBulk();
    });

</script>


<?php

$this->endSection();
