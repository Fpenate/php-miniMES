<?php

helper('funciones');
helper('campos');
helper('url');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($titulo ?? 'Nuevo Cargado de Slurry') ?></title>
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
                    <h1 class="h4 mb-1">Nuevo Cargado de Slurry</h1>
                    <p class="text-muted mb-0">Complete los datos del lote.</p>
                </div>
                <a class="btn btn-outline-secondary btn-sm" href="<?= base_url('slip_production/cargado_de_slurry_index') ?>">
                    <i class="bi bi-arrow-left"></i> Volver
                </a>
            </div>

            <div id="mensajeError" class="alert alert-danger d-none" role="alert"></div>
            <div id="mensajeExito" class="alert alert-success d-none" role="alert"></div>

            <?php inicioFormulario(base_url('slip_production/new_cargado_slurry_save'), 'POST', 'formCapturaDataNewCargadoSlurry'); ?>
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <?php etiqueta('BODY:'); ?>
                                    <?php selectAPartirArrayDeResultNormal('body', $body, '', 'required', 'm'); ?>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <?php etiqueta('Generación:'); ?>
                                    <?php entero('generacion', '', "placeholder='Solo números 01-99' required", 'm', 2); ?>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <?php etiqueta('Lote de BCPM:'); ?>
                                    <?php texto('lote_bcpm', '', 'required', 'm'); ?>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <?php etiqueta('Lote de ZEPHRYM:'); ?>
                                    <?php selectAPartirArrayDeResultNormal('lotes_zephrym', $lotes_zephrym, '', 'required', 'm'); ?>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <p class="slip-section-title mb-2">Lotes de cerámica</p>
                        <div class="row g-3 align-items-end">
                            <div class="col-md-9">
                                <div class="form-group" id="camposCeramica">
                                    <?php etiqueta('Lote de cerámica:'); ?>
                                    <?php texto('lotes_ceramica_array[]', '', 'required', 'm'); ?>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <?php boton('agregarLote', 'Agregar lote +', "onclick='agregarCampoCeramica();'", 'm'); ?>
                            </div>
                        </div>

                        <p class="slip-section-title mb-2 mt-4">Lotes de glas frit</p>
                        <div class="row g-3 align-items-end">
                            <div class="col-md-9">
                                <div class="form-group" id="camposGlasfrit">
                                    <?php etiqueta('Lote de glas frit:'); ?>
                                    <?php texto('glas_frit_array[]', '', 'required', 'm'); ?>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <?php boton('agregarGlasFrit', 'Agregar glas frit +', "onclick='agregarCampoGlasFrit();'", 'm'); ?>
                            </div>
                        </div>

                        <hr class="my-4">

                        <p class="slip-section-title mb-2">Otros lotes</p>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <?php etiqueta('Lote de Y2O3:'); ?>
                                    <?php texto('y2O3', '', '', 'm'); ?>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <?php etiqueta('Lote de BaCO3:'); ?>
                                    <?php texto('baco3', '', '', 'm'); ?>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <?php etiqueta('Lote de MgO:'); ?>
                                    <?php texto('mgo', '', '', 'm'); ?>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <?php etiqueta('Lote de MnCO3:'); ?>
                                    <?php texto('mnco3', '', '', 'm'); ?>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a class="btn btn-outline-secondary btn-sm" href="<?= base_url('slip_production/cargado_de_slurry_index') ?>">Cancelar</a>
                            <?php submit('btnGuardar', 'Guardar', "title='Guardar Registro'", 'm'); ?>
                        </div>
                    </div>
                </div>
            <?php finFomulario(); ?>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const urlIndexSlip = <?= json_encode(base_url('slip_production/cargado_de_slurry_index')) ?>;

        function mayusculas(input) {
            input.value = input.value.toUpperCase();
        }

        function entero(input) {
            input.value = input.value.replace(/[^\d]/g, '');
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

        function crearCampoExtra(contenedorId, nombre, placeholder, textoBoton) {
            const contenedor = document.createElement('div');
            contenedor.className = 'd-flex align-items-center gap-2 mt-2';

            const input = document.createElement('input');
            input.type = 'text';
            input.name = nombre;
            input.placeholder = placeholder;
            input.className = 'form-control form-control-sm';
            input.required = true;

            const boton = document.createElement('button');
            boton.type = 'button';
            boton.className = 'btn btn-danger btn-sm';
            boton.innerHTML = 'X';
            boton.title = textoBoton;
            boton.addEventListener('click', function () {
                contenedor.remove();
            });

            contenedor.appendChild(input);
            contenedor.appendChild(boton);
            document.getElementById(contenedorId).appendChild(contenedor);
            input.focus();
        }

        function agregarCampoCeramica() {
            crearCampoExtra('camposCeramica', 'lotes_ceramica_array[]', 'Ingrese lote de cerámica', 'Eliminar lote');
        }

        function agregarCampoGlasFrit() {
            crearCampoExtra('camposGlasfrit', 'glas_frit_array[]', 'Ingrese lote de glas frit', 'Eliminar lote');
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

        document.getElementById('formCapturaDataNewCargadoSlurry').addEventListener('submit', async function (event) {
            event.preventDefault();

            document.getElementById('mensajeError').classList.add('d-none');
            document.getElementById('mensajeExito').classList.add('d-none');

            if (!RecorrerForm('formCapturaDataNewCargadoSlurry')) {
                mostrarError('Favor completar todos los campos obligatorios.');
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
                    throw new Error(data.message || 'No se pudo guardar el registro.');
                }

                mostrarExito(data.message || 'Registro guardado.');
                window.setTimeout(function () {
                    window.location.href = urlIndexSlip + '?success=1';
                }, 900);
            } catch (error) {
                mostrarError(error.message);
                botonGuardar.disabled = false;
            }
        });
    </script>
</body>
</html>
