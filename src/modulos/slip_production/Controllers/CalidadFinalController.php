<?php

namespace modulos\slip_production\Controllers;

use App\Controllers\BaseController;
use modulos\slip_production\Models\CalidadFinalModel;

class CalidadFinalController extends BaseController
{
    /** @var CalidadFinalModel */
    protected $db_CalidadFinal;

    public function __construct()
    {
        $this->db_CalidadFinal = new CalidadFinalModel();
    }

    protected function evaluarSesion($evaluar = true): void
    {
        parent::evaluarSesion($evaluar);
    }

    public function CalidadFinalIndex()
    {
        $parameters['titulo']         = 'CALIDAD FINAL';
        $parameters['calidad_final']  = $this->db_CalidadFinal->getCalidadFinal();

        return $this->newView(
            'modulos\slip_production\Views\calidad_final\calidad_final_index.php',
            $parameters,
            true
        );
    }

    public function newCalidadFinalForm()
    {
        $parameters['titulo'] = 'Nueva Calidad Final';
        $parameters['body']   = $this->db_CalidadFinal->getBodySlip();

        return $this->newView(
            'modulos\slip_production\Views\calidad_final\new_calidad_final_form.php',
            $parameters,
            true
        );
    }

    /**
     * Lotes disponibles según BODY y tipo de prueba (JSON).
     *
     * @param int|string $bodyId
     * @param string     $tipoPrueba SLIP_VIRGEN | SLIP_COMBINADO | RETRABAJO
     */
    public function getLotesCalidadFinalByBody($bodyId, $tipoPrueba)
    {
        $lotes = $this->db_CalidadFinal->getLotesByTipo((int) $bodyId, (string) $tipoPrueba);

        return $this->response->setJSON($lotes ?? []);
    }

    public function newCalidadFinalSave()
    {
        if (session()->get('username') === null || session()->get('badge') === null) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Sesión inválida: faltan datos del usuario.',
            ]);
        }

        $datos = [
            'body_id'     => (int) $this->request->getPost('body'),
            'tipo_prueba' => (string) $this->request->getPost('tipo_prueba'),
            'lote_ids'    => (array) ($this->request->getPost('lotes') ?? []),
            'liberar_asi' => $this->request->getPost('liberar_asi') === 'SI' ? 1 : 0,
            'username'    => (string) session()->get('username'),
            'badge'       => (string) session()->get('badge'),
        ];

        if ($datos['body_id'] <= 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Debe seleccionar un BODY.',
            ]);
        }

        if (!in_array($datos['tipo_prueba'], ['SLIP_VIRGEN', 'SLIP_COMBINADO', 'RETRABAJO'], true)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Debe seleccionar un tipo de prueba válido.',
            ]);
        }

        $lotes = array_values(array_filter(array_map('intval', $datos['lote_ids']), static function ($id) {
            return $id > 0;
        }));

        if (count($lotes) === 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Debe seleccionar al menos un lote.',
            ]);
        }

        if ($datos['tipo_prueba'] !== 'RETRABAJO' && count($lotes) !== 1) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Para este tipo de prueba debe seleccionar un solo lote.',
            ]);
        }

        $datos['lote_ids'] = $lotes;

        foreach (['lod', 'loi', 'nvo', 'visc_44', 'visc_800', 'peso_total'] as $campo) {
            $datos[$campo] = $this->request->getPost($campo);
        }

        try {
            $resultado = $this->db_CalidadFinal->saveNewCalidadFinal($datos);

            $guardado = is_array($resultado)
                && (($resultado['mensaje'] ?? '') === 'OK')
                && (($resultado['ultimoId'] ?? 0) > 0);

            return $this->response->setJSON([
                'success'     => $guardado,
                'message'     => $guardado
                    ? 'Registro guardado con éxito! Lotes: ' . implode(', ', (array) ($resultado['lotes'] ?? []))
                    : ($resultado['error'] ?? $resultado['mensaje'] ?? 'No se pudo guardar el registro'),
                'registros'    => $resultado['registros'] ?? 0,
                'debug_result' => $resultado,
            ]);
        } catch (\Throwable $e) {
            log_message('error', '[CalidadFinalController::newCalidadFinalSave] ' . $e->getMessage());

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage(),
            ]);
        }
    }
}
