
<div style="display: flex; flex-direction: column; justify-content: space-between; height: 80vh; text-align: center; font-family: sans-serif;">

  <!-- PARTE SUPERIOR: Institución / Organización -->
  <div>
    <p style="font-size: 1.2em; text-transform: uppercase; letter-spacing: 2px; font-weight: bold;">
      it
    </p>
    <p style="font-size: 1em; color: gray;">IT Development</p>
  </div>

  <!-- PARTE CENTRAL: Título y Subtítulo -->
  <div style="margin: auto 0;">
    <h1 style="font-size: 3em; margin-bottom: 10px; border: none; font-weight: 800;">
      Documento de requerimientos de software
    </h1>
    <h2 style="font-size: 1.5em; color: gray; font-weight: 400; margin-top: 0;">
      SLIP Production Control App
    </h2>
  </div>

  <!-- PARTE INFERIOR: Autor, Fecha y Detalles -->
  <div style="font-size: 1.1em; line-height: 1.6;">
    <!--p><strong>Autor:</strong> Tu Nombre Completo</p -->
    <!--p><strong>Asignatura / Curso:</strong> Nombre del Curso</p -->
    <p><strong></strong> Septiembre 2026</p>
  </div>

</div>

<!-- SALTO DE PÁGINA (Efectivo al exportar a PDF) -->
<div style="page-break-after: always;"></div>


## Contenido

1. [Información del Proyecto](#Información%20del%20Proyecto.)
2. [Involucrados](#Involucrados)
3. [Descripción General - Propósito](#Descripción%20General%20-%20Propósito.)
4. [Alcance del Producto/Software](#Alcance%20del%20Producto/Software)
5. [Funcionalidades del Producto](#Funcionalidades%20del%20Producto)
6. [Detalle de campos de Formularios de entrada de datos](#Detalle%20de%20campos%20de%20Formularios%20de%20entrada%20de%20datos)
7. [Detalle de interfaces de Usuario de la Aplicación](#Detalle%20de%20interfaces%20de%20Usuario%20de%20la%20Aplicación)
8. [Interfaces de Formularios de Entrada de datos](#Interfaces%20de%20Formularios%20de%20Entrada%20de%20datos)

---

## Información del Proyecto.



---
### Involucrados



--- 

## Descripción General - Propósito.
Se solicita un sistema de control de producción y de proceso para el área de  SLIP, mediante el cual se pueda registrar y darle trazabilidad a la información relevante de cada parte del proceso de fabricación agilizando el control de  cada actividad relacionada ya que actualmente se lleva este registro a mano.

<div style="break-after: page;"></div>

### Alcance del Producto/Software

#### <u> Objetivo General </u>
- Desarrollar una aplicación web la cual permita llevar en control de la producción de SLIP mediante el ingreso de la información del proceso por medio de formularios en cada parte de proceso y controlando los estados y flujo de datos, así como también el desarrollo de un formulario de solicitud de tanques de SLIP al área de Build up, además de crear la persistencia de esa información en una estructura que garantice la integridad y consulta de los datos.

#### <u>Objetivos Especificos</u>

- Desarrollo de solución para el proceso de `'CARGADO DE SLURRY'` mediante en ingreso de información en un formulario personalizado (Formulario de Cargado de Slurry).

- Desarrollo de solución para el proceso de `'MOLIENDA DE SLURRY'` mediante en ingreso de información en un formulario personalizado (Formulario de Molienda de Slurry) la cual tendrá la opción de hacerlo desde el formulario de '**MOLINO NETZSCH**' o '**MOLINO SWECO**'

- Desarrollo de solución para el proceso de `'RESULTADO DE PSA'` mediante en ingreso de información en un formulario personalizado (Formulario de Ingreso de Resultados de PSA).

- Desarrollo de solución para el proceso de `'FILTRADO A OLLA'` mediante en ingreso de información en un formulario personalizado (Formulario de Calidad Final de Slip).

-  Desarrollo de solución para el proceso de `'AJUSTE'` mediante en ingreso de información en un formulario personalizado (Formulario de Ajuste).

- Desarrollo de solución para el proceso de `'CALIDAD FINAL'` mediante en ingreso de información en un formulario personalizado (Formulario de Calidad de Slip).

- Desarrollo de solución para el proceso de `'INGRESO DE LOTES CONBINADOS A BARRIL O BULK TANK'` mediante en ingreso de información en un formulario personalizado (Formulario de Recirculación).

- Desarrollo de solución para el proceso de `'ENTREGA DE SLIP A BU'` mediante en ingreso de información en un formulario personalizado (Formulario de Entrega de SLIP a BU).

- Desarrollo de solución para el proceso de `'SOLICITUD DE BUILD UP'` mediante en ingreso de información en un formulario personalizado (Formulario de solicitud de Entrega de Slip a Build Up).

- Desarrollo de solución para el proceso de `'RETRABAJO DE SLIP'` mediante en ingreso de información en un formulario personalizado (Formulario de Retrabajo de Slip).

- Desarrollo de solución para el proceso de `'AJUSTE DE RETRABAJO'` mediante en ingreso de información en un formulario personalizado (Formulario de Ajuste de Retrabajo de Slip).

-  Desarrollo de solución para el proceso de `'CREACION DE ZEPHRYN'` mediante en ingreso de información en un formulario personalizado (Formulario para la creación de ZEPHRYN).

-  Desarrollo de solución para el proceso de `'CREACION DE BINDER'` mediante en ingreso de información en un formulario personalizado (Formulario para la creación de BINDER).

- Desarrollo de interfaz de usuario intuitiva y amigable que permita a los operadores realizar y registrar las actividades de manera eficiente.


<div style="break-after: page;"></div>

# Funcionalidades del Producto
---
### Detalle de campos de Formularios de entrada de datos - Requerimientos Funcionales
#### <u>Formulario de 'CARGADO DE SLURRY'</u>

 - **Descripción :** Permite a los operadores mediante un formulario registrar la información que sirve para el procesamiento de este proceso, se realiza de la siguiente manera:

- Mediante la interfaz de formulario de ingreso de datos el usuario ingresa la siguiente información:
##### <u>Campos de Formulario de 'CARGADO DE SLURRY'</u>

| **Nombre del Campo** | Tipo de Dato | Comentario                                                                                                                                                                                                                                                                                                                 | Ejemplo                                       |
| -------------------- | ------------ | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------- |
| Nombre Usuario       | String       | Llenado Automáticamente, (Campo no se muestra en el formulario)                                                                                                                                                                                                                                                            | fernando.penate                               |
| Badge                | String       | Llenado Automáticamente, (Campo no se muestra en el formulario)                                                                                                                                                                                                                                                            | 61999                                         |
| BODY                 | String       | Lista Desplegable de tabla Catalogo,(304, 530, C6A) campo obligatorio                                                                                                                                                                                                                                                      | 304                                           |
| Lote Slurry          | String       | Patrón generado automáticamente, el correlativo depende del BODY. (BODY-AÑO-XXX)                                                                                                                                                                                                                                           | 304-26-0001<br>304-26-0002<br>530-26-0001<br> |
| Fecha                | Date         | Fecha actual al momento del ingreso del registro, sin posibilidad de cambio (Campo no se muestra en el formulario)                                                                                                                                                                                                         | 2026-08-07                                    |
| Generacion           | INT          | Numero entero 2 cifras, rango 01-99, campo obligatorio                                                                                                                                                                                                                                                                     | 01                                            |
| Lote de BCPM         | STRING       | Campo digitado, obligatorio                                                                                                                                                                                                                                                                                                | 142668545                                     |
| Lote de ZEPHRYM      |              | LISTA DESPLEGABLE CON LOS ULTIMOS TRES LOTES GENERADOS EN FORMULAIRO ZEPHRYM                                                                                                                                                                                                                                               | 20-0068                                       |
| Lote de Cerámica     | String       | Campo Digitado, añadir botón para poder agregar otro campo de entrada de Lote de Cerámica, por defecto solo aparece un campo de entrada, campo obligatorio. Rango máximo de lotes de entrada de 1-6, cada lote ingresado se guardara en columnas separadas en la base de datos. (Lote Cerámica 1, Lote Cerámica 2... etc.) | 1906296                                       |
| GLAS FRIT            | String       | Campo Digitado, añadir botón para poder agregar otro campo de entrada GLAS FRIT, por defecto solo aparece un campo de entrada, campo obligatorio, Rango máximo de lotes de entrada de 1-6, cada lote ingresado se guardara en columnas separadas en la base de datos.                                                      | GLAS FRIT 2                                   |
| Lote de Y2O3         | String       | Campo Digitado, No Obligatorio                                                                                                                                                                                                                                                                                             | SY-OR-P-5131                                  |
| Lote de BaCO3        | String       | Campo Digitado, No Obligatorio                                                                                                                                                                                                                                                                                             | 81016-10                                      |
| Lote de MgO          | String       | Campo Digitado, No Obligatorio                                                                                                                                                                                                                                                                                             | 009H1997                                      |
| Lote de MnCO3        | String       | Campo Digitado, No Obligatorio                                                                                                                                                                                                                                                                                             | 207K1372                                      |
| Estado               | String       | ACTIVO, EN MOLIENDA, PROCESADO (Por defecto se guarda en estado ACTIVO al procesar este formulario)                                                                                                                                                                                                                        | ACTIVO                                        |

<div style="break-after: page;"></div>

#### <u>Formulario de 'MOLIENDA DE SLURRY'</u>

 - **Descripción :** Permite a los operadores mediante un **MENU** seleccionar un formulario (**NETZSCH** o **SWECO**) para registrar la información que sirve para el procesamiento de este proceso, se realiza de la siguiente manera:

- Mediante la interfaz de formulario de ingreso seleccionado de datos el usuario ingresa la siguiente información:

Si elige **NETZSCH :**
##### <u>Campos de Formulario de 'NETZSCH'</u>

| **Nombre del Campo**             | Tipo de Dato | Comentario                                                                                                                                                     | Ejemplo             |
| -------------------------------- | ------------ | -------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------- |
| Nombre Usuario                   | String       | Llenado Automáticamente, (Campo no se muestra en el formulario)                                                                                                | fernando.penate     |
| Badge                            | String       | Llenado Automáticamente, (Campo no se muestra en el formulario)                                                                                                | 61999               |
| BODY                             | String       | Lista Desplegable (304, 530, C6A)de tabla Catalogo, campo obligatorio                                                                                          | 530                 |
| LOTE SLURRY                      | String       | Lista desplegable de lotes guardados del paso anterior, va a mostrar los lotes del tipo BODY seleccionado y en estado ACTIVO, Y solo podrá seleccionar 1 lote. | <br>530-26-0001<br> |
| Fecha de Inicio de Molido        | Date         | Fecha actual al momento del ingreso del registro, sin posibilidad de cambio (Campo no se muestra en el formulario)                                             | 2026-08-07          |
| PSA D50 Inicial                  | Decimal      | Campo Digitado, numero decimal, 4 decimales obligatorios                                                                                                       | 0.9773              |
| PSA D10 Inicial                  | Decimal      | Campo Digitado, numero decimal, 4 decimales obligatorios.                                                                                                      | 0.5089              |
| PSA D90 Inicial                  | Decimal      | Campo Digitado, numero decimal, 4 decimales obligatorios.                                                                                                      | 1.7825              |
| LOI Inicial                      | Decimal      | Campo Digitado, numero decimal, 2 decimales obligatorios.                                                                                                      | 66.86               |
| RPM de Bomba                     | INT          | Campo Digitado Numero entero (máximo 4 digitos)                                                                                                                | 174                 |
| RPM de Agitador                  | INT          | Campo Digitado Numero entero (máximo 4 digitos)                                                                                                                | 630                 |
| Temperatura                      | Decimal      | Campo Digitado 2 decimales                                                                                                                                     | 26.25               |
| Presion                          | Decimal      | Campo Digitado 2 decimales                                                                                                                                     | 0.90                |
| Potencia                         | Decimal      | Campo Digitado 2 decimales                                                                                                                                     | 4.20                |
| Tiempo de llenado de Jarra de 1L | Decimal      | Campo Digitado 2 decimales                                                                                                                                     | 5.41                |
| Flujo                            | Decimal      | Campo Calculado = 1/Tiempo de llenado de Jarra                                                                                                                 | 0.17513135          |
| Tipo de Molino                   | String       | Campo se guarda automáticamente dependiendo de la elección del formulario.(NETZSCH/SWECO)                                                                      | NETZSCH             |
| Estado                           | String       | Cambia de ACTIVO a MOLIENDA cuando se procesa el formulario                                                                                                    | MOLIENDA            |

---

<div style="break-after: page;"></div>

Si elige **SWECO :**
##### <u>Campos de Formulario de 'SWECO'</u>

| **Nombre del Campo**      | Tipo de Dato | Comentario                                                                                                         | Ejemplo             |
| ------------------------- | ------------ | ------------------------------------------------------------------------------------------------------------------ | ------------------- |
| Nombre Usuario            | String       | Llenado Automáticamente, (Campo no se muestra en el formulario)                                                    | fernando.penate     |
| Badge                     | String       | Llenado Automáticamente, (Campo no se muestra en el formulario)                                                    | 61999               |
| BODY                      | String       | Lista Desplegable (304, 530, C6A)de tabla Catalogo, campo obligatorio                                              | 530                 |
| LOTE SLURRY               | String       | Lista desplegable de lotes guardados del paso anterior 'Cargado de Slurry' que estén en estado ACTIVO              | <br>530-26-0001<br> |
| Fecha de Inicio de Molido | Date         | Fecha actual al momento del ingreso del registro, sin posibilidad de cambio (Campo no se muestra en el formulario) | 2026-08-07          |
| PSA D50 Inicial           | Decimal      | Campo Digitado, numero decimal, 4 decimales obligatorio                                                            | 0.9773              |
| PSA D10 Inicial           | Decimal      | Campo Digitado, numero decimal, 4 decimales obligatorio                                                            | 0.5089              |
| PSA D90 Inicial           | Decimal      | Campo Digitado, numero decimal, 4 decimales obligatorio                                                            | 1.7825              |
| LOI Inicial               | Decimal      | Campo Digitado, numero decimal, 2 decimales obligatorios.                                                          | 66.86               |
| Tipo de Molino            | String       | Campo se guarda automáticamente dependiendo de la elección del formulario.(NETZSCH/SWECO)                          | SWECO               |
| Estado                    | String       | Cambia de ACTIVO a MOLIENDA cuando se procesa el formulario                                                        | MOLIENDA            |

---
#### <u>Formulario de 'RESULTADOS DE PSA'</u>

 **Descripción :** Permite a los operadores mediante un formulario personalizado registrar la información que sirve para el procesamiento de este proceso, se realiza de la siguiente manera:

- Mediante la interfaz de formulario de ingreso de datos el usuario ingresa la siguiente información:

| **Nombre del Campo** | Tipo de Dato | Comentario                                                                                                                              | Ejemplo             |
| -------------------- | ------------ | --------------------------------------------------------------------------------------------------------------------------------------- | ------------------- |
| Nombre Usuario       | String       | Llenado Automáticamente, (Campo no se muestra en el formulario)                                                                         | fernando.penate     |
| Badge                | String       | Llenado Automáticamente, (Campo no se muestra en el formulario)                                                                         | 61999               |
| Fecha de Pruebas     | Date         | Fecha actual al momento del ingreso del registro, sin posibilidad de cambio (Campo no se muestra en el formulario)                      | 2026-08-07          |
| LOTE SLURRY          | String       | Lista desplegable de lotes guardados del paso anterior 'Molienda de SLURRY' que estén en estado 'MOLIENDA', solo se podrá elegir 1 lote | <br>530-26-0001<br> |
| HORAS                | INT          | Campo Digitado, numero entero 2 dígitos                                                                                                 | 04                  |
| MINUTOS              | INT          | Campo Digitado, numero entero 2 dígitos                                                                                                 | 30                  |
| Tiempo de Molido     | Decimal      | Campo Calculado en base a HORAS + MINUTOS                                                                                               | 4.5                 |
| PSA D50 Final        | Decimal      | Campo Digitado, numero decimal, 4 decimales obligatorio                                                                                 | 0.9773              |
| PSA D10 Final        | Decimal      | Campo Digitado, numero decimal, 4 decimales obligatorio                                                                                 | 0.5089              |
| PSA D90 Final        | Decimal      | Campo Digitado, numero decimal, 4 decimales obligatorio                                                                                 | 1.7825              |
| SPAM                 | Decimal      | Campo Calculado en base a  D90 Final - D10 Final                                                                                        | 1.2736              |
| Estado               | String       | Cambia automáticamente a estado 'PROCESADO' cuando se procesa el formulario                                                             | PROCESADO           |



#### <u>Formulario de 'FILTRADO A OLLA'</u>

 **Descripción :** Permite a los operadores mediante un formulario personalizado registrar la información que sirve para el procesamiento de este proceso, se realiza de la siguiente manera:

- Mediante la interfaz de formulario de ingreso de datos el usuario ingresa la siguiente información:

| **Nombre del Campo**   | Tipo de Dato | Comentario                                                                                                                                                                                                                                                                                | Ejemplo                                                                 |
| ---------------------- | ------------ | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------- |
| Nombre Usuario         | String       | Llenado Automáticamente, (Campo no se muestra en el formulario)                                                                                                                                                                                                                           | fernando.penate                                                         |
| Badge                  | String       | Llenado Automáticamente, (Campo no se muestra en el formulario)                                                                                                                                                                                                                           | 61999                                                                   |
| Fecha de Pruebas       | Date         | Fecha actual al momento del ingreso del registro, sin posibilidad de cambio (Campo no se muestra en el formulario)                                                                                                                                                                        | 2026-08-07                                                              |
| BODY                   | String       | Lista Desplegable (304, 530, C6A)de tabla Catalogo, campo obligatorio                                                                                                                                                                                                                     | 530                                                                     |
| LOTE SLURRY            | String       | Lista desplegable de lotes guardados del paso anterior, va a mostrar los lotes del tipo BODY seleccionado y en estado PROCESADO, se podrá seleccionar 1 o varios lotes de la lista desplegable.                                                                                           | 530-26-0001<br>530-26-002<br>530-26-003<br>                             |
| LOTE DE SLIP (ID)      | String       | ID de este formulario, combinación de 1 a 5 SLURRYS, Si solo es un lote de SLURRY utilizar ese mismo nombre e LOTE SLURRY en LOTE SLIP, si hay combinación de varios lotes de SLURRY, Generar un CORRELATIVO Iniciando en el BODY-C-AÑO-0001 para cada tipo de BODY. 'C' denota Combinado | SLURRYS(530-26-001,530-26-002, 530-26-003) <br>LOTE SLIP (530-C-26-001) |
| Peso Filtrado          | Decimal      | Ingresado por el usuario, si eligio varios lotes se le pregunta por el peso de cada uno y el PESO TOTAL es la suma de todos                                                                                                                                                               | 10.14                                                                   |
| Estado de Slurry       | String       | Cambia automáticamente a estado 'FILTRADO' cuando se procesa el formulario                                                                                                                                                                                                                | FILTRADO                                                                |
| Estado de lote de SLIP | String       | (ACTIVO - AJUSTADO - EN RECIRCULACION - LISTO)<br>(POR DEFECTO EN ACTIVO)                                                                                                                                                                                                                 | ACTIVO                                                                  |

---
#### <u>Formulario de 'AJUSTE'</u>

 **Descripción :** Permite a los operadores mediante un formulario personalizado registrar la información que sirve para el procesamiento de este proceso, se realiza de la siguiente manera:

- Mediante la interfaz de formulario de ingreso de datos el usuario ingresa la siguiente información:

| **Nombre del Campo**         | Tipo de Dato | Comentario                                                                                                                         | Ejemplo               |
| ---------------------------- | ------------ | ---------------------------------------------------------------------------------------------------------------------------------- | --------------------- |
| Nombre Usuario               | String       | Llenado Automáticamente, (Campo no se muestra en el formulario)                                                                    | fernando.penate       |
| Badge                        | String       | Llenado Automáticamente, (Campo no se muestra en el formulario)                                                                    | 61999                 |
| Fecha de ajuste              | Date         | Fecha actual al momento del ingreso del registro, sin posibilidad de cambio (Campo no se muestra en el formulario)                 | 2026-08-07            |
| BODY                         | String       | Lista Desplegable (304, 530, C6A)de tabla Catalogo, campo obligatorio                                                              | 530                   |
| LOTE SLIP                    | String       | Lista desplegable de lotes guardados del paso anterior 'FILTRADO A OLLA' que estén en estado 'ACTIVO', solo se podrá elegir 1 lote | <br>530-C-26-0001<br> |
| LOI Para Ajuste              | Decimal      | Ingresado por usuario, dos decimales                                                                                               | 10.14                 |
| Peso del SLURRY              | Decimal      | Ingresado por usuario, dos decimales                                                                                               | 8.18                  |
| Tipo d BINDER a agregar      | String       | BUTVAR, BMS (Tabla Catalogo)                                                                                                       | BMS                   |
| Lote de BINDER               | String       | LISTA DESPLEGABLE CON LOS ULTIMOS 5 LOTES GENERADOS EN FORMULAIRO DE BINDER- Se podrá seleccionar mas de 1 Lote                    | 26-0051               |
| LOD del BINDER               | Decimal      | Ingresado por usuario, dos decimales                                                                                               | 12.01                 |
| Cantidad de BINDER a agregar | Decimal      | Ingresado por usuario, dos decimales                                                                                               | 11.21                 |
| Cantidad de BCPM a agregar   | Decimal      | Ingresado por usuario, dos decimales                                                                                               | 8.21                  |
| Estado del lote de SLIP      | String       | Cambia automáticamente a estado 'AJUSTADO' cuando se procesa el formulario                                                         | AJUSTADO              |

--- 
#### <u>Formulario de 'CALIDAD FINAL'</u>

 **Descripción :** Permite a los operadores mediante un formulario personalizado registrar la información que sirve para el procesamiento de este proceso, se realiza de la siguiente manera:

- Mediante la interfaz de formulario de ingreso de datos el usuario ingresa la siguiente información:

| **Nombre del Campo**          | Tipo de Dato | Comentario                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     | Ejemplo         |
| ----------------------------- | ------------ | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------- |
| Nombre Usuario                | String       | Llenado Automáticamente, (Campo no se muestra en el formulario)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | fernando.penate |
| Badge                         | String       | Llenado Automáticamente, (Campo no se muestra en el formulario)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | 61999           |
| Fecha de finalización de SLIP | Date         | Fecha actual al momento del ingreso del registro, sin posibilidad de cambio (Campo no se muestra en el formulario)                                                                                                                                                                                                                                                                                                                                                                                                                                             | 2026-08-07      |
| BODY                          | String       | Lista Desplegable (304, 530, C6A)de tabla Catalogo, campo obligatorio                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | 530             |
| TIPO DE PRUEBA CALIDAD FINAL  | String       | Lista Desplegable (SLIP VIRGEN, SLIP COMBINADO, RETRABAJO)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     | SLIP VIRGEN     |
| Lote SLIP                     | String       | SI SELECCIONO SLIP VIRGEN, LISTA DESPLEGABLE DE LOS LOTES DE SLIP QUE TENGAN ESTADO EN AJUSTE CON OPCION DE ESCOGER SOLO UNO).<br>SI SELECCIONO COMBINADO APARECERAN LOS LOTES DE COMBINADO CON ESTADO DE LISTO CON OPCION DE ESCOGER SOLO UNO).<br>SI SELECCIONO RETRABAJO APARECERAN LOS LOTES DE RETRABAJO CON ESTADO DE EN AJUSTE, SOLO PARA EL RETRABAJO QUE PUEDAN ESCOGER MAS DE UNO Y LOS VALORES DE LOD LOI NVO, VISCOSIDADES, PESO TOTAL (DIVIDIDO ENTRE TANTOS LOTES HAYAN SELECCIONADO) Y ESTADO DEL SLIP SE DUPLICAN PARA CADA LOTE SELECCIONADO) | 530-C-26-0001   |
| LOD                           | Decimal      | Digitado por usuario 2 decimales                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | 10.52           |
| LOI                           | Decimal      | Digitado por usuario 2 decimales                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | 10.52           |
| NVO                           | Decimal      | Digitado por usuario 2 decimales                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | 10.52           |
| Visc @44/seg                  | Decimal      | Digitado por usuario 2 decimales                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | 10.52           |
| Visc @800/seg                 | Decimal      | Digitado por usuario 2 decimales                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | 10.52           |
| Peso total                    | Decimal      | Digitado por usuario 2 decimales. (En caso de ser retrabajo será un campo calculado del peso total entre el numero de lotes que agregue)                                                                                                                                                                                                                                                                                                                                                                                                                       | 10.52           |
| Liberar asi?                  | Bolean       | SI LA RESPUESTA ES SI, CONVERTIR TODOS LOS CAMPOS DEL FORMULARIO DE INGRESO A OBLIGOTORIOS                                                                                                                                                                                                                                                                                                                                                                                                                                                                     | SI/NO           |
| Estado del lote de SLIP       | String       | DEJAR EN EL MISMO ESTADO 'EN AJUSTE' SI LA RESPUESTA ES NO<br>CAMBIAR A 'AJUSTADO' SI LA RESPUESTA ANTERIOR ES SI<br>                                                                                                                                                                                                                                                                                                                                                                                                                                          | AJUSTE/AJUSTADO |

---

#### <u>Formulario de 'INGRESO DE LOTES COMBINADOS A BARRIL O BULK TANK'</u>

 **Descripción :** Permite a los operadores mediante un formulario personalizado registrar la información que sirve para el procesamiento de este proceso, se realiza de la siguiente manera:

- Mediante la interfaz de formulario de ingreso de datos el usuario ingresa la siguiente información

| **Nombre del Campo**                    | Tipo de Dato | Comentario                                                                                                                                                                                                 | Ejemplo                                                            |
| --------------------------------------- | ------------ | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------ |
| Nombre Usuario                          | String       | Llenado Automáticamente, (Campo no se muestra en el formulario)                                                                                                                                            | fernando.penate                                                    |
| Badge                                   | String       | Llenado Automáticamente, (Campo no se muestra en el formulario)                                                                                                                                            | 61999                                                              |
| BODY                                    | String       | Lista Desplegable (304, 530, C6A)de tabla Catalogo, campo obligatorio                                                                                                                                      | 530                                                                |
| Lote SLIP que va a combinar             | String       | Lista desplegable de lotes dependiendo de la selección en el campo BODY que muestre solo los que tienen estado AJUSTADO, con opción de añadir mas de 1 lote, al ingresarlo a este formulario.              | Se mezclarían 304 y 530.<br> NO se mezclaría C6A                   |
| Lote de COMBINADO                       | String       | (ID DE ESTE FORMULARIO, COMBINACION DE 2 HASTA 5 SLURRYS)<br>(STRING, CORRELATIVO GENERADO EN AUTOMATICO DE ESTA MANERA BODY-B-AÑO-0001) R DE RECIRCULAICON                                                | 304-B-26-0001 <br>304-B-26-0002<br>C6A-B-26-0001 <br>530-B-26-0001 |
| Se Ingresará a BULK TANK o a BARILL?    | String       | CAMPO CALCULADO DE MANERA AUTOMATICA QUE DEPENDE DEL BODY,<br>SOLO SI ES 304 POR DEFECTO BULK TANK, DE LO CONTRARIO POR DEFECTO BARRIL.<br>AUNQUE ESTE SELECCIONADA UNA OPCION EL OPERARIO PUEDE CAMBIARLO | BULK TANK/ BARRIL                                                  |
| Estado de lote de SLIP                  | String       | SI LA RESPUESTA ANTERIOR FUE BULK TANK, CAMBIAR EN AUTOMATICO A LLENANDO<br><br>DE RESPONDER BARRIL CAMBIAR EL ESTADO A LISTO                                                                              | (Llenando - En recirculacion - Listo)                              |
| ALMACENAMIENTO                          | String       | SI LA RESPUESTA FUE BULK TANK SE DEBERA ELEGIR DE TABLA CATALOGO ( BT1, BT2….. BT9)<br><br>SI LA RESPUESTA FUE BARRIL , QUEDARA COMO "Barril"                                                              | BT1                                                                |
| DESEA CERRAR EL BULK TANK?              | String       | SI LA RESPUESTA ES SI, CAMBIAR ESTADO A 'RECIRCULACION'.<br>SI LA RESPUESTA ES NO DEJAR ESTADO EN 'LLENANDO' <br>POR DEFECTO EN NO                                                                         | SI/NO                                                              |
| Fecha de CIERRE                         | Date         | FECHA DE CIERRE, FECHA EN LA CUAL SE CIERRA EL BULK TANK                                                                                                                                                   | 2026-08-07                                                         |
| Fecha de LISTO                          | Date         | CAMPO CALCULADO SUMANDO 14 DIAS A LA FECHA DE CIERRE                                                                                                                                                       | 2026-08-21                                                         |
| ESTADO DEL SLIP DESPUES DE RECIRCULACON | String       | SOLO SI LA RESPUESTA DEL CAMPO CB FUE BULK TANK <br><br>CUANDO SE LLEGUE A LA FECHA DE LISTO CAMBIAR EN AUTOMATICO EL ESTADO DEL LOTE DE COMBINADO A 'LISTO'                                               | LISTO                                                              |

#### <u>Formulario de 'RETRABAJO DE SLIP'</u>

 - **Descripción :** Permite a los operadores mediante un formulario registrar la información que sirve para el procesamiento de este proceso, se realiza de la siguiente manera:

- Mediante la interfaz de formulario de ingreso de datos el usuario ingresa la siguiente información:
##### <u>Campos de Formulario de 'RETRABAJO DE SLIP'</u>

| **Nombre del Campo**          | Tipo de Dato | Comentario                                                                                                         | Ejemplo                                             |
| ----------------------------- | ------------ | ------------------------------------------------------------------------------------------------------------------ | --------------------------------------------------- |
| Nombre Usuario                | String       | Llenado Automáticamente, (Campo no se muestra en el formulario)                                                    | fernando.penate                                     |
| Badge                         | String       | Llenado Automáticamente, (Campo no se muestra en el formulario)                                                    | 61999                                               |
| Fecha                         | Date         | Fecha actual al momento del ingreso del registro, sin posibilidad de cambio (Campo no se muestra en el formulario) | 2026-08-07                                          |
| BODY                          | String       | Lista Desplegable de tabla Catalogo,(304, 530, C6A) campo obligatorio                                              | 304                                                 |
| Lote                          | String       | Patrón generado automáticamente, el correlativo depende del BODY. (BODY-R-AÑO-XXXX)                                | 304-R-26-0001<br>304-R-26-0002<br>530-R-26-0001<br> |
| Numero de Olla                | INT          | Campo Digitado, con Opción de agregar mas de una Ollas                                                             | 99                                                  |
| Peso de Material en cada Olla | Decimal      | Peso ingresado como número decimal, (dos decimales máximo), correspondiente al numero de la olla que agregue       | 15.15                                               |
| Peso TOTAL para Retrabajo     | Decimal      | Campo calculado, el cual sera la sumatoria del peso de las ollas                                                   | 30.15                                               |
| ESTADO                        | String       | (ACTIVO, EN AJUSTE, AJUSTADO)<br>por defecto en ACTIVO                                                             | ACTIVO                                              |
<div style="break-after: page;"></div>

#### <u>Formulario de 'AJUSTE DE RETRABAJO'</u>

 - **Descripción :** Permite a los operadores mediante un formulario registrar la información que sirve para el procesamiento de este proceso, se realiza de la siguiente manera:

- Mediante la interfaz de formulario de ingreso de datos el usuario ingresa la siguiente información:
##### <u>Campos de Formulario de 'AJUSTE DE RETRABAJO'</u>

| **Nombre del Campo**      | Tipo de Dato | Comentario                                                                                                                                                                 | Ejemplo         |
| ------------------------- | ------------ | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------- |
| Nombre Usuario            | String       | Llenado Automáticamente, (Campo no se muestra en el formulario)                                                                                                            | fernando.penate |
| Badge                     | String       | Llenado Automáticamente, (Campo no se muestra en el formulario)                                                                                                            | 61999           |
| Fecha                     | Date         | Fecha actual al momento del ingreso del registro, sin posibilidad de cambio (Campo no se muestra en el formulario)                                                         | 2026-08-07      |
| BODY                      | String       | Lista Desplegable de tabla Catalogo,(304, 530, C6A) campo obligatorio                                                                                                      | 304             |
| LOTE                      | String       | Lista desplegable de los lotes generados en el formulario de 'RETRABAJO DE SLIP' que dependen de BODY y estén en estado de 'ACTIVO', con opción de seleccionar mas de uno. | 530-R-26-0001   |
| LOI Inicial               | Decimal      | Campo digitado                                                                                                                                                             | 12.18           |
| Lote de BCPM              | String       | Campo digitado                                                                                                                                                             | 45897-64452     |
| Cantidad de BCPM agregada | Decimal      | Peso ingresado como numeo decimal, (dos decimales maximo)                                                                                                                  | 18.23           |
| Peso Final                | Decimal      | Campo calculado, el cual será la sumatoria del peso de cada lote mas la cantidad de BCPM dividido entre el numero de lotes elegidos                                        | 12.59           |
| ESTADO                    | String       | (ACTIVO, EN AJUSTE, AJUSTADO)<br>por defecto en EN AJUSTE                                                                                                                  | EN AJUSTE       |


---
#### <u>Formulario de 'Creación de ZEPHRYM'</u>

 **Descripción :** Permite a los operadores mediante un formulario personalizado registrar la información que sirve para el procesamiento de este proceso, se realiza de la siguiente manera:

- Mediante la interfaz de formulario de ingreso de datos el usuario ingresa la siguiente información

| **Nombre del Campo** | Tipo de Dato | Comentario                                                                                                         | Ejemplo         |
| -------------------- | ------------ | ------------------------------------------------------------------------------------------------------------------ | --------------- |
| Nombre Usuario       | String       | Llenado Automáticamente, (Campo no se muestra en el formulario)                                                    | fernando.penate |
| Badge                | String       | Llenado Automáticamente, (Campo no se muestra en el formulario)                                                    | 61999           |
| LOTE DE HYPERMER     | String       | (PÁTRON GENERADO)<br> (AÑO-XXXX   ej: 26-0001)                                                                     | 26-0001         |
| Fecha                | Date         | Fecha actual al momento del ingreso del registro, sin posibilidad de cambio (Campo no se muestra en el formulario) | 2026-08-07      |
| Lote de BCPM         | String       | Campo digitado, obligatorio                                                                                        | 5966445         |
| Lote de HYPERMER     | String       | Campo digitado, obligatorio                                                                                        | 1002244         |
| LOD                  | Decimal      | Campo digitado, obligatorio                                                                                        | 10.51           |
| Visc @44/seg         | Decimal      | Campo digitado, obligatorio                                                                                        | 8.45            |
| Visc @800/seg        | Decimal      | Campo digitado, obligatorio                                                                                        | 8.45            |

---


#### <u>Formulario de 'Creación de BINDER'</u>

 **Descripción :** Permite a los operadores mediante un formulario personalizado registrar la información que sirve para el procesamiento de este proceso, se realiza de la siguiente manera:

- Mediante la interfaz de formulario de ingreso de datos el usuario ingresa la siguiente información

| **Nombre del Campo**    | Tipo de Dato | Comentario                                                                                                         | Ejemplo                      |
| ----------------------- | ------------ | ------------------------------------------------------------------------------------------------------------------ | ---------------------------- |
| Nombre Usuario          | String       | Llenado Automáticamente, (Campo no se muestra en el formulario)                                                    | fernando.penate              |
| Badge                   | String       | Llenado Automáticamente, (Campo no se muestra en el formulario)                                                    | 61999                        |
| Fecha                   | Date         | Fecha actual al momento del ingreso del registro, sin posibilidad de cambio (Campo no se muestra en el formulario) | 2026-08-07                   |
| Tipo de BINDER          | String       | Lista desplegable de tabla catalogo 'Tipo de Binder' (BUTVAR, BMS, TABLA CATALOGO)                                 | BUTVAR/BMS                   |
| Lote de Polvo de BINDER | String       | Campo digitado, obligatorio                                                                                        | BMS-26-0001 / BUTVAR-26-0001 |
| Lote de BCPM            | String       | Campo digitado, obligatorio                                                                                        | 5966445                      |
| LOD                     | Decimal      | Campo digitado, obligatorio                                                                                        | 10.51                        |
| Visc @10/seg            | Decimal      | Campo digitado, obligatorio                                                                                        | 8.45                         |
| Visc @100/seg           | Decimal      | Campo digitado, obligatorio                                                                                        | 8.45                         |


#### <u>Formulario de 'ENTREGA DE SLIP A BU'</u>

 **Descripción :** Permite a los operadores mediante un formulario personalizado registrar la información que sirve para el procesamiento de este proceso, se realiza de la siguiente manera:

- Mediante la interfaz de formulario de ingreso de datos el usuario ingresa la siguiente información

| **Nombre del Campo** | Tipo de Dato | Comentario                                                                                                                                                                                                                                     | Ejemplo         |
| -------------------- | ------------ | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------- |
| Nombre Usuario       | String       | Llenado Automáticamente, (Campo no se muestra en el formulario)                                                                                                                                                                                | fernando.penate |
| Fecha                | Date         | Fecha actual al momento del ingreso del registro, sin posibilidad de cambio (Campo no se muestra en el formulario)                                                                                                                             | 2026-08-07      |
| Badge                | String       | Llenado Automáticamente, (Campo no se muestra en el formulario)                                                                                                                                                                                | 61999           |
| BODY                 | String       | Lista Desplegable (304, 530, C6A)de tabla Catalogo, campo obligatorio                                                                                                                                                                          | 530             |
| LOTE                 | String       | Selección, se mostraran lotes dependiendo del BODY que elija.<br>Deberán aparecerle lotes de SLIP con estado AJUSTADO.<br>Deberán aparecerle lotes de Combinado con estado AJUSTADO.<br>Deberán aparecer lotes de Retrabajo con esto AJUSTADO. | 530-C-26-0001   |
| Peso Total           | Decimal      | (Numero decimal, 2 decimales maximo)                                                                                                                                                                                                           | 25.30           |
| Numero de Bink Tank  | INT          | (Numero entero, 2 maximo)                                                                                                                                                                                                                      | 15              |
| LOI                  | INT          | (Numero entero, 2 maximo)                                                                                                                                                                                                                      | 75              |

<div style="break-after: page;"></div>

#### <u>Formulario de 'SOLICITUD DE BUILD UP'</u>

 **Descripción :** Permite a los operadores mediante un formulario personalizado registrar la información de solicitud de Bink Tanks a Build Up, se realiza de la siguiente manera:

- Mediante la interfaz de formulario de ingreso de datos el usuario ingresa la siguiente información
- Para este formulario solo se permite Añadir Datos, no modificar o borrar.



| **Nombre del Campo**               | Tipo de Dato | Comentario                                                                                                         | Ejemplo                            |
| ---------------------------------- | ------------ | ------------------------------------------------------------------------------------------------------------------ | ---------------------------------- |
| Nombre Usuario                     | String       | Llenado Automáticamente, (Campo no se muestra en el formulario)                                                    | fernando.penate                    |
| Fecha                              | Date         | Fecha actual al momento del ingreso del registro, sin posibilidad de cambio (Campo no se muestra en el formulario) | 2026-08-07                         |
| Badge                              | String       | Llenado Automáticamente, (Campo no se muestra en el formulario)                                                    | 61999                              |
| TURNO                              | String       | TURNO CAMPO CALCULADO (T1, T2, T3, T4)                                                                             | T1                                 |
| BODY                               | String       | Lista Desplegable (304, 530, C6A)de tabla Catalogo, campo obligatorio                                              | 530                                |
| GENERACION                         | INT          | Ingreso manual, numero entero (1-99)                                                                               | 99                                 |
| CANTIDAD DE BINK TANKS SOLICITADOS | INT          | Ingreso manual. AÑADIR OTRA ORDEN (BOTON +) Orden1, Orden2 etc                                                     | Orden1: BODY,BINK TANKS,GENERACION |

---
<div style="break-after: page;"></div>

### Detalle de interfaces de Usuario de la Aplicación

El sistema tendrá 3 perfiles de usuario con el acceso a diferentes interfaces para su correcto funcionamiento los cuales son:
- Perfil Administrador, Perfil Operador y Perfil Solicitante
## Interfaces - Menús de cada Modulo/Perfil
- Login del sistema
![[login.png]]
- Menú Principal del Navegación del Perfil Operador, en la parte derecha se encuentran los sub-menús de cada proceso.
![[mainmenu.png]]

---


- Dentro de la interfaz de menú de 'Molienda de SLURRY' hay dos TABs para seleccionar el tipo de molido entre NETZCSH y SWECO según corresponda el proceso.

![[menutipomolino.png]]
<div style="break-after: page;"></div>

#### Interfaces de Formularios de Entrada de datos - Perfil Operador

- Formulario de 'Carga de SLURRY'
![[carga_de_slurry.png]]


- Formulario de Molienda de SLURRY - NETZSCH
![[moliendaslurrynetzsch.png]]

- Formulario de Molienda de SLURRY - SWECO
![[moliendaslurrysweco.png]]

- Formulario de Resultados de PSA
![[resultadospsa.png]]

- Formulario de Filtrado a Olla
![[filtradoolla.png]]

- Formulario de AJUSTE
![[ajuste.png]]

<div style="break-after: page;"></div>


- Formulario de Lotes combinados a Barril o Bulk Tank.

![[frmcombinadosbarrilbulktank.png]]


- Formulario de CALIDAD FINAL
![[frmcalidadfinal.png]]


- Formulario de Retrabajo de SLIP
![[frmretrabajoslip.png]]


- Formulario de Ajuste de Retrabajo
![[frmajusteretrabajoslip.png]]

- Formulario de Creación de ZEPHRYM
![[creacionzephrym.png]]

- Formulario de Creación de BINDER
![[creacionbinder.png]]

---

- Formulario de Entrega de SLIP
![[formularioentregaslip.png]]


- Formulario de Solicitud de Build Up 
![[frmsolicitudbu.png]]

<div style="page-break-after: always;"></div>

### Casos de Uso

| Caso de uso                                                                          | Accion                                                                                                                                                                                                                                                                                                 | Resultado                                                                                                                                                                                                                                                                         |
| ------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Inicio de Sesion                                                                     | Usuario ingresa USUARIO y CONTRASEÑA en la interfaz de LOGIN, y da clic en botón 'INGRESAR'                                                                                                                                                                                                            | Si las credenciales son correctas, le da acceso al sistema.<br>Si la las credenciales no son correctas dará error.                                                                                                                                                                |
| Ingreso de datos al formulario de 'Carga de SLURRY'                                  | En la interfaz del formulario de ingreso, Usuario selecciona BODY, ingresa Generación, Lote de BCMP, selecciona Lote de ZEPHRYM, Ingresa Lote de Cerámica, GLAS FRIT, Lote de Y2O3, Lote de BaCO3,  lote de MgO y lote de MnCO3 y dar clic en botón de 'GUARDAR'                                       | Los datos ingresados al formulario se guardan en la base de datos, se guarda el estado del registro ingresado como ACTIVO                                                                                                                                                         |
| Ingreso de datos al formulario de 'MOLIENDA SLURRY' opción NETZSCH                   | En la interfaz del formulario de ingreso, Usuario selecciona BODY, LOTE SLURRY, ingresa los campos de PSA D50 Inicial, PSA D10 Inicial, PSA D90 Inicial, LOI Inicial, RPM de Bomba, RPM de Agitador, Temperatura, Presión, Potencia, Tiempo de llenado de jarra de 1L y dar clic en botón de 'GUARDAR' | Los datos ingresados al formulario se guardan en la base de datos, se guarda el estado del registro ingresado como MOLIENDA                                                                                                                                                       |
| Ingreso de datos al formulario de 'MOLIENDA SLURRY' opción SWECO                     | En la interfaz del formulario de ingreso Usuario selecciona BODY, LOTE SLURRY, ingresa los campos de PSA D50 Inicial, PSA D10 Inicial, PSA D90 Inicial,  y dar clic en botón de 'GUARDAR'                                                                                                              | Los datos ingresados al formulario se guardan en la base de datos, se guarda el estado del registro ingresado como MOLIENDA                                                                                                                                                       |
| Ingreso de datos al formulario de 'RESULTADOS DE PSA'                                | En la interfaz del formulario de ingreso, Usuario selecciona LOTE SLURRY, ingresa los campos de Horas, Minutos, PSA D50 Final, PSA D10 Final, PSA D90 Final, y dar clic en botón de 'GUARDAR'                                                                                                          | Los datos ingresados al formulario se guardan en la base de datos, se guarda el estado del registro ingresado como PROCESADO                                                                                                                                                      |
| Ingreso de datos al formulario de 'FILTRADO A OLLA'                                  | En la interfaz del formulario de ingreso, Usuario selecciona BODY, LOTE SLURRY, Ingresa los campos de Peso Filtrado y dar clic en botón de 'GUARDAR'                                                                                                                                                   | Los datos ingresados al formulario se guardan en la base de datos, se guarda el estado del registro ingresado de SLURRY como FILTRADO y de Lote de SLIP como ACTIVO                                                                                                               |
| Ingreso de datos al formulario de 'AJUSTE'                                           | En la interfaz del formulario de ingreso, Usuario selecciona BODY, LOTE SLIP, ingresa los campos de LOI para Ajuste, Peso del SLURRY, LOD del BINDER, Tipo de BINDER, Lote de BINDER, Cantidad de BINDER, Cantidad de BCPM y dar clic en botón de 'GUARDAR'                                            | Los datos ingresados al formulario se guardan en la base de datos, se guarda el estado del registro ingresado como AJUSTADO                                                                                                                                                       |
| Ingreso de datos al formulario de 'INGRESO DE LOTES COMBINADOS a BARRIL O BULK TANK' | En la interfaz del formulario de ingreso, Usuario selecciona BODY, Lote de SLIP a Combinar, Seleccionar si se va a ingresar a Barril o Bulk Tank, Seleccionar el Almacenamiento, y seleccionar si se desea cerrar el Bulk Tank, y dar clic en botón de GUARDAR.                                        | SI LA RESPUESTA FUE SI, CAMBIAR ESTADO A RECIRCULANDO.<br>SI LA RESPUESTA FUE NO DEJAR ESTADO EN LLENANDO.<br>POR DEFECTO EN NO, Los datos ingresados se guardaran en la Base de Datos.                                                                                           |
| Ingreso de datos al formulario de 'CALIDAD FINAL'                                    | En la interfaz del formulario de ingreso, Usuario selecciona BODY, Tipo de Prueba de Calidad, Selecciona el Lote de Slip, ingresa los campos de LOD, LOI, NVO, Visc @44/seg, Visc @800/seg, Peso Total, y Seleccionar opción de Liberar así SI/NO y dar clic en botón 'GUARDAR'                        | SI LA SELLECION FUE 'SI', SE CONVERTIRAN TODOS LOS CAMPOS DE INGRESO A OBLIGOTORIOS.<br>SE DEJARA EL MISMO ESTADO 'EN AJUSTE' SI LA SELLECION DEL CAMPO ANTERIOR ES 'NO' SE CAMBIARA A 'AJUSTADO' SI LA SELLECION ANTERIOR ES 'SI'<br> Se guardará los datos en la base de datos. |
| Ingreso de datos al formulario de 'Retrabajo de SLIP'                                | En la interfaz del formulario de ingreso, Usuario selecciona BODY, el Lote de Retrabajo a procesar, ingresa el numero de olla, pueden ser 1 o varias ollas, ingresar el peso a de material ingresado a cada olla y dar clic en botón 'GUARDAR'                                                         | Los datos ingresados al formulario se guardan en la base de datos.                                                                                                                                                                                                                |
| Ingreso de datos al formulario de 'Ajuste de Retrabajo de SLIP'                      | En la interfaz del formulario de ingreso, Usuario selecciona BODY, el Lote de Retrabajo a procesar, ingresa el LOI inicial, el Lote de BCPM y la cantidad de BCPM agregada  y dar clic en botón 'GUARDAR'                                                                                              | Los datos ingresados al formulario se guardan en la base de datos.                                                                                                                                                                                                                |
| Ingreso de datos al formulario de 'Creación de ZEPHRYM'                              | En la interfaz del formulario de ingreso, Usuario ingresar los campos de Lote de BCPM, Lote de HYPERMER, LOD, Visc @44/seg, Visc @800/seg y dar clic en botón de GUARDAR                                                                                                                               | Los datos ingresados al formulario se guardan en la base de datos.                                                                                                                                                                                                                |
| Ingreso de datos al formulario de 'Creación de BINDER'                               | En la interfaz del formulario de ingreso, Usuario Seleccionar Tipo de BINDER ingresar los campos de Lote de BCPM, LOD, Visc @44/seg, Visc @800/seg y dar clic en botón de GUARDAR                                                                                                                      | Los datos ingresados al formulario se guardan en la base de datos.                                                                                                                                                                                                                |
| Ingreso de datos al formulario de 'Entrega de SLIP'                                  | En la interfaz del formulario de ingreso, Usuario selecciona BODY, el Lote, Ingresa el peso Total, el numero de Bink Tank y el Valor de LOI y dar clic en botón 'GUARDAR'                                                                                                                              | Los datos ingresados al formulario se guardan en la base de datos.                                                                                                                                                                                                                |
| Ingreso de datos al formulario de 'Solicitud de SLIP'                                | En la interfaz del formulario de ingreso, Usuario selecciona BODY, Ingresa la Generación y la cantidad de Bink Tanks a solicitar, tiene la Opción de agregar mas de una orden si es necesario, y dar clic en botón 'GUARDAR'                                                                           | Los datos ingresados al formulario se guardan en la base de datos.                                                                                                                                                                                                                |

---

## Requerimientos No Funcionales

- <u>Usabilidad</u>, Interfaces fácil de usar para el usuario.
- <u>Seguridad</u>, El sistema debe de implementar autenticación y autorización para controlar el acceso a las diferentes funcionalidades.
- <u>Compatibilidad</u>, El sistemas debe ser compatible con navegadores web mas comunes (Chrome, Firefox, Edge).
- <u>Disponibilidad</u>, El sistema debe tener alta disponibilidad.