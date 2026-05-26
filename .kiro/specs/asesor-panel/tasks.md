# Plan de Implementación: Panel del Asesor (asesor-panel)

## Overview

Implementación incremental del panel del asesor en Laravel 11 con Tailwind CSS CDN. El trabajo se divide en: corrección de base de datos, registro de rutas, construcción de la vista con sus tres estados, modal de pausa, cronómetro JS y pruebas de propiedades.

## Tasks

- [x] 1. Corregir migración de asesor_sesiones
  - [x] 1.1 Crear migración correctiva `add_fields_to_asesor_sesiones_table`
    - Crear archivo de migración con `Schema::table('asesor_sesiones', ...)` que agrega los campos faltantes usando `Schema::hasColumn` como guardia
    - Campos a agregar: `asesor_id`, `ventanilla_id`, `turno` (enum manana|tarde), `estado` (enum activo|cerrado, default activo), `inicio_sesion`, `fin_sesion` (nullable)
    - _Requirements: CU-05.3_

  - [ ]* 1.2 Escribir prueba de propiedad para unicidad de sesión activa
    - **Property 6: Sesión activa es única por módulo y turno de jornada**
    - Generar múltiples intentos de login en el mismo `ventanilla_id` + `turno`, verificar que solo existe una fila con `estado = activo`
    - **Validates: Requirements CU-05.3**

- [x] 2. Registrar rutas faltantes en routes/web.php
  - [x] 2.1 Agregar las 6 rutas POST dentro del grupo `middleware('asesor.auth')`
    - `POST /asesor/turno/aceptar` → `PanelController@aceptarTurno`
    - `POST /asesor/turno/{id}/iniciar` → `PanelController@iniciarAtencion`
    - `POST /asesor/turno/{id}/finalizar` → `PanelController@finalizarAtencion`
    - `POST /asesor/turno/{id}/no-presentado` → `PanelController@noPresentado`
    - `POST /asesor/pausar` → `PanelController@pausar`
    - `POST /asesor/reanudar` → `PanelController@reanudar`
    - _Requirements: CU-06.1, CU-06.3, CU-07.1, CU-08.1, CU-09.1, CU-09.3_

- [x] 3. Construir vista panel.blade.php — estado disponible
  - [x] 3.1 Crear `resources/views/asesor/panel.blade.php` con layout base
    - Incluir Tailwind CSS CDN en `<head>`
    - Barra superior verde (#39A900) con nombre del asesor, módulo/ventanilla y turno de jornada
    - Estructura de tres secciones: barra superior, área central, pie de página
    - _Requirements: CU-06.1_

  - [x] 3.2 Implementar sección de estado disponible
    - Tarjeta central con botón grande "Aceptar turno" (form POST a `/asesor/turno/aceptar`)
    - Contador de turnos en espera (`$cola->count()`)
    - Lista de cola de espera: código + tipo de población para cada turno
    - Botón "Pausar" en esquina inferior izquierda que abre el modal
    - Condicional Blade: mostrar esta sección solo si `$asesor->ase_estado === 'disponible'`
    - _Requirements: CU-06.1, CU-09.1_

- [x] 4. Construir estado ocupado y cronómetro
  - [x] 4.1 Implementar sección de estado ocupado (turno llamado / en atención)
    - Tarjeta de turno actual: código grande, tipo de población, hora de llamado
    - Sub-estado `llamado`: botón "Iniciar atención" (POST `/{id}/iniciar`) + botón "No se presentó" (POST `/{id}/no-presentado`)
    - Sub-estado `atendido`: botón "Finalizar atención" (POST `/{id}/finalizar`)
    - Cola de espera visible en segundo plano (tamaño reducido)
    - Condicional Blade: mostrar si `$asesor->ase_estado === 'ocupado'`
    - _Requirements: CU-06.2, CU-06.3, CU-07.1, CU-08.1_

  - [x] 4.2 Agregar cronómetro JavaScript
    - Leer timestamp de inicio desde atributo `data-inicio` en el HTML (valor PHP: `$turnoActual->inicio_atencion ?? $turnoActual->llamado_at`)
    - Calcular diferencia con `Date.now()` y actualizar un elemento `<span id="cronometro">` cada segundo con `setInterval`
    - Formato de salida: `MM:SS` o `HH:MM:SS` según duración
    - _Requirements: CU-07.1, CU-08.1_

  - [ ]* 4.3 Escribir prueba de propiedad para duración calculada
    - **Property 3: Duración calculada es consistente con timestamps**
    - Generar pares aleatorios `inicio_atencion` < `fin_atencion`, llamar `finalizarAtencion`, verificar que `duracion_segundos === fin - inicio`
    - **Validates: Requirements CU-08.2**

- [x] 5. Construir estado en pausa y modal de pausa
  - [x] 5.1 Implementar sección de estado inactivo (en pausa)
    - Overlay o tarjeta de pausa con motivo activo y cronómetro de pausa (mismo mecanismo JS, data-inicio desde `$pausaActiva->inicio_pausa`)
    - Botón grande "Reanudar" (form POST a `/asesor/reanudar`)
    - Cola de espera visible en segundo plano
    - Condicional Blade: mostrar si `$asesor->ase_estado === 'inactivo'`
    - _Requirements: CU-09.3_

  - [x] 5.2 Implementar modal de pausa
    - Modal oculto por defecto (`class="hidden"`) con toggle JS puro (`classList.toggle('hidden')`)
    - Tres botones de selección de motivo: 🚻 Baño / ☕ Descanso / 📝 Otro (input radio o botones que setean un hidden input)
    - Campo `motivo_detalle` (textarea) visible solo cuando motivo = "otro" (toggle JS)
    - Botón "Confirmar pausa" que hace submit del form POST a `/asesor/pausar`
    - _Requirements: CU-09.1, CU-09.2_

  - [ ]* 5.3 Escribir prueba de propiedad para unicidad de pausa activa
    - **Property 4: Pausa activa es única por asesor**
    - Ejecutar múltiples llamadas a `pausar` sin `reanudar` entre ellas, verificar que solo existe una fila con `fin_pausa = null` por asesor
    - **Validates: Requirements CU-09.1**

  - [ ]* 5.4 Escribir prueba de propiedad para reanudar
    - **Property 5: Reanudar cierra la pausa activa**
    - Generar asesor con pausa activa, ejecutar `reanudar`, verificar `fin_pausa` no null y `ase_estado = disponible`
    - **Validates: Requirements CU-09.3**

- [x] 6. Checkpoint — Verificar estados visuales y rutas
  - Ensure all tests pass, ask the user if questions arise.

- [x] 7. Agregar polling de actualización automática
  - [x] 7.1 Implementar polling JS en la vista
    - Agregar `setInterval` al final del script: si `hayTurnoActivo === false`, ejecutar `window.location.reload()` cada 15 segundos
    - Definir `hayTurnoActivo` como variable JS inicializada desde PHP: `const hayTurnoActivo = {{ $turnoActual ? 'true' : 'false' }};`
    - _Requirements: CU-06.1_

- [x] 8. Actualizar DatabaseSeeder para incluir AsesorSeeder
  - [x] 8.1 Registrar `AsesorSeeder` en `DatabaseSeeder::run()`
    - Agregar `$this->call(AsesorSeeder::class)` en el método `run()` de `database/seeders/DatabaseSeeder.php`
    - Verificar que `AsesorSeeder` existe; si no, crearlo con al menos un asesor de prueba con credenciales conocidas
    - _Requirements: CU-05.1_

- [ ] 9. Pruebas de propiedades de corrección
  - [ ]* 9.1 Escribir prueba de propiedad para aceptar turno FIFO
    - **Property 1: Aceptar turno asigna el turno más antiguo**
    - Generar N turnos en espera con IDs aleatorios, llamar `aceptarTurno`, verificar que el turno asignado tiene el `id` mínimo y estado `llamado`
    - **Validates: Requirements CU-06.1, CU-06.2**

  - [ ]* 9.2 Escribir prueba de propiedad para transiciones de estado del asesor
    - **Property 2: Transición de estado del asesor es consistente con la acción**
    - Generar asesores en estados aleatorios válidos, ejecutar cada acción (aceptar/finalizar/pausar/reanudar/noPresentado), verificar que el estado resultante coincide con la máquina de estados definida
    - **Validates: Requirements CU-06.1, CU-07.1, CU-08.1, CU-09.1, CU-09.3**

  - [ ]* 9.3 Escribir prueba de propiedad para turno no presentado
    - **Property 7: Turno no presentado libera al asesor**
    - Generar turno en estado `llamado` asignado a un asesor, ejecutar `noPresentado`, verificar turno `cancelado` con `no_presentado_at` registrado y asesor en estado `disponible`
    - **Validates: Requirements CU-06.3**

- [x] 10. Checkpoint final — Ensure all tests pass, ask the user if questions arise.

## Notes

- Las tareas marcadas con `*` son opcionales y pueden omitirse para un MVP más rápido
- El PanelController y AuthController ya están implementados; no modificarlos salvo que las rutas revelen un bug
- Tailwind se carga vía CDN, no requiere compilación
- Las pruebas de propiedades asumen PHPUnit (incluido en Laravel) con datos generados mediante Faker; mínimo 100 iteraciones por propiedad
- El cronómetro JS es puramente del lado del cliente; no requiere endpoint adicional
