<?php

namespace modulos\slip_production\Models;

use RuntimeException;

/**
 * INGRESO DE LOTES COMBINADOS A BARRIL O BULK TANK
 * Combina de 2 a 5 lotes de SLIP en estado AJUSTADO.
 */
class CombinadosModel extends \App\Models\newModel
{
    /**
     * Listado de lotes combinados para el index.
     */
    public function getCombinados(): array
    {
        $sql = "SELECT
                    lc.id,
                    lc.lote_combinado,
                    cb.codigo        AS body,
                    lc.destino,
                    ca.codigo        AS almacenamiento,
                    lc.estado,
                    lc.fecha_cierre,
                    lc.fecha_listo,
                    lc.fecha,
                    lc.usuario,
                    lc.badge,
                    (SELECT COUNT(*) FROM slip_production_control_db.lote_combinado_slip d
                      WHERE d.lote_combinado_id = lc.id) AS num_lotes
                FROM slip_production_control_db.lotes_combinados lc
                LEFT JOIN slip_production_control_db.cat_body cb
                       ON cb.id = lc.body_id
                LEFT JOIN slip_production_control_db.cat_almacenamiento ca
                       ON ca.id = lc.almacenamiento_id
                ORDER BY lc.id DESC;";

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
     * Catálogo de almacenamientos (BULK TANK / BARRIL).
     */
    public function getAlmacenamientos(): array
    {
        $sql = "SELECT id, codigo, tipo
                FROM slip_production_control_db.cat_almacenamiento
                WHERE activo = 1
                ORDER BY tipo, codigo;";

        return $this->ejecutar($this->db, $sql);
    }

    /**
     * Lotes de SLIP en estado AJUSTADO para un BODY.
     */
    public function getLotesSlipAjustadoByBody(int $bodyId): array
    {
        $sql = "SELECT id, lote_slip
                FROM slip_production_control_db.lotes_slip_filtrado_olla
                WHERE body_id = ? AND estado = 'AJUSTADO'
                ORDER BY lote_slip;";

        return $this->ejecutar($this->db, $sql, [$bodyId]);
    }

    /**
     * Guarda un lote combinado en una sola transacción.
     *
     * @param array $datos {
     *     body_id:int, lote_slip_ids:int[], destino:string,
     *     almacenamiento_id:int, cerrar_bulk_tank:int,
     *     username:string, badge:string
     * }
     * @return array{mensaje:string,ultimoId:int,lote_combinado?:string,error?:string}
     */
    public function saveNewCombinado(array $datos): array
    {
        $bodyId       = (int) ($datos['body_id'] ?? 0);
        $loteSlipIds  = array_values(array_unique(array_map('intval', (array) ($datos['lote_slip_ids'] ?? []))));
        $loteSlipIds  = array_values(array_filter($loteSlipIds, static function ($id) {
            return $id > 0;
        }));
        $destino      = (string) ($datos['destino'] ?? '');
        $almacenId    = (int) ($datos['almacenamiento_id'] ?? 0);
        $cerrarBulk   = !empty($datos['cerrar_bulk_tank']) ? 1 : 0;

        if ($bodyId <= 0) {
            return ['mensaje' => 'ERROR', 'error' => 'Debe seleccionar un BODY.', 'ultimoId' => 0];
        }

        $cantidad = count($loteSlipIds);

        if ($cantidad < 2 || $cantidad > 5) {
            return [
                'mensaje'  => 'ERROR',
                'error'    => 'Debe seleccionar entre 2 y 5 lotes de SLIP para combinar.',
                'ultimoId' => 0,
            ];
        }

        if (!in_array($destino, ['BULK_TANK', 'BARRIL'], true)) {
            return ['mensaje' => 'ERROR', 'error' => 'El destino debe ser BULK TANK o BARRIL.', 'ultimoId' => 0];
        }

        if ($almacenId <= 0) {
            return ['mensaje' => 'ERROR', 'error' => 'Debe seleccionar un almacenamiento.', 'ultimoId' => 0];
        }

        $db = $this->db;
        $db->transBegin();

        try {
            // 1. BODY
            $rowBody = $this->ejecutar(
                $db,
                'SELECT id, codigo FROM slip_production_control_db.cat_body WHERE id = ?',
                [$bodyId]
            );

            if (empty($rowBody)) {
                throw new RuntimeException('BODY no encontrado.');
            }

            $codigoBody = (string) $rowBody[0]['codigo'];

            // 2. Almacenamiento válido y acorde al destino
            $rowAlm = $this->ejecutar(
                $db,
                'SELECT id, codigo, tipo FROM slip_production_control_db.cat_almacenamiento
                  WHERE id = ? AND activo = 1',
                [$almacenId]
            );

            if (empty($rowAlm)) {
                throw new RuntimeException('El almacenamiento seleccionado no es válido.');
            }

            if ((string) $rowAlm[0]['tipo'] !== $destino) {
                throw new RuntimeException('El almacenamiento seleccionado no corresponde al destino ' . $destino . '.');
            }

            // 3. Lotes de SLIP: existen, son del mismo BODY y están AJUSTADOS
            $ids = implode(',', $loteSlipIds);

            $rowsSlip = $this->ejecutar(
                $db,
                "SELECT id, lote_slip, body_id, estado
                   FROM slip_production_control_db.lotes_slip_filtrado_olla
                  WHERE id IN ({$ids})
                  FOR UPDATE"
            );

            if (count($rowsSlip) !== $cantidad) {
                throw new RuntimeException('Uno o más lotes de SLIP seleccionados no existen.');
            }

            foreach ($rowsSlip as $row) {
                if ((int) $row['body_id'] !== $bodyId) {
                    throw new RuntimeException('Todos los lotes deben pertenecer al mismo BODY.');
                }

                if ((string) $row['estado'] !== 'AJUSTADO') {
                    throw new RuntimeException(
                        'El lote ' . $row['lote_slip'] . ' no está AJUSTADO (estado actual: ' . $row['estado'] . ').'
                    );
                }
            }

            // 4. Estado y fechas según destino
            $estado      = 'LLENANDO';
            $fechaCierre = null;
            $fechaListo  = null;

            if ($destino === 'BARRIL') {
                $estado     = 'LISTO';
                $cerrarBulk = 0;
            } elseif ($cerrarBulk === 1) {
                $estado      = 'RECIRCULACION';
                $fechaCierre = date('Y-m-d');
                $fechaListo  = date('Y-m-d', strtotime('+14 days'));
            }

            // 5. Correlativo BODY-B-YY-XXXX
            $loteCombinado = $this->generarCorrelativoCombinado($bodyId, $codigoBody);

            // 6. Cabecera
            $sqlCab = "INSERT INTO slip_production_control_db.lotes_combinados
                            (lote_combinado, body_id, destino, almacenamiento_id,
                             cerrar_bulk_tank, fecha_cierre, fecha_listo, estado,
                             fecha, usuario, badge)
                       VALUES (?, ?, ?, ?, ?, ?, ?, ?, CURRENT_DATE, ?, ?)";

            $paramsCab = [
                $loteCombinado,
                $bodyId,
                $destino,
                $almacenId,
                $cerrarBulk,
                $fechaCierre,
                $fechaListo,
                $estado,
                (string) ($datos['username'] ?? ''),
                (string) ($datos['badge'] ?? ''),
            ];

            if ($db->query($sqlCab, $paramsCab) === false) {
                $error = $db->error();
                throw new RuntimeException('No se pudo insertar el lote combinado: ' . ($error['message'] ?? 'error desconocido'));
            }

            $idCombinado = (int) $db->insertID();

            // 7. Detalle de lotes de SLIP
            $sqlDet = "INSERT INTO slip_production_control_db.lote_combinado_slip
                            (lote_combinado_id, lote_slip_id)
                       VALUES (?, ?)";

            foreach ($loteSlipIds as $slipId) {
                if ($db->query($sqlDet, [$idCombinado, $slipId]) === false) {
                    $error = $db->error();
                    throw new RuntimeException('No se pudo insertar el detalle del combinado: ' . ($error['message'] ?? 'error desconocido'));
                }
            }

            $db->transCommit();

            return [
                'mensaje'        => 'OK',
                'ultimoId'       => $idCombinado,
                'lote_combinado' => $loteCombinado,
            ];
        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        }
    }

    /**
     * Genera el correlativo BODY-B-YY-XXXX dentro de la misma transacción.
     */
    private function generarCorrelativoCombinado(int $bodyId, string $codigoBody): string
    {
        $db   = $this->db;
        $anio = (int) date('y');

        $sqlUpsert = "INSERT INTO slip_production_control_db.correlativos
                        (tipo_lote, body_id, anio, ultimo_numero)
                    VALUES ('COMBINADO', ?, ?, 1)
                    ON DUPLICATE KEY UPDATE ultimo_numero = ultimo_numero + 1";

        if ($db->query($sqlUpsert, [$bodyId, $anio]) === false) {
            $error = $db->error();
            throw new RuntimeException('No se pudo actualizar el correlativo: ' . ($error['message'] ?? 'error desconocido'));
        }

        $row = $this->ejecutar(
            $db,
            'SELECT ultimo_numero FROM slip_production_control_db.correlativos
              WHERE tipo_lote = ? AND body_id = ? AND anio = ?',
            ['COMBINADO', $bodyId, $anio]
        );

        if (empty($row)) {
            throw new RuntimeException('No se pudo obtener el correlativo generado.');
        }

        $numero = (int) $row[0]['ultimo_numero'];

        return sprintf('%s-B-%02d-%04d', $codigoBody, $anio, $numero);
    }
}
