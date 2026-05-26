# Diseño: Panel del Asesor (asesor-panel)

## Overview

El panel del asesor es la interfaz principal que usa un asesor de la Agencia Pública de Empleo durante su jornada laboral. Se ejecuta en módulos físicos con pantalla táctil, por lo que la UX debe priorizar elementos grandes, legibles y de fácil interacción sin teclado.

El flujo central es: el asesor inicia sesión → acepta turnos de la cola → inicia la atención → finaliza la atención → repite. En cualquier momento puede pausar (baño/descanso/otro) y reanudar. El panel refleja el estado en tiempo real mediante polling ligero.

El sistema ya cuenta con controladores (`AuthController`, `PanelController`), modelos (`Asesor`, `Turno`, `AsesorSesion`, `AsesorPausa`, `Ventanilla`) y middleware (`AsesorAuth`) funcionales. El trabajo pendiente es: corregir la migración de `asesor_sesiones`, registrar las rutas faltantes, y construir la vista del panel con todos sus estados visuales.

---

## Architecture

El sistema sigue la arquitectura MVC de Laravel 11 con sesiones PHP nativas (sin Laravel Auth guard).

```mermaid
flowchart TD
    Browser["Navegador / Pantalla táctil"]
    MW["Middleware AsesorAuth\n(verifica session asesor_id)"]
    Auth["AuthController\nlogin / logout"]
    Panel["PanelController\nindex / aceptarTurno /\niniciarAtencion / finalizarAtencion /\nnoPresentado / pausar / reanudar"]
    DB[("SQLite\nasesor / turnos /\nasesor_sesiones / asesor_pausas")]
    View["Blade View\nasesor/panel.blade.php"]

    Browser -->|GET /asesor/login\nPOST /asesor/login| Auth
    Browser -->|POST /asesor/logout| Auth
    Browser -->|GET /asesor/panel\nPOST /asesor/turno/*\nPOST /asesor/pausar\nPOST /asesor/reanudar| MW
    MW --> Panel
    Panel --> DB
    Panel --> View
    View -->|polling cada 15s| Browser
```

No se usa WebSockets ni broadcasting. La actualización en tiempo real se logra con un `setInterval` en JavaScript que recarga la página o hace fetch al endpoint del panel.

---

## Components and Interfaces

### Rutas (routes/web.php)

Las rutas faltantes que deben agregarse dentro del grupo `middleware('asesor.auth')`:

```
POST /asesor/turno/aceptar              → PanelController@aceptarTurno
POST /asesor/turno/{id}/iniciar         → PanelController@iniciarAtencion
POST /asesor/turno/{id}/finalizar       → PanelController@finalizarAtencion
POST /asesor/turno/{id}/no-presentado   → PanelController@noPresentado
POST /asesor/pausar                     → PanelController@pausar
POST /asesor/reanudar                   → PanelController@reanudar
```

### PanelController (ya implementado)

Métodos existentes que solo necesitan rutas:

| Método | Descripción |
|---|---|
| `index()` | Carga el panel con turno actual, cola de espera y pausa activa |
| `aceptarTurno()` | Toma el primer turno en espera, lo marca como `llamado` |
| `iniciarAtencion($id)` | Marca el turno como `atendido`, registra `inicio_atencion` |
| `finalizarAtencion($id)` | Registra `fin_atencion`, calcula `duracion_segundos`, libera al asesor |
| `noPresentado($id)` | Marca turno como `cancelado` con `no_presentado_at`, libera al asesor |
| `pausar(Request)` | Crea registro en `asesor_pausas`, cambia estado asesor a `inactivo` |
| `reanudar()` | Cierra la pausa activa, cambia estado asesor a `disponible` |

### Vista del Panel (resources/views/asesor/panel.blade.php)

La vista tiene tres estados visuales principales según `$asesor->ase_estado`:

**Estado: disponible** — sin turno activo, sin pausa
- Barra superior verde (#39A900) con nombre, módulo, turno de jornada
- Tarjeta central grande con botón "Aceptar turno" prominente
- Contador de turnos en espera
- Lista de cola de espera (códigos + tipo de población)
- Botón "Pausar" en esquina inferior

**Estado: ocupado** — turno llamado o en atención
- Tarjeta de turno actual: código grande, tipo de población, hora de llamado
- Cronómetro JavaScript (cuenta desde `llamado_at` o `inicio_atencion`)
- Botones de acción según sub-estado:
  - Si `estado = llamado`: botón "Iniciar atención" + botón "No se presentó"
  - Si `estado = atendido`: botón "Finalizar atención"
- Cola de espera visible pero secundaria

**Estado: inactivo (en pausa)**
- Overlay o tarjeta de pausa con motivo y cronómetro de pausa
- Botón grande "Reanudar"
- Cola de espera visible en segundo plano

### Modal de Pausa

Formulario modal (sin JS framework, solo toggle de clase `hidden`):
- Tres botones de selección de motivo: 🚻 Baño / ☕ Descanso / 📝 Otro
- Campo de texto opcional para `motivo_detalle` (visible solo si motivo = "otro")
- Botón "Confirmar pausa"

### Polling de actualización

```javascript
// Recarga automática cada 15 segundos si no hay turno activo
// Si hay turno activo, solo actualiza el cronómetro localmente
setInterval(() => {
    if (!hayTurnoActivo) window.location.reload();
}, 15000);
```

---

## Data Models

### Corrección de migración asesor_sesiones

Existe un conflicto: hay dos archivos de migración con el mismo nombre de tabla `asesor_sesiones`:
- `2026_04_20_162025_create_asesor_sesiones_table.php` — incompleto (solo `id` + timestamps)
- `2026_04_20_162037_create_asesor_sesiones_table.php` — completo con todos los campos

La solución es eliminar el archivo incompleto (`162025`) y conservar el completo (`162037`). Si la migración ya fue ejecutada, se necesita una migración adicional de tipo `alter table` para agregar los campos faltantes.

**Migración correctiva recomendada** (nueva migración `add_fields_to_asesor_sesiones_table`):

```php
Schema::table('asesor_sesiones', function (Blueprint $table) {
    if (!Schema::hasColumn('asesor_sesiones', 'asesor_id')) {
        $table->integer('asesor_id')->after('id');
        $table->integer('ventanilla_id')->after('asesor_id');
        $table->enum('turno', ['manana', 'tarde'])->after('ventanilla_id');
        $table->enum('estado', ['activo', 'cerrado'])->default('activo')->after('turno');
        $table->timestamp('inicio_sesion')->useCurrent()->after('estado');
        $table->timestamp('fin_sesion')->nullable()->after('inicio_sesion');
    }
});
```

### Esquema de tablas relevantes

```
asesor
  ase_id (PK), ase_correo, ase_password, ase_estado (disponible|ocupado|inactivo),
  ventanilla_id (FK), persona_id (FK)

turnos
  id (PK), tipo_poblacion_id (FK), ventanilla_id, asesor_id (FK → asesor.ase_id),
  codigo, tipo_documento, numero_documento, numero_telefono,
  estado (espera|llamado|atendido|cancelado),
  llamado_at, atendido_at, inicio_atencion, fin_atencion,
  duracion_segundos, no_presentado_at

asesor_sesiones
  id (PK), asesor_id (FK), ventanilla_id (FK),
  turno (manana|tarde), estado (activo|cerrado),
  inicio_sesion, fin_sesion, created_at, updated_at

asesor_pausas
  id (PK), asesor_id (FK), motivo (bano|descanso|otro),
  motivo_detalle (nullable), inicio_pausa, fin_pausa,
  created_at, updated_at
```

### Máquina de estados del Asesor

```mermaid
stateDiagram-v2
    [*] --> inactivo : login
    inactivo --> disponible : login exitoso
    disponible --> ocupado : aceptarTurno
    ocupado --> disponible : finalizarAtencion / noPresentado
    disponible --> inactivo : pausar
    inactivo --> disponible : reanudar
    disponible --> inactivo : logout
    ocupado --> inactivo : logout (forzado)
```

### Máquina de estados del Turno

```mermaid
stateDiagram-v2
    [*] --> espera : registrar turno (ciudadano)
    espera --> llamado : aceptarTurno (asesor)
    llamado --> atendido : iniciarAtencion
    llamado --> cancelado : noPresentado
    atendido --> cancelado : finalizarAtencion
```

> Nota: el estado `cancelado` se usa tanto para "no presentado" como para "atención finalizada". Si se requiere distinguirlos en reportes futuros, se recomienda agregar un estado `finalizado` al enum de `turnos.estado`.

---

## Correctness Properties

*Una propiedad es una característica o comportamiento que debe mantenerse verdadero en todas las ejecuciones válidas del sistema — esencialmente, un enunciado formal sobre lo que el sistema debe hacer. Las propiedades sirven como puente entre las especificaciones legibles por humanos y las garantías de corrección verificables por máquina.*

### Property 1: Aceptar turno asigna el turno más antiguo

*Para cualquier* cola de turnos en estado `espera`, cuando un asesor disponible acepta un turno, el turno asignado debe ser el que tiene el `id` más bajo (FIFO), y su estado debe cambiar a `llamado` con el `asesor_id` correcto.

**Validates: Requirements CU-06.1, CU-06.2**

---

### Property 2: Transición de estado del asesor es consistente con la acción

*Para cualquier* asesor y acción de panel (aceptar/finalizar/pausar/reanudar/noPresentado), el estado resultante del asesor debe corresponder exactamente al estado esperado según la máquina de estados definida.

**Validates: Requirements CU-06.1, CU-07.1, CU-08.1, CU-09.1, CU-09.3**

---

### Property 3: Duración calculada es consistente con timestamps

*Para cualquier* turno finalizado, `duracion_segundos` debe ser igual a la diferencia en segundos entre `fin_atencion` e `inicio_atencion` (o `llamado_at` si `inicio_atencion` es null).

**Validates: Requirements CU-08.2**

---

### Property 4: Pausa activa es única por asesor

*Para cualquier* asesor, en cualquier momento dado, no puede existir más de una fila en `asesor_pausas` con `fin_pausa` null para ese asesor.

**Validates: Requirements CU-09.1**

---

### Property 5: Reanudar cierra la pausa activa

*Para cualquier* asesor con una pausa activa (fin_pausa null), al ejecutar reanudar, la pausa debe quedar con `fin_pausa` registrado y el asesor debe quedar en estado `disponible`.

**Validates: Requirements CU-09.3**

---

### Property 6: Sesión activa es única por módulo y turno de jornada

*Para cualquier* combinación de `ventanilla_id` y `turno` (mañana/tarde), no puede existir más de una fila en `asesor_sesiones` con `estado = activo`.

**Validates: Requirements CU-05.3**

---

### Property 7: Turno no presentado libera al asesor

*Para cualquier* turno en estado `llamado` asignado a un asesor, al marcar como no presentado, el turno debe quedar `cancelado` con `no_presentado_at` registrado, y el asesor debe quedar `disponible`.

**Validates: Requirements CU-06.3**

---

## Error Handling

| Situación | Comportamiento esperado |
|---|---|
| Asesor intenta aceptar turno sin estar `disponible` | Redirige con mensaje de error, sin cambios en BD |
| No hay turnos en espera al aceptar | Redirige con mensaje informativo |
| Turno no pertenece al asesor (manipulación de URL) | `firstOrFail()` lanza 404 |
| Módulo ya ocupado en el mismo turno de jornada | Error de validación en login con alerta al coordinador |
| Pausa sin motivo seleccionado | Validación Laravel devuelve error de campo |
| Sesión expirada durante el panel | Middleware `AsesorAuth` redirige a login |
| Logout con turno activo | El turno queda en estado `llamado`/`atendido` — se recomienda advertir al asesor antes de cerrar sesión |

---

## Testing Strategy

### Enfoque dual: pruebas unitarias + pruebas basadas en propiedades

**Pruebas unitarias** (PHPUnit — ya incluido en Laravel):
- Verificar que el login con credenciales incorrectas devuelve error
- Verificar que el login con módulo ocupado devuelve error y alerta
- Verificar que `finalizarAtencion` con turno de otro asesor devuelve 404
- Verificar el cálculo de `duracion_segundos` con timestamps conocidos
- Verificar que el logout cierra la sesión en BD y limpia la sesión PHP

**Pruebas basadas en propiedades** (PBT con [pest-plugin-faker](https://pestphp.com/) o [eris](https://github.com/giorgiosironi/eris) para PHP):

Cada propiedad del diseño debe implementarse como un test que se ejecute con mínimo 100 iteraciones sobre datos generados aleatoriamente.

Formato de etiqueta para cada test:
```
Feature: asesor-panel, Property {N}: {texto de la propiedad}
```

| Property | Test PBT |
|---|---|
| Property 1 | Generar N turnos en espera con IDs aleatorios, llamar `aceptarTurno`, verificar que el turno asignado tiene el `id` mínimo |
| Property 2 | Generar asesores en estados aleatorios, ejecutar acciones, verificar transición de estado |
| Property 3 | Generar pares de timestamps aleatorios (inicio < fin), finalizar atención, verificar `duracion_segundos` |
| Property 4 | Ejecutar múltiples pausas consecutivas sin reanudar, verificar que solo existe una pausa activa |
| Property 5 | Generar asesor con pausa activa, ejecutar reanudar, verificar `fin_pausa` y estado `disponible` |
| Property 6 | Generar múltiples intentos de login en el mismo módulo/turno, verificar unicidad de sesión activa |
| Property 7 | Generar turno `llamado` asignado a asesor, ejecutar `noPresentado`, verificar estado turno y asesor |

**Configuración mínima de iteraciones**: 100 por test de propiedad.

**Nota sobre UX táctil**: Los aspectos de UX (tamaño de botones, legibilidad, feedback visual) no son verificables mediante pruebas automatizadas y requieren validación manual con usuarios en los módulos físicos.
