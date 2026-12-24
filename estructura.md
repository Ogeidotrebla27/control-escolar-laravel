# 📐 Estructura del Proyecto — Sistema de Control Escolar

**Proyecto:** Sistema de Control Escolar PWA (soycuauhtemoc.org)  
**Stack:** Laravel 13 + PHP 8.5 + Tailwind CSS v4 + Alpine.js + Blade + MySQL/MariaDB  
**Enfoque:** Escuela primaria con ~80 dispositivos (celulares, tablets, Chromebooks, PCs) en red local  
**Ubicación:** `/home/drf/proyectos/control_escolar/`

---

## 1. Visión General

El sistema gestiona la administración escolar completa: alumnos, tutores, personal docente/administrativo, bitácora de eventos, calificaciones (kardex), listados, ciclos escolares, credenciales con QR, constancias, captura de fotografías infantiles, escáner QR para control de acceso, y configuración institucional.

Está diseñado como una PWA (Progressive Web App) para funcionar en red local sin depender de internet constante, con instalación como aplicación standalone en dispositivos móviles.

---

## 2. Stack Tecnológico

| Capa | Tecnología | Versión | Uso |
|------|-----------|---------|-----|
| Backend | PHP | 8.5 | Lógica del servidor |
| Framework | Laravel | 13 | MVC, rutas, controladores, ORM |
| Frontend | Tailwind CSS | v4 | Estilos utilitarios |
| Interactividad | Alpine.js | 3.x | Reactividad en vistas Blade |
| Motor de Vistas | Blade | — | Templates PHP |
| Base de Datos | MySQL / MariaDB | 8.0+ / 10.6+ | Almacenamiento relacional |
| Autenticación | Laravel Breeze | — | Login, registro, perfil |
| Roles/Permisos | Spatie Laravel Permission | ^8.3 | RBAC (roles y permisos granulares) |
| PDF | barryvdh/laravel-dompdf | ^3.1 | Generación de credenciales y constancias |
| QR | chillerlan/php-qrcode | ^6.0 | Códigos QR en credenciales |
| Escáner QR | html5-qrcode | — | Lectura de credenciales por cámara |
| PWA | Service Worker + manifest.json | — | Instalación como app, caché, offline |
| Formateo | Laravel Pint | — | Formateo de código PHP |

---

## 3. Estructura de Directorios

```
control_escolar/
├── app/
│   ├── Console/Commands/          # Comandos Artisan personalizados
│   ├── Exports/                   # Exportaciones (Excel, etc.)
│   ├── Helpers/                   # Helpers globales (ConfiguracionHelper)
│   ├── Http/
│   │   ├── Controllers/           # Controladores por módulo
│   │   ├── Auth/                  # Controladores de autenticación (Breeze)
│   │   └── Middleware/            # Middlewares personalizados
│   ├── Models/                    # Modelos Eloquent (Alumno, Personal, Tutor, etc.)
│   ├── Observers/                 # Observadores de auditoría automática
│   ├── Policies/                  # Políticas de autorización
│   ├── Providers/                 # Proveedores de servicios (AppServiceProvider)
│   ├── Services/                  # Servicios de lógica de negocio
│   └── View/Components/           # Componentes Blade reutilizables
├── database/
│   ├── migrations/                # Migraciones de base de datos
│   ├── seeders/                   # Seeders de datos iniciales
│   └── factories/                 # Factories para testing
├── resources/
│   ├── css/
│   │   └── app.css                # CSS personalizado y variables @theme
│   ├── js/
│   │   └── app.js                 # Inicialización de Alpine.js
│   ├── views/
│   │   ├── layouts/               # Layouts (app, guest, navigation)
│   │   ├── auth/                  # Vistas de autenticación (login, register)
│   │   ├── alumnos/               # CRUD y vistas de alumnos
│   │   ├── personal/              # CRUD y vistas de personal
│   │   ├── tutores/               # CRUD y vistas de tutores
│   │   ├── bitacoras/             # Vistas de bitácora escolar
│   │   ├── credenciales/          # Vistas de credenciales y constancias (impresión)
│   │   ├── escaneo/               # Vistas de escáner QR
│   │   ├── evaluations/           # Vistas de calificaciones/kardex
│   │   ├── listados/              # Vistas de listados e impresión
│   │   ├── configuracion/         # Configuración institucional
│   │   ├── school_cycles/         # Gestión de ciclos escolares
│   │   ├── components/            # Componentes Blade reutilizables
│   │   └── dashboard.blade.php    # Panel principal
│   └── lang/                      # Archivos de idioma
├── public/
│   ├── js/html5-qrcode.min.js     # Librería de escáner QR (servida localmente)
│   ├── sw.js                      # Service Worker (PWA)
│   ├── manifest.json              # Manifiesto PWA
│   ├── icon-192x192.png           # Icono PWA
│   ├── icon-512x512.png           # Icono PWA
│   ├── storage -> storage/app/public # Enlace simbólico archivos públicos
│   └── uploads/                   # Archivos subidos (evidencias bitácora, etc.)
├── routes/
│   ├── web.php                    # Rutas principales (web)
│   └── auth.php                   # Rutas de autenticación (Breeze)
├── tests/                         # Pruebas automatizadas (PHPUnit)
├── config/                        # Archivos de configuración
├── database/migrations/           # Migraciones (orden cronológico)
├── plan_pwa_escolar.md            # Plan maestro de fases del proyecto
├── plan_UI.md                     # Plan de rediseño UI
├── estructura.md                  # Este archivo (estructura del proyecto)
├── INSTALACION.md                 # Guía de instalación en servidor Ubuntu
├── README.md                      # Documentación principal
├── composer.json                  # Dependencias PHP
├── package.json                   # Dependencias Node.js
├── vite.config.js                 # Configuración de Vite (compilación assets)
├── tailwind.config.js             # Configuración de Tailwind CSS v4
└── phpunit.xml                    # Configuración de pruebas
```


---

## 4. Módulos Principales

Cada módulo sigue el patrón: Controlador → Modelo → Vistas (index, create, edit, show) → Rutas.

### 4.1 Autenticación (Breeze)
**Archivos:** `routes/auth.php`, `app/Http/Controllers/Auth/`, `resources/views/auth/`, `resources/views/layouts/guest.blade.php`

- **Funcionalidad:** Login, registro, perfil, forgot password, verificación de email
- **Vistas:** `login.blade.php`, `register.blade.php`, `passwords/*`, `verification/*`
- **Layout:** `resources/views/layouts/guest.blade.php` (sin sidebar, diseño centrado)
- **Nota:** Rediseñado con estilo cristal, fondo institucional, botones `bg-blue-900`

### 4.2 Alumnos
**Archivos:** `resources/views/alumnos/`, `app/Http/Controllers/AlumnoController.php`, `app/Models/Alumno.php`, `app/Observers/AlumnoObserver.php`

- **Rutas principales:** `/alumnos`, `/alumnos/create`, `/alumnos/{id}`, `/alumnos/{id}/edit`, `/alumnos/{id}/print`, `/alumnos/{id}/comprobante`, `/alumnos/{id}/foto` (POST), `/alumnos/{id}/baja` (GET/POST), `/alumnos/{id}/reactivar` (POST)
- **Vistas:**
  - `index.blade.php` — Listado con filtros (grado, grupo, estatus, búsqueda), tarjetas de estadísticas, tabla con acciones
  - `create.blade.php` — Formulario completo con sección de tutores vinculados (buscador AJAX + modal crear tutor nuevo), cámara de fotografía, datos personales/escolares/médicos/contacto emergente
  - `edit.blade.php` — Edición de todos los campos + captura de fotografía infantil
  - `show.blade.php` — Ficha completa con foto, datos personales, escolares, médicos, contacto de emergencia, tutores vinculados, bitácora, botones de impresión (ficha simple/completa/historial, comprobante)
- **Observador:** `AlumnoObserver` audita `created`, `updated`, `deleted`, `restored`
- **Relaciones:** `tutores()` (many-to-many), `tutorResponsable()`, `bitacoras()`, `foto()` (polimórfica), `user()`, `bajaAutorizador()`

### 4.3 Tutores
**Archivos:** `resources/views/tutores/`, `app/Http/Controllers/TutorController.php`, `app/Models/Tutor.php`, `app/Observers/TutorObserver.php`

- **Rutas principales:** `/tutores`, `/tutores/create`, `/tutores/{id}`, `/tutores/{id}/edit`
- **Vistas:** `index.blade.php` (listado con filtros y estadísticas), `create.blade.php`, `edit.blade.php`, `show.blade.php` (ficha con alumnos vinculados)
- **Relaciones:** `alumnos()` (many-to-many a través de `alumno_tutor`)

### 4.4 Personal (Docentes y Administrativos)
**Archivos:** `resources/views/personal/`, `app/Http/Controllers/PersonalController.php`, `app/Models/Personal.php`, `app/Observers/PersonalObserver.php`

- **Rutas principales:** `/personal`, `/personal/create`, `/personal/{id}`, `/personal/{id}/edit`, `/personal/{id}/print`, `/personal/{id}/foto` (POST)
- **Vistas:** `index.blade.php`, `create.blade.php`, `edit.blade.php` (con captura de fotografía), `show.blade.php` (ficha con datos laborales, usuario del sistema, bitácora)
- **Campos especiales:** RFC, clave presupuestal, función, sostenimiento, tipo de plaza, fechas de ingreso, CURP
- **Observador:** `PersonalObserver` para auditoría automática

---

### 4.5 Bitácora Escolar
**Archivos:** `resources/views/bitacoras/`, `app/Http/Controllers/BitacoraController.php`, `app/Models/Bitacora.php`

- **Rutas principales:** `/bitacoras`, `/bitacoras/create`, `/bitacoras/{id}`, `/bitacoras/{id}/show`
- **Vistas:** `index.blade.php` (listado con filtros por categoría/origen/tipo), `create.blade.php` (formulario con buscador de entidad: alumno/personal/tutor/escuela), `show.blade.php` (formato carta optimizado para impresión con 4 firmas)
- **Categorías:** conducta, felicitación, participación, atencion_padres, logro, auditoria_sistema, infraestructura
- **Origen:** manual vs auto (observers)
- **Relación:** Polimórfica (`entidad_type`, `entidad_id`) hacia Alumno, Personal, Tutor o Escuela

### 4.6 Listados e Impresión
**Archivos:** `resources/views/listados/`, `app/Http/Controllers/ListadoController.php`

- **Vistas:**
  - `index.blade.php` — Selector de grado/grupo, botones de exportación (ver/imprimir, PDF, Excel), tabla de asistencia por grupo
  - `tutores_index.blade.php` — Listado por grupo y listado general de tutores con filtros
- **Funcionalidad:** Generación de listados para juntas escolares, exportación a Excel, impresión en formato carta

### 4.7 Ciclos Escolares
**Archivos:** `resources/views/school_cycles/`, `app/Http/Controllers/SchoolCycleController.php`, `app/Models/SchoolCycle.php`

- **Rutas:** `/ciclos-escolares`, `/ciclos-escolares/create`, `/ciclos-escolares/{id}/editar`, `/ciclos-escolares/{ciclo}/activar`
- **Funcionalidad:** CRUD de ciclos escolares, solo uno activo a la vez (asegurado por el modelo)
- **Vistas:** `index.blade.php`, `create.blade.php`, `edit.blade.php`

### 4.8 Configuración de la Escuela
**Archivos:** `resources/views/configuracion/`, `app/Http/Controllers/ConfiguracionController.php`, `app/Models/Configuracion.php`

- **Rutas:** `/configuracion` (GET y PUT, solo rol Administrador)
- **Campos:** nombre_escuela, CCT, zona_escolar, sector_educativo, dirección, teléfono, email, lema, logo, director_nombre, director_cedula, supervisor_nombre, jefe_sector_nombre, crede_oficina, ciclo_inicio, ciclo_fin, ciclo_actual, remitente_nombre, remitente_cargo, firma_director, sello_escuela
- **Modelo:** Incluye método estático `getConfig()` y helper para ciclo actual

### 4.9 Evaluaciones y Calificaciones (Kardex)
**Archivos:** `resources/views/evaluations/`, `app/Http/Controllers/EvaluationController.php`, `app/Models/Grade.php`, `app/Models/FormativeField.php`, `app/Models/SchoolCycle.php`

- **Rutas:** `/evaluaciones`, `/evaluaciones/matriz`, `/evaluaciones/kardex/{alumno}`, `/evaluaciones/kardex/{alumno}/pdf`
- **Vistas:**
  - `index.blade.php` — Selector de ciclo/grado/grupo/periodo, botón "Ir a Sábana de Captura", tabla de grupos disponibles
  - `matrix.blade.php` — Sábana de captura de calificaciones (matriz alumnos × campos formativos × periodos), validación de notas 5.0-10.0
  - `kardex.blade.php` — Kardex individual del alumno por ciclo, PDF para impresión
- **Observador:** `GradeObserver` para auditoría de cambios en calificaciones
- **Modelo Grade:** Relacionado con Alumno mediante `student_id`

---

### 4.10 Escáner QR y Modo Kiosco (Fase 5)
**Archivos:** `resources/views/escaneo/`, `app/Http/Controllers/EscaneoController.php`, `app/Models/Escaneo.php`, `database/migrations/...create_escaneos_table.php`, `public/js/html5-qrcode.min.js`

- **Rutas:** `/escaner` (GET), `/escaner/registrar` (POST), `/escaner/bitacora` (GET)
- **Vistas:**
  - `index.blade.php` — Escáner con cámara (`html5-qrcode`), modo kiosco (`?kiosco=1`), modo normal con resultado, modo kiosco con pantalla completa y mensajes grandes
  - `bitacora.blade.php` — Listado de escaneos con filtros (fecha, tipo evento, búsqueda), paginación, enlaces a fichas de alumno/personal
- **Controlador:** `index()`, `registrar()` (valida token, busca alumno/personal, registra en tabla escaneos, devuelve JSON), `bitacora()` (listado con filtros)
- **Modelo:** `Escaneo` con relaciones a `Alumno` y `Personal`, campos `tipo_evento` (entrada/salida/biblioteca/control), `token_valido`, `ip_origen`, `dispositivo`
- **Autorización:** Gate `ver escaneo` para roles Administrador, Director, Administrativo, Docente
- **Resultado:** Redirige a `/validar/{token}` (vista pública de Fase 4)
- **⚠️ Limitación:** Cámara requiere HTTPS (navegadores bloquean `getUserMedia()` en HTTP sobre IP de red local). Funciona en `https://` o `http://localhost`

### 4.11 Credenciales, Constancias y Validación QR (Fase 4)
**Archivos:** `resources/views/credenciales/`, `app/Http/Controllers/CredencialController.php`

- **Vistas de impresión (web):**
  - `credencial_alumno_print.blade.php` — Credencial CR80 frente/reverso con foto, datos, QR, firma director
  - `credencial_personal_print.blade.php` — Credencial trabajador CR80
  - `constancia_estudios_alumno_print.blade.php` — Constancia de estudios con foto, firma director, talón desprendible
  - `constancia_laboral_personal_print.blade.php` — Constancia laboral con fechas de ingreso, firma director
  - `validar.blade.php` — Vista pública `/validar/{token}` para verificar credenciales por QR (sin autenticación)
- **Controlador:** `validar()` (público), `credencialAlumnoPrint()`, `credencialAlumnoPdf()`, `constanciaEstudiosAlumnoPrint()`, `credencialPersonalPrint()`, `credencialPersonalPdf()`, `constanciaLaboralPersonalPrint()`, `constanciaLaboralPersonalPdf()`
- **Métodos auxiliares:** `generarQrSvg()` (SVG base64 para DomPDF), `getImageDataUri()` (imágenes embebidas), `getFotoDataUri()` (foto de entidad), `getVigenciaDate()` (31/08 del ciclo actual)

---

---

## 5. Componentes Blade Reutilizables

Ubicación: `resources/views/components/`

| Componente | Uso |
|------------|-----|
| `nav-link.blade.php` | Enlace de navegación con estado activo (estilo cristal) |
| `responsive-nav-link.blade.php` | Enlace de navegación para menú móvil |
| `dropdown.blade.php` | Menú desplegable con fondo cristal translúcido |
| `dropdown-link.blade.php` | Enlace dentro de dropdown |
| `breadcrumbs.blade.php` | Migas de pan con estilos slate |
| `modal.blade.php` | Modal con animaciones Alpine.js (x-transition) |
| `primary-button.blade.php` | Botón primario `bg-blue-900 text-white` |
| `secondary-button.blade.php` | Botón secundario `bg-slate-100 text-slate-700` |
| `danger-button.blade.php` | Botón de peligro `bg-red-100 text-red-700` |
| `text-input.blade.php` | Input con borde slate-300 y focus en azul-500 |
| `spinner.blade.php` | Indicador de carga (spinner SVG) |
| `application-logo.blade.php` | Logo de la escuela |
| `danger-button.blade.php` | Botón de acción peligrosa |
| `input-error.blade.php` | Muestra errores de validación |
| `input-label.blade.php` | Etiqueta de input |
| `text-input.blade.php` | Campo de texto estandarizado |
| `auth-session-status.blade.php` | Estado de sesión en auth |
| `camera-capture.blade.php` | Componente de cámara con `getUserMedia()`, guía 3:4, canvas 450x600px JPEG 80% |

---

## 6. Sistema de Autorización (Spatie Laravel Permission)

**Roles definidos:**
- **Administrador:** Acceso total (todas las rutas, incluida configuración y ciclos)
- **Director:** Gestión completa escolar (casi todo excepto configuración de sistema y ciclos)
- **Docente:** Bitácora, listados, consulta de alumnos, calificaciones, escáner QR
- **Administrativo:** Alumnos, tutores, listados, escáner QR
- **PAAE:** Personal de apoyo administrativo educativo (acceso limitado, sin estadísticas académicas)

**Permisos definidos (37):**
- `ver alumnos`, `crear alumnos`, `editar alumnos`, `eliminar alumnos`
- `ver tutores`, `crear tutores`, `editar tutores`, `eliminar tutores`
- `ver personal`, `crear personal`, `editar personal`, `eliminar personal`
- `ver bitacora`, `crear bitacora`, `editar bitacora`, `eliminar bitacora`
- `ver calificaciones`, `crear calificaciones`, `editar calificaciones`
- `ver escaneo` (Gate definido en AppServiceProvider)
- `ver reportes`
- Y otros específicos por módulo

**Implementación:** `Gate::define('ver escaneo', ...)` en `AppServiceProvider::boot()`, uso de middleware `role:` y `can:`, directivas Blade `@can`, `@role`, `@canany`

---

---

## 7. Base de Datos — Tablas Principales

| Tabla | Descripción | Campos Clave |
|-------|-------------|--------------|
| `users` | Usuarios del sistema (login) | id, name, email, password, email_verified_at |
| `alumnos` | Alumnos | id, nombre, apellidos, curp, matricula, grado, grupo, turno, estatus, fecha_nacimiento, lugar_nacimiento, sexo, nacionalidad, alergias, enfermedades_cronicas, medicamentos, seguro_medico, contacto_emergencia_*, observaciones, foto, token_validacion, user_id, fechas (soft delete) |
| `tutores` | Tutores de alumnos | id, nombre, apellidos, curp, telefono, email, direccion, ocupacion, lugar_trabajo |
| `alumno_tutor` | Pivote alumno-tutor | alumno_id, tutor_id, tipo_relacion, es_responsable, vive_con_alumno, timestamps |
| `personals` | Personal docente/admin | id, user_id, nombre, apellidos, curp, rfc, funcion, clave_presupuestal, sostenimiento, fechas_ingreso_*, estatus, tipo_plaza, turno, observaciones, token_validacion, created_by, updated_by |
| `configuracions` | Datos institucionales | id, nombre_escuela, clave_centro_trabajo, zona_escolar, sector_educativo, direccion, telefono, email, lema, logo, director_nombre, director_cedula, supervisor_nombre, jefe_sector_nombre, crede_oficina, ciclo_inicio, ciclo_fin, ciclo_actual, remitente_*, firma_director, sello_escuela |
| `school_cycles` | Ciclos escolares | id, nombre, activo, fecha_inicio, fecha_fin |
| `bitacoras` | Bitácora de eventos | id, entidad_type, entidad_id, categoria, descripcion, archivo_evidencia, categoria, origen (manual/auto), user_id, timestamps |
| `baja_solicituds` | Solicitudes de baja | id, alumno_id, tipo_baja, motivo_baja, estado, archivo_evidencia, notificar_padres, timestamps |
| `escaneos` | Registro de escaneos QR | id, alumno_id, personal_id, tipo_evento, token_valido, ip_origen, dispositivo, timestamps |
| `fotos` | Fotos polimórficas | id, fotografiable_type, fotografiable_id, ruta, url, timestamps |
| `grades` | Calificaciones | id, student_id, formative_field_id, school_cycle_id, period, score, observations, timestamps |
| `formative_fields` | Campos formativos | id, nombre, nombre_corto, clave, descripcion |
| `grades` relation | Alumno → Grade (student_id) |

---

---

## 8. Convenciones de Código

### 8.1 Nomenclatura
- **Modelos:** PascalCase singular (`Alumno`, `Personal`, `Tutor`, `Escaneo`)
- **Tablas:** snake_case plural (`alumnos`, `personals`, `tutores`, `escaneos`)
- **Controladores:** PascalCase + `Controller` (`AlumnoController`, `EscaneoController`)
- **Vistas:** snake_case, estructura por módulo (`alumnos/index.blade.php`)
- **Rutas:** kebab-case en URLs, snake_case en nombres de ruta (`alumnos.index`, `escaner.registrar`)
- **Variables:** camelCase en PHP, snake_case en campos de BD
- **Gates:** minúsculas con espacios (`ver escaneo`, `ver alumnos`)

### 8.2 Patrón de Vistas Blade
- Todas las vistas autenticadas usan `<x-app-layout>`
- `<x-slot name="header">` para título y breadcrumbs
- `<x-breadcrumbs :items="[...]">` para navegación de breadcrumbs
- Botones primarios: `bg-blue-900 hover:bg-blue-800 text-white px-6 py-2.5 rounded-xl font-medium transition active:scale-95`
- Botones secundarios/cancelar: `bg-slate-100 hover:bg-slate-200 text-slate-700 px-6 py-2.5 rounded-xl font-medium transition active:scale-95`
- Inputs: `border border-slate-300 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition`
- Labels: `block text-sm font-medium text-slate-700 mb-1`
- Tarjetas cristal: `bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm p-5`

### 8.3 Formato de Código
- Usar `vendor/bin/pint --dirty --format agent` para formatear PHP
- Curly braces obligatorios en todas las estructuras de control
- Constructor property promotion en PHP 8
- Return type declarations y type hints en todos los métodos
- PHPDoc para métodos complejos, comentarios inline solo para lógica excepcional

### 8.4 Autorización en Vistas
```blade
@can('ver alumnos') || @hasAnyRole(['Administrador', 'Director', 'Administrativo'])
@can('ver calificaciones')
@role('Administrador')
```

---

---

## 9. Instalación y Despliegue

### 9.1 Desarrollo Local
```bash
# 1. Clonar repositorio
git clone https://github.com/Ogeidotrebla27/control-escolar-laravel.git
cd control-escolar-laravel

# 2. Dependencias PHP
composer install --no-dev --optimize-autoloader

# 3. Dependencias Frontend
npm install

# 4. Configurar entorno
cp .env.example .env
php artisan key:generate

# 5. Editar .env con datos de BD y APP_URL

# 6. Base de datos
mysql -u root -p -e "CREATE DATABASE control_escolar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
php artisan migrate

# 7. Compilar assets
npm run build

# 8. Storage link
php artisan storage:link

# 9. Crear admin
php artisan tinker
# >>> App\Models\User::create(['name'=>'Admin','email'=>'admin@escuela.com','password'=>bcrypt('password123'),'role'=>'admin']);
# >>> exit

# 10. Permisos (Linux)
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache

# 11. Servidor local
php artisan serve --host=0.0.0.0 --port=8000
```

### 9.2 Producción (Ubuntu Server + Caddy + Cloudflare)
Ver `INSTALACION.md` para pasos detallados:
- Caddy con plugin `caddy-dns/cloudflare` para SSL DNS-01
- Resolución DNS local en router escolar / `dnsmasq`
- PHP-FPM + MySQL/MariaDB
- `soycuauhtemoc.org` como dominio principal
- Correo SMTP de Zoho Mail (`notificaciones@soycuauhtemoc.org`)
- Respaldo automatizado opcional (`php artisan backup:db-email`)

### 9.3 Comandos Útiles
```bash
# Limpiar cachés
php artisan optimize:clear
php artisan view:clear
php artisan config:clear
php artisan route:clear

# Cache para producción
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Estado de migraciones
php artisan migrate:status

# Formatear código PHP
vendor/bin/pint --dirty --format agent

# Ejecutar pruebas
php artisan test

# Tinker (consulta PHP en contexto de app)
php artisan tinker --execute 'App\Models\Alumno::count();'
```

---

---

## 10. Observaciones y Limitaciones Conocidas

| Problema | Estado | Solución |
|----------|--------|----------|
| Cámara de escáner QR no funciona en HTTP sobre IP de red local | Pendiente | Requiere HTTPS (Cloudflare DNS-01 Fase 6) o `http://localhost` para pruebas |
| Instalación PWA (prompt "Instalar app") no aparece en navegador local | Pendiente | Requiere dominio con SSL activo |
| Algunos enlaces en menú están en desarrollo (Permisos de Alumnos, Permisos de Personal, Oficios de Comisión) | Pendiente | UI existe pero sin funcionalidad backend |
| No hay firmas digitales en pantalla | Pendiente | Excluido por decisión de diseño (Fase 5 exclusiones) |
| No hay módulo de asistencia escolar | Futuro | En lista de módulos sugeridos |
| No hay API REST | Futuro | En lista de módulos sugeridos (baja prioridad) |

### 10.1 Reglas de Ejecución (Agente Cline)
1. Trabajar estrictamente una fase a la vez. No avanzar sin confirmación explícita del usuario.
2. Preservar código: Antes de editar vistas Blade, revisar `resources/views/layouts/` y rutas existentes en `routes/web.php`.
3. Evitar comandos interactivos o de larga duración en terminal integrada.
4. Entorno objetivo: Servidor local Ubuntu Server, Caddy con SSL real, PHP-FPM, MySQL/MariaDB.
5. Clientes: ~80 dispositivos en red local.

---

## 11. Referencias Rápidas para Agentes de IA

### 11.1 Comandos más usados
```bash
# Ver estado de git
git status --short

# Ver rutas registradas
php artisan route:list

# Ver estado de migraciones
php artisan migrate:status

# Limpiar cachés si hay problemas de vista
php artisan optimize:clear

# Formatear código PHP
vendor/bin/pint --dirty --format agent

# Ejecutar pruebas
php artisan test

# Consultar modelo en tinker
php artisan tinker --execute 'App\Models\Alumno::count();'
```

### 11.2 Archivos clave que NO deben modificarse sin aprobación
- `routes/web.php` — Rutas definidas explícitamente
- `app/Models/*.php` — Modelos con relaciones y observers
- `app/Providers/AppServiceProvider.php` — Gates y observers registrados
- `config/` — Configuración del sistema
- `public/sw.js` y `public/manifest.json` — PWA (solo cambiar con aprobación)

### 11.3 Archivos seguros para modificar (frontend only)
- `resources/views/**/*.blade.php` — Vistas Blade (solo clases Tailwind y estructura HTML, no lógica PHP)
- `resources/css/app.css` — CSS personalizado
- `tailwind.config.js` — Configuración de Tailwind (con cuidado)
- `resources/views/layouts/*.blade.php` — Layouts (con cuidado, afectan todas las vistas)

---

## 12. Historial de Cambios Recientes

| Fecha | Cambio | Archivos |
|-------|--------|----------|
| Fase 1-4 | Implementación completa de módulos: alumnos, tutores, personal, bitácora, listados, ciclos, configuración, evaluaciones, credenciales, constancias, captura de fotos | Todos los módulos principales |
| Fase 5 | Escáner QR y modo kiosco (rutas, controlador, modelo, vistas) | `escaneo/`, `EscaneoController.php`, `Escaneo.php`, migración `escaneos` |
| Rediseño UI | Estilo cristal/glassmorphism, sidebar izquierdo, fuente Inter, fondo institucional, botones unificados | `tailwind.config.js`, `app.css`, `app.blade.php`, `navigation.blade.php`, todos los componentes y vistas Blade |
| Documentación | `README.md`, `plan_pwa_escolar.md`, `plan_UI.md`, `estructura.md` | Documentación del proyecto |

---

## 13. Soporte y Contacto

**Proyecto:** Sistema de Control Escolar - Escuela Primaria Cuauhtémoc  
**Dominio:** `soycuauhtemoc.org`  
**Correo técnico/admin:** `sistemas@soycuauhtemoc.org`  
**Correo SMTP del sistema:** `notificaciones@soycuauhtemoc.org` (Zoho Mail SMTP)  
**Autor:** Ogeidotrebla27  
**Repositorio:** https://github.com/Ogeidotrebla27/control-escolar-laravel

---

**Nota:** Este documento sirve como referencia para agentes de IA y desarrolladores que trabajen en el proyecto. Siempre verificar el estado actual de los archivos antes de hacer cambios, ya que el código puede haber evolucionado desde la última actualización de este documento.
---