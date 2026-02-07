<?php
/**
 * Gestión de Matriz de Riesgos
 * Sistema de Gestión de SST
 */

require_once 'config.php';
checkSession();

// Solo administradores pueden acceder
if (!isAdmin()) {
    header('Location: dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matriz de Riesgos - Sistema de Gestión SST</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .filters-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        
        .filters-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .filter-group select {
            width: 100%;
            padding: 8px 12px;
            border: 2px solid #dee2e6;
            border-radius: 6px;
            font-size: 14px;
        }
        
        .actions-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .risk-matrix {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        
        .risk-item {
            padding: 15px;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            margin-bottom: 10px;
            transition: all 0.3s ease;
        }
        
        .risk-item:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transform: translateX(4px);
        }
        
        .risk-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 10px;
        }
        
        .risk-title {
            font-size: 16px;
            font-weight: 600;
            color: #212529;
            margin-bottom: 5px;
        }
        
        .risk-meta {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            font-size: 13px;
            color: #6c757d;
        }
        
        .risk-actions {
            display: flex;
            gap: 8px;
        }
        
        .btn-icon {
            padding: 6px 10px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 13px;
        }
        
        .btn-edit {
            background-color: #17a2b8;
            color: white;
        }
        
        .btn-delete {
            background-color: #dc3545;
            color: white;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }
        
        .empty-state svg {
            margin-bottom: 20px;
            opacity: 0.5;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 2px solid #dee2e6;
            border-radius: 6px;
            font-size: 14px;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #0066cc;
        }
        
        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }
        
        .probability-impact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .scale-selector {
            display: flex;
            gap: 10px;
        }
        
        .scale-option {
            flex: 1;
            padding: 10px;
            border: 2px solid #dee2e6;
            border-radius: 6px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .scale-option:hover {
            border-color: #0066cc;
        }
        
        .scale-option.selected {
            background-color: #0066cc;
            color: white;
            border-color: #0066cc;
        }
        
        .risk-level-display {
            margin-top: 20px;
            padding: 15px;
            border-radius: 6px;
            text-align: center;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container-fluid">
        <div class="page-header">
            <h1>Matriz de Riesgos SST</h1>
            <p class="text-muted">Gestión integral de identificación y evaluación de riesgos</p>
        </div>
        
        <!-- Filtros -->
        <div class="filters-card">
            <h3 style="margin-bottom: 15px; font-size: 16px;">Filtros</h3>
            <div class="filters-grid">
                <div class="filter-group">
                    <label style="display: block; margin-bottom: 5px; font-size: 13px; font-weight: 500;">Área</label>
                    <select id="filterArea" class="form-control">
                        <option value="">Todas las áreas</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label style="display: block; margin-bottom: 5px; font-size: 13px; font-weight: 500;">Tipo de Riesgo</label>
                    <select id="filterTipo" class="form-control">
                        <option value="">Todos los tipos</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label style="display: block; margin-bottom: 5px; font-size: 13px; font-weight: 500;">Categoría</label>
                    <select id="filterCategoria" class="form-control">
                        <option value="">Todas las categorías</option>
                        <option value="EXTREMO">Extremo</option>
                        <option value="ALTO">Alto</option>
                        <option value="MEDIO">Medio</option>
                        <option value="BAJO">Bajo</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label style="display: block; margin-bottom: 5px; font-size: 13px; font-weight: 500;">Estado</label>
                    <select id="filterEstado" class="form-control">
                        <option value="">Todos los estados</option>
                        <option value="Identificado">Identificado</option>
                        <option value="En evaluación">En evaluación</option>
                        <option value="Controlado">Controlado</option>
                        <option value="Cerrado">Cerrado</option>
                    </select>
                </div>
            </div>
            <button onclick="aplicarFiltros()" class="btn btn-primary">Aplicar Filtros</button>
            <button onclick="limpiarFiltros()" class="btn btn-secondary">Limpiar</button>
        </div>
        
        <!-- Barra de acciones -->
        <div class="actions-bar">
            <h2 style="font-size: 20px; margin: 0;">Riesgos Identificados</h2>
            <button onclick="mostrarModalNuevoRiesgo()" class="btn btn-success">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16" style="vertical-align: middle; margin-right: 5px;">
                    <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                </svg>
                Nuevo Riesgo
            </button>
        </div>
        
        <!-- Lista de riesgos -->
        <div class="risk-matrix" id="riskList">
            <div class="empty-state">
                <svg width="64" height="64" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                    <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995z"/>
                </svg>
                <h3>Cargando riesgos...</h3>
                <p>Por favor espere mientras se cargan los datos</p>
            </div>
        </div>
    </div>
    
    <!-- Modal para nuevo/editar riesgo -->
    <div id="modalRiesgo" class="modal">
        <div class="modal-content" style="max-width: 900px;">
            <div class="modal-header">
                <h2 id="modalTitle">Nuevo Riesgo</h2>
                <button class="modal-close" onclick="cerrarModal()">&times;</button>
            </div>
            <div class="modal-body">
                <form id="formRiesgo">
                    <input type="hidden" id="riesgoId">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Área *</label>
                            <select id="area_id" class="form-control" required>
                                <option value="">Seleccione un área</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Proceso</label>
                            <select id="proceso_id" class="form-control">
                                <option value="">Seleccione un proceso</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Tipo de Riesgo *</label>
                            <select id="tipo_riesgo_id" class="form-control" required>
                                <option value="">Seleccione tipo de riesgo</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Fecha de Identificación *</label>
                            <input type="date" id="fecha_identificacion" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Peligro Identificado *</label>
                        <textarea id="peligro" class="form-control" required placeholder="Describa el peligro identificado"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Descripción Detallada</label>
                        <textarea id="descripcion" class="form-control" placeholder="Descripción adicional del riesgo"></textarea>
                    </div>
                    
                    <div class="probability-impact-grid">
                        <div class="form-group">
                            <label>Probabilidad *</label>
                            <div class="scale-selector" id="probabilidadSelector">
                                <div class="scale-option" data-value="1">1<br><small>Rara</small></div>
                                <div class="scale-option" data-value="2">2<br><small>Poco probable</small></div>
                                <div class="scale-option" data-value="3">3<br><small>Posible</small></div>
                                <div class="scale-option" data-value="4">4<br><small>Probable</small></div>
                                <div class="scale-option" data-value="5">5<br><small>Muy probable</small></div>
                            </div>
                            <input type="hidden" id="probabilidad" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Impacto *</label>
                            <div class="scale-selector" id="impactoSelector">
                                <div class="scale-option" data-value="1">1<br><small>Leve</small></div>
                                <div class="scale-option" data-value="2">2<br><small>Menor</small></div>
                                <div class="scale-option" data-value="3">3<br><small>Moderado</small></div>
                                <div class="scale-option" data-value="4">4<br><small>Grave</small></div>
                                <div class="scale-option" data-value="5">5<br><small>Catastrófico</small></div>
                            </div>
                            <input type="hidden" id="impacto" required>
                        </div>
                    </div>
                    
                    <div id="nivelRiesgoDisplay" class="risk-level-display" style="display: none;"></div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Frecuencia de Exposición *</label>
                            <select id="frecuencia_exposicion" class="form-control" required>
                                <option value="">Seleccione...</option>
                                <option value="Esporádica">Esporádica</option>
                                <option value="Ocasional">Ocasional</option>
                                <option value="Frecuente">Frecuente</option>
                                <option value="Continua">Continua</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Número de Trabajadores Expuestos *</label>
                            <input type="number" id="numero_trabajadores_expuestos" class="form-control" min="1" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Controles Actuales</label>
                        <textarea id="controles_actuales" class="form-control" placeholder="Describa los controles existentes"></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Responsable</label>
                            <input type="text" id="responsable" class="form-control" placeholder="Nombre del responsable">
                        </div>
                        <div class="form-group">
                            <label>Estado</label>
                            <select id="estado" class="form-control">
                                <option value="Identificado">Identificado</option>
                                <option value="En evaluación">En evaluación</option>
                                <option value="Controlado">Controlado</option>
                                <option value="Cerrado">Cerrado</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Observaciones</label>
                        <textarea id="observaciones" class="form-control" placeholder="Observaciones adicionales"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="cerrarModal()">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="guardarRiesgo()">Guardar Riesgo</button>
            </div>
        </div>
    </div>
    
    <script src="js/riesgos.js"></script>
</body>
</html>
