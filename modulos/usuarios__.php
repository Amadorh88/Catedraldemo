<?php
// Procesar búsqueda si existe
$busqueda = $_GET['busqueda'] ?? '';
$filtroEstado = $_GET['estado'] ?? '';

// Obtener estadísticas ANTES de la consulta principal
$totalUsuarios = $bd->query("SELECT COUNT(*) as total FROM usuarios")->fetchColumn();
$usuariosActivos = $bd->query("SELECT COUNT(*) as total FROM usuarios WHERE estado = 1")->fetchColumn();
$usuariosInactivos = $totalUsuarios - $usuariosActivos;

// Obtener distribución por rol
$distribucionRol = $bd->query("SELECT rol, COUNT(*) as cantidad FROM usuarios WHERE estado = 1 GROUP BY rol")->fetchAll(PDO::FETCH_ASSOC);

// Estadísticas recientes
$usuariosRecientes = $bd->query("SELECT COUNT(*) as total FROM usuarios WHERE fecha_registro >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetchColumn();

// 1. Cambiar la tabla de 'feligreses' a 'usuarios'
$query = "SELECT * FROM usuarios WHERE 1=1";
$params = [];

if (!empty($busqueda)) {
    // 2. Ajustar campos de búsqueda: nombre, dni, usuario
    $query .= " AND (nombre LIKE ? OR dni LIKE ? OR usuario LIKE ?)";
    $searchTerm = safeSearch($busqueda); // Asumiendo que safeSearch() maneja el "%"
    $params = array_merge($params, array_fill(0, 3, $searchTerm)); // Ahora solo 3 campos
}

if (!empty($filtroEstado)) {
    // El campo 'estado' en 'usuarios' es TINYINT(1), pero aquí se compara con 'activo'/'inactivo'
    // Asumiendo que 'activo' = 1 y 'inactivo' = 0 para el filtro de estado.
    $estadoValor = ($filtroEstado == 'activo') ? 1 : 0;
    $query .= " AND estado = ?";
    $params[] = $estadoValor;
}

// Ordenar por fecha_registro, que existe en la tabla usuarios
$query .= " ORDER BY fecha_registro DESC LIMIT 50";

$stmt = $bd->prepare($query);
$stmt->execute($params);
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC); // Cambiar nombre de variable a $usuarios
?>

<!-- ESTADÍSTICAS ENCABEZADO -->
<div class="stats-header">
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-content">
                <h3><?php echo $totalUsuarios; ?></h3>
                <p>Total Usuarios</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon success">
                <i class="fas fa-user-check"></i>
            </div>
            <div class="stat-content">
                <h3><?php echo $usuariosActivos; ?></h3>
                <p>Activos</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon warning">
                <i class="fas fa-user-slash"></i>
            </div>
            <div class="stat-content">
                <h3><?php echo $usuariosInactivos; ?></h3>
                <p>Inactivos</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon info">
                <i class="fas fa-user-clock"></i>
            </div>
            <div class="stat-content">
                <h3><?php echo $usuariosRecientes; ?></h3>
                <p>Nuevos (7 días)</p>
            </div>
        </div>
    </div>
    
    <!-- Distribución por rol 
    <div class="role-distribution">
        <h4><i class="fas fa-chart-pie"></i> Distribución por Rol</h4>
        <div class="role-bars">
            <?php foreach($distribucionRol as $dist): 
                $porcentaje = $usuariosActivos > 0 ? round(($dist['cantidad'] / $usuariosActivos) * 100, 1) : 0;
                $roleName = getRoleDisplayName($dist['rol']);
            ?>
            <div class="role-bar">
                <div class="role-label"><?php echo $roleName; ?></div>
                <div class="role-progress">
                    <div class="role-progress-bar" style="width: <?php echo $porcentaje; ?>%"></div>
                    <div class="role-count"><?php echo $dist['cantidad']; ?> (<?php echo $porcentaje; ?>%)</div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
-->

<!-- CONTENIDO ORIGINAL DEL MÓDULO (MANTENIDO) -->
        <h2>Gestión de Usuarios 🧑‍💻</h2>
        
        <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px; margin-bottom: 1.5rem;">
            <h4 style="margin-top: 0; color: #2c3e50;">
                <i class="fas fa-search"></i> Buscar Usuarios
            </h4>
            <form id="formBusquedaUsuarios" method="GET" action="" style="display: grid; grid-template-columns: 1fr auto auto auto; gap: 1rem; align-items: end;">
                <input type="hidden" name="section" value="usuarios"> <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2c3e50;">
                        <i class="fas fa-filter"></i> Término de Búsqueda
                    </label>
                    <input type="text" name="busqueda" value="<?php echo htmlspecialchars($busqueda); ?>" 
                           placeholder="Buscar por nombre, DNI, usuario..." 
                           style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2c3e50;">
                        <i class="fas fa-user-tag"></i> Estado
                    </label>
                    <select name="estado" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                        <option value="">Todos</option>
                        <option value="activo" <?php echo $filtroEstado == 'activo' ? 'selected' : ''; ?>>Activos</option>
                        <option value="inactivo" <?php echo $filtroEstado == 'inactivo' ? 'selected' : ''; ?>>Inactivos</option>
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
            
            <?php if (!empty($busqueda) || !empty($filtroEstado)): ?>
            <div style="margin-top: 1rem; padding: 0.75rem; background: #e8f4fd; border-radius: 5px; border-left: 4px solid #3498db;">
                <strong>Filtros activos:</strong>
                <?php 
                $filtros = [];
                if (!empty($busqueda)) $filtros[] = "Búsqueda: \"$busqueda\"";
                
                // Muestra 'Activo' o 'Inactivo' según el valor del filtro, no el valor de la DB
                if (!empty($filtroEstado)) $filtros[] = "Estado: " . ucfirst($filtroEstado);
                
                echo implode(' • ', $filtros);
                ?>
                <span style="color: #7f8c8d; font-size: 0.9rem;">
                    • Resultados: <?php echo count($usuarios); ?> registros </span>
            </div>
            <?php endif; ?>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <button class="btn tooltip" onclick="abrirModalUsuario('crear')" 
                    style="width: auto; background: #27ae60; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 5px; cursor: pointer; font-weight: 600;">
                <i class="fas fa-user-plus"></i> Nuevo Usuario
                <span class="tooltiptext">Registrar nuevo usuario</span>
            </button>
            
            <div style="color: #7f8c8d; font-size: 0.9rem;">
                <i class="fas fa-info-circle"></i> Total: <?php echo count($usuarios); ?> usuarios 
                <span style="margin-left: 10px;">
                    <i class="fas fa-filter"></i> Filtrados: <?php echo count($usuarios); ?> de <?php echo $totalUsuarios; ?>
                </span>
            </div>
        </div>

        <div style="margin-top: 1.5rem; overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
                <thead>
                    <tr>
                        <th style="padding: 0.75rem 1rem; text-align: left; background-color: #2c3e50; color: white; font-weight: 600;">DNI</th>
                        <th style="padding: 0.75rem 1rem; text-align: left; background-color: #2c3e50; color: white; font-weight: 600;">Nombre Completo</th>
                        <th style="padding: 0.75rem 1rem; text-align: left; background-color: #2c3e50; color: white; font-weight: 600;">Usuario</th>
                        <th style="padding: 0.75rem 1rem; text-align: left; background-color: #2c3e50; color: white; font-weight: 600;">Rol</th>
                        <th style="padding: 0.75rem 1rem; text-align: left; background-color: #2c3e50; color: white; font-weight: 600;">F. Registro</th>
                        <th style="padding: 0.75rem 1rem; text-align: left; background-color: #2c3e50; color: white; font-weight: 600;">Estado</th>
                        <th style="padding: 0.75rem 1rem; text-align: left; background-color: #2c3e50; color: white; font-weight: 600;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($usuarios as $usuario): 
                        // Mapear el valor de 'estado' (TINYINT: 1=activo, 0=inactivo) a la cadena de texto
                        $estado_texto = ($usuario['estado'] == 1) ? 'activo' : 'inactivo';
                    ?>
                    <tr style="border-bottom: 1px solid #e0e0e0;">
                        <td style="padding: 0.75rem 1rem;"><?php echo htmlspecialchars($usuario['dni']); ?></td>
                        <td style="padding: 0.75rem 1rem;"><?php echo htmlspecialchars($usuario['nombre']); ?></td>
                        <td style="padding: 0.75rem 1rem;"><?php echo htmlspecialchars($usuario['usuario']); ?></td>
                        <td style="padding: 0.75rem 1rem;">
                            <span class="role-badge-small <?php echo $usuario['rol']; ?>">
                                <?php echo htmlspecialchars(ucfirst($usuario['rol'])); ?>
                            </span>
                        </td>
                        <td style="padding: 0.75rem 1rem;"><?php echo htmlspecialchars(date('Y-m-d', strtotime($usuario['fecha_registro']))); ?></td>
                        <td style="padding: 0.75rem 1rem;">
                            <span style="padding: 0.25rem 0.5rem; border-radius: 12px; font-size: 0.75rem; font-weight: bold; background-color: <?php echo $estado_texto == 'activo' ? '#d4edda' : '#f8d7da'; ?>; color: <?php echo $estado_texto == 'activo' ? '#155724' : '#721c24'; ?>;">
                                <i class="fas fa-<?php echo $estado_texto == 'activo' ? 'check-circle' : 'times-circle'; ?>"></i>
                                <?php echo ucfirst($estado_texto); ?>
                            </span>
                        </td>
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
                                <button class="btn-action btn-reset tooltip" onclick="resetPassword(<?php echo $usuario['id']; ?>)" title="Resetear contraseña">
                                    <i class="fas fa-key"></i>
                                    <span class="tooltiptext">Resetear contraseña</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <?php if(empty($usuarios)): ?>
                    <tr>
                        <td colspan="7" style="padding: 2rem; text-align: center; color: #7f8c8d;">
                            <i class="fas fa-search" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                            <h3>No se encontraron resultados</h3>
                            <p><?php echo !empty($busqueda) ? "No hay usuarios que coincidan con \"$busqueda\"" : "No hay usuarios registrados"; ?></p>
                            <?php if (!empty($busqueda)): ?>
                            <button onclick="limpiarBusquedaUsuarios()" class="btn" style="background: #3498db; color: white; border: none; padding: 0.5rem 1rem; border-radius: 5px; cursor: pointer; margin-top: 0.5rem;">
                                <i class="fas fa-times"></i> Limpiar búsqueda
                            </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

<!-- MODALES EXISTENTES (MANTENIDOS) -->
<div id="modalUsuario" class="modal" style="display:none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.4);">
    <!-- Mantener modal original -->
</div>

<!-- ESTILOS PARA LAS ESTADÍSTICAS -->
<style>
.stats-header {
    background: white;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-bottom: 25px;
}

.stat-card {
    display: flex;
    align-items: center;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
    border-left: 4px solid #3498db;
    transition: transform 0.3s;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.stat-icon {
    width: 50px;
    height: 50px;
    background: #3498db;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
    color: white;
    font-size: 1.2rem;
}

.stat-icon.success {
    background: #27ae60;
}

.stat-icon.warning {
    background: #f39c12;
}

.stat-icon.info {
    background: #3498db;
}

.stat-content h3 {
    margin: 0;
    font-size: 1.8rem;
    color: #2c3e50;
}

.stat-content p {
    margin: 5px 0 0 0;
    color: #7f8c8d;
    font-size: 0.9rem;
}

.role-distribution {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

.role-distribution h4 {
    margin: 0 0 15px 0;
    color: #2c3e50;
    display: flex;
    align-items: center;
    gap: 10px;
}

.role-bars {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.role-bar {
    display: flex;
    align-items: center;
    gap: 15px;
}

.role-label {
    min-width: 120px;
    font-weight: 600;
    color: #2c3e50;
    font-size: 0.9rem;
}

.role-progress {
    flex: 1;
    background: #e9ecef;
    height: 25px;
    border-radius: 12px;
    overflow: hidden;
    position: relative;
}

.role-progress-bar {
    height: 100%;
    background: linear-gradient(90deg, #3498db, #2ecc71);
    transition: width 1s ease-in-out;
}

.role-count {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 0.8rem;
    color: #2c3e50;
    font-weight: 600;
}

/* Estilos para badges de rol en tabla */
.role-badge-small {
    display: inline-block;
    padding: 3px 8px;
    border-radius: 12px;
    font-size: 0.7rem;
    font-weight: bold;
    text-transform: uppercase;
}

.role-badge-small.admin {
    background: #e74c3c;
    color: white;
}

.role-badge-small.secretaria {
    background: #3498db;
    color: white;
}

.role-badge-small.archivista {
    background: #27ae60;
    color: white;
}

.role-badge-small.parroco {
    background: #f39c12;
    color: white;
}

/* Botón de reset password */
.btn-reset {
    background-color: #9b59b6 !important;
}

.btn-reset:hover {
    background-color: #8e44ad !important;
}

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .role-bar {
        flex-direction: column;
        gap: 5px;
    }
    
    .role-label {
        min-width: auto;
    }
}
</style>

<!-- SCRIPT PARA LAS ESTADÍSTICAS -->
<script>
// Función para actualizar estadísticas en tiempo real
function updateUserStats() {
    fetch('api/get-user-stats.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Actualizar contadores
                document.querySelectorAll('.stat-card h3')[0].textContent = data.total;
                document.querySelectorAll('.stat-card h3')[1].textContent = data.activos;
                document.querySelectorAll('.stat-card h3')[2].textContent = data.inactivos;
                document.querySelectorAll('.stat-card h3')[3].textContent = data.recientes;
                
                // Actualizar distribución por rol
                updateRoleDistribution(data.distribucion);
            }
        })
        .catch(error => console.error('Error al obtener estadísticas:', error));
}

// Actualizar cada 30 segundos
setInterval(updateUserStats, 30000);

// Actualizar distribución por rol
function updateRoleDistribution(distribucion) {
    const roleBars = document.querySelectorAll('.role-bar');
    roleBars.forEach(bar => {
        const roleLabel = bar.querySelector('.role-label').textContent.trim();
        const roleData = distribucion.find(r => getRoleNameFromDisplay(roleLabel) === r.rol);
        
        if (roleData) {
            const progressBar = bar.querySelector('.role-progress-bar');
            const roleCount = bar.querySelector('.role-count');
            
            // Animar cambio de porcentaje
            const currentWidth = parseInt(progressBar.style.width) || 0;
            const newWidth = roleData.porcentaje;
            
            animateProgressBar(progressBar, currentWidth, newWidth);
            roleCount.textContent = `${roleData.cantidad} (${roleData.porcentaje}%)`;
        }
    });
}

// Función auxiliar para mapear nombre display a rol
function getRoleNameFromDisplay(displayName) {
    const map = {
        'Administrador': 'admin',
        'Secretaria': 'secretaria',
        'Archivista': 'archivista',
        'Párroco': 'parroco'
    };
    return map[displayName] || displayName.toLowerCase();
}

// Animar barra de progreso
function animateProgressBar(element, from, to) {
    let current = from;
    const step = (to - from) / 20; // 20 pasos
    const interval = setInterval(() => {
        current += step;
        element.style.width = current + '%';
        
        if ((step > 0 && current >= to) || (step < 0 && current <= to)) {
            element.style.width = to + '%';
            clearInterval(interval);
        }
    }, 50);
}

// Función para exportar estadísticas
function exportUserStats() {
    const stats = {
        total: <?php echo $totalUsuarios; ?>,
        activos: <?php echo $usuariosActivos; ?>,
        inactivos: <?php echo $usuariosInactivos; ?>,
        recientes: <?php echo $usuariosRecientes; ?>,
        distribucion: <?php echo json_encode($distribucionRol); ?>
    };
    
    const dataStr = "data:text/json;charset=utf-8," + encodeURIComponent(JSON.stringify(stats, null, 2));
    const downloadAnchor = document.createElement('a');
    downloadAnchor.setAttribute("href", dataStr);
    downloadAnchor.setAttribute("download", `estadisticas_usuarios_${new Date().toISOString().split('T')[0]}.json`);
    document.body.appendChild(downloadAnchor);
    downloadAnchor.click();
    downloadAnchor.remove();
    
    showAlert('Estadísticas exportadas correctamente', 'success');
}

// Función para imprimir estadísticas
function printUserStats() {
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Estadísticas de Usuarios</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 30px; }
                .header { text-align: center; margin-bottom: 30px; }
                .stats-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin: 20px 0; }
                .stat-box { border: 1px solid #ddd; padding: 15px; border-radius: 5px; text-align: center; }
                .stat-number { font-size: 24px; font-weight: bold; color: #2c3e50; }
                .stat-label { color: #7f8c8d; margin-top: 5px; }
                .role-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                .role-table th, .role-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                .role-table th { background: #f8f9fa; }
                .footer { margin-top: 30px; text-align: center; font-size: 12px; color: #95a5a6; }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>Estadísticas de Usuarios</h1>
                <p>Archidiócesis de Malabo - Sistema Parroquial</p>
                <p>Generado: ${new Date().toLocaleDateString()} ${new Date().toLocaleTimeString()}</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-box">
                    <div class="stat-number"><?php echo $totalUsuarios; ?></div>
                    <div class="stat-label">Total Usuarios</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number"><?php echo $usuariosActivos; ?></div>
                    <div class="stat-label">Usuarios Activos</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number"><?php echo $usuariosInactivos; ?></div>
                    <div class="stat-label">Usuarios Inactivos</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number"><?php echo $usuariosRecientes; ?></div>
                    <div class="stat-label">Nuevos (7 días)</div>
                </div>
            </div>
            
            <h3>Distribución por Rol</h3>
            <table class="role-table">
                <tr>
                    <th>Rol</th>
                    <th>Cantidad</th>
                    <th>Porcentaje</th>
                </tr>
                <?php foreach($distribucionRol as $dist): 
                    $porcentaje = $usuariosActivos > 0 ? round(($dist['cantidad'] / $usuariosActivos) * 100, 1) : 0;
                ?>
                <tr>
                    <td><?php echo getRoleDisplayName($dist['rol']); ?></td>
                    <td><?php echo $dist['cantidad']; ?></td>
                    <td><?php echo $porcentaje; ?>%</td>
                </tr>
                <?php endforeach; ?>
            </table>
            
            <div class="footer">
                <p>Documento generado automáticamente por el Sistema Parroquial</p>
            </div>
            
            <script>
                window.onload = function() {
                    window.print();
                    setTimeout(function() { window.close(); }, 1000);
                };
            <\/script>
        </body>
        </html>
    `);
    printWindow.document.close();
}

// Agregar botones de estadísticas al encabezado
document.addEventListener('DOMContentLoaded', function() {
    // Agregar botones de estadísticas si no existen
    const actionBar = document.querySelector('div[style*="justify-content: space-between"]');
    if (actionBar) {
        const statsButtons = document.createElement('div');
        statsButtons.style.display = 'flex';
        statsButtons.style.gap = '10px';
        statsButtons.innerHTML = `
            <button class="btn tooltip" onclick="printUserStats()" style="background: #9b59b6; color: white; border: none; padding: 0.5rem 1rem; border-radius: 5px; cursor: pointer;">
                <i class="fas fa-chart-bar"></i> Estadísticas
            </button>
            <button class="btn tooltip" onclick="exportUserStats()" style="background: #2ecc71; color: white; border: none; padding: 0.5rem 1rem; border-radius: 5px; cursor: pointer;">
                <i class="fas fa-download"></i> Exportar
            </button>
        `;
        
        actionBar.insertBefore(statsButtons, actionBar.firstChild);
    }
});
</script>

<!-- API para obtener estadísticas en tiempo real -->
<?php
// Crear archivo api/get-user-stats.php si no existe
?>