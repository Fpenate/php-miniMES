<?php

namespace modulos\slip_production\Models;

use RuntimeException;

/**
 * AJUSTE DE SLURRY
 * Registra el ajuste sobre un lote de SLIP filtrado a olla (estado ACTIVO)
 * y lo deja en estado AJUSTADO.
 */
class AjusteSlurryModel extends \App\Models\newModel
{
    /**
     * Listado de ajustes para el index.
     */
    public function getAjustes(): array
    {
        $sql = "SELECT
                    a.id,
                    lso.lote_slip,
                    cb.codigo        AS body,
                    a.fecha_ajuste,
                    a.loi_ajuste,
                    a.peso_slurry,
                    cbt.codigo       AS tipo_binder,
                    a.lod_binder,
                    a.cantidad_binder,
                    a.cantidad_bcpm,
                    (SELECT COUNT(*) FROM slip_production_control_db.ajuste_binder_lotes abl
                      WHERE abl.ajuste_id = a.id) AS num_binder_lotes,
                    a.Usuario        AS usuario,
                    a.badge
                FROM slip_production_control_db.ajustes a
                INNER JOIN slip_production_control_db.lotes_slip_filtrado_olla lso
                        ON lso.id = a.lote_slip_id
                LEFT JOIN slip_production_control_db.cat_body cb
                       ON cb.id = lso.body_id
                LEFT JOIN slip_production_control_db.cat_tipo_binder cbt
                       ON cbt.id = a.tipo_binder_id
                ORDER BY a.id DESC;";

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
     * Catálogo de tipos de BINDER para el select.
     */
    public function getTiposBinder(): array
    {
        $sql = "SELECT id, codigo
                FROM slip_production_control_db.cat_tipo_binder
                WHERE activo = 1
                ORDER BY codigo;";

        return $this->ejecutar($this->db, $sql);
    }

    /**
     * Últimos lotes de BINDER generados (para selección múltiple).
     */
    public function getUltimosLotesBinder(int $limite = 5): array
    {
        $limite = max(1, $limite);

        $sql = "SELECT
                    lb.id,
                    lb.lote_binder,
                    cbt.codigo AS tipo_binder,
                    lb.lod
                FROM slip_production_control_db.lotes_binder lb
                LEFT JOIN slip_production_control_db.cat_tipo_binder cbt
                       ON cbt.id = lb.tipo_binder_id
                ORDER BY lb.id DESC
                LIMIT {$limite};";

        return $this->ejecutar($this->db, $sql);
    }

    /**
     * Lotes de SLIP filtrados a olla en estado ACTIVO para un BODY.
     */
    public function getLotesSlipFiltradoByBodyActivo(int $bodyId): array
    {
        $sql = "SELECT id, lote_slip
                FROM slip_production_control_db.lotes_slip_filtrado_olla
                WHERE body_id = ? AND estado = 'ACTIVO'
                ORDER BY lote_slip;";

        return $this->ejecutar($this->db, $sql, [$bodyId]);
    }

    /**
     * Guarda un ajuste de slurry en una sola transacción.
     *
     * @param array $datos {
     *     lote_slip_id:int, loi_ajuste:float, peso_slurry:float,
     *     tipo_binder_id:int, lod_binder:float, cantidad_binder:float,
     *     cantidad_bcpm:float, binder_lotes:int[], username:string, badge:string
     * }
     * @return array{mensaje:string,ultimoId:int,lote_slip?:string,error?:string}
     */
    public function saveNewAjuste(array $datos): array
    {
        $loteSlipId = (int) ($datos['lote_slip_id'] ?? 0);
        $tipoBinder = (int) ($datos['tipo_binder_id'] ?? 0);
        $binderLotes = $datos['binder_lotes'] ?? [];

        if ($loteSlipId <= 0) {
            return ['mensaje' => 'ERROR', 'error' => 'Debe seleccionar un lote de SLIP.', 'ultimoId' => 0];
        }

        if ($tipoBinder <= 0) {
            return ['mensaje' => 'ERROR', 'error' => 'Debe seleccionar un tipo de BINDER.', 'ultimoId' => 0];
        }

        $db = $this->db;
        $db->transBegin();

        try {
            // 1. Validar lote de SLIP: existe, pertenece a un BODY y está ACTIVO.
            $rowSlip = $this->ejecutar(
                $db,
                "SELECT id, lote_slip, body_id, estado
                   FROM slip_production_control_db.lotes_slip_filtrado_olla
                  WHERE id = ?
                  FOR UPDATE",
                [$loteSlipId]
            );

            if (empty($rowSlip)) {
                throw new RuntimeException('El lote de SLIP seleccionado no existe.');
            }

            if ((string) $rowSlip[0]['estado'] !== 'ACTIVO') {
                throw new RuntimeException(
                    'El lote ' . $rowSlip[0]['lote_slip'] . ' no está ACTIVO (estado actual: ' . $rowSlip[0]['estado'] . ').'
                );
            }

            // 2. Validar tipo de binder activo.
            $rowTipo = $this->ejecutar(
                $db,
                "SELECT id, codigo
                   FROM slip_production_control_db.cat_tipo_binder
                  WHERE id = ? AND activo = 1",
                [$tipoBinder]
            );

            if (empty($rowTipo)) {
                throw new RuntimeException('El tipo de BINDER seleccionado no es válido.');
            }

            // 3. Validar lotes de binder seleccionados (si hay).
            $binderLotes = array_values(array_unique(array_map('intval', (array) $binderLotes)));
            $binderLotes = array_filter($binderLotes, static function ($id) {
                return $id > 0;
            });

            if (!empty($binderLotes)) {
                $ids    = implode(',', $binderLotes);
                $rowBnd = $this->ejecutar(
                    $db,
                    "SELECT id FROM slip_production_control_db.lotes_binder WHERE id IN ({$ids})"
                );

                if (count($rowBnd) !== count($binderLotes)) {
                    throw new RuntimeException('Uno o más lotes de BINDER seleccionados no existen.');
                }
            }

            // 4. Insertar cabecera del ajuste.
            $sqlCab = "INSERT INTO slip_production_control_db.ajustes
                            (lote_slip_id, fecha_ajuste, loi_ajuste, peso_slurry,
                             tipo_binder_id, lod_binder, cantidad_binder, cantidad_bcpm,
                             Usuario, badge, created_at)
                       VALUES (?, CURRENT_DATE, ?, ?, ?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP)";

            $paramsCab = [
                $loteSlipId,
                (float) ($datos['loi_ajuste'] ?? 0),
                (float) ($datos['peso_slurry'] ?? 0),
                $tipoBinder,
                (float) ($datos['lod_binder'] ?? 0),
                (float) ($datos['cantidad_binder'] ?? 0),
                (float) ($datos['cantidad_bcpm'] ?? 0),
                (string) ($datos['username'] ?? ''),
                (string) ($datos['badge'] ?? ''),
            ];

            if ($db->query($sqlCab, $paramsCab) === false) {
                $error = $db->error();
                throw new RuntimeException('No se pudo insertar el ajuste: ' . ($error['message'] ?? 'error desconocido'));
            }

            $idAjuste = (int) $db->insertID();

            // 5. Insertar detalle de lotes de binder.
            if (!empty($binderLotes)) {
                $sqlDet = "INSERT INTO slip_production_control_db.ajuste_binder_lotes
                                (ajuste_id, lote_binder_id)
                           VALUES (?, ?)";

                foreach ($binderLotes as $binderId) {
                    if ($db->query($sqlDet, [$idAjuste, (int) $binderId]) === false) {
                        $error = $db->error();
                        throw new RuntimeException('No se pudo insertar el detalle de BINDER: ' . ($error['message'] ?? 'error desconocido'));
                    }
                }
            }

            // 6. Cambiar el estado del lote de SLIP a AJUSTADO.
            $sqlUpd = "UPDATE slip_production_control_db.lotes_slip_filtrado_olla
                          SET estado = 'AJUSTADO'
                        WHERE id = ? AND estado = 'ACTIVO'";

            if ($db->query($sqlUpd, [$loteSlipId]) === false) {
                $error = $db->error();
                throw new RuntimeException('No se pudo actualizar el estado del lote de SLIP: ' . ($error['message'] ?? 'error desconocido'));
            }

            if ($db->affectedRows() !== 1) {
                throw new RuntimeException('No se pudo actualizar el lote de SLIP (verifique que siga en estado ACTIVO).');
            }

            $db->transCommit();

            return [
                'mensaje'   => 'OK',
                'ultimoId'  => $idAjuste,
                'lote_slip' => (string) $rowSlip[0]['lote_slip'],
            ];
        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        }
    }
}
