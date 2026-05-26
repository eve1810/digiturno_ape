# 🎫 Sistema APE Digiturno — Agencia Pública de Empleo SENA

<p align="center">
  <img src="public/images/sena-logo.png" alt="SENA Logo" width="180"/>
</p>

<p align="center">
  Sistema web de gestión de turnos digitales para la Agencia Pública de Empleo del SENA.<br/>
  Permite que los ciudadanos generen turnos, los asesores los atiendan desde su módulo y el coordinador supervise todo en tiempo real.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat&logo=php&logoColor=white"/>
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=flat&logo=laravel&logoColor=white"/>
  <img src="https://img.shields.io/badge/Tailwind_CSS-CDN-38B2AC?style=flat&logo=tailwind-css&logoColor=white"/>
  <img src="https://img.shields.io/badge/MySQL-MariaDB-4479A1?style=flat&logo=mysql&logoColor=white"/>
  <img src="https://img.shields.io/badge/Estado-Versión_Final-brightgreen?style=flat"/>
</p>

---

## 👥 Autores

| Nombre | Rol |
|--------|-----|
| **Cristihan Alvarado** | Desarrollo |
| **Evelit Collante** | Desarrollo |
| **Gysell Ardila** | Desarrollo |

> Proyecto desarrollado como versión final del sistema de gestión de turnos para la APE SENA.

---

## 📋 Tabla de Contenidos

- [¿Qué es el sistema?](#-qué-es-el-sistema)
- [Tecnologías](#-tecnologías)
- [Roles del sistema](#-roles-del-sistema)
- [Flujo completo](#-flujo-completo)
- [Estructura del proyecto](#-estructura-del-proyecto)
- [Base de datos](#-base-de-datos)
- [Rutas principales](#-rutas-principales)
- [Instalación](#-instalación)
- [Credenciales de prueba](#-credenciales-de-prueba)
- [Funcionalidades destacadas](#-funcionalidades-destacadas)

---

## ¿Qué es el sistema?

**APE Digiturno** es una aplicación web para gestionar la atención al público en la **Agencia Pública de Empleo del SENA**. Digitaliza el proceso de turnos presenciales: el ciudadano llega, selecciona el tipo de atención, ingresa sus datos y recibe un código de turno. Los asesores atienden desde su módulo asignado y el coordinador supervisa todo desde un dashboard en tiempo real.

### Tipos de atención disponibles

| Prefijo | Tipo | Descripción |
|---------|------|-------------|
| **G** | Atención General | Ciudadanos en general |
| **E** | Atención Empresario | Empresarios y emprendedores |
| **V** | Atención Víctimas | Población víctima del conflicto |
| **P** | Población Prioritaria | Personas con discapacidad, mujeres embarazadas, adultos mayores, madres lactantes |

---

## 🛠 Tecnologías

| Tecnología | Versión | Uso |
|------------|---------|-----|
| **PHP** | 8.2+ | Backend y lógica de negocio |
| **Laravel** | 12.0 | Framework web (rutas, ORM, middleware, Blade) |
| **MySQL / MariaDB** | — | Base de datos en producción |
| **SQLite** | — | Base de datos en desarrollo local |
| **Blade** | — | Motor de plantillas HTML |
| **Tailwind CSS** | CDN | Estilos visuales |
| **JavaScript vanilla** | ES6+ | Actualizaciones en tiempo real (fetch + setInterval) |
| **Composer** | — | Gestor de dependencias PHP |
| **XAMPP** | — | Servidor local de desarrollo |

> El proyecto **no usa Vite ni npm** — Tailwind se carga desde CDN.

---

## 👤 Roles del sistema

El sistema tiene **3 tipos de usuarios**:

### 1. Ciudadano (sin login)
- Accede desde cualquier dispositivo (kiosco, celular, computador)
- Selecciona el tipo de atención
- Ingresa su tipo y número de documento + teléfono (opcional)
- Recibe su código de turno (ej: `G001`, `V003`, `P002`)
- Puede imprimir el comprobante
- Puede recibir confirmación por WhatsApp (cuando se conecte la API real)

### 2. Asesor (con login)
- Inicia sesión con correo y contraseña
- El sistema lo vincula automáticamente a su módulo asignado
- Acepta turnos de la cola, inicia y finaliza atenciones
- Puede pausar su actividad (baño, descanso, otro motivo)
- Tiene 2 minutos para que el ciudadano se presente antes de marcarlo como "no presentado"
- Ve un cronómetro en tiempo real durante la atención

### 3. Coordinador (con login)
- Supervisa todo en tiempo real desde el Dashboard
- Gestiona asesores: crear, editar, eliminar
- Asigna asesores a módulos por turno (mañana/tarde)
- Ve estadísticas por asesor (turnos, eficiencia, tiempo promedio, pausas)
- Descarga reportes del día en formato imprimible (PDF desde navegador)

---

## 🔄 Flujo completo

```
1.  Ciudadano llega al punto de atención
         ↓
2.  Selecciona tipo de atención (General / Empresario / Víctimas / Prioritaria)
         ↓
3.  Ingresa tipo de documento, número y teléfono (opcional)
         ↓
4.  Sistema genera código de turno secuencial por día (ej: G001, G002...)
         ↓
5.  Intenta enviar confirmación por WhatsApp (si hay teléfono)
         ↓
6.  Ciudadano ve su número + posición en cola + tiempo estimado (~8 min/turno)
         ↓
7.  Asesor en su módulo hace clic "Aceptar próximo usuario"
         ↓
8.  Turno pasa a estado "llamado" — se registra la hora
         ↓
9.  Pantalla TV pública muestra el turno llamado + módulo + countdown 2 minutos
         ↓
10. Si el countdown llega a 0 → turno se cancela automáticamente (no presentado)
         ↓
11. Ciudadano se acerca → Asesor hace clic "Iniciar atención"
         ↓
12. Cronómetro comienza a contar en el panel del asesor
         ↓
13. Asesor finaliza la atención → se calcula duración en segundos
         ↓
14. Asesor vuelve a estado "disponible" para el siguiente turno
         ↓
15. Coordinador ve todo en tiempo real y puede descargar reporte del día
```

### Estados de un turno

```
espera ──→ llamado ──→ atendido
                  ↘
                   cancelado  (no se presentó)
```

---

## 📁 Estructura del proyecto

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Asesor/
│   │   │   ├── AuthController.php          → Login / logout del asesor
│   │   │   └── PanelController.php         → Aceptar, iniciar, finalizar turnos y pausas
│   │   ├── Coordinador/
│   │   │   ├── AuthController.php          → Login / registro del coordinador
│   │   │   ├── PanelController.php         → Dashboard + gestión de asesores
│   │   │   ├── EstadisticasController.php  → Reportes y estadísticas por asesor
│   │   │   └── ModulosController.php       → Asignación asesor-módulo
│   │   ├── BienvenidaController.php        → Pantalla de selección de atención
│   │   └── TurnoController.php             → Generar turno + pantalla TV
│   └── Middleware/
│       ├── AsesorAuth.php                  → Protege rutas /asesor/*
│       └── CoordinadorAuth.php             → Protege rutas /coordinador/*
├── Models/
│   ├── Asesor.php                          → Datos del asesor (nombre, documento, estado)
│   ├── AsesorSesion.php                    → Registro de sesiones de trabajo
│   ├── AsesorPausa.php                     → Registro de pausas (motivo, duración)
│   ├── Coordinador.php                     → Datos del coordinador
│   ├── ModuloAsignacion.php                → Qué asesor tiene qué módulo
│   ├── TipoPoblacion.php                   → Los 4 tipos: G, E, V, P
│   ├── Turno.php                           → Turno generado por el ciudadano
│   ├── Ventanilla.php                      → Módulos físicos de atención
│   └── WhatsappLog.php                     → Registro de mensajes WhatsApp
└── Services/
    └── WhatsappService.php                 → Envío de confirmación por WhatsApp (mock)

resources/views/
├── bienvenida/
│   ├── inicio.blade.php                    → Pantalla de bienvenida con botón Iniciar
│   └── index.blade.php                     → Selección del tipo de atención
├── turno/
│   ├── datos.blade.php                     → Formulario de documento y teléfono
│   └── confirmacion.blade.php              → Muestra el número de turno generado
├── asesor/
│   ├── login.blade.php                     → Login del asesor
│   └── panel.blade.php                     → Panel de atención (cronómetro + countdown)
├── coordinador/
│   ├── login.blade.php                     → Login del coordinador
│   ├── registro.blade.php                  → Registro de nuevo coordinador
│   ├── panel.blade.php                     → Dashboard en tiempo real (polling cada 5s)
│   ├── asesores.blade.php                  → Gestión de asesores
│   ├── modulos.blade.php                   → Asignación de módulos
│   ├── estadisticas.blade.php              → Estadísticas por asesor
│   └── reporte.blade.php                   → Reporte imprimible del día
├── pantalla/
│   └── turnos.blade.php                    → Pantalla TV pública con turnos llamados
└── partials/
    └── navbar-logo.blade.php               → Logo reutilizable

database/
├── migrations/                             → Esquema completo de la base de datos
└── seeders/
    ├── TipoPoblacionSeeder.php             → Crea los 4 tipos de atención (G, E, V, P)
    └── AsesorSeeder.php                    → Crea 3 módulos + asesor de prueba

routes/
└── web.php                                 → Todas las rutas (públicas, asesor, coordinador)
```

---

## 🗄 Base de datos

### Tablas principales

| Tabla | Descripción |
|-------|-------------|
| `tipos_poblacion` | Los 4 tipos de atención: General (G), Empresario (E), Víctimas (V), Prioritaria (P) |
| `ventanillas` | Módulos físicos de atención (Módulo 01, 02, 03...) |
| `asesors` | Datos de los asesores: nombre, documento, correo, contraseña, estado |
| `coordinadores` | Datos de los coordinadores |
| `turnos` | Cada turno generado: código, documento, estado, tiempos de atención |
| `asesor_sesiones` | Registro de inicio y fin de cada sesión de trabajo del asesor |
| `asesor_pausas` | Cada pausa registrada: motivo, inicio, fin |
| `modulo_asignaciones` | Qué asesor está asignado a qué módulo por turno |
| `whatsapp_logs` | Registro de mensajes WhatsApp enviados (enviado / fallido) |

### Estados del asesor

| Estado | Descripción |
|--------|-------------|
| `disponible` | Listo para aceptar el siguiente turno |
| `ocupado` | Atendiendo un turno actualmente |
| `inactivo` | En pausa o sin sesión activa |

### Diagrama simplificado

```
tipos_poblacion ──< turnos >── asesors ──< asesor_sesiones
                                  │
                              ventanillas ──< modulo_asignaciones
                                  │
                              asesor_pausas
```

---

## 🌐 Rutas principales

### Públicas (sin login)

| URL | Descripción |
|-----|-------------|
| `GET /` | Pantalla de bienvenida |
| `GET /seleccionar-atencion` | Elegir tipo de atención |
| `GET /datos-turno` | Formulario de datos del ciudadano |
| `POST /registrar-turno` | Genera el turno |
| `GET /turno/{id}/confirmacion` | Muestra el número de turno |
| `GET /pantalla-turnos` | Pantalla TV pública (turnos llamados) |
| `GET /pantalla-turnos/data` | Endpoint JSON para la pantalla TV |

### Módulo Asesor (requiere login)

| URL | Descripción |
|-----|-------------|
| `GET /asesor/login` | Formulario de login |
| `GET /asesor/panel` | Panel de atención |
| `POST /asesor/turno/aceptar` | Acepta el próximo turno en espera |
| `POST /asesor/turno/{id}/iniciar` | Inicia la atención |
| `POST /asesor/turno/{id}/finalizar` | Finaliza la atención |
| `POST /asesor/turno/{id}/no-presentado` | Marca como no presentado |
| `POST /asesor/pausar` | Registra una pausa |
| `POST /asesor/reanudar` | Termina la pausa |

### Módulo Coordinador (requiere login)

| URL | Descripción |
|-----|-------------|
| `GET /coordinador/panel` | Dashboard en tiempo real |
| `GET /coordinador/panel/data` | Endpoint JSON con KPIs y datos en vivo |
| `GET /coordinador/asesores` | Gestión de asesores |
| `GET /coordinador/modulos` | Asignación de módulos |
| `GET /coordinador/estadisticas` | Estadísticas por asesor |
| `GET /coordinador/estadisticas/reporte` | Reporte imprimible del día |

---

## 🚀 Instalación

### Requisitos previos

- PHP 8.2+
- Composer
- MySQL / MariaDB (o SQLite para desarrollo)
- XAMPP (recomendado para desarrollo local)

### Pasos

```bash
# 1. Clonar el repositorio
git clone https://github.com/crisedeam/SISTEMA-APE-DIGITURNO.git
cd SISTEMA-APE-DIGITURNO

# 2. Instalar dependencias PHP
composer install

# 3. Configurar variables de entorno
cp .env.example .env
php artisan key:generate
```

### Configurar la base de datos en `.env`

**Opción A — MySQL (XAMPP):**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ape_digiturno
DB_USERNAME=root
DB_PASSWORD=
```

**Opción B — SQLite (desarrollo rápido):**
```env
DB_CONNECTION=sqlite
DB_DATABASE=/ruta/absoluta/al/proyecto/database/database.sqlite
```

```bash
# 4. Ejecutar migraciones y seeders
php artisan migrate
php artisan db:seed

# 5. Levantar el servidor
php artisan serve
```

Acceder en: **http://localhost:8000**

---

## 🔑 Credenciales de prueba

| Rol | Correo | Contraseña | Notas |
|-----|--------|-----------|-------|
| **Asesor** | `asesor@ape.gov.co` | `asesor123` | Requiere módulo asignado por el coordinador |
| **Coordinador** | — | — | Registrarse en `/coordinador/registro` |

> **Importante:** Antes de que un asesor pueda iniciar sesión, el coordinador debe asignarle un módulo en **Módulos → Guardar asignaciones**.

---

## ✨ Funcionalidades destacadas

### Dashboard en tiempo real
El panel del coordinador y la pantalla TV se actualizan automáticamente cada 5 segundos usando `fetch()` a endpoints JSON. No requiere recargar la página.

**KPIs mostrados:**
- Asesores activos y en pausa
- Cola de espera (cantidad y tiempo)
- Turnos atendidos hoy
- Tiempo promedio de atención
- Progreso del día (% atendidos)
- Estado de cada ventanilla

### Countdown de 2 minutos
Cuando se llama un turno, aparece un contador regresivo en la pantalla TV y en el panel del asesor. Si llega a 0, el turno se marca automáticamente como "no presentado" y el asesor queda disponible.

### Reporte imprimible
El coordinador puede generar un reporte del día con todos los datos de atención por asesor (turnos, eficiencia %, tiempo promedio, pausas) y guardarlo como PDF desde el navegador con `Ctrl+P`.

### Asignación de módulos
El coordinador asigna qué asesor trabaja en qué módulo por turno (mañana/tarde). Al iniciar sesión, el asesor queda vinculado automáticamente a su módulo.

### Estadísticas por asesor
Filtrable por fecha, ventanilla y asesor. Muestra: turnos atendidos, no presentados, eficiencia (%), tiempo promedio de atención y tiempo total en pausa.

### Sesiones y pausas auditables
Cada sesión de trabajo y cada pausa queda registrada con hora de inicio y fin, permitiendo auditoría completa de la jornada laboral.

### Integración WhatsApp (preparada)
El servicio `WhatsappService` está listo para conectarse a la API de Meta (WhatsApp Business) o Twilio. Actualmente funciona en modo mock (simula el envío). Si el envío falla, el turno igual se genera sin interrumpir el flujo.

---

## 🔐 Autenticación

El sistema usa **sesiones PHP propias** (no el sistema de Auth de Laravel):

```php
// Al hacer login exitoso se guarda en sesión:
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

Los middlewares `AsesorAuth` y `CoordinadorAuth` protegen todas las rutas privadas.

---

## 📊 Generación de códigos de turno

Los códigos se generan de forma secuencial por día y por tipo de atención:

```php
$prefijo  = strtoupper($tipo['prefijo']);          // ej: "G"
$contador = Turno::whereDate('created_at', today())
                 ->where('codigo', 'like', $prefijo . '%')
                 ->count() + 1;
$codigo   = $prefijo . str_pad($contador, 3, '0', STR_PAD_LEFT); // → "G001"
```

Al día siguiente el contador reinicia desde 001.

---

## 📝 Notas técnicas

- **Sin Vite / npm:** Tailwind CSS se carga desde CDN, no hay proceso de build
- **Autenticación propia:** No usa `Laravel Breeze` ni `Sanctum`
- **WhatsApp en mock:** Retorna `true` siempre — reemplazar `enviarMensaje()` en `WhatsappService` para producción
- **Timezone:** Configurar en `config/app.php` según la zona horaria del servidor
- **Sesiones:** Almacenadas en `storage/framework/sessions/`

---

<p align="center">
  Desarrollado con ❤️ para la <strong>Agencia Pública de Empleo del SENA</strong>
</p>
