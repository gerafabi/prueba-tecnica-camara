# Plantilla de Análisis — Instancia 1

> Completar **todas** las secciones a partir de [Escenario.md](Escenario.md).  
> **No leer ni modificar** `Instancia-2-Desarrollo/codigo-base/` hasta entregar este documento.  
> Candidato: Martín Exequiel Morales

---

## 1. Resumen del problema

*¿Qué necesidad de negocio describe la entrevista? ¿Qué problema resuelve el módulo?*

**Respuesta:**
El escenario describe la necesidad de sistematizar, priorizar y trazar la gestión de **solicitudes de servicios e insumos entre las distintas áreas internas** de la Cámara de Diputados. 
Anteriormente, el proceso se manejaba mediante canales informales y descentralizados (correos electrónicos, WhatsApp y planillas compartidas), lo que provocaba desorganización, pérdida de requerimientos, falta de visibilidad del estado de los pedidos y nulo control sobre la edición o eliminación de los mismos. 
El módulo web legacy busca formalizar este flujo de trabajo mediante un registro único de solicitudes que define un ciclo de vida claro (desde la carga inicial como pendiente hasta su resolución o rechazo), facilitando la priorización operativa y centralizando la información.

---

## 2. Actores

| Actor | Rol en el proceso |
|-------|-------------------|
| **Área Solicitante** (ej. María - Administración) | Genera la solicitud interna detallando título, descripción, área receptora y prioridad. Tiene el control exclusivo para editar o eliminar (borrar) la solicitud únicamente mientras permanezca en estado **Pendiente**. |
| **Área Destinataria** (ej. Lucas - Mesa de Ayuda / Carlos - Compras) | Visualiza las solicitudes que le fueron enviadas. Es responsable de la gestión del ciclo de trabajo: toma la solicitud (cambiando su estado a **En proceso**) y, una vez finalizada la tarea, define si se marca como **Resuelta** o se descarta como **Rechazada**. |
| **Sistemas** (Área Técnica / Administrador) | Responsable de la provisión, mantenimiento y restricciones del software. Define los límites tecnológicos del desarrollo (PHP puro, MySQL, JavaScript vanilla y CSS sin frameworks de terceros, manteniendo la estructura de directorios legacy). |

---

## 3. Flujo del proceso

*Representá el ciclo de vida de una solicitud (estados y transiciones). Podés usar texto, lista o diagrama.*

**Respuesta:**
El ciclo de vida de una solicitud consta de cuatro estados y transiciones estrictas controladas por las reglas del negocio:

```
                  [ Creación de Solicitud ]
                             |
                             v
                       +-----------+
                       | PENDIENTE | <---+ (Permite: Editar / Eliminar)
                       +-----------+
                             |
                             | Acción: Tomar (Área Destinataria)
                             v
                      +------------+
                      | EN PROCESO | (Bloqueo de edición y borrado)
                      +------------+
                        /        \
    Acción: Resolver   /          \   Acción: Rechazar
    (Área Destinataria)           (Área Destinataria)
                    v              v
              +----------+   +-----------+
              | RESUELTA |   | RECHAZADA |
              +----------+   +-----------+
                [FINAL]         [FINAL]
```

1. **Pendiente (Estado Inicial):** La solicitud ha sido registrada por el área solicitante. Se permite la edición de sus datos o su eliminación física.
2. **En proceso (Estado Intermedio):** La solicitud es tomada por un referente del área destinataria. A partir de este momento, se bloquea de forma absoluta la edición del contenido de la solicitud y su eliminación.
3. **Resuelta (Estado Final):** El área destinataria concluye con éxito el trabajo solicitado. Es un estado definitivo que no permite modificaciones posteriores.
4. **Rechazada (Estado Final):** El área destinataria determina que la solicitud no corresponde o es inviable. Este estado es de carácter final e irreversible para mantener consistencia e integridad (ver Supuestos).

---

## 4. Reglas de negocio

*Listá las reglas que inferís del escenario. Separá las que están claras de las que dependen de un supuesto (§6).*

| Regla | ¿Explícita en la entrevista? | Notas |
|-------|------------------------------|-------|
| **RN01 (Campos Obligatorios):** Título, descripción, área que pide, área destinataria y prioridad son de carga obligatoria. | Sí (María: *"Todo eso es obligatorio"*). | Validación tanto en cliente (formulario web) como en servidor. |
| **RN02 (Edición Exclusiva en Pendiente):** Solo se permite editar el texto (título/descripción) mientras la solicitud esté en estado "Pendiente". | Sí (María: *"Mientras está pendiente la podés editar... cuando ya la tomó el otro, no tendría que tocarse"*). | Evita la alteración del pedido original una vez iniciado el trabajo. |
| **RN03 (Eliminación Exclusiva en Pendiente):** Solo se puede borrar una solicitud si está en estado "Pendiente". | Sí (María: *"Mientras está pendiente la podés... borrar"*). | Si ya está "En proceso", "Resuelta" o "Rechazada", el borrado está estrictamente deshabilitado. |
| **RN04 (Confirmación de Borrado):** Toda eliminación debe solicitar una confirmación explícita al usuario. | Sí (Lucas: *"Que al borrar pida confirmación, porque se fue gente con un clic"*). | Implementación mediante un diálogo/modal de confirmación antes de impactar el borrado. |
| **RN05 (Responsabilidad de Transiciones):** La transición a "En proceso", "Resuelta" y "Rechazada" es responsabilidad del Área Destinataria. | Sí (Lucas: *"El que la recibe, obvio"*). | El software debe proveer las acciones adecuadas en el listado para el área destinataria. |
| **RN06 (Bloqueo de Solicitudes Resueltas):** Bajo ningún concepto se permite editar una solicitud que ya fue "Resuelta". | Sí (María: *"no se pueda editar una que ya está resuelta. Eso sí lo dijimos mil veces"*). | Regla crítica de integridad y auditoría de datos. |
| **RN07 (Filtros Coexistentes / Multi-criterio):** Los filtros de estado y prioridad deben aplicarse conjuntamente (operador AND). | Sí (Lucas: *"Yo asumo que si elijo 'pendiente' y 'alta' me muestra solo esas"*). | La lógica del backend debe combinar ambos filtros en la consulta SQL. |
| **RN08 (Ordenamiento por Prioridad):** Las solicitudes se ordenan dando prioridad a las "Altas", luego "Medias" y luego "Bajas". | No (Supuesto - Ver §6). | Carlos lo prefiere, María lo ve como referencia. Se asume como regla para optimizar la atención de urgencias. |
| **RN09 (Irreversibilidad de Solicitudes Rechazadas):** Una solicitud rechazada es definitiva; no se puede reabrir ni editar. | No (Supuesto - Ver §6). | Carlos plantea la necesidad de reabrir, Lucas entiende que es final. Se define como final por seguridad de datos. |

---

## 5. Modelo de datos propuesto

*Proponé tablas y campos necesarios para soportar el proceso. No hace falta coincidir con el código todavía.*

**Respuesta:**
Para soportar este módulo de solicitudes internas y mantener la consistencia requerida, se propone el siguiente diseño relacional para MySQL:

### Tabla: `solicitudes`
Representa cada pedido interno realizado entre áreas.

| Campo | Tipo de Datos | Restricciones | Descripción |
|-------|---------------|---------------|-------------|
| `id` | INT | PRIMARY KEY, AUTO_INCREMENT | Identificador único secuencial de la solicitud. |
| `titulo` | VARCHAR(150) | NOT NULL | Breve título descriptivo del pedido. |
| `descripcion` | TEXT | NOT NULL | Explicación detallada de la solicitud. |
| `area_solicitante`| VARCHAR(100) | NOT NULL | Nombre del área que genera el pedido (ej: Administración). |
| `area_destinataria`| VARCHAR(100) | NOT NULL | Nombre del área encargada de resolver el pedido (ej: Sistemas). |
| `prioridad` | ENUM('alta', 'media', 'baja') | NOT NULL | Prioridad/Urgencia del pedido. |
| `estado` | ENUM('pendiente', 'en_proceso', 'resuelta', 'rechazada') | NOT NULL, DEFAULT 'pendiente' | Estado actual en el ciclo de vida. |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Fecha y hora en la que se creó la solicitud. |
| `updated_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP | Fecha y hora de la última modificación o transición de estado. |

*Nota metodológica:* Aunque en entornos de producción con control de usuarios el área solicitante y destinataria se relacionarían con una tabla de `areas` a través de llaves foráneas (`area_id`), dado que el escenario indica explícitamente la ausencia de login y que el nombre del área se escribe "a mano", se opta por almacenar directamente el nombre del área como texto (`VARCHAR`) para respetar el estado actual del requerimiento legacy.

---

## 6. Preguntas abiertas y supuestos

*La entrevista deja temas sin cerrar. Documentá cada uno: qué dijeron, qué suponés vos y por qué.*

| Tema | Qué se dijo (resumen) | Tu supuesto | Justificación |
|------|------------------------|-------------|---------------|
| **Reapertura de Rechazadas** | Carlos (Compras) pide poder reabrir solicitudes rechazadas cuando el área se arrepiente o cargó mal. Lucas (Mesa de Ayuda) asume que el rechazo es un estado final. | **El estado "Rechazada" es final e irreversible.** No se proveerá ninguna opción para reabrir o cambiar el estado de una solicitud rechazada. | En un sistema **sin autenticación de usuarios (sin login)**, permitir la reapertura de solicitudes rechazadas es un riesgo grave de seguridad e integridad. Cualquiera que acceda a la pantalla podría revertir una decisión técnica/administrativa legítima de rechazo. Si el solicitante cometió un error o desea insistir, el procedimiento administrativo formal y transparente consiste en **crear una nueva solicitud**. |
| **Ordenamiento de Listado** | Carlos opina que las solicitudes con prioridad "Alta" deben aparecer primero. María considera la prioridad como simple referencia. Lucas no tiene preferencia mientras se muestre. | **El listado principal se ordenará primero por prioridad descendente (Alta -> Media -> Baja) y luego por fecha de creación ascendente (antiguas primero).** | Garantiza que las solicitudes urgentes sean atendidas con prioridad de manera visual y sistemática en la pantalla, pero preserva el principio de equidad y orden de llegada (First In, First Out) dentro de cada nivel de urgencia, evitando que solicitudes antiguas queden relegadas indefinidamente. |
| **Origen del Filtrado** | María tiene dudas sobre si los filtros operan sobre los datos en memoria de la pantalla (cliente) o en la base de datos (servidor). Lucas asume el filtrado combinado. | **El filtrado es multi-criterio combinatorio (AND) y se ejecutará a nivel de base de datos (servidor).** | Filtrar en el backend mediante consultas parametrizadas SQL (`WHERE estado = ? AND prioridad = ?`) asegura la escalabilidad del sistema a medida que el volumen de solicitudes crezca, optimiza la transferencia de red y garantiza que el listado sea siempre consistente y actualizado. |
| **Cancelación por el Creador** | María sugiere que quien creó la solicitud debería poder "cancelarla" mientras nadie la haya tomado, pero "cancelar" no existe como estado. | **La acción de "Borrar" (eliminar) una solicitud en estado "Pendiente" cumple con el rol de cancelación.** | Dado que no hay login para verificar al creador, y para evitar sobrecargar el ciclo de vida del negocio con estados redundantes, la eliminación física o lógica de la solicitud pendiente actúa operativamente como su cancelación. |

---

## 7. Requerimientos funcionales

*Tu especificación del módulo: qué debe hacer la pantalla desde la perspectiva del usuario.*

### Listado
El usuario debe visualizar una pantalla principal que contenga un listado tabular de todas las solicitudes vigentes (no borradas). 
- Cada fila del listado debe mostrar: ID, Título, Área Solicitante, Área Destinataria, Prioridad, Estado, Fecha de Creación y Acciones.
- La prioridad debe ser visualmente distinguible (ej: colores o etiquetas de prioridad).
- El orden por defecto debe ser: Prioridad Alta primero, seguida de Media y Baja. Para solicitudes con igual prioridad, ordenar por fecha de creación (de la más antigua a la más nueva).

### Alta, edición y baja
- **Alta:** Un botón de "Nueva Solicitud" abrirá un formulario para ingresar: Título, Descripción, Área Solicitante, Área Destinataria y Prioridad (mediante un selector con opciones: Alta, Media, Baja). Todos los campos deben ser obligatorios. El sistema validará que ningún campo esté vacío antes de guardar.
- **Edición:** En el listado, las solicitudes que estén en estado "Pendiente" mostrarán un botón o enlace para "Editar". Este botón abrirá el formulario cargando los datos actuales de la solicitud y permitiendo modificar únicamente el Título y la Descripción. Si la solicitud está en estado "En proceso", "Resuelta" o "Rechazada", la acción de editar no debe estar disponible (ni visible ni procesable en el backend).
- **Baja:** En el listado, las solicitudes que estén en estado "Pendiente" mostrarán un botón de "Borrar". Al hacer clic, el sistema desplegará una confirmación nativa de JavaScript (`¿Está seguro de que desea eliminar esta solicitud?`). Si el usuario acepta, se procesa la baja en el servidor; si cancela, no ocurre nada. Si la solicitud no está pendiente, la acción de borrar no debe estar disponible.

### Cambio de estado
El sistema debe proveer al usuario (asumiendo que pertenece al Área Destinataria) botones rápidos de acción según el estado actual de la solicitud:
- Si el estado es **Pendiente**: Se mostrará el botón **"Tomar"**. Al presionarlo, el estado cambiará a **"En proceso"**.
- Si el estado es **En proceso**: Se mostrarán los botones **"Resolver"** y **"Rechazar"**. Al presionar "Resolver", el estado cambiará a **"Resuelta"**. Al presionar "Rechazar", el estado cambiará a **"Rechazada"**.
- Si el estado es **Resuelta** o **Rechazada**: No se mostrará ningún botón de acción de cambio de estado.

### Filtros y orden
- En la parte superior del listado, se dispondrá de dos selectores de filtrado:
  - **Filtrar por Estado:** Opciones: "Todos", "Pendiente", "En proceso", "Resuelta", "Rechazada".
  - **Filtrar por Prioridad:** Opciones: "Todas", "Alta", "Media", "Baja".
- El listado se actualizará dinámicamente o tras aplicar el filtro, combinando ambas selecciones mediante un operador lógico AND (por ejemplo, si se selecciona "En proceso" y prioridad "Alta", se mostrarán solo las solicitudes que cumplan simultáneamente con ambas condiciones).

---

## 8. Fuera de alcance

*¿Qué excluirías de esta versión según la entrevista?*

**Respuesta:**
De acuerdo con las definiciones de la entrevista y las directivas de Sistemas, quedan fuera del alcance de esta entrega técnica:
1. **Mecanismo de Autenticación y Autorización (Login):** No se implementarán usuarios, contraseñas, ni roles en la base de datos ni en el frontend. Las acciones se basan en la confianza interna.
2. **Envío de Notificaciones y Correos Electrónicos:** No se enviarán correos automatizados a los involucrados al momento de la creación o de los cambios de estado.
3. **Módulo de Archivos Adjuntos:** No se permitirá subir ni asociar archivos, imágenes o documentación a las solicitudes.
4. **Migración tecnológica o uso de Frameworks Modernos:** Queda terminantemente prohibido migrar la base legacy a frameworks como Laravel, Symfony, React, Vue, Next.js, etc. El sistema debe seguir operando en PHP nativo, MySQL y JavaScript Vanilla.

---

## 9. Plan para la Instancia 2 (opcional)

*Sin ver el código todavía: ¿cómo abordarías la implementación o corrección una vez tengas acceso al repositorio?*

**Respuesta:**
El abordaje técnico de la Instancia 2 se estructurará de la siguiente forma:
1. **Inspección de la estructura:** Localizar los archivos del código base en `Instancia-2-Desarrollo/codigo-base/` para mapear el frontend (HTML/CSS/JS), el backend (PHP) y la base de datos (SQL de inicialización y sentencias PHP).
2. **Diagnóstico Sistemático de Bugs:** Comprobar la existencia de vulnerabilidades y errores lógicos:
   - Validaciones faltantes en backend (PHP) que permitan ingresar campos vacíos.
   - Falta de confirmación en el frontend al presionar el botón "Borrar".
   - Controladores de API que no verifiquen el estado antes de permitir la edición o borrado (por ejemplo, validar en PHP que `estado === 'pendiente'` antes de procesar un UPDATE o DELETE).
   - Inconsistencia en la lógica de transiciones de estado de la API.
   - Estructura de consulta SQL sin ordenamiento por prioridad ni soporte de filtros combinados.
3. **Escritura del Diagnóstico:** Completar la Sección 1 de `Plantilla-Entrega.md` detallando cada error detectado, su impacto y su ubicación física en el código base.
4. **Codificación y Refactorización:** Implementar las correcciones correspondientes sin alterar la arquitectura legacy del proyecto.
5. **Validación y Log de IA:** Realizar las pruebas manuales exhaustivas de los flujos principales y completar el log de prompts y validaciones de acuerdo a las directivas de la entrega.

---

*Fin de Instancia 1 — A partir de aquí podés trabajar en `Instancia-2-Desarrollo/`.*
