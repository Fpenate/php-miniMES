<?php

namespace modulos\slip_production\Models;

/**
 * Description of Model
 *
 * @author FAPM
 */
class SlipProductionModel extends \App\Models\newModel {
    
    function getBodySlip(){
        
        $sql = "SELECT id, codigo
                FROM slip_production_control_db.cat_body;";
        
        $resul = $this->ejecutar($this->db, $sql);
        
        return $resul;         
    }
    
    
    function getLotesZephrym(){
        
        $sql = "SELECT id, lote_zephrym
                FROM slip_production_control_db.lotes_zephrym
                ORDER BY id DESC
                LIMIT 3;";
        
        $resul = $this->ejecutar($this->db, $sql);
        
        return $resul;         
    }
    
   function saveNewCargadoSlurry($datos_form){
        
        $body = $datos_form['body'];
        $generacion = $datos_form['generacion'];
        $lote_bcpm = $datos_form['lote_bcpm'];
        $lotes_zephrym = $datos_form['lotes_zephrym'];
        $lotes_ceramica = $datos_form['lotes_ceramica'];
        $glas_frit = $datos_form['glas_frit'];
        $y2O3 = $datos_form['y2O3'];
        $baco3 = $datos_form['baco3'];
        $mgo = $datos_form['mgo'];
        $mnco3 = $datos_form['mnco3'];
        $username = $datos_form['username'];
        $badge = $datos_form['badge'];


        $sql = "INSERT INTO slip_production_control_db.lotes_slurry
                (lote_slurry, body_id, generacion, lote_bcpm, lote_zephrym_id, lotes_ceramica, lotes_glasfrit, lote_y2o3, lote_baco3, lote_mgo, lote_mnco3, fecha, turno, usuario, badge)
                
                VALUES('789101118', $body, $generacion, '$lote_bcpm', $lotes_zephrym, '$lotes_ceramica', '$glas_frit', '$y2O3', '$baco3', '$mgo', '$mnco3', CURRENT_DATE, 'T2', '$username', '$badge')";
   
       $resultado =  $this->insertar($this->db, $sql); 
       
       return $resultado;

    }
    
    function generarCorrelativo(string $tipoLote, int $idCatalogo = 0, string $pefijo = ''){
        
        $anio = (int) date('y');
        
        $filaCorrelativo = $this->existeFilaCorrelativo($tipoLote, $idCatalogo, $anio);
        
        if ($filaCorrelativo === null) {
        
            $sql = "INSERT INTO slip_production_control_db.correlativos
                        (tipo_lote, body_id, anio, ultimo_numero)
                        VALUES('$tipoLote', $idCatalogo, $anio, 0)";
            
            $this->insertar($this->db, $sql);
        
            if ($filaCorrelativo === null) {
                        throw new RuntimeException('No se pudo inicializar el contador de correlativos.');
                    }
        }
         
    }
    
    function existeFilaCorrelativo(string $tipoLote, int $idCatalogo, int $anio)
    {
        $sql = "SELECT ultimo_numero FROM slip_production_control_db.correlativos
                WHERE tipo_lote='$tipoLote' AND body_id = $idCatalogo  AND anio=$anio";
        
        $resultado =  $this->ejecutar($this->db, $sql); 
        

        
            $sql1 = "INSERT INTO slip_production_control_db.correlativos
                        (tipo_lote, body_id, anio, ultimo_numero)
                        VALUES('$tipoLote', $idCatalogo, $anio, 0)";
            
            $resultado1 = $this->insertar($this->db, $sql1);
        
            if ($resultado === null) {
                        throw new RuntimeException('No se pudo inicializar el contador de correlativos.');
                    }
        
        
    }
    
}

