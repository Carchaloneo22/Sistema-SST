/**
 * JavaScript para Gestión de Riesgos
 * Sistema de Gestión de SST
 */

let areas = [];
let tiposRiesgo = [];
let procesos = [];
let riesgos = [];

document.addEventListener('DOMContentLoaded', function() {
    cargarDatosIniciales();
    configurarSelectores();
});

async function cargarDatosIniciales() {
    try {
        // Cargar áreas
        const respAreas = await fetch('api_riesgos.php?action=areas');
        const dataAreas = await respAreas.json();
        areas = dataAreas.data;
        llenarSelectAreas();
        
        // Cargar tipos de riesgo
        const respTipos = await fetch('api_riesgos.php?action=tipos');
        const dataTipos = await respTipos.json();
        tiposRiesgo = dataTipos.data;
        llenarSelectTipos();
        
        // Cargar procesos
        const respProcesos = await fetch('api_riesgos.php?action=procesos');
        const dataProcesos = await respProcesos.json();
        procesos = dataProcesos.data;
        
        // Cargar riesgos
        await cargarRiesgos();
    } catch (error) {
        console.error('Error cargando datos:', error);
        mostrarError('Error al cargar los datos del sistema');
    }
}

function llenarSelectAreas() {
    const selects = ['filterArea', 'area_id'];
    selects.forEach(id => {
        const select = document.getElementById(id);
        if (select) {
            // Limpiar opciones existentes (excepto la primera)
            while (select.options.length > 1) {
                select.remove(1);
            }
            
            // Agregar áreas
            areas.forEach(area => {
                const option = document.createElement('option');
                option.value = area.id;
                option.textContent = area.nombre;
                select.appendChild(option);
            });
        }
    });
}

function llenarSelectTipos() {
    const selects = ['filterTipo', 'tipo_riesgo_id'];
    selects.forEach(id => {
        const select = document.getElementById(id);
        if (select) {
            // Limpiar opciones existentes (excepto la primera)
            while (select.options.length > 1) {
                select.remove(1);
            }
            
            // Agregar tipos
            tiposRiesgo.forEach(tipo => {
                const option = document.createElement('option');
                option.value = tipo.id;
                option.textContent = tipo.nombre;
                select.appendChild(option);
            });
        }
    });
}

async function cargarRiesgos(filtros = {}) {
    try {
        let url = 'api_riesgos.php?action=listar';
        
        // Agregar filtros a la URL
        Object.keys(filtros).forEach(key => {
            if (filtros[key]) {
                url += `&${key}=${encodeURIComponent(filtros[key])}`;
            }
        });
        
        const response = await fetch(url);
        const data = await response.json();
        
        if (data.success) {
            riesgos = data.data;
            mostrarRiesgos(riesgos);
        } else {
            throw new Error(data.error || 'Error al cargar riesgos');
        }
    } catch (error) {
        console.error('Error:', error);
        mostrarError('Error al cargar los riesgos');
    }
}

function mostrarRiesgos(riesgos) {
    const container = document.getElementById('riskList');
    
    if (!riesgos || riesgos.length === 0) {
        container.innerHTML = `
            <div class="empty-state">
                <svg width="64" height="64" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                    <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995z"/>
                </svg>
                <h3>No se encontraron riesgos</h3>
                <p>No hay riesgos que coincidan con los criterios de búsqueda</p>
            </div>
        `;
        return;
    }
    
    let html = '';
    riesgos.forEach(riesgo => {
        html += `
            <div class="risk-item">
                <div class="risk-header">
                    <div style="flex: 1;">
                        <div class="risk-title">${escapeHtml(riesgo.peligro)}</div>
                        <div class="risk-meta">
                            <span>📍 ${escapeHtml(riesgo.area)}</span>
                            ${riesgo.proceso ? `<span>⚙️ ${escapeHtml(riesgo.proceso)}</span>` : ''}
                            <span>
                                <span class="badge" style="background-color: ${riesgo.color_tipo}">
                                    ${escapeHtml(riesgo.codigo_riesgo)}
                                </span>
                            </span>
                            <span>
                                <span class="badge" style="background-color: ${riesgo.color_categoria}">
                                    ${riesgo.categoria_riesgo}
                                </span>
                            </span>
                            <span>Nivel: <strong>${riesgo.nivel_riesgo}</strong></span>
                            <span>
                                <span class="status-badge status-${riesgo.estado.toLowerCase().replace(/ /g, '-')}">
                                    ${riesgo.estado}
                                </span>
                            </span>
                        </div>
                    </div>
                    <div class="risk-actions">
                        <button class="btn-icon btn-edit" onclick="editarRiesgo(${riesgo.id})" title="Editar">
                            <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207 11.207 2.5zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293l6.5-6.5zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z"/>
                            </svg>
                        </button>
                        <button class="btn-icon btn-delete" onclick="confirmarEliminarRiesgo(${riesgo.id})" title="Eliminar">
                            <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/>
                                <path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"/>
                            </svg>
                        </button>
                    </div>
                </div>
                ${riesgo.descripcion ? `<p style="margin: 10px 0 0 0; color: #6c757d; font-size: 13px;">${escapeHtml(riesgo.descripcion)}</p>` : ''}
                <div style="margin-top: 10px; display: flex; gap: 15px; font-size: 12px; color: #6c757d;">
                    <span>👥 ${riesgo.numero_trabajadores_expuestos} trabajadores expuestos</span>
                    <span>📅 Identificado: ${formatDate(riesgo.fecha_identificacion)}</span>
                    ${riesgo.responsable ? `<span>👤 Responsable: ${escapeHtml(riesgo.responsable)}</span>` : ''}
                </div>
            </div>
        `;
    });
    
    container.innerHTML = html;
}

function aplicarFiltros() {
    const filtros = {
        area_id: document.getElementById('filterArea').value,
        tipo_riesgo_id: document.getElementById('filterTipo').value,
        categoria: document.getElementById('filterCategoria').value,
        estado: document.getElementById('filterEstado').value
    };
    
    cargarRiesgos(filtros);
}

function limpiarFiltros() {
    document.getElementById('filterArea').value = '';
    document.getElementById('filterTipo').value = '';
    document.getElementById('filterCategoria').value = '';
    document.getElementById('filterEstado').value = '';
    cargarRiesgos();
}

function mostrarModalNuevoRiesgo() {
    document.getElementById('modalTitle').textContent = 'Nuevo Riesgo';
    document.getElementById('formRiesgo').reset();
    document.getElementById('riesgoId').value = '';
    
    // Establecer fecha actual
    document.getElementById('fecha_identificacion').value = new Date().toISOString().split('T')[0];
    
    // Limpiar selectores
    limpiarSelectores();
    
    document.getElementById('modalRiesgo').classList.add('active');
}

async function editarRiesgo(id) {
    try {
        const response = await fetch(`api_riesgos.php?action=obtener&id=${id}`);
        const data = await response.json();
        
        if (data.success) {
            const riesgo = data.data.riesgo;
            
            document.getElementById('modalTitle').textContent = 'Editar Riesgo';
            document.getElementById('riesgoId').value = riesgo.id;
            document.getElementById('area_id').value = riesgo.area_id;
            document.getElementById('proceso_id').value = riesgo.proceso_id || '';
            document.getElementById('tipo_riesgo_id').value = riesgo.tipo_riesgo_id;
            document.getElementById('peligro').value = riesgo.peligro;
            document.getElementById('descripcion').value = riesgo.descripcion || '';
            document.getElementById('frecuencia_exposicion').value = riesgo.frecuencia_exposicion;
            document.getElementById('numero_trabajadores_expuestos').value = riesgo.numero_trabajadores_expuestos;
            document.getElementById('controles_actuales').value = riesgo.controles_actuales || '';
            document.getElementById('responsable').value = riesgo.responsable || '';
            document.getElementById('estado').value = riesgo.estado;
            document.getElementById('fecha_identificacion').value = riesgo.fecha_identificacion;
            document.getElementById('observaciones').value = riesgo.observaciones || '';
            
            // Seleccionar probabilidad e impacto
            seleccionarEscala('probabilidad', riesgo.probabilidad);
            seleccionarEscala('impacto', riesgo.impacto);
            
            document.getElementById('modalRiesgo').classList.add('active');
        }
    } catch (error) {
        console.error('Error:', error);
        mostrarError('Error al cargar el riesgo');
    }
}

function cerrarModal() {
    document.getElementById('modalRiesgo').classList.remove('active');
}

async function guardarRiesgo() {
    const id = document.getElementById('riesgoId').value;
    
    const data = {
        area_id: document.getElementById('area_id').value,
        proceso_id: document.getElementById('proceso_id').value || null,
        tipo_riesgo_id: document.getElementById('tipo_riesgo_id').value,
        peligro: document.getElementById('peligro').value,
        descripcion: document.getElementById('descripcion').value,
        probabilidad: document.getElementById('probabilidad').value,
        impacto: document.getElementById('impacto').value,
        frecuencia_exposicion: document.getElementById('frecuencia_exposicion').value,
        numero_trabajadores_expuestos: document.getElementById('numero_trabajadores_expuestos').value,
        controles_actuales: document.getElementById('controles_actuales').value,
        responsable: document.getElementById('responsable').value,
        estado: document.getElementById('estado').value,
        fecha_identificacion: document.getElementById('fecha_identificacion').value,
        observaciones: document.getElementById('observaciones').value
    };
    
    // Validar campos requeridos
    if (!data.area_id || !data.tipo_riesgo_id || !data.peligro || !data.probabilidad || 
        !data.impacto || !data.frecuencia_exposicion || !data.numero_trabajadores_expuestos || 
        !data.fecha_identificacion) {
        mostrarError('Por favor complete todos los campos requeridos');
        return;
    }
    
    try {
        let url = id ? `api_riesgos.php?action=actualizar&id=${id}` : 'api_riesgos.php?action=crear';
        
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            mostrarExito(result.message);
            cerrarModal();
            cargarRiesgos();
        } else {
            throw new Error(result.error);
        }
    } catch (error) {
        console.error('Error:', error);
        mostrarError(error.message || 'Error al guardar el riesgo');
    }
}

async function confirmarEliminarRiesgo(id) {
    if (confirm('¿Está seguro de que desea eliminar este riesgo?')) {
        try {
            const response = await fetch(`api_riesgos.php?action=eliminar&id=${id}`, {
                method: 'POST'
            });
            
            const result = await response.json();
            
            if (result.success) {
                mostrarExito(result.message);
                cargarRiesgos();
            } else {
                throw new Error(result.error);
            }
        } catch (error) {
            console.error('Error:', error);
            mostrarError('Error al eliminar el riesgo');
        }
    }
}

function configurarSelectores() {
    // Configurar selector de probabilidad
    const probOpciones = document.querySelectorAll('#probabilidadSelector .scale-option');
    probOpciones.forEach(opcion => {
        opcion.addEventListener('click', function() {
            seleccionarEscala('probabilidad', this.dataset.value);
            calcularNivelRiesgo();
        });
    });
    
    // Configurar selector de impacto
    const impOpciones = document.querySelectorAll('#impactoSelector .scale-option');
    impOpciones.forEach(opcion => {
        opcion.addEventListener('click', function() {
            seleccionarEscala('impacto', this.dataset.value);
            calcularNivelRiesgo();
        });
    });
    
    // Cargar procesos cuando cambia el área
    document.getElementById('area_id').addEventListener('change', function() {
        cargarProcesosDeArea(this.value);
    });
}

function seleccionarEscala(tipo, valor) {
    const selector = document.getElementById(tipo + 'Selector');
    const opciones = selector.querySelectorAll('.scale-option');
    
    opciones.forEach(opcion => {
        if (opcion.dataset.value === String(valor)) {
            opcion.classList.add('selected');
        } else {
            opcion.classList.remove('selected');
        }
    });
    
    document.getElementById(tipo).value = valor;
}

function limpiarSelectores() {
    document.querySelectorAll('.scale-option').forEach(opcion => {
        opcion.classList.remove('selected');
    });
    document.getElementById('probabilidad').value = '';
    document.getElementById('impacto').value = '';
    document.getElementById('nivelRiesgoDisplay').style.display = 'none';
}

function calcularNivelRiesgo() {
    const probabilidad = parseInt(document.getElementById('probabilidad').value);
    const impacto = parseInt(document.getElementById('impacto').value);
    
    if (probabilidad && impacto) {
        const nivel = probabilidad * impacto;
        let categoria, color;
        
        if (nivel <= 5) {
            categoria = 'BAJO';
            color = '#28a745';
        } else if (nivel <= 12) {
            categoria = 'MEDIO';
            color = '#ffc107';
        } else if (nivel <= 20) {
            categoria = 'ALTO';
            color = '#fd7e14';
        } else {
            categoria = 'EXTREMO';
            color = '#dc3545';
        }
        
        const display = document.getElementById('nivelRiesgoDisplay');
        display.innerHTML = `
            Nivel de Riesgo: <span style="font-size: 24px;">${nivel}</span> - 
            Categoría: <strong>${categoria}</strong>
        `;
        display.style.backgroundColor = color + '20';
        display.style.borderLeft = `4px solid ${color}`;
        display.style.color = color;
        display.style.display = 'block';
    }
}

async function cargarProcesosDeArea(areaId) {
    const selectProceso = document.getElementById('proceso_id');
    selectProceso.innerHTML = '<option value="">Seleccione un proceso</option>';
    
    if (!areaId) return;
    
    const procesosFiltrados = procesos.filter(p => p.area_id == areaId);
    procesosFiltrados.forEach(proceso => {
        const option = document.createElement('option');
        option.value = proceso.id;
        option.textContent = proceso.nombre;
        selectProceso.appendChild(option);
    });
}

function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text ? text.replace(/[&<>"']/g, m => map[m]) : '';
}

function formatDate(dateString) {
    if (!dateString) return '-';
    const date = new Date(dateString);
    const day = String(date.getDate()).padStart(2, '0');
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const year = date.getFullYear();
    return `${day}/${month}/${year}`;
}

function mostrarError(mensaje) {
    alert('Error: ' + mensaje);
}

function mostrarExito(mensaje) {
    alert(mensaje);
}
