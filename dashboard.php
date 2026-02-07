<?php
/**
 * Dashboard principal
 * Sistema de Gestión de SST
 */

require_once 'config.php';
checkSession();

$db = getDB();

// Obtener estadísticas generales
$stmt = $db->query("CALL sp_estadisticas_dashboard()");
$stats = $stmt->fetch();
$stmt->closeCursor();

// Obtener riesgos por tipo
$stmt = $db->query("CALL sp_riesgos_por_tipo()");
$riesgos_por_tipo = $stmt->fetchAll();
$stmt->closeCursor();

// Obtener riesgos por área
$stmt = $db->query("CALL sp_riesgos_por_area()");
$riesgos_por_area = $stmt->fetchAll();
$stmt->closeCursor();

// Obtener riesgos recientes
$stmt = $db->query("
    SELECT * FROM v_resumen_riesgos 
    ORDER BY fecha_creacion DESC 
    LIMIT 10
");
$riesgos_recientes = $stmt->fetchAll();

// Obtener acciones pendientes
$stmt = $db->query("
    SELECT ac.*, mr.peligro, a.nombre as area
    FROM acciones_control ac
    INNER JOIN matriz_riesgos mr ON ac.riesgo_id = mr.id
    INNER JOIN areas a ON mr.area_id = a.id
    WHERE ac.estado IN ('Pendiente', 'En progreso')
    ORDER BY ac.fecha_limite ASC
    LIMIT 5
");
$acciones_pendientes = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema de Gestión SST</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container-fluid">
        <div class="page-header">
            <h1>Dashboard de Riesgos SST</h1>
            <p class="text-muted">Resumen ejecutivo de la gestión de riesgos</p>
        </div>
        
        <!-- Tarjetas de estadísticas -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <svg width="32" height="32" fill="white" viewBox="0 0 16 16">
                        <path d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v13.5a.5.5 0 0 1-.777.416L8 13.101l-5.223 2.815A.5.5 0 0 1 2 15.5V2zm2-1a1 1 0 0 0-1 1v12.566l4.723-2.482a.5.5 0 0 1 .554 0L13 14.566V2a1 1 0 0 0-1-1H4z"/>
                    </svg>
                </div>
                <div class="stat-content">
                    <h3><?php echo number_format($stats['total_riesgos']); ?></h3>
                    <p>Total de Riesgos</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <svg width="32" height="32" fill="white" viewBox="0 0 16 16">
                        <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                    </svg>
                </div>
                <div class="stat-content">
                    <h3><?php echo number_format($stats['riesgos_extremos']); ?></h3>
                    <p>Riesgos Extremos</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                    <svg width="32" height="32" fill="white" viewBox="0 0 16 16">
                        <path d="M7.938 2.016A.13.13 0 0 1 8.002 2a.13.13 0 0 1 .063.016.146.146 0 0 1 .054.057l6.857 11.667c.036.06.035.124.002.183a.163.163 0 0 1-.054.06.116.116 0 0 1-.066.017H1.146a.115.115 0 0 1-.066-.017.163.163 0 0 1-.054-.06.176.176 0 0 1 .002-.183L7.884 2.073a.147.147 0 0 1 .054-.057zm1.044-.45a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566z"/>
                    </svg>
                </div>
                <div class="stat-content">
                    <h3><?php echo number_format($stats['riesgos_altos']); ?></h3>
                    <p>Riesgos Altos</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                    <svg width="32" height="32" fill="white" viewBox="0 0 16 16">
                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                    </svg>
                </div>
                <div class="stat-content">
                    <h3><?php echo number_format($stats['riesgos_controlados']); ?></h3>
                    <p>Riesgos Controlados</p>
                </div>
            </div>
        </div>
        
        <!-- Gráficos -->
        <div class="charts-grid">
            <div class="chart-card">
                <div class="card-header">
                    <h3>Distribución por Categoría</h3>
                </div>
                <div class="card-body">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
            
            <div class="chart-card">
                <div class="card-header">
                    <h3>Riesgos por Tipo</h3>
                </div>
                <div class="card-body">
                    <canvas id="typeChart"></canvas>
                </div>
            </div>
        </div>
        
        <div class="charts-grid">
            <div class="chart-card">
                <div class="card-header">
                    <h3>Riesgos por Área</h3>
                </div>
                <div class="card-body">
                    <canvas id="areaChart"></canvas>
                </div>
            </div>
            
            <div class="chart-card">
                <div class="card-header">
                    <h3>Estado de Riesgos</h3>
                </div>
                <div class="card-body">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>
        
        <!-- Tabla de riesgos recientes -->
        <?php if (isAdmin()): ?>
        <div class="table-card">
            <div class="card-header">
                <h3>Riesgos Identificados Recientemente</h3>
                <a href="riesgos.php" class="btn btn-primary">Ver Todos</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Peligro</th>
                                <th>Área</th>
                                <th>Tipo</th>
                                <th>Categoría</th>
                                <th>Nivel</th>
                                <th>Estado</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($riesgos_recientes as $riesgo): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($riesgo['peligro']); ?></td>
                                <td><?php echo htmlspecialchars($riesgo['area']); ?></td>
                                <td>
                                    <span class="badge" style="background-color: <?php echo $riesgo['color_tipo']; ?>">
                                        <?php echo htmlspecialchars($riesgo['codigo_riesgo']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge" style="background-color: <?php echo $riesgo['color_categoria']; ?>">
                                        <?php echo $riesgo['categoria_riesgo']; ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="risk-level"><?php echo $riesgo['nivel_riesgo']; ?></span>
                                </td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower(str_replace(' ', '-', $riesgo['estado'])); ?>">
                                        <?php echo $riesgo['estado']; ?>
                                    </span>
                                </td>
                                <td><?php echo date('d/m/Y', strtotime($riesgo['fecha_identificacion'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Tabla de acciones pendientes -->
        <div class="table-card">
            <div class="card-header">
                <h3>Acciones de Control Pendientes</h3>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Acción</th>
                                <th>Riesgo</th>
                                <th>Área</th>
                                <th>Tipo</th>
                                <th>Responsable</th>
                                <th>Fecha Límite</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($acciones_pendientes as $accion): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($accion['descripcion']); ?></td>
                                <td><?php echo htmlspecialchars($accion['peligro']); ?></td>
                                <td><?php echo htmlspecialchars($accion['area']); ?></td>
                                <td>
                                    <span class="badge badge-secondary">
                                        <?php echo $accion['tipo_control']; ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($accion['responsable']); ?></td>
                                <td>
                                    <?php 
                                    $fecha_limite = strtotime($accion['fecha_limite']);
                                    $dias_restantes = floor(($fecha_limite - time()) / 86400);
                                    $clase_urgencia = $dias_restantes < 7 ? 'text-danger' : ($dias_restantes < 30 ? 'text-warning' : '');
                                    ?>
                                    <span class="<?php echo $clase_urgencia; ?>">
                                        <?php echo date('d/m/Y', $fecha_limite); ?>
                                        <?php if ($dias_restantes >= 0): ?>
                                            (<?php echo $dias_restantes; ?> días)
                                        <?php else: ?>
                                            (¡Vencida!)
                                        <?php endif; ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower(str_replace(' ', '-', $accion['estado'])); ?>">
                                        <?php echo $accion['estado']; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <script src="js/dashboard.js"></script>
    <script>
        // Datos para los gráficos
        const statsData = <?php echo json_encode($stats); ?>;
        const riesgosPorTipo = <?php echo json_encode($riesgos_por_tipo); ?>;
        const riesgosPorArea = <?php echo json_encode($riesgos_por_area); ?>;
    </script>
</body>
</html>
