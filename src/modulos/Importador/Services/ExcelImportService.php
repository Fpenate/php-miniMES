<?php

namespace Modulos\Importador\Services;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

/**
 * Servicio encargado del procesamiento y parseo de archivos Excel (.xlsx, .xls).
 *
 * Responsabilidad única: Leer un archivo de hoja de cálculo y convertirlo
 * en una colección de registros asociativos listos para su persistencia en la base de datos,
 * basándose en un diccionario de mapeo de columnas configurable.
 *
 * GUÍA DE PERSONALIZACIÓN:
 * -------------------------------------------------------------
 * 1. Mapeo de columnas ($columnMapping):
 *    Define la relación entre la letra de columna en Excel ('A', 'B', 'C', ...)
 *    y el nombre del campo correspondiente en la tabla de la base de datos.
 *
 * 2. Fila inicial ($startRow):
 *    Por defecto es 2 para omitir la fila de encabezados (fila 1).
 *    Si su archivo contiene metadatos o encabezados en varias filas, cámbielo aquí.
 */
class ExcelImportService
{
    /**
     * Diccionario de mapeo: Columna Excel => Campo Base de Datos.
     * Configure aquí las columnas de su archivo Excel y a qué campos de la tabla corresponden.
     *
     * @var array<string, string>
     */
    protected array $columnMapping = [
        'A' => 'nombre',
        'B' => 'email',
        'C' => 'activo',
    ];

    /**
     * Fila en la que inician los datos (omitiendo encabezados).
     * Por defecto: 2 (la fila 1 se asume como encabezado de columnas).
     */
    protected int $startRow = 2;

    /**
     * Constructor opcional para sobreescribir la configuración en tiempo de ejecución.
     *
     * @param array<string, string> $columnMapping Mapeo personalizado opcional
     * @param int                   $startRow      Fila inicial opcional (> 0)
     */
    public function __construct(array $columnMapping = [], int $startRow = 0)
    {
        if (! empty($columnMapping)) {
            $this->setColumnMapping($columnMapping);
        }

        if ($startRow > 0) {
            $this->startRow = $startRow;
        }
    }

    /**
     * Parsea un archivo Excel y devuelve un arreglo estructurado con los datos extraídos.
     *
     * @param string $filePath Ruta absoluta o accesible al archivo Excel
     *
     * @return array{
     *     success: bool,
     *     data: list<array<string, mixed>>,
     *     total_rows: int,
     *     errors: list<string>
     * }
     */
    public function parse(string $filePath): array
    {
        // 1. Validación de existencia y legibilidad del archivo
        if (! is_file($filePath) || ! is_readable($filePath)) {
            return [
                'success'    => false,
                'data'       => [],
                'total_rows' => 0,
                'errors'     => ["El archivo no existe o no tiene permisos de lectura: '{$filePath}'."],
            ];
        }

        if (empty($this->columnMapping)) {
            return [
                'success'    => false,
                'data'       => [],
                'total_rows' => 0,
                'errors'     => ['No se ha configurado ningún mapeo de columnas para la importación.'],
            ];
        }

        // 2. Carga y lectura del archivo mediante PhpSpreadsheet
        try {
            /** @var Spreadsheet $spreadsheet */
            $spreadsheet = IOFactory::load($filePath);
            $worksheet   = $spreadsheet->getActiveSheet();
            $highestRow  = (int) $worksheet->getHighestRow();

            // Si el archivo no tiene filas suficientes para llegar a la fila de datos
            if ($highestRow < $this->startRow) {
                $spreadsheet->disconnectWorksheets();
                unset($spreadsheet);

                return [
                    'success'    => false,
                    'data'       => [],
                    'total_rows' => 0,
                    'errors'     => ["El archivo no contiene filas de datos a partir de la fila {$this->startRow}."],
                ];
            }

            $filasParseadas = [];

            // 3. Iteración sobre cada fila a partir de $startRow
            for ($row = $this->startRow; $row <= $highestRow; $row++) {
                $filaDatos   = [];
                $esFilaVacia = true;

                foreach ($this->columnMapping as $columnaExcel => $campoBd) {
                    $letraColumna = strtoupper(trim($columnaExcel));
                    $coordenada   = $letraColumna . $row;

                    $celda = $worksheet->getCell($coordenada);

                    // Obtención de valor calculado (evaluando fórmulas de forma segura)
                    try {
                        $valor = $celda->getCalculatedValue();
                    } catch (\Throwable) {
                        $valor = $celda->getValue();
                    }

                    // Limpieza y formateo básico
                    if (is_string($valor)) {
                        $valor = trim($valor);
                    } elseif (is_bool($valor)) {
                        $valor = $valor ? 1 : 0;
                    }

                    // Verificamos si la fila contiene al menos un dato no nulo/no vacío
                    if ($valor !== null && $valor !== '') {
                        $esFilaVacia = false;
                    }

                    $filaDatos[$campoBd] = $valor;
                }

                // Omitir filas totalmente vacías
                if (! $esFilaVacia) {
                    $filasParseadas[] = $filaDatos;
                }
            }

            // Liberación de memoria
            $spreadsheet->disconnectWorksheets();
            unset($spreadsheet);

            if (empty($filasParseadas)) {
                return [
                    'success'    => false,
                    'data'       => [],
                    'total_rows' => 0,
                    'errors'     => ['No se encontraron registros con contenido válido en el archivo Excel.'],
                ];
            }

            return [
                'success'    => true,
                'data'       => $filasParseadas,
                'total_rows' => count($filasParseadas),
                'errors'     => [],
            ];
        } catch (\Throwable $e) {
            return [
                'success'    => false,
                'data'       => [],
                'total_rows' => 0,
                'errors'     => ['Error al procesar el archivo Excel con PhpSpreadsheet: ' . $e->getMessage()],
            ];
        }
    }

    /**
     * Obtiene el diccionario actual de mapeo de columnas.
     *
     * @return array<string, string>
     */
    public function getColumnMapping(): array
    {
        return $this->columnMapping;
    }

    /**
     * Establece un nuevo diccionario de mapeo de columnas.
     *
     * @param array<string, string> $columnMapping
     */
    public function setColumnMapping(array $columnMapping): self
    {
        $this->columnMapping = [];
        foreach ($columnMapping as $col => $field) {
            $this->columnMapping[strtoupper(trim($col))] = trim($field);
        }

        return $this;
    }

    /**
     * Obtiene la fila configurada como inicio de datos.
     */
    public function getStartRow(): int
    {
        return $this->startRow;
    }

    /**
     * Establece la fila inicial de lectura.
     */
    public function setStartRow(int $startRow): self
    {
        if ($startRow > 0) {
            $this->startRow = $startRow;
        }

        return $this;
    }
}
