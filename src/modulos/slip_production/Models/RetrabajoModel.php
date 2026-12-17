<?php

namespace modulos\slip_production\Models;

use RuntimeException;

/**
 * RETRABAJO DE SLIP
 * Genera el lote de retrabajo con el formato BODY-R-YY-XXXX (ej. 304-R-26-0001)
 * e inserta una fila por olla con su número y peso.
 */
class RetrabajoModel extends \App\Models\newModel
{
    /**
     * Listado de lotes de retrabajo para el index.
     */
    public function getRetrabajos(): array
    {
        $sql = "SELECT
                    r.id,
                    r.lote_retrabajo,
                    cb.codigo AS body,
                    r.peso_total,
                    r.estado,
                    r.fecha,
                    r.usuario,
                    r.badge,
                    (SELECT COUNT(*) FROM slip_production_control_db.retrabajo_ollas o
                      WHERE o.retrabajo_id = r.id) AS num_ollas,
                    (SELECT GROUP_CONCAT(CONCAT(o.numero_olla, ': ', o.peso) ORDER BY o.numero_olla SEPARATOR ', ')
                       FROM slip_production_control_db.retrabajo_ollas o
                      WHERE o.retrabajo_id = r.id) AS detalle_ollas
                FROM slip_production_control_db.retrabajo r
                LEFT JOIN slip_production_control_db.cat_body cb ON cb.id = r.body_id
                ORDER BY r.id DESC;";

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
     * Guarda un lote de retrabajo y sus ollas en una sola transacción.
     *
     * @param array $datos {
     *     body_id:int,
     *     ollas:array<int, array{numero:int|string, peso:int|string|float}>,
     *     username:string, badge:string
     * }
     * @return array{mensaje:string,ultimoId:int,lote_retrabajo?:string,peso_total?:float,error?:string}
     */
    public function saveNewRetrabajo(array $datos): array
    {
        $bodyId = (int) ($datos['body_id'] ?? 0);
        $ollas  = (array) ($datos['ollas'] ?? []);

        if ($bodyId <= 0) {
            return ['mensaje' => 'ERROR', 'error' => 'Debe seleccionar un BODY.', 'ultimoId' => 0];
        }

        if (count($ollas) === 0) {
            return ['mensaje' => 'ERROR', 'error' => 'Debe agregar al menos una olla.', 'ultimoId' => 0];
        }

        $ollasNormalizadas = [];
        $numerosVistos     = [];
        $pesoTotal         = 0.0;
        $fila              = 0;

        foreach ($ollas as $olla) {
            $fila++;
            $numero = filter_var($olla['numero'] ?? null, FILTER_VALIDATE_INT);
            $peso   = $olla['peso'] ?? null;

            if ($numero === false || $numero <= 0) {
                return [
                    'mensaje'  => 'ERROR',
                    'error'    => 'El número de olla de la fila ' . $fila . ' debe ser un entero mayor que 0.',
                    'ultimoId' => 0,
                ];
            }

            if (isset($numerosVistos[$numero])) {
                return [
                    'mensaje'  => 'ERROR',
                    'error'    => 'El número de olla ' . $numero . ' está repetido.',
                    'ultimoId' => 0,
                ];
            }

            if (!is_numeric($peso) || (float) $peso <= 0) {
                return [
                    'mensaje'  => 'ERROR',
                    'error'    => 'El peso de la olla ' . $numero . ' debe ser mayor que 0.',
                    'ultimoId' => 0,
                ];
            }

            $numerosVistos[$numero] = true;
            $pesoRedondeado         = round((float) $peso, 2);

            $ollasNormalizadas[] = [
                'numero' => $numero,
                'peso'   => $pesoRedondeado,
            ];

            $pesoTotal += $pesoRedondeado;
        }

        $pesoTotal = round($pesoTotal, 2);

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

            $codigoBody = (string) $rowBody[0]['codigo'];

            // 2. Correlativo BODY-R-YY-XXXX
            $loteRetrabajo = $this->generarCorrelativoRetrabajo($bodyId, $codigoBody);

            // 3. Cabecera
            $sqlCab = "INSERT INTO slip_production_control_db.retrabajo
                            (lote_retrabajo, body_id, peso_total, estado,
                             fecha, usuario, badge)
                       VALUES (?, ?, ?, 'ACTIVO', CURRENT_DATE, ?, ?)";

            $paramsCab = [
                $loteRetrabajo,
                $bodyId,
                $pesoTotal,
                (string) ($datos['username'] ?? ''),
                (string) ($datos['badge'] ?? ''),
            ];

            if ($db->query($sqlCab, $paramsCab) === false) {
                $error = $db->error();
                throw new RuntimeException('No se pudo insertar el lote de retrabajo: ' . ($error['message'] ?? 'error desconocido'));
            }

            $idRetrabajo = (int) $db->insertID();

            // 4. Ollas
            $sqlOlla = "INSERT INTO slip_production_control_db.retrabajo_ollas
                            (retrabajo_id, numero_olla, peso)
                        VALUES (?, ?, ?)";

            foreach ($ollasNormalizadas as $olla) {
                if ($db->query($sqlOlla, [$idRetrabajo, $olla['numero'], $olla['peso']]) === false) {
                    $error = $db->error();
                    throw new RuntimeException('No se pudo insertar la olla ' . $olla['numero'] . ': ' . ($error['message'] ?? 'error desconocido'));
                }
            }

            $db->transCommit();

            return [
                'mensaje'        => 'OK',
                'ultimoId'       => $idRetrabajo,
                'lote_retrabajo' => $loteRetrabajo,
                'peso_total'     => $pesoTotal,
            ];
        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        }
    }

    /**
     * Genera el correlativo BODY-R-YY-XXXX para el año actual.
     */
    private function generarCorrelativoRetrabajo(int $bodyId, string $codigoBody): string
    {
        $db   = $this->db;
        $anio = (int) date('y');

        $sqlUpsert = "INSERT INTO slip_production_control_db.correlativos
                        (tipo_lote, body_id, anio, ultimo_numero)
                    VALUES ('RETRABAJO', ?, ?, 1)
                    ON DUPLICATE KEY UPDATE ultimo_numero = ultimo_numero + 1";

        if ($db->query($sqlUpsert, [$bodyId, $anio]) === false) {
            $error = $db->error();
            throw new RuntimeException('No se pudo actualizar el correlativo: ' . ($error['message'] ?? 'error desconocido'));
        }

        $row = $this->ejecutar(
            $db,
            'SELECT ultimo_numero FROM slip_production_control_db.correlativos
              WHERE tipo_lote = ? AND body_id = ? AND anio = ?',
            ['RETRABAJO', $bodyId, $anio]
        );

        if (empty($row)) {
            throw new RuntimeException('No se pudo obtener el correlativo generado.');
        }

        $numero = (int) $row[0]['ultimo_numero'];

        return sprintf('%s-R-%02d-%04d', $codigoBody, $anio, $numero);
    }
}
