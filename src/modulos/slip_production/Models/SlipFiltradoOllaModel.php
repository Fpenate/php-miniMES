<?php

namespace modulos\slip_production\Models;

use RuntimeException;

class SlipFiltradoOllaModel extends \App\Models\newModel
{
    /**
     * Listado de lotes filtrados a olla para el index.
     */
    public function getLotesFiltradoOlla(): array
    {
        $sql = "SELECT
                    lso.id,
                    lso.lote_slip,
                    cb.codigo AS body,
                    lso.es_combinado,
                    lso.peso_filtrado_total,
                    lso.estado,
                    lso.fecha,
                    lso.usuario,
                    lso.badge,
                    (SELECT COUNT(*) FROM slip_production_control_db.lote_slip_slurry d
                      WHERE d.lotes_slip_filtrado_olla_id = lso.id) AS num_slurrys
                FROM slip_production_control_db.lotes_slip_filtrado_olla lso
                LEFT JOIN slip_production_control_db.cat_body cb ON cb.id = lso.body_id
                ORDER BY lso.id DESC;";

        return $this->ejecutar($this->db, $sql);
    }

    /**
     * Guarda uno o varios lotes filtrados a olla en una sola transacción.
     *
     * Reglas:
     *  - 1 slurry  -> lote_slip = nombre del slurry (no combinado)
     *  - 2..5     -> lote_slip = BODY-C-YY-XXXX (combinado)
     *  - Marca cada slurry como FILTRADO.
     *
     * @param array $filas Lista de filas asociativas (body_id, lote_id, lote_slip, peso_filtrado, username, badge).
     * @return array{mensaje:string,ultimoId:int,error?:string,lote_slip?:string}
     */
    public function saveNewLoteSlipFiltradoOlla(array $filas): array
    {
        if (empty($filas)) {
            return ['mensaje' => 'ERROR', 'error' => 'No hay datos para guardar', 'ultimoId' => 0];
        }

        // Normalizar: si es un único registro asociativo, envolver en lista
        if (isset($filas['body_id'])) {
            $filas = [$filas];
        }

        $cantidad = count($filas);

        if ($cantidad < 1 || $cantidad > 5) {
            return [
                'mensaje'  => 'ERROR',
                'error'    => 'Debe seleccionar entre 1 y 5 lotes de slurry.',
                'ultimoId' => 0,
            ];
        }

        $bodyId = (int) $filas[0]['body_id'];

        foreach ($filas as $f) {
            if ((int) ($f['body_id'] ?? 0) !== $bodyId) {
                return [
                    'mensaje'  => 'ERROR',
                    'error'    => 'Todos los lotes deben pertenecer al mismo BODY.',
                    'ultimoId' => 0,
                ];
            }

            if ((float) ($f['peso_filtrado'] ?? 0) <= 0) {
                return [
                    'mensaje'  => 'ERROR',
                    'error'    => 'El peso de cada lote seleccionado debe ser mayor que 0.',
                    'ultimoId' => 0,
                ];
            }
        }

        $db           = $this->db;
        $esCombinado  = ($cantidad > 1) ? 1 : 0;
        $pesoTotal    = 0.0;

        foreach ($filas as $f) {
            $pesoTotal += (float) $f['peso_filtrado'];
        }

        $db->transBegin();

        try {
            if ($esCombinado) {
                $loteSlip = $this->generarCorrelativoFiltrado($bodyId);
            } else {
                $loteSlip = trim((string) ($filas[0]['lote_slip'] ?? ''));

                if ($loteSlip === '') {
                    throw new RuntimeException('Falta el nombre del lote de slurry.');
                }
            }

            // Cabecera
            $sqlCab = "INSERT INTO slip_production_control_db.lotes_slip_filtrado_olla
                        (lote_slip, body_id, es_combinado, peso_filtrado_total,
                         estado, fecha, usuario, badge, created_at)
                    VALUES (?, ?, ?, ?, 'ACTIVO', CURRENT_DATE, ?, ?, CURRENT_TIMESTAMP)";

            $paramsCab = [
                $loteSlip,
                $bodyId,
                $esCombinado,
                $pesoTotal,
                (string) ($filas[0]['username'] ?? ''),
                (string) ($filas[0]['badge']    ?? ''),
            ];

            if ($db->query($sqlCab, $paramsCab) === false) {
                $error = $db->error();
                throw new RuntimeException('No se pudo insertar el lote filtrado: ' . ($error['message'] ?? 'error desconocido'));
            }

            $idCabecera = (int) $db->insertID();

            // Detalle por slurry
            $sqlDet = "INSERT INTO slip_production_control_db.lote_slip_slurry
                        (lotes_slip_filtrado_olla_id, lotes_slurry_id, peso_filtrado)
                    VALUES (?, ?, ?)";

            foreach ($filas as $f) {
                $paramsDet = [
                    $idCabecera,
                    (int) $f['lote_id'],
                    (float) $f['peso_filtrado'],
                ];

                if ($db->query($sqlDet, $paramsDet) === false) {
                    $error = $db->error();
                    throw new RuntimeException('No se pudo insertar el detalle del lote: ' . ($error['message'] ?? 'error desconocido'));
                }
            }

            // Marcar slurrys como FILTRADO
            $ids = implode(',', array_map(static function ($f) {
                return (int) $f['lote_id'];
            }, $filas));

            $sqlUpd = "UPDATE slip_production_control_db.lotes_slurry
                       SET estado = 'FILTRADO'
                       WHERE id IN ($ids) AND estado = 'PROCESADO'";

            $db->query($sqlUpd);

            if ($db->affectedRows() !== $cantidad) {
                throw new RuntimeException('No se pudieron actualizar todos los lotes de slurry (estado distinto de PROCESADO).');
            }

            $db->transCommit();

            return [
                'mensaje'   => 'OK',
                'ultimoId'  => $idCabecera,
                'lote_slip' => $loteSlip,
            ];
        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        }
    }

    /**
     * Genera el correlativo combinado BODY-C-YY-XXXX dentro de la misma transacción.
     */
    private function generarCorrelativoFiltrado(int $bodyId): string
    {
        $db   = $this->db;
        $anio = (int) date('y');

        // Codigo del body
        $rowBody = $this->ejecutar($db, 'SELECT codigo FROM slip_production_control_db.cat_body WHERE id = ?', [$bodyId]);

        if (empty($rowBody)) {
            throw new RuntimeException('BODY no encontrado.');
        }

        $codigoBody = (string) $rowBody[0]['codigo'];

        $sqlUpsert = "INSERT INTO slip_production_control_db.correlativos
                        (tipo_lote, body_id, anio, ultimo_numero)
                    VALUES ('FILTRADO', ?, ?, 1)
                    ON DUPLICATE KEY UPDATE ultimo_numero = ultimo_numero + 1";

        if ($db->query($sqlUpsert, [$bodyId, $anio]) === false) {
            $error = $db->error();
            throw new RuntimeException('No se pudo actualizar el correlativo: ' . ($error['message'] ?? 'error desconocido'));
        }

        $row = $this->ejecutar($db, 'SELECT ultimo_numero FROM slip_production_control_db.correlativos WHERE tipo_lote = ? AND body_id = ? AND anio = ?', ['FILTRADO', $bodyId, $anio]);

        if (empty($row)) {
            throw new RuntimeException('No se pudo obtener el correlativo generado.');
        }

        $numero = (int) $row[0]['ultimo_numero'];

        return sprintf('%s-C-%02d-%04d', $codigoBody, $anio, $numero);
    }
}