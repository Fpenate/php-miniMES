<?php

/**
 * Algunas funciones que no encontre en codeigniter.
 *
 * @author Rolando Cartagena
 */
if (!function_exists('array_bi_to_array_single')) {

    /**
     * Tranforma una matriz Array( Array (), Array ()) en un arreglo unidimensional Array ().
     * 
     */
    function array_bi_to_array_single(array $arreglo) {
        $nuevo = array();

        foreach ($arreglo as $nuevo_arreglo) {

            if (is_array($nuevo_arreglo)) {

                $valores = array_values($nuevo_arreglo);

                $nuevo[$valores[0]] = $valores[1];
            }
        }

        return $nuevo;
    }

}

if (!function_exists("imprimeArreglo")) {

    /**
     * Muestra la estructura de un arreglo
     *
     */
    function imprimeArreglo($arreglo) {
        echo "<pre>";
        print_r($arreglo);
        echo "</pre>";
    }

}

if (!function_exists("fechaNormal")) {

    /**
     * Cambia la fecha año-mes-dia a dia/mes/año
     *
     */
    function fechaNormal($fecha) {
        $dia = substr(trim($fecha), 8, 2);
        $mes = substr(trim($fecha), 5, 2);
        $anio = substr(trim($fecha), 0, 4);
        $fecha = $dia . "/" . $mes . "/" . $anio;
        return $fecha;
    }

}

function contiene($array, $id) {
    if (is_array($array)) {
        for ($i = 0; $i < count($array); $i++) {
            if ($id == $array[$i]) {
                return true;
            }
        }
    }
    return false;
}

function obtenerVariablesRequest($variablesNoIncluidas) {
    $variables = "";

    $llavesP = array_keys($_POST);
    for ($i = 0; $i < count($_POST); $i++) {

        $id = $llavesP[$i];
        if (!contiene($variablesNoIncluidas, $id)) {
            $value = $_POST[$id];
            $variables .= "&" . $id . "=" . $value;
        }
    }

    //Reemplazo algun valor que venga por get.
    $llavesG = array_keys($_GET);
    for ($i = 0; $i < count($_GET); $i++) {
        $id = $llavesG[$i];
        if (!contiene($variablesNoIncluidas, $id)) {
            $value = $_GET[$id];
            $variables .= "&" . $id . "=" . $value;
        }
    }
    return $variables;
}

function reemplazarValores($query) {
    $idUsuario = session()->get('userid');

    $filtro = str_replace("{idUsuario}", $idUsuario, $query);

    //Reemplazo los valores que vengan por POST
    $llavesP = array_keys($_POST);
    for ($i = 0; $i < count($_POST); $i++) {
        $id = $llavesP[$i];
        $value = $_POST[$id];
        $filtro = str_replace("{" . $id . "}", $value, $filtro);
    }

    //Reemplazo algun valor que venga por get.
    $llavesG = array_keys($_GET);
    for ($i = 0; $i < count($_GET); $i++) {
        $id = $llavesG[$i];
        $value = $_GET[$id];
        $filtro = str_replace("{" . $id . "}", $value, $filtro);
    }

    return $filtro;
}

function limpiarVariablesRequest() {
    $arr = array_keys($_REQUEST);
    for ($i = 0; $i < count($arr); $i++) {
        $key = $arr[$i];
        $_REQUEST[$key] = str_replace("\\", "\\\\", $_REQUEST[$key]);
        $_REQUEST[$key] = str_replace("\"", "\\\\\"", $_REQUEST[$key]);
        $_REQUEST[$key] = str_replace("\'", "\\'", $_REQUEST[$key]);
        $_REQUEST[$key] = trim($_REQUEST[$key]);
    }
}

function alto(string $alto) {
    $height = "";

    if ($alto == "p") {
        $height = "-sm";
    } elseif ($alto == "g") {
        $height = "-lg";
    } else {
        $height = "";
    }

    return $height;
}

function color(string $color) {
    $colour = "-primary";

    if ($color == "gris") {
        $colour = "-secondary";
    } elseif ($color == "verde") {
        $colour = "-success";
    } elseif ($color == "rojo") {
        $colour = "-danger";
    } elseif ($color == "naranja") {
        $colour = "-warning";
    } elseif ($color == "celeste") {
        $colour = "-info";
    } elseif ($color == "blanco") {
        $colour = "-light";
    } elseif ($color == "negro") {
        $colour = "-dark";
    } else {
        $colour = "-primary";
    }

    return $colour;
}

if (!function_exists('extraer')) {

    /**
     * Extraer cadena de texto delimitada entre parametros.
     * 
     */
    function extraer($cadena, $antes, $despues, $cuenta) {
        if (!$cuenta) {
            return false;
        }

        $localizacion1 = $localizacion2 = 0;

        do {
            $localizacion1 = strpos($cadena, $antes, $localizacion1 + 1);
            if ($localizacion1 == false) {
                return false;
            }
            $cuenta--;
        } while ($cuenta > 0);

        $localizacion2 = strpos($cadena, $despues, $localizacion1 + 1);
        if ($localizacion2 == false) {
            return false;
        }
        $localizacion1 += strlen($antes);
        return substr($cadena, $localizacion1, $localizacion2 - $localizacion1);
    }

}


if (!function_exists('jlDateToGregorian')) {

    /**
     * convierte una fecha juliana en gregoriana.
     * 
     */
    function jlDateToGregorian($jl_date) {
        $greg_start = gregoriantojd(12, 31, 1899);
        return date("Y-m-d", jdtounix($greg_start + intval($jl_date)));
    }

}

if (!function_exists('DecimalToHora')) {

    /**
     * convierte un decimal en hora.
     * 
     */
    function DecimalToHora($decimal) {
        $hora_unix = ($decimal - 25569) * 86400;
        return gmdate("H:i:s", $hora_unix);
    }

}

//if (!function_exists('enviarCorreo')) {
//
//    /**
//     * Permite enviar correos utilizando PHPMailer.
//     * @static
//     * @param mixed $correoDestinatario email destino (array, string). Si es mixed [correoDestinatario], [nombreDestinatario]
//     * @param string $nombreDestinatario nombre destino. (si correoDestinatario es array, nombreDestinatario es vacio)
//     * @param string $asunto asunto del correo
//     * @param string $mensaje cuerpo del correo
//     * @param array $adjuntos (opcional) [urlarchivo][nombrearchivo]
//     * @return array true enviado, false no enviado, si es false, devuelve el error.
//     */
//    function enviarCorreo($correoDestinatario, $nombreDestinatario, $asunto, $mensaje, array $adjuntos = []) {
//        $retorno = false;
//        $error = "";
//        if ($correoDestinatario != '' AND $asunto != '' AND $mensaje != '') {
//
//            $mail = new PHPMailer\PHPMailer\PHPMailer();
//            $mail->isSMTP();
//            $mail->isHTML(true);
//            $mail->CharSet = 'UTF-8';
//            $mail->SMTPDebug = 2;
//            $mail->Mailer = "smtp";
//            $mail->SMTPAuth = true;
//            $mail->SMTPSecure = "tls";
//            $mail->Host = "smtp.office365.com";
//            $mail->Port = 587;
//            $mail->Timeout = 60;
//            $mail->Username = "esmis.notifications@avxcorp.onmicrosoft.com";
//            $mail->Password = "NoSp@mMa1l!$";
//            $mail->setFrom("esmis.notifications@avx.com", "Notificaciones Kyocera-AVX El Salvador");  //Who is sending the email
//            $mail->addReplyTo("esmis.notifications@avx.com", "Notificaciones Kyocera-AVX El Salvador");  //email address that receives the response
//
//            if (is_array($correoDestinatario)) {
//                foreach ($correoDestinatario as $correo) {
//                    $mail->addAddress($correo['correoDestinatario'], $correo['nombreDestinatario']);
//                }
//            } else {
//                $mail->addAddress($correoDestinatario, $nombreDestinatario);
//            }
//
//            $mail->Subject = $asunto;
//            $mail->Body = $mensaje;
//            $mail->AltBody = "";
//
//            $filas = count($adjuntos);
//
//            if ($filas > 0) {
//
//                foreach ($adjuntos as $adjunto) {
//
//                    $mail->addAttachment($adjunto['urlarchivo'], $adjunto['nombrearchivo']);
//                }
//            }
//
//            $send = 0;
//            $contador = 1;
//            //while ($contador == 1) {
//                //$send = $mail->send();
//                if (!$mail->send()) {
//                    echo $error .= "Error: " . $mail->ErrorInfo . "\n";
//                } else {
//                    $contador = 0;
//                    $retorno = true;
//                }
//            //}
//
//            $mail->SmtpClose();
//        }
//        return array($retorno, $error);
//    }
//}

if (!function_exists('redimensionarImagen')) {

    /**
     * Permite cambiar el tamaño de imagenes que se suben por medio de un formulario.
     * @param string $imagenOriginal el archivo de la imagen original.
     * @param int $max_ancho (opcional) nuevo ancho de la imagen (800 por defecto)
     * @param int $max_alto (opcional) nuevo alto de la imagen (600 por defecto)
     * @return GdImage, regresa un objeto de imagen 
     */
    function redimensionarImagen($imagenOriginal, $max_ancho = 800, $max_alto = 600) {
        list($width, $height, $type) = getimagesize($imagenOriginal);

        switch ($type) {
            case 1: $src = imagecreatefromgif($imagenOriginal);
                break;
            case 2: $src = imagecreatefromjpeg($imagenOriginal);
                break;
            case 3: $src = imagecreatefrompng($imagenOriginal);
                break;
            default: return 'no';
                break;
        }

        $porcentaje = 1; //Porcentaje es 1 cuando la imagen es mas pequeña que el tamaño solicitado. 

        if ($width > $height) {
            //Horizontal
            if ($width > $max_ancho) {
                // encontrar porcentaje
                $porcentaje = (($max_ancho * 100) / $width) / 100;
            }
        } elseif ($width < $height) {
            //Vertical
            if ($height > $max_alto) {
                // encontrar porcentaje
                $porcentaje = (($max_alto * 100) / $height) / 100;
            }
        } else {
            //Cuadrado
            $porcentaje = (($max_ancho * 100) / $width) / 100;
        }

        $nuevo_ancho = (int) ($width * $porcentaje);
        $nuevo_alto = (int) ($height * $porcentaje);

        $nuevaImagen = imagecreatetruecolor($nuevo_ancho, $nuevo_alto);

        if (($type == 1) OR ($type == 3)) {
            imagealphablending($nuevaImagen, false);
            imagesavealpha($nuevaImagen, true);
            $transparent = imagecolorallocatealpha($nuevaImagen, 255, 255, 255, 127);
            imagefilledrectangle($nuevaImagen, 0, 0, $nuevo_ancho, $nuevo_alto, $transparent);
        }

        imagecopyresampled($nuevaImagen, $src, 0, 0, 0, 0, $nuevo_ancho, $nuevo_alto, $width, $height);

        imagedestroy($src); // elimina la imagen original

        return $nuevaImagen; //regresa la imagen redimensionada y en formato jpg
    }

}


if (!function_exists('subirImagen')) {

    /**
     * Permite cargar imagenes a una ubicación especifica.
     * @param GdImage $imagen objeto de tipo imagen, que ha sido procesada por redimensionarImagen.
     * @param string $ruta ubicación en donde se almacenara la imagen.
     */
    function subirImagen($imagen, $ruta) {

        imagejpeg($imagen, $ruta, 100);
    }

}

if (!function_exists('url_reportes')) {

    /**
     * Permite cargar imagenes a una ubicación especifica.
     * @param int $puerto puede cambiar el puerto, 8443 por defecto 8080 sin ssl, 
     */
    function url_reportes($puerto = 8443) {

        $cadena = $_SERVER['REQUEST_SCHEME'] . "://" . $_SERVER['SERVER_NAME'] . ":$puerto";

        return $cadena;
    }

}

function code($cadena) {

    $encrypt_method = "AES-256-CBC";
    $secret_key = 'IT KAVX';
    $secret_iv = 'itKAVX@2024';
    $key = hash('sha256', $secret_key);
    $iv = substr(hash('sha256', $secret_iv), 0, 16);
    $nuevo = base64_encode(openssl_encrypt($cadena, $encrypt_method, $key, 0, $iv));

    return $nuevo;
}

function deco($texto) {

    $encrypt_method = "AES-256-CBC";
    $secret_key = 'IT KAVX';
    $secret_iv = 'itKAVX@2024';
    $key = hash('sha256', $secret_key);
    $iv = substr(hash('sha256', $secret_iv), 0, 16);
    $nuevo = openssl_decrypt(base64_decode($texto), $encrypt_method, $key, 0, $iv);
    return $nuevo;
}
