<?php

namespace Modulos\SlipProduction\Controllers;

use App\Controllers\BaseController;
use Modulos\SlipProduction\Models\MoliendaSlurryModel;

class MoliendaSlurryController extends BaseController
{
    protected MoliendaSlurryModel $db;

    public function __construct()
    {
        $this->db = new MoliendaSlurryModel();
    }

    public function index()
    {
        $parameters['titulo']   = 'Molienda de Slurry';
        $parameters['guardado'] = $this->request->getGet('success') === '1';
        $parameters['moliendas'] = $this->db->getMoliendasSlurry();

        return $this->newView('modulos\SlipProduction\Vistas\molienda_slurry_index.php', $parameters, true);
    }

    public function newMoliendaNetzschForm()
    {
        $parameters['titulo']        = 'Molienda NETZSCH';
        $parameters['body']          = $this->db->getBodySlip();
        $parameters['lotes_activos'] = $this->db->getLotesSlurryActivos();

        return $this->newView('modulos\SlipProduction\Vistas\molienda_netzsch_form.php', $parameters, true);
    }

    public function newMoliendaNetzschSave()
    {
        try {
            $datos_form = [
                'body'                 => $this->request->getPost('body'),
                'lote_slurry_id'       => $this->request->getPost('lote_slurry_id'),
                'psa_d50_inicial'      => $this->request->getPost('psa_d50_inicial'),
                'psa_d10_inicial'      => $this->request->getPost('psa_d10_inicial'),
                'psa_d90_inicial'      => $this->request->getPost('psa_d90_inicial'),
                'loi_inicial'          => $this->request->getPost('loi_inicial'),
                'rpm_bomba'            => $this->request->getPost('rpm_bomba'),
                'rpm_agitador'         => $this->request->getPost('rpm_agitador'),
                'temperatura'          => $this->request->getPost('temperatura'),
                'presion'              => $this->request->getPost('presion'),
                'potencia'             => $this->request->getPost('potencia'),
                'tiempo_llenado_jarra' => $this->request->getPost('tiempo_llenado_jarra'),
                'username'             => session()->get('username'),
                'badge'                => session()->get('badge'),
            ];

            $resultado = $this->db->saveMoliendaNetzsch($datos_form);

            return $this->response->setJSON([
                'success'      => (bool) ($resultado['success'] ?? false),
                'message'      => $resultado['message'] ?? 'No se pudo guardar la molienda',
                'debug_result' => $resultado,
            ]);
        } catch (\Throwable $e) {
            log_message('error', '[MoliendaSlurryController::newMoliendaNetzschSave] ' . $e->getMessage());

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage(),
            ]);
        }
    }
}
