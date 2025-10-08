# 📂 Estructura del Proyecto - Actualizada y Optimizada

## 🎯 Organización del Código

El proyecto ha sido reorganizado para una mejor mantenibilidad. Cada vista tiene su propio archivo JavaScript.

---

## 📁 Estructura de Directorios

```
app/
├── index.html                    # Página principal (menú CRUD)
│
├── css/                          # Estilos
│   └── bootstrap.min.css        # Bootstrap 5 (solo minificado)
│
├── js/                          # JavaScript modular
│   ├── api.js                   # ✅ Módulo de comunicación con API
│   ├── utils.js                 # ✅ Utilidades comunes
│   ├── crear.js                 # ✅ Lógica específica de CREAR
│   ├── leer.js                  # ✅ Lógica específica de LEER
│   ├── actualizar.js            # ✅ Lógica específica de ACTUALIZAR
│   ├── eliminar.js              # ✅ Lógica específica de ELIMINAR
│   └── bootstrap.bundle.min.js  # Bootstrap JS
│
├── php/                         # Backend PHP
│   ├── link.php                 # ✅ Conexión a base de datos
│   │
│   ├── crear.php                # ✅ Vista de crear
│   ├── leer.php                 # ✅ Vista de leer
│   ├── actualizar.php           # ✅ Vista de actualizar
│   ├── eliminar.php             # ✅ Vista de eliminar
│   │
│   ├── api_leer.php             # ✅ API REST: Lectura
│   ├── api_eliminar.php         # ✅ API REST: Eliminación
│   ├── guardar_personas.php     # ✅ API REST: Actualización masiva
│   ├── procesarAJAX.php         # ✅ API REST: Crear (AJAX)
│   └── procesarFETCH.php        # ✅ API REST: Crear (Fetch)
│
├── SQL/
│   └── persona.sql              # Script de base de datos
│
└── Documentación/
    ├── README.md                # Documentación completa
    ├── CHANGELOG.md             # Historial de cambios
    ├── RESUMEN.md               # Resumen técnico
    ├── INICIO_RAPIDO.md         # Guía rápida
    └── ESTRUCTURA.md            # Este archivo
```

---

## 🔄 Flujo de Dependencias JavaScript

### Orden de Carga por Vista

Todas las vistas siguen el mismo patrón de carga:

```html
<!-- 1. Bootstrap (UI Framework) -->
<script src="/js/bootstrap.bundle.min.js"></script>

<!-- 2. Utilidades comunes -->
<script src="/js/utils.js"></script>

<!-- 3. API de comunicación -->
<script src="/js/api.js"></script>

<!-- 4. Lógica específica de la vista -->
<script src="/js/[vista].js"></script>
```

### Dependencias entre Módulos

```
crear.js ──────┐
leer.js ───────┤
actualizar.js ─┼──> api.js ──> utils.js ──> bootstrap.bundle.min.js
eliminar.js ───┘
```

---

## 📝 Descripción de Archivos JavaScript

### 🔧 Módulos Core (Compartidos)

#### `api.js` (400 líneas)
**Propósito:** Centralizar toda la comunicación con el backend

**Clases:**
- `API`: Métodos genéricos de comunicación
  - `fetchRequest()`: Peticiones con Fetch API
  - `ajaxRequest()`: Peticiones con XMLHttpRequest
  - `request()`: Dispatcher que elige el método

- `PersonasAPI`: Operaciones CRUD específicas
  - `crear(data, metodo)`
  - `leer(metodo)`
  - `actualizar(personas, metodo)`
  - `eliminar(id, metodo)`
  - `obtenerPorId(id, metodo)`

**Sin dependencias externas** (usa Fetch API nativa y XMLHttpRequest)

---

#### `utils.js` (150 líneas)
**Propósito:** Funciones utilitarias reutilizables

**Funciones:**
- `mostrarMensaje(elementId, tipo, texto)` - Sistema de alertas
- `obtenerMetodoSeleccionado()` - Helper para radio buttons
- `formatearFecha(isoDate)` - Formato de fechas
- `escaparHTML(texto)` - Prevención de XSS
- `validarEmail(email)` - Validación de emails
- `confirmar(mensaje)` - Wrapper de confirmaciones
- `crearSpinner()` - Generador de spinners

**Sin dependencias externas**

---

### 📄 Módulos por Vista (Específicos)

#### `crear.js` (70 líneas)
**Propósito:** Lógica del formulario de creación

**Funcionalidades:**
- Validación de formulario
- Envío de datos (Fetch/AJAX)
- Limpieza de formulario después de crear
- Manejo de errores específicos

**Dependencias:** `api.js`, `utils.js`

**Elementos DOM usados:**
- `#formPersona` - Formulario
- `#btnCrear` - Botón de submit
- `#msg` - Contenedor de mensajes
- Inputs: `#identificación`, `#nombres`, `#apellidos`, `#correo`, `#teléfono`

---

#### `leer.js` (120 líneas)
**Propósito:** Listado y búsqueda de personas

**Funcionalidades:**
- Carga inicial de personas
- Búsqueda en tiempo real
- Filtrado de resultados
- Formateo de fechas en tabla

**Dependencias:** `api.js`, `utils.js`

**Variables de estado:**
- `personasCache` - Array de personas cargadas

**Elementos DOM usados:**
- `#tablaPersonas` - Tbody de la tabla
- `#inputBuscar` - Campo de búsqueda
- `#btnRefrescar` - Botón de recarga
- `#totalRegistros` - Contador

---

#### `actualizar.js` (80 líneas)
**Propósito:** Edición masiva de personas

**Funcionalidades:**
- Recolección de datos de tabla
- Validación de múltiples registros
- Actualización masiva
- Confirmación de recarga

**Dependencias:** `api.js`, `utils.js`

**Funciones principales:**
- `recolectarDatos()` - Extrae datos de inputs en tabla

**Elementos DOM usados:**
- `#tablaPersonas tbody tr` - Filas de la tabla
- `#btnGuardar` - Botón de guardar
- `#msg` - Contenedor de mensajes
- Inputs: `input[name="id[]"]`, `input[name="identificacion[]"]`, etc.

---

#### `eliminar.js` (170 líneas)
**Propósito:** Eliminación de personas con confirmación

**Funcionalidades:**
- Listado de personas
- Búsqueda en tiempo real
- Modal de confirmación
- Eliminación con feedback

**Dependencias:** `api.js`, `utils.js`, `bootstrap.Modal`

**Variables de estado:**
- `personasCache` - Array de personas
- `personaAEliminar` - Persona seleccionada
- `modal` - Instancia del modal de Bootstrap

**Funciones globales:**
- `window.prepararEliminar(id)` - Abre modal (llamada desde HTML)

**Elementos DOM usados:**
- `#tablaPersonas` - Tbody de la tabla
- `#modalConfirmar` - Modal de confirmación
- `#detallePersona` - Contenedor de detalles
- `#btnConfirmarEliminar` - Botón de confirmar
- `#inputBuscar` - Campo de búsqueda

---

## 🗑️ Archivos Eliminados

### ❌ `enviar.js` (ELIMINADO)
**Razón:** Código obsoleto reemplazado por `api.js` + archivos específicos por vista

**Funciones que tenía:**
- `enviarJsonAJAX()` ❌ → Ahora en `PersonasAPI.crear()` + `crear.js`
- `enviarJsonFetch()` ❌ → Ahora en `PersonasAPI.crear()` + `crear.js`

---

## 📊 Comparación: Antes vs Después

### ❌ ANTES (Código Duplicado)

```
crear.php
  └─ <script> inline (70 líneas)
     └─ enviar.js (65 líneas duplicadas)

leer.php
  └─ <script> inline (120 líneas)

actualizar.php
  └─ <script> inline (80 líneas)

eliminar.php
  └─ <script> inline (170 líneas)

Total: ~505 líneas inline + 65 líneas en archivo
```

### ✅ AHORA (Modular y Limpio)

```
crear.php
  └─ <script src="crear.js"></script>

leer.php
  └─ <script src="leer.js"></script>

actualizar.php
  └─ <script src="actualizar.js"></script>

eliminar.php
  └─ <script src="eliminar.js"></script>

api.js (400 líneas) → Compartido
utils.js (150 líneas) → Compartido

Total: 0 líneas inline + archivos modulares separados
```

---

## 🎯 Beneficios de la Nueva Estructura

### ✅ Separación de Responsabilidades
- Cada archivo tiene una única responsabilidad
- Fácil de entender y mantener

### ✅ Reutilización de Código
- `api.js` y `utils.js` se comparten entre todas las vistas
- No hay duplicación de código

### ✅ Facilidad de Debugging
- Los errores se localizan fácilmente por archivo
- Stack traces más claros

### ✅ Mejora en Caché del Navegador
- Los módulos compartidos se cachean una sola vez
- Mejora el rendimiento en navegación

### ✅ Escalabilidad
- Fácil agregar nuevas vistas sin tocar código existente
- Fácil modificar una vista sin afectar otras

### ✅ Testing
- Cada módulo puede testearse independientemente
- Funciones puras en `utils.js` son fáciles de testear

---

## 🔄 Cómo Agregar una Nueva Vista

Si necesitas crear una nueva vista (ej: `buscar.php`):

1. **Crear la vista PHP**: `php/buscar.php`
   ```html
   <!-- ... HTML ... -->
   <script src="/js/bootstrap.bundle.min.js"></script>
   <script src="/js/utils.js"></script>
   <script src="/js/api.js"></script>
   <script src="/js/buscar.js"></script>
   ```

2. **Crear el JavaScript específico**: `js/buscar.js`
   ```javascript
   document.addEventListener('DOMContentLoaded', () => {
       // Usar PersonasAPI.leer() para obtener datos
       // Usar Utils.mostrarMensaje() para feedback
       // Tu lógica específica aquí
   });
   ```

3. **Actualizar `index.html`** con el enlace a la nueva vista

¡Listo! No necesitas modificar `api.js` ni `utils.js`

---

## 📖 Referencias Rápidas

### Para modificar la API de comunicación
→ Editar `js/api.js`

### Para agregar utilidades comunes
→ Editar `js/utils.js`

### Para modificar comportamiento de una vista
→ Editar `js/[vista].js` correspondiente

### Para modificar la UI de una vista
→ Editar `php/[vista].php`

### Para modificar endpoints del backend
→ Editar `php/api_*.php` o `php/procesar*.php`

---

## 🎓 Conclusión

La nueva estructura es:
- ✅ **Modular**: Cada archivo tiene su propósito
- ✅ **Mantenible**: Fácil de entender y modificar
- ✅ **Escalable**: Fácil agregar nuevas funcionalidades
- ✅ **Limpia**: Sin código duplicado o archivos obsoletos
- ✅ **Profesional**: Sigue mejores prácticas de desarrollo web

---

**Fecha de reorganización:** 30 de Septiembre de 2025  
**Versión:** 2.1.0 - Estructura Optimizada
