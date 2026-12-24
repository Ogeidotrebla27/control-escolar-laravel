# 🎓 Sistema de Control Escolar - Escuela Primaria Cuauhtémoc

Sistema integral de gestión escolar desarrollado con **Laravel 13** y **Tailwind CSS**, diseñado para optimizar la administración de alumnos, tutores, personal docente y la bitácora de la escuela.

---

## 📋 Características Principales

### 👨‍🎓 Gestión de Alumnos
*   Registro completo: datos personales, CURP, fecha de nacimiento, domicilio, datos médicos (alergias)
*   Información académica: grado, grupo, turno, matrícula automática por año
*   Documentación: foto, PDF de documentos, estatus de documentos (Completo/Incompleto)
*   Estatus: Regular / Irregular
*   Búsqueda avanzada por nombre, CURP, matrícula
*   Importación/Exportación a Excel

### 👨‍👩‍👧‍👦 Gestión de Tutores
*   Registro de tutores con datos personales, CURP, teléfono, email, ocupación
*   Vinculación alumno-tutor con tipo de relación (Padre, Madre, Tutor legal, Abuelo, etc.)
*   Múltiples tutores por alumno y múltiples alumnos por tutor
*   Marcar tutor responsable y si vive con el alumno
*   Búsqueda AJAX para autocompletado

### 📓 Bitácora Escolar
*   Registro de eventos: Conducta, Felicitación, Participación, Atención a padres, General
*   Categorías con colores distintivos (rojo, verde, amarillo, azul)
*   Historial por alumno con fecha, autor y descripción
*   Filtros por categoría y fecha
*   **Auditoría Automática (Observers)**: Registro automático de cambios en Alumnos, Tutores y Personal
    *   Eventos auditados: `created`, `updated`, `deleted`, `restored`
    *   En `updated`: detecta cada campo cambiado (excluye `remember_token`, `password`), registra valor anterior y nuevo
    *   Categoría automática: `auditoria_sistema`
    *   Origen: `auto` (vs `manual` para entradas de usuario)
    *   Usuario: `auth()->id()` con fallback a ID 1
*   **Vista Detalle de Entrada (`/bitacoras/{id}`)**:
    *   Formato Carta (Letter) optimizado para impresión en 1 página
    *   Encabezado oficial: Logo izquierda + datos completos de la escuela (CCT, zona, sector, dirección, director, ciclo)
    *   Descripción con fuente monospace estilo "registro oficial"
    *   Evidencia compacta (imagen max 70px o enlace PDF)
    *   **4 firmas en línea**: Capturó, Alumno (condicional), Tutor, Director (desde Configuración)
    *   Botón "Imprimir / Guardar PDF" con CSS `@media print` que oculta layout y botones

### 🖨️ Listados e Impresión
*   **Listado de alumnos**: por grupo, general, para juntas (formato carta)
*   **Listado de tutores**: general
*   **Comprobante de inscripción**: 2 copias en una hoja carta landscape (Escuela + Tutor)
*   **Fichas de alumno**: simple, completa (con bitácora), solo historial
*   Optimizado para DomPDF con data URI para imágenes

### 📊 Kardex de Calificaciones

*   **Historial académico por alumno**: agrupado por ciclo escolar → campo formativo → periodo (P1, P2, P3)
*   **Promedios automáticos**: por campo formativo y promedio general por ciclo
*   **Indicadores visuales**: calificaciones aprobatorias en verde, reprobatorias en rojo
*   **Observaciones por periodo**: notas del docente asociadas a cada calificación
*   **Impresión PDF**: generación de kardex en formato carta para entrega oficial
    *   **Escudo de la escuela**: se muestra como imagen embebida (data URI) en el encabezado
    *   **Encabezado en paralelo**: logo a la izquierda, datos de la escuela y alumno a la derecha (tabla HTML compatible con DomPDF)
    *   **Márgenes de impresión**: `@page` con márgenes de 18mm superior, 15mm laterales e inferior, más padding de respaldo en el contenido
    *   **Tamaños reducidos**: fuentes de 6.5pt a 12pt según elemento, optimizado para impresión oficial
*   **Botón de imprimir**: desde la ficha del alumno (`/alumnos/{id}`) con botón "🖨️ Imprimir Kardex" que abre el PDF en nueva pestaña
*   **Acceso directo**: desde la ficha del alumno con botón "📊 Ver Kardex"
*   **Permiso requerido**: `ver calificaciones` (Spatie)
*   **Ciclos escolares**: muestra TODOS los ciclos que tengan calificaciones capturadas para el alumno. Si solo aparece un ciclo, es porque solo existen calificaciones registradas para ese ciclo en la base de datos.

### 👨‍🏫 Gestión de Personal
*   Registro de docentes y personal administrativo
*   Datos personales, RFC, CURP, adscripción, puesto
*   Estatus: Activo / Inactivo

### ⚙️ Configuración de la Escuela
*   Datos institucionales: nombre, CCT, zona escolar, sector, dirección, lema
*   Logo de la escuela (subida de imagen)
*   Nombre del director(a)

### 📱 PWA (Progressive Web App) — Fase 2
*   `public/manifest.json`: name "Control Escolar Cuauhtémoc", short_name "Escolar", display "standalone", íconos 192×192 y 512×512, shortcuts a "Buscar Alumno" y "Escanear QR".
*   `public/sw.js`: Service Worker con estrategia **Cache First** para assets estáticos (CSS, JS, imágenes, fuentes) y **Network Only** para rutas dinámicas de Laravel.
*   `resources/views/offline.blade.php`: Vista de fallback sin conexión con reintento automático cada 10s y detección del evento `online`.
*   Meta etiquetas PWA y registro del Service Worker en `resources/views/layouts/app.blade.php`.
*   Ruta `GET /offline` para servir la vista offline sin autenticación.

### 📸 Captura de Fotografía Infantil — Fase 3
*   `resources/views/components/camera-capture.blade.php`: Componente reutilizable con `navigator.mediaDevices.getUserMedia()`, selector de cámara (frontal/trasera/webcam), guía visual 3:4, procesamiento en `<canvas>` (450×600px, JPEG 80%, <80KB), previsualización y subida.
*   Soporte dual: captura por cámara **y** subida de archivo tradicional (para fotos digitales o escaneadas).
*   Endpoint `POST /alumnos/{id}/foto` y `POST /personal/{id}/foto` para guardar en `storage/app/public/alumnos/fotos/` (o `personal/fotos/`) con eliminación de foto previa.
*   Modelo `Alumno` y `Personal` con relación polimórfica `foto()` y accessor `foto_url`.
*   Tabla `fotos` con relación polimórfica `morphOne(Foto::class, 'fotografiable')`.
*   Enlace simbólico `public/storage` → `storage/app/public`.
*   Integrado en: `alumnos/show.blade.php`, `alumnos/edit.blade.php`, `personal/show.blade.php`, `personal/edit.blade.php`.
*   **Nota:** La cámara solo está en vistas `edit` (no en `create`) porque en creación el registro aún no tiene ID para asociar la foto.

### 🎨 Rediseño UI — Estilo Cristal / Glassmorphism

El sistema cuenta con un rediseño completo de la interfaz de usuario inspirado en **Spatial UI Concept (pixelcube)**, adaptado con paleta institucional clara y efectos cristal/glassmorphism.

**Elementos implementados:**
*   **Paleta institucional**: Azul institucional (`blue-900` / `#1e3a8a`) como color primario, grises pizarra (`slate-50` a `slate-900`) para fondos y textos, acentos en verde institucional para acciones positivas y rojo suave para peligro.
*   **Tipografía**: **Inter** (pesos 300–900) cargada desde Bunny.net, reemplazo de Figtree.
*   **Efecto cristal / glassmorphism**: Tarjetas, sidebar y navbar con fondo translúcido (`bg-white/85 backdrop-blur-md border border-white/50`), sombras suaves y bordes definidos.
*   **Fondo institucional**: Gradiente azul-pizarra con patrón sutil de fondo (escuelas, lápices, libros) para que el efecto de difuminado (blur) sea visible.
*   **Sidebar izquierdo**: Barra de navegación lateral colapsable en escritorio y menú hamburguesa en móvil, reemplazando la barra superior anterior.
*   **Botones unificados**: Primario (`bg-blue-900 hover:bg-blue-800 text-white`), secundario (`bg-slate-100 hover:bg-slate-200 text-slate-700`), peligro (`bg-red-100 hover:bg-red-200 text-red-700`).
*   **Tarjetas cristal**: Fondo blanco translúcido con borde sutil y sombra suave en dashboard, listados, formularios y pantallas de detalle.
*   **Tablas estandarizadas**: Encabezado `slate-50`, filas con hover suave, bordes `slate-200`.
*   **Vistas de impresión**: Credenciales y constancias con estilo institucional ajustado.

**⚠️ Observación pendiente (Instalación PWA):** La instalación como aplicación PWA desde el navegador (prompt de "Instalar app") requiere que el dominio `soycuauhtemoc.org` tenga SSL activo vía Cloudflare DNS-01 (Fase 6). Actualmente, en entorno de desarrollo local (HTTP sobre IP de red local), el navegador puede no mostrar el prompt de instalación. La funcionalidad PWA (Service Worker, manifest.json, vista offline) está completamente implementada y operativa.

### 📅 Gestión de Ciclos Escolares

Los ciclos escolares se gestionan directamente en la base de datos (`school_cycles`). Por defecto el sistema incluye el ciclo **2026-2027** como activo.

**Para agregar ciclos anteriores o futuros**, ejecuta comandos SQL directamente en MySQL:

```sql
-- Ciclo futuro (ejemplo 2027-2028)
INSERT INTO school_cycles (nombre, activo, fecha_inicio, fecha_fin) VALUES
('2027-2028', 0, '2027-08-01', '2028-07-31');

-- Ciclo anterior (ejemplo 2025-2026)
INSERT INTO school_cycles (nombre, activo, fecha_inicio, fecha_fin) VALUES
('2025-2026', 0, '2025-08-01', '2026-07-31');
```

> **Solo un ciclo puede estar activo a la vez.** El modelo `SchoolCycle` asegura automáticamente que al marcar un ciclo como activo, los demás se desactiven.

**Para activar un ciclo diferente** (desde phpMyAdmin o línea de comandos):

```sql
-- Desactivar todos y activar uno específico
UPDATE school_cycles SET activo = 0;
UPDATE school_cycles SET activo = 1 WHERE id = 1;  -- cambiar ID por el ciclo deseado
```

**Nota:** El kardex muestra **todos** los ciclos que tengan calificaciones capturadas para el alumno. Si solo aparece un ciclo, es porque solo existen calificaciones registradas para ese ciclo en la base de datos.

### 🔐 Roles y Permisos (Spatie)
*   **Admin**: Acceso total al sistema
*   **Director**: Gestión completa escolar
*   **Docente**: Bitácora, listados, consulta de alumnos
*   **Administrativo**: Alumnos, tutores, listados

---

## 🛠️ Tecnologías Utilizadas

| Capa | Tecnología |
|------|------------|
| **Backend** | PHP 8.5 / Laravel 13 |
| **Frontend** | Tailwind CSS / Alpine.js / Blade |
| **Base de Datos** | MySQL / MariaDB |
| **Generación de PDF** | DomPDF (barryvdh/laravel-dompdf) |
| **Autenticación** | Laravel Breeze |
| **Roles y Permisos** | Spatie Laravel Permission |
| **Excel** | Maatwebsite/Laravel-Excel |
| **Icons** | Heroicons / SVG inline |

---

## ⚙️ Requisitos Previos

*   **PHP** >= 8.5
*   **Composer** 2.x
*   **Node.js** >= 18 y **NPM**
*   **MySQL** >= 8.0 o **MariaDB** >= 10.6
*   **Git**
*   Extensiones PHP: `bcmath`, `ctype`, `fileinfo`, `json`, `mbstring`, `openssl`, `pdo`, `tokenizer`, `xml`, `gd` (para imágenes), `zip`

---

## 🚀 Instalación Rápida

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

# 5. Editar .env con tus datos de BD y APP_URL
# nano .env

# 6. Base de datos
mysql -u root -p -e "CREATE DATABASE control_escolar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
php artisan migrate

# 7. Compilar assets
npm run build

# 8. Storage link
php artisan storage:link

# 9. Crear admin (ejecutar y cambiar credenciales)
php artisan tinker
# >>> App\Models\User::create(['name'=>'Admin','email'=>'admin@escuela.com','password'=>bcrypt('password123'),'role'=>'admin']);
# >>> exit

# 10. Permisos (Linux)
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache

# 11. Servidor local
php artisan serve --host=0.0.0.0 --port=8000
```

---

## 📁 Estructura de Rutas Principales

| Funcionalidad | Ruta | Controlador |
|--------------|------|-------------|
| Dashboard | `/` / `/dashboard` | - |
| **Alumnos** | `/alumnos` | `AlumnoController@index` |
| Crear alumno | `/alumnos/create` | `AlumnoController@create` |
| Ver alumno | `/alumnos/{id}` | `AlumnoController@show` |
| Editar alumno | `/alumnos/{id}/edit` | `AlumnoController@edit` |
| **Comprobante HTML** | `/alumnos/{id}/comprobante` | `AlumnoController@comprobante` |
| **Comprobante PDF** | `/alumnos/{id}/comprobante/pdf` | `AlumnoController@comprobantePdf` |
| Ficha alumno | `/alumnos/{id}/print` | `AlumnoController@print` |
| Ficha personal | `/personal/{id}/print` | `PersonalController@print` |
| **Kardex alumno** | `/evaluaciones/kardex/{alumno}` | `EvaluationController@kardex` |
| **Kardex PDF** | `/evaluaciones/kardex/{alumno}/pdf` | `EvaluationController@kardexPdf` |
| **Tutores** | `/tutores` | `TutorController@index` |
| **Personal** | `/personal` | `PersonalController@index` |
| **Bitácora** | `/bitacora` | `BitacoraController@index` |
| **Subir foto alumno** | `POST /alumnos/{id}/foto` | `AlumnoController@subirFoto` |
| **Subir foto personal** | `POST /personal/{id}/foto` | `PersonalController@subirFoto` |
| **Offline (PWA)** | `/offline` | (sin autenticación) |
| Ver entrada bitácora | `/bitacoras/{id}` | `BitacoraController@show` |
| **Listados** | `/listados` | `ListadoController@index` |
| **Configuración** | `/configuracion` | `ConfiguracionController@index` |
| **Ciclos Escolares** | `/ciclos-escolares` | `SchoolCycleController@index` |
| **Kardex alumno** | `/evaluaciones/kardex/{alumno}` | `EvaluationController@kardex` |
| **Kardex PDF** | `/evaluaciones/kardex/{alumno}/pdf` | `EvaluationController@kardexPdf` |

---

## 🖨️ Generación de PDFs

El sistema genera **comprobantes de inscripción en 2 copias** en una sola hoja **Carta Landscape**:

*   **Copia izquierda**: Para la **Escuela** (marca de agua "ESCUELA", firma genérica)
*   **Copia derecha**: Para el **Tutor** (marca de agua "TUTOR", firma con nombre real)

### URLs:
*   **Vista previa HTML** (botones funcionales): `GET /alumnos/{id}/comprobante`
*   **PDF directo** (descarga automática): `GET /alumnos/{id}/comprobante/pdf`

### Características técnicas:
*   Tabla HTML (`display: table`) para compatibilidad 100% DomPDF
*   Imágenes como **Data URI (base64)** para funcionar en HTML y PDF
*   Marca de agua semitransparente centrada
*   Fuentes: DejaVu Sans (soporte UTF-8 completo)
*   Márgenes optimizados: 0.3cm

---

## 🗄️ Modelos Principales

| Modelo | Tabla | Descripción |
|--------|-------|-------------|
| `Alumno` | `alumnos` | Datos del estudiante |
| `Tutor` | `tutores` | Datos del tutor |
| `Bitacora` | `bitacoras` | Eventos escolares |
| `Personal` | `personals` | Docentes y admin |
| `Configuracion` | `configuracions` | Datos de la escuela |
| `User` | `users` | Usuarios del sistema |

**Relaciones clave:**
*   `Alumno` ↔ `Tutor` (Many-to-Many con pivote: `tipo_relacion`, `es_responsable`, `vive_con_alumno`)
*   `Alumno` → `Bitacora` (One-to-Many polimórfico)
*   `Personal` → `Bitacora` (One-to-Many polimórfico)
*   `Tutor` → `Bitacora` (One-to-Many polimórfico)
*   `Bitacora` → `User` (BelongsTo - quien registró)

---

## 🤖 Auditoría Automática (Observers)

El sistema implementa **Observers nativos de Laravel** para auditoría automática de cambios en los modelos principales:

### Modelos Observados
| Observer | Modelo | Archivo |
|----------|--------|---------|
| `AlumnoObserver` | `Alumno` | `app/Observers/AlumnoObserver.php` |
| `TutorObserver` | `Tutor` | `app/Observers/TutorObserver.php` |
| `PersonalObserver` | `Personal` | `app/Observers/PersonalObserver.php` |

### Eventos Auditados (por modelo)
| Evento | Descripción | Log Generado |
|--------|-------------|--------------|
| `created` | Creación de registro | `"Registro creado"` |
| `updated` | Cambio en cualquier campo | `"Campo 'X' cambió de 'valor_anterior' a 'valor_nuevo'"` |
| `deleted` | Eliminación suave (soft delete) | `"Registro eliminado"` |
| `restored` | Restauración desde papelera | `"Registro restaurado"` |

### Configuración del Log Automático
```php
// En cada Observer (método log())
Bitacora::create([
    'categoria'   => 'auditoria_sistema',
    'entidad_type' => get_class($model),  // Alumno::class, Tutor::class, Personal::class
    'entidad_id'   => $model->id,
    'descripcion'  => $descripcion,       // Ej: "Campo 'grado' cambió de '3°' a '4°'"
    'origen'       => 'auto',             // Diferencia de entradas 'manual'
    'user_id'      => Auth::id() ?? 1,    // Usuario autenticado o fallback ID 1
]);
```

### Exclusiones en `updated`
El método `updated` excluye **solo** estos campos (NO excluye `updated_at`):
- `remember_token`
- `password`

### Registro en AppServiceProvider
```php
// app/Providers/AppServiceProvider.php - boot()
Alumno::observe(AlumnoObserver::class);
Tutor::observe(TutorObserver::class);
Personal::observe(PersonalObserver::class);
```

---

## 🔧 Comandos Útiles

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

# Migraciones
php artisan migrate:fresh --seed
php artisan migrate:status

# Storage
php artisan storage:link

# Colas (si se usan)
php artisan queue:work

# Tests
php artisan test
```

---

## 🔒 Seguridad en Producción

1.  **`.env`**: `APP_DEBUG=false`, `APP_ENV=production`
2.  **HTTPS**: Configurar certificado SSL (Let's Encrypt recomendado)
3.  **Base de datos**: Respaldos automáticos diarios a disco externo
4.  **Permisos**: `storage/` y `bootstrap/cache/` escribibles por `www-data`
5.  **Logs**: Revisar `storage/logs/laravel.log` regularmente
6.  **Queue workers**: Configurar supervisor para colas en background

---

## ✅ Estado de Módulos y Recomendaciones

### Módulos Funcionando (Operativos)

| Módulo | Estado | Descripción |
|--------|--------|-------------|
| **Autenticación** | ✅ Operativo | Login con email/password, logout, regeneración de sesión |
| **Gestión de Alumnos** | ✅ Operativo | CRUD completo, búsqueda, filtros, estado regular/baja, reactivación |
| **Gestión de Tutores** | ✅ Operativo | CRUD, vinculación alumno-tutor, tutor responsable, búsqueda AJAX |
| **Gestión de Personal** | ✅ Operativo | CRUD de docentes y administrativo |
| **Bitácora Escolar** | ✅ Operativo | Registro de eventos con categorías, auditoría automática (Observers) |
| **Listados e Impresión** | ✅ Operativo | Listados por grupo/general, comprobantes de inscripción y baja |
| **Configuración Escuela** | ✅ Operativo | Datos institucionales, logo, nombre del director |
| **Dashboard / Panel de Control** | ✅ Operativo | Estadísticas generales por rol (Admin/Director/Administrativo), acceso limitado para Docente y PAAE |
| **Ciclos Escolares** | ✅ Operativo | CRUD completo vía UI (`/ciclos-escolares`), uno activo a la vez |
| **Kardex de Calificaciones** | ✅ Operativo | Historial por ciclo/campo/periodo, PDF con logo, encabezado paralelo, márgenes, botón de imprimir |
| **Roles y Permisos** | ✅ Operativo | Spatie Laravel Permission, 37 permisos, 6 roles definidos |
| **Auditoría Automática** | ✅ Operativo | Observers en Alumno, Tutor, Personal (created/updated/deleted/restored) |
| **PWA (Progressive Web App)** | ✅ Operativo | manifest.json, Service Worker (Cache First/Network Only), vista offline, meta etiquetas Apple/Android, instalación como app standalone |
| **Captura de Fotografía Infantil** | ✅ Operativo | Cámara + archivo tradicional, procesamiento 450×600px JPEG 80%, relación polimórfica fotos, integrado en fichas y editar de alumnos y personal |
| **Credenciales, Constancias y Validación QR** | ✅ Operativo | Credencial CR80 alumno y personal con frente/reverso, constancia de estudios y laboral con firma/sello, vista pública `/validar/{token}`, QR incrustado en PDFs |
| **Escáner QR y Modo Kiosco** | ✅ Implementado (parcial) | Rutas, controlador, modelo, vista escáner, vista bitácora, menú, dashboard y modo kiosco listos. Cámara pendiente de HTTPS activo (Fase 6 / Cloudflare). |
| **Rediseño UI — Estilo Cristal** | ✅ Implementado | Sidebar izquierdo, fondo institucional con gradiente, tarjetas cristal con backdrop-blur, botones unificados, tablas estandarizadas, tipografía Inter. Instalación PWA pendiente de SSL (Fase 6). |

#### Observaciones Pendientes (Fase 4) — CORREGIDAS ✅
1. **Escudo y datos en mismo nivel**: ✅ Corregido en credenciales y constancias (tabla con escudo y datos en celdas adyacentes, mismo nivel horizontal).
2. **Foto y datos en credenciales**: ✅ Corregido (foto 16×20mm a la izquierda, datos a la derecha, mismo nivel horizontal, fuente 8pt).
3. **Firma y sello en mismo nivel**: ✅ Corregido (firma y sello en misma línea horizontal, movidos al final absoluto del reverso debajo del QR).
4. **Márgenes en constancias**: ✅ Corregido (`@page{size:letter;margin:20mm}` = 2 cm en ambos lados).
5. **QR frontal credenciales**: ✅ Agrandado a 22mm en vista web de impresión.
6. **QR constancias**: ✅ Agrandado a 25mm (2.5×2.5 cm).
7. **Texto final constancias**: ✅ Bloque "Atentamente." + lema (cursiva) + nombre del director + "Dirección de la escuela".
8. **Botones imprimir/volver**: ✅ Integrados en `<x-app-layout>` header slot, consistentes con el proyecto.
9. **Fondo textura sutil**: ✅ Líneas tenues de 8mm en credenciales y constancias.
10. **Talón desprendible (acuse de recibido)**: ✅ Con línea de corte punteada y campos para firma del alumno/tutor.
11. **Credenciales como web+print**: ✅ Se imprimen desde el navegador con `window.print()` (sin DomPDF).
12. **Zona de firmas duplicada eliminada**: ✅ Queda solo el bloque "Atentamente." en constancias.
13. **Navbar no se imprime**: ✅ CSS `@media print` oculta `nav`, `header`, `footer` al imprimir.
14. **Sello institucional eliminado del reverso**: ✅ Quedaba fuera de los límites CR80, solo queda la firma del director.

### Módulos Sugeridos para Desarrollar Futuramente

| Módulo | Prioridad | Descripción |
|--------|-----------|-------------|
| **Escáner QR y Modo Kiosco** | ✅ Implementado (parcial) | Rutas, controlador, modelo, vista escáner, vista bitácora, menú, dashboard y modo kiosco listos. Cámara pendiente de HTTPS activo (Fase 6 / Cloudflare). |
| **Reportes académicos** | Alta | Generar reportes de promedios por grupo, grado, periodo o ciclo escolar en PDF/Excel. |
| **Interfaz de Permisos de Alumnos** | Alta | Actualmente el enlace existe en el menú pero no funciona. Crear UI para gestionar permisos de salida/entrada de alumnos. |
| **Interfaz de Permisos de Personal** | Alta | Actualmente el enlace existe en el menú pero no funciona. Crear UI para gestionar permisos de personal docente/administrativo. |
| **Oficios de Comisión** | Alta | Actualmente el enlace existe en el menú pero no funciona. Crear módulo para generar oficios de comisión escolar. |
| **Docentes: estadísticas de su grupo** | Media | Implementar relación docente-grupo para que los docentes vean solo estadísticas de sus alumnos asignados. |
| **Notificaciones** | Media | Envío de emails o alertas para tutores (calificaciones bajas, bajas escolares, eventos de bitácora). |
| **Módulo de Inventario** | Media | Gestión de materiales escolares, equipos, recursos (permisos ya existen en el seeder). |
| **Asistencia escolar** | Media | Registro de asistencia diaria por alumno con reportes de inasistencias. |
| **API REST** | Baja | Exponer endpoints para integración con otras aplicaciones móviles o sistemas externos. |
| **Tests automatizados** | Baja | Agregar PHPUnit/Pest para cubrir rutas críticas (login, calificaciones, CRUD de alumnos). |

### Crédenciales de Acceso (Entorno de Desarrollo)

- **Email:** `admin@cucuhtemoc.com`
- **Password:** `123456`
- **Rol:** Administrador (acceso total, 37 permisos)

> ⚠️ Cambia estas credenciales en producción.

---

## 📄 Licencia

Proyecto desarrollado para **Escuela Primaria Cuauhtémoc**.

---

## 👨‍💻 Autor

**Ogeidotrebla27** - [GitHub](https://github.com/Ogeidotrebla27)

---

> **Nota**: Para instalación en servidor de la escuela, consultar `INSTALACION.md` con pasos detallados para Ubuntu Server 24.04 LTS.
