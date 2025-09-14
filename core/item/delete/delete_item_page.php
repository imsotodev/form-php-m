<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar Activo - Proyecto SENATIC</title>
    <link rel="stylesheet" href="delete_item_style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 class="title">Eliminar Activo</h1>
            <p class="subtitle">Proyecto SENATIC</p>
        </div>
        
        <!-- * Navegación -->
        <div class="navigation">
            <a href="../../../index.php" class="home-link">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3 9L12 2L21 9V20C21 20.5304 20.7893 21.0391 20.4142 21.4142C20.0391 21.7893 19.5304 22 19 22H5C4.46957 22 3.96086 21.7893 3.58579 21.4142C3.21071 21.0391 3 20.5304 3 20V9Z" 
                          stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M9 22V12H15V22" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Volver al Inicio
            </a>
        </div>

        <form action="delete_item_func.php" method="POST" class="delete-form">
            <div class="warning-section">
                <div class="warning-icon">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 9V13M12 17H12.01M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z" 
                              stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                
                <div class="warning-message">
                    <h2>¡ADVERTENCIA!</h2>
                    <p>Esta acción eliminará permanentemente el registro del activo. Esta operación no se puede deshacer.</p>
                </div>
            </div>
            
            <div class="delete-section">
                <div class="form-group">
                    <label for="nombre_del_sistema">Nombre del Sistema a Eliminar</label>
                    <input type="text" id="nombre_del_sistema" name="nombre_del_sistema" 
                           placeholder="Ingrese el nombre exacto del sistema que desea eliminar" required>
                </div>
                
                <div class="confirmation-group">
                    <label class="checkbox-label">
                        <input type="checkbox" id="confirm_delete" name="confirm_delete" required>
                        <span class="checkmark"></span>
                        Confirmo que deseo eliminar este registro permanentemente
                    </label>
                </div>
                
                <div class="delete-actions">
                    <button type="submit" class="btn btn-danger">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M19 7L5 7M14 4V2C14 1.44772 13.5523 1 13 1H11C10.4477 1 10 1.44772 10 2V4M4 7V18C4 19.1046 4.89543 20 6 20H18C19.1046 20 20 19.1046 20 18V7M8 7V16M12 7V16M16 7V16" 
                                  stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Eliminar Permanentemente
                    </button>
                    <button type="button" class="btn btn-secondary" onclick="history.back()">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M19 12H5M12 19L5 12L12 5" 
                                  stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Cancelar
                    </button>
                </div>
            </div>
            
            <div class="info-box">
                <h4>Información importante antes de eliminar:</h4>
                <ul>
                    <li>Verifique que el nombre del sistema sea correcto</li>
                    <li>Esta acción eliminará todos los datos relacionados</li>
                    <li>No podrá recuperar la información eliminada</li>
                    <li>Se recomienda hacer una copia de seguridad antes de proceder</li>
                </ul>
            </div>
        </form>
        
        <div class="quick-actions">
            <a href="../view/view_item_page.php" class="action-link">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M21 21L16.514 16.506L21 21ZM19 10.5C19 15.194 15.194 19 10.5 19C5.806 19 2 15.194 2 10.5C2 5.806 5.806 2 10.5 2C15.194 2 19 5.806 19 10.5Z" 
                          stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Buscar Activo
            </a>
            <a href="../update/update_item_page.php" class="action-link">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M11 4H4C3.46957 4 2.96086 4.21071 2.58579 4.58579C2.21071 4.96086 2 5.46957 2 6V20C2 20.5304 2.21071 21.0391 2.58579 21.4142C2.96086 21.7893 3.46957 22 4 22H18C18.5304 22 19.0391 21.7893 19.4142 21.4142C19.7893 21.0391 20 20.5304 20 20V13M18.5 2.5C18.8978 2.10218 19.4374 1.87868 20 1.87868C20.5626 1.87868 21.1022 2.10218 21.5 2.5C21.8978 2.89782 22.1213 3.43739 22.1213 4C22.1213 4.56261 21.8978 5.10218 21.5 5.5L12 15L8 16L9 12L18.5 2.5Z" 
                          stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Actualizar Activo
            </a>
            <a href="../add/add_item_page.php" class="action-link">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                Agregar Nuevo Activo
            </a>
        </div>
    </div>
</body>
</html>
