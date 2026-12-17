<?php

namespace modulos\slip_production\Models;

use RuntimeException;

/**
 * AJUSTE DE RETRABAJO
 * Toma uno o más lotes de retrabajo en estado ACTIVO de un BODY, registra
 * LOI inicial, lote y cantidad de BCPM, calcula el peso final y deja los
 * lotes en estado EN_AJUSTE.
 *
 * Peso final = (sumatoria del peso de los lotes + cantidad de BCPM) / nº de lotes.
 */
class AjusteRetrabajoModel extends \App\Models\newModel
{
    /**
     * Listado de ajustes de retrabajo para el index.
     */
    public function getAjustesRetrabajo(): array
    {
        $sql = "SELECT
                    ar.id,
                    cb.codigo AS body,
                    ar.loi_inicial,
                    ar.lote_bcpm,
                    ar.cantidad_bcpm,
                    ar.peso_final,
                    ar.fecha,
                    ar.usuario,
                    ar.badge,
                    (SELECT COUNT(*) FROM slip_production_control_db.ajuste_retrabajo_lotes d
                      WHERE d.ajuste_retrabajo_id = ar.id) AS num_lotes,
                    (SELECT GROUP_CONCAT(r.lote_retrabajo ORDER BY r.lote_retrabajo SEPARATOR ', ')
                       FROM slip_production_control_db.ajuste_retrabajo_lotes d
                       JOIN slip_production_control_db.retrabajo r ON r.id = d.retrabajo_id
                      WHERE d.ajuste_retrabajo_id = ar.id) AS lotes
                FROM slip_production_control_db.ajuste_retrabajo ar
                LEFT JOIN slip_production_control_db.cat_body cb ON cb.id = ar.body_id
                ORDER BY ar.id DESC;";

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
     * Lotes de retrabajo en estado ACTIVO para un BODY.
     */
    public function getRetrabajosActivosByBody(int $bodyId): array
    {
        $sql = "SELECT id, lote_retrabajo, peso_total
                FROM slip_production_control_db.retrabajo
                WHERE body_id = ? AND estado = 'ACTIVO'
                ORDER BY lote_retrabajo;";

        return $this->ejecutar($this->db, $sql, [$bodyId]);
    }

    /**
     * Guarda un ajuste de retrabajo y su detalle en una sola transacción.
     *
     * @param array $datos {
     *     body_id:int, retrabajo_ids:int[], loi_inicial:float|string,
     *     lote_bcpm:string, cantidad_bcpm:float|string,
     *     username:string, badge:string
     * }
     * @return array{mensaje:string,ultimoId:int,peso_final?:float,lotes?:string[],error?:string}
     */
    public function saveNewAjusteRetrabajo(array $datos): array
    {
        $bodyId = (int) ($datos['body_id'] ?? 0);

        $retrabajoIds = array_values(array_unique(array_map('intval', (array) ($datos['retrabajo_ids'] ?? []))));
        $retrabajoIds = array_values(array_filter($retrabajoIds, static function ($id) {
            return $id > 0;
        }));

        $loiInicial = $datos['loi_inicial'] ?? null;
        $loteBcpm   = trim((string) ($datos['lote_bcpm'] ?? ''));
        $cantidad   = $datos['cantidad_bcpm'] ?? null;

        if ($bodyId <= 0) {
            return ['mensaje' => 'ERROR', 'error' => 'Debe seleccionar un BODY.', 'ultimoId' => 0];
        }

        if (count($retrabajoIds) === 0) {
            return ['mensaje' => 'ERROR', 'error' => 'Debe seleccionar al menos un lote de retrabajo.', 'ultimoId' => 0];
        }

        if (!is_numeric($loiInicial) || (float) $loiInicial <= 0) {
            return ['mensaje' => 'ERROR', 'error' => 'El LOI Inicial debe ser mayor que 0.', 'ultimoId' => 0];
        }

        if ($loteBcpm === '') {
            return ['mensaje' => 'ERROR', 'error' => 'El lote de BCPM es obligatorio.', 'ultimoId' => 0];
        }

        if (!is_numeric($cantidad) || (float) $cantidad <= 0) {
            return ['mensaje' => 'ERROR', 'error' => 'La cantidad de BCPM debe ser mayor que 0.', 'ultimoId' => 0];
        }

        $loiInicial = round((float) $loiInicial, 2);
        $cantidad   = round((float) $cantidad, 2);
        $cantidadLotes = count($retrabajoIds);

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

            // 2. Lotes de retrabajo: existen, del BODY y en estado ACTIVO
            $ids = implode(',', $retrabajoIds);

            $rowsLotes = $this->ejecutar(
                $db,
                "SELECT id, lote_retrabajo, body_id, peso_total, estado
                   FROM slip_production_control_db.retrabajo
                  WHERE id IN ({$ids})
                  FOR UPDATE"
            );

            if (count($rowsLotes) !== $cantidadLotes) {
                throw new RuntimeException('Uno o más lotes de retrabajo seleccionados no existen.');
            }

            $sumaPesos = 0.0;
            $lotes     = [];

            foreach ($rowsLotes as $row) {
                if ((int) $row['body_id'] !== $bodyId) {
                    throw new RuntimeException('Todos los lotes deben pertenecer al BODY seleccionado.');
                }

                if ((string) $row['estado'] !== 'ACTIVO') {
                    throw new RuntimeException(
                        'El lote ' . $row['lote_retrabajo'] . ' no está ACTIVO (estado actual: ' . $row['estado'] . ').'
                    );
                }

                $sumaPesos += (float) $row['peso_total'];
                $lotes[]    = (string) $row['lote_retrabajo'];
            }

            // 3. Peso final = (Σ pesos + cantidad BCPM) / nº de lotes
            $pesoFinal = round(($sumaPesos + $cantidad) / $cantidadLotes, 2);

            // 4. Cabecera del ajuste
            $sqlCab = "INSERT INTO slip_production_control_db.ajuste_retrabajo
                            (body_id, loi_inicial, lote_bcpm, cantidad_bcpm,
                             peso_final, fecha, usuario, badge)
                       VALUES (?, ?, ?, ?, ?, CURRENT_DATE, ?, ?)";

            $paramsCab = [
                $bodyId,
                $loiInicial,
                $loteBcpm,
                $cantidad,
                $pesoFinal,
                (string) ($datos['username'] ?? ''),
                (string) ($datos['badge'] ?? ''),
            ];

            if ($db->query($sqlCab, $paramsCab) === false) {
                $error = $db->error();
                throw new RuntimeException('No se pudo insertar el ajuste de retrabajo: ' . ($error['message'] ?? 'error desconocido'));
            }

            $idAjuste = (int) $db->insertID();

            // 5. Detalle de lotes de retrabajo
            $sqlDet = "INSERT INTO slip_production_control_db.ajuste_retrabajo_lotes
                            (ajuste_retrabajo_id, retrabajo_id)
                       VALUES (?, ?)";

            foreach ($retrabajoIds as $retrabajoId) {
                if ($db->query($sqlDet, [$idAjuste, $retrabajoId]) === false) {
                    $error = $db->error();
                    throw new RuntimeException('No se pudo insertar el detalle del ajuste: ' . ($error['message'] ?? 'error desconocido'));
                }
            }

            // 6. Pasar los lotes a EN_AJUSTE
            $sqlEstado = "UPDATE slip_production_control_db.retrabajo
                             SET estado = 'EN_AJUSTE'
                           WHERE id IN ({$ids}) AND estado = 'ACTIVO'";

            if ($db->query($sqlEstado) === false) {
                $error = $db->error();
                throw new RuntimeException('No se pudo actualizar el estado de los lotes: ' . ($error['message'] ?? 'error desconocido'));
            }

            if ($db->affectedRows() !== $cantidadLotes) {
                throw new RuntimeException('No se pudieron actualizar todos los lotes de retrabajo a EN_AJUSTE.');
            }

            $db->transCommit();

            return [
                'mensaje'    => 'OK',
                'ultimoId'   => $idAjuste,
                'peso_final' => $pesoFinal,
                'lotes'      => $lotes,
            ];
        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        }
    }
}
