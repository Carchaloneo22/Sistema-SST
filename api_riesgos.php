<?php
/**
 * API para gestión de riesgos
 * Sistema de Gestión de SST
 */

require_once 'config.php';
checkSession();

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

$db = getDB();

try {
    switch ($action) {
        case 'listar':
            listarRiesgos($db);
            break;
            
        case 'obtener':
            obtenerRiesgo($db);
            break;
            
        case 'crear':
            if (!isAdmin()) {
                jsonResponse(['error' => 'No tiene permisos para esta acción'], 403);
            }
            crearRiesgo($db);
            break;
            
        case 'actualizar':
            if (!isAdmin()) {
                jsonResponse(['error' => 'No tiene permisos para esta acción'], 403);
            }
            actualizarRiesgo($db);
            break;
            
        case 'eliminar':
            if (!isAdmin()) {
                jsonResponse(['error' => 'No tiene permisos para esta acción'], 403);
            }
            eliminarRiesgo($db);
            break;
            
        case 'tipos':
            listarTiposRiesgo($db);
            break;
            
        case 'areas':
            listarAreas($db);
            break;
            
        case 'procesos':
            listarProcesos($db);
            break;
            
        default:
            jsonResponse(['error' => 'Acción no válida'], 400);
    }
} catch (Exception $e) {
    jsonResponse(['error' => $e->getMessage()], 500);
}

function listarRiesgos($db) {
    $filtros = [];
    $params = [];
    
    // Filtros opcionales
    if (isset($_GET['area_id']) && $_GET['area_id'] !== '') {
        $filtros[] = "area_id = :area_id";
        $params['area_id'] = $_GET['area_id'];
    }
    
    if (isset($_GET['tipo_riesgo_id']) && $_GET['tipo_riesgo_id'] !== '') {
        $filtros[] = "tipo_riesgo_id = :tipo_riesgo_id";
        $params['tipo_riesgo_id'] = $_GET['tipo_riesgo_id'];
    }
    
    if (isset($_GET['categoria']) && $_GET['categoria'] !== '') {
        $filtros[] = "categoria_riesgo = :categoria";
        $params['categoria'] = $_GET['categoria'];
    }
    
    if (isset($_GET['estado']) && $_GET['estado'] !== '') {
        $filtros[] = "estado = :estado";
        $params['estado'] = $_GET['estado'];
    }
    
    $where = count($filtros) > 0 ? 'WHERE ' . implode(' AND ', $filtros) : '';
    
    $sql = "SELECT * FROM v_resumen_riesgos $where ORDER BY prioridad ASC, nivel_riesgo DESC";
    
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $riesgos = $stmt->fetchAll();
    
    jsonResponse([
        'success' => true,
        'data' => $riesgos,
        'total' => count($riesgos)
    ]);
}

function obtenerRiesgo($db) {
    $id = $_GET['id'] ?? 0;
    
    if (!$id) {
        jsonResponse(['error' => 'ID de riesgo no proporcionado'], 400);
    }
    
    $stmt = $db->prepare("SELECT * FROM v_resumen_riesgos WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $riesgo = $stmt->fetch();
    
    if (!$riesgo) {
        jsonResponse(['error' => 'Riesgo no encontrado'], 404);
    }
    
    // Obtener acciones de control
    $stmt = $db->prepare("
        SELECT * FROM acciones_control 
        WHERE riesgo_id = :riesgo_id 
        ORDER BY fecha_creacion DESC
    ");
    $stmt->execute(['riesgo_id' => $id]);
    $acciones = $stmt->fetchAll();
    
    // Obtener historial
    $stmt = $db->prepare("
        SELECT h.*, u.nombre_completo as usuario_nombre
        FROM historial_cambios h
        LEFT JOIN usuarios u ON h.usuario_id = u.id
        WHERE h.riesgo_id = :riesgo_id
        ORDER BY h.fecha_cambio DESC
        LIMIT 20
    ");
    $stmt->execute(['riesgo_id' => $id]);
    $historial = $stmt->fetchAll();
    
    jsonResponse([
        'success' => true,
        'data' => [
            'riesgo' => $riesgo,
            'acciones' => $acciones,
            'historial' => $historial
        ]
    ]);
}

function crearRiesgo($db) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validaciones
    $campos_requeridos = ['area_id', 'tipo_riesgo_id', 'peligro', 'probabilidad', 'impacto', 
                          'frecuencia_exposicion', 'numero_trabajadores_expuestos', 'fecha_identificacion'];
    
    foreach ($campos_requeridos as $campo) {
        if (!isset($data[$campo]) || $data[$campo] === '') {
            jsonResponse(['error' => "El campo $campo es requerido"], 400);
        }
    }
    
    // Validar rangos
    if ($data['probabilidad'] < 1 || $data['probabilidad'] > 5) {
        jsonResponse(['error' => 'La probabilidad debe estar entre 1 y 5'], 400);
    }
    
    if ($data['impacto'] < 1 || $data['impacto'] > 5) {
        jsonResponse(['error' => 'El impacto debe estar entre 1 y 5'], 400);
    }
    
    try {
        $db->beginTransaction();
        
        $stmt = $db->prepare("
            INSERT INTO matriz_riesgos (
                area_id, proceso_id, tipo_riesgo_id, peligro, descripcion,
                probabilidad, impacto, frecuencia_exposicion, numero_trabajadores_expuestos,
                controles_actuales, eliminacion, sustitucion, controles_ingenieria,
                controles_administrativos, equipos_proteccion, estado, responsable,
                fecha_identificacion, observaciones, creado_por
            ) VALUES (
                :area_id, :proceso_id, :tipo_riesgo_id, :peligro, :descripcion,
                :probabilidad, :impacto, :frecuencia_exposicion, :numero_trabajadores_expuestos,
                :controles_actuales, :eliminacion, :sustitucion, :controles_ingenieria,
                :controles_administrativos, :equipos_proteccion, :estado, :responsable,
                :fecha_identificacion, :observaciones, :creado_por
            )
        ");
        
        $stmt->execute([
            'area_id' => $data['area_id'],
            'proceso_id' => $data['proceso_id'] ?? null,
            'tipo_riesgo_id' => $data['tipo_riesgo_id'],
            'peligro' => $data['peligro'],
            'descripcion' => $data['descripcion'] ?? null,
            'probabilidad' => $data['probabilidad'],
            'impacto' => $data['impacto'],
            'frecuencia_exposicion' => $data['frecuencia_exposicion'],
            'numero_trabajadores_expuestos' => $data['numero_trabajadores_expuestos'],
            'controles_actuales' => $data['controles_actuales'] ?? null,
            'eliminacion' => $data['eliminacion'] ?? null,
            'sustitucion' => $data['sustitucion'] ?? null,
            'controles_ingenieria' => $data['controles_ingenieria'] ?? null,
            'controles_administrativos' => $data['controles_administrativos'] ?? null,
            'equipos_proteccion' => $data['equipos_proteccion'] ?? null,
            'estado' => $data['estado'] ?? 'Identificado',
            'responsable' => $data['responsable'] ?? null,
            'fecha_identificacion' => $data['fecha_identificacion'],
            'observaciones' => $data['observaciones'] ?? null,
            'creado_por' => $_SESSION['user_id']
        ]);
        
        $riesgo_id = $db->lastInsertId();
        
        $db->commit();
        
        jsonResponse([
            'success' => true,
            'message' => 'Riesgo creado exitosamente',
            'id' => $riesgo_id
        ], 201);
        
    } catch (PDOException $e) {
        $db->rollBack();
        jsonResponse(['error' => 'Error al crear el riesgo: ' . $e->getMessage()], 500);
    }
}

function actualizarRiesgo($db) {
    $id = $_GET['id'] ?? 0;
    
    if (!$id) {
        jsonResponse(['error' => 'ID de riesgo no proporcionado'], 400);
    }
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    try {
        $db->beginTransaction();
        
        $campos_actualizables = [
            'area_id', 'proceso_id', 'tipo_riesgo_id', 'peligro', 'descripcion',
            'probabilidad', 'impacto', 'frecuencia_exposicion', 'numero_trabajadores_expuestos',
            'controles_actuales', 'eliminacion', 'sustitucion', 'controles_ingenieria',
            'controles_administrativos', 'equipos_proteccion', 'estado', 'responsable',
            'fecha_identificacion', 'fecha_evaluacion', 'fecha_control', 'observaciones'
        ];
        
        $sets = [];
        $params = ['id' => $id, 'modificado_por' => $_SESSION['user_id']];
        
        foreach ($campos_actualizables as $campo) {
            if (isset($data[$campo])) {
                $sets[] = "$campo = :$campo";
                $params[$campo] = $data[$campo];
            }
        }
        
        if (empty($sets)) {
            jsonResponse(['error' => 'No hay campos para actualizar'], 400);
        }
        
        $sql = "UPDATE matriz_riesgos SET " . implode(', ', $sets) . ", modificado_por = :modificado_por WHERE id = :id";
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        
        $db->commit();
        
        jsonResponse([
            'success' => true,
            'message' => 'Riesgo actualizado exitosamente'
        ]);
        
    } catch (PDOException $e) {
        $db->rollBack();
        jsonResponse(['error' => 'Error al actualizar el riesgo: ' . $e->getMessage()], 500);
    }
}

function eliminarRiesgo($db) {
    $id = $_GET['id'] ?? 0;
    
    if (!$id) {
        jsonResponse(['error' => 'ID de riesgo no proporcionado'], 400);
    }
    
    try {
        $stmt = $db->prepare("UPDATE matriz_riesgos SET activo = FALSE WHERE id = :id");
        $stmt->execute(['id' => $id]);
        
        jsonResponse([
            'success' => true,
            'message' => 'Riesgo eliminado exitosamente'
        ]);
        
    } catch (PDOException $e) {
        jsonResponse(['error' => 'Error al eliminar el riesgo: ' . $e->getMessage()], 500);
    }
}

function listarTiposRiesgo($db) {
    $stmt = $db->query("SELECT * FROM tipos_riesgo WHERE activo = TRUE ORDER BY nombre");
    $tipos = $stmt->fetchAll();
    
    jsonResponse([
        'success' => true,
        'data' => $tipos
    ]);
}

function listarAreas($db) {
    $stmt = $db->query("SELECT * FROM areas WHERE activo = TRUE ORDER BY nombre");
    $areas = $stmt->fetchAll();
    
    jsonResponse([
        'success' => true,
        'data' => $areas
    ]);
}

function listarProcesos($db) {
    $area_id = $_GET['area_id'] ?? null;
    
    if ($area_id) {
        $stmt = $db->prepare("SELECT * FROM procesos WHERE area_id = :area_id AND activo = TRUE ORDER BY nombre");
        $stmt->execute(['area_id' => $area_id]);
    } else {
        $stmt = $db->query("SELECT * FROM procesos WHERE activo = TRUE ORDER BY nombre");
    }
    
    $procesos = $stmt->fetchAll();
    
    jsonResponse([
        'success' => true,
        'data' => $procesos
    ]);
}
?>
