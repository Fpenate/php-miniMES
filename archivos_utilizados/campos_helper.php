<?php

helper('funciones');

/**
 * Funciones para generar campos html.
 *
 */
if (!function_exists('texto')) {

    /**
     * Imprime una caja de texto.<br>
     * <input type='text' />
     * @static
     * @param string $nombre el nombre y ID de la caja de texto.
     * @param string $valor (opcional) identifica el valor por defecto de la caja de texto (vacio por defecto)
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto de la caja de texto p: pequeña, m: mediana, g: grande (p por defecto)
     * @param string $tamano (opcional) el tamaño de la caja de texto (50 por defecto)
     * @param string $maximo (opcional) la cantidad maxima de caracteres que se podran ingresar en la caja de texto (100 por defecto)
     */
    function texto(string $nombre, $valor = "", $eventos = "", $altura = "p", $tamano = 50, $maximo = 100) {
        $alto = alto($altura);
        $cMayusculas = " text-uppercase";
        $eMayusculas = " onchange='mayusculas(this);'";
        if (isset($_SESSION['mayusculas']) AND $_SESSION['mayusculas'] == 1) {
            $cMayusculas = " text-uppercase";
            $eMayusculas = " onchange='mayusculas(this);'";
        } elseif (isset($_SESSION['mayusculas']) AND $_SESSION['mayusculas'] == 0) {
            $cMayusculas = "";
            $eMayusculas = "";
        } else {
            $cMayusculas = " text-uppercase";
            $eMayusculas = " onchange='mayusculas(this);'";
        }

        echo "<input type='text' "
        . "name='$nombre' "
        . "id='$nombre' "
        . "value=\"$valor\" "
        . "class='form-control form-control$alto $cMayusculas' "
        . "maxlength='$maximo' "
        . "size='$tamano' "
        . "$eventos $eMayusculas>";
    }

}

if (!function_exists('password')) {

    /**
     * Imprime una caja de texto tipo password.<br>
     * <input type='password' />
     * @static
     * @param string $nombre el nombre y ID de la caja de texto.
     * @param string $valor (opcional) identifica el valor por defecto de la caja de texto (vacio por defecto)
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto de la caja de texto p: pequeña, m: mediana, g: grande (p por defecto)
     * @param string $tamano (opcional) el tamaño de la caja de texto (50 por defecto)
     * @param bool $ver (opcional) muestra un botón para revelar la contraseña (false por defecto)
     */
    function password(string $nombre, $valor = "", $eventos = "", $altura = "p", $tamano = 50, $ver = false) {
        $alto = alto($altura);
        echo "<div class='input-group'>";
        echo "<span class='input-group-text'><i class='bi bi-key-fill'></i></span>";
        echo "<input type='password' "
        . "name='$nombre' "
        . "id='$nombre' "
        . "value='$valor' "
        . "class='form-control form-control$alto' "
        . "size='$tamano' "
        . "$eventos>";
        if ($ver == true) {
            echo "<button type='button' id='ver_$nombre' name='ver_$nombre' class='btn btn-secondary' onclick='mostrar_pass(\"$nombre\");'><i id='icon_ver_$nombre' class='bi bi-eye-fill'></i></button>";
        }
        echo "</div>";
    }

}

if (!function_exists('email')) {

    /**
     * Imprime una caja de texto tipo email.<br>
     * <input type='password' />
     * @static
     * @param string $nombre el nombre y ID de la caja de texto.
     * @param string $valor (opcional) identifica el valor por defecto de la caja de texto (vacio por defecto)
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto de la caja de texto p: pequeña, m: mediana, g: grande (p por defecto)
     * @param string $tamano (opcional) el tamaño de la caja de texto (50 por defecto)
     */
    function email(string $nombre, $valor = "", $eventos = "", $altura = "p", $tamano = 50) {
        $alto = alto($altura);
        echo "<div class='input-group'>";
        echo "<span class='input-group-text'><i class='bi bi-at'></i></span>";
        echo "<input type='text' "
        . "name='$nombre' "
        . "id='$nombre' "
        . "value='$valor' "
        . "class='form-control form-control$alto' data-inputmask=\" 'alias': 'email'\" "
        . "size='$tamano' "
        . "onfocus='correo(this);' $eventos>";
        echo "</div>";
    }

}

if (!function_exists('telefono')) {

    /**
     * Imprime una caja de texto tipo email.<br>
     * <input type='tel' />
     * @static
     * @param string $nombre el nombre y ID de la caja de texto.
     * @param string $valor (opcional) identifica el valor por defecto de la caja de texto (vacio por defecto)
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto de la caja de texto p: pequeña, m: mediana, g: grande (p por defecto)
     * @param string $tamano (opcional) el tamaño de la caja de texto (50 por defecto)
     */
    function telefono(string $nombre, $valor = "", $eventos = "", $altura = "p", $tamano = 50) {
        $alto = alto($altura);
        echo "<div class='input-group'>";
        echo "<span class='input-group-text'><i class='bi bi-telephone-fill'></i></span>";
        echo "<input type='tel' "
        . "name='$nombre' "
        . "id='$nombre' "
        . "value='$valor' "
        . "class='form-control form-control$alto ' data-inputmask=' \"mask\": \"9999-9999\" ' data-mask im-insert = 'true' "
        . "size='$tamano' "
        . "onfocus='telefono(this);' $eventos>";
        echo "</div>";
    }

}

if (!function_exists('fecha')) {

    /**
     * Imprime una caja de texto tipo fecha.<br>
     * <input type='date' />
     * @static
     * @param string $nombre el nombre y ID de la caja de texto.
     * @param string $valor (opcional) identifica el valor por defecto de la caja de texto (vacio por defecto)
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto de la caja de texto p: pequeña, m: mediana, g: grande (p por defecto)
     */
    function fecha(string $nombre, $valor = "", $eventos = "", $altura = "p") {
        $alto = alto($altura);
        echo "<div class='input-group'>";
        echo "<span class='input-group-text'><i class='bi bi-calendar3'></i></span>";
        echo "<input type='date' "
        . "name='$nombre' "
        . "id='$nombre' "
        . "value='$valor' "
        . "class='form-control form-control$alto' "
        . "$eventos>";
        echo "</div>";
    }

}

if (!function_exists('fechaHora')) {

    /**
     * Imprime una caja de texto tipo fecha y hora.<br>
     * <input type='date' />
     * @static
     * @param string $nombre el nombre y ID de la caja de texto.
     * @param string $valor (opcional) identifica el valor por defecto de la caja de texto (vacio por defecto)
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto de la caja de texto p: pequeña, m: mediana, g: grande (p por defecto)
     */
    function fechaHora(string $nombre, $valor = "", $eventos = "", $altura = "p") {
        $alto = alto($altura);
        echo "<div class='input-group'>";
        echo "<span class='input-group-text'><i class='bi bi-calendar3-event'></i></span>";
        echo "<input type='datetime-local' "
        . "name='$nombre' "
        . "id='$nombre' "
        . "value='$valor' "
        . "class='form-control form-control$alto' "
        //. "onfocus='fecha_hora(this);' "
        . "$eventos>";
        echo "</div>";
    }

}

if (!function_exists('hora')) {

    /**
     * Imprime una caja de texto tipo hora.<br>
     * <input type='text' />
     * @static
     * @param string $nombre el nombre y ID de la caja de texto.
     * @param string $valor (opcional) identifica el valor por defecto de la caja de texto (vacio por defecto)
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto de la caja de texto p: pequeña, m: mediana, g: grande (p por defecto)
     */
    function hora(string $nombre, $valor = "", $eventos = "", $altura = "p") {
        $alto = alto($altura);
        echo "<div class='input-group'>";
        echo "<span class='input-group-text'><i class='bi bi-clock'></i></span>";
        echo "<input type='text' "
        . "name='$nombre' "
        . "id='$nombre' "
        . "value='$valor' "
        . "class='form-control form-control$alto' "
        . "onfocus='tiempo(this);' $eventos>";
        echo "</div>";
    }

}

function nuevaHora(string $nombre, $valor = "", $eventos = "", $altura = "p") {
    $alto = alto($altura);
    echo "<div class='input-group'>";
    echo "<span class='input-group-text'><i class='bi bi-clock'></i></span>";
    echo "<input type='text' "
    . "name='$nombre' "
    . "id='$nombre' "
    . "value='$valor' "
    . "class='form-control form-control$alto' "
    . "onfocus='tiempo(this);' $eventos>";
    echo "</div>";
}

if (!function_exists('horaPicker')) {

    /**
     * Imprime una caja de texto que desplega un selector de tiempo, para utilizar en dispositivos moviles .<br>
     * <input type='time' />
     * @static
     * @param string $nombre el nombre y ID de la caja de texto.
     * @param string $valor (opcional) identifica el valor por defecto de la caja de texto (vacio por defecto)
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto de la caja de texto p: pequeña, m: mediana, g: grande (p por defecto)
     */
    function horaPicker(string $nombre, $valor = "", $eventos = "", $altura = "p") {
        $alto = alto($altura);
        echo "<div class='input-group'>";
        echo "<span class='input-group-text'><i class='bi bi-clock'></i></span>";
        echo "<input type='text' "
        . "name='$nombre' "
        . "id='$nombre' "
        . "value='$valor' "
        . "class='form-control form-control$alto' "
        . "$eventos>";
        echo "</div>";
        echo "<script type='text/javascript'> document.onreadystatechange = function () { if (document.readyState === 'complete') {new TimePick('#unaHora');}};</script>";
    }

}

if (!function_exists('entero')) {

    /**
     * Imprime una caja de texto que acepta solo enteros.<br>
     * <input type='number' />
     * @static
     * @param string $nombre el nombre y ID de la caja de texto.
     * @param string $valor (opcional) identifica el valor por defecto de la caja de texto (vacio por defecto)
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto de la caja de texto p: pequeña, m: mediana, g: grande (p por defecto)
     * @param string $maximo (opcional) la cantidad maxima de caracteres que se podran ingresar en la caja de texto (100 por defecto)
     * @param string $tamano (opcional) el tamaño de la caja de texto (50 por defecto)
     */
    function entero(string $nombre, $valor = "", $eventos = "", $altura = "p", $maximo = 100, $tamano = 50) {
        $alto = alto($altura);
        echo "<input type='text' "
        . "name='$nombre' "
        . "id='$nombre' "
        . "value='$valor' "
        . "maxlength='$maximo' "
        . "size='$tamano' "
        . "class='form-control form-control$alto' "
        . "onfocus='entero(this);' $eventos>";
    }

}

if (!function_exists('decimal')) {

    /**
     * Imprime una caja de texto que acepta solo decimales.<br>
     * <input type='number' />
     * @static
     * @param string $nombre el nombre y ID de la caja de texto.
     * @param string $valor (opcional) identifica el valor por defecto de la caja de texto (vacio por defecto)
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto de la caja de texto p: pequeña, m: mediana, g: grande (p por defecto)
     * @param string $tamano (opcional) el tamaño de la caja de texto (50 por defecto)
     */
    function decimal(string $nombre, $valor = "", $eventos = "", $altura = "p", $tamano = 50) {
        $alto = alto($altura);
        echo "<input type='text' "
        . "name='$nombre' "
        . "id='$nombre' "
        . "value='$valor' "
        . "size='$tamano' "
        . "class='form-control form-control$alto' "
        . "onfocus='decimal(this);' $eventos>";
    }

}
if (!function_exists('moneda')) {

    /**
     * Imprime una caja de texto en formato moneda con 2 decimales.<br>
     * <input type='text' />
     * @static
     * @param string $nombre el nombre y ID de la caja de texto.
     * @param string $decimales cantidad de decimales (por defecto 2)
     * @param string $valor (opcional) identifica el valor por defecto de la caja de texto (vacio por defecto)
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto de la caja de texto p: pequeña, m: mediana, g: grande (p por defecto)
     * @param string $tamano (opcional) el tamaño de la caja de texto (50 por defecto)
     */
    function moneda($nombre, $decimales = 2, $valor = "", $eventos = "", $altura = "p", $tamano = 50) {
        $alto = alto($altura);
        echo "<div class='input-group'>";
        echo "<span class='input-group-text'><i class='bi bi-currency-dollar'></i></span>";
        echo "<input type='text' "
        . "name='$nombre' "
        . "id='$nombre' "
        . "value='$valor' "
        . "size='$tamano' "
        . "class='form-control form-control$alto' data-inputmask=\" 'alias': 'currency'\" inputmode='currency'"
        . "onfocus='moneda(this, $decimales);' $eventos>";
        echo "</div>";
    }

}

if (!function_exists('adjunto')) {

    /**
     * Imprime una caja para cargar un archivo.<br>
     * <input type='text' />
     * @static
     * @param string $nombre el nombre y ID de la caja de texto.
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $boton (opcional) permite elegir si se muestra la opcion de subir imagen en el input (true por defecto)
     */
    function adjunto($nombre, $eventos = '', $boton = "true") {
        echo "<input type='file' name='$nombre' id='$nombre' $eventos/>";
        echo "<script type='text/javascript'>
                    if (document.readyState == 'complete') {
                      adjunto('$nombre', $boton);
                    }    
                </script>";
    }

}

if (!function_exists('adjuntoNormal')) {

    /**
     * Imprime una caja para cargar un archivo.<br>
     * <input type='text' />
     * @static
     * @param string $nombre el nombre y ID de la caja de texto.
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     */
    function adjuntoNormal($nombre, $eventos = '') {
        echo "<input class='form-control' type='file' id='$nombre' name='$nombre' $eventos>";
    }

}

function oculto($nombre, $valor = '') {
    echo "<input type=hidden name='$nombre' id='$nombre' value='$valor' />";
}

if (!function_exists('selectAPartirArrayDeResult')) {

    /**
     * Imprime un select pasandole de referencia un array
     * El array se genera desde un result de una consula SQL  
     * Luego se pasa a la vista como parametro.
     * <select>
     * @static
     * @param string $nombre : el nombre y ID de la caja de texto.
     * @param array $arreglo : El array se puede generar desde el controlador y pasando el arreglo como parte de los parametros, o generado manualmente.
     * @param string $valor (opcional) identifica el valor por defecto de la caja de texto (vacio por defecto)
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto de la caja de texto p: pequeña, m: mediana, g: grande (p por defecto)
     */
    function selectAPartirArrayDeResult(string $nombre, array $arreglo, $valor = "", $eventos = "", $altura = "p", $buscador = "true") {
        $alto = alto($altura);
        $nuevoArreglo = array_bi_to_array_single($arreglo);

        $llaves = array_keys($nuevoArreglo);
        //echo "<select name='$nombre' id='$nombre' $eventos class='form-select form-select$alto text-uppercase' style='min-width: 150px;'>";
        echo "<select name='$nombre' id='$nombre' $eventos class='$alto text-uppercase' style='min-width: 150px;'>";
        //Ahora comienzo a escribir los options
        echo "<option value=''>-- SELECCIONE --</option>";
        for ($i = 0; $i < count($nuevoArreglo); $i++) {
            $id = $llaves[$i];
            $show = $nuevoArreglo[$id];
            if ($id == $valor) {
                echo "<option value='$id' selected >$show</option>";
            } else {
                echo "<option value='$id' >$show</option>";
            }
        }
        echo "</select>";

        echo "<script>if (document.readyState == 'complete') {selectSimple(\"$nombre\", $buscador);}</script>";
    }

}

if (!function_exists('selectAPartirArrayDeResultNormal')) {

    /**
     * Imprime un select pasandole de referencia un array
     * El array se genera desde un result de una consula SQL  
     * Luego se pasa a la vista como parametro.
     * <select>
     * @static
     * @param string $nombre : el nombre y ID de la caja de texto.
     * @param array $arreglo : El array se puede generar desde el controlador y pasando el arreglo como parte de los parametros, o generado manualmente.
     * @param string $valor (opcional) identifica el valor por defecto de la caja de texto (vacio por defecto)
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto de la caja de texto p: pequeña, m: mediana, g: grande (p por defecto)
     */
    function selectAPartirArrayDeResultNormal(string $nombre, array $arreglo, $valor = "", $eventos = "", $altura = "p") {
        $alto = alto($altura);
        $nuevoArreglo = array_bi_to_array_single($arreglo);

        $llaves = array_keys($nuevoArreglo);
        //echo "<select name='$nombre' id='$nombre' $eventos class='form-select form-select$alto text-uppercase' style='min-width: 150px;'>";
        echo "<select name='$nombre' id='$nombre' $eventos class='$alto form-select' text-uppercase' style='min-width: 150px;'>";
        //Ahora comienzo a escribir los options
        echo "<option value=''>-- SELECCIONE --</option>";
        for ($i = 0; $i < count($nuevoArreglo); $i++) {
            $id = $llaves[$i];
            $show = $nuevoArreglo[$id];
            if ($id == $valor) {
                echo "<option value='$id' selected >$show</option>";
            } else {
                echo "<option value='$id' >$show</option>";
            }
        }
        echo "</select>";

        // echo "<script>if (document.readyState == 'complete') {selectSimple(\"$nombre\", $buscador);}</script>";
    }

}

if (!function_exists('selectAPartirDeArray')) {

    /**
     * Imprime un select pasandole de referencia un array
     * El array se puede generar es generado manualmente.
     * <select>
     * @static
     * @param string $nombre : el nombre y ID de la caja de texto.
     * @param array $arreglo : El array se puede generar desde el controlador y pasando el arreglo como parte de los parametros, o generado manualmente.
     * @param string $valor (opcional) identifica el valor por defecto de la caja de texto (vacio por defecto)
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto de la caja de texto p: pequeña, m: mediana, g: grande (p por defecto)
     * @param string $buscador (opcional) permite elegir si se muestra la opcion de busqueda en el select (true por defecto)
     */
    function selectAPartirDeArray(string $nombre, array $arreglo, $valor = "", $eventos = "", $altura = "p", $buscador = "true") {
        $alto = alto($altura);
        $llaves = array_keys($arreglo);
        echo "<select name='$nombre' id='$nombre' style='min-width: 150px;' class='$alto text-uppercase'  $eventos  >";
        //Ahora comienzo a escribir los options
        echo "<option value='' >-- SELECCIONE --</option>";
        for ($i = 0; $i < count($arreglo); $i++) {
            $id = $llaves[$i];
            $show = $arreglo[$id];
            if ($id == $valor) {
                echo "<option value='$id' selected >$show</option>";
            } else {
                echo "<option value='$id' >$show</option>";
            }
        }
        echo "</select>";
        echo "<script> if(document.readyState == 'complete'){ selectSimple('$nombre', $buscador); }</script>";
    }

}

if (!function_exists('multiSelectAPartirArrayDeResult')) {

    /**
     * Imprime un select pasandole de referencia un array
     * El array se genera desde un result de una consula SQL  
     * Luego se pasa a la vista como parametro.
     * <select>
     * @static
     * @param string $nombre : el nombre y ID de la caja de texto.
     * @param array $arreglo : El array se puede generar desde el controlador y pasando el arreglo como parte de los parametros, o generado manualmente.
     * @param array $valor : .
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto de la caja de texto p: pequeña, m: mediana, g: grande (p por defecto)
     */
    function multiSelectAPartirArrayDeResult(string $nombre, array $arreglo, array $valor, $eventos = "", $altura = "p") {
        $alto = alto($altura);
        $nuevoArreglo = array_bi_to_array_single($arreglo);

        $llaves = array_keys($nuevoArreglo);
        echo "<select multiple='multiple' name='" . $nombre . "[]' id='$nombre' style='min-width: 150px;' class='$alto text-uppercase' $eventos>";
        //Ahora comienzo a escribir los options
        echo "<option data-placeholder='true'></option>";
        for ($i = 0; $i < count($nuevoArreglo); $i++) {
            $id = $llaves[$i];
            $show = $nuevoArreglo[$id];
            if (in_array($id, $valor)) {
                echo "<option value='$id' selected >$show</option>";
            } else {
                echo "<option value='$id' >$show</option>";
            }
        }
        echo "</select>";
        echo "<script> if(document.readyState == 'complete'){ selectMultiple('$nombre'); }</script>";
    }

}

if (!function_exists('selectVacio')) {

    /**
     * Imprime un select vacio
     * <select>
     * @static
     * @param string $nombre : el nombre y ID de la caja de texto.
     * @param string $eventos (opcional) : html adicional dentro de la etiqueta select (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto de la caja de texto p: pequeña, m: mediana, g: grande (p por defecto)
     */
    function selectVacio(string $nombre, $eventos = "", $altura = "p", $buscador = "true") {
        $alto = alto($altura);
        echo "<select name=$nombre id=$nombre class='$alto' $eventos>
          <option value='' >-- SELECCIONE --</option>
          </select>";
        echo "<script> if(document.readyState == 'complete'){ selectSimple('$nombre', $buscador); }</script>";
    }

}

if (!function_exists('mensaje')) {

    /**
     * Imprime un mensaje de exito
     * @static
     * @param string $mensaje : Mensaje a imprimir.
     */
    function mensaje(string $mensaje) {
        echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>";
        echo "$mensaje";
        echo "<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'>";
        echo "</div>";
    }

}

if (!function_exists('mensajeAlerta')) {

    /**
     * Imprime un mensaje de alerta
     * @static
     * @param string $mensaje : Mensaje a imprimir.
     */
    function mensajeAlerta(string $mensaje) {
        echo "<div class='alert alert-warning alert-dismissible fade show' role='alert'>";
        echo "$mensaje";
        echo "<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'>";
        echo "</div>";
    }

}

if (!function_exists('mensajeError')) {

    /**
     * Imprime un mensaje de error
     * @static
     * @param string $mensaje : Mensaje a imprimir.
     */
    function mensajeError(string $mensaje) {
        echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>";
        echo "$mensaje";
        echo "<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'>";
        echo "</div>";
    }

}

if (!function_exists('saltosDeLinea')) {

    /**
     * Imprime saltos de linea
     * @static
     * @param int $cantidad : cantidad de saltos de linea, por defecto 1.
     */
    function saltosDeLinea(int $cantidad = 1) {
        for ($i = 1; $i <= $cantidad; $i++) {
            echo "<br>";
        }
    }

}

if (!function_exists('espaciosEnBlanco')) {

    /**
     * Imprime espacios en blanco
     * @static
     * @param int $cantidad : cantidad de espacios, por defecto 1.
     */
    function espaciosEnBlanco($cantidad = 1) {
        for ($i = 0; $i <= $cantidad; $i++) {
            echo "&nbsp;";
        }
    }

}



if (!function_exists('textArea')) {

    /**
     * Imprime un <b>textarea</b> en la pagina.<br>
     * <textarea cols=50 rows=3>$valor</textarea>
     * @static
     * @param string $nombre el nombre y ID del textarea
     * @param string $valor (opcional) identifica el valor por defecto de la caja de texto (vacio por defecto)
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param int $filas (opcional) modifica la propiedad rows (3 por defecto)
     * @param int $columnas (opcional) modifica la propiedad cols (50 por defecto)
     */
    function textArea($nombre, $valor = "", $eventos = "", $filas = 3, $columnas = 50) {
        $cMayusculas = "";
        $eMayusculas = "";
        if (isset($_SESSION['mayusculas']) AND $_SESSION['mayusculas'] == 1) {
            $cMayusculas = " text-uppercase";
            $eMayusculas = " onchange='mayusculas(this);'";
        } elseif (isset($_SESSION['mayusculas']) AND $_SESSION['mayusculas'] == 0) {
            $cMayusculas = "";
            $eMayusculas = "";
        } else {
            $cMayusculas = " text-uppercase";
            $eMayusculas = " onchange='mayusculas(this);'";
        }
        echo "<textarea "
        . "id='$nombre' name='$nombre' "
        . "rows='$filas' "
        . "cols='$columnas' "
        . "class='form-control form-control-sm $cMayusculas' "
        . $eventos . $eMayusculas
        . ">$valor</textarea>";
    }

}

if (!function_exists("submit")) {

    /**
     * Imprime un submit normal en la pagina HTML
     * <button name='nombre' onclick='alert("Aqui los eventos")'>Valor</button>
     * @static
     * @param string $nombre el nombre y ID de la caja de texto.
     * @param string $texto (opcional) identifica el valor (texto)
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto del boton p: pequeño, m: mediano, g: grande (p por defecto)
     */
    function submit($nombre, $texto, $eventos = "", $altura = "p") {
        $alto = alto($altura);
        echo "<button $eventos "
        . "class='btn btn-primary btn$alto' "
        . "name='$nombre' "
        . "id='$nombre' "
        . "type='submit' "
        . "value='$nombre'>$texto</button>";
    }

}

if (!function_exists("inicioCentrado")) {

    /**
     * Centra el contenido de la pagina
     * @static
     * @param int $ancho ancho del contenido, valor por defecto 12
     */
    function inicioCentrado() {
        echo "<div class='row justify-content-center'>";
    }

}

if (!function_exists("finCentrado")) {

    /**
     * Cierra el centrado
     */
    function finCentrado() {
        echo "</div>";
    }

}

if (!function_exists("inicioTablaNormal")) {

    /**
     * Inicia una tabla normal
     * @param string $tamano Define la altura de la tabla, por defecto "p" (g, para cambiar a grande).
     */
    function inicioTablaNormal($tamano = "p") {

        $altura = "";
        if ($tamano == "p") {
            $altura = "table-sm";
        }

        echo "<div class='table-responsive'><table class='table table-striped $altura table-bordered table-hover'>";
    }

}

if (!function_exists("finTablaNormal")) {

    /**
     * Cierra una tabla normal
     */
    function finTablaNormal() {
        echo "</table></div>";
    }

}

if (!function_exists("inicioTablaConFiltro")) {

    /**
     * Inicia una tabla con filtro utilizando la libreria datatable de jquery
     * @static
     * @param string $nombre el nombre e ID de la tabla.
     * @param int $registros (opcional) la cantidad de filas a mostrar por cada paginación. Por defecto 18.
     * @param string $ordenado (opcional) Permitir que la librería ordene las filas de la tabla. Por defecto true.
     * @param string $tamano Define la altura de la tabla, por defecto "p" (g, para cambiar a grande).
     */
    function inicioTablaConFiltro(string $nombre, int $registros = 18, string $ordenado = "true", $tamano = "p") {
        echo "<script type='text/javascript'>
                if (document.readyState == 'complete') {
                  tabla('$nombre', $registros, $ordenado);
                }    
            </script>";

        $altura = "";
        if ($tamano == "p") {
            $altura = "table-sm";
        }

        echo "<table class='table table-striped $altura table-bordered table-hover display' id='" . $nombre . "'>";
    }

}

if (!function_exists("finTablaConFiltro")) {

    /**
     * Cierra una tabla con filtro
     */
    function finTablaConFiltro() {
        echo "</table>";
    }

}

function inicioEncabezadoTabla($color = "primary") {

    if ($color == "primary") {
        echo "<thead class='table-primary'><tr>";
    } elseif ($color == "success") {
        echo "<thead class='table-success'><tr>";
    } elseif ($color == "danger") {
        echo "<thead class='table-danger'><tr>";
    } elseif ($color == "warning") {
        echo "<thead class='table-warning'><tr>";
    } elseif ($color == "info") {
        echo "<thead class='table-info'><tr>";
    } elseif ($color == "light") {
        echo "<thead class='table-light'><tr>";
    } elseif ($color == "dark") {
        echo "<thead class='table-dark'><tr>";
    } else {
        echo "<thead class='table-primary'><tr>";
    }
}

function finEncabezadoTabla() {
    echo "</tr></thead>";
}

function inicioCuerpoTabla($opciones = "") {
    echo "<tbody " . $opciones . ">";
}

function finCuerpoTabla() {
    echo "</tbody>";
}

function inicioFila($opciones = "") {
    echo "<tr " . $opciones . " >";
}

function finFila() {
    echo '</tr>';
}

function columnaEncabezado($contenido, $opciones = "") {
    echo "<th scope='col' " . $opciones . ">" . $contenido . "</th>";
}

function inicioColumna($opciones = "") {
    echo "<td " . $opciones . ">";
}

function finColumna() {
    echo "</td>";
}

function columna($contenido, $opciones = "") {
    echo "<td " . $opciones . " >" . $contenido . "</td>";
}

function etiqueta($contenido, $opciones = "") {
    echo "<label " . $opciones . " >" . $contenido . "</label>";
}

function inicioDiv($opciones = "") {
    echo "<div " . $opciones . " >";
}

function finDiv() {
    echo "</div>";
}

function div($opciones = "") {
    echo "<div " . $opciones . " >";
    echo "</div>";
}

function inicioFormulario($action, $method = "POST", $name = "FORM1", $eventos = "") {
    echo "<form name='$name' id='$name' action='$action' method='$method' $eventos >";
}

function finFomulario() {
    echo "</form>";
}

function cheque($nombre, $valor, $chequeado = false, $eventos = "") {
    $selected = "";
    if ($chequeado === true) {
        $selected = "checked";
    }
    echo "<input type=checkbox "
    . "class='form-check-input'"
    . "name='" . $nombre . "' "
    . "id='" . $nombre . "' "
    . "value='$valor' "
    . "$selected $eventos />";
}

function chequeSiNo($nombre, $chequeado = false, $propiedades = "", $mensaje = "") {
    $selected = "";
    if ($chequeado === true) {
        $selected = "checked";
    }

    if ($mensaje != "") {
        echo "<div class='form-check form-check-inline'>";
    } else {
        echo "<div>";
    }
    echo "<input class='form-check-input' type=checkbox name='chk" . $nombre . "' id='chk" . $nombre . "' value='1' onblur=\"escribirValorCheque('$nombre')\"  $selected  $propiedades >";
    if ($mensaje != "") {
        echo "<label class='form-check-label' for='chk" . $nombre . "'>$mensaje</label>";
    }
    echo"</div>";

    if ($chequeado) {
        echo "<input type=hidden name='" . $nombre . "' id='" . $nombre . "' value='1' >";
    } else {
        echo "<input type=hidden name='" . $nombre . "' id='" . $nombre . "' value='0' >";
    }
}

if (!function_exists("boton")) {

    /**
     * Imprime un boton normal en la pagina HTML
     * <button name='nombre' onclick='alert("Aqui los eventos")'>Valor</button>
     * @static
     * @param string $nombre el nombre y ID de la caja de texto.
     * @param string $texto identifica el texto dentro del boton
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto del boton p: pequeño, m: mediano, g: grande (p por defecto)
     * @param string $color (opcional) color del boton azul: -primary, gris: -secondary, verde: -success, rojo: -danger, naranja: -warning, celeste: -info, blanco: -light, negro: -dark (azul por defecto)
     */
    function boton($nombre, $texto, $eventos = "", $altura = "p", $color = "azul") {
        $alto = alto($altura);
        $tipo = color($color);
        echo "<button $eventos "
        . "class='btn btn$tipo btn$alto '"
        . "type='button' "
        . "name='$nombre' "
        . "id='$nombre'>"
        . "$texto</button>";
    }

}

if (!function_exists("boton_icono")) {
<?php

helper('funciones');

/**
 * Funciones para generar campos html.
 *
 * @author Rolando Cartagena
 */
if (!function_exists('texto')) {

    /**
     * Imprime una caja de texto.<br>
     * <input type='text' />
     * @static
     * @param string $nombre el nombre y ID de la caja de texto.
     * @param string $valor (opcional) identifica el valor por defecto de la caja de texto (vacio por defecto)
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto de la caja de texto p: pequeña, m: mediana, g: grande (p por defecto)
     * @param string $tamano (opcional) el tamaño de la caja de texto (50 por defecto)
     * @param string $maximo (opcional) la cantidad maxima de caracteres que se podran ingresar en la caja de texto (100 por defecto)
     */
    function texto(string $nombre, $valor = "", $eventos = "", $altura = "p", $tamano = 50, $maximo = 100) {
        $alto = alto($altura);
        $cMayusculas = " text-uppercase";
        $eMayusculas = " onchange='mayusculas(this);'";
        if (isset($_SESSION['mayusculas']) AND $_SESSION['mayusculas'] == 1) {
            $cMayusculas = " text-uppercase";
            $eMayusculas = " onchange='mayusculas(this);'";
        } elseif (isset($_SESSION['mayusculas']) AND $_SESSION['mayusculas'] == 0) {
            $cMayusculas = "";
            $eMayusculas = "";
        } else {
            $cMayusculas = " text-uppercase";
            $eMayusculas = " onchange='mayusculas(this);'";
        }

        echo "<input type='text' "
        . "name='$nombre' "
        . "id='$nombre' "
        . "value=\"$valor\" "
        . "class='form-control form-control$alto $cMayusculas' "
        . "maxlength='$maximo' "
        . "size='$tamano' "
        . "$eventos $eMayusculas>";
    }

}

if (!function_exists('password')) {

    /**
     * Imprime una caja de texto tipo password.<br>
     * <input type='password' />
     * @static
     * @param string $nombre el nombre y ID de la caja de texto.
     * @param string $valor (opcional) identifica el valor por defecto de la caja de texto (vacio por defecto)
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto de la caja de texto p: pequeña, m: mediana, g: grande (p por defecto)
     * @param string $tamano (opcional) el tamaño de la caja de texto (50 por defecto)
     * @param bool $ver (opcional) muestra un botón para revelar la contraseña (false por defecto)
     */
    function password(string $nombre, $valor = "", $eventos = "", $altura = "p", $tamano = 50, $ver = false) {
        $alto = alto($altura);
        echo "<div class='input-group'>";
        echo "<span class='input-group-text'><i class='bi bi-key-fill'></i></span>";
        echo "<input type='password' "
        . "name='$nombre' "
        . "id='$nombre' "
        . "value='$valor' "
        . "class='form-control form-control$alto' "
        . "size='$tamano' "
        . "$eventos>";
        if ($ver == true) {
            echo "<button type='button' id='ver_$nombre' name='ver_$nombre' class='btn btn-secondary' onclick='mostrar_pass(\"$nombre\");'><i id='icon_ver_$nombre' class='bi bi-eye-fill'></i></button>";
        }
        echo "</div>";
    }

}

if (!function_exists('email')) {

    /**
     * Imprime una caja de texto tipo email.<br>
     * <input type='password' />
     * @static
     * @param string $nombre el nombre y ID de la caja de texto.
     * @param string $valor (opcional) identifica el valor por defecto de la caja de texto (vacio por defecto)
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto de la caja de texto p: pequeña, m: mediana, g: grande (p por defecto)
     * @param string $tamano (opcional) el tamaño de la caja de texto (50 por defecto)
     */
    function email(string $nombre, $valor = "", $eventos = "", $altura = "p", $tamano = 50) {
        $alto = alto($altura);
        echo "<div class='input-group'>";
        echo "<span class='input-group-text'><i class='bi bi-at'></i></span>";
        echo "<input type='text' "
        . "name='$nombre' "
        . "id='$nombre' "
        . "value='$valor' "
        . "class='form-control form-control$alto' data-inputmask=\" 'alias': 'email'\" "
        . "size='$tamano' "
        . "onfocus='correo(this);' $eventos>";
        echo "</div>";
    }

}

if (!function_exists('telefono')) {

    /**
     * Imprime una caja de texto tipo email.<br>
     * <input type='tel' />
     * @static
     * @param string $nombre el nombre y ID de la caja de texto.
     * @param string $valor (opcional) identifica el valor por defecto de la caja de texto (vacio por defecto)
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto de la caja de texto p: pequeña, m: mediana, g: grande (p por defecto)
     * @param string $tamano (opcional) el tamaño de la caja de texto (50 por defecto)
     */
    function telefono(string $nombre, $valor = "", $eventos = "", $altura = "p", $tamano = 50) {
        $alto = alto($altura);
        echo "<div class='input-group'>";
        echo "<span class='input-group-text'><i class='bi bi-telephone-fill'></i></span>";
        echo "<input type='tel' "
        . "name='$nombre' "
        . "id='$nombre' "
        . "value='$valor' "
        . "class='form-control form-control$alto ' data-inputmask=' \"mask\": \"9999-9999\" ' data-mask im-insert = 'true' "
        . "size='$tamano' "
        . "onfocus='telefono(this);' $eventos>";
        echo "</div>";
    }

}

if (!function_exists('fecha')) {

    /**
     * Imprime una caja de texto tipo fecha.<br>
     * <input type='date' />
     * @static
     * @param string $nombre el nombre y ID de la caja de texto.
     * @param string $valor (opcional) identifica el valor por defecto de la caja de texto (vacio por defecto)
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto de la caja de texto p: pequeña, m: mediana, g: grande (p por defecto)
     */
    function fecha(string $nombre, $valor = "", $eventos = "", $altura = "p") {
        $alto = alto($altura);
        echo "<div class='input-group'>";
        echo "<span class='input-group-text'><i class='bi bi-calendar3'></i></span>";
        echo "<input type='date' "
        . "name='$nombre' "
        . "id='$nombre' "
        . "value='$valor' "
        . "class='form-control form-control$alto' "
        . "$eventos>";
        echo "</div>";
    }

}

if (!function_exists('fechaHora')) {

    /**
     * Imprime una caja de texto tipo fecha y hora.<br>
     * <input type='date' />
     * @static
     * @param string $nombre el nombre y ID de la caja de texto.
     * @param string $valor (opcional) identifica el valor por defecto de la caja de texto (vacio por defecto)
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto de la caja de texto p: pequeña, m: mediana, g: grande (p por defecto)
     */
    function fechaHora(string $nombre, $valor = "", $eventos = "", $altura = "p") {
        $alto = alto($altura);
        echo "<div class='input-group'>";
        echo "<span class='input-group-text'><i class='bi bi-calendar3-event'></i></span>";
        echo "<input type='datetime-local' "
        . "name='$nombre' "
        . "id='$nombre' "
        . "value='$valor' "
        . "class='form-control form-control$alto' "
        //. "onfocus='fecha_hora(this);' "
        . "$eventos>";
        echo "</div>";
    }

}

if (!function_exists('hora')) {

    /**
     * Imprime una caja de texto tipo hora.<br>
     * <input type='text' />
     * @static
     * @param string $nombre el nombre y ID de la caja de texto.
     * @param string $valor (opcional) identifica el valor por defecto de la caja de texto (vacio por defecto)
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto de la caja de texto p: pequeña, m: mediana, g: grande (p por defecto)
     */
    function hora(string $nombre, $valor = "", $eventos = "", $altura = "p") {
        $alto = alto($altura);
        echo "<div class='input-group'>";
        echo "<span class='input-group-text'><i class='bi bi-clock'></i></span>";
        echo "<input type='text' "
        . "name='$nombre' "
        . "id='$nombre' "
        . "value='$valor' "
        . "class='form-control form-control$alto' "
        . "onfocus='tiempo(this);' $eventos>";
        echo "</div>";
    }

}

function nuevaHora(string $nombre, $valor = "", $eventos = "", $altura = "p") {
    $alto = alto($altura);
    echo "<div class='input-group'>";
    echo "<span class='input-group-text'><i class='bi bi-clock'></i></span>";
    echo "<input type='text' "
    . "name='$nombre' "
    . "id='$nombre' "
    . "value='$valor' "
    . "class='form-control form-control$alto' "
    . "onfocus='tiempo(this);' $eventos>";
    echo "</div>";
}

if (!function_exists('horaPicker')) {

    /**
     * Imprime una caja de texto que desplega un selector de tiempo, para utilizar en dispositivos moviles .<br>
     * <input type='time' />
     * @static
     * @param string $nombre el nombre y ID de la caja de texto.
     * @param string $valor (opcional) identifica el valor por defecto de la caja de texto (vacio por defecto)
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto de la caja de texto p: pequeña, m: mediana, g: grande (p por defecto)
     */
    function horaPicker(string $nombre, $valor = "", $eventos = "", $altura = "p") {
        $alto = alto($altura);
        echo "<div class='input-group'>";
        echo "<span class='input-group-text'><i class='bi bi-clock'></i></span>";
        echo "<input type='text' "
        . "name='$nombre' "
        . "id='$nombre' "
        . "value='$valor' "
        . "class='form-control form-control$alto' "
        . "$eventos>";
        echo "</div>";
        echo "<script type='text/javascript'> document.onreadystatechange = function () { if (document.readyState === 'complete') {new TimePick('#unaHora');}};</script>";
    }

}

if (!function_exists('entero')) {

    /**
     * Imprime una caja de texto que acepta solo enteros.<br>
     * <input type='number' />
     * @static
     * @param string $nombre el nombre y ID de la caja de texto.
     * @param string $valor (opcional) identifica el valor por defecto de la caja de texto (vacio por defecto)
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto de la caja de texto p: pequeña, m: mediana, g: grande (p por defecto)
     * @param string $maximo (opcional) la cantidad maxima de caracteres que se podran ingresar en la caja de texto (100 por defecto)
     * @param string $tamano (opcional) el tamaño de la caja de texto (50 por defecto)
     */
    function entero(string $nombre, $valor = "", $eventos = "", $altura = "p", $maximo = 100, $tamano = 50) {
        $alto = alto($altura);
        echo "<input type='text' "
        . "name='$nombre' "
        . "id='$nombre' "
        . "value='$valor' "
        . "maxlength='$maximo' "
        . "size='$tamano' "
        . "class='form-control form-control$alto' "
        . "onfocus='entero(this);' $eventos>";
    }

}

if (!function_exists('decimal')) {

    /**
     * Imprime una caja de texto que acepta solo decimales.<br>
     * <input type='number' />
     * @static
     * @param string $nombre el nombre y ID de la caja de texto.
     * @param string $valor (opcional) identifica el valor por defecto de la caja de texto (vacio por defecto)
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto de la caja de texto p: pequeña, m: mediana, g: grande (p por defecto)
     * @param string $tamano (opcional) el tamaño de la caja de texto (50 por defecto)
     */
    function decimal(string $nombre, $valor = "", $eventos = "", $altura = "p", $tamano = 50) {
        $alto = alto($altura);
        echo "<input type='text' "
        . "name='$nombre' "
        . "id='$nombre' "
        . "value='$valor' "
        . "size='$tamano' "
        . "class='form-control form-control$alto' "
        . "onfocus='decimal(this);' $eventos>";
    }

}
if (!function_exists('moneda')) {

    /**
     * Imprime una caja de texto en formato moneda con 2 decimales.<br>
     * <input type='text' />
     * @static
     * @param string $nombre el nombre y ID de la caja de texto.
     * @param string $decimales cantidad de decimales (por defecto 2)
     * @param string $valor (opcional) identifica el valor por defecto de la caja de texto (vacio por defecto)
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto de la caja de texto p: pequeña, m: mediana, g: grande (p por defecto)
     * @param string $tamano (opcional) el tamaño de la caja de texto (50 por defecto)
     */
    function moneda($nombre, $decimales = 2, $valor = "", $eventos = "", $altura = "p", $tamano = 50) {
        $alto = alto($altura);
        echo "<div class='input-group'>";
        echo "<span class='input-group-text'><i class='bi bi-currency-dollar'></i></span>";
        echo "<input type='text' "
        . "name='$nombre' "
        . "id='$nombre' "
        . "value='$valor' "
        . "size='$tamano' "
        . "class='form-control form-control$alto' data-inputmask=\" 'alias': 'currency'\" inputmode='currency'"
        . "onfocus='moneda(this, $decimales);' $eventos>";
        echo "</div>";
    }

}

if (!function_exists('adjunto')) {

    /**
     * Imprime una caja para cargar un archivo.<br>
     * <input type='text' />
     * @static
     * @param string $nombre el nombre y ID de la caja de texto.
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $boton (opcional) permite elegir si se muestra la opcion de subir imagen en el input (true por defecto)
     */
    function adjunto($nombre, $eventos = '', $boton = "true") {
        echo "<input type='file' name='$nombre' id='$nombre' $eventos/>";
        echo "<script type='text/javascript'>
                    if (document.readyState == 'complete') {
                      adjunto('$nombre', $boton);
                    }    
                </script>";
    }

}

if (!function_exists('adjuntoNormal')) {

    /**
     * Imprime una caja para cargar un archivo.<br>
     * <input type='text' />
     * @static
     * @param string $nombre el nombre y ID de la caja de texto.
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     */
    function adjuntoNormal($nombre, $eventos = '') {
        echo "<input class='form-control' type='file' id='$nombre' name='$nombre' $eventos>";
    }

}

function oculto($nombre, $valor = '') {
    echo "<input type=hidden name='$nombre' id='$nombre' value='$valor' />";
}

if (!function_exists('selectAPartirArrayDeResult')) {

    /**
     * Imprime un select pasandole de referencia un array
     * El array se genera desde un result de una consula SQL  
     * Luego se pasa a la vista como parametro.
     * <select>
     * @static
     * @param string $nombre : el nombre y ID de la caja de texto.
     * @param array $arreglo : El array se puede generar desde el controlador y pasando el arreglo como parte de los parametros, o generado manualmente.
     * @param string $valor (opcional) identifica el valor por defecto de la caja de texto (vacio por defecto)
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto de la caja de texto p: pequeña, m: mediana, g: grande (p por defecto)
     */
    function selectAPartirArrayDeResult(string $nombre, array $arreglo, $valor = "", $eventos = "", $altura = "p", $buscador = "true") {
        $alto = alto($altura);
        $nuevoArreglo = array_bi_to_array_single($arreglo);

        $llaves = array_keys($nuevoArreglo);
        //echo "<select name='$nombre' id='$nombre' $eventos class='form-select form-select$alto text-uppercase' style='min-width: 150px;'>";
        echo "<select name='$nombre' id='$nombre' $eventos class='$alto text-uppercase' style='min-width: 150px;'>";
        //Ahora comienzo a escribir los options
        echo "<option value=''>-- SELECCIONE --</option>";
        for ($i = 0; $i < count($nuevoArreglo); $i++) {
            $id = $llaves[$i];
            $show = $nuevoArreglo[$id];
            if ($id == $valor) {
                echo "<option value='$id' selected >$show</option>";
            } else {
                echo "<option value='$id' >$show</option>";
            }
        }
        echo "</select>";

        echo "<script>if (document.readyState == 'complete') {selectSimple(\"$nombre\", $buscador);}</script>";
    }

}

if (!function_exists('selectAPartirArrayDeResultNormal')) {

    /**
     * Imprime un select pasandole de referencia un array
     * El array se genera desde un result de una consula SQL  
     * Luego se pasa a la vista como parametro.
     * <select>
     * @static
     * @param string $nombre : el nombre y ID de la caja de texto.
     * @param array $arreglo : El array se puede generar desde el controlador y pasando el arreglo como parte de los parametros, o generado manualmente.
     * @param string $valor (opcional) identifica el valor por defecto de la caja de texto (vacio por defecto)
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto de la caja de texto p: pequeña, m: mediana, g: grande (p por defecto)
     */
    function selectAPartirArrayDeResultNormal(string $nombre, array $arreglo, $valor = "", $eventos = "", $altura = "p") {
        $alto = alto($altura);
        $nuevoArreglo = array_bi_to_array_single($arreglo);

        $llaves = array_keys($nuevoArreglo);
        //echo "<select name='$nombre' id='$nombre' $eventos class='form-select form-select$alto text-uppercase' style='min-width: 150px;'>";
        echo "<select name='$nombre' id='$nombre' $eventos class='$alto form-select' text-uppercase' style='min-width: 150px;'>";
        //Ahora comienzo a escribir los options
        echo "<option value=''>-- SELECCIONE --</option>";
        for ($i = 0; $i < count($nuevoArreglo); $i++) {
            $id = $llaves[$i];
            $show = $nuevoArreglo[$id];
            if ($id == $valor) {
                echo "<option value='$id' selected >$show</option>";
            } else {
                echo "<option value='$id' >$show</option>";
            }
        }
        echo "</select>";

        // echo "<script>if (document.readyState == 'complete') {selectSimple(\"$nombre\", $buscador);}</script>";
    }

}

if (!function_exists('selectAPartirDeArray')) {

    /**
     * Imprime un select pasandole de referencia un array
     * El array se puede generar es generado manualmente.
     * <select>
     * @static
     * @param string $nombre : el nombre y ID de la caja de texto.
     * @param array $arreglo : El array se puede generar desde el controlador y pasando el arreglo como parte de los parametros, o generado manualmente.
     * @param string $valor (opcional) identifica el valor por defecto de la caja de texto (vacio por defecto)
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto de la caja de texto p: pequeña, m: mediana, g: grande (p por defecto)
     * @param string $buscador (opcional) permite elegir si se muestra la opcion de busqueda en el select (true por defecto)
     */
    function selectAPartirDeArray(string $nombre, array $arreglo, $valor = "", $eventos = "", $altura = "p", $buscador = "true") {
        $alto = alto($altura);
        $llaves = array_keys($arreglo);
        echo "<select name='$nombre' id='$nombre' style='min-width: 150px;' class='$alto text-uppercase'  $eventos  >";
        //Ahora comienzo a escribir los options
        echo "<option value='' >-- SELECCIONE --</option>";
        for ($i = 0; $i < count($arreglo); $i++) {
            $id = $llaves[$i];
            $show = $arreglo[$id];
            if ($id == $valor) {
                echo "<option value='$id' selected >$show</option>";
            } else {
                echo "<option value='$id' >$show</option>";
            }
        }
        echo "</select>";
        echo "<script> if(document.readyState == 'complete'){ selectSimple('$nombre', $buscador); }</script>";
    }

}

if (!function_exists('multiSelectAPartirArrayDeResult')) {

    /**
     * Imprime un select pasandole de referencia un array
     * El array se genera desde un result de una consula SQL  
     * Luego se pasa a la vista como parametro.
     * <select>
     * @static
     * @param string $nombre : el nombre y ID de la caja de texto.
     * @param array $arreglo : El array se puede generar desde el controlador y pasando el arreglo como parte de los parametros, o generado manualmente.
     * @param array $valor : .
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto de la caja de texto p: pequeña, m: mediana, g: grande (p por defecto)
     */
    function multiSelectAPartirArrayDeResult(string $nombre, array $arreglo, array $valor, $eventos = "", $altura = "p") {
        $alto = alto($altura);
        $nuevoArreglo = array_bi_to_array_single($arreglo);

        $llaves = array_keys($nuevoArreglo);
        echo "<select multiple='multiple' name='" . $nombre . "[]' id='$nombre' style='min-width: 150px;' class='$alto text-uppercase' $eventos>";
        //Ahora comienzo a escribir los options
        echo "<option data-placeholder='true'></option>";
        for ($i = 0; $i < count($nuevoArreglo); $i++) {
            $id = $llaves[$i];
            $show = $nuevoArreglo[$id];
            if (in_array($id, $valor)) {
                echo "<option value='$id' selected >$show</option>";
            } else {
                echo "<option value='$id' >$show</option>";
            }
        }
        echo "</select>";
        echo "<script> if(document.readyState == 'complete'){ selectMultiple('$nombre'); }</script>";
    }

}

if (!function_exists('selectVacio')) {

    /**
     * Imprime un select vacio
     * <select>
     * @static
     * @param string $nombre : el nombre y ID de la caja de texto.
     * @param string $eventos (opcional) : html adicional dentro de la etiqueta select (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto de la caja de texto p: pequeña, m: mediana, g: grande (p por defecto)
     */
    function selectVacio(string $nombre, $eventos = "", $altura = "p", $buscador = "true") {
        $alto = alto($altura);
        echo "<select name=$nombre id=$nombre class='$alto' $eventos>
          <option value='' >-- SELECCIONE --</option>
          </select>";
        echo "<script> if(document.readyState == 'complete'){ selectSimple('$nombre', $buscador); }</script>";
    }

}

if (!function_exists('mensaje')) {

    /**
     * Imprime un mensaje de exito
     * @static
     * @param string $mensaje : Mensaje a imprimir.
     */
    function mensaje(string $mensaje) {
        echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>";
        echo "$mensaje";
        echo "<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'>";
        echo "</div>";
    }

}

if (!function_exists('mensajeAlerta')) {

    /**
     * Imprime un mensaje de alerta
     * @static
     * @param string $mensaje : Mensaje a imprimir.
     */
    function mensajeAlerta(string $mensaje) {
        echo "<div class='alert alert-warning alert-dismissible fade show' role='alert'>";
        echo "$mensaje";
        echo "<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'>";
        echo "</div>";
    }

}

if (!function_exists('mensajeError')) {

    /**
     * Imprime un mensaje de error
     * @static
     * @param string $mensaje : Mensaje a imprimir.
     */
    function mensajeError(string $mensaje) {
        echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>";
        echo "$mensaje";
        echo "<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'>";
        echo "</div>";
    }

}

if (!function_exists('saltosDeLinea')) {

    /**
     * Imprime saltos de linea
     * @static
     * @param int $cantidad : cantidad de saltos de linea, por defecto 1.
     */
    function saltosDeLinea(int $cantidad = 1) {
        for ($i = 1; $i <= $cantidad; $i++) {
            echo "<br>";
        }
    }

}

if (!function_exists('espaciosEnBlanco')) {

    /**
     * Imprime espacios en blanco
     * @static
     * @param int $cantidad : cantidad de espacios, por defecto 1.
     */
    function espaciosEnBlanco($cantidad = 1) {
        for ($i = 0; $i <= $cantidad; $i++) {
            echo "&nbsp;";
        }
    }

}



if (!function_exists('textArea')) {

    /**
     * Imprime un <b>textarea</b> en la pagina.<br>
     * <textarea cols=50 rows=3>$valor</textarea>
     * @static
     * @param string $nombre el nombre y ID del textarea
     * @param string $valor (opcional) identifica el valor por defecto de la caja de texto (vacio por defecto)
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param int $filas (opcional) modifica la propiedad rows (3 por defecto)
     * @param int $columnas (opcional) modifica la propiedad cols (50 por defecto)
     */
    function textArea($nombre, $valor = "", $eventos = "", $filas = 3, $columnas = 50) {
        $cMayusculas = "";
        $eMayusculas = "";
        if (isset($_SESSION['mayusculas']) AND $_SESSION['mayusculas'] == 1) {
            $cMayusculas = " text-uppercase";
            $eMayusculas = " onchange='mayusculas(this);'";
        } elseif (isset($_SESSION['mayusculas']) AND $_SESSION['mayusculas'] == 0) {
            $cMayusculas = "";
            $eMayusculas = "";
        } else {
            $cMayusculas = " text-uppercase";
            $eMayusculas = " onchange='mayusculas(this);'";
        }
        echo "<textarea "
        . "id='$nombre' name='$nombre' "
        . "rows='$filas' "
        . "cols='$columnas' "
        . "class='form-control form-control-sm $cMayusculas' "
        . $eventos . $eMayusculas
        . ">$valor</textarea>";
    }

}

if (!function_exists("submit")) {

    /**
     * Imprime un submit normal en la pagina HTML
     * <button name='nombre' onclick='alert("Aqui los eventos")'>Valor</button>
     * @static
     * @param string $nombre el nombre y ID de la caja de texto.
     * @param string $texto (opcional) identifica el valor (texto)
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto del boton p: pequeño, m: mediano, g: grande (p por defecto)
     */
    function submit($nombre, $texto, $eventos = "", $altura = "p") {
        $alto = alto($altura);
        echo "<button $eventos "
        . "class='btn btn-primary btn$alto' "
        . "name='$nombre' "
        . "id='$nombre' "
        . "type='submit' "
        . "value='$nombre'>$texto</button>";
    }

}

if (!function_exists("inicioCentrado")) {

    /**
     * Centra el contenido de la pagina
     * @static
     * @param int $ancho ancho del contenido, valor por defecto 12
     */
    function inicioCentrado() {
        echo "<div class='row justify-content-center'>";
    }

}

if (!function_exists("finCentrado")) {

    /**
     * Cierra el centrado
     */
    function finCentrado() {
        echo "</div>";
    }

}

if (!function_exists("inicioTablaNormal")) {

    /**
     * Inicia una tabla normal
     * @param string $tamano Define la altura de la tabla, por defecto "p" (g, para cambiar a grande).
     */
    function inicioTablaNormal($tamano = "p") {

        $altura = "";
        if ($tamano == "p") {
            $altura = "table-sm";
        }

        echo "<div class='table-responsive'><table class='table table-striped $altura table-bordered table-hover'>";
    }

}

if (!function_exists("finTablaNormal")) {

    /**
     * Cierra una tabla normal
     */
    function finTablaNormal() {
        echo "</table></div>";
    }

}

if (!function_exists("inicioTablaConFiltro")) {

    /**
     * Inicia una tabla con filtro utilizando la libreria datatable de jquery
     * @static
     * @param string $nombre el nombre e ID de la tabla.
     * @param int $registros (opcional) la cantidad de filas a mostrar por cada paginación. Por defecto 18.
     * @param string $ordenado (opcional) Permitir que la librería ordene las filas de la tabla. Por defecto true.
     * @param string $tamano Define la altura de la tabla, por defecto "p" (g, para cambiar a grande).
     */
    function inicioTablaConFiltro(string $nombre, int $registros = 18, string $ordenado = "true", $tamano = "p") {
        echo "<script type='text/javascript'>
                if (document.readyState == 'complete') {
                  tabla('$nombre', $registros, $ordenado);
                }    
            </script>";

        $altura = "";
        if ($tamano == "p") {
            $altura = "table-sm";
        }

        echo "<table class='table table-striped $altura table-bordered table-hover display' id='" . $nombre . "'>";
    }

}

if (!function_exists("finTablaConFiltro")) {

    /**
     * Cierra una tabla con filtro
     */
    function finTablaConFiltro() {
        echo "</table>";
    }

}

function inicioEncabezadoTabla($color = "primary") {

    if ($color == "primary") {
        echo "<thead class='table-primary'><tr>";
    } elseif ($color == "success") {
        echo "<thead class='table-success'><tr>";
    } elseif ($color == "danger") {
        echo "<thead class='table-danger'><tr>";
    } elseif ($color == "warning") {
        echo "<thead class='table-warning'><tr>";
    } elseif ($color == "info") {
        echo "<thead class='table-info'><tr>";
    } elseif ($color == "light") {
        echo "<thead class='table-light'><tr>";
    } elseif ($color == "dark") {
        echo "<thead class='table-dark'><tr>";
    } else {
        echo "<thead class='table-primary'><tr>";
    }
}

function finEncabezadoTabla() {
    echo "</tr></thead>";
}

function inicioCuerpoTabla($opciones = "") {
    echo "<tbody " . $opciones . ">";
}

function finCuerpoTabla() {
    echo "</tbody>";
}

function inicioFila($opciones = "") {
    echo "<tr " . $opciones . " >";
}

function finFila() {
    echo '</tr>';
}

function columnaEncabezado($contenido, $opciones = "") {
    echo "<th scope='col' " . $opciones . ">" . $contenido . "</th>";
}

function inicioColumna($opciones = "") {
    echo "<td " . $opciones . ">";
}

function finColumna() {
    echo "</td>";
}

function columna($contenido, $opciones = "") {
    echo "<td " . $opciones . " >" . $contenido . "</td>";
}

function etiqueta($contenido, $opciones = "") {
    echo "<label " . $opciones . " >" . $contenido . "</label>";
}

function inicioDiv($opciones = "") {
    echo "<div " . $opciones . " >";
}

function finDiv() {
    echo "</div>";
}

function div($opciones = "") {
    echo "<div " . $opciones . " >";
    echo "</div>";
}

function inicioFormulario($action, $method = "POST", $name = "FORM1", $eventos = "") {
    echo "<form name='$name' id='$name' action='$action' method='$method' $eventos >";
}

function finFomulario() {
    echo "</form>";
}

function cheque($nombre, $valor, $chequeado = false, $eventos = "") {
    $selected = "";
    if ($chequeado === true) {
        $selected = "checked";
    }
    echo "<input type=checkbox "
    . "class='form-check-input'"
    . "name='" . $nombre . "' "
    . "id='" . $nombre . "' "
    . "value='$valor' "
    . "$selected $eventos />";
}

function chequeSiNo($nombre, $chequeado = false, $propiedades = "", $mensaje = "") {
    $selected = "";
    if ($chequeado === true) {
        $selected = "checked";
    }

    if ($mensaje != "") {
        echo "<div class='form-check form-check-inline'>";
    } else {
        echo "<div>";
    }
    echo "<input class='form-check-input' type=checkbox name='chk" . $nombre . "' id='chk" . $nombre . "' value='1' onblur=\"escribirValorCheque('$nombre')\"  $selected  $propiedades >";
    if ($mensaje != "") {
        echo "<label class='form-check-label' for='chk" . $nombre . "'>$mensaje</label>";
    }
    echo"</div>";

    if ($chequeado) {
        echo "<input type=hidden name='" . $nombre . "' id='" . $nombre . "' value='1' >";
    } else {
        echo "<input type=hidden name='" . $nombre . "' id='" . $nombre . "' value='0' >";
    }
}

if (!function_exists("boton")) {

    /**
     * Imprime un boton normal en la pagina HTML
     * <button name='nombre' onclick='alert("Aqui los eventos")'>Valor</button>
     * @static
     * @param string $nombre el nombre y ID de la caja de texto.
     * @param string $texto identifica el texto dentro del boton
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto del boton p: pequeño, m: mediano, g: grande (p por defecto)
     * @param string $color (opcional) color del boton azul: -primary, gris: -secondary, verde: -success, rojo: -danger, naranja: -warning, celeste: -info, blanco: -light, negro: -dark (azul por defecto)
     */
    function boton($nombre, $texto, $eventos = "", $altura = "p", $color = "azul") {
        $alto = alto($altura);
        $tipo = color($color);
        echo "<button $eventos "
        . "class='btn btn$tipo btn$alto '"
        . "type='button' "
        . "name='$nombre' "
        . "id='$nombre'>"
        . "$texto</button>";
    }

}

if (!function_exists("boton_icono")) {

    /**
     * Imprime un boton en la pagina HTML, en lugar de texto, muestra un icono
     * <button name='nombre' onclick='alert("Aqui los eventos")'>Valor</button>
     * @static
     * @param string $nombre el nombre y ID de la caja de texto.
     * @param string $icono imagen dentro del boton (codigo de bootstrap) dentro del boton
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto del boton p: pequeño, m: mediano, g: grande (p por defecto)
     * @param string $color (opcional) color del boton azul: -primary, gris: -secondary, verde: -success, rojo: -danger, naranja: -warning, celeste: -info, blanco: -light, negro: -dark (azul por defecto)
     */
    function boton_icono($nombre, $icono = "bi bi-fire", $eventos = "", $altura = "p", $color = "azul") {
        $alto = alto($altura);
        $tipo = color($color);
        echo "<button $eventos "
        . "class='btn btn$tipo btn$alto '"
        . "type='button' "
        . "name='$nombre' "
        . "id='$nombre'>"
        . "<i id='icon_$nombre' class='$icono'></i></button>";
    }

}

if (!function_exists("nuevo")) {

    /**
     * Imprime un boton especial
     * <button name='nombre' onclick='alert("Aqui los eventos")'>Valor</button>
     * @static
     * @param string $texto el texto que aparecera dentro del boton.
     * @param string $url url del formulario
     * @param string $onClick podra tomar dos valores frame si se desea abrir una modal, href si se desea cambiar a otra url por medio de ajax
     * @param string $frameWidth ancho de frame por defecto 800
     * @param string $frameHeight alto de frame por defecto 600
     * @param string $altura (opcional) alto del boton p: pequeño, m: mediano, g: grande (p por defecto)
     */
    function nuevo($texto, $url, $onClick = "frame", $frameWidth = 800, $frameHeight = 600, $altura = "p") {
        $alto = alto($altura);
        if ($onClick == "frame") {
            $eventos = "onclick='mostrarFrame(\"" . $url . "\" ,$frameWidth, $frameHeight);'";
        } else {
            $eventos = "onclick='cargarContenido(\"" . $url . "\");'";
        }

        echo "<button $eventos "
        . "class='btn btn-primary btn$alto '"
        . "type='button' "
        . "name='Nuevo' "
        . "id='Nuevo'>"
        . "$texto</button>";
    }

}

function titulo($texto) {
    echo "<h4>$texto</h4><br>";
}

function inicioTabs() {
    echo "<ul class='nav nav-tabs'>";
}

if (!function_exists("tab")) {

    /**
     * @static
     * @param string $texto texto que se muestra en el tab
     * @param string $url Url del contenido a cargar dentro del tab
     * @param bool $seleccionado identifica si la pestaña esta en uso o no, por defecto false.
     * @param string $opciones (opcional) (puede ser onclick='' style='' etc) 
     */
    function tab($texto, $url, $seleccionado = false, $opciones = "") {

        $cargar_contenido = "";

        if ($seleccionado === true) {
            $estilo = "nav-link active";
        } else {
            $estilo = "nav-link";
        }

        if ($url != "") {
            $cargar_contenido = "onclick='cargarContenido(\"" . $url . "\");' ";
        }

        echo "<li class='nav-item'>";
        echo "<a class='$estilo' href='#' $cargar_contenido $opciones>$texto</a>";
        echo "</li>";
    }

}

function finTabs() {
    echo "</ul>";
    echo "<br>";
}

function etiquetaAyuda($contenido, $ayuda, $opciones = "") {
    echo "<label " . $opciones . " >" . $contenido . ": $ayuda</label>";
}

function imagen($url, $alt = "", $propiedades = "") {
    echo "<img src='$url' alt='$alt' $propiedades />";
}

if (!function_exists("inicioAcordeon")) {

    /**
     * Permite crear un acordeon, se cierra con un finAcordeon
     * @static
     * @param string $nombre el nombre y ID del acordeon.
     */
    function inicioAcordeon($nombre) {
        echo "<div class='accordion' id='$nombre' name='$nombre'>";
    }

}
if (!function_exists("inicioItem")) {

    /**
     * Permite crear un item de un acordeon, va antecedido por un inicioAcordeon, se cierra con un finItem.
     * @static
     * @param string $nombre el nombre y ID del Item.
     * @param string $titulo texto dentro del Item
     * @param string $color (opcional) color del Item, azul: -primary, gris: -secondary, verde: -success, rojo: -danger, naranja: -warning, celeste: -info, blanco: -light, negro: -dark (sin color por defecto)
     */
    function inicioItem($nombre, $titulo, $color = "") {

        $tipo = $color != "" ? "bg-" . color($color) : "";

        echo "<div class='accordion-item'>";
        echo "<h2 class='accordion-header' id='$nombre-heading'>";
        echo "<button class='accordion-button collapsed $tipo' type='button' data-bs-toggle='collapse' data-bs-target='#$nombre-collapse' aria-expanded='false' aria-controls='$nombre-collapse'>";
        echo $titulo;
        echo "</button>";
        echo "</h2>";
        echo "<div id='$nombre-collapse' class='accordion-collapse collapse' aria-labelledby='$nombre-heading'>";
        echo "<div class='accordion-body'>";
    }

}

function finItem() {
    echo "</div>";
    echo "</div>";
    echo "</div>";
}

function finAcordeon() {
    echo "</div>";
}

function spinner($mensaje) {
    echo "<div style='text-align: center;'>";
    echo "<img src='" . base_url("assets/imagen/Gear.svg") . "' class='mx-auto d-block'>";
    echo "<button class='btn btn-lg btn-primary' type='button' disabled>$mensaje</button>";
    echo "</div>";
}

    /**
     * Imprime un boton en la pagina HTML, en lugar de texto, muestra un icono
     * <button name='nombre' onclick='alert("Aqui los eventos")'>Valor</button>
     * @static
     * @param string $nombre el nombre y ID de la caja de texto.
     * @param string $icono imagen dentro del boton (codigo de bootstrap) dentro del boton
     * @param string $eventos (opcional) html adicional dentro de la etiqueta input (puede ser onclick='' style='' etc)
     * @param string $altura (opcional) alto del boton p: pequeño, m: mediano, g: grande (p por defecto)
     * @param string $color (opcional) color del boton azul: -primary, gris: -secondary, verde: -success, rojo: -danger, naranja: -warning, celeste: -info, blanco: -light, negro: -dark (azul por defecto)
     */
    function boton_icono($nombre, $icono = "bi bi-fire", $eventos = "", $altura = "p", $color = "azul") {
        $alto = alto($altura);
        $tipo = color($color);
        echo "<button $eventos "
        . "class='btn btn$tipo btn$alto '"
        . "type='button' "
        . "name='$nombre' "
        . "id='$nombre'>"
        . "<i id='icon_$nombre' class='$icono'></i></button>";
    }

}

if (!function_exists("nuevo")) {

    /**
     * Imprime un boton especial
     * <button name='nombre' onclick='alert("Aqui los eventos")'>Valor</button>
     * @static
     * @param string $texto el texto que aparecera dentro del boton.
     * @param string $url url del formulario
     * @param string $onClick podra tomar dos valores frame si se desea abrir una modal, href si se desea cambiar a otra url por medio de ajax
     * @param string $frameWidth ancho de frame por defecto 800
     * @param string $frameHeight alto de frame por defecto 600
     * @param string $altura (opcional) alto del boton p: pequeño, m: mediano, g: grande (p por defecto)
     */
    function nuevo($texto, $url, $onClick = "frame", $frameWidth = 800, $frameHeight = 600, $altura = "p") {
        $alto = alto($altura);
        if ($onClick == "frame") {
            $eventos = "onclick='mostrarFrame(\"" . $url . "\" ,$frameWidth, $frameHeight);'";
        } else {
            $eventos = "onclick='cargarContenido(\"" . $url . "\");'";
        }

        echo "<button $eventos "
        . "class='btn btn-primary btn$alto '"
        . "type='button' "
        . "name='Nuevo' "
        . "id='Nuevo'>"
        . "$texto</button>";
    }

}

function titulo($texto) {
    echo "<h4>$texto</h4><br>";
}

function inicioTabs() {
    echo "<ul class='nav nav-tabs'>";
}

if (!function_exists("tab")) {

    /**
     * @static
     * @param string $texto texto que se muestra en el tab
     * @param string $url Url del contenido a cargar dentro del tab
     * @param bool $seleccionado identifica si la pestaña esta en uso o no, por defecto false.
     * @param string $opciones (opcional) (puede ser onclick='' style='' etc) 
     */
    function tab($texto, $url, $seleccionado = false, $opciones = "") {

        $cargar_contenido = "";

        if ($seleccionado === true) {
            $estilo = "nav-link active";
        } else {
            $estilo = "nav-link";
        }

        if ($url != "") {
            $cargar_contenido = "onclick='cargarContenido(\"" . $url . "\");' ";
        }

        echo "<li class='nav-item'>";
        echo "<a class='$estilo' href='#' $cargar_contenido $opciones>$texto</a>";
        echo "</li>";
    }

}

function finTabs() {
    echo "</ul>";
    echo "<br>";
}

function etiquetaAyuda($contenido, $ayuda, $opciones = "") {
    echo "<label " . $opciones . " >" . $contenido . ": $ayuda</label>";
}

function imagen($url, $alt = "", $propiedades = "") {
    echo "<img src='$url' alt='$alt' $propiedades />";
}

if (!function_exists("inicioAcordeon")) {

    /**
     * Permite crear un acordeon, se cierra con un finAcordeon
     * @static
     * @param string $nombre el nombre y ID del acordeon.
     */
    function inicioAcordeon($nombre) {
        echo "<div class='accordion' id='$nombre' name='$nombre'>";
    }

}
if (!function_exists("inicioItem")) {

    /**
     * Permite crear un item de un acordeon, va antecedido por un inicioAcordeon, se cierra con un finItem.
     * @static
     * @param string $nombre el nombre y ID del Item.
     * @param string $titulo texto dentro del Item
     * @param string $color (opcional) color del Item, azul: -primary, gris: -secondary, verde: -success, rojo: -danger, naranja: -warning, celeste: -info, blanco: -light, negro: -dark (sin color por defecto)
     */
    function inicioItem($nombre, $titulo, $color = "") {

        $tipo = $color != "" ? "bg-" . color($color) : "";

        echo "<div class='accordion-item'>";
        echo "<h2 class='accordion-header' id='$nombre-heading'>";
        echo "<button class='accordion-button collapsed $tipo' type='button' data-bs-toggle='collapse' data-bs-target='#$nombre-collapse' aria-expanded='false' aria-controls='$nombre-collapse'>";
        echo $titulo;
        echo "</button>";
        echo "</h2>";
        echo "<div id='$nombre-collapse' class='accordion-collapse collapse' aria-labelledby='$nombre-heading'>";
        echo "<div class='accordion-body'>";
    }

}

function finItem() {
    echo "</div>";
    echo "</div>";
    echo "</div>";
}

function finAcordeon() {
    echo "</div>";
}

function spinner($mensaje) {
    echo "<div style='text-align: center;'>";
    echo "<img src='" . base_url("assets/imagen/Gear.svg") . "' class='mx-auto d-block'>";
    echo "<button class='btn btn-lg btn-primary' type='button' disabled>$mensaje</button>";
    echo "</div>";
}
