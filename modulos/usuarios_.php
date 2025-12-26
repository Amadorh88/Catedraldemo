<?php
// Procesar búsqueda si existe
$busqueda = $_GET['busqueda'] ?? '';
$filtroEstado = $_GET['estado'] ?? '';

// Query optimizada para búsqueda
$query = "SELECT * FROM usuarios WHERE 1=1";
$params = [];

if (!empty($busqueda)) {
    $query .= " AND (nombre LIKE ? OR dni LIKE ? OR usuario LIKE ?)";
    $searchTerm = "%" . trim($busqueda) . "%";
    $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm]);
}

if (!empty($filtroEstado)) {
    $query .= " AND estado = ?";
    $params[] = $filtroEstado;
}

$query .= " ORDER BY fecha_registro DESC LIMIT 50";

$stmt = $bd->prepare($query);
$stmt->execute($params);
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Obtener estadísticas
$totalUsuarios = $bd->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();
$usuariosActivos = $bd->query("SELECT COUNT(*) FROM usuarios WHERE estado = 1")->fetchColumn();
?>

<div class="module-header">
    <h2><i class="fas fa-users-cog"></i> Gestión de Usuarios</h2>
    <div class="module-stats">
        <span class="stat-item"><i class="fas fa-user-check"></i> Activos: <?php echo $usuariosActivos; ?></span>
        <span class="stat-item"><i class="fas fa-user-slash"></i> Inactivos: <?php echo $totalUsuarios - $usuariosActivos; ?></span>
        <span class="stat-item"><i class="fas fa-chart-line"></i> Total: <?php echo $totalUsuarios; ?></span>
    </div>
</div>

<!-- Formulario de búsqueda mejorado -->
<div class="search-section">
    <div class="search-form-container">
        <h4><i class="fas fa-search"></i> Buscar Usuarios</h4>
        <form method="GET" action="" class="search-form">
            <input type="hidden" name="section" value="usuarios">
            
            <div class="search-row">
                <input type="text" name="busqueda" value="<?php echo htmlspecialchars($busqueda); ?>" 
                       placeholder="Buscar por nombre, DNI o usuario..." 
                       class="search-input">
                
                <select name="estado" class="search-select">
                    <option value="">Todos los estados</option>
                    <option value="1" <?php echo $filtroEstado == '1' ? 'selected' : ''; ?>>Activos</option>
                    <option value="0" <?php echo $filtroEstado == '0' ? 'selected' : ''; ?>>Inactivos</option>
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
            
            <?php if (!empty($busqueda) || !empty($filtroEstado)): ?>
            <div class="active-filters">
                <strong><i class="fas fa-filter"></i> Filtros activos:</strong>
                <?php 
                $filtros = [];
                if (!empty($busqueda)) $filtros[] = "Búsqueda: \"$busqueda\"";
                if (!empty($filtroEstado)) $filtros[] = "Estado: " . ($filtroEstado == '1' ? 'Activo' : 'Inactivo');
                echo implode(' • ', $filtros);
                ?>
                <span class="filter-count">
                    <i class="fas fa-list"></i> Resultados: <?php echo count($usuarios); ?> usuarios
                </span>
            </div>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Barra de acciones principales -->
<div class="action-bar">
    <div class="action-group">
        <button class="btn-create tooltip" onclick="ModalSystem.open('usuarios', 'crear')">
            <i class="fas fa-user-plus"></i> Nuevo Usuario
            <span class="tooltiptext">Registrar nuevo usuario en el sistema</span>
        </button>
        
        <button class="btn-print tooltip" onclick="printList('usuarios-table', 'Lista de Usuarios')">
            <i class="fas fa-print"></i> Imprimir Lista
            <span class="tooltiptext">Imprimir lista completa de usuarios</span>
        </button>
        
        <button class="btn-export tooltip" onclick="exportToExcel('usuarios')">
            <i class="fas fa-file-excel"></i> Exportar Excel
            <span class="tooltiptext">Exportar datos a Excel</span>
        </button>
    </div>
    
    <div class="view-options">
        <span class="view-option active" onclick="changeView('table')"><i class="fas fa-table"></i></span>
        <span class="view-option" onclick="changeView('cards')"><i class="fas fa-th-large"></i></span>
        <span class="view-option" onclick="changeView('grid')"><i class="fas fa-th"></i></span>
    </div>
</div>

<!-- Tabla de usuarios -->
<div class="table-container" id="table-view">
    <table id="usuarios-table" class="data-table">
        <thead>
            <tr>
                <th><i class="fas fa-id-card"></i> DNI</th>
                <th><i class="fas fa-user"></i> Nombre</th>
                <th><i class="fas fa-user-tag"></i> Usuario</th>
                <th><i class="fas fa-shield-alt"></i> Rol</th>
                <th><i class="fas fa-calendar-alt"></i> F. Registro</th>
                <th><i class="fas fa-circle"></i> Estado</th>
                <th><i class="fas fa-cogs"></i> Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($usuarios)): ?>
                <tr class="no-results">
                    <td colspan="7">
                        <div class="empty-state">
                            <i class="fas fa-search"></i>
                            <h3>No se encontraron usuarios</h3>
                            <p><?php echo !empty($busqueda) ? 
                                "No hay usuarios que coincidan con \"$busqueda\"" : 
                                "No hay usuarios registrados"; ?></p>
                            <?php if (!empty($busqueda)): ?>
                            <button onclick="clearUserSearch()" class="btn-clear">
                                <i class="fas fa-times"></i> Limpiar búsqueda
                            </button>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach($usuarios as $usuario): 
                    $estado_texto = ($usuario['estado'] == 1) ? 'activo' : 'inactivo';
                    $estado_clase = ($usuario['estado'] == 1) ? 'success' : 'danger';
                ?>
                <tr data-id="<?php echo $usuario['id']; ?>" data-estado="<?php echo $usuario['estado']; ?>">
                    <td><?php echo htmlspecialchars($usuario['dni']); ?></td>
                    <td>
                        <div class="user-info">
                            <div class="user-name"><?php echo htmlspecialchars($usuario['nombre']); ?></div>
                            <div class="user-id">ID: <?php echo $usuario['id']; ?></div>
                        </div>
                    </td>
                    <td><?php echo htmlspecialchars($usuario['usuario']); ?></td>
                    <td>
                        <span class="role-badge <?php echo $usuario['rol']; ?>">
                            <i class="fas fa-<?php echo $usuario['rol'] === 'admin' ? 'crown' : 'user'; ?>"></i>
                            <?php echo ucfirst($usuario['rol']); ?>
                        </span>
                    </td>
                    <td><?php echo date('d/m/Y', strtotime($usuario['fecha_registro'])); ?></td>
                    <td>
                        <span class="status-badge <?php echo $estado_clase; ?>">
                            <i class="fas fa-circle"></i>
                            <?php echo ucfirst($estado_texto); ?>
                        </span>
                    </td>
                    <td>
                        <div class="btn-action-group">
                            <button class="btn-action btn-view tooltip" 
                                    onclick="ModalSystem.open('usuarios', 'ver', <?php echo $usuario['id']; ?>)">
                                <i class="fas fa-eye"></i>
                                <span class="tooltiptext">Ver detalles del usuario</span>
                            </button>
                            <button class="btn-action btn-edit tooltip" 
                                    onclick="ModalSystem.open('usuarios', 'editar', <?php echo $usuario['id']; ?>)">
                                <i class="fas fa-edit"></i>
                                <span class="tooltiptext">Editar usuario</span>
                            </button>
                            <button class="btn-action btn-delete tooltip" 
                                    onclick="ModalSystem.open('usuarios', 'eliminar', <?php echo $usuario['id']; ?>)">
                                <i class="fas fa-trash"></i>
                                <span class="tooltiptext">Eliminar usuario</span>
                            </button>
                            <button class="btn-action btn-print tooltip" 
                                    onclick="printCertificate('usuario', <?php echo $usuario['id']; ?>)">
                                <i class="fas fa-print"></i>
                                <span class="tooltiptext">Imprimir credencial</span>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Vista en tarjetas (opcional) -->
<div class="cards-container" id="cards-view" style="display: none;">
    <div class="cards-grid">
        <?php foreach($usuarios as $usuario): ?>
        <div class="user-card">
            <div class="card-header">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($usuario['nombre'], 0, 1)); ?>
                </div>
                <div class="user-status <?php echo $usuario['estado'] == 1 ? 'online' : 'offline'; ?>"></div>
            </div>
            <div class="card-body">
                <h4><?php echo htmlspecialchars($usuario['nombre']); ?></h4>
                <p class="user-role"><?php echo ucfirst($usuario['rol']); ?></p>
                <p class="user-info"><i class="fas fa-id-card"></i> <?php echo $usuario['dni']; ?></p>
                <p class="user-info"><i class="fas fa-user"></i> <?php echo $usuario['usuario']; ?></p>
            </div>
            <div class="card-actions">
                <button onclick="ModalSystem.open('usuarios', 'ver', <?php echo $usuario['id']; ?>)">
                    <i class="fas fa-eye"></i>
                </button>
                <button onclick="ModalSystem.open('usuarios', 'editar', <?php echo $usuario['id']; ?>)">
                    <i class="fas fa-edit"></i>
                </button>
                <button onclick="ModalSystem.open('usuarios', 'eliminar', <?php echo $usuario['id']; ?>)">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Scripts específicos del módulo -->
<script>
// Cambiar vista entre tabla y tarjetas
function changeView(viewType) {
    const tableView = document.getElementById('table-view');
    const cardsView = document.getElementById('cards-view');
    const options = document.querySelectorAll('.view-option');
    
    options.forEach(opt => opt.classList.remove('active'));
    event.target.classList.add('active');
    
    if (viewType === 'table') {
        tableView.style.display = 'block';
        cardsView.style.display = 'none';
    } else if (viewType === 'cards') {
        tableView.style.display = 'none';
        cardsView.style.display = 'block';
    }
}

// Exportar a Excel
function exportToExcel(module) {
    const table = document.getElementById(`${module}-table`);
    const html = table.outerHTML;
    
    // Crear archivo Excel
    const blob = new Blob([html], {type: 'application/vnd.ms-excel'});
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `${module}_${new Date().toISOString().split('T')[0]}.xls`;
    a.click();
    
    showAlert('Exportando datos a Excel...', 'success');
}

// Filtrar por estado desde la tabla
document.addEventListener('DOMContentLoaded', function() {
    // Agregar filtro rápido por estado
    document.querySelectorAll('.status-badge').forEach(badge => {
        badge.style.cursor = 'pointer';
        badge.onclick = function() {
            const estado = this.classList.contains('success') ? '1' : '0';
            window.location.href = `?section=usuarios&estado=${estado}`;
        };
    });
});
</script>

<style>
/* Estilos específicos para el módulo de usuarios */
.module-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #e9ecef;
}

.module-stats {
    display: flex;
    gap: 20px;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 14px;
    color: #6c757d;
}

.stat-item i {
    color: #3498db;
}

.search-section {
    margin-bottom: 25px;
}

.active-filters {
    margin-top: 15px;
    padding: 10px 15px;
    background: #e8f4fd;
    border-radius: 5px;
    border-left: 4px solid #3498db;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.filter-count {
    margin-left: auto;
    color: #7f8c8d;
}

.action-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding: 15px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.action-group {
    display: flex;
    gap: 10px;
}

.btn-create {
    background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 5px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    transition: all 0.3s;
}

.btn-create:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(39, 174, 96, 0.3);
}

.btn-export {
    background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 5px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    transition: all 0.3s;
}

.view-options {
    display: flex;
    gap: 5px;
    background: #f8f9fa;
    padding: 5px;
    border-radius: 5px;
}

.view-option {
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 4px;
    cursor: pointer;
    color: #6c757d;
    transition: all 0.2s;
}

.view-option:hover {
    background: #e9ecef;
    color: #495057;
}

.view-option.active {
    background: #3498db;
    color: white;
}

.user-info {
    display: flex;
    flex-direction: column;
}

.user-name {
    font-weight: 600;
}

.user-id {
    font-size: 11px;
    color: #95a5a6;
}

.role-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 10px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
}

.role-badge.admin {
    background: #e74c3c;
    color: white;
}

.role-badge.secretaria {
    background: #3498db;
    color: white;
}

.role-badge.archivista {
    background: #27ae60;
    color: white;
}

.role-badge.parroco {
    background: #f39c12;
    color: white;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 10px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: opacity 0.2s;
}

.status-badge:hover {
    opacity: 0.8;
}

.status-badge.success {
    background: #d4edda;
    color: #155724;
}

.status-badge.danger {
    background: #f8d7da;
    color: #721c24;
}

.status-badge i {
    font-size: 8px;
}

.empty-state {
    text-align: center;
    padding: 40px;
}

.empty-state i {
    font-size: 48px;
    color: #bdc3c7;
    margin-bottom: 20px;
}

.empty-state h3 {
    color: #7f8c8d;
    margin-bottom: 10px;
}

.empty-state p {
    color: #95a5a6;
    margin-bottom: 20px;
}

/* Tarjetas de usuario */
.cards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 20px;
}

.user-card {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 3px 15px rgba(0,0,0,0.08);
    transition: transform 0.3s;
}

.user-card:hover {
    transform: translateY(-5px);
}

.card-header {
    background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
    padding: 20px;
    position: relative;
}

.user-avatar {
    width: 60px;
    height: 60px;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    font-weight: bold;
    color: #2c3e50;
}

.user-status {
    position: absolute;
    bottom: 15px;
    right: 20px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid white;
}

.user-status.online {
    background: #2ecc71;
}

.user-status.offline {
    background: #e74c3c;
}

.card-body {
    padding: 20px;
}

.card-body h4 {
    margin: 0 0 5px 0;
    color: #2c3e50;
}

.user-role {
    color: #3498db;
    font-weight: 600;
    margin: 0 0 15px 0;
}

.user-info {
    color: #7f8c8d;
    font-size: 14px;
    margin: 5px 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.card-actions {
    display: flex;
    border-top: 1px solid #ecf0f1;
}

.card-actions button {
    flex: 1;
    padding: 12px;
    border: none;
    background: none;
    cursor: pointer;
    color: #7f8c8d;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
}

.card-actions button:hover {
    background: #f8f9fa;
    color: #3498db;
}
</style>