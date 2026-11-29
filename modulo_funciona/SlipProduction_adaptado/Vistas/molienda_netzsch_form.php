<?php

helper('funciones');
helper('campos');
helper('url');

$body          = $body ?? [];
$lotes_activos = $lotes_activos ?? [];
$lotesJson     = json_encode($lotes_activos, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?: '[]';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($titulo ?? 'Molienda NETZSCH') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        .slip-card { max-width: 980px; margin: 0 auto; }
        .slip-section-title { font-size: .85rem; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; color: #64748b; }
    </style>
</head>
<body class="bg-light">
    <main class="container py-4">
        <div class="slip-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h1 class="h4 mb-1">Molienda de Slurry - NETZSCH</h1>
                    <p class="text-muted mb-0">Registre los datos iniciales y los parámetros del molino.</p>
                </div>
                <a class="btn btn-outline-secondary btn-sm" href="<?= base_url('slip_production/molienda_slurry') ?>">
                    <i class="bi bi-arrow-left"></i> Volver
                </a>
            </div>

            <?php if (empty($lotes_activos)): ?>
                <div class="alert alert-warning" role="alert">
                    No hay lotes de slurry en estado ACTIVO. Primero registre un
                    <a href="<?= base_url('slip_production/new_cargado_slurry_form') ?>">Cargado de Slurry</a>.
                </div>
            <?php endif; ?>

            <div id="mensajeError" class="alert alert-danger d-none" role="alert"></div>
            <div id="mensajeExito" class="alert alert-success d-none" role="alert"></div>

            <?php inicioFormulario(base_url('slip_production/molienda_netzsch_save'), 'POST', 'formMoliendaNetzsch', 'novalidate'); ?>
                <div class="card shadow-sm mb-3">
                    <div class="card-body p-4">
                        <p class="slip-section-title mb-2">Lote de slurry</p>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <?php etiqueta('BODY:'); ?>
                                    <?php selectAPartirArrayDeResultNormal('body', $body, '', 'required', 'm'); ?>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <?php etiqueta('Lote de slurry:'); ?>
                                    <select name="lote_slurry_id" id="lote_slurry_id" class="form-select text-uppercase" required disabled>
                                        <option value="">-- SELECCIONE BODY --</option>
                                    </select>
                                    <small id="loteAyuda" class="text-muted">Seleccione un BODY para ver sus lotes ACTIVO.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm mb-3">
                    <div class="card-body p-4">
                        <p class="slip-section-title mb-2">PSA y LOI inicial</p>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <?php etiqueta('PSA D50 inicial:'); ?>
                                    <?php decimal('psa_d50_inicial', '', "required data-decimales='4' inputmode='decimal' placeholder='0.0000'", 'm'); ?>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <?php etiqueta('PSA D10 inicial:'); ?>
                                    <?php decimal('psa_d10_inicial', '', "required data-decimales='4' inputmode='decimal' placeholder='0.0000'", 'm'); ?>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <?php etiqueta('PSA D90 inicial:'); ?>
                                    <?php decimal('psa_d90_inicial', '', "required data-decimales='4' inputmode='decimal' placeholder='0.0000'", 'm'); ?>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <?php etiqueta('LOI inicial:'); ?>
                                    <?php decimal('loi_inicial', '', "required data-decimales='2' inputmode='decimal' placeholder='0.00'", 'm'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <p class="slip-section-title mb-2">Parámetros del molino NETZSCH</p>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <?php etiqueta('RPM de bomba:'); ?>
                                    <?php entero('rpm_bomba', '', "required data-entero='1' inputmode='numeric' placeholder='0000'", 'm', 4); ?>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <?php etiqueta('RPM de agitador:'); ?>
                                    <?php entero('rpm_agitador', '', "required data-entero='1' inputmode='numeric' placeholder='0000'", 'm', 4); ?>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <?php etiqueta('Temperatura:'); ?>
                                    <?php decimal('temperatura', '', "required data-decimales='2' inputmode='decimal' placeholder='0.00'", 'm'); ?>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <?php etiqueta('Presión:'); ?>
                                    <?php decimal('presion', '', "required data-decimales='2' inputmode='decimal' placeholder='0.00'", 'm'); ?>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <?php etiqueta('Potencia:'); ?>
                                    <?php decimal('potencia', '', "required data-decimales='2' inputmode='decimal' placeholder='0.00'", 'm'); ?>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <?php etiqueta('Tiempo de llenado de jarra 1L:'); ?>
                                    <?php decimal('tiempo_llenado_jarra', '', "required data-decimales='2' inputmode='decimal' placeholder='0.00' oninput='calcularFlujo();'", 'm'); ?>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <?php etiqueta('Flujo:'); ?>
                                    <input type="text" name="flujo" id="flujo" class="form-control form-control-sm" readonly value="">
                                    <small class="text-muted">Calculado automáticamente: 1 / tiempo de llenado.</small>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a class="btn btn-outline-secondary btn-sm" href="<?= base_url('slip_production/molienda_slurry') ?>">Cancelar</a>
                            <?php submit('btnGuardar', 'Guardar', "title='Guardar Molienda NETZSCH'", 'm'); ?>
                        </div>
                    </div>
                </div>
            <?php finFomulario(); ?>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const urlMoliendaIndex = <?= json_encode(base_url('slip_production/molienda_slurry')) ?>;
        const lotesActivos = <?= $lotesJson ?>;

        function entero(input) {
            input.value = input.value.replace(/[^\d]/g, '');
        }

        function decimal(input) {
            let valor = input.value.replace(',', '.').replace(/[^\d.]/g, '');

            if (valor.startsWith('.')) {
                valor = '0' + valor;
            }

            const maxDecimales = parseInt(input.dataset.decimales || '2', 10);
            const partes = valor.split('.');
            const enteros = (partes.shift() || '').replace(/\./g, '');
            let decimales = partes.join('').slice(0, maxDecimales);
            input.value = valor.includes('.') ? enteros + '.' + decimales : enteros;
        }

        function RecorrerForm(formulario) {
            const form = document.getElementById(formulario);
            const requeridos = form.querySelectorAll('[required]');
            let pendientes = 0;

            requeridos.forEach(function (item) {
                item.classList.remove('is-invalid');

                if (item.value.trim().length === 0) {
                    item.classList.add('is-invalid');
                    pendientes++;
                }
            });

            if (pendientes > 0) {
                form.querySelector('.is-invalid')?.focus();
            }

            return pendientes === 0;
        }

        function cargarLotes() {
            const body = document.getElementById('body');
            const select = document.getElementById('lote_slurry_id');
            const ayuda = document.getElementById('loteAyuda');

            if (!body || !select) {
                return;
            }

            const bodyId = body.value;
            select.innerHTML = '<option value="">-- SELECCIONE --</option>';
            select.classList.remove('is-invalid');

            if (!bodyId) {
                select.disabled = true;
                ayuda.textContent = 'Seleccione un BODY para ver sus lotes ACTIVO.';
                return;
            }

            const filtrados = lotesActivos.filter(function (lote) {
                return String(lote.body_id) === String(bodyId);
            });

            if (filtrados.length === 0) {
                select.disabled = true;
                ayuda.textContent = 'No hay lotes ACTIVO para el BODY seleccionado.';
                return;
            }

            filtrados.forEach(function (lote) {
                const option = document.createElement('option');
                option.value = lote.id;
                option.textContent = lote.lote_slurry;
                select.appendChild(option);
            });

            select.disabled = false;
            ayuda.textContent = filtrados.length + ' lote(s) ACTIVO disponible(s).';
        }

        function calcularFlujo() {
            const tiempoInput = document.getElementById('tiempo_llenado_jarra');
            const flujoInput = document.getElementById('flujo');

            if (!tiempoInput || !flujoInput) {
                return;
            }

            const tiempo = parseFloat(tiempoInput.value.replace(',', '.'));
            flujoInput.value = (isFinite(tiempo) && tiempo > 0) ? (1 / tiempo).toFixed(8) : '';
        }

        function validarFormulario() {
            const form = document.getElementById('formMoliendaNetzsch');

            if (!RecorrerForm('formMoliendaNetzsch')) {
                return false;
            }

            let valido = true;

            form.querySelectorAll('[data-decimales]').forEach(function (input) {
                const maxDecimales = parseInt(input.dataset.decimales, 10);
                const patron = new RegExp('^\\d+(\\.\\d{1,' + maxDecimales + '})?$');
                const valor = input.value.trim();
                const correcto = patron.test(valor);

                input.classList.toggle('is-invalid', !correcto);

                if (!correcto) {
                    valido = false;
                }
            });

            form.querySelectorAll('[data-entero]').forEach(function (input) {
                const valor = input.value.trim();
                const correcto = /^\d{1,4}$/.test(valor);

                input.classList.toggle('is-invalid', !correcto);

                if (!correcto) {
                    valido = false;
                }
            });

            const tiempo = document.getElementById('tiempo_llenado_jarra');

            if (tiempo && (!isFinite(parseFloat(tiempo.value.replace(',', '.'))) || parseFloat(tiempo.value.replace(',', '.')) <= 0)) {
                tiempo.classList.add('is-invalid');
                valido = false;
            }

            return valido;
        }

        function mostrarError(mensaje) {
            const alerta = document.getElementById('mensajeError');
            alerta.textContent = mensaje;
            alerta.classList.remove('d-none');
            alerta.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        function mostrarExito(mensaje) {
            const alerta = document.getElementById('mensajeExito');
            alerta.textContent = mensaje;
            alerta.classList.remove('d-none');
            alerta.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        document.getElementById('body').addEventListener('change', cargarLotes);

        document.getElementById('formMoliendaNetzsch').addEventListener('submit', async function (event) {
            event.preventDefault();

            document.getElementById('mensajeError').classList.add('d-none');
            document.getElementById('mensajeExito').classList.add('d-none');

            if (!validarFormulario()) {
                mostrarError('Revise los campos marcados. Los PSA aceptan hasta 4 decimales y el resto hasta 2 decimales.');
                return;
            }

            const botonGuardar = document.getElementById('btnGuardar');
            botonGuardar.disabled = true;

            try {
                const response = await fetch(this.action, {
                    method: 'POST',
                    body: new FormData(this),
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                });

                const texto = await response.text();
                let data;

                try {
                    data = JSON.parse(texto);
                } catch (error) {
                    throw new Error('Respuesta inesperada del servidor.');
                }

                if (!data.success) {
                    throw new Error(data.message || 'No se pudo guardar la molienda.');
                }

                mostrarExito(data.message || 'Molienda guardada.');
                window.setTimeout(function () {
                    window.location.href = urlMoliendaIndex + '?success=1';
                }, 900);
            } catch (error) {
                mostrarError(error.message);
                botonGuardar.disabled = false;
            }
        });

        document.querySelectorAll('[data-decimales]').forEach(function (input) {
            input.addEventListener('input', function () {
                decimal(input);

                if (input.id === 'tiempo_llenado_jarra') {
                    calcularFlujo();
                }
            });
        });

        document.querySelectorAll('[data-entero]').forEach(function (input) {
            input.addEventListener('input', function () {
                entero(input);
            });
        });

        cargarLotes();
        calcularFlujo();
    </script>
</body>
</html>
