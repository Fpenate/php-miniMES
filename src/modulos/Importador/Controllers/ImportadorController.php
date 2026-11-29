<?php

namespace Modulos\Importador\Controllers;

use Config\Database;
use Modulos\Importador\Models\ImportadorModel;
use Modulos\Importador\Services\ExcelImportService;
use Modulos\Shared\Controllers\BaseModuloController;

/**
 * Controlador principal del Módulo Importador.
 *
 * Gestiona el flujo completo de importación en un solo paso:
 * 1. Muestra la interfaz con la configuración activa del mapeo y la tabla destino.
 * 2. Valida y procesa el archivo Excel subido mediante ExcelImportService.
 * 3. Ejecuta la inserción masiva en la base de datos protegida por transacciones.
 */
class ImportadorController extends BaseModuloController
{
    /**
     * Helpers necesarios para el controlador y vistas.
     */
    protected $helpers = ['form', 'url'];

    /**
     * Muestra la interfaz de usuario para subir y procesar el archivo Excel.
     */
    public function index()
    {
        $service = new ExcelImportService();
        $model   = new ImportadorModel();

        $data = [
            'tablaDestino'     => $model->getTable(),
            'camposPermitidos' => $model->getAllowedFields(),
            'mapeoColumnas'    => $service->getColumnMapping(),
            'filaInicio'       => $service->getStartRow(),
            'flashSuccess'     => session()->getFlashdata('success'),
            'flashError'       => session()->getFlashdata('error'),
            'flashErrors'      => session()->getFlashdata('errors') ?? [],
        ];

        $html = $this->renderView('index', $data);

        return $this->response->setBody($html);
    }

    /**
     * Valida el archivo subido, lo procesa y persiste los registros dentro de una transacción.
     */
    public function procesar()
    {
        // 1. Reglas de validación para el archivo subido
        $rules = [
            'archivo_excel' => [
                'label'  => 'Archivo Excel',
                'rules'  => 'uploaded[archivo_excel]|ext_in[archivo_excel,xlsx,xls]|max_size[archivo_excel,10240]',
                'errors' => [
                    'uploaded' => 'Debe seleccionar un archivo Excel para procesar.',
                    'ext_in'   => 'El archivo seleccionado debe ser una hoja de cálculo válida (.xlsx o .xls).',
                    'max_size' => 'El tamaño del archivo no puede exceder los 10 MB.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('/importador')
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // 2. Verificación de archivo
        $file = $this->request->getFile('archivo_excel');

        if (! $file || ! $file->isValid()) {
            $errorMsg = $file ? $file->getErrorString() : 'No se recibió ningún archivo.';
            return redirect()->to('/importador')->with('error', $errorMsg);
        }

        // 3. Procesamiento y parseo con ExcelImportService
        $service  = new ExcelImportService();
        $tempPath = $file->getTempName();

        $resultadoParseo = $service->parse($tempPath);

        if (! $resultadoParseo['success']) {
            return redirect()->to('/importador')
                ->with('errors', $resultadoParseo['errors']);
        }

        $registros = $resultadoParseo['data'];

        if (empty($registros)) {
            return redirect()->to('/importador')
                ->with('error', 'El archivo no contiene registros válidos para importar.');
        }

        // 4. Inserción en base de datos envuelta en transacción
        $model = new ImportadorModel();
        $db    = Database::connect();

        $db->transBegin();

        try {
            $insertados = $model->insertarLote($registros);

            if ($db->transStatus() === false) {
                $db->transRollback();
                return redirect()->to('/importador')
                    ->with('error', 'Ocurrió un error en la base de datos durante la transacción de importación.');
            }

            $db->transCommit();

            return redirect()->to('/importador')->with(
                'success',
                sprintf(
                    '¡Importación completada con éxito! Se insertaron %d registros en la tabla "%s".',
                    $insertados,
                    $model->getTable()
                )
            );
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', '[ImportadorController::procesar] Error en importación: ' . $e->getMessage());

            return redirect()->to('/importador')->with(
                'error',
                'Ocurrió un error al persistir los datos: ' . $e->getMessage()
            );
        }
    }

    /**
     * Permite descargar la plantilla de ejemplo en formato .xlsx.
     */
    public function descargarPlantilla()
    {
        $plantillaPath = WRITEPATH . 'plantilla_ejemplo.xlsx';

        if (! is_file($plantillaPath)) {
            return redirect()->to('/importador')->with(
                'error',
                'La plantilla de ejemplo no se encuentra en el servidor.'
            );
        }

        return $this->response->download($plantillaPath, null)
            ->setFileName('plantilla_ejemplo.xlsx');
    }
}
