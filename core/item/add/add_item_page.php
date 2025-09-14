<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario Tecnológico - Proyecto SENATIC</title>
    <link rel="stylesheet" href="add_item_style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 class="title">Inventario Tecnológico</h1>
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

        <form action="add_item_func.php" method="POST" class="inventory-form">
            <!-- * Información básica del equipo -->
            <fieldset class="form-section">
                <legend>Información del Equipo</legend>
                <div class="form-group">
                    <label for="marca">Marca</label>
                    <input type="text" id="marca" name="marca" placeholder="Ingrese la marca del equipo" required>
                </div>
                <div class="form-group">
                    <label for="modelo">Modelo</label>
                    <input type="text" id="modelo" name="modelo" placeholder="Ingrese el modelo del equipo" required>
                </div>
                <div class="form-group">
                    <label for="tipo">Tipo de Objeto Tecnológico</label>
                    <input type="text" id="tipo" name="tipo_de_objeto_tecnologico" placeholder="Ej: Computadora, Impresora, Router" required>
                </div>
                <div class="form-group">
                    <label for="sistema">Nombre del Sistema</label>
                    <input type="text" id="sistema" name="nombre_del_sistema" placeholder="Nombre del sistema operativo o software">
                </div>
                <div class="form-group">
                    <label for="id">ID del Equipo</label>
                    <input type="text" id="id" name="id" placeholder="Identificador único del equipo" required>
                </div>
                <div class="form-group">
                    <label for="fecha">Fecha de Adquisición</label>
                    <input type="date" id="fecha" name="fecha_de_adquisicion" required>
                </div>
            </fieldset>

            <!-- * Mantenimiento -->
            <fieldset class="form-section">
                <legend>Mantenimiento</legend>
                <div class="form-group">
                    <label for="mantenimiento">Frecuencia de Mantenimiento</label>
                    <select id="mantenimiento" name="mantenimiento" required>
                        <option value="">Seleccione una opción</option>
                        <option value="diario">Diario</option>
                        <option value="semanal">Semanal</option>
                        <option value="mensual">Mensual</option>
                        <option value="anual">Anual</option>
                        <option value="ocasional">De vez en cuando</option>
                        <option value="nunca">Nunca</option>
                    </select>
                </div>
            </fieldset>

            <!-- * Ubicación -->
            <fieldset class="form-section">
                <legend>Ubicación</legend>
                <div class="form-group">
                    <label for="ubicacion_fisica">Ubicación Física</label>
                    <select id="ubicacion_fisica" name="ubicacion_fisica" required>
                        <option value="">Seleccione una opción</option>
                        <option value="empresa">Empresa</option>
                        <option value="universidad">Universidad</option>
                        <option value="primaria">Institución Educativa Primaria</option>
                        <option value="secundaria">Institución Educativa Secundaria</option>
                        <option value="emprendimiento">Emprendimiento</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="ubicacion_sede">Ubicación dentro de la Sede</label>
                    <select id="ubicacion_sede" name="ubicacion_dentro_de_la_sede" required>
                        <option value="">Seleccione una opción</option>
                        <option value="sala_informatica">Sala de Informática</option>
                        <option value="sala_innovacion">Sala de Innovación</option>
                        <option value="sala_recreacion">Sala de Recreación</option>
                        <option value="auditorio">Auditorio</option>
                        <option value="sala_profesores">Sala de Profesores</option>
                        <option value="fotocopiadora">Fotocopiadora</option>
                        <option value="coordinacion_piso1">Coordinación del Primer Piso</option>
                        <option value="coordinacion_piso2">Coordinación del Segundo Piso</option>
                    </select>
                </div>
            </fieldset>

            <!-- * Estado -->
            <fieldset class="form-section">
                <legend>Estado del Equipo</legend>
                <div class="form-group">
                    <label for="estado">Estado Actual</label>
                    <select id="estado" name="estado" required>
                        <option value="">Seleccione una opción</option>
                        <option value="activo">Activo</option>
                        <option value="inactivo">Inactivo</option>
                        <option value="mantenimiento">En Mantenimiento</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="por_que">Motivo del Estado</label>
                    <input type="text" id="por_que" name="por_que" placeholder="Explique el motivo del estado actual">
                </div>
            </fieldset>

            <!-- * Datos de la Empresa de Mantenimiento -->
            <fieldset class="form-section">
                <legend>Datos de la Empresa de Mantenimiento</legend>
                <div class="form-row">
                    <div class="form-group">
                        <label for="nombre_tecnico">Nombre del Técnico</label>
                        <input type="text" id="nombre_tecnico" name="nombre_del_tecnico" placeholder="Nombre del técnico">
                    </div>
                    <div class="form-group">
                        <label for="apellido_tecnico">Apellido del Técnico</label>
                        <input type="text" id="apellido_tecnico" name="apellido_del_tecnico" placeholder="Apellido del técnico">
                    </div>
                </div>
                <div class="form-group">
                    <label for="nombre_empresa">Nombre de la Empresa</label>
                    <input type="text" id="nombre_empresa" name="nombre_de_la_empresa" placeholder="Nombre de la empresa de mantenimiento">
                </div>
                <div class="form-group">
                    <label for="direccion_empresa">Dirección de la Empresa</label>
                    <input type="text" id="direccion_empresa" name="direccion_de_la_empresa" placeholder="Dirección completa de la empresa">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="telefono_empresa">Teléfono</label>
                        <input type="tel" id="telefono_empresa" name="telefono_de_la_empresa" placeholder="Número de teléfono">
                    </div>
                    <div class="form-group">
                        <label for="correo_empresa">Correo Electrónico</label>
                        <input type="email" id="correo_empresa" name="correo_de_la_empresa" placeholder="correo@empresa.com">
                    </div>
                </div>
            </fieldset>

            <!-- * Acta de Mantenimiento -->
            <fieldset class="form-section">
                <legend>Acta de Mantenimiento</legend>
                <div class="form-group">
                    <label for="acta_mantenimiento">Número de Acta</label>
                    <input type="text" id="acta_mantenimiento" name="acta_de_mantenimiento" placeholder="Número de acta de mantenimiento">
                </div>
                <div class="info-box">
                    <h4>Información que debe incluir el acta:</h4>
                    <ul>
                        <li>Las causas del mantenimiento</li>
                        <li>Los daños corregidos correctamente</li>
                        <li>Duración de la garantía</li>
                        <li>Lugar, fecha y duración del proceso</li>
                    </ul>
                </div>
            </fieldset>

            <!-- * Botones -->
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Guardar Inventario</button>
                <button type="reset" class="btn btn-secondary">Limpiar Formulario</button>
            </div>
        </form>
    </div>
</body>
</html>