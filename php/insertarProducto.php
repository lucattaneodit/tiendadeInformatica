<?php
mysqli_report(MYSQLI_REPORT_OFF);

include('../bd/conexion.php');

$conexion = @mysqli_connect($servidor, $usuario, $contrasenha, $bd) or die("Problemas en la conexión");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $preu = (float)$_POST['preu'];
    $cantidad_ingresada = (int)$_POST['cantidad'];
    
    // Validar que los datos sean correctos
    if ($preu <= 0 || $cantidad_ingresada <= 0) {
        echo "<script>
                alert('⚠️ El precio y la cantidad deben ser mayores a 0.');
                window.location.href = '../formularios/registro.html';
              </script>";
        exit;
    }
    
    // 1. Buscamos si el producto ya existe en la base de datos
    $sql_check = "SELECT cantidad FROM productos WHERE nombre = '$nombre' AND descripcion = '$descripcion'";
    $resultado_check = mysqli_query($conexion, $sql_check);
    
    if (mysqli_num_rows($resultado_check) > 0) {
        // El producto existe - ACTUALIZAMOS la cantidad
        $fila = mysqli_fetch_assoc($resultado_check);
        $stock_anterior = (int)$fila['cantidad'];
        $stock_nuevo = $stock_anterior + $cantidad_ingresada;
        
        // Actualizar el stock y el precio
        $sql_update = "UPDATE productos 
                       SET cantidad = $stock_nuevo, preu = $preu 
                       WHERE nombre = '$nombre' AND descripcion = '$descripcion'";
        
        if (mysqli_query($conexion, $sql_update)) {
            echo "<!DOCTYPE html>
            <html lang='es'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>Registro Exitoso | TechStore</title>
                <style>
                    /* --- Estilos Globales --- */
                    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
                    body { background-color: #f4f4f4; color: #333; }
                    
                    /* --- Barra de Navegación --- */
                    .navbar {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        background-color: #000;
                        padding: 1rem 5%;
                        border-bottom: 3px solid #ffcc00;
                    }
                    .logo { color: #ffcc00; font-weight: bold; font-size: 1.5rem; }
                    .nav-links { list-style: none; display: flex; gap: 25px; }
                    .nav-links a { color: #fff; text-decoration: none; transition: 0.3s; }
                    .nav-links a:hover { color: #ffcc00; }
                    
                    /* --- Slider de 3 Imágenes --- */
                    .slider { position: fixed; top: 0; left: 0; width: 100%; height: 100vh; z-index: -1; }
                    .slide { position: absolute; width: 100%; height: 100%; background-size: cover; background-position: center; opacity: 0; transition: opacity 1s ease-in-out; }
                    .slide:nth-child(1) { background-image: url('../img/A4.jpg'); opacity: 1; }
                    .slide:nth-child(2) { background-image: url('../img/A3.jpg'); }
                    .slide:nth-child(3) { background-image: url('../img/A2.jpg'); }
                    
                    /* --- Contenedor del Formulario --- */
                    .container { 
                        max-width: 500px; 
                        margin: 80px auto; 
                        background: #fff; 
                        padding: 30px; 
                        border-radius: 8px; 
                        border-top: 5px solid #ffcc00;
                        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
                    }
                    
                    h2 { text-align: center; color: #000; margin-bottom: 20px; }
                    
                    .mensaje-exito {
                        background: #d4edda;
                        color: #155724;
                        padding: 15px;
                        border-radius: 4px;
                        border-left: 4px solid #28a745;
                        margin: 15px 0;
                        font-weight: 500;
                    }
                    
                    .btn-volver {
                        display: inline-block;
                        width: 100%;
                        padding: 12px;
                        background-color: #000;
                        color: #ffcc00;
                        text-align: center;
                        text-decoration: none;
                        border-radius: 4px;
                        font-weight: bold;
                        margin-top: 15px;
                        transition: 0.3s;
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
                            <li><a href='../formularios/bajaproducto.html'>Dar de Baja</a></li>
                        </ul>
                    </nav>
                </header>
                
                <div class='slider'>
                    <div class='slide active'></div>
                    <div class='slide'></div>
                    <div class='slide'></div>
                </div>
                
                <div class='container'>
                    <h2>Producto Actualizado</h2>
                    <div class='mensaje-exito'>
                        ✅ Producto actualizado correctamente<br><br>
                        <strong>Producto:</strong> $nombre ($descripcion)<br>
                        <strong>Precio:</strong> $$preu<br>
                        <strong>Stock anterior:</strong> $stock_anterior unidades<br>
                        <strong>Nuevo stock:</strong> $stock_nuevo unidades
                    </div>
                    <a href='../formularios/registro.html' class='btn-volver'>Registrar otro producto</a>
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
            echo "<!DOCTYPE html>
            <html lang='es'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>Error | TechStore</title>
                <style>
                    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
                    body { background-color: #f4f4f4; color: #333; }
                    
                    .navbar {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        background-color: #000;
                        padding: 1rem 5%;
                        border-bottom: 3px solid #ffcc00;
                    }
                    .logo { color: #ffcc00; font-weight: bold; font-size: 1.5rem; }
                    .nav-links { list-style: none; display: flex; gap: 25px; }
                    .nav-links a { color: #fff; text-decoration: none; transition: 0.3s; }
                    .nav-links a:hover { color: #ffcc00; }
                    
                    .slider { position: fixed; top: 0; left: 0; width: 100%; height: 100vh; z-index: -1; }
                    .slide { position: absolute; width: 100%; height: 100%; background-size: cover; background-position: center; opacity: 0; transition: opacity 1s ease-in-out; }
                    .slide:nth-child(1) { background-image: url('../img/A4.jpg'); opacity: 1; }
                    .slide:nth-child(2) { background-image: url('../img/A3.jpg'); }
                    .slide:nth-child(3) { background-image: url('../img/A2.jpg'); }
                    
                    .container { 
                        max-width: 500px; 
                        margin: 80px auto; 
                        background: #fff; 
                        padding: 30px; 
                        border-radius: 8px; 
                        border-top: 5px solid #ffcc00;
                        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
                    }
                    h2 { text-align: center; color: #000; margin-bottom: 20px; }
                    
                    .mensaje-error {
                        background: #f8d7da;
                        color: #721c24;
                        padding: 15px;
                        border-radius: 4px;
                        border-left: 4px solid #dc3545;
                        margin: 15px 0;
                        font-weight: 500;
                    }
                    
                    .btn-volver {
                        display: inline-block;
                        width: 100%;
                        padding: 12px;
                        background-color: #000;
                        color: #ffcc00;
                        text-align: center;
                        text-decoration: none;
                        border-radius: 4px;
                        font-weight: bold;
                        margin-top: 15px;
                        transition: 0.3s;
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
                            <li><a href='../formularios/bajaproducto.html'>Dar de Baja</a></li>
                        </ul>
                    </nav>
                </header>
                
                <div class='slider'>
                    <div class='slide active'></div>
                    <div class='slide'></div>
                    <div class='slide'></div>
                </div>
                
                <div class='container'>
                    <h2>Error al Actualizar</h2>
                    <div class='mensaje-error'>
                        ❌ Error al actualizar el producto: " . mysqli_error($conexion) . "
                    </div>
                    <a href='../formularios/registro.html' class='btn-volver'>Volver a intentar</a>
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
        
    } else {
        // El producto NO existe - LO INSERTAMOS como nuevo
        $sql_insert = "INSERT INTO productos (nombre, descripcion, preu, cantidad) 
                       VALUES ('$nombre', '$descripcion', $preu, $cantidad_ingresada)";
        
        if (mysqli_query($conexion, $sql_insert)) {
            echo "<!DOCTYPE html>
            <html lang='es'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>Registro Exitoso | TechStore</title>
                <style>
                    /* --- Estilos Globales --- */
                    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
                    body { background-color: #f4f4f4; color: #333; }
                    
                    /* --- Barra de Navegación --- */
                    .navbar {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        background-color: #000;
                        padding: 1rem 5%;
                        border-bottom: 3px solid #ffcc00;
                    }
                    .logo { color: #ffcc00; font-weight: bold; font-size: 1.5rem; }
                    .nav-links { list-style: none; display: flex; gap: 25px; }
                    .nav-links a { color: #fff; text-decoration: none; transition: 0.3s; }
                    .nav-links a:hover { color: #ffcc00; }
                    
                    /* --- Slider de 3 Imágenes --- */
                    .slider { position: fixed; top: 0; left: 0; width: 100%; height: 100vh; z-index: -1; }
                    .slide { position: absolute; width: 100%; height: 100%; background-size: cover; background-position: center; opacity: 0; transition: opacity 1s ease-in-out; }
                    .slide:nth-child(1) { background-image: url('../img/A4.jpg'); opacity: 1; }
                    .slide:nth-child(2) { background-image: url('../img/A3.jpg'); }
                    .slide:nth-child(3) { background-image: url('../img/A2.jpg'); }
                    
                    /* --- Contenedor del Formulario --- */
                    .container { 
                        max-width: 500px; 
                        margin: 80px auto; 
                        background: #fff; 
                        padding: 30px; 
                        border-radius: 8px; 
                        border-top: 5px solid #ffcc00;
                        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
                    }
                    
                    h2 { text-align: center; color: #000; margin-bottom: 20px; }
                    
                    .mensaje-exito {
                        background: #d4edda;
                        color: #155724;
                        padding: 15px;
                        border-radius: 4px;
                        border-left: 4px solid #28a745;
                        margin: 15px 0;
                        font-weight: 500;
                    }
                    
                    .btn-volver {
                        display: inline-block;
                        width: 100%;
                        padding: 12px;
                        background-color: #000;
                        color: #ffcc00;
                        text-align: center;
                        text-decoration: none;
                        border-radius: 4px;
                        font-weight: bold;
                        margin-top: 15px;
                        transition: 0.3s;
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
                            <li><a href='../formularios/bajaproducto.html'>Dar de Baja</a></li>
                        </ul>
                    </nav>
                </header>
                
                <div class='slider'>
                    <div class='slide active'></div>
                    <div class='slide'></div>
                    <div class='slide'></div>
                </div>
                
                <div class='container'>
                    <h2>Producto Registrado</h2>
                    <div class='mensaje-exito'>
                     Producto registrado correctamente<br><br>
                        <strong>Producto:</strong> $nombre ($descripcion)<br>
                        <strong>Precio:</strong> $$preu<br>
                        <strong>Cantidad:</strong> $cantidad_ingresada unidades
                    </div>
                    <a href='../formularios/registro.html' class='btn-volver'>Registrar otro producto</a>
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
            echo "<!DOCTYPE html>
            <html lang='es'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>Error | TechStore</title>
                <style>
                    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
                    body { background-color: #f4f4f4; color: #333; }
                    
                    .navbar {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        background-color: #000;
                        padding: 1rem 5%;
                        border-bottom: 3px solid #ffcc00;
                    }
                    .logo { color: #ffcc00; font-weight: bold; font-size: 1.5rem; }
                    .nav-links { list-style: none; display: flex; gap: 25px; }
                    .nav-links a { color: #fff; text-decoration: none; transition: 0.3s; }
                    .nav-links a:hover { color: #ffcc00; }
                    
                    .slider { position: fixed; top: 0; left: 0; width: 100%; height: 100vh; z-index: -1; }
                    .slide { position: absolute; width: 100%; height: 100%; background-size: cover; background-position: center; opacity: 0; transition: opacity 1s ease-in-out; }
                    .slide:nth-child(1) { background-image: url('../img/A4.jpg'); opacity: 1; }
                    .slide:nth-child(2) { background-image: url('../img/A3.jpg'); }
                    .slide:nth-child(3) { background-image: url('../img/A2.jpg'); }
                    
                    .container { 
                        max-width: 500px; 
                        margin: 80px auto; 
                        background: #fff; 
                        padding: 30px; 
                        border-radius: 8px; 
                        border-top: 5px solid #ffcc00;
                        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
                    }
                    h2 { text-align: center; color: #000; margin-bottom: 20px; }
                    
                    .mensaje-error {
                        background: #f8d7da;
                        color: #721c24;
                        padding: 15px;
                        border-radius: 4px;
                        border-left: 4px solid #dc3545;
                        margin: 15px 0;
                        font-weight: 500;
                    }
                    
                    .btn-volver {
                        display: inline-block;
                        width: 100%;
                        padding: 12px;
                        background-color: #000;
                        color: #ffcc00;
                        text-align: center;
                        text-decoration: none;
                        border-radius: 4px;
                        font-weight: bold;
                        margin-top: 15px;
                        transition: 0.3s;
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
                            <li><a href='../formularios/bajaproducto.html'>Dar de Baja</a></li>
                        </ul>
                    </nav>
                </header>
                
                <div class='slider'>
                    <div class='slide active'></div>
                    <div class='slide'></div>
                    <div class='slide'></div>
                </div>
                
                <div class='container'>
                    <h2>Error al Insertar</h2>
                    <div class='mensaje-error'>
                     Error al insertar el producto: " . mysqli_error($conexion) . "
                    </div>
                    <a href='../formularios/registro.html' class='btn-volver'>Volver a intentar</a>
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
    }
    
    mysqli_close($conexion);
} else {
    // Si alguien accede directamente sin POST
    header("Location: ../formularios/registro.html");
    exit;
}
?>