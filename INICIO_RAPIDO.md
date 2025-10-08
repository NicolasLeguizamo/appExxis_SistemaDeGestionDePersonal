# 🚀 Inicio Rápido - Sistema CRUD de Personas

## Instalación en 5 Minutos

### Paso 1: Verificar Requisitos
```bash
php --version   # Debe ser PHP 8.0+
mysql --version # Debe ser MySQL 5.7+
```

### Paso 2: Configurar Base de Datos
```bash
# Importar el esquema
mysql -u root -p < SQL/persona.sql

# O manualmente
mysql -u root -p
> source SQL/persona.sql;
> exit;
```

### Paso 3: Configurar Conexión
Edita `php/link.php`:
```php
$server = 'localhost';  // o 'db' si usas Docker
$user = 'root';         // tu usuario
$clave = 'tu_password'; // tu contraseña
$db = 'ejercicioclase';
```

### Paso 4: Iniciar Servidor
```bash
# Opción 1: PHP Built-in Server
php -S localhost:8000

# Opción 2: Apache/Nginx
# Configurar VirtualHost apuntando a la carpeta del proyecto
```

### Paso 5: Abrir en Navegador
```
http://localhost:8000/index.html
```

## ✅ Verificación Rápida

### Probar Crear
1. Click en "Crear Persona"
2. Completa el formulario
3. Selecciona Fetch o AJAX
4. Click "Crear Persona"
5. Debe mostrar mensaje de éxito ✓

### Probar Leer
1. Click en "Ver Personas"
2. Debe mostrar listado de personas
3. Usa el campo de búsqueda
4. Click en "Refrescar"

### Probar Actualizar
1. Click en "Editar Personas"
2. Modifica algún campo
3. Click "Guardar cambios"
4. Debe mostrar confirmación ✓

### Probar Eliminar
1. Click en "Borrar Personas"
2. Click en "Eliminar" de alguna persona
3. Confirma en el modal
4. Persona debe ser eliminada ✓

## 🐛 Solución de Problemas Comunes

### Error: "conexión no establecida"
**Problema:** Credenciales incorrectas en `link.php`
**Solución:** Verifica usuario, password y nombre de BD

### Error: "Table 'personas' doesn't exist"
**Problema:** Base de datos no importada
**Solución:** Ejecuta `SQL/persona.sql`

### Error: 404 en archivos CSS/JS
**Problema:** Rutas absolutas vs relativas
**Solución:** 
```php
// Si usas servidor en /app, cambiar en todas las vistas:
// DE:  href="/css/bootstrap.min.css"
// A:   href="css/bootstrap.min.css"  (quitar la barra inicial)
```

### Error: Prepared statement failed
**Problema:** Extensión MySQLi no habilitada
**Solución:** 
```bash
# En php.ini, descomentar:
extension=mysqli
# Reiniciar servidor
```


### Docker (Opcional)
Si prefieres usar Docker:
```yaml
# docker-compose.yml
version: '3'
services:
  web:
    image: php:8.2-apache
    volumes:
      - ./:/var/www/html
    ports:
      - "8000:80"
  db:
    image: mysql:9.0
    environment:
      MYSQL_ROOT_PASSWORD: Root*Pass123
      MYSQL_DATABASE: ejercicioclase
    ports:
      - "3306:3306"
```

## 📱 Probar en Dispositivos Móviles

### Con Servidor Local
1. Encontrar tu IP local:
   ```bash
   # Linux/Mac
   ifconfig | grep inet
   
   # Windows
   ipconfig
   ```

2. En móvil, abrir:
   ```
   http://TU_IP:8000/index.html
   # Ejemplo: http://192.168.1.100:8000/index.html
   ```


## 💡 Tips de Uso

- Los campos con **<span style="color:red">*</span>** son obligatorios
- **Identificación** y **Correo** deben ser únicos
- La **búsqueda** filtra por cualquier campo
- Los **mensajes** se auto-ocultan después de 5 segundos
- El botón **Refrescar** recarga datos desde la BD

## 📊 Datos de Prueba Incluidos

El archivo SQL incluye 3 personas de ejemplo:
- Edisson Medina (123@14.com)
- Andres Castellanos (123@32.com)
- Camilo Parra (321@50.com)

Puedes eliminarlos o crear más según necesites.

## ✨ Características Destacadas

- ✅ Doble método: **Fetch API** y **AJAX** (prueba ambos!)
- ✅ **Búsqueda instantánea** sin recargar página
- ✅ **Validación** en tiempo real
- ✅ **Confirmaciones** antes de eliminar
- ✅ **Feedback visual** en todas las operaciones
- ✅ **Responsive** - funciona en móviles
