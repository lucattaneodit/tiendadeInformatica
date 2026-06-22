<?php
mysqli_report(MYSQLI_REPORT_OFF);

// Ruta: desde php/ subes a db/
include('../db/conexion.php');

$conexion=@mysqli_connect($servidor,$usuario,$contrasenha,$bd)or die("problemas en la connexión");
// Verificar que la conexión existe
if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Recoger datos del formulario
    $id_codi = $_POST['id_codi'];
    $nuevo_precio = $_POST['preu'];
    
    // Validar que no estén vacíos
    if (empty($id_codi) || empty($nuevo_precio)) {
        echo "<script>
                alert('⚠️ Por favor, complete todos los campos.');
                window.location.href = '../formularios/actualizar.html';
              </script>";
        exit;
    }
    
    // Convertir a números
    $id_codi = (int)$id_codi;
    $nuevo_precio = (float)$nuevo_precio;
    
    // Validar que sean mayores a 0
    if ($id_codi <= 0) {
        echo "<script>
                alert('⚠️ Ingrese un código de producto válido.');
                window.location.href = '../formularios/actualizar.html';
              </script>";
        exit;
    }
    
    if ($nuevo_precio <= 0) {
        echo "<script>
                alert('⚠️ El precio debe ser mayor a 0.');
                window.location.href = '../formularios/actualizar.html';
              </script>";
        exit;
    }
    
    // Verificar si el producto existe
    $sql_check = "SELECT nombre, descripcion, preu FROM productos WHERE id_codi = $id_codi";
    $resultado_check = mysqli_query($conexion, $sql_check);
    
    if (!$resultado_check) {
        die("Error en la consulta: " . mysqli_error($conexion));
    }
    
    if (mysqli_num_rows($resultado_check) > 0) {
        // El producto existe
        $fila = mysqli_fetch_assoc($resultado_check);
        $nombre = $fila['nombre'];
        $descripcion = $fila['descripcion'];
        $precio_anterior = $fila['preu'];
        
        // Actualizar el precio
        $sql_update = "UPDATE productos SET preu = $nuevo_precio WHERE id_codi = $id_codi";
        $resultado_update = mysqli_query($conexion, $sql_update);
        
        if ($resultado_update) {
            // Éxito - Mostrar mensaje
            echo "<!DOCTYPE html>
            <html lang='es'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>Precio Actualizado | TechStore</title>
                <style>
                    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
                    body { background-color: #f4f4f4; color: #333; }
                    
                    .navbar {
                        display: flex; justify-content: space-between; align-items: center;
                        background-color: #000; padding: 1rem 5%; border-bottom: 3px solid #ffcc00;
                    }
                    .logo { color: #ffcc00; font-weight: bold; font-size: 1.5rem; }
                    .nav-links { list-style: none; display: flex; gap: 25px; }
                    .nav-links a { color: #fff; text-decoration: none; transition: 0.3s; }
                    .nav-links a:hover { color: #ffcc00; }
                    
                    .slider { position: fixed; top: 0; left: 0; width: 100%; height: 100vh; z-index: -1; }
                    .slide { position: absolute; width: 100%; height: 100%; background-size: cover; background-position: center; opacity: 0; transition: opacity 1s ease-in-out; }
                    .slide:nth-child(1) { background-image: url('../img/1.jpg'); opacity: 1; }
                    .slide:nth-child(2) { background-image: url('../img/2.jpg'); }
                    .slide:nth-child(3) { background-image: url('../img/3.jpg'); }
                    
                    .container { 
                        max-width: 500px; margin: 80px auto; background: #fff; padding: 30px; 
                        border-radius: 8px; border-top: 5px solid #ffcc00; box-shadow: 0 4px 15px rgba(0,0,0,0.15);
                    }
                    h2 { text-align: center; color: #000; margin-bottom: 20px; }
                    
                    .mensaje-exito {
                        background: #d4edda; color: #155724; padding: 15px;
                        border-radius: 4px; border-left: 4px solid #28a745; margin: 15px 0; font-weight: 500;
                    }
                    
                    .btn-volver {
                        display: inline-block; width: 100%; padding: 12px;
                        background-color: #000; color: #ffcc00; text-align: center;
                        text-decoration: none; border-radius: 4px; font-weight: bold; margin-top: 15px;
                    }
                    .btn-volver:hover { background-color: #222; }
                </style>
            </head>
            <body>
                <header>
                    <nav class='navbar'>
                        <div class='logo'>TechStore</div>
                        <ul class='nav-links'>
                            <li><a href='../index.html'>Inicio</a></li>
                            <li><a href='../formularios/registro.html'>Registro de Productos</a></li>
                            <li><a href='../formularios/actualizar.html'>Actualizar Precios</a></li>
                            <li><a href='../formularios/consultar.html'>Consultar Productos</a></li>
                            <li><a href='../formularios/borrar.html'>Dar de Baja</a></li>
                        </ul>
                    </nav>
                </header>
                
                <div class='slider'>
                    <div class='slide active'></div>
                    <div class='slide'></div>
                    <div class='slide'></div>
                </div>
                
                <div class='container'>
                    <h2>Precio Actualizado</h2>
                    <div class='mensaje-exito'>
                        ✅ Precio actualizado correctamente<br><br>
                        <strong>Código:</strong> $id_codi<br>
                        <strong>Producto:</strong> $nombre ($descripcion)<br>
                        <strong>Precio anterior:</strong> $$precio_anterior<br>
                        <strong>Nuevo precio:</strong> $$nuevo_precio
                    </div>
                    <a href='../formularios/actualizar.html' class='btn-volver'>Actualizar otro precio</a>
                </div>
                
                <script>
                    let slides = document.querySelectorAll('.slide');
                    let current = 0;
                    slides[0].style.opacity = 1;
                    function nextSlide() {
                        slides[current].style.opacity = 0;
                        current = (current + 1) % slides.length;
                        slides[current].style.opacity = 1;
                    }
                    setInterval(nextSlide, 5000);
                </script>
            </body>
            </html>";
        } else {
            echo "Error al actualizar: " . mysqli_error($conexion);
        }
        
    } else {
        echo "<!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Producto no encontrado | TechStore</title>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
                body { background-color: #f4f4f4; color: #333; }
                
                .navbar {
                    display: flex; justify-content: space-between; align-items: center;
                    background-color: #000; padding: 1rem 5%; border-bottom: 3px solid #ffcc00;
                }
                .logo { color: #ffcc00; font-weight: bold; font-size: 1.5rem; }
                .nav-links { list-style: none; display: flex; gap: 25px; }
                .nav-links a { color: #fff; text-decoration: none; transition: 0.3s; }
                .nav-links a:hover { color: #ffcc00; }
                
                .slider { position: fixed; top: 0; left: 0; width: 100%; height: 100vh; z-index: -1; }
                .slide { position: absolute; width: 100%; height: 100%; background-size: cover; background-position: center; opacity: 0; transition: opacity 1s ease-in-out; }
                .slide:nth-child(1) { background-image: url('../img/1.jpg'); opacity: 1; }
                .slide:nth-child(2) { background-image: url('../img/2.jpg'); }
                .slide:nth-child(3) { background-image: url('../img/3.jpg'); }
                
                .container { 
                    max-width: 500px; margin: 80px auto; background: #fff; padding: 30px; 
                    border-radius: 8px; border-top: 5px solid #ffcc00; box-shadow: 0 4px 15px rgba(0,0,0,0.15);
                }
                h2 { text-align: center; color: #000; margin-bottom: 20px; }
                
                .mensaje-error {
                    background: #f8d7da; color: #721c24; padding: 15px;
                    border-radius: 4px; border-left: 4px solid #dc3545; margin: 15px 0; font-weight: 500;
                }
                
                .btn-volver {
                    display: inline-block; width: 100%; padding: 12px;
                    background-color: #000; color: #ffcc00; text-align: center;
                    text-decoration: none; border-radius: 4px; font-weight: bold; margin-top: 15px;
                }
                .btn-volver:hover { background-color: #222; }
            </style>
        </head>
        <body>
            <header>
                <nav class='navbar'>
                    <div class='logo'>TechStore</div>
                    <ul class='nav-links'>
                        <li><a href='../index.html'>Inicio</a></li>
                        <li><a href='../formularios/registro.html'>Registro de Productos</a></li>
                        <li><a href='../formularios/actualizar.html'>Actualizar Precios</a></li>
                        <li><a href='../formularios/consultar.html'>Consultar Productos</a></li>
                        <li><a href='../formularios/borrar.html'>Dar de Baja</a></li>
                    </ul>
                </nav>
            </header>
            
            <div class='slider'>
                <div class='slide active'></div>
                <div class='slide'></div>
                <div class='slide'></div>
            </div>
            
            <div class='container'>
                <h2>Producto no encontrado</h2>
                <div class='mensaje-error'>
                    ⚠️ No se encontró ningún producto con el código: $id_codi
                </div>
                <a href='../formularios/actualizar.html' class='btn-volver'>Volver a intentar</a>
            </div>
            
            <script>
                let slides = document.querySelectorAll('.slide');
                let current = 0;
                slides[0].style.opacity = 1;
                function nextSlide() {
                    slides[current].style.opacity = 0;
                    current = (current + 1) % slides.length;
                    slides[current].style.opacity = 1;
                }
                setInterval(nextSlide, 5000);
            </script>
        </body>
        </html>";
    }
    
    mysqli_close($conexion);
    
} else {
    // Si alguien accede directamente sin POST
    header("Location: ../formularios/actualizar.html");
    exit;
}
?>