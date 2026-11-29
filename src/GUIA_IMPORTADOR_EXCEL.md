# Guía de Replicación: Módulo de Importación de Excel en CodeIgniter 4

Esta guía detalla paso a paso cómo replicar el módulo de carga y procesamiento de archivos Excel (.xlsx / .xls) hacia MySQL en una arquitectura modular de CodeIgniter 4.

> **Nota de Arquitectura:** Asumimos que `phpoffice/phpspreadsheet` ya está instalado en el proyecto. La lógica de lectura del binario se aísla en una capa de **Servicio** (`Service`) para no sobrecargar el controlador (Principio de Responsabilidad Única - SRP) y la inserción se ejecuta bajo una **transacción de base de datos** para garantizar atomicidad.

---

## 1. Estructura de Carpetas

Dentro del directorio `modulos/` de tu proyecto, creá la carpeta de tu nuevo módulo (ejemplo: `TuModulo`):

```text
modulos/TuModulo/
├── Controllers/
│   └── TuModuloController.php
├── Models/
│   └── TuModuloModel.php
├── Routes/
│   └── tu_modulo_routes.php
├── Services/
│   └── ExcelImportService.php
└── Vistas/
    └── index.php
```

---

## 2. Definición de Rutas

Creá el archivo `modulos/TuModulo/Routes/tu_modulo_routes.php`.

```php
<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('tu-modulo', '\Modulos\TuModulo\Controllers\TuModuloController::index');
$routes->post('tu-modulo/procesar', '\Modulos\TuModulo\Controllers\TuModuloController::procesar');
```

---

## 3. Capa de Datos: Modelo

Creá el archivo `modulos/TuModulo/Models/TuModuloModel.php`.

```php
<?php

namespace Modulos\TuModulo\Models;

use CodeIgniter\Model;

class TuModuloModel extends Model
{
    // 1. Nombre de la tabla destino en MySQL
    protected $table = 'nombre_de_tu_tabla';

    // 2. Clave primaria
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $protectFields = true;

    // 3. Lista blanca de columnas permitidas para inserción
    protected $allowedFields = [
        'columna_1',
        'columna_2',
        'columna_3',
    ];

    // Opcional: si la tabla usa timestamps automáticos
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Inserta un lote de registros asegurando que solo pasen los campos permitidos.
     *
     * @param array<int, array<string, mixed>> $registros
     * @return int Cantidad de registros insertados
     */
    public function insertarLote(array $registros): int
    {
        if (empty($registros)) {
            return 0;
        }

        $camposPermitidos = array_flip($this->allowedFields);
        $registrosFiltrados = [];

        foreach ($registros as $fila) {
            $registrosFiltrados[] = array_intersect_key($fila, $camposPermitidos);
        }

        return (int) $this->insertBatch($registrosFiltrados);
    }
}
```

---

## 4. Capa de Negocio: Servicio de Importación

Creá el archivo `modulos/TuModulo/Services/ExcelImportService.php`. Este servicio abre el archivo Excel con `PhpOffice\PhpSpreadsheet\IOFactory` y mapea las columnas al formato esperado por el modelo.

```php
<?php

namespace Modulos\TuModulo\Services;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use RuntimeException;
use Throwable;

class ExcelImportService
{
    /**
     * Diccionario de mapeo: Columna Excel => Campo en BD
     * Modificá esta lista según la estructura de tu archivo Excel.
     */
    protected array $columnMapping = [
        'A' => 'columna_1',
        'B' => 'columna_2',
        'C' => 'columna_3',
    ];

    /**
     * Fila en la que comienzan los datos reales (omitiendo encabezados).
     */
    protected int $startRow = 2;

    public function __construct(array $columnMapping = [], int $startRow = 2)
    {
        if (! empty($columnMapping)) {
            $this->columnMapping = $columnMapping;
        }
        $this->startRow = $startRow;
    }

    /**
     * Parsea el archivo Excel y devuelve un arreglo estructurado.
     */
    public function parseFile(string $filePath): array
    {
        if (! is_file($filePath) || ! is_readable($filePath)) {
            throw new RuntimeException("El archivo temporal no existe o no tiene permisos de lectura: {$filePath}");
        }

        try {
            $reader = IOFactory::createReaderForFile($filePath);
            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load($filePath);
            $sheet = $spreadsheet->getActiveSheet();
        } catch (Throwable $e) {
            throw new RuntimeException("Error al parsear el archivo Excel: " . $e->getMessage(), 0, $e);
        }

        $highestRow = $sheet->getHighestRow();
        $registros = [];
        $errores = [];

        for ($row = $this->startRow; $row <= $highestRow; $row++) {
            $filaDatos = [];
            $filaVacia = true;

            foreach ($this->columnMapping as $colLetter => $dbField) {
                $valor = $sheet->getCell("{$colLetter}{$row}")->getValue();

                if ($valor !== null && trim((string) $valor) !== '') {
                    $filaVacia = false;
                }

                $filaDatos[$dbField] = is_string($valor) ? trim($valor) : $valor;
            }

            // Omitir filas completamente vacías al final de la hoja
            if ($filaVacia) {
                continue;
            }

            $registros[] = $filaDatos;
        }

        return [
            'success'    => true,
            'data'       => $registros,
            'total_rows' => count($registros),
            'errors'     => $errores,
        ];
    }
}
```

---

## 5. Capa de Control: Controlador

Creá el archivo `modulos/TuModulo/Controllers/TuModuloController.php`. Extiende de `BaseModuloController` para heredar la resolución de vistas del módulo.

```php
<?php

namespace Modulos\TuModulo\Controllers;

use Modulos\Shared\Controllers\BaseModuloController;
use Modulos\TuModulo\Models\TuModuloModel;
use Modulos\TuModulo\Services\ExcelImportService;
use Throwable;

class TuModuloController extends BaseModuloController
{
    public function index()
    {
        $session = session();

        $html = $this->renderView('index', [
            'success' => $session->getFlashdata('success'),
            'error'   => $session->getFlashdata('error'),
        ]);

        return $this->response->setBody($html);
    }

    public function procesar()
    {
        // 1. Reglas de validación para el archivo subido
        $validationRule = [
            'archivo_excel' => [
                'label' => 'Archivo Excel',
                'rules' => [
                    'uploaded[archivo_excel]',
                    'ext_in[archivo_excel,xlsx,xls]',
                    'max_size[archivo_excel,10240]', // 10MB máximo
                ],
                'errors' => [
                    'uploaded' => 'Por favor, seleccione un archivo de Excel para subir.',
                    'ext_in'   => 'El archivo seleccionado debe tener extensión .xlsx o .xls.',
                    'max_size' => 'El tamaño del archivo no puede superar los 10 MB.',
                ],
            ],
        ];

        if (! $this->validate($validationRule)) {
            $errorMsg = implode('<br>', $this->validator->getErrors());
            return redirect()->back()->with('error', $errorMsg)->withInput();
        }

        $file = $this->request->getFile('archivo_excel');

        if (! $file->isValid() || $file->hasMoved()) {
            return redirect()->back()->with('error', 'El archivo no es válido o ya fue procesado.');
        }

        // 2. Extraer datos con el Servicio
        $service = new ExcelImportService();
        $model   = new TuModuloModel();
        $db      = \Config\Database::connect();

        try {
            $parseResult = $service->parseFile($file->getTempName());
            $registros   = $parseResult['data'];

            if (empty($registros)) {
                return redirect()->back()->with('error', 'El archivo Excel no contiene filas de datos para procesar.');
            }

            // 3. Persistencia atómica mediante Transacción de BD
            $db->transBegin();

            $totalInsertados = $model->insertarLote($registros);

            if ($db->transStatus() === false) {
                $db->transRollback();
                return redirect()->back()->with('error', 'Ocurrió un error al guardar los registros en la base de datos.');
            }

            $db->transCommit();

            return redirect()->back()->with('success', "¡Importación completada! Se insertaron {$totalInsertados} registros.");

        } catch (Throwable $e) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Error en el procesamiento: ' . $e->getMessage());
        }
    }
}
```

---

## 6. Capa de Presentación: Vista

Creá el archivo `modulos/TuModulo/Vistas/index.php`.

```php
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Importador de Excel</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f8fafc; color: #1e293b; padding: 2rem; }
        .card { max-width: 600px; margin: 0 auto; background: #fff; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        h1 { margin-top: 0; font-size: 1.5rem; }
        .alert { padding: 1rem; border-radius: 6px; margin-bottom: 1.5rem; }
        .alert-success { background: #dcfce7; color: #166534; }
        .alert-error { background: #fee2e2; color: #991b1b; }
        .form-group { margin-bottom: 1.5rem; }
        label { display: block; font-weight: 600; margin-bottom: 0.5rem; }
        input[type="file"] { display: block; width: 100%; padding: 0.5rem; border: 1px solid #cbd5e1; border-radius: 6px; }
        .btn { background: #4f46e5; color: #fff; border: none; padding: 0.75rem 1.5rem; font-weight: 600; border-radius: 6px; cursor: pointer; }
        .btn:hover { background: #4338ca; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Importar Archivo Excel</h1>

        <?php if (! empty($success)): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <?php if (! empty($error)): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>

        <form action="<?= base_url('tu-modulo/procesar') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="archivo_excel">Seleccionar archivo Excel (.xlsx, .xls):</label>
                <input type="file" name="archivo_excel" id="archivo_excel" accept=".xlsx, .xls" required>
            </div>

            <button type="submit" class="btn">Subir y Procesar</button>
        </form>
    </div>
</body>
</html>
```

---

## 7. Checklist para cuando tengas tu archivo Excel

Cuando tu cliente o equipo te entregue el archivo final, solo tenés que hacer estos 2 ajustes:

1. **En `TuModuloModel.php`**:
   - Ajustar `$table` con el nombre de tu tabla en MySQL.
   - Ajustar `$allowedFields` con los nombres exactos de las columnas en tu base de datos.

2. **En `ExcelImportService.php`**:
   - Ajustar `$columnMapping`: vinculá la letra de columna del Excel (`'A'`, `'B'`, `'C'`, etc.) con el nombre del campo en tu tabla.
   - Ajustar `$startRow`: si tu Excel tiene títulos y cabeceras en las primeras 2 filas, poné `$startRow = 3`.
