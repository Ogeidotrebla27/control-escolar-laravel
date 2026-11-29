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

### 👨‍🏫 Gestión de Personal
*   Registro de docentes y personal administrativo
*   Datos personales, RFC, CURP, adscripción, puesto
*   Estatus: Activo / Inactivo

### ⚙️ Configuración de la Escuela
*   Datos institucionales: nombre, CCT, zona escolar, sector, dirección, lema
*   Logo de la escuela (subida de imagen)
*   Nombre del director(a)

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
| **Tutores** | `/tutores` | `TutorController@index` |
| **Personal** | `/personal` | `PersonalController@index` |
| **Bitácora** | `/bitacora` | `BitacoraController@index` |
| Ver entrada bitácora | `/bitacoras/{id}` | `BitacoraController@show` |
| **Listados** | `/listados` | `ListadoController@index` |
| **Configuración** | `/configuracion` | `ConfiguracionController@index` |

---

## 🖨️ Generación de PDFs (Comprobante de Inscripción)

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

## 📄 Licencia

Proyecto desarrollado para **Escuela Primaria Cuauhtémoc**.

---

## 👨‍💻 Autor

**Ogeidotrebla27** - [GitHub](https://github.com/Ogeidotrebla27)

---

> **Nota**: Para instalación en servidor de la escuela, consultar `INSTALACION.md` con pasos detallados para Ubuntu Server 24.04 LTS.
