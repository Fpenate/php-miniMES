<?php

helper('funciones');
helper('campos');
helper('url');

$guardado = $guardado ?? false;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($titulo ?? 'Cargado de Slurry') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <main class="container py-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h3 mb-1">Cargado de Slurry</h1>
                <p class="text-muted mb-0">Registro de lotes de slurry para producción.</p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <?php boton(
                    'nuevo_cargado_slurry',
                    'Nuevo Cargado de Slurry',
                    "title='Nuevo Cargado de Slurry' onclick='window.location.href=\"" . base_url('slip_production/new_cargado_slurry_form') . "\"'"
                ); ?>
                <a class="btn btn-outline-secondary btn-sm" href="<?= base_url('slip_production/molienda_slurry') ?>">
                    <i class="bi bi-gear-wide-connected"></i> Molienda de Slurry
                </a>
            </div>
        </div>

        <?php if ($guardado): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Registro guardado correctamente.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        <?php endif; ?>

        <?php $lotes = $lotes ?? []; ?>

        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h2 class="h5 mb-0">Registros guardados</h2>
                <span class="badge text-bg-secondary"><?= count($lotes) ?> registro(s)</span>
            </div>

            <div class="card-body p-0">
                <?php if (empty($lotes)): ?>
                    <p class="text-muted text-center py-4 mb-0">No hay registros guardados todavía.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm table-striped table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Lote slurry</th>
                                    <th>Body</th>
                                    <th>Generación</th>
                                    <th>Lote BCPM</th>
                                    <th>Lote Zephrym</th>
                                    <th>Cerámica</th>
                                    <th>Glas frit</th>
                                    <th>Y2O3</th>
                                    <th>BaCO3</th>
                                    <th>MgO</th>
                                    <th>MnCO3</th>
                                    <th>Estado</th>
                                    <th>Fecha</th>
                                    <th>Turno</th>
                                    <th>Usuario</th>
                                    <th>Badge</th>
                                    <th>Creado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($lotes as $lote): ?>
                                    <tr>
                                        <td class="text-nowrap"><?= esc($lote['id'] ?? '') ?></td>
                                        <td class="text-nowrap"><?= esc($lote['lote_slurry'] ?? '') ?></td>
                                        <td class="text-nowrap"><?= esc($lote['body'] ?? '') ?></td>
                                        <td class="text-nowrap"><?= esc($lote['generacion'] ?? '') ?></td>
                                        <td class="text-nowrap"><?= esc($lote['lote_bcpm'] ?? '') ?></td>
                                        <td class="text-nowrap"><?= esc($lote['lote_zephrym'] ?? '') ?></td>
                                        <td><?= esc($lote['lotes_ceramica'] ?? '') ?></td>
                                        <td><?= esc($lote['lotes_glasfrit'] ?? '') ?></td>
                                        <td class="text-nowrap"><?= esc($lote['lote_y2o3'] ?? '') ?></td>
                                        <td class="text-nowrap"><?= esc($lote['lote_baco3'] ?? '') ?></td>
                                        <td class="text-nowrap"><?= esc($lote['lote_mgo'] ?? '') ?></td>
                                        <td class="text-nowrap"><?= esc($lote['lote_mnco3'] ?? '') ?></td>
                                        <td class="text-nowrap">
                                            <span class="badge text-bg-success"><?= esc($lote['estado'] ?? '') ?></span>
                                        </td>
                                        <td class="text-nowrap">
                                            <?= !empty($lote['fecha']) ? esc(date('d/m/Y', strtotime($lote['fecha']))) : '' ?>
                                        </td>
                                        <td class="text-nowrap"><?= esc($lote['turno'] ?? '') ?></td>
                                        <td class="text-nowrap"><?= esc(($lote['usuario'] ?? '') ?: '—') ?></td>
                                        <td class="text-nowrap"><?= esc(($lote['badge'] ?? '') ?: '—') ?></td>
                                        <td class="text-nowrap">
                                            <?= !empty($lote['create_at']) ? esc(date('d/m/Y H:i', strtotime($lote['create_at']))) : '' ?>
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
