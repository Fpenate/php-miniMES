<?php

namespace modulos\slip_production\Controllers;

use App\Controllers\BaseController;
use modulos\slip_production\Models\CombinadosModel;

class CombinadosController extends BaseController
{
    /** @var CombinadosModel */
    protected $db_Combinados;

    public function __construct()
    {
        $this->db_Combinados = new CombinadosModel();
    }

    protected function evaluarSesion($evaluar = true): void
    {
        parent::evaluarSesion($evaluar);
    }

    public function CombinadosIndex()
    {
        $parameters['titulo']     = 'LOTES COMBINADOS A BARRIL / BULK TANK';
        $parameters['combinados'] = $this->db_Combinados->getCombinados();

        return $this->newView(
            'modulos\slip_production\Views\combinados\combinados_index.php',
            $parameters,
            true
        );
    }

    public function newCombinadoForm()
    {
        $parameters['titulo']          = 'Nuevo Lote Combinado';
        $parameters['body']            = $this->db_Combinados->getBodySlip();
        $parameters['almacenamientos'] = $this->db_Combinados->getAlmacenamientos();

        return $this->newView(
            'modulos\slip_production\Views\combinados\new_combinado_form.php',
            $parameters,
            true
        );
    }

    /**
     * Lotes de SLIP en estado AJUSTADO para un BODY (JSON).
     */
    public function getLotesSlipAjustadoByBody($bodyId)
    {
        $lotes = $this->db_Combinados->getLotesSlipAjustadoByBody((int) $bodyId);

        return $this->response->setJSON($lotes ?? []);
    }

    public function newCombinadoSave()
    {
        if (session()->get('username') === null || session()->get('badge') === null) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Sesión inválida: faltan datos del usuario.',
            ]);
        }

        $datos = [
            'body_id'           => (int) $this->request->getPost('body'),
            'lote_slip_ids'     => (array) ($this->request->getPost('lotes') ?? []),
            'destino'           => (string) $this->request->getPost('destino'),
            'almacenamiento_id' => (int) $this->request->getPost('almacenamiento'),
            'cerrar_bulk_tank'  => $this->request->getPost('cerrar_bulk_tank') ? 1 : 0,
            'username'          => (string) session()->get('username'),
            'badge'             => (string) session()->get('badge'),
        ];

        if ($datos['body_id'] <= 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Debe seleccionar un BODY.',
            ]);
        }

        $cantidad = count(array_filter(array_map('intval', $datos['lote_slip_ids']), static function ($id) {
            return $id > 0;
        }));

        if ($cantidad < 2 || $cantidad > 5) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Debe seleccionar entre 2 y 5 lotes de SLIP para combinar.',
            ]);
        }

        if (!in_array($datos['destino'], ['BULK_TANK', 'BARRIL'], true)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Debe seleccionar un destino válido (BULK TANK o BARRIL).',
            ]);
        }

        if ($datos['almacenamiento_id'] <= 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Debe seleccionar un almacenamiento.',
            ]);
        }

        try {
            $resultado = $this->db_Combinados->saveNewCombinado($datos);

            $guardado = is_array($resultado)
                && (($resultado['mensaje'] ?? '') === 'OK')
                && (($resultado['ultimoId'] ?? 0) > 0);

            return $this->response->setJSON([
                'success'        => $guardado,
                'message'        => $guardado
                    ? 'Registro guardado con éxito! Lote COMBINADO: ' . ($resultado['lote_combinado'] ?? '')
                    : ($resultado['error'] ?? $resultado['mensaje'] ?? 'No se pudo guardar el registro'),
                'lote_combinado' => $resultado['lote_combinado'] ?? null,
                'debug_result'   => $resultado,
            ]);
        } catch (\Throwable $e) {
            log_message('error', '[CombinadosController::newCombinadoSave] ' . $e->getMessage());

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage(),
            ]);
        }
    }
}
