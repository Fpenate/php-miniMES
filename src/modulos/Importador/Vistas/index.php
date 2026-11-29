<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Módulo Importador de Excel</title>

    <style>
        :root {
            --bg-page: #f8fafc;
            --bg-card: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --success-bg: #ecfdf5;
            --success-text: #065f46;
            --success-border: #a7f3d0;
            --error-bg: #fef2f2;
            --error-text: #991b1b;
            --error-border: #fecaca;
            --code-bg: #f1f5f9;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--bg-page);
            color: var(--text-main);
            margin: 0;
            padding: 2rem 1rem;
            line-height: 1.5;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        .card {
            background: var(--bg-card);
            border-radius: 10px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.08), 0 2px 4px -2px rgba(0, 0, 0, 0.06);
            padding: 2rem;
            margin-bottom: 2rem;
            border: 1px solid var(--border-color);
        }

        header h1 {
            margin: 0 0 0.5rem 0;
            font-size: 1.75rem;
            color: var(--text-main);
        }

        header p {
            margin: 0 0 1.5rem 0;
            color: var(--text-muted);
            font-size: 1rem;
        }

        /* Alertas */
        .alert {
            padding: 1rem 1.25rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
        }

        .alert-success {
            background-color: var(--success-bg);
            color: var(--success-text);
            border: 1px solid var(--success-border);
        }

        .alert-error {
            background-color: var(--error-bg);
            color: var(--error-text);
            border: 1px solid var(--error-border);
        }

        .alert ul {
            margin: 0.5rem 0 0 1.25rem;
            padding: 0;
        }

        /* Formulario de carga */
        .upload-zone {
            border: 2px dashed #cbd5e1;
            border-radius: 8px;
            padding: 2rem 1.5rem;
            text-align: center;
            background-color: #fafbfc;
            transition: border-color 0.2s;
            margin-bottom: 1.5rem;
        }

        .upload-zone:hover {
            border-color: var(--primary);
        }

        .upload-icon {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            color: var(--primary);
        }

        .file-input {
            display: block;
            margin: 0.75rem auto;
            font-size: 0.95rem;
            color: var(--text-muted);
            cursor: pointer;
        }

        .file-hints {
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-top: 0.5rem;
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            align-items: center;
            margin-top: 1.5rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            font-size: 0.95rem;
            font-weight: 600;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.2s, transform 0.1s;
        }

        .btn:active {
            transform: scale(0.98);
        }

        .btn-primary {
            background-color: var(--primary);
            color: #ffffff;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
        }

        .btn-secondary {
            background-color: #f1f5f9;
            color: #334155;
            border: 1px solid var(--border-color);
        }

        .btn-secondary:hover {
            background-color: #e2e8f0;
        }

        /* Tablas y configuración */
        h2 {
            font-size: 1.25rem;
            margin-top: 0;
            margin-bottom: 1rem;
            color: var(--text-main);
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 0.5rem;
        }

        .badge {
            display: inline-block;
            padding: 0.25rem 0.65rem;
            font-size: 0.8rem;
            font-weight: 600;
            border-radius: 9999px;
            background-color: #e0f2fe;
            color: #0369a1;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 0.75rem;
            margin-bottom: 1.5rem;
        }

        th, td {
            text-align: left;
            padding: 0.65rem 0.75rem;
            border-bottom: 1px solid var(--border-color);
            font-size: 0.9rem;
        }

        th {
            background-color: #f8fafc;
            color: var(--text-muted);
            font-weight: 600;
        }

        code {
            background-color: var(--code-bg);
            padding: 0.15rem 0.4rem;
            border-radius: 4px;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.875em;
            color: #0f172a;
        }

        pre {
            background-color: var(--code-bg);
            padding: 1rem;
            border-radius: 6px;
            overflow-x: auto;
            font-size: 0.85rem;
            color: #1e293b;
            border: 1px solid var(--border-color);
        }

        .instructions-list {
            padding-left: 1.25rem;
            color: #334155;
            font-size: 0.95rem;
        }

        .instructions-list li {
            margin-bottom: 0.75rem;
        }

        @media (max-width: 600px) {
            body {
                padding: 1rem 0.5rem;
            }

            .card {
                padding: 1.25rem;
            }

            .form-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .btn {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Tarjeta principal de Carga -->
        <main class="card">
            <header>
                <h1>Módulo Importador de Excel</h1>
                <p>Carga directa y procesamiento en un solo paso hacia la base de datos MySQL.</p>
            </header>

            <!-- Alerta de Éxito -->
            <?php if (! empty($flashSuccess)): ?>
                <div class="alert alert-success" role="alert">
                    <strong>✓ Éxito:</strong> <?= esc($flashSuccess) ?>
                </div>
            <?php endif; ?>

            <!-- Alerta de Error Simple -->
            <?php if (! empty($flashError)): ?>
                <div class="alert alert-error" role="alert">
                    <strong>✗ Error:</strong> <?= esc($flashError) ?>
                </div>
            <?php endif; ?>

            <!-- Alerta de Lista de Errores -->
            <?php if (! empty($flashErrors)): ?>
                <div class="alert alert-error" role="alert">
                    <strong>✗ Se encontraron los siguientes errores:</strong>
                    <ul>
                        <?php foreach ($flashErrors as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- Formulario de Importación -->
            <form action="<?= site_url('importador/procesar') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="upload-zone">
                    <div class="upload-icon">📊</div>
                    <label for="archivo_excel" style="font-weight: 600; display: block; margin-bottom: 0.5rem;">
                        Selecciona el archivo Excel a importar
                    </label>
                    <input type="file" id="archivo_excel" name="archivo_excel" class="file-input" accept=".xlsx, .xls" required>
                    <div class="file-hints">
                        Formatos aceptados: <strong>.xlsx, .xls</strong> (Tamaño máximo: 10 MB)
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <span>⬆</span> Subir y Procesar
                    </button>
                    <a href="<?= site_url('importador/plantilla') ?>" class="btn btn-secondary">
                        <span>📥</span> Descargar Plantilla de Ejemplo (.xlsx)
                    </a>
                </div>
            </form>
        </main>

        <!-- Tarjeta de Configuración Activa -->
        <section class="card">
            <h2>Configuración Activa de Importación</h2>
            <p style="font-size: 0.95rem; color: var(--text-muted); margin-bottom: 1rem;">
                Estado actual del mapeo y destino configurados en el código:
            </p>

            <div style="display: flex; gap: 1.5rem; flex-wrap: wrap; margin-bottom: 1.25rem;">
                <div>
                    <strong>Tabla destino:</strong>
                    <span class="badge"><?= esc($tablaDestino) ?></span>
                </div>
                <div>
                    <strong>Fila inicial de lectura:</strong>
                    <span class="badge">Fila <?= (int) $filaInicio ?> (encabezados en fila <?= max(1, (int)$filaInicio - 1) ?>)</span>
                </div>
            </div>

            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Columna en Excel</th>
                            <th>Campo Destino en Base de Datos</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($mapeoColumnas as $columnaExcel => $campoBd): ?>
                            <tr>
                                <td><strong>Columna <?= esc($columnaExcel) ?></strong></td>
                                <td><code><?= esc($campoBd) ?></code></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Tarjeta de Instrucciones para Personalización -->
        <section class="card">
            <h2>¿Cómo adaptar este importador a otra tabla o estructura?</h2>
            <ol class="instructions-list">
                <li>
                    <strong>Cambiar la tabla y columnas permitidas:</strong><br>
                    Edita el archivo <code>modulos/Importador/Models/ImportadorModel.php</code>:<br>
                    <pre><code>protected $table = 'tu_tabla';
protected $allowedFields = ['columna_1', 'columna_2', 'columna_3'];</code></pre>
                </li>
                <li>
                    <strong>Ajustar el mapeo de columnas y fila inicial:</strong><br>
                    Edita el archivo <code>modulos/Importador/Services/ExcelImportService.php</code>:<br>
                    <pre><code>protected array $columnMapping = [
    'A' => 'columna_1',
    'B' => 'columna_2',
    'C' => 'columna_3',
];
protected int $startRow = 2; // Fila donde inician los datos</code></pre>
                </li>
                <li>
                    <strong>Descargar la plantilla de prueba:</strong><br>
                    Puedes usar el botón <em>"Descargar Plantilla de Ejemplo"</em> superior o abrir <code>writable/plantilla_ejemplo.xlsx</code> para probar de inmediato el flujo de importación.
                </li>
            </ol>
        </section>
    </div>
</body>
</html>
