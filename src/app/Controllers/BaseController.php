<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 *
 * Extend this class in any new controllers:
 * ```
 *     class Home extends BaseController
 * ```
 *
 * For security, be sure to declare any new methods as protected or private.
 */
#[\AllowDynamicProperties]
abstract class BaseController extends Controller
{
    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */

    // protected $session;

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Load here all helpers you want to be available in your controllers that extend BaseController.
        // Caution: Do not put the this below the parent::initController() call below.
        // $this->helpers = ['form', 'url'];

        // Caution: Do not edit this line.
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.
        // $this->session = service('session');

        // Shim de desarrollo: la plantilla de producción resuelve usuario/badge
        // a partir de la sesión real. Aquí no hay login, así que sembramos
        // valores de desarrollo para poder probar los guardados.
        if (ENVIRONMENT !== 'production') {
            if (session()->get('username') === null) {
                session()->set('username', 'dev');
            }
            if (session()->get('badge') === null) {
                session()->set('badge', 'DEV001');
            }
        }
    }

    /**
     * Compatibilidad con el patrón de controladores de la plantilla de producción.
     *
     * La plantilla de producción renderiza sus vistas con el motor de vistas de
     * CodeIgniter (por eso las vistas pueden usar $this->extend()/section()).
     * Aquí resolvemos la vista a partir del namespace de producción y la
     * renderizamos con un renderer propio para que el layout de producción se
     * pueda sustituir por el shim de desarrollo (app/Views/plantilla/).
     *
     * Acepta la firma de producción: 'modulos\slip_production\Views\...php'.
     *
     * @param string $vista      Ruta o nombre de la vista (firma de producción)
     * @param array  $parameters Variables disponibles dentro de la vista
     * @param bool   $iframe     Mantiene la firma de producción; no se usa aquí
     */
    protected function newView(string $vista, array $parameters = [], bool $iframe = false): string
    {
        [$viewPath, $viewName] = $this->resolverVistaModulo($vista);

        $renderer = \Config\Services::renderer($viewPath, null, false);
        $renderer->setData($parameters);

        return $renderer->render($viewName);
    }

    /**
     * Resuelve una vista de módulo a su carpeta física y nombre relativo.
     *
     * Formato de producción: modulos\slip_production\Views\{subcarpeta\}vista.php
     *
     * @return array{0:string,1:string} [ruta de la carpeta Views, nombre de vista sin extensión]
     */
    private function resolverVistaModulo(string $vista): array
    {
        $vista = str_replace('\\', '/', $vista);
        $vista = ltrim($vista, '/');

        if (str_ends_with($vista, '.php')) {
            $vista = substr($vista, 0, -4);
        }

        if (preg_match('#^([^/]+)/([^/]+)/Views/(.+)$#', $vista, $m)) {
            $namespace = $m[1] . '\\' . $m[2];
            $paths = service('autoloader')->getNamespace($namespace);

            if (is_array($paths) && $paths !== []) {
                $moduleRoot = rtrim($paths[0], '/\\');
                $viewPath   = $moduleRoot . '/Views';

                return [$viewPath, $m[3]];
            }
        }

        // Fallback para vistas de app/Views.
        return [APPPATH . 'Views', $vista];
    }

    /**
     * Shim de desarrollo de la validación de sesión de la plantilla de producción.
     * En producción este método valida la sesión y los permisos del usuario.
     */
    protected function evaluarSesion($evaluar = true): void
    {
        // Sin validación en desarrollo.
    }
}