<?php

namespace modulos\slip_production\Models;

/**
 * Description of Model
 *
 * @author FAPM
 */
use RuntimeException;

class MoliendaSlurryModel extends \App\Models\newModel{
    
  //MOLIEDNDA SLURRY NETZSCH***************************************************************************************************************************** 
    public function getBodySlipA(){
        
        $sql = 'SELECT id, codigo
                FROM slip_production_control_db.cat_body;';

        return $this->ejecutar($this->db, $sql);
    }
    
    
    public function getLotesMoliendaSlurryByTipoMolino($tipo_molino){
        
        $sql = "SELECT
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
                AND m.tipo_molino = '$tipo_molino' 
                ORDER BY m.id DESC;";

        return $this->ejecutar($this->db, $sql);
    }

    

    public function saveNewMoliendaSlurryNetzsch($datos_form){

        $lote_slurry_id         = (int) $datos_form['lote_slurry'];
        $psa_d50_inicial        = $datos_form['psa_d50_inicial'];
        $psa_d10_inicial        = $datos_form['psa_d10_inicial'];
        $psa_d90_inicial        = $datos_form['psa_d90_inicial'];
        $loi_inicial            = $datos_form['loi_inicial'];
        $rpm_bomba              = $datos_form['rpm_bomba'];
        $rpm_agitador           = $datos_form['rpm_agitador'];
        $temperatura            = $datos_form['temperatura'];
        $presion                = $datos_form['presion'];
        $potencia               = $datos_form['potencia'];
        $tiempo_llenado_jarra   = $datos_form['tiempo_llenado_jarra'];
        $username               = $datos_form['username'];
        $badge                  = $datos_form['badge'];

        $tipo_molino = "NETZSCH";

        if ($lote_slurry_id <= 0) {
            return ["mensaje" => "ERROR", "error" => "Debe seleccionar un lote de SLURRY valido.", "ultimoId" => 0];
        }

        if ((float) $tiempo_llenado_jarra <= 0) {
            return ["mensaje" => "ERROR", "error" => "El tiempo de llenado de jarra debe ser mayor a cero.", "ultimoId" => 0];
        }

        $flujo = 1 / (float) $tiempo_llenado_jarra;

        $db = $this->db;
        $db->transBegin();

        try {
            
            $sql = "INSERT INTO slip_production_control_db.molienda_slurry
                    (lote_slurry_id, tipo_molino, fecha_inicio, psa_d50_inicial, psa_d10_inicial, psa_d90_inicial, loi_inicial, rpm_bomba, rpm_agitador, temperatura, presion, potencia, tiempo_llenado_jarra, flujo, usuario, badge, create_at)
                    VALUES($lote_slurry_id, '$tipo_molino', CURRENT_DATE, $psa_d50_inicial, $psa_d10_inicial, $psa_d90_inicial, $loi_inicial, $rpm_bomba, $rpm_agitador, $temperatura, $presion, $potencia, $tiempo_llenado_jarra, $flujo, '$username', '$badge', CURRENT_TIMESTAMP);";

            $db->query($sql);

            // Si DBDebug está inactivo, validamos manualmente
            if ($db->transStatus() === false) {
                $dbError = $this->getDbError($db);
                $db->transRollback();
                return [
                    "mensaje"  => "ERROR",
                    "error"    => "No se pudo guardar la molienda: " . $dbError,
                    "ultimoId" => 0
                ];
            }

            $ultimoId = $db->insertID();

            // ---- UPDATE del estado del lote de slurry ----
            $sqlUpdate = "UPDATE slip_production_control_db.lotes_slurry
                            SET estado = 'MOLIENDA'
                            WHERE id = $lote_slurry_id AND estado = 'ACTIVO'";

            $db->query($sqlUpdate);

            if ($db->transStatus() === false) {
                $dbError = $this->getDbError($db);
                $db->transRollback();
                return [
                    "mensaje"  => "ERROR",
                    "error"    => "No se pudo actualizar el estado del lote de slurry: " . $dbError,
                    "ultimoId" => 0
                ];
            }

            // ----verificar que el UPDATE realmente afecto una fila ----
            if ($db->affectedRows() === 0) {
                $db->transRollback();
                return [
                    "mensaje"  => "ERROR",
                    "error"    => "El lote de slurry no existe o ya se encuentra en estado MOLIENDA.",
                    "ultimoId" => 0
                ];
            }

            // ----confirmar la transaccion ----
            $db->transCommit(); 

            return [
                "mensaje"  => "OK",
                "error"    => null,
                "ultimoId" => $ultimoId
            ];

        } catch (\Throwable $e) {

            $db->transRollback();

            return [
                "mensaje"  => "ERROR",
                "error"    => "Error de Base de Datos: " . $e->getMessage(),
                "ultimoId" => 0
            ];
        }
    }

/**
 * Devuelve el ultimo mensaje de error de la conexion.
 */
    public function getDbError($db): string
    {
        $error = $db->error();
        // Si existe un mensaje en el array de errores lo retornamos, de lo contrario usamos un fallback
        if (!empty($error['message'])) {
            return $error['message'];
        }

        //verificamos si existe un error de conexión directo en el driver de MySQLi
        $mysqli = $db->connID;
        if ($mysqli instanceof \mysqli && !empty($mysqli->error)) {
            return $mysqli->error;
        }

        return 'error desconocido o consulta inválida';
    }

   public function getLotesSlurryByBodyActivo(int $bodyId){
        
    $sql = "SELECT ls.id, ls.lote_slurry
                FROM slip_production_control_db.lotes_slurry ls
                WHERE ls.body_id = $bodyId AND ls.estado = 'ACTIVO'
                ORDER BY ls.id DESC;";

    return $this->ejecutar($this->db, $sql);
    }
    
       public function getLotesSlurryByBodyProcesado(int $bodyId, string $estado){
        
    $sql = "SELECT ls.id, ls.lote_slurry
                FROM slip_production_control_db.lotes_slurry ls
                WHERE ls.body_id = $bodyId AND ls.estado = '$estado'
                ORDER BY ls.id DESC;";

    return $this->ejecutar($this->db, $sql);
    }
    
    
//MOLIEDNDA SLURRY SWECO***************************************************************************************************************************** 
    
    public function saveNewMoliendaSlurrySweco($datos_form){

        $lote_slurry_id         = (int) $datos_form['lote_slurry'];
        $psa_d50_inicial        = $datos_form['psa_d50_inicial'];
        $psa_d10_inicial        = $datos_form['psa_d10_inicial'];
        $psa_d90_inicial        = $datos_form['psa_d90_inicial'];
        $loi_inicial            = $datos_form['loi_inicial'];
        $username               = $datos_form['username'];
        $badge                  = $datos_form['badge'];

        $tipo_molino = "SWECO";

        if ($lote_slurry_id <= 0) {
            return ["mensaje" => "ERROR", "error" => "Debe seleccionar un lote de SLURRY valido.", "ultimoId" => 0];
        }

        $db = $this->db;
        $db->transBegin();

        try {
            
            $sql = "INSERT INTO slip_production_control_db.molienda_slurry
                    (lote_slurry_id, tipo_molino, fecha_inicio, psa_d50_inicial, psa_d10_inicial, psa_d90_inicial, loi_inicial, usuario, badge, create_at)
                    VALUES($lote_slurry_id, '$tipo_molino', CURRENT_DATE, $psa_d50_inicial, $psa_d10_inicial, $psa_d90_inicial, $loi_inicial, '$username', '$badge', CURRENT_TIMESTAMP);";

            $db->query($sql);

            // Si DBDebug está inactivo, validamos manualmente
            if ($db->transStatus() === false) {
                $dbError = $this->getDbError($db);
                $db->transRollback();
                return [
                    "mensaje"  => "ERROR",
                    "error"    => "No se pudo guardar la molienda: " . $dbError,
                    "ultimoId" => 0
                ];
            }

            $ultimoId = $db->insertID();

            // ---- UPDATE del estado del lote de slurry ----
            $sqlUpdate = "UPDATE slip_production_control_db.lotes_slurry
                            SET estado = 'MOLIENDA'
                            WHERE id = $lote_slurry_id AND estado = 'ACTIVO'";

            $db->query($sqlUpdate);

            if ($db->transStatus() === false) {
                $dbError = $this->getDbError($db);
                $db->transRollback();
                return [
                    "mensaje"  => "ERROR",
                    "error"    => "No se pudo actualizar el estado del lote de slurry: " . $dbError,
                    "ultimoId" => 0
                ];
            }

            // ----verificar que el UPDATE realmente afecto una fila ----
            if ($db->affectedRows() === 0) {
                $db->transRollback();
                return [
                    "mensaje"  => "ERROR",
                    "error"    => "El lote de slurry no existe o ya se encuentra en estado MOLIENDA.",
                    "ultimoId" => 0
                ];
            }

            // ----confirmar la transaccion ----
            $db->transCommit(); 

            return [
                "mensaje"  => "OK",
                "error"    => null,
                "ultimoId" => $ultimoId
            ];

        } catch (\Throwable $e) {

            $db->transRollback();

            return [
                "mensaje"  => "ERROR",
                "error"    => "Error de Base de Datos: " . $e->getMessage(),
                "ultimoId" => 0
            ];
        }
    }
    
//SERVICES
    public function getLotesMoliendaSlurryByEstadoAll($estado){
        
        $sql = "SELECT
                    ls.id,
                    ls.lote_slurry
                FROM slip_production_control_db.molienda_slurry m
                INNER JOIN slip_production_control_db.lotes_slurry ls ON ls.id = m.lote_slurry_id
                INNER JOIN slip_production_control_db.cat_body cb ON cb.id = ls.body_id AND ls.estado = '$estado' ";

        return $this->ejecutar($this->db, $sql);
    }

    
}


