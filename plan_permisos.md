# 📋 Plan de Implementación — Módulos de Permisos y Comisiones

**Proyecto:** Sistema de Control Escolar PWA (soycuauhtemoc.org)  
**Stack:** Laravel 13 + PHP 8.5 + Tailwind CSS v4 + Alpine.js + Blade + MySQL/MariaDB  
**Estado:** Plan listo para implementar  
**Ubicación:** `/home/drf/proyectos/control_escolar/plan_permisos.md`

---

## 1. Objetivo General

Implementar tres nuevos módulos en el sistema de control escolar:

1. **Permisos de Alumnos** — Registro de permisos de salida/actividad escolar o extraescolar con firma del responsable de la actividad o de la dirección de la escuela.
2. **Permisos de Personal** — Registro de ausencias del personal (horas, un día o varios días) con firma del solicitante y autorización de la dirección de la escuela.
3. **Oficios de Comisión** — Generación de oficios de comisión para personal docente que se traslade a desempeñar una comisión dentro o fuera del plantel, con uno o más miembros del personal y uno o más alumnos a su cargo.

**Regla de oro:** Todo desarrollo debe respetar la **UI actual** (estilo cristal/glassmorphism, paleta institucional azul escolar `#1e3a8a`, tipografía Inter, componentes Blade existentes) y el **objetivo principal del proyecto** (sistema de control escolar para ~80 dispositivos en red local, operación 100% funcional sin internet, clientes Android/iOS, tablets, Chromebooks y PCs con webcam).

---

## 2. Reglas de Ejecución (Frontend y Backend)

1. **No tocar rutas existentes** excepto para agregar las nuevas rutas de los tres módulos.
2. **No modificar controladores existentes** salvo para agregar los nuevos controladores.
3. **No modificar modelos existentes** salvo para agregar relaciones (`permisos()`, `comisiones()`) en `Alumno` y `Personal`.
4. **No tocar lógica PHP existente** dentro de vistas Blade (solo clases Tailwind y estructura HTML nuevas).
5. **Mantener el diseño cristal/glassmorphism** ya implementado: `bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm`.
6. **Mantener los colores institucionales:** azul `#1e3a8a` primario, grises pizarra, acentos verde/rojo.
7. **Mantener autorización por roles** mediante `spatie/laravel-permission` y Gates.
8. **No romper PWA, Service Worker, ni vistas de impresión existentes.**

---

## 3. Arquitectura de Datos

### 3.1 Migraciones a crear

| Tabla | Campos principales |
|-------|-------------------|
| `permisos_alumnos` | `id`, `alumno_id` (FK alumnos), `tipo_permiso` (salida_temporal|actividad_escolar|actividad_extraescolar), `motivo` (text), `fecha_inicio` (date), `fecha_fin` (date nullable), `responsable_actividad` (string), `estado` (pendiente|aprobado|rechazado), `aprobado_por` (FK users nullable), `aprobado_en` (datetime nullable), `creado_por` (FK users), timestamps |
| `permisos_personals` | `id`, `personal_id` (FK personals), `tipo_permiso` (horas|dia|varios_dias), `motivo` (text), `fecha_inicio` (date), `fecha_fin` (date nullable), `firmado_por_solicitante` (boolean), `autorizado_por` (FK users nullable), `autorizado_en` (datetime nullable), `creado_por` (FK users), timestamps |
| `comisiones` | `id`, `titulo` (string), `descripcion` (text), `lugar` (string), `fecha_inicio` (date), `fecha_fin` (date nullable), `estado` (pendiente|aprobado|rechazado), `asignado_por` (FK users), `creado_por` (FK users), timestamps |

---

## 4. Modelos a crear/modificar

| Modelo | Archivo | Relaciones |
|--------|---------|------------|
| `PermisoAlumno` | `app/Models/PermisoAlumno.php` | `belongsTo(Alumno)`, `belongsTo(User, 'responsable_actividad')`, `belongsTo(User, 'aprobado_por')`, `belongsTo(User, 'creado_por')` |
| `PermisoPersonal` | `app/Models/PermisoPersonal.php` | `belongsTo(Personal)`, `belongsTo(User, 'autorizado_por')`, `belongsTo(User, 'creado_por')` |
| `Comision` | `app/Models/Comision.php` | `belongsToMany(Personal)` via `comision_personal`, `belongsToMany(Alumno)` via `comision_alumno`, `belongsTo(User, 'asignado_por')`, `belongsTo(User, 'creado_por')` |

**Relaciones inversas a agregar en modelos existentes:**
- `Alumno::permisos()` → `hasMany(PermisoAlumno)`
- `Personal::permisos()` → `hasMany(PermisoPersonal)`
- `Personal::comisiones()` → `belongsToMany(Comision)` via `comision_personal`

### 4.2 Controladores

| Controlador | Archivo | Métodos |
|-------------|---------|---------|
| `PermisoAlumnoController` | `app/Http/Controllers/PermisoAlumnoController.php` | `index`, `create`, `store`, `show`, `aprobar`, `rechazar` |
| `PermisoPersonalController` | `app/Http/Controllers/PermisoPersonalController.php` | `index`, `create`, `store`, `show`, `aprobar`, `rechazar` |
| `ComisionController` | `app/Http/Controllers/ComisionController.php` | `index`, `create`, `store`, `show`, `generarOficio` (PDF individual por comisionado), `aprobar`, `rechazar` |

**Lógica clave en `store`:**
- Validar datos de entrada.
- Crear registro con `estado = 'pendiente'`.
- Crear entrada en `tabla bitacoras` con `categoria = 'permiso'` o `'comision'`, `entidad_type` y `entidad_id` correspondientes, `origen = 'manual'`, `user_id = auth()->id()`.
- Para comisiones: crear **una entrada de bitácora por cada personal comisionado**.

---
| `comision_personal` | `id`, `comision_id`, `personal_id`, `firmado_comisionado` (boolean), `firmado_en` (datetime nullable), timestamps |
| `comision_alumno` | `id`, `comision_id`, `alumno_id`, timestamps |

---

## 5. Vistas Blade

| Vista | Archivo | Contenido |
|-------|---------|-----------|
| Lista permisos alumnos | `resources/views/permisos-alumnos/index.blade.php` | Tabla con filtros (estado, tipo, fecha), acciones (aprobar/rechazar/ver) |
| Crear permiso alumno | `resources/views/permisos-alumnos/create.blade.php` | Buscador de alumno (AJAX, reutilizar patrón existente), select tipo, fechas inicio/fin, motivo, campo responsable_actividad, checkbox firma |
| Mostrar permiso alumno | `resources/views/permisos-alumnos/show.blade.php` | Detalle completo, botones aprobar/rechazar si está pendiente |
| Lista permisos personal | `resources/views/permisos-personals/index.blade.php` | Tabla con filtros (estado, tipo, fecha), acciones |
| Crear permiso personal | `resources/views/permisos-personals/create.blade.php` | Buscador personal (pre-cargado si viene de `personal.show`), select tipo duración (horas/día/varios días), motivo, checkbox firma solicitante, select director para autorizar |
| Mostrar permiso personal | `resources/views/permisos-personals/show.blade.php` | Detalle, botones aprobar/rechazar |
| Lista comisiones | `resources/views/comisiones/index.blade.php` | Tabla con filtros, botón generar oficio |
| Crear comisión | `resources/views/comisiones/create.blade.php` | Multiselect personal, multiselect alumnos, descripción, lugar, fechas, checkbox "generar varias comisiones a la vez" |
| Mostrar comisión | `resources/views/comisiones/show.blade.php` | Detalle con lista de comisionados y alumnos, botón imprimir oficio PDF |

**Integración en vistas existentes:**
- `alumnos/show.blade.php`: botón "➕ Solicitar Permiso" → `/permisos-alumnos/create?alumno_id={id}`
- `personal/show.blade.php`: botón "➕ Solicitar Permiso" → `/permisos-personals/create?personal_id={id}`

---

## 6. Rutas (`routes/web.php`)

```php
// Permisos Alumnos
Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('permisos-alumnos', PermisoAlumnoController::class);
    Route::post('/permisos-alumnos/{id}/aprobar', [PermisoAlumnoController::class, 'aprobar'])->name('permisos-alumnos.aprobar');
    Route::post('/permisos-alumnos/{id}/rechazar', [PermisoAlumnoController::class, 'rechazar'])->name('permisos-alumnos.rechazar');
});

// Permisos Personal
Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('permisos-personals', PermisoPersonalController::class);
    Route::post('/permisos-personals/{id}/aprobar', [PermisoPersonalController::class, 'aprobar'])->name('permisos-personals.aprobar');
    Route::post('/permisos-personals/{id}/rechazar', [PermisoPersonalController::class, 'rechazar'])->name('permisos-personals.rechazar');
});

// Comisiones
Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('comisiones', ComisionController::class);
    Route::get('/comisiones/{id}/oficio', [ComisionController::class, 'generarOficio'])->name('comisiones.oficio');
    Route::post('/comisiones/{id}/aprobar', [ComisionController::class, 'aprobar'])->name('comisiones.aprobar');
    Route::post('/comisiones/{id}/rechazar', [ComisionController::class, 'rechazar'])->name('comisiones.rechazar');
});
```

---

## 7. Autorización (Gates)

Agregar en AppServiceProvider.boot() o AuthServiceProvider:

```php
Gate::define('crear permiso alumno', fn($u) => $u->hasAnyRole(['Administrador','Director','Administrativo','Docente']));
Gate::define('aprobar permiso alumno', fn($u) => $u->hasAnyRole(['Administrador','Director']));
Gate::define('crear permiso personal', fn($u) => $u->hasAnyRole(['Administrador','Director','Administrativo','Docente']));
Gate::define('aprobar permiso personal', fn($u) => $u->hasAnyRole(['Administrador','Director']));
Gate::define('crear comision', fn($u) => $u->hasAnyRole(['Administrador','Director','Administrativo','Docente']));
Gate::define('aprobar comision', fn($u) => $u->hasAnyRole(['Administrador','Director']));
```

---

## 8. Integración con Bitácora (automática al crear)

Cada vez que se crea un permiso o comisión, automáticamente se crea una entrada en bitacoras:

| Origen | entidad_type | entidad_id | categoria | descripcion ejemplo |
|--------|----------------|--------------|-------------|----------------------|
| Permiso Alumno | App\Models\Alumno | id del alumno | permiso | Permiso de salida: [motivo] - Fecha: [fecha_inicio] a [fecha_fin] |
| Permiso Personal | App\Models\Personal | id del personal | permiso | Permiso de ausencia: [motivo] - Fecha: [fecha_inicio] a [fecha_fin] |
| Comisión (por cada comisionado) | App\Models\Personal | id de cada personal | comision | Comisión: [titulo] - Lugar: [lugar] - Fecha: [fecha_inicio] a [fecha_fin] |

**Importante:** Para comisiones, se crea **una entrada de bitácora por cada personal comisionado**.

---


## 9. Orden de Implementación Sugerido

| Paso | Acción | Archivos |
|------|--------|----------|
| 1 | Crear migraciones | database/migrations/*create_permisos_alumnos_table.php, create_permisos_personals_table.php, create_comisiones_table.php, create_comision_personal_table.php, create_comision_alumno_table.php |
| 2 | Crear modelos | app/Models/PermisoAlumno.php, app/Models/PermisoPersonal.php, app/Models/Comision.php |
| 3 | Agregar relaciones en modelos existentes | app/Models/Alumno.php, app/Models/Personal.php |
| 4 | Crear controladores | app/Http/Controllers/PermisoAlumnoController.php, app/Http/Controllers/PermisoPersonalController.php, app/Http/Controllers/ComisionController.php |
| 5 | Agregar rutas | routes/web.php |
| 6 | Crear vistas | resources/views/permisos-alumnos/, resources/views/permisos-personals/, resources/views/comisiones/ |
| 7 | Integrar botones en vistas existentes | resources/views/alumnos/show.blade.php, resources/views/personal/show.blade.php |
| 8 | Agregar Gates | app/Providers/AppServiceProvider.php |
| 9 | Pruebas y ajustes | Todas las vistas y rutas |

---

## 10. Observaciones y Limitaciones Conocidas

| Problema | Estado | Solución |
|----------|--------|----------|
| Cámara de escáner QR no funciona en HTTP sobre IP de red local | Pendiente | Requiere HTTPS (Cloudflare DNS-01 Fase 6) o http://localhost para pruebas |
| Instalación PWA (prompt Instalar app) no aparece en navegador local | Pendiente | Requiere dominio con SSL activo |
| Algunos enlaces en menú están en desarrollo (Permisos de Alumnos, Permisos de Personal, Oficios de Comisión) | En desarrollo | Este plan cubre su implementación |
| No hay firmas digitales en pantalla | Pendiente | Excluido por decisión de diseño (Fase 5 exclusiones) |
| No hay módulo de asistencia escolar | Futuro | En lista de módulos sugeridos |
| No hay API REST | Futuro | En lista de módulos sugeridos (baja prioridad) |

---

## 11. Reglas de Ejecución (Agente Cline)

1. Trabajar estrictamente una fase a la vez. No avanzar sin confirmación explícita del usuario.
2. Preservar código: Antes de editar vistas Blade, revisar resources/views/layouts/ y las rutas existentes en routes/web.php para mantener coherencia con el diseño actual.
3. Control de terminal: Evitar comandos interactivos o de larga duración en la terminal integrada. Si se requieren comandos de artisan o composer, indicarlos claramente al usuario si la terminal tarda más de 10 segundos.
4. Entorno objetivo: Servidor local Ubuntu Server (operación 100% funcional sin internet), servidor web Caddy con SSL real (soycuauhtemoc.org vía Cloudflare DNS-01), PHP-FPM y MySQL/MariaDB.
5. Clientes: ~80 dispositivos en red local (celulares Android/iOS, tablets, Chromebooks y PCs con webcam).
6. **No tocar rutas existentes** excepto para agregar las nuevas rutas de los tres módulos.
7. **No modificar controladores existentes** salvo para agregar los nuevos controladores.
8. **No modificar modelos existentes** salvo para agregar relaciones (permisos(), comisiones()) en Alumno y Personal.
9. **No tocar lógica PHP existente** dentro de vistas Blade (solo clases Tailwind y estructura HTML nuevas).
10. **Mantener el diseño cristal/glassmorphism** ya implementado: bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm.
11. **Mantener los colores institucionales:** azul #1e3a8a primario, grises pizarra, acentos verde/rojo.
12. **Mantener autorización por roles** mediante spatie/laravel-permission y Gates.
13. **No romper PWA, Service Worker, ni vistas de impresión existentes.

---

## 12. Historial de Cambios Recientes

| Fecha | Cambio | Archivos |
|-------|--------|----------|
| Fase 1-4 | Implementación completa de módulos: alumnos, tutores, personal, bitácora, listados, ciclos, configuración, evaluaciones, credenciales, constancias, captura de fotos | Todos los módulos principales |
| Fase 5 | Escáner QR y modo kiosco (rutas, controlador, modelo, vistas) | escaneo/, EscaneoController.php, Escaneo.php, migración escaneos |
| Rediseño UI | Estilo cristal/glassmorphism, sidebar izquierdo, fuente Inter, fondo institucional, botones unificados | tailwind.config.js, app.css, app.blade.php, navigation.blade.php, todos los componentes y vistas Blade |
| Documentación | README.md, plan_pwa_escolar.md, plan_UI.md, estructura.md | Documentación del proyecto |

---

## 13. Soporte y Contacto

**Proyecto:** Sistema de Control Escolar - Escuela Primaria Cuauhtémoc
**Dominio:** soycuauhtemoc.org
**Correo técnico/admin:** sistemas@soycuauhtemoc.org
**Correo SMTP del sistema:** notificaciones@soycuauhtemoc.org (Zoho Mail SMTP)
**Autor:** Ogeidotrebla27
**Repositorio:** https://github.com/Ogeidotrebla27/control-escolar-laravel

---

**Nota:** Este documento sirve como referencia para agentes de IA y desarrolladores que trabajen en el proyecto. Siempre verificar el estado actual de los archivos antes de hacer cambios, ya que el código puede haber evolucionado desde la última actualización de este documento.
