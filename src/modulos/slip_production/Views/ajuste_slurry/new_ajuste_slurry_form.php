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


inicioFormulario(base_url('slip_production/new_ajuste_slurry_save'), "POST", "formCapturaDataNewAjusteSlurry");

    inicioDiv("class='row'");

        inicioDiv("class='col-md-6'");
            inicioDiv("class='form-group'");
                etiqueta("BODY");
                selectAPartirArrayDeResultNormal("body", $body, "", "required", "m");
            finDiv();
        finDiv();

        inicioDiv("class='col-md-6'");
            inicioDiv("class='form-group'");
                etiqueta("Lote SLIP (estado ACTIVO)");
                echo "<select name='lote_slip' id='lote_slip' required class='form-select text-uppercase' style='min-width: 150px;'>";
                echo "<option value=''>-- SELECCIONE UN BODY --</option>";
                echo "</select>";
            finDiv();
        finDiv();

    finDiv();

    saltosDeLinea();

    inicioDiv("class='row'");

        inicioDiv("class='col-md-6'");
            inicioDiv("class='form-group'");
                etiqueta("LOI Para Ajuste");
                decimal("loi_ajuste", "", "required placeholder='0.00'", "m");
            finDiv();
        finDiv();

        inicioDiv("class='col-md-6'");
            inicioDiv("class='form-group'");
                etiqueta("Peso del SLURRY (Kg)");
                decimal("peso_slurry", "", "required placeholder='0.00'", "m");
            finDiv();
        finDiv();

    finDiv();

    saltosDeLinea();

    inicioDiv("class='row'");

        inicioDiv("class='col-md-6'");
            inicioDiv("class='form-group'");
                etiqueta("Tipo de BINDER a agregar");
                selectAPartirArrayDeResultNormal("tipo_binder", $tipos_binder, "", "required", "m");
            finDiv();
        finDiv();

        inicioDiv("class='col-md-6'");
            inicioDiv("class='form-group'");
                etiqueta("Lote de BINDER (últimos 5)");
                echo "<select multiple name='binder_lotes[]' id='binder_lotes' class='form-select text-uppercase' size='5' style='min-width: 150px;'>";

                if (empty($lotes_binder)) {
                    echo "<option value='' disabled>Sin lotes de BINDER registrados</option>";
                } else {
                    foreach ($lotes_binder as $binder) {
                        $texto = $binder['lote_binder']
                            . (!empty($binder['tipo_binder']) ? ' - ' . $binder['tipo_binder'] : '')
                            . ' (LOD ' . number_format((float) $binder['lod'], 2) . ')';
                        echo "<option value='" . (int) $binder['id'] . "'>" . esc($texto) . "</option>";
                    }
                }

                echo "</select>";
                echo "<small class='text-muted'>Puede seleccionar más de un lote.</small>";
            finDiv();
        finDiv();

    finDiv();

    saltosDeLinea();

    inicioDiv("class='row'");

        inicioDiv("class='col-md-4'");
            inicioDiv("class='form-group'");
                etiqueta("LOD del BINDER");
                decimal("lod_binder", "", "required placeholder='0.00'", "m");
            finDiv();
        finDiv();

        inicioDiv("class='col-md-4'");
            inicioDiv("class='form-group'");
                etiqueta("Cantidad de BINDER a agregar");
                decimal("cantidad_binder", "", "required placeholder='0.00'", "m");
            finDiv();
        finDiv();

        inicioDiv("class='col-md-4'");
            inicioDiv("class='form-group'");
                etiqueta("Cantidad de BCPM a agregar");
                decimal("cantidad_bcpm", "", "required placeholder='0.00'", "m");
            finDiv();
        finDiv();

    finDiv();

    saltosDeLinea();

    submit("Nuevo", "Guardar", "title='Guardar Registro' onclick='return guardarAjusteSlurry();'");

finFomulario();

?>

<script>

    function validarFormulario() {

        if (RecorrerForm("formCapturaDataNewAjusteSlurry")) {

            const loteSlip = document.getElementById('lote_slip');
            if (!loteSlip.value) {
                loteSlip.classList.add('is-invalid');
                document.getElementById("mensaje").style.display = "";
                return false;
            }

            const numericos = ['loi_ajuste', 'peso_slurry', 'lod_binder', 'cantidad_binder', 'cantidad_bcpm'];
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


    function guardarAjusteSlurry() {
        if (!validarFormulario()) {
            return false;
        }

        setFormularioBloqueado(true);

        const form = document.getElementById("formCapturaDataNewAjusteSlurry");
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
                mostrarAlertaModalAjuste('success', data.message || 'Datos guardados correctamente.');

                setTimeout(() => {
                    window.parent.cerrarModalYRecargar();
                }, 1500);
            } else {
                mostrarAlertaModalAjuste('error', data.message || 'No se pudo guardar el registro.');
                setFormularioBloqueado(false);
            }
        })
        .catch(error => {
            mostrarAlertaModalAjuste('error', `Ocurrió un problema: ${error.message}`);
            setFormularioBloqueado(false);
        });

        return false;
    }


    function mostrarAlertaModalAjuste(tipo, mensaje) {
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
        const form = document.getElementById("formCapturaDataNewAjusteSlurry");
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


    // Cargar los lotes de SLIP ACTIVO según el BODY seleccionado
    document.getElementById("body").addEventListener("change", function () {
        const bodyId = this.value;
        const select = document.getElementById("lote_slip");

        select.innerHTML = '<option value="">Cargando lotes...</option>';

        if (!bodyId) {
            select.innerHTML = '<option value="">-- SELECCIONE UN BODY --</option>';
            return;
        }

        fetch(`<?php echo base_url("slip_production/get_lotes_slip_filtrado_by_body"); ?>/${bodyId}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error("Error en el servidor: " + response.status);
                }
                return response.json();
            })
            .then(data => {
                select.innerHTML = '';

                if (data.length === 0) {
                    select.innerHTML = '<option value="">Sin lotes ACTIVO para este BODY</option>';
                    return;
                }

                select.innerHTML = '<option value="">-- SELECCIONE --</option>';

                data.forEach(function (lote) {
                    const option = document.createElement('option');
                    option.value = lote.id;
                    option.textContent = lote.lote_slip;
                    select.appendChild(option);
                });
            })
            .catch(error => {
                select.innerHTML = '<option value="">Error al cargar lotes</option>';
                console.error(error);
            });
    });

</script>


<?php

$this->endSection();
