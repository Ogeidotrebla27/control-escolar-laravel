# Plan Maestro: Sistema de Control Escolar PWA (soycuauhtemoc.org)

## 1. Reglas de Ejecución para el Agente (Cline)
- **Ejecución por fases:** Trabajar estrictamente una fase a la vez. No avanzar a la siguiente sin confirmación explícita del usuario.
- **Preservación de código:** Antes de editar vistas Blade, revisar `resources/views/layouts/` y las rutas existentes en `routes/web.php` para mantener coherencia con el diseño actual.
- **Control de terminal:** Evitar comandos interactivos o de larga duración en la terminal integrada. Si se requieren comandos de `artisan` o `composer`, indicarlos claramente al usuario si la terminal tarda más de 10 segundos.
- **Entorno objetivo:** Servidor local Ubuntu Server (operación 100% funcional sin internet), servidor web Caddy con SSL real (`soycuauhtemoc.org` vía Cloudflare DNS-01), PHP-FPM y MySQL/MariaDB.
- **Clientes:** ~80 dispositivos en red local (celulares Android/iOS, tablets, Chromebooks y PCs con webcam).

---

## 2. Decisiones Técnicas Cerradas (Alcance Aprobado)
1. **Identidad y Correo (Ya configurados):**
   - Dominio: `soycuauhtemoc.org` (gestionado en Cloudflare).
   - Correo técnico/admin: `sistemas@soycuauhtemoc.org`.
   - Correo SMTP del sistema: `notificaciones@soycuauhtemoc.org` (Zoho Mail SMTP, uso opcional/tolerante a fallos cuando no haya internet en la escuela).
2. **Fotografía Infantil de Alumnos:**
   - Captura directa desde navegador (cámara trasera/frontal en móvil o webcam en PC) vía `navigator.mediaDevices.getUserMedia()`.
   - Recorte automático a **proporción tamaño infantil (3:4)**, redimensionamiento a máximo `450x600 px` y compresión JPEG al 80% (`< 80 KB`) en el cliente (`<canvas>`) antes de subir.
   - Vinculación directa al alumno (por ID/CURP/Matrícula) desde su ficha y desde una vista de captura rápida.
   - Almacenamiento local en `storage/app/public/alumnos/fotos/` reemplazando archivos previos para optimizar espacio en disco.
3. **Credenciales y Constancias (DomPDF):**
   - Generación en PDF con DomPDF: fotografía infantil, datos oficiales (Nombre, CURP, Matrícula, Grado/Grupo, Ciclo Escolar), logo institucional y **Código QR**.
   - **Contenido del QR:** URL de validación `https://soycuauhtemoc.org{token_unico}` asociada al registro del alumno para verificar autenticidad al escanear.
4. **Escáner QR:**
   - Módulo web con cámara (`html5-qrcode`) para leer credenciales en entrada, biblioteca o control administrativo.
5. **Exclusiones:**
   - **No implementar firmas digitales** en pantalla por ahora.

---

## 3. Fases de Implementación

### Fase 1: UI/UX Responsiva y Navegación Standalone (PWA Ready) — [x] COMPLETADA
*Objetivo: Interfaz fluida en celulares y tablets sin depender de la barra o botones del navegador.*
- [x] Auditar el layout principal (`resources/views/layouts/`) e implementar menú lateral colapsable en escritorio y menú cajón (*drawer*) en móviles.
- [x] Verificar que todas las tablas de datos tengan desplazamiento horizontal (`overflow-x-auto`) en pantallas chicas (ya existían en todas las tablas principales).
- [x] Incorporar botones visibles de **"Volver / Regresar"** y migas de pan (*breadcrumbs*) en las vistas internas (alumnos, tutores, personal, listados, evaluaciones, bitácoras).
- [x] Agregar indicadores visuales de carga (*spinners* y bloqueo de botones al enviar) en formularios para evitar envíos duplicados en zonas con señal Wi-Fi débil.

### Fase 2: Configuración Core PWA — [x] COMPLETADA
*Objetivo: Instalación directa como App en Android, iOS, Chromebooks y Windows.*
- [x] Crear `public/manifest.json` (`name`: `"Control Escolar Cuauhtémoc"`, `short_name`: `"Escolar"`, `display`: `"standalone"`, íconos `192x192` y `512x512`, y *shortcuts* a "Buscar Alumno" y "Escanear QR").
- [x] Crear `public/sw.js` (Service Worker) con estrategia **Cache First** exclusivamente para assets estáticos (CSS, JS, fuentes, logos) y **Network Only** para rutas dinámicas y formularios de Laravel.
- [x] Crear vista `resources/views/offline.blade.php` para notificar claramente si se pierde conexión temporal con el servidor local.
- [x] Enlazar `manifest.json`, meta etiquetas Apple/Android y registro del Service Worker en el layout Blade principal.

### Fase 3: Módulo de Captura de Fotografía Infantil
*Objetivo: Tomar, recortar, comprimir y asociar fotos a cada alumno desde cualquier dispositivo.*
- [x] Verificar/agregar columna `foto_path` en la tabla `alumnos` (y crear enlace simbólico `php artisan storage:link`).
- [x] Crear componente reutilizable Blade/JS (`camera-capture.blade.php`) con selector de cámara (Frontal / Trasera / Webcam), guía visual 3:4 en pantalla y procesamiento/compresión en `<canvas>` (`450x600 px`, JPEG 0.8).
- [x] Crear endpoint en controlador para guardar la foto en `storage/app/public/alumnos/fotos/`, eliminando la foto anterior si existía.
- [x] Integrar captura de foto en la **Ficha del Alumno** y en un módulo de **Captura Rápida** (buscador por nombre/CURP -> captura -> siguiente).

### Fase 4: Credenciales, Constancias (DomPDF) y Validación QR
*Objetivo: Generar documentos oficiales listos para imprimir con código QR verificable.*
- [ ] Instalar paquete compatible con DomPDF para generar QR en servidor (`simplesoftwareio/simple-qrcode` en formato SVG o base64 PNG).
- [ ] Asegurar que cada alumno cuente con un `token_validacion` único en base de datos para su URL `https://soycuauhtemoc.org{token}`.
- [ ] Crear plantilla Blade para **Credencial Escolar** (tamaño estándar CR80 `85.6mm x 54mm`) con foto infantil, datos del alumno y QR.
- [ ] Crear/actualizar plantilla Blade para **Constancia de Estudios** con foto infantil y QR de validación.
- [ ] Crear vista limpia `/validar/{token}` que muestre los datos oficiales y fotografía del alumno al escanear su QR.
- [ ] Optimizar descarga/vista previa de PDFs para no atrapar la navegación en dispositivos móviles dentro de la PWA.

### Fase 5: Módulo Escáner QR y Modo Kiosco
*Objetivo: Lectura rápida de credenciales con cámara desde celulares, tablets o PC de dirección.*
- [ ] Crear vista `/escaner` usando `html5-qrcode` para leer el QR de la credencial y mostrar inmediatamente la ficha verificada del alumno con su fotografía.
- [ ] Registrar bitácora básica de lecturas (alumno, fecha, hora, tipo de evento).

### Fase 6: Integración de Correo SMTP y Despliegue en Ubuntu Server
*Objetivo: Poner el sistema en producción local con HTTPS real y respaldo automatizado.*
- [ ] Configurar variables SMTP de Zoho (`notificaciones@soycuauhtemoc.org`) en `.env` con manejo seguro de excepciones (`try/catch`) para que el sistema nunca falle si no hay salida a internet.
- [ ] Crear comando `php artisan backup:db-email` opcional para enviar respaldo SQL comprimido por correo cuando exista conexión a internet.
- [ ] Preparar `Caddyfile` para `soycuauhtemoc.org` usando el plugin `caddy-dns/cloudflare` y configurar resolución DNS local en el router escolar / `dnsmasq`.
