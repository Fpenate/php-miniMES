<?php

namespace Modulos\Productos\Controllers;

use Modulos\Shared\Controllers\BaseModuloController;
use Modulos\Productos\Models\TestConnectionModel;

class ProductosController extends BaseModuloController
{
    public function index()
    {
        $model = new TestConnectionModel();
        $registros = $model->findAll();

        $html = $this->renderView('index', [
            'registros' => $registros,
        ]);

        return $this->response->setBody($html);
    }
}
