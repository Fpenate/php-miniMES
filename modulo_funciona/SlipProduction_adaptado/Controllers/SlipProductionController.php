<?php

namespace Modulos\SlipProduction\Controllers;

use App\Controllers\BaseController;
use Modulos\SlipProduction\Models\SlipProductionModel;

class SlipProductionController extends BaseController
{
    protected SlipProductionModel $db;

    public function __construct()
    {
        $this->db = new SlipProductionModel();
    }

    public function index()
    {
        $parameters['titulo']   = 'Cargado de Slurry';
        $parameters['guardado'] = $this->request->getGet('success') === '1';
        $parameters['lotes']    = $this->db->getLotesSlurry();

        return $this->newView('modulos\SlipProduction\Vistas\cargado_de_slurry_index.php', $parameters, true);
    }

    public function newCargadoSlurryForm()
    {
        $parameters['body']          = $this->db->getBodySlip();
        $parameters['lotes_zephrym'] = $this->db->getLotesZephrym();
        $parameters['titulo']        = 'Nuevo Cargado de Slurry';

        return $this->newView('modulos\SlipProduction\Vistas\new_cargado_slurry_form.php', $parameters, true);
    }

    public function newCargadoSlurrySave()
    {
        try {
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

            $resultado = $this->db->saveNewCargadoSlurry($datos_form);

            $guardado = is_array($resultado)
                && (($resultado['mensaje'] ?? '') === 'OK')
                && (($resultado['ultimoId'] ?? 0) > 0);

            return $this->response->setJSON([
                'success'      => $guardado,
                'message'      => $guardado
                    ? 'Registro Guardado'
                    : (is_array($resultado) ? ($resultado['mensaje'] ?? 'No se pudo guardar el registro') : 'No se pudo guardar el registro'),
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
