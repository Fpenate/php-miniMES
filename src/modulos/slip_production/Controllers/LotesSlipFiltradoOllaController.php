<?php

namespace modulos\slip_production\Controllers;

use App\Controllers\BaseController;
use modulos\slip_production\Models\LotesCargadoSlurryModel;
use modulos\slip_production\Models\SlipFiltradoOllaModel;

class LotesSlipFiltradoOllaController extends BaseController
{
    /** @var LotesCargadoSlurryModel */
    protected $db_CargadoSlurryModel;

    /** @var SlipFiltradoOllaModel */
    protected $db_SlipFiltradoOlla;

    public function __construct()
    {
        $this->db_CargadoSlurryModel = new LotesCargadoSlurryModel();
        $this->db_SlipFiltradoOlla   = new SlipFiltradoOllaModel();
    }

    protected function evaluarSesion($evaluar = true): void
    {
        parent::evaluarSesion($evaluar);
    }

    public function LotesSlipFiltradoOllaIndex()
    {
        $parameters['titulo']              = 'Lotes Filtrados a OLLA';
        $parameters['lotes_filtrado_olla'] = $this->db_SlipFiltradoOlla->getLotesFiltradoOlla();

        return $this->newView(
            'modulos\slip_production\Views\slip_filtrado_olla\lotes_slip_filtrado_olla_index.php',
            $parameters,
            true
        );
    }

    public function newLotesSlipFiltradoOllaForm()
    {
        $parameters['titulo'] = 'Nuevo Lote Filtrado a Olla';
        $parameters['body']   = $this->db_CargadoSlurryModel->getBodySlip();

        return $this->newView(
            'modulos\slip_production\Views\slip_filtrado_olla\new_lote_slip_filtrado_olla_form.php',
            $parameters,
            true
        );
    }

    public function newLotesSlipFiltradoOllaSave()
    {
        $bodyId = (int) $this->request->getPost('body');
        $lotes  = $this->request->getPost('lotes') ?? [];

        if ($bodyId <= 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Debe seleccionar un BODY válido.',
            ]);
        }

        if (session()->get('username') === null || session()->get('badge') === null) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Sesión inválida: faltan datos del usuario.',
            ]);
        }

        $datos_form = [];
        $totalPeso  = 0.0;

        foreach ($lotes as $loteId => $data) {
            if (empty($data['seleccionado'])) {
                continue;
            }

            $peso = isset($data['peso']) ? (float) $data['peso'] : 0.0;

            if ($peso <= 0) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => "El peso del lote ID {$loteId} debe ser mayor que 0.",
                ]);
            }

            $loteSlip = trim((string) ($data['lote_slip'] ?? $data['lote_slurry'] ?? ''));

            if ($loteSlip === '') {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => "El lote ID {$loteId} no envió el campo lote_slip.",
                ]);
            }

            $datos_form[] = [
                'body_id'       => $bodyId,
                'lote_id'       => (int) $loteId,
                'lote_slip'     => $loteSlip,
                'peso_filtrado' => $peso,
                'username'      => (string) session()->get('username'),
                'badge'         => (string) session()->get('badge'),
            ];

            $totalPeso += $peso;
        }

        if (empty($datos_form)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Debe seleccionar al menos un lote para guardar.',
            ]);
        }

        try {
            $resultado = $this->db_SlipFiltradoOlla->saveNewLoteSlipFiltradoOlla($datos_form);

            $guardado = is_array($resultado)
                && (($resultado['mensaje'] ?? '') === 'OK')
                && (($resultado['ultimoId'] ?? 0) > 0);

            return $this->response->setJSON([
                'success'      => $guardado,
                'message'      => $guardado
                    ? 'Registro guardado con éxito!' . (isset($resultado['lote_slip']) ? ' Lote SLIP: ' . $resultado['lote_slip'] : '')
                    : ($resultado['error'] ?? $resultado['mensaje'] ?? 'No se pudo guardar el registro'),
                'total_peso'   => $totalPeso,
                'lote_slip'    => $resultado['lote_slip'] ?? null,
                'debug_result' => $resultado,
            ]);
        } catch (\Throwable $e) {
            log_message(
                'error',
                '[LotesSlipFiltradoOllaController::newLotesSlipFiltradoOllaSave] ' . $e->getMessage()
            );

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage(),
            ]);
        }
    }
}