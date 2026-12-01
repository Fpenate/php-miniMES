<?php

namespace modulos\slip_production\Controllers;

use App\Controllers\BaseController;
use modulos\slip_production\Models\AjusteSlurryModel;

class AjusteSlurryController extends BaseController
{
    /** @var AjusteSlurryModel */
    protected $db_AjusteSlurry;

    public function __construct()
    {
        $this->db_AjusteSlurry = new AjusteSlurryModel();
    }

    protected function evaluarSesion($evaluar = true): void
    {
        parent::evaluarSesion($evaluar);
    }

    public function AjusteSlurryIndex()
    {
        $parameters['titulo']  = 'AJUSTE DE SLURRY';
        $parameters['ajustes'] = $this->db_AjusteSlurry->getAjustes();

        return $this->newView(
            'modulos\slip_production\Views\ajuste_slurry\ajuste_slurry_index.php',
            $parameters,
            true
        );
    }

    public function newAjusteSlurryForm()
    {
        $parameters['titulo']       = 'Nuevo Ajuste de Slurry';
        $parameters['body']         = $this->db_AjusteSlurry->getBodySlip();
        $parameters['tipos_binder'] = $this->db_AjusteSlurry->getTiposBinder();
        $parameters['lotes_binder'] = $this->db_AjusteSlurry->getUltimosLotesBinder(5);

        return $this->newView(
            'modulos\slip_production\Views\ajuste_slurry\new_ajuste_slurry_form.php',
            $parameters,
            true
        );
    }

    /**
     * Lotes de SLIP filtrados a olla en estado ACTIVO para un BODY (JSON).
     */
    public function getLotesSlipFiltradoByBody($bodyId)
    {
        $lotes = $this->db_AjusteSlurry->getLotesSlipFiltradoByBodyActivo((int) $bodyId);

        return $this->response->setJSON($lotes ?? []);
    }

    public function newAjusteSlurrySave()
    {
        if (session()->get('username') === null || session()->get('badge') === null) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Sesión inválida: faltan datos del usuario.',
            ]);
        }

        $camposNumericos = [
            'loi_ajuste'      => 'LOI para Ajuste',
            'peso_slurry'     => 'Peso del SLURRY',
            'lod_binder'      => 'LOD del BINDER',
            'cantidad_binder' => 'Cantidad de BINDER',
            'cantidad_bcpm'   => 'Cantidad de BCPM',
        ];

        $datos = [
            'lote_slip_id'    => (int) $this->request->getPost('lote_slip'),
            'tipo_binder_id'  => (int) $this->request->getPost('tipo_binder'),
            'binder_lotes'    => (array) ($this->request->getPost('binder_lotes') ?? []),
            'username'        => (string) session()->get('username'),
            'badge'           => (string) session()->get('badge'),
        ];

        if ($datos['lote_slip_id'] <= 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Debe seleccionar un lote de SLIP.',
            ]);
        }

        if ($datos['tipo_binder_id'] <= 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Debe seleccionar un tipo de BINDER.',
            ]);
        }

        foreach ($camposNumericos as $campo => $etiqueta) {
            $valor = $this->request->getPost($campo);

            if (!is_numeric($valor) || (float) $valor <= 0) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => "El campo {$etiqueta} debe ser mayor que 0.",
                ]);
            }

            $datos[$campo] = round((float) $valor, 2);
        }

        try {
            $resultado = $this->db_AjusteSlurry->saveNewAjuste($datos);

            $guardado = is_array($resultado)
                && (($resultado['mensaje'] ?? '') === 'OK')
                && (($resultado['ultimoId'] ?? 0) > 0);

            return $this->response->setJSON([
                'success'      => $guardado,
                'message'      => $guardado
                    ? 'Registro guardado con éxito! Lote SLIP: ' . ($resultado['lote_slip'] ?? '')
                    : ($resultado['error'] ?? $resultado['mensaje'] ?? 'No se pudo guardar el registro'),
                'lote_slip'    => $resultado['lote_slip'] ?? null,
                'debug_result' => $resultado,
            ]);
        } catch (\Throwable $e) {
            log_message('error', '[AjusteSlurryController::newAjusteSlurrySave] ' . $e->getMessage());

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage(),
            ]);
        }
    }
}
