// Sistema de modales universales actualizado con todos los botones
const ModalSystem = {
    // Tipos de modales disponibles
    types: {
        CREATE: 'crear',
        EDIT: 'editar',
        VIEW: 'ver',
        DELETE: 'eliminar',
        PRINT: 'imprimir',
        SEARCH: 'buscar'
    },
    
    // Configuración de formularios por módulo
    forms: {
        'usuarios': {
            title: 'Usuario',
            fields: [
                { name: 'dni', label: 'DNI', type: 'text', required: true },
                { name: 'nombre', label: 'Nombre Completo', type: 'text', required: true },
                { name: 'usuario', label: 'Usuario', type: 'text', required: true },
                { name: 'rol', label: 'Rol', type: 'select', options: [
                    { value: 'admin', label: 'Administrador' },
                    { value: 'secretaria', label: 'Secretaria' },
                    { value: 'archivista', label: 'Archivista' },
                    { value: 'parroco', label: 'Párroco' }
                ], required: true },
                { name: 'estado', label: 'Estado', type: 'select', options: [
                    { value: '1', label: 'Activo' },
                    { value: '0', label: 'Inactivo' }
                ], required: true }
            ],
            api: 'api/usuarios.php',
            searchFields: [
                { name: 'busqueda', label: 'Buscar por nombre, DNI o usuario', type: 'text' },
                { name: 'estado', label: 'Estado', type: 'select', options: [
                    { value: '', label: 'Todos' },
                    { value: '1', label: 'Activo' },
                    { value: '0', label: 'Inactivo' }
                ] }
            ]
        },
        'feligreses': {
            title: 'Feligrés',
            fields: [
                { name: 'nombre_completo', label: 'Nombre Completo', type: 'text', required: true },
                { name: 'nombre_padre', label: 'Nombre del Padre', type: 'text' },
                { name: 'nombre_madre', label: 'Nombre de la Madre', type: 'text' },
                { name: 'fecha_nacimiento', label: 'Fecha de Nacimiento', type: 'date' },
                { name: 'lugar_nacimiento', label: 'Lugar de Nacimiento', type: 'text' }
            ],
            api: 'api/feligreses.php',
            searchFields: [
                { name: 'busqueda', label: 'Buscar por nombre, padre o madre', type: 'text' },
                { name: 'estado', label: 'Estado', type: 'select', options: [
                    { value: '', label: 'Todos' },
                    { value: 'activo', label: 'Activo' },
                    { value: 'inactivo', label: 'Inactivo' }
                ] }
            ]
        }
        // ... agregar más configuraciones para otros módulos
    },
    
    // Abrir modal genérico
    open: function(module, action, id = null, data = null) {
        const config = this.forms[module];
        if (!config) {
            console.error('Configuración no encontrada para el módulo:', module);
            return;
        }
        
        let title = '';
        let icon = '';
        
        switch(action) {
            case this.types.CREATE:
                title = `Nuevo ${config.title}`;
                icon = 'plus-circle';
                break;
            case this.types.EDIT:
                title = `Editar ${config.title}`;
                icon = 'edit';
                break;
            case this.types.VIEW:
                title = `Ver ${config.title}`;
                icon = 'eye';
                break;
            case this.types.DELETE:
                title = `Eliminar ${config.title}`;
                icon = 'trash';
                break;
            case this.types.SEARCH:
                title = `Buscar ${config.title}s`;
                icon = 'search';
                break;
            default:
                title = config.title;
                icon = 'info-circle';
        }
        
        // Construir el contenido del modal
        let content = `
            <div class="modal-header ${action}">
                <h3><i class="fas fa-${icon}"></i> ${title}</h3>
                <button class="modal-close-btn" onclick="ModalSystem.close()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
        
        // Contenido específico por acción
        if (action === this.types.VIEW) {
            content += this.buildViewContent(module, id, data);
        } else if (action === this.types.DELETE) {
            content += this.buildDeleteContent(module, id, data);
        } else if (action === this.types.SEARCH) {
            content += this.buildSearchContent(module);
        } else {
            content += this.buildFormContent(module, action, id, data);
        }
        
        // Mostrar el modal
        this.showModal(content);
        
        // Si es edición, vista o eliminar, cargar datos
        if (id && (action === this.types.EDIT || action === this.types.VIEW || action === this.types.DELETE)) {
            this.loadData(module, id, action);
        }
    },
    
    // Construir contenido para ver
    buildViewContent: function(module, id, data) {
        const config = this.forms[module];
        let content = `
            <div class="view-content">
                <div id="viewData-${module}-${id}" class="view-data">
                    <div class="loading-view">
                        <i class="fas fa-spinner fa-spin"></i> Cargando información...
                    </div>
                </div>
                <div class="modal-actions view-actions">
                    <button type="button" class="btn-primary" onclick="ModalSystem.open('${module}', 'editar', ${id})">
                        <i class="fas fa-edit"></i> Editar
                    </button>
                    <button type="button" class="btn-print" onclick="printCertificate('${module}', ${id})">
                        <i class="fas fa-print"></i> Imprimir
                    </button>
                    <button type="button" class="btn-cancel" onclick="ModalSystem.close()">
                        <i class="fas fa-times"></i> Cerrar
                    </button>
                </div>
            </div>
        `;
        
        return content;
    },
    
    // Construir contenido para eliminar
    buildDeleteContent: function(module, id, data) {
        const config = this.forms[module];
        let content = `
            <div class="delete-content">
                <div class="delete-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <h4>¿Está seguro de eliminar este ${config.title.toLowerCase()}?</h4>
                    <p>Esta acción no se puede deshacer. Se marcará como inactivo en el sistema.</p>
                </div>
                <div id="deleteData-${module}-${id}" class="delete-data">
                    Cargando información del registro...
                </div>
                <div class="modal-actions delete-actions">
                    <button type="button" class="btn-danger" onclick="ModalSystem.confirmDelete('${module}', ${id})">
                        <i class="fas fa-trash"></i> Eliminar
                    </button>
                    <button type="button" class="btn-cancel" onclick="ModalSystem.close()">
                        <i class="fas fa-times"></i> Cancelar
                    </button>
                </div>
            </div>
        `;
        
        return content;
    },
    
    // Construir contenido para búsqueda
    buildSearchContent: function(module) {
        const config = this.forms[module];
        if (!config.searchFields) return '<p>Búsqueda no configurada para este módulo</p>';
        
        let formHTML = `
            <div class="search-content">
                <form id="searchForm" onsubmit="ModalSystem.submitSearch(event, '${module}')">
                    <div class="search-fields">
        `;
        
        config.searchFields.forEach(field => {
            formHTML += this.buildField(field);
        });
        
        formHTML += `
                    </div>
                    <div class="modal-actions search-actions">
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-search"></i> Buscar
                        </button>
                        <button type="button" class="btn-secondary" onclick="ModalSystem.clearSearch('${module}')">
                            <i class="fas fa-broom"></i> Limpiar
                        </button>
                        <button type="button" class="btn-cancel" onclick="ModalSystem.close()">
                            <i class="fas fa-times"></i> Cancelar
                        </button>
                    </div>
                </form>
            </div>
        `;
        
        return formHTML;
    },
    
    // Cargar datos para vista, edición o eliminación
    loadData: async function(module, id, action) {
        const config = this.forms[module];
        
        try {
            const response = await fetch(`${config.api}?action=get&id=${id}`);
            const data = await response.json();
            
            if (data.success) {
                if (action === this.types.VIEW) {
                    this.displayViewData(module, id, data.data);
                } else if (action === this.types.EDIT) {
                    this.populateForm(module, data.data);
                } else if (action === this.types.DELETE) {
                    this.displayDeleteData(module, id, data.data);
                }
            } else {
                this.showError(`Error al cargar datos: ${data.message}`);
            }
        } catch (error) {
            console.error('Error:', error);
            this.showError('Error al conectar con el servidor');
        }
    },
    
    // Mostrar datos en vista
    displayViewData: function(module, id, data) {
        const container = document.getElementById(`viewData-${module}-${id}`);
        if (!container) return;
        
        let html = '<div class="data-grid">';
        
        for (const [key, value] of Object.entries(data)) {
            if (key === 'id' || key === 'password') continue;
            
            const label = this.formatLabel(key);
            const formattedValue = this.formatValue(key, value);
            
            html += `
                <div class="data-row">
                    <div class="data-label">${label}:</div>
                    <div class="data-value">${formattedValue}</div>
                </div>
            `;
        }
        
        html += '</div>';
        container.innerHTML = html;
    },
    
    // Formatear etiquetas
    formatLabel: function(key) {
        const labels = {
            'dni': 'DNI',
            'nombre': 'Nombre',
            'usuario': 'Usuario',
            'rol': 'Rol',
            'estado': 'Estado',
            'nombre_completo': 'Nombre Completo',
            'nombre_padre': 'Padre',
            'nombre_madre': 'Madre',
            'fecha_nacimiento': 'Fecha Nacimiento',
            'lugar_nacimiento': 'Lugar Nacimiento'
        };
        
        return labels[key] || key.replace(/_/g, ' ').toUpperCase();
    },
    
    // Formatear valores
    formatValue: function(key, value) {
        if (key === 'estado') {
            return value == '1' ? 
                '<span class="badge badge-success">Activo</span>' : 
                '<span class="badge badge-danger">Inactivo</span>';
        }
        
        if (key === 'fecha_nacimiento' || key.includes('fecha')) {
            return value ? new Date(value).toLocaleDateString('es-ES') : 'No registrada';
        }
        
        return value || 'No especificado';
    },
    
    // Confirmar eliminación
    confirmDelete: async function(module, id) {
        if (!confirm('¿Está completamente seguro de eliminar este registro?')) {
            return;
        }
        
        const config = this.forms[module];
        
        try {
            const formData = new FormData();
            formData.append('action', 'eliminar');
            formData.append('id', id);
            
            const response = await fetch(config.api, {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                showAlert('Registro eliminado exitosamente', 'success');
                this.close();
                
                // Recargar la tabla
                if (typeof reloadTable === 'function') {
                    reloadTable();
                } else {
                    setTimeout(() => location.reload(), 1000);
                }
            } else {
                showAlert(result.message, 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            showAlert('Error al conectar con el servidor', 'error');
        }
    },
    
    // Enviar búsqueda
    submitSearch: function(event, module) {
        event.preventDefault();
        const form = event.target;
        const formData = new FormData(form);
        const params = new URLSearchParams(formData);
        
        // Redirigir con parámetros de búsqueda
        window.location.href = `?section=${module}&${params.toString()}`;
        this.close();
    },
    
    // Limpiar búsqueda
    clearSearch: function(module) {
        window.location.href = `?section=${module}`;
        this.close();
    },
    
    // Mostrar error
    showError: function(message) {
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message';
        errorDiv.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
        
        document.querySelector('.modal-content').appendChild(errorDiv);
        
        setTimeout(() => errorDiv.remove(), 5000);
    }
};

// Inicializar botones en todas las tablas
document.addEventListener('DOMContentLoaded', function() {
    // Agregar botones de búsqueda en formularios existentes
    enhanceSearchForms();
    
    // Mejorar botones existentes
    enhanceActionButtons();
});

// Mejorar formularios de búsqueda
function enhanceSearchForms() {
    // Para usuarios
    const userSearchForm = document.querySelector('form[action*="usuarios"]');
    if (userSearchForm) {
        userSearchForm.innerHTML = `
            <div class="search-form-container">
                <div class="search-row">
                    <input type="text" name="busqueda" value="<?php echo htmlspecialchars($_GET['busqueda'] ?? ''); ?>" 
                           placeholder="Buscar por nombre, DNI o usuario..." 
                           class="search-input">
                    <select name="estado" class="search-select">
                        <option value="">Todos los estados</option>
                        <option value="1" <?php echo ($_GET['estado'] ?? '') == '1' ? 'selected' : ''; ?>>Activos</option>
                        <option value="0" <?php echo ($_GET['estado'] ?? '') == '0' ? 'selected' : ''; ?>>Inactivos</option>
                    </select>
                    <div class="search-buttons">
                        <button type="submit" class="btn-search">
                            <i class="fas fa-search"></i> Buscar
                        </button>
                        <button type="button" class="btn-clear" onclick="clearUserSearch()">
                            <i class="fas fa-broom"></i> Limpiar
                        </button>
                        <button type="button" class="btn-advanced" onclick="ModalSystem.open('usuarios', 'buscar')">
                            <i class="fas fa-filter"></i> Búsqueda Avanzada
                        </button>
                    </div>
                </div>
            </div>
        `;
    }
    
    // Para feligreses
    const feligresSearchForm = document.querySelector('form[action*="feligreses"]');
    if (feligresSearchForm) {
        feligresSearchForm.innerHTML = `
            <div class="search-form-container">
                <div class="search-row">
                    <input type="text" name="busqueda" value="<?php echo htmlspecialchars($_GET['busqueda'] ?? ''); ?>" 
                           placeholder="Buscar por nombre, padre o madre..." 
                           class="search-input">
                    <select name="estado" class="search-select">
                        <option value="">Todos los estados</option>
                        <option value="activo" <?php echo ($_GET['estado'] ?? '') == 'activo' ? 'selected' : ''; ?>>Activos</option>
                        <option value="inactivo" <?php echo ($_GET['estado'] ?? '') == 'inactivo' ? 'selected' : ''; ?>>Inactivos</option>
                    </select>
                    <div class="search-buttons">
                        <button type="submit" class="btn-search">
                            <i class="fas fa-search"></i> Buscar
                        </button>
                        <button type="button" class="btn-clear" onclick="clearFeligresSearch()">
                            <i class="fas fa-broom"></i> Limpiar
                        </button>
                        <button type="button" class="btn-advanced" onclick="ModalSystem.open('feligreses', 'buscar')">
                            <i class="fas fa-filter"></i> Búsqueda Avanzada
                        </button>
                    </div>
                </div>
            </div>
        `;
    }
}

// Mejorar botones de acción
function enhanceActionButtons() {
    // Para cada fila de tabla
    document.querySelectorAll('tbody tr').forEach(row => {
        const id = row.querySelector('td:first-child')?.textContent;
        const module = getModuleFromTable(row.closest('table'));
        
        if (id && module) {
            const actionsCell = row.querySelector('td:last-child');
            if (actionsCell) {
                actionsCell.innerHTML = createActionButtons(module, id);
            }
        }
    });
}

// Crear botones de acción completos
function createActionButtons(module, id) {
    return `
        <div class="btn-action-group">
            <button class="btn-action btn-view tooltip" onclick="ModalSystem.open('${module}', 'ver', ${id})">
                <i class="fas fa-eye"></i>
                <span class="tooltiptext">Ver detalles</span>
            </button>
            <button class="btn-action btn-edit tooltip" onclick="ModalSystem.open('${module}', 'editar', ${id})">
                <i class="fas fa-edit"></i>
                <span class="tooltiptext">Editar</span>
            </button>
            <button class="btn-action btn-delete tooltip" onclick="ModalSystem.open('${module}', 'eliminar', ${id})">
                <i class="fas fa-trash"></i>
                <span class="tooltiptext">Eliminar</span>
            </button>
            <button class="btn-action btn-print tooltip" onclick="printCertificate('${module}', ${id})">
                <i class="fas fa-print"></i>
                <span class="tooltiptext">Imprimir</span>
            </button>
        </div>
    `;
}

// Obtener módulo desde la tabla
function getModuleFromTable(table) {
    const tableId = table.id;
    if (tableId.includes('usuarios')) return 'usuarios';
    if (tableId.includes('feligres')) return 'feligreses';
    if (tableId.includes('catequesis')) return 'catequesis';
    if (tableId.includes('bautismo')) return 'bautismo';
    if (tableId.includes('comunion')) return 'comunion';
    if (tableId.includes('matrimonio')) return 'matrimonio';
    
    // Intentar deducir del título o URL
    const url = window.location.href;
    if (url.includes('usuarios')) return 'usuarios';
    if (url.includes('feligreses')) return 'feligreses';
    
    return null;
}

// Funciones para limpiar búsqueda
function clearUserSearch() {
    window.location.href = '?section=usuarios';
}

function clearFeligresSearch() {
    window.location.href = '?section=feligreses';
}

// Recargar tabla (para ser llamada después de acciones)
function reloadTable() {
    const currentSection = new URLSearchParams(window.location.search).get('section');
    if (currentSection) {
        showContent(currentSection, document.getElementById('pageTitle').textContent);
    }
}