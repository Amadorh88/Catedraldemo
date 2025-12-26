<!-- Modal de Perfil de Usuario -->
<div id="profileModal" class="modal profile-modal" style="display: none;">
    <div class="modal-content profile-modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-user-edit"></i> Mi Perfil</h3>
            <button onclick="cerrarModalPerfil()" class="modal-close-btn">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <form id="formPerfil" onsubmit="actualizarPerfil(event)">
            <input type="hidden" id="usuarioIdPerfil" name="id" value="<?php echo $_SESSION['usuario_id']; ?>">
            
            <div class="profile-header">
                <div class="profile-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <h4><?php echo htmlspecialchars($_SESSION['nombre_completo']); ?></h4>
                <p>
                    <i class="fas fa-shield-alt"></i> <?php echo getRoleDisplayName($_SESSION['rol']); ?>
                </p>
            </div>
            
            <div class="form-group">
                <label>
                    <i class="fas fa-user"></i> Nombre de Usuario *
                </label>
                <input type="text" id="usernamePerfil" name="username" required 
                       value="<?php echo htmlspecialchars($_SESSION['username']); ?>"
                       placeholder="Nombre de usuario">
            </div>
            
            <div class="form-group">
                <label>
                    <i class="fas fa-id-card"></i> Nombre Completo *
                </label>
                <input type="text" id="nombreCompletoPerfil" name="nombre_completo" required 
                       value="<?php echo htmlspecialchars($_SESSION['nombre_completo']); ?>"
                       placeholder="Nombre completo">
            </div>
            
            <div class="password-section">
                <h4><i class="fas fa-key"></i> Cambiar Contraseña</h4>
                <p class="password-info">
                    Deje estos campos en blanco si no desea cambiar la contraseña.
                </p>
                
                <div class="form-group">
                    <label>Contraseña Actual</label>
                    <div class="password-input-container">
                        <input type="password" id="passwordActual" name="password_actual" 
                               placeholder="Ingrese su contraseña actual">
                        <button type="button" class="password-toggle" onclick="togglePassword('passwordActual')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Nueva Contraseña</label>
                    <div class="password-input-container">
                        <input type="password" id="nuevaPassword" name="nueva_password" 
                               placeholder="Nueva contraseña"
                               onkeyup="verificarFortalezaPassword(this.value)">
                        <button type="button" class="password-toggle" onclick="togglePassword('nuevaPassword')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div id="passwordStrength" class="password-strength"></div>
                </div>
                
                <div class="form-group">
                    <label>Confirmar Nueva Contraseña</label>
                    <div class="password-input-container">
                        <input type="password" id="confirmarPassword" name="confirmar_password" 
                               placeholder="Confirmar nueva contraseña">
                        <button type="button" class="password-toggle" onclick="togglePassword('confirmarPassword')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div id="passwordMatch" class="password-match"></div>
                </div>
            </div>
            
            <div class="modal-actions">
                <button type="button" onclick="cerrarModalPerfil()" class="btn-cancel">
                    Cancelar
                </button>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i> Guardar Cambios
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal de confirmación de cierre -->
<div id="logoutModal" class="modal logout-modal" style="display: none;">
    <div class="modal-content logout-modal-content">
        <div class="modal-header">
            <h3>
                <span class="tooltip">
                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                    <span class="tooltiptext">Cerrar Sesión</span>
                </span>
            </h3>
        </div>
        <p>¿Está seguro de que desea cerrar sesión?</p>
        <p class="logout-warning">Será redirigido a la página de inicio de sesión.</p>
        <div class="modal-actions">
            <button class="btn-cancel" onclick="closeLogoutModal()">
                <span class="tooltip">
                    <i class="fas fa-times"></i> Cancelar
                    <span class="tooltiptext">Cancelar cierre de sesión</span>
                </span>
            </button>
            <a href="logout.php" class="btn-confirm">
                <span class="tooltip">
                    <i class="fas fa-sign-out-alt"></i> Sí, Cerrar Sesión
                    <span class="tooltiptext">Confirmar cierre de sesión</span>
                </span>
            </a>
        </div>
    </div>
</div>
<!-- Modal para Feligreses -->
        <div id="modalFeligres" class="modal" style="display: none;">
            <div class="modal-content" style="max-width: 600px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <h3 id="modalFeligresTitulo">Nuevo Feligrés</h3>
                    <button onclick="cerrarModalFeligres()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: #7f8c8d;">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <form id="formFeligres" onsubmit="guardarFeligres(event)">
                    <input type="hidden" id="feligresId" name="id">
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Cédula *</label>
                            <input type="text" id="cedula" name="cedula" required 
                                   style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;"
                                   placeholder="Ej: 001-1234567-8">
                        </div>
                        
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Estado</label>
                            <select id="estado" name="estado" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                                <option value="activo">Activo</option>
                                <option value="inactivo">Inactivo</option>
                            </select>
                        </div>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Nombres *</label>
                            <input type="text" id="nombres" name="nombres" required 
                                   style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;"
                                   placeholder="Nombres del feligrés">
                        </div>
                        
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Apellidos *</label>
                            <input type="text" id="apellidos" name="apellidos" required 
                                   style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;"
                                   placeholder="Apellidos del feligrés">
                        </div>
                    </div>
                    
                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Fecha de Nacimiento</label>
                        <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" 
                               style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Teléfono</label>
                            <input type="tel" id="telefono" name="telefono" 
                                   style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;"
                                   placeholder="Ej: 809-123-4567">
                        </div>
                        
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Email</label>
                            <input type="email" id="email" name="email" 
                                   style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;"
                                   placeholder="correo@ejemplo.com">
                        </div>
                    </div>
                    
                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Dirección</label>
                        <textarea id="direccion" name="direccion" rows="3"
                                  style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;"
                                  placeholder="Dirección completa"></textarea>
                    </div>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Estado Civil</label>
                        <select id="estado_civil" name="estado_civil" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                            <option value="">Seleccionar</option>
                            <option value="soltero">Soltero</option>
                            <option value="casado">Casado</option>
                            <option value="divorciado">Divorciado</option>
                            <option value="viudo">Viudo</option>
                        </select>
                    </div>
                    
                    <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                        <button type="button" onclick="cerrarModalFeligres()" 
                                style="padding: 0.75rem 1.5rem; border: 1px solid #ddd; background: white; border-radius: 5px; cursor: pointer;">
                            Cancelar
                        </button>
                        <button type="submit" 
                                style="padding: 0.75rem 1.5rem; background: #3498db; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: 600;">
                            <i class="fas fa-save"></i> Guardar Feligrés
                        </button>
                    </div>
                      </form>
            </div>
        </div>