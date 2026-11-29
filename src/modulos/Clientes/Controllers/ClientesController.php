<?php

namespace Modulos\Clientes\Controllers;

use Modulos\Shared\Controllers\BaseModuloController;
use Modulos\Clientes\Models\ClientesModel;

class ClientesController extends BaseModuloController
{
    public function index()
    {
        $model = new ClientesModel();
        $clientes = $model->findAll();

        $html = $this->renderView('index', [
            'clientes' => $clientes,
        ]);

        return $this->response->setBody($html);
    }
}
