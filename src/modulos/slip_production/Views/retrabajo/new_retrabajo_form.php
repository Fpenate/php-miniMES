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


inicioFormulario(base_url('slip_production/new_retrabajo_save'), "POST", "formCapturaDataNewRetrabajo");

    inicioDiv("class='row'");

        inicioDiv("class='col-md-6'");
            inicioDiv("class='form-group'");
                etiqueta("BODY");
                selectAPartirArrayDeResultNormal("body", $body, "", "required", "m");
            finDiv();
        finDiv();

    finDiv();

    saltosDeLinea();

inicioTablaNormal("tabla-ollas");
    inicioEncabezadoTabla();

        columnaEncabezado("Nº Olla");
        columnaEncabezado("Peso de Material (Kg)");
        columnaEncabezado("Quitar");

    finEncabezadoTabla();

    inicioCuerpoTabla("id='tbody-ollas'");
    finCuerpoTabla();

finTablaNormal();

    echo "<button type='button' class='btn btn-secondary btn-sm' id='btn-agregar-olla'>+ Agregar Olla</button>";

    saltosDeLinea();

    inicioDiv("class='row'");

        inicioDiv("class='col-md-6'");
            inicioDiv("class='form-group'");
                etiqueta("Peso Total para Retrabajo");
                echo "<input type='text' id='peso_total' class='form-control text-end bg-light' value='0.00' readonly>";
                echo "<small class='text-muted'>Calculado automáticamente como la suma de los pesos de las ollas.</small>";
            finDiv();
        finDiv();

    finDiv();

    saltosDeLinea();

    submit("Nuevo", "Guardar", "title='Guardar Registro' onclick='return guardarRetrabajo();'");

finFomulario();

?>

<script>

    let contadorFilas = 0;

    const tbodyOllas   = document.getElementById('tbody-ollas');
    const btnAgregar   = document.getElementById('btn-agregar-olla');
    const inputTotal   = document.getElementById('peso_total');


    function siguienteNumeroOlla() {
        let maximo = 0;

        tbodyOllas.querySelectorAll('.input-numero-olla').forEach(function (input) {
            const numero = parseInt(input.value, 10);
            if (!isNaN(numero) && numero > maximo) {
                maximo = numero;
            }
        });

        return maximo + 1;
    }


    function agregarOlla(numero, peso) {
        const indice = contadorFilas++;

        const tr = document.createElement('tr');
        tr.className = 'fila-olla';
        tr.innerHTML = `
            <td style="width: 120px;">
                <input type="number"
                       class="form-control input-numero-olla"
                       name="ollas[${indice}][numero]"
                       id="olla-numero-${indice}"
                       min="1"
                       step="1"
                       value="${numero !== undefined ? numero : siguienteNumeroOlla()}"
                       required>
            </td>
            <td>
                <input type="number"
                       class="form-control input-peso-olla"
                       name="ollas[${indice}][peso]"
                       id="olla-peso-${indice}"
                       min="0.01"
                       step="0.01"
                       placeholder="0.00"
                       value="${peso !== undefined ? peso : ''}"
                       required>
            </td>
            <td style="width: 100px;" class="text-center">
                <button type="button" class="btn btn-danger btn-sm btn-quitar-olla" title="Quitar olla">✕</button>
            </td>
        `;

        tbodyOllas.appendChild(tr);

        tr.querySelector('.btn-quitar-olla').addEventListener('click', function () {
            tr.remove();
            recalcularTotal();
        });

        tr.querySelector('.input-peso-olla').addEventListener('input', recalcularTotal);

        recalcularTotal();
    }


    function recalcularTotal() {
        let total = 0.0;

        tbodyOllas.querySelectorAll('.input-peso-olla').forEach(function (input) {
            const valor = parseFloat(input.value);
            if (!isNaN(valor) && valor > 0) {
                total += valor;
            }
        });

        inputTotal.value = total.toFixed(2);
    }


    function validarFormulario() {
        if (!RecorrerForm("formCapturaDataNewRetrabajo")) {
            document.getElementById("mensaje").style.display = "";
            document.getElementsByClassName('is-invalid')[0].focus();
            return false;
        }

        const filas = tbodyOllas.querySelectorAll('.fila-olla');

        if (filas.length === 0) {
            document.getElementById("mensaje").style.display = "";
            return false;
        }

        let valido       = true;
        const vistos     = {};

        filas.forEach(function (fila) {
            const inputNumero = fila.querySelector('.input-numero-olla');
            const inputPeso   = fila.querySelector('.input-peso-olla');

            const numero = parseInt(inputNumero.value, 10);
            const peso   = parseFloat(inputPeso.value);

            inputNumero.classList.remove('is-invalid');
            inputPeso.classList.remove('is-invalid');

            if (isNaN(numero) || numero <= 0 || String(numero) !== String(inputNumero.value).trim()) {
                inputNumero.classList.add('is-invalid');
                valido = false;
            } else if (vistos[numero]) {
                inputNumero.classList.add('is-invalid');
                valido = false;
            } else {
                vistos[numero] = true;
            }

            if (isNaN(peso) || peso <= 0) {
                inputPeso.classList.add('is-invalid');
                valido = false;
            }
        });

        if (!valido) {
            document.getElementById("mensaje").style.display = "";
            return false;
        }

        document.getElementById("mensaje").style.display = "none";
        return true;
    }


    function guardarRetrabajo() {
        if (!validarFormulario()) {
            return false;
        }

        setFormularioBloqueado(true);

        const form = document.getElementById("formCapturaDataNewRetrabajo");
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
                mostrarAlertaModalRetrabajo('success', data.message || 'Datos guardados correctamente.');

                setTimeout(() => {
                    window.parent.cerrarModalYRecargar();
                }, 1500);
            } else {
                mostrarAlertaModalRetrabajo('error', data.message || 'No se pudo guardar el registro.');
                setFormularioBloqueado(false);
            }
        })
        .catch(error => {
            mostrarAlertaModalRetrabajo('error', `Ocurrió un problema: ${error.message}`);
            setFormularioBloqueado(false);
        });

        return false;
    }


    function mostrarAlertaModalRetrabajo(tipo, mensaje) {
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
        const form = document.getElementById("formCapturaDataNewRetrabajo");
        if (!form) return;

        form.querySelectorAll("button").forEach(function (elemento) {
            elemento.disabled = bloquear;
        });
    }


    btnAgregar.addEventListener('click', function () {
        agregarOlla();
    });


    document.addEventListener('DOMContentLoaded', function () {
        agregarOlla(1, '');
    });

</script>


<?php

$this->endSection();
