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


inicioFormulario(base_url('slip_production/new_ajuste_retrabajo_save'), "POST", "formCapturaDataNewAjusteRetrabajo");

    inicioDiv("class='row'");

        inicioDiv("class='col-md-6'");
            inicioDiv("class='form-group'");
                etiqueta("BODY");
                selectAPartirArrayDeResultNormal("body", $body, "", "required", "m");
            finDiv();
        finDiv();

    finDiv();

    saltosDeLinea();

inicioTablaNormal("tabla-lotes");
    inicioEncabezadoTabla();

        columnaEncabezado("Sel.");
        columnaEncabezado("Lote RETRABAJO (ACTIVO)");
        columnaEncabezado("Peso Total");

    finEncabezadoTabla();

    inicioCuerpoTabla("id='tbody-lotes'");
        inicioFila("class = 'table-row'");
            echo "<td colspan='3' class='text-center text-muted'>Seleccione un BODY para cargar los lotes</td>";
        finFila();
    finCuerpoTabla();

finTablaNormal();

    echo "<small class='text-muted'>Seleccione uno o más lotes. Seleccionados: <span id='contador-lotes'>0</span></small>";

    saltosDeLinea();

    inicioDiv("class='row'");

        inicioDiv("class='col-md-4'");
            inicioDiv("class='form-group'");
                etiqueta("LOI Inicial");
                decimal("loi_inicial", "", "required placeholder='0.00'", "m");
            finDiv();
        finDiv();

        inicioDiv("class='col-md-4'");
            inicioDiv("class='form-group'");
                etiqueta("Lote de BCPM");
                texto("lote_bcpm", "", "required placeholder='45897-64452'", "m", 50, 50);
            finDiv();
        finDiv();

        inicioDiv("class='col-md-4'");
            inicioDiv("class='form-group'");
                etiqueta("Cantidad de BCPM Agregada");
                decimal("cantidad_bcpm", "", "required placeholder='0.00'", "m");
            finDiv();
        finDiv();

    finDiv();

    saltosDeLinea();

    inicioDiv("class='row'");

        inicioDiv("class='col-md-4'");
            inicioDiv("class='form-group'");
                etiqueta("Peso Final");
                echo "<input type='text' id='peso_final' class='form-control text-end bg-light' value='0.00' readonly>";
                echo "<small class='text-muted'>Calculado: (Σ pesos de lotes + cantidad BCPM) / nº de lotes.</small>";
            finDiv();
        finDiv();

    finDiv();

    saltosDeLinea();

    submit("Nuevo", "Guardar", "title='Guardar Registro' onclick='return guardarAjusteRetrabajo();'");

finFomulario();

?>

<script>

    function escapeAttr(s) {
        return String(s ?? '').replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }


    function contarSeleccionados() {
        const total = document.querySelectorAll('.check-lote:checked').length;
        document.getElementById('contador-lotes').textContent = total;
        return total;
    }


    function recalcularPesoFinal() {
        const seleccionados = document.querySelectorAll('.check-lote:checked');
        const cantidad      = parseFloat(document.getElementById('cantidad_bcpm').value) || 0;
        let sumaPesos        = 0;

        seleccionados.forEach(function (check) {
            sumaPesos += parseFloat(check.dataset.peso) || 0;
        });

        contarSeleccionados();

        if (seleccionados.length === 0) {
            document.getElementById('peso_final').value = '0.00';
            return;
        }

        const pesoFinal = (sumaPesos + cantidad) / seleccionados.length;
        document.getElementById('peso_final').value = pesoFinal.toFixed(2);
    }


    function attachCheckboxListeners() {
        document.querySelectorAll('.check-lote').forEach(function (check) {
            check.addEventListener('change', function () {
                const fila = document.getElementById('fila-' + this.dataset.id);
                if (fila) {
                    fila.classList.toggle('table-active', this.checked);
                }
                recalcularPesoFinal();
            });
        });
    }


    function validarFormulario() {
        if (!RecorrerForm("formCapturaDataNewAjusteRetrabajo")) {
            document.getElementById("mensaje").style.display = "";
            document.getElementsByClassName('is-invalid')[0].focus();
            return false;
        }

        if (contarSeleccionados() === 0) {
            document.getElementById("mensaje").style.display = "";
            return false;
        }

        const loi      = parseFloat(document.getElementById('loi_inicial').value);
        const cantidad = parseFloat(document.getElementById('cantidad_bcpm').value);

        if (isNaN(loi) || loi <= 0) {
            document.getElementById('loi_inicial').classList.add('is-invalid');
            document.getElementById("mensaje").style.display = "";
            return false;
        }

        if (isNaN(cantidad) || cantidad <= 0) {
            document.getElementById('cantidad_bcpm').classList.add('is-invalid');
            document.getElementById("mensaje").style.display = "";
            return false;
        }

        document.getElementById("mensaje").style.display = "none";
        return true;
    }


    function guardarAjusteRetrabajo() {
        if (!validarFormulario()) {
            return false;
        }

        setFormularioBloqueado(true);

        const form = document.getElementById("formCapturaDataNewAjusteRetrabajo");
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
                mostrarAlertaModalAjusteRetrabajo('success', data.message || 'Datos guardados correctamente.');

                setTimeout(() => {
                    window.parent.cerrarModalYRecargar();
                }, 1500);
            } else {
                mostrarAlertaModalAjusteRetrabajo('error', data.message || 'No se pudo guardar el registro.');
                setFormularioBloqueado(false);
            }
        })
        .catch(error => {
            mostrarAlertaModalAjusteRetrabajo('error', `Ocurrió un problema: ${error.message}`);
            setFormularioBloqueado(false);
        });

        return false;
    }


    function mostrarAlertaModalAjusteRetrabajo(tipo, mensaje) {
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
        const form = document.getElementById("formCapturaDataNewAjusteRetrabajo");
        if (!form) return;

        form.querySelectorAll("button").forEach(function (elemento) {
            elemento.disabled = bloquear;
        });
    }


    // Al cambiar el BODY: cargar lotes de retrabajo ACTIVO
    document.getElementById("body").addEventListener("change", function () {
        const bodyId = this.value;
        const tbody  = document.getElementById("tbody-lotes");

        tbody.innerHTML = '';

        if (!bodyId) {
            tbody.innerHTML = '<tr><td colspan="3" class="text-center text-muted">Seleccione un BODY para cargar los lotes</td></tr>';
            recalcularPesoFinal();
            return;
        }

        tbody.innerHTML = '<tr><td colspan="3" class="text-center text-muted">Cargando lotes...</td></tr>';

        fetch(`<?php echo base_url("slip_production/get_retrabajos_activos_by_body"); ?>/${bodyId}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error("Error en el servidor: " + response.status);
                }
                return response.json();
            })
            .then(data => {
                tbody.innerHTML = '';

                if (data.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="3" class="text-center text-muted">Sin lotes de retrabajo ACTIVO para este BODY</td></tr>';
                    recalcularPesoFinal();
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
                                   data-id="${lote.id}"
                                   data-peso="${escapeAttr(lote.peso_total)}">
                        </td>
                        <td>${escapeAttr(lote.lote_retrabajo)}</td>
                        <td>${escapeAttr(lote.peso_total)}</td>
                    `;
                    tbody.appendChild(tr);
                });

                attachCheckboxListeners();
                recalcularPesoFinal();
            })
            .catch(error => {
                tbody.innerHTML = '<tr><td colspan="3" class="text-center text-danger">Error al cargar lotes</td></tr>';
                console.error(error);
            });
    });


    document.getElementById("cantidad_bcpm").addEventListener("input", recalcularPesoFinal);
    document.getElementById("cantidad_bcpm").addEventListener("change", recalcularPesoFinal);


    document.addEventListener('DOMContentLoaded', function () {
        attachCheckboxListeners();
        recalcularPesoFinal();
    });

</script>


<?php

$this->endSection();
