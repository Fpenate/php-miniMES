<?php

namespace modulos\slip_production\Models;

use RuntimeException;

/**
 * CALIDAD FINAL
 * Registra la prueba final de un lote de SLIP VIRGEN, SLIP COMBINADO o RETRABAJO.
 *
 * Regla de estados acordada (mantiene lo ya construido en Ajuste/Combinados):
 *  - SLIP VIRGEN : consume lotes AJUSTADO (o EN_AJUSTE pendientes de liberar).
 *                  Liberar = SÍ → queda AJUSTADO y se marca liberar_asi = 1.
 *                  Liberar = NO → vuelve a EN_AJUSTE.
 *  - COMBINADO   : consume lotes LISTO; no cambia de estado.
 *  - RETRABAJO   : consume lotes EN_AJUSTE (multi-lote); Liberar = SÍ → AJUSTADO,
 *                  Liberar = NO → EN_AJUSTE.
 */
class CalidadFinalModel extends \App\Models\newModel
{
    /** Tipos de prueba válidos (enum de la tabla). */
    private const TIPOS_PRUEBA = ['SLIP_VIRGEN', 'SLIP_COMBINADO', 'RETRABAJO'];

    /**
     * Listado de registros de calidad final para el index.
     */
    public function getCalidadFinal(): array
    {
        $sql = "SELECT
                    cf.id,
                    cf.tipo_prueba,
                    cf.lote_tipo,
                    cf.lote_id,
                    cb.codigo AS body,
                    CASE cf.lote_tipo
                        WHEN 'SLIP'      THEN lsf.lote_slip
                        WHEN 'COMBINADO' THEN lc.lote_combinado
                        WHEN 'RETRABAJO' THEN r.lote_retrabajo
                    END AS lote,
                    cf.lod,
                    cf.loi,
                    cf.nvo,
                    cf.visc_44,
                    cf.visc_800,
                    cf.peso_total,
                    cf.liberar_asi,
                    cf.fecha_finalizacion,
                    cf.usuario,
                    cf.badge
                FROM slip_production_control_db.calidad_final cf
                LEFT JOIN slip_production_control_db.cat_body cb
                       ON cb.id = cf.body_id
                LEFT JOIN slip_production_control_db.lotes_slip_filtrado_olla lsf
                       ON lsf.id = cf.lote_id AND cf.lote_tipo = 'SLIP'
                LEFT JOIN slip_production_control_db.lotes_combinados lc
                       ON lc.id = cf.lote_id AND cf.lote_tipo = 'COMBINADO'
                LEFT JOIN slip_production_control_db.retrabajo r
                       ON r.id = cf.lote_id AND cf.lote_tipo = 'RETRABAJO'
                ORDER BY cf.id DESC;";

        return $this->ejecutar($this->db, $sql);
    }

    /**
     * Catálogo de BODY para el select.
     */
    public function getBodySlip(): array
    {
        $sql = 'SELECT id, codigo
                FROM slip_production_control_db.cat_body
                ORDER BY codigo;';

        return $this->ejecutar($this->db, $sql);
    }

    /**
     * Lotes disponibles para el tipo de prueba seleccionado.
     *
     * Excluye los lotes que ya fueron liberados en Calidad Final, para no
     * registrar dos liberaciones sobre el mismo lote.
     *
     * @return array<int, array{id:int|string, lote:string, peso_total:float|string|null}>
     */
    public function getLotesByTipo(int $bodyId, string $tipoPrueba): array
    {
        if ($bodyId <= 0 || !in_array($tipoPrueba, self::TIPOS_PRUEBA, true)) {
            return [];
        }

        switch ($tipoPrueba) {
            case 'SLIP_VIRGEN':
                $sql = "SELECT lsf.id, lsf.lote_slip AS lote, NULL AS peso_total
                        FROM slip_production_control_db.lotes_slip_filtrado_olla lsf
                        WHERE lsf.body_id = ?
                          AND lsf.estado IN ('AJUSTADO', 'EN_AJUSTE')
                          AND NOT EXISTS (
                                SELECT 1
                                  FROM slip_production_control_db.calidad_final cf
                                 WHERE cf.lote_tipo = 'SLIP'
                                   AND cf.lote_id = lsf.id
                                   AND cf.liberar_asi = 1
                          )
                        ORDER BY lsf.lote_slip;";
                break;

            case 'SLIP_COMBINADO':
                $sql = "SELECT lc.id, lc.lote_combinado AS lote, NULL AS peso_total
                        FROM slip_production_control_db.lotes_combinados lc
                        WHERE lc.body_id = ?
                          AND lc.estado = 'LISTO'
                          AND NOT EXISTS (
                                SELECT 1
                                  FROM slip_production_control_db.calidad_final cf
                                 WHERE cf.lote_tipo = 'COMBINADO'
                                   AND cf.lote_id = lc.id
                                   AND cf.liberar_asi = 1
                          )
                        ORDER BY lc.lote_combinado;";
                break;

            default: // RETRABAJO
                $sql = "SELECT r.id, r.lote_retrabajo AS lote, r.peso_total
                        FROM slip_production_control_db.retrabajo r
                        WHERE r.body_id = ?
                          AND r.estado = 'EN_AJUSTE'
                          AND NOT EXISTS (
                                SELECT 1
                                  FROM slip_production_control_db.calidad_final cf
                                 WHERE cf.lote_tipo = 'RETRABAJO'
                                   AND cf.lote_id = r.id
                                   AND cf.liberar_asi = 1
                          )
                        ORDER BY r.lote_retrabajo;";
                break;
        }

        return $this->ejecutar($this->db, $sql, [$bodyId]);
    }

    /**
     * Guarda la prueba de calidad final en una sola transacción.
     *
     * @param array $datos {
     *     body_id:int, tipo_prueba:string, lote_ids:int[],
     *     lod:float, loi:float, nvo:float, visc_44:float, visc_800:float,
     *     peso_total:float, liberar_asi:int, username:string, badge:string
     * }
     * @return array{mensaje:string,ultimoId:int,registros:int,lotes?:string[],error?:string}
     */
    public function saveNewCalidadFinal(array $datos): array
    {
        $bodyId     = (int) ($datos['body_id'] ?? 0);
        $tipoPrueba = (string) ($datos['tipo_prueba'] ?? '');
        $liberarAsi = !empty($datos['liberar_asi']) ? 1 : 0;

        $loteIds = array_values(array_unique(array_map('intval', (array) ($datos['lote_ids'] ?? []))));
        $loteIds = array_values(array_filter($loteIds, static function ($id) {
            return $id > 0;
        }));

        if ($bodyId <= 0) {
            return ['mensaje' => 'ERROR', 'error' => 'Debe seleccionar un BODY.', 'ultimoId' => 0, 'registros' => 0];
        }

        if (!in_array($tipoPrueba, self::TIPOS_PRUEBA, true)) {
            return ['mensaje' => 'ERROR', 'error' => 'Debe seleccionar un tipo de prueba válido.', 'ultimoId' => 0, 'registros' => 0];
        }

        if (count($loteIds) === 0) {
            return ['mensaje' => 'ERROR', 'error' => 'Debe seleccionar al menos un lote.', 'ultimoId' => 0, 'registros' => 0];
        }

        if ($tipoPrueba !== 'RETRABAJO' && count($loteIds) !== 1) {
            return [
                'mensaje'   => 'ERROR',
                'error'     => 'Para este tipo de prueba debe seleccionar un solo lote.',
                'ultimoId'  => 0,
                'registros' => 0,
            ];
        }

        $cantidad = count($loteIds);

        // Campos numéricos: obligatorios solo si se libera el lote.
        $camposNumericos = ['lod', 'loi', 'nvo', 'visc_44', 'visc_800', 'peso_total'];
        $valores         = [];

        foreach ($camposNumericos as $campo) {
            $valor = $datos[$campo] ?? null;

            if ($liberarAsi === 1) {
                if (!is_numeric($valor) || (float) $valor <= 0) {
                    return [
                        'mensaje'   => 'ERROR',
                        'error'     => 'Para liberar el lote todos los valores deben ser mayores que 0.',
                        'ultimoId'  => 0,
                        'registros' => 0,
                    ];
                }

                $valores[$campo] = round((float) $valor, 2);
                continue;
            }

            $valores[$campo] = (is_numeric($valor) && (float) $valor > 0)
                ? round((float) $valor, 2)
                : 0.00;
        }

        // Reparto del peso para retrabajo (mismo valor por lote seleccionado).
        $pesoPorLote = ($tipoPrueba === 'RETRABAJO')
            ? round($valores['peso_total'] / $cantidad, 2)
            : $valores['peso_total'];

        $loteTipo = [
            'SLIP_VIRGEN'    => 'SLIP',
            'SLIP_COMBINADO' => 'COMBINADO',
            'RETRABAJO'      => 'RETRABAJO',
        ][$tipoPrueba];

        $db = $this->db;
        $db->transBegin();

        try {
            // 1. BODY válido
            $rowBody = $this->ejecutar(
                $db,
                'SELECT id, codigo FROM slip_production_control_db.cat_body WHERE id = ?',
                [$bodyId]
            );

            if (empty($rowBody)) {
                throw new RuntimeException('BODY no encontrado.');
            }

            // 2. Lotes válidos, del BODY y en el estado esperado
            $rowsLotes = $this->getLotesParaValidar($db, $loteTipo, $loteIds);

            if (count($rowsLotes) !== $cantidad) {
                throw new RuntimeException('Uno o más lotes seleccionados no existen.');
            }

            $estadosPermitidos = $this->estadosPermitidos($loteTipo);

            foreach ($rowsLotes as $row) {
                if ((int) $row['body_id'] !== $bodyId) {
                    throw new RuntimeException('Todos los lotes deben pertenecer al BODY seleccionado.');
                }

                if (!in_array((string) $row['estado'], $estadosPermitidos, true)) {
                    throw new RuntimeException(
                        'El lote ' . $row['lote'] . ' no está en un estado válido para Calidad Final (estado actual: ' . $row['estado'] . ').'
                    );
                }
            }

            // 3. Que ninguno haya sido liberado antes
            $ids = implode(',', $loteIds);

            $rowLiberados = $this->ejecutar(
                $db,
                "SELECT lote_id
                   FROM slip_production_control_db.calidad_final
                  WHERE lote_tipo = ? AND liberar_asi = 1 AND lote_id IN ({$ids})",
                [$loteTipo]
            );

            if (!empty($rowLiberados)) {
                throw new RuntimeException('Uno o más lotes ya fueron liberados en Calidad Final.');
            }

            // 4. Insertar un registro por lote
            $sqlInsert = "INSERT INTO slip_production_control_db.calidad_final
                              (body_id, tipo_prueba, lote_tipo, lote_id,
                               lod, loi, nvo, visc_44, visc_800, peso_total,
                               liberar_asi, fecha_finalizacion, usuario, badge)
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, CURRENT_DATE, ?, ?)";

            $ultimoId = 0;

            foreach ($loteIds as $loteId) {
                $params = [
                    $bodyId,
                    $tipoPrueba,
                    $loteTipo,
                    $loteId,
                    $valores['lod'],
                    $valores['loi'],
                    $valores['nvo'],
                    $valores['visc_44'],
                    $valores['visc_800'],
                    $pesoPorLote,
                    $liberarAsi,
                    (string) ($datos['username'] ?? ''),
                    (string) ($datos['badge'] ?? ''),
                ];

                if ($db->query($sqlInsert, $params) === false) {
                    $error = $db->error();
                    throw new RuntimeException('No se pudo insertar el registro de calidad final: ' . ($error['message'] ?? 'error desconocido'));
                }

                if ($ultimoId === 0) {
                    $ultimoId = (int) $db->insertID();
                }
            }

            // 5. Cambio de estado (el COMBINADO se queda LISTO)
            $nuevoEstado = $this->nuevoEstado($loteTipo, $liberarAsi);

            if ($nuevoEstado !== null) {
                $tabla = ($loteTipo === 'SLIP')
                    ? 'slip_production_control_db.lotes_slip_filtrado_olla'
                    : 'slip_production_control_db.retrabajo';

                $sqlEstado = "UPDATE {$tabla} SET estado = ? WHERE id IN ({$ids})";

                if ($db->query($sqlEstado, [$nuevoEstado]) === false) {
                    $error = $db->error();
                    throw new RuntimeException('No se pudo actualizar el estado de los lotes: ' . ($error['message'] ?? 'error desconocido'));
                }
            }

            $db->transCommit();

            return [
                'mensaje'   => 'OK',
                'ultimoId'  => $ultimoId,
                'registros' => $cantidad,
                'lotes'     => array_map(static function ($row) {
                    return (string) $row['lote'];
                }, $rowsLotes),
            ];
        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        }
    }

    /**
     * Devuelve los lotes seleccionados con id, body_id, estado y etiqueta.
     */
    private function getLotesParaValidar($db, string $loteTipo, array $loteIds): array
    {
        $ids = implode(',', $loteIds);

        if ($loteTipo === 'SLIP') {
            return $this->ejecutar(
                $db,
                "SELECT id, body_id, estado, lote_slip AS lote
                   FROM slip_production_control_db.lotes_slip_filtrado_olla
                  WHERE id IN ({$ids})
                  FOR UPDATE"
            );
        }

        if ($loteTipo === 'COMBINADO') {
            return $this->ejecutar(
                $db,
                "SELECT id, body_id, estado, lote_combinado AS lote
                   FROM slip_production_control_db.lotes_combinados
                  WHERE id IN ({$ids})
                  FOR UPDATE"
            );
        }

        return $this->ejecutar(
            $db,
            "SELECT id, body_id, estado, lote_retrabajo AS lote
               FROM slip_production_control_db.retrabajo
              WHERE id IN ({$ids})
              FOR UPDATE"
        );
    }

    /**
     * Estados desde los que se puede registrar Calidad Final.
     */
    private function estadosPermitidos(string $loteTipo): array
    {
        if ($loteTipo === 'SLIP') {
            return ['AJUSTADO', 'EN_AJUSTE'];
        }

        if ($loteTipo === 'COMBINADO') {
            return ['LISTO'];
        }

        return ['EN_AJUSTE'];
    }

    /**
     * Estado resultante según el tipo de lote y la decisión de liberar.
     */
    private function nuevoEstado(string $loteTipo, int $liberarAsi): ?string
    {
        if ($loteTipo === 'COMBINADO') {
            return null;
        }

        return $liberarAsi === 1 ? 'AJUSTADO' : 'EN_AJUSTE';
    }
}
