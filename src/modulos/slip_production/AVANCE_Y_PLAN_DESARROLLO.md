# SLIP Production Control App — Estado actual y plan de desarrollo

**Módulo:** `src/modulos/slip_production/` (namespace `modulos\slip_production\...`)
**Base de datos:** `slip_production_control_db` (25 tablas, MySQL 8)
**App:** `http://localhost:8080` (contenedor `ci4_app`) · PHPUnit con SQLite en memoria
**Fecha:** 04-12-2026

---

## 1. Estado global

| Dimensión | Estado | Comentario |
|---|---|---|
| Integración en el proyecto CI4 | **100 %** | Módulo cargado por auto-discovery, 43 rutas, vistas renderizando con layout. |
| Formularios implementados y probados | **12 / 14** | Cargado, Molienda NETZSCH, Molienda SWECO, PSA, Filtrado a Olla, Zephrym, Ajuste, Combinados, Binder, Calidad Final, Retrabajo, Ajuste de Retrabajo. |
| Formularios faltantes | **2 / 14** | Entrega BU, Solicitud BU. |
| Trazabilidad de estados | **Parcial** | ACTIVO → MOLIENDA → PROCESADO → FILTRADO → AJUSTADO → COMBINADO (LLENANDO/RECIRCULACION/LISTO). Retrabajo: ACTIVO → EN_AJUSTE → AJUSTADO. Falta ENTREGA BU. |
| Login / perfiles / menú | **0 %** | Lo provee la plantilla de producción; aquí se usa un shim de desarrollo. |

---

## 2. Funcionalidades listas y probadas

| # | Proceso | Rutas | Tablas | Estados que maneja | Prueba de guardado |
|---|---|---|---|---|---|
| 1 | Cargado de Slurry | `cargado_de_slurry_index`, `new_cargado_slurry_form`, `new_cargado_slurry_save` | `lotes_slurry`, `slurry_ceramica`/`slurry_glasfrit` (sin uso) | ACTIVO | ✅ (correlativo `BODY-YY-XXXX`) |
| 2 | Molienda NETZSCH | `molienda_de_slurry_netzsch_*` | `molienda_slurry` | ACTIVO → MOLIENDA | ✅ (`flujo = 1/tiempo_llenado_jarra`) |
| 3 | Molienda SWECO | `molienda_de_slurry_sweco_*` | `molienda_slurry` | ACTIVO → MOLIENDA | ✅ |
| 4 | Resultados PSA | `resultados_psa_index`, `new_resultados_psa_form`, `new_resultado_psa_save` | `resultados_psa` | MOLIENDA → PROCESADO | ✅ (`tiempo_molido`, `spam`) |
| 5 | Filtrado a Olla | `lotes_slip_filtrado_olla_*` | `lotes_slip_filtrado_olla`, `lote_slip_slurry` | PROCESADO → FILTRADO | ✅ (single y combinado) |
| 6 | Zephrym | `lotes_zephrym_*` | `lotes_zephrym` | — | ✅ (correlativo `YY-XXXX`) |
| 7 | Ajuste de Slurry | `ajuste_slurry_*` | `ajustes`, `ajuste_binder_lotes` | ACTIVO → AJUSTADO | ✅ (transacción + detalle binder) |
| 8 | Combinados | `combinados_*` | `lotes_combinados`, `lote_combinado_slip` | AJUSTADO → LLENANDO / RECIRCULACION / LISTO | ✅ (correlativo `BODY-B-YY-XXXX`) |
| 9 | Creación de Binder | `binder_*` | `lotes_binder` | — (lote auxiliar) | ✅ (correlativo `TIPO-YY-XXXX`) |
| 10 | Calidad Final | `calidad_final_*` | `calidad_final` | AJUSTADO/EN_AJUSTE ↔ AJUSTADO · LISTO (sin cambio) | ✅ (single y multi-lote retrabajo) |
| 11 | Retrabajo de Slip | `retrabajo_*` | `retrabajo`, `retrabajo_ollas` | — (nace ACTIVO) | ✅ (correlativo `BODY-R-YY-XXXX`) |
| 12 | Ajuste de Retrabajo | `ajuste_retrabajo_*` | `ajuste_retrabajo`, `ajuste_retrabajo_lotes` | ACTIVO → EN_AJUSTE | ✅ (multi-lote + `peso_final` calculado) |

### Detalle de lo que hace cada uno

- **Cargado:** inserta lote, BODY, generación, BCPM, Zephrym, cerámica/glas frit (CSV), Y2O3, BaCO3, MgO, MnCO3, fecha, turno `T2`, usuario y badge. Queda en `ACTIVO`.
- **Molienda NETZSCH:** PSA inicial D50/D10/D90, LOI, RPM bomba/agitador, temperatura, presión, potencia, tiempo de llenado; calcula `flujo` en servidor.
- **Molienda SWECO:** solo PSA D50/D10/D90 + LOI.
- **PSA:** horas/minutos, `tiempo_molido = horas + minutos/60`, `spam = D90 - D10`, cambia a `PROCESADO`.
- **Filtrado a Olla:**
  - 1 slurry → `lote_slip` = nombre del slurry, `es_combinado = 0`.
  - 2–5 slurrys → `lote_slip = BODY-C-YY-XXXX` (nuevo tipo `FILTRADO` en `correlativos`), `es_combinado = 1`.
  - Guarda cabecera + detalle (`lote_slip_slurry` con peso por slurry) + `peso_filtrado_total` (suma).
  - Cambia cada slurry a `FILTRADO` en la misma transacción.
- **Zephrym:** correlativo `YY-XXXX`, BCPM, Hypermer, LOD, viscosidades 44/800.
- **Binder:** tipo de `cat_tipo_binder` (BUTVAR/BMS), lote de polvo digitado, BCPM, LOD y viscosidades @10/@100; genera `lote_binder` con correlativo `TIPO-YY-XXXX` (`BMS-26-0001`). Fecha, usuario y badge se toman automáticamente.
- **Calidad Final:** según tipo de prueba carga los lotes disponibles (`SLIP VIRGEN` → AJUSTADO/EN_AJUSTE; `SLIP COMBINADO` → LISTO; `RETRABAJO` → EN_AJUSTE multi-lote). Guarda LOD, LOI, NVO, viscosidades @44/@800 y peso; con `Liberar así = SÍ` los valores son obligatorios y el lote queda liberado (`liberar_asi = 1`). En retrabajo el peso total se reparte entre los lotes seleccionados. Excluye lotes ya liberados.
- **Retrabajo de Slip:** BODY + una o más ollas (número entero y peso > 0, sin números repetidos); el peso total se calcula sumando las ollas. Genera `lote_retrabajo` con correlativo `BODY-R-YY-XXXX` (`304-R-26-0001`) y nace en estado `ACTIVO`. Fecha, usuario y badge automáticos.
- **Ajuste de Retrabajo:** selecciona BODY y uno o más lotes de retrabajo `ACTIVO`; guarda LOI Inicial, lote de BCPM y cantidad de BCPM; calcula `peso_final = (Σ pesos de los lotes + cantidad BCPM) / nº de lotes` y deja los lotes en `EN_AJUSTE`. El formulario muestra el peso final calculado en vivo.

### Endpoints auxiliares (carga dinámica de selects)

- `GET slip_production/get_lotes_slurry_by_body/(:num)` → slurrys `ACTIVO` por BODY.
- `GET slip_production/get_lotes_slurry_by_body_estado_procesado/(:num)/(:segment)` → slurrys por BODY y estado (usado por Filtrado para `PROCESADO`).
- `GET slip_production/get_lotes_slip_filtrado_by_body/(:num)` → lotes filtrados `ACTIVO` por BODY (Ajuste).
- `GET slip_production/get_lotes_slip_ajustado_by_body/(:num)` → lotes filtrados `AJUSTADO` por BODY (Combinados).
- `GET slip_production/get_lotes_calidad_final_by_body/(:num)/(:segment)` → lotes disponibles por BODY y tipo de prueba (Calidad Final).

---

## 3. Correcciones realizadas durante la integración

1. **Namespace / rutas:** alias PSR-4 `modulos\slip_production` → `modulos/slip_production`; rutas movidas a `Routes/*_routes.php`.
2. **Renderizado:** `BaseController::newView()` ahora usa el motor de vistas de CI4 (antes `include` plano, lo que rompía `$this->extend()`).
3. **Layout/JS:** shims `plantilla/plantilla`, `plantilla/plantillaIframe` y `public/js/funciones.js` (funciones usadas: `entero`, `decimal`, `RecorrerForm`, `mostrarFrame`, `frameJsAlFinal`, `base_url`).
4. **Sesión de desarrollo:** semilla `username=dev` / `badge=DEV001` (solo `ENVIRONMENT !== production`).
5. **Filtrado a Olla reescrito** (era el más desviado del requerimiento): combinado + detalle + estado `FILTRADO` + peso total.
6. **Índice de Filtrado** ahora muestra datos reales (antes pasaba `[]`).
7. **`cerrarModalYRecargar()`** ahora recarga la página (antes solo ocultaba el modal).
8. **Mensajes de error** usan `$resultado['error']` en lugar del literal `"ERROR"`.
9. **Ruta SWECO** corregida (`newMoliendaSlurrySwecoForm`/`SwecoSave`).
10. **`evaluarSesion()`** shim + firma `: void` en los 5 controladores (compatibilidad PHP 8.2).
11. **Badge de estado** en Cargado: rama `else` para estados no contemplados (`FILTRADO`, etc.).
12. **`new_molienda_sweco_slurry_form`** arreglado (método mal nombrado en la ruta).
13. **Columna `loi_inicial`** agregada a `ajuste_retrabajo` (la tabla no la tenía y el formulario la requiere); sincronizada en `schema_slip_db.sql` y en el dump.

---

## 4. Plan paso a paso (lo que falta)

> Orden por dependencias: cada fase se puede empezar cuando termina la anterior; dentro de una fase, las tareas marcadas con 🔀 son paralelizables.

### Fase 0 — Semillas y transversales (bloqueante para Ajuste/Combinados)
- [x] Seed `cat_tipo_binder` (BUTVAR, BMS) y `cat_almacenamiento` (BT1…BT9, BARRIL).
- [ ] Decidir cerámica/glas frit: ¿columnas `Lote 1..6` o tablas hijas `slurry_ceramica`/`slurry_glasfrit`? (afecta Cargado).
- [ ] Decidir si el Lote de Zephrym es obligatorio en Cargado.
- [ ] Unificar catálogo de estados (`EN_AJUSTE` vs `EN AJUSTE`, `RECIRCULACION` vs `EN_RECIRCULACION`).

### Fase 1 — Ajuste y Combinados 🔀 (dependen solo de Filtrado, ya listo)
Ambos consumen lotes `lotes_slip_filtrado_olla` en estado `ACTIVO`.

**1.1 Ajuste** (`ajustes`, `ajuste_binder_lotes`) — ✅ **Implementado**
- Formulario: lote slip ACTIVO, LOI, peso, tipo/lotes de binder (últimos 5, multi), LOD, cantidades.
- Regla: `LOI` y `peso`; binder tomado de `cat_tipo_binder`.
- Estado resultante: `AJUSTADO`.
- Implementación: `AjusteSlurryController` + `AjusteSlurryModel` + `Views/ajuste_slurry/`; rutas `ajuste_slurry_index`, `new_ajuste_slurry_form`, `new_ajuste_slurry_save` y endpoint `get_lotes_slip_filtrado_by_body/(:num)`.
- Seeded `cat_tipo_binder` con `BUTVAR` y `BMS`. Si `lotes_binder` está vacía, el multi-select de binder se muestra deshabilitado y el ajuste guarda sin detalle de binder (la tabla `lotes_binder` ya se llena con el formulario de Binder de la Fase 3.2).

**1.2 Combinados (Barril / Bulk Tank)** (`lotes_combinados`, `lote_combinado_slip`) — ✅ **Implementado**
- 2–5 lotes de SLIP en estado `AJUSTADO`, destino BULK/BARRIL (304 → BULK por defecto), almacenamiento de `cat_almacenamiento`.
- `fecha_cierre`, `fecha_listo = cierre + 14 días`, estados `LLENANDO`/`RECIRCULACION`/`LISTO`.
- Regla de recirculación antes de quedar `LISTO`.
- Implementación: `CombinadosController` + `CombinadosModel` + `Views/combinados/`; rutas `combinados_index`, `new_combinado_form`, `new_combinado_save` y endpoint `get_lotes_slip_ajustado_by_body/(:num)`.
- Destino `BULK_TANK`: estado `LLENANDO`; si “¿Desea cerrar el Bulk Tank?” = SÍ → `RECIRCULACION` con `fecha_cierre = hoy` y `fecha_listo = hoy + 14 días`. Destino `BARRIL`: estado `LISTO` y almacenamiento fijo `BARRIL`.
- Los lotes de SLIP de origen **no cambian de estado** (siguen `AJUSTADO`); queda pendiente definir si un lote puede combinarse más de una vez.

> 🔀 Se pueden desarrollar en paralelo; comparten solo el patrón de index/form/fetch.

### Fase 2 — Calidad Final y Retrabajo 🔀 (dependen de Fase 1)
**2.1 Calidad Final** (`calidad_final`) — ✅ **Implementado**
- Implementación: `CalidadFinalController` + `CalidadFinalModel` + `Views/calidad_final/`; rutas `calidad_final_index`, `new_calidad_final_form`, `new_calidad_final_save` y endpoint `get_lotes_calidad_final_by_body/(:num)/(:segment)`.
- Tipo de prueba: `SLIP VIRGEN` (un lote `AJUSTADO`/`EN_AJUSTE`), `SLIP COMBINADO` (un lote `LISTO`), `RETRABAJO` (uno o más lotes `EN_AJUSTE`, con reparto de valores y de `peso_total`).
- Regla "Liberar así": `SÍ` exige todos los valores numéricos, marca `liberar_asi = 1` y deja el lote en `AJUSTADO` (el combinado se queda en `LISTO`); `NO` deja el lote en `EN_AJUSTE`. Se excluyen los lotes ya liberados.
- Fecha de finalización, usuario y badge automáticos.

**2.2 Retrabajo de Slip** (`retrabajo`, `retrabajo_ollas`) — ✅ **Implementado**
- Depende de Combinados/Filtrado (lotes disponibles).
- Correlativo `BODY-R-YY-XXXX`, múltiples ollas y peso total.
- Implementación: `RetrabajoController` + `RetrabajoModel` + `Views/retrabajo/`; rutas `retrabajo_index`, `new_retrabajo_form`, `new_retrabajo_save`.
- El formulario permite agregar/quitar ollas dinámicamente, muestra el peso total calculado y valida números de olla repetidos.
- Guarda cabecera + detalle (`retrabajo_ollas`) en una transacción; el lote nace en `ACTIVO` y conserva `EN_AJUSTE`/`AJUSTADO` para Calidad Final y Ajuste de Retrabajo.

### Fase 3 — Ajuste de Retrabajo y Binder 🔀
**3.1 Ajuste de Retrabajo** (`ajuste_retrabajo`, `ajuste_retrabajo_lotes`) — ✅ **Implementado**
- Depende de Retrabajo.
- Multi-lote, LOI, BCPM, `peso_final = (Σ pesos + BCPM) / nº lotes`.
- Implementación: `AjusteRetrabajoController` + `AjusteRetrabajoModel` + `Views/ajuste_retrabajo/`; rutas `ajuste_retrabajo_index`, `new_ajuste_retrabajo_form`, `new_ajuste_retrabajo_save` y endpoint `get_retrabajos_activos_by_body/(:num)`.
- Solo acepta lotes `ACTIVO` del BODY elegido y los pasa a `EN_AJUSTE` dentro de la misma transacción; guarda cabecera + detalle (`ajuste_retrabajo_lotes`).
- Se agregó la columna `loi_inicial DECIMAL(6,2)` a `ajuste_retrabajo` (no existía en el schema original); actualizada en `schema_slip_db.sql`, en el dump y en la base de desarrollo.

**3.2 Binder** (`lotes_binder`) — ✅ **Implementado**
- Independiente (auxiliar).
- Tipo, lote de polvo `BMS-YY-XXXX` / `BUTVAR-YY-XXXX`, BCPM, LOD, viscosidades.
- Implementación: `BinderController` + `BinderModel` + `Views/binder/`; rutas `binder_index`, `new_binder_form`, `new_binder_save`.
- `lote_binder` se genera en servidor con correlativo `TIPO-YY-XXXX` (`correlativos.tipo_lote = BINDER-{TIPO}`, `body_id = 0`).
- LOD y viscosidades deben ser mayores que 0; el `lote_binder` es único (la tabla tiene índice UNIQUE).
- Alimenta el multi-select de lotes de binder del formulario de Ajuste (últimos 5 lotes por tipo).

### Fase 4 — Salidas (dependen de Fase 1–3)
**4.1 Entrega BU** (`entrega_bu`)
- Lotes `AJUSTADO` (slip/combinado/retrabajo), peso, bink tank, LOI.
- Depende de Ajuste, Combinados y Retrabajo.

**4.2 Solicitud de Build Up** (`solicitud_buildup`, `solicitud_buildup_detalle`)
- Alta de múltiples órdenes, turno calculado (regla T1–T4).
- Sin edición/borrado.
- Depende de Entrega BU (o al menos de los lotes disponibles).

### Fase 5 — Automatización y turnos
- [ ] Paso automático a `LISTO` cuando llega `fecha_listo` (comando `spark` + cron, o cálculo al consultar).
- [ ] Regla de turnos T1–T4 centralizada (hoy fijo `T2`).
- [ ] Definir y documentar la regla de turno para Solicitud BU.

### Fase 6 — Transversal de aplicación
- [ ] Login y 3 perfiles (Administrador, Operador, Solicitante) con permisos por ruta.
- [ ] Menú principal y submenús por perfil (las pestañas NETZSCH/SWECO ya existen y se reutilizan).
- [ ] Auditoría homogénea (usuario, badge, fecha) en todas las tablas.

### Fase 7 — Calidad y no funcionales (continuo)
- [ ] Pruebas PHPUnit de modelos y controladores (SQLite en memoria o MySQL de test).
- [ ] Seguridad: CSRF, autorización, escape de salida, ocultar errores en producción, quitar `debug_result`.
- [ ] Refactor de SQL a *query bindings* (hoy todo por concatenación de strings).
- [ ] Validación de rangos en servidor (generación 1–99, horas 0–23, minutos 0–59, RPM, decimales).
- [ ] Compatibilidad Chrome/Firefox/Edge y revisión de usabilidad de los modales.

---

## 5. Dependencias (resumen)

```
Filtrado (✅) ──┬──► Ajuste ──► Calidad Final
                │
                └──► Combinados ──► Retrabajo ──► Ajuste de Retrabajo
                                              │
Binder (indep.) ──────────────────────────────┤
                                              ▼
                                        Entrega BU ──► Solicitud BU
```

Regla práctica: **no empezar una fase hasta que la anterior de la que depende esté guardando y cambiando estados correctamente** (igual que se validó Filtrado).

---

## 6. Decisiones pendientes con el cliente

1. Cerámica/Glas Frit: ¿columnas `Lote 1..6` o tablas hijas?
2. ¿El Lote de Zephrym es obligatorio en Cargado?
3. Correlativo de 3 o 4 dígitos.
4. Regla exacta de turno (hora de corte).
5. ¿Se pueden repetir pruebas PSA sobre un mismo lote?
6. Estados definitivos y unificados.
7. ~~En Calidad Final, ¿"Liberar así = SI" deja el lote en `AJUSTADO` o en `LISTO`?~~ Resuelto: queda en `AJUSTADO` (ver Fase 2.1).
8. En Combinados, ¿se combinan slurrys o lotes de slip ya filtrados?
9. ¿LOI de Entrega BU es entero o decimal?
10. ¿Quién puede ver/editar qué según el perfil?
11. ¿Combinados debe exigir que el lote tenga Calidad Final liberada (`liberar_asi = 1`)? Hoy solo exige estado `AJUSTADO`; un lote con Liberar = NO queda en `EN_AJUSTE` y por tanto no se puede combinar hasta liberarlo.

---

## 7. Criterios de aceptación por fase

- **Fase 0:** seed cargado; catálogos con datos; decisión de esquema tomada.
- **Fase 1:** Ajuste y Combinados guardan, cambian estado y aparecen en su index; un lote no se puede ajustar dos veces.
- **Fase 2:** Calidad Final libera lotes; Retrabajo crea lotes con correlativo `BODY-R-YY-XXXX`.
- **Fase 3:** Ajuste de Retrabajo calcula `peso_final`; Binder genera `BMS/BUTVAR-YY-XXXX`.
- **Fase 4:** Entrega BU registra salidas; Solicitud BU sin edición/borrado.
- **Fase 5:** `LISTO` se activa automáticamente a los 14 días.
- **Fase 6:** login con 3 perfiles y menús por rol.
- **Fase 7:** suite PHPUnit verde, sin fugas de error en producción.

---

## 8. Anexo — comandos útiles

```bash
# Rutas del módulo
docker compose exec app php spark routes | grep slip_production

# Lint
docker compose exec app php -l modulos/slip_production/Controllers/X.php

# Pruebas
docker compose exec app php vendor/bin/phpunit --no-coverage

# Estado de la base
docker exec ci4_db mysql -uci4_user -pci4_password_segura -N -e \
  "SELECT estado, COUNT(*) FROM slip_production_control_db.lotes_slurry GROUP BY estado;"
```
