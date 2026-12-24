# Plan de Rediseño UI — Sistema de Control Escolar

**Proyecto:** Control Escolar PWA (soycuauhtemoc.org)  
**Stack:** Laravel 13 + Tailwind CSS v4 + Alpine.js + Blade  
**Enfoque:** Exclusivamente frontend (sin tocar backend, rutas, controladores ni modelos)  
**Referencia de diseño:** Spatial UI Concept (pixelcave) — estilo cristal/glassmorphism adaptado a paleta institucional clara

---

## 1. Objetivos

- Dar un estilo definitivo, formal y ordenado a toda la interfaz de usuario.
- Aplicar efectos cristal/glassmorphism (transparencias, difuminados) en elementos clave (sidebar, tarjetas, modales, navbar).
- Mantener una paleta institucional clara y legible (azul escolar + grises suaves), apta para aulas con luz brillante y dispositivos mixtos (~80 clientes: celulares, tablets, Chromebooks, PCs).
- Mantener 100% funcionalidad existente: permisos, roles, PWA, Service Worker, impresión de credenciales/constancias, QR, captura de fotos.
- No romper rutas, controladores, modelos ni lógica de negocio.

---

## 2. Reglas de Oro (Frontend Only)

1. **No tocar** `routes/web.php` ni `routes/auth.php`.
2. **No tocar** `app/Http/Controllers/*`.
3. **No tocar** `app/Models/*`.
4. **No tocar** lógica PHP dentro de vistas Blade (solo clases Tailwind y estructura HTML).
5. **No instalar** nuevas dependencias npm/composer sin aprobación explícita.
6. Mantener todas las directivas Blade (`@can`, `@role`, `@if`, `@foreach`, `@canany`, etc.) exactamente como están.
7. Conservar PWA, `sw.js`, `manifest.json`, metaetiquetas Apple/Android y registro del Service Worker.
8. Conservar `@media print` y vistas de impresión (credenciales, constancias) sin romper su layout.

---

## 3. Sistema de Diseño (Tokens)

### Colores (definir en `tailwind.config.js`)

| Token | Clase Tailwind propuesta | Uso |
|-------|-------------------------|-----|
| Primary | `blue-900` / `indigo-900` | Botones primarios, estados activos, encabezados |
| Primary hover | `blue-800` / `indigo-800` | Hover de botones primarios |
| Secondary | `slate-100` / `gray-100` | Fondos secundarios, tarjetas suaves |
| Surface | `white` / `slate-50` | Fondo general de la aplicación |
| Border | `slate-200` / `gray-200` | Bordes de tarjetas, inputs, tablas |
| Text primary | `slate-900` / `gray-900` | Títulos, textos principales |
| Text secondary | `slate-600` / `gray-600` | Labels, subtítulos, texto auxiliar |
| Success | `green-600` / `bg-green-100 text-green-800` | Estados positivos, botones de éxito |
| Warning | `amber-600` / `bg-amber-100 text-amber-800` | Advertencias |
| Danger | `red-600` / `bg-red-100 text-red-800` | Eliminar, errores, bajas |
| Glass light | `bg-white/80 backdrop-blur-md border-white/30 shadow-sm` | Tarjetas, sidebar, navbar (efecto cristal claro) |
| Glass dark | `bg-slate-900/40 backdrop-blur-md border-slate-700/30` | Modales, overlays oscuros |

### Tipografía

- Fuente principal: **Inter** (pesos 300, 400, 500, 600, 700) cargada desde Bunny.net.
- Fallback: sistema sans-serif.
- Títulos: `font-semibold` o `font-bold`, texto `slate-900`.
- Cuerpo: `text-sm` / `base`, texto `slate-600` a `slate-900`.

### Componentes base (patrones de Spatial UI adaptados)

| Componente | Clases base propuestas |
|------------|------------------------|
| Botón primario | `bg-blue-900 hover:bg-blue-800 text-white px-4 py-2.5 rounded-xl font-medium transition active:scale-95` |
| Botón secundario | `bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2.5 rounded-xl font-medium transition active:scale-95` |
| Botón peligro | `bg-red-100 hover:bg-red-200 text-red-700 px-4 py-2.5 rounded-xl font-medium transition active:scale-95` |
| Input | `border border-slate-300 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition` |
| Tarjeta cristal | `bg-white/80 backdrop-blur-md border border-white/30 rounded-xl shadow-sm p-5 transition hover:bg-white/90` |
| Tabla | Encabezado `bg-slate-50 text-xs uppercase text-slate-500`, filas `hover:bg-slate-50 border-b border-slate-200` |
| Badge estado | `inline-block px-2 py-0.5 rounded text-xs font-medium` + color de fondo según estado |
| Sidebar item | `group flex items-center gap-2 rounded-xl px-3 py-2.5 transition hover:bg-blue-50 active:bg-blue-100` |


---

## 4. Fases de Ejecución (orden recomendado)

La fase 1 es la base; sin ella no se debe avanzar a las siguientes.

---

### Fase 1 — Base y tokens de diseño

**Objetivo:** Establecer la paleta de colores, tipografía y utilidades globales que usarán todas las demás fases.

**Archivos a modificar:**
- `tailwind.config.js`
- `resources/css/app.css`
- `resources/views/layouts/app.blade.php`

**Acciones explícitas:**

1. [ ] En `tailwind.config.js`, agregar sección `theme.extend.colors` con los tokens definidos en la sección 3 (primary, secondary, surface, border, text primary/secondary, success, warning, danger).
2. [ ] En `tailwind.config.js`, cambiar `fontFamily.sans` de `['Figtree', ...]` a `['Inter', ...]`.
3. [ ] En `resources/css/app.css`, agregar utilidades globales si se desean (ej. `.glass`, `.glass-dark`, `.card`, `.btn-primary`), o dejar todo como clases Tailwind puras.
4. [ ] En `resources/views/layouts/app.blade.php`, reemplazar el enlace de fuente Figtree por Inter desde Bunny.net:
   ```html
   <link rel="preconnect" href="https://fonts.bunny.net" />
   <link href="https://fonts.bunny.net/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
   ```
5. [ ] En `app.blade.php`, cambiar `<body class="font-sans antialiased">` por `<body class="font-sans antialiased bg-slate-50 text-slate-900">` (o el fondo institucional definido).
6. [ ] Ejecutar `php artisan view:cache` para verificar que no hay errores de compilación.
7. [ ] Ejecutar `vendor/bin/pint --dirty --format agent` si se modificaron archivos PHP (solo si aplica).

**Criterio de salida:** La aplicación carga con fuente Inter y fondo institucional; no hay errores de consola ni de compilación Blade.

---

### Fase 2 — Layout y navegación (estilo Spatial UI)

**Objetivo:** Rediseñar la barra de navegación superior, el menú lateral responsive y el área de usuario con el patrón de cristal de Spatial UI.

**Archivos a modificar:**
- `resources/views/layouts/navigation.blade.php`
- `resources/views/components/nav-link.blade.php`
- `resources/views/components/responsive-nav-link.blade.php`
- `resources/views/components/dropdown.blade.php`
- `resources/views/components/dropdown-link.blade.php`
- `resources/views/components/breadcrumbs.blade.php`

**Acciones explícitas:**

8. [ ] En `nav-link.blade.php`, actualizar clases para usar el patrón Spatial UI: `rounded-xl px-3 py-2.5 transition hover:bg-blue-50 active:bg-blue-100` (estado activo con borde o fondo sutil).
9. [ ] En `responsive-nav-link.blade.php`, aplicar las mismas clases unificadas para el menú móvil.
10. [ ] En `navigation.blade.php`, rediseñar la barra superior: fondo `bg-white/80 backdrop-blur-md`, borde inferior `border-b border-white/30`, sombra suave, logo a la izquierda, enlaces con `x-nav-link` actualizados.
11. [ ] En `navigation.blade.php`, mejorar el área de usuario (dropdown): nombre, email, avatar simple, cierre de sesión con estilo cristal.
12. [ ] En `dropdown.blade.php`, unificar estilos de menú desplegable (fondo translúcido, bordes suaves).
13. [ ] En `breadcrumbs.blade.php`, ajustar tipografía y espaciado para que coincida con Inter y la paleta institucional.
14. [ ] Verificar que el menú hamburguesa en móvil siga funcionando con Alpine.js (`x-data="{ open: false }"`).

**Criterio de salida:** Navegación con aspecto cristal, estados activos claros, menú móvil funcional, sin errores de consola Alpine.

---

---

### Fase 3 — Dashboard

**Objetivo:** Rediseñar la vista principal con tarjetas de estadísticas, accesos rápidos y bloques por rol, usando el estilo cristal.

**Archivos a modificar:**
- `resources/views/dashboard.blade.php`

**Acciones explícitas:**

15. [ ] Rediseñar tarjetas de estadísticas: `bg-white/80 backdrop-blur-md border border-white/30 rounded-xl shadow-sm p-5`, números destacados en `text-blue-900 font-bold`, labels en `text-slate-600 text-xs uppercase`.
16. [ ] Rediseñar "Accesos Rápidos": botones unificados (no un color distinto por módulo), usar `bg-blue-900 hover:bg-blue-800 text-white` para el primario y `bg-slate-100` para secundarios, disposición en grid en lugar de `flex-wrap` apretado.
17. [ ] Rediseñar bloques de rol (Docente, PAAE): fondos suaves (`bg-slate-50`), bordes `border-slate-200`, menos colores vivos, más sobrio.
18. [ ] Agregar breadcrumbs en el header si aún no los tiene.
19. [ ] Verificar que los `@can` y `@role` se mantengan sin cambios.

**Criterio de salida:** Dashboard con tarjetas cristal, accesos rápidos unificados, sin cambios en permisos ni lógica.

---

### Fase 4 — Listados y tablas

**Objetivo:** Estandarizar encabezados de página, tablas y botones de acción en los módulos de listado.

**Archivos a modificar:**
- `resources/views/alumnos/index.blade.php`
- `resources/views/personal/index.blade.php`
- `resources/views/tutores/index.blade.php`
- `resources/views/bitacoras/index.blade.php`
- `resources/views/evaluations/index.blade.php`
- `resources/views/listados/index.blade.php`
- `resources/views/listados/tutores_index.blade.php`

**Acciones explícitas por cada archivo:**

20. [ ] Encabezado de página: título con icono, botón de acción primaria a la derecha, breadcrumbs consistentes.
21. [ ] Tabla: encabezado `bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200`, filas `hover:bg-slate-50 border-b border-slate-200`, celdas con padding adecuado.
22. [ ] Botones de acción (ver, editar, eliminar): estilos unificados con iconos Heroicons consistentes.
23. [ ] Formularios de búsqueda/filtro: inputs con bordes suaves, labels claros, botones unificados.
24. [ ] Estados vacíos (`@empty`) con estilo acorde al diseño.

**Criterio de salida:** Todas las tablas tienen la misma apariencia, encabezados consistentes, botones de acción unificados.

---

---

### Fase 5 — Formularios (Create / Edit)

**Objetivo:** Rediseñar formularios de creación y edición con secciones tituladas, campos bien espaciados y botones unificados.

**Archivos a modificar:**
- `resources/views/alumnos/create.blade.php`
- `resources/views/alumnos/edit.blade.php`
- `resources/views/personal/create.blade.php`
- `resources/views/personal/edit.blade.php`
- `resources/views/tutores/create.blade.php`
- `resources/views/tutores/edit.blade.php`
- `resources/views/bitacoras/create.blade.php`
- `resources/views/bitacoras/edit.blade.php`
- `resources/views/school_cycles/create.blade.php`
- `resources/views/school_cycles/edit.blade.php`
- `resources/views/configuracion/index.blade.php`
- `resources/views/evaluations/matrix.blade.php` (si aplica)

**Acciones explícitas por cada archivo:**

25. [ ] Agregar secciones con títulos (`text-lg font-bold text-slate-900 mb-4`) y separación visual.
26. [ ] Inputs: `border border-slate-300 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition`.
27. [ ] Labels: `block text-sm font-medium text-slate-700 mb-1`.
28. [ ] Botones guardar: `bg-blue-900 hover:bg-blue-800 text-white px-6 py-2.5 rounded-xl font-medium transition active:scale-95`.
29. [ ] Botones cancelar/volver: `bg-slate-100 hover:bg-slate-200 text-slate-700 px-6 py-2.5 rounded-xl font-medium transition active:scale-95`.
30. [ ] Validación de errores: mostrar mensajes con estilo suave (`text-red-600 text-sm mt-1`).

**Criterio de salida:** Formularios con apariencia consistente, campos bien espaciados, botones unificados.

---

### Fase 6 — Componentes comunes

**Objetivo:** Unificar los componentes Blade reutilizables con la nueva paleta y estilo cristal.

**Archivos a modificar:**
- `resources/views/components/modal.blade.php`
- `resources/views/components/primary-button.blade.php`
- `resources/views/components/secondary-button.blade.php`
- `resources/views/components/danger-button.blade.php`
- `resources/views/components/text-input.blade.php`
- `resources/views/components/spinner.blade.php`
- `resources/views/components/camera-capture.blade.php`

**Acciones explícitas:**

31. [ ] En `primary-button.blade.php`: clases `bg-blue-900 hover:bg-blue-800 text-white px-4 py-2.5 rounded-xl font-medium transition active:scale-95`.
32. [ ] En `secondary-button.blade.php`: clases `bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2.5 rounded-xl font-medium transition active:scale-95`.
33. [ ] En `danger-button.blade.php`: clases `bg-red-100 hover:bg-red-200 text-red-700 px-4 py-2.5 rounded-xl font-medium transition active:scale-95`.
34. [ ] En `text-input.blade.php`: input con bordes suaves y focus en azul institucional.
35. [ ] En `modal.blade.php`: fondo oscuro suave (`bg-black/40`), contenedor blanco con blur (`bg-white/90 backdrop-blur-md`), encabezado con borde inferior, botones alineados a la derecha.
36. [ ] En `spinner.blade.php`: color azul institucional o gris pizarra.
37. [ ] En `camera-capture.blade.php`: contenedor más limpio, guía visual 3:4 sutil, botones unificados con la nueva paleta.

**Criterio de salida:** Todos los componentes Blade compartidos siguen el mismo sistema de diseño.

---

---

### Fase 7 — Pantallas de detalle (Show)

**Objetivo:** Rediseñar las fichas de detalle de alumnos, personal, tutores y bitácora.

**Archivos a modificar:**
- `resources/views/alumnos/show.blade.php`
- `resources/views/personal/show.blade.php`
- `resources/views/tutores/show.blade.php`
- `resources/views/bitacoras/show.blade.php`

**Acciones explícitas por cada archivo:**

38. [ ] Sección de foto: contenedor limpio, imagen con borde sutil, placeholder si no hay foto.
39. [ ] Datos en grid o lista con labels claros (`text-sm font-medium text-slate-600`) y valores (`text-slate-900`).
40. [ ] Separación visual entre secciones (datos personales, académicos, bitácora) usando bordes sutiles o fondos alternados.
41. [ ] Botones de acción (editar, volver, imprimir) unificados.

**Criterio de salida:** Fichas de detalle con apariencia profesional y consistente.

---

### Fase 8 — Vistas de impresión (ajuste ligero, opcional)

**Objetivo:** Ajustar ligeramente la tipografía y espaciado de las vistas de impresión para que coincidan con la identidad institucional, sin romper el layout de impresión.

**Archivos a modificar:**
- `resources/views/credenciales/credencial_alumno_print.blade.php`
- `resources/views/credenciales/credencial_personal_print.blade.php`
- `resources/views/credenciales/constancia_estudios_alumno_print.blade.php`
- `resources/views/credenciales/constancia_laboral_personal_print.blade.php`

**Acciones explícitas:**

42. [ ] Revisar tipografía en impresión (serif para constancias, sans para credenciales según corresponda).
43. [ ] Ajustar espaciado y márgenes para que sigan cabiendo en una hoja carta.
44. [ ] No modificar el CSS `@media print` que oculta navbar/footer al imprimir.

**Criterio de salida:** Impresiones con identidad institucional coherente, sin cortes de página inesperados.

---

### Fase 9 — Pantallas de autenticación

**Objetivo:** Rediseñar login y registro con el nuevo sistema de diseño.

**Archivos a modificar:**
- `resources/views/auth/login.blade.php`
- `resources/views/auth/register.blade.php`
- `resources/views/auth/passwords/*`
- `resources/views/auth/verification/*`
- `resources/views/layouts/guest.blade.php`

**Acciones explícitas:**

45. [ ] Login: contenedor centrado con estilo cristal, fondo institucional, botón de ingreso unificado.
46. [ ] Registro: formulario con campos bien espaciados y botones unificados.
47. [ ] Olvidé mi contraseña y verificación de email: mismo estilo que login.

**Criterio de salida:** Pantallas de auth con apariencia profesional y coherente con el resto del sistema.

---

### Fase 10 — Escáner QR y bitácora de escaneos

**Objetivo:** Aplicar el nuevo estilo a las vistas ya implementadas de la Fase 5.

**Archivos a modificar:**
- `resources/views/escaneo/index.blade.php`
- `resources/views/escaneo/bitacora.blade.php`

**Acciones explícitas:**

48. [ ] Vista escáner: contenedor del lector con borde sutil, botones de modo kiosco unificados, mensajes de éxito/error con estilo cristal.
49. [ ] Vista bitácora de escaneos: tabla estándar, filtros con inputs unificados, paginación consistente.

**Criterio de salida:** Escáner y bitácora con el mismo estilo visual que el resto del sistema.

---

### Fase 11 — Ajustes globales y pruebas

**Objetivo:** Revisar consistencia en todas las pantallas, probar en móvil y escritorio, limpiar clases inconsistentes.

**Acciones explícitas:**

50. [ ] Revisar todas las vistas Blade en busca de colores sueltos (`bg-blue-600`, `bg-green-600`, `bg-purple-600`, `bg-orange-600`, `bg-gray-600`) que no sigan la paleta institucional y unificarlos.
51. [ ] Verificar consistencia de bordes (`rounded-lg` vs `rounded-xl`) y unificar a `rounded-xl` según el sistema de diseño.
52. [ ] Probar en móvil (menú hamburguesa, tablas con desplazamiento horizontal, formularios).
53. [ ] Probar en escritorio (sidebar, navegación, dashboard).
54. [ ] Ejecutar `php artisan view:cache` y verificar que no hay errores.
55. [ ] Ejecutar `vendor/bin/pint --dirty --format agent` si se modificaron archivos PHP.

**Criterio de salida:** Interfaz consistente en todas las pantallas, funcional en móvil y escritorio, sin errores de compilación.

---

## 5. Cómo retomar el trabajo

Cada fase es independiente. Para retomar una fase específica:

1. Leer la sección correspondiente en este documento.
2. Revisar los archivos listados en "Archivos a modificar".
3. Ejecutar las acciones marcadas con `[ ]` en orden.
4. Al finalizar cada fase, ejecutar `php artisan view:cache` para verificar compilación.
5. Si se modificaron archivos PHP, ejecutar `vendor/bin/pint --dirty --format agent`.
6. Marcar la fase como completada y pasar a la siguiente.

---

## 6. Checklist de finalización

- [ ] Fase 1 completada (base y tokens)
- [ ] Fase 2 completada (navegación)
- [ ] Fase 3 completada (dashboard)
- [ ] Fase 4 completada (listados y tablas)
- [ ] Fase 5 completada (formularios)
- [ ] Fase 6 completada (componentes comunes)
- [ ] Fase 7 completada (pantallas de detalle)
- [ ] Fase 8 completada (impresión)
- [ ] Fase 9 completada (autenticación)
- [ ] Fase 10 completada (escáner QR)
- [ ] Fase 11 completada (ajustes globales y pruebas)

---

**Nota:** Este plan es exclusivamente de frontend. Cualquier cambio en rutas, controladores, modelos o lógica de negocio requiere un plan separado y aprobación explícita.
---