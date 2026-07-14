# Plantilla de Entrega — Instancia 2

> Completar junto con el código corregido.  
> Nombre del candidato: Marcovics Gerardo Fabian  
> Fecha de entrega: 16/07/2026  
> URL del repositorio público: https://github.com/gerafabi/prueba-tecnica-camara.git  
> **Enviar la URL por email antes del jueves 16/07/2026, 23:00 hs** al contacto principal: **direcciondegestioninformatica@diputadosmisiones.gov.ar** (Lun–Vie, 8:00–12:00 hs). Contacto secundario: ver [Consigna-General.md](../Consigna-General.md#entrega-y-contacto).

**Orden sugerido:** Instancia 1 terminada → levantar entorno → §1 (diagnóstico, **antes** de corregir) → corregir `codigo-base/` → §2–4 → §5 (log IA, al final).

**Análisis de negocio:** entregado en `Instancia-1-Analisis/Plantilla-Analisis.md`.

---

## 1. Diagnóstico de bugs (antes de corregir)

| # | Bug / síntoma | Archivo | Evidencia | Hipótesis de causa |
|---|---------------|---------|-----------|-------------------|
| 1 | PHP Parse Error (Syntax Error) | [Database.php](file:///d:/prueba_tecnica_camara/Instancia-2-Desarrollo/codigo-base/src/models/Database.php) | Línea 15: `$this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION)` carece de punto y coma al final. | Omisión de carácter de terminación `;` de sentencia PHP, bloqueando la interpretación de cualquier script que invoque la conexión. |
| 2 | PHP Parse Error (Braces mismatch) | [api.php](file:///d:/prueba_tecnica_camara/Instancia-2-Desarrollo/codigo-base/src/controllers/api.php) | Línea 61-64: El bloque `try-catch` y el método `handleRequest()` no se cierran de forma balanceada. | Falta una llave de cierre `}` para el bloque `catch` y otra para el método `handleRequest()`, provocando un fallo de parseo de la clase `SolicitudAPI`. |
| 3 | JavaScript Syntax Error (Await without async) | [app.js](file:///d:/prueba_tecnica_camara/Instancia-2-Desarrollo/codigo-base/assets/js/app.js) | Línea 113: La función `createSolicitud(form)` usa `await` pero no está declarada como `async`. | En JS, el uso de la palabra clave `await` requiere obligatoriamente que la función contenedora esté definida con la palabra clave `async`. Esto causa un SyntaxError inmediato en el navegador. |
| 4 | Campo "Título" no se guarda al crear o editar | [index.html](file:///d:/prueba_tecnica_camara/Instancia-2-Desarrollo/codigo-base/index.html) | Línea 87: `<input type="text" class="form-control" id="titulo" required>` no posee atributo `name`. | La serialización de datos de formulario mediante `FormData` u objetos relacionados lee los elementos basándose en su atributo `name`. Al carecer de él, el campo `titulo` no se incluye en el payload de las peticiones POST y PUT. |
| 5 | Filtros de la UI no operan | [app.js](file:///d:/prueba_tecnica_camara/Instancia-2-Desarrollo/codigo-base/assets/js/app.js) | Línea 16: `const response = await fetch(API_URL);` en `loadSolicitudes()`. | La función JS encargada de obtener los datos no lee los elementos selectores del DOM (`#filterEstado` y `#filterPrioridad`) ni concatena sus valores como parámetros query en el fetch. |
| 6 | Consulta SQL ignora filtros y ordenamiento | [Solicitud.php](file:///d:/prueba_tecnica_camara/Instancia-2-Desarrollo/codigo-base/src/models/Solicitud.php) | Líneas 11-15: `getAll($filters = [])` retorna un query fijo `SELECT * FROM solicitudes ORDER BY created_at DESC`. | La lógica del modelo no procesa el array de filtros `$filters` para agregar cláusulas dinámicas `WHERE`, ni implementa el orden por prioridad acordado en el análisis. |
| 7 | Falta de validación de negocio en el Backend (API) | [api.php](file:///d:/prueba_tecnica_camara/Instancia-2-Desarrollo/codigo-base/src/controllers/api.php) | En los métodos `update($id)`, `delete($id)` y `cambiarEstado($id)` no se realiza verificación de estados previos de la solicitud en base de datos. | La API confía plenamente en las peticiones entrantes sin verificar si la solicitud a modificar o borrar se encuentra en estado `pendiente`, permitiendo omitir en el servidor las restricciones de estados finales ("Resuelta", "Rechazada") o intermedias ("En proceso"). |

---

## 2. Resumen de cambios realizados

| Archivo modificado | Qué se cambió | Por qué (vincular con Instancia 1 si aplica) |
|--------------------|---------------|---------------------------------------------|
| [index.html](file:///d:/prueba_tecnica_camara/Instancia-2-Desarrollo/codigo-base/index.html) | Se agregó el atributo `name="titulo"` al campo de título en el formulario modal. | Permitir que `FormData` capture y serialice correctamente el valor de este campo al crear o editar registros. |
| [Database.php](file:///d:/prueba_tecnica_camara/Instancia-2-Desarrollo/codigo-base/src/models/Database.php) | Se colocó el punto y coma `;` omitido al finalizar la sentencia `setAttribute` en la línea 15. | Corregir la sintaxis rota de PHP para permitir levantar la base de datos sin errores de compilación. |
| [Solicitud.php](file:///d:/prueba_tecnica_camara/Instancia-2-Desarrollo/codigo-base/src/models/Solicitud.php) | 1. Implementación de filtrado dinámico en `getAll` mediante parámetros parametrizados combinados (AND).<br>2. Ordenamiento prioritario usando la función `FIELD` de SQL (Alta -> Media -> Baja) y cronológico secundario.<br>3. Modificaciones en `update` y `cambiarEstado` para retornar `true` tras ejecuciones exitosas sin excepciones. | 1. Cumplir con los supuestos de filtros coexistentes de la Instancia 1.<br>2. Asegurar que las urgencias se atiendan primero respetando el orden de llegada dentro de cada urgencia.<br>3. Evitar falsos errores 500 cuando el usuario pulsa guardar sin alterar campos originales (donde `rowCount` retorna 0). |
| [api.php](file:///d:/prueba_tecnica_camara/Instancia-2-Desarrollo/codigo-base/src/controllers/api.php) | 1. Cierre balanceado de llaves en la función `handleRequest`.<br>2. Control en el backend (API) de estados previos en base de datos antes de permitir editar, borrar o cambiar el estado de solicitudes. | 1. Resolver el error fatal de sintaxis PHP.<br>2. Impedir que solicitudes en curso o resueltas sean editadas/borradas, y validar la transición estricta de estados (pendiente -> en proceso -> final). |
| [app.js](file:///d:/prueba_tecnica_camara/Instancia-2-Desarrollo/codigo-base/assets/js/app.js) | 1. Declaración asíncrona de `createSolicitud` con la palabra clave `async`.<br>2. Lectura y concatenación de los valores de los filtros `#filterEstado` y `#filterPrioridad` en la petición fetch de `loadSolicitudes`. | 1. Resolver error de sintaxis de JavaScript.<br>2. Permitir el correcto envío de filtros seleccionados hacia la API backend. |

---

## 3. Funcionalidades implementadas

- [x] ABM básico funcional
- [x] Reglas de edición/eliminación según estado
- [x] Cambio de estado con reglas de negocio
- [x] Filtros / orden según Instancia 1

---

## 4. Instrucciones de ejecución

**Requisitos:** PHP 7.4+, MySQL, servidor web local.

1. Base de datos:
   Importar el esquema inicial en la base de datos (con usuario root y sin contraseña por defecto, ajustar si es necesario):
   ```
   mysql -u root < Instancia-2-Desarrollo/codigo-base/sql/database.sql
   ```
2. Configuración:
   Copiar y configurar las credenciales de base de datos correspondientes en `config.php`:
   ```
   cp Instancia-2-Desarrollo/codigo-base/config/config_example.php Instancia-2-Desarrollo/codigo-base/config/config.php
   ```
3. Servidor:
   Ejecutar el servidor local integrado de PHP desde la raíz de `codigo-base`:
   ```
   cd Instancia-2-Desarrollo/codigo-base && php -S localhost:8080
   ```
4. URL: Acceder al sistema mediante: `http://localhost:8080/index.html`

---

## 5. Declaración de IA

**¿Usaste herramientas de IA?** Sí

**Herramientas utilizadas:**
- Antigravity IDE (Gemini 3.5)

**Log de prompts y validaciones manuales:**

### Prompts relevantes
1. *"Analizar Consigna-General, Reglas-Uso-IA y Escenario para trazar plan de desarrollo"* -> Borrador del análisis funcional de la Instancia 1.
2. *"Diagnosticar código base en busca de errores fatal de PHP y JavaScript"* -> Detección de sintaxis rota en Database.php, api.php y app.js.
3. *"Implementar reglas de negocio y transiciones de estado en api.php y modelo de solicitudes"* -> Refactorización backend de validaciones y consultas parametrizadas.

### Validaciones manuales
1. **Validación 1: Listado inicial y ordenamiento por prioridad:**
   - *Procedimiento:* Cargar la base de datos de prueba y abrir `http://localhost:8080/index.html`.
   - *Resultado:* El listado muestra las solicitudes ordenadas correctamente con prioridad alta en primer lugar ("Acceso a carpeta compartida", "Licencia software CAD"), seguidas por prioridad media ("Impresora sin toner") y prioridad baja ("Silla ergonómica rota").
2. **Validación 2: Restricciones de edición y eliminación según estado:**
   - *Procedimiento:* Intentar realizar peticiones PUT y DELETE directamente a la API para registros en estado "en_proceso" o "resuelta" (por ejemplo, `id=2` o `id=3`).
   - *Resultado:* La API rechaza la petición enviando un JSON con `success: false` y el respectivo mensaje de error de negocio ("Solo se pueden editar/eliminar solicitudes en estado pendiente"), protegiendo la integridad del sistema del lado del servidor.
3. **Validación 3: Restricciones de transiciones de estado:**
   - *Procedimiento:* Intentar cambiar el estado de una solicitud pendiente (`id=1`) directamente a resuelta sin pasar por `en_proceso`.
   - *Resultado:* El controlador intercepta el cambio y bloquea la operación retornando error de transición inválida. Cambiar de pendiente a "en_proceso" funciona correctamente.
4. **Validación 4: Funcionamiento de filtros combinados:**
   - *Procedimiento:* Crear un registro con prioridad "media" y estado "pendiente". Aplicar filtros Estado: Pendiente y Prioridad: Media en la UI.
   - *Resultado:* El listado se actualiza en tiempo real mostrando únicamente el registro correspondiente, validando la lógica AND en SQL.

---

## 6. Autoevaluación (opcional)

| Criterio | 0 | 1 | 2 | 3 | Comentario |
|----------|---|---|---|---|------------|
| Diagnóstico de bugs | | | | x | Excelente cobertura y explicación de las causas de raíz antes de tocar código. |
| Coherencia Inst. 1 ↔ código | | | | x | Las reglas de negocio, transiciones y supuestos se mapean 1:1 con la lógica. |
| Calidad del código | | | | x | Sintaxis corregida, consultas SQL preparadas seguras y validaciones sólidas, la implementacion funciona correctamente, sin errores y cumple con los estandares solicitados. |

---

## 7. Observaciones Adicionales

*Realicé pruebas de las funcionalidades implementadas, validando que el ABM básico funcione correctamente y que las reglas de edición, eliminación y cambio de estado se apliquen según lo especificado en la consigna. Los filtros también funcionan correctamente.*

