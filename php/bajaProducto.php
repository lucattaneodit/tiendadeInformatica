<?php
mysqli_report(MYSQLI_REPORT_OFF);

include('../bd/conexion.php');

$conexion = @mysqli_connect($servidor, $usuario, $contrasenha, $bd) or die("Problemas en la conexión");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_codi = $_POST['id_codi'];
    
    if (empty($id_codi) || !is_numeric($id_codi)) {
        echo "<!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Dar de Baja | TechStore</title>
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
                .slide:nth-child(1) { background-image: url('../img/A1.jpg'); opacity: 1; }
                .slide:nth-child(2) { background-image: url('../img/A2.jpg'); }
                .slide:nth-child(3) { background-image: url('../img/A3.jpg'); }
                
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
                
                button { 
                    width: 100%; padding: 12px; background-color: #cc0000; 
                    color: #fff; border: none; border-radius: 4px; 
                    cursor: pointer; font-weight: bold; font-size: 16px; margin-top: 10px;
                }
                button:hover { background-color: #990000; }
            </style>
        </head>
        <body>
            <header>
                <nav class='navbar'>
                    <div class='logo'>TechStore</div>
                    <ul class='nav-links'>
                        <li><a href='../index.html'>Inicio</a></li>
                        <li><a href='registro.html'>Registro de Productos</a></li>
                        <li><a href='actualizar.html'>Actualizar Precios</a></li>
                        <li><a href='consultar.html'>Consultar Productos</a></li>
                        <li><a href='bajaproducto.html'>Dar de Baja</a></li>
                    </ul>
                </nav>
            </header>
            
            <div class='slider'>
                <div class='slide active'></div>
                <div class='slide'></div>
                <div class='slide'></div>
            </div>
            
            <div class='container'>
                <h2>Dar de Baja Producto</h2>
                <div class='mensaje-error'>
                    ⚠️ Por favor, ingrese un código de producto válido.
                </div>
                <a href='../formularios/bajaproducto.html' class='btn-volver'>Volver a intentar</a>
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
        exit;
    }
    
    // Verificar si el producto existe
    $sql_check = "SELECT id_codi, nombre, descripcion FROM productos WHERE id_codi = '$id_codi'";
    $resultado_check = mysqli_query($conexion, $sql_check);
    
    if (mysqli_num_rows($resultado_check) > 0) {
        $fila = mysqli_fetch_assoc($resultado_check);
        $nombre_producto = $fila['nombre'];
        $descripcion_producto = $fila['descripcion'];
        
        // Eliminar el producto
        $sql_delete = "DELETE FROM productos WHERE id_codi = '$id_codi'";
        
        if (mysqli_query($conexion, $sql_delete)) {
            echo "<!DOCTYPE html>
            <html lang='es'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>Dar de Baja | TechStore</title>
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
                    .slide:nth-child(1) { background-image: url('../img/A1.jpg'); opacity: 1; }
                    .slide:nth-child(2) { background-image: url('../img/A2.jpg'); }
                    .slide:nth-child(3) { background-image: url('../img/A3.jpg'); }
                    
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
                            <li><a href='registro.html'>Registro de Productos</a></li>
                            <li><a href='actualizar.html'>Actualizar Precios</a></li>
                            <li><a href='consultar.html'>Consultar Productos</a></li>
                            <li><a href='bajaproducto.html'>Dar de Baja</a></li>
                        </ul>
                    </nav>
                </header>
                
                <div class='slider'>
                    <div class='slide active'></div>
                    <div class='slide'></div>
                    <div class='slide'></div>
                </div>
                
                <div class='container'>
                    <h2>Dar de Baja Producto</h2>
                    <div class='mensaje-exito'>
                        ✅ Producto eliminado correctamente<br><br>
                        <strong>Código:</strong> $id_codi<br>
                        <strong>Producto:</strong> $nombre_producto<br>
                        <strong>Descripción:</strong> $descripcion_producto
                    </div>
                    <a href='../formularios/bajaproducto.html' class='btn-volver'>Volver a dar de baja</a>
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
                <title>Dar de Baja | TechStore</title>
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
                    .slide:nth-child(1) { background-image: url('../img/A1.jpg'); opacity: 1; }
                    .slide:nth-child(2) { background-image: url('../img/A2.jpg'); }
                    .slide:nth-child(3) { background-image: url('../img/A3.jpg'); }
                    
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
                            <li><a href='registro.html'>Registro de Productos</a></li>
                            <li><a href='actualizar.html'>Actualizar Precios</a></li>
                            <li><a href='consultar.html'>Consultar Productos</a></li>
                            <li><a href='bajaproducto.html'>Dar de Baja</a></li>
                        </ul>
                    </nav>
                </header>
                
                <div class='slider'>
                    <div class='slide active'></div>
                    <div class='slide'></div>
                    <div class='slide'></div>
                </div>
                
                <div class='container'>
                    <h2>Dar de Baja Producto</h2>
                    <div class='mensaje-error'>
                        ❌ Error al eliminar el producto: " . mysqli_error($conexion) . "
                    </div>
                    <a href='../html/bajaproducto.html' class='btn-volver'>Volver a intentar</a>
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
        echo "<!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Dar de Baja | TechStore</title>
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
                .slide:nth-child(1) { background-image: url('../img/A1.jpg'); opacity: 1; }
                .slide:nth-child(2) { background-image: url('../img/A2.jpg'); }
                .slide:nth-child(3) { background-image: url('../img/A3.jpg'); }
                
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
                        <li><a href='registro.html'>Registro de Productos</a></li>
                        <li><a href='actualizar.html'>Actualizar Precios</a></li>
                        <li><a href='consultar.html'>Consultar Productos</a></li>
                        <li><a href='bajaproducto.html'>Dar de Baja</a></li>
                    </ul>
                </nav>
            </header>
            
            <div class='slider'>
                <div class='slide active'></div>
                <div class='slide'></div>
                <div class='slide'></div>
            </div>
            
            <div class='container'>
                <h2>Dar de Baja Producto</h2>
                <div class='mensaje-error'>
                    ⚠️ No se encontró ningún producto con el código: $id_codi
                </div>
                <a href='../formularios/bajaproducto.html' class='btn-volver'>Volver a intentar</a>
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
    header("Location: ../formularios/bajaproducto.html");
    exit;
}
?>