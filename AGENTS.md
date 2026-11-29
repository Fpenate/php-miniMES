# AGENTS.md

## Repository layout

- `src/` is the real CodeIgniter 4.7 application; the docroot is `src/public/`.
- Everything outside `src/` is Docker or reference material:
  - `docker-compose.yml` + root `.env` run the stack.
  - `app/Dockerfile` is the image definition (build context is `./app`, not the CI4 `src/app`).
  - `archivos_utilizados/` and `modulo_funciona/` are reference snippets/legacy code, not autoloaded.
- There is no PHP or Composer on the host. Run PHP/Composer commands through Docker from the repo root.
- App: `http://localhost:8080`. MySQL: `localhost:3308` from the host, `db:3306` inside containers.
- Root `.env` is for Compose interpolation; `src/.env` is the CI4 runtime config. Database credentials are duplicated in both, so update both together.

## Commands

```bash
docker compose up -d --build
docker compose exec app composer install

docker compose exec app php spark routes
docker compose exec app php spark migrate

# Full suite (use --no-coverage, see note below)
docker compose exec app php vendor/bin/phpunit --no-coverage

# Single file / single test
docker compose exec app php vendor/bin/phpunit --no-coverage tests/unit/HealthTest.php
docker compose exec app php vendor/bin/phpunit --no-coverage --filter HealthTest
```

- `composer test` and plain `phpunit` exit non-zero because `phpunit.dist.xml` enables coverage and the image has no coverage driver. Use `--no-coverage` for a clean verification run.
- PHPUnit's test database is SQLite `:memory:` by default (`src/app/Config/Database.php`); tests do not need the MySQL container.
- MySQL shell: `docker exec -it ci4_db mysql -uci4_user -pci4_password_segura ci4_db`
- Tables `categorias`, `clientes`, and `test_connection` already exist and contain data. `php spark migrate:status` still reports `CreateCategoriasTable` as pending, so inspect the DB before running migrations blindly.

## Module architecture

- Business features live in `src/modulos/{Modulo}/` with `Controllers/`, `Models/`, `Routes/`, `Vistas/` (Spanish folder names; `Services/` is also used).
- Namespace convention is `Modulos\{Modulo}\...`; the PSR-4 map is in `src/app/Config/Autoload.php` (`'Modulos' => ROOTPATH . 'modulos'`). Linux is case-sensitive, so folder and namespace casing must match exactly.
- `src/app/Config/Routes.php` glob-loads every `src/modulos/*/Routes/*_routes.php`. Add a route file there; there is no central route registration. The filename must end in `_routes.php`.
- Controllers extend `Modulos\Shared\Controllers\BaseModuloController` and return `$this->response->setBody($this->renderView('index', $data))`.
- Use `renderView()`, not CI's native `view()`: it resolves `src/modulos/{Modulo}/Vistas/{view}.php` directly because module views live outside `src/app/Views`.
- Views are standalone full HTML pages with inline CSS. There is no npm/Vite/Tailwind build pipeline.
- Migrations live centrally in `src/app/Database/Migrations/` under the `App\Database\Migrations` namespace, not inside modules.
- Source code, UI, and docs are in Spanish; preserve existing names and writing style.

## Existing features and gotchas

- `/test-db` is handled by `App\Controllers\TestDBController` and queries the `test_connection` table.
- `Importador` is a configurable template currently targeting the `clientes` table. To retarget it, edit both `ImportadorModel::$table`/`$allowedFields` and `ExcelImportService::$columnMapping`/`$startRow`.
- The importer template download reads `src/writable/plantilla_ejemplo.xlsx`, not `src/modulos/Importador/plantilla_ejemplo.xlsx`.
- Global CSRF is disabled in `src/app/Config/Filters.php`; `csrf_field()` in views has no effect unless the `csrf` filter is enabled.
- Before adding modules or Excel importers, read `src/docs/guia_creacion_modulos.md` and `src/GUIA_IMPORTADOR_EXCEL.md`; both match the current implementation.

## Production template compatibility

- `src/app/Helpers/funciones_helper.php`, `src/app/Helpers/campos_helper.php`, and `src/app/Models/newModel.php` were imported from the production template. `campos_helper.php` was reconstructed from a duplicated source file; run `php -l` after editing it.
- `src/modulos/SlipProduction/` is the adapted production module. It queries the separate `slip_production_control_db` database: recreate it with `schema_slip_db.sql` + `schema_slip_db_seed.sql`, then grant `ci4_user` access. See `src/modulos/SlipProduction/README.md`.
- `SlipProductionController` mirrors production: it extends `App\Controllers\BaseController` and calls `newView()`. `BaseController::newView()` is a development compatibility shim; `evaluarSesion()` is intentionally absent and must be added from the production template.
- `SlipProduction` generates `lote_slurry` as `BODY-AÑO-XXXX` with a per-BODY/year counter in `correlativos`; `generarCorrelativo()` performs the upsert inside a transaction. Turno is still fixed to `T2` until the turn rule is defined.
- `MoliendaSlurryController`/`MoliendaSlurryModel` add the NETZSCH form: only `ACTIVO` lots for the selected BODY, PSA/LOI/RPM/temperature/pressure/power/fill-time fields, `flujo = 1 / tiempo_llenado_jarra`, insert into `molienda_slurry`, and state change to `MOLIENDA` in one transaction. SWECO is not implemented yet.
- The development seed loads the BODY catalog as `304`, `530`, and `C6A`.
- `schema_slip_db.sql` includes two compatibility columns (`lotes_ceramica`, `lotes_glasfrit`) because the current module saves comma-separated text. The normalized schema uses the child tables `slurry_ceramica` and `slurry_glasfrit`; migrate the module to those before production.
