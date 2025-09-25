<?php
// Incluir configuración de base de datos
include 'config.php';

// Procesar formularios
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Agregar jugador destacado
    if (isset($_POST['agregar_jugador_destacado'])) {
        $nombre = $_POST['nombre_destacado'];
        $posicion = $_POST['posicion_destacado'];
        $imagen_url = $_POST['imagen_url_destacado'];
        $estadisticas = $_POST['estadisticas_destacado'];
        
        $stmt = $conn->prepare("INSERT INTO jugadores_destacados (nombre, posicion, imagen_url, estadisticas) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nombre, $posicion, $imagen_url, $estadisticas);
        $stmt->execute();
    }
    
    // Editar jugador destacado
    if (isset($_POST['editar_jugador_destacado'])) {
        $id = $_POST['id_destacado'];
        $nombre = $_POST['nombre_destacado'];
        $posicion = $_POST['posicion_destacado'];
        $imagen_url = $_POST['imagen_url_destacado'];
        $estadisticas = $_POST['estadisticas_destacado'];
        
        $stmt = $conn->prepare("UPDATE jugadores_destacados SET nombre = ?, posicion = ?, imagen_url = ?, estadisticas = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $nombre, $posicion, $imagen_url, $estadisticas, $id);
        $stmt->execute();
    }
    
    // Agregar jugador histórico
    if (isset($_POST['agregar_jugador_historico'])) {
        $nombre = $_POST['nombre_historico'];
        $epoca = $_POST['epoca_historico'];
        $imagen_url = $_POST['imagen_url_historico'];
        $logros = $_POST['logros_historico'];
        
        $stmt = $conn->prepare("INSERT INTO jugadores_historicos (nombre, epoca, imagen_url, logros) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nombre, $epoca, $imagen_url, $logros);
        $stmt->execute();
    }
    
    // Editar jugador histórico
    if (isset($_POST['editar_jugador_historico'])) {
        $id = $_POST['id_historico'];
        $nombre = $_POST['nombre_historico'];
        $epoca = $_POST['epoca_historico'];
        $imagen_url = $_POST['imagen_url_historico'];
        $logros = $_POST['logros_historico'];
        
        $stmt = $conn->prepare("UPDATE jugadores_historicos SET nombre = ?, epoca = ?, imagen_url = ?, logros = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $nombre, $epoca, $imagen_url, $logros, $id);
        $stmt->execute();
    }
    
    // Agregar trofeo
    if (isset($_POST['agregar_trofeo'])) {
        $nombre = $_POST['nombre_trofeo'];
        $cantidad = $_POST['cantidad_trofeo'];
        $imagen_url = $_POST['imagen_url_trofeo'];
        
        $stmt = $conn->prepare("INSERT INTO trofeos (nombre, cantidad, imagen_url) VALUES (?, ?, ?)");
        $stmt->bind_param("sis", $nombre, $cantidad, $imagen_url);
        $stmt->execute();
    }
    
    // Editar trofeo
    if (isset($_POST['editar_trofeo'])) {
        $id = $_POST['id_trofeo'];
        $nombre = $_POST['nombre_trofeo'];
        $cantidad = $_POST['cantidad_trofeo'];
        $imagen_url = $_POST['imagen_url_trofeo'];
        
        $stmt = $conn->prepare("UPDATE trofeos SET nombre = ?, cantidad = ?, imagen_url = ? WHERE id = ?");
        $stmt->bind_param("sisi", $nombre, $cantidad, $imagen_url, $id);
        $stmt->execute();
    }
    
    // Agregar hito histórico
    if (isset($_POST['agregar_hito'])) {
        $año = $_POST['año_hito'];
        $titulo = $_POST['titulo_hito'];
        $descripcion = $_POST['descripcion_hito'];
        
        $stmt = $conn->prepare("INSERT INTO hitos_historicos (año, titulo, descripcion) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $año, $titulo, $descripcion);
        $stmt->execute();
    }
    
    // Editar hito histórico
    if (isset($_POST['editar_hito'])) {
        $id = $_POST['id_hito'];
        $año = $_POST['año_hito'];
        $titulo = $_POST['titulo_hito'];
        $descripcion = $_POST['descripcion_hito'];
        
        $stmt = $conn->prepare("UPDATE hitos_historicos SET año = ?, titulo = ?, descripcion = ? WHERE id = ?");
        $stmt->bind_param("issi", $año, $titulo, $descripcion, $id);
        $stmt->execute();
    }
    
    // Eliminar elementos
    if (isset($_POST['eliminar_elemento'])) {
        $id = $_POST['id_elemento'];
        $tabla = $_POST['tabla_elemento'];
        
        $stmt = $conn->prepare("DELETE FROM $tabla WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}

// Obtener datos para mostrar
$jugadores_destacados = $conn->query("SELECT * FROM jugadores_destacados ORDER BY id");
$jugadores_historicos = $conn->query("SELECT * FROM jugadores_historicos ORDER BY id");
$trofeos = $conn->query("SELECT * FROM trofeos ORDER BY id");
$hitos_historicos = $conn->query("SELECT * FROM hitos_historicos ORDER BY año");

// Obtener datos para edición si se solicita
$editar_jugador_destacado = null;
if (isset($_GET['editar_jugador_destacado'])) {
    $id = $_GET['editar_jugador_destacado'];
    $result = $conn->query("SELECT * FROM jugadores_destacados WHERE id = $id");
    if ($result->num_rows > 0) {
        $editar_jugador_destacado = $result->fetch_assoc();
    }
}

$editar_jugador_historico = null;
if (isset($_GET['editar_jugador_historico'])) {
    $id = $_GET['editar_jugador_historico'];
    $result = $conn->query("SELECT * FROM jugadores_historicos WHERE id = $id");
    if ($result->num_rows > 0) {
        $editar_jugador_historico = $result->fetch_assoc();
    }
}

$editar_trofeo = null;
if (isset($_GET['editar_trofeo'])) {
    $id = $_GET['editar_trofeo'];
    $result = $conn->query("SELECT * FROM trofeos WHERE id = $id");
    if ($result->num_rows > 0) {
        $editar_trofeo = $result->fetch_assoc();
    }
}

$editar_hito = null;
if (isset($_GET['editar_hito'])) {
    $id = $_GET['editar_hito'];
    $result = $conn->query("SELECT * FROM hitos_historicos WHERE id = $id");
    if ($result->num_rows > 0) {
        $editar_hito = $result->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Real Madrid</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        
        .admin-container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        
        h1, h2, h3 {
            color: #0f3460;
        }
        
        .form-section {
            margin-bottom: 30px;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background: #f9f9f9;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        input[type="text"], input[type="number"], textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        
        button {
            background: #0f3460;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-right: 10px;
        }
        
        button:hover {
            background: #16213e;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        table, th, td {
            border: 1px solid #ddd;
        }
        
        th, td {
            padding: 10px;
            text-align: left;
        }
        
        th {
            background-color: #f2f2f2;
        }
        
        .nav-tabs {
            display: flex;
            margin-bottom: 20px;
            border-bottom: 1px solid #ddd;
        }
        
        .nav-tabs a {
            padding: 10px 15px;
            text-decoration: none;
            color: #0f3460;
            border: 1px solid transparent;
            border-bottom: none;
            margin-right: 5px;
            border-radius: 5px 5px 0 0;
        }
        
        .nav-tabs a.active {
            background: white;
            border-color: #ddd;
            border-bottom-color: white;
        }
        
        .back-button {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 15px;
            background: #0f3460;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        
        .back-button:hover {
            background: #16213e;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .btn-eliminar {
            background: #e74c3c;
        }
        
        .btn-eliminar:hover {
            background: #c0392b;
        }
        
        .btn-editar {
            background: #f39c12;
        }
        
        .btn-editar:hover {
            background: #e67e22;
        }
        
        .btn-cancelar {
            background: #7f8c8d;
        }
        
        .btn-cancelar:hover {
            background: #95a5a6;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <a href="index.php" class="back-button">← Volver al Sitio</a>
        <h1>Panel de Administración - Real Madrid</h1>
        
        <div class="nav-tabs">
            <a href="#" class="tab-link active" data-tab="jugadores">Jugadores Destacados</a>
            <a href="#" class="tab-link" data-tab="historicos">Jugadores Históricos</a>
            <a href="#" class="tab-link" data-tab="trofeos">Trofeos</a>
            <a href="#" class="tab-link" data-tab="historia">Historia</a>
        </div>
        
        <!-- Pestaña de Jugadores Destacados -->
        <div id="jugadores" class="tab-content active">
            <h2>Gestionar Jugadores Destacados</h2>
            
            <div class="form-section">
                <h3><?php echo $editar_jugador_destacado ? 'Editar' : 'Agregar Nuevo'; ?> Jugador Destacado</h3>
                <form method="POST">
                    <?php if ($editar_jugador_destacado): ?>
                        <input type="hidden" name="id_destacado" value="<?php echo $editar_jugador_destacado['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label>Nombre:</label>
                        <input type="text" name="nombre_destacado" required 
                               value="<?php echo $editar_jugador_destacado ? $editar_jugador_destacado['nombre'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Posición:</label>
                        <input type="text" name="posicion_destacado" required 
                               value="<?php echo $editar_jugador_destacado ? $editar_jugador_destacado['posicion'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>URL de Imagen:</label>
                        <input type="text" name="imagen_url_destacado" 
                               value="<?php echo $editar_jugador_destacado ? $editar_jugador_destacado['imagen_url'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Estadísticas (separadas por &lt;br&gt;):</label>
                        <textarea name="estadisticas_destacado" rows="4"><?php 
                            echo $editar_jugador_destacado ? $editar_jugador_destacado['estadisticas'] : ''; 
                        ?></textarea>
                    </div>
                    
                    <?php if ($editar_jugador_destacado): ?>
                        <button type="submit" name="editar_jugador_destacado">Actualizar Jugador</button>
                        <a href="admin.php" class="btn-cancelar" style="padding: 10px 15px; text-decoration: none;">Cancelar</a>
                    <?php else: ?>
                        <button type="submit" name="agregar_jugador_destacado">Agregar Jugador</button>
                    <?php endif; ?>
                </form>
            </div>
            
            <h3>Jugadores Destacados Existentes</h3>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Posición</th>
                    <th>Acciones</th>
                </tr>
                <?php
                if ($jugadores_destacados->num_rows > 0) {
                    while($jugador = $jugadores_destacados->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $jugador['id'] . "</td>";
                        echo "<td>" . $jugador['nombre'] . "</td>";
                        echo "<td>" . $jugador['posicion'] . "</td>";
                        echo "<td>
                                <a href='admin.php?editar_jugador_destacado=" . $jugador['id'] . "#jugadores' class='btn-editar' style='padding: 5px 10px; text-decoration: none;'>Editar</a>
                                <form method='POST' style='display:inline;'>
                                    <input type='hidden' name='id_elemento' value='".$jugador['id']."'>
                                    <input type='hidden' name='tabla_elemento' value='jugadores_destacados'>
                                    <button type='submit' name='eliminar_elemento' class='btn-eliminar'>Eliminar</button>
                                </form>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No hay jugadores destacados</td></tr>";
                }
                ?>
            </table>
        </div>
        
        <!-- Pestaña de Jugadores Históricos -->
        <div id="historicos" class="tab-content">
            <h2>Gestionar Jugadores Históricos</h2>
            
            <div class="form-section">
                <h3><?php echo $editar_jugador_historico ? 'Editar' : 'Agregar Nuevo'; ?> Jugador Histórico</h3>
                <form method="POST">
                    <?php if ($editar_jugador_historico): ?>
                        <input type="hidden" name="id_historico" value="<?php echo $editar_jugador_historico['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label>Nombre:</label>
                        <input type="text" name="nombre_historico" required 
                               value="<?php echo $editar_jugador_historico ? $editar_jugador_historico['nombre'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Época:</label>
                        <input type="text" name="epoca_historico" required 
                               value="<?php echo $editar_jugador_historico ? $editar_jugador_historico['epoca'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>URL de Imagen:</label>
                        <input type="text" name="imagen_url_historico" 
                               value="<?php echo $editar_jugador_historico ? $editar_jugador_historico['imagen_url'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Logros (separados por &lt;br&gt;):</label>
                        <textarea name="logros_historico" rows="4"><?php 
                            echo $editar_jugador_historico ? $editar_jugador_historico['logros'] : ''; 
                        ?></textarea>
                    </div>
                    
                    <?php if ($editar_jugador_historico): ?>
                        <button type="submit" name="editar_jugador_historico">Actualizar Jugador</button>
                        <a href="admin.php" class="btn-cancelar" style="padding: 10px 15px; text-decoration: none;">Cancelar</a>
                    <?php else: ?>
                        <button type="submit" name="agregar_jugador_historico">Agregar Jugador</button>
                    <?php endif; ?>
                </form>
            </div>
            
            <h3>Jugadores Históricos Existentes</h3>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Época</th>
                    <th>Acciones</th>
                </tr>
                <?php
                if ($jugadores_historicos->num_rows > 0) {
                    while($jugador = $jugadores_historicos->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $jugador['id'] . "</td>";
                        echo "<td>" . $jugador['nombre'] . "</td>";
                        echo "<td>" . $jugador['epoca'] . "</td>";
                        echo "<td>
                                <a href='admin.php?editar_jugador_historico=" . $jugador['id'] . "#historicos' class='btn-editar' style='padding: 5px 10px; text-decoration: none;'>Editar</a>
                                <form method='POST' style='display:inline;'>
                                    <input type='hidden' name='id_elemento' value='".$jugador['id']."'>
                                    <input type='hidden' name='tabla_elemento' value='jugadores_historicos'>
                                    <button type='submit' name='eliminar_elemento' class='btn-eliminar'>Eliminar</button>
                                </form>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No hay jugadores históricos</td></tr>";
                }
                ?>
            </table>
        </div>
        
        <!-- Pestaña de Trofeos -->
        <div id="trofeos" class="tab-content">
            <h2>Gestionar Trofeos</h2>
            
            <div class="form-section">
                <h3><?php echo $editar_trofeo ? 'Editar' : 'Agregar Nuevo'; ?> Trofeo</h3>
                <form method="POST">
                    <?php if ($editar_trofeo): ?>
                        <input type="hidden" name="id_trofeo" value="<?php echo $editar_trofeo['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label>Nombre del Trofeo:</label>
                        <input type="text" name="nombre_trofeo" required 
                               value="<?php echo $editar_trofeo ? $editar_trofeo['nombre'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Cantidad:</label>
                        <input type="number" name="cantidad_trofeo" required min="0" 
                               value="<?php echo $editar_trofeo ? $editar_trofeo['cantidad'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>URL de Imagen:</label>
                        <input type="text" name="imagen_url_trofeo" 
                               value="<?php echo $editar_trofeo ? $editar_trofeo['imagen_url'] : ''; ?>">
                    </div>
                    
                    <?php if ($editar_trofeo): ?>
                        <button type="submit" name="editar_trofeo">Actualizar Trofeo</button>
                        <a href="admin.php" class="btn-cancelar" style="padding: 10px 15px; text-decoration: none;">Cancelar</a>
                    <?php else: ?>
                        <button type="submit" name="agregar_trofeo">Agregar Trofeo</button>
                    <?php endif; ?>
                </form>
            </div>
            
            <h3>Trofeos Existentes</h3>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Cantidad</th>
                    <th>Acciones</th>
                </tr>
                <?php
                if ($trofeos->num_rows > 0) {
                    while($trofeo = $trofeos->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $trofeo['id'] . "</td>";
                        echo "<td>" . $trofeo['nombre'] . "</td>";
                        echo "<td>" . $trofeo['cantidad'] . "</td>";
                        echo "<td>
                                <a href='admin.php?editar_trofeo=" . $trofeo['id'] . "#trofeos' class='btn-editar' style='padding: 5px 10px; text-decoration: none;'>Editar</a>
                                <form method='POST' style='display:inline;'>
                                    <input type='hidden' name='id_elemento' value='".$trofeo['id']."'>
                                    <input type='hidden' name='tabla_elemento' value='trofeos'>
                                    <button type='submit' name='eliminar_elemento' class='btn-eliminar'>Eliminar</button>
                                </form>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No hay trofeos</td></tr>";
                }
                ?>
            </table>
        </div>
        
        <!-- Pestaña de Historia -->
        <div id="historia" class="tab-content">
            <h2>Gestionar Hitos Históricos</h2>
            
            <div class="form-section">
                <h3><?php echo $editar_hito ? 'Editar' : 'Agregar Nuevo'; ?> Hito Histórico</h3>
                <form method="POST">
                    <?php if ($editar_hito): ?>
                        <input type="hidden" name="id_hito" value="<?php echo $editar_hito['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label>Año:</label>
                        <input type="number" name="año_hito" required min="1900" max="2030" 
                               value="<?php echo $editar_hito ? $editar_hito['año'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Título:</label>
                        <input type="text" name="titulo_hito" required 
                               value="<?php echo $editar_hito ? $editar_hito['titulo'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Descripción:</label>
                        <textarea name="descripcion_hito" rows="4" required><?php 
                            echo $editar_hito ? $editar_hito['descripcion'] : ''; 
                        ?></textarea>
                    </div>
                    
                    <?php if ($editar_hito): ?>
                        <button type="submit" name="editar_hito">Actualizar Hito</button>
                        <a href="admin.php" class="btn-cancelar" style="padding: 10px 15px; text-decoration: none;">Cancelar</a>
                    <?php else: ?>
                        <button type="submit" name="agregar_hito">Agregar Hito</button>
                    <?php endif; ?>
                </form>
            </div>
            
            <h3>Hitos Históricos Existentes</h3>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Año</th>
                    <th>Título</th>
                    <th>Acciones</th>
                </tr>
                <?php
                if ($hitos_historicos->num_rows > 0) {
                    while($hito = $hitos_historicos->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $hito['id'] . "</td>";
                        echo "<td>" . $hito['año'] . "</td>";
                        echo "<td>" . $hito['titulo'] . "</td>";
                        echo "<td>
                                <a href='admin.php?editar_hito=" . $hito['id'] . "#historia' class='btn-editar' style='padding: 5px 10px; text-decoration: none;'>Editar</a>
                                <form method='POST' style='display:inline;'>
                                    <input type='hidden' name='id_elemento' value='".$hito['id']."'>
                                    <input type='hidden' name='tabla_elemento' value='hitos_historicos'>
                                    <button type='submit' name='eliminar_elemento' class='btn-eliminar'>Eliminar</button>
                                </form>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No hay hitos históricos</td></tr>";
                }
                ?>
            </table>
        </div>
        
    </div>

    <script>
        // Funcionalidad para las pestañas
        document.querySelectorAll('.tab-link').forEach(tab => {
            tab.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Remover clase active de todas las pestañas
                document.querySelectorAll('.tab-link').forEach(t => {
                    t.classList.remove('active');
                });
                
                // Agregar clase active a la pestaña clickeada
                this.classList.add('active');
                
                // Ocultar todos los contenidos
                document.querySelectorAll('.tab-content').forEach(content => {
                    content.classList.remove('active');
                });
                
                // Mostrar el contenido correspondiente
                const tabId = this.getAttribute('data-tab');
                document.getElementById(tabId).classList.add('active');
            });
        });
        
        // Confirmación para eliminar elementos
        document.querySelectorAll('form').forEach(form => {
            if (form.querySelector('button.btn-eliminar')) {
                form.addEventListener('submit', function(e) {
                    if (!confirm('¿Estás seguro de que quieres eliminar este elemento? Esta acción no se puede deshacer.')) {
                        e.preventDefault();
                    }
                });
            }
        });
        
        // Activar pestaña desde hash de URL
        window.addEventListener('load', function() {
            if (window.location.hash) {
                const tabId = window.location.hash.substring(1);
                const tabLink = document.querySelector(`.tab-link[data-tab="${tabId}"]`);
                if (tabLink) {
                    tabLink.click();
                }
            }
        });
    </script>
</body>
</html>

<?php
// Cerrar conexión
$conn->close();
?>