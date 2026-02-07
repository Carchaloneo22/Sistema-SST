# INSTALACIÓN RÁPIDA - Sistema de Gestión SST

## ⚡ Instalación en 5 Pasos

### 1️⃣ Crear Base de Datos

Abrir phpMyAdmin o MySQL y ejecutar:

```sql
CREATE DATABASE sst_sistema CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2️⃣ Importar Datos

Importar el archivo `database.sql` en la base de datos recién creada.

### 3️⃣ Configurar Conexión

Editar `config.php` líneas 8-11:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'sst_sistema');
define('DB_USER', 'root');        // ← Cambiar si es necesario
define('DB_PASS', '');             // ← Agregar contraseña si es necesario
```

### 4️⃣ Copiar Archivos

Copiar todos los archivos a la carpeta del servidor web:
- **XAMPP (Windows):** `C:\xampp\htdocs\sst\`
- **WAMP (Windows):** `C:\wamp64\www\sst\`
- **Linux:** `/var/www/html/sst/`

### 5️⃣ Acceder al Sistema

Abrir en navegador: `http://localhost/sst/login.php`

## 🔑 Credenciales de Acceso

### Administrador (Acceso Total)
- **Usuario:** admin
- **Contraseña:** admin123

### Invitado (Solo Lectura)
- **Usuario:** invitado
- **Contraseña:** invitado123

## ✅ Verificación

Si todo está correcto, deberías ver:
1. La página de login con el formulario
2. Al iniciar sesión, el dashboard con gráficos
3. Para admin: menú con "Matriz de Riesgos"

## 🚨 Problemas Comunes

### "Error de conexión a la base de datos"
→ Verificar que MySQL esté corriendo
→ Revisar credenciales en `config.php`

### "Usuario o contraseña incorrectos"
→ Asegurarse de haber importado `database.sql` correctamente
→ Las credenciales son case-sensitive (admin, no Admin)

### "Página en blanco"
→ Activar display_errors en PHP
→ Revisar logs de error de Apache/PHP

### Los gráficos no aparecen
→ Verificar conexión a internet (Chart.js se carga desde CDN)
→ Revisar consola del navegador (F12)

## 📂 Estructura de Carpetas

```
sst/
├── config.php           # ← Configurar AQUÍ
├── login.php            # Página de inicio
├── dashboard.php        # Dashboard principal
├── riesgos.php         # Gestión de riesgos
├── database.sql        # ← Importar en MySQL
├── css/
│   └── style.css
├── js/
│   ├── dashboard.js
│   └── riesgos.js
└── includes/
    └── header.php
```

## 🔧 Configuración Adicional (Opcional)

### Cambiar Zona Horaria

En `config.php` línea 13:

```php
define('TIMEZONE', 'America/Bogota');  // Cambiar según ubicación
```

### Tiempo de Sesión

En `config.php` línea 16:

```php
define('SESSION_LIFETIME', 3600);  // 3600 = 1 hora
```

## 📊 Datos de Ejemplo

El sistema viene con datos precargados:
- ✅ 5 áreas (Producción, Mantenimiento, Logística, etc.)
- ✅ 6 procesos
- ✅ 13 tipos de riesgo (según normativa colombiana)
- ✅ 7 riesgos de ejemplo
- ✅ 4 acciones de control

Puedes **editar o eliminar** estos datos desde el sistema.

## 🎯 Primeros Pasos Después de Instalar

1. ✅ Iniciar sesión como **admin**
2. ✅ Revisar el **Dashboard** para ver las estadísticas
3. ✅ Ir a **Matriz de Riesgos** para ver los riesgos existentes
4. ✅ Crear un **nuevo riesgo** de prueba
5. ✅ Editar las **áreas y procesos** según tu organización

## 💡 Tips

- Usa **Chrome, Firefox o Edge** para mejor experiencia
- Los filtros en "Matriz de Riesgos" ayudan a buscar riesgos específicos
- Los gráficos son interactivos (puedes hacer hover para ver detalles)
- El historial de cambios registra todas las modificaciones

## 📞 ¿Necesitas Ayuda?

1. Revisa el archivo `README.md` completo
2. Verifica los comentarios en el código PHP
3. Consulta la estructura de la base de datos en `database.sql`

---

**¡Listo para usar!** 🚀

Sistema versión 1.0.0 | Desarrollado para Gestión de SST
