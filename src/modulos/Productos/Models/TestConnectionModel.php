<?php

namespace Modulos\Productos\Models;

use CodeIgniter\Model;

class TestConnectionModel extends Model
{
    protected $table            = 'test_connection';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['mensaje'];
    protected $useTimestamps    = false;
    protected $returnType       = 'array';
}