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
| | | |

---

## 3. Funcionalidades implementadas

- [ ] ABM básico funcional
- [ ] Reglas de edición/eliminación según estado
- [ ] Cambio de estado con reglas de negocio
- [ ] Filtros / orden según Instancia 1
- [ ] Otro: _______________________

---

## 4. Instrucciones de ejecución

**Requisitos:** PHP 7+, MySQL, servidor web local.

1. Base de datos:
   ```
   mysql -u root -p < Instancia-2-Desarrollo/codigo-base/sql/database.sql
   ```
2. Configuración:
   ```
   cp Instancia-2-Desarrollo/codigo-base/config/config_example.php \
      Instancia-2-Desarrollo/codigo-base/config/config.php
   ```
3. Servidor (ejemplo):
   ```
   cd Instancia-2-Desarrollo/codigo-base && php -S localhost:8080
   ```
4. URL: `http://localhost:8080/index.html`
5. Problemas conocidos / pendientes:

---

## 5. Declaración de IA

**¿Usaste herramientas de IA?** (Sí / No)

**Herramientas utilizadas:**

**Log de prompts y validaciones manuales:**

*(Ver [Reglas-Uso-IA.md](../Reglas-Uso-IA.md))*

---

## 6. Autoevaluación (opcional)

| Criterio | 0 | 1 | 2 | 3 | Comentario |
|----------|---|---|---|---|------------|
| Diagnóstico de bugs | | | | | |
| Coherencia Inst. 1 ↔ código | | | | | |
| Calidad del código | | | | | |
