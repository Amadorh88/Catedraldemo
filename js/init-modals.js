// Inicializar sistema de modales y botones
document.addEventListener('DOMContentLoaded', function() {
    console.log('Inicializando sistema de modales...');
    
    // Crear modal universal si no existe
    if (!document.getElementById('universalModal')) {
        const modal = document.createElement('div');
        modal.id = 'universalModal';
        modal.className = 'modal';
        document.body.appendChild(modal);
        
        // Cerrar modal al hacer clic fuera
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                ModalSystem.close();
            }
        });
    }
    
    // Agregar tecla ESC para cerrar modales
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            ModalSystem.close();
        }
    });
    
    // Mejorar todos los formularios de búsqueda
    enhanceAllSearchForms();
    
    // Mejorar todos los botones de acción
    enhanceAllActionButtons();
    
    console.log('Sistema de modales inicializado correctamente');
});

function enhanceAllSearchForms() {
    // Mejorar formularios específicos
    enhanceSearchForm('usuarios', 'Buscar por nombre, DNI o usuario...');
    enhanceSearchForm('feligreses', 'Buscar por nombre, padre o madre...');
    enhanceSearchForm('catequesis', 'Buscar por feligrés, curso o tipo...');
    // ... agregar más módulos
}

function enhanceSearchForm(module, placeholder) {
    const forms = document.querySelectorAll(`form[action*="${module}"], form input[name*="${module}"]`);
    
    forms.forEach(form => {
        if (!form.classList.contains('enhanced')) {
            form.classList.add('enhanced');
            
            // Agregar botón de búsqueda avanzada
            const advancedBtn = document.createElement('button');
            advancedBtn.type = 'button';
            advancedBtn.className = 'btn-advanced';
            advancedBtn.innerHTML = '<i class="fas fa-filter"></i> Avanzada';
            advancedBtn.onclick = () => ModalSystem.open(module, 'buscar');
            
            form.appendChild(advancedBtn);
        }
    });
}

function enhanceAllActionButtons() {
    // Reemplazar botones antiguos por nuevos
    document.querySelectorAll('[onclick*="ver"], [onclick*="Ver"]').forEach(btn => {
        const match = btn.getAttribute('onclick').match(/(\d+)/);
        if (match) {
            const id = match[0];
            const module = detectModuleFromContext(btn);
            if (module) {
                btn.onclick = () => ModalSystem.open(module, 'ver', id);
                btn.className = 'btn-action btn-view tooltip';
                btn.innerHTML = '<i class="fas fa-eye"></i>';
            }
        }
    });
    
    // Similar para editar, eliminar, etc.
}

function detectModuleFromContext(element) {
    // Detectar módulo basado en contexto
    const table = element.closest('table');
    const page = window.location.href;
    
    if (table && table.id) {
        if (table.id.includes('usuarios')) return 'usuarios';
        if (table.id.includes('feligres')) return 'feligreses';
    }
    
    if (page.includes('usuarios')) return 'usuarios';
    if (page.includes('feligreses')) return 'feligreses';
    if (page.includes('catequesis')) return 'catequesis';
    if (page.includes('bautismo')) return 'bautismo';
    
    return null;
}