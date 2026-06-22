<?php

include("conexion.php");

// Recoger datos del formulario
$nombre = $_POST["nombre"];
$descripcion = $_POST["descripcion"];
$precio = $_POST["precio"];
$cantidad = $_POST["cantidad"];

// Insertar producto
$sql = "INSERT INTO productos
        (nombre, descripcion, precio, cantidad)
        VALUES
        ('$nombre', '$descripcion', $precio, $cantidad)";

$resultado = mysqli_query($conexion, $sql);

// Comprobar inserción
if($resultado){

    // Obtener último ID insertado
    $id_producto = mysqli_insert_id($conexion);

    echo "Producto insertado correctamente <br>";
    echo "El ID del nuevo producto es: " . $id_producto;

}else{

    echo "Error al insertar: " . mysqli_error($conexion);
}

mysqli_close($conexion);

?>