<?php

namespace modulos\slip_production\Controllers;

use App\Controllers\BaseController;
use modulos\slip_production\Models\AjusteRetrabajoModel;

class AjusteRetrabajoController extends BaseController
{
    /** @var AjusteRetrabajoModel */
    protected $db_AjusteRetrabajo;

    public function __construct()
    {
        $this->db_AjusteRetrabajo = new AjusteRetrabajoModel();
    }

    protected function evaluarSesion($evaluar = true): void
    {
        parent::evaluarSesion($evaluar);
    }

    public function AjusteRetrabajoIndex()
    {
        $parameters['titulo']           = 'AJUSTE DE RETRABAJO';
        $parameters['ajustes_retrabajo'] = $this->db_AjusteRetrabajo->getAjustesRetrabajo();

        return $this->newView(
            'modulos\slip_production\Views\ajuste_retrabajo\ajuste_retrabajo_index.php',
            $parameters,
            true
        );
    }

    public function newAjusteRetrabajoForm()
    {
        $parameters['titulo'] = 'Nuevo Ajuste de Retrabajo';
        $parameters['body']   = $this->db_AjusteRetrabajo->getBodySlip();

        return $this->newView(
            'modulos\slip_production\Views\ajuste_retrabajo\new_ajuste_retrabajo_form.php',
            $parameters,
            true
        );
    }

    /**
     * Lotes de retrabajo en estado ACTIVO para un BODY (JSON).
     */
    public function getRetrabajosActivosByBody($bodyId)
    {
        $lotes = $this->db_AjusteRetrabajo->getRetrabajosActivosByBody((int) $bodyId);

        return $this->response->setJSON($lotes ?? []);
    }

    public function newAjusteRetrabajoSave()
    {
        if (session()->get('username') === null || session()->get('badge') === null) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Sesión inválida: faltan datos del usuario.',
            ]);
        }

        $datos = [
            'body_id'       => (int) $this->request->getPost('body'),
            'retrabajo_ids' => (array) ($this->request->getPost('lotes') ?? []),
            'loi_inicial'   => $this->request->getPost('loi_inicial'),
            'lote_bcpm'     => (string) $this->request->getPost('lote_bcpm'),
            'cantidad_bcpm' => $this->request->getPost('cantidad_bcpm'),
            'username'      => (string) session()->get('username'),
            'badge'         => (string) session()->get('badge'),
        ];

        if ($datos['body_id'] <= 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Debe seleccionar un BODY.',
            ]);
        }

        $lotes = array_values(array_filter(array_map('intval', $datos['retrabajo_ids']), static function ($id) {
            return $id > 0;
        }));

        if (count($lotes) === 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Debe seleccionar al menos un lote de retrabajo.',
            ]);
        }

        $datos['retrabajo_ids'] = $lotes;

        if (!is_numeric($datos['loi_inicial']) || (float) $datos['loi_inicial'] <= 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'El LOI Inicial debe ser mayor que 0.',
            ]);
        }

        if (trim($datos['lote_bcpm']) === '') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'El lote de BCPM es obligatorio.',
            ]);
        }

        if (!is_numeric($datos['cantidad_bcpm']) || (float) $datos['cantidad_bcpm'] <= 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'La cantidad de BCPM debe ser mayor que 0.',
            ]);
        }

        try {
            $resultado = $this->db_AjusteRetrabajo->saveNewAjusteRetrabajo($datos);

            $guardado = is_array($resultado)
                && (($resultado['mensaje'] ?? '') === 'OK')
                && (($resultado['ultimoId'] ?? 0) > 0);

            return $this->response->setJSON([
                'success'      => $guardado,
                'message'      => $guardado
                    ? 'Registro guardado con éxito! Lotes: ' . implode(', ', (array) ($resultado['lotes'] ?? []))
                        . ' (Peso final: ' . number_format((float) ($resultado['peso_final'] ?? 0), 2) . ')'
                    : ($resultado['error'] ?? $resultado['mensaje'] ?? 'No se pudo guardar el registro'),
                'peso_final'   => $resultado['peso_final'] ?? null,
                'debug_result' => $resultado,
            ]);
        } catch (\Throwable $e) {
            log_message('error', '[AjusteRetrabajoController::newAjusteRetrabajoSave] ' . $e->getMessage());

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage(),
            ]);
        }
    }
}
