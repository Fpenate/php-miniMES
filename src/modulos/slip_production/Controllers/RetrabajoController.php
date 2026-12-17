<?php

namespace modulos\slip_production\Controllers;

use App\Controllers\BaseController;
use modulos\slip_production\Models\RetrabajoModel;

class RetrabajoController extends BaseController
{
    /** @var RetrabajoModel */
    protected $db_Retrabajo;

    public function __construct()
    {
        $this->db_Retrabajo = new RetrabajoModel();
    }

    protected function evaluarSesion($evaluar = true): void
    {
        parent::evaluarSesion($evaluar);
    }

    public function RetrabajoIndex()
    {
        $parameters['titulo']    = 'RETRABAJO DE SLIP';
        $parameters['retrabajos'] = $this->db_Retrabajo->getRetrabajos();

        return $this->newView(
            'modulos\slip_production\Views\retrabajo\retrabajo_index.php',
            $parameters,
            true
        );
    }

    public function newRetrabajoForm()
    {
        $parameters['titulo'] = 'Nuevo Lote de Retrabajo';
        $parameters['body']   = $this->db_Retrabajo->getBodySlip();

        return $this->newView(
            'modulos\slip_production\Views\retrabajo\new_retrabajo_form.php',
            $parameters,
            true
        );
    }

    public function newRetrabajoSave()
    {
        if (session()->get('username') === null || session()->get('badge') === null) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Sesión inválida: faltan datos del usuario.',
            ]);
        }

        $bodyId = (int) $this->request->getPost('body');
        $ollas  = (array) ($this->request->getPost('ollas') ?? []);

        if ($bodyId <= 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Debe seleccionar un BODY.',
            ]);
        }

        $ollas = array_values(array_filter($ollas, static function ($olla) {
            return is_array($olla)
                && (
                    trim((string) ($olla['numero'] ?? '')) !== ''
                    || trim((string) ($olla['peso'] ?? '')) !== ''
                );
        }));

        if (count($ollas) === 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Debe agregar al menos una olla.',
            ]);
        }

        $datos = [
            'body_id'  => $bodyId,
            'ollas'    => $ollas,
            'username' => (string) session()->get('username'),
            'badge'    => (string) session()->get('badge'),
        ];

        try {
            $resultado = $this->db_Retrabajo->saveNewRetrabajo($datos);

            $guardado = is_array($resultado)
                && (($resultado['mensaje'] ?? '') === 'OK')
                && (($resultado['ultimoId'] ?? 0) > 0);

            return $this->response->setJSON([
                'success'        => $guardado,
                'message'        => $guardado
                    ? 'Registro guardado con éxito! Lote RETRABAJO: ' . ($resultado['lote_retrabajo'] ?? '')
                        . ' (Peso total: ' . number_format((float) ($resultado['peso_total'] ?? 0), 2) . ')'
                    : ($resultado['error'] ?? $resultado['mensaje'] ?? 'No se pudo guardar el registro'),
                'lote_retrabajo' => $resultado['lote_retrabajo'] ?? null,
                'peso_total'     => $resultado['peso_total'] ?? null,
                'debug_result'   => $resultado,
            ]);
        } catch (\Throwable $e) {
            log_message('error', '[RetrabajoController::newRetrabajoSave] ' . $e->getMessage());

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage(),
            ]);
        }
    }
}
