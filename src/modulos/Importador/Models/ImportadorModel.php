<?php

namespace Modulos\Importador\Models;

use CodeIgniter\Model;

/**
 * Modelo para el Módulo Importador.
 *
 * Sirve como plantilla configurable para insertar datos procesados desde archivos Excel
 * hacia cualquier tabla de la base de datos MySQL.
 *
 * GUÍA DE PERSONALIZACIÓN RÁPIDA:
 * -------------------------------------------------------------
 * 1. Tabla destino:
 *    Cambie el valor de $table por el nombre de la tabla destino (ej: 'productos', 'usuarios', 'ventas').
 *
 * 2. Clave primaria:
 *    Ajuste $primaryKey si la clave no se llama 'id'.
 *
 * 3. Campos permitidos:
 *    Modifique el array $allowedFields para que coincida exactamente con las columnas
 *    que desea poblar en la tabla destino y que se mapean desde el Excel.
 *
 * 4. Marcas de tiempo (created_at / updated_at):
 *    Si su tabla utiliza timestamps automáticos de CodeIgniter, establezca $useTimestamps = true.
 */
class ImportadorModel extends Model
{
    /**
     * Nombre de la tabla destino en la base de datos.
     * Configure aquí el nombre de la tabla a la que se importarán los registros.
     */
    protected $table = 'clientes';

    /**
     * Nombre de la clave primaria.
     */
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    /**
     * Columnas permitidas para inserción en la base de datos.
     * Solo los campos listados aquí podrán ser insertados.
     * Modifique esta lista según las columnas de su tabla destino.
     */
    protected $allowedFields = [
        'nombre',
        'email',
        'activo',
    ];

    /**
     * Control de marcas de tiempo automáticas.
     * Cámbielo a true si su tabla maneja created_at y updated_at de forma automática.
     */
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Reglas de validación opcionales para cada fila.
     * Descomente y adapte según las reglas de su negocio si desea validar antes de insertar.
     */
    protected $validationRules = [
        // 'nombre' => 'required|min_length[3]|max_length[150]',
        // 'email'  => 'required|valid_email|max_length[150]',
    ];

    /**
     * Inserta un lote de registros asegurando la integridad de datos.
     * Puede usarse dentro de una transacción externa (manejada por el controlador)
     * o directamente.
     *
     * @param array<int, array<string, mixed>> $registros Lista de filas a insertar
     *
     * @return int Cantidad de registros insertados
     *
     * @throws \RuntimeException Si la inserción falla en base de datos
     */
    public function insertarLote(array $registros): int
    {
        if (empty($registros)) {
            return 0;
        }

        // Filtramos para garantizar que solo se envíen los campos permitidos
        $datosFiltrados = [];
        $camposPermitidosFlip = array_flip($this->allowedFields);

        foreach ($registros as $fila) {
            $filaLimpia = array_intersect_key($fila, $camposPermitidosFlip);
            if (! empty($filaLimpia)) {
                $datosFiltrados[] = $filaLimpia;
            }
        }

        if (empty($datosFiltrados)) {
            return 0;
        }

        $resultado = $this->insertBatch($datosFiltrados);

        if ($resultado === false) {
            $error = $this->db->error();
            $mensaje = ! empty($error['message']) ? $error['message'] : 'Error desconocido al ejecutar insertBatch.';
            throw new \RuntimeException("Error al insertar el lote en la tabla '{$this->table}': {$mensaje}");
        }

        return (int) $resultado;
    }

    /**
     * Inserta un lote de registros encapsulado completamente dentro de su propia transacción.
     * Útil cuando se invoca desde servicios o comandos que no manejan su propia transacción.
     *
     * @param array<int, array<string, mixed>> $registros Lista de filas a insertar
     *
     * @return int Cantidad de registros insertados
     *
     * @throws \Throwable Si ocurre algún error, se realiza rollback y se relanza la excepción
     */
    public function insertarLoteTransaccional(array $registros): int
    {
        if (empty($registros)) {
            return 0;
        }

        $this->db->transBegin();

        try {
            $insertados = $this->insertarLote($registros);

            if ($this->db->transStatus() === false) {
                $this->db->transRollback();
                throw new \RuntimeException("La transacción falló al insertar registros en la tabla '{$this->table}'.");
            }

            $this->db->transCommit();

            return $insertados;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * Retorna el nombre de la tabla configurada.
     */
    public function getTable(): string
    {
        return $this->table;
    }

    /**
     * Retorna los campos permitidos configurados.
     */
    public function getAllowedFields(): array
    {
        return $this->allowedFields;
    }
}
