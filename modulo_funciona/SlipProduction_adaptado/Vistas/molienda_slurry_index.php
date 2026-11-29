<?php

helper('funciones');
helper('campos');
helper('url');

$guardado  = $guardado ?? false;
$moliendas = $moliendas ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($titulo ?? 'Molienda de Slurry') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        .slip-menu-card { height: 100%; }
    </style>
</head>
<body class="bg-light">
    <main class="container py-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h3 mb-1">Molienda de Slurry</h1>
                <p class="text-muted mb-0">Seleccione el tipo de molino para registrar la molienda.</p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-outline-secondary" href="<?= base_url('slip_production/cargado_de_slurry_index') ?>">
                    <i class="bi bi-arrow-left"></i> Cargado de Slurry
                </a>
                <a class="btn btn-primary" href="<?= base_url('slip_production/molienda_netzsch_form') ?>">
                    <i class="bi bi-plus-lg"></i> Nueva Molienda NETZSCH
                </a>
            </div>
        </div>

        <?php if ($guardado): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Molienda registrada correctamente.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        <?php endif; ?>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="card shadow-sm slip-menu-card">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="badge text-bg-primary">NETZSCH</span>
                            <h2 class="h5 mb-0">Molino NETZSCH</h2>
                        </div>
                        <p class="text-muted">
                            Registro de PSA inicial, LOI, RPM, temperatura, presión, potencia,
                            tiempo de llenado de jarra y flujo calculado.
                        </p>
                        <a class="btn btn-primary" href="<?= base_url('slip_production/molienda_netzsch_form') ?>">
                            Abrir formulario NETZSCH
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm slip-menu-card">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="badge text-bg-secondary">SWECO</span>
                            <h2 class="h5 mb-0">Molino SWECO</h2>
                        </div>
                        <p class="text-muted">
                            Formulario disponible en una próxima etapa del proceso.
                        </p>
                        <button type="button" class="btn btn-outline-secondary" disabled>Próximamente</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h2 class="h5 mb-0">Moliendas registradas</h2>
                <span class="badge text-bg-secondary"><?= count($moliendas) ?> registro(s)</span>
            </div>

            <div class="card-body p-0">
                <?php if (empty($moliendas)): ?>
                    <p class="text-muted text-center py-4 mb-0">No hay moliendas registradas todavía.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm table-striped table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Lote slurry</th>
                                    <th>Body</th>
                                    <th>Molino</th>
                                    <th>Fecha</th>
                                    <th>PSA D50</th>
                                    <th>PSA D10</th>
                                    <th>PSA D90</th>
                                    <th>LOI</th>
                                    <th>RPM bomba</th>
                                    <th>RPM agitador</th>
                                    <th>Temperatura</th>
                                    <th>Presión</th>
                                    <th>Potencia</th>
                                    <th>Tiempo jarra</th>
                                    <th>Flujo</th>
                                    <th>Usuario</th>
                                    <th>Badge</th>
                                    <th>Creado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($moliendas as $molienda): ?>
                                    <tr>
                                        <td class="text-nowrap"><?= esc($molienda['id'] ?? '') ?></td>
                                        <td class="text-nowrap"><?= esc($molienda['lote_slurry'] ?? '') ?></td>
                                        <td class="text-nowrap"><?= esc($molienda['body'] ?? '') ?></td>
                                        <td class="text-nowrap">
                                            <span class="badge <?= ($molienda['tipo_molino'] ?? '') === 'NETZSCH' ? 'text-bg-primary' : 'text-bg-info' ?>">
                                                <?= esc($molienda['tipo_molino'] ?? '') ?>
                                            </span>
                                        </td>
                                        <td class="text-nowrap">
                                            <?= !empty($molienda['fecha_inicio']) ? esc(date('d/m/Y', strtotime($molienda['fecha_inicio']))) : '' ?>
                                        </td>
                                        <td class="text-nowrap"><?= esc($molienda['psa_d50_inicial'] ?? '') ?></td>
                                        <td class="text-nowrap"><?= esc($molienda['psa_d10_inicial'] ?? '') ?></td>
                                        <td class="text-nowrap"><?= esc($molienda['psa_d90_inicial'] ?? '') ?></td>
                                        <td class="text-nowrap"><?= esc($molienda['loi_inicial'] ?? '') ?></td>
                                        <td class="text-nowrap"><?= esc($molienda['rpm_bomba'] ?? '') ?></td>
                                        <td class="text-nowrap"><?= esc($molienda['rpm_agitador'] ?? '') ?></td>
                                        <td class="text-nowrap"><?= esc($molienda['temperatura'] ?? '') ?></td>
                                        <td class="text-nowrap"><?= esc($molienda['presion'] ?? '') ?></td>
                                        <td class="text-nowrap"><?= esc($molienda['potencia'] ?? '') ?></td>
                                        <td class="text-nowrap"><?= esc($molienda['tiempo_llenado_jarra'] ?? '') ?></td>
                                        <td class="text-nowrap"><?= esc($molienda['flujo'] ?? '') ?></td>
                                        <td class="text-nowrap"><?= esc(($molienda['usuario'] ?? '') ?: '—') ?></td>
                                        <td class="text-nowrap"><?= esc(($molienda['badge'] ?? '') ?: '—') ?></td>
                                        <td class="text-nowrap">
                                            <?= !empty($molienda['create_at']) ? esc(date('d/m/Y H:i', strtotime($molienda['create_at']))) : '' ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
