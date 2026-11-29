<?php

namespace modulos\slip_production\Models;

/**
 * Description of Model
 *
 * @author FAPM
 */
use RuntimeException;

class LotesCargadoSlurryModel extends \App\Models\newModel{
    
    
  //CARGADO SLURRY*****************************************************************************************************************************    
    public function getBodySlip(){
        
        $sql = 'SELECT id, codigo
                FROM slip_production_control_db.cat_body;';

        return $this->ejecutar($this->db, $sql);
    }

    public function getLotesZephrymSelect(){
        
        $sql = 'SELECT id, lote_zephrym
                FROM slip_production_control_db.lotes_zephrym
                ORDER BY id DESC
                LIMIT 3;';

        return $this->ejecutar($this->db, $sql);
    }

    public function getLotesSlurry(){
        
        $sql = "SELECT
                    ls.lote_slurry,
                    cb.codigo AS body,
                    ls.generacion,
                    ls.lote_bcpm,
                    lz.lote_zephrym,
                    ls.lotes_ceramica,
                    ls.lotes_glasfrit,
                    ls.lote_y2o3,
                    ls.lote_baco3,
                    ls.lote_mgo,
                    ls.lote_mnco3,
                    ls.estado,
                    ls.fecha,
                    ls.turno,
                    ls.usuario,
                    ls.badge
                FROM slip_production_control_db.lotes_slurry ls
                LEFT JOIN slip_production_control_db.cat_body cb ON cb.id = ls.body_id
                LEFT JOIN slip_production_control_db.lotes_zephrym lz ON lz.id = ls.lote_zephrym_id
                ORDER BY ls.id DESC;";

        return $this->ejecutar($this->db, $sql);
    }

    public function getBodyCodigo(int $bodyId)
    {
        $sql = "SELECT codigo
                FROM slip_production_control_db.cat_body
                WHERE id = $bodyId";

        $resultado = $this->ejecutar($this->db, $sql);

        if (empty($resultado)) {
            throw new RuntimeException('No se encontró el BODY seleccionado.');
        }

        return $resultado[0]['codigo'];
    }

    public function saveNewCargadoSlurry($datos_form){
        
        $body           = (int) $datos_form['body'];
        $generacion     = (int) $datos_form['generacion'];
        $lote_bcpm      = $datos_form['lote_bcpm'];
        $lotes_zephrym  = $datos_form['lotes_zephrym'];
        $lotes_ceramica = $datos_form['lotes_ceramica'];
        $glas_frit      = $datos_form['glas_frit'];
        $y2O3           = $datos_form['y2O3'];
        $baco3          = $datos_form['baco3'];
        $mgo            = $datos_form['mgo'];
        $mnco3          = $datos_form['mnco3'];
        $username       = $datos_form['username'];
        $badge          = $datos_form['badge'];

        $anio       = (int) date('y');
        $bodyCodigo = $this->getBodyCodigo($body);

        $numero     = $this->generarCorrelativo('SLURRY', $body, $anio);

        $lote_slurry = sprintf('%s-%02d-%04d', $bodyCodigo, $anio, $numero);//Generamos patron 304-26-0001...

        $sql = "INSERT INTO slip_production_control_db.lotes_slurry
                (lote_slurry, body_id, generacion, lote_bcpm, lote_zephrym_id, lotes_ceramica, lotes_glasfrit, lote_y2o3, lote_baco3, lote_mgo, lote_mnco3, fecha, turno, usuario, badge)
                VALUES('$lote_slurry', $body, $generacion, '$lote_bcpm', $lotes_zephrym, '$lotes_ceramica', '$glas_frit', '$y2O3', '$baco3', '$mgo', '$mnco3', CURRENT_DATE, 'T2', '$username', '$badge')";

        return $this->insertar($this->db, $sql);
    }

    public function getLotesSlurryByBody(int $bodyId){
        
    $sql = "SELECT ls.id, ls.lote_slurry
            FROM slip_production_control_db.lotes_slurry ls
            WHERE ls.body_id = $bodyId
            ORDER BY ls.id DESC;";

    return $this->ejecutar($this->db, $sql);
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

