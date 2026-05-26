# Sistema de Gestión de Turnos — APE SENA
## Guía rápida para exposición

---

## ¿Qué es el sistema?

Es una aplicación web para gestionar la atención al público en la **Agencia Pública de Empleo del SENA**. Permite que los ciudadanos saquen un turno, los asesores los atiendan desde su módulo, y el coordinador supervise todo en tiempo real.

---

## Tecnologías usadas

| Tecnología | Para qué se usa |
|---|---|
| **PHP 8.2 + Laravel 12** | Backend, lógica del negocio, rutas |
| **MySQL (MariaDB)** | Base de datos |
| **Blade** | Motor de plantillas HTML de Laravel |
| **Tailwind CSS (CDN)** | Estilos visuales |
| **JavaScript vanilla** | Actualizaciones en tiempo real (polling) |
| **XAMPP** | Servidor local de desarrollo |

---

## Roles del sistema

El sistema tiene **3 tipos de usuarios**:

### 1. Ciudadano (público, sin login)
- Accede desde cualquier dispositivo
- Selecciona tipo de atención
- Ingresa su documento y teléfono
- Recibe su número de turno
- Puede imprimir el comprobante

### 2. Asesor (con login)
- Inicia sesión con correo y contraseña
- El sistema lo vincula automáticamente a su módulo
- Acepta turnos, inicia y finaliza atenciones
- Puede pausar su turno (baño, descanso, otro)
- Tiene 2 minutos para que el usuario se presente

### 3. Coordinador (con login)
- Supervisa todo en tiempo real desde el Dashboard
- Gestiona asesores (crear, editar, eliminar)
- Asigna asesores a módulos
- Ve estadísticas por asesor
- Descarga reportes del día en PDF

---

## Estructura de carpetas

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Asesor/
│   │   │   ├── AuthController.php      → Login/logout del asesor
│   │   │   └── PanelController.php     → Aceptar turnos, pausar, finalizar
│   │   ├── Coordinador/
│   │   │   ├── AuthController.php      → Login/registro del coordinador
│   │   │   ├── PanelController.php     → Dashboard + gestión de asesores
│   │   │   ├── EstadisticasController  → Reportes por asesor
│   │   │   └── ModulosController.php   → Asignación asesor-módulo
│   │   ├── BienvenidaController.php    → Pantalla de selección de atención
│   │   └── TurnoController.php         → Generar turno + pantalla TV
│   └── Middleware/
│       ├── AsesorAuth.php              → Protege rutas del asesor
│       └── CoordinadorAuth.php         → Protege rutas del coordinador
├── Models/
│   ├── Asesor.php                      → Datos del asesor
│   ├── AsesorSesion.php                → Registro de sesiones de trabajo
│   ├── AsesorPausa.php                 → Registro de pausas
│   ├── Coordinador.php                 → Datos del coordinador
│   ├── ModuloAsignacion.php            → Qué asesor tiene qué módulo
│   ├── TipoPoblacion.php               → General, Empresario, Víctimas, Prioritaria
│   ├── Turno.php                       → El turno generado por el ciudadano
│   ├── Ventanilla.php                  → Los módulos físicos de atención
│   └── WhatsappLog.php                 → Registro de mensajes enviados
└── Services/
    └── WhatsappService.php             → Envío de confirmación por WhatsApp (mock)

resources/views/
├── bienvenida/
│   ├── inicio.blade.php                → Pantalla de bienvenida con botón Iniciar
│   └── index.blade.php                 → Selección del tipo de atención
├── turno/
│   ├── datos.blade.php                 → Formulario de documento y teléfono
│   └── confirmacion.blade.php          → Muestra el número de turno generado
├── asesor/
│   ├── login.blade.php                 → Login del asesor
│   └── panel.blade.php                 → Panel de atención del asesor
├── coordinador/
│   ├── login.blade.php                 → Login del coordinador
│   ├── registro.blade.php              → Registro de nuevo coordinador
│   ├── panel.blade.php                 → Dashboard en tiempo real
│   ├── asesores.blade.php              → Gestión de asesores
│   ├── modulos.blade.php               → Asignación de módulos
│   ├── estadisticas.blade.php          → Estadísticas por asesor
│   └── reporte.blade.php               → Reporte imprimible del día
├── pantalla/
│   └── turnos.blade.php                → Pantalla TV pública con turnos llamados
└── partials/
    └── navbar-logo.blade.php           → Logo reutilizable en todas las páginas
```

---

## Base de datos — Tablas principales

| Tabla | Qué guarda |
|---|---|
| `tipos_poblacion` | Los 4 tipos: General (G), Empresario (E), Víctimas (V), Prioritaria (P) |
| `ventanillas` | Los módulos físicos (Módulo 01, 02, 03...) |
| `asesors` | Datos de los asesores: nombre, documento, correo, contraseña, estado |
| `coordinadores` | Datos de los coordinadores |
| `turnos` | Cada turno generado: código, documento, estado, tiempos |
| `asesor_sesiones` | Cuándo inició y terminó cada sesión de trabajo un asesor |
| `asesor_pausas` | Cada pausa registrada: motivo, inicio, fin |
| `modulo_asignaciones` | Qué asesor está asignado a qué módulo |
| `whatsapp_logs` | Registro de mensajes WhatsApp enviados |

### Estados de un turno
```
espera → llamado → atendido
                ↘ cancelado (no se presentó)
```

---

## Flujo completo del sistema

```
1. Ciudadano llega
        ↓
2. Selecciona tipo de atención (General / Empresario / Víctimas / Prioritaria)
        ↓
3. Ingresa documento y teléfono (opcional)
        ↓
4. Sistema genera código de turno (ej: G001, V002, P003)
        ↓
5. Ciudadano ve su número en pantalla + puede imprimir comprobante
        ↓
6. Asesor en su módulo acepta el turno → sistema lo llama
        ↓
7. Pantalla TV muestra el turno llamado + countdown de 2 minutos
        ↓
8. Ciudadano se acerca → Asesor inicia atención → Asesor finaliza
        ↓
9. Turno queda como "atendido" con duración registrada
        ↓
10. Coordinador ve todo en tiempo real y puede descargar reporte
```

---

## Rutas principales

### Públicas (sin login)
| URL | Qué hace |
|---|---|
| `/` | Pantalla de bienvenida |
| `/seleccionar-atencion` | Elegir tipo de atención |
| `/datos-turno` | Formulario de datos del ciudadano |
| `/registrar-turno` | Genera el turno (POST) |
| `/turno/{id}/confirmacion` | Muestra el número de turno |
| `/pantalla-turnos` | Pantalla TV pública |

### Asesor (requiere login)
| URL | Qué hace |
|---|---|
| `/asesor/login` | Login del asesor |
| `/asesor/panel` | Panel de atención |
| `/asesor/turno/aceptar` | Acepta el próximo turno |
| `/asesor/turno/{id}/iniciar` | Inicia la atención |
| `/asesor/turno/{id}/finalizar` | Finaliza la atención |
| `/asesor/turno/{id}/no-presentado` | Marca como no presentado |
| `/asesor/pausar` | Registra una pausa |
| `/asesor/reanudar` | Termina la pausa |

### Coordinador (requiere login)
| URL | Qué hace |
|---|---|
| `/coordinador/panel` | Dashboard en tiempo real |
| `/coordinador/asesores` | Gestión de asesores |
| `/coordinador/modulos` | Asignación de módulos |
| `/coordinador/estadisticas` | Estadísticas por asesor |
| `/coordinador/estadisticas/reporte` | Reporte imprimible PDF |

---

## Autenticación — Cómo funciona

El sistema **no usa el sistema de Auth de Laravel** — usa sesiones PHP propias:

```php
// Al hacer login exitoso, se guarda en sesión:
session([
    'asesor_id'     => $asesor->id,
    'asesor_nombre' => $asesor->nombre_completo,
    'asesor_sesion' => $sesion->id,
    'ventanilla_id' => $ventanillaId,
]);

// El middleware verifica:
if (!session('asesor_id')) {
    return redirect()->route('asesor.login');
}
```

---

## Funcionalidades destacadas para la exposición

### ✅ Tiempo real
El panel del coordinador y la pantalla TV se actualizan solos cada 4-5 segundos usando `fetch()` a endpoints JSON.

### ✅ Countdown de 2 minutos
Cuando se llama un turno, aparece un contador regresivo en la pantalla TV y en el panel del asesor. Si llega a 0, se marca automáticamente como "no presentado".

### ✅ Reporte imprimible
El coordinador puede generar un reporte del día con todos los datos de atención por asesor y guardarlo como PDF desde el navegador.

### ✅ Asignación de módulos
El coordinador asigna qué asesor trabaja en qué módulo. Al iniciar sesión, el asesor queda vinculado automáticamente.

### ✅ Estadísticas
Muestra turnos atendidos, no presentados, eficiencia (%), tiempo promedio y tiempo en pausa por cada asesor.

---

## Posibles preguntas en la exposición

**¿Por qué Laravel?**
Laravel es el framework PHP más usado en el mundo. Tiene ORM (Eloquent), sistema de rutas, middleware, migraciones de BD y motor de plantillas Blade integrados.

**¿Cómo se protegen las rutas?**
Con Middleware. `AsesorAuth` y `CoordinadorAuth` verifican que haya una sesión activa antes de permitir el acceso.

**¿Cómo se generan los códigos de turno?**
Se cuenta cuántos turnos del mismo prefijo hay en el día y se suma 1. Ejemplo: si hay 3 turnos `G` hoy, el siguiente es `G004`.

**¿Qué pasa si el ciudadano no se presenta?**
El asesor puede marcarlo manualmente, o el sistema lo hace automáticamente cuando el countdown de 2 minutos llega a cero.

**¿Los datos se guardan en tiempo real?**
Sí. Cada acción (aceptar turno, iniciar, finalizar, pausar) hace un POST al servidor que actualiza la base de datos inmediatamente.

**¿Qué es el WhatsApp?**
Hay un servicio preparado para enviar el número de turno por WhatsApp al ciudadano. Actualmente es un mock (simula el envío) — para producción se conectaría a la API de Meta o Twilio.

---

## Credenciales de prueba

| Rol | Correo | Contraseña |
|---|---|---|
| Coordinador | coordinador@ape.gov.co | (la que registraste) |
| Asesor | asesor@ape.gov.co | asesor123 |
| Asesor | kevin@ape.gov.co | (la que registraste) |

> **Importante:** Antes de que un asesor inicie sesión, el coordinador debe asignarle un módulo en **Módulos → Guardar asignaciones**.
