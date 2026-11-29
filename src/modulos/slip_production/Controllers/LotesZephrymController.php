<?php
namespace modulos\slip_production\Controllers;

use App\Controllers\BaseController;
use modulos\slip_production\Models\LotesZephrymModel;



class LotesZephrymController extends BaseController{
    
   public function __construct() {
        $this->db = new LotesZephrymModel();
    }
    
    protected function evaluarSesion($evaluar = true): void { 
        parent::evaluarSesion($evaluar); 
    }
    
    public function LotesZephrymIndex(){
        
        $parameters['titulo']   = 'LOTES ZEPHRYM';
        $parameters['lotes_zephrym'] = $this->db->getLotesZephrymAll();

        return $this->newView('modulos\slip_production\Views\lotes_zephrym\lotes_zephrym_index.php', $parameters, true);
    }
    
    public function newLoteZephrymForm(){
        
        
        $parameters['titulo']  = 'Nuevo Lote de Zephrym';

        return $this->newView('modulos\slip_production\Views\lotes_zephrym\new_lote_zephrym_form.php', $parameters, true);
    }
    
    public function newLoteZephrymSave(){
            
           $datos_form = [
                'lote_bcpm'      => $this->request->getPost('lote_bcpm'),
                'lote_hypermer'  => $this->request->getPost('lote_hypermer'),
                'lod'            => $this->request->getPost('lod'),
                'Visc_44_seg'    => $this->request->getPost('Visc_44_seg'),
                'Visc_800_seg'   => $this->request->getPost('Visc_800_seg'),
                'username'       => session()->get('username'),
                'badge'          => session()->get('badge'),
            ];
        
        try {

            $resultado = $this->db->saveNewLoteZephrym($datos_form);

            $guardado = is_array($resultado)
                && (($resultado['mensaje'] ?? '') === 'OK')
                && (($resultado['ultimoId'] ?? 0) > 0);

            return $this->response->setJSON([
                'success'      => $guardado,
                'message'      => $guardado
                    ? 'Registro Guardado con Exito!'
                    : (is_array($resultado) ? ($resultado['mensaje'] ?? 'No se pudo guardar el registro') : 'No se pudo guardar el registro'),
                'debug_result' => $resultado,
            ]);
        } catch (\Throwable $e) {
            log_message('error', '[SlipProductionController::newLoteZephrymSave] ' . $e->getMessage());

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage(),
            ]);
        }
    }
    
    
}

