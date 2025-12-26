<?php
// Nota: Se asume que la función safeSearch() está definida y que la conexión $bd (PDO) está establecida.

// Procesar búsqueda si existe
$busqueda = $_GET['busqueda'] ?? '';
$filtro_rol = $_GET['rol'] ?? '';
$filtro_estado = $_GET['estado'] ?? '';

// Query para la tabla 'usuarios'
$query = "SELECT id, nombre, dni, usuario, rol, estado, fecha_registro FROM usuarios WHERE 1=1";
$params = [];

if (!empty($busqueda)) {
    $query .= " AND (nombre LIKE ? OR dni LIKE ? OR usuario LIKE ?)";
    $searchTerm = safeSearch($busqueda); 
    $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm]);
}

if (!empty($filtro_rol)) {
    $query .= " AND rol = ?";
    $params[] = $filtro_rol;
}

if ($filtro_estado !== '') {
    $query .= " AND estado = ?";
    $params[] = $filtro_estado;
}

$query .= " ORDER BY id DESC LIMIT 50";

try {
    $stmt = $bd->prepare($query);
    $stmt->execute($params);
    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $usuarios = []; 
    echo "<div style='color: red; padding: 10px; border: 1px solid red;'>Error en la consulta de base de datos: " . $e->getMessage() . "</div>";
}
?>

        <h2>Gestión de Usuarios</h2>
        
        <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px; margin-bottom: 1.5rem;">
            <h4 style="margin-top: 0; color: #2c3e50;">
                <i class="fas fa-search"></i> Buscar Usuarios
            </h4>
            <form id="formBusquedaUsuarios" method="GET" action="" style="display: grid; grid-template-columns: 1fr auto auto; gap: 1rem; align-items: end;">
                <input type="hidden" name="section" value="usuarios">
                
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2c3e50;">
                        <i class="fas fa-filter"></i> Término de Búsqueda
                    </label>
                    <input type="text" name="busqueda" value="<?php echo htmlspecialchars($busqueda); ?>" 
                           placeholder="Buscar por nombre, DNI o usuario..." 
                           style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2c3e50;">
                        <i class="fas fa-user-tag"></i> Rol
                    </label>
                    <select name="rol" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                        <option value="">Todos los roles</option>
                        <option value="admin" <?php echo $filtro_rol == 'admin' ? 'selected' : ''; ?>>Administrador</option>
                        <option value="secretario" <?php echo $filtro_rol == 'secretario' ? 'selected' : ''; ?>>Secretario</option>
                        <option value="archivista" <?php echo $filtro_rol == 'archivista' ? 'selected' : ''; ?>>Archivista</option>
                        <option value="parroco" <?php echo $filtro_rol == 'parroco' ? 'selected' : ''; ?>>Párroco</option>
                    </select>
                </div>
                
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2c3e50;">
                        <i class="fas fa-toggle-on"></i> Estado
                    </label>
                    <select name="estado" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                        <option value="">Todos</option>
                        <option value="1" <?php echo $filtro_estado == '1' ? 'selected' : ''; ?>>Activo</option>
                        <option value="0" <?php echo $filtro_estado == '0' ? 'selected' : ''; ?>>Inactivo</option>
                    </select>
                </div>
                
                <div>
                    <button type="submit" class="btn tooltip" 
                            style="background: #3498db; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 5px; cursor: pointer; font-weight: 600; height: 48px;">
                        <i class="fas fa-search"></i> Buscar
                        <span class="tooltiptext">Ejecutar búsqueda</span>
                    </button>
                </div>
                
                <div>
                    <button type="button" onclick="limpiarBusquedaUsuarios()" class="btn tooltip"
                            style="background: #95a5a6; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 5px; cursor: pointer; font-weight: 600; height: 48px;">
                        <i class="fas fa-broom"></i> Limpiar
                        <span class="tooltiptext">Limpiar filtros</span>
                    </button>
                </div>
            </form>
            
            <?php if (!empty($busqueda) || !empty($filtro_rol) || $filtro_estado !== ''): ?>
            <div style="margin-top: 1rem; padding: 0.75rem; background: #e8f4fd; border-radius: 5px; border-left: 4px solid #3498db;">
                <strong>Filtros activos:</strong>
                <?php 
                $filtros = [];
                if (!empty($busqueda)) $filtros[] = "Búsqueda: \"$busqueda\"";
                if (!empty($filtro_rol)) {
                    $roles = [
                        'admin' => 'Administrador',
                        'secretario' => 'Secretario',
                        'archivista' => 'Archivista',
                        'parroco' => 'Párroco'
                    ];
                    $filtros[] = "Rol: " . ($roles[$filtro_rol] ?? $filtro_rol);
                }
                if ($filtro_estado !== '') {
                    $filtros[] = "Estado: " . ($filtro_estado == '1' ? 'Activo' : 'Inactivo');
                }
                echo implode(' • ', $filtros);
                ?>
                <span style="color: #7f8c8d; font-size: 0.9rem;">
                    • Resultados: <?php echo count($usuarios); ?> registros
                </span>
            </div>
            <?php endif; ?>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <div>
                <button class="btn tooltip" onclick="abrirModalUsuario('crear')" 
                        style="width: auto; background: #27ae60; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 5px; cursor: pointer; font-weight: 600; margin-right: 10px;">
                    <i class="fas fa-user-plus"></i> Nuevo Usuario
                    <span class="tooltiptext">Crear nuevo usuario</span>
                </button>
                
                <button class="btn tooltip" onclick="imprimirListaUsuarios()" 
                        style="width: auto; background: #34495e; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 5px; cursor: pointer; font-weight: 600;">
                    <i class="fas fa-print"></i> Imprimir Lista
                    <span class="tooltiptext">Imprimir la lista actual de usuarios</span>
                </button>
            </div>
            
            <div style="color: #7f8c8d; font-size: 0.9rem;">
                <i class="fas fa-info-circle"></i> Total: <?php echo count($usuarios); ?> usuarios
            </div>
        </div>

        <div style="margin-top: 1.5rem; overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
                <thead>
                    <tr>
                        <th style="padding: 0.75rem 1rem; text-align: left; background-color: #2c3e50; color: white; font-weight: 600;">ID</th>
                        <th style="padding: 0.75rem 1rem; text-align: left; background-color: #2c3e50; color: white; font-weight: 600;">Nombre</th>
                        <th style="padding: 0.75rem 1rem; text-align: left; background-color: #2c3e50; color: white; font-weight: 600;">DNI</th>
                        <th style="padding: 0.75rem 1rem; text-align: left; background-color: #2c3e50; color: white; font-weight: 600;">Usuario</th>
                        <th style="padding: 0.75rem 1rem; text-align: left; background-color: #2c3e50; color: white; font-weight: 600;">Rol</th>
                        <th style="padding: 0.75rem 1rem; text-align: left; background-color: #2c3e50; color: white; font-weight: 600;">Estado</th>
                        <th style="padding: 0.75rem 1rem; text-align: left; background-color: #2c3e50; color: white; font-weight: 600;">Fec. Registro</th>
                        <th style="padding: 0.75rem 1rem; text-align: left; background-color: #2c3e50; color: white; font-weight: 600;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($usuarios as $usuario): ?>
                    <tr style="border-bottom: 1px solid #e0e0e0;">
                        <td style="padding: 0.75rem 1rem;"><?php echo htmlspecialchars($usuario['id']); ?></td>
                        <td style="padding: 0.75rem 1rem;"><?php echo htmlspecialchars($usuario['nombre']); ?></td>
                        <td style="padding: 0.75rem 1rem;"><?php echo htmlspecialchars($usuario['dni']); ?></td>
                        <td style="padding: 0.75rem 1rem;"><?php echo htmlspecialchars($usuario['usuario']); ?></td>
                        <td style="padding: 0.75rem 1rem;">
                            <span style="padding: 0.25rem 0.5rem; border-radius: 3px; font-size: 0.85rem; font-weight: 600; 
                                background-color: <?php 
                                    switch($usuario['rol']) {
                                        case 'admin': echo '#e74c3c'; break;
                                        case 'secretario': echo '#3498db'; break;
                                        case 'archivista': echo '#2ecc71'; break;
                                        case 'parroco': echo '#9b59b6'; break;
                                        default: echo '#95a5a6';
                                    }
                                ?>; color: white;">
                                <?php 
                                $roles = [
                                    'admin' => 'Admin',
                                    'secretario' => 'Secretario',
                                    'archivista' => 'Archivista',
                                    'parroco' => 'Párroco'
                                ];
                                echo htmlspecialchars($roles[$usuario['rol']] ?? $usuario['rol']); 
                                ?>
                            </span>
                        </td>
                        <td style="padding: 0.75rem 1rem;">
                            <span style="padding: 0.25rem 0.5rem; border-radius: 3px; font-size: 0.85rem; font-weight: 600; 
                                background-color: <?php echo $usuario['estado'] == 1 ? '#2ecc71' : '#e74c3c'; ?>; color: white;">
                                <?php echo $usuario['estado'] == 1 ? 'Activo' : 'Inactivo'; ?>
                            </span>
                        </td>
                        <td style="padding: 0.75rem 1rem;"><?php echo date('d/m/Y', strtotime($usuario['fecha_registro'])); ?></td>
                        <td style="padding: 0.75rem 1rem;">
                            <div style="display: flex; gap: 0.5rem;">
                                <button class="btn-action btn-view tooltip" onclick="verUsuario(<?php echo $usuario['id']; ?>)">
                                    <i class="fas fa-eye"></i>
                                    <span class="tooltiptext">Ver detalles</span>
                                </button>
                                <button class="btn-action btn-edit tooltip" onclick="abrirModalUsuario('editar', <?php echo $usuario['id']; ?>)">
                                    <i class="fas fa-edit"></i>
                                    <span class="tooltiptext">Editar</span>
                                </button>
                                <button class="btn-action btn-delete tooltip" onclick="eliminarUsuario(<?php echo $usuario['id']; ?>)">
                                    <i class="fas fa-trash"></i>
                                    <span class="tooltiptext">Eliminar</span>
                                </button>
                                <?php if($usuario['estado'] == 1): ?>
                                <button class="btn-action tooltip" onclick="cambiarEstadoUsuario(<?php echo $usuario['id']; ?>, 0)" style="background-color: #f39c12;">
                                    <i class="fas fa-toggle-off"></i>
                                    <span class="tooltiptext">Desactivar</span>
                                </button>
                                <?php else: ?>
                                <button class="btn-action tooltip" onclick="cambiarEstadoUsuario(<?php echo $usuario['id']; ?>, 1)" style="background-color: #2ecc71;">
                                    <i class="fas fa-toggle-on"></i>
                                    <span class="tooltiptext">Activar</span>
                                </button>
                                <?php endif; ?>
                                <button class="btn-action tooltip" onclick="resetearPassword(<?php echo $usuario['id']; ?>)" style="background-color: #34495e;">
                                    <i class="fas fa-key"></i>
                                    <span class="tooltiptext">Resetear Contraseña</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <?php if(empty($usuarios)): ?>
                    <tr>
                        <td colspan="8" style="padding: 2rem; text-align: center; color: #7f8c8d;">
                            <i class="fas fa-search" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                            <h3>No se encontraron resultados</h3>
                            <p><?php echo !empty($busqueda) || !empty($filtro_rol) || $filtro_estado !== '' ? "No hay usuarios que coincidan con los filtros" : "No hay usuarios registrados"; ?></p>
                            <?php if (!empty($busqueda) || !empty($filtro_rol) || $filtro_estado !== ''): ?>
                            <button onclick="limpiarBusquedaUsuarios()" class="btn" style="background: #3498db; color: white; border: none; padding: 0.5rem 1rem; border-radius: 5px; cursor: pointer; margin-top: 0.5rem;">
                                <i class="fas fa-times"></i> Limpiar filtros
                            </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Modal para crear/editar usuario -->
        <div id="modalUsuario" class="modal" style="display:none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.4);">
            <div class="modal-content" style="background-color: #fefefe; margin: 10% auto; padding: 20px; border: 1px solid #888; width: 80%; max-width: 600px; border-radius: 8px;">
                <span class="close" onclick="cerrarModalUsuario()" style="color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer;">&times;</span>
                <h3 id="modalTitleUsuario"></h3>
                <form id="formUsuario">
                    <input type="hidden" name="action" id="formActionUsuario">
                    <input type="hidden" name="id" id="id_usuario">

                    <div style="margin-bottom: 1rem;">
                        <label for="nombre">Nombre Completo:</label>
                        <input type="text" id="nombre" name="nombre" required style="width: 100%; padding: 0.5rem; margin-top: 0.25rem;">
                    </div>
                    
                    <div style="margin-bottom: 1rem;">
                        <label for="dni">DNI:</label>
                        <input type="text" id="dni" name="dni" required style="width: 100%; padding: 0.5rem; margin-top: 0.25rem;" maxlength="20">
                    </div>
                    
                    <div style="margin-bottom: 1rem;">
                        <label for="usuario">Nombre de Usuario:</label>
                        <input type="text" id="usuario" name="usuario" required style="width: 100%; padding: 0.5rem; margin-top: 0.25rem;" maxlength="50">
                    </div>
                    
                    <div id="contrasenaContainer" style="margin-bottom: 1rem;">
                        <label for="contrasena">Contraseña:</label>
                        <input type="password" id="contrasena" name="contrasena" style="width: 100%; padding: 0.5rem; margin-top: 0.25rem;">
                        <small style="color: #7f8c8d; display: block; margin-top: 0.25rem;">Dejar en blanco para mantener la contraseña actual</small>
                    </div>
                    
                    <div id="confirmarContrasenaContainer" style="margin-bottom: 1rem;">
                        <label for="confirmar_contrasena">Confirmar Contraseña:</label>
                        <input type="password" id="confirmar_contrasena" name="confirmar_contrasena" style="width: 100%; padding: 0.5rem; margin-top: 0.25rem;">
                    </div>
                    
                    <div style="margin-bottom: 1rem;">
                        <label for="rol">Rol:</label>
                        <select id="rol" name="rol" required style="width: 100%; padding: 0.5rem; margin-top: 0.25rem;">
                            <option value="">Seleccionar rol</option>
                            <option value="admin">Administrador</option>
                            <option value="secretario">Secretario</option>
                            <option value="archivista">Archivista</option>
                            <option value="parroco">Párroco</option>
                        </select>
                    </div>
                    
                    <div style="margin-bottom: 1rem;">
                        <label for="estado">Estado:</label>
                        <select id="estado" name="estado" required style="width: 100%; padding: 0.5rem; margin-top: 0.25rem;">
                            <option value="1">Activo</option>
                            <option value="0">Inactivo</option>
                        </select>
                    </div>
                    
                    <button type="submit" id="submitButtonUsuario" class="btn" style="background: #27ae60; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 5px; cursor: pointer; float: right;">Guardar</button>
                    <button type="button" class="btn" onclick="cerrarModalUsuario()" style="background: #95a5a6; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 5px; cursor: pointer; margin-right: 10px; float: right;">Cancelar</button>
                    <div style="clear: both;"></div>
                </form>
            </div>
        </div>

        <!-- Modal para ver detalles del usuario -->
        <div id="modalVerUsuario" class="modal" style="display:none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.4);">
            <div class="modal-content" style="background-color: #fefefe; margin: 10% auto; padding: 20px; border: 1px solid #888; width: 80%; max-width: 600px; border-radius: 8px;">
                <span class="close" onclick="cerrarModalVerUsuario()" style="color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer;">&times;</span>
                <h3 style="color: #3498db;">Detalles del Usuario</h3>
                <div id="detalleUsuario" style="line-height: 1.8;">
                    <!-- Los detalles se cargarán aquí dinámicamente -->
                </div>
                <div style="clear: both;"></div>
            </div>
        </div>

        <!-- Modal para resetear contraseña -->
        <div id="modalResetPassword" class="modal" style="display:none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.4);">
            <div class="modal-content" style="background-color: #fefefe; margin: 10% auto; padding: 20px; border: 1px solid #888; width: 80%; max-width: 500px; border-radius: 8px;">
                <span class="close" onclick="cerrarModalResetPassword()" style="color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer;">&times;</span>
                <h3 style="color: #3498db;">Resetear Contraseña</h3>
                <div id="resetPasswordContent">
                    <!-- Contenido dinámico -->
                </div>
                <div style="clear: both;"></div>
            </div>
        </div>

        <script src="js/usuarios.js"></script>