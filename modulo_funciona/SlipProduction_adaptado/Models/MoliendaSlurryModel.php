<?php

namespace Modulos\SlipProduction\Models;

use RuntimeException;

class MoliendaSlurryModel extends \App\Models\newModel
{
    public function getBodySlip()
    {
        $sql = 'SELECT id, codigo
                FROM slip_production_control_db.cat_body;';

        return $this->ejecutar($this->db, $sql);
    }

    public function getLotesSlurryActivos()
    {
        $sql = 'SELECT
                    ls.id,
                    ls.lote_slurry,
                    ls.body_id,
                    cb.codigo AS body
                FROM slip_production_control_db.lotes_slurry ls
                INNER JOIN slip_production_control_db.cat_body cb ON cb.id = ls.body_id
                WHERE ls.estado = \'ACTIVO\'
                ORDER BY ls.id DESC;';

        return $this->ejecutar($this->db, $sql);
    }

    public function getMoliendasSlurry()
    {
        $sql = 'SELECT
                    m.id,
                    ls.lote_slurry,
                    cb.codigo AS body,
                    m.tipo_molino,
                    m.fecha_inicio,
                    m.psa_d50_inicial,
                    m.psa_d10_inicial,
                    m.psa_d90_inicial,
                    m.loi_inicial,
                    m.rpm_bomba,
                    m.rpm_agitador,
                    m.temperatura,
                    m.presion,
                    m.potencia,
                    m.tiempo_llenado_jarra,
                    m.flujo,
                    m.usuario,
                    m.badge,
                    m.create_at
                FROM slip_production_control_db.molienda_slurry m
                INNER JOIN slip_production_control_db.lotes_slurry ls ON ls.id = m.lote_slurry_id
                INNER JOIN slip_production_control_db.cat_body cb ON cb.id = ls.body_id
                ORDER BY m.id DESC;';

        return $this->ejecutar($this->db, $sql);
    }

    public function saveMoliendaNetzsch($datos_form)
    {
        $body                 = (int) ($datos_form['body'] ?? 0);
        $loteSlurryId         = (int) ($datos_form['lote_slurry_id'] ?? 0);
        $psaD50               = trim((string) ($datos_form['psa_d50_inicial'] ?? ''));
        $psaD10               = trim((string) ($datos_form['psa_d10_inicial'] ?? ''));
        $psaD90               = trim((string) ($datos_form['psa_d90_inicial'] ?? ''));
        $loi                  = trim((string) ($datos_form['loi_inicial'] ?? ''));
        $rpmBomba             = trim((string) ($datos_form['rpm_bomba'] ?? ''));
        $rpmAgitador          = trim((string) ($datos_form['rpm_agitador'] ?? ''));
        $temperatura          = trim((string) ($datos_form['temperatura'] ?? ''));
        $presion              = trim((string) ($datos_form['presion'] ?? ''));
        $potencia             = trim((string) ($datos_form['potencia'] ?? ''));
        $tiempoLlenadoJarra   = trim((string) ($datos_form['tiempo_llenado_jarra'] ?? ''));

        $errores = [];

        if ($body <= 0) {
            $errores[] = 'El BODY es obligatorio.';
        }

        if ($loteSlurryId <= 0) {
            $errores[] = 'El lote de slurry es obligatorio.';
        }

        if (!$this->esDecimal($psaD50, 4) || (float) $psaD50 < 0 || (float) $psaD50 > 99.9999) {
            $errores[] = 'El PSA D50 inicial debe ser numérico, con hasta 4 decimales y máximo 99.9999.';
        }

        if (!$this->esDecimal($psaD10, 4) || (float) $psaD10 < 0 || (float) $psaD10 > 99.9999) {
            $errores[] = 'El PSA D10 inicial debe ser numérico, con hasta 4 decimales y máximo 99.9999.';
        }

        if (!$this->esDecimal($psaD90, 4) || (float) $psaD90 < 0 || (float) $psaD90 > 99.9999) {
            $errores[] = 'El PSA D90 inicial debe ser numérico, con hasta 4 decimales y máximo 99.9999.';
        }

        if (!$this->esDecimal($loi, 2) || (float) $loi < 0 || (float) $loi > 9999.99) {
            $errores[] = 'El LOI inicial debe ser numérico, con hasta 2 decimales y máximo 9999.99.';
        }

        if (!$this->esEntero($rpmBomba, 4)) {
            $errores[] = 'Las RPM de bomba deben ser un número entero de hasta 4 dígitos.';
        }

        if (!$this->esEntero($rpmAgitador, 4)) {
            $errores[] = 'Las RPM de agitador deben ser un número entero de hasta 4 dígitos.';
        }

        if (!$this->esDecimal($temperatura, 2) || (float) $temperatura < 0 || (float) $temperatura > 9999.99) {
            $errores[] = 'La temperatura debe ser numérica, con hasta 2 decimales y máximo 9999.99.';
        }

        if (!$this->esDecimal($presion, 2) || (float) $presion < 0 || (float) $presion > 9999.99) {
            $errores[] = 'La presión debe ser numérica, con hasta 2 decimales y máximo 9999.99.';
        }

        if (!$this->esDecimal($potencia, 2) || (float) $potencia < 0 || (float) $potencia > 9999.99) {
            $errores[] = 'La potencia debe ser numérica, con hasta 2 decimales y máximo 9999.99.';
        }

        if (!$this->esDecimal($tiempoLlenadoJarra, 2) || (float) $tiempoLlenadoJarra <= 0 || (float) $tiempoLlenadoJarra > 9999.99) {
            $errores[] = 'El tiempo de llenado de jarra debe ser numérico, mayor que cero, con hasta 2 decimales y máximo 9999.99.';
        }

        if (!empty($errores)) {
            return [
                'success' => false,
                'message' => implode(' ', $errores),
            ];
        }

        $flujo = 1 / (float) $tiempoLlenadoJarra;

        if ($flujo > 99.99999999) {
            return [
                'success' => false,
                'message' => 'El tiempo de llenado es demasiado bajo; el flujo calculado supera el máximo permitido.',
            ];
        }

        $psaD50             = number_format((float) $psaD50, 4, '.', '');
        $psaD10             = number_format((float) $psaD10, 4, '.', '');
        $psaD90             = number_format((float) $psaD90, 4, '.', '');
        $loi                = number_format((float) $loi, 2, '.', '');
        $rpmBomba           = (int) $rpmBomba;
        $rpmAgitador        = (int) $rpmAgitador;
        $temperatura        = number_format((float) $temperatura, 2, '.', '');
        $presion            = number_format((float) $presion, 2, '.', '');
        $potencia           = number_format((float) $potencia, 2, '.', '');
        $tiempoLlenadoJarra = number_format((float) $tiempoLlenadoJarra, 2, '.', '');
        $flujo              = number_format($flujo, 8, '.', '');

        $db = $this->db;
        $db->transBegin();

        try {
            $sqlLote = "SELECT id, body_id, estado
                        FROM slip_production_control_db.lotes_slurry
                        WHERE id = $loteSlurryId
                        FOR UPDATE";

            $lote = $this->ejecutar($db, $sqlLote);

            if (empty($lote)) {
                throw new RuntimeException('El lote de slurry seleccionado no existe.');
            }

            if ($lote[0]['estado'] !== 'ACTIVO') {
                throw new RuntimeException('El lote de slurry seleccionado no está en estado ACTIVO.');
            }

            if ((int) $lote[0]['body_id'] !== $body) {
                throw new RuntimeException('El lote de slurry seleccionado no pertenece al BODY indicado.');
            }

            $sqlExiste = "SELECT id
                          FROM slip_production_control_db.molienda_slurry
                          WHERE lote_slurry_id = $loteSlurryId
                          LIMIT 1";

            if (!empty($this->ejecutar($db, $sqlExiste))) {
                throw new RuntimeException('Ya existe una molienda registrada para el lote de slurry seleccionado.');
            }

            $usuario = $db->escape((string) ($datos_form['username'] ?? ''));
            $badge   = $db->escape((string) ($datos_form['badge'] ?? ''));

            $sqlInsert = "INSERT INTO slip_production_control_db.molienda_slurry
                            (lote_slurry_id, tipo_molino, fecha_inicio,
                             psa_d50_inicial, psa_d10_inicial, psa_d90_inicial, loi_inicial,
                             rpm_bomba, rpm_agitador, temperatura, presion, potencia,
                             tiempo_llenado_jarra, flujo, usuario, badge)
                          VALUES
                            ($loteSlurryId, 'NETZSCH', CURRENT_DATE,
                             $psaD50, $psaD10, $psaD90, $loi,
                             $rpmBomba, $rpmAgitador, $temperatura, $presion, $potencia,
                             $tiempoLlenadoJarra, $flujo, $usuario, $badge)";

            $resultadoInsert = $db->query($sqlInsert);

            if ($resultadoInsert === false) {
                $error = $db->error();

                throw new RuntimeException('No se pudo guardar la molienda: ' . ($error['message'] ?? 'error desconocido'));
            }

            $moliendaId = (int) $db->insertID();

            $sqlUpdate = "UPDATE slip_production_control_db.lotes_slurry
                          SET estado = 'MOLIENDA'
                          WHERE id = $loteSlurryId AND estado = 'ACTIVO'";

            $resultadoUpdate = $db->query($sqlUpdate);

            if ($resultadoUpdate === false) {
                $error = $db->error();

                throw new RuntimeException('No se pudo actualizar el estado del lote: ' . ($error['message'] ?? 'error desconocido'));
            }

            if ($db->affectedRows() !== 1) {
                throw new RuntimeException('No se pudo actualizar el estado del lote de slurry.');
            }

            $db->transCommit();

            return [
                'success' => true,
                'message' => 'Molienda NETZSCH registrada correctamente.',
                'id'      => $moliendaId,
            ];
        } catch (\Throwable $e) {
            $db->transRollback();

            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    private function esDecimal(string $valor, int $decimales): bool
    {
        return preg_match('/^\d+(\.\d{1,' . $decimales . '})?$/', $valor) === 1;
    }

    private function esEntero(string $valor, int $maxDigitos): bool
    {
        return preg_match('/^\d{1,' . $maxDigitos . '}$/', $valor) === 1;
    }
}
