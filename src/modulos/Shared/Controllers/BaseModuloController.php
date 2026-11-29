<?php

namespace Modulos\Shared\Controllers;

use App\Controllers\BaseController;

/**
 * Controlador base para todos los módulos dentro de /modulos.
 * Centraliza la lógica para renderizar vistas que viven fuera de app/Views,
 * evitando depender del resolutor de namespaces de view() de CodeIgniter.
 */
abstract class BaseModuloController extends BaseController
{
    /**
     * Infiere el nombre del módulo automáticamente a partir del namespace del controlador.
     * Convención esperada: Modulos\{NombreModulo}\Controllers\...
     */
    protected function getModuloName(): string
    {
        $parts = explode('\\', static::class);

        if (isset($parts[0], $parts[1]) && $parts[0] === 'Modulos') {
            return $parts[1];
        }

        throw new \RuntimeException(sprintf(
            'No se pudo inferir el nombre del módulo desde la clase [%s]. Verifique que siga la convención Modulos\\{NombreModulo}\\...',
            static::class
        ));
    }

    /**
     * Renderiza una vista infiriendo automáticamente el módulo del controlador actual.
     *
     * @param string $vista Nombre del archivo de vista, sin extensión (ej: 'index')
     * @param array  $data  Variables a extraer dentro de la vista
     *
     * @return string HTML renderizado
     */
    protected function renderView(string $vista, array $data = []): string
    {
        return $this->renderModuloView($this->getModuloName(), $vista, $data);
    }

    /**
     * Renderiza una vista de un módulo específico.
     *
     * @param string $modulo Nombre del módulo (ej: 'Productos')
     * @param string $vista  Nombre del archivo de vista, sin extensión (ej: 'index')
     * @param array  $data   Variables a extraer dentro de la vista
     *
     * @return string HTML renderizado
     */
    protected function renderModuloView(string $modulo, string $vista, array $data = []): string
    {
        $viewPath = ROOTPATH . "modulos/{$modulo}/Vistas/{$vista}.php";

        if (! is_file($viewPath)) {
            throw new \RuntimeException("Vista no encontrada: {$viewPath}");
        }

        extract($data);

        ob_start();
        include $viewPath;
        return ob_get_clean();
    }
}