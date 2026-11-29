<?php
namespace modulos\slip_production\Controllers;

use App\Controllers\BaseController;
use modulos\slip_production\Models\SlipProductionModel;



class SlipProductionController extends BaseController{
     
    public function __construct() {
        $this->db = new SlipProductionModel();
    }
    
    protected function evaluarSesion($evaluar = true) { 
        parent::evaluarSesion($evaluar); 
    }
   
//*******************************************************************************************************************

    public function index(){

        $parameters['titulo'] = 'Cargado de Slurry';
        return $this->newView('modulos\slip_production\Views\cargado_de_slurry_index.php',$parameters,true);
    }
    
    
    public function newCargadoSlurryForm(){
        
        $body = $this-> db->getBodySlip();
        $lotes_zephrym = $this-> db->getLotesZephrym();
        $parameters['body'] = $body;
        $parameters['lotes_zephrym'] = $lotes_zephrym;
        $parameters['titulo'] = 'Nuevo Cargado de Slurry';
        return $this->newView('modulos\slip_production\Views\new_cargado_slurry_form.php',$parameters,true);
    }
    
    
    public function newCargadoSlurrySave(){
        
         $this->db->existeFilaCorrelativo("ZEPHRYM",1,28);
        
        $body = $this->request->getPost("body");
        $generacion    = $this->request->getPost("generacion"); 
        $lote_bcpm    = $this->request->getPost("lote_bcpm"); 
        $lotes_zephrym    = $this->request->getPost("lotes_zephrym"); 
        
        $lotes_ceramica_array = $this->request->getPost("lotes_ceramica_array");
        $lotes_ceramica = implode(", ",$lotes_ceramica_array); //convertimos el array de datos a string separados por coma ','
        
        $glas_frit_array = $this->request->getPost("glas_frit_array");
        $glas_frit = implode(", ",$glas_frit_array); //convertimos el array de datos a string separados por coma ','
            
        $y2O3    = $this->request->getPost("y2O3");     
        $baco3    = $this->request->getPost("baco3");     
        $mgo    = $this->request->getPost("mgo");     
        $mnco3    = $this->request->getPost("mnco3");
        
        $username = session()->get('username');
        $badge = session()->get('badge');
        
        $datos_form = [
                'body' => $body,
                'generacion' => $generacion,
                'lote_bcpm' => $lote_bcpm,
                'lotes_zephrym' => $lotes_zephrym,
                'lotes_ceramica' => $lotes_ceramica,
                'glas_frit' => $glas_frit,
                'y2O3' => $y2O3,
                'baco3' => $baco3,
                'mgo' => $mgo,
                'mnco3' => $mnco3,
                'username' => $username,
                'badge' => $badge,
                ]; 
            
        try {
            
            $resultado = $this->db->saveNewCargadoSlurry($datos_form);
           
            
            if ($resultado ) {
                return $this->response->setJson([
                    'success' => true,
                    'message' => 'Registro Guardado',
                    'debug_result' => $resultado // Para ver qué devolvió exactamente
                ]);
            } else {

                return $this->response->setJson([
                    'success' => false,
                    'message' => 'No se pudo guardar el registro',
                    'debug_result' => $resultado // Para ver qué devolvió exactamente
                ]);
            }

        } catch (\Exception $e) {
            return $this->response->setJson([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage()
            ]);
        }

    }
    
    
    

    
}

