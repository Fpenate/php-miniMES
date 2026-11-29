# Guía Arquitectónica: Creación de Nuevos Módulos en CodeIgniter 4

Esta guía documenta el estándar arquitectónico y el procedimiento paso a paso para implementar nuevos módulos autónomos dentro de la carpeta `modulos/`, tomando como referencia la implementación de `Categorias`.

---

## 1. Fundamentos y Arquitectura

Antes de escribir código, es crucial entender los tres pilares que hacen funcionar esta estructura:

### A. Autoloading PSR-4
En CodeIgniter 4, el autoloader (`app/Config/Autoload.php`) tiene registrado el namespace raíz de los módulos:
```php
public $psr4 = [
    APP_NAMESPACE => APPPATH,
    'Config'      => APPPATH . 'Config',
    'Modulos'     => ROOTPATH . 'modulos',
];
```
Esto significa que cualquier clase con namespace `Modulos\X\...` se buscará directamente en la carpeta física `modulos/X/...`.
> [!IMPORTANT]
> Linux es **case-sensitive**. Si el namespace dice `Modulos\Categorias\Controllers`, la carpeta física en disco debe llamarse exactamente `modulos/Categorias/Controllers/`. Un error de mayúsculas romperá la carga de clases.

### B. Desacoplamiento de Vistas e Inferencia Automática (`BaseModuloController`)
Nativamente, la función helper `view()` de CodeIgniter 4 busca plantillas dentro de `app/Views/`. Para mantener cada módulo autocontenido (con sus propias vistas dentro de `modulos/{NombreModulo}/Vistas/`), se utiliza `BaseModuloController`:
```php
// Infiere automáticamente el nombre del módulo a partir de su namespace:
$this->renderView('index', $data);
```
Este método detecta mediante reflexión el módulo del controlador (ej: `Modulos\Categorias\Controllers\...` -> `Categorias`), localiza el archivo en `ROOTPATH . "modulos/{$modulo}/Vistas/{$vista}.php"`, extrae las variables de forma aislada y captura el buffer de salida.


### C. Ciclo de Vida de una Petición (Request Lifecycle)

```mermaid
sequenceDiagram
    autonumber
    actor Cliente as Navegador / HTTP
    participant Router as app/Config/Routes.php
    participant ModRoutes as modulos/{Modulo}/Routes
    participant Ctrl as {Modulo}Controller
    participant Model as {Modulo}Model
    participant DB as MySQL (ci4_db)
    participant View as {Modulo}/Vistas/index.php

    Cliente->>Router: GET /categorias
    Router->>ModRoutes: Carga categorias_routes.php
    ModRoutes->>Ctrl: Despacha a index()
    Ctrl->>Model: new CategoriasModel() -> findAll()
    Model->>DB: SELECT * FROM categorias
    DB-->>Model: Resultados
    Model-->>Ctrl: Array de categorías
    Ctrl->>View: renderModuloView('Categorias', 'index', $data)
    View-->>Ctrl: HTML generado
    Ctrl-->>Cliente: HTTP 200 con cuerpo HTML
```

---

## 2. Estructura Estándar de un Módulo

Cada módulo debe replicar la siguiente estructura de directorios:

```text
modulos/
└── {NombreModulo}/
    ├── Controllers/
    │   └── {NombreModulo}Controller.php
    ├── Models/
    │   └── {NombreModulo}Model.php
    ├── Routes/
    │   └── {nombre_modulo}_routes.php
    └── Vistas/
        └── index.php
```

---

## 3. Procedimiento Paso a Paso

Supongamos que deseas crear el módulo **Clientes** (`modulos/Clientes`).

### Paso 1: Base de Datos y Migración
Toda entidad necesita persistencia. Se crea una migración en `app/Database/Migrations/`:

```php
<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateClientesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'auto_increment' => true,
            ],
            'nombre' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
            ],
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
            ],
            'activo' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('clientes', true);
    }

    public function down()
    {
        $this->forge->dropTable('clientes', true);
    }
}
```

---

### Paso 2: Crear la Estructura de Directorios
Crear las carpetas del módulo:
- `modulos/Clientes/Controllers`
- `modulos/Clientes/Models`
- `modulos/Clientes/Routes`
- `modulos/Clientes/Vistas`

---

### Paso 3: Crear el Modelo
Ubicación: `modulos/Clientes/Models/ClientesModel.php`

```php
<?php

namespace Modulos\Clientes\Models;

use CodeIgniter\Model;

class ClientesModel extends Model
{
    protected $table            = 'clientes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nombre',
        'email',
        'activo',
    ];

    // Control de fechas automático
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Reglas de validación
    protected $validationRules = [
        'nombre' => 'required|min_length[3]|max_length[150]',
        'email'  => 'required|valid_email|max_length[150]',
    ];
}
```

---

### Paso 4: Crear el Controlador
Ubicación: `modulos/Clientes/Controllers/ClientesController.php`

> [!NOTE]
> Siempre heredar de `Modulos\Shared\Controllers\BaseModuloController` para heredar `renderModuloView`.

```php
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
```

---

### Paso 5: Crear la Vista
Ubicación: `modulos/Clientes/Vistas/index.php`

> [!CAUTION]
> Siempre sanitizar salidas dinámicas con `esc()` para evitar inyecciones XSS.

```php
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Módulo Clientes</title>
</head>
<body>
    <h1>Listado de Clientes</h1>

    <?php if (! empty($clientes)): ?>
        <ul>
            <?php foreach ($clientes as $cliente): ?>
                <li>
                    <strong><?= esc($cliente['nombre']) ?></strong>
                    (<?= esc($cliente['email']) ?>)
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>No hay clientes registrados.</p>
    <?php endif; ?>
</body>
</html>
```

---

### Paso 6: Definir las Rutas del Módulo
Ubicación: `modulos/Clientes/Routes/clientes_routes.php`

```php
<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('clientes', '\Modulos\Clientes\Controllers\ClientesController::index');
```

---

> [!TIP]
> **¿Y el registro en `Routes.php`?**  
> ¡Ya no hace falta ningún paso manual! Gracias al **auto-discovery** configurado en `app/Config/Routes.php`, CodeIgniter detecta y carga automáticamente cualquier archivo que siga el patrón `modulos/*/Routes/*_routes.php`. Creás el archivo y la ruta ya está viva.

---

## 4. Checklist de Verificación Rápida

Antes de dar por completado un módulo, verificar en terminal o contenedor:

1. **Rutas detectadas por el framework:**
   ```bash
   docker exec ci4_app php spark routes
   ```
   Debe listar la ruta configurada apuntando a su respectivo controlador.

2. **Respuesta HTTP:**
   ```bash
   curl -i http://localhost:8080/clientes
   ```
   Debe devolver código `HTTP/1.1 200 OK` con el HTML generado.

---

## 5. Errores Comunes (Gotchas)

| Error | Causa Raíz | Solución |
|---|---|---|
| **404 Not Found** | El archivo de rutas no sigue la convención de nombre o ubicación. | Nombrarlo con el sufijo `_routes.php` dentro de `modulos/{Modulo}/Routes/` (ej: `clientes_routes.php`). |
| **Class not found** | El nombre de una carpeta no coincide con el namespace (PSR-4 en Linux). | Revisar mayúsculas y minúsculas exactas en carpetas y clases. |
| **RuntimeException: No se pudo inferir el nombre del módulo** | El controlador no respeta la convención `Modulos\{NombreModulo}\Controllers`. | Asegurar que el namespace del controlador sea exactamente `Modulos\{NombreModulo}\Controllers`. |
| **Table doesn't exist** | La tabla no fue creada en la base de datos MySQL. | Ejecutar la migración o crear la tabla con el schema correspondiente. |

