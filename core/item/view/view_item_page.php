<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscar Activo - Proyecto SENATIC</title>
    <link rel="stylesheet" href="view_item_style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 class="title">Buscar Activo</h1>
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

        <form action="view_item_func.php" method="POST" class="search-form">
            <div class="search-section">
                <div class="search-icon">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M21 21L16.514 16.506L21 21ZM19 10.5C19 15.194 15.194 19 10.5 19C5.806 19 2 15.194 2 10.5C2 5.806 5.806 2 10.5 2C15.194 2 19 5.806 19 10.5Z" 
                              stroke="#4f46e5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                
                <div class="form-group">
                    <label for="nombre_del_sistema">Nombre del Sistema a Buscar</label>
                    <input type="text" id="nombre_del_sistema" name="nombre_del_sistema" 
                           placeholder="Ingrese el nombre del sistema que desea buscar" required>
                </div>
                
                <div class="search-actions">
                    <button type="submit" class="btn btn-primary">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M21 21L16.514 16.506L21 21ZM19 10.5C19 15.194 15.194 19 10.5 19C5.806 19 2 15.194 2 10.5C2 5.806 5.806 2 10.5 2C15.194 2 19 5.806 19 10.5Z" 
                                  stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Buscar Registro
                    </button>
                </div>
            </div>
            
            <div class="search-info">
                <h4>¿Cómo buscar un activo?</h4>
                <ul>
                    <li>Ingrese el nombre exacto del sistema</li>
                    <li>El sistema realizará una búsqueda en la base de datos</li>
                    <li>Se mostrarán todos los datos relacionados al activo</li>
                    <li>Puede ver, editar o eliminar el registro encontrado</li>
                </ul>
            </div>
        </form>
        
        <div class="quick-actions">
            <a href="../add/add_item_page.php" class="action-link">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                Agregar Nuevo Activo
            </a>
            <a href="../update/update_item_page.php" class="action-link">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M11 4H4C3.46957 4 2.96086 4.21071 2.58579 4.58579C2.21071 4.96086 2 5.46957 2 6V20C2 20.5304 2.21071 21.0391 2.58579 21.4142C2.96086 21.7893 3.46957 22 4 22H18C18.5304 22 19.0391 21.7893 19.4142 21.4142C19.7893 21.0391 20 20.5304 20 20V13M18.5 2.5C18.8978 2.10218 19.4374 1.87868 20 1.87868C20.5626 1.87868 21.1022 2.10218 21.5 2.5C21.8978 2.89782 22.1213 3.43739 22.1213 4C22.1213 4.56261 21.8978 5.10218 21.5 5.5L12 15L8 16L9 12L18.5 2.5Z" 
                          stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Actualizar Activo
            </a>
        </div>
    </div>
</body>
</html>
