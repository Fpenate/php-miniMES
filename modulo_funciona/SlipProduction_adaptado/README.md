# Módulo Slip Production

Módulo adaptado desde `modulo_funciona/slip_production` para la arquitectura modular de este proyecto.

## Rutas

- `GET /slip_production`
- `GET /slip_production/cargado_de_slurry_index`
- `GET /slip_production/new_cargado_slurry_form`
- `POST /slip_production/new_cargado_slurry_save`
- `GET /slip_production/molienda_slurry`
- `GET /slip_production/molienda_netzsch_form`
- `POST /slip_production/molienda_netzsch_save`

## Base de datos

Desde la raíz del repositorio:

```bash
docker exec -i ci4_db mysql -uroot -proot_password_segura < schema_slip_db.sql
docker exec -i ci4_db mysql -uroot -proot_password_segura < schema_slip_db_seed.sql
docker exec ci4_db mysql -uroot -proot_password_segura \
  -e "GRANT ALL PRIVILEGES ON slip_production_control_db.* TO 'ci4_user'@'%'; FLUSH PRIVILEGES;"
```

`schema_slip_db_seed.sql` carga bodies y lotes Zephrym de ejemplo para desarrollo. No usar en producción.

## Adaptaciones realizadas

- Namespace `Modulos\SlipProduction` y carpetas `Controllers`, `Models`, `Routes`, `Vistas`.
- Controlador con el patrón de producción: extiende `App\Controllers\BaseController` y usa `newView()`.
- `newView()` se agregó al `BaseController` de este proyecto como capa de compatibilidad para resolver vistas de módulos (`Views` o `Vistas`) sin depender del layout de producción.
- No se agregó `evaluarSesion()`: esa función pertenece a la plantilla de producción y se incorpora allá.
- Vistas standalone con Bootstrap por CDN, sin depender del layout `plantilla/plantilla` de producción.
- Helpers de producción copiados a `src/app/Helpers/funciones_helper.php` y `campos_helper.php`.
- Modelo base copiado a `src/app/Models/newModel.php`.
- El formulario envía por `fetch()` y conserva la respuesta JSON del controlador.

## Comportamiento actual

- `lote_slurry` se genera automáticamente con el formato `BODY-AÑO-XXXX` (ej.: `304-26-0001`).
- El correlativo es independiente por BODY y año.
- `generarCorrelativo()` hace el alta/incremento en `correlativos` mediante `INSERT ... ON DUPLICATE KEY UPDATE` dentro de una transacción, para evitar lotes duplicados.
- `existeFilaCorrelativo()` ahora solo consulta; ya no inserta filas.
- El catálogo de desarrollo carga los BODY `304`, `530` y `C6A`.
- Turno fijo: `T2` (pendiente de definir la regla de turnos).
- Los lotes de cerámica y glas frit se guardan como texto separado por comas en columnas de compatibilidad (`lotes_ceramica`, `lotes_glasfrit`), aunque el esquema nuevo tiene tablas relacionadas.
- `usuario` y `badge` se obtienen con `session()->get('username')` y `session()->get('badge')`. En desarrollo quedan vacíos porque el login vive en la plantilla de producción.

### Molienda de Slurry - NETZSCH

- `MoliendaSlurryController` y `MoliendaSlurryModel` implementan el formulario NETZSCH.
- El menú `GET /slip_production/molienda_slurry` muestra el acceso a NETZSCH, el acceso SWECO queda deshabilitado para una etapa posterior y lista las moliendas registradas.
- El formulario solo muestra lotes `lotes_slurry.estado = 'ACTIVO'` del BODY seleccionado.
- Al guardar se registran PSA D50/D10/D90 iniciales (4 decimales), LOI inicial (2 decimales), RPM de bomba/agitador (máximo 4 dígitos), temperatura, presión, potencia y tiempo de llenado de jarra (2 decimales).
- `flujo` se recalcula en el servidor con `1 / tiempo_llenado_jarra` y se guarda con 8 decimales.
- `tipo_molino` se guarda como `NETZSCH`, `fecha_inicio` usa `CURRENT_DATE`, y el lote cambia de `ACTIVO` a `MOLIENDA`.
- El insert y el cambio de estado se ejecutan en una sola transacción; también se rechaza un lote que ya tenga una molienda registrada.

Pendientes según el documento: formulario SWECO, límite de 6 lotes de cerámica/glas frit, definir si se usan columnas separadas o tablas relacionadas, y reglas de turno.
