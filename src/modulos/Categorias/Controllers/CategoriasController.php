<?php

namespace Modulos\Categorias\Controllers;

use Modulos\Shared\Controllers\BaseModuloController;
use Modulos\Categorias\Models\CategoriasModel;

class CategoriasController extends BaseModuloController
{
    public function index()
    {
        $model = new CategoriasModel();
        $categorias = $model->findAll();

        $html = $this->renderView('index', [
            'categorias' => $categorias,
        ]);

        return $this->response->setBody($html);
    }
}
