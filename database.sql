-- =====================================================
-- SISTEMA DE GESTIÓN DE SST (Seguridad y Salud en el Trabajo)
-- Base de datos completa con funciones y disparadores
-- =====================================================

-- Crear base de datos
CREATE DATABASE IF NOT EXISTS sst_sistema CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sst_sistema;

-- =====================================================
-- TABLA: usuarios
-- =====================================================
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    rol ENUM('administrador', 'invitado') NOT NULL,
    nombre_completo VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ultimo_acceso TIMESTAMP NULL,
    activo BOOLEAN DEFAULT TRUE,
    INDEX idx_username (username),
    INDEX idx_rol (rol)
) ENGINE=InnoDB;

-- =====================================================
-- TABLA: areas
-- =====================================================
CREATE TABLE areas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    responsable VARCHAR(100),
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    activo BOOLEAN DEFAULT TRUE,
    INDEX idx_nombre (nombre)
) ENGINE=InnoDB;

-- =====================================================
-- TABLA: procesos
-- =====================================================
CREATE TABLE procesos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    area_id INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    activo BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (area_id) REFERENCES areas(id) ON DELETE CASCADE,
    INDEX idx_area (area_id)
) ENGINE=InnoDB;

-- =====================================================
-- TABLA: tipos_riesgo
-- =====================================================
CREATE TABLE tipos_riesgo (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    codigo VARCHAR(20) NOT NULL UNIQUE,
    descripcion TEXT,
    color VARCHAR(7) DEFAULT '#6c757d',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    activo BOOLEAN DEFAULT TRUE,
    INDEX idx_codigo (codigo)
) ENGINE=InnoDB;

-- =====================================================
-- TABLA: matriz_riesgos
-- =====================================================
CREATE TABLE matriz_riesgos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    area_id INT NOT NULL,
    proceso_id INT,
    tipo_riesgo_id INT NOT NULL,
    peligro TEXT NOT NULL,
    descripcion TEXT,
    
    -- Probabilidad (escala 1-5)
    probabilidad INT NOT NULL CHECK (probabilidad BETWEEN 1 AND 5),
    
    -- Impacto/Severidad (escala 1-5)
    impacto INT NOT NULL CHECK (impacto BETWEEN 1 AND 5),
    
    -- Nivel de riesgo calculado (probabilidad x impacto)
    nivel_riesgo INT GENERATED ALWAYS AS (probabilidad * impacto) STORED,
    
    -- Categorización automática
    categoria_riesgo VARCHAR(20) AS (
        CASE 
            WHEN (probabilidad * impacto) <= 5 THEN 'BAJO'
            WHEN (probabilidad * impacto) <= 12 THEN 'MEDIO'
            WHEN (probabilidad * impacto) <= 20 THEN 'ALTO'
            ELSE 'EXTREMO'
        END
    ) STORED,
    
    -- Exposición
    frecuencia_exposicion ENUM('Esporádica', 'Ocasional', 'Frecuente', 'Continua') NOT NULL,
    numero_trabajadores_expuestos INT NOT NULL DEFAULT 1,
    
    -- Controles existentes
    controles_actuales TEXT,
    
    -- Medidas de control propuestas
    eliminacion TEXT,
    sustitucion TEXT,
    controles_ingenieria TEXT,
    controles_administrativos TEXT,
    equipos_proteccion TEXT,
    
    -- Estado y seguimiento
    estado ENUM('Identificado', 'En evaluación', 'Controlado', 'Cerrado') DEFAULT 'Identificado',
    prioridad INT AS (
        CASE categoria_riesgo
            WHEN 'EXTREMO' THEN 1
            WHEN 'ALTO' THEN 2
            WHEN 'MEDIO' THEN 3
            ELSE 4
        END
    ) STORED,
    
    -- Responsable y fechas
    responsable VARCHAR(100),
    fecha_identificacion DATE NOT NULL,
    fecha_evaluacion DATE,
    fecha_control DATE,
    fecha_verificacion DATE,
    
    -- Observaciones
    observaciones TEXT,
    
    -- Metadata
    creado_por INT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    modificado_por INT,
    fecha_modificacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    activo BOOLEAN DEFAULT TRUE,
    
    FOREIGN KEY (area_id) REFERENCES areas(id) ON DELETE CASCADE,
    FOREIGN KEY (proceso_id) REFERENCES procesos(id) ON DELETE SET NULL,
    FOREIGN KEY (tipo_riesgo_id) REFERENCES tipos_riesgo(id) ON DELETE RESTRICT,
    FOREIGN KEY (creado_por) REFERENCES usuarios(id) ON DELETE SET NULL,
    FOREIGN KEY (modificado_por) REFERENCES usuarios(id) ON DELETE SET NULL,
    
    INDEX idx_categoria (categoria_riesgo),
    INDEX idx_nivel (nivel_riesgo),
    INDEX idx_estado (estado),
    INDEX idx_fecha_identificacion (fecha_identificacion),
    INDEX idx_area_tipo (area_id, tipo_riesgo_id)
) ENGINE=InnoDB;

-- =====================================================
-- TABLA: historial_cambios
-- =====================================================
CREATE TABLE historial_cambios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    riesgo_id INT NOT NULL,
    usuario_id INT,
    accion ENUM('Creación', 'Modificación', 'Cambio de estado', 'Eliminación') NOT NULL,
    campo_modificado VARCHAR(100),
    valor_anterior TEXT,
    valor_nuevo TEXT,
    fecha_cambio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ip_address VARCHAR(45),
    
    FOREIGN KEY (riesgo_id) REFERENCES matriz_riesgos(id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL,
    
    INDEX idx_riesgo (riesgo_id),
    INDEX idx_fecha (fecha_cambio)
) ENGINE=InnoDB;

-- =====================================================
-- TABLA: acciones_control
-- =====================================================
CREATE TABLE acciones_control (
    id INT AUTO_INCREMENT PRIMARY KEY,
    riesgo_id INT NOT NULL,
    descripcion TEXT NOT NULL,
    tipo_control ENUM('Eliminación', 'Sustitución', 'Ingeniería', 'Administrativo', 'EPP') NOT NULL,
    responsable VARCHAR(100),
    fecha_inicio DATE,
    fecha_limite DATE,
    fecha_completado DATE,
    estado ENUM('Pendiente', 'En progreso', 'Completado', 'Cancelado') DEFAULT 'Pendiente',
    costo_estimado DECIMAL(12,2),
    observaciones TEXT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (riesgo_id) REFERENCES matriz_riesgos(id) ON DELETE CASCADE,
    INDEX idx_estado (estado),
    INDEX idx_fecha_limite (fecha_limite)
) ENGINE=InnoDB;

-- =====================================================
-- TABLA: indicadores
-- =====================================================
CREATE TABLE indicadores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fecha_registro DATE NOT NULL,
    total_trabajadores INT NOT NULL DEFAULT 0,
    horas_trabajadas DECIMAL(12,2) NOT NULL DEFAULT 0,
    accidentes_trabajo INT NOT NULL DEFAULT 0,
    dias_perdidos INT NOT NULL DEFAULT 0,
    enfermedades_laborales INT NOT NULL DEFAULT 0,
    incidentes_reportados INT NOT NULL DEFAULT 0,
    capacitaciones_realizadas INT NOT NULL DEFAULT 0,
    observaciones TEXT,
    
    -- Índices calculados
    indice_frecuencia DECIMAL(10,2) AS (
        CASE WHEN horas_trabajadas > 0 
        THEN (accidentes_trabajo * 200000) / horas_trabajadas 
        ELSE 0 END
    ) STORED,
    
    indice_severidad DECIMAL(10,2) AS (
        CASE WHEN horas_trabajadas > 0 
        THEN (dias_perdidos * 200000) / horas_trabajadas 
        ELSE 0 END
    ) STORED,
    
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY idx_fecha (fecha_registro)
) ENGINE=InnoDB;

-- =====================================================
-- FUNCIONES ALMACENADAS
-- =====================================================

-- Función para obtener el color según la categoría de riesgo
DELIMITER $$
CREATE FUNCTION obtener_color_riesgo(categoria VARCHAR(20))
RETURNS VARCHAR(7)
DETERMINISTIC
BEGIN
    RETURN CASE categoria
        WHEN 'BAJO' THEN '#28a745'
        WHEN 'MEDIO' THEN '#ffc107'
        WHEN 'ALTO' THEN '#fd7e14'
        WHEN 'EXTREMO' THEN '#dc3545'
        ELSE '#6c757d'
    END;
END$$
DELIMITER ;

-- Función para calcular nivel de riesgo residual
DELIMITER $$
CREATE FUNCTION calcular_riesgo_residual(
    probabilidad_inicial INT,
    impacto_inicial INT,
    efectividad_controles INT
)
RETURNS INT
DETERMINISTIC
BEGIN
    DECLARE factor_reduccion DECIMAL(3,2);
    DECLARE riesgo_residual INT;
    
    SET factor_reduccion = efectividad_controles / 100.0;
    SET riesgo_residual = ROUND((probabilidad_inicial * impacto_inicial) * (1 - factor_reduccion));
    
    RETURN GREATEST(1, riesgo_residual);
END$$
DELIMITER ;

-- Función para obtener texto descriptivo de probabilidad
DELIMITER $$
CREATE FUNCTION texto_probabilidad(nivel INT)
RETURNS VARCHAR(20)
DETERMINISTIC
BEGIN
    RETURN CASE nivel
        WHEN 1 THEN 'Rara'
        WHEN 2 THEN 'Poco probable'
        WHEN 3 THEN 'Posible'
        WHEN 4 THEN 'Probable'
        WHEN 5 THEN 'Muy probable'
        ELSE 'No definido'
    END;
END$$
DELIMITER ;

-- Función para obtener texto descriptivo de impacto
DELIMITER $$
CREATE FUNCTION texto_impacto(nivel INT)
RETURNS VARCHAR(20)
DETERMINISTIC
BEGIN
    RETURN CASE nivel
        WHEN 1 THEN 'Leve'
        WHEN 2 THEN 'Menor'
        WHEN 3 THEN 'Moderado'
        WHEN 4 THEN 'Grave'
        WHEN 5 THEN 'Catastrófico'
        ELSE 'No definido'
    END;
END$$
DELIMITER ;

-- =====================================================
-- PROCEDIMIENTOS ALMACENADOS
-- =====================================================

-- Procedimiento para obtener estadísticas del dashboard
DELIMITER $$
CREATE PROCEDURE sp_estadisticas_dashboard()
BEGIN
    SELECT 
        COUNT(*) as total_riesgos,
        SUM(CASE WHEN categoria_riesgo = 'EXTREMO' THEN 1 ELSE 0 END) as riesgos_extremos,
        SUM(CASE WHEN categoria_riesgo = 'ALTO' THEN 1 ELSE 0 END) as riesgos_altos,
        SUM(CASE WHEN categoria_riesgo = 'MEDIO' THEN 1 ELSE 0 END) as riesgos_medios,
        SUM(CASE WHEN categoria_riesgo = 'BAJO' THEN 1 ELSE 0 END) as riesgos_bajos,
        SUM(CASE WHEN estado = 'Identificado' THEN 1 ELSE 0 END) as riesgos_identificados,
        SUM(CASE WHEN estado = 'En evaluación' THEN 1 ELSE 0 END) as riesgos_evaluacion,
        SUM(CASE WHEN estado = 'Controlado' THEN 1 ELSE 0 END) as riesgos_controlados,
        AVG(nivel_riesgo) as promedio_nivel_riesgo,
        SUM(numero_trabajadores_expuestos) as total_trabajadores_expuestos
    FROM matriz_riesgos
    WHERE activo = TRUE;
END$$
DELIMITER ;

-- Procedimiento para obtener riesgos por tipo
DELIMITER $$
CREATE PROCEDURE sp_riesgos_por_tipo()
BEGIN
    SELECT 
        tr.nombre as tipo_riesgo,
        tr.codigo,
        tr.color,
        COUNT(mr.id) as cantidad,
        SUM(CASE WHEN mr.categoria_riesgo = 'EXTREMO' THEN 1 ELSE 0 END) as extremos,
        SUM(CASE WHEN mr.categoria_riesgo = 'ALTO' THEN 1 ELSE 0 END) as altos,
        SUM(CASE WHEN mr.categoria_riesgo = 'MEDIO' THEN 1 ELSE 0 END) as medios,
        SUM(CASE WHEN mr.categoria_riesgo = 'BAJO' THEN 1 ELSE 0 END) as bajos,
        AVG(mr.nivel_riesgo) as promedio_nivel
    FROM tipos_riesgo tr
    LEFT JOIN matriz_riesgos mr ON tr.id = mr.tipo_riesgo_id AND mr.activo = TRUE
    WHERE tr.activo = TRUE
    GROUP BY tr.id, tr.nombre, tr.codigo, tr.color
    ORDER BY cantidad DESC;
END$$
DELIMITER ;

-- Procedimiento para obtener riesgos por área
DELIMITER $$
CREATE PROCEDURE sp_riesgos_por_area()
BEGIN
    SELECT 
        a.nombre as area,
        COUNT(mr.id) as total_riesgos,
        SUM(CASE WHEN mr.categoria_riesgo = 'EXTREMO' THEN 1 ELSE 0 END) as extremos,
        SUM(CASE WHEN mr.categoria_riesgo = 'ALTO' THEN 1 ELSE 0 END) as altos,
        SUM(CASE WHEN mr.categoria_riesgo = 'MEDIO' THEN 1 ELSE 0 END) as medios,
        SUM(CASE WHEN mr.categoria_riesgo = 'BAJO' THEN 1 ELSE 0 END) as bajos,
        AVG(mr.nivel_riesgo) as promedio_nivel,
        SUM(mr.numero_trabajadores_expuestos) as trabajadores_expuestos
    FROM areas a
    LEFT JOIN matriz_riesgos mr ON a.id = mr.area_id AND mr.activo = TRUE
    WHERE a.activo = TRUE
    GROUP BY a.id, a.nombre
    ORDER BY total_riesgos DESC;
END$$
DELIMITER ;

-- =====================================================
-- TRIGGERS (DISPARADORES)
-- =====================================================

-- Trigger: registrar creación de riesgo
DELIMITER $$
CREATE TRIGGER tr_matriz_riesgos_after_insert
AFTER INSERT ON matriz_riesgos
FOR EACH ROW
BEGIN
    INSERT INTO historial_cambios (
        riesgo_id, 
        usuario_id, 
        accion, 
        valor_nuevo
    ) VALUES (
        NEW.id,
        NEW.creado_por,
        'Creación',
        CONCAT('Riesgo creado: ', NEW.peligro)
    );
END$$
DELIMITER ;

-- Trigger: registrar modificaciones de riesgo
DELIMITER $$
CREATE TRIGGER tr_matriz_riesgos_after_update
AFTER UPDATE ON matriz_riesgos
FOR EACH ROW
BEGIN
    -- Registrar cambio de estado
    IF OLD.estado != NEW.estado THEN
        INSERT INTO historial_cambios (
            riesgo_id, 
            usuario_id, 
            accion, 
            campo_modificado,
            valor_anterior,
            valor_nuevo
        ) VALUES (
            NEW.id,
            NEW.modificado_por,
            'Cambio de estado',
            'estado',
            OLD.estado,
            NEW.estado
        );
    END IF;
    
    -- Registrar cambio de probabilidad
    IF OLD.probabilidad != NEW.probabilidad THEN
        INSERT INTO historial_cambios (
            riesgo_id, 
            usuario_id, 
            accion, 
            campo_modificado,
            valor_anterior,
            valor_nuevo
        ) VALUES (
            NEW.id,
            NEW.modificado_por,
            'Modificación',
            'probabilidad',
            OLD.probabilidad,
            NEW.probabilidad
        );
    END IF;
    
    -- Registrar cambio de impacto
    IF OLD.impacto != NEW.impacto THEN
        INSERT INTO historial_cambios (
            riesgo_id, 
            usuario_id, 
            accion, 
            campo_modificado,
            valor_anterior,
            valor_nuevo
        ) VALUES (
            NEW.id,
            NEW.modificado_por,
            'Modificación',
            'impacto',
            OLD.impacto,
            NEW.impacto
        );
    END IF;
END$$
DELIMITER ;

-- Trigger: actualizar último acceso de usuario
DELIMITER $$
CREATE TRIGGER tr_usuarios_update_acceso
BEFORE UPDATE ON usuarios
FOR EACH ROW
BEGIN
    IF NEW.ultimo_acceso IS NULL THEN
        SET NEW.ultimo_acceso = CURRENT_TIMESTAMP;
    END IF;
END$$
DELIMITER ;

-- Trigger: validar fechas de acciones de control
DELIMITER $$
CREATE TRIGGER tr_acciones_control_before_insert
BEFORE INSERT ON acciones_control
FOR EACH ROW
BEGIN
    IF NEW.fecha_limite < NEW.fecha_inicio THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La fecha límite no puede ser anterior a la fecha de inicio';
    END IF;
END$$
DELIMITER ;

-- =====================================================
-- VISTAS
-- =====================================================

-- Vista: Resumen completo de riesgos
CREATE OR REPLACE VIEW v_resumen_riesgos AS
SELECT 
    mr.id,
    mr.peligro,
    a.nombre as area,
    p.nombre as proceso,
    tr.nombre as tipo_riesgo,
    tr.codigo as codigo_riesgo,
    tr.color as color_tipo,
    mr.probabilidad,
    texto_probabilidad(mr.probabilidad) as desc_probabilidad,
    mr.impacto,
    texto_impacto(mr.impacto) as desc_impacto,
    mr.nivel_riesgo,
    mr.categoria_riesgo,
    obtener_color_riesgo(mr.categoria_riesgo) as color_categoria,
    mr.frecuencia_exposicion,
    mr.numero_trabajadores_expuestos,
    mr.estado,
    mr.prioridad,
    mr.responsable,
    mr.fecha_identificacion,
    mr.fecha_evaluacion,
    mr.controles_actuales,
    mr.observaciones,
    u.nombre_completo as creado_por_nombre,
    mr.fecha_creacion
FROM matriz_riesgos mr
INNER JOIN areas a ON mr.area_id = a.id
LEFT JOIN procesos p ON mr.proceso_id = p.id
INNER JOIN tipos_riesgo tr ON mr.tipo_riesgo_id = tr.id
LEFT JOIN usuarios u ON mr.creado_por = u.id
WHERE mr.activo = TRUE;

-- Vista: Matriz de riesgo visual
CREATE OR REPLACE VIEW v_matriz_visual AS
SELECT 
    probabilidad,
    impacto,
    COUNT(*) as cantidad_riesgos,
    categoria_riesgo,
    obtener_color_riesgo(categoria_riesgo) as color
FROM matriz_riesgos
WHERE activo = TRUE
GROUP BY probabilidad, impacto, categoria_riesgo;

-- =====================================================
-- DATOS INICIALES
-- =====================================================

-- Insertar usuarios por defecto
-- Contraseña para ambos: "admin123" y "invitado123" (hasheadas con password_hash en PHP)
INSERT INTO usuarios (username, password, rol, nombre_completo, email) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'administrador', 'Administrador del Sistema', 'admin@sst.com'),
('invitado', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'invitado', 'Usuario Invitado', 'invitado@sst.com');

-- Insertar áreas
INSERT INTO areas (nombre, descripcion, responsable) VALUES
('Producción', 'Área de manufactura y ensamblaje', 'Juan Pérez'),
('Mantenimiento', 'Área de mantenimiento preventivo y correctivo', 'María González'),
('Logística', 'Área de almacenamiento y distribución', 'Carlos Rodríguez'),
('Administración', 'Área administrativa y de oficinas', 'Ana Martínez'),
('Calidad', 'Área de control de calidad', 'Luis Fernández');

-- Insertar procesos
INSERT INTO procesos (area_id, nombre, descripcion) VALUES
(1, 'Ensamblaje', 'Proceso de ensamblaje de productos'),
(1, 'Soldadura', 'Proceso de soldadura industrial'),
(2, 'Mantenimiento eléctrico', 'Mantenimiento de sistemas eléctricos'),
(2, 'Mantenimiento mecánico', 'Mantenimiento de maquinaria'),
(3, 'Carga y descarga', 'Operaciones de carga y descarga de materiales'),
(3, 'Almacenamiento', 'Gestión de inventarios y almacenes');

-- Insertar tipos de riesgo según normativa colombiana
INSERT INTO tipos_riesgo (nombre, codigo, descripcion, color) VALUES
('Riesgo Biológico', 'BIO', 'Exposición a microorganismos, virus, bacterias', '#8b4513'),
('Riesgo Físico', 'FIS', 'Ruido, vibración, temperatura, radiación', '#4169e1'),
('Riesgo Químico', 'QUI', 'Exposición a sustancias químicas', '#ff6347'),
('Riesgo Psicosocial', 'PSI', 'Estrés laboral, carga mental, violencia', '#9370db'),
('Riesgo Biomecánico', 'BIM', 'Posturas, movimientos repetitivos, carga física', '#20b2aa'),
('Riesgo Eléctrico', 'ELE', 'Contacto con corriente eléctrica', '#ffa500'),
('Riesgo Mecánico', 'MEC', 'Atrapamiento, corte, golpes, caídas', '#dc143c'),
('Riesgo Locativo', 'LOC', 'Condiciones de las instalaciones', '#32cd32'),
('Riesgo de Incendio', 'INC', 'Riesgo de fuego y explosión', '#ff4500'),
('Riesgo Natural', 'NAT', 'Sismos, inundaciones, fenómenos naturales', '#8fbc8f'),
('Riesgo Tecnológico', 'TEC', 'Fallas en sistemas y equipos', '#4682b4'),
('Riesgo de Tránsito', 'TRA', 'Accidentes de tránsito', '#696969'),
('Riesgo Público', 'PUB', 'Robos, asaltos, orden público', '#cd5c5c');

-- Insertar algunos riesgos de ejemplo
INSERT INTO matriz_riesgos (
    area_id, proceso_id, tipo_riesgo_id, peligro, descripcion,
    probabilidad, impacto, frecuencia_exposicion, numero_trabajadores_expuestos,
    controles_actuales, responsable, fecha_identificacion, estado, creado_por
) VALUES
(1, 2, 7, 'Salpicaduras de material fundido', 'Durante el proceso de soldadura existe riesgo de salpicaduras', 
 4, 4, 'Frecuente', 8, 'Uso de careta de soldar, guantes y mandil', 'Juan Pérez', '2024-01-15', 'Identificado', 1),

(1, 2, 2, 'Exposición a altos niveles de ruido', 'Ruido generado por equipos de soldadura supera 85 dB', 
 5, 3, 'Continua', 8, 'Uso de protectores auditivos', 'Juan Pérez', '2024-01-15', 'Controlado', 1),

(2, 3, 6, 'Contacto eléctrico directo', 'Trabajo con tableros eléctricos energizados', 
 3, 5, 'Ocasional', 4, 'Bloqueo y etiquetado, uso de EPP dieléctrico', 'María González', '2024-01-20', 'Controlado', 1),

(3, 5, 7, 'Caída de objetos en manipulación', 'Riesgo de caída de materiales durante carga', 
 4, 3, 'Frecuente', 12, 'Uso de calzado de seguridad, señalización', 'Carlos Rodríguez', '2024-01-18', 'En evaluación', 1),

(1, 1, 5, 'Movimientos repetitivos', 'Tareas de ensamblaje con alta repetitividad', 
 5, 2, 'Continua', 15, 'Pausas activas, rotación de puestos', 'Juan Pérez', '2024-01-10', 'Identificado', 1),

(4, NULL, 4, 'Estrés laboral', 'Alta carga de trabajo y plazos ajustados', 
 4, 3, 'Continua', 20, 'Programa de pausas, apoyo psicológico', 'Ana Martínez', '2024-02-01', 'Identificado', 1),

(2, 4, 7, 'Atrapamiento en partes móviles', 'Trabajo con maquinaria en movimiento', 
 2, 5, 'Ocasional', 6, 'Guardas de seguridad, procedimientos de bloqueo', 'María González', '2024-01-25', 'Controlado', 1);

-- Insertar algunas acciones de control
INSERT INTO acciones_control (riesgo_id, descripcion, tipo_control, responsable, fecha_inicio, fecha_limite, estado) VALUES
(1, 'Implementar cabina de soldadura cerrada', 'Ingeniería', 'Juan Pérez', '2024-02-01', '2024-03-15', 'En progreso'),
(2, 'Realizar audiometrías anuales a trabajadores expuestos', 'Administrativo', 'Ana Martínez', '2024-01-20', '2024-12-31', 'En progreso'),
(3, 'Renovar guantes dieléctricos', 'EPP', 'María González', '2024-02-05', '2024-02-20', 'Completado'),
(4, 'Capacitación en manejo manual de cargas', 'Administrativo', 'Carlos Rodríguez', '2024-01-25', '2024-02-28', 'Pendiente');

-- Insertar indicadores de ejemplo
INSERT INTO indicadores (fecha_registro, total_trabajadores, horas_trabajadas, accidentes_trabajo, dias_perdidos, enfermedades_laborales, incidentes_reportados, capacitaciones_realizadas) VALUES
('2024-01-31', 150, 26400, 2, 15, 0, 8, 5),
('2024-02-29', 152, 26880, 1, 3, 1, 12, 3);

-- =====================================================
-- FIN DEL SCRIPT
-- =====================================================
