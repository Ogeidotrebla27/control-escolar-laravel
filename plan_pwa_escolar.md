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

### Fase 4: Credenciales, Constancias (DomPDF) y Validación QR — [x] COMPLETADA
*Objetivo: Generar documentos oficiales listos para imprimir con código QR verificable para alumnos y personal.*
- [x] Instalar paquete compatible con DomPDF para generar QR en servidor (`chillerlan/php-qrcode` en formato SVG/base64).
- [x] Agregar columna `token_validacion` única en tabla `alumnos` y `personals` en base de datos para su URL `https://soycuauhtemoc.org{token}`.
- [x] Generar tokens únicos para registros existentes (54 alumnos + 1 personal) y generación automática al crear nuevos registros.
- [x] Crear plantilla Blade para **Credencial Escolar** (tamaño estándar CR80 `85.6mm x 54mm`) con foto infantil, datos del alumno, escudo, QR y vigencia.
- [x] Crear plantilla Blade para **Constancia de Estudios** con foto infantil, escudo y QR de validación.
- [x] Crear plantilla Blade para **Credencial de Trabajador** (CR80) con foto, datos laborales, escudo y QR.
- [x] Crear plantilla Blade para **Constancia Laboral** con foto, fechas de ingreso, escudo y QR.
- [x] Crear vista limpia `/validar/{token}` que muestre los datos oficiales y fotografía del alumno/personal al escanear su QR.
- [x] Agregar rutas para generación de PDFs de credenciales y constancias (alumno y personal).
- [x] Agregar botones de descarga en vistas `show` de alumno y personal.
- [x] Escudo de la escuela y foto se incrustan como data URI base64 en los PDFs.
- [x] Reverso de credenciales con espacio para firma del director y sello institucional.

#### Observaciones Pendientes (Fase 4) — CORREGIDAS
1. **Escudo y datos en mismo nivel**: ✅ Corregido en credenciales (tabla `encabezado` con escudo y datos en celdas adyacentes, `vertical-align: middle`). También en constancias (tabla `header-table`).
2. **Foto y datos en credenciales**: ✅ Corregido (tabla `cuerpo` con `vertical-align: middle`, foto 16×20mm a la izquierda, datos a la derecha, mismo nivel horizontal). Fuente aumentada de 6.5pt a **8pt**.
3. **Firma y sello en reverso de credenciales**: ✅ Corregido (firma y sello en misma línea horizontal, movidos al final absoluto del reverso, debajo de QR y URL de validación, con margen superior de 5mm para evitar traspapelado con QR).
4. **Márgenes en constancias**: ✅ Corregido (`@page{size:letter;margin:20mm}` = 2 cm en ambas constancias).
5. **QR frontal credenciales**: ✅ 22mm en vista web de impresión.
6. **QR constancias**: ✅ 25mm (2.5×2.5 cm).
7. **Texto final constancias**: ✅ Bloque "Atentamente." + lema (cursiva) + 4 `<br>` + nombre del director + "Dirección de la escuela".
8. **Botones imprimir/volver en constancias y credenciales**: ✅ Botón "Imprimir" (`window.print()`) y enlace "Volver a la ficha" integrados en el header slot del `<x-app-layout>`, consistentes con el resto del proyecto.
9. **Fondo textura sutil credenciales y constancias**: ✅ Fondo muy tenue con líneas de 8mm (opacidad 0.07) en credenciales, 0.04 en constancias, azul para alumno, verde para personal.
10. **Talón desprendible (acuse de recibido)**: ✅ Agregado en mitad inferior de la página tamaño carta (después de div espaciador de 105mm), con línea de corte punteada visible y campos para firma del alumno/tutor o trabajador, nombre y fecha.
11. **Credenciales como web+print**: ✅ Las credenciales ya no generan PDF con DomPDF. Se imprimen desde el navegador con `window.print()` mediante las vistas `credencial_alumno_print.blade.php` y `credencial_personal_print.blade.php`.
12. **Zona de firmas duplicada en constancias**: ✅ Eliminada la tabla `firmas-sello` original, queda solo el bloque "Atentamente."
13. **Talón credenciales después de la mitad de página**: ✅ Insertado `div.espaciador-talon` con `height: 105mm` antes del talón.
14. **Área de firma constancias después de la mitad de página**: ✅ Insertado `div.espaciador-firma` con `height: 25mm` (reducido de 85mm → 50mm → 25mm para evitar salto de página) antes del bloque "Atentamente."
15. **Datos de contacto como footer fijo en constancias**: ✅ Reemplazado `.pie` por `.footer-contacto` con `margin-top: 10mm` (reducido de 25mm para evitar salto de página), borde superior y color gris sobrio.
16. **Estilo formal en constancias**: ✅ Tipografía serif (Georgia/Times New Roman), fuente 10.5pt, colores sobrios (`#1e3a8a` azul, `#374151` gris), línea divisoria en footer.
17. **Layout del proyecto en todas las vistas**: ✅ Las 4 vistas de impresión ahora usan `<x-app-layout>` con breadcrumbs y header slot, consistentes con el resto del proyecto.
18. **Colores de la escuela en constancia laboral**: ✅ Cambiado de verde (`#166534`) a azul institucional (`#1e3a8a`) con detalles mínimos en rojo (`#dc2626` en bordes de header-table y título). con nombre del director, lema y dirección.
19. **Navbar no se imprime**: ✅ Agregado CSS `@media print` en los 4 archivos que oculta `nav`, `header`, `footer` y `.no-print` al imprimir, dejando solo el documento visible.
20. **Márgenes de 2 cm en constancias**: ✅ `@page{size:letter;margin:20mm}` aplica a los 4 lados (arriba, abajo, izquierda, derecha). Espaciador y footer ajustados para que todo quepa en una sola página tamaño carta.
21. **Sello institucional en reverso de credenciales**: ✅ Eliminado el recuadro del sello (`sello-area`) del reverso de ambas credenciales (alumno y personal) porque quedaba fuera de los límites de la credencial CR80. Queda solo la línea de firma del director.

### Fase 5: Módulo Escáner QR y Modo Kiosco — [x] COMPLETADA (parcial)
*Objetivo: Lectura rápida de credenciales con cámara desde celulares, tablets o PC de dirección.*

**Decisiones tomadas:**
- **Botón de acceso**: Icono de cámara en menú lateral + botón en dashboard (estilo igual al resto).
- **Resultado de lectura**: Redirige a la vista `/validar/{token}` que ya existe (pública, sin autenticación).
- **Bitácora de lecturas**: Registra alumno/personal, fecha, hora, tipo de evento. Filtros por fecha y tipo de evento. Roles con acceso: Administrador, Director, Administrativos, Docentes.
- **Modo kiosco**: Parámetro `?kiosco=1` en la misma vista (no vista separada). Pantalla completa, sin menú ni distracciones, cámara siempre activa, mensajes grandes.

**Elementos implementados:**
- [x] Vista `/escaner` usando `html5-qrcode` (librería servida localmente en `public/js/html5-qrcode.min.js`, sin CDN externo)
- [x] Registro de bitácora de lecturas (alumno, fecha, hora, tipo de evento, IP, dispositivo)
- [x] Icono de escáner en menú lateral (desktop y móvil responsive)
- [x] Botón de escáner en dashboard ("Accesos Rápidos")
- [x] Modo kiosco con parámetro `?kiosco=1`
- [x] Tabla `escaneos` y modelo `Escaneo` para bitácora de lecturas
- [x] Controlador `EscaneoController` con métodos `index`, `registrar`, `bitacora`
- [x] Vista de bitácora `resources/views/escaneo/bitacora.blade.php` con filtros y paginación
- [x] Gate de autorización `ver escaneo` para roles: Administrador, Director, Administrativos, Docentes

#### Observaciones Pendientes (Fase 5)
1. **Cámara no activa en HTTP sobre IP de red local**: Los navegadores bloquean `getUserMedia()` en conexiones no seguras (HTTP sobre `192.168.x.x`). La cámara solo funciona en `https://` o `http://localhost`.
2. **Dependencia de Cloudflare/HTTPS**: La cámara se desplegará completamente cuando el dominio `soycuauhtemoc.org` tenga SSL activo vía Cloudflare DNS-01 (Fase 6).
3. **Prueba local alternativa**: Desde el propio PC se puede probar en `http://localhost:8000/escaner` (localhost se considera origen seguro).

---

### Fase 5.1: Rediseño UI — Estilo Cristal / Glassmorphism — [x] COMPLETADA
*Objetivo: Dar un estilo definitivo, formal y ordenado a toda la interfaz de usuario con efectos cristal/glassmorphism.*

**Elementos implementados:**
- [x] Paleta institucional definida en `tailwind.config.js` y `app.css` (azul institucional `#1e3a8a`, grises pizarra, acentos verde/rojo)
- [x] Tipografía Inter (pesos 300–900) cargada desde Bunny.net, reemplazando a Figtree
- [x] Fondo institucional con gradiente azul-pizarra y patrón SVG sutil de fondo para que el blur se note
- [x] Sidebar izquierdo colapsable (desktop) y menú hamburguesa (móvil), reemplazando la barra superior anterior
- [x] Botones unificados: primario `bg-blue-900`, secundario `bg-slate-100`, peligro `bg-red-100`
- [x] Tarjetas cristal `bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm`
- [x] Tablas estandarizadas con encabezado `bg-slate-50`, filas `hover:bg-slate-50`
- [x] Vistas de impresión con estilo institucional ajustado
- [x] Todos los botones tienen contraste adecuado (ningún botón blanco sobre fondo claro)

**Archivos modificados:**
- `tailwind.config.js` — colores institucionales, fuente Inter, backdropBlur hasta `3xl`, gradientes de fondo
- `resources/css/app.css` — variables `@theme`, patrón SVG educativo de fondo
- `resources/views/layouts/app.blade.php` — fuente Inter, fondo estructurado, sidebar izquierdo, header superior
- `resources/views/layouts/navigation.blade.php` — sidebar vertical con área de usuario y dropdown
- `resources/views/components/nav-link.blade.php` — clases unificadas para menú lateral
- `resources/views/components/responsive-nav-link.blade.php` — clases unificadas para menú móvil
- `resources/views/components/dropdown.blade.php` — fondo cristal translúcido
- `resources/views/components/dropdown-link.blade.php` — hover en azul institucional
- `resources/views/components/breadcrumbs.blade.php` — colores slate
- `resources/views/components/text-input.blade.php` — bordes suaves y focus en azul institucional
- `resources/views/components/primary-button.blade.php` — botón primario azul institucional
- Todas las vistas de listados, formularios, detalle, impresión, dashboard, escáner y autenticación actualizadas

**Observaciones Pendientes (Rediseño UI):**
- **Instalación PWA (prompt "Instalar app")**: Requiere que el dominio `soycuauhtemoc.org` tenga SSL activo vía Cloudflare DNS-01 (Fase 6). En entorno de desarrollo local (HTTP sobre IP de red local), el navegador puede no mostrar el prompt de instalación. La funcionalidad PWA (Service Worker, `manifest.json`, vista offline) está completamente implementada y operativa.

### Fase 6: Integración de Correo SMTP y Despliegue en Ubuntu Server
*Objetivo: Poner el sistema en producción local con HTTPS real y respaldo automatizado.*
- [ ] Configurar variables SMTP de Zoho (`notificaciones@soycuauhtemoc.org`) en `.env` con manejo seguro de excepciones (`try/catch`) para que el sistema nunca falle si no hay salida a internet.
- [ ] Crear comando `php artisan backup:db-email` opcional para enviar respaldo SQL comprimido por correo cuando exista conexión a internet.
- [ ] Preparar `Caddyfile` para `soycuauhtemoc.org` usando el plugin `caddy-dns/cloudflare` y configurar resolución DNS local en el router escolar / `dnsmasq`.
