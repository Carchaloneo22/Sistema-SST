/**
 * JavaScript para Dashboard
 * Sistema de Gestión de SST
 */

document.addEventListener('DOMContentLoaded', function() {
    initializeCharts();
});

function initializeCharts() {
    // Gráfico de categorías de riesgo (Doughnut)
    const categoryCtx = document.getElementById('categoryChart');
    if (categoryCtx && typeof statsData !== 'undefined') {
        new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
                labels: ['Extremo', 'Alto', 'Medio', 'Bajo'],
                datasets: [{
                    data: [
                        statsData.riesgos_extremos,
                        statsData.riesgos_altos,
                        statsData.riesgos_medios,
                        statsData.riesgos_bajos
                    ],
                    backgroundColor: [
                        '#dc3545',
                        '#fd7e14',
                        '#ffc107',
                        '#28a745'
                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15,
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
    }
    
    // Gráfico de riesgos por tipo (Bar horizontal)
    const typeCtx = document.getElementById('typeChart');
    if (typeCtx && typeof riesgosPorTipo !== 'undefined') {
        const tipoLabels = riesgosPorTipo.map(item => item.tipo_riesgo);
        const tipoCantidades = riesgosPorTipo.map(item => parseInt(item.cantidad));
        const tipoColores = riesgosPorTipo.map(item => item.color || '#6c757d');
        
        new Chart(typeCtx, {
            type: 'bar',
            data: {
                labels: tipoLabels,
                datasets: [{
                    label: 'Cantidad de Riesgos',
                    data: tipoCantidades,
                    backgroundColor: tipoColores,
                    borderWidth: 0
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `Total: ${context.parsed.x} riesgos`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    }
    
    // Gráfico de riesgos por área (Bar)
    const areaCtx = document.getElementById('areaChart');
    if (areaCtx && typeof riesgosPorArea !== 'undefined') {
        const areaLabels = riesgosPorArea.map(item => item.area);
        const areaData = {
            extremos: riesgosPorArea.map(item => parseInt(item.extremos)),
            altos: riesgosPorArea.map(item => parseInt(item.altos)),
            medios: riesgosPorArea.map(item => parseInt(item.medios)),
            bajos: riesgosPorArea.map(item => parseInt(item.bajos))
        };
        
        new Chart(areaCtx, {
            type: 'bar',
            data: {
                labels: areaLabels,
                datasets: [
                    {
                        label: 'Extremo',
                        data: areaData.extremos,
                        backgroundColor: '#dc3545',
                        stack: 'stack0'
                    },
                    {
                        label: 'Alto',
                        data: areaData.altos,
                        backgroundColor: '#fd7e14',
                        stack: 'stack0'
                    },
                    {
                        label: 'Medio',
                        data: areaData.medios,
                        backgroundColor: '#ffc107',
                        stack: 'stack0'
                    },
                    {
                        label: 'Bajo',
                        data: areaData.bajos,
                        backgroundColor: '#28a745',
                        stack: 'stack0'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 10,
                            font: {
                                size: 11
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        stacked: true
                    },
                    y: {
                        stacked: true,
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    }
    
    // Gráfico de estado de riesgos (Pie)
    const statusCtx = document.getElementById('statusChart');
    if (statusCtx && typeof statsData !== 'undefined') {
        new Chart(statusCtx, {
            type: 'pie',
            data: {
                labels: ['Identificados', 'En Evaluación', 'Controlados'],
                datasets: [{
                    data: [
                        statsData.riesgos_identificados,
                        statsData.riesgos_evaluacion,
                        statsData.riesgos_controlados
                    ],
                    backgroundColor: [
                        '#ffc107',
                        '#17a2b8',
                        '#28a745'
                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15,
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
    }
}

// Función para formatear fechas
function formatDate(dateString) {
    if (!dateString) return '-';
    const date = new Date(dateString);
    const day = String(date.getDate()).padStart(2, '0');
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const year = date.getFullYear();
    return `${day}/${month}/${year}`;
}

// Función para calcular días restantes
function calculateDaysRemaining(dateString) {
    if (!dateString) return null;
    const targetDate = new Date(dateString);
    const today = new Date();
    const diffTime = targetDate - today;
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    return diffDays;
}

// Función para obtener clase CSS según categoría de riesgo
function getRiskCategoryClass(category) {
    const classes = {
        'EXTREMO': 'risk-extreme',
        'ALTO': 'risk-high',
        'MEDIO': 'risk-medium',
        'BAJO': 'risk-low'
    };
    return classes[category] || 'risk-unknown';
}

// Función para obtener color según categoría
function getRiskCategoryColor(category) {
    const colors = {
        'EXTREMO': '#dc3545',
        'ALTO': '#fd7e14',
        'MEDIO': '#ffc107',
        'BAJO': '#28a745'
    };
    return colors[category] || '#6c757d';
}

// Función para exportar datos a CSV
function exportToCSV(data, filename) {
    const csv = convertToCSV(data);
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    
    link.setAttribute('href', url);
    link.setAttribute('download', filename);
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

function convertToCSV(data) {
    if (!data || data.length === 0) return '';
    
    const headers = Object.keys(data[0]);
    const csvRows = [];
    
    // Agregar encabezados
    csvRows.push(headers.join(','));
    
    // Agregar filas
    for (const row of data) {
        const values = headers.map(header => {
            const value = row[header];
            const escaped = ('' + value).replace(/"/g, '\\"');
            return `"${escaped}"`;
        });
        csvRows.push(values.join(','));
    }
    
    return csvRows.join('\n');
}

// Función para mostrar notificaciones
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.classList.add('show');
    }, 100);
    
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}
