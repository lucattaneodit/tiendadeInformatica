<?php
mysqli_report(MYSQLI_REPORT_OFF);

/** @var mysqli $conexion */
include("../bd/conexion.php");

$conexion = @mysqli_connect($servidor, $usuario, $contrasenha, $bd)
or die("problemas en la connexión");

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultar Producto | TechStore</title>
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
        .slide:nth-child(1) { background-image: url('../img/A1.jpg'); opacity: 1; }
        .slide:nth-child(2) { background-image: url('../img/A2.jpg'); }
        .slide:nth-child(3) { background-image: url('../img/A3.jpg'); }

        /* --- Contenedor de Resultados --- */
        #resultado-producto { 
            max-width: 500px; 
            margin: 80px auto; 
            background: #fff; 
            padding: 30px; 
            border-radius: 8px; 
            border-top: 5px solid #ffcc00;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }
        
        h2 { text-align: center; color: #000; margin-bottom: 20px; }
        
        .conexion-ok {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 4px;
            border-left: 4px solid #28a745;
            margin-bottom: 20px;
            font-weight: 500;
            text-align: center;
        }
        
        .datos-lista {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }
        
        .datos-lista li {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            font-size: 1.1rem;
        }
        
        .datos-lista li:last-child {
            border-bottom: none;
        }
        
        .datos-lista strong {
            color: #000;
            display: inline-block;
            min-width: 140px;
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
        
        #resultado-producto p {
            text-align: center;
            font-size: 1.1rem;
            margin: 15px 0;
        }
        
        #resultado-producto p strong {
            color: #000;
        }
    </style>
</head>
<body>

    <header>
        <nav class="navbar">
            <div class="logo">TechStore</div>
            <ul class="nav-links">
                <li><a href="../index.html">Inicio</a></li>
                <li><a href="registro.html">Registro de Productos</a></li>
                <li><a href="actualizar.html">Actualizar Precios</a></li>
                <li><a href="consultar.html">Consultar Productos</a></li>
                <li><a href="bajaproducto.html">Dar de Baja</a></li>
            </ul>
        </nav>
    </header>

    <div class="slider">
        <div class="slide active"></div>
        <div class="slide"></div>
        <div class="slide"></div>
    </div>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $codigo = (int)$_POST['id_codi'];

        $sql = "SELECT nombre, descripcion, preu, cantidad
                FROM productos
                WHERE id_codi = $codigo";

        $resultado = mysqli_query($conexion, $sql);

        if (!$resultado) {
            die("Error en la consulta: " . mysqli_error($conexion));
        }

        if (mysqli_num_rows($resultado) > 0) {

            $fila = mysqli_fetch_assoc($resultado);

            $nombre = $fila['nombre'];
            $descripcion = $fila['descripcion'];
            $precio = $fila['preu'];
            $cantidad = $fila['cantidad'];

            echo "<div id='resultado-producto'>";

            echo "<p class='conexion-ok'>Consulta realizada correctamente</p>";

            echo "<h2>Información del Producto</h2>";

            echo "<ul class='datos-lista'>";

            echo "<li><strong>Código:</strong> $codigo</li>";

            echo "<li><strong>Producto:</strong> $nombre ($descripcion)</li>";

            echo "<li><strong>Precio actual:</strong> $$precio</li>";

            echo "<li><strong>Stock disponible:</strong> $cantidad unidades</li>";

            echo "</ul>";

            echo "<a href='../formularios/consultar.html' class='btn-volver'>Volver a consultar</a>";

            echo "</div>";

        } else {

            echo "<div id='resultado-producto'>";

            echo "<h2>Producto no encontrado</h2>";

            echo "<p>No se encontró ningún producto con el código <strong>$codigo</strong>.</p>";

            echo "<a href='../formularios/consultar.html' class='btn-volver'>Volver a consultar</a>";

            echo "</div>";
        }

        mysqli_close($conexion);
    }
    ?>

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
</html>