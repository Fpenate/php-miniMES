<?php

namespace modulos\slip_production\Models;

use RuntimeException;

/**
 * CREACIÓN DE BINDER
 * Genera el lote de BINDER con el formato TIPO-YY-XXXX
 * (BMS-26-0001 / BUTVAR-26-0001).
 */
class BinderModel extends \App\Models\newModel
{
    /**
     * Listado de lotes de BINDER para el index.
     */
    public function getBinders(): array
    {
        $sql = "SELECT
                    lb.id,
                    lb.lote_binder,
                    cbt.codigo AS tipo_binder,
                    lb.lote_polvo_binder,
                    lb.lote_bcpm,
                    lb.lod,
                    lb.visc_10,
                    lb.visc_100,
                    lb.fecha,
                    lb.usuario,
                    lb.badge
                FROM slip_production_control_db.lotes_binder lb
                LEFT JOIN slip_production_control_db.cat_tipo_binder cbt
                       ON cbt.id = lb.tipo_binder_id
                ORDER BY lb.id DESC;";

        return $this->ejecutar($this->db, $sql);
    }

    /**
     * Catálogo de tipos de BINDER activos.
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
     * Guarda un lote de BINDER en una sola transacción.
     *
     * @param array $datos {
     *     tipo_binder_id:int, lote_polvo_binder:string, lote_bcpm:string,
     *     lod:float, visc_10:float, visc_100:float,
     *     username:string, badge:string
     * }
     * @return array{mensaje:string,ultimoId:int,lote_binder?:string,error?:string}
     */
    public function saveNewBinder(array $datos): array
    {
        $tipoBinder = (int) ($datos['tipo_binder_id'] ?? 0);
        $lotePolvo  = trim((string) ($datos['lote_polvo_binder'] ?? ''));
        $loteBcpm   = trim((string) ($datos['lote_bcpm'] ?? ''));

        if ($tipoBinder <= 0) {
            return ['mensaje' => 'ERROR', 'error' => 'Debe seleccionar un tipo de BINDER.', 'ultimoId' => 0];
        }

        if ($lotePolvo === '') {
            return ['mensaje' => 'ERROR', 'error' => 'El lote de polvo de BINDER es obligatorio.', 'ultimoId' => 0];
        }

        if ($loteBcpm === '') {
            return ['mensaje' => 'ERROR', 'error' => 'El lote de BCPM es obligatorio.', 'ultimoId' => 0];
        }

        $db = $this->db;
        $db->transBegin();

        try {
            // 1. Tipo de binder activo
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

            $codigoTipo = (string) $rowTipo[0]['codigo'];

            // 2. Correlativo TIPO-YY-XXXX
            $loteBinder = $this->generarCorrelativoBinder($codigoTipo);

            // 3. Insertar el lote de binder
            $sql = "INSERT INTO slip_production_control_db.lotes_binder
                        (lote_binder, tipo_binder_id, lote_polvo_binder, lote_bcpm,
                         lod, visc_10, visc_100, fecha, usuario, badge)
                    VALUES (?, ?, ?, ?, ?, ?, ?, CURRENT_DATE, ?, ?)";

            $params = [
                $loteBinder,
                $tipoBinder,
                $lotePolvo,
                $loteBcpm,
                (float) ($datos['lod'] ?? 0),
                (float) ($datos['visc_10'] ?? 0),
                (float) ($datos['visc_100'] ?? 0),
                (string) ($datos['username'] ?? ''),
                (string) ($datos['badge'] ?? ''),
            ];

            if ($db->query($sql, $params) === false) {
                $error = $db->error();
                throw new RuntimeException('No se pudo insertar el lote de BINDER: ' . ($error['message'] ?? 'error desconocido'));
            }

            $idBinder = (int) $db->insertID();

            $db->transCommit();

            return [
                'mensaje'     => 'OK',
                'ultimoId'    => $idBinder,
                'lote_binder' => $loteBinder,
            ];
        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        }
    }

    /**
     * Genera el correlativo TIPO-YY-XXXX para el año actual.
     * Usa tipo_lote = BINDER-CODIGO y body_id = 0 (no aplica BODY).
     */
    private function generarCorrelativoBinder(string $codigoTipo): string
    {
        $db         = $this->db;
        $anio       = (int) date('y');
        $tipoLote   = 'BINDER-' . $codigoTipo;

        $sqlUpsert = "INSERT INTO slip_production_control_db.correlativos
                        (tipo_lote, body_id, anio, ultimo_numero)
                    VALUES (?, 0, ?, 1)
                    ON DUPLICATE KEY UPDATE ultimo_numero = ultimo_numero + 1";

        if ($db->query($sqlUpsert, [$tipoLote, $anio]) === false) {
            $error = $db->error();
            throw new RuntimeException('No se pudo actualizar el correlativo: ' . ($error['message'] ?? 'error desconocido'));
        }

        $row = $this->ejecutar(
            $db,
            'SELECT ultimo_numero FROM slip_production_control_db.correlativos
              WHERE tipo_lote = ? AND body_id = 0 AND anio = ?',
            [$tipoLote, $anio]
        );

        if (empty($row)) {
            throw new RuntimeException('No se pudo obtener el correlativo generado.');
        }

        $numero = (int) $row[0]['ultimo_numero'];

        return sprintf('%s-%02d-%04d', $codigoTipo, $anio, $numero);
    }
}
