<?php
namespace modulos\slip_production\Controllers;

use App\Controllers\BaseController;
use modulos\slip_production\Models\MoliendaSlurryModel;
use modulos\slip_production\Models\ResultadosPsaModel;



class ResultadosPsaController extends BaseController{
    
   public function __construct() {
        $this->db_MoliendaSlurry = new MoliendaSlurryModel();
        $this->db_ResultadosPsa = new ResultadosPsaModel();
    }
    
    protected function evaluarSesion($evaluar = true): void { 
        parent::evaluarSesion($evaluar); 
    }
    
    public function ResultadosPsaIndex(){
        
        $parameters['titulo']   = 'Resultados PSA';
        $parameters['resultados_psa'] = $this->db_ResultadosPsa->getResultadosPsaAll();

        return $this->newView('modulos\slip_production\Views\resultados_psa\resultados_psa_index.php', $parameters, true);
    }
    
    public function newResultadosPsaForm(){
        
        $parameters['titulo']  = 'Nuevo Resultado PSA';
        $estado = "MOLIENDA";
        $parameters['lotes_slurry'] = $this->db_MoliendaSlurry->getLotesMoliendaSlurryByEstadoAll($estado);

        return $this->newView('modulos\slip_production\Views\resultados_psa\new_resultado_psa_form.php', $parameters, true);
    }
    
    public function newResultadosPsaSave(){
            
           $datos_form = [
                'lote_slurry'    => $this->request->getPost('lote_slurry'),
                'horas'          => $this->request->getPost('horas'),
                'minutos'        => $this->request->getPost('minutos'),
                'psa_d50_final'  => $this->request->getPost('psa_d50_final'),
                'psa_d10_final'  => $this->request->getPost('psa_d10_final'),
                'psa_d90_final'  => $this->request->getPost('psa_d90_final'),
                'username'       => session()->get('username'),
                'badge'          => session()->get('badge'),
            ];
        
        try {

            $resultado = $this->db_ResultadosPsa->saveNewResultadosPsa($datos_form);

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
            log_message('error', '[ResultadosPsaController::saveNewResultadosPsa] ' . $e->getMessage());

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage(),
            ]);
        }
    }
    
}


