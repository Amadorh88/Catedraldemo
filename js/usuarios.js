// Funciones para la gestión de usuarios

// Limpiar búsqueda
function limpiarBusquedaUsuarios() {
    window.location.href = 'index.php?section=usuarios';
}

// Abrir modal para crear/editar usuario
function abrirModalUsuario(accion, id = null) {
    const modal = document.getElementById('modalUsuario');
    const modalTitle = document.getElementById('modalTitleUsuario');
    const formAction = document.getElementById('formActionUsuario');
    const form = document.getElementById('formUsuario');
    const contrasenaContainer = document.getElementById('contrasenaContainer');
    const confirmarContrasenaContainer = document.getElementById('confirmarContrasenaContainer');
    
    // Resetear formulario
    form.reset();
    
    if (accion === 'crear') {
        modalTitle.textContent = 'Crear Nuevo Usuario';
        formAction.value = 'crear';
        document.getElementById('id_usuario').value = '';
        
        // Mostrar campos de contraseña para crear
        contrasenaContainer.style.display = 'block';
        confirmarContrasenaContainer.style.display = 'block';
        document.getElementById('contrasena').required = true;
        document.getElementById('confirmar_contrasena').required = true;
    } else {
        modalTitle.textContent = 'Editar Usuario';
        formAction.value = 'editar';
        
        // Ocultar campos de contraseña para editar
        contrasenaContainer.style.display = 'none';
        confirmarContrasenaContainer.style.display = 'none';
        document.getElementById('contrasena').required = false;
        document.getElementById('confirmar_contrasena').required = false;
        
        // Cargar datos del usuario
        cargarDatosUsuario(id);
    }
    
    modal.style.display = 'block';
}

// Cerrar modal de usuario
function cerrarModalUsuario() {
    document.getElementById('modalUsuario').style.display = 'none';
}

// Cargar datos del usuario para editar
function cargarDatosUsuario(id) {
    fetch(`ajax/usuarios.php?action=get&id=${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('id_usuario').value = data.usuario.id;
                document.getElementById('nombre').value = data.usuario.nombre;
                document.getElementById('dni').value = data.usuario.dni;
                document.getElementById('usuario').value = data.usuario.usuario;
                document.getElementById('rol').value = data.usuario.rol;
                document.getElementById('estado').value = data.usuario.estado;
            } else {
                alert('Error al cargar datos del usuario: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al cargar datos del usuario');
        });
}

// Ver detalles del usuario
function verUsuario(id) {
    fetch(`ajax/usuarios.php?action=ver&id=${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const detalles = document.getElementById('detalleUsuario');
                const usuario = data.usuario;
                
                let contenido = `
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div>
                            <strong>ID:</strong><br>
                            ${usuario.id}
                        </div>
                        <div>
                            <strong>Nombre:</strong><br>
                            ${usuario.nombre}
                        </div>
                        <div>
                            <strong>DNI:</strong><br>
                            ${usuario.dni}
                        </div>
                        <div>
                            <strong>Usuario:</strong><br>
                            ${usuario.usuario}
                        </div>
                        <div>
                            <strong>Rol:</strong><br>
                            <span style="padding: 0.25rem 0.5rem; border-radius: 3px; font-size: 0.85rem; font-weight: 600; 
                                background-color: ${getColorRol(usuario.rol)}; color: white;">
                                ${getNombreRol(usuario.rol)}
                            </span>
                        </div>
                        <div>
                            <strong>Estado:</strong><br>
                            <span style="padding: 0.25rem 0.5rem; border-radius: 3px; font-size: 0.85rem; font-weight: 600; 
                                background-color: ${usuario.estado == 1 ? '#2ecc71' : '#e74c3c'}; color: white;">
                                ${usuario.estado == 1 ? 'Activo' : 'Inactivo'}
                            </span>
                        </div>
                        <div>
                            <strong>Fecha Registro:</strong><br>
                            ${formatFecha(usuario.fecha_registro)}
                        </div>
                    </div>
                `;
                
                detalles.innerHTML = contenido;
                document.getElementById('modalVerUsuario').style.display = 'block';
            } else {
                alert('Error al cargar detalles: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al cargar detalles del usuario');
        });
}

// Cerrar modal de ver usuario
function cerrarModalVerUsuario() {
    document.getElementById('modalVerUsuario').style.display = 'none';
}

// Eliminar usuario
function eliminarUsuario(id) {
    if (confirm('¿Está seguro de eliminar este usuario? Esta acción no se puede deshacer.')) {
        fetch(`ajax/usuarios.php?action=eliminar&id=${id}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Usuario eliminado correctamente');
                    location.reload();
                } else {
                    alert('Error al eliminar usuario: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al eliminar usuario');
            });
    }
}

// Cambiar estado del usuario (activar/desactivar)
function cambiarEstadoUsuario(id, nuevoEstado) {
    const accion = nuevoEstado == 1 ? 'activar' : 'desactivar';
    const mensaje = nuevoEstado == 1 ? 
        '¿Está seguro de activar este usuario?' : 
        '¿Está seguro de desactivar este usuario?';
    
    if (confirm(mensaje)) {
        fetch(`ajax/usuarios.php?action=cambiar_estado&id=${id}&estado=${nuevoEstado}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(`Usuario ${accion}do correctamente`);
                    location.reload();
                } else {
                    alert(`Error al ${accion} usuario: ` + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert(`Error al ${accion} usuario`);
            });
    }
}

// Resetear contraseña
function resetearPassword(id) {
    const modal = document.getElementById('modalResetPassword');
    const content = document.getElementById('resetPasswordContent');
    
    content.innerHTML = `
        <p>¿Está seguro de resetear la contraseña de este usuario? Se generará una nueva contraseña aleatoria.</p>
        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
            <button onclick="confirmarResetPassword(${id})" class="btn" style="background: #27ae60; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 5px; cursor: pointer;">
                <i class="fas fa-check"></i> Sí, resetear
            </button>
            <button onclick="cerrarModalResetPassword()" class="btn" style="background: #95a5a6; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 5px; cursor: pointer;">
                <i class="fas fa-times"></i> Cancelar
            </button>
        </div>
    `;
    
    modal.style.display = 'block';
}

// Confirmar resetear contraseña
function confirmarResetPassword(id) {
    fetch(`ajax/usuarios.php?action=reset_password&id=${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const content = document.getElementById('resetPasswordContent');
                content.innerHTML = `
                    <p style="color: #27ae60; font-weight: bold;">Contraseña reseteada correctamente</p>
                    <p>La nueva contraseña es: <strong>${data.nueva_password}</strong></p>
                    <p style="color: #e74c3c; font-size: 0.9rem;">¡Asegúrese de guardar esta contraseña! No podrá verla nuevamente.</p>
                    <button onclick="cerrarModalResetPassword()" class="btn" style="background: #3498db; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 5px; cursor: pointer; margin-top: 1rem;">
                        <i class="fas fa-times"></i> Cerrar
                    </button>
                `;
            } else {
                alert('Error al resetear contraseña: ' + data.message);
                cerrarModalResetPassword();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al resetear contraseña');
            cerrarModalResetPassword();
        });
}

// Cerrar modal de resetear contraseña
function cerrarModalResetPassword() {
    document.getElementById('modalResetPassword').style.display = 'none';
}

// Imprimir lista de usuarios
function imprimirListaUsuarios() {
    window.open('reportes/usuarios.php', '_blank');
}

// Funciones auxiliares
function getColorRol(rol) {
    switch(rol) {
        case 'admin': return '#e74c3c';
        case 'secretario': return '#3498db';
        case 'archivista': return '#2ecc71';
        case 'parroco': return '#9b59b6';
        default: return '#95a5a6';
    }
}

function getNombreRol(rol) {
    const roles = {
        'admin': 'Administrador',
        'secretario': 'Secretario',
        'archivista': 'Archivista',
        'parroco': 'Párroco'
    };
    return roles[rol] || rol;
}

function formatFecha(fecha) {
    const date = new Date(fecha);
    return date.toLocaleDateString('es-ES', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// Manejar envío del formulario
document.getElementById('formUsuario').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    // Validar contraseñas si se están cambiando
    if (document.getElementById('formActionUsuario').value === 'crear') {
        const contrasena = document.getElementById('contrasena').value;
        const confirmar = document.getElementById('confirmar_contrasena').value;
        
        if (contrasena !== confirmar) {
            alert('Las contraseñas no coinciden');
            return;
        }
    }
    
    fetch('ajax/usuarios.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            cerrarModalUsuario();
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al guardar usuario');
    });
});

// Cerrar modales al hacer clic fuera
window.onclick = function(event) {
    const modalUsuario = document.getElementById('modalUsuario');
    const modalVerUsuario = document.getElementById('modalVerUsuario');
    const modalResetPassword = document.getElementById('modalResetPassword');
    
    if (event.target == modalUsuario) {
        cerrarModalUsuario();
    }
    if (event.target == modalVerUsuario) {
        cerrarModalVerUsuario();
    }
    if (event.target == modalResetPassword) {
        cerrarModalResetPassword();
    }
}