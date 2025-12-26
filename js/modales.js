// Funciones globales para manejar modales
function abrirModal(modalId, accion, id = null, tipo = null) {
    const modal = document.getElementById(modalId);
    
    // Configurar el modal específico
    switch(modalId) {
        case 'modalFeligres':
            configurarModalFeligres(accion, id);
            break;
        case 'modalVerFeligres':
            configurarModalVerFeligres(id);
            break;
        case 'modalSacramento':
            configurarModalSacramento(accion, id);
            break;
        case 'modalVerSacramento':
            configurarModalVerSacramento(id);
            break;
        case 'modalConfirmar':
            configurarModalConfirmar(accion, id, tipo);
            break;
    }
    
    modal.style.display = 'block';
}

function cerrarModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// Cerrar modal al hacer clic fuera del contenido
window.onclick = function(event) {
    const modals = document.getElementsByClassName('modal');
    for (let modal of modals) {
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    }
}

// Función para mostrar alertas
function showAlert(mensaje, tipo = 'success') {
    // Implementar función de alertas según tu sistema existente
    console.log(`${tipo}: ${mensaje}`);
}