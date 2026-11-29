<?php
namespace modulos\slip_production\Controllers;

use App\Controllers\BaseController;
use modulos\slip_production\Models\LotesCargadoSlurryModel;



class LotesCargadoSlurryController extends BaseController{
    
   public function __construct() {
        $this->db = new LotesCargadoSlurryModel();
    }
    
    protected function evaluarSesion($evaluar = true): void { 
        parent::evaluarSesion($evaluar); 
    }
    
//CARGADO DE SLURRY ------------*****************************************************************************************************--------------
    public function CargadoSlurryIndex(){
        
        $parameters['titulo']   = 'CARGADO DE SLURRY';
        $parameters['lotes_slurry']    = $this->db->getLotesSlurry();

        return $this->newView('modulos\slip_production\Views\cargado_de_slurry_index.php', $parameters, true);
    }

    public function newCargadoSlurryForm(){
        
        $parameters['body']          = $this->db->getBodySlip();
        $parameters['lotes_zephrym'] = $this->db->getLotesZephrymSelect();
        $parameters['titulo']        = 'Nuevo Cargado de Slurry';

        return $this->newView('modulos\slip_production\Views\new_cargado_slurry_form.php', $parameters, true);
    }

    public function newCargadoSlurrySave(){
           $datos_form = [
                'body'           => $this->request->getPost('body'),
                'generacion'     => $this->request->getPost('generacion'),
                'lote_bcpm'      => $this->request->getPost('lote_bcpm'),
                'lotes_zephrym'  => $this->request->getPost('lotes_zephrym'),
                'lotes_ceramica' => implode(', ', $this->request->getPost('lotes_ceramica_array') ?? []),
                'glas_frit'      => implode(', ', $this->request->getPost('glas_frit_array') ?? []),
                'y2O3'           => $this->request->getPost('y2O3'),
                'baco3'          => $this->request->getPost('baco3'),
                'mgo'            => $this->request->getPost('mgo'),
                'mnco3'          => $this->request->getPost('mnco3'),
                'username'       => session()->get('username'),
                'badge'          => session()->get('badge'),
            ];
        
        try {

            $resultado = $this->db->saveNewCargadoSlurry($datos_form);
            
            $guardado = is_array($resultado)
                && (($resultado['mensaje'] ?? '') === 'OK')
                && (($resultado['ultimoId'] ?? 0) > 0);

            return $this->response->setJSON([
                'success'      => $guardado,
                'message'      => $guardado
                    ? 'Registro Guardado con Exito!'
                    : (is_array($resultado) ? ($resultado['error'] ?? $resultado['mensaje'] ?? 'No se pudo guardar el registro') : 'No se pudo guardar el registro'),
                'debug_result' => $resultado,
            ]);
        } catch (\Throwable $e) {
            log_message('error', '[SlipProductionController::newCargadoSlurrySave] ' . $e->getMessage());

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage(),
            ]);
        }
    }
    
}

