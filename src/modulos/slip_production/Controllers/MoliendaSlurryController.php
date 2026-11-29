<?php
namespace modulos\slip_production\Controllers;

use App\Controllers\BaseController;
use modulos\slip_production\Models\MoliendaSlurryModel;



class MoliendaSlurryController extends BaseController{
    
   public function __construct() {
        $this->db = new MoliendaSlurryModel();
    }
    
    protected function evaluarSesion($evaluar = true): void { 
        parent::evaluarSesion($evaluar); 
    }
    
//MOLIENDA DE SLURRY NETZSCH------------*****************************************************************************************************--------------    
    public function MoliendaSlurryNetzschIndex(){
        
        $parameters['titulo']   = 'MOLIENDA DE SLURRY NETZSCH';
        $tipo_molino = "NETZSCH";
        $parameters['molienda_slurry']    = $this->db->getLotesMoliendaSlurryByTipoMolino($tipo_molino);

        return $this->newView('modulos\slip_production\Views\molienda_de_slurry_netzsch_index.php', $parameters, true);
    }
    
    
    public function newMoliendaSlurryNetzschForm(){
        
        $parameters['body']          = $this->db->getBodySlipA();
        $parameters['titulo']        = 'Nueva Molienda de Slurry NETZSCH';

        return $this->newView('modulos\slip_production\Views\new_molienda_netzsch_slurry_form.php', $parameters, true);
    }
    
    

    public function getLotesSlurryByBody($bodyId){
        
        $lotes = $this->db->getLotesSlurryByBodyActivo((int) $bodyId);

        return $this->response->setJSON($lotes ?? []);
    }
    
    public function getLotesSlurryByBodyEstadoProcesado($bodyId, $estado){
        
        $lotes = $this->db->getLotesSlurryByBodyProcesado((int) $bodyId, (string) $estado);

        return $this->response->setJSON($lotes ?? []);
    }
    
    public function newMoliendaSlurryNetzschSave(){
        
           $datos_form = [
                'lote_slurry'           => $this->request->getPost('lote_slurry'),
                'psa_d50_inicial'       => $this->request->getPost('psa_d50_inicial'),
                'psa_d10_inicial'       => $this->request->getPost('psa_d10_inicial'),
                'psa_d90_inicial'       => $this->request->getPost('psa_d90_inicial'),
                'loi_inicial'           => $this->request->getPost('loi_inicial'),
                'rpm_bomba'             => $this->request->getPost('rpm_bomba'),
                'rpm_agitador'          => $this->request->getPost('rpm_agitador'),
                'temperatura'           => $this->request->getPost('temperatura'),
                'presion'               => $this->request->getPost('presion'),
                'potencia'              => $this->request->getPost('potencia'),
                'tiempo_llenado_jarra'  => $this->request->getPost('tiempo_llenado_jarra'),
                'username'              => session()->get('username'),
                'badge'                 => session()->get('badge'),
            ];

        try {

            $resultado = $this->db->saveNewMoliendaSlurryNetzsch($datos_form);

            $guardado = is_array($resultado)
                && (($resultado['mensaje'] ?? '') === 'OK')
                && (($resultado['ultimoId'] ?? 0) > 0);

            $mensajeError = 'No se pudo guardar el registro';

            if (is_array($resultado)) {
                $mensajeError = $resultado['error'] ?? ($resultado['mensaje'] ?? $mensajeError);
            }

            return $this->response->setJSON([
                'success'      => $guardado,
                'message'      => $guardado
                    ? 'Registro Guardado con Exito!'
                    : $mensajeError,
                'debug_result' => $resultado,
            ]);
        } catch (\Throwable $e) {
            log_message('error', '[SlipProductionController::newMoliendaSlurryNetzschSave] ' . $e->getMessage());

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage(),
            ]);
        }
    }

    
//MOLIENDA DE SLURRY SWECO------------*****************************************************************************************************-------------- 
    public function MoliendaSlurrySwecoIndex(){
        
        $parameters['titulo']   = 'MOLIENDA DE SLURRY SWECO';
        $tipo_molino = "SWECO";
        $parameters['molienda_slurry']    = $this->db->getLotesMoliendaSlurryByTipoMolino($tipo_molino);

        return $this->newView('modulos\slip_production\Views\molienda_de_slurry_sweco_index.php', $parameters, true);
    }

    public function newMoliendaSlurrySwecoForm(){
        
        $parameters['body']          = $this->db->getBodySlipA();
        $parameters['titulo']        = 'Nueva Molienda de Slurry SWECO';

        return $this->newView('modulos\slip_production\Views\new_molienda_sweco_slurry_form.php', $parameters, true);
    }    
    
    
        public function newMoliendaSlurrySwecoSave(){
        
           $datos_form = [
                'lote_slurry'           => $this->request->getPost('lote_slurry'),
                'psa_d50_inicial'       => $this->request->getPost('psa_d50_inicial'),
                'psa_d10_inicial'       => $this->request->getPost('psa_d10_inicial'),
                'psa_d90_inicial'       => $this->request->getPost('psa_d90_inicial'),
                'loi_inicial'           => $this->request->getPost('loi_inicial'),
                'username'              => session()->get('username'),
                'badge'                 => session()->get('badge'),
            ];

        try {

            $resultado = $this->db->saveNewMoliendaSlurrySweco($datos_form);

            $guardado = is_array($resultado)
                && (($resultado['mensaje'] ?? '') === 'OK')
                && (($resultado['ultimoId'] ?? 0) > 0);

            $mensajeError = 'No se pudo guardar el registro';

            if (is_array($resultado)) {
                $mensajeError = $resultado['error'] ?? ($resultado['mensaje'] ?? $mensajeError);
            }

            return $this->response->setJSON([
                'success'      => $guardado,
                'message'      => $guardado
                    ? 'Registro Guardado con Exito!'
                    : $mensajeError,
                'debug_result' => $resultado,
            ]);
        } catch (\Throwable $e) {
            log_message('error', '[SlipProductionController::newMoliendaSlurrySwecoSave] ' . $e->getMessage());

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage(),
            ]);
        }
    }
    
    
}

