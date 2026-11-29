<?php

namespace App\Models;

use CodeIgniter\Database\MySQLi\Connection;

helper("funciones");

/**
 * Description of newModel.<br>
 * Clase que hereda de \CodeIgniter\Model.<br>
 * Metodos agregados: <br> 
 * @ejecutar: Permite ejecutar querys o procedimietos almacenados, que devuelvan algún dato.<br>

 */
class newModel extends \CodeIgniter\Model {

    /**
     * Permite crear una nueva conexión a otra base de datos de MySQL.<br>
     * @param string $hostname : dirección a otro servidor.
     * @param string $username : nombre de usuario 
     * @param string $password : contraseña de usuario
     * @param string $database : nombre de la base de datos a la que se quiere tener acceso
     * @param int $port : (opcional) el puerto al que se conecta, por defecto es el 3306
     * @return BaseConnection, objeto de tipo conexión
     */
    protected function otraConexionMySQL($hostname, $username, $password, $database, $port = 3306) {

        $otraBd = [
            'DSN' => '',
            'hostname' => $hostname,
            'username' => $username,
            'password' => $password,
            'database' => $database,
            'DBDriver' => 'MySQLi',
            'DBPrefix' => '',
            'pConnect' => false,
            'DBDebug' => (ENVIRONMENT !== 'production'),
            'cacheOn' => false,
            'cacheDir' => '',
            'charset' => 'utf8',
            'DBCollat' => 'utf8_general_ci',
            'swapPre' => '',
            'encrypt' => false,
            'compress' => false,
            'strictOn' => false,
            'failover' => [],
            'port' => $port,
        ];

        return db_connect($otraBd);
    }

    /**
     * Permite ejecutar querys o procedimietos almacenados, que devuelvan algún dato.<br>
     * @param BaseConnection $conexion : objeto de tipo conexión (por defecto: $this->db).
     * @param string $sql : query o procedimiento almacenado 
     * @param mixed $parametros : (opcional) parametros de los procedimientos almacenados. ej.: [parametro1, parametro2, ... parametroN]
     * @return array, variable de tipo arreglo.
     */
    protected function ejecutar(Connection $conexion, string $sql, $parametros = null) {
        $arreglo = array();

        $result = $conexion->query($sql, $parametros);

        $filas = $result->getNumRows();

        if ($filas > 0) {
            $arreglo = $result->getResultArray();
        }

        return $arreglo;
    }

    /**
     * Permite ejecutar insert, y como respuesta devuelve el ultimo id ingresado o un mensaje de error.<br>
     * @param BaseConnection $conexion : objeto de tipo conexión (por defecto: $this->db).
     * @param string $sql : query de insert 
     * @return array, variable de tipo arreglo con este formato: ['ultimoId' => int, 'mensaje' => string].
     */
    protected function insertar(Connection $conexion, string $sql) {

        $arreglo = array();
        $ultimoId = 0;
        $mensaje = "OK";

        $conexion->transBegin();
        $conexion->query($sql);

        if ($conexion->transStatus() === FALSE) {
            $otro = $conexion->error('message');
            $conexion->transRollback();
            $mensaje = $otro['message'];
        } else {
            $ultimoId = $conexion->insertID();
            $conexion->transCommit();
        }

        $arreglo['ultimoId'] = $ultimoId;
        $arreglo['mensaje'] = $mensaje;

        return $arreglo;
    }

    /**
     * Permite generar y ejecutar los insert necesarios para ingresar datos a partir de un arreglo.<br>
     * @param BaseConnection $conexion : objeto de tipo conexión (por defecto: $this->db).
     * @param string $tablapuntobase : nombre_de_base.nombre_de_la_tabla
     * @param array $arreglodedatos : arreglo de datos 
     */
    protected function insertarRegistrosDesdeArreglo(Connection $conexion, string $tablapuntobase, array $arreglodedatos) {

        $cantidadFilas = count($arreglodedatos);

        if ($cantidadFilas > 0) {
            foreach ($arreglodedatos as $item) {
                $llaves = "";
                $valores = "";
                $primeraVez = true;
                $sql = "INSERT INTO $tablapuntobase (";
                foreach ($item as $key => $value) {
                    if ($primeraVez === false) {
                        $llaves .= ",";
                        $valores .= ",";
                    }
                    $llaves .= $key;
                    $valores .= "'" . addslashes(is_null($value) ? '' : $value) . "'";
                    $primeraVez = false;
                }
                $sql .= $llaves . ") VALUES (" . $valores . ") ";
                //echo $sql . "\n";
                //$this->insertar($conexion, $sql);
                $conexion->query($sql);
            }
        }
    }

    /**
     * Cierra la conexión a otra base de datos de MySQL.<br>
     * @param BaseConnection $conexion : objeto de tipo conexión.
     */
    protected function cerrarOtraConexion(Connection $conexion) {
        $conexion->close();
    }

    protected function EjecutarProcedimiento(string $query) {
        $sql = "CALL avx.EjecutarProcedimiento(?)";

        return $this->ejecutar($this->db, $sql, [$query]);
    }

    private function InsertMantenimientoBitacora(string $base, string $tabla, string $llave, string $idNuevo) {
        $sql = "CALL avx_anexo.MantenimientoBitacoraInsert(?,?,?,?,?)";

        $idUsuario = is_null(session()->get('userid')) ? 1 : session()->get('userid');

        $this->db->query($sql, [$base, $tabla, $llave, $idNuevo, $idUsuario]);
    }


}



