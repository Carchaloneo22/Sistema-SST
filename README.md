# Sistema de Gestión de SST (Seguridad y Salud en el Trabajo)

Sistema completo de gestión de riesgos laborales desarrollado con PHP, MySQL, HTML, CSS y JavaScript.

## 🎯 Características Principales

### Funcionalidades del Sistema

1. **Identificación de Riesgos**
   - Reconocimiento sistemático de peligros
   - Clasificación por áreas y procesos
   - Categorización por tipos de riesgo (13 tipos predefinidos)

2. **Evaluación de Riesgos**
   - Matriz de probabilidad vs impacto (escala 1-5)
   - Cálculo automático del nivel de riesgo
   - Categorización automática (Bajo, Medio, Alto, Extremo)

3. **Priorización de Riesgos**
   - Ordenamiento automático por criticidad
   - Indicadores visuales de categoría
   - Filtrado avanzado por múltiples criterios

4. **Gestión de Riesgos**
   - Controles de ingeniería, administrativos y EPP
   - Seguimiento de acciones de control
   - Historial de cambios completo

5. **Dashboard Ejecutivo**
   - Estadísticas en tiempo real
   - Gráficos interactivos (Chart.js)
   - Visualización por categorías, tipos y áreas
   - Indicadores clave de desempeño

## 🔐 Usuarios del Sistema

El sistema cuenta con dos niveles de acceso:

### Administrador
- **Usuario:** `admin`
- **Contraseña:** `admin123`
- **Permisos:** Acceso completo (crear, editar, eliminar riesgos)

### Invitado
- **Usuario:** `invitado`
- **Contraseña:** `invitado123`
- **Permisos:** Solo visualización del dashboard

## 📋 Requisitos Previos

- **Servidor Web:** Apache 2.4+ con mod_rewrite
- **PHP:** 7.4 o superior
- **MySQL:** 5.7 o superior (o MariaDB 10.3+)
- **Extensiones PHP requeridas:**
  - PDO
  - pdo_mysql
  - mbstring
  - json

## 🚀 Instalación

### Paso 1: Configurar la Base de Datos

1. Crear la base de datos en MySQL:
```sql
CREATE DATABASE sst_sistema CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Importar el archivo `database.sql`:
```bash
mysql -u root -p sst_sistema < database.sql
```

O desde phpMyAdmin:
- Seleccionar la base de datos `sst_sistema`
- Ir a la pestaña "Importar"
- Seleccionar el archivo `database.sql`
- Hacer clic en "Continuar"

### Paso 2: Configurar la Conexión

Editar el archivo `config.php` y ajustar las credenciales de la base de datos:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'sst_sistema');
define('DB_USER', 'root');          // Cambiar según tu configuración
define('DB_PASS', '');               // Cambiar según tu configuración
```

### Paso 3: Copiar Archivos al Servidor

Copiar todos los archivos del sistema a la carpeta del servidor web:

```
htdocs/sst/          (Windows - XAMPP)
www/sst/             (Windows - WAMP)
/var/www/html/sst/   (Linux)
```

### Paso 4: Configurar Permisos (Solo Linux)

```bash
sudo chown -R www-data:www-data /var/www/html/sst
sudo chmod -R 755 /var/www/html/sst
```

### Paso 5: Acceder al Sistema

Abrir en el navegador:
```
http://localhost/sst/login.php
```

## 📁 Estructura de Archivos

```
sst/
├── config.php              # Configuración de base de datos
├── login.php               # Página de inicio de sesión
├── logout.php              # Cierre de sesión
├── dashboard.php           # Dashboard principal
├── riesgos.php            # Gestión de matriz de riesgos
├── api_riesgos.php        # API REST para riesgos
├── database.sql           # Script de base de datos
├── css/
│   └── style.css          # Estilos CSS
├── js/
│   ├── dashboard.js       # JavaScript del dashboard
│   └── riesgos.js         # JavaScript de gestión de riesgos
└── includes/
    └── header.php         # Header reutilizable
```

## 🗄️ Estructura de Base de Datos

### Tablas Principales

1. **usuarios** - Gestión de usuarios del sistema
2. **areas** - Áreas de la organización
3. **procesos** - Procesos por área
4. **tipos_riesgo** - Catálogo de tipos de riesgo (13 tipos según normativa colombiana)
5. **matriz_riesgos** - Registro de riesgos identificados
6. **acciones_control** - Acciones para mitigar riesgos
7. **historial_cambios** - Auditoría de cambios
8. **indicadores** - Indicadores de SST

### Funciones y Procedimientos

- `obtener_color_riesgo()` - Color según categoría
- `calcular_riesgo_residual()` - Cálculo de riesgo después de controles
- `texto_probabilidad()` - Descripción textual de probabilidad
- `texto_impacto()` - Descripción textual de impacto
- `sp_estadisticas_dashboard()` - Estadísticas para dashboard
- `sp_riesgos_por_tipo()` - Agrupación por tipo
- `sp_riesgos_por_area()` - Agrupación por área

### Triggers (Disparadores)

- `tr_matriz_riesgos_after_insert` - Registra creación de riesgos
- `tr_matriz_riesgos_after_update` - Registra modificaciones
- `tr_usuarios_update_acceso` - Actualiza último acceso
- `tr_acciones_control_before_insert` - Valida fechas de acciones

## 🎨 Tipos de Riesgo Preconfigurados

Según la normativa colombiana (Decreto 1072 de 2015):

1. **Riesgo Biológico (BIO)** - Exposición a microorganismos
2. **Riesgo Físico (FIS)** - Ruido, vibración, temperatura
3. **Riesgo Químico (QUI)** - Sustancias químicas
4. **Riesgo Psicosocial (PSI)** - Estrés laboral, carga mental
5. **Riesgo Biomecánico (BIM)** - Posturas, movimientos repetitivos
6. **Riesgo Eléctrico (ELE)** - Contacto con corriente eléctrica
7. **Riesgo Mecánico (MEC)** - Atrapamiento, corte, golpes
8. **Riesgo Locativo (LOC)** - Condiciones de instalaciones
9. **Riesgo de Incendio (INC)** - Fuego y explosión
10. **Riesgo Natural (NAT)** - Fenómenos naturales
11. **Riesgo Tecnológico (TEC)** - Fallas en sistemas
12. **Riesgo de Tránsito (TRA)** - Accidentes de tránsito
13. **Riesgo Público (PUB)** - Robos, orden público

## 📊 Matriz de Evaluación

### Escala de Probabilidad (1-5)

- **1 - Rara:** Puede ocurrir solo en circunstancias excepcionales
- **2 - Poco probable:** Puede ocurrir en algún momento
- **3 - Posible:** Podría ocurrir en algún momento
- **4 - Probable:** Probablemente ocurrirá en la mayoría de circunstancias
- **5 - Muy probable:** Se espera que ocurra en la mayoría de circunstancias

### Escala de Impacto (1-5)

- **1 - Leve:** Lesiones menores, primeros auxilios
- **2 - Menor:** Lesiones que requieren atención médica
- **3 - Moderado:** Lesiones con incapacidad temporal
- **4 - Grave:** Lesiones graves, incapacidad permanente
- **5 - Catastrófico:** Muerte o múltiples fatalidades

### Categorización del Riesgo

- **Nivel 1-5:** BAJO (Verde)
- **Nivel 6-12:** MEDIO (Amarillo)
- **Nivel 13-20:** ALTO (Naranja)
- **Nivel 21-25:** EXTREMO (Rojo)

## 🔧 Solución de Problemas

### Error de conexión a la base de datos

- Verificar que MySQL esté corriendo
- Confirmar las credenciales en `config.php`
- Asegurarse de que la base de datos existe

### Las contraseñas no funcionan

Las contraseñas están hasheadas con `password_hash()` de PHP. Si necesita crear nuevas contraseñas:

```php
echo password_hash('nueva_contraseña', PASSWORD_DEFAULT);
```

### Los gráficos no se muestran

- Verificar que Chart.js se cargue correctamente
- Revisar la consola del navegador para errores JavaScript
- Asegurarse de que haya datos en la base de datos

### Problemas con caracteres especiales

- Verificar que la base de datos use `utf8mb4`
- Confirmar que PHP tenga la extensión `mbstring`
- Revisar el charset en las cabeceras HTTP

## 📝 Notas Importantes

1. **Seguridad:**
   - Cambiar las contraseñas por defecto en producción
   - Usar HTTPS en entornos de producción
   - Implementar límites de intentos de login

2. **Respaldos:**
   - Hacer backups regulares de la base de datos
   - Guardar copias de seguridad de los archivos

3. **Personalización:**
   - Los tipos de riesgo pueden editarse según la organización
   - Las áreas y procesos deben configurarse según la estructura de la empresa
   - Los colores y estilos se pueden modificar en `style.css`

## 🆘 Soporte

Para reportar problemas o solicitar funcionalidades:
- Revisar la documentación en el código
- Verificar los comentarios en los archivos PHP
- Consultar los procedimientos almacenados en la base de datos

## 📄 Licencia

Este sistema se proporciona como está, sin garantías de ningún tipo.

## 🔄 Actualizaciones Futuras

Funcionalidades planeadas:
- Exportación de reportes a PDF
- Gráficos adicionales de tendencias
- Sistema de notificaciones por correo
- Módulo de capacitaciones
- Integración con sistemas externos

---

**Versión:** 1.0.0  
**Fecha:** 2024  
**Desarrollado para:** Gestión de Seguridad y Salud en el Trabajo
