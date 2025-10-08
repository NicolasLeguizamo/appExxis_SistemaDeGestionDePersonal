# Sistema CRUD de Personas

## 📋 Descripción

Sistema completo de gestión de personas (CRUD: Create, Read, Update, Delete) desarrollado con tecnologías web modernas. El proyecto demuestra el uso de diferentes métodos de comunicación con el servidor (Fetch API y AJAX) manteniendo consistencia en la interfaz y arquitectura del código.

## 🚀 Características

### Funcionalidades Principales

- ✅ **Crear**: Formulario para registrar nuevas personas con validación
- 📖 **Leer**: Listado completo con búsqueda en tiempo real
- ✏️ **Actualizar**: Edición masiva de registros existentes
- 🗑️ **Eliminar**: Eliminación de registros con confirmación

### Características Técnicas

- **Dual Communication**: Soporta tanto Fetch API como XMLHttpRequest (AJAX)
- **Seguridad**: Prepared statements en todas las consultas SQL
- **Validación**: Validación en frontend y backend
- **Responsive**: Interfaz adaptativa con Bootstrap 5
- **Modular**: Código JavaScript organizado en módulos reutilizables
- **Búsqueda**: Filtrado en tiempo real sin recarga de página

## 🛠️ Tecnologías Utilizadas

- **Frontend**:
  - HTML5
  - Bootstrap 5.3
  - JavaScript ES6+ (Vanilla JS, sin frameworks)
  
- **Backend**:
  - PHP 8.x
  - MySQL 9.4
  - MySQLi con prepared statements

## 📦 Instalación

### Requisitos Previos

- Servidor web (Apache/Nginx)
- PHP 8.0 o superior
- MySQL 9.0 o superior
- Extensión MySQLi habilitada

### Pasos de Instalación

1. **Clonar o copiar el proyecto**
   ```bash
   git clone [URL_DEL_REPO]
   cd app
   ```

2. **Configurar la base de datos**
   ```bash
   mysql -u root -p < SQL/persona.sql
   ```

3. **Configurar conexión a BD**
   
   Editar `php/link.php` con tus credenciales:
   ```php
   $server = 'localhost';  // o 'db' si usas Docker
   $user = 'root';
   $clave = 'tu_contraseña';
   $db = 'ejercicioclase';
   ```

4. **Iniciar servidor web**
   
   Si usas PHP built-in server:
   ```bash
   php -S localhost:8000
   ```
   
   Luego abre: `http://localhost:8000/index.html`

## 💻 Uso

### Crear Persona

1. Desde el menú principal, click en "Crear"
2. Completa el formulario con los datos requeridos
3. Selecciona el método de envío (Fetch o AJAX)
4. Click en "Crear Persona"

### Leer Personas

1. Click en "Leer" desde el menú principal
2. Se carga automáticamente el listado completo
3. Usa el campo de búsqueda para filtrar registros
4. Click en "Refrescar" para recargar datos

### Actualizar Personas

1. Click en "Actualizar"
2. Modifica los campos deseados en la tabla
3. La última fila permite crear nuevas personas
4. Click en "Guardar cambios"

### Eliminar Persona

1. Click en "Borrar"
2. En la tabla, click en "Eliminar" de la persona deseada
3. Confirma la eliminación en el modal
4. La persona será eliminada del sistema

## 🔧 Arquitectura Modular

### Módulo API (`js/api.js`)

Centraliza todas las comunicaciones con el servidor:

```javascript
// Ejemplo de uso
const resultado = await PersonasAPI.leer('fetch');
const eliminado = await PersonasAPI.eliminar(id, 'ajax');
```

### Módulo Utils (`js/utils.js`)

Funciones utilitarias reutilizables:

```javascript
// Mostrar mensajes
Utils.mostrarMensaje('msg', 'success', 'Operación exitosa');

// Validar email
Utils.validarEmail('correo@ejemplo.com');

// Escapar HTML
Utils.escaparHTML('<script>alert("XSS")</script>');
```

## 🔒 Seguridad

### Medidas Implementadas

1. **Prepared Statements**: Todas las consultas SQL usan parámetros vinculados
2. **Validación Backend**: Validación de datos en PHP antes de insertar/actualizar
3. **Escape de HTML**: Prevención de XSS en la salida
4. **Validación Frontend**: Validación HTML5 + JavaScript custom
5. **UNIQUE Constraints**: Prevención de duplicados en BD

### Ejemplo de Prepared Statement

```php
$stmt = $link->prepare("INSERT INTO personas (identificacion, nombres, apellidos, correo, telefono) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param('sssss', $identificacion, $nombres, $apellidos, $correo, $telefono);
$stmt->execute();
```

## 📊 Esquema de Base de Datos

```sql
CREATE TABLE `personas` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `identificacion` VARCHAR(20) NOT NULL,
    `nombres` VARCHAR(100) NOT NULL,
    `apellidos` VARCHAR(100) NOT NULL,
    `correo` VARCHAR(150) NOT NULL,
    `telefono` VARCHAR(30) NULL,
    `creado_en` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `actualizado_en` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_personas_identificacion` (`identificacion`),
    UNIQUE KEY `uq_personas_correo` (`correo`),
    INDEX `idx_personas_apellidos` (`apellidos`),
    INDEX `idx_personas_nombres` (`nombres`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

## 🎨 Características de UI/UX

- **Feedback Visual**: Mensajes de éxito/error con auto-ocultado
- **Loading States**: Spinners durante operaciones asíncronas
- **Confirmaciones**: Modales de confirmación para acciones destructivas
- **Búsqueda en Tiempo Real**: Sin necesidad de submit
- **Responsive Design**: Adaptable a móviles y tablets
- **Iconografía**: Emojis y símbolos para mejor UX
- **Color Coding**: Colores consistentes por tipo de operación
  - 🟢 Verde: Crear
  - 🔵 Azul: Leer
  - 🟡 Amarillo: Actualizar
  - 🔴 Rojo: Eliminar

## 🔄 API Endpoints

### Crear

- **Fetch**: `POST /php/procesarFETCH.php`
- **AJAX**: `GET /php/procesarAJAX.php?jsn={json}`

### Leer

- **Fetch/AJAX**: `GET /php/api_leer.php`
- **Lectura Individual**: `GET /php/api_leer.php?id={id}`

### Actualizar

- **Fetch**: `POST /php/guardar_personas.php`
- **AJAX**: `GET /php/guardar_personas.php?jsn={json}`

### Eliminar

- **Fetch**: `POST /php/api_eliminar.php`
- **AJAX**: `GET /php/api_eliminar.php?jsn={json}`

## 🧪 Testing

### Probar Fetch vs AJAX

Cada vista incluye radio buttons para alternar entre métodos:
- Selecciona "Fetch" o "AJAX"
- Realiza la operación
- Verifica que ambos métodos funcionen correctamente

### Datos de Prueba

El script SQL incluye datos iniciales:
```sql
- Edisson Medina (123@14.com)
- Andres Castellanos (123@32.com)
- Camilo Parra (321@50.com)
```

## 📝 Mejoras Implementadas en la Refactorización

### ✅ Completadas

1. **Vista de Lectura (`leer.php`)**
   - Listado completo de personas
   - Búsqueda en tiempo real
   - Formato de fechas legible
   - Contador de registros

2. **Vista de Eliminación (`eliminar.php`)**
   - Listado con botones de eliminar
   - Modal de confirmación
   - Búsqueda en tiempo real
   - Mensajes informativos

3. **Módulos JavaScript**
   - `api.js`: Comunicación centralizada
   - `utils.js`: Funciones utilitarias

4. **APIs Backend**
   - `api_leer.php`: Endpoint RESTful de lectura
   - `api_eliminar.php`: Endpoint RESTful de eliminación

5. **Seguridad**
   - Prepared statements en todos los endpoints
   - Validación de datos
   - Escape de HTML

6. **Consistencia**
   - Misma estructura HTML en todas las vistas
   - Mismo estilo de mensajes
   - Misma nomenclatura de funciones
   - Mismos colores por operación

## 🐛 Resolución de Problemas

### Error de conexión a BD

```
Verifica las credenciales en php/link.php
Asegúrate que MySQL esté ejecutándose
Verifica que la BD 'ejercicioclase' exista
```

### Error de rutas CSS/JS

```
Si usas servidor local, verifica las rutas:
- Cambia /css/ por css/ si es necesario
- Cambia /js/ por js/ si es necesario
```

### Error de duplicados

```
Verifica que identificación y correo sean únicos
El sistema previene duplicados por diseño
```

## 🚧 Futuras Mejoras

- [ ] Paginación para grandes conjuntos de datos
- [ ] Exportar a CSV/Excel
- [ ] Importar desde archivos
- [ ] Historial de cambios (audit log)
- [ ] Autenticación de usuarios
- [ ] Roles y permisos
- [ ] API REST completa con JSON
- [ ] Frontend con framework moderno (Vue/React)

## 👥 Autor

- Nicolás Leonardo Leguízamo Daza
- Edisson Steven Medina Solaque
- Lisseth Viviana Hernandez Pinzon

## 📄 Licencia

Este proyecto es de uso educativo.

---
