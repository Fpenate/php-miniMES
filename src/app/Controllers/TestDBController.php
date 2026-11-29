<?php

namespace App\Controllers;

class TestDBController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $query = $db->query('SELECT * FROM test_connection');
        $resultados = $query->getResultArray();

        return $this->response->setJSON($resultados);
    }
}