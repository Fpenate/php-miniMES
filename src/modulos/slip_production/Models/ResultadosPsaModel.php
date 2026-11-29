<?php

namespace modulos\slip_production\Models;

/**
 * Description of Model
 *
 * @author FAPM
 */
use RuntimeException;

class ResultadosPsaModel extends \App\Models\newModel{
    

    public function getResultadosPsaAll(){
        
        $sql = "SELECT 	
                        ls.lote_slurry AS lote_slurry,
                        rs.fecha_pruebas,
                        rs.horas,
                        rs.minutos,
                        rs.tiempo_molido,
                        rs.psa_d50_final,
                        rs.psa_d10_final,
                        rs.psa_d90_final,
                        rs.spam, 
                        rs.usuario
                FROM slip_production_control_db.resultados_psa rs
                INNER JOIN slip_production_control_db.lotes_slurry ls ON ls.id = rs.lote_slurry_id";

        return $this->ejecutar($this->db, $sql);
    }


    public function saveNewResultadosPsa($datos_form){

        $lote_slurry_id    = $datos_form['lote_slurry'];
        $horas          = $datos_form['horas'];
        $minutos        = $datos_form['minutos'];
        

        //$tiempo_molido = sprintf('%d.%02d', $horas, $minutos); //muestra horas, minutos ej 7.45
        $tiempo_molido = round($horas + ($minutos/60),2);
        
        $psa_d50_final  = $datos_form['psa_d50_final'];
        $psa_d10_final  = $datos_form['psa_d10_final'];
        $psa_d90_final  = $datos_form['psa_d90_final'];
        
        $spam = $psa_d90_final - $psa_d10_final;
        
        $username       = $datos_form['username'];
        
        
        $db = $this->db;
        $db->transBegin();
        
        try {
        
        $sql = "INSERT INTO slip_production_control_db.resultados_psa
                (lote_slurry_id, fecha_pruebas, horas, minutos, tiempo_molido, psa_d50_final, psa_d10_final, psa_d90_final, spam, usuario, create_at)
                VALUES($lote_slurry_id, CURRENT_DATE, $horas, $minutos, $tiempo_molido, $psa_d50_final, $psa_d10_final, $psa_d90_final, $spam, '$username', CURRENT_TIMESTAMP);";

        //return $this->insertar($this->db, $sql);
        $db->query($sql);
        
        // Si DBDebug está inactivo, validamos manualmente
            if ($db->transStatus() === false) {
                $dbError = $this->getDbError($db);
                $db->transRollback();
                return [
                    "mensaje"  => "ERROR",
                    "error"    => "No se pudo guardar el Resultado PSA: " . $dbError,
                    "ultimoId" => 0
                ];
            }

            $ultimoId = $db->insertID();
            
            // ---- UPDATE del estado del lote de slurry ----
            $sqlUpdate = "UPDATE slip_production_control_db.lotes_slurry
                            SET estado = 'PROCESADO'
                            WHERE id = $lote_slurry_id AND estado = 'MOLIENDA'";

            $db->query($sqlUpdate);

            if ($db->transStatus() === false) {
                $dbError = $this->getDbError($db);
                $db->transRollback();
                return [
                    "mensaje"  => "ERROR". $dbError,
                    "error"    => "No se pudo actualizar el estado del lote: " . $dbError,
                    "ultimoId" => 0
                ];
            }

            // ----verificar que el UPDATE realmente afecto una fila ----
            if ($db->affectedRows() === 0) {
                $db->transRollback();
                return [
                    "mensaje"  => "ERROR",
                    "error"    => "El lote no existe o ya se encuentra en estado PROCESADO.",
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

    
}

