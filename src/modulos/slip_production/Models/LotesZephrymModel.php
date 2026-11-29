<?php

namespace modulos\slip_production\Models;

/**
 * Description of Model
 *
 * @author FAPM
 */
use RuntimeException;

class LotesZephrymModel extends \App\Models\newModel{
    
 //ZEPHRYM*****************************************************************************************************************************
    
    public function getLotesZephrymAll(){
        
        $sql = "SELECT lote_zephrym, lote_bcpm, lote_hypermer_mp, lod, visc_44, visc_800, fecha, usuario, badge
                FROM slip_production_control_db.lotes_zephrym;";

        return $this->ejecutar($this->db, $sql);
    }
    
    
        public function saveNewLoteZephrym($datos_form){
        
        $lote_bcpm      = $datos_form['lote_bcpm'];
        $lote_hypermer  = $datos_form['lote_hypermer'];
        $lod            = $datos_form['lod'];
        $Visc_44_seg    = $datos_form['Visc_44_seg'];
        $Visc_800_seg   = $datos_form['Visc_800_seg'];
        $username       = $datos_form['username'];
        $badge          = $datos_form['badge'];

        $anio       = (int) date('y');
        $numero     = $this->generarCorrelativo('ZEPHRYM', 0, $anio);
        $prefijo = ''; //ZEPHRYM no tiene prefijo

        $lote_zephrym = sprintf('%s%02d-%04d', $prefijo, $anio, $numero);//GENERAMOS EL PATRON 26-0001...

        $sql = "INSERT INTO slip_production_control_db.lotes_zephrym
                (lote_zephrym, lote_bcpm, lote_hypermer_mp, lod, visc_44, visc_800, fecha, usuario, badge)
                VALUES('$lote_zephrym', '$lote_bcpm', '$lote_hypermer', $lod, $Visc_44_seg, $Visc_800_seg, CURRENT_DATE, '$username', '$badge');";

        return $this->insertar($this->db, $sql);
    }
    

    
    //CORRELATIVO*****************************************************************************************************************************
    public function generarCorrelativo(string $tipoLote, int $idCatalogo = 0, string $pefijo = ''){
        
        $anio = (int) date('y');
        $db   = $this->db;

        $db->transBegin();

        try {
            $sqlUpsert = "INSERT INTO slip_production_control_db.correlativos
                                (tipo_lote, body_id, anio, ultimo_numero)
                            VALUES('$tipoLote', $idCatalogo, $anio, 1)
                            ON DUPLICATE KEY UPDATE ultimo_numero = ultimo_numero + 1";

            $resultadoUpsert = $db->query($sqlUpsert);

            if ($resultadoUpsert === false) {
                $error = $db->error();

                throw new RuntimeException('No se pudo actualizar el correlativo: ' . ($error['message'] ?? 'error desconocido'));
            }

            $sqlSelect = "SELECT ultimo_numero
                          FROM slip_production_control_db.correlativos
                          WHERE tipo_lote='$tipoLote' AND body_id = $idCatalogo AND anio = $anio";

            $resultado = $this->ejecutar($db, $sqlSelect);

            if (empty($resultado)) {
                throw new RuntimeException('No se pudo obtener el correlativo generado.');
            }

            $numero = (int) $resultado[0]['ultimo_numero'];

            $db->transCommit();

            return $numero;
        } catch (\Throwable $e) {
            $db->transRollback();

            throw $e;
        }
    }

    public function existeFilaCorrelativo(string $tipoLote, int $idCatalogo, int $anio)
    {
        $sql = "SELECT ultimo_numero FROM slip_production_control_db.correlativos
                WHERE tipo_lote='$tipoLote' AND body_id = $idCatalogo AND anio=$anio";

        $resultado = $this->ejecutar($this->db, $sql);

        return $resultado[0] ?? null;
    }

    
}

