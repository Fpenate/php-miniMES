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
    <title><?= esc($titulo ?? 'Slip Production') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-3">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= base_url('slip_production') ?>">Slip Production</a>
            <div class="navbar-nav">
                <a class="nav-link" href="<?= base_url('slip_production/cargado_de_slurry_index') ?>">Cargado</a>
                <a class="nav-link" href="<?= base_url('slip_production/molienda_de_slurry_netzsch_index') ?>">NETZSCH</a>
                <a class="nav-link" href="<?= base_url('slip_production/molienda_de_slurry_sweco_index') ?>">SWECO</a>
                <a class="nav-link" href="<?= base_url('slip_production/resultados_psa_index') ?>">PSA</a>
                <a class="nav-link" href="<?= base_url('slip_production/lotes_slip_filtrado_olla_index') ?>">Filtrado</a>
                <a class="nav-link" href="<?= base_url('slip_production/ajuste_slurry_index') ?>">Ajuste</a>
                <a class="nav-link" href="<?= base_url('slip_production/combinados_index') ?>">Combinados</a>
                <a class="nav-link" href="<?= base_url('slip_production/binder_index') ?>">Binder</a>
                <a class="nav-link" href="<?= base_url('slip_production/calidad_final_index') ?>">Calidad Final</a>
                <a class="nav-link" href="<?= base_url('slip_production/retrabajo_index') ?>">Retrabajo</a>
                <a class="nav-link" href="<?= base_url('slip_production/ajuste_retrabajo_index') ?>">Ajuste Retrabajo</a>
                <a class="nav-link" href="<?= base_url('slip_production/lotes_zephrym_index') ?>">Zephrym</a>
            </div>
        </div>
    </nav>
    <main class="container-fluid py-3">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Modal iframe (requerido por mostrarFrame) -->
    <div class="modal fade" id="capaIframeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?= esc($titulo ?? '') ?></h5>
                    <button type="button" id="btnCerrarModal" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body p-0">
                    <iframe id="frameModal" style="width:100%;border:0;height:500px"></iframe>
                </div>
                <div class="modal-footer">
                    <button type="button" id="btnCloseModal" class="btn btn-secondary">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <script>window.APP_BASE_URL = '<?= base_url() ?>';</script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('js/funciones.js') ?>"></script>
</body>
</html>