<?php

namespace modulos\slip_production\Controllers;

use App\Controllers\BaseController;
use modulos\slip_production\Models\BinderModel;

class BinderController extends BaseController
{
    /** @var BinderModel */
    protected $db_Binder;

    public function __construct()
    {
        $this->db_Binder = new BinderModel();
    }

    protected function evaluarSesion($evaluar = true): void
    {
        parent::evaluarSesion($evaluar);
    }

    public function BinderIndex()
    {
        $parameters['titulo']  = 'LOTES DE BINDER';
        $parameters['binders'] = $this->db_Binder->getBinders();

        return $this->newView(
            'modulos\slip_production\Views\binder\binder_index.php',
            $parameters,
            true
        );
    }

    public function newBinderForm()
    {
        $parameters['titulo']       = 'Nuevo Lote de BINDER';
        $parameters['tipos_binder'] = $this->db_Binder->getTiposBinder();

        return $this->newView(
            'modulos\slip_production\Views\binder\new_binder_form.php',
            $parameters,
            true
        );
    }

    public function newBinderSave()
    {
        if (session()->get('username') === null || session()->get('badge') === null) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Sesión inválida: faltan datos del usuario.',
            ]);
        }

        $tipoBinder = (int) $this->request->getPost('tipo_binder');
        $lotePolvo  = trim((string) $this->request->getPost('lote_polvo_binder'));
        $loteBcpm   = trim((string) $this->request->getPost('lote_bcpm'));

        if ($tipoBinder <= 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Debe seleccionar un tipo de BINDER.',
            ]);
        }

        if ($lotePolvo === '') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'El lote de polvo de BINDER es obligatorio.',
            ]);
        }

        if ($loteBcpm === '') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'El lote de BCPM es obligatorio.',
            ]);
        }

        $camposNumericos = [
            'lod'      => 'LOD',
            'visc_10'  => 'Visc @10/seg',
            'visc_100' => 'Visc @100/seg',
        ];

        $datos = [
            'tipo_binder_id'    => $tipoBinder,
            'lote_polvo_binder' => $lotePolvo,
            'lote_bcpm'         => $loteBcpm,
            'username'          => (string) session()->get('username'),
            'badge'             => (string) session()->get('badge'),
        ];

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
            $resultado = $this->db_Binder->saveNewBinder($datos);

            $guardado = is_array($resultado)
                && (($resultado['mensaje'] ?? '') === 'OK')
                && (($resultado['ultimoId'] ?? 0) > 0);

            return $this->response->setJSON([
                'success'     => $guardado,
                'message'     => $guardado
                    ? 'Registro guardado con éxito! Lote BINDER: ' . ($resultado['lote_binder'] ?? '')
                    : ($resultado['error'] ?? $resultado['mensaje'] ?? 'No se pudo guardar el registro'),
                'lote_binder' => $resultado['lote_binder'] ?? null,
                'debug_result' => $resultado,
            ]);
        } catch (\Throwable $e) {
            log_message('error', '[BinderController::newBinderSave] ' . $e->getMessage());

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage(),
            ]);
        }
    }
}
